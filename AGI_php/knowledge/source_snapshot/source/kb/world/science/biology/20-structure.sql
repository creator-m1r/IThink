-- Биология: строение растений и клетки — органы растения (корень, стебель, лист, цветок, семя), органеллы клетки
-- (ядро, хлоропласт, вакуоль), молекула ДНК, ген, фотосинтез и наследственность.
-- Метка строк — source = 'world:biology/20'.
-- Источники: Encyclopaedia Britannica, статьи «root», «flower», «seed», «gene», «photosynthesis», «cell».

DELETE FROM rita_concept WHERE source = 'world:biology/20';
DELETE FROM rita_relation WHERE source = 'world:biology/20';
DELETE FROM rita_essence WHERE source = 'world:biology/20';
DELETE FROM rita_domain_member WHERE source = 'world:biology/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:plant_organ', 'object', 'орган', '', 'растение:gen_sg', 'm', 'kb', 'world:biology/20', 'kb', NULL),
  ('obj:root', 'object', 'корень', '', '', 'm', 'kb', 'world:biology/20', 'kb', NULL),
  ('obj:stem', 'object', 'стебель', '', '', 'm', 'kb', 'world:biology/20', 'kb', NULL),
  ('obj:flower', 'object', 'цветок', '', '', 'm', 'kb', 'world:biology/20', 'kb', NULL),
  ('obj:seed', 'object', 'семя', '', '', 'n', 'kb', 'world:biology/20', 'kb', NULL),
  ('obj:organelle', 'object', 'органелла', '', '', 'f', 'kb', 'world:biology/20', 'kb', NULL),
  ('obj:nucleus', 'object', 'ядро', '', 'клетка:gen_sg', 'n', 'kb', 'world:biology/20', 'kb', NULL),
  ('obj:chloroplast', 'object', 'хлоропласт', '', '', 'm', 'kb', 'world:biology/20', 'kb', NULL),
  ('obj:vacuole', 'object', 'вакуоль', '', '', 'f', 'kb', 'world:biology/20', 'kb', NULL),
  ('obj:dna', 'object', 'молекула', '', 'ДНК', 'f', 'kb', 'world:biology/20', 'kb', NULL),
  ('obj:gene', 'object', 'ген', '', '', 'm', 'kb', 'world:biology/20', 'kb', NULL),
  ('obj:photosynthesis', 'object', 'фотосинтез', '', '', 'm', 'kb', 'world:biology/20', 'kb', NULL),
  ('obj:heredity', 'object', 'наследственность', '', '', 'f', 'kb', 'world:biology/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:plant_organ', 'is_a', 'obj:organ', NULL, 1, 'kb', 'world:biology/20', 'kb'),
  ('obj:root', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:biology/20', 'kb'),
  ('obj:stem', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:biology/20', 'kb'),
  ('obj:flower', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:biology/20', 'kb'),
  ('obj:seed', 'is_a', 'obj:living_unit', NULL, 1, 'kb', 'world:biology/20', 'kb'),
  ('obj:plant', 'has_part', 'obj:root', NULL, 1, 'kb', 'world:biology/20', 'kb'),
  ('obj:plant', 'has_part', 'obj:stem', NULL, 2, 'kb', 'world:biology/20', 'kb'),
  ('obj:plant', 'has_part', 'obj:flower', NULL, 4, 'kb', 'world:biology/20', 'kb'),
  ('obj:plant', 'has_part', 'obj:seed', NULL, 5, 'kb', 'world:biology/20', 'kb'),
  ('obj:organelle', 'is_a', 'obj:living_unit', NULL, 1, 'kb', 'world:biology/20', 'kb'),
  ('obj:organelle', 'part_of', 'obj:cell', NULL, 1, 'kb', 'world:biology/20', 'kb'),
  ('obj:nucleus', 'is_a', 'obj:organelle', NULL, 1, 'kb', 'world:biology/20', 'kb'),
  ('obj:chloroplast', 'is_a', 'obj:organelle', NULL, 1, 'kb', 'world:biology/20', 'kb'),
  ('obj:vacuole', 'is_a', 'obj:organelle', NULL, 1, 'kb', 'world:biology/20', 'kb'),
  ('obj:cell', 'has_part', 'obj:nucleus', NULL, 1, 'kb', 'world:biology/20', 'kb'),
  ('obj:dna', 'is_a', 'obj:molecule', NULL, 1, 'kb', 'world:biology/20', 'kb'),
  ('obj:gene', 'is_a', 'obj:matter', NULL, 1, 'kb', 'world:biology/20', 'kb'),
  ('obj:gene', 'part_of', 'obj:dna', NULL, 1, 'kb', 'world:biology/20', 'kb'),
  ('obj:photosynthesis', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:biology/20', 'kb'),
  ('obj:heredity', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:biology/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:plant_organ', 1, 'essential', 'is_a', 'obj:organ', 'орган растения — часть растения, которая выполняет в нём определённую работу', 'world:biology/20'),
  ('obj:root', 1, 'essential', 'is_a', 'obj:plant_organ', 'корень — орган растения, обычно закрепляющий его в почве и поглощающий воду и минеральные вещества', 'world:biology/20'),
  ('obj:root', 2, 'fact', 'fact', '', 'У некоторых растений корни уходят в почву на много метров.', 'world:biology/20'),
  ('obj:stem', 1, 'essential', 'is_a', 'obj:plant_organ', 'стебель — орган растения, который держит листья и цветки и проводит воду и питательные вещества', 'world:biology/20'),
  ('obj:stem', 2, 'fact', 'fact', '', 'По стеблю вода и минеральные вещества поступают от корней к листьям, а органические вещества перемещаются между органами растения.', 'world:biology/20'),
  ('obj:flower', 1, 'essential', 'is_a', 'obj:plant_organ', 'цветок — орган полового размножения цветкового растения, из которого после оплодотворения обычно развивается плод с семенами', 'world:biology/20'),
  ('obj:flower', 2, 'fact', 'fact', '', 'Цветки многих растений привлекают насекомых, которые переносят пыльцу.', 'world:biology/20'),
  ('obj:seed', 1, 'essential', 'is_a', 'obj:living_unit', 'семя — образование семенного растения, содержащее зародыш, из которого при прорастании развивается новое растение', 'world:biology/20'),
  ('obj:seed', 2, 'fact', 'fact', '', 'Семя содержит запас питательных веществ для молодого растения.', 'world:biology/20'),
  ('obj:organelle', 1, 'essential', 'part_of', 'obj:cell', 'органелла — постоянная часть клетки, которая выполняет в ней определённую работу', 'world:biology/20'),
  ('obj:nucleus', 1, 'essential', 'is_a', 'obj:organelle', 'ядро клетки — органелла эукариотической клетки, содержащая основную часть её ДНК и участвующая в регуляции её работы', 'world:biology/20'),
  ('obj:nucleus', 2, 'fact', 'fact', '', 'У бактерий оформленного клеточного ядра нет.', 'world:biology/20'),
  ('obj:chloroplast', 1, 'essential', 'is_a', 'obj:organelle', 'хлоропласт — органелла клеток растений и водорослей, в которой идёт фотосинтез', 'world:biology/20'),
  ('obj:chloroplast', 2, 'fact', 'fact', '', 'Зелёный цвет хлоропластам придаёт хлорофилл.', 'world:biology/20'),
  ('obj:vacuole', 1, 'essential', 'is_a', 'obj:organelle', 'вакуоль — ограниченная мембраной полость клетки, участвующая в хранении веществ и других процессах', 'world:biology/20'),
  ('obj:dna', 1, 'essential', 'is_a', 'obj:molecule', 'молекула ДНК — длинная молекула, в которой записана наследственная информация организма', 'world:biology/20'),
  ('obj:dna', 2, 'fact', 'fact', '', 'У эукариот ДНК содержится не только в ядре, но и в митохондриях, а у растений и водорослей также в хлоропластах.', 'world:biology/20'),
  ('obj:gene', 1, 'essential', 'is_a', 'obj:matter', 'ген — участок ДНК, содержащий информацию для образования функционального продукта: РНК или белка', 'world:biology/20'),
  ('obj:gene', 2, 'fact', 'fact', '', 'Гены передаются от родителей потомкам.', 'world:biology/20'),
  ('obj:photosynthesis', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'фотосинтез — процесс, в котором зелёные растения на свету образуют питательные вещества из воды и углекислого газа и выделяют кислород', 'world:biology/20'),
  ('obj:photosynthesis', 2, 'fact', 'fact', '', 'У растений фотосинтез идёт в хлоропластах; некоторые бактерии также способны к фотосинтезу.', 'world:biology/20'),
  ('obj:heredity', 1, 'essential', 'is_a', 'prop:property', 'наследственность — свойство живых организмов передавать потомкам свои признаки', 'world:biology/20'),
  ('obj:heredity', 2, 'fact', 'fact', '', 'Наследственная информация записана в молекулах ДНК.', 'world:biology/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology', 'obj:plant', 'world:biology/20'),
  ('dom:science.biology', 'obj:leaf', 'world:biology/20'),
  ('dom:science.biology', 'obj:plant_organ', 'world:biology/20'),
  ('dom:science.biology', 'obj:root', 'world:biology/20'),
  ('dom:science.biology', 'obj:stem', 'world:biology/20'),
  ('dom:science.biology', 'obj:flower', 'world:biology/20'),
  ('dom:science.biology', 'obj:seed', 'world:biology/20'),
  ('dom:science.biology', 'obj:cell', 'world:biology/20'),
  ('dom:science.biology', 'obj:organelle', 'world:biology/20'),
  ('dom:science.biology', 'obj:nucleus', 'world:biology/20'),
  ('dom:science.biology', 'obj:chloroplast', 'world:biology/20'),
  ('dom:science.biology', 'obj:vacuole', 'world:biology/20'),
  ('dom:science.biology', 'obj:dna', 'world:biology/20'),
  ('dom:science.biology', 'obj:gene', 'world:biology/20'),
  ('dom:science.biology', 'obj:photosynthesis', 'world:biology/20'),
  ('dom:science.biology', 'obj:heredity', 'world:biology/20');
