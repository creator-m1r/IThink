-- Рита — язык команд (RCL): команды, параметры, типы значений.
--
-- Запись команды RCL — одна строка: «команда параметр=значение … флаг». Примеры:
--   box name=основание size=200,150,12 at=0,0,0
--   cylinder name=стойка d=40 h=120 on=основание
--   holes body=основание d=9 layout=corners inset=15
--   fillet r=3 edges=top
-- Длины — числа в мм, можно с единицей: h=8cm. Ссылка на тело — его имя. Без ссылки команда берёт последнее тело.
-- Каждая команда переводится ядром Риты (Rita/js/rita-compile.mjs) в операции ядра B-Rep, их проверяет ядро.

REPLACE INTO rita_meta (k, v) VALUES ('language', 'RCL 1'), ('title', 'Рита — локальная модель МИР 4D: рассуждение → команды ядра');

REPLACE INTO rita_command (name, kind, title_ru, help_ru, kernel, ord) VALUES
  ('box',       'create',    'Брус',               'прямоугольный брус: размеры, положение (угол, центр или «на» другом теле)', 'createBox', 10),
  ('cylinder',  'create',    'Цилиндр',            'цилиндр: диаметр, высота, ось x / y / z, положение', 'createCylinder | createRevolve', 11),
  ('tube',      'create',    'Труба',              'труба, втулка, шайба, кольцо: наружный диаметр, внутренний или стенка, высота', 'createTube | createRevolve', 12),
  ('sphere',    'create',    'Шар',                'шар: диаметр, центр', 'createSphere', 13),
  ('cone',      'create',    'Конус',              'конус или усечённый конус: диаметр основания, верха, высота', 'createRevolve', 14),
  ('shaft',     'create',    'Ступенчатый вал',    'вал из ступеней: диаметр и длина каждой ступени по порядку', 'createRevolve', 15),
  ('hole',      'feature',   'Отверстие',          'одно отверстие: диаметр или резьба, грань, место на грани, глубина (без глубины — сквозное)', 'createHole', 20),
  ('holes',     'feature',   'Отверстия',          'группа отверстий: по углам с отступом, по окружности, сеткой, рядом, в точках', 'createHolePattern | createHole', 21),
  ('pocket',    'feature',   'Карман',             'прямоугольный или круглый карман (вырез) на грани: размер, глубина или насквозь', 'createCut | createHole', 22),
  ('fillet',    'feature',   'Скругление',         'скругление рёбер: радиус, какие рёбра (все, верхние, нижние, вертикальные)', 'findEdge + createFillet', 23),
  ('chamfer',   'feature',   'Фаска',              'фаска на рёбрах: размер, какие рёбра', 'findEdge + createChamfer', 24),
  ('shell',     'feature',   'Оболочка',           'полое тело со стенкой: толщина, открытая грань', 'createShell', 25),
  ('union',     'combine',   'Объединение',        'объединить тела в одно', 'createCombine union', 30),
  ('subtract',  'combine',   'Вычитание',          'вычесть одно тело из другого', 'createCombine subtract', 31),
  ('intersect', 'combine',   'Пересечение',        'оставить общую часть тел', 'createCombine intersect', 32),
  ('move',      'transform', 'Перемещение',        'сдвинуть или повернуть тело, можно копией', 'createMove', 40),
  ('mirror',    'transform', 'Зеркало',            'зеркальная копия тела относительно плоскости', 'createMirror', 41),
  ('array',     'transform', 'Массив',             'копии тела: рядом с шагом или по кругу', 'createBodyPattern', 42),
  ('scale',     'transform', 'Масштаб',            'увеличить или уменьшить тело: factor или три числа factors=sx,sy,sz, можно копией', 'createScale', 43),
  ('color',     'scene',     'Цвет и материал',    'материал или цвет тела', 'defineScene', 50),
  ('remove',    'scene',     'Удалить',            'удалить тело', 'remove', 51),
  ('resize',    'scene',     'Изменить размер',    'изменить размеры уже построенного бруса, цилиндра, трубы', 'правка операции', 52),
  ('layer',     'scene',     'Слой',               'именованная группа тел: add=тела, hide — скрыть (вариант рядом, исходник отдельно)', 'defineScene', 53),
  ('view',      'ui',        'Вид',                'повернуть камеру: сверху, спереди, изометрия, показать всё', 'ui view', 60),
  ('none',      'none',      'Не команда',         'строка рассуждения без построения', NULL, 99);

