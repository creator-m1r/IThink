-- Техника: родословная изделия — цепочка событий от руды до молотка и постройки дома: добыча и плавка руды,
-- получение чугуна и стали, ковка и прокатка, заготовка и деталь, сборка инструмента, работа молотком.
-- Понятия: руда, домна, плавка. Метка строк — source = 'world:technology/30'. Договор — Rita/docs/24-WORLD-DOMAINS.md,
-- раздел 7.
-- Источники: Encyclopaedia Britannica, статьи «iron processing» и «steel»; Большая российская энциклопедия,
-- статьи «Доменный процесс» и «Ковка».

DELETE FROM rita_concept WHERE source = 'world:technology/30';
DELETE FROM rita_relation WHERE source = 'world:technology/30';
DELETE FROM rita_essence WHERE source = 'world:technology/30';
DELETE FROM rita_domain_member WHERE source = 'world:technology/30';
DELETE FROM rita_event WHERE source = 'world:technology/30';
DELETE FROM rita_causal WHERE source = 'world:technology/30';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:blast_furnace', 'object', 'домна', '', '', 'f', 'kb', 'world:technology/30', 'kb', NULL),
  ('obj:smelting', 'object', 'плавка', '', '', 'f', 'kb', 'world:technology/30', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:blast_furnace', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:technology/30', 'kb'),
  ('obj:smelting', 'is_a', 'obj:processing', NULL, 1, 'kb', 'world:technology/30', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:blast_furnace', 1, 'essential', 'is_a', 'obj:device', 'домна — печь для выплавки чугуна из руды', 'world:technology/30'),
  ('obj:smelting', 1, 'essential', 'is_a', 'obj:processing', 'плавка — обработка руды или металла нагревом до расплавленного состояния', 'world:technology/30');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology', 'obj:ore', 'world:technology/30'),
  ('dom:technology', 'obj:blast_furnace', 'world:technology/30'),
  ('dom:technology', 'obj:smelting', 'world:technology/30');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:ore_mined', 'word:кто-то', 'sg', 'добывать/добыть', 'руда:acc_sg', 0, NULL, 'world:technology/30'),
  ('ev:ore_smelted', 'word:кто-то', 'sg', 'плавить/расплавить', 'руда:acc_sg в домна:prep_sg', 0, NULL, 'world:technology/30'),
  ('ev:cast_iron_appears', 'obj:cast_iron', 'sg', 'появляться/появиться', 'из руда:gen_sg', 0, NULL, 'world:technology/30'),
  ('ev:cast_iron_cleaned', 'word:кто-то', 'sg', 'продувать/продуть', 'чугун:acc_sg кислород:ins_sg', 0, NULL, 'world:technology/30'),
  ('ev:steel_appears', 'obj:steel', 'sg', 'появляться/появиться', 'из чугун:gen_sg', 0, NULL, 'world:technology/30'),
  ('ev:steel_forged', 'word:кто-то', 'sg', 'ковать/выковать', 'сталь:acc_sg', 0, NULL, 'world:technology/30'),
  ('ev:steel_rolled', 'word:кто-то', 'sg', 'прокатывать/прокатать', 'сталь:acc_sg', 0, NULL, 'world:technology/30'),
  ('ev:rolled_metal_appears', 'obj:rolled_metal', 'sg', 'появляться/появиться', 'из сталь:gen_sg', 0, NULL, 'world:technology/30'),
  ('ev:blank_appears', 'obj:workpiece', 'sg', 'появляться/появиться', 'из сталь:gen_sg', 0, NULL, 'world:technology/30'),
  ('ev:part_turned', 'word:кто-то', 'sg', 'точить/выточить', 'деталь:acc_sg из заготовка:gen_sg', 0, NULL, 'world:technology/30'),
  ('ev:tool_assembled', 'word:кто-то', 'sg', 'собирать/собрать', 'молоток:acc_sg из деталь:gen_sg и рукоятка:gen_sg', 0, NULL, 'world:technology/30'),
  ('ev:builder_hammers', 'obj:builder', 'sg', 'забивать/забить', 'гвоздь:acc_sg молоток:ins_sg', 0, NULL, 'world:technology/30'),
  ('ev:build_house', 'word:кто-то', 'sg', 'строить/построить', 'дом:acc_sg', 0, NULL, 'world:technology/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:ore_mined', 'ev:ore_smelted', 1, 'world:technology/30'),
  ('ev:ore_smelted', 'ev:cast_iron_appears', 1, 'world:technology/30'),
  ('ev:cast_iron_appears', 'ev:cast_iron_cleaned', 1, 'world:technology/30'),
  ('ev:cast_iron_cleaned', 'ev:steel_appears', 1, 'world:technology/30'),
  ('ev:steel_appears', 'ev:steel_forged', 1, 'world:technology/30'),
  ('ev:steel_appears', 'ev:steel_rolled', 2, 'world:technology/30'),
  ('ev:steel_forged', 'ev:blank_appears', 1, 'world:technology/30'),
  ('ev:steel_rolled', 'ev:rolled_metal_appears', 1, 'world:technology/30'),
  ('ev:rolled_metal_appears', 'ev:blank_appears', 1, 'world:technology/30'),
  ('ev:blank_appears', 'ev:part_turned', 1, 'world:technology/30'),
  ('ev:part_turned', 'ev:tool_assembled', 1, 'world:technology/30'),
  ('ev:tool_assembled', 'ev:builder_hammers', 1, 'world:technology/30'),
  ('ev:builder_hammers', 'ev:build_house', 1, 'world:technology/30'),
  ('ev:fire_burns', 'ev:ore_smelted', 2, 'world:technology/30');
