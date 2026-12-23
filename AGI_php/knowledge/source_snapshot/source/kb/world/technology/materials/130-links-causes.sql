-- Материаловедение: дополнительные связи строения, свойств, обработки и причин повреждения.
-- Метка строк — source = 'world:materials/130'. Новых понятий нет.
-- Источники: Большая российская энциклопедия, статьи «Термическая обработка» и «Усталость материалов»;
-- учебник материаловедения для технических вузов; ГОСТ 1497-84 и ГОСТ 9454-78.

DELETE FROM rita_relation WHERE source = 'world:materials/130';
DELETE FROM rita_event WHERE source = 'world:materials/130';
DELETE FROM rita_causal WHERE source = 'world:materials/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:material_structure', 'has_part', 'obj:material_dislocation', NULL, 5, 'kb', 'world:materials/130', 'kb'),
  ('obj:material_structure', 'has_part', 'obj:material_crack', NULL, 6, 'kb', 'world:materials/130', 'kb'),
  ('obj:steel_40h', 'has_quality', 'obj:ductility', NULL, 3, 'kb', 'world:materials/130', 'kb'),
  ('obj:steel_40h', 'has_quality', 'obj:yield_limit', NULL, 4, 'kb', 'world:materials/130', 'kb'),
  ('obj:steel_40h', 'has_quality', 'obj:tensile_limit', NULL, 5, 'kb', 'world:materials/130', 'kb'),
  ('obj:steel_40h', 'has_quality', 'obj:fracture_toughness', NULL, 6, 'kb', 'world:materials/130', 'kb'),
  ('obj:steel_09g2s', 'has_quality', 'obj:ductility', NULL, 3, 'kb', 'world:materials/130', 'kb'),
  ('obj:steel_09g2s', 'has_quality', 'obj:yield_limit', NULL, 4, 'kb', 'world:materials/130', 'kb'),
  ('obj:alloy_d16', 'has_quality', 'obj:anisotropy', NULL, 3, 'kb', 'world:materials/130', 'kb'),
  ('obj:concrete', 'has_quality', 'obj:porosity', NULL, 2, 'kb', 'world:materials/130', 'kb'),
  ('obj:concrete', 'has_quality', 'obj:compression_limit', NULL, 3, 'kb', 'world:materials/130', 'kb'),
  ('obj:ceramic', 'has_quality', 'obj:material_brittleness', NULL, 2, 'kb', 'world:materials/130', 'kb'),
  ('obj:ceramic', 'has_quality', 'obj:thermal_conductivity', NULL, 3, 'kb', 'world:materials/130', 'kb'),
  ('obj:rubber', 'has_quality', 'obj:material_elasticity', NULL, 2, 'kb', 'world:materials/130', 'kb'),
  ('obj:rubber', 'has_quality', 'obj:thermal_expansion', NULL, 3, 'kb', 'world:materials/130', 'kb'),
  ('obj:polyethylene', 'has_quality', 'obj:thermal_expansion', NULL, 2, 'kb', 'world:materials/130', 'kb'),
  ('obj:quenching', 'used_for', 'act:process', NULL, 2, 'kb', 'world:materials/130', 'kb'),
  ('obj:annealing', 'used_for', 'act:process', NULL, 2, 'kb', 'world:materials/130', 'kb'),
  ('obj:normalizing', 'used_for', 'act:process', NULL, 2, 'kb', 'world:materials/130', 'kb'),
  ('obj:welding_process', 'has_part', 'obj:heat_affected_zone', NULL, 1, 'kb', 'world:materials/130', 'kb'),
  ('obj:fatigue_damage', 'has_part', 'obj:fatigue_crack', NULL, 1, 'kb', 'world:materials/130', 'kb'),
  ('obj:fatigue_crack', 'part_of', 'obj:fatigue_damage', NULL, 1, 'kb', 'world:materials/130', 'kb'),
  ('obj:corrosion_damage', 'has_quality', 'obj:material_crack', NULL, 2, 'kb', 'world:materials/130', 'kb'),
  ('obj:impact_test', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:materials/130', 'kb'),
  ('obj:bending_test', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:materials/130', 'kb'),
  ('obj:ultrasonic_material_test', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:materials/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:mat130_quenching_heats', 'obj:quenching', 'sg', 'нагревать/нагреть', 'сталь:acc_sg', 0, NULL, 'world:materials/130'),
  ('ev:mat130_quenching_cools', 'obj:quenching', 'sg', 'охлаждать/охладить', 'сталь:acc_sg', 0, NULL, 'world:materials/130'),
  ('ev:mat130_martensite_appears', 'obj:martensite', 'sg', 'появляться', '', 0, NULL, 'world:materials/130'),
  ('ev:mat130_steel_hardens', 'obj:steel_40h', 'sg', 'становиться/стать', 'твёрдый:ins_sg_f', 0, 'твёрдый', 'world:materials/130'),
  ('ev:mat130_welding_heats', 'obj:welding_process', 'sg', 'нагревать/нагреть', 'материал:acc_sg', 0, NULL, 'world:materials/130'),
  ('ev:mat130_heat_zone_appears', 'obj:heat_affected_zone', 'sg', 'появляться', '', 0, NULL, 'world:materials/130'),
  ('ev:mat130_residual_stress_appears', 'obj:residual_stress', 'sg', 'появляться', '', 0, NULL, 'world:materials/130'),
  ('ev:mat130_fatigue_accumulates', 'obj:fatigue_damage', 'sg', 'накапливаться/накопиться', 'при нагрузка:prep_pl', 0, NULL, 'world:materials/130'),
  ('ev:mat130_crack_appears', 'obj:material_crack', 'sg', 'появляться', '', 0, NULL, 'world:materials/130'),
  ('ev:mat130_defect_concentrates', 'obj:material_defect', 'sg', 'концентрировать/сконцентрировать', 'напряжение:acc_sg', 0, NULL, 'world:materials/130'),
  ('ev:mat130_corrosion_weakens', 'obj:corrosion_damage', 'sg', 'уменьшать/уменьшить', 'прочность:acc_sg', 0, NULL, 'world:materials/130'),
  ('ev:mat130_impact_loads', 'obj:impact_test', 'sg', 'нагружать/нагрузить', 'образец:acc_sg', 0, NULL, 'world:materials/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:mat130_quenching_heats', 'ev:mat130_quenching_cools', 1, 'world:materials/130'),
  ('ev:mat130_quenching_cools', 'ev:mat130_martensite_appears', 1, 'world:materials/130'),
  ('ev:mat130_martensite_appears', 'ev:mat130_steel_hardens', 1, 'world:materials/130'),
  ('ev:mat130_welding_heats', 'ev:mat130_heat_zone_appears', 1, 'world:materials/130'),
  ('ev:mat130_welding_heats', 'ev:mat130_residual_stress_appears', 1, 'world:materials/130'),
  ('ev:mat130_residual_stress_appears', 'ev:mat130_fatigue_accumulates', 1, 'world:materials/130'),
  ('ev:mat130_defect_concentrates', 'ev:mat130_fatigue_accumulates', 2, 'world:materials/130'),
  ('ev:mat130_fatigue_accumulates', 'ev:mat130_crack_appears', 1, 'world:materials/130'),
  ('ev:mat130_crack_appears', 'ev:mat130_corrosion_weakens', 2, 'world:materials/130'),
  ('ev:mat130_impact_loads', 'ev:mat130_crack_appears', 2, 'world:materials/130'),
  ('ev:mat130_quenching_cools', 'ev:mat130_residual_stress_appears', 2, 'world:materials/130');
