-- Формы предметов Риты, вторая порция (D-496m): мебель, двор, улица. Формат — шапка Rita/kb/99-shape.sql.
-- Ножки по углам — одна строка с повтором: x = (2*(i - 2*floor(i/2)) - 1)*(W/2 - 0.04), z = (2*floor(i/2) - 1)*(D/2 - 0.04).
-- Понятия, которых нет в базе знаний (были только в выученной памяти машины), — чтобы формы работали везде.
INSERT OR IGNORE INTO rita_concept (id, class, head, gender, status, source) VALUES
  ('obj:bush', 'object', 'куст', 'm', 'confirmed', 'shapes-more'), ('obj:lawn', 'object', 'газон', 'm', 'confirmed', 'shapes-more');
INSERT OR IGNORE INTO rita_relation (subj, rel, obj) VALUES ('obj:bush', 'is_a', 'obj:plant'), ('obj:lawn', 'made_of', 'obj:grass');
INSERT OR IGNORE INTO rita_connector (concept, layer, form, n, note_ru) VALUES ('obj:bush', 'en', 'bush', 1, 'куст'), ('obj:lawn', 'en', 'lawn', 1, 'газон');

REPLACE INTO rita_shape_param (concept, param, value, note_ru) VALUES
  ('obj:table', 'W', 1.2, 'длина столешницы'), ('obj:table', 'D', 0.8, 'ширина'), ('obj:table', 'H', 0.75, 'высота'), ('obj:table', 'top', 0.04, 'толщина столешницы'),
  ('obj:chair', 'W', 0.45, 'ширина сиденья'), ('obj:chair', 'D', 0.45, 'глубина'), ('obj:chair', 'H', 0.45, 'высота сиденья'), ('obj:chair', 'top', 0.04, 'толщина'), ('obj:chair', 'back', 0.45, 'высота спинки'),
  ('obj:stool', 'W', 0.35, 'ширина'), ('obj:stool', 'D', 0.35, 'глубина'), ('obj:stool', 'H', 0.5, 'высота'), ('obj:stool', 'top', 0.04, 'толщина'),
  ('obj:bench', 'L', 1.6, 'длина'), ('obj:bench', 'D', 0.35, 'ширина доски'), ('obj:bench', 'H', 0.45, 'высота'), ('obj:bench', 'top', 0.05, 'толщина доски'),
  ('obj:fence', 'posts', 6, 'число столбов'), ('obj:fence', 'step', 2, 'шаг столбов'), ('obj:fence', 'H', 1.5, 'высота'),
  ('obj:street_lamp', 'H', 4.5, 'высота столба'),
  ('obj:spruce', 'trunk_h', 1, 'ствол до кроны'), ('obj:spruce', 'R', 1.6, 'радиус нижнего яруса'), ('obj:spruce', 'tier', 1.8, 'высота яруса'),
  ('obj:bush', 'R', 0.6, 'радиус'), ('obj:stone', 'S', 0.7, 'размер'),
  ('obj:car', 'L', 4.2, 'длина'), ('obj:car', 'W', 1.8, 'ширина кузова'), ('obj:car', 'wheel', 0.6, 'диаметр колеса'),
  ('obj:road', 'L', 10, 'длина участка'), ('obj:road', 'W', 6, 'ширина'),
  ('obj:lawn', 'L', 10, 'длина'), ('obj:lawn', 'W', 10, 'ширина');

