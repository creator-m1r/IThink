-- Педагогика: дополнительные формы учебной работы, средства и способы организации обучения.
-- Метка строк — source = 'world:pedagogy/170'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия; учебник педагогики для средней школы.

DELETE FROM rita_concept WHERE source = 'world:pedagogy/170';
DELETE FROM rita_relation WHERE source = 'world:pedagogy/170';
DELETE FROM rita_essence WHERE source = 'world:pedagogy/170';
DELETE FROM rita_domain_member WHERE source = 'world:pedagogy/170';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:demonstration', 'object', 'метод', 'демонстрационный', '', 'm', 'kb', 'world:pedagogy/170', 'kb', NULL),
  ('obj:practical_work', 'object', 'работа', 'практический', '', 'f', 'kb', 'world:pedagogy/170', 'kb', NULL),
  ('obj:role_play', 'object', 'моделирование', 'ролевой', '', 'n', 'kb', 'world:pedagogy/170', 'kb', NULL),
  ('obj:individual_work', 'object', 'работа', 'индивидуальный', '', 'f', 'kb', 'world:pedagogy/170', 'kb', NULL),
  ('obj:assessment_scale', 'object', 'шкала', 'оценочный', '', 'f', 'kb', 'world:pedagogy/170', 'kb', NULL),
  ('obj:diagnostic_tool', 'object', 'инструмент', 'диагностический', '', 'm', 'kb', 'world:pedagogy/170', 'kb', NULL),
  ('obj:learning_barrier', 'object', 'барьер', 'учебный', '', 'm', 'kb', 'world:pedagogy/170', 'kb', NULL),
  ('obj:learning_station', 'object', 'станция', 'учебный', '', 'f', 'kb', 'world:pedagogy/170', 'kb', NULL),
  ('obj:microteaching', 'object', 'обучение', 'краткий', '', 'n', 'kb', 'world:pedagogy/170', 'kb', NULL),
  ('obj:tutoring', 'object', 'репетиторство', '', '', 'n', 'kb', 'world:pedagogy/170', 'kb', NULL),
  ('obj:peer_learning', 'object', 'обучение', 'взаимный', '', 'n', 'kb', 'world:pedagogy/170', 'kb', NULL),
  ('obj:learning_contract', 'object', 'договор', 'учебный', '', 'm', 'kb', 'world:pedagogy/170', 'kb', NULL),
  ('obj:learning_route', 'object', 'маршрут', 'учебный', '', 'm', 'kb', 'world:pedagogy/170', 'kb', NULL),
  ('obj:educational_game', 'object', 'игра', 'учебный', '', 'f', 'kb', 'world:pedagogy/170', 'kb', NULL),
  ('obj:concept_map', 'object', 'карта', '', 'понятие:gen_sg', 'f', 'kb', 'world:pedagogy/170', 'kb', NULL),
  ('obj:learning_log', 'object', 'журнал', 'учебный', '', 'm', 'kb', 'world:pedagogy/170', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:demonstration', 'is_a', 'obj:teaching_method', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:practical_work', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:role_play', 'is_a', 'obj:teaching_method', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:individual_work', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:assessment_scale', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:diagnostic_tool', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:learning_barrier', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:learning_station', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:microteaching', 'is_a', 'obj:learning', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:tutoring', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:peer_learning', 'is_a', 'obj:learning', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:learning_contract', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:learning_route', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:educational_game', 'is_a', 'obj:teaching_method', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:concept_map', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:learning_log', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:demonstration', 'used_for', 'act:teach_people', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:practical_work', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:role_play', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:individual_work', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:assessment_scale', 'used_for', 'act:check', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:diagnostic_tool', 'used_for', 'act:check', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:learning_station', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:microteaching', 'used_for', 'act:teach_people', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:tutoring', 'used_for', 'act:teach_people', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:peer_learning', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:learning_contract', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:learning_route', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:educational_game', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:concept_map', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:learning_log', 'used_for', 'act:check', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:assessment_scale', 'has_part', 'obj:success_criterion', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:learning_route', 'has_part', 'obj:learning_goal', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:learning_route', 'has_part', 'obj:learning_result', NULL, 2, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:concept_map', 'has_part', 'obj:concept', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:learning_barrier', 'part_of', 'obj:learning', NULL, 1, 'kb', 'world:pedagogy/170', 'kb'),
  ('obj:learning_log', 'part_of', 'obj:learning', NULL, 1, 'kb', 'world:pedagogy/170', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:demonstration', 1, 'essential', 'is_a', 'obj:teaching_method', 'демонстрационный метод — метод обучения, в котором содержание показывают через предмет, изображение, опыт или действие', 'world:pedagogy/170 — Большая российская энциклопедия, статья «Методы обучения»'),
  ('obj:practical_work', 1, 'essential', 'is_a', 'obj:activity', 'практическая работа — учебная деятельность, в которой ученик применяет знания для выполнения действия или получения результата', 'world:pedagogy/170 — учебник педагогики для средней школы'),
  ('obj:role_play', 1, 'essential', 'is_a', 'obj:teaching_method', 'ролевое моделирование — метод обучения, в котором участники действуют в заданных ролях и разбирают ситуацию', 'world:pedagogy/170 — учебник педагогики для средней школы'),
  ('obj:individual_work', 1, 'essential', 'is_a', 'obj:activity', 'индивидуальная работа — учебная деятельность, которую ученик выполняет самостоятельно по своему заданию или темпу', 'world:pedagogy/170 — учебник педагогики для средней школы'),
  ('obj:assessment_scale', 1, 'essential', 'is_a', 'obj:thing', 'оценочная шкала — описание уровней и критериев, по которым определяют результат учебной работы', 'world:pedagogy/170 — учебник педагогики для средней школы'),
  ('obj:diagnostic_tool', 1, 'essential', 'is_a', 'obj:thing', 'диагностический инструмент — задание или средство, с помощью которого выявляют знания, умения и затруднения ученика', 'world:pedagogy/170 — Большая российская энциклопедия, статья «Педагогическая диагностика»'),
  ('obj:learning_barrier', 1, 'essential', 'is_a', 'obj:notion', 'учебный барьер — условие или затруднение, которое мешает ученику выполнить действие или освоить материал', 'world:pedagogy/170 — учебник педагогики для средней школы'),
  ('obj:learning_station', 1, 'essential', 'is_a', 'obj:thing', 'учебная станция — место или комплект материалов для выполнения отдельного учебного задания', 'world:pedagogy/170 — учебник педагогики для средней школы'),
  ('obj:microteaching', 1, 'essential', 'is_a', 'obj:learning', 'краткое обучение — обучение небольшому объёму содержания с быстрым применением и проверкой результата', 'world:pedagogy/170 — учебник педагогики для средней школы'),
  ('obj:tutoring', 1, 'essential', 'is_a', 'obj:activity', 'репетиторство — индивидуальная или групповая помощь в освоении учебного содержания', 'world:pedagogy/170 — Большая российская энциклопедия, статья «Репетиторство»'),
  ('obj:peer_learning', 1, 'essential', 'is_a', 'obj:learning', 'взаимное обучение — обучение, в котором ученики помогают друг другу осваивать содержание и проверять понимание', 'world:pedagogy/170 — учебник педагогики для средней школы'),
  ('obj:learning_contract', 1, 'essential', 'is_a', 'obj:notion', 'учебный договор — согласованное описание целей, обязанностей и способов проверки в учебной работе', 'world:pedagogy/170 — учебник педагогики для средней школы'),
  ('obj:learning_route', 1, 'essential', 'is_a', 'obj:notion', 'учебный маршрут — последовательность целей, действий и этапов, по которой ученик достигает учебного результата', 'world:pedagogy/170 — учебник педагогики для средней школы'),
  ('obj:educational_game', 1, 'essential', 'is_a', 'obj:teaching_method', 'учебная игра — метод обучения, в котором правила и игровая задача организуют освоение содержания', 'world:pedagogy/170 — Большая российская энциклопедия, статья «Игровое обучение»'),
  ('obj:concept_map', 1, 'essential', 'is_a', 'obj:thing', 'карта понятия — схема, которая показывает понятие, его признаки и связи с другими понятиями', 'world:pedagogy/170 — учебник педагогики для средней школы'),
  ('obj:learning_log', 1, 'essential', 'is_a', 'obj:thing', 'учебный журнал — запись целей, действий, результатов и наблюдений ученика в процессе обучения', 'world:pedagogy/170 — учебник педагогики для средней школы');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.pedagogy', 'obj:demonstration', 'world:pedagogy/170'),
  ('dom:science.pedagogy', 'obj:practical_work', 'world:pedagogy/170'),
  ('dom:science.pedagogy', 'obj:role_play', 'world:pedagogy/170'),
  ('dom:science.pedagogy', 'obj:individual_work', 'world:pedagogy/170'),
  ('dom:science.pedagogy', 'obj:assessment_scale', 'world:pedagogy/170'),
  ('dom:science.pedagogy', 'obj:diagnostic_tool', 'world:pedagogy/170'),
  ('dom:science.pedagogy', 'obj:learning_barrier', 'world:pedagogy/170'),
  ('dom:science.pedagogy', 'obj:learning_station', 'world:pedagogy/170'),
  ('dom:science.pedagogy', 'obj:microteaching', 'world:pedagogy/170'),
  ('dom:science.pedagogy', 'obj:tutoring', 'world:pedagogy/170'),
  ('dom:science.pedagogy', 'obj:peer_learning', 'world:pedagogy/170'),
  ('dom:science.pedagogy', 'obj:learning_contract', 'world:pedagogy/170'),
  ('dom:science.pedagogy', 'obj:learning_route', 'world:pedagogy/170'),
  ('dom:science.pedagogy', 'obj:educational_game', 'world:pedagogy/170'),
  ('dom:science.pedagogy', 'obj:concept_map', 'world:pedagogy/170'),
  ('dom:science.pedagogy', 'obj:learning_log', 'world:pedagogy/170');
