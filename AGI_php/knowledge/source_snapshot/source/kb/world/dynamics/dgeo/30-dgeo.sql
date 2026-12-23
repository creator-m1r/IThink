-- Динамика географии: движение плит, недра Земли, сутки, времена года и приливы.
-- Источники описаний: БРЭ и школьные учебники географии, геологии и астрономии.
-- Численные входы сцен передаются через --set; неподтверждённые постоянные не записываются.
-- Метка строк: world:dynamics/dgeo/30.

DELETE FROM rita_process WHERE source = 'world:dynamics/dgeo/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dgeo/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dgeo/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dgeo/30';
DELETE FROM rita_process_role WHERE process IN (
  'proc:plate_motion', 'proc:stress_accumulation', 'proc:earthquake_failure',
  'proc:volcanic_eruption', 'proc:geyser_eruption', 'proc:day_night_cycle',
  'proc:season_cycle', 'proc:tide_cycle', 'proc:ebb_cycle'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:stress_accumulation', 'proc:earthquake_failure', 'proc:volcanic_eruption',
  'proc:geyser_eruption', 'proc:day_night_cycle', 'proc:season_cycle', 'proc:tide_cycle'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:stress_accumulation', 'proc:earthquake_failure', 'proc:volcanic_eruption',
  'proc:geyser_eruption', 'proc:day_night_cycle', 'proc:season_cycle', 'proc:tide_cycle'
);

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:plate_motion', 'движение литосферных плит', 'motion', 'литосферные плиты медленно перемещаются относительно друг друга под действием процессов в недрах Земли', 'world:dynamics/dgeo/30'),
  ('proc:stress_accumulation', 'накопление тектонического напряжения', 'load', 'движение плит накапливает напряжение в породах до достижения предела разрыва', 'world:dynamics/dgeo/30'),
  ('proc:earthquake_failure', 'землетрясение', 'failure', 'при превышении предела напряжения породы смещаются и высвобождают накопленную энергию', 'world:dynamics/dgeo/30'),
  ('proc:volcanic_eruption', 'извержение вулкана', 'failure', 'давление магмы и газов достигает предела, после чего лава, пепел и газы выходят через вулкан', 'world:dynamics/dgeo/30'),
  ('proc:geyser_eruption', 'извержение гейзера', 'motion', 'нагрев подземной воды и давление пара достигают условия выброса воды и пара', 'world:dynamics/dgeo/30'),
  ('proc:day_night_cycle', 'смена дня и ночи', 'motion', 'вращение Земли вокруг оси поочерёдно подставляет стороны планеты к Солнцу и от Солнца', 'world:dynamics/dgeo/30'),
  ('proc:season_cycle', 'смена времён года', 'motion', 'обращение Земли вокруг Солнца при наклоне оси меняет освещённость полушарий и возвращает сезоны циклом', 'world:dynamics/dgeo/30'),
  ('proc:tide_cycle', 'приливы и отливы', 'motion', 'притяжение Луны периодически меняет уровень воды у берегов; подъём сменяется отливом', 'world:dynamics/dgeo/30'),
  ('proc:ebb_cycle', 'отлив', 'motion', 'уровень воды понижается после прилива под действием периодического движения воды', 'world:dynamics/dgeo/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:plate_motion', 'agent', 'obj:earth', 'Земля'), ('proc:plate_motion', 'object', 'obj:lithosphere', 'литосферная плита'),
  ('proc:stress_accumulation', 'agent', 'obj:lithosphere', 'движущаяся плита'), ('proc:stress_accumulation', 'object', 'obj:rock', 'порода в зоне контакта'),
  ('proc:earthquake_failure', 'agent', 'obj:lithosphere', 'напряжённая литосфера'), ('proc:earthquake_failure', 'object', 'obj:earthquake', 'землетрясение'),
  ('proc:volcanic_eruption', 'agent', 'obj:magma', 'магма и газы'), ('proc:volcanic_eruption', 'object', 'obj:volcano', 'вулкан'),
  ('proc:geyser_eruption', 'agent', 'obj:water', 'подземная вода'), ('proc:geyser_eruption', 'object', 'obj:geyser', 'гейзер'),
  ('proc:day_night_cycle', 'agent', 'obj:earth', 'вращающаяся Земля'), ('proc:day_night_cycle', 'object', 'obj:day', 'освещённая сторона'),
  ('proc:season_cycle', 'agent', 'obj:earth', 'Земля на орбите'), ('proc:season_cycle', 'object', 'obj:season', 'время года'),
  ('proc:tide_cycle', 'agent', 'obj:moon', 'Луна'), ('proc:tide_cycle', 'object', 'obj:tide', 'прилив'),
  ('proc:ebb_cycle', 'agent', 'obj:moon', 'Луна'), ('proc:ebb_cycle', 'object', 'obj:ebb', 'отлив');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:stress_accumulation', 1, 'object.stress', 'object.stress + (object.inflow - object.outflow) * dt', 'Па', 'напряжение меняется на разность притока и разгрузки; источник — уравнение баланса величины'),
  ('proc:earthquake_failure', 1, 'object.energy', 'agent.stress', 'Дж', 'накопленная упругим деформированием энергия высвобождается при разрыве; источник — описание механизма землетрясения в геологии'),
  ('proc:volcanic_eruption', 1, 'object.pressure', 'object.pressure + object.inflow * dt', 'Па', 'давление в вулканической системе растёт с притоком магмы и газа; источник — описание вулканизма в геологии'),
  ('proc:geyser_eruption', 1, 'object.pressure', 'object.pressure + object.inflow * dt', 'Па', 'давление нагретой воды и пара растёт с притоком тепла; источник — описание гейзеров в географии'),
  ('proc:day_night_cycle', 1, 'object.phase', 'object.phase + object.rate * dt', 'условные единицы', 'фаза вращения Земли меняется со временем; причина — вращение Земли вокруг оси'),
  ('proc:season_cycle', 1, 'object.phase', 'object.phase + object.rate * dt', 'условные единицы', 'фаза годового обращения меняется со временем; причина — обращение Земли и наклон оси'),
  ('proc:tide_cycle', 1, 'object.level', 'object.level + object.rate * dt', 'м', 'уровень воды меняется периодически; причина — приливное действие притяжения Луны');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:stress_accumulation', 1, 'object.stress > object.limit', 'object', 'разорвана', 'proc:earthquake_failure', 1, 'напряжение {object.stress} Па превысило предел {object.limit} Па: начинается землетрясение'),
  ('proc:earthquake_failure', 1, 'object.energy > object.limit', 'object', 'произошло', '', 1, 'произошло землетрясение: энергия смещения превысила предел {object.limit} Дж'),
  ('proc:volcanic_eruption', 1, 'object.pressure > object.limit', 'object', 'извергается', '', 1, 'вулкан извергается: давление {object.pressure} Па превысило предел {object.limit} Па'),
  ('proc:geyser_eruption', 1, 'object.pressure > object.limit', 'object', 'извергается', '', 1, 'гейзер выбрасывает воду и пар: давление {object.pressure} Па превысило предел {object.limit} Па'),
  ('proc:day_night_cycle', 1, 'object.phase >= object.period', 'object', 'ночь наступила', '', 1, 'освещённая сторона отвернулась от Солнца: наступила ночь'),
  ('proc:season_cycle', 1, 'object.phase >= object.period', 'object', 'следующий сезон', '', 1, 'освещённость полушария изменилась: наступает следующий сезон'),
  ('proc:tide_cycle', 1, 'object.level >= object.high', 'object', 'прилив', '', 1, 'уровень воды достиг приливной отметки {object.high} м');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:plate_motion', 'is_a', 'proc:a_motion', 'плиты перемещаются относительно друг друга', 'world:dynamics/dgeo/30'),
  ('proc:plate_motion', 'concept', 'obj:lithosphere', NULL, 'world:dynamics/dgeo/30'),
  ('proc:plate_motion', 'causes', 'proc:stress_accumulation', 'движение плит на границе накапливает напряжение в породах', 'world:dynamics/dgeo/30'),
  ('proc:stress_accumulation', 'is_a', 'proc:a_accumulation', 'напряжение растёт при движении плит', 'world:dynamics/dgeo/30'),
  ('proc:stress_accumulation', 'part_of', 'proc:earthquake_failure', 'накопление предшествует разрыву', 'world:dynamics/dgeo/30'),
  ('proc:stress_accumulation', 'causes', 'proc:earthquake_failure', 'переход напряжения через предел вызывает разрыв', 'world:dynamics/dgeo/30'),
  ('proc:earthquake_failure', 'is_a', 'proc:a_failure', 'разрыв пород после превышения предела', 'world:dynamics/dgeo/30'),
  ('proc:earthquake_failure', 'concept', 'obj:earthquake', NULL, 'world:dynamics/dgeo/30'),
  ('proc:earthquake_failure', 'law', 'law:newton2', 'смещение пород и энергия связаны действием сил; источник закона хранится в картине мира', 'world:dynamics/dgeo/30'),
  ('proc:volcanic_eruption', 'is_a', 'proc:a_threshold', 'давление проходит предел выхода из вулкана', 'world:dynamics/dgeo/30'),
  ('proc:volcanic_eruption', 'concept', 'obj:volcano', NULL, 'world:dynamics/dgeo/30'),
  ('proc:geyser_eruption', 'is_a', 'proc:a_threshold', 'давление проходит предел выброса', 'world:dynamics/dgeo/30'),
  ('proc:geyser_eruption', 'concept', 'obj:geyser', NULL, 'world:dynamics/dgeo/30'),
  ('proc:day_night_cycle', 'is_a', 'proc:a_cycle', 'вращение возвращает стороны Земли к прежнему освещению', 'world:dynamics/dgeo/30'),
  ('proc:day_night_cycle', 'concept', 'obj:day', NULL, 'world:dynamics/dgeo/30'),
  ('proc:season_cycle', 'is_a', 'proc:a_cycle', 'сезоны последовательно возвращаются', 'world:dynamics/dgeo/30'),
  ('proc:season_cycle', 'concept', 'obj:season', NULL, 'world:dynamics/dgeo/30'),
  ('proc:tide_cycle', 'is_a', 'proc:a_cycle', 'подъём и спад уровня воды повторяются', 'world:dynamics/dgeo/30'),
  ('proc:tide_cycle', 'concept', 'obj:tide', NULL, 'world:dynamics/dgeo/30'),
  ('proc:tide_cycle', 'opposite', 'proc:ebb_cycle', 'прилив сменяется отливом', 'world:dynamics/dgeo/30'),
  ('proc:ebb_cycle', 'is_a', 'proc:a_cycle', 'отлив входит в повторяющийся цикл уровня воды', 'world:dynamics/dgeo/30'),
  ('proc:ebb_cycle', 'concept', 'obj:ebb', NULL, 'world:dynamics/dgeo/30'),
  ('proc:ebb_cycle', 'opposite', 'proc:tide_cycle', 'отлив сменяется приливом', 'world:dynamics/dgeo/30'),
  ('proc:tide_cycle', 'law', 'law:gravity', 'приливное действие связано с притяжением Луны; источник закона хранится в картине мира', 'world:dynamics/dgeo/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:stress_accumulation', 'proc:a_accumulation', 'object.q', 'object.stress', 'world:dynamics/dgeo/30'),
  ('proc:stress_accumulation', 'proc:a_accumulation', 'object.inflow', 'object.inflow', 'world:dynamics/dgeo/30'),
  ('proc:stress_accumulation', 'proc:a_accumulation', 'object.outflow', 'object.outflow', 'world:dynamics/dgeo/30'),
  ('proc:earthquake_failure', 'proc:a_failure', 'object.q', 'agent.stress', 'world:dynamics/dgeo/30'),
  ('proc:earthquake_failure', 'proc:a_failure', 'object.q_limit', 'object.limit', 'world:dynamics/dgeo/30'),
  ('proc:volcanic_eruption', 'proc:a_threshold', 'object.q', 'object.pressure', 'world:dynamics/dgeo/30'),
  ('proc:volcanic_eruption', 'proc:a_threshold', 'object.q_limit', 'object.limit', 'world:dynamics/dgeo/30'),
  ('proc:geyser_eruption', 'proc:a_threshold', 'object.q', 'object.pressure', 'world:dynamics/dgeo/30'),
  ('proc:geyser_eruption', 'proc:a_threshold', 'object.q_limit', 'object.limit', 'world:dynamics/dgeo/30'),
  ('proc:day_night_cycle', 'proc:a_cycle', 'object.flow', 'object.phase', 'world:dynamics/dgeo/30'),
  ('proc:season_cycle', 'proc:a_cycle', 'object.flow', 'object.phase', 'world:dynamics/dgeo/30'),
  ('proc:tide_cycle', 'proc:a_cycle', 'object.flow', 'object.level', 'world:dynamics/dgeo/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:lithosphere', 'напряжённая', 'разорванная', 'proc:earthquake_failure', 'напряжение пород превысило предел прочности', '', 0, 'world:dynamics/dgeo/30'),
  ('obj:volcano', 'спящий', 'извергающийся', 'proc:volcanic_eruption', 'давление магмы и газов превысило предел выхода', '', 1, 'world:dynamics/dgeo/30'),
  ('obj:geyser', 'спокойный', 'извергающийся', 'proc:geyser_eruption', 'давление горячей воды и пара превысило предел выброса', '', 1, 'world:dynamics/dgeo/30'),
  ('obj:day', 'день', 'ночь', 'proc:day_night_cycle', 'сторона Земли отвернулась от Солнца из-за вращения', '', 1, 'world:dynamics/dgeo/30'),
  ('obj:season', 'текущий', 'следующий', 'proc:season_cycle', 'Земля продолжила обращение вокруг Солнца при наклонённой оси', '', 1, 'world:dynamics/dgeo/30'),
  ('obj:tide', 'прилив', 'отлив', 'proc:tide_cycle', 'уровень воды после подъёма начинает понижаться под действием периодического приливного движения', '', 1, 'world:dynamics/dgeo/30');
