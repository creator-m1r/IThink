-- Строительство и архитектура, задача 1: новые понятия об архитектурном проектировании,
-- конструктивных элементах и инженерной защите здания. Метка строк — source = 'world:construction/310'.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Архитектура», «Фасад», «Кровля»,
-- «Лестничная клетка», «Деформационный шов», «Дренаж»; СП 17.13330.2017 и СП 60.13330.2020.

DELETE FROM rita_concept WHERE source = 'world:construction/310';
DELETE FROM rita_relation WHERE source = 'world:construction/310';
DELETE FROM rita_essence WHERE source = 'world:construction/310';
DELETE FROM rita_domain_member WHERE source = 'world:construction/310';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:architectural_design', 'object', 'проектирование', 'архитектурный', '', 'n', 'kb', 'world:construction/310', 'kb', NULL),
  ('obj:facade_building', 'object', 'фасад', '', 'здание:gen_sg', 'm', 'kb', 'world:construction/310', 'kb', NULL),
  ('obj:roofing', 'object', 'кровля', '', '', 'f', 'kb', 'world:construction/310', 'kb', NULL),
  ('obj:building_beam', 'object', 'балка', 'строительный', '', 'f', 'kb', 'world:construction/310', 'kb', NULL),
  ('obj:stairwell', 'object', 'клетка', 'лестничный', '', 'f', 'kb', 'world:construction/310', 'kb', NULL),
  ('obj:window_opening', 'object', 'проём', 'оконный', '', 'm', 'kb', 'world:construction/310', 'kb', NULL),
  ('obj:door_opening', 'object', 'проём', 'дверной', '', 'm', 'kb', 'world:construction/310', 'kb', NULL),
  ('obj:construction_site', 'object', 'площадка', 'строительный', '', 'f', 'kb', 'world:construction/310', 'kb', NULL),
  ('obj:retaining_wall', 'object', 'стена', 'подпорный', '', 'f', 'kb', 'world:construction/310', 'kb', NULL),
  ('obj:curtain_wall', 'object', 'стена', 'навесной', '', 'f', 'kb', 'world:construction/310', 'kb', NULL),
  ('obj:expansion_joint', 'object', 'шов', 'деформационный', '', 'm', 'kb', 'world:construction/310', 'kb', NULL),
  ('obj:drainage_system', 'object', 'система', 'дренажный', '', 'f', 'kb', 'world:construction/310', 'kb', NULL),
  ('obj:fire_escape', 'object', 'лестница', 'пожарный', '', 'f', 'kb', 'world:construction/310', 'kb', NULL),
  ('obj:architectural_style', 'object', 'стиль', 'архитектурный', '', 'm', 'kb', 'world:construction/310', 'kb', NULL),
  ('obj:building_regulation', 'object', 'норма', 'строительный', '', 'f', 'kb', 'world:construction/310', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:architectural_design', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:construction/310', 'kb'),
  ('obj:facade_building', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/310', 'kb'),
  ('obj:roofing', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/310', 'kb'),
  ('obj:building_beam', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/310', 'kb'),
  ('obj:stairwell', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/310', 'kb'),
  ('obj:window_opening', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/310', 'kb'),
  ('obj:door_opening', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/310', 'kb'),
  ('obj:construction_site', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:construction/310', 'kb'),
  ('obj:retaining_wall', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/310', 'kb'),
  ('obj:curtain_wall', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/310', 'kb'),
  ('obj:expansion_joint', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/310', 'kb'),
  ('obj:drainage_system', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:construction/310', 'kb'),
  ('obj:fire_escape', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/310', 'kb'),
  ('obj:architectural_style', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:construction/310', 'kb'),
  ('obj:building_regulation', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:construction/310', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:architectural_design', 1, 'essential', 'is_a', 'obj:activity', 'архитектурное проектирование — деятельность по созданию замысла, пространственной схемы и документов будущего здания', 'world:construction/310'),
  ('obj:facade_building', 1, 'essential', 'is_a', 'obj:building_part', 'фасад здания — наружная сторона здания, по которой судят о его облике и расположении проёмов', 'world:construction/310'),
  ('obj:roofing', 1, 'essential', 'is_a', 'obj:building_part', 'кровля — верхняя часть покрытия здания, защищающая его от атмосферных осадков', 'world:construction/310'),
  ('obj:building_beam', 1, 'essential', 'is_a', 'obj:building_part', 'строительная балка — горизонтальный несущий элемент, передающий нагрузку на опоры', 'world:construction/310'),
  ('obj:stairwell', 1, 'essential', 'is_a', 'obj:building_part', 'лестничная клетка — пространство здания, в котором размещена лестница и её площадки', 'world:construction/310'),
  ('obj:window_opening', 1, 'essential', 'is_a', 'obj:building_part', 'оконный проём — отверстие в стене для установки окна и проникновения света', 'world:construction/310'),
  ('obj:door_opening', 1, 'essential', 'is_a', 'obj:building_part', 'дверной проём — отверстие в стене для прохода людей и установки двери', 'world:construction/310'),
  ('obj:construction_site', 1, 'essential', 'is_a', 'obj:place', 'строительная площадка — участок земли, на котором размещают строящееся здание, материалы и технику', 'world:construction/310'),
  ('obj:retaining_wall', 1, 'essential', 'is_a', 'obj:building_part', 'подпорная стена — конструкция, удерживающая грунт от осыпания или сдвига', 'world:construction/310'),
  ('obj:curtain_wall', 1, 'essential', 'is_a', 'obj:building_part', 'навесная стена — наружная ограждающая конструкция, передающая нагрузку на каркас здания', 'world:construction/310'),
  ('obj:expansion_joint', 1, 'essential', 'is_a', 'obj:building_part', 'деформационный шов — предусмотренный промежуток в конструкции, который уменьшает передачу деформаций между её частями', 'world:construction/310'),
  ('obj:drainage_system', 1, 'essential', 'is_a', 'obj:artifact', 'дренажная система — совокупность устройств для отвода воды из грунта или от здания', 'world:construction/310'),
  ('obj:fire_escape', 1, 'essential', 'is_a', 'obj:building_part', 'пожарная лестница — лестница, предназначенная для эвакуации и доступа при пожаре', 'world:construction/310'),
  ('obj:architectural_style', 1, 'essential', 'is_a', 'obj:notion', 'архитектурный стиль — совокупность характерных признаков формы, конструкции и оформления зданий определённого времени или направления', 'world:construction/310'),
  ('obj:building_regulation', 1, 'essential', 'is_a', 'obj:notion', 'строительная норма — установленное правило, задающее требования к проектированию, строительству или безопасности зданий', 'world:construction/310'),
  ('obj:architectural_design', 2, 'fact', 'fact', '', 'Архитектурное проектирование учитывает назначение здания, условия участка и требования безопасности.', 'world:construction/310'),
  ('obj:facade_building', 2, 'fact', 'fact', '', 'Фасад может быть главным, боковым или дворовым в зависимости от стороны здания.', 'world:construction/310'),
  ('obj:roofing', 2, 'fact', 'fact', '', 'Кровлю выполняют из материалов, устойчивых к воде, снегу, ветру и перепадам температуры.', 'world:construction/310'),
  ('obj:building_beam', 2, 'fact', 'fact', '', 'Балка работает главным образом на изгиб и опирается на стены, колонны или другие опоры.', 'world:construction/310'),
  ('obj:stairwell', 2, 'fact', 'fact', '', 'Лестничная клетка соединяет этажи и обычно отделяется от помещений стенами и дверями.', 'world:construction/310'),
  ('obj:window_opening', 2, 'fact', 'fact', '', 'Размер оконного проёма задают в проекте с учётом стены, рамы и перемычки.', 'world:construction/310'),
  ('obj:door_opening', 2, 'fact', 'fact', '', 'Дверной проём перекрывают перемычкой, которая передаёт нагрузку от расположенной выше стены.', 'world:construction/310'),
  ('obj:construction_site', 2, 'fact', 'fact', '', 'На строительной площадке выделяют зоны для работ, складирования материалов и движения техники.', 'world:construction/310'),
  ('obj:retaining_wall', 2, 'fact', 'fact', '', 'Подпорную стену рассчитывают на давление грунта, воды и возможную нагрузку рядом с ней.', 'world:construction/310'),
  ('obj:curtain_wall', 2, 'fact', 'fact', '', 'Навесная стена передаёт собственный вес и действие ветра на каркас здания.', 'world:construction/310'),
  ('obj:expansion_joint', 2, 'fact', 'fact', '', 'Деформационный шов разделяет части здания, которые могут по-разному оседать или расширяться.', 'world:construction/310'),
  ('obj:drainage_system', 2, 'fact', 'fact', '', 'Дренажная система снижает увлажнение грунта около фундамента и отводит воду в безопасное место.', 'world:construction/310'),
  ('obj:fire_escape', 2, 'fact', 'fact', '', 'Пожарная лестница должна оставаться доступной для людей и соответствовать требованиям пожарной безопасности.', 'world:construction/310'),
  ('obj:architectural_style', 2, 'fact', 'fact', '', 'Архитектурный стиль проявляется в характерных пропорциях, формах, материалах и декоративных элементах зданий.', 'world:construction/310'),
  ('obj:building_regulation', 2, 'fact', 'fact', '', 'Строительные нормы устанавливают требования к надёжности, безопасности и пригодности зданий.', 'world:construction/310');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:architectural_design', 'world:construction/310'),
  ('dom:technology.construction', 'obj:facade_building', 'world:construction/310'),
  ('dom:technology.construction', 'obj:roofing', 'world:construction/310'),
  ('dom:technology.construction', 'obj:building_beam', 'world:construction/310'),
  ('dom:technology.construction', 'obj:stairwell', 'world:construction/310'),
  ('dom:technology.construction', 'obj:window_opening', 'world:construction/310'),
  ('dom:technology.construction', 'obj:door_opening', 'world:construction/310'),
  ('dom:technology.construction', 'obj:construction_site', 'world:construction/310'),
  ('dom:technology.construction', 'obj:retaining_wall', 'world:construction/310'),
  ('dom:technology.construction', 'obj:curtain_wall', 'world:construction/310'),
  ('dom:technology.construction', 'obj:expansion_joint', 'world:construction/310'),
  ('dom:technology.construction', 'obj:drainage_system', 'world:construction/310'),
  ('dom:technology.construction', 'obj:fire_escape', 'world:construction/310'),
  ('dom:technology.construction', 'obj:architectural_style', 'world:construction/310'),
  ('dom:technology.construction', 'obj:building_regulation', 'world:construction/310');
