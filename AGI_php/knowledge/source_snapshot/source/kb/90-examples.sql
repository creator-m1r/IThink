-- Рита — примеры: фраза → ожидаемые команды RCL (несколько команд — через « ; »). По ним учатся веса и меряется
-- точность (Rita/tests/rita-examples.test.mjs, лаборатория). Фразы — как пишут человек, агент сокращениями и
-- рассуждающие модели (Qwen, GPT-OSS) по-русски и по-английски. Ссылки на тела — по имени детали в именительном падеже.
-- Параметры со значением по умолчанию (face=top, axis=z…) в ожидаемом можно не писать: при сравнении они равны.

REPLACE INTO rita_example (id, text, expect, src, tags) VALUES
  ('kb-box-01', 'Плита 200×150×12 мм в начале координат', 'box name=плита size=200,150,12 at=0,0,0', 'kb', 'box'),
  ('kb-box-02', 'Создай брус 100 на 50 на 20', 'box size=100,50,20', 'kb', 'box'),
  ('kb-box-03', 'Основание: длина 300, ширина 200, толщина 15', 'box name=основание l=300 w=200 h=15', 'kb', 'box'),
  ('kb-box-04', 'Кубик 30 мм', 'box l=30', 'kb', 'box'),
  ('kb-box-05', 'Столешница 1200×600×25 на высоте 700', 'box name=столешница size=1200,600,25 z=700', 'kb', 'box'),
  ('kb-box-06', 'Брус 50×50×10, угол в точке (100, 0, 0)', 'box size=50,50,10 at=100,0,0', 'kb', 'box'),
  ('kb-box-07', 'Поставь двигатель 100×100×150 на плиту в точку (50, 50)', 'box name=двигатель size=100,100,150 on=плита pos=50,50', 'kb', 'box ref'),
  ('kb-box-08', 'бр осн 200x150x12', 'box name=основание size=200,150,12', 'kb', 'box abbr'),
  ('kb-box-09', 'Base plate: box 200x150x12 mm at the origin', 'box name=base size=200,150,12 at=0,0,0', 'kb', 'box en'),
  ('kb-box-10', 'Корпус 200×100×50 из алюминия', 'box name=корпус size=200,100,50 color=aluminum', 'kb', 'box'),
  ('kb-cyl-01', 'Цилиндр диаметром 60 и высотой 30', 'cylinder d=60 h=30', 'kb', 'cylinder'),
  ('kb-cyl-02', 'Стойка — цилиндр Ø40 высотой 120', 'cylinder name=стойка d=40 h=120', 'kb', 'cylinder'),
  ('kb-cyl-03', 'Вал Ø40×200', 'cylinder name=вал d=40 h=200', 'kb', 'cylinder'),
  ('kb-cyl-04', 'цил стойка ø40 h120 на осн', 'cylinder name=стойка d=40 h=120 on=основание', 'kb', 'cylinder abbr ref'),
  ('kb-cyl-05', 'Цилиндр Ø20 длиной 100 вдоль оси X в точке (0, 50, 50)', 'cylinder d=20 h=100 at=0,50,50 axis=x', 'kb', 'cylinder'),
  ('kb-cyl-06', 'Бобышка Ø30 высотой 15 на крышке', 'cylinder name=бобышка d=30 h=15 on=крышка', 'kb', 'cylinder ref'),
  ('kb-cyl-07', 'Cylinder post D40 x 120 on the base', 'cylinder name=post d=40 h=120 on=base', 'kb', 'cylinder en ref'),
  ('kb-cyl-08', 'Диск диаметром 200, толщина 20', 'cylinder name=диск d=200 h=20', 'kb', 'cylinder'),
  ('kb-tube-01', 'Втулка: наружный диаметр 30, внутренний 20, длина 40', 'tube name=втулка d=30 id=20 h=40', 'kb', 'tube'),
  ('kb-tube-02', 'Труба 50×4 длиной 600', 'tube d=50 h=600 wall=4', 'kb', 'tube'),
  ('kb-tube-03', 'Шайба Ø24 с отверстием Ø13, толщина 3', 'tube name=шайба d=24 h=3 ; hole d=13', 'kb', 'tube multi'),
  ('kb-sph-01', 'Шар диаметром 50 с центром в точке (0, 0, 100)', 'sphere d=50 at=0,0,100', 'kb', 'sphere'),
  ('kb-cone-01', 'Конус: диаметр основания 80, верхний диаметр 40, высота 60', 'cone d1=80 d2=40 h=60', 'kb', 'cone'),
  ('kb-shaft-01', 'Ступенчатый вал: Ø40 длиной 50, Ø30 длиной 80, Ø20 длиной 40', 'shaft name=вал steps=40:50;30:80;20:40', 'kb', 'shaft'),
  ('kb-hole-01', 'Отверстие Ø10 в центре плиты', 'hole body=плита d=10', 'kb', 'hole ref'),
  ('kb-hole-02', 'Глухое отверстие Ø8 глубиной 12 на передней грани в точке (40, 20)', 'hole d=8 depth=12 face=front pos=40,20', 'kb', 'hole'),
  ('kb-hole-03', 'Сделай отверстие под болт М10 в центре', 'hole thread=M10', 'kb', 'hole'),
  ('kb-hole-04', 'Отверстие Ø20 сбоку', 'hole d=20 face=right', 'kb', 'hole'),
  ('kb-holes-01', 'Просверли 4 отверстия Ø9 по углам с отступом 15 мм', 'holes d=9 layout=corners inset=15 count=4', 'kb', 'holes'),
  ('kb-holes-02', 'Сделай 6 отверстий М8 на окружности диаметром 100', 'holes thread=M8 layout=circle pcd=100 count=6', 'kb', 'holes'),
  ('kb-holes-03', 'Сетка отверстий Ø5: 3 ряда по 4, шаг 20', 'holes d=5 layout=grid rows=3 cols=4 step=20', 'kb', 'holes'),
  ('kb-holes-04', 'Отверстия Ø6 в точках (10, 10), (50, 10), (30, 40)', 'holes d=6 layout=points points=10,10;50,10;30,40', 'kb', 'holes'),
  ('kb-holes-05', 'отв 4 ø9 угл 15 осн', 'holes body=основание d=9 layout=corners inset=15 count=4', 'kb', 'holes abbr ref'),
  ('kb-holes-06', 'Drill 4 holes D9 at the corners, 15 mm from the edge', 'holes d=9 layout=corners inset=15 count=4', 'kb', 'holes en'),
  ('kb-holes-07', 'Плита 100×60×8 с четырьмя отверстиями Ø6 по углам, отступ 10', 'box name=плита size=100,60,8 ; holes d=6 layout=corners inset=10 count=4', 'kb', 'box holes multi'),
  ('kb-pocket-01', 'Карман 40×20 глубиной 5 по центру верхней грани', 'pocket size=40,20 depth=5 face=top', 'kb', 'pocket'),
  ('kb-pocket-02', 'Круглый карман Ø30 глубиной 4', 'pocket depth=4 d=30', 'kb', 'pocket'),
  ('kb-pocket-03', 'Сквозной вырез 30×10 в стенке', 'pocket body=стенка size=30,10 mode=through', 'kb', 'pocket ref'),
  ('kb-pocket-04', 'На верхней грани корпуса сделай паз 60×10 глубиной 3', 'pocket body=корпус size=60,10 depth=3 face=top', 'kb', 'pocket ref'),
  ('kb-fillet-01', 'Скругли все рёбра радиусом 2', 'fillet r=2 edges=all', 'kb', 'fillet'),
  ('kb-fillet-02', 'ск r3 верх', 'fillet r=3 edges=top', 'kb', 'fillet abbr'),
  ('kb-fillet-03', 'Fillet all edges R2', 'fillet r=2 edges=all', 'kb', 'fillet en'),
  ('kb-fillet-04', 'Скругление R5 вертикальных рёбер корпуса', 'fillet body=корпус r=5 edges=vertical', 'kb', 'fillet ref'),
  ('kb-chamfer-01', 'Фаска 1 мм на верхних рёбрах', 'chamfer c=1 edges=top', 'kb', 'chamfer'),
  ('kb-chamfer-02', 'фас 1', 'chamfer c=1', 'kb', 'chamfer abbr'),
  ('kb-shell-01', 'Сделай корпус полым, стенка 2 мм, открыт сверху', 'shell body=корпус wall=2 open=top', 'kb', 'shell ref'),
  ('kb-union-01', 'Объедини стойку с основанием', 'union body=стойка with=основание', 'kb', 'union ref'),
  ('kb-union-02', 'об стойка осн', 'union body=стойка with=основание', 'kb', 'union abbr ref'),
  ('kb-sub-01', 'Вычти цилиндр из корпуса', 'subtract body=корпус with=цилиндр', 'kb', 'subtract ref'),
  ('kb-int-01', 'Пересечение шара и куба', 'intersect body=шар with=куб', 'kb', 'intersect ref'),
  ('kb-move-01', 'Сдвинь стойку на 50 по X', 'move body=стойка dist=50 axis=x', 'kb', 'move ref'),
  ('kb-move-02', 'Поверни кронштейн на 90° вокруг оси Z', 'move body=кронштейн rotate=90 axis=z', 'kb', 'move ref'),
  ('kb-move-03', 'Скопируй ножку и сдвинь копию на 300 по X', 'move body=ножка dist=300 axis=x copy', 'kb', 'move ref'),
  ('kb-mirror-01', 'Отзеркаль ребро относительно плоскости YZ', 'mirror body=ребро plane=yz', 'kb', 'mirror ref'),
  ('kb-array-01', 'Размножь ножку: 4 штуки с шагом 300 по X', 'array body=ножка count=4 step=300 axis=x', 'kb', 'array ref'),
  ('kb-array-02', 'Круговой массив из 6 рёбер вокруг оси Z', 'array count=6 layout=circle axis=z', 'kb', 'array'),
  ('kb-color-01', 'Покрась корпус в синий цвет', 'color body=корпус color=paint-blue', 'kb', 'color ref'),
  ('kb-color-02', 'Корпус из алюминия', 'color body=корпус color=aluminum', 'kb', 'color ref'),
  ('kb-remove-01', 'Удали стойку', 'remove body=стойка', 'kb', 'remove ref'),
  ('kb-view-01', 'Покажи вид сверху', 'view view=top', 'kb', 'view'),
  ('kb-view-02', 'Изометрия', 'view view=iso', 'kb', 'view'),
  ('kb-resize-01', 'Увеличь высоту стойки до 150', 'resize body=стойка h=150', 'kb', 'resize ref'),
  ('kb-resize-02', 'Сделай плиту толще, 20 мм', 'resize body=плита h=20', 'kb', 'resize ref'),
  ('kb-none-01', 'Итак, план построения:', 'none', 'kb', 'none'),
  ('kb-none-02', 'Готово.', 'none', 'kb', 'none'),
  ('kb-multi-01', '1. Основание — плита 300×200×20.
2. Стойка — цилиндр Ø50 высотой 150 по центру основания.
3. Отверстия Ø11 по углам основания с отступом 20.', 'box name=основание size=300,200,20 ; cylinder name=стойка d=50 h=150 on=основание ; holes body=основание d=11 layout=corners inset=20', 'kb', 'multi reasoner');

-- Ответы рассуждающей модели Qwen3 4B Instruct (живые прогоны 2026-10-25) — как она пишет шаги.
REPLACE INTO rita_example (id, text, expect, src, tags) VALUES
  ('qw-01', '4 ножки — брус 50×50×700 в точках (0, 0, 0), (1150, 0, 0), (0, 550, 0), (1150, 550, 0)', 'box name=ножка size=50,50,700 at=0,0,0;1150,0,0;0,550,0;1150,550,0 count=4', 'journal', 'box multi'),
  ('qw-02', 'Покрась основание в серый, ножки — в бежевый', 'color body=основание color=paint-gray ; color body=ножка color=#d9c7a3', 'journal', 'color ellipsis'),
  ('qw-03', 'Стенка — брус 100×8×90 на основании в точке (50, 40, 0)', 'box name=стенка size=100,8,90 at=50,40,0 on=основание', 'journal', 'box ref'),
  ('qw-04', 'Фланец под вал 40 мм: диаметр 140, толщина 20, 6 отверстий под болты М10', 'cylinder name=фланец d=140 h=20 ; hole d=40 ; holes thread=M10 count=6', 'journal', 'cylinder hole holes'),
  ('qw-05', '4 отверстия М8 по углам основания с отступом 15', 'holes body=основание thread=M8 layout=corners inset=15 count=4', 'journal', 'holes'),
  ('qw-06', 'Столешница — плита 1200×600×25 на ножках в точке (0, 0, 700)', 'box name=столешница size=1200,600,25 at=0,0,700 on=ножка', 'journal', 'box');
REPLACE INTO rita_example (id, text, expect, src, tags) VALUES
  ('qw-07', '6 отверстий М10 по окружности на фланце с радиусом 50 мм', 'holes body=фланец thread=M10 layout=circle count=6 pcr=50', 'journal', 'holes'),
  ('qw-08', 'Ножки — из стали, столешница — в бежевый', 'color body=ножка color=steel ; color body=столешница color=#d9c7a3', 'journal', 'color ellipsis'),
  ('qw-09', 'Корпус — оболочка 400×300×200 толщиной 2 мм, открытая спереди', 'shell body=корпус wall=2 open=front size=400,300,200', 'journal', 'shell'),
  ('qw-10', '4 ребра жёсткости — брус 40×40×200 в точках (130, 130, 20), (130, 170, 20), (170, 130, 20), (170, 170, 20)', 'box name=ребро_жёсткости size=40,40,200 at=130,130,20;130,170,20;170,130,20;170,170,20 count=4', 'journal', 'box multi'),
  ('qw-11', 'Шкив диаметром 120 и толщиной 30 с отверстием под вал 25 и шестью облегчающими отверстиями Ø20', 'cylinder name=шкив d=120 h=30 ; hole d=25 ; holes d=20 count=6', 'journal', 'cylinder hole holes'),
  ('qw-12', 'Колонна — брус 100×100×600 на основании в центре', 'box name=колонна size=100,100,600 on=основание', 'journal', 'box ref');
REPLACE INTO rita_example (id, text, expect, src, tags) VALUES
  ('qw-13', 'Площадка — брус 60×60×6 в точке (125, 75, 170)', 'box name=площадка size=60,60,6 at=125,75,170', 'journal', 'box'),
  ('qw-14', 'Опорник — брус 40×40×100', 'box name=опорник size=40,40,100', 'journal', 'box name');

REPLACE INTO rita_example (id, text, expect, src, tags) VALUES
  ('qw-15', 'Скругли вертикальные рёбра полок R5', 'fillet body=полка r=5 edges=vertical', 'journal', 'fillet ref'),
  ('qw-16', 'Боковины — из стали, задняя панель — в серый', 'color body=боковина color=steel ; color body=задняя_панель color=paint-gray', 'journal', 'color ellipsis'),
  ('qw-17', 'Боковины — брусы 20×200×500 в точках (0, 0, 0) и (580, 0, 0)', 'box name=боковина size=20,200,500 at=0,0,0;580,0,0', 'journal', 'box multi');

-- Прогон со слабой моделью (Qwen3 4B Instruct, 25.10, Rita/tools/stress.mjs): фразы модели и людей, на которых
-- Рита ошибалась.
REPLACE INTO rita_example (id, text, expect, src, tags) VALUES
  ('st-01', 'Ящик 400 на 300 на 200 без крышки, стенка 10', 'shell body=ящик size=400,300,200 wall=10 open=top', 'stress', 'shell open'),
  ('st-02', 'Корпус для платы 100 на 60 на 30 со стенкой 2 мм', 'box name=корпус size=100,60,30 ; shell body=корпус wall=2', 'stress', 'shell implicit'),
  ('st-03', 'Полка из фанеры 800×250×18 на двух кронштейнах', 'box name=полка size=800,250,18 on=кронштейн color=wood', 'stress', 'box ref count material'),
  ('st-04', '2 отверстия Ø3 в точках (40, 15, 0) и (40, 45, 0)', 'holes d=3 count=2 layout=points points=40,15,0;40,45,0', 'stress', 'holes pts3'),
  ('st-05', 'Чашка — керамика', 'color body=чашка color=#f1ede4', 'stress', 'color material'),
  ('st-06', 'Стеллаж — брус 1200×300×1800 из сосны', 'box name=стеллаж size=1200,300,1800 color=wood', 'stress', 'box material');

-- RCL эскизы (добавлены отдельно от отложенного benchmark): замкнутый профиль → выдавливание.
REPLACE INTO rita_example (id, text, expect, src, tags) VALUES
  ('kb-sketch-01', 'Эскиз прямоугольный 80×40 на XY; выдавить на глубину 8 мм', 'sketch shape=rect size=80,40 plane=xy ; extrude depth=8', 'kb', 'sketch extrude'),
  ('kb-sketch-02', 'Круглый эскиз диаметром 10 мм, центр 50×30 на XY; выдавить на глубину 8 мм', 'sketch shape=circle d=10 center=50,30 plane=xy ; extrude depth=8', 'kb', 'sketch extrude'),
  ('kb-thread-01', 'Вал Ø10 высотой 40 с резьбой M10 длиной 20', 'cylinder name=вал d=10 h=40 ; thread body=вал size=M10 length=20', 'kb', 'thread');
