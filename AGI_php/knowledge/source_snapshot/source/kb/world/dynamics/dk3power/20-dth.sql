-- Возобновляемая энергетика: ветер, солнечный свет, приливы и геотермальное тепло.
-- Числа установок не заданы: площадь, скорость потока, температура, КПД и мощность
-- источника являются входами сцены. Метка строк: world:dynamics/dk3power/20.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk3power/20';
DELETE FROM rita_process_role WHERE process IN ('proc:wind_station_generation', 'proc:solar_station_generation', 'proc:tidal_station_generation', 'proc:geothermal_station_generation');
DELETE FROM rita_process_rule WHERE process IN ('proc:wind_station_generation', 'proc:solar_station_generation', 'proc:tidal_station_generation', 'proc:geothermal_station_generation');
DELETE FROM rita_process_trigger WHERE process IN ('proc:wind_station_generation', 'proc:solar_station_generation', 'proc:tidal_station_generation', 'proc:geothermal_station_generation');
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3power/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3power/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3power/20';
DELETE FROM rita_param_sym WHERE sym IN ('A', 'v', 'P_wind', 'P_tidal');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:wind_station_generation', 'выработка энергии ветровой станцией', 'electric', 'движение воздуха передаёт кинетическую мощность турбине, турбина и генератор превращают её в электрическую мощность; результат зависит от скорости ветра и плотности среды', 'world:dynamics/dk3power/20'),
  ('proc:solar_station_generation', 'выработка энергии солнечной станцией', 'electric', 'световая мощность, падающая на солнечную панель, превращается в электрическую с КПД панели; источник зависит от освещённости', 'world:dynamics/dk3power/20'),
  ('proc:tidal_station_generation', 'выработка энергии приливной станцией', 'electric', 'движение приливной воды передаёт мощность турбине и генератору; доступная мощность задаётся расходом и перепадом уровня', 'world:dynamics/dk3power/20'),
  ('proc:geothermal_station_generation', 'выработка энергии геотермальной станцией', 'electric', 'тепло недр передаётся рабочему телу, турбине и генератору; доступная тепловая мощность и КПД задаются источником и установкой', 'world:dynamics/dk3power/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:wind_station_generation', 'agent', 'obj:wind', 'ветер'),
  ('proc:wind_station_generation', 'tool', 'obj:turbine', 'ветровая турбина'),
  ('proc:wind_station_generation', 'object', 'obj:generator', 'генератор'),
  ('proc:wind_station_generation', 'medium', 'obj:power_plant', 'ветровая станция'),
  ('proc:solar_station_generation', 'agent', 'obj:sun', 'солнечный свет'),
  ('proc:solar_station_generation', 'tool', 'obj:solar_battery', 'солнечная панель'),
  ('proc:solar_station_generation', 'medium', 'obj:power_plant', 'солнечная станция'),
  ('proc:tidal_station_generation', 'agent', 'obj:water', 'приливная вода'),
  ('proc:tidal_station_generation', 'tool', 'obj:turbine', 'приливная турбина'),
  ('proc:tidal_station_generation', 'object', 'obj:generator', 'генератор'),
  ('proc:tidal_station_generation', 'medium', 'obj:power_plant', 'приливная станция'),
  ('proc:geothermal_station_generation', 'agent', 'obj:heat', 'геотермальное тепло'),
  ('proc:geothermal_station_generation', 'tool', 'obj:turbine', 'геотермальная турбина'),
  ('proc:geothermal_station_generation', 'object', 'obj:generator', 'генератор'),
  ('proc:geothermal_station_generation', 'medium', 'obj:power_plant', 'геотермальная станция');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:wind_station_generation', 1, 'agent.P_wind', 'exec.rho * agent.A * agent.v ^ 3 / 2', 'Вт', 'кинетическая мощность потока воздуха P = rho*A*v^3/2; плотность берётся из среды исполнения; источник: закон мощности потока, учебник физики'),
  ('proc:wind_station_generation', 2, 'tool.P_out', 'agent.P_wind * tool.eta', 'Вт', 'механическая мощность турбины равна мощности потока, умноженной на КПД; источник: law:efficiency'),
  ('proc:wind_station_generation', 3, 'object.P_in', 'tool.P_out', 'Вт', 'вал турбины передаёт мощность генератору; источник: law:energy_conservation'),
  ('proc:wind_station_generation', 4, 'object.P_out', 'object.P_in * object.eta', 'Вт', 'генератор превращает механическую мощность в электрическую; источник: law:efficiency'),
  ('proc:wind_station_generation', 5, 'medium.P_out', 'object.P_out', 'Вт', 'станция выдаёт электрическую мощность генератора; источник: law:energy_conservation'),
  ('proc:solar_station_generation', 1, 'tool.P_out', 'agent.P_light * tool.eta', 'Вт', 'электрическая мощность панели равна падающей световой мощности, умноженной на КПД; источник: proc:solar_panel_transformation и law:efficiency'),
  ('proc:solar_station_generation', 2, 'medium.P_out', 'tool.P_out', 'Вт', 'солнечная станция выдаёт мощность панели; источник: law:energy_conservation'),
  ('proc:tidal_station_generation', 1, 'agent.P_tidal', 'agent.rho * exec.g * agent.h * agent.flow', 'Вт', 'мощность потока воды P = rho*g*h*Q; источник: закон сохранения энергии и определение мощности'),
  ('proc:tidal_station_generation', 2, 'tool.P_out', 'agent.P_tidal * tool.eta', 'Вт', 'турбина получает доступную мощность потока с учётом КПД; источник: law:efficiency'),
  ('proc:tidal_station_generation', 3, 'object.P_in', 'tool.P_out', 'Вт', 'турбина передаёт механическую мощность генератору; источник: law:energy_conservation'),
  ('proc:tidal_station_generation', 4, 'object.P_out', 'object.P_in * object.eta', 'Вт', 'генератор превращает механическую мощность в электрическую; источник: law:efficiency'),
  ('proc:tidal_station_generation', 5, 'medium.P_out', 'object.P_out', 'Вт', 'приливная станция выдаёт электрическую мощность; источник: law:energy_conservation'),
  ('proc:geothermal_station_generation', 1, 'tool.P_out', 'agent.P_heat * tool.eta', 'Вт', 'механическая мощность цикла определяется доступной тепловой мощностью и КПД; источник: law:efficiency'),
  ('proc:geothermal_station_generation', 2, 'object.P_in', 'tool.P_out', 'Вт', 'турбина передаёт механическую мощность генератору; источник: law:energy_conservation'),
  ('proc:geothermal_station_generation', 3, 'object.P_out', 'object.P_in * object.eta', 'Вт', 'генератор превращает механическую мощность в электрическую; источник: law:efficiency'),
  ('proc:geothermal_station_generation', 4, 'medium.P_out', 'object.P_out', 'Вт', 'геотермальная станция выдаёт электрическую мощность; источник: law:energy_conservation');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:wind_station_generation', 1, 'medium.P_out > 0', 'medium', 'вырабатывает ток', '', 1, 'ветровая станция вырабатывает {medium.P_out} Вт при скорости ветра {agent.v} м/с'),
  ('proc:solar_station_generation', 1, 'medium.P_out > 0', 'medium', 'вырабатывает ток', '', 1, 'солнечная станция вырабатывает {medium.P_out} Вт при световой мощности {agent.P_light} Вт'),
  ('proc:tidal_station_generation', 1, 'medium.P_out > 0', 'medium', 'вырабатывает ток', '', 1, 'приливная станция вырабатывает {medium.P_out} Вт при перепаде {agent.h} м'),
  ('proc:geothermal_station_generation', 1, 'medium.P_out > 0', 'medium', 'вырабатывает ток', '', 1, 'геотермальная станция вырабатывает {medium.P_out} Вт из тепловой мощности источника');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:wind_station_generation', 'is_a', 'proc:a_transformation', 'энергия движения воздуха превращается в электрическую', 'world:dynamics/dk3power/20'),
  ('proc:wind_station_generation', 'is_a', 'proc:a_transfer', 'ветер передаёт энергию турбине и генератору', 'world:dynamics/dk3power/20'),
  ('proc:wind_station_generation', 'concept', 'obj:power_plant', 'ветровая станция является электростанцией', 'world:dynamics/dk3power/20'),
  ('proc:wind_station_generation', 'law', 'law:energy_conservation', 'энергия сохраняется при превращении', 'world:dynamics/dk3power/20'),
  ('proc:wind_station_generation', 'enables', 'proc:generator_transformation', 'турбина приводит генератор', 'world:dynamics/dk3power/20'),
  ('proc:solar_station_generation', 'is_a', 'proc:a_transformation', 'энергия света превращается в электрическую', 'world:dynamics/dk3power/20'),
  ('proc:solar_station_generation', 'concept', 'obj:power_plant', 'солнечная станция является электростанцией', 'world:dynamics/dk3power/20'),
  ('proc:solar_station_generation', 'law', 'law:energy_conservation', 'энергия сохраняется при превращении', 'world:dynamics/dk3power/20'),
  ('proc:solar_station_generation', 'enables', 'proc:solar_panel_transformation', 'станция использует превращение в панели', 'world:dynamics/dk3power/20'),
  ('proc:tidal_station_generation', 'is_a', 'proc:a_transformation', 'энергия приливной воды превращается в электрическую', 'world:dynamics/dk3power/20'),
  ('proc:tidal_station_generation', 'is_a', 'proc:a_transfer', 'вода передаёт энергию турбине', 'world:dynamics/dk3power/20'),
  ('proc:tidal_station_generation', 'concept', 'obj:power_plant', 'приливная станция является электростанцией', 'world:dynamics/dk3power/20'),
  ('proc:tidal_station_generation', 'law', 'law:energy_conservation', 'энергия сохраняется при превращении', 'world:dynamics/dk3power/20'),
  ('proc:tidal_station_generation', 'enables', 'proc:generator_transformation', 'турбина приводит генератор', 'world:dynamics/dk3power/20'),
  ('proc:geothermal_station_generation', 'is_a', 'proc:a_transformation', 'тепловая энергия недр превращается в электрическую', 'world:dynamics/dk3power/20'),
  ('proc:geothermal_station_generation', 'concept', 'obj:power_plant', 'геотермальная станция является электростанцией', 'world:dynamics/dk3power/20'),
  ('proc:geothermal_station_generation', 'law', 'law:energy_conservation', 'энергия сохраняется при превращении', 'world:dynamics/dk3power/20'),
  ('proc:geothermal_station_generation', 'enables', 'proc:generator_transformation', 'турбина приводит генератор', 'world:dynamics/dk3power/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:wind_station_generation', 'proc:a_transfer', 'agent.q', 'agent.P_wind', 'world:dynamics/dk3power/20'),
  ('proc:wind_station_generation', 'proc:a_transformation', 'object.q', 'medium.P_out', 'world:dynamics/dk3power/20'),
  ('proc:solar_station_generation', 'proc:a_transformation', 'object.q', 'medium.P_out', 'world:dynamics/dk3power/20'),
  ('proc:tidal_station_generation', 'proc:a_transfer', 'agent.q', 'agent.P_tidal', 'world:dynamics/dk3power/20'),
  ('proc:tidal_station_generation', 'proc:a_transformation', 'object.q', 'medium.P_out', 'world:dynamics/dk3power/20'),
  ('proc:geothermal_station_generation', 'proc:a_transformation', 'object.q', 'medium.P_out', 'world:dynamics/dk3power/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:wind_turbine', 'не работает', 'вращается', 'proc:wind_station_generation', 'мощность ветрового потока и КПД положительны', 'self.P_wind > 0', 1, 'world:dynamics/dk3power/20'),
  ('obj:solar_battery', 'не освещена', 'вырабатывает ток', 'proc:solar_station_generation', 'падающая световая мощность положительна', 'self.P_light > 0', 1, 'world:dynamics/dk3power/20');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('A', 'swept_area', 'площадь ометания', 'м^2', 1),
  ('v', 'flow_speed', 'скорость потока', 'м/с', 1),
  ('P_wind', 'wind_power', 'мощность ветрового потока', 'Вт', 1),
  ('P_tidal', 'tidal_power', 'мощность приливного потока', 'Вт', 1),
  ('P_heat', 'heat_power', 'тепловая мощность источника', 'Вт', 1);

