-- Специализированные понятия проектирования и изготовления металлоконструкций.
-- Метка строк — source = 'world:steelwork/160'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: СП 16.13330.2017 «Стальные конструкции»; ГОСТ 21.502-2016; учебник «Металлические конструкции».

DELETE FROM rita_concept WHERE source = 'world:steelwork/160';
DELETE FROM rita_relation WHERE source = 'world:steelwork/160';
DELETE FROM rita_essence WHERE source = 'world:steelwork/160';
DELETE FROM rita_domain_member WHERE source = 'world:steelwork/160';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:steel_portal_frame', 'object', 'рама', 'стальной портальный', '', 'f', 'kb', 'world:steelwork/160', 'kb', NULL),
  ('obj:steel_roof_truss', 'object', 'ферма', 'стальной кровельный', '', 'f', 'kb', 'world:steelwork/160', 'kb', NULL),
  ('obj:steel_joist', 'object', 'балка', 'стальной', 'перекрытие:gen_sg', 'f', 'kb', 'world:steelwork/160', 'kb', NULL),
  ('obj:steel_bracket', 'object', 'кронштейн', 'металлический', '', 'm', 'kb', 'world:steelwork/160', 'kb', NULL),
  ('obj:steel_web_plate', 'object', 'стенка', 'стальной', '', 'f', 'kb', 'world:steelwork/160', 'kb', NULL),
  ('obj:steel_base_assembly', 'object', 'узел', 'опорный', '', 'm', 'kb', 'world:steelwork/160', 'kb', NULL),
  ('obj:steel_splice', 'object', 'стык', 'монтажный', '', 'm', 'kb', 'world:steelwork/160', 'kb', NULL),
  ('obj:steel_anchor_plate', 'object', 'плита', 'анкерный', '', 'f', 'kb', 'world:steelwork/160', 'kb', NULL),
  ('obj:steel_fireproofing', 'object', 'покрытие', 'огнезащитный', '', 'n', 'kb', 'world:steelwork/160', 'kb', NULL),
  ('obj:steel_mesh', 'object', 'сетка', 'стальной', '', 'f', 'kb', 'world:steelwork/160', 'kb', NULL),
  ('obj:steel_lattice', 'object', 'решётка', 'стержневой', '', 'f', 'kb', 'world:steelwork/160', 'kb', NULL),
  ('obj:steel_fabrication_drawing', 'object', 'чертёж', 'деталировочный', '', 'm', 'kb', 'world:steelwork/160', 'kb', NULL),
  ('obj:steel_marking', 'object', 'маркировка', 'монтажный', '', 'f', 'kb', 'world:steelwork/160', 'kb', NULL),
  ('obj:steel_quality_control', 'object', 'контроль', '', 'качество:gen_sg', 'm', 'kb', 'world:steelwork/160', 'kb', NULL),
  ('obj:steel_erection_joint', 'object', 'соединение', 'монтажный', '', 'n', 'kb', 'world:steelwork/160', 'kb', NULL),
  ('obj:steel_hinged_support', 'object', 'опора', 'шарнирный стальной', '', 'f', 'kb', 'world:steelwork/160', 'kb', NULL),
  ('obj:steel_transport_unit', 'object', 'единица', 'транспортный', '', 'f', 'kb', 'world:steelwork/160', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:steel_portal_frame', 'is_a', 'obj:construction', NULL, 1, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_roof_truss', 'is_a', 'obj:construction', NULL, 1, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_joist', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_bracket', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_web_plate', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_base_assembly', 'is_a', 'obj:construction', NULL, 1, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_splice', 'is_a', 'obj:joint', NULL, 1, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_anchor_plate', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_fireproofing', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_mesh', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_lattice', 'is_a', 'obj:construction', NULL, 1, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_fabrication_drawing', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_marking', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_quality_control', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_erection_joint', 'is_a', 'obj:joint', NULL, 1, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_hinged_support', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_transport_unit', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_portal_frame', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_roof_truss', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_joist', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_bracket', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_web_plate', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_anchor_plate', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_mesh', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_lattice', 'has_part', 'obj:steel_bracket', NULL, 1, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_base_assembly', 'has_part', 'obj:steel_anchor_plate', NULL, 1, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_base_assembly', 'has_part', 'obj:anchor_bolt', NULL, 2, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_portal_frame', 'has_part', 'obj:steel_column', NULL, 1, 'kb', 'world:steelwork/160', 'kb'),
  ('obj:steel_portal_frame', 'has_part', 'obj:steel_joist', NULL, 2, 'kb', 'world:steelwork/160', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:steel_portal_frame', 1, 'essential', 'is_a', 'obj:construction', 'стальная портальная рама — каркас с жёсткими рамными узлами, воспринимающий вертикальные и горизонтальные нагрузки', 'world:steelwork/160'),
  ('obj:steel_roof_truss', 1, 'essential', 'is_a', 'obj:construction', 'стальная кровельная ферма — решётчатая конструкция, поддерживающая покрытие здания и передающая нагрузку на опоры', 'world:steelwork/160'),
  ('obj:steel_joist', 1, 'essential', 'is_a', 'obj:part', 'стальная балка перекрытия — горизонтальный элемент, передающий нагрузку от перекрытия на опоры', 'world:steelwork/160'),
  ('obj:steel_bracket', 1, 'essential', 'is_a', 'obj:part', 'металлический кронштейн — консольная деталь, поддерживающая прикреплённый элемент', 'world:steelwork/160'),
  ('obj:steel_web_plate', 1, 'essential', 'is_a', 'obj:part', 'стальная стенка — плоская часть составного профиля между его полками', 'world:steelwork/160'),
  ('obj:steel_base_assembly', 1, 'essential', 'is_a', 'obj:construction', 'опорный узел — соединение нижней части конструкции с основанием через опорные детали', 'world:steelwork/160'),
  ('obj:steel_splice', 1, 'essential', 'is_a', 'obj:joint', 'монтажный стык — соединение частей конструкции, выполняемое при её сборке на месте', 'world:steelwork/160'),
  ('obj:steel_anchor_plate', 1, 'essential', 'is_a', 'obj:part', 'анкерная плита — стальная деталь, распределяющая усилия от анкеров в соединении с основанием', 'world:steelwork/160'),
  ('obj:steel_fireproofing', 1, 'essential', 'is_a', 'obj:material', 'огнезащитное покрытие — покрытие или облицовка, замедляющая нагрев стального элемента при пожаре', 'world:steelwork/160'),
  ('obj:steel_mesh', 1, 'essential', 'is_a', 'obj:part', 'стальная сетка — изделие из пересекающихся стальных проволок или стержней', 'world:steelwork/160'),
  ('obj:steel_lattice', 1, 'essential', 'is_a', 'obj:construction', 'стержневая решётка — система пересекающихся стержней, образующая плоскую или пространственную конструкцию', 'world:steelwork/160'),
  ('obj:steel_fabrication_drawing', 1, 'essential', 'is_a', 'obj:document', 'деталировочный чертёж — документ с формой, размерами и указаниями для изготовления элемента конструкции', 'world:steelwork/160'),
  ('obj:steel_marking', 1, 'essential', 'is_a', 'obj:process', 'монтажная маркировка — нанесение обозначений, помогающих установить элемент в проектное положение', 'world:steelwork/160'),
  ('obj:steel_quality_control', 1, 'essential', 'is_a', 'obj:process', 'контроль качества — проверка материалов, изготовления и монтажа на соответствие проекту и требованиям стандартов', 'world:steelwork/160'),
  ('obj:steel_erection_joint', 1, 'essential', 'is_a', 'obj:joint', 'монтажное соединение — соединение элементов, выполняемое при сборке металлоконструкции на строительной площадке', 'world:steelwork/160'),
  ('obj:steel_hinged_support', 1, 'essential', 'is_a', 'obj:part', 'шарнирная стальная опора — опорная деталь, передающая силы и допускающая поворот элемента', 'world:steelwork/160'),
  ('obj:steel_transport_unit', 1, 'essential', 'is_a', 'obj:part', 'транспортная единица — укрупнённая часть металлоконструкции, подготовленная для перевозки и последующего монтажа', 'world:steelwork/160'),
  ('obj:steel_roof_truss', 2, 'fact', 'fact', '', 'Кровельную ферму собирают из стержней и узлов, чтобы перекрыть пролёт с небольшой массой.', 'world:steelwork/160'),
  ('obj:steel_fabrication_drawing', 2, 'fact', 'fact', '', 'Деталировочный чертёж используют как основу для изготовления и контроля элемента.', 'world:steelwork/160'),
  ('obj:steel_quality_control', 2, 'fact', 'fact', '', 'Контроль качества включает проверку размеров, соединений и состояния защитных покрытий.', 'world:steelwork/160');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.steelwork', 'obj:steel_portal_frame', 'world:steelwork/160'),
  ('dom:technology.steelwork', 'obj:steel_roof_truss', 'world:steelwork/160'),
  ('dom:technology.steelwork', 'obj:steel_joist', 'world:steelwork/160'),
  ('dom:technology.steelwork', 'obj:steel_bracket', 'world:steelwork/160'),
  ('dom:technology.steelwork', 'obj:steel_web_plate', 'world:steelwork/160'),
  ('dom:technology.steelwork', 'obj:steel_base_assembly', 'world:steelwork/160'),
  ('dom:technology.steelwork', 'obj:steel_splice', 'world:steelwork/160'),
  ('dom:technology.steelwork', 'obj:steel_anchor_plate', 'world:steelwork/160'),
  ('dom:technology.steelwork', 'obj:steel_fireproofing', 'world:steelwork/160'),
  ('dom:technology.steelwork', 'obj:steel_mesh', 'world:steelwork/160'),
  ('dom:technology.steelwork', 'obj:steel_lattice', 'world:steelwork/160'),
  ('dom:technology.steelwork', 'obj:steel_fabrication_drawing', 'world:steelwork/160'),
  ('dom:technology.steelwork', 'obj:steel_marking', 'world:steelwork/160'),
  ('dom:technology.steelwork', 'obj:steel_quality_control', 'world:steelwork/160'),
  ('dom:technology.steelwork', 'obj:steel_erection_joint', 'world:steelwork/160'),
  ('dom:technology.steelwork', 'obj:steel_hinged_support', 'world:steelwork/160'),
  ('dom:technology.steelwork', 'obj:steel_transport_unit', 'world:steelwork/160');
