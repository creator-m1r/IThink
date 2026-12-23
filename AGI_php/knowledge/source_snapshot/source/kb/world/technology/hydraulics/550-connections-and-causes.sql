-- Гидравлика, задача 550: связи компонентов и причинные цепочки работы гидросистемы.
-- Новых понятий нет: используются сущности картины мира гидравлики и физики.
-- Метка строк — source = 'world:hydraulics/550'.
-- Сведения: Большая российская энциклопедия, статьи «Гидравлика», «Гидропривод» и
-- «Гидравлический удар»; учебник «Гидравлика и гидропривод», разделы о фильтрации,
-- потерях давления, теплообмене и предохранительных клапанах.

DELETE FROM rita_relation WHERE source = 'world:hydraulics/550';
DELETE FROM rita_event WHERE source = 'world:hydraulics/550';
DELETE FROM rita_causal WHERE source = 'world:hydraulics/550';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/550';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_pump', 1, 1, 'kb', 'world:hydraulics/550', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_line', 1, 2, 'kb', 'world:hydraulics/550', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_filter', 1, 3, 'kb', 'world:hydraulics/550', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_accumulator', 1, 4, 'kb', 'world:hydraulics/550', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_actuator', 1, 5, 'kb', 'world:hydraulics/550', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_pressure_sensor', 1, 6, 'kb', 'world:hydraulics/550', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_cooler', 1, 7, 'kb', 'world:hydraulics/550', 'kb'),
  ('obj:hydraulic_filter', 'part_of', 'obj:hydraulic_system', NULL, 8, 'kb', 'world:hydraulics/550', 'kb'),
  ('obj:hydraulic_pump', 'used_for', 'act:flow', NULL, 9, 'kb', 'world:hydraulics/550', 'kb'),
  ('obj:hydraulic_filter', 'used_for', 'act:clean', NULL, 10, 'kb', 'world:hydraulics/550', 'kb'),
  ('obj:relief_valve', 'used_for', 'act:control', NULL, 11, 'kb', 'world:hydraulics/550', 'kb'),
  ('obj:hydraulic_accumulator', 'used_for', 'act:store', NULL, 12, 'kb', 'world:hydraulics/550', 'kb'),
  ('obj:hydraulic_cylinder', 'used_for', 'act:move', NULL, 13, 'kb', 'world:hydraulics/550', 'kb'),
  ('obj:hydraulic_pressure_sensor', 'measured_in', 'obj:pressure', NULL, 14, 'kb', 'world:hydraulics/550', 'kb'),
  ('obj:hydraulic_temperature_sensor', 'measured_in', 'obj:temperature', NULL, 15, 'kb', 'world:hydraulics/550', 'kb'),
  ('obj:flow_meter', 'measured_in', 'obj:liquid_flow', NULL, 16, 'kb', 'world:hydraulics/550', 'kb'),
  ('obj:hydraulic_pump', 'has_quality', 'obj:liquid_flow', NULL, 17, 'kb', 'world:hydraulics/550', 'kb'),
  ('obj:hydraulic_cylinder', 'has_quality', 'obj:force', NULL, 18, 'kb', 'world:hydraulics/550', 'kb'),
  ('obj:hydraulic_accumulator', 'has_quality', 'obj:pressure', NULL, 19, 'kb', 'world:hydraulics/550', 'kb'),
  ('obj:hydraulic_contamination', 'disjoint', 'obj:hydraulic_cleanliness', NULL, 20, 'kb', 'world:hydraulics/550', 'kb'),
  ('obj:hydraulic_pressure_drop', 'disjoint', 'obj:hydraulic_pressure_ripple', NULL, 21, 'kb', 'world:hydraulics/550', 'kb'),
  ('obj:hydraulic_cooler', 'used_for', 'act:process', NULL, 22, 'kb', 'world:hydraulics/550', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:hyd550_pump_pressurizes', 'obj:hydraulic_pump', 'sg', 'нагнетать/нагнать', 'жидкость:acc_sg', 0, NULL, 'world:hydraulics/550'),
  ('ev:hyd550_pressure_increases', 'obj:pressure', 'sg', 'расти/вырасти', 'в гидросистема:prep_sg', 0, 'высокий', 'world:hydraulics/550'),
  ('ev:hyd550_flow_starts', 'obj:liquid_flow', 'sg', 'возникать/возникнуть', 'в трубопровод:prep_sg', 0, NULL, 'world:hydraulics/550'),
  ('ev:hyd550_valve_directs', 'obj:hydraulic_distributor', 'sg', 'направлять/направить', 'поток:acc_sg', 0, NULL, 'world:hydraulics/550'),
  ('ev:hyd550_cylinder_moves', 'obj:hydraulic_cylinder', 'sg', 'перемещать/переместить', 'шток:acc_sg', 0, NULL, 'world:hydraulics/550'),
  ('ev:hyd550_load_rises', 'obj:hydraulic_lift', 'sg', 'поднимать/поднять', 'груз:acc_sg', 0, NULL, 'world:hydraulics/550'),
  ('ev:hyd550_friction_heats', 'obj:hydraulic_resistance', 'sg', 'нагревать/нагреть', 'жидкость:acc_sg', 0, NULL, 'world:hydraulics/550'),
  ('ev:hyd550_temperature_rises', 'obj:temperature', 'sg', 'расти/вырасти', 'в жидкость:prep_sg', 0, 'высокий', 'world:hydraulics/550'),
  ('ev:hyd550_cooler_removes_heat', 'obj:hydraulic_cooler', 'sg', 'отводить', 'тепло', 0, NULL, 'world:hydraulics/550'),
  ('ev:hyd550_contamination_enters', 'obj:hydraulic_contamination', 'sg', 'попадать/попасть', 'в жидкость:acc_sg', 0, NULL, 'world:hydraulics/550'),
  ('ev:hyd550_filter_clogs', 'obj:hydraulic_filter', 'sg', 'засоряться/засориться', '', 0, 'засорённый', 'world:hydraulics/550'),
  ('ev:hyd550_flow_decreases', 'obj:liquid_flow', 'sg', 'снижаться/снизиться', '', 0, 'низкий', 'world:hydraulics/550');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:hyd550_pump_pressurizes', 'ev:hyd550_pressure_increases', 1, 'world:hydraulics/550'),
  ('ev:hyd550_pressure_increases', 'ev:hyd550_flow_starts', 2, 'world:hydraulics/550'),
  ('ev:hyd550_flow_starts', 'ev:hyd550_valve_directs', 3, 'world:hydraulics/550'),
  ('ev:hyd550_valve_directs', 'ev:hyd550_cylinder_moves', 4, 'world:hydraulics/550'),
  ('ev:hyd550_cylinder_moves', 'ev:hyd550_load_rises', 5, 'world:hydraulics/550'),
  ('ev:hyd550_flow_starts', 'ev:hyd550_friction_heats', 6, 'world:hydraulics/550'),
  ('ev:hyd550_friction_heats', 'ev:hyd550_temperature_rises', 7, 'world:hydraulics/550'),
  ('ev:hyd550_temperature_rises', 'ev:hyd550_cooler_removes_heat', 8, 'world:hydraulics/550'),
  ('ev:hyd550_contamination_enters', 'ev:hyd550_filter_clogs', 9, 'world:hydraulics/550'),
  ('ev:hyd550_filter_clogs', 'ev:hyd550_flow_decreases', 10, 'world:hydraulics/550'),
  ('ev:hyd550_flow_decreases', 'ev:hyd550_cylinder_moves', 11, 'world:hydraulics/550');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_system', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pump', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:hydraulic_line', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:hydraulic_filter', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:hydraulic_accumulator', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:hydraulic_actuator', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_sensor', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cooler', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:hydraulic_distributor', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:relief_valve', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:hydraulic_temperature_sensor', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:flow_meter', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:hydraulic_contamination', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cleanliness', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_drop', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_ripple', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:liquid_flow', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:pressure', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:temperature', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:force', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:hydraulic_resistance', 'world:hydraulics/550'),
  ('dom:technology.hydraulics', 'obj:hydraulic_lift', 'world:hydraulics/550');
