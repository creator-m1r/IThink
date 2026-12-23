-- Перекрёстные связи: недостающие смыслы слов в обществе, культуре и гуманитарных науках.
-- Метка строк — source = 'world:cross/xsoc/20'.

DELETE FROM rita_cross_frame WHERE source = 'world:cross/xsoc/20';
DELETE FROM rita_concept WHERE source = 'world:cross/xsoc/20';
DELETE FROM rita_relation WHERE source = 'world:cross/xsoc/20';
DELETE FROM rita_essence WHERE source = 'world:cross/xsoc/20';
DELETE FROM rita_domain_member WHERE source = 'world:cross/xsoc/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:function_social', 'object', 'функция', 'социальный', '', 'f', 'kb', 'world:cross/xsoc/20', 'kb', NULL),
  ('obj:field_math', 'object', 'поле', 'математический', '', 'n', 'kb', 'world:cross/xsoc/20', 'kb', NULL),
  ('obj:limit_law', 'object', 'предел', 'правовой', '', 'm', 'kb', 'world:cross/xsoc/20', 'kb', NULL),
  ('obj:set_social', 'object', 'множество', 'социальный', '', 'n', 'kb', 'world:cross/xsoc/20', 'kb', NULL),
  ('obj:degree_math', 'object', 'степень', 'математический', '', 'f', 'kb', 'world:cross/xsoc/20', 'kb', NULL),
  ('obj:degree_social', 'object', 'степень', 'социальный', '', 'f', 'kb', 'world:cross/xsoc/20', 'kb', NULL),
  ('obj:role_social', 'object', 'роль', 'социальный', '', 'f', 'kb', 'world:cross/xsoc/20', 'kb', NULL),
  ('obj:meaning_linguistic', 'object', 'значение', 'лингвистический', '', 'n', 'kb', 'world:cross/xsoc/20', 'kb', NULL),
  ('obj:style_cultural', 'object', 'стиль', 'культурный', '', 'm', 'kb', 'world:cross/xsoc/20', 'kb', NULL),
  ('obj:image_psychology', 'object', 'образ', 'психологический', '', 'm', 'kb', 'world:cross/xsoc/20', 'kb', NULL),
  ('obj:memory_psychology', 'object', 'память', 'психологический', '', 'f', 'kb', 'world:cross/xsoc/20', 'kb', NULL),
  ('obj:model_psychology', 'object', 'модель', 'психологический', '', 'f', 'kb', 'world:cross/xsoc/20', 'kb', NULL),
  ('obj:connection_linguistic', 'object', 'связь', 'лингвистический', '', 'f', 'kb', 'world:cross/xsoc/20', 'kb', NULL),
  ('obj:law_math', 'object', 'закон', 'математический', '', 'm', 'kb', 'world:cross/xsoc/20', 'kb', NULL),
  ('obj:language_linguistic', 'object', 'язык', 'лингвистический', '', 'm', 'kb', 'world:cross/xsoc/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:function_social', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:cross/xsoc/20', 'kb'),
  ('obj:field_math', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:cross/xsoc/20', 'kb'),
  ('obj:limit_law', 'is_a', 'obj:order', NULL, 1, 'kb', 'world:cross/xsoc/20', 'kb'),
  ('obj:set_social', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:cross/xsoc/20', 'kb'),
  ('obj:degree_math', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:cross/xsoc/20', 'kb'),
  ('obj:degree_social', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:cross/xsoc/20', 'kb'),
  ('obj:role_social', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:cross/xsoc/20', 'kb'),
  ('obj:meaning_linguistic', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:cross/xsoc/20', 'kb'),
  ('obj:style_cultural', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:cross/xsoc/20', 'kb'),
  ('obj:image_psychology', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:cross/xsoc/20', 'kb'),
  ('obj:memory_psychology', 'is_a', 'obj:knowledge', NULL, 1, 'kb', 'world:cross/xsoc/20', 'kb'),
  ('obj:model_psychology', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:cross/xsoc/20', 'kb'),
  ('obj:connection_linguistic', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:cross/xsoc/20', 'kb'),
  ('obj:law_math', 'is_a', 'obj:order', NULL, 1, 'kb', 'world:cross/xsoc/20', 'kb'),
  ('obj:language_linguistic', 'is_a', 'obj:information', NULL, 1, 'kb', 'world:cross/xsoc/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:function_social', 1, 'essential', 'is_a', 'obj:activity', 'социальная функция — назначение или вклад человека, группы или института в жизни общества', 'world:cross/xsoc/20'),
  ('obj:field_math', 1, 'essential', 'is_a', 'obj:concept', 'математическое поле — система, в которой складывают, умножают и делят числа с согласованными правилами', 'world:cross/xsoc/20'),
  ('obj:limit_law', 1, 'essential', 'is_a', 'obj:order', 'правовой предел — установленная правом граница допустимого действия или полномочия', 'world:cross/xsoc/20'),
  ('obj:set_social', 1, 'essential', 'is_a', 'obj:group_people', 'социальное множество — совокупность людей, рассматриваемая по общему признаку или условию', 'world:cross/xsoc/20'),
  ('obj:degree_math', 1, 'essential', 'is_a', 'obj:quantity', 'математическая степень — показатель, который показывает число одинаковых множителей в произведении', 'world:cross/xsoc/20'),
  ('obj:degree_social', 1, 'essential', 'is_a', 'obj:notion', 'социальная степень — уровень положения человека или группы по выбранному общественному признаку', 'world:cross/xsoc/20'),
  ('obj:role_social', 1, 'essential', 'is_a', 'obj:notion', 'социальная роль — ожидаемый образ действий человека, занимающего определённое положение в группе', 'world:cross/xsoc/20'),
  ('obj:meaning_linguistic', 1, 'essential', 'is_a', 'obj:notion', 'лингвистическое значение — содержание, которое языковая единица выражает и передаёт', 'world:cross/xsoc/20'),
  ('obj:style_cultural', 1, 'essential', 'is_a', 'obj:notion', 'культурный стиль — устойчивый способ выражения, характерный для произведений или деятельности определённой среды', 'world:cross/xsoc/20'),
  ('obj:image_psychology', 1, 'essential', 'is_a', 'obj:notion', 'психологический образ — мысленное представление человека о предмете, человеке или ситуации', 'world:cross/xsoc/20'),
  ('obj:memory_psychology', 1, 'essential', 'is_a', 'obj:knowledge', 'психологическая память — способность человека запоминать, сохранять и воспроизводить опыт', 'world:cross/xsoc/20'),
  ('obj:model_psychology', 1, 'essential', 'is_a', 'obj:notion', 'психологическая модель — упрощённое представление о строении или работе психики и поведения', 'world:cross/xsoc/20'),
  ('obj:connection_linguistic', 1, 'essential', 'is_a', 'obj:notion', 'лингвистическая связь — отношение между языковыми единицами в составе высказывания или системы языка', 'world:cross/xsoc/20'),
  ('obj:law_math', 1, 'essential', 'is_a', 'obj:order', 'математический закон — общее правило, связывающее величины и сохраняющееся при допустимых условиях', 'world:cross/xsoc/20'),
  ('obj:language_linguistic', 1, 'essential', 'is_a', 'obj:information', 'лингвистический язык — система знаков и правил, с помощью которой люди создают и понимают сообщения', 'world:cross/xsoc/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.sociology', 'obj:function_social', 'world:cross/xsoc/20'),
  ('dom:science.mathematics', 'obj:field_math', 'world:cross/xsoc/20'),
  ('dom:science.law', 'obj:limit_law', 'world:cross/xsoc/20'),
  ('dom:science.sociology', 'obj:set_social', 'world:cross/xsoc/20'),
  ('dom:science.mathematics', 'obj:degree_math', 'world:cross/xsoc/20'),
  ('dom:science.sociology', 'obj:degree_social', 'world:cross/xsoc/20'),
  ('dom:science.sociology', 'obj:role_social', 'world:cross/xsoc/20'),
  ('dom:science.linguistics', 'obj:meaning_linguistic', 'world:cross/xsoc/20'),
  ('dom:culture', 'obj:style_cultural', 'world:cross/xsoc/20'),
  ('dom:science.psychology', 'obj:image_psychology', 'world:cross/xsoc/20'),
  ('dom:science.psychology', 'obj:memory_psychology', 'world:cross/xsoc/20'),
  ('dom:science.psychology', 'obj:model_psychology', 'world:cross/xsoc/20'),
  ('dom:science.linguistics', 'obj:connection_linguistic', 'world:cross/xsoc/20'),
  ('dom:science.mathematics', 'obj:law_math', 'world:cross/xsoc/20'),
  ('dom:science.linguistics', 'obj:language_linguistic', 'world:cross/xsoc/20');

INSERT INTO rita_cross_frame (concept, role, value, source) VALUES
  ('obj:function', 'change', 'chg:transform_info', 'world:cross/xsoc/20'),
  ('obj:function', 'object', 'obj:quantity', 'world:cross/xsoc/20'),
  ('obj:function_social', 'change', 'chg:control', 'world:cross/xsoc/20'),
  ('obj:function_social', 'object', 'obj:society', 'world:cross/xsoc/20'),
  ('obj:field', 'change', 'chg:create', 'world:cross/xsoc/20'),
  ('obj:field', 'object', 'obj:place', 'world:cross/xsoc/20'),
  ('obj:field_math', 'change', 'chg:measure', 'world:cross/xsoc/20'),
  ('obj:field_math', 'object', 'obj:quantity', 'world:cross/xsoc/20'),
  ('obj:limit', 'change', 'chg:measure', 'world:cross/xsoc/20'),
  ('obj:limit', 'object', 'obj:quantity', 'world:cross/xsoc/20'),
  ('obj:limit_law', 'change', 'chg:control', 'world:cross/xsoc/20'),
  ('obj:limit_law', 'object', 'obj:society', 'world:cross/xsoc/20'),
  ('obj:set', 'change', 'chg:create', 'world:cross/xsoc/20'),
  ('obj:set', 'object', 'obj:concept', 'world:cross/xsoc/20'),
  ('obj:set_social', 'change', 'chg:create', 'world:cross/xsoc/20'),
  ('obj:set_social', 'object', 'obj:society', 'world:cross/xsoc/20'),
  ('obj:degree_math', 'change', 'chg:measure', 'world:cross/xsoc/20'),
  ('obj:degree_math', 'object', 'obj:quantity', 'world:cross/xsoc/20'),
  ('obj:degree_social', 'change', 'chg:measure', 'world:cross/xsoc/20'),
  ('obj:degree_social', 'object', 'obj:society', 'world:cross/xsoc/20'),
  ('obj:role_social', 'change', 'chg:control', 'world:cross/xsoc/20'),
  ('obj:role_social', 'object', 'obj:society', 'world:cross/xsoc/20'),
  ('obj:meaning_linguistic', 'change', 'chg:transform_info', 'world:cross/xsoc/20'),
  ('obj:meaning_linguistic', 'object', 'obj:information', 'world:cross/xsoc/20'),
  ('obj:style_cultural', 'change', 'chg:create', 'world:cross/xsoc/20'),
  ('obj:style_cultural', 'object', 'obj:activity', 'world:cross/xsoc/20'),
  ('obj:image_psychology', 'change', 'chg:transform_info', 'world:cross/xsoc/20'),
  ('obj:image_psychology', 'object', 'obj:knowledge', 'world:cross/xsoc/20'),
  ('obj:memory_psychology', 'change', 'chg:store', 'world:cross/xsoc/20'),
  ('obj:memory_psychology', 'object', 'obj:knowledge', 'world:cross/xsoc/20'),
  ('obj:model_psychology', 'change', 'chg:transform_info', 'world:cross/xsoc/20'),
  ('obj:model_psychology', 'object', 'obj:knowledge', 'world:cross/xsoc/20'),
  ('obj:connection_linguistic', 'change', 'chg:inform', 'world:cross/xsoc/20'),
  ('obj:connection_linguistic', 'object', 'obj:information', 'world:cross/xsoc/20'),
  ('obj:law_math', 'change', 'chg:control', 'world:cross/xsoc/20'),
  ('obj:law_math', 'object', 'obj:quantity', 'world:cross/xsoc/20'),
  ('obj:language_linguistic', 'change', 'chg:inform', 'world:cross/xsoc/20'),
  ('obj:language_linguistic', 'object', 'obj:information', 'world:cross/xsoc/20');
