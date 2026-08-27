<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\UserRepo;
use App\Services\AuditService;

final class AccountController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = (int) $this->currentUserId();
        $user   = (new UserRepo())->find($userId);

        return $this->view('account/index', [
            'title' => 'Account',
            'user'  => $user,
        ]);
    }

    public function destroy(Request $request): Response
    {
        $userId = (int) $this->currentUserId();

        (new UserRepo())->anonymize($userId);
        AuditService::log('account.deleted', 'user', $userId, 'user', $userId);

        Session::destroy_all();
        Session::notify('success', 'আপনার Account মুছে ফেলা হয়েছে।');

        return $this->redirect('/');
    }
}
