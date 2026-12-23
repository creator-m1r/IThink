-- Ботаника: части цветка, спорообразующие структуры и органы листа и корня.
-- Метка строк — source = 'world:botany/370'.
-- Источники: Большая российская энциклопедия, статьи «Цветок», «Спорангий», «Папоротники»;
-- учебник биологии для 6 класса, разделы о цветке, листе и корне.

DELETE FROM rita_concept WHERE source = 'world:botany/370';
DELETE FROM rita_relation WHERE source = 'world:botany/370';
DELETE FROM rita_essence WHERE source = 'world:botany/370';
DELETE FROM rita_domain_member WHERE source = 'world:botany/370';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:petal', 'object', 'лепесток', '', '', 'm', 'kb', 'world:botany/370', 'kb', NULL),
  ('obj:sepal', 'object', 'чашелистик', '', '', 'm', 'kb', 'world:botany/370', 'kb', NULL),
  ('obj:ovary', 'object', 'завязь', '', '', 'f', 'kb', 'world:botany/370', 'kb', NULL),
  ('obj:stigma', 'object', 'рыльце', '', '', 'n', 'kb', 'world:botany/370', 'kb', NULL),
  ('obj:style', 'object', 'столбик', 'пестичный', '', 'm', 'kb', 'world:botany/370', 'kb', NULL),
  ('obj:anther', 'object', 'пыльник', '', '', 'm', 'kb', 'world:botany/370', 'kb', NULL),
  ('obj:pollen_sac', 'object', 'мешок', 'пыльцевой', '', 'm', 'kb', 'world:botany/370', 'kb', NULL),
  ('obj:nectary', 'object', 'нектарник', '', '', 'm', 'kb', 'world:botany/370', 'kb', NULL),
  ('obj:flower_stalk', 'object', 'цветоножка', '', '', 'f', 'kb', 'world:botany/370', 'kb', NULL),
  ('obj:spore', 'object', 'спора', '', '', 'f', 'kb', 'world:botany/370', 'kb', NULL),
  ('obj:sporangium', 'object', 'спорангий', '', '', 'm', 'kb', 'world:botany/370', 'kb', NULL),
  ('obj:gametophyte', 'object', 'гаметофит', '', '', 'm', 'kb', 'world:botany/370', 'kb', NULL),
  ('obj:sporophyte', 'object', 'спорофит', '', '', 'm', 'kb', 'world:botany/370', 'kb', NULL),
  ('obj:root_cap', 'object', 'чехлик', 'корневой', '', 'm', 'kb', 'world:botany/370', 'kb', NULL),
  ('obj:leaf_vein', 'object', 'жилка', 'листовой', '', 'f', 'kb', 'world:botany/370', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:petal', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:petal', 'part_of', 'obj:flower', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:sepal', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:sepal', 'part_of', 'obj:flower', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:ovary', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:ovary', 'part_of', 'obj:pistil', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:stigma', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:stigma', 'part_of', 'obj:pistil', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:style', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:style', 'part_of', 'obj:pistil', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:anther', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:anther', 'part_of', 'obj:stamen', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:pollen_sac', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:pollen_sac', 'part_of', 'obj:anther', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:nectary', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:nectary', 'part_of', 'obj:flower', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:flower_stalk', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:flower_stalk', 'part_of', 'obj:shoot_system', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:spore', 'is_a', 'obj:living_unit', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:sporangium', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:sporangium', 'has_part', 'obj:spore', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:gametophyte', 'is_a', 'obj:plant', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:sporophyte', 'is_a', 'obj:plant', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:root_cap', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:root_cap', 'part_of', 'obj:root', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:leaf_vein', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/370', 'kb'),
  ('obj:leaf_vein', 'part_of', 'obj:leaf', NULL, 1, 'kb', 'world:botany/370', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:petal', 1, 'essential', 'is_a', 'obj:plant_organ', 'Лепесток — орган цветка, обычно окружающий тычинки и пестик.', 'world:botany/370'),
  ('obj:petal', 2, 'fact', 'fact', '', 'Лепестки часто имеют яркую окраску и привлекают опылителей.', 'world:botany/370'),
  ('obj:sepal', 1, 'essential', 'is_a', 'obj:plant_organ', 'Чашелистик — наружный орган цветка, защищающий бутон.', 'world:botany/370'),
  ('obj:sepal', 2, 'fact', 'fact', '', 'Совокупность чашелистиков образует чашечку цветка.', 'world:botany/370'),
  ('obj:ovary', 1, 'essential', 'is_a', 'obj:plant_organ', 'Завязь — часть пестика, содержащая семязачатки.', 'world:botany/370'),
  ('obj:ovary', 2, 'fact', 'fact', '', 'После оплодотворения из завязи обычно развивается плод.', 'world:botany/370'),
  ('obj:stigma', 1, 'essential', 'is_a', 'obj:plant_organ', 'Рыльце — верхняя часть пестика, принимающая пыльцу.', 'world:botany/370'),
  ('obj:stigma', 2, 'fact', 'fact', '', 'Поверхность рыльца часто покрыта липким веществом.', 'world:botany/370'),
  ('obj:style', 1, 'essential', 'is_a', 'obj:plant_organ', 'Пестичный столбик — часть пестика между рыльцем и завязью.', 'world:botany/370'),
  ('obj:style', 2, 'fact', 'fact', '', 'Через пестичный столбик растёт пыльцевая трубка.', 'world:botany/370'),
  ('obj:anther', 1, 'essential', 'is_a', 'obj:plant_organ', 'Пыльник — верхняя часть тычинки, в которой образуется пыльца.', 'world:botany/370'),
  ('obj:anther', 2, 'fact', 'fact', '', 'Пыльник обычно состоит из двух половинок.', 'world:botany/370'),
  ('obj:pollen_sac', 1, 'essential', 'is_a', 'obj:plant_organ', 'Пыльцевой мешок — часть пыльника, где формируются пыльцевые зёрна.', 'world:botany/370'),
  ('obj:pollen_sac', 2, 'fact', 'fact', '', 'В зрелом пыльцевом мешке пыльца освобождается при его вскрытии.', 'world:botany/370'),
  ('obj:nectary', 1, 'essential', 'is_a', 'obj:plant_organ', 'Нектарник — орган цветка, выделяющий нектар.', 'world:botany/370'),
  ('obj:nectary', 2, 'fact', 'fact', '', 'Нектар служит пищей некоторым опылителям.', 'world:botany/370'),
  ('obj:flower_stalk', 1, 'essential', 'is_a', 'obj:plant_organ', 'Цветоножка — орган, соединяющий цветок со стеблем или соцветием.', 'world:botany/370'),
  ('obj:flower_stalk', 2, 'fact', 'fact', '', 'На цветоножке могут находиться мелкие листочки.', 'world:botany/370'),
  ('obj:spore', 1, 'essential', 'is_a', 'obj:living_unit', 'Спора — клетка, служащая для размножения или расселения некоторых растений и грибов.', 'world:botany/370'),
  ('obj:spore', 2, 'fact', 'fact', '', 'Спора может прорасти без слияния с другой клеткой.', 'world:botany/370'),
  ('obj:sporangium', 1, 'essential', 'is_a', 'obj:plant_organ', 'Спорангий — орган, в котором образуются споры.', 'world:botany/370'),
  ('obj:sporangium', 2, 'fact', 'fact', '', 'У папоротников спорангии часто собраны в группы на нижней стороне листа.', 'world:botany/370'),
  ('obj:gametophyte', 1, 'essential', 'is_a', 'obj:plant', 'Гаметофит — поколение растения, образующее гаметы.', 'world:botany/370'),
  ('obj:gametophyte', 2, 'fact', 'fact', '', 'Гаметофит сменяется спорофитом в жизненном цикле растений.', 'world:botany/370'),
  ('obj:sporophyte', 1, 'essential', 'is_a', 'obj:plant', 'Спорофит — поколение растения, образующее споры.', 'world:botany/370'),
  ('obj:sporophyte', 2, 'fact', 'fact', '', 'У цветковых растений спорофит является основным видимым поколением.', 'world:botany/370'),
  ('obj:root_cap', 1, 'essential', 'is_a', 'obj:plant_organ', 'Корневой чехлик — покров корня, защищающий его верхушку при росте в почве.', 'world:botany/370'),
  ('obj:root_cap', 2, 'fact', 'fact', '', 'Клетки корневого чехлика постепенно слущиваются и заменяются новыми.', 'world:botany/370'),
  ('obj:leaf_vein', 1, 'essential', 'is_a', 'obj:plant_organ', 'Листовая жилка — проводящая часть листа, содержащая сосудистые пучки.', 'world:botany/370'),
  ('obj:leaf_vein', 2, 'fact', 'fact', '', 'Листовые жилки проводят воду к тканям листа и отводят органические вещества.', 'world:botany/370');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:petal', 3, 'fact', 'fact', '', 'У многих цветков лепестки образуют венчик.', 'world:botany/370'),
  ('obj:sepal', 3, 'fact', 'fact', '', 'Чашелистики могут быть зелёными и фотосинтезировать.', 'world:botany/370'),
  ('obj:ovary', 3, 'fact', 'fact', '', 'Внутри завязи находятся одна или несколько камер.', 'world:botany/370'),
  ('obj:stigma', 3, 'fact', 'fact', '', 'На рыльце пыльцевое зерно удерживается и прорастает.', 'world:botany/370'),
  ('obj:style', 3, 'fact', 'fact', '', 'У некоторых растений столбик пестика короткий или отсутствует.', 'world:botany/370'),
  ('obj:anther', 3, 'fact', 'fact', '', 'При созревании пыльник раскрывается и высыпает пыльцу.', 'world:botany/370'),
  ('obj:pollen_sac', 3, 'fact', 'fact', '', 'Пыльцевые мешки расположены внутри пыльника.', 'world:botany/370'),
  ('obj:nectary', 3, 'fact', 'fact', '', 'Нектарники бывают цветочными и внецветочными.', 'world:botany/370'),
  ('obj:flower_stalk', 3, 'fact', 'fact', '', 'Цветоножка проводит воду и растворённые вещества к цветку.', 'world:botany/370'),
  ('obj:spore', 3, 'fact', 'fact', '', 'Споры обычно меньше семян и не содержат зародыша цветкового растения.', 'world:botany/370'),
  ('obj:sporangium', 3, 'fact', 'fact', '', 'Стенка спорангия защищает развивающиеся споры.', 'world:botany/370'),
  ('obj:gametophyte', 3, 'fact', 'fact', '', 'Гаметофит развивается из споры.', 'world:botany/370'),
  ('obj:sporophyte', 3, 'fact', 'fact', '', 'Спорофит развивается из зиготы.', 'world:botany/370'),
  ('obj:root_cap', 3, 'fact', 'fact', '', 'Корневой чехлик воспринимает направление действия силы тяжести.', 'world:botany/370'),
  ('obj:leaf_vein', 3, 'fact', 'fact', '', 'Крупные жилки разветвляются на более мелкие.', 'world:botany/370');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:petal', 'world:botany/370'),
  ('dom:science.biology.botany', 'obj:sepal', 'world:botany/370'),
  ('dom:science.biology.botany', 'obj:ovary', 'world:botany/370'),
  ('dom:science.biology.botany', 'obj:stigma', 'world:botany/370'),
  ('dom:science.biology.botany', 'obj:style', 'world:botany/370'),
  ('dom:science.biology.botany', 'obj:anther', 'world:botany/370'),
  ('dom:science.biology.botany', 'obj:pollen_sac', 'world:botany/370'),
  ('dom:science.biology.botany', 'obj:nectary', 'world:botany/370'),
  ('dom:science.biology.botany', 'obj:flower_stalk', 'world:botany/370'),
  ('dom:science.biology.botany', 'obj:spore', 'world:botany/370'),
  ('dom:science.biology.botany', 'obj:sporangium', 'world:botany/370'),
  ('dom:science.biology.botany', 'obj:gametophyte', 'world:botany/370'),
  ('dom:science.biology.botany', 'obj:sporophyte', 'world:botany/370'),
  ('dom:science.biology.botany', 'obj:root_cap', 'world:botany/370'),
  ('dom:science.biology.botany', 'obj:leaf_vein', 'world:botany/370');
