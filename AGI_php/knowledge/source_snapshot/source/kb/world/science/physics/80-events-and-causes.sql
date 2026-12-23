-- Физика: события и причины — тепло, свет и простые механизмы. Нагревание ложки в горячем чае, подъём тёплого воздуха
-- и движение воздуха, остывание пара и капли на окне, выигрыш рычага в силе и проигрыш в расстоянии, сжатие пружины,
-- подъём груза блоком, раскол клином, загорание бумаги от линзы, разложение света призмой и радуга, плавление и
-- затвердевание меди, деление ядра и выделение энергии, появление излучения и измерение его дозиметром.
-- Метка строк — source = 'world:physics/80'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: А. В. Перышкин, «Физика. 7 класс»; А. В. Перышкин, «Физика. 8 класс»; А. В. Перышкин, «Физика. 9 класс»;
-- Большая российская энциклопедия, статьи «Теплопроводность», «Конвекция», «Рычаг», «Дисперсия света»,
-- «Радиоактивность», «Цепная ядерная реакция».

DELETE FROM rita_event WHERE source = 'world:physics/80';
DELETE FROM rita_causal WHERE source = 'world:physics/80';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:hot_tea_poured', 'word:кто-то', 'sg', 'наливать/налить', 'кипяток:acc_sg', 0, NULL, 'world:physics/80'),
  ('ev:spoon_heats', 'obj:spoon', 'sg', 'нагреваться', 'в чай:prep_sg', 0, 'горячий', 'world:physics/80'),
  ('ev:metal_conducts_heat', 'obj:metal', 'sg', 'проводить', 'теплота:acc_sg', 0, NULL, 'world:physics/80'),
  ('ev:warm_air_rises', 'obj:air', 'sg', 'подниматься', '', 0, NULL, 'world:physics/80'),
  ('ev:air_moves', 'obj:air', 'sg', 'двигаться', '', 0, NULL, 'world:physics/80'),
  ('ev:steam_cools', 'word:пар', 'sg', 'остывать', '', 0, NULL, 'world:physics/80'),
  ('ev:drops_on_window', 'word:капля', 'sg', 'появляться', 'на окно:prep_sg', 0, NULL, 'world:physics/80'),
  ('ev:lever_gains_force', 'obj:lever', 'sg', 'выигрывать', 'в сила:prep_sg', 0, NULL, 'world:physics/80'),
  ('ev:lever_loses_distance', 'obj:lever', 'sg', 'проигрывать', 'в расстояние:prep_sg', 0, NULL, 'world:physics/80'),
  ('ev:spring_compressed', 'obj:spring_mech', 'sg', 'сжиматься', '', 0, NULL, 'world:physics/80'),
  ('ev:spring_stores_energy', 'obj:spring_mech', 'sg', 'накапливать', 'энергия:acc_sg', 0, NULL, 'world:physics/80'),
  ('ev:rope_pulled', 'word:кто-то', 'sg', 'тянуть', 'верёвка:acc_sg', 0, NULL, 'world:physics/80'),
  ('ev:block_lifts_load', 'obj:pulley', 'sg', 'поднимать', 'груз:acc_sg', 0, NULL, 'world:physics/80'),
  ('ev:hammer_strikes_wedge', 'obj:hammer', 'sg', 'ударять', 'по клин:dat_sg', 0, NULL, 'world:physics/80'),
  ('ev:wedge_splits_wood', 'obj:wedge', 'sg', 'раскалывать', 'полено:acc_sg', 0, NULL, 'world:physics/80'),
  ('ev:paper_ignites', 'word:бумага', 'sg', 'загораться', '', 0, NULL, 'world:physics/80'),
  ('ev:spectrum_appears', 'obj:spectrum', 'sg', 'появляться', '', 0, NULL, 'world:physics/80'),
  ('ev:copper_heated', 'obj:copper', 'sg', 'нагреваться', '', 0, NULL, 'world:physics/80'),
  ('ev:copper_melts', 'obj:copper', 'sg', 'плавиться', '', 0, 'жидкий', 'world:physics/80'),
  ('ev:copper_cools', 'obj:copper', 'sg', 'остывать', '', 0, NULL, 'world:physics/80'),
  ('ev:copper_solidifies', 'obj:copper', 'sg', 'затвердевать', '', 0, 'твёрдый', 'world:physics/80'),
  ('ev:neutron_hits_nucleus', 'obj:neutron', 'sg', 'попадать/попасть', 'в ядро:acc_sg', 0, NULL, 'world:physics/80'),
  ('ev:atom_splits', 'obj:atom', 'sg', 'делиться', '', 0, NULL, 'world:physics/80'),
  ('ev:energy_releases', 'obj:energy', 'sg', 'выделяться', '', 0, NULL, 'world:physics/80'),
  ('ev:radiation_appears', 'obj:radiation', 'sg', 'появляться', '', 0, NULL, 'world:physics/80'),
  ('ev:dosimeter_measures', 'obj:dosimeter', 'sg', 'измерять', 'излучение:acc_sg', 0, NULL, 'world:physics/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:water_boils', 'ev:hot_tea_poured', 1, 'world:physics/80'),
  ('ev:hot_tea_poured', 'ev:spoon_heats', 1, 'world:physics/80'),
  ('ev:metal_conducts_heat', 'ev:spoon_heats', 2, 'world:physics/80'),
  ('ev:air_warms', 'ev:warm_air_rises', 1, 'world:physics/80'),
  ('ev:warm_air_rises', 'ev:air_moves', 1, 'world:physics/80'),
  ('ev:steam_rises', 'ev:steam_cools', 1, 'world:physics/80'),
  ('ev:steam_cools', 'ev:drops_on_window', 1, 'world:physics/80'),
  ('ev:lever_gains_force', 'ev:lever_loses_distance', 1, 'world:physics/80'),
  ('ev:spring_compressed', 'ev:spring_stores_energy', 1, 'world:physics/80'),
  ('ev:rope_pulled', 'ev:block_lifts_load', 1, 'world:physics/80'),
  ('ev:hammer_strikes_wedge', 'ev:wedge_splits_wood', 1, 'world:physics/80'),
  ('ev:lens_focuses_light', 'ev:paper_ignites', 1, 'world:physics/80'),
  ('ev:prism_splits_light', 'ev:spectrum_appears', 1, 'world:physics/80'),
  ('ev:prism_splits_light', 'ev:rainbow', 2, 'world:physics/80'),
  ('ev:light_refracts', 'ev:rainbow', 5, 'world:physics/80'),
  ('ev:fire_burns', 'ev:copper_heated', 1, 'world:physics/80'),
  ('ev:copper_heated', 'ev:copper_melts', 1, 'world:physics/80'),
  ('ev:copper_cools', 'ev:copper_solidifies', 1, 'world:physics/80'),
  ('ev:neutron_hits_nucleus', 'ev:atom_splits', 1, 'world:physics/80'),
  ('ev:atom_splits', 'ev:energy_releases', 1, 'world:physics/80'),
  ('ev:energy_releases', 'ev:water_boils', 1, 'world:physics/80'),
  ('ev:atom_splits', 'ev:radiation_appears', 2, 'world:physics/80'),
  ('ev:radiation_appears', 'ev:dosimeter_measures', 1, 'world:physics/80');
