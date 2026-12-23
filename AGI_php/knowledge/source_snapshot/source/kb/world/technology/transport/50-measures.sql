-- Транспорт и связь: параметры области — скорости и высоты движения, космические скорости, размеры путей и
-- сооружений, рекорды транспорта и теплота сгорания топлива. Числа точной дробью с единицей и источником.
-- Метка строк — source = 'world:transport/50'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Encyclopaedia Britannica (статьи «Rocket», «TGV», «Maglev», «Akashi-Kaikyo Bridge», «Boeing 737»,
-- «Sikorsky X2», «Motorcycle»); Большая российская энциклопедия (статьи «Космические скорости», «Транссибирская
-- магистраль», «Железнодорожная колея», «Спутниковая связь»); А. В. Перышкин, «Физика. 8 класс», таблица удельной
-- теплоты сгорания топлива.

DELETE FROM rita_measure WHERE source LIKE 'world:transport/50%';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:steam_locomotive', 'rocket_speed', 'скорость паровоза «Ракета»', 48, 1, 'км/ч', 'паровоз «Ракета» Джорджа Стефенсона на испытаниях в Рейнхилл, 1829 год, округлённо', 'kb', 'world:transport/50 — Encyclopaedia Britannica, статья «Rocket»'),
  ('obj:train', 'record_speed', 'рекордная скорость поезда', 5748, 10, 'км/ч', 'поезд TGV V150 во Франции, 2007 год', 'kb', 'world:transport/50 — Guinness World Records, статья «Fastest train»'),
  ('obj:train', 'maglev_record_speed', 'рекордная скорость поезда на магнитной подвеске', 603, 1, 'км/ч', 'поезд L0 серии компании JR Central в Японии, 2015 год', 'kb', 'world:transport/50 — Guinness World Records, статья «Fastest maglev train»'),
  ('obj:airplane', 'cruising_speed', 'крейсерская скорость', 850, 1, 'км/ч', 'типичный пассажирский лайнер, крейсерский полёт, округлённо', 'kb', 'world:transport/50 — Boeing, 737 Airplane Characteristics for Airport Planning'),
  ('obj:airplane', 'cruising_altitude', 'высота крейсерского полёта', 11000, 1, 'м', 'типичный пассажирский лайнер, около одиннадцати километров', 'kb', 'world:transport/50 — Boeing, 737 Airplane Characteristics for Airport Planning'),
  ('obj:rocket', 'first_cosmic_velocity', 'первая космическая скорость', 7900, 1, 'м/с', 'у поверхности Земли, округлённо, около 7,9 километра в секунду', 'kb', 'world:transport/50 — Большая российская энциклопедия, статья «Космические скорости»'),
  ('obj:rocket', 'second_cosmic_velocity', 'вторая космическая скорость', 11200, 1, 'м/с', 'у поверхности Земли, округлённо, около 11,2 километра в секунду', 'kb', 'world:transport/50 — Большая российская энциклопедия, статья «Космические скорости»'),
  ('obj:satellite_comm', 'geostationary_altitude', 'высота геостационарной орбиты', 35786, 1, 'км', 'высота над поверхностью Земли на экваторе', 'kb', 'world:transport/50 — Международный союз электросвязи, справочник по спутниковым орбитам'),
  ('obj:satellite_comm', 'geostationary_period', 'период обращения геостационарного спутника', 1436, 1, 'мин', 'одни звёздные сутки, около 23 часов 56 минут', 'kb', 'world:transport/50 — Международный союз электросвязи, справочник по спутниковым орбитам'),
  ('obj:bridge', 'suspension_bridge_main_span', 'длина главного пролёта подвесного моста', 1991, 1, 'м', 'мост Акаси-Кайкё в Японии; значение относится к главному пролёту подвесного моста', 'kb', 'world:transport/50 — Encyclopaedia Britannica, статья «Akashi-Kaikyo Bridge»'),
  ('obj:rail', 'track_gauge_russia', 'ширина железнодорожной колеи', 1520, 1, 'мм', 'расстояние между внутренними гранями головок рельсов, Россия и страны СНГ', 'kb', 'world:transport/50 — Большая российская энциклопедия, статья «Железнодорожная колея»'),
  ('obj:rail', 'trans_siberian_length', 'протяжённость Транссибирской магистрали', 9288, 1, 'км', 'железнодорожная магистраль Москва — Владивосток', 'kb', 'world:transport/50 — Большая российская энциклопедия, статья «Транссибирская магистраль»'),
  ('obj:helicopter', 'record_speed', 'рекордная скорость вертолёта', 481, 1, 'км/ч', 'вертолёт Sikorsky X2, 2010 год, округлённо', 'kb', 'world:transport/50 — Fédération Aéronautique Internationale, рекорд Sikorsky X2, 2010'),
  ('obj:motorcycle', 'record_speed', 'рекордная скорость мотоцикла', 6057, 10, 'км/ч', 'обтекаемый мотоцикл Top Oil-Ack Attack, соляное озеро Бонневилл, 2010 год', 'kb', 'world:transport/50 — Fédération Internationale de Motocyclisme, рекорд скорости мотоцикла, 2010'),
  ('obj:fuel', 'petrol_heat_of_combustion', 'удельная теплота сгорания бензина', 44, 1, 'МДж/кг', 'округлённо, при полном сгорании', 'kb', 'world:transport/50 — А. В. Перышкин, «Физика. 8 класс», таблица удельной теплоты сгорания топлива');
