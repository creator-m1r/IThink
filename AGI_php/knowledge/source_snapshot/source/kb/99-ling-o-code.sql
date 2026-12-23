-- Дорожка o: маршруты разговорного разбора и общий код простого языкового слоя.
CREATE TABLE IF NOT EXISTS rita_ling_o_dialog (
  marker TEXT PRIMARY KEY,
  kind VARCHAR(16) NOT NULL,
  priority INTEGER NOT NULL,
  enabled INTEGER NOT NULL,
  condition TEXT NOT NULL,
  effect TEXT NOT NULL,
  example TEXT NOT NULL,
  counter TEXT NOT NULL,
  source TEXT NOT NULL,
  status VARCHAR(16) NOT NULL
);

REPLACE INTO rita_ling_o_dialog
(marker,kind,priority,enabled,condition,effect,example,counter,source,status) VALUES
('морфологический разбор:','word',30,1,'реплика начинается с команды и содержит слово','передаёт хвост порту word и возвращает школьный разбор','морфологический разбор: стол','синтаксический разбор: стол','Русская грамматика 1980; контракт слоя o','ready'),
('синтаксический разбор:','sentence',30,1,'реплика начинается с команды и содержит предложение','передаёт хвост порту sentence и возвращает разбор простого предложения','синтаксический разбор: мастер читает чертёж','морфологический разбор: мастер','Русская грамматика 1980; контракт слоя o','ready'),
('словосочетания в:','phrase',30,1,'реплика начинается с команды и содержит предложение','извлекает подчинительные словосочетания из дерева предложения','словосочетания в: мастер читает чертёж','синтаксический разбор: мастер читает чертёж','Русская грамматика 1980; контракт слоя o','ready');
