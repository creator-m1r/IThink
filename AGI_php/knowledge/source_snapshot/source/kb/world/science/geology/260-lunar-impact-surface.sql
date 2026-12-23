-- Геология Луны: новые понятия ударных процессов и поверхностных отложений.
-- Источник: NASA Lunar Reconnaissance Orbiter, USGS Astrogeology и учебные материалы по геологии Луны.

DELETE FROM rita_concept WHERE source = 'world:geology/260';
DELETE FROM rita_relation WHERE source = 'world:geology/260';
DELETE FROM rita_essence WHERE source = 'world:geology/260';
DELETE FROM rita_domain_member WHERE source = 'world:geology/260';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:geology/260';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:anorthosite', 'object', 'анортозит', '', '', 'm', 'kb', 'world:geology/260', 'kb', NULL),
  ('obj:mascon', 'object', 'маскон', '', '', 'm', 'kb', 'world:geology/260', 'kb', NULL),
  ('obj:ejecta_blanket', 'object', 'покров', 'ударный', 'выброса:gen_sg', 'm', 'kb', 'world:geology/260', 'kb', NULL),
  ('obj:impact_melt', 'object', 'расплав', 'ударный', '', 'm', 'kb', 'world:geology/260', 'kb', NULL),
  ('obj:crater_chain', 'object', 'цепочка', 'кратерный', '', 'f', 'kb', 'world:geology/260', 'kb', NULL),
  ('obj:lunar_swirl', 'object', 'вихрь', 'лунный', '', 'm', 'kb', 'world:geology/260', 'kb', NULL),
  ('obj:space_weathering', 'object', 'выветривание', 'космический', '', 'n', 'kb', 'world:geology/260', 'kb', NULL),
  ('obj:micrometeorite', 'object', 'метеорит', 'микроскопический', '', 'm', 'kb', 'world:geology/260', 'kb', NULL),
  ('obj:volatile_deposit', 'object', 'отложение', 'летучий', '', 'n', 'kb', 'world:geology/260', 'kb', NULL),
  ('obj:impact_gardening', 'object', 'перемешивание', 'ударный', '', 'n', 'kb', 'world:geology/260', 'kb', NULL),
  ('obj:wrinkle_ridge', 'object', 'хребет', 'морщинистый', '', 'm', 'kb', 'world:geology/260', 'kb', NULL),
  ('obj:rayed_crater', 'object', 'кратер', 'лучевой', '', 'm', 'kb', 'world:geology/260', 'kb', NULL),
  ('obj:pyroclastic_deposit', 'object', 'отложение', 'пирокластический', '', 'n', 'kb', 'world:geology/260', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:anorthosite', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/260', 'kb'),
  ('obj:mascon', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:geology/260', 'kb'),
  ('obj:ejecta_blanket', 'is_a', 'obj:sediment', NULL, 1, 'kb', 'world:geology/260', 'kb'),
  ('obj:impact_melt', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/260', 'kb'),
  ('obj:crater_chain', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/260', 'kb'),
  ('obj:lunar_swirl', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/260', 'kb'),
  ('obj:space_weathering', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/260', 'kb'),
  ('obj:micrometeorite', 'is_a', 'obj:meteorite', NULL, 1, 'kb', 'world:geology/260', 'kb'),
  ('obj:volatile_deposit', 'is_a', 'obj:mineral_deposit', NULL, 1, 'kb', 'world:geology/260', 'kb'),
  ('obj:lunar_breccia', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/260', 'kb'),
  ('obj:impact_gardening', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/260', 'kb'),
  ('obj:lunar_scarp', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/260', 'kb'),
  ('obj:wrinkle_ridge', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/260', 'kb'),
  ('obj:rayed_crater', 'is_a', 'obj:crater', NULL, 1, 'kb', 'world:geology/260', 'kb'),
  ('obj:pyroclastic_deposit', 'is_a', 'obj:sediment', NULL, 1, 'kb', 'world:geology/260', 'kb'),
  ('obj:ejecta_blanket', 'made_of', 'obj:impact_melt', NULL, 1, 'kb', 'world:geology/260', 'kb'),
  ('obj:volatile_deposit', 'part_of', 'obj:lunar_surface', NULL, 1, 'kb', 'world:geology/260', 'kb'),
  ('obj:pyroclastic_deposit', 'part_of', 'obj:lunar_surface', NULL, 1, 'kb', 'world:geology/260', 'kb'),
  ('obj:anorthosite', 'part_of', 'obj:lunar_highland', NULL, 1, 'kb', 'world:geology/260', 'kb'),
  ('obj:lunar_breccia', 'part_of', 'obj:lunar_surface', NULL, 1, 'kb', 'world:geology/260', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:anorthosite', 1, 'essential', 'is_a', 'obj:igneous_rock', 'Анортозит — светлая магматическая порода, почти полностью состоящая из плагиоклаза.', 'world:geology/260'),
  ('obj:mascon', 1, 'essential', 'is_a', 'obj:thing', 'Маскон — область лунной поверхности с избытком массы и повышенной гравитацией.', 'world:geology/260'),
  ('obj:ejecta_blanket', 1, 'essential', 'is_a', 'obj:sediment', 'Ударный покров выброса — слой обломков, разлетающихся вокруг места падения тела.', 'world:geology/260'),
  ('obj:impact_melt', 1, 'essential', 'is_a', 'obj:rock', 'Ударный расплав — расплавленная порода, возникшая при сильном столкновении.', 'world:geology/260'),
  ('obj:crater_chain', 1, 'essential', 'is_a', 'obj:landform', 'Кратерная цепочка — ряд близко расположенных ударных кратеров.', 'world:geology/260'),
  ('obj:lunar_swirl', 1, 'essential', 'is_a', 'obj:landform', 'Лунный вихрь — светлый извилистый рисунок на поверхности Луны.', 'world:geology/260'),
  ('obj:space_weathering', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'Космическое выветривание — изменение поверхности тела под действием космической среды.', 'world:geology/260'),
  ('obj:micrometeorite', 1, 'essential', 'is_a', 'obj:meteorite', 'Микроскопический метеорит — очень маленькое метеоритное тело, сталкивающееся с поверхностью.', 'world:geology/260'),
  ('obj:volatile_deposit', 1, 'essential', 'is_a', 'obj:mineral_deposit', 'Летучее отложение — скопление вещества, которое легко испаряется при нагревании.', 'world:geology/260'),
  ('obj:lunar_breccia', 1, 'essential', 'is_a', 'obj:rock', 'Лунная брекчия — порода из сцементированных обломков лунных пород.', 'world:geology/260'),
  ('obj:impact_gardening', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'Ударное перемешивание — рыхление и перемещение верхнего слоя грунта многочисленными столкновениями.', 'world:geology/260'),
  ('obj:lunar_scarp', 1, 'essential', 'is_a', 'obj:landform', 'Лунный уступ — крутой склон, образующий ступень на поверхности Луны.', 'world:geology/260'),
  ('obj:wrinkle_ridge', 1, 'essential', 'is_a', 'obj:landform', 'Морщинистый хребет — длинная невысокая складчатая возвышенность на базальтовой равнине.', 'world:geology/260'),
  ('obj:rayed_crater', 1, 'essential', 'is_a', 'obj:crater', 'Лучевой кратер — ударный кратер, окружённый светлыми радиальными полосами выбросов.', 'world:geology/260'),
  ('obj:pyroclastic_deposit', 1, 'essential', 'is_a', 'obj:sediment', 'Пирокластическое отложение — слой обломков, осевших после взрывного вулканического извержения.', 'world:geology/260'),
  ('obj:anorthosite', 2, 'fact', 'fact', '', 'Анортозит составляет значительную часть древних лунных материков.', 'world:geology/260'),
  ('obj:mascon', 2, 'fact', 'fact', '', 'Масконы часто находятся под крупными ударными бассейнами Луны.', 'world:geology/260'),
  ('obj:ejecta_blanket', 2, 'fact', 'fact', '', 'Толщина ударного покрова выброса обычно уменьшается с удалением от кратера.', 'world:geology/260'),
  ('obj:impact_melt', 2, 'fact', 'fact', '', 'Ударный расплав быстро остывает и сохраняет признаки столкновения.', 'world:geology/260'),
  ('obj:crater_chain', 2, 'fact', 'fact', '', 'Кратерная цепочка может возникнуть при распаде и последовательном падении одного тела.', 'world:geology/260'),
  ('obj:lunar_swirl', 2, 'fact', 'fact', '', 'Лунные вихри заметны по контрасту светлых и тёмных участков поверхности.', 'world:geology/260'),
  ('obj:space_weathering', 2, 'fact', 'fact', '', 'Космическое выветривание затемняет и окрашивает поверхность безатмосферных тел.', 'world:geology/260'),
  ('obj:micrometeorite', 2, 'fact', 'fact', '', 'Микрометеориты постепенно измельчают и перемешивают поверхностный материал Луны.', 'world:geology/260'),
  ('obj:volatile_deposit', 2, 'fact', 'fact', '', 'Летучие отложения могут сохраняться в постоянно затенённых полярных участках Луны.', 'world:geology/260'),
  ('obj:lunar_breccia', 2, 'fact', 'fact', '', 'Лунные брекчии часто образуются при ударном дроблении и спекании пород.', 'world:geology/260'),
  ('obj:impact_gardening', 2, 'fact', 'fact', '', 'Ударное перемешивание постепенно обновляет верхнюю часть лунного реголита.', 'world:geology/260'),
  ('obj:lunar_scarp', 2, 'fact', 'fact', '', 'Лунные уступы связаны с сокращением и охлаждением недр Луны.', 'world:geology/260'),
  ('obj:wrinkle_ridge', 2, 'fact', 'fact', '', 'Морщинистые хребты особенно часто встречаются на лунных морях.', 'world:geology/260'),
  ('obj:rayed_crater', 2, 'fact', 'fact', '', 'Светлые лучи лучевого кратера могут простираться на сотни километров.', 'world:geology/260'),
  ('obj:pyroclastic_deposit', 2, 'fact', 'fact', '', 'Пирокластические отложения Луны свидетельствуют о древних взрывных извержениях.', 'world:geology/260');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:anorthosite', 'world:geology/260'),
  ('dom:science.geology', 'obj:mascon', 'world:geology/260'),
  ('dom:science.geology', 'obj:ejecta_blanket', 'world:geology/260'),
  ('dom:science.geology', 'obj:impact_melt', 'world:geology/260'),
  ('dom:science.geology', 'obj:crater_chain', 'world:geology/260'),
  ('dom:science.geology', 'obj:lunar_swirl', 'world:geology/260'),
  ('dom:science.geology', 'obj:space_weathering', 'world:geology/260'),
  ('dom:science.geology', 'obj:micrometeorite', 'world:geology/260'),
  ('dom:science.geology', 'obj:volatile_deposit', 'world:geology/260'),
  ('dom:science.geology', 'obj:lunar_breccia', 'world:geology/260'),
  ('dom:science.geology', 'obj:impact_gardening', 'world:geology/260'),
  ('dom:science.geology', 'obj:lunar_scarp', 'world:geology/260'),
  ('dom:science.geology', 'obj:wrinkle_ridge', 'world:geology/260'),
  ('dom:science.geology', 'obj:rayed_crater', 'world:geology/260'),
  ('dom:science.geology', 'obj:pyroclastic_deposit', 'world:geology/260'),
  ('dom:science.geology', 'obj:igneous_rock', 'world:geology/260'),
  ('dom:science.geology', 'obj:meteorite', 'world:geology/260'),
  ('dom:science.geology', 'obj:sediment', 'world:geology/260'),
  ('dom:science.geology', 'obj:rock', 'world:geology/260'),
  ('dom:science.geology', 'obj:landform', 'world:geology/260'),
  ('dom:science.geology', 'obj:natural_phenomenon', 'world:geology/260'),
  ('dom:science.geology', 'obj:mineral_deposit', 'world:geology/260'),
  ('dom:science.geology', 'obj:lunar_highland', 'world:geology/260'),
  ('dom:science.geology', 'obj:lunar_surface', 'world:geology/260'),
  ('dom:science.geology', 'obj:crater', 'world:geology/260');
