-- Анатомия и физиология: события и причины — как работает тело. Дыхание и газообмен, работа сердца и движение
-- крови, пищеварение и энергия, зрение и слух, рефлекс на горячее, гормоны и очистка крови почками. Справочно
-- (Rita/docs/23-SAFETY.md), без назначений. Метка строк — source = 'world:anatomy/30'; договор данных —
-- Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Источники: Большая российская энциклопедия, статьи «Дыхание»,
-- «Кровообращение», «Пищеварение», «Зрение», «Слух», «Рефлекс», «Гормоны», «Почка»; учебник анатомии и
-- физиологии человека для медицинских училищ.

DELETE FROM rita_event WHERE source = 'world:anatomy/30';
DELETE FROM rita_causal WHERE source = 'world:anatomy/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:air_fills_alveoli', 'obj:air', 'sg', 'попадать/попасть', 'в альвеола:acc_pl', 0, NULL, 'world:anatomy/30'),
  ('ev:oxygen_enters_blood', 'obj:oxygen', 'sg', 'попадать/попасть', 'в кровь:acc_sg', 0, NULL, 'world:anatomy/30'),
  ('ev:heart_contracts', 'obj:heart', 'sg', 'сокращаться/сократиться', '', 0, NULL, 'world:anatomy/30'),
  ('ev:heart_pushes_blood', 'obj:heart', 'sg', 'выталкивать/вытолкнуть', 'кровь:acc_sg', 0, NULL, 'world:anatomy/30'),
  ('ev:blood_carries_oxygen', 'obj:blood', 'sg', 'переносить/перенести', 'кислород:acc_sg', 0, NULL, 'world:anatomy/30'),
  ('ev:blood_reaches_tissues', 'obj:blood', 'sg', 'доходить/дойти', 'до ткань:gen_pl', 0, NULL, 'world:anatomy/30'),
  ('ev:blood_gives_oxygen', 'obj:blood', 'sg', 'отдавать/отдать', 'кислород:acc_sg ткань:dat_pl', 0, NULL, 'world:anatomy/30'),
  ('ev:food_enters_stomach', 'obj:food', 'sg', 'попадать/попасть', 'в желудок:acc_sg', 0, NULL, 'world:anatomy/30'),
  ('ev:stomach_digests_food', 'obj:stomach', 'sg', 'переваривать/переварить', 'пища:acc_sg', 0, NULL, 'world:anatomy/30'),
  ('ev:nutrients_appear', 'word:вещества', 'pl', 'появляться/появиться', 'из пища:gen_sg', 0, NULL, 'world:anatomy/30'),
  ('ev:nutrients_enter_blood', 'word:вещества', 'pl', 'всасываться/всосаться', 'в кровь:acc_sg', 0, NULL, 'world:anatomy/30'),
  ('ev:light_enters_eye', 'obj:light', 'sg', 'попадать/попасть', 'в глаз:acc_sg', 0, NULL, 'world:anatomy/30'),
  ('ev:eye_receives_light', 'obj:eye', 'sg', 'воспринимать/воспринять', 'свет:acc_sg', 0, NULL, 'world:anatomy/30'),
  ('ev:nerve_transmits_signal', 'obj:nerve', 'sg', 'передавать/передать', 'сигнал:acc_sg', 0, NULL, 'world:anatomy/30'),
  ('ev:signal_goes_to_brain', 'word:сигнал', 'sg', 'доходить/дойти', 'до мозг:gen_sg', 0, NULL, 'world:anatomy/30'),
  ('ev:brain_understands', 'obj:brain', 'sg', 'понимать/понять', 'сигнал:acc_sg', 0, NULL, 'world:anatomy/30'),
  ('ev:hand_touches_hot', 'obj:hand', 'sg', 'касаться/коснуться', 'горячий:gen_sg_m предмет:gen_sg', 0, NULL, 'world:anatomy/30'),
  ('ev:nerve_carries_pain', 'obj:nerve', 'sg', 'передавать/передать', 'сигнал:acc_sg', 0, NULL, 'world:anatomy/30'),
  ('ev:hand_pulls_back', 'obj:hand', 'sg', 'отдёргиваться/отдёрнуться', 'от горячий:gen_sg_m предмет:gen_sg', 0, NULL, 'world:anatomy/30'),
  ('ev:hormone_enters_blood', 'obj:hormone', 'sg', 'попадать/попасть', 'в кровь:acc_sg', 0, NULL, 'world:anatomy/30'),
  ('ev:kidney_cleans_blood', 'obj:kidney', 'sg', 'очищать/очистить', 'кровь:acc_sg', 0, NULL, 'world:anatomy/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:air_enters_nose', 'ev:air_fills_alveoli', 1, 'world:anatomy/30'),
  ('ev:air_fills_alveoli', 'ev:oxygen_enters_blood', 1, 'world:anatomy/30'),
  ('ev:oxygen_enters_blood', 'ev:blood_carries_oxygen', 1, 'world:anatomy/30'),
  ('ev:oxygen_enters_blood', 'ev:body_energy', 2, 'world:anatomy/30'),
  ('ev:heart_contracts', 'ev:heart_pushes_blood', 1, 'world:anatomy/30'),
  ('ev:heart_pushes_blood', 'ev:blood_flows_vessels', 1, 'world:anatomy/30'),
  ('ev:blood_flows_vessels', 'ev:blood_carries_oxygen', 2, 'world:anatomy/30'),
  ('ev:blood_carries_oxygen', 'ev:blood_reaches_tissues', 1, 'world:anatomy/30'),
  ('ev:blood_reaches_tissues', 'ev:blood_gives_oxygen', 1, 'world:anatomy/30'),
  ('ev:body_needs_oxygen', 'ev:heart_contracts', 1, 'world:anatomy/30'),
  ('ev:food_enters_stomach', 'ev:stomach_digests_food', 1, 'world:anatomy/30'),
  ('ev:enzymes_speed', 'ev:stomach_digests_food', 2, 'world:anatomy/30'),
  ('ev:stomach_digests_food', 'ev:nutrients_appear', 1, 'world:anatomy/30'),
  ('ev:nutrients_appear', 'ev:nutrients_enter_blood', 1, 'world:anatomy/30'),
  ('ev:nutrients_enter_blood', 'ev:body_energy', 3, 'world:anatomy/30'),
  ('ev:gland_produces', 'ev:hormone_enters_blood', 1, 'world:anatomy/30'),
  ('ev:hormone_enters_blood', 'ev:hormone_regulates', 2, 'world:anatomy/30'),
  ('ev:blood_flows_vessels', 'ev:kidney_cleans_blood', 3, 'world:anatomy/30'),
  ('ev:kidney_cleans_blood', 'ev:urine_forms', 2, 'world:anatomy/30'),
  ('ev:light_enters_eye', 'ev:eye_receives_light', 1, 'world:anatomy/30'),
  ('ev:eye_receives_light', 'ev:nerve_transmits_signal', 1, 'world:anatomy/30'),
  ('ev:nerve_transmits_signal', 'ev:signal_goes_to_brain', 1, 'world:anatomy/30'),
  ('ev:ear_hears', 'ev:signal_goes_to_brain', 2, 'world:anatomy/30'),
  ('ev:signal_goes_to_brain', 'ev:brain_understands', 1, 'world:anatomy/30'),
  ('ev:hand_touches_hot', 'ev:nerve_carries_pain', 1, 'world:anatomy/30'),
  ('ev:nerve_carries_pain', 'ev:reflex_occurs', 3, 'world:anatomy/30'),
  ('ev:reflex_occurs', 'ev:hand_pulls_back', 1, 'world:anatomy/30'),
  ('ev:hand_pulls_back', 'ev:muscle_contracts', 2, 'world:anatomy/30');
