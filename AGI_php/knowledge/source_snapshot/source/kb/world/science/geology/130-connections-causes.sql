-- Геология: связи структур и причинные цепочки геологических процессов.
-- Новых понятий нет: используются владельцы предыдущих файлов ветви.
-- Метка строк — source = 'world:geology/130'. Источники: Большая российская энциклопедия,
-- статьи «Вулканизм», «Землетрясение», «Оползень», «Почва», «Орогенез» и «Метаморфизм»;
-- школьный учебник географии, разделы «Внутренние силы Земли» и «Горные породы».

DELETE FROM rita_relation WHERE source = 'world:geology/130';
DELETE FROM rita_event WHERE source = 'world:geology/130';
DELETE FROM rita_causal WHERE source = 'world:geology/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:magma_chamber', 'part_of', 'obj:volcano', NULL, 1, 'kb', 'world:geology/130', 'kb'),
  ('obj:volcanic_conduit', 'part_of', 'obj:volcano', NULL, 2, 'kb', 'world:geology/130', 'kb'),
  ('obj:volcanic_cone', 'has_part', 'obj:volcanic_conduit', NULL, 1, 'kb', 'world:geology/130', 'kb'),
  ('obj:volcanic_cone', 'has_part', 'obj:lava_flow', NULL, 2, 'kb', 'world:geology/130', 'kb'),
  ('obj:lava_flow', 'part_of', 'obj:volcano', NULL, 1, 'kb', 'world:geology/130', 'kb'),
  ('obj:epicenter', 'part_of', 'obj:earthquake', NULL, 1, 'kb', 'world:geology/130', 'kb'),
  ('obj:hypocenter', 'part_of', 'obj:earthquake', NULL, 2, 'kb', 'world:geology/130', 'kb'),
  ('obj:aftershock', 'is_a', 'obj:earthquake', NULL, 1, 'kb', 'world:geology/130', 'kb'),
  ('obj:seismic_wave', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/130', 'kb'),
  ('obj:landslide', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:geology/130', 'kb'),
  ('obj:debris_flow', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:geology/130', 'kb'),
  ('obj:mineral_vein', 'has_part', 'obj:mineral', NULL, 1, 'kb', 'world:geology/130', 'kb'),
  ('obj:mineral_vein', 'part_of', 'obj:ore_body', NULL, 1, 'kb', 'world:geology/130', 'kb'),
  ('obj:ore_body', 'has_part', 'obj:mineral_vein', NULL, 2, 'kb', 'world:geology/130', 'kb'),
  ('obj:soil_horizon', 'part_of', 'obj:soil', NULL, 1, 'kb', 'world:geology/130', 'kb'),
  ('obj:geological_section', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/130', 'kb'),
  ('obj:orogeny', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/130', 'kb'),
  ('obj:metamorphism', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/130', 'kb'),
  ('obj:uplift', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:geology/130', 'kb'),
  ('obj:subsidence', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:geology/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:geology130_plate_uplifts', 'obj:uplift', 'sg', 'происходить/произойти', '', 0, NULL, 'world:geology/130'),
  ('ev:geology130_mountain_builds', 'obj:orogeny', 'sg', 'формироваться/сформироваться', '', 0, NULL, 'world:geology/130'),
  ('ev:geology130_crust_subsides', 'obj:subsidence', 'sg', 'происходить/произойти', '', 0, NULL, 'world:geology/130'),
  ('ev:geology130_metamorphism_changes', 'obj:metamorphism', 'sg', 'изменять/изменить', 'порода:acc_sg', 0, NULL, 'world:geology/130'),
  ('ev:geology130_vein_fills', 'obj:mineral_vein', 'sg', 'заполняться/заполниться', 'минерал:ins_pl', 0, NULL, 'world:geology/130'),
  ('ev:geology130_soil_horizon_forms', 'obj:soil_horizon', 'sg', 'образовываться/образоваться', '', 0, NULL, 'world:geology/130'),
  ('ev:geology130_landslide_moves', 'obj:landslide', 'sg', 'двигаться/сдвинуться', 'вниз по склон:dat_sg', 0, NULL, 'world:geology/130'),
  ('ev:geology130_debris_flow_moves', 'obj:debris_flow', 'sg', 'двигаться/сдвинуться', 'вниз по долина:dat_sg', 0, NULL, 'world:geology/130'),
  ('ev:geology130_aftershock_follows', 'obj:aftershock', 'sg', 'происходить/произойти', 'после землетрясение:gen_sg', 0, NULL, 'world:geology/130'),
  ('ev:geology130_gradient_rises', 'obj:geothermal_gradient', 'sg', 'повышаться/повыситься', 'с глубина:ins_sg', 0, NULL, 'world:geology/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:geology_plate_converges', 'ev:geology130_plate_uplifts', 1, 'world:geology/130'),
  ('ev:geology130_plate_uplifts', 'ev:geology130_mountain_builds', 1, 'world:geology/130'),
  ('ev:geology_plate_converges', 'ev:geology130_crust_subsides', 2, 'world:geology/130'),
  ('ev:geology130_gradient_rises', 'ev:geology130_metamorphism_changes', 1, 'world:geology/130'),
  ('ev:geology130_metamorphism_changes', 'ev:geology130_vein_fills', 2, 'world:geology/130'),
  ('ev:rain_falls', 'ev:geology130_soil_horizon_forms', 13, 'world:geology/130'),
  ('ev:geology_river_erodes', 'ev:geology130_debris_flow_moves', 2, 'world:geology/130'),
  ('ev:geology130_landslide_moves', 'ev:geology130_debris_flow_moves', 3, 'world:geology/130'),
  ('ev:geology_earthquake_occurs', 'ev:geology130_aftershock_follows', 1, 'world:geology/130'),
  ('ev:geology130_mountain_builds', 'ev:geology130_gradient_rises', 2, 'world:geology/130');
