-- Слои динамики: станции. Источники: rita_process владельцев горения,
-- кипения и генераторного превращения; учебник физики, разделы «Мощность»,
-- «Закон сохранения энергии» и «Цепная ядерная реакция».
-- Численные КПД, расход воды, напор и критический порог задаются сценой:
-- без конкретной установки и топлива единое число было бы выдуманным.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk3power/10';
DELETE FROM rita_process_role WHERE process IN ('proc:hydroelectric_generation', 'proc:thermal_station_cycle', 'proc:nuclear_chain_reaction');
DELETE FROM rita_process_rule WHERE process IN ('proc:hydroelectric_generation', 'proc:thermal_station_cycle', 'proc:nuclear_chain_reaction');
DELETE FROM rita_process_trigger WHERE process IN ('proc:hydroelectric_generation', 'proc:thermal_station_cycle', 'proc:nuclear_chain_reaction');
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3power/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3power/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3power/10';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dk3power/10';
DELETE FROM rita_law WHERE source = 'world:dynamics/dk3power/10';
DELETE FROM rita_param_sym WHERE sym IN ('rho', 'h', 'flow', 'P_hydro', 'k', 'n', 'rate', 'n_critical');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:nuclear_chain_reaction', 'цепная ядерная реакция', 'n_next = k_eff*n',
   'Каждое деление может вызвать следующие деления; при эффективном коэффициенте размножения больше единицы число актов реакции возрастает. Источник: МАГАТЭ, Nuclear Energy Series, основы физики ядерного реактора.',
   'world:dynamics/dk3power/10');
REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:nuclear_chain_reaction', 1, 'obj:energy', 'n', '1', 'world:dynamics/dk3power/10');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:hydroelectric_generation', 'гидроэлектрическое производство тока', 'electric',
   'падение и расход воды передают мощность турбине, турбина вращает генератор, генератор превращает механическую мощность в электрическую',
   'world:dynamics/dk3power/10'),
  ('proc:thermal_station_cycle', 'тепловой цикл электростанции', 'thermal',
   'топливо сгорает, теплота превращает воду в пар, пар вращает турбину, турбина приводит генератор',
   'world:dynamics/dk3power/10'),
  ('proc:nuclear_chain_reaction', 'цепная реакция в атомной станции', 'electric',
   'деление ядер поддерживает усиливающую обратную связь до достижения критического режима; выделившаяся теплота передаётся паротурбинному циклу',
   'world:dynamics/dk3power/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:hydroelectric_generation', 'agent', 'obj:water', 'падающая вода'),
  ('proc:hydroelectric_generation', 'tool', 'obj:turbine', 'гидротурбина'),
  ('proc:hydroelectric_generation', 'object', 'obj:generator', 'генератор'),
  ('proc:hydroelectric_generation', 'medium', 'obj:hydroelectric_power_plant', 'гидроэлектростанция'),
  ('proc:thermal_station_cycle', 'agent', 'obj:fuel', 'топливо'),
  ('proc:thermal_station_cycle', 'tool', 'obj:turbine', 'паровая турбина'),
  ('proc:thermal_station_cycle', 'object', 'obj:generator', 'генератор'),
  ('proc:thermal_station_cycle', 'medium', 'obj:thermal_power_plant', 'тепловая электростанция'),
  ('proc:nuclear_chain_reaction', 'agent', 'obj:nuclear_fuel', 'ядерное топливо'),
  ('proc:nuclear_chain_reaction', 'object', 'obj:nuclear_reactor', 'ядерный реактор'),
  ('proc:nuclear_chain_reaction', 'medium', 'obj:nuclear_power_plant', 'атомная электростанция');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:hydroelectric_generation', 1, 'agent.P_hydro', 'agent.rho * exec.g * agent.h * agent.flow', 'Вт',
   'гидравлическая мощность потока P = rho*g*h*Q; источник: закон сохранения энергии и определение мощности'),
  ('proc:hydroelectric_generation', 2, 'tool.P_out', 'agent.P_hydro * tool.eta', 'Вт',
   'механическая мощность турбины равна доступной мощности потока, умноженной на КПД; источник: law:efficiency'),
  ('proc:hydroelectric_generation', 3, 'object.P_in', 'tool.P_out', 'Вт',
   'вал турбины передаёт механическую мощность генератору; источник: law:energy_conservation'),
  ('proc:hydroelectric_generation', 4, 'object.P_out', 'object.P_in * object.eta', 'Вт',
   'генератор превращает механическую мощность в электрическую; источник: proc:generator_transformation и law:efficiency'),
  ('proc:hydroelectric_generation', 5, 'medium.P_out', 'object.P_out', 'Вт',
   'электростанция выдаёт электрическую мощность генератора; источник: law:energy_conservation'),
  ('proc:thermal_station_cycle', 1, 'medium.P_out', 'object.P_out', 'Вт',
   'выход станции равен электрической мощности генератора; источник: law:energy_conservation'),
  ('proc:nuclear_chain_reaction', 1, 'agent.n', 'agent.n + agent.rate * dt', '1',
   'число актов реакции изменяется во времени; источник: law:nuclear_chain_reaction'),
  ('proc:nuclear_chain_reaction', 2, 'agent.rate', 'agent.k * agent.n', '1/с',
   'усиливающая обратная связь: скорость реакции пропорциональна текущему числу актов; источник: law:nuclear_chain_reaction');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:hydroelectric_generation', 1, 'medium.P_out > 0', 'medium', 'вырабатывает ток', '', 1,
   'гидроэлектростанция превращает мощность падающей воды в электрическую мощность {medium.P_out} Вт'),
  ('proc:thermal_station_cycle', 1, 'medium.P_out > 0', 'medium', 'вырабатывает ток', '', 1,
   'тепловая электростанция после цепочки горение — пар — турбина выдаёт {medium.P_out} Вт'),
  ('proc:nuclear_chain_reaction', 1, 'agent.n >= agent.n_critical', 'agent', 'критическая', '', 1,
   'цепная реакция достигла критического порога: число актов {agent.n} не меньше порога {agent.n_critical}');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:hydroelectric_generation', 'is_a', 'proc:a_transformation', 'энергия падения воды превращается в электрическую', 'world:dynamics/dk3power/10'),
  ('proc:hydroelectric_generation', 'is_a', 'proc:a_transfer', 'вода передаёт энергию турбине и генератору', 'world:dynamics/dk3power/10'),
  ('proc:hydroelectric_generation', 'concept', 'obj:hydroelectric_power_plant', 'понятие гидроэлектростанции', 'world:dynamics/dk3power/10'),
  ('proc:hydroelectric_generation', 'law', 'law:energy_conservation', 'энергия переходит между формами', 'world:dynamics/dk3power/10'),
  ('proc:hydroelectric_generation', 'enables', 'proc:generator_transformation', 'турбина приводит генератор', 'world:dynamics/dk3power/10'),
  ('proc:thermal_station_cycle', 'is_a', 'proc:a_cycle', 'последовательность стадий возвращает рабочее тело в цикл', 'world:dynamics/dk3power/10'),
  ('proc:thermal_station_cycle', 'is_a', 'proc:a_transformation', 'химическая энергия топлива становится электрической', 'world:dynamics/dk3power/10'),
  ('proc:thermal_station_cycle', 'concept', 'obj:thermal_power_plant', 'понятие тепловой электростанции', 'world:dynamics/dk3power/10'),
  ('proc:thermal_station_cycle', 'law', 'law:energy_conservation', 'энергия сохраняется в цепочке превращений', 'world:dynamics/dk3power/10'),
  ('proc:ignition', 'part_of', 'proc:thermal_station_cycle', 'воспламенение — начало тепловой цепочки', 'world:dynamics/dk3power/10'),
  ('proc:combustion', 'part_of', 'proc:thermal_station_cycle', 'горение топлива — стадия тепловой цепочки', 'world:dynamics/dk3power/10'),
  ('proc:boiling', 'part_of', 'proc:thermal_station_cycle', 'кипение воды — стадия получения пара', 'world:dynamics/dk3power/10'),
  ('proc:generator_transformation', 'part_of', 'proc:thermal_station_cycle', 'генераторное превращение — конечная стадия', 'world:dynamics/dk3power/10'),
  ('proc:nuclear_chain_reaction', 'is_a', 'proc:a_feedback', 'результат деления усиливает дальнейшее деление', 'world:dynamics/dk3power/10'),
  ('proc:nuclear_chain_reaction', 'is_a', 'proc:a_accumulation', 'число актов реакции накапливается во времени', 'world:dynamics/dk3power/10'),
  ('proc:nuclear_chain_reaction', 'is_a', 'proc:a_threshold', 'критический порог переключает режим реакции', 'world:dynamics/dk3power/10'),
  ('proc:nuclear_chain_reaction', 'is_a', 'proc:a_transformation', 'ядерная энергия превращается в теплоту и далее в электричество', 'world:dynamics/dk3power/10'),
  ('proc:nuclear_chain_reaction', 'concept', 'obj:chain_reaction', 'понятие цепной реакции', 'world:dynamics/dk3power/10'),
  ('proc:nuclear_chain_reaction', 'law', 'law:nuclear_chain_reaction', 'размножение актов реакции', 'world:dynamics/dk3power/10'),
  ('proc:nuclear_chain_reaction', 'causes', 'proc:boiling', 'теплота реакции превращает воду в пар', 'world:dynamics/dk3power/10'),
  ('proc:boiling', 'part_of', 'proc:nuclear_chain_reaction', 'кипение — тепловая стадия атомной станции', 'world:dynamics/dk3power/10'),
  ('proc:generator_transformation', 'part_of', 'proc:nuclear_chain_reaction', 'генераторное превращение — электрическая стадия атомной станции', 'world:dynamics/dk3power/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:hydroelectric_generation', 'proc:a_transfer', 'object.q', 'agent.P_hydro', 'world:dynamics/dk3power/10'),
  ('proc:hydroelectric_generation', 'proc:a_transformation', 'object.q', 'medium.P_out', 'world:dynamics/dk3power/10'),
  ('proc:thermal_station_cycle', 'proc:a_cycle', 'object.q', 'medium.P_out', 'world:dynamics/dk3power/10'),
  ('proc:nuclear_chain_reaction', 'proc:a_feedback', 'object.q', 'agent.n', 'world:dynamics/dk3power/10'),
  ('proc:nuclear_chain_reaction', 'proc:a_threshold', 'object.q', 'agent.n', 'world:dynamics/dk3power/10'),
  ('proc:nuclear_chain_reaction', 'proc:a_threshold', 'object.q_limit', 'agent.n_critical', 'world:dynamics/dk3power/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:hydroelectric_power_plant', 'не работает', 'вырабатывает ток', 'proc:hydroelectric_generation', 'мощность потока и КПД турбины и генератора положительны', 'self.P_out > 0', 1, 'world:dynamics/dk3power/10'),
  ('obj:thermal_power_plant', 'не работает', 'вырабатывает ток', 'proc:thermal_station_cycle', 'генератор получает положительную механическую мощность', 'self.P_out > 0', 1, 'world:dynamics/dk3power/10'),
  ('obj:nuclear_fuel', 'подкритическое', 'критическое', 'proc:nuclear_chain_reaction', 'число актов реакции достигло критического порога', 'self.n >= self.n_critical', 1, 'world:dynamics/dk3power/10');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('rho', 'density', 'плотность воды', 'кг/м^3', 1),
  ('h', 'height', 'напор воды', 'м', 1),
  ('flow', 'volume_flow', 'объёмный расход', 'м^3/с', 1),
  ('P_hydro', 'hydraulic_power', 'гидравлическая мощность', 'Вт', 1),
  ('k', 'feedback_rate', 'коэффициент усиления реакции', '1/с', 1),
  ('n', 'reaction_count', 'число актов реакции', '1', 1),
  ('rate', 'reaction_rate', 'скорость реакции', '1/с', 1),
  ('n_critical', 'critical_reaction_count', 'критический порог числа актов', '1', 1);

