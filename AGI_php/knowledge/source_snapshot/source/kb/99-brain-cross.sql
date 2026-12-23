-- Перекрёстные связи (RitaCross, Rita/docs/50-CROSS-LINKS.md, D-271r): одно слово в разных слоях знания («эрозия» —
-- горных пород, металла, электроэрозионная обработка) и одинаково устроенные явления разных наук. Связи не пишутся
-- «слово к слову»: у понятия есть рамка смысла (роли → значения), Рита сама поднимает значения до классов, правила
-- определяют группы, внутри группы каждому — классифицирующий идентификатор. Рамки — данные источника (Luna 5.6),
-- проверка групп — вердикты другого источника и руководителя; группы и коды считает только код Риты.

-- Роли рамки смысла: список растёт по мере нужды (D-271r, по слову владельца: слоёв столько, сколько нужно для точного
-- описания предметов, уровней и связей сущности со свойствами; не хватает — добавляется роль, уровень или ветвь дерева).
-- tree = 1 — значения роли из закрытого дерева rita_cross_term (поднимаются по родителям), 0 — понятия картины мира
-- (поднимаются по родам до классов rita_cross_class).
DROP TABLE IF EXISTS rita_cross_role;
CREATE TABLE rita_cross_role (
  id       VARCHAR(20) PRIMARY KEY,
  n        INTEGER NOT NULL,
  tree     INTEGER NOT NULL DEFAULT 0,
  title_ru VARCHAR(60) NOT NULL,
  about_ru TEXT NOT NULL
);
INSERT INTO rita_cross_role (id, n, tree, title_ru, about_ru) VALUES
  ('change', 1, 1, 'что происходит', 'вид изменения (chg:*): разрушение, соединение, перенос…; у понятия-вещи — то, что она делает'),
  ('object', 2, 0, 'с чем', 'над чем идёт изменение или что изменяется: понятие картины мира (порода, металл, поверхность, сигнал)'),
  ('agent', 3, 0, 'чем или от чего', 'причина, сила или орудие изменения: вода, ветер, ток, искра, человек'),
  ('result', 4, 0, 'что получается', 'итог изменения: понятие картины мира (осадок, отверстие, знание)'),
  ('medium', 5, 0, 'где', 'среда или место: русло, электролит, общество'),
  ('property', 6, 0, 'какое свойство', 'свойство или величина, которая меняется или которой описывается понятие: твёрдость, давление, температура, цена — связь сущности со свойством'),
  ('scale', 7, 1, 'на каком уровне', 'уровень организации или масштаба (sc:*): частица, клетка, организм, общество; деталь, узел, машина — связь между уровнями');

