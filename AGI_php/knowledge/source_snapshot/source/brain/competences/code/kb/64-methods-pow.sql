-- Степень для расчётных функций из библиотеки методов (D-492m): в формулах методов есть «^».
REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('javascript', 'fn', 'pow', 'Math.pow({1}, {2})', 100, 'float', NULL, 0),
  ('php', 'fn', 'pow', 'pow({1}, {2})', 100, 'float', NULL, 0),
  ('python', 'fn', 'pow', 'math.pow({1}, {2})', 100, 'float', 'import math', 0),
  ('cpp', 'fn', 'pow', 'std::pow({1}, {2})', 100, 'float', NULL, 0),
  ('c', 'fn', 'pow', 'pow({1}, {2})', 100, 'float', NULL, 0),
  ('swift', 'fn', 'pow', 'pow({1}, {2})', 100, 'float', NULL, 0);
