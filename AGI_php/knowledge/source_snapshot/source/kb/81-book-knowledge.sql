-- 81. Знания из книг (D-240m): Алиса читает книги, Рита хранит прочитанное подробно — с книгой, страницей,
-- предложением-источником и дословной цитатой. Это подробный слой; в картину мира (rita_concept, rita_relation,
-- rita_essence) знание переносится отдельным шагом (Rita/tools/alice-books.mjs sync) и только вставками со своей
-- меткой источника alice:book:<книга>:<предложение> — записанное человеком и Ритой не меняется.
--
-- Книга и её текст: rita_book (реестр, уже есть) → rita_book_page (страницы) → rita_book_sentence (предложения).
-- Знание: rita_book_claim (одно утверждение = одна строка) и rita_book_term (понятие с определением).
-- Перенесённое в картину мира отмечается в rita_book_sync, чтобы не писать дважды.

CREATE TABLE IF NOT EXISTS rita_book_page (
  book      VARCHAR(80) NOT NULL,              -- rita_book.id
  page      INTEGER NOT NULL,                  -- номер страницы в файле
  text      TEXT NOT NULL,                     -- текст страницы (слой PDF или распознанный)
  chars     INTEGER NOT NULL DEFAULT 0,
  how       VARCHAR(8) NOT NULL DEFAULT 'text',-- text — текстовый слой, ocr — распознано
  at        VARCHAR(30) NOT NULL,
  PRIMARY KEY (book, page)
);

CREATE TABLE IF NOT EXISTS rita_book_sentence (
  book      VARCHAR(80) NOT NULL,
  n         INTEGER NOT NULL,                  -- сквозной номер предложения в книге
  page      INTEGER NOT NULL,
  chapter   VARCHAR(200),                      -- ближайший заголовок страницы
  text      TEXT NOT NULL,
  chars     INTEGER NOT NULL DEFAULT 0,
  kind      VARCHAR(12) NOT NULL DEFAULT 'text',-- text | definition | rule | formula | task
  status    VARCHAR(12) NOT NULL DEFAULT 'new', -- new | read | empty
  at        VARCHAR(30) NOT NULL,
  PRIMARY KEY (book, n)
);
CREATE INDEX IF NOT EXISTS rita_book_sentence_page ON rita_book_sentence (book, page);

CREATE TABLE IF NOT EXISTS rita_book_term (
  id        INTEGER PRIMARY KEY,
  book      VARCHAR(80) NOT NULL,
  name      VARCHAR(200) NOT NULL,             -- как названо в книге
  lemma     VARCHAR(120),                      -- именительный падеж (если названо в косвенном)
  definition TEXT,                             -- «X — это …»
  genus     VARCHAR(120),                      -- род из определения
  domain    VARCHAR(60),                       -- область (если понятна)
  sentence  INTEGER,                           -- rita_book_sentence.n
  page      INTEGER,
  quote     TEXT,                              -- дословная фраза
  status    VARCHAR(12) NOT NULL DEFAULT 'new',-- new | linked | skipped
  at        VARCHAR(30) NOT NULL,
  UNIQUE (book, name, definition)
);

CREATE TABLE IF NOT EXISTS rita_book_claim (
  id        INTEGER PRIMARY KEY,
  book      VARCHAR(80) NOT NULL,
  sentence  INTEGER NOT NULL,                  -- rita_book_sentence.n
  page      INTEGER NOT NULL,
  subject   VARCHAR(200) NOT NULL,             -- понятие
  rel       VARCHAR(30) NOT NULL,              -- is_a | part_of | has_part | made_of | used_for | has_prop | has_quality | measured_in | formula
  object    VARCHAR(200) NOT NULL DEFAULT '',
  note_ru   TEXT NOT NULL DEFAULT '',          -- как сказано в книге, кратко
  quote     TEXT NOT NULL DEFAULT '',          -- дословная фраза-источник
  confidence REAL NOT NULL DEFAULT 0.5,
  model     VARCHAR(60) NOT NULL DEFAULT '',
  run       VARCHAR(60) NOT NULL DEFAULT '',
  status    VARCHAR(12) NOT NULL DEFAULT 'new',-- new | linked | rejected
  why       VARCHAR(200),                      -- причина отказа (правило или проверка)
  at        VARCHAR(30) NOT NULL,
  UNIQUE (book, sentence, subject, rel, object)
);
CREATE INDEX IF NOT EXISTS rita_book_claim_status ON rita_book_claim (status, book);

-- Перенесённое в картину мира: чтобы повторный sync не писал одно и то же.
CREATE TABLE IF NOT EXISTS rita_book_sync (
  item      VARCHAR(200) PRIMARY KEY,          -- essence:<concept>|<n> | rel:<subj>|<rel>|<obj>
  book      VARCHAR(80) NOT NULL,
  concept   VARCHAR(80) NOT NULL,
  at        VARCHAR(30) NOT NULL
);
