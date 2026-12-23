-- Вычислительная техника и энергия: понятия и связи второго файла ветви — энергия для техники.
-- Новые понятия: тепловая электростанция, трансформатор, двигатель внутреннего сгорания, электродвигатель,
-- турбина, линия электропередачи, электрическая лампа, электрический счётчик. Для прежних понятий ветви —
-- недостающие связи made_of и has_part. Метка строк — source = 'world:computing/20'. Договор данных —
-- Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Тепловая электростанция», «Трансформатор», «Двигатель
-- внутреннего сгорания», «Электрический двигатель», «Турбина», «Линия электропередачи», «Лампа накаливания»,
-- «Электрический счётчик»; школьные учебники физики.

DELETE FROM rita_concept WHERE source = 'world:computing/20';
DELETE FROM rita_relation WHERE source = 'world:computing/20';
DELETE FROM rita_essence WHERE source = 'world:computing/20';
DELETE FROM rita_event WHERE source = 'world:computing/20';
DELETE FROM rita_causal WHERE source = 'world:computing/20';
DELETE FROM rita_domain_member WHERE source = 'world:computing/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:thermal_power_plant', 'object', 'электростанция', 'тепловой', '', 'f', 'kb', 'world:computing/20', 'kb', NULL),
  ('obj:transformer', 'object', 'трансформатор', '', '', 'm', 'kb', 'world:computing/20', 'kb', NULL),
  ('obj:internal_combustion_engine', 'object', 'двигатель', '', 'внутренний:gen_sg_m сгорание:gen_sg', 'm', 'kb', 'world:computing/20', 'kb', NULL),
  ('obj:electric_motor', 'object', 'электродвигатель', '', '', 'm', 'kb', 'world:computing/20', 'kb', NULL),
  ('obj:turbine', 'object', 'турбина', '', '', 'f', 'kb', 'world:computing/20', 'kb', NULL),
  ('obj:power_line', 'object', 'линия', '', 'электропередача:gen_sg', 'f', 'kb', 'world:computing/20', 'kb', NULL),
  ('obj:electric_lamp', 'object', 'лампа', 'электрический', '', 'f', 'kb', 'world:computing/20', 'kb', NULL),
  ('obj:electricity_meter', 'object', 'счётчик', 'электрический', '', 'm', 'kb', 'world:computing/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:thermal_power_plant', 'is_a', 'obj:power_plant', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:transformer', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:internal_combustion_engine', 'is_a', 'obj:engine', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:electric_motor', 'is_a', 'obj:engine', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:turbine', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:power_line', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:electric_lamp', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:electricity_meter', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:thermal_power_plant', 'has_part', 'obj:turbine', 1, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:thermal_power_plant', 'has_part', 'obj:generator', 1, 2, 'kb', 'world:computing/20', 'kb'),
  ('obj:nuclear_power_plant', 'has_part', 'obj:turbine', 1, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:nuclear_power_plant', 'has_part', 'obj:generator', 1, 2, 'kb', 'world:computing/20', 'kb'),
  ('obj:hydroelectric_power_plant', 'has_part', 'obj:turbine', 1, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:hydroelectric_power_plant', 'has_part', 'obj:generator', 1, 2, 'kb', 'world:computing/20', 'kb'),
  ('obj:power_line', 'has_part', 'obj:wire', 1, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:generator', 'made_of', 'obj:copper', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:generator', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:computing/20', 'kb'),
  ('obj:transformer', 'made_of', 'obj:copper', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:transformer', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:computing/20', 'kb'),
  ('obj:internal_combustion_engine', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:internal_combustion_engine', 'made_of', 'obj:aluminium', NULL, 2, 'kb', 'world:computing/20', 'kb'),
  ('obj:electric_motor', 'made_of', 'obj:copper', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:electric_motor', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:computing/20', 'kb'),
  ('obj:turbine', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:power_line', 'made_of', 'obj:copper', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:power_line', 'made_of', 'obj:aluminium', NULL, 2, 'kb', 'world:computing/20', 'kb'),
  ('obj:electric_lamp', 'made_of', 'obj:glass', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:electric_lamp', 'made_of', 'obj:metal', NULL, 2, 'kb', 'world:computing/20', 'kb'),
  ('obj:electricity_meter', 'made_of', 'obj:plastic', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:electricity_meter', 'made_of', 'obj:copper', NULL, 2, 'kb', 'world:computing/20', 'kb'),
  ('obj:wind_turbine', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:solar_battery', 'made_of', 'obj:silicon', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:solar_battery', 'made_of', 'obj:glass', NULL, 2, 'kb', 'world:computing/20', 'kb'),
  ('obj:battery', 'made_of', 'obj:plastic', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:battery', 'made_of', 'obj:metal', NULL, 2, 'kb', 'world:computing/20', 'kb'),
  ('obj:thermal_power_plant', 'used_for', 'act:work', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:transformer', 'used_for', 'act:work', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:internal_combustion_engine', 'used_for', 'act:move', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:internal_combustion_engine', 'used_for', 'act:carry_people', NULL, 2, 'kb', 'world:computing/20', 'kb'),
  ('obj:electric_motor', 'used_for', 'act:move', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:electric_motor', 'used_for', 'act:work', NULL, 2, 'kb', 'world:computing/20', 'kb'),
  ('obj:turbine', 'used_for', 'act:work', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:power_line', 'used_for', 'act:work', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:electric_lamp', 'used_for', 'act:light', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:electricity_meter', 'used_for', 'act:count', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:internal_combustion_engine', 'can', 'act:move', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:electric_motor', 'can', 'act:move', NULL, 1, 'kb', 'world:computing/20', 'kb'),
  ('obj:electric_lamp', 'can', 'act:light', NULL, 1, 'kb', 'world:computing/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:thermal_power_plant', 1, 'essential', 'is_a', 'obj:power_plant', 'тепловая электростанция — электростанция, которая получает тепло при сжигании топлива и превращает его в электрическую энергию', 'world:computing/20'),
  ('obj:thermal_power_plant', 2, 'fact', 'fact', '', 'На тепловой электростанции топливо сжигают в котле, пар вращает турбину, а турбина — генератор.', 'world:computing/20'),
  ('obj:transformer', 1, 'essential', 'is_a', 'obj:device', 'трансформатор — устройство, которое повышает или понижает напряжение переменного тока', 'world:computing/20'),
  ('obj:transformer', 2, 'fact', 'fact', '', 'Трансформатор передаёт энергию между обмотками через магнитное поле и не имеет движущихся частей.', 'world:computing/20'),
  ('obj:internal_combustion_engine', 1, 'essential', 'is_a', 'obj:engine', 'двигатель внутреннего сгорания — двигатель, в котором топливо сгорает внутри цилиндра, а тепло превращается в механическую работу', 'world:computing/20'),
  ('obj:internal_combustion_engine', 2, 'fact', 'fact', '', 'Двигатель внутреннего сгорания работает на бензине, дизельном топливе или газе.', 'world:computing/20'),
  ('obj:electric_motor', 1, 'essential', 'is_a', 'obj:engine', 'электродвигатель — двигатель, который превращает электрическую энергию в механическую', 'world:computing/20'),
  ('obj:electric_motor', 2, 'fact', 'fact', '', 'Электродвигатель вращает вал за счёт взаимодействия тока и магнитного поля.', 'world:computing/20'),
  ('obj:turbine', 1, 'essential', 'is_a', 'obj:machine', 'турбина — машина, в которой поток пара, газа или воды вращает лопатки на валу', 'world:computing/20'),
  ('obj:turbine', 2, 'fact', 'fact', '', 'Турбина превращает энергию движущегося потока в механическую работу вращения.', 'world:computing/20'),
  ('obj:power_line', 1, 'essential', 'is_a', 'obj:artifact', 'линия электропередачи — изделие из проводов и опор, по которому электрическая энергия передаётся на расстояние', 'world:computing/20'),
  ('obj:power_line', 2, 'fact', 'fact', '', 'Линии электропередачи строят с высоким напряжением, чтобы уменьшить потери энергии в проводах.', 'world:computing/20'),
  ('obj:electric_lamp', 1, 'essential', 'is_a', 'obj:device', 'электрическая лампа — устройство, которое превращает электрическую энергию в свет', 'world:computing/20'),
  ('obj:electric_lamp', 2, 'fact', 'fact', '', 'В лампе накаливания свет излучает раскалённая металлическая нить, а в светодиодной лампе — полупроводниковый кристалл.', 'world:computing/20'),
  ('obj:electricity_meter', 1, 'essential', 'is_a', 'obj:device', 'электрический счётчик — устройство, которое измеряет израсходованную электрическую энергию', 'world:computing/20'),
  ('obj:electricity_meter', 2, 'fact', 'fact', '', 'Электрический счётчик учитывает энергию в киловатт-часах.', 'world:computing/20');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:thermal_plant_works', 'obj:thermal_power_plant', 'sg', 'работать', '', 0, NULL, 'world:computing/20'),
  ('ev:turbine_turns', 'obj:turbine', 'sg', 'крутиться', '', 0, NULL, 'world:computing/20'),
  ('ev:generator_works', 'obj:generator', 'sg', 'работать', '', 0, NULL, 'world:computing/20'),
  ('ev:transformer_works', 'obj:transformer', 'sg', 'работать', '', 0, NULL, 'world:computing/20'),
  ('ev:electric_motor_works', 'obj:electric_motor', 'sg', 'работать', '', 0, NULL, 'world:computing/20'),
  ('ev:power_line_works', 'obj:power_line', 'sg', 'работать', '', 0, NULL, 'world:computing/20'),
  ('ev:electric_lamp_shines', 'obj:electric_lamp', 'sg', 'светить', '', 0, NULL, 'world:computing/20'),
  ('ev:electricity_meter_counts', 'obj:electricity_meter', 'sg', 'считать', '', 0, NULL, 'world:computing/20');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:fuel_burns', 'ev:thermal_plant_works', 1, 'world:computing/20'),
  ('ev:thermal_plant_works', 'ev:turbine_turns', 1, 'world:computing/20'),
  ('ev:turbine_turns', 'ev:generator_works', 1, 'world:computing/20'),
  ('ev:generator_works', 'ev:power_line_works', 1, 'world:computing/20'),
  ('ev:power_line_works', 'ev:transformer_works', 1, 'world:computing/20'),
  ('ev:transformer_works', 'ev:electric_motor_works', 1, 'world:computing/20'),
  ('ev:electric_motor_works', 'ev:electric_lamp_shines', 1, 'world:computing/20'),
  ('ev:electric_lamp_shines', 'ev:electricity_meter_counts', 1, 'world:computing/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.computing', 'obj:thermal_power_plant', 'world:computing/20'),
  ('dom:technology.computing', 'obj:transformer', 'world:computing/20'),
  ('dom:technology.computing', 'obj:internal_combustion_engine', 'world:computing/20'),
  ('dom:technology.computing', 'obj:electric_motor', 'world:computing/20'),
  ('dom:technology.computing', 'obj:turbine', 'world:computing/20'),
  ('dom:technology.computing', 'obj:power_line', 'world:computing/20'),
  ('dom:technology.computing', 'obj:electric_lamp', 'world:computing/20'),
  ('dom:technology.computing', 'obj:electricity_meter', 'world:computing/20');