REPLACE INTO rita_value_type (name, help_ru) VALUES
  ('len',        'длина, мм (можно с единицей: 8cm, 1.2m, 2in)'),
  ('int',        'целое число'),
  ('angle',      'угол, градусы'),
  ('vec2',       'два числа через запятую'),
  ('vec3',       'три числа через запятую: x,y,z; у положения детали — несколько точек через ; (одинаковые детали)'),
  ('pts',        'точки x,y через точку с запятой: 10,10;70,10'),
  ('steps',      'ступени вала d:длина через точку с запятой: 40:50;30:80'),
  ('thread',     'резьба: M3…M24'),
  ('body',       'имя тела'),
  ('bodies',     'имена тел через запятую'),
  ('name',       'имя нового тела'),
  ('flag',       'флаг без значения'),
  ('enum:face',  'грань: top, bottom, front, back, left, right'),
  ('enum:axis',  'ось: x, y, z'),
  ('enum:layout','расстановка отверстий: corners, circle, grid, row, points'),
  ('enum:alayout','массив: line, circle'),
  ('enum:edges', 'рёбра: all, top, bottom, vertical'),
  ('enum:open',  'открытая грань оболочки: top, bottom, front, back, left, right, none'),
  ('enum:plane', 'плоскость: yz, xz, xy'),
  ('enum:view',  'вид: iso, top, bottom, front, back, left, right, fit'),
  ('enum:mat',   'материал или цвет (таблица material)');

