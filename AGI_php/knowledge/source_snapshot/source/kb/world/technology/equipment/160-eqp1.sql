-- Насосная установка: проверка состава насоса, муфты, фильтра, клапана,
-- манометра, всасывающего и нагнетательного трактов.
-- Специализированные понятия насоса и трубопроводов уже принадлежат /60 и /110;
-- здесь добавляются связи агрегата и факт его состава.
-- Метка строк — source = 'world:eqp1/160'.

DELETE FROM rita_relation WHERE source = 'world:eqp1/160';
DELETE FROM rita_essence WHERE source = 'world:eqp1/160';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:pump_unit', 'has_part', 'obj:pump', 1, 1, 'kb', 'world:eqp1/160', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:pump_coupling', 1, 2, 'kb', 'world:eqp1/160', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:filter', NULL, 3, 'kb', 'world:eqp1/160', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:valve', NULL, 4, 'kb', 'world:eqp1/160', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:manometer', NULL, 5, 'kb', 'world:eqp1/160', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:pump_suction_line', 1, 6, 'kb', 'world:eqp1/160', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:pump_discharge_line', 1, 7, 'kb', 'world:eqp1/160', 'kb'),
  ('obj:pump_suction_line', 'part_of', 'obj:pump_unit', NULL, 1, 'kb', 'world:eqp1/160', 'kb'),
  ('obj:pump_discharge_line', 'part_of', 'obj:pump_unit', NULL, 1, 'kb', 'world:eqp1/160', 'kb'),
  ('obj:pump', 'part_of', 'obj:pump_unit', NULL, 1, 'kb', 'world:eqp1/160', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:pump_unit', 4, 'fact', 'fact', '', 'Насосная установка включает насос, муфту, фильтр, клапан, манометр, всасывающий и нагнетательный насосные трубопроводы.', 'world:eqp1/160');
