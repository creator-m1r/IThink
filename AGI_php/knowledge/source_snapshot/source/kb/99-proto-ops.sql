-- ВНИМАНИЕ: файл грузится тестами суперпозиции сам по себе, без общей схемы. Строки rita_order (нормы главного
-- инженера и др.) сюда не класть — их место Rita/kb/99-chief-engineer.sql.
-- Операторы и виды слотов движка суперпозиции классов (Rita/docs/79-GENERATIVE-PROTOTYPING.md, ступени 2–6;
-- Rita/ai-engineer/14-IMPL-SYNTHESIS-AND-SUPERPOSITION.md). Код — порядок мышления (RitaWorldClass, RitaSlotAligner),
-- эти строки — данные: какие связи картины мира считаются переменной класса, наборные они или единственные,
-- выравниваются ли слоты частей по функциональной роли. Движок читает постоянную картину мира только на чтение.

CREATE TABLE IF NOT EXISTS rita_proto_slot_kind (
  rel        VARCHAR(30) NOT NULL,
  kind       VARCHAR(16) NOT NULL,   -- part | purpose | material | ability | quality | need
  set_valued INTEGER     NOT NULL DEFAULT 1,   -- 1 — в слоте набор значений, 0 — одно значение (спор решается долей)
  func_role  INTEGER     NOT NULL DEFAULT 0,   -- 1 — значения слота выравниваются по функциональной роли части
  ord        INTEGER     NOT NULL,
  title_ru   VARCHAR(80) NOT NULL,
  source     VARCHAR(80) NOT NULL,
  PRIMARY KEY (rel)
);

REPLACE INTO rita_proto_slot_kind (rel, kind, set_valued, func_role, ord, title_ru, source) VALUES
  ('has_part',   'part',     1, 1, 1, 'части',            'kb:99-proto-ops'),
  ('part_of',    'part',     1, 1, 2, 'части',            'kb:99-proto-ops'),
  ('used_for',   'purpose',  1, 0, 3, 'назначение',       'kb:99-proto-ops'),
  ('can',        'ability',  1, 0, 4, 'умения',           'kb:99-proto-ops'),
  ('made_of',    'material', 0, 0, 5, 'материал',         'kb:99-proto-ops'),
  ('made_from',  'material', 0, 0, 6, 'материал',         'kb:99-proto-ops'),
  ('has_prop',   'quality',  1, 0, 7, 'свойства',         'kb:99-proto-ops'),
  ('has_quality','quality',  1, 0, 8, 'свойства',         'kb:99-proto-ops'),
  ('needs',      'need',     1, 0, 9, 'что нужно',        'kb:99-proto-ops');

-- Нормы свёртки суперпозиции (том 09, раздел 2.2–2.3): числа поиска — данные, в PHP только порядок перебора.
-- adapter — штраф за добавленный переходный узел; nodes — предел узлов перебора A* (бюджет), чтобы не зависнуть.
CREATE TABLE IF NOT EXISTS rita_proto_weight (
  key_name VARCHAR(40) NOT NULL PRIMARY KEY,
  num      DOUBLE      NOT NULL,
  title_ru VARCHAR(120) NOT NULL,
  source   VARCHAR(80)  NOT NULL
);

REPLACE INTO rita_proto_weight (key_name, num, title_ru, source) VALUES
  ('adapter', 0.5,  'штраф за добавленный переходный узел свёртки',              'kb:99-proto-ops'),
  ('nodes',   2000, 'предел узлов перебора свёрток (бюджет), чтобы не зависнуть', 'kb:99-proto-ops');

-- Операторы мутации ступени 6 (Rita/docs/79-GENERATIVE-PROTOTYPING.md, раздел 4; Rita/ai-engineer/03-GENERATIVE-SYNTHESIS.md,
-- раздел 3.4; Rita/ai-engineer/11-CODEBASE-BLUEPRINT-40K.md, файл 22). Оператор — данные: к какому виду слота он
-- применим (или any), какое действие выполняет (replace_neighbor | split | merge | invert | shift), порядок перебора и
-- границы величины. Разрешение физического противоречия (opposite_of/disjoint) — не выбор значения, а именно мутация.
CREATE TABLE IF NOT EXISTS rita_proto_op (
  id       VARCHAR(40) NOT NULL,
  kind     VARCHAR(16) NOT NULL,   -- part | purpose | material | ability | quality | need | measure | any
  action   VARCHAR(24) NOT NULL,   -- replace_neighbor | split | merge | invert | shift
  ord      INTEGER     NOT NULL,
  lo       DOUBLE      NOT NULL DEFAULT 0,   -- нижняя граница величины (для shift) или наименьшее число узлов (для split)
  hi       DOUBLE      NOT NULL DEFAULT 0,   -- верхняя граница величины (для shift) или наибольшее число узлов (для split)
  title_ru VARCHAR(180) NOT NULL,
  source   VARCHAR(80)  NOT NULL,
  PRIMARY KEY (id)
);

