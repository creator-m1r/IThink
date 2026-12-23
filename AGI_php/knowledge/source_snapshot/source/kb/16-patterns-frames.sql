-- Рита: структуры смысла — конструкции предложений и фреймы команд.
-- rita_pattern задаёт порядок семантических ролей в предложении (seq — роли через запятую): по нему алгоритм
-- семантического разбора (этап 18) собирает команду из слов, а слова подстраиваются под фактическую структуру.
-- rita_frame говорит, какая роль ложится в какой слот каждой команды RCL: «смысл команды» без привязки к словам.
-- Слоты — из rita_slot (10-language.sql, 16-rcl-features.sql), роли — из rita_role (15-semantic-roles.sql).
-- Вес w — сила соответствия (1 по умолчанию): при споре роль выбирает слот с большим весом.
--
-- Заполнение — REPLACE INTO, повторный запуск не плодит дублей.

REPLACE INTO rita_pattern (id, title_ru, seq, note_ru) VALUES
  ('imper_create', 'Побуждение: создать объект', 'action,object,param,modifier',
   'Глагол создания, объект, его параметры и признаки. Пример: «Создай основание — брус 300×200×20 в точке (0, 0, 0)».'),
  ('imper_modify', 'Побуждение: изменить объект', 'action,object,param',
   'Глагол изменения, готовый объект и новые параметры. Пример: «Измени высоту стойки на 150».'),
  ('ellipsis', 'Пропуск глагола: только объект и параметры', 'object,param',
   'Глагол опущен, смысл ясен из объектa и чисел. Пример: «Брус 200×150×12».'),
  ('question_spec', 'Вопрос о параметре объекта', 'param,object',
   'Вопрос «сколько» или «какой» ставит параметр впереди объекта. Пример: «Сколько отверстий Ø9?».'),
  ('question_how', 'Вопрос о способе действия', 'action,object',
   'Вопрос «как сделать» ставит действие впереди объекта. Пример: «Как сделать отверстие в плите?».');

