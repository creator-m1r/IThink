-- Спорт и физическая культура: физические качества, подготовка, правила и результаты.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:sport/310'.

DELETE FROM rita_concept WHERE source = 'world:sport/310';
DELETE FROM rita_relation WHERE source = 'world:sport/310';
DELETE FROM rita_essence WHERE source = 'world:sport/310';
DELETE FROM rita_domain_member WHERE source = 'world:sport/310';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:sport_fitness', 'object', 'подготовленность', 'физический', '', 'f', 'kb', 'world:sport/310', 'kb', NULL),
  ('obj:endurance', 'object', 'выносливость', '', '', 'f', 'kb', 'world:sport/310', 'kb', NULL),
  ('obj:sport_strength', 'object', 'сила', 'физический', '', 'f', 'kb', 'world:sport/310', 'kb', NULL),
  ('obj:flexibility', 'object', 'гибкость', '', '', 'f', 'kb', 'world:sport/310', 'kb', NULL),
  ('obj:speed_quality', 'object', 'быстрота', '', '', 'f', 'kb', 'world:sport/310', 'kb', NULL),
  ('obj:agility', 'object', 'ловкость', '', '', 'f', 'kb', 'world:sport/310', 'kb', NULL),
  ('obj:coordination', 'object', 'координация', '', '', 'f', 'kb', 'world:sport/310', 'kb', NULL),
  ('obj:sport_technique', 'object', 'техника', 'спортивный', '', 'f', 'kb', 'world:sport/310', 'kb', NULL),
  ('obj:sport_tactic', 'object', 'тактика', 'спортивный', '', 'f', 'kb', 'world:sport/310', 'kb', NULL),
  ('obj:sports_rule', 'object', 'правило', 'спортивный', '', 'n', 'kb', 'world:sport/310', 'kb', NULL),
  ('obj:fair_play', 'object', 'игра', 'честный', '', 'f', 'kb', 'world:sport/310', 'kb', NULL),
  ('obj:training_load', 'object', 'нагрузка', 'тренировочный', '', 'f', 'kb', 'world:sport/310', 'kb', NULL),
  ('obj:sport_recovery', 'object', 'восстановление', 'спортивный', '', 'n', 'kb', 'world:sport/310', 'kb', NULL),
  ('obj:sports_category', 'object', 'разряд', 'спортивный', '', 'm', 'kb', 'world:sport/310', 'kb', NULL),
  ('obj:personal_best', 'object', 'результат', 'личный', '', 'm', 'kb', 'world:sport/310', 'kb', NULL),
  ('obj:disqualification', 'object', 'дисквалификация', '', '', 'f', 'kb', 'world:sport/310', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:sport_fitness', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/310', 'kb'),
  ('obj:endurance', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/310', 'kb'),
  ('obj:sport_strength', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/310', 'kb'),
  ('obj:flexibility', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/310', 'kb'),
  ('obj:speed_quality', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/310', 'kb'),
  ('obj:agility', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/310', 'kb'),
  ('obj:coordination', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/310', 'kb'),
  ('obj:sport_technique', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/310', 'kb'),
  ('obj:sport_tactic', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/310', 'kb'),
  ('obj:sports_rule', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/310', 'kb'),
  ('obj:fair_play', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/310', 'kb'),
  ('obj:training_load', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/310', 'kb'),
  ('obj:sport_recovery', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/310', 'kb'),
  ('obj:sports_category', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/310', 'kb'),
  ('obj:personal_best', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/310', 'kb'),
  ('obj:disqualification', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/310', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:sport_fitness', 1, 'essential', 'is_a', 'obj:notion', 'физическая подготовленность — состояние развития физических качеств и двигательных умений человека', 'world:sport/310'),
  ('obj:sport_fitness', 2, 'fact', 'fact', '', 'Физическую подготовленность развивают регулярными упражнениями и тренировками.', 'world:sport/310'),
  ('obj:endurance', 1, 'essential', 'is_a', 'obj:notion', 'выносливость — способность долго выполнять нагрузку, сохраняя работоспособность', 'world:sport/310'),
  ('obj:endurance', 2, 'fact', 'fact', '', 'Выносливость особенно важна в беге на длинные дистанции и лыжных гонках.', 'world:sport/310'),
  ('obj:sport_strength', 1, 'essential', 'is_a', 'obj:notion', 'физическая сила — способность мышц создавать усилие и преодолевать сопротивление', 'world:sport/310'),
  ('obj:sport_strength', 2, 'fact', 'fact', '', 'Силу развивают упражнениями с весом тела или с отягощением.', 'world:sport/310'),
  ('obj:flexibility', 1, 'essential', 'is_a', 'obj:notion', 'гибкость — способность выполнять движения с большой амплитудой в суставах', 'world:sport/310'),
  ('obj:flexibility', 2, 'fact', 'fact', '', 'Гибкость нужна для гимнастики, фигурного катания и многих других видов спорта.', 'world:sport/310'),
  ('obj:speed_quality', 1, 'essential', 'is_a', 'obj:notion', 'быстрота — способность выполнять движение или действие за короткое время', 'world:sport/310'),
  ('obj:speed_quality', 2, 'fact', 'fact', '', 'Быстрота важна в спринтерском беге и игровых видах спорта.', 'world:sport/310'),
  ('obj:agility', 1, 'essential', 'is_a', 'obj:notion', 'ловкость — способность быстро и точно изменять движения в меняющихся условиях', 'world:sport/310'),
  ('obj:agility', 2, 'fact', 'fact', '', 'Ловкость помогает спортсмену сохранять равновесие и обходить соперника.', 'world:sport/310'),
  ('obj:coordination', 1, 'essential', 'is_a', 'obj:notion', 'координация — согласованное управление движениями разных частей тела', 'world:sport/310'),
  ('obj:coordination', 2, 'fact', 'fact', '', 'Координация нужна при прыжках, бросках и сложных гимнастических движениях.', 'world:sport/310'),
  ('obj:sport_technique', 1, 'essential', 'is_a', 'obj:notion', 'спортивная техника — способ выполнения движения или действия в определённом виде спорта', 'world:sport/310'),
  ('obj:sport_technique', 2, 'fact', 'fact', '', 'Технику осваивают повторением движений под руководством тренера.', 'world:sport/310'),
  ('obj:sport_tactic', 1, 'essential', 'is_a', 'obj:notion', 'спортивная тактика — план действий участника или команды во время соревнования', 'world:sport/310'),
  ('obj:sport_tactic', 2, 'fact', 'fact', '', 'Тактика зависит от правил вида спорта, соперника и текущего счёта.', 'world:sport/310'),
  ('obj:sports_rule', 1, 'essential', 'is_a', 'obj:notion', 'спортивное правило — установленное требование, которое определяет порядок соревнования', 'world:sport/310'),
  ('obj:sports_rule', 2, 'fact', 'fact', '', 'Судья следит за соблюдением спортивных правил.', 'world:sport/310'),
  ('obj:fair_play', 1, 'essential', 'is_a', 'obj:notion', 'честная игра — соблюдение правил и уважение к сопернику во время соревнования', 'world:sport/310'),
  ('obj:fair_play', 2, 'fact', 'fact', '', 'Принцип честной игры запрещает обман и намеренное нарушение правил.', 'world:sport/310'),
  ('obj:training_load', 1, 'essential', 'is_a', 'obj:notion', 'тренировочная нагрузка — объём и интенсивность работы спортсмена во время тренировки', 'world:sport/310'),
  ('obj:training_load', 2, 'fact', 'fact', '', 'Тренер изменяет тренировочную нагрузку с учётом подготовки и цели спортсмена.', 'world:sport/310'),
  ('obj:sport_recovery', 1, 'essential', 'is_a', 'obj:notion', 'спортивное восстановление — возвращение организма к рабочему состоянию после нагрузки', 'world:sport/310'),
  ('obj:sport_recovery', 2, 'fact', 'fact', '', 'Для восстановления спортсмену нужны отдых, сон и постепенное распределение нагрузки.', 'world:sport/310'),
  ('obj:sports_category', 1, 'essential', 'is_a', 'obj:notion', 'спортивный разряд — установленный уровень спортивной подготовленности участника', 'world:sport/310'),
  ('obj:sports_category', 2, 'fact', 'fact', '', 'Спортивный разряд присваивают за выполнение установленных нормативов.', 'world:sport/310'),
  ('obj:personal_best', 1, 'essential', 'is_a', 'obj:notion', 'личный результат — лучший результат, которого конкретный спортсмен достиг в своём выступлении', 'world:sport/310'),
  ('obj:personal_best', 2, 'fact', 'fact', '', 'Личный результат сравнивают с прежними достижениями того же спортсмена.', 'world:sport/310'),
  ('obj:disqualification', 1, 'essential', 'is_a', 'obj:notion', 'дисквалификация — исключение участника из соревнования за серьёзное нарушение правил', 'world:sport/310'),
  ('obj:disqualification', 2, 'fact', 'fact', '', 'Решение о дисквалификации принимают судьи или организаторы по правилам соревнования.', 'world:sport/310');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.sport', 'obj:sport_fitness', 'world:sport/310'),
  ('dom:culture.sport', 'obj:endurance', 'world:sport/310'),
  ('dom:culture.sport', 'obj:sport_strength', 'world:sport/310'),
  ('dom:culture.sport', 'obj:flexibility', 'world:sport/310'),
  ('dom:culture.sport', 'obj:speed_quality', 'world:sport/310'),
  ('dom:culture.sport', 'obj:agility', 'world:sport/310'),
  ('dom:culture.sport', 'obj:coordination', 'world:sport/310'),
  ('dom:culture.sport', 'obj:sport_technique', 'world:sport/310'),
  ('dom:culture.sport', 'obj:sport_tactic', 'world:sport/310'),
  ('dom:culture.sport', 'obj:sports_rule', 'world:sport/310'),
  ('dom:culture.sport', 'obj:fair_play', 'world:sport/310'),
  ('dom:culture.sport', 'obj:training_load', 'world:sport/310'),
  ('dom:culture.sport', 'obj:sport_recovery', 'world:sport/310'),
  ('dom:culture.sport', 'obj:sports_category', 'world:sport/310'),
  ('dom:culture.sport', 'obj:personal_best', 'world:sport/310'),
  ('dom:culture.sport', 'obj:disqualification', 'world:sport/310');
