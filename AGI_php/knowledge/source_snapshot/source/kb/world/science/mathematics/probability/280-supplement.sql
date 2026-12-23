-- Теория вероятностей: задача 280 — дополнительные значения и связи.
-- Источники: учебник «Теория вероятностей и математическая статистика»; Encyclopaedia Britannica.

DELETE FROM rita_relation WHERE source = 'world:probability/280';
DELETE FROM rita_essence WHERE source = 'world:probability/280';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:stationary_random_process', 'has_part', 'obj:random_variable', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:stationary_random_process', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:transition_probability_matrix', 'has_part', 'obj:markov_transition_kernel', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:transition_probability_matrix', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:communicating_class', 'has_part', 'obj:recurrent_state', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:recurrent_state', 'disjoint', 'obj:transient_state', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:recurrent_state', 'disjoint', 'obj:absorbing_markov_state', NULL, 2, 'kb', 'world:probability/280', 'kb'),
  ('obj:transient_state', 'disjoint', 'obj:absorbing_markov_state', NULL, 3, 'kb', 'world:probability/280', 'kb'),
  ('obj:recurrent_state', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:transient_state', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:absorbing_markov_state', 'has_quality', 'obj:probability', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:mixing_time', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:autocorrelation', 'has_quality', 'obj:correlation', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:autocovariance', 'has_quality', 'obj:covariance', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:partial_correlation', 'has_quality', 'obj:correlation', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:autocorrelation', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:autocovariance', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:partial_correlation', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:kernel_estimator', 'has_part', 'obj:distribution', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:kernel_estimator', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:method_of_moments', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:maximum_likelihood_method', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:bayesian_inference', 'has_part', 'obj:conditional_probability', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:bayesian_inference', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:probability/280', 'kb'),
  ('obj:markov_transition_kernel', 'made_of', 'obj:probability', NULL, 1, 'kb', 'world:probability/280', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:stationary_random_process', 2, 'fact', 'fact', '', 'Стационарный случайный процесс имеет вероятностные свойства, не меняющиеся при сдвиге времени.', 'world:probability/280'),
  ('obj:transition_probability_matrix', 2, 'fact', 'fact', '', 'Переходная вероятностная матрица задаёт вероятность каждого следующего состояния по текущему состоянию.', 'world:probability/280'),
  ('obj:communicating_class', 2, 'fact', 'fact', '', 'Сообщающийся класс содержит состояния, достижимые друг из друга.', 'world:probability/280'),
  ('obj:recurrent_state', 2, 'fact', 'fact', '', 'Возвратное состояние посещается снова с вероятностью один.', 'world:probability/280'),
  ('obj:transient_state', 2, 'fact', 'fact', '', 'Переходное состояние может остаться без последующего посещения.', 'world:probability/280'),
  ('obj:absorbing_markov_state', 2, 'fact', 'fact', '', 'Поглощающее марковское состояние после достижения сохраняется на всех последующих шагах.', 'world:probability/280'),
  ('obj:mixing_time', 2, 'fact', 'fact', '', 'Время перемешивания измеряет число шагов до приближения распределения к стационарному.', 'world:probability/280'),
  ('obj:autocorrelation', 2, 'fact', 'fact', '', 'Автокорреляция сравнивает значения одного процесса в разные моменты времени.', 'world:probability/280'),
  ('obj:autocovariance', 2, 'fact', 'fact', '', 'Автоковариация измеряет совместное отклонение значений одного процесса в разные моменты времени.', 'world:probability/280'),
  ('obj:partial_correlation', 2, 'fact', 'fact', '', 'Частичная корреляция измеряет связь двух величин после устранения влияния других величин.', 'world:probability/280'),
  ('obj:kernel_estimator', 2, 'fact', 'fact', '', 'Ядерная статистическая оценка сглаживает наблюдения с помощью ядра.', 'world:probability/280'),
  ('obj:method_of_moments', 2, 'fact', 'fact', '', 'Метод моментов оценивает параметры по равенству выборочных и теоретических моментов.', 'world:probability/280'),
  ('obj:maximum_likelihood_method', 2, 'fact', 'fact', '', 'Метод максимального правдоподобия выбирает параметры, при которых наблюдённые данные наиболее правдоподобны.', 'world:probability/280'),
  ('obj:bayesian_inference', 2, 'fact', 'fact', '', 'Байесовский вывод обновляет распределение параметров с помощью данных и априорной информации.', 'world:probability/280'),
  ('obj:markov_transition_kernel', 2, 'fact', 'fact', '', 'Переходное марковское ядро задаёт распределение следующего состояния по текущему состоянию.', 'world:probability/280');
