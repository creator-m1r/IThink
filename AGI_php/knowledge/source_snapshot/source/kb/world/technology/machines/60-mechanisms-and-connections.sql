-- Детали машин и механика, задача 1: новые понятия — механизмы, соединения и элементы передачи движения.
-- Метка строк — source = 'world:machines/60'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: учебник «Детали машин», разделы о соединениях и механизмах; Большая российская энциклопедия,
-- статьи «Механизм», «Маховик», «Кривошипно-шатунный механизм».

DELETE FROM rita_concept WHERE source = 'world:machines/60';
DELETE FROM rita_relation WHERE source = 'world:machines/60';
DELETE FROM rita_essence WHERE source = 'world:machines/60';
DELETE FROM rita_domain_member WHERE source = 'world:machines/60';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:mechanism', 'object', 'механизм', '', '', 'm', 'kb', 'world:machines/60', 'kb', NULL),
  ('obj:gear_wheel', 'object', 'колесо', 'зубчатый', '', 'n', 'kb', 'world:machines/60', 'kb', NULL),
  ('obj:gear_pair', 'object', 'пара', 'зубчатый', '', 'f', 'kb', 'world:machines/60', 'kb', NULL),
  ('obj:pin_mech', 'object', 'штифт', '', '', 'm', 'kb', 'world:machines/60', 'kb', NULL),
  ('obj:stud_fastener', 'object', 'шпилька', '', '', 'f', 'kb', 'world:machines/60', 'kb', NULL),
  ('obj:mechanical_joint', 'object', 'соединение', '', 'деталь:gen_pl', 'n', 'kb', 'world:machines/60', 'kb', NULL),
  ('obj:flywheel', 'object', 'маховик', '', '', 'm', 'kb', 'world:machines/60', 'kb', NULL),
  ('obj:cam_mechanism', 'object', 'кулачок', '', '', 'm', 'kb', 'world:machines/60', 'kb', NULL),
  ('obj:crank_mechanism', 'object', 'кривошип', '', '', 'm', 'kb', 'world:machines/60', 'kb', NULL),
  ('obj:connecting_rod', 'object', 'шатун', '', '', 'm', 'kb', 'world:machines/60', 'kb', NULL),
  ('obj:slider_mech', 'object', 'ползун', '', '', 'm', 'kb', 'world:machines/60', 'kb', NULL),
  ('obj:mechanical_stop', 'object', 'упор', 'механический', '', 'm', 'kb', 'world:machines/60', 'kb', NULL),
  ('obj:brake_mech', 'object', 'тормоз', '', '', 'm', 'kb', 'world:machines/60', 'kb', NULL),
  ('obj:machine_frame', 'object', 'станина', '', '', 'f', 'kb', 'world:machines/60', 'kb', NULL),
  ('obj:machine_cover', 'object', 'крышка', '', 'машина:gen_sg', 'f', 'kb', 'world:machines/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:mechanism', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:mechanism', 'used_for', 'act:move', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:mechanism', 'used_for', 'act:work', NULL, 2, 'kb', 'world:machines/60', 'kb'),
  ('obj:gear_wheel', 'is_a', 'obj:wheel', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:gear_wheel', 'has_part', 'obj:gear', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:gear_wheel', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:machines/60', 'kb'),
  ('obj:gear_pair', 'is_a', 'obj:transmission', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:gear_pair', 'has_part', 'obj:gear_wheel', 2, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:gear_pair', 'used_for', 'act:move', NULL, 2, 'kb', 'world:machines/60', 'kb'),
  ('obj:pin_mech', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:pin_mech', 'used_for', 'act:fasten', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:pin_mech', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:machines/60', 'kb'),
  ('obj:stud_fastener', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:stud_fastener', 'used_for', 'act:fasten', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:stud_fastener', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:machines/60', 'kb'),
  ('obj:mechanical_joint', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:mechanical_joint', 'used_for', 'act:fasten', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:flywheel', 'is_a', 'obj:wheel', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:flywheel', 'has_quality', 'obj:mass', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:flywheel', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:machines/60', 'kb'),
  ('obj:cam_mechanism', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:cam_mechanism', 'used_for', 'act:move', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:cam_mechanism', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:machines/60', 'kb'),
  ('obj:crank_mechanism', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:crank_mechanism', 'used_for', 'act:move', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:crank_mechanism', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:machines/60', 'kb'),
  ('obj:connecting_rod', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:connecting_rod', 'used_for', 'act:move', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:connecting_rod', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:machines/60', 'kb'),
  ('obj:slider_mech', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:slider_mech', 'used_for', 'act:move', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:mechanical_stop', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:mechanical_stop', 'used_for', 'act:fasten', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:brake_mech', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:brake_mech', 'used_for', 'act:move', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:brake_mech', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:machines/60', 'kb'),
  ('obj:machine_frame', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:machine_frame', 'has_part', 'obj:bearing_housing', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:machine_frame', 'made_of', 'obj:cast_iron', NULL, 2, 'kb', 'world:machines/60', 'kb'),
  ('obj:machine_cover', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:machine_cover', 'part_of', 'obj:machine', NULL, 1, 'kb', 'world:machines/60', 'kb'),
  ('obj:machine_cover', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:machines/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:mechanism', 1, 'essential', 'is_a', 'obj:device', 'механизм — устройство, которое передаёт или преобразует движение частей машины', 'world:machines/60 — учебник «Детали машин», раздел о механизмах'),
  ('obj:gear_wheel', 1, 'essential', 'is_a', 'obj:wheel', 'зубчатое колесо — колесо с зубьями, которые передают движение зацеплением', 'world:machines/60 — ГОСТ 16530-83 «Передачи зубчатые. Термины и определения»'),
  ('obj:gear_pair', 1, 'essential', 'is_a', 'obj:transmission', 'зубчатая пара — передача из двух зубчатых колёс, зубья которых входят в зацепление', 'world:machines/60 — учебник «Детали машин», раздел о зубчатых передачах'),
  ('obj:pin_mech', 1, 'essential', 'is_a', 'obj:part', 'штифт — деталь в виде стержня, которая фиксирует положение соединяемых частей', 'world:machines/60 — учебник «Детали машин», раздел о соединениях деталей'),
  ('obj:stud_fastener', 1, 'essential', 'is_a', 'obj:part', 'шпилька — крепёжная деталь в виде стержня с резьбой на концах', 'world:machines/60 — учебник «Детали машин», раздел о резьбовых соединениях'),
  ('obj:mechanical_joint', 1, 'essential', 'is_a', 'obj:device', 'соединение деталей — устройство или способ, который связывает детали машины и передаёт между ними нагрузку', 'world:machines/60 — учебник «Детали машин», раздел о соединениях'),
  ('obj:flywheel', 1, 'essential', 'is_a', 'obj:wheel', 'маховик — массивное вращающееся колесо, которое накапливает энергию вращения и сглаживает неравномерность движения', 'world:machines/60 — Большая российская энциклопедия, статья «Маховик»'),
  ('obj:cam_mechanism', 1, 'essential', 'is_a', 'obj:part', 'кулачок — деталь с профилированной поверхностью, которая задаёт движение другой детали', 'world:machines/60 — учебник «Теория механизмов и машин», раздел о кулачковых механизмах'),
  ('obj:crank_mechanism', 1, 'essential', 'is_a', 'obj:part', 'кривошип — звено механизма, которое вращается вокруг неподвижной оси и преобразует движение', 'world:machines/60 — Большая российская энциклопедия, статья «Кривошипно-шатунный механизм»'),
  ('obj:connecting_rod', 1, 'essential', 'is_a', 'obj:part', 'шатун — звено механизма, которое передаёт движение между кривошипом и ползуном', 'world:machines/60 — Большая российская энциклопедия, статья «Кривошипно-шатунный механизм»'),
  ('obj:slider_mech', 1, 'essential', 'is_a', 'obj:part', 'ползун — звено механизма, которое движется возвратно-поступательно по направляющей', 'world:machines/60 — учебник «Теория механизмов и машин», раздел о механизмах'),
  ('obj:mechanical_stop', 1, 'essential', 'is_a', 'obj:part', 'механический упор — деталь, которая ограничивает перемещение другой детали заданным положением', 'world:machines/60 — учебник «Детали машин», раздел о соединениях и ограничителях'),
  ('obj:brake_mech', 1, 'essential', 'is_a', 'obj:device', 'тормоз — устройство, которое уменьшает скорость движения или останавливает машину', 'world:machines/60 — Большая российская энциклопедия, статья «Тормоз»'),
  ('obj:machine_frame', 1, 'essential', 'is_a', 'obj:part', 'станина — неподвижная опорная деталь машины, на которой закрепляют узлы и механизмы', 'world:machines/60 — учебник «Детали машин», раздел о корпусных деталях'),
  ('obj:machine_cover', 1, 'essential', 'is_a', 'obj:part', 'крышка машины — съёмная деталь, которая закрывает корпус или его отверстие и защищает внутренние части', 'world:machines/60 — учебник «Детали машин», раздел о корпусных деталях');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.machines', 'obj:mechanism', 'world:machines/60'),
  ('dom:technology.machines', 'obj:gear_wheel', 'world:machines/60'),
  ('dom:technology.machines', 'obj:gear_pair', 'world:machines/60'),
  ('dom:technology.machines', 'obj:pin_mech', 'world:machines/60'),
  ('dom:technology.machines', 'obj:stud_fastener', 'world:machines/60'),
  ('dom:technology.machines', 'obj:mechanical_joint', 'world:machines/60'),
  ('dom:technology.machines', 'obj:flywheel', 'world:machines/60'),
  ('dom:technology.machines', 'obj:cam_mechanism', 'world:machines/60'),
  ('dom:technology.machines', 'obj:crank_mechanism', 'world:machines/60'),
  ('dom:technology.machines', 'obj:connecting_rod', 'world:machines/60'),
  ('dom:technology.machines', 'obj:slider_mech', 'world:machines/60'),
  ('dom:technology.machines', 'obj:mechanical_stop', 'world:machines/60'),
  ('dom:technology.machines', 'obj:brake_mech', 'world:machines/60'),
  ('dom:technology.machines', 'obj:machine_frame', 'world:machines/60'),
  ('dom:technology.machines', 'obj:machine_cover', 'world:machines/60');
