-- Текстиль и одежда: строение полотна, виды трикотажа, методы соединения и характеристики изделий.
-- Метка строк — source = 'world:textile/120'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники сведений: Большая российская энциклопедия, статьи «Трикотаж», «Нетканые материалы» и «Текстильная отделка»;
-- учебник «Материаловедение швейного производства».

DELETE FROM rita_concept WHERE source = 'world:textile/120';
DELETE FROM rita_relation WHERE source = 'world:textile/120';
DELETE FROM rita_essence WHERE source = 'world:textile/120';
DELETE FROM rita_domain_member WHERE source = 'world:textile/120';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:textile_spindle', 'object', 'веретено', 'текстильный', '', 'n', 'kb', 'world:textile/120', 'kb', NULL),
  ('obj:textile_draft', 'object', 'вытягивание', 'волокнистый', '', 'n', 'kb', 'world:textile/120', 'kb', NULL),
  ('obj:twist_level', 'object', 'крутка', 'текстильный', '', 'f', 'kb', 'world:textile/120', 'kb', NULL),
  ('obj:fabric_structure', 'object', 'строение', 'тканый', '', 'n', 'kb', 'world:textile/120', 'kb', NULL),
  ('obj:rib_knit', 'object', 'переплетение', 'ластичный трикотажный', '', 'n', 'kb', 'world:textile/120', 'kb', NULL),
  ('obj:jersey_knit', 'object', 'полотно', 'трикотажный', '', 'n', 'kb', 'world:textile/120', 'kb', NULL),
  ('obj:interlock_knit', 'object', 'полотно', 'двухластичный трикотажный', '', 'n', 'kb', 'world:textile/120', 'kb', NULL),
  ('obj:needle_punching', 'object', 'прокалывание', 'игольный', '', 'n', 'kb', 'world:textile/120', 'kb', NULL),
  ('obj:bonded_fabric', 'object', 'полотно', 'клеёный нетканый', '', 'n', 'kb', 'world:textile/120', 'kb', NULL),
  ('obj:laminated_textile', 'object', 'материал', 'ламинированный текстильный', '', 'm', 'kb', 'world:textile/120', 'kb', NULL),
  ('obj:moisture_wicking', 'object', 'водоотведение', 'текстильный', '', 'n', 'kb', 'world:textile/120', 'kb', NULL),
  ('obj:thermal_insulation', 'object', 'теплоизоляция', 'текстильный', '', 'f', 'kb', 'world:textile/120', 'kb', NULL),
  ('obj:seam_strength', 'object', 'прочность', 'шовный', '', 'f', 'kb', 'world:textile/120', 'kb', NULL),
  ('obj:tear_resistance', 'object', 'стойкость', 'текстильный', 'к разрыв:dat_sg', 'f', 'kb', 'world:textile/120', 'kb', NULL),
  ('obj:flame_resistance', 'object', 'стойкость', 'текстильный', 'к пламя:dat_sg', 'f', 'kb', 'world:textile/120', 'kb', NULL),
  ('obj:textile_marker', 'object', 'раскладка', 'лекальный', '', 'f', 'kb', 'world:textile/120', 'kb', NULL),
  ('obj:pattern_repeat', 'object', 'раппорт', 'текстильный', '', 'm', 'kb', 'world:textile/120', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:textile_spindle', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:textile_draft', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:twist_level', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:fabric_structure', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:rib_knit', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:jersey_knit', 'is_a', 'obj:fabric', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:interlock_knit', 'is_a', 'obj:fabric', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:needle_punching', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:bonded_fabric', 'is_a', 'obj:fabric', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:laminated_textile', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:moisture_wicking', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:thermal_insulation', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:seam_strength', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:tear_resistance', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:flame_resistance', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:textile_marker', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:pattern_repeat', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:spinning_machine', 'has_part', 'obj:textile_spindle', NULL, 10, 'kb', 'world:textile/120', 'kb'),
  ('obj:textile_spindle', 'part_of', 'obj:spinning_machine', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:jersey_knit', 'made_from', 'obj:yarn', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:interlock_knit', 'made_from', 'obj:yarn', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:bonded_fabric', 'made_from', 'obj:textile_fiber', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:textile_draft', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:needle_punching', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/120', 'kb'),
  ('obj:textile_marker', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:textile/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:textile_spindle', 1, 'essential', 'is_a', 'obj:part', 'текстильное веретено — рабочая часть прядильного устройства, на которой формируется и наматывается нить', 'world:textile/120'),
  ('obj:textile_draft', 1, 'essential', 'is_a', 'obj:activity', 'волокнистое вытягивание — операция уменьшения толщины волокнистого продукта перед его скручиванием', 'world:textile/120'),
  ('obj:twist_level', 1, 'essential', 'is_a', 'obj:feature', 'текстильная крутка — число и направление витков, сообщённых волокнам или нити при скручивании', 'world:textile/120'),
  ('obj:fabric_structure', 1, 'essential', 'is_a', 'obj:feature', 'тканое строение — взаимное расположение нитей, слоёв и переплетений в текстильном полотне', 'world:textile/120'),
  ('obj:rib_knit', 1, 'essential', 'is_a', 'obj:feature', 'ластичное трикотажное переплетение — переплетение с чередованием лицевых и изнаночных петельных столбиков', 'world:textile/120'),
  ('obj:jersey_knit', 1, 'essential', 'is_a', 'obj:fabric', 'трикотажное полотно — кулирное полотно, образованное последовательным изгибанием одной системы нитей в петли', 'world:textile/120'),
  ('obj:interlock_knit', 1, 'essential', 'is_a', 'obj:fabric', 'двухластичное трикотажное полотно — плотное полотно из взаимно связанных лицевых и изнаночных петельных рядов', 'world:textile/120'),
  ('obj:needle_punching', 1, 'essential', 'is_a', 'obj:activity', 'игольное прокалывание — соединение волокон нетканого полотна многократным прокалыванием иглами с зазубринами', 'world:textile/120'),
  ('obj:bonded_fabric', 1, 'essential', 'is_a', 'obj:fabric', 'клеёное нетканое полотно — полотно, в котором волокна соединены связующим веществом', 'world:textile/120'),
  ('obj:laminated_textile', 1, 'essential', 'is_a', 'obj:material', 'ламинированный текстильный материал — материал с текстильной основой и прочно соединённым с ней слоем плёнки или другого материала', 'world:textile/120'),
  ('obj:moisture_wicking', 1, 'essential', 'is_a', 'obj:feature', 'текстильное водоотведение — способность материала переносить влагу от одной поверхности к другой для её испарения', 'world:textile/120'),
  ('obj:thermal_insulation', 1, 'essential', 'is_a', 'obj:feature', 'текстильная теплоизоляция — способность материала уменьшать передачу тепла через слой одежды', 'world:textile/120'),
  ('obj:seam_strength', 1, 'essential', 'is_a', 'obj:feature', 'шовная прочность — способность соединения деталей выдерживать нагрузку без разрушения', 'world:textile/120'),
  ('obj:tear_resistance', 1, 'essential', 'is_a', 'obj:feature', 'текстильная стойкость к разрыву — способность материала сопротивляться распространению разрыва', 'world:textile/120'),
  ('obj:flame_resistance', 1, 'essential', 'is_a', 'obj:feature', 'текстильная стойкость к пламени — способность материала сопротивляться воспламенению и распространению горения', 'world:textile/120'),
  ('obj:textile_marker', 1, 'essential', 'is_a', 'obj:notion', 'лекальная раскладка — размещение лекал на материале перед раскроем для разметки деталей изделия', 'world:textile/120'),
  ('obj:pattern_repeat', 1, 'essential', 'is_a', 'obj:feature', 'текстильный раппорт — повторяющийся участок рисунка или переплетения на полотне', 'world:textile/120'),
  ('obj:textile_spindle', 2, 'fact', 'fact', '', 'Текстильное веретено вращается, чтобы скручивать волокна в нить.', 'world:textile/120'),
  ('obj:twist_level', 2, 'fact', 'fact', '', 'Крутка влияет на прочность, упругость и внешний вид нити.', 'world:textile/120'),
  ('obj:jersey_knit', 2, 'fact', 'fact', '', 'Кулирное трикотажное полотно растягивается благодаря форме петель.', 'world:textile/120'),
  ('obj:interlock_knit', 2, 'fact', 'fact', '', 'Двухластичное трикотажное полотно обычно плотнее одинарного кулирного полотна.', 'world:textile/120'),
  ('obj:needle_punching', 2, 'fact', 'fact', '', 'Игольное прокалывание применяют для изготовления войлочных и фильтрующих нетканых материалов.', 'world:textile/120'),
  ('obj:moisture_wicking', 2, 'fact', 'fact', '', 'Влагоотведение зависит от строения поверхности и способности волокон смачиваться.', 'world:textile/120'),
  ('obj:pattern_repeat', 2, 'fact', 'fact', '', 'Раппорт используют, чтобы рисунок ткани повторялся без заметного смещения.', 'world:textile/120');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.textile', 'obj:textile_spindle', 'world:textile/120'),
  ('dom:technology.textile', 'obj:textile_draft', 'world:textile/120'),
  ('dom:technology.textile', 'obj:twist_level', 'world:textile/120'),
  ('dom:technology.textile', 'obj:fabric_structure', 'world:textile/120'),
  ('dom:technology.textile', 'obj:rib_knit', 'world:textile/120'),
  ('dom:technology.textile', 'obj:jersey_knit', 'world:textile/120'),
  ('dom:technology.textile', 'obj:interlock_knit', 'world:textile/120'),
  ('dom:technology.textile', 'obj:needle_punching', 'world:textile/120'),
  ('dom:technology.textile', 'obj:bonded_fabric', 'world:textile/120'),
  ('dom:technology.textile', 'obj:laminated_textile', 'world:textile/120'),
  ('dom:technology.textile', 'obj:moisture_wicking', 'world:textile/120'),
  ('dom:technology.textile', 'obj:thermal_insulation', 'world:textile/120'),
  ('dom:technology.textile', 'obj:seam_strength', 'world:textile/120'),
  ('dom:technology.textile', 'obj:tear_resistance', 'world:textile/120'),
  ('dom:technology.textile', 'obj:flame_resistance', 'world:textile/120'),
  ('dom:technology.textile', 'obj:textile_marker', 'world:textile/120'),
  ('dom:technology.textile', 'obj:pattern_repeat', 'world:textile/120');
