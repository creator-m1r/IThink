-- Мебель и её производство: события и причины. Слабые места мебели и способы усиления:
-- многократно вкрученный в плиту конфирмат разбивает гнездо, соединение шатается; длинная тонкая полка
-- прогибается под грузом; отклеившаяся или отсутствующая кромка пропускает влагу, ЛДСП разбухает и разрушается;
-- петля под нагрузкой дверцы изнашивается, дверца провисает; ножки расшатываются, стол качается; перегруженные
-- направляющие изнашиваются, ящик заедает. Усиление: ребро, полкодержатель, более толстая плита, распорка,
-- защитная подставка.
-- Метка строк — source = 'world:furniture/30'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: учебник «Технология» для основной школы, разделы «Технология обработки древесины» и «Технология
-- изготовления изделий из древесных материалов»; ГОСТ 10632-2014 «Плиты древесно-стружечные. Технические условия»;
-- ГОСТ 32274-2013 «Плиты древесноволокнистые. Технические условия».

DELETE FROM rita_event WHERE source = 'world:furniture/30';
DELETE FROM rita_causal WHERE source = 'world:furniture/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:furniture_holes_drilled', 'obj:furniture_drilling', 'sg', 'выполнять/выполнить', 'отверстие:acc_pl', 0, NULL, 'world:furniture/30'),
  ('ev:confirmat_screwed_repeatedly', 'word:конфирмат', 'sg', 'вкручиваться/вкрутиться', 'в плита:acc_sg', 0, NULL, 'world:furniture/30'),
  ('ev:confirmat_hole_loosens', 'word:гнездо', 'sg', 'разбиваться/разбиться', '', 0, 'разбитый', 'world:furniture/30'),
  ('ev:confirmat_joint_loosens', 'word:соединение', 'sg', 'шататься', '', 0, 'расшатанный', 'world:furniture/30'),
  ('ev:furniture_wobbles', 'obj:furniture', 'sg', 'шататься', '', 0, 'расшатанный', 'world:furniture/30'),
  ('ev:edge_glued', 'obj:edge_banding_machine', 'sg', 'приклеивать/приклеить', 'кромка:acc_sg', 0, NULL, 'world:furniture/30'),
  ('ev:edge_protects_end', 'obj:furniture_edge', 'sg', 'защищать/защитить', 'торец:acc_sg', 0, NULL, 'world:furniture/30'),
  ('ev:edge_peels_off', 'obj:furniture_edge', 'sg', 'отклеиваться/отклеиться', '', 0, 'оторванный', 'world:furniture/30'),
  ('ev:edge_absent', 'word:кромка', 'sg', 'отсутствовать', '', 0, NULL, 'world:furniture/30'),
  ('ev:moisture_enters_board', 'word:влага', 'sg', 'попадать/попасть', 'в плита:acc_sg', 0, NULL, 'world:furniture/30'),
  ('ev:particleboard_swells', 'obj:laminated_particleboard', 'sg', 'разбухать/разбухнуть', '', 0, 'разбухший', 'world:furniture/30'),
  ('ev:board_crumbles', 'obj:laminated_particleboard', 'sg', 'разрушаться/разрушиться', '', 0, 'разрушенный', 'world:furniture/30'),
  ('ev:load_presses_shelf', 'word:груз', 'sg', 'давить', 'на полка:acc_sg', 0, NULL, 'world:furniture/30'),
  ('ev:shelf_sags', 'obj:shelf', 'sg', 'прогибаться/прогнуться', '', 0, 'прогнутый', 'world:furniture/30'),
  ('ev:shelf_breaks', 'obj:shelf', 'sg', 'ломаться/сломаться', '', 0, 'сломанный', 'world:furniture/30'),
  ('ev:rib_stiffens_shelf', 'word:ребро', 'sg', 'укреплять/укрепить', 'полка:acc_sg', 0, NULL, 'world:furniture/30'),
  ('ev:shelf_support_holds_shelf', 'obj:shelf_support', 'sg', 'поддерживать/поддержать', 'полка:acc_sg', 0, NULL, 'world:furniture/30'),
  ('ev:thick_board_holds_load', 'obj:laminated_particleboard', 'sg', 'выдерживать/выдержать', 'нагрузка:acc_sg', 0, 'прочный', 'world:furniture/30'),
  ('ev:shelf_holds_load', 'obj:shelf', 'sg', 'выдерживать/выдержать', 'нагрузка:acc_sg', 0, 'прочный', 'world:furniture/30'),
  ('ev:door_loads_hinge', 'word:дверца', 'sg', 'нагружать/нагрузить', 'петля:acc_sg', 0, NULL, 'world:furniture/30'),
  ('ev:hinge_wears', 'obj:furniture_hinge', 'sg', 'изнашиваться/износиться', '', 0, 'изношенный', 'world:furniture/30'),
  ('ev:door_sags', 'word:дверца', 'sg', 'провисать/провиснуть', '', 0, 'провисший', 'world:furniture/30'),
  ('ev:door_scrapes_body', 'word:дверца', 'sg', 'задевать/задеть', 'корпус:acc_sg', 0, NULL, 'world:furniture/30'),
  ('ev:brace_absent', 'word:распорка', 'sg', 'отсутствовать', '', 0, NULL, 'world:furniture/30'),
  ('ev:leg_loosens', 'obj:leg', 'pl', 'расшатываться/расшататься', '', 0, 'расшатанный', 'world:furniture/30'),
  ('ev:table_wobbles', 'obj:table', 'sg', 'качаться', '', 0, NULL, 'world:furniture/30'),
  ('ev:brace_stiffens_legs', 'word:распорка', 'sg', 'укреплять/укрепить', 'ножка:acc_pl', 0, NULL, 'world:furniture/30'),
  ('ev:table_stands_firmly', 'obj:table', 'sg', 'стоять', '', 0, 'устойчивый', 'world:furniture/30'),
  ('ev:drawer_overloaded', 'obj:drawer', 'sg', 'перегружаться/перегрузиться', '', 0, 'перегруженный', 'world:furniture/30'),
  ('ev:slide_wears', 'obj:drawer_slide', 'sg', 'изнашиваться/износиться', '', 0, 'изношенный', 'world:furniture/30'),
  ('ev:drawer_jams', 'obj:drawer', 'sg', 'заедать/заесть', '', 0, NULL, 'world:furniture/30'),
  ('ev:hot_dish_heats_tabletop', 'word:посуда', 'sg', 'нагревать/нагреть', 'столешница:acc_sg', 0, NULL, 'world:furniture/30'),
  ('ev:tabletop_damaged', 'obj:tabletop', 'sg', 'повреждаться/повредиться', '', 0, 'повреждённый', 'world:furniture/30'),
  ('ev:trivet_protects_tabletop', 'word:подставка', 'sg', 'защищать/защитить', 'столешница:acc_sg', 0, NULL, 'world:furniture/30'),
  ('ev:tabletop_intact', 'obj:tabletop', 'sg', 'оставаться/остаться', '', 0, 'целый', 'world:furniture/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:furniture_holes_drilled', 'ev:confirmat_screwed_repeatedly', 1, 'world:furniture/30'),
  ('ev:confirmat_screwed_repeatedly', 'ev:confirmat_hole_loosens', 1, 'world:furniture/30'),
  ('ev:confirmat_hole_loosens', 'ev:confirmat_joint_loosens', 1, 'world:furniture/30'),
  ('ev:confirmat_joint_loosens', 'ev:furniture_wobbles', 1, 'world:furniture/30'),
  ('ev:edge_glued', 'ev:edge_protects_end', 1, 'world:furniture/30'),
  ('ev:edge_peels_off', 'ev:moisture_enters_board', 1, 'world:furniture/30'),
  ('ev:edge_absent', 'ev:moisture_enters_board', 2, 'world:furniture/30'),
  ('ev:moisture_enters_board', 'ev:particleboard_swells', 1, 'world:furniture/30'),
  ('ev:particleboard_swells', 'ev:board_crumbles', 1, 'world:furniture/30'),
  ('ev:load_presses_shelf', 'ev:shelf_sags', 1, 'world:furniture/30'),
  ('ev:shelf_sags', 'ev:shelf_breaks', 1, 'world:furniture/30'),
  ('ev:rib_stiffens_shelf', 'ev:shelf_holds_load', 1, 'world:furniture/30'),
  ('ev:shelf_support_holds_shelf', 'ev:shelf_holds_load', 2, 'world:furniture/30'),
  ('ev:thick_board_holds_load', 'ev:shelf_holds_load', 3, 'world:furniture/30'),
  ('ev:door_loads_hinge', 'ev:hinge_wears', 1, 'world:furniture/30'),
  ('ev:hinge_wears', 'ev:door_sags', 1, 'world:furniture/30'),
  ('ev:door_sags', 'ev:door_scrapes_body', 1, 'world:furniture/30'),
  ('ev:bolt_unscrews', 'ev:leg_loosens', 1, 'world:furniture/30'),
  ('ev:leg_loosens', 'ev:table_wobbles', 1, 'world:furniture/30'),
  ('ev:brace_absent', 'ev:table_wobbles', 2, 'world:furniture/30'),
  ('ev:brace_stiffens_legs', 'ev:table_stands_firmly', 1, 'world:furniture/30'),
  ('ev:drawer_overloaded', 'ev:slide_wears', 1, 'world:furniture/30'),
  ('ev:slide_wears', 'ev:drawer_jams', 1, 'world:furniture/30'),
  ('ev:hot_dish_heats_tabletop', 'ev:tabletop_damaged', 1, 'world:furniture/30'),
  ('ev:trivet_protects_tabletop', 'ev:tabletop_intact', 1, 'world:furniture/30');
