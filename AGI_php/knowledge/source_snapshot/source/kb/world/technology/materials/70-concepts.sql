-- Материаловедение: испытания, характеристики и процессы получения материалов.
-- Метка строк — source = 'world:materials/70'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия, статьи «Материаловедение», «Механические испытания»,
-- «Металлография», «Спекание» и «Порошковая металлургия»; ГОСТ 1497-84, ГОСТ 9454-78 и ГОСТ 5639-82.

DELETE FROM rita_concept WHERE source = 'world:materials/70';
DELETE FROM rita_relation WHERE source = 'world:materials/70';
DELETE FROM rita_essence WHERE source = 'world:materials/70';
DELETE FROM rita_domain_member WHERE source = 'world:materials/70';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:material_test', 'object', 'испытание', '', 'материал:gen_sg', 'n', 'kb', 'world:materials/70', 'kb', NULL),
  ('obj:tensile_test', 'object', 'испытание', '', 'на растяжение:prep_sg', 'n', 'kb', 'world:materials/70', 'kb', NULL),
  ('obj:hardness_test', 'object', 'испытание', '', 'на твёрдость:prep_sg', 'n', 'kb', 'world:materials/70', 'kb', NULL),
  ('obj:metallography', 'object', 'металлография', '', '', 'f', 'kb', 'world:materials/70', 'kb', NULL),
  ('obj:specimen_material', 'object', 'образец', '', 'материал:gen_sg', 'm', 'kb', 'world:materials/70', 'kb', NULL),
  ('obj:hardness_device', 'object', 'устройство', 'измерительный', '', 'n', 'kb', 'world:materials/70', 'kb', NULL),
  ('obj:fracture_toughness', 'object', 'вязкость', '', 'разрушение:gen_sg', 'f', 'kb', 'world:materials/70', 'kb', NULL),
  ('obj:material_brittleness', 'object', 'хрупкость', '', 'материал:gen_sg', 'f', 'kb', 'world:materials/70', 'kb', NULL),
  ('obj:material_elasticity', 'object', 'упругость', '', 'материал:gen_sg', 'f', 'kb', 'world:materials/70', 'kb', NULL),
  ('obj:thermal_expansion', 'object', 'расширение', 'тепловой', '', 'n', 'kb', 'world:materials/70', 'kb', NULL),
  ('obj:creep_material', 'object', 'ползучесть', '', 'материал:gen_sg', 'f', 'kb', 'world:materials/70', 'kb', NULL),
  ('obj:fatigue_damage', 'object', 'повреждение', 'усталостный', '', 'n', 'kb', 'world:materials/70', 'kb', NULL),
  ('obj:grain_size', 'object', 'размер', '', 'зерно:gen_sg', 'm', 'kb', 'world:materials/70', 'kb', NULL),
  ('obj:phase_diagram', 'object', 'диаграмма', 'фазовый', '', 'f', 'kb', 'world:materials/70', 'kb', NULL),
  ('obj:powder_metallurgy', 'object', 'металлургия', 'порошковый', '', 'f', 'kb', 'world:materials/70', 'kb', NULL),
  ('obj:sintering', 'object', 'спекание', '', '', 'n', 'kb', 'world:materials/70', 'kb', NULL),
  ('obj:casting_process', 'object', 'литьё', '', '', 'n', 'kb', 'world:materials/70', 'kb', NULL),
  ('obj:material_coating', 'object', 'покрытие', 'защитный', '', 'n', 'kb', 'world:materials/70', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:material_test', 'is_a', 'obj:test', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:tensile_test', 'is_a', 'obj:material_test', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:hardness_test', 'is_a', 'obj:material_test', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:metallography', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:specimen_material', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:hardness_device', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:fracture_toughness', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:material_brittleness', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:material_elasticity', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:thermal_expansion', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:creep_material', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:fatigue_damage', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:grain_size', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:phase_diagram', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:powder_metallurgy', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:sintering', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:casting_process', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:material_coating', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:material_test', 'has_part', 'obj:specimen_material', 1, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:specimen_material', 'part_of', 'obj:material_test', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:hardness_test', 'has_part', 'obj:hardness_device', 1, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:hardness_device', 'part_of', 'obj:hardness_test', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:tensile_test', 'used_for', 'act:test', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:hardness_test', 'used_for', 'act:test', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:metallography', 'used_for', 'act:research', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:hardness_device', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:phase_diagram', 'used_for', 'act:research', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:powder_metallurgy', 'used_for', 'act:process', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:sintering', 'used_for', 'act:process', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:casting_process', 'used_for', 'act:process', NULL, 1, 'kb', 'world:materials/70', 'kb'),
  ('obj:material_structure', 'has_part', 'obj:grain_size', NULL, 3, 'kb', 'world:materials/70', 'kb'),
  ('obj:grain_size', 'part_of', 'obj:material_structure', NULL, 1, 'kb', 'world:materials/70', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:material_test', 1, 'essential', 'is_a', 'obj:test', 'Испытание материала — проверка свойств материала в заданных условиях по измеряемой нагрузке или воздействию', 'world:materials/70'),
  ('obj:tensile_test', 1, 'essential', 'is_a', 'obj:material_test', 'испытание на растяжении — нагружение образца растягивающей силой до заданной деформации или разрушения', 'world:materials/70'),
  ('obj:hardness_test', 1, 'essential', 'is_a', 'obj:material_test', 'испытание на твёрдости — вдавливание измерительного устройства в поверхность материала для оценки сопротивления вдавливанию', 'world:materials/70'),
  ('obj:metallography', 1, 'essential', 'is_a', 'obj:activity', 'металлография — изучение строения металлов и сплавов с помощью наблюдения и испытаний', 'world:materials/70'),
  ('obj:specimen_material', 1, 'essential', 'is_a', 'obj:material', 'Образец материала — часть материала установленной формы, подготовленная для испытания или исследования', 'world:materials/70'),
  ('obj:hardness_device', 1, 'essential', 'is_a', 'obj:device', 'измерительное устройство — прибор с твёрдым наконечником, которым вдавливают поверхность материала при испытании на твёрдость', 'world:materials/70'),
  ('obj:fracture_toughness', 1, 'essential', 'is_a', 'obj:physical_quantity', 'Вязкость разрушения — способность материала сопротивляться распространению трещины при нагрузке', 'world:materials/70'),
  ('obj:material_brittleness', 1, 'essential', 'is_a', 'prop:property', 'Хрупкость материала — склонность материала разрушаться при малой пластической деформации', 'world:materials/70'),
  ('obj:material_elasticity', 1, 'essential', 'is_a', 'prop:property', 'Упругость материала — способность материала восстанавливать форму после снятия нагрузки', 'world:materials/70'),
  ('obj:thermal_expansion', 1, 'essential', 'is_a', 'prop:property', 'тепловое расширение — изменение размеров материала при изменении температуры', 'world:materials/70'),
  ('obj:creep_material', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'Ползучесть материала — медленная деформация материала под постоянной нагрузкой, особенно при высокой температуре', 'world:materials/70'),
  ('obj:fatigue_damage', 1, 'essential', 'is_a', 'obj:feature', 'усталостное повреждение — постепенное накопление изменений материала при многократных циклах нагрузки', 'world:materials/70'),
  ('obj:grain_size', 1, 'essential', 'is_a', 'obj:physical_quantity', 'Размер зерна — средний размер кристаллических зёрен в поликристаллическом материале', 'world:materials/70'),
  ('obj:phase_diagram', 1, 'essential', 'is_a', 'obj:notion', 'фазовая диаграмма — схема устойчивых фаз материала в зависимости от температуры, состава или давления', 'world:materials/70'),
  ('obj:powder_metallurgy', 1, 'essential', 'is_a', 'obj:activity', 'порошковая металлургия — получение изделий из металлических порошков прессованием и последующим спеканием', 'world:materials/70'),
  ('obj:sintering', 1, 'essential', 'is_a', 'obj:activity', 'спекание — нагрев прессованного порошка до соединения частиц без полного плавления материала', 'world:materials/70'),
  ('obj:casting_process', 1, 'essential', 'is_a', 'obj:activity', 'литьё — получение изделия заливкой жидкого материала в форму и его последующим затвердеванием', 'world:materials/70'),
  ('obj:material_coating', 1, 'essential', 'is_a', 'obj:material', 'защитное покрытие — слой материала на поверхности изделия, который уменьшает воздействие среды или износ', 'world:materials/70');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.materials', 'obj:material_test', 'world:materials/70'),
  ('dom:technology.materials', 'obj:tensile_test', 'world:materials/70'),
  ('dom:technology.materials', 'obj:hardness_test', 'world:materials/70'),
  ('dom:technology.materials', 'obj:metallography', 'world:materials/70'),
  ('dom:technology.materials', 'obj:specimen_material', 'world:materials/70'),
  ('dom:technology.materials', 'obj:hardness_device', 'world:materials/70'),
  ('dom:technology.materials', 'obj:fracture_toughness', 'world:materials/70'),
  ('dom:technology.materials', 'obj:material_brittleness', 'world:materials/70'),
  ('dom:technology.materials', 'obj:material_elasticity', 'world:materials/70'),
  ('dom:technology.materials', 'obj:thermal_expansion', 'world:materials/70'),
  ('dom:technology.materials', 'obj:creep_material', 'world:materials/70'),
  ('dom:technology.materials', 'obj:fatigue_damage', 'world:materials/70'),
  ('dom:technology.materials', 'obj:grain_size', 'world:materials/70'),
  ('dom:technology.materials', 'obj:phase_diagram', 'world:materials/70'),
  ('dom:technology.materials', 'obj:powder_metallurgy', 'world:materials/70'),
  ('dom:technology.materials', 'obj:sintering', 'world:materials/70'),
  ('dom:technology.materials', 'obj:casting_process', 'world:materials/70'),
  ('dom:technology.materials', 'obj:material_coating', 'world:materials/70');
