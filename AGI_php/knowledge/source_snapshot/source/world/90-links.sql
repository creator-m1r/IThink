-- Рита: стыки родословной между ветвями дерева — их пишет руководитель конвейера при слиянии (Rita/docs/24, раздел 3).
-- Вселенная (физика) → жизнь (биология) → человек → история людей → техника: одна цепочка от Большого взрыва до изделия.

DELETE FROM rita_causal WHERE source = 'world:links';

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:earth_forms', 'ev:life_appears', 1, 'world:links'),
  ('ev:humans_appear', 'ev:stone_tools_made', 1, 'world:links'),
  ('ev:iron_smelting', 'ev:ore_mined', 1, 'world:links'),
  -- Люди овладели огнём, потом медью и бронзой, и только потом железом: основная линия родословной металла.
  ('ev:humans_appear', 'ev:fire_tamed', 1, 'world:links'),
  ('ev:bronze_smelting', 'ev:iron_smelting', 1, 'world:links'),
  ('ev:industrial_revolution_begins', 'ev:steel_rolled', 2, 'world:links');
