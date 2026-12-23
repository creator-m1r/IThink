-- Электроника: измерительные приборы и числовые ориентиры для проверки ученика.
-- Метка строк — source = 'world:electronics/100'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: учебник физики для основной школы; ГОСТ 8.401-80; IEC 61010-1;
-- IEC 60038; IEC 60063; справочники производителей измерительных приборов.

DELETE FROM rita_concept WHERE source = 'world:electronics/100';
DELETE FROM rita_relation WHERE source = 'world:electronics/100';
DELETE FROM rita_essence WHERE source = 'world:electronics/100';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/100';
DELETE FROM rita_measure WHERE source = 'world:electronics/100';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:electronic_voltmeter', 'object', 'вольтметр', 'электронный', '', 'm', 'kb', 'world:electronics/100', 'kb', NULL),
  ('obj:electronic_ammeter', 'object', 'амперметр', 'электронный', '', 'm', 'kb', 'world:electronics/100', 'kb', NULL),
  ('obj:ohmmeter', 'object', 'прибор', 'омметр', '', 'm', 'kb', 'world:electronics/100', 'kb', NULL),
  ('obj:digital_oscilloscope', 'object', 'осциллограф', 'цифровой', '', 'm', 'kb', 'world:electronics/100', 'kb', NULL),
  ('obj:resettable_fuse', 'object', 'предохранитель', 'самовосстанавливающийся', '', 'm', 'kb', 'world:electronics/100', 'kb', NULL),
  ('obj:electronic_probe', 'object', 'пробник', 'электронный', '', 'm', 'kb', 'world:electronics/100', 'kb', NULL),
  ('obj:measurement_range', 'object', 'диапазон', 'измерительный', '', 'm', 'kb', 'world:electronics/100', 'kb', NULL),
  ('obj:reference_signal', 'object', 'сигнал', 'опорный', '', 'm', 'kb', 'world:electronics/100', 'kb', NULL),
  ('obj:calibration', 'object', 'калибровка', '', '', 'f', 'kb', 'world:electronics/100', 'kb', NULL),
  ('obj:measurement_safety', 'object', 'безопасность', 'измерительный', '', 'f', 'kb', 'world:electronics/100', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:electronic_voltmeter', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/100', 'kb'),
  ('obj:electronic_ammeter', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/100', 'kb'),
  ('obj:ohmmeter', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/100', 'kb'),
  ('obj:digital_oscilloscope', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/100', 'kb'),
  ('obj:resettable_fuse', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:electronics/100', 'kb'),
  ('obj:electronic_probe', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:electronics/100', 'kb'),
  ('obj:measurement_range', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/100', 'kb'),
  ('obj:reference_signal', 'is_a', 'obj:signal_amplitude', NULL, 1, 'kb', 'world:electronics/100', 'kb'),
  ('obj:calibration', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:electronics/100', 'kb'),
  ('obj:measurement_safety', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:electronics/100', 'kb'),
  ('obj:electronic_voltmeter', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/100', 'kb'),
  ('obj:electronic_ammeter', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/100', 'kb'),
  ('obj:ohmmeter', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/100', 'kb'),
  ('obj:digital_oscilloscope', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/100', 'kb'),
  ('obj:resettable_fuse', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/100', 'kb'),
  ('obj:electronic_probe', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/100', 'kb'),
  ('obj:measurement_range', 'part_of', 'obj:multimeter', NULL, 1, 'kb', 'world:electronics/100', 'kb'),
  ('obj:reference_signal', 'used_for', 'act:test', NULL, 1, 'kb', 'world:electronics/100', 'kb'),
  ('obj:calibration', 'used_for', 'act:test', NULL, 1, 'kb', 'world:electronics/100', 'kb'),
  ('obj:measurement_safety', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/100', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:electronic_voltmeter', 1, 'essential', 'is_a', 'obj:device', 'электронный вольтметр — прибор для измерения электрического напряжения между двумя точками цепи', 'world:electronics/100'),
  ('obj:electronic_ammeter', 1, 'essential', 'is_a', 'obj:device', 'электронный амперметр — прибор для измерения силы электрического тока в цепи', 'world:electronics/100'),
  ('obj:ohmmeter', 1, 'essential', 'is_a', 'obj:device', 'омметр — прибор для измерения электрического сопротивления', 'world:electronics/100'),
  ('obj:digital_oscilloscope', 1, 'essential', 'is_a', 'obj:device', 'цифровой осциллограф — прибор для наблюдения изменения электрического сигнала во времени', 'world:electronics/100'),
  ('obj:resettable_fuse', 1, 'essential', 'is_a', 'obj:part', 'самовосстанавливающийся предохранитель — защитная деталь, которая разрывает цепь при чрезмерном токе и восстанавливает проводимость после охлаждения', 'world:electronics/100'),
  ('obj:electronic_probe', 1, 'essential', 'is_a', 'obj:part', 'электронный пробник — соединительная деталь для передачи сигнала от проверяемой точки к прибору', 'world:electronics/100'),
  ('obj:measurement_range', 1, 'essential', 'is_a', 'obj:physical_quantity', 'измерительный диапазон — интервал значений величины, в котором прибор измеряет с заданными характеристиками', 'world:electronics/100'),
  ('obj:reference_signal', 1, 'essential', 'is_a', 'obj:signal_amplitude', 'опорный сигнал — заранее известный сигнал для настройки или проверки электронной схемы', 'world:electronics/100'),
  ('obj:calibration', 1, 'essential', 'is_a', 'obj:activity', 'калибровка — установление связи показаний прибора с известными значениями величины', 'world:electronics/100'),
  ('obj:measurement_safety', 1, 'essential', 'is_a', 'obj:notion', 'измерительная безопасность — правила работы, уменьшающие риск поражения током и повреждения оборудования при измерениях', 'world:electronics/100');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:electronic_voltmeter', 'world:electronics/100'),
  ('dom:technology.electronics', 'obj:electronic_ammeter', 'world:electronics/100'),
  ('dom:technology.electronics', 'obj:ohmmeter', 'world:electronics/100'),
  ('dom:technology.electronics', 'obj:digital_oscilloscope', 'world:electronics/100'),
  ('dom:technology.electronics', 'obj:resettable_fuse', 'world:electronics/100'),
  ('dom:technology.electronics', 'obj:electronic_probe', 'world:electronics/100'),
  ('dom:technology.electronics', 'obj:measurement_range', 'world:electronics/100'),
  ('dom:technology.electronics', 'obj:reference_signal', 'world:electronics/100'),
  ('dom:technology.electronics', 'obj:calibration', 'world:electronics/100'),
  ('dom:technology.electronics', 'obj:measurement_safety', 'world:electronics/100');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:voltage', 'household_nominal_voltage', 'номинальное напряжение бытовой сети', 230, 1, 'В', 'однофазная сеть переменного тока, стандарт IEC 60038', 'kb', 'world:electronics/100 — IEC 60038, стандартные напряжения'),
  ('obj:frequency', 'mains_frequency', 'частота промышленной сети', 50, 1, 'Гц', 'частота переменного тока в большинстве стран Европы и Азии', 'kb', 'world:electronics/100 — IEC 60038, частота сетей'),
  ('obj:current_strength', 'usb_default_current', 'ток единичной нагрузки USB 2.0', 100, 1, 'мА', 'единичная нагрузка USB 2.0', 'kb', 'world:electronics/100 — USB 2.0 Specification, раздел Unit Load'),
  ('obj:resistance', 'one_kiloohm', 'распространённое сопротивление резистора', 1, 1, 'кОм', 'номинал резистора для учебных электронных схем', 'kb', 'world:electronics/100 — IEC 60063, ряд предпочтительных номиналов'),
  ('obj:electrical_power', 'led_indicator_power', 'мощность индикаторного светодиода', 50, 1, 'мВт', 'типичное значение при токе около 20 мА; зависит от компонента', 'kb', 'world:electronics/100 — справочники производителей светодиодов'),
  ('obj:capacitance', 'decoupling_capacitance', 'ёмкость развязывающего конденсатора', 100, 1, 'нФ', 'распространённый номинал керамического конденсатора у микросхемы', 'kb', 'world:electronics/100 — справочники производителей электронных компонентов'),
  ('obj:inductance', 'power_inductor', 'индуктивность силового дросселя', 10, 1, 'мкГн', 'распространённый номинал; ток насыщения зависит от конструкции', 'kb', 'world:electronics/100 — каталоги производителей дросселей'),
  ('obj:electric_charge', 'coulomb_charge', 'электрический заряд одного кулона', 1, 1, 'Кл', 'единица электрического заряда в Международной системе единиц', 'kb', 'world:electronics/100 — Международная система единиц СИ, Брошюра BIPM'),
  ('obj:signal_amplitude', 'logic_high_amplitude', 'амплитуда логического сигнала низкого напряжения', 33, 10, 'В', 'типичный уровень питания цифровой схемы с логикой 3,3 В', 'kb', 'world:electronics/100 — справочники цифровых интегральных схем'),
  ('obj:energy_consumption', 'kilowatt_hour', 'энергия одного киловатт-часа', 3600000, 1, 'Дж', 'соотношение единиц энергии: 1 кВт·ч равен 3,6 МДж', 'kb', 'world:electronics/100 — Международная система единиц СИ'),
  ('obj:temperature', 'soldering_tip_temperature', 'температура жала для бессвинцовой пайки', 350, 1, '°C', 'типичный рабочий диапазон зависит от припоя и компонента', 'kb', 'world:electronics/100 — IPC J-STD-001, рекомендации по пайке'),
  ('obj:measurement_range', 'multimeter_dc_voltage_range', 'диапазон постоянного напряжения мультиметра', 600, 1, 'В', 'распространённый верхний предел ручного цифрового мультиметра', 'kb', 'world:electronics/100 — IEC 61010-1 и каталоги цифровых мультиметров'),
  ('obj:frequency', 'audio_upper_frequency', 'верхняя граница слышимого диапазона', 20000, 1, 'Гц', 'приближённое значение для молодого человека; индивидуальный диапазон различается', 'kb', 'world:electronics/100 — учебник физики, раздел «Звук»'),
  ('obj:voltage', 'safety_extra_low_voltage', 'условно безопасное сверхнизкое напряжение', 50, 1, 'В', 'порог из стандартов защитных сверхнизких напряжений; условия применения задаются стандартом', 'kb', 'world:electronics/100 — IEC 61140, защита от поражения электрическим током'),
  ('obj:resistance', 'protective_earth_reference', 'сопротивление защитного заземления', 4, 1, 'Ом', 'пример предельного значения для учебного расчёта; конкретные нормы зависят от системы и проекта', 'kb', 'world:electronics/100 — Правила устройства электроустановок, требования к заземлению');
