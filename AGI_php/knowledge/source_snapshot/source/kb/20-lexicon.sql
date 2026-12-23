-- Рита — словарь: слова, сочетания и сокращения → понятия с весами.
--
-- Форму пишут как есть («отверстие», «по углам», «бр»); основу считает сборка базы тем же разбором, что и у фраз
-- (stem в Rita/js/rita-text.mjs: «отверстиями» → «отверст»). mode: stem — совпадение основы (все падежи), prefix — слово начинается с
-- основы («сверл» — сверли, сверлим, сверловка), exact — слово целиком (сокращения, формы множественного числа).
-- Новое слово модели или человека, которое Рита не поняла, видно в журнале — его добавляют сюда (или веса учатся сами).

-- ── Команды ─────────────────────────────────────────────────────────────────────────────────────────────────────
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('брус', 'cmd:box', 3, 'stem', 'ru'), ('брусок', 'cmd:box', 3, 'stem', 'ru'), ('параллелепипед', 'cmd:box', 3, 'stem', 'ru'),
  ('куб', 'cmd:box', 3, 'stem', 'ru'), ('кубик', 'cmd:box', 3, 'stem', 'ru'), ('прямоугольник', 'cmd:box', 1.5, 'stem', 'ru'),
  ('прямоугольный', 'cmd:box', 1, 'stem', 'ru'),
  ('box', 'cmd:box', 3, 'stem', 'en'), ('block', 'cmd:box', 2.5, 'stem', 'en'), ('cube', 'cmd:box', 3, 'stem', 'en'), ('cuboid', 'cmd:box', 3, 'stem', 'en'),
  ('бр', 'cmd:box', 3, 'exact', 'abbr'), ('бx', 'cmd:box', 2, 'exact', 'abbr'),

  ('цилиндр', 'cmd:cylinder', 3, 'stem', 'ru'), ('стержень', 'cmd:cylinder', 2.5, 'stem', 'ru'), ('пруток', 'cmd:cylinder', 2.5, 'stem', 'ru'),
  ('cylinder', 'cmd:cylinder', 3, 'stem', 'en'), ('rod', 'cmd:cylinder', 2.5, 'stem', 'en'),
  ('цил', 'cmd:cylinder', 3, 'exact', 'abbr'), ('цл', 'cmd:cylinder', 3, 'exact', 'abbr'), ('cyl', 'cmd:cylinder', 3, 'exact', 'abbr'),

  ('труба', 'cmd:tube', 3, 'stem', 'ru'), ('трубка', 'cmd:tube', 3, 'stem', 'ru'), ('полый цилиндр', 'cmd:tube', 3, 'stem', 'ru'),
  ('tube', 'cmd:tube', 3, 'stem', 'en'), ('pipe', 'cmd:tube', 3, 'stem', 'en'), ('hollow cylinder', 'cmd:tube', 3, 'stem', 'en'),
  ('тр', 'cmd:tube', 3, 'exact', 'abbr'),

  ('шар', 'cmd:sphere', 3, 'stem', 'ru'), ('шарик', 'cmd:sphere', 3, 'stem', 'ru'), ('сфера', 'cmd:sphere', 3, 'stem', 'ru'),
  ('sphere', 'cmd:sphere', 3, 'stem', 'en'), ('ball', 'cmd:sphere', 3, 'stem', 'en'), ('сф', 'cmd:sphere', 3, 'exact', 'abbr'),

  ('конус', 'cmd:cone', 3, 'stem', 'ru'), ('конический', 'cmd:cone', 2, 'stem', 'ru'), ('усеченный конус', 'cmd:cone', 3.5, 'stem', 'ru'),
  ('cone', 'cmd:cone', 3, 'stem', 'en'), ('кон', 'cmd:cone', 3, 'exact', 'abbr'),

  ('ступенчатый', 'cmd:shaft', 2.5, 'stem', 'ru'), ('ступень', 'cmd:shaft', 1.5, 'stem', 'ru'), ('ступени', 'cmd:shaft', 1.5, 'exact', 'ru'),
  ('ступенями', 'cmd:shaft', 1.5, 'exact', 'ru'), ('shaft', 'cmd:shaft', 2, 'stem', 'en'), ('stepped', 'cmd:shaft', 2.5, 'stem', 'en'),
  ('ст.вал', 'cmd:shaft', 3, 'exact', 'abbr'),

  ('отверстие', 'cmd:hole', 3, 'stem', 'ru'), ('дырка', 'cmd:hole', 2.5, 'stem', 'ru'), ('сверл', 'cmd:hole', 2.5, 'prefix', 'ru'),
  ('просверл', 'cmd:hole', 2.5, 'prefix', 'ru'), ('засверл', 'cmd:hole', 2.5, 'prefix', 'ru'), ('высверл', 'cmd:hole', 2.5, 'prefix', 'ru'),
  ('hole', 'cmd:hole', 3, 'stem', 'en'), ('drill', 'cmd:hole', 2.5, 'stem', 'en'), ('bore', 'cmd:hole', 2, 'stem', 'en'),
  ('отв', 'cmd:hole', 3, 'exact', 'abbr'),
  -- множественное число: та же основа, что у единственного, — различают формы целиком
  ('отверстия', 'cmd:holes', 1.5, 'exact', 'ru'), ('отверстий', 'cmd:holes', 2, 'exact', 'ru'), ('отверстиями', 'cmd:holes', 2, 'exact', 'ru'),
  ('отверстиях', 'cmd:holes', 2, 'exact', 'ru'), ('holes', 'cmd:holes', 2, 'exact', 'en'), ('отв-я', 'cmd:holes', 2, 'exact', 'abbr'),

  ('карман', 'cmd:pocket', 3, 'stem', 'ru'), ('выемка', 'cmd:pocket', 3, 'stem', 'ru'), ('паз', 'cmd:pocket', 2.5, 'stem', 'ru'),
  ('вырез', 'cmd:pocket', 2.5, 'stem', 'ru'), ('выборка', 'cmd:pocket', 3, 'stem', 'ru'), ('углубление', 'cmd:pocket', 3, 'stem', 'ru'),
  ('окно', 'cmd:pocket', 2, 'stem', 'ru'), ('pocket', 'cmd:pocket', 3, 'stem', 'en'), ('recess', 'cmd:pocket', 3, 'stem', 'en'),
  ('cutout', 'cmd:pocket', 3, 'stem', 'en'), ('slot', 'cmd:pocket', 2, 'stem', 'en'), ('карм', 'cmd:pocket', 3, 'exact', 'abbr'),

  ('скругл', 'cmd:fillet', 3, 'prefix', 'ru'), ('закругл', 'cmd:fillet', 3, 'prefix', 'ru'), ('fillet', 'cmd:fillet', 3, 'stem', 'en'),
  ('round off', 'cmd:fillet', 3, 'stem', 'en'), ('ск', 'cmd:fillet', 3, 'exact', 'abbr'), ('скр', 'cmd:fillet', 3, 'exact', 'abbr'),

  ('фаск', 'cmd:chamfer', 3, 'prefix', 'ru'), ('chamfer', 'cmd:chamfer', 3, 'stem', 'en'), ('bevel', 'cmd:chamfer', 2.5, 'stem', 'en'),
  ('фас', 'cmd:chamfer', 3, 'exact', 'abbr'),

  ('оболочка', 'cmd:shell', 3, 'stem', 'ru'), ('полый', 'cmd:shell', 2, 'stem', 'ru'), ('пустотелый', 'cmd:shell', 2.5, 'stem', 'ru'),
  ('shell', 'cmd:shell', 3, 'stem', 'en'), ('hollow', 'cmd:shell', 2, 'stem', 'en'), ('обол', 'cmd:shell', 3, 'exact', 'abbr'),

  ('объедин', 'cmd:union', 3, 'prefix', 'ru'), ('соедин', 'cmd:union', 2, 'prefix', 'ru'), ('сплав', 'cmd:union', 2, 'prefix', 'ru'),
  ('слей', 'cmd:union', 2, 'exact', 'ru'), ('приварить', 'cmd:union', 2, 'stem', 'ru'), ('привари', 'cmd:union', 2, 'exact', 'ru'),
  ('union', 'cmd:union', 3, 'stem', 'en'), ('fuse', 'cmd:union', 3, 'stem', 'en'), ('join', 'cmd:union', 2.5, 'stem', 'en'),
  ('merge', 'cmd:union', 2, 'stem', 'en'), ('об', 'cmd:union', 3, 'exact', 'abbr'),

  ('вычт', 'cmd:subtract', 3, 'prefix', 'ru'), ('вычит', 'cmd:subtract', 3, 'prefix', 'ru'), ('вычесть', 'cmd:subtract', 3, 'exact', 'ru'),
  ('subtract', 'cmd:subtract', 3, 'stem', 'en'), ('minus', 'cmd:subtract', 2, 'exact', 'en'), ('выч', 'cmd:subtract', 3, 'exact', 'abbr'),

  ('пересечение', 'cmd:intersect', 3, 'stem', 'ru'), ('пересеки', 'cmd:intersect', 3, 'exact', 'ru'), ('общая часть', 'cmd:intersect', 3, 'stem', 'ru'),
  ('intersect', 'cmd:intersect', 3, 'stem', 'en'), ('intersection', 'cmd:intersect', 3, 'stem', 'en'), ('перес', 'cmd:intersect', 3, 'exact', 'abbr'),

  ('сдвин', 'cmd:move', 3, 'prefix', 'ru'), ('передвин', 'cmd:move', 3, 'prefix', 'ru'), ('подвин', 'cmd:move', 3, 'prefix', 'ru'),
  ('перемест', 'cmd:move', 3, 'prefix', 'ru'), ('смест', 'cmd:move', 2.5, 'prefix', 'ru'), ('поверн', 'cmd:move', 3, 'prefix', 'ru'),
  ('поворот', 'cmd:move', 2.5, 'stem', 'ru'),
  ('move', 'cmd:move', 3, 'stem', 'en'), ('shift', 'cmd:move', 3, 'stem', 'en'), ('translate', 'cmd:move', 3, 'stem', 'en'),
  ('rotate', 'cmd:move', 3, 'stem', 'en'), ('сдв', 'cmd:move', 3, 'exact', 'abbr'), ('пов', 'cmd:move', 3, 'exact', 'abbr'),

  ('зеркал', 'cmd:mirror', 3, 'prefix', 'ru'), ('отзеркал', 'cmd:mirror', 3, 'prefix', 'ru'), ('отраз', 'cmd:mirror', 2.5, 'prefix', 'ru'),
  ('симметрично', 'cmd:mirror', 2, 'stem', 'ru'), ('mirror', 'cmd:mirror', 3, 'stem', 'en'), ('зерк', 'cmd:mirror', 3, 'exact', 'abbr'),

  ('массив', 'cmd:array', 3, 'stem', 'ru'), ('размнож', 'cmd:array', 3, 'prefix', 'ru'), ('повтори', 'cmd:array', 2, 'exact', 'ru'),
  ('копии', 'cmd:array', 1.5, 'exact', 'ru'), ('копий', 'cmd:array', 1.5, 'exact', 'ru'),
  ('array', 'cmd:array', 3, 'stem', 'en'), ('pattern', 'cmd:array', 2.5, 'stem', 'en'), ('мас', 'cmd:array', 3, 'exact', 'abbr'),

  ('покрас', 'cmd:color', 3, 'prefix', 'ru'), ('окрас', 'cmd:color', 3, 'prefix', 'ru'), ('цвет', 'cmd:color', 2.5, 'stem', 'ru'),
  ('материал', 'cmd:color', 2, 'stem', 'ru'), ('color', 'cmd:color', 3, 'stem', 'en'), ('colour', 'cmd:color', 3, 'stem', 'en'),
  ('paint', 'cmd:color', 3, 'stem', 'en'), ('material', 'cmd:color', 2, 'stem', 'en'), ('цв', 'cmd:color', 3, 'exact', 'abbr'),

  ('удал', 'cmd:remove', 3, 'prefix', 'ru'), ('убер', 'cmd:remove', 3, 'prefix', 'ru'), ('убра', 'cmd:remove', 3, 'prefix', 'ru'),
  ('delete', 'cmd:remove', 3, 'stem', 'en'), ('remove', 'cmd:remove', 3, 'stem', 'en'), ('уд', 'cmd:remove', 3, 'exact', 'abbr'),

  ('увелич', 'cmd:resize', 2.5, 'prefix', 'ru'), ('уменьш', 'cmd:resize', 2.5, 'prefix', 'ru'), ('измени', 'cmd:resize', 2, 'exact', 'ru'),
  ('толще', 'cmd:resize', 2.5, 'exact', 'ru'), ('тоньше', 'cmd:resize', 2.5, 'exact', 'ru'), ('выше', 'cmd:resize', 2, 'exact', 'ru'),
  ('ниже', 'cmd:resize', 1.5, 'exact', 'ru'), ('длиннее', 'cmd:resize', 2.5, 'exact', 'ru'), ('короче', 'cmd:resize', 2.5, 'exact', 'ru'),
  ('шире', 'cmd:resize', 2.5, 'exact', 'ru'), ('уже', 'cmd:resize', 0.5, 'exact', 'ru'),
  ('resize', 'cmd:resize', 3, 'stem', 'en'), ('размер', 'cmd:resize', 0.5, 'stem', 'ru'),

  ('вид', 'cmd:view', 3, 'stem', 'ru'), ('покаж', 'cmd:view', 2, 'prefix', 'ru'), ('камера', 'cmd:view', 2, 'stem', 'ru'),
  ('view', 'cmd:view', 3, 'stem', 'en'), ('show', 'cmd:view', 2, 'stem', 'en'), ('camera', 'cmd:view', 2, 'stem', 'en'),
  ('изометри', 'cmd:view', 2, 'prefix', 'ru'), ('isometric', 'cmd:view', 2, 'stem', 'en');

