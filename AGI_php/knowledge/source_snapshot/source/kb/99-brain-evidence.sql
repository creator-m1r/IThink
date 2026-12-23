-- Вес-доказательство (RitaEvidence, Rita/docs/51-ENTITY-MODEL.md, этапы 1–3 и 7, D-273r): аналог весов LLM — у каждой
-- строки памяти счётчики «подтверждено / опровергнуто» с источниками. Ключ — адрес строки в формате следа мысли
-- (RitaTrace): rita_relation:obj:table|is_a|obj:furniture, rita_essence:obj:cat, rita_cross_member:<группа>|<понятие>.
-- События пишутся один раз (ключ: адрес, источник, ссылка); сводка пересчитывается из событий — повторяемо.

CREATE TABLE IF NOT EXISTS rita_evidence_event (
  addr    VARCHAR(255) NOT NULL,
  source  VARCHAR(80) NOT NULL,     -- кто свидетельствует: verdict:world:cross/xnat, probe:world:botany, eval, solver, human
  ref     VARCHAR(200) NOT NULL,    -- на чём: группа, вопрос, реплика эталона
  kind    VARCHAR(20) NOT NULL,     -- verdict | probe | eval | solver | human | mask
  sign    INTEGER NOT NULL,         -- +1 подтверждение, −1 опровержение
  share   REAL NOT NULL,            -- доля: у вины по следу — 1 / число ячеек следа
  at      VARCHAR(20) NOT NULL,
  PRIMARY KEY (addr, source, ref)
);
CREATE TABLE IF NOT EXISTS rita_evidence (
  addr    VARCHAR(255) PRIMARY KEY,
  support REAL NOT NULL,
  refute  REAL NOT NULL,
  sources INTEGER NOT NULL,         -- независимых источников подтверждения
  weight  REAL NOT NULL,            -- (support + 1) / (support + refute + 2) с доверием источникам
  status  VARCHAR(12) NOT NULL,     -- candidate | confirmed | doubtful | rejected
  updated VARCHAR(20) NOT NULL
);
-- Доверие к источнику по опыту (этап 3): сколько его свидетельств совпало с итогом строки и сколько нет.
CREATE TABLE IF NOT EXISTS rita_source_trust (
  source  VARCHAR(80) PRIMARY KEY,
  agree   INTEGER NOT NULL,
  disagree INTEGER NOT NULL,
  trust   REAL NOT NULL
);

DELETE FROM rita_order WHERE tbl = 'entity.method' AND version = 1;
INSERT INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('entity.method', 1, 1, 'confirm_weight', '0.8', 'подтверждено: вес не ниже и не меньше двух независимых источников'),
  ('entity.method', 1, 2, 'confirm_sources', '2', 'независимых источников для «подтверждено»'),
  ('entity.method', 1, 3, 'doubt_weight', '0.35', 'сомнительно: вес не выше — в ответе с пометкой или не говорится'),
  ('entity.method', 1, 4, 'reject_weight', '0.2', 'отвергнуто: вес не выше и опровержений не меньше reject_refute'),
  ('entity.method', 1, 5, 'reject_refute', '3', 'опровержений (в долях) для «отвергнуто»'),
  ('entity.method', 1, 6, 'trust_min', '0.2', 'доверие источнику не ниже — даже у ошибающегося голос не нулевой'),
  ('entity.method', 1, 7, 'blame_cells_max', '60', 'след длиннее — вина раздаётся только первым ячейкам (шум)');

-- Журнал ошибок (этап 6, аналог функции потерь): ответ не совпал с мерилом. trace — адреса ячеек следа (JSON).
CREATE TABLE IF NOT EXISTS rita_error (
  id       INTEGER PRIMARY KEY AUTOINCREMENT,
  at       VARCHAR(20) NOT NULL,
  kind     VARCHAR(20) NOT NULL,      -- probe | eval | verdict | solver | human | mask
  source   VARCHAR(80) NOT NULL,
  ref      VARCHAR(200) NOT NULL,
  input    TEXT NOT NULL,
  expected TEXT NOT NULL,
  got      TEXT NOT NULL,
  trace    TEXT NOT NULL,
  status   VARCHAR(12) NOT NULL       -- open | fixed (шаг исправления помог) | wontfix
);
