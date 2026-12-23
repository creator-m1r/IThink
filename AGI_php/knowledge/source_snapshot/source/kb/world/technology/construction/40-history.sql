-- Строительство, задача 4: история области — шаги от землянок и пирамид до небоскрёбов и Бурдж-Халифа.
-- Шаги идут по времени, n = 1, 2, … Метка строк — source = 'world:construction/40'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Землянка», «Крупнопанельное домостроение», «Пирамиды
-- египетские»; Encyclopaedia Britannica, статьи «Pyramids of Giza», «Roman architecture», «Hagia Sophia»,
-- «Notre-Dame de Paris», «Filippo Brunelleschi», «Home Insurance Company Building», «Empire State Building»,
-- «Willis Tower», «Petronas Towers», «Burj Khalifa».

DELETE FROM rita_history WHERE source LIKE 'world:construction/40%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.construction', 1, -8000, 'около VIII тысячелетия до н. э.', 'В эпоху неолита люди строили землянки — жилища, углублённые в землю, с перекрытием из жердей, засыпанных землёй.', NULL, 'world:construction/40 — Большая российская энциклопедия, статья «Землянка»'),
  ('dom:technology.construction', 2, -2560, 'около 2560 года до н. э.', 'Около 2560 года до н. э. в Древнем Египте построили пирамиду Хеопса — самое высокое сооружение своего времени, сложенное из каменных блоков.', NULL, 'world:construction/40 — Encyclopaedia Britannica, статья «Pyramids of Giza»'),
  ('dom:technology.construction', 3, -200, 'II век до н. э.', 'Во втором веке до нашей эры римляне начали применять бетон из извести, вулканического пепла и щебня при возведении сводов и куполов.', 'obj:concrete', 'world:construction/40 — Encyclopaedia Britannica, статья «Roman architecture»'),
  ('dom:technology.construction', 4, 537, '537', 'В 537 году в Константинополе завершили собор Святой Софии с куполом диаметром около тридцати одного метра.', NULL, 'world:construction/40 — Encyclopaedia Britannica, статья «Hagia Sophia»'),
  ('dom:technology.construction', 5, 1163, '1163', 'В 1163 году в Париже начали строить собор Парижской Богоматери, один из известных памятников французской готической архитектуры.', NULL, 'world:construction/40 — Encyclopaedia Britannica, статья «Notre-Dame de Paris»'),
  ('dom:technology.construction', 6, 1436, '1436', 'В 1436 году во Флоренции завершили купол собора Санта-Мария-дель-Фьоре, возведённый Филиппо Брунеллески без деревянных лесов.', NULL, 'world:construction/40 — Encyclopaedia Britannica, статья «Filippo Brunelleschi»'),
  ('dom:technology.construction', 7, 1885, '1885', 'В 1885 году в Чикаго построили десятиэтажное здание Страховой компании — один из первых небоскрёбов со стальным каркасом.', 'obj:skyscraper', 'world:construction/40 — Encyclopaedia Britannica, статья «Home Insurance Company Building»'),
  ('dom:technology.construction', 8, 1931, '1931', 'В 1931 году в Нью-Йорке завершили Эмпайр-стейт-билдинг высотой 381 метр — самое высокое здание мира на тот момент.', 'obj:skyscraper', 'world:construction/40 — Encyclopaedia Britannica, статья «Empire State Building»'),
  ('dom:technology.construction', 9, 1950, '1950-е годы', 'В 1950-е годы в СССР и других странах начали массово возводить жилые дома из крупных железобетонных панелей.', NULL, 'world:construction/40 — Большая российская энциклопедия, статья «Крупнопанельное домостроение»'),
  ('dom:technology.construction', 10, 1973, '1973', 'В 1973 году в Чикаго завершили Сирс-тауэр высотой 442 метра, который на четверть века стал самым высоким зданием мира.', 'obj:skyscraper', 'world:construction/40 — Encyclopaedia Britannica, статья «Willis Tower»'),
  ('dom:technology.construction', 11, 1998, '1998', 'В 1998 году в Куала-Лумпуре достроили башни Петронас высотой 452 метра.', 'obj:skyscraper', 'world:construction/40 — Encyclopaedia Britannica, статья «Petronas Towers»'),
  ('dom:technology.construction', 12, 2010, '2010', 'В 2010 году в Дубае открыли Бурдж-Халифа высотой 828 метров — самое высокое здание мира.', 'obj:skyscraper', 'world:construction/40 — Encyclopaedia Britannica, статья «Burj Khalifa»');
