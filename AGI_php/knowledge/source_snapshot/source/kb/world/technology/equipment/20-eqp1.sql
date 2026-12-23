-- Части технологического оборудования и их свойства: рама, станина, привод,
-- корпус, рабочий орган, опора, люк, штуцер, обечайка, днище, барабан,
-- роликоопора, мешалка, вал и уплотнение.
-- Метка строк — source = 'world:eqp1/20'. Источники: ГОСТ 12.2.003-91,
-- ГОСТ 34347-2017, Большая российская энциклопедия; Анурьев, Спиваковский,
-- Лащинский, Плановский и Касаткин.

DELETE FROM rita_concept WHERE source = 'world:eqp1/20';
DELETE FROM rita_relation WHERE source = 'world:eqp1/20';
DELETE FROM rita_essence WHERE source = 'world:eqp1/20';
DELETE FROM rita_domain_member WHERE source = 'world:eqp1/20';
DELETE FROM rita_measure WHERE source LIKE 'world:eqp1/20%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:equipment_frame', 'object', 'рама', 'технологический', '', 'f', 'kb', 'world:eqp1/20', 'kb', NULL),
  ('obj:equipment_bed', 'object', 'станина', 'оборудование', '', 'f', 'kb', 'world:eqp1/20', 'kb', NULL),
  ('obj:equipment_drive', 'object', 'привод', 'технологический', '', 'm', 'kb', 'world:eqp1/20', 'kb', NULL),
  ('obj:process_housing', 'object', 'корпус', 'технологический', '', 'm', 'kb', 'world:eqp1/20', 'kb', NULL),
  ('obj:working_body', 'object', 'орган', 'рабочий', '', 'm', 'kb', 'world:eqp1/20', 'kb', NULL),
  ('obj:equipment_hatch', 'object', 'люк', 'технологический', '', 'm', 'kb', 'world:eqp1/20', 'kb', NULL),
  ('obj:process_nozzle', 'object', 'штуцер', 'технологический', '', 'm', 'kb', 'world:eqp1/20', 'kb', NULL),
  ('obj:apparatus_shell', 'object', 'обечайка', 'аппарат', '', 'f', 'kb', 'world:eqp1/20', 'kb', NULL),
  ('obj:apparatus_bottom', 'object', 'днище', 'аппарат', '', 'n', 'kb', 'world:eqp1/20', 'kb', NULL),
  ('obj:roller_support', 'object', 'опора', 'роликовый', '', 'f', 'kb', 'world:eqp1/20', 'kb', NULL),
  ('obj:process_agitator', 'object', 'мешалка', 'технологический', '', 'f', 'kb', 'world:eqp1/20', 'kb', NULL),
  ('obj:equipment_drum', 'object', 'барабан', 'технологический', '', 'm', 'kb', 'world:eqp1/20', 'kb', NULL),
  ('obj:equipment_impeller', 'object', 'колесо', 'рабочий', '', 'n', 'kb', 'world:eqp1/20', 'kb', NULL),
  ('obj:equipment_cover', 'object', 'крышка', 'технологический', '', 'f', 'kb', 'world:eqp1/20', 'kb', NULL),
  ('obj:equipment_flange', 'object', 'фланец', 'технологический', '', 'm', 'kb', 'world:eqp1/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:equipment_frame', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:equipment_bed', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:equipment_drive', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:process_housing', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:working_body', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:equipment_hatch', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:process_nozzle', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:apparatus_shell', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:apparatus_bottom', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:roller_support', 'is_a', 'obj:support', NULL, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:process_agitator', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:equipment_drum', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:equipment_impeller', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:equipment_cover', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:equipment_flange', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:process_equipment', 'has_part', 'obj:equipment_frame', 1, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:process_equipment', 'has_part', 'obj:equipment_bed', 1, 2, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:process_equipment', 'has_part', 'obj:equipment_drive', 1, 3, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:process_equipment', 'has_part', 'obj:process_housing', 1, 4, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:process_equipment', 'has_part', 'obj:working_body', 1, 5, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:process_equipment', 'has_part', 'obj:support', NULL, 6, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:process_equipment', 'has_part', 'obj:equipment_hatch', NULL, 7, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:process_equipment', 'has_part', 'obj:process_nozzle', NULL, 8, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:process_equipment', 'has_part', 'obj:apparatus_shell', NULL, 9, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:process_equipment', 'has_part', 'obj:apparatus_bottom', NULL, 10, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:process_equipment', 'has_part', 'obj:shaft', NULL, 11, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:process_equipment', 'has_part', 'obj:seal_device', NULL, 12, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:process_equipment', 'has_part', 'obj:equipment_drum', NULL, 13, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:process_equipment', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:equipment_frame', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:process_housing', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:apparatus_shell', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:apparatus_bottom', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:process_equipment', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:equipment_frame', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:process_housing', 'has_quality', 'obj:pressure', NULL, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:equipment_drive', 'measured_in', 'obj:power', NULL, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:equipment_drum', 'measured_in', 'obj:speed', NULL, 1, 'kb', 'world:eqp1/20', 'kb'),
  ('obj:process_housing', 'measured_in', 'obj:volume', NULL, 1, 'kb', 'world:eqp1/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:equipment_frame', 1, 'essential', 'is_a', 'obj:part', 'технологическая рама — несущая часть оборудования, которая объединяет и передаёт нагрузку от его узлов', 'world:eqp1/20 — ГОСТ 12.2.003-91, общие требования к производственному оборудованию'),
  ('obj:equipment_bed', 1, 'essential', 'is_a', 'obj:part', 'оборудование станина — неподвижная опорная часть машины, на которой закрепляют узлы и механизмы', 'world:eqp1/20 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:equipment_drive', 1, 'essential', 'is_a', 'obj:device', 'технологический привод — устройство, которое подводит энергию и сообщает движение рабочему органу оборудования', 'world:eqp1/20 — Большая российская энциклопедия, статья «Привод»'),
  ('obj:process_housing', 1, 'essential', 'is_a', 'obj:part', 'технологический корпус — часть оборудования, которая ограждает рабочее пространство и удерживает внутренние узлы или среду', 'world:eqp1/20 — ГОСТ 34347-2017, сосуды и аппараты стальные сварные'),
  ('obj:working_body', 1, 'essential', 'is_a', 'obj:part', 'рабочий орган — часть машины, которая непосредственно воздействует на обрабатываемый материал или перемещаемую среду', 'world:eqp1/20 — ГОСТ 12.2.003-91, термины производственного оборудования'),
  ('obj:equipment_hatch', 1, 'essential', 'is_a', 'obj:part', 'технологический люк — закрываемое отверстие в корпусе оборудования для осмотра, загрузки или обслуживания', 'world:eqp1/20 — ГОСТ 34347-2017, конструктивные элементы аппаратов'),
  ('obj:process_nozzle', 1, 'essential', 'is_a', 'obj:part', 'технологический штуцер — патрубок с присоединительной частью для подвода или отвода рабочей среды и установки приборов', 'world:eqp1/20 — ГОСТ 34347-2017, штуцера сосудов и аппаратов'),
  ('obj:apparatus_shell', 1, 'essential', 'is_a', 'obj:part', 'аппарат обечайка — цилиндрическая или коническая стенка корпуса, образующая боковую поверхность аппарата', 'world:eqp1/20 — Лащинский, «Конструирование сварных химических аппаратов»'),
  ('obj:apparatus_bottom', 1, 'essential', 'is_a', 'obj:part', 'аппарат днище — замыкающая часть корпуса сосуда или аппарата, воспринимающая давление рабочей среды', 'world:eqp1/20 — ГОСТ 34347-2017, днища сосудов и аппаратов'),
  ('obj:roller_support', 1, 'essential', 'is_a', 'obj:support', 'роликовая опора — опора с роликами, которая поддерживает и направляет ленту или груз транспортирующего оборудования', 'world:eqp1/20 — Спиваковский, «Транспортирующие машины»'),
  ('obj:process_agitator', 1, 'essential', 'is_a', 'obj:part', 'технологическая мешалка — рабочая часть аппарата, которая перемешивает жидкую или сыпучую среду', 'world:eqp1/20 — Плановский, «Процессы и аппараты химической технологии»'),
  ('obj:equipment_drum', 1, 'essential', 'is_a', 'obj:part', 'технологический барабан — вращающаяся цилиндрическая часть оборудования, которая принимает, перемещает или обрабатывает материал', 'world:eqp1/20 — Спиваковский, «Транспортирующие машины»'),
  ('obj:equipment_impeller', 1, 'essential', 'is_a', 'obj:part', 'рабочее колесо — вращающаяся часть машины с лопастями, которая передаёт энергию потоку среды', 'world:eqp1/20 — Плановский, «Процессы и аппараты химической технологии»'),
  ('obj:equipment_cover', 1, 'essential', 'is_a', 'obj:part', 'технологическая крышка — съёмная часть корпуса, которая закрывает аппарат или доступ к его внутреннему пространству', 'world:eqp1/20 — Лащинский, «Конструирование сварных химических аппаратов»'),
  ('obj:equipment_flange', 1, 'essential', 'is_a', 'obj:part', 'технологический фланец — деталь с присоединительной поверхностью и отверстиями для разъёмного соединения частей оборудования', 'world:eqp1/20 — ГОСТ 12815-80, фланцы арматуры, соединительных частей и трубопроводов');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.equipment', 'obj:equipment_frame', 'world:eqp1/20'),
  ('dom:technology.equipment', 'obj:equipment_bed', 'world:eqp1/20'),
  ('dom:technology.equipment', 'obj:equipment_drive', 'world:eqp1/20'),
  ('dom:technology.equipment', 'obj:process_housing', 'world:eqp1/20'),
  ('dom:technology.equipment', 'obj:working_body', 'world:eqp1/20'),
  ('dom:technology.equipment', 'obj:equipment_hatch', 'world:eqp1/20'),
  ('dom:technology.equipment', 'obj:process_nozzle', 'world:eqp1/20'),
  ('dom:technology.equipment', 'obj:apparatus_shell', 'world:eqp1/20'),
  ('dom:technology.equipment', 'obj:apparatus_bottom', 'world:eqp1/20'),
  ('dom:technology.equipment', 'obj:roller_support', 'world:eqp1/20'),
  ('dom:technology.equipment', 'obj:process_agitator', 'world:eqp1/20'),
  ('dom:technology.equipment', 'obj:equipment_drum', 'world:eqp1/20'),
  ('dom:technology.equipment', 'obj:equipment_impeller', 'world:eqp1/20'),
  ('dom:technology.equipment', 'obj:equipment_cover', 'world:eqp1/20'),
  ('dom:technology.equipment', 'obj:equipment_flange', 'world:eqp1/20'),
  ('dom:technology.equipment', 'obj:shaft', 'world:eqp1/20'),
  ('dom:technology.equipment', 'obj:support', 'world:eqp1/20'),
  ('dom:technology.equipment', 'obj:seal_device', 'world:eqp1/20');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:process_equipment', 'nominal_capacity', 'номинальная производительность оборудования', 10, 1, 'т/ч', 'условный типовой номинал для подбора оборудования; уточняют по материалу и режиму', 'kb', 'world:eqp1/20 — Спиваковский, «Транспортирующие машины»'),
  ('obj:equipment_drive', 'nominal_power', 'номинальная мощность привода', 5, 1, 'кВт', 'условный типовой номинал для предварительного выбора привода; окончательное значение рассчитывают по нагрузке', 'kb', 'world:eqp1/20 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:process_housing', 'design_pressure', 'расчётное давление корпуса', 1, 1, 'МПа', 'условный пример расчётного давления; назначают по рабочей среде и температуре', 'kb', 'world:eqp1/20 — ГОСТ 34347-2017'),
  ('obj:process_housing', 'working_volume', 'рабочий объём корпуса', 1, 1, 'м³', 'условный типовой объём для предварительной компоновки аппарата', 'kb', 'world:eqp1/20 — Плановский, «Процессы и аппараты химической технологии»'),
  ('obj:equipment_drum', 'peripheral_speed', 'окружная скорость барабана', 1, 1, 'м/с', 'условный пример скорости; уточняют по материалу и конструкции барабана', 'kb', 'world:eqp1/20 — Спиваковский, «Транспортирующие машины»');
