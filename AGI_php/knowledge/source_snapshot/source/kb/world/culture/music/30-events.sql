-- Музыка: события и причины — струну укорачивают или натягивают, и звук становится выше; мажор звучит светло, а минор
-- грустно; аккорд рождает гармонию; ритм организует движение; темп растёт, и оркестр играет
-- быстрее; композитор сочиняет музыку, появляются произведение и партитура, оркестр читает партитуру и играет вместе;
-- дирижёр показывает темп; хор поёт песню, певец исполняет романс; камертон колеблется и звучит, музыкант настраивает
-- инструмент; слушатель слушает музыку. Метка строк — source = 'world:music/30'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: учебник физики, 9 класс (колебания струны и высота звука); Большая российская энциклопедия, статьи
-- «Музыка», «Лад», «Мажор», «Минор», «Аккорд», «Гармония», «Ритм», «Темп», «Дирижёр», «Партитура», «Камертон».

DELETE FROM rita_event WHERE source = 'world:music/30';
DELETE FROM rita_causal WHERE source = 'world:music/30';
DELETE FROM rita_relation WHERE source = 'world:music/30';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:gamma', 'has_part', 'obj:notes', 7, 3, 'kb', 'world:music/30', 'kb'),
  ('obj:chord', 'has_part', 'obj:notes', 3, 3, 'kb', 'world:music/30', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:music_string_shortened', 'word:кто-то', 'sg', 'укорачивать/укоротить', 'струна:acc_sg', 0, NULL, 'world:music/30'),
  ('ev:music_string_tightened', 'word:кто-то', 'sg', 'натягивать', 'струна:acc_sg', 0, NULL, 'world:music/30'),
  ('ev:music_conductor_shows_tempo', 'obj:conductor', 'sg', 'показывать/показать', 'темп:acc_sg', 0, NULL, 'world:music/30'),
  ('ev:music_orchestra_plays_together', 'obj:orchestra', 'sg', 'играть', 'вместе', 0, NULL, 'world:music/30'),
  ('ev:music_major_sounds_bright', 'obj:major', 'sg', 'звучать', 'светло', 0, 'светлый', 'world:music/30'),
  ('ev:music_minor_sounds_sad', 'obj:minor', 'sg', 'звучать', 'грустно', 0, 'грустный', 'world:music/30'),
  ('ev:music_chord_sounds_together', 'obj:chord', 'sg', 'звучать', 'вместе', 0, NULL, 'world:music/30'),
  ('ev:music_harmony_appears', 'obj:harmony', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:music/30'),
  ('ev:music_rhythm_organizes_movement', 'obj:rhythm', 'sg', 'организовывать/организовать', 'движение:acc_sg', 0, NULL, 'world:music/30'),
  ('ev:music_tempo_grows', 'obj:tempo', 'sg', 'расти/вырасти', '', 0, NULL, 'world:music/30'),
  ('ev:music_orchestra_plays_faster', 'obj:orchestra', 'sg', 'играть', 'быстрее', 0, NULL, 'world:music/30'),
  ('ev:music_composer_composes', 'obj:composer', 'sg', 'сочинять/сочинить', 'музыка:acc_sg', 0, NULL, 'world:music/30'),
  ('ev:music_work_appears', 'obj:music_work', 'sg', 'появляться/появиться', '', 0, NULL, 'world:music/30'),
  ('ev:music_score_appears', 'obj:score', 'sg', 'появляться/появиться', '', 0, NULL, 'world:music/30'),
  ('ev:music_orchestra_reads_score', 'obj:orchestra', 'sg', 'читать/прочитать', 'партитура:acc_sg', 0, NULL, 'world:music/30'),
  ('ev:music_choir_sings', 'obj:choir', 'sg', 'петь', 'песня:acc_sg', 0, NULL, 'world:music/30'),
  ('ev:music_singer_performs_romance', 'obj:singer', 'sg', 'исполнять/исполнить', 'романс:acc_sg', 0, NULL, 'world:music/30'),
  ('ev:music_romance_sounds', 'obj:romance', 'sg', 'звучать', '', 0, NULL, 'world:music/30'),
  ('ev:music_tuning_fork_sounds', 'obj:tuning_fork', 'sg', 'звучать', '', 0, NULL, 'world:music/30'),
  ('ev:music_musician_tunes_instrument', 'obj:musician', 'sg', 'настраивать/настроить', 'инструмент:acc_sg', 0, NULL, 'world:music/30'),
  ('ev:music_listener_listens', 'word:слушатель', 'sg', 'слушать', 'музыка:acc_sg', 0, NULL, 'world:music/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:music_string_shortened', 'ev:audio_frequency_grows', 1, 'world:music/30'),
  ('ev:music_string_tightened', 'ev:audio_frequency_grows', 2, 'world:music/30'),
  ('ev:music_conductor_shows_tempo', 'ev:music_orchestra_plays_together', 1, 'world:music/30'),
  ('ev:music_major_sounds_bright', 'ev:mood_improves', 1, 'world:music/30'),
  ('ev:music_major_sounds_bright', 'ev:joy_appears', 2, 'world:music/30'),
  ('ev:music_minor_sounds_sad', 'ev:sadness_appears', 1, 'world:music/30'),
  ('ev:music_chord_sounds_together', 'ev:music_harmony_appears', 1, 'world:music/30'),
  ('ev:music_rhythm_organizes_movement', 'ev:mood_improves', 2, 'world:music/30'),
  ('ev:music_tempo_grows', 'ev:music_orchestra_plays_faster', 1, 'world:music/30'),
  ('ev:music_composer_composes', 'ev:music_work_appears', 1, 'world:music/30'),
  ('ev:music_work_appears', 'ev:music_score_appears', 1, 'world:music/30'),
  ('ev:music_score_appears', 'ev:music_orchestra_reads_score', 1, 'world:music/30'),
  ('ev:music_orchestra_reads_score', 'ev:music_orchestra_plays_together', 2, 'world:music/30'),
  ('ev:music_choir_sings', 'ev:mood_improves', 3, 'world:music/30'),
  ('ev:music_singer_performs_romance', 'ev:music_romance_sounds', 1, 'world:music/30'),
  ('ev:music_romance_sounds', 'ev:mood_improves', 4, 'world:music/30'),
  ('ev:audio_fork_vibrates', 'ev:music_tuning_fork_sounds', 1, 'world:music/30'),
  ('ev:music_tuning_fork_sounds', 'ev:music_musician_tunes_instrument', 1, 'world:music/30'),
  ('ev:music_musician_tunes_instrument', 'ev:music_orchestra_plays_together', 3, 'world:music/30'),
  ('ev:music_orchestra_plays_together', 'ev:music_listener_listens', 1, 'world:music/30'),
  ('ev:music_listener_listens', 'ev:mood_improves', 5, 'world:music/30');
