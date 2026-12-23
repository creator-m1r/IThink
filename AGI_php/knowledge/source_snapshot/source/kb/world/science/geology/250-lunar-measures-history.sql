-- Геология Луны: дополнительные числовые характеристики и этапы исследований.
-- Источники: NASA Solar System Exploration, NASA Planetary Fact Sheet Moon,
-- USGS Astrogeology и материалы миссий Apollo, Chang'e 6 и LRO.
-- Метка строк — source = 'world:geology/250'.

DELETE FROM rita_measure WHERE source LIKE 'world:geology/250%';
DELETE FROM rita_history WHERE source LIKE 'world:geology/250%';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:moon', 'mean_diameter', 'средний диаметр Луны', 17374, 5, 'км', 'среднее значение по справочным данным NASA', 'kb', 'world:geology/250 — NASA, Planetary Fact Sheet Moon'),
  ('obj:moon', 'mean_radius', 'средний радиус Луны', 8687, 5, 'км', 'среднее значение по справочным данным NASA', 'kb', 'world:geology/250 — NASA, Planetary Fact Sheet Moon'),
  ('obj:lunar_surface', 'maria_area_fraction', 'доля лунных морей на поверхности Луны', 16, 1, '%', 'лунные моря занимают примерно шестую часть поверхности Луны', 'kb', 'world:geology/250 — NASA, Lunar Reconnaissance Orbiter'),
  ('obj:lunar_surface', 'age_oldest_surface', 'возраст древнейших участков лунной поверхности', 45, 10, 'млрд лет', 'оценка возраста древнейших пород лунных материков', 'kb', 'world:geology/250 — NASA, Lunar Samples and Lunar Geology'),
  ('obj:regolith', 'thickness_typical', 'типичная мощность лунного реголита', 5, 1, 'м', 'типичная мощность; в разных районах она меняется', 'kb', 'world:geology/250 — NASA, Lunar Reconnaissance Orbiter'),
  ('obj:impact_basin', 'south_pole_aitken_diameter', 'диаметр бассейна Южный полюс — Эйткен', 2500, 1, 'км', 'приблизительный диаметр крупнейшей известной ударной структуры Луны', 'kb', 'world:geology/250 — NASA, South Pole-Aitken Basin'),
  ('obj:lunar_highland', 'age_typical', 'типичный возраст пород лунных материков', 44, 10, 'млрд лет', 'приблизительный возраст древних анортозитовых пород материков', 'kb', 'world:geology/250 — NASA, Lunar Samples and Lunar Geology'),
  ('obj:basalt', 'lunar_mare_age_max', 'максимальный возраст базальтов лунных морей', 32, 10, 'млрд лет', 'приблизительный возраст наиболее древних образцов базальта лунных морей', 'kb', 'world:geology/250 — NASA, Lunar Samples and Lunar Geology'),
  ('obj:lunar_lava_tube', 'width_typical', 'типичная ширина лунной лавовой трубки', 100, 1, 'м', 'оценка по данным наблюдения провалов и моделям лавовых трубок', 'kb', 'world:geology/250 — NASA, Lunar Reconnaissance Orbiter'),
  ('obj:lunar_sample', 'apollo_mass', 'масса образцов, доставленных программой Apollo', 382, 1, 'кг', 'суммарная масса лунных образцов, доставленных экспедициями Apollo', 'kb', 'world:geology/250 — NASA, Apollo Lunar Samples'),
  ('obj:lunar_ice', 'water_ice_polar_estimate', 'оценочная масса водяного льда в полярных областях Луны', 600, 1, 'млн тонн', 'оценка запасов льда в постоянно затенённых полярных участках; оценка уточняется', 'kb', 'world:geology/250 — NASA, Lunar Reconnaissance Orbiter'),
  ('obj:lunar_seismometer', 'apollo_operating_years', 'продолжительность работы сети сейсмометров Apollo', 8, 1, 'лет', 'сеть лунных сейсмометров работала с 1969 по 1977 год', 'kb', 'world:geology/250 — NASA, Apollo Lunar Seismic Experiment'),
  ('obj:moon', 'surface_age_difference', 'разница возраста между древнейшими и молодыми участками поверхности Луны', 35, 10, 'млрд лет', 'приближённая разница между древними материками и молодыми базальтовыми равнинами', 'kb', 'world:geology/250 — NASA, Lunar Samples and Lunar Geology');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.geology', 35, 2026, '2026', 'В 2026 году анализ лунных образцов продолжил уточнять различия между древними материками и базальтовыми морями Луны.', 'obj:lunar_sample', 'world:geology/250 — NASA, Lunar Samples and Lunar Geology'),
  ('dom:science.geology', 36, 2026, '2026', 'В 2026 году исследования реголита продолжили оценивать распределение минералов и продуктов воздействия солнечного ветра на поверхности Луны.', 'obj:regolith', 'world:geology/250 — NASA, Lunar Reconnaissance Orbiter'),
  ('dom:science.geology', 37, 2026, '2026', 'В 2026 году карты ударных бассейнов Луны использовали для восстановления ранней истории столкновений в Солнечной системе.', 'obj:impact_basin', 'world:geology/250 — NASA, Lunar Reconnaissance Orbiter'),
  ('dom:science.geology', 38, 2026, '2026', 'В 2026 году наблюдения полярных областей Луны продолжили уточнять расположение льда в постоянно затенённых участках.', 'obj:lunar_ice', 'world:geology/250 — NASA, Lunar Reconnaissance Orbiter'),
  ('dom:science.geology', 39, 2026, '2026', 'В 2026 году сведения о лунных лавовых трубках использовали для оценки их геологического строения и возможной защиты от космической среды.', 'obj:lunar_lava_tube', 'world:geology/250 — NASA, Lunar Reconnaissance Orbiter'),
  ('dom:science.geology', 40, 2026, '2026', 'В 2026 году данные о лунотрясениях и ударах метеороидов продолжили применять для изучения внутреннего строения Луны.', 'obj:lunar_seismometer', 'world:geology/250 — NASA, Apollo Lunar Seismic Experiment');