-- Параметры. need — группа обязательности; ord — порядок для чисел без подсказки («брус 200 150 12»).
REPLACE INTO rita_slot (command, slot, type, need, dflt, ord, title_ru) VALUES
  ('box', 'name',   'name',  NULL,   NULL, 0, 'имя'),
  ('box', 'size',   'vec3',  'size', NULL, 1, 'размеры x, y, z'),
  ('box', 'l',      'len',   'size', NULL, 2, 'длина (по x); одна длина — куб'),
  ('box', 'w',      'len',   NULL,   NULL, 3, 'ширина (по y)'),
  ('box', 'h',      'len',   NULL,   NULL, 4, 'высота, толщина (по z)'),
  ('box', 'at',     'vec3',  NULL,   NULL, 5, 'угол с меньшими x, y, z'),
  ('box', 'center', 'vec3',  NULL,   NULL, 6, 'центр'),
   ('box', 'on',     'body',  NULL,   NULL, 7, 'стоит на теле'),
   ('box', 'below',  'body',  NULL,   NULL, 7, 'стоит под телом, верх касается его низа'),
  ('box', 'pos',    'vec2',  NULL,   NULL, 8, 'центр основания на том теле, x,y'),
  ('box', 'z', 'len', NULL, NULL, 20, 'высота установки (низ детали)'),
  ('box', 'count', 'int', NULL, NULL, 21, 'сколько одинаковых деталей (в точках at)'),
  ('box', 'color',  'enum:mat', NULL, NULL, 9, 'материал'),

  ('cylinder', 'name',   'name',  NULL, NULL, 0, 'имя'),
  ('cylinder', 'd',      'len',   'd',  NULL, 1, 'диаметр'),
  ('cylinder', 'h',      'len',   'h',  NULL, 2, 'высота (длина по оси)'),
  ('cylinder', 'r',      'len',   'd',  NULL, 3, 'радиус'),
  ('cylinder', 'at',     'vec3',  NULL, NULL, 4, 'центр нижнего торца'),
  ('cylinder', 'center', 'vec3',  NULL, NULL, 5, 'центр'),
  ('cylinder', 'on',     'body',  NULL, NULL, 6, 'стоит на теле'),
  ('cylinder', 'pos',    'vec2',  NULL, NULL, 7, 'центр на том теле, x,y'),
  ('cylinder', 'z', 'len', NULL, NULL, 20, 'высота установки (низ детали)'),
  ('cylinder', 'count', 'int', NULL, NULL, 21, 'сколько одинаковых деталей (в точках at)'),
  ('cylinder', 'axis',   'enum:axis', NULL, 'z', 8, 'ось'),
  ('cylinder', 'color',  'enum:mat',  NULL, NULL, 9, 'материал'),

  ('tube', 'name',  'name',  NULL, NULL, 0, 'имя'),
  ('tube', 'd',     'len',   'd',  NULL, 1, 'наружный диаметр'),
  ('tube', 'id',    'len',   NULL, NULL, 2, 'внутренний диаметр (нет — сплошной)'),
  ('tube', 'h',     'len',   'h',  NULL, 3, 'высота (длина)'),
  ('tube', 'wall',  'len',   NULL, NULL, 4, 'толщина стенки'),
  ('tube', 'at',    'vec3',  NULL, NULL, 5, 'центр нижнего торца'),
  ('tube', 'on',    'body',  NULL, NULL, 6, 'стоит на теле'),
  ('tube', 'pos',   'vec2',  NULL, NULL, 7, 'центр на том теле'),
  ('tube', 'z', 'len', NULL, NULL, 20, 'высота установки (низ детали)'),
  ('tube', 'count', 'int', NULL, NULL, 21, 'сколько одинаковых деталей (в точках at)'),
  ('tube', 'axis',  'enum:axis', NULL, 'z', 8, 'ось'),
  ('tube', 'color', 'enum:mat',  NULL, NULL, 9, 'материал'),

  ('sphere', 'name',  'name', NULL, NULL, 0, 'имя'),
  ('sphere', 'd',     'len',  'd',  NULL, 1, 'диаметр'),
  ('sphere', 'r',     'len',  'd',  NULL, 2, 'радиус'),
  ('sphere', 'at',    'vec3', NULL, NULL, 3, 'центр'),
  ('sphere', 'on',    'body', NULL, NULL, 4, 'лежит на теле'),
  ('sphere', 'pos',   'vec2', NULL, NULL, 5, 'место на том теле'),
  ('sphere', 'z', 'len', NULL, NULL, 20, 'высота установки (низ детали)'),
  ('sphere', 'count', 'int', NULL, NULL, 21, 'сколько одинаковых деталей (в точках at)'),
  ('sphere', 'color', 'enum:mat', NULL, NULL, 6, 'материал'),

  ('cone', 'name',  'name', NULL, NULL, 0, 'имя'),
  ('cone', 'd1',    'len',  'd',  NULL, 1, 'диаметр основания'),
  ('cone', 'd2',    'len',  NULL, '0',  2, 'диаметр верха'),
  ('cone', 'h',     'len',  'h',  NULL, 3, 'высота'),
  ('cone', 'at',    'vec3', NULL, NULL, 4, 'центр основания'),
  ('cone', 'on',    'body', NULL, NULL, 5, 'стоит на теле'),
  ('cone', 'pos',   'vec2', NULL, NULL, 6, 'место на том теле'),
  ('cone', 'z', 'len', NULL, NULL, 20, 'высота установки (низ детали)'),
  ('cone', 'count', 'int', NULL, NULL, 21, 'сколько одинаковых деталей (в точках at)'),
  ('cone', 'axis',  'enum:axis', NULL, 'z', 7, 'ось'),
  ('cone', 'color', 'enum:mat',  NULL, NULL, 8, 'материал'),

  ('shaft', 'name',  'name',  NULL, NULL, 0, 'имя'),
  ('shaft', 'steps', 'steps', 's',  NULL, 1, 'ступени d:длина по порядку'),
  ('shaft', 'at',    'vec3',  NULL, NULL, 2, 'начало оси'),
  ('shaft', 'axis',  'enum:axis', NULL, 'z', 3, 'ось'),
  ('shaft', 'color', 'enum:mat',  NULL, NULL, 4, 'материал'),

  ('hole', 'body',    'body',   NULL, NULL, 0, 'тело'),
  ('hole', 'd',       'len',    'd',  NULL, 1, 'диаметр'),
  ('hole', 'depth',   'len',    NULL, NULL, 2, 'глубина (нет — сквозное)'),
  ('hole', 'r',       'len',    'd',  NULL, 3, 'радиус'),
  ('hole', 'thread',  'thread', 'd',  NULL, 4, 'под болт M…'),
  ('hole', 'face',    'enum:face', NULL, 'top', 5, 'грань'),
  ('hole', 'pos',     'vec2',   NULL, NULL, 6, 'место на грани (нет — центр грани)'),
  ('hole', 'at',      'vec3',   NULL, NULL, 7, 'точка на грани x,y,z'),
  ('hole', 'through', 'flag',   NULL, NULL, 8, 'насквозь'),

  ('holes', 'body',   'body',   NULL, NULL, 0, 'тело'),
  ('holes', 'd',      'len',    'd',  NULL, 1, 'диаметр'),
  ('holes', 'r',      'len',    'd',  NULL, 2, 'радиус'),
  ('holes', 'thread', 'thread', 'd',  NULL, 3, 'под болт M…'),
  ('holes', 'layout', 'enum:layout', NULL, NULL, 4, 'расстановка'),
  ('holes', 'rows',   'int',    NULL, NULL, 5, 'рядов (сетка)'),
  ('holes', 'cols',   'int',    NULL, NULL, 6, 'столбцов (сетка)'),
  ('holes', 'inset',  'len',    NULL, NULL, 7, 'отступ от краёв (по углам)'),
  ('holes', 'pcd',    'len',    NULL, NULL, 8, 'диаметр окружности центров'),
  ('holes', 'step',   'len',    NULL, NULL, 9, 'шаг'),
  ('holes', 'count',  'int',    NULL, NULL, 10, 'сколько'),
  ('holes', 'depth',  'len',    NULL, NULL, 11, 'глубина (нет — сквозные)'),
  ('holes', 'face',   'enum:face', NULL, 'top', 12, 'грань'),
  ('holes', 'pos',    'vec2',   NULL, NULL, 13, 'центр расстановки или первое отверстие'),
  ('holes', 'points', 'pts',    NULL, NULL, 14, 'точки на грани'),
  ('holes', 'start',  'angle',  NULL, NULL, 15, 'начальный угол (по окружности)'),
  ('holes', 'pcr',    'len',    NULL, NULL, 16, 'радиус окружности центров'),

  ('pocket', 'body',    'body',  NULL,  NULL, 0, 'тело'),
  ('pocket', 'size',    'vec2',  's',   NULL, 1, 'размеры кармана'),
  ('pocket', 'depth',   'len',   'dep', NULL, 2, 'глубина'),
  ('pocket', 'd',       'len',   's',   NULL, 3, 'диаметр (круглый карман)'),
  ('pocket', 'face',    'enum:face', NULL, 'top', 4, 'грань'),
  ('pocket', 'pos',     'vec2',  NULL,  NULL, 5, 'центр на грани'),
  ('pocket', 'through', 'flag',  'dep', NULL, 6, 'насквозь'),

  ('fillet', 'body',  'body', NULL, NULL, 0, 'тело'),
  ('fillet', 'r',     'len',  'r',  NULL, 1, 'радиус'),
  ('fillet', 'edges', 'enum:edges', NULL, 'all', 2, 'рёбра'),

  ('chamfer', 'body',  'body', NULL, NULL, 0, 'тело'),
  ('chamfer', 'c',     'len',  'c',  NULL, 1, 'размер фаски'),
  ('chamfer', 'edges', 'enum:edges', NULL, 'all', 2, 'рёбра'),

  ('shell', 'body', 'body', NULL, NULL, 0, 'тело'),
  ('shell', 'name', 'name', NULL, NULL, 3, 'имя (оболочка сразу с размерами)'),
  ('shell', 'size', 'vec3', NULL, NULL, 4, 'размеры: сначала брус, потом оболочка'),
  ('shell', 'at',   'vec3', NULL, NULL, 5, 'угол бруса'),
  ('shell', 'wall', 'len',  'w',  NULL, 1, 'толщина стенки'),
  ('shell', 'open', 'enum:open', NULL, 'top', 2, 'открытая грань'),

  ('union',     'body', 'body',   NULL,  NULL, 0, 'тело'),
  ('union',     'with', 'bodies', 'with', NULL, 1, 'с какими телами'),
  ('subtract',  'body', 'body',   NULL,  NULL, 0, 'из какого тела'),
  ('subtract',  'with', 'bodies', 'with', NULL, 1, 'какое тело вычесть'),
  ('intersect', 'body', 'body',   NULL,  NULL, 0, 'тело'),
  ('intersect', 'with', 'bodies', 'with', NULL, 1, 'с каким телом'),

  ('move', 'body',   'body',  NULL, NULL, 0, 'тело'),
  ('move', 'dist',   'len',   'm',  NULL, 1, 'на сколько вдоль оси'),
  ('move', 'by',     'vec3',  'm',  NULL, 2, 'сдвиг x,y,z'),
  ('move', 'rotate', 'angle', 'm',  NULL, 3, 'поворот, градусы'),
  ('move', 'axis',   'enum:axis', NULL, NULL, 4, 'ось сдвига или поворота'),
  ('move', 'copy',   'flag',  NULL, NULL, 5, 'копией'),

  ('mirror', 'body',  'body', NULL, NULL, 0, 'тело'),
  ('mirror', 'plane', 'enum:plane', NULL, 'yz', 1, 'плоскость'),
  ('mirror', 'at',    'len',  NULL, '0',  2, 'где плоскость (смещение)'),
  ('mirror', 'merge', 'flag', NULL, NULL, 3, 'слить с исходным'),

  ('array', 'body',   'body',  NULL, NULL, 0, 'тело'),
  ('array', 'count',  'int',   'n',  NULL, 1, 'сколько всего'),
  ('array', 'step',   'len',   NULL, NULL, 2, 'шаг'),
  ('array', 'by',     'vec3',  NULL, NULL, 3, 'шаг x,y,z'),
  ('array', 'layout', 'enum:alayout', NULL, 'line', 4, 'вдоль линии или по кругу'),
  ('array', 'axis',   'enum:axis', NULL, 'x', 5, 'ось'),
  ('array', 'angle',  'angle', NULL, '360', 6, 'угол дуги (по кругу)'),

  ('scale', 'body',    'body',  NULL, NULL, 0, 'тело'),
  ('scale', 'factor',  'len',   'f',  NULL, 1, 'во сколько раз (число, > 1 — больше)'),
  ('scale', 'factors', 'vec3',  'f',  NULL, 2, 'три коэффициента sx,sy,sz'),
  ('scale', 'copy',    'flag',  NULL, NULL, 3, 'копией'),

  ('color',  'body',  'body', NULL, NULL, 0, 'тело'),
  ('color',  'color', 'enum:mat', 'c', NULL, 1, 'материал или цвет'),

  ('remove', 'body',  'body', 'b', NULL, 0, 'тело'),

  ('resize', 'body',  'body', NULL, NULL, 0, 'тело'),
  ('resize', 'size',  'vec3', 'v',  NULL, 1, 'новые размеры'),
  ('resize', 'h',     'len',  'v',  NULL, 2, 'новая высота'),
  ('resize', 'd',     'len',  'v',  NULL, 3, 'новый диаметр'),
  ('resize', 'l',     'len',  'v',  NULL, 4, 'новая длина'),
  ('resize', 'w',     'len',  'v',  NULL, 5, 'новая ширина'),

  ('layer', 'name',  'name', NULL, NULL, 0, 'имя слоя'),
  ('layer', 'add',   'bodies', 'a', NULL, 1, 'тела через запятую'),
  ('layer', 'hide',  'flag', NULL, NULL, 2, 'скрыть'),

  ('view', 'view', 'enum:view', 'v', NULL, 0, 'вид');

