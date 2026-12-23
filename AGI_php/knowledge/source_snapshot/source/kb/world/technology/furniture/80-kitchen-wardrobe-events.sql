-- Мебель: кухня и шкафы, задача 3 — события и причины. Слабые места кухонного гарнитура и шкафов для хранения
-- и способы их усилить: тяжёлая посуда нагружает верхний шкаф, слабый крепёж не держит его на стене (усиливают
-- монтажной шиной и анкерами); мойка без герметика пропускает воду под столешницу, и она разбухает; раздвижная
-- дверь без доводчика бьётся о корпус и гнёт направляющую; длинная штанга без опоры прогибается под одеждой;
-- вода при мытье пола попадает на цоколь, и он разбухает; незакрытый шов за кухонным фартуком пропускает воду к стене;
-- ролик раздвижной двери изнашивается, и дверь заедает; саморез откручивается, мебельная ручка расшатывается и
-- отваливается; без вентиляции встроенная техника перегревается, а гардеробная отсыревает.
-- Метка строк — source = 'world:furniture/80'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Понятий не создаём: понятия этой ветви (столешница, верхний шкаф, мойка, шкаф-купе, штанга, доводчик, цоколь,
-- ручка, саморез) заведены в файлах 10, 20, 60 и 70, а общие понятия (вода, стена, одежда, посуда, вентиляция) —
-- в других ветвях картины мира. Слова «корпус», «дверца», «шов» остаются только зависимыми словами событий:
-- подходящих понятий этой ветви для них нет.
-- Источники сведений: справочник конструктора мебели; каталоги мебельной и кухонной фурнитуры; руководства по
-- сборке и установке кухонной мебели; Большая российская энциклопедия, статьи «Мебель», «Шкаф», «Мойка».

