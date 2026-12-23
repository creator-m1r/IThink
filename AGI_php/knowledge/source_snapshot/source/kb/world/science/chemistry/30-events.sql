-- Химия: события и причины — горение, окисление, растворение, кристаллизация, карамелизация и нейтрализация
-- (source = 'world:chemistry/30'). Связи идут к событиям картины мира (ev:iron_rusts, ev:fire_burns).
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Г. Е. Рудзитис, Ф. Г. Фельдман, «Химия. 8 класс» (растворы, реакции кислот и металлов);
-- Большая российская энциклопедия, статьи «Горение», «Коррозия металлов», «Кристаллизация», «Карамелизация».

DELETE FROM rita_concept WHERE source = 'world:chemistry/30';
DELETE FROM rita_relation WHERE source = 'world:chemistry/30';
DELETE FROM rita_essence WHERE source = 'world:chemistry/30';
DELETE FROM rita_domain_member WHERE source = 'world:chemistry/30';
DELETE FROM rita_event WHERE source = 'world:chemistry/30';
DELETE FROM rita_causal WHERE source = 'world:chemistry/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:chem_combustion_needs_oxygen', 'obj:combustion', 'sg', 'протекать', 'на воздухе с участием кислорода', 0, NULL, 'world:chemistry/30'),
  ('ev:chem_iron_oxidizes', 'obj:iron', 'sg', 'соединяться/соединиться', 'с кислородом в присутствии воды', 0, NULL, 'world:chemistry/30'),
  ('ev:chem_acid_touches_metal', 'obj:iron', 'sg', 'реагировать', 'с разбавленной соляной кислотой', 0, NULL, 'world:chemistry/30'),
  ('ev:chem_acid_dissolves_metal', 'obj:acid', 'sg', 'растворять/растворить', 'железо в случае разбавленной соляной кислоты', 0, NULL, 'world:chemistry/30'),
  ('ev:chem_metal_dissolves', 'obj:iron', 'sg', 'растворяться/раствориться', 'в разбавленной соляной кислоте', 0, 'растворённый', 'world:chemistry/30'),
  ('ev:chem_salt_mixes_water', 'obj:water', 'sg', 'взаимодействовать', 'с ионами поваренной соли', 0, NULL, 'world:chemistry/30'),
  ('ev:chem_salt_dissolves', 'obj:salt', 'sg', 'растворяться/раствориться', 'в вода:prep_sg в случае поваренной соли и ненасыщенного раствора', 0, 'растворённый', 'world:chemistry/30'),
  ('ev:chem_solution_forms', 'obj:solution', 'sg', 'получаться', '', 0, NULL, 'world:chemistry/30'),
  ('ev:chem_solution_cools', 'obj:solution', 'sg', 'охлаждаться/охладиться', 'насыщенный раствор вещества, растворимость которого уменьшается при охлаждении', 0, NULL, 'world:chemistry/30'),
  ('ev:chem_solution_supersaturated', 'obj:solution', 'sg', 'становиться', 'пересыщенным при охлаждении насыщенного раствора', 0, NULL, 'world:chemistry/30'),
  ('ev:chem_crystals_grow', 'obj:crystal', 'pl', 'расти', 'в пересыщенном растворе', 0, NULL, 'world:chemistry/30'),
  ('ev:chem_copper_oxidizes', 'obj:copper', 'sg', 'реагировать', 'с кислородом, водой и углекислым газом влажного воздуха', 0, NULL, 'world:chemistry/30'),
  ('ev:chem_copper_greens', 'obj:copper', 'sg', 'зеленеть/позеленеть', 'из-за образования зелёной патины на влажном воздухе', 0, 'зелёный', 'world:chemistry/30'),
  ('ev:chem_sugar_heats', 'word:сахар', 'sg', 'нагреваться/нагреться', 'сильно', 0, NULL, 'world:chemistry/30'),
  ('ev:chem_sugar_caramelizes', 'word:сахар', 'sg', 'плавиться/расплавиться', 'при достаточно сильном нагревании', 0, NULL, 'world:chemistry/30'),
  ('ev:chem_sugar_darkens', 'word:сахар', 'sg', 'темнеть/потемнеть', 'при карамелизации', 0, 'тёмный', 'world:chemistry/30'),
  ('ev:chem_alkali_neutralizes_acid', 'obj:alkali', 'sg', 'нейтрализовать', 'кислота:acc_sg', 0, NULL, 'world:chemistry/30'),
  ('ev:chem_salt_forms', 'obj:salt', 'sg', 'получаться', '', 0, NULL, 'world:chemistry/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:fire_burns', 'ev:chem_combustion_needs_oxygen', 4, 'world:chemistry/30'),
  ('ev:chem_iron_oxidizes', 'ev:iron_rusts', 2, 'world:chemistry/30'),
  ('ev:chem_acid_touches_metal', 'ev:chem_acid_dissolves_metal', 1, 'world:chemistry/30'),
  ('ev:chem_acid_dissolves_metal', 'ev:chem_metal_dissolves', 1, 'world:chemistry/30'),
  ('ev:chem_salt_mixes_water', 'ev:chem_salt_dissolves', 1, 'world:chemistry/30'),
  ('ev:chem_salt_dissolves', 'ev:chem_solution_forms', 1, 'world:chemistry/30'),
  ('ev:chem_solution_cools', 'ev:chem_solution_supersaturated', 1, 'world:chemistry/30'),
  ('ev:chem_solution_supersaturated', 'ev:chem_crystals_grow', 1, 'world:chemistry/30'),
  ('ev:chem_copper_oxidizes', 'ev:chem_copper_greens', 1, 'world:chemistry/30'),
  ('ev:chem_sugar_heats', 'ev:chem_sugar_caramelizes', 1, 'world:chemistry/30'),
  ('ev:chem_sugar_caramelizes', 'ev:chem_sugar_darkens', 1, 'world:chemistry/30'),
  ('ev:chem_alkali_neutralizes_acid', 'ev:chem_salt_forms', 1, 'world:chemistry/30');
