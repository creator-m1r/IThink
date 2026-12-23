-- Surface evidence, not executable rules. Weights are heuristic cue strengths.
CREATE TABLE IF NOT EXISTS rita_dialog_reported_speech (
 id VARCHAR(80) PRIMARY KEY,
 kind VARCHAR(40) NOT NULL,
 lead_phrase TEXT NOT NULL,
 connector_phrase TEXT NOT NULL,
 attribution VARCHAR(24) NOT NULL,
 features TEXT NOT NULL,
 examples TEXT NOT NULL,
 counterexamples TEXT NOT NULL,
 source TEXT NOT NULL
);
REPLACE INTO rita_dialog_reported_speech
(id,kind,lead_phrase,connector_phrase,attribution,features,examples,counterexamples,source) VALUES
('report.ask.he.why','reporting_frame','он спросил','почему','reported','Третье лицо и изъяснительное вопросительное слово; содержание не является вопросом нынешнего собеседника','Он спросил, почему вал нагревается?','Почему он спросил про вал? — вопрос нынешнего собеседника начинается до рамки','Русская грамматика, 1980, т. II, раздел об изъяснительных придаточных; Searle, Expression and Meaning, 1979, ch. 2; примеры авторские'),
('report.ask.she.why','reporting_frame','она спросила','почему','reported','Третье лицо и изъяснительное вопросительное слово; содержание не приписывается нынешнему собеседнику','Она спросила, почему вал нагревается?','Почему она спросила? — самостоятельный вопрос нынешнего собеседника','Русская грамматика, 1980, т. II, раздел об изъяснительных придаточных; примеры авторские'),
('report.ask.they.when','reporting_frame','они спросили','когда','reported','Третье лицо и изъяснительное вопросительное слово; точная засвидетельствованная рамка','Они спросили, когда будет готов чертёж.','Когда они спросили? — вопрос нынешнего собеседника','Русская грамматика, 1980, т. II, раздел об изъяснительных придаточных; примеры авторские'),
('report.say.he.that','reporting_frame','он сказал','что','reported','Сообщение третьего лица с изъяснительным союзом; вложенное содержание не является текущим речевым актом','Он сказал, что согласен.','Что он сказал? — вопрос нынешнего собеседника','Русская грамматика, 1980, т. II, раздел об изъяснительных придаточных; примеры авторские'),
('report.say.she.that','reporting_frame','она сказала','что','reported','Сообщение третьего лица с изъяснительным союзом','Она сказала, что не согласна.','Она сказала это и спросила меня — содержание после рамки не задано','Русская грамматика, 1980, т. II, раздел об изъяснительных придаточных; примеры авторские'),
('report.say.they.that','reporting_frame','они сказали','что','reported','Сообщение третьих лиц с изъяснительным союзом','Они сказали, что помогут.','Скажи, что они решили. — обращённая к собеседнику просьба начинается до вложения','Русская грамматика, 1980, т. II, раздел об изъяснительных придаточных; примеры авторские'),
('report.request.he.that','reporting_frame','он попросил','чтобы','reported','Просьба третьего лица с изъяснительным союзом; исполнитель не отождествляется с Ритой','Он попросил, чтобы проверили расчёт.','Он попросил Риту проверить расчёт — адресат назван, но эта карточка без союза его не разбирает','Русская грамматика, 1980, т. II, раздел об изъяснительных придаточных; Searle, Expression and Meaning, 1979, ch. 2; примеры авторские'),
('report.request.she.that','reporting_frame','она попросила','чтобы','reported','Просьба третьего лица с изъяснительным союзом','Она попросила, чтобы ей помогли.','Помоги ей, потому что она попросила. — просьба нынешнего собеседника стоит до рамки','Русская грамматика, 1980, т. II, раздел об изъяснительных придаточных; примеры авторские'),
('report.request.they.that','reporting_frame','они попросили','чтобы','reported','Просьба третьих лиц с изъяснительным союзом','Они попросили, чтобы им объяснили расчёт.','Они попросили Риту помочь — именованный адресат требует отдельного разбора','Русская грамматика, 1980, т. II, раздел об изъяснительных придаточных; примеры авторские'),
('report.ask.he.open','reporting_frame','он спросил','','unresolved','Бессоюзное содержание после глагола речи: адресат и граница прямой речи без кавычек не установлены','Он спросил: почему вал нагревается?','Почему он спросил? — рамка не стоит в начале клаузы','Авторская консервативная политика неприсвоения намерений; тематический ориентир: Русская грамматика, 1980, т. II, косвенная и прямая речь'),
('report.ask.she.open','reporting_frame','она спросила','','unresolved','Бессоюзное содержание после глагола речи; требуется уточнение адресата','Она спросила: помоги ей.','Она спросила? — после рамки нет содержания','Авторская консервативная политика неприсвоения намерений; примеры авторские'),
('report.say.he.open','reporting_frame','он сказал','','unresolved','Бессоюзное содержание после глагола речи; без кавычек адресат не доказан','Он сказал: помоги.','Он сказал это вчера. — слово это не является засвидетельствованным речевым актом','Авторская консервативная политика неприсвоения намерений; Searle, Expression and Meaning, 1979, ch. 2 — ориентир атрибуции'),
('report.say.she.open','reporting_frame','она сказала','','unresolved','Бессоюзное содержание после глагола речи; без кавычек адресат не доказан','Она сказала: спасибо.','Она сказала? — после рамки нет содержания','Авторская консервативная политика неприсвоения намерений; примеры авторские'),
('report.request.he.open','reporting_frame','он попросил','','unresolved','Бессоюзное содержание после глагола просьбы; исполнитель без синтаксического разбора неизвестен','Он попросил: помоги.','Он попросил Риту помочь — именованный адресат требует отдельного правила','Авторская консервативная политика неприсвоения намерений; Searle, Expression and Meaning, 1979, ch. 2'),
('report.request.she.open','reporting_frame','она попросила','','unresolved','Бессоюзное содержание после глагола просьбы; исполнитель неизвестен','Она попросила: объясни расчёт.','Она попросила меня помочь — это описание просьбы без текущего повелительного маркера','Авторская консервативная политика неприсвоения намерений; примеры авторские'),
('report.request.they.open','reporting_frame','они попросили','','unresolved','Бессоюзное содержание после глагола просьбы; исполнитель неизвестен','Они попросили: проверь чертёж.','Они попросили Риту проверить — именованный адресат требует отдельного правила','Авторская консервативная политика неприсвоения намерений; примеры авторские');

