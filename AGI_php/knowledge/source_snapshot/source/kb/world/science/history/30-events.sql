-- История: цепочка событий от первых орудий до интернета (source = 'world:history/30'). События связаны причинами
-- и следствиями, а не только порядком эпох. Поселения и письменность появились раньше железного века;
-- оседлые поселения существовали и до земледелия. Появление человека (ev:humans_appear)
-- создаёт ветвь биологии, поэтому связь от него здесь не пишется. Договор данных — Rita/docs/24-WORLD-DOMAINS.md,
-- раздел 7. Источники: Encyclopaedia Britannica, статьи Agriculture, City, Metallurgy, Writing, Printing,
-- Industrial Revolution, Electricity и Internet; Nature, Harmand и др., Lomekwi 3, 2015.

DELETE FROM rita_event WHERE source = 'world:history/30';
DELETE FROM rita_causal WHERE source = 'world:history/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:stone_tools_made', 'obj:human', 'pl', 'делать/сделать', 'орудие:acc_pl', 0, NULL, 'world:history/30'),
  ('ev:fire_tamed', 'obj:human', 'pl', 'приручать/приручить', 'огонь:acc_sg', 0, NULL, 'world:history/30'),
  ('ev:agriculture_begins', 'obj:agriculture', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:history/30'),
  ('ev:settlements_grow', 'obj:settlement', 'pl', 'расти', '', 0, NULL, 'world:history/30'),
  ('ev:cities_appear', 'obj:city', 'sg', 'появляться', '', 0, NULL, 'world:history/30'),
  ('ev:copper_smelting', 'obj:human', 'pl', 'выплавлять/выплавить', 'медь:acc_sg', 0, NULL, 'world:history/30'),
  ('ev:bronze_smelting', 'obj:human', 'pl', 'выплавлять/выплавить', 'бронза:acc_sg', 0, NULL, 'world:history/30'),
  ('ev:iron_smelting', 'obj:human', 'pl', 'выплавлять/выплавить', 'железо:acc_sg', 0, NULL, 'world:history/30'),
  ('ev:bronze_age_begins', 'obj:bronze_age', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:history/30'),
  ('ev:iron_age_begins', 'obj:iron_age', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:history/30'),
  ('ev:writing_appears', 'obj:writing', 'sg', 'появляться', '', 0, NULL, 'world:history/30'),
  ('ev:printing_appears', 'obj:printing', 'sg', 'появляться', '', 0, NULL, 'world:history/30'),
  ('ev:steam_engine_appears', 'obj:steam_engine', 'sg', 'появляться', '', 0, NULL, 'world:history/30'),
  ('ev:industrial_revolution_begins', 'obj:industrial_revolution', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:history/30'),
  ('ev:electrification_begins', 'obj:electrification', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:history/30'),
  ('ev:electricity_in_homes', 'obj:electricity', 'sg', 'появляться', 'в дом:prep_pl', 0, NULL, 'world:history/30'),
  ('ev:computers_appear', 'obj:computer', 'pl', 'появляться', '', 0, NULL, 'world:history/30'),
  ('ev:internet_appears', 'obj:internet', 'sg', 'появляться', '', 0, NULL, 'world:history/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:stone_tools_made', 'ev:agriculture_begins', 1, 'world:history/30'),
  ('ev:fire_tamed', 'ev:copper_smelting', 2, 'world:history/30'),
  ('ev:agriculture_begins', 'ev:settlements_grow', 3, 'world:history/30'),
  ('ev:agriculture_begins', 'ev:cities_appear', 4, 'world:history/30'),
  ('ev:copper_smelting', 'ev:bronze_smelting', 6, 'world:history/30'),
  ('ev:bronze_smelting', 'ev:bronze_age_begins', 7, 'world:history/30'),
  ('ev:iron_smelting', 'ev:iron_age_begins', 8, 'world:history/30'),
  ('ev:writing_appears', 'ev:printing_appears', 9, 'world:history/30'),
  ('ev:printing_appears', 'ev:books_available', 10, 'world:history/30'),
  ('ev:steam_engine_appears', 'ev:industrial_revolution_begins', 11, 'world:history/30'),
  ('ev:electrification_begins', 'ev:electricity_in_homes', 12, 'world:history/30'),
  ('ev:computers_appear', 'ev:internet_appears', 14, 'world:history/30');
