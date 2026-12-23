-- Динамика психики: мотивация к цели, накопление стресса и порог выгорания.
-- Численные параметры сцен задаются через --set: универсальные коэффициенты не установлены.
-- Метка строк: world:dynamics/dk3mind/30.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk3mind/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3mind/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3mind/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3mind/30';

DELETE FROM rita_process_role WHERE process IN (
  'proc:goal_motivation', 'proc:psych_stress', 'proc:burnout'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:goal_motivation', 'proc:psych_stress', 'proc:burnout'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:goal_motivation', 'proc:psych_stress', 'proc:burnout'
);
DELETE FROM rita_process_verb WHERE process IN (
  'proc:goal_motivation', 'proc:psych_stress', 'proc:burnout'
);

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:goal_motivation', 'мотивация к цели', 'social', 'мотивация направляет усилие человека к психологической цели; продвижение сравнивается с заданным результатом', 'world:dynamics/dk3mind/30'),
  ('proc:psych_stress', 'накопление психического стресса', 'social', 'требования и нагрузка накапливают психическое напряжение, а восстановление уменьшает его; при переходе порога возможно выгорание', 'world:dynamics/dk3mind/30'),
  ('proc:burnout', 'выгорание', 'social', 'длительное накопление стресса и истощение сил переводят человека в состояние выгорания', 'world:dynamics/dk3mind/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:goal_motivation', 'agent', 'obj:human', 'человек, направляющий усилие'),
  ('proc:goal_motivation', 'object', 'obj:psychological_goal', 'цель'),
  ('proc:psych_stress', 'agent', 'obj:human', 'человек, испытывающий нагрузку'),
  ('proc:psych_stress', 'object', 'obj:stress', 'накапливаемый стресс'),
  ('proc:burnout', 'object', 'obj:human', 'человек в состоянии выгорания');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:goal_motivation', 1, 'object.progress', 'object.progress + agent.drive * dt', '', 'продвижение к цели увеличивается на направленное усилие за шаг; качественная модель сцены, численное усилие задаётся сценой'),
  ('proc:psych_stress', 1, 'object.q', 'max(0, object.q + (object.inflow - object.outflow) * dt)', '', 'стресс меняется на разность нагрузки и восстановления; уравнение баланса величины, количественные потоки задаются сценой');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:goal_motivation', 1, 'object.progress >= object.q_limit', 'object', 'достигнута', '', 1, 'цель достигнута: продвижение {object.progress} достигло требуемого уровня {object.q_limit}'),
  ('proc:psych_stress', 1, 'object.q >= object.q_limit', 'object', 'перегружен', 'proc:burnout', 1, 'стресс достиг порога {object.q_limit}: начинается выгорание');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:goal_motivation', 'is_a', 'proc:a_feedback', 'оценка продвижения к цели влияет на дальнейшее направленное усилие', 'world:dynamics/dk3mind/30'),
  ('proc:goal_motivation', 'is_a', 'proc:a_accumulation', 'результат продвижения накапливается до цели', 'world:dynamics/dk3mind/30'),
  ('proc:goal_motivation', 'is_a', 'proc:a_threshold', 'накопленное продвижение переходит порог достижения цели', 'world:dynamics/dk3mind/30'),
  ('proc:goal_motivation', 'concept', 'obj:motivation', 'мотивация направляет поведение к цели и поддерживает усилие; world:psychology/10', 'world:dynamics/dk3mind/30'),
  ('proc:goal_motivation', 'causes', 'proc:psych_stress', 'длительное направленное усилие может сопровождаться нагрузкой и стрессом', 'world:dynamics/dk3mind/30'),
  ('proc:psych_stress', 'is_a', 'proc:a_accumulation', 'нагрузка накапливает стресс, восстановление уменьшает его', 'world:dynamics/dk3mind/30'),
  ('proc:psych_stress', 'is_a', 'proc:a_threshold', 'накопленный стресс переходит порог перегрузки', 'world:dynamics/dk3mind/30'),
  ('proc:psych_stress', 'concept', 'obj:stress', 'стресс — состояние напряжения в ответ на требования; world:psychology/10', 'world:dynamics/dk3mind/30'),
  ('proc:psych_stress', 'causes', 'proc:burnout', 'переход накопленного стресса через порог запускает выгорание', 'world:dynamics/dk3mind/30'),
  ('proc:psych_stress', 'prevents', 'proc:rest', 'стрессовая нагрузка препятствует восстановлению сил', 'world:dynamics/dk3mind/30'),
  ('proc:burnout', 'is_a', 'proc:a_threshold', 'длительное истощение становится состоянием при переходе порога', 'world:dynamics/dk3mind/30'),
  ('proc:burnout', 'concept', 'obj:burnout', 'выгорание связано с длительным стрессом и истощением; world:psychology/160', 'world:dynamics/dk3mind/30'),
  ('proc:burnout', 'opposite', 'proc:rest', 'восстановление сил противоположно истощению при выгорании', 'world:dynamics/dk3mind/30'),
  ('proc:rest', 'enables', 'proc:burnout', 'отдых создаёт условия для выхода из выгорания', 'world:dynamics/dk3mind/30'),
  ('proc:fatigue', 'causes', 'proc:burnout', 'истощение запаса сил может привести к выгоранию при длительном стрессе', 'world:dynamics/dk3mind/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:goal_motivation', 'proc:a_accumulation', 'object.q', 'object.progress', 'world:dynamics/dk3mind/30'),
  ('proc:goal_motivation', 'proc:a_accumulation', 'object.inflow', 'agent.drive', 'world:dynamics/dk3mind/30'),
  ('proc:psych_stress', 'proc:a_accumulation', 'object.q', 'object.q', 'world:dynamics/dk3mind/30'),
  ('proc:psych_stress', 'proc:a_accumulation', 'object.inflow', 'object.inflow', 'world:dynamics/dk3mind/30'),
  ('proc:psych_stress', 'proc:a_accumulation', 'object.outflow', 'object.outflow', 'world:dynamics/dk3mind/30'),
  ('proc:psych_stress', 'proc:a_threshold', 'object.q_limit', 'object.q_limit', 'world:dynamics/dk3mind/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:psychological_goal', 'не достигнутая', 'достигнутая', 'proc:goal_motivation', 'продвижение человека достигло требуемого результата цели', 'self.progress >= self.q_limit', 0, 'world:dynamics/dk3mind/30'),
  ('obj:human', 'спокойный', 'перегруженный', 'proc:psych_stress', 'накопленный стресс достиг порога перегрузки', 'self.stress >= self.stress_limit', 1, 'world:dynamics/dk3mind/30'),
  ('obj:human', 'перегруженный', 'выгоревший', 'proc:burnout', 'длительное напряжение привело к истощению и выгоранию', '', 1, 'world:dynamics/dk3mind/30');

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:goal_motivation', 'стремиться'), ('proc:goal_motivation', 'достигать'), ('proc:goal_motivation', 'добиваться'),
  ('proc:psych_stress', 'напрягаться'), ('proc:psych_stress', 'перегружаться'), ('proc:psych_stress', 'накапливаться'),
  ('proc:burnout', 'выгорать'), ('proc:burnout', 'истощаться');
