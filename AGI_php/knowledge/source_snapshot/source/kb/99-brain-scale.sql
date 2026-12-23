-- Слои масштаба контекста (Rita/docs/39-COMPREHEND.md, раздел 13; RitaScale): как человек видит мир — глазом, в
-- микроскоп, в телескоп. Слой сущности — метка у неё или у её рода (наследуется по is_a), иначе по размеру
-- (rita_measure), иначе человек. Меток — только корни родов: остальное выводится.
CREATE TABLE IF NOT EXISTS rita_scale (
  id      VARCHAR(12) NOT NULL PRIMARY KEY,
  n       INTEGER NOT NULL,          -- порядок: мельче — меньше
  title_ru VARCHAR(60) NOT NULL,
  min_m   REAL NOT NULL,             -- размер от (м)
  max_m   REAL NOT NULL,             -- размер до (м)
  tool_ru VARCHAR(60) NOT NULL,      -- чем увидеть
  note_ru TEXT
);
CREATE TABLE IF NOT EXISTS rita_scale_anchor (
  concept VARCHAR(60) NOT NULL PRIMARY KEY,
  scale   VARCHAR(12) NOT NULL,
  note_ru TEXT
);
DELETE FROM rita_scale;
INSERT INTO rita_scale (id, n, title_ru, min_m, max_m, tool_ru, note_ru) VALUES
  ('atom', 1, 'атомы и молекулы', 0, 1e-8, 'спектроскоп и электронный микроскоп', NULL),
  ('micro', 2, 'микромир: клетки, бактерии, вирусы', 1e-8, 1e-4, 'микроскоп', NULL),
  ('human', 3, 'мир человека: то, что видно глазом', 1e-4, 1e4, 'глаз', 'слой по умолчанию'),
  ('geo', 4, 'масштаб планеты: материки, океаны', 1e4, 1e8, 'карта и спутник', NULL),
  ('cosmic', 5, 'космос: звёзды, планеты, галактики', 1e8, 1e300, 'телескоп', NULL);
DELETE FROM rita_scale_anchor;
INSERT INTO rita_scale_anchor (concept, scale, note_ru) VALUES
  ('obj:atom', 'atom', NULL), ('obj:molecule', 'atom', NULL),
  ('obj:cell', 'micro', NULL), ('obj:microorganism', 'micro', NULL), ('obj:virus', 'micro', NULL),
  ('obj:human', 'human', NULL),
  ('obj:planet', 'cosmic', 'планета как небесное тело — в телескоп'), ('obj:celestial_body', 'cosmic', NULL),
  ('obj:star', 'cosmic', NULL), ('obj:galaxy', 'cosmic', NULL);
-- Смена слоя по слову реплики (лемма): слой или «finer» (мельче) / «coarser» (крупнее).
DELETE FROM rita_order WHERE tbl = 'scale.word' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('scale.word', 1, 1, 'микроскоп', 'micro', NULL), ('scale.word', 1, 2, 'микромир', 'micro', NULL),
  ('scale.word', 1, 3, 'телескоп', 'cosmic', NULL), ('scale.word', 1, 4, 'космос', 'cosmic', NULL),
  ('scale.word', 1, 5, 'вселенная', 'cosmic', NULL), ('scale.word', 1, 6, 'атом', 'atom', NULL),
  ('scale.word', 1, 7, 'молекула', 'atom', NULL), ('scale.word', 1, 8, 'глаз', 'human', NULL),
  ('scale.word', 1, 9, 'планета', 'geo', NULL), ('scale.word', 1, 10, 'приблизить', 'finer', NULL), ('scale.word', 1, 12, 'приблизь', 'finer', NULL), ('scale.word', 1, 13, 'отдали', 'coarser', NULL),
  ('scale.word', 1, 11, 'отдалить', 'coarser', NULL);
-- «Смотрю в масштабе: микромир — микроскоп».
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n = 4897;
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'scale_set';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 4897, 'kind = scale_set', 'out:scale_set', NULL, 'смена слоя масштаба контекста', 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'scale_set', 1, 'w:Смотрю', 'cap', 'req', 'Смотрю в масштабе: микромир: клетки, бактерии, вирусы — микроскоп'),
  ('ru', 'scale_set', 2, 'w:в', '', 'req', NULL),
  ('ru', 'scale_set', 3, 'w:масштабе', '', 'req', NULL),
  ('ru', 'scale_set', 4, 'p::', '', 'req', NULL),
  ('ru', 'scale_set', 5, 's:title', '', 'req', NULL),
  ('ru', 'scale_set', 6, 'p:—', '', 'req', NULL),
  ('ru', 'scale_set', 7, 's:tool', '', 'req', NULL);