REPLACE INTO rita_enum_value (enum, value, title_ru) VALUES
  ('face', 'top', 'верх'), ('face', 'bottom', 'низ'), ('face', 'front', 'перед'), ('face', 'back', 'зад'),
  ('face', 'left', 'лево'), ('face', 'right', 'право'),
  ('axis', 'x', 'X'), ('axis', 'y', 'Y'), ('axis', 'z', 'Z'),
  ('layout', 'corners', 'по углам'), ('layout', 'circle', 'по окружности'), ('layout', 'grid', 'сеткой'),
  ('layout', 'row', 'рядом'), ('layout', 'points', 'в точках'),
  ('alayout', 'line', 'вдоль линии'), ('alayout', 'circle', 'по кругу'),
  ('edges', 'all', 'все'), ('edges', 'top', 'верхние'), ('edges', 'bottom', 'нижние'), ('edges', 'vertical', 'вертикальные'),
  ('open', 'top', 'сверху'), ('open', 'bottom', 'снизу'), ('open', 'front', 'спереди'), ('open', 'back', 'сзади'),
  ('open', 'left', 'слева'), ('open', 'right', 'справа'), ('open', 'none', 'закрытая'),
  ('plane', 'yz', 'YZ'), ('plane', 'xz', 'XZ'), ('plane', 'xy', 'XY'),
  ('view', 'iso', 'изометрия'), ('view', 'top', 'сверху'), ('view', 'bottom', 'снизу'), ('view', 'front', 'спереди'),
  ('view', 'back', 'сзади'), ('view', 'left', 'слева'), ('view', 'right', 'справа'), ('view', 'fit', 'показать всё'),
  ('flag', 'through', 'насквозь'), ('flag', 'copy', 'копией'), ('flag', 'merge', 'слить');

