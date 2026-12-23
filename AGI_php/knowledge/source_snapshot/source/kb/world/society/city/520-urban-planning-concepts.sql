-- Город, задача 520: понятия пространственного планирования и городской политики.

DELETE FROM rita_concept WHERE source = 'world:city/520';
DELETE FROM rita_relation WHERE source = 'world:city/520';
DELETE FROM rita_essence WHERE source = 'world:city/520';
DELETE FROM rita_domain_member WHERE source = 'world:city/520';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:city/520';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:urban_morphology', 'object', 'морфология', 'городской', '', 'f', 'kb', 'world:city/520', 'kb', NULL),
  ('obj:street_connectivity', 'object', 'связанность', 'уличный', '', 'f', 'kb', 'world:city/520', 'kb', NULL),
  ('obj:modal_split', 'object', 'распределение', 'транспортный', '', 'n', 'kb', 'world:city/520', 'kb', NULL),
  ('obj:travel_demand', 'object', 'спрос', 'транспортный', '', 'm', 'kb', 'world:city/520', 'kb', NULL),
  ('obj:parking_policy', 'object', 'политика', 'парковочный', '', 'f', 'kb', 'world:city/520', 'kb', NULL),
  ('obj:land_value_capture', 'object', 'изъятие', 'прироста земельный', '', 'n', 'kb', 'world:city/520', 'kb', NULL),
  ('obj:urban_growth_boundary', 'object', 'граница', 'рост городской', '', 'f', 'kb', 'world:city/520', 'kb', NULL),
  ('obj:neighborhood_plan', 'object', 'план', 'районный', '', 'm', 'kb', 'world:city/520', 'kb', NULL),
  ('obj:municipal_bond', 'object', 'облигация', 'муниципальный', '', 'f', 'kb', 'world:city/520', 'kb', NULL),
  ('obj:city_charter', 'object', 'устав', 'городской', '', 'm', 'kb', 'world:city/520', 'kb', NULL),
  ('obj:urban_design_code', 'object', 'кодекс', 'дизайнерский городской', '', 'm', 'kb', 'world:city/520', 'kb', NULL),
  ('obj:municipal_finance', 'object', 'финансы', 'муниципальный', '', 'f', 'kb', 'world:city/520', 'kb', NULL),
  ('obj:urban_heat_adaptation', 'object', 'адаптация', 'городской тепловой', '', 'f', 'kb', 'world:city/520', 'kb', NULL),
  ('obj:transit_accessibility', 'object', 'доступность', 'транспортный', '', 'f', 'kb', 'world:city/520', 'kb', NULL),
  ('obj:public_realm_design', 'object', 'проектирование', 'общественный городской', '', 'n', 'kb', 'world:city/520', 'kb', NULL),
  ('obj:neighborhood_unit', 'object', 'единица', 'соседский городской', '', 'f', 'kb', 'world:city/520', 'kb', NULL),
  ('obj:civic_participation_index', 'object', 'индекс', 'гражданский участнический', '', 'm', 'kb', 'world:city/520', 'kb', NULL),
  ('obj:urban_service_equity', 'object', 'равенство', 'городской сервисный', '', 'n', 'kb', 'world:city/520', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:urban_morphology', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:city/520', 'kb'),
  ('obj:street_connectivity', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:city/520', 'kb'),
  ('obj:modal_split', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:city/520', 'kb'),
  ('obj:travel_demand', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:city/520', 'kb'),
  ('obj:parking_policy', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:city/520', 'kb'),
  ('obj:land_value_capture', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:city/520', 'kb'),
  ('obj:urban_growth_boundary', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:city/520', 'kb'),
  ('obj:neighborhood_plan', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:city/520', 'kb'),
  ('obj:municipal_bond', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:city/520', 'kb'),
  ('obj:city_charter', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:city/520', 'kb'),
  ('obj:urban_design_code', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:city/520', 'kb'),
  ('obj:municipal_finance', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:city/520', 'kb'),
  ('obj:urban_heat_adaptation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:city/520', 'kb'),
  ('obj:transit_accessibility', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:city/520', 'kb'),
  ('obj:public_realm_design', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:city/520', 'kb'),
  ('obj:neighborhood_unit', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:city/520', 'kb'),
  ('obj:civic_participation_index', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:city/520', 'kb'),
  ('obj:urban_service_equity', 'is_a', 'obj:quality', NULL, 1, 'kb', 'world:city/520', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:urban_morphology', 1, 'essential', 'is_a', 'obj:notion', 'Городская морфология — строение городской территории, выраженное в расположении улиц, кварталов и зданий.', 'world:city/520'),
  ('obj:urban_morphology', 2, 'fact', 'fact', '', 'Городская морфология показывает взаимное расположение застроенных и открытых пространств.', 'world:city/520'),
  ('obj:street_connectivity', 1, 'essential', 'is_a', 'obj:feature', 'Уличная связанность — характеристика сети улиц по числу и удобству соединений между маршрутами.', 'world:city/520'),
  ('obj:street_connectivity', 2, 'fact', 'fact', '', 'Высокая уличная связанность обычно даёт больше вариантов прямого маршрута.', 'world:city/520'),
  ('obj:modal_split', 1, 'essential', 'is_a', 'obj:feature', 'Транспортное распределение — доли поездок, приходящиеся на разные виды транспорта.', 'world:city/520'),
  ('obj:modal_split', 2, 'fact', 'fact', '', 'Транспортное распределение сравнивает поездки пешком, на велосипеде, общественном транспорте и автомобиле.', 'world:city/520'),
  ('obj:travel_demand', 1, 'essential', 'is_a', 'obj:notion', 'Транспортный спрос — потребность людей в поездках между местами.', 'world:city/520'),
  ('obj:travel_demand', 2, 'fact', 'fact', '', 'Транспортный спрос зависит от размещения жилья, рабочих мест и услуг.', 'world:city/520'),
  ('obj:parking_policy', 1, 'essential', 'is_a', 'obj:notion', 'Парковочная политика — правила и меры управления размещением и использованием парковочных мест.', 'world:city/520'),
  ('obj:parking_policy', 2, 'fact', 'fact', '', 'Парковочная политика может устанавливать оплату, ограничения времени и требования к стоянкам.', 'world:city/520'),
  ('obj:land_value_capture', 1, 'essential', 'is_a', 'obj:activity', 'Изъятие земельного прироста — получение общественных средств из увеличения стоимости земли после городских изменений.', 'world:city/520'),
  ('obj:land_value_capture', 2, 'fact', 'fact', '', 'Изъятие земельного прироста может финансировать транспорт и общественную инфраструктуру.', 'world:city/520'),
  ('obj:urban_growth_boundary', 1, 'essential', 'is_a', 'obj:feature', 'Граница городского роста — установленная линия, ограничивающая расширение застроенной территории.', 'world:city/520'),
  ('obj:urban_growth_boundary', 2, 'fact', 'fact', '', 'Граница городского роста направляет новое строительство внутрь определённой зоны.', 'world:city/520'),
  ('obj:neighborhood_plan', 1, 'essential', 'is_a', 'obj:notion', 'Районный план — документ и схема развития отдельного городского района.', 'world:city/520'),
  ('obj:neighborhood_plan', 2, 'fact', 'fact', '', 'Районный план задаёт размещение улиц, жилья, услуг и общественных пространств.', 'world:city/520'),
  ('obj:municipal_bond', 1, 'essential', 'is_a', 'obj:document', 'Муниципальная облигация — долговой документ, выпущенный городским органом для привлечения средств.', 'world:city/520'),
  ('obj:municipal_bond', 2, 'fact', 'fact', '', 'Муниципальная облигация создаёт обязательство вернуть привлечённые средства на установленных условиях.', 'world:city/520'),
  ('obj:city_charter', 1, 'essential', 'is_a', 'obj:document', 'Городской устав — документ, устанавливающий основы организации местного управления.', 'world:city/520'),
  ('obj:city_charter', 2, 'fact', 'fact', '', 'Городской устав определяет полномочия органов и формы участия жителей.', 'world:city/520'),
  ('obj:urban_design_code', 1, 'essential', 'is_a', 'obj:document', 'Городской дизайнерский кодекс — документ с правилами вида и устройства городской среды.', 'world:city/520'),
  ('obj:urban_design_code', 2, 'fact', 'fact', '', 'Городской дизайнерский кодекс может задавать требования к фасадам, улицам и общественным пространствам.', 'world:city/520'),
  ('obj:municipal_finance', 1, 'essential', 'is_a', 'obj:notion', 'Муниципальные финансы — денежные доходы, расходы и обязательства городского управления.', 'world:city/520'),
  ('obj:municipal_finance', 2, 'fact', 'fact', '', 'Муниципальные финансы включают доходы бюджета и расходы на городские услуги.', 'world:city/520'),
  ('obj:urban_heat_adaptation', 1, 'essential', 'is_a', 'obj:activity', 'Городская тепловая адаптация — меры приспособления города к опасному перегреву.', 'world:city/520'),
  ('obj:urban_heat_adaptation', 2, 'fact', 'fact', '', 'Городская тепловая адаптация включает тень, озеленение и доступ к прохладным помещениям.', 'world:city/520'),
  ('obj:transit_accessibility', 1, 'essential', 'is_a', 'obj:feature', 'Транспортная доступность — возможность добраться до мест назначения с помощью доступного транспорта за приемлемое время.', 'world:city/520'),
  ('obj:transit_accessibility', 2, 'fact', 'fact', '', 'Транспортная доступность зависит от расстояния до остановок, частоты движения и стоимости поездки.', 'world:city/520'),
  ('obj:public_realm_design', 1, 'essential', 'is_a', 'obj:activity', 'Проектирование городской общественной среды — создание мест общего пользования с учётом их функций и пользователей.', 'world:city/520'),
  ('obj:public_realm_design', 2, 'fact', 'fact', '', 'Проектирование городской общественной среды учитывает движение, отдых, безопасность и доступность.', 'world:city/520'),
  ('obj:neighborhood_unit', 1, 'essential', 'is_a', 'obj:place', 'Городская соседская единица — жилой участок, организованный вокруг повседневных услуг и безопасных пешеходных связей.', 'world:city/520'),
  ('obj:neighborhood_unit', 2, 'fact', 'fact', '', 'Городская соседская единица обычно содержит жильё, улицы и места повседневного обслуживания.', 'world:city/520'),
  ('obj:civic_participation_index', 1, 'essential', 'is_a', 'obj:feature', 'Индекс гражданского участия — показатель вовлечённости жителей в обсуждение и решение городских вопросов.', 'world:city/520'),
  ('obj:civic_participation_index', 2, 'fact', 'fact', '', 'Индекс гражданского участия может учитывать голосования, слушания и общественные консультации.', 'world:city/520'),
  ('obj:urban_service_equity', 1, 'essential', 'is_a', 'obj:quality', 'Равенство городских услуг — свойство распределения услуг без необоснованного различия между районами и группами жителей.', 'world:city/520'),
  ('obj:urban_service_equity', 2, 'fact', 'fact', '', 'Равенство городских услуг сравнивают по доступности образования, транспорта, воды и медицинской помощи.', 'world:city/520');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society.city', 'obj:urban_morphology', 'world:city/520'),
  ('dom:society.city', 'obj:street_connectivity', 'world:city/520'),
  ('dom:society.city', 'obj:modal_split', 'world:city/520'),
  ('dom:society.city', 'obj:travel_demand', 'world:city/520'),
  ('dom:society.city', 'obj:parking_policy', 'world:city/520'),
  ('dom:society.city', 'obj:land_value_capture', 'world:city/520'),
  ('dom:society.city', 'obj:urban_growth_boundary', 'world:city/520'),
  ('dom:society.city', 'obj:neighborhood_plan', 'world:city/520'),
  ('dom:society.city', 'obj:municipal_bond', 'world:city/520'),
  ('dom:society.city', 'obj:city_charter', 'world:city/520'),
  ('dom:society.city', 'obj:urban_design_code', 'world:city/520'),
  ('dom:society.city', 'obj:municipal_finance', 'world:city/520'),
  ('dom:society.city', 'obj:urban_heat_adaptation', 'world:city/520'),
  ('dom:society.city', 'obj:transit_accessibility', 'world:city/520'),
  ('dom:society.city', 'obj:public_realm_design', 'world:city/520'),
  ('dom:society.city', 'obj:neighborhood_unit', 'world:city/520'),
  ('dom:society.city', 'obj:civic_participation_index', 'world:city/520'),
  ('dom:society.city', 'obj:urban_service_equity', 'world:city/520');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('финансы', 'gen_sg', 'финансов', 'world:city/520');
