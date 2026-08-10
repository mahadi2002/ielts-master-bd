<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\CollectionRepo;
use App\Repositories\DailyProgressRepo;
use App\Repositories\ProgressRepo;
use App\Repositories\QuizAttemptRepo;
use App\Repositories\StreakRepo;
use App\Repositories\UserRepo;

final class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = (int) $this->currentUserId();
        $user   = (new UserRepo())->find($userId);
        $target = (int) ($user['daily_goal_count'] ?? 5);

        $progressRepo   = new ProgressRepo();
        $collectionRepo = new CollectionRepo();

        $streak          = (new StreakRepo())->forUser($userId);
        $statusCounts    = $progressRepo->countByStatus($userId);
        $collectionCount = $collectionRepo->count($userId);
        $accuracy        = (new QuizAttemptRepo())->accuracyForUser($userId);
        $dueCount        = $progressRepo->dueCount($userId);
        $recentUnlocks   = $collectionRepo->forUser($userId);

        $badges = [];
        if ((int) $streak['current_streak'] >= 7) {
            $badges[] = ['icon' => '🔥', 'label' => '৭ দিন ধারাবাহিক Streak'];
        }
        if ((int) $streak['current_streak'] >= 30 || (int) $streak['longest_streak'] >= 30) {
            $badges[] = ['icon' => '🏆', 'label' => '৩০ দিন ধারাবাহিক Streak'];
        }
        if ($collectionCount >= 10) {
            $badges[] = ['icon' => '💎', 'label' => $collectionCount . '+ Exclusive Word সংগ্রহ'];
        }
        if ($accuracy >= 80.0 && (int) $statusCounts['mastered'] + (int) $statusCounts['review'] >= 5) {
            $badges[] = ['icon' => '🎯', 'label' => 'Quiz Accuracy ' . round($accuracy) . '%+'];
        }
        if ((int) $statusCounts['mastered'] >= 20) {
            $badges[] = ['icon' => '⭐', 'label' => $statusCounts['mastered'] . '+ শব্দ Mastered'];
        }

        return $this->view('app/dashboard', [
            'title'             => 'Dashboard',
            'statusCounts'      => $statusCounts,
            'weakWords'         => $progressRepo->weakWords($userId, 8),
            'weeklyActivity'    => $progressRepo->activityByDay($userId, 7),
            'streak'            => $streak,
            'todayProgress'     => (new DailyProgressRepo())->today($userId, $target),
            'collectionCount'   => $collectionCount,
            'accuracy'          => $accuracy,
            'completedThisWeek' => (new DailyProgressRepo())->countCompletedInLastDays($userId, 7),
            'dueCount'          => $dueCount,
            'bandCoverage'      => $progressRepo->bandCoverage($userId),
            'targetBand'        => (int) ($user['target_band'] ?? 7),
            'recentUnlock'      => $recentUnlocks[0] ?? null,
            'badges'            => $badges,
        ]);
    }
}