REPLACE INTO rita_shape_part (concept, n, part, prim, x, y, z, sx, sy, sz, color, rx, ry, rz, repeat_n, note_ru) VALUES
  ('obj:table', 1, 'top', 'box', '0', 'H - top/2', '0', 'W', 'top', 'D', '#a0703c', '', '', '', '', 'столешница'),
  ('obj:table', 2, 'leg', 'box', '(2*(i - 2*floor(i/2)) - 1)*(W/2 - 0.04)', '(H - top)/2', '(2*floor(i/2) - 1)*(D/2 - 0.04)', '0.05', 'H - top', '0.05', '#7a5230', '', '', '', '4', 'ножка'),
  ('obj:chair', 1, 'seat', 'box', '0', 'H - top/2', '0', 'W', 'top', 'D', '#a0703c', '', '', '', '', 'сиденье'),
  ('obj:chair', 2, 'leg', 'box', '(2*(i - 2*floor(i/2)) - 1)*(W/2 - 0.03)', '(H - top)/2', '(2*floor(i/2) - 1)*(D/2 - 0.03)', '0.04', 'H - top', '0.04', '#7a5230', '', '', '', '4', 'ножка'),
  ('obj:chair', 3, 'back', 'box', '0', 'H + back/2', '-D/2 + 0.015', 'W', 'back', '0.03', '#a0703c', '', '', '', '', 'спинка'),
  ('obj:stool', 1, 'seat', 'box', '0', 'H - top/2', '0', 'W', 'top', 'D', '#a0703c', '', '', '', '', 'сиденье'),
  ('obj:stool', 2, 'leg', 'box', '(2*(i - 2*floor(i/2)) - 1)*(W/2 - 0.03)', '(H - top)/2', '(2*floor(i/2) - 1)*(D/2 - 0.03)', '0.04', 'H - top', '0.04', '#7a5230', '', '', '', '4', 'ножка'),
  ('obj:bench', 1, 'board', 'box', '0', 'H - top/2', '0', 'L', 'top', 'D', '#9c6b3a', '', '', '', '', 'доска'),
  ('obj:bench', 2, 'support', 'box', '(2*i - 1)*(L/2 - 0.1)', '(H - top)/2', '0', '0.05', 'H - top', 'D', '#5d5d5d', '', '', '', '2', 'опора'),
  ('obj:fence', 1, 'post', 'box', 'step*i - step*(posts - 1)/2', 'H/2', '0', '0.1', 'H', '0.1', '#8a6a44', '', '', '', 'posts', 'столб'),
  ('obj:fence', 2, 'rail_low', 'box', '0', '0.4', '0', 'step*(posts - 1)', '0.06', '0.04', '#a07c50', '', '', '', '', 'нижняя жердь'),
  ('obj:fence', 3, 'rail_high', 'box', '0', 'H - 0.2', '0', 'step*(posts - 1)', '0.06', '0.04', '#a07c50', '', '', '', '', 'верхняя жердь'),
  ('obj:street_lamp', 1, 'base', 'cylinder', '0', '0.15', '0', '0.3', '0.3', '0.3', '#3c3c3c', '', '', '', '', 'основание'),
  ('obj:street_lamp', 2, 'pole', 'cylinder', '0', '0.3 + (H - 0.3)/2', '0', '0.12', 'H - 0.3', '0.12', '#4a4a4a', '', '', '', '', 'столб'),
  ('obj:street_lamp', 3, 'lamp', 'sphere', '0', 'H + 0.2', '0', '0.4', '0.4', '0.4', '#fff1b8', '', '', '', '', 'плафон'),
  ('obj:spruce', 1, 'trunk', 'cylinder', '0', 'trunk_h/2', '0', '0.3', 'trunk_h', '0.3', '#5b3a1e', '', '', '', '', 'ствол'),
  ('obj:spruce', 2, 'tier', 'cone', '0', 'trunk_h + tier/2 + i*tier*0.75', '0', 'R*2*(1 - i*0.25)', 'tier', 'R*2*(1 - i*0.25)', '#1f5f2e', '', '', '', '3', 'ярус кроны'),
  ('obj:bush', 1, 'crown', 'sphere', '0', 'R*0.9', '0', 'R*2', 'R*2*0.9', 'R*2', '#3d7a34', '', '', '', '', 'крона'),
  ('obj:stone', 1, 'body', 'sphere', '0', 'S*0.3', '0', 'S', 'S*0.6', 'S*0.75', '#8a8a86', '', '', '', '', 'камень'),
  ('obj:car', 1, 'body', 'box', '0', 'wheel/2 + 0.35', '0', 'L', '0.7', 'W', '#c0392b', '', '', '', '', 'кузов'),
  ('obj:car', 2, 'cabin', 'box', '-0.2', 'wheel/2 + 0.7 + 0.3', '0', 'L*0.52', '0.6', 'W - 0.2', '#9fc5e8', '', '', '', '', 'кабина'),
  ('obj:car', 3, 'wheel', 'cylinder', '(2*(i - 2*floor(i/2)) - 1)*(L/2 - 0.8)', 'wheel/2', '(2*floor(i/2) - 1)*(W/2 + 0.125)', 'wheel', '0.25', 'wheel', '#222222', '90', '', '', '4', 'колесо'),
  ('obj:road', 1, 'asphalt', 'box', '0', '0.01', '0', 'L', '0.02', 'W', '#3a3a3a', '', '', '', '', 'полотно'),
  ('obj:road', 2, 'line', 'box', '0', '0.025', '0', 'L', '0.01', '0.12', '#f2f2f2', '', '', '', '', 'разметка'),
  ('obj:lawn', 1, 'grass', 'box', '0', '0.01', '0', 'L', '0.02', 'W', '#6da34d', '', '', '', '', 'трава'),
  ('obj:house', 4, 'window_front', 'box', '(2*i - 1)*w/4', '1.5', 'd/2 + 0.03', '1.2', '1.2', '0.06', '#8fb8d8', '', '', '', '2', 'окно спереди'),
  ('obj:house', 5, 'window_back', 'box', '(2*i - 1)*w/4', '1.5', '-d/2 - 0.03', '1.2', '1.2', '0.06', '#8fb8d8', '', '', '', '2', 'окно сзади'),
  ('obj:house', 6, 'porch', 'box', '0', '0.075', 'd/2 + 0.5', '1.6', '0.15', '1.0', '#9a9a9a', '', '', '', '', 'крыльцо');

