-- Детали машин и механика, раунд 22, задача 1: новые понятия деталей и узлов.
-- Метка строк — source = 'world:machines/160'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: учебник «Детали машин»; учебник «Теория механизмов и машин»;
-- ГОСТ 16530-83 «Передачи зубчатые. Термины и определения»; Большая российская энциклопедия,
-- статьи «Ступица», «Кулачковый механизм», «Гаситель колебаний».

DELETE FROM rita_concept WHERE source = 'world:machines/160';
DELETE FROM rita_relation WHERE source = 'world:machines/160';
DELETE FROM rita_essence WHERE source = 'world:machines/160';
DELETE FROM rita_domain_member WHERE source = 'world:machines/160';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:hub', 'object', 'ступица', '', '', 'f', 'kb', 'world:machines/160', 'kb', NULL),
  ('obj:gear_tooth', 'object', 'зуб', 'зубчатый', '', 'm', 'kb', 'world:machines/160', 'kb', NULL),
  ('obj:planet_gear', 'object', 'сателлит', 'планетарный', '', 'm', 'kb', 'world:machines/160', 'kb', NULL),
  ('obj:cam_follower', 'object', 'толкатель', 'кулачковый', '', 'm', 'kb', 'world:machines/160', 'kb', NULL),
  ('obj:guide_carriage', 'object', 'каретка', 'станочный', '', 'f', 'kb', 'world:machines/160', 'kb', NULL),
  ('obj:threaded_rod', 'object', 'стержень', 'резьбовой', '', 'm', 'kb', 'world:machines/160', 'kb', NULL),
  ('obj:shaft_collar', 'object', 'кольцо', 'установочный', '', 'n', 'kb', 'world:machines/160', 'kb', NULL),
  ('obj:spacer_ring', 'object', 'кольцо', 'распорный', '', 'n', 'kb', 'world:machines/160', 'kb', NULL),
  ('obj:machine_guard', 'object', 'ограждение', 'защитный', 'машина:gen_sg', 'n', 'kb', 'world:machines/160', 'kb', NULL),
  ('obj:vibration_damper', 'object', 'гаситель', '', 'вибрация:gen_sg', 'm', 'kb', 'world:machines/160', 'kb', NULL),
  ('obj:centrifugal_weight', 'object', 'груз', 'центробежный', '', 'm', 'kb', 'world:machines/160', 'kb', NULL),
  ('obj:eccentric_bushing', 'object', 'втулка', 'эксцентрический', '', 'f', 'kb', 'world:machines/160', 'kb', NULL),
  ('obj:flexible_element', 'object', 'элемент', 'упругий', '', 'm', 'kb', 'world:machines/160', 'kb', NULL),
  ('obj:bearing_seat', 'object', 'место', 'посадочный', '', 'n', 'kb', 'world:machines/160', 'kb', NULL),
  ('obj:keyway', 'object', 'паз', 'шпоночный', '', 'm', 'kb', 'world:machines/160', 'kb', NULL),
  ('obj:disc_spring', 'object', 'пружина', 'тарельчатый', '', 'f', 'kb', 'world:machines/160', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hub', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/160', 'kb'),
  ('obj:hub', 'has_part', 'obj:keyway', 1, 2, 'kb', 'world:machines/160', 'kb'),
  ('obj:hub', 'used_for', 'act:move', NULL, 3, 'kb', 'world:machines/160', 'kb'),
  ('obj:gear_tooth', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/160', 'kb'),
  ('obj:gear_tooth', 'part_of', 'obj:gear_wheel', NULL, 2, 'kb', 'world:machines/160', 'kb'),
  ('obj:planet_gear', 'is_a', 'obj:gear_wheel', NULL, 1, 'kb', 'world:machines/160', 'kb'),
  ('obj:planet_gear', 'part_of', 'obj:planetary_transmission', NULL, 2, 'kb', 'world:machines/160', 'kb'),
  ('obj:cam_follower', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/160', 'kb'),
  ('obj:cam_follower', 'part_of', 'obj:cam_mechanism', NULL, 2, 'kb', 'world:machines/160', 'kb'),
  ('obj:guide_carriage', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/160', 'kb'),
  ('obj:guide_carriage', 'used_for', 'act:move', NULL, 2, 'kb', 'world:machines/160', 'kb'),
  ('obj:threaded_rod', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/160', 'kb'),
  ('obj:threaded_rod', 'used_for', 'act:fasten', NULL, 2, 'kb', 'world:machines/160', 'kb'),
  ('obj:shaft_collar', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/160', 'kb'),
  ('obj:shaft_collar', 'part_of', 'obj:shaft', NULL, 2, 'kb', 'world:machines/160', 'kb'),
  ('obj:spacer_ring', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/160', 'kb'),
  ('obj:spacer_ring', 'part_of', 'obj:shaft', NULL, 2, 'kb', 'world:machines/160', 'kb'),
  ('obj:machine_guard', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/160', 'kb'),
  ('obj:machine_guard', 'part_of', 'obj:machine', NULL, 2, 'kb', 'world:machines/160', 'kb'),
  ('obj:vibration_damper', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:machines/160', 'kb'),
  ('obj:vibration_damper', 'used_for', 'act:work', NULL, 2, 'kb', 'world:machines/160', 'kb'),
  ('obj:centrifugal_weight', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/160', 'kb'),
  ('obj:centrifugal_weight', 'part_of', 'obj:centrifugal_governor', NULL, 2, 'kb', 'world:machines/160', 'kb'),
  ('obj:eccentric_bushing', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/160', 'kb'),
  ('obj:eccentric_bushing', 'part_of', 'obj:mechanism', NULL, 2, 'kb', 'world:machines/160', 'kb'),
  ('obj:flexible_element', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/160', 'kb'),
  ('obj:flexible_element', 'part_of', 'obj:coupling', NULL, 2, 'kb', 'world:machines/160', 'kb'),
  ('obj:bearing_seat', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/160', 'kb'),
  ('obj:bearing_seat', 'part_of', 'obj:machine_frame', NULL, 2, 'kb', 'world:machines/160', 'kb'),
  ('obj:keyway', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/160', 'kb'),
  ('obj:keyway', 'used_for', 'act:fasten', NULL, 2, 'kb', 'world:machines/160', 'kb'),
  ('obj:disc_spring', 'is_a', 'obj:spring_mech', NULL, 1, 'kb', 'world:machines/160', 'kb'),
  ('obj:disc_spring', 'used_for', 'act:work', NULL, 2, 'kb', 'world:machines/160', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hub', 1, 'essential', 'is_a', 'obj:part', 'ступица — деталь в виде центральной части колеса или другого вращающегося элемента, в которой закрепляют вал или ось', 'world:machines/160 — учебник «Детали машин», раздел о соединении вала со ступицей'),
  ('obj:gear_tooth', 1, 'essential', 'is_a', 'obj:part', 'зубчатый зуб — выступ зубчатого колеса, который входит в зацепление с зубом другого колеса', 'world:machines/160 — ГОСТ 16530-83 «Передачи зубчатые. Термины и определения»'),
  ('obj:planet_gear', 1, 'essential', 'is_a', 'obj:gear_wheel', 'планетарный сателлит — зубчатое колесо планетарной передачи, которое вращается вокруг центрального колеса и вокруг собственной оси', 'world:machines/160 — учебник «Детали машин», раздел о планетарных передачах'),
  ('obj:cam_follower', 1, 'essential', 'is_a', 'obj:part', 'кулачковый толкатель — деталь кулачкового механизма, которая воспринимает профиль кулачка и передаёт заданное движение', 'world:machines/160 — учебник «Теория механизмов и машин», раздел о кулачковых механизмах'),
  ('obj:guide_carriage', 1, 'essential', 'is_a', 'obj:part', 'станочная каретка — подвижная деталь станка, которая перемещается по направляющим и несёт рабочий инструмент или заготовку', 'world:machines/160 — учебник «Детали машин», раздел о направляющих станков'),
  ('obj:threaded_rod', 1, 'essential', 'is_a', 'obj:part', 'резьбовой стержень — стержневая деталь с наружной резьбой для передачи осевого усилия или крепления частей', 'world:machines/160 — учебник «Детали машин», раздел о резьбовых деталях'),
  ('obj:shaft_collar', 1, 'essential', 'is_a', 'obj:part', 'установочное кольцо — кольцевая деталь или выступ на валу, который задаёт осевое положение другой детали', 'world:machines/160 — учебник «Детали машин», раздел о деталях валов'),
  ('obj:spacer_ring', 1, 'essential', 'is_a', 'obj:part', 'распорное кольцо — кольцевая деталь, которая задаёт расстояние между соседними деталями узла', 'world:machines/160 — учебник «Детали машин», раздел о сборке валов'),
  ('obj:machine_guard', 1, 'essential', 'is_a', 'obj:part', 'защитное ограждение машины — деталь или конструкция, которая закрывает опасную зону и не допускает случайного контакта с движущимися частями', 'world:machines/160 — учебник по охране труда при эксплуатации машин'),
  ('obj:vibration_damper', 1, 'essential', 'is_a', 'obj:device', 'гаситель вибрации — устройство, которое уменьшает амплитуду механических колебаний за счёт рассеяния их энергии', 'world:machines/160 — Большая российская энциклопедия, статья «Гаситель колебаний»'),
  ('obj:centrifugal_weight', 1, 'essential', 'is_a', 'obj:part', 'центробежный груз — подвижная деталь регулятора, перемещение которой зависит от частоты вращения', 'world:machines/160 — учебник «Теория механизмов и машин», раздел о центробежных регуляторах'),
  ('obj:eccentric_bushing', 1, 'essential', 'is_a', 'obj:part', 'эксцентрическая втулка — втулка, у которой наружная и внутренняя цилиндрические поверхности имеют непараллельные оси', 'world:machines/160 — учебник «Детали машин», раздел о регулировочных деталях'),
  ('obj:flexible_element', 1, 'essential', 'is_a', 'obj:part', 'упругий элемент — деталь, которая деформируется под нагрузкой и возвращает накопленную энергию при её снятии', 'world:machines/160 — учебник «Детали машин», раздел об упругих элементах'),
  ('obj:bearing_seat', 1, 'essential', 'is_a', 'obj:part', 'посадочное место подшипника — обработанная поверхность детали, на которую устанавливают кольцо подшипника с заданной посадкой', 'world:machines/160 — учебник «Детали машин», раздел о соединениях подшипников с валами и корпусами'),
  ('obj:keyway', 1, 'essential', 'is_a', 'obj:part', 'шпоночный паз — продольная выемка в валу или ступице, в которую устанавливают шпонку', 'world:machines/160 — ГОСТ 23360-78 «Основные нормы взаимозаменяемости. Соединения шпоночные»'),
  ('obj:disc_spring', 1, 'essential', 'is_a', 'obj:spring_mech', 'тарельчатая пружина — упругая коническая шайба, которая воспринимает осевую нагрузку и возвращается после деформации', 'world:machines/160 — Большая российская энциклопедия, статья «Пружина»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.machines', 'obj:hub', 'world:machines/160'),
  ('dom:technology.machines', 'obj:gear_tooth', 'world:machines/160'),
  ('dom:technology.machines', 'obj:planet_gear', 'world:machines/160'),
  ('dom:technology.machines', 'obj:cam_follower', 'world:machines/160'),
  ('dom:technology.machines', 'obj:guide_carriage', 'world:machines/160'),
  ('dom:technology.machines', 'obj:threaded_rod', 'world:machines/160'),
  ('dom:technology.machines', 'obj:shaft_collar', 'world:machines/160'),
  ('dom:technology.machines', 'obj:spacer_ring', 'world:machines/160'),
  ('dom:technology.machines', 'obj:machine_guard', 'world:machines/160'),
  ('dom:technology.machines', 'obj:vibration_damper', 'world:machines/160'),
  ('dom:technology.machines', 'obj:centrifugal_weight', 'world:machines/160'),
  ('dom:technology.machines', 'obj:eccentric_bushing', 'world:machines/160'),
  ('dom:technology.machines', 'obj:flexible_element', 'world:machines/160'),
  ('dom:technology.machines', 'obj:bearing_seat', 'world:machines/160'),
  ('dom:technology.machines', 'obj:keyway', 'world:machines/160'),
  ('dom:technology.machines', 'obj:disc_spring', 'world:machines/160');
