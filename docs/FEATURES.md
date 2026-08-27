# Features

This is a free product — every feature below is gated by having an account
and being logged in (`RequireAuth`), nothing more. There is no
subscription, billing, or payment step anywhere in the app.

## Free tier (no account needed)

- **Dictionary search** — full word definitions, capped at 10 lookups/day
  per IP. This is the SEO surface; it needs to actually be useful on its
  own, not a teaser for the teaser.
- **Guide library index + excerpts** — real, useful summaries. The full
  guide body is the only thing gated behind login.
- **Word of the day + a sample quiz question** on the landing page.

## Requires a free account (login only, no payment)

- **Study session** (`/app/session`) — one interleaved card stack that
  blends new-word intro cards with due spaced-repetition review cards
  (Anki/Duolingo-style), sized against whatever's left of today's goal
  (`users.daily_goal_count`, default 5). A "new" card marks the word
  learned and advances the goal (`POST /app/learn/mark`); a "review" card
  submits an SM-2 rating (`POST /app/review/answer`). The older separate
  `/app/learn` and `/app/review` pages still exist as routes and just
  redirect here.
- **Spaced repetition** — SM-2 scheduling. A word rated "easy" gets a
  longer interval; "again"/"hard" resets it to daily review. See
  `SpacedRepetitionService`.
- **Quiz** (`/app/quiz`) — MCQ and fill-in-the-blank, drawn from words
  already in progress. A correct answer also counts toward the daily goal.
- **Exclusive word reward** — completing the daily goal unlocks one
  `is_exclusive` word, weighted toward the user's `target_band`, with a
  fallback to the next band down if that band's pool is empty. See
  `ExclusiveWordService`.
- **Streak** — increments on same-day-or-next-day completion; a single
  missed day is covered automatically if a freeze is available (one
  refills per week); anything past that resets to 1.
- **Word catalog browse** (`/app/words`) — the full, non-exclusive
  catalog, filterable by band.
- **Guide library, full body** (`/app/guides`).
- **Study calendar** (`/app/calendar`) — a month grid, completed-goal days
  lit up. The reason to open the app on a day you don't otherwise need
  anything reviewed.
- **Ask-a-question** (`/app/qa`) — submit a question about a word or IELTS
  in general; an admin answers it; answered questions are visible to
  everyone in the app.
- **Dashboard** (`/app`) — streak, today's ring, weekly activity, weak
  words (low ease-factor), quiz accuracy, and a small set of earned badges
  (streak milestones, collection size, mastery count, accuracy).

## Support

- **Contact form → admin inbox**, not just an audit-log entry. New
  messages get a best-effort email heads-up (`SUPPORT_EMAIL` in `.env`) but
  the admin inbox at `/admin/contact` is the actual source of truth —
  states are `new / read / resolved`.

## Admin

- Word / guide CRUD.
- Answer open questions.
- User search by email, status changes (`active`/`blocked`).
- Dashboard: word/user counts, new-users-this-week, open-question count,
  exclusive-word pool health per band, audit log viewer.
- Sign-in is the same email+password `/login` flow as everyone, plus a
  TOTP second factor specifically for `role = 'admin'` accounts — see
  SECURITY.md's Admin 2FA section.

## Known open items

- **Seed word list** — the 213 words in `database/seeds/content.php`
  (166 free-tier + 47 exclusive-reward) are an author-written set built for
  development. They need to be replaced with a properly licensed/curated
  list before launch — not hallucinated definitions on a product people
  use.
- **Guide library size** — 7 guides across the 6 categories
  (`writing_task1` has 2 guides, everything else has 1). Each category
  needs several more before this reads as a real library instead of a
  sampler.
- **Bangla copy review** — a native Bangla speaker still needs to read
  through all the word/guide copy before this goes live.
- **Quiz distractor quality** — one MCQ + one fill-in-the-blank per word,
  generated mechanically. The MCQ's distractors are drawn from other
  same-band words' synonyms rather than static filler, but this is still
  algorithmically generated, not hand-tuned. See `TODO.md` for the full,
  current list of open items.
