-- Выученные веса выбора смысла (Т5, php Rita/tools/sense-train.php --write, 2026-11-02; руками не править — переобучить).
--   учебная 80.2 % → 84.4 %, проверочная 85.3 % → 89.2 %, экзамен 82.4 % → 88.0 %
REPLACE INTO rita_order (tbl, version, n, key_name, dir) VALUES ('sense.weight', 1, 1, 'dom', 1);
REPLACE INTO rita_order (tbl, version, n, key_name, dir) VALUES ('sense.weight', 1, 2, 'unit', 1);
REPLACE INTO rita_order (tbl, version, n, key_name, dir) VALUES ('sense.weight', 1, 3, 'dep', 1);
REPLACE INTO rita_order (tbl, version, n, key_name, dir) VALUES ('sense.weight', 1, 4, 'nbr', 1);
REPLACE INTO rita_order (tbl, version, n, key_name, dir) VALUES ('sense.weight', 1, 5, 'nbrdom', 1);
REPLACE INTO rita_order (tbl, version, n, key_name, dir) VALUES ('sense.weight', 1, 6, 'stem', 0.5);
REPLACE INTO rita_order (tbl, version, n, key_name, dir) VALUES ('sense.weight', 1, 7, 'attn', 0.5);
REPLACE INTO rita_order (tbl, version, n, key_name, dir) VALUES ('sense.weight', 1, 8, 'act', 0);
-- Роды понятий-областей (D-672m): «в программировании», «в статистике» — область реплики для выбора значения слова (RitaSense).
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('sense.field_genus', 1, 1, 'obj:science', 'genus', 'наука'),
  ('sense.field_genus', 1, 2, 'obj:activity', 'genus', 'деятельность'),
  ('sense.field_genus', 1, 3, 'obj:art', 'genus', 'искусство'),
  ('sense.field_genus', 1, 4, 'obj:craft', 'genus', 'ремесло'),
  ('sense.field_genus', 1, 5, 'obj:sport', 'genus', 'спорт');
