-- Химия: методы разделения веществ, растворы и базовые понятия органической химии.
-- Метка строк: world:chemistry/170. Источники: IUPAC Gold Book; учебник химии для 8--10 класса.

DELETE FROM rita_concept WHERE source = 'world:chemistry/170';
DELETE FROM rita_relation WHERE source = 'world:chemistry/170';
DELETE FROM rita_essence WHERE source = 'world:chemistry/170';
DELETE FROM rita_domain_member WHERE source = 'world:chemistry/170';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:distillation', 'object', 'перегонка', '', '', 'f', 'kb', 'world:chemistry/170', 'kb', NULL),
  ('obj:filtration', 'object', 'фильтрование', '', '', 'n', 'kb', 'world:chemistry/170', 'kb', NULL),
  ('obj:chromatography', 'object', 'хроматография', '', '', 'f', 'kb', 'world:chemistry/170', 'kb', NULL),
  ('obj:precipitation', 'object', 'осаждение', '', '', 'n', 'kb', 'world:chemistry/170', 'kb', NULL),
  ('obj:sublimation', 'object', 'возгонка', '', '', 'f', 'kb', 'world:chemistry/170', 'kb', NULL),
  ('obj:solubility', 'object', 'растворимость', '', '', 'f', 'kb', 'world:chemistry/170', 'kb', NULL),
  ('obj:ph_value', 'object', 'показатель', 'водородный', '', 'm', 'kb', 'world:chemistry/170', 'kb', NULL),
  ('obj:buffer_solution', 'object', 'раствор', 'буферный', '', 'm', 'kb', 'world:chemistry/170', 'kb', NULL),
  ('obj:monomer', 'object', 'мономер', '', '', 'm', 'kb', 'world:chemistry/170', 'kb', NULL),
  ('obj:polymerization', 'object', 'полимеризация', '', '', 'f', 'kb', 'world:chemistry/170', 'kb', NULL),
  ('obj:isomer', 'object', 'изомер', '', '', 'm', 'kb', 'world:chemistry/170', 'kb', NULL),
  ('obj:organic_compound', 'object', 'соединение', 'органический', '', 'n', 'kb', 'world:chemistry/170', 'kb', NULL),
  ('obj:functional_group', 'object', 'группа', 'функциональный', '', 'f', 'kb', 'world:chemistry/170', 'kb', NULL),
  ('obj:ester', 'object', 'эфир', 'сложный', '', 'm', 'kb', 'world:chemistry/170', 'kb', NULL),
  ('obj:alkane', 'object', 'алкан', '', '', 'm', 'kb', 'world:chemistry/170', 'kb', NULL),
  ('obj:alkene', 'object', 'алкен', '', '', 'm', 'kb', 'world:chemistry/170', 'kb', NULL),
  ('obj:equilibrium', 'object', 'равновесие', 'химический', '', 'n', 'kb', 'world:chemistry/170', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:distillation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:chemistry/170', 'kb'),
  ('obj:filtration', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:chemistry/170', 'kb'),
  ('obj:chromatography', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:chemistry/170', 'kb'),
  ('obj:precipitation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:chemistry/170', 'kb'),
  ('obj:sublimation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:chemistry/170', 'kb'),
  ('obj:solubility', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:chemistry/170', 'kb'),
  ('obj:ph_value', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:chemistry/170', 'kb'),
  ('obj:buffer_solution', 'is_a', 'obj:solution', NULL, 1, 'kb', 'world:chemistry/170', 'kb'),
  ('obj:monomer', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:chemistry/170', 'kb'),
  ('obj:polymerization', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:chemistry/170', 'kb'),
  ('obj:isomer', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:chemistry/170', 'kb'),
  ('obj:organic_compound', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:chemistry/170', 'kb'),
  ('obj:functional_group', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:chemistry/170', 'kb'),
  ('obj:ester', 'is_a', 'obj:organic_compound', NULL, 1, 'kb', 'world:chemistry/170', 'kb'),
  ('obj:alkane', 'is_a', 'obj:hydrocarbon', NULL, 1, 'kb', 'world:chemistry/170', 'kb'),
  ('obj:alkene', 'is_a', 'obj:hydrocarbon', NULL, 1, 'kb', 'world:chemistry/170', 'kb'),
  ('obj:equilibrium', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:chemistry/170', 'kb'),
  ('obj:distillation', 'used_for', 'act:process', NULL, 1, 'kb', 'world:chemistry/170', 'kb'),
  ('obj:filtration', 'used_for', 'act:process', NULL, 2, 'kb', 'world:chemistry/170', 'kb'),
  ('obj:chromatography', 'used_for', 'act:process', NULL, 3, 'kb', 'world:chemistry/170', 'kb'),
  ('obj:polymerization', 'has_part', 'obj:monomer', NULL, 1, 'kb', 'world:chemistry/170', 'kb'),
  ('obj:buffer_solution', 'has_quality', 'obj:ph_value', NULL, 1, 'kb', 'world:chemistry/170', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:distillation', 1, 'essential', 'is_a', 'obj:process', 'перегонка — разделение жидкой смеси по различию температур кипения её компонентов', 'world:chemistry/170 — учебник химии для 10 класса, раздел «Перегонка»'),
  ('obj:filtration', 1, 'essential', 'is_a', 'obj:process', 'фильтрование — разделение смеси с помощью пористой перегородки, задерживающей твёрдые частицы', 'world:chemistry/170 — учебник химии для 8 класса, раздел «Разделение смесей»'),
  ('obj:chromatography', 1, 'essential', 'is_a', 'obj:process', 'хроматография — метод разделения веществ по различию их распределения между неподвижной и подвижной фазами', 'world:chemistry/170 — IUPAC Gold Book, статья «chromatography»'),
  ('obj:precipitation', 1, 'essential', 'is_a', 'obj:process', 'осаждение — образование твёрдого вещества из раствора или другой жидкой среды', 'world:chemistry/170 — IUPAC Gold Book, статья «precipitation»'),
  ('obj:sublimation', 1, 'essential', 'is_a', 'obj:process', 'возгонка — переход вещества из твёрдого состояния в газообразное без плавления', 'world:chemistry/170 — учебник химии для 8 класса, раздел «Разделение смесей»'),
  ('obj:solubility', 1, 'essential', 'is_a', 'obj:physical_quantity', 'растворимость — способность вещества образовывать раствор с другим веществом при заданных условиях', 'world:chemistry/170 — IUPAC Gold Book, статья «solubility»'),
  ('obj:ph_value', 1, 'essential', 'is_a', 'obj:physical_quantity', 'водородный показатель — величина, характеризующая кислотность или щёлочность водного раствора', 'world:chemistry/170 — IUPAC Gold Book, статья «pH»'),
  ('obj:buffer_solution', 1, 'essential', 'is_a', 'obj:solution', 'буферный раствор — раствор, сохраняющий почти постоянную кислотность при добавлении небольшого количества кислоты или основания', 'world:chemistry/170 — IUPAC Gold Book, статья «buffer solution»'),
  ('obj:monomer', 1, 'essential', 'is_a', 'obj:substance', 'мономер — вещество, молекулы которого способны соединяться в цепь или сетку полимера', 'world:chemistry/170 — IUPAC Gold Book, статья «monomer»'),
  ('obj:polymerization', 1, 'essential', 'is_a', 'obj:process', 'полимеризация — химический процесс соединения молекул мономера в полимер', 'world:chemistry/170 — IUPAC Gold Book, статья «polymerization»'),
  ('obj:isomer', 1, 'essential', 'is_a', 'obj:substance', 'изомер — одно из веществ с одинаковым составом, но различным строением или расположением атомов', 'world:chemistry/170 — IUPAC Gold Book, статья «isomer»'),
  ('obj:organic_compound', 1, 'essential', 'is_a', 'obj:substance', 'органическое соединение — соединение углерода, обычно связанного с водородом и другими элементами', 'world:chemistry/170 — учебник химии для 10 класса, раздел «Органические вещества»'),
  ('obj:functional_group', 1, 'essential', 'is_a', 'obj:part_notion', 'функциональная группа — атом или группа атомов в молекуле, определяющие характерные химические свойства соединения', 'world:chemistry/170 — IUPAC Gold Book, статья «functional group»'),
  ('obj:ester', 1, 'essential', 'is_a', 'obj:organic_compound', 'сложный эфир — органическое соединение, образованное взаимодействием кислоты со спиртом с отщеплением воды', 'world:chemistry/170 — учебник химии для 10 класса, раздел «Сложные эфиры»'),
  ('obj:alkane', 1, 'essential', 'is_a', 'obj:hydrocarbon', 'алкан — насыщенный углеводород, в котором атомы углерода соединены только одинарными связями', 'world:chemistry/170 — учебник химии для 10 класса, раздел «Алканы»'),
  ('obj:alkene', 1, 'essential', 'is_a', 'obj:hydrocarbon', 'алкен — ненасыщенный углеводород, содержащий двойную связь между атомами углерода', 'world:chemistry/170 — учебник химии для 10 класса, раздел «Алкены»'),
  ('obj:equilibrium', 1, 'essential', 'is_a', 'obj:notion', 'химическое равновесие — состояние обратимой реакции, при котором скорости прямого и обратного процессов равны', 'world:chemistry/170 — IUPAC Gold Book, статья «chemical equilibrium»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.chemistry', 'obj:distillation', 'world:chemistry/170'),
  ('dom:science.chemistry', 'obj:filtration', 'world:chemistry/170'),
  ('dom:science.chemistry', 'obj:chromatography', 'world:chemistry/170'),
  ('dom:science.chemistry', 'obj:precipitation', 'world:chemistry/170'),
  ('dom:science.chemistry', 'obj:sublimation', 'world:chemistry/170'),
  ('dom:science.chemistry', 'obj:solubility', 'world:chemistry/170'),
  ('dom:science.chemistry', 'obj:ph_value', 'world:chemistry/170'),
  ('dom:science.chemistry', 'obj:buffer_solution', 'world:chemistry/170'),
  ('dom:science.chemistry', 'obj:monomer', 'world:chemistry/170'),
  ('dom:science.chemistry', 'obj:polymerization', 'world:chemistry/170'),
  ('dom:science.chemistry', 'obj:isomer', 'world:chemistry/170'),
  ('dom:science.chemistry', 'obj:organic_compound', 'world:chemistry/170'),
  ('dom:science.chemistry', 'obj:functional_group', 'world:chemistry/170'),
  ('dom:science.chemistry', 'obj:ester', 'world:chemistry/170'),
  ('dom:science.chemistry', 'obj:alkane', 'world:chemistry/170'),
  ('dom:science.chemistry', 'obj:alkene', 'world:chemistry/170'),
  ('dom:science.chemistry', 'obj:equilibrium', 'world:chemistry/170');
