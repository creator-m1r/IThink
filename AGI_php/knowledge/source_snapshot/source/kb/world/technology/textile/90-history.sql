-- Текстиль и одежда: история синтетических волокон, мембранных материалов и цифрового производства.
-- Шаги идут после world:textile/40, n = 14, 15, …; метка строк — source = 'world:textile/90'.
-- Источники сведений: Encyclopaedia Britannica, статьи «Polyester», «Spandex», «Gore-Tex» и «Nonwoven fabric»;
-- Большая российская энциклопедия, статьи «Текстильная промышленность» и «Трикотаж».

DELETE FROM rita_history WHERE source LIKE 'world:textile/90%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.textile', 14, 1953, '1953', 'В 1953 году компания DuPont начала промышленный выпуск полиэфирного волокна Dacron.', 'obj:polyester_fiber', 'world:textile/90 — Encyclopaedia Britannica, статья «Polyester»'),
  ('dom:technology.textile', 15, 1959, '1959', 'В 1959 году компания DuPont вывела на рынок эластановое волокно Lycra, предназначенное для эластичных текстильных изделий.', 'obj:textile_elastane_fiber', 'world:textile/90 — Encyclopaedia Britannica, статья «Spandex»'),
  ('dom:technology.textile', 16, 1969, '1969', 'В 1969 году Роберт Гор получил пористую политетрафторэтиленовую мембрану, которая стала основой мембранного текстильного материала Gore-Tex.', 'obj:synthetic_fabric', 'world:textile/90 — Encyclopaedia Britannica, статья «Gore-Tex»'),
  ('dom:technology.textile', 17, 1976, '1976', 'В 1976 году одежда с мембраной Gore-Tex впервые поступила в продажу для массового рынка.', 'obj:synthetic_fabric', 'world:textile/90 — Encyclopaedia Britannica, статья «Gore-Tex»'),
  ('dom:technology.textile', 18, 1980, '1980-е годы', 'В 1980-е годы компьютерное управление стало широко применяться в промышленных вязальных машинах для воспроизведения сложных узоров.', 'obj:knitting_machine', 'world:textile/90 — Большая российская энциклопедия, статья «Трикотаж»'),
  ('dom:technology.textile', 19, 1990, '1990-е годы', 'В 1990-е годы цифровая печать по текстилю стала применяться для изготовления малых партий тканей с рисунком.', 'obj:fabric_printing', 'world:textile/90 — Большая российская энциклопедия, статья «Текстильная промышленность»'),
  ('dom:technology.textile', 20, 2000, '2000-е годы', 'В 2000-е годы нетканые полотна получили широкое применение в фильтрах, средствах гигиены и техническом текстиле.', 'obj:nonwoven_fabric', 'world:textile/90 — Encyclopaedia Britannica, статья «Nonwoven fabric»'),
  ('dom:technology.textile', 21, 2010, '2010-е годы', 'В 2010-е годы автоматизированные вязальные машины стали использоваться для изготовления цельновязаных деталей одежды без части швейных соединений.', 'obj:knitting_machine', 'world:textile/90 — Большая российская энциклопедия, статья «Трикотаж»');
