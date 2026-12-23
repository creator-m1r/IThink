-- Химия: недостающие базовые понятия строения вещества и органической химии.
-- Метка строк: world:chemistry/180. Написано руководителем по поручению владельца (D-372r); определения — школьный и вузовский курс.

DELETE FROM rita_concept WHERE source = 'world:chemistry/180';
DELETE FROM rita_relation WHERE source = 'world:chemistry/180';
DELETE FROM rita_essence WHERE source = 'world:chemistry/180';
DELETE FROM rita_domain_member WHERE source = 'world:chemistry/180';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:oxidation_state', 'object', 'степень', '', 'окисление:gen_sg', 'f', 'kb', 'world:chemistry/180', 'kb', NULL),
  ('obj:electronegativity', 'object', 'электроотрицательность', '', '', 'f', 'kb', 'world:chemistry/180', 'kb', NULL),
  ('obj:hydrolysis', 'object', 'гидролиз', '', '', 'm', 'kb', 'world:chemistry/180', 'kb', NULL),
  ('obj:allotropy', 'object', 'аллотропия', '', '', 'f', 'kb', 'world:chemistry/180', 'kb', NULL),
  ('obj:hydrogen_bond', 'object', 'связь', 'водородный', '', 'f', 'kb', 'world:chemistry/180', 'kb', NULL),
  ('obj:alkyne', 'object', 'алкин', '', '', 'm', 'kb', 'world:chemistry/180', 'kb', NULL),
  ('obj:alcohol_organic', 'object', 'спирт', '', '', 'm', 'kb', 'world:chemistry/180', 'kb', NULL),
  ('obj:aldehyde', 'object', 'альдегид', '', '', 'm', 'kb', 'world:chemistry/180', 'kb', NULL),
  ('obj:ketone', 'object', 'кетон', '', '', 'm', 'kb', 'world:chemistry/180', 'kb', NULL),
  ('obj:carboxylic_acid', 'object', 'кислота', 'карбоновый', '', 'f', 'kb', 'world:chemistry/180', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:oxidation_state', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:chemistry/180', 'kb'),
  ('obj:electronegativity', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:chemistry/180', 'kb'),
  ('obj:hydrolysis', 'is_a', 'obj:chemical_reaction', NULL, 1, 'kb', 'world:chemistry/180', 'kb'),
  ('obj:allotropy', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:chemistry/180', 'kb'),
  ('obj:hydrogen_bond', 'is_a', 'obj:chemical_bond', NULL, 1, 'kb', 'world:chemistry/180', 'kb'),
  ('obj:alkyne', 'is_a', 'obj:hydrocarbon', NULL, 1, 'kb', 'world:chemistry/180', 'kb'),
  ('obj:alcohol_organic', 'is_a', 'obj:organic_compound', NULL, 1, 'kb', 'world:chemistry/180', 'kb'),
  ('obj:aldehyde', 'is_a', 'obj:organic_compound', NULL, 1, 'kb', 'world:chemistry/180', 'kb'),
  ('obj:ketone', 'is_a', 'obj:organic_compound', NULL, 1, 'kb', 'world:chemistry/180', 'kb'),
  ('obj:carboxylic_acid', 'is_a', 'obj:organic_compound', NULL, 1, 'kb', 'world:chemistry/180', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:oxidation_state', 1, 'essential', 'is_a', 'obj:property', 'степень окисления — условный заряд атома в соединении, если считать все связи ионными', 'world:chemistry/180'),
  ('obj:oxidation_state', 2, 'fact', 'fact', '', 'Сумма степеней окисления в молекуле равна нулю.', 'world:chemistry/180'),
  ('obj:electronegativity', 1, 'essential', 'is_a', 'obj:property', 'электроотрицательность — способность атома притягивать к себе электроны связи', 'world:chemistry/180'),
  ('obj:electronegativity', 2, 'fact', 'fact', '', 'Самый электроотрицательный элемент — фтор.', 'world:chemistry/180'),
  ('obj:hydrolysis', 1, 'essential', 'is_a', 'obj:chemical_reaction', 'гидролиз — разложение вещества при взаимодействии с водой', 'world:chemistry/180'),
  ('obj:hydrolysis', 2, 'fact', 'fact', '', 'Гидролиз солей меняет кислотность раствора.', 'world:chemistry/180'),
  ('obj:allotropy', 1, 'essential', 'is_a', 'obj:phenomenon', 'аллотропия — существование элемента в виде разных простых веществ', 'world:chemistry/180'),
  ('obj:allotropy', 2, 'fact', 'fact', '', 'Алмаз и графит — аллотропные формы углерода.', 'world:chemistry/180'),
  ('obj:hydrogen_bond', 1, 'essential', 'is_a', 'obj:chemical_bond', 'водородная связь — притяжение атома водорода к сильно электроотрицательному атому соседней молекулы', 'world:chemistry/180'),
  ('obj:hydrogen_bond', 2, 'fact', 'fact', '', 'Водородные связи объясняют высокую температуру кипения воды.', 'world:chemistry/180'),
  ('obj:alkyne', 1, 'essential', 'is_a', 'obj:hydrocarbon', 'алкин — углеводород с тройной связью между атомами углерода', 'world:chemistry/180'),
  ('obj:alkyne', 2, 'fact', 'fact', '', 'Простейший алкин — ацетилен.', 'world:chemistry/180'),
  ('obj:alcohol_organic', 1, 'essential', 'is_a', 'obj:organic_compound', 'спирт — органическое вещество, в молекуле которого есть гидроксильная группа', 'world:chemistry/180'),
  ('obj:alcohol_organic', 2, 'fact', 'fact', '', 'Этанол — самый известный спирт.', 'world:chemistry/180'),
  ('obj:aldehyde', 1, 'essential', 'is_a', 'obj:organic_compound', 'альдегид — органическое вещество с альдегидной группой на конце цепи', 'world:chemistry/180'),
  ('obj:aldehyde', 2, 'fact', 'fact', '', 'Формальдегид — простейший альдегид.', 'world:chemistry/180'),
  ('obj:ketone', 1, 'essential', 'is_a', 'obj:organic_compound', 'кетон — органическое вещество с карбонильной группой внутри цепи', 'world:chemistry/180'),
  ('obj:ketone', 2, 'fact', 'fact', '', 'Ацетон — простейший кетон.', 'world:chemistry/180'),
  ('obj:carboxylic_acid', 1, 'essential', 'is_a', 'obj:organic_compound', 'карбоновая кислота — органическая кислота с карбоксильной группой', 'world:chemistry/180'),
  ('obj:carboxylic_acid', 2, 'fact', 'fact', '', 'Уксусная кислота — карбоновая кислота.', 'world:chemistry/180');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.chemistry', 'obj:oxidation_state', 'world:chemistry/180'),
  ('dom:science.chemistry', 'obj:electronegativity', 'world:chemistry/180'),
  ('dom:science.chemistry', 'obj:hydrolysis', 'world:chemistry/180'),
  ('dom:science.chemistry', 'obj:allotropy', 'world:chemistry/180'),
  ('dom:science.chemistry', 'obj:hydrogen_bond', 'world:chemistry/180'),
  ('dom:science.chemistry', 'obj:alkyne', 'world:chemistry/180'),
  ('dom:science.chemistry', 'obj:alcohol_organic', 'world:chemistry/180'),
  ('dom:science.chemistry', 'obj:aldehyde', 'world:chemistry/180'),
  ('dom:science.chemistry', 'obj:ketone', 'world:chemistry/180'),
  ('dom:science.chemistry', 'obj:carboxylic_acid', 'world:chemistry/180');

REPLACE INTO rita_lemma (lemma, pos, paradigm, stem, gender, anim, aspect, trans, note_ru) VALUES
  ('алкин', 'NOUN', 'noun_m', '', 'm', 0, NULL, NULL, 'углеводород');
