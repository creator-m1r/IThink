-- История: числа древних цивилизаций — размеры и вместимость их сооружений, протяжённость дорог,
-- дата первых Олимпийских игр. Значения — точной дробью с единицей, условием и источником.
-- Метка строк — source = 'world:history/100'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Понятия древних цивилизаций уже созданы в файлах 60 и 70; пирамида — понятие математики
-- (obj:pyramid, член области истории с задачи 2). Этот файл добавляет только параметры rita_measure
-- и не повторяет чужих понятий.
-- Сведения: Encyclopaedia Britannica, статьи «Great Wall of China», «Colosseum», «Roman road»,
-- «Olympic Games», «Pyramids of Giza»; Большая российская энциклопедия, статьи «Пирамида», «Олимпийские игры».

DELETE FROM rita_measure WHERE source LIKE 'world:history/100%';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:great_wall', 'total_length', 'общая длина Великой Китайской стены', 21196, 1, 'км', 'стены, рвы и естественные преграды по обследованию 2012 года', 'kb', 'world:history/100 — Encyclopaedia Britannica, статья «Great Wall of China»'),
  ('obj:great_wall', 'max_height', 'наибольшая высота Великой Китайской стены', 78, 10, 'м', 'на отдельных участках стены эпохи Мин', 'kb', 'world:history/100 — Encyclopaedia Britannica, статья «Great Wall of China»'),
  ('obj:great_wall', 'max_width', 'наибольшая ширина Великой Китайской стены', 9, 1, 'м', 'ширина основания на отдельных участках', 'kb', 'world:history/100 — Encyclopaedia Britannica, статья «Great Wall of China»'),
  ('obj:colosseum', 'height', 'высота Колизея', 48, 1, 'м', 'высота внешней стены амфитеатра', 'kb', 'world:history/100 — Encyclopaedia Britannica, статья «Colosseum»'),
  ('obj:colosseum', 'length', 'длина Колизея', 188, 1, 'м', 'длина по большой оси', 'kb', 'world:history/100 — Encyclopaedia Britannica, статья «Colosseum»'),
  ('obj:colosseum', 'width', 'ширина Колизея', 156, 1, 'м', 'ширина по малой оси', 'kb', 'world:history/100 — Encyclopaedia Britannica, статья «Colosseum»'),
  ('obj:colosseum', 'capacity', 'вместимость Колизея', 50000, 1, 'мест', 'число зрительских мест в древности', 'kb', 'world:history/100 — Encyclopaedia Britannica, статья «Colosseum»'),
  ('obj:roman_road', 'paved_length', 'протяжённость римских дорог с каменным покрытием', 80000, 1, 'км', 'около, по оценке для всей дорожной сети', 'kb', 'world:history/100 — Encyclopaedia Britannica, статья «Roman road»'),
  ('obj:olympic_games', 'first_year', 'год первых Олимпийских игр', -776, 1, 'год', 'традиционная дата первых игр в Олимпии', 'kb', 'world:history/100 — Encyclopaedia Britannica, статья «Olympic Games»'),
  ('obj:olympic_games', 'period', 'промежуток между Олимпийскими играми', 4, 1, 'год', 'игры древности проводили раз в четыре года', 'kb', 'world:history/100 — Encyclopaedia Britannica, статья «Olympic Games»'),
  ('obj:pyramid', 'cheops_original_height', 'первоначальная высота пирамиды Хеопса', 1466, 10, 'м', 'современная высота — около 138,5 метра', 'kb', 'world:history/100 — Encyclopaedia Britannica, статья «Pyramids of Giza»'),
  ('obj:pyramid', 'cheops_base_side', 'длина стороны основания пирамиды Хеопса', 2303, 10, 'м', 'средняя длина стороны квадратного основания', 'kb', 'world:history/100 — Encyclopaedia Britannica, статья «Pyramids of Giza»'),
  ('obj:pyramid', 'cheops_volume', 'объём пирамиды Хеопса', 2583000, 1, 'м³', 'приблизительный объём каменной кладки', 'kb', 'world:history/100 — Encyclopaedia Britannica, статья «Pyramids of Giza»');
