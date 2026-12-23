-- Динамика обучения, памяти и навыка.
-- Источник строк: world:dynamics/dsoc/10. Числа для сцен задаются явно через --set;
-- неподтверждённые постоянные в картину мира не записываются.

DELETE FROM rita_process WHERE source = 'world:dynamics/dsoc/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dsoc/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dsoc/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dsoc/10';

DELETE FROM rita_process_role WHERE process IN (
  'proc:learning', 'proc:memory_consolidation', 'proc:forgetting', 'proc:repetition',
  'proc:skill_formation', 'proc:habit_formation', 'proc:fatigue', 'proc:rest', 'proc:sleep'
);
DELETE FROM rita_process_rule WHERE process IN ('proc:learning', 'proc:forgetting', 'proc:fatigue', 'proc:rest');
DELETE FROM rita_process_trigger WHERE process IN ('proc:learning', 'proc:forgetting', 'proc:fatigue', 'proc:rest');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:learning', 'обучение', 'social', 'знание накапливается у человека через объяснение, упражнение и проверку; количественная сцена использует приток знания как вход процесса', 'world:dynamics/dsoc/10'),
  ('proc:memory_consolidation', 'закрепление в памяти', 'social', 'изученное знание становится доступным памяти; повторение и сон поддерживают закрепление', 'world:dynamics/dsoc/10'),
  ('proc:forgetting', 'забывание', 'social', 'доступность знания в памяти уменьшается со временем без поддерживающего повторения; кривая Эббингауза описывает такой спад', 'world:dynamics/dsoc/10'),
  ('proc:repetition', 'повторение', 'social', 'повторное воспроизведение изученного поддерживает память и уменьшает вероятность забывания', 'world:dynamics/dsoc/10'),
  ('proc:skill_formation', 'формирование навыка', 'social', 'упражнение превращает знание способа действия в устойчивое умение', 'world:dynamics/dsoc/10'),
  ('proc:habit_formation', 'формирование привычки', 'social', 'повторяющееся действие в сходной ситуации закрепляется как привычный способ поведения; связь относится к обусловливанию', 'world:dynamics/dsoc/10'),
  ('proc:fatigue', 'утомление', 'life', 'при нагрузке запас сил уменьшается и способность продолжать действие снижается', 'world:dynamics/dsoc/10'),
  ('proc:rest', 'отдых', 'life', 'отдых восстанавливает запас сил после нагрузки', 'world:dynamics/dsoc/10'),
  ('proc:sleep', 'сон', 'life', 'сон — стадия восстановления организма и внутренней переработки опыта; количественная длительность здесь не задана', 'world:dynamics/dsoc/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:learning', 'agent', 'obj:human', 'ученик'),
  ('proc:learning', 'object', 'obj:knowledge', 'осваиваемое знание'),
  ('proc:learning', 'medium', 'obj:memory', 'память'),
  ('proc:memory_consolidation', 'agent', 'obj:human', 'ученик'),
  ('proc:memory_consolidation', 'object', 'obj:knowledge', 'закрепляемое знание'),
  ('proc:memory_consolidation', 'medium', 'obj:memory', 'память'),
  ('proc:forgetting', 'agent', 'obj:human', 'человек'),
  ('proc:forgetting', 'object', 'obj:knowledge', 'забываемое знание'),
  ('proc:forgetting', 'medium', 'obj:memory', 'память'),
  ('proc:repetition', 'agent', 'obj:human', 'повторяющий ученик'),
  ('proc:repetition', 'object', 'obj:knowledge', 'повторяемое знание'),
  ('proc:skill_formation', 'agent', 'obj:human', 'ученик'),
  ('proc:skill_formation', 'object', 'obj:skill', 'формируемый навык'),
  ('proc:habit_formation', 'agent', 'obj:human', 'человек'),
  ('proc:habit_formation', 'object', 'obj:conditioning', 'закрепляемая связь'),
  ('proc:fatigue', 'agent', 'obj:human', 'утомляющийся человек'),
  ('proc:fatigue', 'object', 'obj:human', 'организм и его запас сил'),
  ('proc:rest', 'agent', 'obj:human', 'отдыхающий человек'),
  ('proc:rest', 'object', 'obj:human', 'восстанавливающийся организм'),
  ('proc:sleep', 'agent', 'obj:human', 'спящий человек'),
  ('proc:sleep', 'object', 'obj:sleep', 'сон');

