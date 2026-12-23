-- Ботаника: связи органов, защитных признаков и причинные цепи стрессовых процессов.
-- Метка строк — source = 'world:botany/760'.
-- Источники: Большая российская энциклопедия, статьи «Растение», «Устьице», «Микориза», «Аллелопатия»; учебник физиологии растений.

DELETE FROM rita_relation WHERE source = 'world:botany/760';
DELETE FROM rita_essence WHERE source = 'world:botany/760';
DELETE FROM rita_event WHERE source = 'world:botany/760';
DELETE FROM rita_causal WHERE source = 'world:botany/760';
DELETE FROM rita_domain_member WHERE source = 'world:botany/760';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:trichome', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/760', 'kb'),
  ('obj:cuticle', 'is_a', 'obj:tissue', NULL, 1, 'kb', 'world:botany/760', 'kb'),
  ('obj:senescence', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/760', 'kb'),
  ('obj:abscission', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/760', 'kb'),
  ('obj:allelopathy', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/760', 'kb'),
  ('obj:root_pressure', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/760', 'kb'),
  ('obj:leaf', 'has_part', 'obj:cuticle', NULL, 1, 'kb', 'world:botany/760', 'kb'),
  ('obj:cuticle', 'part_of', 'obj:leaf', NULL, 1, 'kb', 'world:botany/760', 'kb'),
  ('obj:leaf', 'has_part', 'obj:trichome', NULL, 2, 'kb', 'world:botany/760', 'kb'),
  ('obj:trichome', 'part_of', 'obj:leaf', NULL, 2, 'kb', 'world:botany/760', 'kb'),
  ('obj:root', 'has_part', 'obj:root_hair', NULL, 1, 'kb', 'world:botany/760', 'kb'),
  ('obj:root_hair', 'part_of', 'obj:root', NULL, 1, 'kb', 'world:botany/760', 'kb'),
  ('obj:mycorrhiza', 'is_a', 'obj:natural_phenomenon', NULL, 2, 'kb', 'world:botany/760', 'kb'),
  ('obj:root_pressure', 'can', 'act:move', NULL, 1, 'kb', 'world:botany/760', 'kb'),
  ('obj:root', 'has_part', 'obj:root_zone', NULL, 2, 'kb', 'world:botany/760', 'kb'),
  ('obj:root_zone', 'part_of', 'obj:root', NULL, 2, 'kb', 'world:botany/760', 'kb'),
  ('obj:leaf', 'has_part', 'obj:mesophyll', NULL, 3, 'kb', 'world:botany/760', 'kb'),
  ('obj:mesophyll', 'part_of', 'obj:leaf', NULL, 3, 'kb', 'world:botany/760', 'kb'),
  ('obj:cuticle', 'disjoint', 'obj:stoma', NULL, 1, 'kb', 'world:botany/760', 'kb'),
  ('obj:senescence', 'disjoint', 'obj:germination', NULL, 1, 'kb', 'world:botany/760', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:stoma', 1, 'essential', 'is_a', 'obj:plant_organ', 'Устьице — пора в покровной ткани листа или другого органа, через которую растение обменивается газами и испаряет воду.', 'world:botany/760'),
  ('obj:root', 6, 'fact', 'fact', '', 'Корень нужен для закрепления растения в почве и поглощения воды и минеральных веществ.', 'world:botany/760'),
  ('obj:ovule', 6, 'fact', 'fact', '', 'После оплодотворения из семязачатка развивается семя.', 'world:botany/760'),
  ('obj:leaf', 6, 'fact', 'fact', '', 'Лист осуществляет фотосинтез, газообмен и испарение воды.', 'world:botany/760'),
  ('obj:lamina', 1, 'essential', 'is_a', 'obj:plant_organ', 'Листовая пластинка — расширенная плоская часть листа, в которой обычно происходит фотосинтез.', 'world:botany/760'),
  ('obj:lamina', 6, 'fact', 'fact', '', 'Листовая пластинка улавливает свет и осуществляет фотосинтез.', 'world:botany/760'),
  ('obj:rhizoid', 1, 'essential', 'is_a', 'obj:plant_organ', 'Ризоид — нитевидный вырост мха, который прикрепляет растение к субстрату.', 'world:botany/760'),
  ('obj:rhizoid', 6, 'fact', 'fact', '', 'Ризоид нужен мху, чтобы прикрепляться к субстрату.', 'world:botany/760'),
  ('obj:starch_grain', 1, 'essential', 'is_a', 'obj:material', 'Крахмальное зерно — частица запаса крахмала внутри растительной клетки.', 'world:botany/760'),
  ('obj:starch_grain', 6, 'fact', 'fact', '', 'Крахмальное зерно хранит запас крахмала внутри растительной клетки.', 'world:botany/760'),
  ('obj:flower', 6, 'fact', 'fact', '', 'У цветка есть тычинка, пестик, лепесток, чашелистик, нектарник, цветоножка и ткань.', 'world:botany/760'),
  ('obj:chlorophyll', 6, 'fact', 'fact', '', 'Хлорофилл поглощает свет и благодаря этому обеспечивает фотосинтез.', 'world:botany/760'),
  ('obj:trichome', 6, 'fact', 'fact', '', 'Растительный волосок может уменьшать нагрев листа и защищать его поверхность.', 'world:botany/760'),
  ('obj:cuticle', 6, 'fact', 'fact', '', 'Кутикула уменьшает испарение воды с поверхности листа.', 'world:botany/760'),
  ('obj:root_pressure', 6, 'fact', 'fact', '', 'Корневое давление способствует подъёму воды по проводящей системе растения.', 'world:botany/760'),
  ('obj:mycorrhiza', 6, 'fact', 'fact', '', 'Микориза — взаимовыгодное сожительство корня растения с грибом.', 'world:botany/760'),
  ('obj:allelopathy', 6, 'fact', 'fact', '', 'Химическое влияние одного растения может подавлять прорастание или рост другого растения.', 'world:botany/760'),
  ('obj:senescence', 6, 'fact', 'fact', '', 'Старение растения сопровождается постепенным снижением активности его клеток и органов.', 'world:botany/760'),
  ('obj:abscission', 6, 'fact', 'fact', '', 'Опадение листа происходит после образования отделительного слоя у его основания.', 'world:botany/760');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:botany760_root_absorbs_water', 'obj:root', 'sg', 'поглощать/поглотить', 'вода:acc_sg', 0, NULL, 'world:botany/760'),
  ('ev:botany760_xylem_transports_water', 'obj:xylem', 'sg', 'переносить/перенести', 'вода:acc_sg', 0, NULL, 'world:botany/760'),
  ('ev:botany760_chlorophyll_absorbs_light', 'obj:chlorophyll', 'sg', 'поглощать/поглотить', 'свет:acc_sg', 0, NULL, 'world:botany/760'),
  ('ev:botany760_lamina_photosynthesizes', 'obj:lamina', 'sg', 'осуществлять/осуществить', 'фотосинтез:acc_sg', 0, NULL, 'world:botany/760'),
  ('ev:botany760_rhizoid_attaches_moss', 'obj:rhizoid', 'sg', 'прикреплять/прикрепить', 'мох:acc_sg', 0, NULL, 'world:botany/760'),
  ('ev:botany760_starch_grain_stores_starch', 'obj:starch_grain', 'sg', 'хранить/сохранить', 'крахмал:acc_sg', 0, NULL, 'world:botany/760'),
  ('ev:botany760_stoma_closes', 'obj:stoma', 'pl', 'закрываться/закрыться', '', 0, NULL, 'world:botany/760'),
  ('ev:botany760_leaf_reduces_water_loss', 'obj:leaf', 'sg', 'уменьшать/уменьшить', 'потеря:acc_sg', 0, NULL, 'world:botany/760'),
  ('ev:botany760_cuticle_limits_evaporation', 'obj:cuticle', 'sg', 'ограничивать/ограничить', 'испарение:acc_sg', 0, NULL, 'world:botany/760'),
  ('ev:botany760_root_pressure_moves_water', 'obj:root_pressure', 'sg', 'поднимать/поднять', 'вода:acc_sg', 0, NULL, 'world:botany/760'),
  ('ev:botany760_mycorrhiza_absorbs_minerals', 'obj:mycorrhiza', 'sg', 'поглощать/поглотить', 'минеральное вещество:acc_pl', 0, NULL, 'world:botany/760'),
  ('ev:botany760_plant_receives_minerals', 'obj:plant', 'sg', 'получать/получить', 'минеральное вещество:acc_pl', 0, NULL, 'world:botany/760'),
  ('ev:botany760_senescence_degrades_chlorophyll', 'obj:senescence', 'sg', 'уменьшать/уменьшить', 'хлорофилл:acc_sg', 0, NULL, 'world:botany/760'),
  ('ev:botany760_leaf_abscises', 'obj:leaf', 'sg', 'отделяться/отделиться', 'от растение:gen_sg', 0, NULL, 'world:botany/760'),
  ('ev:botany760_trichome_protects_leaf', 'obj:trichome', 'sg', 'защищать/защитить', 'лист:acc_sg', 0, NULL, 'world:botany/760');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:botany760_root_absorbs_water', 'ev:botany760_xylem_transports_water', 1, 'world:botany/760'),
  ('ev:botany760_xylem_transports_water', 'ev:botany640_leaf_photosynthesizes', 2, 'world:botany/760'),
  ('ev:botany760_chlorophyll_absorbs_light', 'ev:botany640_leaf_photosynthesizes', 1, 'world:botany/760'),
  ('ev:botany760_lamina_photosynthesizes', 'ev:botany640_phloem_transports_sugars', 1, 'world:botany/760'),
  ('ev:botany760_rhizoid_attaches_moss', 'ev:plants_grow', 2, 'world:botany/760'),
  ('ev:botany760_starch_grain_stores_starch', 'ev:plants_grow', 2, 'world:botany/760'),
  ('ev:botany760_stoma_closes', 'ev:botany760_leaf_reduces_water_loss', 1, 'world:botany/760'),
  ('ev:botany760_cuticle_limits_evaporation', 'ev:botany760_leaf_reduces_water_loss', 2, 'world:botany/760'),
  ('ev:botany760_root_pressure_moves_water', 'ev:botany640_xylem_transports_water', 1, 'world:botany/760'),
  ('ev:botany760_mycorrhiza_absorbs_minerals', 'ev:botany760_plant_receives_minerals', 1, 'world:botany/760'),
  ('ev:botany760_plant_receives_minerals', 'ev:botany640_leaf_photosynthesizes', 2, 'world:botany/760'),
  ('ev:botany760_senescence_degrades_chlorophyll', 'ev:botany640_leaf_photosynthesizes', 1, 'world:botany/760'),
  ('ev:botany760_senescence_degrades_chlorophyll', 'ev:botany760_leaf_abscises', 2, 'world:botany/760'),
  ('ev:botany760_trichome_protects_leaf', 'ev:botany760_leaf_reduces_water_loss', 1, 'world:botany/760'),
  ('ev:botany760_leaf_reduces_water_loss', 'ev:plants_grow', 2, 'world:botany/760');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:trichome', 'world:botany/760'),
  ('dom:science.biology.botany', 'obj:cuticle', 'world:botany/760'),
  ('dom:science.biology.botany', 'obj:leaf', 'world:botany/760'),
  ('dom:science.biology.botany', 'obj:stoma', 'world:botany/760'),
  ('dom:science.biology.botany', 'obj:root', 'world:botany/760'),
  ('dom:science.biology.botany', 'obj:root_hair', 'world:botany/760'),
  ('dom:science.biology.botany', 'obj:mycorrhiza', 'world:botany/760'),
  ('dom:science.biology.botany', 'obj:plant', 'world:botany/760'),
  ('dom:science.biology.botany', 'obj:allelopathy', 'world:botany/760'),
  ('dom:science.biology.botany', 'obj:senescence', 'world:botany/760'),
  ('dom:science.biology.botany', 'obj:abscission', 'world:botany/760'),
  ('dom:science.biology.botany', 'obj:root_pressure', 'world:botany/760');
