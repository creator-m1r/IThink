-- Динамика спорта: тренировочный цикл, восстановление, суперкомпенсация и порог
-- перетренированности. Численные коэффициенты не являются постоянными: сцена
-- передаёт нагрузку, темп утомления, темп восстановления и темп роста формы.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk3sport/10';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk3sport/10';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk3sport/10';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dk3sport/10';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk3sport/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3sport/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3sport/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3sport/10';

DELETE FROM rita_process_role WHERE process IN (
  'proc:training_cycle', 'proc:sport_recovery', 'proc:supercompensation', 'proc:overtraining'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:training_cycle', 'proc:sport_recovery', 'proc:supercompensation'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:training_cycle', 'proc:sport_recovery', 'proc:supercompensation'
);
DELETE FROM rita_param_sym WHERE sym IN (
  'training_load', 'fatigue_level', 'fitness_level', 'load_inflow',
  'fatigue_rate', 'recovery_rate', 'fitness_growth_rate', 'load_limit',
  'fatigue_limit', 'recovery_limit', 'overtraining_limit', 'fitness_target'
);

REPLACE INTO rita_lemma (lemma, pos, paradigm, stem, gender, anim, aspect, trans, note_ru) VALUES
  ('суперкомпенсация', 'NOUN', 'noun_f', '', 'f', 0, NULL, NULL, 'термин спортивной физиологии'),
  ('перетренированность', 'NOUN', 'noun_f', '', 'f', 0, NULL, NULL, 'термин спортивной физиологии');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:supercompensation', 'object', 'суперкомпенсация', '', '', 'f', 'kb', 'world:dynamics/dk3sport/10', 'kb', NULL),
  ('obj:overtraining', 'object', 'перетренированность', '', '', 'f', 'kb', 'world:dynamics/dk3sport/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:supercompensation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk3sport/10', 'kb'),
  ('obj:overtraining', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk3sport/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:supercompensation', 1, 'essential', 'is_a', 'obj:process', 'суперкомпенсация — временное превышение исходного уровня подготовленности после нагрузки и восстановления', 'world:dynamics/dk3sport/10'),
  ('obj:overtraining', 1, 'essential', 'is_a', 'obj:process', 'перетренированность — состояние снижения работоспособности из-за несоответствия нагрузки и восстановления', 'world:dynamics/dk3sport/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.sport', 'obj:supercompensation', 'world:dynamics/dk3sport/10'),
  ('dom:culture.sport', 'obj:overtraining', 'world:dynamics/dk3sport/10');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:training_cycle', 'тренировочный цикл', 'life', 'тренировочная нагрузка вызывает утомление, затем восстановление и последующий рост подготовленности; исход зависит от соотношения нагрузки и восстановления', 'world:dynamics/dk3sport/10'),
  ('proc:sport_recovery', 'спортивное восстановление', 'life', 'после тренировочной нагрузки уровень утомления уменьшается с заданным сценой темпом восстановления', 'world:dynamics/dk3sport/10'),
  ('proc:supercompensation', 'суперкомпенсация', 'life', 'после восстановления подготовленность спортсмена возрастает до заданного сценой уровня', 'world:dynamics/dk3sport/10'),
  ('proc:overtraining', 'перетренированность', 'failure', 'накопленное утомление пересекает порог, после чего работоспособность снижается и тренировочный цикл должен быть прерван', 'world:dynamics/dk3sport/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:training_cycle', 'agent', 'obj:athlete', 'спортсмен'),
  ('proc:training_cycle', 'object', 'obj:training', 'тренировка'),
  ('proc:sport_recovery', 'agent', 'obj:athlete', 'восстанавливающийся спортсмен'),
  ('proc:supercompensation', 'agent', 'obj:athlete', 'спортсмен после восстановления'),
  ('proc:overtraining', 'agent', 'obj:athlete', 'перетренированный спортсмен');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('training_load', 'training_load', 'тренировочная нагрузка', 'усл. ед.', 1),
  ('fatigue_level', 'fatigue_level', 'уровень утомления', 'усл. ед.', 1),
  ('fitness_level', 'fitness_level', 'уровень подготовленности', 'усл. ед.', 1),
  ('load_inflow', 'load_inflow', 'скорость накопления нагрузки', 'усл. ед./с', 1),
  ('fatigue_rate', 'fatigue_rate', 'скорость утомления', 'усл. ед./с', 1),
  ('recovery_rate', 'recovery_rate', 'скорость восстановления', 'усл. ед./с', 1),
  ('fitness_growth_rate', 'fitness_growth_rate', 'скорость роста подготовленности', 'усл. ед./с', 1),
  ('load_limit', 'load_limit', 'порог нагрузки', 'усл. ед.', 1),
  ('fatigue_limit', 'fatigue_limit', 'порог утомления', 'усл. ед.', 1),
  ('recovery_limit', 'recovery_limit', 'уровень восстановленного состояния', 'усл. ед.', 1),
  ('overtraining_limit', 'overtraining_limit', 'порог перетренированности', 'усл. ед.', 1),
  ('fitness_target', 'fitness_target', 'уровень суперкомпенсации', 'усл. ед.', 1);

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:training_cycle', 1, 'object.training_load', 'object.training_load + object.load_inflow * dt', 'усл. ед.', 'нагрузка накапливается на приток за время; уравнение баланса, общая схема накопления proc:a_accumulation; величины задаются сценой'),
  ('proc:training_cycle', 2, 'agent.fatigue_level', 'agent.fatigue_level + agent.fatigue_rate * dt', 'усл. ед.', 'утомление возрастает под действием тренировочной нагрузки; темп утомления задаётся сценой'),
  ('proc:sport_recovery', 1, 'agent.fatigue_level', 'max(0, agent.fatigue_level - agent.recovery_rate * dt)', 'усл. ед.', 'уровень утомления уменьшается на восстановление за время; общая схема убыли proc:a_depletion; темп задаётся сценой'),
  ('proc:supercompensation', 1, 'agent.fitness_level', 'agent.fitness_level + agent.fitness_growth_rate * dt', 'усл. ед.', 'подготовленность растёт после восстановления; общая схема роста proc:a_growth; темп задаётся сценой');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:training_cycle', 1, 'agent.fatigue_level > agent.overtraining_limit', 'agent', 'перетренирован', 'proc:overtraining', 1, 'перетренированность: утомление {agent.fatigue_level} выше порога {agent.overtraining_limit}'),
  ('proc:training_cycle', 2, 'object.training_load >= object.load_limit', 'object', 'нагружена', 'proc:sport_recovery', 0, 'нагрузка завершена: уровень {object.training_load} достиг порога {object.load_limit}'),
  ('proc:sport_recovery', 1, 'agent.fatigue_level <= agent.recovery_limit', 'agent', 'восстановлен', 'proc:supercompensation', 0, 'восстановление завершено: утомление снизилось до {agent.fatigue_level}'),
  ('proc:supercompensation', 1, 'agent.fitness_level >= agent.fitness_target', 'agent', 'сверхвосстановлен', '', 1, 'суперкомпенсация достигнута: подготовленность {agent.fitness_level}');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:training_cycle', 'is_a', 'proc:a_cycle', 'тренировка, утомление, восстановление и рост подготовленности образуют повторяющуюся последовательность', 'world:dynamics/dk3sport/10'),
  ('proc:training_cycle', 'is_a', 'proc:a_accumulation', 'тренировочная нагрузка накапливается во времени', 'world:dynamics/dk3sport/10'),
  ('proc:training_cycle', 'is_a', 'proc:a_threshold', 'завершение нагрузки определяется достижением заданного порога', 'world:dynamics/dk3sport/10'),
  ('proc:training_cycle', 'concept', 'obj:training', NULL, 'world:dynamics/dk3sport/10'),
  ('proc:training_cycle', 'part_of', 'proc:a_cycle', NULL, 'world:dynamics/dk3sport/10'),
  ('proc:training_cycle', 'causes', 'proc:fatigue', 'нагрузка вызывает утомление спортсмена', 'world:dynamics/dk3sport/10'),
  ('proc:training_cycle', 'causes', 'proc:sport_recovery', 'после нагрузки начинается восстановление', 'world:dynamics/dk3sport/10'),
  ('proc:training_cycle', 'causes', 'proc:overtraining', 'чрезмерное накопление утомления пересекает порог перетренированности', 'world:dynamics/dk3sport/10'),
  ('proc:sport_recovery', 'is_a', 'proc:a_depletion', 'восстановление уменьшает утомление', 'world:dynamics/dk3sport/10'),
  ('proc:sport_recovery', 'concept', 'obj:sport_recovery', NULL, 'world:dynamics/dk3sport/10'),
  ('proc:sport_recovery', 'enables', 'proc:supercompensation', 'восстановление создаёт условие для роста подготовленности', 'world:dynamics/dk3sport/10'),
  ('proc:sport_recovery', 'opposite', 'proc:fatigue', 'восстановление противоположно утомлению', 'world:dynamics/dk3sport/10'),
  ('proc:supercompensation', 'is_a', 'proc:a_growth', 'подготовленность возрастает после восстановления', 'world:dynamics/dk3sport/10'),
  ('proc:supercompensation', 'is_a', 'proc:a_threshold', 'состояние суперкомпенсации фиксируется при достижении целевого уровня', 'world:dynamics/dk3sport/10'),
  ('proc:supercompensation', 'concept', 'obj:supercompensation', NULL, 'world:dynamics/dk3sport/10'),
  ('proc:supercompensation', 'part_of', 'proc:training_cycle', NULL, 'world:dynamics/dk3sport/10'),
  ('proc:supercompensation', 'prevents', 'proc:overtraining', 'достаточное восстановление препятствует накоплению чрезмерного утомления', 'world:dynamics/dk3sport/10'),
  ('proc:overtraining', 'is_a', 'proc:a_threshold', 'перетренированность начинается при переходе порога утомления', 'world:dynamics/dk3sport/10'),
  ('proc:overtraining', 'concept', 'obj:overtraining', NULL, 'world:dynamics/dk3sport/10'),
  ('proc:overtraining', 'prevents', 'proc:training_cycle', 'перетренированность требует прекращения текущей тренировки', 'world:dynamics/dk3sport/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:training_cycle', 'proc:a_cycle', 'object.q', 'object.training_load', 'world:dynamics/dk3sport/10'),
  ('proc:sport_recovery', 'proc:a_depletion', 'object.q', 'agent.fatigue_level', 'world:dynamics/dk3sport/10'),
  ('proc:supercompensation', 'proc:a_growth', 'object.q', 'agent.fitness_level', 'world:dynamics/dk3sport/10'),
  ('proc:overtraining', 'proc:a_threshold', 'object.q', 'agent.fatigue_level', 'world:dynamics/dk3sport/10'),
  ('proc:overtraining', 'proc:a_threshold', 'object.q_limit', 'agent.overtraining_limit', 'world:dynamics/dk3sport/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:athlete', 'готовый', 'утомлённый', 'proc:training_cycle', 'уровень утомления спортсмена достиг порога утомления', 'self.fatigue_level >= self.fatigue_limit', 1, 'world:dynamics/dk3sport/10'),
  ('obj:athlete', 'утомлённый', 'восстановленный', 'proc:sport_recovery', 'уровень утомления снизился до уровня восстановления', 'self.fatigue_level <= self.recovery_limit', 1, 'world:dynamics/dk3sport/10'),
  ('obj:athlete', 'восстановленный', 'сверхвосстановленный', 'proc:supercompensation', 'подготовленность достигла уровня суперкомпенсации', 'self.fitness_level >= self.fitness_target', 1, 'world:dynamics/dk3sport/10'),
  ('obj:athlete', 'утомлённый', 'перетренированный', 'proc:overtraining', 'уровень утомления превысил порог перетренированности', 'self.fatigue_level > self.overtraining_limit', 0, 'world:dynamics/dk3sport/10');
