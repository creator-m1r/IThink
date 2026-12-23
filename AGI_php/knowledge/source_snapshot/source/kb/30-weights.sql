-- Рита — начальные веса и сопоставления. Веса (rita_weight) — линейная модель: счёт команды для участка фразы =
-- сумма «значение признака × вес». Здесь — веса, заданные вручную; дообучение по примерам и журналу пишет поправки в
-- rita_weight_learn (каждое изменение — в rita_learn_log), ручные веса при этом не меняются.
--
-- Признаки участка (их строит стадия features, 40-stages.sql):
--   cmd:<команда>  — слово команды (значение — вес слова в словаре);
--   part:<лемма>   — название детали;
--   val:<вид>      — есть значение такого вида (vec3, dlen, thread, count, pts, angle…);
--   cue:<…>, dir:<…>, lay:<…>, axis:<…>, plane:<…>, mat:<…>, view:<…>, flag:<…>, open:<…> — найденные понятия;
--   ref:body       — есть ссылка на тело (имя тела сцены или созданного выше);
--   w:<основа>     — любое слово участка (для дообучения: новые слова модели находят свой вес сами).

-- ── Слово команды → команда ─────────────────────────────────────────────────────────────────────────────────────
REPLACE INTO rita_weight (feature, target, w) VALUES
  ('cmd:box', 'cmd:box', 4), ('cmd:cylinder', 'cmd:cylinder', 4), ('cmd:tube', 'cmd:tube', 4), ('cmd:sphere', 'cmd:sphere', 4),
  ('cmd:cone', 'cmd:cone', 4), ('cmd:shaft', 'cmd:shaft', 4), ('cmd:hole', 'cmd:hole', 4), ('cmd:hole', 'cmd:holes', 3.2),
  ('cmd:holes', 'cmd:holes', 4), ('cmd:pocket', 'cmd:pocket', 4), ('cmd:fillet', 'cmd:fillet', 4), ('cmd:chamfer', 'cmd:chamfer', 4),
  ('cmd:shell', 'cmd:shell', 4), ('cmd:union', 'cmd:union', 4), ('cmd:subtract', 'cmd:subtract', 4), ('cmd:intersect', 'cmd:intersect', 4),
  ('cmd:move', 'cmd:move', 4), ('cmd:mirror', 'cmd:mirror', 4), ('cmd:array', 'cmd:array', 4), ('cmd:color', 'cmd:color', 4),
  ('cmd:remove', 'cmd:remove', 4), ('cmd:resize', 'cmd:resize', 4), ('cmd:view', 'cmd:view', 4),
  -- «полый цилиндр» — это труба, а не цилиндр с оболочкой
  ('cmd:shell', 'cmd:tube', 0.5);