-- Закрытые деревья значений ролей с tree = 1: классифицирующие идентификаторы. Рамка ссылается только на них — не на
-- слова. Новая ветвь или уровень — строка (руководитель).
DROP TABLE IF EXISTS rita_cross_change;
DROP TABLE IF EXISTS rita_cross_term;
CREATE TABLE rita_cross_term (
  id       VARCHAR(30) PRIMARY KEY,
  role     VARCHAR(20) NOT NULL,
  parent   VARCHAR(30) NOT NULL DEFAULT '',
  n        INTEGER NOT NULL,
  title_ru VARCHAR(60) NOT NULL,
  about_ru TEXT NOT NULL
);
INSERT INTO rita_cross_term (id, role, parent, n, title_ru, about_ru) VALUES
  ('chg:destroy', 'change', '', 1, 'разрушение', 'целое теряет форму или вещество'),
  ('chg:remove', 'change', 'chg:destroy', 2, 'унос вещества', 'с поверхности уходит часть вещества: эрозия, износ, резание, испарение'),
  ('chg:break', 'change', 'chg:destroy', 3, 'разлом', 'целое делится трещиной или ударом'),
  ('chg:decay', 'change', 'chg:destroy', 4, 'распад', 'вещество превращается в более простые: гниение, коррозия, распад ядра'),
  ('chg:create', 'change', '', 5, 'создание', 'появляется новое целое'),
  ('chg:join', 'change', 'chg:create', 6, 'соединение', 'части становятся целым: сварка, склеивание, синтез, союз'),
  ('chg:grow', 'change', 'chg:create', 7, 'рост', 'целое увеличивается само: рост растения, рост кристалла, рост города'),
  ('chg:shape', 'change', 'chg:create', 8, 'придание формы', 'вещество получает нужную форму: литьё, ковка, лепка'),
  ('chg:split', 'change', '', 9, 'разделение', 'целое делится на части по признаку: перегонка, фильтрование, деление клетки'),
  ('chg:move', 'change', '', 10, 'перемещение', 'тело или вещество меняет место'),
  ('chg:carry', 'change', 'chg:move', 11, 'перенос', 'одно несёт другое: река несёт песок, кровь — кислород, провод — ток'),
  ('chg:flow', 'change', 'chg:move', 12, 'течение', 'сплошное движение среды: течение реки, ток, поток людей'),
  ('chg:transform', 'change', '', 13, 'превращение', 'вещество или состояние становится другим'),
  ('chg:heat', 'change', 'chg:transform', 14, 'нагрев', 'тело получает тепло'),
  ('chg:cool', 'change', 'chg:transform', 15, 'охлаждение', 'тело отдаёт тепло'),
  ('chg:phase', 'change', 'chg:transform', 16, 'смена состояния', 'плавление, испарение, замерзание'),
  ('chg:transfer', 'change', '', 17, 'передача', 'от одного к другому переходит энергия, сигнал, знание, право, деньги'),
  ('chg:exchange', 'change', 'chg:transfer', 18, 'обмен', 'обе стороны отдают и получают: торговля, газообмен, диалог'),
  ('chg:inform', 'change', 'chg:transfer', 19, 'передача знания', 'сообщение, обучение, сигнал'),
  ('chg:control', 'change', '', 20, 'управление', 'одно направляет изменение другого: регулятор, закон, руль'),
  ('chg:protect', 'change', '', 21, 'защита', 'целое сохраняется от вредного воздействия'),
  ('chg:store', 'change', '', 22, 'хранение', 'вещество, энергия или знание сохраняются на потом'),
  ('chg:measure', 'change', '', 23, 'измерение', 'величина получает число'),
  ('chg:hold', 'change', '', 24, 'удержание', 'одно не даёт другому сдвинуться: опора, крепёж, корень'),
  ('chg:transform_info', 'change', 'chg:transform', 25, 'преобразование сигнала', 'сигнал или знание меняет вид: перевод, кодирование, выпрямление тока'),
  -- Уровни организации и масштаба: три лестницы (природа, техника, общество и знание); уровень 0 правила — лестница, 1 — ступень.
  ('sc:nature', 'scale', '', 101, 'природа', 'лестница уровней природы'),
  ('sc:particle', 'scale', 'sc:nature', 102, 'частица', 'элементарные частицы, ядра, атомы'),
  ('sc:molecule', 'scale', 'sc:nature', 103, 'молекула и вещество', 'молекулы, кристаллы, вещество в объёме'),
  ('sc:cell', 'scale', 'sc:nature', 104, 'клетка', 'клетка и её части'),
  ('sc:organ', 'scale', 'sc:nature', 105, 'ткань и орган', 'ткани, органы, системы органов'),
  ('sc:organism', 'scale', 'sc:nature', 106, 'организм', 'растение, животное, человек как тело'),
  ('sc:ecosystem', 'scale', 'sc:nature', 107, 'сообщество и экосистема', 'популяции, сообщества, ландшафт'),
  ('sc:planet', 'scale', 'sc:nature', 108, 'планета', 'Земля и её оболочки: кора, атмосфера, океан'),
  ('sc:space', 'scale', 'sc:nature', 109, 'космос', 'звёзды, галактики, Вселенная'),
  ('sc:technic', 'scale', '', 110, 'техника', 'лестница уровней изделия'),
  ('sc:material', 'scale', 'sc:technic', 111, 'материал', 'материал и его поверхность'),
  ('sc:part', 'scale', 'sc:technic', 112, 'деталь', 'деталь, элемент соединения'),
  ('sc:assembly', 'scale', 'sc:technic', 113, 'узел', 'сборочная единица, механизм'),
  ('sc:machine', 'scale', 'sc:technic', 114, 'машина и сооружение', 'машина, прибор, здание'),
  ('sc:plant', 'scale', 'sc:technic', 115, 'производство и сеть', 'цех, завод, сеть, система сооружений'),
  ('sc:social', 'scale', '', 116, 'общество и знание', 'лестница уровней людей и знания'),
  ('sc:sign', 'scale', 'sc:social', 117, 'знак и понятие', 'буква, число, слово, понятие'),
  ('sc:person', 'scale', 'sc:social', 118, 'человек', 'человек как деятель: решение, навык, поступок'),
  ('sc:group', 'scale', 'sc:social', 119, 'группа', 'семья, коллектив, предприятие'),
  ('sc:society', 'scale', 'sc:social', 120, 'общество', 'государство, рынок, культура, наука');

