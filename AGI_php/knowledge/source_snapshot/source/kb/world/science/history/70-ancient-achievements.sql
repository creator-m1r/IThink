-- История: дополнительные достижения древних обществ и их связи.
-- Метка строк — source = 'world:history/70'. Источники: Большая российская энциклопедия,
-- Encyclopaedia Britannica и Cambridge History of Science.

DELETE FROM rita_concept WHERE source = 'world:history/70';
DELETE FROM rita_relation WHERE source = 'world:history/70';
DELETE FROM rita_essence WHERE source = 'world:history/70';
DELETE FROM rita_domain_member WHERE source = 'world:history/70';
DELETE FROM rita_event WHERE source = 'world:history/70';
DELETE FROM rita_causal WHERE source = 'world:history/70';

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('час', 'gen_pl', 'часов', NULL),
  ('счёт', 'gen_sg', 'счёта', NULL);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:water_clock', 'object', 'час', 'водяной', '', 'm', 'kb', 'world:history/70', 'kb', NULL),
  ('obj:sundial', 'object', 'час', 'солнечный', '', 'm', 'kb', 'world:history/70', 'kb', NULL),
  ('obj:abacus', 'object', 'абак', '', '', 'm', 'kb', 'world:history/70', 'kb', NULL),
  ('obj:ziggurat', 'object', 'зиккурат', '', '', 'm', 'kb', 'world:history/70', 'kb', NULL),
  ('obj:obelisk', 'object', 'обелиск', '', '', 'm', 'kb', 'world:history/70', 'kb', NULL),
  ('obj:bronze_mirror', 'object', 'зеркало', 'бронзовый', '', 'n', 'kb', 'world:history/70', 'kb', NULL),
  ('obj:trireme', 'object', 'триер', '', '', 'm', 'kb', 'world:history/70', 'kb', NULL),
  ('obj:roman_road', 'object', 'дорога', 'римский', '', 'f', 'kb', 'world:history/70', 'kb', NULL),
  ('obj:roman_bridge', 'object', 'мост', 'римский', '', 'm', 'kb', 'world:history/70', 'kb', NULL),
  ('obj:ancient_library', 'object', 'библиотека', 'древний', '', 'f', 'kb', 'world:history/70', 'kb', NULL),
  ('obj:ancient_theatre', 'object', 'театр', 'древний', '', 'm', 'kb', 'world:history/70', 'kb', NULL),
  ('obj:astrolabe', 'object', 'астролябия', '', '', 'f', 'kb', 'world:history/70', 'kb', NULL),
  ('obj:irrigation_canal', 'object', 'канал', 'оросительный', '', 'm', 'kb', 'world:history/70', 'kb', NULL),
  ('obj:ancient_calendar', 'object', 'календарь', 'древний', '', 'm', 'kb', 'world:history/70', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:water_clock', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:sundial', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:abacus', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:ziggurat', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:obelisk', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:bronze_mirror', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:trireme', 'is_a', 'obj:vehicle', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:roman_road', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:roman_bridge', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:ancient_library', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:ancient_theatre', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:astrolabe', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:irrigation_canal', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:ancient_calendar', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:water_clock', 'made_from', 'obj:water', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:abacus', 'made_from', 'obj:wood', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:bronze_mirror', 'made_from', 'obj:metal', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:silk', 'made_from', 'obj:plant', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:water_clock', 'used_for', 'act:count', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:sundial', 'used_for', 'act:count', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:abacus', 'used_for', 'act:count', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:obelisk', 'made_from', 'obj:metal', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:ancient_library', 'used_for', 'act:read', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:trireme', 'used_for', 'act:carry_people', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:roman_road', 'used_for', 'act:carry_people', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:roman_bridge', 'used_for', 'act:carry_people', NULL, 1, 'kb', 'world:history/70', 'kb'),
  ('obj:astrolabe', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:history/70', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:water_clock', 1, 'essential', 'is_a', 'obj:artifact', 'водяные часы — прибор для измерения времени по движению воды.', 'world:history/70 — Большая российская энциклопедия, статья «Водяные часы»'),
  ('obj:sundial', 1, 'essential', 'is_a', 'obj:artifact', 'солнечные часы — прибор, который показывает время по тени от гномона.', 'world:history/70 — Encyclopaedia Britannica, статья «sundial»'),
  ('obj:abacus', 1, 'essential', 'is_a', 'obj:device', 'абак — счётное устройство с передвигаемыми косточками или другими элементами.', 'world:history/70 — Encyclopaedia Britannica, статья «abacus»'),
  ('obj:ziggurat', 1, 'essential', 'is_a', 'obj:artifact', 'зиккурат — ступенчатое храмовое сооружение древней Месопотамии.', 'world:history/70 — Encyclopaedia Britannica, статья «ziggurat»'),
  ('obj:obelisk', 1, 'essential', 'is_a', 'obj:artifact', 'обелиск — высокий сужающийся кверху каменный столб с пирамидальной вершиной.', 'world:history/70 — Encyclopaedia Britannica, статья «obelisk»'),
  ('obj:bronze_mirror', 1, 'essential', 'is_a', 'obj:artifact', 'бронзовое зеркало — отполированная бронзовая пластина, отражающая свет.', 'world:history/70 — Большая российская энциклопедия, статья «Зеркало»'),
  ('obj:trireme', 1, 'essential', 'is_a', 'obj:vehicle', 'триер — древнее гребное судно с тремя рядами вёсел.', 'world:history/70 — Encyclopaedia Britannica, статья «trireme»'),
  ('obj:roman_road', 1, 'essential', 'is_a', 'obj:artifact', 'римская дорога — мощёный путь, построенный по дорожным правилам Римского государства.', 'world:history/70 — Encyclopaedia Britannica, статья «Roman road»'),
  ('obj:roman_bridge', 1, 'essential', 'is_a', 'obj:artifact', 'римский мост — мостовое сооружение, построенное римскими инженерами через препятствие.', 'world:history/70 — Encyclopaedia Britannica, статья «Roman architecture»'),
  ('obj:ancient_library', 1, 'essential', 'is_a', 'obj:artifact', 'древняя библиотека — учреждение или собрание, где хранили письменные тексты.', 'world:history/70 — Encyclopaedia Britannica, статья «library»'),
  ('obj:ancient_theatre', 1, 'essential', 'is_a', 'obj:artifact', 'древний театр — сооружение и место представлений перед зрителями.', 'world:history/70 — Большая российская энциклопедия, статья «Театр»'),
  ('obj:astrolabe', 1, 'essential', 'is_a', 'obj:device', 'астролябия — прибор для измерений, связанных с положением небесных светил.', 'world:history/70 — Encyclopaedia Britannica, статья «astrolabe»'),
  ('obj:irrigation_canal', 1, 'essential', 'is_a', 'obj:artifact', 'оросительный канал — искусственный водный путь для подачи воды к сельскохозяйственным землям.', 'world:history/70 — Большая российская энциклопедия, статья «Орошение»'),
  ('obj:ancient_calendar', 1, 'essential', 'is_a', 'obj:notion', 'древний календарь — система счёта длительных промежутков времени по дням, месяцам и годам.', 'world:history/70 — Encyclopaedia Britannica, статья «calendar»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.history', 'obj:water_clock', 'world:history/70'),
  ('dom:science.history', 'obj:sundial', 'world:history/70'),
  ('dom:science.history', 'obj:abacus', 'world:history/70'),
  ('dom:science.history', 'obj:ziggurat', 'world:history/70'),
  ('dom:science.history', 'obj:obelisk', 'world:history/70'),
  ('dom:science.history', 'obj:silk', 'world:history/70'),
  ('dom:science.history', 'obj:bronze_mirror', 'world:history/70'),
  ('dom:science.history', 'obj:trireme', 'world:history/70'),
  ('dom:science.history', 'obj:roman_road', 'world:history/70'),
  ('dom:science.history', 'obj:roman_bridge', 'world:history/70'),
  ('dom:science.history', 'obj:ancient_library', 'world:history/70'),
  ('dom:science.history', 'obj:ancient_theatre', 'world:history/70'),
  ('dom:science.history', 'obj:astrolabe', 'world:history/70'),
  ('dom:science.history', 'obj:irrigation_canal', 'world:history/70'),
  ('dom:science.history', 'obj:ancient_calendar', 'world:history/70');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:water_clock_used', 'obj:water_clock', 'sg', 'измерять', 'время:acc_sg', 0, NULL, 'world:history/70'),
  ('ev:abacus_used', 'obj:abacus', 'sg', 'помогать', '', 0, NULL, 'world:history/70'),
  ('ev:obelisks_built', 'obj:obelisk', 'pl', 'появляться', '', 0, NULL, 'world:history/70'),
  ('ev:roman_roads_built', 'obj:roman_road', 'pl', 'появляться', '', 0, NULL, 'world:history/70'),
  ('ev:library_collects_texts', 'obj:ancient_library', 'sg', 'хранить', 'текст:acc_pl', 0, NULL, 'world:history/70'),
  ('ev:trireme_sails', 'obj:trireme', 'sg', 'плыть', '', 0, NULL, 'world:history/70'),
  ('ev:irrigation_canal_supplies_water', 'obj:irrigation_canal', 'sg', 'подавать', 'вода:acc_sg', 0, NULL, 'world:history/70'),
  ('ev:astrolabe_measures', 'obj:astrolabe', 'sg', 'измерять', 'высота:acc_sg', 0, NULL, 'world:history/70');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:water_clock_used', 'ev:abacus_used', 1, 'world:history/70'),
  ('ev:obelisks_built', 'ev:library_collects_texts', 2, 'world:history/70'),
  ('ev:roman_roads_built', 'ev:trireme_sails', 3, 'world:history/70'),
  ('ev:irrigation_canal_supplies_water', 'ev:roman_roads_built', 4, 'world:history/70'),
  ('ev:trireme_sails', 'ev:astrolabe_measures', 5, 'world:history/70');