-- ── Деталь → какой командой её обычно строят ────────────────────────────────────────────────────────────────────
REPLACE INTO rita_weight (feature, target, w) VALUES
  ('part:плита', 'cmd:box', 3), ('part:пластина', 'cmd:box', 3), ('part:основание', 'cmd:box', 2.5), ('part:станина', 'cmd:box', 2.5),
  ('part:стойка', 'cmd:box', 1.5), ('part:стойка', 'cmd:cylinder', 1.2), ('part:колонна', 'cmd:box', 1.5), ('part:колонна', 'cmd:cylinder', 1.3),
  ('part:ножка', 'cmd:box', 1.3), ('part:ножка', 'cmd:cylinder', 1.2), ('part:опора', 'cmd:box', 1.5), ('part:балка', 'cmd:box', 2.5),
  ('part:рама', 'cmd:box', 1.5), ('part:кронштейн', 'cmd:box', 2), ('part:фланец', 'cmd:cylinder', 2), ('part:диск', 'cmd:cylinder', 2.5),
  ('part:шкив', 'cmd:cylinder', 2), ('part:колесо', 'cmd:cylinder', 2), ('part:вал', 'cmd:shaft', 1.8), ('part:вал', 'cmd:cylinder', 1.6),
  ('part:ось', 'cmd:cylinder', 2), ('part:палец', 'cmd:cylinder', 2.5), ('part:штифт', 'cmd:cylinder', 2.5), ('part:втулка', 'cmd:tube', 3),
  ('part:шайба', 'cmd:tube', 3), ('part:кольцо', 'cmd:tube', 3), ('part:корпус', 'cmd:box', 2), ('part:крышка', 'cmd:box', 2),
  ('part:ребро', 'cmd:box', 2), ('part:стенка', 'cmd:box', 2), ('part:стол', 'cmd:box', 2), ('part:столешница', 'cmd:box', 2.5),
  ('part:полка', 'cmd:box', 2), ('part:планка', 'cmd:box', 2.5), ('part:косынка', 'cmd:box', 2), ('part:бобышка', 'cmd:cylinder', 2),
  ('part:прилив', 'cmd:box', 1), ('part:шпиндель', 'cmd:cylinder', 2.5), ('part:двигатель', 'cmd:box', 1.3), ('part:двигатель', 'cmd:cylinder', 1.2),
  ('part:мотор', 'cmd:box', 1.3), ('part:мотор', 'cmd:cylinder', 1.2), ('part:рельс', 'cmd:box', 2.5), ('part:направляющая', 'cmd:box', 2.5),
  ('part:каретка', 'cmd:box', 2.5), ('part:салазки', 'cmd:box', 2.5), ('part:кожух', 'cmd:box', 2), ('part:бак', 'cmd:box', 2),
  ('part:поддон', 'cmd:box', 2), ('part:панель', 'cmd:box', 2.5), ('part:пульт', 'cmd:box', 2), ('part:дверь', 'cmd:box', 2.5),
  ('part:крыша', 'cmd:box', 2.5), ('part:болт', 'cmd:cylinder', 2), ('part:гайка', 'cmd:cylinder', 1.5), ('part:ручка', 'cmd:cylinder', 1.5),
  ('part:рукоятка', 'cmd:cylinder', 1.5), ('part:кнопка', 'cmd:cylinder', 2), ('part:патрубок', 'cmd:tube', 2.5), ('part:штуцер', 'cmd:tube', 2),
  ('part:перегородка', 'cmd:box', 2.5), ('part:траверса', 'cmd:box', 2.5), ('part:суппорт', 'cmd:box', 2), ('part:бабка', 'cmd:box', 2),
  ('part:головка', 'cmd:box', 1.5), ('part:держатель', 'cmd:box', 1.5), ('part:рычаг', 'cmd:box', 2), ('part:тяга', 'cmd:cylinder', 1.5),
  ('part:шестерня', 'cmd:cylinder', 2), ('part:ступица', 'cmd:tube', 2), ('part:обод', 'cmd:tube', 2), ('part:проставка', 'cmd:tube', 1.5),
  ('part:вставка', 'cmd:box', 1.5), ('part:блок', 'cmd:box', 2.5), ('part:уголок', 'cmd:box', 1.5), ('part:подставка', 'cmd:box', 2),
  ('part:цапфа', 'cmd:cylinder', 2), ('part:наконечник', 'cmd:cylinder', 1.5),
  ('part:plate', 'cmd:box', 3), ('part:base', 'cmd:box', 2.5), ('part:post', 'cmd:cylinder', 1.3), ('part:post', 'cmd:box', 1.2),
  ('part:column', 'cmd:box', 1.5), ('part:column', 'cmd:cylinder', 1.3), ('part:leg', 'cmd:box', 1.3), ('part:leg', 'cmd:cylinder', 1.2),
  ('part:support', 'cmd:box', 1.5), ('part:beam', 'cmd:box', 2.5), ('part:frame', 'cmd:box', 1.5), ('part:bracket', 'cmd:box', 2),
  ('part:flange', 'cmd:cylinder', 2), ('part:disc', 'cmd:cylinder', 2.5), ('part:pulley', 'cmd:cylinder', 2), ('part:wheel', 'cmd:cylinder', 2),
  ('part:axle', 'cmd:cylinder', 2), ('part:pin', 'cmd:cylinder', 2.5), ('part:bushing', 'cmd:tube', 3), ('part:sleeve', 'cmd:tube', 3),
  ('part:washer', 'cmd:tube', 3), ('part:ring', 'cmd:tube', 3), ('part:housing', 'cmd:box', 2), ('part:cover', 'cmd:box', 2),
  ('part:lid', 'cmd:box', 2), ('part:rib', 'cmd:box', 2), ('part:wall', 'cmd:box', 2), ('part:table', 'cmd:box', 2),
  ('part:shelf', 'cmd:box', 2), ('part:motor', 'cmd:box', 1.3), ('part:motor', 'cmd:cylinder', 1.2), ('part:rail', 'cmd:box', 2.5),
  ('part:carriage', 'cmd:box', 2.5), ('part:tank', 'cmd:box', 2), ('part:tray', 'cmd:box', 2), ('part:panel', 'cmd:box', 2.5),
  ('part:door', 'cmd:box', 2.5), ('part:roof', 'cmd:box', 2.5), ('part:bolt', 'cmd:cylinder', 2), ('part:nut', 'cmd:cylinder', 1.5),
  ('part:handle', 'cmd:cylinder', 1.5), ('part:knob', 'cmd:cylinder', 2), ('part:boss', 'cmd:cylinder', 2), ('part:spindle', 'cmd:cylinder', 2.5),
  ('part:body', 'cmd:box', 1);

