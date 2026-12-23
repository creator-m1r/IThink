-- Музыка: связи частей произведения и причинная цепочка от замысла до восприятия.
-- Новых понятий нет: используются понятия предыдущих задач ветви.
-- Метка строк — source = 'world:music/380'.
-- Источники сведений: Большая российская энциклопедия, статьи «Музыкальная форма»,
-- «Музыкальная тема», «Оркестр», «Хор», «Музыкальное исполнение» и «Звукозапись».

DELETE FROM rita_relation WHERE source = 'world:music/380';
DELETE FROM rita_event WHERE source = 'world:music/380';
DELETE FROM rita_causal WHERE source = 'world:music/380';
DELETE FROM rita_domain_member WHERE source = 'world:music/380';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:music_work', 'has_part', 'obj:music_theme', NULL, 13, 'kb', 'world:music/380', 'kb'),
  ('obj:music_work', 'has_part', 'obj:musical_notation', NULL, 14, 'kb', 'world:music/380', 'kb'),
  ('obj:music_theme', 'has_part', 'obj:melody', NULL, 3, 'kb', 'world:music/380', 'kb'),
  ('obj:music_theme', 'has_part', 'obj:musical_motif', NULL, 4, 'kb', 'world:music/380', 'kb'),
  ('obj:music_theme', 'has_part', 'obj:harmony', NULL, 5, 'kb', 'world:music/380', 'kb'),
  ('obj:musical_form', 'has_part', 'obj:music_theme', NULL, 4, 'kb', 'world:music/380', 'kb'),
  ('obj:musical_form', 'has_part', 'obj:variation', NULL, 5, 'kb', 'world:music/380', 'kb'),
  ('obj:vocal_music', 'has_part', 'obj:singer', NULL, 2, 'kb', 'world:music/380', 'kb'),
  ('obj:vocal_music', 'has_part', 'obj:accompaniment', NULL, 3, 'kb', 'world:music/380', 'kb'),
  ('obj:instrumental_music', 'has_part', 'obj:instrumentalist', NULL, 2, 'kb', 'world:music/380', 'kb'),
  ('obj:instrumental_music', 'has_part', 'obj:accompaniment', NULL, 3, 'kb', 'world:music/380', 'kb'),
  ('obj:orchestra', 'has_part', 'obj:string_family', NULL, 3, 'kb', 'world:music/380', 'kb'),
  ('obj:orchestra', 'has_part', 'obj:woodwind_family', NULL, 4, 'kb', 'world:music/380', 'kb'),
  ('obj:orchestra', 'has_part', 'obj:brass_family', NULL, 5, 'kb', 'world:music/380', 'kb'),
  ('obj:orchestra', 'has_part', 'obj:percussion_family', NULL, 6, 'kb', 'world:music/380', 'kb'),
  ('obj:choir', 'has_part', 'obj:soprano', NULL, 4, 'kb', 'world:music/380', 'kb'),
  ('obj:choir', 'has_part', 'obj:alto_voice', NULL, 5, 'kb', 'world:music/380', 'kb'),
  ('obj:choir', 'has_part', 'obj:tenor_voice', NULL, 6, 'kb', 'world:music/380', 'kb'),
  ('obj:choir', 'has_part', 'obj:bass_voice', NULL, 7, 'kb', 'world:music/380', 'kb'),
  ('obj:musical_performance', 'has_part', 'obj:musical_articulation', NULL, 5, 'kb', 'world:music/380', 'kb'),
  ('obj:musical_performance', 'has_part', 'obj:timbre', NULL, 6, 'kb', 'world:music/380', 'kb'),
  ('obj:musical_performance', 'has_part', 'obj:musical_pitch', NULL, 7, 'kb', 'world:music/380', 'kb'),
  ('obj:composer', 'can', 'act:write', NULL, 3, 'kb', 'world:music/380', 'kb'),
  ('obj:conductor', 'can', 'act:play_music', NULL, 3, 'kb', 'world:music/380', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:music380_composer_writes', 'obj:composer', 'sg', 'записывать/записать', 'партитура:acc_sg', 0, NULL, 'world:music/380'),
  ('ev:music380_theme_develops', 'obj:music_theme', 'sg', 'развиваться/развиться', '', 0, NULL, 'world:music/380'),
  ('ev:music380_arranger_prepares', 'obj:arranger', 'sg', 'готовить/подготовить', 'аранжировка:acc_sg', 0, NULL, 'world:music/380'),
  ('ev:music380_rehearsal_aligns', 'obj:rehearsal', 'sg', 'согласовывать/согласовать', 'исполнение:acc_sg', 0, NULL, 'world:music/380'),
  ('ev:music380_conductor_sets_tempo', 'obj:conductor', 'sg', 'задавать/задать', 'темп:acc_sg', 0, NULL, 'world:music/380'),
  ('ev:music380_choir_sings', 'obj:choir', 'sg', 'исполнять/исполнить', 'музыка:acc_sg', 0, NULL, 'world:music/380'),
  ('ev:music380_orchestra_plays', 'obj:orchestra', 'sg', 'исполнять/исполнить', 'музыка:acc_sg', 0, NULL, 'world:music/380'),
  ('ev:music380_performance_sounds', 'obj:musical_performance', 'sg', 'звучать', '', 0, NULL, 'world:music/380'),
  ('ev:music380_performance_recorded', 'obj:musical_performance', 'sg', 'записываться/записаться', '', 0, NULL, 'world:music/380'),
  ('ev:music380_recording_preserved', 'obj:music_recording', 'sg', 'сохранять/сохранить', 'исполнение:acc_sg', 0, NULL, 'world:music/380'),
  ('ev:music380_listener_hears', 'obj:music_listener', 'sg', 'слышать/услышать', 'музыка:acc_sg', 0, NULL, 'world:music/380'),
  ('ev:music380_listener_understands', 'obj:music_listener', 'sg', 'понимать/понять', 'музыка:acc_sg', 0, NULL, 'world:music/380');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:music380_composer_writes', 'ev:music380_theme_develops', 1, 'world:music/380'),
  ('ev:music380_theme_develops', 'ev:music380_arranger_prepares', 1, 'world:music/380'),
  ('ev:music380_arranger_prepares', 'ev:music380_rehearsal_aligns', 1, 'world:music/380'),
  ('ev:music380_rehearsal_aligns', 'ev:music380_conductor_sets_tempo', 1, 'world:music/380'),
  ('ev:music380_conductor_sets_tempo', 'ev:music380_choir_sings', 1, 'world:music/380'),
  ('ev:music380_conductor_sets_tempo', 'ev:music380_orchestra_plays', 2, 'world:music/380'),
  ('ev:music380_choir_sings', 'ev:music380_performance_sounds', 1, 'world:music/380'),
  ('ev:music380_orchestra_plays', 'ev:music380_performance_sounds', 2, 'world:music/380'),
  ('ev:music380_performance_sounds', 'ev:music380_performance_recorded', 1, 'world:music/380'),
  ('ev:music380_performance_recorded', 'ev:music380_recording_preserved', 1, 'world:music/380'),
  ('ev:music380_recording_preserved', 'ev:music380_listener_hears', 1, 'world:music/380'),
  ('ev:music380_listener_hears', 'ev:music380_listener_understands', 1, 'world:music/380');
