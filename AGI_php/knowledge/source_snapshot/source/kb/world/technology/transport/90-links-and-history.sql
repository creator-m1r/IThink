-- Транспорт, задача 90: связи деталей автомобиля и продолжение истории области. Новых понятий нет: все детали
-- и устройства созданы в файлах 10, 60 и 70. Здесь связи деталей с узлами (коробка передач — шестерни и подшипники,
-- двигатель и коленчатый вал — подшипники), назначение фар, правил и перехода, умение автомобиля перевозить людей,
-- а также шаги истории автомобиля после 1978 года: антиблокировочная система, подушка безопасности, обязательные
-- ремни, электронная стабилизация, электромобили и гибриды, контроль давления в шинах, камера заднего вида,
-- автоматическое экстренное торможение. Метка строк — source = 'world:transport/90'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Сведения: Encyclopaedia Britannica (статьи «Anti-lock
-- braking system», «Airbag», «Seat belt», «Electronic stability control», «Electric automobile», «Hybrid vehicle»,
-- «Nissan Leaf», «Tire-pressure monitoring system»); законодательство США о безопасности шин (TREAD Act, 2000) и
-- Регламент (ЕС) 2019/2144 о безопасности транспортных средств.

DELETE FROM rita_relation WHERE source = 'world:transport/90';
DELETE FROM rita_essence WHERE source = 'world:transport/90';
DELETE FROM rita_history WHERE source LIKE 'world:transport/90%';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:gearbox', 'has_part', 'obj:gear', NULL, 1, 'kb', 'world:transport/90', 'kb'),
  ('obj:gearbox', 'has_part', 'obj:bearing', NULL, 2, 'kb', 'world:transport/90', 'kb'),
  ('obj:engine', 'has_part', 'obj:bearing', NULL, 6, 'kb', 'world:transport/90', 'kb'),
  ('obj:crankshaft', 'has_part', 'obj:bearing', NULL, 1, 'kb', 'world:transport/90', 'kb'),
  ('obj:headlight', 'used_for', 'act:see', NULL, 2, 'kb', 'world:transport/90', 'kb'),
  ('obj:traffic_rules', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:transport/90', 'kb'),
  ('obj:pedestrian_crossing', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:transport/90', 'kb'),
  ('obj:brake', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:transport/90', 'kb'),
  ('obj:car', 'can', 'act:carry_people', NULL, 1, 'kb', 'world:transport/90', 'kb'),
  ('obj:electric_car', 'can', 'act:carry_people', NULL, 1, 'kb', 'world:transport/90', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:car', 20, 'fact', 'fact', '', 'Готлиб Даймлер и Карл Бенц независимо друг от друга создали автомобили с двигателями внутреннего сгорания в конце девятнадцатого века.', 'world:transport/90 — Encyclopaedia Britannica, статьи «Gottlieb Daimler» и «Karl Benz»'),
  ('obj:car', 21, 'fact', 'fact', '', 'В 1908 году компания Генри Форда начала выпуск модели Ford Model T, а применение конвейера позднее увеличило объём массового производства автомобилей.', 'world:transport/90 — Encyclopaedia Britannica, статья «Model T»'),
  ('obj:brake', 20, 'fact', 'fact', '', 'Дисковый тормоз прижимает тормозные колодки к плоскому диску, связанному с колесом.', 'world:transport/90 — Encyclopaedia Britannica, статья «Disc brake»'),
  ('obj:seat_belt', 20, 'fact', 'fact', '', 'В 1959 году Volvo начала устанавливать трёхточечный ремень безопасности на серийные автомобили.', 'world:transport/90 — Volvo Cars, история трёхточечного ремня безопасности');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.transport', 18, 1979, '1979', 'В 1979 году антиблокировочная система тормозов стала применяться на серийных легковых автомобилях и не позволяла колёсам блокироваться при торможении.', 'obj:brake_system', 'world:transport/90 — Encyclopaedia Britannica, статья «Anti-lock braking system»'),
  ('dom:technology.transport', 19, 1981, '1981', 'В 1981 году подушка безопасности для водителя стала доступна как дополнительное оборудование серийного легкового автомобиля.', 'obj:airbag', 'world:transport/90 — Encyclopaedia Britannica, статья «Airbag»'),
  ('dom:technology.transport', 20, 1983, '1983', 'В 1983 году в Великобритании ввели обязательное использование ремней безопасности на передних сиденьях автомобилей.', 'obj:seat_belt', 'world:transport/90 — Encyclopaedia Britannica, статья «Seat belt»'),
  ('dom:technology.transport', 21, 1995, '1995', 'В 1995 году на серийных автомобилях начали устанавливать электронную систему стабилизации, которая при заносе подтормаживает отдельные колёса.', 'obj:brake_system', 'world:transport/90 — Encyclopaedia Britannica, статья «Electronic stability control»'),
  ('dom:technology.transport', 22, 1996, '1996', 'В 1996 году начался выпуск электромобиля GM EV1 для движения по обычным дорогам.', 'obj:electric_car', 'world:transport/90 — Encyclopaedia Britannica, статья «Electric automobile»'),
  ('dom:technology.transport', 23, 1997, '1997', 'В 1997 году начался выпуск первого массового гибридного автомобиля, в котором работают бензиновый двигатель и электродвигатель.', 'obj:hybrid_car', 'world:transport/90 — Encyclopaedia Britannica, статья «Hybrid vehicle»'),
  ('dom:technology.transport', 24, 2000, '2000', 'В 2000 году в США приняли закон, который потребовал оснащать новые автомобили системой контроля давления в шинах.', 'obj:tire', 'world:transport/90 — законодательство США о безопасности шин (TREAD Act, 2000)'),
  ('dom:technology.transport', 25, 2008, '2008', 'В 2008 году начался выпуск электромобиля Tesla Roadster с литий-ионным аккумулятором.', 'obj:electric_car', 'world:transport/90 — Encyclopaedia Britannica, статья «Electric automobile»'),
  ('dom:technology.transport', 26, 2010, '2010', 'В 2010 году начался выпуск массового электромобиля Nissan Leaf, рассчитанного на повседневные поездки.', 'obj:electric_car', 'world:transport/90 — Encyclopaedia Britannica, статья «Nissan Leaf»'),
  ('dom:technology.transport', 27, 2018, '2018', 'В 2018 году в США новые легковые автомобили стали обязаны иметь камеру заднего вида или другое устройство обзора позади.', 'obj:car', 'world:transport/90 — National Highway Traffic Safety Administration, правило об обзоре сзади, 2018'),
  ('dom:technology.transport', 28, 2022, '2022', 'С 2022 года новые типы автомобилей в Евросоюзе обязаны иметь систему автоматического экстренного торможения.', 'obj:brake_system', 'world:transport/90 — Регламент (ЕС) 2019/2144 о безопасности транспортных средств');