-- ── Значения, подсказки, перечисления → команда ─────────────────────────────────────────────────────────────────
REPLACE INTO rita_weight (feature, target, w) VALUES
  ('val:vec3', 'cmd:box', 1.5), ('val:vec3', 'cmd:resize', 0.4), ('val:vec2', 'cmd:box', 0.5), ('val:vec2', 'cmd:pocket', 0.8),
  ('val:dlen', 'cmd:cylinder', 1.5), ('val:dlen', 'cmd:shaft', 1.0), ('val:dlen', 'cmd:tube', 0.4),
  ('val:thread', 'cmd:holes', 1.2), ('val:thread', 'cmd:hole', 1.0), ('val:count', 'cmd:holes', 2.0), ('val:count', 'cmd:array', 0.8),
  ('val:pts', 'cmd:holes', 2.0), ('val:angle', 'cmd:move', 0.8), ('val:angle', 'cmd:array', 0.3),
  ('cue:diam', 'cmd:cylinder', 0.8), ('cue:diam', 'cmd:hole', 0.8), ('cue:diam', 'cmd:holes', 0.4), ('cue:diam', 'cmd:sphere', 0.4),
  ('cue:diam', 'cmd:tube', 0.4), ('cue:diam', 'cmd:cone', 0.3), ('cue:rad', 'cmd:fillet', 1.0), ('cue:rad', 'cmd:cylinder', 0.3),
  ('cue:inner', 'cmd:tube', 2.0), ('cue:height', 'cmd:cylinder', 0.6), ('cue:height', 'cmd:box', 0.4), ('cue:height', 'cmd:cone', 0.3),
  ('cue:len', 'cmd:box', 0.4), ('cue:len', 'cmd:cylinder', 0.3), ('cue:width', 'cmd:box', 0.8), ('cue:thick', 'cmd:box', 0.8),
  ('cue:depth', 'cmd:hole', 0.8), ('cue:depth', 'cmd:pocket', 1.0), ('cue:depth', 'cmd:holes', 0.4),
  ('cue:wall', 'cmd:shell', 1.8), ('cue:wall', 'cmd:tube', 1.0), ('cue:inset', 'cmd:holes', 2.5), ('cue:pcd', 'cmd:holes', 2.5),
  ('cue:step', 'cmd:holes', 0.8), ('cue:step', 'cmd:array', 1.5), ('cue:count', 'cmd:holes', 0.8), ('cue:count', 'cmd:array', 1.2),
  ('cnt:rows', 'cmd:holes', 1.5), ('cnt:cols', 'cmd:holes', 1.5), ('cnt:count', 'cmd:holes', 0.8), ('cnt:count', 'cmd:array', 1.2), ('cue:rotate', 'cmd:move', 2.0), ('cue:size', 'cmd:box', 0.8),
  ('cue:size', 'cmd:pocket', 0.6), ('cue:at', 'cmd:box', 0.3), ('cue:origin', 'cmd:box', 0.3), ('cue:center', 'cmd:box', 0.2),
  ('lay:corners', 'cmd:holes', 3.0), ('lay:circle', 'cmd:holes', 2.0), ('lay:circle', 'cmd:array', 1.0), ('lay:grid', 'cmd:holes', 2.5),
  ('lay:row', 'cmd:holes', 1.0), ('lay:row', 'cmd:array', 1.0), ('lay:points', 'cmd:holes', 2.5),
  ('dir:top', 'cmd:hole', 0.2), ('dir:top', 'cmd:view', 0.3), ('dir:vertical', 'cmd:fillet', 0.6), ('dir:vertical', 'cmd:chamfer', 0.4),
  ('dir:all', 'cmd:fillet', 0.4), ('dir:all', 'cmd:chamfer', 0.3),
  ('view:iso', 'cmd:view', 4), ('view:fit', 'cmd:view', 4), ('open:none', 'cmd:shell', 1.0),
  ('mat:steel', 'cmd:color', 1.5), ('mat:stainless', 'cmd:color', 1.5), ('mat:aluminum', 'cmd:color', 1.5), ('mat:aluminum-anod', 'cmd:color', 1.5),
  ('mat:brass', 'cmd:color', 1.5), ('mat:copper', 'cmd:color', 1.5), ('mat:cast-iron', 'cmd:color', 1.5), ('mat:abs-black', 'cmd:color', 1.5),
  ('mat:abs-white', 'cmd:color', 1.5), ('mat:pla-red', 'cmd:color', 1.5), ('mat:pla-orange', 'cmd:color', 1.5), ('mat:nylon', 'cmd:color', 1.5),
  ('mat:rubber', 'cmd:color', 1.5), ('mat:wood', 'cmd:color', 1.5), ('mat:glass', 'cmd:color', 1.5), ('mat:acrylic', 'cmd:color', 1.5),
  ('mat:paint-blue', 'cmd:color', 1.5), ('mat:paint-green', 'cmd:color', 1.5), ('mat:paint-yellow', 'cmd:color', 1.5),
  ('mat:paint-gray', 'cmd:color', 1.5), ('mat:paint-metallic', 'cmd:color', 1.5),
  ('flag:through', 'cmd:hole', 0.8), ('flag:through', 'cmd:holes', 0.5), ('flag:through', 'cmd:pocket', 0.4),
  ('flag:copy', 'cmd:move', 1.0), ('flag:copy', 'cmd:mirror', 0.5), ('flag:merge', 'cmd:mirror', 1.0),
  ('plane:yz', 'cmd:mirror', 2.0), ('plane:xz', 'cmd:mirror', 2.0), ('plane:xy', 'cmd:mirror', 2.0),
  ('axis:x', 'cmd:move', 0.5), ('axis:y', 'cmd:move', 0.5), ('axis:z', 'cmd:move', 0.3), ('axis:x', 'cmd:array', 0.3),
  ('ref:body', 'cmd:hole', 0.2), ('ref:body', 'cmd:union', 0.3),
  ('shape:round', 'cmd:cylinder', 1.5), ('shape:round', 'cmd:pocket', 0.3), ('shape:rect', 'cmd:box', 1.0);

