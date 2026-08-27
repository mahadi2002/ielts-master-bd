<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Crypto;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Repositories\PasswordResetRepo;
use App\Repositories\UserRepo;
use App\Services\AuditService;
use App\Services\Notifier;
use App\Support\Totp;

/**
 * Email + password auth, plus a TOTP second factor layered on top for
 * role='admin' accounts. Every failure case (wrong password, unknown email,
 * duplicate registration) gets a deliberately generic message — specific
 * enough to be usable, vague enough not to confirm which part was wrong.
 */
final class AuthController extends Controller
{
    // Admin second factor — only ever populated between a role='admin'
    // account's password check and its TOTP verification/enrollment;
    // Session::userId() (the real login) is never set until that TOTP step
    // clears, so GuestOnly still treats the visitor as logged-out meanwhile.
    private const PENDING_ADMIN_ID_KEY    = '_pending_admin_id';
    private const PENDING_ADMIN_EMAIL_KEY = '_pending_admin_email';
    private const PENDING_TOTP_SECRET_KEY = '_pending_totp_secret';

    /** Dev-only TOTP bypass code — never accepted unless APP_DEBUG is true. */
    private const DEV_TOTP_CODE = '123456';

    private const RESET_TOKEN_TTL = 1800; // 30 minutes

    // ── registration ────────────────────────────────────────────────────

    public function registerForm(Request $request): Response
    {
        return $this->view('auth/register', ['next' => $this->safeNext($request->str('next'))]);
    }

    public function register(Request $request): Response
    {
        $validator = Validator::make($request->body, [
            'email'    => 'required|email|max:191',
            'password' => 'required|min:8|max:72',
        ], ['email' => 'Email', 'password' => 'Password']);

        $confirmation = $request->str('password_confirmation');
        if ($validator->passes() && $confirmation !== (string) $validator->get('password')) {
            Session::flash('_errors', ['password_confirmation' => ['Password দুটো মিলছে না।']]);
            Session::flash('_old', ['email' => $request->str('email')]);
            return $this->redirect('/register');
        }

        if ($validator->fails()) {
            $validator->flash(['_token', 'password', 'password_confirmation']);
            return $this->redirect('/register');
        }

        $email = (string) $validator->get('email');
        $repo  = new UserRepo();

        // Generic on purpose — never confirm an email is already registered.
        if ($repo->emailTaken($email)) {
            Session::flash('_errors', ['email' => ['এই তথ্য দিয়ে Registration করা যায়নি। অন্য Email ব্যবহার করুন অথবা Login করুন।']]);
            Session::flash('_old', ['email' => $email]);
            return $this->redirect('/register');
        }

        try {
            $userId = $repo->create($email, password_hash((string) $validator->get('password'), PASSWORD_DEFAULT));
        } catch (\PDOException $e) {
            // Two requests can both pass the emailTaken() check above before
            // either commits — the unique constraint on users.email is the
            // real source of truth, so a duplicate-key violation here gets
            // the same friendly message as that earlier check, not a raw 500.
            if ($e->getCode() === '23000') {
                Session::flash('_errors', ['email' => ['এই তথ্য দিয়ে Registration করা যায়নি। অন্য Email ব্যবহার করুন অথবা Login করুন।']]);
                Session::flash('_old', ['email' => $email]);
                return $this->redirect('/register');
            }
            throw $e;
        }

        AuditService::log('auth.registered', 'user', $userId, 'user', $userId, [], $request->ipHash(), $request->uaHash());

        Session::regenerate();
        Session::put('user_id', $userId);
        Session::put('_ua', $request->uaHash());
        $repo->touchLogin($userId);

        Session::notify('success', 'স্বাগতম! আপনার Account তৈরি হয়েছে।');

        return $this->redirect($this->safeNext($request->str('next')) ?: '/app');
    }

    // ── login ───────────────────────────────────────────────────────────

    public function loginForm(Request $request): Response
    {
        return $this->view('auth/login', ['next' => $this->safeNext($request->str('next'))]);
    }

