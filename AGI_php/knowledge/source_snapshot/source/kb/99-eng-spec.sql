-- Служебные буквы и слова для понимания инженерного задания (D-431m): в PHP их нет, только в данных.
DELETE FROM rita_order WHERE version = 1 AND tbl IN ('word.fold', 'word.vowel', 'unit.of', 'port.sample');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('word.fold', 1, 10, 'ё', 'е', 'нормализация буквы ё при разборе задания'),
  ('word.vowel', 1, 10, 'vowels', 'аеёиоуыэюя', 'гласные: конечная гласная длинного слова отбрасывается в основе'),
  ('unit.of', 1, 10, 'of', 'в', 'служебное слово деления в записи единицы: «тонн в час»'),
  ('port.sample', 1, 10, 'eng.spec', 'Редуктор с 1500 на 300, 5,5 кВт', 'пример входа порта для самопроверки');

-- Слова границ задания (D-432m): «до 8 м» — предел, а не точное значение. Слова — данные, не PHP.
CREATE TABLE IF NOT EXISTS rita_spec_bound (
  word    VARCHAR(30) NOT NULL PRIMARY KEY,
  op      VARCHAR(4)  NOT NULL,
  pair    INTEGER     NOT NULL DEFAULT 0,
  note_ru TEXT,
  source  VARCHAR(40) NOT NULL
);
DELETE FROM rita_spec_bound;
REPLACE INTO rita_spec_bound (word, op, pair, note_ru, source) VALUES
  ('до', '<=', 0, 'верхний предел: не больше', 'D-432m'),
  ('не более', '<=', 0, '', 'D-432m'),
  ('не больше', '<=', 0, '', 'D-432m'),
  ('максимум', '<=', 0, '', 'D-432m'),
  ('не выше', '<=', 0, '', 'D-432m'),
  ('в пределах', '<=', 0, '', 'D-432m'),
  ('от', '>=', 1, 'нижний предел: не меньше; пара «от A до B» — две границы', 'D-432m'),
  ('не менее', '>=', 0, '', 'D-432m'),
  ('не меньше', '>=', 0, '', 'D-432m'),
  ('минимум', '>=', 0, '', 'D-432m'),
  ('не ниже', '>=', 0, '', 'D-432m'),
  ('свыше', '>=', 0, '', 'D-432m');

