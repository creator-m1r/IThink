-- Слои динамики: сеть и хранение энергии.
-- Передача по проводнику сопровождается потерями Джоуля — Ленца; трансформатор
-- меняет напряжение через магнитное поле; перегрузка пересекает порог и ведёт
-- к отключению; накопитель принимает избыток энергии. Численные параметры
-- конкретной сети, трансформатора и накопителя задаются только сценой.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk3power/30';
DELETE FROM rita_process_role WHERE process IN ('proc:energy_transmission', 'proc:transformer_operation', 'proc:grid_overload', 'proc:network_shutdown', 'proc:energy_accumulation');
DELETE FROM rita_process_rule WHERE process IN ('proc:energy_transmission', 'proc:transformer_operation', 'proc:grid_overload', 'proc:network_shutdown', 'proc:energy_accumulation');
DELETE FROM rita_process_trigger WHERE process IN ('proc:energy_transmission', 'proc:transformer_operation', 'proc:grid_overload', 'proc:network_shutdown', 'proc:energy_accumulation');
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3power/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3power/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3power/30';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dk3power/30';
DELETE FROM rita_law WHERE source = 'world:dynamics/dk3power/30';
DELETE FROM rita_param_sym WHERE sym IN ('I_line', 'P_loss_line', 'Q_line', 'U_in_tr', 'U_out_tr', 'P_in_tr', 'P_out_tr', 'P_loss_tr', 'I_load', 'P_load', 'I_limit_grid', 'P_out_shutdown', 'q_store', 'inflow_store', 'outflow_store', 'q_limit_store');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:network_resistive_loss', 'потери в проводнике', 'P_loss = I^2*R', 'мощность, превращающаяся в тепло в сопротивлении проводника, равна квадрату тока, умноженному на сопротивление; источник: закон Джоуля — Ленца, учебник физики, раздел «Электрический ток в металлах»', 'world:dynamics/dk3power/30'),
  ('law:transformer_ratio', 'отношение напряжений трансформатора', 'U_out/U_in = N_secondary/N_primary', 'отношение напряжений идеального трансформатора равно отношению числа витков вторичной и первичной обмоток; источник: учебник физики, раздел «Трансформатор»', 'world:dynamics/dk3power/30'),
  ('law:network_power_balance', 'баланс мощности сети', 'P_in = P_out + P_loss', 'входная мощность сети равна полезной мощности и потерям; источник: закон сохранения энергии, учебник физики, раздел «Работа и энергия»', 'world:dynamics/dk3power/30');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:network_resistive_loss', 1, 'obj:power', 'P_loss', 'Вт', 'world:dynamics/dk3power/30'),
  ('law:network_resistive_loss', 2, 'obj:electric_current', 'I', 'А', 'world:dynamics/dk3power/30'),
  ('law:transformer_ratio', 1, 'obj:voltage', 'U', 'В', 'world:dynamics/dk3power/30'),
  ('law:network_power_balance', 1, 'obj:power', 'P', 'Вт', 'world:dynamics/dk3power/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:energy_transmission', 'передача энергии по сети', 'electric', 'электрическая энергия передаётся источником по проводнику к сети; сопротивление проводника превращает часть энергии в тепло', 'world:dynamics/dk3power/30'),
  ('proc:transformer_operation', 'работа трансформатора', 'electric', 'трансформатор передаёт энергию между обмотками через магнитное поле и изменяет напряжение согласно отношению числа витков', 'world:dynamics/dk3power/30'),
  ('proc:grid_overload', 'перегрузка сети', 'failure', 'ток или мощность нагрузки превышает допустимый порог сети; перегрузка вызывает защитное отключение', 'world:dynamics/dk3power/30'),
  ('proc:network_shutdown', 'отключение сети', 'electric', 'коммутирующее устройство размыкает цепь и прекращает передачу электрической мощности', 'world:dynamics/dk3power/30'),
  ('proc:energy_accumulation', 'накопление энергии', 'electric', 'накопитель принимает поток энергии; его запас изменяется разностью притока и оттока', 'world:dynamics/dk3power/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:energy_transmission', 'agent', 'obj:power_source', 'источник питания'),
  ('proc:energy_transmission', 'object', 'obj:electrical_conductor', 'проводник'),
  ('proc:energy_transmission', 'medium', 'obj:electrical_network', 'электрическая сеть'),
  ('proc:transformer_operation', 'agent', 'obj:power_source', 'источник питания'),
  ('proc:transformer_operation', 'object', 'obj:transformer', 'трансформатор'),
  ('proc:transformer_operation', 'medium', 'obj:electrical_network', 'электрическая сеть'),
  ('proc:grid_overload', 'agent', 'obj:power_source', 'источник питания'),
  ('proc:grid_overload', 'object', 'obj:electrical_network', 'электрическая сеть'),
  ('proc:grid_overload', 'medium', 'obj:electrical_conductor', 'проводник сети'),
  ('proc:network_shutdown', 'agent', 'obj:electronic_switch', 'коммутирующее устройство'),
  ('proc:network_shutdown', 'object', 'obj:electrical_network', 'электрическая сеть'),
  ('proc:network_shutdown', 'medium', 'obj:electrical_circuit', 'электрическая цепь'),
  ('proc:energy_accumulation', 'agent', 'obj:power_source', 'источник энергии'),
  ('proc:energy_accumulation', 'object', 'obj:capacitor', 'накопитель'),
  ('proc:energy_accumulation', 'medium', 'obj:electrical_circuit', 'электрическая цепь');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:energy_transmission', 1, 'object.I_line', 'agent.U / object.R', 'А', 'ток в участке определяется законом Ома I = U/R; источник: law:ohm, world:quantities'),
  ('proc:energy_transmission', 2, 'object.P_loss_line', 'object.I_line ^ 2 * object.R', 'Вт', 'потери мощности в сопротивлении проводника; источник: law:network_resistive_loss'),
  ('proc:energy_transmission', 3, 'object.Q_line', 'object.Q_line + object.P_loss_line * dt', 'Дж', 'потери накапливаются как тепло за время; источник: закон Джоуля — Ленца'),
  ('proc:transformer_operation', 1, 'object.U_out_tr', 'agent.U_in_tr * object.N_secondary / object.N_primary', 'В', 'напряжение вторичной обмотки следует отношению витков; источник: law:transformer_ratio'),
  ('proc:transformer_operation', 2, 'object.P_out_tr', 'agent.P_in_tr * object.eta', 'Вт', 'выходная мощность равна входной, умноженной на КПД; источник: law:efficiency'),
  ('proc:transformer_operation', 3, 'object.P_loss_tr', 'agent.P_in_tr - object.P_out_tr', 'Вт', 'разность входной и выходной мощности переходит в потери; источник: law:network_power_balance'),
  ('proc:grid_overload', 1, 'object.I_load', 'agent.U / medium.R', 'А', 'ток нагрузки определяется законом Ома; источник: law:ohm, world:quantities'),
  ('proc:grid_overload', 2, 'object.P_load', 'agent.U * object.I_load', 'Вт', 'мощность нагрузки равна произведению напряжения на ток; источник: law:power, world:quantities'),
  ('proc:network_shutdown', 1, 'object.P_out_shutdown', 'object.P_load * 0', 'Вт', 'разомкнутая цепь не передаёт мощность; источник: закон сохранения энергии и описание электрической цепи'),
  ('proc:energy_accumulation', 1, 'object.q_store', 'object.q_store + (agent.inflow_store - object.outflow_store) * dt', 'Дж', 'запас изменяется на разность притока и оттока; источник: уравнение баланса, proc:a_accumulation');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:energy_transmission', 1, 'object.P_loss_line > 0', 'object', 'нагревается', '', 1, 'проводник теряет мощность на нагрев: {object.P_loss_line} Вт'),
  ('proc:transformer_operation', 1, 'object.P_out_tr > 0', 'object', 'передаёт энергию', '', 1, 'трансформатор передаёт {object.P_out_tr} Вт при напряжении {object.U_out_tr} В'),
  ('proc:grid_overload', 1, 'object.I_load > object.I_limit_grid', 'object', 'перегружена', 'proc:network_shutdown', 0, 'сеть перегружена: ток {object.I_load} А превысил порог {object.I_limit_grid} А'),
  ('proc:network_shutdown', 1, 'object.P_out_shutdown <= 0', 'object', 'отключена', '', 1, 'сеть отключена: выходная мощность {object.P_out_shutdown} Вт'),
  ('proc:energy_accumulation', 1, 'object.q_store >= object.q_limit_store', 'object', 'заряжен', '', 1, 'накопитель достиг предела запаса: {object.q_store} Дж');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:energy_transmission', 'is_a', 'proc:a_transfer', 'энергия переносится от источника к сети по проводнику', 'world:dynamics/dk3power/30'),
  ('proc:energy_transmission', 'is_a', 'proc:a_accumulation', 'потери накапливаются в виде теплоты проводника', 'world:dynamics/dk3power/30'),
  ('proc:energy_transmission', 'concept', 'obj:electrical_network', NULL, 'world:dynamics/dk3power/30'),
  ('proc:energy_transmission', 'law', 'law:network_resistive_loss', NULL, 'world:dynamics/dk3power/30'),
  ('proc:energy_transmission', 'causes', 'proc:resistive_heating', 'потери в проводнике вызывают нагрев током', 'world:dynamics/dk3power/30'),
  ('proc:transformer_operation', 'is_a', 'proc:a_transformation', 'напряжение и ток преобразуются между обмотками при передаче энергии', 'world:dynamics/dk3power/30'),
  ('proc:transformer_operation', 'is_a', 'proc:a_transfer', 'энергия передаётся между обмотками', 'world:dynamics/dk3power/30'),
  ('proc:transformer_operation', 'concept', 'obj:transformer', NULL, 'world:dynamics/dk3power/30'),
  ('proc:transformer_operation', 'law', 'law:transformer_ratio', NULL, 'world:dynamics/dk3power/30'),
  ('proc:grid_overload', 'is_a', 'proc:a_threshold', 'ток нагрузки пересекает допустимый порог сети', 'world:dynamics/dk3power/30'),
  ('proc:grid_overload', 'is_a', 'proc:a_failure', 'перегрузка переводит сеть в аварийное состояние', 'world:dynamics/dk3power/30'),
  ('proc:grid_overload', 'concept', 'obj:electrical_network', NULL, 'world:dynamics/dk3power/30'),
  ('proc:grid_overload', 'causes', 'proc:network_shutdown', 'защита отключает перегруженную сеть', 'world:dynamics/dk3power/30'),
  ('proc:network_shutdown', 'is_a', 'proc:a_depletion', 'передаваемая мощность убывает до нуля при размыкании', 'world:dynamics/dk3power/30'),
  ('proc:network_shutdown', 'concept', 'obj:electrical_network', NULL, 'world:dynamics/dk3power/30'),
  ('proc:network_shutdown', 'prevents', 'proc:current_flow', 'размыкание прекращает ток в сети', 'world:dynamics/dk3power/30'),
  ('proc:energy_accumulation', 'is_a', 'proc:a_accumulation', 'запас электрической энергии растёт при превышении притока над оттоком', 'world:dynamics/dk3power/30'),
  ('proc:energy_accumulation', 'is_a', 'proc:a_threshold', 'накопитель переходит порог полного запаса', 'world:dynamics/dk3power/30'),
  ('proc:energy_accumulation', 'is_a', 'proc:a_transfer', 'источник передаёт энергию накопителю', 'world:dynamics/dk3power/30'),
  ('proc:energy_accumulation', 'concept', 'obj:energy', NULL, 'world:dynamics/dk3power/30'),
  ('proc:energy_accumulation', 'enables', 'proc:capacitor_discharge', 'накопленный запас может быть отдан при разряде', 'world:dynamics/dk3power/30'),
  ('proc:energy_accumulation', 'opposite', 'proc:capacitor_discharge', 'заряд и разряд изменяют запас в противоположных направлениях', 'world:dynamics/dk3power/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:energy_transmission', 'proc:a_transfer', 'object.flow', 'object.I_line', 'world:dynamics/dk3power/30'),
  ('proc:energy_transmission', 'proc:a_accumulation', 'object.q', 'object.Q_line', 'world:dynamics/dk3power/30'),
  ('proc:energy_transmission', 'proc:a_accumulation', 'object.inflow', 'object.P_loss_line', 'world:dynamics/dk3power/30'),
  ('proc:transformer_operation', 'proc:a_transformation', 'object.q', 'object.U_out_tr', 'world:dynamics/dk3power/30'),
  ('proc:grid_overload', 'proc:a_threshold', 'object.q', 'object.I_load', 'world:dynamics/dk3power/30'),
  ('proc:grid_overload', 'proc:a_threshold', 'object.q_limit', 'object.I_limit_grid', 'world:dynamics/dk3power/30'),
  ('proc:network_shutdown', 'proc:a_depletion', 'object.q', 'object.P_out_shutdown', 'world:dynamics/dk3power/30'),
  ('proc:energy_accumulation', 'proc:a_accumulation', 'object.q', 'object.q_store', 'world:dynamics/dk3power/30'),
  ('proc:energy_accumulation', 'proc:a_accumulation', 'object.inflow', 'agent.inflow_store', 'world:dynamics/dk3power/30'),
  ('proc:energy_accumulation', 'proc:a_accumulation', 'object.outflow', 'object.outflow_store', 'world:dynamics/dk3power/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:electrical_conductor', 'холодный', 'нагретый', 'proc:energy_transmission', 'потери мощности тока передались проводнику как теплота', 'self.Q_line > 0', 1, 'world:dynamics/dk3power/30'),
  ('obj:transformer', 'не работает', 'передаёт энергию', 'proc:transformer_operation', 'входная мощность и КПД трансформатора положительны', 'self.P_out_tr > 0', 1, 'world:dynamics/dk3power/30'),
  ('obj:electrical_network', 'исправная', 'перегружена', 'proc:grid_overload', 'ток нагрузки превышает допустимый порог сети', 'self.I_load > self.I_limit_grid', 0, 'world:dynamics/dk3power/30'),
  ('obj:electrical_network', 'включена', 'отключена', 'proc:network_shutdown', 'коммутирующее устройство разомкнуло сеть после перегрузки', 'self.P_out_shutdown <= 0', 1, 'world:dynamics/dk3power/30'),
  ('obj:capacitor', 'разряжен', 'заряжен', 'proc:energy_accumulation', 'запас достиг предела накопителя', 'self.q_store >= self.q_limit_store', 1, 'world:dynamics/dk3power/30');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('I_line', 'current_strength', 'сила тока линии', 'А', 1),
  ('P_loss_line', 'line_loss_power', 'потери мощности линии', 'Вт', 1),
  ('Q_line', 'line_heat_energy', 'теплота проводника', 'Дж', 1),
  ('U_in_tr', 'input_voltage', 'входное напряжение трансформатора', 'В', 1),
  ('U_out_tr', 'output_voltage', 'выходное напряжение трансформатора', 'В', 1),
  ('P_in_tr', 'transformer_input_power', 'входная мощность трансформатора', 'Вт', 1),
  ('P_out_tr', 'transformer_output_power', 'выходная мощность трансформатора', 'Вт', 1),
  ('P_loss_tr', 'transformer_loss_power', 'потери мощности трансформатора', 'Вт', 1),
  ('I_load', 'load_current', 'ток нагрузки сети', 'А', 1),
  ('P_load', 'load_power', 'мощность нагрузки сети', 'Вт', 1),
  ('I_limit_grid', 'grid_current_limit', 'допустимый ток сети', 'А', 1),
  ('P_out_shutdown', 'shutdown_output_power', 'выходная мощность после отключения', 'Вт', 1),
  ('q_store', 'stored_energy', 'запасённая энергия', 'Дж', 1),
  ('inflow_store', 'energy_inflow', 'приток энергии', 'Вт', 1),
  ('outflow_store', 'energy_outflow', 'отток энергии', 'Вт', 1),
  ('q_limit_store', 'storage_energy_limit', 'предел запаса энергии', 'Дж', 1);

