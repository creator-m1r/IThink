-- Быт: связи понятий области и факты — из чего сделаны вещи, из чего состоит еда, что у чего есть.
-- Метка строк — source = 'world:everyday/20'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Понятия уже заведены в 10-concepts.sql (одно понятие — один владелец), здесь только связи, факты и членство.
-- Исполнитель дорожки «Быт», задача 2.

DELETE FROM rita_relation WHERE source = 'world:everyday/20';
DELETE FROM rita_essence WHERE source = 'world:everyday/20';
DELETE FROM rita_domain_member WHERE source = 'world:everyday/20';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:clothing', 'made_of', 'obj:fabric', NULL, 1, 'kb', 'world:everyday/20', 'kb'),
  ('obj:jacket', 'made_from', 'obj:wool', NULL, 1, 'kb', 'world:everyday/20', 'kb'),
  ('obj:hat', 'made_from', 'obj:wool', NULL, 1, 'kb', 'world:everyday/20', 'kb'),
  ('obj:shirt', 'made_from', 'obj:cotton', NULL, 1, 'kb', 'world:everyday/20', 'kb'),
  ('obj:fabric', 'made_from', 'obj:cotton', NULL, 1, 'kb', 'world:everyday/20', 'kb'),
  ('obj:fabric', 'made_from', 'obj:wool', NULL, 2, 'kb', 'world:everyday/20', 'kb'),
  ('obj:footwear', 'made_of', 'obj:fabric', NULL, 1, 'kb', 'world:everyday/20', 'kb'),
  ('obj:spoon', 'made_of', 'obj:wood', NULL, 2, 'kb', 'world:everyday/20', 'kb'),
  ('obj:breakfast', 'made_from', 'obj:bread', NULL, 1, 'kb', 'world:everyday/20', 'kb'),
  ('obj:breakfast', 'made_from', 'obj:milk', NULL, 2, 'kb', 'world:everyday/20', 'kb'),
  ('obj:lunch', 'made_from', 'obj:soup', NULL, 1, 'kb', 'world:everyday/20', 'kb'),
  ('obj:lunch', 'made_from', 'obj:bread', NULL, 2, 'kb', 'world:everyday/20', 'kb'),
  ('obj:dinner', 'made_from', 'obj:soup', NULL, 1, 'kb', 'world:everyday/20', 'kb'),
  ('obj:dinner', 'made_from', 'obj:bread', NULL, 2, 'kb', 'world:everyday/20', 'kb'),
  ('obj:shop', 'has_part', 'obj:door', 1, 1, 'kb', 'world:everyday/20', 'kb'),
  ('obj:washer', 'has_part', 'obj:door', 1, 1, 'kb', 'world:everyday/20', 'kb'),
  ('obj:clothes_iron', 'has_part', 'obj:handle', 1, 1, 'kb', 'world:everyday/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:household', 3, 'fact', 'fact', '', 'Главные домашние дела — приготовление еды, мытьё посуды, стирка, уборка и покупки продуктов.', 'world:everyday/20'),
  ('obj:clothing', 3, 'fact', 'fact', '', 'Одежда бывает нижней и верхней: верхнюю надевают поверх остальной, чтобы защититься от холода и непогоды.', 'world:everyday/20'),
  ('obj:footwear', 3, 'fact', 'fact', '', 'Обувь подбирают по погоде: в дождь нужны непромокаемые сапоги, а в жару удобны лёгкие сандалии.', 'world:everyday/20'),
  ('obj:jacket', 2, 'fact', 'fact', '', 'Куртку надевают поверх другой одежды, поэтому она должна быть достаточно свободной.', 'world:everyday/20'),
  ('obj:hat', 2, 'fact', 'fact', '', 'Шапку надевают в холодную погоду, чтобы сохранить тепло головы.', 'world:everyday/20'),
  ('obj:shirt', 2, 'fact', 'fact', '', 'Рубашку носят навыпуск или заправляют в брюки; воротник и манжеты придают ей опрятный вид.', 'world:everyday/20'),
  ('obj:fabric', 3, 'fact', 'fact', '', 'Ткань ткут на станке из нитей, а нити прядут из волокон.', 'world:everyday/20'),
  ('obj:cotton', 3, 'fact', 'fact', '', 'Хлопковую ткань получают из волокон, которые растут на семенах хлопчатника.', 'world:everyday/20'),
  ('obj:wool', 3, 'fact', 'fact', '', 'Из шерстяной пряжи вяжут шапки и свитеры, а из шерстяной ткани шьют тёплую одежду.', 'world:everyday/20'),
  ('obj:plate', 3, 'fact', 'fact', '', 'На тарелку кладут порцию еды, а после еды её моют.', 'world:everyday/20'),
  ('obj:spoon', 3, 'fact', 'fact', '', 'Ложкой едят суп и кашу, а ещё размешивают ею сахар в чае.', 'world:everyday/20'),
  ('obj:fork', 3, 'fact', 'fact', '', 'Вилкой берут куски мяса, рыбы и овощей.', 'world:everyday/20'),
  ('obj:pot', 3, 'fact', 'fact', '', 'В кастрюле варят суп, кашу и макароны, а крышка удерживает тепло и не даёт воде выкипать.', 'world:everyday/20'),
  ('obj:pan', 3, 'fact', 'fact', '', 'На сковороде жарят мясо, рыбу, овощи и яйца.', 'world:everyday/20'),
  ('obj:fridge', 3, 'fact', 'fact', '', 'В холодильнике продукты дольше остаются свежими, потому что холод замедляет рост микробов.', 'world:everyday/20'),
  ('obj:stove', 3, 'fact', 'fact', '', 'На плите посуду ставят на нагревательную поверхность, чтобы сварить или пожарить еду.', 'world:everyday/20'),
  ('obj:washer', 3, 'fact', 'fact', '', 'В стиральную машину кладут бельё и моющее средство, а машина сама набирает воду и полощет бельё.', 'world:everyday/20'),
  ('obj:vacuum_cleaner', 3, 'fact', 'fact', '', 'Пылесосом убирают пыль с пола, ковров и мягкой мебели.', 'world:everyday/20'),
  ('obj:clothes_iron', 3, 'fact', 'fact', '', 'Утюгом разглаживают одежду после стирки; пар помогает расправить складки ткани.', 'world:everyday/20'),
  ('obj:soap', 3, 'fact', 'fact', '', 'Мыло смывает с кожи грязь и жир, а вместе с ними уходят многие микробы.', 'world:everyday/20'),
  ('obj:toothbrush', 3, 'fact', 'fact', '', 'Зубной щёткой удаляют с зубов остатки пищи и налёт.', 'world:everyday/20'),
  ('obj:shop', 3, 'fact', 'fact', '', 'В магазине покупатель выбирает товар, платит за него и получает покупку.', 'world:everyday/20'),
  ('obj:recipe', 3, 'fact', 'fact', '', 'Рецепт записывают, чтобы блюдо можно было приготовить снова так же, как в прошлый раз.', 'world:everyday/20'),
  ('obj:breakfast', 3, 'fact', 'fact', '', 'Завтрак отделяет ночной сон от дневных дел и даёт организму энергию на утро.', 'world:everyday/20'),
  ('obj:lunch', 3, 'fact', 'fact', '', 'Обед обычно включает горячее блюдо и хлеб.', 'world:everyday/20'),
  ('obj:dinner', 3, 'fact', 'fact', '', 'Ужин устраивают вечером, после рабочего дня или учёбы.', 'world:everyday/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:everyday', 'obj:food', 'world:everyday/20'),
  ('dom:everyday', 'obj:dish', 'world:everyday/20'),
  ('dom:everyday', 'obj:drink', 'world:everyday/20'),
  ('dom:everyday', 'obj:bread', 'world:everyday/20'),
  ('dom:everyday', 'obj:soup', 'world:everyday/20'),
  ('dom:everyday', 'obj:tea', 'world:everyday/20'),
  ('dom:everyday', 'obj:milk', 'world:everyday/20'),
  ('dom:everyday', 'obj:flour', 'world:everyday/20'),
  ('dom:everyday', 'obj:water', 'world:everyday/20'),
  ('dom:everyday', 'obj:kitchen', 'world:everyday/20');