-- Движок инженерного задания (f2-2-1; Rita/ai-engineer/02, 10, 13): обороты речи человека → слоты rita-spec/1.
-- Оборот, понятие картины мира, знак и единица по умолчанию — строки данных; в PHP только порядок разбора.
CREATE TABLE IF NOT EXISTS rita_spec_cue (
  id             VARCHAR(40)  NOT NULL PRIMARY KEY,
  slot_kind      VARCHAR(20)  NOT NULL, -- target | bound | env | criterion | duty
  pattern_lemmas VARCHAR(160) NOT NULL, -- варианты лемм через «|»
  concept        VARCHAR(60)  NOT NULL, -- obj:mass_flow, obj:lift_height, exec:outdoor...
  op             VARCHAR(8)   NOT NULL DEFAULT '==', -- <= | >= | == | in
  unit_default   VARCHAR(20)  NOT NULL DEFAULT '',
  source         VARCHAR(80)  NOT NULL,
  note_ru        TEXT
);
DELETE FROM rita_spec_cue;
REPLACE INTO rita_spec_cue (id, slot_kind, pattern_lemmas, concept, op, unit_default, source, note_ru) VALUES
  ('cue.target.flow','target','производительност|подач|расход|поток|пропускн','obj:mass_flow','==','кг/с','f2-2-1','сколько вещества проходит в единицу времени'),
  ('cue.target.lift','target','подъём|подъем','obj:lift_height','==','м','f2-2-1','на какую высоту поднимается груз'),
  ('cue.target.head','target','напор','obj:head','==','м','f2-2-2','требуемый напор насоса или сети'),
  ('cue.target.power','target','мощност','obj:power','==','Вт','f2-2-1','мощность привода на входе'),
  ('cue.target.rpm','target','частот|оборот','obj:rpm','==','об/мин','f2-2-1','частота вращения вала'),
  ('cue.target.volume','target','объём|объем|вместимост','obj:volume','==','м³','f2-2-1','объём рабочей камеры или бункера'),
  ('cue.target.torque','target','момент|крутящ','obj:torque','==','Н·м','f2-2-1','крутящий момент на валу'),
  ('cue.target.force','target','усили|нагрузк','obj:force','==','Н','f2-2-1','усилие или нагрузка на звено'),
  ('cue.bound.length','bound','длин|габарит','obj:length','<=','м','f2-2-1','предельная длина или габарит'),
  ('cue.bound.width','bound','ширин','obj:width','<=','м','f2-2-1','предельная ширина'),
  ('cue.bound.height','bound','высот','obj:height','<=','м','f2-2-1','предельная высота'),
  ('cue.bound.voltage','bound','напряжени|питани','obj:voltage','==','В','f2-2-1','напряжение питания сети'),
  ('cue.bound.mass','bound','масс|вес','obj:mass','<=','кг','f2-2-1','предельная масса изделия'),
  ('cue.bound.pressure','bound','давлени','obj:pressure','<=','Па','f2-2-1','предельное давление'),
  ('cue.bound.temperature','bound','температур','obj:temperature','<=','К','f2-2-1','предельная рабочая температура'),
  ('cue.crit.cost','criterion','цен|стоимост|бюджет','obj:cost','<=','руб','f2-2-1','предельная цена изделия'),
  ('cue.crit.noise','criterion','шум|тишин','obj:noise','<=','дБ','f2-2-1','предельный уровень шума'),
  ('cue.duty.life','duty','ресурс|срок служб|наработк','obj:service_life','>=','ч','f2-2-1','требуемый ресурс работы'),
  ('cue.duty.storage','duty','хранени','obj:storage_life','>=','ч','f2-2-1','требуемый срок хранения'),
  ('cue.env.outdoor','env','улиц|снаружи|открыт','exec:outdoor','in','','f2-2-1','работа на открытом воздухе'),
  ('cue.env.canopy','env','навес','exec:outdoor_canopy','in','','f2-2-1','работа на улице под навесом'),
  ('cue.env.indoor','env','цех|помещени|внутри|закрыт','exec:indoor','in','','f2-2-1','работа в закрытом помещении'),
  ('cue.env.marine','env','морск|солён|солен|соль','exec:marine','in','','f2-2-1','морская вода и соль в воздухе'),
  ('cue.env.vacuum','env','вакуум','exec:vacuum','in','','f2-2-1','работа в вакууме'),
  ('cue.env.underwater','env','подводн|погруж','exec:underwater','in','','f2-2-1','работа под водой'),
  -- Рабочее вещество (f2-2-3): названо — из rita_measure подтягиваются его свойства (плотность, вязкость,
  -- температура кипения и замерзания, угол естественного откоса, пищевой класс). Слова — данные, не PHP.
  ('cue.subst.water','substance','вода|воды|воду|водой|воде','obj:water','==','','f2-2-3','рабочее тело — вода'),
  ('cue.subst.grain','substance','зерно|зерна|зерну|зерном|зернов','obj:grain','==','','f2-2-3','сыпучее вещество — зерно'),
  ('cue.subst.sand','substance','песок|песка|песку|песком|песочн','obj:sand','==','','f2-2-3','сыпучее вещество — песок'),
  ('cue.subst.milk','substance','молоко|молока|молоку|молоком','obj:milk','==','','f2-2-3','пищевое вещество — молоко'),
  ('cue.subst.air','substance','воздух|воздуха|воздухом|воздушн','obj:air','==','','f2-2-3','рабочее тело — воздух');

