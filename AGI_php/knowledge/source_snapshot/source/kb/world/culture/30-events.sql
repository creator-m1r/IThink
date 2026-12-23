-- Культура и искусство: события и причины — колебание струны и звук, смешение красок и новый цвет, чтение книги и
-- работа воображения, музыка и настроение, танец, пение, театр, фотография, поэзия, зодчество и скульптура.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:culture/30'.
-- Исполнитель дорожки «Культура и искусство», задача 3. Сведения: учебник физики, 9 класс (колебания и звук);
-- общие сведения о видах искусства — Большая российская энциклопедия.

DELETE FROM rita_event WHERE source = 'world:culture/30';
DELETE FROM rita_causal WHERE source = 'world:culture/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:human_plays_instrument', 'obj:human', 'sg', 'играть', 'на скрипка:prep_sg', 0, NULL, 'world:culture/30'),
  ('ev:string_vibrates', 'obj:string', 'sg', 'колебаться', '', 0, NULL, 'world:culture/30'),
  ('ev:string_sounds', 'obj:string', 'sg', 'звучать', '', 0, NULL, 'world:culture/30'),
  ('ev:artist_mixes_paints', 'word:художник', 'sg', 'смешивать/смешать', 'краска:acc_pl', 0, NULL, 'world:culture/30'),
  ('ev:new_colour_appears', 'word:цвет', 'sg', 'появляться/появиться', '', 0, NULL, 'world:culture/30'),
  ('ev:imagination_draws', 'word:воображение', 'sg', 'рисовать', 'герой:acc_pl', 0, NULL, 'world:culture/30'),
  ('ev:reader_empathizes', 'word:читатель', 'sg', 'сопереживать', 'герой:dat_pl', 0, NULL, 'world:culture/30'),
  ('ev:orchestra_plays', 'obj:orchestra', 'sg', 'играть', '', 0, NULL, 'world:culture/30'),
  ('ev:music_sounds', 'obj:music', 'sg', 'звучать', '', 0, NULL, 'world:culture/30'),
  ('ev:dance_starts', 'obj:dance', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:culture/30'),
  ('ev:human_sings', 'obj:human', 'sg', 'петь', 'песня:acc_sg', 0, NULL, 'world:culture/30'),
  ('ev:song_sounds', 'obj:song', 'sg', 'звучать', '', 0, NULL, 'world:culture/30'),
  ('ev:performance_begins', 'word:представление', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:culture/30'),
  ('ev:actor_plays', 'obj:actor', 'sg', 'играть', 'роль:acc_sg', 0, NULL, 'world:culture/30'),
  ('ev:audience_applauds', 'word:зритель', 'sg', 'аплодировать', '', 0, NULL, 'world:culture/30'),
  ('ev:photographer_shoots', 'word:фотограф', 'sg', 'фотографировать/сфотографировать', 'объект:acc_sg', 0, NULL, 'world:culture/30'),
  ('ev:image_appears', 'word:изображение', 'sg', 'появляться/появиться', '', 0, NULL, 'world:culture/30'),
  ('ev:poet_writes', 'word:поэт', 'sg', 'писать/написать', 'стихотворение:acc_sg', 0, NULL, 'world:culture/30'),
  ('ev:poem_appears', 'word:стихотворение', 'sg', 'появляться/появиться', '', 0, NULL, 'world:culture/30'),
  ('ev:builder_builds', 'word:строитель', 'sg', 'строить/построить', 'здание:acc_sg', 0, NULL, 'world:culture/30'),
  ('ev:building_appears', 'word:здание', 'sg', 'появляться/появиться', '', 0, NULL, 'world:culture/30'),
  ('ev:sculptor_carves', 'word:скульптор', 'sg', 'высекать/высечь', 'скульптура:acc_sg', 0, NULL, 'world:culture/30'),
  ('ev:sculpture_appears', 'word:скульптура', 'sg', 'появляться/появиться', '', 0, NULL, 'world:culture/30'),
  ('ev:film_shows', 'obj:film', 'sg', 'показывать/показать', 'история:acc_sg', 0, NULL, 'world:culture/30'),
  ('ev:story_captivates', 'word:история', 'sg', 'увлекать/увлечь', 'зритель:acc_pl', 0, NULL, 'world:culture/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:human_plays_instrument', 'ev:string_vibrates', 1, 'world:culture/30'),
  ('ev:string_vibrates', 'ev:string_sounds', 1, 'world:culture/30'),
  ('ev:string_sounds', 'ev:sound_spreads', 1, 'world:culture/30'),
  ('ev:artist_mixes_paints', 'ev:new_colour_appears', 1, 'world:culture/30'),
  ('ev:human_reads', 'ev:imagination_draws', 1, 'world:culture/30'),
  ('ev:imagination_draws', 'ev:reader_empathizes', 1, 'world:culture/30'),
  ('ev:orchestra_plays', 'ev:music_sounds', 1, 'world:culture/30'),
  ('ev:music_sounds', 'ev:mood_improves', 1, 'world:culture/30'),
  ('ev:music_sounds', 'ev:dance_starts', 2, 'world:culture/30'),
  ('ev:human_sings', 'ev:song_sounds', 1, 'world:culture/30'),
  ('ev:song_sounds', 'ev:mood_improves', 2, 'world:culture/30'),
  ('ev:performance_begins', 'ev:actor_plays', 1, 'world:culture/30'),
  ('ev:actor_plays', 'ev:audience_applauds', 1, 'world:culture/30'),
  ('ev:photographer_shoots', 'ev:image_appears', 1, 'world:culture/30'),
  ('ev:poet_writes', 'ev:poem_appears', 1, 'world:culture/30'),
  ('ev:builder_builds', 'ev:building_appears', 1, 'world:culture/30'),
  ('ev:sculptor_carves', 'ev:sculpture_appears', 1, 'world:culture/30'),
  ('ev:film_shows', 'ev:story_captivates', 1, 'world:culture/30');
