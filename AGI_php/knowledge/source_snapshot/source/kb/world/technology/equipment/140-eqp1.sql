-- Насосная установка: привод, насос, среда, расход, напор, трубопровод,
-- арматура, безопасность и проектирование.
-- Существующие части насоса принадлежат world:eqp1/60 и world:eqp1/110.
-- Метка строк — source = 'world:eqp1/140'.

DELETE FROM rita_concept WHERE source = 'world:eqp1/140';
DELETE FROM rita_relation WHERE source = 'world:eqp1/140';
DELETE FROM rita_essence WHERE source = 'world:eqp1/140';
DELETE FROM rita_domain_member WHERE source = 'world:eqp1/140';
DELETE FROM rita_measure WHERE source LIKE 'world:eqp1/140%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:pump_drive', 'object', 'привод', '', 'насосный:gen_sg_f установка:gen_sg', 'm', 'kb', 'world:eqp1/140', 'kb', NULL),
  ('obj:pump_medium', 'object', 'среда', '', 'насосный:gen_sg_f установка:gen_sg', 'f', 'kb', 'world:eqp1/140', 'kb', NULL),
  ('obj:pump_flow_rate', 'object', 'расход', '', 'насосный:gen_sg_f установка:gen_sg', 'm', 'kb', 'world:eqp1/140', 'kb', NULL),
  ('obj:pump_head_requirement', 'object', 'напор', '', 'насосный:gen_sg_f установка:gen_sg', 'm', 'kb', 'world:eqp1/140', 'kb', NULL),
  ('obj:process_piping', 'object', 'трубопровод', 'технологический', 'насосный:gen_sg_f установка:gen_sg', 'm', 'kb', 'world:eqp1/140', 'kb', NULL),
  ('obj:pump_design', 'object', 'проектирование', '', 'насосный:gen_sg_f установка:gen_sg', 'n', 'kb', 'world:eqp1/140', 'kb', NULL),
  ('obj:pump_safety', 'object', 'безопасность', '', 'насосный:gen_sg_f установка:gen_sg', 'f', 'kb', 'world:eqp1/140', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:pump_drive', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:eqp1/140', 'kb'),
  ('obj:pump_medium', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:eqp1/140', 'kb'),
  ('obj:pump_flow_rate', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:eqp1/140', 'kb'),
  ('obj:pump_head_requirement', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:eqp1/140', 'kb'),
  ('obj:process_piping', 'is_a', 'obj:pipeline', NULL, 1, 'kb', 'world:eqp1/140', 'kb'),
  ('obj:pump_design', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:eqp1/140', 'kb'),
  ('obj:pump_safety', 'is_a', 'obj:equipment_safety_requirement', NULL, 1, 'kb', 'world:eqp1/140', 'kb'),
  ('obj:pump_unit', 'needs', 'obj:pump_drive', NULL, 1, 'kb', 'world:eqp1/140', 'kb'),
  ('obj:pump_unit', 'needs', 'obj:pump_medium', NULL, 2, 'kb', 'world:eqp1/140', 'kb'),
  ('obj:pump_unit', 'needs', 'obj:pump_flow_rate', NULL, 3, 'kb', 'world:eqp1/140', 'kb'),
  ('obj:pump_unit', 'needs', 'obj:pump_head_requirement', NULL, 4, 'kb', 'world:eqp1/140', 'kb'),
  ('obj:pump_unit', 'needs', 'obj:process_piping', NULL, 5, 'kb', 'world:eqp1/140', 'kb'),
  ('obj:pump_unit', 'needs', 'obj:pump_safety', NULL, 6, 'kb', 'world:eqp1/140', 'kb'),
  ('obj:pump_unit', 'used_for', 'act:design', NULL, 1, 'kb', 'world:eqp1/140', 'kb'),
  ('obj:pump_drive', 'used_for', 'act:move', NULL, 1, 'kb', 'world:eqp1/140', 'kb'),
  ('obj:pump_medium', 'has_quality', 'obj:pump_unit', NULL, 1, 'kb', 'world:eqp1/140', 'kb'),
  ('obj:pump_flow_rate', 'has_quality', 'obj:pump_unit', NULL, 1, 'kb', 'world:eqp1/140', 'kb'),
  ('obj:pump_head_requirement', 'has_quality', 'obj:pump_unit', NULL, 1, 'kb', 'world:eqp1/140', 'kb'),
  ('obj:process_piping', 'part_of', 'obj:pump_unit', NULL, 1, 'kb', 'world:eqp1/140', 'kb'),
  ('obj:pump_safety', 'used_for', 'act:design', NULL, 1, 'kb', 'world:eqp1/140', 'kb'),
  ('obj:pump_design', 'used_for', 'act:design', NULL, 1, 'kb', 'world:eqp1/140', 'kb'),
  ('obj:pump', 'part_of', 'obj:pump_unit', NULL, 1, 'kb', 'world:eqp1/140', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:pump_drive', 1, 'essential', 'is_a', 'obj:device', 'привод насосной установки — устройство, передающее насосу механическую энергию от двигателя', 'world:eqp1/140'),
  ('obj:pump_medium', 1, 'essential', 'is_a', 'obj:substance', 'среда насосной установки — вещество или смесь веществ, которую насос перемещает по трубопроводу', 'world:eqp1/140'),
  ('obj:pump_flow_rate', 1, 'essential', 'is_a', 'obj:physical_quantity', 'расход насосной установки — объём или масса рабочей среды, проходящая через установку за единицу времени', 'world:eqp1/140'),
  ('obj:pump_head_requirement', 1, 'essential', 'is_a', 'obj:physical_quantity', 'напор насосной установки — разность удельных энергий среды, которую насос должен создать для преодоления сопротивления системы', 'world:eqp1/140'),
  ('obj:process_piping', 1, 'essential', 'is_a', 'obj:pipeline', 'технологический трубопровод насосной установки — система труб и соединений, по которой рабочая среда поступает к насосу и отводится от него', 'world:eqp1/140'),
  ('obj:pump_design', 1, 'essential', 'is_a', 'obj:process', 'проектирование насосной установки — выбор насоса, привода, трубопровода и арматуры по среде, расходу, напору и безопасности', 'world:eqp1/140'),
  ('obj:pump_safety', 1, 'essential', 'is_a', 'obj:equipment_safety_requirement', 'безопасность насосной установки — меры защиты от вращающихся частей, утечки среды, избыточного давления и опасной энергии', 'world:eqp1/140'),
  ('obj:pump_unit', 6, 'fact', 'fact', '', 'Насосная установка различает насос, привод, технологический трубопровод, арматуру и рабочую среду; расход и напор являются её расчётными величинами.', 'world:eqp1/140'),
  ('obj:pump_unit', 8, 'fact', 'fact', '', 'При проектировании насосную установку выбирают по рабочей среде, расходу и требуемому напору, а затем проверяют трубопровод, арматуру и безопасность.', 'world:eqp1/140');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.equipment', 'obj:pump_drive', 'world:eqp1/140'),
  ('dom:technology.equipment', 'obj:pump_medium', 'world:eqp1/140'),
  ('dom:technology.equipment', 'obj:pump_flow_rate', 'world:eqp1/140'),
  ('dom:technology.equipment', 'obj:pump_head_requirement', 'world:eqp1/140'),
  ('dom:technology.equipment', 'obj:process_piping', 'world:eqp1/140'),
  ('dom:technology.equipment', 'obj:pump_design', 'world:eqp1/140'),
  ('dom:technology.equipment', 'obj:pump_safety', 'world:eqp1/140');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:pump_unit', 'flow_rate', 'расход рабочей среды', 1, 1, 'м³/с', 'определяет производительность установки', 'kb', 'world:eqp1/140'),
  ('obj:pump_unit', 'head', 'требуемый напор', 1, 1, 'м', 'определяет энергию, которую насос сообщает среде', 'kb', 'world:eqp1/140');
