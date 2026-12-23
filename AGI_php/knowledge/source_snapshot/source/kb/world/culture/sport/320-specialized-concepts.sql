-- Спорт и физическая культура: специализированные виды, роли, элементы соревнований и инвентарь.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:sport/320'.

DELETE FROM rita_concept WHERE source = 'world:sport/320';
DELETE FROM rita_relation WHERE source = 'world:sport/320';
DELETE FROM rita_essence WHERE source = 'world:sport/320';
DELETE FROM rita_domain_member WHERE source = 'world:sport/320';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:sprint', 'object', 'бег', 'спринтерский', '', 'm', 'kb', 'world:sport/320', 'kb', NULL),
  ('obj:marathon', 'object', 'марафон', '', '', 'm', 'kb', 'world:sport/320', 'kb', NULL),
  ('obj:long_jump', 'object', 'прыжок', 'длинный', '', 'm', 'kb', 'world:sport/320', 'kb', NULL),
  ('obj:high_jump', 'object', 'прыжок', 'высотный', '', 'm', 'kb', 'world:sport/320', 'kb', NULL),
  ('obj:shot_put', 'object', 'толкание', '', 'ядро:gen_sg', 'n', 'kb', 'world:sport/320', 'kb', NULL),
  ('obj:freestyle_swimming', 'object', 'плавание', 'вольный', '', 'n', 'kb', 'world:sport/320', 'kb', NULL),
  ('obj:backstroke_swimming', 'object', 'плавание', '', 'на спина:prep_sg', 'n', 'kb', 'world:sport/320', 'kb', NULL),
  ('obj:football_goalkeeper', 'object', 'вратарь', 'футбольный', '', 'm', 'kb', 'world:sport/320', 'kb', NULL),
  ('obj:football_defender', 'object', 'защитник', 'футбольный', '', 'm', 'kb', 'world:sport/320', 'kb', NULL),
  ('obj:football_forward', 'object', 'нападающий', 'футбольный', '', 'm', 'kb', 'world:sport/320', 'kb', NULL),
  ('obj:starting_block', 'object', 'колодка', 'стартовый', '', 'f', 'kb', 'world:sport/320', 'kb', NULL),
  ('obj:stopwatch_sport', 'object', 'секундомер', 'спортивный', '', 'm', 'kb', 'world:sport/320', 'kb', NULL),
  ('obj:starting_line', 'object', 'линия', 'стартовый', '', 'f', 'kb', 'world:sport/320', 'kb', NULL),
  ('obj:finish_line', 'object', 'линия', 'финишный', '', 'f', 'kb', 'world:sport/320', 'kb', NULL),
  ('obj:track_lane', 'object', 'дорожка', 'беговой', '', 'f', 'kb', 'world:sport/320', 'kb', NULL),
  ('obj:relay_baton', 'object', 'палочка', 'эстафетный', '', 'f', 'kb', 'world:sport/320', 'kb', NULL),
  ('obj:sports_mat', 'object', 'мат', 'гимнастический', '', 'm', 'kb', 'world:sport/320', 'kb', NULL),
  ('obj:balance_beam', 'object', 'бревно', 'гимнастический', '', 'n', 'kb', 'world:sport/320', 'kb', NULL),
  ('obj:interval_training', 'object', 'тренировка', 'интервальный', '', 'f', 'kb', 'world:sport/320', 'kb', NULL),
  ('obj:qualification_round', 'object', 'раунд', 'квалификационный', '', 'm', 'kb', 'world:sport/320', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:sprint', 'is_a', 'obj:athletics', NULL, 1, 'kb', 'world:sport/320', 'kb'),
  ('obj:marathon', 'is_a', 'obj:athletics', NULL, 1, 'kb', 'world:sport/320', 'kb'),
  ('obj:long_jump', 'is_a', 'obj:athletics', NULL, 1, 'kb', 'world:sport/320', 'kb'),
  ('obj:high_jump', 'is_a', 'obj:athletics', NULL, 1, 'kb', 'world:sport/320', 'kb'),
  ('obj:shot_put', 'is_a', 'obj:athletics', NULL, 1, 'kb', 'world:sport/320', 'kb'),
  ('obj:freestyle_swimming', 'is_a', 'obj:swimming_sport', NULL, 1, 'kb', 'world:sport/320', 'kb'),
  ('obj:backstroke_swimming', 'is_a', 'obj:swimming_sport', NULL, 1, 'kb', 'world:sport/320', 'kb'),
  ('obj:football_goalkeeper', 'is_a', 'obj:athlete', NULL, 1, 'kb', 'world:sport/320', 'kb'),
  ('obj:football_defender', 'is_a', 'obj:athlete', NULL, 1, 'kb', 'world:sport/320', 'kb'),
  ('obj:football_forward', 'is_a', 'obj:athlete', NULL, 1, 'kb', 'world:sport/320', 'kb'),
  ('obj:starting_block', 'is_a', 'obj:sports_equipment', NULL, 1, 'kb', 'world:sport/320', 'kb'),
  ('obj:stopwatch_sport', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:sport/320', 'kb'),
  ('obj:starting_line', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:sport/320', 'kb'),
  ('obj:finish_line', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:sport/320', 'kb'),
  ('obj:track_lane', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:sport/320', 'kb'),
  ('obj:relay_baton', 'is_a', 'obj:sports_equipment', NULL, 1, 'kb', 'world:sport/320', 'kb'),
  ('obj:sports_mat', 'is_a', 'obj:sports_equipment', NULL, 1, 'kb', 'world:sport/320', 'kb'),
  ('obj:balance_beam', 'is_a', 'obj:gym_apparatus', NULL, 1, 'kb', 'world:sport/320', 'kb'),
  ('obj:interval_training', 'is_a', 'obj:training', NULL, 1, 'kb', 'world:sport/320', 'kb'),
  ('obj:qualification_round', 'is_a', 'obj:competition', NULL, 1, 'kb', 'world:sport/320', 'kb'),
  ('obj:starting_block', 'used_for', 'act:move', NULL, 2, 'kb', 'world:sport/320', 'kb'),
  ('obj:stopwatch_sport', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:sport/320', 'kb'),
  ('obj:relay_baton', 'used_for', 'act:move', NULL, 2, 'kb', 'world:sport/320', 'kb'),
  ('obj:sports_mat', 'used_for', 'act:move', NULL, 2, 'kb', 'world:sport/320', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:sprint', 1, 'essential', 'is_a', 'obj:athletics', 'спринтерский бег — бег на короткую дистанцию с максимально возможной скоростью', 'world:sport/320'),
  ('obj:marathon', 1, 'essential', 'is_a', 'obj:athletics', 'марафон — беговая дистанция на выносливость длиной 42 километра 195 метров', 'world:sport/320'),
  ('obj:long_jump', 1, 'essential', 'is_a', 'obj:athletics', 'длинный прыжок — дисциплина лёгкой атлетики, в которой спортсмен прыгает в длину с разбега', 'world:sport/320'),
  ('obj:high_jump', 1, 'essential', 'is_a', 'obj:athletics', 'высотный прыжок — дисциплина лёгкой атлетики, в которой спортсмен преодолевает планку без сбивания', 'world:sport/320'),
  ('obj:shot_put', 1, 'essential', 'is_a', 'obj:athletics', 'толкание ядра — дисциплина лёгкой атлетики, в которой спортсмен толкает тяжёлое ядро одной рукой', 'world:sport/320'),
  ('obj:freestyle_swimming', 1, 'essential', 'is_a', 'obj:swimming_sport', 'вольное плавание — способ плавания, при котором участник выбирает технику движения по дистанции', 'world:sport/320'),
  ('obj:backstroke_swimming', 1, 'essential', 'is_a', 'obj:swimming_sport', 'плавание на спине — способ плавания, при котором спортсмен движется на спине лицом вверх', 'world:sport/320'),
  ('obj:football_goalkeeper', 1, 'essential', 'is_a', 'obj:athlete', 'футбольный вратарь — игрок, который защищает ворота и может брать мяч руками в своей штрафной площади', 'world:sport/320'),
  ('obj:football_defender', 1, 'essential', 'is_a', 'obj:athlete', 'футбольный защитник — игрок, который препятствует атакам соперника и помогает защищать ворота', 'world:sport/320'),
  ('obj:football_forward', 1, 'essential', 'is_a', 'obj:athlete', 'футбольный нападающий — игрок, который участвует в атаках и старается забить гол', 'world:sport/320'),
  ('obj:starting_block', 1, 'essential', 'is_a', 'obj:sports_equipment', 'стартовая колодка — опора для ног спортсмена при старте в спринтерском беге', 'world:sport/320'),
  ('obj:stopwatch_sport', 1, 'essential', 'is_a', 'obj:device', 'спортивный секундомер — прибор для измерения продолжительности упражнения или результата', 'world:sport/320'),
  ('obj:starting_line', 1, 'essential', 'is_a', 'obj:part_notion', 'стартовая линия — обозначенная граница, от которой начинается дистанция соревнования', 'world:sport/320'),
  ('obj:finish_line', 1, 'essential', 'is_a', 'obj:part_notion', 'финишная линия — обозначенная граница, пересечение которой завершает дистанцию соревнования', 'world:sport/320'),
  ('obj:track_lane', 1, 'essential', 'is_a', 'obj:part_notion', 'беговая дорожка — выделенная полоса легкоатлетической дорожки для движения участника', 'world:sport/320'),
  ('obj:relay_baton', 1, 'essential', 'is_a', 'obj:sports_equipment', 'эстафетная палочка — лёгкий предмет, который участники передают друг другу в эстафете', 'world:sport/320'),
  ('obj:sports_mat', 1, 'essential', 'is_a', 'obj:sports_equipment', 'гимнастический мат — мягкое покрытие для безопасного выполнения упражнений', 'world:sport/320'),
  ('obj:balance_beam', 1, 'essential', 'is_a', 'obj:gym_apparatus', 'гимнастическое бревно — узкий горизонтальный снаряд для упражнений на равновесие', 'world:sport/320'),
  ('obj:interval_training', 1, 'essential', 'is_a', 'obj:training', 'интервальная тренировка — тренировка с чередованием отрезков работы и восстановления', 'world:sport/320'),
  ('obj:qualification_round', 1, 'essential', 'is_a', 'obj:competition', 'квалификационный раунд — этап соревнования, в котором участники отбираются для следующего этапа', 'world:sport/320');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.sport', 'obj:sprint', 'world:sport/320'),
  ('dom:culture.sport', 'obj:marathon', 'world:sport/320'),
  ('dom:culture.sport', 'obj:long_jump', 'world:sport/320'),
  ('dom:culture.sport', 'obj:high_jump', 'world:sport/320'),
  ('dom:culture.sport', 'obj:shot_put', 'world:sport/320'),
  ('dom:culture.sport', 'obj:freestyle_swimming', 'world:sport/320'),
  ('dom:culture.sport', 'obj:backstroke_swimming', 'world:sport/320'),
  ('dom:culture.sport', 'obj:football_goalkeeper', 'world:sport/320'),
  ('dom:culture.sport', 'obj:football_defender', 'world:sport/320'),
  ('dom:culture.sport', 'obj:football_forward', 'world:sport/320'),
  ('dom:culture.sport', 'obj:starting_block', 'world:sport/320'),
  ('dom:culture.sport', 'obj:stopwatch_sport', 'world:sport/320'),
  ('dom:culture.sport', 'obj:starting_line', 'world:sport/320'),
  ('dom:culture.sport', 'obj:finish_line', 'world:sport/320'),
  ('dom:culture.sport', 'obj:track_lane', 'world:sport/320'),
  ('dom:culture.sport', 'obj:relay_baton', 'world:sport/320'),
  ('dom:culture.sport', 'obj:sports_mat', 'world:sport/320'),
  ('dom:culture.sport', 'obj:balance_beam', 'world:sport/320'),
  ('dom:culture.sport', 'obj:interval_training', 'world:sport/320'),
  ('dom:culture.sport', 'obj:qualification_round', 'world:sport/320');
