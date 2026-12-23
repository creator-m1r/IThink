-- Смысловой слой S (D-643m): кто есть кто, роли, модальность и связи частей текста — только данные; логика — шифр
-- Rita/learn/mind/ling-s-sense.cipher. Условия правил — булевы формулы над флагами (как в 99-iplan): «A&B|!C» — ИЛИ термов,
-- терм — И литералов, «!» — НЕ (вычисляет dr_need). Флаги группы: C_<падеж> (nom acc gen dat ins prep), P (есть предлог),
-- P_<предлог>, ANIM, PRON, NAME, AGR (согласуется со сказуемым), Q (вопросительное слово); флаги предложения: V_<класс глагола>,
-- PASS (страдательный оборот), NEG, L_<лемма группы>. Смысл не зависит от пересказа: актив и пассив, «дать» и «получить»
-- дают одну и ту же пропозицию (модель «Смысл ⇔ Текст», конверсивы Мельчука).

-- Классы глаголов (по Апресяну и Падучевой): глагол может входить в несколько классов.
CREATE TABLE IF NOT EXISTS rita_ling_s_vclass (lemma VARCHAR(40) NOT NULL, vclass VARCHAR(12) NOT NULL, PRIMARY KEY (lemma, vclass));
REPLACE INTO rita_ling_s_vclass (lemma, vclass) VALUES
 ('дать', 'GIVE'), ('давать', 'GIVE'), ('подарить', 'GIVE'), ('дарить', 'GIVE'), ('отдать', 'GIVE'), ('отдавать', 'GIVE'),
 ('вручить', 'GIVE'), ('передать', 'GIVE'), ('принести', 'GIVE'), ('продать', 'GIVE'), ('купить', 'GIVE'), ('послать', 'GIVE'),
 ('получить', 'GET'), ('получать', 'GET'), ('взять', 'GET'), ('брать', 'GET'), ('принять', 'GET'),
 ('идти', 'MOTION'), ('пойти', 'MOTION'), ('прийти', 'MOTION'), ('приходить', 'MOTION'), ('уйти', 'MOTION'), ('уходить', 'MOTION'),
 ('войти', 'MOTION'), ('выйти', 'MOTION'), ('убежать', 'MOTION'), ('прибежать', 'MOTION'), ('побежать', 'MOTION'), ('бежать', 'MOTION'),
 ('поехать', 'MOTION'), ('приехать', 'MOTION'), ('уехать', 'MOTION'), ('ехать', 'MOTION'), ('плыть', 'MOTION'), ('уплыть', 'MOTION'),
 ('приплыть', 'MOTION'), ('лететь', 'MOTION'), ('улететь', 'MOTION'), ('прилететь', 'MOTION'), ('вернуться', 'MOTION'),
 ('сесть', 'MOTION'), ('лечь', 'MOTION'), ('встать', 'MOTION'), ('подойти', 'MOTION'), ('отойти', 'MOTION'), ('забраться', 'MOTION'),
 ('отпустить', 'MOTION'), ('бросить', 'MOTION'), ('положить', 'MOTION'), ('поставить', 'MOTION'), ('отправить', 'MOTION'),
 ('повести', 'MOTION'), ('отнести', 'MOTION'), ('посадить', 'MOTION'), ('пустить', 'MOTION'), ('закинуть', 'MOTION'),
 ('думать', 'THINK'), ('подумать', 'THINK'), ('считать', 'THINK'), ('полагать', 'THINK'), ('решить', 'THINK'), ('казаться', 'THINK'),
 ('верить', 'THINK'), ('поверить', 'THINK'), ('надеяться', 'THINK'), ('бояться', 'THINK'),
 ('знать', 'KNOW'), ('узнать', 'KNOW'), ('понять', 'KNOW'), ('понимать', 'KNOW'), ('догадаться', 'KNOW'), ('вспомнить', 'KNOW'),
 ('увидеть', 'PERCEIVE'), ('видеть', 'PERCEIVE'), ('услышать', 'PERCEIVE'), ('слышать', 'PERCEIVE'), ('заметить', 'PERCEIVE'),
 ('увидеть', 'KNOW'), ('заметить', 'KNOW'), ('услышать', 'KNOW'),
 ('сказать', 'SAY'), ('говорить', 'SAY'), ('спросить', 'SAY'), ('ответить', 'SAY'), ('попросить', 'SAY'), ('просить', 'SAY'),
 ('крикнуть', 'SAY'), ('рассказать', 'SAY'), ('велеть', 'SAY'), ('приказать', 'SAY'),
 ('хотеть', 'WANT'), ('захотеть', 'WANT'), ('желать', 'WANT'), ('мечтать', 'WANT'), ('собираться', 'WANT'), ('попросить', 'WANT'),
 ('просить', 'WANT'), ('велеть', 'WANT'), ('приказать', 'WANT'),
 ('мочь', 'MODAL'), ('смочь', 'MODAL'), ('уметь', 'MODAL'), ('суметь', 'MODAL'), ('стараться', 'MODAL'), ('пытаться', 'MODAL'),
 ('начать', 'PHASE'), ('стать', 'PHASE'), ('кончить', 'PHASE'), ('перестать', 'PHASE'), ('продолжать', 'PHASE'),
 ('нравиться', 'EXPER'), ('понравиться', 'EXPER'),
 ('жить', 'STATIC'), ('сидеть', 'STATIC'), ('стоять', 'STATIC'), ('лежать', 'STATIC'), ('ночевать', 'STATIC'), ('ждать', 'STATIC'),
 ('подождать', 'STATIC'), ('спать', 'STATIC'), ('заблудиться', 'STATIC'), ('работать', 'STATIC');

-- Глаголы, которые берут чужой глагол-инфинитив и задают ему модальность: WANT — желание (не факт), MODAL — возможность,
-- PHASE — фаза (факт самого действия). Сказуемым пропозиции становится инфинитив.
CREATE TABLE IF NOT EXISTS rita_ling_s_wrap (vclass VARCHAR(12) PRIMARY KEY, flag VARCHAR(12) NOT NULL);
REPLACE INTO rita_ling_s_wrap (vclass, flag) VALUES ('WANT', 'WISH'), ('MODAL', 'ABLE'), ('PHASE', 'PHASE');

-- Управление предлогов: какие падежи предлог допускает (остальные чтения слова после предлога отпадают).
CREATE TABLE IF NOT EXISTS rita_ling_s_prep (prep VARCHAR(12) PRIMARY KEY, cases VARCHAR(40) NOT NULL, alias VARCHAR(12) NOT NULL DEFAULT '');
REPLACE INTO rita_ling_s_prep (prep, cases, alias) VALUES
 ('от', 'gen', ''), ('из', 'gen', ''), ('изо', 'gen', 'из'), ('у', 'gen', ''), ('для', 'gen', ''), ('без', 'gen', ''), ('безо', 'gen', 'без'),
 ('до', 'gen', ''), ('около', 'gen', ''), ('возле', 'gen', ''), ('после', 'gen', ''), ('вокруг', 'gen', ''), ('из-за', 'gen', ''),
 ('к', 'dat', ''), ('ко', 'dat', 'к'), ('по', 'dat,acc,prep', ''), ('в', 'acc,prep', ''), ('во', 'acc,prep', 'в'),
 ('на', 'acc,prep', ''), ('за', 'acc,ins', ''), ('под', 'acc,ins', ''), ('подо', 'acc,ins', 'под'), ('с', 'gen,ins,acc', ''),
 ('со', 'gen,ins,acc', 'с'), ('о', 'prep,acc', ''), ('об', 'prep,acc', 'о'), ('обо', 'prep', 'о'), ('про', 'acc', ''),
 ('над', 'ins', ''), ('надо', 'ins', 'над'), ('перед', 'ins', ''), ('передо', 'ins', 'перед'), ('между', 'ins', ''),
 ('через', 'acc', ''), ('сквозь', 'acc', ''), ('при', 'prep', '');

-- Смысловые роли: single = 1 — в предложении одна такая группа; case_code — падеж, по которому выбирается чтение
-- многозначной формы (ворона/ворон, Коле — коля/кола); пусто — падеж задаёт предлог.
CREATE TABLE IF NOT EXISTS rita_ling_s_role (role VARCHAR(16) PRIMARY KEY, single INTEGER NOT NULL, case_code VARCHAR(16) NOT NULL, meaning TEXT NOT NULL);
REPLACE INTO rita_ling_s_role (role, single, case_code, meaning) VALUES
 ('agent', 1, 'nom', 'деятель: кто делает'), ('patient', 1, 'acc,gen', 'предмет действия: что, кого'),
 ('recipient', 1, 'dat', 'адресат: кому'), ('instrument', 1, 'ins', 'орудие: чем'), ('experiencer', 1, 'dat', 'кто испытывает'),
 ('stimulus', 1, 'nom', 'что вызывает чувство'), ('source', 0, '', 'откуда, от кого'), ('goal', 0, '', 'куда, к кому'),
 ('location', 0, '', 'где'), ('comit', 0, '', 'с кем вместе'), ('topic', 0, '', 'о чём'), ('benef', 0, '', 'для кого'),
 ('purpose', 0, '', 'за чем (цель движения)'), ('path', 0, '', 'по какому пути'), ('possessor', 0, 'gen', 'чей'),
 ('time', 0, '', 'когда'), ('manner', 0, '', 'как');

-- Правила ролей по порядку: первая подходящая формула даёт роль; занятая одиночная роль пропускается.
CREATE TABLE IF NOT EXISTS rita_ling_s_role_rule (prio INTEGER PRIMARY KEY, need TEXT NOT NULL, role VARCHAR(16) NOT NULL, note TEXT NOT NULL);
DELETE FROM rita_ling_s_role_rule;
INSERT INTO rita_ling_s_role_rule (prio, need, role, note) VALUES
 (10, 'PASS&C_nom&!P&AGR', 'patient', 'страдательный оборот: подлежащее — предмет действия (мост был построен)'),
 (11, 'PASS&C_ins&!P', 'agent', 'страдательный оборот: творительный — деятель (построен солдатами)'),
 (15, 'V_EXPER&C_dat&!P', 'experiencer', 'мне нравится: дательный — кто испытывает'),
 (16, 'V_EXPER&C_nom&!P', 'stimulus', 'нравится что'),
 (20, 'C_nom&!P&AGR&!PASS', 'agent', 'именительный, согласованный со сказуемым — деятель'),
 (21, 'C_nom&!P&!PASS&NOVERB', 'agent', 'нет личного глагола (инфинитив): именительный — деятель'),
 (30, 'C_acc&!P&!PASS', 'patient', 'винительный без предлога — предмет действия'),
 (31, 'C_gen&!P&NEG&!PASS', 'patient', 'родительный отрицания (не нашёл дороги)'),
 (35, 'C_dat&!P', 'recipient', 'дательный без предлога — адресат'),
 (40, 'C_ins&!P', 'instrument', 'творительный без предлога — орудие'),
 (45, 'P_за&C_ins&V_MOTION', 'purpose', 'пошла за грибами — цель движения'),
 (50, 'P_от|P_из|P_с&C_gen', 'source', 'откуда, от кого'),
 (51, 'P_к|P_до|P_в&C_acc&V_MOTION|P_на&C_acc&V_MOTION|P_за&C_acc&V_MOTION|P_под&C_acc&V_MOTION|P_в&C_acc&!C_prep|P_на&C_acc&!C_prep', 'goal', 'куда: направление движения'),
 (52, 'P_в|P_на|P_у|P_под|P_над|P_около|P_возле|P_за|P_перед|P_при|P_между|P_вокруг', 'location', 'где'),
 (53, 'P_с&C_ins', 'comit', 'с кем вместе'),
 (54, 'P_о|P_про', 'topic', 'о чём'),
 (55, 'P_для', 'benef', 'для кого'),
 (56, 'P_через|P_по|P_сквозь', 'path', 'по какому пути'),
 (57, 'P_после|P_до', 'time', 'когда'),
 (70, 'C_gen&!P', 'possessor', 'родительный без предлога — чей');