CREATE TABLE IF NOT EXISTS rita_dialog_marker_start (
 id VARCHAR(40) PRIMARY KEY,
 kind VARCHAR(40) NOT NULL,
 features TEXT NOT NULL,
 examples TEXT NOT NULL,
 counterexamples TEXT NOT NULL,
 source TEXT NOT NULL
);
REPLACE INTO rita_dialog_marker_start (id,kind,features,examples,counterexamples,source) VALUES
('physical_token','marker_onset','Начало маркера start — исходный нулевой токен фрагмента; значение по умолчанию; слова цитаты или кода не удаляются из нумерации','Привет — приветствие с исходного начала','«Пример» Привет — начальная цитата не переносит начало маркера автоматически','Авторский контракт начала речевого маркера; Searle, Expression and Meaning, 1979, ch. 2 — ориентир различения формы и речевого акта; примеры авторские, не цитаты'),
('first_visible_token','marker_onset','По явному выбору вызывающего начало маркера start — первый неисключённый токен каждого поверхностного фрагмента; whole и запрет пересечения исключённых диапазонов не меняются','«Пример» Привет — приветствие после исключённого префикса при явном разрешении','Он сказал «Пример» Привет — видимые слова перед приветствием запрещают перенос; Можешь «» помочь — многословный маркер не склеивается','Авторский контракт, не правило синтаксической границы цитаты; CommonMark 0.31.2, §4.5, §5.1, §6.3 — только границы разметки; Searle, Expression and Meaning, 1979, ch. 2 — речевой акт; примеры авторские, не цитаты');

