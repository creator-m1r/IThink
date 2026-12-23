-- Значения и связи для пищевого технологического оборудования.
-- Метка строк — source = 'world:food/540'.

DELETE FROM rita_relation WHERE source = 'world:food/540';
DELETE FROM rita_essence WHERE source = 'world:food/540';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_air_classifier', 'used_for', 'act:process', NULL, 1, 'kb', 'world:food/540', 'kb'),
  ('obj:food_cyclone_separator', 'used_for', 'act:process', NULL, 2, 'kb', 'world:food/540', 'kb'),
  ('obj:food_brine_tank', 'used_for', 'act:store', NULL, 3, 'kb', 'world:food/540', 'kb'),
  ('obj:food_marinator', 'used_for', 'act:process', NULL, 4, 'kb', 'world:food/540', 'kb'),
  ('obj:food_vacuum_valve', 'used_for', 'act:control', NULL, 5, 'kb', 'world:food/540', 'kb'),
  ('obj:food_dosing_nozzle', 'used_for', 'act:process', NULL, 6, 'kb', 'world:food/540', 'kb'),
  ('obj:food_rotary_sieve', 'used_for', 'act:process', NULL, 7, 'kb', 'world:food/540', 'kb'),
  ('obj:food_air_classifier', 'can', 'act:process', NULL, 8, 'kb', 'world:food/540', 'kb'),
  ('obj:food_cyclone_separator', 'can', 'act:process', NULL, 9, 'kb', 'world:food/540', 'kb'),
  ('obj:food_brine_tank', 'can', 'act:store', NULL, 10, 'kb', 'world:food/540', 'kb'),
  ('obj:food_marinator', 'can', 'act:process', NULL, 11, 'kb', 'world:food/540', 'kb'),
  ('obj:food_vacuum_valve', 'can', 'act:control', NULL, 12, 'kb', 'world:food/540', 'kb'),
  ('obj:food_dosing_nozzle', 'can', 'act:process', NULL, 13, 'kb', 'world:food/540', 'kb'),
  ('obj:food_rotary_sieve', 'can', 'act:process', NULL, 14, 'kb', 'world:food/540', 'kb'),
  ('obj:food_cyclone_separator', 'has_part', 'obj:food_sensor', 1, 15, 'kb', 'world:food/540', 'kb'),
  ('obj:food_vacuum_valve', 'part_of', 'obj:food_line', NULL, 16, 'kb', 'world:food/540', 'kb'),
  ('obj:food_rotary_sieve', 'part_of', 'obj:food_line', NULL, 17, 'kb', 'world:food/540', 'kb'),
  ('obj:food_dosing_nozzle', 'part_of', 'obj:food_line', NULL, 18, 'kb', 'world:food/540', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:food_air_classifier', 2, 'fact', 'fact', '', 'Воздушный пищевой классификатор разделяет частицы потоком воздуха по размеру или плотности.', 'world:food/540'),
  ('obj:food_cyclone_separator', 2, 'fact', 'fact', '', 'Циклонный пищевой сепаратор отделяет твёрдые частицы от воздушного потока вихревым движением.', 'world:food/540'),
  ('obj:food_brine_tank', 2, 'fact', 'fact', '', 'Рассольный пищевой резервуар хранит и подаёт раствор соли при обработке продукта.', 'world:food/540'),
  ('obj:food_marinator', 2, 'fact', 'fact', '', 'Маринующая пищевая машина перемешивает продукт с маринадом или выдерживает его в маринаде.', 'world:food/540'),
  ('obj:food_vacuum_valve', 2, 'fact', 'fact', '', 'Вакуумный пищевой клапан регулирует поток в вакуумной системе.', 'world:food/540'),
  ('obj:food_dosing_nozzle', 2, 'fact', 'fact', '', 'Дозирующее пищевое сопло выдаёт заданную порцию продукта.', 'world:food/540'),
  ('obj:food_rotary_sieve', 2, 'fact', 'fact', '', 'Вращательное пищевое сито просеивает продукт через вращающуюся сетчатую поверхность.', 'world:food/540');
