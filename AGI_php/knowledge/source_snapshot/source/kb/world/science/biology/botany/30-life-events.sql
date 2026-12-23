-- Ботаника: жизнь растения и её причины — набухание и прорастание семени, появление ростка и разворот листьев,
-- фотосинтез листа на свету, цветение и опыление, завязывание и созревание плодов, созревание и уборка
-- зерна, помол зерна в муку, рассеивание семян, увядание цветка и растения без воды, сбрасывание листьев деревом.
-- Метка строк — source = 'world:botany/30'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия, статьи «Прорастание семян», «Фотосинтез», «Опыление», «Плод»,
-- «Зерновые культуры»; учебник биологии для 5–6 класса, разделы о жизни растений; учебник биологии для 6 класса,
-- раздел о семени и его прорастании.
-- Связи описывают возможные процессы, а не достаточные условия: прорастанию также нужны кислород, тепло и покой
-- семени; опыление не всегда ведёт к оплодотворению, а сроки цветения и созревания зависят от вида и погоды.
-- События прорастания, опыления и увядания уже записаны в ветви биологии (world:biology/30); здесь они используются
-- как звенья причинной цепи, а не создаются заново.

DELETE FROM rita_event WHERE source = 'world:botany/30';
DELETE FROM rita_causal WHERE source = 'world:botany/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:seed_swells', 'obj:seed', 'sg', 'набухать/набухнуть', '', 0, NULL, 'world:botany/30'),
  ('ev:sprout_appears', 'word:росток', 'sg', 'появляться/появиться', '', 1, NULL, 'world:botany/30'),
  ('ev:leaf_unfolds', 'obj:leaf', 'pl', 'разворачиваться/развернуться', '', 0, NULL, 'world:botany/30'),
  ('ev:leaf_makes_food', 'obj:leaf', 'sg', 'осуществлять/осуществить', 'фотосинтез:acc_sg', 0, NULL, 'world:botany/30'),
  ('ev:seedling_grows', 'word:росток', 'sg', 'расти', '', 0, NULL, 'world:botany/30'),
  ('ev:flower_blooms', 'obj:flower', 'sg', 'распускаться/распуститься', '', 0, NULL, 'world:botany/30'),
  ('ev:fruit_sets', 'obj:fruit', 'pl', 'завязываться/завязаться', '', 0, NULL, 'world:botany/30'),
  ('ev:grain_ripens', 'word:зерно', 'sg', 'созревать/созреть', '', 0, NULL, 'world:botany/30'),
  ('ev:grain_harvested', 'word:кто-то', 'sg', 'убирать/убрать', 'зерно:acc_sg', 0, NULL, 'world:botany/30'),
  ('ev:grain_ground', 'word:кто-то', 'sg', 'молоть/смолоть', 'зерно:acc_sg', 0, NULL, 'world:botany/30'),
  ('ev:flour_appears', 'obj:flour', 'sg', 'появляться/появиться', '', 0, NULL, 'world:botany/30'),
  ('ev:seed_falls', 'obj:seed', 'pl', 'падать', 'на земля:acc_sg', 0, NULL, 'world:botany/30'),
  ('ev:flower_fades', 'obj:flower', 'sg', 'увядать/увянуть', '', 0, NULL, 'world:botany/30'),
  ('ev:plant_withers', 'obj:plant', 'pl', 'вянуть/завянуть', '', 0, 'увядший', 'world:botany/30'),
  ('ev:plant_dies', 'obj:plant', 'pl', 'погибать/погибнуть', '', 0, NULL, 'world:botany/30'),
  ('ev:tree_sheds_leaves', 'obj:tree', 'pl', 'сбрасывать/сбросить', 'лист:acc_pl', 0, NULL, 'world:botany/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:seed_gets_water', 'ev:seed_swells', 1, 'world:botany/30'),
  ('ev:seed_swells', 'ev:sprout_appears', 1, 'world:botany/30'),
  ('ev:seed_sprouts', 'ev:sprout_appears', 2, 'world:botany/30'),
  ('ev:sprout_appears', 'ev:leaf_unfolds', 1, 'world:botany/30'),
  ('ev:sun_shines', 'ev:leaf_makes_food', 2, 'world:botany/30'),
  ('ev:leaf_makes_food', 'ev:plants_grow', 1, 'world:botany/30'),
  ('ev:sprout_appears', 'ev:seedling_grows', 2, 'world:botany/30'),
  ('ev:seedling_grows', 'ev:plants_grow', 2, 'world:botany/30'),
  ('ev:spring_comes', 'ev:flower_blooms', 1, 'world:botany/30'),
  ('ev:flower_blooms', 'ev:bee_visits_flower', 1, 'world:botany/30'),
  ('ev:flower_pollinated', 'ev:fruit_sets', 1, 'world:botany/30'),
  ('ev:fruit_sets', 'ev:fruits_ripen', 1, 'world:botany/30'),
  ('ev:summer_comes', 'ev:grain_ripens', 1, 'world:botany/30'),
  ('ev:grain_ripens', 'ev:grain_harvested', 1, 'world:botany/30'),
  ('ev:grain_harvested', 'ev:grain_ground', 1, 'world:botany/30'),
  ('ev:grain_ground', 'ev:flour_appears', 1, 'world:botany/30'),
  ('ev:flour_appears', 'ev:dough_mixed', 1, 'world:botany/30'),
  ('ev:fruits_ripen', 'ev:seed_falls', 1, 'world:botany/30'),
  ('ev:seed_falls', 'ev:seed_gets_water', 1, 'world:botany/30'),
  ('ev:autumn_comes', 'ev:flower_fades', 1, 'world:botany/30'),
  ('ev:plant_lacks_water', 'ev:plant_withers', 1, 'world:botany/30'),
  ('ev:plant_withers', 'ev:plant_dies', 1, 'world:botany/30'),
  ('ev:leaves_yellow', 'ev:tree_sheds_leaves', 1, 'world:botany/30'),
  ('ev:tree_sheds_leaves', 'ev:leaves_fall', 1, 'world:botany/30');
