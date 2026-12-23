-- s-03. Данные словоизменения. Алгоритмы находятся в RitaCommInflection.
-- Собственные парадигмы и окончания; общие контейнеры lex доступны только для чтения.
CREATE TABLE IF NOT EXISTS rita_comm_inflection_paradigm (id VARCHAR(16) PRIMARY KEY, pos VARCHAR(8) NOT NULL);
CREATE TABLE IF NOT EXISTS rita_comm_inflection_ending (
 ending VARCHAR(40) NOT NULL, paradigm VARCHAR(16) NOT NULL, gram VARCHAR(20) NOT NULL,
 PRIMARY KEY (ending, paradigm, gram)
);
CREATE TABLE IF NOT EXISTS rita_comm_inflect_profile (
 id VARCHAR(16) PRIMARY KEY, kind VARCHAR(32) NOT NULL, features TEXT NOT NULL,
 examples TEXT NOT NULL, counterexamples TEXT NOT NULL, source TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_comm_inflect_lexeme (
 id VARCHAR(40) PRIMARY KEY, lemma VARCHAR(60) NOT NULL, pos VARCHAR(8) NOT NULL,
 paradigm VARCHAR(16) NOT NULL, stems TEXT NOT NULL, accent VARCHAR(16) NOT NULL,
 stem_vowel INTEGER, kind VARCHAR(32) NOT NULL, features TEXT NOT NULL,
 examples TEXT NOT NULL, counterexamples TEXT NOT NULL, source TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_comm_inflect_exception (
 id VARCHAR(60) PRIMARY KEY, lexeme_id VARCHAR(40) NOT NULL, gram VARCHAR(20) NOT NULL,
 word VARCHAR(80) NOT NULL, stress_char INTEGER, kind VARCHAR(32) NOT NULL,
 features TEXT NOT NULL, examples TEXT NOT NULL, counterexamples TEXT NOT NULL, source TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_comm_inflect_accent (
 id VARCHAR(16) PRIMARY KEY, kind VARCHAR(32) NOT NULL, zones TEXT NOT NULL,
 features TEXT NOT NULL, examples TEXT NOT NULL, counterexamples TEXT NOT NULL, source TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_comm_inflect_letter (
 id VARCHAR(8) PRIMARY KEY, letter VARCHAR(2) NOT NULL, kind VARCHAR(16) NOT NULL,
 features TEXT NOT NULL, examples TEXT NOT NULL, counterexamples TEXT NOT NULL, source TEXT NOT NULL
);

REPLACE INTO rita_comm_inflect_letter
 (id, letter, kind, features, examples, counterexamples, source) VALUES
('a','а','vowel','гласная','мама','м','Русская грамматика 1980, т. I, Фонетика, гласные'),
('e','е','vowel','гласная','лес','л','Русская грамматика 1980, т. I, Фонетика, гласные'),
('yo','ё','vowel','гласная','лёд','л','Русская грамматика 1980, т. I, Фонетика, гласные'),
('i','и','vowel','гласная','мир','м','Русская грамматика 1980, т. I, Фонетика, гласные'),
('o','о','vowel','гласная','дом','д','Русская грамматика 1980, т. I, Фонетика, гласные'),
('u','у','vowel','гласная','лук','л','Русская грамматика 1980, т. I, Фонетика, гласные'),
('y','ы','vowel','гласная','дым','д','Русская грамматика 1980, т. I, Фонетика, гласные'),
('eh','э','vowel','гласная','эхо','х','Русская грамматика 1980, т. I, Фонетика, гласные'),
('yu','ю','vowel','гласная','юла','л','Русская грамматика 1980, т. I, Фонетика, гласные'),
('ya','я','vowel','гласная','яма','м','Русская грамматика 1980, т. I, Фонетика, гласные');

-- Зоны ударения: сведения, не исполняемые выражения. Уточнения со штрихом
-- и индивидуальные переносы фиксируются в исключениях, не обобщаются.
REPLACE INTO rita_comm_inflect_accent
 (id, kind, zones, features, examples, counterexamples, source) VALUES
('a','nominal','{"default":"stem"}','неподвижное ударение основы','ма́ма, ма́мы','столы́','Зализняк, Грамматический словарь, Вводные указания, Ударение существительных, схема a'),
('b','nominal','{"default":"ending"}','окончание; при нулевом окончании последняя гласная основы','стол, стола́','ма́мы','Зализняк, Грамматический словарь, Вводные указания, Ударение существительных, схема b'),
('c','nominal','{"default":"stem","nom_pl":"ending","gen_pl":"ending","dat_pl":"ending","acc_pl":"ending","ins_pl":"ending","prep_pl":"ending"}','ед. основа, мн. окончание','го́род, города́','ру́ки','Зализняк, Грамматический словарь, Вводные указания, Ударение существительных, схема c'),
('d','nominal','{"default":"ending","nom_pl":"stem","gen_pl":"stem","dat_pl":"stem","acc_pl":"stem","ins_pl":"stem","prep_pl":"stem"}','ед. окончание, мн. основа; штриховые варианты отдельно','рука́, ру́ки','города́','Зализняк, Грамматический словарь, Вводные указания, Ударение существительных, схема d'),
('e','nominal','{"default":"stem","gen_pl":"ending","dat_pl":"ending","ins_pl":"ending","prep_pl":"ending"}','ед. и прямые падежи мн. основа, косвенные мн. окончание; вин. одуш. отдельно','но́чь, но́чи, ноче́й','столы́','Зализняк, Грамматический словарь, Вводные указания, Ударение существительных, схема e'),
('f','nominal','{"default":"ending","nom_pl":"stem","acc_pl":"stem"}','окончание кроме прямых падежей мн.; вин. одуш. отдельно','губа́, гу́бы, губа́м','ма́мы','Зализняк, Грамматический словарь, Вводные указания, Ударение существительных, схема f'),
('verb-a','verbal','{"default":"stem"}','неподвижное ударение основы','де́лать, де́лаю','говорю́','Зализняк, Грамматический словарь, Вводные указания, Спряжение, Ударение'),
('verb-b','verbal','{"default":"ending"}','окончание в личных формах; инфинитив и прошедшее задаются отдельно','говорю́, говори́шь','де́лаю','Зализняк, Грамматический словарь, Вводные указания, Спряжение, Ударение');

REPLACE INTO rita_comm_inflection_paradigm (id, pos) VALUES
('cm_n1','NOUN'),('cm_n1s','NOUN'),('cm_n2m','NOUN'),('cm_n2j','NOUN'),
('cm_n2n','NOUN'),('cm_n2ns','NOUN'),('cm_n3','NOUN'),('cm_nmya','NOUN'),
('cm_ninv','NOUN'),('cm_adj_h','ADJ'),('cm_adj_s','ADJ'),('cm_adj_k','ADJ'),
('cm_v1','VERB'),('cm_v2','VERB'),('cm_go','VERB');
REPLACE INTO rita_comm_inflect_profile
 (id, kind, features, examples, counterexamples, source) VALUES
('cm_n1','declension','первое школьное, твёрдая основа, неодуш.; орфографические варианты отдельно','мама','земля','Зализняк, Вводные указания, Склонение существительных, тип 1; Русская грамматика, Склонение'),
('cm_n1s','declension','первое школьное, мягкая основа, неодуш.','земля','мама','Зализняк, Вводные указания, Склонение, мягкая разновидность'),
('cm_n2m','declension','второе школьное, муж., твёрдая основа, неодуш.','стол','герой','Зализняк, Вводные указания, Склонение существительных, тип 1'),
('cm_n2j','declension','второе школьное, муж., основа на й, одуш.','герой','стол','Зализняк, Вводные указания, Склонение существительных, тип 6'),
('cm_n2n','declension','второе школьное, средний, твёрдая основа','окно','море','Зализняк, Вводные указания, Склонение существительных, тип 1'),
('cm_n2ns','declension','второе школьное, средний, мягкая основа','море','окно','Зализняк, Вводные указания, Склонение существительных, тип 2'),
('cm_n3','declension','третье школьное, женский род; после шипящих орфография отдельная','ночь','конь','Зализняк, Вводные указания, Склонение существительных, женский род на мягкий знак'),
('cm_nmya','mixed','разносклоняемое на мя, алломорфы заданы по слотам','время','пламя: индивидуальные особенности множественного числа','Зализняк, Вводные указания, Особые типы склонения, слова на мя'),
('cm_ninv','indeclinable','все двенадцать падежно-числовых слотов, одна форма','кенгуру','пальто: множественное число требует семантического контекста','Зализняк, Вводные указания, Несклоняемые существительные'),
('cm_adj_h','adjective','полная твёрдая парадигма; вин. муж. и мн. задаётся одушевлённостью','новый','синий','Зализняк, Вводные указания, Склонение прилагательных, твёрдая разновидность'),
('cm_adj_s','adjective','полная мягкая парадигма; краткие формы не предполагаются автоматически','синий','новый','Зализняк, Вводные указания, Склонение прилагательных, мягкая разновидность'),
('cm_adj_k','adjective','основа на заднеязычный, орфографические окончания','строгий','синий','Зализняк, Вводные указания, Склонение прилагательных, орфографические особенности'),
('cm_v1','conjugation','первое спряжение, тип делать; личные, прошедшие, повелительные, инфинитив','делать','писать: чередование основы','Зализняк, Вводные указания, Спряжение, тип 1'),
('cm_v2','conjugation','второе спряжение, тип говорить; личные, прошедшие, повелительные, инфинитив','говорить','брить: первое спряжение','Зализняк, Вводные указания, Спряжение, тип 4'),
('cm_go','irregular','нерегулярный глагол, формы хранятся исключениями','идти — шёл','не выводится заменой окончания инфинитива','Зализняк, Грамматический словарь, статья идти');

-- Полные двенадцатислотовые падежные наборы, без обобщения орфографии на неизвестные основы.
REPLACE INTO rita_comm_inflection_ending (ending, paradigm, gram) VALUES
('а','cm_n1','nom_sg'),('ы','cm_n1','gen_sg'),('е','cm_n1','dat_sg'),('у','cm_n1','acc_sg'),('ой','cm_n1','ins_sg'),('ою','cm_n1','ins_sg'),('е','cm_n1','prep_sg'),
('ы','cm_n1','nom_pl'),('','cm_n1','gen_pl'),('ам','cm_n1','dat_pl'),('ы','cm_n1','acc_pl'),('ами','cm_n1','ins_pl'),('ах','cm_n1','prep_pl'),
('я','cm_n1s','nom_sg'),('и','cm_n1s','gen_sg'),('е','cm_n1s','dat_sg'),('ю','cm_n1s','acc_sg'),('ёй','cm_n1s','ins_sg'),('ёю','cm_n1s','ins_sg'),('е','cm_n1s','prep_sg'),
('и','cm_n1s','nom_pl'),('ь','cm_n1s','gen_pl'),('ям','cm_n1s','dat_pl'),('и','cm_n1s','acc_pl'),('ями','cm_n1s','ins_pl'),('ях','cm_n1s','prep_pl'),
('','cm_n2m','nom_sg'),('а','cm_n2m','gen_sg'),('у','cm_n2m','dat_sg'),('','cm_n2m','acc_sg'),('ом','cm_n2m','ins_sg'),('е','cm_n2m','prep_sg'),
('ы','cm_n2m','nom_pl'),('ов','cm_n2m','gen_pl'),('ам','cm_n2m','dat_pl'),('ы','cm_n2m','acc_pl'),('ами','cm_n2m','ins_pl'),('ах','cm_n2m','prep_pl'),
('й','cm_n2j','nom_sg'),('я','cm_n2j','gen_sg'),('ю','cm_n2j','dat_sg'),('я','cm_n2j','acc_sg'),('ем','cm_n2j','ins_sg'),('е','cm_n2j','prep_sg'),
('и','cm_n2j','nom_pl'),('ев','cm_n2j','gen_pl'),('ям','cm_n2j','dat_pl'),('ев','cm_n2j','acc_pl'),('ями','cm_n2j','ins_pl'),('ях','cm_n2j','prep_pl'),
('о','cm_n2n','nom_sg'),('а','cm_n2n','gen_sg'),('у','cm_n2n','dat_sg'),('о','cm_n2n','acc_sg'),('ом','cm_n2n','ins_sg'),('е','cm_n2n','prep_sg'),
('а','cm_n2n','nom_pl'),('','cm_n2n','gen_pl'),('ам','cm_n2n','dat_pl'),('а','cm_n2n','acc_pl'),('ами','cm_n2n','ins_pl'),('ах','cm_n2n','prep_pl'),
('е','cm_n2ns','nom_sg'),('я','cm_n2ns','gen_sg'),('ю','cm_n2ns','dat_sg'),('е','cm_n2ns','acc_sg'),('ем','cm_n2ns','ins_sg'),('е','cm_n2ns','prep_sg'),
('я','cm_n2ns','nom_pl'),('ей','cm_n2ns','gen_pl'),('ям','cm_n2ns','dat_pl'),('я','cm_n2ns','acc_pl'),('ями','cm_n2ns','ins_pl'),('ях','cm_n2ns','prep_pl'),
('ь','cm_n3','nom_sg'),('и','cm_n3','gen_sg'),('и','cm_n3','dat_sg'),('ь','cm_n3','acc_sg'),('ью','cm_n3','ins_sg'),('и','cm_n3','prep_sg'),
('и','cm_n3','nom_pl'),('ей','cm_n3','gen_pl'),('ам','cm_n3','dat_pl'),('и','cm_n3','acc_pl'),('ами','cm_n3','ins_pl'),('ах','cm_n3','prep_pl'),
('я','cm_nmya','nom_sg'),('и','cm_nmya','gen_sg'),('и','cm_nmya','dat_sg'),('я','cm_nmya','acc_sg'),('ем','cm_nmya','ins_sg'),('и','cm_nmya','prep_sg'),
('а','cm_nmya','nom_pl'),('','cm_nmya','gen_pl'),('ам','cm_nmya','dat_pl'),('а','cm_nmya','acc_pl'),('ами','cm_nmya','ins_pl'),('ах','cm_nmya','prep_pl'),
('','cm_ninv','nom_sg'),('','cm_ninv','gen_sg'),('','cm_ninv','dat_sg'),('','cm_ninv','acc_sg'),('','cm_ninv','ins_sg'),('','cm_ninv','prep_sg'),
('','cm_ninv','nom_pl'),('','cm_ninv','gen_pl'),('','cm_ninv','dat_pl'),('','cm_ninv','acc_pl'),('','cm_ninv','ins_pl'),('','cm_ninv','prep_pl');

-- Для прилагательных acc_sg_m / acc_pl без признака одушевлённости намеренно отсутствуют.
REPLACE INTO rita_comm_inflection_ending (ending, paradigm, gram) VALUES
('ый','cm_adj_h','nom_sg_m'),('ого','cm_adj_h','gen_sg_m'),('ому','cm_adj_h','dat_sg_m'),('ым','cm_adj_h','ins_sg_m'),('ом','cm_adj_h','prep_sg_m'),
('ый','cm_adj_h','acc_sg_m_inan'),('ого','cm_adj_h','acc_sg_m_anim'),
('ая','cm_adj_h','nom_sg_f'),('ой','cm_adj_h','gen_sg_f'),('ой','cm_adj_h','dat_sg_f'),('ую','cm_adj_h','acc_sg_f'),('ой','cm_adj_h','ins_sg_f'),('ою','cm_adj_h','ins_sg_f'),('ой','cm_adj_h','prep_sg_f'),
('ое','cm_adj_h','nom_sg_n'),('ого','cm_adj_h','gen_sg_n'),('ому','cm_adj_h','dat_sg_n'),('ое','cm_adj_h','acc_sg_n'),('ым','cm_adj_h','ins_sg_n'),('ом','cm_adj_h','prep_sg_n'),
('ые','cm_adj_h','nom_pl'),('ых','cm_adj_h','gen_pl'),('ым','cm_adj_h','dat_pl'),('ые','cm_adj_h','acc_pl_inan'),('ых','cm_adj_h','acc_pl_anim'),('ыми','cm_adj_h','ins_pl'),('ых','cm_adj_h','prep_pl'),
('ий','cm_adj_s','nom_sg_m'),('его','cm_adj_s','gen_sg_m'),('ему','cm_adj_s','dat_sg_m'),('им','cm_adj_s','ins_sg_m'),('ем','cm_adj_s','prep_sg_m'),
('ий','cm_adj_s','acc_sg_m_inan'),('его','cm_adj_s','acc_sg_m_anim'),
('яя','cm_adj_s','nom_sg_f'),('ей','cm_adj_s','gen_sg_f'),('ей','cm_adj_s','dat_sg_f'),('юю','cm_adj_s','acc_sg_f'),('ей','cm_adj_s','ins_sg_f'),('ею','cm_adj_s','ins_sg_f'),('ей','cm_adj_s','prep_sg_f'),
('ее','cm_adj_s','nom_sg_n'),('его','cm_adj_s','gen_sg_n'),('ему','cm_adj_s','dat_sg_n'),('ее','cm_adj_s','acc_sg_n'),('им','cm_adj_s','ins_sg_n'),('ем','cm_adj_s','prep_sg_n'),
('ие','cm_adj_s','nom_pl'),('их','cm_adj_s','gen_pl'),('им','cm_adj_s','dat_pl'),('ие','cm_adj_s','acc_pl_inan'),('их','cm_adj_s','acc_pl_anim'),('ими','cm_adj_s','ins_pl'),('их','cm_adj_s','prep_pl'),
('ий','cm_adj_k','nom_sg_m'),('ого','cm_adj_k','gen_sg_m'),('ому','cm_adj_k','dat_sg_m'),('им','cm_adj_k','ins_sg_m'),('ом','cm_adj_k','prep_sg_m'),
('ий','cm_adj_k','acc_sg_m_inan'),('ого','cm_adj_k','acc_sg_m_anim'),
('ая','cm_adj_k','nom_sg_f'),('ой','cm_adj_k','gen_sg_f'),('ой','cm_adj_k','dat_sg_f'),('ую','cm_adj_k','acc_sg_f'),('ой','cm_adj_k','ins_sg_f'),('ою','cm_adj_k','ins_sg_f'),('ой','cm_adj_k','prep_sg_f'),
('ое','cm_adj_k','nom_sg_n'),('ого','cm_adj_k','gen_sg_n'),('ому','cm_adj_k','dat_sg_n'),('ое','cm_adj_k','acc_sg_n'),('им','cm_adj_k','ins_sg_n'),('ом','cm_adj_k','prep_sg_n'),
('ие','cm_adj_k','nom_pl'),('их','cm_adj_k','gen_pl'),('им','cm_adj_k','dat_pl'),('ие','cm_adj_k','acc_pl_inan'),('их','cm_adj_k','acc_pl_anim'),('ими','cm_adj_k','ins_pl'),('их','cm_adj_k','prep_pl');

REPLACE INTO rita_comm_inflection_ending (ending, paradigm, gram) VALUES
('ть','cm_v1','inf'),('ю','cm_v1','1s'),('ешь','cm_v1','2s'),('ет','cm_v1','3s'),('ем','cm_v1','1p'),('ете','cm_v1','2p'),('ют','cm_v1','3p'),
('л','cm_v1','past_m'),('ла','cm_v1','past_f'),('ло','cm_v1','past_n'),('ли','cm_v1','past_pl'),('й','cm_v1','imper_sg'),('йте','cm_v1','imper_pl'),
('ить','cm_v2','inf'),('ю','cm_v2','1s'),('ишь','cm_v2','2s'),('ит','cm_v2','3s'),('им','cm_v2','1p'),('ите','cm_v2','2p'),('ят','cm_v2','3p'),
('ил','cm_v2','past_m'),('ила','cm_v2','past_f'),('ило','cm_v2','past_n'),('или','cm_v2','past_pl'),('и','cm_v2','imper_sg'),('ите','cm_v2','imper_pl');

REPLACE INTO rita_comm_inflect_lexeme
 (id, lemma, pos, paradigm, stems, accent, stem_vowel, kind, features, examples, counterexamples, source) VALUES
('mama','мама','NOUN','cm_n1','{"default":"мам"}','a',1,'regular','жен., неодуш.','мамой, мамою','землёй','Зализняк, статья мама'),
('zemlya','земля','NOUN','cm_n1s','{"default":"земл"}','d',1,'regular','жен., неодуш.; вин. ед. ударение исключением','земля́, зе́мли','ма́ма','Зализняк, статья земля'),
('stol','стол','NOUN','cm_n2m','{"default":"стол"}','b',1,'regular','муж., неодуш.','стола́, столо́в','го́рода','Зализняк, статья стол'),
('geroy','герой','NOUN','cm_n2j','{"default":"геро"}','a',2,'regular','муж., одуш.','геро́я, геро́ев','роя: неодуш.','Зализняк, статья герой'),
('okno','окно','NOUN','cm_n2n','{"default":"окн","gen_pl":"окон"}','d',1,'fleeting','ср., неодуш., беглая о в род. мн.','окон, окна́','море́й','Зализняк, статья окно'),
('more','море','NOUN','cm_n2ns','{"default":"мор"}','c',1,'regular','ср., неодуш.','мо́ре, моря́','о́кна','Зализняк, статья море'),
('noch','ночь','NOUN','cm_n3','{"default":"ноч"}','e',1,'regular','жен., неодуш., шипящая основа','но́чи, ноче́й','ло́шадью: иная орфография мн.','Зализняк, статья ночь'),
('vremya','время','NOUN','cm_nmya','{"default":"времен","nom_sg":"врем","acc_sg":"врем"}','c',1,'alternation','ср., расширение основы ен','вре́мя, времена́','семян: особое род. мн.','Зализняк, статья время'),
('kenguru','кенгуру','NOUN','cm_ninv','{"default":"кенгуру"}','a',3,'indeclinable','одуш., число задаётся грамматическим слотом','кенгуру́ во всех падежах','кенгурам','Зализняк, статья кенгуру'),
('zamok','замок','NOUN','cm_n2m','{"default":"замк","nom_sg":"замок","acc_sg":"замок"}','b',2,'fleeting','запирающее устройство; не омоним здание','замка́','за́мка','Зализняк, статья замок (запор)'),
('zamok-building','замок','NOUN','cm_n2m','{"default":"замк","nom_sg":"замок","acc_sg":"замок"}','a',1,'fleeting','укреплённое здание; лексическая омонимия не снимается','за́мка','замка́','Зализняк, статья замок (строение)'),
('novy','новый','ADJ','cm_adj_h','{"default":"нов"}','a',1,'regular','полное качественное прилагательное','но́вого','си́него','Зализняк, статья новый'),
('siny','синий','ADJ','cm_adj_s','{"default":"син"}','a',1,'regular','полная мягкая парадигма','си́нюю','но́вую','Зализняк, статья синий'),
('strogy','строгий','ADJ','cm_adj_k','{"default":"строг"}','a',1,'regular','заднеязычная основа','стро́гими','стро́гыми','Зализняк, статья строгий'),
('delat','делать','VERB','cm_v1','{"default":"дела"}','verb-a',1,'regular','несов., переходный, первое спряжение','де́лаю, де́лайте','пишу́','Зализняк, статья делать'),
('govorit','говорить','VERB','cm_v2','{"default":"говор"}','verb-b',2,'regular','несов., второе спряжение','говорю́, говори́шь','бре́ешь','Зализняк, статья говорить'),
('pisat','писать','VERB','cm_v1','{"default":"пиш","inf":"писа","past_m":"писа","past_f":"писа","past_n":"писа","past_pl":"писа"}','verb-a',2,'alternation','с/ш; несов., первое спряжение, личные и повелительные отдельно','пишу́','писаю: иная лемма','Зализняк, статья писать'),
('idti','идти','VERB','cm_go','{"default":""}','unknown',NULL,'suppletive','несов., нерегулярный глагол','идти́ — шёл','идтил','Зализняк, статья идти'),
('chelovek','человек','NOUN','cm_n2m','{"default":"человек"}','a',3,'suppletive','муж., одуш.; особое счётное употребление не покрыто','челове́к — лю́ди','человеки: стилистически маркировано','Зализняк, статья человек'),
('khoroshy','хороший','ADJ','cm_adj_k','{"default":"хорош"}','a',2,'irregular','шипящая основа требует отдельных окончаний; сравнительная супплетивна','хоро́ший — лу́чше','хорошее не хорошое','Зализняк, статья хороший');

REPLACE INTO rita_comm_inflect_exception
 (id, lexeme_id, gram, word, stress_char, kind, features, examples, counterexamples, source) VALUES
('zemlya-acc','zemlya','acc_sg','землю',1,'stress','штриховая акцентная особенность','зе́млю','землю́','Зализняк, статья земля'),
('zemlya-genpl','zemlya','gen_pl','земель',1,'irregular','беглая е','зе́мель','земль','Зализняк, статья земля'),
('vremya-genpl','vremya','gen_pl','времён',4,'irregular','ё в родительном мн.','времён','времен','Зализняк, статья время'),
('govorit-inf','govorit','inf','говорить',5,'stress','ударение суффикса','говори́ть','гово́рить','Зализняк, статья говорить'),
('govorit-pm','govorit','past_m','говорил',5,'stress','прошедшее','говори́л','гово́рил','Зализняк, статья говорить'),
('govorit-pf','govorit','past_f','говорила',5,'stress','прошедшее','говори́ла','говорила́','Зализняк, статья говорить'),
('govorit-pn','govorit','past_n','говорило',5,'stress','прошедшее','говори́ло','говорило́','Зализняк, статья говорить'),
('govorit-pp','govorit','past_pl','говорили',5,'stress','прошедшее','говори́ли','говорили́','Зализняк, статья говорить'),
('pisat-1s','pisat','1s','пишу',3,'irregular','с/ш, первое спряжение','пишу́','пишю','Зализняк, статья писать'),
('pisat-2s','pisat','2s','пишешь',1,'stress','с/ш','пи́шешь','писаешь','Зализняк, статья писать'),
('pisat-3s','pisat','3s','пишет',1,'stress','с/ш','пи́шет','писает','Зализняк, статья писать'),
('pisat-1p','pisat','1p','пишем',1,'stress','с/ш','пи́шем','писаем','Зализняк, статья писать'),
('pisat-2p','pisat','2p','пишете',1,'stress','с/ш','пи́шете','писаете','Зализняк, статья писать'),
('pisat-3p','pisat','3p','пишут',1,'irregular','после шипящей у','пи́шут','пишют','Зализняк, статья писать'),
('pisat-is','pisat','imper_sg','пиши',3,'irregular','повелительное','пиши́','пишй','Зализняк, статья писать'),
('pisat-ip','pisat','imper_pl','пишите',3,'irregular','повелительное','пиши́те','пишйте','Зализняк, статья писать'),
('idti-inf','idti','inf','идти',3,'irregular','инфинитив','идти́','идтить','Зализняк, статья идти'),
('idti-1s','idti','1s','иду',2,'irregular','настоящее','иду́','идтю','Зализняк, статья идти'),
('idti-2s','idti','2s','идёшь',2,'irregular','настоящее','идёшь','идтешь','Зализняк, статья идти'),
('idti-3s','idti','3s','идёт',2,'irregular','настоящее','идёт','идтет','Зализняк, статья идти'),
('idti-1p','idti','1p','идём',2,'irregular','настоящее','идём','идтем','Зализняк, статья идти'),
('idti-2p','idti','2p','идёте',2,'irregular','настоящее','идёте','идтете','Зализняк, статья идти'),
('idti-3p','idti','3p','идут',2,'irregular','настоящее','иду́т','идтют','Зализняк, статья идти'),
('idti-pm','idti','past_m','шёл',1,'suppletive','прошедшее','шёл','идтил','Зализняк, статья идти'),
('idti-pf','idti','past_f','шла',2,'suppletive','прошедшее','шла́','идтила','Зализняк, статья идти'),
('idti-pn','idti','past_n','шло',2,'suppletive','прошедшее','шло́','идтило','Зализняк, статья идти'),
('idti-pp','idti','past_pl','шли',2,'suppletive','прошедшее','шли́','идтили','Зализняк, статья идти'),
('idti-is','idti','imper_sg','иди',2,'irregular','повелительное','иди́','идтй','Зализняк, статья идти'),
('idti-ip','idti','imper_pl','идите',2,'irregular','повелительное','иди́те','идтйте','Зализняк, статья идти'),
('chelovek-as','chelovek','acc_sg','человека',5,'irregular','одушевлённость','челове́ка','человек','Зализняк, статья человек'),
('chelovek-np','chelovek','nom_pl','люди',1,'suppletive','множественное','лю́ди','человеки','Зализняк, статья человек'),
('chelovek-gp','chelovek','gen_pl','людей',3,'suppletive','множественное','люде́й','человеков','Зализняк, статья человек'),
('chelovek-dp','chelovek','dat_pl','людям',1,'suppletive','множественное','лю́дям','человекам','Зализняк, статья человек'),
('chelovek-ap','chelovek','acc_pl','людей',3,'suppletive','одушевлённость','люде́й','человеки','Зализняк, статья человек'),
('chelovek-ip','chelovek','ins_pl','людьми',4,'suppletive','множественное','людьми́','человеками','Зализняк, статья человек'),
('chelovek-pp','chelovek','prep_pl','людях',1,'suppletive','множественное','лю́дях','человеках','Зализняк, статья человек'),
('khoroshy-cmp','khoroshy','comp','лучше',1,'suppletive','сравнительная степень','лу́чше','хорошее не сравнительная степень','Зализняк, статья хороший'),
('khoroshy-nn','khoroshy','nom_sg_n','хорошее',3,'irregular','безударное е после шипящей','хоро́шее','хорошое','Зализняк, статья хороший'),
('khoroshy-an','khoroshy','acc_sg_n','хорошее',3,'irregular','безударное е после шипящей','хоро́шее','хорошое','Зализняк, статья хороший'),
('khoroshy-gm','khoroshy','gen_sg_m','хорошего',3,'irregular','безударное е после шипящей','хоро́шего','хорошого','Зализняк, статья хороший'),
('khoroshy-gn','khoroshy','gen_sg_n','хорошего',3,'irregular','безударное е после шипящей','хоро́шего','хорошого','Зализняк, статья хороший'),
('khoroshy-dm','khoroshy','dat_sg_m','хорошему',3,'irregular','безударное е после шипящей','хоро́шему','хорошому','Зализняк, статья хороший'),
('khoroshy-dn','khoroshy','dat_sg_n','хорошему',3,'irregular','безударное е после шипящей','хоро́шему','хорошому','Зализняк, статья хороший'),
('khoroshy-am','khoroshy','acc_sg_m_anim','хорошего',3,'irregular','одушевлённость','хоро́шего','хорошого','Зализняк, статья хороший'),
('khoroshy-pm','khoroshy','prep_sg_m','хорошем',3,'irregular','безударное е после шипящей','хоро́шем','хорошом','Зализняк, статья хороший'),
('khoroshy-pn','khoroshy','prep_sg_n','хорошем',3,'irregular','безударное е после шипящей','хоро́шем','хорошом','Зализняк, статья хороший');

REPLACE INTO rita_comm_inflection_paradigm (id, pos) VALUES ('cm_n2s','NOUN'),('cm_put','NOUN');
REPLACE INTO rita_comm_inflect_profile
 (id, kind, features, examples, counterexamples, source) VALUES
('cm_n2s','declension','второе школьное, мягкая мужская основа, одушевлённое, ударные окончания','конь','дверь: третье склонение','Зализняк, Вводные указания, Склонение существительных, мягкая мужская разновидность'),
('cm_put','mixed','разносклоняемое мужского рода, окончания отдельных слотов','путь','ночь: иное творительное','Зализняк, Грамматический словарь, статья путь');
REPLACE INTO rita_comm_inflection_ending (ending, paradigm, gram) VALUES
('ь','cm_n2s','nom_sg'),('я','cm_n2s','gen_sg'),('ю','cm_n2s','dat_sg'),('я','cm_n2s','acc_sg'),('ём','cm_n2s','ins_sg'),('е','cm_n2s','prep_sg'),
('и','cm_n2s','nom_pl'),('ей','cm_n2s','gen_pl'),('ям','cm_n2s','dat_pl'),('ей','cm_n2s','acc_pl'),('ями','cm_n2s','ins_pl'),('ьми','cm_n2s','ins_pl'),('ях','cm_n2s','prep_pl'),
('ь','cm_put','nom_sg'),('и','cm_put','gen_sg'),('и','cm_put','dat_sg'),('ь','cm_put','acc_sg'),('ём','cm_put','ins_sg'),('и','cm_put','prep_sg'),
('и','cm_put','nom_pl'),('ей','cm_put','gen_pl'),('ям','cm_put','dat_pl'),('и','cm_put','acc_pl'),('ями','cm_put','ins_pl'),('ях','cm_put','prep_pl');
REPLACE INTO rita_comm_inflect_lexeme
 (id, lemma, pos, paradigm, stems, accent, stem_vowel, kind, features, examples, counterexamples, source) VALUES
('kon','конь','NOUN','cm_n2s','{"default":"кон"}','b',1,'regular','муж., одуш., мягкая основа','коня́, конём','коньём','Зализняк, статья конь'),
('put','путь','NOUN','cm_put','{"default":"пут"}','b',1,'mixed','муж., неодуш., разносклоняемое','пути́, путём','путью','Зализняк, статья путь');
REPLACE INTO rita_comm_inflect_exception
 (id, lexeme_id, gram, word, stress_char, kind, features, examples, counterexamples, source) VALUES
('put-gs','put','gen_sg','пути',3,'stress','родительный ед.','пути́','пу́ти','Зализняк, статья путь'),
('put-ds','put','dat_sg','пути',3,'stress','дательный ед.','пути́','пу́ти','Зализняк, статья путь'),
('put-ps','put','prep_sg','пути',3,'stress','предложный ед.','пути́','пу́ти','Зализняк, статья путь'),
('khoroshy-gf','khoroshy','gen_sg_f','хорошей',3,'irregular','безударное е после шипящей','хоро́шей','хорошой','Зализняк, статья хороший'),
('khoroshy-df','khoroshy','dat_sg_f','хорошей',3,'irregular','безударное е после шипящей','хоро́шей','хорошой','Зализняк, статья хороший'),
('khoroshy-if','khoroshy','ins_sg_f','хорошей',3,'irregular','безударное е после шипящей','хоро́шей','хорошой','Зализняк, статья хороший'),
('khoroshy-if2','khoroshy','ins_sg_f','хорошею',3,'irregular','вариант творительного','хоро́шею','хорошою','Зализняк, статья хороший'),
('khoroshy-pf','khoroshy','prep_sg_f','хорошей',3,'irregular','безударное е после шипящей','хоро́шей','хорошой','Зализняк, статья хороший'),
('novy-sm','novy','short_m','нов',1,'irregular','краткая форма','нов','новый: полная','Зализняк, статья новый'),
('novy-sf','novy','short_f','нова',3,'stress','краткая форма','нова́','но́вая: полная','Зализняк, статья новый'),
('novy-sn','novy','short_n','ново',1,'stress','краткая форма','но́во','но́вое: полная','Зализняк, статья новый'),
('novy-sp','novy','short_pl','новы',1,'stress','краткая форма','но́вы','но́вые: полная','Зализняк, статья новый'),
('novy-cmp','novy','comp','новее',3,'irregular','сравнительная степень','нове́е','но́вые: множественное','Зализняк, статья новый'),
('strogy-sm','strogy','short_m','строг',3,'irregular','краткая форма','строг','стро́гий: полная','Зализняк, статья строгий'),
('strogy-sf','strogy','short_f','строга',5,'stress','краткая форма','строга́','стро́гая: полная','Зализняк, статья строгий'),
('strogy-sn','strogy','short_n','строго',3,'stress','краткая форма','стро́го','стро́гое: полная','Зализняк, статья строгий'),
('strogy-sp','strogy','short_pl','строги',3,'stress','краткая форма','стро́ги','стро́гие: полная','Зализняк, статья строгий'),
('strogy-cmp','strogy','comp','строже',3,'irregular','г/ж, сравнительная степень','стро́же','строгее','Зализняк, статья строгий'),
('siny-cmp','siny','comp','синее',1,'irregular','сравнительная степень','си́нее','си́нее: также полная форма среднего рода','Зализняк, статья синий'),
('khoroshy-sm','khoroshy','short_m','хорош',3,'irregular','краткая форма','хоро́ш','хоро́ший: полная','Зализняк, статья хороший'),
('khoroshy-sf','khoroshy','short_f','хороша',5,'stress','краткая форма','хороша́','хоро́шая: полная','Зализняк, статья хороший'),
('khoroshy-sn','khoroshy','short_n','хорошо',5,'stress','краткая форма','хорошо́','хоро́шее: полная','Зализняк, статья хороший'),
('khoroshy-sp','khoroshy','short_pl','хороши',5,'stress','краткая форма','хороши́','хоро́шие: полная','Зализняк, статья хороший');
