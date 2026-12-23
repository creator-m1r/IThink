-- Строительство, задача lw-construction-30: числовые ориентиры и продолжение истории.
-- Источники: СП 20.13330.2016, СП 22.13330.2016, СП 50.13330.2012,
-- СП 63.13330.2018, ГОСТ 530-2012, ISO 19650 и ISO 14040.

DELETE FROM rita_relation WHERE source = 'world:construction/680';
DELETE FROM rita_domain_member WHERE source = 'world:construction/680';
DELETE FROM rita_measure WHERE source LIKE 'world:construction/680%';
DELETE FROM rita_history WHERE source LIKE 'world:construction/680%';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_floor_slab', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/680', 'kb'),
  ('obj:construction_floor_slab', 'made_of', 'obj:reinforced_concrete', NULL, 1, 'kb', 'world:construction/680', 'kb'),
  ('obj:construction_insulation_layer', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/680', 'kb'),
  ('obj:construction_insulation_layer', 'made_of', 'obj:insulation', NULL, 1, 'kb', 'world:construction/680', 'kb'),
  ('obj:building_beam', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/680', 'kb'),
  ('obj:building_beam', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:construction/680', 'kb'),
  ('obj:insulation', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/680', 'kb'),
  ('obj:foundation', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:construction/680', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:concrete', 'world:construction/680'),
  ('dom:technology.construction', 'obj:steel', 'world:construction/680'),
  ('dom:technology.construction', 'obj:brick', 'world:construction/680'),
  ('dom:technology.construction', 'obj:insulation', 'world:construction/680'),
  ('dom:technology.construction', 'obj:foundation', 'world:construction/680'),
  ('dom:technology.construction', 'obj:building_beam', 'world:construction/680'),
  ('dom:technology.construction', 'obj:construction_floor_slab', 'world:construction/680'),
  ('dom:technology.construction', 'obj:construction_insulation_layer', 'world:construction/680');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:concrete', 'density_reference', 'плотность тяжёлого бетона', 2400, 1, 'кг/м³', 'ориентир для оценки собственного веса конструкции', 'kb', 'world:construction/680 — СП 63.13330.2018'),
  ('obj:steel', 'density_reference', 'плотность конструкционной стали', 7850, 1, 'кг/м³', 'ориентир для оценки массы стальных элементов', 'kb', 'world:construction/680 — Encyclopaedia Britannica, статья «Steel»'),
  ('obj:brick', 'density_reference', 'плотность полнотелого керамического кирпича', 1800, 1, 'кг/м³', 'ориентир для оценки массы кладки', 'kb', 'world:construction/680 — ГОСТ 530-2012'),
  ('obj:concrete', 'thermal_conductivity_reference', 'теплопроводность тяжёлого бетона', 17, 10, 'Вт/(м·К)', 'ориентировочное значение, зависящее от состава и влажности', 'kb', 'world:construction/680 — СП 50.13330.2012'),
  ('obj:insulation', 'thermal_conductivity_reference', 'теплопроводность минераловатного утеплителя', 4, 100, 'Вт/(м·К)', 'ориентировочное значение; изделие выбирают по паспорту', 'kb', 'world:construction/680 — СП 50.13330.2012'),
  ('obj:steel', 'thermal_expansion_reference', 'коэффициент линейного расширения стали', 12, 1000000, '1/К', 'справочное значение в обычном диапазоне температур', 'kb', 'world:construction/680 — Encyclopaedia Britannica, статья «Steel»'),
  ('obj:concrete', 'thermal_expansion_reference', 'коэффициент линейного расширения бетона', 10, 1000000, '1/К', 'ориентировочное значение, зависящее от заполнителя и влажности', 'kb', 'world:construction/680 — СП 63.13330.2018'),
  ('obj:brick', 'length_reference', 'длина одинарного керамического кирпича', 250, 1000, 'м', 'размер кирпича нормального формата без растворного шва', 'kb', 'world:construction/680 — ГОСТ 530-2012'),
  ('obj:brick', 'width_reference', 'ширина одинарного керамического кирпича', 120, 1000, 'м', 'размер кирпича нормального формата без растворного шва', 'kb', 'world:construction/680 — ГОСТ 530-2012'),
  ('obj:brick', 'height_reference', 'высота одинарного керамического кирпича', 65, 1000, 'м', 'размер кирпича нормального формата без растворного шва', 'kb', 'world:construction/680 — ГОСТ 530-2012'),
  ('obj:construction_floor_slab', 'minimum_cover_reference', 'минимальный защитный слой арматуры плиты', 20, 1000, 'м', 'учебный ориентир для закрытого помещения; назначение зависит от условий эксплуатации и расчёта', 'kb', 'world:construction/680 — СП 63.13330.2018'),
  ('obj:construction_insulation_layer', 'reference_thickness', 'примерная толщина слоя утеплителя', 200, 1000, 'м', 'учебный ориентир; точную толщину выбирают теплотехническим расчётом', 'kb', 'world:construction/680 — СП 50.13330.2012');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.construction', 27, 2027, '2027', 'В 2027 году цифровую информационную модель здания продолжали использовать для согласования проектных решений и строительных работ.', 'obj:building', 'world:construction/680 — ISO 19650'),
  ('dom:technology.construction', 28, 2028, '2028', 'В 2028 году оценку жизненного цикла продолжали применять при сравнении строительных материалов и вариантов здания.', 'obj:building', 'world:construction/680 — ISO 14040'),
  ('dom:technology.construction', 29, 2029, '2029', 'В 2029 году сборные строительные элементы продолжали изготавливать заранее и монтировать на строительной площадке.', 'obj:construction_site', 'world:construction/680 — Encyclopaedia Britannica, статья «prefabrication»'),
  ('dom:technology.construction', 30, 2030, '2030', 'В 2030 году расчёт строительных конструкций продолжали выполнять по сочетаниям нагрузок и предельным состояниям.', 'obj:building_regulation', 'world:construction/680 — СП 20.13330.2016'),
  ('dom:technology.construction', 31, 2031, '2031', 'В 2031 году теплоизоляцию зданий продолжали выбирать по расчёту сопротивления теплопередаче.', 'obj:insulation', 'world:construction/680 — СП 50.13330.2012'),
  ('dom:technology.construction', 32, 2032, '2032', 'В 2032 году послойное изготовление бетонных элементов продолжали применять как разновидность аддитивного строительства.', 'obj:concrete', 'world:construction/680 — Encyclopaedia Britannica, статья «3D printing»');