CREATE TABLE IF NOT EXISTS rita_dialog_question_scope (
 id VARCHAR(40) PRIMARY KEY,
 kind VARCHAR(40) NOT NULL,
 features TEXT NOT NULL,
 examples TEXT NOT NULL,
 counterexamples TEXT NOT NULL,
 source TEXT NOT NULL
);
REPLACE INTO rita_dialog_question_scope (id,kind,features,examples,counterexamples,source) VALUES
('last_clause','prosody_scope','Область внешней вопросительной интонации — последний поверхностный фрагмент; значение по умолчанию; исключённое содержимое не получает интонацию и не передаёт её назад','Вал нагревается — при явно переданной вопросительной интонации вопрос относится к этому фрагменту','Вал нагревается. «Помоги?» — интонация не переносится с последнего исключённого фрагмента на предыдущий','Авторский контракт области внешней интонации; Русская грамматика, 1980, т. II, раздел «Вопросительные предложения» — тематический ориентир без фиксации параграфа; примеры авторские, не цитаты'),
('last_visible_clause','prosody_scope','Область внешней вопросительной интонации — последний фрагмент с неисключёнными словами или числами; только по явному выбору вызывающего; содержание кода и цитат не становится речью собеседника','Вал нагревается. `Почему?` — при формате markdown и явном выборе этой области интонация относится к словам о вале','`Почему?` — без видимых слов интонации не к чему относиться; область не вычисляет адресата и не доказывает смысл вопроса','Авторский контракт области внешней интонации, не правило автоматического переноса; CommonMark 0.31.2, §4.5, §5.1, §6.3 — только границы разметки; Русская грамматика, 1980, т. II, раздел «Вопросительные предложения» — тематический ориентир без фиксации параграфа');

CREATE TABLE IF NOT EXISTS rita_dialog_input_format (
 id VARCHAR(40) PRIMARY KEY,
 kind VARCHAR(40) NOT NULL,
 features TEXT NOT NULL,
 examples TEXT NOT NULL,
 counterexamples TEXT NOT NULL,
 source TEXT NOT NULL
);
REPLACE INTO rita_dialog_input_format (id,kind,features,examples,counterexamples,source) VALUES
('plain','input_format','Обычный текст; формат по умолчанию; знаки Markdown не объявлены разметкой; обычные цитаты учитываются','> Почему вал нагревается? — вопрос после технического знака не скрывается','«Почему?» — цитируемый вопрос не приписывается собеседнику даже в обычном тексте','Авторская политика явного формата ввода и неприсвоения намерений; CommonMark 0.31.2, §1.2 What is Markdown?, §2.1 Characters and lines — ориентир различения текста и разметки, не источник значения по умолчанию'),
('markdown','input_format','Явно согласованная разметка; ограждённый и встроенный код и помеченные цитатные строки исключаются; общий синтаксис Markdown не заявляется','> Почему вал нагревается? — явно процитированная строка, не вопрос собеседника','Знак > внутри a > b не начинает цитатную строку; неизвестный формат не угадывается','CommonMark 0.31.2, §4.5 Fenced code blocks, §5.1 Block quotes, §6.3 Code spans; выбор формата и политика неприсвоения намерений авторские');

CREATE TABLE IF NOT EXISTS rita_dialog_code_span (
 id VARCHAR(40) PRIMARY KEY,
 kind VARCHAR(40) NOT NULL,
 delimiter_char VARCHAR(8) NOT NULL,
 features TEXT NOT NULL,
 examples TEXT NOT NULL,
 counterexamples TEXT NOT NULL,
 source TEXT NOT NULL
);
REPLACE INTO rita_dialog_code_span (id,kind,delimiter_char,features,examples,counterexamples,source) VALUES
('inline.backtick','inline_code_delimiter','`','literal code; maximal equal-length runs; no speech-act attribution','Привет! ``Помоги! ` Спасибо?`` Проверь расчёт.','Непарный ` не образует код; серии разной длины не составляют пару','CommonMark 0.31.2, §6.1 Backslash escapes, §6.3 Code spans; пример и политика неприсвоения намерений авторские');

