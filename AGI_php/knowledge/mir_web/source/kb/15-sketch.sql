-- Рита: параметрический RCL-путь эскиз → выдавливание / вырез.
-- Профили: прямоугольник, окружность, правильный многоугольник, контур по точкам, сечение гнутого листа (линия и
-- толщина), кольцевой сектор (D-308r: профили, снятые с чертежа).
REPLACE INTO rita_value_type (name, help_ru) VALUES
  ('enum:sketch', 'профиль эскиза: rect, circle, polygon, contour, path или sector'),
  ('enum:cutmode', 'режим выреза: through, blind или next (до следующей грани)');

REPLACE INTO rita_enum_value (enum, value, title_ru) VALUES
  ('sketch', 'rect', 'прямоугольник'), ('sketch', 'circle', 'окружность'), ('sketch', 'polygon', 'многоугольник'),
  ('sketch', 'contour', 'контур по точкам'), ('sketch', 'path', 'сечение листа'), ('sketch', 'sector', 'кольцевой сектор'),
  ('cutmode', 'through', 'насквозь'), ('cutmode', 'blind', 'глухой'), ('cutmode', 'next', 'до следующей грани');

REPLACE INTO rita_command (name, kind, title_ru, help_ru, kernel, ord) VALUES
  ('sketch', 'create', 'Эскиз', 'профиль на основной плоскости: прямоугольник, круг, многоугольник, контур по точкам, сечение гнутого листа (линия и толщина), кольцевой сектор', 'createSketch', 16),
  ('extrude', 'create', 'Выдавливание', 'выдавить профиль именованного эскиза на заданную глубину', 'createExtrude', 17),
  ('cut', 'feature', 'Вырез по эскизу', 'вырезать профиль именованного эскиза из тела насквозь или на глубину', 'createCut', 26);

REPLACE INTO rita_slot (command, slot, type, need, dflt, ord, title_ru) VALUES
  ('sketch', 'name', 'name', NULL, NULL, 0, 'имя эскиза'), ('sketch', 'shape', 'enum:sketch', NULL, 'rect', 1, 'форма'),
  ('sketch', 'size', 'vec2', 'profile', NULL, 2, 'ширина и высота прямоугольника'), ('sketch', 'd', 'len', 'profile', NULL, 3, 'диаметр окружности'),
  ('sketch', 'r', 'len', 'profile', NULL, 4, 'радиус многоугольника'), ('sketch', 'n', 'int', NULL, '6', 5, 'число сторон многоугольника'),
  ('sketch', 'plane', 'enum:plane', NULL, 'xy', 6, 'плоскость XY, XZ или YZ'), ('sketch', 'offset', 'len', NULL, '0', 7, 'смещение плоскости'),
  ('sketch', 'center', 'vec2', NULL, '0,0', 8, 'центр профиля на плоскости'),
  ('sketch', 'points', 'pts', 'profile', NULL, 9, 'точки контура или линии сечения x,y;x,y;…'), ('sketch', 't', 'len', NULL, NULL, 10, 'толщина листа (сечение)'),
  ('sketch', 'r2', 'len', NULL, '0', 11, 'внутренний радиус сектора'), ('sketch', 'angle', 'angle', NULL, '180', 12, 'угол сектора'),
  ('sketch', 'start', 'angle', NULL, '0', 13, 'начальный угол сектора'),
  ('extrude', 'name', 'name', NULL, NULL, 0, 'имя тела'), ('extrude', 'sketch', 'name', NULL, NULL, 1, 'имя эскиза или последний эскиз'),
  ('extrude', 'profile', 'int', NULL, '0', 2, 'номер профиля с нуля'), ('extrude', 'depth', 'len', 'depth', NULL, 3, 'глубина выдавливания'),
  ('cut', 'body', 'body', 'body', NULL, 0, 'тело для выреза'), ('cut', 'sketch', 'name', NULL, NULL, 1, 'имя эскиза или последний эскиз'),
  ('cut', 'profile', 'int', NULL, '0', 2, 'номер профиля с нуля'), ('cut', 'mode', 'enum:cutmode', NULL, 'through', 3, 'through, blind или next'),
  ('cut', 'depth', 'len', NULL, NULL, 4, 'глубина глухого выреза'), ('pocket', 'mode', 'enum:cutmode', NULL, NULL, 20, 'through, blind или next (до следующей грани)');

REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('эскиз', 'cmd:sketch', 4, 'stem', 'ru'), ('профиль', 'part:эскиз', 1.5, 'stem', 'ru'),
  ('окружность', 'shape:circle', 1.5, 'stem', 'ru'), ('круг', 'shape:circle', 1.5, 'stem', 'ru'),
  ('многоугольник', 'shape:polygon', 1.5, 'stem', 'ru'),
  ('контур', 'shape:contour', 1.5, 'stem', 'ru'), ('сечение листа', 'shape:path', 2, 'stem', 'ru'), ('сектор', 'shape:sector', 1.5, 'stem', 'ru'),
  ('выдавить', 'cmd:extrude', 4, 'exact', 'ru'), ('выдавли', 'cmd:extrude', 4, 'prefix', 'ru'), ('выдавливание', 'cmd:extrude', 3, 'stem', 'ru'), ('протяни', 'cmd:extrude', 3, 'stem', 'ru'),
  ('центр', 'cue:center', 1.5, 'exact', 'ru'), ('центр профиля', 'cue:center', 2, 'stem', 'ru'),
  ('вырезай', 'cmd:cut', 3, 'prefix', 'ru'), ('вырезать', 'cmd:cut', 3, 'prefix', 'ru'), ('до следующей грани', 'cutmode:next', 2.5, 'stem', 'ru'),
  ('сквозной', 'flag:through', 1.5, 'stem', 'ru'), ('глухой', 'flag:blind', 1.5, 'stem', 'ru');

REPLACE INTO rita_enum_map (concept, enum, value) VALUES
  ('shape:rect', 'sketch', 'rect'), ('shape:circle', 'sketch', 'circle'), ('shape:round', 'sketch', 'circle'), ('shape:polygon', 'sketch', 'polygon'),
  ('shape:contour', 'sketch', 'contour'), ('shape:path', 'sketch', 'path'), ('shape:sector', 'sketch', 'sector'),
  ('flag:through', 'cutmode', 'through'), ('flag:blind', 'cutmode', 'blind'), ('cutmode:next', 'cutmode', 'next');

REPLACE INTO rita_cue_slot (cue, command, slot, w) VALUES
  ('cue:size', 'sketch', 'size', 3), ('cue:diam', 'sketch', 'd', 2.5), ('cue:rad', 'sketch', 'r', 2), ('cue:center', 'sketch', 'center', 2.5),
  ('cue:depth', 'extrude', 'depth', 3), ('cue:depth', 'cut', 'depth', 2.5);

REPLACE INTO rita_weight (feature, target, w) VALUES
  ('cmd:sketch', 'cmd:sketch', 4), ('cmd:extrude', 'cmd:extrude', 4), ('cmd:cut', 'cmd:cut', 3.5),
  ('shape:circle', 'cmd:sketch', 1.5), ('shape:polygon', 'cmd:sketch', 1.5), ('shape:rect', 'cmd:sketch', 1.5);
