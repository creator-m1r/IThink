-- Связи методов пищевой обработки с назначением и измеряемыми величинами.
-- Метка строк — source = 'world:food/480'.

DELETE FROM rita_relation WHERE source = 'world:food/480';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_frying', 'used_for', 'act:process', NULL, 1, 'kb', 'world:food/480', 'kb'),
  ('obj:food_thawing', 'used_for', 'act:process', NULL, 2, 'kb', 'world:food/480', 'kb'),
  ('obj:food_gelation', 'used_for', 'act:process', NULL, 3, 'kb', 'world:food/480', 'kb'),
  ('obj:food_foaming', 'used_for', 'act:process', NULL, 4, 'kb', 'world:food/480', 'kb'),
  ('obj:food_freeze_drying', 'used_for', 'act:process', NULL, 5, 'kb', 'world:food/480', 'kb'),
  ('obj:food_forming', 'used_for', 'act:process', NULL, 6, 'kb', 'world:food/480', 'kb'),
  ('obj:food_deboning', 'used_for', 'act:process', NULL, 7, 'kb', 'world:food/480', 'kb'),
  ('obj:food_trimming', 'used_for', 'act:process', NULL, 8, 'kb', 'world:food/480', 'kb'),
  ('obj:food_brining', 'used_for', 'act:process', NULL, 9, 'kb', 'world:food/480', 'kb'),
  ('obj:food_clarification', 'used_for', 'act:process', NULL, 10, 'kb', 'world:food/480', 'kb'),
  ('obj:food_thickening', 'used_for', 'act:process', NULL, 11, 'kb', 'world:food/480', 'kb'),
  ('obj:food_maceration', 'used_for', 'act:process', NULL, 12, 'kb', 'world:food/480', 'kb'),
  ('obj:food_dispersion', 'used_for', 'act:process', NULL, 13, 'kb', 'world:food/480', 'kb'),
  ('obj:food_pressing', 'used_for', 'act:process', NULL, 14, 'kb', 'world:food/480', 'kb'),
  ('obj:food_extraction', 'used_for', 'act:process', NULL, 15, 'kb', 'world:food/480', 'kb'),
  ('obj:food_frying', 'has_quality', 'obj:temperature', NULL, 16, 'kb', 'world:food/480', 'kb'),
  ('obj:food_thawing', 'has_quality', 'obj:temperature', NULL, 17, 'kb', 'world:food/480', 'kb'),
  ('obj:food_gelation', 'has_quality', 'obj:food_viscosity', NULL, 18, 'kb', 'world:food/480', 'kb'),
  ('obj:food_foaming', 'has_quality', 'obj:food_viscosity', NULL, 19, 'kb', 'world:food/480', 'kb'),
  ('obj:food_freeze_drying', 'has_quality', 'obj:food_moisture', NULL, 20, 'kb', 'world:food/480', 'kb'),
  ('obj:food_forming', 'has_quality', 'obj:pressure', NULL, 21, 'kb', 'world:food/480', 'kb'),
  ('obj:food_deboning', 'has_quality', 'obj:mass', NULL, 22, 'kb', 'world:food/480', 'kb'),
  ('obj:food_trimming', 'has_quality', 'obj:mass', NULL, 23, 'kb', 'world:food/480', 'kb'),
  ('obj:food_brining', 'has_quality', 'obj:food_moisture', NULL, 24, 'kb', 'world:food/480', 'kb'),
  ('obj:food_clarification', 'has_quality', 'obj:density', NULL, 25, 'kb', 'world:food/480', 'kb'),
  ('obj:food_thickening', 'has_quality', 'obj:food_viscosity', NULL, 26, 'kb', 'world:food/480', 'kb'),
  ('obj:food_maceration', 'has_quality', 'obj:time', NULL, 27, 'kb', 'world:food/480', 'kb'),
  ('obj:food_dispersion', 'has_quality', 'obj:food_viscosity', NULL, 28, 'kb', 'world:food/480', 'kb'),
  ('obj:food_pressing', 'has_quality', 'obj:pressure', NULL, 29, 'kb', 'world:food/480', 'kb'),
  ('obj:food_extraction', 'has_quality', 'obj:time', NULL, 30, 'kb', 'world:food/480', 'kb');
