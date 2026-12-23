-- Общие понятия, задача 30: связи между понятиями и события с причинами.
-- Результат — следствие (роль), у решения есть преимущества, недостатки, условие и результат;
-- выбор сравнивает преимущества и недостатки; случай и риск характеризуются вероятностью.
-- События: изменение условий меняет результат, забытое правило ведёт к ошибке, найденную ошибку
-- исправляют, выбор и применение способа приводят к цели, поломка части приносит вред, защита его уменьшает.
-- Формат — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:ideas/30'.
-- Новых понятий файл не создаёт: все они есть в 10-notions.sql, 20-practical-notions.sql и других ветвях.

DELETE FROM rita_relation WHERE source = 'world:ideas/30';
DELETE FROM rita_event WHERE source = 'world:ideas/30';
DELETE FROM rita_causal WHERE source = 'world:ideas/30';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:result_notion', 'is_a', 'obj:consequence', NULL, 2, 'kb', 'world:ideas/30', 'kb'),
  ('obj:problem_solution', 'has_part', 'obj:advantage', NULL, 2, 'kb', 'world:ideas/30', 'kb'),
  ('obj:problem_solution', 'has_part', 'obj:drawback', NULL, 3, 'kb', 'world:ideas/30', 'kb'),
  ('obj:problem_solution', 'has_part', 'obj:result_notion', NULL, 4, 'kb', 'world:ideas/30', 'kb'),
  ('obj:problem_solution', 'has_part', 'obj:condition', NULL, 5, 'kb', 'world:ideas/30', 'kb'),
  ('obj:choice', 'has_part', 'obj:advantage', NULL, 6, 'kb', 'world:ideas/30', 'kb'),
  ('obj:choice', 'has_part', 'obj:drawback', NULL, 7, 'kb', 'world:ideas/30', 'kb'),
  ('obj:chance', 'has_quality', 'obj:probability', NULL, 8, 'kb', 'world:ideas/30', 'kb'),
  ('obj:risk', 'has_quality', 'obj:probability', NULL, 9, 'kb', 'world:ideas/30', 'kb'),
  ('obj:similarity', 'used_for', 'act:think', NULL, 10, 'kb', 'world:ideas/30', 'kb'),
  ('obj:difference', 'used_for', 'act:think', NULL, 11, 'kb', 'world:ideas/30', 'kb'),
  ('obj:cause_notion', 'used_for', 'act:think', NULL, 12, 'kb', 'world:ideas/30', 'kb'),
  ('obj:consequence', 'used_for', 'act:think', NULL, 13, 'kb', 'world:ideas/30', 'kb'),
  ('obj:influence', 'used_for', 'act:think', NULL, 14, 'kb', 'world:ideas/30', 'kb'),
  ('obj:goal_notion', 'used_for', 'act:work', NULL, 15, 'kb', 'world:ideas/30', 'kb'),
  ('obj:condition', 'used_for', 'act:work', NULL, 16, 'kb', 'world:ideas/30', 'kb'),
  ('obj:method', 'used_for', 'act:work', NULL, 17, 'kb', 'world:ideas/30', 'kb'),
  ('obj:rule_notion', 'used_for', 'act:work', NULL, 18, 'kb', 'world:ideas/30', 'kb'),
  ('obj:protection_notion', 'used_for', 'act:work', NULL, 19, 'kb', 'world:ideas/30', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:ideas_conditions_change', 'obj:condition', 'pl', 'меняться', '', 0, NULL, 'world:ideas/30'),
  ('ev:ideas_result_changes', 'obj:result_notion', 'sg', 'меняться', '', 0, NULL, 'world:ideas/30'),
  ('ev:ideas_rule_forgotten', 'word:кто-то', 'sg', 'забывать/забыть', 'правило:acc_sg', 0, NULL, 'world:ideas/30'),
  ('ev:ideas_error_appears', 'obj:error_notion', 'sg', 'появляться/появиться', '', 0, NULL, 'world:ideas/30'),
  ('ev:ideas_error_found', 'obj:error_notion', 'sg', 'находиться/найтись', '', 0, NULL, 'world:ideas/30'),
  ('ev:ideas_error_cause_found', 'obj:cause_notion', 'sg', 'обнаруживаться/обнаружиться', 'ошибка:gen_sg', 0, NULL, 'world:ideas/30'),
  ('ev:ideas_error_fixed', 'word:кто-то', 'sg', 'исправлять/исправить', 'ошибка:acc_sg', 0, NULL, 'world:ideas/30'),
  ('ev:ideas_goal_set', 'word:кто-то', 'sg', 'ставить/поставить', 'цель:acc_sg', 0, NULL, 'world:ideas/30'),
  ('ev:ideas_method_chosen', 'word:кто-то', 'sg', 'выбирать/выбрать', 'способ:acc_sg', 0, NULL, 'world:ideas/30'),
  ('ev:ideas_method_applied', 'word:кто-то', 'sg', 'применять/применить', 'способ:acc_sg', 0, NULL, 'world:ideas/30'),
  ('ev:ideas_goal_achieved', 'word:кто-то', 'sg', 'достигать', 'цель:acc_sg', 0, NULL, 'world:ideas/30'),
  ('ev:ideas_part_breaks', 'obj:part_notion', 'sg', 'ломаться/сломаться', '', 0, 'сломанный', 'world:ideas/30'),
  ('ev:ideas_harm_appears', 'obj:harm_notion', 'sg', 'появляться/появиться', '', 0, NULL, 'world:ideas/30'),
  ('ev:ideas_protection_works', 'obj:protection_notion', 'sg', 'работать', '', 0, NULL, 'world:ideas/30'),
  ('ev:ideas_harm_reduced', 'obj:harm_notion', 'sg', 'уменьшаться/уменьшиться', '', 0, NULL, 'world:ideas/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:ideas_conditions_change', 'ev:ideas_result_changes', 1, 'world:ideas/30'),
  ('ev:ideas_rule_forgotten', 'ev:ideas_error_appears', 2, 'world:ideas/30'),
  ('ev:ideas_error_appears', 'ev:ideas_error_found', 3, 'world:ideas/30'),
  ('ev:ideas_error_found', 'ev:ideas_error_cause_found', 4, 'world:ideas/30'),
  ('ev:ideas_error_cause_found', 'ev:ideas_error_fixed', 5, 'world:ideas/30'),
  ('ev:ideas_goal_set', 'ev:ideas_method_chosen', 6, 'world:ideas/30'),
  ('ev:ideas_method_chosen', 'ev:ideas_method_applied', 7, 'world:ideas/30'),
  ('ev:ideas_method_applied', 'ev:ideas_goal_achieved', 8, 'world:ideas/30'),
  ('ev:ideas_part_breaks', 'ev:ideas_harm_appears', 9, 'world:ideas/30'),
  ('ev:ideas_harm_appears', 'ev:ideas_protection_works', 10, 'world:ideas/30'),
  ('ev:ideas_protection_works', 'ev:ideas_harm_reduced', 11, 'world:ideas/30');
