-- Анатомия и физиология: дополнительные связи систем органов и причинные цепочки дыхания,
-- питания, выделения и нервной регуляции. Новых понятий нет; сведения справочные, без назначений.
-- Источник: Большая российская энциклопедия, статьи «Дыхание», «Пищеварение», «Кровообращение»,
-- «Выделение», «Нервная система»; учебник анатомии и физиологии человека.
-- Метка строк — source = 'world:anatomy/180'.

DELETE FROM rita_relation WHERE source = 'world:anatomy/180';
DELETE FROM rita_event WHERE source = 'world:anatomy/180';
DELETE FROM rita_causal WHERE source = 'world:anatomy/180';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:respiratory_system', 'used_for', 'act:breathe', NULL, 1, 'kb', 'world:anatomy/180', 'kb'),
  ('obj:digestive_system', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:anatomy/180', 'kb'),
  ('obj:circulatory_system', 'has_part', 'obj:capillary', NULL, 8, 'kb', 'world:anatomy/180', 'kb'),
  ('obj:capillary', 'part_of', 'obj:circulatory_system', NULL, 1, 'kb', 'world:anatomy/180', 'kb'),
  ('obj:respiratory_system', 'has_part', 'obj:lung', 2, 1, 'kb', 'world:anatomy/180', 'kb'),
  ('obj:lung', 'part_of', 'obj:respiratory_system', NULL, 1, 'kb', 'world:anatomy/180', 'kb'),
  ('obj:digestive_system', 'has_part', 'obj:stomach', 1, 1, 'kb', 'world:anatomy/180', 'kb'),
  ('obj:stomach', 'part_of', 'obj:digestive_system', NULL, 1, 'kb', 'world:anatomy/180', 'kb'),
  ('obj:digestive_system', 'has_part', 'obj:intestine', 1, 2, 'kb', 'world:anatomy/180', 'kb'),
  ('obj:intestine', 'part_of', 'obj:digestive_system', NULL, 1, 'kb', 'world:anatomy/180', 'kb'),
  ('obj:circulatory_system', 'has_part', 'obj:blood', NULL, 1, 'kb', 'world:anatomy/180', 'kb'),
  ('obj:blood', 'part_of', 'obj:circulatory_system', NULL, 1, 'kb', 'world:anatomy/180', 'kb'),
  ('obj:nervous_system', 'has_part', 'obj:brain', 1, 1, 'kb', 'world:anatomy/180', 'kb'),
  ('obj:brain', 'part_of', 'obj:nervous_system', NULL, 1, 'kb', 'world:anatomy/180', 'kb'),
  ('obj:nervous_system', 'used_for', 'act:move', NULL, 1, 'kb', 'world:anatomy/180', 'kb'),
  ('obj:lung', 'needs', 'obj:air', NULL, 1, 'kb', 'world:anatomy/180', 'kb'),
  ('obj:erythrocyte', 'needs', 'obj:oxygen', NULL, 1, 'kb', 'world:anatomy/180', 'kb'),
  ('obj:heart', 'needs', 'obj:oxygen', NULL, 1, 'kb', 'world:anatomy/180', 'kb'),
  ('obj:intestine', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:anatomy/180', 'kb'),
  ('obj:muscle', 'needs', 'obj:blood', NULL, 4, 'kb', 'world:anatomy/180', 'kb'),
  ('obj:alveolus', 'part_of', 'obj:lung', NULL, 1, 'kb', 'world:anatomy/180', 'kb'),
  ('obj:nephron', 'part_of', 'obj:kidney', NULL, 1, 'kb', 'world:anatomy/180', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:anat180_air_inhales', 'obj:air', 'sg', 'попадать/попасть', 'в лёгкое:acc_sg', 0, NULL, 'world:anatomy/180'),
  ('ev:anat180_diaphragm_contracts', 'obj:diaphragm', 'sg', 'сокращаться/сократиться', '', 0, NULL, 'world:anatomy/180'),
  ('ev:anat180_alveoli_exchange', 'obj:alveolus', 'pl', 'работать', '', 0, NULL, 'world:anatomy/180'),
  ('ev:anat180_blood_tissues', 'obj:blood', 'sg', 'доходить/дойти', 'до ткань:gen_pl', 0, NULL, 'world:anatomy/180'),
  ('ev:anat180_food_intestine', 'obj:food', 'sg', 'попадать/попасть', 'в кишечник:acc_sg', 0, NULL, 'world:anatomy/180'),
  ('ev:anat180_nutrients_absorb', 'word:вещество', 'pl', 'всасываться/всосаться', 'в кровь:acc_sg', 0, NULL, 'world:anatomy/180'),
  ('ev:anat180_neuron_signal', 'obj:neuron', 'sg', 'передавать/передать', 'сигнал:acc_sg', 0, NULL, 'world:anatomy/180'),
  ('ev:anat180_muscle_contracts', 'obj:muscle', 'sg', 'сокращаться/сократиться', '', 0, NULL, 'world:anatomy/180'),
  ('ev:anat180_body_moves', 'obj:human', 'sg', 'двигаться/двинуться', '', 0, NULL, 'world:anatomy/180'),
  ('ev:anat180_thyroid_works', 'obj:thyroid_gland', 'sg', 'работать', '', 0, NULL, 'world:anatomy/180');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:anat180_diaphragm_contracts', 'ev:anat180_air_inhales', 1, 'world:anatomy/180'),
  ('ev:anat180_air_inhales', 'ev:anat180_alveoli_exchange', 1, 'world:anatomy/180'),
  ('ev:anat180_food_intestine', 'ev:anat180_nutrients_absorb', 1, 'world:anatomy/180'),
  ('ev:anat180_nutrients_absorb', 'ev:anat180_blood_tissues', 2, 'world:anatomy/180'),
  ('ev:anat180_blood_tissues', 'ev:kidney_filters', 1, 'world:anatomy/180'),
  ('ev:kidney_filters', 'ev:urine_forms', 1, 'world:anatomy/180'),
  ('ev:anat180_neuron_signal', 'ev:anat180_muscle_contracts', 1, 'world:anatomy/180'),
  ('ev:anat180_muscle_contracts', 'ev:anat180_body_moves', 1, 'world:anatomy/180'),
  ('ev:anat180_neuron_signal', 'ev:anat180_body_moves', 2, 'world:anatomy/180'),
  ('ev:hormone_enters_blood', 'ev:anat180_thyroid_works', 1, 'world:anatomy/180');
