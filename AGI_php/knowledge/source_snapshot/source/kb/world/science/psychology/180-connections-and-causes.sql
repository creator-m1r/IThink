-- Психология: связи между процессами саморегуляции, познания и общения, а также их причины.
-- Новых понятий нет: используются понятия предыдущих файлов ветви. Метка строк — world:psychology/180.
-- Источники: Большая российская энциклопедия, статьи «Психология», «Память», «Мотивация»,
-- «Эмоции», «Социальная психология»; American Psychological Association, Dictionary of Psychology;
-- учебник общей психологии.

DELETE FROM rita_relation WHERE source = 'world:psychology/180';
DELETE FROM rita_event WHERE source = 'world:psychology/180';
DELETE FROM rita_causal WHERE source = 'world:psychology/180';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:coping', 'has_part', 'obj:emotion_regulation', NULL, 1, 'kb', 'world:psychology/180', 'kb'),
  ('obj:coping', 'has_part', 'obj:decision_making', NULL, 2, 'kb', 'world:psychology/180', 'kb'),
  ('obj:coping', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:psychology/180', 'kb'),
  ('obj:resilience', 'has_part', 'obj:coping', NULL, 1, 'kb', 'world:psychology/180', 'kb'),
  ('obj:resilience', 'has_part', 'obj:self_regulation', NULL, 2, 'kb', 'world:psychology/180', 'kb'),
  ('obj:resilience', 'used_for', 'act:work', NULL, 1, 'kb', 'world:psychology/180', 'kb'),
  ('obj:burnout', 'has_part', 'obj:stress', NULL, 1, 'kb', 'world:psychology/180', 'kb'),
  ('obj:burnout', 'used_for', 'act:rest', NULL, 1, 'kb', 'world:psychology/180', 'kb'),
  ('obj:psychological_wellbeing', 'has_part', 'obj:attachment', NULL, 2, 'kb', 'world:psychology/180', 'kb'),
  ('obj:psychological_wellbeing', 'used_for', 'act:live', NULL, 1, 'kb', 'world:psychology/180', 'kb'),
  ('obj:observational_learning', 'has_part', 'obj:attention', NULL, 1, 'kb', 'world:psychology/180', 'kb'),
  ('obj:observational_learning', 'has_part', 'obj:memory', NULL, 2, 'kb', 'world:psychology/180', 'kb'),
  ('obj:imitation', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:psychology/180', 'kb'),
  ('obj:attribution', 'has_part', 'obj:mental_representation', NULL, 1, 'kb', 'world:psychology/180', 'kb'),
  ('obj:attribution', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:psychology/180', 'kb'),
  ('obj:decision_heuristic', 'has_part', 'obj:mental_set', NULL, 1, 'kb', 'world:psychology/180', 'kb'),
  ('obj:decision_heuristic', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:psychology/180', 'kb'),
  ('obj:cognitive_load', 'has_part', 'obj:attention', NULL, 1, 'kb', 'world:psychology/180', 'kb'),
  ('obj:cognitive_load', 'has_part', 'obj:memory', NULL, 2, 'kb', 'world:psychology/180', 'kb'),
  ('obj:rumination', 'has_part', 'obj:attention', NULL, 1, 'kb', 'world:psychology/180', 'kb'),
  ('obj:rumination', 'has_part', 'obj:emotion', NULL, 2, 'kb', 'world:psychology/180', 'kb'),
  ('obj:emotion_expression', 'used_for', 'act:talk', NULL, 2, 'kb', 'world:psychology/180', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:psy180_demand_appears', 'obj:psychological_stimulus', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:psychology/180'),
  ('ev:psy180_load_increases', 'obj:cognitive_load', 'sg', 'возрастать/возрасти', '', 0, NULL, 'world:psychology/180'),
  ('ev:psy180_attention_narrows', 'obj:attention', 'sg', 'сужаться/сузиться', '', 0, NULL, 'world:psychology/180'),
  ('ev:psy180_memory_overloaded', 'obj:memory', 'sg', 'перегружаться/перегрузиться', '', 0, NULL, 'world:psychology/180'),
  ('ev:psy180_coping_starts', 'obj:coping', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:psychology/180'),
  ('ev:psy180_strategy_chosen', 'obj:decision_making', 'sg', 'выбирать/выбрать', 'способ:acc_sg', 0, NULL, 'world:psychology/180'),
  ('ev:psy180_emotion_regulated', 'obj:emotion_regulation', 'sg', 'изменять/изменить', 'переживание:acc_sg', 0, NULL, 'world:psychology/180'),
  ('ev:psy180_resilience_preserved', 'obj:resilience', 'sg', 'сохраняться/сохраниться', '', 0, NULL, 'world:psychology/180'),
  ('ev:psy180_stress_accumulates', 'obj:stress', 'sg', 'накапливаться/накопиться', '', 0, NULL, 'world:psychology/180'),
  ('ev:psy180_burnout_develops', 'obj:burnout', 'sg', 'развиваться/развиться', '', 0, NULL, 'world:psychology/180'),
  ('ev:psy180_model_observed', 'obj:observational_learning', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:psychology/180'),
  ('ev:psy180_action_reproduced', 'obj:imitation', 'sg', 'воспроизводить/воспроизвести', 'действие:acc_sg', 0, NULL, 'world:psychology/180');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:psy180_demand_appears', 'ev:psy180_load_increases', 1, 'world:psychology/180'),
  ('ev:psy180_load_increases', 'ev:psy180_attention_narrows', 1, 'world:psychology/180'),
  ('ev:psy180_load_increases', 'ev:psy180_memory_overloaded', 2, 'world:psychology/180'),
  ('ev:psy180_attention_narrows', 'ev:psy180_coping_starts', 1, 'world:psychology/180'),
  ('ev:psy180_coping_starts', 'ev:psy180_strategy_chosen', 1, 'world:psychology/180'),
  ('ev:psy180_strategy_chosen', 'ev:psy180_emotion_regulated', 1, 'world:psychology/180'),
  ('ev:psy180_emotion_regulated', 'ev:psy180_resilience_preserved', 1, 'world:psychology/180'),
  ('ev:psy180_demand_appears', 'ev:psy180_stress_accumulates', 2, 'world:psychology/180'),
  ('ev:psy180_stress_accumulates', 'ev:psy180_burnout_develops', 1, 'world:psychology/180'),
  ('ev:psy180_model_observed', 'ev:psy180_action_reproduced', 1, 'world:psychology/180'),
  ('ev:psy180_action_reproduced', 'ev:psy180_coping_starts', 2, 'world:psychology/180'),
  ('ev:psy180_memory_overloaded', 'ev:psy180_coping_starts', 3, 'world:psychology/180');
