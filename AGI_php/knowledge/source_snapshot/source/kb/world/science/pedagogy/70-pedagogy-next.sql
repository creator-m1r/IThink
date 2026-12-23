-- Педагогика: понятия следующего уровня о проверке, среде и формах обучения.
-- Метка строк — source = 'world:pedagogy/70'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия; Федеральный закон «Об образовании в Российской Федерации»;
-- учебник педагогики для средней школы.

DELETE FROM rita_concept WHERE source = 'world:pedagogy/70';
DELETE FROM rita_relation WHERE source = 'world:pedagogy/70';
DELETE FROM rita_essence WHERE source = 'world:pedagogy/70';
DELETE FROM rita_domain_member WHERE source = 'world:pedagogy/70';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:formative_assessment', 'object', 'оценивание', 'формирующий', '', 'n', 'kb', 'world:pedagogy/70', 'kb', NULL),
  ('obj:summative_assessment', 'object', 'оценивание', 'итоговый', '', 'n', 'kb', 'world:pedagogy/70', 'kb', NULL),
  ('obj:assessment_rubric', 'object', 'шкала', 'оценочный', '', 'f', 'kb', 'world:pedagogy/70', 'kb', NULL),
  ('obj:pedagogical_test', 'object', 'тест', 'педагогический', '', 'm', 'kb', 'world:pedagogy/70', 'kb', NULL),
  ('obj:classroom', 'object', 'класс', 'учебный', '', 'm', 'kb', 'world:pedagogy/70', 'kb', NULL),
  ('obj:educational_environment', 'object', 'среда', 'образовательный', '', 'f', 'kb', 'world:pedagogy/70', 'kb', NULL),
  ('obj:learning_motivation', 'object', 'мотивация', 'учебный', '', 'f', 'kb', 'world:pedagogy/70', 'kb', NULL),
  ('obj:pedagogical_reflection', 'object', 'рефлексия', 'педагогический', '', 'f', 'kb', 'world:pedagogy/70', 'kb', NULL),
  ('obj:mentoring', 'object', 'наставничество', '', '', 'n', 'kb', 'world:pedagogy/70', 'kb', NULL),
  ('obj:pedagogical_support', 'object', 'сопровождение', 'педагогический', '', 'n', 'kb', 'world:pedagogy/70', 'kb', NULL),
  ('obj:vocational_education', 'object', 'образование', 'профессиональный', '', 'n', 'kb', 'world:pedagogy/70', 'kb', NULL),
  ('obj:higher_education', 'object', 'образование', 'высший', '', 'n', 'kb', 'world:pedagogy/70', 'kb', NULL),
  ('obj:cooperative_learning', 'object', 'обучение', 'кооперативный', '', 'n', 'kb', 'world:pedagogy/70', 'kb', NULL),
  ('obj:mastery_learning', 'object', 'обучение', 'поэтапный', '', 'n', 'kb', 'world:pedagogy/70', 'kb', NULL),
  ('obj:game_based_method', 'object', 'метод', 'игровой', '', 'm', 'kb', 'world:pedagogy/70', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:formative_assessment', 'is_a', 'obj:evaluation', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:summative_assessment', 'is_a', 'obj:evaluation', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:assessment_rubric', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:pedagogical_test', 'is_a', 'obj:knowledge_check', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:classroom', 'is_a', 'obj:premises', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:educational_environment', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:learning_motivation', 'is_a', 'obj:feeling', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:pedagogical_reflection', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:mentoring', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:pedagogical_support', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:vocational_education', 'is_a', 'obj:education', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:higher_education', 'is_a', 'obj:education', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:cooperative_learning', 'is_a', 'obj:learning', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:mastery_learning', 'is_a', 'obj:learning', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:game_based_method', 'is_a', 'obj:teaching_method', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:formative_assessment', 'used_for', 'act:check', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:summative_assessment', 'used_for', 'act:check', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:assessment_rubric', 'used_for', 'act:check', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:pedagogical_test', 'used_for', 'act:check', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:classroom', 'used_for', 'act:teach_people', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:educational_environment', 'has_part', 'obj:classroom', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:learning_motivation', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:pedagogical_reflection', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:mentoring', 'used_for', 'act:teach_people', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:pedagogical_support', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:vocational_education', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:higher_education', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:cooperative_learning', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:mastery_learning', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:game_based_method', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:educational_environment', 'part_of', 'obj:education', NULL, 1, 'kb', 'world:pedagogy/70', 'kb'),
  ('obj:assessment_rubric', 'part_of', 'obj:knowledge_check', NULL, 1, 'kb', 'world:pedagogy/70', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:formative_assessment', 1, 'essential', 'is_a', 'obj:evaluation', 'формирующее оценивание — оценивание в ходе обучения, которое показывает текущий результат и помогает его улучшить', 'world:pedagogy/70 — Большая российская энциклопедия, статья «Оценивание»'),
  ('obj:formative_assessment', 2, 'fact', 'fact', '', 'Формирующее оценивание использует обратную связь до завершения учебной работы.', 'world:pedagogy/70 — учебник педагогики для средней школы'),
  ('obj:summative_assessment', 1, 'essential', 'is_a', 'obj:evaluation', 'итоговое оценивание — оценивание, которое устанавливает достигнутый результат после завершения этапа обучения', 'world:pedagogy/70 — Большая российская энциклопедия, статья «Оценивание»'),
  ('obj:summative_assessment', 2, 'fact', 'fact', '', 'Итоговое оценивание проводят после темы, курса или другого завершённого этапа обучения.', 'world:pedagogy/70 — учебник педагогики для средней школы'),
  ('obj:assessment_rubric', 1, 'essential', 'is_a', 'obj:thing', 'оценочная шкала — описание критериев и уровней, по которым оценивают учебную работу', 'world:pedagogy/70 — учебник педагогики для средней школы'),
  ('obj:assessment_rubric', 2, 'fact', 'fact', '', 'Оценочная шкала делает требования к работе видимыми для ученика и педагога.', 'world:pedagogy/70 — учебник педагогики для средней школы'),
  ('obj:pedagogical_test', 1, 'essential', 'is_a', 'obj:knowledge_check', 'педагогический тест — система заданий, по ответам на которые проверяют знания и умения ученика', 'world:pedagogy/70 — Большая российская энциклопедия, статья «Тест»'),
  ('obj:pedagogical_test', 2, 'fact', 'fact', '', 'Педагогический тест проводят по единым инструкциям и заранее определённым правилам проверки.', 'world:pedagogy/70 — учебник педагогики для средней школы'),
  ('obj:classroom', 1, 'essential', 'is_a', 'obj:premises', 'учебный класс — помещение, в котором организуют совместное обучение группы учеников', 'world:pedagogy/70 — учебник педагогики для средней школы'),
  ('obj:classroom', 2, 'fact', 'fact', '', 'Учебный класс содержит места для работы учеников и средства, нужные для занятия.', 'world:pedagogy/70 — учебник педагогики для средней школы'),
  ('obj:educational_environment', 1, 'essential', 'is_a', 'obj:thing', 'образовательная среда — условия, люди, предметы и отношения, среди которых происходит обучение', 'world:pedagogy/70 — Большая российская энциклопедия, статья «Образовательная среда»'),
  ('obj:educational_environment', 2, 'fact', 'fact', '', 'Образовательная среда влияет на доступность обучения, общение и самостоятельную работу ученика.', 'world:pedagogy/70 — учебник педагогики для средней школы'),
  ('obj:learning_motivation', 1, 'essential', 'is_a', 'obj:feeling', 'учебная мотивация — побуждение, которое направляет человека к изучению и освоению учебной задачи', 'world:pedagogy/70 — Большая российская энциклопедия, статья «Мотивация»'),
  ('obj:learning_motivation', 2, 'fact', 'fact', '', 'Учебная мотивация может быть связана с интересом к содержанию, целью или ожидаемым результатом.', 'world:pedagogy/70 — учебник педагогики для средней школы'),
  ('obj:pedagogical_reflection', 1, 'essential', 'is_a', 'obj:activity', 'педагогическая рефлексия — осмысление участником обучения своих действий, результатов и способов их улучшения', 'world:pedagogy/70 — учебник педагогики для средней школы'),
  ('obj:pedagogical_reflection', 2, 'fact', 'fact', '', 'Педагогическая рефлексия помогает ученику заметить затруднение и выбрать следующий шаг.', 'world:pedagogy/70 — учебник педагогики для средней школы'),
  ('obj:mentoring', 1, 'essential', 'is_a', 'obj:activity', 'наставничество — обучение и поддержка менее опытного участника более опытным человеком', 'world:pedagogy/70 — Большая российская энциклопедия, статья «Наставничество»'),
  ('obj:mentoring', 2, 'fact', 'fact', '', 'Наставничество соединяет объяснение, пример, совместную работу и постепенную самостоятельность ученика.', 'world:pedagogy/70 — учебник педагогики для средней школы'),
  ('obj:pedagogical_support', 1, 'essential', 'is_a', 'obj:activity', 'педагогическое сопровождение — помощь ученику в выборе целей, способов обучения и образовательного маршрута', 'world:pedagogy/70 — учебник педагогики для средней школы'),
  ('obj:pedagogical_support', 2, 'fact', 'fact', '', 'Педагогическое сопровождение помогает ученику осмыслить собственные интересы и организовать движение к цели.', 'world:pedagogy/70 — учебник педагогики для средней школы'),
  ('obj:vocational_education', 1, 'essential', 'is_a', 'obj:education', 'профессиональное образование — образование, которое готовит человека к работе по профессии или специальности', 'world:pedagogy/70 — Федеральный закон «Об образовании в Российской Федерации»'),
  ('obj:vocational_education', 2, 'fact', 'fact', '', 'Профессиональное образование включает освоение знаний и практических способов работы.', 'world:pedagogy/70 — Федеральный закон «Об образовании в Российской Федерации»'),
  ('obj:higher_education', 1, 'essential', 'is_a', 'obj:education', 'высшее образование — образование, которое осваивают в образовательной организации после общего или профессионального обучения', 'world:pedagogy/70 — Федеральный закон «Об образовании в Российской Федерации»'),
  ('obj:higher_education', 2, 'fact', 'fact', '', 'Высшее образование сочетает изучение научных знаний и подготовку к профессиональной деятельности.', 'world:pedagogy/70 — Федеральный закон «Об образовании в Российской Федерации»'),
  ('obj:cooperative_learning', 1, 'essential', 'is_a', 'obj:learning', 'кооперативное обучение — обучение, в котором ученики совместно решают задачу и отвечают за общий и личный результат', 'world:pedagogy/70 — учебник педагогики для средней школы'),
  ('obj:cooperative_learning', 2, 'fact', 'fact', '', 'Кооперативное обучение требует распределения действий, обмена объяснениями и согласования результата.', 'world:pedagogy/70 — учебник педагогики для средней школы'),
  ('obj:mastery_learning', 1, 'essential', 'is_a', 'obj:learning', 'поэтапное обучение — обучение, в котором переход к следующей теме связывают с освоением предыдущего материала', 'world:pedagogy/70 — учебник педагогики для средней школы'),
  ('obj:mastery_learning', 2, 'fact', 'fact', '', 'Поэтапное обучение использует небольшие учебные цели, проверку и дополнительную помощь при затруднении.', 'world:pedagogy/70 — учебник педагогики для средней школы'),
  ('obj:game_based_method', 1, 'essential', 'is_a', 'obj:teaching_method', 'игровой метод — применение правил и элементов игры для организации и поддержки учебной деятельности', 'world:pedagogy/70 — учебник педагогики для средней школы'),
  ('obj:game_based_method', 2, 'fact', 'fact', '', 'Игровой метод может использовать правила, уровни, задания и обратную связь, сохраняя учебную цель.', 'world:pedagogy/70 — учебник педагогики для средней школы');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.pedagogy', 'obj:formative_assessment', 'world:pedagogy/70'),
  ('dom:science.pedagogy', 'obj:summative_assessment', 'world:pedagogy/70'),
  ('dom:science.pedagogy', 'obj:assessment_rubric', 'world:pedagogy/70'),
  ('dom:science.pedagogy', 'obj:pedagogical_test', 'world:pedagogy/70'),
  ('dom:science.pedagogy', 'obj:classroom', 'world:pedagogy/70'),
  ('dom:science.pedagogy', 'obj:educational_environment', 'world:pedagogy/70'),
  ('dom:science.pedagogy', 'obj:learning_motivation', 'world:pedagogy/70'),
  ('dom:science.pedagogy', 'obj:pedagogical_reflection', 'world:pedagogy/70'),
  ('dom:science.pedagogy', 'obj:mentoring', 'world:pedagogy/70'),
  ('dom:science.pedagogy', 'obj:pedagogical_support', 'world:pedagogy/70'),
  ('dom:science.pedagogy', 'obj:vocational_education', 'world:pedagogy/70'),
  ('dom:science.pedagogy', 'obj:higher_education', 'world:pedagogy/70'),
  ('dom:science.pedagogy', 'obj:cooperative_learning', 'world:pedagogy/70'),
  ('dom:science.pedagogy', 'obj:mastery_learning', 'world:pedagogy/70'),
  ('dom:science.pedagogy', 'obj:game_based_method', 'world:pedagogy/70');