-- Какой вид значения какому типу подходит (вид значения даёт разбор чисел, Rita/js/rita-text.mjs).
--   num — число (int — целое без единицы), vec2 / vec3 — «80×60», «200×150×12», pt2 / pt3 — «(10, 20)», pts — несколько
--   точек подряд, thread — «M8», count — «4x» перед Ø, angle — «90°», dlen — «Ø40×120».
REPLACE INTO rita_type_fit (val_kind, type, w) VALUES
  ('num', 'len', 1.0), ('num', 'angle', 0.4), ('int', 'int', 1.2), ('int', 'len', 0.9), ('int', 'angle', 0.4),
  ('vec2', 'vec2', 1.2), ('vec2', 'pts', 0.4),
  ('vec3', 'vec3', 1.2),
  ('pt2', 'vec2', 1.2), ('pt2', 'pts', 0.6),
  ('pt3', 'vec3', 1.2),
  ('pts', 'pts', 1.5),
  ('pts3', 'vec3', 1.3), ('pts3', 'pts', 1.2),
  ('thread', 'thread', 2.0),
  ('count', 'int', 2.0),
  ('angle', 'angle', 2.0),
  ('dlen', 'steps', 1.5);

-- Составные значения → несколько параметров (по порядку чисел значения).
REPLACE INTO rita_slot_combo (command, val_kind, slots, w) VALUES
  ('box',      'vec2', 'l,w',    0.8),
  ('cylinder', 'dlen', 'd,h',    2.0),
  ('cylinder', 'vec2', 'd,h',    0.8),
  ('tube',     'dlen', 'd,wall', 1.5),
  ('tube',     'vec3', 'd,wall,h', 1.0),
  ('tube',     'vec2', 'd,wall', 0.8),
  ('holes',    'vec2', 'rows,cols', 0.7),
  ('cone',     'vec3', 'd1,d2,h', 0.8),
  ('pocket',   'dlen', 'd,depth', 1.5),
  ('hole',     'dlen', 'd,depth', 1.5),
  ('holes',    'dlen', 'd,depth', 1.5),
  ('resize',   'vec2', 'l,w',    0.6);

