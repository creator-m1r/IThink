-- Экономика: виды благ, рыночные явления и аналитические методы, задача lw-economics-14.
-- Метка строк — source = 'world:economics/330'.

DELETE FROM rita_concept WHERE source = 'world:economics/330';
DELETE FROM rita_relation WHERE source = 'world:economics/330';
DELETE FROM rita_essence WHERE source = 'world:economics/330';
DELETE FROM rita_domain_member WHERE source = 'world:economics/330';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:economics/330';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:consumer_good', 'object', 'благо', 'потребительский', '', 'n', 'kb', 'world:economics/330', 'kb', NULL),
  ('obj:capital_good', 'object', 'благо', 'капитальный', '', 'n', 'kb', 'world:economics/330', 'kb', NULL),
  ('obj:intermediate_good', 'object', 'благо', 'промежуточный', '', 'n', 'kb', 'world:economics/330', 'kb', NULL),
  ('obj:final_good', 'object', 'благо', 'конечный', '', 'n', 'kb', 'world:economics/330', 'kb', NULL),
  ('obj:normal_good', 'object', 'благо', 'нормальный', '', 'n', 'kb', 'world:economics/330', 'kb', NULL),
  ('obj:inferior_good', 'object', 'благо', 'низкое', '', 'n', 'kb', 'world:economics/330', 'kb', NULL),
  ('obj:substitute_good', 'object', 'благо', 'заменяющий', '', 'n', 'kb', 'world:economics/330', 'kb', NULL),
  ('obj:complementary_good', 'object', 'благо', 'дополняющий', '', 'n', 'kb', 'world:economics/330', 'kb', NULL),
  ('obj:demand_shock', 'object', 'шок', 'спроса', '', 'm', 'kb', 'world:economics/330', 'kb', NULL),
  ('obj:supply_shock', 'object', 'шок', 'предложения', '', 'm', 'kb', 'world:economics/330', 'kb', NULL),
  ('obj:market_power', 'object', 'власть', 'рыночный', '', 'f', 'kb', 'world:economics/330', 'kb', NULL),
  ('obj:production_function', 'object', 'функция', 'производственный', '', 'f', 'kb', 'world:economics/330', 'kb', NULL),
  ('obj:input_output_table', 'object', 'таблица', 'затратный выпускной', '', 'f', 'kb', 'world:economics/330', 'kb', NULL),
  ('obj:business_inventory', 'object', 'запас', 'товарный', '', 'm', 'kb', 'world:economics/330', 'kb', NULL),
  ('obj:economic_indicator', 'object', 'показатель', 'экономический', '', 'm', 'kb', 'world:economics/330', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:consumer_good', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:consumer_good', 'part_of', 'obj:consumption', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:consumer_good', 'used_for', 'act:buy', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:capital_good', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:capital_good', 'part_of', 'obj:production', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:intermediate_good', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:intermediate_good', 'part_of', 'obj:production', NULL, 2, 'kb', 'world:economics/330', 'kb'),
  ('obj:final_good', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:final_good', 'part_of', 'obj:production', NULL, 3, 'kb', 'world:economics/330', 'kb'),
  ('obj:normal_good', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:normal_good', 'part_of', 'obj:demand', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:inferior_good', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:inferior_good', 'part_of', 'obj:demand', NULL, 2, 'kb', 'world:economics/330', 'kb'),
  ('obj:substitute_good', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:substitute_good', 'part_of', 'obj:demand', NULL, 3, 'kb', 'world:economics/330', 'kb'),
  ('obj:complementary_good', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:complementary_good', 'part_of', 'obj:demand', NULL, 4, 'kb', 'world:economics/330', 'kb'),
  ('obj:demand_shock', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:demand_shock', 'part_of', 'obj:demand', NULL, 5, 'kb', 'world:economics/330', 'kb'),
  ('obj:supply_shock', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:supply_shock', 'part_of', 'obj:supply', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:market_power', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:market_power', 'part_of', 'obj:market', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:production_function', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:production_function', 'part_of', 'obj:production', NULL, 4, 'kb', 'world:economics/330', 'kb'),
  ('obj:input_output_table', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:input_output_table', 'part_of', 'obj:production', NULL, 5, 'kb', 'world:economics/330', 'kb'),
  ('obj:business_inventory', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:business_inventory', 'part_of', 'obj:production', NULL, 6, 'kb', 'world:economics/330', 'kb'),
  ('obj:economic_indicator', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:economic_indicator', 'part_of', 'obj:economics', NULL, 1, 'kb', 'world:economics/330', 'kb'),
  ('obj:economic_indicator', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/330', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:consumer_good', 1, 'essential', 'is_a', 'obj:thing', 'Потребительское благо — благо, предназначенное для непосредственного удовлетворения потребности потребителя.', 'world:economics/330'),
  ('obj:capital_good', 1, 'essential', 'is_a', 'obj:thing', 'Капитальное благо — благо, используемое для производства других благ в будущем.', 'world:economics/330'),
  ('obj:intermediate_good', 1, 'essential', 'is_a', 'obj:thing', 'Промежуточное благо — благо, используемое как ресурс при производстве другого блага в том же периоде.', 'world:economics/330'),
  ('obj:final_good', 1, 'essential', 'is_a', 'obj:thing', 'Конечное благо — благо, приобретённое для конечного использования, а не для перепродажи или дальнейшей переработки.', 'world:economics/330'),
  ('obj:normal_good', 1, 'essential', 'is_a', 'obj:thing', 'Нормальное благо — благо, спрос на которое растёт при увеличении дохода потребителя при прочих равных условиях.', 'world:economics/330'),
  ('obj:inferior_good', 1, 'essential', 'is_a', 'obj:thing', 'Низкое благо — благо, спрос на которое снижается при увеличении дохода потребителя при прочих равных условиях.', 'world:economics/330'),
  ('obj:substitute_good', 1, 'essential', 'is_a', 'obj:thing', 'Заменяющее благо — благо, которое может удовлетворить ту же потребность вместо другого блага.', 'world:economics/330'),
  ('obj:complementary_good', 1, 'essential', 'is_a', 'obj:thing', 'Дополняющее благо — благо, совместное использование которого повышает полезность другого блага.', 'world:economics/330'),
  ('obj:demand_shock', 1, 'essential', 'is_a', 'obj:notion', 'Спроса шок (шок спроса) — неожиданное изменение факторов, вызывающее резкое изменение спроса.', 'world:economics/330'),
  ('obj:supply_shock', 1, 'essential', 'is_a', 'obj:notion', 'Предложения шок (шок предложения) — неожиданное изменение факторов, вызывающее резкое изменение предложения.', 'world:economics/330'),
  ('obj:market_power', 1, 'essential', 'is_a', 'obj:notion', 'Рыночная власть — способность участника рынка влиять на цену или другие условия обмена.', 'world:economics/330'),
  ('obj:production_function', 1, 'essential', 'is_a', 'obj:notion', 'Производственная функция — зависимость максимального выпуска от количества используемых ресурсов и технологии.', 'world:economics/330'),
  ('obj:input_output_table', 1, 'essential', 'is_a', 'obj:notion', 'Затратная выпускная таблица — таблица потоков продукции между отраслями экономики и конечным спросом.', 'world:economics/330'),
  ('obj:business_inventory', 1, 'essential', 'is_a', 'obj:quantity', 'Товарный запас — количество товаров, которое предприятие хранит для продажи или использования в производстве.', 'world:economics/330'),
  ('obj:economic_indicator', 1, 'essential', 'is_a', 'obj:quantity', 'Экономический показатель — измеримая величина, описывающая состояние или изменение экономики.', 'world:economics/330');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:consumer_good', 2, 'fact', 'fact', '', 'Потребительское благо используют для непосредственного потребления.', 'world:economics/330'),
  ('obj:capital_good', 2, 'fact', 'fact', '', 'Капитальное благо участвует в производстве и обычно используется неоднократно.', 'world:economics/330'),
  ('obj:intermediate_good', 2, 'fact', 'fact', '', 'Стоимость промежуточного блага включают в стоимость конечного продукта, чтобы не считать её дважды.', 'world:economics/330'),
  ('obj:final_good', 2, 'fact', 'fact', '', 'Конечное благо учитывают при расчёте выпуска для конечного использования.', 'world:economics/330'),
  ('obj:normal_good', 2, 'fact', 'fact', '', 'Для нормального блага рост дохода обычно увеличивает спрос.', 'world:economics/330'),
  ('obj:inferior_good', 2, 'fact', 'fact', '', 'Для низшего блага рост дохода обычно уменьшает спрос.', 'world:economics/330'),
  ('obj:substitute_good', 2, 'fact', 'fact', '', 'Рост цены одного заменяющего блага может увеличить спрос на другое.', 'world:economics/330'),
  ('obj:complementary_good', 2, 'fact', 'fact', '', 'Спрос на дополняющие блага часто изменяется в одном направлении.', 'world:economics/330'),
  ('obj:demand_shock', 2, 'fact', 'fact', '', 'Положительный шок спроса обычно повышает равновесные цену и количество.', 'world:economics/330'),
  ('obj:supply_shock', 2, 'fact', 'fact', '', 'Негативный шок предложения обычно уменьшает выпуск и повышает цену.', 'world:economics/330'),
  ('obj:market_power', 2, 'fact', 'fact', '', 'Рыночная власть тем выше, чем меньше ограничение со стороны конкурентов и покупателей.', 'world:economics/330'),
  ('obj:production_function', 2, 'fact', 'fact', '', 'Производственная функция связывает выпуск с ресурсами при данной технологии.', 'world:economics/330'),
  ('obj:input_output_table', 2, 'fact', 'fact', '', 'Таблица затрат-выпуска показывает, сколько продукции отрасли используют другие отрасли.', 'world:economics/330'),
  ('obj:business_inventory', 2, 'fact', 'fact', '', 'Изменение товарных запасов входит в изменение запасов капитала в национальных счетах.', 'world:economics/330'),
  ('obj:economic_indicator', 2, 'fact', 'fact', '', 'Валовой внутренний продукт, инфляция и безработица являются экономическими показателями.', 'world:economics/330');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:consumer_good', 'world:economics/330'),
  ('dom:science.economics', 'obj:capital_good', 'world:economics/330'),
  ('dom:science.economics', 'obj:intermediate_good', 'world:economics/330'),
  ('dom:science.economics', 'obj:final_good', 'world:economics/330'),
  ('dom:science.economics', 'obj:normal_good', 'world:economics/330'),
  ('dom:science.economics', 'obj:inferior_good', 'world:economics/330'),
  ('dom:science.economics', 'obj:substitute_good', 'world:economics/330'),
  ('dom:science.economics', 'obj:complementary_good', 'world:economics/330'),
  ('dom:science.economics', 'obj:demand_shock', 'world:economics/330'),
  ('dom:science.economics', 'obj:supply_shock', 'world:economics/330'),
  ('dom:science.economics', 'obj:market_power', 'world:economics/330'),
  ('dom:science.economics', 'obj:production_function', 'world:economics/330'),
  ('dom:science.economics', 'obj:input_output_table', 'world:economics/330'),
  ('dom:science.economics', 'obj:business_inventory', 'world:economics/330'),
  ('dom:science.economics', 'obj:economic_indicator', 'world:economics/330');