-- Уровни классов (подъём понятий): список растёт; правило выбирает уровень числом.
CREATE TABLE IF NOT EXISTS rita_cross_level (
  level    INTEGER PRIMARY KEY,
  title_ru VARCHAR(60) NOT NULL,
  about_ru TEXT NOT NULL
);
DELETE FROM rita_cross_level;
INSERT INTO rita_cross_level (level, title_ru, about_ru) VALUES
  (1, 'грубый', 'вещество, организм, человек, общество, изделие, энергия, информация, знание, явление, место, величина'),
  (2, 'точный', 'металл, порода, жидкость, газ, вода, материал, ток, тепло, свет, звук, сила, машина, инструмент, устройство, текст');

-- Классы для подъёма значений ролей: значение поднимается по родам до ближайшего класса своего уровня.
-- Уровень 1 — грубый (вещество, живое, устройство…), уровень 2 — точный (металл, порода, жидкость…).
CREATE TABLE IF NOT EXISTS rita_cross_class (
  concept VARCHAR(60) NOT NULL,
  level   INTEGER NOT NULL,
  n       INTEGER NOT NULL,
  PRIMARY KEY (concept, level)
);
DELETE FROM rita_cross_class;
INSERT INTO rita_cross_class (concept, level, n) VALUES
  ('obj:substance', 1, 1), ('obj:organism', 1, 2), ('obj:human', 1, 3), ('obj:society', 1, 4), ('obj:artifact', 1, 5),
  ('obj:energy', 1, 6), ('obj:information', 1, 7), ('obj:knowledge', 1, 8), ('obj:natural_phenomenon', 1, 9),
  ('obj:place', 1, 10), ('obj:surface', 1, 11), ('obj:quantity', 1, 12), ('obj:money', 1, 13), ('obj:activity', 1, 14),
  ('obj:metal', 2, 1), ('obj:rock', 2, 2), ('obj:liquid', 2, 3), ('obj:gas', 2, 4), ('obj:water', 2, 5),
  ('obj:material', 2, 6), ('obj:electric_current', 2, 7), ('obj:heat', 2, 8), ('obj:light', 2, 9), ('obj:sound', 2, 10),
  ('obj:force', 2, 11), ('obj:machine', 2, 12), ('obj:tool', 2, 13), ('obj:device', 2, 14), ('obj:text', 2, 15),
  ('obj:structure', 2, 16), ('obj:time', 2, 17), ('obj:surface', 2, 18), ('obj:human', 2, 19), ('obj:organism', 2, 20),
  ('obj:society', 2, 21), ('obj:money', 2, 22), ('obj:knowledge', 2, 23), ('obj:information', 2, 24), ('obj:substance', 2, 25),
  ('obj:energy', 2, 26), ('obj:artifact', 2, 27), ('obj:place', 2, 28), ('obj:natural_phenomenon', 2, 29), ('obj:activity', 2, 30);

