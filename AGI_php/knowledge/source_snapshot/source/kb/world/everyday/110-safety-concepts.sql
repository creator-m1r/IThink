-- Быт: безопасность в жизни — понятия защиты от пожара, тока и других опасностей.
-- Род, назначение, суть и факты новых понятий; членами области сделаны уже существующие понятия безопасности.
-- Метка строк — source = 'world:everyday/110'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: учебник «Основы безопасности жизнедеятельности», 8 класс; правила пожарной и электробезопасности;
-- Большая российская энциклопедия; Encyclopaedia Britannica.
-- Понятия obj:traffic_rules, obj:fire_extinguisher, obj:first_aid_kit, obj:smoke_detector и obj:glasses уже
-- заведены другими файлами дерева — здесь только членство в области и один факт об очках, без повторного создания.

DELETE FROM rita_concept WHERE source = 'world:everyday/110';
DELETE FROM rita_relation WHERE source = 'world:everyday/110';
DELETE FROM rita_essence WHERE source = 'world:everyday/110';
DELETE FROM rita_domain_member WHERE source = 'world:everyday/110';
DELETE FROM rita_wordform_exception WHERE lemma = 'пожарный' AND gram IN ('nom_sg_f', 'gen_sg_f', 'dat_sg_f', 'acc_sg_f', 'ins_sg_f', 'prep_sg_f');