-- ── Подсказка → параметр команды ('*' — у любой команды с таким параметром); подсказкой может быть любое понятие ──────────────────────────────────────
REPLACE INTO rita_cue_slot (cue, command, slot, w) VALUES
  ('cue:diam', '*', 'd', 3), ('cue:diam', 'cone', 'd1', 3), ('cue:diam', 'holes', 'pcd', 0.6), ('cue:diam', 'cone', 'd2', 1.2),
  ('cue:inner', 'tube', 'id', 3.5), ('cue:rad', '*', 'r', 3), ('cue:rad', 'fillet', 'r', 3),
  ('cue:height', '*', 'h', 3), ('cue:len', 'box', 'l', 3), ('cue:len', 'cylinder', 'h', 3), ('cue:len', 'tube', 'h', 3),
  ('cue:len', 'resize', 'l', 3), ('cue:len', 'cone', 'h', 2), ('cue:width', '*', 'w', 3), ('cue:width', 'pocket', 'size', 0.5),
  ('cue:thick', 'box', 'h', 3), ('cue:thick', 'shell', 'wall', 3), ('cue:thick', 'tube', 'h', 3), ('cue:thick', 'cylinder', 'h', 3),
  ('cue:thick', 'resize', 'h', 3),
  ('cue:depth', '*', 'depth', 3), ('cue:wall', '*', 'wall', 3), ('cue:inset', '*', 'inset', 3), ('cue:pcd', '*', 'pcd', 4),
  ('cue:step', '*', 'step', 3), ('cue:step', 'array', 'by', 1.5), ('cue:count', '*', 'count', 3), ('cnt:count', '*', 'count', 3),
  ('cnt:rows', '*', 'rows', 3), ('cnt:cols', '*', 'cols', 3), ('cue:angle', '*', 'rotate', 2), ('cue:angle', '*', 'angle', 2), ('cue:angle', '*', 'start', 1),
  ('cue:start', '*', 'start', 3), ('cue:rotate', '*', 'rotate', 3), ('cue:size', '*', 'size', 3),
  ('cue:at', '*', 'at', 3), ('cue:at', '*', 'pos', 2.5), ('cue:center', '*', 'center', 3), ('cue:center', '*', 'pos', 2),
  ('cue:by', 'move', 'dist', 2), ('cue:by', 'move', 'by', 2), ('cue:by', 'move', 'rotate', 0.5), ('cue:to', 'resize', 'h', 0.5),
  ('cue:to', 'resize', 'd', 0.5), ('cue:to', 'resize', 'size', 0.5),
  ('cue:diam2', 'cone', 'd2', 4), ('cue:elev', '*', 'z', 4), ('cue:center', 'sphere', 'at', 3), ('cue:at', 'sphere', 'at', 3),
  -- расстановка — подсказка и своему числу: «по углам 15» — отступ, «по окружности 100» — окружность центров
  ('lay:corners', 'holes', 'inset', 1.5), ('lay:circle', 'holes', 'pcd', 1.5), ('lay:grid', 'holes', 'step', 1.0),
  ('lay:row', 'holes', 'step', 1.0), ('lay:row', 'array', 'step', 1.0), ('lay:points', 'holes', 'points', 1.0);

