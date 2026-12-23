-- Значения и связи для пищевого технологического оборудования.
-- Метка строк — source = 'world:food/660'.

DELETE FROM rita_relation WHERE source = 'world:food/660';
DELETE FROM rita_essence WHERE source = 'world:food/660';
DELETE FROM rita_domain_member WHERE source = 'world:food/660';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food650_aseptic_filler', 'has_part', 'obj:food_filter', 1, 1, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_aseptic_filler', 'has_quality', 'obj:volume', NULL, 2, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_xray_inspector', 'has_part', 'obj:food_sensor', 1, 3, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_xray_inspector', 'has_quality', 'obj:mass', NULL, 4, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_fluidized_freezer', 'has_part', 'obj:food_sensor', 1, 5, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_fluidized_freezer', 'has_quality', 'obj:temperature', NULL, 6, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_fermentation_column', 'has_part', 'obj:food_valve', 1, 7, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_fermentation_column', 'has_quality', 'obj:temperature', NULL, 8, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_membrane_module', 'has_part', 'obj:food_filter_membrane', 1, 9, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_membrane_module', 'has_quality', 'obj:pressure', NULL, 10, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_high_shear_mixer', 'has_quality', 'obj:pressure', NULL, 11, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_can_seamer', 'has_part', 'obj:food_sensor', 1, 12, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_labeling_machine', 'has_part', 'obj:food_conveyor', 1, 13, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_vacuum_evaporator', 'has_quality', 'obj:pressure', NULL, 14, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_vacuum_evaporator', 'made_of', 'obj:stainless_steel', NULL, 15, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_plate_sterilizer', 'has_quality', 'obj:temperature', NULL, 16, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_air_knife_dryer', 'has_part', 'obj:food_sensor', 1, 17, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_air_knife_dryer', 'has_quality', 'obj:volume', NULL, 18, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_inline_blender', 'has_part', 'obj:food_mixer', 1, 19, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_inline_blender', 'has_quality', 'obj:volume', NULL, 20, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_cryogenic_tunnel_freezer', 'has_part', 'obj:food_sensor', 1, 21, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_cryogenic_tunnel_freezer', 'has_quality', 'obj:temperature', NULL, 22, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_film_sealer', 'has_part', 'obj:food_sensor', 1, 23, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_film_sealer', 'made_of', 'obj:plastic', NULL, 24, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_metal_detector', 'disjoint', 'obj:food650_fermentation_column', NULL, 25, 'kb', 'world:food/660', 'kb'),
  ('obj:food650_xray_inspector', 'disjoint', 'obj:food650_spiral_freezer', NULL, 26, 'kb', 'world:food/660', 'kb'),
  ('obj:machine', 'disjoint', 'obj:food', NULL, 27, 'kb', 'world:food/660', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:food650_aseptic_filler', 2, 'fact', 'fact', '', 'Асептический наполнитель подаёт продукт в упаковку без повторного загрязнения.', 'world:food/660'),
  ('obj:food650_metal_detector', 2, 'fact', 'fact', '', 'Металлоискатель проверяет продукт во время движения по линии.', 'world:food/660'),
  ('obj:food650_xray_inspector', 2, 'fact', 'fact', '', 'Рентгеновская контрольная установка выявляет плотные инородные включения.', 'world:food/660'),
  ('obj:food650_spiral_freezer', 2, 'fact', 'fact', '', 'Спиральный морозильник удерживает продукт на конвейере при замораживании.', 'world:food/660'),
  ('obj:food650_fermentation_column', 2, 'fact', 'fact', '', 'Ферментационная колонна поддерживает прохождение сырья через зону превращения.', 'world:food/660'),
  ('obj:food650_membrane_module', 2, 'fact', 'fact', '', 'Мембранный модуль пропускает одни компоненты потока и задерживает другие.', 'world:food/660'),
  ('obj:food650_high_shear_mixer', 2, 'fact', 'fact', '', 'Высокосдвиговый смеситель уменьшает размер диспергируемых капель.', 'world:food/660'),
  ('obj:food650_can_seamer', 2, 'fact', 'fact', '', 'Закаточная машина соединяет крышку с корпусом металлической банки.', 'world:food/660'),
  ('obj:food650_labeling_machine', 2, 'fact', 'fact', '', 'Этикетировочная машина наносит этикетку после наполнения упаковки.', 'world:food/660'),
  ('obj:food650_vacuum_evaporator', 2, 'fact', 'fact', '', 'Вакуумный выпарной аппарат снижает температуру кипения жидкости понижением давления.', 'world:food/660'),
  ('obj:food650_fluidized_freezer', 2, 'fact', 'fact', '', 'Псевдоожиженный морозильник перемещает частицы восходящим потоком холодного газа.', 'world:food/660'),
  ('obj:food650_plate_sterilizer', 2, 'fact', 'fact', '', 'Пластинчатый стерилизатор передаёт тепло продукту через пластины.', 'world:food/660'),
  ('obj:food650_air_knife_dryer', 2, 'fact', 'fact', '', 'Воздушноножовая сушилка сдувает влагу с поверхности продукта.', 'world:food/660'),
  ('obj:food650_inline_blender', 2, 'fact', 'fact', '', 'Поточный смеситель смешивает компоненты без остановки потока.', 'world:food/660'),
  ('obj:food650_cryogenic_tunnel_freezer', 2, 'fact', 'fact', '', 'Криогенный туннельный морозильник использует испарение хладагента для быстрого отвода тепла.', 'world:food/660'),
  ('obj:food650_film_sealer', 2, 'fact', 'fact', '', 'Плёночный запайщик нагревает плёнку в зоне соединения с упаковкой.', 'world:food/660'),
  ('obj:food650_tunnel_pasteurizer', 2, 'fact', 'fact', '', 'Туннельный пастеризатор обрабатывает продукт последовательно в нескольких температурных зонах.', 'world:food/660'),
  ('obj:food650_retort', 2, 'fact', 'fact', '', 'Реторт применяют для обработки герметично закрытых упаковок.', 'world:food/660');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:food650_tunnel_pasteurizer', 'world:food/660'),
  ('dom:technology.food', 'obj:food650_aseptic_filler', 'world:food/660'),
  ('dom:technology.food', 'obj:food650_metal_detector', 'world:food/660'),
  ('dom:technology.food', 'obj:food650_xray_inspector', 'world:food/660'),
  ('dom:technology.food', 'obj:food650_spiral_freezer', 'world:food/660'),
  ('dom:technology.food', 'obj:food650_fermentation_column', 'world:food/660'),
  ('dom:technology.food', 'obj:food650_membrane_module', 'world:food/660'),
  ('dom:technology.food', 'obj:food650_high_shear_mixer', 'world:food/660'),
  ('dom:technology.food', 'obj:food650_can_seamer', 'world:food/660'),
  ('dom:technology.food', 'obj:food650_labeling_machine', 'world:food/660'),
  ('dom:technology.food', 'obj:food650_vacuum_evaporator', 'world:food/660'),
  ('dom:technology.food', 'obj:food650_fluidized_freezer', 'world:food/660'),
  ('dom:technology.food', 'obj:food650_plate_sterilizer', 'world:food/660'),
  ('dom:technology.food', 'obj:food650_air_knife_dryer', 'world:food/660'),
  ('dom:technology.food', 'obj:food650_inline_blender', 'world:food/660'),
  ('dom:technology.food', 'obj:food650_retort', 'world:food/660'),
  ('dom:technology.food', 'obj:food650_cryogenic_tunnel_freezer', 'world:food/660'),
  ('dom:technology.food', 'obj:food650_film_sealer', 'world:food/660');
