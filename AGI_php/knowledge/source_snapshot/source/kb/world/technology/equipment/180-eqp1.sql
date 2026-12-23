-- Участок линии: поток материала, буфер, транспорт, управление,
-- межблокировка и производительность машинной линии.
-- Метка строк — source = 'world:eqp1/180'.

DELETE FROM rita_concept WHERE source = 'world:eqp1/180';
DELETE FROM rita_relation WHERE source = 'world:eqp1/180';
DELETE FROM rita_essence WHERE source = 'world:eqp1/180';
DELETE FROM rita_domain_member WHERE source = 'world:eqp1/180';
DELETE FROM rita_measure WHERE source LIKE 'world:eqp1/180%';
DELETE FROM rita_process WHERE source = 'world:eqp1/180';
DELETE FROM rita_process_role WHERE process = 'proc:process_line';
DELETE FROM rita_process_rule WHERE process = 'proc:process_line';
DELETE FROM rita_process_trigger WHERE process = 'proc:process_line';
DELETE FROM rita_process_link WHERE source = 'world:eqp1/180';
DELETE FROM rita_process_map WHERE source = 'world:eqp1/180';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:line_section', 'object', 'участок', 'технологический', 'линия:gen_sg', 'm', 'kb', 'world:eqp1/180', 'kb', NULL),
  ('obj:line_transport', 'object', 'транспорт', 'межмашинный', 'линия:gen_sg', 'm', 'kb', 'world:eqp1/180', 'kb', NULL),
  ('obj:line_control', 'object', 'управление', 'технологическое линии', '', 'n', 'kb', 'world:eqp1/180', 'kb', NULL),
  ('obj:line_interlock', 'object', 'блокировка', 'межмашинная линии', '', 'f', 'kb', 'world:eqp1/180', 'kb', NULL),
  ('obj:line_productivity', 'object', 'производительность', 'технологическая линии', '', 'f', 'kb', 'world:eqp1/180', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:line_section', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/180', 'kb'),
  ('obj:line_transport', 'is_a', 'obj:technical_interface', NULL, 1, 'kb', 'world:eqp1/180', 'kb'),
  ('obj:line_control', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:eqp1/180', 'kb'),
  ('obj:line_interlock', 'is_a', 'obj:equipment_safety_requirement', NULL, 1, 'kb', 'world:eqp1/180', 'kb'),
  ('obj:line_productivity', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:eqp1/180', 'kb'),
  ('obj:production_line', 'has_part', 'obj:line_section', NULL, 9, 'kb', 'world:eqp1/180', 'kb'),
  ('obj:production_line', 'has_part', 'obj:line_buffer', NULL, 10, 'kb', 'world:eqp1/180', 'kb'),
  ('obj:production_line', 'has_part', 'obj:line_transport', NULL, 11, 'kb', 'world:eqp1/180', 'kb'),
  ('obj:production_line', 'needs', 'obj:line_control', 1, 1, 'kb', 'world:eqp1/180', 'kb'),
  ('obj:production_line', 'needs', 'obj:line_interlock', 1, 2, 'kb', 'world:eqp1/180', 'kb'),
  ('obj:production_line', 'has_quality', 'obj:line_productivity', 1, 1, 'kb', 'world:eqp1/180', 'kb'),
  ('obj:line_section', 'part_of', 'obj:production_line', NULL, 1, 'kb', 'world:eqp1/180', 'kb'),
  ('obj:line_buffer', 'part_of', 'obj:production_line', NULL, 1, 'kb', 'world:eqp1/180', 'kb'),
  ('obj:line_transport', 'part_of', 'obj:production_line', NULL, 1, 'kb', 'world:eqp1/180', 'kb'),
  ('obj:line_section', 'used_for', 'act:process', NULL, 1, 'kb', 'world:eqp1/180', 'kb'),
  ('obj:line_transport', 'used_for', 'act:move', NULL, 1, 'kb', 'world:eqp1/180', 'kb'),
  ('obj:line_control', 'used_for', 'act:control', NULL, 1, 'kb', 'world:eqp1/180', 'kb'),
  ('obj:line_interlock', 'used_for', 'act:control', NULL, 1, 'kb', 'world:eqp1/180', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:line_section', 1, 'essential', 'is_a', 'obj:part', 'технологический участок линии — часть линии, на которой одна или несколько машин выполняют последовательную операцию над материалом', 'world:eqp1/180'),
  ('obj:line_transport', 1, 'essential', 'is_a', 'obj:technical_interface', 'межмашинный транспорт линии — устройство или путь, который перемещает материал от выхода одной машины ко входу другой', 'world:eqp1/180'),
  ('obj:line_control', 1, 'essential', 'is_a', 'obj:process', 'управление линией — процесс задания и поддержания согласованных режимов машин, транспорта и буфера', 'world:eqp1/180'),
  ('obj:line_interlock', 1, 'essential', 'is_a', 'obj:equipment_safety_requirement', 'межблокировка линии — средство, которое разрешает или запрещает действие машины по состоянию другой машины или защитного устройства', 'world:eqp1/180'),
  ('obj:line_productivity', 1, 'essential', 'is_a', 'obj:physical_quantity', 'производительность линии — количество материала или изделий, проходящее через линию за единицу времени', 'world:eqp1/180'),
  ('obj:line_buffer', 2, 'fact', 'fact', '', 'Буфер линии отделяет соседние машины по времени и временно принимает материал при различии их производительности.', 'world:eqp1/180'),
  ('obj:production_line', 4, 'fact', 'fact', '', 'Линия из машин связывает участок, буфер и межмашинный транспорт; управление и межблокировка согласуют поток материала и безопасную работу.', 'world:eqp1/180');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.equipment', 'obj:line_section', 'world:eqp1/180'),
  ('dom:technology.equipment', 'obj:line_transport', 'world:eqp1/180'),
  ('dom:technology.equipment', 'obj:line_control', 'world:eqp1/180'),
  ('dom:technology.equipment', 'obj:line_interlock', 'world:eqp1/180'),
  ('dom:technology.equipment', 'obj:line_productivity', 'world:eqp1/180');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:line_productivity', 'throughput', 'производительность линии', 1, 1, 'шт./ч', 'определяется потоком материала и ограничивается самым медленным участком при согласованной работе линии', 'kb', 'world:eqp1/180 — основы проектирования поточных линий');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:process_line', 'работа машинной линии', 'transfer', 'материал последовательно переходит по участкам линии, буфер накапливает разность потоков соседних машин под контролем управления', 'world:eqp1/180');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:process_line', 'agent', 'obj:production_line', 'машинная линия'),
  ('proc:process_line', 'object', 'obj:material', 'поток материала в линии');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:process_line', 1, 'object.flow', 'min(agent.rate_in, agent.rate_out)', 'кг/с', 'установившийся поток линии ограничен пропускной способностью наиболее узкого участка, теория поточных линий'),
  ('proc:process_line', 2, 'object.buffer_stock', 'max(0, object.buffer_stock + (agent.rate_in - agent.rate_out) * dt)', 'кг', 'запас материала в межоперационном буфере изменяется на разность входного и выходного потоков за шаг времени');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:process_line', 1, 'object.buffer_stock >= agent.buffer_limit', 'object', 'буфер заполнен', '', 1, 'межоперационный буфер линии заполнен: запас {object.buffer_stock} достиг предела {agent.buffer_limit}');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:process_line', 'is_a', 'proc:a_transfer', 'материал последовательно переходит между машинами линии', 'world:eqp1/180'),
  ('proc:process_line', 'is_a', 'proc:a_accumulation', 'буфер накапливает разность притока и оттока между соседними машинами', 'world:eqp1/180'),
  ('proc:process_line', 'is_a', 'proc:a_feedback', 'управление использует состояние линии для согласования режимов', 'world:eqp1/180'),
  ('proc:process_line', 'concept', 'obj:production_line', 'процесс работы линии из машин', 'world:eqp1/180');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:process_line', 'proc:a_transfer', 'object.flow', 'object.flow', 'world:eqp1/180'),
  ('proc:process_line', 'proc:a_accumulation', 'object.q', 'object.buffer_stock', 'world:eqp1/180');
