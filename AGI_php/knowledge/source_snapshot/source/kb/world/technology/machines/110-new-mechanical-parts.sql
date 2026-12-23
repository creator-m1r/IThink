-- Детали машин и механика, раунд 19, задача 1: новые понятия узлов и деталей.
-- Метка строк — source = 'world:machines/110'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: учебник «Детали машин»; учебник «Теория механизмов и машин»;
-- Большая российская энциклопедия, статьи «Муфта», «Тормоз», «Пружина», «Шарнир».

DELETE FROM rita_concept WHERE source = 'world:machines/110';
DELETE FROM rita_relation WHERE source = 'world:machines/110';
DELETE FROM rita_essence WHERE source = 'world:machines/110';
DELETE FROM rita_domain_member WHERE source = 'world:machines/110';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:clutch_mech', 'object', 'муфта', 'сцепной', '', 'f', 'kb', 'world:machines/110', 'kb', NULL),
  ('obj:universal_joint', 'object', 'шарнир', 'карданный', '', 'm', 'kb', 'world:machines/110', 'kb', NULL),
  ('obj:constant_velocity_joint', 'object', 'шарнир', 'равноскоростной', '', 'm', 'kb', 'world:machines/110', 'kb', NULL),
  ('obj:brake_disc', 'object', 'диск', 'тормозной', '', 'm', 'kb', 'world:machines/110', 'kb', NULL),
  ('obj:brake_drum', 'object', 'барабан', 'тормозной', '', 'm', 'kb', 'world:machines/110', 'kb', NULL),
  ('obj:torsion_spring', 'object', 'пружина', 'крутильный', '', 'f', 'kb', 'world:machines/110', 'kb', NULL),
  ('obj:compression_spring', 'object', 'пружина', 'сжатый', '', 'f', 'kb', 'world:machines/110', 'kb', NULL),
  ('obj:extension_spring', 'object', 'пружина', 'растяжимый', '', 'f', 'kb', 'world:machines/110', 'kb', NULL),
  ('obj:planet_carrier', 'object', 'держатель', 'планетарный', '', 'm', 'kb', 'world:machines/110', 'kb', NULL),
  ('obj:sun_gear', 'object', 'колесо', 'солнечный', '', 'n', 'kb', 'world:machines/110', 'kb', NULL),
  ('obj:internal_gear', 'object', 'колесо', 'центральный', '', 'n', 'kb', 'world:machines/110', 'kb', NULL),
  ('obj:universal_coupling', 'object', 'муфта', 'шарнирный', '', 'f', 'kb', 'world:machines/110', 'kb', NULL),
  ('obj:balance_weight', 'object', 'груз', 'балансировочный', '', 'm', 'kb', 'world:machines/110', 'kb', NULL),
  ('obj:safety_clutch', 'object', 'муфта', 'предохранительный', '', 'f', 'kb', 'world:machines/110', 'kb', NULL),
  ('obj:centrifugal_clutch', 'object', 'муфта', 'центробежный', '', 'f', 'kb', 'world:machines/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:clutch_mech', 'is_a', 'obj:coupling', NULL, 1, 'kb', 'world:machines/110', 'kb'),
  ('obj:clutch_mech', 'used_for', 'act:move', NULL, 2, 'kb', 'world:machines/110', 'kb'),
  ('obj:universal_joint', 'is_a', 'obj:mechanical_joint', NULL, 1, 'kb', 'world:machines/110', 'kb'),
  ('obj:universal_joint', 'used_for', 'act:move', NULL, 2, 'kb', 'world:machines/110', 'kb'),
  ('obj:constant_velocity_joint', 'is_a', 'obj:mechanical_joint', NULL, 1, 'kb', 'world:machines/110', 'kb'),
  ('obj:constant_velocity_joint', 'used_for', 'act:move', NULL, 2, 'kb', 'world:machines/110', 'kb'),
  ('obj:brake_disc', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/110', 'kb'),
  ('obj:brake_disc', 'part_of', 'obj:brake_mech', NULL, 2, 'kb', 'world:machines/110', 'kb'),
  ('obj:brake_disc', 'made_of', 'obj:steel', NULL, 3, 'kb', 'world:machines/110', 'kb'),
  ('obj:brake_drum', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/110', 'kb'),
  ('obj:brake_drum', 'part_of', 'obj:brake_mech', NULL, 2, 'kb', 'world:machines/110', 'kb'),
  ('obj:brake_drum', 'made_of', 'obj:steel', NULL, 3, 'kb', 'world:machines/110', 'kb'),
  ('obj:torsion_spring', 'is_a', 'obj:spring_mech', NULL, 1, 'kb', 'world:machines/110', 'kb'),
  ('obj:torsion_spring', 'used_for', 'act:move', NULL, 2, 'kb', 'world:machines/110', 'kb'),
  ('obj:compression_spring', 'is_a', 'obj:spring_mech', NULL, 1, 'kb', 'world:machines/110', 'kb'),
  ('obj:compression_spring', 'used_for', 'act:move', NULL, 2, 'kb', 'world:machines/110', 'kb'),
  ('obj:extension_spring', 'is_a', 'obj:spring_mech', NULL, 1, 'kb', 'world:machines/110', 'kb'),
  ('obj:extension_spring', 'used_for', 'act:move', NULL, 2, 'kb', 'world:machines/110', 'kb'),
  ('obj:planet_carrier', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/110', 'kb'),
  ('obj:planet_carrier', 'part_of', 'obj:planetary_transmission', NULL, 2, 'kb', 'world:machines/110', 'kb'),
  ('obj:sun_gear', 'is_a', 'obj:gear_wheel', NULL, 1, 'kb', 'world:machines/110', 'kb'),
  ('obj:sun_gear', 'part_of', 'obj:planetary_transmission', NULL, 2, 'kb', 'world:machines/110', 'kb'),
  ('obj:internal_gear', 'is_a', 'obj:gear_wheel', NULL, 1, 'kb', 'world:machines/110', 'kb'),
  ('obj:internal_gear', 'part_of', 'obj:planetary_transmission', NULL, 2, 'kb', 'world:machines/110', 'kb'),
  ('obj:universal_coupling', 'is_a', 'obj:coupling', NULL, 1, 'kb', 'world:machines/110', 'kb'),
  ('obj:universal_coupling', 'used_for', 'act:move', NULL, 2, 'kb', 'world:machines/110', 'kb'),
  ('obj:balance_weight', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:machines/110', 'kb'),
  ('obj:balance_weight', 'used_for', 'act:move', NULL, 2, 'kb', 'world:machines/110', 'kb'),
  ('obj:safety_clutch', 'is_a', 'obj:clutch_mech', NULL, 1, 'kb', 'world:machines/110', 'kb'),
  ('obj:safety_clutch', 'used_for', 'act:work', NULL, 2, 'kb', 'world:machines/110', 'kb'),
  ('obj:centrifugal_clutch', 'is_a', 'obj:clutch_mech', NULL, 1, 'kb', 'world:machines/110', 'kb'),
  ('obj:centrifugal_clutch', 'used_for', 'act:move', NULL, 2, 'kb', 'world:machines/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:clutch_mech', 1, 'essential', 'is_a', 'obj:coupling', 'сцепная муфта — муфта, которая соединяет или разъединяет валы во время работы машины', 'world:machines/110 — учебник «Детали машин», раздел о муфтах'),
  ('obj:clutch_mech', 2, 'fact', 'fact', '', 'Сцепную муфту применяют, чтобы передавать движение от двигателя к рабочему механизму по требованию.', 'world:machines/110 — учебник «Детали машин», раздел о муфтах'),
  ('obj:universal_joint', 1, 'essential', 'is_a', 'obj:mechanical_joint', 'карданный шарнир — соединение валов, которое передаёт вращение при изменяющемся угле между валами', 'world:machines/110 — Большая российская энциклопедия, статья «Карданная передача»'),
  ('obj:constant_velocity_joint', 1, 'essential', 'is_a', 'obj:mechanical_joint', 'равноскоростный шарнир — соединение валов, передающее вращение без разницы угловых скоростей при угле между валами', 'world:machines/110 — учебник «Детали машин», раздел о шарнирах'),
  ('obj:brake_disc', 1, 'essential', 'is_a', 'obj:part', 'тормозной диск — вращающаяся деталь тормоза, которую зажимают фрикционные накладки для замедления машины', 'world:machines/110 — Большая российская энциклопедия, статья «Дисковый тормоз»'),
  ('obj:brake_disc', 2, 'fact', 'fact', '', 'При торможении тормозной диск превращает часть механической энергии движения в тепло.', 'world:machines/110 — учебник «Детали машин», раздел о тормозах'),
  ('obj:brake_drum', 1, 'essential', 'is_a', 'obj:part', 'тормозной барабан — вращающаяся деталь тормоза, к внутренней поверхности которой прижимаются колодки', 'world:machines/110 — Большая российская энциклопедия, статья «Барабанный тормоз»'),
  ('obj:torsion_spring', 1, 'essential', 'is_a', 'obj:spring_mech', 'крутильная пружина — пружина, которая накапливает энергию при закручивании и создаёт возвращающий момент', 'world:machines/110 — учебник «Детали машин», раздел о пружинах'),
  ('obj:compression_spring', 1, 'essential', 'is_a', 'obj:spring_mech', 'сжатая пружина — пружина, которая работает при уменьшении своей длины и сопротивляется сжатию', 'world:machines/110 — учебник «Детали машин», раздел о пружинах'),
  ('obj:extension_spring', 1, 'essential', 'is_a', 'obj:spring_mech', 'растяжимая пружина — пружина, которая работает при увеличении своей длины и сопротивляется растяжению', 'world:machines/110 — учебник «Детали машин», раздел о пружинах'),
  ('obj:planet_carrier', 1, 'essential', 'is_a', 'obj:part', 'планетарный держатель — звено планетарной передачи, которое несёт оси сателлитов и вращается вокруг центральной оси', 'world:machines/110 — учебник «Детали машин», раздел о планетарных передачах'),
  ('obj:sun_gear', 1, 'essential', 'is_a', 'obj:gear_wheel', 'солнечное колесо — центральное зубчатое колесо планетарной передачи, зацепленное с сателлитами', 'world:machines/110 — учебник «Детали машин», раздел о планетарных передачах'),
  ('obj:internal_gear', 1, 'essential', 'is_a', 'obj:gear_wheel', 'центральное колесо — внутреннее зубчатое колесо планетарной передачи, с которым зацепляются сателлиты', 'world:machines/110 — учебник «Детали машин», раздел о планетарных передачах'),
  ('obj:universal_coupling', 1, 'essential', 'is_a', 'obj:coupling', 'шарнирная муфта — муфта, которая соединяет валы и допускает изменение угла между их осями', 'world:machines/110 — учебник «Детали машин», раздел о муфтах'),
  ('obj:balance_weight', 1, 'essential', 'is_a', 'obj:part', 'балансировочный груз — деталь, которую добавляют для уравновешивания вращающихся частей машины', 'world:machines/110 — учебник «Детали машин», раздел о балансировке'),
  ('obj:safety_clutch', 1, 'essential', 'is_a', 'obj:clutch_mech', 'предохранительная муфта — сцепная муфта, которая разъединяет валы или проскальзывает при перегрузке', 'world:machines/110 — учебник «Детали машин», раздел о муфтах'),
  ('obj:centrifugal_clutch', 1, 'essential', 'is_a', 'obj:clutch_mech', 'центробежная муфта — сцепная муфта, которая включается под действием центробежных сил при росте частоты вращения', 'world:machines/110 — учебник «Детали машин», раздел о муфтах');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.machines', 'obj:clutch_mech', 'world:machines/110'),
  ('dom:technology.machines', 'obj:universal_joint', 'world:machines/110'),
  ('dom:technology.machines', 'obj:constant_velocity_joint', 'world:machines/110'),
  ('dom:technology.machines', 'obj:brake_disc', 'world:machines/110'),
  ('dom:technology.machines', 'obj:brake_drum', 'world:machines/110'),
  ('dom:technology.machines', 'obj:torsion_spring', 'world:machines/110'),
  ('dom:technology.machines', 'obj:compression_spring', 'world:machines/110'),
  ('dom:technology.machines', 'obj:extension_spring', 'world:machines/110'),
  ('dom:technology.machines', 'obj:planet_carrier', 'world:machines/110'),
  ('dom:technology.machines', 'obj:sun_gear', 'world:machines/110'),
  ('dom:technology.machines', 'obj:internal_gear', 'world:machines/110'),
  ('dom:technology.machines', 'obj:universal_coupling', 'world:machines/110'),
  ('dom:technology.machines', 'obj:balance_weight', 'world:machines/110'),
  ('dom:technology.machines', 'obj:safety_clutch', 'world:machines/110'),
  ('dom:technology.machines', 'obj:centrifugal_clutch', 'world:machines/110');
