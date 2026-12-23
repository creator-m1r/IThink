-- Материаловедение: история области — шаги от обжига глины до получения графена. Шаги идут по времени, n = 1, 2, …
-- Метка строк — source = 'world:materials/40'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Керамика», «Стекло», «Бронза», «Железо», «Бетон», «Цемент»,
-- «Сталь», «Алюминий», «Нержавеющая сталь», «Нейлон», «Углеродные волокна», «Графен»; Encyclopaedia Britannica,
-- статьи «Pottery», «Glass», «Bronze Age», «Iron Age», «Pantheon», «Portland cement», «Bessemer process»,
-- «Hall-Héroult process», «Stainless steel», «Bakelite», «Nylon», «Carbon fiber», «Graphene», «Vulcanization»;
-- Нобелевская премия
-- по физике 2010 года (графен).

DELETE FROM rita_history WHERE source LIKE 'world:materials/40%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.materials', 1, -20000, 'около XX тысячелетия до н. э.', 'Около двадцатого тысячелетия до нашей эры люди начали обжигать глину и делать керамическую посуду.', 'obj:ceramic', 'world:materials/40 — Encyclopaedia Britannica, статья «Pottery»'),
  ('dom:technology.materials', 2, -3500, 'IV тысячелетие до н. э.', 'В четвёртом тысячелетии до нашей эры в Месопотамии появились изделия из стекла.', 'obj:glass', 'world:materials/40 — Encyclopaedia Britannica, статья «Glass»'),
  ('dom:technology.materials', 3, -3300, 'IV тысячелетие до н. э.', 'В четвёртом тысячелетии до нашей эры на Ближнем Востоке начали выплавлять бронзу — сплав меди с оловом.', 'obj:bronze', 'world:materials/40 — Encyclopaedia Britannica, статья «Bronze Age»'),
  ('dom:technology.materials', 4, -1200, 'около 1200 года до н. э.', 'Около 1200 года до нашей эры начался железный век, и железные орудия постепенно вытеснили бронзовые.', 'obj:iron', 'world:materials/40 — Encyclopaedia Britannica, статья «Iron Age»'),
  ('dom:technology.materials', 5, 126, '126', 'В 126 году в Риме завершили строительство Пантеона с бетонным куполом, который сохранился до наших дней.', 'obj:concrete', 'world:materials/40 — Encyclopaedia Britannica, статья «Pantheon»'),
  ('dom:technology.materials', 6, 1824, '1824', 'В 1824 году Джозеф Аспдин запатентовал портландцемент — вяжущее вещество для бетона.', NULL, 'world:materials/40 — Encyclopaedia Britannica, статья «Portland cement»'),
  ('dom:technology.materials', 7, 1839, '1839', 'В 1839 году Чарльз Гудьир разработал способ вулканизации каучука, после которой получают более прочную резину.', 'obj:rubber', 'world:materials/40 — Encyclopaedia Britannica, статья «Vulcanization»'),
  ('dom:technology.materials', 8, 1856, '1856', 'В 1856 году Генри Бессемер предложил продувать жидкий чугун воздухом и получать сталь.', 'obj:steel', 'world:materials/40 — Encyclopaedia Britannica, статья «Bessemer process»'),
  ('dom:technology.materials', 9, 1886, '1886', 'В 1886 году Чарльз Мартин Холл и Поль Эру независимо разработали электролитический способ получения алюминия, который сделал металл дешёвым.', 'obj:aluminium', 'world:materials/40 — Encyclopaedia Britannica, статья «Hall-Héroult process»'),
  ('dom:technology.materials', 10, 1907, '1907', 'В 1907 году Лео Бакеланд получил бакелит — первую промышленную синтетическую пластмассу.', 'obj:plastic', 'world:materials/40 — Encyclopaedia Britannica, статья «Bakelite»'),
  ('dom:technology.materials', 11, 1913, '1913', 'В 1913 году Гарри Брирли получил нержавеющую сталь с высоким содержанием хрома.', 'obj:stainless_steel', 'world:materials/40 — Encyclopaedia Britannica, статья «Stainless steel»'),
  ('dom:technology.materials', 12, 1935, '1935', 'В 1935 году Уоллес Карозерс синтезировал нейлон в лаборатории компании DuPont.', 'obj:nylon', 'world:materials/40 — Encyclopaedia Britannica, статья «Nylon»'),
  ('dom:technology.materials', 13, 1958, '1958', 'В 1958 году Роджер Бэкон получил первые высокопрочные углеродные волокна.', 'obj:carbon_fiber', 'world:materials/40 — Encyclopaedia Britannica, статья «Carbon fiber»'),
  ('dom:technology.materials', 14, 2004, '2004', 'В 2004 году Андрей Гейм и Константин Новосёлов выделили устойчивые образцы графена — слоя углерода толщиной в один атом.', NULL, 'world:materials/40 — Нобелевская премия по физике 2010 года, пресс-релиз о графене');
