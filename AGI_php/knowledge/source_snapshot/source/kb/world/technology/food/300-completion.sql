-- Дополнение значений и связей для пищевого технологического оборудования.
-- Метка строк — source = 'world:food/300'.

DELETE FROM rita_relation WHERE source = 'world:food/300';
DELETE FROM rita_essence WHERE source = 'world:food/300';
DELETE FROM rita_domain_member WHERE source = 'world:food/300';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_spray_drying', 'has_part', 'obj:food_nozzle', 1, 1, 'kb', 'world:food/300', 'kb'),
  ('obj:food_fluidized_bed_drying', 'has_part', 'obj:food_sensor', 1, 2, 'kb', 'world:food/300', 'kb'),
  ('obj:food_plate_heat_exchanger', 'has_quality', 'obj:temperature', NULL, 3, 'kb', 'world:food/300', 'kb'),
  ('obj:food_scraped_surface_exchanger', 'has_quality', 'obj:temperature', NULL, 4, 'kb', 'world:food/300', 'kb'),
  ('obj:food_aseptic_filling', 'can', 'act:process', NULL, 5, 'kb', 'world:food/300', 'kb'),
  ('obj:food_clean_in_place', 'can', 'act:process', NULL, 6, 'kb', 'world:food/300', 'kb'),
  ('obj:food_pulsed_light', 'has_quality', 'obj:temperature', NULL, 7, 'kb', 'world:food/300', 'kb'),
  ('obj:food_radio_frequency_heating', 'has_quality', 'obj:temperature', NULL, 8, 'kb', 'world:food/300', 'kb'),
  ('obj:food_steam_injection', 'has_quality', 'obj:temperature', NULL, 9, 'kb', 'world:food/300', 'kb'),
  ('obj:food_crystallizer', 'has_quality', 'obj:temperature', NULL, 10, 'kb', 'world:food/300', 'kb'),
  ('obj:food_decanter', 'has_part', 'obj:food_sensor', 1, 11, 'kb', 'world:food/300', 'kb'),
  ('obj:food_membrane_bioreactor', 'has_part', 'obj:food_sensor', 1, 12, 'kb', 'world:food/300', 'kb'),
  ('obj:food_retort_pouch', 'disjoint', 'obj:food_process', NULL, 13, 'kb', 'world:food/300', 'kb'),
  ('obj:food_modified_atmosphere_packaging', 'disjoint', 'obj:food_process', NULL, 14, 'kb', 'world:food/300', 'kb'),
  ('obj:food_spray_drying', 'has_quality', 'obj:temperature', NULL, 15, 'kb', 'world:food/300', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:food_retort', 3, 'fact', 'fact', '', 'Ретортная обработка сочетает нагрев продукта с повышенным давлением в герметичной камере.', 'world:food/300'),
  ('obj:food_spray_drying', 3, 'fact', 'fact', '', 'Распылительная сушка превращает жидкий продукт в сухие частицы в потоке горячего газа.', 'world:food/300'),
  ('obj:food_fluidized_bed_drying', 3, 'fact', 'fact', '', 'Псевдоожиженная сушка сушит частицы при их перемешивании восходящим потоком газа.', 'world:food/300'),
  ('obj:food_plate_heat_exchanger', 3, 'fact', 'fact', '', 'Пластинчатый теплообменник передаёт тепло через разделяющие продукт пластины.', 'world:food/300'),
  ('obj:food_scraped_surface_exchanger', 3, 'fact', 'fact', '', 'Скребковый теплообменник подходит для вязкого продукта, который может отлагаться на поверхности.', 'world:food/300'),
  ('obj:food_aseptic_filling', 3, 'fact', 'fact', '', 'Асептическое наполнение предотвращает повторное загрязнение стерильного продукта при фасовании.', 'world:food/300'),
  ('obj:food_clean_in_place', 3, 'fact', 'fact', '', 'Безразборная мойка очищает внутренние поверхности оборудования без его разборки.', 'world:food/300'),
  ('obj:food_retort_pouch', 3, 'fact', 'fact', '', 'Ретортный пакет сохраняет герметичность при нагревании и воздействии давления.', 'world:food/300'),
  ('obj:food_modified_atmosphere_packaging', 3, 'fact', 'fact', '', 'Газомодифицированная упаковка изменяет газовую среду вокруг продукта.', 'world:food/300'),
  ('obj:food_pulsed_light', 3, 'fact', 'fact', '', 'Импульсный свет снижает количество микроорганизмов на освещённой поверхности продукта.', 'world:food/300'),
  ('obj:food_radio_frequency_heating', 3, 'fact', 'fact', '', 'Радиочастотный нагрев передаёт энергию продукту переменным электромагнитным полем.', 'world:food/300'),
  ('obj:food_steam_injection', 3, 'fact', 'fact', '', 'Впрыск пара быстро нагревает продукт за счёт конденсации пара.', 'world:food/300'),
  ('obj:food_crystallizer', 3, 'fact', 'fact', '', 'Кристаллизатор создаёт условия для образования и роста кристаллов.', 'world:food/300'),
  ('obj:food_decanter', 3, 'fact', 'fact', '', 'Декантер непрерывно разделяет смесь и выводит осадок из потока.', 'world:food/300'),
  ('obj:food_membrane_bioreactor', 3, 'fact', 'fact', '', 'Мембранный биореактор одновременно выполняет биологическое превращение и мембранное разделение.', 'world:food/300');
