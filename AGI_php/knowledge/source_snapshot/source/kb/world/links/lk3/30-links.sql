-- Связи 40 беднейших понятий слоя «общество, культура, гуманитарные науки, математика».
-- Метка строк: world:lk3/30.
DELETE FROM rita_concept WHERE source = 'world:lk3/30';
DELETE FROM rita_essence WHERE source = 'world:lk3/30';
DELETE FROM rita_relation WHERE source = 'world:lk3/30';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('act:move_bicycle', 'action', 'двигаться', '', 'на велосипеде', NULL, 'kb', 'world:lk3/30', 'kb', 'двигаться на велосипеде'),
  ('act:play_instrument', 'action', 'играть', '', 'на музыкальном инструменте', NULL, 'kb', 'world:lk3/30', 'kb', 'играть на музыкальном инструменте'),
  ('act:bury', 'action', 'хоронить', '', '', NULL, 'kb', 'world:lk3/30', 'kb', 'хоронить умершего'),
  ('act:draw_caricature', 'action', 'рисовать', '', 'карикатуру', NULL, 'kb', 'world:lk3/30', 'kb', 'рисовать карикатуру'),
  ('act:recognize_brand', 'action', 'узнавать', '', 'бренд', NULL, 'kb', 'world:lk3/30', 'kb', 'узнавать бренд по его признакам'),
  ('act:govern', 'action', 'управлять', '', '', NULL, 'kb', 'world:lk3/30', 'kb', 'управлять людьми или организацией'),
  ('act:teach', 'action', 'обучать', '', '', NULL, 'kb', 'world:lk3/30', 'kb', 'обучать человека'),
  ('act:play_chess', 'action', 'играть', '', 'в шахматы', NULL, 'kb', 'world:lk3/30', 'kb', 'играть в шахматы');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('act:move_bicycle', 1, 'essential', 'is_a', 'act:action', 'двигаться на велосипеде — перемещаться на велосипеде', 'world:lk3/30'),
  ('act:play_instrument', 1, 'essential', 'is_a', 'act:action', 'играть на музыкальном инструменте — извлекать из инструмента музыкальные звуки', 'world:lk3/30'),
  ('act:bury', 1, 'essential', 'is_a', 'act:action', 'хоронить — совершать погребение умершего', 'world:lk3/30'),
  ('act:draw_caricature', 1, 'essential', 'is_a', 'act:action', 'рисовать карикатуру — создавать сатирическое изображение с преувеличением черт', 'world:lk3/30'),
  ('act:recognize_brand', 1, 'essential', 'is_a', 'act:action', 'узнавать бренд — распознавать организацию или товар по отличительным признакам', 'world:lk3/30'),
  ('act:govern', 1, 'essential', 'is_a', 'act:action', 'управлять — организовывать деятельность людей или учреждения', 'world:lk3/30'),
  ('act:teach', 1, 'essential', 'is_a', 'act:action', 'обучать — передавать человеку знания и умения', 'world:lk3/30'),
  ('act:play_chess', 1, 'essential', 'is_a', 'act:action', 'играть в шахматы — проводить шахматную партию по правилам игры', 'world:lk3/30');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:bicycle_lane', 'used_for', 'act:move_bicycle', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:bogatyr', 'can', 'act:reason', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:bolzano_theorem', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:bounded_function', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:bounded_variation_function', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:box_plot', 'used_for', 'act:compare', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:brand_design', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:brand_identity', 'used_for', 'act:recognize_brand', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:brass_family', 'used_for', 'act:play_instrument', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:bureaucracy', 'used_for', 'act:govern', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:cadence', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:calculation_error', 'undergoes', 'act:check', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:candela', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:candidate', 'can', 'act:reason', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:capacity_to_act', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:capital_city', 'used_for', 'act:govern', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:caricature', 'used_for', 'act:draw_caricature', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:carriageway', 'used_for', 'act:move', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:case', 'used_for', 'act:write', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:categorical_imperative', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:category', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:cathetus', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:cattle_breeding', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:cello', 'used_for', 'act:play_instrument', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:cemetery', 'used_for', 'act:bury', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:central_business_area', 'part_of', 'obj:city', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:central_limit_theorem', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:certain_event', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:change_notion', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:chapter', 'used_for', 'act:read', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:chastushka', 'used_for', 'act:sing', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:chess', 'used_for', 'act:play_chess', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:chi_square_test', 'used_for', 'act:check', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:chiaroscuro', 'used_for', 'act:draw', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:circle_area', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:circle_diagram', 'used_for', 'act:compare', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:citizenship', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:city_block', 'part_of', 'obj:city', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:city_classroom', 'used_for', 'act:teach', NULL, 2, 'kb', 'world:lk3/30', 'kb'),
  ('obj:city_density', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:lk3/30', 'kb');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('act:move_bicycle', 'is_a', 'act:action', NULL, 1, 'kb', 'world:lk3/30', 'kb'),
  ('act:play_instrument', 'is_a', 'act:action', NULL, 1, 'kb', 'world:lk3/30', 'kb'),
  ('act:bury', 'is_a', 'act:action', NULL, 1, 'kb', 'world:lk3/30', 'kb'),
  ('act:draw_caricature', 'is_a', 'act:action', NULL, 1, 'kb', 'world:lk3/30', 'kb'),
  ('act:recognize_brand', 'is_a', 'act:action', NULL, 1, 'kb', 'world:lk3/30', 'kb'),
  ('act:govern', 'is_a', 'act:action', NULL, 1, 'kb', 'world:lk3/30', 'kb'),
  ('act:teach', 'is_a', 'act:action', NULL, 1, 'kb', 'world:lk3/30', 'kb'),
  ('act:play_chess', 'is_a', 'act:action', NULL, 1, 'kb', 'world:lk3/30', 'kb');
