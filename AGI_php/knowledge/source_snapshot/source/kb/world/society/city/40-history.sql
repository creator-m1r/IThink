-- Город, задача 40: история области — шаги от первых городов Месопотамии до зонирования Нью-Йорка.
-- Шаги идут по времени, n = 1, 2, …; метка строк — source = 'world:city/40'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Encyclopaedia Britannica (статьи «Uruk», «Aqueduct», «Street lighting», «Gas lighting», «Omnibus»,
-- «Central Park», «Joseph Bazalgette», «London Underground», «Traffic light», «Yablochkov candle», «Zoning»);
-- Большая российская энциклопедия (статьи «Акведук», «Метрополитен», «Светофор»).

DELETE FROM rita_history WHERE source = 'world:city/40';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:society.city', 1, -3500, 'около 3500 года до н. э.', 'Около 3500 года до н. э. в Древней Месопотамии выросли города Ур и Урук с домами из глиняного кирпича.', 'obj:city', 'world:city/40 — Encyclopaedia Britannica, статьи «Uruk» и «Ur»'),
  ('dom:society.city', 2, -312, '312 год до н. э.', 'В 312 году до н. э. в Риме построили первый водопровод — Аква Аппия длиной около шестнадцати километров.', 'obj:water_supply', 'world:city/40 — Encyclopaedia Britannica, статья «Aqueduct»'),
  ('dom:society.city', 3, 1667, '1667', 'В 1667 году в Париже ввели уличное освещение: на улицах зажгли первые фонари со свечами.', NULL, 'world:city/40 — Encyclopaedia Britannica, статья «Street lighting»'),
  ('dom:society.city', 4, 1807, '1807', 'В 1807 году в Лондоне на улице Пэлл-Мэлл зажгли первые газовые фонари.', NULL, 'world:city/40 — Encyclopaedia Britannica, статья «Gas lighting»'),
  ('dom:society.city', 5, 1829, '1829', 'В 1829 году в Лондоне начал ходить первый омнибус — многоместная карета с конной тягой.', 'obj:bus', 'world:city/40 — Encyclopaedia Britannica, статья «Omnibus»'),
  ('dom:society.city', 6, 1858, '1858', 'В 1858 году в Нью-Йорке для публики открылся Центральный парк.', 'obj:park', 'world:city/40 — Encyclopaedia Britannica, статья «Central Park»'),
  ('dom:society.city', 7, 1859, '1859', 'В 1859 году в Лондоне началось строительство городской канализационной сети по проекту Джозефа Базалгетта.', 'obj:sewage', 'world:city/40 — Encyclopaedia Britannica, статья «Joseph Bazalgette»'),
  ('dom:society.city', 8, 1863, '1863', 'В 1863 году в Лондоне открыли первую в мире линию метро между Паддингтоном и Фаррингдоном.', 'obj:metro', 'world:city/40 — Encyclopaedia Britannica, статья «London Underground»'),
  ('dom:society.city', 9, 1868, '1868', 'В 1868 году в Лондоне у здания парламента установили первый в мире светофор — газовый семафор Джона Пика Найта.', 'obj:traffic_light', 'world:city/40 — Encyclopaedia Britannica, статья «Traffic light»'),
  ('dom:society.city', 10, 1878, '1878', 'В 1878 году на улицах Парижа появились первые электрические дуговые фонари.', NULL, 'world:city/40 — Encyclopaedia Britannica, статья «Yablochkov candle»'),
  ('dom:society.city', 11, 1914, '1914', 'В 1914 году в Кливленде установили первый электрический светофор.', 'obj:traffic_light', 'world:city/40 — Encyclopaedia Britannica, статья «Traffic light»'),
  ('dom:society.city', 12, 1916, '1916', 'В 1916 году в Нью-Йорке приняли первый закон о зонировании, который разделил город на районы с разными правилами застройки.', 'obj:district', 'world:city/40 — Encyclopaedia Britannica, статья «Zoning»');
