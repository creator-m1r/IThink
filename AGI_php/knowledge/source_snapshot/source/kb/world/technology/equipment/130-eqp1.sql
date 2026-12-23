-- Питатель: расход материала, регулирование, застревание и общая защита.
-- Существующие бункер, рабочий орган и привод принадлежат world:eqp1/100.
-- Источники: ГОСТ 12.2.003-91, ГОСТ 12.2.022-80, Спиваковский,
-- «Транспортирующие машины». Метка строк — source = 'world:eqp1/130'.

DELETE FROM rita_concept WHERE source = 'world:eqp1/130';
DELETE FROM rita_relation WHERE source = 'world:eqp1/130';
DELETE FROM rita_essence WHERE source = 'world:eqp1/130';
DELETE FROM rita_domain_member WHERE source = 'world:eqp1/130';
DELETE FROM rita_measure WHERE source LIKE 'world:eqp1/130%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:feeder_flow_rate', 'object', 'расход', '', 'материал:gen_sg в питатель:prep_sg', 'm', 'kb', 'world:eqp1/130', 'kb', NULL),
  ('obj:feeder_control', 'object', 'регулирование', '', 'подача:gen_sg питатель:gen_sg', 'n', 'kb', 'world:eqp1/130', 'kb', NULL),
  ('obj:feeder_jamming', 'object', 'застревание', '', 'материал:gen_sg в питатель:prep_sg', 'n', 'kb', 'world:eqp1/130', 'kb', NULL),
  ('obj:feeder_protection', 'object', 'защита', '', 'питатель:gen_sg', 'f', 'kb', 'world:eqp1/130', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:feeder_flow_rate', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:eqp1/130', 'kb'),
  ('obj:feeder_control', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:eqp1/130', 'kb'),
  ('obj:feeder_jamming', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:eqp1/130', 'kb'),
  ('obj:feeder_protection', 'is_a', 'obj:equipment_safety_requirement', NULL, 1, 'kb', 'world:eqp1/130', 'kb'),
  ('obj:feeder', 'has_part', 'obj:feeder_hopper', 1, 1, 'kb', 'world:eqp1/130', 'kb'),
  ('obj:feeder', 'has_part', 'obj:working_body', 1, 2, 'kb', 'world:eqp1/130', 'kb'),
  ('obj:feeder', 'has_part', 'obj:feeder_drive', 1, 3, 'kb', 'world:eqp1/130', 'kb'),
  ('obj:feeder', 'has_part', 'obj:feeder_protection', NULL, 4, 'kb', 'world:eqp1/130', 'kb'),
  ('obj:feeder', 'needs', 'obj:feeder_control', NULL, 1, 'kb', 'world:eqp1/130', 'kb'),
  ('obj:feeder', 'needs', 'obj:feeder_flow_rate', NULL, 2, 'kb', 'world:eqp1/130', 'kb'),
  ('obj:feeder', 'needs', 'obj:equipment_safety_standard', NULL, 3, 'kb', 'world:eqp1/130', 'kb'),
  ('obj:feeder', 'needs', 'obj:equipment_conveyor_standard', NULL, 4, 'kb', 'world:eqp1/130', 'kb'),
  ('obj:feeder_flow_rate', 'has_quality', 'obj:feeder_material_flow', NULL, 1, 'kb', 'world:eqp1/130', 'kb'),
  ('obj:feeder_control', 'used_for', 'act:control', NULL, 1, 'kb', 'world:eqp1/130', 'kb'),
  ('obj:feeder_jamming', 'part_of', 'obj:feeder', NULL, 1, 'kb', 'world:eqp1/130', 'kb'),
  ('obj:feeder_protection', 'used_for', 'act:design', NULL, 1, 'kb', 'world:eqp1/130', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:feeder_flow_rate', 1, 'essential', 'is_a', 'obj:physical_quantity', 'расход материала в питателе — количество материала, проходящее через питатель за единицу времени', 'world:eqp1/130 — Спиваковский, «Транспортирующие машины»'),
  ('obj:feeder_control', 1, 'essential', 'is_a', 'obj:process', 'регулирование подачи питателя — изменение режима работы питателя для поддержания заданного расхода материала', 'world:eqp1/130 — Спиваковский, «Транспортирующие машины»'),
  ('obj:feeder_jamming', 1, 'essential', 'is_a', 'obj:process', 'застревание материала в питателе — прекращение или существенное уменьшение движения материала из-за свода, уплотнения или постороннего предмета', 'world:eqp1/130 — инженерная практика'),
  ('obj:feeder_protection', 1, 'essential', 'is_a', 'obj:equipment_safety_requirement', 'защита питателя — совокупность конструктивных и организационных мер, предотвращающих доступ к опасным частям, перегрузку и травмирование при работе и обслуживании', 'world:eqp1/130 — ГОСТ 12.2.003-91'),
  ('obj:feeder', 2, 'fact', 'fact', '', 'Питатель является машиной дозированной подачи материала: бункер накапливает материал, рабочий орган перемещает его, привод сообщает движение, а регулирование задаёт расход.', 'world:eqp1/130'),
  ('obj:feeder', 3, 'fact', 'fact', '', 'В расчётной модели САПР питатель обозначается как feeder.', 'world:eqp1/130');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.equipment', 'obj:feeder_flow_rate', 'world:eqp1/130'),
  ('dom:technology.equipment', 'obj:feeder_control', 'world:eqp1/130'),
  ('dom:technology.equipment', 'obj:feeder_jamming', 'world:eqp1/130'),
  ('dom:technology.equipment', 'obj:feeder_protection', 'world:eqp1/130');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:feeder', 'material_flow_rate', 'расход материала питателя', 1, 1, 'кг/с', 'задаётся свойствами материала и режимом рабочего органа', 'kb', 'world:eqp1/130');
