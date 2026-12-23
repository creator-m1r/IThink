-- Человек, семья и праздники: связи и факты области — родство, возрасты жизни, праздники и традиции.
-- Метка строк — source = 'world:society/120'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Понятия заведены в 110-family-and-holidays.sql (одно понятие — один владелец), здесь только связи,
-- факты и членство. Историю, события и числа ведут следующие задачи дорожки.
-- Сведения: Большая российская энциклопедия (статьи «Родство», «Семья», «Брак», «Праздник», «Обычай»,
-- «Традиция»); толковые словари русского языка; обществознание, 6–8 класс. Нейтрально, без религии и политики
-- (Rita/docs/23-SAFETY.md).

DELETE FROM rita_relation WHERE source = 'world:society/120';
DELETE FROM rita_essence WHERE source = 'world:society/120';
DELETE FROM rita_domain_member WHERE source = 'world:society/120';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  -- Возраст и его периоды: возраст считают годами, а периоды жизни не пересекаются.
  ('obj:age', 'measured_in', 'obj:year', NULL, 1, 'kb', 'world:society/120', 'kb'),
  ('obj:childhood', 'disjoint', 'obj:youth', NULL, 1, 'kb', 'world:society/120', 'kb'),
  ('obj:childhood', 'disjoint', 'obj:maturity', NULL, 2, 'kb', 'world:society/120', 'kb'),
  ('obj:childhood', 'disjoint', 'obj:old_age', NULL, 3, 'kb', 'world:society/120', 'kb'),
  ('obj:youth', 'disjoint', 'obj:maturity', NULL, 4, 'kb', 'world:society/120', 'kb'),
  ('obj:youth', 'disjoint', 'obj:old_age', NULL, 5, 'kb', 'world:society/120', 'kb'),
  ('obj:maturity', 'disjoint', 'obj:old_age', NULL, 6, 'kb', 'world:society/120', 'kb'),
  -- Праздники: у праздника есть традиции, а семейные события связаны с родственниками.
  ('obj:holiday', 'has_part', 'obj:tradition', NULL, 1, 'kb', 'world:society/120', 'kb'),
  ('obj:birthday', 'has_part', 'obj:tradition', NULL, 1, 'kb', 'world:society/120', 'kb'),
  ('obj:new_year', 'has_part', 'obj:tradition', NULL, 1, 'kb', 'world:society/120', 'kb'),
  ('obj:wedding', 'has_part', 'obj:tradition', NULL, 1, 'kb', 'world:society/120', 'kb'),
  ('obj:wedding', 'has_part', 'obj:gift', NULL, 2, 'kb', 'world:society/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:relative', 3, 'fact', 'fact', '', 'Родство по крови называют кровным, а родство по браку — свойством.', 'world:society/120'),
  ('obj:relative', 4, 'fact', 'fact', '', 'Степень родства считают по числу поколений между родственниками.', 'world:society/120'),
  ('obj:grandmother', 3, 'fact', 'fact', '', 'Бабушками и дедушками становятся, когда у их детей появляются свои дети.', 'world:society/120'),
  ('obj:grandfather', 2, 'fact', 'fact', '', 'Бабушка и дедушка бывают по отцовской и по материнской линии.', 'world:society/120'),
  ('obj:son', 3, 'fact', 'fact', '', 'Сын — ребёнок мужского пола; когда он вырастает, он сам может стать отцом.', 'world:society/120'),
  ('obj:daughter', 2, 'fact', 'fact', '', 'Дочь — ребёнок женского пола; когда она вырастает, она сама может стать матерью.', 'world:society/120'),
  ('obj:brother', 3, 'fact', 'fact', '', 'Родные братья и сёстры имеют общих родителей.', 'world:society/120'),
  ('obj:sister', 2, 'fact', 'fact', '', 'Сёстры и братья могут быть старшими или младшими друг другу.', 'world:society/120'),
  ('obj:grandson', 2, 'fact', 'fact', '', 'Внуки могут жить вместе с бабушкой и дедушкой или отдельно от них.', 'world:society/120'),
  ('obj:granddaughter', 2, 'fact', 'fact', '', 'Внуки — дети сына или дочери по отношению к бабушке и дедушке.', 'world:society/120'),
  ('obj:cousin_brother', 2, 'fact', 'fact', '', 'Двоюродные братья и сёстры — дети родных братьев и сестёр.', 'world:society/120'),
  ('obj:cousin_sister', 2, 'fact', 'fact', '', 'У двоюродных брата и сестры есть общий дедушка или общая бабушка.', 'world:society/120'),
  ('obj:custom', 3, 'fact', 'fact', '', 'Обычаи касаются праздников, еды, одежды, приветствий и поведения в гостях.', 'world:society/120'),
  ('obj:tradition', 3, 'fact', 'fact', '', 'Традиции бывают семейными, народными и профессиональными.', 'world:society/120'),
  ('obj:age', 3, 'fact', 'fact', '', 'Возраст человека обычно считают в полных годах.', 'world:society/120'),
  ('obj:age', 4, 'fact', 'fact', '', 'До года возраст ребёнка часто называют в месяцах.', 'world:society/120'),
  ('obj:childhood', 3, 'fact', 'fact', '', 'Детство начинается с рождения и продолжается до юности.', 'world:society/120'),
  ('obj:childhood', 4, 'fact', 'fact', '', 'В детстве человек учится ходить, говорить и общаться с другими людьми.', 'world:society/120'),
  ('obj:youth', 3, 'fact', 'fact', '', 'Юность наступает после детства и предшествует зрелости.', 'world:society/120'),
  ('obj:youth', 4, 'fact', 'fact', '', 'Границы юности у разных народов и в разные эпохи определяют по-разному.', 'world:society/120'),
  ('obj:maturity', 3, 'fact', 'fact', '', 'Границы зрелости в разных странах и культурах определяют по-разному.', 'world:society/120'),
  ('obj:maturity', 4, 'fact', 'fact', '', 'В зрелости человек набирает опыт и передаёт его младшим.', 'world:society/120'),
  ('obj:old_age', 3, 'fact', 'fact', '', 'Старость наступает после зрелости.', 'world:society/120'),
  ('obj:old_age', 4, 'fact', 'fact', '', 'Начало старости и её продолжительность у разных людей различны.', 'world:society/120'),
  ('obj:holiday', 3, 'fact', 'fact', '', 'Праздник часто сопровождается встречей гостей, поздравлениями и подарками.', 'world:society/120'),
  ('obj:holiday', 4, 'fact', 'fact', '', 'Праздники бывают международными, государственными, народными, семейными и личными.', 'world:society/120'),
  ('obj:birthday', 3, 'fact', 'fact', '', 'На день рождения принято поздравлять именинника и дарить подарки.', 'world:society/120'),
  ('obj:birthday', 4, 'fact', 'fact', '', 'В день рождения возраст человека увеличивается на один год.', 'world:society/120'),
  ('obj:new_year', 3, 'fact', 'fact', '', 'К Новому году украшают дом и наряжают ёлку.', 'world:society/120'),
  ('obj:new_year', 4, 'fact', 'fact', '', 'Новый год отмечают по календарю; в разных странах его дата может отличаться.', 'world:society/120'),
  ('obj:wedding', 3, 'fact', 'fact', '', 'На свадьбу приглашают родственников и друзей, а молодожёнам дарят подарки.', 'world:society/120'),
  ('obj:wedding', 4, 'fact', 'fact', '', 'Свадебные обычаи у разных народов разные.', 'world:society/120'),
  ('obj:gift', 3, 'fact', 'fact', '', 'Подарки дарят на дни рождения, свадьбы и другие праздники.', 'world:society/120'),
  ('obj:gift', 4, 'fact', 'fact', '', 'Подарок может быть вещью или предметом, сделанным своими руками.', 'world:society/120');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society', 'obj:mother', 'world:society/120'),
  ('dom:society', 'obj:father', 'world:society/120'),
  ('dom:society', 'obj:child', 'world:society/120');
