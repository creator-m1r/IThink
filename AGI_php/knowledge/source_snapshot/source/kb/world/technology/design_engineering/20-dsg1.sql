-- Конструкторская документация: ЕСКД, виды изображений и реквизиты чертежа.
-- Метка строк: source = 'world:dsg1/20'. Источники: ГОСТ 2.001-2013, ГОСТ 2.102-2013,
-- ГОСТ 2.104-2006, ГОСТ 2.109-73, ГОСТ 2.301-68, ГОСТ 2.302-68, ГОСТ 2.305-2008;
-- Анурьев «Справочник конструктора-машиностроителя», Иванов «Детали машин».

DELETE FROM rita_concept WHERE source = 'world:dsg1/20';
DELETE FROM rita_relation WHERE source = 'world:dsg1/20';
DELETE FROM rita_essence WHERE source = 'world:dsg1/20';
DELETE FROM rita_domain_member WHERE source = 'world:dsg1/20';
DELETE FROM rita_measure WHERE source = 'world:dsg1/20';
DELETE FROM rita_law_term WHERE source = 'world:dsg1/20';
DELETE FROM rita_law WHERE source = 'world:dsg1/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:eskd', 'object', 'документация', 'единый конструкторский', '', 'f', 'kb', 'world:dsg1/20', 'kb', NULL),
  ('obj:design_documentation', 'object', 'документация', 'конструкторский', '', 'f', 'kb', 'world:dsg1/20', 'kb', NULL),
  ('obj:drawing_view', 'object', 'вид', '', '', 'm', 'kb', 'world:dsg1/20', 'kb', NULL),
  ('obj:drawing_section', 'object', 'разрез', '', '', 'm', 'kb', 'world:dsg1/20', 'kb', NULL),
  ('obj:drawing_cross_section', 'object', 'сечение', '', '', 'n', 'kb', 'world:dsg1/20', 'kb', NULL),
  ('obj:drawing_dimension', 'object', 'размер', '', '', 'm', 'kb', 'world:dsg1/20', 'kb', NULL),
  ('obj:title_block', 'object', 'надпись', 'основной', '', 'f', 'kb', 'world:dsg1/20', 'kb', NULL),
  ('obj:product_designation', 'object', 'обозначение', '', 'изделие:gen_sg', 'n', 'kb', 'world:dsg1/20', 'kb', NULL),
  ('obj:projection', 'object', 'проекция', '', '', 'f', 'kb', 'world:dsg1/20', 'kb', NULL),
  ('obj:drawing_symbol', 'object', 'обозначение', 'условный', '', 'n', 'kb', 'world:dsg1/20', 'kb', NULL),
  ('obj:drawing_sheet', 'object', 'лист', '', '', 'm', 'kb', 'world:dsg1/20', 'kb', NULL),
  ('obj:drawing_line', 'object', 'линия', 'чертёжный', '', 'f', 'kb', 'world:dsg1/20', 'kb', NULL),
  ('obj:reference_item', 'object', 'позиция', '', '', 'f', 'kb', 'world:dsg1/20', 'kb', NULL),
  ('obj:product_specification', 'object', 'спецификация', '', 'изделие:gen_sg', 'f', 'kb', 'world:dsg1/20', 'kb', NULL),
  ('obj:change_notice', 'object', 'извещение', '', 'изменение:gen_sg', 'n', 'kb', 'world:dsg1/20', 'kb', NULL),
  ('obj:design_original', 'object', 'оригинал', 'конструкторский', '', 'm', 'kb', 'world:dsg1/20', 'kb', NULL),
  ('obj:design_copy', 'object', 'копия', 'конструкторский', '', 'f', 'kb', 'world:dsg1/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:eskd', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:design_documentation', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:drawing_view', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:drawing_section', 'is_a', 'obj:drawing_view', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:drawing_cross_section', 'is_a', 'obj:drawing_view', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:drawing_dimension', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:title_block', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:product_designation', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:projection', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:drawing_symbol', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:drawing_sheet', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:drawing_line', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:reference_item', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:product_specification', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:change_notice', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:design_original', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:design_copy', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:eskd', 'has_part', 'obj:design_documentation', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:design_documentation', 'has_part', 'obj:drawing', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:design_documentation', 'has_part', 'obj:product_specification', NULL, 2, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:drawing', 'has_part', 'obj:drawing_view', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:drawing', 'has_part', 'obj:drawing_dimension', NULL, 2, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:drawing', 'has_part', 'obj:title_block', NULL, 3, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:drawing', 'has_part', 'obj:drawing_sheet', NULL, 4, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:drawing_section', 'part_of', 'obj:drawing', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:drawing_cross_section', 'part_of', 'obj:drawing', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:title_block', 'part_of', 'obj:drawing', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:assembly_drawing', 'has_part', 'obj:reference_item', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:product_specification', 'has_part', 'obj:reference_item', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:drawing_view', 'has_quality', 'obj:scale', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:drawing_dimension', 'measured_in', 'obj:length', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:drawing', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:product_designation', 'used_for', 'act:design', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:product_specification', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:change_notice', 'used_for', 'act:design', NULL, 1, 'kb', 'world:dsg1/20', 'kb'),
  ('obj:design_documentation', 'used_for', 'act:design', NULL, 1, 'kb', 'world:dsg1/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:eskd', 1, 'essential', 'is_a', 'obj:document', 'единая конструкторская документация — совокупность государственных стандартов, устанавливающих взаимосвязанные правила разработки и оформления конструкторских документов', 'world:dsg1/20 — ГОСТ 2.001-2013'),
  ('obj:design_documentation', 1, 'essential', 'is_a', 'obj:document', 'конструкторская документация — совокупность конструкторских документов, содержащих данные для разработки, изготовления, контроля и эксплуатации изделия', 'world:dsg1/20 — ГОСТ 2.102-2013'),
  ('obj:drawing_view', 1, 'essential', 'is_a', 'obj:notion', 'вид — изображение обращённой к наблюдателю видимой части поверхности изделия на плоскости проекций', 'world:dsg1/20 — ГОСТ 2.305-2008'),
  ('obj:drawing_section', 1, 'essential', 'is_a', 'obj:drawing_view', 'разрез — изображение изделия, мысленно рассечённого одной или несколькими секущими плоскостями', 'world:dsg1/20 — ГОСТ 2.305-2008'),
  ('obj:drawing_cross_section', 1, 'essential', 'is_a', 'obj:drawing_view', 'сечение — изображение фигуры, полученной при мысленном рассечении изделия секущей плоскостью', 'world:dsg1/20 — ГОСТ 2.305-2008'),
  ('obj:drawing_dimension', 1, 'essential', 'is_a', 'obj:physical_quantity', 'размер — числовое значение линейной или угловой величины, указанное на чертеже для определения формы и положения элементов изделия', 'world:dsg1/20 — ГОСТ 2.307-2011'),
  ('obj:title_block', 1, 'essential', 'is_a', 'obj:part', 'основная надпись — установленный элемент конструкторского документа с обозначением изделия, наименованием документа и данными о его разработке', 'world:dsg1/20 — ГОСТ 2.104-2006'),
  ('obj:product_designation', 1, 'essential', 'is_a', 'obj:notion', 'обозначение изделия — буквенно-цифровой код, однозначно идентифицирующий изделие или его конструкторский документ', 'world:dsg1/20 — ГОСТ 2.201-80'),
  ('obj:projection', 1, 'essential', 'is_a', 'obj:notion', 'проекция — изображение точки, линии или фигуры на плоскости проекций при заданном направлении проектирования', 'world:dsg1/20 — ГОСТ 2.305-2008'),
  ('obj:drawing_symbol', 1, 'essential', 'is_a', 'obj:notion', 'условное обозначение — графический знак, которым на конструкторском документе показывают элемент, характеристику или операцию по установленному правилу', 'world:dsg1/20 — ГОСТ 2.721-74'),
  ('obj:drawing_sheet', 1, 'essential', 'is_a', 'obj:part', 'лист — лист установленного формата, на котором размещают изображения и реквизиты конструкторского документа', 'world:dsg1/20 — ГОСТ 2.301-68'),
  ('obj:drawing_line', 1, 'essential', 'is_a', 'obj:part', 'чертёжная линия — графический элемент изображения, вид и толщина которого задаются правилами оформления конструкторского документа', 'world:dsg1/20 — ГОСТ 2.303-68'),
  ('obj:reference_item', 1, 'essential', 'is_a', 'obj:notion', 'позиция — условный номер составной части изделия на сборочном чертеже и в спецификации', 'world:dsg1/20 — ГОСТ 2.109-73'),
  ('obj:product_specification', 1, 'essential', 'is_a', 'obj:document', 'спецификация изделия — конструкторский документ, содержащий состав сборочной единицы, комплекса или комплекта', 'world:dsg1/20 — ГОСТ 2.106-96'),
  ('obj:change_notice', 1, 'essential', 'is_a', 'obj:document', 'извещение изменения — документ, содержащий указание на изменение конструкторского документа и порядок его внесения', 'world:dsg1/20 — ГОСТ 2.503-2013'),
  ('obj:design_original', 1, 'essential', 'is_a', 'obj:document', 'конструкторский оригинал — документ, выполненный с подлинными подписями и предназначенный для изготовления подлинника', 'world:dsg1/20 — ГОСТ 2.102-2013'),
  ('obj:design_copy', 1, 'essential', 'is_a', 'obj:document', 'конструкторская копия — документ, идентичный подлиннику и предназначенный для непосредственного использования при изготовлении изделия', 'world:dsg1/20 — ГОСТ 2.102-2013');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.design_engineering', 'obj:eskd', 'world:dsg1/20'),
  ('dom:technology.design_engineering', 'obj:design_documentation', 'world:dsg1/20'),
  ('dom:technology.design_engineering', 'obj:drawing', 'world:dsg1/20'),
  ('dom:technology.design_engineering', 'obj:part_drawing', 'world:dsg1/20'),
  ('dom:technology.design_engineering', 'obj:assembly_drawing', 'world:dsg1/20'),
  ('dom:technology.design_engineering', 'obj:drawing_view', 'world:dsg1/20'),
  ('dom:technology.design_engineering', 'obj:drawing_section', 'world:dsg1/20'),
  ('dom:technology.design_engineering', 'obj:drawing_cross_section', 'world:dsg1/20'),
  ('dom:technology.design_engineering', 'obj:drawing_dimension', 'world:dsg1/20'),
  ('dom:technology.design_engineering', 'obj:scale', 'world:dsg1/20'),
  ('dom:technology.design_engineering', 'obj:title_block', 'world:dsg1/20'),
  ('dom:technology.design_engineering', 'obj:product_designation', 'world:dsg1/20'),
  ('dom:technology.design_engineering', 'obj:projection', 'world:dsg1/20'),
  ('dom:technology.design_engineering', 'obj:drawing_symbol', 'world:dsg1/20'),
  ('dom:technology.design_engineering', 'obj:drawing_sheet', 'world:dsg1/20'),
  ('dom:technology.design_engineering', 'obj:drawing_line', 'world:dsg1/20'),
  ('dom:technology.design_engineering', 'obj:reference_item', 'world:dsg1/20'),
  ('dom:technology.design_engineering', 'obj:product_specification', 'world:dsg1/20'),
  ('dom:technology.design_engineering', 'obj:change_notice', 'world:dsg1/20'),
  ('dom:technology.design_engineering', 'obj:design_original', 'world:dsg1/20'),
  ('dom:technology.design_engineering', 'obj:design_copy', 'world:dsg1/20');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:title_block', 'width', 'ширина основной надписи', 185, 1, 'мм', 'размер основной надписи по ГОСТ 2.104-2006', 'kb', 'world:dsg1/20 — ГОСТ 2.104-2006'),
  ('obj:title_block', 'height', 'высота основной надписи', 55, 1, 'мм', 'размер основной надписи по ГОСТ 2.104-2006', 'kb', 'world:dsg1/20 — ГОСТ 2.104-2006');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:dsg_drawing_scale', 'масштаб чертежа', 'k = l_image / l_object', 'масштаб равен отношению длины изображения к соответствующей длине изображаемого предмета; ГОСТ 2.302-68', 'world:dsg1/20');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:dsg_drawing_scale', 1, 'obj:scale', 'k', '—', 'world:dsg1/20'),
  ('law:dsg_drawing_scale', 2, 'obj:length', 'l_image', 'м', 'world:dsg1/20'),
  ('law:dsg_drawing_scale', 3, 'obj:length', 'l_object', 'м', 'world:dsg1/20');
