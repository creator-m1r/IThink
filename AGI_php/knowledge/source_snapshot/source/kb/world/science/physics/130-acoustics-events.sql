-- Физика: звук и колебания — события и причины. Колебание струны передаётся воздуху и рождает звук; звук доходит до
-- стены и отражается; совпадение частот ведёт к резонансу и раскачиванию моста; звукопоглощающая панель поглощает звук
-- и в комнате становится тише; летучая мышь кричит ультразвуком, слышит отражение и находит дорогу; рост частоты повышает
-- высоту звука, рост амплитуды увеличивает громкость; сильный шум повреждает ухо; звук доходит до микрофона, и
-- микрофон преобразует колебания в сигнал; удар по камертону заставляет его колебаться; громкоговоритель колеблется
-- под действием усиленного сигнала. Метка строк — source = 'world:physics/130'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: А. В. Перышкин, «Физика. 9 класс»; Большая российская энциклопедия, статьи «Звук», «Резонанс»,
-- «Эхолокация», «Ультразвук», «Микрофон», «Громкоговоритель», «Камертон».

DELETE FROM rita_event WHERE source = 'world:physics/130';
DELETE FROM rita_causal WHERE source = 'world:physics/130';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:audio_air_vibrates', 'obj:air', 'sg', 'колебаться', '', 0, NULL, 'world:physics/130'),
  ('ev:audio_sound_wave_arises', 'obj:sound_wave', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:physics/130'),
  ('ev:audio_sound_reaches_wall', 'obj:sound', 'sg', 'доходить/дойти', 'до стена:gen_sg', 0, NULL, 'world:physics/130'),
  ('ev:audio_bridge_sways', 'obj:bridge', 'sg', 'раскачиваться/раскачаться', '', 0, NULL, 'world:physics/130'),
  ('ev:audio_room_quieter', 'obj:room', 'sg', 'становиться/стать', 'тихий:ins_sg_f', 0, 'тихий', 'world:physics/130'),
  ('ev:audio_bat_cries', 'word:летучая мышь', 'sg', 'кричать/крикнуть', 'ультразвук:ins_sg', 0, NULL, 'world:physics/130'),
  ('ev:audio_bat_reflection', 'obj:ultrasound', 'sg', 'отражаться/отразиться', 'от предмет:gen_sg', 0, NULL, 'world:physics/130'),
  ('ev:audio_bat_hears', 'word:летучая мышь', 'sg', 'слышать/услышать', 'отражение:acc_sg', 0, NULL, 'world:physics/130'),
  ('ev:audio_bat_finds_way', 'word:летучая мышь', 'sg', 'находить/найти', 'дорога:acc_sg', 0, NULL, 'world:physics/130'),
  ('ev:audio_frequency_grows', 'obj:oscillation_frequency', 'sg', 'расти/вырасти', '', 0, NULL, 'world:physics/130'),
  ('ev:audio_pitch_rises', 'obj:pitch', 'sg', 'повышаться/повыситься', '', 0, NULL, 'world:physics/130'),
  ('ev:audio_amplitude_grows', 'obj:amplitude', 'sg', 'расти/вырасти', '', 0, NULL, 'world:physics/130'),
  ('ev:audio_loudness_grows', 'obj:loudness', 'sg', 'расти/вырасти', '', 0, NULL, 'world:physics/130'),
  ('ev:audio_noise_grows', 'obj:noise', 'sg', 'усиливаться/усилиться', '', 0, NULL, 'world:physics/130'),
  ('ev:audio_noise_damages_ear', 'obj:noise', 'sg', 'повреждать/повредить', 'ухо:acc_sg', 0, NULL, 'world:physics/130'),
  ('ev:audio_sound_reaches_microphone', 'obj:sound', 'sg', 'попадать/попасть', 'в микрофон:acc_sg', 0, NULL, 'world:physics/130'),
  ('ev:audio_microphone_converts', 'obj:microphone', 'sg', 'преобразовывать/преобразовать', 'колебание:acc_pl в сигнал:acc_sg', 0, NULL, 'world:physics/130'),
  ('ev:audio_human_strikes_fork', 'obj:human', 'sg', 'ударять/ударить', 'по камертон:dat_sg', 0, NULL, 'world:physics/130'),
  ('ev:audio_fork_vibrates', 'obj:tuning_fork', 'sg', 'колебаться', '', 0, NULL, 'world:physics/130'),
  ('ev:audio_loudspeaker_vibrates', 'obj:loudspeaker', 'sg', 'колебаться', '', 0, NULL, 'world:physics/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:string_vibrates', 'ev:audio_air_vibrates', 1, 'world:physics/130'),
  ('ev:audio_air_vibrates', 'ev:audio_sound_wave_arises', 1, 'world:physics/130'),
  ('ev:audio_sound_wave_arises', 'ev:sound_spreads', 2, 'world:physics/130'),
  ('ev:sound_spreads', 'ev:audio_sound_reaches_wall', 1, 'world:physics/130'),
  ('ev:audio_sound_reaches_wall', 'ev:sound_reflects', 1, 'world:physics/130'),
  ('ev:resonance_appears', 'ev:audio_bridge_sways', 1, 'world:physics/130'),
  ('ev:acoustic_panel_absorbs', 'ev:audio_room_quieter', 1, 'world:physics/130'),
  ('ev:audio_bat_cries', 'ev:audio_bat_reflection', 1, 'world:physics/130'),
  ('ev:audio_bat_reflection', 'ev:audio_bat_hears', 1, 'world:physics/130'),
  ('ev:audio_bat_hears', 'ev:audio_bat_finds_way', 1, 'world:physics/130'),
  ('ev:audio_frequency_grows', 'ev:audio_pitch_rises', 1, 'world:physics/130'),
  ('ev:audio_amplitude_grows', 'ev:audio_loudness_grows', 1, 'world:physics/130'),
  ('ev:audio_noise_grows', 'ev:audio_noise_damages_ear', 1, 'world:physics/130'),
  ('ev:sound_spreads', 'ev:audio_sound_reaches_microphone', 3, 'world:physics/130'),
  ('ev:audio_sound_reaches_microphone', 'ev:audio_microphone_converts', 1, 'world:physics/130'),
  ('ev:audio_human_strikes_fork', 'ev:audio_fork_vibrates', 1, 'world:physics/130'),
  ('ev:audio_fork_vibrates', 'ev:audio_sound_wave_arises', 2, 'world:physics/130'),
  ('ev:amplifier_amplifies', 'ev:audio_loudspeaker_vibrates', 1, 'world:physics/130'),
  ('ev:audio_loudspeaker_vibrates', 'ev:audio_sound_wave_arises', 3, 'world:physics/130');
