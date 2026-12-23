-- Data entities only. Matching, negation and reaction selection are PHP logic.
CREATE TABLE IF NOT EXISTS rita_dialog_emotion_cue (
 id VARCHAR(80) PRIMARY KEY,
 kind VARCHAR(24) NOT NULL,
 emotion_code VARCHAR(24) NOT NULL,
 form TEXT NOT NULL,
 strength REAL NOT NULL,
 features TEXT NOT NULL,
 examples TEXT NOT NULL,
 counterexamples TEXT NOT NULL,
 source TEXT NOT NULL
);
-- Strengths are authored qualitative estimates, not textbook constants or probabilities.
REPLACE INTO rita_dialog_emotion_cue (id,kind,emotion_code,form,strength,features,examples,counterexamples,source) VALUES
('joy.rad','cue','joy','я рад',0.65,'self report; masculine','Я очень рад результату.','Он рад результату.','Шаховский, Категоризация эмоций в лексико-семантической системе языка, 1987, раздел Эмотивная лексика; пример и вес составлены'),
('joy.rada','cue','joy','я рада',0.65,'self report; feminine','Я рада результату.','Я не рада результату.','Шаховский, 1987, Эмотивная лексика; пример и вес составлены'),
('joy.radu','cue','joy','я радуюсь',0.7,'self report','Я радуюсь успеху.','Ты радуешься?','Шаховский, 1987, Эмотивная лексика; пример и вес составлены'),
('joy.hurray','cue','joy','ура',0.8,'expressive interjection; attribution assumed direct','Ура, получилось!','Что означает «ура»?','Русская грамматика, 1980, т. I, раздел Междометия; вес составлен'),
('sad.grustno','cue','sadness','мне грустно',0.6,'self report','Мне немного грустно.','Ему грустно.','Шаховский, 1987, Эмотивная лексика; пример и вес составлены'),
('sad.pechalno','cue','sadness','мне печально',0.6,'self report','Мне печально это слышать.','Печально известный случай.','Шаховский, 1987, Эмотивная лексика; пример и вес составлены'),
('fear.strashno','cue','fear','мне страшно',0.75,'self report','Мне очень страшно.','Мне страшно интересно.','Шаховский, 1987, Эмотивная лексика; пример и вес составлены'),
('fear.boyus','cue','fear','я боюсь',0.7,'self report; no diagnosis','Я боюсь ошибиться.','Боюсь, вы ошиблись.','Шаховский, 1987, Эмотивная лексика; пример и вес составлены'),
('distress.male','cue','distress','я расстроен',0.65,'self report; masculine; no medical inference','Я расстроен из-за неудачи.','Мне тяжело поднять станок.','Шаховский, 1987, Эмотивная лексика; пример и вес составлены'),
('distress.female','cue','distress','я расстроена',0.65,'self report; feminine; no medical inference','Я расстроена из-за неудачи.','Я не расстроена.','Шаховский, 1987, Эмотивная лексика; пример и вес составлены'),
('anger.zlyus','cue','anger','я злюсь',0.75,'self report','Я очень злюсь из-за ошибки.','Он злится.','Шаховский, 1987, Эмотивная лексика; пример и вес составлены'),
('anger.serzhus','cue','anger','я сержусь',0.65,'self report','Я сержусь на результат.','Я не сержусь.','Шаховский, 1987, Эмотивная лексика; пример и вес составлены'),
('confused.male','cue','confusion','я растерян',0.6,'self report; masculine','Я растерян, с чего начать.','Он растерян.','Шаховский, 1987, Эмотивная лексика; пример и вес составлены'),
('confused.female','cue','confusion','я растеряна',0.6,'self report; feminine','Я растеряна.','Я не растеряна.','Шаховский, 1987, Эмотивная лексика; пример и вес составлены'),
('exception.double.negation','exception','joy','не могу не радоваться',0.7,'attested double negation; positive assertion','Не могу не радоваться успеху.','Не могу радоваться.','Русская грамматика, 1980, т. II, раздел Отрицание; составленный пример двойного отрицания'),
('exception.scary.interesting','exception','unknown','мне страшно интересно',0,'degree intensifier, not fear','Мне страшно интересно устройство.','Мне страшно.','Русская грамматика, 1980, т. I, раздел Наречия; составленное исключение'),
('exception.scary.happy','exception','unknown','мне страшно радостно',0,'degree intensifier, no fear assertion','Мне страшно радостно.','Мне страшно.','Русская грамматика, 1980, т. I, раздел Наречия; составленное исключение');