DELETE FROM rita_event WHERE source = 'world:furniture/80';
DELETE FROM rita_causal WHERE source = 'world:furniture/80';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:furn80_dishes_in_upper', 'obj:crockery', 'sg', 'стоять', 'в верхний:prep_sg_m шкаф:prep_sg', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_cabinet_load', 'word:груз', 'sg', 'давить', 'на верхний:acc_sg_m шкаф:acc_sg', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_mount_weak', 'word:крепёж', 'sg', 'оказываться/оказаться', 'слабый:ins_sg_m', 0, 'слабый', 'world:furniture/80'),
  ('ev:furn80_upper_tears', 'obj:upper_cabinet', 'sg', 'отрываться/оторваться', 'от стена:gen_sg', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_rail_mounted', 'word:кто-то', 'sg', 'устанавливать/установить', 'монтажный:acc_sg_f шина:acc_sg на стена:acc_sg', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_rail_spreads', 'word:шина', 'sg', 'распределять/распределить', 'нагрузка:acc_sg', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_anchor_driven', 'word:кто-то', 'sg', 'вкручивать/вкрутить', 'анкер:acc_sg в стена:acc_sg', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_anchor_holds', 'word:анкер', 'sg', 'удерживать/удержать', 'верхний:acc_sg_m шкаф:acc_sg', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_upper_holds', 'obj:upper_cabinet', 'sg', 'держаться/удержаться', 'на стена:prep_sg', 0, 'прочный', 'world:furniture/80'),
  ('ev:furn80_no_sealant', 'word:герметик', 'sg', 'отсутствовать', '', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_water_under_tabletop', 'obj:water', 'sg', 'попадать/попасть', 'под столешница:acc_sg', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_tabletop_swells', 'obj:tabletop', 'sg', 'разбухать/разбухнуть', '', 0, 'разбухший', 'world:furniture/80'),
  ('ev:furn80_sealant_applied', 'word:герметик', 'sg', 'закрывать/закрыть', 'щель:acc_sg', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_water_stays_sink', 'obj:water', 'sg', 'оставаться/остаться', 'в мойка:prep_sg', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_no_soft_close', 'obj:soft_close', 'sg', 'отсутствовать', '', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_door_bangs', 'obj:sliding_door', 'sg', 'ударяться/удариться', 'о корпус:acc_sg', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_guide_bends', 'word:направляющая', 'sg', 'гнуться/погнуться', '', 0, 'погнутый', 'world:furniture/80'),
  ('ev:furn80_soft_close_damps', 'obj:soft_close', 'sg', 'гасить/погасить', 'удар:acc_sg', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_door_closes_quiet', 'obj:sliding_door', 'sg', 'закрываться/закрыться', 'плавно', 0, 'плавный', 'world:furniture/80'),
  ('ev:furn80_rod_no_support', 'word:опора', 'sg', 'отсутствовать', 'у штанга:gen_sg', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_clothes_load', 'obj:clothing', 'sg', 'давить', 'на штанга:acc_sg', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_rod_sags', 'obj:clothes_rod', 'sg', 'прогибаться/прогнуться', '', 0, 'прогнутый', 'world:furniture/80'),
  ('ev:furn80_rod_support_holds', 'obj:support', 'sg', 'поддерживать/поддержать', 'штанга:acc_sg', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_rod_straight', 'obj:clothes_rod', 'sg', 'оставаться/остаться', 'прямой:ins_sg_f', 0, 'прямой', 'world:furniture/80'),
  ('ev:furn80_water_on_plinth', 'obj:water', 'sg', 'затекать/затечь', 'на цоколь:acc_sg', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_plinth_swells', 'obj:plinth', 'sg', 'разбухать/разбухнуть', '', 0, 'разбухший', 'world:furniture/80'),
  ('ev:furn80_seam_open', 'word:шов', 'sg', 'оставаться/остаться', 'незакрытый:ins_sg_m', 0, 'незакрытый', 'world:furniture/80'),
  ('ev:furn80_water_behind_backsplash', 'obj:water', 'sg', 'проникать/проникнуть', 'за фартук:acc_sg', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_wall_damp', 'obj:wall', 'sg', 'отсыревать/отсыреть', '', 0, 'сырой', 'world:furniture/80'),
  ('ev:furn80_roller_wears', 'word:ролик', 'sg', 'изнашиваться/износиться', '', 0, 'изношенный', 'world:furniture/80'),
  ('ev:furn80_sliding_jams', 'obj:sliding_door', 'sg', 'заедать/заесть', '', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_screw_unscrews', 'obj:self_tapping_screw', 'sg', 'откручиваться/открутиться', '', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_handle_loosens', 'obj:furniture_handle', 'sg', 'расшатываться/расшататься', '', 0, 'расшатанный', 'world:furniture/80'),
  ('ev:furn80_handle_falls', 'obj:furniture_handle', 'sg', 'отваливаться/отвалиться', '', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_appliance_no_vent', 'obj:ventilation', 'sg', 'отсутствовать', 'у ниша:gen_sg', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_appliance_overheats', 'obj:built_in_appliance', 'sg', 'перегреваться/перегреться', '', 0, 'перегретый', 'world:furniture/80'),
  ('ev:furn80_dressing_no_vent', 'obj:ventilation', 'sg', 'отсутствовать', 'в гардеробная:prep_sg', 0, NULL, 'world:furniture/80'),
  ('ev:furn80_dressing_damp', 'obj:dressing_room', 'sg', 'отсыревать/отсыреть', '', 0, 'сырой', 'world:furniture/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:furn80_dishes_in_upper', 'ev:furn80_cabinet_load', 1, 'world:furniture/80'),
  ('ev:furn80_cabinet_load', 'ev:furn80_upper_tears', 1, 'world:furniture/80'),
  ('ev:furn80_mount_weak', 'ev:furn80_upper_tears', 2, 'world:furniture/80'),
  ('ev:furn80_rail_mounted', 'ev:furn80_rail_spreads', 1, 'world:furniture/80'),
  ('ev:furn80_rail_spreads', 'ev:furn80_upper_holds', 1, 'world:furniture/80'),
  ('ev:furn80_anchor_driven', 'ev:furn80_anchor_holds', 1, 'world:furniture/80'),
  ('ev:furn80_anchor_holds', 'ev:furn80_upper_holds', 2, 'world:furniture/80'),
  ('ev:furn80_no_sealant', 'ev:furn80_water_under_tabletop', 1, 'world:furniture/80'),
  ('ev:furn80_water_under_tabletop', 'ev:furn80_tabletop_swells', 1, 'world:furniture/80'),
  ('ev:furn80_sealant_applied', 'ev:furn80_water_stays_sink', 1, 'world:furniture/80'),
  ('ev:furn80_no_soft_close', 'ev:furn80_door_bangs', 1, 'world:furniture/80'),
  ('ev:furn80_door_bangs', 'ev:furn80_guide_bends', 1, 'world:furniture/80'),
  ('ev:furn80_soft_close_damps', 'ev:furn80_door_closes_quiet', 1, 'world:furniture/80'),
  ('ev:furn80_rod_no_support', 'ev:furn80_rod_sags', 1, 'world:furniture/80'),
  ('ev:furn80_clothes_load', 'ev:furn80_rod_sags', 2, 'world:furniture/80'),
  ('ev:furn80_rod_support_holds', 'ev:furn80_rod_straight', 1, 'world:furniture/80'),
  ('ev:furn80_water_on_plinth', 'ev:furn80_plinth_swells', 1, 'world:furniture/80'),
  ('ev:furn80_seam_open', 'ev:furn80_water_behind_backsplash', 1, 'world:furniture/80'),
  ('ev:furn80_water_behind_backsplash', 'ev:furn80_wall_damp', 1, 'world:furniture/80'),
  ('ev:furn80_roller_wears', 'ev:furn80_sliding_jams', 1, 'world:furniture/80'),
  ('ev:furn80_screw_unscrews', 'ev:furn80_handle_loosens', 1, 'world:furniture/80'),
  ('ev:furn80_handle_loosens', 'ev:furn80_handle_falls', 1, 'world:furniture/80'),
  ('ev:furn80_appliance_no_vent', 'ev:furn80_appliance_overheats', 1, 'world:furniture/80'),
  ('ev:furn80_dressing_no_vent', 'ev:furn80_dressing_damp', 1, 'world:furniture/80');
