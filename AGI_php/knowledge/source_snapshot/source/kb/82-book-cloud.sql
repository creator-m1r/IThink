-- 82. Очередь облачной читальни (D-671m): книги, которые читают исполнители rita-farm.
-- Одна книга — одна строка; аренда на 10 минут, пульс раз в минуту, просроченная аренда возвращается
-- в очередь следующим claim. Журнал cloud_event — кто, когда, что взял, закрыл, отпустил и почему.

PRAGMA journal_mode = WAL;

CREATE TABLE IF NOT EXISTS cloud_book (
  id         TEXT PRIMARY KEY,               -- латинский ярлык файла (slug), как rita_book.id
  file       TEXT NOT NULL UNIQUE,           -- абсолютный путь к PDF/DjVu/txt
  title      TEXT,
  pages      INTEGER,
  status     TEXT NOT NULL DEFAULT 'queued', -- queued|claimed|done|failed|skipped
  worker     TEXT,
  model      TEXT,
  claimed_at TEXT,
  heartbeat  TEXT,
  expires_at TEXT,
  done_at    TEXT,
  claims     INTEGER NOT NULL DEFAULT 0,
  prio       INTEGER NOT NULL DEFAULT 100,   -- порядок чтения: меньше — раньше (биология, физика, математика)
  note       TEXT
);

CREATE INDEX IF NOT EXISTS cloud_book_status ON cloud_book(status, id);

CREATE TABLE IF NOT EXISTS cloud_event (
  id     INTEGER PRIMARY KEY AUTOINCREMENT,
  at     TEXT NOT NULL,
  worker TEXT,
  book   TEXT,
  kind   TEXT NOT NULL,                      -- claim|heartbeat|release|done|error|note
  text   TEXT
);
