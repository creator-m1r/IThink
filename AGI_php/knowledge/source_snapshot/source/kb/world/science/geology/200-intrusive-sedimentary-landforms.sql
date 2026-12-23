-- Геология: интрузивные тела, разновидности пород и формы рельефа.
-- Метка строк — source = 'world:geology/200'. Источники: Большая российская
-- энциклопедия, статьи «Батолит», «Магматические горные породы», «Осадочные
-- породы», «Метаморфические горные породы», «Лахар» и «Подводная гора».

DELETE FROM rita_concept WHERE source = 'world:geology/200';
DELETE FROM rita_relation WHERE source = 'world:geology/200';
DELETE FROM rita_essence WHERE source = 'world:geology/200';
DELETE FROM rita_domain_member WHERE source = 'world:geology/200';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:batholith', 'object', 'батолит', '', '', 'm', 'kb', 'world:geology/200', 'kb', NULL),
  ('obj:pluton', 'object', 'плутон', '', '', 'm', 'kb', 'world:geology/200', 'kb', NULL),
  ('obj:sill', 'object', 'тело', 'интрузивный пластообразный', '', 'n', 'kb', 'world:geology/200', 'kb', NULL),
  ('obj:xenolith', 'object', 'ксенолит', '', '', 'm', 'kb', 'world:geology/200', 'kb', NULL),
  ('obj:tuff', 'object', 'туф', '', '', 'm', 'kb', 'world:geology/200', 'kb', NULL),
  ('obj:schist', 'object', 'сланец', 'кристаллический', '', 'm', 'kb', 'world:geology/200', 'kb', NULL),
  ('obj:phyllite', 'object', 'филлит', '', '', 'm', 'kb', 'world:geology/200', 'kb', NULL),
  ('obj:shale', 'object', 'сланец', 'глинистый', '', 'm', 'kb', 'world:geology/200', 'kb', NULL),
  ('obj:mudstone', 'object', 'аргиллит', '', '', 'm', 'kb', 'world:geology/200', 'kb', NULL),
  ('obj:evaporite', 'object', 'порода', 'осадочный', '', 'f', 'kb', 'world:geology/200', 'kb', NULL),
  ('obj:travertine', 'object', 'травертин', '', '', 'm', 'kb', 'world:geology/200', 'kb', NULL),
  ('obj:peat', 'object', 'торф', '', '', 'm', 'kb', 'world:geology/200', 'kb', NULL),
  ('obj:lahar', 'object', 'поток', 'вулканический грязекаменный', '', 'm', 'kb', 'world:geology/200', 'kb', NULL),
  ('obj:seamount', 'object', 'гора', 'подводный', '', 'f', 'kb', 'world:geology/200', 'kb', NULL),
  ('obj:island_arc', 'object', 'дуга', 'островной', '', 'f', 'kb', 'world:geology/200', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:batholith', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/200', 'kb'),
  ('obj:pluton', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/200', 'kb'),
  ('obj:sill', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/200', 'kb'),
  ('obj:xenolith', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/200', 'kb'),
  ('obj:tuff', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/200', 'kb'),
  ('obj:schist', 'is_a', 'obj:metamorphic_rock', NULL, 1, 'kb', 'world:geology/200', 'kb'),
  ('obj:phyllite', 'is_a', 'obj:metamorphic_rock', NULL, 1, 'kb', 'world:geology/200', 'kb'),
  ('obj:shale', 'is_a', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/200', 'kb'),
  ('obj:mudstone', 'is_a', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/200', 'kb'),
  ('obj:evaporite', 'is_a', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/200', 'kb'),
  ('obj:travertine', 'is_a', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/200', 'kb'),
  ('obj:peat', 'is_a', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/200', 'kb'),
  ('obj:lahar', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:geology/200', 'kb'),
  ('obj:seamount', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/200', 'kb'),
  ('obj:island_arc', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geology/200', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:batholith', 1, 'essential', 'is_a', 'obj:igneous_rock', 'батолит — крупное интрузивное магматическое тело, образовавшееся на глубине земной коры', 'world:geology/200'),
  ('obj:batholith', 2, 'fact', 'fact', '', 'Батолит имеет площадь выхода на поверхность более ста квадратных километров.', 'world:geology/200'),
  ('obj:batholith', 3, 'fact', 'fact', '', 'Батолиты обычно сложены гранитоидными породами.', 'world:geology/200'),
  ('obj:pluton', 1, 'essential', 'is_a', 'obj:igneous_rock', 'плутон — интрузивное магматическое тело, застывшее в толще земной коры', 'world:geology/200'),
  ('obj:pluton', 2, 'fact', 'fact', '', 'Плутон образуется при медленном остывании магмы под поверхностью Земли.', 'world:geology/200'),
  ('obj:pluton', 3, 'fact', 'fact', '', 'Размеры плутона могут быть от небольшого тела до крупного массива.', 'world:geology/200'),
  ('obj:sill', 1, 'essential', 'is_a', 'obj:igneous_rock', 'интрузивное пластообразное тело — силл, залегающее согласно слоям вмещающей породы', 'world:geology/200'),
  ('obj:sill', 2, 'fact', 'fact', '', 'Силл внедряется между слоями горных пород.', 'world:geology/200'),
  ('obj:sill', 3, 'fact', 'fact', '', 'Силл образуется при застывании магмы в подземной трещине.', 'world:geology/200'),
  ('obj:xenolith', 1, 'essential', 'is_a', 'obj:rock', 'ксенолит — обломок чужой породы, заключённый в магматической породе', 'world:geology/200'),
  ('obj:xenolith', 2, 'fact', 'fact', '', 'Ксенолит может попасть в магму при её движении через земную кору.', 'world:geology/200'),
  ('obj:xenolith', 3, 'fact', 'fact', '', 'Ксенолиты помогают изучать породы, из которых сложены глубокие части земной коры.', 'world:geology/200'),
  ('obj:tuff', 1, 'essential', 'is_a', 'obj:igneous_rock', 'туф — вулканическая горная порода, образованная из уплотнённого и сцементированного пепла', 'world:geology/200'),
  ('obj:tuff', 2, 'fact', 'fact', '', 'Туф формируется из продуктов вулканического извержения.', 'world:geology/200'),
  ('obj:tuff', 3, 'fact', 'fact', '', 'Цвет и состав туфа зависят от состава вулканического пепла.', 'world:geology/200'),
  ('obj:schist', 1, 'essential', 'is_a', 'obj:metamorphic_rock', 'кристаллический сланец — метаморфическая горная порода с ориентированными крупными зёрнами минералов', 'world:geology/200'),
  ('obj:schist', 2, 'fact', 'fact', '', 'Кристаллический сланец образуется при метаморфизме исходной породы.', 'world:geology/200'),
  ('obj:schist', 3, 'fact', 'fact', '', 'Кристаллический сланец часто раскалывается по плоскостям сланцеватости.', 'world:geology/200'),
  ('obj:phyllite', 1, 'essential', 'is_a', 'obj:metamorphic_rock', 'филлит — мелкозернистая метаморфическая порода с шелковистым блеском поверхности', 'world:geology/200'),
  ('obj:phyllite', 2, 'fact', 'fact', '', 'Филлит образуется при слабом или среднем метаморфизме глинистых пород.', 'world:geology/200'),
  ('obj:phyllite', 3, 'fact', 'fact', '', 'Поверхность филлита отражает свет от ориентированных минералов слюды.', 'world:geology/200'),
  ('obj:shale', 1, 'essential', 'is_a', 'obj:sedimentary_rock', 'глинистый сланец — тонкослоистая осадочная порода, сложенная уплотнёнными глинистыми частицами', 'world:geology/200'),
  ('obj:shale', 2, 'fact', 'fact', '', 'Глинистый сланец обычно раскалывается по плоскостям слоистости.', 'world:geology/200'),
  ('obj:shale', 3, 'fact', 'fact', '', 'Глинистый сланец формируется из осадка, накопившегося в спокойной воде.', 'world:geology/200'),
  ('obj:mudstone', 1, 'essential', 'is_a', 'obj:sedimentary_rock', 'аргиллит — плотная тонкозернистая осадочная порода, образованная из глинистого осадка', 'world:geology/200'),
  ('obj:mudstone', 2, 'fact', 'fact', '', 'Аргиллит содержит преимущественно частицы глинистого размера.', 'world:geology/200'),
  ('obj:mudstone', 3, 'fact', 'fact', '', 'Аргиллит образуется при уплотнении и цементации глинистого осадка.', 'world:geology/200'),
  ('obj:evaporite', 1, 'essential', 'is_a', 'obj:sedimentary_rock', 'осадочная порода — эвапорит, образованный выпадением минералов из испаряющегося раствора', 'world:geology/200'),
  ('obj:evaporite', 2, 'fact', 'fact', '', 'Эвапориты формируются в бассейнах с сильным испарением воды.', 'world:geology/200'),
  ('obj:evaporite', 3, 'fact', 'fact', '', 'К эвапоритам относятся каменная соль и гипс.', 'world:geology/200'),
  ('obj:travertine', 1, 'essential', 'is_a', 'obj:sedimentary_rock', 'травертин — пористая известковая осадочная порода, осаждённая из природных вод', 'world:geology/200'),
  ('obj:travertine', 2, 'fact', 'fact', '', 'Травертин часто образуется у источников и в местах выхода подземных вод.', 'world:geology/200'),
  ('obj:travertine', 3, 'fact', 'fact', '', 'Поры травертина возникают из-за пузырьков газа и пустот между зёрнами.', 'world:geology/200'),
  ('obj:peat', 1, 'essential', 'is_a', 'obj:sedimentary_rock', 'торф — рыхлое органогенное отложение из частично разложившихся остатков растений', 'world:geology/200'),
  ('obj:peat', 2, 'fact', 'fact', '', 'Торф накапливается в переувлажнённых местах при недостатке кислорода.', 'world:geology/200'),
  ('obj:peat', 3, 'fact', 'fact', '', 'Торф содержит большое количество органического вещества.', 'world:geology/200'),
  ('obj:lahar', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'вулканический грязекаменный поток — лахар, движущийся по склону', 'world:geology/200'),
  ('obj:lahar', 2, 'fact', 'fact', '', 'Лахар может возникнуть при смешении воды с вулканическим пеплом и обломками.', 'world:geology/200'),
  ('obj:lahar', 3, 'fact', 'fact', '', 'Лахар способен быстро перемещаться по речным долинам вулканического района.', 'world:geology/200'),
  ('obj:seamount', 1, 'essential', 'is_a', 'obj:landform', 'подводная гора — возвышенность морского дна, не достигающая поверхности воды', 'world:geology/200'),
  ('obj:seamount', 2, 'fact', 'fact', '', 'Подводная гора часто имеет вулканическое происхождение.', 'world:geology/200'),
  ('obj:seamount', 3, 'fact', 'fact', '', 'Подводные горы встречаются в океанах поодиночке и цепочками.', 'world:geology/200'),
  ('obj:island_arc', 1, 'essential', 'is_a', 'obj:landform', 'островная дуга — цепь вулканических островов, расположенная над зоной погружения плиты', 'world:geology/200'),
  ('obj:island_arc', 2, 'fact', 'fact', '', 'Островная дуга возникает там, где одна литосферная плита погружается под другую.', 'world:geology/200'),
  ('obj:island_arc', 3, 'fact', 'fact', '', 'Островная дуга обычно сопровождается глубоководным желобом.', 'world:geology/200');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:batholith', 'world:geology/200'),
  ('dom:science.geology', 'obj:pluton', 'world:geology/200'),
  ('dom:science.geology', 'obj:sill', 'world:geology/200'),
  ('dom:science.geology', 'obj:xenolith', 'world:geology/200'),
  ('dom:science.geology', 'obj:tuff', 'world:geology/200'),
  ('dom:science.geology', 'obj:schist', 'world:geology/200'),
  ('dom:science.geology', 'obj:phyllite', 'world:geology/200'),
  ('dom:science.geology', 'obj:shale', 'world:geology/200'),
  ('dom:science.geology', 'obj:mudstone', 'world:geology/200'),
  ('dom:science.geology', 'obj:evaporite', 'world:geology/200'),
  ('dom:science.geology', 'obj:travertine', 'world:geology/200'),
  ('dom:science.geology', 'obj:peat', 'world:geology/200'),
  ('dom:science.geology', 'obj:lahar', 'world:geology/200'),
  ('dom:science.geology', 'obj:seamount', 'world:geology/200'),
  ('dom:science.geology', 'obj:island_arc', 'world:geology/200');
