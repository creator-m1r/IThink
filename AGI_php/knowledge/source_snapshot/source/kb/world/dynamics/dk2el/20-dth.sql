-- Динамика звука: возникновение колебанием, распространение в среде, эхо и отсутствие в вакууме.
-- Источники: А. В. Перышкин, «Физика. 9 класс», разделы «Механические колебания и волны» и «Звук»;
-- справочные значения скорости звука: NASA Glenn Research Center, «Speed of Sound»; Engineering Toolbox,
-- «Speed of Sound in Water»; справочные таблицы физики для стали.
DELETE FROM rita_exec_env WHERE source = 'world:dynamics/dk2el/20';
DELETE FROM rita_exec_param WHERE source = 'world:dynamics/dk2el/20';
DELETE FROM rita_law_exec WHERE source = 'world:dynamics/dk2el/20';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dk2el/20';
DELETE FROM rita_law WHERE source = 'world:dynamics/dk2el/20';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk2el/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2el/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2el/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2el/20';
DELETE FROM rita_param_sym WHERE sym IN ('sound_amplitude', 'sound_distance', 'sound_speed');
DELETE FROM rita_process_role WHERE process IN ('proc:sound_generation', 'proc:sound_propagation', 'proc:sound_echo', 'proc:sound_absence_vacuum');
DELETE FROM rita_process_rule WHERE process IN ('proc:sound_generation', 'proc:sound_propagation', 'proc:sound_echo', 'proc:sound_absence_vacuum');
DELETE FROM rita_process_trigger WHERE process IN ('proc:sound_generation', 'proc:sound_propagation', 'proc:sound_echo', 'proc:sound_absence_vacuum');
DELETE FROM rita_process_verb WHERE process IN ('proc:sound_generation', 'proc:sound_propagation', 'proc:sound_echo', 'proc:sound_absence_vacuum');

REPLACE INTO rita_exec_env (id, parent, name_ru, note_ru, source) VALUES
  ('exec:solid_steel', 'exec:universe', 'стальное тело', 'твёрдая упругая среда; скорость звука приведена для стали', 'world:dynamics/dk2el/20');
REPLACE INTO rita_exec_param (env, sym, title_ru, num, den, unit, source) VALUES
  ('exec:earth_surface', 'c_sound', 'скорость звука в воздухе', 343, 1, 'м/с', 'world:dynamics/dk2el/20 — NASA Glenn Research Center, «Speed of Sound»; воздух при 20 °C'),
  ('exec:underwater', 'c_sound', 'скорость звука в воде', 1482, 1, 'м/с', 'world:dynamics/dk2el/20 — Engineering Toolbox, «Speed of Sound in Water»; вода при 20 °C'),
  ('exec:solid_steel', 'c_sound', 'скорость звука в стали', 5960, 1, 'м/с', 'world:dynamics/dk2el/20 — справочная таблица физических свойств стали');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:sound_speed_medium', 'скорость распространения звука', 'distance = c_sound * time', 'Звук распространяется в упругой среде с конечной скоростью; скорость зависит от среды. Источник: А. В. Перышкин, «Физика. 9 класс», раздел «Звук»; справочные таблицы скорости звука.', 'world:dynamics/dk2el/20'),
  ('law:sound_requires_medium', 'звуку нужна материальная среда', 'rho_medium > 0', 'Механическая звуковая волна требует упругой материальной среды и не распространяется в вакууме. Источник: А. В. Перышкин, «Физика. 9 класс», раздел «Механические волны и звук».', 'world:dynamics/dk2el/20');
REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:sound_speed_medium', 1, 'obj:distance', 'distance', 'м', 'world:dynamics/dk2el/20'),
  ('law:sound_speed_medium', 2, 'obj:speed', 'c_sound', 'м/с', 'world:dynamics/dk2el/20'),
  ('law:sound_speed_medium', 3, 'obj:time', 'time', 'с', 'world:dynamics/dk2el/20'),
  ('law:sound_requires_medium', 1, 'obj:density', 'rho_medium', 'кг/м³', 'world:dynamics/dk2el/20');
