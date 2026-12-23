-- Город, задача 540: значения и связи понятий пространственного планирования.

DELETE FROM rita_relation WHERE source = 'world:city/540';
DELETE FROM rita_essence WHERE source = 'world:city/540';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:urban_morphology', 'has_part', 'obj:street_network', NULL, 201, 'kb', 'world:city/540', 'kb'),
  ('obj:urban_morphology', 'has_part', 'obj:city_block', NULL, 202, 'kb', 'world:city/540', 'kb'),
  ('obj:urban_morphology', 'used_for', 'act:plan', NULL, 203, 'kb', 'world:city/540', 'kb'),
  ('obj:street_connectivity', 'has_prop', 'prop:property', NULL, 204, 'kb', 'world:city/540', 'kb'),
  ('obj:modal_split', 'used_for', 'act:measure', NULL, 205, 'kb', 'world:city/540', 'kb'),
  ('obj:travel_demand', 'used_for', 'act:plan', NULL, 206, 'kb', 'world:city/540', 'kb'),
  ('obj:parking_policy', 'used_for', 'act:plan', NULL, 207, 'kb', 'world:city/540', 'kb'),
  ('obj:land_value_capture', 'used_for', 'act:govern', NULL, 208, 'kb', 'world:city/540', 'kb'),
  ('obj:urban_growth_boundary', 'used_for', 'act:plan', NULL, 209, 'kb', 'world:city/540', 'kb'),
  ('obj:neighborhood_plan', 'used_for', 'act:plan', NULL, 210, 'kb', 'world:city/540', 'kb'),
  ('obj:city_charter', 'used_for', 'act:govern', NULL, 211, 'kb', 'world:city/540', 'kb'),
  ('obj:urban_design_code', 'used_for', 'act:plan', NULL, 212, 'kb', 'world:city/540', 'kb'),
  ('obj:municipal_finance', 'used_for', 'act:govern', NULL, 213, 'kb', 'world:city/540', 'kb'),
  ('obj:urban_heat_adaptation', 'used_for', 'act:plan', NULL, 214, 'kb', 'world:city/540', 'kb'),
  ('obj:public_realm_design', 'used_for', 'act:plan', NULL, 215, 'kb', 'world:city/540', 'kb'),
  ('obj:neighborhood_unit', 'has_part', 'obj:apartment_building', NULL, 216, 'kb', 'world:city/540', 'kb'),
  ('obj:neighborhood_unit', 'has_part', 'obj:park', NULL, 217, 'kb', 'world:city/540', 'kb'),
  ('obj:civic_participation_index', 'can', 'act:measure', NULL, 218, 'kb', 'world:city/540', 'kb'),
  ('obj:document', 'disjoint', 'obj:place', NULL, 219, 'kb', 'world:city/540', 'kb'),
  ('obj:activity', 'disjoint', 'obj:material', NULL, 220, 'kb', 'world:city/540', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:urban_morphology', 3, 'fact', 'fact', '', 'Городская морфология связывает форму уличной сети с расположением кварталов и открытых пространств.', 'world:city/540'),
  ('obj:street_connectivity', 3, 'fact', 'fact', '', 'Уличная связанность возрастает, когда между улицами имеется больше соединений.', 'world:city/540'),
  ('obj:modal_split', 3, 'fact', 'fact', '', 'Транспортное распределение выражают долями поездок по видам транспорта.', 'world:city/540'),
  ('obj:travel_demand', 3, 'fact', 'fact', '', 'Транспортный спрос меняется при изменении времени поездки и стоимости перемещения.', 'world:city/540'),
  ('obj:parking_policy', 3, 'fact', 'fact', '', 'Парковочная политика влияет на доступность парковочных мест и стоимость стоянки.', 'world:city/540'),
  ('obj:land_value_capture', 3, 'fact', 'fact', '', 'Изъятие земельного прироста связывает повышение стоимости земли с общественными расходами.', 'world:city/540'),
  ('obj:urban_growth_boundary', 3, 'fact', 'fact', '', 'Граница городского роста отделяет территорию возможного расширения застройки от внешней территории.', 'world:city/540'),
  ('obj:neighborhood_plan', 3, 'fact', 'fact', '', 'Районный план согласует застройку, транспорт и размещение повседневных услуг.', 'world:city/540'),
  ('obj:municipal_bond', 3, 'fact', 'fact', '', 'Муниципальную облигацию покупают с ожиданием возврата её стоимости и предусмотренного дохода.', 'world:city/540'),
  ('obj:city_charter', 3, 'fact', 'fact', '', 'Городской устав закрепляет распределение полномочий между органами местного управления.', 'world:city/540'),
  ('obj:urban_design_code', 3, 'fact', 'fact', '', 'Городской дизайнерский кодекс делает требования к городской среде единообразными для участков с одинаковым назначением.', 'world:city/540'),
  ('obj:municipal_finance', 3, 'fact', 'fact', '', 'Муниципальные финансы обеспечивают оплату строительства и содержания городских объектов.', 'world:city/540'),
  ('obj:urban_heat_adaptation', 3, 'fact', 'fact', '', 'Городская тепловая адаптация снижает воздействие высокой температуры на жителей и здания.', 'world:city/540'),
  ('obj:transit_accessibility', 3, 'fact', 'fact', '', 'Транспортная доступность выше при близком расположении остановок и частом движении транспорта.', 'world:city/540'),
  ('obj:public_realm_design', 3, 'fact', 'fact', '', 'Проектирование городской общественной среды определяет устройство улиц, площадей и мест отдыха.', 'world:city/540'),
  ('obj:neighborhood_unit', 3, 'fact', 'fact', '', 'Городская соседская единица позволяет получать часть повседневных услуг рядом с жильём.', 'world:city/540'),
  ('obj:civic_participation_index', 3, 'fact', 'fact', '', 'Индекс гражданского участия сопоставляет степень вовлечённости жителей в городские решения.', 'world:city/540'),
  ('obj:urban_service_equity', 3, 'fact', 'fact', '', 'Равенство городских услуг означает отсутствие необоснованного различия в доступе жителей к услугам.', 'world:city/540');
