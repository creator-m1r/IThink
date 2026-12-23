-- Электричество и энергия: превращение энергии в машинах и электромагнитная индукция.
-- Числовые КПД конкретных изделий не заданы: их передаёт сцена через eta.
-- Метка строк — source = 'world:dynamics/del/30'.

DELETE FROM rita_law WHERE source = 'world:dynamics/del/30';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/del/30';
DELETE FROM rita_process WHERE source = 'world:dynamics/del/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/del/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/del/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/del/30';
DELETE FROM rita_process_role WHERE process IN ('proc:electric_motor_transformation', 'proc:generator_transformation', 'proc:electric_lamp_transformation', 'proc:battery_transformation', 'proc:solar_panel_transformation', 'proc:electromagnetic_induction');
DELETE FROM rita_process_rule WHERE process IN ('proc:electric_motor_transformation', 'proc:generator_transformation', 'proc:electric_lamp_transformation', 'proc:battery_transformation', 'proc:solar_panel_transformation', 'proc:electromagnetic_induction');
DELETE FROM rita_process_trigger WHERE process IN ('proc:electric_motor_transformation', 'proc:generator_transformation', 'proc:electric_lamp_transformation', 'proc:battery_transformation', 'proc:solar_panel_transformation', 'proc:electromagnetic_induction');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:energy_conservation', 'закон сохранения энергии', 'E_in = E_out + E_loss', 'энергия не возникает из ничего и не исчезает: в замкнутой системе входная энергия равна сумме полезной и потерянной; источник: учебник физики, раздел «Работа и энергия»', 'world:dynamics/del/30'),
  ('law:efficiency', 'коэффициент полезного действия', 'eta = E_out / E_in', 'КПД равен отношению полезной выходной энергии к затраченной входной; источник: учебник физики, раздел «Коэффициент полезного действия»', 'world:dynamics/del/30'),
  ('law:faraday', 'закон электромагнитной индукции', 'U = N*dPhi/dt', 'электродвижущая сила индукции пропорциональна скорости изменения магнитного потока и числу витков; источник: учебник физики, раздел «Электромагнитная индукция»', 'world:dynamics/del/30');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:energy_conservation', 1, 'obj:energy', 'E', 'Дж', 'world:dynamics/del/30'),
  ('law:efficiency', 1, 'obj:energy', 'E', 'Дж', 'world:dynamics/del/30'),
  ('law:faraday', 1, 'obj:voltage', 'U', 'В', 'world:dynamics/del/30'),
  ('law:faraday', 2, 'obj:inductor', 'N', '1', 'world:dynamics/del/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:electric_motor_transformation', 'превращение энергии в электродвигателе', 'electric', 'электродвигатель превращает электрическую энергию в механическую; часть энергии теряется и переходит в тепло', 'world:dynamics/del/30'),
  ('proc:generator_transformation', 'превращение энергии в генераторе', 'electric', 'генератор превращает механическую энергию в электрическую; часть энергии теряется', 'world:dynamics/del/30'),
  ('proc:electric_lamp_transformation', 'превращение энергии в лампе', 'electric', 'электрическая лампа превращает электрическую энергию в свет и тепло', 'world:dynamics/del/30'),
  ('proc:battery_transformation', 'превращение энергии в батарее', 'chemical', 'батарея при разряде превращает химическую энергию в электрическую', 'world:dynamics/del/30'),
  ('proc:solar_panel_transformation', 'превращение энергии в солнечной панели', 'electric', 'солнечная панель превращает энергию света в электрическую энергию', 'world:dynamics/del/30'),
  ('proc:electromagnetic_induction', 'электромагнитная индукция', 'electric', 'изменение магнитного потока создаёт электродвижущую силу и электрический ток в замкнутом проводнике', 'world:dynamics/del/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:electric_motor_transformation', 'agent', 'obj:power_source', 'источник электрической энергии'),
  ('proc:electric_motor_transformation', 'object', 'obj:electric_motor', 'электродвигатель'),
  ('proc:electric_motor_transformation', 'medium', 'obj:electrical_circuit', 'электрическая цепь'),
  ('proc:generator_transformation', 'agent', 'obj:turbine', 'механический привод'),
  ('proc:generator_transformation', 'object', 'obj:generator', 'генератор'),
  ('proc:generator_transformation', 'medium', 'obj:electrical_circuit', 'электрическая цепь'),
  ('proc:electric_lamp_transformation', 'agent', 'obj:power_source', 'источник электрической энергии'),
  ('proc:electric_lamp_transformation', 'object', 'obj:electric_lamp', 'электрическая лампа'),
  ('proc:electric_lamp_transformation', 'medium', 'obj:electrical_circuit', 'электрическая цепь'),
  ('proc:battery_transformation', 'agent', 'obj:battery', 'батарея'),
  ('proc:battery_transformation', 'object', 'obj:electrical_circuit', 'электрическая цепь'),
  ('proc:solar_panel_transformation', 'agent', 'obj:sun', 'солнечное излучение'),
  ('proc:solar_panel_transformation', 'object', 'obj:solar_battery', 'солнечная панель'),
  ('proc:solar_panel_transformation', 'medium', 'obj:electrical_circuit', 'электрическая цепь'),
  ('proc:electromagnetic_induction', 'agent', 'obj:magnetic_field', 'изменяющееся магнитное поле'),
  ('proc:electromagnetic_induction', 'object', 'obj:electrical_circuit', 'электрическая цепь'),
  ('proc:electromagnetic_induction', 'medium', 'obj:inductor', 'катушка проводника');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:electric_motor_transformation', 1, 'object.P_out', 'agent.P_in * object.eta', 'Вт', 'полезная механическая мощность равна входной электрической мощности, умноженной на КПД; источник: law:efficiency, world:dynamics/del/30'),
  ('proc:electric_motor_transformation', 2, 'object.E_loss', 'agent.P_in - object.P_out', 'Вт', 'потери энергии равны разности входной и полезной мощности; источник: law:energy_conservation, world:dynamics/del/30'),
  ('proc:generator_transformation', 1, 'object.P_out', 'agent.P_in * object.eta', 'Вт', 'полезная электрическая мощность генератора определяется КПД; источник: law:efficiency, world:dynamics/del/30'),
  ('proc:generator_transformation', 2, 'object.E_loss', 'agent.P_in - object.P_out', 'Вт', 'потери генератора; источник: law:energy_conservation, world:dynamics/del/30'),
  ('proc:electric_lamp_transformation', 1, 'object.P_light', 'agent.P_in * object.eta_light', 'Вт', 'мощность светового выхода определяется долей входной мощности; источник: law:efficiency, world:dynamics/del/30'),
  ('proc:electric_lamp_transformation', 2, 'object.P_heat', 'agent.P_in - object.P_light', 'Вт', 'оставшаяся энергия переходит в тепло; источник: law:energy_conservation, world:dynamics/del/30'),
  ('proc:battery_transformation', 1, 'object.P_out', 'agent.P_chem * agent.eta', 'Вт', 'электрическая мощность разряда определяется химической мощностью и КПД; источник: law:efficiency, world:dynamics/del/30'),
  ('proc:battery_transformation', 2, 'agent.E_chem', 'max(0, agent.E_chem - agent.P_chem * dt)', 'Дж', 'химический запас убывает на отданную за шаг энергию; источник: law:energy_conservation, world:dynamics/del/30'),
  ('proc:solar_panel_transformation', 1, 'object.P_out', 'agent.P_light * object.eta', 'Вт', 'электрическая мощность панели определяется мощностью света и КПД; источник: law:efficiency, world:dynamics/del/30'),
  ('proc:solar_panel_transformation', 2, 'object.E_loss', 'agent.P_light - object.P_out', 'Вт', 'непреобразованная часть световой энергии; источник: law:energy_conservation, world:dynamics/del/30'),
  ('proc:electromagnetic_induction', 1, 'object.U', 'agent.dPhi_dt * object.N', 'В', 'индукционная ЭДС пропорциональна скорости изменения магнитного потока и числу витков; источник: law:faraday, world:dynamics/del/30'),
  ('proc:electromagnetic_induction', 2, 'object.I', 'object.U / medium.R', 'А', 'индукционный ток в замкнутой цепи определяется законом Ома; источник: law:ohm, world:quantities');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:electric_motor_transformation', 1, 'object.P_out > 0', 'object', 'вращается', '', 1, 'электродвигатель превращает электрическую мощность {agent.P_in} Вт в механическую {object.P_out} Вт'),
  ('proc:generator_transformation', 1, 'object.P_out > 0', 'object', 'вырабатывает ток', '', 1, 'генератор превращает механическую мощность {agent.P_in} Вт в электрическую {object.P_out} Вт'),
  ('proc:electric_lamp_transformation', 1, 'object.P_light > 0', 'object', 'светит и нагревается', '', 1, 'лампа получает {object.P_light} Вт световой и {object.P_heat} Вт тепловой мощности'),
  ('proc:battery_transformation', 1, 'object.P_out > 0', 'agent', 'разряжается', '', 1, 'батарея отдаёт электрическую мощность {object.P_out} Вт'),
  ('proc:solar_panel_transformation', 1, 'object.P_out > 0', 'object', 'вырабатывает ток', '', 1, 'солнечная панель превращает световую мощность {agent.P_light} Вт в электрическую {object.P_out} Вт'),
  ('proc:electromagnetic_induction', 1, 'object.I > 0', 'object', 'возбуждён ток', '', 1, 'изменение магнитного потока создаёт напряжение {object.U} В и ток {object.I} А');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:electric_motor_transformation', 'is_a', 'proc:a_transformation', 'электрическая энергия становится механической', 'world:dynamics/del/30'),
  ('proc:electric_motor_transformation', 'concept', 'obj:electric_motor', NULL, 'world:dynamics/del/30'),
  ('proc:electric_motor_transformation', 'law', 'law:energy_conservation', NULL, 'world:dynamics/del/30'),
  ('proc:electric_motor_transformation', 'opposite', 'proc:generator_transformation', 'генератор выполняет обратное превращение', 'world:dynamics/del/30'),
  ('proc:generator_transformation', 'is_a', 'proc:a_transformation', 'механическая энергия становится электрической', 'world:dynamics/del/30'),
  ('proc:generator_transformation', 'concept', 'obj:generator', NULL, 'world:dynamics/del/30'),
  ('proc:generator_transformation', 'law', 'law:energy_conservation', NULL, 'world:dynamics/del/30'),
  ('proc:generator_transformation', 'opposite', 'proc:electric_motor_transformation', 'электродвигатель выполняет обратное превращение', 'world:dynamics/del/30'),
  ('proc:electric_lamp_transformation', 'is_a', 'proc:a_transformation', 'электрическая энергия становится светом и теплом', 'world:dynamics/del/30'),
  ('proc:electric_lamp_transformation', 'concept', 'obj:electric_lamp', NULL, 'world:dynamics/del/30'),
  ('proc:electric_lamp_transformation', 'law', 'law:energy_conservation', NULL, 'world:dynamics/del/30'),
  ('proc:battery_transformation', 'is_a', 'proc:a_transformation', 'химическая энергия становится электрической', 'world:dynamics/del/30'),
  ('proc:battery_transformation', 'concept', 'obj:battery', NULL, 'world:dynamics/del/30'),
  ('proc:battery_transformation', 'law', 'law:energy_conservation', NULL, 'world:dynamics/del/30'),
  ('proc:solar_panel_transformation', 'is_a', 'proc:a_transformation', 'энергия света становится электрической', 'world:dynamics/del/30'),
  ('proc:solar_panel_transformation', 'concept', 'obj:solar_battery', NULL, 'world:dynamics/del/30'),
  ('proc:solar_panel_transformation', 'law', 'law:energy_conservation', NULL, 'world:dynamics/del/30'),
  ('proc:electromagnetic_induction', 'is_a', 'proc:a_transformation', 'магнитное взаимодействие создаёт электрическое напряжение', 'world:dynamics/del/30'),
  ('proc:electromagnetic_induction', 'concept', 'obj:electric_current', NULL, 'world:dynamics/del/30'),
  ('proc:electromagnetic_induction', 'law', 'law:faraday', NULL, 'world:dynamics/del/30'),
  ('proc:electromagnetic_induction', 'enables', 'proc:generator_transformation', 'индукция лежит в основе работы генератора', 'world:dynamics/del/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:electric_motor_transformation', 'proc:a_transformation', 'object.q', 'object.P_out', 'world:dynamics/del/30'),
  ('proc:generator_transformation', 'proc:a_transformation', 'object.q', 'object.P_out', 'world:dynamics/del/30'),
  ('proc:electric_lamp_transformation', 'proc:a_transformation', 'object.q', 'object.P_light', 'world:dynamics/del/30'),
  ('proc:battery_transformation', 'proc:a_transformation', 'object.q', 'object.P_out', 'world:dynamics/del/30'),
  ('proc:solar_panel_transformation', 'proc:a_transformation', 'object.q', 'object.P_out', 'world:dynamics/del/30'),
  ('proc:electromagnetic_induction', 'proc:a_transformation', 'object.q', 'object.U', 'world:dynamics/del/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:electric_motor', 'неподвижен', 'вращается', 'proc:electric_motor_transformation', 'входная электрическая мощность положительна', 'self.P_in > 0', 1, 'world:dynamics/del/30'),
  ('obj:generator', 'не работает', 'вырабатывает ток', 'proc:generator_transformation', 'механическая мощность привода положительна', 'self.P_in > 0', 1, 'world:dynamics/del/30'),
  ('obj:electric_lamp', 'выключена', 'светит', 'proc:electric_lamp_transformation', 'входная электрическая мощность положительна', 'self.P_in > 0', 1, 'world:dynamics/del/30'),
  ('obj:battery', 'заряжена', 'разряжается', 'proc:battery_transformation', 'химический запас энергии положителен', 'self.E_chem > 0', 1, 'world:dynamics/del/30'),
  ('obj:solar_battery', 'не освещена', 'вырабатывает ток', 'proc:solar_panel_transformation', 'мощность падающего света положительна', 'self.P_light > 0', 1, 'world:dynamics/del/30');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('P_in', 'input_power', 'входная мощность', 'Вт', 1),
  ('P_out', 'output_power', 'выходная мощность', 'Вт', 1),
  ('P_chem', 'chemical_power', 'химическая мощность', 'Вт', 1),
  ('P_light', 'light_power', 'мощность света', 'Вт', 1),
  ('P_heat', 'heat_power', 'тепловая мощность', 'Вт', 1),
  ('E_chem', 'chemical_energy', 'запас химической энергии', 'Дж', 1),
  ('E_loss', 'energy_loss', 'потери энергии', 'Вт', 1),
  ('eta', 'efficiency', 'коэффициент полезного действия', '—', 1),
  ('eta_light', 'light_efficiency', 'доля энергии, превращённая в свет', '—', 1),
  ('dPhi_dt', 'magnetic_flux_rate', 'скорость изменения магнитного потока', 'Вб/с', 1),
  ('N', 'coil_turns', 'число витков катушки', '1', 1),
  ('U', 'voltage', 'напряжение', 'В', 1),
  ('I', 'current_strength', 'сила тока', 'А', 1);