-- Наречия с ролью (обстоятельства).
CREATE TABLE IF NOT EXISTS rita_ling_s_adv (lemma VARCHAR(20) PRIMARY KEY, role VARCHAR(16) NOT NULL);
REPLACE INTO rita_ling_s_adv (lemma, role) VALUES
 ('домой', 'goal'), ('туда', 'goal'), ('сюда', 'goal'), ('назад', 'goal'), ('вперёд', 'goal'), ('наверх', 'goal'), ('вниз', 'goal'),
 ('дома', 'location'), ('там', 'location'), ('здесь', 'location'), ('тут', 'location'), ('везде', 'location'), ('рядом', 'location'),
 ('вчера', 'time'), ('сегодня', 'time'), ('завтра', 'time'), ('однажды', 'time'), ('утром', 'time'), ('вечером', 'time'),
 ('ночью', 'time'), ('днём', 'time'), ('потом', 'time'), ('сначала', 'time'), ('давно', 'time'), ('скоро', 'time'),
 ('рано', 'manner'), ('поздно', 'manner'), ('быстро', 'manner'), ('медленно', 'manner'), ('громко', 'manner'), ('тихо', 'manner');

-- Вопросительные слова: kind np — роль задают те же правила ролей (кто, что, кого, кому, чем, о чём); adv — роль из строки;
-- rel — ответ — связанная пропозиция (почему — причина, зачем — цель).
CREATE TABLE IF NOT EXISTS rita_ling_s_qword (lemma VARCHAR(16) PRIMARY KEY, kind VARCHAR(8) NOT NULL, role VARCHAR(16) NOT NULL);
REPLACE INTO rita_ling_s_qword (lemma, kind, role) VALUES
 ('кто', 'np', ''), ('что', 'np', ''), ('где', 'adv', 'location'), ('куда', 'adv', 'goal'), ('откуда', 'adv', 'source'),
 ('когда', 'adv', 'time'), ('как', 'adv', 'manner'), ('почему', 'rel', 'CAUSE'), ('отчего', 'rel', 'CAUSE'), ('зачем', 'rel', 'PURPOSE');

-- Глаголы-заместители: «что сделал X» — ответ — само действие.
CREATE TABLE IF NOT EXISTS rita_ling_s_proverb (lemma VARCHAR(16) PRIMARY KEY);
REPLACE INTO rita_ling_s_proverb (lemma) VALUES ('сделать'), ('делать');

-- Связи частей текста (теория риторической структуры): at — mid (внутри предложения) или start (начало предложения);
-- from — какая часть источник отношения: right — правая (потому что X: X — причина левой), left — левая; split comma —
-- придаточное до первой запятой (Если X, Y). Условия на соседние части — в шифре (И делит, только если в обеих частях есть глагол).
CREATE TABLE IF NOT EXISTS rita_ling_s_link (marker VARCHAR(24) PRIMARY KEY, at VARCHAR(6) NOT NULL, rel VARCHAR(12) NOT NULL, src VARCHAR(6) NOT NULL, split VARCHAR(8) NOT NULL DEFAULT '');
REPLACE INTO rita_ling_s_link (marker, at, rel, src, split) VALUES
 (', потому что ', 'mid', 'CAUSE', 'right', ''), (', так как ', 'mid', 'CAUSE', 'right', ''), (', оттого что ', 'mid', 'CAUSE', 'right', ''),
 (', поэтому ', 'mid', 'CAUSE', 'left', ''), (', и поэтому ', 'mid', 'CAUSE', 'left', ''), (', так что ', 'mid', 'CAUSE', 'left', ''),
 (', чтобы ', 'mid', 'PURPOSE', 'right', ''), (', что ', 'mid', 'CONTENT', 'right', ''), (', будто ', 'mid', 'CONTENT', 'right', ''),
 (', но ', 'mid', 'CONTRAST', 'right', ''), (', а ', 'mid', 'CONTRAST', 'right', ''), (', однако ', 'mid', 'CONTRAST', 'right', ''),
 (', хотя ', 'mid', 'CONCESS', 'right', ''), (', когда ', 'mid', 'TIME', 'right', ''), (', если ', 'mid', 'COND', 'right', ''),
 (', и ', 'mid', 'SEQ', 'left', ''), (' и ', 'mid', 'SEQ', 'left', ''), (', ', 'mid', 'SEQ', 'left', ''),
 ('если ', 'start', 'COND', 'left', 'comma'), ('когда ', 'start', 'TIME', 'left', 'comma'), ('хотя ', 'start', 'CONCESS', 'left', 'comma'),
 ('потому что ', 'start', 'CAUSE', 'left', 'comma'), ('чтобы ', 'start', 'PURPOSE', 'left', 'comma'),
 ('поэтому ', 'start', 'CAUSE', 'left', 'prev'), ('но ', 'start', 'CONTRAST', 'right', 'prev'), ('а ', 'start', 'CONTRAST', 'right', 'prev'),
 ('однако ', 'start', 'CONTRAST', 'right', 'prev'), ('потом ', 'start', 'SEQ', 'left', 'prev'), ('затем ', 'start', 'SEQ', 'left', 'prev');

-- Модальность пропозиции (факт или нет): первая истинная формула над флагами пропозиции. Флаги: Q — вопрос, IRR — «бы»,
-- COND — условие, CONSEQ — следствие условия, BEL — содержание мнения (думал, что…), FACTIVE — содержание знания или восприятия
-- (знал, увидел, что… — факт), WISH — желание или цель, ABLE — возможность (мочь).
CREATE TABLE IF NOT EXISTS rita_ling_s_status (prio INTEGER PRIMARY KEY, need TEXT NOT NULL, mode VARCHAR(12) NOT NULL, note TEXT NOT NULL);
DELETE FROM rita_ling_s_status;
INSERT INTO rita_ling_s_status (prio, need, mode, note) VALUES
 (1, 'Q', 'ask', 'вопрос — не утверждение'),
 (2, 'IRR', 'irreal', 'сослагательное — не было'),
 (3, 'COND|CONSEQ', 'hyp', 'условие и его следствие — предположение'),
 (4, 'BEL&!FACTIVE', 'belief', 'мнение персонажа — не факт мира'),
 (5, 'WISH|PURPOSE', 'wish', 'желание, цель — ещё не факт'),
 (6, 'ABLE&NEG', 'unable', 'не мог — действие не совершилось'),
 (7, 'ABLE', 'able', 'мог — возможность'),
 (9, '', 'fact', 'утверждение повествователя — факт мира');

-- Кореференция: kind pron — местоимение третьего лица, zero — пропущенное подлежащее. Флаги кандидата: G (род совпал),
-- NUM (число), ANIM, LOCAL (уже занят в этом предложении — местоимение не указывает на соседа по предложению, кроме себя),
-- SAMEROLE (в прошлом предложении был в той же роли), PREVAGENT (деятель прошлого предложения), R_<роль местоимения>.
-- Из подходящих по первой истинной строке берётся последний упомянутый.
CREATE TABLE IF NOT EXISTS rita_ling_s_coref (kind VARCHAR(6) NOT NULL, prio INTEGER NOT NULL, need TEXT NOT NULL, note TEXT NOT NULL, PRIMARY KEY (kind, prio));
DELETE FROM rita_ling_s_coref;
INSERT INTO rita_ling_s_coref (kind, prio, need, note) VALUES
 ('pron', 1, 'G&NUM&!LOCAL&SAMEROLE', 'параллелизм: та же роль, что в прошлом предложении (поймал рыбку. Отпустил её)'),
 ('pron', 2, 'G&NUM&!LOCAL&PREVAGENT', 'центр внимания — деятель прошлого предложения'),
 ('pron', 3, 'G&NUM&!LOCAL&ANIM&R_agent', 'деятель-местоимение — одушевлённый'),
 ('pron', 4, 'G&NUM&!LOCAL', 'ближайший по тексту, согласованный в роде и числе'),
 ('zero', 1, 'PREVAGENT&G&NUM', 'пропущенное подлежащее — деятель прошлого предложения (пришёл, сел, заплакал)'),
 ('zero', 2, 'G&NUM&ANIM', 'ближайший одушевлённый, согласованный со сказуемым');

-- Местоимения: род и число (пусто — согласуется с любым родом).
CREATE TABLE IF NOT EXISTS rita_ling_s_pron (lemma VARCHAR(10) PRIMARY KEY, gender VARCHAR(2) NOT NULL, num VARCHAR(2) NOT NULL, person INTEGER NOT NULL);
REPLACE INTO rita_ling_s_pron (lemma, gender, num, person) VALUES
 ('он', 'm', 'sg', 3), ('она', 'f', 'sg', 3), ('оно', 'n', 'sg', 3), ('они', '', 'pl', 3),
 ('я', '', 'sg', 1), ('ты', '', 'sg', 2), ('мы', '', 'pl', 1), ('вы', '', 'pl', 2), ('кто', '', '', 0), ('что', 'n', 'sg', 0);

-- Граммема личного глагола → род и число подлежащего (для согласования и пропущенного подлежащего).
CREATE TABLE IF NOT EXISTS rita_ling_s_vgram (gram VARCHAR(10) PRIMARY KEY, gender VARCHAR(2) NOT NULL, num VARCHAR(2) NOT NULL);
REPLACE INTO rita_ling_s_vgram (gram, gender, num) VALUES
 ('past_m', 'm', 'sg'), ('past_f', 'f', 'sg'), ('past_n', 'n', 'sg'), ('past_pl', '', 'pl'), ('3s', '', 'sg'), ('3p', '', 'pl'),
 ('1s', '', 'sg'), ('2s', '', 'sg'), ('1p', '', 'pl'), ('2p', '', 'pl');

-- Служебные слова — флаги предложения.
CREATE TABLE IF NOT EXISTS rita_ling_s_mark (lemma VARCHAR(10) PRIMARY KEY, flag VARCHAR(8) NOT NULL);
REPLACE INTO rita_ling_s_mark (lemma, flag) VALUES ('не', 'NEG'), ('ни', 'NEG'), ('бы', 'IRR'), ('б', 'IRR'), ('ли', 'QY'), ('неужели', 'QY');

-- Конверсивы и синонимы (лексические функции Conv, Syn): глагол → общая пропозиция с перестановкой ролей;
-- need — формула флагов предложения (L_подарок — в предложении есть слово «подарок»); remap — «из>в», пусто после «>» — роль убрать.
CREATE TABLE IF NOT EXISTS rita_ling_s_conv (lemma VARCHAR(40) NOT NULL, prio INTEGER NOT NULL, need TEXT NOT NULL, pred VARCHAR(40) NOT NULL, remap TEXT NOT NULL, PRIMARY KEY (lemma, prio));
REPLACE INTO rita_ling_s_conv (lemma, prio, need, pred, remap) VALUES
 ('получить', 1, 'L_подарок', 'подарить', 'agent>recipient;source>agent;goal>'),
 ('получить', 2, '', 'дать', 'agent>recipient;source>agent'),
 ('получать', 1, '', 'дать', 'agent>recipient;source>agent'),
 ('вручить', 1, '', 'дать', ''), ('отдать', 1, '', 'дать', ''), ('передать', 1, '', 'дать', ''), ('давать', 1, '', 'дать', ''),
 ('дарить', 1, '', 'подарить', ''),
 ('принять', 1, '', 'дать', 'agent>recipient;source>agent'),
 ('купить', 1, '', 'купить', 'recipient>benef'),
 ('бояться', 1, '', 'бояться', 'patient>stimulus'),
 ('испугаться', 1, '', 'бояться', 'patient>stimulus');

