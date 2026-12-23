-- Геология: дополнительные значения и связи для пород, форм рельефа и геофона.
-- Источник: USGS и учебные материалы по геологии.

DELETE FROM rita_relation WHERE source = 'world:geology/520';
DELETE FROM rita_essence WHERE source = 'world:geology/520';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:oolite', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/520', 'kb'),
  ('obj:marl', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/520', 'kb'),
  ('obj:siltstone', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/520', 'kb'),
  ('obj:ironstone', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/520', 'kb'),
  ('obj:hornfels', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/520', 'kb'),
  ('obj:eclogite', 'has_quality', 'obj:pressure', NULL, 1, 'kb', 'world:geology/520', 'kb'),
  ('obj:granulite', 'has_quality', 'obj:temperature', NULL, 1, 'kb', 'world:geology/520', 'kb'),
  ('obj:soapstone', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/520', 'kb'),
  ('obj:moulin', 'has_part', 'obj:ice', 1, 1, 'kb', 'world:geology/520', 'kb'),
  ('obj:nunatak', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/520', 'kb'),
  ('obj:roche_moutonnee', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/520', 'kb'),
  ('obj:pediment', 'has_quality', 'obj:height', NULL, 1, 'kb', 'world:geology/520', 'kb'),
  ('obj:playa', 'has_part', 'obj:salt', 1, 1, 'kb', 'world:geology/520', 'kb'),
  ('obj:inselberg', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/520', 'kb'),
  ('obj:badland', 'has_part', 'obj:rock', 1, 1, 'kb', 'world:geology/520', 'kb'),
  ('obj:peneplain', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/520', 'kb'),
  ('obj:guyot', 'has_quality', 'obj:height', NULL, 1, 'kb', 'world:geology/520', 'kb'),
  ('obj:geophone', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:geology/520', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:oolite', 3, 'fact', 'fact', '', 'Оолит формируется при осаждении минералов вокруг зёрен в движущейся воде.', 'world:geology/520'),
  ('obj:marl', 3, 'fact', 'fact', '', 'Мергель содержит переменные доли карбонатного и глинистого материала.', 'world:geology/520'),
  ('obj:siltstone', 3, 'fact', 'fact', '', 'Алевролит отличается размером частиц от песчаника и глинистого сланца.', 'world:geology/520'),
  ('obj:ironstone', 3, 'fact', 'fact', '', 'Железняк может образовывать пласты в осадочных толщах.', 'world:geology/520'),
  ('obj:hornfels', 3, 'fact', 'fact', '', 'Роговик не имеет выраженной слоистости из-за контактового метаморфизма.', 'world:geology/520'),
  ('obj:eclogite', 3, 'fact', 'fact', '', 'Экლოგит сохраняет признаки высокого давления и сравнительно высокой температуры.', 'world:geology/520'),
  ('obj:granulite', 3, 'fact', 'fact', '', 'Гранулит обычно содержит минералы, устойчивые при высокой температуре.', 'world:geology/520'),
  ('obj:soapstone', 3, 'fact', 'fact', '', 'Талькохлорит используют как поделочный и облицовочный камень.', 'world:geology/520'),
  ('obj:moulin', 3, 'fact', 'fact', '', 'Ледниковая мельница переносит талую воду к основанию ледника.', 'world:geology/520'),
  ('obj:nunatak', 3, 'fact', 'fact', '', 'Нунатак остаётся открытым среди окружающего ледникового покрова.', 'world:geology/520'),
  ('obj:roche_moutonnee', 3, 'fact', 'fact', '', 'Бараньи лбы возникают при движении ледника по выступам коренных пород.', 'world:geology/520'),
  ('obj:pediment', 3, 'fact', 'fact', '', 'Педимент имеет небольшой уклон от подножия горы к прилегающей равнине.', 'world:geology/520'),
  ('obj:playa', 3, 'fact', 'fact', '', 'Плейя заполняется водой после редких сильных дождей.', 'world:geology/520'),
  ('obj:inselberg', 3, 'fact', 'fact', '', 'Островные горы часто сложены устойчивыми к выветриванию породами.', 'world:geology/520'),
  ('obj:badland', 3, 'fact', 'fact', '', 'Бедленд пересечён многочисленными оврагами и вод промоинами.', 'world:geology/520'),
  ('obj:peneplain', 3, 'fact', 'fact', '', 'Пенеплен формируется при длительном выравнивании рельефа эрозией.', 'world:geology/520'),
  ('obj:guyot', 3, 'fact', 'fact', '', 'Гайот находится под водой и имеет плоскую вершину.', 'world:geology/520'),
  ('obj:geophone', 3, 'fact', 'fact', '', 'Геофон регистрирует колебания грунта при сейсмических исследованиях.', 'world:geology/520');
