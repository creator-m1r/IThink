-- Техника: обработка материалов — виды обработки, кузнец, завод, чугун, прокат, заготовка и слиток; шаги истории
-- обработки. Метка строк — source = 'world:technology/20'. Договор — Rita/docs/24-WORLD-DOMAINS.md,
-- раздел 7.

DELETE FROM rita_concept WHERE source = 'world:technology/20';
DELETE FROM rita_relation WHERE source = 'world:technology/20';
DELETE FROM rita_essence WHERE source = 'world:technology/20';
DELETE FROM rita_domain_member WHERE source = 'world:technology/20';
DELETE FROM rita_event WHERE source = 'world:technology/20';
DELETE FROM rita_causal WHERE source = 'world:technology/20';
DELETE FROM rita_history WHERE source LIKE 'world:technology/20%';
DELETE FROM rita_measure WHERE source LIKE 'world:technology/20%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:processing', 'object', 'обработка', '', '', 'f', 'kb', 'world:technology/20', 'kb', NULL),
  ('obj:forging', 'object', 'ковка', '', '', 'f', 'kb', 'world:technology/20', 'kb', NULL),
  ('obj:casting', 'object', 'литьё', '', '', 'n', 'kb', 'world:technology/20', 'kb', NULL),
  ('obj:welding', 'object', 'сварка', '', '', 'f', 'kb', 'world:technology/20', 'kb', NULL),
  ('obj:cutting', 'object', 'резание', '', '', 'n', 'kb', 'world:technology/20', 'kb', NULL),
  ('obj:grinding', 'object', 'шлифование', '', '', 'n', 'kb', 'world:technology/20', 'kb', NULL),
  ('obj:rolling_process', 'object', 'прокатка', '', '', 'f', 'kb', 'world:technology/20', 'kb', NULL),
  ('obj:rolled_metal', 'object', 'прокат', '', '', 'm', 'kb', 'world:technology/20', 'kb', NULL),
  ('obj:blacksmith', 'object', 'кузнец', '', '', 'm', 'kb', 'world:technology/20', 'kb', NULL),
  ('obj:factory', 'object', 'завод', '', '', 'm', 'kb', 'world:technology/20', 'kb', NULL),
  ('obj:cast_iron', 'object', 'чугун', '', '', 'm', 'kb', 'world:technology/20', 'kb', NULL),
  ('obj:workpiece', 'object', 'заготовка', '', '', 'f', 'kb', 'world:technology/20', 'kb', NULL),
  ('obj:ingot', 'object', 'слиток', '', '', 'm', 'kb', 'world:technology/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:processing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:technology/20', 'kb'),
  ('obj:forging', 'is_a', 'obj:processing', NULL, 1, 'kb', 'world:technology/20', 'kb'),
  ('obj:casting', 'is_a', 'obj:processing', NULL, 1, 'kb', 'world:technology/20', 'kb'),
  ('obj:welding', 'is_a', 'obj:processing', NULL, 1, 'kb', 'world:technology/20', 'kb'),
  ('obj:cutting', 'is_a', 'obj:processing', NULL, 1, 'kb', 'world:technology/20', 'kb'),
  ('obj:grinding', 'is_a', 'obj:processing', NULL, 1, 'kb', 'world:technology/20', 'kb'),
  ('obj:rolling_process', 'is_a', 'obj:processing', NULL, 1, 'kb', 'world:technology/20', 'kb'),
  ('obj:blacksmith', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:technology/20', 'kb'),
  ('obj:factory', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:technology/20', 'kb'),
  ('obj:cast_iron', 'is_a', 'obj:metal', NULL, 1, 'kb', 'world:technology/20', 'kb'),
  ('obj:rolled_metal', 'is_a', 'obj:metal', NULL, 1, 'kb', 'world:technology/20', 'kb'),
  ('obj:workpiece', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:technology/20', 'kb'),
  ('obj:ingot', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:technology/20', 'kb'),
  ('obj:blacksmith', 'can', 'act:make_things', NULL, 1, 'kb', 'world:technology/20', 'kb'),
  ('obj:welding', 'used_for', 'act:fasten', NULL, 1, 'kb', 'world:technology/20', 'kb'),
  ('obj:cast_iron', 'made_of', 'obj:iron', NULL, 1, 'kb', 'world:technology/20', 'kb'),
  ('obj:ingot', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:technology/20', 'kb'),
  ('obj:workpiece', 'used_for', 'act:process', NULL, 1, 'kb', 'world:technology/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:processing', 1, 'essential', 'is_a', 'obj:activity', 'обработка — изменение формы, размеров или свойств заготовки при изготовлении изделия', 'world:technology/20'),
  ('obj:processing', 2, 'fact', 'is_a', 'obj:activity', 'Механическая обработка включает как снятие материала, так и обработку давлением.', 'world:technology/20'),
  ('obj:forging', 1, 'essential', 'is_a', 'obj:processing', 'ковка — обработка металла ударами или давлением, при которой заготовке придают нужную форму', 'world:technology/20'),
  ('obj:casting', 1, 'essential', 'is_a', 'obj:processing', 'литьё — изготовление изделий заливкой расплавленного материала в форму и его последующим затвердеванием', 'world:technology/20'),
  ('obj:welding', 1, 'essential', 'is_a', 'obj:processing', 'сварка — получение неразъёмного соединения за счёт межатомных связей при нагреве или пластической деформации либо их сочетании', 'world:technology/20'),
  ('obj:cutting', 1, 'essential', 'is_a', 'obj:processing', 'резание — обработка материала снятием стружки режущим инструментом', 'world:technology/20'),
  ('obj:grinding', 1, 'essential', 'is_a', 'obj:processing', 'шлифование — обработка поверхности абразивным инструментом для точности и гладкости', 'world:technology/20'),
  ('obj:rolling_process', 1, 'essential', 'is_a', 'obj:processing', 'прокатка — обработка металла пропусканием между вращающимися валками', 'world:technology/20'),
  ('obj:rolled_metal', 1, 'essential', 'is_a', 'obj:metal', 'прокат — изделия из металла в виде листов, прутков и профилей, полученные прокаткой', 'world:technology/20'),
  ('obj:blacksmith', 1, 'essential', 'is_a', 'obj:specialist', 'кузнец — мастер, который обрабатывает металл ковкой', 'world:technology/20'),
  ('obj:factory', 1, 'essential', 'is_a', 'obj:place', 'завод — промышленное предприятие с цехами, где изготовляют изделия', 'world:technology/20'),
  ('obj:cast_iron', 1, 'essential', 'is_a', 'obj:metal', 'чугун — сплав железа с углеродом, из которого отливают детали', 'world:technology/20'),
  ('obj:cast_iron', 2, 'fact', 'is_a', 'obj:metal', 'Свойства чугуна зависят от состава и структуры; существуют в том числе высокопрочные чугуны.', 'world:technology/20'),
  ('obj:workpiece', 1, 'essential', 'is_a', 'obj:thing', 'заготовка — предмет труда, из которого обработкой получают деталь', 'world:technology/20'),
  ('obj:ingot', 1, 'essential', 'is_a', 'obj:thing', 'слиток — отлитый кусок металла, который затем обрабатывают давлением или резанием', 'world:technology/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology', 'obj:processing', 'world:technology/20'),
  ('dom:technology', 'obj:forging', 'world:technology/20'),
  ('dom:technology', 'obj:casting', 'world:technology/20'),
  ('dom:technology', 'obj:welding', 'world:technology/20'),
  ('dom:technology', 'obj:cutting', 'world:technology/20'),
  ('dom:technology', 'obj:grinding', 'world:technology/20'),
  ('dom:technology', 'obj:rolling_process', 'world:technology/20'),
  ('dom:technology', 'obj:rolled_metal', 'world:technology/20'),
  ('dom:technology', 'obj:blacksmith', 'world:technology/20'),
  ('dom:technology', 'obj:factory', 'world:technology/20'),
  ('dom:technology', 'obj:cast_iron', 'world:technology/20'),
  ('dom:technology', 'obj:workpiece', 'world:technology/20'),
  ('dom:technology', 'obj:ingot', 'world:technology/20');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:blacksmith_forges', 'obj:blacksmith', 'sg', 'ковать/выковать', 'заготовка:acc_sg', 0, NULL, 'world:technology/20'),
  ('ev:workpiece_deforms', 'obj:workpiece', 'sg', 'деформироваться', '', 0, NULL, 'world:technology/20'),
  ('ev:welding_joins', 'obj:welding', 'sg', 'соединять/соединить', 'деталь:acc_pl', 0, NULL, 'world:technology/20'),
  ('ev:joint_appears', 'obj:joint', 'sg', 'появляться/появиться', '', 0, NULL, 'world:technology/20');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:blacksmith_forges', 'ev:workpiece_deforms', 1, 'world:technology/20'),
  ('ev:welding_joins', 'ev:joint_appears', 1, 'world:technology/20');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology', 6, 1709, '1709', 'В 1709 году Абрахам Дарби применил кокс для выплавки чугуна в доменной печи.', 'obj:cast_iron', 'world:technology/20 — Encyclopaedia Britannica, статья «Abraham Darby»'),
  ('dom:technology', 9, 1856, '1856', 'В 1856 году Генри Бессемер представил способ получения стали продувкой жидкого чугуна воздухом.', 'obj:steel', 'world:technology/20 — Encyclopaedia Britannica, статья «Bessemer process»'),
  ('dom:technology', 10, 1881, '1881', 'В 1881 году Николай Бенардос применил электрическую дугу для сварки металла.', 'obj:welding', 'world:technology/20 — Большая российская энциклопедия, статья «Бенардос Николай Николаевич»');
