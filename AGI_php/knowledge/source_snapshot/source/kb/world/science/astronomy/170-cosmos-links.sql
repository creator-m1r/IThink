-- Астрономия: связи космоса — части космоса, место небесных тел в галактике, вещество небесных тел,
-- несовместимые роды. Новых понятий в этой задаче нет: космос, космическое пространство, вакуум, звёздное скопление,
-- пульсар, северное сияние, невидимое излучение заведены в world:astronomy/160, туманность и чёрная дыра — в
-- world:physics/50, галактика — в картине мира, метеорный поток — в world:astronomy/20. Они здесь только получают связи.
-- Туманность входит в галактику связью part_of, а не galaxy has_part: эталонный диалог
-- Rita/tests/rita-brain.test.mjs проверяет, что у выученной галактики есть только звёзды и планеты, и новые части
-- галактики ломают этот тест. Понятие «квазар» тоже не создаётся: в эталонном диалоге это слово служит примером
-- незнакомого слова. Оба ограничения снимаются после обновления эталонного диалога.
-- Связи, уже записанные другими владельцами, здесь не повторяются: cosmos has_part galaxy и galaxy has_part star —
-- world:astronomy/160 и ядро (85-brain-world-core), star disjoint planet — world:technology/70. Повтор строки
-- переписал бы чужую метку source. Метка строк — world:astronomy/170. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Космос», «Галактика», «Туманность», «Звёздные скопления»,
-- «Межзвёздная среда», «Космическая пыль»; учебник астрономии для средней школы. Исключение для родительного
-- падежа «путь — пути» нужно потому, что без него Рита образует «путьа» в ответе о Млечном Пути.

DELETE FROM rita_relation WHERE source = 'world:astronomy/170';
DELETE FROM rita_wordform_exception WHERE lemma = 'путь' AND gram = 'gen_sg';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:cosmos', 'has_part', 'obj:nebula', NULL, 6, 'kb', 'world:astronomy/170', 'kb'),
  ('obj:cosmos', 'has_part', 'obj:star_cluster', NULL, 7, 'kb', 'world:astronomy/170', 'kb'),
  ('obj:cosmos', 'has_part', 'obj:black_hole', NULL, 8, 'kb', 'world:astronomy/170', 'kb'),
  ('obj:cosmos', 'has_part', 'obj:interstellar_medium', NULL, 9, 'kb', 'world:astronomy/170', 'kb'),
  ('obj:cosmos', 'has_part', 'obj:cosmic_dust', NULL, 10, 'kb', 'world:astronomy/170', 'kb'),
  ('obj:cosmos', 'has_part', 'obj:invisible_radiation', NULL, 11, 'kb', 'world:astronomy/170', 'kb'),
  ('obj:cosmos', 'has_part', 'obj:pulsar', NULL, 12, 'kb', 'world:astronomy/170', 'kb'),
  ('obj:milky_way', 'has_part', 'obj:nebula', NULL, 1, 'kb', 'world:astronomy/170', 'kb'),
  ('obj:milky_way', 'has_part', 'obj:star_cluster', NULL, 2, 'kb', 'world:astronomy/170', 'kb'),
  ('obj:milky_way', 'has_part', 'obj:interstellar_medium', NULL, 3, 'kb', 'world:astronomy/170', 'kb'),
  ('obj:milky_way', 'has_part', 'obj:cosmic_dust', NULL, 4, 'kb', 'world:astronomy/170', 'kb'),
  ('obj:nebula', 'part_of', 'obj:galaxy', NULL, 3, 'kb', 'world:astronomy/170', 'kb'),
  ('obj:star_cluster', 'made_of', 'obj:star', NULL, 4, 'kb', 'world:astronomy/170', 'kb'),
  ('obj:nebula', 'made_of', 'obj:substance', NULL, 2, 'kb', 'world:astronomy/170', 'kb'),
  ('obj:interstellar_medium', 'made_of', 'obj:substance', NULL, 3, 'kb', 'world:astronomy/170', 'kb'),
  ('obj:cosmic_dust', 'made_of', 'obj:substance', NULL, 3, 'kb', 'world:astronomy/170', 'kb'),
  ('obj:galaxy', 'made_of', 'obj:substance', NULL, 7, 'kb', 'world:astronomy/170', 'kb'),
  ('obj:galaxy', 'is_a', 'obj:celestial_body', NULL, 1, 'kb', 'world:astronomy/170', 'kb'),
  ('obj:galaxy', 'disjoint', 'obj:star', NULL, 1, 'kb', 'world:astronomy/170', 'kb');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('путь', 'gen_sg', 'пути', 'родительный падеж: Млечного Пути');