-- Страдательное причастие → глагол (пойманный → поймать): окончание и замена, глагол проверяется словарём.
CREATE TABLE IF NOT EXISTS rita_ling_s_part (suffix VARCHAR(10) NOT NULL, repl VARCHAR(10) NOT NULL, prio INTEGER NOT NULL, PRIMARY KEY (suffix, repl));
REPLACE INTO rita_ling_s_part (suffix, repl, prio) VALUES
 ('анный', 'ать', 1), ('янный', 'ять', 1), ('енный', 'ить', 2), ('ённый', 'ить', 2), ('енный', 'еть', 3), ('ённый', 'ести', 4),
 ('тый', 'ть', 1), ('итый', 'ить', 1);

-- Слова ответов.
CREATE TABLE IF NOT EXISTS rita_ling_s_say (key VARCHAR(20) PRIMARY KEY, text TEXT NOT NULL);
REPLACE INTO rita_ling_s_say (key, text) VALUES
 ('yes', 'да'), ('no', 'нет'), ('unknown', 'неизвестно'), ('cmd_read', 'смысл текста'), ('cmd_ask', 'по тексту'),
 ('ents', 'Персонажи и предметы'), ('props', 'Пропозиции'), ('code', 'Смысловой код'), ('none', 'Текста для вопроса нет — сначала «смысл текста: …».'),
 ('because', 'потому что'), ('purpose', 'чтобы'), ('belief', 'так думал'), ('wish', 'хотел'), ('cards', 'Карточки');

-- Временная память разговора: последний разобранный текст (П-246 — не постоянная память).
CREATE TABLE IF NOT EXISTS rita_ling_s_text (session VARCHAR(80) PRIMARY KEY, text TEXT NOT NULL);

-- Мнемоники смыслового кода.
REPLACE INTO rita_asm_op (mnem, code, operands, meaning, example) VALUES
 ('ENT', 227, -1, 'сущность текста: персонаж или предмет — лемма, род, число, одушевлённость, другие имена, признаки', 'ENT e1, старик, m, sg, anim'),
 ('CRF', 228, -1, 'кореференция: местоимение или пропущенное подлежащее указывает на сущность', 'CRF p4, её, e3'),
 ('PRP', 229, -1, 'пропозиция: общее сказуемое и смысловые роли (не зависит от залога и конверсива)', 'PRP p1, дать, agent=e1, recipient=e2, patient=e3'),
 ('FCT', 230, -1, 'модальность пропозиции: fact, belief, wish, hyp, able, irreal, ask; neg — отрицание; holder — чьё мнение или желание', 'FCT p3, belief, holder=e1'),
 ('DRL', 231, -1, 'связь частей текста: CAUSE, PURPOSE, COND, CONTENT, CONTRAST, CONCESS, TIME, SEQ — от источника к следствию', 'DRL CAUSE, p4, p3'),
 ('MNT', 232, -1, 'ментальное состояние персонажа: мнение или желание с содержанием', 'MNT e1, belief, p5');

-- Приложение (девочка Маша, старик Иван, кот Васька): соседние группы одного падежа без предлога, одна из них — имя, —
-- одна сущность с двумя именами. Флаги пары: ADJ (стоят рядом), SAMECASE, NAME1, NAME2 (имя — первая, вторая), P2 (у второй
-- предлог), PRON1, PRON2 (местоимение). Первая истинная формула — слить.
CREATE TABLE IF NOT EXISTS rita_ling_s_appos (prio INTEGER PRIMARY KEY, need TEXT NOT NULL, note TEXT NOT NULL);
DELETE FROM rita_ling_s_appos;
INSERT INTO rita_ling_s_appos (prio, need, note) VALUES
 (1, 'ADJ&SAMECASE&!P2&NAME2&!NAME1&!PRON1&!PRON2', 'нарицательное + имя: девочка Маша'),
 (2, 'ADJ&SAMECASE&!P2&NAME1&!NAME2&!PRON1&!PRON2', 'имя + нарицательное: Маша-девочка');

-- Однородные члены (ворон, голубь, олень и змея; он и звери): вторая группа присоединяется к первой — общая роль,
-- одна сущность-группа (на неё указывает «они»). Флаги пары: CONJ (между ними «и», «или», «да»), COMMA (запятая),
-- SAMECASE (есть общий падеж), P1, P2 (предлог у первой, второй), NAME1, NAME2.
CREATE TABLE IF NOT EXISTS rita_ling_s_coord (prio INTEGER PRIMARY KEY, need TEXT NOT NULL, note TEXT NOT NULL);
DELETE FROM rita_ling_s_coord;
INSERT INTO rita_ling_s_coord (prio, need, note) VALUES
 (1, 'CONJ&SAMECASE&!P1&!P2', 'кот и пёс'),
 (2, 'CONJ&SAMECASE&P1&P2', 'в лесу и в поле'),
 (3, 'COMMA&SAMECASE&!P1&!P2', 'ворон, голубь, олень'),
 (4, 'COMMA&SAMECASE&P1&P2', 'в лесу, в поле');
CREATE TABLE IF NOT EXISTS rita_ling_s_conj (lemma VARCHAR(8) PRIMARY KEY);
REPLACE INTO rita_ling_s_conj (lemma) VALUES ('и'), ('или'), ('да'), ('либо');

-- Формы, которые разбор слова путает (собою — не «соболь»): форма → лемма, часть речи, падежи.
CREATE TABLE IF NOT EXISTS rita_ling_s_form (word VARCHAR(16) PRIMARY KEY, lemma VARCHAR(16) NOT NULL, pos VARCHAR(6) NOT NULL, cases VARCHAR(40) NOT NULL);
REPLACE INTO rita_ling_s_form (word, lemma, pos, cases) VALUES
 ('себя', 'себя', 'PRON', 'gen,acc'), ('себе', 'себя', 'PRON', 'dat,prep'), ('собой', 'себя', 'PRON', 'ins'), ('собою', 'себя', 'PRON', 'ins');
-- Возвратное местоимение (лицо 4): указывает на деятеля своего предложения.
REPLACE INTO rita_ling_s_pron (lemma, gender, num, person) VALUES ('себя', '', '', 4);

-- Прямая речь: сказанное персонажем — не факт мира, а его слова (говорящий — holder).
REPLACE INTO rita_ling_s_status (prio, need, mode, note) VALUES (8, 'SPEECH', 'said', 'прямая речь персонажа — его слова, не факт мира');
REPLACE INTO rita_ling_s_vclass (lemma, vclass) VALUES ('собраться', 'WANT'), ('собраться', 'MOTION'), ('закричать', 'SAY'), ('молвить', 'SAY'), ('отвечать', 'SAY'), ('сказывать', 'SAY');
-- Глагол 1-го и 2-го лица без подлежащего: подлежащее — само лицо (поешь, сядешь — «ты» вообще; в прямой речи «я» — говорящий).
CREATE TABLE IF NOT EXISTS rita_ling_s_vperson (gram VARCHAR(10) PRIMARY KEY, pron VARCHAR(4) NOT NULL);
REPLACE INTO rita_ling_s_vperson (gram, pron) VALUES ('1s', 'я'), ('2s', 'ты'), ('1p', 'мы'), ('2p', 'вы'), ('imper_sg', 'ты'), ('imper_pl', 'вы');

-- ===== Время и порядок событий (D-644m) =====
-- Вид глагола: словарь (rita_verb_aspect и ядро ниже) и правила-формулы над флагами формы: DICT_P, DICT_I (словарь),
-- YVA (-ывать, -ивать), AVA (-авать), NUT (-нуть), PREF (приставка + существующий глагол), INDET (приставка + глагол
-- ненаправленного движения: уходить, приносить — несовершенный).
CREATE TABLE IF NOT EXISTS rita_ling_s_aspect (lemma VARCHAR(40) PRIMARY KEY, aspect VARCHAR(4) NOT NULL);
REPLACE INTO rita_ling_s_aspect (lemma, aspect) VALUES
 ('дать', 'perf'), ('взять', 'perf'), ('сесть', 'perf'), ('лечь', 'perf'), ('стать', 'perf'), ('встать', 'perf'), ('купить', 'perf'),
 ('бросить', 'perf'), ('решить', 'perf'), ('пустить', 'perf'), ('кончить', 'perf'), ('деть', 'perf'), ('поймать', 'perf'),
 ('прийти', 'perf'), ('уйти', 'perf'), ('войти', 'perf'), ('выйти', 'perf'), ('найти', 'perf'), ('пойти', 'perf'), ('зайти', 'perf'),
 ('подойти', 'perf'), ('отойти', 'perf'), ('перейти', 'perf'), ('съесть', 'perf'), ('опоздать', 'perf'), ('подождать', 'perf'),
 ('получить', 'perf'), ('сказать', 'perf'), ('лишить', 'perf'), ('простить', 'perf'), ('ступить', 'perf'), ('явиться', 'perf'),
 ('случиться', 'perf'), ('родиться', 'perf'), ('умереть', 'perf'), ('убить', 'perf'), ('взойти', 'perf'), ('сделать', 'perf'),
 ('собраться', 'perf'), ('понять', 'perf'), ('принять', 'perf'), ('начать', 'perf'), ('снять', 'perf'), ('отнять', 'perf'),
 ('стемнеть', 'perf'), ('накрыть', 'perf'), ('закрыть', 'perf'), ('открыть', 'perf'), ('лишиться', 'perf'), ('очутиться', 'perf'),
 ('идти', 'impf'), ('ехать', 'impf'), ('быть', 'impf'), ('жить', 'impf'), ('думать', 'impf'), ('знать', 'impf'), ('хотеть', 'impf'),
 ('мочь', 'impf'), ('сидеть', 'impf'), ('стоять', 'impf'), ('лежать', 'impf'), ('спать', 'impf'), ('бродить', 'impf'),
 ('любить', 'impf'), ('видеть', 'impf'), ('слышать', 'impf'), ('говорить', 'impf'), ('ловить', 'impf'), ('нести', 'impf'),
 ('вести', 'impf'), ('везти', 'impf'), ('плыть', 'impf'), ('лететь', 'impf'), ('бежать', 'impf'), ('понимать', 'impf'),
 ('собираться', 'impf'), ('получать', 'impf'), ('отвечать', 'impf'), ('помогать', 'impf'), ('начинать', 'impf');
CREATE TABLE IF NOT EXISTS rita_ling_s_vprefix (prefix VARCHAR(8) PRIMARY KEY);
REPLACE INTO rita_ling_s_vprefix (prefix) VALUES ('по'), ('при'), ('у'), ('вы'), ('за'), ('на'), ('от'), ('ото'), ('пере'), ('про'),
 ('с'), ('со'), ('раз'), ('рас'), ('разо'), ('о'), ('об'), ('обо'), ('под'), ('подо'), ('в'), ('во'), ('вз'), ('вс'), ('до'),
 ('из'), ('ис'), ('недо'), ('пре'), ('над');
-- Глаголы ненаправленного движения: с приставкой остаются несовершенными (уходить, приносить, прилетать).
CREATE TABLE IF NOT EXISTS rita_ling_s_indet (lemma VARCHAR(16) PRIMARY KEY);
REPLACE INTO rita_ling_s_indet (lemma) VALUES ('ходить'), ('носить'), ('водить'), ('возить'), ('бегать'), ('летать'), ('плавать'),
 ('ездить'), ('лазить'), ('катать'), ('таскать'), ('гонять');
