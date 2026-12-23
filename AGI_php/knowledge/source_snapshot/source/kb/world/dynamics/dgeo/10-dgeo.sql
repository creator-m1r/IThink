-- Динамика географии: круговорот воды и погода.
-- Источники описаний: БРЭ, статьи «Круговорот воды», «Облако», «Осадки»,
-- «Ветер», «Гроза», «Туман», «Роса», «Град»; школьные учебники географии.
-- Метка файла: world:dynamics/dgeo/10.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dgeo/10';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dgeo/10';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dgeo/10';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dgeo/10';
DELETE FROM rita_process WHERE source = 'world:dynamics/dgeo/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dgeo/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dgeo/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dgeo/10';
DELETE FROM rita_process_role WHERE process IN ('proc:water_cycle', 'proc:vapor_rise', 'proc:cloud_condensation', 'proc:precipitation_weather', 'proc:surface_runoff', 'proc:wind_equilibrium', 'proc:thunderstorm_threshold', 'proc:rainfall', 'proc:snowfall', 'proc:hailfall', 'proc:dew_formation', 'proc:fog_formation');
DELETE FROM rita_process_rule WHERE process IN ('proc:water_cycle', 'proc:vapor_rise', 'proc:cloud_condensation', 'proc:precipitation_weather', 'proc:surface_runoff', 'proc:wind_equilibrium', 'proc:thunderstorm_threshold', 'proc:rainfall', 'proc:snowfall', 'proc:hailfall', 'proc:dew_formation', 'proc:fog_formation');
DELETE FROM rita_process_trigger WHERE process IN ('proc:water_cycle', 'proc:vapor_rise', 'proc:cloud_condensation', 'proc:precipitation_weather', 'proc:surface_runoff', 'proc:wind_equilibrium', 'proc:thunderstorm_threshold', 'proc:rainfall', 'proc:snowfall', 'proc:hailfall', 'proc:dew_formation', 'proc:fog_formation');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:water_cycle', 'object', 'круговорот', 'водный', '', 'm', 'kb', 'world:dynamics/dgeo/10', 'kb', NULL);
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:water_cycle', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dgeo/10', 'kb');
REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:water_cycle', 1, 'essential', 'is_a', 'obj:process', 'круговорот воды — непрерывное перемещение воды между поверхностью Земли, сушей и атмосферой через испарение, конденсацию, осадки и сток', 'world:dynamics/dgeo/10 — БРЭ, статья «Круговорот воды»');
REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geography', 'obj:water_cycle', 'world:dynamics/dgeo/10');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES ('proc:water_cycle', 'круговорот воды', 'motion', 'вода проходит через испарение, подъём пара, конденсацию, осадки и сток, после чего снова испаряется', 'world:dynamics/dgeo/10'),
  ('proc:vapor_rise', 'подъём пара', 'motion', 'водяной пар перемещается вверх в атмосфере', 'world:dynamics/dgeo/10'),
  ('proc:cloud_condensation', 'конденсация в облака', 'phase', 'водяной пар превращается в мелкие капли воды или кристаллы льда и образует облако', 'world:dynamics/dgeo/10'),
  ('proc:precipitation_weather', 'осадки', 'motion', 'вода возвращается из облака на поверхность в виде дождя, снега или града', 'world:dynamics/dgeo/10'),
  ('proc:surface_runoff', 'сток', 'motion', 'вода после осадков течёт по поверхности к водоёмам', 'world:dynamics/dgeo/10'),
  ('proc:rainfall', 'дождь', 'motion', 'капли жидкой воды выпадают из облака', 'world:dynamics/dgeo/10'),
  ('proc:snowfall', 'снегопад', 'motion', 'ледяные кристаллы выпадают из облака', 'world:dynamics/dgeo/10'),
  ('proc:hailfall', 'выпадение града', 'motion', 'куски льда выпадают из мощного облака', 'world:dynamics/dgeo/10'),
  ('proc:dew_formation', 'образование росы', 'phase', 'водяной пар конденсируется на охлаждённой поверхности', 'world:dynamics/dgeo/10'),
  ('proc:fog_formation', 'образование тумана', 'phase', 'водяной пар конденсируется в капли в приземном воздухе', 'world:dynamics/dgeo/10'),
  ('proc:wind_equilibrium', 'ветер из-за разности давления', 'motion', 'воздух движется от области высокого давления к области низкого, уменьшая разность давления', 'world:dynamics/dgeo/10'),
  ('proc:thunderstorm_threshold', 'гроза как пробой воздуха', 'failure', 'электрическое поле в грозовом облаке достигает порога пробоя воздуха и возникает разряд', 'world:dynamics/dgeo/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES ('proc:water_cycle', 'object', 'obj:water', 'вода'),
  ('proc:water_cycle', 'medium', 'obj:atmosphere', 'атмосфера'),
  ('proc:water_cycle', 'agent', 'obj:river', 'сток'),
  ('proc:vapor_rise', 'object', 'obj:air', 'водяной пар'),
  ('proc:vapor_rise', 'medium', 'obj:atmosphere', 'атмосфера'),
  ('proc:cloud_condensation', 'object', 'obj:cloud', 'облако'),
  ('proc:cloud_condensation', 'medium', 'obj:air', 'воздух'),
  ('proc:precipitation_weather', 'object', 'obj:water', 'вода'),
  ('proc:precipitation_weather', 'medium', 'obj:cloud', 'облако'),
  ('proc:surface_runoff', 'object', 'obj:water', 'вода'),
  ('proc:surface_runoff', 'medium', 'obj:river', 'река'),
  ('proc:rainfall', 'object', 'obj:rain', 'дождь'),
  ('proc:rainfall', 'medium', 'obj:cloud', 'облако'),
  ('proc:snowfall', 'object', 'obj:snow', 'снег'),
  ('proc:snowfall', 'medium', 'obj:cloud', 'облако'),
  ('proc:hailfall', 'object', 'obj:hail', 'град'),
  ('proc:hailfall', 'medium', 'obj:cloud', 'облако'),
  ('proc:dew_formation', 'object', 'obj:dew', 'роса'),
  ('proc:dew_formation', 'medium', 'obj:air', 'воздух'),
  ('proc:fog_formation', 'object', 'obj:fog', 'туман'),
  ('proc:fog_formation', 'medium', 'obj:air', 'воздух'),
  ('proc:wind_equilibrium', 'agent', 'obj:air', 'воздух высокого давления'),
  ('proc:wind_equilibrium', 'object', 'obj:air', 'воздух низкого давления'),
  ('proc:thunderstorm_threshold', 'agent', 'obj:lightning', 'электрическое поле'),
  ('proc:thunderstorm_threshold', 'object', 'obj:air', 'воздух');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES ('proc:wind_equilibrium', 1, 'agent.p > object.p', 'object', 'движется', '', 1, 'воздух движется из области давления {agent.p} в область давления {object.p}'),
  ('proc:thunderstorm_threshold', 1, 'agent.E > object.E_break', 'object', 'пробит', '', 1, 'возникает электрический пробой воздуха: поле {agent.E} выше порога {object.E_break}');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:water_cycle', 'is_a', 'proc:a_cycle', 'последовательность возвращает воду к поверхности и снова к испарению', 'world:dynamics/dgeo/10'),
  ('proc:water_cycle', 'concept', 'obj:water_cycle', NULL, 'world:dynamics/dgeo/10'),
  ('proc:evaporation', 'is_a', 'proc:a_phase', NULL, 'world:dynamics/dgeo/10'),
  ('proc:vapor_rise', 'is_a', 'proc:a_motion', NULL, 'world:dynamics/dgeo/10'),
  ('proc:cloud_condensation', 'is_a', 'proc:a_phase', NULL, 'world:dynamics/dgeo/10'),
  ('proc:precipitation_weather', 'is_a', 'proc:a_transfer', NULL, 'world:dynamics/dgeo/10'),
  ('proc:surface_runoff', 'is_a', 'proc:a_motion', NULL, 'world:dynamics/dgeo/10'),
  ('proc:rainfall', 'is_a', 'proc:a_motion', NULL, 'world:dynamics/dgeo/10'),
  ('proc:snowfall', 'is_a', 'proc:a_motion', NULL, 'world:dynamics/dgeo/10'),
  ('proc:hailfall', 'is_a', 'proc:a_motion', NULL, 'world:dynamics/dgeo/10'),
  ('proc:dew_formation', 'is_a', 'proc:a_phase', NULL, 'world:dynamics/dgeo/10'),
  ('proc:fog_formation', 'is_a', 'proc:a_phase', NULL, 'world:dynamics/dgeo/10'),
  ('proc:wind_equilibrium', 'is_a', 'proc:a_equilibrium', 'разность давления уменьшается движением воздуха', 'world:dynamics/dgeo/10'),
  ('proc:wind_equilibrium', 'concept', 'obj:wind', NULL, 'world:dynamics/dgeo/10'),
  ('proc:thunderstorm_threshold', 'is_a', 'proc:a_threshold', 'пробой воздуха происходит после достижения порога электрического поля', 'world:dynamics/dgeo/10'),
  ('proc:thunderstorm_threshold', 'concept', 'obj:storm', NULL, 'world:dynamics/dgeo/10'),
  ('proc:evaporation', 'part_of', 'proc:water_cycle', NULL, 'world:dynamics/dgeo/10'),
  ('proc:vapor_rise', 'part_of', 'proc:water_cycle', NULL, 'world:dynamics/dgeo/10'),
  ('proc:cloud_condensation', 'part_of', 'proc:water_cycle', NULL, 'world:dynamics/dgeo/10'),
  ('proc:precipitation_weather', 'part_of', 'proc:water_cycle', NULL, 'world:dynamics/dgeo/10'),
  ('proc:surface_runoff', 'part_of', 'proc:water_cycle', NULL, 'world:dynamics/dgeo/10'),
  ('proc:surface_runoff', 'causes', 'proc:evaporation', 'вода возвращается к поверхности испарения', 'world:dynamics/dgeo/10'),
  ('proc:evaporation', 'causes', 'proc:vapor_rise', NULL, 'world:dynamics/dgeo/10'),
  ('proc:vapor_rise', 'causes', 'proc:cloud_condensation', NULL, 'world:dynamics/dgeo/10'),
  ('proc:cloud_condensation', 'causes', 'proc:precipitation_weather', NULL, 'world:dynamics/dgeo/10'),
  ('proc:precipitation_weather', 'causes', 'proc:surface_runoff', NULL, 'world:dynamics/dgeo/10'),
  ('proc:rainfall', 'is_a', 'proc:precipitation_weather', NULL, 'world:dynamics/dgeo/10'),
  ('proc:snowfall', 'is_a', 'proc:precipitation_weather', NULL, 'world:dynamics/dgeo/10'),
  ('proc:hailfall', 'is_a', 'proc:precipitation_weather', NULL, 'world:dynamics/dgeo/10'),
  ('proc:evaporation', 'opposite', 'proc:cloud_condensation', NULL, 'world:dynamics/dgeo/10'),
  ('proc:cloud_condensation', 'opposite', 'proc:evaporation', NULL, 'world:dynamics/dgeo/10'),
  ('proc:cloud_condensation', 'enables', 'proc:rainfall', NULL, 'world:dynamics/dgeo/10'),
  ('proc:cloud_condensation', 'enables', 'proc:snowfall', NULL, 'world:dynamics/dgeo/10'),
  ('proc:cloud_condensation', 'enables', 'proc:hailfall', NULL, 'world:dynamics/dgeo/10'),
  ('proc:wind_equilibrium', 'law', 'law:pressure', 'давление связано с силой на площадь; источник закона хранится в картине мира', 'world:dynamics/dgeo/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:water_cycle', 'proc:a_cycle', 'object.flow', 'object.flow', 'world:dynamics/dgeo/10'),
  ('proc:wind_equilibrium', 'proc:a_equilibrium', 'object.q', 'object.p', 'world:dynamics/dgeo/10'),
  ('proc:thunderstorm_threshold', 'proc:a_threshold', 'object.q', 'object.E', 'world:dynamics/dgeo/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:water', 'жидкость', 'пар', 'proc:evaporation', 'поверхность воды получает тепло и вода испаряется', '', 1, 'world:dynamics/dgeo/10'),
  ('obj:water', 'пар', 'жидкость', 'proc:cloud_condensation', 'водяной пар охлаждается и конденсируется', '', 1, 'world:dynamics/dgeo/10'),
  ('obj:water', 'жидкость', 'сток', 'proc:surface_runoff', 'вода выпала на поверхность и течёт к водоёму', '', 0, 'world:dynamics/dgeo/10');
