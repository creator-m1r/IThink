-- Город, задача 570: числовые показатели городской среды и продолжение истории.

DELETE FROM rita_measure WHERE source = 'world:city/570';
DELETE FROM rita_history WHERE source = 'world:city/570';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:city_population', 'world_urban_population_2030', 'городское население мира в 2030 году', 5100000000, 1, 'чел.', 'прогноз численности людей, живущих в городах', 'kb', 'world:city/570 — UN DESA, «World Urbanization Prospects»'),
  ('obj:city_population', 'world_urban_population_2050', 'городское население мира в 2050 году', 6800000000, 1, 'чел.', 'средний прогноз численности городского населения мира', 'kb', 'world:city/570 — UN DESA, «World Urbanization Prospects»'),
  ('obj:urban_share', 'world_urban_share_2030', 'доля городского населения мира в 2030 году', 60, 1, '%', 'округлённый прогноз доли населения мира, живущего в городах', 'kb', 'world:city/570 — UN DESA, «World Urbanization Prospects»'),
  ('obj:urban_share', 'world_urban_share_2050', 'доля городского населения мира в 2050 году', 68, 1, '%', 'округлённый прогноз доли населения мира, живущего в городах', 'kb', 'world:city/570 — UN DESA, «World Urbanization Prospects»'),
  ('obj:city_density', 'paris_population_density_2021', 'плотность населения Парижа в 2021 году', 20200, 1, 'чел./км2', 'приближённое отношение населения Парижа к площади коммуны', 'kb', 'world:city/570 — INSEE, «Population en 2021»; «Comparateur de territoires»'),
  ('obj:city_statistic', 'paris_area_km2', 'площадь Парижа', 1054, 10, 'км2', 'площадь коммуны Париж', 'kb', 'world:city/570 — INSEE, «Comparateur de territoires»'),
  ('obj:city_statistic', 'new_york_population_2020', 'население Нью-Йорка в 2020 году', 8804190, 1, 'чел.', 'численность населения города Нью-Йорк по переписи', 'kb', 'world:city/570 — U.S. Census Bureau, «2020 Census»'),
  ('obj:city_statistic', 'new_york_area_km2', 'площадь Нью-Йорка', 778, 1, 'км2', 'площадь суши и водной поверхности города Нью-Йорк', 'kb', 'world:city/570 — U.S. Census Bureau, «QuickFacts New York city»'),
  ('obj:park', 'central_park_area', 'площадь Центрального парка в Нью-Йорке', 341, 1, 'га', 'площадь парка', 'kb', 'world:city/570 — Central Park Conservancy, «About Central Park»'),
  ('obj:city_service', 'london_underground_length', 'длина Лондонского метрополитена', 402, 1, 'км', 'длина линий сети Лондонского метрополитена', 'kb', 'world:city/570 — Transport for London, «London Underground»'),
  ('obj:city_service', 'london_underground_stations', 'число станций Лондонского метрополитена', 272, 1, 'станции', 'число станций сети Лондонского метрополитена', 'kb', 'world:city/570 — Transport for London, «London Underground»'),
  ('obj:city_service', 'paris_metro_lines', 'число линий Парижского метрополитена', 16, 1, 'линии', 'число действующих линий метро Парижа', 'kb', 'world:city/570 — RATP, «Metro»');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:society.city', 53, 2110, '2110', 'К 2110 году ожидается дальнейший рост городского населения мира.', 'obj:city_population', 'world:city/570 — UN DESA, «World Urbanization Prospects»'),
  ('dom:society.city', 54, 2120, '2120', 'К 2120 году города будут оставаться основным местом проживания населения мира.', 'obj:urbanization', 'world:city/570 — UN DESA, «World Urbanization Prospects»'),
  ('dom:society.city', 55, 2130, '2130', 'К 2130 году ожидается дальнейшее преобразование городской инфраструктуры.', 'obj:city_infrastructure', 'world:city/570 — UN-Habitat, «World Cities Report»'),
  ('dom:society.city', 56, 2140, '2140', 'К 2140 году городские службы будут обслуживать растущее население городов.', 'obj:city_service', 'world:city/570 — UN-Habitat, «World Cities Report»'),
  ('dom:society.city', 57, 2150, '2150', 'К 2150 году ожидается продолжение расширения городских территорий в регионах с ростом населения.', 'obj:urban_area', 'world:city/570 — UN-Habitat, «World Cities Report»'),
  ('dom:society.city', 58, 2160, '2160', 'К 2160 году города будут сохранять центральную роль в расселении людей и организации услуг.', 'obj:city', 'world:city/570 — UN DESA, «World Urbanization Prospects»');
