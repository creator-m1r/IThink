-- Насосная установка: рабочая жидкость, всасывание, напор, фильтр,
-- уплотнение, датчик и обслуживание.
-- Метка строк — source = 'world:eqp1/110'. Источники: ГОСТ 6134-2007,
-- ГОСТ 32569-2013, ГОСТ 12.2.003-91, ISO 5199.

DELETE FROM rita_concept WHERE source = 'world:eqp1/110';
DELETE FROM rita_relation WHERE source = 'world:eqp1/110';
DELETE FROM rita_essence WHERE source = 'world:eqp1/110';
DELETE FROM rita_domain_member WHERE source = 'world:eqp1/110';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:pump_suction', 'object', 'всасывание', 'насосное', '', 'n', 'kb', 'world:eqp1/110', 'kb', NULL),
  ('obj:pump_head', 'object', 'напор', 'насосный', '', 'm', 'kb', 'world:eqp1/110', 'kb', NULL),
  ('obj:pump_maintenance', 'object', 'обслуживание', '', 'насосный:gen_sg_f установка:gen_sg', 'n', 'kb', 'world:eqp1/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:pump_suction', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:eqp1/110', 'kb'),
  ('obj:pump_head', 'is_a', 'obj:pressure', NULL, 1, 'kb', 'world:eqp1/110', 'kb'),
  ('obj:pump_maintenance', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:eqp1/110', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:pump', 1, 1, 'kb', 'world:eqp1/110', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:working_fluid', 1, 2, 'kb', 'world:eqp1/110', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:pump_fitting', NULL, 3, 'kb', 'world:eqp1/110', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:filter', NULL, 4, 'kb', 'world:eqp1/110', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:seal_device', NULL, 5, 'kb', 'world:eqp1/110', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:sensor', NULL, 6, 'kb', 'world:eqp1/110', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:pump_suction', NULL, 7, 'kb', 'world:eqp1/110', 'kb'),
  ('obj:pump_unit', 'has_part', 'obj:pump_head', NULL, 8, 'kb', 'world:eqp1/110', 'kb'),
  ('obj:pump_unit', 'used_for', 'act:move', NULL, 1, 'kb', 'world:eqp1/110', 'kb'),
  ('obj:pump_unit', 'needs', 'obj:pump_maintenance', NULL, 1, 'kb', 'world:eqp1/110', 'kb'),
  ('obj:pump', 'has_part', 'obj:filter', NULL, 1, 'kb', 'world:eqp1/110', 'kb'),
  ('obj:pump', 'has_part', 'obj:seal_device', NULL, 2, 'kb', 'world:eqp1/110', 'kb'),
  ('obj:pump', 'has_part', 'obj:sensor', NULL, 3, 'kb', 'world:eqp1/110', 'kb'),
  ('obj:pump_suction', 'part_of', 'obj:pump_unit', NULL, 1, 'kb', 'world:eqp1/110', 'kb'),
  ('obj:pump_head', 'has_quality', 'obj:pressure', NULL, 1, 'kb', 'world:eqp1/110', 'kb'),
  ('obj:working_fluid', 'part_of', 'obj:pump_unit', NULL, 1, 'kb', 'world:eqp1/110', 'kb'),
  ('obj:pump_maintenance', 'used_for', 'act:repair', NULL, 1, 'kb', 'world:eqp1/110', 'kb'),
  ('obj:pump_maintenance', 'used_for', 'act:clean', NULL, 2, 'kb', 'world:eqp1/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:pump_suction', 1, 'essential', 'is_a', 'obj:process', 'насосное всасывание — процесс поступления рабочей жидкости к входу насоса по всасывающему трубопроводу', 'world:eqp1/110 — ГОСТ 6134-2007'),
  ('obj:pump_head', 1, 'essential', 'is_a', 'obj:pressure', 'насосный напор — создаваемая насосом разность удельных энергий жидкости между выходом и входом', 'world:eqp1/110 — ГОСТ 6134-2007'),
  ('obj:pump_maintenance', 1, 'essential', 'is_a', 'obj:process', 'обслуживание насосной установки — осмотр, очистка, проверка уплотнений и датчиков, регулирование и ремонт установки при безопасно изолированной энергии', 'world:eqp1/110 — ГОСТ 12.2.003-91'),
  ('obj:pump', 4, 'fact', 'fact', '', 'Насос перемещает рабочую жидкость от всасывания к напорной линии, создавая поток и напор.', 'world:eqp1/110'),
  ('obj:working_fluid', 3, 'fact', 'fact', '', 'Рабочая жидкость проходит через насосную установку и переносит энергию давления от насоса к потребителю.', 'world:eqp1/110'),
  ('obj:pump_unit', 5, 'fact', 'fact', '', 'Насосная установка объединяет насос, рабочую жидкость, всасывающий и напорный тракт, арматуру, фильтр, уплотнение и датчик.', 'world:eqp1/110'),
  ('obj:pump_unit', 7, 'fact', 'fact', '', 'В расчётной модели САПР насосная установка обозначается как pump_unit.', 'world:eqp1/110');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.equipment', 'obj:pump_suction', 'world:eqp1/110'),
  ('dom:technology.equipment', 'obj:pump_head', 'world:eqp1/110'),
  ('dom:technology.equipment', 'obj:pump_maintenance', 'world:eqp1/110'),
  ('dom:technology.equipment', 'obj:pump', 'world:eqp1/110'),
  ('dom:technology.equipment', 'obj:working_fluid', 'world:eqp1/110'),
  ('dom:technology.equipment', 'obj:filter', 'world:eqp1/110'),
  ('dom:technology.equipment', 'obj:seal_device', 'world:eqp1/110'),
  ('dom:technology.equipment', 'obj:sensor', 'world:eqp1/110');
