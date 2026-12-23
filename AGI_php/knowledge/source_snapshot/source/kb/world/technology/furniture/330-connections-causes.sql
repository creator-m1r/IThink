-- Связи элементов мебели и причинные цепочки отказов и усиления.
-- Метка строк — source = 'world:furniture/330'. Понятия уже созданы в предыдущих
-- файлах ветви. Источники: учебник «Технология деревообработки»; ГОСТ 16371-2014
-- «Мебель»; справочник конструктора мебели и каталоги мебельной фурнитуры.

DELETE FROM rita_relation WHERE source = 'world:furniture/330';
DELETE FROM rita_event WHERE source = 'world:furniture/330';
DELETE FROM rita_causal WHERE source = 'world:furniture/330';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:folding_table', 'has_part', 'obj:table_support', NULL, 2, 'kb', 'world:furniture/330', 'kb'),
  ('obj:folding_table', 'used_for', 'act:work', NULL, 2, 'kb', 'world:furniture/330', 'kb'),
  ('obj:rocking_chair', 'has_part', 'obj:armrest', 2, 2, 'kb', 'world:furniture/330', 'kb'),
  ('obj:rocking_chair', 'has_part', 'obj:backrest', 1, 3, 'kb', 'world:furniture/330', 'kb'),
  ('obj:sofa_bed', 'has_part', 'obj:backrest', 1, 2, 'kb', 'world:furniture/330', 'kb'),
  ('obj:sofa_bed', 'has_part', 'obj:seat_pad', 1, 3, 'kb', 'world:furniture/330', 'kb'),
  ('obj:corner_sofa', 'has_part', 'obj:seat_pad', NULL, 2, 'kb', 'world:furniture/330', 'kb'),
  ('obj:corner_sofa', 'has_part', 'obj:armrest', NULL, 3, 'kb', 'world:furniture/330', 'kb'),
  ('obj:drawer', 'has_part', 'obj:drawer_handle', 1, 6, 'kb', 'world:furniture/330', 'kb'),
  ('obj:cabinet_furniture', 'has_part', 'obj:furniture_frame', 1, 6, 'kb', 'world:furniture/330', 'kb'),
  ('obj:cabinet_furniture', 'has_part', 'obj:furniture_door', NULL, 7, 'kb', 'world:furniture/330', 'kb'),
  ('obj:cabinet_furniture', 'has_part', 'obj:adjustable_foot', NULL, 8, 'kb', 'world:furniture/330', 'kb'),
  ('obj:upholstered_furniture', 'made_of', 'obj:upholstery', NULL, 3, 'kb', 'world:furniture/330', 'kb'),
  ('obj:upholstered_furniture', 'made_of', 'obj:foam_rubber', NULL, 4, 'kb', 'world:furniture/330', 'kb'),
  ('obj:mattress', 'made_of', 'obj:spring_block', NULL, 2, 'kb', 'world:furniture/330', 'kb'),
  ('obj:furniture_frame', 'has_part', 'obj:crossbar', NULL, 3, 'kb', 'world:furniture/330', 'kb'),
  ('obj:furniture_frame', 'made_of', 'obj:wood', NULL, 2, 'kb', 'world:furniture/330', 'kb'),
  ('obj:leg_glide', 'part_of', 'obj:furniture_leg', NULL, 2, 'kb', 'world:furniture/330', 'kb'),
  ('obj:leg_glide', 'used_for', 'act:move', NULL, 2, 'kb', 'world:furniture/330', 'kb'),
  ('obj:drawer_handle', 'used_for', 'act:move', NULL, 2, 'kb', 'world:furniture/330', 'kb'),
  ('obj:furniture_design', 'used_for', 'act:design', NULL, 2, 'kb', 'world:furniture/330', 'kb'),
  ('obj:assembly_drawing', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:furniture/330', 'kb'),
  ('obj:cutting_map', 'used_for', 'act:cut', NULL, 2, 'kb', 'world:furniture/330', 'kb'),
  ('obj:furniture_finish', 'used_for', 'act:process', NULL, 2, 'kb', 'world:furniture/330', 'kb'),
  ('obj:table_support', 'part_of', 'obj:folding_table', NULL, 2, 'kb', 'world:furniture/330', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:furn330_load_shelf', 'word:груз', 'sg', 'давить', 'на полка:acc_sg', 0, NULL, 'world:furniture/330'),
  ('ev:furn330_shelf_sags', 'obj:shelf', 'sg', 'прогибаться/прогнуться', '', 0, 'прогнутый', 'world:furniture/330'),
  ('ev:furn330_shelf_supported', 'obj:shelf_support', 'sg', 'поддерживать/поддержать', 'полка:acc_sg', 0, NULL, 'world:furniture/330'),
  ('ev:furn330_shelf_holds', 'obj:shelf', 'sg', 'выдерживать/выдержать', 'нагрузка:acc_sg', 0, 'прочный', 'world:furniture/330'),
  ('ev:furn330_drawer_overloaded', 'obj:drawer', 'sg', 'перегружаться/перегрузиться', '', 0, 'перегруженный', 'world:furniture/330'),
  ('ev:furn330_slide_wears', 'obj:drawer_slide', 'sg', 'изнашиваться/износиться', '', 0, 'изношенный', 'world:furniture/330'),
  ('ev:furn330_drawer_jams', 'obj:drawer', 'sg', 'заедать/заесть', '', 0, NULL, 'world:furniture/330'),
  ('ev:furn330_door_loads_hinge', 'word:дверца', 'sg', 'нагружать/нагрузить', 'петля:acc_sg', 0, NULL, 'world:furniture/330'),
  ('ev:furn330_hinge_wears', 'obj:furniture_hinge', 'sg', 'изнашиваться/износиться', '', 0, 'изношенный', 'world:furniture/330'),
  ('ev:furn330_door_sags', 'word:дверца', 'sg', 'провисать/провиснуть', '', 0, 'провисший', 'world:furniture/330'),
  ('ev:furn330_door_scrapes', 'word:дверца', 'sg', 'задевать/задеть', 'корпус:acc_sg', 0, NULL, 'world:furniture/330');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:furn330_load_shelf', 'ev:furn330_shelf_sags', 1, 'world:furniture/330'),
  ('ev:furn330_shelf_sags', 'ev:shelf_breaks', 2, 'world:furniture/330'),
  ('ev:furn330_shelf_supported', 'ev:furn330_shelf_holds', 1, 'world:furniture/330'),
  ('ev:furn330_drawer_overloaded', 'ev:furn330_slide_wears', 1, 'world:furniture/330'),
  ('ev:furn330_slide_wears', 'ev:furn330_drawer_jams', 1, 'world:furniture/330'),
  ('ev:furn330_door_loads_hinge', 'ev:furn330_hinge_wears', 1, 'world:furniture/330'),
  ('ev:furn330_hinge_wears', 'ev:furn330_door_sags', 1, 'world:furniture/330'),
  ('ev:furn330_door_sags', 'ev:furn330_door_scrapes', 1, 'world:furniture/330'),
  ('ev:furn330_door_loads_hinge', 'ev:furn330_door_sags', 2, 'world:furniture/330');