CREATE TABLE IF NOT EXISTS rita_dialog_code_fence (
 id VARCHAR(40) PRIMARY KEY,
 kind VARCHAR(40) NOT NULL,
 fence_char VARCHAR(8) NOT NULL,
 info_policy VARCHAR(24) NOT NULL,
 features TEXT NOT NULL,
 examples TEXT NOT NULL,
 counterexamples TEXT NOT NULL,
 source TEXT NOT NULL
);
REPLACE INTO rita_dialog_code_fence (id,kind,fence_char,info_policy,features,examples,counterexamples,source) VALUES
('code.backtick','fence_character','`','exclude_fence','top-level fenced literal code; backtick forbidden in info string','```php [перевод строки] Помоги! Спасибо? [перевод строки] ```','`Помоги!` — встроенный код, не блочная ограда','CommonMark 0.31.2, §4.5 Fenced code blocks; пример и политика неприсвоения намерений авторские'),
('code.tilde','fence_character','~','any','top-level fenced literal code; info string may contain backticks','~~~text [перевод строки] Почему? [перевод строки] ~~~','~~~~ [перевод строки] ~~~ — короткая ограда не закрывает блок','CommonMark 0.31.2, §4.5 Fenced code blocks; пример и политика неприсвоения намерений авторские');

CREATE TABLE IF NOT EXISTS rita_dialog_quote (
 id VARCHAR(40) PRIMARY KEY,
 kind VARCHAR(40) NOT NULL,
 opening VARCHAR(8) NOT NULL,
 closing VARCHAR(8) NOT NULL,
 features TEXT NOT NULL,
 examples TEXT NOT NULL,
 counterexamples TEXT NOT NULL,
 source TEXT NOT NULL
);
REPLACE INTO rita_dialog_quote (id,kind,opening,closing,features,examples,counterexamples,source) VALUES
('quote.guillemet','delimiter_pair','«','»','paired; nested content not attributed to current speaker','Он написал: «Помоги! Спасибо?»','Помоги! Спасибо.','Розенталь, Справочник по пунктуации, раздел «Кавычки при цитатах»; авторский пример, не цитата'),
('quote.low.high','delimiter_pair','„','“','paired; inner quotation; no lexical attribution','Он ответил: «Она сказала: „Спасибо!“»','Спасибо!','Розенталь, Справочник по пунктуации, раздел «Кавычки при цитатах»; авторский пример, не цитата'),
('quote.curly','delimiter_pair','“','”','paired; typographic double quotes','Он написал: “Почему?”','Почему?','Розенталь, Справочник по пунктуации, раздел «Кавычки при цитатах»; технический вариант и пример автора'),
('quote.ascii','delimiter_pair','"','"','symmetric; plain text double quotes; inches ambiguous, abstain if unpaired','Он написал: "Проверь. Спасибо!"','Размер 12"','Авторский вариант ввода простым текстом; тематический ориентир: Розенталь, раздел «Кавычки при цитатах»');

