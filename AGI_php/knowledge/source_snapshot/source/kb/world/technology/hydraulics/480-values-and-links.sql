-- Гидравлика, задача 480: значения и связи для ранее описанных понятий.
-- Метка строк — source = 'world:hydraulics/480'.

DELETE FROM rita_relation WHERE source = 'world:hydraulics/480';
DELETE FROM rita_essence WHERE source = 'world:hydraulics/480';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/480';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_poppet_valve', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_cylinder_gland', 'part_of', 'obj:hydraulic_cylinder', NULL, 3, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_cylinder_gland', 'made_of', 'obj:steel', NULL, 4, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_cylinder_gland', 'made_of', 'obj:rubber', NULL, 5, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_pump_cover', 'part_of', 'obj:hydraulic_pump', NULL, 6, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_pump_cover', 'made_of', 'obj:steel', NULL, 7, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_motor_case', 'part_of', 'obj:hydraulic_motor', NULL, 8, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_motor_case', 'made_of', 'obj:steel', NULL, 9, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_hose_reel', 'has_part', 'obj:hose', 1, 10, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_hose_reel', 'made_of', 'obj:steel', NULL, 11, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_hose_reel', 'used_for', 'act:work', NULL, 12, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_air_bleeding', 'used_for', 'act:process', NULL, 13, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_flushing', 'used_for', 'act:process', NULL, 14, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_pressure_testing', 'used_for', 'act:measure', NULL, 15, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_flow_measurement', 'used_for', 'act:measure', NULL, 16, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_pressure_pulsation', 'has_quality', 'obj:pressure', NULL, 17, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_internal_leakage', 'has_quality', 'obj:liquid_flow', NULL, 18, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_thermal_expansion', 'has_quality', 'obj:temperature', NULL, 19, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_erosion', 'has_quality', 'obj:pressure', NULL, 20, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_oil_aging', 'has_quality', 'obj:temperature', NULL, 21, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_fluid_degradation', 'has_quality', 'obj:temperature', NULL, 22, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_pressure_drop', 'has_quality', 'obj:pressure', NULL, 23, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_pressure_pulsation', 'disjoint', 'obj:hydraulic_pressure_drop', NULL, 24, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_flushing', 'can', 'act:process', NULL, 25, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_pressure_testing', 'can', 'act:measure', NULL, 26, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_flow_measurement', 'can', 'act:measure', NULL, 27, 'kb', 'world:hydraulics/480', 'kb'),
  ('obj:hydraulic_poppet_valve', 'can', 'act:control', NULL, 28, 'kb', 'world:hydraulics/480', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hydraulic_poppet_valve', 3, 'fact', 'fact', '', 'Тарельчатый клапан открывает или перекрывает проход рабочей жидкости.', 'world:hydraulics/480'),
  ('obj:hydraulic_cylinder_gland', 3, 'fact', 'fact', '', 'Сальниковая крышка направляет шток и удерживает его уплотнение.', 'world:hydraulics/480'),
  ('obj:hydraulic_pump_cover', 3, 'fact', 'fact', '', 'Насосная крышка отделяет рабочую полость насоса от внешней среды.', 'world:hydraulics/480'),
  ('obj:hydraulic_motor_case', 3, 'fact', 'fact', '', 'Корпус гидромотора удерживает детали и рабочую жидкость под давлением.', 'world:hydraulics/480'),
  ('obj:hydraulic_hose_reel', 3, 'fact', 'fact', '', 'Рукавная катушка позволяет разматывать и сматывать гибкий рукав.', 'world:hydraulics/480'),
  ('obj:hydraulic_air_bleeding', 3, 'fact', 'fact', '', 'Удаление воздуха из гидросистемы уменьшает упругость воздушных включений.', 'world:hydraulics/480'),
  ('obj:hydraulic_flushing', 3, 'fact', 'fact', '', 'Промывка гидросистемы переносит загрязнения потоком рабочей жидкости.', 'world:hydraulics/480'),
  ('obj:hydraulic_pressure_testing', 3, 'fact', 'fact', '', 'Испытание давлением проверяет прочность и герметичность гидросистемы.', 'world:hydraulics/480'),
  ('obj:hydraulic_flow_measurement', 3, 'fact', 'fact', '', 'Измерение расхода показывает объём жидкости, проходящий за единицу времени.', 'world:hydraulics/480'),
  ('obj:hydraulic_pressure_pulsation', 3, 'fact', 'fact', '', 'Пульсация давления вызывает повторяющиеся изменения нагрузки на детали гидросистемы.', 'world:hydraulics/480'),
  ('obj:hydraulic_internal_leakage', 3, 'fact', 'fact', '', 'Внутренняя утечка уменьшает фактическую подачу и давление привода.', 'world:hydraulics/480'),
  ('obj:hydraulic_pressure_drop', 3, 'fact', 'fact', '', 'Падение давления возникает при движении жидкости через сопротивление.', 'world:hydraulics/480');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_poppet_valve', 'world:hydraulics/480'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder_gland', 'world:hydraulics/480'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pump_cover', 'world:hydraulics/480'),
  ('dom:technology.hydraulics', 'obj:hydraulic_motor_case', 'world:hydraulics/480'),
  ('dom:technology.hydraulics', 'obj:hydraulic_hose_reel', 'world:hydraulics/480'),
  ('dom:technology.hydraulics', 'obj:hydraulic_air_bleeding', 'world:hydraulics/480'),
  ('dom:technology.hydraulics', 'obj:hydraulic_flushing', 'world:hydraulics/480'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_testing', 'world:hydraulics/480'),
  ('dom:technology.hydraulics', 'obj:hydraulic_flow_measurement', 'world:hydraulics/480'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_pulsation', 'world:hydraulics/480'),
  ('dom:technology.hydraulics', 'obj:hydraulic_internal_leakage', 'world:hydraulics/480'),
  ('dom:technology.hydraulics', 'obj:hydraulic_thermal_expansion', 'world:hydraulics/480'),
  ('dom:technology.hydraulics', 'obj:hydraulic_erosion', 'world:hydraulics/480'),
  ('dom:technology.hydraulics', 'obj:hydraulic_oil_aging', 'world:hydraulics/480'),
  ('dom:technology.hydraulics', 'obj:hydraulic_fluid_degradation', 'world:hydraulics/480'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_drop', 'world:hydraulics/480');
