-- Быт: техника в доме — безопасность дома и поздняя история бытовой техники.
-- Понятия защиты от тока и пожара, их род, связи, суть и факты; события с причинами; шаги истории после 1945 года.
-- Метка строк — source = 'world:everyday/90'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Исполнитель дорожки «Быт», задача 4 (90-*). Автоматический выключатель (obj:circuit_breaker) уже заведён
-- в world:everyday/70 — здесь новая причина его срабатывания, без повторного создания понятия.
-- Сведения: учебник физики, 8 класс (А. В. Перышкин); правила электробезопасности и пожарной безопасности;
-- Большая российская энциклопедия; Encyclopaedia Britannica; официальные сообщения Нобелевского комитета.

DELETE FROM rita_concept WHERE source = 'world:everyday/90';
DELETE FROM rita_relation WHERE source = 'world:everyday/90';
DELETE FROM rita_essence WHERE source = 'world:everyday/90';
DELETE FROM rita_domain_member WHERE source = 'world:everyday/90';
DELETE FROM rita_event WHERE source = 'world:everyday/90';
DELETE FROM rita_causal WHERE source = 'world:everyday/90';
DELETE FROM rita_history WHERE source LIKE 'world:everyday/90%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:short_circuit', 'object', 'замыкание', 'короткий', '', 'n', 'kb', 'world:everyday/90', 'kb', NULL),
  ('obj:fuse', 'object', 'предохранитель', '', '', 'm', 'kb', 'world:everyday/90', 'kb', NULL),
  ('obj:grounding', 'object', 'заземление', '', '', 'n', 'kb', 'world:everyday/90', 'kb', NULL),
  ('obj:electric_shock', 'object', 'удар', '', 'ток:ins_sg', 'm', 'kb', 'world:everyday/90', 'kb', NULL),
  ('obj:wire_insulation', 'object', 'изоляция', '', 'провод:gen_sg', 'f', 'kb', 'world:everyday/90', 'kb', NULL),
  ('obj:rcd', 'object', 'автомат', 'дифференциальный', '', 'm', 'kb', 'world:everyday/90', 'kb', NULL),
  ('obj:distribution_board', 'object', 'щит', 'электрический', '', 'm', 'kb', 'world:everyday/90', 'kb', NULL),
  ('obj:fire_extinguisher', 'object', 'огнетушитель', '', '', 'm', 'kb', 'world:everyday/90', 'kb', NULL),
  ('obj:burn', 'object', 'ожог', '', '', 'm', 'kb', 'world:everyday/90', 'kb', NULL),
  ('obj:smoke', 'object', 'дым', '', '', 'm', 'kb', 'world:everyday/90', 'kb', NULL),
  ('obj:electric_arc', 'object', 'дуга', 'электрический', '', 'f', 'kb', 'world:everyday/90', 'kb', NULL),
  ('obj:electric_overload', 'object', 'перегрузка', '', '', 'f', 'kb', 'world:everyday/90', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:short_circuit', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:everyday/90', 'kb'),
  ('obj:fuse', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:everyday/90', 'kb'),
  ('obj:fuse', 'has_part', 'obj:wire', 1, 1, 'kb', 'world:everyday/90', 'kb'),
  ('obj:fuse', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:everyday/90', 'kb'),
  ('obj:fuse', 'made_of', 'obj:plastic', NULL, 2, 'kb', 'world:everyday/90', 'kb'),
  ('obj:grounding', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:everyday/90', 'kb'),
  ('obj:grounding', 'has_part', 'obj:wire', 1, 1, 'kb', 'world:everyday/90', 'kb'),
  ('obj:grounding', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:everyday/90', 'kb'),
  ('obj:electric_shock', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:everyday/90', 'kb'),
  ('obj:wire_insulation', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:everyday/90', 'kb'),
  ('obj:wire_insulation', 'part_of', 'obj:wire', NULL, 1, 'kb', 'world:everyday/90', 'kb'),
  ('obj:wire_insulation', 'made_of', 'obj:plastic', NULL, 1, 'kb', 'world:everyday/90', 'kb'),
  ('obj:rcd', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:everyday/90', 'kb'),
  ('obj:rcd', 'made_of', 'obj:plastic', NULL, 1, 'kb', 'world:everyday/90', 'kb'),
  ('obj:rcd', 'made_of', 'obj:metal', NULL, 2, 'kb', 'world:everyday/90', 'kb'),
  ('obj:distribution_board', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:everyday/90', 'kb'),
  ('obj:distribution_board', 'has_part', 'obj:circuit_breaker', 1, 1, 'kb', 'world:everyday/90', 'kb'),
  ('obj:distribution_board', 'has_part', 'obj:wire', 1, 2, 'kb', 'world:everyday/90', 'kb'),
  ('obj:distribution_board', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:everyday/90', 'kb'),
  ('obj:distribution_board', 'made_of', 'obj:plastic', NULL, 2, 'kb', 'world:everyday/90', 'kb'),
  ('obj:fire_extinguisher', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:everyday/90', 'kb'),
  ('obj:fire_extinguisher', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:everyday/90', 'kb'),
  ('obj:fire_extinguisher', 'made_of', 'obj:plastic', NULL, 2, 'kb', 'world:everyday/90', 'kb'),
  ('obj:burn', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:everyday/90', 'kb'),
  ('obj:smoke', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:everyday/90', 'kb'),
  ('obj:electric_arc', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:everyday/90', 'kb'),
  ('obj:electric_overload', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:everyday/90', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:short_circuit', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'короткое замыкание — соединение проводников с малым сопротивлением, при котором сила тока в цепи резко возрастает', 'world:everyday/90'),
  ('obj:short_circuit', 2, 'fact', 'fact', '', 'Короткое замыкание часто возникает при повреждении изоляции провода, когда проводники соединяются напрямую.', 'world:everyday/90'),
  ('obj:fuse', 1, 'essential', 'is_a', 'obj:device', 'предохранитель — устройство с тонкой проволочкой, которая плавится при слишком сильном токе и разрывает цепь', 'world:everyday/90'),
  ('obj:fuse', 2, 'fact', 'fact', '', 'После перегорания предохранитель заменяют новым, потому что его плавкая вставка разрушается.', 'world:everyday/90'),
  ('obj:grounding', 1, 'essential', 'is_a', 'obj:device', 'заземление — соединение металлических частей прибора с землёй через провод, чтобы опасный ток уходил в землю', 'world:everyday/90'),
  ('obj:grounding', 2, 'fact', 'fact', '', 'Заземление защищает человека: при пробое изоляции ток идёт по проводу заземления, а не через тело.', 'world:everyday/90'),
  ('obj:electric_shock', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'удар током — прохождение электрического тока через тело человека, которое может вызвать ожог и нарушение работы органов', 'world:everyday/90'),
  ('obj:electric_shock', 2, 'fact', 'fact', '', 'Опасность удара током повышают вода и мокрые руки: вода проводит электрический ток.', 'world:everyday/90'),
  ('obj:wire_insulation', 1, 'essential', 'is_a', 'obj:part_notion', 'изоляция провода — слой непроводящего материала на жиле, который не даёт току уходить из провода', 'world:everyday/90'),
  ('obj:wire_insulation', 2, 'fact', 'fact', '', 'Изоляцию делают из пластмассы, резины и других материалов, которые плохо проводят электрический ток.', 'world:everyday/90'),
  ('obj:rcd', 1, 'essential', 'is_a', 'obj:device', 'дифференциальный автомат — аппарат в электрощите, который отключает цепь при утечке тока', 'world:everyday/90'),
  ('obj:rcd', 2, 'fact', 'fact', '', 'Устройство защитного отключения сравнивает ток в проводниках и отключает цепь при обнаружении утечки.', 'world:everyday/90'),
  ('obj:distribution_board', 1, 'essential', 'is_a', 'obj:device', 'электрический щит — устройство, в котором собирают автоматические выключатели и распределяют ток по квартире', 'world:everyday/90'),
  ('obj:distribution_board', 2, 'fact', 'fact', '', 'В электрическом щите ставят автоматические выключатели и устройства защитного отключения.', 'world:everyday/90'),
  ('obj:fire_extinguisher', 1, 'essential', 'is_a', 'obj:device', 'огнетушитель — переносное устройство, которое тушит небольшой пожар струёй огнетушащего вещества', 'world:everyday/90'),
  ('obj:fire_extinguisher', 2, 'fact', 'fact', '', 'Огнетушитель для домашней кухни должен подходить к виду пожара, например к горению масла или проводки.', 'world:everyday/90'),
  ('obj:burn', 1, 'essential', 'is_a', 'obj:thing', 'ожог — повреждение кожи или тканей от высокой температуры, электрического тока или химического вещества', 'world:everyday/90'),
  ('obj:burn', 2, 'fact', 'fact', '', 'Ожог может быть поверхностным или глубоким; его тяжесть зависит от глубины и площади повреждения.', 'world:everyday/90'),
  ('obj:smoke', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'дым — смесь газов и мелких частиц, которая образуется при горении и поднимается в воздух', 'world:everyday/90'),
  ('obj:smoke', 2, 'fact', 'fact', '', 'Дым опасен не только огнём, но и удушьем, поэтому датчик дыма предупреждает людей заранее.', 'world:everyday/90'),
  ('obj:electric_arc', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'электрическая дуга — яркий разряд между двумя проводниками, который сильно нагревает окружающий воздух', 'world:everyday/90'),
  ('obj:electric_arc', 2, 'fact', 'fact', '', 'Электрическая дуга возникает при разрыве цепи под током и может поджечь находящиеся рядом предметы.', 'world:everyday/90'),
  ('obj:electric_overload', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'перегрузка — режим работы цепи, при котором сила тока больше допустимой для провода или прибора', 'world:everyday/90'),
  ('obj:electric_overload', 2, 'fact', 'fact', '', 'Перегрузка возникает, когда к одной розетке подключают слишком много мощных приборов.', 'world:everyday/90'),
  ('obj:incandescent_lamp', 3, 'fact', 'fact', '', 'В 1874 году Александр Лодыгин получил патент на лампу накаливания с угольной нитью, а в 1879 году Томас Эдисон создал долговечную лампу с угольной нитью.', 'world:everyday/90 — Большая российская энциклопедия, статья «Лампа накаливания»'),
  ('obj:electric_kettle', 3, 'fact', 'fact', '', 'В 1891 году американская фирма выпустила один из первых электрических чайников с нагревательным элементом.', 'world:everyday/90 — Encyclopaedia Britannica, статья «Electric kettle»'),
  ('obj:microwave_oven', 3, 'fact', 'fact', '', 'В 1945 году Перси Спенсер подал заявку на патент на способ приготовления пищи с помощью микроволн.', 'world:everyday/90 — Большая российская энциклопедия, статья «Микроволновая печь»'),
  ('obj:led_lamp', 3, 'fact', 'fact', '', 'Первый практически применимый светодиод создал в 1962 году Ник Холоньяк с коллегами.', 'world:everyday/90 — Encyclopaedia Britannica, статья «Light-emitting diode»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:everyday', 'obj:short_circuit', 'world:everyday/90'),
  ('dom:everyday', 'obj:fuse', 'world:everyday/90'),
  ('dom:everyday', 'obj:grounding', 'world:everyday/90'),
  ('dom:everyday', 'obj:electric_shock', 'world:everyday/90'),
  ('dom:everyday', 'obj:wire_insulation', 'world:everyday/90'),
  ('dom:everyday', 'obj:rcd', 'world:everyday/90'),
  ('dom:everyday', 'obj:distribution_board', 'world:everyday/90'),
  ('dom:everyday', 'obj:fire_extinguisher', 'world:everyday/90'),
  ('dom:everyday', 'obj:burn', 'world:everyday/90'),
  ('dom:everyday', 'obj:smoke', 'world:everyday/90'),
  ('dom:everyday', 'obj:electric_arc', 'world:everyday/90'),
  ('dom:everyday', 'obj:electric_overload', 'world:everyday/90');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:short_circuit_happens', 'obj:short_circuit', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:everyday/90'),
  ('ev:insulation_wears', 'obj:wire_insulation', 'sg', 'изнашиваться/износиться', '', 0, NULL, 'world:everyday/90'),
  ('ev:fuse_melts', 'obj:fuse', 'sg', 'перегорать/перегореть', '', 0, NULL, 'world:everyday/90'),
  ('ev:breaker_opens_circuit', 'obj:circuit_breaker', 'sg', 'размыкать/разомкнуть', 'цепь:acc_sg', 0, NULL, 'world:everyday/90'),
  ('ev:grounding_diverts_current', 'obj:grounding', 'sg', 'отводить/отвести', 'ток:acc_sg', 0, NULL, 'world:everyday/90'),
  ('ev:wet_hands_touch_socket', 'word:руки', 'pl', 'касаться/коснуться', 'розетка:gen_sg', 0, NULL, 'world:everyday/90'),
  ('ev:current_through_body', 'obj:electric_current', 'sg', 'проходить/пройти', 'через тело:acc_sg', 0, NULL, 'world:everyday/90'),
  ('ev:person_gets_shock', 'obj:human', 'sg', 'получать/получить', 'удар:acc_sg ток:ins_sg', 0, NULL, 'world:everyday/90'),
  ('ev:iron_left_on', 'word:кто-то', 'sg', 'оставлять/оставить', 'утюг:acc_sg', 0, NULL, 'world:everyday/90'),
  ('ev:iron_overheats', 'obj:clothes_iron', 'sg', 'перегреваться/перегреться', '', 0, 'горячий', 'world:everyday/90'),
  ('ev:iron_ignites_fabric', 'obj:clothes_iron', 'sg', 'поджигать/поджечь', 'ткань:acc_sg', 0, NULL, 'world:everyday/90'),
  ('ev:fire_starts', 'obj:fire', 'sg', 'вспыхивать/вспыхнуть', '', 0, NULL, 'world:everyday/90'),
  ('ev:smoke_fills_room', 'obj:smoke', 'sg', 'заполнять/заполнить', 'комната:acc_sg', 0, NULL, 'world:everyday/90'),
  ('ev:person_uses_extinguisher', 'obj:human', 'sg', 'применять/применить', 'огнетушитель:acc_sg', 0, NULL, 'world:everyday/90'),
  ('ev:extinguisher_stops_fire', 'obj:fire_extinguisher', 'sg', 'тушить/потушить', 'огонь:acc_sg', 0, NULL, 'world:everyday/90'),
  ('ev:fire_stops', 'obj:fire', 'sg', 'гаснуть/погаснуть', '', 0, NULL, 'world:everyday/90'),
  ('ev:spark_appears', 'obj:electric_arc', 'sg', 'появляться/появиться', '', 0, NULL, 'world:everyday/90'),
  ('ev:overload_happens', 'obj:electric_overload', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:everyday/90'),
  ('ev:rcd_trips', 'obj:rcd', 'sg', 'срабатывать/сработать', '', 0, NULL, 'world:everyday/90'),
  ('ev:burn_appears', 'obj:burn', 'sg', 'появляться/появиться', 'на кожа:prep_sg', 0, NULL, 'world:everyday/90');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:wire_heats', 'ev:insulation_wears', 1, 'world:everyday/90'),
  ('ev:insulation_wears', 'ev:short_circuit_happens', 1, 'world:everyday/90'),
  ('ev:short_circuit_happens', 'ev:fuse_melts', 1, 'world:everyday/90'),
  ('ev:short_circuit_happens', 'ev:breaker_opens_circuit', 2, 'world:everyday/90'),
  ('ev:short_circuit_happens', 'ev:spark_appears', 3, 'world:everyday/90'),
  ('ev:grounding_diverts_current', 'ev:breaker_opens_circuit', 2, 'world:everyday/90'),
  ('ev:many_appliances_one_socket', 'ev:overload_happens', 1, 'world:everyday/90'),
  ('ev:overload_happens', 'ev:breaker_opens_circuit', 3, 'world:everyday/90'),
  ('ev:wet_hands_touch_socket', 'ev:current_through_body', 1, 'world:everyday/90'),
  ('ev:current_through_body', 'ev:person_gets_shock', 1, 'world:everyday/90'),
  ('ev:current_through_body', 'ev:rcd_trips', 2, 'world:everyday/90'),
  ('ev:person_gets_shock', 'ev:burn_appears', 1, 'world:everyday/90'),
  ('ev:iron_left_on', 'ev:iron_overheats', 1, 'world:everyday/90'),
  ('ev:iron_overheats', 'ev:iron_ignites_fabric', 1, 'world:everyday/90'),
  ('ev:iron_ignites_fabric', 'ev:fire_starts', 1, 'world:everyday/90'),
  ('ev:spark_appears', 'ev:fire_starts', 2, 'world:everyday/90'),
  ('ev:fire_starts', 'ev:smoke_fills_room', 1, 'world:everyday/90'),
  ('ev:fire_starts', 'ev:person_uses_extinguisher', 2, 'world:everyday/90'),
  ('ev:person_uses_extinguisher', 'ev:extinguisher_stops_fire', 1, 'world:everyday/90'),
  ('ev:extinguisher_stops_fire', 'ev:fire_stops', 1, 'world:everyday/90');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:everyday', 16, 1954, '1954', 'В 1954 году в США началось массовое цветное телевизионное вещание, и телевизор стал домашним прибором с цветным экраном.', 'obj:television_set', 'world:everyday/90 — Encyclopaedia Britannica, статья «Television»'),
  ('dom:everyday', 17, 1956, '1956', 'В 1956 году фирма «Зенит» выпустила беспроводной пульт, который управлял телевизором ультразвуком.', 'obj:remote_control', 'world:everyday/90 — Encyclopaedia Britannica, статья «Remote control»'),
  ('dom:everyday', 18, 1962, '1962', 'В 1962 году Ник Холоньяк с коллегами создал первый практически применимый светодиод, излучающий видимый красный свет.', NULL, 'world:everyday/90 — Encyclopaedia Britannica, статья «Light-emitting diode»'),
  ('dom:everyday', 19, 1967, '1967', 'В 1967 году фирма «Амана» выпустила первую настольную микроволновую печь для домашней кухни.', 'obj:microwave_oven', 'world:everyday/90 — Encyclopaedia Britannica, статья «Microwave oven»'),
  ('dom:everyday', 20, 1970, 'около 1970 года', 'Около 1970 года автономные датчики дыма с батарейным питанием начали устанавливать в жилых домах.', 'obj:smoke_detector', 'world:everyday/90 — Encyclopaedia Britannica, статья «Smoke detector»'),
  ('dom:everyday', 21, 1976, '1976', 'В 1976 году Эдвард Хаммер предложил конструкцию компактной люминесцентной лампы, которая позднее заменила часть ламп накаливания.', NULL, 'world:everyday/90 — Encyclopaedia Britannica, статья «Compact fluorescent lamp»'),
  ('dom:everyday', 22, 1992, '1992', 'В 1992 году в США начала работу программа «Энергетическая звезда», которая отмечает экономичные бытовые приборы.', NULL, 'world:everyday/90 — Encyclopaedia Britannica, статья «Energy Star»'),
  ('dom:everyday', 23, 2009, '2009', 'В 2009 году в Европейском союзе постепенно прекратили продажу ламп накаливания ради экономии энергии.', 'obj:incandescent_lamp', 'world:everyday/90 — Encyclopaedia Britannica, статья «Incandescent light bulb»'),
  ('dom:everyday', 24, 2014, '2014', 'В 2014 году Нобелевскую премию по физике присудили за создание синих светодиодов, которые позволили делать яркие белые светодиодные лампы.', 'obj:led_lamp', 'world:everyday/90 — Nobel Prize in Physics 2014, официальное объявление Нобелевского комитета');