CREATE TABLE IF NOT EXISTS rita_dialog_intent (
 id VARCHAR(40) PRIMARY KEY,
 kind VARCHAR(40) NOT NULL,
 label TEXT NOT NULL,
 features TEXT NOT NULL,
 examples TEXT NOT NULL,
 counterexamples TEXT NOT NULL,
 source TEXT NOT NULL
);
REPLACE INTO rita_dialog_intent (id,kind,label,features,examples,counterexamples,source) VALUES
('question','speech_act','вопрос','information sought','Как это работает?','Я знаю, как это работает.','Русская грамматика, 1980, т. II, раздел о вопросительных предложениях'),
('request','speech_act','просьба','addressee action sought','Помоги с расчётом.','Он помог с расчётом.','Searle, Expression and Meaning, 1979, ch. 2'),
('advice','speech_act','совет','recommended action','Советую проверить опоры.','Я проверил опоры.','Searle, Expression and Meaning, 1979, ch. 1'),
('agreement','speech_act','согласие','acceptance expressed','Да, согласен.','Не согласен.','Searle, Expression and Meaning, 1979, ch. 1'),
('refusal','speech_act','отказ','rejection expressed','Нет, отказываюсь.','Я не отказываюсь.','Searle, Expression and Meaning, 1979, ch. 1'),
('gratitude','speech_act','благодарность','appreciation expressed','Спасибо за помощь.','Не надо благодарить.','Searle, Expression and Meaning, 1979, ch. 1'),
('complaint','speech_act','жалоба','dissatisfaction expressed','Мне плохо.','Ему было плохо вчера.','Searle, Expression and Meaning, 1979, ch. 1'),
('joke','speech_act','шутка','explicit playful framing','Я шучу.','Я не шучу.','Searle, Expression and Meaning, 1979, ch. 3, fictional discourse'),
('greeting','speech_act','приветствие','contact opening','Привет!','Он передал привет.','Русская грамматика, 1980, т. II, раздел о нечленимых предложениях');

CREATE TABLE IF NOT EXISTS rita_dialog_particle (
 id VARCHAR(40) PRIMARY KEY,
 kind VARCHAR(40) NOT NULL,
 form TEXT NOT NULL,
 features TEXT NOT NULL,
 examples TEXT NOT NULL,
 counterexamples TEXT NOT NULL,
 source TEXT NOT NULL
);
REPLACE INTO rita_dialog_particle (id,kind,form,features,examples,counterexamples,source) VALUES
('negation.ne','negation','не','local cue negation','не согласен','не мог бы помочь','Русская грамматика, 1980, т. II, раздел об отрицании'),
('negation.ni','negation','ни','local cue negation','ни спасибо, ни ответа','нет, спасибо','Русская грамматика, 1980, т. II, раздел об отрицании');

