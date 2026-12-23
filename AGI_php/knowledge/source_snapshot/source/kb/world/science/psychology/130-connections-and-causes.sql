-- Психология: связи познавательных процессов, саморегуляции и социального поведения.
-- Новых понятий нет: используются понятия предыдущих файлов ветви. Метка строк — world:psychology/130.
-- Источники: Большая российская энциклопедия, статьи «Психология», «Память», «Мотивация»,
-- «Эмоции», «Социальная психология»; учебник общей психологии; American Psychological Association,
-- Dictionary of Psychology.

DELETE FROM rita_relation WHERE source = 'world:psychology/130';
DELETE FROM rita_event WHERE source = 'world:psychology/130';
DELETE FROM rita_causal WHERE source = 'world:psychology/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:emotion_regulation', 'has_part', 'obj:selective_attention', NULL, 1, 'kb', 'world:psychology/130', 'kb'),
  ('obj:emotion_regulation', 'has_part', 'obj:impulse_control', NULL, 2, 'kb', 'world:psychology/130', 'kb'),
  ('obj:emotion_regulation', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:psychology/130', 'kb'),
  ('obj:intrinsic_motivation', 'has_part', 'obj:interest', NULL, 1, 'kb', 'world:psychology/130', 'kb'),
  ('obj:intrinsic_motivation', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:psychology/130', 'kb'),
  ('obj:extrinsic_motivation', 'used_for', 'act:work', NULL, 1, 'kb', 'world:psychology/130', 'kb'),
  ('obj:goal_setting', 'has_part', 'obj:prospective_memory', NULL, 1, 'kb', 'world:psychology/130', 'kb'),
  ('obj:goal_setting', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:psychology/130', 'kb'),
  ('obj:decision_making', 'has_part', 'obj:reasoning', NULL, 1, 'kb', 'world:psychology/130', 'kb'),
  ('obj:decision_making', 'has_part', 'obj:inhibition', NULL, 2, 'kb', 'world:psychology/130', 'kb'),
  ('obj:decision_making', 'used_for', 'act:solve_tasks', NULL, 3, 'kb', 'world:psychology/130', 'kb'),
  ('obj:impulse_control', 'has_part', 'obj:inhibition', NULL, 1, 'kb', 'world:psychology/130', 'kb'),
  ('obj:impulse_control', 'used_for', 'act:work', NULL, 2, 'kb', 'world:psychology/130', 'kb'),
  ('obj:cognitive_flexibility', 'has_part', 'obj:reasoning', NULL, 1, 'kb', 'world:psychology/130', 'kb'),
  ('obj:cognitive_flexibility', 'used_for', 'act:solve_tasks', NULL, 4, 'kb', 'world:psychology/130', 'kb'),
  ('obj:cognitive_schema', 'has_part', 'obj:mental_representation', NULL, 1, 'kb', 'world:psychology/130', 'kb'),
  ('obj:cognitive_schema', 'used_for', 'act:understand_essence', NULL, 2, 'kb', 'world:psychology/130', 'kb'),
  ('obj:social_perception', 'has_part', 'obj:mental_representation', NULL, 1, 'kb', 'world:psychology/130', 'kb'),
  ('obj:social_perception', 'used_for', 'act:talk', NULL, 2, 'kb', 'world:psychology/130', 'kb'),
  ('obj:prosocial_behavior', 'has_part', 'obj:cooperation', NULL, 1, 'kb', 'world:psychology/130', 'kb'),
  ('obj:prosocial_behavior', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:psychology/130', 'kb'),
  ('obj:cooperation', 'has_part', 'obj:social_perception', NULL, 1, 'kb', 'world:psychology/130', 'kb'),
  ('obj:cooperation', 'used_for', 'act:work', NULL, 2, 'kb', 'world:psychology/130', 'kb'),
  ('obj:leadership', 'has_part', 'obj:decision_making', NULL, 1, 'kb', 'world:psychology/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:psy130_goal_formed', 'obj:human', 'sg', 'ставить/поставить', 'цель:acc_sg', 0, NULL, 'world:psychology/130'),
  ('ev:psy130_intention_held', 'obj:prospective_memory', 'sg', 'удерживать', 'намерение:acc_sg', 0, NULL, 'world:psychology/130'),
  ('ev:psy130_attention_selected', 'obj:selective_attention', 'sg', 'выделять/выделить', 'сигнал:acc_sg', 0, NULL, 'world:psychology/130'),
  ('ev:psy130_emotion_reappraised', 'obj:emotion_regulation', 'sg', 'изменять/изменить', 'оценка:acc_sg', 0, NULL, 'world:psychology/130'),
  ('ev:psy130_impulse_inhibited', 'obj:impulse_control', 'sg', 'подавлять/подавить', 'импульс:acc_sg', 0, NULL, 'world:psychology/130'),
  ('ev:psy130_option_compared', 'obj:decision_making', 'sg', 'сравнивать/сравнить', 'вариант:acc_sg', 0, NULL, 'world:psychology/130'),
  ('ev:psy130_solution_chosen', 'obj:decision_making', 'sg', 'выбирать/выбрать', 'действие:acc_sg', 0, NULL, 'world:psychology/130'),
  ('ev:psy130_schema_updated', 'obj:cognitive_schema', 'sg', 'изменяться/измениться', '', 0, NULL, 'world:psychology/130'),
  ('ev:psy130_person_understood', 'obj:social_perception', 'sg', 'понимать/понять', 'человек:acc_sg', 0, NULL, 'world:psychology/130'),
  ('ev:psy130_help_offered', 'obj:prosocial_behavior', 'sg', 'помогать/помочь', 'человек:dat_sg', 0, NULL, 'world:psychology/130'),
  ('ev:psy130_actions_coordinated', 'obj:cooperation', 'sg', 'согласовывать/согласовать', 'действие:acc_pl', 0, NULL, 'world:psychology/130'),
  ('ev:psy130_goal_reached', 'obj:human', 'sg', 'достигать', 'цель:acc_sg', 0, NULL, 'world:psychology/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:psy130_goal_formed', 'ev:psy130_intention_held', 1, 'world:psychology/130'),
  ('ev:psy130_intention_held', 'ev:psy130_attention_selected', 1, 'world:psychology/130'),
  ('ev:psy130_attention_selected', 'ev:psy130_option_compared', 1, 'world:psychology/130'),
  ('ev:psy130_emotion_reappraised', 'ev:psy130_option_compared', 2, 'world:psychology/130'),
  ('ev:psy130_impulse_inhibited', 'ev:psy130_option_compared', 3, 'world:psychology/130'),
  ('ev:psy130_option_compared', 'ev:psy130_solution_chosen', 1, 'world:psychology/130'),
  ('ev:psy130_solution_chosen', 'ev:psy130_goal_reached', 1, 'world:psychology/130'),
  ('ev:psy130_schema_updated', 'ev:psy130_person_understood', 1, 'world:psychology/130'),
  ('ev:psy130_person_understood', 'ev:psy130_actions_coordinated', 1, 'world:psychology/130'),
  ('ev:psy130_actions_coordinated', 'ev:psy130_goal_reached', 2, 'world:psychology/130'),
  ('ev:psy130_person_understood', 'ev:psy130_help_offered', 1, 'world:psychology/130'),
  ('ev:psy130_help_offered', 'ev:psy130_goal_reached', 3, 'world:psychology/130');