    public function login(Request $request): Response
    {
        $validator = Validator::make($request->body, [
            'email'    => 'required|email|max:191',
            'password' => 'required|max:72',
        ], ['email' => 'Email', 'password' => 'Password']);

        if ($validator->fails()) {
            $validator->flash(['_token', 'password']);
            return $this->redirect('/login');
        }

        $email = (string) $validator->get('email');

        // Normalized the same way UserRepo looks the account up (mb_strtolower
        // + trim) so "Test@x.com" and "test@x.com" share one rate-limit bucket
        // instead of each getting their own five free attempts.
        $normalizedEmail = UserRepo::normalizeEmail($email);

        $retry = \App\Core\RateLimit::hit('login_email', 'email:' . Crypto::blindIndex($normalizedEmail));
        if ($retry !== null) {
            Session::flash('_errors', ['email' => ['অনেকবার চেষ্টা হয়েছে। ' . \App\Core\RateLimit::humanWait($retry) . ' পর আবার চেষ্টা করুন।']]);
            return $this->redirect('/login');
        }

        $user = (new UserRepo())->findByEmailWithPassword($email);

        // Always run password_verify(), even against a dummy hash for an
        // unknown email — otherwise a timing difference (skip vs. verify)
        // becomes a way to enumerate which emails are registered.
        $hash    = $user['password_hash'] ?? '$2y$10$invalidinvalidinvaliduinvalidinvalidinvalidinvalidinva';
        $matches = password_verify((string) $validator->get('password'), (string) $hash);

        if ($user === null || !$matches || $user['status'] === 'blocked') {
            AuditService::log('auth.login_failed', 'system', null, null, null, [], $request->ipHash(), $request->uaHash());
            Session::flash('_errors', ['email' => ['ভুল Email অথবা Password।']]);
            return $this->redirect('/login');
        }

        \App\Core\RateLimit::reset('login_email', 'email:' . Crypto::blindIndex($normalizedEmail));

        $userId = (int) $user['id'];

        // Stashed in the session (not just passed to finishLogin() directly)
        // because the admin path below redirects through one or two TOTP
        // pages first — this needs to survive that round-trip.
        Session::put('_next', $this->safeNext($request->str('next')));

        if ($user['role'] === 'admin') {
            return $this->routeAdminThroughTotp($userId, $email, $request);
        }

        return $this->finishLogin($userId, $request);
    }

    public function logout(Request $request): Response
    {
        $userId = Session::userId();

        if ($userId !== null) {
            AuditService::log('auth.logout', 'user', $userId, null, null, [], $request->ipHash());
        }

        Session::destroy_all();

        return $this->redirect('/');
    }

    // ── forgot / reset password ────────────────────────────────────────

    public function forgotPasswordForm(Request $request): Response
    {
        return $this->view('auth/forgot-password');
    }

    public function forgotPassword(Request $request): Response
    {
        $validator = Validator::make($request->body, ['email' => 'required|email|max:191'], ['email' => 'Email']);

        if ($validator->fails()) {
            $validator->flash();
            return $this->redirect('/forgot-password');
        }

        $email = (string) $validator->get('email');
        $user  = (new UserRepo())->findByEmail($email);

        // Same response whether or not the email exists — the whole point.
        if ($user !== null) {
            $this->issueResetLink((int) $user['id'], $email, $request);
        }

        Session::notify('success', 'এই Email দিয়ে যদি কোনো Account থাকে, একটি Reset Link পাঠানো হয়েছে।');

        return $this->redirect('/login');
    }

    public function resetPasswordForm(Request $request, string $token): Response
    {
        [$selector, $verifier] = $this->splitToken($token);

        if ($selector === null || $this->findLiveReset($selector, $verifier) === null) {
            Session::notify('error', 'এই Link-এর মেয়াদ শেষ অথবা এটি সঠিক নয়। আবার চেষ্টা করুন।');
            return $this->redirect('/forgot-password');
        }

        return $this->view('auth/reset-password', ['token' => $token]);
    }

    public function resetPassword(Request $request, string $token): Response
    {
        [$selector, $verifier] = $this->splitToken($token);
        $row = $selector === null ? null : $this->findLiveReset($selector, $verifier);

        if ($row === null) {
            Session::notify('error', 'এই Link-এর মেয়াদ শেষ অথবা এটি সঠিক নয়। আবার চেষ্টা করুন।');
            return $this->redirect('/forgot-password');
        }

        $validator = Validator::make($request->body, ['password' => 'required|min:8|max:72'], ['password' => 'Password']);
        $confirmation = $request->str('password_confirmation');

        if ($validator->passes() && $confirmation !== (string) $validator->get('password')) {
            Session::flash('_errors', ['password_confirmation' => ['Password দুটো মিলছে না।']]);
            return $this->redirect('/reset-password/' . $token);
        }

        if ($validator->fails()) {
            $validator->flash(['_token', 'password', 'password_confirmation']);
            return $this->redirect('/reset-password/' . $token);
        }

        $userRepo = new UserRepo();
        $userId   = (int) $row['user_id'];

        $userRepo->setPassword($userId, password_hash((string) $validator->get('password'), PASSWORD_DEFAULT));
        (new PasswordResetRepo())->markUsed((int) $row['id']);

        // A lapsed/reset session must not stay valid on other devices.
        \App\Core\Session::revokeAllForUser($userId);

        AuditService::log('auth.password_reset_completed', 'user', $userId, 'user', $userId, [], $request->ipHash(), $request->uaHash());

        // Deliberately not auto-logged-in: a role='admin' account resetting
        // its password must still pass the TOTP step, and /login is the one
        // code path that enforces that.
        Session::notify('success', 'Password পরিবর্তন হয়েছে। এখন Login করুন।');

        return $this->redirect('/login');
    }