REPLACE INTO rita_shape_norm (concept, what, lo, hi, note_ru) VALUES
  ('obj:table', 'height', 0.7, 0.8, 'стол'), ('obj:chair', 'height', 0.8, 1.1, 'стул'), ('obj:stool', 'height', 0.4, 0.75, 'табурет'),
  ('obj:bench', 'height', 0.4, 0.5, 'скамейка'), ('obj:bench', 'width', 1, 2.5, 'длина скамейки'), ('obj:fence', 'height', 1, 2.5, 'забор'),
  ('obj:street_lamp', 'height', 3, 8, 'фонарь'), ('obj:spruce', 'height', 4, 40, 'ель'), ('obj:bush', 'height', 0.5, 3, 'куст'),
  ('obj:stone', 'height', 0.1, 2, 'камень'), ('obj:car', 'height', 1.3, 2, 'легковой автомобиль'), ('obj:car', 'width', 3.5, 5.2, 'длина автомобиля');

-- Шифр сцены (D-496m): слова ответа.
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('plan.scene', 1, 1, 'objects', 'объектов', 'обратный шифр'),
  ('plan.scene', 1, 2, 'clash', 'пересечений', 'обратный шифр'),
  ('plan.scene', 1, 3, 'unknown', 'не умею', 'предмета нет в знаниях форм'),
  ('plan.scene', 1, 4, 'notfound', 'нет понятия', 'слово не найдено'),
  ('plan.scene', 1, 5, 'where', 'Сцена', 'куда записана сцена'),
  ('plan.scene', 1, 6, 'bad', 'не разобрала строку', 'ошибка шифра'),
  ('plan.scene', 1, 7, 'size', 'м', 'единица габарита'),
  ('plan.scene', 1, 8, 'joints', 'шарниров', 'обратный шифр: строки движения J (D-504m)');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES ('plan.gcode', 1, 1, 'stock_words', 'ЗАГОТОВКА|ПРУТОК|ПОКОВКА|ОТЛИВКА', 'слова-признаки заготовки в комментариях программ станков');

-- Отделки деталей (D-499m) — палитра САПР МИР 4D (assets/js/cad/bakery/hotdog-design.mjs): цвет, металличность,
-- шероховатость, прозрачность. Шифр: f=<отделка>; без неё — по смыслу детали (rita_finish_word).
CREATE TABLE IF NOT EXISTS rita_finish (
  id VARCHAR(24) NOT NULL PRIMARY KEY, label_ru TEXT NOT NULL, color VARCHAR(9) NOT NULL,
  metal REAL NOT NULL DEFAULT 0.2, rough REAL NOT NULL DEFAULT 0.6, opacity REAL NOT NULL DEFAULT 1
);
REPLACE INTO rita_finish (id, label_ru, color, metal, rough, opacity) VALUES
  ('stainless', 'Нержавеющая сталь AISI 304, шлифовка', '#d9dee3', 0.48, 0.4, 1),
  ('stainlessDark', 'Нержавеющая сталь, внутренние узлы', '#b4bbc2', 0.5, 0.42, 1),
  ('graphite', 'Порошковая окраска RAL 7016, антрацит', '#383e44', 0.3, 0.55, 1),
  ('plinth', 'Цоколь: порошковая окраска RAL 7021', '#24282d', 0.25, 0.6, 1),
  ('aluminium', 'Пищевой алюминий, натуральное анодирование', '#c3c9cf', 0.72, 0.4, 1),
  ('aluminiumDark', 'Алюминий, серое анодирование', '#8d969f', 0.7, 0.42, 1),
  ('steel', 'Сталь, цинкование', '#aab2b9', 0.75, 0.38, 1),
  ('steelPolished', 'Сталь шлифованная (валы и оси)', '#c3cad0', 0.85, 0.22, 1),
  ('castIron', 'Чугун, окраска', '#5a6067', 0.45, 0.6, 1),
  ('chain', 'Цепь: сталь, воронение', '#40464c', 0.7, 0.42, 1),
  ('motor', 'Мотор-редуктор: RAL 7031, сине-серый', '#4f5c66', 0.4, 0.48, 1),
  ('safetyYellow', 'Сигнальный жёлтый RAL 1023', '#f3b800', 0.1, 0.45, 1),
  ('black', 'Чёрный полиамид', '#1c1f23', 0.05, 0.6, 1),
  ('gasket', 'Резина / EPDM, чёрная (лента, уплотнения)', '#15171a', 0, 0.85, 1),
  ('uhmw', 'Полиэтилен UHMW-PE, натуральный', '#ece8de', 0, 0.6, 1),
  ('cabinet', 'Электрошкаф RAL 7035, светло-серый', '#d3d5d1', 0.08, 0.5, 1),
  ('logoBlue', 'Голубая эмаль МИР 4D', '#12a9e0', 0.15, 0.45, 1),
  ('logoOrange', 'Оранжевая эмаль МИР 4D', '#ff7a00', 0.1, 0.45, 1),
  ('accent', 'Бирюза МИР 4D', '#1fc2b0', 0.05, 0.25, 1),
  ('estop', 'Аварийный красный', '#d3221c', 0.05, 0.35, 1),
  ('signalGreen', 'Сигнальный зелёный', '#2fbf5b', 0.05, 0.3, 1),
  ('glass', 'Закалённое стекло', '#9cc3d0', 0.1, 0.05, 0.3),
  ('wood', 'Дерево, лак', '#a0703c', 0, 0.55, 1),
  ('cardboard', 'Гофрокартон (груз)', '#c8a165', 0, 0.8, 1),
  ('bun', 'Булочка, золотистая корочка', '#c8843a', 0, 0.75, 1),
  ('beltBlue', 'Пищевая полиуретановая лента, синяя', '#2f6db5', 0, 0.5, 1),
  ('screen', 'Чёрное стекло (экран, осветитель)', '#0d1317', 0.3, 0.12, 1);

