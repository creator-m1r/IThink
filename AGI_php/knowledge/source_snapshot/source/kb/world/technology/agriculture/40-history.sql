-- Сельское хозяйство: история области — шаги от первых посевов пшеницы и ячменя до «зелёной революции».
-- Шаги идут по времени, n = 1, 2, … Новых понятий нет: в колонке concept — понятия ветви и картины мира, где шаг
-- о понятии. Земледелие как занятие древности — понятие ветви истории (obj:agriculture).
-- Метка строк — source = 'world:agriculture/40'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Encyclopaedia Britannica, статьи «Agriculture, origins of», «Plow», «Irrigation», «Three-field system»,
-- «Jethro Tull», «Cyrus Hall McCormick», «Combine harvester», «John Bennet Lawes», «Tractor», «Gregor Mendel»,
-- «Fordson», «Drip irrigation», «Green Revolution»; Большая российская энциклопедия, статьи «Земледелие», «Соха»,
-- «Трёхполье», «Сеялка», «Жатка», «Комбайн», «Удобрения», «Трактор», «Орошение», «Селекция».

DELETE FROM rita_history WHERE source LIKE 'world:agriculture/40%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.agriculture', 1, -9000, 'около 9000 года до н. э.', 'Около 9000 года до н. э. на Ближнем Востоке начали выращивать пшеницу и ячмень, и земледелие стало основой оседлой жизни.', 'obj:agriculture', 'world:agriculture/40 — Encyclopaedia Britannica, статья «Agriculture, origins of»'),
  ('dom:technology.agriculture', 2, -3500, 'около 3500 года до н. э.', 'Около 3500 года до н. э. в Месопотамии начали применять рало — пахотное орудие, которое тянули животные.', 'obj:plough', 'world:agriculture/40 — Encyclopaedia Britannica, статья «Plow»'),
  ('dom:technology.agriculture', 3, -3000, 'около 3000 года до н. э.', 'Около 3000 года до н. э. в Месопотамии и Египте для полива полей начали строить оросительные каналы.', 'obj:irrigation', 'world:agriculture/40 — Encyclopaedia Britannica, статья «Irrigation»'),
  ('dom:technology.agriculture', 4, 1000, 'XI век', 'В XI веке в Западной Европе распространилось трёхполье — чередование озимых, яровых культур и пара.', 'obj:crop_rotation', 'world:agriculture/40 — Encyclopaedia Britannica, статья «Three-field system»'),
  ('dom:technology.agriculture', 5, 1200, 'XIII век', 'В XIII веке на Руси применяли соху — лёгкое пахотное орудие с сошниками, которым рыхлили почву.', 'obj:plough', 'world:agriculture/40 — Большая российская энциклопедия, статья «Соха»'),
  ('dom:technology.agriculture', 6, 1701, '1701', 'В 1701 году Джетро Талл создал сеялку, которая высевала семена рядами, а не вразброс.', 'obj:seeder', 'world:agriculture/40 — Encyclopaedia Britannica, статья «Jethro Tull»'),
  ('dom:technology.agriculture', 7, 1831, '1831', 'В 1831 году Сайрус Маккормик показал конную жатку, которая срезала колосья быстрее, чем серп.', 'obj:harvesting', 'world:agriculture/40 — Encyclopaedia Britannica, статья «Cyrus Hall McCormick»'),
  ('dom:technology.agriculture', 8, 1836, '1836', 'В 1836 году Хайрам Мур построил конный комбайн, который скашивал и обмолачивал хлеб за один проход.', 'obj:combine', 'world:agriculture/40 — Encyclopaedia Britannica, статья «Combine harvester»'),
  ('dom:technology.agriculture', 9, 1842, '1842', 'В 1842 году Джон Беннет Лоуз получил патент на суперфосфат — первое минеральное удобрение заводского производства.', 'obj:fertilizer', 'world:agriculture/40 — Encyclopaedia Britannica, статья «John Bennet Lawes»'),
  ('dom:technology.agriculture', 10, 1892, '1892', 'В 1892 году Джон Фрёлих построил первый трактор с бензиновым двигателем.', 'obj:tractor', 'world:agriculture/40 — Encyclopaedia Britannica, статья «Tractor»'),
   ('dom:technology.agriculture', 11, 1900, '1900', 'В 1900 году законы наследственности, открытые Грегором Менделем, были переоткрыты, и на их основе стала развиваться научная селекция культурных растений.', 'obj:agriculture', 'world:agriculture/40 — Encyclopaedia Britannica, статья «Gregor Mendel»'),
  ('dom:technology.agriculture', 12, 1917, '1917', 'В 1917 году фирма Ford начала выпускать трактор «Фордзон», который сделал машину доступной для небольших хозяйств.', 'obj:tractor', 'world:agriculture/40 — Encyclopaedia Britannica, статья «Fordson»'),
  ('dom:technology.agriculture', 13, 1938, '1938', 'В 1938 году фирма Massey-Harris начала выпуск самоходного комбайна.', 'obj:combine', 'world:agriculture/40 — Encyclopaedia Britannica, статья «Combine harvester»'),
  ('dom:technology.agriculture', 14, 1959, '1959', 'В 1959 году Симха Бласс получил патент на капельное орошение, при котором вода по трубкам подаётся к каждому растению.', 'obj:irrigation', 'world:agriculture/40 — Encyclopaedia Britannica, статья «Drip irrigation»'),
   ('dom:technology.agriculture', 15, 1960, '1960-е годы', 'В 1960-е годы Норман Борлоуг вывел низкорослые сорта пшеницы с высокой урожайностью, которые стали одним из оснований «зелёной революции».', 'obj:agriculture', 'world:agriculture/40 — Encyclopaedia Britannica, статья «Green Revolution»');
