-- Луна: дополнительные значения и связи понятий. Метка world:astronomy/650.
-- Источники: NASA Solar System Exploration; Encyclopaedia Britannica.

DELETE FROM rita_relation WHERE source = 'world:astronomy/650';
DELETE FROM rita_essence WHERE source = 'world:astronomy/650';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/650';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:moon', 'has_part', 'obj:lunar_pole', NULL, 25, 'kb', 'world:astronomy/650', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:permanently_shadowed_region', NULL, 26, 'kb', 'world:astronomy/650', 'kb'),
  ('obj:lunar_pole', 'has_part', 'obj:permanently_shadowed_region', NULL, 27, 'kb', 'world:astronomy/650', 'kb'),
  ('obj:lunar_rover', 'can', 'act:move', NULL, 28, 'kb', 'world:astronomy/650', 'kb'),
  ('obj:lunar_rover', 'used_for', 'act:collect', NULL, 29, 'kb', 'world:astronomy/650', 'kb'),
  ('obj:lunar_probe', 'used_for', 'act:collect', NULL, 30, 'kb', 'world:astronomy/650', 'kb'),
  ('obj:lunar_probe', 'can', 'act:talk', NULL, 31, 'kb', 'world:astronomy/650', 'kb'),
  ('obj:lunar_lander', 'used_for', 'act:observe', NULL, 32, 'kb', 'world:astronomy/650', 'kb'),
  ('obj:lunar_lander', 'used_for', 'act:collect', NULL, 33, 'kb', 'world:astronomy/650', 'kb'),
  ('obj:lunar_seismometer', 'used_for', 'act:observe', NULL, 34, 'kb', 'world:astronomy/650', 'kb'),
  ('obj:lunar_seismic_wave', 'part_of', 'obj:lunar_surface', NULL, 35, 'kb', 'world:astronomy/650', 'kb'),
  ('obj:moonquake', 'used_for', 'act:observe', NULL, 36, 'kb', 'world:astronomy/650', 'kb'),
  ('obj:lunar_retroreflector', 'part_of', 'obj:lunar_surface', NULL, 37, 'kb', 'world:astronomy/650', 'kb'),
  ('obj:lunar_laser_ranging', 'used_for', 'act:observe', NULL, 38, 'kb', 'world:astronomy/650', 'kb'),
  ('obj:rock', 'disjoint', 'obj:ice', NULL, 39, 'kb', 'world:astronomy/650', 'kb'),
  ('obj:spacecraft', 'disjoint', 'obj:natural_phenomenon', NULL, 40, 'kb', 'world:astronomy/650', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:moon', 10, 'fact', 'fact', '', 'Луна обращается вокруг Земли и одновременно вращается вокруг своей оси.', 'world:astronomy/650'),
  ('obj:lunar_surface', 10, 'fact', 'fact', '', 'Поверхность Луны покрыта слоем реголита и усеяна ударными кратерами.', 'world:astronomy/650'),
  ('obj:lunar_regolith', 10, 'fact', 'fact', '', 'Лунный реголит образуется из раздробленной породы под действием ударов метеороидов.', 'world:astronomy/650'),
  ('obj:lunar_crater', 10, 'fact', 'fact', '', 'Лунные кратеры сохраняются долго, потому что на Луне нет плотной атмосферы и дождей.', 'world:astronomy/650'),
  ('obj:lunar_maria', 10, 'fact', 'fact', '', 'Лунные моря представляют собой тёмные равнины из древней базальтовой лавы.', 'world:astronomy/650'),
  ('obj:lunar_pole', 10, 'fact', 'fact', '', 'На дне некоторых полярных лунных кратеров солнечный свет почти не бывает.', 'world:astronomy/650'),
  ('obj:lunar_ice', 10, 'fact', 'fact', '', 'Лунный лёд обнаружен в постоянно затенённых полярных областях.', 'world:astronomy/650'),
  ('obj:permanently_shadowed_region', 10, 'fact', 'fact', '', 'Постоянно затенённая область получает очень мало прямого солнечного света.', 'world:astronomy/650'),
  ('obj:lunar_rover', 10, 'fact', 'fact', '', 'Луноход передвигается по поверхности Луны и исследует её грунт.', 'world:astronomy/650'),
  ('obj:lunar_probe', 10, 'fact', 'fact', '', 'Лунный зонд передаёт на Землю результаты наблюдений и измерений.', 'world:astronomy/650'),
  ('obj:lunar_lander', 10, 'fact', 'fact', '', 'Лунный посадочный аппарат доставляет приборы на поверхность Луны.', 'world:astronomy/650'),
  ('obj:lunar_seismometer', 10, 'fact', 'fact', '', 'Лунный сейсмометр регистрирует колебания поверхности и недр Луны.', 'world:astronomy/650'),
  ('obj:lunar_seismic_wave', 10, 'fact', 'fact', '', 'Лунная сейсмическая волна распространяется через недра или поверхность Луны.', 'world:astronomy/650'),
  ('obj:moonquake', 10, 'fact', 'fact', '', 'Лунотрясение вызывается процессами в недрах Луны, ударами или приливными силами.', 'world:astronomy/650'),
  ('obj:lunar_retroreflector', 10, 'fact', 'fact', '', 'Лунный уголковый отражатель возвращает лазерный импульс в направлении источника.', 'world:astronomy/650'),
  ('obj:lunar_laser_ranging', 10, 'fact', 'fact', '', 'Лазерная локация Луны позволяет измерять расстояние между Землёй и отражателем на Луне.', 'world:astronomy/650');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:moon', 'world:astronomy/650'),
  ('dom:science.astronomy', 'obj:lunar_surface', 'world:astronomy/650'),
  ('dom:science.astronomy', 'obj:lunar_regolith', 'world:astronomy/650'),
  ('dom:science.astronomy', 'obj:lunar_crater', 'world:astronomy/650'),
  ('dom:science.astronomy', 'obj:lunar_maria', 'world:astronomy/650'),
  ('dom:science.astronomy', 'obj:lunar_pole', 'world:astronomy/650'),
  ('dom:science.astronomy', 'obj:lunar_ice', 'world:astronomy/650'),
  ('dom:science.astronomy', 'obj:permanently_shadowed_region', 'world:astronomy/650'),
  ('dom:science.astronomy', 'obj:lunar_rover', 'world:astronomy/650'),
  ('dom:science.astronomy', 'obj:lunar_probe', 'world:astronomy/650'),
  ('dom:science.astronomy', 'obj:lunar_lander', 'world:astronomy/650'),
  ('dom:science.astronomy', 'obj:lunar_seismometer', 'world:astronomy/650'),
  ('dom:science.astronomy', 'obj:lunar_seismic_wave', 'world:astronomy/650'),
  ('dom:science.astronomy', 'obj:moonquake', 'world:astronomy/650'),
  ('dom:science.astronomy', 'obj:lunar_retroreflector', 'world:astronomy/650'),
  ('dom:science.astronomy', 'obj:lunar_laser_ranging', 'world:astronomy/650'),
  ('dom:science.astronomy', 'obj:rock', 'world:astronomy/650'),
  ('dom:science.astronomy', 'obj:ice', 'world:astronomy/650'),
  ('dom:science.astronomy', 'obj:spacecraft', 'world:astronomy/650'),
  ('dom:science.astronomy', 'obj:natural_phenomenon', 'world:astronomy/650');
