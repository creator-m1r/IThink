-- Город, задача 1 (файл 10): устройство города — площадь, парк, сквер, остановка, район, многоквартирный дом,
-- подъезд, двор и детская площадка; связи с уже созданными понятиями (город, улица, мост, магазин, рынок,
-- почта, больница, вокзал, светофор, тротуар, перекрёсток). Метка строк — source = 'world:city/10'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия (статьи «Город», «Площадь», «Парк», «Сквер», «Район»,
-- «Жилой дом», «Двор»); СП 54.13330.2016 «Здания жилые многоквартирные».

DELETE FROM rita_domain WHERE source = 'world:city/10';
DELETE FROM rita_concept WHERE source = 'world:city/10';
DELETE FROM rita_relation WHERE source = 'world:city/10';
DELETE FROM rita_essence WHERE source = 'world:city/10';
DELETE FROM rita_domain_member WHERE source = 'world:city/10';

-- Узел области города в дереве. Нужен, чтобы понятия ветви принадлежали области dom:society.city;
-- руководителю перенести эту строку в каркас Rita/kb/world/00-domains.sql. Поле concept оставлено пустым:
-- с obj:city вопрос «Откуда появился город?» уходил в историю области города и терял событие ev:cities_appear.
REPLACE INTO rita_domain (id, parent, n, path, class, concept, source) VALUES
  ('dom:society.city', 'dom:society', 1, 'society/city', 'RitaDomain', NULL, 'world:city/10');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:city_square', 'object', 'площадь', 'городской', '', 'f', 'kb', 'world:city/10', 'kb', NULL),
  ('obj:park', 'object', 'парк', '', '', 'm', 'kb', 'world:city/10', 'kb', NULL),
  ('obj:public_garden', 'object', 'сквер', '', '', 'm', 'kb', 'world:city/10', 'kb', NULL),
  ('obj:bus_stop', 'object', 'остановка', '', '', 'f', 'kb', 'world:city/10', 'kb', NULL),
  ('obj:district', 'object', 'район', '', '', 'm', 'kb', 'world:city/10', 'kb', NULL),
  ('obj:apartment_building', 'object', 'дом', 'многоквартирный', '', 'm', 'kb', 'world:city/10', 'kb', NULL),
  ('obj:entrance', 'object', 'подъезд', '', '', 'm', 'kb', 'world:city/10', 'kb', NULL),
  ('obj:yard', 'object', 'двор', '', '', 'm', 'kb', 'world:city/10', 'kb', NULL),
  ('obj:playground', 'object', 'площадка', 'детский', '', 'f', 'kb', 'world:city/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:city_square', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:city/10', 'kb'),
  ('obj:park', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:city/10', 'kb'),
  ('obj:public_garden', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:city/10', 'kb'),
  ('obj:bus_stop', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:city/10', 'kb'),
  ('obj:district', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:city/10', 'kb'),
  ('obj:apartment_building', 'is_a', 'obj:house', NULL, 1, 'kb', 'world:city/10', 'kb'),
  ('obj:entrance', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:city/10', 'kb'),
  ('obj:yard', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:city/10', 'kb'),
  ('obj:playground', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:city/10', 'kb'),
  ('obj:city', 'has_part', 'obj:city_square', NULL, 3, 'kb', 'world:city/10', 'kb'),
  ('obj:city', 'has_part', 'obj:park', NULL, 4, 'kb', 'world:city/10', 'kb'),
  ('obj:city', 'has_part', 'obj:public_garden', NULL, 5, 'kb', 'world:city/10', 'kb'),
  ('obj:city', 'has_part', 'obj:bus_stop', NULL, 6, 'kb', 'world:city/10', 'kb'),
  ('obj:city', 'has_part', 'obj:district', NULL, 7, 'kb', 'world:city/10', 'kb'),
  ('obj:city', 'has_part', 'obj:apartment_building', NULL, 8, 'kb', 'world:city/10', 'kb'),
  ('obj:city', 'has_part', 'obj:yard', NULL, 9, 'kb', 'world:city/10', 'kb'),
  ('obj:city', 'has_part', 'obj:playground', NULL, 10, 'kb', 'world:city/10', 'kb'),
  ('obj:city', 'has_part', 'obj:bridge', NULL, 11, 'kb', 'world:city/10', 'kb'),
  ('obj:city', 'has_part', 'obj:shop', NULL, 12, 'kb', 'world:city/10', 'kb'),
  ('obj:city', 'has_part', 'obj:market', NULL, 13, 'kb', 'world:city/10', 'kb'),
  ('obj:city', 'has_part', 'obj:hospital', NULL, 14, 'kb', 'world:city/10', 'kb'),
  ('obj:city', 'has_part', 'obj:station', NULL, 15, 'kb', 'world:city/10', 'kb'),
  ('obj:city', 'has_part', 'obj:traffic_light', NULL, 16, 'kb', 'world:city/10', 'kb'),
  ('obj:city', 'has_part', 'obj:sidewalk', NULL, 17, 'kb', 'world:city/10', 'kb'),
  ('obj:city', 'has_part', 'obj:intersection', NULL, 18, 'kb', 'world:city/10', 'kb'),
  ('obj:district', 'part_of', 'obj:city', NULL, 2, 'kb', 'world:city/10', 'kb'),
  ('obj:district', 'has_part', 'obj:street', NULL, 1, 'kb', 'world:city/10', 'kb'),
  ('obj:apartment_building', 'has_part', 'obj:entrance', NULL, 1, 'kb', 'world:city/10', 'kb'),
  ('obj:entrance', 'part_of', 'obj:apartment_building', NULL, 1, 'kb', 'world:city/10', 'kb'),
  ('obj:park', 'has_part', 'obj:tree', NULL, 1, 'kb', 'world:city/10', 'kb'),
  ('obj:park', 'has_part', 'obj:grass', NULL, 2, 'kb', 'world:city/10', 'kb'),
  ('obj:public_garden', 'has_part', 'obj:tree', NULL, 1, 'kb', 'world:city/10', 'kb'),
  ('obj:city_square', 'used_for', 'act:move', NULL, 1, 'kb', 'world:city/10', 'kb'),
  ('obj:city_square', 'used_for', 'act:talk', NULL, 2, 'kb', 'world:city/10', 'kb'),
  ('obj:park', 'used_for', 'act:rest', NULL, 1, 'kb', 'world:city/10', 'kb'),
  ('obj:park', 'used_for', 'act:move', NULL, 2, 'kb', 'world:city/10', 'kb'),
  ('obj:public_garden', 'used_for', 'act:rest', NULL, 1, 'kb', 'world:city/10', 'kb'),
  ('obj:bus_stop', 'used_for', 'act:move', NULL, 1, 'kb', 'world:city/10', 'kb'),
  ('obj:apartment_building', 'used_for', 'act:live', NULL, 1, 'kb', 'world:city/10', 'kb'),
  ('obj:entrance', 'used_for', 'act:move', NULL, 1, 'kb', 'world:city/10', 'kb'),
  ('obj:yard', 'used_for', 'act:rest', NULL, 1, 'kb', 'world:city/10', 'kb'),
  ('obj:yard', 'used_for', 'act:live', NULL, 2, 'kb', 'world:city/10', 'kb'),
  ('obj:playground', 'used_for', 'act:move', NULL, 1, 'kb', 'world:city/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:city_square', 1, 'essential', 'is_a', 'obj:place', 'городская площадь — открытое место в городе, окружённое зданиями, где люди встречаются, гуляют и проводят праздники', 'world:city/10'),
  ('obj:city_square', 2, 'fact', 'fact', '', 'На городских площадях часто проходят ярмарки, концерты и встречи горожан.', 'world:city/10'),
  ('obj:park', 1, 'essential', 'is_a', 'obj:place', 'парк — озеленённая территория в городе или за городом, предназначенная для прогулок и отдыха', 'world:city/10'),
  ('obj:park', 2, 'fact', 'fact', '', 'В парках растут деревья и кустарники, проложены дорожки и стоят скамейки.', 'world:city/10'),
  ('obj:park', 3, 'fact', 'fact', '', 'Парки бывают городские, загородные и национальные.', 'world:city/10'),
  ('obj:public_garden', 1, 'essential', 'is_a', 'obj:place', 'сквер — небольшая озеленённая территория в населённом пункте для кратковременного отдыха', 'world:city/10'),
  ('obj:public_garden', 2, 'fact', 'fact', '', 'Скверы обычно разбивают на площадях, у улиц и у общественных зданий.', 'world:city/10'),
  ('obj:bus_stop', 1, 'essential', 'is_a', 'obj:place', 'остановка — место на маршруте общественного транспорта, где пассажиры садятся в транспорт и выходят из него', 'world:city/10'),
  ('obj:bus_stop', 2, 'fact', 'fact', '', 'На остановке обычно есть знак с номерами маршрутов и расписание движения.', 'world:city/10'),
  ('obj:district', 1, 'essential', 'is_a', 'obj:place', 'район — часть города, выделенная для управления, застройки или обслуживания жителей', 'world:city/10'),
  ('obj:district', 2, 'fact', 'fact', '', 'Город делят на районы, чтобы удобнее было управлять хозяйством и обслуживать жителей.', 'world:city/10'),
  ('obj:apartment_building', 1, 'essential', 'is_a', 'obj:house', 'многоквартирный дом — жилой дом, разделённый на отдельные квартиры для нескольких семей', 'world:city/10'),
  ('obj:apartment_building', 2, 'fact', 'fact', '', 'В многоквартирном доме есть общие лестницы, подъезды и инженерные сети.', 'world:city/10'),
  ('obj:apartment_building', 3, 'fact', 'fact', '', 'Квартиры в многоквартирном доме имеют отдельные входные двери из подъезда.', 'world:city/10'),
  ('obj:entrance', 1, 'essential', 'is_a', 'obj:building_part', 'подъезд — часть многоквартирного дома с входом и лестницей, через которую жильцы попадают в квартиры', 'world:city/10'),
  ('obj:entrance', 2, 'fact', 'fact', '', 'В подъезде обычно находятся лестница, лифт и почтовые ящики.', 'world:city/10'),
  ('obj:yard', 1, 'essential', 'is_a', 'obj:place', 'двор — участок земли у дома, где жильцы гуляют, играют и отдыхают', 'world:city/10'),
  ('obj:yard', 2, 'fact', 'fact', '', 'Во дворе жилого дома часто есть детская площадка, скамейки и зелёные насаждения.', 'world:city/10'),
  ('obj:playground', 1, 'essential', 'is_a', 'obj:place', 'детская площадка — оборудованное место во дворе или парке для игр детей', 'world:city/10'),
  ('obj:playground', 2, 'fact', 'fact', '', 'На детской площадке устанавливают качели, горки и песочницы.', 'world:city/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society.city', 'obj:city', 'world:city/10'),
  ('dom:society.city', 'obj:street', 'world:city/10'),
  ('dom:society.city', 'obj:city_square', 'world:city/10'),
  ('dom:society.city', 'obj:park', 'world:city/10'),
  ('dom:society.city', 'obj:public_garden', 'world:city/10'),
  ('dom:society.city', 'obj:bus_stop', 'world:city/10'),
  ('dom:society.city', 'obj:district', 'world:city/10'),
  ('dom:society.city', 'obj:apartment_building', 'world:city/10'),
  ('dom:society.city', 'obj:entrance', 'world:city/10'),
  ('dom:society.city', 'obj:yard', 'world:city/10'),
  ('dom:society.city', 'obj:playground', 'world:city/10'),
  ('dom:society.city', 'obj:bridge', 'world:city/10'),
  ('dom:society.city', 'obj:shop', 'world:city/10'),
  ('dom:society.city', 'obj:market', 'world:city/10'),
  ('dom:society.city', 'obj:post', 'world:city/10'),
  ('dom:society.city', 'obj:hospital', 'world:city/10'),
  ('dom:society.city', 'obj:station', 'world:city/10'),
  ('dom:society.city', 'obj:traffic_light', 'world:city/10'),
  ('dom:society.city', 'obj:sidewalk', 'world:city/10'),
  ('dom:society.city', 'obj:intersection', 'world:city/10');
