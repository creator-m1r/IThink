-- Город, задача 230: дополнительные виды города, городские части и приборы.

DELETE FROM rita_concept WHERE source = 'world:city/230';
DELETE FROM rita_relation WHERE source = 'world:city/230';
DELETE FROM rita_essence WHERE source = 'world:city/230';
DELETE FROM rita_domain_member WHERE source = 'world:city/230';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:satellite_city', 'object', 'город', 'город-спутник', '', 'm', 'kb', 'world:city/230', 'kb', NULL),
  ('obj:port_city', 'object', 'город', 'портовый', '', 'm', 'kb', 'world:city/230', 'kb', NULL),
  ('obj:resort_city', 'object', 'город', 'курортный', '', 'm', 'kb', 'world:city/230', 'kb', NULL),
  ('obj:university_city', 'object', 'город', 'университетский', '', 'm', 'kb', 'world:city/230', 'kb', NULL),
  ('obj:neighborhood', 'object', 'квартал', 'городской', '', 'm', 'kb', 'world:city/230', 'kb', NULL),
  ('obj:railway_station', 'object', 'станция', 'железнодорожный', '', 'f', 'kb', 'world:city/230', 'kb', NULL),
  ('obj:transit_hub', 'object', 'узел', 'транспортный', '', 'm', 'kb', 'world:city/230', 'kb', NULL),
  ('obj:bicycle_parking', 'object', 'стоянка', 'велосипедный', '', 'f', 'kb', 'world:city/230', 'kb', NULL),
  ('obj:urban_garden', 'object', 'сад', 'городской', '', 'm', 'kb', 'world:city/230', 'kb', NULL),
  ('obj:street_tree', 'object', 'дерево', 'уличный', '', 'n', 'kb', 'world:city/230', 'kb', NULL),
  ('obj:traffic_counter', 'object', 'счётчик', 'транспортный', '', 'm', 'kb', 'world:city/230', 'kb', NULL),
  ('obj:flood_shelter', 'object', 'убежище', 'противопаводковый', '', 'n', 'kb', 'world:city/230', 'kb', NULL),
  ('obj:district_heating_station', 'object', 'станция', 'тепловой районный', '', 'f', 'kb', 'world:city/230', 'kb', NULL),
  ('obj:city_bus_depot', 'object', 'депо', 'автобусный городской', '', 'n', 'kb', 'world:city/230', 'kb', NULL),
  ('obj:community_center', 'object', 'центр', 'общественный местный', '', 'm', 'kb', 'world:city/230', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:satellite_city', 'is_a', 'obj:city', NULL, 1, 'kb', 'world:city/230', 'kb'),
  ('obj:port_city', 'is_a', 'obj:city', NULL, 1, 'kb', 'world:city/230', 'kb'),
  ('obj:resort_city', 'is_a', 'obj:city', NULL, 1, 'kb', 'world:city/230', 'kb'),
  ('obj:university_city', 'is_a', 'obj:city', NULL, 1, 'kb', 'world:city/230', 'kb'),
  ('obj:neighborhood', 'is_a', 'obj:district', NULL, 1, 'kb', 'world:city/230', 'kb'),
  ('obj:railway_station', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:city/230', 'kb'),
  ('obj:transit_hub', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:city/230', 'kb'),
  ('obj:bicycle_parking', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:city/230', 'kb'),
  ('obj:urban_garden', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:city/230', 'kb'),
  ('obj:street_tree', 'is_a', 'obj:tree', NULL, 1, 'kb', 'world:city/230', 'kb'),
  ('obj:traffic_counter', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:city/230', 'kb'),
  ('obj:flood_shelter', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:city/230', 'kb'),
  ('obj:district_heating_station', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:city/230', 'kb'),
  ('obj:city_bus_depot', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:city/230', 'kb'),
  ('obj:community_center', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:city/230', 'kb'),
  ('obj:city', 'has_part', 'obj:neighborhood', NULL, 121, 'kb', 'world:city/230', 'kb'),
  ('obj:city', 'has_part', 'obj:railway_station', NULL, 122, 'kb', 'world:city/230', 'kb'),
  ('obj:city', 'has_part', 'obj:transit_hub', NULL, 123, 'kb', 'world:city/230', 'kb'),
  ('obj:city', 'has_part', 'obj:bicycle_parking', NULL, 124, 'kb', 'world:city/230', 'kb'),
  ('obj:city', 'has_part', 'obj:urban_garden', NULL, 125, 'kb', 'world:city/230', 'kb'),
  ('obj:city', 'has_part', 'obj:street_tree', NULL, 126, 'kb', 'world:city/230', 'kb'),
  ('obj:city', 'has_part', 'obj:traffic_counter', NULL, 127, 'kb', 'world:city/230', 'kb'),
  ('obj:city', 'has_part', 'obj:flood_shelter', NULL, 128, 'kb', 'world:city/230', 'kb'),
  ('obj:city', 'has_part', 'obj:district_heating_station', NULL, 129, 'kb', 'world:city/230', 'kb'),
  ('obj:city', 'has_part', 'obj:city_bus_depot', NULL, 130, 'kb', 'world:city/230', 'kb'),
  ('obj:city', 'has_part', 'obj:community_center', NULL, 131, 'kb', 'world:city/230', 'kb'),
  ('obj:railway_station', 'used_for', 'act:carry_people', NULL, 1, 'kb', 'world:city/230', 'kb'),
  ('obj:transit_hub', 'used_for', 'act:carry_people', NULL, 1, 'kb', 'world:city/230', 'kb'),
  ('obj:bicycle_parking', 'used_for', 'act:move', NULL, 1, 'kb', 'world:city/230', 'kb'),
  ('obj:urban_garden', 'used_for', 'act:rest', NULL, 1, 'kb', 'world:city/230', 'kb'),
  ('obj:traffic_counter', 'can', 'act:measure', NULL, 1, 'kb', 'world:city/230', 'kb'),
  ('obj:community_center', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:city/230', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:satellite_city', 1, 'essential', 'is_a', 'obj:city', 'город-спутник город — город, тесно связанный с более крупным соседним городом трудовыми поездками и инфраструктурой', 'world:city/230'),
  ('obj:port_city', 1, 'essential', 'is_a', 'obj:city', 'портовый город — город, в котором морской или речной порт играет важную роль в перевозках и хозяйстве', 'world:city/230'),
  ('obj:resort_city', 1, 'essential', 'is_a', 'obj:city', 'курортный город — город, где отдых и оздоровление посетителей являются важными видами деятельности', 'world:city/230'),
  ('obj:university_city', 1, 'essential', 'is_a', 'obj:city', 'университетский город — город, в котором университеты и студенческая жизнь заметно влияют на городскую деятельность', 'world:city/230'),
  ('obj:neighborhood', 1, 'essential', 'is_a', 'obj:district', 'городской квартал — часть района, ограниченная улицами или другими заметными границами', 'world:city/230'),
  ('obj:railway_station', 1, 'essential', 'is_a', 'obj:place', 'железнодорожная станция — место, где останавливаются поезда и обслуживаются пассажиры или грузы', 'world:city/230'),
  ('obj:transit_hub', 1, 'essential', 'is_a', 'obj:place', 'транспортный узел — место пересечения нескольких маршрутов или видов общественного транспорта', 'world:city/230'),
  ('obj:bicycle_parking', 1, 'essential', 'is_a', 'obj:place', 'велосипедная стоянка — оборудованное место для временного размещения велосипедов', 'world:city/230'),
  ('obj:urban_garden', 1, 'essential', 'is_a', 'obj:place', 'городской сад — озеленённое городское место для выращивания растений и отдыха людей', 'world:city/230'),
  ('obj:street_tree', 1, 'essential', 'is_a', 'obj:tree', 'уличное дерево — дерево, посаженное вдоль улицы или в другом общественном пространстве города', 'world:city/230'),
  ('obj:traffic_counter', 1, 'essential', 'is_a', 'obj:device', 'транспортный счётчик — прибор для подсчёта транспортных средств, проходящих через выбранное место', 'world:city/230'),
  ('obj:flood_shelter', 1, 'essential', 'is_a', 'obj:building', 'противопаводковое убежище — здание или помещение, предназначенное для временного укрытия людей при паводке', 'world:city/230'),
  ('obj:district_heating_station', 1, 'essential', 'is_a', 'obj:building', 'тепловая районная станция — сооружение, передающее тепло от источника в систему отопления района', 'world:city/230'),
  ('obj:city_bus_depot', 1, 'essential', 'is_a', 'obj:building', 'автобусное городское депо — территория и здания для хранения, обслуживания и выпуска городских автобусов', 'world:city/230'),
  ('obj:community_center', 1, 'essential', 'is_a', 'obj:building', 'общественный местный центр — здание для собраний, занятий и услуг жителей района', 'world:city/230');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:satellite_city', 2, 'fact', 'fact', '', 'Город-спутник обычно связан с крупным городом ежедневными поездками жителей.', 'world:city/230'),
  ('obj:port_city', 2, 'fact', 'fact', '', 'Портовый город имеет причалы и сооружения для обработки судов и грузов.', 'world:city/230'),
  ('obj:resort_city', 2, 'fact', 'fact', '', 'Курортный город принимает посетителей для отдыха и оздоровления.', 'world:city/230'),
  ('obj:university_city', 2, 'fact', 'fact', '', 'В университетском городе работают высшие учебные заведения и живёт много студентов.', 'world:city/230'),
  ('obj:neighborhood', 2, 'fact', 'fact', '', 'Городской квартал может включать жилые дома, дворы и местные улицы.', 'world:city/230'),
  ('obj:railway_station', 2, 'fact', 'fact', '', 'На железнодорожной станции пассажиры садятся в поезд и выходят из него.', 'world:city/230'),
  ('obj:transit_hub', 2, 'fact', 'fact', '', 'Транспортный узел позволяет пассажирам пересаживаться между маршрутами.', 'world:city/230'),
  ('obj:bicycle_parking', 2, 'fact', 'fact', '', 'Велосипедную стоянку оборудуют стойками или другими местами крепления.', 'world:city/230'),
  ('obj:urban_garden', 2, 'fact', 'fact', '', 'В городском саду растут деревья, кустарники или травянистые растения.', 'world:city/230'),
  ('obj:street_tree', 2, 'fact', 'fact', '', 'Уличные деревья создают тень и задерживают часть пыли.', 'world:city/230'),
  ('obj:traffic_counter', 2, 'fact', 'fact', '', 'Транспортный счётчик регистрирует число проезжающих транспортных средств.', 'world:city/230'),
  ('obj:flood_shelter', 2, 'fact', 'fact', '', 'Противопаводковое убежище размещают на безопасной высоте или защищают от воды.', 'world:city/230'),
  ('obj:district_heating_station', 2, 'fact', 'fact', '', 'Районная тепловая станция распределяет тепло по зданиям через тепловую сеть.', 'world:city/230'),
  ('obj:city_bus_depot', 2, 'fact', 'fact', '', 'В городском автобусном депо автобусы проходят осмотр и ремонт.', 'world:city/230'),
  ('obj:community_center', 2, 'fact', 'fact', '', 'В местном общественном центре проводят собрания, занятия и мероприятия жителей.', 'world:city/230');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society.city', 'obj:satellite_city', 'world:city/230'),
  ('dom:society.city', 'obj:port_city', 'world:city/230'),
  ('dom:society.city', 'obj:resort_city', 'world:city/230'),
  ('dom:society.city', 'obj:university_city', 'world:city/230'),
  ('dom:society.city', 'obj:neighborhood', 'world:city/230'),
  ('dom:society.city', 'obj:railway_station', 'world:city/230'),
  ('dom:society.city', 'obj:transit_hub', 'world:city/230'),
  ('dom:society.city', 'obj:bicycle_parking', 'world:city/230'),
  ('dom:society.city', 'obj:urban_garden', 'world:city/230'),
  ('dom:society.city', 'obj:street_tree', 'world:city/230'),
  ('dom:society.city', 'obj:traffic_counter', 'world:city/230'),
  ('dom:society.city', 'obj:flood_shelter', 'world:city/230'),
  ('dom:society.city', 'obj:district_heating_station', 'world:city/230'),
  ('dom:society.city', 'obj:city_bus_depot', 'world:city/230'),
  ('dom:society.city', 'obj:community_center', 'world:city/230');
