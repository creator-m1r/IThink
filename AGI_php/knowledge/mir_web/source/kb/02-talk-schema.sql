-- Рита: разговор (этап «Свободное общение»). Один SQL для SQLite и MySQL: CREATE TABLE IF NOT EXISTS, ключи VARCHAR.
-- Признаки реплик — регулярные выражения по нормализованному тексту (нижний регистр, ё → е). Ответы и то, что Рита
-- знает о себе, — рядом (78-talk.sql). Код (Rita/js/rita-talk.mjs) только разбирает фразу и собирает ответ.
CREATE TABLE IF NOT EXISTS rita_talk_act (
  id VARCHAR(60) PRIMARY KEY,
  act VARCHAR(30) NOT NULL,
  pattern TEXT NOT NULL,
  w REAL NOT NULL DEFAULT 1,
  note_ru TEXT
);

CREATE TABLE IF NOT EXISTS rita_talk_reply (
  id VARCHAR(60) PRIMARY KEY,
  act VARCHAR(30) NOT NULL,
  cond VARCHAR(120) NOT NULL DEFAULT '',
  text TEXT NOT NULL,
  ord INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS rita_self (
  k VARCHAR(60) PRIMARY KEY,
  v TEXT NOT NULL,
  note_ru TEXT
);
