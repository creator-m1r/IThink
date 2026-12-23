-- Ботаника: дополнительные виды и части растений.
-- Метка строк — source = 'world:botany/680'.

DELETE FROM rita_concept WHERE source = 'world:botany/680';
DELETE FROM rita_relation WHERE source = 'world:botany/680';
DELETE FROM rita_essence WHERE source = 'world:botany/680';
DELETE FROM rita_domain_member WHERE source = 'world:botany/680';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:botany/680';
DELETE FROM rita_lemma_cand WHERE source = 'world:botany/680';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:stipule', 'object', 'прилистник', '', '', 'm', 'kb', 'world:botany/680', 'kb', NULL),
  ('obj:calyx', 'object', 'чашечка', '', '', 'f', 'kb', 'world:botany/680', 'kb', NULL),
  ('obj:corolla', 'object', 'венчик', '', '', 'm', 'kb', 'world:botany/680', 'kb', NULL),
  ('obj:carpel', 'object', 'плодолистик', '', '', 'm', 'kb', 'world:botany/680', 'kb', NULL),
  ('obj:receptacle', 'object', 'цветоложе', '', '', 'n', 'kb', 'world:botany/680', 'kb', NULL),
  ('obj:bract', 'object', 'прицветник', '', '', 'm', 'kb', 'world:botany/680', 'kb', NULL),
  ('obj:micropyle', 'object', 'микропиле', '', '', 'n', 'kb', 'world:botany/680', 'kb', NULL),
  ('obj:protonema', 'object', 'протонема', '', '', 'f', 'kb', 'world:botany/680', 'kb', NULL),
  ('obj:endodermis', 'object', 'эндодерма', '', '', 'f', 'kb', 'world:botany/680', 'kb', NULL),
  ('obj:pericycle', 'object', 'перицикл', '', '', 'm', 'kb', 'world:botany/680', 'kb', NULL),
  ('obj:mesophyll', 'object', 'мезофилл', '', '', 'm', 'kb', 'world:botany/680', 'kb', NULL),
  ('obj:tracheid', 'object', 'трахеида', '', '', 'f', 'kb', 'world:botany/680', 'kb', NULL),
  ('obj:sieve_tube', 'object', 'элемент', 'ситовидный', '', 'm', 'kb', 'world:botany/680', 'kb', NULL),
  ('obj:companion_cell', 'object', 'клетка', 'спутница', '', 'f', 'kb', 'world:botany/680', 'kb', NULL),
  ('obj:seed_hilum', 'object', 'рубчик', 'семенной', '', 'm', 'kb', 'world:botany/680', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:stipule', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:stipule', 'part_of', 'obj:leaf', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:calyx', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:calyx', 'part_of', 'obj:flower', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:corolla', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:corolla', 'part_of', 'obj:flower', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:carpel', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:carpel', 'part_of', 'obj:pistil', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:receptacle', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:receptacle', 'part_of', 'obj:flower', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:bract', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:bract', 'part_of', 'obj:shoot_system', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:micropyle', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:micropyle', 'part_of', 'obj:ovule', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:protonema', 'is_a', 'obj:plant', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:protonema', 'part_of', 'obj:gametophyte', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:endodermis', 'is_a', 'obj:tissue', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:endodermis', 'part_of', 'obj:root', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:pericycle', 'is_a', 'obj:tissue', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:pericycle', 'part_of', 'obj:root', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:mesophyll', 'is_a', 'obj:tissue', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:mesophyll', 'part_of', 'obj:leaf', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:tracheid', 'is_a', 'obj:cell', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:tracheid', 'part_of', 'obj:xylem', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:sieve_tube', 'is_a', 'obj:cell', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:sieve_tube', 'part_of', 'obj:phloem', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:companion_cell', 'is_a', 'obj:cell', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:companion_cell', 'part_of', 'obj:phloem', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:seed_hilum', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/680', 'kb'),
  ('obj:seed_hilum', 'part_of', 'obj:seed', NULL, 1, 'kb', 'world:botany/680', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:stipule', 1, 'essential', 'is_a', 'obj:plant_organ', 'Прилистник — боковой вырост основания листа.', 'world:botany/680'),
  ('obj:calyx', 1, 'essential', 'is_a', 'obj:plant_organ', 'Чашечка — совокупность чашелистиков цветка.', 'world:botany/680'),
  ('obj:corolla', 1, 'essential', 'is_a', 'obj:plant_organ', 'Венчик — совокупность лепестков цветка.', 'world:botany/680'),
  ('obj:carpel', 1, 'essential', 'is_a', 'obj:plant_organ', 'Плодолистик — листоподобная часть, образующая пестик или его часть.', 'world:botany/680'),
  ('obj:receptacle', 1, 'essential', 'is_a', 'obj:plant_organ', 'Цветоложе — расширенная часть цветоножки, несущая части цветка.', 'world:botany/680'),
  ('obj:bract', 1, 'essential', 'is_a', 'obj:plant_organ', 'Прицветник — видоизменённый лист у основания цветка или соцветия.', 'world:botany/680'),
  ('obj:micropyle', 1, 'essential', 'is_a', 'obj:plant_organ', 'Микропиле — отверстие в покровах семязачатка.', 'world:botany/680'),
  ('obj:protonema', 1, 'essential', 'is_a', 'obj:plant', 'Протонема — нитчатая начальная стадия гаметофита мха.', 'world:botany/680'),
  ('obj:endodermis', 1, 'essential', 'is_a', 'obj:tissue', 'Эндодерма — внутренний слой клеток первичной коры корня.', 'world:botany/680'),
  ('obj:pericycle', 1, 'essential', 'is_a', 'obj:tissue', 'Перицикл — слой живых клеток внутри эндодермы корня.', 'world:botany/680'),
  ('obj:mesophyll', 1, 'essential', 'is_a', 'obj:tissue', 'Мезофилл — основная фотосинтезирующая ткань листа.', 'world:botany/680'),
  ('obj:tracheid', 1, 'essential', 'is_a', 'obj:cell', 'Трахеида — вытянутая проводящая клетка ксилемы с утолщёнными стенками.', 'world:botany/680'),
  ('obj:sieve_tube', 1, 'essential', 'is_a', 'obj:cell', 'Ситовидный элемент — проводящая клетка флоэмы для перемещения органических веществ.', 'world:botany/680'),
  ('obj:companion_cell', 1, 'essential', 'is_a', 'obj:cell', 'Спутница клетка — живая клетка, связанная с ситовидным элементом флоэмы.', 'world:botany/680'),
  ('obj:seed_hilum', 1, 'essential', 'is_a', 'obj:plant_organ', 'Семенной рубчик — след прикрепления семени к семяножке.', 'world:botany/680');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:calyx', 2, 'fact', 'fact', '', 'Чашечка обычно защищает цветок до распускания.', 'world:botany/680'),
  ('obj:corolla', 2, 'fact', 'fact', '', 'Лепестки венчика часто привлекают опылителей окраской и запахом.', 'world:botany/680'),
  ('obj:mesophyll', 2, 'fact', 'fact', '', 'В мезофилле листа находятся клетки с хлоропластами.', 'world:botany/680'),
  ('obj:tracheid', 2, 'fact', 'fact', '', 'Трахеиды проводят воду и минеральные вещества по ксилеме.', 'world:botany/680'),
  ('obj:sieve_tube', 2, 'fact', 'fact', '', 'Ситовидные элементы проводят растворы органических веществ по флоэме.', 'world:botany/680'),
  ('obj:protonema', 2, 'fact', 'fact', '', 'На протонеме мха образуются почки будущих листостебельных побегов.', 'world:botany/680'),
  ('obj:seed_hilum', 2, 'fact', 'fact', '', 'Через семенной рубчик могут быть заметны сосуды, связывавшие семя с семяножкой.', 'world:botany/680');

REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('микропиле', 'NOUN', 'noun_n', 'n', 0, 'confirmed', 'world:botany/680', 'kb'),
  ('перицикл', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:botany/680', 'kb');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('микропиле', 'nom_sg', 'микропиле', 'world:botany/680');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:stipule', 'world:botany/680'),
  ('dom:science.biology.botany', 'obj:calyx', 'world:botany/680'),
  ('dom:science.biology.botany', 'obj:corolla', 'world:botany/680'),
  ('dom:science.biology.botany', 'obj:carpel', 'world:botany/680'),
  ('dom:science.biology.botany', 'obj:receptacle', 'world:botany/680'),
  ('dom:science.biology.botany', 'obj:bract', 'world:botany/680'),
  ('dom:science.biology.botany', 'obj:micropyle', 'world:botany/680'),
  ('dom:science.biology.botany', 'obj:protonema', 'world:botany/680'),
  ('dom:science.biology.botany', 'obj:endodermis', 'world:botany/680'),
  ('dom:science.biology.botany', 'obj:pericycle', 'world:botany/680'),
  ('dom:science.biology.botany', 'obj:mesophyll', 'world:botany/680'),
  ('dom:science.biology.botany', 'obj:tracheid', 'world:botany/680'),
  ('dom:science.biology.botany', 'obj:sieve_tube', 'world:botany/680'),
  ('dom:science.biology.botany', 'obj:companion_cell', 'world:botany/680'),
  ('dom:science.biology.botany', 'obj:seed_hilum', 'world:botany/680');
