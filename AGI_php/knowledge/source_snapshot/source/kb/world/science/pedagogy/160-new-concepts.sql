-- Педагогика: новые понятия о субъектах, целях и организации обучения.
-- Метка строк — source = 'world:pedagogy/160'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия; учебник педагогики для средней школы.

DELETE FROM rita_concept WHERE source = 'world:pedagogy/160';
DELETE FROM rita_relation WHERE source = 'world:pedagogy/160';
DELETE FROM rita_essence WHERE source = 'world:pedagogy/160';
DELETE FROM rita_domain_member WHERE source = 'world:pedagogy/160';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:learner', 'object', 'учащийся', '', '', 'm', 'kb', 'world:pedagogy/160', 'kb', NULL),
  ('obj:instruction', 'object', 'инструкция', 'учебный', '', 'f', 'kb', 'world:pedagogy/160', 'kb', NULL),
  ('obj:learning_objective', 'object', 'цель', 'учебный', '', 'f', 'kb', 'world:pedagogy/160', 'kb', NULL),
  ('obj:classroom_management', 'object', 'управление', 'учебный', 'класс:ins_sg', 'n', 'kb', 'world:pedagogy/160', 'kb', NULL),
  ('obj:teacher_role', 'object', 'роль', 'педагогический', '', 'f', 'kb', 'world:pedagogy/160', 'kb', NULL),
  ('obj:parent_participation', 'object', 'участие', 'родительский', '', 'n', 'kb', 'world:pedagogy/160', 'kb', NULL),
  ('obj:education_quality', 'object', 'качество', '', 'образование:gen_sg', 'n', 'kb', 'world:pedagogy/160', 'kb', NULL),
  ('obj:educational_access', 'object', 'доступ', 'образовательный', '', 'm', 'kb', 'world:pedagogy/160', 'kb', NULL),
  ('obj:lifelong_learning', 'object', 'обучение', 'непрерывный', '', 'n', 'kb', 'world:pedagogy/160', 'kb', NULL),
  ('obj:educational_policy', 'object', 'политика', 'образовательный', '', 'f', 'kb', 'world:pedagogy/160', 'kb', NULL),
  ('obj:pedagogical_skill', 'object', 'навык', 'педагогический', '', 'm', 'kb', 'world:pedagogy/160', 'kb', NULL),
  ('obj:learning_theory', 'object', 'теория', '', 'обучение:gen_sg', 'f', 'kb', 'world:pedagogy/160', 'kb', NULL),
  ('obj:educational_need', 'object', 'потребность', 'образовательный', '', 'f', 'kb', 'world:pedagogy/160', 'kb', NULL),
  ('obj:teaching_practice', 'object', 'практика', 'педагогический', '', 'f', 'kb', 'world:pedagogy/160', 'kb', NULL),
  ('obj:educational_assessment', 'object', 'оценивание', 'образовательный', '', 'n', 'kb', 'world:pedagogy/160', 'kb', NULL),
  ('obj:school_readiness', 'object', 'готовность', 'школьный', '', 'f', 'kb', 'world:pedagogy/160', 'kb', NULL),
  ('obj:inclusive_practice', 'object', 'практика', 'инклюзивный', '', 'f', 'kb', 'world:pedagogy/160', 'kb', NULL),
  ('obj:learning_community', 'object', 'сообщество', 'учебный', '', 'n', 'kb', 'world:pedagogy/160', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:learner', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:instruction', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:learning_objective', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:classroom_management', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:teacher_role', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:parent_participation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:education_quality', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:educational_access', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:lifelong_learning', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:educational_policy', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:pedagogical_skill', 'is_a', 'obj:skill', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:learning_theory', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:educational_need', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:teaching_practice', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:educational_assessment', 'is_a', 'obj:evaluation', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:school_readiness', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:inclusive_practice', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:learning_community', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:learner', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:instruction', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:learning_objective', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:classroom_management', 'used_for', 'act:teach_people', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:pedagogical_skill', 'used_for', 'act:teach_people', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:teaching_practice', 'used_for', 'act:teach_people', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:educational_assessment', 'used_for', 'act:check', NULL, 1, 'kb', 'world:pedagogy/160', 'kb'),
  ('obj:inclusive_practice', 'used_for', 'act:teach_people', NULL, 1, 'kb', 'world:pedagogy/160', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:learner', 1, 'essential', 'is_a', 'obj:human', 'учащийся — человек, который осваивает знания, умения и способы деятельности в обучении', 'world:pedagogy/160 — Большая российская энциклопедия, статья «Учащийся»'),
  ('obj:learner', 2, 'fact', 'fact', '', 'Учащийся может учиться в школе, профессиональной организации или самостоятельно.', 'world:pedagogy/160 — учебник педагогики для средней школы'),
  ('obj:instruction', 1, 'essential', 'is_a', 'obj:notion', 'учебная инструкция — указание, которое описывает порядок выполнения учебного действия', 'world:pedagogy/160 — учебник педагогики для средней школы'),
  ('obj:learning_objective', 1, 'essential', 'is_a', 'obj:notion', 'учебная цель — заранее описанный результат, которого должны достичь в обучении', 'world:pedagogy/160 — Большая российская энциклопедия, статья «Цель обучения»'),
  ('obj:classroom_management', 1, 'essential', 'is_a', 'obj:activity', 'учебное управление классом — организация условий, правил и взаимодействия для продуктивного занятия', 'world:pedagogy/160 — учебник педагогики для средней школы'),
  ('obj:teacher_role', 1, 'essential', 'is_a', 'obj:notion', 'педагогическая роль — ожидаемый способ действий учителя в учебном взаимодействии', 'world:pedagogy/160 — Большая российская энциклопедия, статья «Педагогическая деятельность»'),
  ('obj:parent_participation', 1, 'essential', 'is_a', 'obj:activity', 'родительское участие — действия родителей, поддерживающие обучение и развитие ребёнка', 'world:pedagogy/160 — ЮНЕСКО, доклад «Rethinking Learning»'),
  ('obj:education_quality', 1, 'essential', 'is_a', 'obj:property', 'качество образования — совокупность признаков образования, показывающих его соответствие целям и потребностям учащихся', 'world:pedagogy/160 — ЮНЕСКО, «Education 2030»'),
  ('obj:educational_access', 1, 'essential', 'is_a', 'obj:notion', 'образовательный доступ — возможность человека получить образование без необоснованных препятствий', 'world:pedagogy/160 — ЮНЕСКО, «Global Education Monitoring Report»'),
  ('obj:lifelong_learning', 1, 'essential', 'is_a', 'obj:activity', 'непрерывное обучение — обучение человека на протяжении всей жизни в разных условиях и формах', 'world:pedagogy/160 — ЮНЕСКО, «Learning: The Treasure Within»'),
  ('obj:educational_policy', 1, 'essential', 'is_a', 'obj:notion', 'образовательная политика — система целей и решений, которыми управляют развитием образования', 'world:pedagogy/160 — Большая российская энциклопедия, статья «Образовательная политика»'),
  ('obj:pedagogical_skill', 1, 'essential', 'is_a', 'obj:skill', 'педагогический навык — освоенный способ действий, который помогает учителю решать учебные задачи', 'world:pedagogy/160 — учебник педагогики для средней школы'),
  ('obj:learning_theory', 1, 'essential', 'is_a', 'obj:notion', 'теория обучения — система понятий и утверждений, объясняющая, как происходит обучение', 'world:pedagogy/160 — Большая российская энциклопедия, статья «Теория обучения»'),
  ('obj:educational_need', 1, 'essential', 'is_a', 'obj:notion', 'образовательная потребность — нужда учащегося в условиях, знаниях или поддержке для обучения', 'world:pedagogy/160 — учебник педагогики для средней школы'),
  ('obj:teaching_practice', 1, 'essential', 'is_a', 'obj:activity', 'педагогическая практика — применение учителем знаний и методов в реальном обучении', 'world:pedagogy/160 — Большая российская энциклопедия, статья «Педагогическая практика»'),
  ('obj:educational_assessment', 1, 'essential', 'is_a', 'obj:evaluation', 'образовательное оценивание — установление и описание того, чему учащийся научился', 'world:pedagogy/160 — Большая российская энциклопедия, статья «Оценка знаний»'),
  ('obj:school_readiness', 1, 'essential', 'is_a', 'obj:property', 'школьная готовность — совокупность признаков, показывающих готовность ребёнка включиться в обучение в школе', 'world:pedagogy/160 — Большая российская энциклопедия, статья «Готовность к школьному обучению»'),
  ('obj:inclusive_practice', 1, 'essential', 'is_a', 'obj:activity', 'инклюзивная практика — организация обучения, в котором разные учащиеся получают возможность участвовать и учиться вместе', 'world:pedagogy/160 — ЮНЕСКО, «A Guide for Ensuring Inclusion and Equity in Education»'),
  ('obj:learning_community', 1, 'essential', 'is_a', 'obj:group_people', 'учебное сообщество — группа людей, которые совместно учатся, обмениваются знаниями и поддерживают обучение', 'world:pedagogy/160 — учебник педагогики для средней школы');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.pedagogy', 'obj:learner', 'world:pedagogy/160'),
  ('dom:science.pedagogy', 'obj:instruction', 'world:pedagogy/160'),
  ('dom:science.pedagogy', 'obj:learning_objective', 'world:pedagogy/160'),
  ('dom:science.pedagogy', 'obj:classroom_management', 'world:pedagogy/160'),
  ('dom:science.pedagogy', 'obj:teacher_role', 'world:pedagogy/160'),
  ('dom:science.pedagogy', 'obj:parent_participation', 'world:pedagogy/160'),
  ('dom:science.pedagogy', 'obj:education_quality', 'world:pedagogy/160'),
  ('dom:science.pedagogy', 'obj:educational_access', 'world:pedagogy/160'),
  ('dom:science.pedagogy', 'obj:lifelong_learning', 'world:pedagogy/160'),
  ('dom:science.pedagogy', 'obj:educational_policy', 'world:pedagogy/160'),
  ('dom:science.pedagogy', 'obj:pedagogical_skill', 'world:pedagogy/160'),
  ('dom:science.pedagogy', 'obj:learning_theory', 'world:pedagogy/160'),
  ('dom:science.pedagogy', 'obj:educational_need', 'world:pedagogy/160'),
  ('dom:science.pedagogy', 'obj:teaching_practice', 'world:pedagogy/160'),
  ('dom:science.pedagogy', 'obj:educational_assessment', 'world:pedagogy/160'),
  ('dom:science.pedagogy', 'obj:school_readiness', 'world:pedagogy/160'),
  ('dom:science.pedagogy', 'obj:inclusive_practice', 'world:pedagogy/160'),
  ('dom:science.pedagogy', 'obj:learning_community', 'world:pedagogy/160');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('учащийся', 'gen_sg', 'учащегося', NULL);
