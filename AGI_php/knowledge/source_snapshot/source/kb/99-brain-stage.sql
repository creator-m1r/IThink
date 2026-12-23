-- Песочница учителя (RitaStage, Rita/docs/45-TEACHER-STAGE.md, D-262r): отдельная область, куда Алиса и другие учителя
-- пишут понятия, определения, связи и правила, не трогая картину мира; проверка и перенос — RitaStage::review, transfer.
-- Живая база: в SQL-ветку переносится только перенесённое (как обычное выученное), песочница остаётся на машине.
CREATE TABLE IF NOT EXISTS rita_stage_concept (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  name        VARCHAR(120) NOT NULL,     -- «двоичный поиск»
  genus_text  VARCHAR(120) NOT NULL,     -- род словом: «алгоритм»
  genus_id    VARCHAR(80),               -- род, привязанный к картине мира
  existing_id VARCHAR(80),               -- понятие с этим именем уже есть — запись станет дополнением
  concept_id  VARCHAR(80),               -- куда перенесено
  domain      VARCHAR(60) NOT NULL DEFAULT '',
  definition  TEXT NOT NULL,
  teacher     VARCHAR(40) NOT NULL,      -- alice, человек, другая модель
  run         VARCHAR(40) NOT NULL,
  status      VARCHAR(12) NOT NULL,      -- pending | ok | check | rejected | transferred
  note        TEXT,
  at          VARCHAR(20)
);
CREATE TABLE IF NOT EXISTS rita_stage_relation (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  concept_id INTEGER NOT NULL,
  rel        VARCHAR(24) NOT NULL,
  obj_text   VARCHAR(120) NOT NULL,
  obj_id     VARCHAR(80),
  status     VARCHAR(12) NOT NULL,
  note       TEXT,
  at         VARCHAR(20)
);
CREATE TABLE IF NOT EXISTS rita_stage_rule (
  id      INTEGER PRIMARY KEY AUTOINCREMENT,
  kind    VARCHAR(16) NOT NULL,          -- definition | inference | syntax | algorithm | design | architecture | word | style | fact
  domain  VARCHAR(60) NOT NULL DEFAULT '',
  title   VARCHAR(200) NOT NULL,
  body    TEXT NOT NULL,
  example TEXT,
  teacher VARCHAR(40) NOT NULL,
  run     VARCHAR(40) NOT NULL,
  status  VARCHAR(12) NOT NULL,
  note    TEXT,
  at      VARCHAR(20)
);
-- Книга правил: перенесённые правила областей (программирование, рассуждение, язык) — знание, которым Рита пользуется
-- и которое проверяет на опыте; статус given → confirmed после проверки.
CREATE TABLE IF NOT EXISTS rita_rule_book (
  id      INTEGER PRIMARY KEY AUTOINCREMENT,
  kind    VARCHAR(16) NOT NULL,
  domain  VARCHAR(60) NOT NULL DEFAULT '',
  title   VARCHAR(200) NOT NULL,
  body    TEXT NOT NULL,
  example TEXT,
  status  VARCHAR(12) NOT NULL DEFAULT 'given',
  source  VARCHAR(120) NOT NULL
);
