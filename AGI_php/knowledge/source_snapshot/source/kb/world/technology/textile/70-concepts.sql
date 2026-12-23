-- Текстиль и одежда: методы подготовки и отделки, оборудование ткачества и виды химических волокон.
-- Метка строк — source = 'world:textile/70'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники сведений: Большая российская энциклопедия, статьи «Текстильные волокна», «Отделка» и «Ткачество»;
-- учебник «Материаловедение швейного производства».

DELETE FROM rita_concept WHERE source = 'world:textile/70';
DELETE FROM rita_relation WHERE source = 'world:textile/70';
DELETE FROM rita_essence WHERE source = 'world:textile/70';
DELETE FROM rita_domain_member WHERE source = 'world:textile/70';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:textile_scouring', 'object', 'промывка', 'текстильный', '', 'f', 'kb', 'world:textile/70', 'kb', NULL),
  ('obj:mercerization', 'object', 'мерсеризация', '', '', 'f', 'kb', 'world:textile/70', 'kb', NULL),
  ('obj:singeing', 'object', 'опаливание', '', '', 'n', 'kb', 'world:textile/70', 'kb', NULL),
  ('obj:calendering', 'object', 'каландрирование', '', '', 'n', 'kb', 'world:textile/70', 'kb', NULL),
  ('obj:raising', 'object', 'ворсование', '', '', 'n', 'kb', 'world:textile/70', 'kb', NULL),
  ('obj:textile_drying', 'object', 'сушка', 'текстильный', '', 'f', 'kb', 'world:textile/70', 'kb', NULL),
  ('obj:spinning_machine', 'object', 'машина', 'прядильный', '', 'f', 'kb', 'world:textile/70', 'kb', NULL),
  ('obj:knitting_machine', 'object', 'машина', 'вязальный', '', 'f', 'kb', 'world:textile/70', 'kb', NULL),
  ('obj:textile_shuttle', 'object', 'челнок', 'текстильный', '', 'm', 'kb', 'world:textile/70', 'kb', NULL),
  ('obj:heald', 'object', 'ремизка', 'ткацкий', '', 'f', 'kb', 'world:textile/70', 'kb', NULL),
  ('obj:reed', 'object', 'гребень', 'ткацкий', '', 'm', 'kb', 'world:textile/70', 'kb', NULL),
  ('obj:polyester_fiber', 'object', 'волокно', 'полиэфирный', '', 'n', 'kb', 'world:textile/70', 'kb', NULL),
  ('obj:viscose_fiber', 'object', 'волокно', 'вискозный', '', 'n', 'kb', 'world:textile/70', 'kb', NULL),
  ('obj:textile_acrylic_fiber', 'object', 'волокно', 'акриловый текстильный', '', 'n', 'kb', 'world:textile/70', 'kb', NULL),
  ('obj:textile_elastane_fiber', 'object', 'волокно', 'эластановый', '', 'n', 'kb', 'world:textile/70', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:textile_scouring', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:mercerization', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:singeing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:calendering', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:raising', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:textile_drying', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:spinning_machine', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:knitting_machine', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:textile_shuttle', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:heald', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:reed', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:polyester_fiber', 'is_a', 'obj:textile_fiber', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:viscose_fiber', 'is_a', 'obj:textile_fiber', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:textile_acrylic_fiber', 'is_a', 'obj:textile_fiber', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:textile_elastane_fiber', 'is_a', 'obj:textile_fiber', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:textile_scouring', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:mercerization', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:singeing', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:calendering', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:raising', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:textile_drying', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:spinning_machine', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:knitting_machine', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:loom', 'has_part', 'obj:textile_shuttle', NULL, 5, 'kb', 'world:textile/70', 'kb'),
  ('obj:loom', 'has_part', 'obj:heald', NULL, 6, 'kb', 'world:textile/70', 'kb'),
  ('obj:loom', 'has_part', 'obj:reed', NULL, 7, 'kb', 'world:textile/70', 'kb'),
  ('obj:polyester_fiber', 'made_from', 'obj:material', NULL, 1, 'kb', 'world:textile/70', 'kb'),
  ('obj:viscose_fiber', 'made_from', 'obj:cellulose', NULL, 1, 'kb', 'world:textile/70', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:textile_scouring', 1, 'essential', 'is_a', 'obj:activity', 'текстильная промывка — удаление с волокна или полотна загрязнений, масел и части примесей водой с моющими веществами', 'world:textile/70'),
  ('obj:mercerization', 1, 'essential', 'is_a', 'obj:activity', 'мерсеризация — обработка хлопкового материала щёлочью для изменения его блеска, прочности и способности окрашиваться', 'world:textile/70'),
  ('obj:singeing', 1, 'essential', 'is_a', 'obj:activity', 'опаливание — кратковременное воздействие пламени на поверхность ткани для удаления выступающих волокон', 'world:textile/70'),
  ('obj:calendering', 1, 'essential', 'is_a', 'obj:activity', 'каландрирование — обработка полотна вращающимися валами для уплотнения и выравнивания поверхности', 'world:textile/70'),
  ('obj:raising', 1, 'essential', 'is_a', 'obj:activity', 'ворсование — обработка поверхности ткани для вытягивания волокон и образования ворса', 'world:textile/70'),
  ('obj:textile_drying', 1, 'essential', 'is_a', 'obj:activity', 'текстильная сушка — удаление влаги из волокна, нити или полотна после мокрой обработки', 'world:textile/70'),
  ('obj:spinning_machine', 1, 'essential', 'is_a', 'obj:machine', 'прядильная машина — машина, которая вытягивает и скручивает волокна в нить', 'world:textile/70'),
  ('obj:knitting_machine', 1, 'essential', 'is_a', 'obj:machine', 'вязальная машина — машина, которая образует трикотажное полотно соединением петель нитей', 'world:textile/70'),
  ('obj:textile_shuttle', 1, 'essential', 'is_a', 'obj:part', 'текстильный челнок — деталь ткацкого станка, проводящая уточную нить между нитями основы', 'world:textile/70'),
  ('obj:heald', 1, 'essential', 'is_a', 'obj:part', 'ткацкая ремизка — часть станка, которая разделяет нити основы и поднимает их для образования зева', 'world:textile/70'),
  ('obj:reed', 1, 'essential', 'is_a', 'obj:part', 'ткацкий гребень — часть станка с узкими промежутками, которая удерживает нити основы и прибивает уточную нить', 'world:textile/70'),
  ('obj:polyester_fiber', 1, 'essential', 'is_a', 'obj:textile_fiber', 'полиэфирное волокно — химическое текстильное волокно из полиэфира', 'world:textile/70'),
  ('obj:viscose_fiber', 1, 'essential', 'is_a', 'obj:textile_fiber', 'вискозное волокно — искусственное текстильное волокно, получаемое из раствора целлюлозы', 'world:textile/70'),
  ('obj:textile_acrylic_fiber', 1, 'essential', 'is_a', 'obj:textile_fiber', 'акриловое текстильное волокно — синтетическое волокно на основе полиакрилонитрила', 'world:textile/70'),
  ('obj:textile_elastane_fiber', 1, 'essential', 'is_a', 'obj:textile_fiber', 'эластановый волокно — эластичное синтетическое волокно на основе полиуретана', 'world:textile/70'),
  ('obj:mercerization', 2, 'fact', 'fact', '', 'Мерсеризация особенно распространена для хлопчатобумажных материалов.', 'world:textile/70'),
  ('obj:calendering', 2, 'fact', 'fact', '', 'Каландрирование может придавать полотну гладкость и блеск.', 'world:textile/70'),
  ('obj:raising', 2, 'fact', 'fact', '', 'Ворсование применяют для получения на поверхности ткани мягкого утепляющего слоя.', 'world:textile/70'),
  ('obj:polyester_fiber', 2, 'fact', 'fact', '', 'Полиэфирные волокна широко используют в одежде и техническом текстиле.', 'world:textile/70'),
  ('obj:viscose_fiber', 2, 'fact', 'fact', '', 'Исходным природным сырьём для вискозного волокна служит целлюлоза.', 'world:textile/70');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.textile', 'obj:textile_scouring', 'world:textile/70'),
  ('dom:technology.textile', 'obj:mercerization', 'world:textile/70'),
  ('dom:technology.textile', 'obj:singeing', 'world:textile/70'),
  ('dom:technology.textile', 'obj:calendering', 'world:textile/70'),
  ('dom:technology.textile', 'obj:raising', 'world:textile/70'),
  ('dom:technology.textile', 'obj:textile_drying', 'world:textile/70'),
  ('dom:technology.textile', 'obj:spinning_machine', 'world:textile/70'),
  ('dom:technology.textile', 'obj:knitting_machine', 'world:textile/70'),
  ('dom:technology.textile', 'obj:textile_shuttle', 'world:textile/70'),
  ('dom:technology.textile', 'obj:heald', 'world:textile/70'),
  ('dom:technology.textile', 'obj:reed', 'world:textile/70'),
  ('dom:technology.textile', 'obj:polyester_fiber', 'world:textile/70'),
  ('dom:technology.textile', 'obj:viscose_fiber', 'world:textile/70'),
  ('dom:technology.textile', 'obj:textile_acrylic_fiber', 'world:textile/70'),
  ('dom:technology.textile', 'obj:textile_elastane_fiber', 'world:textile/70');
