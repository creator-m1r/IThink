-- Сущности, связи и факты графа знаний.
CREATE TABLE IF NOT EXISTS rita_entity (
  id VARCHAR(60) PRIMARY KEY, kind VARCHAR(16) NOT NULL, title_ru VARCHAR(200) NOT NULL,
  gender VARCHAR(4), note_ru TEXT
);
CREATE TABLE IF NOT EXISTS rita_link (
  from_id VARCHAR(60) NOT NULL, to_id VARCHAR(60) NOT NULL, rel VARCHAR(20) NOT NULL,
  w REAL NOT NULL DEFAULT 1, PRIMARY KEY (from_id, to_id, rel)
);
CREATE TABLE IF NOT EXISTS rita_fact (
  id VARCHAR(60) PRIMARY KEY, subject VARCHAR(60) NOT NULL, predicate VARCHAR(20) NOT NULL,
  object VARCHAR(200) NOT NULL, src VARCHAR(12) NOT NULL DEFAULT 'kb'
);

-- Правила детерминированного вывода.
CREATE TABLE IF NOT EXISTS rita_reason (
  id VARCHAR(30) PRIMARY KEY,
  kind VARCHAR(16) NOT NULL,
  name_ru VARCHAR(80) NOT NULL,
  rule TEXT NOT NULL,
  note_ru TEXT
);

-- Шаблоны ответов на вопросы.
CREATE TABLE IF NOT EXISTS rita_answer_tpl (
  id VARCHAR(30) PRIMARY KEY,
  template TEXT NOT NULL,
  note_ru TEXT
);
