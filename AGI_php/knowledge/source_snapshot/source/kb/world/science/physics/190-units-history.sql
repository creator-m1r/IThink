-- Физика, задача 190: история величин и единиц и события-следствия с величинами. Шаги истории продолжают
-- историю области dom:science.physics (n = 47…62): температурные шкалы, лошадиная сила, метрическая система,
-- абсолютные системы единиц, Метрическая конвенция, электрические единицы, Международная система единиц и её
-- переопределения через фундаментальные постоянные. В колонке year оставлено пусто, потому что история области уже
-- доходит до 2025 года и более ранние даты нарушили бы порядок; дата названа в when_ru и в самом предложении.
-- События связывают рост тока, напряжения, мощности, давления, частоты и силы с их следствиями.
-- Метка строк — source = 'world:physics/190'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Метрическая система мер», «Метр», «Лошадиная сила»,
-- «Цельсий», «Международная система единиц», «Вольт»; Encyclopaedia Britannica, статьи «Gauss», «Giovanni Giorgi»;
-- документы Международного бюро мер и весов (BIPM) и Генеральных конференций по мерам и весам;
-- школьные учебники физики, 8–9 классы.

DELETE FROM rita_event WHERE source = 'world:physics/190';
DELETE FROM rita_causal WHERE source = 'world:physics/190';
DELETE FROM rita_history WHERE source LIKE 'world:physics/190%';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:unit_current_grows', 'obj:current_strength', 'sg', 'расти/вырасти', '', 0, NULL, 'world:physics/190'),
  ('ev:unit_lamp_brighter', 'obj:electric_lamp', 'sg', 'становиться/стать', 'яркий:ins_sg_f', 0, 'яркий', 'world:physics/190'),
  ('ev:unit_power_grows', 'obj:electrical_power', 'sg', 'расти/вырасти', '', 0, NULL, 'world:physics/190'),
  ('ev:unit_kettle_heats_water', 'obj:electric_kettle', 'sg', 'нагревать', 'вода:acc_sg', 0, NULL, 'world:physics/190'),
  ('ev:unit_kettle_boils_water', 'obj:electric_kettle', 'sg', 'кипятить/вскипятить', 'вода:acc_sg быстро', 0, NULL, 'world:physics/190'),
  ('ev:unit_pressure_grows', 'obj:pressure', 'sg', 'расти/вырасти', 'над жидкость:ins_sg', 0, NULL, 'world:physics/190'),
  ('ev:unit_boiling_point_rises', 'obj:temperature', 'sg', 'повышаться/повыситься', 'кипение:gen_sg', 0, NULL, 'world:physics/190'),
  ('ev:unit_frequency_grows', 'obj:oscillation_frequency', 'sg', 'расти/вырасти', '', 0, NULL, 'world:physics/190'),
  ('ev:unit_pitch_rises', 'obj:pitch', 'sg', 'повышаться/повыситься', '', 0, NULL, 'world:physics/190'),
  ('ev:unit_voltage_grows', 'obj:voltage', 'sg', 'расти/вырасти', '', 0, NULL, 'world:physics/190'),
  ('ev:unit_resistance_grows', 'obj:resistance', 'sg', 'расти/вырасти', '', 0, NULL, 'world:physics/190'),
  ('ev:unit_current_drops', 'obj:current_strength', 'sg', 'падать/упасть', '', 0, NULL, 'world:physics/190'),
  ('ev:unit_force_grows', 'obj:force', 'sg', 'расти/вырасти', '', 0, NULL, 'world:physics/190'),
  ('ev:unit_pressure_from_force_grows', 'obj:pressure', 'sg', 'расти/вырасти', '', 0, NULL, 'world:physics/190'),
  ('ev:unit_temperature_grows', 'obj:temperature', 'sg', 'повышаться/повыситься', 'вода:gen_sg', 0, NULL, 'world:physics/190'),
  ('ev:unit_water_evaporates_faster', 'obj:water', 'sg', 'испаряться', 'быстро', 0, NULL, 'world:physics/190'),
  ('ev:unit_energy_grows', 'obj:energy', 'sg', 'расти/вырасти', 'вода:gen_sg', 0, NULL, 'world:physics/190');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:unit_current_grows', 'ev:unit_lamp_brighter', 1, 'world:physics/190'),
  ('ev:unit_power_grows', 'ev:unit_kettle_heats_water', 1, 'world:physics/190'),
  ('ev:unit_power_grows', 'ev:unit_kettle_boils_water', 2, 'world:physics/190'),
  ('ev:unit_current_grows', 'ev:unit_kettle_heats_water', 2, 'world:physics/190'),
  ('ev:unit_current_grows', 'ev:unit_kettle_boils_water', 3, 'world:physics/190'),
  ('ev:unit_pressure_grows', 'ev:unit_boiling_point_rises', 1, 'world:physics/190'),
  ('ev:unit_frequency_grows', 'ev:unit_pitch_rises', 1, 'world:physics/190'),
  ('ev:unit_voltage_grows', 'ev:unit_current_grows', 1, 'world:physics/190'),
  ('ev:unit_voltage_grows', 'ev:unit_lamp_brighter', 2, 'world:physics/190'),
  ('ev:unit_resistance_grows', 'ev:unit_current_drops', 1, 'world:physics/190'),
  ('ev:unit_force_grows', 'ev:unit_pressure_from_force_grows', 1, 'world:physics/190'),
  ('ev:unit_temperature_grows', 'ev:unit_water_evaporates_faster', 1, 'world:physics/190'),
  ('ev:unit_energy_grows', 'ev:unit_water_evaporates_faster', 2, 'world:physics/190');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.physics', 47, NULL, '1742', 'В 1742 году Андерс Цельсий предложил температурную шкалу, в которой расстояние между точками таяния льда и кипения воды разделено на сто градусов.', 'obj:celsius_degree', 'world:physics/190 — Большая российская энциклопедия, статья «Цельсий»'),
  ('dom:science.physics', 48, NULL, '1782', 'В 1782 году Джеймс Уатт ввёл единицу мощности для сравнения паровых машин с лошадьми, которую назвали лошадиной силой.', 'obj:horsepower', 'world:physics/190 — Большая российская энциклопедия, статья «Лошадиная сила»'),
  ('dom:science.physics', 49, NULL, '1791', 'В 1791 году Национальное собрание Франции приняло определение метра как одной десятимиллионной части четверти земного меридиана.', 'obj:meter', 'world:physics/190 — Большая российская энциклопедия, статья «Метр»'),
  ('dom:science.physics', 50, NULL, '1795', 'В 1795 году во Франции законом была введена метрическая система мер с основными единицами метром и граммом.', 'obj:measurement_unit', 'world:physics/190 — Большая российская энциклопедия, статья «Метрическая система мер»'),
  ('dom:science.physics', 51, NULL, '1799', 'В 1799 году во Франции изготовили платиновые прототипы метра и килограмма и передали их на хранение в Национальный архив.', 'obj:kilogram', 'world:physics/190 — Большая российская энциклопедия, статья «Метрическая система мер»'),
  ('dom:science.physics', 52, NULL, '1832', 'В 1832 году Карл Фридрих Гаусс предложил строить систему единиц на трёх основных единицах — длины, массы и времени.', 'obj:measurement_unit', 'world:physics/190 — Encyclopaedia Britannica, статья «Carl Friedrich Gauss»'),
  ('dom:science.physics', 53, NULL, '1875', 'В 1875 году в Париже семнадцать государств подписали Метрическую конвенцию, которая учредила Международное бюро мер и весов.', 'obj:measurement_unit', 'world:physics/190 — Международное бюро мер и весов, история Метрической конвенции'),
  ('dom:science.physics', 54, NULL, '1881', 'В 1881 году Первый международный конгресс электриков в Париже принял единицы вольт, ампер, ом, кулон и фарад.', 'obj:volt', 'world:physics/190 — Большая российская энциклопедия, статья «Вольт»'),
  ('dom:science.physics', 55, NULL, '1889', 'В 1889 году Первая Генеральная конференция по мерам и весам утвердила международные прототипы метра и килограмма.', 'obj:meter', 'world:physics/190 — Международное бюро мер и весов, Первая Генеральная конференция по мерам и весам'),
  ('dom:science.physics', 56, NULL, '1901', 'В 1901 году итальянский инженер Джованни Джорджи предложил добавить ампер к основным единицам метра, килограмма и секунды.', 'obj:ampere', 'world:physics/190 — Encyclopaedia Britannica, статья «Giovanni Giorgi»'),
  ('dom:science.physics', 57, NULL, '1948', 'В 1948 году Девятая Генеральная конференция по мерам и весам поручила подготовить практическую систему единиц для международного применения.', 'obj:measurement_unit', 'world:physics/190 — Международное бюро мер и весов, Девятая Генеральная конференция по мерам и весам'),
  ('dom:science.physics', 58, NULL, '1954', 'В 1954 году Десятая Генеральная конференция по мерам и весам выбрала основными единицами метр, килограмм, секунду, ампер, кельвин и канделу.', 'obj:kelvin', 'world:physics/190 — Международное бюро мер и весов, Десятая Генеральная конференция по мерам и весам'),
  ('dom:science.physics', 59, NULL, '1960', 'В 1960 году Одиннадцатая Генеральная конференция по мерам и весам утвердила Международную систему единиц с сокращённым названием СИ.', 'obj:measurement_unit', 'world:physics/190 — Международное бюро мер и весов, Одиннадцатая Генеральная конференция по мерам и весам'),
  ('dom:science.physics', 60, NULL, '1967', 'В 1967 году Тринадцатая Генеральная конференция по мерам и весам определила секунду через число колебаний атома цезия-133.', 'obj:second_unit', 'world:physics/190 — Международное бюро мер и весов, Тринадцатая Генеральная конференция по мерам и весам'),
  ('dom:science.physics', 61, NULL, '1983', 'В 1983 году Семнадцатая Генеральная конференция по мерам и весам определила метр через скорость света в вакууме.', 'obj:meter', 'world:physics/190 — Международное бюро мер и весов, Семнадцатая Генеральная конференция по мерам и весам'),
  ('dom:science.physics', 62, NULL, '2019', 'В 2019 году Двадцать шестая Генеральная конференция по мерам и весам переопределила килограмм, ампер, кельвин и моль через фундаментальные постоянные.', 'obj:kilogram', 'world:physics/190 — Международное бюро мер и весов, Двадцать шестая Генеральная конференция по мерам и весам');
