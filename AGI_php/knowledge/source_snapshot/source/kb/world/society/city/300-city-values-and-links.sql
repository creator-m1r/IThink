-- Город, задача 300: дополнительные значения и связи существующих понятий.
DELETE FROM rita_relation WHERE source = 'world:city/300';
DELETE FROM rita_essence WHERE source = 'world:city/300';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:urban_economy', 'has_part', 'obj:public_market', NULL, 1, 'kb', 'world:city/300', 'kb'),
  ('obj:urban_economy', 'has_part', 'obj:city_service', NULL, 2, 'kb', 'world:city/300', 'kb'),
  ('obj:city_region', 'has_part', 'obj:city', NULL, 1, 'kb', 'world:city/300', 'kb'),
  ('obj:city_region', 'has_part', 'obj:suburb', NULL, 2, 'kb', 'world:city/300', 'kb'),
  ('obj:neighborhood_association', 'has_part', 'obj:city_resident', NULL, 1, 'kb', 'world:city/300', 'kb'),
  ('obj:suburb', 'has_part', 'obj:residential_area', NULL, 3, 'kb', 'world:city/300', 'kb'),
  ('obj:city_center', 'has_part', 'obj:city_hall', NULL, 1, 'kb', 'world:city/300', 'kb'),
  ('obj:business_district', 'has_part', 'obj:city_library', NULL, 2, 'kb', 'world:city/300', 'kb'),
  ('obj:embankment', 'has_part', 'obj:street_lamp', NULL, 1, 'kb', 'world:city/300', 'kb'),
  ('obj:avenue', 'has_part', 'obj:traffic_light', NULL, 1, 'kb', 'world:city/300', 'kb'),
  ('obj:capital_city', 'has_part', 'obj:city_hall', NULL, 2, 'kb', 'world:city/300', 'kb'),
  ('obj:city_center', 'used_for', 'act:work', NULL, 2, 'kb', 'world:city/300', 'kb'),
  ('obj:business_district', 'used_for', 'act:work', NULL, 1, 'kb', 'world:city/300', 'kb'),
  ('obj:embankment', 'used_for', 'act:rest', NULL, 2, 'kb', 'world:city/300', 'kb'),
  ('obj:avenue', 'used_for', 'act:move', NULL, 2, 'kb', 'world:city/300', 'kb'),
  ('obj:pedestrian_zone', 'disjoint', 'obj:traffic_jam', NULL, 2, 'kb', 'world:city/300', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:urban_economy', 4, 'fact', 'fact', '', 'Городская экономика включает производство, торговлю, услуги и занятость.', 'world:city/300'),
  ('obj:city_region', 4, 'fact', 'fact', '', 'Городской регион объединяет город, пригороды и связанные с ними населённые пункты.', 'world:city/300'),
  ('obj:neighborhood_association', 4, 'fact', 'fact', '', 'Соседское объединение представляет общие интересы жителей своей территории.', 'world:city/300'),
  ('obj:suburb', 3, 'fact', 'fact', '', 'Пригород связан с городом ежедневными поездками жителей.', 'world:city/300'),
  ('obj:city_center', 3, 'fact', 'fact', '', 'В городском центре сосредоточены учреждения, торговля и транспорт.', 'world:city/300'),
  ('obj:business_district', 3, 'fact', 'fact', '', 'Деловой район имеет высокую концентрацию офисов и деловых услуг.', 'world:city/300'),
  ('obj:embankment', 3, 'fact', 'fact', '', 'Набережная проходит вдоль берега водоёма.', 'world:city/300'),
  ('obj:avenue', 3, 'fact', 'fact', '', 'Проспект обычно шире обычной городской улицы и связывает районы.', 'world:city/300'),
  ('obj:capital_city', 3, 'fact', 'fact', '', 'В столице размещаются центральные органы власти государства.', 'world:city/300'),
  ('obj:megacity', 3, 'fact', 'fact', '', 'Мегаполис связан с соседними городами общей транспортной системой.', 'world:city/300'),
  ('obj:urban_planning', 3, 'fact', 'fact', '', 'Городское планирование определяет размещение зданий, дорог и инженерных сетей.', 'world:city/300'),
  ('obj:urban_poverty', 4, 'fact', 'fact', '', 'Городская бедность может ограничивать доступ жителей к жилью и городским услугам.', 'world:city/300');
