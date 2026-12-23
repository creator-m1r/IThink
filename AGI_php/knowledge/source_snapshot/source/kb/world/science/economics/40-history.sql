-- Экономика: история развития экономических знаний и хозяйственных институтов.
-- Шаги идут по времени, метка строк — source = 'world:economics/40'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_history WHERE source LIKE 'world:economics/40%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.economics', 1, -630, 'конец VII века до н. э.', 'В конце VII века до н. э. в Лидии начали чеканить первые монеты из электрума — природного сплава золота и серебра.', 'obj:money', 'world:economics/40 — Большая российская энциклопедия, статья «Монета»'),
  ('dom:science.economics', 2, -500, 'V век до н. э.', 'В V веке до н. э. в древнегреческих городах агора служила местом торговли и обмена товарами.', 'obj:market', 'world:economics/40 — Encyclopaedia Britannica, статья «Agora»'),
  ('dom:science.economics', 3, 1024, '1024', 'В 1024 году в Китае при династии Сун государство начало выпускать бумажные деньги — цзяоцзы.', 'obj:money', 'world:economics/40 — Encyclopaedia Britannica, статья «Paper money»'),
  ('dom:science.economics', 4, 1407, '1407', 'В 1407 году в Генуе основали банк Сан-Джорджо, один из первых банков Италии.', 'obj:bank', 'world:economics/40 — Encyclopaedia Britannica, статья «Bank»'),
  ('dom:science.economics', 5, 1602, '1602', 'В 1602 году основали Голландскую Ост-Индскую компанию, одно из первых акционерных обществ.', 'obj:enterprise', 'world:economics/40 — Encyclopaedia Britannica, статья «Dutch East India Company»'),
  ('dom:science.economics', 6, 1661, '1661', 'В 1661 году Стокгольмский банк начал выпускать бумажные банкноты, первые в Европе.', 'obj:money', 'world:economics/40 — Encyclopaedia Britannica, статья «Banknote»'),
  ('dom:science.economics', 7, 1776, '1776', 'В 1776 году Адам Смит опубликовал книгу «Исследование о природе и причинах богатства народов», ставшую одним из оснований классической политической экономии.', 'obj:economics', 'world:economics/40 — Большая российская энциклопедия, статья «Смит Адам»'),
  ('dom:science.economics', 8, 1867, '1867', 'В 1867 году Карл Маркс опубликовал первый том книги «Капитал», посвящённой исследованию капиталистического производства.', 'obj:economics', 'world:economics/40 — Большая российская энциклопедия, статья «Капитал»'),
  ('dom:science.economics', 9, 1936, '1936', 'В 1936 году Джон Мейнард Кейнс опубликовал книгу «Общая теория занятости, процента и денег», повлиявшую на развитие макроэкономики.', 'obj:economics', 'world:economics/40 — Encyclopaedia Britannica, статья «Keynes, John Maynard»'),
  ('dom:science.economics', 10, 1944, '1944', 'В 1944 году Бреттон-Вудская конференция разработала основы послевоенной международной валютной системы.', 'obj:currency', 'world:economics/40 — Encyclopaedia Britannica, статья «Bretton Woods system»'),
  ('dom:science.economics', 11, 1994, '1994', 'В 1994 году в США прошла одна из первых покупок через интернет: компакт-диск оплатили на сайте NetMarket.', 'obj:trade', 'world:economics/40 — Encyclopaedia Britannica, статья «E-commerce»'),
  ('dom:science.economics', 12, 2007, '2007', 'В 2007 году в Кении запустили систему мобильных денег M-Pesa, позволившую переводить деньги с помощью мобильного телефона.', 'obj:money', 'world:economics/40 — Encyclopaedia Britannica, статья «M-Pesa»');
