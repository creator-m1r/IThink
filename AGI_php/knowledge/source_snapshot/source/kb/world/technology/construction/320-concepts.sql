-- Строительство и архитектура, задача 2: узлы конструкций, строительные машины,
-- инструменты и процессы. Метка строк — source = 'world:construction/320'.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Опалубка», «Перемычка»,
-- «Стропило», «Цоколь», «Парапет», «Железобетон»; СП 63.13330.2018 и
-- учебник «Технология» для основной школы, раздел «Строительство».

DELETE FROM rita_concept WHERE source = 'world:construction/320';
DELETE FROM rita_relation WHERE source = 'world:construction/320';
DELETE FROM rita_essence WHERE source = 'world:construction/320';
DELETE FROM rita_domain_member WHERE source = 'world:construction/320';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:formwork', 'object', 'опалубка', '', '', 'f', 'kb', 'world:construction/320', 'kb', NULL),
  ('obj:lintel', 'object', 'перемычка', '', '', 'f', 'kb', 'world:construction/320', 'kb', NULL),
  ('obj:rafter', 'object', 'стропило', '', '', 'n', 'kb', 'world:construction/320', 'kb', NULL),
  ('obj:parapet', 'object', 'парапет', '', '', 'm', 'kb', 'world:construction/320', 'kb', NULL),
  ('obj:building_truss', 'object', 'ферма', 'строительный', '', 'f', 'kb', 'world:construction/320', 'kb', NULL),
  ('obj:strip_foundation', 'object', 'фундамент', 'ленточный', '', 'm', 'kb', 'world:construction/320', 'kb', NULL),
  ('obj:slab_foundation', 'object', 'фундамент', 'плитный', '', 'm', 'kb', 'world:construction/320', 'kb', NULL),
  ('obj:reinforced_concrete', 'object', 'железобетон', '', '', 'm', 'kb', 'world:construction/320', 'kb', NULL),
  ('obj:concrete_pump', 'object', 'бетононасос', '', '', 'm', 'kb', 'world:construction/320', 'kb', NULL),
  ('obj:soil_compactor', 'object', 'почвоуплотнитель', '', '', 'm', 'kb', 'world:construction/320', 'kb', NULL),
  ('obj:laser_level', 'object', 'уровень', 'лазерный', '', 'm', 'kb', 'world:construction/320', 'kb', NULL),
  ('obj:construction_fence', 'object', 'ограждение', 'строительный', '', 'n', 'kb', 'world:construction/320', 'kb', NULL),
  ('obj:soil_compaction', 'object', 'уплотнение', 'грунтовый', '', 'n', 'kb', 'world:construction/320', 'kb', NULL),
  ('obj:waterproof_membrane', 'object', 'мембрана', 'гидроизоляционный', '', 'f', 'kb', 'world:construction/320', 'kb', NULL),
  ('obj:thermal_bridge', 'object', 'мост', 'тепловой', '', 'm', 'kb', 'world:construction/320', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:formwork', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:lintel', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:rafter', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:building_plinth', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:parapet', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:building_truss', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:strip_foundation', 'is_a', 'obj:foundation', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:slab_foundation', 'is_a', 'obj:foundation', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:reinforced_concrete', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:concrete_pump', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:soil_compactor', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:laser_level', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:construction_fence', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:soil_compaction', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:waterproof_membrane', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:thermal_bridge', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:building_truss', 'has_part', 'obj:rafter', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:formwork', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:lintel', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:rafter', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:building_truss', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:reinforced_concrete', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:concrete_pump', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:soil_compactor', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:construction/320', 'kb'),
  ('obj:laser_level', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:soil_compaction', 'used_for', 'act:build_houses', NULL, 3, 'kb', 'world:construction/320', 'kb'),
  ('obj:formwork', 'made_of', 'obj:wood', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:reinforced_concrete', 'made_of', 'obj:concrete', NULL, 1, 'kb', 'world:construction/320', 'kb'),
  ('obj:reinforced_concrete', 'made_of', 'obj:rebar', NULL, 2, 'kb', 'world:construction/320', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:formwork', 1, 'essential', 'is_a', 'obj:building_part', 'опалубка — временная форма, в которую укладывают бетонную смесь до её затвердевания', 'world:construction/320'),
  ('obj:lintel', 1, 'essential', 'is_a', 'obj:building_part', 'перемычка — конструкция над проёмом, передающая нагрузку от стены на опоры по сторонам', 'world:construction/320'),
  ('obj:rafter', 1, 'essential', 'is_a', 'obj:building_part', 'стропило — наклонный элемент крыши, поддерживающий кровлю и передающий нагрузку на стены или опоры', 'world:construction/320'),
  ('obj:parapet', 1, 'essential', 'is_a', 'obj:building_part', 'парапет — невысокое ограждение у края крыши, террасы или моста', 'world:construction/320'),
  ('obj:building_truss', 1, 'essential', 'is_a', 'obj:building_part', 'строительная ферма — решётчатая конструкция из стержней, работающая как несущая система', 'world:construction/320'),
  ('obj:strip_foundation', 1, 'essential', 'is_a', 'obj:foundation', 'ленточный фундамент — фундамент в виде непрерывной полосы под несущими стенами здания', 'world:construction/320'),
  ('obj:slab_foundation', 1, 'essential', 'is_a', 'obj:foundation', 'плитный фундамент — фундамент в виде сплошной железобетонной плиты под всем зданием', 'world:construction/320'),
  ('obj:reinforced_concrete', 1, 'essential', 'is_a', 'obj:material', 'железобетон — строительный материал, в котором бетон работает совместно со стальной арматурой', 'world:construction/320'),
  ('obj:concrete_pump', 1, 'essential', 'is_a', 'obj:machine', 'бетононасос — машина для подачи бетонной смеси по трубопроводу к месту укладки', 'world:construction/320'),
  ('obj:soil_compactor', 1, 'essential', 'is_a', 'obj:machine', 'почвоуплотнитель — машина с рабочим органом для уплотнения грунта и сыпучих материалов', 'world:construction/320'),
  ('obj:laser_level', 1, 'essential', 'is_a', 'obj:tool', 'лазерный уровень — инструмент, создающий световую линию или плоскость для проверки положения конструкции', 'world:construction/320'),
  ('obj:construction_fence', 1, 'essential', 'is_a', 'obj:building_part', 'строительное ограждение — временная конструкция, отделяющая строительную площадку от окружающей территории', 'world:construction/320'),
  ('obj:soil_compaction', 1, 'essential', 'is_a', 'obj:activity', 'грунтовое уплотнение — уменьшение пустот между частицами грунта под действием нагрузки или вибрации', 'world:construction/320'),
  ('obj:waterproof_membrane', 1, 'essential', 'is_a', 'obj:building_part', 'гидроизоляционная мембрана — гибкий слой, препятствующий проникновению воды в конструкцию', 'world:construction/320'),
  ('obj:thermal_bridge', 1, 'essential', 'is_a', 'obj:building_part', 'тепловой мост — участок конструкции с повышенной передачей тепла по сравнению с соседними участками', 'world:construction/320'),
  ('obj:formwork', 2, 'fact', 'fact', '', 'Опалубку снимают после того, как бетон набрал достаточную прочность.', 'world:construction/320'),
  ('obj:lintel', 2, 'fact', 'fact', '', 'Перемычка воспринимает нагрузку от кладки над оконным или дверным проёмом.', 'world:construction/320'),
  ('obj:rafter', 2, 'fact', 'fact', '', 'Стропильная система образует несущую основу скатной крыши.', 'world:construction/320'),
  ('obj:reinforced_concrete', 2, 'fact', 'fact', '', 'Бетон хорошо сопротивляется сжатию, а стальная арматура помогает воспринимать растяжение.', 'world:construction/320'),
  ('obj:thermal_bridge', 2, 'fact', 'fact', '', 'Тепловой мост может увеличить местные теплопотери и вызвать охлаждение поверхности конструкции.', 'world:construction/320');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:formwork', 'world:construction/320'),
  ('dom:technology.construction', 'obj:lintel', 'world:construction/320'),
  ('dom:technology.construction', 'obj:rafter', 'world:construction/320'),
  ('dom:technology.construction', 'obj:building_plinth', 'world:construction/320'),
  ('dom:technology.construction', 'obj:parapet', 'world:construction/320'),
  ('dom:technology.construction', 'obj:building_truss', 'world:construction/320'),
  ('dom:technology.construction', 'obj:strip_foundation', 'world:construction/320'),
  ('dom:technology.construction', 'obj:slab_foundation', 'world:construction/320'),
  ('dom:technology.construction', 'obj:reinforced_concrete', 'world:construction/320'),
  ('dom:technology.construction', 'obj:concrete_pump', 'world:construction/320'),
  ('dom:technology.construction', 'obj:soil_compactor', 'world:construction/320'),
  ('dom:technology.construction', 'obj:laser_level', 'world:construction/320'),
  ('dom:technology.construction', 'obj:construction_fence', 'world:construction/320'),
  ('dom:technology.construction', 'obj:soil_compaction', 'world:construction/320'),
  ('dom:technology.construction', 'obj:waterproof_membrane', 'world:construction/320'),
  ('dom:technology.construction', 'obj:thermal_bridge', 'world:construction/320');

-- Приёмка (руководитель): цоколь здания — своё понятие; адрес obj:plinth — цоколь кухонной мебели (ветвь furniture).
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:building_plinth', 'object', 'цоколь', '', 'здание:gen_sg', 'm', 'kb', 'world:construction/320', 'kb', NULL);
REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:building_plinth', 1, 'essential', 'is_a', 'obj:building_part', 'цоколь здания — нижняя часть наружной стены над фундаментом, которая защищает стену от влаги и ударов', 'world:construction/320');
