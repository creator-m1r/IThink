-- Педагогика: область и основные понятия обучения, воспитания и образования.
-- Метка строк — source = 'world:pedagogy/10'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Педагогика», «Образование», «Обучение», «Воспитание»;
-- учебник педагогики для средней школы.

DELETE FROM rita_concept WHERE source = 'world:pedagogy/10';
DELETE FROM rita_relation WHERE source = 'world:pedagogy/10';
DELETE FROM rita_essence WHERE source = 'world:pedagogy/10';
DELETE FROM rita_event WHERE source = 'world:pedagogy/10';
DELETE FROM rita_causal WHERE source = 'world:pedagogy/10';
DELETE FROM rita_domain_member WHERE source = 'world:pedagogy/10';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:pedagogy', 'object', 'педагогика', '', '', 'f', 'kb', 'world:pedagogy/10', 'kb', NULL),
  ('obj:learning', 'object', 'обучение', '', '', 'n', 'kb', 'world:pedagogy/10', 'kb', NULL),
  ('obj:upbringing', 'object', 'воспитание', '', '', 'n', 'kb', 'world:pedagogy/10', 'kb', NULL),
  ('obj:education', 'object', 'образование', '', '', 'n', 'kb', 'world:pedagogy/10', 'kb', NULL),
  ('obj:lesson', 'object', 'урок', '', '', 'm', 'kb', 'world:pedagogy/10', 'kb', NULL),
  ('obj:textbook', 'object', 'учебник', '', '', 'm', 'kb', 'world:pedagogy/10', 'kb', NULL),
  ('obj:exam', 'object', 'экзамен', '', '', 'm', 'kb', 'world:pedagogy/10', 'kb', NULL),
  ('obj:homework', 'object', 'задание', 'домашний', '', 'n', 'kb', 'world:pedagogy/10', 'kb', NULL),
  ('obj:repetition', 'object', 'повторение', '', '', 'n', 'kb', 'world:pedagogy/10', 'kb', NULL),
  ('obj:teaching_method', 'object', 'метод', '', 'обучение:gen_sg', 'm', 'kb', 'world:pedagogy/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:pedagogy', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:pedagogy/10', 'kb'),
  ('obj:learning', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:pedagogy/10', 'kb'),
  ('obj:upbringing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:pedagogy/10', 'kb'),
  ('obj:education', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:pedagogy/10', 'kb'),
  ('obj:lesson', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:pedagogy/10', 'kb'),
  ('obj:textbook', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:pedagogy/10', 'kb'),
  ('obj:exam', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:pedagogy/10', 'kb'),
  ('obj:homework', 'is_a', 'obj:task', NULL, 1, 'kb', 'world:pedagogy/10', 'kb'),
  ('obj:repetition', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:pedagogy/10', 'kb'),
  ('obj:teaching_method', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:pedagogy/10', 'kb'),
  ('obj:pedagogy', 'used_for', 'act:teach_people', NULL, 1, 'kb', 'world:pedagogy/10', 'kb'),
  ('obj:learning', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/10', 'kb'),
  ('obj:lesson', 'used_for', 'act:teach_people', NULL, 1, 'kb', 'world:pedagogy/10', 'kb'),
  ('obj:textbook', 'used_for', 'act:read', NULL, 1, 'kb', 'world:pedagogy/10', 'kb'),
  ('obj:homework', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/10', 'kb'),
  ('obj:repetition', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/10', 'kb'),
  ('obj:attention', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:pedagogy/10', 'kb'),
  ('obj:skill', 'used_for', 'act:work', NULL, 2, 'kb', 'world:pedagogy/10', 'kb'),
  ('obj:ability', 'is_a', 'obj:skill', NULL, 1, 'kb', 'world:pedagogy/10', 'kb'),
  ('obj:evaluation', 'used_for', 'act:check', NULL, 1, 'kb', 'world:pedagogy/10', 'kb'),
  ('obj:memory', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:pedagogy/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:pedagogy', 1, 'essential', 'is_a', 'obj:science', 'педагогика — наука об обучении, воспитании и образовании человека', 'world:pedagogy/10 — Большая российская энциклопедия, статья «Педагогика»'),
  ('obj:pedagogy', 2, 'fact', 'fact', '', 'Педагогика изучает цели, содержание, методы и формы обучения и воспитания.', 'world:pedagogy/10 — Большая российская энциклопедия, статья «Педагогика»'),
  ('obj:learning', 1, 'essential', 'is_a', 'obj:activity', 'обучение — совместная деятельность учителя и ученика, в которой ученик приобретает знания и способы действий', 'world:pedagogy/10 — Большая российская энциклопедия, статья «Обучение»'),
  ('obj:learning', 2, 'fact', 'fact', '', 'Обучение включает объяснение, упражнение и проверку результата.', 'world:pedagogy/10 — учебник педагогики для средней школы'),
  ('obj:upbringing', 1, 'essential', 'is_a', 'obj:activity', 'воспитание — деятельность по формированию ценностей, норм поведения и отношений человека', 'world:pedagogy/10 — Большая российская энциклопедия, статья «Воспитание»'),
  ('obj:upbringing', 2, 'fact', 'fact', '', 'Воспитание происходит в семье, школе и других человеческих сообществах.', 'world:pedagogy/10 — учебник педагогики для средней школы'),
  ('obj:education', 1, 'essential', 'is_a', 'obj:activity', 'образование — процесс и результат освоения знаний, умений, навыков и способов мышления', 'world:pedagogy/10 — Большая российская энциклопедия, статья «Образование»'),
  ('obj:education', 2, 'fact', 'fact', '', 'Образование бывает общим, профессиональным и дополнительным.', 'world:pedagogy/10 — Федеральный закон «Об образовании в Российской Федерации»'),
  ('obj:lesson', 1, 'essential', 'is_a', 'obj:activity', 'урок — ограниченное временем занятие, на котором учитель организует изучение темы учениками', 'world:pedagogy/10 — учебник педагогики для средней школы'),
  ('obj:lesson', 2, 'fact', 'fact', '', 'Урок обычно имеет цель, содержание, задания и проверку понимания.', 'world:pedagogy/10 — учебник педагогики для средней школы'),
  ('obj:textbook', 1, 'essential', 'is_a', 'obj:thing', 'учебник — книга, в которой системно изложены знания по учебному предмету', 'world:pedagogy/10 — Большая российская энциклопедия, статья «Учебник»'),
  ('obj:textbook', 2, 'fact', 'fact', '', 'Учебник содержит объяснения, примеры и задания для самостоятельной работы.', 'world:pedagogy/10 — учебник педагогики для средней школы'),
  ('obj:exam', 1, 'essential', 'is_a', 'obj:activity', 'экзамен — проверка знаний и умений ученика по установленным вопросам и заданиям', 'world:pedagogy/10 — Большая российская энциклопедия, статья «Экзамен»'),
  ('obj:exam', 2, 'fact', 'fact', '', 'Экзамен проводят по заранее объявленным правилам и программе.', 'world:pedagogy/10 — учебник педагогики для средней школы'),
  ('obj:homework', 1, 'essential', 'is_a', 'obj:task', 'домашнее задание — учебная задача, которую ученик выполняет самостоятельно вне урока', 'world:pedagogy/10 — учебник педагогики для средней школы'),
  ('obj:homework', 2, 'fact', 'fact', '', 'Домашнее задание помогает закрепить материал урока.', 'world:pedagogy/10 — учебник педагогики для средней школы'),
  ('obj:repetition', 1, 'essential', 'is_a', 'obj:activity', 'повторение — повторное выполнение или воспроизведение изученного для его закрепления', 'world:pedagogy/10 — учебник педагогики для средней школы'),
  ('obj:repetition', 2, 'fact', 'fact', '', 'Повторение помогает дольше сохранять знания и навыки в памяти.', 'world:pedagogy/10 — учебник педагогики для средней школы'),
  ('obj:teaching_method', 1, 'essential', 'is_a', 'obj:method', 'метод обучения — способ совместной работы учителя и ученика для достижения цели обучения', 'world:pedagogy/10 — Большая российская энциклопедия, статья «Метод обучения»'),
  ('obj:teaching_method', 2, 'fact', 'fact', '', 'К методам обучения относятся объяснение, беседа, упражнение и наблюдение.', 'world:pedagogy/10 — учебник педагогики для средней школы'),
  ('obj:teacher', 10, 'fact', 'fact', '', 'Учитель организует обучение и помогает ученикам осваивать знания.', 'world:pedagogy/10 — Большая российская энциклопедия, статья «Учитель»');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:pedagogy_teacher_teaches', 'obj:teacher', 'sg', 'учить/научить', 'ученик:acc_sg', 0, NULL, 'world:pedagogy/10'),
  ('ev:pedagogy_pupil_learns', 'obj:pupil', 'sg', 'изучать/изучить', 'знание:acc_sg', 0, NULL, 'world:pedagogy/10'),
  ('ev:pedagogy_lesson_happens', 'obj:lesson', 'sg', 'проходить/пройти', '', 0, NULL, 'world:pedagogy/10'),
  ('ev:pedagogy_pupil_repeats', 'obj:pupil', 'sg', 'повторять/повторить', 'материал:acc_sg', 0, NULL, 'world:pedagogy/10'),
  ('ev:pedagogy_exam_checks', 'obj:exam', 'sg', 'проверять/проверить', 'знание:acc_sg', 0, NULL, 'world:pedagogy/10');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:pedagogy_teacher_teaches', 'ev:pedagogy_pupil_learns', 1, 'world:pedagogy/10'),
  ('ev:pedagogy_lesson_happens', 'ev:pedagogy_pupil_learns', 1, 'world:pedagogy/10'),
  ('ev:pedagogy_pupil_repeats', 'ev:pedagogy_pupil_learns', 2, 'world:pedagogy/10'),
  ('ev:pedagogy_exam_checks', 'ev:pedagogy_pupil_learns', 1, 'world:pedagogy/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.pedagogy', 'obj:pedagogy', 'world:pedagogy/10'),
  ('dom:science.pedagogy', 'obj:learning', 'world:pedagogy/10'),
  ('dom:science.pedagogy', 'obj:upbringing', 'world:pedagogy/10'),
  ('dom:science.pedagogy', 'obj:education', 'world:pedagogy/10'),
  ('dom:science.pedagogy', 'obj:lesson', 'world:pedagogy/10'),
  ('dom:science.pedagogy', 'obj:textbook', 'world:pedagogy/10'),
  ('dom:science.pedagogy', 'obj:exam', 'world:pedagogy/10'),
  ('dom:science.pedagogy', 'obj:homework', 'world:pedagogy/10'),
  ('dom:science.pedagogy', 'obj:repetition', 'world:pedagogy/10'),
  ('dom:science.pedagogy', 'obj:teaching_method', 'world:pedagogy/10'),
  ('dom:science.pedagogy', 'obj:teacher', 'world:pedagogy/10'),
  ('dom:science.pedagogy', 'obj:pupil', 'world:pedagogy/10'),
  ('dom:science.pedagogy', 'obj:school', 'world:pedagogy/10'),
  ('dom:science.pedagogy', 'obj:attention', 'world:pedagogy/10'),
  ('dom:science.pedagogy', 'obj:skill', 'world:pedagogy/10'),
  ('dom:science.pedagogy', 'obj:ability', 'world:pedagogy/10'),
  ('dom:science.pedagogy', 'obj:knowledge', 'world:pedagogy/10'),
  ('dom:science.pedagogy', 'obj:evaluation', 'world:pedagogy/10'),
  ('dom:science.pedagogy', 'obj:memory', 'world:pedagogy/10');
