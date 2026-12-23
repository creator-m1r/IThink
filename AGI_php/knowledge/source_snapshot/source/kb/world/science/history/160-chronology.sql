-- История: метки времени событий хронологии (source = 'world:history/160', П-265, D-376r). Система времени
-- (RitaTime, Rita/docs/77-TIME.md) читает запись «когда» по формам rita_time_form; порядок проверяется по причинам
-- rita_causal (причина не позже следствия, php Rita/tools/time.php --check). Даты — приблизительные, где наука
-- называет промежуток: «около», век, тысячелетие. Источники: Encyclopaedia Britannica, статьи Stone Age, Fire,
-- Agriculture, City, Metallurgy, Bronze Age, Iron Age, Writing, Printing, Steam engine, Industrial Revolution,
-- Electricity, Computer, Internet; Harmand и др., Lomekwi 3, Nature, 2015.

DELETE FROM rita_time WHERE source = 'world:history/160';

REPLACE INTO rita_time (id, when_ru, from_y, to_y, concept, source) VALUES
  ('ev:stone_tools_made', 'около 3,3 миллиона лет назад', NULL, NULL, 'obj:tool', 'world:history/160'),
  ('ev:fire_tamed', 'около 400 тысяч лет назад', NULL, NULL, 'obj:fire', 'world:history/160'),
  ('ev:agriculture_begins', 'около X тысячелетия до н. э.', NULL, NULL, NULL, 'world:history/160'),
  ('ev:settlements_grow', 'около VIII тысячелетия до н. э.', NULL, NULL, NULL, 'world:history/160'),
  ('ev:cities_appear', 'около 3500 года до н. э.', NULL, NULL, NULL, 'world:history/160'),
  ('ev:copper_smelting', 'около 5000 года до н. э.', NULL, NULL, 'obj:copper', 'world:history/160'),
  ('ev:bronze_smelting', 'около 3300 года до н. э.', NULL, NULL, 'obj:bronze', 'world:history/160'),
  ('ev:bronze_age_begins', 'около 3300 года до н. э.', NULL, NULL, NULL, 'world:history/160'),
  ('ev:iron_smelting', 'II тысячелетие до н. э.', NULL, NULL, 'obj:iron', 'world:history/160'),
  ('ev:iron_age_begins', 'около 1200 года до н. э.', NULL, NULL, NULL, 'world:history/160'),
  ('ev:writing_appears', 'около 3200 года до н. э.', NULL, NULL, NULL, 'world:history/160'),
  ('ev:printing_appears', 'около 1440 года', NULL, NULL, NULL, 'world:history/160'),
  ('ev:steam_engine_appears', 'около 1712 года', NULL, NULL, NULL, 'world:history/160'),
  ('ev:industrial_revolution_begins', 'около 1760 года', NULL, NULL, NULL, 'world:history/160'),
  ('ev:electrification_begins', '1880-е годы', NULL, NULL, NULL, 'world:history/160'),
  ('ev:electricity_in_homes', 'конец XIX века', NULL, NULL, NULL, 'world:history/160'),
  ('ev:computers_appear', '1940-е годы', NULL, NULL, NULL, 'world:history/160'),
  ('ev:internet_appears', '1983 год', NULL, NULL, NULL, 'world:history/160');
