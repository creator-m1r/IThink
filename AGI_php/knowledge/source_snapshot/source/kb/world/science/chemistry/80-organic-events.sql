-- Химия: органические вещества в жизни и быту — события и причины (source = 'world:chemistry/80').
-- Карамелизация сахара, брожение и подъём теста, действие моющего средства, свёртывание белка,
-- реакция крахмала с йодом и горение топлива.
-- Понятия и часть событий созданы в 60-organic.sql; здесь события продолжают их цепочки.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Г. Е. Рудзитис, Ф. Г. Фельдман, «Химия. 9 класс» (углеводороды, спирты, жиры, белки, углеводы);
-- Большая российская энциклопедия, статьи «Карамелизация», «Брожение», «Мыло», «Денатурация», «Крахмал».

DELETE FROM rita_event WHERE source = 'world:chemistry/80';
DELETE FROM rita_causal WHERE source = 'world:chemistry/80';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:chem_yeast_feeds80', 'obj:yeast', 'pl', 'питаться', 'сахар:ins_sg', 0, NULL, 'world:chemistry/80'),
  ('ev:chem_yeast_releases_gas80', 'obj:yeast', 'pl', 'выделять/выделить', 'углекислый:acc_sg_m газ:acc_sg', 0, NULL, 'world:chemistry/80'),
  ('ev:chem_dough_rises80', 'obj:dough', 'sg', 'подниматься/подняться', '', 0, 'пышный', 'world:chemistry/80'),
  ('ev:chem_ethanol_forms80', 'obj:ethanol', 'sg', 'появляться/появиться', 'при брожение:prep_sg сахар:gen_sg', 0, NULL, 'world:chemistry/80'),
  ('ev:chem_soap_binds_fat80', 'obj:detergent', 'sg', 'связывать/связать', 'жир:acc_sg', 0, NULL, 'world:chemistry/80'),
  ('ev:chem_dirt_washes80', 'word:грязь', 'sg', 'смываться/смыться', '', 0, 'чистый', 'world:chemistry/80'),
  ('ev:chem_protein_heats80', 'obj:protein', 'sg', 'нагреваться/нагреться', 'при варка:prep_sg', 0, NULL, 'world:chemistry/80'),
  ('ev:chem_egg_hardens80', 'word:яйцо', 'sg', 'твердеть/затвердеть', '', 0, 'твёрдый', 'world:chemistry/80'),
  ('ev:chem_iodine_reacts_starch80', 'word:йод', 'sg', 'реагировать/прореагировать', 'с крахмал:ins_sg', 0, NULL, 'world:chemistry/80'),
  ('ev:chem_starch_blues80', 'obj:starch', 'sg', 'синеть/посинеть', '', 0, 'синий', 'world:chemistry/80'),
  ('ev:chem_gasoline_mixes_air80', 'obj:gasoline', 'sg', 'смешиваться/смешаться', 'с воздух:ins_sg', 0, NULL, 'world:chemistry/80'),
  ('ev:chem_gasoline_burns80', 'obj:gasoline', 'sg', 'гореть/сгореть', '', 0, NULL, 'world:chemistry/80'),
  ('ev:chem_co2_forms80', 'obj:carbon_dioxide', 'sg', 'появляться/появиться', 'при горение:prep_sg бензин:gen_sg', 0, NULL, 'world:chemistry/80'),
  ('ev:chem_methane_mixes_air80', 'obj:methane', 'sg', 'смешиваться/смешаться', 'с воздух:ins_sg', 0, NULL, 'world:chemistry/80'),
  ('ev:chem_methane_burns80', 'obj:methane', 'sg', 'гореть/сгореть', '', 0, NULL, 'world:chemistry/80'),
  ('ev:chem_water_forms80', 'obj:water', 'sg', 'появляться/появиться', 'при горение:prep_sg метан:gen_sg', 0, NULL, 'world:chemistry/80'),
  ('ev:chem_ethanol_mixes_air80', 'obj:ethanol', 'sg', 'смешиваться/смешаться', 'с воздух:ins_sg', 0, NULL, 'world:chemistry/80'),
  ('ev:chem_ethanol_burns80', 'obj:ethanol', 'sg', 'гореть/сгореть', 'на воздух:prep_sg', 0, NULL, 'world:chemistry/80'),
  ('ev:chem_kerosene_mixes_air80', 'obj:kerosene', 'sg', 'смешиваться/смешаться', 'с воздух:ins_sg', 0, NULL, 'world:chemistry/80'),
  ('ev:chem_kerosene_burns80', 'obj:kerosene', 'sg', 'гореть/сгореть', 'в лампа:prep_sg', 0, NULL, 'world:chemistry/80'),
  ('ev:chem_diesel_mixes_air80', 'obj:diesel_fuel', 'sg', 'смешиваться/смешаться', 'с воздух:ins_sg', 0, NULL, 'world:chemistry/80'),
  ('ev:chem_diesel_burns80', 'obj:diesel_fuel', 'sg', 'гореть/сгореть', 'в двигатель:prep_sg', 0, NULL, 'world:chemistry/80'),
  ('ev:chem_mazut_ignites80', 'word:кто-то', 'sg', 'зажигать/зажечь', 'мазут:acc_sg', 0, NULL, 'world:chemistry/80'),
  ('ev:chem_mazut_burns80', 'obj:mazut', 'sg', 'гореть/сгореть', 'в котельная:prep_sg', 0, NULL, 'world:chemistry/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:chem_yeast_feeds80', 'ev:chem_yeast_releases_gas80', 1, 'world:chemistry/80'),
  ('ev:chem_yeast_releases_gas80', 'ev:chem_dough_rises80', 1, 'world:chemistry/80'),
  ('ev:chem_yeast_feeds80', 'ev:chem_ethanol_forms80', 2, 'world:chemistry/80'),
  ('ev:chem_soap_binds_fat80', 'ev:chem_dirt_washes80', 1, 'world:chemistry/80'),
  ('ev:chem_protein_heats80', 'ev:chem_egg_hardens80', 1, 'world:chemistry/80'),
  ('ev:chem_iodine_reacts_starch80', 'ev:chem_starch_blues80', 1, 'world:chemistry/80'),
  ('ev:chem_gasoline_mixes_air80', 'ev:chem_gasoline_burns80', 1, 'world:chemistry/80'),
  ('ev:chem_gasoline_burns80', 'ev:chem_co2_forms80', 1, 'world:chemistry/80'),
  ('ev:chem_methane_mixes_air80', 'ev:chem_methane_burns80', 1, 'world:chemistry/80'),
  ('ev:chem_methane_burns80', 'ev:chem_water_forms80', 1, 'world:chemistry/80'),
  ('ev:chem_ethanol_mixes_air80', 'ev:chem_ethanol_burns80', 1, 'world:chemistry/80'),
  ('ev:chem_kerosene_mixes_air80', 'ev:chem_kerosene_burns80', 1, 'world:chemistry/80'),
  ('ev:chem_diesel_mixes_air80', 'ev:chem_diesel_burns80', 1, 'world:chemistry/80'),
  ('ev:chem_mazut_ignites80', 'ev:chem_mazut_burns80', 1, 'world:chemistry/80');
