-- Геология: дополнительные виды пород, формы рельефа и методы изучения.
-- Источник: Большая российская энциклопедия, USGS и учебные материалы по геологии.

DELETE FROM rita_concept WHERE source = 'world:geology/450';
DELETE FROM rita_relation WHERE source = 'world:geology/450';
DELETE FROM rita_essence WHERE source = 'world:geology/450';
DELETE FROM rita_domain_member WHERE source = 'world:geology/450';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:rhyolite', 'object', 'риолит', '', '', 'm', 'kb', 'world:geology/450', 'kb', NULL),
  ('obj:andesite', 'object', 'андезит', '', '', 'm', 'kb', 'world:geology/450', 'kb', NULL),
  ('obj:pillow_lava', 'object', 'лава', 'подушечный', '', 'f', 'kb', 'world:geology/450', 'kb', NULL),
  ('obj:tephra', 'object', 'тефра', '', '', 'f', 'kb', 'world:geology/450', 'kb', NULL),
  ('obj:fjord', 'object', 'фьорд', '', '', 'm', 'kb', 'world:geology/450', 'kb', NULL),
  ('obj:butte', 'object', 'холм', 'столовый', '', 'm', 'kb', 'world:geology/450', 'kb', NULL),
  ('obj:mesa', 'object', 'плато', 'столовый', '', 'n', 'kb', 'world:geology/450', 'kb', NULL),
  ('obj:kame', 'object', 'холм', 'камовый', '', 'm', 'kb', 'world:geology/450', 'kb', NULL),
  ('obj:monzonite', 'object', 'порода', 'глубинный', '', 'f', 'kb', 'world:geology/450', 'kb', NULL),
  ('obj:diabase', 'object', 'диабаз', '', '', 'm', 'kb', 'world:geology/450', 'kb', NULL),
  ('obj:amphibolite', 'object', 'амфиболит', '', '', 'm', 'kb', 'world:geology/450', 'kb', NULL),
  ('obj:chert', 'object', 'кремень', '', '', 'm', 'kb', 'world:geology/450', 'kb', NULL),
  ('obj:oil_shale', 'object', 'сланец', 'горючий', '', 'm', 'kb', 'world:geology/450', 'kb', NULL),
  ('obj:glacial_till', 'object', 'осадок', 'ледниковый', '', 'm', 'kb', 'world:geology/450', 'kb', NULL),
  ('obj:drainage_basin', 'object', 'бассейн', 'водосборный', '', 'm', 'kb', 'world:geology/450', 'kb', NULL),
  ('obj:shear_zone', 'object', 'зона', 'сдвиговая', '', 'f', 'kb', 'world:geology/450', 'kb', NULL),
  ('obj:georadar', 'object', 'радар', 'геологический', '', 'm', 'kb', 'world:geology/450', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:rhyolite', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/450', 'kb'),
  ('obj:andesite', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/450', 'kb'),
  ('obj:pillow_lava', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/450', 'kb'),
  ('obj:tephra', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:geology/450', 'kb'),
  ('obj:fjord', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/450', 'kb'),
  ('obj:butte', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/450', 'kb'),
  ('obj:mesa', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/450', 'kb'),
  ('obj:kame', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/450', 'kb'),
  ('obj:monzonite', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/450', 'kb'),
  ('obj:diabase', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/450', 'kb'),
  ('obj:amphibolite', 'is_a', 'obj:metamorphic_rock', NULL, 1, 'kb', 'world:geology/450', 'kb'),
  ('obj:chert', 'is_a', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/450', 'kb'),
  ('obj:oil_shale', 'is_a', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/450', 'kb'),
  ('obj:glacial_till', 'is_a', 'obj:sediment', NULL, 1, 'kb', 'world:geology/450', 'kb'),
  ('obj:drainage_basin', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/450', 'kb'),
  ('obj:shear_zone', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:geology/450', 'kb'),
  ('obj:georadar', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:geology/450', 'kb'),
  ('obj:rhyolite', 'made_of', 'obj:quartz', NULL, 2, 'kb', 'world:geology/450', 'kb'),
  ('obj:andesite', 'made_of', 'obj:feldspar', NULL, 3, 'kb', 'world:geology/450', 'kb'),
  ('obj:pillow_lava', 'part_of', 'obj:mid_ocean_ridge', NULL, 4, 'kb', 'world:geology/450', 'kb'),
  ('obj:fjord', 'made_of', 'obj:rock', NULL, 2, 'kb', 'world:geology/450', 'kb'),
  ('obj:georadar', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:geology/450', 'kb'),
  ('obj:georadar', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:geology/450', 'kb'),
  ('obj:chert', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:geology/450', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:rhyolite', 1, 'essential', 'is_a', 'obj:igneous_rock', 'риолит — светлая вулканическая магматическая порода с высоким содержанием кремнезёма.', 'world:geology/450'),
  ('obj:andesite', 1, 'essential', 'is_a', 'obj:igneous_rock', 'андезит — вулканическая магматическая порода среднего состава, обычно содержащая плагиоклаз.', 'world:geology/450'),
  ('obj:pillow_lava', 1, 'essential', 'is_a', 'obj:igneous_rock', 'подушечная лава — вулканическая порода, застывшая в виде округлых подушек под водой.', 'world:geology/450'),
  ('obj:tephra', 1, 'essential', 'is_a', 'obj:substance', 'тефра — рыхлый материал, выброшенный вулканом в воздух во время извержения.', 'world:geology/450'),
  ('obj:fjord', 1, 'essential', 'is_a', 'obj:landform', 'фьорд — узкий глубокий морской залив с крутыми скалистыми берегами, выработанный ледником.', 'world:geology/450'),
  ('obj:butte', 1, 'essential', 'is_a', 'obj:landform', 'столовый холм — изолированная возвышенность с плоской вершиной и крутыми склонами.', 'world:geology/450'),
  ('obj:mesa', 1, 'essential', 'is_a', 'obj:landform', 'столовое плато — возвышенная форма рельефа с плоской вершиной и крутыми бортами.', 'world:geology/450'),
  ('obj:kame', 1, 'essential', 'is_a', 'obj:landform', 'камовый холм — холм из песка и гравия, отложенных талой водой у ледника.', 'world:geology/450'),
  ('obj:monzonite', 1, 'essential', 'is_a', 'obj:igneous_rock', 'глубинная порода — монцонитовая магматическая порода, содержащая близкие доли щелочного полевого шпата и плагиоклаза.', 'world:geology/450'),
  ('obj:diabase', 1, 'essential', 'is_a', 'obj:igneous_rock', 'диабаз — мелкозернистая магматическая порода, образовавшаяся при застывании магмы в неглубокой трещине.', 'world:geology/450'),
  ('obj:amphibolite', 1, 'essential', 'is_a', 'obj:metamorphic_rock', 'амфиболит — метаморфическая порода, состоящая главным образом из амфибола и плагиоклаза.', 'world:geology/450'),
  ('obj:chert', 1, 'essential', 'is_a', 'obj:sedimentary_rock', 'кремень — твёрдая тонкозернистая кремнистая осадочная порода.', 'world:geology/450'),
  ('obj:oil_shale', 1, 'essential', 'is_a', 'obj:sedimentary_rock', 'горючий сланец — осадочная порода, содержащая органическое вещество, из которого можно получить углеводороды.', 'world:geology/450'),
  ('obj:glacial_till', 1, 'essential', 'is_a', 'obj:sediment', 'ледниковый осадок — несортированный материал, отложенный непосредственно ледником.', 'world:geology/450'),
  ('obj:drainage_basin', 1, 'essential', 'is_a', 'obj:landform', 'водосборный бассейн — участок поверхности, с которого вода стекает в одну реку, озеро или море.', 'world:geology/450'),
  ('obj:shear_zone', 1, 'essential', 'is_a', 'obj:part_notion', 'сдвиговая зона — протяжённая область горной породы, деформированная неравномерным сдвигом.', 'world:geology/450'),
  ('obj:georadar', 1, 'essential', 'is_a', 'obj:device', 'геологический радар — прибор, исследующий строение грунта по отражению электромагнитных импульсов.', 'world:geology/450');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:rhyolite', 2, 'fact', 'fact', '', 'Риолит часто содержит кварц и полевой шпат.', 'world:geology/450'),
  ('obj:andesite', 2, 'fact', 'fact', '', 'Андезит широко распространён в вулканических поясах над зонами субдукции.', 'world:geology/450'),
  ('obj:pillow_lava', 2, 'fact', 'fact', '', 'Подушечная лава быстро охлаждается при контакте с водой.', 'world:geology/450'),
  ('obj:tephra', 2, 'fact', 'fact', '', 'Крупность частиц тефры зависит от силы и характера извержения.', 'world:geology/450'),
  ('obj:fjord', 2, 'fact', 'fact', '', 'Фьорды возникают при затоплении ледниковых долин морем.', 'world:geology/450'),
  ('obj:butte', 2, 'fact', 'fact', '', 'Столовые останцы сохраняются там, где твёрдый верхний слой защищает породы от разрушения.', 'world:geology/450'),
  ('obj:mesa', 2, 'fact', 'fact', '', 'Столовое плато может постепенно уменьшаться до отдельного останца.', 'world:geology/450'),
  ('obj:kame', 2, 'fact', 'fact', '', 'Камовые холмы сохраняют песок и гравий, отложенные в ледниковых пустотах.', 'world:geology/450'),
  ('obj:monzonite', 2, 'fact', 'fact', '', 'Монцонит кристаллизуется в глубине магматических массивов.', 'world:geology/450'),
  ('obj:diabase', 2, 'fact', 'fact', '', 'Диабаз часто образует дайки и силлы.', 'world:geology/450'),
  ('obj:amphibolite', 2, 'fact', 'fact', '', 'Амфиболит обычно образуется при метаморфизме базальтовых пород.', 'world:geology/450'),
  ('obj:chert', 2, 'fact', 'fact', '', 'Кремень может образовывать конкреции в осадочных толщах.', 'world:geology/450'),
  ('obj:oil_shale', 2, 'fact', 'fact', '', 'Горючий сланец содержит кероген, преобразующийся при нагревании.', 'world:geology/450'),
  ('obj:glacial_till', 2, 'fact', 'fact', '', 'Ледниковый тилль содержит обломки пород разного размера без сортировки по крупности.', 'world:geology/450'),
  ('obj:drainage_basin', 2, 'fact', 'fact', '', 'Границу водосборного бассейна называют водоразделом.', 'world:geology/450'),
  ('obj:shear_zone', 2, 'fact', 'fact', '', 'В сдвиговой зоне породы могут быть раздроблены и вытянуты.', 'world:geology/450'),
  ('obj:georadar', 2, 'fact', 'fact', '', 'Геологический радар позволяет обнаруживать неглубокие границы слоёв и полости.', 'world:geology/450');


REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:rhyolite', 'world:geology/450'),
  ('dom:science.geology', 'obj:andesite', 'world:geology/450'),
  ('dom:science.geology', 'obj:pillow_lava', 'world:geology/450'),
  ('dom:science.geology', 'obj:tephra', 'world:geology/450'),
  ('dom:science.geology', 'obj:fjord', 'world:geology/450'),
  ('dom:science.geology', 'obj:butte', 'world:geology/450'),
  ('dom:science.geology', 'obj:mesa', 'world:geology/450'),
  ('dom:science.geology', 'obj:kame', 'world:geology/450'),
  ('dom:science.geology', 'obj:monzonite', 'world:geology/450'),
  ('dom:science.geology', 'obj:diabase', 'world:geology/450'),
  ('dom:science.geology', 'obj:amphibolite', 'world:geology/450'),
  ('dom:science.geology', 'obj:chert', 'world:geology/450'),
  ('dom:science.geology', 'obj:oil_shale', 'world:geology/450'),
  ('dom:science.geology', 'obj:glacial_till', 'world:geology/450'),
  ('dom:science.geology', 'obj:drainage_basin', 'world:geology/450'),
  ('dom:science.geology', 'obj:shear_zone', 'world:geology/450'),
  ('dom:science.geology', 'obj:georadar', 'world:geology/450');
