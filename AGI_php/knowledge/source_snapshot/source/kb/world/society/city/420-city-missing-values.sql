-- Город, задача 420: значения и связи для понятий без полного описания.
DELETE FROM rita_relation WHERE source = 'world:city/420';
DELETE FROM rita_essence WHERE source = 'world:city/420';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:street_furniture', 'has_part', 'obj:bench', NULL, 1, 'kb', 'world:city/420', 'kb'),
  ('obj:street_furniture', 'has_part', 'obj:street_lamp', NULL, 2, 'kb', 'world:city/420', 'kb'),
  ('obj:street_furniture', 'used_for', 'act:rest', NULL, 1, 'kb', 'world:city/420', 'kb'),
  ('obj:street_furniture', 'used_for', 'act:move', NULL, 2, 'kb', 'world:city/420', 'kb'),
  ('obj:urban_village', 'has_part', 'obj:street', NULL, 1, 'kb', 'world:city/420', 'kb'),
  ('obj:urban_village', 'has_part', 'obj:house', NULL, 2, 'kb', 'world:city/420', 'kb'),
  ('obj:urban_village', 'used_for', 'act:live', NULL, 1, 'kb', 'world:city/420', 'kb'),
  ('obj:airport_district', 'has_part', 'obj:station', NULL, 1, 'kb', 'world:city/420', 'kb'),
  ('obj:airport_district', 'has_part', 'obj:road', NULL, 2, 'kb', 'world:city/420', 'kb'),
  ('obj:airport_district', 'used_for', 'act:move', NULL, 1, 'kb', 'world:city/420', 'kb'),
  ('obj:metro_line', 'has_part', 'obj:metro_station', NULL, 1, 'kb', 'world:city/420', 'kb'),
  ('obj:metro_line', 'used_for', 'act:move', NULL, 1, 'kb', 'world:city/420', 'kb'),
  ('obj:city_curb', 'part_of', 'obj:road', NULL, 1, 'kb', 'world:city/420', 'kb'),
  ('obj:city_curb', 'used_for', 'act:move', NULL, 1, 'kb', 'world:city/420', 'kb'),
  ('obj:street_median', 'part_of', 'obj:road', NULL, 1, 'kb', 'world:city/420', 'kb'),
  ('obj:street_median', 'used_for', 'act:move', NULL, 1, 'kb', 'world:city/420', 'kb'),
  ('obj:commuter', 'used_for', 'act:move', NULL, 1, 'kb', 'world:city/420', 'kb'),
  ('obj:civic_participation', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:city/420', 'kb'),
  ('obj:neighborhood_association', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:city/420', 'kb'),
  ('obj:urban_migration', 'used_for', 'act:move', NULL, 1, 'kb', 'world:city/420', 'kb'),
  ('obj:public_consultation', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:city/420', 'kb'),
  ('obj:city_region', 'has_part', 'obj:district', NULL, 1, 'kb', 'world:city/420', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:street_furniture', 2, 'fact', 'fact', '', 'Уличное оборудование размещают вдоль улиц, в парках и на площадях.', 'world:city/420'),
  ('obj:urban_village', 2, 'fact', 'fact', '', 'Городское поселение имеет жилую застройку и постоянное население.', 'world:city/420'),
  ('obj:airport_district', 2, 'fact', 'fact', '', 'Аэропортовый район обслуживает транспортные и хозяйственные связи аэропорта с городом.', 'world:city/420'),
  ('obj:metro_line', 2, 'fact', 'fact', '', 'Метрополитенная линия соединяет станции путями движения поездов.', 'world:city/420'),
  ('obj:city_curb', 2, 'fact', 'fact', '', 'Городской бордюр отделяет край проезжей части от тротуара.', 'world:city/420'),
  ('obj:street_median', 2, 'fact', 'fact', '', 'Разделительная полоса отделяет встречные направления движения.', 'world:city/420'),
  ('obj:commuter', 4, 'fact', 'fact', '', 'Маятниковый мигрант совершает регулярные поездки между местом жительства и местом работы или учёбы.', 'world:city/420'),
  ('obj:civic_participation', 4, 'fact', 'fact', '', 'Гражданское участие может происходить через собрания и общественные обсуждения.', 'world:city/420'),
  ('obj:urban_migration', 4, 'fact', 'fact', '', 'Городская миграция изменяет численность и состав населения города.', 'world:city/420'),
  ('obj:public_consultation', 4, 'fact', 'fact', '', 'Общественная консультация позволяет собрать мнения людей до принятия решения.', 'world:city/420');
