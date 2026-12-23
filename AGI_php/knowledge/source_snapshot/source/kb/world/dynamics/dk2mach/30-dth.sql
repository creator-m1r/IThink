-- Динамика машин и механизмов: зубчатая и ременная передачи, поток вентилятора,
-- гидравлическое прессование; связи с уже принадлежащими другим дорожкам насосом
-- и накоплением энергии пружиной. Численные свойства изделий не выдумываются:
-- сцены получают входы через --set.
-- Метка строк: source = 'world:dynamics/dk2mach/30'.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk2mach/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2mach/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2mach/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2mach/30';
DELETE FROM rita_law WHERE source = 'world:dynamics/dk2mach/30';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dk2mach/30';
DELETE FROM rita_process_role WHERE process IN (
  'proc:gear_transmission', 'proc:belt_transmission',
  'proc:fan_airflow', 'proc:hydraulic_pressing'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:gear_transmission', 'proc:belt_transmission',
  'proc:fan_airflow', 'proc:hydraulic_pressing'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:gear_transmission', 'proc:belt_transmission',
  'proc:fan_airflow', 'proc:hydraulic_pressing'
);
DELETE FROM rita_param_sym WHERE sym IN
  ('omega_in', 'omega_out', 'torque_in', 'torque_out', 'z', 'd',
   'Q_air', 'flow_air', 'q_air', 'q_air_limit', 'p_hyd', 'A_press',
   'F_press', 'F_press_limit', 'x_press', 'v_press');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:dk2mach_gear_ratio', 'передаточное отношение зубчатой передачи',
   'omega_in*z_in = omega_out*z_out',
   'в идеализированной зубчатой передаче окружные скорости в зацеплении равны; источник: учебник «Детали машин», раздел о зубчатых передачах',
   'world:dynamics/dk2mach/30'),
  ('law:dk2mach_belt_ratio', 'передаточное отношение ременной передачи',
   'omega_in*d_in = omega_out*d_out',
   'в идеализированной ременной передаче скорости ремня на шкивах равны без проскальзывания; источник: учебник «Детали машин», раздел о ремённых передачах',
   'world:dynamics/dk2mach/30'),
  ('law:dk2mach_pascal', 'закон Паскаля', 'p1 = p2',
   'давление, приложенное к жидкости в замкнутом сосуде, передаётся без изменения по всем направлениям; источник: учебник физики, раздел «Давление жидкостей и газов»',
   'world:dynamics/dk2mach/30');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:dk2mach_gear_ratio', 1, 'obj:angular_velocity', 'omega_in', 'рад/с', 'world:dynamics/dk2mach/30'),
  ('law:dk2mach_gear_ratio', 2, 'obj:angular_velocity', 'omega_out', 'рад/с', 'world:dynamics/dk2mach/30'),
  ('law:dk2mach_gear_ratio', 3, 'obj:physical_quantity', 'z_in', '1', 'world:dynamics/dk2mach/30'),
  ('law:dk2mach_gear_ratio', 4, 'obj:physical_quantity', 'z_out', '1', 'world:dynamics/dk2mach/30'),
  ('law:dk2mach_belt_ratio', 1, 'obj:angular_velocity', 'omega_in', 'рад/с', 'world:dynamics/dk2mach/30'),
  ('law:dk2mach_belt_ratio', 2, 'obj:angular_velocity', 'omega_out', 'рад/с', 'world:dynamics/dk2mach/30'),
  ('law:dk2mach_belt_ratio', 3, 'obj:distance', 'd_in', 'м', 'world:dynamics/dk2mach/30'),
  ('law:dk2mach_belt_ratio', 4, 'obj:distance', 'd_out', 'м', 'world:dynamics/dk2mach/30'),
  ('law:dk2mach_pascal', 1, 'obj:pressure', 'p1', 'Па', 'world:dynamics/dk2mach/30'),
  ('law:dk2mach_pascal', 2, 'obj:pressure', 'p2', 'Па', 'world:dynamics/dk2mach/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:gear_transmission', 'работа зубчатой передачи', 'motion', 'зубчатое колесо передаёт вращение и крутящий момент другому колесу через зацепление зубьев', 'world:dynamics/dk2mach/30'),
  ('proc:belt_transmission', 'работа ременной передачи', 'motion', 'ведущий вал передаёт вращение ведомому валу натянутым ремнём без проскальзывания', 'world:dynamics/dk2mach/30'),
  ('proc:fan_airflow', 'работа вентилятора', 'motion', 'вращающиеся лопасти вентилятора сообщают воздуху поток', 'world:dynamics/dk2mach/30'),
  ('proc:hydraulic_pressing', 'работа гидравлического пресса', 'load', 'давление жидкости передаётся поршню и создаёт силу на заготовке', 'world:dynamics/dk2mach/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:gear_transmission', 'agent', 'obj:gear_wheel', 'ведущее зубчатое колесо'),
  ('proc:gear_transmission', 'object', 'obj:gear_wheel', 'ведомое зубчатое колесо'),
  ('proc:gear_transmission', 'tool', 'obj:gear_pair', 'зубчатая пара'),
  ('proc:belt_transmission', 'agent', 'obj:shaft', 'ведущий вал'),
  ('proc:belt_transmission', 'object', 'obj:shaft', 'ведомый вал'),
  ('proc:belt_transmission', 'tool', 'obj:belt_drive', 'ременная передача'),
  ('proc:fan_airflow', 'agent', 'obj:fan', 'вентилятор'),
  ('proc:fan_airflow', 'object', 'obj:air', 'воздух'),
  ('proc:hydraulic_pressing', 'agent', 'obj:hydraulic_press', 'гидравлический пресс'),
  ('proc:hydraulic_pressing', 'object', 'obj:workpiece', 'заготовка'),
  ('proc:hydraulic_pressing', 'medium', 'obj:liquid', 'рабочая жидкость');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:gear_transmission', 1, 'object.omega_out', 'agent.omega_in * agent.z / object.z', 'рад/с', 'передаточное отношение из равенства окружных скоростей зубьев; источник: law:dk2mach_gear_ratio'),
  ('proc:gear_transmission', 2, 'object.torque_out', 'agent.torque_in * object.z / agent.z', 'Н·м', 'в идеализированной передаче момент изменяется обратно частоте вращения; источник: учебник «Детали машин»'),
  ('proc:belt_transmission', 1, 'object.omega_out', 'agent.omega_in * agent.d / object.d', 'рад/с', 'скорость ремня одинакова на шкивах без проскальзывания; источник: law:dk2mach_belt_ratio'),
  ('proc:belt_transmission', 2, 'object.torque_out', 'agent.torque_in * object.d / agent.d', 'Н·м', 'идеализированное преобразование момента через отношение диаметров; источник: учебник «Детали машин»'),
  ('proc:fan_airflow', 1, 'object.flow_air', 'agent.Q_air', 'м³/с', 'вентилятор задаёт объёмный расход воздуха; величина является входом сцены'),
  ('proc:fan_airflow', 2, 'object.q_air', 'object.q_air + object.flow_air * dt', 'м³', 'объём прошедшего воздуха накапливается по уравнению баланса'),
  ('proc:hydraulic_pressing', 1, 'object.F_press', 'agent.p_hyd * object.A_press', 'Н', 'сила на поршне равна давлению, умноженному на площадь; определение давления и закон Паскаля'),
  ('proc:hydraulic_pressing', 2, 'object.v_press', 'max(0, object.v_press + object.F_press / object.m * dt)', 'м/с', 'ускорение заготовки в условной сцене по второму закону Ньютона'),
  ('proc:hydraulic_pressing', 3, 'object.x_press', 'object.x_press + object.v_press * dt', 'м', 'перемещение заготовки накапливается по скорости');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:gear_transmission', 1, 'object.omega_out > 0', 'object', 'вращается', '', 1, 'ведомое зубчатое колесо вращается со скоростью {object.omega_out} рад/с'),
  ('proc:belt_transmission', 1, 'object.omega_out > 0', 'object', 'вращается', '', 1, 'ведомый вал вращается со скоростью {object.omega_out} рад/с'),
  ('proc:fan_airflow', 1, 'object.q_air >= object.q_air_limit', 'object', 'поток создан', '', 1, 'вентилятор переместил объём воздуха {object.q_air} м³'),
  ('proc:hydraulic_pressing', 1, 'object.F_press >= object.F_press_limit', 'object', 'сжат', '', 1, 'заготовка сжата силой {object.F_press} Н');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('omega_in', 'angular_velocity_input', 'угловая скорость ведущего звена', 'рад/с', 1),
  ('omega_out', 'angular_velocity_output', 'угловая скорость ведомого звена', 'рад/с', 1),
  ('torque_in', 'input_torque', 'входной крутящий момент', 'Н·м', 1),
  ('torque_out', 'output_torque', 'выходной крутящий момент', 'Н·м', 1),
  ('z', 'tooth_count', 'число зубьев', '1', 1),
  ('d', 'pulley_diameter', 'диаметр шкива', 'м', 1),
  ('Q_air', 'air_flow_rate', 'объёмный расход воздуха', 'м³/с', 1),
  ('flow_air', 'air_flow', 'поток воздуха', 'м³/с', 1),
  ('q_air', 'air_volume', 'перемещённый объём воздуха', 'м³', 1),
  ('q_air_limit', 'air_volume_limit', 'целевой объём воздуха', 'м³', 1),
  ('p_hyd', 'hydraulic_pressure', 'давление жидкости', 'Па', 1),
  ('A_press', 'pressing_area', 'площадь поршня', 'м²', 1),
  ('F_press', 'pressing_force', 'сила прессования', 'Н', 1),
  ('F_press_limit', 'pressing_force_limit', 'целевая сила прессования', 'Н', 1),
  ('x_press', 'pressing_displacement', 'перемещение при прессовании', 'м', 1),
  ('v_press', 'pressing_speed', 'скорость при прессовании', 'м/с', 1);

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:gear_transmission', 'is_a', 'proc:a_transfer', 'вращение и момент передаются от ведущего колеса ведомому', 'world:dynamics/dk2mach/30'),
  ('proc:gear_transmission', 'is_a', 'proc:a_motion', 'оба колеса изменяют угловое положение', 'world:dynamics/dk2mach/30'),
  ('proc:gear_transmission', 'concept', 'obj:gear_transmission', 'зубчатая передача называет процесс', 'world:dynamics/dk2mach/30'),
  ('proc:gear_transmission', 'law', 'law:dk2mach_gear_ratio', 'скорости зубчатых колёс связаны передаточным отношением', 'world:dynamics/dk2mach/30'),
  ('proc:belt_transmission', 'is_a', 'proc:a_transfer', 'ремень передаёт вращение между валами', 'world:dynamics/dk2mach/30'),
  ('proc:belt_transmission', 'is_a', 'proc:a_motion', 'ведомый вал получает вращение', 'world:dynamics/dk2mach/30'),
  ('proc:belt_transmission', 'concept', 'obj:belt_drive', 'ременная передача называет процесс', 'world:dynamics/dk2mach/30'),
  ('proc:belt_transmission', 'law', 'law:dk2mach_belt_ratio', 'скорости ремня на шкивах связаны отношением диаметров', 'world:dynamics/dk2mach/30'),
  ('proc:fan_airflow', 'is_a', 'proc:a_transfer', 'вентилятор передаёт воздуху движение', 'world:dynamics/dk2mach/30'),
  ('proc:fan_airflow', 'is_a', 'proc:a_accumulation', 'перемещённый объём воздуха накапливается во времени', 'world:dynamics/dk2mach/30'),
  ('proc:fan_airflow', 'is_a', 'proc:a_threshold', 'ход сцены заканчивается при достижении целевого объёма воздуха', 'world:dynamics/dk2mach/30'),
  ('proc:fan_airflow', 'concept', 'obj:fan', 'вентилятор называет процесс движения воздуха', 'world:dynamics/dk2mach/30'),
  ('proc:fan_airflow', 'causes', 'proc:air_motion', 'созданный вентилятором поток вызывает движение воздуха', 'world:dynamics/dk2mach/30'),
  ('proc:hydraulic_pressing', 'is_a', 'proc:a_threshold', 'сила прессования достигает заданного предела', 'world:dynamics/dk2mach/30'),
  ('proc:hydraulic_pressing', 'is_a', 'proc:a_accumulation', 'перемещение заготовки накапливается по времени', 'world:dynamics/dk2mach/30'),
  ('proc:hydraulic_pressing', 'is_a', 'proc:a_transfer', 'давление жидкости передаёт силу поршню', 'world:dynamics/dk2mach/30'),
  ('proc:hydraulic_pressing', 'concept', 'obj:hydraulic_press', 'гидравлический пресс называет процесс', 'world:dynamics/dk2mach/30'),
  ('proc:hydraulic_pressing', 'law', 'law:dk2mach_pascal', 'давление жидкости передаётся поршню по закону Паскаля', 'world:dynamics/dk2mach/30'),
  ('proc:pump_operation', 'is_a', 'proc:a_transfer', 'насосный процесс уже передаёт жидкость; связь добавлена из темы механизмов', 'world:dynamics/dk2mach/30'),
  ('proc:pump_operation', 'concept', 'obj:pump', 'насос связан с работой механизма', 'world:dynamics/dk2mach/30'),
  ('proc:pump_operation', 'enables', 'proc:hydraulic_pressing', 'подача рабочей жидкости делает прессование возможным', 'world:dynamics/dk2mach/30'),
  ('proc:spring_storage', 'is_a', 'proc:a_accumulation', 'пружина накапливает энергию деформации; процесс принадлежит dlink', 'world:dynamics/dk2mach/30'),
  ('proc:spring_storage', 'enables', 'proc:hydraulic_pressing', 'накопленная механическая энергия может приводить рабочий ход механизма', 'world:dynamics/dk2mach/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:gear_transmission', 'proc:a_transfer', 'object.q', 'object.omega_out', 'world:dynamics/dk2mach/30'),
  ('proc:gear_transmission', 'proc:a_motion', 'object.x', 'object.omega_out', 'world:dynamics/dk2mach/30'),
  ('proc:belt_transmission', 'proc:a_transfer', 'object.q', 'object.omega_out', 'world:dynamics/dk2mach/30'),
  ('proc:belt_transmission', 'proc:a_motion', 'object.x', 'object.omega_out', 'world:dynamics/dk2mach/30'),
  ('proc:fan_airflow', 'proc:a_accumulation', 'object.q', 'object.q_air', 'world:dynamics/dk2mach/30'),
  ('proc:fan_airflow', 'proc:a_accumulation', 'object.inflow', 'object.flow_air', 'world:dynamics/dk2mach/30'),
  ('proc:hydraulic_pressing', 'proc:a_threshold', 'object.q', 'object.F_press', 'world:dynamics/dk2mach/30'),
  ('proc:hydraulic_pressing', 'proc:a_threshold', 'object.q_limit', 'object.F_press_limit', 'world:dynamics/dk2mach/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:gear_wheel', 'покой', 'вращается', 'proc:gear_transmission', 'угловая скорость ведомого колеса больше нуля', 'self.omega_out > 0', 1, 'world:dynamics/dk2mach/30'),
  ('obj:shaft', 'покой', 'вращается', 'proc:belt_transmission', 'угловая скорость ведомого вала больше нуля', 'self.omega_out > 0', 1, 'world:dynamics/dk2mach/30'),
  ('obj:air', 'покой', 'движется', 'proc:fan_airflow', 'перемещённый объём воздуха достиг заданного объёма', 'self.q_air >= self.q_air_limit', 1, 'world:dynamics/dk2mach/30'),
  ('obj:workpiece', 'не сжат', 'сжат', 'proc:hydraulic_pressing', 'сила прессования достигла целевого значения', 'self.F_press >= self.F_press_limit', 0, 'world:dynamics/dk2mach/30');
