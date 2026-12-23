-- Рита — отвод трубы и прорези (атлас чертежей, D-308r): «Половина угольника патрубка» — половина колена трубы;
-- «Решётка неподвижная» — 17 прорезей по дуге. Отвод — точное вращение сечения (createRevolve, дуги — точные),
-- прорези — вырезы со скруглёнными концами (createCut с дугами) по дуге или в ряд.

REPLACE INTO rita_command (name, kind, title_ru, help_ru, kernel, ord, example_ru, example_rcl) VALUES
  ('elbow', 'create', 'Отвод', 'колено трубы: наружный диаметр, стенка, радиус гиба по оси, угол; половина — разрез по плоскости гиба', 'createRevolve', 21,
   'отвод Ø63,5 стенка 1,5 радиус 36,25 на 90°', 'elbow name=отвод d=63.5 t=1.5 r=36.25 angle=90'),
  ('slots', 'feature', 'Прорези', 'прорези со скруглёнными концами: ширина, длина, сколько; по дуге (радиус центров, угол дуги) или в ряд с шагом', 'createCut', 23,
   '17 прорезей 8×65 по дуге 136° на радиусе 227', 'slots body=решётка w=8 l=65 count=17 r=227.5 angle=136 start=22');

REPLACE INTO rita_slot (command, slot, type, need, dflt, ord, title_ru) VALUES
  ('elbow', 'name', 'name', NULL, NULL, 0, 'имя'), ('elbow', 'd', 'len', 'd', NULL, 1, 'наружный диаметр трубы'),
  ('elbow', 't', 'len', NULL, NULL, 2, 'стенка (нет — сплошной)'), ('elbow', 'r', 'len', 'r', NULL, 3, 'радиус гиба по оси трубы'),
  ('elbow', 'angle', 'angle', NULL, '90', 4, 'угол гиба'), ('elbow', 'half', 'flag', NULL, NULL, 5, 'половина: разрез по плоскости гиба'),
  ('elbow', 'at', 'vec3', NULL, '0,0,0', 6, 'центр гиба'),
  ('slots', 'body', 'body', NULL, NULL, 0, 'тело'), ('slots', 'w', 'len', 'w', NULL, 1, 'ширина прорези'),
  ('slots', 'l', 'len', 'l', NULL, 2, 'длина прорези'), ('slots', 'count', 'int', 'n', NULL, 3, 'сколько'),
  ('slots', 'layout', 'enum:slayout', NULL, 'arc', 4, 'по дуге или в ряд'), ('slots', 'r', 'len', NULL, NULL, 5, 'радиус центров (по дуге)'),
  ('slots', 'angle', 'angle', NULL, '360', 6, 'угол дуги, по которой расставлены'), ('slots', 'start', 'angle', NULL, '0', 7, 'угол первой прорези'),
  ('slots', 'center', 'vec2', NULL, '0,0', 8, 'центр дуги или первой прорези в ряду'), ('slots', 'step', 'len', NULL, NULL, 9, 'шаг в ряду'),
  ('slots', 'rot', 'angle', NULL, '0', 10, 'направление ряда и длины прорези (в ряду), °');

REPLACE INTO rita_value_type (name, help_ru) VALUES ('enum:slayout', 'расстановка прорезей: arc (по дуге, длиной к центру) или line (в ряд)');
REPLACE INTO rita_enum_value (enum, value, title_ru) VALUES ('slayout', 'arc', 'по дуге'), ('slayout', 'line', 'в ряд');

REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('отвод', 'cmd:elbow', 3, 'stem', 'ru'), ('колено', 'cmd:elbow', 3, 'stem', 'ru'), ('угольник трубы', 'cmd:elbow', 2.5, 'stem', 'ru'),
  ('прорез', 'cmd:slots', 3, 'stem', 'ru'), ('паз', 'cmd:slots', 2, 'stem', 'ru'),
  ('по дуге', 'slayout:arc', 2, 'stem', 'ru'), ('в ряд', 'slayout:line', 2, 'stem', 'ru');
REPLACE INTO rita_enum_map (concept, enum, value) VALUES ('slayout:arc', 'slayout', 'arc'), ('slayout:line', 'slayout', 'line');
