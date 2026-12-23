-- Металлоконструкции: дополнительные связи элементов и причинные цепочки работы и отказа.
-- Метка строк — source = 'world:steelwork/180'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: СП 16.13330.2017 «Стальные конструкции»; ГОСТ 23118-2019 «Конструкции стальные строительные».

DELETE FROM rita_relation WHERE source = 'world:steelwork/180';
DELETE FROM rita_event WHERE source = 'world:steelwork/180';
DELETE FROM rita_causal WHERE source = 'world:steelwork/180';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:steel_roof_frame', 'has_part', 'obj:steel_column', NULL, 1, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_roof_frame', 'has_part', 'obj:steel_roof_truss', NULL, 2, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_roof_frame', 'has_part', 'obj:steel_roof_bracing', NULL, 3, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_roof_frame', 'has_part', 'obj:steel_purlin', NULL, 4, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_floor_frame', 'has_part', 'obj:steel_column', NULL, 1, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_floor_frame', 'has_part', 'obj:steel_joist', NULL, 2, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_floor_frame', 'has_part', 'obj:steel_floor_beam', NULL, 3, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_floor_frame', 'has_part', 'obj:steel_guardrail', NULL, 4, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_roof_truss', 'has_part', 'obj:steel_truss_node', NULL, 1, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_roof_truss', 'has_part', 'obj:steel_gusset_plate', NULL, 2, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_roof_truss', 'has_part', 'obj:steel_tie_rod', NULL, 3, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_column', 'has_part', 'obj:base_plate', NULL, 1, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_column', 'has_part', 'obj:steel_column_shoe', NULL, 2, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_column', 'has_part', 'obj:steel_stiffener_plate', NULL, 3, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_bolted_joint', 'has_part', 'obj:steel_joint_plate', NULL, 1, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_bolted_joint', 'has_part', 'obj:anchor_bolt', NULL, 2, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_welded_joint', 'has_part', 'obj:weld_seam', NULL, 1, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_welded_joint', 'part_of', 'obj:steel_assembly_unit', NULL, 1, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_base_assembly', 'has_part', 'obj:steel_anchor_plate', NULL, 1, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_base_assembly', 'has_part', 'obj:anchor_bolt', NULL, 2, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_purlin', 'part_of', 'obj:steel_roof_frame', NULL, 1, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_roof_bracing', 'part_of', 'obj:steel_roof_frame', NULL, 1, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_erection_joint', 'part_of', 'obj:steel_assembly_unit', NULL, 2, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_surface_inspection', 'used_for', 'act:test', NULL, 1, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:steel_quality_control', 'used_for', 'act:test', NULL, 2, 'kb', 'world:steelwork/180', 'kb'),
  ('obj:anticorrosive_paint', 'used_for', 'act:process', NULL, 1, 'kb', 'world:steelwork/180', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:sw180_load_on_roof', 'obj:load', 'sg', 'действовать/подействовать', 'на кровельный каркас:acc_sg', 0, NULL, 'world:steelwork/180'),
  ('ev:sw180_roof_frame_transfers', 'obj:steel_roof_frame', 'sg', 'передавать/передать', 'нагрузка:acc_sg на колонна:acc_pl', 0, NULL, 'world:steelwork/180'),
  ('ev:sw180_column_transfers', 'obj:steel_column', 'pl', 'передавать/передать', 'нагрузка:acc_sg на основание:acc_sg', 0, NULL, 'world:steelwork/180'),
  ('ev:sw180_roof_bracing_stiffens', 'obj:steel_roof_bracing', 'sg', 'повышать/повысить', 'жёсткость:acc_sg', 0, NULL, 'world:steelwork/180'),
  ('ev:sw180_joint_assembled', 'obj:steel_bolted_joint', 'sg', 'соединять/соединить', 'деталь:acc_pl', 0, NULL, 'world:steelwork/180'),
  ('ev:sw180_weld_seam_cools', 'obj:weld_seam', 'sg', 'остывать', '', 0, 'холодный', 'world:steelwork/180'),
  ('ev:sw180_surface_wets', 'obj:steelwork', 'sg', 'намокать/намокнуть', '', 0, 'мокрый', 'world:steelwork/180'),
  ('ev:sw180_steel_corroded', 'obj:steel', 'sg', 'ржаветь', '', 0, 'ржавый', 'world:steelwork/180'),
  ('ev:sw180_section_weakens', 'obj:steel_column', 'sg', 'ослабевать/ослабеть', '', 0, 'слабый', 'world:steelwork/180'),
  ('ev:sw180_column_buckles', 'obj:steel_column', 'sg', 'изгибаться/изогнуться', '', 0, 'изогнутый', 'world:steelwork/180'),
  ('ev:sw180_load_exceeds', 'obj:load', 'sg', 'превышать/превысить', 'прочность:acc_sg', 0, NULL, 'world:steelwork/180'),
  ('ev:sw180_part_breaks', 'obj:steel_column', 'sg', 'ломаться/сломаться', '', 0, 'сломанный', 'world:steelwork/180'),
  ('ev:sw180_coating_applied', 'word:кто-то', 'sg', 'наносить/нанести', 'окраска:acc_sg', 0, NULL, 'world:steelwork/180'),
  ('ev:sw180_corrosion_slows', 'obj:anticorrosive_paint', 'sg', 'замедлять/замедлить', 'коррозия:acc_sg', 0, NULL, 'world:steelwork/180');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:sw180_load_on_roof', 'ev:sw180_roof_frame_transfers', 1, 'world:steelwork/180'),
  ('ev:sw180_roof_frame_transfers', 'ev:sw180_column_transfers', 2, 'world:steelwork/180'),
  ('ev:sw180_roof_bracing_stiffens', 'ev:sw180_roof_frame_transfers', 3, 'world:steelwork/180'),
  ('ev:sw180_joint_assembled', 'ev:sw180_roof_frame_transfers', 4, 'world:steelwork/180'),
  ('ev:sw180_weld_seam_cools', 'ev:sw180_roof_frame_transfers', 5, 'world:steelwork/180'),
  ('ev:sw180_surface_wets', 'ev:sw180_steel_corroded', 1, 'world:steelwork/180'),
  ('ev:sw180_steel_corroded', 'ev:sw180_section_weakens', 2, 'world:steelwork/180'),
  ('ev:sw180_section_weakens', 'ev:sw180_column_buckles', 3, 'world:steelwork/180'),
  ('ev:sw180_load_exceeds', 'ev:sw180_column_buckles', 4, 'world:steelwork/180'),
  ('ev:sw180_column_buckles', 'ev:sw180_part_breaks', 5, 'world:steelwork/180'),
  ('ev:sw180_coating_applied', 'ev:sw180_corrosion_slows', 1, 'world:steelwork/180'),
  ('ev:sw180_corrosion_slows', 'ev:sw180_steel_corroded', 2, 'world:steelwork/180');