REPLACE INTO rita_proto_op (id, kind, action, ord, lo, hi, title_ru, source) VALUES
  ('op:replace_neighbor', 'any',     'replace_neighbor', 1,  0,  0,  'заменить значение соседом по роду, снимающим противоположность',        'kb:99-proto-ops'),
  ('op:split_support',    'part',    'split',            2,  1,  4,  'разделить одну нагруженную опору на две разнесённые',                   'kb:99-proto-ops'),
  ('op:split_zone',       'quality', 'split',            3,  1,  4,  'развести противоположные свойства по разным зонам узла',                'kb:99-proto-ops'),
  ('op:merge_carrier',    'part',    'merge',            4,  0,  0,  'объединить раму и кожух в несущий корпус-монокок',                      'kb:99-proto-ops'),
  ('op:parallel_stages',  'purpose', 'invert',           5,  0,  0,  'заменить последовательную обработку параллельной каруселью',            'kb:99-proto-ops'),
  ('op:invert_motion',    'quality', 'invert',           6,  0,  0,  'инвертировать движение: перемещать ракурс вокруг тяжёлой детали',       'kb:99-proto-ops'),
  ('op:shift_magnitude',  'measure', 'shift',            7, 10, 30,  'сдвинуть величину к известной границе допустимого диапазона',           'kb:99-proto-ops');

-- Каскады главного инженера (Rita/brain/core/engineer/RitaChiefEngineer.php; Rita/ai-engineer/07, 11, 22): один
-- круг автономного проектирования И1 → И2 → F1 → И4 → F2 → И5 над сердцем Риты. Порядок каскадов, их порты,
-- источник (port — зовём порт реестра RitaPorts; evidence — свидетельство клиентского слоя B-Rep и 3D МКЭ) и
-- русские названия — данные, не строки PHP. Доля share — доля тактов сердца, отдаваемая каскаду.
CREATE TABLE IF NOT EXISTS rita_chief_stage (
  stage    VARCHAR(12)  NOT NULL,
  port     VARCHAR(30)  NOT NULL DEFAULT '',
  origin   VARCHAR(12)  NOT NULL DEFAULT 'port',
  ord      INTEGER      NOT NULL,
  share    DOUBLE       NOT NULL DEFAULT 0,
  required INTEGER      NOT NULL DEFAULT 0,
  title_ru VARCHAR(120) NOT NULL,
  source   VARCHAR(80)  NOT NULL,
  PRIMARY KEY (stage)
);

DELETE FROM rita_chief_stage;
REPLACE INTO rita_chief_stage (stage, port, origin, ord, share, required, title_ru, source) VALUES
  ('i1',     'eng.spec',   'port',     1, 0.05, 1, 'Разбор задания в единицах СИ',     'kb:99-proto-ops'),
  ('i2',     'eng.synth',  'port',     2, 0.15, 1, 'Синтез принципиальных схем',        'kb:99-proto-ops'),
  ('f1',     '',           'port',     3, 0.25, 1, 'Быстрый прочностной расчёт',        'kb:99-proto-ops'),
  ('i4',     '',           'evidence', 4, 0.20, 0, 'Пространственная сборка B-Rep',     'kb:99-proto-ops'),
  ('f2',     '',           'evidence', 5, 0.25, 0, 'Тяжёлый трёхмерный сеточный расчёт','kb:99-proto-ops'),
  ('repair', 'eng.repair', 'port',     6, 0.08, 0, 'Ремонт отказов',                    'kb:99-proto-ops'),
  ('pareto', '',           'evidence', 7, 0.01, 0, 'Фронт Парето',                      'kb:99-proto-ops'),
  ('i5',     'eng.eskd',   'port',     8, 0.06, 0, 'Выпуск ЕСКД',                       'kb:99-proto-ops');
