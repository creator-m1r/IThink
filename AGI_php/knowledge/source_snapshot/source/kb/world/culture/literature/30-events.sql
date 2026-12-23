-- Литература: события и причины — поэт подбирает созвучные окончания и появляется рифма; читатель читает книгу,
-- представляет героев, сопереживает им и узнаёт новое; басня заканчивается моралью, и из неё появляется вывод;
-- переводчик переводит книгу, она выходит на другом языке и её читают в других странах; библиотека выдаёт книги;
-- театр ставит пьесу, комедия вызывает смех, а трагедия заканчивается гибелью героя.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:literature/30'.
-- Исполнитель дорожки «Литература», задача 3. Сведения: Большая российская энциклопедия, статьи «Рифма», «Басня»,
-- «Перевод», «Пьеса», «Комедия», «Трагедия», «Библиотека»; учебник литературы, 5–9 класс.
-- Ссылки на события других ветвей: ev:poet_writes, ev:reader_empathizes (world:culture/30);
-- ev:human_reads, ev:human_learns_new (kb:89). Язык входит в событие перевода через «на другой язык».

DELETE FROM rita_event WHERE source = 'world:literature/30';
DELETE FROM rita_causal WHERE source = 'world:literature/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:lit_poet_selects_rhymes', 'obj:poet', 'sg', 'подбирать/подобрать', 'созвучный:acc_pl окончание:acc_pl', 0, NULL, 'world:literature/30'),
  ('ev:lit_rhyme_appears', 'obj:rhyme', 'sg', 'появляться/появиться', '', 0, NULL, 'world:literature/30'),
  ('ev:lit_reader_imagines_heroes', 'word:читатель', 'sg', 'представлять/представить', 'герой:acc_pl', 0, NULL, 'world:literature/30'),
  ('ev:lit_reader_learns_new', 'word:читатель', 'sg', 'узнавать/узнать', 'новое', 0, NULL, 'world:literature/30'),
  ('ev:lit_fable_ends_moral', 'obj:fable', 'sg', 'заканчиваться/закончиться', 'мораль:ins_sg', 0, NULL, 'world:literature/30'),
  ('ev:lit_conclusion_appears', 'obj:conclusion', 'sg', 'появляться/появиться', '', 1, NULL, 'world:literature/30'),
  ('ev:lit_translator_translates_book', 'word:переводчик', 'sg', 'переводить/перевести', 'книга:acc_sg', 0, NULL, 'world:literature/30'),
  ('ev:lit_book_translated', 'obj:book', 'sg', 'переводиться/перевестись', 'на другой язык:acc_sg', 0, NULL, 'world:literature/30'),
  ('ev:lit_book_read_other_countries', 'obj:human', 'pl', 'читать/прочитать', 'книга:acc_sg в другой:prep_pl страна:prep_pl', 0, NULL, 'world:literature/30'),
  ('ev:lit_library_lends_books', 'obj:library', 'sg', 'выдавать/выдать', 'книга:acc_pl', 0, NULL, 'world:literature/30'),
  ('ev:lit_reader_takes_book', 'word:читатель', 'sg', 'получать/получить', 'книга:acc_sg в библиотека:prep_sg', 0, NULL, 'world:literature/30'),
  ('ev:lit_play_staged', 'obj:theatre', 'sg', 'ставить/поставить', 'пьеса:acc_sg на сцена:prep_sg', 0, NULL, 'world:literature/30'),
  ('ev:lit_spectator_watches_play', 'word:зритель', 'sg', 'смотреть/посмотреть', 'пьеса:acc_sg', 0, NULL, 'world:literature/30'),
  ('ev:lit_comedy_causes_laughter', 'obj:comedy', 'sg', 'вызывать/вызвать', 'смех:acc_sg', 0, NULL, 'world:literature/30'),
  ('ev:lit_spectator_laughs', 'word:зритель', 'sg', 'смеяться/засмеяться', '', 0, NULL, 'world:literature/30'),
  ('ev:lit_tragedy_ends', 'obj:tragedy', 'sg', 'заканчиваться/закончиться', 'гибель:ins_sg', 0, NULL, 'world:literature/30'),
  ('ev:lit_hero_dies', 'obj:literary_hero', 'sg', 'погибать/погибнуть', '', 0, NULL, 'world:literature/30'),
  ('ev:lit_spectator_sad', 'word:зритель', 'sg', 'грустить', '', 0, 'грустный', 'world:literature/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:poet_writes', 'ev:lit_poet_selects_rhymes', 1, 'world:literature/30'),
  ('ev:lit_poet_selects_rhymes', 'ev:lit_rhyme_appears', 2, 'world:literature/30'),
  ('ev:human_reads', 'ev:lit_reader_imagines_heroes', 3, 'world:literature/30'),
  ('ev:lit_reader_imagines_heroes', 'ev:reader_empathizes', 4, 'world:literature/30'),
  ('ev:human_reads', 'ev:lit_reader_learns_new', 5, 'world:literature/30'),
  ('ev:lit_fable_ends_moral', 'ev:lit_conclusion_appears', 6, 'world:literature/30'),
  ('ev:lit_conclusion_appears', 'ev:human_learns_new', 7, 'world:literature/30'),
  ('ev:lit_translator_translates_book', 'ev:lit_book_translated', 8, 'world:literature/30'),
  ('ev:lit_book_translated', 'ev:lit_book_read_other_countries', 9, 'world:literature/30'),
  ('ev:lit_library_lends_books', 'ev:lit_reader_takes_book', 10, 'world:literature/30'),
  ('ev:lit_reader_takes_book', 'ev:human_reads', 11, 'world:literature/30'),
  ('ev:lit_play_staged', 'ev:lit_spectator_watches_play', 12, 'world:literature/30'),
  ('ev:lit_comedy_causes_laughter', 'ev:lit_spectator_laughs', 13, 'world:literature/30'),
  ('ev:lit_tragedy_ends', 'ev:lit_hero_dies', 14, 'world:literature/30'),
  ('ev:lit_hero_dies', 'ev:lit_spectator_sad', 15, 'world:literature/30');