-- Сцены на двух средах (числа — вход конкретного испытания, а не свойства станции):
-- php Rita/tools/dynamics.php --process=proc:hydroelectric_generation --env=exec:earth_surface --roles=agent:obj:water,tool:obj:turbine,object:obj:generator,medium:obj:hydroelectric_power_plant --set=agent.rho:1000,agent.h:10,agent.flow:2,tool.eta:0.9,object.eta:0.95
-- php Rita/tools/dynamics.php --process=proc:hydroelectric_generation --env=exec:moon_surface --roles=agent:obj:water,tool:obj:turbine,object:obj:generator,medium:obj:hydroelectric_power_plant --set=agent.rho:1000,agent.h:10,agent.flow:2,tool.eta:0.9,object.eta:0.95
-- php Rita/tools/dynamics.php --process=proc:thermal_station_cycle --env=exec:earth_surface --roles=agent:obj:fuel,tool:obj:turbine,object:obj:generator,medium:obj:thermal_power_plant --set=object.P_out:1000000
-- php Rita/tools/dynamics.php --process=proc:thermal_station_cycle --env=exec:moon_surface --roles=agent:obj:fuel,tool:obj:turbine,object:obj:generator,medium:obj:thermal_power_plant --set=object.P_out:1000000
-- php Rita/tools/dynamics.php --process=proc:nuclear_chain_reaction --env=exec:earth_surface --roles=agent:obj:nuclear_fuel,object:obj:nuclear_reactor,medium:obj:nuclear_power_plant --set=agent.n:1,agent.k:0.5,agent.rate:1,agent.n_critical:10
-- php Rita/tools/dynamics.php --process=proc:nuclear_chain_reaction --env=exec:moon_surface --roles=agent:obj:nuclear_fuel,object:obj:nuclear_reactor,medium:obj:nuclear_power_plant --set=agent.n:1,agent.k:0.5,agent.rate:1,agent.n_critical:10
