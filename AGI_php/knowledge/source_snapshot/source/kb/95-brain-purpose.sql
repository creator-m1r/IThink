-- Назначение с ролями (D-160) — общая функция любой области: сущность, действие, роль, значение. Здесь — роли и
-- транспорт; ложки — Rita/kb/world/everyday/cooking/200-skeleton-spoons.sql. «Перевезти людей из А в Б» у разного транспорта — разные участники и условия. По
-- назначению автомобиль ближе к велосипеду (путь свободный, выбирает тот, кто едет), чем к автобусу (маршрут
-- постоянный, пассажир выбирает только автобус); по вместимости он между ними. Метка строк — source = 'kb:95-brain-purpose' (файл был 92-brain-purpose.sql до слияния с 92-brain-vision.sql).
-- Сведения: общеизвестное устройство транспорта (школьные учебники окружающего мира и ОБЖ, правила перевозок).

DELETE FROM rita_purpose WHERE source = 'kb:95-brain-purpose';
DELETE FROM rita_purpose_role WHERE 1 = 1;

REPLACE INTO rita_purpose_role (role, n, title_ru) VALUES
  ('chooses', 1, 'путь выбирает'), ('rider', 2, 'кто едет'), ('capacity', 3, 'сколько людей'),
  ('passenger_choice', 4, 'что выбирает пассажир'), ('route', 5, 'путь'), ('power', 6, 'чем движется'),
  -- общие роли любых областей: что (предмет действия), объём, размер, для кого
  ('object', 7, 'для чего'), ('volume', 8, 'объём'), ('size', 9, 'размер'), ('for_whom', 10, 'для кого');

