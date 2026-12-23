-- Электроника: вычислительные, запоминающие и защитные компоненты.
-- Метка строк — source = 'world:electronics/340'.

DELETE FROM rita_concept WHERE source = 'world:electronics/340';
DELETE FROM rita_relation WHERE source = 'world:electronics/340';
DELETE FROM rita_essence WHERE source = 'world:electronics/340';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/340';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:fpga', 'object', 'матрица', 'программируемая вентильная', '', 'f', 'kb', 'world:electronics/340', 'kb', NULL),
  ('obj:asic', 'object', 'схема', 'специализированная интегральная', '', 'f', 'kb', 'world:electronics/340', 'kb', NULL),
  ('obj:gpu', 'object', 'процессор', 'графический', '', 'm', 'kb', 'world:electronics/340', 'kb', NULL),
  ('obj:neural_accelerator', 'object', 'ускоритель', 'нейронный', '', 'm', 'kb', 'world:electronics/340', 'kb', NULL),
  ('obj:dram', 'object', 'память', 'динамическая оперативная', '', 'f', 'kb', 'world:electronics/340', 'kb', NULL),
  ('obj:sram', 'object', 'память', 'статическая оперативная', '', 'f', 'kb', 'world:electronics/340', 'kb', NULL),
  ('obj:eeprom', 'object', 'память', 'электрически стираемая программируемая', '', 'f', 'kb', 'world:electronics/340', 'kb', NULL),
  ('obj:usb_controller', 'object', 'контроллер', 'USB', '', 'm', 'kb', 'world:electronics/340', 'kb', NULL),
  ('obj:ethernet_controller', 'object', 'контроллер', 'Ethernet', '', 'm', 'kb', 'world:electronics/340', 'kb', NULL),
  ('obj:varistor', 'object', 'резистор', 'нелинейный', '', 'm', 'kb', 'world:electronics/340', 'kb', NULL),
  ('obj:thermal_fuse', 'object', 'предохранитель', 'термический', '', 'm', 'kb', 'world:electronics/340', 'kb', NULL),
  ('obj:rf_power_amplifier', 'object', 'усилитель', 'радиочастотный мощный', '', 'm', 'kb', 'world:electronics/340', 'kb', NULL),
  ('obj:hardware_scheduler', 'object', 'планировщик', 'аппаратный', '', 'm', 'kb', 'world:electronics/340', 'kb', NULL),
  ('obj:antenna_controller', 'object', 'контроллер', 'антенный', '', 'm', 'kb', 'world:electronics/340', 'kb', NULL),
  ('obj:power_factor_controller', 'object', 'контроллер', 'коэффициента мощности', '', 'm', 'kb', 'world:electronics/340', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:fpga', 'is_a', 'obj:microchip', NULL, 1, 'kb', 'world:electronics/340', 'kb'),
  ('obj:asic', 'is_a', 'obj:microchip', NULL, 1, 'kb', 'world:electronics/340', 'kb'),
  ('obj:gpu', 'is_a', 'obj:microchip', NULL, 1, 'kb', 'world:electronics/340', 'kb'),
  ('obj:neural_accelerator', 'is_a', 'obj:microchip', NULL, 1, 'kb', 'world:electronics/340', 'kb'),
  ('obj:dram', 'is_a', 'obj:memory_chip', NULL, 1, 'kb', 'world:electronics/340', 'kb'),
  ('obj:sram', 'is_a', 'obj:memory_chip', NULL, 1, 'kb', 'world:electronics/340', 'kb'),
  ('obj:eeprom', 'is_a', 'obj:memory_chip', NULL, 1, 'kb', 'world:electronics/340', 'kb'),
  ('obj:usb_controller', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/340', 'kb'),
  ('obj:ethernet_controller', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/340', 'kb'),
  ('obj:varistor', 'is_a', 'obj:electronic_component', NULL, 1, 'kb', 'world:electronics/340', 'kb'),
  ('obj:thermal_fuse', 'is_a', 'obj:electronic_component', NULL, 1, 'kb', 'world:electronics/340', 'kb'),
  ('obj:rf_power_amplifier', 'is_a', 'obj:amplifier', NULL, 1, 'kb', 'world:electronics/340', 'kb'),
  ('obj:hardware_scheduler', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/340', 'kb'),
  ('obj:antenna_controller', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/340', 'kb'),
  ('obj:power_factor_controller', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/340', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:fpga', 1, 'essential', 'is_a', 'obj:microchip', 'программируемая вентильная матрица — микросхема с логическими блоками, чьи соединения задают после изготовления', 'world:electronics/340'),
  ('obj:asic', 1, 'essential', 'is_a', 'obj:microchip', 'специализированная интегральная схема — микросхема, изготовленная для определённой функции или класса устройств', 'world:electronics/340'),
  ('obj:gpu', 1, 'essential', 'is_a', 'obj:microchip', 'графический процессор — микросхема, параллельно выполняющая операции над данными изображения', 'world:electronics/340'),
  ('obj:neural_accelerator', 1, 'essential', 'is_a', 'obj:microchip', 'нейронный ускоритель — микросхема, ускоряющая вычисления нейронных сетей', 'world:electronics/340'),
  ('obj:dram', 1, 'essential', 'is_a', 'obj:memory_chip', 'динамическая оперативная память — микросхема памяти, хранящая бит в заряде ячейки, который периодически обновляют', 'world:electronics/340'),
  ('obj:sram', 1, 'essential', 'is_a', 'obj:memory_chip', 'статическая оперативная память — микросхема памяти, хранящая бит в устойчивом состоянии ячейки при наличии питания', 'world:electronics/340'),
  ('obj:eeprom', 1, 'essential', 'is_a', 'obj:memory_chip', 'электрически стираемая программируемая память — микросхема памяти, которую записывают и стирают электрическими сигналами', 'world:electronics/340'),
  ('obj:usb_controller', 1, 'essential', 'is_a', 'obj:device', 'контроллер USB — устройство, управляющее обменом данными между шиной USB и электронной системой', 'world:electronics/340'),
  ('obj:ethernet_controller', 1, 'essential', 'is_a', 'obj:device', 'контроллер Ethernet — устройство, управляющее передачей кадров по сети Ethernet', 'world:electronics/340'),
  ('obj:varistor', 1, 'essential', 'is_a', 'obj:electronic_component', 'нелинейный резистор — электронный компонент, сопротивление которого зависит от приложенного напряжения', 'world:electronics/340'),
  ('obj:thermal_fuse', 1, 'essential', 'is_a', 'obj:electronic_component', 'термический предохранитель — компонент, размыкающий цепь при достижении заданной температуры', 'world:electronics/340'),
  ('obj:rf_power_amplifier', 1, 'essential', 'is_a', 'obj:amplifier', 'радиочастотный мощный усилитель — усилитель, повышающий мощность сигнала радиочастотного диапазона', 'world:electronics/340'),
  ('obj:hardware_scheduler', 1, 'essential', 'is_a', 'obj:device', 'аппаратный планировщик — устройство, распределяющее выполнение задач между вычислительными ресурсами', 'world:electronics/340'),
  ('obj:antenna_controller', 1, 'essential', 'is_a', 'obj:device', 'антенный контроллер — устройство, управляющее настройкой и режимом работы антенны', 'world:electronics/340'),
  ('obj:power_factor_controller', 1, 'essential', 'is_a', 'obj:device', 'контроллер коэффициента мощности — устройство, управляющее формой тока для улучшения коэффициента мощности нагрузки', 'world:electronics/340'),
  ('obj:fpga', 2, 'fact', 'fact', '', 'Программируемую вентильную матрицу настраивают после изготовления конфигурационными данными.', 'world:electronics/340'),
  ('obj:asic', 2, 'fact', 'fact', '', 'Специализированная интегральная схема обычно эффективнее универсальной микросхемы в своей задаче.', 'world:electronics/340'),
  ('obj:gpu', 2, 'fact', 'fact', '', 'Графический процессор выполняет большое число одинаковых операций параллельно.', 'world:electronics/340'),
  ('obj:neural_accelerator', 2, 'fact', 'fact', '', 'Нейронный ускоритель выполняет операции умножения и сложения, характерные для нейронных сетей.', 'world:electronics/340'),
  ('obj:dram', 2, 'fact', 'fact', '', 'Динамическую оперативную память периодически обновляют для сохранения данных.', 'world:electronics/340'),
  ('obj:sram', 2, 'fact', 'fact', '', 'Статическая оперативная память не требует циклического обновления ячейки при наличии питания.', 'world:electronics/340'),
  ('obj:eeprom', 2, 'fact', 'fact', '', 'Электрически стираемая программируемая память сохраняет данные без постоянного питания.', 'world:electronics/340'),
  ('obj:usb_controller', 2, 'fact', 'fact', '', 'Контроллер USB обнаруживает подключение устройства и передаёт ему пакеты данных.', 'world:electronics/340'),
  ('obj:ethernet_controller', 2, 'fact', 'fact', '', 'Контроллер Ethernet формирует и принимает сетевые кадры.', 'world:electronics/340'),
  ('obj:varistor', 2, 'fact', 'fact', '', 'Варистор снижает импульс перенапряжения, уменьшая своё сопротивление.', 'world:electronics/340'),
  ('obj:thermal_fuse', 2, 'fact', 'fact', '', 'Термический предохранитель после срабатывания обычно не восстанавливает электрическую цепь.', 'world:electronics/340'),
  ('obj:rf_power_amplifier', 2, 'fact', 'fact', '', 'Радиочастотный мощный усилитель устанавливают между передатчиком и антенной.', 'world:electronics/340'),
  ('obj:hardware_scheduler', 2, 'fact', 'fact', '', 'Аппаратный планировщик выдаёт вычислительным блокам задания в установленном порядке.', 'world:electronics/340'),
  ('obj:antenna_controller', 2, 'fact', 'fact', '', 'Антенный контроллер может изменять направление или согласование антенной системы.', 'world:electronics/340'),
  ('obj:power_factor_controller', 2, 'fact', 'fact', '', 'Контроллер коэффициента мощности может управлять активным выпрямителем источника питания.', 'world:electronics/340');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:fpga', 'world:electronics/340'),
  ('dom:technology.electronics', 'obj:asic', 'world:electronics/340'),
  ('dom:technology.electronics', 'obj:gpu', 'world:electronics/340'),
  ('dom:technology.electronics', 'obj:neural_accelerator', 'world:electronics/340'),
  ('dom:technology.electronics', 'obj:dram', 'world:electronics/340'),
  ('dom:technology.electronics', 'obj:sram', 'world:electronics/340'),
  ('dom:technology.electronics', 'obj:eeprom', 'world:electronics/340'),
  ('dom:technology.electronics', 'obj:usb_controller', 'world:electronics/340'),
  ('dom:technology.electronics', 'obj:ethernet_controller', 'world:electronics/340'),
  ('dom:technology.electronics', 'obj:varistor', 'world:electronics/340'),
  ('dom:technology.electronics', 'obj:thermal_fuse', 'world:electronics/340'),
  ('dom:technology.electronics', 'obj:rf_power_amplifier', 'world:electronics/340'),
  ('dom:technology.electronics', 'obj:hardware_scheduler', 'world:electronics/340'),
  ('dom:technology.electronics', 'obj:antenna_controller', 'world:electronics/340'),
  ('dom:technology.electronics', 'obj:power_factor_controller', 'world:electronics/340');
