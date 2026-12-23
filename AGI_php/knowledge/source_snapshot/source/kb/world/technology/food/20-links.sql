-- Пищевое производство: связи понятий ветви — назначение продукции (used_for), происхождение продуктов
-- (made_from), место способов обработки среди видов обработки (is_a к obj:processing), характеристики
-- оборудования (has_quality), уточняющие факты о предприятиях, машинах, процессах и молочных продуктах, членство
-- в области для общих понятий пищи и сырья. Сами понятия созданы в 10-concepts.sql; здесь только связи и факты.
-- Метка строк — source = 'world:food/20'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники сведений: Большая российская энциклопедия, статьи «Пищевая промышленность», «Молочная
-- промышленность», «Хлебопечение», «Пастеризация», «Стерилизация», «Сепаратор», «Гомогенизация», «Сыр»,
-- «Кефир», «Творог», «Сливки»; учебник «Технология молока и молочных продуктов», разделы о механической и
-- тепловой обработке; учебник «Технология хлебопекарного производства», разделы о замесе, расстойке и выпечке.

DELETE FROM rita_relation WHERE source = 'world:food/20';
DELETE FROM rita_essence WHERE source = 'world:food/20';
DELETE FROM rita_domain_member WHERE source = 'world:food/20';
DELETE FROM rita_event WHERE source = 'world:food/20';
DELETE FROM rita_causal WHERE source = 'world:food/20';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:pasteurization', 'is_a', 'obj:processing', NULL, 2, 'kb', 'world:food/20', 'kb'),
  ('obj:sterilization', 'is_a', 'obj:processing', NULL, 2, 'kb', 'world:food/20', 'kb'),
  ('obj:fermentation', 'is_a', 'obj:processing', NULL, 2, 'kb', 'world:food/20', 'kb'),
  ('obj:separation', 'is_a', 'obj:processing', NULL, 2, 'kb', 'world:food/20', 'kb'),
  ('obj:homogenization', 'is_a', 'obj:processing', NULL, 2, 'kb', 'world:food/20', 'kb'),
  ('obj:proofing', 'is_a', 'obj:processing', NULL, 2, 'kb', 'world:food/20', 'kb'),
  ('obj:cheese', 'made_from', 'obj:salt', NULL, 2, 'kb', 'world:food/20', 'kb'),
  ('obj:cream', 'used_for', 'act:eat', NULL, 2, 'kb', 'world:food/20', 'kb'),
  ('obj:butter', 'used_for', 'act:eat', NULL, 2, 'kb', 'world:food/20', 'kb'),
  ('obj:kefir', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:food/20', 'kb'),
  ('obj:kefir', 'used_for', 'act:cook_food', NULL, 2, 'kb', 'world:food/20', 'kb'),
  ('obj:yogurt', 'used_for', 'act:cook_food', NULL, 2, 'kb', 'world:food/20', 'kb'),
  ('obj:cheese', 'used_for', 'act:cook_food', NULL, 2, 'kb', 'world:food/20', 'kb'),
  ('obj:cottage_cheese', 'used_for', 'act:cook_food', NULL, 2, 'kb', 'world:food/20', 'kb'),
  ('obj:tank', 'has_quality', 'obj:volume', NULL, 1, 'kb', 'world:food/20', 'kb'),
  ('obj:pasteurizer', 'has_quality', 'obj:temperature', NULL, 1, 'kb', 'world:food/20', 'kb'),
  ('obj:cooler', 'has_quality', 'obj:temperature', NULL, 1, 'kb', 'world:food/20', 'kb'),
  ('obj:baking_oven', 'has_quality', 'obj:temperature', NULL, 1, 'kb', 'world:food/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:food_industry', 3, 'fact', 'fact', '', 'Пищевая промышленность перерабатывает сельскохозяйственное сырьё и выпускает готовые продукты питания.', 'world:food/20'),
  ('obj:food_line', 3, 'fact', 'fact', '', 'Пищевая линия объединяет последовательные операции обработки, перемещения и упаковки продукта.', 'world:food/20'),
  ('obj:dairy_plant', 3, 'fact', 'fact', '', 'Молочный завод принимает молоко с ферм, проверяет его и перерабатывает в питьевое молоко, кисломолочные продукты, масло и сыр.', 'world:food/20'),
  ('obj:bakehouse', 3, 'fact', 'fact', '', 'Хлебозавод выпускает хлеб, батоны, булочки и другие хлебобулочные изделия.', 'world:food/20'),
  ('obj:mill', 3, 'fact', 'fact', '', 'Помол зерна на мельнице делят на этапы: зерно очищают, увлажняют и размалывают в муку.', 'world:food/20'),
  ('obj:separator', 3, 'fact', 'fact', '', 'Барабан сепаратора вращается с большой частотой, поэтому более плотные частицы отходят к стенке, а лёгкие собираются ближе к оси.', 'world:food/20'),
  ('obj:pasteurizer', 3, 'fact', 'fact', '', 'В пастеризаторе продукт проходит через теплообменник, где его нагревают, выдерживают и затем охлаждают.', 'world:food/20'),
  ('obj:homogenizer', 3, 'fact', 'fact', '', 'Гомогенизатор продавливает молоко через узкую щель при высоком давлении, поэтому капли жира становятся мельче.', 'world:food/20'),
  ('obj:cooler', 3, 'fact', 'fact', '', 'Охладитель отводит тепло через стенку, отделяющую продукт от холодной воды или хладагента.', 'world:food/20'),
  ('obj:tank', 3, 'fact', 'fact', '', 'Резервуары для молока снабжают мешалкой и моют без разборки.', 'world:food/20'),
  ('obj:pump', 3, 'fact', 'fact', '', 'Центробежный насос заставляет жидкость вращаться и за счёт этого перемещает её по трубе.', 'world:food/20'),
  ('obj:pipeline', 3, 'fact', 'fact', '', 'Пищевые трубопроводы делают разборными или моют на месте, чтобы внутри не оставалось загрязнений.', 'world:food/20'),
  ('obj:dough_mixer', 3, 'fact', 'fact', '', 'При замесе тестомес распределяет воду по муке и образует клейковину, от которой зависит структура теста.', 'world:food/20'),
  ('obj:baking_oven', 3, 'fact', 'fact', '', 'В печи тесто прогревается, влага испаряется, и на поверхности образуется румяная корочка.', 'world:food/20'),
  ('obj:packaging_machine', 3, 'fact', 'fact', '', 'Упаковка защищает продукт от загрязнения, влаги и кислорода и указывает срок хранения.', 'world:food/20'),
  ('obj:pasteurization', 3, 'fact', 'fact', '', 'При пастеризации гибнут болезнетворные микроорганизмы, но часть спор может остаться.', 'world:food/20'),
  ('obj:sterilization', 3, 'fact', 'fact', '', 'Стерилизацию проводят при более высокой температуре, чем пастеризацию, часто под давлением.', 'world:food/20'),
  ('obj:fermentation', 3, 'fact', 'fact', '', 'Ферментацию вызывают молочнокислые бактерии, дрожжи или ферменты.', 'world:food/20'),
  ('obj:separation', 3, 'fact', 'fact', '', 'При сепарировании более плотное обезжиренное молоко отходит к стенке барабана, а сливки собираются ближе к оси.', 'world:food/20'),
  ('obj:homogenization', 3, 'fact', 'fact', '', 'После гомогенизации капли жира не слипаются, поэтому сливки не отстаиваются на поверхности молока.', 'world:food/20'),
  ('obj:proofing', 3, 'fact', 'fact', '', 'Во время расстойки тесто увеличивается в объёме, потому что дрожжи выделяют углекислый газ.', 'world:food/20'),
  ('obj:cream', 3, 'fact', 'fact', '', 'Жирность сливок зависит от способа сепарирования и бывает разной.', 'world:food/20'),
  ('obj:kefir', 3, 'fact', 'fact', '', 'Кефирная закваска — это грибки, в которых вместе живут молочнокислые бактерии и дрожжи.', 'world:food/20'),
  ('obj:cottage_cheese', 3, 'fact', 'fact', '', 'При производстве творога молоко сквашивают, а затем отделяют сгусток от сыворотки.', 'world:food/20'),
  ('obj:cheese', 3, 'fact', 'fact', '', 'При созревании сыра белки и жиры распадаются, и у сыра появляются вкус и запах.', 'world:food/20'),
  ('obj:butter', 3, 'fact', 'fact', '', 'При сбивании сливок жировые капли соединяются, а пахта отделяется.', 'world:food/20'),
  ('obj:yogurt', 3, 'fact', 'fact', '', 'Для йогурта молоко сквашивают при тёплой температуре термофильными молочнокислыми бактериями.', 'world:food/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:food', 'world:food/20'),
  ('dom:technology.food', 'obj:bread', 'world:food/20'),
  ('dom:technology.food', 'obj:milk', 'world:food/20'),
  ('dom:technology.food', 'obj:flour', 'world:food/20');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:milk_pasteurized', 'obj:pasteurization', 'sg', 'нагревать/нагреть', 'молоко:acc_sg', 0, NULL, 'world:food/20'),
  ('ev:milk_cooled', 'obj:cooler', 'sg', 'охлаждать/охладить', 'молоко:acc_sg', 0, NULL, 'world:food/20'),
  ('ev:milk_homogenized', 'obj:homogenization', 'sg', 'гомогенизировать/гомогенизировать', 'молоко:acc_sg', 0, NULL, 'world:food/20'),
  ('ev:milk_separated', 'obj:separation', 'sg', 'отделять/отделить', 'сливки:acc_pl', 0, NULL, 'world:food/20'),
  ('ev:milk_fermented', 'obj:fermentation', 'sg', 'сквашивать/сквасить', 'молоко:acc_sg', 0, NULL, 'world:food/20');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:milk_pasteurized', 'ev:milk_cooled', 1, 'world:food/20'),
  ('ev:milk_pasteurized', 'ev:milk_homogenized', 2, 'world:food/20'),
  ('ev:milk_cooled', 'ev:milk_separated', 1, 'world:food/20'),
  ('ev:milk_separated', 'ev:milk_fermented', 1, 'world:food/20');
