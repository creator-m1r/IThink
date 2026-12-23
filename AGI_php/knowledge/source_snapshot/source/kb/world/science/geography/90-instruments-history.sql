-- География: приборы и прогноз погоды — понятия, связи, события с причинами и продолжение истории области.
-- Гигрометр, метеостанция, метеорологический спутник, анемометр, дождемер, радиозонд, метеорологический радар,
-- барограф и термограф дополняют уже записанные термометр, барометр и флюгер. События показывают, как падение
-- давления предвещает дождь, как флюгер поворачивается при смене направления ветра и как приборы и спутники дают
-- данные для прогноза. История области продолжена шагами n = 15…22 после последнего записанного шага (n = 14,
-- 2000 год) — о метеорологических спутниках с 2002 по 2024 год; более ранние вехи (барометр Торричелли 1643 года,
-- шкала Цельсия 1742 года, прогнозы Фицроя 1861 года, первый метеоспутник 1960 года) записаны фактами.
-- Метка строк — source = 'world:geography/90'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Гигрометр», «Метеорологическая станция», «Метеорологический
-- спутник», «Анемометр», «Осадкомер», «Радиозонд», «Метеорологический радиолокатор», «Барограф», «Термограф»;
-- школьные учебники географии и физики; EUMETSAT, NASA, ESA/JAXA — сведения о запусках спутников.