-- Правила групп. same_head: 1 — одно слово (семья смыслов, омонимы), 0 — разные слова (аналогия); roles — роли, чьи
-- значения после подъёма до уровня должны совпасть («change:0» — вид изменения до корня списка, «change:1» — точно;
-- «object:1» — грубый класс); differ — роли, по которым члены должны попарно различаться (доказательство омонимии, а не
-- остаток); min_layers — сколько разных слоёв знания нужно. Правила одного слова идут по порядку n: понятие, уже попавшее в
-- группу своего слова, следующими правилами одного слова не берётся.
DROP TABLE IF EXISTS rita_cross_rule;
CREATE TABLE rita_cross_rule (
  id         VARCHAR(30) PRIMARY KEY,
  n          INTEGER NOT NULL,
  kind       VARCHAR(20) NOT NULL,
  same_head  INTEGER NOT NULL,
  roles      VARCHAR(120) NOT NULL,
  differ     VARCHAR(120) NOT NULL DEFAULT '',
  linked     INTEGER NOT NULL DEFAULT 0,
  min_layers INTEGER NOT NULL,
  title_ru   VARCHAR(80) NOT NULL,
  about_ru   TEXT NOT NULL
);
INSERT INTO rita_cross_rule (id, n, kind, same_head, roles, differ, linked, min_layers, title_ru, about_ru) VALUES
  ('family', 1, 'family', 1, 'change:0,object:1', '', 0, 2, 'семья смыслов',
   'одно слово в разных слоях с общим ядром: тот же корень вида изменения над тем же грубым классом — эрозия породы, металла'),
  ('derived', 2, 'derived', 1, '', '', 1, 1, 'производный смысл',
   'одно слово, смыслы связаны связью картины мира: один назван по другому — рыба-еда из рыбы-животного, древесина из дерева; явная связь — сильнее совпадения рамок, поэтому раньше широкой семьи'),
  ('family_wide', 3, 'family', 1, 'change:1', '', 0, 2, 'семья смыслов (широкая)',
   'одно слово в разных слоях, тот же вид изменения при разных объектах (шаг исправления Риты №1, 02.11: корень вида изменения → точный вид; ошибка на отложенных парах 4 → 2, верные не потеряны; принято руководителем): закон государства, природы и математики — управление (проверка Luna: в одном слое — разные понятия, а не смыслы: цивилизации, области истории)'),
  ('analogy', 4, 'analogy', 0, 'change:1,object:2,agent:2', '', 0, 2, 'аналогия',
   'разные слова разных слоёв, устроенные одинаково: тот же вид изменения, тот же точный класс объекта и причины — эрозия контактов и электроэрозионная обработка (унос металла током); грубый класс причины («величина» для силы и давления) сводил гаечный ключ с колонной'),
  ('analogy_scale', 5, 'analogy', 0, 'change:1,scale:1,object:1', '', 0, 2, 'аналогия по уровню',
   'разные слова разных слоёв: тот же вид изменения на том же уровне организации над тем же грубым классом — рост клетки и рост кристалла (вещество), обмен в клетке и на рынке — нет (разный уровень)'),
  ('senses', 6, 'senses', 1, '', 'change:0,object:1', 0, 2, 'смыслы слова',
   'одно слово, смыслы различаются и видом изменения, и классом объекта; общее ядро в рамках не найдено — Рита не утверждает, что его нет; проверяющий называет общий смысл («общий смысл — …») — группа становится семьёй с этим ядром');

-- Методика.
DELETE FROM rita_order WHERE tbl = 'cross.method' AND version = 1;
INSERT INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('cross.method', 1, 1, 'rule_bad_share', '0.34', 'правило подозрительно, если проверка отвергла больше этой доли его членов'),
  ('cross.method', 1, 2, 'list_max', '5', 'не больше стольких членов группы в ответе'),
  ('cross.method', 1, 3, 'analogy_max', '40', 'аналогия больше стольких членов — слишком общая, не показывается'),
  ('cross.method', 1, 5, 'layer_depth', '2', 'слой знания — столько верхних ступеней области (science.geology); нужно тоньше — больше'),
  ('cross.method', 1, 4, 'core_from_verdict', 'общий смысл', 'причина вердикта «… общий смысл — X» делает группу «смыслов слова» семьёй с ядром X');

