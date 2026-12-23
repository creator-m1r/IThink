-- Детали машин и механика, раунд 19, задача 2: новые виды передач, узлы и детали.
-- Метка строк — source = 'world:machines/120'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: учебник «Детали машин»; учебник «Теория механизмов и машин»;
-- ГОСТ 16530-83 «Передачи зубчатые. Термины и определения»; Большая российская энциклопедия,
-- статьи «Червячная передача», «Уплотнение», «Подшипник».

DELETE FROM rita_concept WHERE source = 'world:machines/120';
DELETE FROM rita_relation WHERE source = 'world:machines/120';
DELETE FROM rita_essence WHERE source = 'world:machines/120';
DELETE FROM rita_domain_member WHERE source = 'world:machines/120';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:worm_transmission', 'object', 'передача', 'червячный', '', 'f', 'kb', 'world:machines/120', 'kb', NULL),
  ('obj:worm_wheel', 'object', 'колесо', 'червячный', '', 'n', 'kb', 'world:machines/120', 'kb', NULL),
  ('obj:bevel_gear', 'object', 'колесо', 'конический', '', 'n', 'kb', 'world:machines/120', 'kb', NULL),
  ('obj:helical_gear', 'object', 'колесо', 'косозубый', '', 'n', 'kb', 'world:machines/120', 'kb', NULL),
  ('obj:spur_gear', 'object', 'колесо', 'прямозубый', '', 'n', 'kb', 'world:machines/120', 'kb', NULL),
  ('obj:chain_link', 'object', 'звено', 'цепной', '', 'n', 'kb', 'world:machines/120', 'kb', NULL),
  ('obj:roller_chain', 'object', 'цепь', 'роликовый', '', 'f', 'kb', 'world:machines/120', 'kb', NULL),
  ('obj:disc_clutch', 'object', 'муфта', 'дисковый', '', 'f', 'kb', 'world:machines/120', 'kb', NULL),
  ('obj:band_brake', 'object', 'тормоз', 'ленточный', '', 'm', 'kb', 'world:machines/120', 'kb', NULL),
  ('obj:shoe_brake', 'object', 'тормоз', 'колодочный', '', 'm', 'kb', 'world:machines/120', 'kb', NULL),
  ('obj:oil_seal', 'object', 'уплотнение', 'масляный', '', 'n', 'kb', 'world:machines/120', 'kb', NULL),
  ('obj:mechanical_seal', 'object', 'уплотнение', 'торцевой', '', 'n', 'kb', 'world:machines/120', 'kb', NULL),
  ('obj:sliding_surface', 'object', 'поверхность', 'скользящий', '', 'f', 'kb', 'world:machines/120', 'kb', NULL),
  ('obj:linear_bearing', 'object', 'подшипник', 'линейный', '', 'm', 'kb', 'world:machines/120', 'kb', NULL),
  ('obj:thrust_washer', 'object', 'шайба', 'упорный', '', 'f', 'kb', 'world:machines/120', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:worm_transmission', 'is_a', 'obj:transmission', NULL, 1, 'kb', 'world:machines/120', 'kb'),
  ('obj:worm_transmission', 'has_part', 'obj:worm_wheel', 1, 1, 'kb', 'world:machines/120', 'kb'),
  ('obj:worm_transmission', 'used_for', 'act:move', NULL, 2, 'kb', 'world:machines/120', 'kb'),
  ('obj:worm_wheel', 'is_a', 'obj:gear_wheel', NULL, 1, 'kb', 'world:machines/120', 'kb'),
  ('obj:worm_wheel', 'part_of', 'obj:worm_transmission', NULL, 2, 'kb', 'world:machines/120', 'kb'),
  ('obj:worm_wheel', 'used_for', 'act:move', NULL, 3, 'kb', 'world:machines/120', 'kb'),
  ('obj:bevel_gear', 'is_a', 'obj:gear_wheel', NULL, 1, 'kb', 'world:machines/120', 'kb'),
  ('obj:bevel_gear', 'used_for', 'act:move', NULL, 2, 'kb', 'world:machines/120', 'kb'),
  ('obj:helical_gear', 'is_a', 'obj:gear_wheel', NULL, 1, 'kb', 'world:machines/120', 'kb'),
  ('obj:helical_gear', 'used_for', 'act:move', NULL, 2, 'kb', 'world:machines/120', 'kb'),
  ('obj:spur_gear', 'is_a', 'obj:gear_wheel', NULL, 1, 'kb', 'world:machines/120', 'kb'),
  ('obj:spur_gear', 'used_for', 'act:move', NULL, 2, 'kb', 'world:machines/120', 'kb'),
  ('obj:roller_chain', 'is_a', 'obj:chain_drive', NULL, 1, 'kb', 'world:machines/120', 'kb'),
  ('obj:roller_chain', 'has_part', 'obj:chain_link', NULL, 1, 'kb', 'world:machines/120', 'kb'),
  ('obj:roller_chain', 'used_for', 'act:move', NULL, 2, 'kb', 'world:machines/120', 'kb'),
  ('obj:chain_link', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/120', 'kb'),
  ('obj:chain_link', 'part_of', 'obj:roller_chain', NULL, 2, 'kb', 'world:machines/120', 'kb'),
  ('obj:disc_clutch', 'is_a', 'obj:clutch_mech', NULL, 1, 'kb', 'world:machines/120', 'kb'),
  ('obj:disc_clutch', 'used_for', 'act:move', NULL, 2, 'kb', 'world:machines/120', 'kb'),
  ('obj:band_brake', 'is_a', 'obj:brake_mech', NULL, 1, 'kb', 'world:machines/120', 'kb'),
  ('obj:band_brake', 'used_for', 'act:work', NULL, 2, 'kb', 'world:machines/120', 'kb'),
  ('obj:shoe_brake', 'is_a', 'obj:brake_mech', NULL, 1, 'kb', 'world:machines/120', 'kb'),
  ('obj:shoe_brake', 'used_for', 'act:work', NULL, 2, 'kb', 'world:machines/120', 'kb'),
  ('obj:oil_seal', 'is_a', 'obj:seal_device', NULL, 1, 'kb', 'world:machines/120', 'kb'),
  ('obj:oil_seal', 'used_for', 'act:work', NULL, 2, 'kb', 'world:machines/120', 'kb'),
  ('obj:mechanical_seal', 'is_a', 'obj:seal_device', NULL, 1, 'kb', 'world:machines/120', 'kb'),
  ('obj:mechanical_seal', 'used_for', 'act:work', NULL, 2, 'kb', 'world:machines/120', 'kb'),
  ('obj:sliding_surface', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/120', 'kb'),
  ('obj:sliding_surface', 'used_for', 'act:move', NULL, 2, 'kb', 'world:machines/120', 'kb'),
  ('obj:linear_bearing', 'is_a', 'obj:bearing', NULL, 1, 'kb', 'world:machines/120', 'kb'),
  ('obj:linear_bearing', 'used_for', 'act:move', NULL, 2, 'kb', 'world:machines/120', 'kb'),
  ('obj:thrust_washer', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/120', 'kb'),
  ('obj:thrust_washer', 'part_of', 'obj:shaft', NULL, 2, 'kb', 'world:machines/120', 'kb'),
  ('obj:thrust_washer', 'used_for', 'act:move', NULL, 3, 'kb', 'world:machines/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:worm_transmission', 1, 'essential', 'is_a', 'obj:transmission', 'червячная передача — передача, в которой червяк зацепляется с червячным колесом и передаёт вращение между перекрещивающимися валами', 'world:machines/120 — учебник «Детали машин», раздел о червячных передачах'),
  ('obj:worm_transmission', 2, 'fact', 'fact', '', 'Червячная передача может дать большое передаточное отношение в одной ступени.', 'world:machines/120 — учебник «Детали машин», раздел о червячных передачах'),
  ('obj:worm_wheel', 1, 'essential', 'is_a', 'obj:gear_wheel', 'червячное колесо — зубчатое колесо, которое зацепляется с червяком в червячной передаче', 'world:machines/120 — Большая российская энциклопедия, статья «Червячная передача»'),
  ('obj:bevel_gear', 1, 'essential', 'is_a', 'obj:gear_wheel', 'коническое колесо — зубчатое колесо с конической рабочей поверхностью для передачи движения между пересекающимися валами', 'world:machines/120 — ГОСТ 16530-83 «Передачи зубчатые. Термины и определения»'),
  ('obj:helical_gear', 1, 'essential', 'is_a', 'obj:gear_wheel', 'косозубое колесо — зубчатое колесо с зубьями, наклонёнными к образующей поверхности', 'world:machines/120 — учебник «Детали машин», раздел о цилиндрических передачах'),
  ('obj:spur_gear', 1, 'essential', 'is_a', 'obj:gear_wheel', 'прямозубое колесо — цилиндрическое зубчатое колесо с зубьями, параллельными его оси', 'world:machines/120 — ГОСТ 16530-83 «Передачи зубчатые. Термины и определения»'),
  ('obj:chain_link', 1, 'essential', 'is_a', 'obj:part', 'цепное звено — соединённая часть цепи, которая передаёт тяговое усилие соседнему звену', 'world:machines/120 — ISO 606 «Roller chains»'),
  ('obj:roller_chain', 1, 'essential', 'is_a', 'obj:chain_drive', 'роликовая цепь — цепь с пластинами, валиками, втулками и свободно вращающимися роликами', 'world:machines/120 — ISO 606 «Roller chains»'),
  ('obj:disc_clutch', 1, 'essential', 'is_a', 'obj:clutch_mech', 'дисковая муфта — сцепная муфта, которая передаёт момент через прижатые друг к другу диски', 'world:machines/120 — учебник «Детали машин», раздел о фрикционных муфтах'),
  ('obj:band_brake', 1, 'essential', 'is_a', 'obj:brake_mech', 'ленточный тормоз — тормоз, в котором гибкая лента прижимается к поверхности барабана', 'world:machines/120 — Большая российская энциклопедия, статья «Тормоз»'),
  ('obj:shoe_brake', 1, 'essential', 'is_a', 'obj:brake_mech', 'колодочный тормоз — тормоз, в котором колодка прижимается к барабану или диску', 'world:machines/120 — учебник «Детали машин», раздел о тормозах'),
  ('obj:oil_seal', 1, 'essential', 'is_a', 'obj:seal_device', 'масляное уплотнение — уплотнение, которое удерживает смазку внутри узла и не допускает загрязнения извне', 'world:machines/120 — учебник «Детали машин», раздел об уплотнениях'),
  ('obj:mechanical_seal', 1, 'essential', 'is_a', 'obj:seal_device', 'торцевое уплотнение — уплотнение, в котором герметичность создаётся прижатыми торцевыми поверхностями колец', 'world:machines/120 — Большая российская энциклопедия, статья «Уплотнение»'),
  ('obj:sliding_surface', 1, 'essential', 'is_a', 'obj:part', 'скользящая поверхность — поверхность направляющей, по которой деталь перемещается с заданной траекторией', 'world:machines/120 — учебник «Детали машин», раздел о направляющих'),
  ('obj:linear_bearing', 1, 'essential', 'is_a', 'obj:bearing', 'линейный подшипник — подшипник, который обеспечивает прямолинейное перемещение детали с малым сопротивлением', 'world:machines/120 — учебник «Детали машин», раздел о направляющих'),
  ('obj:thrust_washer', 1, 'essential', 'is_a', 'obj:part', 'упорная шайба — кольцевая деталь, которая воспринимает осевое усилие и уменьшает износ опорной поверхности', 'world:machines/120 — учебник «Детали машин», раздел о деталях скольжения');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.machines', 'obj:worm_transmission', 'world:machines/120'),
  ('dom:technology.machines', 'obj:worm_wheel', 'world:machines/120'),
  ('dom:technology.machines', 'obj:bevel_gear', 'world:machines/120'),
  ('dom:technology.machines', 'obj:helical_gear', 'world:machines/120'),
  ('dom:technology.machines', 'obj:spur_gear', 'world:machines/120'),
  ('dom:technology.machines', 'obj:chain_link', 'world:machines/120'),
  ('dom:technology.machines', 'obj:roller_chain', 'world:machines/120'),
  ('dom:technology.machines', 'obj:disc_clutch', 'world:machines/120'),
  ('dom:technology.machines', 'obj:band_brake', 'world:machines/120'),
  ('dom:technology.machines', 'obj:shoe_brake', 'world:machines/120'),
  ('dom:technology.machines', 'obj:oil_seal', 'world:machines/120'),
  ('dom:technology.machines', 'obj:mechanical_seal', 'world:machines/120'),
  ('dom:technology.machines', 'obj:sliding_surface', 'world:machines/120'),
  ('dom:technology.machines', 'obj:linear_bearing', 'world:machines/120'),
  ('dom:technology.machines', 'obj:thrust_washer', 'world:machines/120');
