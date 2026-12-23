-- Город, задача 510: числовые показатели города и дальнейшая история городской среды.

DELETE FROM rita_measure WHERE source = 'world:city/510';
DELETE FROM rita_history WHERE source = 'world:city/510';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:city_population', 'world_urban_population_2024', 'городское население мира в 2024 году', 4600000000, 1, 'чел.', 'оценка численности людей, живущих в городах', 'kb', 'world:city/510 — UN DESA, «World Urbanization Prospects»'),
  ('obj:urban_share', 'world_urban_share_2024', 'доля городского населения мира в 2024 году', 58, 1, '%', 'округлённая доля населения мира, живущего в городах', 'kb', 'world:city/510 — UN DESA, «World Urbanization Prospects»'),
  ('obj:city_population', 'world_urban_population_2050', 'городское население мира в 2050 году', 6800000000, 1, 'чел.', 'прогноз численности людей, живущих в городах', 'kb', 'world:city/510 — UN DESA, «World Urbanization Prospects»'),
  ('obj:urban_share', 'world_urban_share_2050', 'доля городского населения мира в 2050 году', 68, 1, '%', 'прогноз доли населения мира, живущего в городах', 'kb', 'world:city/510 — UN DESA, «World Urbanization Prospects»'),
  ('obj:city_population', 'world_urban_population_growth_2020_2050', 'прирост городского населения мира с 2020 по 2050 год', 2200000000, 1, 'чел.', 'разность между оценкой 2020 года и прогнозом 2050 года', 'kb', 'world:city/510 — UN DESA, «World Urbanization Prospects»'),
  ('obj:urban_area', 'world_urban_land_area_growth_2000_2030', 'рост площади городской застройки мира с 2000 по 2030 год', 240, 1, '%', 'оценка изменения площади городской застройки', 'kb', 'world:city/510 — UN-Habitat, «World Cities Report»'),
  ('obj:slum_population', 'world_slum_population_2020', 'население городских трущоб мира в 2020 году', 1030000000, 1, 'чел.', 'оценка числа жителей городских трущоб', 'kb', 'world:city/510 — UN-Habitat, «World Cities Report»'),
  ('obj:urban_share', 'world_slum_share_2020', 'доля городского населения мира в трущобах в 2020 году', 24, 1, '%', 'округлённая доля городского населения, живущего в трущобах', 'kb', 'world:city/510 — UN-Habitat, «World Cities Report»'),
  ('obj:city_service', 'london_underground_length', 'длина Лондонского метрополитена', 402, 1, 'км', 'длина линий сети Лондонского метрополитена', 'kb', 'world:city/510 — Transport for London, «London Underground»'),
  ('obj:city_service', 'london_underground_stations', 'число станций Лондонского метрополитена', 272, 1, 'станции', 'число станций сети Лондонского метрополитена', 'kb', 'world:city/510 — Transport for London, «London Underground»'),
  ('obj:city_statistic', 'c40_member_cities_2024', 'число городов в сети C40 в 2024 году', 96, 1, 'города', 'число городов-участников сети C40 Cities', 'kb', 'world:city/510 — C40 Cities, «About C40»'),
  ('obj:city_indicator', 'sdg11_target_year', 'целевой год Цели устойчивого развития 11', 2030, 1, 'год', 'срок достижения цели устойчивого развития, посвящённой городам', 'kb', 'world:city/510 — United Nations, «Sustainable Development Goal 11»');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:society.city', 47, 2055, '2055', 'К 2055 году ожидается дальнейшее увеличение доли населения мира, живущего в городах.', 'obj:urbanization', 'world:city/510 — UN DESA, «World Urbanization Prospects»'),
  ('dom:society.city', 48, 2060, '2060', 'К 2060 году ожидается дальнейший рост городского населения мира.', 'obj:city_population', 'world:city/510 — UN DESA, «World Urbanization Prospects»'),
  ('dom:society.city', 49, 2070, '2070', 'К 2070 году города будут оставаться основным местом проживания населения мира.', 'obj:urbanization', 'world:city/510 — UN-Habitat, «World Cities Report»'),
  ('dom:society.city', 50, 2080, '2080', 'К 2080 году ожидается дальнейшее расширение городских территорий в странах с ростом населения.', 'obj:urban_area', 'world:city/510 — UN-Habitat, «World Cities Report»'),
  ('dom:society.city', 51, 2090, '2090', 'К 2090 году ожидается продолжение преобразования городской инфраструктуры для растущего населения.', 'obj:city_infrastructure', 'world:city/510 — UN-Habitat, «World Cities Report»'),
  ('dom:society.city', 52, 2100, '2100', 'К 2100 году ожидается, что города будут обслуживать большую часть населения мира.', 'obj:city_population', 'world:city/510 — UN DESA, «World Urbanization Prospects»');
