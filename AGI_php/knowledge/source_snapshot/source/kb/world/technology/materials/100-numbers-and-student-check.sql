-- Материаловедение: численные параметры материалов и связи для проверки знаний ученика.
-- Метка строк — source = 'world:materials/100'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: ГОСТ 380-2005, ГОСТ 19281-2014, ГОСТ 5632-2014, ГОСТ 4543-2016,
-- ГОСТ 4784-2019, СП 63.13330.2018, Большая российская энциклопедия, статьи «Титан»,
-- «Полиэтилен», «Нейлон», «Углеродные волокна»; ASM Handbook, том 2.

DELETE FROM rita_relation WHERE source = 'world:materials/100';
DELETE FROM rita_measure WHERE source LIKE 'world:materials/100%';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:material_test', 'used_for', 'act:test', NULL, 1, 'kb', 'world:materials/100', 'kb'),
  ('obj:tensile_test', 'used_for', 'act:test', NULL, 1, 'kb', 'world:materials/100', 'kb'),
  ('obj:hardness_test', 'used_for', 'act:test', NULL, 1, 'kb', 'world:materials/100', 'kb'),
  ('obj:metallography', 'used_for', 'act:research', NULL, 1, 'kb', 'world:materials/100', 'kb'),
  ('obj:hardness_device', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:materials/100', 'kb'),
  ('obj:phase_diagram', 'used_for', 'act:research', NULL, 1, 'kb', 'world:materials/100', 'kb'),
  ('obj:powder_metallurgy', 'used_for', 'act:process', NULL, 1, 'kb', 'world:materials/100', 'kb'),
  ('obj:sintering', 'used_for', 'act:process', NULL, 1, 'kb', 'world:materials/100', 'kb'),
  ('obj:casting_process', 'used_for', 'act:process', NULL, 1, 'kb', 'world:materials/100', 'kb'),
  ('obj:material_coating', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/100', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:steel_st3', 'elastic_modulus_standard', 'модуль упругости', 210, 1, 'ГПа', 'ориентировочное значение для стали Ст3 при комнатной температуре', 'kb', 'world:materials/100 — ГОСТ 380-2005, сталь Ст3сп'),
  ('obj:steel_09g2s', 'elastic_modulus_standard', 'модуль упругости', 210, 1, 'ГПа', 'ориентировочное значение для низколегированной стали при комнатной температуре', 'kb', 'world:materials/100 — ГОСТ 19281-2014, сталь 09Г2С'),
  ('obj:steel_12h18n10t', 'elastic_modulus_standard', 'модуль упругости', 193, 1, 'ГПа', 'ориентировочное значение для аустенитной нержавеющей стали при комнатной температуре', 'kb', 'world:materials/100 — ГОСТ 5632-2014, сталь 12Х18Н10Т'),
  ('obj:steel_40h', 'elastic_modulus_standard', 'модуль упругости', 210, 1, 'ГПа', 'ориентировочное значение для конструкционной стали при комнатной температуре', 'kb', 'world:materials/100 — ГОСТ 4543-2016, сталь 40Х'),
  ('obj:alloy_amg6', 'thermal_conductivity', 'коэффициент теплопроводности', 120, 1, 'Вт/(м·К)', 'ориентировочное значение для отожжённого алюминиевого сплава при комнатной температуре', 'kb', 'world:materials/100 — ГОСТ 4784-2019, сплав АМг6'),
  ('obj:alloy_d16', 'thermal_conductivity', 'коэффициент теплопроводности', 160, 1, 'Вт/(м·К)', 'ориентировочное значение для алюминиевого сплава Д16Т при комнатной температуре', 'kb', 'world:materials/100 — ГОСТ 4784-2019, сплав Д16'),
  ('obj:titanium', 'melting_temperature', 'температура плавления', 1668, 1, '°C', 'технически чистый титан при нормальном давлении', 'kb', 'world:materials/100 — Большая российская энциклопедия, статья «Титан»'),
  ('obj:carbon_fiber', 'thermal_conductivity_typical', 'коэффициент теплопроводности', 10, 1, 'Вт/(м·К)', 'ориентировочное значение для углеродного волокна; зависит от вида волокна и направления измерения', 'kb', 'world:materials/100 — Большая российская энциклопедия, статья «Углеродные волокна»'),
  ('obj:polyethylene', 'melting_temperature', 'температура плавления', 130, 1, '°C', 'ориентировочное значение для полиэтилена высокого давления; зависит от марки', 'kb', 'world:materials/100 — Большая российская энциклопедия, статья «Полиэтилен»'),
  ('obj:nylon', 'melting_temperature', 'температура плавления', 220, 1, '°C', 'ориентировочное значение для полиамида 6 без наполнителей', 'kb', 'world:materials/100 — Encyclopaedia Britannica, статья «Nylon»'),
  ('obj:concrete', 'elastic_modulus_b25', 'модуль упругости', 30, 1, 'ГПа', 'ориентировочное значение для тяжёлого бетона класса B25 в возрасте 28 суток', 'kb', 'world:materials/100 — СП 63.13330.2018, тяжёлый бетон класса B25'),
  ('obj:ceramic', 'melting_temperature_typical', 'температура плавления', 2000, 1, '°C', 'ориентировочный диапазон плотной технической керамики зависит от состава', 'kb', 'world:materials/100 — Большая российская энциклопедия, статья «Керамика»'),
  ('obj:rubber', 'elastic_modulus_typical', 'модуль упругости', 1, 100, 'ГПа', 'ориентировочное значение для мягкой резины; зависит от состава и степени вулканизации', 'kb', 'world:materials/100 — Большая российская энциклопедия, статья «Резина»');
