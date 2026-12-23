-- Экономика: дополнительные значения и связи для понятий о рынках, бедности, деньгах и торговле, задача lw-economics-33.
-- Метка строк — source = 'world:economics/520'.

DELETE FROM rita_relation WHERE source = 'world:economics/520';
DELETE FROM rita_essence WHERE source = 'world:economics/520';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:club_good', 'used_for', 'act:buy', NULL, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:club_good', 'has_quality', 'obj:quantity', NULL, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:monopsony', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:bilateral_monopoly', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:contestable_market', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:poverty_gap', 'has_quality', 'obj:quantity', NULL, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:multidimensional_poverty', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:phillips_curve', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:okuns_law', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:seigniorage', 'made_of', 'obj:money', NULL, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:currency_board', 'has_part', 'obj:currency', 1, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:terms_of_trade', 'has_quality', 'obj:quantity', NULL, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:terms_of_trade', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:capital_flight', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:remittance', 'made_of', 'obj:money', NULL, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:trade_creation', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:trade_diversion', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:debt_service', 'has_quality', 'obj:quantity', NULL, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:debt_service', 'used_for', 'act:plan', NULL, 2, 'kb', 'world:economics/520', 'kb'),
  ('obj:money_multiplier', 'has_quality', 'obj:quantity', NULL, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:money_multiplier', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:natural_rate_unemployment', 'has_quality', 'obj:quantity', NULL, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:natural_rate_unemployment', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/520', 'kb'),
  ('obj:poverty', 'has_part', 'obj:poverty_gap', 1, 3, 'kb', 'world:economics/520', 'kb'),
  ('obj:trade', 'has_part', 'obj:terms_of_trade', 1, 5, 'kb', 'world:economics/520', 'kb'),
  ('obj:trade', 'has_part', 'obj:trade_creation', 1, 6, 'kb', 'world:economics/520', 'kb'),
  ('obj:trade', 'has_part', 'obj:trade_diversion', 1, 7, 'kb', 'world:economics/520', 'kb'),
  ('obj:money_supply', 'has_part', 'obj:money_multiplier', 1, 2, 'kb', 'world:economics/520', 'kb'),
  ('obj:unemployment', 'has_part', 'obj:natural_rate_unemployment', 1, 2, 'kb', 'world:economics/520', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:club_good', 3, 'fact', 'fact', '', 'Клубное благо можно предоставлять по правилам членства и исключать из пользования тех, кто не имеет доступа.', 'world:economics/520'),
  ('obj:monopsony', 3, 'fact', 'fact', '', 'Монопсония может снижать цену ресурса по сравнению с конкурентным рынком покупателей.', 'world:economics/520'),
  ('obj:bilateral_monopoly', 3, 'fact', 'fact', '', 'Двусторонняя монополия объединяет монополию продавца и монопсонию покупателя.', 'world:economics/520'),
  ('obj:contestable_market', 3, 'fact', 'fact', '', 'Оспариваемый рынок может сохранять низкую прибыль из-за угрозы быстрого входа новых фирм.', 'world:economics/520'),
  ('obj:poverty_gap', 3, 'fact', 'fact', '', 'Нулевой бедностный разрыв означает отсутствие среднего разрыва доходов бедных до черты бедности.', 'world:economics/520'),
  ('obj:multidimensional_poverty', 3, 'fact', 'fact', '', 'Индекс многомерной бедности объединяет несколько видов лишений в одном показателе.', 'world:economics/520'),
  ('obj:phillips_curve', 3, 'fact', 'fact', '', 'Долгосрочная кривая Филлипса в стандартной теории не задаёт устойчивый компромисс между инфляцией и безработицей.', 'world:economics/520'),
  ('obj:okuns_law', 3, 'fact', 'fact', '', 'Коэффициент закона Окуна различается между странами и периодами.', 'world:economics/520'),
  ('obj:seigniorage', 3, 'fact', 'fact', '', 'Эмиссионный доход возникает потому, что стоимость выпуска денег превышает затраты их создания.', 'world:economics/520'),
  ('obj:currency_board', 3, 'fact', 'fact', '', 'Валютный совет обычно требует поддерживать фиксированный курс национальной валюты к резервной валюте.', 'world:economics/520'),
  ('obj:terms_of_trade', 3, 'fact', 'fact', '', 'Падение торгового условия означает, что за единицу экспорта можно приобрести меньше импорта.', 'world:economics/520'),
  ('obj:capital_flight', 3, 'fact', 'fact', '', 'Капитальный отток может увеличить спрос на иностранную валюту.', 'world:economics/520'),
  ('obj:remittance', 3, 'fact', 'fact', '', 'Денежный перевод обычно направляют без непосредственного обмена на товар со стороны получателя.', 'world:economics/520'),
  ('obj:trade_creation', 3, 'fact', 'fact', '', 'Создание торговли повышает специализацию участников объединения, если новые поставки дешевле прежнего производства.', 'world:economics/520'),
  ('obj:trade_diversion', 3, 'fact', 'fact', '', 'Отклонение торговли может снизить выгоду от соглашения, если поставщик внутри объединения менее эффективен.', 'world:economics/520'),
  ('obj:debt_service', 3, 'fact', 'fact', '', 'Обслуживание долга включает процентные платежи и возврат основной суммы обязательства.', 'world:economics/520'),
  ('obj:money_multiplier', 3, 'fact', 'fact', '', 'Рост отношения резервов банков к депозитам обычно уменьшает денежный мультипликатор.', 'world:economics/520'),
  ('obj:natural_rate_unemployment', 3, 'fact', 'fact', '', 'Естественный уровень безработицы включает фрикционную и структурную безработицу.', 'world:economics/520');
