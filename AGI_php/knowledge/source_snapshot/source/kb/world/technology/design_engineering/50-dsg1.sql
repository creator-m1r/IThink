-- Методы и требования проектирования: технологичность, унификация,
-- стандартизация, взаимозаменяемость, эргономика, ФСА и жизненный цикл изделия.
-- Метка строк: source = 'world:dsg1/50'. Источники: ГОСТ ЕСКД, ГОСТ 14.205-83,
-- ГОСТ 14.004-83, ГОСТ 33215-2014, Иванов «Детали машин», Анурьев
-- «Справочник конструктора-машиностроителя», БРЭ, статьи «Эргономика»
-- и «Стандартизация».

DELETE FROM rita_concept WHERE source = 'world:dsg1/50';
DELETE FROM rita_relation WHERE source = 'world:dsg1/50';
DELETE FROM rita_essence WHERE source = 'world:dsg1/50';
DELETE FROM rita_domain_member WHERE source = 'world:dsg1/50';
DELETE FROM rita_measure WHERE source = 'world:dsg1/50';
DELETE FROM rita_law_term WHERE source = 'world:dsg1/50';
DELETE FROM rita_law WHERE source = 'world:dsg1/50';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:manufacturability', 'object', 'технологичность', '', '', 'f', 'kb', 'world:dsg1/50', 'kb', NULL),
  ('obj:unification', 'object', 'унификация', '', '', 'f', 'kb', 'world:dsg1/50', 'kb', NULL),
  ('obj:interchangeability', 'object', 'взаимозаменяемость', '', '', 'f', 'kb', 'world:dsg1/50', 'kb', NULL),
  ('obj:engineering_ergonomics', 'object', 'эргономика', 'инженерный', '', 'f', 'kb', 'world:dsg1/50', 'kb', NULL),
  ('obj:functional_cost_analysis', 'object', 'анализ', 'функционально-стоимостный', '', 'm', 'kb', 'world:dsg1/50', 'kb', NULL),
  ('obj:product_requirement', 'object', 'требование', '', 'изделие:gen_sg', 'n', 'kb', 'world:dsg1/50', 'kb', NULL),
  ('obj:functional_requirement', 'object', 'требование', 'функциональный', '', 'n', 'kb', 'world:dsg1/50', 'kb', NULL),
  ('obj:technical_requirement', 'object', 'требование', 'технический', '', 'n', 'kb', 'world:dsg1/50', 'kb', NULL),
  ('obj:quality_requirement', 'object', 'требование', '', 'качество:gen_sg', 'n', 'kb', 'world:dsg1/50', 'kb', NULL),
  ('obj:standard', 'object', 'стандарт', '', '', 'm', 'kb', 'world:dsg1/50', 'kb', NULL),
  ('obj:technical_regulation', 'object', 'регламент', 'технический', '', 'm', 'kb', 'world:dsg1/50', 'kb', NULL),
  ('obj:product_lifecycle', 'object', 'цикл', 'жизненный', 'изделие:gen_sg', 'm', 'kb', 'world:dsg1/50', 'kb', NULL),
  ('obj:lifecycle_stage_product', 'object', 'стадия', '', 'жизненный:gen_sg_m цикл:gen_sg изделие:gen_sg', 'f', 'kb', 'world:dsg1/50', 'kb', NULL),
  ('obj:product_development', 'object', 'разработка', '', 'изделие:gen_sg', 'f', 'kb', 'world:dsg1/50', 'kb', NULL),
  ('obj:product_manufacturing', 'object', 'изготовление', '', 'изделие:gen_sg', 'n', 'kb', 'world:dsg1/50', 'kb', NULL),
  ('obj:product_operation', 'object', 'эксплуатация', '', 'изделие:gen_sg', 'f', 'kb', 'world:dsg1/50', 'kb', NULL),
  ('obj:product_disposal', 'object', 'утилизация', '', 'изделие:gen_sg', 'f', 'kb', 'world:dsg1/50', 'kb', NULL),
  ('obj:design_optimization', 'object', 'оптимизация', 'проектный', '', 'f', 'kb', 'world:dsg1/50', 'kb', NULL),
  ('obj:quality_indicator', 'object', 'показатель', '', 'качество:gen_sg', 'm', 'kb', 'world:dsg1/50', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:manufacturability', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:unification', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:interchangeability', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:engineering_ergonomics', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:functional_cost_analysis', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:product_requirement', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:functional_requirement', 'is_a', 'obj:product_requirement', NULL, 1, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:technical_requirement', 'is_a', 'obj:product_requirement', NULL, 1, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:quality_requirement', 'is_a', 'obj:product_requirement', NULL, 1, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:standard', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:technical_regulation', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:product_lifecycle', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:lifecycle_stage_product', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:product_development', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:product_manufacturing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:product_operation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:product_disposal', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:design_optimization', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:quality_indicator', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:product_lifecycle', 'has_part', 'obj:product_development', NULL, 1, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:product_lifecycle', 'has_part', 'obj:product_manufacturing', NULL, 2, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:product_lifecycle', 'has_part', 'obj:product_operation', NULL, 3, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:product_lifecycle', 'has_part', 'obj:product_disposal', NULL, 4, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:product_lifecycle', 'has_part', 'obj:lifecycle_stage_product', NULL, 5, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:technical_assignment', 'has_part', 'obj:product_requirement', NULL, 2, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:functional_cost_analysis', 'used_for', 'act:compare', NULL, 2, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:design_optimization', 'used_for', 'act:design', NULL, 2, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:engineering_ergonomics', 'used_for', 'act:design', NULL, 2, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:product_development', 'used_for', 'act:design', NULL, 2, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:product_manufacturing', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:product_operation', 'used_for', 'act:work', NULL, 2, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:manufacturability', 'has_quality', 'obj:quality', NULL, 2, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:interchangeability', 'has_quality', 'obj:quality', NULL, 2, 'kb', 'world:dsg1/50', 'kb'),
  ('obj:quality_indicator', 'measured_in', 'obj:quantity', NULL, 1, 'kb', 'world:dsg1/50', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:manufacturability', 1, 'essential', 'is_a', 'obj:feature', 'технологичность — совокупность свойств конструкции изделия, обеспечивающих возможность его изготовления с заданными затратами труда, времени и средств', 'world:dsg1/50 — ГОСТ 14.205-83'),
  ('obj:unification', 1, 'essential', 'is_a', 'obj:activity', 'унификация — приведение изделий, их частей и документов к рациональному сокращённому числу типоразмеров и решений', 'world:dsg1/50 — ГОСТ 23945.0-80'),
  ('obj:interchangeability', 1, 'essential', 'is_a', 'obj:feature', 'взаимозаменяемость — свойство изделия или его части занимать место другого изделия без дополнительных доработок и выполнять заданную функцию', 'world:dsg1/50 — ГОСТ 14.004-83'),
  ('obj:engineering_ergonomics', 1, 'essential', 'is_a', 'obj:activity', 'инженерная эргономика — учёт возможностей и ограничений человека при проектировании изделия и условий его использования', 'world:dsg1/50 — БРЭ, статья «Эргономика»'),
  ('obj:functional_cost_analysis', 1, 'essential', 'is_a', 'obj:method', 'функционально-стоимостный анализ — метод сопоставления функций изделия с затратами на их выполнение для поиска рационального решения', 'world:dsg1/50 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:product_requirement', 1, 'essential', 'is_a', 'obj:notion', 'требование изделия — условие или характеристика, которым должно соответствовать изделие в заданных условиях применения', 'world:dsg1/50 — ГОСТ 15.016-2016'),
  ('obj:functional_requirement', 1, 'essential', 'is_a', 'obj:product_requirement', 'функциональное требование — требование к действию, функции или результату работы изделия', 'world:dsg1/50 — ГОСТ 15.016-2016'),
  ('obj:technical_requirement', 1, 'essential', 'is_a', 'obj:product_requirement', 'техническое требование — требование к техническим характеристикам, устройству, материалам или условиям работы изделия', 'world:dsg1/50 — ГОСТ 2.114-2016'),
  ('obj:quality_requirement', 1, 'essential', 'is_a', 'obj:product_requirement', 'требование качества — требование к показателям, по которым оценивают соответствие изделия установленному уровню качества', 'world:dsg1/50 — ГОСТ ISO 9000-2015'),
  ('obj:standard', 1, 'essential', 'is_a', 'obj:document', 'стандарт — документ, устанавливающий правила, характеристики или методы для многократного применения', 'world:dsg1/50 — ГОСТ 1.0-2015'),
  ('obj:technical_regulation', 1, 'essential', 'is_a', 'obj:document', 'технический регламент — документ, устанавливающий обязательные требования к объектам технического регулирования', 'world:dsg1/50 — Федеральный закон о техническом регулировании'),
  ('obj:product_lifecycle', 1, 'essential', 'is_a', 'obj:process', 'жизненный цикл изделия — совокупность взаимосвязанных стадий существования изделия от формирования требований до утилизации', 'world:dsg1/50 — ГОСТ Р 27.102-2021'),
  ('obj:lifecycle_stage_product', 1, 'essential', 'is_a', 'obj:notion', 'стадия жизненного цикла изделия — выделенный период существования изделия с определёнными задачами, результатами и ответственными действиями', 'world:dsg1/50 — ГОСТ Р 27.102-2021'),
  ('obj:product_development', 1, 'essential', 'is_a', 'obj:activity', 'разработка изделия — создание и уточнение конструкции, документации и технологии изделия до его изготовления', 'world:dsg1/50 — ГОСТ 2.103-2013'),
  ('obj:product_manufacturing', 1, 'essential', 'is_a', 'obj:activity', 'изготовление изделия — совокупность действий по превращению материалов и заготовок в готовое изделие', 'world:dsg1/50 — ГОСТ 14.004-83'),
  ('obj:product_operation', 1, 'essential', 'is_a', 'obj:activity', 'эксплуатация изделия — использование изделия по назначению в условиях, установленных документацией', 'world:dsg1/50 — ГОСТ 25866-83'),
  ('obj:product_disposal', 1, 'essential', 'is_a', 'obj:activity', 'утилизация изделия — действия по переработке, повторному использованию или безопасному удалению изделия после окончания эксплуатации', 'world:dsg1/50 — ГОСТ Р 52108-2003'),
  ('obj:design_optimization', 1, 'essential', 'is_a', 'obj:method', 'проектная оптимизация — выбор наилучшего варианта изделия по заданному критерию при соблюдении ограничений', 'world:dsg1/50 — Иванов, «Детали машин»'),
  ('obj:quality_indicator', 1, 'essential', 'is_a', 'obj:quantity', 'показатель качества — количественная или качественная характеристика свойства изделия, используемая для оценки его качества', 'world:dsg1/50 — ГОСТ 15467-79');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.design_engineering', 'obj:manufacturability', 'world:dsg1/50'),
  ('dom:technology.design_engineering', 'obj:unification', 'world:dsg1/50'),
  ('dom:technology.design_engineering', 'obj:interchangeability', 'world:dsg1/50'),
  ('dom:technology.design_engineering', 'obj:engineering_ergonomics', 'world:dsg1/50'),
  ('dom:technology.design_engineering', 'obj:functional_cost_analysis', 'world:dsg1/50'),
  ('dom:technology.design_engineering', 'obj:product_requirement', 'world:dsg1/50'),
  ('dom:technology.design_engineering', 'obj:functional_requirement', 'world:dsg1/50'),
  ('dom:technology.design_engineering', 'obj:technical_requirement', 'world:dsg1/50'),
  ('dom:technology.design_engineering', 'obj:quality_requirement', 'world:dsg1/50'),
  ('dom:technology.design_engineering', 'obj:standard', 'world:dsg1/50'),
  ('dom:technology.design_engineering', 'obj:technical_regulation', 'world:dsg1/50'),
  ('dom:technology.design_engineering', 'obj:product_lifecycle', 'world:dsg1/50'),
  ('dom:technology.design_engineering', 'obj:lifecycle_stage_product', 'world:dsg1/50'),
  ('dom:technology.design_engineering', 'obj:product_development', 'world:dsg1/50'),
  ('dom:technology.design_engineering', 'obj:product_manufacturing', 'world:dsg1/50'),
  ('dom:technology.design_engineering', 'obj:product_operation', 'world:dsg1/50'),
  ('dom:technology.design_engineering', 'obj:product_disposal', 'world:dsg1/50'),
  ('dom:technology.design_engineering', 'obj:design_optimization', 'world:dsg1/50'),
  ('dom:technology.design_engineering', 'obj:quality_indicator', 'world:dsg1/50'),
  ('dom:technology.design_engineering', 'obj:standardization', 'world:dsg1/50');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:dsg_functional_value', 'индекс функциональной ценности', 'K = F / C', 'индекс функциональной ценности равен отношению полезности функции к затратам на её выполнение; Анурьев, «Справочник конструктора-машиностроителя»', 'world:dsg1/50'),
  ('law:dsg_lifecycle_duration', 'длительность жизненного цикла изделия', 'T_life = T_design + T_make + T_use + T_disposal', 'полная длительность жизненного цикла равна сумме длительностей разработки, изготовления, эксплуатации и утилизации; ГОСТ Р 27.102-2021', 'world:dsg1/50');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:dsg_functional_value', 1, 'obj:function', 'F', '—', 'world:dsg1/50'),
  ('law:dsg_functional_value', 2, 'obj:cost', 'C', 'руб', 'world:dsg1/50'),
  ('law:dsg_lifecycle_duration', 1, 'obj:time', 'T_life', 'с', 'world:dsg1/50'),
  ('law:dsg_lifecycle_duration', 2, 'obj:time', 'T_design', 'с', 'world:dsg1/50'),
  ('law:dsg_lifecycle_duration', 3, 'obj:time', 'T_make', 'с', 'world:dsg1/50'),
  ('law:dsg_lifecycle_duration', 4, 'obj:time', 'T_use', 'с', 'world:dsg1/50'),
  ('law:dsg_lifecycle_duration', 5, 'obj:time', 'T_disposal', 'с', 'world:dsg1/50');
