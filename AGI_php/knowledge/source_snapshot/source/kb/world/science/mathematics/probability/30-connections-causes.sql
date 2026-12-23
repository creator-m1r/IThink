-- Теория вероятностей и статистика: задача 30 — связи, опыты и причинные цепочки.
-- Понятия принадлежат задачам 10 и 20; этот файл добавляет только связи и события.
-- Метка строк — source = 'world:probability/30'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: школьный курс математики и учебник «Теория вероятностей и математическая статистика».

DELETE FROM rita_relation WHERE source = 'world:probability/30';
DELETE FROM rita_event WHERE source = 'world:probability/30';
DELETE FROM rita_causal WHERE source = 'world:probability/30';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:probability_theory', 'has_part', 'obj:random_event', NULL, 1, 'kb', 'world:probability/30', 'kb'),
  ('obj:probability_theory', 'has_part', 'obj:probability', NULL, 2, 'kb', 'world:probability/30', 'kb'),
  ('obj:probability_theory', 'has_part', 'obj:experiment', NULL, 3, 'kb', 'world:probability/30', 'kb'),
  ('obj:probability_theory', 'has_part', 'obj:outcome', NULL, 4, 'kb', 'world:probability/30', 'kb'),
  ('obj:probability', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:probability/30', 'kb'),
  ('obj:random_event', 'has_part', 'obj:outcome', NULL, 1, 'kb', 'world:probability/30', 'kb'),
  ('obj:experiment', 'has_part', 'obj:outcome', NULL, 1, 'kb', 'world:probability/30', 'kb'),
  ('obj:experiment', 'used_for', 'act:count', NULL, 1, 'kb', 'world:probability/30', 'kb'),
  ('obj:frequency', 'used_for', 'act:count', NULL, 1, 'kb', 'world:probability/30', 'kb'),
  ('obj:frequency', 'has_quality', 'obj:probability', NULL, 1, 'kb', 'world:probability/30', 'kb'),
  ('obj:statistics', 'has_part', 'obj:frequency', NULL, 1, 'kb', 'world:probability/30', 'kb'),
  ('obj:statistics', 'has_part', 'obj:average', NULL, 2, 'kb', 'world:probability/30', 'kb'),
  ('obj:statistics', 'has_part', 'obj:median', NULL, 3, 'kb', 'world:probability/30', 'kb'),
  ('obj:statistics', 'has_part', 'obj:statistical_mode', NULL, 4, 'kb', 'world:probability/30', 'kb'),
  ('obj:statistics', 'has_part', 'obj:variance', NULL, 5, 'kb', 'world:probability/30', 'kb'),
  ('obj:statistics', 'has_part', 'obj:distribution', NULL, 6, 'kb', 'world:probability/30', 'kb'),
  ('obj:statistics', 'has_part', 'obj:sample', NULL, 7, 'kb', 'world:probability/30', 'kb'),
  ('obj:sample', 'used_for', 'act:count', NULL, 1, 'kb', 'world:probability/30', 'kb'),
  ('obj:distribution', 'has_part', 'obj:frequency', NULL, 1, 'kb', 'world:probability/30', 'kb'),
  ('obj:variance', 'has_quality', 'obj:average', NULL, 1, 'kb', 'world:probability/30', 'kb'),
  ('obj:coin', 'used_for', 'act:count', NULL, 1, 'kb', 'world:probability/30', 'kb'),
  ('obj:dice', 'used_for', 'act:count', NULL, 1, 'kb', 'world:probability/30', 'kb'),
  ('obj:combinatorics', 'used_for', 'act:count', NULL, 1, 'kb', 'world:probability/30', 'kb'),
  ('obj:permutation', 'used_for', 'act:count', NULL, 1, 'kb', 'world:probability/30', 'kb'),
  ('obj:combination', 'used_for', 'act:count', NULL, 1, 'kb', 'world:probability/30', 'kb'),
  ('obj:factorial', 'used_for', 'act:count', NULL, 1, 'kb', 'world:probability/30', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:probability_coin_tossed', 'word:кто-то', 'sg', 'подбрасывать/подбросить', 'монета:acc_sg', 0, NULL, 'world:probability/30'),
  ('ev:probability_coin_outcome_observed', 'obj:outcome', 'sg', 'наблюдаться', '', 0, NULL, 'world:probability/30'),
  ('ev:probability_dice_rolled', 'word:кто-то', 'sg', 'бросать/бросить', 'кость:acc_sg', 0, NULL, 'world:probability/30'),
  ('ev:probability_dice_outcome_observed', 'obj:outcome', 'sg', 'наблюдаться', '', 0, NULL, 'world:probability/30'),
  ('ev:probability_sample_collected', 'obj:sample', 'sg', 'собираться/собраться', '', 0, NULL, 'world:probability/30'),
  ('ev:probability_sample_processed', 'obj:sample', 'sg', 'обрабатываться', '', 0, NULL, 'world:probability/30'),
  ('ev:probability_average_calculated', 'obj:average', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/30'),
  ('ev:probability_median_calculated', 'obj:median', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/30'),
  ('ev:probability_mode_calculated', 'obj:statistical_mode', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/30'),
  ('ev:probability_variance_calculated', 'obj:variance', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/30'),
  ('ev:probability_frequency_calculated', 'obj:frequency', 'sg', 'вычисляться', '', 0, NULL, 'world:probability/30'),
  ('ev:probability_frequency_approaches', 'obj:frequency', 'sg', 'приближаться', 'к вероятность:dat_sg', 0, NULL, 'world:probability/30'),
  ('ev:probability_distribution_described', 'obj:distribution', 'sg', 'описывать/описать', 'данные:acc_pl', 0, NULL, 'world:probability/30'),
  ('ev:probability_combinations_counted', 'obj:combination', 'pl', 'вычисляться', '', 0, NULL, 'world:probability/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:probability_coin_tossed', 'ev:probability_coin_outcome_observed', 1, 'world:probability/30'),
  ('ev:probability_dice_rolled', 'ev:probability_dice_outcome_observed', 1, 'world:probability/30'),
  ('ev:probability_coin_outcome_observed', 'ev:probability_frequency_calculated', 2, 'world:probability/30'),
  ('ev:probability_dice_outcome_observed', 'ev:probability_frequency_calculated', 3, 'world:probability/30'),
  ('ev:probability_sample_collected', 'ev:probability_sample_processed', 1, 'world:probability/30'),
  ('ev:probability_sample_processed', 'ev:probability_average_calculated', 1, 'world:probability/30'),
  ('ev:probability_sample_processed', 'ev:probability_median_calculated', 2, 'world:probability/30'),
  ('ev:probability_sample_processed', 'ev:probability_mode_calculated', 3, 'world:probability/30'),
  ('ev:probability_sample_processed', 'ev:probability_variance_calculated', 4, 'world:probability/30'),
  ('ev:probability_frequency_calculated', 'ev:probability_frequency_approaches', 1, 'world:probability/30'),
  ('ev:probability_frequency_calculated', 'ev:probability_distribution_described', 2, 'world:probability/30'),
  ('ev:probability_combinations_counted', 'ev:probability_distribution_described', 3, 'world:probability/30'),
  ('ev:probability_coin_outcome_observed', 'ev:probability_sample_collected', 1, 'world:probability/30'),
  ('ev:probability_dice_outcome_observed', 'ev:probability_sample_collected', 2, 'world:probability/30');
