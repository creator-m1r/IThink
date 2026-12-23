-- Ботаника: значения и связи дополнительных органов цветка и корня.
-- Метка строк — source = 'world:botany/810'.

DELETE FROM rita_relation WHERE source = 'world:botany/810';
DELETE FROM rita_essence WHERE source = 'world:botany/810';
DELETE FROM rita_domain_member WHERE source = 'world:botany/810';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:botany/810';
DELETE FROM rita_lemma_cand WHERE source = 'world:botany/810';

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('гравитропизм', 'nom_sg', 'гравитропизм', 'world:botany/810');

REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('гравитропизм', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:botany/810', 'kb');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:stipule', 'has_quality', 'obj:length', NULL, 1, 'kb', 'world:botany/810', 'kb'),
  ('obj:stipule', 'made_of', 'obj:tissue', NULL, 2, 'kb', 'world:botany/810', 'kb'),
  ('obj:carpel', 'has_part', 'obj:ovule', NULL, 1, 'kb', 'world:botany/810', 'kb'),
  ('obj:carpel', 'has_quality', 'obj:length', NULL, 2, 'kb', 'world:botany/810', 'kb'),
  ('obj:carpel', 'has_prop', 'prop:alive', NULL, 3, 'kb', 'world:botany/810', 'kb'),
  ('obj:receptacle', 'has_quality', 'obj:length', NULL, 1, 'kb', 'world:botany/810', 'kb'),
  ('obj:receptacle', 'has_prop', 'prop:alive', NULL, 2, 'kb', 'world:botany/810', 'kb'),
  ('obj:bract', 'has_quality', 'obj:length', NULL, 1, 'kb', 'world:botany/810', 'kb'),
  ('obj:bract', 'has_prop', 'prop:alive', NULL, 2, 'kb', 'world:botany/810', 'kb'),
  ('obj:micropyle', 'has_quality', 'obj:length', NULL, 1, 'kb', 'world:botany/810', 'kb'),
  ('obj:micropyle', 'has_prop', 'prop:alive', NULL, 2, 'kb', 'world:botany/810', 'kb'),
  ('obj:endodermis', 'made_of', 'obj:cell', NULL, 1, 'kb', 'world:botany/810', 'kb'),
  ('obj:endodermis', 'has_prop', 'prop:alive', NULL, 2, 'kb', 'world:botany/810', 'kb'),
  ('obj:pericycle', 'made_of', 'obj:cell', NULL, 1, 'kb', 'world:botany/810', 'kb'),
  ('obj:pericycle', 'has_prop', 'prop:alive', NULL, 2, 'kb', 'world:botany/810', 'kb'),
  ('obj:pericycle', 'can', 'act:grow', NULL, 3, 'kb', 'world:botany/810', 'kb'),
  ('obj:companion_cell', 'has_prop', 'prop:alive', NULL, 1, 'kb', 'world:botany/810', 'kb'),
  ('obj:companion_cell', 'can', 'act:breathe', NULL, 2, 'kb', 'world:botany/810', 'kb'),
  ('obj:leaf', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/810', 'kb'),
  ('obj:root', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/810', 'kb'),
  ('obj:seed', 'is_a', 'obj:living_unit', NULL, 1, 'kb', 'world:botany/810', 'kb'),
  ('obj:flower', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/810', 'kb'),
  ('obj:leaf', 'has_part', 'obj:petiole', NULL, 1, 'kb', 'world:botany/810', 'kb'),
  ('obj:leaf', 'has_part', 'obj:lamina', NULL, 2, 'kb', 'world:botany/810', 'kb'),
  ('obj:leaf', 'has_part', 'obj:stoma', NULL, 3, 'kb', 'world:botany/810', 'kb'),
  ('obj:root', 'has_part', 'obj:root_hair', NULL, 1, 'kb', 'world:botany/810', 'kb'),
  ('obj:seed', 'has_part', 'obj:seed_coat', NULL, 1, 'kb', 'world:botany/810', 'kb'),
  ('obj:seed', 'has_part', 'obj:cotyledon', NULL, 2, 'kb', 'world:botany/810', 'kb'),
  ('obj:seed', 'has_part', 'obj:plant_embryo', NULL, 3, 'kb', 'world:botany/810', 'kb'),
  ('obj:seed', 'has_part', 'obj:endosperm', NULL, 4, 'kb', 'world:botany/810', 'kb'),
  ('obj:flower', 'has_part', 'obj:stamen', NULL, 1, 'kb', 'world:botany/810', 'kb'),
  ('obj:flower', 'has_part', 'obj:pistil', NULL, 2, 'kb', 'world:botany/810', 'kb'),
  ('obj:flower', 'has_part', 'obj:petal', NULL, 3, 'kb', 'world:botany/810', 'kb'),
  ('obj:flower', 'has_part', 'obj:sepal', NULL, 4, 'kb', 'world:botany/810', 'kb'),
  ('obj:flower', 'has_part', 'obj:nectary', NULL, 5, 'kb', 'world:botany/810', 'kb'),
  ('obj:flower', 'has_part', 'obj:flower_stalk', NULL, 6, 'kb', 'world:botany/810', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:stipule', 2, 'fact', 'fact', '', 'Прилистник располагается у основания листа.', 'world:botany/810'),
  ('obj:carpel', 2, 'fact', 'fact', '', 'Плодолистик несёт семязачатки или образует часть пестика.', 'world:botany/810'),
  ('obj:receptacle', 2, 'fact', 'fact', '', 'Цветоложе прикрепляет части цветка к цветоножке.', 'world:botany/810'),
  ('obj:bract', 2, 'fact', 'fact', '', 'Прицветник находится у основания цветка или соцветия.', 'world:botany/810'),
  ('obj:micropyle', 2, 'fact', 'fact', '', 'Микропиле находится в покровах семязачатка.', 'world:botany/810'),
  ('obj:endodermis', 2, 'fact', 'fact', '', 'Эндодерма отделяет первичную кору корня от центрального цилиндра.', 'world:botany/810'),
  ('obj:pericycle', 2, 'fact', 'fact', '', 'Из перицикла могут развиваться боковые корни.', 'world:botany/810'),
  ('obj:companion_cell', 2, 'fact', 'fact', '', 'Клетка-спутница поддерживает работу соседнего ситовидного элемента.', 'world:botany/810'),
  ('obj:stipule', 1, 'essential', 'is_a', 'obj:plant_organ', 'прилистник — боковой вырост основания листа', 'world:botany/810'),
  ('obj:gravitropism', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'гравитропизм — направленный рост органа растения под действием силы тяжести', 'world:botany/810'),
  ('obj:periderm', 1, 'essential', 'is_a', 'obj:tissue', 'перидерма — покровная ткань вторичного органа растения, состоящая из пробки, пробкового камбия и феллодермы', 'world:botany/810'),
  ('obj:leaf', 1, 'essential', 'is_a', 'obj:plant_organ', 'лист — орган растения, осуществляющий фотосинтез, газообмен и испарение воды', 'world:botany/810'),
  ('obj:root', 1, 'essential', 'is_a', 'obj:plant_organ', 'корень — орган растения, закрепляющий его в почве и поглощающий воду и минеральные вещества', 'world:botany/810'),
  ('obj:seed', 1, 'essential', 'is_a', 'obj:living_unit', 'семя — образование семенного растения, содержащее зародыш и служащее для размножения', 'world:botany/810'),
  ('obj:flower', 1, 'essential', 'is_a', 'obj:plant_organ', 'цветок — орган полового размножения цветкового растения', 'world:botany/810'),
  ('obj:lamina', 1, 'essential', 'is_a', 'obj:plant_organ', 'листовая пластинка — расширенная плоская часть листа, улавливающая свет и осуществляющая фотосинтез', 'world:botany/810'),
  ('obj:rhizoid', 1, 'essential', 'is_a', 'obj:plant_organ', 'ризоид — нитевидный вырост мха, прикрепляющий растение к субстрату', 'world:botany/810'),
  ('obj:starch_grain', 1, 'essential', 'is_a', 'obj:material', 'крахмальное зерно — частица запаса крахмала внутри растительной клетки', 'world:botany/810'),
  ('obj:leaf', 6, 'fact', 'fact', '', 'Лист осуществляет фотосинтез, газообмен и испарение воды.', 'world:botany/810'),
  ('obj:root', 6, 'fact', 'fact', '', 'Корень нужен для закрепления растения в почве и поглощения воды и минеральных веществ.', 'world:botany/810'),
  ('obj:seed', 6, 'fact', 'fact', '', 'Семя содержит зародыш и служит для размножения растения.', 'world:botany/810'),
  ('obj:flower', 6, 'fact', 'fact', '', 'Цветок состоит из тычинки, пестика, лепестков, чашелистиков, нектарника и цветоножки.', 'world:botany/810'),
  ('obj:lamina', 6, 'fact', 'fact', '', 'Листовая пластинка улавливает свет и осуществляет фотосинтез.', 'world:botany/810'),
  ('obj:rhizoid', 6, 'fact', 'fact', '', 'Ризоид нужен мху, чтобы прикрепляться к субстрату.', 'world:botany/810'),
  ('obj:starch_grain', 6, 'fact', 'fact', '', 'Крахмальное зерно хранит запас крахмала внутри растительной клетки.', 'world:botany/810');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:stipule', 'world:botany/810'),
  ('dom:science.biology.botany', 'obj:carpel', 'world:botany/810'),
  ('dom:science.biology.botany', 'obj:receptacle', 'world:botany/810'),
  ('dom:science.biology.botany', 'obj:bract', 'world:botany/810'),
  ('dom:science.biology.botany', 'obj:micropyle', 'world:botany/810'),
  ('dom:science.biology.botany', 'obj:endodermis', 'world:botany/810'),
  ('dom:science.biology.botany', 'obj:pericycle', 'world:botany/810'),
  ('dom:science.biology.botany', 'obj:companion_cell', 'world:botany/810');
