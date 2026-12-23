-- Текстиль и одежда: дополнительные операции, оборудование и производственные элементы.
-- Метка строк — source = 'world:textile/150'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники сведений: Большая российская энциклопедия, статьи «Ткачество», «Текстильная промышленность»
-- и «Текстильная отделка»; учебник «Технология текстильных материалов».

DELETE FROM rita_concept WHERE source = 'world:textile/150';
DELETE FROM rita_relation WHERE source = 'world:textile/150';
DELETE FROM rita_essence WHERE source = 'world:textile/150';
DELETE FROM rita_domain_member WHERE source = 'world:textile/150';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:textile_winding', 'object', 'наматывание', 'текстильный', '', 'n', 'kb', 'world:textile/150', 'kb', NULL),
  ('obj:textile_warping', 'object', 'снование', 'текстильный', '', 'n', 'kb', 'world:textile/150', 'kb', NULL),
  ('obj:textile_sizing', 'object', 'шлихтование', 'текстильный', '', 'n', 'kb', 'world:textile/150', 'kb', NULL),
  ('obj:warp_beam', 'object', 'навой', 'ткацкий', '', 'm', 'kb', 'world:textile/150', 'kb', NULL),
  ('obj:textile_roll', 'object', 'рулон', 'текстильный', '', 'm', 'kb', 'world:textile/150', 'kb', NULL),
  ('obj:fabric_inspection', 'object', 'осмотр', 'текстильный', 'ткани:gen_sg', 'm', 'kb', 'world:textile/150', 'kb', NULL),
  ('obj:fabric_control', 'object', 'контроль', 'текстильный', 'ткани:gen_sg', 'm', 'kb', 'world:textile/150', 'kb', NULL),
  ('obj:textile_stacking', 'object', 'настил', 'текстильный', '', 'm', 'kb', 'world:textile/150', 'kb', NULL),
  ('obj:dye_bath', 'object', 'ванна', 'красильный', '', 'f', 'kb', 'world:textile/150', 'kb', NULL),
  ('obj:textile_dye', 'object', 'краситель', 'текстильный', '', 'm', 'kb', 'world:textile/150', 'kb', NULL),
  ('obj:textile_stencil', 'object', 'трафарет', 'текстильный', '', 'm', 'kb', 'world:textile/150', 'kb', NULL),
  ('obj:stencil_printing', 'object', 'печать', 'трафаретный текстильный', '', 'f', 'kb', 'world:textile/150', 'kb', NULL),
  ('obj:calender_machine', 'object', 'машина', 'каландровый текстильный', '', 'f', 'kb', 'world:textile/150', 'kb', NULL),
  ('obj:calender_roll', 'object', 'вал', 'каландровый', '', 'm', 'kb', 'world:textile/150', 'kb', NULL),
  ('obj:textile_press', 'object', 'пресс', 'текстильный', '', 'm', 'kb', 'world:textile/150', 'kb', NULL),
  ('obj:pressing_plate', 'object', 'плита', 'прессовый текстильный', '', 'f', 'kb', 'world:textile/150', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:textile_winding', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:textile_warping', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:textile_sizing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:warp_beam', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:textile_roll', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:fabric_inspection', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:fabric_control', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:textile_stacking', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:dye_bath', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:textile_dye', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:textile_stencil', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:stencil_printing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:calender_machine', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:calender_roll', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:textile_press', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:pressing_plate', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:textile_winding', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:textile_warping', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:textile_sizing', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:fabric_inspection', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:fabric_control', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:textile_stacking', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:stencil_printing', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:calender_machine', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:textile_press', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:loom', 'has_part', 'obj:warp_beam', NULL, 8, 'kb', 'world:textile/150', 'kb'),
  ('obj:calender_machine', 'has_part', 'obj:calender_roll', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:textile_press', 'has_part', 'obj:pressing_plate', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:warp_beam', 'part_of', 'obj:loom', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:calender_roll', 'part_of', 'obj:calender_machine', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:pressing_plate', 'part_of', 'obj:textile_press', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:textile_dye', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/150', 'kb'),
  ('obj:textile_stencil', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/150', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:textile_winding', 1, 'essential', 'is_a', 'obj:activity', 'текстильное наматывание — наматывание нити или полотна на катушку, навой или другой носитель', 'world:textile/150'),
  ('obj:textile_warping', 1, 'essential', 'is_a', 'obj:activity', 'текстильное снование — подготовка основы из заданного числа параллельных нитей для ткачества', 'world:textile/150'),
  ('obj:textile_sizing', 1, 'essential', 'is_a', 'obj:activity', 'текстильное шлихтование — нанесение на нити основы состава, который повышает их связность и стойкость к истиранию', 'world:textile/150'),
  ('obj:warp_beam', 1, 'essential', 'is_a', 'obj:part', 'ткацкий навой — вал ткацкого станка, на который наматывают подготовленные нити основы', 'world:textile/150'),
  ('obj:textile_roll', 1, 'essential', 'is_a', 'obj:material', 'текстильный рулон — свернутое в рулон полотно для хранения, перевозки или дальнейшей обработки', 'world:textile/150'),
  ('obj:fabric_inspection', 1, 'essential', 'is_a', 'obj:activity', 'текстильный осмотр ткани — визуальная проверка полотна для обнаружения загрязнений, повреждений и дефектов переплетения', 'world:textile/150'),
  ('obj:fabric_control', 1, 'essential', 'is_a', 'obj:activity', 'текстильный контроль ткани — проверка размеров, внешнего вида и свойств полотна по установленным требованиям', 'world:textile/150'),
  ('obj:textile_stacking', 1, 'essential', 'is_a', 'obj:activity', 'текстильный настил — укладывание полотна слоями перед раскроем деталей изделия', 'world:textile/150'),
  ('obj:dye_bath', 1, 'essential', 'is_a', 'obj:device', 'красильная ванна — ёмкость для обработки текстильного материала раствором красителя', 'world:textile/150'),
  ('obj:textile_dye', 1, 'essential', 'is_a', 'obj:material', 'текстильный краситель — вещество, придающее волокну, нити или полотну определённую окраску', 'world:textile/150'),
  ('obj:textile_stencil', 1, 'essential', 'is_a', 'obj:tool', 'текстильный трафарет — шаблон с открытыми участками, через которые красящий состав наносят на полотно', 'world:textile/150'),
  ('obj:stencil_printing', 1, 'essential', 'is_a', 'obj:activity', 'трафаретная текстильная печать — нанесение рисунка на полотно через трафарет', 'world:textile/150'),
  ('obj:calender_machine', 1, 'essential', 'is_a', 'obj:machine', 'каландровая текстильная машина — машина с вращающимися валами для уплотнения и выравнивания полотна', 'world:textile/150'),
  ('obj:calender_roll', 1, 'essential', 'is_a', 'obj:part', 'каландровый вал — вращающаяся деталь каландровой машины, которая прижимает и обрабатывает полотно', 'world:textile/150'),
  ('obj:textile_press', 1, 'essential', 'is_a', 'obj:machine', 'текстильный пресс — машина для формования или уплотнения материала давлением', 'world:textile/150'),
  ('obj:pressing_plate', 1, 'essential', 'is_a', 'obj:part', 'прессовая текстильная плита — плоская деталь пресса, передающая давление на материал', 'world:textile/150'),
  ('obj:textile_warping', 2, 'fact', 'fact', '', 'При сновании нити основы располагают параллельно и наматывают на навой.', 'world:textile/150'),
  ('obj:textile_sizing', 2, 'fact', 'fact', '', 'Шлихтование уменьшает повреждение нитей основы при прохождении через детали ткацкого станка.', 'world:textile/150'),
  ('obj:fabric_inspection', 2, 'fact', 'fact', '', 'Осмотр ткани выполняют до раскроя, чтобы выявить дефекты и отметить пригодные участки.', 'world:textile/150'),
  ('obj:stencil_printing', 2, 'fact', 'fact', '', 'Трафаретная печать позволяет многократно воспроизводить один и тот же рисунок.', 'world:textile/150'),
  ('obj:calender_machine', 2, 'fact', 'fact', '', 'Каландровая текстильная машина изменяет гладкость, плотность и внешний вид полотна механическим воздействием валов.', 'world:textile/150');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.textile', 'obj:textile_winding', 'world:textile/150'),
  ('dom:technology.textile', 'obj:textile_warping', 'world:textile/150'),
  ('dom:technology.textile', 'obj:textile_sizing', 'world:textile/150'),
  ('dom:technology.textile', 'obj:warp_beam', 'world:textile/150'),
  ('dom:technology.textile', 'obj:textile_roll', 'world:textile/150'),
  ('dom:technology.textile', 'obj:fabric_inspection', 'world:textile/150'),
  ('dom:technology.textile', 'obj:fabric_control', 'world:textile/150'),
  ('dom:technology.textile', 'obj:textile_stacking', 'world:textile/150'),
  ('dom:technology.textile', 'obj:dye_bath', 'world:textile/150'),
  ('dom:technology.textile', 'obj:textile_dye', 'world:textile/150'),
  ('dom:technology.textile', 'obj:textile_stencil', 'world:textile/150'),
  ('dom:technology.textile', 'obj:stencil_printing', 'world:textile/150'),
  ('dom:technology.textile', 'obj:calender_machine', 'world:textile/150'),
  ('dom:technology.textile', 'obj:calender_roll', 'world:textile/150'),
  ('dom:technology.textile', 'obj:textile_press', 'world:textile/150'),
  ('dom:technology.textile', 'obj:pressing_plate', 'world:textile/150');
