-- Город, задача 240: дополнительные значения и связи для существующих городских понятий.

DELETE FROM rita_relation WHERE source = 'world:city/240';
DELETE FROM rita_essence WHERE source = 'world:city/240';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:city_square', 'has_part', 'obj:tree', NULL, 1, 'kb', 'world:city/240', 'kb'),
  ('obj:bus_stop', 'has_part', 'obj:traffic_sign', NULL, 2, 'kb', 'world:city/240', 'kb'),
  ('obj:bus_stop', 'used_for', 'act:carry_people', NULL, 2, 'kb', 'world:city/240', 'kb'),
  ('obj:district', 'has_part', 'obj:apartment_building', NULL, 4, 'kb', 'world:city/240', 'kb'),
  ('obj:apartment_building', 'has_part', 'obj:yard', NULL, 2, 'kb', 'world:city/240', 'kb'),
  ('obj:yard', 'has_part', 'obj:playground', NULL, 3, 'kb', 'world:city/240', 'kb'),
  ('obj:playground', 'used_for', 'act:rest', NULL, 2, 'kb', 'world:city/240', 'kb'),
  ('obj:city_theatre', 'used_for', 'act:rest', NULL, 2, 'kb', 'world:city/240', 'kb'),
  ('obj:city_stadium', 'used_for', 'act:move', NULL, 2, 'kb', 'world:city/240', 'kb'),
  ('obj:public_market', 'used_for', 'act:work', NULL, 2, 'kb', 'world:city/240', 'kb'),
  ('obj:city_square', 'disjoint', 'obj:traffic_jam', NULL, 1, 'kb', 'world:city/240', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:city_square', 4, 'fact', 'fact', '', 'Городская площадь обычно соединена с несколькими улицами и пешеходными путями.', 'world:city/240'),
  ('obj:park', 4, 'fact', 'fact', '', 'В городском парке дорожки разделяют участки для прогулок и озеленённые участки.', 'world:city/240'),
  ('obj:public_garden', 3, 'fact', 'fact', '', 'Сквер занимает небольшую озеленённую территорию среди городской застройки.', 'world:city/240'),
  ('obj:bus_stop', 3, 'fact', 'fact', '', 'На остановке пассажиры ожидают общественный транспорт до его прибытия.', 'world:city/240'),
  ('obj:district', 3, 'fact', 'fact', '', 'Район объединяет несколько кварталов и обслуживается городскими службами.', 'world:city/240'),
  ('obj:apartment_building', 4, 'fact', 'fact', '', 'Многоквартирный дом имеет общие помещения и инженерные системы для нескольких квартир.', 'world:city/240'),
  ('obj:entrance', 3, 'fact', 'fact', '', 'Подъезд связывает вход в многоквартирный дом с его квартирами и общими лестницами.', 'world:city/240'),
  ('obj:yard', 3, 'fact', 'fact', '', 'Двор может быть частью территории, прилегающей к одному или нескольким жилым домам.', 'world:city/240'),
  ('obj:playground', 3, 'fact', 'fact', '', 'Детскую площадку отделяют от проезжей части для безопасности играющих детей.', 'world:city/240'),
  ('obj:city_library', 3, 'fact', 'fact', '', 'Городская библиотека предоставляет книги и другие материалы для чтения и обучения.', 'world:city/240'),
  ('obj:city_theatre', 3, 'fact', 'fact', '', 'Городской театр показывает спектакли перед зрителями.', 'world:city/240'),
  ('obj:city_stadium', 3, 'fact', 'fact', '', 'Городской стадион включает поле или площадку для спортивных занятий и места для зрителей.', 'world:city/240'),
  ('obj:public_market', 3, 'fact', 'fact', '', 'На городском рынке продавцы размещают товары в торговых местах.', 'world:city/240'),
  ('obj:city_hall', 3, 'fact', 'fact', '', 'Мэрия размещает органы местного управления и помещения для работы городских служб.', 'world:city/240'),
  ('obj:metro_station', 3, 'fact', 'fact', '', 'На станции метро пассажиры входят в поезд и выходят из него на платформе.', 'world:city/240');
