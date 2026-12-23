-- Машиностроение: отрасль и производство — корень области, отрасли,
-- предприятие, цех, процессы и типы производства.
-- Метка строк — source = 'world:mach1/10'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: БРЭ, статьи «Машиностроение» и «Промышленность»; ГОСТ 3.1109-82;
-- Анурьев «Справочник конструктора-машиностроителя»; учебник «Технология машиностроения».

DELETE FROM rita_concept WHERE source = 'world:mach1/10';
DELETE FROM rita_relation WHERE source = 'world:mach1/10';
DELETE FROM rita_essence WHERE source = 'world:mach1/10';
DELETE FROM rita_domain_member WHERE source = 'world:mach1/10';
DELETE FROM rita_measure WHERE source LIKE 'world:mach1/10%';
DELETE FROM rita_law_term WHERE source = 'world:mach1/10';
DELETE FROM rita_law WHERE source = 'world:mach1/10';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:mechanical_engineering', 'object', 'машиностроение', '', '', 'n', 'kb', 'world:mach1/10', 'kb', NULL),
  ('obj:industry', 'object', 'отрасль', '', '', 'f', 'kb', 'world:mach1/10', 'kb', NULL),
  ('obj:machine_building_industry', 'object', 'отрасль', 'машиностроительный', '', 'f', 'kb', 'world:mach1/10', 'kb', NULL),
  ('obj:machine_tool_building', 'object', 'станкостроение', '', '', 'n', 'kb', 'world:mach1/10', 'kb', NULL),
  ('obj:automotive_engineering', 'object', 'автомобилестроение', '', '', 'n', 'kb', 'world:mach1/10', 'kb', NULL),
  ('obj:heavy_engineering', 'object', 'машиностроение', 'тяжёлый', '', 'n', 'kb', 'world:mach1/10', 'kb', NULL),
  ('obj:transport_engineering', 'object', 'машиностроение', 'транспортный', '', 'n', 'kb', 'world:mach1/10', 'kb', NULL),
  ('obj:agricultural_engineering', 'object', 'машиностроение', 'сельскохозяйственный', '', 'n', 'kb', 'world:mach1/10', 'kb', NULL),
  ('obj:machine_building_enterprise', 'object', 'предприятие', 'машиностроительный', '', 'n', 'kb', 'world:mach1/10', 'kb', NULL),
  ('obj:machine_building_workshop', 'object', 'цех', 'машиностроительный', '', 'm', 'kb', 'world:mach1/10', 'kb', NULL),
  ('obj:production_process', 'object', 'процесс', 'производственный', '', 'm', 'kb', 'world:mach1/10', 'kb', NULL),
  ('obj:production_type', 'object', 'тип', '', 'производство:gen_sg', 'm', 'kb', 'world:mach1/10', 'kb', NULL),
  ('obj:single_piece_production', 'object', 'производство', 'единичный', '', 'n', 'kb', 'world:mach1/10', 'kb', NULL),
  ('obj:batch_production', 'object', 'производство', 'серийный', '', 'n', 'kb', 'world:mach1/10', 'kb', NULL),
  ('obj:mass_production', 'object', 'производство', 'массовый', '', 'n', 'kb', 'world:mach1/10', 'kb', NULL),
  ('obj:production_rate', 'object', 'производительность', '', '', 'f', 'kb', 'world:mach1/10', 'kb', NULL),
  ('obj:production_cycle_time', 'object', 'длительность', '', 'производственный:gen_sg_m цикл:gen_sg', 'f', 'kb', 'world:mach1/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:mechanical_engineering', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:mach1/10', 'kb'),
  ('obj:mechanical_engineering', 'has_part', 'obj:machine_building_industry', NULL, 2, 'kb', 'world:mach1/10', 'kb'),
  ('obj:mechanical_engineering', 'used_for', 'act:make_things', NULL, 3, 'kb', 'world:mach1/10', 'kb'),
  ('obj:industry', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:mach1/10', 'kb'),
  ('obj:machine_building_industry', 'is_a', 'obj:industry', NULL, 1, 'kb', 'world:mach1/10', 'kb'),
  ('obj:machine_building_industry', 'has_part', 'obj:machine_building_enterprise', NULL, 2, 'kb', 'world:mach1/10', 'kb'),
  ('obj:machine_tool_building', 'is_a', 'obj:machine_building_industry', NULL, 1, 'kb', 'world:mach1/10', 'kb'),
  ('obj:automotive_engineering', 'is_a', 'obj:machine_building_industry', NULL, 1, 'kb', 'world:mach1/10', 'kb'),
  ('obj:heavy_engineering', 'is_a', 'obj:machine_building_industry', NULL, 1, 'kb', 'world:mach1/10', 'kb'),
  ('obj:transport_engineering', 'is_a', 'obj:machine_building_industry', NULL, 1, 'kb', 'world:mach1/10', 'kb'),
  ('obj:agricultural_engineering', 'is_a', 'obj:machine_building_industry', NULL, 1, 'kb', 'world:mach1/10', 'kb'),
  ('obj:machine_building_enterprise', 'is_a', 'obj:enterprise', NULL, 1, 'kb', 'world:mach1/10', 'kb'),
  ('obj:machine_building_enterprise', 'has_part', 'obj:machine_building_workshop', NULL, 2, 'kb', 'world:mach1/10', 'kb'),
  ('obj:machine_building_enterprise', 'has_part', 'obj:production_process', NULL, 3, 'kb', 'world:mach1/10', 'kb'),
  ('obj:machine_building_enterprise', 'used_for', 'act:make_things', NULL, 4, 'kb', 'world:mach1/10', 'kb'),
  ('obj:machine_building_workshop', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:mach1/10', 'kb'),
  ('obj:machine_building_workshop', 'part_of', 'obj:machine_building_enterprise', NULL, 2, 'kb', 'world:mach1/10', 'kb'),
  ('obj:machine_building_workshop', 'used_for', 'act:make_things', NULL, 3, 'kb', 'world:mach1/10', 'kb'),
  ('obj:production_process', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:mach1/10', 'kb'),
  ('obj:production_process', 'has_part', 'obj:technological_process', NULL, 2, 'kb', 'world:mach1/10', 'kb'),
  ('obj:production_process', 'used_for', 'act:make_things', NULL, 3, 'kb', 'world:mach1/10', 'kb'),
  ('obj:production_type', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:mach1/10', 'kb'),
  ('obj:single_piece_production', 'is_a', 'obj:production_type', NULL, 1, 'kb', 'world:mach1/10', 'kb'),
  ('obj:batch_production', 'is_a', 'obj:production_type', NULL, 1, 'kb', 'world:mach1/10', 'kb'),
  ('obj:mass_production', 'is_a', 'obj:production_type', NULL, 1, 'kb', 'world:mach1/10', 'kb'),
  ('obj:production_rate', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/10', 'kb'),
  ('obj:production_cycle_time', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/10', 'kb'),
  ('obj:production_cycle_time', 'measured_in', 'obj:time', NULL, 2, 'kb', 'world:mach1/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:mechanical_engineering', 1, 'essential', 'is_a', 'obj:activity', 'машиностроение — отрасль техники и промышленности, которая проектирует и изготовляет машины, приборы и оборудование', 'world:mach1/10 — БРЭ, статья «Машиностроение»'),
  ('obj:industry', 1, 'essential', 'is_a', 'obj:activity', 'отрасль — часть промышленности, объединяющая предприятия по виду выпускаемой продукции или характеру производства', 'world:mach1/10 — БРЭ, статья «Промышленность»'),
  ('obj:machine_building_industry', 1, 'essential', 'is_a', 'obj:industry', 'машиностроительная отрасль — отрасль, объединяющая производство машин, оборудования и их частей', 'world:mach1/10 — БРЭ, статья «Машиностроение»'),
  ('obj:machine_tool_building', 1, 'essential', 'is_a', 'obj:machine_building_industry', 'станкостроение — отрасль машиностроения, производящая станки и оборудование для обработки материалов', 'world:mach1/10 — БРЭ, статья «Станкостроение»'),
  ('obj:automotive_engineering', 1, 'essential', 'is_a', 'obj:machine_building_industry', 'автомобилестроение — отрасль машиностроения, производящая автомобили и их составные части', 'world:mach1/10 — БРЭ, статья «Автомобилестроение»'),
  ('obj:heavy_engineering', 1, 'essential', 'is_a', 'obj:machine_building_industry', 'тяжёлое машиностроение — отрасль машиностроения, производящая крупные машины и оборудование для промышленности', 'world:mach1/10 — БРЭ, статья «Тяжёлое машиностроение»'),
  ('obj:transport_engineering', 1, 'essential', 'is_a', 'obj:machine_building_industry', 'транспортное машиностроение — отрасль машиностроения, производящая транспортные средства и оборудование для транспорта', 'world:mach1/10 — БРЭ, статья «Транспортное машиностроение»'),
  ('obj:agricultural_engineering', 1, 'essential', 'is_a', 'obj:machine_building_industry', 'сельскохозяйственное машиностроение — отрасль машиностроения, производящая машины и оборудование для сельского хозяйства', 'world:mach1/10 — БРЭ, статья «Сельскохозяйственное машиностроение»'),
  ('obj:machine_building_enterprise', 1, 'essential', 'is_a', 'obj:enterprise', 'машиностроительное предприятие — предприятие, на котором проектируют, изготовляют и испытывают машины, оборудование или их части', 'world:mach1/10 — Анурьев, справочник конструктора-машиностроителя'),
  ('obj:machine_building_workshop', 1, 'essential', 'is_a', 'obj:place', 'машиностроительный цех — производственное подразделение предприятия, выполняющее установленную часть изготовления или сборки изделия', 'world:mach1/10 — учебник «Технология машиностроения»'),
  ('obj:production_process', 1, 'essential', 'is_a', 'obj:process', 'производственный процесс — совокупность действий людей и средств производства, необходимых для изготовления изделия', 'world:mach1/10 — ГОСТ 3.1109-82'),
  ('obj:production_type', 1, 'essential', 'is_a', 'obj:notion', 'тип производства — классификационная характеристика производства по номенклатуре, регулярности и объёму выпуска изделий', 'world:mach1/10 — учебник «Технология машиностроения»'),
  ('obj:single_piece_production', 1, 'essential', 'is_a', 'obj:production_type', 'единичное производство — производство, при котором изделия изготовляют отдельными экземплярами или малыми неповторяющимися партиями', 'world:mach1/10 — учебник «Технология машиностроения»'),
  ('obj:batch_production', 1, 'essential', 'is_a', 'obj:production_type', 'серийное производство — производство, при котором изделия периодически изготовляют повторяющимися партиями', 'world:mach1/10 — учебник «Технология машиностроения»'),
  ('obj:mass_production', 1, 'essential', 'is_a', 'obj:production_type', 'массовое производство — производство, при котором длительно изготовляют изделия одного наименования в большом количестве', 'world:mach1/10 — учебник «Технология машиностроения»'),
  ('obj:production_rate', 1, 'essential', 'is_a', 'obj:physical_quantity', 'производительность — количество изделий, изготовленных за единицу времени', 'world:mach1/10 — учебник «Технология машиностроения»'),
  ('obj:production_cycle_time', 1, 'essential', 'is_a', 'obj:physical_quantity', 'длительность производственного цикла — календарное время от начала до окончания изготовления изделия или партии', 'world:mach1/10 — учебник «Технология машиностроения»');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:production_rate', 'si_unit_denominator', 'единица времени в производительности', 1, 1, 'с', 'В расчётах производительность выражают в изделиях в секунду; на практике также применяют изделия в час или смену.', 'kb', 'world:mach1/10 — учебник «Технология машиностроения»');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:production_rate', 'производительность производства', 'Q = N/t', 'производительность равна числу изготовленных изделий, делённому на время их изготовления', 'world:mach1/10 — учебник «Технология машиностроения»');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:production_rate', 1, 'obj:production_rate', 'Q', 'шт./с', 'world:mach1/10'),
  ('law:production_rate', 2, 'obj:production', 'N', 'шт.', 'world:mach1/10'),
  ('law:production_rate', 3, 'obj:time', 't', 'с', 'world:mach1/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.mechanical_engineering', 'obj:mechanical_engineering', 'world:mach1/10'),
  ('dom:technology.mechanical_engineering', 'obj:industry', 'world:mach1/10'),
  ('dom:technology.mechanical_engineering', 'obj:machine_building_industry', 'world:mach1/10'),
  ('dom:technology.mechanical_engineering', 'obj:machine_tool_building', 'world:mach1/10'),
  ('dom:technology.mechanical_engineering', 'obj:automotive_engineering', 'world:mach1/10'),
  ('dom:technology.mechanical_engineering', 'obj:heavy_engineering', 'world:mach1/10'),
  ('dom:technology.mechanical_engineering', 'obj:transport_engineering', 'world:mach1/10'),
  ('dom:technology.mechanical_engineering', 'obj:agricultural_engineering', 'world:mach1/10'),
  ('dom:technology.mechanical_engineering', 'obj:machine_building_enterprise', 'world:mach1/10'),
  ('dom:technology.mechanical_engineering', 'obj:machine_building_workshop', 'world:mach1/10'),
  ('dom:technology.mechanical_engineering', 'obj:production_process', 'world:mach1/10'),
  ('dom:technology.mechanical_engineering', 'obj:production_type', 'world:mach1/10'),
  ('dom:technology.mechanical_engineering', 'obj:single_piece_production', 'world:mach1/10'),
  ('dom:technology.mechanical_engineering', 'obj:batch_production', 'world:mach1/10'),
  ('dom:technology.mechanical_engineering', 'obj:mass_production', 'world:mach1/10'),
  ('dom:technology.mechanical_engineering', 'obj:production_rate', 'world:mach1/10'),
  ('dom:technology.mechanical_engineering', 'obj:production_cycle_time', 'world:mach1/10');