-- Один и тот же набор входов проверяет зависимость от среды: на Луне rho = 0,
-- поэтому воздушная мощность ветра исчезает; остальные источники зависят от входов сцены.
-- php Rita/tools/dynamics.php --process=proc:wind_station_generation --env=exec:earth_surface --roles=agent:obj:wind,tool:obj:turbine,object:obj:generator,medium:obj:power_plant --set=agent.A:100,agent.v:10,tool.eta:0.4,object.eta:0.9
-- php Rita/tools/dynamics.php --process=proc:wind_station_generation --env=exec:moon_surface --roles=agent:obj:wind,tool:obj:turbine,object:obj:generator,medium:obj:power_plant --set=agent.A:100,agent.v:10,tool.eta:0.4,object.eta:0.9
-- php Rita/tools/dynamics.php --process=proc:solar_station_generation --env=exec:earth_surface --roles=agent:obj:sun,tool:obj:solar_battery,medium:obj:power_plant --set=agent.P_light:1000,tool.eta:0.2
-- php Rita/tools/dynamics.php --process=proc:solar_station_generation --env=exec:moon_surface --roles=agent:obj:sun,tool:obj:solar_battery,medium:obj:power_plant --set=agent.P_light:1000,tool.eta:0.2
-- php Rita/tools/dynamics.php --process=proc:tidal_station_generation --env=exec:earth_surface --roles=agent:obj:water,tool:obj:turbine,object:obj:generator,medium:obj:power_plant --set=agent.rho:1000,agent.h:2,agent.flow:10,tool.eta:0.8,object.eta:0.9
-- php Rita/tools/dynamics.php --process=proc:tidal_station_generation --env=exec:moon_surface --roles=agent:obj:water,tool:obj:turbine,object:obj:generator,medium:obj:power_plant --set=agent.rho:1000,agent.h:2,agent.flow:10,tool.eta:0.8,object.eta:0.9
-- php Rita/tools/dynamics.php --process=proc:geothermal_station_generation --env=exec:earth_surface --roles=agent:obj:heat,tool:obj:turbine,object:obj:generator,medium:obj:power_plant --set=agent.P_heat:1000000,tool.eta:0.3,object.eta:0.9
-- php Rita/tools/dynamics.php --process=proc:geothermal_station_generation --env=exec:moon_surface --roles=agent:obj:heat,tool:obj:turbine,object:obj:generator,medium:obj:power_plant --set=agent.P_heat:1000000,tool.eta:0.3,object.eta:0.9
