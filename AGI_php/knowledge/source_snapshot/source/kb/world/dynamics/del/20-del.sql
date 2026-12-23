-- Электричество и энергия: заряд и разряд конденсатора и аккумулятора.
-- Численные параметры изделий не задаются: ёмкость, сопротивление, напряжение,
-- мощность и скорость саморазряда приходят из сцены.
-- Метка строк — source = 'world:dynamics/del/20'.

DELETE FROM rita_law_term WHERE source = 'world:dynamics/del/20';
DELETE FROM rita_law WHERE source = 'world:dynamics/del/20';
DELETE FROM rita_process WHERE source = 'world:dynamics/del/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/del/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/del/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/del/20';
DELETE FROM rita_process_role WHERE process IN (
  'proc:capacitor_charging', 'proc:capacitor_discharging', 'proc:capacitor_self_discharge',
  'proc:battery_charging', 'proc:battery_discharging', 'proc:battery_self_discharge'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:capacitor_charging', 'proc:capacitor_discharging', 'proc:capacitor_self_discharge',
  'proc:battery_charging', 'proc:battery_discharging', 'proc:battery_self_discharge'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:capacitor_charging', 'proc:capacitor_discharging', 'proc:capacitor_self_discharge',
  'proc:battery_charging', 'proc:battery_discharging', 'proc:battery_self_discharge'
);
DELETE FROM rita_process_verb WHERE process IN (
  'proc:capacitor_charging', 'proc:capacitor_discharging', 'proc:capacitor_self_discharge',
  'proc:battery_charging', 'proc:battery_discharging', 'proc:battery_self_discharge'
);

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:capacitor_rc', 'заряд и разряд конденсатора в цепи RC', 'tau = R*C',
   'постоянная времени последовательной RC-цепи равна произведению сопротивления на ёмкость; источник: учебник физики, раздел «Колебательный контур и переходные процессы», определение постоянной времени RC-цепи', 'world:dynamics/del/20'),
  ('law:capacitor_voltage_charge', 'напряжение заряжаемого конденсатора', 'dU/dt = (U_source - U)/R*C',
   'скорость изменения напряжения конденсатора определяется разностью напряжений и сопротивлением цепи; источник: учебник физики, раздел «Зарядка конденсатора через сопротивление», закон Ома и q = C*U', 'world:dynamics/del/20'),
  ('law:capacitor_voltage_discharge', 'напряжение разряжаемого конденсатора', 'dU/dt = -U/(R*C)',
   'при разряде напряжение и заряд убывают по экспоненциальному закону с постоянной времени tau = R*C; источник: учебник физики, раздел «Разрядка конденсатора через сопротивление»', 'world:dynamics/del/20'),
  ('law:battery_capacity_balance', 'баланс заряда аккумулятора', 'q = q + (inflow - outflow)*dt',
   'запас заряда аккумулятора изменяется разностью входящего и выходящего потоков; источник: учебник физики, раздел «Электрический ток и электроёмкость», уравнение баланса заряда', 'world:dynamics/del/20'),
  ('law:battery_self_discharge', 'саморазряд аккумулятора', 'dq/dt = -rate*q',
   'при саморазряде скорость убыли запаса пропорциональна оставшемуся запасу; источник: IEC 61960-3, раздел о хранении и саморазряде аккумуляторов; конкретная скорость зависит от химии, температуры и изделия', 'world:dynamics/del/20');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:capacitor_rc', 1, 'obj:resistance', 'R', 'Ом', 'world:dynamics/del/20'),
  ('law:capacitor_rc', 2, 'obj:capacitance', 'C', 'Ф', 'world:dynamics/del/20'),
  ('law:capacitor_rc', 3, 'obj:time', 'tau', 'с', 'world:dynamics/del/20'),
  ('law:capacitor_voltage_charge', 1, 'obj:voltage', 'U', 'В', 'world:dynamics/del/20'),
  ('law:capacitor_voltage_discharge', 1, 'obj:voltage', 'U', 'В', 'world:dynamics/del/20'),
  ('law:battery_capacity_balance', 1, 'obj:electric_charge', 'q', 'Кл', 'world:dynamics/del/20'),
  ('law:battery_self_discharge', 1, 'obj:electric_charge', 'q', 'Кл', 'world:dynamics/del/20');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:capacitor_charging', 'зарядка конденсатора', 'electric', 'заряд конденсатора растёт при подключении к источнику через сопротивление; приближение к напряжению источника имеет постоянную времени RC', 'world:dynamics/del/20'),
  ('proc:capacitor_discharging', 'разрядка конденсатора', 'electric', 'конденсатор отдаёт заряд через сопротивление; напряжение убывает с постоянной времени RC', 'world:dynamics/del/20'),
  ('proc:capacitor_self_discharge', 'саморазряд конденсатора', 'electric', 'заряд конденсатора убывает через внутреннюю утечку без внешней нагрузки', 'world:dynamics/del/20'),
  ('proc:battery_charging', 'зарядка аккумулятора', 'electric', 'аккумулятор получает электрический заряд до заданной ёмкости', 'world:dynamics/del/20'),
  ('proc:battery_discharging', 'разрядка аккумулятора', 'electric', 'аккумулятор отдаёт запас электрического заряда нагрузке до его исчерпания', 'world:dynamics/del/20'),
  ('proc:battery_self_discharge', 'саморазряд аккумулятора', 'electric', 'аккумулятор теряет часть запаса заряда при хранении без внешней нагрузки', 'world:dynamics/del/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:capacitor_charging', 'agent', 'obj:power_source', 'источник напряжения'),
  ('proc:capacitor_charging', 'object', 'obj:capacitor', 'конденсатор'),
  ('proc:capacitor_charging', 'medium', 'obj:electrical_circuit', 'цепь с сопротивлением'),
  ('proc:capacitor_discharging', 'object', 'obj:capacitor', 'конденсатор'),
  ('proc:capacitor_discharging', 'medium', 'obj:electrical_circuit', 'разрядная цепь'),
  ('proc:capacitor_self_discharge', 'object', 'obj:capacitor', 'конденсатор'),
  ('proc:battery_charging', 'agent', 'obj:power_source', 'источник зарядки'),
  ('proc:battery_charging', 'object', 'obj:battery', 'аккумулятор'),
  ('proc:battery_charging', 'medium', 'obj:electricity', 'электрический ток'),
  ('proc:battery_discharging', 'object', 'obj:battery', 'аккумулятор'),
  ('proc:battery_discharging', 'medium', 'obj:electricity', 'электрический ток'),
  ('proc:battery_self_discharge', 'object', 'obj:battery', 'аккумулятор');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:capacitor_charging', 1, 'object.U', 'object.U + (agent.U - object.U) / (object.R * object.C) * dt', 'В', 'напряжение приближается к напряжению источника; дискретная форма уравнения RC-цепи, источник: law:capacitor_voltage_charge'),
  ('proc:capacitor_charging', 2, 'object.q', 'object.C * object.U', 'Кл', 'заряд конденсатора равен произведению ёмкости на напряжение, q = C*U; источник: law:capacitor_voltage_charge'),
  ('proc:capacitor_discharging', 1, 'object.U', 'max(0, object.U - object.U / (object.R * object.C) * dt)', 'В', 'напряжение убывает пропорционально оставшемуся напряжению; дискретная форма уравнения разряда RC, источник: law:capacitor_voltage_discharge'),
  ('proc:capacitor_discharging', 2, 'object.q', 'object.C * object.U', 'Кл', 'заряд конденсатора равен произведению ёмкости на напряжение, q = C*U; источник: law:capacitor_voltage_discharge'),
  ('proc:capacitor_self_discharge', 1, 'object.q', 'max(0, object.q - object.rate * object.q * dt)', 'Кл', 'саморазряд пропорционален оставшемуся заряду; источник: law:battery_self_discharge, модель первого порядка'),
  ('proc:battery_charging', 1, 'object.q', 'min(object.q_capacity, object.q + agent.I * dt)', 'Кл', 'заряд аккумулятора увеличивается на входящий заряд I*dt до ёмкости; источник: law:battery_capacity_balance'),
  ('proc:battery_discharging', 1, 'object.q', 'max(0, object.q - object.I * dt)', 'Кл', 'запас аккумулятора уменьшается на отданный заряд I*dt и не становится отрицательным; источник: law:battery_capacity_balance'),
  ('proc:battery_self_discharge', 1, 'object.q', 'max(0, object.q - object.rate * object.q * dt)', 'Кл', 'саморазряд пропорционален оставшемуся заряду; источник: law:battery_self_discharge');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:capacitor_charging', 1, 'object.U >= agent.U', 'object', 'заряжен', '', 1, 'конденсатор заряжен: напряжение {object.U} В достигло напряжения источника {agent.U} В'),
  ('proc:capacitor_discharging', 1, 'object.U <= object.U_limit', 'object', 'разряжен', '', 1, 'конденсатор практически разряжен: напряжение {object.U} В достигло порога {object.U_limit} В'),
  ('proc:capacitor_self_discharge', 1, 'object.q <= object.q_limit', 'object', 'разряжен', '', 1, 'саморазряд конденсатора завершён: заряд {object.q} Кл достиг порога {object.q_limit} Кл'),
  ('proc:battery_charging', 1, 'object.q >= object.q_capacity', 'object', 'заряжен', '', 1, 'аккумулятор заряжен: запас {object.q} Кл достиг ёмкости {object.q_capacity} Кл'),
  ('proc:battery_discharging', 1, 'object.q <= 0', 'object', 'разряжен', '', 1, 'аккумулятор разряжен: запас {object.q} Кл'),
  ('proc:battery_self_discharge', 1, 'object.q <= object.q_limit', 'object', 'разряжен', '', 1, 'саморазряд аккумулятора завершён: заряд {object.q} Кл достиг порога {object.q_limit} Кл');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:capacitor_charging', 'is_a', 'proc:a_accumulation', 'заряд накапливается в конденсаторе', 'world:dynamics/del/20'),
  ('proc:capacitor_charging', 'is_a', 'proc:a_threshold', 'напряжение достигает напряжения источника', 'world:dynamics/del/20'),
  ('proc:capacitor_charging', 'concept', 'obj:capacitor', NULL, 'world:dynamics/del/20'),
  ('proc:capacitor_charging', 'law', 'law:capacitor_voltage_charge', NULL, 'world:dynamics/del/20'),
  ('proc:capacitor_charging', 'opposite', 'proc:capacitor_discharging', 'зарядка и разрядка изменяют заряд в противоположных направлениях', 'world:dynamics/del/20'),
  ('proc:capacitor_discharging', 'is_a', 'proc:a_decay', 'напряжение убывает пропорционально оставшемуся', 'world:dynamics/del/20'),
  ('proc:capacitor_discharging', 'concept', 'obj:capacitor', NULL, 'world:dynamics/del/20'),
  ('proc:capacitor_discharging', 'law', 'law:capacitor_voltage_discharge', NULL, 'world:dynamics/del/20'),
  ('proc:capacitor_discharging', 'opposite', 'proc:capacitor_charging', 'разрядка противоположна зарядке', 'world:dynamics/del/20'),
  ('proc:capacitor_self_discharge', 'is_a', 'proc:a_decay', 'утечка уменьшает заряд пропорционально остатку', 'world:dynamics/del/20'),
  ('proc:capacitor_self_discharge', 'concept', 'obj:capacitor', NULL, 'world:dynamics/del/20'),
  ('proc:capacitor_self_discharge', 'causes', 'proc:capacitor_discharging', 'саморазряд является разрядом через внутреннюю утечку', 'world:dynamics/del/20'),
  ('proc:battery_charging', 'is_a', 'proc:a_accumulation', 'заряд аккумулятора накапливается до ёмкости', 'world:dynamics/del/20'),
  ('proc:battery_charging', 'is_a', 'proc:a_threshold', 'запас аккумулятора достигает предельной ёмкости', 'world:dynamics/del/20'),
  ('proc:battery_charging', 'is_a', 'proc:a_transfer', 'электрический заряд передаётся от источника аккумулятору', 'world:dynamics/del/20'),
  ('proc:battery_charging', 'concept', 'obj:battery', NULL, 'world:dynamics/del/20'),
  ('proc:battery_charging', 'law', 'law:battery_capacity_balance', NULL, 'world:dynamics/del/20'),
  ('proc:battery_charging', 'opposite', 'proc:battery_discharging', 'зарядка и разрядка изменяют запас аккумулятора в противоположных направлениях', 'world:dynamics/del/20'),
  ('proc:battery_discharging', 'is_a', 'proc:a_depletion', 'заряд аккумулятора убывает при отдаче тока', 'world:dynamics/del/20'),
  ('proc:battery_discharging', 'concept', 'obj:battery', NULL, 'world:dynamics/del/20'),
  ('proc:battery_discharging', 'law', 'law:battery_capacity_balance', NULL, 'world:dynamics/del/20'),
  ('proc:battery_discharging', 'opposite', 'proc:battery_charging', 'разрядка противоположна зарядке', 'world:dynamics/del/20'),
  ('proc:battery_self_discharge', 'is_a', 'proc:a_decay', 'саморазряд уменьшает запас пропорционально остатку', 'world:dynamics/del/20'),
  ('proc:battery_self_discharge', 'concept', 'obj:battery', NULL, 'world:dynamics/del/20'),
  ('proc:battery_self_discharge', 'law', 'law:battery_self_discharge', NULL, 'world:dynamics/del/20'),
  ('proc:battery_self_discharge', 'causes', 'proc:battery_discharging', 'саморазряд уменьшает доступный запас аккумулятора', 'world:dynamics/del/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:capacitor_charging', 'proc:a_accumulation', 'object.q', 'object.q', 'world:dynamics/del/20'),
  ('proc:capacitor_charging', 'proc:a_accumulation', 'object.inflow', 'agent.U', 'world:dynamics/del/20'),
  ('proc:capacitor_discharging', 'proc:a_decay', 'object.q', 'object.U', 'world:dynamics/del/20'),
  ('proc:capacitor_discharging', 'proc:a_decay', 'object.rate', 'object.R', 'world:dynamics/del/20'),
  ('proc:capacitor_self_discharge', 'proc:a_decay', 'object.q', 'object.q', 'world:dynamics/del/20'),
  ('proc:capacitor_self_discharge', 'proc:a_decay', 'object.rate', 'object.rate', 'world:dynamics/del/20'),
  ('proc:battery_charging', 'proc:a_accumulation', 'object.q', 'object.q', 'world:dynamics/del/20'),
  ('proc:battery_charging', 'proc:a_accumulation', 'object.inflow', 'agent.I', 'world:dynamics/del/20'),
  ('proc:battery_discharging', 'proc:a_depletion', 'object.q', 'object.q', 'world:dynamics/del/20'),
  ('proc:battery_discharging', 'proc:a_depletion', 'object.outflow', 'object.I', 'world:dynamics/del/20'),
  ('proc:battery_self_discharge', 'proc:a_decay', 'object.q', 'object.q', 'world:dynamics/del/20'),
  ('proc:battery_self_discharge', 'proc:a_decay', 'object.rate', 'object.rate', 'world:dynamics/del/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:capacitor', 'разряжен', 'заряжается', 'proc:capacitor_charging', 'напряжение источника выше напряжения конденсатора', 'self.U < self.U_source', 1, 'world:dynamics/del/20'),
  ('obj:capacitor', 'разряжен', 'заряжен', 'proc:capacitor_charging', 'напряжение конденсатора достигло напряжения источника', 'self.U >= self.U_source', 1, 'world:dynamics/del/20'),
  ('obj:capacitor', 'заряжен', 'разряжается', 'proc:capacitor_discharging', 'конденсатор подключён к разрядному сопротивлению', 'self.U > 0', 1, 'world:dynamics/del/20'),
  ('obj:capacitor', 'заряжен', 'разряжен', 'proc:capacitor_discharging', 'напряжение конденсатора достигло заданного порога', 'self.U <= self.U_limit', 1, 'world:dynamics/del/20'),
  ('obj:capacitor', 'заряжен', 'разряжен', 'proc:capacitor_self_discharge', 'заряд уменьшился до заданного порога через внутреннюю утечку', 'self.q <= self.q_limit', 1, 'world:dynamics/del/20'),
  ('obj:battery', 'разряжена', 'заряжается', 'proc:battery_charging', 'в аккумулятор поступает положительный ток и запас ниже ёмкости', 'self.q < self.q_capacity and self.I > 0', 1, 'world:dynamics/del/20'),
  ('obj:battery', 'разряжена', 'заряжена', 'proc:battery_charging', 'запас аккумулятора достиг ёмкости', 'self.q >= self.q_capacity', 1, 'world:dynamics/del/20'),
  ('obj:battery', 'заряжена', 'разряжается', 'proc:battery_discharging', 'аккумулятор отдаёт ток при положительном запасе', 'self.q > 0 and self.I > 0', 1, 'world:dynamics/del/20'),
  ('obj:battery', 'заряжена', 'разряжена', 'proc:battery_discharging', 'запас аккумулятора исчерпан', 'self.q <= 0', 1, 'world:dynamics/del/20'),
  ('obj:battery', 'заряжена', 'разряжена', 'proc:battery_self_discharge', 'саморазряд уменьшил запас до заданного порога', 'self.q <= self.q_limit', 1, 'world:dynamics/del/20');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('C', 'capacitance', 'электрическая ёмкость', 'Ф', 1),
  ('tau_RC', 'rc_time_constant', 'постоянная времени RC-цепи', 'с', 1),
  ('U_source', 'source_voltage', 'напряжение источника', 'В', 1),
  ('U_cap', 'capacitor_voltage', 'напряжение конденсатора', 'В', 1),
  ('q_cap', 'capacitor_charge', 'заряд конденсатора', 'Кл', 1),
  ('q_capacity', 'battery_capacity', 'ёмкость аккумулятора', 'Кл', 1),
  ('q_battery', 'battery_charge', 'заряд аккумулятора', 'Кл', 1),
  ('rate_self_discharge', 'self_discharge_rate', 'скорость саморазряда', '1/с', 1);

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:capacitor_charging', 'заряжаться'), ('proc:capacitor_charging', 'зарядить'), ('proc:capacitor_charging', 'заряжать'),
  ('proc:capacitor_discharging', 'разряжаться'), ('proc:capacitor_discharging', 'разрядить'), ('proc:capacitor_discharging', 'разряжать'),
  ('proc:battery_charging', 'заряжаться'), ('proc:battery_charging', 'зарядить'), ('proc:battery_charging', 'заряжать'),
  ('proc:battery_discharging', 'разряжаться'), ('proc:battery_discharging', 'разрядить'), ('proc:battery_discharging', 'разряжать');

