-- Экономика: новые понятия дисциплины, раунд 14, задача 1.
-- Метка строк — source = 'world:economics/110'. Источники: Большая российская
-- энциклопедия, статьи «Микроэкономика», «Макроэкономика», «Олигополия»,
-- «Дефляция», «Акция», «Облигация»; учебник «Обществознание», 8 класс.

DELETE FROM rita_concept WHERE source = 'world:economics/110';
DELETE FROM rita_relation WHERE source = 'world:economics/110';
DELETE FROM rita_essence WHERE source = 'world:economics/110';
DELETE FROM rita_domain_member WHERE source = 'world:economics/110';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:microeconomics', 'object', 'наука', 'микроэкономический', '', 'f', 'kb', 'world:economics/110', 'kb', NULL),
  ('obj:macroeconomics', 'object', 'наука', 'макроэкономический', '', 'f', 'kb', 'world:economics/110', 'kb', NULL),
  ('obj:economic_household', 'object', 'домохозяйство', 'экономический', '', 'n', 'kb', 'world:economics/110', 'kb', NULL),
  ('obj:oligopoly', 'object', 'рынок', 'олигополистический', '', 'm', 'kb', 'world:economics/110', 'kb', NULL),
  ('obj:perfect_competition', 'object', 'конкуренция', 'совершенный', '', 'f', 'kb', 'world:economics/110', 'kb', NULL),
  ('obj:revenue', 'object', 'выручка', '', '', 'f', 'kb', 'world:economics/110', 'kb', NULL),
  ('obj:national_income', 'object', 'доход', 'национальный', '', 'm', 'kb', 'world:economics/110', 'kb', NULL),
  ('obj:deflation', 'object', 'дефляция', '', '', 'f', 'kb', 'world:economics/110', 'kb', NULL),
  ('obj:stagflation', 'object', 'стагфляция', '', '', 'f', 'kb', 'world:economics/110', 'kb', NULL),
  ('obj:liquidity', 'object', 'ликвидность', '', '', 'f', 'kb', 'world:economics/110', 'kb', NULL),
  ('obj:bankruptcy', 'object', 'банкротство', '', '', 'n', 'kb', 'world:economics/110', 'kb', NULL),
  ('obj:economic_bond', 'object', 'облигация', '', '', 'f', 'kb', 'world:economics/110', 'kb', NULL),
  ('obj:dividend', 'object', 'дивиденд', '', '', 'm', 'kb', 'world:economics/110', 'kb', NULL),
  ('obj:export', 'object', 'экспорт', '', '', 'm', 'kb', 'world:economics/110', 'kb', NULL),
  ('obj:import', 'object', 'импорт', '', '', 'm', 'kb', 'world:economics/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:microeconomics', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:economics/110', 'kb'),
  ('obj:macroeconomics', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:economics/110', 'kb'),
  ('obj:economic_household', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:economics/110', 'kb'),
  ('obj:oligopoly', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:economics/110', 'kb'),
  ('obj:perfect_competition', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/110', 'kb'),
  ('obj:revenue', 'is_a', 'obj:income', NULL, 1, 'kb', 'world:economics/110', 'kb'),
  ('obj:national_income', 'is_a', 'obj:income', NULL, 1, 'kb', 'world:economics/110', 'kb'),
  ('obj:deflation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/110', 'kb'),
  ('obj:stagflation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/110', 'kb'),
  ('obj:liquidity', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/110', 'kb'),
  ('obj:bankruptcy', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/110', 'kb'),
  ('obj:economic_bond', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:economics/110', 'kb'),
  ('obj:dividend', 'is_a', 'obj:income', NULL, 1, 'kb', 'world:economics/110', 'kb'),
  ('obj:export', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/110', 'kb'),
  ('obj:import', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/110', 'kb');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:microeconomics', 'part_of', 'obj:economics', NULL, 1, 'kb', 'world:economics/110', 'kb'),
  ('obj:macroeconomics', 'part_of', 'obj:economics', NULL, 2, 'kb', 'world:economics/110', 'kb'),
  ('obj:economic_household', 'part_of', 'obj:economics', NULL, 3, 'kb', 'world:economics/110', 'kb'),
  ('obj:oligopoly', 'part_of', 'obj:market', NULL, 1, 'kb', 'world:economics/110', 'kb'),
  ('obj:perfect_competition', 'part_of', 'obj:market', NULL, 2, 'kb', 'world:economics/110', 'kb'),
  ('obj:national_income', 'part_of', 'obj:economics', NULL, 4, 'kb', 'world:economics/110', 'kb'),
  ('obj:deflation', 'part_of', 'obj:economics', NULL, 5, 'kb', 'world:economics/110', 'kb'),
  ('obj:stagflation', 'part_of', 'obj:economics', NULL, 6, 'kb', 'world:economics/110', 'kb'),
  ('obj:liquidity', 'part_of', 'obj:economics', NULL, 7, 'kb', 'world:economics/110', 'kb'),
  ('obj:bankruptcy', 'part_of', 'obj:economics', NULL, 8, 'kb', 'world:economics/110', 'kb'),
  ('obj:economic_bond', 'part_of', 'obj:trade', NULL, 2, 'kb', 'world:economics/110', 'kb'),
  ('obj:export', 'part_of', 'obj:trade', NULL, 3, 'kb', 'world:economics/110', 'kb'),
  ('obj:import', 'part_of', 'obj:trade', NULL, 4, 'kb', 'world:economics/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:microeconomics', 1, 'essential', 'is_a', 'obj:science', 'микроэкономическая наука — раздел экономической науки о решениях отдельных потребителей, предприятий и рынков', 'world:economics/110'),
  ('obj:microeconomics', 2, 'fact', 'fact', '', 'Микроэкономика изучает, как цены и стимулы влияют на выбор участников рынка.', 'world:economics/110'),
  ('obj:macroeconomics', 1, 'essential', 'is_a', 'obj:science', 'макроэкономическая наука — раздел экономической науки о хозяйстве страны или мира в целом', 'world:economics/110'),
  ('obj:macroeconomics', 2, 'fact', 'fact', '', 'Макроэкономика изучает производство, занятость, инфляцию и экономический рост.', 'world:economics/110'),
  ('obj:economic_household', 1, 'essential', 'is_a', 'obj:group_people', 'экономическое домохозяйство — группа людей, совместно принимающая решения о доходах, расходах и потреблении', 'world:economics/110'),
  ('obj:economic_household', 2, 'fact', 'fact', '', 'Домохозяйство может предлагать труд, получать доход и покупать товары и услуги.', 'world:economics/110'),
  ('obj:oligopoly', 1, 'essential', 'is_a', 'obj:place', 'олигополистический рынок — рынок, на котором предложение контролируют несколько крупных продавцов', 'world:economics/110'),
  ('obj:oligopoly', 2, 'fact', 'fact', '', 'Решения одного крупного продавца на олигополистическом рынке могут влиять на решения других продавцов.', 'world:economics/110'),
  ('obj:perfect_competition', 1, 'essential', 'is_a', 'obj:activity', 'совершенная конкуренция — модель рынка с множеством продавцов и покупателей и одинаковым товаром', 'world:economics/110'),
  ('obj:perfect_competition', 2, 'fact', 'fact', '', 'В модели совершенной конкуренции отдельный продавец не может один установить рыночную цену.', 'world:economics/110'),
  ('obj:revenue', 1, 'essential', 'is_a', 'obj:income', 'выручка — доход от продажи товаров или услуг до вычета расходов', 'world:economics/110'),
  ('obj:revenue', 2, 'fact', 'fact', '', 'Выручку предприятия рассчитывают по стоимости проданных товаров и услуг.', 'world:economics/110'),
  ('obj:national_income', 1, 'essential', 'is_a', 'obj:income', 'национальный доход — совокупный доход, полученный владельцами факторов производства в экономике страны за период', 'world:economics/110'),
  ('obj:national_income', 2, 'fact', 'fact', '', 'Национальный доход включает доходы от труда, капитала, земли и предпринимательства.', 'world:economics/110'),
  ('obj:deflation', 1, 'essential', 'is_a', 'obj:activity', 'дефляция — устойчивое снижение общего уровня цен в экономике', 'world:economics/110'),
  ('obj:deflation', 2, 'fact', 'fact', '', 'Дефляция может сопровождаться сокращением расходов и производства, если покупатели откладывают покупки.', 'world:economics/110'),
  ('obj:stagflation', 1, 'essential', 'is_a', 'obj:activity', 'стагфляция — сочетание слабого экономического роста, высокой инфляции и безработицы', 'world:economics/110'),
  ('obj:stagflation', 2, 'fact', 'fact', '', 'При стагфляции рост цен происходит одновременно с низкой деловой активностью.', 'world:economics/110'),
  ('obj:liquidity', 1, 'essential', 'is_a', 'obj:quantity', 'ликвидность — способность актива быстро превращаться в деньги без значительной потери стоимости', 'world:economics/110'),
  ('obj:liquidity', 2, 'fact', 'fact', '', 'Деньги обычно считают наиболее ликвидным активом.', 'world:economics/110'),
  ('obj:bankruptcy', 1, 'essential', 'is_a', 'obj:notion', 'банкротство — установленная процедура признания неспособности должника исполнять денежные обязательства', 'world:economics/110'),
  ('obj:bankruptcy', 2, 'fact', 'fact', '', 'Банкротство связано с невозможностью должника полностью и своевременно рассчитаться с кредиторами.', 'world:economics/110'),
  ('obj:economic_bond', 1, 'essential', 'is_a', 'obj:thing', 'облигация — ценная бумага, удостоверяющая долг эмитента перед владельцем', 'world:economics/110'),
  ('obj:economic_bond', 2, 'fact', 'fact', '', 'По облигации эмитент обычно обязан вернуть номинальную стоимость и выплатить доход на установленных условиях.', 'world:economics/110'),
  ('obj:dividend', 1, 'essential', 'is_a', 'obj:income', 'дивиденд — часть прибыли акционерного общества, распределённая между владельцами акций', 'world:economics/110'),
  ('obj:dividend', 2, 'fact', 'fact', '', 'Размер дивиденда зависит от решения о распределении прибыли и числа принадлежащих акций.', 'world:economics/110'),
  ('obj:export', 1, 'essential', 'is_a', 'obj:activity', 'экспорт — вывоз товаров или услуг из страны для продажи или использования за рубежом', 'world:economics/110'),
  ('obj:export', 2, 'fact', 'fact', '', 'Стоимость экспорта входит в расчёт внешней торговли страны.', 'world:economics/110'),
  ('obj:import', 1, 'essential', 'is_a', 'obj:activity', 'импорт — ввоз товаров или услуг в страну для покупки или использования внутри неё', 'world:economics/110'),
  ('obj:import', 2, 'fact', 'fact', '', 'Стоимость импорта учитывают при расчёте торгового сальдо страны.', 'world:economics/110');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:microeconomics', 'world:economics/110'),
  ('dom:science.economics', 'obj:macroeconomics', 'world:economics/110'),
  ('dom:science.economics', 'obj:economic_household', 'world:economics/110'),
  ('dom:science.economics', 'obj:oligopoly', 'world:economics/110'),
  ('dom:science.economics', 'obj:perfect_competition', 'world:economics/110'),
  ('dom:science.economics', 'obj:revenue', 'world:economics/110'),
  ('dom:science.economics', 'obj:national_income', 'world:economics/110'),
  ('dom:science.economics', 'obj:deflation', 'world:economics/110'),
  ('dom:science.economics', 'obj:stagflation', 'world:economics/110'),
  ('dom:science.economics', 'obj:liquidity', 'world:economics/110'),
  ('dom:science.economics', 'obj:bankruptcy', 'world:economics/110'),
  ('dom:science.economics', 'obj:share', 'world:economics/110'),
  ('dom:science.economics', 'obj:economic_bond', 'world:economics/110'),
  ('dom:science.economics', 'obj:dividend', 'world:economics/110'),
  ('dom:science.economics', 'obj:export', 'world:economics/110'),
  ('dom:science.economics', 'obj:import', 'world:economics/110');