-- ── Форма — прилагательное, а не команда: «круглый карман», «цилиндрический корпус» (веса shape → cmd) ───────────
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('круглый', 'shape:round', 1, 'stem', 'ru'), ('цилиндрический', 'shape:round', 1, 'stem', 'ru'), ('round', 'shape:round', 1, 'exact', 'en'),
  ('прямоугольный', 'shape:rect', 1, 'stem', 'ru'), ('квадратный', 'shape:rect', 1, 'stem', 'ru'), ('rectangular', 'shape:rect', 1, 'stem', 'en'),
  ('square', 'shape:rect', 1, 'stem', 'en');

-- ── Детали: имя тела и подсказка команды (веса part → cmd — в 30-weights.sql) ─────────────────────────────────────
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('плита', 'part:плита', 1, 'stem', 'ru'), ('пластина', 'part:пластина', 1, 'stem', 'ru'), ('основание', 'part:основание', 1, 'stem', 'ru'),
  ('станина', 'part:станина', 1, 'stem', 'ru'), ('стойка', 'part:стойка', 1, 'stem', 'ru'), ('колонна', 'part:колонна', 1, 'stem', 'ru'),
  ('ножка', 'part:ножка', 1, 'stem', 'ru'), ('нога', 'part:ножка', 1, 'stem', 'ru'), ('опора', 'part:опора', 1, 'stem', 'ru'),
  ('балка', 'part:балка', 1, 'stem', 'ru'), ('рама', 'part:рама', 1, 'stem', 'ru'), ('кронштейн', 'part:кронштейн', 1, 'stem', 'ru'),
  ('фланец', 'part:фланец', 1, 'stem', 'ru'), ('фланц', 'part:фланец', 1, 'stem', 'ru'), ('диск', 'part:диск', 1, 'stem', 'ru'),
  ('шкив', 'part:шкив', 1, 'stem', 'ru'), ('колесо', 'part:колесо', 1, 'stem', 'ru'), ('колес', 'part:колесо', 1, 'stem', 'ru'),
  ('вал', 'part:вал', 1, 'stem', 'ru'), ('ось', 'part:ось', 0.6, 'exact', 'ru'), ('палец', 'part:палец', 1, 'stem', 'ru'),
  ('пальц', 'part:палец', 1, 'stem', 'ru'), ('штифт', 'part:штифт', 1, 'stem', 'ru'), ('втулка', 'part:втулка', 1, 'stem', 'ru'),
  ('шайба', 'part:шайба', 1, 'stem', 'ru'), ('кольцо', 'part:кольцо', 1, 'stem', 'ru'), ('корпус', 'part:корпус', 1, 'stem', 'ru'),
  ('крышка', 'part:крышка', 1, 'stem', 'ru'), ('ребро', 'part:ребро', 1, 'stem', 'ru'), ('рёбра', 'part:ребро', 1, 'stem', 'ru'),
  ('стенка', 'part:стенка', 1, 'stem', 'ru'), ('стол', 'part:стол', 1, 'stem', 'ru'), ('столешница', 'part:столешница', 1, 'stem', 'ru'),
  ('полка', 'part:полка', 1, 'stem', 'ru'), ('планка', 'part:планка', 1, 'stem', 'ru'), ('косынка', 'part:косынка', 1, 'stem', 'ru'),
  ('бобышка', 'part:бобышка', 1, 'stem', 'ru'), ('прилив', 'part:прилив', 1, 'stem', 'ru'), ('шпиндель', 'part:шпиндель', 1, 'stem', 'ru'),
  ('шпинделя', 'part:шпиндель', 1, 'exact', 'ru'), ('двигатель', 'part:двигатель', 1, 'stem', 'ru'), ('двигател', 'part:двигатель', 1, 'stem', 'ru'),
  ('мотор', 'part:мотор', 1, 'stem', 'ru'), ('рельс', 'part:рельс', 1, 'stem', 'ru'), ('направляющая', 'part:направляющая', 1, 'stem', 'ru'),
  ('каретка', 'part:каретка', 1, 'stem', 'ru'), ('салазки', 'part:салазки', 1, 'stem', 'ru'), ('кожух', 'part:кожух', 1, 'stem', 'ru'),
  ('бак', 'part:бак', 1, 'stem', 'ru'), ('поддон', 'part:поддон', 1, 'stem', 'ru'), ('панель', 'part:панель', 1, 'stem', 'ru'),
  ('пульт', 'part:пульт', 1, 'stem', 'ru'), ('дверь', 'part:дверь', 1, 'stem', 'ru'), ('двер', 'part:дверь', 1, 'stem', 'ru'),
  ('крыша', 'part:крыша', 1, 'stem', 'ru'), ('болт', 'part:болт', 1, 'stem', 'ru'), ('гайка', 'part:гайка', 1, 'stem', 'ru'),
  ('ручка', 'part:ручка', 1, 'stem', 'ru'), ('рукоятка', 'part:рукоятка', 1, 'stem', 'ru'), ('кнопка', 'part:кнопка', 1, 'stem', 'ru'),
  ('патрубок', 'part:патрубок', 1, 'stem', 'ru'), ('штуцер', 'part:штуцер', 1, 'stem', 'ru'), ('перегородка', 'part:перегородка', 1, 'stem', 'ru'),
  ('траверса', 'part:траверса', 1, 'stem', 'ru'), ('суппорт', 'part:суппорт', 1, 'stem', 'ru'), ('бабка', 'part:бабка', 1, 'stem', 'ru'),
  ('головка', 'part:головка', 1, 'stem', 'ru'), ('держатель', 'part:держатель', 1, 'stem', 'ru'), ('рычаг', 'part:рычаг', 1, 'stem', 'ru'),
  ('тяга', 'part:тяга', 1, 'stem', 'ru'), ('шестерня', 'part:шестерня', 1, 'stem', 'ru'), ('ступица', 'part:ступица', 1, 'stem', 'ru'),
  ('обод', 'part:обод', 1, 'stem', 'ru'), ('проставка', 'part:проставка', 1, 'stem', 'ru'), ('вставка', 'part:вставка', 1, 'stem', 'ru'),
  ('блок', 'part:блок', 1, 'stem', 'ru'), ('уголок', 'part:уголок', 1, 'stem', 'ru'), ('подставка', 'part:подставка', 1, 'stem', 'ru'),
  ('кожух', 'part:кожух', 1, 'stem', 'ru'), ('цапфа', 'part:цапфа', 1, 'stem', 'ru'), ('наконечник', 'part:наконечник', 1, 'stem', 'ru'),
  ('plate', 'part:plate', 1, 'stem', 'en'), ('base', 'part:base', 1, 'stem', 'en'), ('post', 'part:post', 1, 'stem', 'en'),
  ('column', 'part:column', 1, 'stem', 'en'), ('leg', 'part:leg', 1, 'stem', 'en'), ('support', 'part:support', 1, 'stem', 'en'),
  ('beam', 'part:beam', 1, 'stem', 'en'), ('frame', 'part:frame', 1, 'stem', 'en'), ('bracket', 'part:bracket', 1, 'stem', 'en'),
  ('flange', 'part:flange', 1, 'stem', 'en'), ('disc', 'part:disc', 1, 'stem', 'en'), ('disk', 'part:disc', 1, 'stem', 'en'),
  ('pulley', 'part:pulley', 1, 'stem', 'en'), ('wheel', 'part:wheel', 1, 'stem', 'en'), ('axle', 'part:axle', 1, 'stem', 'en'),
  ('pin', 'part:pin', 1, 'stem', 'en'), ('bushing', 'part:bushing', 1, 'stem', 'en'), ('sleeve', 'part:sleeve', 1, 'stem', 'en'),
  ('washer', 'part:washer', 1, 'stem', 'en'), ('ring', 'part:ring', 1, 'stem', 'en'), ('housing', 'part:housing', 1, 'stem', 'en'),
  ('cover', 'part:cover', 1, 'stem', 'en'), ('lid', 'part:lid', 1, 'stem', 'en'), ('rib', 'part:rib', 1, 'stem', 'en'),
  ('wall', 'part:wall', 0.6, 'stem', 'en'), ('table', 'part:table', 1, 'stem', 'en'), ('shelf', 'part:shelf', 1, 'stem', 'en'),
  ('motor', 'part:motor', 1, 'stem', 'en'), ('rail', 'part:rail', 1, 'stem', 'en'), ('carriage', 'part:carriage', 1, 'stem', 'en'),
  ('tank', 'part:tank', 1, 'stem', 'en'), ('tray', 'part:tray', 1, 'stem', 'en'), ('panel', 'part:panel', 1, 'stem', 'en'),
  ('door', 'part:door', 1, 'stem', 'en'), ('roof', 'part:roof', 1, 'stem', 'en'), ('bolt', 'part:bolt', 1, 'stem', 'en'),
  ('nut', 'part:nut', 1, 'stem', 'en'), ('handle', 'part:handle', 1, 'stem', 'en'), ('knob', 'part:knob', 1, 'stem', 'en'),
  ('boss', 'part:boss', 1, 'stem', 'en'), ('spindle', 'part:spindle', 1, 'stem', 'en'), ('body', 'part:body', 0.6, 'stem', 'en'),
  ('осн', 'part:основание', 1, 'exact', 'abbr'), ('пл', 'part:плита', 1, 'exact', 'abbr'), ('ст', 'part:стойка', 0.8, 'exact', 'abbr'),
  ('кор', 'part:корпус', 1, 'exact', 'abbr'), ('кр', 'part:крышка', 1, 'exact', 'abbr');