-- Числа испытаний ниже являются входами сцен, а не свойствами всех сетей и устройств.
-- php Rita/tools/dynamics.php --process=proc:energy_transmission --env=exec:earth_surface --roles=agent:obj:power_source,object:obj:electrical_conductor,medium:obj:electrical_network --set=agent.U:220,object.R:2,object.Q_line:0
-- php Rita/tools/dynamics.php --process=proc:energy_transmission --env=exec:moon_surface --roles=agent:obj:power_source,object:obj:electrical_conductor,medium:obj:electrical_network --set=agent.U:220,object.R:2,object.Q_line:0
-- php Rita/tools/dynamics.php --process=proc:transformer_operation --env=exec:earth_surface --roles=agent:obj:power_source,object:obj:transformer,medium:obj:electrical_network --set=agent.U_in_tr:220,object.N_secondary:100,object.N_primary:200,agent.P_in_tr:1000,object.eta:0.9
-- php Rita/tools/dynamics.php --process=proc:transformer_operation --env=exec:moon_surface --roles=agent:obj:power_source,object:obj:transformer,medium:obj:electrical_network --set=agent.U_in_tr:220,object.N_secondary:100,object.N_primary:200,agent.P_in_tr:1000,object.eta:0.9
-- php Rita/tools/dynamics.php --process=proc:grid_overload --env=exec:earth_surface --roles=agent:obj:power_source,object:obj:electrical_network,medium:obj:electrical_conductor --set=agent.U:220,medium.R:2,object.I_limit_grid:50
-- php Rita/tools/dynamics.php --process=proc:grid_overload --env=exec:moon_surface --roles=agent:obj:power_source,object:obj:electrical_network,medium:obj:electrical_conductor --set=agent.U:220,medium.R:2,object.I_limit_grid:50
-- php Rita/tools/dynamics.php --process=proc:network_shutdown --env=exec:earth_surface --roles=agent:obj:electronic_switch,object:obj:electrical_network,medium:obj:electrical_circuit --set=object.P_load:1000
-- php Rita/tools/dynamics.php --process=proc:network_shutdown --env=exec:moon_surface --roles=agent:obj:electronic_switch,object:obj:electrical_network,medium:obj:electrical_circuit --set=object.P_load:1000
-- php Rita/tools/dynamics.php --process=proc:energy_accumulation --env=exec:earth_surface --roles=agent:obj:power_source,object:obj:capacitor,medium:obj:electrical_circuit --set=object.q_store:0,agent.inflow_store:100,object.outflow_store:20,object.q_limit_store:200
-- php Rita/tools/dynamics.php --process=proc:energy_accumulation --env=exec:moon_surface --roles=agent:obj:power_source,object:obj:capacitor,medium:obj:electrical_circuit --set=object.q_store:0,agent.inflow_store:100,object.outflow_store:20,object.q_limit_store:200
