-- Быт: кулинария — связи продуктов и питания. Пищевая ценность, порция, перекус, режим питания и этикетка
-- продукта; состав продуктов, свойства и связи с уже заведёнными понятиями.
-- Понятия белков, жиров, углеводов, витаминов и минеральных веществ созданы другими ветвями (химия, медицина):
-- здесь только состав, свойства, различие родов и членство в области, без повторного создания.
-- Метка строк — source = 'world:cooking/70'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники сведений: Большая российская энциклопедия, статьи «Пищевая ценность», «Питание», «Белки», «Жиры»,
-- «Углеводы», «Витамины», «Минеральные вещества», «Молоко», «Мясо», «Рыба», «Яйцо», «Мёд», «Хлеб»; учебник
-- биологии, 8 класс, раздел «Питание и пищеварение»; учебник «Технология», раздел «Кулинария».

DELETE FROM rita_concept WHERE source = 'world:cooking/70';
DELETE FROM rita_relation WHERE source = 'world:cooking/70';
DELETE FROM rita_essence WHERE source = 'world:cooking/70';
DELETE FROM rita_domain_member WHERE source = 'world:cooking/70';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:nutritional_value', 'object', 'ценность', 'пищевой', '', 'f', 'kb', 'world:cooking/70', 'kb', NULL),
  ('obj:portion', 'object', 'порция', '', '', 'f', 'kb', 'world:cooking/70', 'kb', NULL),
  ('obj:snack', 'object', 'перекус', '', '', 'm', 'kb', 'world:cooking/70', 'kb', NULL),
  ('obj:meal_schedule', 'object', 'режим', '', 'питание:gen_sg', 'm', 'kb', 'world:cooking/70', 'kb', NULL),
  ('obj:food_label', 'object', 'этикетка', '', 'продукт:gen_sg', 'f', 'kb', 'world:cooking/70', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:nutritional_value', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:cooking/70', 'kb'),
  ('obj:portion', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:cooking/70', 'kb'),
  ('obj:snack', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:cooking/70', 'kb'),
  ('obj:meal_schedule', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:cooking/70', 'kb'),
  ('obj:food_label', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:cooking/70', 'kb'),
  ('obj:protein', 'disjoint', 'obj:fat', NULL, 1, 'kb', 'world:cooking/70', 'kb'),
  ('obj:protein', 'disjoint', 'obj:carbohydrate', NULL, 2, 'kb', 'world:cooking/70', 'kb'),
  ('obj:fat', 'disjoint', 'obj:carbohydrate', NULL, 1, 'kb', 'world:cooking/70', 'kb'),
  ('obj:meat', 'has_part', 'obj:protein', NULL, 1, 'kb', 'world:cooking/70', 'kb'),
  ('obj:meat', 'has_part', 'obj:fat', NULL, 2, 'kb', 'world:cooking/70', 'kb'),
  ('obj:fish_food', 'has_part', 'obj:protein', NULL, 1, 'kb', 'world:cooking/70', 'kb'),
  ('obj:fish_food', 'has_part', 'obj:fat', NULL, 2, 'kb', 'world:cooking/70', 'kb'),
  ('obj:egg', 'has_part', 'obj:protein', NULL, 1, 'kb', 'world:cooking/70', 'kb'),
  ('obj:egg', 'has_part', 'obj:fat', NULL, 2, 'kb', 'world:cooking/70', 'kb'),
  ('obj:dairy_product', 'has_part', 'obj:protein', NULL, 1, 'kb', 'world:cooking/70', 'kb'),
  ('obj:dairy_product', 'has_part', 'obj:fat', NULL, 2, 'kb', 'world:cooking/70', 'kb'),
  ('obj:grain_product', 'has_part', 'obj:carbohydrate', NULL, 1, 'kb', 'world:cooking/70', 'kb'),
  ('obj:honey', 'has_part', 'obj:sugar', NULL, 1, 'kb', 'world:cooking/70', 'kb'),
  ('obj:vegetable_oil', 'has_part', 'obj:fat', NULL, 1, 'kb', 'world:cooking/70', 'kb'),
  ('obj:fruit_food', 'has_part', 'obj:carbohydrate', NULL, 1, 'kb', 'world:cooking/70', 'kb'),
  ('obj:fruit_food', 'has_part', 'obj:vitamin', NULL, 2, 'kb', 'world:cooking/70', 'kb'),
  ('obj:vegetable', 'has_part', 'obj:vitamin', NULL, 1, 'kb', 'world:cooking/70', 'kb'),
  ('obj:vegetable', 'has_part', 'obj:mineral_substance', NULL, 2, 'kb', 'world:cooking/70', 'kb'),
  ('obj:meat', 'has_part', 'obj:mineral_substance', NULL, 3, 'kb', 'world:cooking/70', 'kb'),
  ('obj:fish_food', 'has_part', 'obj:mineral_substance', NULL, 3, 'kb', 'world:cooking/70', 'kb'),
  ('obj:food_product', 'has_quality', 'obj:nutritional_value', NULL, 2, 'kb', 'world:cooking/70', 'kb'),
  ('obj:food_product', 'has_quality', 'obj:shelf_life', NULL, 3, 'kb', 'world:cooking/70', 'kb'),
  ('obj:calorie_content', 'part_of', 'obj:nutritional_value', NULL, 1, 'kb', 'world:cooking/70', 'kb'),
  ('obj:diet', 'has_quality', 'obj:calorie_content', NULL, 1, 'kb', 'world:cooking/70', 'kb'),
  ('obj:diet', 'has_quality', 'obj:nutritional_value', NULL, 2, 'kb', 'world:cooking/70', 'kb'),
  ('obj:diet', 'has_part', 'obj:snack', 1, 4, 'kb', 'world:cooking/70', 'kb'),
  ('obj:meal_schedule', 'has_part', 'obj:breakfast', 1, 1, 'kb', 'world:cooking/70', 'kb'),
  ('obj:meal_schedule', 'has_part', 'obj:lunch', 1, 2, 'kb', 'world:cooking/70', 'kb'),
  ('obj:meal_schedule', 'has_part', 'obj:dinner', 1, 3, 'kb', 'world:cooking/70', 'kb'),
  ('obj:meal_schedule', 'has_part', 'obj:snack', 1, 4, 'kb', 'world:cooking/70', 'kb'),
  ('obj:portion', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:cooking/70', 'kb'),
  ('obj:snack', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:cooking/70', 'kb'),
  ('obj:cookie', 'made_from', 'obj:egg', NULL, 3, 'kb', 'world:cooking/70', 'kb'),
  ('obj:cookie', 'made_from', 'obj:butter', NULL, 4, 'kb', 'world:cooking/70', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:nutritional_value', 1, 'essential', 'is_a', 'obj:notion', 'пищевая ценность — совокупность свойств продукта, которые определяют его питательность: содержание белков, жиров, углеводов, витаминов и минеральных веществ', 'world:cooking/70'),
  ('obj:nutritional_value', 2, 'fact', 'fact', '', 'Пищевая ценность продукта зависит от его состава, усвояемости и способа приготовления.', 'world:cooking/70'),
  ('obj:nutritional_value', 3, 'fact', 'fact', '', 'Калорийность показывает только энергию продукта, а пищевая ценность учитывает ещё и питательные вещества.', 'world:cooking/70'),
  ('obj:portion', 1, 'essential', 'is_a', 'obj:notion', 'порция — количество еды, которое подают человеку за один приём', 'world:cooking/70'),
  ('obj:portion', 2, 'fact', 'fact', '', 'Порцию указывают в граммах, миллилитрах или числом штук.', 'world:cooking/70'),
  ('obj:portion', 3, 'fact', 'fact', '', 'Размер порции зависит от блюда и от того, сколько человек едят за столом.', 'world:cooking/70'),
  ('obj:snack', 1, 'essential', 'is_a', 'obj:food', 'перекус — небольшой приём пищи между завтраком, обедом и ужином', 'world:cooking/70'),
  ('obj:snack', 2, 'fact', 'fact', '', 'На перекус часто берут фрукты, орехи, печенье или бутерброд.', 'world:cooking/70'),
  ('obj:snack', 3, 'fact', 'fact', '', 'Перекус дополняет основные приёмы пищи, но не заменяет их.', 'world:cooking/70'),
  ('obj:meal_schedule', 1, 'essential', 'is_a', 'obj:notion', 'режим питания — распорядок приёмов пищи в течение дня', 'world:cooking/70'),
  ('obj:meal_schedule', 2, 'fact', 'fact', '', 'Режим питания связывают со временем приёмов пищи и их числом.', 'world:cooking/70'),
  ('obj:meal_schedule', 3, 'fact', 'fact', '', 'Обычный режим питания включает завтрак, обед и ужин, а иногда и перекусы.', 'world:cooking/70'),
  ('obj:food_label', 1, 'essential', 'is_a', 'obj:thing', 'этикетка продукта — надпись или наклейка на упаковке с названием, составом, массой и сроком годности продукта', 'world:cooking/70'),
  ('obj:food_label', 2, 'fact', 'fact', '', 'На этикетке продукта указывают его состав и срок годности.', 'world:cooking/70'),
  ('obj:food_label', 3, 'fact', 'fact', '', 'Этикетку наклеивают на упаковку, поэтому сведения о продукте можно прочитать до покупки.', 'world:cooking/70');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:everyday.cooking', 'obj:nutritional_value', 'world:cooking/70'),
  ('dom:everyday.cooking', 'obj:portion', 'world:cooking/70'),
  ('dom:everyday.cooking', 'obj:snack', 'world:cooking/70'),
  ('dom:everyday.cooking', 'obj:meal_schedule', 'world:cooking/70'),
  ('dom:everyday.cooking', 'obj:food_label', 'world:cooking/70'),
  ('dom:everyday.cooking', 'obj:fat', 'world:cooking/70'),
  ('dom:everyday.cooking', 'obj:vitamin', 'world:cooking/70'),
  ('dom:everyday.cooking', 'obj:mineral_substance', 'world:cooking/70'),
  ('dom:everyday.cooking', 'obj:starch', 'world:cooking/70'),
  ('dom:everyday.cooking', 'obj:cellulose', 'world:cooking/70'),
  ('dom:everyday.cooking', 'obj:breakfast', 'world:cooking/70'),
  ('dom:everyday.cooking', 'obj:lunch', 'world:cooking/70'),
  ('dom:everyday.cooking', 'obj:dinner', 'world:cooking/70');