DELETE FROM rita_concept WHERE source = 'world:geography/90';
DELETE FROM rita_relation WHERE source = 'world:geography/90';
DELETE FROM rita_essence WHERE source = 'world:geography/90';
DELETE FROM rita_domain_member WHERE source = 'world:geography/90';
DELETE FROM rita_event WHERE source = 'world:geography/90';
DELETE FROM rita_causal WHERE source = 'world:geography/90';
DELETE FROM rita_history WHERE source LIKE 'world:geography/90%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:hygrometer', 'object', 'гигрометр', '', '', 'm', 'kb', 'world:geography/90', 'kb', NULL),
  ('obj:weather_station', 'object', 'метеостанция', '', '', 'f', 'kb', 'world:geography/90', 'kb', NULL),
  ('obj:weather_satellite', 'object', 'спутник', 'метеорологический', '', 'm', 'kb', 'world:geography/90', 'kb', NULL),
  ('obj:anemometer', 'object', 'анемометр', '', '', 'm', 'kb', 'world:geography/90', 'kb', NULL),
  ('obj:rain_gauge', 'object', 'дождемер', '', '', 'm', 'kb', 'world:geography/90', 'kb', NULL),
  ('obj:radiosonde', 'object', 'радиозонд', '', '', 'm', 'kb', 'world:geography/90', 'kb', NULL),
  ('obj:weather_radar', 'object', 'радар', 'метеорологический', '', 'm', 'kb', 'world:geography/90', 'kb', NULL),
  ('obj:barograph', 'object', 'барограф', '', '', 'm', 'kb', 'world:geography/90', 'kb', NULL),
  ('obj:thermograph', 'object', 'термограф', '', '', 'm', 'kb', 'world:geography/90', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hygrometer', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:geography/90', 'kb'),
  ('obj:weather_station', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:geography/90', 'kb'),
  ('obj:weather_satellite', 'is_a', 'obj:spacecraft', NULL, 1, 'kb', 'world:geography/90', 'kb'),
  ('obj:anemometer', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:geography/90', 'kb'),
  ('obj:rain_gauge', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:geography/90', 'kb'),
  ('obj:radiosonde', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:geography/90', 'kb'),
  ('obj:weather_radar', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:geography/90', 'kb'),
  ('obj:barograph', 'is_a', 'obj:barometer', NULL, 1, 'kb', 'world:geography/90', 'kb'),
  ('obj:thermograph', 'is_a', 'obj:thermometer', NULL, 1, 'kb', 'world:geography/90', 'kb'),
  ('obj:hygrometer', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:geography/90', 'kb'),
  ('obj:weather_station', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:geography/90', 'kb'),
  ('obj:weather_satellite', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:geography/90', 'kb'),
  ('obj:anemometer', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:geography/90', 'kb'),
  ('obj:rain_gauge', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:geography/90', 'kb'),
  ('obj:radiosonde', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:geography/90', 'kb'),
  ('obj:weather_radar', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:geography/90', 'kb'),
  ('obj:barograph', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:geography/90', 'kb'),
  ('obj:thermograph', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:geography/90', 'kb'),
  ('obj:weather_station', 'has_part', 'obj:thermometer', NULL, 1, 'kb', 'world:geography/90', 'kb'),
  ('obj:weather_station', 'has_part', 'obj:barometer', NULL, 2, 'kb', 'world:geography/90', 'kb'),
  ('obj:weather_station', 'has_part', 'obj:hygrometer', NULL, 3, 'kb', 'world:geography/90', 'kb'),
  ('obj:weather_station', 'has_part', 'obj:anemometer', NULL, 4, 'kb', 'world:geography/90', 'kb'),
  ('obj:weather_station', 'has_part', 'obj:rain_gauge', NULL, 5, 'kb', 'world:geography/90', 'kb'),
  ('obj:weather_station', 'has_part', 'obj:weather_vane', NULL, 6, 'kb', 'world:geography/90', 'kb'),
  ('obj:weather_station', 'has_part', 'obj:thermograph', NULL, 7, 'kb', 'world:geography/90', 'kb'),
  ('obj:thermometer', 'has_quality', 'obj:temperature', NULL, 1, 'kb', 'world:geography/90', 'kb'),
  ('obj:barometer', 'has_quality', 'obj:pressure', NULL, 1, 'kb', 'world:geography/90', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hygrometer', 1, 'essential', 'is_a', 'obj:device', 'гигрометр — прибор для измерения влажности воздуха', 'world:geography/90'),
  ('obj:hygrometer', 2, 'fact', 'fact', '', 'В волосяном гигрометре используется свойство обезжиренного волоса удлиняться при повышении влажности воздуха.', 'world:geography/90'),
  ('obj:weather_station', 1, 'essential', 'is_a', 'obj:place', 'метеостанция — площадка с приборами, где измеряют температуру, давление, влажность и ветер', 'world:geography/90'),
  ('obj:weather_station', 2, 'fact', 'fact', '', 'На метеостанции измерения проводят в установленные сроки, чтобы данные разных станций можно было сравнивать.', 'world:geography/90'),
  ('obj:weather_satellite', 1, 'essential', 'is_a', 'obj:spacecraft', 'метеорологический спутник — космический аппарат, который наблюдает облака, поверхность Земли и атмосферу из космоса', 'world:geography/90'),
  ('obj:weather_satellite', 2, 'fact', 'fact', '', 'Первый метеорологический спутник TIROS-1 был запущен в 1960 году.', 'world:geography/90'),
  ('obj:anemometer', 1, 'essential', 'is_a', 'obj:device', 'анемометр — прибор для измерения скорости ветра', 'world:geography/90'),
  ('obj:anemometer', 2, 'fact', 'fact', '', 'Чашечный анемометр определяет скорость ветра по скорости вращения чашек.', 'world:geography/90'),
  ('obj:rain_gauge', 1, 'essential', 'is_a', 'obj:device', 'дождемер — прибор для измерения количества выпавших осадков', 'world:geography/90'),
  ('obj:rain_gauge', 2, 'fact', 'fact', '', 'Дождемер собирает осадки в сосуд, а высоту слоя воды измеряют в миллиметрах.', 'world:geography/90'),
  ('obj:radiosonde', 1, 'essential', 'is_a', 'obj:device', 'радиозонд — прибор, который поднимают в атмосферу на шаре и который передаёт данные о температуре, давлении и влажности по радио', 'world:geography/90'),
  ('obj:radiosonde', 2, 'fact', 'fact', '', 'Радиозонд поднимается на высоту до десятков километров и позволяет измерять свойства воздуха на разных высотах.', 'world:geography/90'),
  ('obj:weather_radar', 1, 'essential', 'is_a', 'obj:device', 'метеорологический радар — прибор, который обнаруживает облака и осадки с помощью радиоволн', 'world:geography/90'),
  ('obj:weather_radar', 2, 'fact', 'fact', '', 'Метеорологические радары начали применять после Второй мировой войны для наблюдения за осадками.', 'world:geography/90'),
  ('obj:barograph', 1, 'essential', 'is_a', 'obj:barometer', 'барограф — барометр, который непрерывно записывает атмосферное давление на бумажной ленте', 'world:geography/90'),
  ('obj:barograph', 2, 'fact', 'fact', '', 'Непрерывная запись барографа показывает, как меняется давление в течение суток.', 'world:geography/90'),
  ('obj:thermograph', 1, 'essential', 'is_a', 'obj:thermometer', 'термограф — термометр, который непрерывно записывает температуру на бумажной ленте', 'world:geography/90'),
  ('obj:thermograph', 2, 'fact', 'fact', '', 'Термограф применяют там, где нужен непрерывный ряд температуры, например на метеостанции.', 'world:geography/90'),
  ('obj:barometer', 3, 'fact', 'fact', '', 'В 1643 году Эванджелиста Торричелли измерил атмосферное давление с помощью заполненной ртутью трубки — так был создан ртутный барометр.', 'world:geography/90'),
  ('obj:thermometer', 3, 'fact', 'fact', '', 'В 1742 году Андерс Цельсий предложил температурную шкалу, названную его именем.', 'world:geography/90'),
  ('obj:weather_forecast', 3, 'fact', 'fact', '', 'В 1861 году Роберт Фицрой начал публиковать регулярные прогнозы погоды для моряков.', 'world:geography/90');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geography', 'obj:hygrometer', 'world:geography/90'),
  ('dom:science.geography', 'obj:weather_station', 'world:geography/90'),
  ('dom:science.geography', 'obj:weather_satellite', 'world:geography/90'),
  ('dom:science.geography', 'obj:anemometer', 'world:geography/90'),
  ('dom:science.geography', 'obj:rain_gauge', 'world:geography/90'),
  ('dom:science.geography', 'obj:radiosonde', 'world:geography/90'),
  ('dom:science.geography', 'obj:weather_radar', 'world:geography/90'),
  ('dom:science.geography', 'obj:barograph', 'world:geography/90'),
  ('dom:science.geography', 'obj:thermograph', 'world:geography/90');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:cyclone_approaches', 'obj:cyclone', 'sg', 'приближаться/приблизиться', '', 0, NULL, 'world:geography/90'),
  ('ev:pressure_falls', 'obj:pressure', 'sg', 'падать/упасть', '', 0, NULL, 'world:geography/90'),
  ('ev:wind_changes_direction', 'obj:wind', 'sg', 'менять/изменить', 'направление:acc_sg', 0, NULL, 'world:geography/90'),
  ('ev:weather_vane_turns', 'obj:weather_vane', 'sg', 'поворачиваться/повернуться', '', 0, NULL, 'world:geography/90'),
  ('ev:thermometer_shows_temperature', 'obj:thermometer', 'sg', 'показывать/показать', 'температура:acc_sg', 0, NULL, 'world:geography/90'),
  ('ev:barometer_shows_pressure', 'obj:barometer', 'sg', 'показывать/показать', 'давление:acc_sg', 0, NULL, 'world:geography/90'),
  ('ev:hygrometer_measures_humidity', 'obj:hygrometer', 'sg', 'измерять/измерить', 'влажность:acc_sg', 0, NULL, 'world:geography/90'),
  ('ev:anemometer_measures_wind', 'obj:anemometer', 'sg', 'измерять/измерить', 'скорость:acc_sg ветер:gen_sg', 0, NULL, 'world:geography/90'),
  ('ev:rain_gauge_collects_water', 'obj:rain_gauge', 'sg', 'собирать/собрать', 'вода:acc_sg', 0, NULL, 'world:geography/90'),
  ('ev:weather_radar_detects_clouds', 'obj:weather_radar', 'sg', 'обнаруживать/обнаружить', 'облако:acc_pl', 0, NULL, 'world:geography/90'),
  ('ev:weather_satellite_photographs_clouds', 'obj:weather_satellite', 'sg', 'фотографировать/сфотографировать', 'облако:acc_pl', 0, NULL, 'world:geography/90'),
  ('ev:weather_station_measures', 'obj:weather_station', 'sg', 'измерять/измерить', 'температура:acc_sg и давление:acc_sg', 0, NULL, 'world:geography/90'),
  ('ev:radiosonde_rises', 'obj:radiosonde', 'sg', 'подниматься/подняться', 'в атмосфера:acc_sg', 0, NULL, 'world:geography/90'),
  ('ev:forecast_is_made', 'obj:weather_forecast', 'sg', 'составляться/составиться', '', 0, NULL, 'world:geography/90');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:cyclone_approaches', 'ev:pressure_falls', 1, 'world:geography/90'),
  ('ev:pressure_falls', 'ev:downpour_falls', 2, 'world:geography/90'),
  ('ev:pressure_falls', 'ev:barometer_shows_pressure', 3, 'world:geography/90'),
  ('ev:air_warms', 'ev:wind_changes_direction', 50, 'world:geography/90'),
  ('ev:wind_changes_direction', 'ev:weather_vane_turns', 1, 'world:geography/90'),
  ('ev:air_warms', 'ev:thermometer_shows_temperature', 50, 'world:geography/90'),
  ('ev:water_evaporates', 'ev:hygrometer_measures_humidity', 50, 'world:geography/90'),
  ('ev:wind_blows', 'ev:anemometer_measures_wind', 50, 'world:geography/90'),
  ('ev:rain_falls', 'ev:rain_gauge_collects_water', 50, 'world:geography/90'),
  ('ev:clouds_gather', 'ev:weather_radar_detects_clouds', 50, 'world:geography/90'),
  ('ev:clouds_gather', 'ev:weather_satellite_photographs_clouds', 50, 'world:geography/90'),
  ('ev:weather_station_measures', 'ev:forecast_is_made', 1, 'world:geography/90'),
  ('ev:weather_satellite_photographs_clouds', 'ev:forecast_is_made', 2, 'world:geography/90'),
  ('ev:radiosonde_rises', 'ev:forecast_is_made', 3, 'world:geography/90');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.geography', 15, 2002, '2002', 'В 2002 году был запущен первый спутник второго поколения серии «Метеосат», который передавал снимки облачного покрова с более частой повторяемостью.', 'obj:weather_satellite', 'world:geography/90 — EUMETSAT, история программы Meteosat Second Generation'),
  ('dom:science.geography', 16, 2006, '2006', 'В 2006 году на полярную орбиту вывели метеорологический спутник «Метоп-А», который измеряет температуру и влажность атмосферы по всей планете.', 'obj:weather_satellite', 'world:geography/90 — EUMETSAT, история программы MetOp'),
  ('dom:science.geography', 17, 2014, '2014', 'В 2014 году начал работу спутник для глобального измерения осадков GPM, оснащённый радаром для наблюдения дождя и снега.', 'obj:weather_satellite', 'world:geography/90 — NASA и JAXA, миссия Global Precipitation Measurement'),
  ('dom:science.geography', 18, 2016, '2016', 'В 2016 году был запущен геостационарный спутник GOES-R нового поколения, который ведёт съёмку облаков и гроз с высоким разрешением.', 'obj:weather_satellite', 'world:geography/90 — National Oceanic and Atmospheric Administration, миссия GOES-R'),
  ('dom:science.geography', 19, 2017, '2017', 'В 2017 году запустили спутник JPSS-1, позже названный NOAA-20, для ежедневных измерений температуры и влажности атмосферы.', 'obj:weather_satellite', 'world:geography/90 — National Oceanic and Atmospheric Administration, миссия JPSS'),
  ('dom:science.geography', 20, 2018, '2018', 'В 2018 году Европейское космическое агентство запустило спутник Aeolus с лазерным прибором для измерения профиля ветра.', 'obj:weather_satellite', 'world:geography/90 — Европейское космическое агентство, миссия Aeolus'),
  ('dom:science.geography', 21, 2022, '2022', 'В 2022 году был запущен первый спутник третьего поколения «Метеосат», который снимает атмосферу с более высоким временным разрешением.', 'obj:weather_satellite', 'world:geography/90 — EUMETSAT, программа Meteosat Third Generation'),
  ('dom:science.geography', 22, 2024, '2024', 'В 2024 году на орбиту вывели спутник EarthCARE, который измеряет облака, аэрозоли и излучение атмосферы.', 'obj:weather_satellite', 'world:geography/90 — Европейское космическое агентство и JAXA, миссия EarthCARE');
