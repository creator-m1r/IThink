-- Строительство, задача lw-construction-45: значения и связи для существующих понятий.
-- Метка строк — source = 'world:construction/830'.

DELETE FROM rita_relation WHERE source = 'world:construction/830';
DELETE FROM rita_essence WHERE source = 'world:construction/830';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_820_bay_window', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_canopy', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_rebar_projection', 'part_of', 'obj:reinforced_concrete', NULL, 1, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_embedded_part', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_anchor_group', 'has_part', 'obj:construction_anchor_bolt', 2, 1, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_roof_purlin', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_brace', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_injection_curtain', 'used_for', 'act:process', NULL, 1, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_mortar_pump', 'can', 'act:process', NULL, 1, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_vibrating_plate', 'used_for', 'act:build_houses', NULL, 3, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_building_thermal_imager', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_blinding_concrete', 'made_of', 'obj:concrete', NULL, 1, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_buttress', 'used_for', 'act:build_houses', NULL, 4, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_waterproof_mastic', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_pile_field', 'has_part', 'obj:pile', NULL, 1, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_half_timber', 'made_of', 'obj:wood', NULL, 1, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_bay_window', 'made_of', 'obj:reinforced_concrete', NULL, 1, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_canopy', 'has_part', 'obj:roofing', NULL, 1, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_roof_purlin', 'part_of', 'obj:roofing', NULL, 2, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_brace', 'has_quality', 'obj:stability', NULL, 1, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_buttress', 'has_quality', 'obj:stability', NULL, 2, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_pile_field', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_embedded_part', 'used_for', 'act:build_houses', NULL, 5, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_anchor_group', 'used_for', 'act:build_houses', NULL, 6, 'kb', 'world:construction/830', 'kb'),
  ('obj:construction_820_rebar_projection', 'used_for', 'act:build_houses', NULL, 7, 'kb', 'world:construction/830', 'kb'),
  ('obj:building_part', 'disjoint', 'obj:material', NULL, 1, 'kb', 'world:construction/830', 'kb'),
  ('obj:device', 'disjoint', 'obj:material', NULL, 1, 'kb', 'world:construction/830', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_820_roof_purlin', 3, 'fact', 'fact', '', 'Кровельный прогон опирается на фермы или балки покрытия.', 'world:construction/830'),
  ('obj:construction_820_brace', 3, 'fact', 'fact', '', 'Строительный раскос соединяет элементы каркаса под углом.', 'world:construction/830'),
  ('obj:construction_820_waterproof_mastic', 3, 'fact', 'fact', '', 'Гидроизоляционная мастика образует водонепроницаемый слой.', 'world:construction/830');