    // ── admin TOTP second factor ───────────────────────────────────────

    /**
     * Admin-role accounts get a second factor on top of the password check
     * everyone already goes through — a user, even one with role='admin',
     * is not "logged in" (Session::userId() stays null) until this TOTP
     * step also clears. Regular users never pass through here.
     */
    private function routeAdminThroughTotp(int $userId, string $email, Request $request): Response
    {
        Session::put(self::PENDING_ADMIN_ID_KEY, $userId);
        Session::put(self::PENDING_ADMIN_EMAIL_KEY, $email);

        $enrolled = (new UserRepo())->totpSecretEncrypted($userId) !== null;

        return $this->redirect($enrolled ? '/admin/totp/verify' : '/admin/totp/enroll');
    }

    /** First-time setup: show the secret once, require one correct code before it's saved. */
    public function totpEnrollForm(Request $request): Response
    {
        $userId = (int) Session::get(self::PENDING_ADMIN_ID_KEY, 0);
        if ($userId === 0) {
            return $this->redirect('/login');
        }

        // Already enrolled (e.g. the user reloaded this URL after finishing
        // setup elsewhere) — nothing left to do here.
        if ((new UserRepo())->totpSecretEncrypted($userId) !== null) {
            return $this->redirect('/admin/totp/verify');
        }

        // Reuse one pending secret across GETs/reloads — generating a fresh
        // secret on every visit would invalidate a QR the admin already
        // scanned into their authenticator app.
        $secret = (string) Session::get(self::PENDING_TOTP_SECRET_KEY, '');
        if ($secret === '') {
            $secret = Totp::generateSecret();
            Session::put(self::PENDING_TOTP_SECRET_KEY, $secret);
        }

        $email = (string) Session::get(self::PENDING_ADMIN_EMAIL_KEY, '');

        return $this->view('auth/totp-enroll', [
            'secretDisplay' => Totp::formatForDisplay($secret),
            'otpauthUri'    => Totp::otpauthUri($secret, $email, (string) config('app.name')),
            'devCode'       => config('app.debug') ? Totp::code($secret) : null,
        ]);
    }

    public function totpEnrollConfirm(Request $request): Response
    {
        $userId = (int) Session::get(self::PENDING_ADMIN_ID_KEY, 0);
        $secret = (string) Session::get(self::PENDING_TOTP_SECRET_KEY, '');

        if ($userId === 0 || $secret === '') {
            return $this->redirect('/login');
        }

        $validator = Validator::make($request->body, ['code' => 'required|digits:6'], ['code' => 'Authenticator Code']);

        if ($validator->fails() || !$this->totpMatches($secret, (string) $validator->get('code'))) {
            Session::flash('_errors', ['code' => ['ভুল Authenticator Code। আবার চেষ্টা করুন।']]);
            return $this->redirect('/admin/totp/enroll');
        }

        (new UserRepo())->setTotpSecret($userId, Crypto::encrypt($secret));
        Session::forget(self::PENDING_TOTP_SECRET_KEY);

        AuditService::log('auth.totp_enrolled', 'user', $userId, 'user', $userId, [], $request->ipHash(), $request->uaHash());

        return $this->finishAdminLogin($request);
    }

    public function totpVerifyForm(Request $request): Response
    {
        $userId = (int) Session::get(self::PENDING_ADMIN_ID_KEY, 0);
        if ($userId === 0) {
            return $this->redirect('/login');
        }

        $secretEnc = (new UserRepo())->totpSecretEncrypted($userId);
        if ($secretEnc === null) {
            return $this->redirect('/admin/totp/enroll');
        }

        $secret = config('app.debug') ? Crypto::decrypt($secretEnc) : null;

        return $this->view('auth/totp-verify', [
            'devCode' => $secret !== null ? Totp::code($secret) : null,
        ]);
    }