CREATE TABLE IF NOT EXISTS rita_ling_s_asp_rule (prio INTEGER PRIMARY KEY, need TEXT NOT NULL, aspect VARCHAR(4) NOT NULL, note TEXT NOT NULL);
DELETE FROM rita_ling_s_asp_rule;
INSERT INTO rita_ling_s_asp_rule (prio, need, aspect, note) VALUES
 (1, 'DICT_P', 'perf', 'словарь'), (2, 'DICT_I', 'impf', 'словарь'),
 (3, 'YVA|AVA', 'impf', 'вторичный несовершенный: рассказывать, отдавать'),
 (4, 'INDET', 'impf', 'приставка + ненаправленное движение: уходить'),
 (5, 'PREF', 'perf', 'приставка + существующий глагол: прочитать, увидеть, убежать'),
 (6, 'NUT', 'perf', 'однократный: крикнуть, проснуться'),
 (9, '', 'impf', 'по умолчанию — несовершенный');

-- Время глагола: граммема → время (настоящее совершенного вида — будущее).
CREATE TABLE IF NOT EXISTS rita_ling_s_tense (gram VARCHAR(10) PRIMARY KEY, tense VARCHAR(6) NOT NULL);
REPLACE INTO rita_ling_s_tense (gram, tense) VALUES ('past_m', 'past'), ('past_f', 'past'), ('past_n', 'past'), ('past_pl', 'past'),
 ('1s', 'pres'), ('2s', 'pres'), ('3s', 'pres'), ('1p', 'pres'), ('2p', 'pres'), ('3p', 'pres'), ('imper_sg', 'imp'), ('imper_pl', 'imp');

-- Временные связи частей (новые маркеры к rita_ling_s_link): пока — одновременно, после того как — придаточное раньше,
-- перед тем как — придаточное позже, как только — сразу после; в начале предложения: до этого — раньше прошлого, в это время — одновременно.
REPLACE INTO rita_ling_s_link (marker, at, rel, src, split) VALUES
 (', пока ', 'mid', 'T_WHILE', 'right', ''), (', после того как ', 'mid', 'T_AFTER', 'right', ''), (', перед тем как ', 'mid', 'T_BEFORE', 'right', ''),
 (', прежде чем ', 'mid', 'T_BEFORE', 'right', ''), (', как только ', 'mid', 'T_IMMED', 'right', ''), (', до того как ', 'mid', 'T_BEFORE', 'right', ''),
 ('пока ', 'start', 'T_WHILE', 'left', 'comma'), ('после того как ', 'start', 'T_AFTER', 'left', 'comma'), ('перед тем как ', 'start', 'T_BEFORE', 'left', 'comma'),
 ('прежде чем ', 'start', 'T_BEFORE', 'left', 'comma'), ('как только ', 'start', 'T_IMMED', 'left', 'comma'), ('до того как ', 'start', 'T_BEFORE', 'left', 'comma'),
 ('до этого ', 'start', 'T_BACK', 'right', 'prev'), ('раньше ', 'start', 'T_BACK', 'right', 'prev'), ('прежде ', 'start', 'T_BACK', 'right', 'prev'),
 ('в это время ', 'start', 'T_WHILE', 'right', 'prev'), ('тем временем ', 'start', 'T_WHILE', 'right', 'prev'), ('между тем ', 'start', 'T_WHILE', 'right', 'prev'),
 ('после этого ', 'start', 'SEQ', 'left', 'prev'), ('сначала ', 'start', 'SEQ', 'left', 'prev'), (', потом ', 'mid', 'SEQ', 'left', ''), (', затем ', 'mid', 'SEQ', 'left', '');

-- Порядок двух связанных пропозиций (from → to связи): первая истинная формула. Флаги: R_<связь>, PF, PT (совершенный вид
-- у from, to), FPAST, FFUT, TPAST, TFUT (время). Итог: lt — from раньше to, gt — from позже to, sim — одновременно (пересекаются).
CREATE TABLE IF NOT EXISTS rita_ling_s_torder (prio INTEGER PRIMARY KEY, need TEXT NOT NULL, ord VARCHAR(4) NOT NULL, note TEXT NOT NULL);
DELETE FROM rita_ling_s_torder;
INSERT INTO rita_ling_s_torder (prio, need, ord, note) VALUES
 (1, 'FPAST&TFUT', 'lt', 'прошлое раньше будущего'), (2, 'FFUT&TPAST', 'gt', 'будущее позже прошлого'),
 (5, 'R_T_WHILE', 'sim', 'пока X, Y — одновременно'),
 (6, 'R_T_AFTER|R_T_IMMED', 'lt', 'после того как X / как только X — X раньше'),
 (7, 'R_T_BEFORE', 'gt', 'перед тем как X, Y — X позже'),
 (8, 'R_T_BACK', 'lt', 'до этого X — X раньше прошлого события'),
 (10, 'R_TIME&PF&PT', 'lt', 'когда пришёл, ушли — сначала одно, потом другое'),
 (11, 'R_TIME', 'sim', 'когда шёл, увидел — второе на фоне первого'),
 (12, 'R_CAUSE|R_COND', 'lt', 'причина и условие раньше следствия'),
 (13, 'R_PURPOSE', 'gt', 'цель позже действия'),
 (20, 'R_SEQ&PF&PT|R_CONTRAST&PF&PT|R_SEQ&PF&!PT', 'lt', 'рассказ: совершённые события идут друг за другом'),
 (21, 'R_SEQ|R_CONTRAST', 'sim', 'несовершённое — фон, пересекается с соседним');

-- Вопросы о времени: kind earlier — «что было раньше: A или B»; first, last — первое, последнее действие; after, before,
-- while — относительно придаточного вопроса (после того как, перед тем как, пока).
CREATE TABLE IF NOT EXISTS rita_ling_s_tq (marker VARCHAR(30) PRIMARY KEY, kind VARCHAR(8) NOT NULL);
REPLACE INTO rita_ling_s_tq (marker, kind) VALUES
 ('что было раньше', 'earlier'), ('что случилось раньше', 'earlier'), ('что произошло раньше', 'earlier'), ('что было сначала', 'earlier'),
 ('что было позже', 'later'), ('что случилось позже', 'later'),
 (' сначала', 'first'), (' в начале', 'first'), (' первым делом', 'first'),
 (' в конце', 'last'), (' наконец', 'last'), (' напоследок', 'last');
REPLACE INTO rita_ling_s_say (key, text) VALUES ('same_time', 'одновременно');
REPLACE INTO rita_asm_op (mnem, code, operands, meaning, example) VALUES
 ('TMP', 233, -1, 'время и порядок событий: время и вид пропозиции, её место на шкале рассказа; lt — раньше, sim — одновременно', 'TMP p2, past, perf, 3');
REPLACE INTO rita_ling_s_proverb (lemma) VALUES ('произойти'), ('случиться'), ('происходить');
-- Расчленённый союз (запятая внутри: «после того, как»).
REPLACE INTO rita_ling_s_link (marker, at, rel, src, split) VALUES
 (' после того, как ', 'mid', 'T_AFTER', 'right', ''), (' перед тем, как ', 'mid', 'T_BEFORE', 'right', ''), (' до того, как ', 'mid', 'T_BEFORE', 'right', ''),
 (', после того, как ', 'mid', 'T_AFTER', 'right', ''), (', перед тем, как ', 'mid', 'T_BEFORE', 'right', ''), (', до того, как ', 'mid', 'T_BEFORE', 'right', ''),
 (' потому, что ', 'mid', 'CAUSE', 'right', ''), (', потому, что ', 'mid', 'CAUSE', 'right', ''), (' оттого, что ', 'mid', 'CAUSE', 'right', ''),
 (' для того чтобы ', 'mid', 'PURPOSE', 'right', ''), (', для того чтобы ', 'mid', 'PURPOSE', 'right', ''), (' для того, чтобы ', 'mid', 'PURPOSE', 'right', ''), (', для того, чтобы ', 'mid', 'PURPOSE', 'right', '');

-- Переходность глагола (V_TRANS): управление rita_govern / rita_comm_govern с винительным без предлога, приставочный глагол —
-- по бесприставочному (нарисовать ← рисовать), ядро ниже; возвратные (-ся) — непереходные. Нужна, чтобы различать
-- «нарисовал дом» (дом — предмет, подлежащее пропущено) и «прозвенел звонок» (звонок — подлежащее).
CREATE TABLE IF NOT EXISTS rita_ling_s_trans (lemma VARCHAR(40) PRIMARY KEY);
REPLACE INTO rita_ling_s_trans (lemma) VALUES ('ловить'), ('поймать'), ('показать'), ('бить'), ('разбить'), ('строить'), ('писать'), ('видеть'),
 ('найти'), ('взять'), ('дать'), ('закрыть'), ('открыть'), ('крыть'), ('есть'), ('съесть'), ('делать'), ('сделать'), ('бросить'), ('купить'),
 ('дарить'), ('подарить'), ('отдать'), ('получить'), ('спросить'), ('звать'), ('позвать'), ('садить'), ('тянуть'), ('пустить'), ('любить'),
 ('читать'), ('рисовать'), ('вязать'), ('нести'), ('везти'), ('вести'), ('держать'), ('мыть'), ('шить'), ('варить'), ('готовить'),
 ('благодарить'), ('убить'), ('ранить'), ('слышать'), ('знать'), ('помнить'), ('встретить'), ('искать'), ('терять'), ('потерять'),
 ('ругать'), ('бранить'), ('кормить'), ('поить'), ('учить'), ('просить'), ('жалеть'), ('пожалеть'), ('хвалить'), ('продать');
-- Деятель: раньше — перед глаголом, одушевлённый, однозначный именительный, при непереходном глаголе; неодушевлённое
-- после переходного глагола с совпадающими именительным и винительным — предмет (нарисовал дом).
DELETE FROM rita_ling_s_role_rule WHERE prio IN (20, 21);
INSERT INTO rita_ling_s_role_rule (prio, need, role, note) VALUES
 (17, 'C_nom&!P&AGR&!PASS&BEFORE', 'agent', 'согласованный именительный перед глаголом — деятель'),
 (18, 'C_nom&!P&AGR&!PASS&ANIM', 'agent', 'согласованный одушевлённый именительный — деятель (кота поймала мышь)'),
 (19, 'C_nom&!P&AGR&!PASS&!C_acc', 'agent', 'однозначный именительный — деятель'),
 (20, 'C_nom&!P&AGR&!PASS&!V_TRANS', 'agent', 'при непереходном глаголе — деятель (прозвенел звонок)'),
 (21, 'C_nom&!P&!PASS&NOVERB&!C_acc', 'agent', 'нет личного глагола (инфинитив): однозначный именительный — деятель');

-- Одушевлённость из картины мира: понятие слова (rita_concept.head) одушевлено, если цепочка is_a (до 6 шагов) доходит до
-- одного из корней; найдено понятие, а корня нет — неодушевлено (дом, лес); понятия нет — неизвестно.
CREATE TABLE IF NOT EXISTS rita_ling_s_animroot (concept VARCHAR(40) PRIMARY KEY);
REPLACE INTO rita_ling_s_animroot (concept) VALUES ('obj:human'), ('obj:animal'), ('obj:person'), ('obj:people'), ('obj:bird'), ('obj:fish'),
 ('obj:insect'), ('obj:mammal'), ('obj:vertebrate'), ('obj:reptile'), ('obj:amphibian'), ('obj:creature'), ('obj:man'), ('obj:woman'), ('obj:child');
-- Противопоставление и уступка симметричны по смыслу: связь идёт по тексту слева направо (иначе шкала времени переворачивает порядок).
UPDATE rita_ling_s_link SET src = 'left' WHERE rel IN ('CONTRAST');