-- ── Подсказки параметров (cue:<…>; в какой параметр команды — cue_slot в 30-weights.sql) ──────────────────────────
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('диаметр', 'cue:diam', 1.0, 'stem', 'ru'), ('диам', 'cue:diam', 1.0, 'exact', 'abbr'), ('ø', 'cue:diam', 1.2, 'exact', 'abbr'),
  ('d', 'cue:diam', 1.1, 'exact', 'abbr'), ('д', 'cue:diam', 0.9, 'exact', 'abbr'), ('diameter', 'cue:diam', 1.0, 'stem', 'en'),
  ('dia', 'cue:diam', 1.0, 'exact', 'en'), ('наружный диаметр', 'cue:diam', 1.2, 'stem', 'ru'), ('внешний диаметр', 'cue:diam', 1.2, 'stem', 'ru'),
  ('outer diameter', 'cue:diam', 1.2, 'stem', 'en'), ('od', 'cue:diam', 1.0, 'exact', 'abbr'),
  ('внутренний диаметр', 'cue:inner', 1.4, 'stem', 'ru'), ('внутренним диаметром', 'cue:inner', 1.4, 'stem', 'ru'),
  ('отверстием', 'cue:inner', 0.5, 'exact', 'ru'), ('inner diameter', 'cue:inner', 1.4, 'stem', 'en'), ('id', 'cue:inner', 1.0, 'exact', 'abbr'),
  ('радиус', 'cue:rad', 1.0, 'stem', 'ru'), ('r', 'cue:rad', 1.1, 'exact', 'abbr'), ('р', 'cue:rad', 0.9, 'exact', 'abbr'),
  ('radius', 'cue:rad', 1.0, 'stem', 'en'),
  ('высота', 'cue:height', 1.0, 'stem', 'ru'), ('высот', 'cue:height', 1.0, 'stem', 'ru'), ('h', 'cue:height', 1.1, 'exact', 'abbr'),
  ('height', 'cue:height', 1.0, 'stem', 'en'), ('высокий', 'cue:height', 0.8, 'stem', 'ru'),
  ('длина', 'cue:len', 1.0, 'stem', 'ru'), ('длин', 'cue:len', 1.0, 'stem', 'ru'), ('l', 'cue:len', 1.1, 'exact', 'abbr'),
  ('length', 'cue:len', 1.0, 'stem', 'en'), ('long', 'cue:len', 0.8, 'stem', 'en'), ('длинный', 'cue:len', 0.8, 'stem', 'ru'),
  ('ширина', 'cue:width', 1.0, 'stem', 'ru'), ('шир', 'cue:width', 1.0, 'exact', 'abbr'), ('width', 'cue:width', 1.0, 'stem', 'en'),
  ('wide', 'cue:width', 0.8, 'stem', 'en'), ('b', 'cue:width', 0.6, 'exact', 'abbr'),
  ('толщина', 'cue:thick', 1.0, 'stem', 'ru'), ('толщ', 'cue:thick', 1.0, 'exact', 'abbr'), ('t', 'cue:thick', 1.0, 'exact', 'abbr'),
  ('s', 'cue:thick', 0.8, 'exact', 'abbr'), ('thickness', 'cue:thick', 1.0, 'stem', 'en'), ('thick', 'cue:thick', 1.0, 'stem', 'en'),
  ('глубина', 'cue:depth', 1.0, 'stem', 'ru'), ('глубин', 'cue:depth', 1.0, 'stem', 'ru'), ('гл', 'cue:depth', 1.1, 'exact', 'abbr'),
  ('depth', 'cue:depth', 1.0, 'stem', 'en'), ('deep', 'cue:depth', 1.0, 'stem', 'en'), ('глухое', 'cue:depth', 0.3, 'stem', 'ru'),
  ('стенка', 'cue:wall', 0.8, 'stem', 'ru'), ('стенкой', 'cue:wall', 1.2, 'exact', 'ru'), ('толщина стенки', 'cue:wall', 1.5, 'stem', 'ru'),
  ('толщиной стенки', 'cue:wall', 1.5, 'stem', 'ru'), ('стенки', 'cue:wall', 1.0, 'exact', 'ru'), ('wall', 'cue:wall', 1.0, 'stem', 'en'),
  ('отступ', 'cue:inset', 1.2, 'stem', 'ru'), ('отступом', 'cue:inset', 1.2, 'exact', 'ru'), ('от края', 'cue:inset', 1.2, 'stem', 'ru'),
  ('от краев', 'cue:inset', 1.2, 'stem', 'ru'), ('от кромки', 'cue:inset', 1.2, 'stem', 'ru'), ('inset', 'cue:inset', 1.2, 'stem', 'en'),
  ('from the edge', 'cue:inset', 1.2, 'stem', 'en'), ('from edges', 'cue:inset', 1.2, 'stem', 'en'), ('отст', 'cue:inset', 1.2, 'exact', 'abbr'),
  ('на окружности диаметром', 'cue:pcd', 2.0, 'stem', 'ru'), ('по окружности диаметром', 'cue:pcd', 2.0, 'stem', 'ru'),
  ('на окружности ø', 'cue:pcd', 2.0, 'stem', 'ru'), ('по окружности ø', 'cue:pcd', 2.0, 'stem', 'ru'), ('окружности ø', 'cue:pcd', 2.0, 'stem', 'ru'),
  ('окружности диаметром', 'cue:pcd', 2.0, 'stem', 'ru'), ('на диаметре', 'cue:pcd', 1.5, 'stem', 'ru'), ('pcd', 'cue:pcd', 2.0, 'exact', 'abbr'),
  ('bolt circle', 'cue:pcd', 2.0, 'stem', 'en'), ('on a circle of diameter', 'cue:pcd', 2.0, 'stem', 'en'), ('окр', 'cue:pcd', 1.2, 'exact', 'abbr'),
  ('шаг', 'cue:step', 1.0, 'stem', 'ru'), ('шагом', 'cue:step', 1.2, 'exact', 'ru'), ('через', 'cue:step', 0.8, 'exact', 'ru'),
  ('step', 'cue:step', 1.0, 'stem', 'en'), ('spacing', 'cue:step', 1.0, 'stem', 'en'), ('pitch', 'cue:step', 1.0, 'stem', 'en'),
  ('штук', 'cnt:count', 1.2, 'stem', 'ru'), ('шт', 'cnt:count', 1.2, 'exact', 'abbr'), ('количество', 'cue:count', 1.0, 'stem', 'ru'),
  ('pcs', 'cnt:count', 1.2, 'exact', 'abbr'), ('count', 'cue:count', 1.0, 'stem', 'en'), ('n', 'cue:count', 0.8, 'exact', 'abbr'),
  ('рядов', 'cnt:rows', 1.2, 'exact', 'ru'), ('ряда', 'cnt:rows', 1.2, 'exact', 'ru'), ('rows', 'cnt:rows', 1.2, 'exact', 'en'),
  ('столбцов', 'cnt:cols', 1.2, 'exact', 'ru'), ('столбца', 'cnt:cols', 1.2, 'exact', 'ru'), ('колонок', 'cnt:cols', 1.0, 'exact', 'ru'),
  ('columns', 'cnt:cols', 1.2, 'exact', 'en'), ('cols', 'cnt:cols', 1.2, 'exact', 'en'),
  ('угол', 'cue:angle', 0.8, 'exact', 'ru'), ('углом', 'cue:angle', 0.8, 'exact', 'ru'), ('градус', 'cue:angle', 1.2, 'stem', 'ru'),
  ('град', 'cue:angle', 1.2, 'exact', 'abbr'), ('°', 'cue:angle', 1.5, 'exact', 'abbr'), ('degrees', 'cue:angle', 1.2, 'stem', 'en'),
  ('deg', 'cue:angle', 1.2, 'exact', 'en'), ('начиная с угла', 'cue:start', 1.5, 'stem', 'ru'), ('начальный угол', 'cue:start', 1.5, 'stem', 'ru'),
  ('поверн', 'cue:rotate', 1.0, 'prefix', 'ru'), ('поворот', 'cue:rotate', 1.0, 'stem', 'ru'), ('rotate', 'cue:rotate', 1.0, 'stem', 'en'),
  ('размер', 'cue:size', 1.0, 'stem', 'ru'), ('размером', 'cue:size', 1.2, 'exact', 'ru'), ('габарит', 'cue:size', 1.0, 'stem', 'ru'),
  ('size', 'cue:size', 1.0, 'stem', 'en'), ('dimensions', 'cue:size', 1.0, 'stem', 'en'),
  ('в точке', 'cue:at', 1.4, 'stem', 'ru'), ('в точку', 'cue:at', 1.4, 'stem', 'ru'), ('с началом в', 'cue:at', 1.4, 'stem', 'ru'),
  ('начало в', 'cue:at', 1.4, 'stem', 'ru'), ('угол в', 'cue:at', 1.2, 'stem', 'ru'), ('координаты', 'cue:at', 1.2, 'stem', 'ru'),
  ('координатах', 'cue:at', 1.2, 'stem', 'ru'), ('at', 'cue:at', 1.2, 'exact', 'en'), ('at point', 'cue:at', 1.4, 'stem', 'en'),
  ('origin at', 'cue:at', 1.4, 'stem', 'en'), ('в начале координат', 'cue:origin', 2.0, 'stem', 'ru'), ('в начале', 'cue:origin', 1.5, 'stem', 'ru'),
  ('at the origin', 'cue:origin', 2.0, 'stem', 'en'), ('at origin', 'cue:origin', 2.0, 'stem', 'en'), ('в нуле', 'cue:origin', 1.5, 'stem', 'ru'),
  ('центр в', 'cue:center', 1.5, 'stem', 'ru'), ('с центром в', 'cue:center', 1.6, 'stem', 'ru'), ('центром в', 'cue:center', 1.6, 'stem', 'ru'),
  ('centered at', 'cue:center', 1.6, 'stem', 'en'), ('center at', 'cue:center', 1.6, 'stem', 'en'),
  ('на', 'cue:by', 0.6, 'exact', 'ru'), ('by', 'cue:by', 0.8, 'exact', 'en'),
  ('до', 'cue:to', 0.8, 'exact', 'ru'), ('to', 'cue:to', 0.6, 'exact', 'en');