-- Химический элемент — слой атомов (кислород в составе воды — атомы, а не газ в комнате).
REPLACE INTO rita_scale_anchor (concept, scale, note_ru) VALUES ('obj:chemical_element', 'atom', NULL), ('obj:bacteria', 'micro', NULL), ('obj:microbe', 'micro', NULL);

-- Слои контейнера сущности: факты, относящиеся именно к этой сущности в этом слое масштаба (состав воды — атомы
-- водорода и кислорода; микрофлора кефира — бактерии). Род передаёт свои строки видам, вид уточняет или отменяет
-- (rel = lacks). Пишет Рита сама (RitaScale::put) из понятого и прочитанного; источник и статус — у каждой строки.
CREATE TABLE IF NOT EXISTS rita_entity_layer (
  concept VARCHAR(60) NOT NULL,
  scale   VARCHAR(12) NOT NULL,
  rel     VARCHAR(24) NOT NULL,     -- has_part, made_of, contains, lacks, property
  obj     VARCHAR(80) NOT NULL,     -- сущность или значение
  qty     TEXT,                     -- количество: 2, «около 10⁶ в 1 мл»
  status  VARCHAR(12) NOT NULL DEFAULT 'given',
  source  VARCHAR(160) NOT NULL,
  PRIMARY KEY (concept, scale, rel, obj)
);

-- Ответ в слое контекста: знание контейнера предмета именно в этом слое; пусто — честно.
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n IN (5007, 5017);
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('scale_facts', 'scale_empty');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 5007, 'kind = scale_facts', 'out:scale_facts', NULL, 'знание предмета в слое контекста', 'human', NULL),
  ('speak.construction', 1, 5017, 'kind = scale_empty', 'out:scale_empty', NULL, 'в слое контекста о предмете пока ничего', 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'scale_facts', 1, 'w:В', 'cap', 'req', 'В слое «атомы и молекулы»: водород (2), кислород'),
  ('ru', 'scale_facts', 2, 'w:слое', '', 'req', NULL),
  ('ru', 'scale_facts', 3, 'q:title', '', 'req', NULL),
  ('ru', 'scale_facts', 4, 'p::', '', 'req', NULL),
  ('ru', 'scale_facts', 5, 's:facts', '', 'req', NULL),
  ('ru', 'scale_empty', 1, 'w:В', 'cap', 'req', 'В слое «микромир» об этом я пока ничего не знаю'),
  ('ru', 'scale_empty', 2, 'w:слое', '', 'req', NULL),
  ('ru', 'scale_empty', 3, 'q:title', '', 'req', NULL),
  ('ru', 'scale_empty', 4, 'w:об', '', 'req', NULL),
  ('ru', 'scale_empty', 5, 'w:этом', '', 'req', NULL),
  ('ru', 'scale_empty', 6, 'w:я', '', 'req', NULL),
  ('ru', 'scale_empty', 7, 'w:пока', '', 'req', NULL),
  ('ru', 'scale_empty', 8, 'w:ничего', '', 'req', NULL),
  ('ru', 'scale_empty', 9, 'w:не', '', 'req', NULL),
  ('ru', 'scale_empty', 10, 'v:знать', 'subj=speaker', 'req', NULL);

-- Исследование состава (RitaCompose): обратная проекция — составляющая → сущности, которые её содержат, на любой глубине
-- состава и в слое масштаба. Строится по запросу исследования, пересобирается при смене ревизии памяти.
CREATE TABLE IF NOT EXISTS rita_compose_index (
  component VARCHAR(80) NOT NULL,
  entity    VARCHAR(80) NOT NULL,
  depth     INTEGER NOT NULL,       -- 1 — прямая часть, 2 — часть части …
  layer     VARCHAR(12),            -- слой масштаба составляющей в этом составе
  path      TEXT,                   -- entity>…>component
  PRIMARY KEY (component, entity)
);