REPLACE INTO rita_law_exec (law, env, applies, note_ru, source) VALUES
  ('law:sound_requires_medium', 'exec:earth_surface', 1, 'воздух — материальная среда', 'world:dynamics/dk2el/20'),
  ('law:sound_requires_medium', 'exec:underwater', 1, 'вода — материальная среда', 'world:dynamics/dk2el/20'),
  ('law:sound_requires_medium', 'exec:solid_steel', 1, 'сталь — твёрдая упругая среда', 'world:dynamics/dk2el/20'),
  ('law:sound_requires_medium', 'exec:moon_surface', 0, 'на поверхности Луны нет атмосферы, поэтому звуковая волна не распространяется', 'world:dynamics/dk2el/20'),
  ('law:sound_requires_medium', 'exec:open_space_vacuum', 0, 'в вакууме нет материальной среды для звуковой волны', 'world:dynamics/dk2el/20');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:sound_generation', 'возникновение звука', 'electric', 'Источник звука колеблется и возбуждает звуковую волну в окружающей материальной среде.', 'world:dynamics/dk2el/20'),
  ('proc:sound_propagation', 'распространение звука', 'electric', 'Звуковая волна удаляется от источника через воздух, воду или твёрдое тело с присущей среде скоростью.', 'world:dynamics/dk2el/20'),
  ('proc:sound_echo', 'эхо', 'electric', 'Звуковая волна отражается от преграды и возвращается к слушателю с задержкой.', 'world:dynamics/dk2el/20'),
  ('proc:sound_absence_vacuum', 'отсутствие звука в вакууме', 'electric', 'В вакууме нет материальной среды, поэтому механическая звуковая волна не возникает и не распространяется.', 'world:dynamics/dk2el/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:sound_generation', 'agent', 'obj:thing', 'колеблющийся источник'), ('proc:sound_generation', 'object', 'obj:sound', 'возникающий звук'), ('proc:sound_generation', 'medium', 'obj:substance', 'окружающая среда'),
  ('proc:sound_propagation', 'object', 'obj:sound', 'звуковая волна'), ('proc:sound_propagation', 'medium', 'obj:substance', 'среда распространения'),
  ('proc:sound_echo', 'object', 'obj:sound', 'отражённая звуковая волна'), ('proc:sound_echo', 'medium', 'obj:surface', 'преграда'),
  ('proc:sound_absence_vacuum', 'object', 'obj:sound', 'звук'), ('proc:sound_absence_vacuum', 'medium', 'obj:substance', 'вакуум');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:sound_generation', 1, 'object.q', 'agent.amplitude', 'м', 'амплитуда звука определяется амплитудой колебаний источника; источник: учебник физики, раздел «Колебания и звук»'),
  ('proc:sound_propagation', 1, 'object.x', 'object.x + exec.c_sound * dt', 'м', 'путь звуковой волны за время равен скорости звука, умноженной на время; источник: law:sound_speed_medium'),
  ('proc:sound_echo', 1, 'object.x', 'object.x + exec.c_sound * dt', 'м', 'возвращённая звуковая волна проходит путь со скоростью звука среды; источник: law:sound_speed_medium');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:sound_generation', 1, 'object.q > 0', 'object', 'возник', 'proc:sound_propagation', 0, 'звук возник: источник колеблется с амплитудой {object.q} м'),
  ('proc:sound_propagation', 1, 'object.x >= object.distance', 'object', 'достиг цели', '', 1, 'звук достиг цели: расстояние {object.x} м при скорости {exec.c_sound} м/с'),
  ('proc:sound_echo', 1, 'object.x >= object.distance', 'object', 'услышано эхо', '', 1, 'эхо услышано после возвращения звука на расстояние {object.x} м'),
  ('proc:sound_absence_vacuum', 1, 'exec.rho <= 0', 'object', 'не возникает', '', 1, 'звука нет: вакуум не передаёт механическую звуковую волну');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:sound_generation', 'is_a', 'proc:a_oscillation', 'звук начинается с колебания источника', 'world:dynamics/dk2el/20'),
  ('proc:sound_generation', 'is_a', 'proc:a_transfer', 'колебание передаётся окружающей среде', 'world:dynamics/dk2el/20'),
  ('proc:sound_generation', 'concept', 'obj:sound', 'понятие дерева звук', 'world:dynamics/dk2el/20'),
  ('proc:sound_generation', 'law', 'law:sound_requires_medium', 'возникновение волны требует среды', 'world:dynamics/dk2el/20'),
  ('proc:sound_generation', 'causes', 'proc:sound_propagation', 'возникшая волна распространяется в среде', 'world:dynamics/dk2el/20'),
  ('proc:sound_propagation', 'is_a', 'proc:a_spread', 'звуковая волна распространяется от источника', 'world:dynamics/dk2el/20'),
  ('proc:sound_propagation', 'concept', 'obj:sound', 'понятие дерева звук', 'world:dynamics/dk2el/20'),
  ('proc:sound_propagation', 'law', 'law:sound_speed_medium', 'скорость зависит от среды', 'world:dynamics/dk2el/20'),
  ('proc:sound_propagation', 'enables', 'proc:sound_echo', 'дошедшая до преграды волна может отразиться', 'world:dynamics/dk2el/20'),
  ('proc:sound_echo', 'is_a', 'proc:a_spread', 'отражённая волна распространяется обратно', 'world:dynamics/dk2el/20'),
  ('proc:sound_echo', 'is_a', 'proc:a_interaction', 'звук взаимодействует с преградой', 'world:dynamics/dk2el/20'),
  ('proc:sound_echo', 'concept', 'obj:echo', 'понятие дерева эхо', 'world:dynamics/dk2el/20'),
  ('proc:sound_echo', 'law', 'law:sound_speed_medium', 'задержка эха определяется скоростью звука', 'world:dynamics/dk2el/20'),
  ('proc:sound_absence_vacuum', 'is_a', 'proc:a_spread', 'распространение предотвращено отсутствием среды', 'world:dynamics/dk2el/20'),
  ('proc:sound_absence_vacuum', 'concept', 'obj:sound', 'процесс описывает отсутствие звука', 'world:dynamics/dk2el/20'),
  ('proc:sound_absence_vacuum', 'law', 'law:sound_requires_medium', 'в вакууме звуковая волна невозможна', 'world:dynamics/dk2el/20'),
  ('proc:sound_absence_vacuum', 'prevents', 'proc:sound_propagation', 'вакуум предотвращает распространение звука', 'world:dynamics/dk2el/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:sound_generation', 'proc:a_oscillation', 'object.q', 'agent.amplitude', 'world:dynamics/dk2el/20'),
  ('proc:sound_propagation', 'proc:a_spread', 'object.x', 'object.x', 'world:dynamics/dk2el/20'),
  ('proc:sound_echo', 'proc:a_spread', 'object.x', 'object.x', 'world:dynamics/dk2el/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:sound', 'не возник', 'возник', 'proc:sound_generation', 'источник совершает колебание в материальной среде', 'self.amplitude > 0 and exec.rho > 0', 1, 'world:dynamics/dk2el/20'),
  ('obj:sound', 'распространяется', 'достиг цели', 'proc:sound_propagation', 'волна прошла заданное расстояние', 'self.x >= self.distance and exec.c_sound > 0', 0, 'world:dynamics/dk2el/20'),
  ('obj:sound', 'отражается', 'услышано эхо', 'proc:sound_echo', 'отражённая волна вернулась на заданное расстояние', 'self.x >= self.distance and exec.c_sound > 0', 1, 'world:dynamics/dk2el/20'),
  ('obj:sound', 'возможен', 'невозможен', 'proc:sound_absence_vacuum', 'в среде нет вещества для передачи звуковой волны', 'exec.rho <= 0', 1, 'world:dynamics/dk2el/20');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('sound_amplitude', 'amplitude', 'амплитуда колебаний источника', 'м', 1),
  ('sound_distance', 'distance', 'расстояние распространения звука', 'м', 1),
  ('sound_speed', 'speed_of_sound', 'скорость звука', 'м/с', 1);
REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:sound_generation', 'звучать'), ('proc:sound_generation', 'зазвучать'),
  ('proc:sound_propagation', 'распространяться'), ('proc:sound_propagation', 'распространиться'),
  ('proc:sound_echo', 'отражаться'), ('proc:sound_echo', 'отразиться');

-- Сцены: расстояние и амплитуда — вход испытания, скорости среды — параметры выше.
-- php Rita/tools/dynamics.php --process=proc:sound_propagation --env=exec:earth_surface --roles=object:obj:sound,medium:obj:air --set=object.distance:686,object.x:0
-- php Rita/tools/dynamics.php --process=proc:sound_absence_vacuum --env=exec:moon_surface --roles=object:obj:sound,medium:obj:substance
-- На Земле звук проходит 686 м за два шага по 0,5 с при c_sound = 343 м/с; на Луне переход сообщает,
-- что звука нет, поскольку rita_law_exec отмечает неприменимость закона в безатмосферной среде.
