# Architecture

No framework here, which means no magic either — every request goes through
the same handful of files and you can trace it start to finish without
jumping into a vendor folder.

## Request lifecycle

Every request hits `public/index.php`. That's the only PHP file the web
server ever executes directly. It:

1. Loads `app/bootstrap.php` — sets up the autoloader, reads `.env`, checks
   a few things that would be bad to get wrong in production (debug mode
   on, missing/malformed `APP_KEY`/`HASH_PEPPER`), registers error handlers.
2. Builds a `Request` from the superglobals.
3. Starts the session (custom DB-backed handler, more on that below).
4. Hands the request to the `Router`, which matches it against the table in
   `app/routes.php` and runs whatever middleware that route lists, then
   calls the controller action.
5. Wraps the whole thing in a try/catch — an `HttpException` becomes the
   matching error page (404, 419, 429...), anything else becomes a generic
   500 with the real error only shown when `APP_DEBUG=true`.
6. Security headers get applied to the response right before it goes out,
   regardless of what happened above — even error pages get CSP/X-Frame-Options/etc.

There's no dependency injection container. Controllers `new` up whatever
Repository or Service they need directly. For an app this size that's
simpler to read than wiring everything through a container.

## Layers

```
Controllers/    thin — pull input, call a service or repo, pick a view
Controllers/Admin/  CRUD for every content type, the contact inbox, the
                audit-log viewer — gated by role, not a separate login
Services/       the actual business logic (SM-2 spaced-repetition
                scheduling, exclusive-word selection, streaks, daily-goal
                progress, calendar aggregation)
Repositories/   all the SQL lives here, nowhere else. Every query is a
                prepared statement. Sort columns are read from an allowlist
                in config/content.php, never taken from user input directly.
Core/           the framework-shaped stuff: Router, Request, Response,
                View, Db, Session, Csrf, Crypto, Validator, RateLimit,
                Logger, Markdown, Helpers.php (global functions)
Support/        standalone primitives with no framework dependency — Totp
                (RFC 6238) is the one example
Middleware/     one class per cross-cutting concern, chained per-route
```

Views are plain PHP with one enforced rule: anything printed goes through
`e()`. There's a tiny layout system (`View::render()` looks for
`$this->layout('layouts/whatever', [...])` at the top of a template and
wraps the rendered output in it) but no templating language, no compiler —
it's just PHP requiring PHP files with `extract()`'d variables.

## Things worth knowing before you touch them

**Sessions live in the database**, not in files. The whole reason for that:
account status changes — a password reset, an admin blocking an account —
need to kill access on the *next* request, not whenever PHP's garbage
collector gets around to expiring a file. `Session::revokeAllForUser()`
deletes the relevant `sessions` rows the moment that happens (called from
`AuthController::resetPassword()` and from `RequireAuth` when it catches a
now-blocked account mid-session), so the next request from that browser —
even mid-page — gets bounced. See `App\Core\Session`.

**Auth re-checks the account on every request, not just at login.**
`RequireAuth` (the middleware gating everything under `/app` and
`/account`) re-reads `users.status` from the database on every single
request — a session id being present isn't enough, the account behind it
also has to still be `active`. No cached flag, no "session exists = still
allowed" shortcut. Slightly more DB load, way harder to get wrong.

**Auth is email + password, with TOTP layered on top for admins only.**
`AuthController::login()` looks the account up by email, runs
`password_verify()` (always, even against a dummy hash when the email
doesn't exist, so the timing is the same either way — see SECURITY.md), and
for a `role = 'user'` account that's the whole story:
`Session::userId()` gets set and the request is done. For `role = 'admin'`,
login instead redirects into `/admin/totp/enroll` (first time) or
`/admin/totp/verify` (every time after) — `Session::userId()` stays unset
until a 6-digit authenticator-app code also verifies. See
`App\Support\Totp` and SECURITY.md's Admin 2FA section.

**Free and gated-by-login content are separate queries, not separate views
of the same query.** `GuideRepo::findTeaserBySlug()` never selects
`body_md`; `GuideRepo::findBySlug()` (full body) is only ever called from a
route behind `RequireAuth`. The same split applies to exclusive reward
words — `WordRepo::findPublicBySlug()` (used by the public `/dictionary`)
filters `is_exclusive = 0`, and `WordController::show()` checks the user
actually unlocked a given exclusive word (`CollectionRepo::has()`) before
showing it, 404ing otherwise exactly like a nonexistent slug would. This is
enforced at the query/controller level, not the template — a bug in a view
can't leak what was never fetched.

**There is no subscription/billing gate anywhere in this app.** Everything
under `/app` is gated purely by `RequireAuth` — having an account and being
logged in is the only requirement. The daily-goal exclusive-word reward
(`ExclusiveWordService`) is a gamification mechanic, not a paywall.

## Cron jobs

Three scripts in `cron/`, each wrapped in a file lock (`cron/_lock.php`,
`flock()`) so two overlapping runs don't double-process anything:

- `study_tasks.php` — daily at 00:15, breaks streaks for users who went
  quiet past their one-day freeze grace
- `cleanup.php` — daily at 03:00, purges old rate-limit rows, stale
  sessions, expired `audit_log` rows past the retention window, and expired
  `password_resets` rows
