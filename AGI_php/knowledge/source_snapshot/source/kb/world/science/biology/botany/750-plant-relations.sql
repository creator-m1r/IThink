-- Ботаника: дополнительные значения и связи органов, растений и процессов.
-- Метка строк — source = 'world:botany/750'.

DELETE FROM rita_relation WHERE source = 'world:botany/750';
DELETE FROM rita_essence WHERE source = 'world:botany/750';
DELETE FROM rita_domain_member WHERE source = 'world:botany/750';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:horsetail', 'has_part', 'obj:stem', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:horsetail', 'has_part', 'obj:spore', NULL, 2, 'kb', 'world:botany/750', 'kb'),
  ('obj:horsetail', 'has_prop', 'prop:alive', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:clubmoss', 'has_part', 'obj:spore', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:clubmoss', 'has_prop', 'prop:alive', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:liverwort', 'has_part', 'obj:rhizoid', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:liverwort', 'has_prop', 'prop:alive', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:angiosperm', 'has_part', 'obj:flower', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:angiosperm', 'has_part', 'obj:fruit', NULL, 2, 'kb', 'world:botany/750', 'kb'),
  ('obj:angiosperm', 'has_part', 'obj:seed', NULL, 3, 'kb', 'world:botany/750', 'kb'),
  ('obj:leaf_margin', 'has_quality', 'obj:length', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:leaf_apex', 'has_quality', 'obj:length', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:root_cortex', 'made_of', 'obj:tissue', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:stomatal_pore', 'can', 'act:breathe', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:floral_disk', 'has_part', 'obj:flower', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:seed_stalk', 'has_quality', 'obj:length', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:ovary_wall', 'made_of', 'obj:tissue', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:vascular_cambium', 'made_of', 'obj:tissue', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:vascular_cambium', 'can', 'act:grow', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:secretory_canal', 'made_of', 'obj:tissue', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:seed_stratification', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:plant_tissue_culture', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:horsetail', 'disjoint', 'obj:flowering_plant', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:clubmoss', 'disjoint', 'obj:flowering_plant', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:liverwort', 'disjoint', 'obj:flowering_plant', NULL, 1, 'kb', 'world:botany/750', 'kb'),
  ('obj:spore', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:botany/750', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:horsetail', 3, 'fact', 'fact', '', 'У хвоща споры образуются в спороносных колосках.', 'world:botany/750'),
  ('obj:clubmoss', 3, 'fact', 'fact', '', 'У плауна спороносные колоски обычно находятся на концах побегов.', 'world:botany/750'),
  ('obj:liverwort', 3, 'fact', 'fact', '', 'Ризоиды печёночника прикрепляют его к субстрату.', 'world:botany/750'),
  ('obj:angiosperm', 3, 'fact', 'fact', '', 'Семязачатки покрытосеменного растения развиваются внутри завязи.', 'world:botany/750'),
  ('obj:leaf_margin', 3, 'fact', 'fact', '', 'По краю листовой пластинки можно различать виды листьев.', 'world:botany/750'),
  ('obj:leaf_apex', 3, 'fact', 'fact', '', 'Листовая верхушка может быть округлой, острой или заострённой.', 'world:botany/750'),
  ('obj:root_cortex', 3, 'fact', 'fact', '', 'Корневая кора проводит воду от наружных тканей к центральному цилиндру.', 'world:botany/750'),
  ('obj:stomatal_pore', 3, 'fact', 'fact', '', 'Через устьичную пору происходит газообмен листа.', 'world:botany/750'),
  ('obj:floral_disk', 3, 'fact', 'fact', '', 'Цветочный диск может располагаться между тычинками и завязью.', 'world:botany/750'),
  ('obj:seed_stalk', 3, 'fact', 'fact', '', 'Семенная ножка снабжает развивающееся семя веществами.', 'world:botany/750'),
  ('obj:ovary_wall', 3, 'fact', 'fact', '', 'Завязевая стенка превращается в часть околоплодника.', 'world:botany/750'),
  ('obj:vascular_cambium', 3, 'fact', 'fact', '', 'Деятельность сосудистого камбия увеличивает толщину стебля.', 'world:botany/750'),
  ('obj:secretory_canal', 3, 'fact', 'fact', '', 'Стенки выделительного канала образованы живыми клетками растения.', 'world:botany/750'),
  ('obj:circumnutation', 3, 'fact', 'fact', '', 'Круговое движение связано с неодинаковым ростом сторон растущего органа.', 'world:botany/750'),
  ('obj:nyctinasty', 3, 'fact', 'fact', '', 'Никтинастия может изменять положение листьев с наступлением темноты.', 'world:botany/750'),
  ('obj:thermonasty', 3, 'fact', 'fact', '', 'Термонастия может изменять положение лепестков при изменении температуры.', 'world:botany/750'),
  ('obj:seed_stratification', 3, 'fact', 'fact', '', 'Стратификация имитирует сезонное воздействие холода на семена.', 'world:botany/750'),
  ('obj:plant_tissue_culture', 3, 'fact', 'fact', '', 'Культура растительной ткани позволяет размножать растения из небольших частей.', 'world:botany/750');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:horsetail', 'world:botany/750'),
  ('dom:science.biology.botany', 'obj:clubmoss', 'world:botany/750'),
  ('dom:science.biology.botany', 'obj:liverwort', 'world:botany/750'),
  ('dom:science.biology.botany', 'obj:angiosperm', 'world:botany/750'),
  ('dom:science.biology.botany', 'obj:leaf_margin', 'world:botany/750'),
  ('dom:science.biology.botany', 'obj:leaf_apex', 'world:botany/750'),
  ('dom:science.biology.botany', 'obj:root_cortex', 'world:botany/750'),
  ('dom:science.biology.botany', 'obj:stomatal_pore', 'world:botany/750'),
  ('dom:science.biology.botany', 'obj:floral_disk', 'world:botany/750'),
  ('dom:science.biology.botany', 'obj:seed_stalk', 'world:botany/750'),
  ('dom:science.biology.botany', 'obj:ovary_wall', 'world:botany/750'),
  ('dom:science.biology.botany', 'obj:vascular_cambium', 'world:botany/750'),
  ('dom:science.biology.botany', 'obj:secretory_canal', 'world:botany/750'),
  ('dom:science.biology.botany', 'obj:circumnutation', 'world:botany/750'),
  ('dom:science.biology.botany', 'obj:nyctinasty', 'world:botany/750'),
  ('dom:science.biology.botany', 'obj:thermonasty', 'world:botany/750'),
  ('dom:science.biology.botany', 'obj:seed_stratification', 'world:botany/750'),
  ('dom:science.biology.botany', 'obj:plant_tissue_culture', 'world:botany/750');
