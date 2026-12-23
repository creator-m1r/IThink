-- Город, задача 580: дополнительные понятия городской среды и управления.

DELETE FROM rita_concept WHERE source = 'world:city/580';
DELETE FROM rita_relation WHERE source = 'world:city/580';
DELETE FROM rita_essence WHERE source = 'world:city/580';
DELETE FROM rita_domain_member WHERE source = 'world:city/580';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:metropolitan_area', 'object', 'территория', 'городской', 'агломерация:gen_sg', 'f', 'kb', 'world:city/580', 'kb', NULL),
  ('obj:municipal_service', 'object', 'служба', 'муниципальный', '', 'f', 'kb', 'world:city/580', 'kb', NULL),
  ('obj:civic_center', 'object', 'центр', 'общественный городской', '', 'm', 'kb', 'world:city/580', 'kb', NULL),
  ('obj:zoning_district', 'object', 'район', 'зонировочный', '', 'm', 'kb', 'world:city/580', 'kb', NULL),
  ('obj:housing_affordability', 'object', 'доступность', 'жилищный', 'жильё:gen_sg', 'f', 'kb', 'world:city/580', 'kb', NULL),
  ('obj:brownfield', 'object', 'участок', 'заброшенный', '', 'm', 'kb', 'world:city/580', 'kb', NULL),
  ('obj:greenway', 'object', 'маршрут', 'зелёный', '', 'm', 'kb', 'world:city/580', 'kb', NULL),
  ('obj:public_housing', 'object', 'жильё', 'социальный', '', 'n', 'kb', 'world:city/580', 'kb', NULL),
  ('obj:urban_boundary', 'object', 'граница', 'городской', '', 'f', 'kb', 'world:city/580', 'kb', NULL),
  ('obj:urban_noise', 'object', 'шум', 'городской', '', 'm', 'kb', 'world:city/580', 'kb', NULL),
  ('obj:city_region_plan', 'object', 'план', 'региональный городской', '', 'm', 'kb', 'world:city/580', 'kb', NULL),
  ('obj:housing_shortage', 'object', 'дефицит', 'жилищный', 'жильё:gen_sg', 'm', 'kb', 'world:city/580', 'kb', NULL),
  ('obj:city_archive', 'object', 'архив', 'городской', '', 'm', 'kb', 'world:city/580', 'kb', NULL),
  ('obj:urban_corridor', 'object', 'коридор', 'городской', '', 'm', 'kb', 'world:city/580', 'kb', NULL),
  ('obj:neighborhood_council', 'object', 'совет', 'районный', '', 'm', 'kb', 'world:city/580', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:metropolitan_area', 'is_a', 'obj:urban_agglomeration', NULL, 1, 'kb', 'world:city/580', 'kb'),
  ('obj:municipal_service', 'is_a', 'obj:city_service', NULL, 1, 'kb', 'world:city/580', 'kb'),
  ('obj:civic_center', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:city/580', 'kb'),
  ('obj:zoning_district', 'is_a', 'obj:district', NULL, 1, 'kb', 'world:city/580', 'kb'),
  ('obj:housing_affordability', 'is_a', 'obj:quality', NULL, 1, 'kb', 'world:city/580', 'kb'),
  ('obj:brownfield', 'is_a', 'obj:land_plot', NULL, 1, 'kb', 'world:city/580', 'kb'),
  ('obj:greenway', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:city/580', 'kb'),
  ('obj:public_housing', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:city/580', 'kb'),
  ('obj:urban_boundary', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:city/580', 'kb'),
  ('obj:urban_noise', 'is_a', 'obj:noise', NULL, 1, 'kb', 'world:city/580', 'kb'),
  ('obj:city_region_plan', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:city/580', 'kb'),
  ('obj:housing_shortage', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:city/580', 'kb'),
  ('obj:city_archive', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:city/580', 'kb'),
  ('obj:urban_corridor', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:city/580', 'kb'),
  ('obj:neighborhood_council', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:city/580', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:metropolitan_area', 1, 'essential', 'is_a', 'obj:urban_agglomeration', 'Городская территория агломерации — городская агломерация и окружающие поселения, связанные ежедневными поездками и общими службами.', 'world:city/580'),
  ('obj:metropolitan_area', 2, 'fact', 'fact', '', 'Метрополитенская территория может включать несколько муниципалитетов.', 'world:city/580'),
  ('obj:metropolitan_area', 3, 'fact', 'fact', '', 'Связи транспорта и рынка труда объединяют метрополитенскую территорию.', 'world:city/580'),
  ('obj:municipal_service', 1, 'essential', 'is_a', 'obj:city_service', 'Муниципальная служба — городская служба, которую организует или контролирует орган местного управления.', 'world:city/580'),
  ('obj:municipal_service', 2, 'fact', 'fact', '', 'Муниципальная служба обеспечивает жителей установленными общественными услугами.', 'world:city/580'),
  ('obj:municipal_service', 3, 'fact', 'fact', '', 'Работа муниципальной службы финансируется из бюджета и других разрешённых источников.', 'world:city/580'),
  ('obj:civic_center', 1, 'essential', 'is_a', 'obj:building', 'Общественный городской центр — здание или комплекс для собраний, культурных и административных мероприятий жителей.', 'world:city/580'),
  ('obj:civic_center', 2, 'fact', 'fact', '', 'Общественный городской центр может размещать зал собраний, выставочные помещения и службы для жителей.', 'world:city/580'),
  ('obj:zoning_district', 1, 'essential', 'is_a', 'obj:district', 'Зонировочный район — часть города с установленными правилами разрешённого использования земли и застройки.', 'world:city/580'),
  ('obj:zoning_district', 2, 'fact', 'fact', '', 'Границы зонировочного района задают территорию действия его правил.', 'world:city/580'),
  ('obj:housing_affordability', 1, 'essential', 'is_a', 'obj:quality', 'Жилищная доступность жилья — степень соответствия стоимости жилья доходам и возможностям домохозяйства.', 'world:city/580'),
  ('obj:housing_affordability', 2, 'fact', 'fact', '', 'На жилищную доступность влияют цена жилья, доход, аренда и расходы на коммунальные услуги.', 'world:city/580'),
  ('obj:brownfield', 1, 'essential', 'is_a', 'obj:land_plot', 'Заброшенный участок — земельный участок с неиспользуемыми или загрязнёнными бывшими промышленными объектами.', 'world:city/580'),
  ('obj:brownfield', 2, 'fact', 'fact', '', 'Освоение заброшенного участка может требовать обследования и очистки почвы.', 'world:city/580'),
  ('obj:greenway', 1, 'essential', 'is_a', 'obj:place', 'Зелёный маршрут — линейное общественное пространство для движения через связанную полосу растительности.', 'world:city/580'),
  ('obj:greenway', 2, 'fact', 'fact', '', 'Зелёный маршрут может соединять парки, набережные и жилые районы.', 'world:city/580'),
  ('obj:public_housing', 1, 'essential', 'is_a', 'obj:building', 'Социальное жильё — жильё, предоставляемое по правилам публичной программы людям с ограниченной возможностью оплатить жильё на рынке.', 'world:city/580'),
  ('obj:public_housing', 2, 'fact', 'fact', '', 'Социальное жильё распределяют по условиям программы и установленным критериям.', 'world:city/580'),
  ('obj:urban_boundary', 1, 'essential', 'is_a', 'obj:feature', 'Городская граница — линия или зона, отделяющая городскую территорию от окружающей территории.', 'world:city/580'),
  ('obj:urban_boundary', 2, 'fact', 'fact', '', 'Городская граница может быть административной или отражать фактическую застройку.', 'world:city/580'),
  ('obj:urban_noise', 1, 'essential', 'is_a', 'obj:noise', 'Городской шум — нежелательный звук, возникающий из транспорта, строительства и другой городской деятельности.', 'world:city/580'),
  ('obj:urban_noise', 2, 'fact', 'fact', '', 'Уровень городского шума зависит от источника, расстояния и времени суток.', 'world:city/580'),
  ('obj:city_region_plan', 1, 'essential', 'is_a', 'obj:document', 'Региональный городской план — документ, координирующий развитие города и связанных с ним территорий.', 'world:city/580'),
  ('obj:city_region_plan', 2, 'fact', 'fact', '', 'Городской региональный план может согласовывать транспорт, жильё и размещение рабочих мест.', 'world:city/580'),
  ('obj:housing_shortage', 1, 'essential', 'is_a', 'obj:feature', 'Жилищный дефицит жилья — недостаток доступного жилья по сравнению с потребностью населения.', 'world:city/580'),
  ('obj:housing_shortage', 2, 'fact', 'fact', '', 'Жилищный дефицит может повышать стоимость аренды и покупки жилья.', 'world:city/580'),
  ('obj:city_archive', 1, 'essential', 'is_a', 'obj:building', 'Городской архив — учреждение или здание, где хранят и предоставляют документы о городе.', 'world:city/580'),
  ('obj:city_archive', 2, 'fact', 'fact', '', 'Городской архив сохраняет документы органов управления, картографические материалы и исторические записи.', 'world:city/580'),
  ('obj:urban_corridor', 1, 'essential', 'is_a', 'obj:place', 'Городской коридор — линейная городская территория, связывающая районы транспортом, застройкой или общественным пространством.', 'world:city/580'),
  ('obj:urban_corridor', 2, 'fact', 'fact', '', 'Городской коридор часто развивается вдоль улицы, железной дороги или линии общественного транспорта.', 'world:city/580'),
  ('obj:neighborhood_council', 1, 'essential', 'is_a', 'obj:group_people', 'Районный совет — группа представителей жителей, участвующая в обсуждении и решении вопросов района.', 'world:city/580'),
  ('obj:neighborhood_council', 2, 'fact', 'fact', '', 'Районный совет может передавать органам города предложения жителей.', 'world:city/580');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society.city', 'obj:metropolitan_area', 'world:city/580'),
  ('dom:society.city', 'obj:municipal_service', 'world:city/580'),
  ('dom:society.city', 'obj:civic_center', 'world:city/580'),
  ('dom:society.city', 'obj:zoning_district', 'world:city/580'),
  ('dom:society.city', 'obj:housing_affordability', 'world:city/580'),
  ('dom:society.city', 'obj:brownfield', 'world:city/580'),
  ('dom:society.city', 'obj:greenway', 'world:city/580'),
  ('dom:society.city', 'obj:public_housing', 'world:city/580'),
  ('dom:society.city', 'obj:urban_boundary', 'world:city/580'),
  ('dom:society.city', 'obj:urban_noise', 'world:city/580'),
  ('dom:society.city', 'obj:city_region_plan', 'world:city/580'),
  ('dom:society.city', 'obj:housing_shortage', 'world:city/580'),
  ('dom:society.city', 'obj:city_archive', 'world:city/580'),
  ('dom:society.city', 'obj:urban_corridor', 'world:city/580'),
  ('dom:society.city', 'obj:neighborhood_council', 'world:city/580');
