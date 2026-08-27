-- 005_support.sql — contact/support inbox

CREATE TABLE IF NOT EXISTS contact_messages (
  id            BIGINT          AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(80)     NOT NULL,
  contact       VARCHAR(120)    NOT NULL,               -- phone or email, as typed — not the account msisdn
  message       TEXT            NOT NULL,
  status        VARCHAR(20)     NOT NULL DEFAULT 'new' CHECK (status IN ('new','read','resolved')),
  ip_hash       CHAR(64)        DEFAULT NULL,
  resolved_by   BIGINT          DEFAULT NULL,           -- users.id of the role=admin account that resolved it
  resolved_at   TIMESTAMP       NULL DEFAULT NULL,
  created_at    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_contact_status ON contact_messages (status, created_at);
