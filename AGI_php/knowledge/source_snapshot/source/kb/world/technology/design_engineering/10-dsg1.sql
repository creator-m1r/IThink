-- Стадии проектирования: инженерное проектирование, техническое задание и предложение,
-- эскизный и технический проекты, рабочая документация, опытный образец и контрольные действия.
-- Метка строк: source = 'world:dsg1/10'. Источники: ГОСТ 2.103-2013, ГОСТ 2.118-73,
-- ГОСТ 2.119-73, ГОСТ 2.120-73, ГОСТ 2.301-68; Тарг «Краткий курс теоретической механики»,
-- Бутенин, Лурье «Аналитическая механика», Иванов «Детали машин», Анурьев «Справочник
-- конструктора-машиностроителя», Большая российская энциклопедия.

DELETE FROM rita_concept WHERE source = 'world:dsg1/10';
DELETE FROM rita_relation WHERE source = 'world:dsg1/10';
DELETE FROM rita_essence WHERE source = 'world:dsg1/10';
DELETE FROM rita_domain_member WHERE source = 'world:dsg1/10';
DELETE FROM rita_measure WHERE source = 'world:dsg1/10';
DELETE FROM rita_law_term WHERE source = 'world:dsg1/10';
DELETE FROM rita_law WHERE source = 'world:dsg1/10';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:design_engineering', 'object', 'проектирование', 'инженерный', '', 'n', 'kb', 'world:dsg1/10', 'kb', NULL),
  ('obj:designing', 'object', 'проектирование', '', '', 'n', 'kb', 'world:dsg1/10', 'kb', NULL),
  ('obj:design_stage', 'object', 'стадия', '', 'проектирование:gen_sg', 'f', 'kb', 'world:dsg1/10', 'kb', NULL),
  ('obj:technical_proposal', 'object', 'предложение', 'технический', '', 'n', 'kb', 'world:dsg1/10', 'kb', NULL),
  ('obj:preliminary_design', 'object', 'проект', 'эскизный', '', 'm', 'kb', 'world:dsg1/10', 'kb', NULL),
  ('obj:technical_design', 'object', 'проект', 'технический', '', 'm', 'kb', 'world:dsg1/10', 'kb', NULL),
  ('obj:working_documentation', 'object', 'документация', 'рабочий', '', 'f', 'kb', 'world:dsg1/10', 'kb', NULL),
  ('obj:prototype', 'object', 'образец', 'опытный', '', 'm', 'kb', 'world:dsg1/10', 'kb', NULL),
  ('obj:design_input', 'object', 'данные', '', '', 'pl', 'kb', 'world:dsg1/10', 'kb', NULL),
  ('obj:design_basis', 'object', 'основание', 'проектный', '', 'n', 'kb', 'world:dsg1/10', 'kb', NULL),
  ('obj:design_report', 'object', 'отчёт', 'проектный', '', 'm', 'kb', 'world:dsg1/10', 'kb', NULL),
  ('obj:design_experiment', 'object', 'испытание', 'проектный', '', 'n', 'kb', 'world:dsg1/10', 'kb', NULL),
  ('obj:design_document_set', 'object', 'комплект', '', 'документация:gen_sg', 'm', 'kb', 'world:dsg1/10', 'kb', NULL),
  ('obj:design_acceptance', 'object', 'приёмка', 'проектный', '', 'f', 'kb', 'world:dsg1/10', 'kb', NULL),
  ('obj:design_revision', 'object', 'изменение', 'проектный', '', 'n', 'kb', 'world:dsg1/10', 'kb', NULL),
  ('obj:design_approval', 'object', 'утверждение', 'проектный', '', 'n', 'kb', 'world:dsg1/10', 'kb', NULL),
  ('obj:design_validation', 'object', 'подтверждение', 'проектный', '', 'n', 'kb', 'world:dsg1/10', 'kb', NULL),
  ('obj:drawing_format', 'object', 'формат', 'чертёжный', '', 'm', 'kb', 'world:dsg1/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:design_engineering', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:designing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_stage', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:technical_assignment', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:technical_proposal', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:preliminary_design', 'is_a', 'obj:project', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:technical_design', 'is_a', 'obj:project', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:working_documentation', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:prototype', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_basis', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_report', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_experiment', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_input', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_document_set', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_acceptance', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_revision', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_approval', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_validation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:drawing_format', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_engineering', 'has_part', 'obj:design_stage', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_stage', 'has_part', 'obj:technical_assignment', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_stage', 'has_part', 'obj:technical_proposal', NULL, 2, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_stage', 'has_part', 'obj:preliminary_design', NULL, 3, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_stage', 'has_part', 'obj:technical_design', NULL, 4, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_stage', 'has_part', 'obj:working_documentation', NULL, 5, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:technical_assignment', 'has_part', 'obj:design_requirement', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:technical_proposal', 'has_part', 'obj:design_solution', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:preliminary_design', 'has_part', 'obj:design_solution', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:technical_design', 'has_part', 'obj:design_specification', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:working_documentation', 'has_part', 'obj:drawing_format', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_basis', 'has_part', 'obj:design_input', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_report', 'has_part', 'obj:design_input', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_document_set', 'has_part', 'obj:working_documentation', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:prototype', 'made_of', 'obj:material', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_engineering', 'used_for', 'act:design', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:designing', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:prototype', 'used_for', 'act:test', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_review', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_validation', 'used_for', 'act:test', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:prototype', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_experiment', 'used_for', 'act:test', NULL, 2, 'kb', 'world:dsg1/10', 'kb'),
  ('obj:design_acceptance', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:dsg1/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:design_engineering', 1, 'essential', 'is_a', 'obj:activity', 'инженерное проектирование — деятельность по созданию технического решения изделия на основе требований, расчётов и конструкторской документации', 'world:dsg1/10 — ГОСТ 2.103-2013; Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:designing', 1, 'essential', 'is_a', 'obj:activity', 'проектирование — деятельность по разработке описания будущего изделия, сооружения или системы', 'world:dsg1/10 — Большая российская энциклопедия, статья «Проектирование»'),
  ('obj:design_stage', 1, 'essential', 'is_a', 'obj:notion', 'стадия проектирования — установленная часть последовательного процесса разработки изделия с определённым составом результатов', 'world:dsg1/10 — ГОСТ 2.103-2013'),
  ('obj:technical_assignment', 1, 'essential', 'is_a', 'obj:document', 'техническое задание — документ, устанавливающий назначение, основные требования и порядок разработки изделия', 'world:dsg1/10 — ГОСТ 15.016-2016'),
  ('obj:technical_proposal', 1, 'essential', 'is_a', 'obj:document', 'техническое предложение — совокупность конструкторских документов, содержащих обоснование возможных решений изделия', 'world:dsg1/10 — ГОСТ 2.118-73'),
  ('obj:preliminary_design', 1, 'essential', 'is_a', 'obj:project', 'эскизный проект — совокупность конструкторских документов, определяющих принципиальные решения изделия и его общее устройство', 'world:dsg1/10 — ГОСТ 2.119-73'),
  ('obj:technical_design', 1, 'essential', 'is_a', 'obj:project', 'технический проект — совокупность конструкторских документов, содержащих окончательные технические решения и исходные данные для разработки рабочей документации', 'world:dsg1/10 — ГОСТ 2.120-73'),
  ('obj:working_documentation', 1, 'essential', 'is_a', 'obj:document', 'рабочая документация — комплект конструкторских документов, по которым изготовляют, контролируют и эксплуатируют изделие', 'world:dsg1/10 — ГОСТ 2.102-2013'),
  ('obj:prototype', 1, 'essential', 'is_a', 'obj:artifact', 'опытный образец — образец изделия, изготовленный для проверки конструкции, технологии изготовления и соответствия требованиям', 'world:dsg1/10 — ГОСТ 16504-81; Иванов, «Детали машин»'),
  ('obj:design_input', 1, 'essential', 'is_a', 'obj:notion', 'данные исходные — сведения и ограничения, которые используют при разработке технического решения', 'world:dsg1/10 — ГОСТ 2.103-2013'),
  ('obj:design_basis', 1, 'essential', 'is_a', 'obj:document', 'проектное основание — документ или совокупность исходных решений, на которых строят разработку изделия', 'world:dsg1/10 — ГОСТ 2.103-2013'),
  ('obj:design_report', 1, 'essential', 'is_a', 'obj:document', 'проектный отчёт — документ, в котором фиксируют ход, результаты и обоснование разработки', 'world:dsg1/10 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:design_experiment', 1, 'essential', 'is_a', 'obj:activity', 'проектное испытание — опытная проверка технического решения или его модели', 'world:dsg1/10 — ГОСТ 16504-81'),
  ('obj:design_document_set', 1, 'essential', 'is_a', 'obj:document', 'комплект документации — совокупность конструкторских документов, связанных общим изделием и назначением', 'world:dsg1/10 — ГОСТ 2.102-2013'),
  ('obj:design_acceptance', 1, 'essential', 'is_a', 'obj:activity', 'проектная приёмка — проверка и принятие результатов разработки по установленным требованиям', 'world:dsg1/10 — ГОСТ 16504-81'),
  ('obj:design_revision', 1, 'essential', 'is_a', 'obj:activity', 'проектное изменение — внесение установленной правки в конструкцию или конструкторскую документацию', 'world:dsg1/10 — ГОСТ 2.503-2013'),
  ('obj:design_approval', 1, 'essential', 'is_a', 'obj:activity', 'проектное утверждение — принятие документации уполномоченным лицом или организацией как пригодной для дальнейшего применения', 'world:dsg1/10 — ГОСТ 2.103-2013'),
  ('obj:design_validation', 1, 'essential', 'is_a', 'obj:activity', 'проектное подтверждение — установление соответствия разработанного изделия заданным требованиям по результатам проверки', 'world:dsg1/10 — ГОСТ 16504-81'),
  ('obj:drawing_format', 1, 'essential', 'is_a', 'obj:notion', 'чертёжный формат — установленный размер листа, на котором выполняют конструкторский документ', 'world:dsg1/10 — ГОСТ 2.301-68');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.design_engineering', 'obj:design_engineering', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:designing', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:design_stage', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:technical_assignment', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:technical_proposal', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:preliminary_design', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:technical_design', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:working_documentation', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:prototype', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:design_requirement', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:design_solution', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:design_input', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:design_specification', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:design_review', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:design_basis', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:design_report', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:design_experiment', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:design_document_set', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:design_acceptance', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:design_revision', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:design_approval', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:design_validation', 'world:dsg1/10'),
  ('dom:technology.design_engineering', 'obj:drawing_format', 'world:dsg1/10');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:drawing_format', 'a_width', 'ширина формата А4', 210, 1, 'мм', 'номинальный размер листа формата А4', 'kb', 'world:dsg1/10 — ГОСТ 2.301-68'),
  ('obj:drawing_format', 'a_height', 'высота формата А4', 297, 1, 'мм', 'номинальный размер листа формата А4', 'kb', 'world:dsg1/10 — ГОСТ 2.301-68'),
  ('obj:drawing_format', 'a0_area', 'площадь формата А0', 1, 1, 'м²', 'основной формат с площадью около одного квадратного метра по ГОСТ 2.301-68', 'kb', 'world:dsg1/10 — ГОСТ 2.301-68');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:dsg_design_sequence', 'последовательность стадий проектирования', 'assignment -> proposal -> preliminary -> technical -> working', 'стадии разработки переходят от требований и вариантов к проекту и рабочей документации; ГОСТ 2.103-2013', 'world:dsg1/10'),
  ('law:dsg_safety_factor', 'коэффициент запаса прочности', 'n = sigma_limit / sigma_work', 'коэффициент запаса равен отношению предельного напряжения материала к рабочему напряжению; Иванов, «Детали машин», раздел расчёта на прочность', 'world:dsg1/10');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:dsg_design_sequence', 1, 'obj:technical_assignment', 'assignment', '', 'world:dsg1/10'),
  ('law:dsg_design_sequence', 2, 'obj:technical_proposal', 'proposal', '', 'world:dsg1/10'),
  ('law:dsg_design_sequence', 3, 'obj:preliminary_design', 'preliminary', '', 'world:dsg1/10'),
  ('law:dsg_design_sequence', 4, 'obj:technical_design', 'technical', '', 'world:dsg1/10'),
  ('law:dsg_design_sequence', 5, 'obj:working_documentation', 'working', '', 'world:dsg1/10'),
  ('law:dsg_safety_factor', 1, 'obj:safety_margin', 'n', '—', 'world:dsg1/10'),
  ('law:dsg_safety_factor', 2, 'obj:stress_mech', 'sigma_limit', 'Па', 'world:dsg1/10'),
  ('law:dsg_safety_factor', 3, 'obj:stress_mech', 'sigma_work', 'Па', 'world:dsg1/10');
