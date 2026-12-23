-- Геология: новые формы рельефа и горные породы.
-- Метка строк — source = 'world:geology/70'. Сведения: Большая российская энциклопедия,
-- статьи «Кратер», «Кальдера», «Морена», «Дюна», «Брекчия», «Конгломерат», «Гнейс»,
-- «Сланцы», «Обсидиан», «Пемза»; школьный учебник географии.

DELETE FROM rita_concept WHERE source = 'world:geology/70';
DELETE FROM rita_relation WHERE source = 'world:geology/70';
DELETE FROM rita_essence WHERE source = 'world:geology/70';
DELETE FROM rita_domain_member WHERE source = 'world:geology/70';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:crater', 'object', 'кратер', '', '', 'm', 'kb', 'world:geology/70', 'kb', NULL),
  ('obj:caldera', 'object', 'кальдера', '', '', 'f', 'kb', 'world:geology/70', 'kb', NULL),
  ('obj:volcanic_ash', 'object', 'пепел', 'вулканический', '', 'm', 'kb', 'world:geology/70', 'kb', NULL),
  ('obj:hot_spring', 'object', 'источник', 'горячий', '', 'm', 'kb', 'world:geology/70', 'kb', NULL),
  ('obj:stalactite', 'object', 'сталактит', '', '', 'm', 'kb', 'world:geology/70', 'kb', NULL),
  ('obj:stalagmite', 'object', 'сталагмит', '', '', 'm', 'kb', 'world:geology/70', 'kb', NULL),
  ('obj:moraine', 'object', 'морена', '', '', 'f', 'kb', 'world:geology/70', 'kb', NULL),
  ('obj:dune', 'object', 'дюна', '', '', 'f', 'kb', 'world:geology/70', 'kb', NULL),
  ('obj:loess', 'object', 'лёсс', '', '', 'm', 'kb', 'world:geology/70', 'kb', NULL),
  ('obj:breccia', 'object', 'брекчия', '', '', 'f', 'kb', 'world:geology/70', 'kb', NULL),
  ('obj:conglomerate', 'object', 'конгломерат', '', '', 'm', 'kb', 'world:geology/70', 'kb', NULL),
  ('obj:gneiss', 'object', 'гнейс', '', '', 'm', 'kb', 'world:geology/70', 'kb', NULL),
  ('obj:slate', 'object', 'сланец', '', '', 'm', 'kb', 'world:geology/70', 'kb', NULL),
  ('obj:obsidian', 'object', 'обсидиан', '', '', 'm', 'kb', 'world:geology/70', 'kb', NULL),
  ('obj:pumice', 'object', 'пемза', '', '', 'f', 'kb', 'world:geology/70', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:crater', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/70', 'kb'),
  ('obj:caldera', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/70', 'kb'),
  ('obj:volcanic_ash', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:geology/70', 'kb'),
  ('obj:hot_spring', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/70', 'kb'),
  ('obj:stalactite', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:geology/70', 'kb'),
  ('obj:stalagmite', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:geology/70', 'kb'),
  ('obj:moraine', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/70', 'kb'),
  ('obj:dune', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/70', 'kb'),
  ('obj:loess', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/70', 'kb'),
  ('obj:breccia', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/70', 'kb'),
  ('obj:conglomerate', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/70', 'kb'),
  ('obj:gneiss', 'is_a', 'obj:metamorphic_rock', NULL, 1, 'kb', 'world:geology/70', 'kb'),
  ('obj:slate', 'is_a', 'obj:metamorphic_rock', NULL, 1, 'kb', 'world:geology/70', 'kb'),
  ('obj:obsidian', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/70', 'kb'),
  ('obj:pumice', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/70', 'kb'),
  ('obj:volcano', 'has_part', 'obj:crater', NULL, 6, 'kb', 'world:geology/70', 'kb'),
  ('obj:volcano', 'has_part', 'obj:caldera', NULL, 7, 'kb', 'world:geology/70', 'kb'),
  ('obj:cave', 'has_part', 'obj:stalactite', NULL, 3, 'kb', 'world:geology/70', 'kb'),
  ('obj:cave', 'has_part', 'obj:stalagmite', NULL, 4, 'kb', 'world:geology/70', 'kb'),
  ('obj:stalactite', 'part_of', 'obj:cave', NULL, 1, 'kb', 'world:geology/70', 'kb'),
  ('obj:stalagmite', 'part_of', 'obj:cave', NULL, 1, 'kb', 'world:geology/70', 'kb'),
  ('obj:moraine', 'part_of', 'obj:glacier', NULL, 1, 'kb', 'world:geology/70', 'kb'),
  ('obj:fossil', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:geology/70', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:crater', 1, 'essential', 'is_a', 'obj:landform', 'кратер — чашеобразное углубление на поверхности Земли, обычно образованное вулканическим извержением или падением тела из космоса', 'world:geology/70'),
  ('obj:caldera', 1, 'essential', 'is_a', 'obj:landform', 'кальдера — крупная котловина вулканического происхождения, возникающая при обрушении вершины вулкана', 'world:geology/70'),
  ('obj:volcanic_ash', 1, 'essential', 'is_a', 'obj:substance', 'вулканический пепел — мелкие частицы горных пород и минералов, выброшенные вулканом в воздух', 'world:geology/70'),
  ('obj:hot_spring', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'горячий источник — выход на поверхность подземной воды, нагретой внутренним теплом Земли', 'world:geology/70'),
  ('obj:stalactite', 1, 'essential', 'is_a', 'obj:part_notion', 'сталактит — минеральное образование, свисающее с потолка пещеры', 'world:geology/70'),
  ('obj:stalagmite', 1, 'essential', 'is_a', 'obj:part_notion', 'сталагмит — минеральное образование, поднимающееся со дна пещеры', 'world:geology/70'),
  ('obj:moraine', 1, 'essential', 'is_a', 'obj:landform', 'морена — скопление обломков горных пород, перенесённых и отложенных ледником', 'world:geology/70'),
  ('obj:dune', 1, 'essential', 'is_a', 'obj:landform', 'дюна — песчаный холм, созданный и перемещаемый ветром', 'world:geology/70'),
  ('obj:loess', 1, 'essential', 'is_a', 'obj:rock', 'лёсс — рыхлая осадочная порода, состоящая главным образом из пылеватых частиц', 'world:geology/70'),
  ('obj:breccia', 1, 'essential', 'is_a', 'obj:rock', 'брекчия — обломочная горная порода с угловатыми обломками, сцементированными между собой', 'world:geology/70'),
  ('obj:conglomerate', 1, 'essential', 'is_a', 'obj:rock', 'конгломерат — обломочная горная порода из округлых галек и гравия, соединённых цементом', 'world:geology/70'),
  ('obj:gneiss', 1, 'essential', 'is_a', 'obj:metamorphic_rock', 'гнейс — метаморфическая горная порода с полосчатым расположением минералов', 'world:geology/70'),
  ('obj:slate', 1, 'essential', 'is_a', 'obj:metamorphic_rock', 'сланец — метаморфическая горная порода, способная раскалываться на тонкие пластины', 'world:geology/70'),
  ('obj:obsidian', 1, 'essential', 'is_a', 'obj:igneous_rock', 'обсидиан — вулканическое стекло, образовавшееся при быстром застывании лавы', 'world:geology/70'),
  ('obj:pumice', 1, 'essential', 'is_a', 'obj:igneous_rock', 'пемза — лёгкая пористая вулканическая порода, образованная при застывании насыщенной газом лавы', 'world:geology/70'),
  ('obj:crater', 2, 'fact', 'fact', '', 'Кратер вулкана может быть местом выхода лавы, пепла и вулканических газов.', 'world:geology/70'),
  ('obj:caldera', 2, 'fact', 'fact', '', 'Кальдера обычно значительно шире обычного вулканического кратера.', 'world:geology/70'),
  ('obj:volcanic_ash', 2, 'fact', 'fact', '', 'Вулканический пепел может переноситься ветром на большие расстояния.', 'world:geology/70'),
  ('obj:hot_spring', 2, 'fact', 'fact', '', 'Температура горячего источника зависит от глубины циркуляции подземной воды и местного теплового потока.', 'world:geology/70'),
  ('obj:stalactite', 2, 'fact', 'fact', '', 'Сталактит растёт вниз, когда растворённые вещества осаждаются из капающей воды.', 'world:geology/70'),
  ('obj:stalagmite', 2, 'fact', 'fact', '', 'Сталагмит растёт вверх под местом падения капель воды на дно пещеры.', 'world:geology/70'),
  ('obj:moraine', 2, 'fact', 'fact', '', 'Морены сохраняют обломочный материал, который ледник переносил во время движения.', 'world:geology/70'),
  ('obj:dune', 2, 'fact', 'fact', '', 'Форма дюны зависит от направления и силы ветра, а также от количества песка.', 'world:geology/70'),
  ('obj:gneiss', 2, 'fact', 'fact', '', 'Гнейс часто образуется при преобразовании гранита или других пород в глубинах земной коры.', 'world:geology/70'),
  ('obj:obsidian', 2, 'fact', 'fact', '', 'Обсидиан обычно не успевает образовать крупные кристаллы при быстром охлаждении лавы.', 'world:geology/70'),
  ('obj:pumice', 2, 'fact', 'fact', '', 'Пемза может плавать на воде благодаря большому количеству связанных между собой пор.', 'world:geology/70');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:crater', 'world:geology/70'),
  ('dom:science.geology', 'obj:caldera', 'world:geology/70'),
  ('dom:science.geology', 'obj:volcanic_ash', 'world:geology/70'),
  ('dom:science.geology', 'obj:hot_spring', 'world:geology/70'),
  ('dom:science.geology', 'obj:stalactite', 'world:geology/70'),
  ('dom:science.geology', 'obj:stalagmite', 'world:geology/70'),
  ('dom:science.geology', 'obj:moraine', 'world:geology/70'),
  ('dom:science.geology', 'obj:dune', 'world:geology/70'),
  ('dom:science.geology', 'obj:loess', 'world:geology/70'),
  ('dom:science.geology', 'obj:breccia', 'world:geology/70'),
  ('dom:science.geology', 'obj:conglomerate', 'world:geology/70'),
  ('dom:science.geology', 'obj:gneiss', 'world:geology/70'),
  ('dom:science.geology', 'obj:slate', 'world:geology/70'),
  ('dom:science.geology', 'obj:obsidian', 'world:geology/70'),
  ('dom:science.geology', 'obj:pumice', 'world:geology/70');
