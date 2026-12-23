-- Спорт и физическая культура: события и причины — разминка и травмы, тренировка и результат, игра команды,
-- полёт мяча, награждение и отмена матча. Связи с медициной (мышцы крепнут, сердце крепнет), физикой (движение,
-- притяжение Земли) и картиной мира (дождь, радость), историей (Олимпийские игры).
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:sport/30'.
-- Исполнитель дорожки «Спорт и физическая культура», задача 3.

DELETE FROM rita_event WHERE source = 'world:sport/30';
DELETE FROM rita_causal WHERE source = 'world:sport/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:sport_warmup_warms', 'obj:warm_up', 'sg', 'разогревать/разогреть', 'мышца:acc_pl', 0, NULL, 'world:sport/30'),
  ('ev:sport_muscles_warm', 'obj:muscle', 'pl', 'нагреваться', '', 0, 'тёплый', 'world:sport/30'),
  ('ev:sport_injuries_fewer', 'word:травма', 'sg', 'случаться/случиться', 'реже', 0, NULL, 'world:sport/30'),
  ('ev:sport_training_strengthens', 'obj:training', 'sg', 'укреплять/укрепить', 'мышца:acc_pl', 0, NULL, 'world:sport/30'),
  ('ev:sport_athlete_trains', 'obj:athlete', 'sg', 'упражняться', '', 0, NULL, 'world:sport/30'),
  ('ev:sport_result_grows', 'word:результат', 'sg', 'расти/вырасти', '', 0, NULL, 'world:sport/30'),
  ('ev:sport_team_plays_together', 'obj:team', 'sg', 'сыгрываться/сыграться', '', 0, 'сыгранный', 'world:sport/30'),
  ('ev:sport_team_wins', 'obj:team', 'sg', 'побеждать/победить', 'чаще', 0, NULL, 'world:sport/30'),
  ('ev:sport_fans_support', 'obj:sports_fan', 'pl', 'поддерживать/поддержать', 'команда:acc_sg', 0, NULL, 'world:sport/30'),
  ('ev:sport_competition_begins', 'obj:competition', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:sport/30'),
  ('ev:sport_fans_come', 'obj:sports_fan', 'pl', 'приходить/прийти', 'на стадион:acc_sg', 0, NULL, 'world:sport/30'),
  ('ev:sport_stadium_fills', 'obj:stadium', 'sg', 'заполняться/заполниться', 'зритель:ins_pl', 0, 'полный', 'world:sport/30'),
  ('ev:sport_ball_kicked', 'word:кто-то', 'sg', 'ударять/ударить', 'по мяч:dat_sg сильнее', 0, NULL, 'world:sport/30'),
  ('ev:sport_ball_flies', 'obj:ball_sport', 'sg', 'лететь/полететь', 'дальше', 0, NULL, 'world:sport/30'),
  ('ev:sport_ball_falls', 'obj:ball_sport', 'sg', 'падать', '', 0, NULL, 'world:sport/30'),
  ('ev:sport_ball_bounces', 'obj:ball_sport', 'sg', 'отскакивать/отскочить', 'от пол:gen_sg', 0, NULL, 'world:sport/30'),
  ('ev:sport_coach_prepares', 'obj:coach', 'sg', 'готовить/подготовить', 'спортсмен:acc_pl', 0, NULL, 'world:sport/30'),
  ('ev:sport_record_set', 'obj:record', 'sg', 'устанавливаться/установиться', '', 0, NULL, 'world:sport/30'),
  ('ev:sport_exercise_repeated', 'obj:exercise', 'sg', 'повторяться', '', 0, NULL, 'world:sport/30'),
  ('ev:sport_movement_precise', 'obj:motion', 'sg', 'становиться/стать', 'точный:ins_sg_n', 0, 'точный', 'world:sport/30'),
  ('ev:sport_judge_whistles', 'obj:sports_judge', 'sg', 'свистеть/свистнуть', 'в свисток:acc_sg', 0, NULL, 'world:sport/30'),
  ('ev:sport_match_ends', 'obj:match', 'sg', 'заканчиваться/закончиться', '', 0, NULL, 'world:sport/30'),
  ('ev:sport_match_cancelled', 'obj:match', 'sg', 'отменяться/отмениться', '', 0, NULL, 'world:sport/30'),
  ('ev:sport_medal_awarded', 'word:кто-то', 'sg', 'вручать/вручить', 'медаль:acc_pl призёр:dat_pl', 0, NULL, 'world:sport/30'),
  ('ev:sport_swimming_trains', 'obj:swimming_sport', 'sg', 'тренировать/натренировать', 'мышца:acc_pl', 0, NULL, 'world:sport/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:sport_warmup_warms', 'ev:sport_muscles_warm', 1, 'world:sport/30'),
  ('ev:sport_muscles_warm', 'ev:sport_injuries_fewer', 1, 'world:sport/30'),
  ('ev:sport_training_strengthens', 'ev:muscles_strong', 1, 'world:sport/30'),
  ('ev:muscles_strong', 'ev:sport_result_grows', 1, 'world:sport/30'),
  ('ev:sport_swimming_trains', 'ev:muscles_strong', 2, 'world:sport/30'),
  ('ev:sport_coach_prepares', 'ev:sport_athlete_trains', 1, 'world:sport/30'),
  ('ev:sport_athlete_trains', 'ev:sport_record_set', 1, 'world:sport/30'),
  ('ev:sport_athlete_trains', 'ev:heart_strong', 4, 'world:sport/30'),
  ('ev:sport_team_plays_together', 'ev:sport_team_wins', 1, 'world:sport/30'),
  ('ev:sport_fans_support', 'ev:sport_team_wins', 2, 'world:sport/30'),
  ('ev:sport_competition_begins', 'ev:sport_fans_come', 1, 'world:sport/30'),
  ('ev:olympic_games_are_held', 'ev:sport_fans_come', 2, 'world:sport/30'),
  ('ev:sport_fans_come', 'ev:sport_stadium_fills', 1, 'world:sport/30'),
  ('ev:sport_competition_begins', 'ev:sport_fans_support', 2, 'world:sport/30'),
  ('ev:sport_ball_kicked', 'ev:sport_ball_flies', 1, 'world:sport/30'),
  ('ev:sport_ball_flies', 'ev:sport_ball_falls', 1, 'world:sport/30'),
  ('ev:gravity', 'ev:sport_ball_falls', 2, 'world:sport/30'),
  ('ev:sport_ball_falls', 'ev:sport_ball_bounces', 1, 'world:sport/30'),
  ('ev:sport_exercise_repeated', 'ev:sport_movement_precise', 1, 'world:sport/30'),
  ('ev:sport_movement_precise', 'ev:sport_result_grows', 2, 'world:sport/30'),
  ('ev:sport_judge_whistles', 'ev:sport_match_ends', 1, 'world:sport/30'),
  ('ev:rain_falls', 'ev:sport_match_cancelled', 8, 'world:sport/30'),
  ('ev:sport_match_ends', 'ev:sport_medal_awarded', 1, 'world:sport/30'),
  ('ev:sport_medal_awarded', 'ev:human_glad', 1, 'world:sport/30');
