-- Психология: связи процессов и причинные цепочки поведения и психических состояний.
-- Новых понятий нет: используются понятия файлов 10, 60 и 70. Метка строк — world:psychology/80.
-- Источники: Большая российская энциклопедия, статьи «Психология», «Личность», «Эмоции»,
-- «Поведение», «Социализация», «Стресс»; учебник общей психологии.

DELETE FROM rita_relation WHERE source = 'world:psychology/80';
DELETE FROM rita_event WHERE source = 'world:psychology/80';
DELETE FROM rita_causal WHERE source = 'world:psychology/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:self_regulation', 'has_part', 'obj:will', NULL, 1, 'kb', 'world:psychology/80', 'kb'),
  ('obj:self_regulation', 'has_part', 'obj:motivation', NULL, 2, 'kb', 'world:psychology/80', 'kb'),
  ('obj:self_regulation', 'has_part', 'obj:attention', NULL, 3, 'kb', 'world:psychology/80', 'kb'),
  ('obj:psychological_reflection', 'has_part', 'obj:thinking', NULL, 1, 'kb', 'world:psychology/80', 'kb'),
  ('obj:psychological_reflection', 'has_part', 'obj:emotion', NULL, 2, 'kb', 'world:psychology/80', 'kb'),
  ('obj:identification', 'has_part', 'obj:self_awareness', NULL, 1, 'kb', 'world:psychology/80', 'kb'),
  ('obj:conditioning', 'has_part', 'obj:association', NULL, 2, 'kb', 'world:psychology/80', 'kb'),
  ('obj:psychotherapy', 'has_part', 'obj:communication', NULL, 1, 'kb', 'world:psychology/80', 'kb'),
  ('obj:group_dynamics', 'has_part', 'obj:communication', NULL, 2, 'kb', 'world:psychology/80', 'kb'),
  ('obj:group_dynamics', 'has_part', 'obj:conflict', NULL, 3, 'kb', 'world:psychology/80', 'kb'),
  ('obj:conflict', 'has_part', 'obj:role_expectation', NULL, 1, 'kb', 'world:psychology/80', 'kb'),
  ('obj:phobia', 'has_part', 'obj:fear', NULL, 1, 'kb', 'world:psychology/80', 'kb'),
  ('obj:anxiety_trait', 'has_part', 'obj:fear', NULL, 1, 'kb', 'world:psychology/80', 'kb'),
  ('obj:self_regulation', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:psychology/80', 'kb'),
  ('obj:psychological_reflection', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:psychology/80', 'kb'),
  ('obj:identification', 'used_for', 'act:talk', NULL, 2, 'kb', 'world:psychology/80', 'kb'),
  ('obj:cognitive_bias', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:psychology/80', 'kb'),
  ('obj:stereotype', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:psychology/80', 'kb'),
  ('obj:reinforcement', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:psychology/80', 'kb'),
  ('obj:role_expectation', 'used_for', 'act:talk', NULL, 3, 'kb', 'world:psychology/80', 'kb'),
  ('obj:altruism', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:psychology/80', 'kb'),
  ('obj:attachment', 'used_for', 'act:talk', NULL, 4, 'kb', 'world:psychology/80', 'kb'),
  ('obj:psychological_experiment', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:psychology/80', 'kb'),
  ('obj:psychotherapy', 'used_for', 'act:understand_essence', NULL, 3, 'kb', 'world:psychology/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:psy_reflection_changes_action', 'obj:psychological_reflection', 'sg', 'помогать', 'человек:dat_sg', 0, NULL, 'world:psychology/80'),
  ('ev:psy_self_regulation_improves', 'obj:self_regulation', 'sg', 'улучшаться', '', 0, NULL, 'world:psychology/80'),
  ('ev:psy_identification_connects', 'obj:identification', 'sg', 'связывать', 'человек:acc_sg', 0, NULL, 'world:psychology/80'),
  ('ev:psy_bias_distorts_decision', 'obj:cognitive_bias', 'sg', 'искажать', 'решение:acc_sg', 0, NULL, 'world:psychology/80'),
  ('ev:psy_illusion_misleads', 'obj:perception_illusion', 'sg', 'вводить', 'человек:acc_sg', 0, NULL, 'world:psychology/80'),
  ('ev:psy_phobia_avoids', 'obj:phobia', 'sg', 'заставлять', 'человек:acc_sg', 0, NULL, 'world:psychology/80'),
  ('ev:psy_anxiety_narrows', 'obj:anxiety_trait', 'sg', 'усиливать', 'внимание:acc_sg', 0, NULL, 'world:psychology/80'),
  ('ev:psy_attachment_seeks', 'obj:attachment', 'sg', 'поддерживать', 'контакт:acc_sg', 0, NULL, 'world:psychology/80'),
  ('ev:psy_conflict_escalates', 'obj:conflict', 'sg', 'усиливаться', '', 0, NULL, 'world:psychology/80'),
  ('ev:psy_stereotype_simplifies', 'obj:stereotype', 'sg', 'упрощать', 'оценка:acc_sg', 0, NULL, 'world:psychology/80'),
  ('ev:psy_reinforcement_repeats', 'obj:reinforcement', 'sg', 'повышать', 'повторение:acc_sg', 0, NULL, 'world:psychology/80'),
  ('ev:psy_therapy_supports', 'obj:psychotherapy', 'sg', 'помогать', 'человек:dat_sg', 0, NULL, 'world:psychology/80'),
  ('ev:psy_group_changes', 'obj:group_dynamics', 'sg', 'изменять', 'отношение:acc_pl', 0, NULL, 'world:psychology/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:human_talks', 'ev:psy_reflection_changes_action', 1, 'world:psychology/80'),
  ('ev:psy_reflection_changes_action', 'ev:psy_self_regulation_improves', 1, 'world:psychology/80'),
  ('ev:human_learns_new', 'ev:psy_identification_connects', 1, 'world:psychology/80'),
  ('ev:psy_identification_connects', 'ev:psy_group_changes', 1, 'world:psychology/80'),
  ('ev:psy_bias_distorts_decision', 'ev:psy_conflict_escalates', 1, 'world:psychology/80'),
  ('ev:psy_illusion_misleads', 'ev:psy_conflict_escalates', 2, 'world:psychology/80'),
  ('ev:fear_appears', 'ev:psy_phobia_avoids', 1, 'world:psychology/80'),
  ('ev:psy_phobia_avoids', 'ev:psy_attachment_seeks', 2, 'world:psychology/80'),
  ('ev:stress_arises', 'ev:psy_anxiety_narrows', 1, 'world:psychology/80'),
  ('ev:psy_anxiety_narrows', 'ev:psy_bias_distorts_decision', 2, 'world:psychology/80'),
  ('ev:psy_reinforcement_repeats', 'ev:psy_action_repeats', 1, 'world:psychology/80'),
  ('ev:psy_therapy_supports', 'ev:psy_reflection_changes_action', 2, 'world:psychology/80'),
  ('ev:psy_group_changes', 'ev:psy_conflict_escalates', 3, 'world:psychology/80'),
  ('ev:psy_stereotype_simplifies', 'ev:psy_conflict_escalates', 4, 'world:psychology/80');
