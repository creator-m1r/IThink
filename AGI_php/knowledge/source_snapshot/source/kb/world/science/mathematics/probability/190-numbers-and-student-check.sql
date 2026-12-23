-- Теория вероятностей и статистика: задача 190 — числа и связи для проверки ученика.
-- Новых понятий нет: используются понятия задач 10–180.
-- Метка строк — source = 'world:probability/190'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: школьный курс математики и учебник «Теория вероятностей и математическая статистика».

DELETE FROM rita_relation WHERE source = 'world:probability/190';
DELETE FROM rita_measure WHERE source = 'world:probability/190';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:expected_value', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:probability/190', 'kb'),
  ('obj:standard_deviation', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/190', 'kb'),
  ('obj:quartile', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/190', 'kb'),
  ('obj:median', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:probability/190', 'kb'),
  ('obj:variance', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/190', 'kb'),
  ('obj:frequency', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:probability/190', 'kb'),
  ('obj:confidence_level', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/190', 'kb'),
  ('obj:posterior_probability', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:probability/190', 'kb'),
  ('obj:prior_probability', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:probability/190', 'kb'),
  ('obj:random_sample', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:probability/190', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:probability', 'dice_sum_seven_probability', 'вероятность суммы семь при двух бросках правильной игральной кости', 1, 6, '—', 'шесть упорядоченных пар из тридцати шести дают сумму семь', 'kb', 'world:probability/190 — школьный курс математики, раздел «Сложение вероятностей»'),
  ('obj:probability', 'two_sixes_probability', 'вероятность выпадения двух шестёрок при двух бросках правильной игральной кости', 1, 36, '—', 'броски независимы, одна благоприятная пара из тридцати шести', 'kb', 'world:probability/190 — школьный курс математики, раздел «Умножение вероятностей»'),
  ('obj:probability', 'at_least_one_six_probability', 'вероятность хотя бы одной шестёрки при двух бросках правильной игральной кости', 11, 36, '—', 'дополнение к событию, при котором шестёрка не выпала ни разу', 'kb', 'world:probability/190 — школьный курс математики, раздел «Противоположное событие»'),
  ('obj:probability', 'two_heads_four_tosses_probability', 'вероятность двух орлов в четырёх подбрасываниях симметричной монеты', 3, 8, '—', 'шесть благоприятных последовательностей из шестнадцати равновозможных', 'kb', 'world:probability/190 — школьный курс математики, раздел «Схема Бернулли»'),
  ('obj:probability', 'three_successes_five_trials_probability', 'вероятность трёх успехов в пяти независимых испытаниях с вероятностью успеха одна вторая', 5, 16, '—', 'десять последовательностей успехов из тридцати двух равновозможных', 'kb', 'world:probability/190 — учебник «Теория вероятностей и математическая статистика», раздел «Биномиальная схема»'),
  ('obj:expected_value', 'fair_coin_binary_expected_value', 'математическое ожидание результата симметричной монеты', 1, 2, '—', 'орлу приписано значение один, решке — значение ноль', 'kb', 'world:probability/190 — учебник «Теория вероятностей и математическая статистика», раздел «Математическое ожидание»'),
  ('obj:variance', 'fair_coin_binary_variance', 'дисперсия результата симметричной монеты', 1, 4, '—', 'орлу приписано значение один, решке — значение ноль', 'kb', 'world:probability/190 — учебник «Теория вероятностей и математическая статистика», раздел «Дисперсия»'),
  ('obj:standard_deviation', 'fair_coin_binary_standard_deviation', 'стандартное отклонение результата симметричной монеты', 1, 2, '—', 'орлу приписано значение один, решке — значение ноль', 'kb', 'world:probability/190 — учебник «Теория вероятностей и математическая статистика», раздел «Стандартное отклонение»'),
  ('obj:frequency', 'heads_frequency_twenty_tosses', 'относительная частота орла в двадцати подбрасываниях', 3, 10, '—', 'орёл выпал шесть раз из двадцати подбрасываний', 'kb', 'world:probability/190 — школьный курс математики, раздел «Относительная частота»'),
  ('obj:sample_mean', 'sample_mean_four_six_eight', 'выборочное среднее ряда четыре, шесть, восемь', 6, 1, '—', 'среднее арифметическое трёх значений равно шести', 'kb', 'world:probability/190 — школьный курс математики, раздел «Среднее арифметическое»'),
  ('obj:sample_variance', 'sample_variance_two_four_six', 'выборочная дисперсия ряда два, четыре, шесть', 8, 3, '—', 'использована формула с делением суммы квадратов отклонений на число наблюдений минус один', 'kb', 'world:probability/190 — учебник «Теория вероятностей и математическая статистика», раздел «Выборочная дисперсия»'),
  ('obj:median', 'median_two_seven_ten', 'медиана ряда два, семь, десять', 7, 1, '—', 'ряд упорядочен и содержит три значения, поэтому медиана равна центральному значению', 'kb', 'world:probability/190 — школьный курс математики, раздел «Медиана»');
