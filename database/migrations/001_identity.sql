-- 001_identity.sql — users, auth (email + password), password resets
--
-- No separate admin table: staff sign in the same email+password way as
-- everyone else, distinguished only by role, plus a TOTP second factor for
-- role='admin' accounts (see totp_secret_encrypted below).

CREATE TABLE IF NOT EXISTS users (
  id                 BIGINT           AUTO_INCREMENT PRIMARY KEY,
  email              VARCHAR(191)     NOT NULL,
  password_hash      VARCHAR(255)     NOT NULL,        -- password_hash() — never plaintext
  display_name       VARCHAR(80)      DEFAULT NULL,
  target_band        DECIMAL(2,1)     DEFAULT NULL,     -- e.g. 7.0
  daily_goal_type    TEXT             NOT NULL DEFAULT 'words' CHECK (daily_goal_type IN ('words','quiz_questions')),
  daily_goal_count   SMALLINT         NOT NULL DEFAULT 5 CHECK (daily_goal_count >= 0),
  role               VARCHAR(10)      NOT NULL DEFAULT 'user' CHECK (role IN ('user','admin')),
  status             VARCHAR(20)      NOT NULL DEFAULT 'active' CHECK (status IN ('active','blocked')),
  locale             CHAR(2)          NOT NULL DEFAULT 'bn',
  -- TOTP second factor — only ever set for role='admin' accounts (enrollment
  -- is offered the first time an admin-role account signs in after this
  -- column existed). NULL means "not enrolled yet", not "no 2FA required".
  totp_secret_encrypted TEXT          DEFAULT NULL,     -- base64(iv|tag|ciphertext), AES-256-GCM — see Crypto
  totp_enrolled_at   TIMESTAMP        NULL DEFAULT NULL,
  -- Time-step counter (floor(unix_time / 30)) of the last TOTP code this
  -- account was accepted on, so an intercepted code can't be replayed again
  -- within its own ±1 step validity window — see 010_totp_replay_protection.sql
  -- and App\Support\Totp::matchedCounter(). NULL until the first successful
  -- verification.
  totp_last_counter BIGINT           DEFAULT NULL,
  created_at         TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  last_login_at      TIMESTAMP        NULL DEFAULT NULL,
  anonymized_at      TIMESTAMP        NULL DEFAULT NULL,
  CONSTRAINT uq_users_email UNIQUE (email)
);
CREATE INDEX idx_users_status ON users (status);
CREATE INDEX idx_users_role ON users (role);

-- One-time tokens for the "forgot password" flow, selector/verifier split
-- (the mailed link is selector+verifier concatenated): `selector` is an
-- indexed, guessable-but-useless lookup key, `verifier_hash` is
-- password_hash() of the verifier half — so a lookup never needs to hash-
-- scan every live row, and a database dump alone can't forge a working link.
CREATE TABLE IF NOT EXISTS password_resets (
  id            BIGINT          AUTO_INCREMENT PRIMARY KEY,
  user_id       BIGINT          NOT NULL,
  selector      CHAR(20)        NOT NULL,
  verifier_hash VARCHAR(255)    NOT NULL,
  ip_hash       CHAR(64)        DEFAULT NULL,
  used_at       TIMESTAMP       NULL DEFAULT NULL,
  expires_at    DATETIME        NOT NULL,
  created_at    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT uq_pwreset_selector UNIQUE (selector),
  CONSTRAINT fk_pwreset_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE INDEX idx_pwreset_user ON password_resets (user_id, used_at, expires_at);
