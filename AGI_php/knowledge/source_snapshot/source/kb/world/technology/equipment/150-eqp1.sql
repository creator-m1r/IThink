-- Пресс: станина, привод, ползун, инструмент, ход, усилие, цикл и защита оператора.
-- Существующие рама, станина, привод и рабочий орган принадлежат world:eqp1/20.
-- Метка строк — source = 'world:eqp1/150'.

DELETE FROM rita_concept WHERE source = 'world:eqp1/150';
DELETE FROM rita_relation WHERE source = 'world:eqp1/150';
DELETE FROM rita_essence WHERE source = 'world:eqp1/150';
DELETE FROM rita_domain_member WHERE source = 'world:eqp1/150';
DELETE FROM rita_measure WHERE source LIKE 'world:eqp1/150%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:press', 'object', 'пресс', '', '', 'm', 'kb', 'world:eqp1/150', 'kb', NULL),
  ('obj:press_slider', 'object', 'ползун', '', 'пресс:gen_sg', 'm', 'kb', 'world:eqp1/150', 'kb', NULL),
  ('obj:press_tool', 'object', 'инструмент', '', 'пресс:gen_sg', 'm', 'kb', 'world:eqp1/150', 'kb', NULL),
  ('obj:press_stroke', 'object', 'ход', '', 'пресс:gen_sg', 'm', 'kb', 'world:eqp1/150', 'kb', NULL),
  ('obj:press_force', 'object', 'усилие', '', 'пресс:gen_sg', 'n', 'kb', 'world:eqp1/150', 'kb', NULL),
  ('obj:press_cycle', 'object', 'цикл', '', 'пресс:gen_sg', 'm', 'kb', 'world:eqp1/150', 'kb', NULL),
  ('obj:press_guard', 'object', 'ограждение', '', 'пресс:gen_sg', 'n', 'kb', 'world:eqp1/150', 'kb', NULL),
  ('obj:press_emergency_stop', 'object', 'останов', 'аварийный', 'пресс:gen_sg', 'm', 'kb', 'world:eqp1/150', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:press', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:eqp1/150', 'kb'),
  ('obj:press_slider', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/150', 'kb'),
  ('obj:press_tool', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:eqp1/150', 'kb'),
  ('obj:press_stroke', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:eqp1/150', 'kb'),
  ('obj:press_force', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:eqp1/150', 'kb'),
  ('obj:press_cycle', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:eqp1/150', 'kb'),
  ('obj:press_guard', 'is_a', 'obj:equipment_safety_requirement', NULL, 1, 'kb', 'world:eqp1/150', 'kb'),
  ('obj:press_emergency_stop', 'is_a', 'obj:equipment_safety_requirement', NULL, 1, 'kb', 'world:eqp1/150', 'kb'),
  ('obj:press', 'has_part', 'obj:equipment_frame', NULL, 1, 'kb', 'world:eqp1/150', 'kb'),
  ('obj:press', 'has_part', 'obj:equipment_bed', NULL, 2, 'kb', 'world:eqp1/150', 'kb'),
  ('obj:press', 'has_part', 'obj:equipment_drive', NULL, 3, 'kb', 'world:eqp1/150', 'kb'),
  ('obj:press', 'has_part', 'obj:press_slider', NULL, 4, 'kb', 'world:eqp1/150', 'kb'),
  ('obj:press', 'has_part', 'obj:press_tool', NULL, 5, 'kb', 'world:eqp1/150', 'kb'),
  ('obj:press', 'needs', 'obj:press_stroke', NULL, 1, 'kb', 'world:eqp1/150', 'kb'),
  ('obj:press', 'needs', 'obj:press_force', NULL, 2, 'kb', 'world:eqp1/150', 'kb'),
  ('obj:press', 'needs', 'obj:press_cycle', NULL, 3, 'kb', 'world:eqp1/150', 'kb'),
  ('obj:press', 'needs', 'obj:press_guard', NULL, 4, 'kb', 'world:eqp1/150', 'kb'),
  ('obj:press', 'needs', 'obj:press_emergency_stop', NULL, 5, 'kb', 'world:eqp1/150', 'kb'),
  ('obj:press_slider', 'part_of', 'obj:press', NULL, 1, 'kb', 'world:eqp1/150', 'kb'),
  ('obj:press_tool', 'part_of', 'obj:press', NULL, 1, 'kb', 'world:eqp1/150', 'kb'),
  ('obj:press_cycle', 'part_of', 'obj:press', NULL, 1, 'kb', 'world:eqp1/150', 'kb'),
  ('obj:press', 'used_for', 'act:work', NULL, 1, 'kb', 'world:eqp1/150', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:press', 1, 'essential', 'is_a', 'obj:machine', 'пресс — машина с рамой, приводом и рабочим органом, которая обрабатывает материал усилием инструмента', 'world:eqp1/150'),
  ('obj:press_slider', 1, 'essential', 'is_a', 'obj:part', 'ползун пресса — подвижная часть, которая перемещает инструмент к заготовке и обратно', 'world:eqp1/150'),
  ('obj:press_tool', 1, 'essential', 'is_a', 'obj:tool', 'инструмент пресса — оснастка, которая передаёт усилие ползуна заготовке и задаёт форму обработки', 'world:eqp1/150'),
  ('obj:press_stroke', 1, 'essential', 'is_a', 'obj:physical_quantity', 'ход пресса — перемещение ползуна между крайними положениями за один рабочий цикл', 'world:eqp1/150'),
  ('obj:press_force', 1, 'essential', 'is_a', 'obj:physical_quantity', 'усилие пресса — сила, которую рабочий орган передаёт заготовке при обработке', 'world:eqp1/150'),
  ('obj:press_cycle', 1, 'essential', 'is_a', 'obj:process', 'цикл пресса — последовательность движения ползуна от исходного положения к рабочему и обратно', 'world:eqp1/150'),
  ('obj:press_guard', 1, 'essential', 'is_a', 'obj:equipment_safety_requirement', 'ограждение пресса — средство защиты оператора от доступа к опасной зоне инструмента и ползуна', 'world:eqp1/150'),
  ('obj:press_emergency_stop', 1, 'essential', 'is_a', 'obj:equipment_safety_requirement', 'аварийный останов пресса — средство немедленного прекращения опасного движения при угрозе оператору', 'world:eqp1/150'),
  ('obj:press', 2, 'fact', 'fact', '', 'Пресс объединяет станину, раму, привод, ползун и инструмент; усилие и ход задают обработку, а ограждение и аварийный останов защищают оператора.', 'world:eqp1/150');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.equipment', 'obj:press', 'world:eqp1/150'),
  ('dom:technology.equipment', 'obj:press_slider', 'world:eqp1/150'),
  ('dom:technology.equipment', 'obj:press_tool', 'world:eqp1/150'),
  ('dom:technology.equipment', 'obj:press_stroke', 'world:eqp1/150'),
  ('dom:technology.equipment', 'obj:press_force', 'world:eqp1/150'),
  ('dom:technology.equipment', 'obj:press_cycle', 'world:eqp1/150'),
  ('dom:technology.equipment', 'obj:press_guard', 'world:eqp1/150'),
  ('dom:technology.equipment', 'obj:press_emergency_stop', 'world:eqp1/150');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:press', 'stroke', 'ход ползуна пресса', 1, 1, 'мм', 'определяет перемещение инструмента', 'kb', 'world:eqp1/150'),
  ('obj:press', 'force', 'усилие пресса', 1, 1, 'кН', 'определяет силовую возможность обработки', 'kb', 'world:eqp1/150');