REPLACE INTO rita_purpose (concept, act, role, value, num, source) VALUES
  ('obj:bicycle', 'act:carry_people', 'rider', 'сам человек', NULL, 'kb:95-brain-purpose'),
  ('obj:bicycle', 'act:carry_people', 'capacity', NULL, 1, 'kb:95-brain-purpose'),
  ('obj:bicycle', 'act:carry_people', 'chooses', 'сам едущий', NULL, 'kb:95-brain-purpose'),
  ('obj:bicycle', 'act:carry_people', 'route', 'свободный', NULL, 'kb:95-brain-purpose'),
  ('obj:bicycle', 'act:carry_people', 'power', 'сила человека', NULL, 'kb:95-brain-purpose'),
  ('obj:motorcycle', 'act:carry_people', 'rider', 'водитель и пассажир', NULL, 'kb:95-brain-purpose'),
  ('obj:motorcycle', 'act:carry_people', 'capacity', NULL, 2, 'kb:95-brain-purpose'),
  ('obj:motorcycle', 'act:carry_people', 'chooses', 'сам едущий', NULL, 'kb:95-brain-purpose'),
  ('obj:motorcycle', 'act:carry_people', 'route', 'свободный', NULL, 'kb:95-brain-purpose'),
  ('obj:motorcycle', 'act:carry_people', 'power', 'двигатель', NULL, 'kb:95-brain-purpose'),
  ('obj:car', 'act:carry_people', 'rider', 'водитель и пассажиры', NULL, 'kb:95-brain-purpose'),
  ('obj:car', 'act:carry_people', 'capacity', NULL, 5, 'kb:95-brain-purpose'),
  ('obj:car', 'act:carry_people', 'chooses', 'сам едущий', NULL, 'kb:95-brain-purpose'),
  ('obj:car', 'act:carry_people', 'route', 'свободный', NULL, 'kb:95-brain-purpose'),
  ('obj:car', 'act:carry_people', 'power', 'двигатель', NULL, 'kb:95-brain-purpose'),
  ('obj:taxi', 'act:carry_people', 'rider', 'водитель и пассажиры', NULL, 'kb:95-brain-purpose'),
  ('obj:taxi', 'act:carry_people', 'capacity', NULL, 4, 'kb:95-brain-purpose'),
  ('obj:taxi', 'act:carry_people', 'chooses', 'пассажир называет место', NULL, 'kb:95-brain-purpose'),
  ('obj:taxi', 'act:carry_people', 'route', 'свободный', NULL, 'kb:95-brain-purpose'),
  ('obj:taxi', 'act:carry_people', 'power', 'двигатель', NULL, 'kb:95-brain-purpose'),
  ('obj:taxi', 'act:carry_people', 'passenger_choice', 'куда ехать', NULL, 'kb:95-brain-purpose'),
  ('obj:bus', 'act:carry_people', 'rider', 'группа пассажиров', NULL, 'kb:95-brain-purpose'),
  ('obj:bus', 'act:carry_people', 'capacity', NULL, 50, 'kb:95-brain-purpose'),
  ('obj:bus', 'act:carry_people', 'chooses', 'постоянный маршрут', NULL, 'kb:95-brain-purpose'),
  ('obj:bus', 'act:carry_people', 'route', 'постоянный маршрут', NULL, 'kb:95-brain-purpose'),
  ('obj:bus', 'act:carry_people', 'power', 'двигатель', NULL, 'kb:95-brain-purpose'),
  ('obj:bus', 'act:carry_people', 'passenger_choice', 'только сам автобус', NULL, 'kb:95-brain-purpose'),
  ('obj:tram', 'act:carry_people', 'rider', 'группа пассажиров', NULL, 'kb:95-brain-purpose'),
  ('obj:tram', 'act:carry_people', 'capacity', NULL, 150, 'kb:95-brain-purpose'),
  ('obj:tram', 'act:carry_people', 'chooses', 'постоянный маршрут', NULL, 'kb:95-brain-purpose'),
  ('obj:tram', 'act:carry_people', 'route', 'по рельсам', NULL, 'kb:95-brain-purpose'),
  ('obj:tram', 'act:carry_people', 'power', 'электричество', NULL, 'kb:95-brain-purpose'),
  ('obj:tram', 'act:carry_people', 'passenger_choice', 'только сам трамвай', NULL, 'kb:95-brain-purpose'),
  ('obj:metro', 'act:carry_people', 'rider', 'группа пассажиров', NULL, 'kb:95-brain-purpose'),
  ('obj:metro', 'act:carry_people', 'capacity', NULL, 1000, 'kb:95-brain-purpose'),
  ('obj:metro', 'act:carry_people', 'chooses', 'постоянный маршрут', NULL, 'kb:95-brain-purpose'),
  ('obj:metro', 'act:carry_people', 'route', 'по рельсам', NULL, 'kb:95-brain-purpose'),
  ('obj:metro', 'act:carry_people', 'power', 'электричество', NULL, 'kb:95-brain-purpose'),
  ('obj:metro', 'act:carry_people', 'passenger_choice', 'линию и станцию', NULL, 'kb:95-brain-purpose'),
  ('obj:train', 'act:carry_people', 'rider', 'группа пассажиров', NULL, 'kb:95-brain-purpose'),
  ('obj:train', 'act:carry_people', 'capacity', NULL, 600, 'kb:95-brain-purpose'),
  ('obj:train', 'act:carry_people', 'chooses', 'постоянный маршрут', NULL, 'kb:95-brain-purpose'),
  ('obj:train', 'act:carry_people', 'route', 'по рельсам', NULL, 'kb:95-brain-purpose'),
  ('obj:train', 'act:carry_people', 'power', 'двигатель', NULL, 'kb:95-brain-purpose'),
  ('obj:train', 'act:carry_people', 'passenger_choice', 'только сам поезд', NULL, 'kb:95-brain-purpose'),
  ('obj:telega', 'act:carry_people', 'rider', 'возница и пассажиры', NULL, 'kb:95-brain-purpose'),
  ('obj:telega', 'act:carry_people', 'capacity', NULL, 4, 'kb:95-brain-purpose'),
  ('obj:telega', 'act:carry_people', 'chooses', 'возница', NULL, 'kb:95-brain-purpose'),
  ('obj:telega', 'act:carry_people', 'route', 'свободный', NULL, 'kb:95-brain-purpose'),
  ('obj:telega', 'act:carry_people', 'power', 'лошадь', NULL, 'kb:95-brain-purpose'),
  ('obj:carriage', 'act:carry_people', 'rider', 'кучер и пассажиры', NULL, 'kb:95-brain-purpose'),
  ('obj:carriage', 'act:carry_people', 'capacity', NULL, 4, 'kb:95-brain-purpose'),
  ('obj:carriage', 'act:carry_people', 'chooses', 'пассажир называет место', NULL, 'kb:95-brain-purpose'),
  ('obj:carriage', 'act:carry_people', 'route', 'свободный', NULL, 'kb:95-brain-purpose'),
  ('obj:carriage', 'act:carry_people', 'power', 'лошадь', NULL, 'kb:95-brain-purpose'),
  ('obj:boat', 'act:carry_people', 'rider', 'сам человек', NULL, 'kb:95-brain-purpose'),
  ('obj:boat', 'act:carry_people', 'capacity', NULL, 4, 'kb:95-brain-purpose'),
  ('obj:boat', 'act:carry_people', 'chooses', 'сам едущий', NULL, 'kb:95-brain-purpose'),
  ('obj:boat', 'act:carry_people', 'route', 'свободный', NULL, 'kb:95-brain-purpose'),
  ('obj:boat', 'act:carry_people', 'power', 'сила человека', NULL, 'kb:95-brain-purpose'),
  ('obj:airplane', 'act:carry_people', 'rider', 'группа пассажиров', NULL, 'kb:95-brain-purpose'),
  ('obj:airplane', 'act:carry_people', 'capacity', NULL, 200, 'kb:95-brain-purpose'),
  ('obj:airplane', 'act:carry_people', 'chooses', 'постоянный маршрут', NULL, 'kb:95-brain-purpose'),
  ('obj:airplane', 'act:carry_people', 'route', 'постоянный маршрут', NULL, 'kb:95-brain-purpose'),
  ('obj:airplane', 'act:carry_people', 'power', 'двигатель', NULL, 'kb:95-brain-purpose'),
  ('obj:airplane', 'act:carry_people', 'passenger_choice', 'только сам рейс', NULL, 'kb:95-brain-purpose');

