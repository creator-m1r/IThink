-- Теория вероятностей и статистика: задача 20 — связи статистических и комбинаторных понятий.
-- Метка строк — source = 'world:probability/20'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Новые понятия: размах, перестановка, сочетание и факториал.
-- Сведения: школьный курс математики и учебник «Теория вероятностей и математическая статистика».

DELETE FROM rita_concept WHERE source = 'world:probability/20';
DELETE FROM rita_relation WHERE source = 'world:probability/20';
DELETE FROM rita_essence WHERE source = 'world:probability/20';
DELETE FROM rita_domain_member WHERE source = 'world:probability/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:range', 'object', 'размах', '', '', 'm', 'kb', 'world:probability/20', 'kb', NULL),
  ('obj:permutation', 'object', 'перестановка', '', '', 'f', 'kb', 'world:probability/20', 'kb', NULL),
  ('obj:combination', 'object', 'сочетание', '', '', 'n', 'kb', 'world:probability/20', 'kb', NULL),
  ('obj:factorial', 'object', 'факториал', '', '', 'm', 'kb', 'world:probability/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:range', 'is_a', 'obj:statistics', NULL, 1, 'kb', 'world:probability/20', 'kb'),
  ('obj:permutation', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:probability/20', 'kb'),
  ('obj:combination', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:probability/20', 'kb'),
  ('obj:factorial', 'is_a', 'obj:mathematical_operation', NULL, 1, 'kb', 'world:probability/20', 'kb'),
  ('obj:statistics', 'has_part', 'obj:frequency', NULL, 1, 'kb', 'world:probability/20', 'kb'),
  ('obj:statistics', 'has_part', 'obj:average', NULL, 2, 'kb', 'world:probability/20', 'kb'),
  ('obj:statistics', 'has_part', 'obj:median', NULL, 3, 'kb', 'world:probability/20', 'kb'),
  ('obj:statistics', 'has_part', 'obj:statistical_mode', NULL, 4, 'kb', 'world:probability/20', 'kb'),
  ('obj:statistics', 'has_part', 'obj:variance', NULL, 6, 'kb', 'world:probability/20', 'kb'),
  ('obj:statistics', 'has_part', 'obj:distribution', NULL, 7, 'kb', 'world:probability/20', 'kb'),
  ('obj:combinatorics', 'has_part', 'obj:permutation', NULL, 1, 'kb', 'world:probability/20', 'kb'),
  ('obj:combinatorics', 'has_part', 'obj:combination', NULL, 2, 'kb', 'world:probability/20', 'kb'),
  ('obj:combinatorics', 'has_part', 'obj:factorial', NULL, 3, 'kb', 'world:probability/20', 'kb'),
  ('obj:permutation', 'used_for', 'act:count', NULL, 1, 'kb', 'world:probability/20', 'kb'),
  ('obj:combination', 'used_for', 'act:count', NULL, 1, 'kb', 'world:probability/20', 'kb'),
  ('obj:factorial', 'used_for', 'act:count', NULL, 1, 'kb', 'world:probability/20', 'kb'),
  ('obj:statistics', 'used_for', 'act:understand_essence', NULL, 3, 'kb', 'world:probability/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:range', 1, 'essential', 'is_a', 'obj:quantity', 'размах — разность между наибольшим и наименьшим значениями ряда данных', 'world:probability/20'),
  ('obj:range', 2, 'fact', 'fact', '', 'Размах показывает ширину разброса данных, но не учитывает значения между крайними.', 'world:probability/20'),
  ('obj:permutation', 1, 'essential', 'is_a', 'obj:concept', 'перестановка — расположение всех элементов множества в определённом порядке', 'world:probability/20'),
  ('obj:permutation', 2, 'fact', 'fact', '', 'Число перестановок из n разных элементов равно факториалу n.', 'world:probability/20'),
  ('obj:combination', 1, 'essential', 'is_a', 'obj:concept', 'сочетание — выбор нескольких элементов из множества без учёта их порядка', 'world:probability/20'),
  ('obj:combination', 2, 'fact', 'fact', '', 'Два выбора одних и тех же элементов считают одним сочетанием, даже если порядок выбора различается.', 'world:probability/20'),
  ('obj:factorial', 1, 'essential', 'is_a', 'obj:mathematical_operation', 'факториал — произведение всех натуральных чисел от единицы до данного числа', 'world:probability/20'),
  ('obj:factorial', 2, 'fact', 'fact', '', 'Факториал нуля по определению равен единице.', 'world:probability/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.mathematics.probability', 'obj:probability_theory', 'world:probability/20'),
  ('dom:science.mathematics.probability', 'obj:probability', 'world:probability/20'),
  ('dom:science.mathematics.probability', 'obj:statistics', 'world:probability/20'),
  ('dom:science.mathematics.probability', 'obj:random_event', 'world:probability/20'),
  ('dom:science.mathematics.probability', 'obj:outcome', 'world:probability/20'),
  ('dom:science.mathematics.probability', 'obj:experiment', 'world:probability/20'),
  ('dom:science.mathematics.probability', 'obj:frequency', 'world:probability/20'),
  ('dom:science.mathematics.probability', 'obj:average', 'world:probability/20'),
  ('dom:science.mathematics.probability', 'obj:median', 'world:probability/20'),
  ('dom:science.mathematics.probability', 'obj:statistical_mode', 'world:probability/20'),
  ('dom:science.mathematics.probability', 'obj:sample', 'world:probability/20'),
  ('dom:science.mathematics.probability', 'obj:distribution', 'world:probability/20'),
  ('dom:science.mathematics.probability', 'obj:variance', 'world:probability/20'),
  ('dom:science.mathematics.probability', 'obj:coin', 'world:probability/20'),
  ('dom:science.mathematics.probability', 'obj:dice', 'world:probability/20'),
  ('dom:science.mathematics.probability', 'obj:combinatorics', 'world:probability/20'),
  ('dom:science.mathematics.probability', 'obj:range', 'world:probability/20'),
  ('dom:science.mathematics.probability', 'obj:permutation', 'world:probability/20'),
  ('dom:science.mathematics.probability', 'obj:combination', 'world:probability/20'),
  ('dom:science.mathematics.probability', 'obj:factorial', 'world:probability/20');
