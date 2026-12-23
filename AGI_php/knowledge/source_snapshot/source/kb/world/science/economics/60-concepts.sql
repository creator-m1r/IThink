-- Экономика: новые базовые понятия дисциплины.
-- Метка строк — source = 'world:economics/60'. Договор: Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия, статьи «Экономика», «Капитал», «Монополия»;
-- учебник «Обществознание», 8 класс; словарь экономических терминов.

DELETE FROM rita_concept WHERE source = 'world:economics/60';
DELETE FROM rita_relation WHERE source = 'world:economics/60';
DELETE FROM rita_essence WHERE source = 'world:economics/60';
DELETE FROM rita_domain_member WHERE source = 'world:economics/60';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:economics/60';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:scarcity', 'object', 'ограниченность', '', '', 'f', 'kb', 'world:economics/60', 'kb', NULL),
  ('obj:economic_resource', 'object', 'ресурс', 'экономический', '', 'm', 'kb', 'world:economics/60', 'kb', NULL),
  ('obj:consumer', 'object', 'потребитель', '', '', 'm', 'kb', 'world:economics/60', 'kb', NULL),
  ('obj:producer', 'object', 'производитель', '', '', 'm', 'kb', 'world:economics/60', 'kb', NULL),
  ('obj:capital_economic', 'object', 'капитал', 'экономический', '', 'm', 'kb', 'world:economics/60', 'kb', NULL),
  ('obj:investment', 'object', 'инвестиция', '', '', 'f', 'kb', 'world:economics/60', 'kb', NULL),
  ('obj:savings', 'object', 'сбережение', '', '', 'n', 'kb', 'world:economics/60', 'kb', NULL),
  ('obj:unemployment', 'object', 'безработица', '', '', 'f', 'kb', 'world:economics/60', 'kb', NULL),
  ('obj:employment', 'object', 'занятость', '', '', 'f', 'kb', 'world:economics/60', 'kb', NULL),
  ('obj:productivity', 'object', 'производительность', '', '', 'f', 'kb', 'world:economics/60', 'kb', NULL),
  ('obj:economic_growth', 'object', 'рост', 'экономический', '', 'm', 'kb', 'world:economics/60', 'kb', NULL),
  ('obj:monopoly', 'object', 'монополия', '', '', 'f', 'kb', 'world:economics/60', 'kb', NULL),
  ('obj:specialization', 'object', 'специализация', '', '', 'f', 'kb', 'world:economics/60', 'kb', NULL),
  ('obj:division_of_labor', 'object', 'разделение', '', 'труд:gen_sg', 'n', 'kb', 'world:economics/60', 'kb', NULL),
  ('obj:opportunity_cost', 'object', 'стоимость', 'альтернативный', '', 'f', 'kb', 'world:economics/60', 'kb', NULL),
  ('obj:gross_domestic_product', 'object', 'продукт', 'валовой внутренний', '', 'm', 'kb', 'world:economics/60', 'kb', NULL),
  ('obj:economic_system', 'object', 'система', 'экономический', '', 'f', 'kb', 'world:economics/60', 'kb', NULL),
  ('obj:economic_agent', 'object', 'субъект', 'экономический', '', 'm', 'kb', 'world:economics/60', 'kb', NULL),
  ('obj:public_good', 'object', 'благо', 'общественный', '', 'n', 'kb', 'world:economics/60', 'kb', NULL),
  ('obj:budget_deficit', 'object', 'дефицит', 'бюджетный', '', 'm', 'kb', 'world:economics/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:scarcity', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:economics/60', 'kb'),
  ('obj:economic_resource', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:economics/60', 'kb'),
  ('obj:consumer', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:economics/60', 'kb'),
  ('obj:producer', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:economics/60', 'kb'),
  ('obj:capital_economic', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:economics/60', 'kb'),
  ('obj:investment', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/60', 'kb'),
  ('obj:savings', 'is_a', 'obj:money', NULL, 1, 'kb', 'world:economics/60', 'kb'),
  ('obj:unemployment', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/60', 'kb'),
  ('obj:employment', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/60', 'kb'),
  ('obj:productivity', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/60', 'kb'),
  ('obj:economic_growth', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/60', 'kb'),
  ('obj:monopoly', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/60', 'kb'),
  ('obj:specialization', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/60', 'kb'),
  ('obj:division_of_labor', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/60', 'kb'),
  ('obj:opportunity_cost', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/60', 'kb'),
  ('obj:gross_domestic_product', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/60', 'kb'),
  ('obj:economic_system', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/60', 'kb'),
  ('obj:economic_agent', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:economics/60', 'kb'),
  ('obj:public_good', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:economics/60', 'kb'),
  ('obj:budget_deficit', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/60', 'kb');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:scarcity', 'part_of', 'obj:economics', NULL, 1, 'kb', 'world:economics/60', 'kb'),
  ('obj:economic_resource', 'part_of', 'obj:economics', NULL, 2, 'kb', 'world:economics/60', 'kb'),
  ('obj:consumer', 'part_of', 'obj:economics', NULL, 3, 'kb', 'world:economics/60', 'kb'),
  ('obj:producer', 'part_of', 'obj:economics', NULL, 4, 'kb', 'world:economics/60', 'kb'),
  ('obj:capital_economic', 'part_of', 'obj:economics', NULL, 5, 'kb', 'world:economics/60', 'kb'),
  ('obj:investment', 'part_of', 'obj:economics', NULL, 6, 'kb', 'world:economics/60', 'kb'),
  ('obj:savings', 'part_of', 'obj:economics', NULL, 7, 'kb', 'world:economics/60', 'kb'),
  ('obj:unemployment', 'part_of', 'obj:economics', NULL, 8, 'kb', 'world:economics/60', 'kb'),
  ('obj:employment', 'part_of', 'obj:economics', NULL, 9, 'kb', 'world:economics/60', 'kb'),
  ('obj:productivity', 'part_of', 'obj:economics', NULL, 10, 'kb', 'world:economics/60', 'kb'),
  ('obj:economic_growth', 'part_of', 'obj:economics', NULL, 11, 'kb', 'world:economics/60', 'kb'),
  ('obj:monopoly', 'part_of', 'obj:economics', NULL, 12, 'kb', 'world:economics/60', 'kb'),
  ('obj:specialization', 'part_of', 'obj:economics', NULL, 13, 'kb', 'world:economics/60', 'kb'),
  ('obj:division_of_labor', 'part_of', 'obj:economics', NULL, 14, 'kb', 'world:economics/60', 'kb'),
  ('obj:opportunity_cost', 'part_of', 'obj:economics', NULL, 15, 'kb', 'world:economics/60', 'kb'),
  ('obj:gross_domestic_product', 'part_of', 'obj:economics', NULL, 16, 'kb', 'world:economics/60', 'kb'),
  ('obj:economic_system', 'part_of', 'obj:economics', NULL, 17, 'kb', 'world:economics/60', 'kb'),
  ('obj:economic_agent', 'part_of', 'obj:economics', NULL, 18, 'kb', 'world:economics/60', 'kb'),
  ('obj:public_good', 'part_of', 'obj:economics', NULL, 19, 'kb', 'world:economics/60', 'kb'),
  ('obj:budget_deficit', 'part_of', 'obj:economics', NULL, 20, 'kb', 'world:economics/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:scarcity', 1, 'essential', 'is_a', 'prop:property', 'ограниченность — свойство ресурсов, которых недостаточно для полного удовлетворения всех потребностей', 'world:economics/60'),
  ('obj:scarcity', 2, 'fact', 'fact', '', 'Ограниченность ресурсов заставляет выбирать между разными способами их использования.', 'world:economics/60'),
  ('obj:economic_resource', 1, 'essential', 'is_a', 'obj:thing', 'экономический ресурс — средство, которое используют для производства товаров и услуг и которое имеет ограниченность', 'world:economics/60'),
  ('obj:economic_resource', 2, 'fact', 'fact', '', 'К экономическим ресурсам относят труд, землю, капитал и предпринимательские способности.', 'world:economics/60'),
  ('obj:consumer', 1, 'essential', 'is_a', 'obj:human', 'потребитель — человек, который приобретает и использует товары или услуги для удовлетворения потребностей', 'world:economics/60'),
  ('obj:consumer', 2, 'fact', 'fact', '', 'Потребитель выбирает товары и услуги с учётом своих потребностей и дохода.', 'world:economics/60'),
  ('obj:producer', 1, 'essential', 'is_a', 'obj:human', 'производитель — участник экономики, который создаёт товары или оказывает услуги', 'world:economics/60'),
  ('obj:producer', 2, 'fact', 'fact', '', 'Производитель использует ресурсы, чтобы предложить товар или услугу на рынке.', 'world:economics/60'),
  ('obj:capital_economic', 1, 'essential', 'is_a', 'obj:thing', 'экономический капитал — созданные человеком средства производства, которые используют для выпуска товаров и услуг', 'world:economics/60'),
  ('obj:capital_economic', 2, 'fact', 'fact', '', 'К экономическому капиталу относят здания, оборудование и инструменты, но не природные ресурсы.', 'world:economics/60'),
  ('obj:investment', 1, 'essential', 'is_a', 'obj:notion', 'инвестиция — вложение денег или других ресурсов для получения будущего дохода или полезного результата', 'world:economics/60'),
  ('obj:investment', 2, 'fact', 'fact', '', 'Инвестиции могут направляться в оборудование, строительство, образование и научные исследования.', 'world:economics/60'),
  ('obj:savings', 1, 'essential', 'is_a', 'obj:money', 'сбережение — часть дохода, которую не тратят сразу и сохраняют для будущих целей', 'world:economics/60'),
  ('obj:savings', 2, 'fact', 'fact', '', 'Сбережения можно хранить наличными или размещать в банке.', 'world:economics/60'),
  ('obj:unemployment', 1, 'essential', 'is_a', 'obj:activity', 'безработица — положение людей, которые способны работать, ищут работу, но не имеют занятости', 'world:economics/60'),
  ('obj:unemployment', 2, 'fact', 'fact', '', 'Безработица означает, что часть рабочей силы не участвует в производстве товаров и услуг.', 'world:economics/60'),
  ('obj:employment', 1, 'essential', 'is_a', 'obj:activity', 'занятость — участие людей в деятельности, которая приносит доход или выполняет общественно полезную работу', 'world:economics/60'),
  ('obj:employment', 2, 'fact', 'fact', '', 'Наёмная работа является одной из форм занятости.', 'world:economics/60'),
  ('obj:productivity', 1, 'essential', 'is_a', 'obj:quantity', 'производительность — количество продукции или услуг, созданных за единицу затраченного ресурса', 'world:economics/60'),
  ('obj:productivity', 2, 'fact', 'fact', '', 'Производительность труда может расти благодаря обучению, технологии и лучшей организации работы.', 'world:economics/60'),
  ('obj:economic_growth', 1, 'essential', 'is_a', 'obj:activity', 'экономический рост — увеличение объёма производства товаров и услуг в экономике за некоторый период', 'world:economics/60'),
  ('obj:economic_growth', 2, 'fact', 'fact', '', 'Экономический рост обычно оценивают по изменению реального валового внутреннего продукта.', 'world:economics/60'),
  ('obj:monopoly', 1, 'essential', 'is_a', 'obj:activity', 'монополия — состояние рынка, на котором один продавец контролирует предложение определённого товара или услуги', 'world:economics/60'),
  ('obj:monopoly', 2, 'fact', 'fact', '', 'При монополии покупатели имеют меньше возможностей выбрать между продавцами.', 'world:economics/60'),
  ('obj:specialization', 1, 'essential', 'is_a', 'obj:activity', 'специализация — сосредоточение человека, предприятия или страны на определённом виде деятельности', 'world:economics/60'),
  ('obj:specialization', 2, 'fact', 'fact', '', 'Специализация позволяет участникам обмениваться результатами разной деятельности.', 'world:economics/60'),
  ('obj:division_of_labor', 1, 'essential', 'is_a', 'obj:activity', 'разделение труда — распределение производственной работы между участниками по отдельным задачам', 'world:economics/60'),
  ('obj:division_of_labor', 2, 'fact', 'fact', '', 'Разделение труда помогает участникам сосредоточиться на отдельных операциях производства.', 'world:economics/60'),
  ('obj:opportunity_cost', 1, 'essential', 'is_a', 'obj:quantity', 'альтернативная стоимость — ценность лучшего из вариантов, от которого отказались при выборе другого варианта', 'world:economics/60'),
  ('obj:opportunity_cost', 2, 'fact', 'fact', '', 'Альтернативная стоимость возникает потому, что ограниченный ресурс нельзя одновременно использовать во всех целях.', 'world:economics/60'),
  ('obj:gross_domestic_product', 1, 'essential', 'is_a', 'obj:quantity', 'валовой внутренний продукт — стоимость конечных товаров и услуг, произведённых внутри страны за определённый период', 'world:economics/60'),
  ('obj:gross_domestic_product', 2, 'fact', 'fact', '', 'Валовой внутренний продукт используют для оценки размера и динамики экономики.', 'world:economics/60'),
  ('obj:economic_system', 1, 'essential', 'is_a', 'obj:notion', 'экономическая система — способ организации производства, распределения, обмена и потребления в обществе', 'world:economics/60'),
  ('obj:economic_system', 2, 'fact', 'fact', '', 'К основным вопросам экономической системы относятся использование ресурсов и распределение результатов производства.', 'world:economics/60'),
  ('obj:economic_agent', 1, 'essential', 'is_a', 'obj:human', 'экономический субъект — участник экономики, который принимает решения о производстве, обмене, распределении или потреблении', 'world:economics/60'),
  ('obj:economic_agent', 2, 'fact', 'fact', '', 'Домохозяйства, предприятия и государство могут выступать экономическими субъектами.', 'world:economics/60'),
  ('obj:public_good', 1, 'essential', 'is_a', 'obj:thing', 'общественное благо — благо, которым могут пользоваться многие люди и доступ к которому трудно ограничить', 'world:economics/60'),
  ('obj:public_good', 2, 'fact', 'fact', '', 'Уличное освещение является примером общественного блага.', 'world:economics/60'),
  ('obj:budget_deficit', 1, 'essential', 'is_a', 'obj:notion', 'бюджетный дефицит — превышение расходов бюджета над его доходами за определённый период', 'world:economics/60'),
  ('obj:budget_deficit', 2, 'fact', 'fact', '', 'При бюджетном дефиците расходы покрывают за счёт источников финансирования, предусмотренных правилами бюджета.', 'world:economics/60');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:scarcity', 'world:economics/60'),
  ('dom:science.economics', 'obj:economic_resource', 'world:economics/60'),
  ('dom:science.economics', 'obj:consumer', 'world:economics/60'),
  ('dom:science.economics', 'obj:producer', 'world:economics/60'),
  ('dom:science.economics', 'obj:capital_economic', 'world:economics/60'),
  ('dom:science.economics', 'obj:investment', 'world:economics/60'),
  ('dom:science.economics', 'obj:savings', 'world:economics/60'),
  ('dom:science.economics', 'obj:unemployment', 'world:economics/60'),
  ('dom:science.economics', 'obj:employment', 'world:economics/60'),
  ('dom:science.economics', 'obj:productivity', 'world:economics/60'),
  ('dom:science.economics', 'obj:economic_growth', 'world:economics/60'),
  ('dom:science.economics', 'obj:monopoly', 'world:economics/60'),
  ('dom:science.economics', 'obj:specialization', 'world:economics/60'),
  ('dom:science.economics', 'obj:division_of_labor', 'world:economics/60'),
  ('dom:science.economics', 'obj:opportunity_cost', 'world:economics/60'),
  ('dom:science.economics', 'obj:gross_domestic_product', 'world:economics/60'),
  ('dom:science.economics', 'obj:economic_system', 'world:economics/60'),
  ('dom:science.economics', 'obj:economic_agent', 'world:economics/60'),
  ('dom:science.economics', 'obj:public_good', 'world:economics/60'),
  ('dom:science.economics', 'obj:budget_deficit', 'world:economics/60');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('благо', 'gen_sg', 'блага', 'world:economics/60');
