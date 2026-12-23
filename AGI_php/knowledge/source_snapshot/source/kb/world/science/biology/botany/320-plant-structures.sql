-- Ботаника: основные структуры растения и процессы, которые нужны для понимания питания,
-- роста и размножения растений. Метка строк — source = 'world:botany/320'.
-- Источники: Большая российская энциклопедия, статьи «Устьице», «Ксилема», «Флоэма»,
-- «Меристема», «Соцветие», «Тычинка», «Пестик», «Пыльца», «Семязачаток»;
-- учебник биологии для 6 класса, разделы о строении и жизнедеятельности растений.

DELETE FROM rita_concept WHERE source = 'world:botany/320';
DELETE FROM rita_relation WHERE source = 'world:botany/320';
DELETE FROM rita_essence WHERE source = 'world:botany/320';
DELETE FROM rita_domain_member WHERE source = 'world:botany/320';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:stoma', 'object', 'устьице', '', '', 'n', 'kb', 'world:botany/320', 'kb', NULL),
  ('obj:guard_cell', 'object', 'клетка', 'замыкающий', '', 'f', 'kb', 'world:botany/320', 'kb', NULL),
  ('obj:chlorophyll', 'object', 'хлорофилл', '', '', 'm', 'kb', 'world:botany/320', 'kb', NULL),
  ('obj:xylem', 'object', 'ксилема', '', '', 'f', 'kb', 'world:botany/320', 'kb', NULL),
  ('obj:phloem', 'object', 'флоэма', '', '', 'f', 'kb', 'world:botany/320', 'kb', NULL),
  ('obj:root_hair', 'object', 'волосок', 'корневой', '', 'm', 'kb', 'world:botany/320', 'kb', NULL),
  ('obj:meristem', 'object', 'меристема', '', '', 'f', 'kb', 'world:botany/320', 'kb', NULL),
  ('obj:bud', 'object', 'почка', 'растительный', '', 'f', 'kb', 'world:botany/320', 'kb', NULL),
  ('obj:inflorescence', 'object', 'соцветие', '', '', 'n', 'kb', 'world:botany/320', 'kb', NULL),
  ('obj:stamen', 'object', 'тычинка', '', '', 'f', 'kb', 'world:botany/320', 'kb', NULL),
  ('obj:pistil', 'object', 'пестик', '', '', 'm', 'kb', 'world:botany/320', 'kb', NULL),
  ('obj:pollen', 'object', 'пыльца', '', '', 'f', 'kb', 'world:botany/320', 'kb', NULL),
  ('obj:ovule', 'object', 'семязачаток', '', '', 'm', 'kb', 'world:botany/320', 'kb', NULL),
  ('obj:transpiration', 'object', 'транспирация', '', '', 'f', 'kb', 'world:botany/320', 'kb', NULL),
  ('obj:vegetative_propagation', 'object', 'размножение', 'вегетативный', '', 'n', 'kb', 'world:botany/320', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:stoma', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/320', 'kb'),
  ('obj:guard_cell', 'is_a', 'obj:cell', NULL, 1, 'kb', 'world:botany/320', 'kb'),
  ('obj:chlorophyll', 'is_a', 'obj:molecule', NULL, 1, 'kb', 'world:botany/320', 'kb'),
  ('obj:xylem', 'is_a', 'obj:tissue', NULL, 1, 'kb', 'world:botany/320', 'kb'),
  ('obj:phloem', 'is_a', 'obj:tissue', NULL, 1, 'kb', 'world:botany/320', 'kb'),
  ('obj:root_hair', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/320', 'kb'),
  ('obj:meristem', 'is_a', 'obj:tissue', NULL, 1, 'kb', 'world:botany/320', 'kb'),
  ('obj:bud', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/320', 'kb'),
  ('obj:inflorescence', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/320', 'kb'),
  ('obj:stamen', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/320', 'kb'),
  ('obj:pistil', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/320', 'kb'),
  ('obj:pollen', 'is_a', 'obj:living_unit', NULL, 1, 'kb', 'world:botany/320', 'kb'),
  ('obj:ovule', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/320', 'kb'),
  ('obj:transpiration', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/320', 'kb'),
  ('obj:vegetative_propagation', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/320', 'kb'),
  ('obj:flower', 'has_part', 'obj:stamen', NULL, 1, 'kb', 'world:botany/320', 'kb'),
  ('obj:flower', 'has_part', 'obj:pistil', NULL, 2, 'kb', 'world:botany/320', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:stoma', 1, 'essential', 'is_a', 'obj:plant_organ', 'устьице — пора в покровной ткани листа или другого органа, через которую растение обменивается газами и испаряет воду', 'world:botany/320'),
  ('obj:stoma', 2, 'fact', 'fact', '', 'Размер устьичной поры регулируют две замыкающие клетки.', 'world:botany/320'),
  ('obj:guard_cell', 1, 'essential', 'is_a', 'obj:cell', 'замыкающая клетка — клетка, которая окружает устьичную пору и регулирует её открывание', 'world:botany/320'),
  ('obj:guard_cell', 2, 'fact', 'fact', '', 'При изменении содержания воды замыкающие клетки меняют форму и размер устьичной поры.', 'world:botany/320'),
  ('obj:chlorophyll', 1, 'essential', 'is_a', 'obj:molecule', 'хлорофилл — зелёный пигмент растений и водорослей, поглощающий свет для фотосинтеза', 'world:botany/320'),
  ('obj:chlorophyll', 2, 'fact', 'fact', '', 'Хлорофилл поглощает главным образом красный и синий свет, поэтому отражённый зелёный свет делает листья зелёными.', 'world:botany/320'),
  ('obj:xylem', 1, 'essential', 'is_a', 'obj:tissue', 'ксилема — проводящая ткань растения, по которой вода и минеральные вещества движутся от корней вверх', 'world:botany/320'),
  ('obj:xylem', 2, 'fact', 'fact', '', 'Основу ксилемы составляют в основном мёртвые проводящие элементы с полыми стенками.', 'world:botany/320'),
  ('obj:phloem', 1, 'essential', 'is_a', 'obj:tissue', 'флоэма — проводящая ткань растения, по которой органические вещества перемещаются от листьев к другим органам', 'world:botany/320'),
  ('obj:phloem', 2, 'fact', 'fact', '', 'По флоэме сахароза может двигаться как вверх, так и вниз в зависимости от места образования и потребления.', 'world:botany/320'),
  ('obj:root_hair', 1, 'essential', 'is_a', 'obj:plant_organ', 'корневой волосок — тонкий вырост клетки корня, увеличивающий поверхность поглощения воды и минеральных веществ', 'world:botany/320'),
  ('obj:root_hair', 2, 'fact', 'fact', '', 'Корневые волоски находятся в зоне всасывания молодого корня.', 'world:botany/320'),
  ('obj:meristem', 1, 'essential', 'is_a', 'obj:tissue', 'меристема — образовательная ткань растения, клетки которой делятся и обеспечивают рост', 'world:botany/320'),
  ('obj:meristem', 2, 'fact', 'fact', '', 'Верхушечные меристемы находятся на концах побегов и корней.', 'world:botany/320'),
  ('obj:bud', 1, 'essential', 'is_a', 'obj:plant_organ', 'растительная почка — зачаточный побег с укороченным стеблем и зачатками листьев или цветков', 'world:botany/320'),
  ('obj:bud', 2, 'fact', 'fact', '', 'Из вегетативной почки развивается побег с листьями, а из цветочной почки — цветок или соцветие.', 'world:botany/320'),
  ('obj:inflorescence', 1, 'essential', 'is_a', 'obj:plant_organ', 'соцветие — группа цветков, расположенных на общей оси или системе осей', 'world:botany/320'),
  ('obj:inflorescence', 2, 'fact', 'fact', '', 'Соцветие может повышать заметность цветков для опылителей и облегчать перенос пыльцы.', 'world:botany/320'),
  ('obj:stamen', 1, 'essential', 'is_a', 'obj:plant_organ', 'тычинка — мужской орган цветка, состоящий обычно из тычиночной нити и пыльника, где образуется пыльца', 'world:botany/320'),
  ('obj:stamen', 2, 'fact', 'fact', '', 'Пыльники раскрываются и высвобождают пыльцу при созревании.', 'world:botany/320'),
  ('obj:pistil', 1, 'essential', 'is_a', 'obj:plant_organ', 'пестик — женский орган цветка, включающий рыльце, столбик и завязь', 'world:botany/320'),
  ('obj:pistil', 2, 'fact', 'fact', '', 'В завязи пестика находятся семязачатки.', 'world:botany/320'),
  ('obj:pollen', 1, 'essential', 'is_a', 'obj:living_unit', 'пыльца — совокупность пыльцевых зёрен, в которых развивается мужской гаметофит семенного растения', 'world:botany/320'),
  ('obj:pollen', 2, 'fact', 'fact', '', 'Пыльцевые зёрна переносятся ветром, водой или животными-опылителями.', 'world:botany/320'),
  ('obj:ovule', 1, 'essential', 'is_a', 'obj:plant_organ', 'семязачаток — структура семенного растения, из которой после оплодотворения развивается семя', 'world:botany/320'),
  ('obj:ovule', 2, 'fact', 'fact', '', 'У цветковых растений семязачатки находятся внутри завязи пестика.', 'world:botany/320'),
  ('obj:transpiration', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'транспирация — испарение воды растением, главным образом через устьица листьев', 'world:botany/320'),
  ('obj:transpiration', 2, 'fact', 'fact', '', 'Транспирация помогает поддерживать движение воды от корней к листьям.', 'world:botany/320'),
  ('obj:vegetative_propagation', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'вегетативное размножение — образование нового растения из вегетативного органа или его части без слияния гамет', 'world:botany/320'),
  ('obj:vegetative_propagation', 2, 'fact', 'fact', '', 'Вегетативное размножение возможно с помощью клубней, луковиц, корневищ, черенков и других частей растения.', 'world:botany/320');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:stoma', 'world:botany/320'),
  ('dom:science.biology.botany', 'obj:guard_cell', 'world:botany/320'),
  ('dom:science.biology.botany', 'obj:chlorophyll', 'world:botany/320'),
  ('dom:science.biology.botany', 'obj:xylem', 'world:botany/320'),
  ('dom:science.biology.botany', 'obj:phloem', 'world:botany/320'),
  ('dom:science.biology.botany', 'obj:root_hair', 'world:botany/320'),
  ('dom:science.biology.botany', 'obj:meristem', 'world:botany/320'),
  ('dom:science.biology.botany', 'obj:bud', 'world:botany/320'),
  ('dom:science.biology.botany', 'obj:inflorescence', 'world:botany/320'),
  ('dom:science.biology.botany', 'obj:stamen', 'world:botany/320'),
  ('dom:science.biology.botany', 'obj:pistil', 'world:botany/320'),
  ('dom:science.biology.botany', 'obj:pollen', 'world:botany/320'),
  ('dom:science.biology.botany', 'obj:ovule', 'world:botany/320'),
  ('dom:science.biology.botany', 'obj:transpiration', 'world:botany/320'),
  ('dom:science.biology.botany', 'obj:vegetative_propagation', 'world:botany/320');
