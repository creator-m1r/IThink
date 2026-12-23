-- Материаловедение: кристаллическое строение, механические свойства и базовые процессы обработки.
-- Метка строк — source = 'world:materials/110'. Источники: Большая российская энциклопедия, статьи
-- «Кристаллическая решётка», «Дислокация», «Пластичность», «Ковка», «Сварка», «Цемент» и «Графен»;
-- ГОСТ 1497-84 «Металлы. Методы испытаний на растяжение»; учебник материаловедения для технических вузов.

DELETE FROM rita_concept WHERE source = 'world:materials/110';
DELETE FROM rita_relation WHERE source = 'world:materials/110';
DELETE FROM rita_essence WHERE source = 'world:materials/110';
DELETE FROM rita_domain_member WHERE source = 'world:materials/110';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:crystal_lattice', 'object', 'решётка', 'кристаллический', '', 'f', 'kb', 'world:materials/110', 'kb', NULL),
  ('obj:material_dislocation', 'object', 'дислокация', '', '', 'f', 'kb', 'world:materials/110', 'kb', NULL),
  ('obj:material_grain', 'object', 'зерно', '', 'материал:gen_sg', 'n', 'kb', 'world:materials/110', 'kb', NULL),
  ('obj:ductility', 'object', 'пластичность', '', '', 'f', 'kb', 'world:materials/110', 'kb', NULL),
  ('obj:yield_limit', 'object', 'предел', '', 'текучесть:gen_sg', 'm', 'kb', 'world:materials/110', 'kb', NULL),
  ('obj:tensile_limit', 'object', 'предел', 'временный', 'прочность:gen_sg', 'm', 'kb', 'world:materials/110', 'kb', NULL),
  ('obj:compression_limit', 'object', 'прочность', '', 'при сжатие:prep_sg', 'f', 'kb', 'world:materials/110', 'kb', NULL),
  ('obj:material_crack', 'object', 'трещина', '', 'материал:gen_sg', 'f', 'kb', 'world:materials/110', 'kb', NULL),
  ('obj:material_deformation', 'object', 'деформация', '', 'материал:gen_sg', 'f', 'kb', 'world:materials/110', 'kb', NULL),
  ('obj:normalizing', 'object', 'нормализация', '', '', 'f', 'kb', 'world:materials/110', 'kb', NULL),
  ('obj:forging_process', 'object', 'ковка', '', '', 'f', 'kb', 'world:materials/110', 'kb', NULL),
  ('obj:welding_process', 'object', 'сварка', '', '', 'f', 'kb', 'world:materials/110', 'kb', NULL),
  ('obj:cement', 'object', 'цемент', '', '', 'm', 'kb', 'world:materials/110', 'kb', NULL),
  ('obj:graphite', 'object', 'графит', '', '', 'm', 'kb', 'world:materials/110', 'kb', NULL),
  ('obj:thermoset', 'object', 'пластмасса', 'термореактивный', '', 'f', 'kb', 'world:materials/110', 'kb', NULL),
  ('obj:thermoplastic', 'object', 'пластмасса', 'термопластичный', '', 'f', 'kb', 'world:materials/110', 'kb', NULL),
  ('obj:recrystallization', 'object', 'рекристаллизация', '', '', 'f', 'kb', 'world:materials/110', 'kb', NULL),
  ('obj:laminate', 'object', 'композит', 'слоистый', '', 'm', 'kb', 'world:materials/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:crystal_lattice', 'is_a', 'obj:crystal', NULL, 1, 'kb', 'world:materials/110', 'kb'),
  ('obj:material_dislocation', 'is_a', 'obj:material_defect', NULL, 1, 'kb', 'world:materials/110', 'kb'),
  ('obj:material_grain', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:materials/110', 'kb'),
  ('obj:ductility', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:materials/110', 'kb'),
  ('obj:yield_limit', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:materials/110', 'kb'),
  ('obj:tensile_limit', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:materials/110', 'kb'),
  ('obj:compression_limit', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:materials/110', 'kb'),
  ('obj:material_crack', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:materials/110', 'kb'),
  ('obj:material_deformation', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:materials/110', 'kb'),
  ('obj:normalizing', 'is_a', 'obj:heat_treatment', NULL, 1, 'kb', 'world:materials/110', 'kb'),
  ('obj:forging_process', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:materials/110', 'kb'),
  ('obj:welding_process', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:materials/110', 'kb'),
  ('obj:cement', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:materials/110', 'kb'),
  ('obj:graphite', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:materials/110', 'kb'),
  ('obj:thermoset', 'is_a', 'obj:plastic', NULL, 1, 'kb', 'world:materials/110', 'kb'),
  ('obj:thermoplastic', 'is_a', 'obj:plastic', NULL, 1, 'kb', 'world:materials/110', 'kb'),
  ('obj:recrystallization', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:materials/110', 'kb'),
  ('obj:laminate', 'is_a', 'obj:composite', NULL, 1, 'kb', 'world:materials/110', 'kb'),
  ('obj:material_structure', 'has_part', 'obj:material_grain', NULL, 4, 'kb', 'world:materials/110', 'kb'),
  ('obj:material_grain', 'has_part', 'obj:crystal_lattice', NULL, 1, 'kb', 'world:materials/110', 'kb'),
  ('obj:material_crack', 'part_of', 'obj:material_deformation', NULL, 1, 'kb', 'world:materials/110', 'kb'),
  ('obj:thermoset', 'is_a', 'obj:material', NULL, 2, 'kb', 'world:materials/110', 'kb'),
  ('obj:thermoplastic', 'is_a', 'obj:material', NULL, 2, 'kb', 'world:materials/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:crystal_lattice', 1, 'essential', 'is_a', 'obj:crystal', 'кристаллическая решётка — упорядоченное расположение частиц в кристалле', 'world:materials/110'),
  ('obj:crystal_lattice', 2, 'fact', 'fact', '', 'Повторяющийся элемент решётки называют элементарной ячейкой.', 'world:materials/110'),
  ('obj:material_dislocation', 1, 'essential', 'is_a', 'obj:material_defect', 'дислокация — линейный дефект кристаллической решётки', 'world:materials/110'),
  ('obj:material_dislocation', 2, 'fact', 'fact', '', 'Движение дислокаций связано с пластической деформацией металлов.', 'world:materials/110'),
  ('obj:material_grain', 1, 'essential', 'is_a', 'obj:part', 'зерно материала — отдельный кристаллический участок поликристаллического материала', 'world:materials/110'),
  ('obj:material_grain', 2, 'fact', 'fact', '', 'Соседние зёрна имеют разные направления кристаллической решётки.', 'world:materials/110'),
  ('obj:ductility', 1, 'essential', 'is_a', 'prop:property', 'пластичность — способность материала получать остаточную деформацию без разрушения', 'world:materials/110'),
  ('obj:ductility', 2, 'fact', 'fact', '', 'Пластичные материалы перед разрушением обычно заметно деформируются.', 'world:materials/110'),
  ('obj:yield_limit', 1, 'essential', 'is_a', 'obj:physical_quantity', 'предел текучести — напряжение, при котором начинается заметная пластическая деформация материала', 'world:materials/110'),
  ('obj:tensile_limit', 1, 'essential', 'is_a', 'obj:physical_quantity', 'временный предел прочности — наибольшее условное напряжение при испытании материала на растяжение', 'world:materials/110'),
  ('obj:compression_limit', 1, 'essential', 'is_a', 'obj:physical_quantity', 'прочность при сжатии — способность материала сопротивляться разрушению при сжимающей нагрузке', 'world:materials/110'),
  ('obj:material_crack', 1, 'essential', 'is_a', 'obj:feature', 'трещина материала — узкое нарушение сплошности материала с острыми берегами', 'world:materials/110'),
  ('obj:material_crack', 2, 'fact', 'fact', '', 'Трещина может распространяться при повторной нагрузке и привести к разрушению детали.', 'world:materials/110'),
  ('obj:material_deformation', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'деформация материала — изменение формы или размеров материала под действием нагрузки или температуры', 'world:materials/110'),
  ('obj:normalizing', 1, 'essential', 'is_a', 'obj:heat_treatment', 'нормализация — термическая обработка стали нагревом до аустенитного состояния и охлаждением на воздухе', 'world:materials/110'),
  ('obj:forging_process', 1, 'essential', 'is_a', 'obj:activity', 'ковка — обработка металла давлением ударами или нажатием инструмента', 'world:materials/110'),
  ('obj:welding_process', 1, 'essential', 'is_a', 'obj:activity', 'сварка — получение неразъёмного соединения деталей местным нагревом, давлением или их сочетанием', 'world:materials/110'),
  ('obj:cement', 1, 'essential', 'is_a', 'obj:material', 'цемент — порошкообразное вяжущее вещество, которое при смешивании с водой твердеет', 'world:materials/110'),
  ('obj:cement', 2, 'fact', 'fact', '', 'Цемент связывает заполнители при изготовлении бетона.', 'world:materials/110'),
  ('obj:graphite', 1, 'essential', 'is_a', 'obj:material', 'графит — углеродный материал со слоистой кристаллической структурой', 'world:materials/110'),
  ('obj:thermoset', 1, 'essential', 'is_a', 'obj:plastic', 'термореактивная пластмасса — пластмасса, которая после отверждения не размягчается при повторном нагреве', 'world:materials/110'),
  ('obj:thermoplastic', 1, 'essential', 'is_a', 'obj:plastic', 'термопластичная пластмасса — пластмасса, которая размягчается при нагреве и твердеет при охлаждении', 'world:materials/110'),
  ('obj:recrystallization', 1, 'essential', 'is_a', 'obj:activity', 'рекристаллизация — образование новых зёрен при нагреве деформированного кристаллического материала', 'world:materials/110'),
  ('obj:laminate', 1, 'essential', 'is_a', 'obj:composite', 'слоистый композит — композит из нескольких прочно соединённых слоёв материала', 'world:materials/110'),
  ('obj:laminate', 2, 'fact', 'fact', '', 'Направление слоёв и свойства их соединения влияют на прочность слоистого композита.', 'world:materials/110');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.materials', 'obj:crystal_lattice', 'world:materials/110'),
  ('dom:technology.materials', 'obj:material_dislocation', 'world:materials/110'),
  ('dom:technology.materials', 'obj:material_grain', 'world:materials/110'),
  ('dom:technology.materials', 'obj:ductility', 'world:materials/110'),
  ('dom:technology.materials', 'obj:yield_limit', 'world:materials/110'),
  ('dom:technology.materials', 'obj:tensile_limit', 'world:materials/110'),
  ('dom:technology.materials', 'obj:compression_limit', 'world:materials/110'),
  ('dom:technology.materials', 'obj:material_crack', 'world:materials/110'),
  ('dom:technology.materials', 'obj:material_deformation', 'world:materials/110'),
  ('dom:technology.materials', 'obj:normalizing', 'world:materials/110'),
  ('dom:technology.materials', 'obj:forging_process', 'world:materials/110'),
  ('dom:technology.materials', 'obj:welding_process', 'world:materials/110'),
  ('dom:technology.materials', 'obj:cement', 'world:materials/110'),
  ('dom:technology.materials', 'obj:graphite', 'world:materials/110'),
  ('dom:technology.materials', 'obj:thermoset', 'world:materials/110'),
  ('dom:technology.materials', 'obj:thermoplastic', 'world:materials/110'),
  ('dom:technology.materials', 'obj:recrystallization', 'world:materials/110'),
  ('dom:technology.materials', 'obj:laminate', 'world:materials/110');