-- ===== Причины и цели (D-645m) =====
-- Классы глаголов для причинности: EMOTION — чувство (заплакал, рассердился), CHANGE — изменение состояния предмета
-- (упал, разбился, поднялся), DRESS — защита от погоды (надел, укрылся).
REPLACE INTO rita_ling_s_vclass (lemma, vclass) VALUES
 ('заплакать', 'EMOTION'), ('плакать', 'EMOTION'), ('зарыдать', 'EMOTION'), ('рассердиться', 'EMOTION'), ('сердиться', 'EMOTION'),
 ('разозлиться', 'EMOTION'), ('обрадоваться', 'EMOTION'), ('радоваться', 'EMOTION'), ('испугаться', 'EMOTION'), ('удивиться', 'EMOTION'),
 ('загрустить', 'EMOTION'), ('рассмеяться', 'EMOTION'), ('засмеяться', 'EMOTION'), ('обидеться', 'EMOTION'), ('огорчиться', 'EMOTION'),
 ('расстроиться', 'EMOTION'), ('опечалиться', 'EMOTION'), ('закричать', 'EMOTION'), ('задрожать', 'EMOTION'),
 ('упасть', 'CHANGE'), ('разбиться', 'CHANGE'), ('сломаться', 'CHANGE'), ('подняться', 'CHANGE'), ('загореться', 'CHANGE'),
 ('погаснуть', 'CHANGE'), ('растаять', 'CHANGE'), ('утонуть', 'CHANGE'), ('промокнуть', 'CHANGE'), ('замёрзнуть', 'CHANGE'),
 ('открыться', 'CHANGE'), ('порваться', 'CHANGE'), ('выпасть', 'CHANGE'), ('вылететь', 'CHANGE'), ('рухнуть', 'CHANGE'),
 ('надеть', 'DRESS'), ('одеться', 'DRESS'), ('укрыться', 'DRESS'), ('закутаться', 'DRESS'), ('спрятаться', 'MOTION'),
 ('залезть', 'MOTION'), ('схватить', 'GET'), ('достать', 'GET'), ('поднять', 'GET'), ('удаться', 'MODAL'), ('получиться', 'MODAL');
REPLACE INTO rita_ling_s_aspect (lemma, aspect) VALUES ('упасть', 'perf'), ('схватить', 'perf'), ('достать', 'perf'), ('надеть', 'perf'),
 ('каркнуть', 'perf'), ('разбранить', 'perf'), ('удаться', 'perf');

-- Явления природы (неодушевлённый деятель-причина): цепочка is_a до корня.
CREATE TABLE IF NOT EXISTS rita_ling_s_natroot (concept VARCHAR(40) PRIMARY KEY);
REPLACE INTO rita_ling_s_natroot (concept) VALUES ('obj:natural_phenomenon'), ('obj:atmospheric_precipitation'), ('obj:weather');

-- Неявная причина между соседними событиями без союза (from — раньше, to — позже): первая истинная формула над флагами
-- пары: FV_<класс>, TV_<класс> — классы глаголов, PF, PT — совершенный вид, SAMEAG — тот же деятель, AFFECT — затронутый
-- действием (предмет, адресат) становится деятелем следующего, FANIM — деятель первого одушевлён, FNAT — деятель первого —
-- явление природы, FNEG, TNEG — отрицание, TFACT — второе — факт.
CREATE TABLE IF NOT EXISTS rita_ling_s_icause (prio INTEGER PRIMARY KEY, need TEXT NOT NULL, note TEXT NOT NULL);
DELETE FROM rita_ling_s_icause;
INSERT INTO rita_ling_s_icause (prio, need, note) VALUES
 (1, 'TV_EMOTION&PF&AFFECT&TFACT', 'действие над персонажем вызывает его чувство (разбранила старика — старик заплакал)'),
 (2, 'TV_EMOTION&PF&SAMEAG&!FV_EMOTION&TFACT', 'то, что случилось с персонажем, вызывает его чувство (упал и заплакал)'),
 (3, 'FV_PERCEIVE&SAMEAG&TV_MOTION&TFACT|FV_PERCEIVE&SAMEAG&TV_EMOTION&TFACT', 'увидел — реакция: убежал, испугался'),
 (4, 'FNAT&TV_MOTION&TFACT|FNAT&TV_DRESS&TFACT|FNAT&TV_EMOTION&TFACT', 'явление природы — реакция людей (пошёл дождь — побежали домой)'),
 (5, 'TV_CHANGE&PF&FANIM&!SAMEAG&TFACT', 'действие персонажа — изменение состояния предмета (каркнула — сыр упал)'),
 (6, 'FV_GIVE&AFFECT&TV_EMOTION&TFACT', 'получил подарок — обрадовался');

-- Препятствие цели (W — желание, F — факт после него): GA — деятель цели участвует в F, GP_AG — предмет цели — деятель F,
-- GA_SRC — деятель цели — источник в F (уплыла от медведя), FNEG — F отрицательный, FMOTION — F движение.
CREATE TABLE IF NOT EXISTS rita_ling_s_obstacle (prio INTEGER PRIMARY KEY, need TEXT NOT NULL, note TEXT NOT NULL);
DELETE FROM rita_ling_s_obstacle;
INSERT INTO rita_ling_s_obstacle (prio, need, note) VALUES
 (1, 'FNEG&GA', 'отказ тому, кто хочет (козлята не открыли волку дверь)'),
 (2, 'GP_AG&FMOTION&GA_SRC', 'предмет цели ушёл от того, кто хочет (рыба уплыла от медведя)'),
 (3, 'GP_AG&FMOTION&!GA', 'предмет цели ушёл');

-- Достижение цели другим глаголом: цель → факт с переносом ролей факта в роли цели (лиса схватила сыр — получила сыр).
CREATE TABLE IF NOT EXISTS rita_ling_s_achieve (goal VARCHAR(40) NOT NULL, fact VARCHAR(40) NOT NULL, remap TEXT NOT NULL, PRIMARY KEY (goal, fact));
REPLACE INTO rita_ling_s_achieve (goal, fact, remap) VALUES
 ('дать', 'схватить', 'agent>recipient'), ('дать', 'взять', 'agent>recipient'), ('дать', 'поймать', 'agent>recipient'),
 ('дать', 'найти', 'agent>recipient'), ('дать', 'достать', 'agent>recipient'), ('дать', 'поднять', 'agent>recipient'),
 ('пить', 'напиться', ''), ('пить', 'выпить', ''), ('есть', 'съесть', ''), ('есть', 'наесться', ''),
 ('достать', 'взять', ''), ('поймать', 'схватить', ''), ('съесть', 'проглотить', '');

-- Вопросы о целях: success — «удалось ли X сделать Y» (дательный — деятель); want — «чего хотел X».
CREATE TABLE IF NOT EXISTS rita_ling_s_gq (marker VARCHAR(30) PRIMARY KEY, kind VARCHAR(8) NOT NULL);
REPLACE INTO rita_ling_s_gq (marker, kind) VALUES ('удалось ли', 'success'), ('получилось ли', 'success'), ('смог ли', 'success'),
 ('смогла ли', 'success'), ('смогли ли', 'success'), ('сумел ли', 'success'), ('сумела ли', 'success'), ('чего хотел', 'want'),
 ('чего хотела', 'want'), ('чего хотели', 'want'), ('что хотел', 'want'), ('что хотела', 'want'), ('чего хочет', 'want');
REPLACE INTO rita_asm_op (mnem, code, operands, meaning, example) VALUES
 ('GOL', 234, -1, 'цель персонажа и её исход: achieved, failed, open; by — факт достижения, obstacle — препятствие, steps — шаги к цели', 'GOL p1, e2, failed, obstacle=p2');
-- Чужое совершённое действие вызывает чувство свидетеля (мальчик разбил окно — отец рассердился): общая реакция в причинной сети рассказа.
REPLACE INTO rita_ling_s_icause (prio, need, note) VALUES (7, 'TV_EMOTION&PF&FANIM&!SAMEAG&!FV_EMOTION&TFACT', 'совершённое действие одного персонажа — чувство другого (реакция свидетеля)');
-- Шаг к цели: факт того же деятеля после желания и до исхода (стала хвалить ворону — чтобы получить сыр). Флаги: SAMEAG, AFTERW, BEFOREOUT, FACT, NEG, OUT (сам факт достижения или препятствия).
CREATE TABLE IF NOT EXISTS rita_ling_s_step (prio INTEGER PRIMARY KEY, need TEXT NOT NULL, note TEXT NOT NULL);
DELETE FROM rita_ling_s_step;
INSERT INTO rita_ling_s_step (prio, need, note) VALUES (1, 'SAMEAG&AFTERW&BEFOREOUT&FACT&!NEG&!OUT', 'действие того, кто хочет, между желанием и исходом — шаг к цели');

-- Часть речи многозначной формы (козлят — не «козлить»): флаги HASVERB (в части уже есть глагол), NOUNALT (у формы есть
-- чтение существительного), INF (чтение глагола — инфинитив). Первая истинная формула — читать как существительное.
CREATE TABLE IF NOT EXISTS rita_ling_s_posfix (prio INTEGER PRIMARY KEY, need TEXT NOT NULL, note TEXT NOT NULL);
DELETE FROM rita_ling_s_posfix;
INSERT INTO rita_ling_s_posfix (prio, need, note) VALUES (1, 'HASVERB&NOUNALT&!INF', 'второй личный глагол без союза при чтении существительного — существительное (хотел съесть козлят)');

-- Желание предмета без инфинитива (Захотелось лисице мяса; лиса хотела сыру): цель «получить предмет» — общая пропозиция
-- «дать» (тот, кто хочет, — получатель), модальность wish, хозяин — деятель или дательный.
REPLACE INTO rita_ling_s_vclass (lemma, vclass) VALUES ('захотеться', 'DESIRE'), ('хотеться', 'DESIRE'), ('хотеть', 'DESIRE'), ('захотеть', 'DESIRE'),
 ('желать', 'DESIRE'), ('подхватить', 'GET'), ('стащить', 'GET'), ('украсть', 'GET');
REPLACE INTO rita_ling_s_conv (lemma, prio, need, pred, remap) VALUES
 ('захотеться', 1, '', 'дать', ''), ('хотеться', 1, '', 'дать', ''),
 ('хотеть', 1, '', 'дать', 'agent>recipient'), ('захотеть', 1, '', 'дать', 'agent>recipient'), ('желать', 1, '', 'дать', 'agent>recipient');
REPLACE INTO rita_ling_s_achieve (goal, fact, remap) VALUES ('дать', 'подхватить', 'agent>recipient'), ('дать', 'стащить', 'agent>recipient'),
 ('дать', 'украсть', 'agent>recipient'), ('дать', 'добыть', 'agent>recipient');
REPLACE INTO rita_ling_s_aspect (lemma, aspect) VALUES ('захотеться', 'perf'), ('подхватить', 'perf'), ('добыть', 'perf');

-- ===== Мнения и обман (D-646m) =====
-- Уход и пребывание: несовместимые состояния одного деятеля (ушёл — сидит в кустах).
REPLACE INTO rita_ling_s_vclass (lemma, vclass) VALUES
 ('уйти', 'AWAY'), ('убежать', 'AWAY'), ('уехать', 'AWAY'), ('улететь', 'AWAY'), ('уплыть', 'AWAY'), ('исчезнуть', 'AWAY'),
 ('пропасть', 'AWAY'), ('удрать', 'AWAY'), ('ускакать', 'AWAY'), ('спать', 'STATIC'), ('прятаться', 'STATIC'), ('держать', 'STATIC'),
 ('обмануть', 'DECEIVE'), ('обманывать', 'DECEIVE'), ('перехитрить', 'DECEIVE'), ('провести', 'DECEIVE'),
 ('поверить', 'TRUST'), ('верить', 'TRUST'), ('закричать', 'SAY'), ('крикнуть', 'SAY'), ('запеть', 'EMOTION');
REPLACE INTO rita_ling_s_aspect (lemma, aspect) VALUES ('запеть', 'perf'), ('обмануть', 'perf'), ('поверить', 'perf'), ('ошибиться', 'perf');

