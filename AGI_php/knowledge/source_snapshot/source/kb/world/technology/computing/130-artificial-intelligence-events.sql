-- Искусственный интеллект и роботы: события и причины — как обучают нейронную сеть, что происходит при нехватке
-- примеров, как датчик и программа управляют роботом, автопилотом, беспилотным автомобилем, умным домом и
-- голосовым помощником. Цепочки: кто-то собирает примеры → нейронная сеть обучается → распознаёт образы;
-- выборка содержит мало примеров → сеть ошибается → голосовой помощник ошибается; распознавание речи превращает
-- речь в текст → помощник отвечает; языковая модель предсказывает слово → машинный перевод переводит текст;
-- датчик обнаруживает человека → робот останавливается → ждёт команду; датчик измеряет положение → автопилот
-- удерживает курс; программа выполняется → промышленный робот сваривает детали, едет беспилотный автомобиль,
-- летит беспилотник, манипулятор берёт предмет; солнце садится → умный дом включает свет. Новых понятий нет:
-- участники созданы в файлах 10, 110 и 120 этой ветви или в картине мира. Метка строк — source = 'world:computing/130'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: школьные учебники информатики, разделы «Искусственный интеллект» и «Роботы»; Большая российская
-- энциклопедия, статьи «Нейронная сеть», «Машинное обучение», «Распознавание образов», «Машинный перевод»,
-- «Автопилот», «Робототехника», «Умный дом».

