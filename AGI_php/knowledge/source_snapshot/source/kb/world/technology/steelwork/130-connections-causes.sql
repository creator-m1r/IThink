-- Металлоконструкции: связи элементов каркаса и причинные цепочки работы и отказа.
-- Метка строк — source = 'world:steelwork/130'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: СП 16.13330.2017 «Стальные конструкции»; ГОСТ 23118-2019 «Конструкции стальные строительные».

DELETE FROM rita_relation WHERE source = 'world:steelwork/130';
DELETE FROM rita_event WHERE source = 'world:steelwork/130';
DELETE FROM rita_causal WHERE source = 'world:steelwork/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:steel_roof_frame', 'has_part', 'obj:steel_column', NULL, 1, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_roof_frame', 'has_part', 'obj:purlin', NULL, 2, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_roof_frame', 'has_part', 'obj:steel_diaphragm', NULL, 3, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_roof_frame', 'has_part', 'obj:steel_lattice_panel', NULL, 4, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_floor_frame', 'has_part', 'obj:steel_column', NULL, 1, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_floor_frame', 'has_part', 'obj:steel_girder', NULL, 2, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_floor_frame', 'has_part', 'obj:steel_cantilever', NULL, 3, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_bridge', 'has_part', 'obj:steel_support', NULL, 1, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_bridge', 'has_part', 'obj:steel_pylon', NULL, 2, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_bridge', 'has_part', 'obj:beam', NULL, 3, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_bridge', 'has_part', 'obj:truss', NULL, 4, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_column', 'has_part', 'obj:base_plate', NULL, 1, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_column', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_bolted_joint', 'has_part', 'obj:anchor_bolt', NULL, 1, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_bolted_joint', 'has_part', 'obj:steel_joint_plate', NULL, 2, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_bolted_joint', 'part_of', 'obj:steel_assembly_unit', NULL, 1, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_welded_joint', 'has_part', 'obj:welded_structure', NULL, 1, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_welded_joint', 'part_of', 'obj:steel_assembly_unit', NULL, 1, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_shop_welding', 'part_of', 'obj:steel_fabrication', NULL, 1, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_hole_drilling', 'part_of', 'obj:steel_fabrication', NULL, 2, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_profile_bending', 'part_of', 'obj:steel_fabrication', NULL, 3, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_surface_inspection', 'used_for', 'act:test', NULL, 1, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_design_scheme', 'used_for', 'act:design', NULL, 1, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_load_path', 'used_for', 'act:design', NULL, 2, 'kb', 'world:steelwork/130', 'kb'),
  ('obj:steel_erection', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:steelwork/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:sw130_scheme_checked', 'obj:steel_design_scheme', 'sg', 'проверять/проверить', '', 0, NULL, 'world:steelwork/130'),
  ('ev:sw130_load_applied', 'obj:load', 'sg', 'действовать/подействовать', 'на колонна:acc_sg', 0, NULL, 'world:steelwork/130'),
  ('ev:sw130_column_compressed', 'obj:steel_column', 'sg', 'сжиматься/сжаться', '', 0, NULL, 'world:steelwork/130'),
  ('ev:sw130_load_transferred', 'obj:steel_column', 'sg', 'передавать/передать', 'нагрузка:acc_sg на опора:acc_sg', 0, NULL, 'world:steelwork/130'),
  ('ev:sw130_joint_assembled', 'obj:steel_bolted_joint', 'sg', 'соединять/соединить', 'деталь:acc_pl', 0, NULL, 'world:steelwork/130'),
  ('ev:sw130_bolts_tightened', 'obj:anchor_bolt', 'pl', 'затягивать/затянуть', '', 0, NULL, 'world:steelwork/130'),
  ('ev:sw130_weld_heats_metal', 'word:сварка', 'sg', 'нагревать/нагреть', 'металл:acc_sg', 0, NULL, 'world:steelwork/130'),
  ('ev:sw130_weld_cools', 'obj:welded_structure', 'sg', 'остывать', '', 0, 'холодный', 'world:steelwork/130'),
  ('ev:sw130_joint_holds_load', 'obj:steel_welded_joint', 'sg', 'выдерживать/выдержать', 'нагрузка:acc_sg', 0, NULL, 'world:steelwork/130'),
  ('ev:sw130_column_buckles', 'obj:steel_column', 'sg', 'изгибаться/изогнуться', '', 0, 'изогнутый', 'world:steelwork/130'),
  ('ev:sw130_joint_breaks', 'obj:steel_bolted_joint', 'sg', 'разрушаться/разрушиться', '', 0, NULL, 'world:steelwork/130'),
  ('ev:sw130_steel_rusts', 'obj:steel', 'sg', 'ржаветь', '', 0, 'ржавый', 'world:steelwork/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:sw130_scheme_checked', 'ev:sw130_load_applied', 1, 'world:steelwork/130'),
  ('ev:sw130_load_applied', 'ev:sw130_column_compressed', 2, 'world:steelwork/130'),
  ('ev:sw130_column_compressed', 'ev:sw130_load_transferred', 3, 'world:steelwork/130'),
  ('ev:sw130_load_transferred', 'ev:sw130_joint_holds_load', 4, 'world:steelwork/130'),
  ('ev:sw130_joint_assembled', 'ev:sw130_bolts_tightened', 1, 'world:steelwork/130'),
  ('ev:sw130_bolts_tightened', 'ev:sw130_joint_holds_load', 2, 'world:steelwork/130'),
  ('ev:sw130_weld_heats_metal', 'ev:sw130_weld_cools', 1, 'world:steelwork/130'),
  ('ev:sw130_weld_cools', 'ev:sw130_joint_holds_load', 2, 'world:steelwork/130'),
  ('ev:sw130_load_applied', 'ev:sw130_column_buckles', 5, 'world:steelwork/130'),
  ('ev:sw130_column_buckles', 'ev:sw130_joint_breaks', 6, 'world:steelwork/130'),
  ('ev:sw130_steel_rusts', 'ev:sw130_joint_breaks', 7, 'world:steelwork/130');
