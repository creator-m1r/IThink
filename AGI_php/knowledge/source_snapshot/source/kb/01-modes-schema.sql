-- Рита: данные двух режимов — переходные (Rita/docs/16-CURRENT-STATE.md). Таблицы намеренно простые: один SQL для MySQL и SQLite.
-- Столбцы v, w, value… сервер отдаёт числами (NUMERIC в RitaEngine.php) — текстовые значения так не называть.
CREATE TABLE IF NOT EXISTS rita_mode (
  k VARCHAR(40) PRIMARY KEY,
  setting VARCHAR(120) NOT NULL,
  title_ru VARCHAR(160),
  note_ru TEXT
);

CREATE TABLE IF NOT EXISTS rita_funnel_alias (
  kind VARCHAR(20) NOT NULL,
  from_value VARCHAR(120) NOT NULL,
  to_value VARCHAR(120) NOT NULL,
  source VARCHAR(40),
  w REAL NOT NULL DEFAULT 1,
  PRIMARY KEY (kind, from_value)
);

CREATE TABLE IF NOT EXISTS rita_requirement (
  name VARCHAR(40) PRIMARY KEY,
  type VARCHAR(20) NOT NULL,
  required VARCHAR(8) NOT NULL DEFAULT '0',
  cues TEXT,
  title_ru VARCHAR(160) NOT NULL,
  note_ru TEXT
);

CREATE TABLE IF NOT EXISTS rita_dialog_rule (
  id VARCHAR(40) PRIMARY KEY,
  kind VARCHAR(20) NOT NULL,
  pattern TEXT NOT NULL,
  response TEXT NOT NULL,
  confirm VARCHAR(8) NOT NULL DEFAULT '1'
);

CREATE TABLE IF NOT EXISTS rita_decision_criterion (
  name VARCHAR(40) PRIMARY KEY,
  direction VARCHAR(8) NOT NULL DEFAULT 'min',
  weight REAL NOT NULL DEFAULT 1,
  title_ru VARCHAR(160) NOT NULL,
  note_ru TEXT
);
