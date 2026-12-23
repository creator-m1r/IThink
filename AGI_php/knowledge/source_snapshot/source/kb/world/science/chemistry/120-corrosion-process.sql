-- Химия: виды коррозии, продукты коррозии и способы замедления, задача 2.
-- Метка строк: world:chemistry/120. Источники: Большая российская энциклопедия,
-- статьи «Коррозия металлов», «Пассивация», «Патина»; IUPAC Gold Book,
-- статьи «passivation» и «corrosion»; учебник химии, 9 класс.

DELETE FROM rita_concept WHERE source = 'world:chemistry/120';
DELETE FROM rita_relation WHERE source = 'world:chemistry/120';
DELETE FROM rita_essence WHERE source = 'world:chemistry/120';
DELETE FROM rita_event WHERE source = 'world:chemistry/120';
DELETE FROM rita_causal WHERE source = 'world:chemistry/120';
DELETE FROM rita_domain_member WHERE source = 'world:chemistry/120';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:electrochemical_corrosion', 'object', 'коррозия', 'электрохимический', '', 'f', 'kb', 'world:chemistry/120', 'kb', NULL),
  ('obj:chemical_corrosion', 'object', 'коррозия', 'химический', '', 'f', 'kb', 'world:chemistry/120', 'kb', NULL),
  ('obj:passivation', 'object', 'пассивация', '', '', 'f', 'kb', 'world:chemistry/120', 'kb', NULL),
  ('obj:mill_scale', 'object', 'окалина', '', '', 'f', 'kb', 'world:chemistry/120', 'kb', NULL),
  ('obj:patina', 'object', 'патина', '', '', 'f', 'kb', 'world:chemistry/120', 'kb', NULL),
  ('obj:corrosion_product', 'object', 'продукт', 'коррозионный', '', 'm', 'kb', 'world:chemistry/120', 'kb', NULL),
  ('obj:protective_film', 'object', 'плёнка', 'защитный', '', 'f', 'kb', 'world:chemistry/120', 'kb', NULL),
  ('obj:pitting_corrosion', 'object', 'коррозия', 'язвенный', '', 'f', 'kb', 'world:chemistry/120', 'kb', NULL),
  ('obj:crevice_corrosion', 'object', 'коррозия', 'щелевой', '', 'f', 'kb', 'world:chemistry/120', 'kb', NULL),
  ('obj:galvanic_corrosion', 'object', 'коррозия', 'контактный', '', 'f', 'kb', 'world:chemistry/120', 'kb', NULL),
  ('obj:stress_corrosion_cracking', 'object', 'растрескивание', 'коррозионный', '', 'n', 'kb', 'world:chemistry/120', 'kb', NULL),
  ('obj:corrosion_inhibitor', 'object', 'ингибитор', 'коррозионный', '', 'm', 'kb', 'world:chemistry/120', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:electrochemical_corrosion', 'is_a', 'obj:corrosion', NULL, 1, 'kb', 'world:chemistry/120', 'kb'),
  ('obj:chemical_corrosion', 'is_a', 'obj:corrosion', NULL, 1, 'kb', 'world:chemistry/120', 'kb'),
  ('obj:passivation', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:chemistry/120', 'kb'),
  ('obj:mill_scale', 'is_a', 'obj:corrosion_product', NULL, 1, 'kb', 'world:chemistry/120', 'kb'),
  ('obj:patina', 'is_a', 'obj:corrosion_product', NULL, 1, 'kb', 'world:chemistry/120', 'kb'),
  ('obj:corrosion_product', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:chemistry/120', 'kb'),
  ('obj:protective_film', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:chemistry/120', 'kb'),
  ('obj:pitting_corrosion', 'is_a', 'obj:corrosion', NULL, 1, 'kb', 'world:chemistry/120', 'kb'),
  ('obj:crevice_corrosion', 'is_a', 'obj:corrosion', NULL, 1, 'kb', 'world:chemistry/120', 'kb'),
  ('obj:galvanic_corrosion', 'is_a', 'obj:corrosion', NULL, 1, 'kb', 'world:chemistry/120', 'kb'),
  ('obj:stress_corrosion_cracking', 'is_a', 'obj:corrosion', NULL, 1, 'kb', 'world:chemistry/120', 'kb'),
  ('obj:corrosion_inhibitor', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:chemistry/120', 'kb'),
  ('obj:corrosion', 'has_part', 'obj:corrosion_product', NULL, 1, 'kb', 'world:chemistry/120', 'kb'),
  ('obj:corrosion', 'has_part', 'obj:protective_film', NULL, 2, 'kb', 'world:chemistry/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:electrochemical_corrosion', 1, 'essential', 'is_a', 'obj:corrosion', 'электрохимическая коррозия — коррозия, при которой окисление металла и восстановление компонентов среды протекают на участках электрохимической системы', 'world:chemistry/120'),
  ('obj:chemical_corrosion', 1, 'essential', 'is_a', 'obj:corrosion', 'химическая коррозия — коррозия, протекающая при непосредственном химическом взаимодействии металла с окружающей средой без образования электрохимической пары', 'world:chemistry/120'),
  ('obj:passivation', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'пассивация — переход металла в состояние пониженной скорости коррозии вследствие образования защитного поверхностного слоя', 'world:chemistry/120'),
  ('obj:mill_scale', 1, 'essential', 'is_a', 'obj:corrosion_product', 'окалина — плотный слой продуктов высокотемпературного окисления металла на его поверхности', 'world:chemistry/120'),
  ('obj:patina', 1, 'essential', 'is_a', 'obj:corrosion_product', 'патина — поверхностный слой продуктов взаимодействия металла с окружающей средой, обычно образующийся на меди и её сплавах', 'world:chemistry/120'),
  ('obj:corrosion_product', 1, 'essential', 'is_a', 'obj:material', 'коррозионный продукт — вещество или смесь веществ, образовавшиеся при взаимодействии материала с окружающей средой', 'world:chemistry/120'),
  ('obj:protective_film', 1, 'essential', 'is_a', 'obj:material', 'защитная плёнка — тонкий поверхностный слой, который уменьшает доступ среды к материалу и замедляет коррозию', 'world:chemistry/120'),
  ('obj:pitting_corrosion', 1, 'essential', 'is_a', 'obj:corrosion', 'язвенная коррозия — локальная коррозия, при которой на поверхности образуются отдельные углубления', 'world:chemistry/120'),
  ('obj:crevice_corrosion', 1, 'essential', 'is_a', 'obj:corrosion', 'щелевая коррозия — локальная коррозия в узких зазорах или под отложениями, где затруднён обмен среды', 'world:chemistry/120'),
  ('obj:galvanic_corrosion', 1, 'essential', 'is_a', 'obj:corrosion', 'контактная коррозия — ускоренное разрушение металла при электрическом контакте с другим металлом в проводящей среде', 'world:chemistry/120'),
  ('obj:stress_corrosion_cracking', 1, 'essential', 'is_a', 'obj:corrosion', 'коррозионное растрескивание — разрушение материала с образованием трещин под совместным действием коррозионной среды и механического напряжения', 'world:chemistry/120'),
  ('obj:corrosion_inhibitor', 1, 'essential', 'is_a', 'obj:substance', 'коррозионный ингибитор — вещество, добавление которого уменьшает скорость коррозии в данной среде', 'world:chemistry/120'),
  ('obj:patina', 2, 'fact', 'fact', '', 'Патина на меди и бронзе может состоять из нескольких соединений меди и иметь зелёный или голубовато-зелёный цвет.', 'world:chemistry/120'),
  ('obj:passivation', 2, 'fact', 'fact', '', 'Пассивирующий слой может уменьшать скорость дальнейшего взаимодействия металла с окружающей средой.', 'world:chemistry/120'),
  ('obj:pitting_corrosion', 2, 'fact', 'fact', '', 'Язвенная коррозия может приводить к глубоким локальным повреждениям при небольшой площади поражения поверхности.', 'world:chemistry/120');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:chem_electrochemical_corrosion_starts', 'obj:electrochemical_corrosion', 'sg', 'протекать', 'на участках металлической поверхности', 0, NULL, 'world:chemistry/120'),
  ('ev:chem_chemical_corrosion_starts', 'obj:chemical_corrosion', 'sg', 'протекать', 'при непосредственном взаимодействии металла со средой', 0, NULL, 'world:chemistry/120'),
  ('ev:chem_passivation_forms_film', 'obj:passivation', 'sg', 'образовывать/образовать', 'защитный:acc_sg_f плёнка:acc_sg', 0, NULL, 'world:chemistry/120'),
  ('ev:chem_scale_forms', 'obj:mill_scale', 'sg', 'образовываться/образоваться', 'на металл:prep_sg', 0, NULL, 'world:chemistry/120'),
  ('ev:chem_patina_forms', 'obj:patina', 'sg', 'образовываться/образоваться', 'на медь:prep_sg', 0, NULL, 'world:chemistry/120'),
  ('ev:chem_corrosion_product_accumulates', 'obj:corrosion_product', 'sg', 'накапливаться/накопиться', 'на поверхность:prep_sg металл:gen_sg', 0, NULL, 'world:chemistry/120'),
  ('ev:chem_protective_film_slows_corrosion', 'obj:protective_film', 'sg', 'замедлять/замедлить', 'коррозия:acc_sg', 0, NULL, 'world:chemistry/120'),
  ('ev:chem_pitting_deepens', 'obj:pitting_corrosion', 'sg', 'развиваться/развиться', '', 0, NULL, 'world:chemistry/120'),
  ('ev:chem_crevice_corrosion_develops', 'obj:crevice_corrosion', 'sg', 'развиваться/развиться', 'в узкий:prep_pl зазор:prep_pl', 0, NULL, 'world:chemistry/120'),
  ('ev:chem_galvanic_corrosion_accelerates', 'obj:galvanic_corrosion', 'sg', 'ускоряться/ускориться', 'при контакте разный:gen_pl металл:gen_pl', 0, NULL, 'world:chemistry/120'),
  ('ev:chem_stress_cracking_appears', 'obj:stress_corrosion_cracking', 'sg', 'возникать/возникнуть', 'в металл:prep_sg', 0, NULL, 'world:chemistry/120'),
  ('ev:chem_inhibitor_slows_corrosion', 'obj:corrosion_inhibitor', 'sg', 'замедлять/замедлить', 'коррозия:acc_sg', 0, NULL, 'world:chemistry/120');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:chem_electrochemical_corrosion_starts', 'ev:chem_corrosion_product_accumulates', 1, 'world:chemistry/120'),
  ('ev:chem_chemical_corrosion_starts', 'ev:chem_corrosion_product_accumulates', 2, 'world:chemistry/120'),
  ('ev:chem_passivation_forms_film', 'ev:chem_protective_film_slows_corrosion', 1, 'world:chemistry/120'),
  ('ev:chem_scale_forms', 'ev:chem_corrosion_product_accumulates', 3, 'world:chemistry/120'),
  ('ev:chem_patina_forms', 'ev:chem_corrosion_product_accumulates', 4, 'world:chemistry/120'),
  ('ev:chem_corrosion_product_accumulates', 'ev:chem_pitting_deepens', 1, 'world:chemistry/120'),
  ('ev:chem_crevice_corrosion_develops', 'ev:chem_pitting_deepens', 2, 'world:chemistry/120'),
  ('ev:chem_galvanic_corrosion_accelerates', 'ev:chem_corrosion_product_accumulates', 5, 'world:chemistry/120'),
  ('ev:chem_stress_cracking_appears', 'ev:chem_corrosion_product_accumulates', 6, 'world:chemistry/120'),
  ('ev:chem_inhibitor_slows_corrosion', 'ev:chem_protective_film_slows_corrosion', 2, 'world:chemistry/120'),
  ('ev:mat_stainless_passivates', 'ev:chem_protective_film_slows_corrosion', 3, 'world:chemistry/120'),
  ('ev:chem_copper_greens', 'ev:chem_patina_forms', 1, 'world:chemistry/120');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.chemistry', 'obj:corrosion', 'world:chemistry/120'),
  ('dom:science.chemistry', 'obj:rust', 'world:chemistry/120'),
  ('dom:science.chemistry', 'obj:electrochemical_corrosion', 'world:chemistry/120'),
  ('dom:science.chemistry', 'obj:chemical_corrosion', 'world:chemistry/120'),
  ('dom:science.chemistry', 'obj:passivation', 'world:chemistry/120'),
  ('dom:science.chemistry', 'obj:mill_scale', 'world:chemistry/120'),
  ('dom:science.chemistry', 'obj:patina', 'world:chemistry/120'),
  ('dom:science.chemistry', 'obj:corrosion_product', 'world:chemistry/120'),
  ('dom:science.chemistry', 'obj:protective_film', 'world:chemistry/120'),
  ('dom:science.chemistry', 'obj:pitting_corrosion', 'world:chemistry/120'),
  ('dom:science.chemistry', 'obj:crevice_corrosion', 'world:chemistry/120'),
  ('dom:science.chemistry', 'obj:galvanic_corrosion', 'world:chemistry/120'),
  ('dom:science.chemistry', 'obj:stress_corrosion_cracking', 'world:chemistry/120'),
  ('dom:science.chemistry', 'obj:corrosion_inhibitor', 'world:chemistry/120');
