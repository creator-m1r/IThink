-- Педагогика: проверка ответа ученика, виды оценивания и численные модели обучения.
-- Метка строк — source = 'world:pedagogy/150'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия; учебник педагогики для средней школы;
-- UNESCO, «Universal Design for Learning»; OECD, «The OECD Learning Compass 2030»;
-- D. R. Krathwohl, B. S. Bloom, B. B. Masia, «Taxonomy of Educational Objectives»;
-- J. H. Flavell, «Metacognition and Cognitive Monitoring», 1979; J. Hattie, H. Timperley,
-- «The Power of Feedback», 2007; D. A. Kolb, «Experiential Learning», 1984.

DELETE FROM rita_concept WHERE source = 'world:pedagogy/150';
DELETE FROM rita_relation WHERE source = 'world:pedagogy/150';
DELETE FROM rita_essence WHERE source = 'world:pedagogy/150';
DELETE FROM rita_measure WHERE source = 'world:pedagogy/150';
DELETE FROM rita_domain_member WHERE source = 'world:pedagogy/150';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:diagnostic_assessment', 'object', 'оценивание', 'диагностический', '', 'n', 'kb', 'world:pedagogy/150', 'kb', NULL),
  ('obj:peer_assessment', 'object', 'оценивание', 'взаимный', '', 'n', 'kb', 'world:pedagogy/150', 'kb', NULL),
  ('obj:self_assessment', 'object', 'самооценка', '', '', 'f', 'kb', 'world:pedagogy/150', 'kb', NULL),
  ('obj:assessment_task', 'object', 'задание', 'проверочный', '', 'n', 'kb', 'world:pedagogy/150', 'kb', NULL),
  ('obj:answer_key', 'object', 'ключ', '', 'ответ:gen_sg', 'm', 'kb', 'world:pedagogy/150', 'kb', NULL),
  ('obj:student_error', 'object', 'ошибка', 'ученический', '', 'f', 'kb', 'world:pedagogy/150', 'kb', NULL),
  ('obj:correction', 'object', 'исправление', '', '', 'n', 'kb', 'world:pedagogy/150', 'kb', NULL),
  ('obj:success_criterion', 'object', 'критерий', '', 'успешность:gen_sg', 'm', 'kb', 'world:pedagogy/150', 'kb', NULL),
  ('obj:assessment_result', 'object', 'результат', 'оценочный', '', 'm', 'kb', 'world:pedagogy/150', 'kb', NULL),
  ('obj:mastery_level', 'object', 'уровень', '', 'освоение:gen_sg', 'm', 'kb', 'world:pedagogy/150', 'kb', NULL),
  ('obj:response_analysis', 'object', 'анализ', '', 'ответ:gen_sg', 'm', 'kb', 'world:pedagogy/150', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:diagnostic_assessment', 'is_a', 'obj:evaluation', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:peer_assessment', 'is_a', 'obj:evaluation', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:self_assessment', 'is_a', 'obj:evaluation', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:assessment_task', 'is_a', 'obj:task', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:answer_key', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:student_error', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:correction', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:success_criterion', 'is_a', 'obj:criterion', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:assessment_result', 'is_a', 'obj:evaluation', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:mastery_level', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:response_analysis', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:diagnostic_assessment', 'used_for', 'act:check', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:peer_assessment', 'used_for', 'act:check', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:self_assessment', 'used_for', 'act:check', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:assessment_task', 'used_for', 'act:check', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:answer_key', 'used_for', 'act:check', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:student_error', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:correction', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:success_criterion', 'used_for', 'act:check', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:assessment_result', 'used_for', 'act:check', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:mastery_level', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:response_analysis', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:diagnostic_assessment', 'has_part', 'obj:assessment_task', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:peer_assessment', 'has_part', 'obj:success_criterion', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:self_assessment', 'has_part', 'obj:success_criterion', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:assessment_task', 'has_part', 'obj:answer_key', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:assessment_result', 'has_part', 'obj:assessment_rubric', NULL, 1, 'kb', 'world:pedagogy/150', 'kb'),
  ('obj:response_analysis', 'has_part', 'obj:student_error', NULL, 1, 'kb', 'world:pedagogy/150', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:diagnostic_assessment', 1, 'essential', 'is_a', 'obj:evaluation', 'диагностическое оценивание — проверка начальных знаний и умений перед обучением или новым этапом', 'world:pedagogy/150 — Большая российская энциклопедия, статья «Педагогическая диагностика»'),
  ('obj:peer_assessment', 1, 'essential', 'is_a', 'obj:evaluation', 'взаимное оценивание — оценивание учебной работы учениками по заранее известным критериям', 'world:pedagogy/150 — учебник педагогики для средней школы'),
  ('obj:self_assessment', 1, 'essential', 'is_a', 'obj:evaluation', 'самооценка — оценивание учеником собственной учебной работы по заданным критериям', 'world:pedagogy/150 — Большая российская энциклопедия, статья «Самооценка»'),
  ('obj:assessment_task', 1, 'essential', 'is_a', 'obj:task', 'проверочное задание — задача или вопрос, по которым устанавливают освоение учебного материала', 'world:pedagogy/150 — учебник педагогики для средней школы'),
  ('obj:answer_key', 1, 'essential', 'is_a', 'obj:notion', 'ключ ответа — заранее подготовленное правильное решение или правило проверки задания', 'world:pedagogy/150 — учебник педагогики для средней школы'),
  ('obj:student_error', 1, 'essential', 'is_a', 'obj:notion', 'ученическая ошибка — действие или ответ, который не соответствует условию, способу решения или критерию задания', 'world:pedagogy/150 — учебник педагогики для средней школы'),
  ('obj:correction', 1, 'essential', 'is_a', 'obj:activity', 'исправление — повторное действие, которым ученик устраняет ошибку и получает более верный результат', 'world:pedagogy/150 — учебник педагогики для средней школы'),
  ('obj:success_criterion', 1, 'essential', 'is_a', 'obj:criterion', 'критерий успешности — признак, по которому определяют, достиг ли ученик учебной цели', 'world:pedagogy/150 — учебник педагогики для средней школы'),
  ('obj:assessment_result', 1, 'essential', 'is_a', 'obj:evaluation', 'оценочный результат — вывод о том, насколько учебная работа соответствует цели и критериям', 'world:pedagogy/150 — учебник педагогики для средней школы'),
  ('obj:mastery_level', 1, 'essential', 'is_a', 'obj:notion', 'уровень освоения — степень сформированности знания или умения по установленным признакам', 'world:pedagogy/150 — учебник педагогики для средней школы'),
  ('obj:response_analysis', 1, 'essential', 'is_a', 'obj:activity', 'анализ ответа — разбор содержания, способа решения и ошибки в ответе ученика', 'world:pedagogy/150 — учебник педагогики для средней школы');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:learning_goal', 'bloom_cognitive_levels', 'число уровней пересмотренной когнитивной таксономии Блума', 6, 1, 'уровень', 'запоминать, понимать, применять, анализировать, оценивать и создавать; модель описывает цели, а не обязательную последовательность урока', 'kb', 'world:pedagogy/150 — L. W. Anderson и D. R. Krathwohl, «A Taxonomy for Learning, Teaching, and Assessing», 2001'),
  ('obj:learning_goal', 'bloom_learning_domains', 'число традиционно выделяемых областей целей обучения', 3, 1, 'область', 'когнитивная, аффективная и психомоторная области; границы областей зависят от используемой классификации', 'kb', 'world:pedagogy/150 — B. S. Bloom и соавторы, «Taxonomy of Educational Objectives», 1956'),
  ('obj:learning_goal', 'affective_taxonomy_levels', 'число уровней аффективной таксономии', 5, 1, 'уровень', 'восприятие, реагирование, ценностное отношение, организация и характеристика ценностью', 'kb', 'world:pedagogy/150 — D. R. Krathwohl и соавторы, «Taxonomy of Educational Objectives: Affective Domain», 1964'),
  ('obj:learning_goal', 'psychomotor_taxonomy_levels', 'число уровней психомоторной таксономии Симпсона', 7, 1, 'уровень', 'модель Симпсона включает восприятие, готовность, направляемую реакцию, механизм, сложную реакцию, адаптацию и создание', 'kb', 'world:pedagogy/150 — E. J. Simpson, «The Classification of Educational Objectives in the Psychomotor Domain», 1972'),
  ('obj:assessment_rubric', 'rubric_dimensions', 'число измерений универсального дизайна обучения', 3, 1, 'измерение', 'вовлечение, представление материала и действие или выражение; это принципы проектирования, а не обязательное число критериев рубрики', 'kb', 'world:pedagogy/150 — CAST, «Universal Design for Learning Guidelines»'),
  ('obj:assessment_task', 'five_e_phases', 'число фаз модели пять Е', 5, 1, 'фаза', 'вовлечение, исследование, объяснение, разработка и оценивание; модель применяют как один из вариантов построения занятия', 'kb', 'world:pedagogy/150 — Biological Sciences Curriculum Study, «The BSCS 5E Instructional Model», 2006'),
  ('obj:learning', 'kolb_cycle_stages', 'число стадий цикла обучения на опыте Колба', 4, 1, 'стадия', 'конкретный опыт, рефлексивное наблюдение, абстрактная концептуализация и активное экспериментирование', 'kb', 'world:pedagogy/150 — D. A. Kolb, «Experiential Learning», 1984'),
  ('obj:assessment_result', 'kirkpatrick_evaluation_levels', 'число уровней модели оценки обучения Киркпатрика', 4, 1, 'уровень', 'реакция, обучение, поведение и результат; модель оценивает программу с разных сторон', 'kb', 'world:pedagogy/150 — D. L. Kirkpatrick, «Techniques for Evaluating Training Programs», 1959'),
  ('obj:learning_goal', 'smart_goal_criteria', 'число признаков цели в модели SMART', 5, 1, 'признак', 'конкретность, измеримость, достижимость, значимость и ограниченность сроком; расшифровки аббревиатуры различаются', 'kb', 'world:pedagogy/150 — G. T. Doran, «There is a S.M.A.R.T. way to write management goals and objectives», 1981'),
  ('obj:mastery_level', 'solo_taxonomy_levels', 'число уровней таксономии SOLO', 5, 1, 'уровень', 'предструктурный, одноструктурный, многоструктурный, реляционный и расширенный абстрактный уровни', 'kb', 'world:pedagogy/150 — J. B. Biggs, K. F. Collis, «Evaluating the Quality of Learning», 1982'),
  ('obj:mastery_level', 'webb_depth_levels', 'число уровней сложности по модели глубины знания Вебба', 4, 1, 'уровень', 'воспроизведение, применение навыка или понятия, стратегическое мышление и расширенное мышление', 'kb', 'world:pedagogy/150 — N. L. Webb, «Depth-of-Knowledge Levels for Four Content Areas», 1997'),
  ('obj:response_analysis', 'feedback_questions', 'число направляющих вопросов эффективной обратной связи', 3, 1, 'вопрос', 'куда направляется ученик, где он находится сейчас и какой следующий шаг ему нужен', 'kb', 'world:pedagogy/150 — J. Hattie, H. Timperley, «The Power of Feedback», 2007');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.pedagogy', 'obj:diagnostic_assessment', 'world:pedagogy/150'),
  ('dom:science.pedagogy', 'obj:peer_assessment', 'world:pedagogy/150'),
  ('dom:science.pedagogy', 'obj:self_assessment', 'world:pedagogy/150'),
  ('dom:science.pedagogy', 'obj:assessment_task', 'world:pedagogy/150'),
  ('dom:science.pedagogy', 'obj:answer_key', 'world:pedagogy/150'),
  ('dom:science.pedagogy', 'obj:student_error', 'world:pedagogy/150'),
  ('dom:science.pedagogy', 'obj:correction', 'world:pedagogy/150'),
  ('dom:science.pedagogy', 'obj:success_criterion', 'world:pedagogy/150'),
  ('dom:science.pedagogy', 'obj:assessment_result', 'world:pedagogy/150'),
  ('dom:science.pedagogy', 'obj:mastery_level', 'world:pedagogy/150'),
  ('dom:science.pedagogy', 'obj:response_analysis', 'world:pedagogy/150');
