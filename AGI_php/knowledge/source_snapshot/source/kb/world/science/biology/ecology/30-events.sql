-- Экология, задача 3: события и причины — загрязнение воды отходами и гибель рыбы, переработка бумаги и сохранение леса,
-- посадка деревьев и чистый воздух, выхлопные газы и выбросы углекислого газа, компост и плодородие почвы, раздельный
-- сбор и меньше отходов, рост свалок, закисление почвы кислотными дождями, разрушение озонового слоя, смыв почвы после
-- вырубки, очистка воды и возвращение рыбы. Часть событий уже создана в 20-people-nature.sql; здесь новые события и
-- связи причин с ними и с событиями картины мира.
-- Метка строк — source = 'world:ecology/30'.
-- Источники: Большая российская энциклопедия, статьи «Загрязнение окружающей среды», «Переработка отходов»,
-- «Парниковый эффект», «Озоновый слой», «Кислотные дожди», «Биоразнообразие», «Круговорот веществ», «Почва»,
-- «Лесовосстановление»; учебник биологии для 9 класса, разделы об экологии и охране природы.

DELETE FROM rita_event WHERE source = 'world:ecology/30';
DELETE FROM rita_causal WHERE source = 'world:ecology/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:eco_freon_emitted', 'word:фреон', 'pl', 'попадать/попасть', 'в атмосфера:acc_sg', 0, NULL, 'world:ecology/30'),
  ('ev:eco_ozone_destroyed', 'word:фреон', 'pl', 'разрушать/разрушить', 'озоновый:acc_sg_m слой:acc_sg', 0, NULL, 'world:ecology/30'),
  ('ev:eco_uv_reaches', 'word:ультрафиолет', 'sg', 'проникать/проникнуть', 'к земля:dat_sg', 0, NULL, 'world:ecology/30'),
  ('ev:eco_waste_in_river', 'word:мусор', 'sg', 'попадать/попасть', 'в река:acc_sg', 0, NULL, 'world:ecology/30'),
  ('ev:eco_fish_dies', 'obj:fish', 'pl', 'гибнуть/погибнуть', '', 0, NULL, 'world:ecology/30'),
  ('ev:eco_paper_recycled', 'word:бумага', 'sg', 'перерабатываться/переработаться', '', 0, NULL, 'world:ecology/30'),
  ('ev:eco_less_forest_cut', 'obj:human', 'pl', 'вырубать/вырубить', 'меньше лес:gen_sg', 0, NULL, 'world:ecology/30'),
  ('ev:eco_forest_saved', 'obj:forest', 'sg', 'сохраняться/сохраниться', '', 0, NULL, 'world:ecology/30'),
  ('ev:eco_air_clean', 'obj:air', 'sg', 'становиться/стать', 'чистый:ins_sg_m', 0, 'чистый', 'world:ecology/30'),
  ('ev:eco_car_exhaust', 'obj:car', 'sg', 'выбрасывать/выбросить', 'дым:acc_sg', 0, NULL, 'world:ecology/30'),
  ('ev:eco_co2_emitted', 'obj:factory', 'sg', 'выделять/выделить', 'углекислый:acc_sg_m газ:acc_sg', 0, NULL, 'world:ecology/30'),
  ('ev:eco_soil_fertile', 'obj:soil', 'sg', 'становиться/стать', 'плодородный:ins_sg_f', 0, 'плодородный', 'world:ecology/30'),
  ('ev:eco_waste_reduces', 'obj:waste', 'sg', 'уменьшаться/уменьшиться', '', 0, NULL, 'world:ecology/30'),
  ('ev:eco_landfill_grows', 'word:свалка', 'sg', 'расти', '', 0, NULL, 'world:ecology/30'),
  ('ev:eco_soil_acidifies', 'obj:soil', 'sg', 'становиться/стать', 'кислый:ins_sg_f', 0, 'кислый', 'world:ecology/30'),
  ('ev:eco_soil_erodes', 'obj:soil', 'sg', 'смываться/смыться', '', 0, NULL, 'world:ecology/30'),
  ('ev:eco_fish_return', 'obj:fish', 'pl', 'возвращаться/вернуться', 'в река:acc_sg', 0, NULL, 'world:ecology/30'),
  ('ev:eco_biodiversity_grows', 'obj:biodiversity', 'sg', 'увеличиваться/увеличиться', '', 0, NULL, 'world:ecology/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:eco_freon_emitted', 'ev:eco_ozone_destroyed', 1, 'world:ecology/30'),
  ('ev:eco_ozone_destroyed', 'ev:eco_uv_reaches', 1, 'world:ecology/30'),
  ('ev:eco_waste_in_river', 'ev:eco_fish_dies', 1, 'world:ecology/30'),
  ('ev:eco_fish_dies', 'ev:eco_biodiversity_falls', 2, 'world:ecology/30'),
  ('ev:eco_paper_recycled', 'ev:eco_less_forest_cut', 1, 'world:ecology/30'),
  ('ev:eco_less_forest_cut', 'ev:eco_forest_saved', 1, 'world:ecology/30'),
  ('ev:eco_trees_planted', 'ev:eco_air_clean', 1, 'world:ecology/30'),
  ('ev:eco_car_exhaust', 'ev:eco_air_dirty', 2, 'world:ecology/30'),
  ('ev:eco_co2_emitted', 'ev:eco_greenhouse_worsens', 2, 'world:ecology/30'),
  ('ev:eco_compost_forms', 'ev:eco_soil_fertile', 1, 'world:ecology/30'),
  ('ev:eco_soil_fertile', 'ev:plants_grow', 3, 'world:ecology/30'),
  ('ev:eco_waste_sorted', 'ev:eco_waste_reduces', 2, 'world:ecology/30'),
  ('ev:eco_waste_accumulates', 'ev:eco_landfill_grows', 1, 'world:ecology/30'),
  ('ev:eco_landfill_grows', 'ev:eco_soil_dirty', 2, 'world:ecology/30'),
  ('ev:eco_acid_rain_falls', 'ev:eco_soil_acidifies', 2, 'world:ecology/30'),
  ('ev:eco_soil_acidifies', 'ev:plants_die', 3, 'world:ecology/30'),
  ('ev:eco_forest_cut', 'ev:eco_soil_erodes', 2, 'world:ecology/30'),
  ('ev:eco_soil_erodes', 'ev:plants_die', 4, 'world:ecology/30'),
  ('ev:eco_water_clean', 'ev:eco_fish_return', 1, 'world:ecology/30'),
  ('ev:eco_fish_return', 'ev:eco_biodiversity_grows', 1, 'world:ecology/30');
