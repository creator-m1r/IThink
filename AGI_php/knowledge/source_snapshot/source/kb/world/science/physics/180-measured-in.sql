-- Физика, задача 180: связь «измеряется в» — величины картины мира и их единицы. Собраны основные величины
-- механики, тепла, электричества, звука, геометрии, техники и быта; единицы уже созданы в других ветвях и здесь
-- только связываются. Добавлены недостающие понятия «длина» и единица скорости «метр в секунду».
-- Метка строк — source = 'world:physics/180'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Единицы физических величин», «Международная система единиц»,
-- «Длина», «Скорость»; школьные учебники физики, 7–11 классы; справочник физических величин.

DELETE FROM rita_concept WHERE source = 'world:physics/180';
DELETE FROM rita_relation WHERE source = 'world:physics/180';
DELETE FROM rita_essence WHERE source = 'world:physics/180';
DELETE FROM rita_domain_member WHERE source = 'world:physics/180';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:length', 'object', 'длина', '', '', 'f', 'kb', 'world:physics/180', 'kb', NULL),
  ('obj:meter_per_second', 'object', 'метр', '', 'в секунду:acc_sg', 'm', 'kb', 'world:physics/180', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:length', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:meter_per_second', 'is_a', 'obj:measurement_unit', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:meter_per_second', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:length', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:mass', 'measured_in', 'obj:kilogram', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:mass', 'measured_in', 'obj:tonne', NULL, 2, 'kb', 'world:physics/180', 'kb'),
  ('obj:time', 'measured_in', 'obj:second_unit', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:volume', 'measured_in', 'obj:liter', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:energy', 'measured_in', 'obj:electron_volt', NULL, 2, 'kb', 'world:physics/180', 'kb'),
  ('obj:energy', 'measured_in', 'obj:calorie', NULL, 3, 'kb', 'world:physics/180', 'kb'),
  ('obj:electrical_power', 'measured_in', 'obj:horsepower', NULL, 2, 'kb', 'world:physics/180', 'kb'),
  ('obj:loudness', 'measured_in', 'obj:decibel', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:current_strength', 'measured_in', 'obj:ampere', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:voltage_drop', 'measured_in', 'obj:volt', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:impedance', 'measured_in', 'obj:ohm', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:energy_consumption', 'measured_in', 'obj:joule', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:time_constant', 'measured_in', 'obj:second_unit', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:phase_shift', 'measured_in', 'obj:radian', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:phase_shift', 'measured_in', 'obj:degree_angle', NULL, 2, 'kb', 'world:physics/180', 'kb'),
  ('obj:speed', 'measured_in', 'obj:meter_per_second', NULL, 2, 'kb', 'world:physics/180', 'kb'),
  ('obj:braking_distance', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:displacement', 'measured_in', 'obj:kilogram', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:displacement', 'measured_in', 'obj:tonne', NULL, 2, 'kb', 'world:physics/180', 'kb'),
  ('obj:stress_mech', 'measured_in', 'obj:pascal', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:work_height', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:stove_distance', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:worktop_depth', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:passage_width', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:upright_spacing', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:span', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:allowance', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:tolerance', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:clearance', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:circle_length', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:arc_length', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:perimeter', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:diameter', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:physics/180', 'kb'),
  ('obj:depth', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:physics/180', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:length', 1, 'essential', 'is_a', 'obj:physical_quantity', 'длина — физическая величина, характеризующая протяжённость отрезка или линии', 'world:physics/180 — Большая российская энциклопедия, статья «Длина»'),
  ('obj:length', 2, 'fact', 'fact', '', 'Основной единицей длины в Международной системе единиц служит метр.', 'world:physics/180 — учебник физики, 7 класс'),
  ('obj:meter_per_second', 1, 'essential', 'is_a', 'obj:measurement_unit', 'метр в секунду — единица скорости в Международной системе единиц', 'world:physics/180 — Большая российская энциклопедия, статья «Скорость»; учебник физики, 7 класс'),
  ('obj:meter_per_second', 2, 'fact', 'fact', '', 'Один метр в секунду равен скорости, при которой тело проходит один метр за одну секунду.', 'world:physics/180 — учебник физики, 7 класс'),
  ('obj:meter_per_second', 3, 'fact', 'fact', '', 'Один метр в секунду равен трём целым шести десятым километра в час.', 'world:physics/180 — справочник физических величин');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics', 'obj:length', 'world:physics/180'),
  ('dom:science.physics', 'obj:meter_per_second', 'world:physics/180');
