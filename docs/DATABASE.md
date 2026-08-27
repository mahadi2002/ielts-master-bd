# Database

MySQL 8 / MariaDB 10.4+, `utf8mb4_unicode_ci` throughout. Migrations are
plain numbered `.sql` files in `database/migrations/`, applied in order by
`database/migrate.php`. There's no migration framework — each file is just
`CREATE TABLE IF NOT EXISTS`, run once and tracked in a `migrations` table.

This history went through a major refactor partway through: the original
schema had users identified by phone number, a carrier-billing subscription
state machine, and OTP login. Migrations `006` through `010` document that
refactor, but — because nothing had been deployed yet at the time — they
don't `ALTER` a live schema. Instead each one folds its change directly into
the base `CREATE TABLE` in `001_identity.sql` (or `004_ops.sql`) and stays
in the migration list purely so the numbering/history is traceable. The
tables below describe the schema as it actually exists today, i.e. after
that folding.

## 001_identity.sql — users, auth, password resets

- **users** — identified by `email` (UNIQUE) + `password_hash`
  (`password_hash()`, never plaintext). `role` is `'user'` or `'admin'` —
  there is no separate staff table; an admin is a user whose account has
  this flag set, and signs in through the identical email+password `/login`
  flow as everyone else. `status` is `'active'` or `'blocked'` (no
  `'pending'` — there's no activation step to be pending on). Three columns
  exist purely for the admin TOTP second factor and are `NULL` for every
  `role = 'user'` row: `totp_secret_encrypted` (AES-256-GCM ciphertext, see
  SECURITY.md), `totp_enrolled_at`, and `totp_last_counter` (the time-step
  counter of the last accepted TOTP code, added by `010_totp_replay_protection.sql`
  to stop a code from being replayed within its own ±1 step validity
  window — see `App\Support\Totp::matchedCounter()` and
  `AuthController::totpVerifyAndConsume()`).
- **password_resets** — the "forgot password" flow, selector/verifier split:
  the mailed link is `selector + verifier` concatenated, `selector` is an
  indexed lookup key and `verifier_hash` is `password_hash()` of the
  verifier half, so a lookup never needs to hash-scan every live row and a
  database dump alone can't forge a working reset link. `expires_at` is 30
  minutes out from creation (`AuthController::RESET_TOKEN_TTL`), `used_at`
  marks single-use.

Removed by `009_remove_subscription_billing.sql` (never actually deployed,
so this is documentation of the change, not a live drop): `subscriptions`,
`charge_transactions`. Removed by `008_email_password_auth.sql`:
`otp_requests`, and the old `msisdn_hash` / `msisdn_enc` / `msisdn_last4` /
`operator` columns on `users`.

## 002_content.sql — the catalog

- **words** — the vocabulary catalog. `is_exclusive = 1` marks the
  reward-only pool that `ExclusiveWordService` draws from; those rows are
  never returned by the public dictionary search or the gated catalog
  browse, only unlocked one at a time by completing a daily goal.
- **quizzes** — MCQ / fill-in-the-blank / synonym-match questions, one word
  can have several.
- **guides** — `excerpt` is the free teaser (always safe to `SELECT *`),
  `body_md` is the column gated behind login. See ARCHITECTURE.md for how
  the query split keeps that column out of the public code path entirely.

## 003_user_data.sql — progress, streaks, the UGC loop

- **user_word_progress** — one row per (user, word), the SM-2 state:
  `ease_factor`, `interval_days`, `repetitions`, `next_review_date`. See
  `App\Services\SpacedRepetitionService`.
- **daily_progress** — one row per (user, date), created lazily on first
  activity of the day. `goal_completed` flips once, `exclusive_word_id`
  records what was unlocked.
- **streaks** — `freezes_available` refills weekly; `study_tasks.php`
  (cron) breaks a streak that's gone more than one day past its grace.
- **user_collection** — the unlocked exclusive words, one row per unlock.
- **quiz_attempts** — every attempt, correct or not, for accuracy stats.
- **qa_questions** — the ask-a-question loop. `answered_by` is the
  `users.id` of whichever `role = 'admin'` account answered, but the UI
  never shows who specifically — answers are attributed to "the team," not
  an individual. This is moderated expert Q&A, not an open forum.

## 004_ops.sql — sessions, security

- **sessions** — DB-backed, see ARCHITECTURE.md for why.
- **rate_limits** — fixed-window counters, one row per bucket+key+window.
  See `App\Core\RateLimit::BUCKETS` / SECURITY.md for the current bucket
  list.
- **audit_log** — append-only. `meta` is JSON but the app never puts a
  password, a TOTP code, or anything else sensitive in it, even by
  accident — see `AuditService::scrub()`.
- **admin_alerts** — raised by `ExclusiveWordService` when a band's reward
  pool drops under ~14 unclaimed words, so someone notices before it runs
  dry mid-reward.

Removed by `009_remove_subscription_billing.sql`: **webhook_events** (every
inbound carrier-billing callback) and **jobs** (a minimal queue table whose
only job type was applying a webhook event) — both existed solely to
support the old billing flow; `cron/queue_worker.php`, which drained
`jobs`, was deleted along with them.

## 005_support.sql — contact inbox

- **contact_messages** — `status` is `new → read → resolved`. This is the
  actual support channel; the audit log records that a message came in, but
  this table is what the admin UI reads from.
