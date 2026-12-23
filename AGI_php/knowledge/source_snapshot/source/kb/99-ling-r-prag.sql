CREATE TABLE IF NOT EXISTS rita_ling_r_act (
  id TEXT PRIMARY KEY,
  layer TEXT NOT NULL,
  name TEXT NOT NULL,
  condition TEXT NOT NULL,
  effect TEXT NOT NULL,
  example TEXT NOT NULL,
  counter TEXT NOT NULL,
  source TEXT NOT NULL,
  status TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_ling_r_rule (
  id TEXT PRIMARY KEY,
  act_id TEXT NOT NULL,
  layer TEXT NOT NULL,
  name TEXT NOT NULL,
  condition TEXT NOT NULL,
  effect TEXT NOT NULL,
  example TEXT NOT NULL,
  counter TEXT NOT NULL,
  source TEXT NOT NULL,
  status TEXT NOT NULL,
  FOREIGN KEY (act_id) REFERENCES rita_ling_r_act(id)
);
CREATE TABLE IF NOT EXISTS rita_ling_r_act_meta (
  act_id TEXT PRIMARY KEY,
  pattern TEXT NOT NULL,
  speaker_role TEXT NOT NULL,
  addressee_role TEXT NOT NULL,
  why TEXT NOT NULL,
  priority INTEGER NOT NULL,
  FOREIGN KEY (act_id) REFERENCES rita_ling_r_act(id)
);
CREATE TABLE IF NOT EXISTS rita_ling_r_context_act (
  id TEXT PRIMARY KEY,
  layer TEXT NOT NULL,
  name TEXT NOT NULL,
  condition TEXT NOT NULL,
  effect TEXT NOT NULL,
  example TEXT NOT NULL,
  counter TEXT NOT NULL,
  source TEXT NOT NULL,
  status TEXT NOT NULL,
  sentence_pattern TEXT NOT NULL,
  context_key TEXT NOT NULL,
  context_pattern TEXT NOT NULL,
  act_id TEXT NOT NULL,
  purpose TEXT NOT NULL,
  why TEXT NOT NULL,
  priority INTEGER NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_ling_r_rule_meta (
  rule_id TEXT PRIMARY KEY,
  pattern TEXT NOT NULL,
  why TEXT NOT NULL,
  priority INTEGER NOT NULL,
  is_indirect INTEGER NOT NULL DEFAULT 0,
  FOREIGN KEY (rule_id) REFERENCES rita_ling_r_rule(id)
);

CREATE TABLE IF NOT EXISTS rita_ling_r_feature (
  id TEXT PRIMARY KEY,
  name TEXT NOT NULL,
  condition TEXT NOT NULL,
  pattern TEXT NOT NULL,
  effect TEXT NOT NULL,
  example TEXT NOT NULL,
  counter TEXT NOT NULL,
  source TEXT NOT NULL,
  status TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_ling_r_feature_rule (
  id TEXT PRIMARY KEY,
  act_id TEXT NOT NULL,
  required_features TEXT NOT NULL,
  purpose TEXT NOT NULL,
  why TEXT NOT NULL,
  direct INTEGER NOT NULL,
  priority INTEGER NOT NULL,
  example TEXT NOT NULL,
  counter TEXT NOT NULL,
  source TEXT NOT NULL,
  status TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_asm_op (
  mnem VARCHAR(16) PRIMARY KEY,
  code INTEGER NOT NULL,
  operands INTEGER NOT NULL,
  meaning TEXT NOT NULL,
  example TEXT NOT NULL
);
REPLACE INTO rita_asm_op (mnem, code, operands, meaning, example) VALUES
  ('SPA', 176, -1, 'речевой акт', 'SPA directive, просьба'),
  ('IMQ', 177, -1, 'импликатура', 'IMQ quantity, не все');

CREATE TABLE IF NOT EXISTS rita_ling_r_maxim (
  id TEXT PRIMARY KEY,
  layer TEXT NOT NULL,
  name TEXT NOT NULL,
  condition TEXT NOT NULL,
  effect TEXT NOT NULL,
  example TEXT NOT NULL,
  counter TEXT NOT NULL,
  source TEXT NOT NULL,
  status TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_ling_r_maxim_meta (
  id TEXT PRIMARY KEY,
  maxim_id TEXT NOT NULL,
  pattern TEXT NOT NULL,
  context_key TEXT NOT NULL,
  context_value TEXT NOT NULL,
  violation TEXT NOT NULL,
  inference TEXT NOT NULL,
  priority INTEGER NOT NULL,
  FOREIGN KEY (maxim_id) REFERENCES rita_ling_r_maxim(id)
);
CREATE TABLE IF NOT EXISTS rita_ling_r_presup (
  id TEXT PRIMARY KEY,
  layer TEXT NOT NULL,
  name TEXT NOT NULL,
  trigger TEXT NOT NULL,
  assumption TEXT NOT NULL,
  condition TEXT NOT NULL,
  effect TEXT NOT NULL,
  example TEXT NOT NULL,
  counter TEXT NOT NULL,
  source TEXT NOT NULL,
  status TEXT NOT NULL,
  priority INTEGER NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_ling_r_compose (
  position INTEGER PRIMARY KEY,
  step TEXT NOT NULL,
  instruction TEXT NOT NULL,
  example TEXT NOT NULL,
  counter TEXT NOT NULL,
  source TEXT NOT NULL,
  status TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_ling_r_reply (
  kind TEXT PRIMARY KEY,
  layer TEXT NOT NULL,
  name TEXT NOT NULL,
  template TEXT NOT NULL,
  condition TEXT NOT NULL,
  effect TEXT NOT NULL,
  example TEXT NOT NULL,
  counter TEXT NOT NULL,
  source TEXT NOT NULL,
  status TEXT NOT NULL
);

REPLACE INTO rita_ling_r_maxim (id, layer, name, condition, effect, example, counter, source, status) VALUES
  ('quantity','pragmatics','максима количества','сообщать не меньше и не больше нужного','объём сообщения соответствует цели и данным','Некоторые данные подтверждены.; Все измерения проверены.','Все данные подтверждены. при известной неполной проверке','Грайс; идеи своими словами','ready'),
  ('quality','pragmatics','максима качества','сообщать обоснованное и не выдавать сомнительное за факт','сообщение подаётся как достоверное только при основании','Измерение подтверждено.; Возможно, причина иная.','Точно сработает. без основания','Грайс; идеи своими словами','ready'),
  ('relation','pragmatics','максима отношения','говорить по существу текущей цели','ответ связан с вопросом и задачей','Отчёт отвечает на поставленный вопрос.; Причина относится к поломке.','Кстати, вчера был дождь. в ответ на расчёт','Грайс; идеи своими словами','ready'),
  ('manner','pragmatics','максима способа','избегать неясности, двусмысленности и лишней сложности','форма сообщения облегчает понимание','Сначала затяни болт, затем проверь момент.; Поясню термин.','Сделай это там, тогда, как обычно.','Грайс; идеи своими словами','ready'),
  ('politeness','pragmatics','максима вежливости','учитывать лицо адресата и цену действия','просьба или отказ сохраняет уважение и выбор адресата','Пожалуйста, проверь расчёт.; Если удобно, ответь позже.','Немедленно проверь расчёт, ты обязан.','Лич и Браун и Левинсон; идеи своими словами','ready');

REPLACE INTO rita_ling_r_maxim_meta (id, maxim_id, pattern, context_key, context_value, violation, inference, priority) VALUES
  ('r-quantity-partial','quantity','(некоторые|несколько|часть)','evidence','partial','сообщено меньше возможного полного объёма','не все элементы входят в утверждение',90),
  ('r-quality-hedge','quality','(возможно|вероятно|похоже)','evidence','uncertain','говорящий не принимает истину безоговорочно','вывод требует проверки',80),
  ('r-relation-shift','relation','(кстати|между прочим)','topic','shifted','ответ отступает от текущей темы','говорящий временно меняет тему',70),
  ('r-manner-opaque','manner','(там|тогда|как обычно)','clarity','opaque','форма оставляет способ действия неясным','нужна дополнительная конкретизация',60),
  ('r-politeness-request','politeness','(пожалуйста|если удобно|не мог бы)','face','protected','просьба смягчена и оставляет адресату возможность отказа','ожидается кооперативный, но не принудительный ответ',50);

REPLACE INTO rita_ling_r_presup (id, layer, name, trigger, assumption, condition, effect, example, counter, source, status, priority) VALUES
  ('r-presup-again','pragmatics','снова','снова','событие уже происходило ранее','наречие повторности присутствует','сохраняется факт предыдущего события','Ты снова опоздал.; Она снова позвонила.','Ты опоздал впервые.','Остин и Сёрль; идеи своими словами','ready',90),
  ('r-presup-stop','pragmatics','перестал','перестал','событие происходило раньше и теперь прекратилось','глагол прекращения относится к прежнему действию','действие было регулярным или уже началось','Он перестал спорить.; Машина перестала шуметь.','Он не начинал спорить.','Остин и Сёрль; идеи своими словами','ready',80),
  ('r-presup-definite','pragmatics','определённое описание','(этот|тот|данный|известный) [а-яё]+','существует распознаваемый адресатом объект описания','определённая именная группа употреблена','адресат может выделить объект среди альтернатив','Этот отчёт принят.; Данная деталь заменена.','Принят какой-то отчёт.','Остин и Сёрль; идеи своими словами','ready',70);

REPLACE INTO rita_ling_r_compose (position, step, instruction, example, counter, source, status) VALUES
  (1,'цель','сначала определить, чего говорящий хочет достичь','Попросить проверить расчёт.','Начать с формы, не определив цель.','Остин и Сёрль; идеи своими словами','ready'),
  (2,'акт','выбрать тип речевого акта и условия его успешности','Выбрать просьбу.','Назвать просьбой сообщение без побуждения.','Остин и Сёрль; идеи своими словами','ready'),
  (3,'форма','выбрать прямую или косвенную языковую форму','Сформулировать вопрос-просьбу.','Смешать вопрос о факте с приказом.','Остин и Сёрль; идеи своими словами','ready'),
  (4,'вежливость','проверить уважение к адресату, ясность и достаточность','Добавить смягчение при высокой цене действия.','Усилить давление без причины.','Лич и Браун и Левинсон; идеи своими словами','ready');

REPLACE INTO rita_ling_r_reply
  (kind, layer, name, template, condition, effect, example, counter, source, status) VALUES
  ('act','pragmatics','ответ о речевом акте','речевой акт: {value}','запрошен вид речевого акта','сообщается класс и прагматическая цель найденного акта','какой это речевой акт: Передайте соль?','аннотация: Передайте соль? не запрашивает речевой акт','Остин и Сёрль; идеи своими словами','ready'),
  ('annotation','scientific_style','ответ с аннотацией','аннотация: {value}','запрошена аннотация текста','возвращаются только названные в тексте части','аннотация: В работе рассматривается влияние давления.','аннотация: Погода хорошая. не добавляет выдуманный результат','ГОСТ 7.9; идеи своими словами','ready'),
  ('tropes','poetics','ответ о тропах','тропы: {value}','запрошены тропы текста','перечисляются найденные по SQL признаки','какие тропы: ветер шепчет','какие тропы: стол стоит не доказывает троп','Томашевский; идеи своими словами','ready'),
  ('meter','poetics','ответ о размере','размер стиха: {value}','запрошен стихотворный размер','сообщается размер и схема ударений, если они найдены','размер стиха: Ветер веет','размер стиха: отчёт готов не является стиховой строкой','Томашевский; идеи своими словами','ready');

REPLACE INTO rita_ling_r_act (id, layer, name, condition, effect, example, counter, source, status) VALUES
  ('representative','pragmatics','репрезентатив','сообщение о положении дел','representative, сообщение о положении дел','Я думаю, это верно.; Сообщаю: заседание началось.','Передай соль.','Остин и Сёрль; идеи своими словами','ready'),
  ('directive','pragmatics','директив','побуждение адресата к действию','directive, побуждение адресата к действию','Передайте соль.; Пожалуйста, помогите.','Обещаю прийти.','Остин и Сёрль; идеи своими словами','ready'),
  ('commissive','pragmatics','комиссив','обязательство говорящего','обязательство говорящего','Обещаю прийти.; Гарантирую результат.','Как жаль!','Остин и Сёрль; идеи своими словами','ready'),
  ('expressive','pragmatics','экспрессив','выражение состояния или оценки','выражение состояния или оценки','Как жаль!; Спасибо за помощь.','Объявляю заседание открытым.','Остин и Сёрль; идеи своими словами','ready'),
  ('declaration','pragmatics','декларация','изменение общественного положения дел словами','изменение общественного положения дел словами','Объявляю заседание открытым.; Назначаю вас ответственным.','Я думаю, заседание открыто.','Остин и Сёрль; идеи своими словами','ready');

REPLACE INTO rita_ling_r_act_meta (act_id, pattern, speaker_role, addressee_role, why, priority) VALUES
  ('representative','.+','говорящий','слушающий','сообщение представляет содержание как соответствующее действительности',50),
  ('directive','(передай|передадите|дай|дайте|сделай|сделайте|помоги|помогите|пожалуйста|надо|нужно)','говорящий','адресат','говорящий стремится изменить действие адресата',80),
  ('commissive','(обещаю|обязуюсь|клянусь|гарантирую|постараюсь)','говорящий','слушающий','говорящий принимает на себя будущую обязанность',90),
  ('expressive','(как жаль|как здорово|рад|жаль|сожалею|поздравляю|спасибо|ура)','говорящий','слушающий','говорящий выражает отношение к ситуации',70),
  ('declaration','(объявляю|назначаю|провозглашаю|крещу|объявляется)','говорящий','участники ситуации','высказывание действует при наличии полномочия и процедуры',100);

REPLACE INTO rita_ling_r_context_act
  (id, layer, name, condition, effect, example, counter, source, status, sentence_pattern, context_key, context_pattern, act_id, purpose, why, priority) VALUES
  ('r-context-cold-window','pragmatics','косвенная просьба об окне','описание холода связано с закрытым окном или проветриванием','просьба открыть окно или изменить обстановку','Здесь холодно. при контексте «окно закрыто».; В комнате холодно. при цели «проветрить».','Здесь холодно. без цели и обстановки действия','Остин и Сёрль; идеи своими словами','ready','(здесь|в комнате|у нас) холодно','context','(окно|проветр|закрыт)','directive','просьба изменить обстановку','говорящий сообщает состояние, но обстановка делает релевантным действие адресата',90),
  ('r-context-dark-light','pragmatics','косвенная просьба о свете','описание темноты связано с доступным выключателем или лампой','просьба включить свет','Здесь темно. при контексте «выключатель рядом».; В комнате темно. при цели «включить лампу».','Здесь темно. в разговоре о ночном пейзаже без адресата','Остин и Сёрль; идеи своими словами','ready','(здесь|в комнате|у нас) темно','context','(выключател|ламп|свет)','directive','просьба включить свет','контекст доступного действия превращает сообщение о состоянии в косвенное побуждение',80),
  ('r-context-late-finish','pragmatics','косвенное предложение завершить','оценка позднего времени связана с целью окончания работы','предложение завершить действие','Уже поздно. при цели «закончить работу».; Уже поздно. при контексте «пора уходить».','Уже поздно. как ответ о времени восхода без цели действия','Остин и Сёрль; идеи своими словами','ready','уже поздно','context','(законч|уход|пора)','directive','предложение завершить действие','временная оценка получает побудительный смысл только при доступной цели',70);

REPLACE INTO rita_ling_r_rule (id,act_id,layer,name,condition,effect,example,counter,source,status) VALUES
  ('r-directive-question','directive','pragmatics','косвенная просьба','вопросительная форма с признаком передать или дать','directive, косвенная просьба, а не запрос о способности','Не передадите соль?; Не дадите книгу?','Передайте соль.','Остин и Сёрль; идеи своими словами','ready'),
  ('r-success-directive','directive','pragmatics','условие успешности директива','адресат способен выполнить действие и понимает побуждение','адресат должен распознать действие и иметь возможность его выполнить','Передайте соль.; Помогите мне.','Я вчера передал соль.','Остин и Сёрль; идеи своими словами','ready'),
  ('r-success-commissive','commissive','pragmatics','условие успешности комиссива','говорящий контролирует обещанное будущее действие','обещание требует будущего действия говорящего','Обещаю прийти.; Гарантирую результат.','Я уже пришёл.','Остин и Сёрль; идеи своими словами','ready'),
  ('r-success-declaration','declaration','pragmatics','условие успешности декларации','говорящий имеет полномочие и соблюдена процедура','декларация действует только в подходящей институциональной обстановке','Объявляю заседание открытым.; Назначаю вас ответственным.','Я считаю заседание открытым.','Остин и Сёрль; идеи своими словами','ready'),
  ('r-expressive-exclamation','expressive','pragmatics','экспрессивная интонация','восклицательная форма с оценочным выражением','восклицание выражает состояние, а не обязательство адресата','Как жаль!; Как здорово!','Заседание открыто.','Остин и Сёрль; идеи своими словами','ready');

REPLACE INTO rita_ling_r_rule_meta (rule_id, pattern, why, priority, is_indirect) VALUES
  ('r-directive-question','(не передадите|не дадите|передадите ли|дадите ли)','адресат распознаёт просьбу по вопросу и контексту',10,1),
  ('r-success-directive','(передай|передадите|дай|дайте|помоги|помогите)','директив достигает цели при доступном действии адресата',2,0),
  ('r-success-commissive','(обещаю|обязуюсь|гарантирую)','комиссив связывает говорящего с будущим действием',2,0),
  ('r-success-declaration','(объявляю|назначаю)','декларативный акт требует полномочия и процедуры',2,0),
  ('r-expressive-exclamation','(как жаль|как здорово|ура)','оценочная интонация усиливает экспрессивный акт',2,0);

REPLACE INTO rita_ling_r_feature (id, name, condition, pattern, effect, example, counter, source, status) VALUES
  ('feature.question','question','высказывание заканчивается вопросительным знаком','\?$','вопросительная форма', 'Вы готовы?; Ты согласен?', 'Вы готовы.', 'Русская грамматика 1980; идеи своими словами', 'ready'),
  ('feature.modal','modal','предикат содержит глагол возможности или желания','\b(мож(ешь|ете|ет|ем|ут)|хоч(ешь|ете|ет|ем|ут)|жел(аешь|аете|ает))\b','модальность возможности или желания','Можете проверить расчёт?; Хочешь открыть дверь?', 'Проверьте расчёт.', 'Русская грамматика 1980; идеи своими словами', 'ready'),
  ('feature.second','second_person','есть местоимение второго лица или личная форма второго лица','(^|\s)(ты|вы|тебе|вам|тебя|вас)(\s|$)|\b[а-яё-]*(ешь|ишь|ете|ите)\b','адресат второго лица','Вы проверите узел?; Ты откроешь дверь?', 'Он проверит узел.', 'Русская грамматика 1980; идеи своими словами', 'ready'),
  ('feature.neg_future_second','neg_future_second','частица не соединена с формой второго лица будущего времени','\bне\s+[а-яё-]+(ешь|ишь|ете|ите)\b','отрицательное побуждение в вопросе','Вы не закроете дверь?; Ты не проверишь узел?', 'Он не закроет дверь.', 'Русская грамматика 1980; идеи своими словами', 'ready'),
  ('feature.action','addressee_action','есть инфинитив либо форма действия второго лица','\b[а-яё-]+(ть|ться|ешь|ишь|ете|ите|й|йте)\b','действие адресата','Можете открыть дверь?; Ты проверишь узел?', 'Дверь открыта.', 'Русская грамматика 1980; идеи своими словами', 'ready'),
  ('feature.imperative','imperative','глагол имеет форму повелительного наклонения','(^|\s)[а-яё-]+(й|йте|и|ите)([.!?,]|\s|$)','прямое побуждение адресата','Откройте дверь.; Проверь узел.', 'Дверь открыта.', 'Русская грамматика 1980; идеи своими словами', 'ready'),
  ('feature.promise','promise','глагол обещания или обязательства относится к говорящему','(^|\s)я\s+(обеща(ю|ем)|клянусь|обязуюсь|гарантирую)|(^|\s)(обеща(ю|ем)|клянусь|обязуюсь|гарантирую)\b','обязательство говорящего','Клянусь завершить работу.; Обязуюсь прислать отчёт.', 'Он завершил работу.', 'Остин и Сёрль; идеи своими словами', 'ready'),
  ('feature.future_commitment','future_commitment','говорящий в первом лице соотносит себя с будущим действием','(^|\s)я\s+(буду|стану)\s+[а-яё-]+','обязательство говорящего в будущем','Я буду проверять узел.; Я стану вести журнал.', 'Он проверяет узел.', 'Остин и Сёрль; идеи своими словами', 'ready'),
  ('feature.expressive','evaluation','восклицание содержит оценку или состояние говорящего','(!.*\b(прекрасн|ужасн|великолепн|замечательн|жаль|рад|счастлив|люблю|ненавиж|поздравля))|(\b(прекрасн|ужасн|великолепн|замечательн|жаль|рад|счастлив|люблю|ненавиж|поздравля)[^.!?]*!)','оценочное состояние говорящего','Как замечательно!; Это ужасно!', 'Работа завершена.', 'Остин и Сёрль; идеи своими словами', 'ready');

REPLACE INTO rita_ling_r_feature_rule (id, act_id, required_features, purpose, why, direct, priority, example, counter, source, status) VALUES
  ('r-feature-directive-modal','directive','question,modal,second_person,addressee_action','directive, косвенная просьба к адресату','вопрос соединяет модальность возможности или желания, второго адресата и действие',0,120,'Можете проверить узел?; Хотите открыть дверь?','Вы проверяете узел.','Остин и Сёрль; идеи своими словами','ready'),
  ('r-feature-directive-negative','directive','question,neg_future_second,addressee_action','directive, косвенная просьба к адресату','вопрос содержит отрицание с формой второго лица будущего времени и действие',0,120,'Вы не закроете дверь?; Ты не проверишь узел?','Он не закроет дверь.','Остин и Сёрль; идеи своими словами','ready'),
  ('r-feature-imperative','directive','imperative','directive, прямое побуждение адресата','повелительная форма прямо называет действие адресата',1,119,'Откройте дверь.; Проверь узел.','Узел проверен.','Остин и Сёрль; идеи своими словами','ready'),
  ('r-feature-commissive','commissive','promise','commissive, обязательство говорящего','глагол обещания или обязательства имеет говорящего субъектом',1,115,'Клянусь завершить работу.; Обязуюсь прислать отчёт.','Отчёт уже отправлен.','Остин и Сёрль; идеи своими словами','ready'),
  ('r-feature-future-commissive','commissive','future_commitment','commissive, обязательство говорящего в будущем','форма первого лица будущего времени соотносит действие с обязательством говорящего',1,114,'Я буду проверять узел.; Я стану вести журнал.','Он проверяет узел.','Остин и Сёрль; идеи своими словами','ready'),
  ('r-feature-expressive','expressive','evaluation','expressive, оценочное состояние говорящего','восклицание с оценкой выражает состояние, а не побуждение',1,110,'Как замечательно!; Как ужасно!','Работа завершена.','Остин и Сёрль; идеи своими словами','ready');

-- Грамматические признаки речевого акта (D-635m): классы слов для признаков, которые раньше искались только окончаниями
-- форм («мож(ешь|ете)» не видел «могли бы»). Признак считает код по лемме и граммемам разбора порта word.
CREATE TABLE IF NOT EXISTS rita_ling_r_lexclass (lemma VARCHAR(40) NOT NULL, class VARCHAR(40) NOT NULL, PRIMARY KEY (lemma, class));
REPLACE INTO rita_ling_r_lexclass (lemma, class) VALUES
 ('мочь', 'modal'), ('смочь', 'modal'), ('хотеть', 'modal'), ('захотеть', 'modal'), ('желать', 'modal'), ('уметь', 'modal'),
 ('можно', 'modal'), ('нельзя', 'modal'), ('подсказать', 'addressee_service'), ('помочь', 'addressee_service'),
 ('бы', 'subjunctive'), ('ты', 'second_person'), ('вы', 'second_person'), ('твой', 'second_person'), ('ваш', 'second_person');
REPLACE INTO rita_ling_r_feature_rule (id, act_id, required_features, purpose, why, direct, priority, example, counter, source, status) VALUES
 ('r-feature-directive-permission', 'directive', 'question,modal,addressee_action', 'косвенная просьба: вопрос о возможности действия', 'вопрос с модальным словом возможности и инфинитивом — просьба о действии или разрешении', 0, 40, 'Можно попросить счёт?', 'Можно ли было это предвидеть? — риторический вопрос', 'Сёрль, косвенные речевые акты: вопрос об условии успешности', 'ready'),
 ('r-feature-question-info', 'directive', 'question', 'вопрос — запрос сведений у адресата', 'вопрос по Сёрлю — директив: говорящий побуждает адресата сообщить сведения', 1, 5, 'Ты вчера был в кино?', 'Не передадите соль? — косвенная просьба, а не запрос сведений', 'Сёрль, классификация иллокутивных актов', 'ready');
