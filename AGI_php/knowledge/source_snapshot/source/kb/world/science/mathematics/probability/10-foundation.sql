-- Теория вероятностей и статистика: основа новой области — исход, опыт, события,
-- статистические показатели, распределение, игровые предметы и комбинаторика.
-- Метка строк — source = 'world:probability/10'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: учебник «Теория вероятностей и математическая статистика»; школьный курс математики.

DELETE FROM rita_concept WHERE source = 'world:probability/10';
DELETE FROM rita_relation WHERE source = 'world:probability/10';
DELETE FROM rita_essence WHERE source = 'world:probability/10';
DELETE FROM rita_domain_member WHERE source = 'world:probability/10';
DELETE FROM rita_event WHERE source = 'world:probability/10';
DELETE FROM rita_causal WHERE source = 'world:probability/10';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:experiment', 'object', 'опыт', '', '', 'm', 'kb', 'world:probability/10', 'kb', NULL),
  ('obj:outcome', 'object', 'исход', '', '', 'm', 'kb', 'world:probability/10', 'kb', NULL),
  ('obj:certain_event', 'object', 'событие', 'достоверный', '', 'n', 'kb', 'world:probability/10', 'kb', NULL),
  ('obj:impossible_event', 'object', 'событие', 'невозможный', '', 'n', 'kb', 'world:probability/10', 'kb', NULL),
  ('obj:median', 'object', 'медиана', '', '', 'f', 'kb', 'world:probability/10', 'kb', NULL),
  ('obj:statistical_mode', 'object', 'мода', 'статистический', '', 'f', 'kb', 'world:probability/10', 'kb', NULL),
  ('obj:distribution', 'object', 'распределение', 'статистический', '', 'n', 'kb', 'world:probability/10', 'kb', NULL),
  ('obj:variance', 'object', 'дисперсия', '', '', 'f', 'kb', 'world:probability/10', 'kb', NULL),
  ('obj:coin', 'object', 'монета', '', '', 'f', 'kb', 'world:probability/10', 'kb', NULL),
  ('obj:dice', 'object', 'кость', 'игральный', '', 'f', 'kb', 'world:probability/10', 'kb', NULL),
  ('obj:combinatorics', 'object', 'комбинаторика', '', '', 'f', 'kb', 'world:probability/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:experiment', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:probability/10', 'kb'),
  ('obj:outcome', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:probability/10', 'kb'),
  ('obj:certain_event', 'is_a', 'obj:random_event', NULL, 1, 'kb', 'world:probability/10', 'kb'),
  ('obj:impossible_event', 'is_a', 'obj:random_event', NULL, 1, 'kb', 'world:probability/10', 'kb'),
  ('obj:median', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:probability/10', 'kb'),
  ('obj:statistical_mode', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:probability/10', 'kb'),
  ('obj:distribution', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:probability/10', 'kb'),
  ('obj:variance', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:probability/10', 'kb'),
  ('obj:coin', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:probability/10', 'kb'),
  ('obj:dice', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:probability/10', 'kb'),
  ('obj:combinatorics', 'is_a', 'obj:mathematics', NULL, 1, 'kb', 'world:probability/10', 'kb'),
  ('obj:probability_theory', 'has_part', 'obj:experiment', NULL, 3, 'kb', 'world:probability/10', 'kb'),
  ('obj:probability_theory', 'has_part', 'obj:outcome', NULL, 4, 'kb', 'world:probability/10', 'kb'),
  ('obj:statistics', 'has_part', 'obj:median', NULL, 5, 'kb', 'world:probability/10', 'kb'),
  ('obj:statistics', 'has_part', 'obj:statistical_mode', NULL, 6, 'kb', 'world:probability/10', 'kb'),
  ('obj:statistics', 'has_part', 'obj:distribution', NULL, 7, 'kb', 'world:probability/10', 'kb'),
  ('obj:statistics', 'has_part', 'obj:variance', NULL, 8, 'kb', 'world:probability/10', 'kb'),
  ('obj:coin', 'used_for', 'act:count', NULL, 1, 'kb', 'world:probability/10', 'kb'),
  ('obj:dice', 'used_for', 'act:count', NULL, 1, 'kb', 'world:probability/10', 'kb'),
  ('obj:combinatorics', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:experiment', 1, 'essential', 'is_a', 'obj:activity', 'опыт — действие, проводимое для наблюдения результата при заданных условиях', 'world:probability/10'),
  ('obj:experiment', 2, 'fact', 'fact', '', 'Один и тот же опыт можно повторять много раз.', 'world:probability/10'),
  ('obj:outcome', 1, 'essential', 'is_a', 'obj:concept', 'исход — один из возможных результатов опыта', 'world:probability/10'),
  ('obj:outcome', 2, 'fact', 'fact', '', 'Все возможные исходы опыта образуют пространство исходов.', 'world:probability/10'),
  ('obj:certain_event', 1, 'essential', 'is_a', 'obj:random_event', 'достоверное событие — событие, которое обязательно происходит при каждом опыте', 'world:probability/10'),
  ('obj:certain_event', 2, 'fact', 'fact', '', 'Вероятность достоверного события равна единице.', 'world:probability/10'),
  ('obj:impossible_event', 1, 'essential', 'is_a', 'obj:random_event', 'невозможное событие — событие, которое не происходит ни при одном опыте', 'world:probability/10'),
  ('obj:impossible_event', 2, 'fact', 'fact', '', 'Вероятность невозможного события равна нулю.', 'world:probability/10'),
  ('obj:median', 1, 'essential', 'is_a', 'obj:quantity', 'медиана — значение, которое делит упорядоченный ряд данных пополам', 'world:probability/10'),
  ('obj:median', 2, 'fact', 'fact', '', 'В упорядоченном ряду с нечётным числом значений медианой является центральное значение.', 'world:probability/10'),
  ('obj:statistical_mode', 1, 'essential', 'is_a', 'obj:quantity', 'статистическая мода — значение, встречающееся в наборе данных чаще других', 'world:probability/10'),
  ('obj:statistical_mode', 2, 'fact', 'fact', '', 'Набор данных может иметь несколько мод или не иметь единственной моды.', 'world:probability/10'),
  ('obj:distribution', 1, 'essential', 'is_a', 'obj:concept', 'статистическое распределение — описание того, как значения признака расположены по частотам', 'world:probability/10'),
  ('obj:distribution', 2, 'fact', 'fact', '', 'Распределение можно представить таблицей, формулой или графиком.', 'world:probability/10'),
  ('obj:variance', 1, 'essential', 'is_a', 'obj:quantity', 'дисперсия — среднее значение квадратов отклонений данных от их среднего значения', 'world:probability/10'),
  ('obj:variance', 2, 'fact', 'fact', '', 'Чем больше дисперсия, тем сильнее значения обычно рассеяны около среднего.', 'world:probability/10'),
  ('obj:coin', 1, 'essential', 'is_a', 'obj:thing', 'монета — небольшой плоский металлический предмет с двумя сторонами, который используют в расчётах и опытах', 'world:probability/10'),
  ('obj:coin', 2, 'fact', 'fact', '', 'При подбрасывании монеты обычно рассматривают два основных исхода: одна или другая сторона.', 'world:probability/10'),
  ('obj:dice', 1, 'essential', 'is_a', 'obj:thing', 'игральная кость — предмет с гранями, на которых обозначены результаты броска', 'world:probability/10'),
  ('obj:dice', 2, 'fact', 'fact', '', 'Обычная игральная кость имеет шесть граней с целыми числами от одного до шести.', 'world:probability/10'),
  ('obj:combinatorics', 1, 'essential', 'is_a', 'obj:mathematics', 'комбинаторика — раздел математики о подсчёте вариантов и составлении комбинаций', 'world:probability/10'),
  ('obj:combinatorics', 2, 'fact', 'fact', '', 'Комбинаторика помогает считать число возможных исходов в вероятностных задачах.', 'world:probability/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.mathematics.probability', 'obj:probability_theory', 'world:probability/10'),
  ('dom:science.mathematics.probability', 'obj:probability', 'world:probability/10'),
  ('dom:science.mathematics.probability', 'obj:statistics', 'world:probability/10'),
  ('dom:science.mathematics.probability', 'obj:random_event', 'world:probability/10'),
  ('dom:science.mathematics.probability', 'obj:frequency', 'world:probability/10'),
  ('dom:science.mathematics.probability', 'obj:average', 'world:probability/10'),
  ('dom:science.mathematics.probability', 'obj:sample', 'world:probability/10'),
  ('dom:science.mathematics.probability', 'obj:experiment', 'world:probability/10'),
  ('dom:science.mathematics.probability', 'obj:outcome', 'world:probability/10'),
  ('dom:science.mathematics.probability', 'obj:certain_event', 'world:probability/10'),
  ('dom:science.mathematics.probability', 'obj:impossible_event', 'world:probability/10'),
  ('dom:science.mathematics.probability', 'obj:median', 'world:probability/10'),
  ('dom:science.mathematics.probability', 'obj:statistical_mode', 'world:probability/10'),
  ('dom:science.mathematics.probability', 'obj:distribution', 'world:probability/10'),
  ('dom:science.mathematics.probability', 'obj:variance', 'world:probability/10'),
  ('dom:science.mathematics.probability', 'obj:coin', 'world:probability/10'),
  ('dom:science.mathematics.probability', 'obj:dice', 'world:probability/10'),
  ('dom:science.mathematics.probability', 'obj:combinatorics', 'world:probability/10');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:probability_experiment_conducted', 'obj:experiment', 'sg', 'проводиться', '', 0, NULL, 'world:probability/10'),
  ('ev:probability_outcome_observed', 'obj:outcome', 'sg', 'наблюдаться', '', 0, NULL, 'world:probability/10'),
  ('ev:probability_frequency_calculated', 'obj:frequency', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/10'),
  ('ev:probability_distribution_described', 'obj:distribution', 'sg', 'описывать/описать', 'данные:acc_pl', 0, NULL, 'world:probability/10');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:probability_experiment_conducted', 'ev:probability_outcome_observed', 1, 'world:probability/10'),
  ('ev:probability_outcome_observed', 'ev:probability_frequency_calculated', 1, 'world:probability/10'),
  ('ev:probability_frequency_calculated', 'ev:probability_distribution_described', 1, 'world:probability/10');
