-- Ранний контейнер совместимости: o-clause-person сортируется перед o-clause.
-- Полная семантика и строки правила принадлежат дорожке o; этот файл только
-- делает порядок общего deploy независимым от лексикографической сортировки.
CREATE TABLE IF NOT EXISTS rita_ling_o_clause_rule (
  id VARCHAR(64) PRIMARY KEY,
  layer VARCHAR(24) NOT NULL,
  name TEXT NOT NULL,
  condition TEXT NOT NULL,
  effect TEXT NOT NULL,
  example TEXT NOT NULL,
  counter TEXT NOT NULL,
  source TEXT NOT NULL,
  status VARCHAR(16) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_ling_o_clause_marker (
  group_name VARCHAR(32) NOT NULL,
  value TEXT NOT NULL,
  result VARCHAR(64) NOT NULL,
  source TEXT NOT NULL,
  PRIMARY KEY (group_name, value)
);
