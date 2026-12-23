-- Сомнения дорожки права, найденные при чтении прежних данных.
DELETE FROM rita_doubt WHERE source = 'world:doubts/law';
REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES
  ('d:law:grammar-170-investigation', 'link', 'уголовный расследование (obj:investigation)', 'Существительное «расследование» женского рода, поэтому определение и форма имени не согласованы.', 'kept', 'Rita/kb/world/science/law/170-concepts-and-links.sql', 'лексическая форма понятия', 'open', NULL, 'law', '2026-11-02', 'world:doubts/law'),
  ('d:law:grammar-170-sale-contract', 'link', 'купля-продажа договор (obj:sale_contract)', 'В русском юридическом термине нормативна форма «договор купли-продажи», а не обратный порядок слов.', 'kept', 'Rita/kb/world/science/law/170-concepts-and-links.sql', 'лексическая форма понятия', 'open', NULL, 'law', '2026-11-02', 'world:doubts/law');