-- ── Слово-перечисление → значение параметра (параметр выбирает команда) ─────────────────────────────────────────
REPLACE INTO rita_enum_map (concept, enum, value) VALUES
  ('dir:top', 'face', 'top'), ('dir:top', 'open', 'top'), ('dir:top', 'view', 'top'), ('dir:top', 'edges', 'top'),
  ('dir:bottom', 'face', 'bottom'), ('dir:bottom', 'open', 'bottom'), ('dir:bottom', 'view', 'bottom'), ('dir:bottom', 'edges', 'bottom'),
  ('dir:front', 'face', 'front'), ('dir:front', 'open', 'front'), ('dir:front', 'view', 'front'),
  ('dir:back', 'face', 'back'), ('dir:back', 'open', 'back'), ('dir:back', 'view', 'back'),
  ('dir:left', 'face', 'left'), ('dir:left', 'open', 'left'), ('dir:left', 'view', 'left'),
  ('dir:right', 'face', 'right'), ('dir:right', 'open', 'right'), ('dir:right', 'view', 'right'),
  ('dir:vertical', 'edges', 'vertical'), ('dir:all', 'edges', 'all'), ('open:none', 'open', 'none'),
  ('view:iso', 'view', 'iso'), ('view:fit', 'view', 'fit'),
  ('lay:corners', 'layout', 'corners'), ('lay:circle', 'layout', 'circle'), ('lay:circle', 'alayout', 'circle'),
  ('lay:grid', 'layout', 'grid'), ('lay:row', 'layout', 'row'), ('lay:row', 'alayout', 'line'), ('lay:points', 'layout', 'points'),
  ('axis:x', 'axis', 'x'), ('axis:y', 'axis', 'y'), ('axis:z', 'axis', 'z'),
  ('plane:yz', 'plane', 'yz'), ('plane:xz', 'plane', 'xz'), ('plane:xy', 'plane', 'xy'),
  ('flag:through', 'flag', 'through'), ('flag:copy', 'flag', 'copy'), ('flag:merge', 'flag', 'merge'),
  ('mat:steel', 'mat', 'steel'), ('mat:stainless', 'mat', 'stainless'), ('mat:aluminum', 'mat', 'aluminum'),
  ('mat:aluminum-anod', 'mat', 'aluminum-anod'), ('mat:brass', 'mat', 'brass'), ('mat:copper', 'mat', 'copper'),
  ('mat:cast-iron', 'mat', 'cast-iron'), ('mat:abs-black', 'mat', 'abs-black'), ('mat:abs-white', 'mat', 'abs-white'),
  ('mat:pla-red', 'mat', 'pla-red'), ('mat:pla-orange', 'mat', 'pla-orange'), ('mat:nylon', 'mat', 'nylon'),
  ('mat:rubber', 'mat', 'rubber'), ('mat:wood', 'mat', 'wood'), ('mat:glass', 'mat', 'glass'), ('mat:acrylic', 'mat', 'acrylic'),
  ('mat:paint-blue', 'mat', 'paint-blue'), ('mat:paint-green', 'mat', 'paint-green'), ('mat:paint-yellow', 'mat', 'paint-yellow'),
  ('mat:paint-gray', 'mat', 'paint-gray'), ('mat:paint-metallic', 'mat', 'paint-metallic');