-- Фреймы команд: роль → слот. Команда без фрейма здесь — «none» (строка рассуждения без построения).
REPLACE INTO rita_frame (command, role, slot, w) VALUES
  -- Брус: имя нового тела, размеры и положение, материал.
  ('box', 'object',   'name',   1.0),
  ('box', 'param',    'size',   1.0),
  ('box', 'param',    'at',     1.0),
  ('box', 'param',    'center', 0.9),
  ('box', 'location', 'on',     1.0),
  ('box', 'location', 'pos',    0.9),
  ('box', 'value',    'count',  0.8),
  ('box', 'material', 'color',  1.0),

  -- Цилиндр: диаметр, высота, положение.
  ('cylinder', 'object',   'name',  1.0),
  ('cylinder', 'param',    'd',     1.0),
  ('cylinder', 'param',    'h',     1.0),
  ('cylinder', 'param',    'at',    1.0),
  ('cylinder', 'param',    'r',     0.7),
  ('cylinder', 'param',    'axis',  0.8),
  ('cylinder', 'location', 'on',    1.0),
  ('cylinder', 'location', 'pos',   0.9),
  ('cylinder', 'value',    'count', 0.8),
  ('cylinder', 'material', 'color', 1.0),

  -- Труба: наружный и внутренний диаметр, стенка, высота.
  ('tube', 'object',   'name',  1.0),
  ('tube', 'param',    'd',     1.0),
  ('tube', 'param',    'id',    1.0),
  ('tube', 'param',    'wall',  0.9),
  ('tube', 'param',    'h',     1.0),
  ('tube', 'param',    'at',    1.0),
  ('tube', 'location', 'on',    1.0),
  ('tube', 'location', 'pos',   0.9),
  ('tube', 'value',    'count', 0.8),
  ('tube', 'material', 'color', 1.0),

  -- Шар: диаметр и центр.
  ('sphere', 'object',   'name',  1.0),
  ('sphere', 'param',    'd',     1.0),
  ('sphere', 'param',    'r',     0.7),
  ('sphere', 'param',    'at',    1.0),
  ('sphere', 'location', 'on',    1.0),
  ('sphere', 'location', 'pos',   0.9),
  ('sphere', 'value',    'count', 0.8),
  ('sphere', 'material', 'color', 1.0),

  -- Конус: диаметры основания и верха, высота.
  ('cone', 'object',   'name',  1.0),
  ('cone', 'param',    'd1',    1.0),
  ('cone', 'param',    'd2',    1.0),
  ('cone', 'param',    'h',     1.0),
  ('cone', 'param',    'at',    1.0),
  ('cone', 'location', 'on',    1.0),
  ('cone', 'location', 'pos',   0.9),
  ('cone', 'value',    'count', 0.8),
  ('cone', 'material', 'color', 1.0),

  -- Вал: ступени по порядку.
  ('shaft', 'object',   'name',  1.0),
  ('shaft', 'param',    'steps', 1.0),
  ('shaft', 'param',    'at',    1.0),
  ('shaft', 'param',    'axis',  0.8),
  ('shaft', 'material', 'color', 1.0),

  -- Одно отверстие: тело, диаметр (или резьба), грань и место.
  ('hole', 'object',   'body',    1.0),
  ('hole', 'param',    'd',       1.0),
  ('hole', 'param',    'depth',   1.0),
  ('hole', 'param',    'r',       0.7),
  ('hole', 'param',    'thread',  0.9),
  ('hole', 'param',    'pos',     1.0),
  ('hole', 'param',    'at',      0.9),
  ('hole', 'location', 'face',    1.0),
  ('hole', 'modifier', 'through', 1.0),

  -- Группа отверстий: расстановка ведёт роль направления, число — роль значения.
  ('holes', 'object',    'body',   1.0),
  ('holes', 'param',     'd',      1.0),
  ('holes', 'param',     'depth',  1.0),
  ('holes', 'param',     'thread', 0.9),
  ('holes', 'value',     'count',  1.0),
  ('holes', 'direction', 'layout', 1.0),
  ('holes', 'param',     'rows',   0.9),
  ('holes', 'param',     'cols',   0.9),
  ('holes', 'param',     'inset',  0.9),
  ('holes', 'param',     'pcd',    0.9),
  ('holes', 'param',     'step',   0.9),
  ('holes', 'param',     'points', 0.9),
  ('holes', 'param',     'pos',    0.9),
  ('holes', 'location',  'face',   1.0),

  -- Карман: размер, глубина, грань.
  ('pocket', 'object',   'body',    1.0),
  ('pocket', 'param',    'size',    1.0),
  ('pocket', 'param',    'depth',   1.0),
  ('pocket', 'param',    'd',       0.9),
  ('pocket', 'param',    'pos',     0.9),
  ('pocket', 'location', 'face',    1.0),
  ('pocket', 'modifier', 'through', 1.0),

  -- Скругление: радиус и рёбра.
  ('fillet', 'object',   'body',  1.0),
  ('fillet', 'param',    'r',     1.0),
  ('fillet', 'modifier', 'edges', 1.0),

  -- Фаска: размер и рёбра.
  ('chamfer', 'object',   'body',  1.0),
  ('chamfer', 'param',    'c',     1.0),
  ('chamfer', 'modifier', 'edges', 1.0),

  -- Оболочка: стенка и открытая грань (или сразу размеры бруса).
  ('shell', 'object',   'body',  1.0),
  ('shell', 'param',    'name',  0.8),
  ('shell', 'param',    'size',  0.9),
  ('shell', 'param',    'at',    0.9),
  ('shell', 'param',    'wall',  1.0),
  ('shell', 'modifier', 'open',  1.0),

  -- Объединение, вычитание, пересечение: два тела.
  ('union',     'object', 'body', 1.0),
  ('union',     'object', 'with', 1.0),
  ('subtract',  'object', 'body', 1.0),
  ('subtract',  'object', 'with', 1.0),
  ('intersect', 'object', 'body', 1.0),
  ('intersect', 'object', 'with', 1.0),

  -- Перемещение и поворот: сдвиг или угол, ось, копия.
  ('move', 'object',    'body',   1.0),
  ('move', 'param',     'dist',   1.0),
  ('move', 'param',     'by',     1.0),
  ('move', 'param',     'rotate', 1.0),
  ('move', 'direction', 'axis',   1.0),
  ('move', 'modifier',  'copy',   1.0),

  -- Зеркало: плоскость и смещение.
  ('mirror', 'object',   'body',  1.0),
  ('mirror', 'location', 'plane', 1.0),
  ('mirror', 'param',    'at',    0.9),
  ('mirror', 'modifier', 'merge', 1.0),

  -- Массив: число копий, шаг, линия или круг.
  ('array', 'object',    'body',   1.0),
  ('array', 'value',     'count',  1.0),
  ('array', 'param',     'step',   1.0),
  ('array', 'param',     'by',     0.9),
  ('array', 'param',     'angle',  0.9),
  ('array', 'direction', 'layout', 1.0),
  ('array', 'direction', 'axis',   1.0),

  -- Масштаб: один коэффициент или три.
  ('scale', 'object',   'body',    1.0),
  ('scale', 'param',    'factor',  1.0),
  ('scale', 'param',    'factors', 1.0),
  ('scale', 'modifier', 'copy',    1.0),

  -- Цвет и материал.
  ('color', 'object',   'body',  1.0),
  ('color', 'material', 'color', 1.0),

  -- Удаление.
  ('remove', 'object', 'body', 1.0),

  -- Изменение размеров уже построенного тела.
  ('resize', 'object', 'body', 1.0),
  ('resize', 'param',  'size', 1.0),
  ('resize', 'param',  'h',    1.0),
  ('resize', 'param',  'd',    1.0),
  ('resize', 'param',  'l',    1.0),
  ('resize', 'param',  'w',    1.0),

  -- Слой: тела и имя слоя.
  ('layer', 'object',   'add',  1.0),
  ('layer', 'param',    'name', 1.0),
  ('layer', 'modifier', 'hide', 1.0),

  -- Вид камеры.
  ('view', 'param', 'view', 1.0),

  -- Резьба: тело вала, номинальный размер M и длина.
  ('thread', 'object',   'body',   1.0),
  ('thread', 'param',    'size',   1.0),
  ('thread', 'param',    'd',      0.9),
  ('thread', 'param',    'pitch',  0.8),
  ('thread', 'param',    'length', 1.0),
  ('thread', 'location', 'from',   0.8),
  ('thread', 'modifier', 'mode',   1.0),
  ('thread', 'modifier', 'handed', 1.0);
