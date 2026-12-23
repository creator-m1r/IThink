-- Анатомия и физиология: новые понятия — позвонок, грудина, таз, полости тела,
-- бронхиола, синапс, рецептор, мышечное волокно, ткани и типы мышц. Справочно,
-- без назначений. Источники: Большая российская энциклопедия, статьи «Позвонок»,
-- «Грудина», «Таз», «Бронхиолы», «Синапс», «Рецепторы», «Мышечная ткань»;
-- учебник анатомии и физиологии человека. Метка строк — source = 'world:anatomy/210'.

DELETE FROM rita_concept WHERE source = 'world:anatomy/210';
DELETE FROM rita_relation WHERE source = 'world:anatomy/210';
DELETE FROM rita_essence WHERE source = 'world:anatomy/210';
DELETE FROM rita_domain_member WHERE source = 'world:anatomy/210';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:vertebra', 'object', 'позвонок', '', '', 'm', 'kb', 'world:anatomy/210', 'kb', NULL),
  ('obj:sternum', 'object', 'грудина', '', '', 'f', 'kb', 'world:anatomy/210', 'kb', NULL),
  ('obj:pelvis', 'object', 'таз', '', '', 'm', 'kb', 'world:anatomy/210', 'kb', NULL),
  ('obj:thoracic_cavity', 'object', 'полость', 'грудной', '', 'f', 'kb', 'world:anatomy/210', 'kb', NULL),
  ('obj:abdominal_cavity', 'object', 'полость', 'брюшной', '', 'f', 'kb', 'world:anatomy/210', 'kb', NULL),
  ('obj:pelvic_cavity', 'object', 'полость', 'тазовый', '', 'f', 'kb', 'world:anatomy/210', 'kb', NULL),
  ('obj:bronchiole', 'object', 'бронхиола', '', '', 'f', 'kb', 'world:anatomy/210', 'kb', NULL),
  ('obj:synapse', 'object', 'синапс', '', '', 'm', 'kb', 'world:anatomy/210', 'kb', NULL),
  ('obj:receptor', 'object', 'рецептор', '', '', 'm', 'kb', 'world:anatomy/210', 'kb', NULL),
  ('obj:muscle_fiber', 'object', 'волокно', 'мышечный', '', 'n', 'kb', 'world:anatomy/210', 'kb', NULL),
  ('obj:epithelial_tissue', 'object', 'ткань', 'эпителиальный', '', 'f', 'kb', 'world:anatomy/210', 'kb', NULL),
  ('obj:connective_tissue', 'object', 'ткань', 'соединительный', '', 'f', 'kb', 'world:anatomy/210', 'kb', NULL),
  ('obj:smooth_muscle', 'object', 'мышца', 'гладкий', '', 'f', 'kb', 'world:anatomy/210', 'kb', NULL),
  ('obj:cardiac_muscle', 'object', 'мышца', 'сердечный', '', 'f', 'kb', 'world:anatomy/210', 'kb', NULL),
  ('obj:skeletal_muscle', 'object', 'мышца', 'скелетный', '', 'f', 'kb', 'world:anatomy/210', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:vertebra', 'is_a', 'obj:body_part', NULL, 1, 'kb', 'world:anatomy/210', 'kb'),
  ('obj:sternum', 'is_a', 'obj:body_part', NULL, 1, 'kb', 'world:anatomy/210', 'kb'),
  ('obj:pelvis', 'is_a', 'obj:body_part', NULL, 1, 'kb', 'world:anatomy/210', 'kb'),
  ('obj:thoracic_cavity', 'is_a', 'obj:body_part', NULL, 1, 'kb', 'world:anatomy/210', 'kb'),
  ('obj:abdominal_cavity', 'is_a', 'obj:body_part', NULL, 1, 'kb', 'world:anatomy/210', 'kb'),
  ('obj:pelvic_cavity', 'is_a', 'obj:body_part', NULL, 1, 'kb', 'world:anatomy/210', 'kb'),
  ('obj:bronchiole', 'is_a', 'obj:organ', NULL, 1, 'kb', 'world:anatomy/210', 'kb'),
  ('obj:synapse', 'is_a', 'obj:body_part', NULL, 1, 'kb', 'world:anatomy/210', 'kb'),
  ('obj:receptor', 'is_a', 'obj:body_part', NULL, 1, 'kb', 'world:anatomy/210', 'kb'),
  ('obj:muscle_fiber', 'is_a', 'obj:tissue', NULL, 1, 'kb', 'world:anatomy/210', 'kb'),
  ('obj:epithelial_tissue', 'is_a', 'obj:tissue', NULL, 1, 'kb', 'world:anatomy/210', 'kb'),
  ('obj:connective_tissue', 'is_a', 'obj:tissue', NULL, 1, 'kb', 'world:anatomy/210', 'kb'),
  ('obj:smooth_muscle', 'is_a', 'obj:muscle', NULL, 1, 'kb', 'world:anatomy/210', 'kb'),
  ('obj:cardiac_muscle', 'is_a', 'obj:muscle', NULL, 1, 'kb', 'world:anatomy/210', 'kb'),
  ('obj:skeletal_muscle', 'is_a', 'obj:muscle', NULL, 1, 'kb', 'world:anatomy/210', 'kb'),
  ('obj:spine', 'has_part', 'obj:vertebra', NULL, 1, 'kb', 'world:anatomy/210', 'kb'),
  ('obj:musculoskeletal_system', 'has_part', 'obj:sternum', 1, 6, 'kb', 'world:anatomy/210', 'kb'),
  ('obj:musculoskeletal_system', 'has_part', 'obj:pelvis', 1, 7, 'kb', 'world:anatomy/210', 'kb'),
  ('obj:thoracic_cavity', 'has_part', 'obj:lung', 2, 1, 'kb', 'world:anatomy/210', 'kb'),
  ('obj:respiratory_system', 'has_part', 'obj:bronchiole', NULL, 8, 'kb', 'world:anatomy/210', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:vertebra', 1, 'essential', 'is_a', 'obj:body_part', 'позвонок — отдельная костная или хрящевая часть позвоночника', 'world:anatomy/210'),
  ('obj:vertebra', 2, 'fact', 'fact', '', 'Позвонки соединяются между собой и образуют позвоночный столб.', 'world:anatomy/210'),
  ('obj:sternum', 1, 'essential', 'is_a', 'obj:body_part', 'грудина — плоская кость передней стенки грудной клетки', 'world:anatomy/210'),
  ('obj:sternum', 2, 'fact', 'fact', '', 'К грудине прикрепляются ключицы и некоторые рёбра.', 'world:anatomy/210'),
  ('obj:pelvis', 1, 'essential', 'is_a', 'obj:body_part', 'таз — костное кольцо, соединяющее позвоночник с нижними конечностями', 'world:anatomy/210'),
  ('obj:pelvis', 2, 'fact', 'fact', '', 'Таз поддерживает органы нижней части брюшной полости.', 'world:anatomy/210'),
  ('obj:thoracic_cavity', 1, 'essential', 'is_a', 'obj:body_part', 'грудная полость — пространство внутри грудной клетки, где находятся сердце и лёгкие', 'world:anatomy/210'),
  ('obj:thoracic_cavity', 2, 'fact', 'fact', '', 'Диафрагма отделяет грудную полость от брюшной полости.', 'world:anatomy/210'),
  ('obj:abdominal_cavity', 1, 'essential', 'is_a', 'obj:body_part', 'брюшная полость — пространство между диафрагмой и тазом, где расположены многие органы пищеварения', 'world:anatomy/210'),
  ('obj:abdominal_cavity', 2, 'fact', 'fact', '', 'В брюшной полости находятся желудок, кишечник, печень и поджелудочная железа.', 'world:anatomy/210'),
  ('obj:pelvic_cavity', 1, 'essential', 'is_a', 'obj:body_part', 'тазовая полость — нижняя часть полости тела внутри таза', 'world:anatomy/210'),
  ('obj:pelvic_cavity', 2, 'fact', 'fact', '', 'В тазовой полости расположены мочевой пузырь и конечные отделы кишечника.', 'world:anatomy/210'),
  ('obj:bronchiole', 1, 'essential', 'is_a', 'obj:organ', 'бронхиола — мелкая ветвь бронхиального дерева, проводящая воздух к альвеолам', 'world:anatomy/210'),
  ('obj:bronchiole', 2, 'fact', 'fact', '', 'Бронхиолы переходят в альвеолярные ходы и не имеют хрящевых колец.', 'world:anatomy/210'),
  ('obj:synapse', 1, 'essential', 'is_a', 'obj:body_part', 'синапс — место контакта, через которое сигнал передаётся между нервными клетками или клеткой и мышцей', 'world:anatomy/210'),
  ('obj:synapse', 2, 'fact', 'fact', '', 'Передача сигнала через большинство синапсов происходит с помощью химических веществ.', 'world:anatomy/210'),
  ('obj:receptor', 1, 'essential', 'is_a', 'obj:body_part', 'рецептор — чувствительная структура, которая воспринимает изменение во внешней или внутренней среде', 'world:anatomy/210'),
  ('obj:receptor', 2, 'fact', 'fact', '', 'Рецепторы воспринимают свет, звук, давление, температуру и химические вещества.', 'world:anatomy/210'),
  ('obj:muscle_fiber', 1, 'essential', 'is_a', 'obj:tissue', 'мышечное волокно — удлинённая клетка мышечной ткани, способная сокращаться', 'world:anatomy/210'),
  ('obj:muscle_fiber', 2, 'fact', 'fact', '', 'Мышечные волокна объединяются в пучки и образуют мышцу.', 'world:anatomy/210'),
  ('obj:epithelial_tissue', 1, 'essential', 'is_a', 'obj:tissue', 'эпителиальная ткань — ткань из плотно прилегающих клеток, покрывающая поверхности тела и выстилающая органы', 'world:anatomy/210'),
  ('obj:epithelial_tissue', 2, 'fact', 'fact', '', 'Эпителиальная ткань защищает поверхность и может участвовать в выделении и всасывании веществ.', 'world:anatomy/210'),
  ('obj:connective_tissue', 1, 'essential', 'is_a', 'obj:tissue', 'соединительная ткань — ткань, клетки которой разделены межклеточным веществом и поддерживают, соединяют или питают другие ткани', 'world:anatomy/210'),
  ('obj:connective_tissue', 2, 'fact', 'fact', '', 'К соединительным тканям относят костную, хрящевую, жировую и рыхлую ткани.', 'world:anatomy/210'),
  ('obj:smooth_muscle', 1, 'essential', 'is_a', 'obj:muscle', 'гладкая мышца — мышца стенок внутренних органов и сосудов, работающая независимо от воли человека', 'world:anatomy/210'),
  ('obj:smooth_muscle', 2, 'fact', 'fact', '', 'Гладкие мышцы помогают продвигать содержимое по пищеварительному тракту.', 'world:anatomy/210'),
  ('obj:cardiac_muscle', 1, 'essential', 'is_a', 'obj:muscle', 'сердечная мышца — мышечная ткань сердца, которая ритмично сокращается', 'world:anatomy/210'),
  ('obj:cardiac_muscle', 2, 'fact', 'fact', '', 'Сердечная мышца сокращается автоматически и образует основную стенку сердца.', 'world:anatomy/210'),
  ('obj:skeletal_muscle', 1, 'essential', 'is_a', 'obj:muscle', 'скелетная мышца — мышца, прикреплённая к костям и обеспечивающая произвольные движения', 'world:anatomy/210'),
  ('obj:skeletal_muscle', 2, 'fact', 'fact', '', 'Скелетные мышцы сокращаются под управлением нервной системы.', 'world:anatomy/210');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.medicine.anatomy', 'obj:vertebra', 'world:anatomy/210'),
  ('dom:science.medicine.anatomy', 'obj:sternum', 'world:anatomy/210'),
  ('dom:science.medicine.anatomy', 'obj:pelvis', 'world:anatomy/210'),
  ('dom:science.medicine.anatomy', 'obj:thoracic_cavity', 'world:anatomy/210'),
  ('dom:science.medicine.anatomy', 'obj:abdominal_cavity', 'world:anatomy/210'),
  ('dom:science.medicine.anatomy', 'obj:pelvic_cavity', 'world:anatomy/210'),
  ('dom:science.medicine.anatomy', 'obj:bronchiole', 'world:anatomy/210'),
  ('dom:science.medicine.anatomy', 'obj:synapse', 'world:anatomy/210'),
  ('dom:science.medicine.anatomy', 'obj:receptor', 'world:anatomy/210'),
  ('dom:science.medicine.anatomy', 'obj:muscle_fiber', 'world:anatomy/210'),
  ('dom:science.medicine.anatomy', 'obj:epithelial_tissue', 'world:anatomy/210'),
  ('dom:science.medicine.anatomy', 'obj:connective_tissue', 'world:anatomy/210'),
  ('dom:science.medicine.anatomy', 'obj:smooth_muscle', 'world:anatomy/210'),
  ('dom:science.medicine.anatomy', 'obj:cardiac_muscle', 'world:anatomy/210'),
  ('dom:science.medicine.anatomy', 'obj:skeletal_muscle', 'world:anatomy/210');
