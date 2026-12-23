-- Текстиль и одежда: история области — шаги от ручного прядения и первых станков до нейлона и нейлоновых чулок.
-- Шаги идут по времени, n = 1, 2, … Метка строк — source = 'world:textile/40'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Понятия шёлк, ткацкий станок, швейная машина, джинсовая
-- ткань созданы в 10-concepts.sql, нейлон — в ветви материаловедения (world:materials/10). Сведения: Encyclopaedia
-- Britannica (статьи «Spinning», «Weaving», «Silk», «Spinning wheel», «William Lee», «John Kay», «Spinning jenny»,
-- «Power loom», «Jacquard loom», «Isaac Singer», «Levi Strauss», «Nylon»).

DELETE FROM rita_history WHERE source LIKE 'world:textile/40%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.textile', 1, -6000, 'VI тысячелетие до н. э.', 'К VI тысячелетию до н. э. в Передней Азии пряли волокна на ручном веретене — палочке с грузилом, на которую наматывали скрученную нить.', 'obj:spinning', 'world:textile/40 — Encyclopaedia Britannica, статья «Spinning»'),
  ('dom:technology.textile', 2, -4000, 'около 4000 года до н. э.', 'Около 4000 года до н. э. в Древнем Египте появились простейшие ткацкие станки с натянутыми нитями основы.', 'obj:loom', 'world:textile/40 — Encyclopaedia Britannica, статья «Weaving»'),
  ('dom:technology.textile', 3, -2700, 'около 2700 года до н. э.', 'Китайская традиция относит начало разведения тутового шелкопряда и получения шёлка к 2700 году до н. э.', 'obj:silk', 'world:textile/40 — Encyclopaedia Britannica, статья «Silk»'),
  ('dom:technology.textile', 4, 1000, 'к X веку', 'К X веку в Индии появилась прялка — колесо, которое ускорило прядение нити.', 'obj:spinning', 'world:textile/40 — Encyclopaedia Britannica, статья «Spinning wheel»'),
  ('dom:technology.textile', 5, 1589, '1589', 'В 1589 году английский священник Уильям Ли изобрёл вязальную машину для чулок.', 'obj:knitting', 'world:textile/40 — Encyclopaedia Britannica, статья «William Lee»'),
  ('dom:technology.textile', 6, 1733, '1733', 'В 1733 году Джон Кей запатентовал летучий челнок, который ускорил работу ткача на станке.', 'obj:loom', 'world:textile/40 — Encyclopaedia Britannica, статья «John Kay»'),
  ('dom:technology.textile', 7, 1764, '1764', 'В 1764 году Джеймс Харгривс построил прядильную машину «Дженни», которая пряла несколько нитей сразу.', 'obj:spinning', 'world:textile/40 — Encyclopaedia Britannica, статья «Spinning jenny»'),
  ('dom:technology.textile', 8, 1785, '1785', 'В 1785 году Эдмунд Картрайт запатентовал механический ткацкий станок с приводом от двигателя.', 'obj:loom', 'world:textile/40 — Encyclopaedia Britannica, статья «Power loom»'),
  ('dom:technology.textile', 9, 1804, '1804', 'В 1804 году Жозеф Мари Жаккар построил станок, в котором узор ткани задавался перфорированными картами.', 'obj:loom', 'world:textile/40 — Encyclopaedia Britannica, статья «Jacquard loom»'),
  ('dom:technology.textile', 10, 1851, '1851', 'В 1851 году Исаак Зингер усовершенствовал швейную машину и наладил её массовый выпуск.', 'obj:sewing_machine', 'world:textile/40 — Encyclopaedia Britannica, статья «Isaac Singer»'),
  ('dom:technology.textile', 11, 1873, '1873', 'В 1873 году Джейкоб Дэвис и Ливай Страусс получили патент на рабочие брюки из джинсовой ткани с металлическими заклёпками.', 'obj:denim', 'world:textile/40 — Encyclopaedia Britannica, статья «Levi Strauss»'),
  ('dom:technology.textile', 12, 1935, '1935', 'В 1935 году Уоллес Карозерс синтезировал в лаборатории компании DuPont нейлон — первое полностью синтетическое волокно.', 'obj:nylon', 'world:textile/40 — Encyclopaedia Britannica, статья «Nylon»'),
  ('dom:technology.textile', 13, 1940, '1940', 'В 1940 году в США начали продавать чулки из нейлона, и синтетические волокна вошли в повседневную одежду.', 'obj:nylon', 'world:textile/40 — Encyclopaedia Britannica, статья «Nylon»');
