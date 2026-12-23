-- Экономика: понятие науки и основа экономической картины мира.
-- Уже существующие понятия общества и истории здесь не переопределяются, а включаются в область экономики.
-- Метка строк — source = 'world:economics/10'. Договор: Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Экономика», «Кредит», «Инфляция», «Деньги»;
-- обществознание, 8 класс.

DELETE FROM rita_concept WHERE source = 'world:economics/10';
DELETE FROM rita_relation WHERE source = 'world:economics/10';
DELETE FROM rita_essence WHERE source = 'world:economics/10';
DELETE FROM rita_domain_member WHERE source = 'world:economics/10';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:economics', 'object', 'наука', 'экономический', '', 'f', 'kb', 'world:economics/10', 'kb', NULL),
  ('obj:credit', 'object', 'кредит', '', '', 'm', 'kb', 'world:economics/10', 'kb', NULL),
  ('obj:interest_rate', 'object', 'ставка', 'процентный', '', 'f', 'kb', 'world:economics/10', 'kb', NULL),
  ('obj:inflation', 'object', 'инфляция', '', '', 'f', 'kb', 'world:economics/10', 'kb', NULL),
  ('obj:expense', 'object', 'расход', '', '', 'm', 'kb', 'world:economics/10', 'kb', NULL),
  ('obj:income', 'object', 'доход', '', '', 'm', 'kb', 'world:economics/10', 'kb', NULL),
  ('obj:production', 'object', 'производство', '', '', 'n', 'kb', 'world:economics/10', 'kb', NULL),
  ('obj:currency', 'object', 'валюта', '', '', 'f', 'kb', 'world:economics/10', 'kb', NULL),
  ('obj:economic_competition', 'object', 'конкуренция', '', '', 'f', 'kb', 'world:economics/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:economics', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:economics/10', 'kb'),
  ('obj:credit', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/10', 'kb'),
  ('obj:interest_rate', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/10', 'kb'),
  ('obj:inflation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/10', 'kb'),
  ('obj:expense', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/10', 'kb'),
  ('obj:income', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/10', 'kb'),
  ('obj:production', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/10', 'kb'),
  ('obj:currency', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:economics/10', 'kb'),
  ('obj:economic_competition', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/10', 'kb'),
  ('obj:economics', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:economics/10', 'kb'),
  ('obj:credit', 'part_of', 'obj:economics', NULL, 1, 'kb', 'world:economics/10', 'kb'),
  ('obj:interest_rate', 'part_of', 'obj:economics', NULL, 2, 'kb', 'world:economics/10', 'kb'),
  ('obj:inflation', 'part_of', 'obj:economics', NULL, 3, 'kb', 'world:economics/10', 'kb'),
  ('obj:expense', 'part_of', 'obj:economics', NULL, 4, 'kb', 'world:economics/10', 'kb'),
  ('obj:income', 'part_of', 'obj:economics', NULL, 5, 'kb', 'world:economics/10', 'kb'),
  ('obj:production', 'part_of', 'obj:economics', NULL, 6, 'kb', 'world:economics/10', 'kb'),
  ('obj:currency', 'part_of', 'obj:economics', NULL, 7, 'kb', 'world:economics/10', 'kb'),
  ('obj:economic_competition', 'part_of', 'obj:economics', NULL, 8, 'kb', 'world:economics/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:economics', 1, 'essential', 'is_a', 'obj:science', 'экономическая наука — наука о производстве, распределении, обмене и потреблении товаров и услуг', 'world:economics/10'),
  ('obj:economics', 2, 'fact', 'fact', '', 'Экономика изучает, как люди используют ограниченные ресурсы для удовлетворения потребностей.', 'world:economics/10'),
  ('obj:credit', 1, 'essential', 'is_a', 'obj:notion', 'кредит — деньги или имущество, переданные взаймы на условии возврата', 'world:economics/10'),
  ('obj:credit', 2, 'fact', 'fact', '', 'Заёмщик обычно возвращает кредит в срок и платит проценты.', 'world:economics/10'),
  ('obj:interest_rate', 1, 'essential', 'is_a', 'obj:quantity', 'процентная ставка — доля от суммы кредита или вклада, выраженная в процентах за установленный период', 'world:economics/10'),
  ('obj:interest_rate', 2, 'fact', 'fact', '', 'Процентная ставка показывает, сколько процентов начисляют за установленный период.', 'world:economics/10'),
  ('obj:inflation', 1, 'essential', 'is_a', 'obj:activity', 'инфляция — устойчивый рост общего уровня цен, из-за которого деньги теряют покупательную способность', 'world:economics/10'),
  ('obj:inflation', 2, 'fact', 'fact', '', 'При инфляции на одну и ту же сумму денег обычно можно купить меньше товаров.', 'world:economics/10'),
  ('obj:expense', 1, 'essential', 'is_a', 'obj:notion', 'расход — деньги или ресурсы, использованные для оплаты потребностей или работы', 'world:economics/10'),
  ('obj:expense', 2, 'fact', 'fact', '', 'Расходы учитывают при составлении бюджета семьи и предприятия.', 'world:economics/10'),
  ('obj:income', 1, 'essential', 'is_a', 'obj:notion', 'доход — деньги или иные средства, полученные человеком, организацией или государством', 'world:economics/10'),
  ('obj:income', 2, 'fact', 'fact', '', 'Зарплата, прибыль и плата за оказанную услугу могут быть доходами.', 'world:economics/10'),
  ('obj:production', 1, 'essential', 'is_a', 'obj:activity', 'производство — деятельность по созданию товаров и услуг', 'world:economics/10'),
  ('obj:production', 2, 'fact', 'fact', '', 'Для производства используют труд людей, оборудование, материалы и другие ресурсы.', 'world:economics/10'),
  ('obj:currency', 1, 'essential', 'is_a', 'obj:thing', 'валюта — денежная единица, используемая в стране или другой экономической системе', 'world:economics/10'),
  ('obj:currency', 2, 'fact', 'fact', '', 'Курс валюты показывает, сколько одной валюты дают за единицу другой валюты.', 'world:economics/10'),
  ('obj:economic_competition', 1, 'essential', 'is_a', 'obj:activity', 'конкуренция — соперничество продавцов или производителей за покупателей и лучшие условия обмена', 'world:economics/10'),
  ('obj:economic_competition', 2, 'fact', 'fact', '', 'Конкуренция побуждает производителей улучшать товары и услуги и учитывать спрос покупателей.', 'world:economics/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:economics', 'world:economics/10'),
  ('dom:science.economics', 'obj:money', 'world:economics/10'),
  ('dom:science.economics', 'obj:market', 'world:economics/10'),
  ('dom:science.economics', 'obj:goods', 'world:economics/10'),
  ('dom:science.economics', 'obj:service', 'world:economics/10'),
  ('dom:science.economics', 'obj:price', 'world:economics/10'),
  ('dom:science.economics', 'obj:demand', 'world:economics/10'),
  ('dom:science.economics', 'obj:supply', 'world:economics/10'),
  ('dom:science.economics', 'obj:tax', 'world:economics/10'),
  ('dom:science.economics', 'obj:family_budget', 'world:economics/10'),
  ('dom:science.economics', 'obj:bank', 'world:economics/10'),
  ('dom:science.economics', 'obj:wage', 'world:economics/10'),
  ('dom:science.economics', 'obj:profit', 'world:economics/10'),
  ('dom:science.economics', 'obj:enterprise', 'world:economics/10'),
  ('dom:science.economics', 'obj:trade', 'world:economics/10'),
  ('dom:science.economics', 'obj:credit', 'world:economics/10'),
  ('dom:science.economics', 'obj:interest_rate', 'world:economics/10'),
  ('dom:science.economics', 'obj:inflation', 'world:economics/10'),
  ('dom:science.economics', 'obj:expense', 'world:economics/10'),
  ('dom:science.economics', 'obj:income', 'world:economics/10'),
  ('dom:science.economics', 'obj:production', 'world:economics/10'),
  ('dom:science.economics', 'obj:currency', 'world:economics/10'),
  ('dom:science.economics', 'obj:economic_competition', 'world:economics/10');
