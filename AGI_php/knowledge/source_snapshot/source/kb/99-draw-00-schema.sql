-- База правил инженерной графики (D-322r, docs/product/DRAWING_RULES.md): всё, что нужно, чтобы по готовой детали получить
-- полный чертёж по ЕСКД и ISO. Наполняют дорожки dg1–dg6, файлы 99-draw-dg<K>-<J>.sql. Память из головы модели: строка
-- считается непроверенной, пока человек не сверил её со стандартом (verified = 1).
CREATE TABLE IF NOT EXISTS rita_draw_rule (
  id        VARCHAR(40) PRIMARY KEY,      -- dg1-1-001
  code      VARCHAR(60) NOT NULL DEFAULT '',  -- имя, по которому спрашивает программа: dimension.first_line_offset (у шага может быть пусто)
  topic     VARCHAR(40) NOT NULL,         -- format, title_block, scale, line, font, hatch, view, section, dimension, tolerance, surface, text, thread, gear, weld, bom, document, auto
  kind      VARCHAR(12) NOT NULL,         -- value: число или значение; rule: что делать при условии; step: шаг алгоритма
  subject   VARCHAR(120) NOT NULL,        -- к чему относится: «формат А3», «размерная линия»
  param     VARCHAR(80) NOT NULL DEFAULT '',  -- что задаётся: «ширина», «отступ от контура»
  value     VARCHAR(80) NOT NULL DEFAULT '',  -- значение; для ряда — через «;»
  unit      VARCHAR(12) NOT NULL DEFAULT '',  -- mm, deg, s (толщина линии в долях S), ratio, h (доля высоты шрифта), пусто
  cond      VARCHAR(200) NOT NULL DEFAULT '', -- машинное условие: format=A3|A4; scale<1:1; orient=landscape (ключи — rita_draw_key)
  action    VARCHAR(300) NOT NULL DEFAULT '', -- своими словами: что сделать
  proc      VARCHAR(40) NOT NULL DEFAULT '',  -- для шагов: имя алгоритма
  step      INTEGER NOT NULL DEFAULT 0,       -- для шагов: порядок
  needs     VARCHAR(300) NOT NULL DEFAULT '', -- для шагов: коды правил через пробел, без которых шаг выполнять нельзя
  system    VARCHAR(8) NOT NULL,          -- ESKD | ISO | BOTH
  standard  VARCHAR(60) NOT NULL,         -- «ГОСТ 2.307-2011», «ISO 129-1»
  clause    VARCHAR(30) NOT NULL DEFAULT '', -- пункт, только если уверен; иначе пусто
  sure      INTEGER NOT NULL DEFAULT 0,   -- 1 — исполнитель уверен в значении; 0 — надо сверить в первую очередь
  verified  INTEGER NOT NULL DEFAULT 0,   -- 1 — сверено человеком с текстом стандарта
  note      VARCHAR(200) NOT NULL DEFAULT ''
);
CREATE INDEX IF NOT EXISTS idx_rita_draw_rule_code ON rita_draw_rule (code);
CREATE INDEX IF NOT EXISTS idx_rita_draw_rule_topic ON rita_draw_rule (topic);

