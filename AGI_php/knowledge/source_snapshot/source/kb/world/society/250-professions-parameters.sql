-- Профессии: численные параметры области и события труда пекаря — от просеивания муки до покупки хлеба.
-- Метка строк — source = 'world:society/250'. Номера 110–150 в папке заняты дорожкой «Семья и праздники»,
-- 210–240 — первыми задачами дорожки «Профессии», поэтому пятая задача пишет в свободный номер 250.
-- Новых понятий нет: все понятия профессий заведены в 210-professions.sql, 220-professions-links.sql
-- и ветвях-владельцах; здесь только параметры (rita_measure), события (rita_event) и причины (rita_causal).
-- Числа записаны точной дробью, условия — в note_ru, источник — в source.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Международная организация труда, Конвенция № 138 о минимальном возрасте для приёма на работу
-- и Международная стандартная классификация занятий ISCO-08; Федеральные государственные образовательные
-- стандарты высшего образования по специальностям «Лечебное дело» и «Ветеринария»; Международная организация
-- гражданской авиации, Приложение 1; Федеральный закон «Технический регламент о требованиях пожарной
-- безопасности», статья 76; учебник «Технология хлебопекарного производства». Нейтрально, без политики,
-- оценок государств и религий (Rita/docs/23-SAFETY.md).

DELETE FROM rita_measure WHERE source = 'world:society/250';
DELETE FROM rita_event WHERE source = 'world:society/250';
DELETE FROM rita_causal WHERE source = 'world:society/250';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:profession', 'isco_major_groups', 'число основных групп занятий в международной классификации занятий', 10, 1, 'группа', 'Международная стандартная классификация занятий делит все занятия на десять основных групп', 'kb', 'world:society/250 — Международная организация труда, Международная стандартная классификация занятий ISCO-08'),
  ('obj:profession', 'min_age_full_employment', 'наименьший возраст полной занятости', 15, 1, 'год', 'по Конвенции Международной организации труда о минимальном возрасте для приёма на работу; страны с менее развитой экономикой могут временно установить четырнадцать лет', 'kb', 'world:society/250 — Международная организация труда, Конвенция № 138 о минимальном возрасте для приёма на работу, статья 2'),
  ('obj:profession', 'min_age_hazardous_work', 'наименьший возраст работы на опасных производствах', 18, 1, 'год', 'по Конвенции Международной организации труда о минимальном возрасте для приёма на работу; к опасным работам не допускают лиц младше восемнадцати лет', 'kb', 'world:society/250 — Международная организация труда, Конвенция № 138 о минимальном возрасте для приёма на работу, статья 3'),
  ('obj:doctor', 'training_years_russia', 'срок обучения врача в России', 6, 1, 'год', 'специалитет по медицинским специальностям, например «Лечебное дело»; срок очного обучения — шесть лет', 'kb', 'world:society/250 — Федеральный государственный образовательный стандарт высшего образования, специальность «Лечебное дело»'),
  ('obj:veterinarian', 'training_years_russia', 'срок обучения ветеринарного врача в России', 5, 1, 'год', 'специалитет по специальности «Ветеринария»; срок очного обучения — пять лет', 'kb', 'world:society/250 — Федеральный государственный образовательный стандарт высшего образования, специальность «Ветеринария»'),
  ('obj:pilot', 'min_flight_hours_private', 'наименьший налёт часов для свидетельства частного пилота', 40, 1, 'ч', 'по стандартам Международной организации гражданской авиации для свидетельства частного пилота нужен налёт не менее сорока часов', 'kb', 'world:society/250 — Международная организация гражданской авиации, Приложение 1, требования к свидетельству частного пилота'),
  ('obj:firefighter', 'arrival_time_city', 'нормативное время прибытия пожарного подразделения в городе', 10, 1, 'мин', 'не более десяти минут с момента вызова в городских поселениях; в сельских поселениях норматив выше', 'kb', 'world:society/250 — Федеральный закон «Технический регламент о требованиях пожарной безопасности», статья 76');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:soc250_baker_sifts_flour', 'obj:baker', 'sg', 'просеивать/просеять', 'мука:acc_sg', 0, NULL, 'world:society/250'),
  ('ev:soc250_baker_mixes_dough', 'obj:baker', 'sg', 'замешивать/замесить', 'тесто:acc_sg', 0, NULL, 'world:society/250'),
  ('ev:soc250_baker_divides_dough', 'obj:baker', 'sg', 'разделять/разделить', 'тесто:acc_sg', 0, NULL, 'world:society/250'),
  ('ev:soc250_baker_shapes_loaf', 'obj:baker', 'sg', 'формовать/сформовать', 'заготовка:acc_sg', 0, NULL, 'world:society/250'),
  ('ev:soc250_bread_cools', 'obj:bread', 'sg', 'остывать', '', 0, 'остывший', 'world:society/250'),
  ('ev:soc250_baker_packs_bread', 'obj:baker', 'sg', 'укладывать/уложить', 'хлеб:acc_sg', 0, NULL, 'world:society/250'),
  ('ev:soc250_salesperson_puts_bread', 'obj:salesperson', 'sg', 'выкладывать/выложить', 'хлеб:acc_sg', 0, NULL, 'world:society/250'),
  ('ev:soc250_human_buys_bread', 'word:кто-то', 'sg', 'покупать/купить', 'хлеб:acc_sg', 0, NULL, 'world:society/250');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:flour_appears', 'ev:soc250_baker_sifts_flour', 1, 'world:society/250'),
  ('ev:soc250_baker_sifts_flour', 'ev:soc250_baker_mixes_dough', 1, 'world:society/250'),
  ('ev:soc250_baker_mixes_dough', 'ev:soc250_baker_divides_dough', 1, 'world:society/250'),
  ('ev:soc250_baker_divides_dough', 'ev:soc250_baker_shapes_loaf', 1, 'world:society/250'),
  ('ev:soc250_baker_shapes_loaf', 'ev:food_dough_proofs', 1, 'world:society/250'),
  ('ev:soc230_baker_bakes_bread', 'ev:soc250_bread_cools', 1, 'world:society/250'),
  ('ev:soc250_bread_cools', 'ev:soc250_baker_packs_bread', 1, 'world:society/250'),
  ('ev:soc250_baker_packs_bread', 'ev:soc250_salesperson_puts_bread', 1, 'world:society/250'),
  ('ev:soc250_salesperson_puts_bread', 'ev:soc250_human_buys_bread', 1, 'world:society/250'),
  ('ev:soc250_human_buys_bread', 'ev:human_eats', 1, 'world:society/250');
