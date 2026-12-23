-- Цепочка «опыт → веса → алгоритм из блоков → правила → сверка с правилами людей» (RitaRuleChain, Rita/docs/54-WEIGHTS-TO-RULES.md,
-- D-280r). Правила организации мышления — данные: пороги, блоки, исходы сверки, условия принятия. Код только исполняет их.

-- 1. Правила самой цепочки.
DELETE FROM rita_order WHERE tbl = 'chain.method' AND version = 1;
INSERT INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('chain.method', 1, 1, 'limit', '300', 'задач на часть (учебная и отложенная) — мерило восстановления скрытой связи'),
  ('chain.method', 1, 2, 'step', '2', 'шаг веса в ландшафте: ×2 и ÷2'),
  ('chain.method', 1, 3, 'rounds', '3', 'кругов покоординатного поиска весов'),
  ('chain.method', 1, 4, 'min_gain', '0.005', 'шаг веса принимается, если мера на учебной части растёт не меньше чем на столько'),
  ('chain.method', 1, 5, 'thresholds', '0.05,0.2,0.4,0.6', 'пороги уверенности для блока «первая гипотеза с уверенностью ≥ t»'),
  ('chain.method', 1, 6, 'max_branches', '5', 'ветвей в алгоритме не больше'),
  ('chain.method', 1, 7, 'max_loss', '0.02', 'потеря при переводе весов в алгоритм (hit@3 на отложенных) — не больше, иначе алгоритм только соседний'),
  ('chain.method', 1, 8, 'neighbors', '3', 'соседних алгоритмов хранить'),
  ('chain.method', 1, 9, 'rule_min_support', '3', 'правило из алгоритма — с опорой не меньше'),
  ('chain.method', 1, 10, 'rule_top', '8', 'правил путей на тип связи в записи'),
  ('chain.method', 1, 11, 'contradict_below', '0.05', 'достоверность ниже — правило людей противоречит данным Риты (в базу сомнений)');

-- 2. Библиотека блоков: из них собирается алгоритм. Исполнение — RitaRuleChain::runBlock.
CREATE TABLE IF NOT EXISTS rita_chain_block (
  id       VARCHAR(30) PRIMARY KEY,
  args     VARCHAR(80) NOT NULL,
  about_ru TEXT NOT NULL
);
DELETE FROM rita_chain_block;
INSERT INTO rita_chain_block (id, args, about_ru) VALUES
  ('first', 'h, t', 'догадки гипотезы h с уверенностью ≥ t; есть — ответ, нет — следующая ветвь'),
  ('agree', 'h1, h2', 'значения, которые две гипотезы дают обе (в первых трёх у каждой); есть — ответ'),
  ('sum', 'веса', 'сумма всех гипотез с весами ландшафта — запасная ветвь, равная весам'),
  ('ask', '', 'ничего не подошло — спросить человека (неуверенность)');

-- 3. Правила людей: единая запись (голова ⇐ тело пути), источник, сила ожидания.
--   strength: definitional — должно выполняться почти всегда (≥ 0,95), typical — как правило, с исключениями (≥ 0,5),
--   limited — выполняется лишь в части случаев (≥ 0,2).
CREATE TABLE IF NOT EXISTS rita_rule_human (
  id       VARCHAR(40) PRIMARY KEY,
  rule_key VARCHAR(120) NOT NULL,         -- rel<=b.dir[+rel]
  text_ru  TEXT NOT NULL,
  strength VARCHAR(12) NOT NULL,
  source   TEXT NOT NULL
);
DELETE FROM rita_rule_human;
INSERT INTO rita_rule_human (id, rule_key, text_ru, strength, source) VALUES
  ('h:inherit_parts', 'has_part<=is_a.fwd+has_part', 'вид имеет части рода', 'typical', 'наследование свойств по роду: Quillian, «Semantic memory», 1968; Brachman, «What IS-A is and isn''t», 1983 (наследование по умолчанию, с исключениями)'),
  ('h:inherit_use', 'used_for<=is_a.fwd+used_for', 'вид служит тому же, что род', 'typical', 'то же; Аристотель, «Категории» — род сказывается о виде'),
  ('h:inherit_matter', 'made_of<=is_a.fwd+made_of', 'вид сделан из того же, что род', 'typical', 'то же'),
  ('h:inherit_ability', 'can<=is_a.fwd+can', 'вид умеет то же, что род', 'typical', 'то же'),
  ('h:part_inverse', 'has_part<=part_of.inv', 'если y — часть x, то у x есть часть y', 'definitional', 'обратимость отношения часть — целое: Winston, Chaffin, Herrmann, «A taxonomy of part-whole relations», 1987'),
  ('h:part_transitive', 'has_part<=has_part.fwd+has_part', 'часть части — часть целого', 'limited', 'транзитивность части — целого ограничена видом связи: Winston, Chaffin, Herrmann, 1987'),
  ('h:ability_use', 'used_for<=can.fwd', 'что предмет умеет, для того его и используют', 'limited', 'функциональный подход к артефактам: назначение и способность не совпадают (Vermaas, Houkes, «Technical functions», 2010)');

