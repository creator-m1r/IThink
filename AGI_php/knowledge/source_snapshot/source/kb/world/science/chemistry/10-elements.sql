-- Химия: химические элементы — понятия, их место в мире, суть и факты (source = 'world:chemistry/10').
-- Химический элемент — понятие о виде атомов, не простое вещество; металлы отнесены к металлам.

DELETE FROM rita_concept WHERE source = 'world:chemistry/10';
DELETE FROM rita_relation WHERE source = 'world:chemistry/10';
DELETE FROM rita_essence WHERE source = 'world:chemistry/10';
DELETE FROM rita_domain_member WHERE source = 'world:chemistry/10';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:chemical_element', 'object', 'элемент', 'химический', '', 'm', 'kb', 'world:chemistry/10', 'kb', NULL),
  ('obj:oxygen', 'object', 'кислород', '', '', 'm', 'kb', 'world:chemistry/10', 'kb', NULL),
  ('obj:carbon', 'object', 'углерод', '', '', 'm', 'kb', 'world:chemistry/10', 'kb', NULL),
  ('obj:nitrogen', 'object', 'азот', '', '', 'm', 'kb', 'world:chemistry/10', 'kb', NULL),
  ('obj:sodium', 'object', 'натрий', '', '', 'm', 'kb', 'world:chemistry/10', 'kb', NULL),
  ('obj:chlorine', 'object', 'хлор', '', '', 'm', 'kb', 'world:chemistry/10', 'kb', NULL),
  ('obj:copper', 'object', 'медь', '', '', 'f', 'kb', 'world:chemistry/10', 'kb', NULL),
  ('obj:aluminium', 'object', 'алюминий', '', '', 'm', 'kb', 'world:chemistry/10', 'kb', NULL),
  ('obj:gold', 'object', 'золото', '', '', 'n', 'kb', 'world:chemistry/10', 'kb', NULL),
  ('obj:sulfur', 'object', 'сера', '', '', 'f', 'kb', 'world:chemistry/10', 'kb', NULL),
  ('obj:phosphorus', 'object', 'фосфор', '', '', 'm', 'kb', 'world:chemistry/10', 'kb', NULL),
  ('obj:calcium', 'object', 'кальций', '', '', 'm', 'kb', 'world:chemistry/10', 'kb', NULL),
  ('obj:silicon', 'object', 'кремний', '', '', 'm', 'kb', 'world:chemistry/10', 'kb', NULL),
  ('obj:silver', 'object', 'серебро', '', '', 'n', 'kb', 'world:chemistry/10', 'kb', NULL),
  ('obj:lead', 'object', 'свинец', '', '', 'm', 'kb', 'world:chemistry/10', 'kb', NULL),
  ('obj:tin', 'object', 'олово', '', '', 'n', 'kb', 'world:chemistry/10', 'kb', NULL),
  ('obj:mercury', 'object', 'ртуть', '', '', 'f', 'kb', 'world:chemistry/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:chemical_element', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:chemistry/10', 'kb'),
  ('obj:oxygen', 'is_a', 'obj:chemical_element', NULL, 1, 'kb', 'world:chemistry/10', 'kb'),
  ('obj:carbon', 'is_a', 'obj:chemical_element', NULL, 1, 'kb', 'world:chemistry/10', 'kb'),
  ('obj:nitrogen', 'is_a', 'obj:chemical_element', NULL, 1, 'kb', 'world:chemistry/10', 'kb'),
  ('obj:chlorine', 'is_a', 'obj:chemical_element', NULL, 1, 'kb', 'world:chemistry/10', 'kb'),
  ('obj:sulfur', 'is_a', 'obj:chemical_element', NULL, 1, 'kb', 'world:chemistry/10', 'kb'),
  ('obj:phosphorus', 'is_a', 'obj:chemical_element', NULL, 1, 'kb', 'world:chemistry/10', 'kb'),
  ('obj:silicon', 'is_a', 'obj:chemical_element', NULL, 1, 'kb', 'world:chemistry/10', 'kb'),
  ('obj:sodium', 'is_a', 'obj:metal', NULL, 1, 'kb', 'world:chemistry/10', 'kb'),
  ('obj:copper', 'is_a', 'obj:metal', NULL, 1, 'kb', 'world:chemistry/10', 'kb'),
  ('obj:aluminium', 'is_a', 'obj:metal', NULL, 1, 'kb', 'world:chemistry/10', 'kb'),
  ('obj:gold', 'is_a', 'obj:metal', NULL, 1, 'kb', 'world:chemistry/10', 'kb'),
  ('obj:calcium', 'is_a', 'obj:metal', NULL, 1, 'kb', 'world:chemistry/10', 'kb'),
  ('obj:silver', 'is_a', 'obj:metal', NULL, 1, 'kb', 'world:chemistry/10', 'kb'),
  ('obj:lead', 'is_a', 'obj:metal', NULL, 1, 'kb', 'world:chemistry/10', 'kb'),
  ('obj:tin', 'is_a', 'obj:metal', NULL, 1, 'kb', 'world:chemistry/10', 'kb'),
  ('obj:mercury', 'is_a', 'obj:metal', NULL, 1, 'kb', 'world:chemistry/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:chemical_element', 1, 'essential', 'is_a', 'obj:notion', 'химический элемент — вид атомов с одинаковым зарядом ядра: из элементов построены все вещества', 'world:chemistry/10'),
  ('obj:chemical_element', 2, 'fact', 'fact', '', 'Каждый химический элемент обозначают знаком из латинских букв и записывают в таблице Менделеева.', 'world:chemistry/10'),
  ('obj:oxygen', 1, 'essential', 'is_a', 'obj:chemical_element', 'кислород — химический элемент; его простое вещество при обычных условиях — газ без цвета и запаха, поддерживающий горение и дыхание многих организмов', 'world:chemistry/10'),
  ('obj:oxygen', 2, 'fact', 'fact', '', 'В воздухе кислород составляет около одной пятой части по объёму.', 'world:chemistry/10'),
  ('obj:carbon', 1, 'essential', 'is_a', 'obj:chemical_element', 'углерод — химический элемент, основа всех живых организмов и многих топлив', 'world:chemistry/10'),
  ('obj:carbon', 2, 'fact', 'fact', '', 'Алмаз и графит — разные вещества, построенные из одного элемента углерода.', 'world:chemistry/10'),
  ('obj:nitrogen', 1, 'essential', 'is_a', 'obj:chemical_element', 'азот — химический элемент; его простое вещество при обычных условиях — газ без цвета и запаха, главная составляющая воздуха', 'world:chemistry/10'),
  ('obj:nitrogen', 2, 'fact', 'fact', '', 'По объёму азот составляет больше половины воздуха.', 'world:chemistry/10'),
  ('obj:sodium', 1, 'essential', 'is_a', 'obj:metal', 'натрий — мягкий серебристый металл, который бурно реагирует с водой', 'world:chemistry/10'),
  ('obj:chlorine', 1, 'essential', 'is_a', 'obj:chemical_element', 'хлор — химический элемент; его простое вещество при обычных условиях — жёлто-зелёный газ с резким запахом', 'world:chemistry/10'),
  ('obj:chlorine', 2, 'fact', 'fact', '', 'Хлор обеззараживает воду и применяется для её очистки.', 'world:chemistry/10'),
  ('obj:copper', 1, 'essential', 'is_a', 'obj:metal', 'медь — металл красноватого цвета, хорошо проводит электрический ток и тепло', 'world:chemistry/10'),
  ('obj:copper', 2, 'fact', 'fact', '', 'Из меди делают провода, а с оловом она образует сплав бронзу.', 'world:chemistry/10'),
  ('obj:aluminium', 1, 'essential', 'is_a', 'obj:metal', 'алюминий — лёгкий серебристый металл, покрытый прочной плёнкой оксида', 'world:chemistry/10'),
  ('obj:aluminium', 2, 'fact', 'fact', '', 'Алюминий — самый распространённый металл в земной коре.', 'world:chemistry/10'),
  ('obj:gold', 1, 'essential', 'is_a', 'obj:metal', 'золото — тяжёлый металл жёлтого цвета, который не окисляется на воздухе', 'world:chemistry/10'),
  ('obj:gold', 2, 'fact', 'fact', '', 'Золото очень пластично: из него можно вытянуть тончайшую проволоку.', 'world:chemistry/10'),
  ('obj:sulfur', 1, 'essential', 'is_a', 'obj:chemical_element', 'сера — химический элемент, входящий в состав серной кислоты; её простое вещество при обычных условиях твёрдое и жёлтое', 'world:chemistry/10'),
  ('obj:phosphorus', 1, 'essential', 'is_a', 'obj:chemical_element', 'фосфор — химический элемент, необходимый для жизни и входящий в состав удобрений', 'world:chemistry/10'),
  ('obj:calcium', 1, 'essential', 'is_a', 'obj:metal', 'кальций — металл, соединения которого входят в состав костей и известняка', 'world:chemistry/10'),
  ('obj:silicon', 1, 'essential', 'is_a', 'obj:chemical_element', 'кремний — химический элемент, соединения которого входят в состав песка; простое вещество используют в полупроводниковых приборах', 'world:chemistry/10'),
  ('obj:silver', 1, 'essential', 'is_a', 'obj:metal', 'серебро — металл с очень высокой электрической и тепловой проводимостью', 'world:chemistry/10'),
  ('obj:lead', 1, 'essential', 'is_a', 'obj:metal', 'свинец — тяжёлый мягкий металл, который ослабляет рентгеновское и гамма-излучение', 'world:chemistry/10'),
  ('obj:tin', 1, 'essential', 'is_a', 'obj:metal', 'олово — мягкий металл, который вместе с медью образует бронзу', 'world:chemistry/10'),
  ('obj:mercury', 1, 'essential', 'is_a', 'obj:metal', 'ртуть — металл, который при обычной температуре остаётся жидким', 'world:chemistry/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.chemistry', 'obj:chemical_element', 'world:chemistry/10'),
  ('dom:science.chemistry', 'obj:oxygen', 'world:chemistry/10'),
  ('dom:science.chemistry', 'obj:carbon', 'world:chemistry/10'),
  ('dom:science.chemistry', 'obj:nitrogen', 'world:chemistry/10'),
  ('dom:science.chemistry', 'obj:sodium', 'world:chemistry/10'),
  ('dom:science.chemistry', 'obj:chlorine', 'world:chemistry/10'),
  ('dom:science.chemistry', 'obj:copper', 'world:chemistry/10'),
  ('dom:science.chemistry', 'obj:aluminium', 'world:chemistry/10'),
  ('dom:science.chemistry', 'obj:gold', 'world:chemistry/10'),
  ('dom:science.chemistry', 'obj:sulfur', 'world:chemistry/10'),
  ('dom:science.chemistry', 'obj:phosphorus', 'world:chemistry/10'),
  ('dom:science.chemistry', 'obj:calcium', 'world:chemistry/10'),
  ('dom:science.chemistry', 'obj:silicon', 'world:chemistry/10'),
  ('dom:science.chemistry', 'obj:silver', 'world:chemistry/10'),
  ('dom:science.chemistry', 'obj:lead', 'world:chemistry/10'),
  ('dom:science.chemistry', 'obj:tin', 'world:chemistry/10'),
  ('dom:science.chemistry', 'obj:mercury', 'world:chemistry/10'),
  ('dom:science.chemistry', 'obj:iron', 'world:chemistry/10');
