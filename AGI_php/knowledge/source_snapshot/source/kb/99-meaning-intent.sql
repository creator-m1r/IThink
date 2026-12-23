-- u-06: параметры решения и речь; частоты появляются только из наблюдений PHP.
CREATE TABLE IF NOT EXISTS rita_meaning_intent_profile (
 id VARCHAR(40) PRIMARY KEY, kind VARCHAR(40) NOT NULL,
 features TEXT NOT NULL, examples TEXT NOT NULL, counterexamples TEXT NOT NULL,
 source VARCHAR(240) NOT NULL, alpha REAL NOT NULL,
 wrong_loss REAL NOT NULL, ask_loss REAL NOT NULL,
 guess_text TEXT NOT NULL, ask_text TEXT NOT NULL, other_label TEXT NOT NULL,
 role_labels TEXT NOT NULL, option_separator TEXT NOT NULL,
 label_separator TEXT NOT NULL, list_separator TEXT NOT NULL, part_separator TEXT NOT NULL
);
REPLACE INTO rita_meaning_intent_profile
 (id,kind,features,examples,counterexamples,source,alpha,wrong_loss,ask_loss,
 guess_text,ask_text,other_label,role_labels,option_separator,label_separator,list_separator,part_separator) VALUES
 ('nearest','conditional_meaning',
 'Ближайшие положительные модели по названным ролям; сглаживание с одним ненаблюдённым исходом; порог из потерь, не корпусная константа',
 'Кошка ест: дополнение предмета по памяти; смысл следующей реплики по предыдущему событию сценария',
 'Неизвестное слово не пропущенная роль; сходство не вероятность; смысл не факт и не разрешение выполнить команду',
 'Fillmore 1982 sec.2; Schank and Abelson 1977 ch.3; Chambers and Jurafsky 2008 sec.3; Manning et al. 2008 sec.13.3; Berger 1985 ch.4',
 1,5,1,
 'Предполагаю, что имеется в виду: {meaning}. Это догадка по памяти, не установленный факт.',
 'Какой смысл имеется в виду: {options}?',
 'другой смысл, которого пока нет в памяти',
 '{"action":"действие","agent":"деятель","object":"предмет","instrument":"средство","place":"место","time":"время","purpose":"цель","cause":"причина","negation":"отрицание","question":"вопрос","yes":"да","no":"нет"}',
 ' или ',': ',', ','; ');
