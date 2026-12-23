-- Математика, задача 80: измерения и единицы — события и причины. Поверка прибора и погрешность, нагрев металла
-- и удлинение линейки, повторные измерения и среднее, единый эталон и совместимость деталей разных заводов,
-- сравнение весов с эталоном, ход измерения со штангенциркулем и секундомером.
-- Метка строк — source = 'world:mathematics/80'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: школьные учебники физики и математики, Большая российская энциклопедия, статьи «Погрешность измерения»,
-- «Поверка средств измерений», «Эталон», «Международная система единиц».

DELETE FROM rita_event WHERE source = 'world:mathematics/80';
DELETE FROM rita_causal WHERE source = 'world:mathematics/80';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:measure_device_unchecked', 'obj:device', 'sg', 'применяться/примениться', 'без проверка:gen_sg', 0, NULL, 'world:mathematics/80'),
  ('ev:measure_device_verified', 'obj:device', 'sg', 'проверяться/провериться', 'по эталон:dat_sg', 0, NULL, 'world:mathematics/80'),
  ('ev:measure_error_appears', 'obj:measurement_error', 'sg', 'появляться/появиться', '', 0, NULL, 'world:mathematics/80'),
  ('ev:measure_accuracy_grows', 'obj:measurement_accuracy', 'sg', 'повышаться/повыситься', '', 0, NULL, 'world:mathematics/80'),
  ('ev:measure_metal_heats', 'obj:metal', 'sg', 'нагреваться/нагреться', '', 0, NULL, 'world:mathematics/80'),
  ('ev:measure_temperature_rises', 'obj:temperature', 'sg', 'повышаться/повыситься', '', 0, NULL, 'world:mathematics/80'),
  ('ev:measure_ruler_lengthens', 'obj:ruler', 'sg', 'удлиняться/удлиниться', '', 0, NULL, 'world:mathematics/80'),
  ('ev:measure_repeated', 'obj:measurement', 'sg', 'повторяться/повториться', '', 0, NULL, 'world:mathematics/80'),
  ('ev:measure_average_found', 'obj:average', 'sg', 'находиться/найтись', '', 0, NULL, 'world:mathematics/80'),
  ('ev:measure_standard_used', 'obj:standard_measure', 'sg', 'применяться/примениться', '', 0, NULL, 'world:mathematics/80'),
  ('ev:measure_si_adopted', 'obj:si_system', 'sg', 'приниматься/приняться', '', 0, NULL, 'world:mathematics/80'),
  ('ev:measure_factories_use_units', 'obj:factory', 'pl', 'применять/применить', 'единица:acc_sg измерение:gen_sg', 0, NULL, 'world:mathematics/80'),
  ('ev:measure_parts_match', 'obj:part', 'pl', 'подходить/подойти', 'друг к друг:dat_sg', 0, NULL, 'world:mathematics/80'),
  ('ev:measure_scales_compared', 'obj:scales', 'pl', 'сравниваться/сравниться', 'с эталон:ins_sg', 0, NULL, 'world:mathematics/80'),
  ('ev:measure_caliper_measures', 'obj:caliper', 'sg', 'измерять/измерить', 'размер:acc_sg', 0, NULL, 'world:mathematics/80'),
  ('ev:measure_stopwatch_starts', 'obj:stopwatch', 'sg', 'включаться/включиться', '', 0, NULL, 'world:mathematics/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:measure_device_unchecked', 'ev:measure_error_appears', 1, 'world:mathematics/80'),
  ('ev:measure_ruler_lengthens', 'ev:measure_error_appears', 2, 'world:mathematics/80'),
  ('ev:measure_metal_heats', 'ev:measure_temperature_rises', 1, 'world:mathematics/80'),
  ('ev:measure_temperature_rises', 'ev:measure_ruler_lengthens', 1, 'world:mathematics/80'),
  ('ev:measure_device_verified', 'ev:measure_accuracy_grows', 1, 'world:mathematics/80'),
  ('ev:measure_repeated', 'ev:measure_average_found', 1, 'world:mathematics/80'),
  ('ev:measure_average_found', 'ev:measure_accuracy_grows', 2, 'world:mathematics/80'),
  ('ev:measure_scales_compared', 'ev:measure_accuracy_grows', 3, 'world:mathematics/80'),
  ('ev:measure_standard_used', 'ev:measure_factories_use_units', 1, 'world:mathematics/80'),
  ('ev:measure_si_adopted', 'ev:measure_factories_use_units', 2, 'world:mathematics/80'),
  ('ev:measure_factories_use_units', 'ev:measure_parts_match', 1, 'world:mathematics/80'),
  ('ev:measure_standard_used', 'ev:measure_parts_match', 2, 'world:mathematics/80'),
  ('ev:measure_caliper_measures', 'ev:measurement_done', 1, 'world:mathematics/80'),
  ('ev:measure_stopwatch_starts', 'ev:measurement_done', 2, 'world:mathematics/80');