-- Требования среды (f2-2-1; Rita/ai-engineer/02): из среды исполнения выводятся инженерные ограничения —
-- степень защиты оболочки, климатическое исполнение, коррозионная стойкость, материал, температурный диапазон.
CREATE TABLE IF NOT EXISTS rita_env_requirement (
  env_id    VARCHAR(40) NOT NULL,
  req_code  VARCHAR(50) NOT NULL, -- ip_rating, corrosion_group, temp_min, temp_max
  op        VARCHAR(8)  NOT NULL,
  val_str   VARCHAR(60) NOT NULL,
  standard  VARCHAR(60) NOT NULL,
  why_ru    TEXT        NOT NULL,
  source    VARCHAR(80) NOT NULL,
  PRIMARY KEY (env_id, req_code)
);
DELETE FROM rita_env_requirement;
REPLACE INTO rita_env_requirement (env_id, req_code, op, val_str, standard, why_ru, source) VALUES
  ('exec:outdoor','ip_rating','>=','IP54','ГОСТ 14254-2015','открытый воздух: защита от пыли и брызг','f2-2-1'),
  ('exec:outdoor','climatic','==','У2','ГОСТ 15150-69','умеренный климат, работа на открытом воздухе','f2-2-1'),
  ('exec:outdoor','temp_min','<=','-40','ГОСТ 15150-69','нижняя температура умеренного климата','f2-2-1'),
  ('exec:outdoor','temp_max','>=','+40','ГОСТ 15150-69','верхняя температура умеренного климата','f2-2-1'),
  ('exec:outdoor_canopy','ip_rating','>=','IP54','ГОСТ 14254-2015','под навесом: пыль и косой дождь','f2-2-1'),
  ('exec:outdoor_canopy','climatic','==','У2','ГОСТ 15150-69','навес не снимает климатических требований','f2-2-1'),
  ('exec:indoor','ip_rating','>=','IP21','ГОСТ 14254-2015','закрытое помещение: защита от крупных предметов','f2-2-1'),
  ('exec:indoor','climatic','==','У3','ГОСТ 15150-69','умеренный климат в закрытом помещении','f2-2-1'),
  ('exec:marine','ip_rating','>=','IP56','ГОСТ 14254-2015','морская вода: сильные струи и волны','f2-2-1'),
  ('exec:marine','corrosion_group','>=','3','ГОСТ 15150-69','морская атмосфера: высокая коррозионная активность','f2-2-1'),
  ('exec:marine','material','==','mat:12x18n10t','ГОСТ 5632-2014','коррозионностойкая сталь для морской среды','f2-2-1'),
  ('exec:vacuum','outgassing','==','low','ISO 3529-1','вакуум: минимум газовыделения материалов','f2-2-1'),
  ('exec:vacuum','material','==','mat:12x18n10t','ГОСТ 5632-2014','нержавеющая сталь для вакуумных камер','f2-2-1'),
  ('exec:underwater','ip_rating','>=','IP68','ГОСТ 14254-2015','длительное погружение в воду','f2-2-1'),
  ('exec:underwater','corrosion_group','>=','3','ГОСТ 15150-69','вода: повышенная коррозионная активность','f2-2-1'),
  -- Наследование сред (f2-2-3): требования поверхности Земли видит любая её подчинённая среда.
  ('exec:earth_surface','gravity','==','9.81','СП 20.13330.2016','поверхность Земли: ускорение свободного падения','f2-2-3'),
  -- Пищевое вещество (food_grade в rita_measure) само тянет требования из этой среды (f2-2-3).
  ('subst:food_grade','material','==','mat:12x18n10t','ГОСТ 5632-2014','пищевое вещество: коррозионностойкая сталь AISI 304','f2-2-3'),
  ('subst:food_grade','seal','==','sanitary','ГОСТ 12.2.135-84','пищевое вещество: санитарные уплотнения','f2-2-3');

