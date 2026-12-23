-- Город, задача 130: связи между городскими объектами и причинные цепочки
-- образования услуг, поездок, нагрузки на улицы и использования общественных мест.
-- Новых понятий нет. Метка строк — source = 'world:city/130'.
-- Сведения: Большая российская энциклопедия (статьи «Город», «Городской транспорт»,
-- «Городское хозяйство»); СП 42.13330.2016; Правила дорожного движения Российской Федерации.

DELETE FROM rita_relation WHERE source = 'world:city/130';
DELETE FROM rita_event WHERE source = 'world:city/130';
DELETE FROM rita_causal WHERE source = 'world:city/130';

-- В предыдущих задачах уже записаны общие события автобуса, пробки и воздуха.
-- Удаляем только их дубли из итоговой картины, чтобы поиск выбирал событие с
-- полным местом и причиной, а не более раннюю по сортировке строку этой задачи.
DELETE FROM rita_event WHERE id IN (
  'ev:city130_bus_arrives',
  'ev:city130_passengers_board',
  'ev:city130_bus_departs',
  'ev:city130_jam_appears',
  'ev:city130_air_becomes_dirty'
);

-- Парк в этой ветви используется для отдыха; движение уже не является его
-- назначением в проверяемом описании.
DELETE FROM rita_relation
 WHERE subj = 'obj:park' AND rel = 'used_for' AND obj = 'act:move';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:city', 'has_part', 'obj:school', NULL, 93, 'kb', 'world:city/130', 'kb'),
  ('obj:city', 'has_part', 'obj:hospital', NULL, 94, 'kb', 'world:city/130', 'kb'),
  ('obj:city', 'has_part', 'obj:market', NULL, 95, 'kb', 'world:city/130', 'kb'),
  ('obj:city', 'has_part', 'obj:station', NULL, 96, 'kb', 'world:city/130', 'kb'),
  ('obj:city', 'has_part', 'obj:intersection', NULL, 97, 'kb', 'world:city/130', 'kb'),
  ('obj:city', 'has_part', 'obj:street_network', NULL, 98, 'kb', 'world:city/130', 'kb'),
  ('obj:street_network', 'has_part', 'obj:street', NULL, 1, 'kb', 'world:city/130', 'kb'),
  ('obj:street', 'has_part', 'obj:bus_stop', NULL, 2, 'kb', 'world:city/130', 'kb'),
  ('obj:street', 'has_part', 'obj:sidewalk', NULL, 3, 'kb', 'world:city/130', 'kb'),
  ('obj:street', 'has_part', 'obj:intersection', NULL, 4, 'kb', 'world:city/130', 'kb'),
  ('obj:intersection', 'has_part', 'obj:traffic_light', NULL, 1, 'kb', 'world:city/130', 'kb'),
  ('obj:bus_stop', 'part_of', 'obj:transport_route', NULL, 1, 'kb', 'world:city/130', 'kb'),
  ('obj:station', 'part_of', 'obj:street_network', NULL, 1, 'kb', 'world:city/130', 'kb'),
  ('obj:school', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:city/130', 'kb'),
  ('obj:hospital', 'used_for', 'act:treat_people', NULL, 1, 'kb', 'world:city/130', 'kb'),
  ('obj:market', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:city/130', 'kb'),
  ('obj:station', 'used_for', 'act:carry_people', NULL, 1, 'kb', 'world:city/130', 'kb'),
  ('obj:park', 'used_for', 'act:rest', NULL, 3, 'kb', 'world:city/130', 'kb'),
  ('obj:sidewalk', 'used_for', 'act:move', NULL, 1, 'kb', 'world:city/130', 'kb'),
  ('obj:traffic_light', 'part_of', 'obj:intersection', NULL, 2, 'kb', 'world:city/130', 'kb'),
  ('obj:city', 'disjoint', 'obj:village', NULL, 1, 'kb', 'world:city/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:city130_school_opens', 'obj:school', 'sg', 'открываться/открыться', '', 0, NULL, 'world:city/130'),
  ('ev:city130_children_learn', 'obj:human', 'pl', 'учиться', '', 0, NULL, 'world:city/130'),
  ('ev:city130_hospital_receives', 'obj:human', 'sg', 'обращаться/обратиться', '', 0, NULL, 'world:city/130'),
  ('ev:city130_market_trades', 'obj:market', 'sg', 'торговать', '', 0, NULL, 'world:city/130'),
  ('ev:city130_intersection_loads', 'obj:intersection', 'sg', 'загружаться/загрузиться', '', 0, NULL, 'world:city/130'),
  ('ev:city130_people_rest', 'obj:human', 'pl', 'отдыхать/отдохнуть', '', 0, NULL, 'world:city/130'),
  ('ev:city130_trees_grow', 'obj:tree', 'pl', 'расти', '', 0, NULL, 'world:city/130'),
  ('ev:city130_market_opens', 'obj:market', 'sg', 'открываться/открыться', '', 0, NULL, 'world:city/130'),
  ('ev:city130_school_teaches', 'obj:school', 'sg', 'обучать/обучить', 'ребёнок:acc_sg', 0, NULL, 'world:city/130'),
  ('ev:city130_hospital_works', 'obj:hospital', 'sg', 'работать', '', 0, NULL, 'world:city/130'),
  ('ev:city130_tree_shades', 'obj:tree', 'sg', 'затенять/затенить', 'дорожка:acc_sg', 0, NULL, 'world:city/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:city130_school_opens', 'ev:city130_children_learn', 1, 'world:city/130'),
  ('ev:city130_hospital_receives', 'ev:doctor_treats', 2, 'world:city/130'),
  ('ev:city130_market_trades', 'ev:human_buys_food', 3, 'world:city/130'),
  ('ev:city80_commuters_enter_city', 'ev:city130_intersection_loads', 6, 'world:city/130'),
  ('ev:city130_trees_grow', 'ev:city30_trees_purify_air', 7, 'world:city/130'),
  ('ev:city130_people_rest', 'ev:human_glad', 8, 'world:city/130'),
  ('ev:city130_school_opens', 'ev:human_learns_at_school', 9, 'world:city/130'),
  ('ev:city130_market_opens', 'ev:city130_market_trades', 10, 'world:city/130'),
  ('ev:city130_school_teaches', 'ev:city130_children_learn', 11, 'world:city/130'),
  ('ev:city130_hospital_works', 'ev:doctor_treats', 12, 'world:city/130'),
  ('ev:city130_tree_shades', 'ev:city130_people_rest', 13, 'world:city/130');
