-- История: события и причинные связи древних цивилизаций.
-- Метка строк — source = 'world:history/80'. Источники: Большая российская
-- энциклопедия, Encyclopaedia Britannica и учебник истории для основной школы.

DELETE FROM rita_event WHERE source = 'world:history/80';
DELETE FROM rita_causal WHERE source = 'world:history/80';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:nile_leaves_silt', 'obj:river', 'sg', 'оставлять', 'ил:acc_sg', 0, NULL, 'world:history/80'),
  ('ev:egyptian_soil_fertile', 'obj:soil', 'sg', 'становиться/стать', 'плодородный:ins_sg_f', 0, 'плодородный', 'world:history/80'),
  ('ev:egypt_grows_grain', 'obj:ancient_egypt', 'sg', 'выращивать/вырастить', 'зерно:acc_sg', 0, NULL, 'world:history/80'),
  ('ev:egyptian_writing_develops', 'obj:ancient_egypt', 'sg', 'развивать/развить', 'письменность:acc_sg', 0, NULL, 'world:history/80'),
  ('ev:papyrus_is_made', 'obj:papyrus', 'sg', 'изготовлять/изготовить', '', 0, NULL, 'world:history/80'),
  ('ev:writing_on_papyrus', 'obj:papyrus', 'sg', 'использовать', 'для письмо:gen_sg', 0, NULL, 'world:history/80'),
  ('ev:paper_is_invented', 'obj:paper', 'sg', 'появляться/появиться', '', 0, NULL, 'world:history/80'),
  ('ev:books_become_cheaper', 'obj:book', 'pl', 'дешеветь/подешеветь', '', 0, 'дешёвый', 'world:history/80'),
  ('ev:knowledge_spreads_ancient', 'obj:knowledge', 'sg', 'распространяться/распространиться', '', 0, NULL, 'world:history/80'),
  ('ev:roman_aqueducts_built', 'obj:aqueduct', 'pl', 'строить/построить', '', 0, NULL, 'world:history/80'),
  ('ev:city_water_available', 'obj:city', 'sg', 'получать/получить', 'вода:acc_sg', 0, NULL, 'world:history/80'),
  ('ev:compass_guides_sailors', 'obj:compass', 'sg', 'помогать/помочь', 'мореплаватель:dat_pl', 0, NULL, 'world:history/80'),
  ('ev:sailors_go_farther', 'word:мореплаватель', 'pl', 'удаляться/удалиться', 'от берег:gen_sg', 0, NULL, 'world:history/80'),
  ('ev:great_wall_is_built', 'obj:great_wall', 'sg', 'строить/построить', '', 0, NULL, 'world:history/80'),
  ('ev:gunpowder_appears', 'obj:gunpowder', 'sg', 'появляться/появиться', '', 0, NULL, 'world:history/80'),
  ('ev:gunpowder_burns', 'obj:gunpowder', 'sg', 'гореть', '', 0, NULL, 'world:history/80'),
  ('ev:great_wall_protects_settlements', 'obj:great_wall', 'sg', 'защищать', '', 0, NULL, 'world:history/80'),
  ('ev:olympic_games_are_held', 'obj:olympic_games', 'pl', 'проходить/пройти', '', 0, NULL, 'world:history/80'),
  ('ev:athenian_democracy_develops', 'obj:democracy', 'sg', 'развиваться/развиться', '', 0, NULL, 'world:history/80'),
  ('ev:greek_philosophy_develops', 'obj:philosophy', 'sg', 'развиваться/развиться', '', 0, NULL, 'world:history/80'),
  ('ev:roman_engineering_develops', 'obj:ancient_rome', 'sg', 'развиваться/развиться', '', 0, NULL, 'world:history/80'),
  ('ev:colosseum_is_built', 'obj:colosseum', 'sg', 'строить/построить', '', 0, NULL, 'world:history/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:rivers_flood', 'ev:nile_leaves_silt', 1, 'world:history/80'),
  ('ev:nile_leaves_silt', 'ev:egyptian_soil_fertile', 2, 'world:history/80'),
  ('ev:egyptian_soil_fertile', 'ev:egypt_grows_grain', 3, 'world:history/80'),
  ('ev:egyptian_writing_develops', 'ev:papyrus_is_made', 4, 'world:history/80'),
  ('ev:papyrus_is_made', 'ev:writing_on_papyrus', 5, 'world:history/80'),
  ('ev:paper_is_invented', 'ev:books_become_cheaper', 6, 'world:history/80'),
  ('ev:books_become_cheaper', 'ev:knowledge_spreads_ancient', 7, 'world:history/80'),
  ('ev:knowledge_grows', 'ev:knowledge_spreads_ancient', 8, 'world:history/80'),
  ('ev:roman_aqueducts_built', 'ev:city_water_available', 10, 'world:history/80'),
  ('ev:compass_guides_sailors', 'ev:sailors_go_farther', 11, 'world:history/80'),
  ('ev:gunpowder_appears', 'ev:gunpowder_burns', 12, 'world:history/80'),
  ('ev:great_wall_is_built', 'ev:great_wall_protects_settlements', 13, 'world:history/80'),
  ('ev:olympic_games_are_held', 'ev:greek_philosophy_develops', 14, 'world:history/80'),
  ('ev:athenian_democracy_develops', 'ev:greek_philosophy_develops', 15, 'world:history/80'),
  ('ev:roman_aqueducts_built', 'ev:roman_engineering_develops', 16, 'world:history/80'),
  ('ev:roman_engineering_develops', 'ev:colosseum_is_built', 17, 'world:history/80'),
  ('ev:greek_philosophy_develops', 'ev:knowledge_spreads_ancient', 18, 'world:history/80');