-- ── Направления, грани, виды ─────────────────────────────────────────────────────────────────────────────────────
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('верх', 'dir:top', 1, 'prefix', 'ru'), ('сверху', 'dir:top', 1, 'stem', 'ru'), ('наверху', 'dir:top', 1, 'stem', 'ru'),
  ('торец', 'dir:top', 0.6, 'stem', 'ru'), ('торц', 'dir:top', 0.6, 'stem', 'ru'), ('top', 'dir:top', 1, 'stem', 'en'),
  ('upper', 'dir:top', 1, 'stem', 'en'),
  ('нижн', 'dir:bottom', 1, 'prefix', 'ru'), ('снизу', 'dir:bottom', 1, 'stem', 'ru'), ('низ', 'dir:bottom', 1, 'exact', 'ru'),
  ('днище', 'dir:bottom', 0.8, 'stem', 'ru'), ('bottom', 'dir:bottom', 1, 'stem', 'en'), ('lower', 'dir:bottom', 1, 'stem', 'en'),
  ('передн', 'dir:front', 1, 'prefix', 'ru'), ('спереди', 'dir:front', 1, 'stem', 'ru'), ('лицев', 'dir:front', 0.8, 'prefix', 'ru'),
  ('front', 'dir:front', 1, 'stem', 'en'),
  ('задн', 'dir:back', 1, 'prefix', 'ru'), ('сзади', 'dir:back', 1, 'stem', 'ru'), ('тыльн', 'dir:back', 0.8, 'prefix', 'ru'),
  ('back', 'dir:back', 1, 'stem', 'en'), ('rear', 'dir:back', 1, 'stem', 'en'),
  ('лев', 'dir:left', 1, 'prefix', 'ru'), ('слева', 'dir:left', 1, 'stem', 'ru'), ('left', 'dir:left', 1, 'stem', 'en'),
  ('прав', 'dir:right', 1, 'prefix', 'ru'), ('справа', 'dir:right', 1, 'stem', 'ru'), ('боков', 'dir:right', 0.5, 'prefix', 'ru'),
  ('сбоку', 'dir:right', 0.5, 'stem', 'ru'), ('right', 'dir:right', 1, 'stem', 'en'), ('side', 'dir:right', 0.5, 'stem', 'en'),
  ('вертикальн', 'dir:vertical', 1, 'prefix', 'ru'), ('vertical', 'dir:vertical', 1, 'stem', 'en'),
  ('все', 'dir:all', 1, 'exact', 'ru'), ('всех', 'dir:all', 1, 'exact', 'ru'), ('всем', 'dir:all', 1, 'exact', 'ru'), ('всё', 'dir:all', 1, 'exact', 'ru'),
  ('all', 'dir:all', 1, 'exact', 'en'), ('every', 'dir:all', 1, 'exact', 'en'),
  ('изометри', 'view:iso', 1, 'prefix', 'ru'), ('аксонометри', 'view:iso', 1, 'prefix', 'ru'), ('iso', 'view:iso', 1, 'stem', 'en'),
  ('isometric', 'view:iso', 1, 'stem', 'en'), ('целиком', 'view:fit', 1, 'stem', 'ru'), ('показать всё', 'view:fit', 1.2, 'stem', 'ru'),
  ('покажи всё', 'view:fit', 1.2, 'stem', 'ru'), ('fit', 'view:fit', 1, 'stem', 'en'), ('закрыт', 'open:none', 1, 'prefix', 'ru'),
  ('closed', 'open:none', 1, 'stem', 'en');

-- ── Расстановка, оси, плоскости ─────────────────────────────────────────────────────────────────────────────────
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('по углам', 'lay:corners', 3, 'stem', 'ru'), ('в углах', 'lay:corners', 3, 'stem', 'ru'), ('углам', 'lay:corners', 2, 'stem', 'ru'),
  ('угл', 'lay:corners', 1.5, 'exact', 'abbr'), ('corners', 'lay:corners', 3, 'stem', 'en'), ('corner', 'lay:corners', 2, 'stem', 'en'),
  ('по окружности', 'lay:circle', 3, 'stem', 'ru'), ('на окружности', 'lay:circle', 3, 'stem', 'ru'), ('по кругу', 'lay:circle', 3, 'stem', 'ru'),
  ('окружност', 'lay:circle', 1.5, 'stem', 'ru'), ('кругов', 'lay:circle', 2, 'prefix', 'ru'), ('радиально', 'lay:circle', 1.5, 'stem', 'ru'),
  ('circular', 'lay:circle', 3, 'stem', 'en'), ('on a circle', 'lay:circle', 3, 'stem', 'en'), ('polar', 'lay:circle', 2, 'stem', 'en'),
  ('окр', 'lay:circle', 1.5, 'exact', 'abbr'),
  ('сеткой', 'lay:grid', 3, 'stem', 'ru'), ('сетка', 'lay:grid', 3, 'stem', 'ru'), ('матрица', 'lay:grid', 2, 'stem', 'ru'),
  ('grid', 'lay:grid', 3, 'stem', 'en'), ('сет', 'lay:grid', 2, 'exact', 'abbr'),
  ('в ряд', 'lay:row', 3, 'stem', 'ru'), ('рядом', 'lay:row', 1.5, 'exact', 'ru'), ('ряд', 'lay:row', 2, 'exact', 'ru'),
  ('в линию', 'lay:row', 3, 'stem', 'ru'), ('вдоль', 'lay:row', 0.8, 'exact', 'ru'), ('in a row', 'lay:row', 3, 'stem', 'en'),
  ('row', 'lay:row', 2, 'stem', 'en'), ('linear', 'lay:row', 2, 'stem', 'en'), ('линейн', 'lay:row', 2, 'prefix', 'ru'),
  ('в точках', 'lay:points', 3, 'exact', 'ru'), ('точках', 'lay:points', 2, 'exact', 'ru'), ('at points', 'lay:points', 3, 'exact', 'en'),
  ('по x', 'axis:x', 2, 'stem', 'ru'), ('по оси x', 'axis:x', 2.5, 'stem', 'ru'), ('вдоль x', 'axis:x', 2, 'stem', 'ru'), ('оси x', 'axis:x', 2, 'stem', 'ru'),
  ('по х', 'axis:x', 2, 'stem', 'ru'), ('вдоль оси x', 'axis:x', 2.5, 'stem', 'ru'), ('along x', 'axis:x', 2, 'stem', 'en'), ('x', 'axis:x', 0.8, 'exact', 'en'),
  ('по y', 'axis:y', 2, 'stem', 'ru'), ('по оси y', 'axis:y', 2.5, 'stem', 'ru'), ('вдоль y', 'axis:y', 2, 'stem', 'ru'), ('оси y', 'axis:y', 2, 'stem', 'ru'),
  ('по у', 'axis:y', 2, 'stem', 'ru'), ('вдоль оси y', 'axis:y', 2.5, 'stem', 'ru'), ('along y', 'axis:y', 2, 'stem', 'en'), ('y', 'axis:y', 0.8, 'exact', 'en'),
  ('по z', 'axis:z', 2, 'stem', 'ru'), ('по оси z', 'axis:z', 2.5, 'stem', 'ru'), ('вдоль z', 'axis:z', 2, 'stem', 'ru'), ('оси z', 'axis:z', 2, 'stem', 'ru'),
  ('вдоль оси z', 'axis:z', 2.5, 'stem', 'ru'), ('along z', 'axis:z', 2, 'stem', 'en'), ('z', 'axis:z', 0.8, 'exact', 'en'),
  ('вертикально', 'axis:z', 1, 'stem', 'ru'), ('горизонтально', 'axis:x', 0.6, 'stem', 'ru'), ('вверх', 'axis:z', 1, 'exact', 'ru'),
  ('yz', 'plane:yz', 2, 'exact', 'en'), ('xz', 'plane:xz', 2, 'exact', 'en'), ('xy', 'plane:xy', 2, 'exact', 'en'),
  ('профильн', 'plane:yz', 1.5, 'prefix', 'ru'), ('фронтальн', 'plane:xz', 1.5, 'prefix', 'ru'), ('горизонтальн', 'plane:xy', 1.2, 'prefix', 'ru');

