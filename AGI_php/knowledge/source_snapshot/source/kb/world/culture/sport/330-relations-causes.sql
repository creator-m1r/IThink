-- Спорт и физическая культура: связи подготовки, качеств и дисциплин; события и причины их изменения.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:sport/330'.

DELETE FROM rita_relation WHERE source = 'world:sport/330';
DELETE FROM rita_event WHERE source = 'world:sport/330';
DELETE FROM rita_causal WHERE source = 'world:sport/330';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:athlete', 'has_quality', 'obj:sport_fitness', NULL, 1, 'kb', 'world:sport/330', 'kb'),
  ('obj:athlete', 'has_quality', 'obj:endurance', NULL, 2, 'kb', 'world:sport/330', 'kb'),
  ('obj:athlete', 'has_quality', 'obj:sport_strength', NULL, 3, 'kb', 'world:sport/330', 'kb'),
  ('obj:athlete', 'has_quality', 'obj:flexibility', NULL, 4, 'kb', 'world:sport/330', 'kb'),
  ('obj:athlete', 'has_quality', 'obj:speed_quality', NULL, 5, 'kb', 'world:sport/330', 'kb'),
  ('obj:athlete', 'has_quality', 'obj:agility', NULL, 6, 'kb', 'world:sport/330', 'kb'),
  ('obj:athlete', 'has_quality', 'obj:coordination', NULL, 7, 'kb', 'world:sport/330', 'kb'),
  ('obj:training', 'has_quality', 'obj:training_load', NULL, 1, 'kb', 'world:sport/330', 'kb'),
  ('obj:training', 'has_quality', 'obj:sport_recovery', NULL, 2, 'kb', 'world:sport/330', 'kb'),
  ('obj:training', 'used_for', 'act:move', NULL, 3, 'kb', 'world:sport/330', 'kb'),
  ('obj:exercise', 'used_for', 'act:move', NULL, 3, 'kb', 'world:sport/330', 'kb'),
  ('obj:sport_technique', 'used_for', 'act:move', NULL, 1, 'kb', 'world:sport/330', 'kb'),
  ('obj:sport_tactic', 'used_for', 'act:move', NULL, 1, 'kb', 'world:sport/330', 'kb'),
  ('obj:sprint', 'has_quality', 'obj:speed_quality', NULL, 1, 'kb', 'world:sport/330', 'kb'),
  ('obj:sprint', 'has_quality', 'obj:coordination', NULL, 2, 'kb', 'world:sport/330', 'kb'),
  ('obj:marathon', 'has_quality', 'obj:endurance', NULL, 1, 'kb', 'world:sport/330', 'kb'),
  ('obj:long_jump', 'has_quality', 'obj:sport_strength', NULL, 1, 'kb', 'world:sport/330', 'kb'),
  ('obj:long_jump', 'has_quality', 'obj:coordination', NULL, 2, 'kb', 'world:sport/330', 'kb'),
  ('obj:high_jump', 'has_quality', 'obj:flexibility', NULL, 1, 'kb', 'world:sport/330', 'kb'),
  ('obj:freestyle_swimming', 'has_quality', 'obj:endurance', NULL, 1, 'kb', 'world:sport/330', 'kb'),
  ('obj:backstroke_swimming', 'has_quality', 'obj:coordination', NULL, 1, 'kb', 'world:sport/330', 'kb'),
  ('obj:interval_training', 'has_part', 'obj:sport_recovery', NULL, 1, 'kb', 'world:sport/330', 'kb'),
  ('obj:qualification_round', 'part_of', 'obj:tournament', NULL, 1, 'kb', 'world:sport/330', 'kb'),
  ('obj:disqualification', 'part_of', 'obj:competition', NULL, 1, 'kb', 'world:sport/330', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:sport_training_load_increases', 'obj:training_load', 'sg', 'увеличиваться/увеличиться', '', 0, NULL, 'world:sport/330'),
  ('ev:sport_athlete_tires', 'obj:athlete', 'sg', 'уставать', '', 0, 'усталый', 'world:sport/330'),
  ('ev:sport_recovery_begins', 'obj:sport_recovery', 'sg', 'начинаться/начаться', '', 1, NULL, 'world:sport/330'),
  ('ev:sport_athlete_recovers', 'obj:athlete', 'sg', 'восстанавливаться/восстановиться', '', 0, 'восстановленный', 'world:sport/330'),
  ('ev:sport_technique_improves', 'obj:sport_technique', 'sg', 'улучшаться/улучшиться', '', 0, NULL, 'world:sport/330'),
  ('ev:sport_tactic_changes', 'obj:sport_tactic', 'sg', 'изменяться/измениться', '', 0, NULL, 'world:sport/330'),
  ('ev:sport_rule_broken', 'obj:sports_rule', 'sg', 'нарушаться/нарушиться', '', 0, NULL, 'world:sport/330'),
  ('ev:sport_disqualification_follows', 'obj:disqualification', 'sg', 'наступать/наступить', '', 1, NULL, 'world:sport/330'),
  ('ev:sport_qualification_passed', 'obj:qualification_round', 'sg', 'завершаться/завершиться', '', 0, NULL, 'world:sport/330'),
  ('ev:sport_athlete_qualifies', 'obj:athlete', 'sg', 'проходить/пройти', 'в следующий этап:acc_sg', 0, NULL, 'world:sport/330'),
  ('ev:sport_personal_best_improves', 'obj:personal_best', 'sg', 'улучшаться/улучшиться', '', 0, NULL, 'world:sport/330'),
  ('ev:sport_fair_play_observed', 'obj:fair_play', 'sg', 'соблюдать/соблюсти', '', 0, NULL, 'world:sport/330');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:sport_training_load_increases', 'ev:sport_athlete_tires', 1, 'world:sport/330'),
  ('ev:sport_athlete_tires', 'ev:sport_recovery_begins', 1, 'world:sport/330'),
  ('ev:sport_recovery_begins', 'ev:sport_athlete_recovers', 1, 'world:sport/330'),
  ('ev:sport_athlete_trains', 'ev:sport_technique_improves', 1, 'world:sport/330'),
  ('ev:sport_technique_improves', 'ev:sport_personal_best_improves', 1, 'world:sport/330'),
  ('ev:sport_tactic_changes', 'ev:sport_team_plays_together', 1, 'world:sport/330'),
  ('ev:sport_rule_broken', 'ev:sport_disqualification_follows', 1, 'world:sport/330'),
  ('ev:sport_qualification_passed', 'ev:sport_athlete_qualifies', 1, 'world:sport/330'),
  ('ev:sport_athlete_qualifies', 'ev:sport_personal_best_improves', 2, 'world:sport/330'),
  ('ev:sport_competition_begins', 'ev:sport_fair_play_observed', 1, 'world:sport/330'),
  ('ev:sport_training_strengthens', 'ev:sport_personal_best_improves', 3, 'world:sport/330');