-- Среды исполнения для требований выше: наследуют от поверхности Земли, вакуум — от Вселенной. В PHP их нет.
REPLACE INTO rita_exec_env (id, parent, name_ru, note_ru, source) VALUES
  ('exec:indoor','exec:earth_surface','в закрытом помещении','цех или помещение: стабильные условия, нет осадков','f2-2-1'),
  ('exec:outdoor','exec:earth_surface','на открытом воздухе','улица без укрытия: пыль, влага, солнце','f2-2-1'),
  ('exec:outdoor_canopy','exec:earth_surface','под навесом','улица под укрытием: без прямого дождя','f2-2-1'),
  ('exec:marine','exec:earth_surface','в морской среде','морская вода и соль в воздухе','f2-2-1'),
  ('exec:vacuum','exec:universe','в вакууме','без атмосферы: минимум газовыделения','f2-2-1');

-- Арбитр прочтений (f2-1-1, Rita/ai-engineer/02, 13): соревнование входных шлюзов по покрытию слов. Веса счёта,
-- шлюзы записи в память и выключатель — данные, в PHP только порядок работы.
DELETE FROM rita_order WHERE version = 1 AND tbl IN ('arbitrator.weight', 'arbitrator.learn_gate', 'arbitrator.gate');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('guard', 1, 130, 'arbitrator', 'on', 'соревнование входных шлюзов по покрытию содержательных слов'),
  ('arbitrator.weight', 1, 10, 'cov', '10.0', 'доля покрытых содержательных токенов реплики'),
  ('arbitrator.weight', 1, 20, 'unexpl', '2.5', 'штраф за каждое необъяснённое существительное/глагол/число'),
  ('arbitrator.weight', 1, 30, 'spec_formal', '3.0', 'бонус точного решателя: формальная математика, ТЗ, закон'),
  ('arbitrator.weight', 1, 40, 'spec_deduce', '2.5', 'бонус логического вывода по посылкам реплики'),
  ('arbitrator.weight', 1, 50, 'spec_world', '1.5', 'бонус прямого ответа по связи картины мира'),
  ('arbitrator.weight', 1, 60, 'learn_on_ask', '50.0', 'запретительный штраф шлюзу записи при наличии вопроса'),
  ('arbitrator.weight', 1, 70, 'ambig_delta', '0.35', 'порог близости двух смыслов для уточняющего вопроса'),
  ('arbitrator.learn_gate', 1, 10, 'learn_isa', '1', 'шлюз обучения роду: на вопросе не главный ответ'),
  ('arbitrator.learn_gate', 1, 20, 'learnTogether', '1', 'шлюз связи «вместе»'),
  ('arbitrator.learn_gate', 1, 30, 'learnProcess', '1', 'шлюз обучения процессу'),
  ('arbitrator.learn_gate', 1, 40, 'toldStore', '1', 'шлюз знания сеанса со слов человека'),
  -- Шлюзы входа (f2-1-2): порядок n — и порядок разрешения равного счёта, и запас точности предметной рамки.
  ('arbitrator.gate', 1, 10, 'process_scene', 'world', 'процесс из слоёв смысла и продолжение сцены'),
  ('arbitrator.gate', 1, 20, 'know_early', 'world', 'база знаний: прямой вопрос по прочитанному'),
  ('arbitrator.gate', 1, 30, 'text', 'world', 'смысл текста в разговоре'),
  ('arbitrator.gate', 1, 40, 'know_late', 'world', 'база знаний: спор источников и чужая тема'),
  ('arbitrator.gate', 1, 50, 'aware', 'world', 'осознанность: основание прошлого ответа, вопрос о себе'),
  ('arbitrator.gate', 1, 60, 'dialog', 'world', 'живой разговор: сказанное о себе, просьба, отказ'),
  ('arbitrator.gate', 1, 70, 'gist', 'world', 'разговор о произведении через базу смысла'),
  ('arbitrator.gate', 1, 80, 'text_read', 'world', 'явная команда разбора текста на сущности');