-- ── Материалы и цвета ───────────────────────────────────────────────────────────────────────────────────────────
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('сталь', 'mat:steel', 1, 'stem', 'ru'), ('стальн', 'mat:steel', 1, 'prefix', 'ru'), ('steel', 'mat:steel', 1, 'stem', 'en'),
  ('нерж', 'mat:stainless', 1.2, 'prefix', 'ru'), ('stainless', 'mat:stainless', 1.2, 'stem', 'en'),
  ('алюмини', 'mat:aluminum', 1, 'prefix', 'ru'), ('дюрал', 'mat:aluminum', 1, 'prefix', 'ru'), ('aluminum', 'mat:aluminum', 1, 'stem', 'en'),
  ('aluminium', 'mat:aluminum', 1, 'stem', 'en'), ('анодир', 'mat:aluminum-anod', 1.3, 'prefix', 'ru'), ('anodized', 'mat:aluminum-anod', 1.3, 'stem', 'en'),
  ('латун', 'mat:brass', 1, 'prefix', 'ru'), ('brass', 'mat:brass', 1, 'stem', 'en'), ('мед', 'mat:copper', 1, 'exact', 'ru'),
  ('медь', 'mat:copper', 1, 'stem', 'ru'), ('медн', 'mat:copper', 1, 'prefix', 'ru'), ('copper', 'mat:copper', 1, 'stem', 'en'),
  ('чугун', 'mat:cast-iron', 1, 'prefix', 'ru'), ('cast iron', 'mat:cast-iron', 1, 'stem', 'en'),
  ('черн', 'mat:abs-black', 0.9, 'prefix', 'ru'), ('black', 'mat:abs-black', 0.9, 'stem', 'en'), ('бел', 'mat:abs-white', 0.9, 'prefix', 'ru'),
  ('white', 'mat:abs-white', 0.9, 'stem', 'en'), ('красн', 'mat:pla-red', 1, 'prefix', 'ru'), ('red', 'mat:pla-red', 1, 'stem', 'en'),
  ('оранжев', 'mat:pla-orange', 1, 'prefix', 'ru'), ('orange', 'mat:pla-orange', 1, 'stem', 'en'), ('нейлон', 'mat:nylon', 1, 'prefix', 'ru'),
  ('капрон', 'mat:nylon', 1, 'prefix', 'ru'), ('nylon', 'mat:nylon', 1, 'stem', 'en'), ('резин', 'mat:rubber', 1, 'prefix', 'ru'),
  ('rubber', 'mat:rubber', 1, 'stem', 'en'), ('дерев', 'mat:wood', 1, 'prefix', 'ru'), ('wood', 'mat:wood', 1, 'stem', 'en'),
  ('стекл', 'mat:glass', 1, 'prefix', 'ru'), ('glass', 'mat:glass', 1, 'stem', 'en'), ('оргстекл', 'mat:acrylic', 1.3, 'prefix', 'ru'),
  ('акрил', 'mat:acrylic', 1.2, 'prefix', 'ru'), ('acrylic', 'mat:acrylic', 1.2, 'stem', 'en'), ('син', 'mat:paint-blue', 1, 'prefix', 'ru'),
  ('blue', 'mat:paint-blue', 1, 'stem', 'en'), ('зелен', 'mat:paint-green', 1, 'prefix', 'ru'),
  ('green', 'mat:paint-green', 1, 'stem', 'en'), ('желт', 'mat:paint-yellow', 1, 'prefix', 'ru'), ('yellow', 'mat:paint-yellow', 1, 'stem', 'en'),
  ('серы', 'mat:paint-gray', 0.9, 'prefix', 'ru'), ('сера', 'mat:paint-gray', 0.9, 'prefix', 'ru'), ('серо', 'mat:paint-gray', 0.9, 'prefix', 'ru'), ('серу', 'mat:paint-gray', 0.9, 'prefix', 'ru'), ('gray', 'mat:paint-gray', 1, 'stem', 'en'), ('grey', 'mat:paint-gray', 1, 'stem', 'en'),
  ('металлик', 'mat:paint-metallic', 1, 'stem', 'ru'), ('metallic', 'mat:paint-metallic', 1, 'stem', 'en'),
  ('ал', 'mat:aluminum', 1, 'exact', 'abbr'), ('лат', 'mat:brass', 1, 'exact', 'abbr'), ('чуг', 'mat:cast-iron', 1, 'exact', 'abbr');

-- ── Флаги ───────────────────────────────────────────────────────────────────────────────────────────────────────
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('насквозь', 'flag:through', 1.5, 'stem', 'ru'), ('сквозн', 'flag:through', 1.5, 'prefix', 'ru'), ('through', 'flag:through', 1.5, 'stem', 'en'),
  ('скв', 'flag:through', 1.5, 'exact', 'abbr'),
  ('копией', 'flag:copy', 1.5, 'exact', 'ru'), ('копию', 'flag:copy', 1.5, 'exact', 'ru'), ('скопиру', 'flag:copy', 1.5, 'prefix', 'ru'),
  ('копировани', 'flag:copy', 1.5, 'prefix', 'ru'), ('copy', 'flag:copy', 1.5, 'stem', 'en'), ('коп', 'flag:copy', 1.5, 'exact', 'abbr'),
  ('слить', 'flag:merge', 1.5, 'exact', 'ru'), ('единым телом', 'flag:merge', 1.5, 'stem', 'ru'), ('одним телом', 'flag:merge', 1.5, 'stem', 'ru'),
  ('целое', 'flag:merge', 0.8, 'exact', 'ru'), ('merged', 'flag:merge', 1.5, 'stem', 'en');

-- ── Предлоги: роль ссылки на тело (ref_role) ────────────────────────────────────────────────────────────────────
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('на', 'prep:on', 1, 'exact', 'ru'), ('поверх', 'prep:on', 1, 'exact', 'ru'), ('on', 'prep:on', 1, 'exact', 'en'), ('onto', 'prep:on', 1, 'exact', 'en'),
  ('под', 'prep:below', 1, 'exact', 'ru'), ('ниже', 'prep:below', 1, 'exact', 'ru'), ('below', 'prep:below', 1, 'exact', 'en'), ('under', 'prep:below', 1, 'exact', 'en'),
  ('в', 'prep:in', 1, 'exact', 'ru'), ('во', 'prep:in', 1, 'exact', 'ru'), ('in', 'prep:in', 1, 'exact', 'en'), ('into', 'prep:in', 1, 'exact', 'en'),
  ('с', 'prep:with', 1, 'exact', 'ru'), ('со', 'prep:with', 1, 'exact', 'ru'), ('к', 'prep:with', 1, 'exact', 'ru'), ('и', 'prep:with', 0.8, 'exact', 'ru'),
  ('with', 'prep:with', 1, 'exact', 'en'), ('and', 'prep:with', 0.8, 'exact', 'en'), ('to', 'prep:with', 0.6, 'exact', 'en'),
  ('из', 'prep:from', 1, 'exact', 'ru'), ('от', 'prep:from', 0.8, 'exact', 'ru'), ('from', 'prep:from', 1, 'exact', 'en'),
  ('у', 'prep:of', 1, 'exact', 'ru'), ('of', 'prep:of', 1, 'exact', 'en');

