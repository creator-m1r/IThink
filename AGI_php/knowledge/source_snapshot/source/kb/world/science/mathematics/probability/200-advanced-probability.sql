-- Теория вероятностей и статистика: задача 200 — новые понятия и связи.
-- Метка строк: world:probability/200.

DELETE FROM rita_concept WHERE source = 'world:probability/200';
DELETE FROM rita_relation WHERE source = 'world:probability/200';
DELETE FROM rita_essence WHERE source = 'world:probability/200';
DELETE FROM rita_domain_member WHERE source = 'world:probability/200';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:bayesian_network', 'object', 'сеть', 'байесовский', 'вероятность:gen_sg', 'f', 'kb', 'world:probability/200', 'kb', NULL),
  ('obj:martingale', 'object', 'мартингал', '', 'процесс:gen_sg', 'm', 'kb', 'world:probability/200', 'kb', NULL),
  ('obj:monte_carlo_method', 'object', 'метод', 'монте-карло', 'расчёт:gen_sg', 'm', 'kb', 'world:probability/200', 'kb', NULL),
  ('obj:covariance_matrix', 'object', 'матрица', 'ковариационный', 'ковариация:gen_sg', 'f', 'kb', 'world:probability/200', 'kb', NULL),
  ('obj:correlation_coefficient', 'object', 'коэффициент', 'корреляционный', 'корреляция:gen_sg', 'm', 'kb', 'world:probability/200', 'kb', NULL),
  ('obj:random_vector', 'object', 'вектор', 'случайный', 'величина:gen_sg', 'm', 'kb', 'world:probability/200', 'kb', NULL),
  ('obj:stochastic_process', 'object', 'процесс', 'стохастический', 'случайность:gen_sg', 'm', 'kb', 'world:probability/200', 'kb', NULL),
  ('obj:moment_generating_function', 'object', 'функция', 'порождающий момент', 'момент:gen_sg', 'f', 'kb', 'world:probability/200', 'kb', NULL),
  ('obj:characteristic_function', 'object', 'функция', 'характеристический', 'распределение:gen_sg', 'f', 'kb', 'world:probability/200', 'kb', NULL),
  ('obj:copula', 'object', 'копула', '', 'зависимость:gen_sg', 'f', 'kb', 'world:probability/200', 'kb', NULL),
  ('obj:credible_interval', 'object', 'интервал', 'апостериорный', 'параметр:gen_sg', 'm', 'kb', 'world:probability/200', 'kb', NULL),
  ('obj:odds_ratio', 'object', 'отношение', 'шансовый', 'шанс:gen_sg', 'n', 'kb', 'world:probability/200', 'kb', NULL),
  ('obj:order_statistic', 'object', 'статистика', 'порядковый', 'выборка:gen_sg', 'f', 'kb', 'world:probability/200', 'kb', NULL),
  ('obj:sufficient_statistic', 'object', 'статистика', 'достаточный', 'параметр:gen_sg', 'f', 'kb', 'world:probability/200', 'kb', NULL),
  ('obj:exchangeable_sequence', 'object', 'последовательность', 'обменный', 'случайность:gen_sg', 'f', 'kb', 'world:probability/200', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:bayesian_network', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:probability/200', 'kb'),
  ('obj:martingale', 'is_a', 'obj:random_process', NULL, 1, 'kb', 'world:probability/200', 'kb'),
  ('obj:monte_carlo_method', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:probability/200', 'kb'),
  ('obj:covariance_matrix', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:probability/200', 'kb'),
  ('obj:correlation_coefficient', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:probability/200', 'kb'),
  ('obj:random_vector', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:probability/200', 'kb'),
  ('obj:stochastic_process', 'is_a', 'obj:random_process', NULL, 1, 'kb', 'world:probability/200', 'kb'),
  ('obj:moment_generating_function', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:probability/200', 'kb'),
  ('obj:characteristic_function', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:probability/200', 'kb'),
  ('obj:copula', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:probability/200', 'kb'),
  ('obj:credible_interval', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:probability/200', 'kb'),
  ('obj:odds_ratio', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:probability/200', 'kb'),
  ('obj:order_statistic', 'is_a', 'obj:sample_statistic', NULL, 1, 'kb', 'world:probability/200', 'kb'),
  ('obj:sufficient_statistic', 'is_a', 'obj:sample_statistic', NULL, 1, 'kb', 'world:probability/200', 'kb'),
  ('obj:exchangeable_sequence', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:probability/200', 'kb'),
  ('obj:bayesian_network', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:probability/200', 'kb'),
  ('obj:monte_carlo_method', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/200', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:bayesian_network', 1, 'essential', 'is_a', 'obj:concept', 'байесовская сеть — вероятностная модель, представляющая зависимости между переменными ориентированным ациклическим графом', 'world:probability/200'),
  ('obj:martingale', 1, 'essential', 'is_a', 'obj:random_process', 'мартингал — случайный процесс, у которого условное будущее среднее равно текущему значению', 'world:probability/200'),
  ('obj:monte_carlo_method', 1, 'essential', 'is_a', 'obj:concept', 'метод Монте-Карло — метод численного расчёта, использующий случайную выборку для приближённой оценки', 'world:probability/200'),
  ('obj:covariance_matrix', 1, 'essential', 'is_a', 'obj:concept', 'ковариационная матрица — матрица ковариаций компонент случайного вектора', 'world:probability/200'),
  ('obj:correlation_coefficient', 1, 'essential', 'is_a', 'obj:quantity', 'корреляционный коэффициент — числовая мера линейной связи двух случайных величин', 'world:probability/200'),
  ('obj:random_vector', 1, 'essential', 'is_a', 'obj:concept', 'случайный вектор — вектор, компонентами которого являются случайные величины', 'world:probability/200'),
  ('obj:stochastic_process', 1, 'essential', 'is_a', 'obj:random_process', 'стохастический процесс — семейство случайных величин, индексированное временем или другим параметром', 'world:probability/200'),
  ('obj:moment_generating_function', 1, 'essential', 'is_a', 'obj:concept', 'порождающая моменты функция — функция, производные которой в нуле задают моменты случайной величины', 'world:probability/200'),
  ('obj:characteristic_function', 1, 'essential', 'is_a', 'obj:concept', 'характеристическая функция — математическое ожидание комплексной экспоненты случайной величины', 'world:probability/200'),
  ('obj:copula', 1, 'essential', 'is_a', 'obj:concept', 'копула — функция, связывающая совместное распределение с его одномерными маргинальными распределениями', 'world:probability/200'),
  ('obj:credible_interval', 1, 'essential', 'is_a', 'obj:concept', 'апостериорный интервал — интервал параметра, содержащий заданную апостериорную вероятность', 'world:probability/200'),
  ('obj:odds_ratio', 1, 'essential', 'is_a', 'obj:quantity', 'отношение шансов — отношение шансов события в одной группе к шансам события в другой группе', 'world:probability/200'),
  ('obj:order_statistic', 1, 'essential', 'is_a', 'obj:sample_statistic', 'порядковая статистика — значение выборки с заданным порядковым номером после сортировки', 'world:probability/200'),
  ('obj:sufficient_statistic', 1, 'essential', 'is_a', 'obj:sample_statistic', 'достаточная статистика — статистика, сохраняющая всю информацию выборки о неизвестном параметре', 'world:probability/200'),
  ('obj:exchangeable_sequence', 1, 'essential', 'is_a', 'obj:concept', 'обменная последовательность — последовательность, чьё совместное распределение не меняется при перестановке индексов', 'world:probability/200'),
  ('obj:bayesian_network', 2, 'fact', 'fact', '', 'Байесовская сеть задаёт совместное распределение через локальные условные распределения.', 'world:probability/200'),
  ('obj:martingale', 2, 'fact', 'fact', '', 'Мартингал не имеет предсказуемого условного прироста при доступной информации.', 'world:probability/200'),
  ('obj:monte_carlo_method', 2, 'fact', 'fact', '', 'Точность метода Монте-Карло обычно растёт при увеличении числа случайных испытаний.', 'world:probability/200'),
  ('obj:covariance_matrix', 2, 'fact', 'fact', '', 'Диагональные элементы ковариационной матрицы являются дисперсиями компонент.', 'world:probability/200'),
  ('obj:correlation_coefficient', 2, 'fact', 'fact', '', 'Корреляционный коэффициент принимает значения от минус единицы до единицы.', 'world:probability/200'),
  ('obj:random_vector', 2, 'fact', 'fact', '', 'Распределение случайного вектора задаёт вероятности совместных значений его компонент.', 'world:probability/200'),
  ('obj:stochastic_process', 2, 'fact', 'fact', '', 'Реализация стохастического процесса является одной возможной траекторией его значений.', 'world:probability/200'),
  ('obj:moment_generating_function', 2, 'fact', 'fact', '', 'Порождающая моменты функция существует не для всякого распределения.', 'world:probability/200'),
  ('obj:characteristic_function', 2, 'fact', 'fact', '', 'Характеристическая функция существует для любой случайной величины.', 'world:probability/200'),
  ('obj:copula', 2, 'fact', 'fact', '', 'Копула позволяет отдельно описывать зависимости и одномерные распределения.', 'world:probability/200'),
  ('obj:credible_interval', 2, 'fact', 'fact', '', 'Апостериорный интервал строится из апостериорного распределения параметра.', 'world:probability/200'),
  ('obj:odds_ratio', 2, 'fact', 'fact', '', 'Отношение шансов равно единице при одинаковых шансах события в двух группах.', 'world:probability/200'),
  ('obj:order_statistic', 2, 'fact', 'fact', '', 'Минимум и максимум выборки являются порядковыми статистиками.', 'world:probability/200'),
  ('obj:sufficient_statistic', 2, 'fact', 'fact', '', 'Выборочное среднее является достаточной статистикой для параметра среднего нормального распределения при известной дисперсии.', 'world:probability/200'),
  ('obj:exchangeable_sequence', 2, 'fact', 'fact', '', 'Независимая одинаково распределённая последовательность является обменной.', 'world:probability/200');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.mathematics.probability', 'obj:bayesian_network', 'world:probability/200'),
  ('dom:science.mathematics.probability', 'obj:martingale', 'world:probability/200'),
  ('dom:science.mathematics.probability', 'obj:monte_carlo_method', 'world:probability/200'),
  ('dom:science.mathematics.probability', 'obj:covariance_matrix', 'world:probability/200'),
  ('dom:science.mathematics.probability', 'obj:correlation_coefficient', 'world:probability/200'),
  ('dom:science.mathematics.probability', 'obj:random_vector', 'world:probability/200'),
  ('dom:science.mathematics.probability', 'obj:stochastic_process', 'world:probability/200'),
  ('dom:science.mathematics.probability', 'obj:moment_generating_function', 'world:probability/200'),
  ('dom:science.mathematics.probability', 'obj:characteristic_function', 'world:probability/200'),
  ('dom:science.mathematics.probability', 'obj:copula', 'world:probability/200'),
  ('dom:science.mathematics.probability', 'obj:credible_interval', 'world:probability/200'),
  ('dom:science.mathematics.probability', 'obj:odds_ratio', 'world:probability/200'),
  ('dom:science.mathematics.probability', 'obj:order_statistic', 'world:probability/200'),
  ('dom:science.mathematics.probability', 'obj:sufficient_statistic', 'world:probability/200'),
  ('dom:science.mathematics.probability', 'obj:exchangeable_sequence', 'world:probability/200');