-- 4. Результаты прогона (вывод кода, пересчитываются): точки ландшафта, ветви алгоритмов, найденные правила, сверка.
CREATE TABLE IF NOT EXISTS rita_weight_point (
  id        INTEGER PRIMARY KEY,
  run       VARCHAR(40) NOT NULL,
  rel       VARCHAR(30) NOT NULL,
  weights   TEXT NOT NULL,                -- JSON: гипотеза → вес
  train     REAL NOT NULL,
  holdout   REAL NOT NULL,
  parent    INTEGER,
  accepted  INTEGER NOT NULL DEFAULT 0
);
CREATE TABLE IF NOT EXISTS rita_chain_algo (
  run       VARCHAR(40) NOT NULL,
  rel       VARCHAR(30) NOT NULL,
  version   INTEGER NOT NULL,             -- 1 — лучший, дальше — соседние
  branches  TEXT NOT NULL,                -- JSON: [[блок, аргументы…]]
  train     REAL NOT NULL,
  holdout   REAL NOT NULL,
  weights_holdout REAL NOT NULL,          -- мера весов, из которых он получен
  status    VARCHAR(12) NOT NULL,         -- accepted | neighbor
  PRIMARY KEY (run, rel, version)
);
CREATE TABLE IF NOT EXISTS rita_rule_found (
  run       VARCHAR(40) NOT NULL,
  rule_key  VARCHAR(120) NOT NULL,
  text_ru   TEXT NOT NULL,
  conf      REAL NOT NULL,
  support   INTEGER NOT NULL,
  origin    TEXT NOT NULL,                -- алгоритм и ветвь, откуда правило
  PRIMARY KEY (run, rule_key)
);
CREATE TABLE IF NOT EXISTS rita_rule_match (
  run       VARCHAR(40) NOT NULL,
  rule_key  VARCHAR(120) NOT NULL,
  human_id  VARCHAR(40),
  outcome   VARCHAR(20) NOT NULL,         -- совпало | уточняет | противоречит | новое | не найдено
  note_ru   TEXT NOT NULL,
  PRIMARY KEY (run, rule_key)
);

-- Порог тормозящего вопроса (D-282r): дольше — world-check пишет «МЕДЛЕННО», карантин выносит вопрос из работы.
DELETE FROM rita_order WHERE tbl = 'check.method' AND version = 1;
INSERT INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('check.method', 1, 1, 'probe_max_ms', '3000', 'вопрос-проба дольше стольких миллисекунд — тормозящий: в карантин');

-- Режимы весов (D-284r, слово владельца): настройки человека — в rita_mode, меняются там же, где режимы Риты в САПР.
--   strict   — фундамент: разбор речи, ответ человеку, сборка предложения из смысла — правила людей константа, принятые веса
--              без отклонений;
--   research — исследование: поиск нового (гипотезы, новые исполнения деталей и изделий) — веса отклоняются в допустимом
--              диапазоне, цепочка показывает варианты поблизости и собирает из них алгоритмы.
REPLACE INTO rita_mode (k, setting, title_ru, note_ru) VALUES
  ('weights.mode', 'strict', 'Режим весов', 'strict — основная линия по жёстким правилам; research — исследование отклонений в допустимом диапазоне'),
  ('weights.deviation', '0.3', 'Допустимое отклонение весов', 'исследование: каждый вес — от (1 − d) до (1 + d) принятого; 0,3 — ±30 %'),
  ('weights.variants', '5', 'Вариантов поблизости', 'исследование: сколько вариантов весов и алгоритмов показывать'),
  ('weights.tolerance', '0.03', 'Допуск потери меры', 'исследование: вариант остаётся, если хуже лучшего не больше чем на столько (доля)');