-- ── Справочники для перевода в операции ядра ─────────────────────────────────────────────────────────────────────
REPLACE INTO rita_material (name, title_ru) VALUES
  ('steel', 'сталь'), ('steel-dark', 'тёмная сталь'), ('stainless', 'нержавеющая сталь'), ('aluminum', 'алюминий'),
  ('aluminum-anod', 'анодированный алюминий'), ('brass', 'латунь'), ('copper', 'медь'), ('cast-iron', 'чугун'),
  ('abs-white', 'белый пластик'), ('abs-black', 'чёрный пластик'), ('pla-red', 'красный пластик'), ('pla-orange', 'оранжевый пластик'),
  ('nylon', 'капрон'), ('rubber', 'резина'), ('wood', 'дерево'), ('glass', 'стекло'), ('acrylic', 'оргстекло'),
  ('paint-blue', 'синяя краска'), ('paint-green', 'зелёная краска'), ('paint-yellow', 'жёлтая краска'), ('paint-gray', 'серая краска'),
  ('paint-metallic', 'металлик');

-- ISO 273 (средний ряд) и сверло под резьбу (крупный шаг).
REPLACE INTO rita_thread (size, clearance, tap) VALUES
  ('M2', 2.4, 1.6), ('M2.5', 2.9, 2.05), ('M3', 3.4, 2.5), ('M4', 4.5, 3.3), ('M5', 5.5, 4.2), ('M6', 6.6, 5.0), ('M8', 9.0, 6.8),
  ('M10', 11.0, 8.5), ('M12', 13.5, 10.2), ('M14', 15.5, 12.0), ('M16', 17.5, 14.0), ('M20', 22.0, 17.5), ('M24', 26.0, 21.0),
  ('M30', 33.0, 26.5), ('M36', 39.0, 32.0);

-- Понятие задаёт значение само: «в начале координат» — угол бруса (центр основания цилиндра) в нуле.
REPLACE INTO rita_const (concept, slot, value) VALUES
  ('cue:origin', 'at', '0,0,0');

-- Цвета #rrggbb из словаря — значение материала как есть.
REPLACE INTO rita_enum_map (concept, enum, value) VALUES
  ('mat:#d9c7a3', 'mat', '#d9c7a3'), ('mat:#7a5232', 'mat', '#7a5232'), ('mat:#7d4fb3', 'mat', '#7d4fb3'), ('mat:#e98fb4', 'mat', '#e98fb4'),
  ('mat:#2fb5b0', 'mat', '#2fb5b0'), ('mat:#6db3e8', 'mat', '#6db3e8'), ('mat:#d4af37', 'mat', '#d4af37'), ('mat:steel-dark', 'mat', 'steel-dark');
REPLACE INTO rita_weight (feature, target, w) VALUES
  ('mat:#d9c7a3', 'cmd:color', 1.5), ('mat:#7a5232', 'cmd:color', 1.5), ('mat:#7d4fb3', 'cmd:color', 1.5), ('mat:#e98fb4', 'cmd:color', 1.5),
  ('mat:#2fb5b0', 'cmd:color', 1.5), ('mat:#6db3e8', 'cmd:color', 1.5), ('mat:#d4af37', 'cmd:color', 1.5), ('mat:steel-dark', 'cmd:color', 1.5),
  ('val:pts3', 'cmd:box', 0.5), ('cnt:count', 'cmd:box', 0.2);
REPLACE INTO rita_cue_slot (cue, command, slot, w) VALUES
  ('cnt:count', 'box', 'count', 3), ('cnt:count', 'cylinder', 'count', 3);

REPLACE INTO rita_cue_slot (cue, command, slot, w) VALUES
  ('cue:rad', 'holes', 'pcr', 2.5), ('lay:circle', 'holes', 'pcr', 1.0), ('cue:size', 'shell', 'size', 3);
REPLACE INTO rita_weight (feature, target, w) VALUES
  ('val:pts3', 'cmd:holes', 0.5);

-- Обучение по прогону 2000 (D-83): новые цвета — значение материала как есть.
REPLACE INTO rita_enum_map (concept, enum, value) VALUES
  ('mat:#cc7722', 'mat', '#cc7722'), ('mat:#cd7f32', 'mat', '#cd7f32'), ('mat:#e6d24a', 'mat', '#e6d24a');
REPLACE INTO rita_weight (feature, target, w) VALUES
  ('mat:#cc7722', 'cmd:color', 1.5), ('mat:#cd7f32', 'cmd:color', 1.5), ('mat:#e6d24a', 'cmd:color', 1.5);
