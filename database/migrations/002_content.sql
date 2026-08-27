-- 002_content.sql — words, quizzes, guides (the catalog + reference library)
--
-- FULLTEXT search is not translated — the app's word/guide search already
-- has a LIKE fallback, which is what's kept here.

CREATE TABLE IF NOT EXISTS words (
  id                BIGINT          AUTO_INCREMENT PRIMARY KEY,
  slug              VARCHAR(140)    NOT NULL,
  headword          VARCHAR(100)    NOT NULL,
  ipa               VARCHAR(100)    DEFAULT NULL,
  part_of_speech    VARCHAR(30)     DEFAULT NULL,
  definition_en     TEXT            NOT NULL,
  definition_bn     TEXT            DEFAULT NULL,
  example_sentence  TEXT            DEFAULT NULL,
  synonyms          JSON            DEFAULT NULL,       -- array of strings
  ielts_band_level  SMALLINT        NOT NULL CHECK (ielts_band_level >= 0), -- 6,7,8,9
  task_tag          TEXT            DEFAULT NULL CHECK (task_tag IS NULL OR task_tag IN ('task1','task2','speaking','general')),
  audio_url         VARCHAR(255)    DEFAULT NULL,
  is_exclusive      SMALLINT        NOT NULL DEFAULT 0 CHECK (is_exclusive IN (0,1)), -- reward-only pool
  frequency_rank    INTEGER         DEFAULT NULL,
  view_count        INTEGER         NOT NULL DEFAULT 0,
  created_at        TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT uq_words_slug UNIQUE (slug)
);
CREATE INDEX idx_band_exclusive ON words (ielts_band_level, is_exclusive);

CREATE TABLE IF NOT EXISTS quizzes (
  id             BIGINT          AUTO_INCREMENT PRIMARY KEY,
  word_id        BIGINT          NOT NULL,
  quiz_type      TEXT            NOT NULL CHECK (quiz_type IN ('mcq','fill_blank','synonym_match')),
  question       TEXT            NOT NULL,
  options        JSON            DEFAULT NULL,          -- for mcq/synonym_match
  correct_answer VARCHAR(255)    NOT NULL,
  CONSTRAINT fk_quiz_word FOREIGN KEY (word_id) REFERENCES words(id) ON DELETE CASCADE
);
CREATE INDEX idx_quiz_word ON quizzes (word_id);

CREATE TABLE IF NOT EXISTS guides (
  id              BIGINT          AUTO_INCREMENT PRIMARY KEY,
  slug            VARCHAR(140)    NOT NULL,
  title           VARCHAR(200)    NOT NULL,
  category        VARCHAR(20)     NOT NULL CHECK (category IN ('writing_task1','writing_task2','speaking','listening','reading','vocabulary')),
  excerpt         VARCHAR(300)    NOT NULL,             -- free-tier teaser, shown to everyone
  body_md         TEXT            NOT NULL,             -- gated — full body, markdown
  band_relevance  VARCHAR(20)     DEFAULT NULL,         -- e.g. "6-9", "7+"
  is_published    SMALLINT        NOT NULL DEFAULT 1 CHECK (is_published IN (0,1)),
  view_count      INTEGER         NOT NULL DEFAULT 0,
  published_at    TIMESTAMP       NULL DEFAULT NULL,
  created_at      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT uq_guides_slug UNIQUE (slug)
);
CREATE INDEX idx_guides_category ON guides (category, is_published);
