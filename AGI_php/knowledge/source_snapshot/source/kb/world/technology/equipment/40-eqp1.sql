-- Узлы ленточного конвейера, точки обслуживания и связи со стандартными изделиями.
-- Метка строк — source = 'world:eqp1/40'. Источники: ГОСТ 12.2.022-80,
-- ГОСТ 12.2.003-91, Спиваковский, «Транспортирующие машины».

DELETE FROM rita_concept WHERE source = 'world:eqp1/40';
DELETE FROM rita_relation WHERE source = 'world:eqp1/40';
DELETE FROM rita_essence WHERE source = 'world:eqp1/40';
DELETE FROM rita_domain_member WHERE source = 'world:eqp1/40';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:conveyor_belt', 'object', 'лента', 'конвейерный', '', 'f', 'kb', 'world:eqp1/40', 'kb', NULL),
  ('obj:conveyor_service_point', 'object', 'точка', '', 'обслуживание:gen_sg конвейер:gen_sg', 'f', 'kb', 'world:eqp1/40', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:conveyor_belt', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/40', 'kb'),
  ('obj:conveyor_service_point', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/40', 'kb'),
  ('obj:conveyor', 'has_part', 'obj:conveyor_belt', 1, 1, 'kb', 'world:eqp1/40', 'kb'),
  ('obj:conveyor', 'has_part', 'obj:equipment_drum', NULL, 2, 'kb', 'world:eqp1/40', 'kb'),
  ('obj:conveyor', 'has_part', 'obj:roller_support', NULL, 3, 'kb', 'world:eqp1/40', 'kb'),
  ('obj:conveyor', 'has_part', 'obj:equipment_frame', 1, 4, 'kb', 'world:eqp1/40', 'kb'),
  ('obj:conveyor', 'has_part', 'obj:equipment_drive', 1, 5, 'kb', 'world:eqp1/40', 'kb'),
  ('obj:conveyor', 'has_part', 'obj:belt_tensioner', NULL, 6, 'kb', 'world:eqp1/40', 'kb'),
  ('obj:conveyor', 'has_part', 'obj:machine_guard', NULL, 7, 'kb', 'world:eqp1/40', 'kb'),
  ('obj:conveyor', 'has_part', 'obj:conveyor_service_point', NULL, 8, 'kb', 'world:eqp1/40', 'kb'),
  ('obj:conveyor', 'has_part', 'obj:bearing', NULL, 9, 'kb', 'world:eqp1/40', 'kb'),
  ('obj:conveyor', 'has_part', 'obj:electric_motor', NULL, 10, 'kb', 'world:eqp1/40', 'kb'),
  ('obj:conveyor', 'has_part', 'obj:reducer', NULL, 11, 'kb', 'world:eqp1/40', 'kb'),
  ('obj:conveyor', 'has_part', 'obj:coupling', NULL, 12, 'kb', 'world:eqp1/40', 'kb'),
  ('obj:conveyor', 'needs', 'obj:equipment_conveyor_standard', NULL, 1, 'kb', 'world:eqp1/40', 'kb'),
  ('obj:conveyor', 'needs', 'obj:standard', NULL, 2, 'kb', 'world:eqp1/40', 'kb'),
  ('obj:conveyor_belt', 'made_of', 'obj:rubber', NULL, 1, 'kb', 'world:eqp1/40', 'kb'),
  ('obj:conveyor_service_point', 'used_for', 'act:repair', NULL, 1, 'kb', 'world:eqp1/40', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:conveyor_belt', 1, 'essential', 'is_a', 'obj:part', 'конвейерная лента — гибкая тяговая и несущая часть ленточного конвейера, которая перемещает материал по трассе', 'world:eqp1/40 — Спиваковский, «Транспортирующие машины»'),
  ('obj:conveyor_service_point', 1, 'essential', 'is_a', 'obj:part', 'точка обслуживания конвейера — предусмотренное место доступа к узлу для осмотра, регулировки, смазки или замены', 'world:eqp1/40 — ГОСТ 12.2.022-80');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:conveyor', 2, 'fact', 'fact', '', 'Конвейер проектируется областью belt_conveyor и включает ленту, барабан, роликоопоры, натяжитель, раму, привод, ограждение и точки обслуживания.', 'world:eqp1/40');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.equipment', 'obj:conveyor_belt', 'world:eqp1/40'),
  ('dom:technology.equipment', 'obj:conveyor_service_point', 'world:eqp1/40'),
  ('dom:technology.equipment', 'obj:belt_tensioner', 'world:eqp1/40'),
  ('dom:technology.equipment', 'obj:machine_guard', 'world:eqp1/40');
