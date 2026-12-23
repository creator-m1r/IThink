-- Материаловедение: связи между структурой, свойствами, обработкой и отказами материала.
-- Новых понятий нет. Метка строк — source = 'world:materials/180'.
-- Источники: Большая российская энциклопедия, статьи «Материаловедение»,
-- «Термическая обработка металлов», «Композиционные материалы» и «Коррозия металлов»;
-- учебник материаловедения для технических вузов.

DELETE FROM rita_relation WHERE source = 'world:materials/180';
DELETE FROM rita_event WHERE source = 'world:materials/180';
DELETE FROM rita_causal WHERE source = 'world:materials/180';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ferrous_alloy', 'made_of', 'obj:iron', NULL, 1, 'kb', 'world:materials/180', 'kb'),
  ('obj:ferrous_alloy', 'has_part', 'obj:material_phase', NULL, 2, 'kb', 'world:materials/180', 'kb'),
  ('obj:nonferrous_alloy', 'made_of', 'obj:aluminium', NULL, 1, 'kb', 'world:materials/180', 'kb'),
  ('obj:metal_matrix_composite', 'has_part', 'obj:matrix_material', NULL, 1, 'kb', 'world:materials/180', 'kb'),
  ('obj:metal_matrix_composite', 'has_part', 'obj:reinforcement_material', NULL, 2, 'kb', 'world:materials/180', 'kb'),
  ('obj:fiber_composite', 'has_part', 'obj:glass_fiber', NULL, 2, 'kb', 'world:materials/180', 'kb'),
  ('obj:fiber_composite', 'has_quality', 'obj:anisotropy', NULL, 1, 'kb', 'world:materials/180', 'kb'),
  ('obj:glass_fiber', 'is_a', 'obj:reinforcement_material', NULL, 1, 'kb', 'world:materials/180', 'kb'),
  ('obj:crystal_defect', 'is_a', 'obj:material_defect', NULL, 2, 'kb', 'world:materials/180', 'kb'),
  ('obj:material_structure', 'has_part', 'obj:crystal_defect', NULL, 7, 'kb', 'world:materials/180', 'kb'),
  ('obj:material_structure', 'has_quality', 'obj:grain_size_distribution', NULL, 2, 'kb', 'world:materials/180', 'kb'),
  ('obj:phase_fraction', 'part_of', 'obj:material_structure', NULL, 4, 'kb', 'world:materials/180', 'kb'),
  ('obj:intermetallic_compound', 'part_of', 'obj:material_structure', NULL, 5, 'kb', 'world:materials/180', 'kb'),
  ('obj:surface_treatment', 'used_for', 'act:process', NULL, 2, 'kb', 'world:materials/180', 'kb'),
  ('obj:diffusion_coating', 'part_of', 'obj:surface_treatment', NULL, 1, 'kb', 'world:materials/180', 'kb'),
  ('obj:carburizing', 'used_for', 'obj:surface_treatment', NULL, 2, 'kb', 'world:materials/180', 'kb'),
  ('obj:nitriding', 'used_for', 'obj:surface_treatment', NULL, 3, 'kb', 'world:materials/180', 'kb'),
  ('obj:shot_peening', 'used_for', 'obj:surface_treatment', NULL, 4, 'kb', 'world:materials/180', 'kb'),
  ('obj:carburizing', 'has_quality', 'obj:hardness', NULL, 1, 'kb', 'world:materials/180', 'kb'),
  ('obj:nitriding', 'has_quality', 'obj:hardness', NULL, 1, 'kb', 'world:materials/180', 'kb'),
  ('obj:corrosion_resistant_material', 'has_quality', 'obj:corrosion', NULL, 1, 'kb', 'world:materials/180', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:mat180_composite_loads', 'obj:fiber_composite', 'sg', 'нагружать/нагрузить', 'волокно:acc_sg', 0, NULL, 'world:materials/180'),
  ('ev:mat180_fiber_stretches', 'obj:glass_fiber', 'sg', 'растягиваться/растянуться', '', 0, NULL, 'world:materials/180'),
  ('ev:mat180_fiber_breaks', 'obj:glass_fiber', 'sg', 'разрываться/разорваться', '', 0, 'разорванный', 'world:materials/180'),
  ('ev:mat180_surface_changes', 'obj:surface_treatment', 'sg', 'изменять/изменить', 'поверхность:acc_sg', 0, NULL, 'world:materials/180'),
  ('ev:mat180_coating_forms', 'obj:diffusion_coating', 'sg', 'образовываться/образоваться', '', 0, NULL, 'world:materials/180'),
  ('ev:mat180_carburizing_saturates', 'obj:carburizing', 'sg', 'насыщать/насытить', 'сталь:acc_sg углерод:ins_sg', 0, NULL, 'world:materials/180'),
  ('ev:mat180_surface_hardens', 'obj:surface_treatment', 'sg', 'увеличивать/увеличить', 'твёрдость:acc_sg', 0, NULL, 'world:materials/180'),
  ('ev:mat180_defect_stresses', 'obj:crystal_defect', 'sg', 'концентрировать/сконцентрировать', 'напряжение:acc_sg', 0, NULL, 'world:materials/180'),
  ('ev:mat180_fatigue_crack_grows', 'obj:fatigue_crack', 'sg', 'расти', '', 0, NULL, 'world:materials/180'),
  ('ev:mat180_corrosion_attacks', 'obj:corrosion', 'sg', 'разрушать/разрушить', 'материал:acc_sg', 0, NULL, 'world:materials/180'),
  ('ev:mat180_damage_weakens', 'obj:corrosion_damage', 'sg', 'уменьшать/уменьшить', 'прочность:acc_sg', 0, NULL, 'world:materials/180'),
  ('ev:mat180_grains_grow', 'obj:grain_growth', 'sg', 'увеличивать/увеличить', 'размер:acc_sg зерно:gen_pl', 0, NULL, 'world:materials/180');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:mat180_composite_loads', 'ev:mat180_fiber_stretches', 1, 'world:materials/180'),
  ('ev:mat180_fiber_stretches', 'ev:mat180_fiber_breaks', 1, 'world:materials/180'),
  ('ev:mat180_surface_changes', 'ev:mat180_coating_forms', 1, 'world:materials/180'),
  ('ev:mat180_carburizing_saturates', 'ev:mat180_surface_hardens', 1, 'world:materials/180'),
  ('ev:mat180_coating_forms', 'ev:mat180_corrosion_attacks', 1, 'world:materials/180'),
  ('ev:mat180_defect_stresses', 'ev:mat180_fatigue_crack_grows', 1, 'world:materials/180'),
  ('ev:mat180_fatigue_crack_grows', 'ev:mat180_damage_weakens', 1, 'world:materials/180'),
  ('ev:mat180_corrosion_attacks', 'ev:mat180_damage_weakens', 2, 'world:materials/180'),
  ('ev:mat180_grains_grow', 'ev:mat180_surface_hardens', 2, 'world:materials/180'),
  ('ev:mat180_surface_changes', 'ev:mat180_damage_weakens', 3, 'world:materials/180'),
  ('ev:mat180_fiber_breaks', 'ev:mat180_fatigue_crack_grows', 2, 'world:materials/180'),
  ('ev:mat180_coating_forms', 'ev:mat180_damage_weakens', 4, 'world:materials/180');