-- Противоречие мнения или слов (p) факту повествователя (q, позже p): SAMEPRED, OPPNEG (знак разный), SAMEROLES (общие роли —
-- те же сущности), SAMEAG, PAWAY, PSTATIC, QAWAY, QSTATIC (классы глаголов). CONFIRM — то же сказуемое, те же роли, тот же знак.
CREATE TABLE IF NOT EXISTS rita_ling_s_contra (prio INTEGER PRIMARY KEY, need TEXT NOT NULL, verdict VARCHAR(8) NOT NULL, note TEXT NOT NULL);
DELETE FROM rita_ling_s_contra;
INSERT INTO rita_ling_s_contra (prio, need, verdict, note) VALUES
 (1, 'SAMEPRED&OPPNEG&SAMEROLES', 'false', 'то же действие с другим знаком (сделал — не сделал)'),
 (2, 'PAWAY&QSTATIC&SAMEAG', 'false', 'думал, что ушёл, — а он сидит (пребывание противоречит уходу)'),
 (3, 'PSTATIC&QAWAY&SAMEAG', 'false', 'думал, что спит, — а он убежал'),
 (4, 'SAMEPRED&!OPPNEG&SAMEROLES', 'true', 'то же действие, те же участники, тот же знак — подтверждено');

-- Обман-манипуляция: слова персонажа — шаг к его цели, адресат после слов действует, и это ведёт к цели говорящего.
-- Флаги: SPEECHSTEP (шаг цели — речь, у неё есть адресат), BACT (адресат действует после речи), CHAIN (цепочка причин от его
-- действия к достижению цели), LOSS (предмет цели раньше был у адресата), ACHIEVED (цель достигнута).
CREATE TABLE IF NOT EXISTS rita_ling_s_deceive (prio INTEGER PRIMARY KEY, need TEXT NOT NULL, note TEXT NOT NULL);
DELETE FROM rita_ling_s_deceive;
INSERT INTO rita_ling_s_deceive (prio, need, note) VALUES
 (1, 'SPEECHSTEP&BACT&CHAIN&ACHIEVED', 'словами заставил адресата сделать то, что привело к цели говорящего'),
 (2, 'SPEECHSTEP&BACT&LOSS&ACHIEVED', 'словами отвлёк адресата и отнял у него предмет цели');

-- Выведенные пропозиции (смысл, которого нет словами в тексте): обман, ошибка.
REPLACE INTO rita_ling_s_say (key, text) VALUES ('p_deceive', 'обмануть'), ('p_mistake', 'ошибаться'), ('p_trust', 'поверить');
-- Вопросы: truth — «правда ли, что P»; think — «что думал X».
REPLACE INTO rita_ling_s_gq (marker, kind) VALUES ('правда ли, что', 'truth'), ('правда ли что', 'truth'), ('верно ли, что', 'truth'),
 ('что думал', 'think'), ('что думала', 'think'), ('что думали', 'think'), ('о чём думал', 'think'), ('о чём думала', 'think');
-- Ошибаться — глагол состояния; ошибся — то же сказуемое.
REPLACE INTO rita_ling_s_conv (lemma, prio, need, pred, remap) VALUES ('ошибиться', 1, '', 'ошибаться', '');
REPLACE INTO rita_asm_op (mnem, code, operands, meaning, example) VALUES
 ('MND', 235, -1, 'мнение и его истинность, ложь, обман: false_belief, true_belief, lie, deceive — кто, о чём, чем опровергнуто', 'MND e1, false_belief, p2, p3');
-- Слова персонажа, обращённые к адресату, вызывают его действие (сказала вороне — ворона каркнула).
REPLACE INTO rita_ling_s_icause (prio, need, note) VALUES (8, 'FV_SAY&AFFECT&TFACT', 'слова, обращённые к адресату, — его действие');

-- Повелительное наклонение, которого не знает разбор слова (спой — не существительное): в части без глагола форма на -й, -и, -ь
-- (с -те — множественное) читается глаголом, если по замене окончания находится глагол словаря (спой → спеть, открой → открыть).
CREATE TABLE IF NOT EXISTS rita_ling_s_imper (suffix VARCHAR(6) NOT NULL, repl VARCHAR(6) NOT NULL, prio INTEGER NOT NULL, PRIMARY KEY (suffix, repl));
REPLACE INTO rita_ling_s_imper (suffix, repl, prio) VALUES
 ('ай', 'ать', 1), ('яй', 'ять', 1), ('ей', 'еть', 1), ('ой', 'еть', 2), ('ой', 'ыть', 3), ('уй', 'овать', 2), ('юй', 'евать', 2),
 ('и', 'ить', 4), ('и', 'еть', 5), ('и', 'ти', 6), ('и', 'ать', 7), ('ь', 'ить', 4), ('ь', 'ать', 5);

-- ===== Мораль и переносный смысл (D-647m) =====
-- Классы глаголов сюжета: IDLE — праздность, WORK — труд, NEED — нужда, LOSE — потеря, HAVE — владение предметом.
REPLACE INTO rita_ling_s_vclass (lemma, vclass) VALUES
 ('петь', 'IDLE'), ('играть', 'IDLE'), ('плясать', 'IDLE'), ('танцевать', 'IDLE'), ('гулять', 'IDLE'), ('отдыхать', 'IDLE'),
 ('бездельничать', 'IDLE'), ('лениться', 'IDLE'), ('веселиться', 'IDLE'), ('прыгать', 'IDLE'),
 ('работать', 'WORK'), ('трудиться', 'WORK'), ('собирать', 'WORK'), ('запасать', 'WORK'), ('носить', 'WORK'), ('строить', 'WORK'),
 ('копать', 'WORK'), ('пахать', 'WORK'), ('сеять', 'WORK'), ('таскать', 'WORK'),
 ('голодать', 'NEED'), ('мёрзнуть', 'NEED'), ('замёрзнуть', 'NEED'), ('попросить', 'NEED'), ('просить', 'NEED'), ('нуждаться', 'NEED'),
 ('потерять', 'LOSE'), ('лишиться', 'LOSE'), ('остаться', 'LOSE'), ('пропасть', 'LOSE'),
 ('нести', 'HAVE'), ('держать', 'HAVE'), ('иметь', 'HAVE'), ('найти', 'HAVE'), ('добыть', 'HAVE'), ('получить', 'HAVE');
-- Оценочные слова похвалы (лесть — похвала адресату в речи обманщика).
CREATE TABLE IF NOT EXISTS rita_ling_s_praise (lemma VARCHAR(20) PRIMARY KEY);
REPLACE INTO rita_ling_s_praise (lemma) VALUES ('прекрасный'), ('красивый'), ('красота'), ('чудесный'), ('умный'), ('мудрый'), ('сильный'),
 ('добрый'), ('славный'), ('лучший'), ('хороший'), ('милый'), ('дивный'), ('великолепный'), ('замечательный'), ('прелестный'),
 ('царь'), ('царица'), ('красавец'), ('красавица'), ('голубушка'), ('светик'), ('умница');
-- Схемы сюжета → мораль. Признаки сюжета: DECEIVE (обман-манипуляция), FLATTERY (в словах обманщика — похвала адресату),
-- MULTIWISH (у персонажа несколько желаний подряд), ENDLOSS (он же в конце теряет), HAVE (владел предметом), WANTSAME (захотел
-- такой же или ещё), OBJLOST (предмет пропал), IDLE (праздность), WORK (труд другого), NEED (праздный потом в нужде),
-- WORKWIN (цель достигнута несколькими шагами). roles — образы персонажей по ролям схемы.
CREATE TABLE IF NOT EXISTS rita_ling_s_moral (prio INTEGER PRIMARY KEY, need TEXT NOT NULL, moral TEXT NOT NULL, keys TEXT NOT NULL, proverb TEXT NOT NULL, roles TEXT NOT NULL);
DELETE FROM rita_ling_s_moral;
INSERT INTO rita_ling_s_moral (prio, need, moral, keys, proverb, roles) VALUES
 (1, 'DECEIVE&FLATTERY', 'Не верь лести: льстец хвалит, чтобы получить своё, а доверчивый теряет.', 'лесть,льстец,доверчивость,обман', 'Мягко стелет, да жёстко спать',
  'deceiver=хитрец, льстец;victim=доверчивый и тщеславный простак'),
 (2, 'DECEIVE', 'Не верь словам того, кому выгодно тебя обмануть.', 'обман,доверчивость', 'Доверяй, но проверяй', 'deceiver=хитрец, обманщик;victim=доверчивый простак'),
 (3, 'MULTIWISH&ENDLOSS|HAVE&WANTSAME&OBJLOST', 'Жадность губит: кто хочет всё больше, теряет и то, что имел.', 'жадность,жадный', 'Много захочешь — последнее потеряешь', 'greedy=жадный человек'),
 (4, 'IDLE&WORK&NEED', 'Кто не трудится вовремя, останется ни с чем: к трудным временам готовятся заранее.', 'труд,лень,трудиться', 'Готовь сани летом, а телегу зимой',
  'idle=беспечный, ленивый человек;worker=трудолюбивый, запасливый человек'),
 (5, 'WORKWIN', 'Терпение и смекалка помогают добиться своего.', 'терпение,труд,смекалка', 'Терпение и труд всё перетрут', 'achiever=терпеливый и смекалистый человек');
-- Образы зверей басни, когда сюжет роли не дал (традиция басни).
CREATE TABLE IF NOT EXISTS rita_ling_s_allegory (lemma VARCHAR(20) PRIMARY KEY, image TEXT NOT NULL);
REPLACE INTO rita_ling_s_allegory (lemma, image) VALUES ('лиса', 'хитрец'), ('лисица', 'хитрец'), ('волк', 'жадный и злой сильный'),
 ('заяц', 'трус'), ('осёл', 'глупец'), ('муравей', 'трудолюбивый человек'), ('стрекоза', 'беспечный человек'), ('медведь', 'грубая сила'),
 ('лев', 'властитель'), ('ягнёнок', 'беззащитный'), ('петух', 'хвастун'), ('ворона', 'простак'), ('ворон', 'простак'), ('пчела', 'труженик'),
 ('свинья', 'невежда'), ('слон', 'важная особа'), ('мартышка', 'невежда'), ('кот', 'хитрец и плут');
-- Вопросы: moral — мораль, proverb — пословица, image — кого изображает персонаж, fig — что значит выражение.
REPLACE INTO rita_ling_s_gq (marker, kind) VALUES ('в чём мораль', 'moral'), ('в чем мораль', 'moral'), ('какова мораль', 'moral'),
 ('чему учит', 'moral'), ('мораль басни', 'moral'), ('мораль сказки', 'moral'), ('какая пословица', 'proverb'), ('какую пословицу', 'proverb'),
 ('кого изображает', 'image'), ('кого олицетворяет', 'image'), ('кого представляет', 'image'), ('кто такая', 'image'), ('кто такой', 'image'),
 ('что значит', 'fig'), ('что означает', 'fig'), ('что значат', 'fig');
REPLACE INTO rita_asm_op (mnem, code, operands, meaning, example) VALUES
 ('MRL', 236, -1, 'мораль текста по схеме сюжета: схема, мораль, пословица; роли-образы персонажей', 'MRL 1, лесть, «Мягко стелет, да жёстко спать», e3=хитрец'),
 ('FIG', 237, -1, 'переносный смысл выражения в пропозиции: выражение → значение (фразеологизм, пословица, образ)', 'FIG p1, бить баклуши, бездельничать');
