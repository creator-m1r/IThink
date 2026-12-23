-- Общий провод-словарь: канонические сигналы для соединения модулей дорожки w.
CREATE TABLE IF NOT EXISTS rita_el_idea (
  id VARCHAR(32) PRIMARY KEY,
  element TEXT NOT NULL,
  idea TEXT NOT NULL,
  transfer TEXT NOT NULL,
  applied TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_el_ground (
  domain VARCHAR(64) NOT NULL,
  alias VARCHAR(80) NOT NULL,
  canonical VARCHAR(32) NOT NULL,
  PRIMARY KEY (domain, alias)
);
REPLACE INTO rita_el_idea (id, element, idea, transfer, applied) VALUES
  ('a2_w_24', 'общий провод', 'одна точка отсчёта для сигналов разных узлов', 'локальные имена сводятся к каноническому словарю; конфликт не скрывается и становится Z', 'el_ground');
REPLACE INTO rita_el_ground (domain, alias, canonical) VALUES
  ('common', 'Q', 'Q'),
  ('common', 'решение', 'Q'),
  ('common', 'ответ', 'Q'),
  ('common', 'decision', 'Q'),
  ('common', 'Y', 'Y'),
  ('common', 'вывод', 'Y'),
  ('common', 'результат', 'Y'),
  ('common', 'result', 'Y'),
  ('common', 'VETO', 'VETO'),
  ('common', 'вето', 'VETO'),
  ('common', 'запрет', 'VETO'),
  ('common', 'Z', 'Z'),
  ('common', 'не знаю', 'Z'),
  ('common', 'неизвестно', 'Z'),
  ('conversation', 'уверенность', 'Q'),
  ('engineering', 'безопасность', 'VETO');
