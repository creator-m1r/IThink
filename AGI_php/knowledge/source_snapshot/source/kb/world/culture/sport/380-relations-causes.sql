-- Спорт и физическая культура: связи частей подготовки, процедур соревнования и их причины.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:sport/380'.

DELETE FROM rita_relation WHERE source = 'world:sport/380';
DELETE FROM rita_event WHERE source = 'world:sport/380';
DELETE FROM rita_causal WHERE source = 'world:sport/380';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:training_session', 'has_part', 'obj:exercise_set', NULL, 1, 'kb', 'world:sport/380', 'kb'),
  ('obj:training_session', 'has_part', 'obj:cool_down', NULL, 2, 'kb', 'world:sport/380', 'kb'),
  ('obj:training_session', 'has_part', 'obj:sport_interval', NULL, 3, 'kb', 'world:sport/380', 'kb'),
  ('obj:training_session', 'used_for', 'act:move', NULL, 1, 'kb', 'world:sport/380', 'kb'),
  ('obj:training_microcycle', 'has_part', 'obj:training_session', NULL, 1, 'kb', 'world:sport/380', 'kb'),
  ('obj:training_mesocycle', 'has_part', 'obj:training_microcycle', NULL, 1, 'kb', 'world:sport/380', 'kb'),
  ('obj:training_macrocycle', 'has_part', 'obj:training_mesocycle', NULL, 1, 'kb', 'world:sport/380', 'kb'),
  ('obj:stretching_exercise', 'has_quality', 'obj:flexibility', NULL, 1, 'kb', 'world:sport/380', 'kb'),
  ('obj:aerobic_exercise', 'has_quality', 'obj:endurance', NULL, 1, 'kb', 'world:sport/380', 'kb'),
  ('obj:strength_exercise', 'has_quality', 'obj:sport_strength', NULL, 1, 'kb', 'world:sport/380', 'kb'),
  ('obj:balance_exercise', 'has_quality', 'obj:coordination', NULL, 1, 'kb', 'world:sport/380', 'kb'),
  ('obj:individual_sport', 'has_quality', 'obj:athletic_performance', NULL, 1, 'kb', 'world:sport/380', 'kb'),
  ('obj:team_sport', 'has_part', 'obj:team', NULL, 1, 'kb', 'world:sport/380', 'kb'),
  ('obj:competition', 'has_part', 'obj:referee_signal', NULL, 1, 'kb', 'world:sport/380', 'kb'),
  ('obj:competition', 'has_part', 'obj:sport_foul', NULL, 2, 'kb', 'world:sport/380', 'kb'),
  ('obj:competition', 'has_part', 'obj:sport_penalty', NULL, 3, 'kb', 'world:sport/380', 'kb'),
  ('obj:match', 'has_part', 'obj:sport_timeout', NULL, 1, 'kb', 'world:sport/380', 'kb'),
  ('obj:match', 'has_part', 'obj:sport_substitution', NULL, 2, 'kb', 'world:sport/380', 'kb'),
  ('obj:starting_signal', 'part_of', 'obj:competition', NULL, 1, 'kb', 'world:sport/380', 'kb'),
  ('obj:sports_arena', 'used_for', 'act:move', NULL, 1, 'kb', 'world:sport/380', 'kb'),
  ('obj:training_diary', 'used_for', 'act:write', NULL, 1, 'kb', 'world:sport/380', 'kb'),
  ('obj:sports_federation', 'used_for', 'act:work', NULL, 1, 'kb', 'world:sport/380', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:sport_session_starts', 'obj:training_session', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:sport/380'),
  ('ev:sport_exercise_set_done', 'obj:exercise_set', 'sg', 'выполняться/выполниться', '', 0, NULL, 'world:sport/380'),
  ('ev:sport_interval_changes', 'obj:sport_interval', 'sg', 'сменяться/смениться', '', 0, NULL, 'world:sport/380'),
  ('ev:sport_cool_down_follows', 'obj:cool_down', 'sg', 'следовать/последовать', 'за нагрузка:ins_sg', 0, NULL, 'world:sport/380'),
  ('ev:sport_microcycle_planned', 'obj:training_microcycle', 'sg', 'планироваться', '', 0, NULL, 'world:sport/380'),
  ('ev:sport_mesocycle_unites', 'obj:training_mesocycle', 'sg', 'объединять/объединить', 'малый цикл:acc_pl', 0, NULL, 'world:sport/380'),
  ('ev:sport_macrocycle_prepares', 'obj:training_macrocycle', 'sg', 'готовить/подготовить', 'спортсмен:acc_sg', 0, NULL, 'world:sport/380'),
  ('ev:sport_start_signal_given', 'obj:starting_signal', 'sg', 'подаваться/податься', '', 0, NULL, 'world:sport/380'),
  ('ev:sport_timeout_begins', 'obj:sport_timeout', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:sport/380'),
  ('ev:sport_substitution_made', 'obj:sport_substitution', 'sg', 'проводиться', '', 0, NULL, 'world:sport/380'),
  ('ev:sport_foul_detected', 'obj:sport_foul', 'sg', 'обнаруживаться/обнаружиться', '', 0, NULL, 'world:sport/380'),
  ('ev:sport_penalty_applied', 'obj:sport_penalty', 'sg', 'назначаться', '', 0, NULL, 'world:sport/380'),
  ('ev:sport_diary_written', 'obj:training_diary', 'sg', 'заполняться/заполниться', '', 0, NULL, 'world:sport/380');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:sport_session_starts', 'ev:sport_exercise_set_done', 1, 'world:sport/380'),
  ('ev:sport_exercise_set_done', 'ev:sport_interval_changes', 1, 'world:sport/380'),
  ('ev:sport_interval_changes', 'ev:sport_cool_down_follows', 1, 'world:sport/380'),
  ('ev:sport_training_load_increases', 'ev:sport_cool_down_follows', 2, 'world:sport/380'),
  ('ev:sport_microcycle_planned', 'ev:sport_session_starts', 1, 'world:sport/380'),
  ('ev:sport_mesocycle_unites', 'ev:sport_macrocycle_prepares', 1, 'world:sport/380'),
  ('ev:sport_macrocycle_prepares', 'ev:sport_personal_best_improves', 4, 'world:sport/380'),
  ('ev:sport_competition_begins', 'ev:sport_start_signal_given', 1, 'world:sport/380'),
  ('ev:sport_start_signal_given', 'ev:sport_session_starts', 2, 'world:sport/380'),
  ('ev:sport_foul_detected', 'ev:sport_penalty_applied', 1, 'world:sport/380'),
  ('ev:sport_rule_broken', 'ev:sport_foul_detected', 1, 'world:sport/380'),
  ('ev:sport_competition_begins', 'ev:sport_timeout_begins', 3, 'world:sport/380'),
  ('ev:sport_timeout_begins', 'ev:sport_substitution_made', 1, 'world:sport/380'),
  ('ev:sport_session_starts', 'ev:sport_diary_written', 2, 'world:sport/380');
