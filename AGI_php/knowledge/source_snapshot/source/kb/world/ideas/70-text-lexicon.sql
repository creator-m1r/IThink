-- Общие существительные из лексикона лекций Академии, задача 70.
-- Метка строк — source = 'world:ideas/70'.

DELETE FROM rita_concept WHERE source = 'world:ideas/70';
DELETE FROM rita_relation WHERE source = 'world:ideas/70';
DELETE FROM rita_essence WHERE source = 'world:ideas/70';
DELETE FROM rita_domain_member WHERE source = 'world:ideas/70';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:infinity', 'object', 'бесконечность', '', '', 'f', 'kb', 'world:ideas/70', 'kb', NULL),
  ('obj:diagonal', 'object', 'диагональ', '', '', 'f', 'kb', 'world:ideas/70', 'kb', NULL),
  ('obj:philosopher', 'object', 'философ', '', '', 'm', 'kb', 'world:ideas/70', 'kb', NULL),
  ('obj:pebble', 'object', 'камешек', '', '', 'm', 'kb', 'world:ideas/70', 'kb', NULL),
  ('obj:egyptian', 'object', 'египтянин', '', '', 'm', 'kb', 'world:ideas/70', 'kb', NULL),
  ('obj:king', 'object', 'король', '', '', 'm', 'kb', 'world:ideas/70', 'kb', NULL),
  ('obj:tablet', 'object', 'табличка', '', '', 'f', 'kb', 'world:ideas/70', 'kb', NULL),
  ('obj:professor', 'object', 'профессор', '', '', 'm', 'kb', 'world:ideas/70', 'kb', NULL),
  ('obj:postulate', 'object', 'постулат', '', '', 'm', 'kb', 'world:ideas/70', 'kb', NULL),
  ('obj:remainder', 'object', 'остаток', '', '', 'm', 'kb', 'world:ideas/70', 'kb', NULL),
  ('obj:french_person', 'object', 'француз', '', '', 'm', 'kb', 'world:ideas/70', 'kb', NULL),
  ('obj:meaning', 'object', 'смысл', '', '', 'm', 'kb', 'world:ideas/70', 'kb', NULL),
  ('obj:manuscript', 'object', 'рукопись', '', '', 'f', 'kb', 'world:ideas/70', 'kb', NULL),
  ('obj:equality', 'object', 'равенство', '', '', 'n', 'kb', 'world:ideas/70', 'kb', NULL),
  ('obj:babylonian', 'object', 'вавилонянин', '', '', 'm', 'kb', 'world:ideas/70', 'kb', NULL),
  ('obj:tsar', 'object', 'царь', '', '', 'm', 'kb', 'world:ideas/70', 'kb', NULL),
  ('obj:stone', 'object', 'камень', '', '', 'm', 'kb', 'world:ideas/70', 'kb', NULL),
  ('obj:trigonometry', 'object', 'тригонометрия', '', '', 'f', 'kb', 'world:ideas/70', 'kb', NULL),
  ('obj:boy', 'object', 'мальчик', '', '', 'm', 'kb', 'world:ideas/70', 'kb', NULL),
  ('obj:merchant', 'object', 'купец', '', '', 'm', 'kb', 'world:ideas/70', 'kb', NULL),
  ('obj:teaching', 'object', 'учение', '', '', 'n', 'kb', 'world:ideas/70', 'kb', NULL),
  ('obj:list', 'object', 'список', '', '', 'm', 'kb', 'world:ideas/70', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:infinity', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:ideas/70', 'kb'),
  ('obj:diagonal', 'is_a', 'obj:line', NULL, 1, 'kb', 'world:ideas/70', 'kb'),
  ('obj:philosopher', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:ideas/70', 'kb'),
  ('obj:pebble', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:ideas/70', 'kb'),
  ('obj:egyptian', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:ideas/70', 'kb'),
  ('obj:king', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:ideas/70', 'kb'),
  ('obj:tablet', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:ideas/70', 'kb'),
  ('obj:professor', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:ideas/70', 'kb'),
  ('obj:postulate', 'is_a', 'obj:statement', NULL, 1, 'kb', 'world:ideas/70', 'kb'),
  ('obj:remainder', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:ideas/70', 'kb'),
  ('obj:french_person', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:ideas/70', 'kb'),
  ('obj:meaning', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:ideas/70', 'kb'),
  ('obj:manuscript', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:ideas/70', 'kb'),
  ('obj:equality', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:ideas/70', 'kb'),
  ('obj:babylonian', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:ideas/70', 'kb'),
  ('obj:tsar', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:ideas/70', 'kb'),
  ('obj:stone', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:ideas/70', 'kb'),
  ('obj:trigonometry', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:ideas/70', 'kb'),
  ('obj:boy', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:ideas/70', 'kb'),
  ('obj:merchant', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:ideas/70', 'kb'),
  ('obj:teaching', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:ideas/70', 'kb'),
  ('obj:list', 'is_a', 'obj:sign', NULL, 1, 'kb', 'world:ideas/70', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:infinity', 1, 'essential', 'is_a', 'obj:concept', 'бесконечность — отсутствие конца или предела у процесса, множества или величины', 'world:ideas/70'),
  ('obj:diagonal', 1, 'essential', 'is_a', 'obj:line', 'диагональ — отрезок, соединяющий две несоседние вершины многоугольника', 'world:ideas/70'),
  ('obj:philosopher', 1, 'essential', 'is_a', 'obj:human', 'философ — человек, который исследует наиболее общие вопросы мира, знания и мышления', 'world:ideas/70'),
  ('obj:pebble', 1, 'essential', 'is_a', 'obj:thing', 'камешек — небольшой кусок камня округлой или неровной формы', 'world:ideas/70'),
  ('obj:egyptian', 1, 'essential', 'is_a', 'obj:human', 'египтянин — человек, происходящий из Египта или являющийся его гражданином', 'world:ideas/70'),
  ('obj:king', 1, 'essential', 'is_a', 'obj:human', 'король — монарх, который правит королевством', 'world:ideas/70'),
  ('obj:tablet', 1, 'essential', 'is_a', 'obj:artifact', 'табличка — небольшая плоская пластина, на которой пишут или делают отметки', 'world:ideas/70'),
  ('obj:professor', 1, 'essential', 'is_a', 'obj:specialist', 'профессор — учёное звание или должность преподавателя и исследователя высшей школы', 'world:ideas/70'),
  ('obj:postulate', 1, 'essential', 'is_a', 'obj:statement', 'постулат — утверждение, принимаемое без доказательства как исходное положение теории', 'world:ideas/70'),
  ('obj:remainder', 1, 'essential', 'is_a', 'obj:concept', 'остаток — часть величины или предмета, оставшаяся после отделения другой части', 'world:ideas/70'),
  ('obj:french_person', 1, 'essential', 'is_a', 'obj:human', 'француз — человек, происходящий из Франции или являющийся её гражданином', 'world:ideas/70'),
  ('obj:meaning', 1, 'essential', 'is_a', 'obj:notion', 'смысл — содержание, которое выражает слово, знак, действие или событие', 'world:ideas/70'),
  ('obj:manuscript', 1, 'essential', 'is_a', 'obj:artifact', 'рукопись — текст, написанный от руки или подготовленный автором до публикации', 'world:ideas/70'),
  ('obj:equality', 1, 'essential', 'is_a', 'obj:concept', 'равенство — отношение, при котором сравниваемые величины или выражения имеют одно значение', 'world:ideas/70'),
  ('obj:babylonian', 1, 'essential', 'is_a', 'obj:human', 'вавилонянин — человек, живший в Вавилонии или принадлежавший к её населению', 'world:ideas/70'),
  ('obj:tsar', 1, 'essential', 'is_a', 'obj:human', 'царь — монарх, правящий государством с царским титулом', 'world:ideas/70'),
  ('obj:stone', 1, 'essential', 'is_a', 'obj:thing', 'камень — твёрдый кусок горной породы', 'world:ideas/70'),
  ('obj:trigonometry', 1, 'essential', 'is_a', 'obj:concept', 'тригонометрия — раздел математики об отношениях сторон и углов треугольников', 'world:ideas/70'),
  ('obj:boy', 1, 'essential', 'is_a', 'obj:human', 'мальчик — ребёнок мужского пола', 'world:ideas/70'),
  ('obj:merchant', 1, 'essential', 'is_a', 'obj:human', 'купец — торговец, занимающийся покупкой и продажей товаров', 'world:ideas/70'),
  ('obj:teaching', 1, 'essential', 'is_a', 'obj:activity', 'учение — освоение знаний и умений или система взглядов и положений', 'world:ideas/70'),
  ('obj:list', 1, 'essential', 'is_a', 'obj:sign', 'список — последовательная запись перечисленных предметов, имён или пунктов', 'world:ideas/70');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:ideas', 'obj:infinity', 'world:ideas/70'),
  ('dom:ideas', 'obj:diagonal', 'world:ideas/70'), ('dom:ideas', 'obj:philosopher', 'world:ideas/70'),
  ('dom:ideas', 'obj:pebble', 'world:ideas/70'), ('dom:ideas', 'obj:egyptian', 'world:ideas/70'),
  ('dom:ideas', 'obj:king', 'world:ideas/70'), ('dom:ideas', 'obj:tablet', 'world:ideas/70'),
  ('dom:ideas', 'obj:professor', 'world:ideas/70'), ('dom:ideas', 'obj:postulate', 'world:ideas/70'),
  ('dom:ideas', 'obj:remainder', 'world:ideas/70'), ('dom:ideas', 'obj:french_person', 'world:ideas/70'),
  ('dom:ideas', 'obj:meaning', 'world:ideas/70'), ('dom:ideas', 'obj:manuscript', 'world:ideas/70'),
  ('dom:ideas', 'obj:equality', 'world:ideas/70'), ('dom:ideas', 'obj:babylonian', 'world:ideas/70'),
  ('dom:ideas', 'obj:tsar', 'world:ideas/70'), ('dom:ideas', 'obj:stone', 'world:ideas/70'),
  ('dom:ideas', 'obj:trigonometry', 'world:ideas/70'), ('dom:ideas', 'obj:boy', 'world:ideas/70'),
  ('dom:ideas', 'obj:merchant', 'world:ideas/70'), ('dom:ideas', 'obj:teaching', 'world:ideas/70'),
  ('dom:ideas', 'obj:list', 'world:ideas/70');
