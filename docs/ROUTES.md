# Routes

The full table lives in `app/routes.php` — this is a reading guide to it, not
a duplicate. Middleware keys: `csrf` `guest` `auth` `admin` `rl:<bucket>`.

## Public

Anyone can hit these, no session required. `/dictionary` and `/guides` are
the free-tier SEO surface — real, useful content, not clickbait, with the
full guide body gated behind login (no payment involved).

| Route | What it does |
|---|---|
| `GET /` | Landing page — word of the day, sample quiz |
| `GET /dictionary`, `/dictionary/{slug}` | Free word search, capped at 10 lookups/day per IP (`rl:dict_search`) |
| `GET /guides`, `/guides/{slug}` | Guide library — title + excerpt only |
| `GET /privacy`, `/terms`, `/about` | Static pages |
| `GET /contact`, `POST /contact` | Support form → `contact_messages`, not just an audit-log entry |
| `GET /sitemap.xml` | Generated from published words + guides |
| `GET /health` | Runs `SELECT 1` — what an uptime monitor hits |

## Auth (email + password)

| Route | What it does |
|---|---|
| `GET/POST /register` | Create an account (`guest` only) |
| `GET/POST /login` | Email + password sign-in (`guest` only). For a `role='admin'` account this redirects into the TOTP step below before a session is granted. |
| `POST /logout` | Ends the session |
| `GET/POST /forgot-password` | Request a reset link — same response whether or not the email exists |
| `GET/POST /reset-password/{slug}` | Consume the reset link (selector+verifier token), set a new password |

## Admin second factor (TOTP)

Reached only mid-login, after the password check but before a session is
granted, for `role = 'admin'` accounts specifically. `guest` applies here
the same way it does above — these are only reachable while
`Session::userId()` is still null.

| Route | What it does |
|---|---|
| `GET/POST /admin/totp/enroll` | First-time setup — shows the secret/QR once, requires one correct code before it's saved |
| `GET/POST /admin/totp/verify` | Every login after enrollment — 6-digit authenticator code |

## Gated app (`auth` only — no billing/subscription check)

| Route | What it does |
|---|---|
| `GET /app` | Dashboard — streak, today's goal, weekly activity, weak words, badges |
| `GET /app/session` | The blended learn+review card stack (interleaves new-word intro cards with due SM-2 review cards) |
| `GET /app/session/summary` | Polled once the on-page queue empties, to report the session-end streak delta |
| `GET /app/learn`, `GET /app/review` | Legacy paths — both redirect to `/app/session` (`SessionController@legacy`) |
| `POST /app/learn/mark` | Marks a word learned — still the endpoint the "new" cards in `/app/session` post to |
| `POST /app/review/answer` | Records an SM-2 review rating — still the endpoint the "review" cards in `/app/session` post to |
| `GET /app/words`, `/app/words/{slug}` | Full catalog browse + detail, filterable by band |
| `GET /app/quiz`, `POST /app/quiz/submit` | MCQ / fill-in-the-blank practice |
| `GET /app/collection` | Exclusive words unlocked so far |
| `GET /app/guides`, `/app/guides/{slug}` | Full guide body |
| `GET /app/calendar` | Monthly view of completed-goal days |
| `GET /app/qa`, `/app/qa/ask`, `POST /app/qa`, `/app/qa/{id}` | Ask-a-question loop (`rl:qa_post` on the POST) |

## Account (`auth` only)

| Route | What it does |
|---|---|
| `GET /account` | Account details |
| `POST /account/delete` | Anonymizes the account (see SECURITY.md) |

## Admin (`admin` — a `users.role = 'admin'` account, no separate login; optional IP allowlist)

Signs in through the same `/login` email+password flow as anyone, plus the
TOTP second factor above — the `admin` middleware only adds a role check
(and, if `ADMIN_IP_ALLOWLIST` is set, an IP check) on top of the ordinary
logged-in state. Signs out through the same `POST /logout` too.

| Route | What it does |
|---|---|
| `GET /admin` | Word/user counts, new-users-this-week, open questions, exclusive-pool alerts |
| `GET /admin/logs` | Audit log viewer |
| `/admin/words/*` | Word CRUD |
| `/admin/guides/*` | Guide CRUD |
| `/admin/qa/*` | Answer open questions |
| `/admin/users/*` | Search by email, change status (`active`/`blocked`) |
| `/admin/contact/*` | The support inbox — new / read / resolved |
