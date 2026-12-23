-- Математика, задача 180: события и причины в расчёте по формулам конструктора —
-- масштабирование площади и объёма, теорема Пифагора, тригонометрия, перевод угла в радианы,
-- масса через плотность и её переход в нагрузку на деталь.
-- Метка строк — source = 'world:mathematics/180'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: школьный курс геометрии (7–11 классы), школьный курс физики (7 класс).

DELETE FROM rita_event WHERE source = 'world:mathematics/180';
DELETE FROM rita_causal WHERE source = 'world:mathematics/180';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:math180_radius_doubles', 'obj:radius', 'sg', 'удваиваться/удвоиться', '', 0, NULL, 'world:mathematics/180'),
  ('ev:math180_circle_area_grows', 'obj:circle_area', 'sg', 'увеличиваться/увеличиться', 'в четыре раза', 0, NULL, 'world:mathematics/180'),
  ('ev:math180_edge_doubles', 'obj:edge', 'sg', 'удваиваться/удвоиться', 'куб:gen_sg', 1, NULL, 'world:mathematics/180'),
  ('ev:math180_volume_grows', 'obj:volume', 'sg', 'увеличиваться/увеличиться', 'в восемь раз', 0, NULL, 'world:mathematics/180'),
  ('ev:math180_catheti_known', 'obj:cathetus', 'pl', 'задаваться/задаться', '', 0, NULL, 'world:mathematics/180'),
  ('ev:math180_hypotenuse_known', 'obj:hypotenuse', 'sg', 'задаваться/задаться', '', 0, NULL, 'world:mathematics/180'),
  ('ev:math180_pythagorean_applied', 'obj:pythagorean_theorem', 'sg', 'применяться/примениться', '', 0, NULL, 'world:mathematics/180'),
  ('ev:math180_hypotenuse_found', 'obj:hypotenuse', 'sg', 'находиться/найтись', '', 0, NULL, 'world:mathematics/180'),
  ('ev:math180_cathetus_found', 'obj:cathetus', 'sg', 'находиться/найтись', '', 0, NULL, 'world:mathematics/180'),
  ('ev:math180_angle_measured', 'obj:angle', 'sg', 'измеряться', '', 0, NULL, 'world:mathematics/180'),
  ('ev:math180_angle_converted', 'obj:angle', 'sg', 'переводиться/перевестись', 'в радиан:acc_pl', 0, NULL, 'world:mathematics/180'),
  ('ev:math180_sine_found', 'obj:sine', 'sg', 'вычисляться', '', 0, NULL, 'world:mathematics/180'),
  ('ev:math180_cosine_found', 'obj:cosine', 'sg', 'вычисляться', '', 0, NULL, 'world:mathematics/180'),
  ('ev:math180_tangent_found', 'obj:tangent', 'sg', 'вычисляться', '', 0, NULL, 'world:mathematics/180'),
  ('ev:math180_volume_formula_applied', 'obj:volume_formula', 'sg', 'применяться/примениться', '', 0, NULL, 'world:mathematics/180'),
  ('ev:math180_volume_found', 'obj:volume', 'sg', 'находиться/найтись', '', 0, NULL, 'world:mathematics/180'),
  ('ev:math180_density_measured', 'obj:density', 'sg', 'измеряться', '', 0, NULL, 'world:mathematics/180'),
  ('ev:math180_mass_found', 'obj:mass', 'sg', 'находиться/найтись', '', 0, NULL, 'world:mathematics/180'),
  ('ev:math180_mass_grows', 'obj:mass', 'sg', 'расти', '', 0, NULL, 'world:mathematics/180'),
  ('ev:math180_part_heavier', 'obj:part', 'sg', 'становиться/стать', 'тяжёлый:ins_sg_f', 0, 'тяжёлый', 'world:mathematics/180'),
  ('ev:math180_load_calculated', 'obj:load', 'sg', 'рассчитываться/рассчитаться', '', 0, NULL, 'world:mathematics/180');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:math180_radius_doubles', 'ev:math180_circle_area_grows', 1, 'world:mathematics/180'),
  ('ev:math180_edge_doubles', 'ev:math180_volume_grows', 1, 'world:mathematics/180'),
  ('ev:math180_volume_grows', 'ev:math180_mass_grows', 1, 'world:mathematics/180'),
  ('ev:math180_mass_grows', 'ev:math180_part_heavier', 1, 'world:mathematics/180'),
  ('ev:math180_catheti_known', 'ev:math180_pythagorean_applied', 1, 'world:mathematics/180'),
  ('ev:math180_hypotenuse_known', 'ev:math180_pythagorean_applied', 2, 'world:mathematics/180'),
  ('ev:math180_pythagorean_applied', 'ev:math180_hypotenuse_found', 1, 'world:mathematics/180'),
  ('ev:math180_pythagorean_applied', 'ev:math180_cathetus_found', 2, 'world:mathematics/180'),
  ('ev:math180_angle_measured', 'ev:math180_angle_converted', 1, 'world:mathematics/180'),
  ('ev:math180_angle_converted', 'ev:math180_sine_found', 1, 'world:mathematics/180'),
  ('ev:math180_angle_converted', 'ev:math180_cosine_found', 2, 'world:mathematics/180'),
  ('ev:math180_angle_converted', 'ev:math180_tangent_found', 3, 'world:mathematics/180'),
  ('ev:math180_volume_formula_applied', 'ev:math180_volume_found', 1, 'world:mathematics/180'),
  ('ev:math180_volume_found', 'ev:math180_mass_found', 1, 'world:mathematics/180'),
  ('ev:math180_density_measured', 'ev:math180_mass_found', 2, 'world:mathematics/180'),
  ('ev:math180_mass_found', 'ev:math180_load_calculated', 1, 'world:mathematics/180');
