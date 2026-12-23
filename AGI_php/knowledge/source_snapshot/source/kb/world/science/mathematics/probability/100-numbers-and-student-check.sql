-- Теория вероятностей и статистика: задача 100 — числа и связи для проверки ученика.
-- Новых понятий, событий и шагов истории нет: используются понятия задач 10–70.
-- Метка строк — source = 'world:probability/100'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: школьный курс математики и учебник «Теория вероятностей и математическая статистика».

DELETE FROM rita_relation WHERE source = 'world:probability/100';
DELETE FROM rita_measure WHERE source = 'world:probability/100';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:conditional_probability', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/100', 'kb'),
  ('obj:independent_events', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/100', 'kb'),
  ('obj:dependent_events', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/100', 'kb'),
  ('obj:mutually_exclusive_events', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/100', 'kb'),
  ('obj:sample_space', 'has_part', 'obj:outcome', NULL, 2, 'kb', 'world:probability/100', 'kb'),
  ('obj:bernoulli_trial', 'has_part', 'obj:outcome', NULL, 2, 'kb', 'world:probability/100', 'kb'),
  ('obj:binomial_distribution', 'has_part', 'obj:bernoulli_trial', NULL, 2, 'kb', 'world:probability/100', 'kb'),
  ('obj:expected_value', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/100', 'kb'),
  ('obj:standard_deviation', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:probability/100', 'kb'),
  ('obj:quartile', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:probability/100', 'kb'),
  ('obj:percentile', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:probability/100', 'kb'),
  ('obj:significance_level', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/100', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:probability', 'certain_event_probability_100', 'вероятность достоверного события', 1, 1, '—', 'достоверное событие происходит при каждом опыте', 'kb', 'world:probability/100 — школьный курс математики, раздел «События»'),
  ('obj:probability', 'impossible_event_probability_100', 'вероятность невозможного события', 0, 1, '—', 'невозможное событие не происходит ни при одном опыте', 'kb', 'world:probability/100 — школьный курс математики, раздел «События»'),
  ('obj:probability', 'dice_odd_probability', 'вероятность выпадения нечётного числа на правильной игральной кости', 1, 2, '—', 'три нечётные грани из шести равновозможных граней', 'kb', 'world:probability/100 — школьный курс математики, раздел «Классическое определение вероятности»'),
  ('obj:frequency', 'tails_frequency_example', 'частота выпадения решки в десяти подбрасываниях', 7, 10, '—', 'пример: решка выпала семь раз из десяти подбрасываний', 'kb', 'world:probability/100 — школьный курс математики, раздел «Относительная частота»'),
  ('obj:average', 'example_5_7_9', 'среднее значение ряда пять, семь, девять', 7, 1, '—', 'арифметическое среднее равно (пять плюс семь плюс девять) делённое на три', 'kb', 'world:probability/100 — школьный курс математики, раздел «Среднее арифметическое»'),
  ('obj:range', 'example_2_5_8', 'размах ряда два, пять, восемь', 6, 1, '—', 'размах равен разности между наибольшим и наименьшим значениями', 'kb', 'world:probability/100 — школьный курс математики, раздел «Размах»'),
  ('obj:factorial', 'zero_factorial', 'факториал нуля', 1, 1, '—', 'факториал нуля равен единице по определению', 'kb', 'world:probability/100 — школьный курс математики, раздел «Факториал»'),
  ('obj:permutation', 'four_distinct_items', 'число перестановок четырёх различных предметов', 24, 1, 'шт', 'число перестановок равно факториалу четырёх', 'kb', 'world:probability/100 — школьный курс математики, раздел «Перестановки»'),
  ('obj:combination', 'choose_two_of_five', 'число сочетаний двух предметов из пяти', 10, 1, 'шт', 'порядок выбранных предметов не учитывается', 'kb', 'world:probability/100 — школьный курс математики, раздел «Сочетания»'),
  ('obj:expected_value', 'fair_dice_expected_value', 'математическое ожидание результата правильной игральной кости', 7, 2, '—', 'грани от одного до шести равновероятны', 'kb', 'world:probability/100 — учебник «Теория вероятностей и математическая статистика», раздел «Математическое ожидание»'),
  ('obj:correlation', 'perfect_positive_correlation', 'коэффициент идеальной положительной корреляции', 1, 1, '—', 'две величины связаны точной возрастающей линейной зависимостью', 'kb', 'world:probability/100 — учебник «Теория вероятностей и математическая статистика», раздел «Корреляция»'),
  ('obj:significance_level', 'common_significance_level', 'обычный уровень значимости', 1, 20, '—', 'уровень значимости равен пяти процентам', 'kb', 'world:probability/100 — учебник «Теория вероятностей и математическая статистика», раздел «Проверка гипотез»');
