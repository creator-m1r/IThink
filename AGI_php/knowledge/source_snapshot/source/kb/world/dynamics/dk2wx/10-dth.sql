-- Динамика атмосферы: ветер, давление, бриз, муссон, вихри и ураган.
-- Источники описаний: Большая российская энциклопедия, статьи «Ветер»,
-- «Бриз», «Муссон», «Циклон», «Антициклон», «Ураган», «Смерч»;
-- формулы давления и движения — Rita/kb/world/94-quantities-time.sql.
-- Метка строк: world:dynamics/dk2wx/10.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk2wx/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2wx/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2wx/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2wx/10';
DELETE FROM rita_process_role WHERE process IN (
  'proc:breeze', 'proc:monsoon', 'proc:cyclone', 'proc:anticyclone',
  'proc:hurricane', 'proc:tornado'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:breeze', 'proc:monsoon', 'proc:cyclone', 'proc:anticyclone',
  'proc:hurricane', 'proc:tornado'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:breeze', 'proc:monsoon', 'proc:cyclone', 'proc:anticyclone',
  'proc:hurricane', 'proc:tornado'
);
DELETE FROM rita_param_sym WHERE sym IN (
  'dp', 'wind_v', 'wind_limit', 'season_rate', 'season_limit',
  'down_v', 'down_limit', 'feedback_rate'
);

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:breeze', 'бриз', 'motion',
   'местный ветер у берега меняет направление из-за различного нагревания суши и воды',
   'world:dynamics/dk2wx/10'),
  ('proc:monsoon', 'муссон', 'motion',
   'сезонный ветер меняет направление при смене сезонного распределения давления над сушей и водой',
   'world:dynamics/dk2wx/10'),
  ('proc:cyclone', 'циклон', 'motion',
   'область низкого давления организует восходящее и вращательное движение воздуха',
   'world:dynamics/dk2wx/10'),
  ('proc:anticyclone', 'антициклон', 'motion',
   'область высокого давления организует нисходящее и расходящееся движение воздуха',
   'world:dynamics/dk2wx/10'),
  ('proc:hurricane', 'ураган', 'motion',
   'сильный атмосферный вихрь усиливается, когда движение поддерживает дальнейшее движение воздуха',
   'world:dynamics/dk2wx/10'),
  ('proc:tornado', 'смерч', 'motion',
   'узкий вращающийся вихрь воздуха усиливается при сосредоточении движения в воронке',
   'world:dynamics/dk2wx/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:breeze', 'agent', 'obj:pressure', 'разность давления у берега'),
  ('proc:breeze', 'object', 'obj:breeze', 'бриз'),
  ('proc:breeze', 'medium', 'obj:atmosphere', 'атмосфера'),
  ('proc:monsoon', 'agent', 'obj:pressure', 'сезонная разность давления'),
  ('proc:monsoon', 'object', 'obj:monsoon', 'муссон'),
  ('proc:monsoon', 'medium', 'obj:atmosphere', 'атмосфера'),
  ('proc:cyclone', 'agent', 'obj:pressure', 'область низкого давления'),
  ('proc:cyclone', 'object', 'obj:cyclone', 'циклон'),
  ('proc:cyclone', 'medium', 'obj:atmosphere', 'атмосфера'),
  ('proc:anticyclone', 'agent', 'obj:pressure', 'область высокого давления'),
  ('proc:anticyclone', 'object', 'obj:anticyclone', 'антициклон'),
  ('proc:anticyclone', 'medium', 'obj:atmosphere', 'атмосфера'),
  ('proc:hurricane', 'agent', 'obj:pressure', 'область давления'),
  ('proc:hurricane', 'object', 'obj:hurricane', 'ураган'),
  ('proc:hurricane', 'medium', 'obj:atmosphere', 'атмосфера'),
  ('proc:tornado', 'agent', 'obj:pressure', 'область давления'),
  ('proc:tornado', 'object', 'obj:tornado', 'смерч'),
  ('proc:tornado', 'medium', 'obj:atmosphere', 'атмосфера');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:breeze', 1, 'object.v', 'object.v + agent.dp * medium.k * exec.g * dt', 'м/с',
   'скорость ветра возрастает под действием разности давления; форма сцены использует второй закон Ньютона и заданный коэффициент среды'),
  ('proc:monsoon', 1, 'object.phase', 'object.phase + agent.season_rate * exec.g * dt', 'условные единицы',
   'сезонная фаза направления ветра меняется под действием сезонной разности давления; скорость перехода задаётся сценой'),
  ('proc:cyclone', 1, 'object.v', 'object.v + agent.dp * medium.k * exec.g * dt', 'м/с',
   'ветровое движение в области низкого давления определяется разностью давления; форма сцены основана на втором законе Ньютона'),
  ('proc:anticyclone', 1, 'object.v', 'object.v + agent.dp * medium.k * exec.g * dt', 'м/с',
   'нисходящее движение в области высокого давления определяется разностью давления; форма сцены основана на втором законе Ньютона'),
  ('proc:hurricane', 1, 'object.v', 'object.v + object.feedback_rate * object.v * dt', 'м/с',
   'усиливающая обратная связь: уже возникшее движение увеличивает дальнейшее движение; общая форма роста пропорциональна достигнутой величине'),
  ('proc:tornado', 1, 'object.v', 'object.v + object.feedback_rate * object.v * dt', 'м/с',
   'усиливающая обратная связь в сосредоточенном вихре; общая форма роста пропорциональна достигнутой величине');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:breeze', 1, 'object.v >= object.wind_limit', 'object', 'установился', '', 1,
   'бриз установился: скорость {object.v} м/с достигла испытательного предела {object.wind_limit} м/с'),
  ('proc:monsoon', 1, 'object.phase >= object.season_limit', 'object', 'сменил направление', '', 1,
   'муссон сменил направление после прохождения сезонной фазы {object.phase}'),
  ('proc:cyclone', 1, 'object.v >= object.wind_limit', 'object', 'сформировался', '', 1,
   'циклон сформировался: скорость организованного движения {object.v} м/с достигла предела {object.wind_limit} м/с'),
  ('proc:anticyclone', 1, 'object.v >= object.down_limit', 'object', 'сформировался', '', 1,
   'антициклон сформировался: нисходящее движение {object.v} м/с достигло предела {object.down_limit} м/с'),
  ('proc:hurricane', 1, 'object.v >= object.wind_limit', 'object', 'усилился', '', 1,
   'ураган усилился: скорость {object.v} м/с достигла предела {object.wind_limit} м/с'),
  ('proc:tornado', 1, 'object.v >= object.wind_limit', 'object', 'сформировался', '', 1,
   'смерч сформировался: скорость вихря {object.v} м/с достигла предела {object.wind_limit} м/с');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('dp', 'pressure_difference', 'разность давления', 'Па', 1),
  ('wind_v', 'wind_speed', 'скорость ветра', 'м/с', 1),
  ('wind_limit', 'wind_speed_limit', 'предел скорости ветра в испытании', 'м/с', 1),
  ('season_rate', 'seasonal_direction_rate', 'скорость смены сезонного направления', '1/с', 1),
  ('season_limit', 'seasonal_direction_limit', 'предел сезонной фазы', 'условные единицы', 1),
  ('down_v', 'descending_speed', 'скорость нисходящего движения', 'м/с', 1),
  ('down_limit', 'descending_speed_limit', 'предел нисходящей скорости', 'м/с', 1),
  ('feedback_rate', 'reinforcing_feedback_rate', 'коэффициент усиливающей обратной связи', '1/с', 1);

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:wind_equilibrium', 'causes', 'proc:breeze', 'разность давления у берега приводит к местному ветру', 'world:dynamics/dk2wx/10'),
  ('proc:wind_equilibrium', 'causes', 'proc:monsoon', 'сезонная разность давления приводит к муссону', 'world:dynamics/dk2wx/10'),
  ('proc:wind_equilibrium', 'causes', 'proc:cyclone', 'область низкого давления организует циклон', 'world:dynamics/dk2wx/10'),
  ('proc:wind_equilibrium', 'causes', 'proc:anticyclone', 'область высокого давления организует антициклон', 'world:dynamics/dk2wx/10'),
  ('proc:breeze', 'is_a', 'proc:wind_equilibrium', 'бриз — частный случай выравнивания давления у берега', 'world:dynamics/dk2wx/10'),
  ('proc:breeze', 'is_a', 'proc:a_threshold', 'установление бриза фиксируется достижением порога скорости', 'world:dynamics/dk2wx/10'),
  ('proc:breeze', 'concept', 'obj:breeze', NULL, 'world:dynamics/dk2wx/10'),
  ('proc:monsoon', 'is_a', 'proc:wind_equilibrium', 'муссон — сезонный случай выравнивания давления', 'world:dynamics/dk2wx/10'),
  ('proc:monsoon', 'is_a', 'proc:a_cycle', 'сезонная смена направления повторяется', 'world:dynamics/dk2wx/10'),
  ('proc:monsoon', 'is_a', 'proc:a_threshold', 'смена направления фиксируется достижением сезонного порога', 'world:dynamics/dk2wx/10'),
  ('proc:monsoon', 'concept', 'obj:monsoon', NULL, 'world:dynamics/dk2wx/10'),
  ('proc:cyclone', 'is_a', 'proc:wind_equilibrium', 'циклон связан с движением воздуха к области низкого давления', 'world:dynamics/dk2wx/10'),
  ('proc:cyclone', 'is_a', 'proc:a_motion', NULL, 'world:dynamics/dk2wx/10'),
  ('proc:cyclone', 'is_a', 'proc:a_threshold', 'формирование фиксируется достижением порога организованной скорости', 'world:dynamics/dk2wx/10'),
  ('proc:cyclone', 'concept', 'obj:cyclone', NULL, 'world:dynamics/dk2wx/10'),
  ('proc:anticyclone', 'is_a', 'proc:wind_equilibrium', 'антициклон связан с расхождением воздуха от области высокого давления', 'world:dynamics/dk2wx/10'),
  ('proc:anticyclone', 'is_a', 'proc:a_motion', NULL, 'world:dynamics/dk2wx/10'),
  ('proc:anticyclone', 'is_a', 'proc:a_threshold', 'формирование фиксируется достижением порога нисходящей скорости', 'world:dynamics/dk2wx/10'),
  ('proc:anticyclone', 'concept', 'obj:anticyclone', NULL, 'world:dynamics/dk2wx/10'),
  ('proc:cyclone', 'opposite', 'proc:anticyclone', 'область низкого давления противоположна области высокого давления', 'world:dynamics/dk2wx/10'),
  ('proc:anticyclone', 'opposite', 'proc:cyclone', 'область высокого давления противоположна области низкого давления', 'world:dynamics/dk2wx/10'),
  ('proc:cyclone', 'causes', 'proc:hurricane', 'достаточно сильный циклон может развиться в ураган', 'world:dynamics/dk2wx/10'),
  ('proc:hurricane', 'is_a', 'proc:cyclone', 'ураган — особо сильный циклон', 'world:dynamics/dk2wx/10'),
  ('proc:hurricane', 'is_a', 'proc:a_feedback', 'движение поддерживает дальнейшее усиление движения', 'world:dynamics/dk2wx/10'),
  ('proc:hurricane', 'is_a', 'proc:a_threshold', 'усиление фиксируется достижением порога скорости', 'world:dynamics/dk2wx/10'),
  ('proc:hurricane', 'concept', 'obj:hurricane', NULL, 'world:dynamics/dk2wx/10'),
  ('proc:hurricane', 'law', 'law:newton2', 'изменение движения связано с действующей силой; источник — второй закон Ньютона', 'world:dynamics/dk2wx/10'),
  ('proc:tornado', 'is_a', 'proc:a_feedback', 'сосредоточенное движение усиливает дальнейшее движение вихря', 'world:dynamics/dk2wx/10'),
  ('proc:tornado', 'is_a', 'proc:a_motion', NULL, 'world:dynamics/dk2wx/10'),
  ('proc:tornado', 'is_a', 'proc:a_threshold', 'формирование фиксируется достижением порога скорости вихря', 'world:dynamics/dk2wx/10'),
  ('proc:tornado', 'concept', 'obj:tornado', NULL, 'world:dynamics/dk2wx/10'),
  ('proc:tornado', 'law', 'law:newton2', 'изменение движения связано с действующей силой; источник — второй закон Ньютона', 'world:dynamics/dk2wx/10'),
  ('proc:hurricane', 'causes', 'proc:tornado', 'сильные восходящие и вращательные потоки могут создать условия для смерча', 'world:dynamics/dk2wx/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:breeze', 'proc:a_equilibrium', 'object.q', 'object.v', 'world:dynamics/dk2wx/10'),
  ('proc:monsoon', 'proc:a_cycle', 'object.flow', 'object.phase', 'world:dynamics/dk2wx/10'),
  ('proc:cyclone', 'proc:a_motion', 'object.v', 'object.v', 'world:dynamics/dk2wx/10'),
  ('proc:anticyclone', 'proc:a_motion', 'object.v', 'object.v', 'world:dynamics/dk2wx/10'),
  ('proc:hurricane', 'proc:a_feedback', 'object.q', 'object.v', 'world:dynamics/dk2wx/10'),
  ('proc:hurricane', 'proc:a_feedback', 'object.rate', 'object.feedback_rate', 'world:dynamics/dk2wx/10'),
  ('proc:tornado', 'proc:a_feedback', 'object.q', 'object.v', 'world:dynamics/dk2wx/10'),
  ('proc:tornado', 'proc:a_feedback', 'object.rate', 'object.feedback_rate', 'world:dynamics/dk2wx/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:breeze', 'спокойный', 'установившийся', 'proc:breeze', 'скорость бриза достигла испытательного предела', 'self.v >= self.wind_limit', 1, 'world:dynamics/dk2wx/10'),
  ('obj:monsoon', 'прежнее направление', 'новое направление', 'proc:monsoon', 'сезонная фаза достигла предела смены направления', 'self.phase >= self.season_limit', 1, 'world:dynamics/dk2wx/10'),
  ('obj:cyclone', 'не сформирован', 'сформирован', 'proc:cyclone', 'организованное движение достигло испытательного предела', 'self.v >= self.wind_limit', 1, 'world:dynamics/dk2wx/10'),
  ('obj:anticyclone', 'не сформирован', 'сформирован', 'proc:anticyclone', 'нисходящее движение достигло испытательного предела', 'self.v >= self.down_limit', 1, 'world:dynamics/dk2wx/10'),
  ('obj:hurricane', 'слабый', 'усилившийся', 'proc:hurricane', 'скорость достигла испытательного предела при усиливающей обратной связи', 'self.v >= self.wind_limit', 0, 'world:dynamics/dk2wx/10'),
  ('obj:tornado', 'не сформирован', 'сформирован', 'proc:tornado', 'скорость вихря достигла испытательного предела', 'self.v >= self.wind_limit', 0, 'world:dynamics/dk2wx/10');

-- Сцены: все числа являются входами испытания, а не постоянными параметрами мира.
-- php Rita/tools/dynamics.php --process=proc:breeze --env=exec:earth_surface --roles=agent:obj:pressure,object:obj:breeze,medium:obj:atmosphere --set=agent.dp:10,medium.k:0.01,object.v:0,object.wind_limit:1
-- php Rita/tools/dynamics.php --process=proc:breeze --env=exec:moon_surface --roles=agent:obj:pressure,object:obj:breeze,medium:obj:atmosphere --set=agent.dp:10,medium.k:0.01,object.v:0,object.wind_limit:1
-- Те же две команды применимы к остальным процессам с их входами:
-- monsoon: agent.season_rate:1,medium.k:0,object.phase:0,object.season_limit:2
-- cyclone: agent.dp:10,medium.k:0.01,object.v:0,object.wind_limit:1
-- anticyclone: agent.dp:10,medium.k:0.01,object.v:0,object.down_limit:1
-- hurricane/tornado: object.v:1,object.feedback_rate:0.2,object.wind_limit:2
-- Недостаёт численных параметров реальных бриза, муссона, циклонов и вихрей:
-- градиента давления, коэффициента среды, начальной скорости и порогов конкретного явления.
