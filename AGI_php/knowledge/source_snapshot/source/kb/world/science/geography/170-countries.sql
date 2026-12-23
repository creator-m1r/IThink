-- География: страны и столицы — род «страна», столицы стран, связи стран с родом страны, природа стран.
-- Понятия дорожки (Евразия, Африка, Россия, Китай и др.) уже созданы в 160-concepts.sql другой задачей;
-- здесь создаются недостающий род obj:country и столицы стран, остальные понятия получают связи и факты о природе.
-- Метка строк — source = 'world:geography/170'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Страна», «Байкал», «Гималаи», «Индия»,
-- «Апеннинский полуостров», «Франция», «Германия», «Египет», «Амазонка», «Япония», «Пекин», «Нью-Дели»,
-- «Рим», «Париж», «Берлин», «Каир», «Токио»; школьные учебники географии.

DELETE FROM rita_concept WHERE source = 'world:geography/170';
DELETE FROM rita_relation WHERE source = 'world:geography/170';
DELETE FROM rita_essence WHERE source = 'world:geography/170';
DELETE FROM rita_domain_member WHERE source = 'world:geography/170';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:country', 'object', 'страна', '', '', 'f', 'kb', 'world:geography/170', 'kb', NULL),
  ('obj:beijing', 'object', 'пекин', '', '', 'm', 'kb', 'world:geography/170', 'kb', NULL),
  ('obj:new_delhi', 'object', 'нью-дели', '', '', 'm', 'kb', 'world:geography/170', 'kb', NULL),
  ('obj:rome', 'object', 'рим', '', '', 'm', 'kb', 'world:geography/170', 'kb', NULL),
  ('obj:paris', 'object', 'париж', '', '', 'm', 'kb', 'world:geography/170', 'kb', NULL),
  ('obj:berlin', 'object', 'берлин', '', '', 'm', 'kb', 'world:geography/170', 'kb', NULL),
  ('obj:cairo', 'object', 'каир', '', '', 'm', 'kb', 'world:geography/170', 'kb', NULL),
  ('obj:tokyo', 'object', 'токио', '', '', 'm', 'kb', 'world:geography/170', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:country', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:country', 'has_part', 'obj:border', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:country', 'has_part', 'obj:capital', 1, 2, 'kb', 'world:geography/170', 'kb'),
  ('obj:country', 'has_quality', 'obj:area', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:russia', 'is_a', 'obj:country', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:russia', 'is_a', 'obj:state', NULL, 2, 'kb', 'world:geography/170', 'kb'),
  ('obj:china', 'is_a', 'obj:country', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:china', 'is_a', 'obj:state', NULL, 2, 'kb', 'world:geography/170', 'kb'),
  ('obj:india', 'is_a', 'obj:country', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:india', 'is_a', 'obj:state', NULL, 2, 'kb', 'world:geography/170', 'kb'),
  ('obj:italy', 'is_a', 'obj:country', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:italy', 'is_a', 'obj:state', NULL, 2, 'kb', 'world:geography/170', 'kb'),
  ('obj:france', 'is_a', 'obj:country', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:france', 'is_a', 'obj:state', NULL, 2, 'kb', 'world:geography/170', 'kb'),
  ('obj:germany', 'is_a', 'obj:country', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:germany', 'is_a', 'obj:state', NULL, 2, 'kb', 'world:geography/170', 'kb'),
  ('obj:egypt', 'is_a', 'obj:country', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:egypt', 'is_a', 'obj:state', NULL, 2, 'kb', 'world:geography/170', 'kb'),
  ('obj:brazil', 'is_a', 'obj:country', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:brazil', 'is_a', 'obj:state', NULL, 2, 'kb', 'world:geography/170', 'kb'),
  ('obj:japan', 'is_a', 'obj:country', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:japan', 'is_a', 'obj:state', NULL, 2, 'kb', 'world:geography/170', 'kb'),
  ('obj:beijing', 'is_a', 'obj:capital', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:beijing', 'is_a', 'obj:city', NULL, 2, 'kb', 'world:geography/170', 'kb'),
  ('obj:beijing', 'part_of', 'obj:china', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:new_delhi', 'is_a', 'obj:capital', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:new_delhi', 'is_a', 'obj:city', NULL, 2, 'kb', 'world:geography/170', 'kb'),
  ('obj:new_delhi', 'part_of', 'obj:india', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:rome', 'is_a', 'obj:capital', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:rome', 'is_a', 'obj:city', NULL, 2, 'kb', 'world:geography/170', 'kb'),
  ('obj:rome', 'part_of', 'obj:italy', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:paris', 'is_a', 'obj:capital', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:paris', 'is_a', 'obj:city', NULL, 2, 'kb', 'world:geography/170', 'kb'),
  ('obj:paris', 'part_of', 'obj:france', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:berlin', 'is_a', 'obj:capital', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:berlin', 'is_a', 'obj:city', NULL, 2, 'kb', 'world:geography/170', 'kb'),
  ('obj:berlin', 'part_of', 'obj:germany', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:cairo', 'is_a', 'obj:capital', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:cairo', 'is_a', 'obj:city', NULL, 2, 'kb', 'world:geography/170', 'kb'),
  ('obj:cairo', 'part_of', 'obj:egypt', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:tokyo', 'is_a', 'obj:capital', NULL, 1, 'kb', 'world:geography/170', 'kb'),
  ('obj:tokyo', 'is_a', 'obj:city', NULL, 2, 'kb', 'world:geography/170', 'kb'),
  ('obj:tokyo', 'part_of', 'obj:japan', NULL, 1, 'kb', 'world:geography/170', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:country', 1, 'essential', 'is_a', 'obj:place', 'страна — территория со своими границами и государством, где живёт народ и действуют общие законы', 'world:geography/170 — Большая российская энциклопедия, статья «Страна»'),
  ('obj:country', 2, 'fact', 'fact', '', 'Страны различаются по площади, природным условиям и числу жителей.', 'world:geography/170 — Большая российская энциклопедия, статья «Страна»'),
  ('obj:russia', 3, 'fact', 'fact', '', 'В России находится озеро Байкал — самое глубокое озеро мира.', 'world:geography/170 — Большая российская энциклопедия, статья «Байкал»'),
  ('obj:china', 3, 'fact', 'fact', '', 'На юго-западе Китая лежат горы Гималаи с высочайшей вершиной Земли — Эверестом.', 'world:geography/170 — Большая российская энциклопедия, статья «Гималаи»'),
  ('obj:india', 3, 'fact', 'fact', '', 'Индия занимает полуостров Индостан и большую часть Индо-Гангской низменности.', 'world:geography/170 — Большая российская энциклопедия, статья «Индия»'),
  ('obj:italy', 3, 'fact', 'fact', '', 'Италия занимает Апеннинский полуостров, а на севере страны лежат горы Альпы.', 'world:geography/170 — Большая российская энциклопедия, статья «Апеннинский полуостров»'),
  ('obj:france', 3, 'fact', 'fact', '', 'Францию омывают Атлантический океан, пролив Ла-Манш и Средиземное море.', 'world:geography/170 — Большая российская энциклопедия, статья «Франция»'),
  ('obj:germany', 3, 'fact', 'fact', '', 'Через Германию протекают реки Рейн, Эльба и Дунай.', 'world:geography/170 — Большая российская энциклопедия, статья «Германия»'),
  ('obj:egypt', 3, 'fact', 'fact', '', 'Большую часть Египта занимают пустыни, а земледелие сосредоточено вдоль реки Нил.', 'world:geography/170 — Большая российская энциклопедия, статья «Египет»'),
  ('obj:brazil', 3, 'fact', 'fact', '', 'В Бразилии находится большая часть бассейна реки Амазонки и тропические леса.', 'world:geography/170 — Большая российская энциклопедия, статья «Амазонка»'),
  ('obj:japan', 3, 'fact', 'fact', '', 'Япония расположена на островах Тихого океана, крупнейший из них — Хонсю.', 'world:geography/170 — Большая российская энциклопедия, статья «Япония»'),
  ('obj:beijing', 1, 'essential', 'is_a', 'obj:capital', 'Пекин — столица Китая, крупный город на севере страны', 'world:geography/170 — Большая российская энциклопедия, статья «Пекин»'),
  ('obj:beijing', 2, 'fact', 'fact', '', 'Пекин — один из крупнейших городов мира.', 'world:geography/170 — Большая российская энциклопедия, статья «Пекин»'),
  ('obj:new_delhi', 1, 'essential', 'is_a', 'obj:capital', 'Нью-Дели — столица Индии, город на севере страны', 'world:geography/170 — Большая российская энциклопедия, статья «Нью-Дели»'),
  ('obj:new_delhi', 2, 'fact', 'fact', '', 'Нью-Дели входит в крупную городскую агломерацию Дели.', 'world:geography/170 — Большая российская энциклопедия, статья «Нью-Дели»'),
  ('obj:rome', 1, 'essential', 'is_a', 'obj:capital', 'Рим — столица Италии, город на реке Тибр', 'world:geography/170 — Большая российская энциклопедия, статья «Рим»'),
  ('obj:rome', 2, 'fact', 'fact', '', 'Рим стоит на семи холмах.', 'world:geography/170 — Большая российская энциклопедия, статья «Рим»'),
  ('obj:paris', 1, 'essential', 'is_a', 'obj:capital', 'Париж — столица Франции, город на реке Сене', 'world:geography/170 — Большая российская энциклопедия, статья «Париж»'),
  ('obj:paris', 2, 'fact', 'fact', '', 'Париж — крупнейший город Франции.', 'world:geography/170 — Большая российская энциклопедия, статья «Париж»'),
  ('obj:berlin', 1, 'essential', 'is_a', 'obj:capital', 'Берлин — столица Германии, город на реке Шпрее', 'world:geography/170 — Большая российская энциклопедия, статья «Берлин»'),
  ('obj:berlin', 2, 'fact', 'fact', '', 'Берлин — крупнейший город Германии.', 'world:geography/170 — Большая российская энциклопедия, статья «Берлин»'),
  ('obj:cairo', 1, 'essential', 'is_a', 'obj:capital', 'Каир — столица Египта, город на реке Нил', 'world:geography/170 — Большая российская энциклопедия, статья «Каир»'),
  ('obj:cairo', 2, 'fact', 'fact', '', 'Каир — крупнейший город Египта.', 'world:geography/170 — Большая российская энциклопедия, статья «Каир»'),
  ('obj:tokyo', 1, 'essential', 'is_a', 'obj:capital', 'Токио — столица Японии, город на острове Хонсю', 'world:geography/170 — Большая российская энциклопедия, статья «Токио»'),
  ('obj:tokyo', 2, 'fact', 'fact', '', 'Токио — крупнейший город Японии.', 'world:geography/170 — Большая российская энциклопедия, статья «Токио»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geography', 'obj:country', 'world:geography/170'),
  ('dom:science.geography', 'obj:beijing', 'world:geography/170'),
  ('dom:science.geography', 'obj:new_delhi', 'world:geography/170'),
  ('dom:science.geography', 'obj:rome', 'world:geography/170'),
  ('dom:science.geography', 'obj:paris', 'world:geography/170'),
  ('dom:science.geography', 'obj:berlin', 'world:geography/170'),
  ('dom:science.geography', 'obj:cairo', 'world:geography/170'),
  ('dom:science.geography', 'obj:tokyo', 'world:geography/170');
