-- Электричество и энергия: ток в цепи, нагрев, перегорание, короткое замыкание и пробой изоляции.
-- Метка строк — source = 'world:dynamics/del/10'. Числовые номиналы не задаются без паспорта изделия.

DELETE FROM rita_process WHERE source = 'world:dynamics/del/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/del/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/del/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/del/10';
DELETE FROM rita_process_role WHERE process IN ('proc:current_flow', 'proc:resistive_heating', 'proc:fuse_failure', 'proc:short_circuit', 'proc:insulation_breakdown', 'proc:filament_failure');
DELETE FROM rita_process_rule WHERE process IN ('proc:current_flow', 'proc:resistive_heating', 'proc:fuse_failure', 'proc:short_circuit', 'proc:insulation_breakdown', 'proc:filament_failure');
DELETE FROM rita_process_trigger WHERE process IN ('proc:current_flow', 'proc:resistive_heating', 'proc:fuse_failure', 'proc:short_circuit', 'proc:insulation_breakdown', 'proc:filament_failure');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:current_flow', 'протекание электрического тока', 'electric', 'источник создаёт напряжение на цепи; сила тока определяется напряжением и сопротивлением участка по закону Ома', 'world:dynamics/del/10'),
  ('proc:resistive_heating', 'нагрев проводника током', 'thermal', 'электрическая энергия переходит во внутреннюю энергию проводника; количество теплоты растёт по закону Джоуля — Ленца', 'world:dynamics/del/10'),
  ('proc:fuse_failure', 'перегорание предохранителя', 'failure', 'плавкая вставка предохранителя разрушается, когда ток превышает её номинальный ток, и цепь размыкается', 'world:dynamics/del/10'),
  ('proc:short_circuit', 'короткое замыкание', 'electric', 'проводящий путь с малым сопротивлением вызывает резкий рост тока при том же напряжении источника', 'world:dynamics/del/10'),
  ('proc:insulation_breakdown', 'пробой изоляции', 'failure', 'изоляция теряет электрическую прочность, когда напряжение превышает пробивное; ток получает путь между проводниками', 'world:dynamics/del/10'),
  ('proc:filament_failure', 'перегорание нити лампы', 'failure', 'нить лампы разрушается при превышении допустимого тока; электрическая цепь нити прерывается', 'world:dynamics/del/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:current_flow', 'agent', 'obj:power_source', 'источник питания'),
  ('proc:current_flow', 'object', 'obj:electrical_circuit', 'электрическая цепь'),
  ('proc:current_flow', 'medium', 'obj:electrical_conductor', 'проводник'),
  ('proc:resistive_heating', 'agent', 'obj:electric_current', 'электрический ток'),
  ('proc:resistive_heating', 'object', 'obj:electrical_conductor', 'проводник'),
  ('proc:resistive_heating', 'medium', 'obj:electrical_circuit', 'электрическая цепь'),
  ('proc:resistive_heating', 'source', 'obj:power_source', 'источник питания'),
  ('proc:fuse_failure', 'agent', 'obj:electric_current', 'электрический ток'),
  ('proc:fuse_failure', 'object', 'obj:fuse', 'предохранитель'),
  ('proc:fuse_failure', 'medium', 'obj:electrical_circuit', 'электрическая цепь'),
  ('proc:fuse_failure', 'source', 'obj:power_source', 'источник питания'),
  ('proc:short_circuit', 'agent', 'obj:electric_current', 'электрический ток'),
  ('proc:short_circuit', 'object', 'obj:electrical_circuit', 'электрическая цепь'),
  ('proc:short_circuit', 'medium', 'obj:electrical_conductor', 'проводник короткого пути'),
  ('proc:short_circuit', 'source', 'obj:power_source', 'источник питания'),
  ('proc:insulation_breakdown', 'agent', 'obj:electric_current', 'электрический ток'),
  ('proc:insulation_breakdown', 'object', 'obj:wire_insulation', 'изоляция провода'),
  ('proc:insulation_breakdown', 'medium', 'obj:electrical_circuit', 'электрическая цепь'),
  ('proc:insulation_breakdown', 'source', 'obj:power_source', 'источник питания'),
  ('proc:filament_failure', 'agent', 'obj:electric_current', 'электрический ток'),
  ('proc:filament_failure', 'object', 'obj:filament', 'нить накала'),
  ('proc:filament_failure', 'source', 'obj:power_source', 'источник питания');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:current_flow', 1, 'object.I', 'agent.U / object.R', 'А', 'закон Ома для участка цепи: сила тока равна напряжению, делённому на сопротивление; источник: law:ohm, world:quantities'),
  ('proc:resistive_heating', 1, 'agent.I', 'source.U / medium.R', 'А', 'закон Ома: ток в цепи равен напряжению источника, делённому на сопротивление; источник: law:ohm, world:quantities'),
  ('proc:resistive_heating', 2, 'object.P', 'agent.I ^ 2 * medium.R', 'Вт', 'мощность тепловыделения сопротивления; источник: law:el_power, 99-brain-physics.sql'),
  ('proc:resistive_heating', 3, 'object.Q', 'object.Q + object.P * dt', 'Дж', 'закон Джоуля — Ленца: Q = I^2*R*t; источник: law:joule, 99-brain-physics.sql'),
  ('proc:fuse_failure', 1, 'agent.I', 'source.U / medium.R', 'А', 'закон Ома для тока в цепи; источник: law:ohm, world:quantities'),
  ('proc:short_circuit', 1, 'agent.I', 'source.U / object.R', 'А', 'закон Ома: малое сопротивление короткого пути даёт большой ток; источник: law:ohm, world:quantities'),
  ('proc:insulation_breakdown', 1, 'agent.U', 'source.U', 'В', 'на изоляции действует напряжение источника; условие пробоя задаётся электрической прочностью изоляции'),
  ('proc:filament_failure', 1, 'agent.I', 'source.U / object.R', 'А', 'закон Ома для нити лампы; источник: law:ohm, world:quantities');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:current_flow', 1, 'object.I > 0', 'object', 'под током', '', 1, 'в цепи течёт ток {object.I} А'),
  ('proc:resistive_heating', 1, 'object.Q > object.Q_limit', 'object', 'нагрет', '', 1, 'проводник нагрет: энергия {object.Q} Дж превысила предел {object.Q_limit} Дж'),
  ('proc:fuse_failure', 1, 'agent.I > object.I_nom', 'object', 'перегорел', '', 1, 'предохранитель перегорел: ток {agent.I} А больше номинального {object.I_nom} А'),
  ('proc:short_circuit', 1, 'agent.I > object.I_limit', 'object', 'замкнута коротко', 'proc:fuse_failure', 0, 'короткое замыкание: ток {agent.I} А превысил предел {object.I_limit} А'),
  ('proc:insulation_breakdown', 1, 'agent.U > object.U_break', 'object', 'пробита', 'proc:short_circuit', 0, 'изоляция пробита: напряжение {agent.U} В больше пробивного {object.U_break} В'),
  ('proc:filament_failure', 1, 'agent.I > object.I_nom', 'object', 'перегорела', '', 1, 'нить лампы перегорела: ток {agent.I} А больше допустимого {object.I_nom} А');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:current_flow', 'is_a', 'proc:a_transfer', 'электрический заряд переносится по проводнику', 'world:dynamics/del/10'),
  ('proc:current_flow', 'is_a', 'proc:a_change', 'сила тока устанавливается в цепи', 'world:dynamics/del/10'),
  ('proc:current_flow', 'concept', 'obj:electric_current', NULL, 'world:dynamics/del/10'),
  ('proc:current_flow', 'event', 'ev:electronics_power_source_feeds_circuit', NULL, 'world:dynamics/del/10'),
  ('proc:current_flow', 'law', 'law:ohm', 'закон Ома', 'world:dynamics/del/10'),
  ('proc:resistive_heating', 'is_a', 'proc:a_transfer', 'энергия переносится от источника и переходит во внутреннюю энергию проводника', 'world:dynamics/del/10'),
  ('proc:resistive_heating', 'is_a', 'proc:a_accumulation', 'количество теплоты накапливается во времени', 'world:dynamics/del/10'),
  ('proc:resistive_heating', 'concept', 'obj:heat', NULL, 'world:dynamics/del/10'),
  ('proc:resistive_heating', 'event', 'ev:electronics_wire_heats', NULL, 'world:dynamics/del/10'),
  ('proc:resistive_heating', 'law', 'joule', 'закон Джоуля — Ленца; идентификатор закона физического решателя', 'world:dynamics/del/10'),
  ('proc:resistive_heating', 'causes', 'proc:filament_failure', 'длительный или чрезмерный нагрев может разрушить нить', 'world:dynamics/del/10'),
  ('proc:fuse_failure', 'is_a', 'proc:a_failure', 'ток переходит номинальный порог плавкой вставки', 'world:dynamics/del/10'),
  ('proc:fuse_failure', 'concept', 'obj:fuse', NULL, 'world:dynamics/del/10'),
  ('proc:fuse_failure', 'event', 'ev:fuse_melts', NULL, 'world:dynamics/del/10'),
  ('proc:fuse_failure', 'law', 'law:ohm', 'ток определяется законом Ома', 'world:dynamics/del/10'),
  ('proc:fuse_failure', 'prevents', 'proc:current_flow', 'разрушение вставки размыкает цепь', 'world:dynamics/del/10'),
  ('proc:short_circuit', 'is_a', 'proc:a_threshold', 'ток пересекает порог короткого замыкания', 'world:dynamics/del/10'),
  ('proc:short_circuit', 'concept', 'obj:short_circuit', NULL, 'world:dynamics/del/10'),
  ('proc:short_circuit', 'event', 'ev:short_circuit_happens', NULL, 'world:dynamics/del/10'),
  ('proc:short_circuit', 'law', 'law:ohm', 'малое сопротивление увеличивает ток по закону Ома', 'world:dynamics/del/10'),
  ('proc:short_circuit', 'causes', 'proc:fuse_failure', 'сверхток вызывает перегорание предохранителя', 'world:dynamics/del/10'),
  ('proc:insulation_breakdown', 'is_a', 'proc:a_failure', 'напряжение пересекает пробивной порог', 'world:dynamics/del/10'),
  ('proc:insulation_breakdown', 'concept', 'obj:wire_insulation', NULL, 'world:dynamics/del/10'),
  ('proc:insulation_breakdown', 'event', 'ev:insulation_wears', NULL, 'world:dynamics/del/10'),
  ('proc:insulation_breakdown', 'causes', 'proc:short_circuit', 'пробой создаёт проводящий путь между проводниками', 'world:dynamics/del/10'),
  ('proc:filament_failure', 'is_a', 'proc:a_failure', 'ток пересекает допустимый порог нити', 'world:dynamics/del/10'),
  ('proc:filament_failure', 'concept', 'obj:filament', NULL, 'world:dynamics/del/10'),
  ('proc:filament_failure', 'event', 'ev:filament_heats', NULL, 'world:dynamics/del/10'),
  ('proc:filament_failure', 'law', 'law:ohm', 'ток нити определяется законом Ома', 'world:dynamics/del/10'),
  ('proc:filament_failure', 'prevents', 'proc:current_flow', 'разрыв нити прерывает ток через лампу', 'world:dynamics/del/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:current_flow', 'proc:a_transfer', 'object.flow', 'object.I', 'world:dynamics/del/10'),
  ('proc:resistive_heating', 'proc:a_transfer', 'object.q', 'object.Q', 'world:dynamics/del/10'),
  ('proc:resistive_heating', 'proc:a_transfer', 'object.flow', 'object.P', 'world:dynamics/del/10'),
  ('proc:resistive_heating', 'proc:a_accumulation', 'object.q', 'object.Q', 'world:dynamics/del/10'),
  ('proc:resistive_heating', 'proc:a_accumulation', 'object.inflow', 'object.P', 'world:dynamics/del/10'),
  ('proc:fuse_failure', 'proc:a_failure', 'object.q', 'agent.I', 'world:dynamics/del/10'),
  ('proc:fuse_failure', 'proc:a_failure', 'object.q_limit', 'object.I_nom', 'world:dynamics/del/10'),
  ('proc:short_circuit', 'proc:a_threshold', 'object.q', 'agent.I', 'world:dynamics/del/10'),
  ('proc:short_circuit', 'proc:a_threshold', 'object.q_limit', 'object.I_limit', 'world:dynamics/del/10'),
  ('proc:insulation_breakdown', 'proc:a_failure', 'object.q', 'agent.U', 'world:dynamics/del/10'),
  ('proc:insulation_breakdown', 'proc:a_failure', 'object.q_limit', 'object.U_break', 'world:dynamics/del/10'),
  ('proc:filament_failure', 'proc:a_failure', 'object.q', 'agent.I', 'world:dynamics/del/10'),
  ('proc:filament_failure', 'proc:a_failure', 'object.q_limit', 'object.I_nom', 'world:dynamics/del/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:electrical_circuit', 'исправная', 'коротко замкнутая', 'proc:short_circuit', 'сопротивление цепи меньше номинального', 'self.R < self.R_nom', 0, 'world:dynamics/del/10'),
  ('obj:fuse', 'целый', 'перегорел', 'proc:fuse_failure', 'ток больше номинального тока предохранителя', 'self.I > self.I_nom', 0, 'world:dynamics/del/10'),
  ('obj:wire_insulation', 'целая', 'пробита', 'proc:insulation_breakdown', 'напряжение больше пробивного напряжения изоляции', 'self.U > self.U_break', 0, 'world:dynamics/del/10'),
  ('obj:filament', 'целая', 'перегорела', 'proc:filament_failure', 'ток больше допустимого тока нити', 'self.I > self.I_nom', 0, 'world:dynamics/del/10');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('U', 'voltage', 'напряжение', 'В', 1),
  ('R', 'resistance', 'сопротивление', 'Ом', 1),
  ('I', 'current_strength', 'сила тока', 'А', 1),
  ('Q', 'energy', 'количество теплоты', 'Дж', 1),
  ('P', 'power', 'мощность', 'Вт', 1),
  ('I_nom', 'nominal_current', 'номинальный ток', 'А', 1),
  ('I_limit', 'short_circuit_current_limit', 'порог тока короткого замыкания', 'А', 1),
  ('U_break', 'breakdown_voltage', 'пробивное напряжение', 'В', 1),
  ('R_nom', 'nominal_resistance', 'номинальное сопротивление', 'Ом', 1),
  ('R_short', 'short_circuit_resistance', 'сопротивление короткого замыкания', 'Ом', 1),
  ('Q_limit', 'heating_energy_limit', 'предел накопленной теплоты', 'Дж', 1);