-- ── Слова-шум: не команды, не детали (помогают видеть, что строка — рассуждение) ──────────────────────────────────
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('создай', 'noise', 0, 'exact', 'ru'), ('построй', 'noise', 0, 'exact', 'ru'), ('сделай', 'noise', 0, 'exact', 'ru'),
  ('добавь', 'noise', 0, 'exact', 'ru'), ('нарисуй', 'noise', 0, 'exact', 'ru'), ('поставь', 'noise', 0, 'exact', 'ru'),
  ('затем', 'noise', 0, 'exact', 'ru'), ('далее', 'noise', 0, 'exact', 'ru'), ('потом', 'noise', 0, 'exact', 'ru'),
  ('пожалуйста', 'noise', 0, 'exact', 'ru'), ('create', 'noise', 0, 'exact', 'en'), ('make', 'noise', 0, 'exact', 'en'),
  ('add', 'noise', 0, 'exact', 'en'), ('then', 'noise', 0, 'exact', 'en'), ('the', 'noise', 0, 'exact', 'en'),
  ('a', 'noise', 0, 'exact', 'en'), ('an', 'noise', 0, 'exact', 'en'), ('назови', 'cue:name', 1, 'exact', 'ru'),
  ('назвать', 'cue:name', 1, 'exact', 'ru'), ('название', 'cue:name', 1, 'stem', 'ru'), ('с именем', 'cue:name', 1, 'stem', 'ru'),
  ('named', 'cue:name', 1, 'exact', 'en'), ('called', 'cue:name', 1, 'exact', 'en');

-- Подсказки, у которых есть второе значение (слово «стенка» — и деталь, и толщина стенки) — оба понятия остаются, выбор
-- делает стадия по команде.

-- ── Числа словами и единицы длины (их читает разбор чисел) ──────────────────────────────────────────────────
REPLACE INTO rita_numword (form, value) VALUES
  ('один', 1), ('одно', 1), ('одна', 1), ('одного', 1), ('одним', 1), ('два', 2), ('две', 2), ('двух', 2), ('двумя', 2),
  ('три', 3), ('трех', 3), ('тремя', 3), ('четыре', 4), ('четырех', 4), ('четырьмя', 4), ('пять', 5), ('пяти', 5), ('пятью', 5),
  ('шесть', 6), ('шести', 6), ('шестью', 6), ('семь', 7), ('семи', 7), ('восемь', 8), ('восьми', 8), ('восемью', 8),
  ('девять', 9), ('девяти', 9), ('десять', 10), ('десяти', 10), ('двенадцать', 12), ('двенадцати', 12), ('шестнадцать', 16),
  ('двадцать', 20), ('двадцати', 20), ('пара', 2), ('пару', 2), ('пары', 2),
  ('one', 1), ('two', 2), ('three', 3), ('four', 4), ('five', 5), ('six', 6), ('seven', 7), ('eight', 8), ('nine', 9), ('ten', 10),
  ('twelve', 12), ('sixteen', 16), ('twenty', 20), ('pair', 2);

REPLACE INTO rita_unit (form, factor) VALUES
  ('мм', 1), ('mm', 1), ('миллиметр', 1), ('миллиметров', 1), ('миллиметра', 1),
  ('см', 10), ('cm', 10), ('сантиметр', 10), ('сантиметров', 10), ('сантиметра', 10),
  ('м', 1000), ('m', 1000), ('метр', 1000), ('метра', 1000), ('метров', 1000),
  ('дм', 100), ('in', 25.4), ('inch', 25.4), ('inches', 25.4), ('дюйм', 25.4), ('дюйма', 25.4), ('дюймов', 25.4);

-- ── Уточнения (по разбору примеров) ────────────────────────────────────────────────────────────────────────────
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('внутренн', 'cue:inner', 1.3, 'prefix', 'ru'), ('inner', 'cue:inner', 1.3, 'stem', 'en'),
  ('верхний диаметр', 'cue:diam2', 1.5, 'stem', 'ru'), ('диаметр верха', 'cue:diam2', 1.5, 'stem', 'ru'),
  ('диаметр вершины', 'cue:diam2', 1.5, 'stem', 'ru'), ('top diameter', 'cue:diam2', 1.5, 'stem', 'en'),
  ('диаметр основания', 'cue:diam', 1.3, 'stem', 'ru'), ('диаметр низа', 'cue:diam', 1.3, 'stem', 'ru'),
  ('нижний диаметр', 'cue:diam', 1.3, 'stem', 'ru'), ('base diameter', 'cue:diam', 1.3, 'stem', 'en'),
  ('на высоте', 'cue:elev', 1.5, 'stem', 'ru'), ('на уровне', 'cue:elev', 1.5, 'stem', 'ru'), ('на отметке', 'cue:elev', 1.5, 'stem', 'ru'),
  ('at height', 'cue:elev', 1.5, 'stem', 'en'), ('at a height of', 'cue:elev', 1.5, 'stem', 'en'),
  ('вокруг оси x', 'axis:x', 2.5, 'stem', 'ru'), ('вокруг оси y', 'axis:y', 2.5, 'stem', 'ru'), ('вокруг оси z', 'axis:z', 2.5, 'stem', 'ru'),
  ('вокруг x', 'axis:x', 2.5, 'stem', 'ru'), ('вокруг y', 'axis:y', 2.5, 'stem', 'ru'), ('вокруг z', 'axis:z', 2.5, 'stem', 'ru'),
  ('around x', 'axis:x', 2.5, 'stem', 'en'), ('around y', 'axis:y', 2.5, 'stem', 'en'), ('around z', 'axis:z', 2.5, 'stem', 'en'),
  ('about z', 'axis:z', 2.5, 'stem', 'en'),
  ('на окружности диаметром', 'lay:circle', 3, 'stem', 'ru'), ('по окружности диаметром', 'lay:circle', 3, 'stem', 'ru'),
  ('на окружности ø', 'lay:circle', 3, 'stem', 'ru'), ('по окружности ø', 'lay:circle', 3, 'stem', 'ru'), ('окружности ø', 'lay:circle', 3, 'stem', 'ru'),
  ('окружности диаметром', 'lay:circle', 3, 'stem', 'ru'), ('bolt circle', 'lay:circle', 3, 'stem', 'en'),
  ('on a circle of diameter', 'lay:circle', 3, 'stem', 'en'), ('pcd', 'lay:circle', 2, 'exact', 'abbr'),
  -- «в центре», «по центру» — место по умолчанию (центр грани), без параметра
  ('в центре', 'noise', 0, 'stem', 'ru'), ('по центру', 'noise', 0, 'stem', 'ru'), ('посередине', 'noise', 0, 'stem', 'ru'),
  ('in the center', 'noise', 0, 'stem', 'en'), ('in the middle', 'noise', 0, 'stem', 'en'), ('centered', 'noise', 0, 'stem', 'en'),
  ('относительно плоскости', 'noise', 0, 'stem', 'ru'), ('относительно', 'noise', 0, 'exact', 'ru'), ('плоскости', 'noise', 0, 'exact', 'ru'),
  -- «по» и слова «точка» — служебные: место задают координаты («в точке (40,15)» — cue:at), слово лишь поясняет
  ('по', 'noise', 0, 'exact', 'ru'), ('точке', 'noise', 0, 'exact', 'ru'), ('точку', 'noise', 0, 'exact', 'ru'), ('точка', 'noise', 0, 'exact', 'ru'), ('точки', 'noise', 0, 'exact', 'ru'),
  -- рёбра и грани во множественном числе — не деталь «ребро», а рёбра тела (стоп-формы гасят другие значения слова)
  ('ребра', 'noise', 0, 'exact', 'ru'), ('ребер', 'noise', 0, 'exact', 'ru'), ('ребрам', 'noise', 0, 'exact', 'ru'),
  ('ребрах', 'noise', 0, 'exact', 'ru'), ('кромка', 'noise', 0, 'exact', 'ru'), ('кромки', 'noise', 0, 'exact', 'ru'),
  ('кромку', 'noise', 0, 'exact', 'ru'), ('кромок', 'noise', 0, 'exact', 'ru'), ('кромкам', 'noise', 0, 'exact', 'ru'),
  ('кромках', 'noise', 0, 'exact', 'ru'), ('грань', 'noise', 0, 'exact', 'ru'), ('грани', 'noise', 0, 'exact', 'ru'),
  ('гранях', 'noise', 0, 'exact', 'ru'), ('граням', 'noise', 0, 'exact', 'ru'), ('гранью', 'noise', 0, 'exact', 'ru'),
  ('edges', 'noise', 0, 'exact', 'en'), ('edge', 'noise', 0, 'exact', 'en'), ('faces', 'noise', 0, 'exact', 'en'),
  ('face', 'noise', 0, 'exact', 'en'),
  ('под болт', 'noise', 0, 'stem', 'ru'), ('под винт', 'noise', 0, 'stem', 'ru'), ('под резьбу', 'noise', 0, 'stem', 'ru'),
  ('for a bolt', 'noise', 0, 'stem', 'en'), ('for bolt', 'noise', 0, 'stem', 'en');

