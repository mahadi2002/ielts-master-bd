# Development

## Setup

1. Any LAMP-shaped local stack works — XAMPP is what this was built against.
2. Create the database and run migrations + seeds:
   ```
   php database/migrate.php --fresh --seed
   ```
   `--fresh` drops and recreates the schema — refused outright when
   `APP_ENV=production`, so it's safe to reach for locally without thinking
   twice.
3. Copy `.env.example` to `.env`, generate `APP_KEY` and `HASH_PEPPER`:
   ```
   php -r "echo base64_encode(random_bytes(32)), PHP_EOL;"
   ```
   Run that twice — `APP_KEY` and `HASH_PEPPER` must be different values.
   Nothing else needs a real credential to run locally; there's no external
   service in the loop.
4. Run it:
   ```
   php -S 127.0.0.1:8000 -t public public/router-dev.php
   ```
   `router-dev.php` exists only so the built-in server serves static assets
   under `public/assets/` the way Apache/`.htaccess` does in production —
   without it every asset request would fall through to the front
   controller and 404.

## Signing in without setting anything up

Login is plain email + password — nothing external to fake. The seed data
(`database/seeds/admin.php`) includes two accounts, both already active so
`/login` can be exercised immediately:

- `demo@shobdobeej.test` / `ChangeMe123!` — a plain user, `role = 'user'`.
- `admin@shobdobeej.test` / `ChangeMe123!` — `role = 'admin'`, so logging in
  redirects into the TOTP second factor first (`/admin/totp/enroll` the
  first time, `/admin/totp/verify` after). Change or delete both before any
  real deployment.

For the admin TOTP step, `App\Support\Totp` exposes the current dev code
right on the enroll/verify page whenever `APP_DEBUG=true`
(`AuthController::totpEnrollForm()` / `totpVerifyForm()` pass it to the
view as `devCode`) — no authenticator app needed locally. There's also a
universal dev bypass code, `123456`, which is accepted in place of the real
code as long as `APP_DEBUG=true` (`AuthController::DEV_TOTP_CODE`); it is
never accepted in production.

## Running cron manually

Each script refuses to run outside `PHP_SAPI === 'cli'` and takes its own
`flock()`, so it's safe to just run them directly while testing:

```
php cron/study_tasks.php
php cron/cleanup.php
```

## Before calling a change done

- `php -l` every touched file.
- `php tests/smoke.php` — a handful of plain assertions against the real
  security primitives (CSRF token round-trip, `Crypto` encrypt/decrypt +
  blind-index determinism, SM-2 scheduling math), not mocked collaborators.
- Actually drive the feature in a browser — fill in the form, click the
  button, read what comes back. Passing lint and a clean review aren't the
  same claim as "this was watched working."
- `grep -rn "§\|spec §\|per the plan"` — a sweep for leftover citations from
  planning docs that shouldn't appear in code comments or in `docs/`.

## Code style

Comments explain *why*, never *what* — a well-named function already says
what it does. Nothing should read like it's quoting an internal spec or
narrating an automated build step; write it the way you'd explain the
decision to a teammate who's looking at this file a year from now with no
other context.
