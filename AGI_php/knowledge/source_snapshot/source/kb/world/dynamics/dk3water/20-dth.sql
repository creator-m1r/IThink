-- Динамика морей и океанов: волны, шторм, цунами, морские течения.
-- Приливы и отливы определены владельцем proc:tide_cycle и proc:ebb_cycle;
-- здесь добавлены только связи этой темы с ними.
-- Все числовые величины процессов передаются сценой через --set.
-- Метка строк: world:dynamics/dk3water/20.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk3water/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3water/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3water/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3water/20';
DELETE FROM rita_process_role WHERE process IN ('proc:sea_wave_oscillation', 'proc:storm_formation', 'proc:tsunami_spread', 'proc:ocean_current');
DELETE FROM rita_process_rule WHERE process IN ('proc:sea_wave_oscillation', 'proc:storm_formation', 'proc:tsunami_spread', 'proc:ocean_current');
DELETE FROM rita_process_trigger WHERE process IN ('proc:sea_wave_oscillation', 'proc:storm_formation', 'proc:tsunami_spread', 'proc:ocean_current');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:sea_wave_oscillation', 'колебание морской волны', 'motion', 'поверхность моря периодически отклоняется от равновесия и возвращается к нему; возмущение распространяется по воде', 'world:dynamics/dk3water/20'),
  ('proc:storm_formation', 'образование шторма', 'motion', 'поступление энергии от сильного ветра накапливает энергию морского волнения до порога шторма', 'world:dynamics/dk3water/20'),
  ('proc:tsunami_spread', 'распространение цунами', 'motion', 'длинная волна, возникшая после подводного возмущения, распространяется по океану и достигает берега', 'world:dynamics/dk3water/20'),
  ('proc:ocean_current', 'морское течение', 'motion', 'водная масса перемещается в заданном направлении по морю или океану', 'world:dynamics/dk3water/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:sea_wave_oscillation', 'object', 'obj:sea_wave', 'морская волна'),
  ('proc:sea_wave_oscillation', 'medium', 'obj:sea', 'море'),
  ('proc:storm_formation', 'agent', 'obj:wind', 'ветер'),
  ('proc:storm_formation', 'object', 'obj:sea_storm', 'шторм'),
  ('proc:storm_formation', 'medium', 'obj:ocean', 'океан'),
  ('proc:tsunami_spread', 'agent', 'obj:earthquake', 'подводное возмущение'),
  ('proc:tsunami_spread', 'object', 'obj:tsunami', 'цунами'),
  ('proc:tsunami_spread', 'medium', 'obj:ocean', 'океан'),
  ('proc:ocean_current', 'object', 'obj:sea_current', 'морское течение'),
  ('proc:ocean_current', 'medium', 'obj:ocean', 'океан');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:sea_wave_oscillation', 1, 'object.phase', 'object.phase + object.rate * dt', 'с', 'фаза колебания меняется с заданной скоростью; периодическое движение описывается кинематикой колебаний'),
  ('proc:storm_formation', 1, 'object.energy', 'object.energy + agent.inflow * dt', 'Дж', 'энергия морского волнения накапливается при притоке энергии от ветра; уравнение баланса энергии'),
  ('proc:tsunami_spread', 1, 'object.distance', 'object.distance + object.speed * dt', 'м', 'волна проходит расстояние со скоростью распространения; определение скорости'),
  ('proc:ocean_current', 1, 'object.x', 'object.x + object.v * dt', 'м', 'положение водной массы меняется на скорость за время; кинематическое определение скорости');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:sea_wave_oscillation', 1, 'object.phase >= object.period', 'object', 'завершила цикл', '', 1, 'морская волна завершила цикл колебания: фаза {object.phase} достигла периода {object.period}'),
  ('proc:storm_formation', 1, 'object.energy > object.limit', 'object', 'шторм', '', 1, 'энергия волнения {object.energy} Дж превысила порог шторма {object.limit} Дж'),
  ('proc:tsunami_spread', 1, 'object.distance >= object.coast_distance', 'object', 'достигло берега', '', 1, 'цунами прошло {object.distance} м и достигло берега на расстоянии {object.coast_distance} м'),
  ('proc:ocean_current', 1, 'object.x >= object.limit', 'object', 'достигло участка', '', 1, 'морское течение прошло {object.x} м и достигло границы участка {object.limit} м');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:sea_wave_oscillation', 'is_a', 'proc:a_oscillation', 'волна повторно отклоняется от равновесия', 'world:dynamics/dk3water/20'),
  ('proc:sea_wave_oscillation', 'is_a', 'proc:a_spread', 'возмущение распространяется по морю', 'world:dynamics/dk3water/20'),
  ('proc:sea_wave_oscillation', 'is_a', 'proc:a_threshold', 'завершение периода отмечает порог цикла', 'world:dynamics/dk3water/20'),
  ('proc:sea_wave_oscillation', 'concept', 'obj:sea_wave', 'морская волна называет колебательное движение воды', 'world:dynamics/dk3water/20'),
  ('proc:storm_formation', 'is_a', 'proc:a_accumulation', 'энергия волнения накапливается при притоке от ветра', 'world:dynamics/dk3water/20'),
  ('proc:storm_formation', 'is_a', 'proc:a_threshold', 'накопленная энергия переходит порог шторма', 'world:dynamics/dk3water/20'),
  ('proc:storm_formation', 'concept', 'obj:sea_storm', 'шторм называет сильное морское волнение', 'world:dynamics/dk3water/20'),
  ('proc:storm_formation', 'causes', 'proc:sea_wave_oscillation', 'ветер создаёт и усиливает морское волнение', 'world:dynamics/dk3water/20'),
  ('proc:tsunami_spread', 'is_a', 'proc:a_spread', 'волна распространяется по океану от источника к берегу', 'world:dynamics/dk3water/20'),
  ('proc:tsunami_spread', 'is_a', 'proc:a_threshold', 'достижение берега является пространственным порогом', 'world:dynamics/dk3water/20'),
  ('proc:tsunami_spread', 'is_a', 'proc:a_accumulation', 'пройденное расстояние накапливается со временем', 'world:dynamics/dk3water/20'),
  ('proc:tsunami_spread', 'concept', 'obj:tsunami', 'цунами называет длинную морскую волну', 'world:dynamics/dk3water/20'),
  ('proc:earthquake_failure', 'causes', 'proc:tsunami_spread', 'подводное землетрясение может породить цунами', 'world:dynamics/dk3water/20'),
  ('proc:ocean_current', 'is_a', 'proc:a_motion', 'водная масса перемещается в пространстве', 'world:dynamics/dk3water/20'),
  ('proc:ocean_current', 'is_a', 'proc:a_transfer', 'течение переносит воду и энергию по океану', 'world:dynamics/dk3water/20'),
  ('proc:ocean_current', 'is_a', 'proc:a_threshold', 'течение достигает границы участка', 'world:dynamics/dk3water/20'),
  ('proc:ocean_current', 'concept', 'obj:sea_current', 'морское течение называет направленное движение воды', 'world:dynamics/dk3water/20'),
  ('proc:tide_cycle', 'causes', 'proc:ebb_cycle', 'подъём уровня воды сменяется отливом', 'world:dynamics/dk3water/20'),
  ('proc:tide_cycle', 'is_a', 'proc:a_oscillation', 'уровень моря периодически отклоняется и возвращается', 'world:dynamics/dk3water/20'),
  ('proc:ebb_cycle', 'is_a', 'proc:a_depletion', 'при отливе уровень воды убывает', 'world:dynamics/dk3water/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:sea_wave_oscillation', 'proc:a_oscillation', 'object.q', 'object.phase', 'world:dynamics/dk3water/20'),
  ('proc:storm_formation', 'proc:a_accumulation', 'object.q', 'object.energy', 'world:dynamics/dk3water/20'),
  ('proc:storm_formation', 'proc:a_accumulation', 'object.inflow', 'agent.inflow', 'world:dynamics/dk3water/20'),
  ('proc:tsunami_spread', 'proc:a_spread', 'object.q', 'object.distance', 'world:dynamics/dk3water/20'),
  ('proc:ocean_current', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dk3water/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:sea_wave', 'покой', 'колебание', 'proc:sea_wave_oscillation', 'волна получила возмущение и начала колебаться', 'self.rate > 0', 1, 'world:dynamics/dk3water/20'),
  ('obj:sea_storm', 'спокойное море', 'шторм', 'proc:storm_formation', 'энергия морского волнения превысила порог шторма', 'self.energy > self.limit', 1, 'world:dynamics/dk3water/20'),
  ('obj:tsunami', 'в открытом океане', 'у берега', 'proc:tsunami_spread', 'волна достигла береговой линии', 'self.distance >= self.coast_distance', 0, 'world:dynamics/dk3water/20'),
  ('obj:sea_current', 'покой', 'движение', 'proc:ocean_current', 'скорость течения стала положительной', 'self.v > 0', 1, 'world:dynamics/dk3water/20');

-- Испытания: каждое количественное описание прогоняется на поверхности Земли и Луны.
-- php Rita/tools/dynamics.php --process=proc:sea_wave_oscillation --env=exec:earth_surface --roles=object:obj:sea_wave,medium:obj:sea --set=object.phase:0,object.rate:2,object.period:5
-- php Rita/tools/dynamics.php --process=proc:sea_wave_oscillation --env=exec:moon_surface --roles=object:obj:sea_wave,medium:obj:sea --set=object.phase:0,object.rate:2,object.period:5
-- php Rita/tools/dynamics.php --process=proc:storm_formation --env=exec:earth_surface --roles=agent:obj:wind,object:obj:sea_storm,medium:obj:ocean --set=object.energy:0,agent.inflow:3,object.limit:10
-- php Rita/tools/dynamics.php --process=proc:storm_formation --env=exec:moon_surface --roles=agent:obj:wind,object:obj:sea_storm,medium:obj:ocean --set=object.energy:0,agent.inflow:3,object.limit:10
-- php Rita/tools/dynamics.php --process=proc:tsunami_spread --env=exec:earth_surface --roles=agent:obj:earthquake,object:obj:tsunami,medium:obj:ocean --set=object.distance:0,object.speed:4,object.coast_distance:10
-- php Rita/tools/dynamics.php --process=proc:tsunami_spread --env=exec:moon_surface --roles=agent:obj:earthquake,object:obj:tsunami,medium:obj:ocean --set=object.distance:0,object.speed:4,object.coast_distance:10
-- php Rita/tools/dynamics.php --process=proc:ocean_current --env=exec:earth_surface --roles=object:obj:sea_current,medium:obj:ocean --set=object.x:0,object.v:3,object.limit:10
-- php Rita/tools/dynamics.php --process=proc:ocean_current --env=exec:moon_surface --roles=object:obj:sea_current,medium:obj:ocean --set=object.x:0,object.v:3,object.limit:10