-- Что Рита знает о положении дел: ключи условий. Новый ключ заводит руководитель: программа должна уметь его заполнить.
CREATE TABLE IF NOT EXISTS rita_draw_key (
  key_name VARCHAR(20) PRIMARY KEY,
  sample   VARCHAR(120) NOT NULL,
  note     VARCHAR(160) NOT NULL DEFAULT ''
);
REPLACE INTO rita_draw_key (key_name, sample, note) VALUES
  ('format', 'A0|A1|A2|A3|A4|A5', 'формат листа'),
  ('orient', 'portrait|landscape', 'положение листа'),
  ('scale', '1:2, 2:1', 'масштаб; сравнивается числом'),
  ('doc', 'part|assembly|bom|general', 'вид документа'),
  ('part', 'shaft|plate|housing|bracket|gear|spring|sheet|tube|weldment|fastener', 'вид детали'),
  ('feature', 'hole|thread|groove|chamfer|fillet|keyway|spline|rib|weld|symmetry', 'элемент детали'),
  ('view', 'front|top|left|right|bottom|rear|aux|local|section|cut|detail', 'вид изображения'),
  ('place', 'title_block|dimension|note|table|bom|view_label', 'где стоит надпись'),
  ('size', '120', 'размер элемента или детали, мм'),
  ('count', '3', 'сколько: видов, отверстий, позиций'),
  ('symmetric', 'yes|no', 'симметрична ли деталь'),
  ('angle', '45', 'угол, градусы'),
  ('joint', 'weld|bolt|screw|stud|rivet|pin|key|spline|press|solder|glue', 'тип соединения'),
  ('plane', 'xy|xz|yz|face', 'плоскость эскиза'),
  ('op', 'extrude|revolve|cut|hole|chamfer|fillet|shell|pattern', 'операция построения'),
  ('gearbox', 'cylindrical|bevel|worm|planetary|bevel_cylindrical|wave', 'вид редуктора'),
  ('axes', 'parallel|crossed|coaxial|perpendicular', 'расположение валов'),
  ('ratio', '20', 'передаточное число'),
  ('power', '5.5', 'мощность, кВт'),
  ('rpm', '1500', 'частота вращения, об/мин'),
  ('torque', '300', 'момент, Н·м'),
  ('stages', '2', 'число ступеней'),
  ('material', 'steel_45|steel_40x|ch20|brz|d16', 'материал'),
  -- Ключи базы проектирования оборудования (D-332r): допуски, технологичность, стандартные изделия, безопасность, моделирование.
  ('fit', 'clearance|transition|interference', 'характер посадки'),
  ('it', '7', 'квалитет точности, число'),
  ('process', 'casting|forging|machining|turning|milling|grinding|sheet|welding|molding|printing|assembly', 'способ изготовления'),
  ('batch', 'single|small|serial|mass', 'тип производства'),
  ('load', 'static|shock|alternating|vibration', 'характер нагрузки'),
  ('medium', 'air|water|food|oil|corrosive|outdoor|explosive|clean', 'среда работы'),
  ('equipment', 'conveyor|mixer|oven|tank|vessel|pump|press|frame|hopper|elevator|cylinder|heat_exchanger|dryer|crusher|separator', 'вид оборудования'),
  ('hazard', 'rotating|crushing|cutting|hot|electric|pressure|noise|falling', 'опасность'),
  ('pressure', '1.6', 'давление, МПа'),
  ('temp', '120', 'температура, °C'),
  ('speed', '1.5', 'скорость, м/с'),
  ('mass', '250', 'масса, кг'),
  ('thickness', '4', 'толщина стенки или листа, мм'),
  ('std_part', 'bearing|bolt|nut|washer|screw|stud|key|pin|ring|seal|coupling|motor|chain|belt', 'стандартное изделие'),
  ('stage', 'requirements|concept|calc|model|drawing|check|release', 'стадия работы конструктора');

-- Связи правил в зависимости от контекста: система, а не список. Дорожка dl1, файлы 99-draw-links-dl1-<J>.sql.
--   requires  применяешь from — обязательно применить to
--   overrides при условии from заменяет to
--   conflicts from и to вместе нельзя
CREATE TABLE IF NOT EXISTS rita_rule_link (
  id       VARCHAR(40) PRIMARY KEY,         -- dl1-1-001
  from_code VARCHAR(60) NOT NULL,
  relation VARCHAR(12) NOT NULL,
  to_code  VARCHAR(60) NOT NULL,
  cond     VARCHAR(200) NOT NULL DEFAULT '', -- при каком положении дел связь действует; грамматика как у правил
  why      VARCHAR(200) NOT NULL DEFAULT '',
  standard VARCHAR(60) NOT NULL DEFAULT '',
  sure     INTEGER NOT NULL DEFAULT 0,
  verified INTEGER NOT NULL DEFAULT 0
);
CREATE INDEX IF NOT EXISTS idx_rita_rule_link_from ON rita_rule_link (from_code);

