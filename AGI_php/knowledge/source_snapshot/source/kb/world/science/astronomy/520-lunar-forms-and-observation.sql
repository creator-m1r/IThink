-- Астрономия: дополнительные формы лунной поверхности и средства их изучения. Метка world:astronomy/520.

DELETE FROM rita_concept WHERE source = 'world:astronomy/520';
DELETE FROM rita_relation WHERE source = 'world:astronomy/520';
DELETE FROM rita_essence WHERE source = 'world:astronomy/520';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/520';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:lunar_crater_rim', 'object', 'вал', 'лунный кратерный', '', 'm', 'kb', 'world:astronomy/520', 'kb', NULL),
  ('obj:lunar_crater_floor', 'object', 'дно', 'лунный кратерный', '', 'n', 'kb', 'world:astronomy/520', 'kb', NULL),
  ('obj:lunar_crater_peak', 'object', 'пик', 'центральный лунный кратерный', '', 'm', 'kb', 'world:astronomy/520', 'kb', NULL),
  ('obj:lunar_impact_basin', 'object', 'бассейн', 'лунный ударный', '', 'm', 'kb', 'world:astronomy/520', 'kb', NULL),
  ('obj:lunar_polar_crater', 'object', 'кратер', 'лунный полярный', '', 'm', 'kb', 'world:astronomy/520', 'kb', NULL),
  ('obj:permanently_shadowed_region', 'object', 'область', 'постоянно затенённый', '', 'f', 'kb', 'world:astronomy/520', 'kb', NULL),
  ('obj:lunar_gravity_anomaly', 'object', 'аномалия', 'лунный гравитационный', '', 'f', 'kb', 'world:astronomy/520', 'kb', NULL),
  ('obj:lunar_surface_temperature', 'object', 'температура', 'лунный поверхностный', '', 'f', 'kb', 'world:astronomy/520', 'kb', NULL),
  ('obj:lunar_thermal_probe', 'object', 'зонд', 'лунный тепловой', '', 'm', 'kb', 'world:astronomy/520', 'kb', NULL),
  ('obj:lunar_regolith_layer', 'object', 'слой', 'лунный реголитовый', '', 'm', 'kb', 'world:astronomy/520', 'kb', NULL),
  ('obj:lunar_boulder', 'object', 'валун', 'лунный', '', 'm', 'kb', 'world:astronomy/520', 'kb', NULL),
  ('obj:lunar_horizon', 'object', 'горизонт', 'лунный', '', 'm', 'kb', 'world:astronomy/520', 'kb', NULL),
  ('obj:lunar_impact_ejecta', 'object', 'выброс', 'лунный ударный', '', 'm', 'kb', 'world:astronomy/520', 'kb', NULL),
  ('obj:lunar_magnetic_anomaly', 'object', 'аномалия', 'лунный магнитный', '', 'f', 'kb', 'world:astronomy/520', 'kb', NULL),
  ('obj:lunar_ice_deposit', 'object', 'отложение', 'лунный ледяной', '', 'n', 'kb', 'world:astronomy/520', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:lunar_crater_rim', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_crater_rim', 'part_of', 'obj:lunar_crater', NULL, 2, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_crater_floor', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_crater_floor', 'part_of', 'obj:lunar_crater', NULL, 2, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_crater_peak', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_crater_peak', 'part_of', 'obj:lunar_crater', NULL, 2, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_impact_basin', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_impact_basin', 'part_of', 'obj:moon', NULL, 2, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_impact_basin', 'has_part', 'obj:lunar_impact_ejecta', NULL, 3, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_polar_crater', 'is_a', 'obj:lunar_crater', NULL, 1, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_polar_crater', 'part_of', 'obj:moon', NULL, 2, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:permanently_shadowed_region', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:permanently_shadowed_region', 'part_of', 'obj:moon', NULL, 2, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_gravity_anomaly', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_gravity_anomaly', 'part_of', 'obj:moon', NULL, 2, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_gravity_anomaly', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_surface_temperature', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_surface_temperature', 'has_quality', 'obj:temperature', NULL, 2, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_surface_temperature', 'part_of', 'obj:lunar_surface', NULL, 3, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_thermal_probe', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_thermal_probe', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_regolith_layer', 'is_a', 'obj:surface_layer', NULL, 1, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_regolith_layer', 'part_of', 'obj:lunar_surface', NULL, 2, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_regolith_layer', 'made_of', 'obj:lunar_regolith', NULL, 3, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_boulder', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_boulder', 'part_of', 'obj:lunar_surface', NULL, 2, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_horizon', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_horizon', 'part_of', 'obj:moon', NULL, 2, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_impact_ejecta', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_impact_ejecta', 'part_of', 'obj:lunar_impact_basin', NULL, 2, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_magnetic_anomaly', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_magnetic_anomaly', 'part_of', 'obj:moon', NULL, 2, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_ice_deposit', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_ice_deposit', 'made_of', 'obj:lunar_ice', NULL, 2, 'kb', 'world:astronomy/520', 'kb'),
  ('obj:lunar_ice_deposit', 'part_of', 'obj:permanently_shadowed_region', NULL, 3, 'kb', 'world:astronomy/520', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:lunar_crater_rim', 1, 'essential', 'is_a', 'obj:landform', 'лунный кратерный вал — кольцевая возвышенность вокруг ударного кратера', 'world:astronomy/520'),
  ('obj:lunar_crater_floor', 1, 'essential', 'is_a', 'obj:landform', 'лунное кратерное дно — внутренняя нижняя поверхность ударного кратера', 'world:astronomy/520'),
  ('obj:lunar_crater_peak', 1, 'essential', 'is_a', 'obj:landform', 'центральный лунный кратерный пик — возвышенность в центре крупного ударного кратера', 'world:astronomy/520'),
  ('obj:lunar_impact_basin', 1, 'essential', 'is_a', 'obj:landform', 'лунный ударный бассейн — крупная округлая впадина, образованная столкновением тела с Луной', 'world:astronomy/520'),
  ('obj:lunar_polar_crater', 1, 'essential', 'is_a', 'obj:lunar_crater', 'лунный полярный кратер — ударный кратер вблизи полюса Луны', 'world:astronomy/520'),
  ('obj:permanently_shadowed_region', 1, 'essential', 'is_a', 'obj:place', 'постоянно затенённая область — участок Луны, куда солнечный свет почти не попадает из-за рельефа', 'world:astronomy/520'),
  ('obj:lunar_gravity_anomaly', 1, 'essential', 'is_a', 'obj:phenomenon', 'лунная гравитационная аномалия — местное отклонение притяжения Луны от ожидаемого значения', 'world:astronomy/520'),
  ('obj:lunar_surface_temperature', 1, 'essential', 'is_a', 'obj:physical_quantity', 'лунная поверхностная температура — температура вещества на поверхности Луны', 'world:astronomy/520'),
  ('obj:lunar_thermal_probe', 1, 'essential', 'is_a', 'obj:device', 'лунный тепловой зонд — прибор для измерения температуры или теплового потока на Луне', 'world:astronomy/520'),
  ('obj:lunar_regolith_layer', 1, 'essential', 'is_a', 'obj:surface_layer', 'лунный реголитовый слой — поверхностный слой рыхлого вещества на Луне', 'world:astronomy/520'),
  ('obj:lunar_boulder', 1, 'essential', 'is_a', 'obj:rock', 'лунный валун — крупный отдельный обломок горной породы на Луне', 'world:astronomy/520'),
  ('obj:lunar_horizon', 1, 'essential', 'is_a', 'obj:thing', 'лунный горизонт — видимая граница между лунной поверхностью и небом для наблюдателя на Луне', 'world:astronomy/520'),
  ('obj:lunar_impact_ejecta', 1, 'essential', 'is_a', 'obj:material', 'лунный ударный выброс — вещество, выброшенное вокруг места столкновения с Луной', 'world:astronomy/520'),
  ('obj:lunar_magnetic_anomaly', 1, 'essential', 'is_a', 'obj:phenomenon', 'лунная магнитная аномалия — участок локального магнитного поля в лунной коре', 'world:astronomy/520'),
  ('obj:lunar_ice_deposit', 1, 'essential', 'is_a', 'obj:material', 'лунное ледяное отложение — скопление водяного льда в холодном участке лунной поверхности', 'world:astronomy/520');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:lunar_crater_rim', 'world:astronomy/520'),
  ('dom:science.astronomy', 'obj:lunar_crater_floor', 'world:astronomy/520'),
  ('dom:science.astronomy', 'obj:lunar_crater_peak', 'world:astronomy/520'),
  ('dom:science.astronomy', 'obj:lunar_impact_basin', 'world:astronomy/520'),
  ('dom:science.astronomy', 'obj:lunar_polar_crater', 'world:astronomy/520'),
  ('dom:science.astronomy', 'obj:permanently_shadowed_region', 'world:astronomy/520'),
  ('dom:science.astronomy', 'obj:lunar_gravity_anomaly', 'world:astronomy/520'),
  ('dom:science.astronomy', 'obj:lunar_surface_temperature', 'world:astronomy/520'),
  ('dom:science.astronomy', 'obj:lunar_thermal_probe', 'world:astronomy/520'),
  ('dom:science.astronomy', 'obj:lunar_regolith_layer', 'world:astronomy/520'),
  ('dom:science.astronomy', 'obj:lunar_boulder', 'world:astronomy/520'),
  ('dom:science.astronomy', 'obj:lunar_horizon', 'world:astronomy/520'),
  ('dom:science.astronomy', 'obj:lunar_impact_ejecta', 'world:astronomy/520'),
  ('dom:science.astronomy', 'obj:lunar_magnetic_anomaly', 'world:astronomy/520'),
  ('dom:science.astronomy', 'obj:lunar_ice_deposit', 'world:astronomy/520');
