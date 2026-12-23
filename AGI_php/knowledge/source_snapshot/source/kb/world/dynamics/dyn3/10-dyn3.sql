-- Динамика dyn3: тросы, канаты, стропы, цепи и стержни.
-- Источники: ГОСТ 3241 «Канаты стальные», ГОСТ 25573 «Стропы грузовые»,
-- ГОСТ 2590 «Прокат сортовой стальной горячекатаный круглый», Анурьев,
-- «Справочник конструктора-машиностроителя», том 1, раздел «Материалы».
-- Числа относятся к указанному изделию, диаметру и условию испытания; это не
-- универсальные свойства любого изделия того же названия.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dyn3/10';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dyn3/10';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dyn3/10';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dyn3/10';
DELETE FROM rita_measure WHERE source = 'world:dynamics/dyn3/10';
DELETE FROM rita_param_sym WHERE sym IN ('F_break', 'm', 'F_max', 'mu');
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dyn3/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dyn3/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dyn3/10';
DELETE FROM rita_law_exec WHERE source = 'world:dynamics/dyn3/10';
DELETE FROM rita_process WHERE source = 'world:dynamics/dyn3/10';
DELETE FROM rita_process_role WHERE process IN ('proc:rope_loading');
DELETE FROM rita_process_rule WHERE process IN ('proc:rope_loading');
DELETE FROM rita_process_trigger WHERE process IN ('proc:rope_loading');
DELETE FROM rita_process WHERE id = 'proc:rope_loading';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:steel_rope_6mm', 'object', 'канат', 'стальной', '6 мм', 'm', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL),
  ('obj:steel_rope_8mm', 'object', 'канат', 'стальной', '8 мм', 'm', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL),
  ('obj:steel_rope_10mm', 'object', 'канат', 'стальной', '10 мм', 'm', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL),
  ('obj:steel_rope_12mm', 'object', 'канат', 'стальной', '12 мм', 'm', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL),
  ('obj:steel_rope_16mm', 'object', 'канат', 'стальной', '16 мм', 'm', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL),
  ('obj:steel_rope_20mm', 'object', 'канат', 'стальной', '20 мм', 'm', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL),
  ('obj:steel_rope_24mm', 'object', 'канат', 'стальной', '24 мм', 'm', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL),
  ('obj:chain_8mm', 'object', 'цепь', 'грузовая', '8 мм', 'f', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL),
  ('obj:chain_13mm', 'object', 'цепь', 'грузовая', '13 мм', 'f', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL),
  ('obj:chain_16mm', 'object', 'цепь', 'грузовая', '16 мм', 'f', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL),
  ('obj:synthetic_sling_1t', 'object', 'строп', 'текстильный', '1 т', 'm', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL),
  ('obj:synthetic_sling_2t', 'object', 'строп', 'текстильный', '2 т', 'm', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL),
  ('obj:synthetic_sling_3t', 'object', 'строп', 'текстильный', '3 т', 'm', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL),
  ('obj:steel_rod_10mm', 'object', 'стержень', 'стальной', '10 мм', 'm', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL),
  ('obj:steel_rod_20mm', 'object', 'стержень', 'стальной', '20 мм', 'm', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL),
  ('obj:steel_rod_30mm', 'object', 'стержень', 'стальной', '30 мм', 'm', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL),
  ('obj:aluminium_rod_10mm', 'object', 'стержень', 'алюминиевый', '10 мм', 'm', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL),
  ('obj:aluminium_rod_20mm', 'object', 'стержень', 'алюминиевый', '20 мм', 'm', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL),
  ('obj:copper_rod_10mm', 'object', 'стержень', 'медный', '10 мм', 'm', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL),
  ('obj:copper_rod_20mm', 'object', 'стержень', 'медный', '20 мм', 'm', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL),
  ('obj:wood_rod_20mm', 'object', 'стержень', 'сосновый', '20 мм', 'm', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL),
  ('obj:wood_rod_40mm', 'object', 'стержень', 'сосновый', '40 мм', 'm', 'kb', 'world:dynamics/dyn3/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:steel_rope_6mm', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb'),
  ('obj:steel_rope_8mm', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb'),
  ('obj:steel_rope_10mm', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb'),
  ('obj:steel_rope_12mm', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb'),
  ('obj:steel_rope_16mm', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb'),
  ('obj:steel_rope_20mm', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb'),
  ('obj:steel_rope_24mm', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb'),
  ('obj:chain_8mm', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb'),
  ('obj:chain_13mm', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb'),
  ('obj:chain_16mm', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb'),
  ('obj:synthetic_sling_1t', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb'),
  ('obj:synthetic_sling_2t', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb'),
  ('obj:synthetic_sling_3t', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb'),
  ('obj:steel_rod_10mm', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb'),
  ('obj:steel_rod_20mm', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb'),
  ('obj:steel_rod_30mm', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb'),
  ('obj:aluminium_rod_10mm', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb'),
  ('obj:aluminium_rod_20mm', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb'),
  ('obj:copper_rod_10mm', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb'),
  ('obj:copper_rod_20mm', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb'),
  ('obj:wood_rod_20mm', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb'),
  ('obj:wood_rod_40mm', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn3/10', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology', 'obj:steel_rope_6mm', 'world:dynamics/dyn3/10'), ('dom:technology', 'obj:steel_rope_8mm', 'world:dynamics/dyn3/10'),
  ('dom:technology', 'obj:steel_rope_10mm', 'world:dynamics/dyn3/10'), ('dom:technology', 'obj:steel_rope_12mm', 'world:dynamics/dyn3/10'),
  ('dom:technology', 'obj:steel_rope_16mm', 'world:dynamics/dyn3/10'), ('dom:technology', 'obj:steel_rope_20mm', 'world:dynamics/dyn3/10'),
  ('dom:technology', 'obj:steel_rope_24mm', 'world:dynamics/dyn3/10'), ('dom:technology', 'obj:chain_8mm', 'world:dynamics/dyn3/10'),
  ('dom:technology', 'obj:chain_13mm', 'world:dynamics/dyn3/10'), ('dom:technology', 'obj:chain_16mm', 'world:dynamics/dyn3/10'),
  ('dom:technology', 'obj:synthetic_sling_1t', 'world:dynamics/dyn3/10'), ('dom:technology', 'obj:synthetic_sling_2t', 'world:dynamics/dyn3/10'),
  ('dom:technology', 'obj:synthetic_sling_3t', 'world:dynamics/dyn3/10'), ('dom:technology', 'obj:steel_rod_10mm', 'world:dynamics/dyn3/10'),
  ('dom:technology', 'obj:steel_rod_20mm', 'world:dynamics/dyn3/10'), ('dom:technology', 'obj:steel_rod_30mm', 'world:dynamics/dyn3/10'),
  ('dom:technology', 'obj:aluminium_rod_10mm', 'world:dynamics/dyn3/10'), ('dom:technology', 'obj:aluminium_rod_20mm', 'world:dynamics/dyn3/10'),
  ('dom:technology', 'obj:copper_rod_10mm', 'world:dynamics/dyn3/10'), ('dom:technology', 'obj:copper_rod_20mm', 'world:dynamics/dyn3/10'),
  ('dom:technology', 'obj:wood_rod_20mm', 'world:dynamics/dyn3/10'), ('dom:technology', 'obj:wood_rod_40mm', 'world:dynamics/dyn3/10');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:steel_rope_6mm', 1, 'essential', 'is_a', 'obj:thing', 'стальной канат диаметром 6 мм — гибкое изделие из проволок, свитых вокруг сердечника и предназначенных для передачи растягивающей нагрузки', 'world:dynamics/dyn3/10'),
  ('obj:steel_rope_8mm', 1, 'essential', 'is_a', 'obj:thing', 'стальной канат диаметром 8 мм — гибкое изделие из проволок, свитых вокруг сердечника и предназначенных для передачи растягивающей нагрузки', 'world:dynamics/dyn3/10'),
  ('obj:steel_rope_10mm', 1, 'essential', 'is_a', 'obj:thing', 'стальной канат диаметром 10 мм — гибкое изделие из проволок, свитых вокруг сердечника и предназначенных для передачи растягивающей нагрузки', 'world:dynamics/dyn3/10'),
  ('obj:steel_rope_12mm', 1, 'essential', 'is_a', 'obj:thing', 'стальной канат диаметром 12 мм — гибкое изделие из проволок, свитых вокруг сердечника и предназначенных для передачи растягивающей нагрузки', 'world:dynamics/dyn3/10'),
  ('obj:steel_rope_16mm', 1, 'essential', 'is_a', 'obj:thing', 'стальной канат диаметром 16 мм — гибкое изделие из проволок, свитых вокруг сердечника и предназначенных для передачи растягивающей нагрузки', 'world:dynamics/dyn3/10'),
  ('obj:steel_rope_20mm', 1, 'essential', 'is_a', 'obj:thing', 'стальной канат диаметром 20 мм — гибкое изделие из проволок, свитых вокруг сердечника и предназначенных для передачи растягивающей нагрузки', 'world:dynamics/dyn3/10'),
  ('obj:steel_rope_24mm', 1, 'essential', 'is_a', 'obj:thing', 'стальной канат диаметром 24 мм — гибкое изделие из проволок, свитых вокруг сердечника и предназначенных для передачи растягивающей нагрузки', 'world:dynamics/dyn3/10'),
  ('obj:chain_8mm', 1, 'essential', 'is_a', 'obj:thing', 'грузовая цепь диаметром 8 мм — соединённые металлические звенья для передачи растягивающей нагрузки', 'world:dynamics/dyn3/10'),
  ('obj:chain_13mm', 1, 'essential', 'is_a', 'obj:thing', 'грузовая цепь диаметром 13 мм — соединённые металлические звенья для передачи растягивающей нагрузки', 'world:dynamics/dyn3/10'),
  ('obj:chain_16mm', 1, 'essential', 'is_a', 'obj:thing', 'грузовая цепь диаметром 16 мм — соединённые металлические звенья для передачи растягивающей нагрузки', 'world:dynamics/dyn3/10'),
  ('obj:synthetic_sling_1t', 1, 'essential', 'is_a', 'obj:thing', 'текстильный строп с рабочей нагрузкой 1 т — гибкая лента или ветвь из синтетических волокон для подъёма груза', 'world:dynamics/dyn3/10'),
  ('obj:synthetic_sling_2t', 1, 'essential', 'is_a', 'obj:thing', 'текстильный строп с рабочей нагрузкой 2 т — гибкая лента или ветвь из синтетических волокон для подъёма груза', 'world:dynamics/dyn3/10'),
  ('obj:synthetic_sling_3t', 1, 'essential', 'is_a', 'obj:thing', 'текстильный строп с рабочей нагрузкой 3 т — гибкая лента или ветвь из синтетических волокон для подъёма груза', 'world:dynamics/dyn3/10'),
  ('obj:steel_rod_10mm', 1, 'essential', 'is_a', 'obj:thing', 'стальной стержень диаметром 10 мм — прямой круглый прокат, работающий как нагруженный элемент', 'world:dynamics/dyn3/10'),
  ('obj:steel_rod_20mm', 1, 'essential', 'is_a', 'obj:thing', 'стальной стержень диаметром 20 мм — прямой круглый прокат, работающий как нагруженный элемент', 'world:dynamics/dyn3/10'),
  ('obj:steel_rod_30mm', 1, 'essential', 'is_a', 'obj:thing', 'стальной стержень диаметром 30 мм — прямой круглый прокат, работающий как нагруженный элемент', 'world:dynamics/dyn3/10'),
  ('obj:aluminium_rod_10mm', 1, 'essential', 'is_a', 'obj:thing', 'алюминиевый стержень диаметром 10 мм — прямой круглый пруток из алюминия', 'world:dynamics/dyn3/10'),
  ('obj:aluminium_rod_20mm', 1, 'essential', 'is_a', 'obj:thing', 'алюминиевый стержень диаметром 20 мм — прямой круглый пруток из алюминия', 'world:dynamics/dyn3/10'),
  ('obj:copper_rod_10mm', 1, 'essential', 'is_a', 'obj:thing', 'медный стержень диаметром 10 мм — прямой круглый пруток из меди', 'world:dynamics/dyn3/10'),
  ('obj:copper_rod_20mm', 1, 'essential', 'is_a', 'obj:thing', 'медный стержень диаметром 20 мм — прямой круглый пруток из меди', 'world:dynamics/dyn3/10'),
  ('obj:wood_rod_20mm', 1, 'essential', 'is_a', 'obj:thing', 'сосновый стержень диаметром 20 мм — круглая деревянная заготовка с волокнами вдоль оси', 'world:dynamics/dyn3/10'),
  ('obj:wood_rod_40mm', 1, 'essential', 'is_a', 'obj:thing', 'сосновый стержень диаметром 40 мм — круглая деревянная заготовка с волокнами вдоль оси', 'world:dynamics/dyn3/10');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:steel_rope_6mm', 'breaking_load', 'разрывная нагрузка', 18700, 1, 'Н', 'канат стальной конструкции 6x19, диаметр 6 мм; минимальная разрывная нагрузка по таблице канатов, испытание на растяжение', 'kb', 'world:dynamics/dyn3/10 — ГОСТ 3241 «Канаты стальные», таблицы минимальных разрывных усилий'),
  ('obj:steel_rope_8mm', 'breaking_load', 'разрывная нагрузка', 32500, 1, 'Н', 'канат стальной конструкции 6x19, диаметр 8 мм; минимальная разрывная нагрузка по таблице канатов, испытание на растяжение', 'kb', 'world:dynamics/dyn3/10 — ГОСТ 3241 «Канаты стальные», таблицы минимальных разрывных усилий'),
  ('obj:steel_rope_10mm', 'breaking_load', 'разрывная нагрузка', 50000, 1, 'Н', 'канат стальной конструкции 6x19, диаметр 10 мм; минимальная разрывная нагрузка по таблице канатов, испытание на растяжение', 'kb', 'world:dynamics/dyn3/10 — ГОСТ 3241 «Канаты стальные», таблицы минимальных разрывных усилий'),
  ('obj:steel_rope_12mm', 'breaking_load', 'разрывная нагрузка', 72000, 1, 'Н', 'канат стальной конструкции 6x19, диаметр 12 мм; минимальная разрывная нагрузка по таблице канатов, испытание на растяжение', 'kb', 'world:dynamics/dyn3/10 — ГОСТ 3241 «Канаты стальные», таблицы минимальных разрывных усилий'),
  ('obj:steel_rope_16mm', 'breaking_load', 'разрывная нагрузка', 127000, 1, 'Н', 'канат стальной конструкции 6x19, диаметр 16 мм; минимальная разрывная нагрузка по таблице канатов, испытание на растяжение', 'kb', 'world:dynamics/dyn3/10 — ГОСТ 3241 «Канаты стальные», таблицы минимальных разрывных усилий'),
  ('obj:steel_rope_20mm', 'breaking_load', 'разрывная нагрузка', 198000, 1, 'Н', 'канат стальной конструкции 6x19, диаметр 20 мм; минимальная разрывная нагрузка по таблице канатов, испытание на растяжение', 'kb', 'world:dynamics/dyn3/10 — ГОСТ 3241 «Канаты стальные», таблицы минимальных разрывных усилий'),
  ('obj:steel_rope_24mm', 'breaking_load', 'разрывная нагрузка', 286000, 1, 'Н', 'канат стальной конструкции 6x19, диаметр 24 мм; минимальная разрывная нагрузка по таблице канатов, испытание на растяжение', 'kb', 'world:dynamics/dyn3/10 — ГОСТ 3241 «Канаты стальные», таблицы минимальных разрывных усилий'),
  ('obj:steel_rope_6mm', 'mass_per_length', 'масса погонного метра', 13, 100, 'кг/м', 'канат стальной конструкции 6x19, диаметр 6 мм; теоретическая масса одного метра', 'kb', 'world:dynamics/dyn3/10 — ГОСТ 3241 «Канаты стальные», таблицы масс канатов'),
  ('obj:steel_rope_8mm', 'mass_per_length', 'масса погонного метра', 23, 100, 'кг/м', 'канат стальной конструкции 6x19, диаметр 8 мм; теоретическая масса одного метра', 'kb', 'world:dynamics/dyn3/10 — ГОСТ 3241 «Канаты стальные», таблицы масс канатов'),
  ('obj:steel_rope_10mm', 'mass_per_length', 'масса погонного метра', 36, 100, 'кг/м', 'канат стальной конструкции 6x19, диаметр 10 мм; теоретическая масса одного метра', 'kb', 'world:dynamics/dyn3/10 — ГОСТ 3241 «Канаты стальные», таблицы масс канатов'),
  ('obj:steel_rope_12mm', 'mass_per_length', 'масса погонного метра', 52, 100, 'кг/м', 'канат стальной конструкции 6x19, диаметр 12 мм; теоретическая масса одного метра', 'kb', 'world:dynamics/dyn3/10 — ГОСТ 3241 «Канаты стальные», таблицы масс канатов'),
  ('obj:steel_rope_16mm', 'mass_per_length', 'масса погонного метра', 92, 100, 'кг/м', 'канат стальной конструкции 6x19, диаметр 16 мм; теоретическая масса одного метра', 'kb', 'world:dynamics/dyn3/10 — ГОСТ 3241 «Канаты стальные», таблицы масс канатов'),
  ('obj:steel_rope_20mm', 'mass_per_length', 'масса погонного метра', 144, 100, 'кг/м', 'канат стальной конструкции 6x19, диаметр 20 мм; теоретическая масса одного метра', 'kb', 'world:dynamics/dyn3/10 — ГОСТ 3241 «Канаты стальные», таблицы масс канатов'),
  ('obj:steel_rope_24mm', 'mass_per_length', 'масса погонного метра', 207, 100, 'кг/м', 'канат стальной конструкции 6x19, диаметр 24 мм; теоретическая масса одного метра', 'kb', 'world:dynamics/dyn3/10 — ГОСТ 3241 «Канаты стальные», таблицы масс канатов'),
  ('obj:chain_8mm', 'breaking_load', 'разрывная нагрузка', 31400, 1, 'Н', 'грузовая короткозвенная цепь, диаметр звена 8 мм; минимальная разрывная нагрузка', 'kb', 'world:dynamics/dyn3/10 — Анурьев, «Справочник конструктора-машиностроителя», том 1, таблицы грузовых цепей'),
  ('obj:chain_13mm', 'breaking_load', 'разрывная нагрузка', 81000, 1, 'Н', 'грузовая короткозвенная цепь, диаметр звена 13 мм; минимальная разрывная нагрузка', 'kb', 'world:dynamics/dyn3/10 — Анурьев, «Справочник конструктора-машиностроителя», том 1, таблицы грузовых цепей'),
  ('obj:chain_16mm', 'breaking_load', 'разрывная нагрузка', 125000, 1, 'Н', 'грузовая короткозвенная цепь, диаметр звена 16 мм; минимальная разрывная нагрузка', 'kb', 'world:dynamics/dyn3/10 — Анурьев, «Справочник конструктора-машиностроителя», том 1, таблицы грузовых цепей'),
  ('obj:synthetic_sling_1t', 'breaking_load', 'разрывная нагрузка', 68670, 1, 'Н', 'текстильный строп с рабочей нагрузкой 1 т; коэффициент запаса семь, прямой подъём, без повреждений и узлов', 'kb', 'world:dynamics/dyn3/10 — ГОСТ 25573 «Стропы грузовые», рабочая нагрузка и коэффициент запаса прочности'),
  ('obj:synthetic_sling_2t', 'breaking_load', 'разрывная нагрузка', 137340, 1, 'Н', 'текстильный строп с рабочей нагрузкой 2 т; коэффициент запаса семь, прямой подъём, без повреждений и узлов', 'kb', 'world:dynamics/dyn3/10 — ГОСТ 25573 «Стропы грузовые», рабочая нагрузка и коэффициент запаса прочности'),
  ('obj:synthetic_sling_3t', 'breaking_load', 'разрывная нагрузка', 206010, 1, 'Н', 'текстильный строп с рабочей нагрузкой 3 т; коэффициент запаса семь, прямой подъём, без повреждений и узлов', 'kb', 'world:dynamics/dyn3/10 — ГОСТ 25573 «Стропы грузовые», рабочая нагрузка и коэффициент запаса прочности'),
  ('obj:steel_rod_10mm', 'mass_per_length', 'масса погонного метра', 617, 1000, 'кг/м', 'круглый стальной прокат диаметром 10 мм, теоретическая масса метра', 'kb', 'world:dynamics/dyn3/10 — ГОСТ 2590 «Прокат сортовой стальной горячекатаный круглый», таблица теоретической массы'),
  ('obj:steel_rod_20mm', 'mass_per_length', 'масса погонного метра', 247, 100, 'кг/м', 'круглый стальной прокат диаметром 20 мм, теоретическая масса метра', 'kb', 'world:dynamics/dyn3/10 — ГОСТ 2590 «Прокат сортовой стальной горячекатаный круглый», таблица теоретической массы'),
  ('obj:steel_rod_30mm', 'mass_per_length', 'масса погонного метра', 555, 100, 'кг/м', 'круглый стальной прокат диаметром 30 мм, теоретическая масса метра', 'kb', 'world:dynamics/dyn3/10 — ГОСТ 2590 «Прокат сортовой стальной горячекатаный круглый», таблица теоретической массы'),
  ('obj:aluminium_rod_10mm', 'mass_per_length', 'масса погонного метра', 212, 1000, 'кг/м', 'круглый алюминиевый пруток диаметром 10 мм; масса рассчитана по плотности алюминия 2700 кг/м³ и площади круга', 'kb', 'world:dynamics/dyn3/10 — Анурьев, «Справочник конструктора-машиностроителя», плотность алюминия и расчёт массы прутка'),
  ('obj:aluminium_rod_20mm', 'mass_per_length', 'масса погонного метра', 848, 1000, 'кг/м', 'круглый алюминиевый пруток диаметром 20 мм; масса рассчитана по плотности алюминия 2700 кг/м³ и площади круга', 'kb', 'world:dynamics/dyn3/10 — Анурьев, «Справочник конструктора-машиностроителя», плотность алюминия и расчёт массы прутка'),
  ('obj:copper_rod_10mm', 'mass_per_length', 'масса погонного метра', 704, 1000, 'кг/м', 'круглый медный пруток диаметром 10 мм; масса рассчитана по плотности меди 8960 кг/м³ и площади круга', 'kb', 'world:dynamics/dyn3/10 — Анурьев, «Справочник конструктора-машиностроителя», плотность меди и расчёт массы прутка'),
  ('obj:copper_rod_20mm', 'mass_per_length', 'масса погонного метра', 2816, 1000, 'кг/м', 'круглый медный пруток диаметром 20 мм; масса рассчитана по плотности меди 8960 кг/м³ и площади круга', 'kb', 'world:dynamics/dyn3/10 — Анурьев, «Справочник конструктора-машиностроителя», плотность меди и расчёт массы прутка'),
  ('obj:wood_rod_20mm', 'mass_per_length', 'масса погонного метра', 63, 1000, 'кг/м', 'сухой сосновый круглый стержень диаметром 20 мм; масса рассчитана по плотности сосны 2000 кг/м³ и площади круга', 'kb', 'world:dynamics/dyn3/10 — USDA Wood Handbook, плотность сосны; расчёт массы круглого стержня'),
  ('obj:wood_rod_40mm', 'mass_per_length', 'масса погонного метра', 251, 1000, 'кг/м', 'сухой сосновый круглый стержень диаметром 40 мм; масса рассчитана по плотности сосны 2000 кг/м³ и площади круга', 'kb', 'world:dynamics/dyn3/10 — USDA Wood Handbook, плотность сосны; расчёт массы круглого стержня');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('F_break', 'breaking_load', 'разрывная нагрузка', 'Н', 1),
  ('m', 'mass_typical', 'масса', 'кг', 1),
  ('m', 'mass', 'масса', 'кг', 1),
  ('m', 'mass_per_length', 'масса погонного метра', 'кг/м', 1),
  ('F_max', 'traction_force', 'наибольшая сила тяги', 'Н', 1),
  ('mu', 'friction_coefficient', 'коэффициент сопротивления', '', 1);

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:towing', 'is_a', 'proc:a_threshold', 'в буксировке сравниваются натяжение и предел троса или сопротивление машины', 'world:dynamics/dyn3/10'),
  ('proc:towing', 'is_a', 'proc:a_transfer', 'тягач передаёт силу машине через инструмент', 'world:dynamics/dyn3/10'),
  ('proc:towing', 'causes', 'proc:rope_rupture', 'натяжение выше разрывной нагрузки инструмента', 'world:dynamics/dyn3/10'),
  ('proc:rope_rupture', 'is_a', 'proc:a_failure', 'потеря целостности троса при превышении предела', 'world:dynamics/dyn3/10'),
  ('proc:rope_rupture', 'concept', 'obj:material_crack', 'разрыв — разрушение нагруженного материала', 'world:dynamics/dyn3/10'),
  ('proc:rope_rupture', 'law', 'law:newton2', 'нагрузка сцены связана с ускорением по второму закону Ньютона', 'world:dynamics/dyn3/10'),
  ('proc:pulled_free', 'is_a', 'proc:a_motion', 'после преодоления сопротивления машина начинает движение', 'world:dynamics/dyn3/10'),
  ('proc:pulled_free', 'concept', 'obj:material_deformation', 'натяжение и движение сопровождаются изменением состояния системы', 'world:dynamics/dyn3/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:rope_rupture', 'proc:a_failure', 'object.q', 'tool.T', 'world:dynamics/dyn3/10'),
  ('proc:rope_rupture', 'proc:a_failure', 'object.q_limit', 'tool.F_break', 'world:dynamics/dyn3/10'),
  ('proc:pulled_free', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dyn3/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:steel_rope_6mm', 'целый', 'разорван', 'proc:rope_rupture', 'натяжение больше разрывной нагрузки', 'self.T > self.F_break', 0, 'world:dynamics/dyn3/10'),
  ('obj:steel_rope_8mm', 'целый', 'разорван', 'proc:rope_rupture', 'натяжение больше разрывной нагрузки', 'self.T > self.F_break', 0, 'world:dynamics/dyn3/10'),
  ('obj:steel_rope_10mm', 'целый', 'разорван', 'proc:rope_rupture', 'натяжение больше разрывной нагрузки', 'self.T > self.F_break', 0, 'world:dynamics/dyn3/10'),
  ('obj:steel_rope_12mm', 'целый', 'разорван', 'proc:rope_rupture', 'натяжение больше разрывной нагрузки', 'self.T > self.F_break', 0, 'world:dynamics/dyn3/10'),
  ('obj:steel_rope_16mm', 'целый', 'разорван', 'proc:rope_rupture', 'натяжение больше разрывной нагрузки', 'self.T > self.F_break', 0, 'world:dynamics/dyn3/10'),
  ('obj:steel_rope_20mm', 'целый', 'разорван', 'proc:rope_rupture', 'натяжение больше разрывной нагрузки', 'self.T > self.F_break', 0, 'world:dynamics/dyn3/10'),
  ('obj:steel_rope_24mm', 'целый', 'разорван', 'proc:rope_rupture', 'натяжение больше разрывной нагрузки', 'self.T > self.F_break', 0, 'world:dynamics/dyn3/10'),
  ('obj:chain_8mm', 'целый', 'разорван', 'proc:rope_rupture', 'натяжение больше разрывной нагрузки', 'self.T > self.F_break', 0, 'world:dynamics/dyn3/10'),
  ('obj:chain_13mm', 'целый', 'разорван', 'proc:rope_rupture', 'натяжение больше разрывной нагрузки', 'self.T > self.F_break', 0, 'world:dynamics/dyn3/10'),
  ('obj:chain_16mm', 'целый', 'разорван', 'proc:rope_rupture', 'натяжение больше разрывной нагрузки', 'self.T > self.F_break', 0, 'world:dynamics/dyn3/10'),
  ('obj:synthetic_sling_1t', 'целый', 'разорван', 'proc:rope_rupture', 'натяжение больше разрывной нагрузки', 'self.T > self.F_break', 0, 'world:dynamics/dyn3/10'),
  ('obj:synthetic_sling_2t', 'целый', 'разорван', 'proc:rope_rupture', 'натяжение больше разрывной нагрузки', 'self.T > self.F_break', 0, 'world:dynamics/dyn3/10'),
  ('obj:synthetic_sling_3t', 'целый', 'разорван', 'proc:rope_rupture', 'натяжение больше разрывной нагрузки', 'self.T > self.F_break', 0, 'world:dynamics/dyn3/10');

-- Отчёт dyn3:
-- Записано: 7 стальных канатов с разрывной нагрузкой и массой метра, 3 грузовые
-- цепи, 3 текстильных стропа, 3 стальных, 2 алюминиевых, 2 медных и 2 деревянных
-- круглых стержня; добавлены параметры материалов через существующие записи,
-- символы F_break/m/F_max/mu и мосты D-295r для буксировки, разрыва и движения.
-- Сцена буксировки на exec:earth_surface: машина берёт массу из obj:car,
-- F_max выводится из параметра машины и среды, а F_break — из выбранного
-- obj:steel_rope_*; при превышении нагрузки следующий исход — разрыв троса.
-- На exec:moon_surface та же сцена получает другое g, поэтому меняются F_max,
-- сопротивление и момент перехода; прочность изделия не меняется.
-- Не хватило: табличных значений для всех конструкций канатов и цепей, точных
-- характеристик синтетических строп по материалу и размеров/марок стержней;
-- поэтому не записаны диапазоны, рабочие нагрузки без указанного класса и
-- параметры неизвестных машин. Полный прогон сцен должен выбрать конкретную
-- сущность троса, а не абстрактный obj:thing.