-- ── Замысел: «спроектируй», «разработай» — задача для рассуждающей модели, а не готовая команда ──────────────────
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('спроектир', 'intent:design', 1, 'prefix', 'ru'), ('разработа', 'intent:design', 1, 'prefix', 'ru'), ('придума', 'intent:design', 1, 'prefix', 'ru'),
  ('сконструир', 'intent:design', 1, 'prefix', 'ru'), ('продумай', 'intent:design', 1, 'exact', 'ru'), ('design', 'intent:design', 1, 'stem', 'en'),
  ('engineer', 'intent:design', 1, 'stem', 'en'),
  -- «фланец под вал 40» — центральное отверстие под вал (подшипник, ось)
  ('под вал', 'cmd:hole', 2, 'stem', 'ru'), ('под вал', 'cue:diam', 1.0, 'stem', 'ru'), ('под подшипник', 'cmd:hole', 2, 'stem', 'ru'),
  ('под подшипник', 'cue:diam', 1.0, 'stem', 'ru'), ('под ось', 'cmd:hole', 2, 'stem', 'ru'), ('под ось', 'cue:diam', 1.0, 'stem', 'ru'),
  ('for a shaft', 'cmd:hole', 2, 'stem', 'en'), ('for a shaft', 'cue:diam', 1.0, 'stem', 'en'),
  -- цвета, которых нет среди материалов ядра, — цветом #rrggbb
  ('бежев', 'mat:#d9c7a3', 1, 'prefix', 'ru'), ('beige', 'mat:#d9c7a3', 1, 'stem', 'en'), ('коричнев', 'mat:#7a5232', 1, 'prefix', 'ru'),
  ('brown', 'mat:#7a5232', 1, 'stem', 'en'), ('фиолетов', 'mat:#7d4fb3', 1, 'prefix', 'ru'), ('purple', 'mat:#7d4fb3', 1, 'stem', 'en'),
  ('розов', 'mat:#e98fb4', 1, 'prefix', 'ru'), ('pink', 'mat:#e98fb4', 1, 'stem', 'en'), ('бирюзов', 'mat:#2fb5b0', 1, 'prefix', 'ru'),
  ('голуб', 'mat:#6db3e8', 1, 'prefix', 'ru'), ('золот', 'mat:#d4af37', 1, 'prefix', 'ru'), ('gold', 'mat:#d4af37', 1, 'stem', 'en'),
  ('хром', 'mat:stainless', 0.9, 'prefix', 'ru'), ('оцинк', 'mat:paint-metallic', 0.9, 'prefix', 'ru'), ('graphite', 'mat:steel-dark', 1, 'stem', 'en'),
  ('графит', 'mat:steel-dark', 1, 'prefix', 'ru'), ('темн', 'mat:steel-dark', 0.6, 'prefix', 'ru'),
  -- «4 ножки», «две стойки» — количество одинаковых деталей
  ('штуки', 'cnt:count', 1.2, 'exact', 'ru'), ('штука', 'cnt:count', 1.2, 'exact', 'ru'), ('в точках', 'cue:at', 1.4, 'exact', 'ru'),
  ('at points', 'cue:at', 1.4, 'exact', 'en');

-- Составные названия деталей.
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('ребро жесткости', 'part:ребро жёсткости', 1.2, 'stem', 'ru'), ('ребра жесткости', 'part:ребро жёсткости', 1.2, 'exact', 'ru'),
  ('ребер жесткости', 'part:ребро жёсткости', 1.2, 'exact', 'ru'), ('ребрами жесткости', 'part:ребро жёсткости', 1.2, 'exact', 'ru'),
  ('плита основания', 'part:плита основания', 1.2, 'stem', 'ru'), ('корп', 'part:корпус', 1, 'exact', 'abbr'),
  ('ось x', 'axis:x', 2, 'exact', 'ru'), ('ось y', 'axis:y', 2, 'exact', 'ru'), ('ось z', 'axis:z', 2, 'exact', 'ru'),
  ('с радиусом', 'cue:rad', 1.0, 'stem', 'ru');
REPLACE INTO rita_weight (feature, target, w) VALUES
  ('part:ребро жёсткости', 'cmd:box', 2.5), ('part:плита основания', 'cmd:box', 3);

-- Сокращения направлений и рёбер.
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('верт', 'dir:vertical', 1, 'exact', 'abbr'), ('вертик', 'dir:vertical', 1, 'exact', 'abbr'), ('гориз', 'axis:x', 0.6, 'exact', 'abbr'),
  ('перед', 'dir:front', 1, 'exact', 'abbr'), ('зад', 'dir:back', 1, 'exact', 'abbr'); -- «лев»/«прав» остаются prefix (покрывают «левой», «правой»); «низ»/«все» уже есть exact в основной таблице

REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('площадка', 'part:площадка', 1, 'stem', 'ru'), ('столик', 'part:столик', 1, 'stem', 'ru'), ('кронштейн', 'part:кронштейн', 1, 'stem', 'ru'),
  ('ушко', 'part:ушко', 1, 'stem', 'ru'), ('проушина', 'part:проушина', 1, 'stem', 'ru'), ('лист', 'part:лист', 1, 'stem', 'ru'),
  ('заготовка', 'part:заготовка', 1, 'stem', 'ru'), ('обечайка', 'part:обечайка', 1, 'stem', 'ru'), ('platform', 'part:platform', 1, 'stem', 'en');
REPLACE INTO rita_weight (feature, target, w) VALUES
  ('part:площадка', 'cmd:box', 2.5), ('part:столик', 'cmd:box', 2.5), ('part:ушко', 'cmd:cylinder', 1.5), ('part:проушина', 'cmd:cylinder', 1.5),
  ('part:лист', 'cmd:box', 3), ('part:заготовка', 'cmd:box', 2.5), ('part:обечайка', 'cmd:tube', 3), ('part:platform', 'cmd:box', 2.5);

-- Детали мебели, рам и корпусов (живые прогоны 25.10: «боковины», «перемычка» модель пишет часто).
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('боковина', 'part:боковина', 1, 'stem', 'ru'), ('перемычка', 'part:перемычка', 1, 'stem', 'ru'), ('царга', 'part:царга', 1, 'stem', 'ru'),
  ('ригель', 'part:ригель', 1, 'stem', 'ru'), ('раскос', 'part:раскос', 1, 'stem', 'ru'), ('стяжка', 'part:стяжка', 1, 'stem', 'ru'),
  ('упор', 'part:упор', 1, 'stem', 'ru'), ('ограничитель', 'part:ограничитель', 1, 'stem', 'ru'), ('дно', 'part:дно', 1, 'exact', 'ru'),
  ('дна', 'part:дно', 1, 'exact', 'ru'), ('днище', 'part:дно', 1, 'stem', 'ru'), ('фасад', 'part:фасад', 1, 'stem', 'ru'),
  ('задняя стенка', 'part:задняя стенка', 1.2, 'stem', 'ru'), ('задняя панель', 'part:задняя панель', 1.2, 'stem', 'ru'),
  ('side panel', 'part:side panel', 1.2, 'stem', 'en'), ('back panel', 'part:back panel', 1.2, 'stem', 'en'), ('shelf', 'part:shelf', 1, 'stem', 'en');
REPLACE INTO rita_weight (feature, target, w) VALUES
  ('part:боковина', 'cmd:box', 2.5), ('part:перемычка', 'cmd:box', 2.5), ('part:царга', 'cmd:box', 2.5), ('part:ригель', 'cmd:box', 2.5),
  ('part:раскос', 'cmd:box', 2), ('part:стяжка', 'cmd:cylinder', 1.5), ('part:упор', 'cmd:box', 2), ('part:ограничитель', 'cmd:box', 2),
  ('part:дно', 'cmd:box', 2.5), ('part:фасад', 'cmd:box', 2.5), ('part:задняя стенка', 'cmd:box', 2.5), ('part:задняя панель', 'cmd:box', 2.5),
  ('part:side panel', 'cmd:box', 2.5), ('part:back panel', 'cmd:box', 2.5);

-- ── Прогон со слабой моделью (Qwen3 4B Instruct, 25.10, Rita/tools/stress.mjs): слова, которые модель и люди пишут
-- часто, а Рита не знала. Детали — с подсказкой команды; материалы — цвет отображения; края — все рёбра.
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('стеллаж', 'part:стеллаж', 1, 'stem', 'ru'), ('коврик', 'part:коврик', 1, 'stem', 'ru'), ('решётка', 'part:решётка', 1, 'stem', 'ru'),
  ('решетка', 'part:решётка', 1, 'stem', 'ru'), ('сумка', 'part:сумка', 1, 'stem', 'ru'), ('ящик', 'part:ящик', 1, 'stem', 'ru'),
  ('короб', 'part:короб', 1, 'stem', 'ru'), ('коробка', 'part:коробка', 1, 'stem', 'ru'), ('крепление', 'part:крепление', 1, 'stem', 'ru'),
  ('деталь', 'part:деталь', 0.8, 'stem', 'ru'), ('чашка', 'part:чашка', 1, 'stem', 'ru'), ('кружка', 'part:кружка', 1, 'stem', 'ru'),
  ('стакан', 'part:стакан', 1, 'stem', 'ru'), ('винт', 'part:винт', 1, 'stem', 'ru'), ('светильник', 'part:светильник', 1, 'stem', 'ru'),
  ('лоток', 'part:лоток', 1, 'stem', 'ru'), ('тумба', 'part:тумба', 1, 'stem', 'ru'), ('шкаф', 'part:шкаф', 1, 'stem', 'ru'), ('табурет', 'part:табурет', 1, 'stem', 'ru'),
  ('скамья', 'part:скамья', 1, 'stem', 'ru'), ('лавка', 'part:лавка', 1, 'stem', 'ru'), ('горшок', 'part:горшок', 1, 'stem', 'ru'),
  ('кашпо', 'part:кашпо', 1, 'exact', 'ru'), ('ваза', 'part:ваза', 1, 'stem', 'ru'), ('банка', 'part:банка', 1, 'stem', 'ru'),
  ('shelving', 'part:стеллаж', 1, 'stem', 'en'), ('box', 'part:ящик', 0.6, 'exact', 'en'), ('cup', 'part:чашка', 1, 'stem', 'en'),
  ('mug', 'part:кружка', 1, 'stem', 'en'), ('screw', 'part:винт', 1, 'stem', 'en'), ('mat', 'part:коврик', 1, 'exact', 'en');
