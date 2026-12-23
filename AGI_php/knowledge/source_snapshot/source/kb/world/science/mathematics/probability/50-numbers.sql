-- Теория вероятностей и статистика: задача 50 — числовые примеры и связи для проверки ученика.
-- Новых понятий и событий нет: используются понятия задач 10–30.
-- Метка строк — source = 'world:probability/50'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: школьный курс математики и учебник «Теория вероятностей и математическая статистика».

DELETE FROM rita_relation WHERE source = 'world:probability/50';
DELETE FROM rita_measure WHERE source = 'world:probability/50';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:probability_theory', 'has_part', 'obj:random_event', NULL, 1, 'kb', 'world:probability/50', 'kb'),
  ('obj:probability_theory', 'has_part', 'obj:probability', NULL, 2, 'kb', 'world:probability/50', 'kb'),
  ('obj:probability_theory', 'has_part', 'obj:experiment', NULL, 3, 'kb', 'world:probability/50', 'kb'),
  ('obj:probability_theory', 'has_part', 'obj:outcome', NULL, 4, 'kb', 'world:probability/50', 'kb'),
  ('obj:statistics', 'has_part', 'obj:frequency', NULL, 1, 'kb', 'world:probability/50', 'kb'),
  ('obj:statistics', 'has_part', 'obj:average', NULL, 2, 'kb', 'world:probability/50', 'kb'),
  ('obj:statistics', 'has_part', 'obj:median', NULL, 3, 'kb', 'world:probability/50', 'kb'),
  ('obj:statistics', 'has_part', 'obj:statistical_mode', NULL, 4, 'kb', 'world:probability/50', 'kb'),
  ('obj:statistics', 'has_part', 'obj:sample', NULL, 5, 'kb', 'world:probability/50', 'kb'),
  ('obj:statistics', 'has_part', 'obj:variance', NULL, 6, 'kb', 'world:probability/50', 'kb'),
  ('obj:coin', 'used_for', 'act:count', NULL, 1, 'kb', 'world:probability/50', 'kb'),
  ('obj:dice', 'used_for', 'act:count', NULL, 1, 'kb', 'world:probability/50', 'kb'),
  ('obj:permutation', 'used_for', 'act:count', NULL, 1, 'kb', 'world:probability/50', 'kb'),
  ('obj:combination', 'used_for', 'act:count', NULL, 1, 'kb', 'world:probability/50', 'kb'),
  ('obj:factorial', 'used_for', 'act:count', NULL, 1, 'kb', 'world:probability/50', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:probability', 'coin_heads_probability', 'вероятность выпадения орла при подбрасывании симметричной монеты', 1, 2, '—', 'одна из двух равновозможных сторон; монета считается симметричной', 'kb', 'world:probability/50 — школьный курс математики, раздел «Классическое определение вероятности»'),
  ('obj:probability', 'coin_tails_probability', 'вероятность выпадения решки при подбрасывании симметричной монеты', 1, 2, '—', 'одна из двух равновозможных сторон; монета считается симметричной', 'kb', 'world:probability/50 — школьный курс математики, раздел «Классическое определение вероятности»'),
  ('obj:probability', 'dice_six_probability', 'вероятность выпадения шестёрки на правильной игральной кости', 1, 6, '—', 'одна благоприятная грань из шести равновозможных граней', 'kb', 'world:probability/50 — школьный курс математики, раздел «Классическое определение вероятности»'),
  ('obj:probability', 'dice_even_probability', 'вероятность выпадения чётного числа на правильной игральной кости', 1, 2, '—', 'три чётные грани из шести равновозможных граней', 'kb', 'world:probability/50 — школьный курс математики, раздел «Классическое определение вероятности»'),
  ('obj:probability', 'dice_prime_probability', 'вероятность выпадения простого числа на правильной игральной кости', 1, 2, '—', 'простые числа на гранях: два, три и пять; всего три грани из шести', 'kb', 'world:probability/50 — школьный курс математики, раздел «Классическое определение вероятности»'),
  ('obj:probability', 'certain_event_probability', 'вероятность достоверного события', 1, 1, '—', 'достоверное событие происходит при каждом опыте', 'kb', 'world:probability/50 — учебник «Теория вероятностей и математическая статистика», раздел «События»'),
  ('obj:probability', 'impossible_event_probability', 'вероятность невозможного события', 0, 1, '—', 'невозможное событие не происходит ни при одном опыте', 'kb', 'world:probability/50 — учебник «Теория вероятностей и математическая статистика», раздел «События»'),
  ('obj:frequency', 'heads_frequency_example', 'частота выпадения орла в десяти подбрасываниях', 3, 10, '—', 'пример: орёл выпал три раза из десяти подбрасываний', 'kb', 'world:probability/50 — школьный курс математики, раздел «Относительная частота»'),
  ('obj:average', 'example_2_4_6', 'среднее значение ряда два, четыре, шесть', 4, 1, '—', 'арифметическое среднее равно (два плюс четыре плюс шесть) делённое на три', 'kb', 'world:probability/50 — школьный курс математики, раздел «Среднее арифметическое»'),
  ('obj:median', 'example_1_3_9', 'медиана ряда один, три, девять', 3, 1, '—', 'ряд уже упорядочен и содержит три значения, поэтому медиана равна центральному значению', 'kb', 'world:probability/50 — школьный курс математики, раздел «Медиана»'),
  ('obj:statistical_mode', 'example_2_2_3', 'мода ряда два, два, три', 2, 1, '—', 'значение два встречается два раза, а значение три — один раз', 'kb', 'world:probability/50 — школьный курс математики, раздел «Мода»'),
  ('obj:variance', 'example_2_4_6', 'дисперсия ряда два, четыре, шесть', 8, 3, '—', 'дисперсия рассчитана как среднее квадратов отклонений от среднего значения четыре', 'kb', 'world:probability/50 — школьный курс математики, раздел «Дисперсия»'),
  ('obj:permutation', 'three_distinct_items', 'число перестановок трёх различных предметов', 6, 1, 'шт', 'число перестановок равно факториалу трёх: три умножить на два умножить на один', 'kb', 'world:probability/50 — школьный курс математики, раздел «Перестановки»'),
  ('obj:combination', 'choose_two_of_four', 'число сочетаний двух предметов из четырёх', 6, 1, 'шт', 'порядок выбранных предметов не учитывается', 'kb', 'world:probability/50 — школьный курс математики, раздел «Сочетания»'),
  ('obj:factorial', 'five_factorial', 'факториал пяти', 120, 1, '—', 'пять факториал равно произведению пяти, четырёх, трёх, двух и одного', 'kb', 'world:probability/50 — школьный курс математики, раздел «Факториал»'),
  ('obj:distribution', 'fair_dice_outcome_count', 'число равновозможных исходов правильной игральной кости', 6, 1, 'шт', 'обычная кость имеет шесть граней с числами от одного до шести', 'kb', 'world:probability/50 — школьный курс математики, раздел «Классическое определение вероятности»');
