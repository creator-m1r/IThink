-- Гидравлика, задача 640: специальные компоненты и схемы гидропривода.
-- Метка строк — source = 'world:hydraulics/640'.

DELETE FROM rita_concept WHERE source = 'world:hydraulics/640';
DELETE FROM rita_relation WHERE source = 'world:hydraulics/640';
DELETE FROM rita_essence WHERE source = 'world:hydraulics/640';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/640';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:hydraulic_pressure_relay', 'object', 'реле', 'гидравлический давления', 'давления:gen_sg', 'n', 'kb', 'world:hydraulics/640', 'kb', NULL),
  ('obj:hydraulic_logic_valve', 'object', 'клапан', 'гидравлический логический', 'клапана:gen_sg', 'm', 'kb', 'world:hydraulics/640', 'kb', NULL),
  ('obj:hydraulic_cylinder_differential', 'object', 'цилиндр', 'гидравлический дифференциальный', 'цилиндра:gen_sg', 'm', 'kb', 'world:hydraulics/640', 'kb', NULL),
  ('obj:hydraulic_cylinder_plunger', 'object', 'цилиндр', 'гидравлический плунжерный', 'цилиндра:gen_sg', 'm', 'kb', 'world:hydraulics/640', 'kb', NULL),
  ('obj:hydraulic_cylinder_welded', 'object', 'цилиндр', 'гидравлический сварной', 'цилиндра:gen_sg', 'm', 'kb', 'world:hydraulics/640', 'kb', NULL),
  ('obj:hydraulic_screw_pump', 'object', 'насос', 'гидравлический винтовой', 'насоса:gen_sg', 'm', 'kb', 'world:hydraulics/640', 'kb', NULL),
  ('obj:hydraulic_radial_piston_pump', 'object', 'насос', 'гидравлический радиально-поршневой', 'насоса:gen_sg', 'm', 'kb', 'world:hydraulics/640', 'kb', NULL),
  ('obj:hydraulic_gerotor_motor', 'object', 'мотор', 'гидравлический героторный', 'мотора:gen_sg', 'm', 'kb', 'world:hydraulics/640', 'kb', NULL),
  ('obj:hydraulic_fire_resistant_fluid', 'object', 'жидкость', 'гидравлический огнестойкий', 'жидкости:gen_sg', 'f', 'kb', 'world:hydraulics/640', 'kb', NULL),
  ('obj:hydraulic_water_glycol_fluid', 'object', 'жидкость', 'гидравлический водно-гликолевый', 'жидкости:gen_sg', 'f', 'kb', 'world:hydraulics/640', 'kb', NULL),
  ('obj:hydraulic_open_circuit', 'object', 'контур', 'гидравлический разомкнутый', 'контура:gen_sg', 'm', 'kb', 'world:hydraulics/640', 'kb', NULL),
  ('obj:hydraulic_closed_circuit', 'object', 'контур', 'гидравлический замкнутый', 'контура:gen_sg', 'm', 'kb', 'world:hydraulics/640', 'kb', NULL),
  ('obj:hydraulic_pressure_filter', 'object', 'фильтр', 'гидравлический напорный', 'фильтра:gen_sg', 'm', 'kb', 'world:hydraulics/640', 'kb', NULL),
  ('obj:hydraulic_flow_combiner', 'object', 'сумматор', 'гидравлический потока', 'потока:gen_sg', 'm', 'kb', 'world:hydraulics/640', 'kb', NULL),
  ('obj:hydraulic_pump_case_drain', 'object', 'дренаж', 'гидравлический корпуса насоса', 'корпуса насоса:gen_sg', 'm', 'kb', 'world:hydraulics/640', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_pressure_relay', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:hydraulics/640', 'kb'),
  ('obj:hydraulic_logic_valve', 'is_a', 'obj:valve', NULL, 2, 'kb', 'world:hydraulics/640', 'kb'),
  ('obj:hydraulic_cylinder_differential', 'is_a', 'obj:hydraulic_cylinder', NULL, 3, 'kb', 'world:hydraulics/640', 'kb'),
  ('obj:hydraulic_cylinder_plunger', 'is_a', 'obj:hydraulic_cylinder', NULL, 4, 'kb', 'world:hydraulics/640', 'kb'),
  ('obj:hydraulic_cylinder_welded', 'is_a', 'obj:hydraulic_cylinder', NULL, 5, 'kb', 'world:hydraulics/640', 'kb'),
  ('obj:hydraulic_screw_pump', 'is_a', 'obj:hydraulic_pump', NULL, 6, 'kb', 'world:hydraulics/640', 'kb'),
  ('obj:hydraulic_radial_piston_pump', 'is_a', 'obj:hydraulic_pump', NULL, 7, 'kb', 'world:hydraulics/640', 'kb'),
  ('obj:hydraulic_gerotor_motor', 'is_a', 'obj:hydraulic_motor', NULL, 8, 'kb', 'world:hydraulics/640', 'kb'),
  ('obj:hydraulic_fire_resistant_fluid', 'is_a', 'obj:working_fluid', NULL, 9, 'kb', 'world:hydraulics/640', 'kb'),
  ('obj:hydraulic_water_glycol_fluid', 'is_a', 'obj:working_fluid', NULL, 10, 'kb', 'world:hydraulics/640', 'kb'),
  ('obj:hydraulic_open_circuit', 'is_a', 'obj:hydraulic_circuit', NULL, 11, 'kb', 'world:hydraulics/640', 'kb'),
  ('obj:hydraulic_closed_circuit', 'is_a', 'obj:hydraulic_circuit', NULL, 12, 'kb', 'world:hydraulics/640', 'kb'),
  ('obj:hydraulic_pressure_filter', 'is_a', 'obj:hydraulic_filter', NULL, 13, 'kb', 'world:hydraulics/640', 'kb'),
  ('obj:hydraulic_flow_combiner', 'is_a', 'obj:device', NULL, 14, 'kb', 'world:hydraulics/640', 'kb'),
  ('obj:hydraulic_pump_case_drain', 'is_a', 'obj:hydraulic_line', NULL, 15, 'kb', 'world:hydraulics/640', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hydraulic_pressure_relay', 1, 'essential', 'is_a', 'obj:device', 'гидравлическое давления реле давления — устройство, которое переключает цепь при достижении заданного давления', 'world:hydraulics/640'),
  ('obj:hydraulic_logic_valve', 1, 'essential', 'is_a', 'obj:valve', 'гидравлический логический клапан клапана — клапан, который выполняет логическую функцию в гидросхеме давлением жидкости', 'world:hydraulics/640'),
  ('obj:hydraulic_cylinder_differential', 1, 'essential', 'is_a', 'obj:hydraulic_cylinder', 'гидравлический дифференциальный цилиндр цилиндра — гидроцилиндр с разными площадями поршня на его сторонах', 'world:hydraulics/640'),
  ('obj:hydraulic_cylinder_plunger', 1, 'essential', 'is_a', 'obj:hydraulic_cylinder', 'гидравлический плунжерный цилиндр цилиндра — гидроцилиндр, в котором рабочий элемент выполнен в виде плунжера', 'world:hydraulics/640'),
  ('obj:hydraulic_cylinder_welded', 1, 'essential', 'is_a', 'obj:hydraulic_cylinder', 'гидравлический сварной цилиндр цилиндра — гидроцилиндр со сварным корпусом и приварными элементами', 'world:hydraulics/640'),
  ('obj:hydraulic_screw_pump', 1, 'essential', 'is_a', 'obj:hydraulic_pump', 'гидравлический винтовой насос насоса — насос, перемещающий жидкость вращением винтовых роторов', 'world:hydraulics/640'),
  ('obj:hydraulic_radial_piston_pump', 1, 'essential', 'is_a', 'obj:hydraulic_pump', 'гидравлический радиально-поршневой насос насоса — насос с поршнями, расположенными радиально вокруг вала', 'world:hydraulics/640'),
  ('obj:hydraulic_gerotor_motor', 1, 'essential', 'is_a', 'obj:hydraulic_motor', 'гидравлический героторный мотор мотора — гидромотор с внутренней шестерёнчатой парой героторного типа', 'world:hydraulics/640'),
  ('obj:hydraulic_fire_resistant_fluid', 1, 'essential', 'is_a', 'obj:working_fluid', 'гидравлическая огнестойкая жидкость жидкости — рабочая жидкость, которая труднее воспламеняется при воздействии источника огня', 'world:hydraulics/640'),
  ('obj:hydraulic_water_glycol_fluid', 1, 'essential', 'is_a', 'obj:working_fluid', 'гидравлическая водно-гликолевая жидкость жидкости — рабочая жидкость из воды и гликоля с присадками', 'world:hydraulics/640'),
  ('obj:hydraulic_open_circuit', 1, 'essential', 'is_a', 'obj:hydraulic_circuit', 'гидравлический разомкнутый контур контура — контур, в котором жидкость после исполнительного устройства возвращается в резервуар', 'world:hydraulics/640'),
  ('obj:hydraulic_closed_circuit', 1, 'essential', 'is_a', 'obj:hydraulic_circuit', 'гидравлический замкнутый контур контура — контур, в котором жидкость циркулирует между насосом и исполнительным устройством без постоянного возврата в резервуар', 'world:hydraulics/640'),
  ('obj:hydraulic_pressure_filter', 1, 'essential', 'is_a', 'obj:hydraulic_filter', 'гидравлический напорный фильтр фильтра — фильтр, установленный в напорной линии для очистки жидкости перед потребителем', 'world:hydraulics/640'),
  ('obj:hydraulic_flow_combiner', 1, 'essential', 'is_a', 'obj:device', 'гидравлический потока сумматор потока — устройство, которое объединяет потоки жидкости из нескольких линий', 'world:hydraulics/640'),
  ('obj:hydraulic_pump_case_drain', 1, 'essential', 'is_a', 'obj:hydraulic_line', 'гидравлический корпуса насоса дренаж корпуса насоса — линия, отводящая утечки из корпуса насоса в резервуар', 'world:hydraulics/640'),
  ('obj:hydraulic_pressure_relay', 2, 'fact', 'fact', '', 'Гидравлическое реле давления может подавать сигнал системе управления.', 'world:hydraulics/640'),
  ('obj:hydraulic_logic_valve', 2, 'fact', 'fact', '', 'Логический клапан использует давление жидкости для переключения прохода.', 'world:hydraulics/640'),
  ('obj:hydraulic_cylinder_differential', 2, 'fact', 'fact', '', 'Дифференциальный цилиндр создаёт разные усилия при прямом и обратном ходе.', 'world:hydraulics/640'),
  ('obj:hydraulic_cylinder_plunger', 2, 'fact', 'fact', '', 'Плунжерный цилиндр обычно развивает усилие в одном рабочем направлении.', 'world:hydraulics/640'),
  ('obj:hydraulic_cylinder_welded', 2, 'fact', 'fact', '', 'Сварной цилиндр применяют в гидроприводах с компактным корпусом.', 'world:hydraulics/640'),
  ('obj:hydraulic_screw_pump', 2, 'fact', 'fact', '', 'Винтовой насос создаёт поток при вращении винтов.', 'world:hydraulics/640'),
  ('obj:hydraulic_radial_piston_pump', 2, 'fact', 'fact', '', 'Радиально-поршневой насос используют при высоком давлении.', 'world:hydraulics/640'),
  ('obj:hydraulic_gerotor_motor', 2, 'fact', 'fact', '', 'Героторный мотор преобразует энергию потока в вращение вала.', 'world:hydraulics/640'),
  ('obj:hydraulic_fire_resistant_fluid', 2, 'fact', 'fact', '', 'Огнестойкую жидкость применяют там, где утечка масла может попасть на горячую поверхность.', 'world:hydraulics/640'),
  ('obj:hydraulic_water_glycol_fluid', 2, 'fact', 'fact', '', 'Водно-гликолевая жидкость содержит воду и гликоль.', 'world:hydraulics/640'),
  ('obj:hydraulic_open_circuit', 2, 'fact', 'fact', '', 'В разомкнутом контуре резервуар принимает жидкость после исполнительного устройства.', 'world:hydraulics/640'),
  ('obj:hydraulic_closed_circuit', 2, 'fact', 'fact', '', 'В замкнутом контуре жидкость циркулирует между основными узлами привода.', 'world:hydraulics/640'),
  ('obj:hydraulic_pressure_filter', 2, 'fact', 'fact', '', 'Напорный фильтр защищает аппаратуру, расположенную после насоса.', 'world:hydraulics/640'),
  ('obj:hydraulic_flow_combiner', 2, 'fact', 'fact', '', 'Сумматор потока объединяет несколько входных потоков в один выходной поток.', 'world:hydraulics/640'),
  ('obj:hydraulic_pump_case_drain', 2, 'fact', 'fact', '', 'Дренаж корпуса насоса снижает давление утечки внутри корпуса.', 'world:hydraulics/640');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_relay', 'world:hydraulics/640'),
  ('dom:technology.hydraulics', 'obj:hydraulic_logic_valve', 'world:hydraulics/640'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder_differential', 'world:hydraulics/640'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder_plunger', 'world:hydraulics/640'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder_welded', 'world:hydraulics/640'),
  ('dom:technology.hydraulics', 'obj:hydraulic_screw_pump', 'world:hydraulics/640'),
  ('dom:technology.hydraulics', 'obj:hydraulic_radial_piston_pump', 'world:hydraulics/640'),
  ('dom:technology.hydraulics', 'obj:hydraulic_gerotor_motor', 'world:hydraulics/640'),
  ('dom:technology.hydraulics', 'obj:hydraulic_fire_resistant_fluid', 'world:hydraulics/640'),
  ('dom:technology.hydraulics', 'obj:hydraulic_water_glycol_fluid', 'world:hydraulics/640'),
  ('dom:technology.hydraulics', 'obj:hydraulic_open_circuit', 'world:hydraulics/640'),
  ('dom:technology.hydraulics', 'obj:hydraulic_closed_circuit', 'world:hydraulics/640'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_filter', 'world:hydraulics/640'),
  ('dom:technology.hydraulics', 'obj:hydraulic_flow_combiner', 'world:hydraulics/640'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pump_case_drain', 'world:hydraulics/640');
