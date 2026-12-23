-- Музыка: связи строения произведения и причинная цепочка подготовки,
-- исполнения и записи музыки. Понятия принадлежат предыдущим задачам.
-- Метка строк — source = 'world:music/330'.
-- Источники сведений: Большая российская энциклопедия, статьи «Музыкальная форма»,
-- «Репетиция», «Исполнение музыкальное», «Звукозапись», «Контрапункт» и «Метроном».

DELETE FROM rita_relation WHERE source = 'world:music/330';
DELETE FROM rita_event WHERE source = 'world:music/330';
DELETE FROM rita_causal WHERE source = 'world:music/330';
DELETE FROM rita_domain_member WHERE source = 'world:music/330';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:music_work', 'has_part', 'obj:musical_form', NULL, 5, 'kb', 'world:music/330', 'kb'),
  ('obj:music_work', 'has_part', 'obj:tonality', NULL, 6, 'kb', 'world:music/330', 'kb'),
  ('obj:music_work', 'has_part', 'obj:rhythm', NULL, 7, 'kb', 'world:music/330', 'kb'),
  ('obj:music_work', 'has_part', 'obj:harmony', NULL, 8, 'kb', 'world:music/330', 'kb'),
  ('obj:music_work', 'has_part', 'obj:dynamics', NULL, 9, 'kb', 'world:music/330', 'kb'),
  ('obj:music_work', 'has_part', 'obj:musical_texture', NULL, 10, 'kb', 'world:music/330', 'kb'),
  ('obj:music_work', 'has_part', 'obj:musical_motif', NULL, 11, 'kb', 'world:music/330', 'kb'),
  ('obj:song', 'has_part', 'obj:verse', NULL, 2, 'kb', 'world:music/330', 'kb'),
  ('obj:song', 'has_part', 'obj:refrain', NULL, 3, 'kb', 'world:music/330', 'kb'),
  ('obj:musical_phrase', 'has_part', 'obj:musical_motif', NULL, 2, 'kb', 'world:music/330', 'kb'),
  ('obj:musical_phrase', 'has_part', 'obj:cadence', NULL, 3, 'kb', 'world:music/330', 'kb'),
  ('obj:musical_performance', 'has_part', 'obj:musical_texture', NULL, 2, 'kb', 'world:music/330', 'kb'),
  ('obj:musical_performance', 'has_part', 'obj:dynamics', NULL, 3, 'kb', 'world:music/330', 'kb'),
  ('obj:musical_performance', 'has_part', 'obj:tempo', NULL, 4, 'kb', 'world:music/330', 'kb'),
  ('obj:musical_performance', 'used_for', 'act:see', NULL, 2, 'kb', 'world:music/330', 'kb'),
  ('obj:rehearsal', 'used_for', 'act:play_music', NULL, 2, 'kb', 'world:music/330', 'kb'),
  ('obj:music_recording', 'has_part', 'obj:musical_performance', NULL, 2, 'kb', 'world:music/330', 'kb'),
  ('obj:counterpoint', 'has_part', 'obj:musical_phrase', NULL, 2, 'kb', 'world:music/330', 'kb'),
  ('obj:modulation', 'part_of', 'obj:musical_form', NULL, 2, 'kb', 'world:music/330', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:music330_rehearsal_begins', 'obj:rehearsal', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:music/330'),
  ('ev:music330_metronome_sets_tempo', 'obj:metronome', 'sg', 'задавать/задать', 'темп:acc_sg', 0, NULL, 'world:music/330'),
  ('ev:music330_musicians_rehearse', 'obj:musician', 'pl', 'исполнять/исполнить', 'произведение:acc_sg', 0, NULL, 'world:music/330'),
  ('ev:music330_phrase_reaches_cadence', 'obj:musical_phrase', 'sg', 'завершаться/завершиться', 'каденция:ins_sg', 0, NULL, 'world:music/330'),
  ('ev:music330_theme_changes_tonality', 'obj:music_theme', 'sg', 'изменяться/измениться', 'в тональность:acc_sg', 0, NULL, 'world:music/330'),
  ('ev:music330_motif_repeats', 'obj:musical_motif', 'sg', 'повторяться/повториться', '', 0, NULL, 'world:music/330'),
  ('ev:music330_performance_recorded', 'obj:musical_performance', 'sg', 'записываться/записаться', '', 0, NULL, 'world:music/330'),
  ('ev:music330_studio_preserves_recording', 'obj:music_studio', 'sg', 'сохранять/сохранить', 'запись:acc_sg', 0, NULL, 'world:music/330'),
  ('ev:music330_recording_reproduced', 'obj:music_recording', 'sg', 'воспроизводиться/воспроизвестись', '', 0, NULL, 'world:music/330'),
  ('ev:music330_listener_hears_music', 'word:слушатель', 'sg', 'слышать/услышать', 'музыка:acc_sg', 0, NULL, 'world:music/330');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:music330_rehearsal_begins', 'ev:music330_metronome_sets_tempo', 1, 'world:music/330'),
  ('ev:music330_metronome_sets_tempo', 'ev:music330_musicians_rehearse', 1, 'world:music/330'),
  ('ev:music330_musicians_rehearse', 'ev:music330_phrase_reaches_cadence', 1, 'world:music/330'),
  ('ev:music330_phrase_reaches_cadence', 'ev:music330_theme_changes_tonality', 1, 'world:music/330'),
  ('ev:music330_theme_changes_tonality', 'ev:music330_motif_repeats', 1, 'world:music/330'),
  ('ev:music330_motif_repeats', 'ev:music330_performance_recorded', 1, 'world:music/330'),
  ('ev:music330_performance_recorded', 'ev:music330_studio_preserves_recording', 1, 'world:music/330'),
  ('ev:music330_studio_preserves_recording', 'ev:music330_recording_reproduced', 1, 'world:music/330'),
  ('ev:music330_recording_reproduced', 'ev:music330_listener_hears_music', 1, 'world:music/330'),
  ('ev:music330_musicians_rehearse', 'ev:music330_performance_recorded', 2, 'world:music/330');
