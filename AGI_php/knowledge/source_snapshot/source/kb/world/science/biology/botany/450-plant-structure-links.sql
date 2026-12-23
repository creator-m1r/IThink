-- Ботаника: дополнительные связи между частями и функциями растений.
-- Метка строк — source = 'world:botany/450'.

DELETE FROM rita_relation WHERE source = 'world:botany/450';
DELETE FROM rita_essence WHERE source = 'world:botany/450';
DELETE FROM rita_domain_member WHERE source = 'world:botany/450';
DELETE FROM rita_measure WHERE source = 'world:botany/450';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:flower', 'has_part', 'obj:petal', NULL, 3, 'kb', 'world:botany/450', 'kb'),
  ('obj:flower', 'has_part', 'obj:sepal', NULL, 4, 'kb', 'world:botany/450', 'kb'),
  ('obj:flower', 'has_part', 'obj:nectary', NULL, 5, 'kb', 'world:botany/450', 'kb'),
  ('obj:flower', 'has_part', 'obj:flower_stalk', NULL, 6, 'kb', 'world:botany/450', 'kb'),
  ('obj:pistil', 'has_part', 'obj:ovary', NULL, 1, 'kb', 'world:botany/450', 'kb'),
  ('obj:pistil', 'has_part', 'obj:stigma', NULL, 2, 'kb', 'world:botany/450', 'kb'),
  ('obj:pistil', 'has_part', 'obj:style', NULL, 3, 'kb', 'world:botany/450', 'kb'),
  ('obj:stamen', 'has_part', 'obj:anther', NULL, 1, 'kb', 'world:botany/450', 'kb'),
  ('obj:anther', 'has_part', 'obj:pollen_sac', NULL, 1, 'kb', 'world:botany/450', 'kb'),
  ('obj:root', 'has_part', 'obj:root_cap', NULL, 1, 'kb', 'world:botany/450', 'kb'),
  ('obj:root', 'has_part', 'obj:root_hair', NULL, 2, 'kb', 'world:botany/450', 'kb'),
  ('obj:leaf', 'has_part', 'obj:petiole', NULL, 1, 'kb', 'world:botany/450', 'kb'),
  ('obj:leaf', 'has_part', 'obj:lamina', NULL, 2, 'kb', 'world:botany/450', 'kb'),
  ('obj:leaf', 'has_part', 'obj:leaf_vein', NULL, 3, 'kb', 'world:botany/450', 'kb'),
  ('obj:sporangium', 'has_part', 'obj:spore', NULL, 1, 'kb', 'world:botany/450', 'kb'),
  ('obj:stoma', 'has_part', 'obj:guard_cell', NULL, 1, 'kb', 'world:botany/450', 'kb'),
  ('obj:xylem', 'made_of', 'obj:cell', NULL, 1, 'kb', 'world:botany/450', 'kb'),
  ('obj:phloem', 'made_of', 'obj:cell', NULL, 1, 'kb', 'world:botany/450', 'kb'),
  ('obj:epidermis', 'made_of', 'obj:cell', NULL, 1, 'kb', 'world:botany/450', 'kb'),
  ('obj:petiole', 'made_of', 'obj:cell', NULL, 1, 'kb', 'world:botany/450', 'kb'),
  ('obj:leaf_vein', 'made_of', 'obj:cell', NULL, 1, 'kb', 'world:botany/450', 'kb'),
  ('obj:seed_coat', 'made_of', 'obj:cell', NULL, 1, 'kb', 'world:botany/450', 'kb'),
  ('obj:root_cap', 'part_of', 'obj:root', NULL, 1, 'kb', 'world:botany/450', 'kb'),
  ('obj:flower_stalk', 'made_of', 'obj:cell', NULL, 1, 'kb', 'world:botany/450', 'kb'),
  ('obj:phloem', 'can', 'act:flow', NULL, 1, 'kb', 'world:botany/450', 'kb'),
  ('obj:vascular_bundle', 'can', 'act:flow', NULL, 1, 'kb', 'world:botany/450', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:pine', 'height', 'высота взрослого дерева', 40, 1, 'м', 'примерно для сосны обыкновенной; зависит от условий', 'kb', 'world:botany/450');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:flower', 4, 'fact', 'fact', '', 'Цветок обычно включает околоцветник, тычинки и пестик.', 'world:botany/450'),
  ('obj:root', 4, 'fact', 'fact', '', 'Корень имеет корневую верхушку, зоны роста и всасывания.', 'world:botany/450'),
  ('obj:leaf', 4, 'fact', 'fact', '', 'Листовая пластинка соединяется со стеблем черешком.', 'world:botany/450'),
  ('obj:stamen', 4, 'fact', 'fact', '', 'Тычинка образует пыльцу в пыльнике.', 'world:botany/450'),
  ('obj:pistil', 4, 'fact', 'fact', '', 'Пестик принимает пыльцу рыльцем и содержит семязачатки в завязи.', 'world:botany/450'),
  ('obj:sporangium', 4, 'fact', 'fact', '', 'Спорангий защищает и образует споры.', 'world:botany/450'),
  ('obj:phloem', 4, 'fact', 'fact', '', 'Флоэма переносит органические вещества между источниками и потребителями.', 'world:botany/450'),
  ('obj:vascular_bundle', 4, 'fact', 'fact', '', 'Проводящий пучок объединяет ксилему и флоэму.', 'world:botany/450'),
  ('obj:seed_coat', 3, 'fact', 'fact', '', 'Семенная оболочка нужна, чтобы защищать зародыш от повреждений и высыхания.', 'world:botany/450'),
  ('obj:chlorophyll', 3, 'fact', 'fact', '', 'Хлорофилл нужен для поглощения света при фотосинтезе.', 'world:botany/450'),
  ('obj:xylem', 3, 'fact', 'fact', '', 'Ксилема нужна для переноса воды и минеральных веществ от корней вверх.', 'world:botany/450'),
  ('obj:root', 5, 'fact', 'fact', '', 'Корень поглощает воду, чтобы растение получало воду и минеральные вещества.', 'world:botany/450'),
  ('obj:xylem', 4, 'fact', 'fact', '', 'После поглощения корнем вода переносится по ксилеме вверх.', 'world:botany/450'),
  ('obj:lamina', 3, 'fact', 'fact', '', 'Листовая пластинка улавливает свет и осуществляет фотосинтез.', 'world:botany/450'),
  ('obj:rhizoid', 3, 'fact', 'fact', '', 'Ризоид нужен мху, чтобы прикрепляться к субстрату.', 'world:botany/450'),
  ('obj:starch_grain', 3, 'fact', 'fact', '', 'Крахмальное зерно хранит запас крахмала внутри растительной клетки.', 'world:botany/450'),
  ('obj:flower', 5, 'fact', 'fact', '', 'Цветок состоит из лепестков, чашелистиков, тычинок, пестика, нектарника и цветоножки.', 'world:botany/450');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:flower', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:petal', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:sepal', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:nectary', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:flower_stalk', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:pistil', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:ovary', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:stigma', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:style', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:stamen', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:anther', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:pollen_sac', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:root', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:root_cap', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:root_hair', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:leaf', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:petiole', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:lamina', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:leaf_vein', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:sporangium', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:spore', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:stoma', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:guard_cell', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:xylem', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:phloem', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:epidermis', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:cell', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:vascular_bundle', 'world:botany/450'),
  ('dom:science.biology.botany', 'obj:seed_coat', 'world:botany/450');
