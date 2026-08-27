-- 003_user_data.sql — learning progress, SRS state, streaks, UGC (Q&A)

CREATE TABLE IF NOT EXISTS user_word_progress (
  id                 BIGINT          AUTO_INCREMENT PRIMARY KEY,
  user_id            BIGINT          NOT NULL,
  word_id            BIGINT          NOT NULL,
  status             VARCHAR(20)     NOT NULL DEFAULT 'new' CHECK (status IN ('new','learning','review','mastered')),
  ease_factor        DECIMAL(4,2)    NOT NULL DEFAULT 2.50,
  interval_days      INTEGER         NOT NULL DEFAULT 1 CHECK (interval_days >= 0),
  repetitions        INTEGER         NOT NULL DEFAULT 0 CHECK (repetitions >= 0),
  next_review_date   DATE            NOT NULL,
  last_reviewed_at   TIMESTAMP       NULL DEFAULT NULL,
  CONSTRAINT uq_progress_user_word UNIQUE (user_id, word_id),
  CONSTRAINT fk_uwp_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_uwp_word FOREIGN KEY (word_id) REFERENCES words(id) ON DELETE CASCADE
);
CREATE INDEX idx_review_queue ON user_word_progress (user_id, next_review_date);

CREATE TABLE IF NOT EXISTS daily_progress (
  id                 BIGINT          AUTO_INCREMENT PRIMARY KEY,
  user_id            BIGINT          NOT NULL,
  progress_date      DATE            NOT NULL,
  goal_target        SMALLINT        NOT NULL CHECK (goal_target >= 0),
  goal_achieved      SMALLINT        NOT NULL DEFAULT 0 CHECK (goal_achieved >= 0),
  goal_completed     SMALLINT        NOT NULL DEFAULT 0 CHECK (goal_completed IN (0,1)),
  exclusive_word_id  BIGINT          DEFAULT NULL,
  CONSTRAINT uq_progress_user_date UNIQUE (user_id, progress_date),
  CONSTRAINT fk_dp_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_dp_word FOREIGN KEY (exclusive_word_id) REFERENCES words(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS streaks (
  user_id             BIGINT          PRIMARY KEY,
  current_streak      INTEGER         NOT NULL DEFAULT 0,
  longest_streak      INTEGER         NOT NULL DEFAULT 0,
  freezes_available   SMALLINT        NOT NULL DEFAULT 1 CHECK (freezes_available >= 0),
  freezes_reset_at    DATE            DEFAULT NULL,     -- weekly refill
  last_completed_date DATE            DEFAULT NULL,
  CONSTRAINT fk_streaks_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS user_collection (
  user_id     BIGINT          NOT NULL,
  word_id     BIGINT          NOT NULL,
  unlocked_at TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, word_id),
  CONSTRAINT fk_uc_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_uc_word FOREIGN KEY (word_id) REFERENCES words(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS quiz_attempts (
  id           BIGINT          AUTO_INCREMENT PRIMARY KEY,
  user_id      BIGINT          NOT NULL,
  quiz_id      BIGINT          NOT NULL,
  is_correct   SMALLINT        NOT NULL CHECK (is_correct IN (0,1)),
  attempted_at TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_qa_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_qa_quiz FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);
CREATE INDEX idx_attempts_user_date ON quiz_attempts (user_id, attempted_at);

-- Ask-a-question UGC loop. Answers come from a users.role = 'admin' account,
-- not other users — this is moderated expert Q&A, not an open forum. Answers
-- are attributed to "the team" in the UI, not a specific phone number.
CREATE TABLE IF NOT EXISTS qa_questions (
  id          BIGINT          AUTO_INCREMENT PRIMARY KEY,
  user_id     BIGINT          NOT NULL,
  word_id     BIGINT          DEFAULT NULL, -- optional — the word this question is about
  title       VARCHAR(200)    NOT NULL,
  body        TEXT            NOT NULL,
  status      VARCHAR(20)     NOT NULL DEFAULT 'open' CHECK (status IN ('open','answered')),
  answer      TEXT            DEFAULT NULL,
  answered_by BIGINT          DEFAULT NULL, -- users.id of the admin who answered
  answered_at TIMESTAMP       NULL DEFAULT NULL,
  created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_qaq_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_qaq_word FOREIGN KEY (word_id) REFERENCES words(id) ON DELETE SET NULL,
  CONSTRAINT fk_qaq_answered_by FOREIGN KEY (answered_by) REFERENCES users(id) ON DELETE SET NULL
);
CREATE INDEX idx_qa_status ON qa_questions (status, created_at);
CREATE INDEX idx_qa_user ON qa_questions (user_id);