-- Одинаковые входы на двух средах: электрические процессы не используют g среды.
-- php Rita/tools/dynamics.php --process=proc:capacitor_charging --env=exec:earth_surface --roles=agent:obj:power_source,object:obj:capacitor,medium:obj:electrical_circuit --set=agent.U:10,object.U:0,object.C:1,object.R:1
-- php Rita/tools/dynamics.php --process=proc:capacitor_charging --env=exec:moon_surface --roles=agent:obj:power_source,object:obj:capacitor,medium:obj:electrical_circuit --set=agent.U:10,object.U:0,object.C:1,object.R:1
-- php Rita/tools/dynamics.php --process=proc:capacitor_discharging --env=exec:earth_surface --roles=object:obj:capacitor,medium:obj:electrical_circuit --set=object.U:10,object.U_limit:0.1,object.C:1,object.R:1
-- php Rita/tools/dynamics.php --process=proc:capacitor_discharging --env=exec:moon_surface --roles=object:obj:capacitor,medium:obj:electrical_circuit --set=object.U:10,object.U_limit:0.1,object.C:1,object.R:1
-- php Rita/tools/dynamics.php --process=proc:battery_charging --env=exec:earth_surface --roles=agent:obj:power_source,object:obj:battery,medium:obj:electricity --set=object.q:0,object.q_capacity:100,agent.I:10
-- php Rita/tools/dynamics.php --process=proc:battery_charging --env=exec:moon_surface --roles=agent:obj:power_source,object:obj:battery,medium:obj:electricity --set=object.q:0,object.q_capacity:100,agent.I:10
-- php Rita/tools/dynamics.php --process=proc:battery_discharging --env=exec:earth_surface --roles=object:obj:battery,medium:obj:electricity --set=object.q:100,object.I:10
-- php Rita/tools/dynamics.php --process=proc:battery_discharging --env=exec:moon_surface --roles=object:obj:battery,medium:obj:electricity --set=object.q:100,object.I:10
-- Для саморазряда скорость и начальный запас задаются сценой аналогично:
-- php Rita/tools/dynamics.php --process=proc:battery_self_discharge --env=exec:earth_surface --roles=object:obj:battery --set=object.q:100,object.q_limit:0.1,object.rate:0.5
-- php Rita/tools/dynamics.php --process=proc:battery_self_discharge --env=exec:moon_surface --roles=object:obj:battery --set=object.q:100,object.q_limit:0.1,object.rate:0.5
