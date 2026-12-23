-- Город, задача 290: дополнительные виды и части городской среды.

DELETE FROM rita_concept WHERE source = 'world:city/290';
DELETE FROM rita_relation WHERE source = 'world:city/290';
DELETE FROM rita_essence WHERE source = 'world:city/290';
DELETE FROM rita_domain_member WHERE source = 'world:city/290';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:city_curb', 'object', 'бордюр', 'городской', '', 'm', 'kb', 'world:city/290', 'kb', NULL),
  ('obj:bus_lane', 'object', 'полоса', 'автобусный', '', 'f', 'kb', 'world:city/290', 'kb', NULL),
  ('obj:traffic_island', 'object', 'островок', 'направляющий', '', 'm', 'kb', 'world:city/290', 'kb', NULL),
  ('obj:street_median', 'object', 'полоса', 'разделительный', '', 'f', 'kb', 'world:city/290', 'kb', NULL),
  ('obj:tram_track', 'object', 'путь', 'трамвайный', '', 'm', 'kb', 'world:city/290', 'kb', NULL),
  ('obj:metro_line', 'object', 'линия', 'метрополитенный', '', 'f', 'kb', 'world:city/290', 'kb', NULL),
  ('obj:bike_share_station', 'object', 'станция', 'велосипедный', 'прокат:gen_sg', 'f', 'kb', 'world:city/290', 'kb', NULL),
  ('obj:city_charging_point', 'object', 'пункт', 'зарядный городской', '', 'm', 'kb', 'world:city/290', 'kb', NULL),
  ('obj:drainage_grate', 'object', 'решётка', 'водоотводный', '', 'f', 'kb', 'world:city/290', 'kb', NULL),
  ('obj:street_furniture', 'object', 'оборудование', 'уличный', '', 'n', 'kb', 'world:city/290', 'kb', NULL),
  ('obj:urban_green_roof', 'object', 'кровля', 'зелёный городской', '', 'f', 'kb', 'world:city/290', 'kb', NULL),
  ('obj:urban_village', 'object', 'поселение', 'городской', '', 'n', 'kb', 'world:city/290', 'kb', NULL),
  ('obj:airport_district', 'object', 'район', 'аэропортовый', '', 'm', 'kb', 'world:city/290', 'kb', NULL),
  ('obj:transit_platform', 'object', 'платформа', 'транспортный', '', 'f', 'kb', 'world:city/290', 'kb', NULL),
  ('obj:traffic_calming', 'object', 'успокоение', 'транспортный', '', 'n', 'kb', 'world:city/290', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:city_curb', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:city/290', 'kb'),
  ('obj:bus_lane', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:city/290', 'kb'),
  ('obj:traffic_island', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:city/290', 'kb'),
  ('obj:street_median', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:city/290', 'kb'),
  ('obj:tram_track', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:city/290', 'kb'),
  ('obj:metro_line', 'is_a', 'obj:network', NULL, 1, 'kb', 'world:city/290', 'kb'),
  ('obj:bike_share_station', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:city/290', 'kb'),
  ('obj:city_charging_point', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:city/290', 'kb'),
  ('obj:drainage_grate', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:city/290', 'kb'),
  ('obj:street_furniture', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:city/290', 'kb'),
  ('obj:urban_green_roof', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:city/290', 'kb'),
  ('obj:urban_village', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:city/290', 'kb'),
  ('obj:airport_district', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:city/290', 'kb'),
  ('obj:transit_platform', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:city/290', 'kb'),
  ('obj:traffic_calming', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:city/290', 'kb'),
  ('obj:city', 'has_part', 'obj:city_curb', NULL, 121, 'kb', 'world:city/290', 'kb'),
  ('obj:city', 'has_part', 'obj:bus_lane', NULL, 122, 'kb', 'world:city/290', 'kb'),
  ('obj:city', 'has_part', 'obj:traffic_island', NULL, 123, 'kb', 'world:city/290', 'kb'),
  ('obj:city', 'has_part', 'obj:street_median', NULL, 124, 'kb', 'world:city/290', 'kb'),
  ('obj:city', 'has_part', 'obj:tram_track', NULL, 125, 'kb', 'world:city/290', 'kb'),
  ('obj:city', 'has_part', 'obj:metro_line', NULL, 126, 'kb', 'world:city/290', 'kb'),
  ('obj:city', 'has_part', 'obj:bike_share_station', NULL, 127, 'kb', 'world:city/290', 'kb'),
  ('obj:city', 'has_part', 'obj:city_charging_point', NULL, 128, 'kb', 'world:city/290', 'kb'),
  ('obj:city', 'has_part', 'obj:drainage_grate', NULL, 129, 'kb', 'world:city/290', 'kb'),
  ('obj:city', 'has_part', 'obj:street_furniture', NULL, 130, 'kb', 'world:city/290', 'kb'),
  ('obj:city', 'has_part', 'obj:urban_green_roof', NULL, 131, 'kb', 'world:city/290', 'kb'),
  ('obj:city', 'has_part', 'obj:urban_village', NULL, 132, 'kb', 'world:city/290', 'kb'),
  ('obj:city', 'has_part', 'obj:airport_district', NULL, 133, 'kb', 'world:city/290', 'kb'),
  ('obj:city', 'has_part', 'obj:transit_platform', NULL, 134, 'kb', 'world:city/290', 'kb'),
  ('obj:bus_lane', 'used_for', 'act:move', NULL, 1, 'kb', 'world:city/290', 'kb'),
  ('obj:tram_track', 'used_for', 'act:move', NULL, 1, 'kb', 'world:city/290', 'kb'),
  ('obj:bike_share_station', 'used_for', 'act:move', NULL, 1, 'kb', 'world:city/290', 'kb'),
  ('obj:city_charging_point', 'used_for', 'act:work', NULL, 1, 'kb', 'world:city/290', 'kb'),
  ('obj:traffic_calming', 'used_for', 'act:move', NULL, 1, 'kb', 'world:city/290', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:city_curb', 1, 'essential', 'is_a', 'obj:building_part', 'городской бордюр — край дорожного покрытия, отделяющий проезжую часть от тротуара или другой территории', 'world:city/290'),
  ('obj:bus_lane', 1, 'essential', 'is_a', 'obj:building_part', 'автобусная полоса — часть дороги, предназначенная преимущественно для движения автобусов', 'world:city/290'),
  ('obj:traffic_island', 1, 'essential', 'is_a', 'obj:building_part', 'направляющий островок — приподнятая или обозначенная часть дороги, разделяющая потоки движения', 'world:city/290'),
  ('obj:street_median', 1, 'essential', 'is_a', 'obj:building_part', 'разделительная полоса — часть дороги, отделяющая встречные направления движения', 'world:city/290'),
  ('obj:tram_track', 1, 'essential', 'is_a', 'obj:building_part', 'трамвайный путь — путь с рельсами, по которому движется трамвай', 'world:city/290'),
  ('obj:metro_line', 1, 'essential', 'is_a', 'obj:network', 'метрополитенная линия — связанная система станций и путей одного направления метрополитена', 'world:city/290'),
  ('obj:bike_share_station', 1, 'essential', 'is_a', 'obj:place', 'велосипедная станция проката — место, где велосипеды берут напрокат и возвращают после поездки', 'world:city/290'),
  ('obj:city_charging_point', 1, 'essential', 'is_a', 'obj:device', 'зарядный городской пункт — устройство в городской среде для передачи электрической энергии аккумулятору транспортного средства', 'world:city/290'),
  ('obj:drainage_grate', 1, 'essential', 'is_a', 'obj:building_part', 'водоотводная решётка — решётчатая часть водоотвода, через которую поверхностная вода поступает в канал', 'world:city/290'),
  ('obj:street_furniture', 1, 'essential', 'is_a', 'obj:artifact', 'уличное оборудование — предметы городской среды для удобства, безопасности и отдыха людей', 'world:city/290'),
  ('obj:urban_green_roof', 1, 'essential', 'is_a', 'obj:building_part', 'зелёная городская кровля — покрытие здания с растительным слоем и условиями для его роста', 'world:city/290'),
  ('obj:urban_village', 1, 'essential', 'is_a', 'obj:place', 'городское поселение — населённый пункт с постоянными жителями и городской застройкой', 'world:city/290'),
  ('obj:airport_district', 1, 'essential', 'is_a', 'obj:place', 'аэропортовый район — часть городской территории, связанная с размещением и обслуживанием аэропорта', 'world:city/290'),
  ('obj:transit_platform', 1, 'essential', 'is_a', 'obj:building_part', 'транспортная платформа — приподнятая площадка для посадки пассажиров в транспорт и выхода из него', 'world:city/290'),
  ('obj:traffic_calming', 1, 'essential', 'is_a', 'obj:activity', 'транспортное успокоение — деятельность по снижению скорости и опасности движения на улице', 'world:city/290');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:bus_lane', 2, 'fact', 'fact', '', 'Автобусную полосу обозначают дорожными знаками и разметкой.', 'world:city/290'),
  ('obj:traffic_island', 2, 'fact', 'fact', '', 'Направляющий островок разделяет или направляет потоки транспорта.', 'world:city/290'),
  ('obj:tram_track', 2, 'fact', 'fact', '', 'Трамвайный путь может проходить по улице или отдельно от проезжей части.', 'world:city/290'),
  ('obj:bike_share_station', 2, 'fact', 'fact', '', 'Велосипедная станция проката входит в систему городского транспорта.', 'world:city/290'),
  ('obj:city_charging_point', 2, 'fact', 'fact', '', 'Городской зарядный пункт подключают к электрической сети.', 'world:city/290'),
  ('obj:drainage_grate', 2, 'fact', 'fact', '', 'Водоотводная решётка задерживает крупный мусор и пропускает воду.', 'world:city/290'),
  ('obj:urban_green_roof', 2, 'fact', 'fact', '', 'Зелёная городская кровля уменьшает нагрев поверхности здания.', 'world:city/290'),
  ('obj:transit_platform', 2, 'fact', 'fact', '', 'Транспортная платформа отделяет пассажиров от движущегося транспорта.', 'world:city/290'),
  ('obj:traffic_calming', 2, 'fact', 'fact', '', 'Транспортное успокоение применяют на улицах с высокой опасностью движения.', 'world:city/290');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society.city', 'obj:city_curb', 'world:city/290'),
  ('dom:society.city', 'obj:bus_lane', 'world:city/290'),
  ('dom:society.city', 'obj:traffic_island', 'world:city/290'),
  ('dom:society.city', 'obj:street_median', 'world:city/290'),
  ('dom:society.city', 'obj:tram_track', 'world:city/290'),
  ('dom:society.city', 'obj:metro_line', 'world:city/290'),
  ('dom:society.city', 'obj:bike_share_station', 'world:city/290'),
  ('dom:society.city', 'obj:city_charging_point', 'world:city/290'),
  ('dom:society.city', 'obj:drainage_grate', 'world:city/290'),
  ('dom:society.city', 'obj:street_furniture', 'world:city/290'),
  ('dom:society.city', 'obj:urban_green_roof', 'world:city/290'),
  ('dom:society.city', 'obj:urban_village', 'world:city/290'),
  ('dom:society.city', 'obj:airport_district', 'world:city/290'),
  ('dom:society.city', 'obj:transit_platform', 'world:city/290'),
  ('dom:society.city', 'obj:traffic_calming', 'world:city/290');
