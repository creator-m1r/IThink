-- Город, задача 450: числовые показатели городской среды и прогнозируемая история.

DELETE FROM rita_measure WHERE source = 'world:city/450';
DELETE FROM rita_history WHERE source = 'world:city/450';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:city_indicator', 'world_urban_population_2024', 'городское население мира в 2024 году', 4600000000, 1, 'чел.', 'оценка численности городского населения мира', 'kb', 'world:city/450 — UN DESA, «World Urbanization Prospects»'),
  ('obj:city_indicator', 'world_urban_share_2024', 'доля городского населения мира в 2024 году', 58, 1, '%', 'округлённая оценка доли людей, живущих в городах', 'kb', 'world:city/450 — UN DESA, «World Urbanization Prospects»'),
  ('obj:city_indicator', 'world_urban_population_2050_revision', 'городское население мира в 2050 году', 6800000000, 1, 'чел.', 'средний прогноз численности городского населения мира', 'kb', 'world:city/450 — UN DESA, «World Urbanization Prospects»'),
  ('obj:city_indicator', 'world_urban_share_2050_revision', 'доля городского населения мира в 2050 году', 68, 1, '%', 'средний прогноз доли городского населения мира', 'kb', 'world:city/450 — UN DESA, «World Urbanization Prospects»'),
  ('obj:city_statistic', 'paris_population_2021', 'население Парижа в 2021 году', 2133111, 1, 'чел.', 'численность населения в административных границах Парижа', 'kb', 'world:city/450 — INSEE, «Population en 2021»'),
  ('obj:city_statistic', 'paris_area', 'площадь Парижа', 1054, 10, 'km2', 'площадь коммуны Париж', 'kb', 'world:city/450 — INSEE, «Comparateur de territoires»'),
  ('obj:city_statistic', 'new_york_population_2020', 'население Нью-Йорка в 2020 году', 8804190, 1, 'чел.', 'численность населения города Нью-Йорк по переписи', 'kb', 'world:city/450 — U.S. Census Bureau, «2020 Census»'),
  ('obj:city_statistic', 'new_york_area', 'площадь Нью-Йорка', 778, 1, 'km2', 'площадь суши и водной поверхности города Нью-Йорк', 'kb', 'world:city/450 — U.S. Census Bureau, «QuickFacts New York city»'),
  ('obj:city_statistic', 'tokyo_metro_lines', 'число линий метрополитена Токио', 13, 1, 'линии', 'число линий Tokyo Metro и Toei Subway', 'kb', 'world:city/450 — Tokyo Metro, «Network»; Tokyo Metropolitan Bureau of Transportation'),
  ('obj:city_statistic', 'tokyo_metro_stations', 'число станций метрополитена Токио', 286, 1, 'станции', 'общее число станций Tokyo Metro и Toei Subway', 'kb', 'world:city/450 — Tokyo Metro, «Network»; Tokyo Metropolitan Bureau of Transportation'),
  ('obj:city_service', 'paris_metro_lines', 'число линий Парижского метрополитена', 16, 1, 'линии', 'число действующих линий метро Парижа', 'kb', 'world:city/450 — RATP, «Metro»'),
  ('obj:city_service', 'new_york_subway_stations', 'число станций Нью-Йоркского метрополитена', 472, 1, 'станции', 'число станций сети метро Нью-Йорка', 'kb', 'world:city/450 — Metropolitan Transportation Authority, «Subway»'),
  ('obj:city_indicator', 'urban_population_growth_2024_2050', 'прирост городского населения мира с 2024 по 2050 год', 2200000000, 1, 'чел.', 'разность между оценкой 2024 года и прогнозом 2050 года', 'kb', 'world:city/450 — UN DESA, «World Urbanization Prospects»'),
  ('obj:city_indicator', 'urban_share_change_2024_2050', 'изменение доли городского населения мира с 2024 по 2050 год', 10, 1, 'процентные пункты', 'разность между округлёнными оценкой 2024 года и прогнозом 2050 года', 'kb', 'world:city/450 — UN DESA, «World Urbanization Prospects»');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:society.city', 41, 2034, '2034', 'В 2034 году в Эр-Рияде запланировано проведение Азиатских игр.', 'obj:city', 'world:city/450 — Olympic Council of Asia, «Riyadh 2034»'),
  ('dom:society.city', 42, 2034, '2034', 'В 2034 году в Саудовской Аравии запланировано проведение чемпионата мира по футболу.', 'obj:city', 'world:city/450 — FIFA, «FIFA World Cup 2034»'),
  ('dom:society.city', 43, 2035, '2035', 'К 2035 году ожидается дальнейший рост городского населения мира по прогнозу Организации Объединённых Наций.', 'obj:city_population', 'world:city/450 — UN DESA, «World Urbanization Prospects»'),
  ('dom:society.city', 44, 2040, '2040', 'К 2040 году ожидается дальнейший рост городского населения мира по прогнозу Организации Объединённых Наций.', 'obj:city_population', 'world:city/450 — UN DESA, «World Urbanization Prospects»'),
  ('dom:society.city', 45, 2045, '2045', 'К 2045 году ожидается дальнейший рост городского населения мира по прогнозу Организации Объединённых Наций.', 'obj:city_population', 'world:city/450 — UN DESA, «World Urbanization Prospects»'),
  ('dom:society.city', 46, 2050, '2050', 'К 2050 году Организация Объединённых Наций прогнозирует, что около двух третей населения мира будет жить в городах.', 'obj:city_population', 'world:city/450 — UN DESA, «World Urbanization Prospects»');
