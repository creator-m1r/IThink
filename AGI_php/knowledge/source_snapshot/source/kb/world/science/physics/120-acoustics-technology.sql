-- Физика: звук и колебания в технике — эхолот, гидролокатор, гидрофон, наушники, звуковой усилитель,
-- измеритель шума (шумомер), слуховой аппарат, мегафон, звукопоглощающая панель, ультразвуковой дефектоскоп,
-- ультразвуковой очиститель, диктофон; части устройств — уже существующие понятия «микрофон» и
-- «громкоговоритель». Метка строк — source = 'world:physics/120'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия (статьи «Эхолот», «Гидролокатор», «Гидрофон», «Наушники»,
-- «Шумомер», «Слуховой аппарат», «Мегафон», «Звукопоглощение», «Дефектоскопия», «Ультразвуковая очистка»,
-- «Диктофон»); учебник физики, 9 класс.
-- Ультразвуковое исследование (УЗИ) здесь не создаётся: это понятие медицины, в ветви medicine его пока нет
-- (передано в отчёт «нужно понятие ультразвуковое исследование (ветвь medicine)»).

DELETE FROM rita_concept WHERE source = 'world:physics/120';
DELETE FROM rita_relation WHERE source = 'world:physics/120';
DELETE FROM rita_essence WHERE source = 'world:physics/120';
DELETE FROM rita_domain_member WHERE source = 'world:physics/120';
DELETE FROM rita_event WHERE source = 'world:physics/120';
DELETE FROM rita_causal WHERE source = 'world:physics/120';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:echo_sounder', 'object', 'эхолот', '', '', 'm', 'kb', 'world:physics/120', 'kb', NULL),
  ('obj:sonar', 'object', 'гидролокатор', '', '', 'm', 'kb', 'world:physics/120', 'kb', NULL),
  ('obj:hydrophone', 'object', 'гидрофон', '', '', 'm', 'kb', 'world:physics/120', 'kb', NULL),
  ('obj:headphones', 'object', 'наушник', '', '', 'm', 'kb', 'world:physics/120', 'kb', NULL),
  ('obj:amplifier', 'object', 'усилитель', 'звуковой', '', 'm', 'kb', 'world:physics/120', 'kb', NULL),
  ('obj:noise_meter', 'object', 'измеритель', '', 'шум:gen_sg', 'm', 'kb', 'world:physics/120', 'kb', NULL),
  ('obj:hearing_aid', 'object', 'аппарат', 'слуховой', '', 'm', 'kb', 'world:physics/120', 'kb', NULL),
  ('obj:megaphone', 'object', 'мегафон', '', '', 'm', 'kb', 'world:physics/120', 'kb', NULL),
  ('obj:acoustic_panel', 'object', 'панель', 'звукопоглощающий', '', 'f', 'kb', 'world:physics/120', 'kb', NULL),
  ('obj:ultrasonic_defectoscope', 'object', 'дефектоскоп', 'ультразвуковой', '', 'm', 'kb', 'world:physics/120', 'kb', NULL),
  ('obj:ultrasonic_cleaner', 'object', 'очиститель', 'ультразвуковой', '', 'm', 'kb', 'world:physics/120', 'kb', NULL),
  ('obj:dictaphone', 'object', 'диктофон', '', '', 'm', 'kb', 'world:physics/120', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:echo_sounder', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:sonar', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:hydrophone', 'is_a', 'obj:microphone', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:headphones', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:amplifier', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:noise_meter', 'is_a', 'obj:measuring_tool', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:hearing_aid', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:megaphone', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:acoustic_panel', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:ultrasonic_defectoscope', 'is_a', 'obj:measuring_tool', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:ultrasonic_cleaner', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:dictaphone', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:echo_sounder', 'has_part', 'obj:loudspeaker', 1, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:echo_sounder', 'has_part', 'obj:microphone', 1, 2, 'kb', 'world:physics/120', 'kb'),
  ('obj:sonar', 'has_part', 'obj:hydrophone', 1, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:sonar', 'has_part', 'obj:loudspeaker', 1, 2, 'kb', 'world:physics/120', 'kb'),
  ('obj:headphones', 'has_part', 'obj:loudspeaker', 2, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:hearing_aid', 'has_part', 'obj:microphone', 1, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:hearing_aid', 'has_part', 'obj:loudspeaker', 1, 2, 'kb', 'world:physics/120', 'kb'),
  ('obj:megaphone', 'has_part', 'obj:microphone', 1, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:megaphone', 'has_part', 'obj:loudspeaker', 1, 2, 'kb', 'world:physics/120', 'kb'),
  ('obj:dictaphone', 'has_part', 'obj:microphone', 1, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:noise_meter', 'has_part', 'obj:microphone', 1, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:echo_sounder', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:sonar', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:hydrophone', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:headphones', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:amplifier', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:noise_meter', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:hearing_aid', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:hearing_aid', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:physics/120', 'kb'),
  ('obj:megaphone', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:acoustic_panel', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:ultrasonic_defectoscope', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:ultrasonic_cleaner', 'used_for', 'act:process', NULL, 1, 'kb', 'world:physics/120', 'kb'),
  ('obj:dictaphone', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:physics/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:echo_sounder', 1, 'essential', 'is_a', 'obj:device', 'эхолот — прибор для измерения глубины водоёма с помощью ультразвуковых сигналов, отражённых от дна', 'world:physics/120'),
  ('obj:echo_sounder', 2, 'fact', 'fact', '', 'Эхолот посылает звуковой импульс ко дну и принимает отражённый сигнал.', 'world:physics/120'),
  ('obj:echo_sounder', 3, 'fact', 'fact', '', 'По времени возврата сигнала эхолот вычисляет глубину водоёма.', 'world:physics/120'),
  ('obj:sonar', 1, 'essential', 'is_a', 'obj:device', 'гидролокатор — устройство для обнаружения объектов под водой с помощью звуковых волн', 'world:physics/120'),
  ('obj:sonar', 2, 'fact', 'fact', '', 'Гидролокатор используют на кораблях и подводных аппаратах для навигации и поиска.', 'world:physics/120'),
  ('obj:sonar', 3, 'fact', 'fact', '', 'Гидролокатор работает на звуковых и ультразвуковых частотах.', 'world:physics/120'),
  ('obj:hydrophone', 1, 'essential', 'is_a', 'obj:microphone', 'гидрофон — микрофон для приёма звука под водой', 'world:physics/120'),
  ('obj:hydrophone', 2, 'fact', 'fact', '', 'Гидрофон преобразует звуковые колебания воды в электрический сигнал.', 'world:physics/120'),
  ('obj:hydrophone', 3, 'fact', 'fact', '', 'Гидрофоны входят в состав гидролокаторов и подводных акустических систем.', 'world:physics/120'),
  ('obj:headphones', 1, 'essential', 'is_a', 'obj:device', 'наушник — устройство для прослушивания звука, которое надевают на голову или вставляют в ухо', 'world:physics/120'),
  ('obj:headphones', 2, 'fact', 'fact', '', 'Наушники бывают накладными, внутриканальными и полноразмерными.', 'world:physics/120'),
  ('obj:headphones', 3, 'fact', 'fact', '', 'Наушники подключают к телефону, компьютеру или плееру.', 'world:physics/120'),
  ('obj:amplifier', 1, 'essential', 'is_a', 'obj:device', 'звуковой усилитель — устройство, которое увеличивает мощность звукового электрического сигнала перед подачей на громкоговоритель', 'world:physics/120'),
  ('obj:amplifier', 2, 'fact', 'fact', '', 'Усилитель повышает мощность слабого сигнала от микрофона или проигрывателя.', 'world:physics/120'),
  ('obj:amplifier', 3, 'fact', 'fact', '', 'Усилитель состоит из электронных элементов и источника питания.', 'world:physics/120'),
  ('obj:noise_meter', 1, 'essential', 'is_a', 'obj:measuring_tool', 'измеритель шума — прибор для измерения уровня шума в децибелах', 'world:physics/120'),
  ('obj:noise_meter', 2, 'fact', 'fact', '', 'Измеритель шума показывает уровень звука в децибелах.', 'world:physics/120'),
  ('obj:noise_meter', 3, 'fact', 'fact', '', 'Измеритель шума применяют для контроля шума на производстве и в городе.', 'world:physics/120'),
  ('obj:hearing_aid', 1, 'essential', 'is_a', 'obj:device', 'слуховой аппарат — устройство, которое усиливает звук для человека со сниженным слухом', 'world:physics/120'),
  ('obj:hearing_aid', 2, 'fact', 'fact', '', 'Слуховой аппарат состоит из микрофона, усилителя и излучателя.', 'world:physics/120'),
  ('obj:hearing_aid', 3, 'fact', 'fact', '', 'Слуховой аппарат подбирают по результатам проверки слуха.', 'world:physics/120'),
  ('obj:megaphone', 1, 'essential', 'is_a', 'obj:device', 'мегафон — устройство с рупором и усилителем, которое делает голос громче на расстоянии', 'world:physics/120'),
  ('obj:megaphone', 2, 'fact', 'fact', '', 'Мегафон используют на улице, стадионе и в спасательных работах.', 'world:physics/120'),
  ('obj:megaphone', 3, 'fact', 'fact', '', 'Рупор мегафона направляет звук в сторону слушателей.', 'world:physics/120'),
  ('obj:acoustic_panel', 1, 'essential', 'is_a', 'obj:thing', 'звукопоглощающая панель — панель из пористого материала, которая поглощает звук и уменьшает отражение звуковых волн в помещении', 'world:physics/120'),
  ('obj:acoustic_panel', 2, 'fact', 'fact', '', 'Звукопоглощающие панели ставят на стены и потолок студий и залов.', 'world:physics/120'),
  ('obj:acoustic_panel', 3, 'fact', 'fact', '', 'Панель из пористого материала превращает энергию звука в тепло.', 'world:physics/120'),
  ('obj:ultrasonic_defectoscope', 1, 'essential', 'is_a', 'obj:measuring_tool', 'ультразвуковой дефектоскоп — прибор, который обнаруживает трещины и пустоты в деталях с помощью ультразвука', 'world:physics/120'),
  ('obj:ultrasonic_defectoscope', 2, 'fact', 'fact', '', 'Ультразвуковой дефектоскоп находит трещины и пустоты внутри металлических деталей.', 'world:physics/120'),
  ('obj:ultrasonic_defectoscope', 3, 'fact', 'fact', '', 'Дефектоскоп посылает ультразвуковой импульс в деталь и принимает отражённый сигнал.', 'world:physics/120'),
  ('obj:ultrasonic_cleaner', 1, 'essential', 'is_a', 'obj:device', 'ультразвуковой очиститель — устройство, в котором ультразвуковые колебания в жидкости очищают поверхность предметов', 'world:physics/120'),
  ('obj:ultrasonic_cleaner', 2, 'fact', 'fact', '', 'Ультразвуковой очиститель применяют для очистки деталей, инструментов и украшений.', 'world:physics/120'),
  ('obj:ultrasonic_cleaner', 3, 'fact', 'fact', '', 'В жидкости ультразвук создаёт множество мелких пузырьков, которые срывают загрязнения с поверхности.', 'world:physics/120'),
  ('obj:dictaphone', 1, 'essential', 'is_a', 'obj:device', 'диктофон — устройство для записи звука и речи в память', 'world:physics/120'),
  ('obj:dictaphone', 2, 'fact', 'fact', '', 'Диктофон записывает речь и звук в цифровую память.', 'world:physics/120'),
  ('obj:dictaphone', 3, 'fact', 'fact', '', 'Диктофон используют для заметок, интервью и записи лекций.', 'world:physics/120');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics', 'obj:echo_sounder', 'world:physics/120'),
  ('dom:science.physics', 'obj:sonar', 'world:physics/120'),
  ('dom:science.physics', 'obj:hydrophone', 'world:physics/120'),
  ('dom:science.physics', 'obj:headphones', 'world:physics/120'),
  ('dom:science.physics', 'obj:amplifier', 'world:physics/120'),
  ('dom:science.physics', 'obj:noise_meter', 'world:physics/120'),
  ('dom:science.physics', 'obj:hearing_aid', 'world:physics/120'),
  ('dom:science.physics', 'obj:megaphone', 'world:physics/120'),
  ('dom:science.physics', 'obj:acoustic_panel', 'world:physics/120'),
  ('dom:science.physics', 'obj:ultrasonic_defectoscope', 'world:physics/120'),
  ('dom:science.physics', 'obj:ultrasonic_cleaner', 'world:physics/120'),
  ('dom:science.physics', 'obj:dictaphone', 'world:physics/120');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:echo_sounder_measures', 'obj:echo_sounder', 'sg', 'измерять/измерить', 'глубина:acc_sg', 0, NULL, 'world:physics/120'),
  ('ev:sonar_locates', 'obj:sonar', 'sg', 'обнаруживать/обнаружить', 'объект:acc_sg', 0, NULL, 'world:physics/120'),
  ('ev:hydrophone_receives', 'obj:hydrophone', 'sg', 'принимать/принять', 'звук:acc_sg', 0, NULL, 'world:physics/120'),
  ('ev:amplifier_amplifies', 'obj:amplifier', 'sg', 'усиливать/усилить', 'звук:acc_sg', 0, NULL, 'world:physics/120'),
  ('ev:noise_meter_measures', 'obj:noise_meter', 'sg', 'измерять/измерить', 'уровень:acc_sg', 0, NULL, 'world:physics/120'),
  ('ev:hearing_aid_amplifies', 'obj:hearing_aid', 'sg', 'усиливать/усилить', 'звук:acc_sg', 0, NULL, 'world:physics/120'),
  ('ev:megaphone_amplifies', 'obj:megaphone', 'sg', 'усиливать/усилить', 'звук:acc_sg', 0, NULL, 'world:physics/120'),
  ('ev:defectoscope_finds', 'obj:ultrasonic_defectoscope', 'sg', 'находить/найти', 'дефект:acc_sg', 0, NULL, 'world:physics/120'),
  ('ev:ultrasonic_cleaner_cleans', 'obj:ultrasonic_cleaner', 'sg', 'очищать/очистить', 'поверхность:acc_sg', 0, NULL, 'world:physics/120'),
  ('ev:acoustic_panel_absorbs', 'obj:acoustic_panel', 'sg', 'поглощать/поглотить', 'звук:acc_sg', 0, NULL, 'world:physics/120'),
  ('ev:dictaphone_records', 'obj:dictaphone', 'sg', 'записывать/записать', 'звук:acc_sg', 0, NULL, 'world:physics/120');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:sound_reflects', 'ev:echo_sounder_measures', 1, 'world:physics/120'),
  ('ev:sound_reflects', 'ev:sonar_locates', 1, 'world:physics/120'),
  ('ev:sound_spreads', 'ev:hydrophone_receives', 1, 'world:physics/120'),
  ('ev:amplifier_amplifies', 'ev:sound_spreads', 1, 'world:physics/120'),
  ('ev:sound_appears', 'ev:noise_meter_measures', 1, 'world:physics/120'),
  ('ev:sound_appears', 'ev:hearing_aid_amplifies', 1, 'world:physics/120'),
  ('ev:sound_appears', 'ev:megaphone_amplifies', 1, 'world:physics/120'),
  ('ev:sound_reflects', 'ev:defectoscope_finds', 1, 'world:physics/120'),
  ('ev:oscillation_repeats', 'ev:ultrasonic_cleaner_cleans', 1, 'world:physics/120'),
  ('ev:sound_spreads', 'ev:acoustic_panel_absorbs', 1, 'world:physics/120'),
  ('ev:sound_appears', 'ev:dictaphone_records', 1, 'world:physics/120');
