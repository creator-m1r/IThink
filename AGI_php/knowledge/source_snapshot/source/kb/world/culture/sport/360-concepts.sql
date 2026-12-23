-- Спорт и физическая культура: двигательная деятельность, организация занятий и спортивные качества.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:sport/360'.

DELETE FROM rita_concept WHERE source = 'world:sport/360';
DELETE FROM rita_relation WHERE source = 'world:sport/360';
DELETE FROM rita_essence WHERE source = 'world:sport/360';
DELETE FROM rita_domain_member WHERE source = 'world:sport/360';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:physical_activity', 'object', 'активность', 'физический', '', 'f', 'kb', 'world:sport/360', 'kb', NULL),
  ('obj:motor_skill', 'object', 'навык', 'двигательный', '', 'm', 'kb', 'world:sport/360', 'kb', NULL),
  ('obj:posture', 'object', 'осанка', '', '', 'f', 'kb', 'world:sport/360', 'kb', NULL),
  ('obj:balance_quality', 'object', 'равновесие', 'спортивный', '', 'n', 'kb', 'world:sport/360', 'kb', NULL),
  ('obj:reaction_time', 'object', 'время', '', 'реакция:gen_sg', 'n', 'kb', 'world:sport/360', 'kb', NULL),
  ('obj:training_session', 'object', 'занятие', 'тренировочный', '', 'n', 'kb', 'world:sport/360', 'kb', NULL),
  ('obj:training_plan', 'object', 'план', 'тренировочный', '', 'm', 'kb', 'world:sport/360', 'kb', NULL),
  ('obj:cool_down', 'object', 'заминка', '', '', 'f', 'kb', 'world:sport/360', 'kb', NULL),
  ('obj:exercise_repetition', 'object', 'повторение', '', 'упражнение:gen_sg', 'n', 'kb', 'world:sport/360', 'kb', NULL),
  ('obj:exercise_set', 'object', 'подход', 'тренировочный', '', 'm', 'kb', 'world:sport/360', 'kb', NULL),
  ('obj:sport_interval', 'object', 'интервал', 'тренировочный', '', 'm', 'kb', 'world:sport/360', 'kb', NULL),
  ('obj:athletic_performance', 'object', 'результат', 'спортивный', '', 'm', 'kb', 'world:sport/360', 'kb', NULL),
  ('obj:individual_sport', 'object', 'спорт', 'индивидуальный', '', 'm', 'kb', 'world:sport/360', 'kb', NULL),
  ('obj:team_sport', 'object', 'спорт', 'командный', '', 'm', 'kb', 'world:sport/360', 'kb', NULL),
  ('obj:sportsmanship', 'object', 'мастерство', 'спортивный', '', 'n', 'kb', 'world:sport/360', 'kb', NULL),
  ('obj:sport_facility', 'object', 'сооружение', 'спортивный', '', 'n', 'kb', 'world:sport/360', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:physical_activity', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:sport/360', 'kb'),
  ('obj:motor_skill', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/360', 'kb'),
  ('obj:posture', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/360', 'kb'),
  ('obj:balance_quality', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/360', 'kb'),
  ('obj:reaction_time', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/360', 'kb'),
  ('obj:training_session', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:sport/360', 'kb'),
  ('obj:training_plan', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/360', 'kb'),
  ('obj:cool_down', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:sport/360', 'kb'),
  ('obj:exercise_repetition', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/360', 'kb'),
  ('obj:exercise_set', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/360', 'kb'),
  ('obj:sport_interval', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/360', 'kb'),
  ('obj:athletic_performance', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/360', 'kb'),
  ('obj:individual_sport', 'is_a', 'obj:sport', NULL, 1, 'kb', 'world:sport/360', 'kb'),
  ('obj:team_sport', 'is_a', 'obj:sport', NULL, 1, 'kb', 'world:sport/360', 'kb'),
  ('obj:sportsmanship', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sport/360', 'kb'),
  ('obj:sport_facility', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:sport/360', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:physical_activity', 1, 'essential', 'is_a', 'obj:activity', 'физическая активность — движение тела, при котором мышцы расходуют энергию', 'world:sport/360'),
  ('obj:physical_activity', 2, 'fact', 'fact', '', 'К физической активности относят ходьбу, упражнения, игры и спортивные занятия.', 'world:sport/360'),
  ('obj:motor_skill', 1, 'essential', 'is_a', 'obj:notion', 'двигательный навык — освоенная способность выполнять движение точно и устойчиво', 'world:sport/360'),
  ('obj:motor_skill', 2, 'fact', 'fact', '', 'Двигательный навык формируется повторением движения и обратной связью.', 'world:sport/360'),
  ('obj:posture', 1, 'essential', 'is_a', 'obj:notion', 'осанка — привычное положение тела стоя, сидя или во время движения', 'world:sport/360'),
  ('obj:posture', 2, 'fact', 'fact', '', 'Осанка зависит от положения позвоночника, головы, плеч и таза.', 'world:sport/360'),
  ('obj:balance_quality', 1, 'essential', 'is_a', 'obj:notion', 'спортивное равновесие — способность сохранять устойчивое положение тела', 'world:sport/360'),
  ('obj:balance_quality', 2, 'fact', 'fact', '', 'Спортивное равновесие поддерживается согласованной работой зрения, внутреннего уха и мышц.', 'world:sport/360'),
  ('obj:reaction_time', 1, 'essential', 'is_a', 'obj:notion', 'время реакции — промежуток от сигнала до начала ответного действия', 'world:sport/360'),
  ('obj:reaction_time', 2, 'fact', 'fact', '', 'Время реакции важно в игровых видах спорта и единоборствах.', 'world:sport/360'),
  ('obj:training_session', 1, 'essential', 'is_a', 'obj:activity', 'тренировочное занятие — отдельное организованное занятие для выполнения упражнений и развития подготовленности', 'world:sport/360'),
  ('obj:training_session', 2, 'fact', 'fact', '', 'Тренировочное занятие обычно включает подготовительную, основную и заключительную части.', 'world:sport/360'),
  ('obj:training_plan', 1, 'essential', 'is_a', 'obj:notion', 'тренировочный план — намеченный порядок занятий, упражнений, нагрузки и восстановления', 'world:sport/360'),
  ('obj:training_plan', 2, 'fact', 'fact', '', 'Тренировочный план составляют с учётом цели, подготовленности и времени спортсмена.', 'world:sport/360'),
  ('obj:cool_down', 1, 'essential', 'is_a', 'obj:activity', 'заминка — спокойные упражнения после основной нагрузки для постепенного перехода к отдыху', 'world:sport/360'),
  ('obj:cool_down', 2, 'fact', 'fact', '', 'Заминка снижает интенсивность движений постепенно, а не сразу.', 'world:sport/360'),
  ('obj:exercise_repetition', 1, 'essential', 'is_a', 'obj:notion', 'повторение упражнения — однократное выполнение упражнения в серии занятий', 'world:sport/360'),
  ('obj:exercise_repetition', 2, 'fact', 'fact', '', 'Число повторений помогает описать объём выполнения упражнения.', 'world:sport/360'),
  ('obj:exercise_set', 1, 'essential', 'is_a', 'obj:notion', 'тренировочный подход — группа последовательных повторений упражнения с отдыхом после неё', 'world:sport/360'),
  ('obj:exercise_set', 2, 'fact', 'fact', '', 'Тренировочный подход может отличаться от другого числом повторений и нагрузкой.', 'world:sport/360'),
  ('obj:sport_interval', 1, 'essential', 'is_a', 'obj:notion', 'тренировочный интервал — отрезок времени работы или восстановления внутри тренировки', 'world:sport/360'),
  ('obj:sport_interval', 2, 'fact', 'fact', '', 'Интервальная тренировка строится из чередования рабочих и восстановительных интервалов.', 'world:sport/360'),
  ('obj:athletic_performance', 1, 'essential', 'is_a', 'obj:notion', 'спортивный результат — измеренный или оценённый итог выступления спортсмена', 'world:sport/360'),
  ('obj:athletic_performance', 2, 'fact', 'fact', '', 'Спортивный результат выражают временем, расстоянием, количеством очков или оценкой судей.', 'world:sport/360'),
  ('obj:individual_sport', 1, 'essential', 'is_a', 'obj:sport', 'индивидуальный спорт — вид спорта, в котором спортсмен выступает один и отвечает за свой результат', 'world:sport/360'),
  ('obj:individual_sport', 2, 'fact', 'fact', '', 'В индивидуальном спорте результат участника может зависеть от личного времени, расстояния или оценки.', 'world:sport/360'),
  ('obj:team_sport', 1, 'essential', 'is_a', 'obj:sport', 'командный спорт — вид спорта, в котором участники действуют совместно и получают общий результат', 'world:sport/360'),
  ('obj:team_sport', 2, 'fact', 'fact', '', 'В командном спорте игроки распределяют роли и согласуют действия.', 'world:sport/360'),
  ('obj:sportsmanship', 1, 'essential', 'is_a', 'obj:notion', 'спортивное мастерство — уровень владения техникой, тактикой и умением применять их в соревновании', 'world:sport/360'),
  ('obj:sportsmanship', 2, 'fact', 'fact', '', 'Спортивное мастерство развивается тренировками и опытом соревнований.', 'world:sport/360'),
  ('obj:sport_facility', 1, 'essential', 'is_a', 'obj:building', 'спортивное сооружение — специально оборудованное место для занятий и соревнований', 'world:sport/360'),
  ('obj:sport_facility', 2, 'fact', 'fact', '', 'К спортивным сооружениям относят стадионы, бассейны, залы и площадки.', 'world:sport/360');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.sport', 'obj:physical_activity', 'world:sport/360'),
  ('dom:culture.sport', 'obj:motor_skill', 'world:sport/360'),
  ('dom:culture.sport', 'obj:posture', 'world:sport/360'),
  ('dom:culture.sport', 'obj:balance_quality', 'world:sport/360'),
  ('dom:culture.sport', 'obj:reaction_time', 'world:sport/360'),
  ('dom:culture.sport', 'obj:training_session', 'world:sport/360'),
  ('dom:culture.sport', 'obj:training_plan', 'world:sport/360'),
  ('dom:culture.sport', 'obj:cool_down', 'world:sport/360'),
  ('dom:culture.sport', 'obj:exercise_repetition', 'world:sport/360'),
  ('dom:culture.sport', 'obj:exercise_set', 'world:sport/360'),
  ('dom:culture.sport', 'obj:sport_interval', 'world:sport/360'),
  ('dom:culture.sport', 'obj:athletic_performance', 'world:sport/360'),
  ('dom:culture.sport', 'obj:individual_sport', 'world:sport/360'),
  ('dom:culture.sport', 'obj:team_sport', 'world:sport/360'),
  ('dom:culture.sport', 'obj:sportsmanship', 'world:sport/360'),
  ('dom:culture.sport', 'obj:sport_facility', 'world:sport/360');
