-- Строительство, задача 3: события и причины. Связи «причина → следствие» о грунте и фундаменте, гидроизоляции и
-- сырости, утеплителе и тепле, бетонировании, монтаже перекрытия краном, земляных работах, сваях, каркасе, кладке,
-- штукатурке, лестнице и проверке вертикали. Понятия задачи созданы в 10-concepts.sql, здесь только события и причины.
-- Метка строк — source = 'world:construction/30'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7;
-- события картины мира (ev:mat_concrete_cement_hydrates и ev:mat_concrete_gains_strength) — из Rita/kb/world/technology/materials/30-events.sql.
-- Сведения: Большая российская энциклопедия, статьи «Фундамент», «Пучение грунтов», «Гидроизоляция»,
-- «Теплоизоляция», «Бетон», «Монтаж строительных конструкций», «Свайные фундаменты», «Кладка», «Штукатурка»,
-- «Небоскрёб»; учебник «Технология» для основной школы, раздел «Строительство».

DELETE FROM rita_event WHERE source = 'world:construction/30';
DELETE FROM rita_causal WHERE source = 'world:construction/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:con_ground_freezes', 'word:грунт', 'sg', 'замерзать', '', 0, NULL, 'world:construction/30'),
  ('ev:con_frost_heaving', 'obj:frost_heaving', 'sg', 'происходить', '', 1, NULL, 'world:construction/30'),
  ('ev:con_foundation_cracks', 'obj:foundation', 'sg', 'трескаться', '', 0, NULL, 'world:construction/30'),
  ('ev:con_waterproofing_absent', 'obj:waterproofing', 'sg', 'отсутствовать', '', 1, NULL, 'world:construction/30'),
  ('ev:con_wall_damp', 'obj:wall', 'sg', 'намокать/намокнуть', '', 0, 'сырой', 'world:construction/30'),
  ('ev:con_mold_appears', 'word:плесень', 'sg', 'появляться', '', 1, NULL, 'world:construction/30'),
  ('ev:con_insulation_keeps_heat', 'obj:insulation', 'sg', 'удерживать', 'тепло', 0, NULL, 'world:construction/30'),
  ('ev:con_heat_stays', 'obj:heat', 'sg', 'держаться', 'в дом:prep_sg', 0, NULL, 'world:construction/30'),
  ('ev:con_house_warms', 'obj:house', 'sg', 'согреваться/согреться', '', 0, 'тёплый', 'world:construction/30'),
  ('ev:con_concrete_poured', 'word:кто-то', 'sg', 'заливать/залить', 'бетон:acc_sg', 0, NULL, 'world:construction/30'),
  ('ev:con_crane_lifts_slab', 'obj:construction_crane', 'sg', 'поднимать/поднять', 'плита:acc_sg', 0, NULL, 'world:construction/30'),
  ('ev:con_slab_mounted', 'obj:floor_slab', 'sg', 'монтироваться', '', 0, NULL, 'world:construction/30'),
  ('ev:con_excavator_digs', 'obj:excavator', 'sg', 'вынимать/вынуть', 'грунт:acc_sg', 0, NULL, 'world:construction/30'),
  ('ev:con_pit_appears', 'word:котлован', 'sg', 'появляться', '', 1, NULL, 'world:construction/30'),
  ('ev:con_bulldozer_moves_soil', 'obj:bulldozer', 'sg', 'перемещать/переместить', 'грунт:acc_sg', 0, NULL, 'world:construction/30'),
  ('ev:con_site_leveled', 'word:площадка', 'sg', 'выравниваться/выровняться', '', 0, 'ровный', 'world:construction/30'),
  ('ev:con_mixer_mixes', 'obj:concrete_mixer', 'sg', 'перемешивать/перемешать', 'смесь:acc_sg', 0, NULL, 'world:construction/30'),
  ('ev:con_mix_homogeneous', 'word:смесь', 'sg', 'становиться/стать', 'однородный:ins_sg_f', 0, 'однородный', 'world:construction/30'),
  ('ev:con_pile_driven', 'word:кто-то', 'sg', 'забивать/забить', 'свая:acc_sg', 0, NULL, 'world:construction/30'),
  ('ev:con_pile_holds', 'obj:pile', 'sg', 'держать', 'нагрузка:acc_sg', 0, NULL, 'world:construction/30'),
  ('ev:con_columns_connected', 'word:кто-то', 'sg', 'соединять/соединить', 'колонна:acc_pl', 0, NULL, 'world:construction/30'),
  ('ev:con_frame_holds', 'obj:frame', 'sg', 'держать', 'здание:acc_sg', 0, NULL, 'world:construction/30'),
  ('ev:con_bricklayer_lays', 'word:каменщик', 'sg', 'укладывать/уложить', 'кирпич:acc_sg', 0, NULL, 'world:construction/30'),
  ('ev:con_wall_grows', 'obj:wall', 'sg', 'расти', '', 0, NULL, 'world:construction/30'),
  ('ev:con_plaster_applied', 'word:кто-то', 'sg', 'наносить/нанести', 'раствор:acc_sg', 0, NULL, 'world:construction/30'),
  ('ev:con_plaster_dries', 'obj:plaster', 'sg', 'сохнуть/высохнуть', '', 0, 'сухой', 'world:construction/30'),
  ('ev:con_stairs_placed', 'word:кто-то', 'sg', 'ставить/поставить', 'ступень:acc_pl', 0, NULL, 'world:construction/30'),
  ('ev:con_people_climb', 'obj:human', 'pl', 'подниматься/подняться', 'по лестница:dat_sg', 0, NULL, 'world:construction/30'),
  ('ev:con_plumb_shows_vertical', 'obj:plumb_bob', 'sg', 'показывать/показать', 'вертикаль:acc_sg', 0, NULL, 'world:construction/30'),
  ('ev:con_wall_vertical', 'obj:wall', 'sg', 'стоять', 'вертикально', 0, NULL, 'world:construction/30'),
  ('ev:con_skyscraper_stands', 'obj:skyscraper', 'sg', 'стоять', 'высоко', 0, NULL, 'world:construction/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:con_ground_freezes', 'ev:con_frost_heaving', 1, 'world:construction/30'),
  ('ev:con_frost_heaving', 'ev:con_foundation_cracks', 2, 'world:construction/30'),
  ('ev:con_waterproofing_absent', 'ev:con_wall_damp', 3, 'world:construction/30'),
  ('ev:con_wall_damp', 'ev:con_mold_appears', 4, 'world:construction/30'),
  ('ev:con_insulation_keeps_heat', 'ev:con_heat_stays', 5, 'world:construction/30'),
  ('ev:con_heat_stays', 'ev:con_house_warms', 6, 'world:construction/30'),
  ('ev:con_concrete_poured', 'ev:mat_concrete_cement_hydrates', 7, 'world:construction/30'),
  ('ev:mat_concrete_cement_hydrates', 'ev:mat_concrete_gains_strength', 8, 'world:construction/30'),
  ('ev:con_crane_lifts_slab', 'ev:con_slab_mounted', 9, 'world:construction/30'),
  ('ev:con_excavator_digs', 'ev:con_pit_appears', 10, 'world:construction/30'),
  ('ev:con_bulldozer_moves_soil', 'ev:con_site_leveled', 11, 'world:construction/30'),
  ('ev:con_mixer_mixes', 'ev:con_mix_homogeneous', 12, 'world:construction/30'),
  ('ev:con_pile_driven', 'ev:con_pile_holds', 13, 'world:construction/30'),
  ('ev:con_columns_connected', 'ev:con_frame_holds', 14, 'world:construction/30'),
  ('ev:con_frame_holds', 'ev:con_skyscraper_stands', 15, 'world:construction/30'),
  ('ev:con_bricklayer_lays', 'ev:con_wall_grows', 16, 'world:construction/30'),
  ('ev:con_plaster_applied', 'ev:con_plaster_dries', 17, 'world:construction/30'),
  ('ev:con_stairs_placed', 'ev:con_people_climb', 18, 'world:construction/30'),
  ('ev:con_plumb_shows_vertical', 'ev:con_wall_vertical', 19, 'world:construction/30');
