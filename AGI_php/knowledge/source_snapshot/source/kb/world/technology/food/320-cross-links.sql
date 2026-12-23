-- Перекрёстные связи пищевого оборудования и процессов с общей картиной мира.
-- Метка строк — source = 'world:food/320'.

DELETE FROM rita_relation WHERE source = 'world:food/320';
DELETE FROM rita_domain_member WHERE source = 'world:food/320';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_pasteurization_unit', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:food/320', 'kb'),
  ('obj:food_sterilization_autoclave', 'made_of', 'obj:metal', NULL, 2, 'kb', 'world:food/320', 'kb'),
  ('obj:food_extruder', 'made_of', 'obj:metal', NULL, 3, 'kb', 'world:food/320', 'kb'),
  ('obj:food_doser', 'made_of', 'obj:metal', NULL, 4, 'kb', 'world:food/320', 'kb'),
  ('obj:food_steam_generator', 'made_of', 'obj:metal', NULL, 5, 'kb', 'world:food/320', 'kb'),
  ('obj:food_vacuum_packer', 'made_of', 'obj:plastic', NULL, 6, 'kb', 'world:food/320', 'kb'),
  ('obj:food_deaerator', 'made_of', 'obj:metal', NULL, 7, 'kb', 'world:food/320', 'kb'),
  ('obj:food_disc_separator', 'made_of', 'obj:metal', NULL, 8, 'kb', 'world:food/320', 'kb'),
  ('obj:food_blanching_tank', 'made_of', 'obj:metal', NULL, 9, 'kb', 'world:food/320', 'kb'),
  ('obj:food_cutting_knife', 'made_of', 'obj:metal', NULL, 10, 'kb', 'world:food/320', 'kb'),
  ('obj:food_screw', 'made_of', 'obj:metal', NULL, 11, 'kb', 'world:food/320', 'kb'),
  ('obj:food_filter_membrane', 'made_of', 'obj:material', NULL, 12, 'kb', 'world:food/320', 'kb'),
  ('obj:food_packaging_material', 'used_for', 'act:store', NULL, 13, 'kb', 'world:food/320', 'kb'),
  ('obj:food_microwave_heating', 'used_for', 'act:cook_food', NULL, 14, 'kb', 'world:food/320', 'kb'),
  ('obj:food_cryogenic_freezing', 'used_for', 'act:store', NULL, 15, 'kb', 'world:food/320', 'kb'),
  ('obj:food_pasteurization_unit', 'is_a', 'obj:machine', NULL, 16, 'kb', 'world:food/320', 'kb'),
  ('obj:food_sterilization_autoclave', 'is_a', 'obj:machine', NULL, 17, 'kb', 'world:food/320', 'kb'),
  ('obj:food_cutting_knife', 'is_a', 'obj:tool', NULL, 18, 'kb', 'world:food/320', 'kb'),
  ('obj:food_screw', 'is_a', 'obj:part', NULL, 19, 'kb', 'world:food/320', 'kb'),
  ('obj:food_filter_membrane', 'is_a', 'obj:part', NULL, 20, 'kb', 'world:food/320', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:metal', 'world:food/320'),
  ('dom:technology.food', 'obj:plastic', 'world:food/320'),
  ('dom:technology.food', 'obj:material', 'world:food/320'),
  ('dom:technology.food', 'obj:machine', 'world:food/320'),
  ('dom:technology.food', 'obj:tool', 'world:food/320'),
  ('dom:technology.food', 'obj:part', 'world:food/320'),
  ('dom:technology.food', 'act:store', 'world:food/320'),
  ('dom:technology.food', 'act:cook_food', 'world:food/320');
