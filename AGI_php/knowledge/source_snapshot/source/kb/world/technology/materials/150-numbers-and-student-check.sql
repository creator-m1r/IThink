-- Материаловедение: дополнительные числа и связи для проверки ученика.
-- Метка строк — source = 'world:materials/150'. Новых понятий нет.
-- Источники: ГОСТ 1050-2013, ГОСТ 5632-2014, ГОСТ 4784-2019,
-- ГОСТ 1583-93, ASM Handbook, том 2, и справочные данные по теплопроводности материалов.

DELETE FROM rita_relation WHERE source = 'world:materials/150';
DELETE FROM rita_measure WHERE source LIKE 'world:materials/150%';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:tensile_test', 'has_part', 'obj:specimen_material', 1, 1, 'kb', 'world:materials/150', 'kb'),
  ('obj:hardness_test', 'has_part', 'obj:specimen_material', 1, 1, 'kb', 'world:materials/150', 'kb'),
  ('obj:impact_test', 'has_part', 'obj:specimen_material', 1, 1, 'kb', 'world:materials/150', 'kb'),
  ('obj:bending_test', 'has_part', 'obj:specimen_material', 1, 1, 'kb', 'world:materials/150', 'kb'),
  ('obj:ultrasonic_material_test', 'has_part', 'obj:specimen_material', 1, 1, 'kb', 'world:materials/150', 'kb'),
  ('obj:powder_metallurgy', 'has_part', 'obj:sintering', 1, 1, 'kb', 'world:materials/150', 'kb'),
  ('obj:material_coating', 'used_for', 'act:process', NULL, 1, 'kb', 'world:materials/150', 'kb'),
  ('obj:casting_process', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/150', 'kb'),
  ('obj:forging_process', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/150', 'kb'),
  ('obj:welding_process', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/150', 'kb'),
  ('obj:metallography', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:materials/150', 'kb'),
  ('obj:phase_diagram', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:materials/150', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:steel_st3', 'thermal_conductivity_additional', 'коэффициент теплопроводности', 50, 1, 'Вт/(м·К)', 'ориентировочное значение для углеродистой стали при комнатной температуре', 'kb', 'world:materials/150 — справочные данные по теплопроводности конструкционных сталей'),
  ('obj:steel_09g2s', 'thermal_conductivity_additional', 'коэффициент теплопроводности', 45, 1, 'Вт/(м·К)', 'ориентировочное значение для низколегированной стали при комнатной температуре', 'kb', 'world:materials/150 — справочные данные по стали 09Г2С'),
  ('obj:steel_12h18n10t', 'thermal_conductivity_additional', 'коэффициент теплопроводности', 15, 1, 'Вт/(м·К)', 'ориентировочное значение для аустенитной нержавеющей стали при комнатной температуре', 'kb', 'world:materials/150 — ГОСТ 5632-2014, коррозионностойкие стали'),
  ('obj:steel_40h', 'thermal_conductivity_additional', 'коэффициент теплопроводности', 44, 1, 'Вт/(м·К)', 'ориентировочное значение для конструкционной легированной стали при комнатной температуре', 'kb', 'world:materials/150 — справочные данные по стали 40Х'),
  ('obj:alloy_amg6', 'thermal_conductivity_additional', 'коэффициент теплопроводности', 120, 1, 'Вт/(м·К)', 'ориентировочное значение для отожжённого алюминиевого сплава при комнатной температуре', 'kb', 'world:materials/150 — ГОСТ 4784-2019, сплав АМг6'),
  ('obj:alloy_d16', 'thermal_conductivity_additional', 'коэффициент теплопроводности', 160, 1, 'Вт/(м·К)', 'ориентировочное значение для алюминиевого сплава Д16Т при комнатной температуре', 'kb', 'world:materials/150 — ГОСТ 4784-2019, сплав Д16'),
  ('obj:titanium', 'thermal_conductivity_additional', 'коэффициент теплопроводности', 219, 10, 'Вт/(м·К)', 'ориентировочное значение для технически чистого титана при комнатной температуре', 'kb', 'world:materials/150 — Большая российская энциклопедия, статья «Титан»'),
  ('obj:concrete', 'thermal_conductivity_additional', 'коэффициент теплопроводности', 17, 10, 'Вт/(м·К)', 'ориентировочное значение для тяжёлого бетона в сухом состоянии; зависит от влажности и состава', 'kb', 'world:materials/150 — справочные данные по теплопроводности тяжёлого бетона'),
  ('obj:ceramic', 'thermal_conductivity_additional', 'коэффициент теплопроводности', 15, 1, 'Вт/(м·К)', 'ориентировочное значение для плотной технической керамики; зависит от состава и пористости', 'kb', 'world:materials/150 — Большая российская энциклопедия, статья «Керамика»'),
  ('obj:polyethylene', 'thermal_conductivity_additional', 'коэффициент теплопроводности', 42, 100, 'Вт/(м·К)', 'ориентировочное значение для полиэтилена при комнатной температуре', 'kb', 'world:materials/150 — Большая российская энциклопедия, статья «Полиэтилен»'),
  ('obj:nylon', 'thermal_conductivity_additional', 'коэффициент теплопроводности', 25, 100, 'Вт/(м·К)', 'ориентировочное значение для полиамида 6 без наполнителей при комнатной температуре', 'kb', 'world:materials/150 — Encyclopaedia Britannica, статья «Nylon»'),
  ('obj:rubber', 'thermal_conductivity_additional', 'коэффициент теплопроводности', 16, 100, 'Вт/(м·К)', 'ориентировочное значение для мягкой резины при комнатной температуре; зависит от состава', 'kb', 'world:materials/150 — Большая российская энциклопедия, статья «Резина»');
