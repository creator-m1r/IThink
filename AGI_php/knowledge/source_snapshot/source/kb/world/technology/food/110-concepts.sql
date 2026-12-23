-- Пищевое производство: отрасли, компоненты и промежуточные продукты.
-- Метка строк — source = 'world:food/110'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия, статьи «Пищевая промышленность» и «Пищевые добавки»;
-- учебник «Технология пищевых производств»; учебник «Технология продуктов питания».

DELETE FROM rita_concept WHERE source = 'world:food/110';
DELETE FROM rita_relation WHERE source = 'world:food/110';
DELETE FROM rita_essence WHERE source = 'world:food/110';
DELETE FROM rita_domain_member WHERE source = 'world:food/110';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:food_meat_processing', 'object', 'переработка', 'мясной', '', 'f', 'kb', 'world:food/110', 'kb', NULL),
  ('obj:food_dairy_processing', 'object', 'переработка', 'молочный', '', 'f', 'kb', 'world:food/110', 'kb', NULL),
  ('obj:food_bakery_production', 'object', 'производство', 'хлебопекарный', '', 'n', 'kb', 'world:food/110', 'kb', NULL),
  ('obj:food_confectionery_production', 'object', 'производство', 'кондитерский', '', 'n', 'kb', 'world:food/110', 'kb', NULL),
  ('obj:food_oil_production', 'object', 'производство', 'масложировой', '', 'n', 'kb', 'world:food/110', 'kb', NULL),
  ('obj:food_additive', 'object', 'добавка', 'пищевой', '', 'f', 'kb', 'world:food/110', 'kb', NULL),
  ('obj:food_enzyme', 'object', 'фермент', 'пищевой', '', 'm', 'kb', 'world:food/110', 'kb', NULL),
  ('obj:food_culture', 'object', 'культура', 'заквасочный', '', 'f', 'kb', 'world:food/110', 'kb', NULL),
  ('obj:food_emulsion', 'object', 'эмульсия', 'пищевой', '', 'f', 'kb', 'world:food/110', 'kb', NULL),
  ('obj:food_concentrate', 'object', 'концентрат', 'пищевой', '', 'm', 'kb', 'world:food/110', 'kb', NULL),
  ('obj:food_powder', 'object', 'порошок', 'пищевой', '', 'm', 'kb', 'world:food/110', 'kb', NULL),
  ('obj:food_intermediate', 'object', 'полуфабрикат', 'пищевой', '', 'm', 'kb', 'world:food/110', 'kb', NULL),
  ('obj:food_byproduct', 'object', 'продукт', 'побочный пищевой', '', 'm', 'kb', 'world:food/110', 'kb', NULL),
  ('obj:food_waste', 'object', 'отход', 'пищевой', '', 'm', 'kb', 'world:food/110', 'kb', NULL),
  ('obj:food_formulation', 'object', 'рецептура', 'производственный', '', 'f', 'kb', 'world:food/110', 'kb', NULL),
  ('obj:food_yield', 'object', 'выход', 'пищевой', '', 'm', 'kb', 'world:food/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_meat_processing', 'is_a', 'obj:processing', NULL, 1, 'kb', 'world:food/110', 'kb'),
  ('obj:food_dairy_processing', 'is_a', 'obj:processing', NULL, 1, 'kb', 'world:food/110', 'kb'),
  ('obj:food_bakery_production', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:food/110', 'kb'),
  ('obj:food_confectionery_production', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:food/110', 'kb'),
  ('obj:food_oil_production', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:food/110', 'kb'),
  ('obj:food_additive', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:food/110', 'kb'),
  ('obj:food_enzyme', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:food/110', 'kb'),
  ('obj:food_culture', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:food/110', 'kb'),
  ('obj:food_emulsion', 'is_a', 'obj:mixture', NULL, 1, 'kb', 'world:food/110', 'kb'),
  ('obj:food_concentrate', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:food/110', 'kb'),
  ('obj:food_powder', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:food/110', 'kb'),
  ('obj:food_intermediate', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:food/110', 'kb'),
  ('obj:food_byproduct', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:food/110', 'kb'),
  ('obj:food_waste', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:food/110', 'kb'),
  ('obj:food_formulation', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:food/110', 'kb'),
  ('obj:food_yield', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:food/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:food_meat_processing', 1, 'essential', 'is_a', 'obj:processing', 'мясная переработка — обработка мяса и мясного сырья для получения пищевых продуктов', 'world:food/110'),
  ('obj:food_meat_processing', 2, 'fact', 'fact', '', 'Мясная переработка включает подготовку сырья, измельчение, смешивание, тепловую обработку и упаковку.', 'world:food/110'),
  ('obj:food_dairy_processing', 1, 'essential', 'is_a', 'obj:processing', 'молочная переработка — обработка молока для получения молочных продуктов', 'world:food/110'),
  ('obj:food_dairy_processing', 2, 'fact', 'fact', '', 'Молочная переработка включает очистку, нормализацию, тепловую обработку и сквашивание молока.', 'world:food/110'),
  ('obj:food_bakery_production', 1, 'essential', 'is_a', 'obj:activity', 'хлебопекарное производство — производство хлеба и хлебобулочных изделий из теста', 'world:food/110'),
  ('obj:food_bakery_production', 2, 'fact', 'fact', '', 'Хлебопекарное производство включает замес теста, расстойку, выпечку и охлаждение изделий.', 'world:food/110'),
  ('obj:food_confectionery_production', 1, 'essential', 'is_a', 'obj:activity', 'кондитерское производство — производство сладких изделий из сахара, муки, жиров и других компонентов', 'world:food/110'),
  ('obj:food_confectionery_production', 2, 'fact', 'fact', '', 'Кондитерское производство выпускает мучные и сахаристые изделия.', 'world:food/110'),
  ('obj:food_oil_production', 1, 'essential', 'is_a', 'obj:activity', 'масложировое производство — производство растительных масел и других пищевых жиров', 'world:food/110'),
  ('obj:food_oil_production', 2, 'fact', 'fact', '', 'Масложировое производство использует прессование или извлечение масла из семян и плодов.', 'world:food/110'),
  ('obj:food_additive', 1, 'essential', 'is_a', 'obj:substance', 'пищевая добавка — вещество, которое вводят в продукт для изменения его свойств или сохранения качества', 'world:food/110'),
  ('obj:food_additive', 2, 'fact', 'fact', '', 'Пищевые добавки применяют для регулирования вкуса, цвета, консистенции и срока хранения продукта.', 'world:food/110'),
  ('obj:food_enzyme', 1, 'essential', 'is_a', 'obj:substance', 'пищевой фермент — вещество, которое ускоряет определённое превращение компонентов пищевого сырья', 'world:food/110'),
  ('obj:food_enzyme', 2, 'fact', 'fact', '', 'Пищевые ферменты применяют при производстве сыра, хлеба, соков и других продуктов.', 'world:food/110'),
  ('obj:food_culture', 1, 'essential', 'is_a', 'obj:substance', 'заквасочная культура — подготовленная смесь микроорганизмов, которую вносят в сырьё для управляемого брожения', 'world:food/110'),
  ('obj:food_culture', 2, 'fact', 'fact', '', 'Заквасочные культуры используют при производстве кисломолочных продуктов, сыра и хлеба.', 'world:food/110'),
  ('obj:food_emulsion', 1, 'essential', 'is_a', 'obj:mixture', 'пищевая эмульсия — смесь двух не смешивающихся жидкостей, в которой одна жидкость распределена в другой мелкими каплями', 'world:food/110'),
  ('obj:food_emulsion', 2, 'fact', 'fact', '', 'К пищевым эмульсиям относят молоко, майонез и некоторые соусы.', 'world:food/110'),
  ('obj:food_concentrate', 1, 'essential', 'is_a', 'obj:food', 'пищевой концентрат — продукт с уменьшенным содержанием воды, подготовленный для восстановления или дальнейшего приготовления', 'world:food/110'),
  ('obj:food_concentrate', 2, 'fact', 'fact', '', 'Пищевые концентраты получают сгущением, сушкой или смешиванием подготовленных компонентов.', 'world:food/110'),
  ('obj:food_powder', 1, 'essential', 'is_a', 'obj:food', 'пищевой порошок — сухой сыпучий продукт из измельчённых или высушенных пищевых компонентов', 'world:food/110'),
  ('obj:food_powder', 2, 'fact', 'fact', '', 'Пищевые порошки получают сушкой и измельчением продуктов или их растворов.', 'world:food/110'),
  ('obj:food_intermediate', 1, 'essential', 'is_a', 'obj:food', 'пищевой полуфабрикат — продукт, прошедший часть обработки и предназначенный для следующей операции или приготовления', 'world:food/110'),
  ('obj:food_intermediate', 2, 'fact', 'fact', '', 'Пищевой полуфабрикат может требовать тепловой обработки, смешивания или другой завершающей операции.', 'world:food/110'),
  ('obj:food_byproduct', 1, 'essential', 'is_a', 'obj:food', 'побочный пищевой продукт — продукт, который получают одновременно с основным продуктом и используют отдельно', 'world:food/110'),
  ('obj:food_byproduct', 2, 'fact', 'fact', '', 'Побочные пищевые продукты получают, например, при переработке молока, зерна и масличных семян.', 'world:food/110'),
  ('obj:food_waste', 1, 'essential', 'is_a', 'obj:substance', 'пищевой отход — остаток сырья или продукта, который образуется при производстве и не используется по первоначальному назначению', 'world:food/110'),
  ('obj:food_waste', 2, 'fact', 'fact', '', 'Пищевые отходы разделяют, утилизируют или направляют на дальнейшую переработку по установленным правилам.', 'world:food/110'),
  ('obj:food_formulation', 1, 'essential', 'is_a', 'obj:notion', 'производственная рецептура — установленный состав и соотношение компонентов пищевого продукта', 'world:food/110'),
  ('obj:food_formulation', 2, 'fact', 'fact', '', 'Производственная рецептура задаёт перечень компонентов и их количество для выпуска продукта.', 'world:food/110'),
  ('obj:food_yield', 1, 'essential', 'is_a', 'obj:physical_quantity', 'пищевой выход — количество готового продукта, получаемое из заданного количества сырья', 'world:food/110'),
  ('obj:food_yield', 2, 'fact', 'fact', '', 'Пищевой выход зависит от состава сырья, потерь и режима технологической обработки.', 'world:food/110');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:food_meat_processing', 'world:food/110'),
  ('dom:technology.food', 'obj:food_dairy_processing', 'world:food/110'),
  ('dom:technology.food', 'obj:food_bakery_production', 'world:food/110'),
  ('dom:technology.food', 'obj:food_confectionery_production', 'world:food/110'),
  ('dom:technology.food', 'obj:food_oil_production', 'world:food/110'),
  ('dom:technology.food', 'obj:food_additive', 'world:food/110'),
  ('dom:technology.food', 'obj:food_enzyme', 'world:food/110'),
  ('dom:technology.food', 'obj:food_culture', 'world:food/110'),
  ('dom:technology.food', 'obj:food_emulsion', 'world:food/110'),
  ('dom:technology.food', 'obj:food_concentrate', 'world:food/110'),
  ('dom:technology.food', 'obj:food_powder', 'world:food/110'),
  ('dom:technology.food', 'obj:food_intermediate', 'world:food/110'),
  ('dom:technology.food', 'obj:food_byproduct', 'world:food/110'),
  ('dom:technology.food', 'obj:food_waste', 'world:food/110'),
  ('dom:technology.food', 'obj:food_formulation', 'world:food/110'),
  ('dom:technology.food', 'obj:food_yield', 'world:food/110');