-- Группа после инфинитива — его предмет, а не подлежащее (захотела отнять кость); переходные на -нять.
DELETE FROM rita_ling_s_role_rule WHERE prio IN (20);
INSERT INTO rita_ling_s_role_rule (prio, need, role, note) VALUES (20, 'C_nom&!P&AGR&!PASS&!V_TRANS&!AFTERINF', 'agent', 'при непереходном глаголе — деятель (прозвенел звонок), но не группа после инфинитива');
REPLACE INTO rita_ling_s_trans (lemma) VALUES ('отнять'), ('снять'), ('поднять'), ('обнять'), ('занять'), ('принять'), ('понять'), ('нанять');
-- Обман, причинивший вред: после действия адресата обманщик действует над ним самим (лиса схватила петуха) — VHARM.
REPLACE INTO rita_ling_s_deceive (prio, need, note) VALUES (3, 'SPEECHSTEP&BACT&VHARM', 'словами заставил адресата сделать то, после чего схватил или погубил его самого');
-- Запятая перед местоимением не делает его однородным членом (Петух, какие у тебя перья — обращение и вопрос).
UPDATE rita_ling_s_coord SET need = 'COMMA&SAMECASE&!P1&!P2&!PRON2' WHERE prio = 3;
UPDATE rita_ling_s_coord SET need = 'COMMA&SAMECASE&P1&P2&!PRON2' WHERE prio = 4;

-- ===== Правила по провалам второго скрытого набора (настоящие тексты, D-648m) =====
-- Письмо — тоже речь (пишет мать: «…я…» — «я» — мать); безличное «хочется + инфинитив» — желание.
REPLACE INTO rita_ling_s_vclass (lemma, vclass) VALUES ('писать', 'SAY'), ('написать', 'SAY'), ('хотеться', 'WANT'), ('захотеться', 'WANT'),
 ('упустить', 'RELEASE'), ('выпустить', 'RELEASE'), ('уронить', 'RELEASE'), ('обронить', 'RELEASE'), ('отпустить', 'RELEASE'),
 ('упустить', 'MOTION'), ('уронить', 'MOTION'), ('выпустить', 'MOTION');
REPLACE INTO rita_ling_s_aspect (lemma, aspect) VALUES ('упустить', 'perf'), ('уронить', 'perf'), ('крякнуть', 'perf'), ('проснуться', 'perf');
-- Союз с запятой после него (чтобы, усевшись…, закусить).
REPLACE INTO rita_ling_s_link (marker, at, rel, src, split) VALUES (', чтобы, ', 'mid', 'PURPOSE', 'right', ''), (', потому что, ', 'mid', 'CAUSE', 'right', ''),
 (', если, ', 'mid', 'COND', 'right', ''), (', когда, ', 'mid', 'TIME', 'right', '');
-- Уточнение связи по левой части: «так …, что» — следствие, а не содержание мысли (догнала так грозно, что Вазуза испугалась).
CREATE TABLE IF NOT EXISTS rita_ling_s_linkfix (rel VARCHAR(12) NOT NULL, leftpat VARCHAR(80) NOT NULL, newrel VARCHAR(12) NOT NULL, newsrc VARCHAR(6) NOT NULL, PRIMARY KEY (rel, leftpat));
REPLACE INTO rita_ling_s_linkfix (rel, leftpat, newrel, newsrc) VALUES ('CONTENT', '(^| )(так|настолько|такой|такая|такое|такие|столь)( |$)', 'CAUSE', 'left');
-- Деепричастие — отдельное событие того же деятеля: совершенного вида — раньше главного (проснувшись, пошла), несовершенного — одновременно.
REPLACE INTO rita_ling_s_torder (prio, need, ord, note) VALUES (4, 'R_T_GER&PF', 'lt', 'деепричастие совершенного вида — раньше главного'), (9, 'R_T_GER', 'sim', 'деепричастие несовершенного вида — одновременно');
-- Глаголы имени: «звали его Жилин» — имя становится другим именем сущности-предмета.
CREATE TABLE IF NOT EXISTS rita_ling_s_naming (lemma VARCHAR(16) PRIMARY KEY);
REPLACE INTO rita_ling_s_naming (lemma) VALUES ('звать'), ('называть'), ('прозвать'), ('назвать'), ('величать'), ('кликать');
-- Фамилии и имена, которых нет в словаре (Жилин, Костылин): окончание падежа → основа и падеж (с заглавной буквы, вне словаря).
CREATE TABLE IF NOT EXISTS rita_ling_s_namecase (suffix VARCHAR(6) NOT NULL, base VARCHAR(6) NOT NULL, cases VARCHAR(20) NOT NULL, gender VARCHAR(2) NOT NULL, PRIMARY KEY (suffix, base));
REPLACE INTO rita_ling_s_namecase (suffix, base, cases, gender) VALUES
 ('ин', 'ин', 'nom', 'm'), ('ина', 'ин', 'gen,acc', 'm'), ('ину', 'ин', 'dat', 'm'), ('иным', 'ин', 'ins', 'm'), ('ине', 'ин', 'prep', 'm'),
 ('ов', 'ов', 'nom', 'm'), ('ова', 'ов', 'gen,acc', 'm'), ('ову', 'ов', 'dat', 'm'), ('овым', 'ов', 'ins', 'm'), ('ове', 'ов', 'prep', 'm'),
 ('ев', 'ев', 'nom', 'm'), ('ева', 'ев', 'gen,acc', 'm'), ('еву', 'ев', 'dat', 'm'), ('евым', 'ев', 'ins', 'm'), ('еве', 'ев', 'prep', 'm'),
 ('', '', 'nom', '');
-- Обман без цели в тексте: говорящий был во власти адресата, тот после слов действует и отпускает его (рак уговорил ворону — она упустила рака).
REPLACE INTO rita_ling_s_deceive (prio, need, note) VALUES (4, 'SPEECHTO&BACT&RELEASE', 'словами заставил того, в чьей власти был, отпустить себя');
-- Звуки речи птиц и зверей — тоже речь (— Эге! — крякнула ворона); переходные глаголы отдачи и отпускания.
REPLACE INTO rita_ling_s_vclass (lemma, vclass) VALUES ('крякнуть', 'SAY'), ('каркнуть', 'SAY'), ('промолвить', 'SAY'), ('воскликнуть', 'SAY'),
 ('молвить', 'SAY'), ('проговорить', 'SAY'), ('пропищать', 'SAY'), ('прорычать', 'SAY');
REPLACE INTO rita_ling_s_trans (lemma) VALUES ('упустить'), ('выпустить'), ('уронить'), ('отпустить'), ('поставить'), ('приискать'), ('выправить'), ('принести');
-- Точка с запятой — граница частей.
REPLACE INTO rita_ling_s_link (marker, at, rel, src, split) VALUES ('; ', 'mid', 'SEQ', 'left', '');
-- Приложение из двух одушевлённых нарицательных рядом без запятой и союза (старуха мать, царь-батюшка).
REPLACE INTO rita_ling_s_appos (prio, need, note) VALUES (3, 'ADJ&SAMECASE&!P2&ANIM1&ANIM2&!NAME1&!NAME2&!PRON1&!PRON2&!COMMA2&!CONJ2', 'два одушевлённых нарицательных рядом: старуха мать');
-- Флаги ролей — по каждому чтению отдельно; однозначность именительного — признак группы ACCALT (нет чтения в винительном).
UPDATE rita_ling_s_role_rule SET need = 'C_nom&!P&AGR&!PASS&!ACCALT' WHERE prio = 19;
UPDATE rita_ling_s_role_rule SET need = 'C_nom&!P&!PASS&NOVERB&!ACCALT' WHERE prio = 21;
-- «в + винительный, у группы нет чтения в предложном» — признак группы PREPALT (ночевал в поле — где, а не куда).
UPDATE rita_ling_s_role_rule SET need = 'P_к|P_до|P_в&C_acc&V_MOTION|P_на&C_acc&V_MOTION|P_за&C_acc&V_MOTION|P_под&C_acc&V_MOTION|P_в&C_acc&!PREPALT|P_на&C_acc&!PREPALT' WHERE prio = 51;
-- Притяжательные местоимения — определения группы, а не отдельные группы (своим солдатам).
CREATE TABLE IF NOT EXISTS rita_ling_s_possessive (lemma VARCHAR(10) PRIMARY KEY);
REPLACE INTO rita_ling_s_possessive (lemma) VALUES ('свой'), ('мой'), ('твой'), ('наш'), ('ваш'), ('чей'), ('ихний');

-- ===== Диалог, следования глаголов, длительность (D-649m) =====
-- Следование глаголов (лексический вывод): факт с глаголом fact отвечает на вопрос с глаголом ask (писал ему ⇒ прислал письмо).
CREATE TABLE IF NOT EXISTS rita_ling_s_entail (ask VARCHAR(40) NOT NULL, fact VARCHAR(40) NOT NULL, PRIMARY KEY (ask, fact));
REPLACE INTO rita_ling_s_entail (ask, fact) VALUES
 ('прислать', 'писать'), ('прислать', 'написать'), ('прислать', 'послать'), ('прислать', 'отправить'), ('послать', 'отправить'),
 ('сказать', 'говорить'), ('сказать', 'крикнуть'), ('сказать', 'закричать'), ('сказать', 'ответить'), ('говорить', 'сказать'),
 ('спросить', 'говорить'), ('уйти', 'убежать'), ('уйти', 'уехать'), ('уйти', 'улететь'), ('уйти', 'уплыть'), ('прийти', 'приехать'),
 ('прийти', 'прибежать'), ('прийти', 'прилететь'), ('съесть', 'поесть'), ('съесть', 'проглотить'), ('взять', 'схватить'),
 ('взять', 'подхватить'), ('найти', 'отыскать'), ('увидеть', 'заметить'), ('увидеть', 'смотреть'), ('дать', 'подарить'),
 ('дать', 'вручить'), ('убить', 'застрелить'), ('бояться', 'испугаться'), ('плакать', 'заплакать');
-- Длительность и повторяемость события (по тексту пропозиции): kind dur — как долго, freq — как часто.
CREATE TABLE IF NOT EXISTS rita_ling_s_tdur (pat VARCHAR(80) PRIMARY KEY, kind VARCHAR(4) NOT NULL);
REPLACE INTO rita_ling_s_tdur (pat, kind) VALUES
 ('(весь|целый|целую|всю|всё|все) (день|ночь|лето|зиму|год|утро|вечер|неделю|месяц|жизнь|время|дорогу)', 'dur'),
 ('(долго|недолго|долгое время|много лет|много дней|до утра|до вечера|до ночи|с утра до вечера|день и ночь)', 'dur'),
 ('(каждый|каждую|каждое) (день|ночь|утро|вечер|год|раз|неделю|лето|зиму)', 'freq'),
 ('(часто|всегда|иногда|редко|никогда|постоянно|то и дело|опять|снова|дважды|трижды|не раз)', 'freq'),
 ('(два|три|четыре|пять|несколько|много) раз', 'freq');
REPLACE INTO rita_ling_s_gq (marker, kind) VALUES ('как долго', 'dur'), ('сколько времени', 'dur'), ('долго ли', 'dur'),
 ('как часто', 'freq'), ('сколько раз', 'freq'), ('часто ли', 'freq');
-- Похвала в диалектных и украинских формах сказок (лемм у разбора нет — форма как есть).
REPLACE INTO rita_ling_s_praise (lemma) VALUES ('славні'), ('добрі'), ('гарні'), ('гарний'), ('розумний'), ('розумнішого'), ('розумніший'),
 ('красна'), ('красный'), ('пригожий'), ('пригожая'), ('ладный'), ('баской'), ('баская');
