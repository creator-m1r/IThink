-- Физика: электричество, магнетизм, свет, излучение и строение атома — электрический ток, напряжение, заряд,
-- магнит, магнитное поле, свет, излучение, фотон, электрон, протон, нейтрон, ядро атома; события области.
-- История области — в 40-history.sql. Метка строк — source = 'world:physics/20'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: А. В. Перышкин, «Физика. 8 класс»; И. В. Савельев, «Курс общей физики», том 2; Большая российская энциклопедия.

DELETE FROM rita_concept WHERE source = 'world:physics/20';
DELETE FROM rita_relation WHERE source = 'world:physics/20';
DELETE FROM rita_essence WHERE source = 'world:physics/20';
DELETE FROM rita_domain_member WHERE source = 'world:physics/20';
DELETE FROM rita_event WHERE source = 'world:physics/20';
DELETE FROM rita_causal WHERE source = 'world:physics/20';
DELETE FROM rita_measure WHERE source LIKE 'world:physics/20%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:electric_current', 'object', 'ток', 'электрический', '', 'm', 'kb', 'world:physics/20', 'kb', NULL),
  ('obj:voltage', 'object', 'напряжение', '', '', 'n', 'kb', 'world:physics/20', 'kb', NULL),
  ('obj:electric_charge', 'object', 'заряд', 'электрический', '', 'm', 'kb', 'world:physics/20', 'kb', NULL),
  ('obj:magnet', 'object', 'магнит', '', '', 'm', 'kb', 'world:physics/20', 'kb', NULL),
  ('obj:magnetic_field', 'object', 'поле', 'магнитный', '', 'n', 'kb', 'world:physics/20', 'kb', NULL),
  ('obj:light', 'object', 'свет', '', '', 'm', 'kb', 'world:physics/20', 'kb', NULL),
  ('obj:radiation', 'object', 'излучение', '', '', 'n', 'kb', 'world:physics/20', 'kb', NULL),
  ('obj:photon', 'object', 'фотон', '', '', 'm', 'kb', 'world:physics/20', 'kb', NULL),
  ('obj:electron', 'object', 'электрон', '', '', 'm', 'kb', 'world:physics/20', 'kb', NULL),
  ('obj:proton', 'object', 'протон', '', '', 'm', 'kb', 'world:physics/20', 'kb', NULL),
  ('obj:neutron', 'object', 'нейтрон', '', '', 'm', 'kb', 'world:physics/20', 'kb', NULL),
  ('obj:atomic_nucleus', 'object', 'ядро', '', 'атом:gen_sg', 'n', 'kb', 'world:physics/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:electric_current', 'is_a', 'obj:electricity', NULL, 1, 'kb', 'world:physics/20', 'kb'),
  ('obj:voltage', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:physics/20', 'kb'),
  ('obj:electric_charge', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:physics/20', 'kb'),
  ('obj:magnet', 'is_a', 'obj:matter', NULL, 1, 'kb', 'world:physics/20', 'kb'),
  ('obj:magnetic_field', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:physics/20', 'kb'),
  ('obj:radiation', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:physics/20', 'kb'),
  ('obj:light', 'is_a', 'obj:radiation', NULL, 1, 'kb', 'world:physics/20', 'kb'),
  ('obj:photon', 'is_a', 'obj:particle', NULL, 1, 'kb', 'world:physics/20', 'kb'),
  ('obj:electron', 'is_a', 'obj:particle', NULL, 1, 'kb', 'world:physics/20', 'kb'),
  ('obj:proton', 'is_a', 'obj:particle', NULL, 1, 'kb', 'world:physics/20', 'kb'),
  ('obj:neutron', 'is_a', 'obj:particle', NULL, 1, 'kb', 'world:physics/20', 'kb'),
  ('obj:atomic_nucleus', 'is_a', 'obj:particle', NULL, 1, 'kb', 'world:physics/20', 'kb'),
  ('obj:light', 'has_part', 'obj:photon', NULL, 1, 'kb', 'world:physics/20', 'kb'),
  ('obj:atomic_nucleus', 'part_of', 'obj:atom', NULL, 1, 'kb', 'world:physics/20', 'kb'),
  ('obj:atomic_nucleus', 'has_part', 'obj:proton', NULL, 1, 'kb', 'world:physics/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:electric_current', 1, 'essential', 'has_quality', 'obj:electric_charge', 'электрический ток — упорядоченное движение электрических зарядов', 'world:physics/20'),
  ('obj:electric_current', 2, 'fact', 'fact', '', 'Сила тока измеряется в амперах и равна заряду, проходящему через поперечное сечение проводника за единицу времени.', 'world:physics/20'),
  ('obj:voltage', 1, 'essential', 'has_quality', 'obj:electric_current', 'напряжение — физическая величина, равная работе электрического поля по переносу единичного положительного заряда между двумя точками цепи', 'world:physics/20'),
  ('obj:voltage', 2, 'fact', 'fact', '', 'Напряжение измеряют в вольтах.', 'world:physics/20'),
  ('obj:electric_charge', 1, 'essential', 'has_quality', 'obj:matter', 'электрический заряд — физическая величина, определяющая силу электромагнитного взаимодействия частиц', 'world:physics/20'),
  ('obj:electric_charge', 2, 'fact', 'fact', '', 'Заряд электрона отрицателен, а протона положителен; заряды одного знака отталкиваются, разных — притягиваются.', 'world:physics/20'),
  ('obj:magnet', 1, 'essential', 'has_quality', 'obj:magnetic_field', 'магнит — тело, которое создаёт вокруг себя магнитное поле и притягивает железо и некоторые другие металлы', 'world:physics/20'),
  ('obj:magnet', 2, 'fact', 'fact', '', 'У простого стержневого магнита два полюса, северный и южный; одноимённые полюса отталкиваются, разноимённые притягиваются.', 'world:physics/20'),
  ('obj:magnetic_field', 1, 'essential', 'has_quality', 'obj:electric_charge', 'магнитное поле — особый вид материи, действующий на движущиеся заряды и намагниченные тела', 'world:physics/20'),
  ('obj:magnetic_field', 2, 'fact', 'fact', '', 'Магнитное поле возникает вокруг проводника с электрическим током.', 'world:physics/20'),
  ('obj:light', 1, 'essential', 'has_quality', 'obj:radiation', 'свет — электромагнитное излучение, которое воспринимает глаз человека', 'world:physics/20'),
  ('obj:light', 2, 'fact', 'fact', '', 'Свет в пустоте распространяется со скоростью около трёхсот тысяч километров в секунду и не требует среды.', 'world:physics/20'),
  ('obj:radiation', 1, 'essential', 'has_quality', 'obj:energy', 'излучение — испускание и распространение энергии в виде волн или частиц', 'world:physics/20'),
  ('obj:radiation', 2, 'fact', 'fact', '', 'Солнце испускает излучение, которое нагревает Землю и даёт ей свет.', 'world:physics/20'),
  ('obj:photon', 1, 'essential', 'has_quality', 'obj:radiation', 'фотон — частица электромагнитного излучения, квант света', 'world:physics/20'),
  ('obj:photon', 2, 'fact', 'fact', '', 'Энергия фотона тем больше, чем выше частота излучения.', 'world:physics/20'),
  ('obj:electron', 1, 'essential', 'has_quality', 'obj:electric_charge', 'электрон — элементарная частица с отрицательным электрическим зарядом', 'world:physics/20'),
  ('obj:electron', 2, 'fact', 'fact', '', 'Электроны входят в состав атомов и образуют электронную оболочку вокруг ядра.', 'world:physics/20'),
  ('obj:proton', 1, 'essential', 'has_quality', 'obj:electric_charge', 'протон — составная частица с положительным электрическим зарядом, входящая в состав атомных ядер', 'world:physics/20'),
  ('obj:proton', 2, 'fact', 'fact', '', 'Число протонов в ядре определяет химический элемент.', 'world:physics/20'),
  ('obj:neutron', 1, 'essential', 'has_quality', 'obj:atomic_nucleus', 'нейтрон — составная частица без суммарного электрического заряда, входящая в состав многих атомных ядер', 'world:physics/20'),
  ('obj:neutron', 2, 'fact', 'fact', '', 'Большинство атомных ядер состоят из протонов и нейтронов; ядро обычного водорода содержит один протон и не содержит нейтронов.', 'world:physics/20'),
  ('obj:atomic_nucleus', 1, 'essential', 'has_part', 'obj:proton', 'ядро атома — центральная часть атома, состоящая из протонов и, как правило, нейтронов', 'world:physics/20'),
  ('obj:atomic_nucleus', 2, 'fact', 'fact', '', 'Ядро атома несёт почти всю массу атома и имеет положительный заряд.', 'world:physics/20'),
  ('obj:sound', 3, 'fact', 'fact', '', 'При комнатной температуре звук распространяется в воздухе со скоростью около трёхсот сорока метров в секунду.', 'world:physics/20'),
  ('obj:wave', 3, 'fact', 'fact', '', 'Волны бывают продольными и поперечными; в поперечной волне колебания идут поперёк направления её распространения.', 'world:physics/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics', 'obj:electric_current', 'world:physics/20'),
  ('dom:science.physics', 'obj:voltage', 'world:physics/20'),
  ('dom:science.physics', 'obj:electric_charge', 'world:physics/20'),
  ('dom:science.physics', 'obj:magnet', 'world:physics/20'),
  ('dom:science.physics', 'obj:magnetic_field', 'world:physics/20'),
  ('dom:science.physics', 'obj:light', 'world:physics/20'),
  ('dom:science.physics', 'obj:radiation', 'world:physics/20'),
  ('dom:science.physics', 'obj:photon', 'world:physics/20'),
  ('dom:science.physics', 'obj:electron', 'world:physics/20'),
  ('dom:science.physics', 'obj:proton', 'world:physics/20'),
  ('dom:science.physics', 'obj:neutron', 'world:physics/20'),
  ('dom:science.physics', 'obj:atomic_nucleus', 'world:physics/20');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:current_flows', 'obj:electric_current', 'sg', 'течь', 'по провод:dat_pl', 0, NULL, 'world:physics/20'),
  ('ev:magnetic_field_appears', 'obj:magnetic_field', 'sg', 'возникать/возникнуть', '', 1, NULL, 'world:physics/20'),
  ('ev:light_spreads', 'obj:light', 'sg', 'распространяться', '', 0, NULL, 'world:physics/20'),
  ('ev:radiation_emitted', 'obj:radiation', 'sg', 'возникать/возникнуть', '', 1, NULL, 'world:physics/20');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:current_flows', 'ev:magnetic_field_appears', 1, 'world:physics/20'),
  ('ev:sun_shines', 'ev:light_spreads', 1, 'world:physics/20'),
  ('ev:lamp_shines', 'ev:light_spreads', 2, 'world:physics/20'),
  ('ev:fire_burns', 'ev:radiation_emitted', 1, 'world:physics/20');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:light', 'speed', 'скорость света в вакууме', 299792458, 1, 'м/с', 'точное значение по определению метра', 'kb', 'world:physics/20 — Международная система единиц, определение метра, 1983');
