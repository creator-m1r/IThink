-- Физика, задача 170: связи единиц электричества и колебаний — фарад, генри, тесла, вебер, сименс;
-- связи величин с единицами и членство единиц в области.
-- Единицы энергии, силы, давления, температуры и часть электрических единиц уже созданы в 160-units.sql
-- (вольт, ом, герц, кулон, градус Фаренгейта — obj:fahrenheit_degree, электрон-вольт) и здесь не повторяются;
-- ампер создан в world:mathematics/60 и здесь только делается членом физики.
-- Метка строк — source = 'world:physics/170'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Фарад», «Генри (единица индуктивности)», «Тесла (единица
-- магнитной индукции)», «Вебер (единица магнитного потока)», «Сименс (единица проводимости)»; школьные учебники
-- физики.

DELETE FROM rita_concept WHERE source = 'world:physics/170';
DELETE FROM rita_relation WHERE source = 'world:physics/170';
DELETE FROM rita_essence WHERE source = 'world:physics/170';
DELETE FROM rita_domain_member WHERE source = 'world:physics/170';
DELETE FROM rita_lemma_cand WHERE source = 'world:physics/170';

-- Словарь знает «фарад» только как женское «фарада», а «тесла» и «вебер» отсутствуют; заводим леммы
-- по образцу склонения «стол» (мужской род, твёрдая основа) и «полка» (женский род на -а).
REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('фарад', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:physics/170', 'kb'),
  ('тесла', 'NOUN', 'noun_f', 'f', 0, 'confirmed', 'world:physics/170', 'kb'),
  ('вебер', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:physics/170', 'kb');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:farad', 'object', 'фарад', '', '', 'm', 'kb', 'world:physics/170', 'kb', NULL),
  ('obj:henry', 'object', 'генри', '', '', 'm', 'kb', 'world:physics/170', 'kb', NULL),
  ('obj:tesla', 'object', 'тесла', '', '', 'f', 'kb', 'world:physics/170', 'kb', NULL),
  ('obj:weber', 'object', 'вебер', '', '', 'm', 'kb', 'world:physics/170', 'kb', NULL),
  ('obj:siemens', 'object', 'сименс', '', '', 'm', 'kb', 'world:physics/170', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:farad', 'is_a', 'obj:measurement_unit', NULL, 1, 'kb', 'world:physics/170', 'kb'),
  ('obj:henry', 'is_a', 'obj:measurement_unit', NULL, 1, 'kb', 'world:physics/170', 'kb'),
  ('obj:tesla', 'is_a', 'obj:measurement_unit', NULL, 1, 'kb', 'world:physics/170', 'kb'),
  ('obj:weber', 'is_a', 'obj:measurement_unit', NULL, 1, 'kb', 'world:physics/170', 'kb'),
  ('obj:siemens', 'is_a', 'obj:measurement_unit', NULL, 1, 'kb', 'world:physics/170', 'kb'),
  ('obj:capacitance', 'measured_in', 'obj:farad', NULL, 1, 'kb', 'world:physics/170', 'kb'),
  ('obj:inductance', 'measured_in', 'obj:henry', NULL, 1, 'kb', 'world:physics/170', 'kb'),
  ('obj:magnetic_flux', 'measured_in', 'obj:weber', NULL, 1, 'kb', 'world:physics/170', 'kb'),
  ('obj:conductance', 'measured_in', 'obj:siemens', NULL, 1, 'kb', 'world:physics/170', 'kb'),
  ('obj:electric_current', 'measured_in', 'obj:ampere', NULL, 1, 'kb', 'world:physics/170', 'kb'),
  ('obj:farad', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:physics/170', 'kb'),
  ('obj:henry', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:physics/170', 'kb'),
  ('obj:tesla', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:physics/170', 'kb'),
  ('obj:weber', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:physics/170', 'kb'),
  ('obj:siemens', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:physics/170', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:farad', 1, 'essential', 'is_a', 'obj:measurement_unit', 'фарад — единица электрической ёмкости в Международной системе единиц', 'world:physics/170 — Большая российская энциклопедия, статья «Фарад»'),
  ('obj:farad', 2, 'fact', 'fact', '', 'Один фарад равен ёмкости проводника, заряд которого меняется на один кулон при изменении напряжения на один вольт.', 'world:physics/170 — учебник физики, 10 класс'),
  ('obj:farad', 3, 'fact', 'fact', '', 'Фарад назван в честь английского физика Майкла Фарадея.', 'world:physics/170 — Большая российская энциклопедия, статья «Фарад»'),
  ('obj:henry', 1, 'essential', 'is_a', 'obj:measurement_unit', 'генри — единица индуктивности в Международной системе единиц', 'world:physics/170 — Большая российская энциклопедия, статья «Генри»'),
  ('obj:henry', 2, 'fact', 'fact', '', 'Один генри равен индуктивности цепи, в которой при изменении силы тока на один ампер за секунду возникает электродвижущая сила в один вольт.', 'world:physics/170 — учебник физики, 11 класс'),
  ('obj:henry', 3, 'fact', 'fact', '', 'Генри назван в честь американского физика Джозефа Генри.', 'world:physics/170 — Большая российская энциклопедия, статья «Генри»'),
  ('obj:tesla', 1, 'essential', 'is_a', 'obj:measurement_unit', 'тесла — единица магнитной индукции в Международной системе единиц', 'world:physics/170 — Большая российская энциклопедия, статья «Тесла»'),
  ('obj:tesla', 2, 'fact', 'fact', '', 'Один тесла равен магнитной индукции однородного поля, в котором на проводник длиной один метр с током один ампер, расположенный перпендикулярно полю, действует сила один ньютон.', 'world:physics/170 — учебник физики, 11 класс'),
  ('obj:tesla', 3, 'fact', 'fact', '', 'Тесла названа в честь сербского инженера Николы Теслы.', 'world:physics/170 — Большая российская энциклопедия, статья «Тесла»'),
  ('obj:weber', 1, 'essential', 'is_a', 'obj:measurement_unit', 'вебер — единица магнитного потока в Международной системе единиц', 'world:physics/170 — Большая российская энциклопедия, статья «Вебер»'),
  ('obj:weber', 2, 'fact', 'fact', '', 'Один вебер равен магнитному потоку через поверхность площадью один квадратный метр, расположенную перпендикулярно полю с магнитной индукцией один тесла.', 'world:physics/170 — учебник физики, 11 класс'),
  ('obj:weber', 3, 'fact', 'fact', '', 'Вебер назван в честь немецкого физика Вильгельма Вебера.', 'world:physics/170 — Большая российская энциклопедия, статья «Вебер»'),
  ('obj:siemens', 1, 'essential', 'is_a', 'obj:measurement_unit', 'сименс — единица электрической проводимости в Международной системе единиц', 'world:physics/170 — Большая российская энциклопедия, статья «Сименс»'),
  ('obj:siemens', 2, 'fact', 'fact', '', 'Один сименс равен проводимости проводника с электрическим сопротивлением один ом.', 'world:physics/170 — учебник физики, 10 класс'),
  ('obj:siemens', 3, 'fact', 'fact', '', 'Сименс назван в честь немецкого изобретателя Вернера фон Сименса.', 'world:physics/170 — Большая российская энциклопедия, статья «Сименс»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics', 'obj:farad', 'world:physics/170'),
  ('dom:science.physics', 'obj:henry', 'world:physics/170'),
  ('dom:science.physics', 'obj:tesla', 'world:physics/170'),
  ('dom:science.physics', 'obj:weber', 'world:physics/170'),
  ('dom:science.physics', 'obj:siemens', 'world:physics/170'),
  ('dom:science.physics', 'obj:ampere', 'world:physics/170');
