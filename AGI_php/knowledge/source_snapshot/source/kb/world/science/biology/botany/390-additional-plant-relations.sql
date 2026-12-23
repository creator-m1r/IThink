-- Ботаника: дополнительные значения и связи частей растения.
-- Метка строк — source = 'world:botany/390'.

DELETE FROM rita_relation WHERE source = 'world:botany/390';
DELETE FROM rita_essence WHERE source = 'world:botany/390';
DELETE FROM rita_domain_member WHERE source = 'world:botany/390';
UPDATE rita_essence SET note_ru = 'Лепесток — это орган растения, обычно окружающий тычинки и пестик.'
 WHERE source = 'world:botany/370' AND concept = 'obj:petal' AND n = 1;
UPDATE rita_essence SET note_ru = 'замыкающий клетка — клетка, которая окружает устьичную пору и регулирует её открывание'
 WHERE source = 'world:botany/320' AND concept = 'obj:guard_cell' AND n = 1;

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:petiole', 'has_part', 'obj:vascular_bundle', NULL, 1, 'kb', 'world:botany/390', 'kb'),
  ('obj:lamina', 'has_part', 'obj:vascular_bundle', NULL, 1, 'kb', 'world:botany/390', 'kb'),
  ('obj:leaf_vein', 'has_part', 'obj:vascular_bundle', NULL, 1, 'kb', 'world:botany/390', 'kb'),
  ('obj:root_zone', 'has_part', 'obj:root_hair', NULL, 1, 'kb', 'world:botany/390', 'kb'),
  ('obj:root_apex', 'has_part', 'obj:root_cap', NULL, 1, 'kb', 'world:botany/390', 'kb'),
  ('obj:sporangium', 'has_part', 'obj:spore', NULL, 1, 'kb', 'world:botany/390', 'kb'),
  ('obj:lamina', 'used_for', 'act:breathe', NULL, 1, 'kb', 'world:botany/390', 'kb'),
  ('obj:root_zone', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:botany/390', 'kb'),
  ('obj:needle_leaf', 'can', 'act:breathe', NULL, 1, 'kb', 'world:botany/390', 'kb'),
  ('obj:spore', 'can', 'act:grow', NULL, 1, 'kb', 'world:botany/390', 'kb'),
  ('obj:spore', 'has_prop', 'prop:alive', NULL, 1, 'kb', 'world:botany/390', 'kb'),
  ('obj:lamina', 'has_quality', 'obj:length', NULL, 1, 'kb', 'world:botany/390', 'kb'),
  ('obj:needle_leaf', 'made_of', 'obj:tissue', NULL, 1, 'kb', 'world:botany/390', 'kb'),
  ('obj:pine', 'disjoint', 'obj:fern', NULL, 1, 'kb', 'world:botany/390', 'kb'),
  ('obj:moss', 'disjoint', 'obj:flowering_plant', NULL, 1, 'kb', 'world:botany/390', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:petiole', 3, 'fact', 'fact', '', 'Черешок проводит воду и растворённые вещества между стеблем и листовой пластинкой.', 'world:botany/390'),
  ('obj:lamina', 3, 'fact', 'fact', '', 'Листовая пластинка содержит основную часть фотосинтезирующей ткани листа.', 'world:botany/390'),
  ('obj:root_apex', 3, 'fact', 'fact', '', 'Корневая верхушка продвигается в почве по мере роста корня.', 'world:botany/390'),
  ('obj:root_zone', 3, 'fact', 'fact', '', 'Корневые зоны сменяют друг друга от верхушки к основанию корня.', 'world:botany/390'),
  ('obj:internode', 3, 'fact', 'fact', '', 'Междоузлие не содержит узла между своими концами.', 'world:botany/390'),
  ('obj:stem_node', 3, 'fact', 'fact', '', 'В стеблевом узле соединяются проводящие пучки стебля и листа.', 'world:botany/390'),
  ('obj:thorn', 3, 'fact', 'fact', '', 'Шип уменьшает вероятность поедания растения травоядными животными.', 'world:botany/390'),
  ('obj:starch_grain', 3, 'fact', 'fact', '', 'Крахмальное зерно служит запасом углеводов в растительной клетке.', 'world:botany/390'),
  ('obj:resin_duct', 3, 'fact', 'fact', '', 'Смола из смоляных каналов может затягивать повреждения тканей хвойного растения.', 'world:botany/390'),
  ('obj:needle_leaf', 3, 'fact', 'fact', '', 'Хвоя обычно живёт дольше одного сезона роста.', 'world:botany/390'),
  ('obj:male_cone', 3, 'fact', 'fact', '', 'Мужская шишка переносит пыльцу к женским органам хвойного растения.', 'world:botany/390'),
  ('obj:female_cone', 3, 'fact', 'fact', '', 'В женской шишке после опыления развиваются семена.', 'world:botany/390'),
  ('obj:spore_bearing_leaf', 3, 'fact', 'fact', '', 'Спороносный лист несёт спорангии, в которых формируются споры.', 'world:botany/390'),
  ('obj:rhizoid', 3, 'fact', 'fact', '', 'Ризоид прикрепляет мох к субстрату, но не заменяет проводящую корневую систему.', 'world:botany/390'),
  ('obj:leaf_base', 3, 'fact', 'fact', '', 'Листовое основание может переходить в влагалище, окружающее стебель.', 'world:botany/390');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:petiole', 'world:botany/390'),
  ('dom:science.biology.botany', 'obj:lamina', 'world:botany/390'),
  ('dom:science.biology.botany', 'obj:root_apex', 'world:botany/390'),
  ('dom:science.biology.botany', 'obj:root_zone', 'world:botany/390'),
  ('dom:science.biology.botany', 'obj:internode', 'world:botany/390'),
  ('dom:science.biology.botany', 'obj:stem_node', 'world:botany/390'),
  ('dom:science.biology.botany', 'obj:thorn', 'world:botany/390'),
  ('dom:science.biology.botany', 'obj:starch_grain', 'world:botany/390'),
  ('dom:science.biology.botany', 'obj:resin_duct', 'world:botany/390'),
  ('dom:science.biology.botany', 'obj:needle_leaf', 'world:botany/390'),
  ('dom:science.biology.botany', 'obj:male_cone', 'world:botany/390'),
  ('dom:science.biology.botany', 'obj:female_cone', 'world:botany/390'),
  ('dom:science.biology.botany', 'obj:spore_bearing_leaf', 'world:botany/390'),
  ('dom:science.biology.botany', 'obj:rhizoid', 'world:botany/390'),
  ('dom:science.biology.botany', 'obj:leaf_base', 'world:botany/390');
