-- Анатомия и физиология: связи частей тела и органов с их назначением и потребностями, события работы тела и
-- причинные цепочки — движение, бег, тепло и холод, пот, питание. Понятия уже созданы в файлах 10-concepts.sql,
-- 20-organs.sql и 110-body-parts.sql; здесь — только связи и события, без повторного создания понятий. Справочно
-- (Rita/docs/23-SAFETY.md), без назначений. Метка строк — source = 'world:anatomy/130'; договор данных —
-- Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Источники: Большая российская энциклопедия, статьи «Сустав», «Мышца»,
-- «Сухожилие», «Зуб», «Язык», «Лёгкие», «Нос», «Глаз», «Кожа», «Позвоночник», «Терморегуляция», «Пищеварение»;
-- учебник анатомии и физиологии человека для медицинских училищ.

DELETE FROM rita_relation WHERE source = 'world:anatomy/130';
DELETE FROM rita_event WHERE source = 'world:anatomy/130';
DELETE FROM rita_causal WHERE source = 'world:anatomy/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:shoulder', 'has_part', 'obj:articulation', 1, 1, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:elbow', 'has_part', 'obj:articulation', 1, 1, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:wrist', 'has_part', 'obj:articulation', 1, 1, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:knee', 'has_part', 'obj:articulation', 1, 1, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:ankle', 'has_part', 'obj:articulation', 1, 1, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:head', 'has_part', 'obj:tooth', 32, 5, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:head', 'has_part', 'obj:tongue', 1, 6, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:neck_body', 'has_part', 'obj:vessel', NULL, 1, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:neck_body', 'has_part', 'obj:nerve', NULL, 2, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:tooth', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:tongue', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:tongue', 'used_for', 'act:talk', NULL, 2, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:lung', 'used_for', 'act:breathe', NULL, 1, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:nose', 'used_for', 'act:breathe', NULL, 1, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:eye', 'used_for', 'act:see', NULL, 1, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:muscle', 'used_for', 'act:move', NULL, 1, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:hand_region', 'used_for', 'act:work', NULL, 1, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:finger', 'used_for', 'act:work', NULL, 2, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:foot', 'used_for', 'act:walk', NULL, 1, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:leg_body', 'used_for', 'act:walk', NULL, 2, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:muscle', 'needs', 'obj:oxygen', NULL, 1, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:muscle', 'needs', 'obj:glucose', NULL, 2, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:muscle', 'needs', 'obj:water', NULL, 3, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:brain', 'needs', 'obj:oxygen', NULL, 1, 'kb', 'world:anatomy/130', 'kb'),
  ('obj:brain', 'needs', 'obj:glucose', NULL, 2, 'kb', 'world:anatomy/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:anat130_tendon_pulls', 'obj:tendon', 'sg', 'натягиваться/натянуться', '', 0, NULL, 'world:anatomy/130'),
  ('ev:anat130_joint_bends', 'obj:articulation', 'sg', 'сгибаться/согнуться', '', 0, NULL, 'world:anatomy/130'),
  ('ev:anat130_hand_moves', 'obj:hand', 'sg', 'двигаться/двинуться', '', 0, NULL, 'world:anatomy/130'),
  ('ev:anat130_human_runs', 'obj:human', 'sg', 'бежать/побежать', '', 0, NULL, 'world:anatomy/130'),
  ('ev:anat130_heart_faster', 'obj:heart', 'sg', 'биться', 'чаще', 0, NULL, 'world:anatomy/130'),
  ('ev:anat130_breath_faster', 'obj:lung', 'pl', 'дышать', 'чаще', 0, NULL, 'world:anatomy/130'),
  ('ev:anat130_cold_hits_skin', 'word:холод', 'sg', 'действовать/подействовать', 'на кожа:acc_sg', 0, NULL, 'world:anatomy/130'),
  ('ev:anat130_hair_rises', 'obj:hair', 'pl', 'подниматься/подняться', 'на кожа:prep_sg', 0, NULL, 'world:anatomy/130'),
  ('ev:anat130_vessels_narrow', 'obj:vessel', 'pl', 'сужаться/сузиться', 'на холод:prep_sg', 0, NULL, 'world:anatomy/130'),
  ('ev:anat130_heat_kept', 'obj:heat', 'sg', 'сохраняться/сохраниться', 'в тело:prep_sg', 0, NULL, 'world:anatomy/130'),
  ('ev:anat130_body_heats', 'word:тело', 'sg', 'нагреваться/нагреться', '', 0, NULL, 'world:anatomy/130'),
  ('ev:anat130_sweat_appears', 'word:пот', 'sg', 'выступать/выступить', 'на кожа:prep_sg', 0, NULL, 'world:anatomy/130'),
  ('ev:anat130_sweat_evaporates', 'word:пот', 'sg', 'испаряться/испариться', '', 0, NULL, 'world:anatomy/130'),
  ('ev:anat130_body_cools', 'word:тело', 'sg', 'охлаждаться/охладиться', '', 0, NULL, 'world:anatomy/130'),
  ('ev:anat130_food_in_mouth', 'obj:food', 'sg', 'попадать/попасть', 'в рот:acc_sg', 0, NULL, 'world:anatomy/130'),
  ('ev:anat130_saliva_wets', 'word:слюна', 'sg', 'смачивать/смочить', 'пища:acc_sg', 0, NULL, 'world:anatomy/130'),
  ('ev:anat130_tooth_bites', 'obj:tooth', 'pl', 'откусывать/откусить', 'пища:acc_sg', 0, NULL, 'world:anatomy/130'),
  ('ev:anat130_tongue_mixes', 'obj:tongue', 'sg', 'перемешивать/перемешать', 'пища:acc_sg', 0, NULL, 'world:anatomy/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:muscle_contracts', 'ev:anat130_tendon_pulls', 1, 'world:anatomy/130'),
  ('ev:anat130_tendon_pulls', 'ev:anat130_joint_bends', 1, 'world:anatomy/130'),
  ('ev:anat130_joint_bends', 'ev:anat130_hand_moves', 1, 'world:anatomy/130'),
  ('ev:anat130_hand_moves', 'ev:human_moves', 2, 'world:anatomy/130'),
  ('ev:muscle_contracts', 'ev:anat130_human_runs', 2, 'world:anatomy/130'),
  ('ev:anat130_human_runs', 'ev:anat130_heart_faster', 1, 'world:anatomy/130'),
  ('ev:anat130_human_runs', 'ev:anat130_breath_faster', 2, 'world:anatomy/130'),
  ('ev:anat130_human_runs', 'ev:anat130_body_heats', 4, 'world:anatomy/130'),
  ('ev:anat130_body_heats', 'ev:anat130_sweat_appears', 1, 'world:anatomy/130'),
  ('ev:anat130_sweat_appears', 'ev:anat130_sweat_evaporates', 1, 'world:anatomy/130'),
  ('ev:anat130_sweat_evaporates', 'ev:anat130_body_cools', 1, 'world:anatomy/130'),
  ('ev:anat130_cold_hits_skin', 'ev:anat130_hair_rises', 1, 'world:anatomy/130'),
  ('ev:anat130_cold_hits_skin', 'ev:anat130_vessels_narrow', 2, 'world:anatomy/130'),
  ('ev:anat130_vessels_narrow', 'ev:anat130_heat_kept', 1, 'world:anatomy/130'),
  ('ev:anat130_food_in_mouth', 'ev:anat130_tooth_bites', 1, 'world:anatomy/130'),
  ('ev:anat130_food_in_mouth', 'ev:anat130_saliva_wets', 2, 'world:anatomy/130'),
  ('ev:anat130_food_in_mouth', 'ev:anat130_tongue_mixes', 3, 'world:anatomy/130'),
  ('ev:anat130_tooth_bites', 'ev:teeth_grind', 2, 'world:anatomy/130'),
  ('ev:anat130_saliva_wets', 'ev:food_enters_stomach', 2, 'world:anatomy/130'),
  ('ev:anat130_tongue_mixes', 'ev:food_enters_stomach', 3, 'world:anatomy/130');
