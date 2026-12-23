-- Быт: кулинария — события питания и их причины. Хранение продукта в тепле и скисание молока, долгое хранение мёда,
-- варка гречки и набухание крупы, варка риса, мяса и овощей до мягкости, растворение сахара и сладкий компот,
-- черствение хлеба, энергия из еды, сохранение продуктов солью.
-- Понятия продуктов, пищевых веществ и сроков созданы в 10-, 40- и 60-файлах ветви: здесь только события и связи,
-- без повторного создания понятий. Метка строк — source = 'world:cooking/80'. Договор — Rita/docs/24-WORLD-DOMAINS.md,
-- раздел 7. Источники сведений: Большая российская энциклопедия, статьи «Крупа», «Рис», «Мясо», «Мёд», «Хлеб»,
-- «Поваренная соль», «Питание»; учебник «Технология», раздел «Кулинария»; учебник биологии,
-- 8 класс, раздел «Питание и пищеварение».

DELETE FROM rita_event WHERE source = 'world:cooking/80';
DELETE FROM rita_causal WHERE source = 'world:cooking/80';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:cooking_food_kept_warm80', 'word:кто-то', 'sg', 'хранить', 'продукт:acc_sg в тепло:prep_sg', 0, NULL, 'world:cooking/80'),
  ('ev:cooking_honey_keeps80', 'obj:honey', 'sg', 'оставаться/остаться', '', 0, 'свежий', 'world:cooking/80'),
  ('ev:cooking_honey_stored_long80', 'obj:honey', 'sg', 'храниться', 'долго', 0, NULL, 'world:cooking/80'),
  ('ev:cooking_buckwheat_boils80', 'obj:buckwheat', 'sg', 'вариться/свариться', 'в вода:prep_sg', 0, NULL, 'world:cooking/80'),
  ('ev:cooking_grain_swells80', 'obj:grain_product', 'sg', 'набухать/набухнуть', '', 0, NULL, 'world:cooking/80'),
  ('ev:cooking_rice_boils80', 'obj:rice', 'sg', 'вариться/свариться', 'в вода:prep_sg', 0, NULL, 'world:cooking/80'),
  ('ev:cooking_rice_softens80', 'obj:rice', 'sg', 'становиться/стать', 'мягкий:ins_sg_m', 0, 'мягкий', 'world:cooking/80'),
  ('ev:cooking_sugar_added80', 'word:кто-то', 'sg', 'добавлять/добавить', 'сахар:acc_sg в компот:acc_sg', 0, NULL, 'world:cooking/80'),
  ('ev:cooking_sugar_dissolves80', 'obj:sugar', 'sg', 'растворяться/раствориться', 'в вода:prep_sg', 0, NULL, 'world:cooking/80'),
  ('ev:cooking_compote_sweet80', 'obj:compote', 'sg', 'становиться/стать', 'сладкий:ins_sg_m', 0, 'сладкий', 'world:cooking/80'),
  ('ev:cooking_bread_dries80', 'obj:bread', 'sg', 'сохнуть/высохнуть', 'на воздух:prep_sg', 0, NULL, 'world:cooking/80'),
  ('ev:cooking_bread_stales80', 'obj:bread', 'sg', 'черстветь/зачерстветь', '', 0, 'чёрствый', 'world:cooking/80'),
  ('ev:cooking_meat_boils80', 'obj:meat', 'sg', 'вариться/свариться', 'в вода:prep_sg', 0, NULL, 'world:cooking/80'),
  ('ev:cooking_meat_softens80', 'obj:meat', 'sg', 'становиться/стать', 'мягкий:ins_sg_n', 0, 'мягкий', 'world:cooking/80'),
  ('ev:cooking_vegetable_boils80', 'obj:vegetable', 'sg', 'вариться/свариться', 'в вода:prep_sg', 0, NULL, 'world:cooking/80'),
  ('ev:cooking_vegetable_softens80', 'obj:vegetable', 'sg', 'становиться/стать', 'мягкий:ins_sg_m', 0, 'мягкий', 'world:cooking/80'),
  ('ev:cooking_food_gives_energy80', 'obj:food_product', 'sg', 'давать/дать', 'энергия:acc_sg', 0, NULL, 'world:cooking/80'),
  ('ev:cooking_salt_preserves80', 'obj:table_salt', 'sg', 'сохранять/сохранить', 'продукт:acc_sg', 0, NULL, 'world:cooking/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:cooking_food_kept_warm80', 'ev:milk_sours', 1, 'world:cooking/80'),
  ('ev:cooking_honey_keeps80', 'ev:cooking_honey_stored_long80', 1, 'world:cooking/80'),
  ('ev:water_boils', 'ev:cooking_buckwheat_boils80', 5, 'world:cooking/80'),
  ('ev:cooking_buckwheat_boils80', 'ev:cooking_grain_swells80', 1, 'world:cooking/80'),
  ('ev:cooking_grain_swells80', 'ev:cooking_porridge_thickens30', 2, 'world:cooking/80'),
  ('ev:water_boils', 'ev:cooking_rice_boils80', 6, 'world:cooking/80'),
  ('ev:cooking_rice_boils80', 'ev:cooking_rice_softens80', 1, 'world:cooking/80'),
  ('ev:cooking_sugar_added80', 'ev:cooking_sugar_dissolves80', 1, 'world:cooking/80'),
  ('ev:cooking_sugar_dissolves80', 'ev:cooking_compote_sweet80', 1, 'world:cooking/80'),
  ('ev:cooking_bread_dries80', 'ev:cooking_bread_stales80', 1, 'world:cooking/80'),
  ('ev:water_boils', 'ev:cooking_meat_boils80', 7, 'world:cooking/80'),
  ('ev:cooking_meat_boils80', 'ev:cooking_meat_softens80', 1, 'world:cooking/80'),
  ('ev:water_boils', 'ev:cooking_vegetable_boils80', 8, 'world:cooking/80'),
  ('ev:cooking_vegetable_boils80', 'ev:cooking_vegetable_softens80', 1, 'world:cooking/80'),
  ('ev:human_eats', 'ev:cooking_food_gives_energy80', 2, 'world:cooking/80'),
  ('ev:cooking_food_gives_energy80', 'ev:body_energy', 5, 'world:cooking/80'),
  ('ev:cooking_salt_preserves80', 'ev:food_bacteria_slow', 3, 'world:cooking/80');
