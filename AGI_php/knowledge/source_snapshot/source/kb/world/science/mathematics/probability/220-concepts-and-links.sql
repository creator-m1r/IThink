-- Теория вероятностей: задача 220 — значения и связи для понятий вероятностных распределений.
-- Метка строк: world:probability/220.

DELETE FROM rita_relation WHERE source = 'world:probability/220';
DELETE FROM rita_essence WHERE source = 'world:probability/220';
DELETE FROM rita_domain_member WHERE source = 'world:probability/220';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:negative_binomial_distribution', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/220', 'kb'),
  ('obj:multinomial_distribution', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/220', 'kb'),
  ('obj:hypergeometric_distribution', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/220', 'kb'),
  ('obj:chi_square_distribution', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/220', 'kb'),
  ('obj:f_distribution', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/220', 'kb'),
  ('obj:gamma_distribution', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/220', 'kb'),
  ('obj:beta_distribution', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/220', 'kb'),
  ('obj:weibull_distribution', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/220', 'kb'),
  ('obj:lognormal_distribution', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/220', 'kb'),
  ('obj:conditional_independence', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:probability/220', 'kb'),
  ('obj:joint_probability', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/220', 'kb'),
  ('obj:random_measure', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:probability/220', 'kb'),
  ('obj:levy_process', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:probability/220', 'kb'),
  ('obj:stopping_time', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/220', 'kb'),
  ('obj:ergodic_process', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:probability/220', 'kb'),
  ('obj:distribution', 'disjoint', 'obj:random_process', NULL, 1, 'kb', 'world:probability/220', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:negative_binomial_distribution', 2, 'fact', 'fact', '', 'Отрицательное биномиальное распределение описывает число неудач до заданного числа успехов.', 'world:probability/220'),
  ('obj:multinomial_distribution', 2, 'fact', 'fact', '', 'Мультиномиальное распределение описывает числа исходов нескольких категорий в серии испытаний.', 'world:probability/220'),
  ('obj:hypergeometric_distribution', 3, 'fact', 'fact', '', 'Гипергеометрическое распределение не предполагает возвращения выбранного элемента в совокупность.', 'world:probability/220'),
  ('obj:chi_square_distribution', 2, 'fact', 'fact', '', 'Распределение хи-квадрат зависит от числа степеней свободы.', 'world:probability/220'),
  ('obj:f_distribution', 2, 'fact', 'fact', '', 'Распределение Фишера используют при сравнении дисперсий.', 'world:probability/220'),
  ('obj:gamma_distribution', 2, 'fact', 'fact', '', 'Гамма-распределение принимает только неотрицательные значения.', 'world:probability/220'),
  ('obj:beta_distribution', 2, 'fact', 'fact', '', 'Бета-распределение принимает значения от нуля до единицы.', 'world:probability/220'),
  ('obj:weibull_distribution', 2, 'fact', 'fact', '', 'Распределение Вейбулла применяют для моделирования времени до отказа.', 'world:probability/220'),
  ('obj:lognormal_distribution', 2, 'fact', 'fact', '', 'Логнормальное распределение имеет положительную случайную величину.', 'world:probability/220'),
  ('obj:conditional_independence', 2, 'fact', 'fact', '', 'Условная независимость может нарушаться без учёта фиксированного условия.', 'world:probability/220'),
  ('obj:joint_probability', 2, 'fact', 'fact', '', 'Совместная вероятность не превышает вероятность каждого события в ней.', 'world:probability/220'),
  ('obj:rejection_sampling', 2, 'fact', 'fact', '', 'Отбраковочная выборка принимает или отклоняет предложенное значение по правилу отбора.', 'world:probability/220'),
  ('obj:importance_sampling', 2, 'fact', 'fact', '', 'Выборка по важности корректирует вклад наблюдения весом.', 'world:probability/220'),
  ('obj:metropolis_hastings_method', 3, 'fact', 'fact', '', 'Метод Метрополиса — Гастингса принимает переход с вероятностью, зависящей от отношения плотностей.', 'world:probability/220'),
  ('obj:random_measure', 2, 'fact', 'fact', '', 'Случайная мера отображает исходы в меры.', 'world:probability/220'),
  ('obj:levy_process', 2, 'fact', 'fact', '', 'Процесс Леви имеет независимые и стационарные приращения.', 'world:probability/220'),
  ('obj:stopping_time', 2, 'fact', 'fact', '', 'Момент остановки определяется информацией, доступной к этому моменту.', 'world:probability/220'),
  ('obj:ergodic_process', 2, 'fact', 'fact', '', 'Эргодический процесс позволяет оценивать среднее по ансамблю длительным наблюдением одной траектории.', 'world:probability/220');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.mathematics.probability', 'obj:negative_binomial_distribution', 'world:probability/220'),
  ('dom:science.mathematics.probability', 'obj:multinomial_distribution', 'world:probability/220'),
  ('dom:science.mathematics.probability', 'obj:hypergeometric_distribution', 'world:probability/220'),
  ('dom:science.mathematics.probability', 'obj:chi_square_distribution', 'world:probability/220'),
  ('dom:science.mathematics.probability', 'obj:f_distribution', 'world:probability/220'),
  ('dom:science.mathematics.probability', 'obj:gamma_distribution', 'world:probability/220'),
  ('dom:science.mathematics.probability', 'obj:beta_distribution', 'world:probability/220'),
  ('dom:science.mathematics.probability', 'obj:weibull_distribution', 'world:probability/220'),
  ('dom:science.mathematics.probability', 'obj:lognormal_distribution', 'world:probability/220'),
  ('dom:science.mathematics.probability', 'obj:conditional_independence', 'world:probability/220'),
  ('dom:science.mathematics.probability', 'obj:joint_probability', 'world:probability/220'),
  ('dom:science.mathematics.probability', 'obj:rejection_sampling', 'world:probability/220'),
  ('dom:science.mathematics.probability', 'obj:importance_sampling', 'world:probability/220'),
  ('dom:science.mathematics.probability', 'obj:metropolis_hastings_method', 'world:probability/220'),
  ('dom:science.mathematics.probability', 'obj:random_measure', 'world:probability/220'),
  ('dom:science.mathematics.probability', 'obj:levy_process', 'world:probability/220'),
  ('dom:science.mathematics.probability', 'obj:stopping_time', 'world:probability/220'),
  ('dom:science.mathematics.probability', 'obj:ergodic_process', 'world:probability/220');
