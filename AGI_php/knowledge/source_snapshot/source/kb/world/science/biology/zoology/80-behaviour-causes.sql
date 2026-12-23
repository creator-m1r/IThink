-- Зоология: поведение животных и его причины — сезонные изменения, запасы, спячка, постройки, охота,
-- защита и забота о потомстве (source = 'world:zoology/80'). Метка строк — world:zoology/80.
-- События связаны причиной и следствием: осень и зима вызывают подготовку к холодам, постройки меняют место
-- обитания, охота и маскировка служат добыче корма и защите.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия (статьи «Белки», «Ежи», «Бобры», «Дятлы», «Зайцы», «Медведи»,
-- «Совы», «Пингвины», «Тюлени», «Осьминоги», «Крабы», «Морские звёзды»), учебник биологии, раздел о животных.

DELETE FROM rita_event WHERE source = 'world:zoology/80';
DELETE FROM rita_causal WHERE source = 'world:zoology/80';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:squirrel_stores_nuts', 'obj:squirrel', 'sg', 'запасать/запасти', 'орех:acc_pl', 0, NULL, 'world:zoology/80'),
  ('ev:squirrel_survives_winter', 'obj:squirrel', 'sg', 'переживать/пережить', 'зима:acc_sg', 0, NULL, 'world:zoology/80'),
  ('ev:squirrel_molts', 'obj:squirrel', 'sg', 'линять', '', 0, NULL, 'world:zoology/80'),
  ('ev:hedgehog_hibernates', 'obj:hedgehog', 'sg', 'впадать/впасть', 'в спячка:acc_sg', 0, NULL, 'world:zoology/80'),
  ('ev:fox_hunts', 'obj:fox', 'sg', 'охотиться', '', 0, NULL, 'world:zoology/80'),
  ('ev:hedgehog_curls', 'obj:hedgehog', 'sg', 'сворачиваться/свернуться', 'в клубок:acc_sg', 0, NULL, 'world:zoology/80'),
  ('ev:beaver_fells_tree', 'obj:beaver', 'sg', 'валить/повалить', 'дерево:acc_sg', 0, NULL, 'world:zoology/80'),
  ('ev:beaver_builds_dam', 'obj:beaver', 'sg', 'строить/построить', 'плотина:acc_sg', 0, NULL, 'world:zoology/80'),
  ('ev:river_floods', 'obj:river', 'sg', 'разливаться/разлиться', 'в пруд', 0, NULL, 'world:zoology/80'),
  ('ev:woodpecker_knocks', 'obj:woodpecker', 'sg', 'стучать/постучать', 'по ствол:dat_sg', 0, NULL, 'world:zoology/80'),
  ('ev:woodpecker_gets_larvae', 'obj:woodpecker', 'sg', 'доставать/достать', 'личинка:gen_pl', 0, NULL, 'world:zoology/80'),
  ('ev:flock_flies_south', 'obj:pack', 'sg', 'летать/полететь', 'на юг', 0, NULL, 'world:zoology/80'),
  ('ev:hare_changes_color', 'obj:rabbit', 'sg', 'менять/сменить', 'окраска:acc_sg', 0, NULL, 'world:zoology/80'),
  ('ev:hare_camouflages', 'obj:rabbit', 'sg', 'маскироваться', '', 0, NULL, 'world:zoology/80'),
  ('ev:bear_seeks_den', 'obj:bear', 'sg', 'искать/найти', 'берлога:acc_sg', 0, NULL, 'world:zoology/80'),
  ('ev:owl_hunts_night', 'obj:owl', 'sg', 'охотиться', 'ночью', 0, NULL, 'world:zoology/80'),
  ('ev:owl_catches_mouse', 'obj:owl', 'sg', 'ловить/поймать', 'мышь:acc_sg', 0, NULL, 'world:zoology/80'),
  ('ev:penguin_swims', 'obj:penguin', 'sg', 'плавать', '', 0, NULL, 'world:zoology/80'),
  ('ev:penguin_catches_fish', 'obj:penguin', 'sg', 'ловить/поймать', 'рыба:acc_sg', 0, NULL, 'world:zoology/80'),
  ('ev:seal_dives', 'obj:seal', 'sg', 'нырять/нырнуть', '', 0, NULL, 'world:zoology/80'),
  ('ev:seal_catches_fish', 'obj:seal', 'sg', 'ловить/поймать', 'рыба:acc_sg', 0, NULL, 'world:zoology/80'),
  ('ev:octopus_notices_predator', 'obj:octopus', 'sg', 'замечать/заметить', 'хищник:acc_sg', 0, NULL, 'world:zoology/80'),
  ('ev:octopus_releases_ink', 'obj:octopus', 'sg', 'выпускать/выпустить', 'чернила:acc_pl', 0, NULL, 'world:zoology/80'),
  ('ev:octopus_hides', 'obj:octopus', 'sg', 'прятаться/спрятаться', '', 0, NULL, 'world:zoology/80'),
  ('ev:crab_grows', 'obj:crab', 'sg', 'расти', '', 0, NULL, 'world:zoology/80'),
  ('ev:crab_molts', 'obj:crab', 'sg', 'линять', '', 0, NULL, 'world:zoology/80'),
  ('ev:starfish_loses_ray', 'obj:starfish', 'sg', 'терять/потерять', 'луч:acc_sg', 0, NULL, 'world:zoology/80'),
  ('ev:starfish_regrows_ray', 'obj:starfish', 'sg', 'отращивать/отрастить', 'луч:acc_sg', 0, NULL, 'world:zoology/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:autumn_comes', 'ev:squirrel_stores_nuts', 5, 'world:zoology/80'),
  ('ev:squirrel_stores_nuts', 'ev:squirrel_survives_winter', 1, 'world:zoology/80'),
  ('ev:spring_comes', 'ev:squirrel_molts', 5, 'world:zoology/80'),
  ('ev:winter_comes', 'ev:hedgehog_hibernates', 5, 'world:zoology/80'),
  ('ev:fox_hunts', 'ev:hedgehog_curls', 1, 'world:zoology/80'),
  ('ev:beaver_fells_tree', 'ev:beaver_builds_dam', 1, 'world:zoology/80'),
  ('ev:beaver_builds_dam', 'ev:river_floods', 1, 'world:zoology/80'),
  ('ev:woodpecker_knocks', 'ev:woodpecker_gets_larvae', 1, 'world:zoology/80'),
  ('ev:autumn_comes', 'ev:flock_flies_south', 6, 'world:zoology/80'),
  ('ev:flock_flies_south', 'ev:birds_fly_south', 3, 'world:zoology/80'),
  ('ev:winter_comes', 'ev:hare_changes_color', 6, 'world:zoology/80'),
  ('ev:hare_changes_color', 'ev:hare_camouflages', 1, 'world:zoology/80'),
  ('ev:autumn_comes', 'ev:bear_seeks_den', 7, 'world:zoology/80'),
  ('ev:night_comes', 'ev:owl_hunts_night', 5, 'world:zoology/80'),
  ('ev:owl_hunts_night', 'ev:owl_catches_mouse', 1, 'world:zoology/80'),
  ('ev:penguin_swims', 'ev:penguin_catches_fish', 1, 'world:zoology/80'),
  ('ev:seal_dives', 'ev:seal_catches_fish', 1, 'world:zoology/80'),
  ('ev:octopus_notices_predator', 'ev:octopus_releases_ink', 1, 'world:zoology/80'),
  ('ev:octopus_releases_ink', 'ev:octopus_hides', 1, 'world:zoology/80'),
  ('ev:crab_grows', 'ev:crab_molts', 1, 'world:zoology/80'),
  ('ev:starfish_loses_ray', 'ev:starfish_regrows_ray', 1, 'world:zoology/80'),
  ('ev:fox_hunts', 'ev:rabbits_run_away', 3, 'world:zoology/80');