    public function totpVerify(Request $request): Response
    {
        $userId = (int) Session::get(self::PENDING_ADMIN_ID_KEY, 0);
        if ($userId === 0) {
            return $this->redirect('/login');
        }

        $validator = Validator::make($request->body, ['code' => 'required|digits:6'], ['code' => 'Authenticator Code']);

        $userRepo  = new UserRepo();
        $secretEnc = $userRepo->totpSecretEncrypted($userId);
        $secret    = $secretEnc !== null ? Crypto::decrypt($secretEnc) : null;

        if ($validator->fails() || $secret === null || !$this->totpVerifyAndConsume($userRepo, $userId, $secret, (string) $validator->get('code'))) {
            AuditService::log('auth.totp_failed', 'user', $userId, 'user', $userId, [], $request->ipHash(), $request->uaHash());
            Session::flash('_errors', ['code' => ['ভুল Authenticator Code। আবার চেষ্টা করুন।']]);
            return $this->redirect('/admin/totp/verify');
        }

        AuditService::log('auth.totp_verified', 'user', $userId, 'user', $userId, [], $request->ipHash(), $request->uaHash());

        return $this->finishAdminLogin($request);
    }

    /** Accepts DEV_TOTP_CODE as a shortcut when APP_DEBUG is true; otherwise verifies the real code. */
    private function totpMatches(string $secret, string $code): bool
    {
        $isDevCode = (bool) config('app.debug') && $code === self::DEV_TOTP_CODE;
        return $isDevCode || Totp::verify($secret, $code);
    }

    /**
     * Login-time TOTP check with replay protection: a code is only accepted
     * if its time-step counter is strictly newer than the last one this
     * account already used (see UserRepo::totpLastCounter), otherwise an
     * intercepted code could be replayed repeatedly for the rest of its
     * ±1 step (90s) validity window. Persists the new counter on acceptance.
     */
    private function totpVerifyAndConsume(UserRepo $userRepo, int $userId, string $secret, string $code): bool
    {
        if ((bool) config('app.debug') && $code === self::DEV_TOTP_CODE) {
            return true;
        }

        $counter = Totp::matchedCounter($secret, $code);
        if ($counter === null) {
            return false;
        }

        $lastCounter = $userRepo->totpLastCounter($userId);
        if ($lastCounter !== null && $counter <= $lastCounter) {
            return false;
        }

        $userRepo->setTotpLastCounter($userId, $counter);

        return true;
    }

    private function finishAdminLogin(Request $request): Response
    {
        $userId = (int) Session::get(self::PENDING_ADMIN_ID_KEY, 0);

        Session::forget(self::PENDING_ADMIN_ID_KEY);
        Session::forget(self::PENDING_ADMIN_EMAIL_KEY);

        return $this->finishLogin($userId, $request);
    }

    // ── internals ───────────────────────────────────────────────────────

    private function finishLogin(int $userId, Request $request): Response
    {
        $userRepo = new UserRepo();

        // Session fixation: rotate the id the moment the identity changes.
        Session::regenerate();
        Session::put('user_id', $userId);
        Session::put('_ua', $request->uaHash());

        $userRepo->touchLogin($userId);

        AuditService::log('auth.login_succeeded', 'user', $userId, 'user', $userId, [], $request->ipHash(), $request->uaHash());

        $next = $this->safeNext((string) Session::get('_next', ''));
        Session::forget('_next');

        Session::notify('success', 'স্বাগতম!');

        return $this->redirect($next ?: '/app');
    }

    private function issueResetLink(int $userId, string $email, Request $request): void
    {
        $selector = bin2hex(random_bytes(10));
        $verifier = bin2hex(random_bytes(32));

        (new PasswordResetRepo())->create(
            $userId,
            $selector,
            password_hash($verifier, PASSWORD_DEFAULT),
            self::RESET_TOKEN_TTL,
            $request->ipHash()
        );

        $resetUrl = rtrim((string) config('app.url'), '/') . '/reset-password/' . $selector . $verifier;

        Notifier::passwordReset($email, $resetUrl);

        AuditService::log('auth.password_reset_requested', 'user', $userId, 'user', $userId, [], $request->ipHash());
    }

    /** @return array{0:?string,1:?string} [selector, verifier] or [null, null] for a malformed token */
    private function splitToken(string $token): array
    {
        if (!preg_match('/^[a-f0-9]{84}$/', $token)) {
            return [null, null];
        }
        return [substr($token, 0, 20), substr($token, 20)];
    }

    private function findLiveReset(?string $selector, ?string $verifier): ?array
    {
        if ($selector === null || $verifier === null) {
            return null;
        }

        $row = (new PasswordResetRepo())->findLiveBySelector($selector);
        if ($row === null || !password_verify($verifier, (string) $row['verifier_hash'])) {
            return null;
        }

        return $row;
    }

    /** Only same-site absolute paths may be used as a post-login redirect. */
    private function safeNext(string $next): string
    {
        if ($next === '' || !str_starts_with($next, '/') || str_starts_with($next, '//')) {
            return '';
        }
        return preg_match('#^/[A-Za-z0-9/_\-]{0,140}$#', $next) === 1 ? $next : '';
    }
}
