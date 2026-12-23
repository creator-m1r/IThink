-- Живопись, раунд 150: дополнительные числа и связи для проверки ученика.
-- Новых понятий, событий и шагов истории нет: используются понятия предыдущих файлов ветви.
-- Метка строк — source = 'world:painting/150'.
-- Сведения: карточки произведений галереи Уффици, Лувра, музея Прадо,
-- музея Бельведер, Института искусств Чикаго, Музея современного искусства
-- (Нью-Йорк), Маурицхёйса, музея Орсе, Государственного Эрмитажа,
-- музея Гуггенхайма и Государственной Третьяковской галереи.

DELETE FROM rita_measure WHERE source LIKE 'world:painting/150%';
DELETE FROM rita_relation WHERE source = 'world:painting/150';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:painting_study', 'used_for', 'act:observe', NULL, 3, 'kb', 'world:painting/150', 'kb'),
  ('obj:genre_floral', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:painting/150', 'kb'),
  ('obj:genre_architectural', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:painting/150', 'kb'),
  ('obj:genre_fantasy', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:painting/150', 'kb'),
  ('obj:genre_symbolic', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:painting/150', 'kb'),
  ('obj:painting_contour', 'used_for', 'act:process', NULL, 1, 'kb', 'world:painting/150', 'kb'),
  ('obj:painting_highlight', 'used_for', 'act:process', NULL, 1, 'kb', 'world:painting/150', 'kb'),
  ('obj:painting_shadow', 'used_for', 'act:process', NULL, 1, 'kb', 'world:painting/150', 'kb'),
  ('obj:painting_horizon', 'used_for', 'act:process', NULL, 1, 'kb', 'world:painting/150', 'kb'),
  ('obj:painting_vanishing_point', 'used_for', 'act:process', NULL, 1, 'kb', 'world:painting/150', 'kb'),
  ('obj:painting_frame', 'used_for', 'act:work', NULL, 2, 'kb', 'world:painting/150', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:painting_work', 'birth_venus_height', 'высота картины «Рождение Венеры»', 1725, 10, 'см', 'картина Сандро Боттичелли, галерея Уффици, Флоренция', 'kb', 'world:painting/150 — галерея Уффици, карточка произведения «Рождение Венеры»'),
  ('obj:painting_work', 'birth_venus_width', 'ширина картины «Рождение Венеры»', 2785, 10, 'см', 'картина Сандро Боттичелли, галерея Уффици, Флоренция', 'kb', 'world:painting/150 — галерея Уффици, карточка произведения «Рождение Венеры»'),
  ('obj:painting_work', 'liberty_leading_people_height', 'высота картины «Свобода, ведущая народ»', 260, 1, 'см', 'картина Эжена Делакруа, Лувр, Париж', 'kb', 'world:painting/150 — Лувр, карточка произведения «Свобода, ведущая народ»'),
  ('obj:painting_work', 'liberty_leading_people_width', 'ширина картины «Свобода, ведущая народ»', 325, 1, 'см', 'картина Эжена Делакруа, Лувр, Париж', 'kb', 'world:painting/150 — Лувр, карточка произведения «Свобода, ведущая народ»'),
  ('obj:painting_work', 'las_meninas_height', 'высота картины «Менины»', 318, 1, 'см', 'картина Диего Веласкеса, музей Прадо, Мадрид', 'kb', 'world:painting/150 — музей Прадо, карточка произведения «Менины»'),
  ('obj:painting_work', 'las_meninas_width', 'ширина картины «Менины»', 276, 1, 'см', 'картина Диего Веласкеса, музей Прадо, Мадрид', 'kb', 'world:painting/150 — музей Прадо, карточка произведения «Менины»'),
  ('obj:painting_work', 'kiss_height', 'высота картины «Поцелуй»', 180, 1, 'см', 'картина Густава Климта, галерея Бельведер, Вена', 'kb', 'world:painting/150 — галерея Бельведер, карточка произведения «Поцелуй»'),
  ('obj:painting_work', 'kiss_width', 'ширина картины «Поцелуй»', 180, 1, 'см', 'картина Густава Климта, галерея Бельведер, Вена', 'kb', 'world:painting/150 — галерея Бельведер, карточка произведения «Поцелуй»'),
  ('obj:painting_work', 'american_gothic_height', 'высота картины «Американская готика»', 78, 1, 'см', 'картина Гранта Вуда, Институт искусств Чикаго', 'kb', 'world:painting/150 — Институт искусств Чикаго, карточка произведения «Американская готика»'),
  ('obj:painting_work', 'american_gothic_width', 'ширина картины «Американская готика»', 65, 1, 'см', 'картина Гранта Вуда, Институт искусств Чикаго', 'kb', 'world:painting/150 — Институт искусств Чикаго, карточка произведения «Американская готика»'),
  ('obj:painting_work', 'persistence_memory_height', 'высота картины «Постоянство памяти»', 24, 1, 'см', 'картина Сальвадора Дали, Музей современного искусства, Нью-Йорк', 'kb', 'world:painting/150 — Музей современного искусства, карточка произведения «Постоянство памяти»'),
  ('obj:painting_work', 'persistence_memory_width', 'ширина картины «Постоянство памяти»', 33, 1, 'см', 'картина Сальвадора Дали, Музей современного искусства, Нью-Йорк', 'kb', 'world:painting/150 — Музей современного искусства, карточка произведения «Постоянство памяти»');
