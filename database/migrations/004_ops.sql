-- 004_ops.sql — sessions, security, admin alerts

-- One session shape for everyone — admin is a users.role value, not a
-- separate identity, so there is no admin_id column here.
CREATE TABLE IF NOT EXISTS sessions (
  id            CHAR(64)        PRIMARY KEY,
  user_id       BIGINT          DEFAULT NULL,
  ip_hash       CHAR(64)        DEFAULT NULL,
  ua_hash       CHAR(64)        DEFAULT NULL,
  payload       TEXT            NOT NULL,
  last_activity INTEGER         NOT NULL,
  created_at    INTEGER         NOT NULL
);
CREATE INDEX idx_sess_user ON sessions (user_id);
CREATE INDEX idx_sess_gc ON sessions (last_activity);

CREATE TABLE IF NOT EXISTS rate_limits (
  bucket        VARCHAR(150)    PRIMARY KEY,           -- e.g. otp_request:0:ip:<hash>
  hits          INTEGER         NOT NULL DEFAULT 0,
  window_start  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  blocked_until TIMESTAMP       NULL DEFAULT NULL
);
CREATE INDEX idx_rl_window ON rate_limits (window_start);

CREATE TABLE IF NOT EXISTS audit_log (
  id         BIGINT          AUTO_INCREMENT PRIMARY KEY,
  actor_type VARCHAR(10)     NOT NULL DEFAULT 'system' CHECK (actor_type IN ('user','admin','system','gateway')),
  actor_id   BIGINT          DEFAULT NULL,
  action     VARCHAR(60)     NOT NULL,                 -- otp.sent, sub.activated, charge.failed, admin.word.updated
  entity     VARCHAR(40)     DEFAULT NULL,
  entity_id  BIGINT          DEFAULT NULL,
  ip_hash    CHAR(64)        DEFAULT NULL,
  ua_hash    CHAR(64)        DEFAULT NULL,
  meta       JSON            DEFAULT NULL,              -- NEVER store full msisdn or otp here
  created_at TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_audit_actor ON audit_log (actor_type, actor_id, created_at);
CREATE INDEX idx_audit_action ON audit_log (action, created_at);

-- Guards ExclusiveWordService's reward pool from silently running dry per band.
CREATE TABLE IF NOT EXISTS admin_alerts (
  id         BIGINT          AUTO_INCREMENT PRIMARY KEY,
  alert_type VARCHAR(50)     NOT NULL,                  -- exclusive_pool_low, exclusive_pool_empty
  context    JSON            DEFAULT NULL,
  resolved   SMALLINT        NOT NULL DEFAULT 0 CHECK (resolved IN (0,1)),
  created_at TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_alerts_unresolved ON admin_alerts (resolved, alert_type);
