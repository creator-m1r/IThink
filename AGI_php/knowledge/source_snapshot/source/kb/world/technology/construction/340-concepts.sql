-- Строительство и архитектура, задача 1 раунда 21: новые основные понятия.
-- Метка строк — source = 'world:construction/340'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Стена», «Строительные материалы»,
-- «Крыша», «Мост», «Тоннель», «Вентиляция», «Реконструкция»; СП 22.13330.2016,
-- СП 60.13330.2020 и учебник «Технология» для основной школы, раздел «Строительство».

DELETE FROM rita_concept WHERE source = 'world:construction/340';
DELETE FROM rita_relation WHERE source = 'world:construction/340';
DELETE FROM rita_essence WHERE source = 'world:construction/340';
DELETE FROM rita_domain_member WHERE source = 'world:construction/340';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:construction_load_bearing_wall', 'object', 'стена', 'несущий', '', 'f', 'kb', 'world:construction/340', 'kb', NULL),
  ('obj:construction_building_block', 'object', 'блок', 'строительный', '', 'm', 'kb', 'world:construction/340', 'kb', NULL),
  ('obj:construction_roof_structure', 'object', 'конструкция', 'кровельный', '', 'f', 'kb', 'world:construction/340', 'kb', NULL),
  ('obj:construction_gable', 'object', 'фронтон', '', '', 'm', 'kb', 'world:construction/340', 'kb', NULL),
  ('obj:construction_roof_ridge', 'object', 'конёк', 'кровельный', '', 'm', 'kb', 'world:construction/340', 'kb', NULL),
  ('obj:construction_aggregate', 'object', 'заполнитель', 'строительный', '', 'm', 'kb', 'world:construction/340', 'kb', NULL),
  ('obj:construction_asphalt', 'object', 'асфальт', '', '', 'm', 'kb', 'world:construction/340', 'kb', NULL),
  ('obj:construction_road_surface', 'object', 'покрытие', 'дорожный', '', 'n', 'kb', 'world:construction/340', 'kb', NULL),
  ('obj:construction_bridge_span', 'object', 'пролёт', 'мостовой', '', 'm', 'kb', 'world:construction/340', 'kb', NULL),
  ('obj:construction_culvert', 'object', 'труба', 'водопропускной', '', 'f', 'kb', 'world:construction/340', 'kb', NULL),
  ('obj:construction_ventilation_channel', 'object', 'канал', 'вентиляционный', '', 'm', 'kb', 'world:construction/340', 'kb', NULL),
  ('obj:construction_sewer_pipeline', 'object', 'трубопровод', 'канализационный', '', 'm', 'kb', 'world:construction/340', 'kb', NULL),
  ('obj:construction_architectural_composition', 'object', 'композиция', 'архитектурный', '', 'f', 'kb', 'world:construction/340', 'kb', NULL),
  ('obj:construction_building_volume', 'object', 'объём', '', 'здание:gen_sg', 'm', 'kb', 'world:construction/340', 'kb', NULL),
  ('obj:construction_reconstruction', 'object', 'реконструкция', '', '', 'f', 'kb', 'world:construction/340', 'kb', NULL),
  ('obj:construction_restoration', 'object', 'реставрация', '', '', 'f', 'kb', 'world:construction/340', 'kb', NULL),
  ('obj:construction_demolition', 'object', 'снос', '', '', 'm', 'kb', 'world:construction/340', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_load_bearing_wall', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/340', 'kb'),
  ('obj:construction_building_block', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/340', 'kb'),
  ('obj:construction_roof_structure', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/340', 'kb'),
  ('obj:construction_gable', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/340', 'kb'),
  ('obj:construction_roof_ridge', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/340', 'kb'),
  ('obj:construction_aggregate', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/340', 'kb'),
  ('obj:construction_asphalt', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:construction/340', 'kb'),
  ('obj:construction_road_surface', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/340', 'kb'),
  ('obj:construction_bridge_span', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/340', 'kb'),
  ('obj:construction_culvert', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/340', 'kb'),
  ('obj:construction_ventilation_channel', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/340', 'kb'),
  ('obj:construction_sewer_pipeline', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:construction/340', 'kb'),
  ('obj:construction_architectural_composition', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:construction/340', 'kb'),
  ('obj:construction_building_volume', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:construction/340', 'kb'),
  ('obj:construction_reconstruction', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:construction/340', 'kb'),
  ('obj:construction_restoration', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:construction/340', 'kb'),
  ('obj:construction_demolition', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:construction/340', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_load_bearing_wall', 1, 'essential', 'is_a', 'obj:building_part', 'несущая стена — часть здания, которая воспринимает нагрузку от перекрытий, крыши или расположенных выше стен', 'world:construction/340'),
  ('obj:construction_building_block', 1, 'essential', 'is_a', 'obj:material', 'строительный блок — крупноразмерный элемент из материала, который используют для возведения стен и других конструкций', 'world:construction/340'),
  ('obj:construction_roof_structure', 1, 'essential', 'is_a', 'obj:building_part', 'кровельная конструкция — часть здания, которая поддерживает кровлю и передаёт её нагрузку на стены или другие опоры', 'world:construction/340'),
  ('obj:construction_gable', 1, 'essential', 'is_a', 'obj:building_part', 'фронтон — верхняя часть торцовой стены здания, ограниченная скатами крыши', 'world:construction/340'),
  ('obj:construction_roof_ridge', 1, 'essential', 'is_a', 'obj:building_part', 'кровельный конёк — верхнее горизонтальное ребро пересечения скатов крыши', 'world:construction/340'),
  ('obj:construction_aggregate', 1, 'essential', 'is_a', 'obj:material', 'строительный заполнитель — зернистый материал, который входит в состав бетона или раствора', 'world:construction/340'),
  ('obj:construction_asphalt', 1, 'essential', 'is_a', 'obj:material', 'асфальт — строительный материал из минеральных частиц и битумного вяжущего, применяемый главным образом для дорожных покрытий', 'world:construction/340'),
  ('obj:construction_road_surface', 1, 'essential', 'is_a', 'obj:building_part', 'дорожное покрытие — верхний слой дороги, по которому движется транспорт и который передаёт нагрузку на основание', 'world:construction/340'),
  ('obj:construction_bridge_span', 1, 'essential', 'is_a', 'obj:building_part', 'мостовой пролёт — часть моста между соседними опорами, перекрывающая пространство над препятствием', 'world:construction/340'),
  ('obj:construction_culvert', 1, 'essential', 'is_a', 'obj:building_part', 'водопропускная труба — сооружение под насыпью дороги для пропуска воды', 'world:construction/340'),
  ('obj:construction_ventilation_channel', 1, 'essential', 'is_a', 'obj:building_part', 'вентиляционный канал — проход в конструкции или воздуховод, по которому перемещается воздух', 'world:construction/340'),
  ('obj:construction_sewer_pipeline', 1, 'essential', 'is_a', 'obj:building_part', 'канализационный трубопровод — система соединённых труб для отвода сточных вод', 'world:construction/340'),
  ('obj:construction_architectural_composition', 1, 'essential', 'is_a', 'obj:notion', 'архитектурная композиция — согласованное сочетание объёма, формы, пространства и деталей здания', 'world:construction/340'),
  ('obj:construction_building_volume', 1, 'essential', 'is_a', 'obj:notion', 'объём здания — часть пространства, ограниченная наружными поверхностями здания и характеризующая его размер и форму', 'world:construction/340'),
  ('obj:construction_reconstruction', 1, 'essential', 'is_a', 'obj:activity', 'реконструкция — деятельность по изменению и улучшению существующего здания или сооружения с сохранением его основы', 'world:construction/340'),
  ('obj:construction_restoration', 1, 'essential', 'is_a', 'obj:activity', 'реставрация — деятельность по сохранению и восстановлению исторического или художественно ценного здания', 'world:construction/340'),
  ('obj:construction_demolition', 1, 'essential', 'is_a', 'obj:activity', 'снос — деятельность по разборке или разрушению здания, сооружения либо его части', 'world:construction/340');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:construction_load_bearing_wall', 'world:construction/340'),
  ('dom:technology.construction', 'obj:construction_building_block', 'world:construction/340'),
  ('dom:technology.construction', 'obj:construction_roof_structure', 'world:construction/340'),
  ('dom:technology.construction', 'obj:construction_gable', 'world:construction/340'),
  ('dom:technology.construction', 'obj:construction_roof_ridge', 'world:construction/340'),
  ('dom:technology.construction', 'obj:construction_aggregate', 'world:construction/340'),
  ('dom:technology.construction', 'obj:construction_asphalt', 'world:construction/340'),
  ('dom:technology.construction', 'obj:construction_road_surface', 'world:construction/340'),
  ('dom:technology.construction', 'obj:construction_bridge_span', 'world:construction/340'),
  ('dom:technology.construction', 'obj:construction_culvert', 'world:construction/340'),
  ('dom:technology.construction', 'obj:construction_ventilation_channel', 'world:construction/340'),
  ('dom:technology.construction', 'obj:construction_sewer_pipeline', 'world:construction/340'),
  ('dom:technology.construction', 'obj:construction_architectural_composition', 'world:construction/340'),
  ('dom:technology.construction', 'obj:construction_building_volume', 'world:construction/340'),
  ('dom:technology.construction', 'obj:construction_reconstruction', 'world:construction/340'),
  ('dom:technology.construction', 'obj:construction_restoration', 'world:construction/340'),
  ('dom:technology.construction', 'obj:construction_demolition', 'world:construction/340');
