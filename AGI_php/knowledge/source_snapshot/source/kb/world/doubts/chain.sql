-- Противоречия своих правил правилам людей (собирается php Rita/tools/chain.php — руками не править).
DELETE FROM rita_doubt WHERE source = 'world:doubts/chain';
REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES
  ('d:chain:has_part<=has_part.fwd+has_part', 'rule', 'правило людей h:part_transitive (has_part<=has_part.fwd+has_part) не подтверждается данными Риты', 'применимо 1907 раз, подтвердилось 82 (достоверность 0.043): данные Риты не подтверждают правило людей — в базу сомнений', 'kept', 'rita_rule_human h:part_transitive; прогон run:20261102-192439 (php Rita/tools/chain.php)', 'исключения — другой слой (виды с собственными умениями) или ошибки данных', 'open', NULL, 'r', '2026-11-02', 'world:doubts/chain');
