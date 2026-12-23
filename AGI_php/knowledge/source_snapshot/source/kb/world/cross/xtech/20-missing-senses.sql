-- Недостающие технические смыслы слов и их перекрёстные рамки.
-- Метка строк: world:cross/xtech/20.

DELETE FROM rita_cross_frame WHERE source = 'world:cross/xtech/20';
DELETE FROM rita_concept WHERE source = 'world:cross/xtech/20';
DELETE FROM rita_relation WHERE source = 'world:cross/xtech/20';
DELETE FROM rita_essence WHERE source = 'world:cross/xtech/20';
DELETE FROM rita_domain_member WHERE source = 'world:cross/xtech/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:erosion_metal', 'object', 'эрозия', 'металлический', '', 'f', 'kb', 'world:cross/xtech/20', 'kb', NULL),
  ('obj:key_wrench', 'object', 'ключ', 'гаечный', '', 'm', 'kb', 'world:cross/xtech/20', 'kb', NULL),
  ('obj:crane_lifting', 'object', 'кран', 'подъёмный', '', 'm', 'kb', 'world:cross/xtech/20', 'kb', NULL),
  ('obj:pump_hydraulic', 'object', 'насос', 'гидравлический', '', 'm', 'kb', 'world:cross/xtech/20', 'kb', NULL),
  ('obj:mechanical_drive', 'object', 'привод', 'механический', '', 'm', 'kb', 'world:cross/xtech/20', 'kb', NULL),
  ('obj:electrical_network', 'object', 'сеть', 'электрический', '', 'f', 'kb', 'world:cross/xtech/20', 'kb', NULL),
  ('obj:electrical_contact', 'object', 'контакт', 'электрический', '', 'm', 'kb', 'world:cross/xtech/20', 'kb', NULL),
  ('obj:flow_channel', 'object', 'канал', 'проточный', '', 'm', 'kb', 'world:cross/xtech/20', 'kb', NULL),
  ('obj:control_signal', 'object', 'сигнал', 'управляющий', '', 'm', 'kb', 'world:cross/xtech/20', 'kb', NULL),
  ('obj:working_pressure', 'object', 'давление', 'рабочий', '', 'n', 'kb', 'world:cross/xtech/20', 'kb', NULL),
  ('obj:laser_cutting', 'object', 'резание', 'лазерный', '', 'n', 'kb', 'world:cross/xtech/20', 'kb', NULL),
  ('obj:spot_welding', 'object', 'сварка', 'точечный', '', 'f', 'kb', 'world:cross/xtech/20', 'kb', NULL),
  ('obj:induction_heating', 'object', 'нагрев', 'индукционный', '', 'm', 'kb', 'world:cross/xtech/20', 'kb', NULL),
  ('obj:technical_cooling', 'object', 'охлаждение', 'технический', '', 'n', 'kb', 'world:cross/xtech/20', 'kb', NULL),
  ('obj:bearing_support', 'object', 'опора', 'подшипниковый', '', 'f', 'kb', 'world:cross/xtech/20', 'kb', NULL),
  ('obj:contact_corrosion', 'object', 'коррозия', 'контактный', '', 'f', 'kb', 'world:cross/xtech/20', 'kb', NULL),
  ('obj:control_valve', 'object', 'клапан', 'регулирующий', '', 'm', 'kb', 'world:cross/xtech/20', 'kb', NULL),
  ('obj:electrical_filter', 'object', 'фильтр', 'электрический', '', 'm', 'kb', 'world:cross/xtech/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:erosion_metal', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:cross/xtech/20', 'kb'),
  ('obj:key_wrench', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:cross/xtech/20', 'kb'),
  ('obj:crane_lifting', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:cross/xtech/20', 'kb'),
  ('obj:pump_hydraulic', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:cross/xtech/20', 'kb'),
  ('obj:mechanical_drive', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:cross/xtech/20', 'kb'),
  ('obj:electrical_network', 'is_a', 'obj:network', NULL, 1, 'kb', 'world:cross/xtech/20', 'kb'),
  ('obj:electrical_contact', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:cross/xtech/20', 'kb'),
  ('obj:flow_channel', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:cross/xtech/20', 'kb'),
  ('obj:control_signal', 'is_a', 'obj:information', NULL, 1, 'kb', 'world:cross/xtech/20', 'kb'),
  ('obj:working_pressure', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:cross/xtech/20', 'kb'),
  ('obj:laser_cutting', 'is_a', 'obj:cutting', NULL, 1, 'kb', 'world:cross/xtech/20', 'kb'),
  ('obj:spot_welding', 'is_a', 'obj:welding', NULL, 1, 'kb', 'world:cross/xtech/20', 'kb'),
  ('obj:induction_heating', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:cross/xtech/20', 'kb'),
  ('obj:technical_cooling', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:cross/xtech/20', 'kb'),
  ('obj:bearing_support', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:cross/xtech/20', 'kb'),
  ('obj:contact_corrosion', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:cross/xtech/20', 'kb'),
  ('obj:control_valve', 'is_a', 'obj:valve', NULL, 1, 'kb', 'world:cross/xtech/20', 'kb'),
  ('obj:electrical_filter', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:cross/xtech/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:erosion_metal', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'эрозия металла — разрушение и унос вещества с металлической поверхности под действием разряда, потока или удара частиц', 'world:cross/xtech/20'),
  ('obj:key_wrench', 1, 'essential', 'is_a', 'obj:tool', 'гаечный ключ — ручной инструмент для поворота гаек и болтов', 'world:cross/xtech/20'),
  ('obj:crane_lifting', 1, 'essential', 'is_a', 'obj:machine', 'подъёмный кран — машина для подъёма и перемещения груза на небольшое расстояние', 'world:cross/xtech/20'),
  ('obj:pump_hydraulic', 1, 'essential', 'is_a', 'obj:machine', 'гидравлический насос — машина, которая создаёт поток жидкости и давление в гидравлической системе', 'world:cross/xtech/20'),
  ('obj:mechanical_drive', 1, 'essential', 'is_a', 'obj:device', 'механический привод — устройство для передачи движения и энергии от двигателя к рабочему органу', 'world:cross/xtech/20'),
  ('obj:electrical_network', 1, 'essential', 'is_a', 'obj:network', 'электрическая сеть — соединённая система проводников и устройств для передачи электрической энергии', 'world:cross/xtech/20'),
  ('obj:electrical_contact', 1, 'essential', 'is_a', 'obj:part', 'электрический контакт — место соприкосновения проводников, через которое проходит ток', 'world:cross/xtech/20'),
  ('obj:flow_channel', 1, 'essential', 'is_a', 'obj:part', 'проточный канал — полость или проход, по которому движется жидкость или газ в устройстве', 'world:cross/xtech/20'),
  ('obj:control_signal', 1, 'essential', 'is_a', 'obj:information', 'управляющий сигнал — сообщение, которое задаёт устройству нужное действие или состояние', 'world:cross/xtech/20'),
  ('obj:working_pressure', 1, 'essential', 'is_a', 'obj:physical_quantity', 'рабочее давление — давление, при котором устройство или система нормально работает', 'world:cross/xtech/20'),
  ('obj:laser_cutting', 1, 'essential', 'is_a', 'obj:cutting', 'лазерное резание — разделение материала сфокусированным лазерным излучением', 'world:cross/xtech/20'),
  ('obj:spot_welding', 1, 'essential', 'is_a', 'obj:welding', 'точечная сварка — соединение листовых деталей отдельными сварными точками нагревом электрическим током', 'world:cross/xtech/20'),
  ('obj:induction_heating', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'индукционный нагрев — нагрев проводящего материала переменным магнитным полем', 'world:cross/xtech/20'),
  ('obj:technical_cooling', 1, 'essential', 'is_a', 'obj:activity', 'техническое охлаждение — отвод тепла от детали или устройства для поддержания рабочей температуры', 'world:cross/xtech/20'),
  ('obj:bearing_support', 1, 'essential', 'is_a', 'obj:part', 'подшипниковая опора — часть конструкции, которая размещает подшипник и передаёт нагрузку на корпус', 'world:cross/xtech/20'),
  ('obj:contact_corrosion', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'контактная коррозия — разрушение металла в месте контакта разнородных металлов под действием электролита', 'world:cross/xtech/20'),
  ('obj:control_valve', 1, 'essential', 'is_a', 'obj:valve', 'регулирующий клапан — клапан, который изменяет расход среды для поддержания заданного режима', 'world:cross/xtech/20'),
  ('obj:electrical_filter', 1, 'essential', 'is_a', 'obj:device', 'электрический фильтр — устройство, которое пропускает нужные составляющие сигнала и ослабляет остальные', 'world:cross/xtech/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.materials', 'obj:erosion_metal', 'world:cross/xtech/20'),
  ('dom:technology.engineering', 'obj:key_wrench', 'world:cross/xtech/20'),
  ('dom:technology.construction', 'obj:crane_lifting', 'world:cross/xtech/20'),
  ('dom:technology.hydraulics', 'obj:pump_hydraulic', 'world:cross/xtech/20'),
  ('dom:technology.machines', 'obj:mechanical_drive', 'world:cross/xtech/20'),
  ('dom:technology.electronics', 'obj:electrical_network', 'world:cross/xtech/20'),
  ('dom:technology.electronics', 'obj:electrical_contact', 'world:cross/xtech/20'),
  ('dom:technology.hydraulics', 'obj:flow_channel', 'world:cross/xtech/20'),
  ('dom:technology.electronics', 'obj:control_signal', 'world:cross/xtech/20'),
  ('dom:technology.hydraulics', 'obj:working_pressure', 'world:cross/xtech/20'),
  ('dom:technology.engineering', 'obj:laser_cutting', 'world:cross/xtech/20'),
  ('dom:technology.steelwork', 'obj:spot_welding', 'world:cross/xtech/20'),
  ('dom:technology.materials', 'obj:induction_heating', 'world:cross/xtech/20'),
  ('dom:technology.engineering', 'obj:technical_cooling', 'world:cross/xtech/20'),
  ('dom:technology.machines', 'obj:bearing_support', 'world:cross/xtech/20'),
  ('dom:technology.materials', 'obj:contact_corrosion', 'world:cross/xtech/20'),
  ('dom:technology.hydraulics', 'obj:control_valve', 'world:cross/xtech/20'),
  ('dom:technology.electronics', 'obj:electrical_filter', 'world:cross/xtech/20');

INSERT INTO rita_cross_frame (concept, role, value, source) VALUES
  ('obj:erosion_metal', 'change', 'chg:remove', 'world:cross/xtech/20'), ('obj:erosion_metal', 'object', 'obj:metal', 'world:cross/xtech/20'), ('obj:erosion_metal', 'agent', 'obj:electric_current', 'world:cross/xtech/20'),
  ('obj:key_wrench', 'change', 'chg:hold', 'world:cross/xtech/20'), ('obj:key_wrench', 'object', 'obj:part', 'world:cross/xtech/20'), ('obj:key_wrench', 'agent', 'obj:force', 'world:cross/xtech/20'),
  ('obj:crane_lifting', 'change', 'chg:move', 'world:cross/xtech/20'), ('obj:crane_lifting', 'object', 'obj:part', 'world:cross/xtech/20'), ('obj:crane_lifting', 'agent', 'obj:force', 'world:cross/xtech/20'),
  ('obj:pump_hydraulic', 'change', 'chg:flow', 'world:cross/xtech/20'), ('obj:pump_hydraulic', 'object', 'obj:liquid', 'world:cross/xtech/20'), ('obj:pump_hydraulic', 'agent', 'obj:force', 'world:cross/xtech/20'),
  ('obj:mechanical_drive', 'change', 'chg:transfer', 'world:cross/xtech/20'), ('obj:mechanical_drive', 'object', 'obj:machine', 'world:cross/xtech/20'), ('obj:mechanical_drive', 'agent', 'obj:force', 'world:cross/xtech/20'),
  ('obj:electrical_network', 'change', 'chg:flow', 'world:cross/xtech/20'), ('obj:electrical_network', 'object', 'obj:electric_current', 'world:cross/xtech/20'), ('obj:electrical_network', 'medium', 'obj:device', 'world:cross/xtech/20'),
  ('obj:electrical_contact', 'change', 'chg:transfer', 'world:cross/xtech/20'), ('obj:electrical_contact', 'object', 'obj:electric_current', 'world:cross/xtech/20'), ('obj:electrical_contact', 'medium', 'obj:device', 'world:cross/xtech/20'),
  ('obj:flow_channel', 'change', 'chg:flow', 'world:cross/xtech/20'), ('obj:flow_channel', 'object', 'obj:liquid', 'world:cross/xtech/20'), ('obj:flow_channel', 'medium', 'obj:device', 'world:cross/xtech/20'),
  ('obj:control_signal', 'change', 'chg:control', 'world:cross/xtech/20'), ('obj:control_signal', 'object', 'obj:machine', 'world:cross/xtech/20'), ('obj:control_signal', 'agent', 'obj:information', 'world:cross/xtech/20'),
  ('obj:working_pressure', 'change', 'chg:hold', 'world:cross/xtech/20'), ('obj:working_pressure', 'object', 'obj:liquid', 'world:cross/xtech/20'), ('obj:working_pressure', 'agent', 'obj:force', 'world:cross/xtech/20'),
  ('obj:laser_cutting', 'change', 'chg:remove', 'world:cross/xtech/20'), ('obj:laser_cutting', 'object', 'obj:material', 'world:cross/xtech/20'), ('obj:laser_cutting', 'agent', 'obj:light', 'world:cross/xtech/20'),
  ('obj:spot_welding', 'change', 'chg:join', 'world:cross/xtech/20'), ('obj:spot_welding', 'object', 'obj:metal', 'world:cross/xtech/20'), ('obj:spot_welding', 'agent', 'obj:electric_current', 'world:cross/xtech/20'),
  ('obj:induction_heating', 'change', 'chg:heat', 'world:cross/xtech/20'), ('obj:induction_heating', 'object', 'obj:metal', 'world:cross/xtech/20'), ('obj:induction_heating', 'agent', 'obj:electric_current', 'world:cross/xtech/20'),
  ('obj:technical_cooling', 'change', 'chg:cool', 'world:cross/xtech/20'), ('obj:technical_cooling', 'object', 'obj:machine', 'world:cross/xtech/20'), ('obj:technical_cooling', 'agent', 'obj:water', 'world:cross/xtech/20'),
  ('obj:bearing_support', 'change', 'chg:hold', 'world:cross/xtech/20'), ('obj:bearing_support', 'object', 'obj:part', 'world:cross/xtech/20'), ('obj:bearing_support', 'agent', 'obj:force', 'world:cross/xtech/20'),
  ('obj:contact_corrosion', 'change', 'chg:decay', 'world:cross/xtech/20'), ('obj:contact_corrosion', 'object', 'obj:metal', 'world:cross/xtech/20'), ('obj:contact_corrosion', 'agent', 'obj:liquid', 'world:cross/xtech/20'),
  ('obj:control_valve', 'change', 'chg:control', 'world:cross/xtech/20'), ('obj:control_valve', 'object', 'obj:liquid', 'world:cross/xtech/20'), ('obj:control_valve', 'agent', 'obj:force', 'world:cross/xtech/20'),
  ('obj:electrical_filter', 'change', 'chg:split', 'world:cross/xtech/20'), ('obj:electrical_filter', 'object', 'obj:information', 'world:cross/xtech/20'), ('obj:electrical_filter', 'agent', 'obj:electric_current', 'world:cross/xtech/20');

INSERT INTO rita_cross_frame (concept, role, value, source) VALUES
  ('obj:construction_crane', 'change', 'chg:move', 'world:cross/xtech/20'), ('obj:construction_crane', 'object', 'obj:part', 'world:cross/xtech/20'), ('obj:construction_crane', 'agent', 'obj:force', 'world:cross/xtech/20'),
  ('obj:ball_valve', 'change', 'chg:control', 'world:cross/xtech/20'), ('obj:ball_valve', 'object', 'obj:liquid', 'world:cross/xtech/20'), ('obj:ball_valve', 'agent', 'obj:force', 'world:cross/xtech/20'),
  ('obj:gate_valve', 'change', 'chg:control', 'world:cross/xtech/20'), ('obj:gate_valve', 'object', 'obj:liquid', 'world:cross/xtech/20'), ('obj:gate_valve', 'agent', 'obj:force', 'world:cross/xtech/20'),
  ('obj:check_valve', 'change', 'chg:control', 'world:cross/xtech/20'), ('obj:check_valve', 'object', 'obj:liquid', 'world:cross/xtech/20'), ('obj:check_valve', 'agent', 'obj:force', 'world:cross/xtech/20'),
  ('obj:pump', 'change', 'chg:flow', 'world:cross/xtech/20'), ('obj:pump', 'object', 'obj:liquid', 'world:cross/xtech/20'), ('obj:pump', 'agent', 'obj:force', 'world:cross/xtech/20'),
  ('obj:network', 'change', 'chg:transfer', 'world:cross/xtech/20'), ('obj:network', 'object', 'obj:information', 'world:cross/xtech/20'), ('obj:network', 'medium', 'obj:device', 'world:cross/xtech/20'),
  ('obj:local_network', 'change', 'chg:transfer', 'world:cross/xtech/20'), ('obj:local_network', 'object', 'obj:information', 'world:cross/xtech/20'), ('obj:local_network', 'medium', 'obj:device', 'world:cross/xtech/20'),
  ('obj:wireless_network', 'change', 'chg:transfer', 'world:cross/xtech/20'), ('obj:wireless_network', 'object', 'obj:information', 'world:cross/xtech/20'), ('obj:wireless_network', 'medium', 'obj:device', 'world:cross/xtech/20'),
  ('obj:neural_network', 'change', 'chg:transform_info', 'world:cross/xtech/20'), ('obj:neural_network', 'object', 'obj:information', 'world:cross/xtech/20'), ('obj:neural_network', 'agent', 'obj:computer', 'world:cross/xtech/20'),
  ('obj:reference_signal', 'change', 'chg:inform', 'world:cross/xtech/20'), ('obj:reference_signal', 'object', 'obj:information', 'world:cross/xtech/20'), ('obj:reference_signal', 'agent', 'obj:device', 'world:cross/xtech/20'),
  ('obj:cutting', 'change', 'chg:remove', 'world:cross/xtech/20'), ('obj:cutting', 'object', 'obj:material', 'world:cross/xtech/20'), ('obj:cutting', 'agent', 'obj:tool', 'world:cross/xtech/20'),
  ('obj:welding', 'change', 'chg:join', 'world:cross/xtech/20'), ('obj:welding', 'object', 'obj:metal', 'world:cross/xtech/20'), ('obj:welding', 'agent', 'obj:heat', 'world:cross/xtech/20'),
  ('obj:site_welding', 'change', 'chg:join', 'world:cross/xtech/20'), ('obj:site_welding', 'object', 'obj:metal', 'world:cross/xtech/20'), ('obj:site_welding', 'agent', 'obj:heat', 'world:cross/xtech/20'),
  ('obj:support', 'change', 'chg:hold', 'world:cross/xtech/20'), ('obj:support', 'object', 'obj:part', 'world:cross/xtech/20'), ('obj:support', 'agent', 'obj:force', 'world:cross/xtech/20'),
  ('obj:corrosion', 'change', 'chg:decay', 'world:cross/xtech/20'), ('obj:corrosion', 'object', 'obj:metal', 'world:cross/xtech/20'), ('obj:corrosion', 'agent', 'obj:liquid', 'world:cross/xtech/20'),
  ('obj:valve', 'change', 'chg:control', 'world:cross/xtech/20'), ('obj:valve', 'object', 'obj:liquid', 'world:cross/xtech/20'), ('obj:valve', 'agent', 'obj:force', 'world:cross/xtech/20'),
  ('obj:filter', 'change', 'chg:split', 'world:cross/xtech/20'), ('obj:filter', 'object', 'obj:material', 'world:cross/xtech/20'), ('obj:filter', 'agent', 'obj:force', 'world:cross/xtech/20'),
  ('obj:filter_circuit', 'change', 'chg:split', 'world:cross/xtech/20'), ('obj:filter_circuit', 'object', 'obj:information', 'world:cross/xtech/20'), ('obj:filter_circuit', 'agent', 'obj:electric_current', 'world:cross/xtech/20'),
  ('obj:food_filter', 'change', 'chg:split', 'world:cross/xtech/20'), ('obj:food_filter', 'object', 'obj:material', 'world:cross/xtech/20'), ('obj:food_filter', 'agent', 'obj:force', 'world:cross/xtech/20');
