-- Шнековый питатель: состав машины, потоки материала и связь с расчётом шнекового конвейера.
-- Метка строк — source = 'world:eqp1/50'. Источники: ГОСТ 2037-93,
-- ГОСТ 12.2.003-91, Спиваковский, «Транспортирующие машины», CEMA 350-2019.

DELETE FROM rita_concept WHERE source = 'world:eqp1/50';
DELETE FROM rita_relation WHERE source = 'world:eqp1/50';
DELETE FROM rita_essence WHERE source = 'world:eqp1/50';
DELETE FROM rita_domain_member WHERE source = 'world:eqp1/50';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:screw_conveyor', 'object', 'конвейер', 'шнековый', '', 'm', 'kb', 'world:eqp1/50', 'kb', NULL),
  ('obj:screw_feeder', 'object', 'питатель', 'шнековый', '', 'm', 'kb', 'world:eqp1/50', 'kb', NULL),
  ('obj:screw_feeder_screw', 'object', 'шнек', 'питательный', '', 'm', 'kb', 'world:eqp1/50', 'kb', NULL),
  ('obj:screw_feeder_bearing_support', 'object', 'опора', 'подшипниковый питательный', '', 'f', 'kb', 'world:eqp1/50', 'kb', NULL),
  ('obj:screw_feeder_drive', 'object', 'привод', 'шнековый питательный', '', 'm', 'kb', 'world:eqp1/50', 'kb', NULL),
  ('obj:screw_feeder_housing', 'object', 'корпус', 'шнековый питательный', '', 'm', 'kb', 'world:eqp1/50', 'kb', NULL),
  ('obj:screw_feeder_loading', 'object', 'загрузка', 'шнековый питательный', '', 'f', 'kb', 'world:eqp1/50', 'kb', NULL),
  ('obj:screw_feeder_unloading', 'object', 'выгрузка', 'шнековый питательный', '', 'f', 'kb', 'world:eqp1/50', 'kb', NULL),
  ('obj:screw_feeder_guard', 'object', 'ограждение', 'шнековый питательный', '', 'n', 'kb', 'world:eqp1/50', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:screw_conveyor', 'is_a', 'obj:conveyor', NULL, 1, 'kb', 'world:eqp1/50', 'kb'),
  ('obj:screw_feeder', 'is_a', 'obj:screw_conveyor', NULL, 1, 'kb', 'world:eqp1/50', 'kb'),
  ('obj:screw_feeder_screw', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/50', 'kb'),
  ('obj:screw_feeder_bearing_support', 'is_a', 'obj:support', NULL, 1, 'kb', 'world:eqp1/50', 'kb'),
  ('obj:screw_feeder_drive', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:eqp1/50', 'kb'),
  ('obj:screw_feeder_housing', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/50', 'kb'),
  ('obj:screw_feeder_loading', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:eqp1/50', 'kb'),
  ('obj:screw_feeder_unloading', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:eqp1/50', 'kb'),
  ('obj:screw_feeder_guard', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:eqp1/50', 'kb'),
  ('obj:screw_feeder', 'has_part', 'obj:hopper', 1, 1, 'kb', 'world:eqp1/50', 'kb'),
  ('obj:screw_feeder', 'has_part', 'obj:screw_feeder_screw', 1, 2, 'kb', 'world:eqp1/50', 'kb'),
  ('obj:screw_feeder', 'has_part', 'obj:shaft', 1, 3, 'kb', 'world:eqp1/50', 'kb'),
  ('obj:screw_feeder', 'has_part', 'obj:screw_feeder_bearing_support', NULL, 4, 'kb', 'world:eqp1/50', 'kb'),
  ('obj:screw_feeder', 'has_part', 'obj:screw_feeder_drive', 1, 5, 'kb', 'world:eqp1/50', 'kb'),
  ('obj:screw_feeder', 'has_part', 'obj:screw_feeder_housing', 1, 6, 'kb', 'world:eqp1/50', 'kb'),
  ('obj:screw_feeder', 'has_part', 'obj:screw_feeder_guard', NULL, 7, 'kb', 'world:eqp1/50', 'kb'),
  ('obj:screw_feeder', 'used_for', 'act:move', NULL, 1, 'kb', 'world:eqp1/50', 'kb'),
  ('obj:screw_feeder', 'used_for', 'act:process', NULL, 2, 'kb', 'world:eqp1/50', 'kb'),
  ('obj:screw_feeder_screw', 'part_of', 'obj:screw_feeder', NULL, 1, 'kb', 'world:eqp1/50', 'kb'),
  ('obj:screw_feeder_loading', 'part_of', 'obj:screw_feeder', NULL, 1, 'kb', 'world:eqp1/50', 'kb'),
  ('obj:screw_feeder_unloading', 'part_of', 'obj:screw_feeder', NULL, 1, 'kb', 'world:eqp1/50', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:screw_conveyor', 1, 'essential', 'is_a', 'obj:conveyor', 'шнековый конвейер — конвейер с вращающимся винтовым рабочим органом для перемещения сыпучего материала', 'world:eqp1/50 — Спиваковский, «Транспортирующие машины»'),
  ('obj:screw_feeder', 1, 'essential', 'is_a', 'obj:screw_conveyor', 'шнековый питатель — машина для непрерывной или регулируемой подачи сыпучего материала вращающимся шнеком', 'world:eqp1/50 — Спиваковский, «Транспортирующие машины»'),
  ('obj:screw_feeder_screw', 1, 'essential', 'is_a', 'obj:part', 'питательный шнек — вращающийся рабочий орган, который перемещает материал вдоль корпуса питателя', 'world:eqp1/50 — ГОСТ 2037-93'),
  ('obj:screw_feeder_bearing_support', 1, 'essential', 'is_a', 'obj:support', 'подшипниковая питательная опора — опора, которая размещает подшипник и поддерживает вал шнека', 'world:eqp1/50 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:screw_feeder_drive', 1, 'essential', 'is_a', 'obj:device', 'шнековый питательный привод — устройство, которое передаёт вращение валу шнека с требуемой частотой и моментом', 'world:eqp1/50 — CEMA 350-2019'),
  ('obj:screw_feeder_housing', 1, 'essential', 'is_a', 'obj:part', 'шнековый питательный корпус — часть машины, которая направляет поток материала и размещает вращающийся шнек', 'world:eqp1/50 — Спиваковский, «Транспортирующие машины»'),
  ('obj:screw_feeder_loading', 1, 'essential', 'is_a', 'obj:process', 'шнековая питательная загрузка — поступление сыпучего материала из бункера в рабочее пространство шнека', 'world:eqp1/50 — Спиваковский, «Транспортирующие машины»'),
  ('obj:screw_feeder_unloading', 1, 'essential', 'is_a', 'obj:process', 'шнековая питательная выгрузка — выход перемещённого материала из корпуса в приёмное устройство', 'world:eqp1/50 — Спиваковский, «Транспортирующие машины»'),
  ('obj:screw_feeder_guard', 1, 'essential', 'is_a', 'obj:part', 'шнековое питательное ограждение — защитная конструкция, которая закрывает опасную зону вращающегося шнека', 'world:eqp1/50 — ГОСТ 12.2.003-91');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:screw_feeder', 2, 'fact', 'fact', '', 'Шнековый питатель включает бункер, шнек, вал, подшипниковые опоры, привод, корпус и ограждение; его производительность и привод рассчитывают по методике screw_conveyor.', 'world:eqp1/50');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.equipment', 'obj:screw_feeder', 'world:eqp1/50'),
  ('dom:technology.equipment', 'obj:screw_feeder_screw', 'world:eqp1/50'),
  ('dom:technology.equipment', 'obj:screw_feeder_bearing_support', 'world:eqp1/50'),
  ('dom:technology.equipment', 'obj:screw_feeder_drive', 'world:eqp1/50'),
  ('dom:technology.equipment', 'obj:screw_feeder_housing', 'world:eqp1/50'),
  ('dom:technology.equipment', 'obj:screw_feeder_loading', 'world:eqp1/50'),
  ('dom:technology.equipment', 'obj:screw_feeder_unloading', 'world:eqp1/50'),
  ('dom:technology.equipment', 'obj:screw_feeder_guard', 'world:eqp1/50');
