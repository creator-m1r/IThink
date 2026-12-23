-- Астрономия: дополнительные виды, части и методы исследования Луны.

DELETE FROM rita_concept WHERE source = 'world:astronomy/280';
DELETE FROM rita_relation WHERE source = 'world:astronomy/280';
DELETE FROM rita_essence WHERE source = 'world:astronomy/280';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/280';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:astronomy/280';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:lunar_mascon', 'object', 'маскон', 'лунный', '', 'm', 'kb', 'world:astronomy/280', 'kb', NULL),
  ('obj:lunar_fault', 'object', 'разлом', 'лунный', '', 'm', 'kb', 'world:astronomy/280', 'kb', NULL),
  ('obj:lunar_scarp', 'object', 'уступ', 'лунный', '', 'm', 'kb', 'world:astronomy/280', 'kb', NULL),
  ('obj:lunar_breccia', 'object', 'брекчия', 'лунный', '', 'f', 'kb', 'world:astronomy/280', 'kb', NULL),
  ('obj:lunar_anorthosite', 'object', 'анортозит', 'лунный', '', 'm', 'kb', 'world:astronomy/280', 'kb', NULL),
  ('obj:lunar_inner_core', 'object', 'ядро', 'лунный внутренний', '', 'n', 'kb', 'world:astronomy/280', 'kb', NULL),
  ('obj:lunar_outer_core', 'object', 'ядро', 'лунный внешний', '', 'n', 'kb', 'world:astronomy/280', 'kb', NULL),
  ('obj:lunar_seismic_wave', 'object', 'волна', 'лунный сейсмический', '', 'f', 'kb', 'world:astronomy/280', 'kb', NULL),
  ('obj:lunar_seismic_network', 'object', 'сеть', 'лунный сейсмический', '', 'f', 'kb', 'world:astronomy/280', 'kb', NULL),
  ('obj:lunar_laser_ranging', 'object', 'измерение', 'лунный лазерный', '', 'n', 'kb', 'world:astronomy/280', 'kb', NULL),
  ('obj:lunar_retroreflector', 'object', 'ретрорефлектор', 'лунный', '', 'm', 'kb', 'world:astronomy/280', 'kb', NULL),
  ('obj:lunar_orbiter', 'object', 'аппарат', 'лунный орбитальный', '', 'm', 'kb', 'world:astronomy/280', 'kb', NULL),
  ('obj:lunar_sample_return', 'object', 'доставка', 'лунный', '', 'f', 'kb', 'world:astronomy/280', 'kb', NULL),
  ('obj:lunar_hopper', 'object', 'аппарат', 'лунный прыгающий', '', 'm', 'kb', 'world:astronomy/280', 'kb', NULL),
  ('obj:lunar_impact_melt', 'object', 'расплав', 'лунный ударный', '', 'm', 'kb', 'world:astronomy/280', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:lunar_mascon', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_mascon', 'part_of', 'obj:moon', NULL, 2, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_fault', 'is_a', 'obj:fault', NULL, 1, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_fault', 'part_of', 'obj:moon', NULL, 2, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_scarp', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_scarp', 'part_of', 'obj:moon', NULL, 2, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_breccia', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_breccia', 'made_of', 'obj:lunar_regolith', NULL, 2, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_anorthosite', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_anorthosite', 'part_of', 'obj:lunar_highland', NULL, 2, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_inner_core', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_inner_core', 'part_of', 'obj:lunar_core', NULL, 2, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_outer_core', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_outer_core', 'part_of', 'obj:lunar_core', NULL, 2, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_seismic_wave', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_seismic_wave', 'part_of', 'obj:moonquake', NULL, 2, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_seismic_network', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_seismic_network', 'has_part', 'obj:lunar_seismometer', 1, 2, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_seismic_network', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_laser_ranging', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_laser_ranging', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_retroreflector', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_retroreflector', 'part_of', 'obj:moon', NULL, 2, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_retroreflector', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_orbiter', 'is_a', 'obj:spacecraft', NULL, 1, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_orbiter', 'part_of', 'obj:moon', NULL, 2, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_orbiter', 'used_for', 'act:see', NULL, 3, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_sample_return', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_sample_return', 'used_for', 'act:learn_new', NULL, 2, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_hopper', 'is_a', 'obj:spacecraft', NULL, 1, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_hopper', 'part_of', 'obj:moon', NULL, 2, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_hopper', 'can', 'act:move', NULL, 3, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_impact_melt', 'is_a', 'obj:rock', NULL, 1, 'kb', 'world:astronomy/280', 'kb'),
  ('obj:lunar_impact_melt', 'part_of', 'obj:impact_basin', NULL, 2, 'kb', 'world:astronomy/280', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:lunar_mascon', 1, 'essential', 'is_a', 'obj:thing', 'лунный маскон — участок лунной коры с избытком массы и усиленным притяжением', 'world:astronomy/280'),
  ('obj:lunar_fault', 1, 'essential', 'is_a', 'obj:fault', 'лунный разлом — трещина или зона смещения в лунной коре', 'world:astronomy/280'),
  ('obj:lunar_scarp', 1, 'essential', 'is_a', 'obj:thing', 'лунный уступ — крутой перепад высот на поверхности Луны', 'world:astronomy/280'),
  ('obj:lunar_breccia', 1, 'essential', 'is_a', 'obj:rock', 'лунная брекчия — горная порода из сцементированных обломков лунных пород', 'world:astronomy/280'),
  ('obj:lunar_anorthosite', 1, 'essential', 'is_a', 'obj:rock', 'лунный анортозит — светлая горная порода, широко распространённая в лунных материках', 'world:astronomy/280'),
  ('obj:lunar_inner_core', 1, 'essential', 'is_a', 'obj:thing', 'лунное внутреннее ядро — центральная твёрдая часть ядра Луны', 'world:astronomy/280'),
  ('obj:lunar_outer_core', 1, 'essential', 'is_a', 'obj:thing', 'лунное внешнее ядро — внешняя часть ядра Луны, вероятно частично расплавленная', 'world:astronomy/280'),
  ('obj:lunar_seismic_wave', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'лунная сейсмическая волна — волна упругих колебаний, распространяющаяся в недрах Луны', 'world:astronomy/280'),
  ('obj:lunar_seismic_network', 1, 'essential', 'is_a', 'obj:device', 'лунная сейсмическая сеть — совокупность сейсмометров для регистрации колебаний Луны', 'world:astronomy/280'),
  ('obj:lunar_laser_ranging', 1, 'essential', 'is_a', 'obj:activity', 'лунное лазерное измерение — определение расстояния до Луны по времени возвращения лазерного импульса', 'world:astronomy/280'),
  ('obj:lunar_retroreflector', 1, 'essential', 'is_a', 'obj:device', 'лунный ретрорефлектор — прибор, возвращающий лазерный луч к источнику', 'world:astronomy/280'),
  ('obj:lunar_orbiter', 1, 'essential', 'is_a', 'obj:spacecraft', 'лунный орбитальный аппарат — космический аппарат, исследующий Луну с орбиты', 'world:astronomy/280'),
  ('obj:lunar_sample_return', 1, 'essential', 'is_a', 'obj:activity', 'лунная доставка — возвращение вещества с Луны для исследования на Земле', 'world:astronomy/280'),
  ('obj:lunar_hopper', 1, 'essential', 'is_a', 'obj:spacecraft', 'лунный прыгающий аппарат — космический аппарат, перемещающийся между участками Луны короткими перелётами', 'world:astronomy/280'),
  ('obj:lunar_impact_melt', 1, 'essential', 'is_a', 'obj:rock', 'лунный ударный расплав — расплавленная ударом порода, застывшая после столкновения тела с Луной', 'world:astronomy/280');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:lunar_mascon', 'world:astronomy/280'),
  ('dom:science.astronomy', 'obj:lunar_fault', 'world:astronomy/280'),
  ('dom:science.astronomy', 'obj:lunar_scarp', 'world:astronomy/280'),
  ('dom:science.astronomy', 'obj:lunar_breccia', 'world:astronomy/280'),
  ('dom:science.astronomy', 'obj:lunar_anorthosite', 'world:astronomy/280'),
  ('dom:science.astronomy', 'obj:lunar_inner_core', 'world:astronomy/280'),
  ('dom:science.astronomy', 'obj:lunar_outer_core', 'world:astronomy/280'),
  ('dom:science.astronomy', 'obj:lunar_seismic_wave', 'world:astronomy/280'),
  ('dom:science.astronomy', 'obj:lunar_seismic_network', 'world:astronomy/280'),
  ('dom:science.astronomy', 'obj:lunar_laser_ranging', 'world:astronomy/280'),
  ('dom:science.astronomy', 'obj:lunar_retroreflector', 'world:astronomy/280'),
  ('dom:science.astronomy', 'obj:lunar_orbiter', 'world:astronomy/280'),
  ('dom:science.astronomy', 'obj:lunar_sample_return', 'world:astronomy/280'),
  ('dom:science.astronomy', 'obj:lunar_hopper', 'world:astronomy/280'),
  ('dom:science.astronomy', 'obj:lunar_impact_melt', 'world:astronomy/280');
