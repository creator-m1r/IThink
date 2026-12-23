-- Сушилка: повторная связка камеры, теплоносителя, вентилятора,
-- загрузки, выгрузки, датчика температуры и режима с машиной dryer.
-- Камера, теплоноситель, вентилятор, загрузка и выгрузка определены в /120;
-- здесь добавляются датчик, режим и полный факт состава.
-- Метка строк — source = 'world:eqp1/170'.

DELETE FROM rita_concept WHERE source = 'world:eqp1/170';
DELETE FROM rita_relation WHERE source = 'world:eqp1/170';
DELETE FROM rita_essence WHERE source = 'world:eqp1/170';
DELETE FROM rita_domain_member WHERE source = 'world:eqp1/170';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:dryer_temperature_sensor', 'object', 'датчик', '', 'температура:gen_sg сушилка:gen_sg', 'm', 'kb', 'world:eqp1/170', 'kb', NULL),
  ('obj:dryer_mode', 'object', 'режим', '', 'сушилка:gen_sg', 'm', 'kb', 'world:eqp1/170', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:dryer_temperature_sensor', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:eqp1/170', 'kb'),
  ('obj:dryer_mode', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:eqp1/170', 'kb'),
  ('obj:dryer', 'has_part', 'obj:dryer_temperature_sensor', NULL, 3, 'kb', 'world:eqp1/170', 'kb'),
  ('obj:dryer', 'needs', 'obj:dryer_mode', NULL, 6, 'kb', 'world:eqp1/170', 'kb'),
  ('obj:dryer_temperature_sensor', 'part_of', 'obj:dryer', NULL, 1, 'kb', 'world:eqp1/170', 'kb'),
  ('obj:dryer_mode', 'part_of', 'obj:dryer', NULL, 1, 'kb', 'world:eqp1/170', 'kb'),
  ('obj:dryer_temperature_sensor', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:eqp1/170', 'kb'),
  ('obj:dryer_mode', 'used_for', 'act:control', NULL, 1, 'kb', 'world:eqp1/170', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:dryer_temperature_sensor', 1, 'essential', 'is_a', 'obj:device', 'датчик температуры сушилки — устройство, которое измеряет температуру сушильного агента или материала для контроля режима', 'world:eqp1/170'),
  ('obj:dryer_mode', 1, 'essential', 'is_a', 'obj:process', 'режим сушилки — установленное сочетание температуры, расхода теплоносителя и времени, при котором материал сушат', 'world:eqp1/170'),
  ('obj:dryer', 4, 'fact', 'fact', '', 'Сушилка как машина объединяет сушильную камеру, теплоноситель, вентилятор, загрузку, выгрузку, датчик температуры и режим сушки.', 'world:eqp1/170');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.equipment', 'obj:dryer_temperature_sensor', 'world:eqp1/170'),
  ('dom:technology.equipment', 'obj:dryer_mode', 'world:eqp1/170');