-- Разница назначений в сравнении: «Путь выбирает: у велосипеда — сам едущий, у автобуса — постоянный маршрут.»
DELETE FROM rita_construction WHERE id = 'purpose_diff';
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'purpose_diff', 1, 's:role', '', 'req', 'Путь выбирает: у велосипеда — сам едущий, у автобуса — постоянный маршрут'),
  ('ru', 'purpose_diff', 2, 'p::', '', 'req', NULL),
  ('ru', 'purpose_diff', 3, 'w:у', '', 'req', NULL),
  ('ru', 'purpose_diff', 4, 'c:a', 'case=gen', 'req', NULL),
  ('ru', 'purpose_diff', 5, 'p:—', '', 'req', NULL),
  ('ru', 'purpose_diff', 6, 's:av', '', 'req', NULL),
  ('ru', 'purpose_diff', 7, 'p:,', '', 'req', NULL),
  ('ru', 'purpose_diff', 8, 'w:у', '', 'req', NULL),
  ('ru', 'purpose_diff', 9, 'c:b', 'case=gen', 'req', NULL),
  ('ru', 'purpose_diff', 10, 'p:—', '', 'req', NULL),
  ('ru', 'purpose_diff', 11, 's:bv', '', 'req', NULL);
-- Подбор: «Для супа подходит столовая ложка.»
DELETE FROM rita_construction WHERE id IN ('choose_for', 'choose_for_any');
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'choose_for', 1, 'w:Для', '', 'req', 'Для супа подходит столовая ложка'),
  ('ru', 'choose_for', 2, 'c:goal', 'case=gen', 'req', NULL),
  ('ru', 'choose_for', 3, 'x:подходить', 'gram=3s', 'req', NULL),
  ('ru', 'choose_for', 4, 'c:kind', 'case=nom', 'req', NULL),
  ('ru', 'choose_for_any', 1, 'w:Подходит', '', 'req', 'Подходит столовая ложка'),
  ('ru', 'choose_for_any', 2, 'c:kind', 'case=nom', 'req', NULL);
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 5248, 'kind = purpose_diff', 'out:purpose_diff', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 5258, 'kind = choose_for', 'out:choose_for', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 5268, 'kind = choose_for_any', 'out:choose_for_any', NULL, NULL, 'human', NULL);
