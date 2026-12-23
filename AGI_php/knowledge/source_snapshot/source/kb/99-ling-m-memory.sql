-- Память конструкций (D-637m): предложение хранится шифром из лемм, корней и ролей — без окончаний, приставок-форм и
-- суффиксов словоизменения; при извлечении форма каждого слова выводится правилами по месту в конструкции
-- (согласование, управление, лицо и число). Здесь — данные этих правил; логика — шифр Rita/learn/mind/ling-m-memory.cipher.

-- Роль группы в предложении → буква шифра и падеж по умолчанию (если управление глагола и предлог его не задают).
CREATE TABLE IF NOT EXISTS rita_ling_m_role (role VARCHAR(20) PRIMARY KEY, letter VARCHAR(4) NOT NULL, case_code VARCHAR(8) NOT NULL, meaning TEXT NOT NULL);
REPLACE INTO rita_ling_m_role (role, letter, case_code, meaning) VALUES
 ('subj', 'S', 'nom', 'подлежащее: именительный падеж'),
 ('obj', 'O', 'acc', 'прямое дополнение: винительный, если управление глагола не задаёт другой'),
 ('dat', 'D', 'dat', 'адресат: дательный'),
 ('location', 'L', 'prep', 'место: предложная группа'),
 ('time', 'T', 'acc', 'время'),
 ('instrument', 'I', 'ins', 'орудие: творительный'),
 ('owner', 'G', 'gen', 'принадлежность: родительный'),
 ('other', 'X', 'nom', 'иная группа');

-- Лицо и число подлежащего-местоимения: по ним глагол настоящего и будущего времени получает 1, 2 или 3 лицо.
CREATE TABLE IF NOT EXISTS rita_ling_m_person (lemma VARCHAR(20) PRIMARY KEY, person INTEGER NOT NULL, number VARCHAR(4) NOT NULL);
REPLACE INTO rita_ling_m_person (lemma, person, number) VALUES
 ('я', 1, 'sg'), ('ты', 2, 'sg'), ('он', 3, 'sg'), ('она', 3, 'sg'), ('оно', 3, 'sg'), ('мы', 1, 'pl'), ('вы', 2, 'pl'), ('они', 3, 'pl');

-- Память Риты о прочитанном: шифр предложения и его конструкция (временная память, П-246: в постоянную — супервизором).
CREATE TABLE IF NOT EXISTS rita_ling_m_construction (ckey TEXT PRIMARY KEY, seen INTEGER NOT NULL DEFAULT 0, example TEXT NOT NULL, style TEXT NOT NULL DEFAULT '');
CREATE TABLE IF NOT EXISTS rita_ling_m_memory (id INTEGER PRIMARY KEY AUTOINCREMENT, session TEXT NOT NULL, cipher TEXT NOT NULL, ckey TEXT NOT NULL, style TEXT NOT NULL DEFAULT '', source TEXT NOT NULL DEFAULT '');

-- Слова ответа модуля разговора.
CREATE TABLE IF NOT EXISTS rita_ling_m_say (key VARCHAR(40) PRIMARY KEY, text TEXT NOT NULL);
REPLACE INTO rita_ling_m_say (key, text) VALUES
 ('cipher', 'Шифр'), ('construction', 'Конструкция'), ('restored', 'Восстановлено правилами'), ('style', 'Стиль'),
 ('same', 'Похожие конструкции в памяти'), ('none', 'Не удалось разобрать предложение.'), ('vary', 'По той же конструкции');

REPLACE INTO rita_asm_op (mnem, code, operands, meaning, example) VALUES
 ('CNS', 224, -1, 'конструкция предложения: шифр из лемм, корней и ролей без окончаний', 'CNS s1, S:кошка/кош.sg P:ловить.past O:мышь.pl');
REPLACE INTO rita_ling_m_say (key, text) VALUES ('cmd_remember', 'запомни'), ('cmd_vary', 'замени');
REPLACE INTO rita_ling_m_say (key, text) VALUES ('code', 'Код текста'), ('sense_code', 'Смысловой код');

-- Шифр второго поколения (D-639m): каждое слово — место в шифре; граммема хранится, только если её не выводит правило.
-- Часть речи → вид места: noun (падеж по роли, предлогу, управлению), adj (согласуется со своим существительным),
-- verb (по подлежащему и времени), fixed (неизменяемое — хранится как есть).
CREATE TABLE IF NOT EXISTS rita_ling_m_pos (pos VARCHAR(12) PRIMARY KEY, kind VARCHAR(8) NOT NULL);
REPLACE INTO rita_ling_m_pos (pos, kind) VALUES
 ('NOUN', 'noun'), ('PRON', 'noun'), ('ADJ', 'adj'), ('VERB', 'verb'),
 ('PREP', 'fixed'), ('CONJ', 'fixed'), ('PART', 'fixed'), ('ADV', 'fixed'), ('INTJ', 'fixed'), ('NUM', 'fixed');
-- Знаки, которые пишутся слитно с предыдущим словом (остальные — через пробел).
CREATE TABLE IF NOT EXISTS rita_ling_m_glue (sign VARCHAR(4) PRIMARY KEY, side VARCHAR(6) NOT NULL);
REPLACE INTO rita_ling_m_glue (sign, side) VALUES (',', 'left'), ('.', 'left'), (';', 'left'), (':', 'left'), ('!', 'left'), ('?', 'left'),
 ('…', 'left'), (')', 'left'), ('»', 'left'), ('(', 'right'), ('«', 'right');
-- Род местоимения третьего лица: разбор слова его не даёт, а прошедшее время глагола согласуется по роду.
CREATE TABLE IF NOT EXISTS rita_ling_m_pron_gender (lemma VARCHAR(20) PRIMARY KEY, gender VARCHAR(2) NOT NULL);
REPLACE INTO rita_ling_m_pron_gender (lemma, gender) VALUES ('он', 'm'), ('она', 'f'), ('оно', 'n'), ('кто', 'm'), ('что', 'n');
-- Местоимения третьего лица после предлога получают н- (к нему, за ним, от неё): правило, а не явная запись формы.
CREATE TABLE IF NOT EXISTS rita_ling_m_n_pron (lemma VARCHAR(10) PRIMARY KEY);
REPLACE INTO rita_ling_m_n_pron (lemma) VALUES ('он'), ('она'), ('оно'), ('они');
REPLACE INTO rita_ling_m_say (key, text) VALUES ('rules', 'Граммем выведено правилами');
REPLACE INTO rita_ling_m_say (key, text) VALUES ('cmd_invent', 'придумай'), ('invent', 'По той же конструкции');
-- Слишком общие роды для подбора близких слов (общий род из этого списка не делает слова близкими).
CREATE TABLE IF NOT EXISTS rita_ling_m_generic (genus VARCHAR(60) PRIMARY KEY);
REPLACE INTO rita_ling_m_generic (genus) VALUES ('obj:thing'), ('obj:object'), ('obj:notion'), ('obj:part'), ('obj:artifact'), ('obj:taxon'),
 ('obj:entity'), ('obj:category'), ('obj:classification'), ('obj:world'), ('obj:human_world'), ('obj:nature'), ('obj:idea_world'),
 ('obj:property'), ('obj:process'), ('obj:quality');
-- Второй предложный (местный) падеж: после этих предлогов у группы места слово берёт особую форму, если она есть (в лесу, на снегу).
CREATE TABLE IF NOT EXISTS rita_ling_m_loc_prep (prep VARCHAR(10) PRIMARY KEY);
REPLACE INTO rita_ling_m_loc_prep (prep) VALUES ('в'), ('во'), ('на');