-- Балансовые правила без числовых коэффициентов: величины процесса задаются сценой.
REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:learning', 1, 'object.q', 'object.q + object.inflow * dt', '', 'уравнение баланса: запас знания растёт на приток за время; общая схема накопления proc:a_accumulation'),
  ('proc:forgetting', 1, 'object.q', 'max(0, object.q - object.rate * object.q * dt)', '', 'экспоненциальное затухание: убыль пропорциональна оставшемуся; форма кривой забывания по опытам Эббингауза, 1885'),
  ('proc:fatigue', 1, 'object.q', 'max(0, object.q - object.outflow * dt)', '', 'запас сил убывает на расход за время; количественный расход задаётся сценой'),
  ('proc:rest', 1, 'object.q', 'object.q + object.inflow * dt', '', 'восстановление — накопление запаса сил на приток за время; величины задаются сценой');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:learning', 1, 'object.q >= object.q_limit', 'object', 'освоено', 'proc:memory_consolidation', 1, 'знание накоплено до уровня {object.q}'),
  ('proc:forgetting', 1, 'object.q <= object.q_limit', 'object', 'недоступно', '', 1, 'знание ослабло до уровня {object.q}'),
  ('proc:fatigue', 1, 'object.q <= object.q_limit', 'object', 'истощён', '', 1, 'запас сил уменьшился до {object.q}'),
  ('proc:rest', 1, 'object.q >= object.q_limit', 'object', 'восстановлен', '', 1, 'запас сил восстановлен до {object.q}');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:learning', 'is_a', 'proc:a_accumulation', 'обучение накапливает знание', 'world:dynamics/dsoc/10'),
  ('proc:memory_consolidation', 'is_a', 'proc:a_accumulation', 'закрепление увеличивает доступный запас памяти', 'world:dynamics/dsoc/10'),
  ('proc:forgetting', 'is_a', 'proc:a_decay', 'забывание — затухание доступности знания', 'world:dynamics/dsoc/10'),
  ('proc:forgetting', 'opposite', 'proc:memory_consolidation', 'ослабление памяти противоположно закреплению', 'world:dynamics/dsoc/10'),
  ('proc:repetition', 'is_a', 'proc:a_feedback', 'результат воспроизведения поддерживает дальнейшее сохранение', 'world:dynamics/dsoc/10'),
  ('proc:repetition', 'prevents', 'proc:forgetting', 'повторение предотвращает забывание', 'world:dynamics/dsoc/10'),
  ('proc:skill_formation', 'is_a', 'proc:a_growth', 'умение растёт через упражнение', 'world:dynamics/dsoc/10'),
  ('proc:habit_formation', 'is_a', 'proc:a_feedback', 'повторяемое действие закрепляет связь', 'world:dynamics/dsoc/10'),
  ('proc:fatigue', 'is_a', 'proc:a_depletion', 'нагрузка уменьшает запас сил', 'world:dynamics/dsoc/10'),
  ('proc:rest', 'is_a', 'proc:a_accumulation', 'отдых накапливает силы', 'world:dynamics/dsoc/10'),
  ('proc:rest', 'prevents', 'proc:fatigue', 'восстановление предотвращает истощение', 'world:dynamics/dsoc/10'),
  ('proc:sleep', 'is_a', 'proc:a_cycle', 'сон является повторяющейся стадией суточного цикла', 'world:dynamics/dsoc/10'),
  ('proc:skill_formation', 'part_of', 'proc:learning', 'формирование навыка — стадия обучения', 'world:dynamics/dsoc/10'),
  ('proc:memory_consolidation', 'part_of', 'proc:learning', 'закрепление — стадия обучения', 'world:dynamics/dsoc/10'),
  ('proc:repetition', 'enables', 'proc:memory_consolidation', 'повторение поддерживает закрепление', 'world:dynamics/dsoc/10'),
  ('proc:sleep', 'enables', 'proc:memory_consolidation', 'сон создаёт условия для закрепления', 'world:dynamics/dsoc/10'),
  ('proc:learning', 'concept', 'obj:learning', NULL, 'world:dynamics/dsoc/10'),
  ('proc:forgetting', 'concept', 'obj:forgetting', NULL, 'world:dynamics/dsoc/10'),
  ('proc:repetition', 'concept', 'obj:repetition', NULL, 'world:dynamics/dsoc/10'),
  ('proc:skill_formation', 'concept', 'obj:skill', NULL, 'world:dynamics/dsoc/10'),
  ('proc:habit_formation', 'concept', 'obj:conditioning', NULL, 'world:dynamics/dsoc/10'),
  ('proc:sleep', 'concept', 'obj:sleep', NULL, 'world:dynamics/dsoc/10'),
  ('proc:learning', 'event', 'ev:human_learns_new', 'событие узнавания нового', 'world:dynamics/dsoc/10'),
  ('proc:memory_consolidation', 'event', 'ev:memory_keeps', 'событие сохранения в памяти', 'world:dynamics/dsoc/10'),
  ('proc:sleep', 'event', 'ev:human_sleeps', 'событие сна', 'world:dynamics/dsoc/10'),
  ('proc:fatigue', 'event', 'ev:human_tired', 'событие утомления', 'world:dynamics/dsoc/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:learning', 'proc:a_accumulation', 'object.q', 'object.q', 'world:dynamics/dsoc/10'),
  ('proc:learning', 'proc:a_accumulation', 'object.inflow', 'object.inflow', 'world:dynamics/dsoc/10'),
  ('proc:forgetting', 'proc:a_decay', 'object.q', 'object.q', 'world:dynamics/dsoc/10'),
  ('proc:forgetting', 'proc:a_decay', 'object.rate', 'object.rate', 'world:dynamics/dsoc/10'),
  ('proc:fatigue', 'proc:a_depletion', 'object.q', 'object.q', 'world:dynamics/dsoc/10'),
  ('proc:rest', 'proc:a_accumulation', 'object.q', 'object.q', 'world:dynamics/dsoc/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:knowledge', 'неосвоенное', 'освоенное', 'proc:learning', 'накопленный запас знания достиг порога', 'self.q >= self.q_limit', 0, 'world:dynamics/dsoc/10'),
  ('obj:knowledge', 'доступное', 'недоступное', 'proc:forgetting', 'доступность знания уменьшилась до порога', 'self.q <= self.q_limit', 1, 'world:dynamics/dsoc/10'),
  ('obj:skill', 'несформированный', 'сформированный', 'proc:skill_formation', 'повторная практика закрепила способ действия', '', 0, 'world:dynamics/dsoc/10'),
  ('obj:human', 'бодрствующий', 'спящий', 'proc:sleep', 'человек перешёл в состояние сна', '', 1, 'world:dynamics/dsoc/10'),
  ('obj:human', 'утомлённый', 'восстановленный', 'proc:rest', 'запас сил восстановился отдыхом', 'self.q >= self.q_limit', 1, 'world:dynamics/dsoc/10');