-- Сценарии (Шенк и Абельсон): шаги по порядку; названы в тексте два шага одного сценария через промежуток — пропущенные
-- шаги между ними подразумеваются (выведенные события IMPL, деятель — ближайшего названного шага).
CREATE TABLE IF NOT EXISTS rita_ling_s_script (script VARCHAR(20) NOT NULL, ord INTEGER NOT NULL, pred VARCHAR(40) NOT NULL, PRIMARY KEY (script, ord, pred));
REPLACE INTO rita_ling_s_script (script, ord, pred) VALUES
 ('обед', 1, 'готовить'), ('обед', 1, 'приготовить'), ('обед', 1, 'сварить'), ('обед', 2, 'накрыть'), ('обед', 3, 'сесть'), ('обед', 4, 'есть'),
 ('обед', 4, 'поесть'), ('обед', 4, 'обедать'), ('обед', 5, 'убрать'), ('обед', 5, 'помыть'),
 ('дорога', 1, 'собраться'), ('дорога', 2, 'выйти'), ('дорога', 2, 'выехать'), ('дорога', 3, 'идти'), ('дорога', 3, 'ехать'), ('дорога', 4, 'прийти'), ('дорога', 4, 'приехать'),
 ('охота', 1, 'выследить'), ('охота', 1, 'увидеть'), ('охота', 2, 'догнать'), ('охота', 2, 'подкрасться'), ('охота', 3, 'поймать'), ('охота', 3, 'схватить'), ('охота', 4, 'съесть'),
 ('урожай', 1, 'вспахать'), ('урожай', 2, 'посеять'), ('урожай', 2, 'посадить'), ('урожай', 3, 'вырасти'), ('урожай', 4, 'собрать'), ('урожай', 4, 'вытянуть'),
 ('сон', 1, 'лечь'), ('сон', 2, 'заснуть'), ('сон', 2, 'уснуть'), ('сон', 3, 'спать'), ('сон', 4, 'проснуться'), ('сон', 5, 'встать'),
 ('покупка', 1, 'прийти'), ('покупка', 2, 'выбрать'), ('покупка', 3, 'заплатить'), ('покупка', 4, 'купить'), ('покупка', 5, 'унести'),
 ('письмо', 1, 'написать'), ('письмо', 1, 'писать'), ('письмо', 2, 'отправить'), ('письмо', 2, 'послать'), ('письмо', 3, 'прийти'), ('письмо', 4, 'получить'), ('письмо', 5, 'прочитать');
-- Подразумеваемое событие сценария — имя шага (первый глагол шага) для пропозиции.
CREATE TABLE IF NOT EXISTS rita_ling_s_script_step (script VARCHAR(20) NOT NULL, ord INTEGER NOT NULL, pred VARCHAR(40) NOT NULL, PRIMARY KEY (script, ord));
REPLACE INTO rita_ling_s_script_step (script, ord, pred) VALUES ('обед', 1, 'приготовить'), ('обед', 2, 'накрыть'), ('обед', 3, 'сесть'), ('обед', 4, 'поесть'),
 ('обед', 5, 'убрать'), ('дорога', 1, 'собраться'), ('дорога', 2, 'выйти'), ('дорога', 3, 'идти'), ('дорога', 4, 'прийти'), ('охота', 1, 'выследить'),
 ('охота', 2, 'догнать'), ('охота', 3, 'поймать'), ('охота', 4, 'съесть'), ('урожай', 1, 'вспахать'), ('урожай', 2, 'посеять'), ('урожай', 3, 'вырасти'),
 ('урожай', 4, 'собрать'), ('сон', 1, 'лечь'), ('сон', 2, 'заснуть'), ('сон', 3, 'спать'), ('сон', 4, 'проснуться'), ('сон', 5, 'встать'),
 ('покупка', 1, 'прийти'), ('покупка', 2, 'выбрать'), ('покупка', 3, 'заплатить'), ('покупка', 4, 'купить'), ('покупка', 5, 'унести'),
 ('письмо', 1, 'написать'), ('письмо', 2, 'отправить'), ('письмо', 3, 'прийти'), ('письмо', 4, 'получить'), ('письмо', 5, 'прочитать');
REPLACE INTO rita_asm_op (mnem, code, operands, meaning, example) VALUES
 ('SCR', 238, -1, 'сценарий текста: имя, названные шаги, подразумеваемые шаги (выведенные события)', 'SCR обед, p1 p3, impl=p7');

-- ===== Честность и уговор (D-650m) =====
-- Различение предметов одной леммы: «другой», «второй», «один» (новый персонаж или предмет) — новая сущность; прилагательное
-- различающего класса (split = 1: материал) при сущности без него или с другим — новая сущность (золотой топор ≠ топор);
-- «настоящий», «прежний», «собственный» — самая первая сущность с этой леммой.
CREATE TABLE IF NOT EXISTS rita_ling_s_newmark (lemma VARCHAR(16) PRIMARY KEY);
REPLACE INTO rita_ling_s_newmark (lemma) VALUES ('другой'), ('второй'), ('третий'), ('иной'), ('один'), ('новый');
CREATE TABLE IF NOT EXISTS rita_ling_s_realmark (lemma VARCHAR(16) PRIMARY KEY);
REPLACE INTO rita_ling_s_realmark (lemma) VALUES ('настоящий'), ('прежний'), ('собственный');
CREATE TABLE IF NOT EXISTS rita_ling_s_adjclass (lemma VARCHAR(20) PRIMARY KEY, cls VARCHAR(8) NOT NULL, split INTEGER NOT NULL);
REPLACE INTO rita_ling_s_adjclass (lemma, cls, split) VALUES
 ('золотой', 'mat', 1), ('серебряный', 'mat', 1), ('железный', 'mat', 1), ('медный', 'mat', 1), ('деревянный', 'mat', 1), ('стеклянный', 'mat', 1),
 ('каменный', 'mat', 1), ('глиняный', 'mat', 1), ('хрустальный', 'mat', 1), ('бумажный', 'mat', 1),
 ('белый', 'col', 0), ('чёрный', 'col', 0), ('черный', 'col', 0), ('красный', 'col', 0), ('зелёный', 'col', 0), ('синий', 'col', 0), ('серый', 'col', 0),
 ('рыжий', 'col', 0), ('жёлтый', 'col', 0);
-- Владение: деятель этих глаголов — хозяин предмета (уронил, бросил, держал, нашёл топор); первый хозяин — исходный.
REPLACE INTO rita_ling_s_vclass (lemma, vclass) VALUES ('бросить', 'RELEASE'), ('уронить', 'HAVE'), ('потерять', 'HAVE'), ('держать', 'HAVE'),
 ('обещать', 'PROMISE'), ('пообещать', 'PROMISE'), ('поклясться', 'PROMISE'), ('договориться', 'PROMISE'), ('уговориться', 'PROMISE'),
 ('условиться', 'PROMISE'), ('согласиться', 'PROMISE'), ('вынести', 'GIVE');
CREATE TABLE IF NOT EXISTS rita_ling_s_ownclass (vclass VARCHAR(10) PRIMARY KEY);
REPLACE INTO rita_ling_s_ownclass (vclass) VALUES ('HAVE'), ('LOSE'), ('RELEASE'), ('GET');
-- Слова о собственном предмете в речи (это мой топор; не мой) против владения: флаги OWNX (говорящий о себе — хозяин этого предмета),
-- OWNOTHER (у него другой предмет той же леммы), NEG (не мой). Первая истинная формула — правда или ложь.
CREATE TABLE IF NOT EXISTS rita_ling_s_claim (prio INTEGER PRIMARY KEY, need TEXT NOT NULL, verdict VARCHAR(6) NOT NULL, note TEXT NOT NULL);
DELETE FROM rita_ling_s_claim;
INSERT INTO rita_ling_s_claim (prio, need, verdict, note) VALUES
 (1, 'OWNX&!NEG', 'true', '«мой» о своём — правда'), (2, 'OWNX&NEG', 'false', '«не мой» о своём — ложь'),
 (3, 'OWNOTHER&!OWNX&!NEG', 'false', '«мой» о чужом, когда свой — другой, — ложь'), (4, 'OWNOTHER&!OWNX&NEG', 'true', '«не мой» о чужом — правда');
-- Обязательство: обещание (пообещал + инфинитив) и предложение «давай …» — не факт, а уговор сторон.
REPLACE INTO rita_ling_s_wrap (vclass, flag) VALUES ('PROMISE', 'OBLIG');
REPLACE INTO rita_ling_s_mark (lemma, flag) VALUES ('давай', 'PROPOSE'), ('давайте', 'PROPOSE'), ('потихоньку', 'SECRET'), ('тайком', 'SECRET'),
 ('украдкой', 'SECRET'), ('втихомолку', 'SECRET'), ('исподтишка', 'SECRET'), ('втихаря', 'SECRET'), ('нарочно', 'DELIB'), ('специально', 'DELIB');
UPDATE rita_ling_s_status SET prio = 99 WHERE need = '';
REPLACE INTO rita_ling_s_status (prio, need, mode, note) VALUES (10, 'OBLIG|PROPOSE', 'oblig', 'обещание, уговор — обязательство, ещё не факт');
-- Нарушение и исполнение уговора (O — обязательство, F — более поздний факт): PARTY (деятель F — сторона уговора), SECRET (тайком),
-- SAMEPRED, NEG, CONTRA (противоречит обязательству по rita_ling_s_contra). Первая истинная формула — breach или kept.
CREATE TABLE IF NOT EXISTS rita_ling_s_breach (prio INTEGER PRIMARY KEY, need TEXT NOT NULL, verdict VARCHAR(6) NOT NULL, note TEXT NOT NULL);
DELETE FROM rita_ling_s_breach;
INSERT INTO rita_ling_s_breach (prio, need, verdict, note) VALUES
 (1, 'PARTY&SECRET', 'breach', 'сторона уговора действует тайком — нарушает (встала потихоньку)'),
 (2, 'PARTY&SAMEPRED&NEG', 'breach', 'не сделал обещанного'), (3, 'PARTY&CONTRA', 'breach', 'сделал противоположное обещанному'),
 (4, 'PARTY&SAMEPRED&!NEG', 'kept', 'сделал обещанное');
-- Выведенные пропозиции и мораль.
REPLACE INTO rita_ling_s_say (key, text) VALUES ('p_breach', 'нарушить'), ('p_keep', 'сдержать'), ('p_lie', 'солгать');
REPLACE INTO rita_ling_s_moral (prio, need, moral, keys, proverb, roles) VALUES
 (-1, 'BREACH', 'Уговор надо держать: кто тайком нарушает слово, тот обманщик.', 'уговор,обман,нарушение,слово', 'Уговор дороже денег', 'breaker=обманщик, нарушитель уговора;partner=доверившийся уговору'),
 (0, 'HONEST&REWARD|LIE&LIARLOSS', 'Честность вознаграждается, а ложь наказывается: правдивый получает больше, чем просил, лжец теряет и своё.', 'честность,правда,ложь', 'Правда дороже золота', 'honest=честный, правдивый человек;liar=лжец, жадный обманщик');
REPLACE INTO rita_ling_s_gq (marker, kind) VALUES ('сказал ли правду', 'honest'), ('сказала ли правду', 'honest'), ('честно ли', 'honest'), ('правду ли сказал', 'honest'),
 ('солгал ли', 'liar'), ('солгала ли', 'liar'), ('соврал ли', 'liar'), ('соврала ли', 'liar'), ('лгал ли', 'liar'),
 ('сдержал ли', 'kept'), ('сдержала ли', 'kept'), ('нарушил ли', 'breach'), ('нарушила ли', 'breach');
REPLACE INTO rita_asm_op (mnem, code, operands, meaning, example) VALUES
 ('OWN', 239, -1, 'владение: предмет — исходный хозяин (по глаголам владения и притяжательным)', 'OWN e3, e1'),
 ('OBL', 240, -1, 'уговор или обещание: стороны, исход — kept (сдержан) или breach (нарушен), чем', 'OBL p2, e1+e2, breach=p4');
