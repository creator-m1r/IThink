-- Сушилка: камера, материал, теплоноситель, газовый поток, режим и защита.
-- Метка строк — source = 'world:eqp1/120'. Источник: Плановский,
-- «Процессы и аппараты химической технологии»; ГОСТ 12.2.003-91.

DELETE FROM rita_concept WHERE source = 'world:eqp1/120';
DELETE FROM rita_relation WHERE source = 'world:eqp1/120';
DELETE FROM rita_essence WHERE source = 'world:eqp1/120';
DELETE FROM rita_domain_member WHERE source = 'world:eqp1/120';
DELETE FROM rita_measure WHERE source LIKE 'world:eqp1/120%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:dryer_chamber', 'object', 'камера', 'сушильная', '', 'f', 'kb', 'world:eqp1/120', 'kb', NULL),
  ('obj:dryer_loading', 'object', 'загрузка', '', 'сушилка:gen_sg', 'f', 'kb', 'world:eqp1/120', 'kb', NULL),
  ('obj:dryer_unloading', 'object', 'выгрузка', '', 'сушилка:gen_sg', 'f', 'kb', 'world:eqp1/120', 'kb', NULL),
  ('obj:dryer_heat_carrier', 'object', 'теплоноситель', '', 'сушилка:gen_sg', 'm', 'kb', 'world:eqp1/120', 'kb', NULL),
  ('obj:dryer_moisture', 'object', 'влажность', '', 'материал:gen_sg в сушилка:prep_sg', 'f', 'kb', 'world:eqp1/120', 'kb', NULL),
  ('obj:dryer_flow_rate', 'object', 'расход', '', 'теплоноситель:gen_sg в сушилка:prep_sg', 'm', 'kb', 'world:eqp1/120', 'kb', NULL),
  ('obj:dryer_temperature', 'object', 'температура', '', 'сушилка:gen_sg', 'f', 'kb', 'world:eqp1/120', 'kb', NULL),
  ('obj:dryer_gas_flow', 'object', 'поток', '', 'газ:gen_sg в сушилка:prep_sg', 'm', 'kb', 'world:eqp1/120', 'kb', NULL),
  ('obj:dryer_fan', 'object', 'вентилятор', '', 'сушилка:gen_sg', 'm', 'kb', 'world:eqp1/120', 'kb', NULL),
  ('obj:dryer_protection', 'object', 'защита', '', 'сушилка:gen_sg', 'f', 'kb', 'world:eqp1/120', 'kb', NULL),
  ('obj:dryer_control', 'object', 'контроль', '', 'режим:gen_sg сушилка:gen_sg', 'm', 'kb', 'world:eqp1/120', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:dryer_chamber', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer_loading', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer_unloading', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer_heat_carrier', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer_moisture', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer_flow_rate', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer_temperature', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer_gas_flow', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer_fan', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer_protection', 'is_a', 'obj:equipment_safety_requirement', NULL, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer_control', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer', 'has_part', 'obj:dryer_chamber', 1, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer', 'has_part', 'obj:dryer_fan', NULL, 2, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer', 'needs', 'obj:material', NULL, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer', 'needs', 'obj:dryer_heat_carrier', NULL, 2, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer', 'needs', 'obj:dryer_gas_flow', NULL, 3, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer', 'needs', 'obj:dryer_control', NULL, 4, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer', 'needs', 'obj:dryer_protection', NULL, 5, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer_loading', 'used_for', 'act:move', NULL, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer_unloading', 'used_for', 'act:move', NULL, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer_loading', 'part_of', 'obj:dryer', NULL, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer_unloading', 'part_of', 'obj:dryer', NULL, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer_moisture', 'has_quality', 'obj:material', NULL, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer_flow_rate', 'has_quality', 'obj:dryer_heat_carrier', NULL, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer_temperature', 'has_quality', 'obj:dryer', NULL, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer_gas_flow', 'part_of', 'obj:dryer', NULL, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer_fan', 'used_for', 'act:move', NULL, 1, 'kb', 'world:eqp1/120', 'kb'),
  ('obj:dryer_control', 'used_for', 'act:control', NULL, 1, 'kb', 'world:eqp1/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:dryer_chamber', 1, 'essential', 'is_a', 'obj:part', 'сушильная камера — часть сушилки, в которой материал соприкасается с нагретым сушильным агентом и отдаёт влагу', 'world:eqp1/120'),
  ('obj:dryer_loading', 1, 'essential', 'is_a', 'obj:process', 'загрузка сушилки — процесс подачи влажного материала в рабочее пространство сушилки', 'world:eqp1/120'),
  ('obj:dryer_unloading', 1, 'essential', 'is_a', 'obj:process', 'выгрузка сушилки — процесс удаления высушенного материала из рабочего пространства сушилки', 'world:eqp1/120'),
  ('obj:dryer_heat_carrier', 1, 'essential', 'is_a', 'obj:substance', 'теплоноситель сушилки — вещество, которое переносит тепло к материалу для испарения влаги', 'world:eqp1/120'),
  ('obj:dryer_moisture', 1, 'essential', 'is_a', 'obj:physical_quantity', 'влажность материала в сушилке — количество влаги, содержащееся в материале и уменьшающееся при сушке', 'world:eqp1/120'),
  ('obj:dryer_flow_rate', 1, 'essential', 'is_a', 'obj:physical_quantity', 'расход теплоносителя в сушилке — количество теплоносителя, проходящее через сушилку за единицу времени', 'world:eqp1/120'),
  ('obj:dryer_temperature', 1, 'essential', 'is_a', 'obj:physical_quantity', 'температура сушилки — физическая величина, характеризующая нагретость сушильного агента или материала в режиме сушки', 'world:eqp1/120'),
  ('obj:dryer_gas_flow', 1, 'essential', 'is_a', 'obj:process', 'поток газа в сушилке — направленное движение газового сушильного агента через рабочее пространство', 'world:eqp1/120'),
  ('obj:dryer_fan', 1, 'essential', 'is_a', 'obj:device', 'вентилятор сушилки — устройство, создающее и поддерживающее поток газа через рабочее пространство', 'world:eqp1/120'),
  ('obj:dryer_protection', 1, 'essential', 'is_a', 'obj:equipment_safety_requirement', 'защита сушилки — требование и средства, предотвращающие опасный нагрев, пожар, выброс материала и работу при неисправном оборудовании', 'world:eqp1/120'),
  ('obj:dryer_control', 1, 'essential', 'is_a', 'obj:process', 'контроль режима сушилки — измерение и регулирование температуры, расхода газа и влажности материала при сушке', 'world:eqp1/120'),
  ('obj:dryer', 2, 'fact', 'fact', '', 'Сушилка объединяет камеру, вентилятор, материал, теплоноситель, газовый поток и контроль режима.', 'world:eqp1/120'),
  ('obj:dryer', 3, 'fact', 'fact', '', 'В расчётной модели САПР сушилка обозначается как dryer.', 'world:eqp1/120');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.equipment', 'obj:dryer_chamber', 'world:eqp1/120'),
  ('dom:technology.equipment', 'obj:dryer_loading', 'world:eqp1/120'),
  ('dom:technology.equipment', 'obj:dryer_unloading', 'world:eqp1/120'),
  ('dom:technology.equipment', 'obj:dryer_heat_carrier', 'world:eqp1/120'),
  ('dom:technology.equipment', 'obj:dryer_moisture', 'world:eqp1/120'),
  ('dom:technology.equipment', 'obj:dryer_flow_rate', 'world:eqp1/120'),
  ('dom:technology.equipment', 'obj:dryer_temperature', 'world:eqp1/120'),
  ('dom:technology.equipment', 'obj:dryer_gas_flow', 'world:eqp1/120'),
  ('dom:technology.equipment', 'obj:dryer_fan', 'world:eqp1/120'),
  ('dom:technology.equipment', 'obj:dryer_protection', 'world:eqp1/120'),
  ('dom:technology.equipment', 'obj:dryer_control', 'world:eqp1/120');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:dryer', 'material_moisture', 'влажность материала в сушилке', 1, 1, '%', 'определяется составом материала и режимом сушки', 'kb', 'world:eqp1/120'),
  ('obj:dryer', 'heat_carrier_flow_rate', 'расход теплоносителя в сушилке', 1, 1, 'м³/с', 'выбирается по производительности, температуре и сопротивлению газового тракта', 'kb', 'world:eqp1/120'),
  ('obj:dryer', 'drying_temperature', 'температура сушильного агента', 1, 1, '°C', 'ограничивается свойствами материала и безопасностью процесса', 'kb', 'world:eqp1/120');
