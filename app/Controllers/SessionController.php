<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\DailyProgressRepo;
use App\Repositories\ProgressRepo;
use App\Repositories\StreakRepo;
use App\Repositories\UserRepo;
use App\Repositories\WordRepo;

/**
 * The blended study session — one continuous card stack that interleaves
 * new-word intro cards with due SM-2 review cards (Anki/Duolingo-style),
 * replacing the old separate /app/learn and /app/review pages.
 *
 * This controller only assembles and presents the queue. The scheduling
 * math itself is untouched: a "new" card still posts to the existing
 * WordController::markLearned (POST /app/learn/mark) and a "review" card
 * still posts to the existing ReviewController::answer
 * (POST /app/review/answer), which is the only thing that talks to
 * SpacedRepetitionService.
 */
final class SessionController extends Controller
{
    public function __construct(
        private WordRepo $words = new WordRepo(),
        private ProgressRepo $progress = new ProgressRepo(),
        private DailyProgressRepo $dailyProgress = new DailyProgressRepo(),
        private UserRepo $users = new UserRepo(),
        private StreakRepo $streaks = new StreakRepo(),
    ) {
    }

    public function start(Request $request): Response
    {
        $userId = (int) $this->currentUserId();
        $user   = $this->users->find($userId);
        $target = (int) ($user['daily_goal_count'] ?? 5);

        $todayProgress = $this->dailyProgress->today($userId, $target);
        $streak        = $this->streaks->forUser($userId);

        $dueWords = $this->progress->dueForReview($userId, 20);
        foreach ($dueWords as &$w) {
            $w['card_type'] = 'review';
        }
        unset($w);

        $newWords = [];
        if (!(bool) $todayProgress['goal_completed']) {
            $remaining = max(0, (int) $todayProgress['goal_target'] - (int) $todayProgress['goal_achieved']);
            if ($remaining > 0) {
                $newWords = $this->words->nextForLearning(
                    $userId,
                    $user['target_band'] !== null ? (float) $user['target_band'] : null,
                    $remaining
                );
            }
        }
        foreach ($newWords as &$w) {
            $w['card_type'] = 'new';
            if ($w['synonyms']) {
                $w['synonyms'] = json_decode((string) $w['synonyms'], true);
            }
        }
        unset($w);

        $queue = $this->interleave($newWords, $dueWords);

        return $this->view('app/session', [
            'title'        => 'Study Session',
            'queue'        => $queue,
            'goalTarget'   => (int) $todayProgress['goal_target'],
            'goalAchieved' => (int) $todayProgress['goal_achieved'],
            'newCount'     => count($newWords),
            'reviewCount'  => count($dueWords),
            'streakBefore' => (int) $streak['current_streak'],
        ]);
    }

    /** Old bookmarks/nav links to the separate pages land on the same blended session now. */
    public function legacy(Request $request): Response
    {
        return $this->redirect('/app/session');
    }

    /** Polled once the on-page queue is exhausted, to compute the session-end streak delta. */
    public function summary(Request $request): Response
    {
        $userId = (int) $this->currentUserId();
        $streak = $this->streaks->forUser($userId);

        return $this->json([
            'streak' => [
                'current' => (int) $streak['current_streak'],
                'longest' => (int) $streak['longest_streak'],
            ],
        ]);
    }

    /** Rounds new-word and due-review cards into one queue: new, review, new, review… */
    private function interleave(array $newWords, array $dueWords): array
    {
        $queue = [];
        $i     = 0;
        $j     = 0;
        while ($i < count($newWords) || $j < count($dueWords)) {
            if ($i < count($newWords)) {
                $queue[] = $newWords[$i++];
            }
            if ($j < count($dueWords)) {
                $queue[] = $dueWords[$j++];
            }
        }
        return $queue;
    }
}
