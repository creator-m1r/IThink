-- Геология: связи между структурами Земли и причинные цепочки процессов.
-- Новых понятий нет: используются владельцы предыдущих файлов ветви и общей картины мира.
-- Метка строк — source = 'world:geology/170'. Источники: Большая российская энциклопедия,
-- статьи «Тектоника плит», «Вулканизм», «Эрозия», «Ледник», «Осадочные породы» и
-- «Метаморфизм»; школьный учебник географии, разделы о внутренних и внешних процессах Земли.

DELETE FROM rita_relation WHERE source = 'world:geology/170';
DELETE FROM rita_event WHERE source = 'world:geology/170';
DELETE FROM rita_causal WHERE source = 'world:geology/170';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:tectonic_plate', 'part_of', 'obj:earth_crust', NULL, 1, 'kb', 'world:geology/170', 'kb'),
  ('obj:earth_crust', 'part_of', 'obj:earth', NULL, 1, 'kb', 'world:geology/170', 'kb'),
  ('obj:plate_boundary', 'part_of', 'obj:earth_crust', NULL, 2, 'kb', 'world:geology/170', 'kb'),
  ('obj:plate_boundary', 'has_part', 'obj:earthquake', NULL, 1, 'kb', 'world:geology/170', 'kb'),
  ('obj:plate_boundary', 'has_part', 'obj:volcano', NULL, 2, 'kb', 'world:geology/170', 'kb'),
  ('obj:volcano', 'has_part', 'obj:magma_chamber', NULL, 1, 'kb', 'world:geology/170', 'kb'),
  ('obj:volcano', 'has_part', 'obj:volcanic_conduit', NULL, 2, 'kb', 'world:geology/170', 'kb'),
  ('obj:volcano', 'has_part', 'obj:volcanic_cone', NULL, 3, 'kb', 'world:geology/170', 'kb'),
  ('obj:volcanic_conduit', 'part_of', 'obj:volcanic_cone', NULL, 1, 'kb', 'world:geology/170', 'kb'),
  ('obj:lava_flow', 'part_of', 'obj:volcano', NULL, 1, 'kb', 'world:geology/170', 'kb'),
  ('obj:basalt', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/170', 'kb'),
  ('obj:granite', 'is_a', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/170', 'kb'),
  ('obj:sedimentary_rock', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/170', 'kb'),
  ('obj:metamorphic_rock', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:geology/170', 'kb'),
  ('obj:sediment', 'part_of', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/170', 'kb'),
  ('obj:fossil', 'part_of', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/170', 'kb'),
  ('obj:soil_horizon', 'part_of', 'obj:soil_profile', NULL, 1, 'kb', 'world:geology/170', 'kb'),
  ('obj:soil_profile', 'part_of', 'obj:soil', NULL, 1, 'kb', 'world:geology/170', 'kb'),
  ('obj:glacier', 'has_part', 'obj:moraine', NULL, 1, 'kb', 'world:geology/170', 'kb'),
  ('obj:rift_valley', 'part_of', 'obj:plate_boundary', NULL, 1, 'kb', 'world:geology/170', 'kb'),
  ('obj:sedimentary_basin', 'has_part', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/170', 'kb'),
  ('obj:ore_body', 'has_part', 'obj:mineral_vein', NULL, 1, 'kb', 'world:geology/170', 'kb'),
  ('obj:mineral_vein', 'part_of', 'obj:rock', NULL, 1, 'kb', 'world:geology/170', 'kb'),
  ('obj:metamorphism', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/170', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:geology170_plates_converge', 'obj:tectonic_plate', 'pl', 'сходиться/сойтись', '', 0, NULL, 'world:geology/170'),
  ('ev:geology170_plates_diverge', 'obj:tectonic_plate', 'pl', 'расходиться/разойтись', '', 0, NULL, 'world:geology/170'),
  ('ev:geology170_crust_deforms', 'obj:earth_crust', 'sg', 'деформироваться', '', 0, NULL, 'world:geology/170'),
  ('ev:geology170_magma_rises', 'obj:magma', 'sg', 'подниматься', '', 0, NULL, 'world:geology/170'),
  ('ev:geology170_volcanic_gas_releases', 'obj:volcanic_gas', 'sg', 'выделяться/выделиться', '', 0, NULL, 'world:geology/170'),
  ('ev:geology170_lava_flow_moves', 'obj:lava_flow', 'sg', 'двигаться/сдвинуться', '', 0, NULL, 'world:geology/170'),
  ('ev:geology170_sediment_accumulates', 'obj:sediment', 'sg', 'накапливаться/накопиться', '', 0, NULL, 'world:geology/170'),
  ('ev:geology170_rock_compacts', 'obj:sedimentary_rock', 'sg', 'уплотняться/уплотниться', '', 0, NULL, 'world:geology/170'),
  ('ev:geology170_glacier_erodes', 'obj:glacier', 'sg', 'разрушать/разрушить', 'горная порода:acc_sg', 0, NULL, 'world:geology/170'),
  ('ev:geology170_river_deposits', 'obj:river', 'sg', 'откладывать/отложить', 'осадок:acc_sg', 0, NULL, 'world:geology/170'),
  ('ev:geology170_rock_metamorphoses', 'obj:metamorphic_rock', 'sg', 'изменяться/измениться', '', 0, NULL, 'world:geology/170'),
  ('ev:geology170_ore_vein_forms', 'obj:mineral_vein', 'sg', 'образовываться/образоваться', '', 0, NULL, 'world:geology/170');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:geology170_plates_converge', 'ev:geology130_plate_uplifts', 1, 'world:geology/170'),
  ('ev:geology170_plates_converge', 'ev:geology170_crust_deforms', 2, 'world:geology/170'),
  ('ev:geology170_crust_deforms', 'ev:geology_earthquake_occurs', 1, 'world:geology/170'),
  ('ev:geology170_plates_diverge', 'ev:geology170_magma_rises', 1, 'world:geology/170'),
  ('ev:geology170_magma_rises', 'ev:geology170_volcanic_gas_releases', 1, 'world:geology/170'),
  ('ev:geology_volcano_erupts', 'ev:geology170_lava_flow_moves', 1, 'world:geology/170'),
  ('ev:geology_river_erodes', 'ev:geology170_sediment_accumulates', 1, 'world:geology/170'),
  ('ev:geology170_river_deposits', 'ev:geology170_sediment_accumulates', 2, 'world:geology/170'),
  ('ev:geology170_sediment_accumulates', 'ev:geology170_rock_compacts', 1, 'world:geology/170'),
  ('ev:geology_glacier_moves', 'ev:geology170_glacier_erodes', 1, 'world:geology/170'),
  ('ev:geology130_gradient_rises', 'ev:geology170_rock_metamorphoses', 1, 'world:geology/170'),
  ('ev:geology170_rock_metamorphoses', 'ev:geology130_vein_fills', 1, 'world:geology/170'),
  ('ev:geology130_vein_fills', 'ev:geology170_ore_vein_forms', 1, 'world:geology/170');
