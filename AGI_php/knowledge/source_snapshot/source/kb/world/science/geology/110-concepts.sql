-- Геология: новые понятия о вулканизме, землетрясениях и процессах рельефа.
-- Метка строк — source = 'world:geology/110'. Источники: Большая российская энциклопедия,
-- статьи «Вулканизм», «Землетрясение», «Сейсмические волны», «Оползень», «Жила»,
-- «Почва», «Денудация» и «Неотектоника»; школьный учебник географии.

DELETE FROM rita_concept WHERE source = 'world:geology/110';
DELETE FROM rita_relation WHERE source = 'world:geology/110';
DELETE FROM rita_essence WHERE source = 'world:geology/110';
DELETE FROM rita_domain_member WHERE source = 'world:geology/110';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:magma_chamber', 'object', 'очаг', 'магматический', '', 'm', 'kb', 'world:geology/110', 'kb', NULL),
  ('obj:volcanic_conduit', 'object', 'канал', 'вулканический', '', 'm', 'kb', 'world:geology/110', 'kb', NULL),
  ('obj:volcanic_cone', 'object', 'конус', 'вулканический', '', 'm', 'kb', 'world:geology/110', 'kb', NULL),
  ('obj:lava_flow', 'object', 'поток', 'лавовый', '', 'm', 'kb', 'world:geology/110', 'kb', NULL),
  ('obj:seismic_wave', 'object', 'волна', 'сейсмический', '', 'f', 'kb', 'world:geology/110', 'kb', NULL),
  ('obj:epicenter', 'object', 'эпицентр', '', '', 'm', 'kb', 'world:geology/110', 'kb', NULL),
  ('obj:hypocenter', 'object', 'очаг', '', 'землетрясение:gen_sg', 'm', 'kb', 'world:geology/110', 'kb', NULL),
  ('obj:aftershock', 'object', 'толчок', 'повторный', '', 'm', 'kb', 'world:geology/110', 'kb', NULL),
  ('obj:landslide', 'object', 'оползень', '', '', 'm', 'kb', 'world:geology/110', 'kb', NULL),
  ('obj:debris_flow', 'object', 'поток', 'селевой', '', 'm', 'kb', 'world:geology/110', 'kb', NULL),
  ('obj:mineral_vein', 'object', 'жила', 'минеральный', '', 'f', 'kb', 'world:geology/110', 'kb', NULL),
  ('obj:soil_horizon', 'object', 'горизонт', 'почвенный', '', 'm', 'kb', 'world:geology/110', 'kb', NULL),
  ('obj:denudation', 'object', 'денудация', '', '', 'f', 'kb', 'world:geology/110', 'kb', NULL),
  ('obj:uplift', 'object', 'поднятие', 'тектонический', '', 'n', 'kb', 'world:geology/110', 'kb', NULL),
  ('obj:subsidence', 'object', 'опускание', 'тектонический', '', 'n', 'kb', 'world:geology/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:magma_chamber', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:geology/110', 'kb'),
  ('obj:volcanic_conduit', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:geology/110', 'kb'),
  ('obj:volcanic_cone', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/110', 'kb'),
  ('obj:lava_flow', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/110', 'kb'),
  ('obj:seismic_wave', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/110', 'kb'),
  ('obj:epicenter', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:geology/110', 'kb'),
  ('obj:hypocenter', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:geology/110', 'kb'),
  ('obj:aftershock', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/110', 'kb'),
  ('obj:landslide', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/110', 'kb'),
  ('obj:debris_flow', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/110', 'kb'),
  ('obj:mineral_vein', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:geology/110', 'kb'),
  ('obj:soil_horizon', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:geology/110', 'kb'),
  ('obj:denudation', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/110', 'kb'),
  ('obj:uplift', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/110', 'kb'),
  ('obj:subsidence', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:magma_chamber', 1, 'essential', 'is_a', 'obj:part_notion', 'магматический очаг — вместилище магмы в земной коре или верхней мантии', 'world:geology/110'),
  ('obj:volcanic_conduit', 1, 'essential', 'is_a', 'obj:part_notion', 'вулканический канал — канал в земной коре, по которому магма поднимается к поверхности', 'world:geology/110'),
  ('obj:volcanic_cone', 1, 'essential', 'is_a', 'obj:landform', 'вулканический конус — конусообразная форма рельефа, образованная накоплением лавы и вулканических выбросов', 'world:geology/110'),
  ('obj:lava_flow', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'лавовый поток — масса лавы, движущаяся по поверхности при извержении вулкана', 'world:geology/110'),
  ('obj:seismic_wave', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'сейсмическая волна — упругое колебание, распространяющееся в Земле от источника землетрясения', 'world:geology/110'),
  ('obj:epicenter', 1, 'essential', 'is_a', 'obj:place', 'эпицентр — точка на земной поверхности над очагом землетрясения', 'world:geology/110'),
  ('obj:hypocenter', 1, 'essential', 'is_a', 'obj:place', 'очаг землетрясения — место в недрах, где начинается разрыв и выделяется энергия землетрясения', 'world:geology/110'),
  ('obj:aftershock', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'повторный толчок — землетрясение меньшей силы, происходящее после главного землетрясения', 'world:geology/110'),
  ('obj:landslide', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'оползень — смещение массы грунта или горных пород вниз по склону под действием тяжести', 'world:geology/110'),
  ('obj:debris_flow', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'селевой поток — быстрый поток воды с большим количеством обломков грунта и горных пород', 'world:geology/110'),
  ('obj:mineral_vein', 1, 'essential', 'is_a', 'obj:part_notion', 'минеральная жила — заполненное минералами трещиноватое пространство в горной породе', 'world:geology/110'),
  ('obj:soil_horizon', 1, 'essential', 'is_a', 'obj:part_notion', 'почвенный горизонт — слой почвы, отличающийся составом и свойствами от соседних слоёв', 'world:geology/110'),
  ('obj:denudation', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'денудация — совокупность процессов разрушения и сноса горных пород с поверхности суши', 'world:geology/110'),
  ('obj:uplift', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'тектоническое поднятие — медленное перемещение участка земной коры вверх', 'world:geology/110'),
  ('obj:subsidence', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'тектоническое опускание — медленное перемещение участка земной коры вниз', 'world:geology/110');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:magma_chamber', 2, 'fact', 'fact', '', 'Магматический очаг может питать один вулкан или группу вулканов.', 'world:geology/110'),
  ('obj:seismic_wave', 2, 'fact', 'fact', '', 'Сейсмические волны позволяют изучать внутреннее строение Земли.', 'world:geology/110'),
  ('obj:aftershock', 2, 'fact', 'fact', '', 'Повторные толчки могут продолжаться после главного землетрясения от нескольких дней до нескольких месяцев.', 'world:geology/110'),
  ('obj:landslide', 2, 'fact', 'fact', '', 'Сильный дождь, землетрясение и подмыв склона могут вызвать оползень.', 'world:geology/110'),
  ('obj:mineral_vein', 2, 'fact', 'fact', '', 'В минеральных жилах иногда накапливаются руды металлов.', 'world:geology/110'),
  ('obj:soil_horizon', 2, 'fact', 'fact', '', 'Почвенные горизонты образуются по мере развития почвы и отличаются содержанием органического вещества.', 'world:geology/110');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:magma_chamber', 'world:geology/110'),
  ('dom:science.geology', 'obj:volcanic_conduit', 'world:geology/110'),
  ('dom:science.geology', 'obj:volcanic_cone', 'world:geology/110'),
  ('dom:science.geology', 'obj:lava_flow', 'world:geology/110'),
  ('dom:science.geology', 'obj:seismic_wave', 'world:geology/110'),
  ('dom:science.geology', 'obj:epicenter', 'world:geology/110'),
  ('dom:science.geology', 'obj:hypocenter', 'world:geology/110'),
  ('dom:science.geology', 'obj:aftershock', 'world:geology/110'),
  ('dom:science.geology', 'obj:landslide', 'world:geology/110'),
  ('dom:science.geology', 'obj:debris_flow', 'world:geology/110'),
  ('dom:science.geology', 'obj:mineral_vein', 'world:geology/110'),
  ('dom:science.geology', 'obj:soil_horizon', 'world:geology/110'),
  ('dom:science.geology', 'obj:denudation', 'world:geology/110'),
  ('dom:science.geology', 'obj:uplift', 'world:geology/110'),
  ('dom:science.geology', 'obj:subsidence', 'world:geology/110');
