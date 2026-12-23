-- Геология: типы горных пород, минералы, части Земли и связи применения.
-- Понятия из geography/10 и chemistry/20 используются как общие владельцы; здесь создаются только новые понятия.
-- Метка строк — source = 'world:geology/20'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Горные породы», «Мрамор», «Слюда», «Кристалл»;
-- школьный учебник географии, раздел «Горные породы и минералы».

DELETE FROM rita_concept WHERE source = 'world:geology/20';
DELETE FROM rita_relation WHERE source = 'world:geology/20';
DELETE FROM rita_essence WHERE source = 'world:geology/20';
DELETE FROM rita_domain_member WHERE source = 'world:geology/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:marble', 'object', 'мрамор', '', '', 'm', 'kb', 'world:geology/20', 'kb', NULL),
  ('obj:mica', 'object', 'слюда', '', '', 'f', 'kb', 'world:geology/20', 'kb', NULL),
  ('obj:igneous_rock', 'object', 'порода', 'магматический', '', 'f', 'kb', 'world:geology/20', 'kb', NULL),
  ('obj:metamorphic_rock', 'object', 'порода', 'метаморфический', '', 'f', 'kb', 'world:geology/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:igneous_rock', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/20', 'kb'),
  ('obj:sedimentary_rock', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/20', 'kb'),
  ('obj:metamorphic_rock', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/20', 'kb'),
  ('obj:marble', 'is_a', 'obj:metamorphic_rock', NULL, 1, 'kb', 'world:geology/20', 'kb'),
  ('obj:mica', 'is_a', 'obj:mineral', NULL, 1, 'kb', 'world:geology/20', 'kb'),
  ('obj:granite', 'is_a', 'obj:igneous_rock', NULL, 2, 'kb', 'world:geology/20', 'kb'),
  ('obj:basalt', 'is_a', 'obj:igneous_rock', NULL, 2, 'kb', 'world:geology/20', 'kb'),
  ('obj:limestone', 'is_a', 'obj:sedimentary_rock', NULL, 2, 'kb', 'world:geology/20', 'kb'),
  ('obj:sandstone', 'is_a', 'obj:sedimentary_rock', NULL, 2, 'kb', 'world:geology/20', 'kb'),
  ('obj:granite', 'has_part', 'obj:mica', NULL, 4, 'kb', 'world:geology/20', 'kb'),
  ('obj:mica', 'part_of', 'obj:granite', NULL, 1, 'kb', 'world:geology/20', 'kb'),
  ('obj:quartz', 'part_of', 'obj:granite', NULL, 2, 'kb', 'world:geology/20', 'kb'),
  ('obj:feldspar', 'part_of', 'obj:granite', NULL, 3, 'kb', 'world:geology/20', 'kb'),
  ('obj:marble', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geology/20', 'kb'),
  ('obj:limestone', 'made_of', 'obj:mineral', NULL, 2, 'kb', 'world:geology/20', 'kb'),
  ('obj:quartz', 'used_for', 'act:design', NULL, 1, 'kb', 'world:geology/20', 'kb'),
  ('obj:granite', 'used_for', 'act:design', NULL, 2, 'kb', 'world:geology/20', 'kb'),
  ('obj:limestone', 'used_for', 'act:design', NULL, 3, 'kb', 'world:geology/20', 'kb'),
  ('obj:marble', 'used_for', 'act:design', NULL, 4, 'kb', 'world:geology/20', 'kb'),
  ('obj:fossil', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:igneous_rock', 1, 'essential', 'is_a', 'obj:rock', 'магматическая порода — горная порода, образованная при застывании магмы или лавы', 'world:geology/20'),
  ('obj:metamorphic_rock', 1, 'essential', 'is_a', 'obj:rock', 'метаморфическая порода — горная порода, изменённая в недрах Земли под действием температуры и давления', 'world:geology/20'),
  ('obj:marble', 1, 'essential', 'is_a', 'obj:metamorphic_rock', 'мрамор — метаморфическая горная порода, образовавшаяся из известняка при высоких температуре и давлении', 'world:geology/20'),
  ('obj:mica', 1, 'essential', 'is_a', 'obj:mineral', 'слюда — группа минералов, которые легко разделяются на тонкие упругие листочки', 'world:geology/20'),
  ('obj:igneous_rock', 2, 'fact', 'fact', '', 'Магматические породы бывают глубинными и излившимися: первые застывают внутри Земли, вторые — на поверхности.', 'world:geology/20'),
  ('obj:metamorphic_rock', 2, 'fact', 'fact', '', 'Метаморфизм изменяет минералы и строение породы, но порода остаётся твёрдой.', 'world:geology/20'),
  ('obj:marble', 2, 'fact', 'fact', '', 'Мрамор используют как облицовочный и скульптурный камень.', 'world:geology/20'),
  ('obj:mica', 2, 'fact', 'fact', '', 'Тонкие листочки слюды обладают хорошими электроизоляционными свойствами.', 'world:geology/20'),
  ('obj:granite', 3, 'fact', 'fact', '', 'В граните обычно различимы зёрна кварца, полевого шпата и слюды.', 'world:geology/20'),
  ('obj:basalt', 3, 'fact', 'fact', '', 'Базальт образует значительную часть океанической коры.', 'world:geology/20'),
  ('obj:limestone', 3, 'fact', 'fact', '', 'Известняк применяют для получения извести и цемента.', 'world:geology/20'),
  ('obj:sandstone', 2, 'fact', 'fact', '', 'Песчаник образуется, когда зёрна песка уплотняются и цементируются.', 'world:geology/20'),
  ('obj:quartz', 3, 'fact', 'fact', '', 'Кварц входит в состав многих горных пород, в том числе гранита и песчаника.', 'world:geology/20'),
  ('obj:feldspar', 2, 'fact', 'fact', '', 'Полевые шпаты составляют значительную часть земной коры.', 'world:geology/20'),
  ('obj:fossil', 3, 'fact', 'fact', '', 'Окаменелости сохраняются в породах и помогают изучать древнюю жизнь.', 'world:geology/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:geology', 'world:geology/20'),
  ('dom:science.geology', 'obj:rock', 'world:geology/20'),
  ('dom:science.geology', 'obj:mineral', 'world:geology/20'),
  ('dom:science.geology', 'obj:crystal', 'world:geology/20'),
  ('dom:science.geology', 'obj:magma', 'world:geology/20'),
  ('dom:science.geology', 'obj:lava', 'world:geology/20'),
  ('dom:science.geology', 'obj:volcano', 'world:geology/20'),
  ('dom:science.geology', 'obj:earthquake', 'world:geology/20'),
  ('dom:science.geology', 'obj:tectonic_plate', 'world:geology/20'),
  ('dom:science.geology', 'obj:earth_crust', 'world:geology/20'),
  ('dom:science.geology', 'obj:earth_mantle', 'world:geology/20'),
  ('dom:science.geology', 'obj:earth_core', 'world:geology/20'),
  ('dom:science.geology', 'obj:granite', 'world:geology/20'),
  ('dom:science.geology', 'obj:basalt', 'world:geology/20'),
  ('dom:science.geology', 'obj:limestone', 'world:geology/20'),
  ('dom:science.geology', 'obj:sandstone', 'world:geology/20'),
  ('dom:science.geology', 'obj:quartz', 'world:geology/20'),
  ('dom:science.geology', 'obj:feldspar', 'world:geology/20'),
  ('dom:science.geology', 'obj:sedimentary_rock', 'world:geology/20'),
  ('dom:science.geology', 'obj:fossil', 'world:geology/20'),
  ('dom:science.geology', 'obj:mineral_resources', 'world:geology/20'),
  ('dom:science.geology', 'obj:igneous_rock', 'world:geology/20'),
  ('dom:science.geology', 'obj:metamorphic_rock', 'world:geology/20'),
  ('dom:science.geology', 'obj:marble', 'world:geology/20'),
  ('dom:science.geology', 'obj:mica', 'world:geology/20');