REPLACE INTO rita_weight (feature, target, w) VALUES
  ('part:стеллаж', 'cmd:box', 2.5), ('part:коврик', 'cmd:box', 2), ('part:решётка', 'cmd:box', 2.5), ('part:сумка', 'cmd:box', 2.5),
  ('part:ящик', 'cmd:box', 2.5), ('part:короб', 'cmd:box', 2.5), ('part:коробка', 'cmd:box', 2.5), ('part:крепление', 'cmd:box', 2),
  ('part:деталь', 'cmd:box', 1.5), ('part:чашка', 'cmd:cylinder', 2.5), ('part:кружка', 'cmd:cylinder', 2.5), ('part:стакан', 'cmd:cylinder', 2.5),
  ('part:винт', 'cmd:cylinder', 2.5), ('part:светильник', 'cmd:cylinder', 1.5), ('part:лоток', 'cmd:box', 2.5),
  ('part:тумба', 'cmd:box', 2.5), ('part:шкаф', 'cmd:box', 2.5), ('part:табурет', 'cmd:box', 2),
  ('part:скамья', 'cmd:box', 2.5), ('part:лавка', 'cmd:box', 2.5), ('part:горшок', 'cmd:cylinder', 2.5), ('part:кашпо', 'cmd:cylinder', 2.5),
  ('part:ваза', 'cmd:cylinder', 2.5), ('part:банка', 'cmd:cylinder', 2.5);
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  -- Дерево и плиты — «дерево» отображения; пластик и керамика — светлые; прозрачное — акрил.
  ('дуб', 'mat:wood', 1, 'stem', 'ru'), ('дубов', 'mat:wood', 1, 'prefix', 'ru'), ('сосн', 'mat:wood', 1, 'prefix', 'ru'),
  ('бук', 'mat:wood', 1, 'exact', 'ru'), ('бука', 'mat:wood', 1, 'exact', 'ru'), ('буков', 'mat:wood', 1, 'prefix', 'ru'),
  ('берёз', 'mat:wood', 1, 'prefix', 'ru'), ('берез', 'mat:wood', 1, 'prefix', 'ru'), ('фанер', 'mat:wood', 1, 'prefix', 'ru'),
  ('дсп', 'mat:wood', 1, 'exact', 'ru'), ('мдф', 'mat:wood', 1, 'exact', 'ru'), ('ламинат', 'mat:wood', 1, 'prefix', 'ru'),
  ('древесин', 'mat:wood', 1, 'prefix', 'ru'), ('деревян', 'mat:wood', 1, 'prefix', 'ru'), ('oak', 'mat:wood', 1, 'stem', 'en'),
  ('pine', 'mat:wood', 1, 'stem', 'en'), ('plywood', 'mat:wood', 1, 'stem', 'en'), ('орех', 'mat:#7a5232', 1, 'stem', 'ru'),
  ('пластик', 'mat:abs-white', 1, 'prefix', 'ru'), ('пластмасс', 'mat:abs-white', 1, 'prefix', 'ru'), ('plastic', 'mat:abs-white', 1, 'stem', 'en'),
  ('керамик', 'mat:#f1ede4', 1, 'prefix', 'ru'), ('фарфор', 'mat:#f6f4ef', 1, 'prefix', 'ru'), ('ceramic', 'mat:#f1ede4', 1, 'stem', 'en'),
  ('прозрачн', 'mat:acrylic', 1, 'prefix', 'ru'), ('transparent', 'mat:acrylic', 1, 'stem', 'en'), ('металл', 'mat:steel', 0.8, 'prefix', 'ru'),
  ('кремов', 'mat:#f3e9d2', 1, 'prefix', 'ru'), ('оливков', 'mat:#7b8b3a', 1, 'prefix', 'ru'), ('салатов', 'mat:#9acd5a', 1, 'prefix', 'ru'),
  ('бордов', 'mat:#7c1f2c', 1, 'prefix', 'ru'), ('тёмно-сер', 'mat:steel-dark', 1.2, 'prefix', 'ru'), ('темно-сер', 'mat:steel-dark', 1.2, 'prefix', 'ru'),
  ('светло-сер', 'mat:paint-gray', 1.2, 'prefix', 'ru'), ('cream', 'mat:#f3e9d2', 1, 'stem', 'en'), ('olive', 'mat:#7b8b3a', 1, 'stem', 'en'),
  -- Покраска: «покрашенная», «окрашенный», «крашеный».
  ('покраш', 'cmd:color', 3, 'prefix', 'ru'), ('окраш', 'cmd:color', 3, 'prefix', 'ru'), ('крашен', 'cmd:color', 2.5, 'prefix', 'ru'),
  -- Края и кромки — все рёбра: «скруглённые края», «скругли кромки», «гладкие края».
  ('край', 'dir:all', 1, 'exact', 'ru'), ('краю', 'dir:all', 1, 'exact', 'ru'), ('краях', 'dir:all', 1, 'exact', 'ru'),
  ('края', 'dir:all', 1, 'exact', 'ru'), ('краям', 'dir:all', 1, 'exact', 'ru'), ('краев', 'dir:all', 1, 'exact', 'ru'),
  ('краёв', 'dir:all', 1, 'exact', 'ru'), ('кромки', 'dir:all', 1, 'exact', 'ru'), ('кромок', 'dir:all', 1, 'exact', 'ru'),
  ('edges', 'dir:all', 0.8, 'exact', 'en'),
  -- Без смысла для построения.
  ('матов', 'noise', 0, 'prefix', 'ru'), ('глянц', 'noise', 0, 'prefix', 'ru'),
  ('для', 'noise', 0, 'exact', 'ru'), ('конструкцию', 'noise', 0, 'exact', 'ru'),
  -- «Предложи дизайн…» — тоже замысел: задача рассуждающей модели.
  ('предложи', 'intent:design', 1, 'exact', 'ru'), ('дизайн', 'intent:design', 1, 'exact', 'ru');

-- Стенка без слова «оболочка» («корпус 100×60×30 со стенкой 2») — оболочку добавляет разбор (rita-sort.mjs,
-- implicitShell). «без крышки» — открыт сверху.
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('без крышки', 'open:top', 3, 'stem', 'ru'), ('без верха', 'open:top', 3, 'stem', 'ru'), ('открытый сверху', 'open:top', 3, 'stem', 'ru'),
  ('open top', 'open:top', 3, 'stem', 'en');
REPLACE INTO rita_enum_map (concept, enum, value) VALUES ('open:top', 'open', 'top');
REPLACE INTO rita_weight (feature, target, w) VALUES ('open:top', 'cmd:shell', 1.5);

-- Значения и веса новых цветов (керамика, фарфор, кремовый, оливковый, салатовый, бордовый).
REPLACE INTO rita_enum_map (concept, enum, value) VALUES
  ('mat:#f1ede4', 'mat', '#f1ede4'), ('mat:#f6f4ef', 'mat', '#f6f4ef'), ('mat:#f3e9d2', 'mat', '#f3e9d2'),
  ('mat:#7b8b3a', 'mat', '#7b8b3a'), ('mat:#9acd5a', 'mat', '#9acd5a'), ('mat:#7c1f2c', 'mat', '#7c1f2c');
REPLACE INTO rita_weight (feature, target, w) VALUES
  ('mat:#f1ede4', 'cmd:color', 1.5), ('mat:#f6f4ef', 'cmd:color', 1.5), ('mat:#f3e9d2', 'cmd:color', 1.5),
  ('mat:#7b8b3a', 'cmd:color', 1.5), ('mat:#9acd5a', 'cmd:color', 1.5), ('mat:#7c1f2c', 'cmd:color', 1.5);

-- Второй круг прогона (Qwen3 4B, 25.10): ещё детали и слова.
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('оснастка', 'part:оснастка', 1, 'stem', 'ru'), ('приспособление', 'part:приспособление', 1, 'stem', 'ru'), ('шприц', 'part:шприц', 1, 'stem', 'ru'),
  ('домик', 'part:домик', 1, 'stem', 'ru'), ('стул', 'part:стул', 1, 'stem', 'ru'), ('шток', 'part:шток', 1, 'stem', 'ru'),
  ('прут', 'part:пруток', 1, 'stem', 'ru'), ('пруток', 'part:пруток', 1, 'stem', 'ru'), ('шестигранник', 'part:шестигранник', 1, 'stem', 'ru'),
  ('мойка', 'part:мойка', 1, 'stem', 'ru'), ('лестница', 'part:лестница', 1, 'stem', 'ru'), ('ступенька', 'part:ступенька', 1, 'stem', 'ru'),
  ('ступень', 'part:ступенька', 1, 'stem', 'ru'), ('орехов', 'mat:#7a5232', 1, 'prefix', 'ru'), ('вверху', 'dir:top', 1, 'exact', 'ru'),
  ('внизу', 'dir:bottom', 1, 'exact', 'ru'), ('краями', 'dir:all', 1, 'exact', 'ru'), ('каждой', 'noise', 0, 'exact', 'ru'),
  ('каждую', 'noise', 0, 'exact', 'ru'), ('каждом', 'noise', 0, 'exact', 'ru'), ('каждого', 'noise', 0, 'exact', 'ru');
REPLACE INTO rita_weight (feature, target, w) VALUES
  ('part:оснастка', 'cmd:box', 2), ('part:приспособление', 'cmd:box', 2), ('part:шприц', 'cmd:cylinder', 2.5), ('part:домик', 'cmd:box', 2.5),
  ('part:стул', 'cmd:box', 2), ('part:шток', 'cmd:cylinder', 2.5), ('part:пруток', 'cmd:cylinder', 2.5), ('part:шестигранник', 'cmd:cylinder', 1.5),
  ('part:мойка', 'cmd:box', 2.5), ('part:лестница', 'cmd:box', 2), ('part:ступенька', 'cmd:box', 2.5);

-- «Сер…» — только формы цвета: под короткое «сер» попадали «сервер», «серия». Серебристый — металлик.
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('серебр', 'mat:paint-metallic', 1, 'prefix', 'ru'), ('silver', 'mat:paint-metallic', 1, 'stem', 'en');

-- Обучение по прогону 2000 (D-83): стена как поверхность, бок, беж, листовая сталь, цвета.
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('стена', 'cue:wall', 1, 'stem', 'ru'),
  ('бок', 'dir:right', 0.5, 'prefix', 'ru'),
  ('беж', 'mat:#d9c7a3', 1, 'exact', 'ru'),
  ('листов', 'part:лист', 1, 'prefix', 'ru'),
  ('охр', 'mat:#cc7722', 1, 'prefix', 'ru'),
  ('бронз', 'mat:#cd7f32', 1, 'prefix', 'ru'),
  ('желт', 'mat:#e6d24a', 1, 'prefix', 'ru'),
  ('светло-желтый', 'mat:#e6d24a', 1, 'exact', 'ru');