CREATE TABLE IF NOT EXISTS rita_finish_word (stem VARCHAR(30) NOT NULL PRIMARY KEY, finish VARCHAR(24) NOT NULL, w INTEGER NOT NULL DEFAULT 1);
REPLACE INTO rita_finish_word (stem, finish, w) VALUES
  ('рам', 'graphite', 2), ('швеллер', 'graphite', 2), ('стойк', 'graphite', 2), ('опор', 'graphite', 1), ('поперечин', 'graphite', 2), ('станин', 'graphite', 2),
  ('цокол', 'plinth', 2), ('барабан', 'stainless', 3), ('вал', 'steelPolished', 2), ('ось', 'steelPolished', 1), ('шпиндел', 'steelPolished', 2),
  ('ролик', 'aluminium', 2), ('профил', 'aluminium', 1), ('лент', 'gasket', 3), ('ремень', 'gasket', 2), ('уплотн', 'gasket', 2),
  ('подшипник', 'castIron', 2), ('корпус подшипника', 'castIron', 3), ('редуктор', 'motor', 3), ('двигател', 'motor', 3), ('мотор', 'motor', 3),
  ('цеп', 'chain', 2), ('звездочк', 'steel', 2), ('звёздочк', 'steel', 2), ('болт', 'steel', 2), ('гайк', 'steel', 2), ('крепёж', 'steel', 2),
  ('ограждени', 'safetyYellow', 3), ('кожух', 'safetyYellow', 2), ('кнопк', 'estop', 2), ('шкаф', 'cabinet', 2), ('щит', 'cabinet', 1),
  ('стекл', 'glass', 3), ('груз', 'cardboard', 2), ('ящик', 'cardboard', 2), ('коробк', 'cardboard', 2), ('булочк', 'bun', 3),
  ('бункер', 'stainless', 2), ('лоток', 'stainless', 2), ('стол', 'stainless', 1), ('направляющ', 'uhmw', 2), ('скребок', 'uhmw', 2),
  ('плит', 'steel', 1), ('фланц', 'steel', 2), ('диск', 'steel', 1), ('бобышк', 'steel', 1), ('кронштейн', 'steel', 3), ('пластин', 'steel', 1), ('деталь', 'steel', 0);
REPLACE INTO rita_finish_word (stem, finish, w) VALUES
  ('боковин', 'graphite', 3), ('лыск', 'steelPolished', 3), ('вставн', 'steel', 3), ('статор', 'motor', 3), ('вентилятор', 'motor', 2),
  ('клеммн', 'motor', 2), ('обечайк', 'stainless', 3), ('пят', 'steel', 2), ('шпильк', 'steel', 3), ('оси ', 'steelPolished', 2);
