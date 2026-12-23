-- Материаловедение: структура, свойства и основные процессы обработки материалов.
-- Метка строк — source = 'world:materials/60'. Источники: Большая российская энциклопедия,
-- статьи «Кристалл», «Фаза», «Термическая обработка», «Литьё», «Ковка», «Сварка»;
-- ГОСТ 5639-82 «Стали и сплавы. Методы выявления и определения величины зерна».

DELETE FROM rita_concept WHERE source = 'world:materials/60';
DELETE FROM rita_relation WHERE source = 'world:materials/60';
DELETE FROM rita_essence WHERE source = 'world:materials/60';
DELETE FROM rita_domain_member WHERE source = 'world:materials/60';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:material_structure', 'object', 'структура', '', 'материал:gen_sg', 'f', 'kb', 'world:materials/60', 'kb', NULL),
  ('obj:amorphous_material', 'object', 'материал', 'аморфный', '', 'm', 'kb', 'world:materials/60', 'kb', NULL),
  ('obj:material_phase', 'object', 'фаза', '', 'материал:gen_sg', 'f', 'kb', 'world:materials/60', 'kb', NULL),
  ('obj:crystallite', 'object', 'кристаллит', '', '', 'm', 'kb', 'world:materials/60', 'kb', NULL),
  ('obj:material_defect', 'object', 'дефект', '', 'материал:gen_sg', 'm', 'kb', 'world:materials/60', 'kb', NULL),
  ('obj:porosity', 'object', 'пористость', '', '', 'f', 'kb', 'world:materials/60', 'kb', NULL),
  ('obj:anisotropy', 'object', 'анизотропия', '', '', 'f', 'kb', 'world:materials/60', 'kb', NULL),
  ('obj:heat_treatment', 'object', 'обработка', 'термический', '', 'f', 'kb', 'world:materials/60', 'kb', NULL),
  ('obj:annealing', 'object', 'отжиг', '', '', 'm', 'kb', 'world:materials/60', 'kb', NULL),
  ('obj:quenching', 'object', 'закалка', '', '', 'f', 'kb', 'world:materials/60', 'kb', NULL),
  ('obj:tempering', 'object', 'отпуск', '', '', 'm', 'kb', 'world:materials/60', 'kb', NULL),
  ('obj:microstructure', 'object', 'структура', 'микро', '', 'f', 'kb', 'world:materials/60', 'kb', NULL),
  ('obj:inclusion', 'object', 'включение', '', '', 'n', 'kb', 'world:materials/60', 'kb', NULL),
  ('obj:vacancy', 'object', 'вакансия', '', '', 'f', 'kb', 'world:materials/60', 'kb', NULL),
  ('obj:grain_boundary', 'object', 'граница', '', 'зерно:gen_sg', 'f', 'kb', 'world:materials/60', 'kb', NULL),
  ('obj:solid_solution', 'object', 'раствор', 'твёрдый', '', 'm', 'kb', 'world:materials/60', 'kb', NULL),
  ('obj:diffusion', 'object', 'диффузия', '', '', 'f', 'kb', 'world:materials/60', 'kb', NULL),
  ('obj:plasticity', 'object', 'пластичность', '', '', 'f', 'kb', 'world:materials/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:material_structure', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:materials/60', 'kb'),
  ('obj:amorphous_material', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:materials/60', 'kb'),
  ('obj:material_phase', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:materials/60', 'kb'),
  ('obj:crystallite', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:materials/60', 'kb'),
  ('obj:material_defect', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:materials/60', 'kb'),
  ('obj:porosity', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:materials/60', 'kb'),
  ('obj:anisotropy', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:materials/60', 'kb'),
  ('obj:heat_treatment', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:materials/60', 'kb'),
  ('obj:annealing', 'is_a', 'obj:heat_treatment', NULL, 1, 'kb', 'world:materials/60', 'kb'),
  ('obj:quenching', 'is_a', 'obj:heat_treatment', NULL, 1, 'kb', 'world:materials/60', 'kb'),
  ('obj:tempering', 'is_a', 'obj:heat_treatment', NULL, 1, 'kb', 'world:materials/60', 'kb'),
  ('obj:microstructure', 'is_a', 'obj:material_structure', NULL, 1, 'kb', 'world:materials/60', 'kb'),
  ('obj:inclusion', 'is_a', 'obj:material_defect', NULL, 1, 'kb', 'world:materials/60', 'kb'),
  ('obj:vacancy', 'is_a', 'obj:material_defect', NULL, 1, 'kb', 'world:materials/60', 'kb'),
  ('obj:grain_boundary', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:materials/60', 'kb'),
  ('obj:solid_solution', 'is_a', 'obj:material_phase', NULL, 1, 'kb', 'world:materials/60', 'kb'),
  ('obj:diffusion', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:materials/60', 'kb'),
  ('obj:plasticity', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:materials/60', 'kb'),
  ('obj:material_structure', 'has_part', 'obj:crystallite', NULL, 1, 'kb', 'world:materials/60', 'kb'),
  ('obj:material_structure', 'has_part', 'obj:material_phase', NULL, 2, 'kb', 'world:materials/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:material_structure', 1, 'essential', 'is_a', 'obj:notion', 'Структура материала — строение материала, включающее его части, фазы и их взаимное расположение', 'world:materials/60'),
  ('obj:material_structure', 2, 'fact', 'fact', '', 'Структуру материала изучают на макроскопическом и микроскопическом уровнях.', 'world:materials/60'),
  ('obj:amorphous_material', 1, 'essential', 'is_a', 'obj:material', 'аморфный материал — материал без дальнего периодического порядка в расположении частиц', 'world:materials/60'),
  ('obj:amorphous_material', 2, 'fact', 'fact', '', 'Стекло относится к аморфным материалам.', 'world:materials/60'),
  ('obj:material_phase', 1, 'essential', 'is_a', 'obj:material', 'Фаза материала — однородная часть материала с определённым составом и строением', 'world:materials/60'),
  ('obj:material_phase', 2, 'fact', 'fact', '', 'При изменении температуры или состава число и состав фаз материала могут изменяться.', 'world:materials/60'),
  ('obj:crystallite', 1, 'essential', 'is_a', 'obj:part', 'кристаллит — отдельный кристаллический участок поликристаллического материала', 'world:materials/60'),
  ('obj:crystallite', 2, 'fact', 'fact', '', 'Размер и форма кристаллитов влияют на механические свойства металла.', 'world:materials/60'),
  ('obj:material_defect', 1, 'essential', 'is_a', 'obj:feature', 'Дефект материала — нарушение строения материала, отличающееся от идеального строения', 'world:materials/60'),
  ('obj:material_defect', 2, 'fact', 'fact', '', 'Поры, трещины и включения относятся к дефектам материала.', 'world:materials/60'),
  ('obj:porosity', 1, 'essential', 'is_a', 'prop:property', 'пористость — доля объёма материала, занятая порами', 'world:materials/60'),
  ('obj:porosity', 2, 'fact', 'fact', '', 'Поры могут уменьшать плотность и прочность материала.', 'world:materials/60'),
  ('obj:anisotropy', 1, 'essential', 'is_a', 'prop:property', 'анизотропия — зависимость свойства материала от направления измерения', 'world:materials/60'),
  ('obj:anisotropy', 2, 'fact', 'fact', '', 'Древесина проявляет анизотропию, потому что её свойства вдоль и поперёк волокон различаются.', 'world:materials/60'),
  ('obj:heat_treatment', 1, 'essential', 'is_a', 'obj:activity', 'термическая обработка — изменение свойств материала нагревом, выдержкой и охлаждением', 'world:materials/60'),
  ('obj:annealing', 1, 'essential', 'is_a', 'obj:heat_treatment', 'отжиг — термическая обработка с нагревом и медленным охлаждением для получения более равновесного состояния материала', 'world:materials/60'),
  ('obj:quenching', 1, 'essential', 'is_a', 'obj:heat_treatment', 'закалка — термическая обработка с нагревом и быстрым охлаждением для повышения твёрдости материала', 'world:materials/60'),
  ('obj:tempering', 1, 'essential', 'is_a', 'obj:heat_treatment', 'отпуск — нагрев закалённого материала ниже критической температуры для уменьшения хрупкости', 'world:materials/60'),
  ('obj:microstructure', 1, 'essential', 'is_a', 'obj:material_structure', 'микро структура — структура материала, которую рассматривают с помощью микроскопа', 'world:materials/60'),
  ('obj:inclusion', 1, 'essential', 'is_a', 'obj:material_defect', 'включение — посторонняя частица или участок иной фазы внутри материала', 'world:materials/60'),
  ('obj:vacancy', 1, 'essential', 'is_a', 'obj:material_defect', 'вакансия — точечный дефект кристаллической решётки, в котором отсутствует атом', 'world:materials/60'),
  ('obj:grain_boundary', 1, 'essential', 'is_a', 'obj:part', 'Граница зерна — переходная область между соседними зёрнами в поликристаллическом материале', 'world:materials/60'),
  ('obj:solid_solution', 1, 'essential', 'is_a', 'obj:material_phase', 'твёрдый раствор — фаза, в которой атомы одного вещества распределены в кристаллической решётке другого', 'world:materials/60'),
  ('obj:diffusion', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'диффузия — самопроизвольное перемещение частиц из области большей концентрации в область меньшей концентрации', 'world:materials/60'),
  ('obj:plasticity', 1, 'essential', 'is_a', 'prop:property', 'пластичность — способность материала сохранять деформированную форму после снятия нагрузки', 'world:materials/60');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.materials', 'obj:material_structure', 'world:materials/60'),
  ('dom:technology.materials', 'obj:amorphous_material', 'world:materials/60'),
  ('dom:technology.materials', 'obj:material_phase', 'world:materials/60'),
  ('dom:technology.materials', 'obj:material_defect', 'world:materials/60'),
  ('dom:technology.materials', 'obj:porosity', 'world:materials/60'),
  ('dom:technology.materials', 'obj:anisotropy', 'world:materials/60'),
  ('dom:technology.materials', 'obj:heat_treatment', 'world:materials/60'),
  ('dom:technology.materials', 'obj:annealing', 'world:materials/60'),
  ('dom:technology.materials', 'obj:quenching', 'world:materials/60'),
  ('dom:technology.materials', 'obj:tempering', 'world:materials/60'),
  ('dom:technology.materials', 'obj:crystallite', 'world:materials/60'),
  ('dom:technology.materials', 'obj:microstructure', 'world:materials/60'),
  ('dom:technology.materials', 'obj:inclusion', 'world:materials/60'),
  ('dom:technology.materials', 'obj:vacancy', 'world:materials/60'),
  ('dom:technology.materials', 'obj:grain_boundary', 'world:materials/60'),
  ('dom:technology.materials', 'obj:solid_solution', 'world:materials/60'),
  ('dom:technology.materials', 'obj:diffusion', 'world:materials/60'),
  ('dom:technology.materials', 'obj:plasticity', 'world:materials/60');
