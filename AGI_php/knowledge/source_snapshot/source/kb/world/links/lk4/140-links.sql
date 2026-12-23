-- Дополнительные связи бедных понятий слоя «живое, медицина, Земля, космос», задача 14.
DELETE FROM rita_relation WHERE source = 'world:lk4/140';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:marmot', 'lives_in', 'obj:burrow', NULL, 1, 'kb', 'world:lk4/140', 'kb'),
  ('obj:marmot', 'undergoes', 'obj:hibernation', NULL, 2, 'kb', 'world:lk4/140', 'kb');
