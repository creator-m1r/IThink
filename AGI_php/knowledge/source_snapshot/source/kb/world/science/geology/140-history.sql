-- Геология: история современной геологии и планетарных геологических исследований.
-- Шаги продолжают 90-history.sql: n = 19, 20, … Метка строк — source = 'world:geology/140'.
-- Сведения: NASA, материалы миссий Mars 2020 и InSight; IUGS Geological Heritage Sites;
-- NASA OSIRIS-REx; International Commission on Stratigraphy; CNSA, миссия Chang'e 6.

DELETE FROM rita_history WHERE source LIKE 'world:geology/140%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.geology', 19, 2021, '2021', 'В 2021 году марсоход Perseverance начал исследование геологии кратера Езеро на Марсе и отбор образцов горных пород.', 'obj:crater', 'world:geology/140 — NASA, материалы миссии Mars 2020 Perseverance'),
  ('dom:science.geology', 20, 2021, '2021', 'В 2021 году миссия Mars 2020 получила первый образец породы, запечатанный для возможной доставки с Марса на Землю.', 'obj:rock', 'world:geology/140 — NASA, Mars Sample Return: материалы отбора образцов Perseverance'),
  ('dom:science.geology', 21, 2022, '2022', 'В 2022 году Международный союз геологических наук объявил первые сто объектов международного геологического наследия.', 'obj:geology', 'world:geology/140 — IUGS, International Geoscience Geosite Programme'),
  ('dom:science.geology', 22, 2022, '2022', 'В 2022 году миссия InSight завершила работу после регистрации марсотрясений и получения данных о внутреннем строении Марса.', 'obj:earth_crust', 'world:geology/140 — NASA, InSight Mission: завершение миссии и результаты сейсмологии'),
  ('dom:science.geology', 23, 2023, '2023', 'В 2023 году аппарат OSIRIS-REx доставил на Землю образцы вещества астероида Бенну для геологического и минералогического изучения.', 'obj:mineral', 'world:geology/140 — NASA, OSIRIS-REx: возвращение образца астероида Бенну'),
  ('dom:science.geology', 24, 2023, '2023', 'В 2023 году исследование образца Бенну выявило присутствие водоносных минералов и углеродсодержащего вещества, важных для изучения ранней Солнечной системы.', 'obj:mineral', 'world:geology/140 — NASA, OSIRIS-REx: первые результаты анализа образца Бенну'),
  ('dom:science.geology', 25, 2024, '2024', 'В 2024 году Международная комиссия по стратиграфии отклонила предложение выделить антропоцен как отдельную эпоху геологической шкалы времени.', 'obj:stratigraphy', 'world:geology/140 — International Commission on Stratigraphy, решение по предложению Anthropocene'),
  ('dom:science.geology', 26, 2024, '2024', 'В 2024 году миссия Chang''e 6 доставила на Землю первые образцы с обратной стороны Луны для изучения её геологической истории.', 'obj:geologic_time', 'world:geology/140 — CNSA, материалы миссии Chang''e 6');