DELETE FROM rita_event WHERE source = 'world:computing/130';
DELETE FROM rita_causal WHERE source = 'world:computing/130';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:ai_examples_collected', 'word:кто-то', 'sg', 'собирать/собрать', 'пример:acc_pl', 0, NULL, 'world:computing/130'),
  ('ev:ai_network_trained', 'obj:neural_network', 'sg', 'обучаться/обучиться', 'на пример:prep_pl', 0, NULL, 'world:computing/130'),
  ('ev:ai_network_learns_images', 'obj:neural_network', 'sg', 'распознавать/распознать', 'образ:acc_pl', 0, NULL, 'world:computing/130'),
  ('ev:ai_few_examples', 'obj:training_set', 'sg', 'содержать/содержать', 'мало пример:gen_pl', 0, NULL, 'world:computing/130'),
  ('ev:ai_model_errs', 'obj:neural_network', 'sg', 'ошибаться/ошибиться', '', 0, NULL, 'world:computing/130'),
  ('ev:ai_assistant_errs', 'obj:voice_assistant', 'sg', 'ошибаться/ошибиться', '', 0, NULL, 'world:computing/130'),
  ('ev:ai_model_predicts_word', 'obj:language_model', 'sg', 'предсказывать/предсказать', 'слово:acc_sg', 0, NULL, 'world:computing/130'),
  ('ev:ai_text_translated', 'obj:machine_translation', 'sg', 'переводить/перевести', 'текст:acc_sg', 0, NULL, 'world:computing/130'),
  ('ev:ai_speech_becomes_text', 'obj:speech_recognition', 'sg', 'превращать/превратить', 'речь:acc_sg в текст:acc_sg', 0, NULL, 'world:computing/130'),
  ('ev:ai_assistant_answers', 'obj:voice_assistant', 'sg', 'отвечать/ответить', 'на вопрос:acc_sg', 0, NULL, 'world:computing/130'),
  ('ev:ai_sensor_detects_person', 'obj:sensor', 'sg', 'обнаруживать/обнаружить', 'человек:acc_sg', 0, NULL, 'world:computing/130'),
  ('ev:ai_sensor_measures_position', 'obj:sensor', 'sg', 'измерять/измерить', 'положение:acc_sg', 0, NULL, 'world:computing/130'),
  ('ev:ai_robot_stops', 'obj:robot', 'sg', 'останавливаться/остановиться', 'перед человек:ins_sg', 0, NULL, 'world:computing/130'),
  ('ev:ai_robot_waits', 'obj:robot', 'sg', 'ждать', 'команда:gen_sg', 0, NULL, 'world:computing/130'),
  ('ev:ai_manipulator_takes', 'obj:manipulator', 'sg', 'брать/взять', 'предмет:acc_sg', 0, NULL, 'world:computing/130'),
  ('ev:ai_part_moved', 'obj:thing', 'sg', 'перемещаться/переместиться', '', 0, NULL, 'world:computing/130'),
  ('ev:ai_industrial_robot_welds', 'obj:industrial_robot', 'sg', 'сваривать/сварить', 'деталь:acc_pl', 0, NULL, 'world:computing/130'),
  ('ev:ai_autopilot_holds_course', 'obj:autopilot', 'sg', 'удерживать/удержать', 'курс:acc_sg', 0, NULL, 'world:computing/130'),
  ('ev:ai_autopilot_controls_plane', 'obj:autopilot', 'sg', 'управлять', 'самолёт:ins_sg', 0, NULL, 'world:computing/130'),
  ('ev:ai_smart_home_turns_light', 'obj:smart_home', 'sg', 'включать/включить', 'свет:acc_sg', 0, NULL, 'world:computing/130'),
  ('ev:ai_vacuum_cleans', 'obj:robotic_vacuum_cleaner', 'sg', 'собирать/собрать', 'пыль:acc_sg', 0, NULL, 'world:computing/130'),
  ('ev:ai_car_goes', 'obj:self_driving_car', 'sg', 'ехать', 'по дорога:dat_sg', 0, NULL, 'world:computing/130'),
  ('ev:ai_car_stops', 'obj:self_driving_car', 'sg', 'останавливаться/остановиться', 'перед человек:ins_sg', 0, NULL, 'world:computing/130'),
  ('ev:ai_drone_flies', 'obj:drone', 'sg', 'лететь', 'над земля:ins_sg', 0, NULL, 'world:computing/130'),
  ('ev:ai_thinking_machine_reasons', 'obj:thinking_machine', 'sg', 'рассуждать', 'по сущность:dat_pl и связь:dat_pl', 0, NULL, 'world:computing/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:ai_examples_collected', 'ev:ai_network_trained', 1, 'world:computing/130'),
  ('ev:ai_network_trained', 'ev:ai_network_learns_images', 1, 'world:computing/130'),
  ('ev:ai_few_examples', 'ev:ai_model_errs', 1, 'world:computing/130'),
  ('ev:ai_model_errs', 'ev:ai_assistant_errs', 1, 'world:computing/130'),
  ('ev:ai_model_predicts_word', 'ev:ai_text_translated', 1, 'world:computing/130'),
  ('ev:ai_speech_becomes_text', 'ev:ai_assistant_answers', 1, 'world:computing/130'),
  ('ev:ai_sensor_detects_person', 'ev:ai_robot_stops', 1, 'world:computing/130'),
  ('ev:ai_robot_stops', 'ev:ai_robot_waits', 1, 'world:computing/130'),
  ('ev:ai_sensor_measures_position', 'ev:ai_autopilot_holds_course', 1, 'world:computing/130'),
  ('ev:ai_manipulator_takes', 'ev:ai_part_moved', 1, 'world:computing/130'),
  ('ev:program_runs', 'ev:ai_industrial_robot_welds', 1, 'world:computing/130'),
  ('ev:program_runs', 'ev:ai_car_goes', 2, 'world:computing/130'),
  ('ev:program_runs', 'ev:ai_drone_flies', 3, 'world:computing/130'),
  ('ev:program_runs', 'ev:ai_vacuum_cleans', 4, 'world:computing/130'),
  ('ev:program_runs', 'ev:ai_manipulator_takes', 5, 'world:computing/130'),
  ('ev:sun_sets', 'ev:ai_smart_home_turns_light', 1, 'world:computing/130'),
  ('ev:ai_sensor_detects_person', 'ev:ai_car_stops', 2, 'world:computing/130'),
  ('ev:ai_autopilot_holds_course', 'ev:ai_autopilot_controls_plane', 1, 'world:computing/130'),
  ('ev:ai_thinking_machine_reasons', 'ev:tasks_solved', 1, 'world:computing/130');