-- «пожарный» есть в словаре и как существительное (пожарный), и как прилагательное; без этих форм
-- прилагательное при женском роде остаётся мужской формой («пожарный сигнализация»).
REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('пожарный', 'nom_sg_f', 'пожарная', 'прилагательное «пожарный» при существительном женского рода'),
  ('пожарный', 'gen_sg_f', 'пожарной', 'прилагательное «пожарный» при существительном женского рода'),
  ('пожарный', 'dat_sg_f', 'пожарной', 'прилагательное «пожарный» при существительном женского рода'),
  ('пожарный', 'acc_sg_f', 'пожарную', 'прилагательное «пожарный» при существительном женского рода'),
  ('пожарный', 'ins_sg_f', 'пожарной', 'прилагательное «пожарный» при существительном женского рода'),
  ('пожарный', 'prep_sg_f', 'пожарной', 'прилагательное «пожарный» при существительном женского рода');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:safety', 'object', 'безопасность', '', '', 'f', 'kb', 'world:everyday/110', 'kb', NULL),
  ('obj:fire_safety', 'object', 'безопасность', 'пожарный', '', 'f', 'kb', 'world:everyday/110', 'kb', NULL),
  ('obj:electrical_safety', 'object', 'безопасность', 'электрический', '', 'f', 'kb', 'world:everyday/110', 'kb', NULL),
  ('obj:fire_shield', 'object', 'щит', 'пожарный', '', 'm', 'kb', 'world:everyday/110', 'kb', NULL),
  ('obj:fire_alarm', 'object', 'сигнализация', 'пожарный', '', 'f', 'kb', 'world:everyday/110', 'kb', NULL),
  ('obj:evacuation', 'object', 'эвакуация', '', '', 'f', 'kb', 'world:everyday/110', 'kb', NULL),
  ('obj:emergency_exit', 'object', 'выход', 'эвакуационный', '', 'm', 'kb', 'world:everyday/110', 'kb', NULL),
  ('obj:hard_hat', 'object', 'каска', '', '', 'f', 'kb', 'world:everyday/110', 'kb', NULL),
  ('obj:protective_gloves', 'object', 'перчатка', 'защитный', '', 'f', 'kb', 'world:everyday/110', 'kb', NULL),
  ('obj:safety_rope', 'object', 'страховка', 'альпинистский', '', 'f', 'kb', 'world:everyday/110', 'kb', NULL),
  ('obj:life_jacket', 'object', 'жилет', 'спасательный', '', 'm', 'kb', 'world:everyday/110', 'kb', NULL),
  ('obj:lifebuoy', 'object', 'круг', 'спасательный', '', 'm', 'kb', 'world:everyday/110', 'kb', NULL),
  ('obj:fire_hose', 'object', 'рукав', 'пожарный', '', 'm', 'kb', 'world:everyday/110', 'kb', NULL),
  ('obj:safety_sign', 'object', 'знак', '', 'безопасность:gen_sg', 'm', 'kb', 'world:everyday/110', 'kb', NULL),
  ('obj:respirator', 'object', 'респиратор', '', '', 'm', 'kb', 'world:everyday/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:safety', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:everyday/110', 'kb'),
  ('obj:safety', 'used_for', 'act:live', NULL, 2, 'kb', 'world:everyday/110', 'kb'),
  ('obj:fire_safety', 'is_a', 'obj:safety', NULL, 1, 'kb', 'world:everyday/110', 'kb'),
  ('obj:fire_safety', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:everyday/110', 'kb'),
  ('obj:electrical_safety', 'is_a', 'obj:safety', NULL, 1, 'kb', 'world:everyday/110', 'kb'),
  ('obj:electrical_safety', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:everyday/110', 'kb'),
  ('obj:fire_shield', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:everyday/110', 'kb'),
  ('obj:fire_shield', 'has_part', 'obj:fire_extinguisher', 1, 2, 'kb', 'world:everyday/110', 'kb'),
  ('obj:fire_shield', 'made_of', 'obj:metal', NULL, 3, 'kb', 'world:everyday/110', 'kb'),
  ('obj:fire_shield', 'used_for', 'act:help_people', NULL, 4, 'kb', 'world:everyday/110', 'kb'),
  ('obj:fire_alarm', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:everyday/110', 'kb'),
  ('obj:fire_alarm', 'has_part', 'obj:smoke_detector', 1, 2, 'kb', 'world:everyday/110', 'kb'),
  ('obj:fire_alarm', 'made_of', 'obj:plastic', NULL, 3, 'kb', 'world:everyday/110', 'kb'),
  ('obj:fire_alarm', 'made_of', 'obj:metal', NULL, 4, 'kb', 'world:everyday/110', 'kb'),
  ('obj:fire_alarm', 'used_for', 'act:help_people', NULL, 5, 'kb', 'world:everyday/110', 'kb'),
  ('obj:evacuation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:everyday/110', 'kb'),
  ('obj:evacuation', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:everyday/110', 'kb'),
  ('obj:emergency_exit', 'is_a', 'obj:building_part', NULL, 1, 'kb', 'world:everyday/110', 'kb'),
  ('obj:emergency_exit', 'has_part', 'obj:door', 1, 2, 'kb', 'world:everyday/110', 'kb'),
  ('obj:emergency_exit', 'used_for', 'act:move', NULL, 3, 'kb', 'world:everyday/110', 'kb'),
  ('obj:hard_hat', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:everyday/110', 'kb'),
  ('obj:hard_hat', 'made_of', 'obj:plastic', NULL, 2, 'kb', 'world:everyday/110', 'kb'),
  ('obj:hard_hat', 'used_for', 'act:work', NULL, 3, 'kb', 'world:everyday/110', 'kb'),
  ('obj:protective_gloves', 'is_a', 'obj:clothing', NULL, 1, 'kb', 'world:everyday/110', 'kb'),
  ('obj:protective_gloves', 'made_of', 'obj:rubber', NULL, 2, 'kb', 'world:everyday/110', 'kb'),
  ('obj:protective_gloves', 'made_of', 'obj:fabric', NULL, 3, 'kb', 'world:everyday/110', 'kb'),
  ('obj:protective_gloves', 'used_for', 'act:work', NULL, 4, 'kb', 'world:everyday/110', 'kb'),
  ('obj:safety_rope', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:everyday/110', 'kb'),
  ('obj:safety_rope', 'made_of', 'obj:nylon', NULL, 2, 'kb', 'world:everyday/110', 'kb'),
  ('obj:safety_rope', 'used_for', 'act:help_people', NULL, 3, 'kb', 'world:everyday/110', 'kb'),
  ('obj:life_jacket', 'is_a', 'obj:clothing', NULL, 1, 'kb', 'world:everyday/110', 'kb'),
  ('obj:life_jacket', 'made_of', 'obj:fabric', NULL, 2, 'kb', 'world:everyday/110', 'kb'),
  ('obj:life_jacket', 'made_of', 'obj:plastic', NULL, 3, 'kb', 'world:everyday/110', 'kb'),
  ('obj:life_jacket', 'used_for', 'act:help_people', NULL, 4, 'kb', 'world:everyday/110', 'kb'),
  ('obj:lifebuoy', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:everyday/110', 'kb'),
  ('obj:lifebuoy', 'made_of', 'obj:plastic', NULL, 2, 'kb', 'world:everyday/110', 'kb'),
  ('obj:lifebuoy', 'used_for', 'act:help_people', NULL, 3, 'kb', 'world:everyday/110', 'kb'),
  ('obj:fire_hose', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:everyday/110', 'kb'),
  ('obj:fire_hose', 'made_of', 'obj:rubber', NULL, 2, 'kb', 'world:everyday/110', 'kb'),
  ('obj:fire_hose', 'made_of', 'obj:fabric', NULL, 3, 'kb', 'world:everyday/110', 'kb'),
  ('obj:fire_hose', 'used_for', 'act:help_people', NULL, 4, 'kb', 'world:everyday/110', 'kb'),
  ('obj:safety_sign', 'is_a', 'obj:sign', NULL, 1, 'kb', 'world:everyday/110', 'kb'),
  ('obj:safety_sign', 'made_of', 'obj:plastic', NULL, 2, 'kb', 'world:everyday/110', 'kb'),
  ('obj:safety_sign', 'used_for', 'act:help_people', NULL, 3, 'kb', 'world:everyday/110', 'kb'),
  ('obj:respirator', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:everyday/110', 'kb'),
  ('obj:respirator', 'made_of', 'obj:plastic', NULL, 2, 'kb', 'world:everyday/110', 'kb'),
  ('obj:respirator', 'made_of', 'obj:fabric', NULL, 3, 'kb', 'world:everyday/110', 'kb'),
  ('obj:respirator', 'used_for', 'act:work', NULL, 4, 'kb', 'world:everyday/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:safety', 1, 'essential', 'is_a', 'obj:notion', 'безопасность — состояние защищённости человека от опасностей, при котором риск для жизни и здоровья снижен', 'world:everyday/110'),
  ('obj:safety', 2, 'fact', 'fact', '', 'Безопасность зависит не только от устройства вещей, но и от поведения человека.', 'world:everyday/110 — учебник «Основы безопасности жизнедеятельности», 8 класс'),
  ('obj:fire_safety', 1, 'essential', 'is_a', 'obj:safety', 'пожарная безопасность — правила и меры, которые предотвращают пожар и защищают людей при его возникновении', 'world:everyday/110'),
  ('obj:fire_safety', 2, 'fact', 'fact', '', 'Пожарная безопасность включает исправную электропроводку, свободные эвакуационные выходы и огнетушители.', 'world:everyday/110 — учебник «Основы безопасности жизнедеятельности», 8 класс'),
  ('obj:electrical_safety', 1, 'essential', 'is_a', 'obj:safety', 'электрическая безопасность — правила и средства защиты человека от опасного действия электрического тока, или электробезопасность', 'world:everyday/110'),
  ('obj:electrical_safety', 2, 'fact', 'fact', '', 'Электрическая безопасность требует исправной изоляции проводов, заземления и защитного отключения.', 'world:everyday/110 — учебник физики, 8 класс'),
  ('obj:fire_shield', 1, 'essential', 'is_a', 'obj:device', 'пожарный щит — щит с набором первичных средств пожаротушения: огнетушителем, ломом, багром, ведром и топором', 'world:everyday/110'),
  ('obj:fire_shield', 2, 'fact', 'fact', '', 'Пожарные щиты устанавливают в местах, где возможно возгорание, и следят за тем, чтобы набор средств был полным.', 'world:everyday/110 — правила пожарной безопасности'),
  ('obj:fire_alarm', 1, 'essential', 'is_a', 'obj:device', 'пожарная сигнализация — система устройств, которая обнаруживает дым или огонь и подаёт сигнал тревоги', 'world:everyday/110'),
  ('obj:fire_alarm', 2, 'fact', 'fact', '', 'Пожарная сигнализация включает датчики дыма, прибор управления и звуковой оповещатель.', 'world:everyday/110 — правила пожарной безопасности'),
  ('obj:evacuation', 1, 'essential', 'is_a', 'obj:activity', 'эвакуация — организованный вывод людей из опасного места в безопасное', 'world:everyday/110'),
  ('obj:evacuation', 2, 'fact', 'fact', '', 'При эвакуации люди идут к выходам по указателям и не пользуются лифтом.', 'world:everyday/110 — учебник «Основы безопасности жизнедеятельности», 8 класс'),
  ('obj:emergency_exit', 1, 'essential', 'is_a', 'obj:building_part', 'эвакуационный выход — путь или дверь, предназначенные для выхода людей из здания при пожаре или другой опасности', 'world:everyday/110'),
  ('obj:emergency_exit', 2, 'fact', 'fact', '', 'Эвакуационные выходы держат свободными и обозначают светящимися указателями.', 'world:everyday/110 — правила пожарной безопасности'),
  ('obj:hard_hat', 1, 'essential', 'is_a', 'obj:device', 'каска — защитный головной убор, который смягчает удар по голове и защищает от падающих предметов', 'world:everyday/110'),
  ('obj:hard_hat', 2, 'fact', 'fact', '', 'Каску надевают на стройке, в шахте и на производстве.', 'world:everyday/110 — учебник «Основы безопасности жизнедеятельности», 8 класс'),
  ('obj:protective_gloves', 1, 'essential', 'is_a', 'obj:clothing', 'защитная перчатка — предмет одежды для кисти руки, который защищает кожу от порезов, ожогов, холода или химических веществ', 'world:everyday/110'),
  ('obj:protective_gloves', 2, 'fact', 'fact', '', 'Защитные перчатки делают из ткани, кожи, резины или специальных плёнок.', 'world:everyday/110 — учебник «Основы безопасности жизнедеятельности», 8 класс'),
  ('obj:glasses', 4, 'fact', 'fact', '', 'Защитные очки закрывают глаза от пыли, искр и брызг и используются при сварке, на стройке и при работе с химическими веществами.', 'world:everyday/110 — учебник «Основы безопасности жизнедеятельности», 8 класс'),
  ('obj:safety_rope', 1, 'essential', 'is_a', 'obj:device', 'альпинистская страховка — система из верёвки и снаряжения, которая удерживает человека при срыве со скалы или склона', 'world:everyday/110'),
  ('obj:safety_rope', 2, 'fact', 'fact', '', 'Страховку закрепляют на надёжной опоре, а верёвку привязывают к страховочной системе человека.', 'world:everyday/110 — учебник «Основы безопасности жизнедеятельности», 8 класс'),
  ('obj:life_jacket', 1, 'essential', 'is_a', 'obj:clothing', 'спасательный жилет — жилет из яркой ткани с поплавком, который удерживает человека на воде', 'world:everyday/110'),
  ('obj:life_jacket', 2, 'fact', 'fact', '', 'Спасательный жилет надевают до посадки в лодку или на судно.', 'world:everyday/110 — правила безопасности на воде'),
  ('obj:lifebuoy', 1, 'essential', 'is_a', 'obj:device', 'спасательный круг — круглый поплавок с верёвкой, который бросают человеку, чтобы удержать его на воде', 'world:everyday/110'),
  ('obj:lifebuoy', 2, 'fact', 'fact', '', 'Спасательные круги размещают на бортах судов и у водоёмов.', 'world:everyday/110 — правила безопасности на воде'),
  ('obj:fire_hose', 1, 'essential', 'is_a', 'obj:device', 'пожарный рукав — гибкий рукав для подачи воды к месту пожара', 'world:everyday/110'),
  ('obj:fire_hose', 2, 'fact', 'fact', '', 'Пожарный рукав присоединяют к пожарному крану или насосу.', 'world:everyday/110 — правила пожарной безопасности'),
  ('obj:safety_sign', 1, 'essential', 'is_a', 'obj:sign', 'знак безопасности — знак, который предупреждает об опасности, запрещает действие или указывает безопасный путь', 'world:everyday/110'),
  ('obj:safety_sign', 2, 'fact', 'fact', '', 'Знаки безопасности делают заметными по цвету и форме: красный цвет обозначает запрет, зелёный — безопасный путь.', 'world:everyday/110 — учебник «Основы безопасности жизнедеятельности», 8 класс'),
  ('obj:respirator', 1, 'essential', 'is_a', 'obj:device', 'респиратор — устройство для защиты дыхания от пыли, дыма и вредных частиц', 'world:everyday/110'),
  ('obj:respirator', 2, 'fact', 'fact', '', 'Респиратор плотно закрывает рот и нос, а фильтр задерживает частицы.', 'world:everyday/110 — учебник «Основы безопасности жизнедеятельности», 8 класс');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:everyday', 'obj:safety', 'world:everyday/110'),
  ('dom:everyday', 'obj:fire_safety', 'world:everyday/110'),
  ('dom:everyday', 'obj:electrical_safety', 'world:everyday/110'),
  ('dom:everyday', 'obj:fire_shield', 'world:everyday/110'),
  ('dom:everyday', 'obj:fire_alarm', 'world:everyday/110'),
  ('dom:everyday', 'obj:evacuation', 'world:everyday/110'),
  ('dom:everyday', 'obj:emergency_exit', 'world:everyday/110'),
  ('dom:everyday', 'obj:hard_hat', 'world:everyday/110'),
  ('dom:everyday', 'obj:protective_gloves', 'world:everyday/110'),
  ('dom:everyday', 'obj:safety_rope', 'world:everyday/110'),
  ('dom:everyday', 'obj:life_jacket', 'world:everyday/110'),
  ('dom:everyday', 'obj:lifebuoy', 'world:everyday/110'),
  ('dom:everyday', 'obj:fire_hose', 'world:everyday/110'),
  ('dom:everyday', 'obj:safety_sign', 'world:everyday/110'),
  ('dom:everyday', 'obj:respirator', 'world:everyday/110'),
  ('dom:everyday', 'obj:traffic_rules', 'world:everyday/110'),
  ('dom:everyday', 'obj:fire_extinguisher', 'world:everyday/110'),
  ('dom:everyday', 'obj:first_aid_kit', 'world:everyday/110'),
  ('dom:everyday', 'obj:smoke_detector', 'world:everyday/110'),
  ('dom:everyday', 'obj:glasses', 'world:everyday/110');
