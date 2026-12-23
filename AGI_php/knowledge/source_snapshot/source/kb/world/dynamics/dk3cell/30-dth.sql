-- Обмен в клетке: диффузия и осмос через мембрану, дыхание и синтез белка.
-- Источники: OpenStax Biology 2e, разделы «Cell Membranes» и «Cellular Respiration»;
-- Campbell Biology, разделы «Membrane Structure, Synthesis, and Transport» и «The Flow of Genetic Information».
-- Числовые параметры не заданы: для этих процессов нет согласованных величин с источником.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk3cell/30';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk3cell/30';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk3cell/30';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dk3cell/30';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk3cell/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3cell/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3cell/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3cell/30';
DELETE FROM rita_process_role WHERE process IN ('proc:diffusion', 'proc:osmosis', 'proc:protein_synthesis');
DELETE FROM rita_process_rule WHERE process IN ('proc:diffusion', 'proc:osmosis', 'proc:protein_synthesis');
DELETE FROM rita_process_trigger WHERE process IN ('proc:diffusion', 'proc:osmosis', 'proc:protein_synthesis');
DELETE FROM rita_process_verb WHERE process IN ('proc:diffusion', 'proc:osmosis', 'proc:protein_synthesis');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:osmosis', 'object', 'осмос', '', '', 'm', 'kb', 'world:dynamics/dk3cell/30', 'kb', NULL),
  ('obj:protein_synthesis', 'object', 'синтез', 'белковый', '', 'm', 'kb', 'world:dynamics/dk3cell/30', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:osmosis', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk3cell/30', 'kb'),
  ('obj:protein_synthesis', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk3cell/30', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:osmosis', 1, 'essential', 'is_a', 'obj:process', 'осмос — диффузия воды через избирательно проницаемую мембрану', 'world:dynamics/dk3cell/30'),
  ('obj:protein_synthesis', 1, 'essential', 'is_a', 'obj:process', 'белковый синтез — образование белка по информации гена через транскрипцию и трансляцию', 'world:dynamics/dk3cell/30');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology', 'obj:osmosis', 'world:dynamics/dk3cell/30'),
  ('dom:science.biology', 'obj:protein_synthesis', 'world:dynamics/dk3cell/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:diffusion', 'диффузия', 'life', 'частицы перемещаются через клеточную мембрану по градиенту концентрации без направленного расходования энергии клетки', 'world:dynamics/dk3cell/30'),
  ('proc:osmosis', 'осмос', 'life', 'вода перемещается через избирательно проницаемую клеточную мембрану в сторону большей концентрации растворённых веществ', 'world:dynamics/dk3cell/30'),
  ('proc:protein_synthesis', 'синтез белка', 'life', 'клетка образует белок в две основные стадии: транскрипция информации ДНК в матричную РНК и трансляция последовательности РНК на рибосоме', 'world:dynamics/dk3cell/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:diffusion', 'agent', 'obj:cell', 'клетка'),
  ('proc:diffusion', 'object', 'obj:molecule', 'перемещающаяся частица'),
  ('proc:diffusion', 'medium', 'obj:cell_membrane', 'клеточная мембрана'),
  ('proc:osmosis', 'agent', 'obj:cell', 'клетка'),
  ('proc:osmosis', 'object', 'obj:water', 'вода'),
  ('proc:osmosis', 'medium', 'obj:cell_membrane', 'клеточная мембрана'),
  ('proc:protein_synthesis', 'agent', 'obj:gene', 'ген'),
  ('proc:protein_synthesis', 'object', 'obj:protein', 'образующийся белок'),
  ('proc:protein_synthesis', 'medium', 'obj:cell', 'клетка');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:diffusion', 'is_a', 'proc:a_spread', 'частицы распространяются по градиенту концентрации', 'world:dynamics/dk3cell/30'),
  ('proc:diffusion', 'is_a', 'proc:a_equilibrium', 'разность концентраций уменьшается', 'world:dynamics/dk3cell/30'),
  ('proc:diffusion', 'concept', 'obj:diffusion', NULL, 'world:dynamics/dk3cell/30'),
  ('proc:diffusion', 'enables', 'proc:osmosis', 'диффузия воды через мембрану является осмосом', 'world:dynamics/dk3cell/30'),
  ('proc:osmosis', 'is_a', 'proc:diffusion', 'осмос — частный случай диффузии воды через мембрану', 'world:dynamics/dk3cell/30'),
  ('proc:osmosis', 'is_a', 'proc:a_equilibrium', 'перемещение воды уменьшает разность концентраций растворённых веществ', 'world:dynamics/dk3cell/30'),
  ('proc:osmosis', 'concept', 'obj:osmosis', NULL, 'world:dynamics/dk3cell/30'),
  ('proc:protein_synthesis', 'is_a', 'proc:a_combination', 'аминокислоты соединяются в полипептидную цепь', 'world:dynamics/dk3cell/30'),
  ('proc:protein_synthesis', 'is_a', 'proc:a_transformation', 'генетическая информация преобразуется в белковый продукт', 'world:dynamics/dk3cell/30'),
  ('proc:protein_synthesis', 'concept', 'obj:protein_synthesis', NULL, 'world:dynamics/dk3cell/30'),
  ('proc:transcription', 'part_of', 'proc:protein_synthesis', 'транскрипция является первой стадией синтеза белка', 'world:dynamics/dk3cell/30'),
  ('proc:transcription', 'causes', 'proc:genetic_translation', 'матричная РНК после транскрипции используется для трансляции', 'world:dynamics/dk3cell/30'),
  ('proc:genetic_translation', 'part_of', 'proc:protein_synthesis', 'трансляция является второй стадией синтеза белка', 'world:dynamics/dk3cell/30'),
  ('proc:respiration', 'enables', 'proc:protein_synthesis', 'клеточное дыхание делает доступной энергию для работы клетки и синтеза белка', 'world:dynamics/dk3cell/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:diffusion', 'proc:a_spread', 'object.q', 'object.q', 'world:dynamics/dk3cell/30'),
  ('proc:diffusion', 'proc:a_equilibrium', 'object.q', 'object.q', 'world:dynamics/dk3cell/30'),
  ('proc:osmosis', 'proc:a_spread', 'object.q', 'object.q', 'world:dynamics/dk3cell/30'),
  ('proc:osmosis', 'proc:a_equilibrium', 'object.q', 'object.q', 'world:dynamics/dk3cell/30'),
  ('proc:protein_synthesis', 'proc:a_combination', 'object.q', 'object.q', 'world:dynamics/dk3cell/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:gene', 'неактивный', 'экспрессируемый', 'proc:protein_synthesis', 'информация гена используется для образования белкового продукта', '', 1, 'world:dynamics/dk3cell/30'),
  ('obj:protein', 'не образован', 'синтезирован', 'proc:genetic_translation', 'рибосома завершила сборку полипептидной цепи по матричной РНК', '', 0, 'world:dynamics/dk3cell/30');

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:diffusion', 'диффундировать'), ('proc:diffusion', 'распространяться'),
  ('proc:osmosis', 'перемещаться'),
  ('proc:protein_synthesis', 'синтезировать'), ('proc:protein_synthesis', 'образовывать');

-- Качественные сцены: среда исполнения не меняет биологическую последовательность,
-- а числовые градиенты, проницаемость и поток энергии не выдумываются.
-- php Rita/tools/dynamics.php --process=proc:diffusion --env=exec:earth_surface --roles=agent:obj:cell,object:obj:molecule,medium:obj:cell_membrane
-- php Rita/tools/dynamics.php --process=proc:diffusion --env=exec:moon_surface --roles=agent:obj:cell,object:obj:molecule,medium:obj:cell_membrane
-- php Rita/tools/dynamics.php --process=proc:osmosis --env=exec:earth_surface --roles=agent:obj:cell,object:obj:water,medium:obj:cell_membrane
-- php Rita/tools/dynamics.php --process=proc:osmosis --env=exec:moon_surface --roles=agent:obj:cell,object:obj:water,medium:obj:cell_membrane
-- php Rita/tools/dynamics.php --process=proc:protein_synthesis --env=exec:earth_surface --roles=agent:obj:gene,object:obj:protein,medium:obj:cell
-- php Rita/tools/dynamics.php --process=proc:protein_synthesis --env=exec:moon_surface --roles=agent:obj:gene,object:obj:protein,medium:obj:cell
