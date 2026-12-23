-- Город, задача 270: числовые показатели городской среды и новейшая история.

DELETE FROM rita_measure WHERE source = 'world:city/270';
DELETE FROM rita_history WHERE source = 'world:city/270';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:city_indicator', 'world_urban_population_2030', 'городское население мира в 2030 году', 5080000000, 1, 'чел.', 'прогноз городского населения мира по оценке Организации Объединённых Наций', 'kb', 'world:city/270 — UN DESA, «World Urbanization Prospects»'),
  ('obj:city_indicator', 'world_urban_population_2050', 'городское население мира в 2050 году', 6800000000, 1, 'чел.', 'прогноз городского населения мира по оценке Организации Объединённых Наций', 'kb', 'world:city/270 — UN DESA, «World Urbanization Prospects»'),
  ('obj:city_indicator', 'world_urban_share_2030', 'доля городского населения мира в 2030 году', 60, 1, '%', 'прогноз доли городского населения мира по оценке Организации Объединённых Наций', 'kb', 'world:city/270 — UN DESA, «World Urbanization Prospects»'),
  ('obj:city_indicator', 'world_urban_share_2050', 'доля городского населения мира в 2050 году', 68, 1, '%', 'прогноз доли городского населения мира по оценке Организации Объединённых Наций', 'kb', 'world:city/270 — UN DESA, «World Urbanization Prospects»'),
  ('obj:city_indicator', 'world_urban_population_growth_2020_2050', 'прирост городского населения мира с 2020 по 2050 год', 2200000000, 1, 'чел.', 'разность между прогнозом городского населения в 2050 году и оценкой 2020 года', 'kb', 'world:city/270 — UN DESA, «World Urbanization Prospects»'),
  ('obj:city_indicator', 'world_urban_land_area_growth_2000_2030', 'рост площади городской застройки мира с 2000 по 2030 год', 240, 1, '%', 'оценка роста площади городской застройки в мире', 'kb', 'world:city/270 — UN-Habitat, «World Cities Report»'),
  ('obj:city_indicator', 'world_slum_population_2020', 'население городских трущоб мира в 2020 году', 1030000000, 1, 'чел.', 'оценка численности жителей городских трущоб', 'kb', 'world:city/270 — UN-Habitat, «World Cities Report»'),
  ('obj:city_indicator', 'world_slum_share_2020', 'доля городского населения мира в трущобах в 2020 году', 24, 1, '%', 'округлённая оценка доли городского населения мира в трущобах', 'kb', 'world:city/270 — UN-Habitat, «World Cities Report»'),
  ('obj:city_indicator', 'sdg11_target_year', 'целевой год Цели устойчивого развития 11', 2030, 1, 'год', 'срок достижения Целей устойчивого развития Организации Объединённых Наций', 'kb', 'world:city/270 — United Nations, «Sustainable Development Goal 11»'),
  ('obj:city_indicator', 'world_urban_population_growth_2000_2020', 'прирост городского населения мира с 2000 по 2020 год', 1200000000, 1, 'чел.', 'разность между оценками городского населения мира за 2000 и 2020 годы', 'kb', 'world:city/270 — UN DESA, «World Urbanization Prospects»'),
  ('obj:city_statistic', 'c40_member_cities_2024', 'число городов в сети C40 в 2024 году', 96, 1, 'города', 'число городов-участников сети C40 Cities', 'kb', 'world:city/270 — C40 Cities, «About C40»'),
  ('obj:city_service', 'london_underground_lines', 'число линий Лондонского метрополитена', 11, 1, 'линии', 'число линий сети по данным Transport for London', 'kb', 'world:city/270 — Transport for London, «London Underground»'),
  ('obj:city_service', 'london_underground_route_miles', 'длина маршрутов Лондонского метрополитена', 250, 1, 'мили', 'протяжённость маршрутов сети по данным Transport for London', 'kb', 'world:city/270 — Transport for London, «London Underground»'),
  ('obj:city_service', 'new_york_subway_lines', 'число линий Нью-Йоркского метрополитена', 36, 1, 'линии', 'число линий сети по данным Metropolitan Transportation Authority', 'kb', 'world:city/270 — Metropolitan Transportation Authority, «Subway»');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:society.city', 35, 2027, '2027', 'В 2027 году в Белграде запланировано проведение специализированной выставки Expo 2027.', 'obj:city', 'world:city/270 — Bureau International des Expositions, «Expo 2027 Belgrade»'),
  ('dom:society.city', 36, 2028, '2028', 'В 2028 году в Лос-Анджелесе запланировано проведение летних Олимпийских игр.', 'obj:city', 'world:city/270 — International Olympic Committee, «Los Angeles 2028»'),
  ('dom:society.city', 37, 2029, '2029', 'В 2029 году в Эр-Рияде запланировано проведение Всемирных игр боевых искусств.', 'obj:city', 'world:city/270 — International Sambo Federation, «World Combat Games»'),
  ('dom:society.city', 38, 2030, '2030', 'В 2030 году завершается установленный Организацией Объединённых Наций срок достижения Целей устойчивого развития.', 'obj:urban_planning', 'world:city/270 — United Nations, «Sustainable Development Goals»'),
  ('dom:society.city', 39, 2031, '2031', 'В 2031 году в Эр-Рияде запланировано проведение Всемирных игр боевых искусств.', 'obj:city', 'world:city/270 — International Sambo Federation, «World Combat Games»'),
  ('dom:society.city', 40, 2032, '2032', 'В 2032 году в Брисбене запланировано проведение летних Олимпийских игр.', 'obj:city', 'world:city/270 — International Olympic Committee, «Brisbane 2032»');
