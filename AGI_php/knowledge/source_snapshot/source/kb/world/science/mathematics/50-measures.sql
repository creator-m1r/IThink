-- Математика, задача 50: постоянные и меры — число пи, число e, золотое сечение, углы, элементы фигур.
-- Точное значение хранится дробью num/den; единица «—» означает безразмерную величину.
-- Метка строк — source = 'world:mathematics/50'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: «Математический энциклопедический словарь»; школьный курс геометрии (7–11 классы); учебник теории вероятностей.

DELETE FROM rita_concept WHERE source = 'world:mathematics/50';
DELETE FROM rita_relation WHERE source = 'world:mathematics/50';
DELETE FROM rita_essence WHERE source = 'world:mathematics/50';
DELETE FROM rita_domain_member WHERE source = 'world:mathematics/50';
DELETE FROM rita_measure WHERE source LIKE 'world:mathematics/50%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:constant', 'object', 'константа', '', '', 'f', 'kb', 'world:mathematics/50', 'kb', NULL),
  ('obj:golden_ratio', 'object', 'сечение', 'золотой', '', 'n', 'kb', 'world:mathematics/50', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:constant', 'is_a', 'obj:number', NULL, 1, 'kb', 'world:mathematics/50', 'kb'),
  ('obj:golden_ratio', 'is_a', 'obj:number', NULL, 1, 'kb', 'world:mathematics/50', 'kb'),
  ('obj:constant', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:mathematics/50', 'kb'),
  ('obj:constant', 'used_for', 'act:understand_essence', NULL, 2, 'kb', 'world:mathematics/50', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:constant', 1, 'essential', 'is_a', 'obj:number', 'константа — число, значение которого не меняется', 'world:mathematics/50'),
  ('obj:constant', 2, 'fact', 'fact', '', 'Постоянные величины обозначают буквами и используют в формулах наравне с переменными.', 'world:mathematics/50'),
  ('obj:golden_ratio', 1, 'essential', 'is_a', 'obj:number', 'золотое сечение — отношение, при котором целое относится к большей части так же, как большая часть относится к меньшей', 'world:mathematics/50'),
  ('obj:golden_ratio', 2, 'fact', 'fact', '', 'Золотое сечение встречается в геометрии правильного пятиугольника и в задачах о делении отрезка.', 'world:mathematics/50');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.mathematics', 'obj:constant', 'world:mathematics/50'),
  ('dom:science.mathematics', 'obj:golden_ratio', 'world:mathematics/50');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:constant', 'pi', 'число пи', 314159265, 100000000, '—', 'приближённое значение отношения длины окружности к её диаметру', 'kb', 'world:mathematics/50 — Математический энциклопедический словарь, статья «Пи»'),
  ('obj:circle', 'circumference_diameter_ratio', 'отношение длины окружности к диаметру', 314159265, 100000000, '—', 'для евклидовой окружности; приведено приближённое значение числа пи с восемью знаками после запятой', 'kb', 'world:mathematics/50 — Математический энциклопедический словарь, статья «Пи»'),
  ('obj:constant', 'euler_number', 'число e', 2718281828, 1000000000, '—', 'приближённое значение основания натурального логарифма', 'kb', 'world:mathematics/50 — Математический энциклопедический словарь, статья «Экспонента»'),
  ('obj:golden_ratio', 'golden_ratio', 'золотое сечение', 1618033989, 1000000000, '—', 'приближённое значение отношения большей части к меньшей', 'kb', 'world:mathematics/50 — Математический энциклопедический словарь, статья «Золотое сечение»'),
  ('obj:triangle', 'angle_sum', 'сумма углов треугольника', 180, 1, '°', 'для треугольника на плоскости', 'kb', 'world:mathematics/50 — учебник геометрии, 7 класс'),
  ('obj:angle', 'full_angle', 'полный угол', 360, 1, '°', 'угол, равный полному обороту вокруг точки', 'kb', 'world:mathematics/50 — учебник геометрии, 7 класс'),
  ('obj:angle', 'straight_angle', 'развёрнутый угол', 180, 1, '°', 'угол, стороны которого образуют прямую', 'kb', 'world:mathematics/50 — учебник геометрии, 7 класс'),
  ('obj:angle', 'right_angle', 'прямой угол', 90, 1, '°', 'угол, равный четверти полного оборота', 'kb', 'world:mathematics/50 — учебник геометрии, 7 класс'),
  ('obj:cube', 'faces', 'число граней куба', 6, 1, '—', 'у куба шесть равных квадратных граней', 'kb', 'world:mathematics/50 — учебник геометрии, 10 класс'),
  ('obj:cube', 'edges', 'число рёбер куба', 12, 1, '—', 'каждое ребро куба соединяет две вершины', 'kb', 'world:mathematics/50 — учебник геометрии, 10 класс'),
  ('obj:cube', 'vertices', 'число вершин куба', 8, 1, '—', 'в каждой вершине куба сходятся три ребра', 'kb', 'world:mathematics/50 — учебник геометрии, 10 класс'),
  ('obj:square', 'sides', 'число сторон квадрата', 4, 1, '—', 'все четыре стороны квадрата равны', 'kb', 'world:mathematics/50 — учебник геометрии, 8 класс'),
  ('obj:square', 'angles', 'число углов квадрата', 4, 1, '—', 'все четыре угла квадрата прямые', 'kb', 'world:mathematics/50 — учебник геометрии, 8 класс'),
  ('obj:triangle', 'sides', 'число сторон треугольника', 3, 1, '—', 'каждая сторона соединяет две вершины треугольника', 'kb', 'world:mathematics/50 — учебник геометрии, 7 класс'),
  ('obj:probability', 'max_probability', 'вероятность достоверного события', 1, 1, '—', 'вероятность принимает значения от нуля до единицы', 'kb', 'world:mathematics/50 — учебник «Теория вероятностей и математическая статистика»');
