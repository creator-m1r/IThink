-- Город, задача 210: измеримые показатели городской инфраструктуры и новейшая история.
-- Источники: официальные сведения транспортных ведомств и UN-Habitat.

DELETE FROM rita_measure WHERE source = 'world:city/210';
DELETE FROM rita_history WHERE source = 'world:city/210';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:city_service', 'london_underground_length', 'длина Лондонского метрополитена', 402, 1, 'км', 'длина линий сети по данным Transport for London', 'kb', 'world:city/210 — Transport for London, «London Underground»'),
  ('obj:city_service', 'london_underground_stations', 'число станций Лондонского метрополитена', 272, 1, 'станции', 'число станций сети по данным Transport for London', 'kb', 'world:city/210 — Transport for London, «London Underground»'),
  ('obj:city_service', 'new_york_subway_stations', 'число станций Нью-Йоркского метрополитена', 472, 1, 'станции', 'число станций по данным Metropolitan Transportation Authority', 'kb', 'world:city/210 — Metropolitan Transportation Authority, «Subway»'),
  ('obj:city_service', 'new_york_subway_length', 'длина линий Нью-Йоркского метрополитена', 665, 1, 'мили', 'длина линий по данным Metropolitan Transportation Authority', 'kb', 'world:city/210 — Metropolitan Transportation Authority, «Subway»'),
  ('obj:city_service', 'paris_metro_lines', 'число линий Парижского метрополитена', 16, 1, 'линии', 'число линий сети RATP', 'kb', 'world:city/210 — RATP, «Métro»'),
  ('obj:city_service', 'paris_metro_length', 'длина Парижского метрополитена', 2269, 10, 'км', 'длина линий сети RATP', 'kb', 'world:city/210 — RATP, «Métro»'),
  ('obj:city_service', 'paris_metro_stations', 'число станций Парижского метрополитена', 308, 1, 'станции', 'число станций сети RATP', 'kb', 'world:city/210 — RATP, «Métro»'),
  ('obj:city_service', 'moscow_metro_stations', 'число станций Московского метрополитена', 263, 1, 'станции', 'число станций по данным Московского метрополитена', 'kb', 'world:city/210 — Московский метрополитен, «Московский метрополитен»'),
  ('obj:city_service', 'moscow_metro_length', 'длина Московского метрополитена', 5198, 10, 'км', 'эксплуатационная длина линий по данным Московского метрополитена', 'kb', 'world:city/210 — Московский метрополитен, «Московский метрополитен»'),
  ('obj:city_service', 'tokyo_metro_lines', 'число линий Tokyo Metro', 9, 1, 'линии', 'число линий оператора Tokyo Metro', 'kb', 'world:city/210 — Tokyo Metro, «About Tokyo Metro»'),
  ('obj:city_service', 'tokyo_metro_stations', 'число станций Tokyo Metro', 180, 1, 'станции', 'число станций оператора Tokyo Metro', 'kb', 'world:city/210 — Tokyo Metro, «About Tokyo Metro»'),
  ('obj:park', 'central_park_area', 'площадь Центрального парка Нью-Йорка', 341, 1, 'га', 'площадь парка по данным Central Park Conservancy', 'kb', 'world:city/210 — Central Park Conservancy, «About Central Park»'),
  ('obj:city_indicator', 'world_urban_population_2020', 'городское население мира в 2020 году', 4370000000, 1, 'чел.', 'оценка городского населения мира', 'kb', 'world:city/210 — UN DESA, World Urbanization Prospects 2018'),
  ('obj:city_indicator', 'world_urban_share_2020', 'доля городского населения мира в 2020 году', 56, 1, '%', 'округлённая оценка доли городского населения мира', 'kb', 'world:city/210 — UN DESA, World Urbanization Prospects 2018'),
  ('obj:city_statistic', 'c40_member_cities', 'число городов в сети C40', 96, 1, 'города', 'число городов-участников сети C40 Cities', 'kb', 'world:city/210 — C40 Cities, «About C40»');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:society.city', 29, 2025, '2025', 'В 2025 году в Найроби состоялась третья Ассамблея Организации Объединённых Наций по населенным пунктам.', 'obj:city', 'world:city/210 — UN-Habitat, «UN-Habitat Assembly»'),
  ('dom:society.city', 30, 2025, '2025', 'В 2025 году в Осаке открылась Всемирная выставка Expo 2025.', 'obj:city', 'world:city/210 — Expo 2025 Osaka, «About Expo 2025»'),
  ('dom:society.city', 31, 2025, '2025', 'В 2025 году в Белене состоялась тридцатая Конференция сторон Рамочной конвенции Организации Объединённых Наций об изменении климата, на которой обсуждали роль городов в климатической политике.', 'obj:urban_planning', 'world:city/210 — UNFCCC, «COP30»'),
  ('dom:society.city', 32, 2026, '2026', 'В 2026 году в Баку состоялся тринадцатый Всемирный форум по городам.', 'obj:urban_planning', 'world:city/210 — UN-Habitat, «World Urban Forum 13»'),
  ('dom:society.city', 33, 2026, '2026', 'В 2026 году UN-Habitat опубликовала новый доклад о состоянии городов мира.', 'obj:city', 'world:city/210 — UN-Habitat, «World Cities Report»'),
  ('dom:society.city', 34, 2026, '2026', 'В 2026 году Всемирная организация здравоохранения продолжила международную программу по созданию здоровых городов.', 'obj:city_service', 'world:city/210 — World Health Organization, «Healthy Cities»');
