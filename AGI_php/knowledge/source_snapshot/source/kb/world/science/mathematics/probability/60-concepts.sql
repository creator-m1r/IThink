-- Теория вероятностей и статистика: задача 60 — основные понятия следующего учебного слоя.
-- Метка строк — source = 'world:probability/60'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: школьный курс математики и учебник «Теория вероятностей и математическая статистика».

DELETE FROM rita_concept WHERE source = 'world:probability/60';
DELETE FROM rita_relation WHERE source = 'world:probability/60';
DELETE FROM rita_essence WHERE source = 'world:probability/60';
DELETE FROM rita_domain_member WHERE source = 'world:probability/60';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:random_variable', 'object', 'величина', 'случайный', '', 'f', 'kb', 'world:probability/60', 'kb', NULL),
  ('obj:conditional_probability', 'object', 'вероятность', 'условный', '', 'f', 'kb', 'world:probability/60', 'kb', NULL),
  ('obj:independent_events', 'object', 'событие', 'независимый', '', 'n', 'kb', 'world:probability/60', 'kb', NULL),
  ('obj:dependent_events', 'object', 'событие', 'зависимый', '', 'n', 'kb', 'world:probability/60', 'kb', NULL),
  ('obj:mutually_exclusive_events', 'object', 'событие', 'несовместимый', '', 'n', 'kb', 'world:probability/60', 'kb', NULL),
  ('obj:sample_space', 'object', 'пространство', '', 'исход:gen_pl', 'n', 'kb', 'world:probability/60', 'kb', NULL),
  ('obj:bernoulli_trial', 'object', 'опыт', 'бернуллиевский', '', 'm', 'kb', 'world:probability/60', 'kb', NULL),
  ('obj:binomial_distribution', 'object', 'распределение', 'биномиальный', '', 'n', 'kb', 'world:probability/60', 'kb', NULL),
  ('obj:normal_distribution', 'object', 'распределение', 'нормальный', '', 'n', 'kb', 'world:probability/60', 'kb', NULL),
  ('obj:expected_value', 'object', 'ожидание', 'математический', '', 'n', 'kb', 'world:probability/60', 'kb', NULL),
  ('obj:standard_deviation', 'object', 'отклонение', 'стандартный', '', 'n', 'kb', 'world:probability/60', 'kb', NULL),
  ('obj:quartile', 'object', 'квартиль', '', '', 'f', 'kb', 'world:probability/60', 'kb', NULL),
  ('obj:percentile', 'object', 'процентиль', '', '', 'm', 'kb', 'world:probability/60', 'kb', NULL),
  ('obj:correlation', 'object', 'корреляция', '', '', 'f', 'kb', 'world:probability/60', 'kb', NULL),
  ('obj:covariance', 'object', 'ковариация', '', '', 'f', 'kb', 'world:probability/60', 'kb', NULL),
  ('obj:confidence_interval', 'object', 'интервал', 'доверительный', '', 'm', 'kb', 'world:probability/60', 'kb', NULL),
  ('obj:statistical_population', 'object', 'совокупность', 'статистический', '', 'f', 'kb', 'world:probability/60', 'kb', NULL),
  ('obj:significance_level', 'object', 'уровень', '', 'значимость:gen_sg', 'm', 'kb', 'world:probability/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:random_variable', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:probability/60', 'kb'),
  ('obj:conditional_probability', 'is_a', 'obj:probability', NULL, 1, 'kb', 'world:probability/60', 'kb'),
  ('obj:independent_events', 'is_a', 'obj:random_event', NULL, 1, 'kb', 'world:probability/60', 'kb'),
  ('obj:dependent_events', 'is_a', 'obj:random_event', NULL, 1, 'kb', 'world:probability/60', 'kb'),
  ('obj:mutually_exclusive_events', 'is_a', 'obj:random_event', NULL, 1, 'kb', 'world:probability/60', 'kb'),
  ('obj:sample_space', 'is_a', 'obj:set', NULL, 1, 'kb', 'world:probability/60', 'kb'),
  ('obj:bernoulli_trial', 'is_a', 'obj:experiment', NULL, 1, 'kb', 'world:probability/60', 'kb'),
  ('obj:binomial_distribution', 'is_a', 'obj:distribution', NULL, 1, 'kb', 'world:probability/60', 'kb'),
  ('obj:normal_distribution', 'is_a', 'obj:distribution', NULL, 1, 'kb', 'world:probability/60', 'kb'),
  ('obj:expected_value', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:probability/60', 'kb'),
  ('obj:standard_deviation', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:probability/60', 'kb'),
  ('obj:quartile', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:probability/60', 'kb'),
  ('obj:percentile', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:probability/60', 'kb'),
  ('obj:correlation', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:probability/60', 'kb'),
  ('obj:covariance', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:probability/60', 'kb'),
  ('obj:confidence_interval', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:probability/60', 'kb'),
  ('obj:statistical_population', 'is_a', 'obj:set', NULL, 1, 'kb', 'world:probability/60', 'kb'),
  ('obj:significance_level', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:probability/60', 'kb'),
  ('obj:probability_theory', 'has_part', 'obj:random_variable', NULL, 5, 'kb', 'world:probability/60', 'kb'),
  ('obj:probability_theory', 'has_part', 'obj:conditional_probability', NULL, 6, 'kb', 'world:probability/60', 'kb'),
  ('obj:statistics', 'has_part', 'obj:quartile', NULL, 8, 'kb', 'world:probability/60', 'kb'),
  ('obj:statistics', 'has_part', 'obj:percentile', NULL, 9, 'kb', 'world:probability/60', 'kb'),
  ('obj:statistics', 'has_part', 'obj:correlation', NULL, 10, 'kb', 'world:probability/60', 'kb'),
  ('obj:statistics', 'has_part', 'obj:confidence_interval', NULL, 11, 'kb', 'world:probability/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:random_variable', 1, 'essential', 'is_a', 'obj:quantity', 'случайная величина — величина, значение которой зависит от исхода случайного опыта', 'world:probability/60'),
  ('obj:random_variable', 2, 'fact', 'fact', '', 'Случайная величина может принимать разные числовые значения.', 'world:probability/60'),
  ('obj:conditional_probability', 1, 'essential', 'is_a', 'obj:probability', 'условная вероятность — вероятность события при условии, что другое событие уже произошло', 'world:probability/60'),
  ('obj:conditional_probability', 2, 'fact', 'fact', '', 'Условная вероятность уточняет расчёт с помощью дополнительной информации.', 'world:probability/60'),
  ('obj:independent_events', 1, 'essential', 'is_a', 'obj:random_event', 'независимое событие — событие, при котором наступление одного события не меняет вероятность другого', 'world:probability/60'),
  ('obj:dependent_events', 1, 'essential', 'is_a', 'obj:random_event', 'зависимое событие — событие, при котором наступление одного события меняет вероятность другого', 'world:probability/60'),
  ('obj:mutually_exclusive_events', 1, 'essential', 'is_a', 'obj:random_event', 'несовместимое событие — событие, которое не может произойти одновременно с другим событием в одном опыте', 'world:probability/60'),
  ('obj:sample_space', 1, 'essential', 'is_a', 'obj:set', 'пространство исходов — множество всех возможных исходов случайного опыта', 'world:probability/60'),
  ('obj:bernoulli_trial', 1, 'essential', 'is_a', 'obj:experiment', 'бернуллиевский опыт — опыт с двумя взаимоисключающими исходами, один из которых называют успехом', 'world:probability/60'),
  ('obj:binomial_distribution', 1, 'essential', 'is_a', 'obj:distribution', 'биномиальное распределение — распределение числа успехов в нескольких независимых испытаниях Бернулли', 'world:probability/60'),
  ('obj:normal_distribution', 1, 'essential', 'is_a', 'obj:distribution', 'нормальное распределение — симметричное распределение с колоколообразным графиком около среднего значения', 'world:probability/60'),
  ('obj:expected_value', 1, 'essential', 'is_a', 'obj:quantity', 'математическое ожидание — среднее значение случайной величины, взвешенное по вероятностям её исходов', 'world:probability/60'),
  ('obj:standard_deviation', 1, 'essential', 'is_a', 'obj:quantity', 'стандартное отклонение — корень из дисперсии, показывающий типичный разброс значений', 'world:probability/60'),
  ('obj:quartile', 1, 'essential', 'is_a', 'obj:quantity', 'квартиль — значение, делящее упорядоченный ряд данных на четыре части', 'world:probability/60'),
  ('obj:percentile', 1, 'essential', 'is_a', 'obj:quantity', 'процентиль — значение, ниже которого находится заданная доля упорядоченных данных', 'world:probability/60'),
  ('obj:correlation', 1, 'essential', 'is_a', 'obj:quantity', 'корреляция — мера направления и тесноты линейной связи между двумя величинами', 'world:probability/60'),
  ('obj:covariance', 1, 'essential', 'is_a', 'obj:quantity', 'ковариация — мера совместного изменения двух случайных величин', 'world:probability/60'),
  ('obj:confidence_interval', 1, 'essential', 'is_a', 'obj:concept', 'доверительный интервал — диапазон значений, рассчитанный по выборке для оценки неизвестного параметра', 'world:probability/60'),
  ('obj:statistical_population', 1, 'essential', 'is_a', 'obj:set', 'статистическая совокупность — множество всех объектов или наблюдений, которые изучает статистика', 'world:probability/60'),
  ('obj:significance_level', 1, 'essential', 'is_a', 'obj:quantity', 'уровень значимости — выбранная вероятность ошибочно отвергнуть верную нулевую гипотезу', 'world:probability/60'),
  ('obj:independent_events', 2, 'fact', 'fact', '', 'Для независимых событий вероятность их совместного наступления равна произведению их вероятностей.', 'world:probability/60'),
  ('obj:normal_distribution', 2, 'fact', 'fact', '', 'Нормальное распределение симметрично относительно своего среднего значения.', 'world:probability/60'),
  ('obj:correlation', 2, 'fact', 'fact', '', 'Корреляция не доказывает, что одно явление является причиной другого.', 'world:probability/60');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.mathematics.probability', 'obj:random_variable', 'world:probability/60'),
  ('dom:science.mathematics.probability', 'obj:conditional_probability', 'world:probability/60'),
  ('dom:science.mathematics.probability', 'obj:independent_events', 'world:probability/60'),
  ('dom:science.mathematics.probability', 'obj:dependent_events', 'world:probability/60'),
  ('dom:science.mathematics.probability', 'obj:mutually_exclusive_events', 'world:probability/60'),
  ('dom:science.mathematics.probability', 'obj:sample_space', 'world:probability/60'),
  ('dom:science.mathematics.probability', 'obj:bernoulli_trial', 'world:probability/60'),
  ('dom:science.mathematics.probability', 'obj:binomial_distribution', 'world:probability/60'),
  ('dom:science.mathematics.probability', 'obj:normal_distribution', 'world:probability/60'),
  ('dom:science.mathematics.probability', 'obj:expected_value', 'world:probability/60'),
  ('dom:science.mathematics.probability', 'obj:standard_deviation', 'world:probability/60'),
  ('dom:science.mathematics.probability', 'obj:quartile', 'world:probability/60'),
  ('dom:science.mathematics.probability', 'obj:percentile', 'world:probability/60'),
  ('dom:science.mathematics.probability', 'obj:correlation', 'world:probability/60'),
  ('dom:science.mathematics.probability', 'obj:covariance', 'world:probability/60'),
  ('dom:science.mathematics.probability', 'obj:confidence_interval', 'world:probability/60'),
  ('dom:science.mathematics.probability', 'obj:statistical_population', 'world:probability/60'),
  ('dom:science.mathematics.probability', 'obj:significance_level', 'world:probability/60');
