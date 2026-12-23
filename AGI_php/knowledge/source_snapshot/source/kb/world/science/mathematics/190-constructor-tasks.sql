-- Математика, задача 190: задачи конструктора — как формулы помогают считать деталь:
-- масса по объёму и плотности, площадь окраски, длина и объём сварного шва, развёртка поверхности,
-- раскрой листа, диагональ по теореме Пифагора, уклон через синус, объёмы тел вращения и длина окружности.
-- Метка строк — source = 'world:mathematics/190'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: школьный курс геометрии (7–11 классы), школьный курс физики (7 класс),
-- «Математический энциклопедический словарь».

DELETE FROM rita_concept WHERE source = 'world:mathematics/190';
DELETE FROM rita_relation WHERE source = 'world:mathematics/190';
DELETE FROM rita_essence WHERE source = 'world:mathematics/190';
DELETE FROM rita_domain_member WHERE source = 'world:mathematics/190';
DELETE FROM rita_event WHERE source = 'world:mathematics/190';
DELETE FROM rita_causal WHERE source = 'world:mathematics/190';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:unfold_surface', 'object', 'развёртка', '', 'поверхность:gen_sg', 'f', 'kb', 'world:mathematics/190', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:unfold_surface', 'is_a', 'obj:geometric_figure', NULL, 1, 'kb', 'world:mathematics/190', 'kb'),
  ('obj:unfold_surface', 'has_quality', 'obj:area', NULL, 2, 'kb', 'world:mathematics/190', 'kb'),
  ('obj:unfold_surface', 'used_for', 'act:design', NULL, 1, 'kb', 'world:mathematics/190', 'kb'),
  ('obj:area_formula', 'used_for', 'act:make_things', NULL, 5, 'kb', 'world:mathematics/190', 'kb'),
  ('obj:volume_formula', 'used_for', 'act:make_things', NULL, 5, 'kb', 'world:mathematics/190', 'kb'),
  ('obj:mass_formula', 'used_for', 'act:make_things', NULL, 5, 'kb', 'world:mathematics/190', 'kb'),
  ('obj:pythagorean_theorem', 'used_for', 'act:make_things', NULL, 5, 'kb', 'world:mathematics/190', 'kb'),
  ('obj:surface_area', 'used_for', 'act:make_things', NULL, 4, 'kb', 'world:mathematics/190', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:unfold_surface', 1, 'essential', 'is_a', 'obj:geometric_figure', 'развёртка поверхности — плоская фигура, которую получают разгибанием поверхности тела на плоскость', 'world:mathematics/190 — учебник геометрии, 10–11 классы, раздел о развёртках'),
  ('obj:unfold_surface', 2, 'fact', 'fact', '', 'По развёртке находят размеры заготовки для изготовления детали из листа.', 'world:mathematics/190 — учебник геометрии, 10–11 классы, раздел о развёртках');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.mathematics', 'obj:unfold_surface', 'world:mathematics/190');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:math190_part_volume_computed', 'obj:volume', 'sg', 'вычисляться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_density_known', 'obj:density', 'sg', 'задаваться/задаться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_part_mass_computed', 'obj:mass', 'sg', 'вычисляться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_surface_area_computed', 'obj:surface_area', 'sg', 'вычисляться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_paint_used', 'obj:paint', 'sg', 'расходоваться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_part_painted', 'obj:part', 'sg', 'покрываться/покрыться', 'краска:ins_sg', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_seam_length_measured', 'obj:weld_seam', 'sg', 'измеряться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_seam_volume_computed', 'obj:volume', 'sg', 'вычисляться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_electrode_mass_computed', 'obj:mass', 'sg', 'вычисляться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_surface_unfolded', 'obj:unfold_surface', 'sg', 'строиться/построиться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_blank_formed', 'obj:workpiece', 'sg', 'получаться/получиться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_sheet_area_computed', 'obj:area', 'sg', 'вычисляться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_cutting_planned', 'obj:furniture_cutting', 'sg', 'рассчитываться/рассчитаться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_pythagorean_used', 'obj:pythagorean_theorem', 'sg', 'применяться/примениться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_brace_length_computed', 'obj:hypotenuse', 'sg', 'вычисляться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_angle_set', 'obj:angle', 'sg', 'задаваться/задаться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_sine_computed', 'obj:sine', 'sg', 'вычисляться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_rafter_length_computed', 'obj:hypotenuse', 'sg', 'вычисляться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_pipe_volume_computed', 'obj:cylinder_volume', 'sg', 'вычисляться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_pipe_mass_computed', 'obj:mass', 'sg', 'вычисляться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_flange_area_computed', 'obj:circle_area', 'sg', 'вычисляться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_flange_mass_computed', 'obj:mass', 'sg', 'вычисляться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_circumference_computed', 'obj:circle_length', 'sg', 'вычисляться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_pipe_covered', 'obj:pipe', 'sg', 'покрываться/покрыться', 'изоляция:ins_sg', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_cone_volume_computed', 'obj:cone_volume', 'sg', 'вычисляться', '', 0, NULL, 'world:mathematics/190'),
  ('ev:math190_hopper_mass_computed', 'obj:mass', 'sg', 'вычисляться', '', 0, NULL, 'world:mathematics/190');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:math190_part_volume_computed', 'ev:math190_part_mass_computed', 1, 'world:mathematics/190'),
  ('ev:math190_density_known', 'ev:math190_part_mass_computed', 2, 'world:mathematics/190'),
  ('ev:math190_surface_area_computed', 'ev:math190_paint_used', 1, 'world:mathematics/190'),
  ('ev:math190_paint_used', 'ev:math190_part_painted', 1, 'world:mathematics/190'),
  ('ev:math190_seam_length_measured', 'ev:math190_seam_volume_computed', 1, 'world:mathematics/190'),
  ('ev:math190_seam_volume_computed', 'ev:math190_electrode_mass_computed', 1, 'world:mathematics/190'),
  ('ev:math190_surface_area_computed', 'ev:math190_surface_unfolded', 2, 'world:mathematics/190'),
  ('ev:math190_surface_unfolded', 'ev:math190_blank_formed', 1, 'world:mathematics/190'),
  ('ev:math190_blank_formed', 'ev:math190_sheet_area_computed', 1, 'world:mathematics/190'),
  ('ev:math190_sheet_area_computed', 'ev:math190_cutting_planned', 1, 'world:mathematics/190'),
  ('ev:math180_catheti_known', 'ev:math190_pythagorean_used', 1, 'world:mathematics/190'),
  ('ev:math190_pythagorean_used', 'ev:math190_brace_length_computed', 1, 'world:mathematics/190'),
  ('ev:math190_angle_set', 'ev:math190_sine_computed', 1, 'world:mathematics/190'),
  ('ev:math190_sine_computed', 'ev:math190_rafter_length_computed', 1, 'world:mathematics/190'),
  ('ev:math190_pipe_volume_computed', 'ev:math190_pipe_mass_computed', 1, 'world:mathematics/190'),
  ('ev:math190_density_known', 'ev:math190_pipe_mass_computed', 2, 'world:mathematics/190'),
  ('ev:math190_flange_area_computed', 'ev:math190_flange_mass_computed', 1, 'world:mathematics/190'),
  ('ev:math190_density_known', 'ev:math190_flange_mass_computed', 2, 'world:mathematics/190'),
  ('ev:math190_circumference_computed', 'ev:math190_pipe_covered', 1, 'world:mathematics/190'),
  ('ev:math190_cone_volume_computed', 'ev:math190_hopper_mass_computed', 1, 'world:mathematics/190'),
  ('ev:math190_density_known', 'ev:math190_hopper_mass_computed', 2, 'world:mathematics/190');
