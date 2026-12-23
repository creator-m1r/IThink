-- Геология: область и основа — строение Земли, вещества недр, горные породы и ископаемые.
-- Уже существующие понятия geology, rock, mineral, crystal, volcano, earthquake, granite,
-- limestone и mineral_resources принадлежат другим слоям; этот файл связывает их с новой областью.
-- Метка строк — source = 'world:geology/10'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Геология», «Земля», «Тектоника плит»,
-- «Магма», «Лава», «Базальт», «Песчаник», «Кварц», «Полевой шпат», «Окаменелость»;
-- школьный учебник географии, раздел «Строение Земли».

DELETE FROM rita_concept WHERE source = 'world:geology/10';
DELETE FROM rita_relation WHERE source = 'world:geology/10';
DELETE FROM rita_essence WHERE source = 'world:geology/10';
DELETE FROM rita_domain_member WHERE source = 'world:geology/10';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:tectonic_plate', 'object', 'плита', 'тектонический', '', 'f', 'kb', 'world:geology/10', 'kb', NULL),
  ('obj:earth_crust', 'object', 'кора', 'земной', '', 'f', 'kb', 'world:geology/10', 'kb', NULL),
  ('obj:earth_mantle', 'object', 'мантия', 'земной', '', 'f', 'kb', 'world:geology/10', 'kb', NULL),
  ('obj:earth_core', 'object', 'ядро', 'земной', '', 'n', 'kb', 'world:geology/10', 'kb', NULL),
  ('obj:magma', 'object', 'магма', '', '', 'f', 'kb', 'world:geology/10', 'kb', NULL),
  ('obj:lava', 'object', 'лава', '', '', 'f', 'kb', 'world:geology/10', 'kb', NULL),
  ('obj:basalt', 'object', 'базальт', '', '', 'm', 'kb', 'world:geology/10', 'kb', NULL),
  ('obj:sandstone', 'object', 'песчаник', '', '', 'm', 'kb', 'world:geology/10', 'kb', NULL),
  ('obj:quartz', 'object', 'кварц', '', '', 'm', 'kb', 'world:geology/10', 'kb', NULL),
  ('obj:feldspar', 'object', 'шпат', 'полевой', '', 'm', 'kb', 'world:geology/10', 'kb', NULL),
  ('obj:sedimentary_rock', 'object', 'порода', 'осадочный', '', 'f', 'kb', 'world:geology/10', 'kb', NULL),
  ('obj:fossil', 'object', 'окаменелость', '', '', 'f', 'kb', 'world:geology/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:tectonic_plate', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:geology/10', 'kb'),
  ('obj:earth_crust', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:geology/10', 'kb'),
  ('obj:earth_mantle', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:geology/10', 'kb'),
  ('obj:earth_core', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:geology/10', 'kb'),
  ('obj:magma', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:geology/10', 'kb'),
  ('obj:lava', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:geology/10', 'kb'),
  ('obj:basalt', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/10', 'kb'),
  ('obj:sandstone', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/10', 'kb'),
  ('obj:quartz', 'is_a', 'obj:mineral', NULL, 1, 'kb', 'world:geology/10', 'kb'),
  ('obj:feldspar', 'is_a', 'obj:mineral', NULL, 1, 'kb', 'world:geology/10', 'kb'),
  ('obj:sedimentary_rock', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/10', 'kb'),
  ('obj:fossil', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:geology/10', 'kb'),
  ('obj:earth_crust', 'has_part', 'obj:tectonic_plate', NULL, 1, 'kb', 'world:geology/10', 'kb'),
  ('obj:rock', 'made_of', 'obj:mineral', NULL, 2, 'kb', 'world:geology/10', 'kb'),
  ('obj:granite', 'has_part', 'obj:quartz', NULL, 2, 'kb', 'world:geology/10', 'kb'),
  ('obj:granite', 'has_part', 'obj:feldspar', NULL, 3, 'kb', 'world:geology/10', 'kb'),
  ('obj:basalt', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geology/10', 'kb'),
  ('obj:sandstone', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geology/10', 'kb'),
  ('obj:sedimentary_rock', 'has_part', 'obj:fossil', NULL, 1, 'kb', 'world:geology/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:tectonic_plate', 1, 'essential', 'is_a', 'obj:part_notion', 'тектоническая плита — крупная часть литосферы, которая медленно перемещается по поверхности Земли', 'world:geology/10'),
  ('obj:earth_crust', 1, 'essential', 'is_a', 'obj:part_notion', 'земная кора — твёрдая наружная оболочка Земли, сложенная горными породами', 'world:geology/10'),
  ('obj:earth_mantle', 1, 'essential', 'is_a', 'obj:part_notion', 'земная мантия — толстый внутренний слой Земли между корой и ядром', 'world:geology/10'),
  ('obj:earth_core', 1, 'essential', 'is_a', 'obj:part_notion', 'земное ядро — центральная часть планеты, состоящая главным образом из железа и никеля', 'world:geology/10'),
  ('obj:magma', 1, 'essential', 'is_a', 'obj:substance', 'магма — расплавленное вещество, находящееся в недрах Земли и содержащее кристаллы и газы', 'world:geology/10'),
  ('obj:lava', 1, 'essential', 'is_a', 'obj:substance', 'лава — магма, которая вышла на поверхность Земли при извержении вулкана', 'world:geology/10'),
  ('obj:basalt', 1, 'essential', 'is_a', 'obj:rock', 'базальт — тёмная магматическая горная порода, образовавшаяся при застывании лавы', 'world:geology/10'),
  ('obj:sandstone', 1, 'essential', 'is_a', 'obj:rock', 'песчаник — осадочная горная порода, сложенная сцементированными зёрнами песка', 'world:geology/10'),
  ('obj:quartz', 1, 'essential', 'is_a', 'obj:mineral', 'кварц — распространённый минерал, состоящий из кремния и кислорода', 'world:geology/10'),
  ('obj:feldspar', 1, 'essential', 'is_a', 'obj:mineral', 'полевой шпат — группа распространённых породообразующих минералов', 'world:geology/10'),
  ('obj:sedimentary_rock', 1, 'essential', 'is_a', 'obj:rock', 'осадочная порода — горная порода, образованная накоплением и уплотнением осадка', 'world:geology/10'),
  ('obj:fossil', 1, 'essential', 'is_a', 'obj:thing', 'окаменелость — сохранившийся в горной породе остаток или след древнего организма', 'world:geology/10'),
  ('obj:basalt', 2, 'fact', 'fact', '', 'Базальт широко распространён в океанической коре.', 'world:geology/10'),
  ('obj:earth_crust', 2, 'fact', 'fact', '', 'Земная кора бывает материковой и океанической.', 'world:geology/10'),
  ('obj:fossil', 2, 'fact', 'fact', '', 'Окаменелости помогают узнавать о жизни и среде далёкого прошлого Земли.', 'world:geology/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:geology', 'world:geology/10'),
  ('dom:science.geology', 'obj:rock', 'world:geology/10'),
  ('dom:science.geology', 'obj:mineral', 'world:geology/10'),
  ('dom:science.geology', 'obj:crystal', 'world:geology/10'),
  ('dom:science.geology', 'obj:magma', 'world:geology/10'),
  ('dom:science.geology', 'obj:lava', 'world:geology/10'),
  ('dom:science.geology', 'obj:volcano', 'world:geology/10'),
  ('dom:science.geology', 'obj:earthquake', 'world:geology/10'),
  ('dom:science.geology', 'obj:tectonic_plate', 'world:geology/10'),
  ('dom:science.geology', 'obj:earth_crust', 'world:geology/10'),
  ('dom:science.geology', 'obj:earth_mantle', 'world:geology/10'),
  ('dom:science.geology', 'obj:earth_core', 'world:geology/10'),
  ('dom:science.geology', 'obj:granite', 'world:geology/10'),
  ('dom:science.geology', 'obj:basalt', 'world:geology/10'),
  ('dom:science.geology', 'obj:limestone', 'world:geology/10'),
  ('dom:science.geology', 'obj:sandstone', 'world:geology/10'),
  ('dom:science.geology', 'obj:quartz', 'world:geology/10'),
  ('dom:science.geology', 'obj:feldspar', 'world:geology/10'),
  ('dom:science.geology', 'obj:sedimentary_rock', 'world:geology/10'),
  ('dom:science.geology', 'obj:fossil', 'world:geology/10'),
  ('dom:science.geology', 'obj:mineral_resources', 'world:geology/10');
