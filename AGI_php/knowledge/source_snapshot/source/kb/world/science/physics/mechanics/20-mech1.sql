-- Теоретическая механика: кинематика — движение точки и тела, скорости и ускорения.
-- Источники: Тарг, «Краткий курс теоретической механики»; Бутенин, «Теоретическая механика»;
-- Лурье, «Аналитическая механика»; Большая российская энциклопедия, статьи «Кинематика» и «Движение».
-- Метка строк — source = 'world:mech1/20'.

DELETE FROM rita_concept WHERE source = 'world:mech1/20';
DELETE FROM rita_relation WHERE source = 'world:mech1/20';
DELETE FROM rita_essence WHERE source = 'world:mech1/20';
DELETE FROM rita_domain_member WHERE source = 'world:mech1/20';
DELETE FROM rita_law_term WHERE source = 'world:mech1/20';
DELETE FROM rita_law WHERE source = 'world:mech1/20';
DELETE FROM rita_measure WHERE source = 'world:mech1/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:trajectory', 'object', 'траектория', '', '', 'f', 'kb', 'world:mech1/20', 'kb', NULL),
  ('obj:kinematic_displacement', 'object', 'перемещение', '', '', 'n', 'kb', 'world:mech1/20', 'kb', NULL),
  ('obj:tangential_acceleration', 'object', 'ускорение', 'касательный', '', 'n', 'kb', 'world:mech1/20', 'kb', NULL),
  ('obj:normal_acceleration', 'object', 'ускорение', 'нормальный', '', 'n', 'kb', 'world:mech1/20', 'kb', NULL),
  ('obj:translational_motion', 'object', 'движение', 'поступательный', '', 'n', 'kb', 'world:mech1/20', 'kb', NULL),
  ('obj:rotational_motion', 'object', 'движение', 'вращательный', '', 'n', 'kb', 'world:mech1/20', 'kb', NULL),
  ('obj:angular_velocity', 'object', 'скорость', 'угловой', '', 'f', 'kb', 'world:mech1/20', 'kb', NULL),
  ('obj:angular_acceleration', 'object', 'ускорение', 'угловой', '', 'n', 'kb', 'world:mech1/20', 'kb', NULL),
  ('obj:plane_motion', 'object', 'движение', 'плоский', '', 'n', 'kb', 'world:mech1/20', 'kb', NULL),
  ('obj:instantaneous_velocity_center', 'object', 'центр', 'мгновенный', 'скорость:gen_pl', 'm', 'kb', 'world:mech1/20', 'kb', NULL),
  ('obj:complex_point_motion', 'object', 'движение', 'сложный', 'точка:gen_sg', 'n', 'kb', 'world:mech1/20', 'kb', NULL),
  ('obj:reference_frame', 'object', 'система', '', 'отсчёт:gen_sg', 'f', 'kb', 'world:mech1/20', 'kb', NULL),
  ('obj:position_vector', 'object', 'радиус-вектор', '', 'положение:gen_sg', 'm', 'kb', 'world:mech1/20', 'kb', NULL),
  ('obj:relative_motion', 'object', 'движение', 'относительный', '', 'n', 'kb', 'world:mech1/20', 'kb', NULL),
  ('obj:transport_motion', 'object', 'движение', 'переносный', '', 'n', 'kb', 'world:mech1/20', 'kb', NULL),
  ('obj:relative_velocity', 'object', 'скорость', 'относительный', '', 'f', 'kb', 'world:mech1/20', 'kb', NULL),
  ('obj:transport_velocity', 'object', 'скорость', 'переносный', '', 'f', 'kb', 'world:mech1/20', 'kb', NULL),
  ('obj:rotation_axis', 'object', 'ось', '', 'вращение:gen_sg', 'f', 'kb', 'world:mech1/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:trajectory', 'is_a', 'obj:line', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:kinematic_displacement', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:tangential_acceleration', 'is_a', 'obj:acceleration', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:normal_acceleration', 'is_a', 'obj:acceleration', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:translational_motion', 'is_a', 'obj:motion', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:rotational_motion', 'is_a', 'obj:motion', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:angular_velocity', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:angular_acceleration', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:plane_motion', 'is_a', 'obj:motion', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:instantaneous_velocity_center', 'is_a', 'obj:point', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:complex_point_motion', 'is_a', 'obj:motion', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:reference_frame', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:position_vector', 'is_a', 'obj:vector', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:relative_motion', 'is_a', 'obj:motion', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:transport_motion', 'is_a', 'obj:motion', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:relative_velocity', 'is_a', 'obj:speed', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:transport_velocity', 'is_a', 'obj:speed', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:rotation_axis', 'is_a', 'obj:line', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:kinematic_displacement', 'has_quality', 'obj:trajectory', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:translational_motion', 'has_quality', 'obj:kinematic_displacement', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:rotational_motion', 'has_quality', 'obj:angular_velocity', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:rotational_motion', 'has_quality', 'obj:rotation_axis', NULL, 2, 'kb', 'world:mech1/20', 'kb'),
  ('obj:plane_motion', 'has_part', 'obj:translational_motion', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:plane_motion', 'has_part', 'obj:rotational_motion', NULL, 2, 'kb', 'world:mech1/20', 'kb'),
  ('obj:complex_point_motion', 'has_part', 'obj:relative_motion', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:complex_point_motion', 'has_part', 'obj:transport_motion', NULL, 2, 'kb', 'world:mech1/20', 'kb'),
  ('obj:complex_point_motion', 'has_quality', 'obj:relative_velocity', NULL, 3, 'kb', 'world:mech1/20', 'kb'),
  ('obj:complex_point_motion', 'has_quality', 'obj:transport_velocity', NULL, 4, 'kb', 'world:mech1/20', 'kb'),
  ('obj:reference_frame', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:position_vector', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:angular_velocity', 'measured_in', 'obj:radian', NULL, 1, 'kb', 'world:mech1/20', 'kb'),
  ('obj:angular_acceleration', 'measured_in', 'obj:radian', NULL, 1, 'kb', 'world:mech1/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:trajectory', 1, 'essential', 'is_a', 'obj:line', 'траектория — линия, которую описывает движущаяся точка в пространстве', 'world:mech1/20'),
  ('obj:kinematic_displacement', 1, 'essential', 'is_a', 'obj:physical_quantity', 'перемещение — вектор, соединяющий начальное и конечное положения точки', 'world:mech1/20'),
  ('obj:tangential_acceleration', 1, 'essential', 'is_a', 'obj:acceleration', 'касательное ускорение — составляющая ускорения, направленная по касательной к траектории и изменяющая модуль скорости', 'world:mech1/20'),
  ('obj:normal_acceleration', 1, 'essential', 'is_a', 'obj:acceleration', 'нормальное ускорение — составляющая ускорения, направленная к центру кривизны траектории и изменяющая направление скорости', 'world:mech1/20'),
  ('obj:translational_motion', 1, 'essential', 'is_a', 'obj:motion', 'поступательное движение — движение тела, при котором любая прямая тела остаётся параллельной своему начальному положению', 'world:mech1/20'),
  ('obj:rotational_motion', 1, 'essential', 'is_a', 'obj:motion', 'вращательное движение — движение тела вокруг неподвижной оси, при котором его точки описывают окружности', 'world:mech1/20'),
  ('obj:angular_velocity', 1, 'essential', 'is_a', 'obj:physical_quantity', 'угловая скорость — векторная физическая величина, характеризующая быстроту изменения угла поворота тела', 'world:mech1/20'),
  ('obj:angular_acceleration', 1, 'essential', 'is_a', 'obj:physical_quantity', 'угловое ускорение — векторная физическая величина, характеризующая изменение угловой скорости за единицу времени', 'world:mech1/20'),
  ('obj:plane_motion', 1, 'essential', 'is_a', 'obj:motion', 'плоское движение — движение тела, при котором все его точки перемещаются в плоскостях, параллельных одной неподвижной плоскости', 'world:mech1/20'),
  ('obj:instantaneous_velocity_center', 1, 'essential', 'is_a', 'obj:point', 'мгновенный центр скоростей — точка плоского тела, скорость которой в данный момент равна нулю', 'world:mech1/20'),
  ('obj:complex_point_motion', 1, 'essential', 'is_a', 'obj:motion', 'сложное движение точки — движение точки относительно подвижной системы отсчёта, сама система отсчёта движется относительно другой системы', 'world:mech1/20'),
  ('obj:reference_frame', 1, 'essential', 'is_a', 'obj:notion', 'система отсчёта — совокупность тела отсчёта, связанной с ним системы координат и часов', 'world:mech1/20'),
  ('obj:position_vector', 1, 'essential', 'is_a', 'obj:vector', 'радиус-вектор положения — вектор, проведённый из начала системы отсчёта к движущейся точке', 'world:mech1/20'),
  ('obj:relative_motion', 1, 'essential', 'is_a', 'obj:motion', 'относительное движение — движение точки относительно подвижной системы отсчёта', 'world:mech1/20'),
  ('obj:transport_motion', 1, 'essential', 'is_a', 'obj:motion', 'переносное движение — движение точки вместе с подвижной системой отсчёта', 'world:mech1/20'),
  ('obj:relative_velocity', 1, 'essential', 'is_a', 'obj:speed', 'относительная скорость — скорость точки относительно подвижной системы отсчёта', 'world:mech1/20'),
  ('obj:transport_velocity', 1, 'essential', 'is_a', 'obj:speed', 'переносная скорость — скорость, которую точка имела бы при движении вместе с подвижной системой отсчёта', 'world:mech1/20'),
  ('obj:rotation_axis', 1, 'essential', 'is_a', 'obj:line', 'ось вращения — неподвижная прямая, вокруг которой тело совершает вращательное движение', 'world:mech1/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics.mechanics', 'obj:trajectory', 'world:mech1/20'),
  ('dom:science.physics.mechanics', 'obj:kinematic_displacement', 'world:mech1/20'),
  ('dom:science.physics.mechanics', 'obj:tangential_acceleration', 'world:mech1/20'),
  ('dom:science.physics.mechanics', 'obj:normal_acceleration', 'world:mech1/20'),
  ('dom:science.physics.mechanics', 'obj:translational_motion', 'world:mech1/20'),
  ('dom:science.physics.mechanics', 'obj:rotational_motion', 'world:mech1/20'),
  ('dom:science.physics.mechanics', 'obj:angular_velocity', 'world:mech1/20'),
  ('dom:science.physics.mechanics', 'obj:angular_acceleration', 'world:mech1/20'),
  ('dom:science.physics.mechanics', 'obj:plane_motion', 'world:mech1/20'),
  ('dom:science.physics.mechanics', 'obj:instantaneous_velocity_center', 'world:mech1/20'),
  ('dom:science.physics.mechanics', 'obj:complex_point_motion', 'world:mech1/20'),
  ('dom:science.physics.mechanics', 'obj:reference_frame', 'world:mech1/20'),
  ('dom:science.physics.mechanics', 'obj:position_vector', 'world:mech1/20'),
  ('dom:science.physics.mechanics', 'obj:relative_motion', 'world:mech1/20'),
  ('dom:science.physics.mechanics', 'obj:transport_motion', 'world:mech1/20'),
  ('dom:science.physics.mechanics', 'obj:relative_velocity', 'world:mech1/20'),
  ('dom:science.physics.mechanics', 'obj:transport_velocity', 'world:mech1/20'),
  ('dom:science.physics.mechanics', 'obj:rotation_axis', 'world:mech1/20');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:mech1_displacement_velocity', 'скорость через перемещение', 'v = dr/dt', 'мгновенная скорость равна производной радиус-вектора по времени', 'world:mech1/20'),
  ('law:mech1_acceleration_velocity', 'ускорение через скорость', 'a = dv/dt', 'ускорение равно производной скорости по времени', 'world:mech1/20'),
  ('law:mech1_tangential_normal', 'разложение ускорения', 'a = a_t + a_n', 'ускорение точки является векторной суммой касательной и нормальной составляющих', 'world:mech1/20'),
  ('law:mech1_angular_linear', 'связь линейной и угловой скорости', 'v = omega*r', 'линейная скорость точки при вращении равна произведению угловой скорости на расстояние до оси', 'world:mech1/20');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:mech1_displacement_velocity', 1, 'obj:speed', 'v', 'м/с', 'world:mech1/20'),
  ('law:mech1_displacement_velocity', 2, 'obj:position_vector', 'r', 'м', 'world:mech1/20'),
  ('law:mech1_displacement_velocity', 3, 'obj:time', 't', 'с', 'world:mech1/20'),
  ('law:mech1_acceleration_velocity', 1, 'obj:acceleration', 'a', 'м/с²', 'world:mech1/20'),
  ('law:mech1_acceleration_velocity', 2, 'obj:speed', 'v', 'м/с', 'world:mech1/20'),
  ('law:mech1_acceleration_velocity', 3, 'obj:time', 't', 'с', 'world:mech1/20'),
  ('law:mech1_tangential_normal', 1, 'obj:acceleration', 'a', 'м/с²', 'world:mech1/20'),
  ('law:mech1_tangential_normal', 2, 'obj:tangential_acceleration', 'a_t', 'м/с²', 'world:mech1/20'),
  ('law:mech1_tangential_normal', 3, 'obj:normal_acceleration', 'a_n', 'м/с²', 'world:mech1/20'),
  ('law:mech1_angular_linear', 1, 'obj:speed', 'v', 'м/с', 'world:mech1/20'),
  ('law:mech1_angular_linear', 2, 'obj:angular_velocity', 'omega', 'рад/с', 'world:mech1/20'),
  ('law:mech1_angular_linear', 3, 'obj:position_vector', 'r', 'м', 'world:mech1/20');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:angular_velocity', 'si_unit', 'единица угловой скорости', 1, 1, 'рад/с', 'угловая скорость, равная одному радиану за одну секунду', 'kb', 'world:mech1/20 — Бутенин, «Теоретическая механика», раздел о вращении тела'),
  ('obj:angular_acceleration', 'si_unit', 'единица углового ускорения', 1, 1, 'рад/с²', 'угловое ускорение, равное изменению угловой скорости на один радиан в секунду за одну секунду', 'kb', 'world:mech1/20 — Тарг, «Краткий курс теоретической механики», раздел о кинематике вращения');
