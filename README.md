# IELTS Master BD — শব্দ সোপান


<img src="https://raw.githubusercontent.com/mahadi2002/mahadi2002/main/assets/diagrams/ielts-master-bd.svg" width="100%" alt="IELTS Master BD: set a daily goal → learn new words → spaced repetition review → track streak"/>

Daily-goal IELTS vocabulary app for Bangladeshi learners: spaced-repetition
review, band-tagged word lists, quizzes, a guide library, a study calendar,
and an ask-a-question loop — a free account (email + password), no billing,
no OTP, no carrier involved.

## Stack

PHP 8.2+, zero Composer dependencies, hand-rolled MVC (Router, Middleware
pipeline, Controllers, Services, Repositories, plain-PHP Views). MySQL 8 /
MariaDB with `utf8mb4`, DB-backed sessions. No JS framework — vanilla,
deferred, no build step. No ORM — a thin PDO wrapper.

## Docs

- [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md) — request lifecycle, layers, what to know before touching Sessions/Crypto/TOTP
- [`docs/ROUTES.md`](docs/ROUTES.md) — the full route table, grouped by access level
- [`docs/DATABASE.md`](docs/DATABASE.md) — every table, migration by migration
- [`docs/FEATURES.md`](docs/FEATURES.md) — what's built, what's gated, what's still open
- [`docs/SECURITY.md`](docs/SECURITY.md) — password/TOTP handling, sessions, rate limiting, CSP, audit log
- [`docs/DEPLOYMENT.md`](docs/DEPLOYMENT.md) — shared-cPanel deploy steps, cron entries
- [`docs/DEVELOPMENT.md`](docs/DEVELOPMENT.md) — local setup, seeded demo accounts, running tests

## Quick start

```bash
cp .env.example .env
php -r "echo base64_encode(random_bytes(32)), PHP_EOL;"   # run twice: APP_KEY, HASH_PEPPER
php database/migrate.php --fresh --seed
php -S 127.0.0.1:8000 -t public public/router-dev.php
```

Open `http://127.0.0.1:8000`. `router-dev.php` (not `index.php`) is what
makes `php -S` fall through to static CSS/JS/images — Apache and nginx
handle that natively in production and never touch this file.

**Windows/PowerShell** needs two separate tabs — MySQL backgrounded, the
PHP server blocking its own tab (that's it actively serving, not stuck):

```powershell
Start-Process "C:\xampp\mysql\bin\mysqld.exe" -ArgumentList "--defaults-file=C:\xampp\mysql\bin\my.ini","--standalone"
C:\xampp\php\php.exe -S 127.0.0.1:8000 -t public public/router-dev.php
```

**Stopping it:** `Ctrl+C` in the PHP server's tab. MySQL is left running on
purpose (shared infrastructure) — `C:\xampp\mysql\bin\mysqladmin.exe -u
root shutdown` if you want it down too.

Full walkthrough, including the seeded demo accounts and the admin TOTP
dev-bypass code, is in [`docs/DEVELOPMENT.md`](docs/DEVELOPMENT.md).

## Known open items

Tracked plainly rather than glossed over — see the end of
[`docs/FEATURES.md`](docs/FEATURES.md#known-open-items): the seed word list
(213 words) is still author-written rather than a licensed catalog, the
guide library is still a sampler (7 guides across 6 categories), and a
native Bangla speaker still needs to review all the word/guide copy before
this goes live. See [`TODO.md`](TODO.md) for the full list.

## License

MIT — see [LICENSE](LICENSE).
