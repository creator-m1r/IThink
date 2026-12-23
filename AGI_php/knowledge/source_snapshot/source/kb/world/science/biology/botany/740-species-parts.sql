-- Ботаника: дополнительные виды растений, органы и явления.
-- Метка строк — source = 'world:botany/740'.

DELETE FROM rita_concept WHERE source = 'world:botany/740';
DELETE FROM rita_relation WHERE source = 'world:botany/740';
DELETE FROM rita_essence WHERE source = 'world:botany/740';
DELETE FROM rita_domain_member WHERE source = 'world:botany/740';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:botany/740';
DELETE FROM rita_lemma_cand WHERE source = 'world:botany/740';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:horsetail', 'object', 'хвощ', '', '', 'm', 'kb', 'world:botany/740', 'kb', NULL),
  ('obj:clubmoss', 'object', 'плаун', '', '', 'm', 'kb', 'world:botany/740', 'kb', NULL),
  ('obj:liverwort', 'object', 'печёночник', '', '', 'm', 'kb', 'world:botany/740', 'kb', NULL),
  ('obj:angiosperm', 'object', 'растение', 'покрытосеменной', '', 'n', 'kb', 'world:botany/740', 'kb', NULL),
  ('obj:leaf_margin', 'object', 'край', 'листовой', '', 'm', 'kb', 'world:botany/740', 'kb', NULL),
  ('obj:leaf_apex', 'object', 'верхушка', 'листовая', '', 'f', 'kb', 'world:botany/740', 'kb', NULL),
  ('obj:root_cortex', 'object', 'кора', 'корневая', '', 'f', 'kb', 'world:botany/740', 'kb', NULL),
  ('obj:stomatal_pore', 'object', 'пора', 'устьичная', '', 'f', 'kb', 'world:botany/740', 'kb', NULL),
  ('obj:floral_disk', 'object', 'диск', 'цветочный', '', 'm', 'kb', 'world:botany/740', 'kb', NULL),
  ('obj:seed_stalk', 'object', 'ножка', 'семенная', '', 'f', 'kb', 'world:botany/740', 'kb', NULL),
  ('obj:ovary_wall', 'object', 'стенка', 'завязевая', '', 'f', 'kb', 'world:botany/740', 'kb', NULL),
  ('obj:vascular_cambium', 'object', 'камбий', 'сосудистый', '', 'm', 'kb', 'world:botany/740', 'kb', NULL),
  ('obj:secretory_canal', 'object', 'канал', 'выделительный', '', 'm', 'kb', 'world:botany/740', 'kb', NULL),
  ('obj:circumnutation', 'object', 'движение', 'круговое', '', 'n', 'kb', 'world:botany/740', 'kb', NULL),
  ('obj:nyctinasty', 'object', 'настия', 'никтинастическая', '', 'f', 'kb', 'world:botany/740', 'kb', NULL),
  ('obj:thermonasty', 'object', 'настия', 'термонастическая', '', 'f', 'kb', 'world:botany/740', 'kb', NULL),
  ('obj:seed_stratification', 'object', 'стратификация', 'семенная', '', 'f', 'kb', 'world:botany/740', 'kb', NULL),
  ('obj:plant_tissue_culture', 'object', 'культура', 'тканевая растительная', '', 'f', 'kb', 'world:botany/740', 'kb', NULL);

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('настия', 'nom_sg', 'настия', 'world:botany/740'),
  ('пора', 'gen_sg', 'поры', 'world:botany/740');

REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('настия', 'NOUN', 'noun_f', 'f', 0, 'confirmed', 'world:botany/740', 'kb');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:horsetail', 'is_a', 'obj:plant', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:clubmoss', 'is_a', 'obj:plant', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:liverwort', 'is_a', 'obj:plant', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:angiosperm', 'is_a', 'obj:plant', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:leaf_margin', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:leaf_margin', 'part_of', 'obj:leaf', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:leaf_apex', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:leaf_apex', 'part_of', 'obj:leaf', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:root_cortex', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:root_cortex', 'part_of', 'obj:root', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:stomatal_pore', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:stomatal_pore', 'part_of', 'obj:stoma', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:floral_disk', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:floral_disk', 'part_of', 'obj:flower', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:seed_stalk', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:seed_stalk', 'part_of', 'obj:seed', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:ovary_wall', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:ovary_wall', 'part_of', 'obj:ovary', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:vascular_cambium', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:vascular_cambium', 'part_of', 'obj:stem', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:secretory_canal', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:secretory_canal', 'part_of', 'obj:stem', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:circumnutation', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:nyctinasty', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:thermonasty', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:seed_stratification', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/740', 'kb'),
  ('obj:plant_tissue_culture', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/740', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:horsetail', 1, 'essential', 'is_a', 'obj:plant', 'хвощ — споровое растение с членистым стеблем и мутовками боковых ветвей', 'world:botany/740'),
  ('obj:clubmoss', 1, 'essential', 'is_a', 'obj:plant', 'плаун — споровое растение с ползучим стеблем и мелкими листьями', 'world:botany/740'),
  ('obj:liverwort', 1, 'essential', 'is_a', 'obj:plant', 'печёночник — небольшое споровое растение, часто имеющее слоевищное или листостебельное тело', 'world:botany/740'),
  ('obj:angiosperm', 1, 'essential', 'is_a', 'obj:plant', 'покрытосеменное растение — растение, у которого семязачатки находятся внутри завязи цветка', 'world:botany/740'),
  ('obj:leaf_margin', 1, 'essential', 'is_a', 'obj:plant_organ', 'листовой край — боковая граница листовой пластинки', 'world:botany/740'),
  ('obj:leaf_apex', 1, 'essential', 'is_a', 'obj:plant_organ', 'листовая верхушка — концевой участок листовой пластинки, удалённый от основания', 'world:botany/740'),
  ('obj:root_cortex', 1, 'essential', 'is_a', 'obj:plant_organ', 'корневая кора — ткань между ризодермой и центральным цилиндром корня', 'world:botany/740'),
  ('obj:stomatal_pore', 1, 'essential', 'is_a', 'obj:plant_organ', 'устьичная пора — отверстие между замыкающими клетками устьица', 'world:botany/740'),
  ('obj:floral_disk', 1, 'essential', 'is_a', 'obj:plant_organ', 'цветочный диск — часть цветка, часто выделяющая нектар у основания тычинок или завязи', 'world:botany/740'),
  ('obj:seed_stalk', 1, 'essential', 'is_a', 'obj:plant_organ', 'семенная ножка — часть семени, соединяющая его с семяножкой или плацентой', 'world:botany/740'),
  ('obj:ovary_wall', 1, 'essential', 'is_a', 'obj:plant_organ', 'завязевая стенка — стенка завязи, из которой развивается околоплодник', 'world:botany/740'),
  ('obj:vascular_cambium', 1, 'essential', 'is_a', 'obj:plant_organ', 'сосудистый камбий — боковая меристема, образующая вторичную древесину и вторичный луб', 'world:botany/740'),
  ('obj:secretory_canal', 1, 'essential', 'is_a', 'obj:plant_organ', 'выделительный канал — межклеточное пространство растения, в котором накапливается выделяемое вещество', 'world:botany/740'),
  ('obj:circumnutation', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'круговое движение — медленное круговое перемещение верхушки растущего органа растения', 'world:botany/740'),
  ('obj:nyctinasty', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'никтинастическая настия — движение органа растения, связанное с наступлением дня или ночи', 'world:botany/740'),
  ('obj:thermonasty', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'термонастическая настия — движение органа растения в ответ на изменение температуры', 'world:botany/740'),
  ('obj:seed_stratification', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'семенная стратификация — состояние или приём выдерживания семян во влажной среде при заданной температуре для снятия покоя', 'world:botany/740'),
  ('obj:plant_tissue_culture', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'тканевая растительная культура — выращивание клеток или тканей растения на питательной среде в стерильных условиях', 'world:botany/740'),
  ('obj:horsetail', 2, 'fact', 'fact', '', 'Хвощи размножаются спорами.', 'world:botany/740'),
  ('obj:clubmoss', 2, 'fact', 'fact', '', 'Плауны образуют споры в спороносных колосках.', 'world:botany/740'),
  ('obj:liverwort', 2, 'fact', 'fact', '', 'Печёночники обитают преимущественно во влажных местах.', 'world:botany/740'),
  ('obj:angiosperm', 2, 'fact', 'fact', '', 'У покрытосеменных растений после оплодотворения из завязи развивается плод.', 'world:botany/740'),
  ('obj:leaf_margin', 2, 'fact', 'fact', '', 'Край листа бывает цельным, зубчатым или лопастным.', 'world:botany/740'),
  ('obj:leaf_apex', 2, 'fact', 'fact', '', 'Форма листовой верхушки является признаком растения.', 'world:botany/740'),
  ('obj:root_cortex', 2, 'fact', 'fact', '', 'Клетки коровой части корня участвуют в проведении воды к центральному цилиндру.', 'world:botany/740'),
  ('obj:stomatal_pore', 2, 'fact', 'fact', '', 'Размер устьичной поры меняется при работе замыкающих клеток.', 'world:botany/740'),
  ('obj:floral_disk', 2, 'fact', 'fact', '', 'Цветочный диск у некоторых растений выделяет нектар.', 'world:botany/740'),
  ('obj:seed_stalk', 2, 'fact', 'fact', '', 'Через семенную ножку семя соединяется с тканями плода.', 'world:botany/740'),
  ('obj:ovary_wall', 2, 'fact', 'fact', '', 'Завязевая стенка после созревания завязи входит в состав околоплодника.', 'world:botany/740'),
  ('obj:vascular_cambium', 2, 'fact', 'fact', '', 'Сосудистый камбий откладывает древесину внутрь стебля и луб наружу.', 'world:botany/740'),
  ('obj:secretory_canal', 2, 'fact', 'fact', '', 'Выделительный канал может накапливать смолу или эфирное масло.', 'world:botany/740'),
  ('obj:circumnutation', 2, 'fact', 'fact', '', 'Круговое движение заметно у верхушек растущих побегов.', 'world:botany/740'),
  ('obj:nyctinasty', 2, 'fact', 'fact', '', 'Никтинастические движения наблюдаются у листьев и лепестков.', 'world:botany/740'),
  ('obj:thermonasty', 2, 'fact', 'fact', '', 'Термические изменения могут вызывать раскрытие цветков.', 'world:botany/740'),
  ('obj:seed_stratification', 2, 'fact', 'fact', '', 'Холодная стратификация снимает покой семян некоторых растений.', 'world:botany/740'),
  ('obj:plant_tissue_culture', 2, 'fact', 'fact', '', 'Из клеток растения в культуре тканей могут развиваться целые растения.', 'world:botany/740');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:horsetail', 'world:botany/740'),
  ('dom:science.biology.botany', 'obj:clubmoss', 'world:botany/740'),
  ('dom:science.biology.botany', 'obj:liverwort', 'world:botany/740'),
  ('dom:science.biology.botany', 'obj:angiosperm', 'world:botany/740'),
  ('dom:science.biology.botany', 'obj:leaf_margin', 'world:botany/740'),
  ('dom:science.biology.botany', 'obj:leaf_apex', 'world:botany/740'),
  ('dom:science.biology.botany', 'obj:root_cortex', 'world:botany/740'),
  ('dom:science.biology.botany', 'obj:stomatal_pore', 'world:botany/740'),
  ('dom:science.biology.botany', 'obj:floral_disk', 'world:botany/740'),
  ('dom:science.biology.botany', 'obj:seed_stalk', 'world:botany/740'),
  ('dom:science.biology.botany', 'obj:ovary_wall', 'world:botany/740'),
  ('dom:science.biology.botany', 'obj:vascular_cambium', 'world:botany/740'),
  ('dom:science.biology.botany', 'obj:secretory_canal', 'world:botany/740'),
  ('dom:science.biology.botany', 'obj:circumnutation', 'world:botany/740'),
  ('dom:science.biology.botany', 'obj:nyctinasty', 'world:botany/740'),
  ('dom:science.biology.botany', 'obj:thermonasty', 'world:botany/740'),
  ('dom:science.biology.botany', 'obj:seed_stratification', 'world:botany/740'),
  ('dom:science.biology.botany', 'obj:plant_tissue_culture', 'world:botany/740');
