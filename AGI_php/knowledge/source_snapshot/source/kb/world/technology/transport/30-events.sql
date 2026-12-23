-- Транспорт и связь: события работы механизмов и их причины.
-- Метка строк — source = 'world:transport/30'. Сведения: школьный учебник физики; Большая российская энциклопедия,
-- статьи «Паровоз», «Ракета», «Радио», «Сотовая связь» и «Светофор».

DELETE FROM rita_event WHERE source = 'world:transport/30';
DELETE FROM rita_causal WHERE source = 'world:transport/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:steam_pushes_piston', 'word:пар', 'sg', 'толкать', 'поршень:acc_sg', 0, NULL, 'world:transport/30'),
  ('ev:piston_moves', 'word:поршень', 'sg', 'двигаться', '', 0, NULL, 'world:transport/30'),
  ('ev:rocket_exhausts_gas', 'obj:rocket', 'sg', 'выбрасывать', 'газ:acc_pl', 0, NULL, 'world:transport/30'),
  ('ev:rocket_rises', 'obj:rocket', 'sg', 'лететь', 'вверх', 0, NULL, 'world:transport/30'),
  ('ev:red_signal_shines', 'obj:traffic_light', 'sg', 'гореть', '', 0, 'красный', 'world:transport/30'),
  ('ev:cars_stop', 'obj:car', 'pl', 'останавливаться', '', 0, NULL, 'world:transport/30'),
  ('ev:ice_appears', 'word:гололёд', 'sg', 'появляться', '', 0, NULL, 'world:transport/30'),
  ('ev:car_slides', 'obj:car', 'sg', 'скользить', '', 0, NULL, 'world:transport/30'),
  ('ev:radio_wave_arrives', 'word:радиоволна', 'sg', 'приходить', '', 0, NULL, 'world:transport/30'),
  ('ev:receiver_sounds', 'word:приёмник', 'sg', 'звучать', '', 0, NULL, 'world:transport/30'),
  ('ev:tower_transmits_signal', 'word:вышка', 'sg', 'передавать', 'сигнал:acc_sg', 0, NULL, 'world:transport/30'),
  ('ev:phone_rings', 'obj:phone', 'sg', 'звонить', '', 0, NULL, 'world:transport/30'),
  ('ev:tram_moves', 'obj:tram', 'sg', 'двигаться', '', 0, NULL, 'world:transport/30'),
  ('ev:metro_arrives', 'obj:metro', 'sg', 'прибывать', '', 0, NULL, 'world:transport/30'),
  ('ev:bridge_crossed', 'word:кто-то', 'sg', 'переходить', 'мост:acc_sg', 0, NULL, 'world:transport/30'),
  ('ev:post_delivers', 'obj:post', 'sg', 'доставлять', 'письмо:acc_sg', 0, NULL, 'world:transport/30'),
  ('ev:telegraph_transmits', 'obj:telegraph', 'sg', 'передавать', 'сообщение:acc_sg', 0, NULL, 'world:transport/30'),
  ('ev:satellite_relays_signal', 'obj:satellite_comm', 'sg', 'передавать', 'сигнал:acc_sg', 0, NULL, 'world:transport/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:steam_pushes_piston', 'ev:piston_moves', 1, 'world:transport/30'),
  ('ev:piston_moves', 'ev:wheels_turn', 2, 'world:transport/30'),
  ('ev:rocket_exhausts_gas', 'ev:rocket_rises', 3, 'world:transport/30'),
  ('ev:red_signal_shines', 'ev:cars_stop', 4, 'world:transport/30'),
  ('ev:ice_appears', 'ev:car_slides', 5, 'world:transport/30'),
  ('ev:radio_wave_arrives', 'ev:receiver_sounds', 6, 'world:transport/30'),
  ('ev:tower_transmits_signal', 'ev:phone_rings', 7, 'world:transport/30'),
  ('ev:tram_moves', 'ev:wheels_turn', 8, 'world:transport/30'),
  ('ev:metro_arrives', 'ev:bridge_crossed', 9, 'world:transport/30'),
  ('ev:bridge_crossed', 'ev:post_delivers', 10, 'world:transport/30'),
  ('ev:telegraph_transmits', 'ev:receiver_sounds', 11, 'world:transport/30'),
  ('ev:satellite_relays_signal', 'ev:phone_rings', 12, 'world:transport/30'),
  ('ev:post_delivers', 'ev:phone_rings', 13, 'world:transport/30'),
  ('ev:tram_moves', 'ev:metro_arrives', 14, 'world:transport/30'),
  ('ev:rocket_exhausts_gas', 'ev:rocket_rises', 15, 'world:transport/30'),
  ('ev:radio_wave_arrives', 'ev:phone_rings', 16, 'world:transport/30');
