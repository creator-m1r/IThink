-- Анатомия и физиология: поздняя история области — от первого изображения тела методом ядерного магнитного
-- резонанса до полной последовательности генома человека. Шаги продолжают нумерацию файла 40-history.sql
-- (n = 14…22) и идут по времени, не убывая. Справочно (Rita/docs/23-SAFETY.md), без назначений. Метка строк —
-- source = 'world:anatomy/140'; договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Источники: Nobel Prize,
-- официальная страница премии по физиологии или медицине 1979 года; Encyclopaedia Britannica, статьи «Raymond
-- Damadian», «Human Genome Project»; U.S. National Library of Medicine, Visible Human Project; National Human
-- Genome Research Institute, «The Human Genome Project»; NIH, Human Connectome Project; Human Cell Atlas
-- consortium, описание проекта; журнал Science, статья «The complete sequence of a human genome», 2022.

DELETE FROM rita_history WHERE source LIKE 'world:anatomy/140%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.medicine.anatomy', 14, 1977, '1977', 'В 1977 году Реймонд Дамадьян получил первое изображение тела человека методом ядерного магнитного резонанса.', 'obj:anatomy', 'world:anatomy/140 — Encyclopaedia Britannica, статья «Raymond Damadian»'),
  ('dom:science.medicine.anatomy', 15, 1979, '1979', 'В 1979 году Нобелевскую премию по физиологии или медицине присудили Аллану Кормаку и Годфри Хаунсфилду за разработку компьютерной томографии.', 'obj:anatomy', 'world:anatomy/140 — Nobel Prize, официальная страница премии по физиологии или медицине 1979 года'),
  ('dom:science.medicine.anatomy', 16, 1990, '1990', 'В 1990 году начался международный проект «Геном человека», целью которого было определить последовательность нуклеотидов в геноме человека.', 'obj:gene', 'world:anatomy/140 — Encyclopaedia Britannica, статья «Human Genome Project»'),
  ('dom:science.medicine.anatomy', 17, 1994, '1994', 'В 1994 году Национальная медицинская библиотека США опубликовала первый набор послойных снимков тела человека в проекте «Видимый человек».', 'obj:anatomy', 'world:anatomy/140 — U.S. National Library of Medicine, Visible Human Project'),
  ('dom:science.medicine.anatomy', 18, 2001, '2001', 'В 2001 году были опубликованы первые варианты последовательности генома человека, полученные международным консорциумом и частной компанией.', 'obj:gene', 'world:anatomy/140 — Encyclopaedia Britannica, статья «Human Genome Project»'),
  ('dom:science.medicine.anatomy', 19, 2003, '2003', 'В 2003 году проект «Геном человека» был завершён, и последовательность генома человека была определена почти полностью.', 'obj:gene', 'world:anatomy/140 — National Human Genome Research Institute, «The Human Genome Project»'),
  ('dom:science.medicine.anatomy', 20, 2010, '2010', 'В 2010 году в США начался проект «Коннектом человека», участники которого изучали связи между участками головного мозга.', 'obj:brain', 'world:anatomy/140 — NIH, Human Connectome Project'),
  ('dom:science.medicine.anatomy', 21, 2016, '2016', 'В 2016 году был запущен проект «Атлас клеток человека», в котором учёные составляют карту типов клеток человеческого организма.', 'obj:cell', 'world:anatomy/140 — Human Cell Atlas consortium, описание проекта'),
  ('dom:science.medicine.anatomy', 22, 2022, '2022', 'В 2022 году международный консорциум T2T опубликовал полную последовательность генома человека, включая ранее недоступные участки.', 'obj:dna', 'world:anatomy/140 — журнал Science, статья «The complete sequence of a human genome», 2022');