-- Роль ссылки на тело по предлогу. Роли предлогов — в словаре (prep:on — «на», prep:in — «в», prep:with — «с», «к»,
-- prep:from — «из», prep:of — «у», none — без предлога).
REPLACE INTO rita_ref_role (command, prep, slot, w) VALUES
  ('*',         'none', 'body', 1.0),
  ('*',         'on',   'body', 1.2),
  ('*',         'in',   'body', 1.2),
  ('*',         'of',   'body', 1.0),
  ('*',         'from', 'body', 1.0),
  ('*',         'with', 'body', 0.3),
  ('box',       'below', 'below', 2.0),
  ('box',       'on',   'on',   2.0),
  ('cylinder',  'on',   'on',   2.0),
  ('tube',      'on',   'on',   2.0),
  ('sphere',    'on',   'on',   2.0),
  ('cone',      'on',   'on',   2.0),
  ('box',       'none', 'on',   0.8),
  ('cylinder',  'none', 'on',   0.8),
  ('tube',      'none', 'on',   0.8),
  ('cone',      'none', 'on',   0.8),
  ('union',     'with', 'with', 2.0),
  ('union',     'none', 'with', 0.8),
  ('intersect', 'with', 'with', 2.0),
  ('intersect', 'none', 'with', 0.8),
  ('subtract',  'from', 'body', 2.5),
  ('subtract',  'none', 'with', 1.1),
  ('subtract',  'with', 'with', 1.5);

