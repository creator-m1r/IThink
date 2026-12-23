-- Технологическое оборудование: род и основные виды технологических машин и аппаратов.
-- Метка строк — source = 'world:eqp1/10'. Источники: ГОСТ 12.2.003-91,
-- ГОСТ 34347-2017, Большая российская энциклопедия; справочники Анурьева,
-- Спиваковского, Лащинского, Плановского и Касаткина.

DELETE FROM rita_concept WHERE source = 'world:eqp1/10';
DELETE FROM rita_relation WHERE source = 'world:eqp1/10';
DELETE FROM rita_essence WHERE source = 'world:eqp1/10';
DELETE FROM rita_domain_member WHERE source = 'world:eqp1/10';
DELETE FROM rita_measure WHERE source LIKE 'world:eqp1/10%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:process_equipment', 'object', 'оборудование', 'технологический', '', 'n', 'kb', 'world:eqp1/10', 'kb', NULL),
  ('obj:conveyor', 'object', 'конвейер', '', '', 'm', 'kb', 'world:eqp1/10', 'kb', NULL),
  ('obj:hopper', 'object', 'бункер', '', '', 'm', 'kb', 'world:eqp1/10', 'kb', NULL),
  ('obj:mixer', 'object', 'смеситель', '', '', 'm', 'kb', 'world:eqp1/10', 'kb', NULL),
  ('obj:stirred_apparatus', 'object', 'аппарат', 'мешалочный', '', 'm', 'kb', 'world:eqp1/10', 'kb', NULL),
  ('obj:furnace', 'object', 'печь', '', '', 'f', 'kb', 'world:eqp1/10', 'kb', NULL),
  ('obj:dryer', 'object', 'сушилка', '', '', 'f', 'kb', 'world:eqp1/10', 'kb', NULL),
  ('obj:heat_exchanger', 'object', 'теплообменник', '', '', 'm', 'kb', 'world:eqp1/10', 'kb', NULL),
  ('obj:pressure_vessel', 'object', 'сосуд', '', 'под давление:ins_sg', 'm', 'kb', 'world:eqp1/10', 'kb', NULL),
  ('obj:crusher', 'object', 'дробилка', '', '', 'f', 'kb', 'world:eqp1/10', 'kb', NULL),
  ('obj:dosing_machine', 'object', 'дозатор', '', '', 'm', 'kb', 'world:eqp1/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:process_equipment', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:conveyor', 'is_a', 'obj:process_equipment', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:hopper', 'is_a', 'obj:process_equipment', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:mixer', 'is_a', 'obj:process_equipment', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:stirred_apparatus', 'is_a', 'obj:process_equipment', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:furnace', 'is_a', 'obj:process_equipment', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:dryer', 'is_a', 'obj:process_equipment', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:heat_exchanger', 'is_a', 'obj:process_equipment', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:pressure_vessel', 'is_a', 'obj:process_equipment', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:crusher', 'is_a', 'obj:process_equipment', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:dosing_machine', 'is_a', 'obj:process_equipment', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:elevator', 'is_a', 'obj:process_equipment', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:pump', 'is_a', 'obj:process_equipment', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:hydraulic_press', 'is_a', 'obj:process_equipment', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:separator', 'is_a', 'obj:process_equipment', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:packaging_machine', 'is_a', 'obj:process_equipment', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:conveyor', 'used_for', 'act:move', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:hopper', 'used_for', 'act:process', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:mixer', 'used_for', 'act:process', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:stirred_apparatus', 'used_for', 'act:process', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:furnace', 'used_for', 'act:process', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:dryer', 'used_for', 'act:process', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:heat_exchanger', 'used_for', 'act:process', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:pressure_vessel', 'used_for', 'act:process', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:crusher', 'used_for', 'act:process', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:dosing_machine', 'used_for', 'act:process', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:process_equipment', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:eqp1/10', 'kb'),
  ('obj:process_equipment', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:eqp1/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:process_equipment', 1, 'essential', 'is_a', 'obj:machine', 'технологическое оборудование — совокупность машин, аппаратов и устройств для выполнения технологических операций с сырьём или изделием', 'world:eqp1/10'),
  ('obj:conveyor', 1, 'essential', 'is_a', 'obj:process_equipment', 'конвейер — технологическое оборудование для непрерывного перемещения материала или изделия по заданной трассе', 'world:eqp1/10'),
  ('obj:hopper', 1, 'essential', 'is_a', 'obj:process_equipment', 'бункер — технологическое оборудование для временного накопления и регулируемой выдачи сыпучего или штучного материала', 'world:eqp1/10'),
  ('obj:mixer', 1, 'essential', 'is_a', 'obj:process_equipment', 'смеситель — технологическое оборудование для перемешивания компонентов и получения однородной смеси', 'world:eqp1/10'),
  ('obj:stirred_apparatus', 1, 'essential', 'is_a', 'obj:process_equipment', 'мешалочный аппарат — технологический аппарат, в котором рабочую среду перемешивают механической мешалкой', 'world:eqp1/10'),
  ('obj:furnace', 1, 'essential', 'is_a', 'obj:process_equipment', 'печь — технологическое оборудование для тепловой обработки материала в рабочем пространстве', 'world:eqp1/10'),
  ('obj:dryer', 1, 'essential', 'is_a', 'obj:process_equipment', 'сушилка — технологическое оборудование для удаления влаги из материала теплом и потоком сушильного агента', 'world:eqp1/10'),
  ('obj:heat_exchanger', 1, 'essential', 'is_a', 'obj:process_equipment', 'теплообменник — технологический аппарат для передачи теплоты между средами через разделяющую поверхность или при непосредственном контакте', 'world:eqp1/10'),
  ('obj:pressure_vessel', 1, 'essential', 'is_a', 'obj:process_equipment', 'сосуд под давлением — технологический аппарат, предназначенный для работы и хранения среды под давлением, отличным от атмосферного', 'world:eqp1/10'),
  ('obj:crusher', 1, 'essential', 'is_a', 'obj:process_equipment', 'дробилка — технологическое оборудование для разрушения кускового материала и уменьшения размера его частиц', 'world:eqp1/10'),
  ('obj:dosing_machine', 1, 'essential', 'is_a', 'obj:process_equipment', 'дозатор — технологическое оборудование для отмеривания и подачи заданного количества материала', 'world:eqp1/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.equipment', 'obj:process_equipment', 'world:eqp1/10'),
  ('dom:technology.equipment', 'obj:conveyor', 'world:eqp1/10'),
  ('dom:technology.equipment', 'obj:hopper', 'world:eqp1/10'),
  ('dom:technology.equipment', 'obj:mixer', 'world:eqp1/10'),
  ('dom:technology.equipment', 'obj:stirred_apparatus', 'world:eqp1/10'),
  ('dom:technology.equipment', 'obj:furnace', 'world:eqp1/10'),
  ('dom:technology.equipment', 'obj:dryer', 'world:eqp1/10'),
  ('dom:technology.equipment', 'obj:heat_exchanger', 'world:eqp1/10'),
  ('dom:technology.equipment', 'obj:pressure_vessel', 'world:eqp1/10'),
  ('dom:technology.equipment', 'obj:crusher', 'world:eqp1/10'),
  ('dom:technology.equipment', 'obj:dosing_machine', 'world:eqp1/10'),
  ('dom:technology.equipment', 'obj:elevator', 'world:eqp1/10'),
  ('dom:technology.equipment', 'obj:pump', 'world:eqp1/10'),
  ('dom:technology.equipment', 'obj:hydraulic_press', 'world:eqp1/10'),
  ('dom:technology.equipment', 'obj:separator', 'world:eqp1/10'),
  ('dom:technology.equipment', 'obj:packaging_machine', 'world:eqp1/10');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:conveyor', 'nominal_capacity', 'номинальная производительность конвейера', 1, 1, 'т/ч', 'значение выбирают по материалу, скорости и ширине несущего органа', 'kb', 'world:eqp1/10 — Спиваковский, «Транспортирующие машины»'),
  ('obj:pressure_vessel', 'design_pressure', 'расчётное давление сосуда', 1, 1, 'МПа', 'назначают по рабочей среде, температуре и условиям эксплуатации', 'kb', 'world:eqp1/10 — ГОСТ 34347-2017'),
  ('obj:dryer', 'drying_temperature', 'температура сушильного агента', 1, 1, '°C', 'режим зависит от материала и допустимого нагрева', 'kb', 'world:eqp1/10 — Плановский, «Процессы и аппараты химической технологии»');