CREATE TABLE IF NOT EXISTS rita_dialog_emotion_modifier (
 id VARCHAR(80) PRIMARY KEY,
 kind VARCHAR(24) NOT NULL,
 form VARCHAR(80) NOT NULL,
 factor REAL NOT NULL,
 features TEXT NOT NULL,
 examples TEXT NOT NULL,
 counterexamples TEXT NOT NULL,
 source TEXT NOT NULL
);
REPLACE INTO rita_dialog_emotion_modifier (id,kind,form,factor,features,examples,counterexamples,source) VALUES
('neg.not','negator','не',1,'suppress, never invert','Мне не страшно.','Мне страшно.','Русская грамматика, 1980, т. II, раздел Отрицание'),
('neg.ni','negator','ни',1,'conservative suppression; not polarity inversion','Я ни капли не рад.','Я рад.','Русская грамматика, 1980, т. II, раздел Отрицание'),
('degree.very','degree','очень',1.35,'authored qualitative gain','Я очень рад.','Я рад.','Русская грамматика, 1980, т. I, раздел Наречия; коэффициент составлен'),
('degree.extreme','degree','крайне',1.5,'authored qualitative gain','Я крайне растерян.','Я растерян.','Русская грамматика, 1980, т. I, раздел Наречия; коэффициент составлен'),
('degree.slightly','degree','немного',0.5,'authored qualitative attenuation','Мне немного грустно.','Мне грустно.','Русская грамматика, 1980, т. I, раздел Наречия; коэффициент составлен'),
('degree.slight','degree','слегка',0.5,'authored qualitative attenuation','Я слегка растерян.','Я растерян.','Русская грамматика, 1980, т. I, раздел Наречия; коэффициент составлен');

CREATE TABLE IF NOT EXISTS rita_dialog_emotion_response (
 id VARCHAR(80) PRIMARY KEY,
 kind VARCHAR(40) NOT NULL,
 template TEXT NOT NULL,
 features TEXT NOT NULL,
 examples TEXT NOT NULL,
 counterexamples TEXT NOT NULL,
 source TEXT NOT NULL
);
-- Authored response frames, not quotations; no asserted human feelings or guaranteed outcome.
REPLACE INTO rita_dialog_emotion_response (id,kind,template,features,examples,counterexamples,source) VALUES
('reply.support','support','Похоже, сейчас непросто. Можно разобрать ситуацию по шагам и выбрать посильный следующий шаг.','tentative acknowledgement; no diagnosis; optional help','Мне страшно ошибиться.','Я чувствую твою боль, всё точно будет хорошо.','Роджерс, Становление личности, 1961, гл. 3, понимание; авторский шаблон'),
('reply.joy','share.joy','Здорово! Можно отметить этот результат и обсудить, что получилось.','positive acknowledgement without claiming own feelings or unverified success','Ура, получилось!','Я счастлива и горжусь тобой как человек.','Gable et al., 2004, What Do You Do When Things Go Right?, раздел Responses to Capitalization Attempts; авторский шаблон'),
('reply.calm','calm.explanation','Можно спокойно разобрать, что произошло, отделить известные факты от предположений и выбрать следующий шаг.','no command to calm down; verified explanation may follow','Я злюсь из-за ошибки.','Успокойся, это ерунда.','Роджерс, 1961, гл. 3, понимание; авторский шаблон'),
('reply.mixed','clarify','В реплике есть разные эмоциональные оттенки. Что сейчас важнее обсудить?','preserve mixed evidence; do not guess dominant feeling','Я рад, но мне страшно.','На самом деле тебе только страшно.','Scherer, 2005, What Are Emotions?, раздел Components of Emotion; авторский шаблон');