-- Образцы: фраза, которую Рита понимает наверняка, и та же команда записью RCL. Их Рита показывает модели и агенту,
-- когда не поняла шаг («пиши так»), и в справке cad_rita_help.
UPDATE rita_command SET example_ru = 'Основание — плита 300×200×20 в точке (0, 0, 0)', example_rcl = 'box name=основание size=300,200,20 at=0,0,0' WHERE name = 'box';
UPDATE rita_command SET example_ru = 'Стойка — цилиндр Ø40 высотой 120 на основании', example_rcl = 'cylinder name=стойка d=40 h=120 on=основание' WHERE name = 'cylinder';
UPDATE rita_command SET example_ru = 'Втулка — труба Ø30, внутренний диаметр 20, длина 40', example_rcl = 'tube name=втулка d=30 id=20 h=40' WHERE name = 'tube';
UPDATE rita_command SET example_ru = 'Шар диаметром 50 с центром в точке (0, 0, 100)', example_rcl = 'sphere d=50 at=0,0,100' WHERE name = 'sphere';
UPDATE rita_command SET example_ru = 'Конус: диаметр основания 80, верхний диаметр 40, высота 60', example_rcl = 'cone d1=80 d2=40 h=60' WHERE name = 'cone';
UPDATE rita_command SET example_ru = 'Ступенчатый вал: Ø40 длиной 50, Ø30 длиной 80', example_rcl = 'shaft name=вал steps=40:50;30:80' WHERE name = 'shaft';
UPDATE rita_command SET example_ru = 'Отверстие Ø10 в точке (40, 30) на верхней грани плиты', example_rcl = 'hole body=плита d=10 face=top pos=40,30' WHERE name = 'hole';
UPDATE rita_command SET example_ru = '4 отверстия Ø9 по углам основания с отступом 15', example_rcl = 'holes body=основание d=9 layout=corners inset=15 count=4' WHERE name = 'holes';
UPDATE rita_command SET example_ru = 'Карман 40×20 глубиной 5 на верхней грани корпуса', example_rcl = 'pocket body=корпус size=40,20 depth=5 face=top' WHERE name = 'pocket';
UPDATE rita_command SET example_ru = 'Скругли вертикальные рёбра основания R10', example_rcl = 'fillet body=основание r=10 edges=vertical' WHERE name = 'fillet';
UPDATE rita_command SET example_ru = 'Фаска 1 на верхних рёбрах крышки', example_rcl = 'chamfer body=крышка c=1 edges=top' WHERE name = 'chamfer';
UPDATE rita_command SET example_ru = 'Сделай корпус полым, стенка 2, открыт сверху', example_rcl = 'shell body=корпус wall=2 open=top' WHERE name = 'shell';
UPDATE rita_command SET example_ru = 'Объедини стойку с основанием', example_rcl = 'union body=стойка with=основание' WHERE name = 'union';
UPDATE rita_command SET example_ru = 'Вычти цилиндр из корпуса', example_rcl = 'subtract body=корпус with=цилиндр' WHERE name = 'subtract';
UPDATE rita_command SET example_ru = 'Пересечение шара и куба', example_rcl = 'intersect body=шар with=куб' WHERE name = 'intersect';
UPDATE rita_command SET example_ru = 'Сдвинь стойку на 50 по X', example_rcl = 'move body=стойка dist=50 axis=x' WHERE name = 'move';
UPDATE rita_command SET example_ru = 'Отзеркаль ребро относительно плоскости YZ', example_rcl = 'mirror body=ребро plane=yz' WHERE name = 'mirror';
UPDATE rita_command SET example_ru = 'Размножь ножку: 4 штуки с шагом 300 по X', example_rcl = 'array body=ножка count=4 step=300 axis=x' WHERE name = 'array';
UPDATE rita_command SET example_ru = 'Корпус из алюминия', example_rcl = 'color body=корпус color=aluminum' WHERE name = 'color';
UPDATE rita_command SET example_ru = 'Удали стойку', example_rcl = 'remove body=стойка' WHERE name = 'remove';
UPDATE rita_command SET example_ru = 'Сделай плиту толще, 20 мм', example_rcl = 'resize body=плита h=20' WHERE name = 'resize';
UPDATE rita_command SET example_ru = 'Покажи вид сверху', example_rcl = 'view view=top' WHERE name = 'view';