-- Рамки смысла (данные источника): Rita/kb/world/cross/<дорожка>/NN-*.sql. Одно понятие могут описать разные источники —
-- источник в ключе; таблица пересоздаётся (её строки загружают файлы дерева мира после этого файла).
DROP TABLE IF EXISTS rita_cross_frame;
CREATE TABLE rita_cross_frame (
  concept VARCHAR(60) NOT NULL,
  role    VARCHAR(20) NOT NULL,
  value   VARCHAR(60) NOT NULL,
  source  VARCHAR(80) NOT NULL,
  PRIMARY KEY (concept, role, value, source)
);
-- Связи смыслов одного слова «один назван по другому» (данные источника): только для групп «производный смысл»; в общей
-- таблице связей rita_relation они путали мышление («древесина из дерева» — и «дуб — это дерево?» получал «нет»).
CREATE TABLE IF NOT EXISTS rita_cross_link (
  concept VARCHAR(60) NOT NULL,
  origin  VARCHAR(60) NOT NULL,
  source  VARCHAR(80) NOT NULL,
  PRIMARY KEY (concept, origin, source)
);
-- Вердикты проверки групп (данные проверяющего): ключ группы — детерминированный, переживает пересчёт.
CREATE TABLE IF NOT EXISTS rita_cross_verdict (
  grp      VARCHAR(200) NOT NULL,
  concept  VARCHAR(60) NOT NULL,
  verdict  VARCHAR(10) NOT NULL,
  why      TEXT,
  source   VARCHAR(80) NOT NULL,
  PRIMARY KEY (grp, concept, source)
);
-- Группы и члены — вывод кода Риты (RitaCross::build), не данные: пересчитываются из рамок, правил и вердиктов.
CREATE TABLE IF NOT EXISTS rita_cross_group (
  id      VARCHAR(200) PRIMARY KEY,
  kind    VARCHAR(20) NOT NULL,
  rule    VARCHAR(30) NOT NULL,
  head    VARCHAR(60) NOT NULL DEFAULT '',
  core    VARCHAR(200) NOT NULL DEFAULT '',
  size    INTEGER NOT NULL,
  layers  INTEGER NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_cross_member (
  grp     VARCHAR(200) NOT NULL,
  concept VARCHAR(60) NOT NULL,
  code    VARCHAR(255) NOT NULL,
  layer   VARCHAR(60) NOT NULL,
  status  VARCHAR(12) NOT NULL,
  why     TEXT,
  PRIMARY KEY (grp, concept)
);

-- Журнал шагов исправления (RitaLearnStep, Rita/docs/51-ENTITY-MODEL.md, этапы 8–9): кандидат правки, мера до и после на
-- учебной и отложенной частях, решение. Правки правил предлагает Рита (proposed), применяет руководитель (applied).
CREATE TABLE IF NOT EXISTS rita_learn_step (
  id      INTEGER PRIMARY KEY AUTOINCREMENT,
  at      VARCHAR(20) NOT NULL,
  area    VARCHAR(30) NOT NULL,      -- cross.rule | relation | …
  target  VARCHAR(60) NOT NULL,      -- что правится: id правила, адрес строки
  patch   TEXT NOT NULL,             -- правка (JSON): для правила — поля roles, differ, min_layers
  before  TEXT NOT NULL,             -- мера до: {train: {fp, fn}, holdout: {fp, fn}}
  after   TEXT NOT NULL,
  status  VARCHAR(12) NOT NULL,      -- proposed | applied | rejected | no_gain
  why     TEXT NOT NULL
);
DELETE FROM rita_order WHERE tbl = 'learn.step' AND version = 1;
INSERT INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('learn.step', 1, 1, 'holdout_mod', '3', 'каждая третья пара (по хешу) — отложенная: на ней правка проверяется, а не выбирается'),
  ('learn.step', 1, 2, 'max_patches', '200', 'вариантов правки за шаг не больше');