-- Рабочие вещества (f2-2-3): понятие зерна и справочные свойства веществ для подтягивания в rita-spec/1.
-- Свойства берутся из rita_measure по понятию substances; числовые значения — точной дробью num/den.
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:grain','object','зерно','','','n','kb','kb:99-eng-spec','kb','сыпучее зерно как перерабатываемое вещество');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:grain','is_a','obj:seed',NULL,1,'kb','kb:99-eng-spec','kb');
REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:grain',1,'essential','is_a','obj:seed','зерно — семя хлебных злаков, которое перерабатывают и хранят как сыпучее сырьё','kb:99-eng-spec');
REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:water','boiling_point','температура кипения воды',100,1,'°C','при нормальном атмосферном давлении','kb','f2-2-3 — справочник физики'),
  ('obj:water','dynamic_viscosity','динамическая вязкость воды',1002,1000,'мПа·с','при 20 °C','kb','f2-2-3 — IAPWS IF97'),
  ('obj:grain','bulk_density','насыпная плотность зерна',750,1,'кг/м³','сухое зерно для расчёта бункера','kb','f2-2-3 — справочник по хранению зерна'),
  ('obj:grain','repose_angle','угол естественного откоса зерна',30,1,'град','сухое сыпучее зерно','kb','f2-2-3 — механика сыпучих материалов'),
  ('obj:grain','moisture_storage','влажность зерна при хранении',14,1,'%','продовольственное зерно','kb','f2-2-3'),
  ('obj:grain','food_grade','пищевой класс зерна',1,1,'—','зерно — пищевое сырьё','kb','f2-2-3'),
  ('obj:sand','bulk_density','насыпная плотность песка',1600,1,'кг/м³','сухой песок','kb','f2-2-3'),
  ('obj:sand','repose_angle','угол естественного откоса песка',35,1,'град','сухой песок','kb','f2-2-3'),
  ('obj:milk','density','плотность молока',1030,1,'кг/м³','при 20 °C','kb','f2-2-3'),
  ('obj:milk','food_grade','пищевой класс молока',1,1,'—','молоко — пищевое сырьё','kb','f2-2-3'),
  ('obj:air','density','плотность воздуха',1204,1000,'кг/м³','при 20 °C, атмосферное давление','kb','f2-2-3 — ГОСТ 4401-81'),
  ('obj:air','dynamic_viscosity','динамическая вязкость воздуха',181,10000,'мПа·с','при 20 °C','kb','f2-2-3 — ГОСТ 4401-81');

