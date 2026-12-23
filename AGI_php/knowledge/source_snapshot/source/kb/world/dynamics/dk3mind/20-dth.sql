-- Динамика внимания и памяти: отбор значимого, запоминание, забывание, повторение и привычка.
-- Процессы обучения, забывания, повторения и привычки принадлежат dsoc; здесь только связи к ним.
-- Метка строк: world:dynamics/dk3mind/20.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk3mind/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3mind/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3mind/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3mind/20';
DELETE FROM rita_process_role WHERE process IN (
  'proc:attention_selection', 'proc:memorization', 'proc:habit_cue',
  'proc:habit_routine', 'proc:habit_reward'
);
DELETE FROM rita_process_rule WHERE process IN ('proc:attention_selection', 'proc:memorization');
DELETE FROM rita_process_trigger WHERE process IN ('proc:attention_selection', 'proc:memorization');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:attention_selection', 'отбор внимания', 'social', 'внимание выбирает из множества стимулов тот, чья значимость достигает порога отбора', 'world:dynamics/dk3mind/20'),
  ('proc:memorization', 'запоминание', 'social', 'значимый материал накапливается в памяти до состояния доступного воспоминания; повторение поддерживает этот запас', 'world:dynamics/dk3mind/20'),
  ('proc:habit_cue', 'сигнал привычки', 'social', 'сходная ситуация или сигнал запускает связанную с ним последовательность действия', 'world:dynamics/dk3mind/20'),
  ('proc:habit_routine', 'рутина привычки', 'social', 'действие повторяется в ответ на связанный сигнал и становится устойчивой последовательностью', 'world:dynamics/dk3mind/20'),
  ('proc:habit_reward', 'результат привычки', 'social', 'результат действия закрепляет связь сигнала с повторяемой последовательностью', 'world:dynamics/dk3mind/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:attention_selection', 'agent', 'obj:human', 'человек'),
  ('proc:attention_selection', 'object', 'obj:activity', 'стимул'),
  ('proc:attention_selection', 'medium', 'obj:attention', 'внимание'),
  ('proc:memorization', 'agent', 'obj:human', 'запоминающий человек'),
  ('proc:memorization', 'object', 'obj:knowledge', 'запоминаемое знание'),
  ('proc:memorization', 'medium', 'obj:memory', 'память'),
  ('proc:habit_cue', 'agent', 'obj:human', 'человек'),
  ('proc:habit_cue', 'object', 'obj:activity', 'ситуация или сигнал'),
  ('proc:habit_cue', 'medium', 'obj:conditioning', 'связь обусловливания'),
  ('proc:habit_routine', 'agent', 'obj:human', 'действующий человек'),
  ('proc:habit_routine', 'object', 'obj:activity', 'повторяемое действие'),
  ('proc:habit_routine', 'medium', 'obj:conditioning', 'связь обусловливания'),
  ('proc:habit_reward', 'agent', 'obj:human', 'человек'),
  ('proc:habit_reward', 'object', 'obj:conditioning', 'закрепляемая связь'),
  ('proc:habit_reward', 'medium', 'obj:activity', 'результат действия');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:attention_selection', 1, 'object.q', 'medium.salience', '', 'значимость стимула задаёт текущую величину отбора; значение значимости задаётся сценой'),
  ('proc:memorization', 1, 'object.q', 'object.q + object.inflow * dt', '', 'запас доступности знания увеличивается на приток за время; уравнение баланса, без универсального коэффициента');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:attention_selection', 1, 'object.q >= object.q_limit', 'object', 'выделен', 'proc:memorization', 1, 'стимул отобран вниманием: значимость {object.q} достигла порога {object.q_limit}'),
  ('proc:memorization', 1, 'object.q >= object.q_limit', 'object', 'запомнено', 'proc:memory_consolidation', 1, 'знание запомнено: доступность достигла {object.q}');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:attention_selection', 'is_a', 'proc:a_threshold', 'отбор происходит при достижении порога значимости', 'world:dynamics/dk3mind/20'),
  ('proc:attention_selection', 'concept', 'obj:attention', 'процесс назван понятием внимания', 'world:dynamics/dk3mind/20'),
  ('proc:attention_selection', 'causes', 'proc:memorization', 'отобранный материал становится доступным запоминанию', 'world:dynamics/dk3mind/20'),
  ('proc:attention_selection', 'enables', 'proc:learning', 'внимание создаёт условие для обучения', 'world:dynamics/dk3mind/20'),
  ('proc:memorization', 'is_a', 'proc:a_accumulation', 'доступность знания накапливается в памяти', 'world:dynamics/dk3mind/20'),
  ('proc:memorization', 'is_a', 'proc:a_threshold', 'запоминание завершается при достижении порога доступности', 'world:dynamics/dk3mind/20'),
  ('proc:memorization', 'part_of', 'proc:learning', 'запоминание — стадия обучения', 'world:dynamics/dk3mind/20'),
  ('proc:memorization', 'causes', 'proc:memory_consolidation', 'запоминание передаёт знание на закрепление', 'world:dynamics/dk3mind/20'),
  ('proc:memorization', 'concept', 'obj:memory', 'процесс относится к памяти', 'world:dynamics/dk3mind/20'),
  ('proc:repetition', 'causes', 'proc:memorization', 'повторное воспроизведение поддерживает новое запоминание', 'world:dynamics/dk3mind/20'),
  ('proc:repetition', 'enables', 'proc:habit_routine', 'повторение создаёт условия устойчивой последовательности', 'world:dynamics/dk3mind/20'),
  ('proc:forgetting', 'opposite', 'proc:memorization', 'забывание направлено противоположно запоминанию', 'world:dynamics/dk3mind/20'),
  ('proc:habit_cue', 'is_a', 'proc:a_change', 'сигнал меняет готовность к действию', 'world:dynamics/dk3mind/20'),
  ('proc:habit_routine', 'is_a', 'proc:a_cycle', 'рутина воспроизводит последовательность действий', 'world:dynamics/dk3mind/20'),
  ('proc:habit_reward', 'is_a', 'proc:a_feedback', 'результат действия усиливает связь', 'world:dynamics/dk3mind/20'),
  ('proc:habit_cue', 'part_of', 'proc:habit_formation', 'сигнал — первая стадия формирования привычки', 'world:dynamics/dk3mind/20'),
  ('proc:habit_routine', 'part_of', 'proc:habit_formation', 'рутина — стадия формирования привычки', 'world:dynamics/dk3mind/20'),
  ('proc:habit_reward', 'part_of', 'proc:habit_formation', 'результат — стадия формирования привычки', 'world:dynamics/dk3mind/20'),
  ('proc:habit_cue', 'causes', 'proc:habit_routine', 'сигнал запускает рутину', 'world:dynamics/dk3mind/20'),
  ('proc:habit_routine', 'causes', 'proc:habit_reward', 'рутина приводит к результату', 'world:dynamics/dk3mind/20'),
  ('proc:habit_reward', 'enables', 'proc:habit_formation', 'результат закрепляет привычку', 'world:dynamics/dk3mind/20'),
  ('proc:habit_formation', 'concept', 'obj:conditioning', 'формирование привычки относится к обусловливанию', 'world:dynamics/dk3mind/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:attention_selection', 'proc:a_threshold', 'object.q', 'medium.salience', 'world:dynamics/dk3mind/20'),
  ('proc:attention_selection', 'proc:a_threshold', 'object.q_limit', 'object.q_limit', 'world:dynamics/dk3mind/20'),
  ('proc:memorization', 'proc:a_accumulation', 'object.q', 'object.q', 'world:dynamics/dk3mind/20'),
  ('proc:memorization', 'proc:a_accumulation', 'object.inflow', 'object.inflow', 'world:dynamics/dk3mind/20'),
  ('proc:habit_routine', 'proc:a_cycle', 'object.q', 'medium.repetition', 'world:dynamics/dk3mind/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:activity', 'невыделенный', 'выделенный', 'proc:attention_selection', 'значимость стимула достигла порога отбора', 'self.q >= self.q_limit', 1, 'world:dynamics/dk3mind/20'),
  ('obj:knowledge', 'не запомнено', 'запомнено', 'proc:memorization', 'доступность знания достигла порога запоминания', 'self.q >= self.q_limit', 1, 'world:dynamics/dk3mind/20'),
  ('obj:conditioning', 'несвязанное', 'сигнал', 'proc:habit_cue', 'ситуация стала сигналом действия', '', 0, 'world:dynamics/dk3mind/20'),
  ('obj:conditioning', 'сигнал', 'рутина', 'proc:habit_routine', 'действие повторилось в связанной ситуации', '', 0, 'world:dynamics/dk3mind/20'),
  ('obj:conditioning', 'рутина', 'привычка', 'proc:habit_reward', 'результат закрепил связь сигнала и действия', '', 0, 'world:dynamics/dk3mind/20');
