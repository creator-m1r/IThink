-- Общество и экономика: история области — шаги от натурального обмена до электронных платежей.
-- Шаги идут по времени, n = 1, 2, …; метка строк — source = 'world:society/40'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Сведения нейтральны, без войн и политики
-- (Rita/docs/23-SAFETY.md): Большая российская энциклопедия (статьи «Бартер», «Монета», «Деньги», «Банк»);
-- Encyclopaedia Britannica (статьи «Agora», «Paper money», «Banknote», «Dutch East India Company»,
-- «Adam Smith», «Credit card», «Automated teller machine», «M-Pesa»); учебники истории и обществознания.

DELETE FROM rita_history WHERE source LIKE 'world:society/40%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:society', 1, -3000, 'III тысячелетие до н. э.', 'Задолго до появления денег люди обменивали товар на товар, и такой обмен называют натуральным.', 'obj:exchange', 'world:society/40 — Большая российская энциклопедия, статья «Бартер»'),
  ('dom:society', 2, -630, 'конец VII века до н. э.', 'В конце VII века до н. э. в Лидии начали чеканить первые монеты из электрума — природного сплава золота и серебра.', 'obj:money', 'world:society/40 — Большая российская энциклопедия, статья «Монета»'),
  ('dom:society', 3, -500, 'V век до н. э.', 'В V веке до н. э. в древнегреческих городах рыночная площадь — агора — служила местом торговли и обмена товарами.', 'obj:market', 'world:society/40 — Encyclopaedia Britannica, статья «Agora»'),
  ('dom:society', 4, 1024, '1024', 'В 1024 году в Китае при династии Сун государство начало выпускать бумажные деньги — цзяоцзы.', 'obj:money', 'world:society/40 — Encyclopaedia Britannica, статья «Paper money»'),
  ('dom:society', 5, 1407, '1407', 'В 1407 году в Генуе основан банк Сан-Джорджо, один из первых банков Италии.', 'obj:bank', 'world:society/40 — Encyclopaedia Britannica, статья «Bank»'),
  ('dom:society', 6, 1602, '1602', 'В 1602 году основана Голландская Ост-Индская компания — одно из первых акционерных обществ, выпускавших акции для привлечения капитала.', 'obj:enterprise', 'world:society/40 — Encyclopaedia Britannica, статья «Dutch East India Company»'),
  ('dom:society', 7, 1661, '1661', 'В 1661 году Стокгольмский банк начал выпускать бумажные банкноты, первые в Европе.', 'obj:money', 'world:society/40 — Encyclopaedia Britannica, статья «Banknote»'),
  ('dom:society', 8, 1776, '1776', 'В 1776 году Адам Смит опубликовал книгу «Исследование о природе и причинах богатства народов», заложившую основы экономической науки.', 'obj:economy', 'world:society/40 — Encyclopaedia Britannica, статья «Adam Smith»'),
  ('dom:society', 9, 1950, '1950', 'В 1950 году появилась первая платёжная карта Diners Club, которой можно было расплачиваться за услуги.', 'obj:money', 'world:society/40 — Encyclopaedia Britannica, статья «Credit card»'),
  ('dom:society', 10, 1967, '1967', 'В 1967 году в Лондоне установили первый банкомат, выдававший наличные по пластиковой карте.', 'obj:money', 'world:society/40 — Encyclopaedia Britannica, статья «Automated teller machine»'),
  ('dom:society', 11, 1973, '1973', 'В 1973 году создано общество SWIFT — система электронных сообщений для переводов между банками разных стран.', 'obj:money', 'world:society/40 — SWIFT, официальный сайт, раздел «Our history»'),
  ('dom:society', 12, 1994, '1994', 'В 1994 году в США прошла одна из первых покупок через интернет: покупатель оплатил компакт-диск на сайте NetMarket.', 'obj:trade', 'world:society/40 — Encyclopaedia Britannica, статья «E-commerce»'),
  ('dom:society', 13, 1998, '1998', 'В 1998 году основана платёжная компания, позже получившая название PayPal и позволявшая переводить деньги через интернет.', 'obj:money', 'world:society/40 — Encyclopaedia Britannica, статья «PayPal»'),
  ('dom:society', 14, 2007, '2007', 'В 2007 году в Кении запущена система мобильных денег M-Pesa, позволяющая переводить деньги с помощью мобильного телефона.', 'obj:money', 'world:society/40 — Encyclopaedia Britannica, статья «M-Pesa»');
