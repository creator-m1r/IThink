-- Теоретическая механика: работа, энергия и удар.
-- Источники: Тарг, «Краткий курс теоретической механики»; Бутенин, «Теоретическая механика»;
-- Лурье, «Аналитическая механика»; Иванов, «Детали машин»; Анурьев, «Справочник конструктора-машиностроителя»;
-- Большая российская энциклопедия, статьи «Энергия», «Удар».
-- Метка строк — source = 'world:mech1/50'.

DELETE FROM rita_concept WHERE source = 'world:mech1/50';
DELETE FROM rita_relation WHERE source = 'world:mech1/50';
DELETE FROM rita_essence WHERE source = 'world:mech1/50';
DELETE FROM rita_domain_member WHERE source = 'world:mech1/50';
DELETE FROM rita_law_term WHERE source = 'world:mech1/50';
DELETE FROM rita_law WHERE source = 'world:mech1/50';
DELETE FROM rita_measure WHERE source = 'world:mech1/50';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:kinetic_energy', 'object', 'энергия', 'кинетический', '', 'f', 'kb', 'world:mech1/50', 'kb', NULL),
  ('obj:potential_energy', 'object', 'энергия', 'потенциальный', '', 'f', 'kb', 'world:mech1/50', 'kb', NULL),
  ('obj:mechanical_energy', 'object', 'энергия', 'механический', '', 'f', 'kb', 'world:mech1/50', 'kb', NULL),
  ('obj:potential_field', 'object', 'поле', 'потенциальный', '', 'n', 'kb', 'world:mech1/50', 'kb', NULL),
  ('obj:conservative_force', 'object', 'сила', 'консервативный', '', 'f', 'kb', 'world:mech1/50', 'kb', NULL),
  ('obj:force_work', 'object', 'работа', '', 'сила:gen_sg', 'f', 'kb', 'world:mech1/50', 'kb', NULL),
  ('obj:instantaneous_power', 'object', 'мощность', 'мгновенный', '', 'f', 'kb', 'world:mech1/50', 'kb', NULL),
  ('obj:average_power', 'object', 'мощность', 'средний', '', 'f', 'kb', 'world:mech1/50', 'kb', NULL),
  ('obj:impact', 'object', 'удар', '', '', 'm', 'kb', 'world:mech1/50', 'kb', NULL),
  ('obj:collision', 'object', 'соударение', '', '', 'n', 'kb', 'world:mech1/50', 'kb', NULL),
  ('obj:impact_duration', 'object', 'длительность', '', 'удар:gen_sg', 'f', 'kb', 'world:mech1/50', 'kb', NULL),
  ('obj:restitution_coefficient', 'object', 'коэффициент', '', 'восстановление:gen_sg', 'm', 'kb', 'world:mech1/50', 'kb', NULL),
  ('obj:impact_velocity', 'object', 'скорость', '', 'удар:gen_sg', 'f', 'kb', 'world:mech1/50', 'kb', NULL),
  ('obj:impact_impulse', 'object', 'импульс', '', 'удар:gen_sg', 'm', 'kb', 'world:mech1/50', 'kb', NULL),
  ('obj:mechanical_energy_conservation', 'object', 'закон', '', 'сохранение:gen_sg механический:gen_sg_f энергия:gen_sg', 'm', 'kb', 'world:mech1/50', 'kb', NULL),
  ('obj:work_energy_theorem', 'object', 'теорема', '', 'работа:gen_sg энергия:gen_sg', 'f', 'kb', 'world:mech1/50', 'kb', NULL),
  ('obj:potential_energy_gravitational', 'object', 'энергия', 'потенциальный', 'в поле:prep_sg тяготение:gen_sg', 'f', 'kb', 'world:mech1/50', 'kb', NULL),
  ('obj:potential_energy_elastic', 'object', 'энергия', 'потенциальный', 'упругий:gen_sg_f деформация:gen_sg', 'f', 'kb', 'world:mech1/50', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:kinetic_energy', 'is_a', 'obj:energy', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:potential_energy', 'is_a', 'obj:energy', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:mechanical_energy', 'is_a', 'obj:energy', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:potential_field', 'is_a', 'obj:field', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:conservative_force', 'is_a', 'obj:force', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:force_work', 'is_a', 'obj:mech_work', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:instantaneous_power', 'is_a', 'obj:power', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:average_power', 'is_a', 'obj:power', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:impact', 'is_a', 'obj:physical_phenomenon', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:collision', 'is_a', 'obj:impact', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:impact_duration', 'is_a', 'obj:time', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:restitution_coefficient', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:impact_velocity', 'is_a', 'obj:speed', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:impact_impulse', 'is_a', 'obj:force_impulse', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:mechanical_energy_conservation', 'is_a', 'obj:law', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:work_energy_theorem', 'is_a', 'obj:law', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:potential_energy_gravitational', 'is_a', 'obj:potential_energy', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:potential_energy_elastic', 'is_a', 'obj:potential_energy', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:mechanical_energy', 'made_of', 'obj:kinetic_energy', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:mechanical_energy', 'made_of', 'obj:potential_energy', NULL, 2, 'kb', 'world:mech1/50', 'kb'),
  ('obj:potential_field', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:impact', 'has_quality', 'obj:impact_duration', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:impact', 'has_quality', 'obj:impact_velocity', NULL, 2, 'kb', 'world:mech1/50', 'kb'),
  ('obj:impact_impulse', 'measured_in', 'obj:measurement_unit', NULL, 1, 'kb', 'world:mech1/50', 'kb'),
  ('obj:restitution_coefficient', 'measured_in', 'obj:measurement_unit', NULL, 1, 'kb', 'world:mech1/50', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:kinetic_energy', 1, 'essential', 'is_a', 'obj:energy', 'кинетическая энергия — энергия механического движения тела', 'world:mech1/50'),
  ('obj:potential_energy', 1, 'essential', 'is_a', 'obj:energy', 'потенциальная энергия — энергия взаимодействия тел или частей тела, зависящая от их взаимного положения', 'world:mech1/50'),
  ('obj:mechanical_energy', 1, 'essential', 'is_a', 'obj:energy', 'механическая энергия — сумма кинетической и потенциальной энергии системы', 'world:mech1/50'),
  ('obj:potential_field', 1, 'essential', 'is_a', 'obj:field', 'потенциальное поле — поле, в котором работа силы зависит только от начального и конечного положения тела', 'world:mech1/50'),
  ('obj:conservative_force', 1, 'essential', 'is_a', 'obj:force', 'консервативная сила — сила, работа которой на замкнутом пути равна нулю', 'world:mech1/50'),
  ('obj:force_work', 1, 'essential', 'is_a', 'obj:mech_work', 'работа силы — мера передачи энергии телу силой при его перемещении', 'world:mech1/50'),
  ('obj:instantaneous_power', 1, 'essential', 'is_a', 'obj:power', 'мгновенная мощность — предел отношения работы к промежутку времени при стремлении промежутка к нулю', 'world:mech1/50'),
  ('obj:average_power', 1, 'essential', 'is_a', 'obj:power', 'средняя мощность — отношение полной работы к промежутку времени её совершения', 'world:mech1/50'),
  ('obj:impact', 1, 'essential', 'is_a', 'obj:event', 'удар — кратковременное взаимодействие тел, при котором их скорости резко изменяются', 'world:mech1/50'),
  ('obj:collision', 1, 'essential', 'is_a', 'obj:impact', 'соударение — удар двух или нескольких тел при их непосредственном контакте', 'world:mech1/50'),
  ('obj:impact_duration', 1, 'essential', 'is_a', 'obj:time', 'длительность удара — время от начала до окончания ударного взаимодействия тел', 'world:mech1/50'),
  ('obj:restitution_coefficient', 1, 'essential', 'is_a', 'obj:physical_quantity', 'коэффициент восстановления — отношение относительной скорости расхождения тел после удара к относительной скорости их сближения до удара', 'world:mech1/50'),
  ('obj:impact_velocity', 1, 'essential', 'is_a', 'obj:speed', 'скорость удара — скорость тела непосредственно перед ударным взаимодействием', 'world:mech1/50'),
  ('obj:impact_impulse', 1, 'essential', 'is_a', 'obj:force_impulse', 'импульс удара — импульс силы за время ударного взаимодействия', 'world:mech1/50'),
  ('obj:mechanical_energy_conservation', 1, 'essential', 'is_a', 'obj:law', 'закон сохранения механической энергии — в консервативной системе сумма кинетической и потенциальной энергий остаётся постоянной', 'world:mech1/50'),
  ('obj:work_energy_theorem', 1, 'essential', 'is_a', 'obj:law', 'теорема о работе и энергии — работа равнодействующей силы равна изменению кинетической энергии тела', 'world:mech1/50'),
  ('obj:potential_energy_gravitational', 1, 'essential', 'is_a', 'obj:potential_energy', 'потенциальная энергия в поле тяготения — энергия тела, зависящая от его положения в поле тяготения', 'world:mech1/50'),
  ('obj:potential_energy_elastic', 1, 'essential', 'is_a', 'obj:potential_energy', 'потенциальная энергия упругой деформации — энергия деформированного упругого тела', 'world:mech1/50');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics.mechanics', 'obj:kinetic_energy', 'world:mech1/50'), ('dom:science.physics.mechanics', 'obj:potential_energy', 'world:mech1/50'),
  ('dom:science.physics.mechanics', 'obj:mechanical_energy', 'world:mech1/50'), ('dom:science.physics.mechanics', 'obj:potential_field', 'world:mech1/50'),
  ('dom:science.physics.mechanics', 'obj:conservative_force', 'world:mech1/50'), ('dom:science.physics.mechanics', 'obj:force_work', 'world:mech1/50'),
  ('dom:science.physics.mechanics', 'obj:instantaneous_power', 'world:mech1/50'), ('dom:science.physics.mechanics', 'obj:average_power', 'world:mech1/50'),
  ('dom:science.physics.mechanics', 'obj:impact', 'world:mech1/50'), ('dom:science.physics.mechanics', 'obj:collision', 'world:mech1/50'),
  ('dom:science.physics.mechanics', 'obj:impact_duration', 'world:mech1/50'), ('dom:science.physics.mechanics', 'obj:restitution_coefficient', 'world:mech1/50'),
  ('dom:science.physics.mechanics', 'obj:impact_velocity', 'world:mech1/50'), ('dom:science.physics.mechanics', 'obj:impact_impulse', 'world:mech1/50'),
  ('dom:science.physics.mechanics', 'obj:mechanical_energy_conservation', 'world:mech1/50'), ('dom:science.physics.mechanics', 'obj:work_energy_theorem', 'world:mech1/50'),
  ('dom:science.physics.mechanics', 'obj:potential_energy_gravitational', 'world:mech1/50'), ('dom:science.physics.mechanics', 'obj:potential_energy_elastic', 'world:mech1/50');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:mech1_kinetic_energy', 'кинетическая энергия', 'E_k = m*v^2/2', 'кинетическая энергия равна половине произведения массы на квадрат скорости', 'world:mech1/50'),
  ('law:mech1_gravitational_energy', 'потенциальная энергия в поле тяготения', 'E_p = m*g*h', 'у поверхности Земли потенциальная энергия равна произведению массы, ускорения свободного падения и высоты', 'world:mech1/50'),
  ('law:mech1_energy_conservation', 'закон сохранения механической энергии', 'E_k + E_p = const', 'в консервативной системе сумма кинетической и потенциальной энергий постоянна', 'world:mech1/50'),
  ('law:mech1_work_energy', 'теорема о работе и энергии', 'A = delta(E_k)', 'работа равнодействующей силы равна изменению кинетической энергии', 'world:mech1/50'),
  ('law:mech1_restitution', 'коэффициент восстановления', 'e = v_rel_after/v_rel_before', 'коэффициент восстановления равен отношению относительных скоростей расхождения и сближения тел', 'world:mech1/50');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:mech1_kinetic_energy', 1, 'obj:kinetic_energy', 'E_k', 'Дж', 'world:mech1/50'), ('law:mech1_kinetic_energy', 2, 'obj:mass', 'm', 'кг', 'world:mech1/50'), ('law:mech1_kinetic_energy', 3, 'obj:speed', 'v', 'м/с', 'world:mech1/50'),
  ('law:mech1_gravitational_energy', 1, 'obj:potential_energy_gravitational', 'E_p', 'Дж', 'world:mech1/50'), ('law:mech1_gravitational_energy', 2, 'obj:mass', 'm', 'кг', 'world:mech1/50'), ('law:mech1_gravitational_energy', 3, 'obj:gravity', 'g', 'м/с²', 'world:mech1/50'),
  ('law:mech1_gravitational_energy', 4, 'obj:length', 'h', 'м', 'world:mech1/50'),
  ('law:mech1_energy_conservation', 1, 'obj:mechanical_energy', 'E', 'Дж', 'world:mech1/50'), ('law:mech1_energy_conservation', 2, 'obj:kinetic_energy', 'E_k', 'Дж', 'world:mech1/50'), ('law:mech1_energy_conservation', 3, 'obj:potential_energy', 'E_p', 'Дж', 'world:mech1/50'),
  ('law:mech1_work_energy', 1, 'obj:force_work', 'A', 'Дж', 'world:mech1/50'), ('law:mech1_work_energy', 2, 'obj:kinetic_energy', 'delta(E_k)', 'Дж', 'world:mech1/50'),
  ('law:mech1_restitution', 1, 'obj:restitution_coefficient', 'e', '1', 'world:mech1/50'), ('law:mech1_restitution', 2, 'obj:relative_velocity', 'v_rel_after', 'м/с', 'world:mech1/50'), ('law:mech1_restitution', 3, 'obj:relative_velocity', 'v_rel_before', 'м/с', 'world:mech1/50');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:gravity', 'standard_surface', 'стандартное ускорение свободного падения', 980665, 100000, 'м/с²', 'принятое стандартное значение у поверхности Земли', 'kb', 'world:mech1/50 — БРЭ, статья «Ускорение свободного падения»; ГОСТ 8.417'),
  ('obj:restitution_coefficient', 'steel_steel_example', 'коэффициент восстановления стали при ударе о сталь', 3, 5, '1', 'ориентировочный пример для сухого стального контакта; зависит от состояния поверхностей и скорости удара', 'kb', 'world:mech1/50 — Анурьев, «Справочник конструктора-машиностроителя», раздел об ударных нагрузках'),
  ('obj:impact_duration', 'machine_example', 'длительность удара в учебном примере', 1, 100, 'с', 'условный пример кратковременного удара; фактическая длительность зависит от жёсткости и деформации тел', 'kb', 'world:mech1/50 — Иванов, «Детали машин», раздел о динамических нагрузках'),
  ('obj:kinetic_energy', 'example_mass_speed', 'кинетическая энергия тела массой 2 кг при скорости 10 м/с', 100, 1, 'Дж', 'расчёт по формуле E_k = m*v^2/2', 'kb', 'world:mech1/50 — Тарг, «Краткий курс теоретической механики», раздел о работе и энергии');
