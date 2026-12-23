-- Химия: история органической химии и её вещества в жизни — продолжение истории области (source = 'world:chemistry/90').
-- Шаги n = 16…27 идут после последнего записанного шага (n = 15, 1920 год) и не убывают по времени:
-- синтетический каучук Лебедева, теория химической связи Полинга, нейлон Карозерса, катализаторы Циглера и Натты,
-- двойная спираль ДНК, синтез пептидов Меррифилда, органический синтез Вудворда, фуллерены, полимеразная цепная
-- реакция, клик-химия, палладиевый катализ, асимметричный органокатализ.
-- Параметры — теплота сгорания, плотность и температуры кипения и плавления органических веществ и топлив.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия; Nobel Foundation; Encyclopaedia Britannica; CRC Handbook of Chemistry
-- and Physics; Г. Е. Рудзитис, Ф. Г. Фельдман, «Химия. 9 класс».

DELETE FROM rita_history WHERE source = 'world:chemistry/90';
DELETE FROM rita_measure WHERE source = 'world:chemistry/90';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.chemistry', 16, 1928, '1928', 'В 1928 году Сергей Лебедев разработал способ получения синтетического каучука полимеризацией бутадиена.', 'obj:caoutchouc', 'world:chemistry/90 — Большая российская энциклопедия, статья «Лебедев, Сергей Васильевич»'),
  ('dom:science.chemistry', 17, 1931, '1931', 'В 1931 году Лайнус Полинг применил квантовую механику к описанию химической связи в молекулах.', 'obj:molecule', 'world:chemistry/90 — Nobel Foundation, биография Лайнуса Полинга'),
  ('dom:science.chemistry', 18, 1935, '1935', 'В 1935 году Уоллес Карозерс синтезировал первые образцы нейлона — одного из первых полностью синтетических волокон.', 'obj:synthetic_fiber', 'world:chemistry/90 — Encyclopaedia Britannica, статья «Wallace Carothers»'),
  ('dom:science.chemistry', 19, 1953, '1953', 'В 1953 году Карл Циглер и Джулио Натта разработали катализаторы стереорегулярной полимеризации.', 'obj:polymer', 'world:chemistry/90 — Nobel Foundation, пресс-релиз о премии по химии 1963 года'),
  ('dom:science.chemistry', 20, 1953, '1953', 'В 1953 году Джеймс Уотсон и Фрэнсис Крик предложили модель двойной спирали молекулы ДНК.', NULL, 'world:chemistry/90 — Nobel Foundation, биография Джеймса Уотсона'),
  ('dom:science.chemistry', 21, 1963, '1963', 'В 1963 году Роберт Меррифилд разработал твердофазный синтез пептидов.', 'obj:protein', 'world:chemistry/90 — Nobel Foundation, биография Роберта Меррифилда'),
  ('dom:science.chemistry', 22, 1965, '1965', 'В 1965 году Роберт Вудворд получил Нобелевскую премию по химии за вклад в органический синтез.', NULL, 'world:chemistry/90 — Nobel Foundation, биография Роберта Вудворда'),
  ('dom:science.chemistry', 23, 1985, '1985', 'В 1985 году Харольд Крото, Ричард Смолли и Роберт Кёрл открыли фуллерены — новую форму углерода.', 'obj:carbon', 'world:chemistry/90 — Nobel Foundation, пресс-релиз о премии по химии 1996 года'),
  ('dom:science.chemistry', 24, 1993, '1993', 'В 1993 году Кэри Муллис получил Нобелевскую премию по химии за разработанный им в 1983 году метод полимеразной цепной реакции.', NULL, 'world:chemistry/90 — Nobel Foundation, пресс-релиз о премии по химии 1993 года'),
  ('dom:science.chemistry', 25, 2001, '2001', 'В 2001 году Барри Шарплесс с сотрудниками предложил концепцию клик-химии — быстрой сборки молекул из готовых блоков.', 'obj:chemical_reaction', 'world:chemistry/90 — Nobel Foundation, пресс-релиз о премии по химии 2022 года'),
  ('dom:science.chemistry', 26, 2010, '2010', 'В 2010 году Нобелевская премия по химии была присуждена за палладиевый катализ в органическом синтезе.', 'obj:chemical_reaction', 'world:chemistry/90 — Nobel Foundation, пресс-релиз о премии по химии 2010 года'),
  ('dom:science.chemistry', 27, 2021, '2021', 'В 2021 году Нобелевская премия по химии была присуждена за разработку асимметричного органокатализа.', 'obj:chemical_reaction', 'world:chemistry/90 — Nobel Foundation, пресс-релиз о премии по химии 2021 года');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:gasoline', 'heat_of_combustion', 'теплота сгорания', 44, 1, 'МДж/кг', 'низшая удельная теплота сгорания, среднее значение для автомобильного бензина', 'kb', 'world:chemistry/90 — Г. Е. Рудзитис, Ф. Г. Фельдман, «Химия. 9 класс»'),
  ('obj:methane', 'heat_of_combustion', 'теплота сгорания', 50, 1, 'МДж/кг', 'низшая удельная теплота сгорания', 'kb', 'world:chemistry/90 — Г. Е. Рудзитис, Ф. Г. Фельдман, «Химия. 9 класс»'),
  ('obj:sugar', 'heat_of_combustion', 'теплота сгорания', 33, 2, 'МДж/кг', 'для сахарозы', 'kb', 'world:chemistry/90 — CRC Handbook of Chemistry and Physics, Physical Constants of Organic Compounds'),
  ('obj:ethanol', 'heat_of_combustion', 'теплота сгорания', 27, 1, 'МДж/кг', 'низшая удельная теплота сгорания жидкого этанола', 'kb', 'world:chemistry/90 — Г. Е. Рудзитис, Ф. Г. Фельдман, «Химия. 9 класс»'),
  ('obj:gasoline', 'density', 'плотность', 750, 1, 'кг/м³', 'при 20 °C; зависит от марки бензина', 'kb', 'world:chemistry/90 — CRC Handbook of Chemistry and Physics, Physical Constants of Organic Compounds'),
  ('obj:ethanol', 'density', 'плотность', 789, 1, 'кг/м³', 'при 20 °C', 'kb', 'world:chemistry/90 — CRC Handbook of Chemistry and Physics, Physical Constants of Organic Compounds'),
  ('obj:ethanol', 'boiling_point', 'температура кипения', 392, 5, '°C', 'при нормальном атмосферном давлении', 'kb', 'world:chemistry/90 — CRC Handbook of Chemistry and Physics, Physical Constants of Organic Compounds'),
  ('obj:ethanol', 'melting_point', 'температура плавления', -114, 1, '°C', 'округлено; при нормальном давлении', 'kb', 'world:chemistry/90 — CRC Handbook of Chemistry and Physics, Physical Constants of Organic Compounds'),
  ('obj:methane', 'boiling_point', 'температура кипения', -323, 2, '°C', 'при нормальном атмосферном давлении', 'kb', 'world:chemistry/90 — CRC Handbook of Chemistry and Physics, Physical Constants of Organic Compounds'),
  ('obj:methane', 'density', 'плотность', 717, 1000, 'кг/м³', 'для газа при 0 °C и нормальном давлении', 'kb', 'world:chemistry/90 — CRC Handbook of Chemistry and Physics, Physical Constants of Organic Compounds'),
  ('obj:sugar', 'density', 'плотность', 1587, 1, 'кг/м³', 'для кристаллической сахарозы при 20 °C', 'kb', 'world:chemistry/90 — CRC Handbook of Chemistry and Physics, Physical Constants of Organic Compounds'),
  ('obj:glucose', 'density', 'плотность', 1540, 1, 'кг/м³', 'для кристаллической глюкозы при 20 °C', 'kb', 'world:chemistry/90 — CRC Handbook of Chemistry and Physics, Physical Constants of Organic Compounds'),
  ('obj:kerosene', 'density', 'плотность', 800, 1, 'кг/м³', 'при 20 °C; зависит от марки', 'kb', 'world:chemistry/90 — CRC Handbook of Chemistry and Physics, Physical Constants of Organic Compounds'),
  ('obj:diesel_fuel', 'density', 'плотность', 840, 1, 'кг/м³', 'при 15 °C; зависит от марки', 'kb', 'world:chemistry/90 — CRC Handbook of Chemistry and Physics, Physical Constants of Organic Compounds'),
  ('obj:mazut', 'density', 'плотность', 990, 1, 'кг/м³', 'при 20 °C; зависит от марки', 'kb', 'world:chemistry/90 — CRC Handbook of Chemistry and Physics, Physical Constants of Organic Compounds'),
  ('obj:carbon_dioxide', 'density', 'плотность', 198, 100, 'кг/м³', 'для газа при 0 °C и нормальном давлении', 'kb', 'world:chemistry/90 — CRC Handbook of Chemistry and Physics, Physical Constants of Organic Compounds');
