-- Электроника: числовые ориентиры и дополнительные связи для проверки ученика.
-- Метка строк — source = 'world:electronics/150'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: учебник физики для основной школы; IEC 60063; IEC 60038;
-- USB 2.0 Specification; справочники производителей электронных компонентов.

DELETE FROM rita_relation WHERE source = 'world:electronics/150';
DELETE FROM rita_measure WHERE source = 'world:electronics/150';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:electronics', 'has_part', 'obj:multimeter', NULL, 5, 'kb', 'world:electronics/150', 'kb'),
  ('obj:electronics', 'has_part', 'obj:printed_circuit_board', NULL, 6, 'kb', 'world:electronics/150', 'kb'),
  ('obj:electronics', 'has_part', 'obj:microcontroller', NULL, 7, 'kb', 'world:electronics/150', 'kb'),
  ('obj:electronics', 'has_part', 'obj:antenna', NULL, 8, 'kb', 'world:electronics/150', 'kb'),
  ('obj:power_supply_unit', 'has_part', 'obj:voltage_regulator', NULL, 4, 'kb', 'world:electronics/150', 'kb'),
  ('obj:power_supply_unit', 'has_part', 'obj:bridge_rectifier', NULL, 5, 'kb', 'world:electronics/150', 'kb'),
  ('obj:digital_oscilloscope', 'has_part', 'obj:electronic_probe', NULL, 1, 'kb', 'world:electronics/150', 'kb'),
  ('obj:electronic_voltmeter', 'has_part', 'obj:electronic_probe', NULL, 1, 'kb', 'world:electronics/150', 'kb'),
  ('obj:electronic_ammeter', 'has_part', 'obj:electronic_probe', NULL, 1, 'kb', 'world:electronics/150', 'kb'),
  ('obj:ohmmeter', 'has_part', 'obj:electronic_probe', NULL, 1, 'kb', 'world:electronics/150', 'kb'),
  ('obj:signal_generator', 'used_for', 'act:test', NULL, 2, 'kb', 'world:electronics/150', 'kb'),
  ('obj:electronic_load', 'used_for', 'act:test', NULL, 2, 'kb', 'world:electronics/150', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:voltage', 'logic_supply_five_volts', 'напряжение питания логической схемы', 5, 1, 'В', 'типичный уровень питания цифровой схемы; конкретная микросхема требует проверки паспорта', 'kb', 'world:electronics/150 — справочники цифровых интегральных схем'),
  ('obj:current_strength', 'led_indicator_current', 'ток индикаторного светодиода', 20, 1, 'мА', 'типичный ток учебного индикаторного светодиода; конкретный компонент требует проверки паспорта', 'kb', 'world:electronics/150 — справочники производителей светодиодов'),
  ('obj:resistance', 'resistor_one_hundred_ohms', 'сопротивление учебного резистора', 100, 1, 'Ом', 'распространённый номинал для учебной схемы', 'kb', 'world:electronics/150 — IEC 60063, ряды предпочтительных номиналов'),
  ('obj:electrical_power', 'resistor_quarter_watt', 'мощность выводного резистора', 1, 4, 'Вт', 'распространённое исполнение; фактическое значение указывает изготовитель', 'kb', 'world:electronics/150 — справочники производителей резисторов'),
  ('obj:capacitance', 'decoupling_capacitor', 'ёмкость развязывающего конденсатора', 100, 1, 'нФ', 'распространённый номинал керамического конденсатора около микросхемы', 'kb', 'world:electronics/150 — справочники производителей электронных компонентов'),
  ('obj:inductance', 'filter_inductor', 'индуктивность фильтрующего дросселя', 10, 1, 'мкГн', 'распространённый номинал; допустимый ток зависит от конструкции', 'kb', 'world:electronics/150 — каталоги производителей дросселей'),
  ('obj:frequency', 'mains_frequency_europe', 'частота сети переменного тока', 50, 1, 'Гц', 'номинальная частота промышленной сети в большинстве стран Европы и Азии', 'kb', 'world:electronics/150 — IEC 60038, стандартные напряжения и частоты'),
  ('obj:signal_amplitude', 'logic_signal_amplitude', 'амплитуда логического сигнала', 33, 10, 'В', 'типичный высокий уровень логики с питанием 3,3 В', 'kb', 'world:electronics/150 — справочники цифровых интегральных схем'),
  ('obj:electric_charge', 'millicoulomb_charge', 'электрический заряд одного милликулона', 1, 1000, 'Кл', 'одна тысячная кулона; приставка милли означает одну тысячную долю единицы', 'kb', 'world:electronics/150 — Международная система единиц СИ, Брошюра BIPM'),
  ('obj:energy_consumption', 'usb_device_energy_per_hour', 'энергия нагрузки мощностью пять ватт за час', 5, 1, 'Вт·ч', 'идеализированный расчёт при постоянной мощности пять ватт в течение одного часа', 'kb', 'world:electronics/150 — Международная система единиц СИ'),
  ('obj:temperature', 'soldering_tip_leaded', 'температура жала для свинцового припоя', 300, 1, '°C', 'типичный рабочий ориентир; температура зависит от припоя и компонента', 'kb', 'world:electronics/150 — IPC J-STD-001, рекомендации по пайке'),
  ('obj:measurement_range', 'multimeter_dc_current_range', 'диапазон постоянного тока мультиметра', 10, 1, 'А', 'распространённый верхний предел ручного цифрового мультиметра', 'kb', 'world:electronics/150 — IEC 61010-1 и каталоги цифровых мультиметров'),
  ('obj:voltage', 'usb_vbus_voltage', 'напряжение линии питания USB', 5, 1, 'В', 'номинальное напряжение линии VBUS USB 2.0', 'kb', 'world:electronics/150 — USB 2.0 Specification, Electrical characteristics'),
  ('obj:current_strength', 'usb_standard_port_current', 'ток стандартного порта USB 2.0', 500, 1, 'мА', 'максимальный ток стандартного downstream-порта до согласования режима высокой мощности', 'kb', 'world:electronics/150 — USB 2.0 Specification, раздел Unit Load'),
  ('obj:resistance', 'usb_signal_termination', 'сопротивление согласования линии USB', 45, 1, 'Ом', 'типичный дифференциальный импеданс одного согласующего резистора зависит от реализации интерфейса', 'kb', 'world:electronics/150 — USB 2.0 Specification, Electrical characteristics'),
  ('obj:frequency', 'microcontroller_clock', 'тактовая частота микроконтроллера', 16, 1, 'МГц', 'распространённый учебный ориентир; допустимая частота зависит от микроконтроллера', 'kb', 'world:electronics/150 — справочники микроконтроллеров');
