-- База сомнений (Rita/docs/DOUBTS.md, D-275r): сомнительные связи, противоречия, неточности, найденные любым исполнителем
-- (руководитель, Luna, DeepSeek, сессии Claude, проверка, сама Рита). Сомнительное не удаляют молча: его записывают сюда —
-- что, где, почему сомнительно, что сделано (оставлено, перенесено в другой слой, в карантин), — и владелец решает.
-- Строки — в Rita/kb/world/doubts/<исполнитель>.sql; карантин (убранное из живой памяти) — Rita/kb/doubts/quarantine/*.off.
-- Просмотр: php Rita/tools/doubts.php [--status=open] [--md].
CREATE TABLE IF NOT EXISTS rita_doubt (
  id        VARCHAR(60) PRIMARY KEY,     -- d:<исполнитель>:<коротко>
  kind      VARCHAR(20) NOT NULL,        -- link | concept | genus | probe | rule | contradiction | data
  subject   TEXT NOT NULL,               -- о чём: адреса понятий, связи
  why       TEXT NOT NULL,               -- почему сомнительно
  action    VARCHAR(20) NOT NULL,        -- kept (оставлено как есть) | moved (в другой слой) | quarantined | changed | asked
  now_at    TEXT NOT NULL,               -- где сейчас: файл, таблица, карантин
  layer     TEXT,                        -- какой слой смысла это может означать (намерение в контексте, сторона явления…)
  status    VARCHAR(12) NOT NULL DEFAULT 'open',   -- open | decided
  decision  TEXT,                        -- решение владельца и его слова
  found_by  VARCHAR(40) NOT NULL,        -- исполнитель (буква и цифра из tools/integrate/executors.json или имя)
  found_on  VARCHAR(10) NOT NULL,        -- дата ГГГГ-ММ-ДД
  source    VARCHAR(80) NOT NULL
);
