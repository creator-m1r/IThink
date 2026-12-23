-- Правила решения задач, выведенные Ритой из задачника по ответам учебных задач (STaR, D-542m, D-567m).
-- Выход шифра Rita/learn/star/1-star.cipher (stLearn); пересчёт: stLearn(книга, отчёт, память). Подпись — единицы данных
-- (упорядоченные) → единица искомой; правило — вычисление над числами задачи по порядку единиц.
CREATE TABLE IF NOT EXISTS rita_star_rule (sig TEXT PRIMARY KEY, rule TEXT, expr TEXT, source TEXT, at TEXT);
REPLACE INTO rita_star_rule (sig, rule, expr, source, at) VALUES
  ('%,Дж->Дж', '{"k":2,"i":1,"j":0,"l":0,"o":"\/","p":"","s":"*","sv":100}', '(x1/x0)*100', 'Rita/learn/mechanics/tasks.json', '2026-11-17'),
  (',Н,м->Па', '{"k":3,"i":0,"j":1,"l":2,"o":"*","p":"\/","s":"\/","sv":2}', '((x0*x1)/x2)/2', 'Rita/learn/mechanics/tasks.json', '2026-11-17'),
  (',кг,м3->кг/м³', '{"k":3,"i":0,"j":1,"l":2,"o":"-","p":"\/","s":"*","sv":2}', '((x0-x1)/x2)*2', 'Rita/learn/mechanics/tasks.json', '2026-11-17'),
  ('Дж,Дж->%', '{"k":2,"i":0,"j":1,"l":0,"o":"\/","p":"","s":"*","sv":100}', '(x0/x1)*100', 'Rita/learn/mechanics/tasks.json', '2026-11-17'),
  ('Дж,с->Вт', '{"k":2,"i":0,"j":1,"l":0,"o":"\/","p":"","s":"","sv":0}', '(x0/x1)', 'Rita/learn/mechanics/tasks.json', '2026-11-17'),
  ('Н,Н·м->м', '{"k":2,"i":1,"j":0,"l":0,"o":"\/","p":"","s":"","sv":0}', '(x1/x0)', 'Rita/learn/mechanics/tasks.json', '2026-11-17'),
  ('Н,м,м->Н', '{"k":3,"i":0,"j":1,"l":2,"o":"*","p":"\/","s":"","sv":0}', '((x0*x1)/x2)', 'Rita/learn/mechanics/tasks.json', '2026-11-17'),
  ('Н,м->Н·м', '{"k":2,"i":0,"j":1,"l":0,"o":"*","p":"","s":"","sv":0}', '(x0*x1)', 'Rita/learn/mechanics/tasks.json', '2026-11-17'),
  ('Н,см,см->Н', '{"k":3,"i":0,"j":1,"l":2,"o":"*","p":"\/","s":"","sv":0}', '((x0*x1)/x2)', 'Rita/learn/mechanics/tasks.json', '2026-11-17'),
  ('Н·м,м->Н', '{"k":2,"i":0,"j":1,"l":0,"o":"\/","p":"","s":"","sv":0}', '(x0/x1)', 'Rita/learn/mechanics/tasks.json', '2026-11-17'),
  ('кг,м->Дж', '{"k":2,"i":0,"j":1,"l":0,"o":"*","p":"","s":"*","sv":9.8}', '(x0*x1)*9.8', 'Rita/learn/mechanics/tasks.json', '2026-11-17');