-- Проверки совместности инженерного ТЗ (f2-2-4; Rita/ai-engineer/02 раздел 3, 13 раздел 3.2): нормы и русские
-- фразы — данные, в PHP только порядок. geom.height_length и geom.slope — геометрия наклонной трассы,
-- energy.hoist — закон сохранения энергии (полезная мощность подъёма против мощности привода с КПД).
CREATE TABLE IF NOT EXISTS rita_spec_check (
  check_kind  VARCHAR(40) NOT NULL PRIMARY KEY,
  n           INTEGER     NOT NULL DEFAULT 0,
  norm        DOUBLE      NOT NULL DEFAULT 0,
  near        DOUBLE      NOT NULL DEFAULT 0, -- доля предела, с которой наклон считается близким к осыпанию
  coeff       DOUBLE      NOT NULL DEFAULT 1.0, -- доля допуска (КПД привода)
  weight      DOUBLE      NOT NULL DEFAULT 0, -- вес уточняющего вопроса для порядка опроса
  a_concept   VARCHAR(60) NOT NULL,
  b_concept   VARCHAR(60) NOT NULL DEFAULT '',
  conflict_ru TEXT        NOT NULL,
  advise_ru   TEXT        NOT NULL,
  question_ru TEXT        NOT NULL,
  choices_ru  TEXT        NOT NULL DEFAULT '',
  source      VARCHAR(80) NOT NULL
);
DELETE FROM rita_spec_check;
REPLACE INTO rita_spec_check (check_kind, n, norm, near, coeff, weight, a_concept, b_concept, conflict_ru, advise_ru, question_ru, choices_ru, source) VALUES
  ('geom.height_length', 10, 0, 0, 0, 0, 'obj:lift_height', 'obj:length',
   'Высота подъёма {h} м не может быть больше длины трассы {l} м: подъём идёт по наклонной.',
   'Увеличь длину трассы или уменьши высоту подъёма.',
   'Какова длина трассы подъёма?', '', 'f2-2-4'),
  ('geom.slope', 20, 0, 0.9, 1.0, 90, 'obj:length', 'obj:lift_height',
   'Угол наклона {angle}° превышает угол естественного откоса вещества {repose}°: груз осыпется.',
   'Уменьши угол наклона: удлини трассу, примени шевронную ленту или скребковый транспортёр.',
   'Угол наклона {angle}° близок к пределу осыпания {repose}°. Как быть с наклоном?',
   'гладкая лента; шевронная лента; скребковый или шнековый транспортёр', 'f2-2-4'),
  ('energy.hoist', 30, 0, 0, 0.95, 0, 'obj:power', 'obj:mass_flow',
   'Полезная мощность подъёма {need} Вт больше допустимой {have} Вт (КПД {eta} от мощности привода {p} Вт): нарушен закон сохранения энергии.',
   'Увеличь мощность привода или снизь производительность и высоту подъёма.',
   'Какая мощность привода допустима?', '', 'f2-2-4');

-- Минимальный умный опрос (f2-2-4; Rita/ai-engineer/02 раздел 4): вопрос задаётся только по отсутствующей
-- величине, важной для конструкции, когда прочие её «нужды» уже названы. Порядок — по весу, число — rita_order.
CREATE TABLE IF NOT EXISTS rita_spec_ask (
  id          VARCHAR(40) NOT NULL PRIMARY KEY,
  concept     VARCHAR(60) NOT NULL, -- отсутствующее понятие, о котором спрашиваем
  need_csv    VARCHAR(160) NOT NULL, -- названные понятия через «|», без которых вопрос не нужен
  weight      DOUBLE      NOT NULL, -- вес вопроса для порядка опроса
  question_ru TEXT        NOT NULL,
  choices_ru  TEXT        NOT NULL DEFAULT '',
  source      VARCHAR(80) NOT NULL
);
DELETE FROM rita_spec_ask;
REPLACE INTO rita_spec_ask (id, concept, need_csv, weight, question_ru, choices_ru, source) VALUES
  ('trace', 'obj:length', 'obj:lift_height', 80, 'Какова длина трассы наклонной подачи?', 'до 6 м; от 6 до 10 м; свыше 10 м', 'f2-2-4'),
  ('flow', 'obj:mass_flow', 'obj:lift_height', 70, 'Сколько вещества поднимаем в единицу времени?', 'меньше 5 т/ч; от 5 до 20 т/ч; свыше 20 т/ч', 'f2-2-4'),
  ('drive', 'obj:power', 'obj:lift_height|obj:mass_flow', 95, 'Назван подъём груза, но не определён привод. Какой привод закладываем?', 'мотор-редуктор; лебёдка; гидропривод', 'f2-2-4'),
  ('mode', 'obj:service_life', 'obj:power', 40, 'Какой ресурс работы нужен изделию?', 'до 5 лет; от 5 до 10 лет; свыше 10 лет', 'f2-2-4');

-- Предел числа уточняющих вопросов (f2-2-4): инженер не засыпает человека анкетой из двадцати вопросов.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'spec.ask';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('spec.ask', 1, 10, 'limit', '2', 'число уточняющих вопросов: не засыпать человека анкетой');
