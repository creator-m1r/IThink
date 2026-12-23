-- Экономика: связи понятий и новый термин «вклад».
-- Понятия экономики уже заведены в обществе и в 10-concepts.sql; здесь они включаются
-- в ветвь науки, получают связи между собой, а новые строки имеют метку world:economics/20.
-- Источники: Большая российская энциклопедия, статьи «Вклад», «Банк», «Деньги»;
-- обществознание, 8 класс.

DELETE FROM rita_concept WHERE source = 'world:economics/20';
DELETE FROM rita_relation WHERE source = 'world:economics/20';
DELETE FROM rita_essence WHERE source = 'world:economics/20';
DELETE FROM rita_domain_member WHERE source = 'world:economics/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:deposit', 'object', 'вклад', '', '', 'm', 'kb', 'world:economics/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:deposit', 'is_a', 'obj:money', NULL, 1, 'kb', 'world:economics/20', 'kb'),
  ('obj:deposit', 'part_of', 'obj:economics', NULL, 1, 'kb', 'world:economics/20', 'kb'),
  ('obj:economics', 'has_part', 'obj:economy', NULL, 1, 'kb', 'world:economics/20', 'kb'),
  ('obj:economics', 'has_part', 'obj:money', NULL, 2, 'kb', 'world:economics/20', 'kb'),
  ('obj:economics', 'has_part', 'obj:market', NULL, 3, 'kb', 'world:economics/20', 'kb'),
  ('obj:economics', 'has_part', 'obj:goods', NULL, 4, 'kb', 'world:economics/20', 'kb'),
  ('obj:economics', 'has_part', 'obj:service', NULL, 5, 'kb', 'world:economics/20', 'kb'),
  ('obj:economics', 'has_part', 'obj:production', NULL, 6, 'kb', 'world:economics/20', 'kb'),
  ('obj:economics', 'has_part', 'obj:trade', NULL, 7, 'kb', 'world:economics/20', 'kb'),
  ('obj:economics', 'has_part', 'obj:enterprise', NULL, 8, 'kb', 'world:economics/20', 'kb'),
  ('obj:economics', 'has_part', 'obj:bank', NULL, 9, 'kb', 'world:economics/20', 'kb'),
  ('obj:economics', 'has_part', 'obj:credit', NULL, 10, 'kb', 'world:economics/20', 'kb'),
  ('obj:economics', 'has_part', 'obj:deposit', NULL, 11, 'kb', 'world:economics/20', 'kb'),
  ('obj:economics', 'has_part', 'obj:interest_rate', NULL, 12, 'kb', 'world:economics/20', 'kb'),
  ('obj:economics', 'has_part', 'obj:inflation', NULL, 13, 'kb', 'world:economics/20', 'kb'),
  ('obj:economics', 'has_part', 'obj:tax', NULL, 14, 'kb', 'world:economics/20', 'kb'),
  ('obj:economics', 'has_part', 'obj:family_budget', NULL, 15, 'kb', 'world:economics/20', 'kb'),
  ('obj:economics', 'has_part', 'obj:income', NULL, 16, 'kb', 'world:economics/20', 'kb'),
  ('obj:economics', 'has_part', 'obj:expense', NULL, 17, 'kb', 'world:economics/20', 'kb'),
  ('obj:economics', 'has_part', 'obj:wage', NULL, 18, 'kb', 'world:economics/20', 'kb'),
  ('obj:economics', 'has_part', 'obj:profit', NULL, 19, 'kb', 'world:economics/20', 'kb'),
  ('obj:economics', 'has_part', 'obj:currency', NULL, 20, 'kb', 'world:economics/20', 'kb'),
  ('obj:economics', 'has_part', 'obj:economic_competition', NULL, 21, 'kb', 'world:economics/20', 'kb'),
  ('obj:bank', 'has_part', 'obj:deposit', NULL, 1, 'kb', 'world:economics/20', 'kb'),
  ('obj:bank', 'used_for', 'act:work', NULL, 1, 'kb', 'world:economics/20', 'kb'),
  ('obj:enterprise', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:economics/20', 'kb'),
  ('obj:production', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:economics/20', 'kb'),
  ('obj:goods', 'part_of', 'obj:supply', NULL, 1, 'kb', 'world:economics/20', 'kb'),
  ('obj:service', 'part_of', 'obj:supply', NULL, 2, 'kb', 'world:economics/20', 'kb'),
  ('obj:price', 'part_of', 'obj:market', NULL, 1, 'kb', 'world:economics/20', 'kb'),
  ('obj:demand', 'part_of', 'obj:market', NULL, 2, 'kb', 'world:economics/20', 'kb'),
  ('obj:supply', 'part_of', 'obj:market', NULL, 3, 'kb', 'world:economics/20', 'kb'),
  ('obj:tax', 'part_of', 'obj:economy', NULL, 1, 'kb', 'world:economics/20', 'kb'),
  ('obj:family_budget', 'has_part', 'obj:income', NULL, 1, 'kb', 'world:economics/20', 'kb'),
  ('obj:family_budget', 'has_part', 'obj:expense', NULL, 2, 'kb', 'world:economics/20', 'kb'),
  ('obj:profit', 'has_quality', 'obj:income', NULL, 1, 'kb', 'world:economics/20', 'kb'),
  ('obj:wage', 'has_quality', 'obj:income', NULL, 1, 'kb', 'world:economics/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:deposit', 1, 'essential', 'is_a', 'obj:money', 'вклад — деньги, переданные банку на хранение или для получения дохода по условиям договора', 'world:economics/20'),
  ('obj:deposit', 2, 'fact', 'fact', '', 'Банк возвращает вклад на условиях, установленных договором с вкладчиком.', 'world:economics/20'),
  ('obj:deposit', 3, 'fact', 'fact', '', 'Процентная ставка по вкладу определяет доход вкладчика за установленный период.', 'world:economics/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:economy', 'world:economics/20'),
  ('dom:science.economics', 'obj:money', 'world:economics/20'),
  ('dom:science.economics', 'obj:market', 'world:economics/20'),
  ('dom:science.economics', 'obj:goods', 'world:economics/20'),
  ('dom:science.economics', 'obj:service', 'world:economics/20'),
  ('dom:science.economics', 'obj:price', 'world:economics/20'),
  ('dom:science.economics', 'obj:demand', 'world:economics/20'),
  ('dom:science.economics', 'obj:supply', 'world:economics/20'),
  ('dom:science.economics', 'obj:tax', 'world:economics/20'),
  ('dom:science.economics', 'obj:family_budget', 'world:economics/20'),
  ('dom:science.economics', 'obj:bank', 'world:economics/20'),
  ('dom:science.economics', 'obj:credit', 'world:economics/20'),
  ('dom:science.economics', 'obj:deposit', 'world:economics/20'),
  ('dom:science.economics', 'obj:interest_rate', 'world:economics/20'),
  ('dom:science.economics', 'obj:inflation', 'world:economics/20'),
  ('dom:science.economics', 'obj:wage', 'world:economics/20'),
  ('dom:science.economics', 'obj:profit', 'world:economics/20'),
  ('dom:science.economics', 'obj:enterprise', 'world:economics/20'),
  ('dom:science.economics', 'obj:trade', 'world:economics/20'),
  ('dom:science.economics', 'obj:expense', 'world:economics/20'),
  ('dom:science.economics', 'obj:income', 'world:economics/20'),
  ('dom:science.economics', 'obj:production', 'world:economics/20'),
  ('dom:science.economics', 'obj:currency', 'world:economics/20'),
  ('dom:science.economics', 'obj:economic_competition', 'world:economics/20');
