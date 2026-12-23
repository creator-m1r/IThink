-- Материаловедение: связи свойств, процессов и материалов, а также причины изменения материала.
-- Новых понятий нет: файл связывает владельцев из 10, 20, 30, 60 и 70.
-- Метка строк — source = 'world:materials/80'. Источники: Большая российская энциклопедия,
-- статьи «Материаловедение», «Термическая обработка», «Коррозия металлов», «Усталость материалов»,
-- «Литьё» и «Порошковая металлургия»; ГОСТ 4543-2016 и ГОСТ 5632-2014.

DELETE FROM rita_relation WHERE source = 'world:materials/80';
DELETE FROM rita_event WHERE source = 'world:materials/80';
DELETE FROM rita_causal WHERE source = 'world:materials/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:material_structure', 'has_part', 'obj:grain_boundary', NULL, 2, 'kb', 'world:materials/80', 'kb'),
  ('obj:material_structure', 'has_part', 'obj:material_defect', NULL, 3, 'kb', 'world:materials/80', 'kb'),
  ('obj:microstructure', 'has_part', 'obj:crystallite', NULL, 1, 'kb', 'world:materials/80', 'kb'),
  ('obj:heat_treatment', 'used_for', 'act:process', NULL, 1, 'kb', 'world:materials/80', 'kb'),
  ('obj:annealing', 'used_for', 'act:process', NULL, 1, 'kb', 'world:materials/80', 'kb'),
  ('obj:quenching', 'used_for', 'act:process', NULL, 1, 'kb', 'world:materials/80', 'kb'),
  ('obj:tempering', 'used_for', 'act:process', NULL, 1, 'kb', 'world:materials/80', 'kb'),
  ('obj:powder_metallurgy', 'has_part', 'obj:sintering', NULL, 1, 'kb', 'world:materials/80', 'kb'),
  ('obj:material_test', 'has_part', 'obj:specimen_material', 1, 1, 'kb', 'world:materials/80', 'kb'),
  ('obj:tensile_test', 'has_part', 'obj:specimen_material', 1, 1, 'kb', 'world:materials/80', 'kb'),
  ('obj:hardness_test', 'has_part', 'obj:specimen_material', 1, 1, 'kb', 'world:materials/80', 'kb'),
  ('obj:material_coating', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/80', 'kb'),
  ('obj:stainless_steel', 'has_quality', 'obj:material_coating', NULL, 1, 'kb', 'world:materials/80', 'kb'),
  ('obj:stainless_steel', 'has_quality', 'obj:fracture_toughness', NULL, 2, 'kb', 'world:materials/80', 'kb'),
  ('obj:steel_40h', 'has_quality', 'obj:material_elasticity', NULL, 1, 'kb', 'world:materials/80', 'kb'),
  ('obj:steel_40h', 'has_quality', 'obj:material_brittleness', NULL, 2, 'kb', 'world:materials/80', 'kb'),
  ('obj:concrete', 'has_quality', 'obj:porosity', NULL, 1, 'kb', 'world:materials/80', 'kb'),
  ('obj:carbon_fiber', 'has_quality', 'obj:anisotropy', NULL, 1, 'kb', 'world:materials/80', 'kb'),
  ('obj:rubber', 'has_quality', 'obj:material_elasticity', NULL, 1, 'kb', 'world:materials/80', 'kb'),
  ('obj:particleboard', 'has_quality', 'obj:material_brittleness', NULL, 1, 'kb', 'world:materials/80', 'kb'),
  ('obj:material_defect', 'has_quality', 'obj:porosity', NULL, 1, 'kb', 'world:materials/80', 'kb'),
  ('obj:material_structure', 'has_quality', 'obj:anisotropy', NULL, 1, 'kb', 'world:materials/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:mat80_load_specimen', 'obj:material_test', 'sg', 'нагружать/нагрузить', 'образец:acc_sg', 0, NULL, 'world:materials/80'),
  ('ev:mat80_specimen_stretches', 'obj:specimen_material', 'sg', 'растягиваться/растянуться', '', 0, NULL, 'world:materials/80'),
  ('ev:mat80_hardness_indents', 'obj:hardness_test', 'sg', 'вдавливать/вдавить', 'наконечник:acc_sg', 0, NULL, 'world:materials/80'),
  ('ev:mat80_material_heats', 'obj:heat_treatment', 'sg', 'нагревать/нагреть', 'материал:acc_sg', 0, NULL, 'world:materials/80'),
  ('ev:mat80_annealing_cools', 'obj:annealing', 'sg', 'охлаждать/охладить', 'материал:acc_sg', 0, NULL, 'world:materials/80'),
  ('ev:mat80_quenching_cools', 'obj:quenching', 'sg', 'охлаждать/охладить', 'материал:acc_sg', 0, NULL, 'world:materials/80'),
  ('ev:mat80_steel_hardens', 'obj:steel_40h', 'sg', 'становиться/стать', 'твёрдый:ins_sg_f', 0, 'твёрдый', 'world:materials/80'),
  ('ev:mat80_tempering_softens', 'obj:tempering', 'sg', 'уменьшать/уменьшить', 'хрупкость:acc_sg', 0, NULL, 'world:materials/80'),
  ('ev:mat80_powder_sinters', 'obj:sintering', 'sg', 'соединять/соединить', 'частица:acc_pl', 0, NULL, 'world:materials/80'),
  ('ev:mat80_casting_solidifies', 'obj:casting_process', 'sg', 'затвердевать/затвердеть', '', 0, 'твёрдый', 'world:materials/80'),
  ('ev:mat80_defect_concentrates', 'obj:material_defect', 'sg', 'концентрировать/сконцентрировать', 'напряжение:acc_sg', 0, NULL, 'world:materials/80'),
  ('ev:mat80_fatigue_accumulates', 'obj:fatigue_damage', 'sg', 'накапливаться/накопиться', 'при нагрузка:prep_pl', 0, NULL, 'world:materials/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:mat80_load_specimen', 'ev:mat80_specimen_stretches', 1, 'world:materials/80'),
  ('ev:mat80_hardness_indents', 'ev:mat80_specimen_stretches', 2, 'world:materials/80'),
  ('ev:mat80_material_heats', 'ev:mat80_annealing_cools', 1, 'world:materials/80'),
  ('ev:mat80_material_heats', 'ev:mat80_quenching_cools', 2, 'world:materials/80'),
  ('ev:mat80_quenching_cools', 'ev:mat80_steel_hardens', 1, 'world:materials/80'),
  ('ev:mat80_steel_hardens', 'ev:mat80_tempering_softens', 1, 'world:materials/80'),
  ('ev:mat80_powder_sinters', 'ev:mat80_casting_solidifies', 1, 'world:materials/80'),
  ('ev:mat80_defect_concentrates', 'ev:mat80_fatigue_accumulates', 1, 'world:materials/80'),
  ('ev:mat80_fatigue_accumulates', 'ev:mat80_specimen_stretches', 3, 'world:materials/80'),
  ('ev:mat80_annealing_cools', 'ev:mat80_tempering_softens', 2, 'world:materials/80'),
  ('ev:mat80_casting_solidifies', 'ev:mat80_defect_concentrates', 2, 'world:materials/80');
