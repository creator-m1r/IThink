-- Геология: новые базовые разделы, процессы и структуры Земли.
-- Метка строк — source = 'world:geology/150'. Источники: Большая российская
-- энциклопедия, статьи «Палеонтология», «Сейсмология», «Вулканология»,
-- «Геоморфология», «Геохимия», «Гидрогеология», «Тектоника», «Реголит»,
-- «Многолетняя мерзлота», «Рифтовая долина» и «Континентальный шельф»;
-- школьный учебник географии, разделы «Внутренние и внешние процессы Земли».

DELETE FROM rita_concept WHERE source = 'world:geology/150';
DELETE FROM rita_relation WHERE source = 'world:geology/150';
DELETE FROM rita_essence WHERE source = 'world:geology/150';
DELETE FROM rita_domain_member WHERE source = 'world:geology/150';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:paleontology', 'object', 'палеонтология', '', '', 'f', 'kb', 'world:geology/150', 'kb', NULL),
  ('obj:seismology', 'object', 'сейсмология', '', '', 'f', 'kb', 'world:geology/150', 'kb', NULL),
  ('obj:volcanology', 'object', 'вулканология', '', '', 'f', 'kb', 'world:geology/150', 'kb', NULL),
  ('obj:geomorphology', 'object', 'геоморфология', '', '', 'f', 'kb', 'world:geology/150', 'kb', NULL),
  ('obj:geochemistry', 'object', 'геохимия', '', '', 'f', 'kb', 'world:geology/150', 'kb', NULL),
  ('obj:hydrogeology', 'object', 'гидрогеология', '', '', 'f', 'kb', 'world:geology/150', 'kb', NULL),
  ('obj:tectonics', 'object', 'тектоника', '', '', 'f', 'kb', 'world:geology/150', 'kb', NULL),
  ('obj:plate_boundary', 'object', 'граница', 'плитный', '', 'f', 'kb', 'world:geology/150', 'kb', NULL),
  ('obj:regolith', 'object', 'реголит', '', '', 'm', 'kb', 'world:geology/150', 'kb', NULL),
  ('obj:sedimentary_basin', 'object', 'бассейн', 'осадочный', '', 'm', 'kb', 'world:geology/150', 'kb', NULL),
  ('obj:rift_valley', 'object', 'долина', 'рифтовый', '', 'f', 'kb', 'world:geology/150', 'kb', NULL),
  ('obj:continental_shelf', 'object', 'шельф', 'материковый', '', 'm', 'kb', 'world:geology/150', 'kb', NULL),
  ('obj:permafrost', 'object', 'мерзлота', 'многолетний', '', 'f', 'kb', 'world:geology/150', 'kb', NULL),
  ('obj:volcanic_gas', 'object', 'газ', 'вулканический', '', 'm', 'kb', 'world:geology/150', 'kb', NULL),
  ('obj:geologic_process', 'object', 'процесс', 'геологический', '', 'm', 'kb', 'world:geology/150', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:paleontology', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:geology/150', 'kb'),
  ('obj:seismology', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:geology/150', 'kb'),
  ('obj:volcanology', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:geology/150', 'kb'),
  ('obj:geomorphology', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:geology/150', 'kb'),
  ('obj:geochemistry', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:geology/150', 'kb'),
  ('obj:hydrogeology', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:geology/150', 'kb'),
  ('obj:tectonics', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:geology/150', 'kb'),
  ('obj:plate_boundary', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:geology/150', 'kb'),
  ('obj:regolith', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:geology/150', 'kb'),
  ('obj:sedimentary_basin', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/150', 'kb'),
  ('obj:rift_valley', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/150', 'kb'),
  ('obj:continental_shelf', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/150', 'kb'),
  ('obj:permafrost', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/150', 'kb'),
  ('obj:volcanic_gas', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:geology/150', 'kb'),
  ('obj:geologic_process', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/150', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:paleontology', 1, 'essential', 'is_a', 'obj:science', 'палеонтология — наука об ископаемых организмах и развитии жизни в геологическом прошлом', 'world:geology/150'),
  ('obj:seismology', 1, 'essential', 'is_a', 'obj:science', 'сейсмология — наука о землетрясениях, сейсмических волнах и строении Земли по их распространению', 'world:geology/150'),
  ('obj:volcanology', 1, 'essential', 'is_a', 'obj:science', 'вулканология — наука о вулканах, извержениях, магме и вулканических породах', 'world:geology/150'),
  ('obj:geomorphology', 1, 'essential', 'is_a', 'obj:science', 'геоморфология — наука о формах рельефа и процессах, которые их создают и изменяют', 'world:geology/150'),
  ('obj:geochemistry', 1, 'essential', 'is_a', 'obj:science', 'геохимия — наука о распространении химических элементов в Земле и их превращениях', 'world:geology/150'),
  ('obj:hydrogeology', 1, 'essential', 'is_a', 'obj:science', 'гидрогеология — наука о подземных водах, их движении, составе и залегании', 'world:geology/150'),
  ('obj:tectonics', 1, 'essential', 'is_a', 'obj:science', 'тектоника — раздел геологии о движениях и деформациях земной коры и литосферы', 'world:geology/150'),
  ('obj:plate_boundary', 1, 'essential', 'is_a', 'obj:place', 'плитная граница — место контакта двух тектонических плит, где происходят их относительные движения', 'world:geology/150'),
  ('obj:regolith', 1, 'essential', 'is_a', 'obj:substance', 'реголит — рыхлый слой обломочного материала на поверхности небесного тела', 'world:geology/150'),
  ('obj:sedimentary_basin', 1, 'essential', 'is_a', 'obj:landform', 'осадочный бассейн — понижение земной коры, в котором накапливаются осадки', 'world:geology/150'),
  ('obj:rift_valley', 1, 'essential', 'is_a', 'obj:landform', 'рифтовая долина — вытянутое понижение рельефа, возникающее при растяжении и раздвижении земной коры', 'world:geology/150'),
  ('obj:continental_shelf', 1, 'essential', 'is_a', 'obj:landform', 'материковый шельф — мелководная подводная окраина материка до резкого склона к океанскому дну', 'world:geology/150'),
  ('obj:permafrost', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'многолетняя мерзлота — состояние грунта, который сохраняет температуру ниже нуля не менее двух лет подряд', 'world:geology/150'),
  ('obj:volcanic_gas', 1, 'essential', 'is_a', 'obj:substance', 'вулканический газ — смесь газов, выделяющаяся из магмы и выходящая при вулканической активности', 'world:geology/150'),
  ('obj:geologic_process', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'геологический процесс — природное изменение земной коры, рельефа или горных пород во времени', 'world:geology/150'),
  ('obj:paleontology', 2, 'fact', 'fact', '', 'Палеонтологи изучают окаменелости, чтобы восстанавливать древние экосистемы.', 'world:geology/150'),
  ('obj:seismology', 2, 'fact', 'fact', '', 'Сейсмологи используют записи сейсмических волн для изучения очагов землетрясений и недр Земли.', 'world:geology/150'),
  ('obj:regolith', 2, 'fact', 'fact', '', 'На Луне реголит образовался главным образом при разрушении поверхности ударами метеоритов.', 'world:geology/150'),
  ('obj:continental_shelf', 2, 'fact', 'fact', '', 'На материковом шельфе часто находятся мелководные моря и месторождения полезных ископаемых.', 'world:geology/150'),
  ('obj:permafrost', 2, 'fact', 'fact', '', 'При оттаивании многолетней мерзлоты меняются свойства грунта и высвобождается часть содержащегося в нём углерода.', 'world:geology/150');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:paleontology', 'world:geology/150'),
  ('dom:science.geology', 'obj:seismology', 'world:geology/150'),
  ('dom:science.geology', 'obj:volcanology', 'world:geology/150'),
  ('dom:science.geology', 'obj:geomorphology', 'world:geology/150'),
  ('dom:science.geology', 'obj:geochemistry', 'world:geology/150'),
  ('dom:science.geology', 'obj:hydrogeology', 'world:geology/150'),
  ('dom:science.geology', 'obj:tectonics', 'world:geology/150'),
  ('dom:science.geology', 'obj:plate_boundary', 'world:geology/150'),
  ('dom:science.geology', 'obj:regolith', 'world:geology/150'),
  ('dom:science.geology', 'obj:sedimentary_basin', 'world:geology/150'),
  ('dom:science.geology', 'obj:rift_valley', 'world:geology/150'),
  ('dom:science.geology', 'obj:continental_shelf', 'world:geology/150'),
  ('dom:science.geology', 'obj:permafrost', 'world:geology/150'),
  ('dom:science.geology', 'obj:volcanic_gas', 'world:geology/150'),
  ('dom:science.geology', 'obj:geologic_process', 'world:geology/150');
