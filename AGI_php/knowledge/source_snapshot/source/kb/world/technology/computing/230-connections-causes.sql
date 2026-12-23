-- Информатика и вычислительная техника: связи и причины задачи 230.
-- Новых понятий нет: используются понятия предыдущих файлов ветви.
-- Источник сведений: школьный учебник информатики; Большая российская энциклопедия,
-- статьи «Компьютер», «Программное обеспечение», «Компьютерные сети».
-- Метка строк — source = 'world:computing/230'.

DELETE FROM rita_relation WHERE source = 'world:computing/230';
DELETE FROM rita_event WHERE source = 'world:computing/230';
DELETE FROM rita_causal WHERE source = 'world:computing/230';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:operating_system', 'has_part', 'obj:operating_system_kernel', 1, 1, 'kb', 'world:computing/230', 'kb'),
  ('obj:operating_system_kernel', 'part_of', 'obj:operating_system', 1, 1, 'kb', 'world:computing/230', 'kb'),
  ('obj:source_code', 'part_of', 'obj:program', 1, 1, 'kb', 'world:computing/230', 'kb'),
  ('obj:server', 'has_part', 'obj:database', 1, 1, 'kb', 'world:computing/230', 'kb'),
  ('obj:server', 'has_part', 'obj:network_card', 1, 2, 'kb', 'world:computing/230', 'kb'),
  ('obj:database', 'has_part', 'obj:file', NULL, 1, 'kb', 'world:computing/230', 'kb'),
  ('obj:data_table', 'part_of', 'obj:database', 1, 1, 'kb', 'world:computing/230', 'kb'),
  ('obj:computer', 'has_part', 'obj:input_device', NULL, 12, 'kb', 'world:computing/230', 'kb'),
  ('obj:computer', 'has_part', 'obj:output_device', NULL, 13, 'kb', 'world:computing/230', 'kb'),
  ('obj:computer', 'has_part', 'obj:storage_device', NULL, 14, 'kb', 'world:computing/230', 'kb'),
  ('obj:computer', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:computing/230', 'kb'),
  ('obj:processor', 'can', 'act:count', NULL, 1, 'kb', 'world:computing/230', 'kb'),
  ('obj:program', 'can', 'act:solve_tasks', NULL, 1, 'kb', 'world:computing/230', 'kb'),
  ('obj:program', 'used_for', 'act:work', NULL, 1, 'kb', 'world:computing/230', 'kb'),
  ('obj:algorithm', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:computing/230', 'kb'),
  ('obj:data', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:computing/230', 'kb'),
  ('obj:data', 'used_for', 'act:write', NULL, 1, 'kb', 'world:computing/230', 'kb'),
  ('obj:file', 'used_for', 'act:read', NULL, 1, 'kb', 'world:computing/230', 'kb'),
  ('obj:source_code', 'used_for', 'act:read', NULL, 1, 'kb', 'world:computing/230', 'kb'),
  ('obj:database', 'used_for', 'act:learn_new', NULL, 1, 'kb', 'world:computing/230', 'kb'),
  ('obj:server', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:computing/230', 'kb'),
  ('obj:internet', 'used_for', 'act:learn_new', NULL, 1, 'kb', 'world:computing/230', 'kb'),
  ('obj:compiler', 'used_for', 'act:write', NULL, 1, 'kb', 'world:computing/230', 'kb'),
  ('obj:interpreter', 'used_for', 'act:read', NULL, 1, 'kb', 'world:computing/230', 'kb'),
  ('obj:virtual_machine', 'used_for', 'act:work', NULL, 1, 'kb', 'world:computing/230', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:comp230_user_sends', 'word:кто-то', 'sg', 'отправлять/отправить', 'данные:acc_pl', 0, NULL, 'world:computing/230'),
  ('ev:comp230_server_receives', 'obj:server', 'sg', 'получать/получить', 'данные:acc_pl', 0, NULL, 'world:computing/230'),
  ('ev:comp230_server_processes', 'obj:server', 'sg', 'обрабатывать/обработать', 'данные:acc_pl', 0, NULL, 'world:computing/230'),
  ('ev:comp230_database_stores', 'obj:database', 'sg', 'хранить/сохранить', 'данные:acc_pl', 0, NULL, 'world:computing/230'),
  ('ev:comp230_program_starts', 'obj:program', 'sg', 'начинать/начать', 'работа:acc_sg', 0, NULL, 'world:computing/230'),
  ('ev:comp230_processor_executes', 'obj:processor', 'sg', 'выполнять/выполнить', 'команда:acc_sg', 0, NULL, 'world:computing/230'),
  ('ev:comp230_memory_holds', 'obj:computer_memory', 'sg', 'хранить/сохранить', 'данные:acc_pl', 0, NULL, 'world:computing/230'),
  ('ev:comp230_compiler_translates', 'obj:compiler', 'sg', 'переводить/перевести', 'код:acc_sg', 0, NULL, 'world:computing/230'),
  ('ev:comp230_interpreter_executes', 'obj:interpreter', 'sg', 'выполнять/выполнить', 'код:acc_sg', 0, NULL, 'world:computing/230'),
  ('ev:comp230_network_transmits', 'obj:network', 'sg', 'передавать/передать', 'данные:acc_pl', 0, NULL, 'world:computing/230'),
  ('ev:comp230_file_opens', 'obj:file', 'sg', 'открываться/открыться', '', 0, NULL, 'world:computing/230'),
  ('ev:comp230_program_finishes', 'obj:program', 'sg', 'завершать/завершить', 'работа:acc_sg', 0, NULL, 'world:computing/230');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:comp230_user_sends', 'ev:comp230_network_transmits', 1, 'world:computing/230'),
  ('ev:comp230_network_transmits', 'ev:comp230_server_receives', 1, 'world:computing/230'),
  ('ev:comp230_server_receives', 'ev:comp230_server_processes', 1, 'world:computing/230'),
  ('ev:comp230_server_processes', 'ev:comp230_database_stores', 1, 'world:computing/230'),
  ('ev:comp230_program_starts', 'ev:comp230_processor_executes', 1, 'world:computing/230'),
  ('ev:comp230_processor_executes', 'ev:comp230_memory_holds', 1, 'world:computing/230'),
  ('ev:comp230_compiler_translates', 'ev:comp230_program_starts', 1, 'world:computing/230'),
  ('ev:comp230_interpreter_executes', 'ev:comp230_program_finishes', 1, 'world:computing/230'),
  ('ev:comp230_file_opens', 'ev:comp230_memory_holds', 2, 'world:computing/230'),
  ('ev:comp230_server_processes', 'ev:comp230_program_finishes', 2, 'world:computing/230'),
  ('ev:comp230_processor_executes', 'ev:comp230_program_finishes', 3, 'world:computing/230');
