# Security

## Passwords

Stored as `password_hash()` (bcrypt), never plaintext, never logged.
`AuthController::login()` always calls `password_verify()` — even against a
hardcoded dummy hash when the submitted email doesn't match any account —
so the response time doesn't leak whether an email is registered. Failed
logins and unknown emails get the identical generic message
("ভুল Email অথবা Password").

## Sessions

DB-backed (`sessions` table), not files. See ARCHITECTURE.md for why —
short version, a password reset or an account getting blocked has to kill
access on the *next* request, and only a DB row can be invalidated that
fast (`Session::revokeAllForUser()`).

Sessions are bound to a UA hash, not an IP — mobile IPs on this network
rotate constantly, and IP-binding would log real users out mid-session.
Session id is regenerated on every successful login (fixation defense),
and a session is force-expired past `SESSION_ABSOLUTE_DAYS` regardless of
activity.

## Password reset

Selector/verifier split (`password_resets` table): the mailed link is
`selector + verifier` concatenated, `selector` is an indexed lookup key and
`verifier_hash` is `password_hash()` of the verifier half — so a lookup
never needs to hash-scan every live row, and a database dump alone can't
forge a working reset link. TTL is 30 minutes, single-use (`used_at`), and
completing a reset calls `Session::revokeAllForUser()` — a lapsed session on
another device doesn't survive a password change. `POST /forgot-password`
always returns the same "if that email exists, a link was sent" message
regardless of whether it does.

## Admin 2FA (TOTP)

`role = 'admin'` accounts sign in through the identical email+password
`/login` flow everyone else uses — there is no separate staff login — but
`Session::userId()` stays unset for a `role='admin'` account until a
6-digit TOTP code also verifies (RFC 6238, HMAC-SHA1, 30s step,
hand-rolled in `App\Support\Totp`, zero Composer dependencies, compatible
with any standard authenticator app). First-time visitors enroll a new
secret at `/admin/totp/enroll` (shown once as a QR-scannable `otpauth://`
URI); everyone after that verifies at `/admin/totp/verify`. The secret is
stored AES-256-GCM encrypted (`users.totp_secret_encrypted`, `App\Core\Crypto`)
— readable only with `APP_KEY`.

**Replay protection:** a TOTP window tolerates ±1 step (90s) of clock
drift, which would otherwise let an intercepted code be replayed
repeatedly for the rest of that window. `users.totp_last_counter` records
the time-step counter of the last code this account was accepted on, and
`AuthController::totpVerifyAndConsume()` rejects any code whose counter
isn't strictly newer.

In development (`APP_DEBUG=true`), the enroll/verify screens display the
current valid code and a universal bypass code `123456` is also accepted
(`AuthController::DEV_TOTP_CODE`) — neither path is reachable when
`APP_DEBUG=false`.

Regular users never see any of this; the whole branch only triggers for
`role = 'admin'`.

## Rate limiting

MySQL-backed fixed windows (`rate_limits` table, `App\Core\RateLimit`) — no
Redis assumption. Current buckets (`RateLimit::BUCKETS`):

| Bucket | Limit | Window | Block |
|---|---|---|---|
| `login` (IP-keyed) | 10 | 15 min | 15 min |
| `login_email` (email blind-index-keyed) | 5 | 15 min | 30 min |
| `register` | 5 | 1 hour | 1 hour |
| `password_reset` | 3 | 1 hour | 1 hour |
| `admin_totp` | 5 | 15 min | 1 hour |
| `qa_post` (user-id-keyed) | 5 | 1 day | 1 day |
| `dict_search` | 10 | 1 day | 1 day |
| `contact` | 3 | 1 hour | 1 hour |

Login is throttled on **both** the requesting IP (`login`) and the
identity being logged into (`login_email`, keyed by a blind index of the
normalized email via `Crypto::blindIndex()`) — IP-only throttling would
lock out an entire shared network over one bad actor on it. `admin_totp`
throttles harder than a normal login despite the smaller admin user base,
because brute-forcing a 6-digit code across the ~3 valid 30s windows is
otherwise cheap.

## Bot mitigation

Honeypot field (`website`, hidden via CSS, a bot's autofill catches it)
plus a minimum-fill-time check (2 seconds from page render to submit) on
the contact form (`HomeController::submitContact()`). No CAPTCHA; it's a
worse experience for a real user on a slow connection for no real gain
against a targeted bot.

## CSRF

Every state-changing POST route carries `csrf` middleware, no exceptions —
including "internal-only" admin forms.

## Content Security Policy

`script-src 'self'; style-src 'self'`, no `unsafe-inline` anywhere. That
means:

- No inline `<script>` blocks or `onclick=""` attributes — every behavior is
  wired up from `app.js` via `addEventListener` and `data-*` attributes.
- No `style=""` attributes for a dynamic value (a progress-bar width, a
  chart-bar height). Those go through `data-bar-height` and a matching
  `element.style.property = value` line in JS — CSP governs the HTML
  attribute and inline `<style>` blocks, not a script setting a CSSOM
  property directly, so this is the CSP-safe way to do it.

## Audit log

`audit_log` — append-only, for anything that touches identity: account
registration, login success/failure, logout, password-reset request and
completion, admin TOTP enrollment/verification/failure, account deletion,
contact-form submissions, admin content-management actions.
`AuditService::scrub()` strips `password`/`otp`/`code` (and a couple of
legacy keys) from `meta` even if a caller passes them by accident — an
audit log that could leak the thing it's auditing access to wouldn't be
much of one.

## Account deletion

`UserRepo::anonymize()` rewrites `email` to a random, non-reversible
`deleted+{id}-{random}@anon.local` value, blanks `password_hash`, sets
`status = 'blocked'`, and stamps `anonymized_at` — the row itself is never
deleted, because `quiz_attempts`, `user_word_progress`, and other tables
foreign-key to it and that learning history has to survive account
deletion. `AccountController::destroy()` (`POST /account/delete`) is the
user-triggered path; there is currently no automatic cron equivalent for
inactive accounts.
