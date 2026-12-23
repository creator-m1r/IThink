-- Дизайн и стили: история области — шаги от Немецкого союза и Баухауса до экранного дизайна. Шаги идут по времени,
-- n = 1, 2, … Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:design/40'.
-- Исполнитель дорожки «Дизайн и стили», задача 4.
-- Сведения: Большая российская энциклопедия (статьи «Веркбунд», «Баухаус», «Вхутемас», «ВНИИТЭ»);
-- Encyclopaedia Britannica (статьи «Raymond Loewy», «International Typographic Style», «Dieter Rams», «Helvetica»,
-- «Otl Aicher», «Macintosh», «World Wide Web», «iPhone»).

DELETE FROM rita_history WHERE source LIKE 'world:design/40%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:culture.design', 1, 1907, '1907', 'В 1907 году в Мюнхене был основан Немецкий союз (Веркбунд), объединивший художников, архитекторов и промышленников ради соединения ремесла с машинным производством.', 'obj:design', 'world:design/40 — Большая российская энциклопедия, статья «Веркбунд»'),
  ('dom:culture.design', 2, 1919, '1919', 'В 1919 году Вальтер Гропиус основал в Веймаре школу Баухаус, где учили соединять искусство, ремесло и промышленное производство.', 'obj:design', 'world:design/40 — Большая российская энциклопедия, статья «Баухаус»'),
  ('dom:culture.design', 3, 1920, '1920', 'В 1920 году в Москве на основе Строгановского училища и Московского училища живописи, ваяния и зодчества были созданы Высшие художественно-технические мастерские (Вхутемас).', 'obj:design', 'world:design/40 — Большая российская энциклопедия, статья «Вхутемас»'),
  ('dom:culture.design', 4, 1925, '1925', 'В 1925 году Баухаус переехал из Веймара в Дессау, где по проекту Вальтера Гропиуса было построено здание школы с мастерскими и общежитием.', 'obj:design', 'world:design/40 — Большая российская энциклопедия, статья «Баухаус»'),
  ('dom:culture.design', 5, 1934, '1934', 'В 1934 году американский промышленный дизайнер Реймонд Лоуи создал для фирмы Sears, Roebuck холодильник Coldspot, соединив удобство с привлекательным внешним видом.', 'obj:industrial_design', 'world:design/40 — Encyclopaedia Britannica, статья «Raymond Loewy»'),
  ('dom:culture.design', 6, 1950, '1950-е годы', 'В 1950-е годы в Швейцарии сложился международный типографический стиль с модульной сеткой, шрифтом без засечек и асимметричной композицией.', 'obj:graphic_design', 'world:design/40 — Encyclopaedia Britannica, статья «International Typographic Style»'),
  ('dom:culture.design', 7, 1955, '1955', 'В 1955 году Дитер Рамс начал работать в немецкой фирме Braun, где занялся проектированием бытовых приборов.', 'obj:industrial_design', 'world:design/40 — Encyclopaedia Britannica, статья «Dieter Rams»'),
  ('dom:culture.design', 8, 1957, '1957', 'В 1957 году Макс Мидингер и Эдуард Хоффман создали в Швейцарии шрифт Neue Haas Grotesk, который с 1960 года выпускают под названием Helvetica.', 'obj:font', 'world:design/40 — Encyclopaedia Britannica, статья «Helvetica»'),
  ('dom:culture.design', 9, 1961, '1961', 'В 1961 году Дитер Рамс возглавил отдел дизайна фирмы Braun, где проектировал бытовые приборы в простой и сдержанной форме.', 'obj:industrial_design', 'world:design/40 — Encyclopaedia Britannica, статья «Dieter Rams»'),
  ('dom:culture.design', 10, 1962, '1962', 'В 1962 году в Москве был создан Всесоюзный научно-исследовательский институт технической эстетики (ВНИИТЭ), который стал центром советского дизайна.', 'obj:industrial_design', 'world:design/40 — Большая российская энциклопедия, статья «ВНИИТЭ»'),
  ('dom:culture.design', 11, 1972, '1972', 'В 1972 году для Олимпийских игр в Мюнхене Отль Айхер разработал систему пиктограмм и фирменный стиль, построенные на простых геометрических формах.', 'obj:graphic_design', 'world:design/40 — Encyclopaedia Britannica, статья «Otl Aicher»'),
  ('dom:culture.design', 12, 1984, '1984', 'В 1984 году фирма Apple выпустила компьютер Macintosh с графическим интерфейсом и экранными шрифтами, что открыло новые возможности графического дизайна.', 'obj:graphic_design', 'world:design/40 — Encyclopaedia Britannica, статья «Macintosh»'),
  ('dom:culture.design', 13, 1993, '1993', 'В 1993 году Всемирная паутина стала доступна всем желающим, и оформление веб-страниц выделилось в отдельную область графического дизайна.', 'obj:graphic_design', 'world:design/40 — Encyclopaedia Britannica, статья «World Wide Web»'),
  ('dom:culture.design', 14, 2007, '2007', 'В 2007 году фирма Apple представила телефон iPhone с сенсорным экраном, задавший новые требования к промышленному и экранному дизайну.', 'obj:industrial_design', 'world:design/40 — Encyclopaedia Britannica, статья «iPhone»');
