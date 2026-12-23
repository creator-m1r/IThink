-- Геология: дополнительные породы, формы рельефа и геологический прибор.
-- Источник: Большая российская энциклопедия, USGS и учебные материалы по геологии.

DELETE FROM rita_concept WHERE source = 'world:geology/510';
DELETE FROM rita_relation WHERE source = 'world:geology/510';
DELETE FROM rita_essence WHERE source = 'world:geology/510';
DELETE FROM rita_domain_member WHERE source = 'world:geology/510';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:geology/510';
DELETE FROM rita_lemma_cand WHERE source = 'world:geology/510';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:oolite', 'object', 'оолит', '', 'породы:gen_sg', 'm', 'kb', 'world:geology/510', 'kb', NULL),
  ('obj:marl', 'object', 'мергель', '', 'породы:gen_sg', 'm', 'kb', 'world:geology/510', 'kb', NULL),
  ('obj:siltstone', 'object', 'алевролит', '', 'породы:gen_sg', 'm', 'kb', 'world:geology/510', 'kb', NULL),
  ('obj:ironstone', 'object', 'железняк', '', 'породы:gen_sg', 'm', 'kb', 'world:geology/510', 'kb', NULL),
  ('obj:hornfels', 'object', 'роговик', '', 'породы:gen_sg', 'm', 'kb', 'world:geology/510', 'kb', NULL),
  ('obj:eclogite', 'object', 'эклогит', '', 'породы:gen_sg', 'm', 'kb', 'world:geology/510', 'kb', NULL),
  ('obj:granulite', 'object', 'гранулит', '', 'породы:gen_sg', 'm', 'kb', 'world:geology/510', 'kb', NULL),
  ('obj:soapstone', 'object', 'талькохлорит', '', 'породы:gen_sg', 'm', 'kb', 'world:geology/510', 'kb', NULL),
  ('obj:moulin', 'object', 'мельница', 'ледниковый', '', 'f', 'kb', 'world:geology/510', 'kb', NULL),
  ('obj:nunatak', 'object', 'нунатак', '', 'породы:gen_sg', 'm', 'kb', 'world:geology/510', 'kb', NULL),
  ('obj:roche_moutonnee', 'object', 'лоб', 'бараньи', '', 'm', 'kb', 'world:geology/510', 'kb', NULL),
  ('obj:pediment', 'object', 'педимент', '', 'поверхности:gen_sg', 'm', 'kb', 'world:geology/510', 'kb', NULL),
  ('obj:playa', 'object', 'плейя', '', 'равнины:gen_sg', 'f', 'kb', 'world:geology/510', 'kb', NULL),
  ('obj:inselberg', 'object', 'гора', 'островная', '', 'f', 'kb', 'world:geology/510', 'kb', NULL),
  ('obj:badland', 'object', 'бедленд', '', 'рельефа:gen_sg', 'm', 'kb', 'world:geology/510', 'kb', NULL),
  ('obj:peneplain', 'object', 'пенеплен', '', 'поверхности:gen_sg', 'm', 'kb', 'world:geology/510', 'kb', NULL),
  ('obj:guyot', 'object', 'гайот', '', 'горы:gen_sg', 'm', 'kb', 'world:geology/510', 'kb', NULL),
  ('obj:geophone', 'object', 'геофон', '', 'прибора:gen_sg', 'm', 'kb', 'world:geology/510', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:oolite', 'is_a', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:marl', 'is_a', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:siltstone', 'is_a', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:ironstone', 'is_a', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:hornfels', 'is_a', 'obj:metamorphic_rock', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:eclogite', 'is_a', 'obj:metamorphic_rock', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:granulite', 'is_a', 'obj:metamorphic_rock', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:soapstone', 'is_a', 'obj:metamorphic_rock', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:moulin', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:nunatak', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:roche_moutonnee', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:pediment', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:playa', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:inselberg', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:badland', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:peneplain', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:guyot', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:geophone', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:oolite', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:marl', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:eclogite', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:nunatak', 'made_of', 'obj:rock', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:geophone', 'can', 'act:measure', NULL, 1, 'kb', 'world:geology/510', 'kb'),
  ('obj:geophone', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:geology/510', 'kb'),
  ('obj:eclogite', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:geology/510', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:oolite', 1, 'essential', 'is_a', 'obj:sedimentary_rock', 'Оолит породы — осадочная порода из округлых зёрен, образованных концентрическими оболочками минералов.', 'world:geology/510'),
  ('obj:marl', 1, 'essential', 'is_a', 'obj:sedimentary_rock', 'Мергель породы — осадочная порода из смеси карбонатного материала и глинистых частиц.', 'world:geology/510'),
  ('obj:siltstone', 1, 'essential', 'is_a', 'obj:sedimentary_rock', 'Алевролит породы — осадочная порода, сложенная преимущественно частицами алевритового размера.', 'world:geology/510'),
  ('obj:ironstone', 1, 'essential', 'is_a', 'obj:sedimentary_rock', 'Железняк породы — осадочная порода, обогащённая соединениями железа.', 'world:geology/510'),
  ('obj:hornfels', 1, 'essential', 'is_a', 'obj:metamorphic_rock', 'Роговик породы — плотная мелкозернистая метаморфическая порода контактового происхождения.', 'world:geology/510'),
  ('obj:eclogite', 1, 'essential', 'is_a', 'obj:metamorphic_rock', 'Экლოგит породы — метаморфическая порода высокого давления, обычно состоящая из граната и омфацита.', 'world:geology/510'),
  ('obj:granulite', 1, 'essential', 'is_a', 'obj:metamorphic_rock', 'Гранулит породы — высокотемпературная метаморфическая порода с гранобластовой структурой.', 'world:geology/510'),
  ('obj:soapstone', 1, 'essential', 'is_a', 'obj:metamorphic_rock', 'Талькохлорит породы — мягкая метаморфическая порода, богатая тальком и хлоритом.', 'world:geology/510'),
  ('obj:moulin', 1, 'essential', 'is_a', 'obj:landform', 'Ледниковая мельница — вертикальный канал, по которому талая вода проникает в ледник.', 'world:geology/510'),
  ('obj:nunatak', 1, 'essential', 'is_a', 'obj:landform', 'Нунатак породы — выступающая над ледниковым покровом скалистая вершина.', 'world:geology/510'),
  ('obj:roche_moutonnee', 1, 'essential', 'is_a', 'obj:landform', 'Бараньи лоб — сглаженная ледником скальная форма с пологой и крутой сторонами.', 'world:geology/510'),
  ('obj:pediment', 1, 'essential', 'is_a', 'obj:landform', 'Педимент поверхности — пологая скальная поверхность у подножия горного склона в засушливой области.', 'world:geology/510'),
  ('obj:playa', 1, 'essential', 'is_a', 'obj:landform', 'Плейя равнины — плоское дно временного озера в засушливой области.', 'world:geology/510'),
  ('obj:inselberg', 1, 'essential', 'is_a', 'obj:landform', 'Островная гора — изолированная возвышенность, резко поднимающаяся над равниной.', 'world:geology/510'),
  ('obj:badland', 1, 'essential', 'is_a', 'obj:landform', 'Бедленд рельефа — сильно расчленённый оврагами рельеф, сложенный легко размываемыми породами.', 'world:geology/510'),
  ('obj:peneplain', 1, 'essential', 'is_a', 'obj:landform', 'Пенеплен поверхности — почти выровненная поверхность, сформированная длительной эрозией.', 'world:geology/510'),
  ('obj:guyot', 1, 'essential', 'is_a', 'obj:landform', 'Гайот горы — подводная гора с относительно плоской вершиной.', 'world:geology/510'),
  ('obj:geophone', 1, 'essential', 'is_a', 'obj:device', 'Геофон прибора — прибор, преобразующий колебания грунта в электрический сигнал.', 'world:geology/510');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:oolite', 2, 'fact', 'fact', '', 'Оолиты часто формируются в тёплой мелководной воде.', 'world:geology/510'),
  ('obj:marl', 2, 'fact', 'fact', '', 'Мергель может служить исходным материалом для образования почвы.', 'world:geology/510'),
  ('obj:siltstone', 2, 'fact', 'fact', '', 'Алевролит образуется при уплотнении тонкозернистого осадка.', 'world:geology/510'),
  ('obj:ironstone', 2, 'fact', 'fact', '', 'Железняки являются источником железной руды.', 'world:geology/510'),
  ('obj:hornfels', 2, 'fact', 'fact', '', 'Роговик образуется при нагревании породы возле магматического тела.', 'world:geology/510'),
  ('obj:eclogite', 2, 'fact', 'fact', '', 'Эклогит обычно формируется при погружении океанической коры в зону субдукции.', 'world:geology/510'),
  ('obj:granulite', 2, 'fact', 'fact', '', 'Гранулиты указывают на условия глубокого высокотемпературного метаморфизма.', 'world:geology/510'),
  ('obj:soapstone', 2, 'fact', 'fact', '', 'Талькохлорит легко обрабатывается из-за низкой твёрдости талька.', 'world:geology/510'),
  ('obj:moulin', 2, 'fact', 'fact', '', 'Ледниковые мельницы переносят талую воду внутрь ледника.', 'world:geology/510'),
  ('obj:nunatak', 2, 'fact', 'fact', '', 'Нунатаки могут сохранять следы выветривания, отличающиеся от окружающего льда.', 'world:geology/510'),
  ('obj:roche_moutonnee', 2, 'fact', 'fact', '', 'Бараний лоб показывает направление движения древнего ледника.', 'world:geology/510'),
  ('obj:pediment', 2, 'fact', 'fact', '', 'Педименты расширяются при отступании и разрушении горных склонов.', 'world:geology/510'),
  ('obj:playa', 2, 'fact', 'fact', '', 'После испарения воды на плейе могут оставаться соляные корки.', 'world:geology/510'),
  ('obj:inselberg', 2, 'fact', 'fact', '', 'Островная гора сохраняется потому, что её породы устойчивее пород равнины.', 'world:geology/510'),
  ('obj:badland', 2, 'fact', 'fact', '', 'Бедленды формируются там, где редкая растительность не защищает рыхлые породы от стока.', 'world:geology/510'),
  ('obj:peneplain', 2, 'fact', 'fact', '', 'Пенеплен может быть поднят тектоническими движениями и снова расчленён эрозией.', 'world:geology/510'),
  ('obj:guyot', 2, 'fact', 'fact', '', 'Плоская вершина гайота обычно связана с древним разрушением вулканического острова.', 'world:geology/510'),
  ('obj:geophone', 2, 'fact', 'fact', '', 'Геофоны применяют для регистрации сейсмических волн.', 'world:geology/510');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:oolite', 'world:geology/510'),
  ('dom:science.geology', 'obj:marl', 'world:geology/510'),
  ('dom:science.geology', 'obj:siltstone', 'world:geology/510'),
  ('dom:science.geology', 'obj:ironstone', 'world:geology/510'),
  ('dom:science.geology', 'obj:hornfels', 'world:geology/510'),
  ('dom:science.geology', 'obj:eclogite', 'world:geology/510'),
  ('dom:science.geology', 'obj:granulite', 'world:geology/510'),
  ('dom:science.geology', 'obj:soapstone', 'world:geology/510'),
  ('dom:science.geology', 'obj:moulin', 'world:geology/510'),
  ('dom:science.geology', 'obj:nunatak', 'world:geology/510'),
  ('dom:science.geology', 'obj:roche_moutonnee', 'world:geology/510'),
  ('dom:science.geology', 'obj:pediment', 'world:geology/510'),
  ('dom:science.geology', 'obj:playa', 'world:geology/510'),
  ('dom:science.geology', 'obj:inselberg', 'world:geology/510'),
  ('dom:science.geology', 'obj:badland', 'world:geology/510'),
  ('dom:science.geology', 'obj:peneplain', 'world:geology/510'),
  ('dom:science.geology', 'obj:guyot', 'world:geology/510'),
  ('dom:science.geology', 'obj:geophone', 'world:geology/510');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('эклогит', 'nom_sg', 'эклогит', 'world:geology/510'),
  ('гайот', 'nom_sg', 'гайот', 'world:geology/510'),
  ('педимент', 'nom_sg', 'педимент', 'world:geology/510'),
  ('плейя', 'nom_sg', 'плейя', 'world:geology/510'),
  ('талькохлорит', 'nom_sg', 'талькохлорит', 'world:geology/510');

REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('эклогит', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:geology/510', 'kb'),
  ('гайот', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:geology/510', 'kb'),
  ('педимент', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:geology/510', 'kb'),
  ('плейя', 'NOUN', 'noun_f', 'f', 0, 'confirmed', 'world:geology/510', 'kb'),
  ('талькохлорит', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:geology/510', 'kb');
