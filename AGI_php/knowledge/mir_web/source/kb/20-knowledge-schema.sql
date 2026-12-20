-- SOURCE SNAPSHOT from creator-m1r/mir_web:Rita/kb/20-knowledge-schema.sql
-- Source blob: 09ed57c78acb14cdea30fe4f730f2ab85206cb02
-- Historical/basic Rita schema. Do NOT execute in the IThink Memory Core database.
-- Import through a reviewed adapter after schema/version reconciliation.

CREATE TABLE IF NOT EXISTS rita_entity (
  id VARCHAR(60) PRIMARY KEY,
  kind VARCHAR(16) NOT NULL,
  title_ru VARCHAR(200) NOT NULL,
  gender VARCHAR(4),
  note_ru TEXT
);

CREATE TABLE IF NOT EXISTS rita_link (
  from_id VARCHAR(60) NOT NULL,
  to_id VARCHAR(60) NOT NULL,
  rel VARCHAR(20) NOT NULL,
  w REAL NOT NULL DEFAULT 1,
  PRIMARY KEY (from_id, to_id, rel)
);

CREATE TABLE IF NOT EXISTS rita_fact (
  id VARCHAR(60) PRIMARY KEY,
  subject VARCHAR(60) NOT NULL,
  predicate VARCHAR(20) NOT NULL,
  object VARCHAR(200) NOT NULL,
  src VARCHAR(12) NOT NULL DEFAULT 'kb'
);

CREATE TABLE IF NOT EXISTS rita_story_tpl (
  id VARCHAR(30) PRIMARY KEY,
  kind VARCHAR(16) NOT NULL,
  template TEXT NOT NULL,
  note_ru TEXT
);

CREATE TABLE IF NOT EXISTS rita_book (
  id VARCHAR(60) PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  author VARCHAR(60),
  genre VARCHAR(40),
  year INTEGER,
  themes TEXT,
  plot TEXT,
  note_ru TEXT
);

CREATE TABLE IF NOT EXISTS rita_formula (
  id VARCHAR(30) PRIMARY KEY,
  kind VARCHAR(12) NOT NULL,
  name_ru VARCHAR(80) NOT NULL,
  expr TEXT NOT NULL,
  vars TEXT NOT NULL,
  units TEXT
);

CREATE TABLE IF NOT EXISTS rita_solver (
  id VARCHAR(30) PRIMARY KEY,
  kind VARCHAR(12) NOT NULL,
  name_ru VARCHAR(80) NOT NULL,
  note_ru TEXT
);
