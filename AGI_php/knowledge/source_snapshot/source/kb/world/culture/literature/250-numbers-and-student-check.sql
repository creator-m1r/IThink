-- Литература: дополнительные числовые параметры произведений и связи литературных приёмов с чтением и письмом.
-- Новых понятий нет: используются понятия литературы из предыдущих задач.
-- Метка строк — source = 'world:literature/250'.
-- Сведения: Большая российская энциклопедия, статьи «Евгений Онегин», «Война и мир»,
-- «Преступление и наказание», «Анна Каренина», «Отцы и дети», «Мастер и Маргарита»,
-- «Фауст», «Божественная комедия», «Крылов, Иван Андреевич».

DELETE FROM rita_relation WHERE source = 'world:literature/250';
DELETE FROM rita_measure WHERE source = 'world:literature/250';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:literary_meter', 'used_for', 'act:write', NULL, 1, 'kb', 'world:literature/250', 'kb'),
  ('obj:literary_rhythm', 'used_for', 'act:write', NULL, 1, 'kb', 'world:literature/250', 'kb'),
  ('obj:literary_symbol', 'used_for', 'act:read', NULL, 1, 'kb', 'world:literature/250', 'kb'),
  ('obj:literary_hyperbole', 'used_for', 'act:write', NULL, 1, 'kb', 'world:literature/250', 'kb'),
  ('obj:literary_irony', 'used_for', 'act:read', NULL, 1, 'kb', 'world:literature/250', 'kb'),
  ('obj:literary_oxymoron', 'used_for', 'act:write', NULL, 1, 'kb', 'world:literature/250', 'kb'),
  ('obj:literary_alliteration', 'used_for', 'act:read', NULL, 1, 'kb', 'world:literature/250', 'kb'),
  ('obj:literary_assonance', 'used_for', 'act:read', NULL, 1, 'kb', 'world:literature/250', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:novel', 'onegin_stanza_count', 'число строф в романе «Евгений Онегин»', 389, 1, 'строфа', 'основной текст романа включает триста восемьдесят девять онегинских строф', 'kb', 'world:literature/250 — Большая российская энциклопедия, статья «Евгений Онегин»'),
  ('obj:novel', 'onegin_verse_count', 'число стихов в романе «Евгений Онегин»', 5445, 1, 'стих', 'основной текст романа насчитывает пять тысяч четыреста сорок пять стихов', 'kb', 'world:literature/250 — Большая российская энциклопедия, статья «Евгений Онегин»'),
  ('obj:novel', 'crime_punishment_part_count', 'число частей в романе «Преступление и наказание»', 6, 1, 'часть', 'роман состоит из шести частей и эпилога', 'kb', 'world:literature/250 — Большая российская энциклопедия, статья «Преступление и наказание»'),
  ('obj:novel', 'anna_karenina_part_count', 'число частей в романе «Анна Каренина»', 8, 1, 'часть', 'роман состоит из восьми частей', 'kb', 'world:literature/250 — Большая российская энциклопедия, статья «Анна Каренина»'),
  ('obj:novel', 'fathers_and_sons_chapter_count', 'число глав в романе «Отцы и дети»', 28, 1, 'глава', 'роман состоит из двадцати восьми глав', 'kb', 'world:literature/250 — Большая российская энциклопедия, статья «Отцы и дети»'),
  ('obj:novel', 'master_margarita_chapter_count', 'число глав в романе «Мастер и Маргарита»', 32, 1, 'глава', 'основной текст романа состоит из тридцати двух глав и эпилога', 'kb', 'world:literature/250 — Большая российская энциклопедия, статья «Мастер и Маргарита»'),
  ('obj:poem', 'faust_part_count', 'число частей трагедии «Фауст»', 2, 1, 'часть', 'трагедия состоит из двух частей', 'kb', 'world:literature/250 — Большая российская энциклопедия, статья «Гёте, Иоганн Вольфганг»'),
  ('obj:poem', 'divine_comedy_canticle_count', 'число кантик в «Божественной комедии»', 3, 1, 'кантика', 'поэма состоит из трёх кантик: «Ад», «Чистилище» и «Рай»', 'kb', 'world:literature/250 — Большая российская энциклопедия, статья «Божественная комедия»'),
  ('obj:poem', 'inferno_canto_count', 'число песен в «Аде» Данте', 34, 1, 'песня', 'первая кантика «Божественной комедии» состоит из тридцати четырёх песен', 'kb', 'world:literature/250 — Большая российская энциклопедия, статья «Божественная комедия»'),
  ('obj:poem', 'purgatorio_canto_count', 'число песен в «Чистилище» Данте', 33, 1, 'песня', 'вторая кантика «Божественной комедии» состоит из тридцати трёх песен', 'kb', 'world:literature/250 — Большая российская энциклопедия, статья «Божественная комедия»'),
  ('obj:poem', 'paradiso_canto_count', 'число песен в «Рае» Данте', 33, 1, 'песня', 'третья кантика «Божественной комедии» состоит из тридцати трёх песен', 'kb', 'world:literature/250 — Большая российская энциклопедия, статья «Божественная комедия»'),
  ('obj:fable', 'krylov_first_collection_year', 'год первого сборника басен Ивана Крылова', 1809, 1, 'год', 'первый сборник басен Ивана Крылова вышел в тысяча восемьсот девятом году', 'kb', 'world:literature/250 — Большая российская энциклопедия, статья «Крылов, Иван Андреевич»');
