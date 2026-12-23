-- Живопись, задача 100: числовые параметры произведений и связи для проверки ученика.
-- Новых понятий, событий и шагов истории нет: используются понятия предыдущих файлов ветви.
-- Метка строк — source = 'world:painting/100'.
-- Сведения: Государственная Третьяковская галерея, Государственный Русский музей,
-- Лувр, Музей Прадо, Музей Ван Гога, Музей современного искусства (Нью-Йорк),
-- Национальная галерея искусства (Вашингтон), Музей Орсе и учебник живописи.

DELETE FROM rita_measure WHERE source LIKE 'world:painting/100%';
DELETE FROM rita_relation WHERE source = 'world:painting/100';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:painting_work', 'has_part', 'obj:canvas', 1, 11, 'kb', 'world:painting/100', 'kb'),
  ('obj:painting_work', 'has_part', 'obj:stretcher', 1, 12, 'kb', 'world:painting/100', 'kb'),
  ('obj:painting_study', 'has_part', 'obj:painting_subject', 1, 1, 'kb', 'world:painting/100', 'kb'),
  ('obj:painting_study', 'has_part', 'obj:painting_format', 1, 2, 'kb', 'world:painting/100', 'kb'),
  ('obj:plein_air', 'used_for', 'act:make_things', NULL, 4, 'kb', 'world:painting/100', 'kb'),
  ('obj:underpainting', 'used_for', 'act:process', NULL, 4, 'kb', 'world:painting/100', 'kb'),
  ('obj:glaze_painting', 'used_for', 'act:process', NULL, 5, 'kb', 'world:painting/100', 'kb'),
  ('obj:dry_brush', 'used_for', 'act:process', NULL, 6, 'kb', 'world:painting/100', 'kb'),
  ('obj:painting_layer', 'has_part', 'obj:brushstroke', NULL, 3, 'kb', 'world:painting/100', 'kb'),
  ('obj:palette_knife', 'used_for', 'act:process', NULL, 2, 'kb', 'world:painting/100', 'kb'),
  ('obj:tempera', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:painting/100', 'kb'),
  ('obj:acrylic', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:painting/100', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:painting_work', 'trinity_height', 'высота картины «Троица»', 142, 1, 'см', 'икона Андрея Рублёва, Государственная Третьяковская галерея', 'kb', 'world:painting/100 — Государственная Третьяковская галерея, карточка произведения «Троица»'),
  ('obj:painting_work', 'trinity_width', 'ширина картины «Троица»', 114, 1, 'см', 'икона Андрея Рублёва, Государственная Третьяковская галерея', 'kb', 'world:painting/100 — Государственная Третьяковская галерея, карточка произведения «Троица»'),
  ('obj:painting_work', 'night_watch_height', 'высота картины «Ночной дозор»', 363, 1, 'см', 'картина Рембрандта, Рейксмузеум, Амстердам', 'kb', 'world:painting/100 — Рейксмузеум, карточка произведения «Ночной дозор»'),
  ('obj:painting_work', 'night_watch_width', 'ширина картины «Ночной дозор»', 437, 1, 'см', 'картина Рембрандта, Рейксмузеум, Амстердам', 'kb', 'world:painting/100 — Рейксмузеум, карточка произведения «Ночной дозор»'),
  ('obj:painting_work', 'last_day_pompeii_height', 'высота картины «Последний день Помпеи»', 913, 2, 'см', 'картина Карла Брюллова, Государственный Русский музей', 'kb', 'world:painting/100 — Государственный Русский музей, карточка произведения «Последний день Помпеи»'),
  ('obj:painting_work', 'last_day_pompeii_width', 'ширина картины «Последний день Помпеи»', 1302, 2, 'см', 'картина Карла Брюллова, Государственный Русский музей', 'kb', 'world:painting/100 — Государственный Русский музей, карточка произведения «Последний день Помпеи»'),
  ('obj:painting_work', 'impression_sunrise_height', 'высота картины «Впечатление. Восход солнца»', 48, 1, 'см', 'картина Клода Моне, Музей Мармоттан-Моне, Париж', 'kb', 'world:painting/100 — Музей Мармоттан-Моне, карточка произведения «Впечатление. Восход солнца»'),
  ('obj:painting_work', 'impression_sunrise_width', 'ширина картины «Впечатление. Восход солнца»', 63, 1, 'см', 'картина Клода Моне, Музей Мармоттан-Моне, Париж', 'kb', 'world:painting/100 — Музей Мармоттан-Моне, карточка произведения «Впечатление. Восход солнца»'),
  ('obj:painting_work', 'grand_jatte_height', 'высота картины «Воскресный день на острове Гранд-Жатт»', 415, 1, 'см', 'картина Жоржа Сёра, Институт искусств Чикаго', 'kb', 'world:painting/100 — Институт искусств Чикаго, карточка произведения «Гранд-Жатт»'),
  ('obj:painting_work', 'grand_jatte_width', 'ширина картины «Воскресный день на острове Гранд-Жатт»', 308, 1, 'см', 'картина Жоржа Сёра, Институт искусств Чикаго', 'kb', 'world:painting/100 — Институт искусств Чикаго, карточка произведения «Гранд-Жатт»'),
  ('obj:painting_work', 'scream_height', 'высота картины «Крик»', 91, 1, 'см', 'картина Эдварда Мунка, Национальный музей Норвегии', 'kb', 'world:painting/100 — Национальный музей Норвегии, карточка произведения «Крик»'),
  ('obj:painting_work', 'scream_width', 'ширина картины «Крик»', 735, 10, 'см', 'картина Эдварда Мунка, Национальный музей Норвегии', 'kb', 'world:painting/100 — Национальный музей Норвегии, карточка произведения «Крик»');