CREATE TABLE IF NOT EXISTS rita_dialog_marker (
 id VARCHAR(80) PRIMARY KEY,
 kind VARCHAR(40) NOT NULL,
 intent_id VARCHAR(40) NOT NULL,
 phrase TEXT NOT NULL,
 position VARCHAR(16) NOT NULL,
 question_mode VARCHAR(16) NOT NULL,
 exceptional INTEGER NOT NULL,
 weight REAL NOT NULL,
 features TEXT NOT NULL,
 examples TEXT NOT NULL,
 counterexamples TEXT NOT NULL,
 source TEXT NOT NULL
);
REPLACE INTO rita_dialog_marker (id,kind,intent_id,phrase,position,question_mode,exceptional,weight,features,examples,counterexamples,source) VALUES
('request.indirect.ne','construction','request','не мог бы','start','any',1,0.88,'negative polite conditional','Не мог бы помочь?','Он не мог бы работать.','Searle 1979, ch. 2'),
('request.indirect.ne.pl','construction','request','не могли бы','start','any',1,0.88,'negative polite conditional','Не могли бы проверить?','Они не могли бы прийти.','Searle 1979, ch. 2'),
('request.indirect.can','construction','request','можешь помочь','start','any',0,0.88,'indirect directive','Можешь помочь?','Он может помочь.','Searle 1979, ch. 2'),
('request.indirect.please','construction','request','будь добр','start','any',0,0.92,'polite directive','Будь добр, проверь.','Он был добр.','Searle 1979, ch. 2'),
('refusal.disagree','construction','refusal','не согласен','start','forbidden',1,0.96,'negative acceptance','Не согласен с выводом.','Ты не согласен?','Searle 1979, ch. 1'),
('refusal.disagree.f','construction','refusal','не согласна','start','forbidden',1,0.96,'negative acceptance','Не согласна.','Она не согласна?','Searle 1979, ch. 1'),
('refusal.unwilling','construction','refusal','не хочу','start','forbidden',1,0.82,'unwillingness','Не хочу продолжать.','Разве я не хочу?','Searle 1979, ch. 1'),
('exception.joke','exception','','не шучу','any','any',1,1.0,'suppress playful reading','Я не шучу.','Я шучу.','Русская грамматика II, отрицание'),
('exception.thanks','exception','','не надо благодарить','any','any',1,1.0,'suppress gratitude','Не надо благодарить.','Благодарю.','Русская грамматика II, отрицание'),
('exception.no.reason','exception','','не за что','start','any',1,1.0,'response to thanks not gratitude','Не за что.','Спасибо.','Searle 1979, ch. 1'),
('greeting.hello','lexeme','greeting','привет','start','forbidden',0,0.95,'contact opening','Привет, помоги.','Передай привет.','Русская грамматика II, нечленимые предложения'),
('greeting.formal','lexeme','greeting','здравствуйте','start','forbidden',0,0.98,'contact opening','Здравствуйте!','Он сказал здравствуйте.','Русская грамматика II, нечленимые предложения'),
('greeting.day','construction','greeting','добрый день','start','forbidden',0,0.96,'contact opening','Добрый день.','Это был добрый день.','Русская грамматика II, нечленимые предложения'),
('greeting.evening','construction','greeting','добрый вечер','start','forbidden',0,0.96,'contact opening','Добрый вечер!','Настал добрый вечер.','Русская грамматика II, нечленимые предложения'),
('gratitude.thanks','lexeme','gratitude','спасибо','start','forbidden',0,0.96,'appreciation','Спасибо за ответ.','Он сказал спасибо.','Searle 1979, ch. 1'),
('gratitude.thank','lexeme','gratitude','благодарю','start','forbidden',0,0.96,'appreciation','Благодарю за помощь.','Я не благодарю.','Searle 1979, ch. 1'),
('agreement.yes','particle','agreement','да','whole','forbidden',0,0.85,'response acceptance','Да.','Да почему же?','Русская грамматика II, нечленимые предложения'),
('agreement.agree','lexeme','agreement','согласен','start','forbidden',0,0.96,'explicit acceptance','Согласен с тобой.','Не согласен.','Searle 1979, ch. 1'),
('agreement.agree.f','lexeme','agreement','согласна','start','forbidden',0,0.96,'explicit acceptance','Согласна.','Не согласна.','Searle 1979, ch. 1'),
('agreement.ok','lexeme','agreement','ладно','whole','forbidden',0,0.8,'response acceptance','Ладно.','Ладно ли всё?','Searle 1979, ch. 1'),
('refusal.no','particle','refusal','нет','whole','forbidden',0,0.82,'response rejection','Нет.','Нет данных.','Русская грамматика II, нечленимые предложения'),
('refusal.reject','lexeme','refusal','отказываюсь','start','forbidden',0,0.96,'explicit rejection','Отказываюсь продолжать.','Не отказываюсь.','Searle 1979, ch. 1'),
('request.help','lexeme','request','помоги','start','any',0,0.92,'imperative','Помоги найти ошибку.','Он сказал помоги.','Searle 1979, ch. 2'),
('request.help.pl','lexeme','request','помогите','start','any',0,0.92,'imperative','Помогите с расчётом.','Они помогли.','Searle 1979, ch. 2'),
('request.explain','lexeme','request','объясни','start','any',0,0.92,'imperative','Объясни причину.','Он объяснил.','Searle 1979, ch. 2'),
('request.tell','lexeme','request','скажи','start','any',0,0.9,'imperative','Скажи ответ.','Я сказал.','Searle 1979, ch. 2'),
('request.check','lexeme','request','проверь','start','any',0,0.92,'imperative','Проверь расчёт.','Он проверил.','Searle 1979, ch. 2'),
('request.make','lexeme','request','сделай','start','any',0,0.92,'imperative','Сделай чертёж.','Я сделал.','Searle 1979, ch. 2'),
('advice.recommend','lexeme','advice','советую','start','forbidden',0,0.94,'explicit recommendation','Советую проверить вал.','Не советую.','Searle 1979, ch. 1'),
('advice.recommend.i','construction','advice','я советую','start','forbidden',0,0.94,'explicit recommendation','Я советую проверить.','Я не советую.','Searle 1979, ch. 1'),
('advice.negative','construction','advice','не советую','start','forbidden',1,0.94,'negative recommendation','Не советую спешить.','Ты не советуешь?','Searle 1979, ch. 1'),
('complaint.bad','construction','complaint','мне плохо','whole','forbidden',0,0.9,'speaker distress','Мне плохо.','Мне плохо видно чертёж.','Searle 1979, ch. 1'),
('complaint.tired','construction','complaint','я устал','start','forbidden',0,0.85,'speaker distress','Я устал от ошибок.','Он устал.','Searle 1979, ch. 1'),
('complaint.failure','construction','complaint','ничего не работает','start','forbidden',1,0.88,'failure report','Ничего не работает!','Всё работает.','Searle 1979, ch. 1'),
('joke.explicit','construction','joke','я шучу','start','forbidden',0,0.96,'explicit playful framing','Я шучу.','Я не шучу.','Searle 1979, ch. 3'),
('joke.short','lexeme','joke','шучу','start','forbidden',0,0.94,'explicit playful framing','Шучу!','Не шучу.','Searle 1979, ch. 3'),
('question.why','lexeme','question','почему','start','any',0,0.91,'interrogative word','Почему вал греется','Я знаю почему.','Русская грамматика II, вопросительные предложения'),
('question.how','lexeme','question','как','start','required',0,0.82,'interrogative word','Как это работает?','Как красиво!','Русская грамматика II, вопросительные предложения'),
('question.what','lexeme','question','что','start','required',0,0.9,'interrogative word','Что случилось?','Что за чудо!','Русская грамматика II, вопросительные предложения'),
('question.where','lexeme','question','где','start','any',0,0.91,'interrogative word','Где чертёж','Я знаю где.','Русская грамматика II, вопросительные предложения'),
('question.when','lexeme','question','когда','start','required',0,0.9,'interrogative word','Когда начнём?','Когда закончу, скажу.','Русская грамматика II, вопросительные предложения'),
('question.howmuch','lexeme','question','сколько','start','required',0,0.9,'interrogative word','Сколько весит вал?','Сколько радости!','Русская грамматика II, вопросительные предложения');

CREATE TABLE IF NOT EXISTS rita_dialog_blockquote (
    id VARCHAR(80) PRIMARY KEY,
    kind VARCHAR(40) NOT NULL,
    marker_char VARCHAR(8) NOT NULL,
    features TEXT NOT NULL,
    examples TEXT NOT NULL,
    counterexamples TEXT NOT NULL,
    source TEXT NOT NULL
);

REPLACE INTO rita_dialog_blockquote
(id,kind,marker_char,features,examples,counterexamples,source) VALUES
('blockquote.explicit','quotation.marker','>',
 'Явный маркер цитатной строки Markdown; вложенные маркеры; содержимое не приписывается собеседнику как речевой акт. Непомеченные продолжения не выводятся.',
 '> Помоги проверить расчёт! |   >> Почему вал греется? | >Спасибо.',
 'Проверь: a > b. | \\> Помоги. | Четыре начальных пробела задают иной блок, а не явную цитату верхнего уровня.',
 'CommonMark 0.31.2, §5.1 Block quotes: явная форма маркера; примеры и политика неприсвоения намерений авторские, не цитаты.');
