-- Книги — основа знаний Риты (D-309r; полка — rita_shelf: rita_book уже занята произведениями для пересказа, Rita/docs/66-BOOKS-SELF-LEARNING.md): полка прочитанного и опыт проектирования,
-- извлечённый из книг (правила конструктора и порядок проектирования). Всё из книги — со статусом и цитатой;
-- закрепление — по числу независимых книг (одна — hypothesis, две — stage, три — кандидат в law через RitaLearned).
-- Метка строк — имя файла.

CREATE TABLE IF NOT EXISTS rita_shelf (
  id        VARCHAR(80) PRIMARY KEY,      -- хеш файла
  title     VARCHAR(300) NOT NULL,
  author    VARCHAR(200) DEFAULT NULL,
  topic     VARCHAR(120) DEFAULT NULL,
  sentences INTEGER NOT NULL DEFAULT 0,
  rules     INTEGER NOT NULL DEFAULT 0,  -- извлечено правил и шагов проектирования
  at        VARCHAR(30) NOT NULL
);

-- Правило конструктора: условие → решение → обоснование, с цитатой. key — подпись правила (вид + понятия), по ней
-- одинаковые правила из разных книг складываются.
CREATE TABLE IF NOT EXISTS rita_design_rule (
  id       VARCHAR(40) PRIMARY KEY,       -- хеш(книга, номер предложения)
  book     VARCHAR(80) NOT NULL,
  n        INTEGER NOT NULL,              -- номер предложения в книге
  kind     VARCHAR(20) NOT NULL,          -- rule | step | limit
  rule_key VARCHAR(200) NOT NULL,         -- вид + леммы понятий по алфавиту
  subjects VARCHAR(300) NOT NULL,         -- понятия правила (леммы)
  numbers  VARCHAR(200) DEFAULT NULL,     -- числа правила
  quote    TEXT NOT NULL,
  status   VARCHAR(20) NOT NULL DEFAULT 'hypothesis',
  at       VARCHAR(30) NOT NULL
);
CREATE INDEX IF NOT EXISTS rita_design_rule_key ON rita_design_rule (rule_key);

DELETE FROM rita_order WHERE tbl IN ('book.design_cue', 'book.promote', 'decode.provider', 'book.quality', 'self.books', 'self.books_say') AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  -- Признаки опыта проектирования в предложении: оборот → вид (rule — как делать, limit — чего нельзя, step — порядок).
  ('book.design_cue', 1, 1, 'рекомендуется', 'rule', 'совет конструктора'),
  ('book.design_cue', 1, 2, 'следует', 'rule', 'предписание'),
  ('book.design_cue', 1, 3, 'принимают', 'rule', 'принятое значение'),
  ('book.design_cue', 1, 4, 'выбирают', 'rule', 'выбор величины'),
  ('book.design_cue', 1, 5, 'должна быть', 'rule', 'требование'),
  ('book.design_cue', 1, 6, 'должен быть', 'rule', 'требование'),
  ('book.design_cue', 1, 7, 'должно быть', 'rule', 'требование'),
  ('book.design_cue', 1, 8, 'делают', 'rule', 'обычная практика'),
  ('book.design_cue', 1, 9, 'не допускается', 'limit', 'запрет'),
  ('book.design_cue', 1, 10, 'не рекомендуется', 'limit', 'нежелательно'),
  ('book.design_cue', 1, 11, 'нельзя', 'limit', 'запрет'),
  ('book.design_cue', 1, 12, 'не менее', 'limit', 'нижняя граница'),
  ('book.design_cue', 1, 13, 'не более', 'limit', 'верхняя граница'),
  ('book.design_cue', 1, 17, 'допускается', 'limit', 'допуск'),
  ('book.design_cue', 1, 18, 'допускаются', 'limit', 'допуск'),
  ('book.design_cue', 1, 19, 'разрешается', 'limit', 'допуск'),
  ('book.design_cue', 1, 14, 'сначала', 'step', 'начало порядка работ'),
  ('book.design_cue', 1, 15, 'затем', 'step', 'следующий шаг'),
  ('book.design_cue', 1, 16, 'после этого', 'step', 'следующий шаг'),
  -- Качество предложения: испорченный текстовый слой («З а п о с л е д н и е») и склейки страниц — не правило.
  ('book.quality', 1, 1, 'max_subjects', '12', 'понятий в правиле больше — склейка, а не правило'),
  ('book.quality', 1, 2, 'max_single', '0.25', 'доля однобуквенных слов выше — испорченный текст'),
  ('book.quality', 1, 3, 'max_chars', '400', 'предложение длиннее — склейка'),
  ('book.quality', 1, 4, 'single_ok', 'в, с, к, и, а, о, у, я', 'однобуквенные слова языка — не признак испорченного текста'),
  -- Закрепление: сколько независимых книг нужно для статуса.
  ('book.promote', 1, 1, 'stage', '2', 'правило подтвердили две книги'),
  ('book.promote', 1, 2, 'law', '3', 'три книги — кандидат в закон (через ворота RitaLearned)'),
  -- Коннектор декодирования (D-311r, RitaDecode): поставщики по порядку; dir — команда ({mac} — собранный поставщик
  -- macOS, {file}, {from}, {pages}). Собственный модуль зрения Риты — новой строкой с тем же контрактом.
  ('decode.provider', 1, 1, 'mac', '{mac} {file} --from={from} --pages={pages}', 'бесплатные модули macOS: текстовый слой PDF (PDFKit), распознавание сканов и картинок (Vision, ru/en)'),
  -- Разговор о прочитанном (D-311r): слово вопроса ко мне → что отвечать (books — полка книг, source — откуда знаю).
  ('self.books', 1, 1, 'прочитать', 'books', 'что ты прочитала?'),
  ('self.books', 1, 2, 'читать', 'books', 'что ты читала?'),
  ('self.books', 1, 3, 'откуда', 'source', 'откуда ты это знаешь?'),
  -- Слова ответа (%d, %s — числа и списки).
  ('self.books_say', 1, 1, 'read', 'Я прочитала книг: %d. Последние: %s — в скобках, сколько правил проектирования из каждой выписала.', NULL),
  ('self.books_say', 1, 2, 'rules', 'Всего правил и шагов проектирования: %d, из них подтверждены другой книгой: %d.', NULL),
  ('self.books_say', 1, 3, 'none', 'Пока ни одной книги не прочитала. Дай мне книгу — я выпишу из неё опыт проектирования и запомню, откуда он.', NULL),
  ('self.books_say', 1, 4, 'from_books', 'Это я прочитала в книгах: %s.', NULL),
  ('self.books_say', 1, 5, 'from_world', 'Это из моей картины мира: %s.', NULL),
  ('self.books_say', 1, 6, 'hedge', 'Но это пока предположение — подтверждено не всеми источниками.', NULL),
  ('self.books_say', 1, 7, 'no_source', 'Я ещё ничего не сказала, о чём можно спросить «откуда».', NULL);
