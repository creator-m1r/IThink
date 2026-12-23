-- Байт понятия, программы суждений и словесные ответы процессора мысли.
CREATE TABLE IF NOT EXISTS rita_a2_feature (feature_set VARCHAR(32) NOT NULL, bit INTEGER NOT NULL, name TEXT NOT NULL, PRIMARY KEY (feature_set, bit));
CREATE TABLE IF NOT EXISTS rita_a2_word (word VARCHAR(64) PRIMARY KEY, alias VARCHAR(64) NOT NULL DEFAULT '', concept TEXT NOT NULL, feature_set VARCHAR(32) NOT NULL, bits VARCHAR(8) NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_cue (kind VARCHAR(16) PRIMARY KEY, cue TEXT NOT NULL, priority INTEGER NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_prog (id VARCHAR(32) PRIMARY KEY, name TEXT NOT NULL, address INTEGER NOT NULL, code_hex TEXT NOT NULL, meaning TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_prog_step (program VARCHAR(32) NOT NULL, ord INTEGER NOT NULL, op VARCHAR(8) NOT NULL, operand TEXT NOT NULL, note TEXT NOT NULL, PRIMARY KEY (program, ord));
CREATE TABLE IF NOT EXISTS rita_a2_say (id VARCHAR(32) PRIMARY KEY, text TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS rita_circuit (id VARCHAR(32) PRIMARY KEY, title TEXT NOT NULL, inputs TEXT NOT NULL, outputs TEXT NOT NULL, note TEXT NOT NULL DEFAULT '');
CREATE TABLE IF NOT EXISTS rita_circuit_gate (circuit VARCHAR(32) NOT NULL, ord INTEGER NOT NULL, out VARCHAR(24) NOT NULL, op VARCHAR(6) NOT NULL, a VARCHAR(24) NOT NULL, b VARCHAR(24) NOT NULL DEFAULT '', PRIMARY KEY (circuit, ord));
CREATE TABLE IF NOT EXISTS rita_circuit_formula (circuit VARCHAR(32) NOT NULL, out VARCHAR(24) NOT NULL, expr TEXT NOT NULL, PRIMARY KEY (circuit, out));
REPLACE INTO rita_a2_feature (feature_set,bit,name) VALUES
  ('basic',0,'живое'),('basic',1,'движется'),('basic',2,'ест'),('basic',3,'растёт'),
  ('basic',4,'дышит'),('basic',5,'чувствует'),('basic',6,'размножается'),('basic',7,'сделано');
REPLACE INTO rita_a2_word (word,alias,concept,feature_set,bits) VALUES
  ('кошка','кошки','животное','basic','11111110'),('животное','животные','животное','basic','11111110'),
  ('камень','камни','неживое','basic','00000000'),('растение','растения','растение','basic','10111010'),
  ('стол','столы','предмет','basic','00000001'),('человек','люди','человек','basic','11111110');
REPLACE INTO rita_a2_cue (kind,cue,priority) VALUES
  ('not_all','не все',50),('barbara','все малые',40),('all_not','все не',35),('none','ни одно',30),('some_not','не',20),('some','некоторые',10),('all','все',5);
REPLACE INTO rita_a2_prog (id,name,address,code_hex,meaning) VALUES
  ('all_is','все S есть P',256,'A0 20 29 20 89 20','S AND P равно S'),
  ('none_is','ни одно S не есть P',272,'A0 20 29 20 89 20','S AND P равно нулю'),
  ('some_is','некоторые S есть P',288,'A0 20 29 20 89 20','S AND P не пусто'),
  ('some_not_is','некоторые S не есть P',296,'A0 20 29 20 89 20','S AND NOT P не пусто'),
  ('not_all_is','не все S есть P',312,'A0 20 29 20 89 20','есть контрпример S вне P'),
  ('all_not_is','все S не есть P',320,'A0 20 29 20 89 20','S AND P равно нулю'),
  ('barbara','Barbara',304,'A0 20 29 20 89 20 20 29 20 89 20','две проверки следуют одна за другой');
REPLACE INTO rita_a2_prog_step (program,ord,op,operand,note) VALUES
  ('all_is',0,'AND','S,P','пересечь восемь признаков'),('all_is',1,'CMP','S','сверить с первым байтом'),('all_is',2,'BEQ','yes','поднять Z при совпадении'),
  ('none_is',0,'AND','S,P','пересечь восемь признаков'),('none_is',1,'CMP','0','проверить пустоту'),('none_is',2,'BEQ','yes','поднять Z при пустом пересечении'),
  ('some_is',0,'AND','S,P','пересечь восемь признаков'),('some_is',1,'CMP','0','проверить непустоту'),('some_is',2,'BNE','yes','продолжить при признаке'),
  ('some_not_is',0,'AND','S,NOT P','пересечь признаки с отрицанием'),('some_not_is',1,'CMP','0','проверить непустоту'),('some_not_is',2,'BNE','yes','продолжить при признаке'),
  ('not_all_is',0,'AND','S,NOT P','найти контрпример'),('not_all_is',1,'CMP','0','проверить непустоту'),('not_all_is',2,'BNE','yes','отрицать всеобщее суждение'),
  ('all_not_is',0,'AND','S,P','пересечь восемь признаков'),('all_not_is',1,'CMP','0','проверить пустоту'),('all_not_is',2,'BEQ','yes','подтвердить отрицательное всеобщее'),
  ('barbara',0,'JSR','all_is','проверить среднее и большое'),('barbara',1,'JSR','all_is','проверить малое и среднее'),('barbara',2,'RTS','','вывести заключение');
REPLACE INTO rita_a2_say (id,text) VALUES
  ('all.yes','Да: все признаки понятия «{s}» ({a}) есть у понятия «{p}» ({b}) — процессор мысли проверил это вентилями И (пересечение равно «{s}», флаг Z = 1).'),
  ('all.no','Нет: у «{s}» ({a}) есть признак, которого нет у «{p}» ({b}).'),
  ('none.yes','Да: у «{s}» и «{p}» нет ни одного общего признака.'),('none.no','Нет: у «{s}» и «{p}» есть общий признак.'),
  ('some.yes','Да: у «{s}» и «{p}» есть общий признак.'),('some.no','Нет: общих признаков у «{s}» и «{p}» нет.'),
  ('some_not.yes','Да: у «{s}» есть признак, которого нет у «{p}».'),('some_not.no','Нет: все признаки «{s}» есть у «{p}».'),
  ('not_all.yes','Верно, что не все: у «{s}» нашёлся признак вне «{p}».'),('not_all.no','Неверно: все признаки «{s}» есть у «{p}».'),
  ('all_not.yes','Да: ни один признак «{s}» не входит в «{p}».'),('all_not.no','Нет: у «{s}» и «{p}» есть общий признак.'),
  ('barbara.yes','Да: обе посылки прошли проверку, заключение по модусу Barbara верно.'),('barbara.no','Нет: одна из двух посылок не прошла проверку.');
REPLACE INTO rita_circuit (id,title,inputs,outputs,note) VALUES
   ('a2_g_bit_and','признаковое И','A,B','Q','один разряд пересечения'),
   ('a2_g_bit_eq','признаковое равенство','A,B','Q','один разряд сравнения'),
  ('a2_g_bit_not','признаковое НЕ','A','Q','отрицание одного разряда'),
  ('a2_g_all','свертка всех разрядов','A,B,C,D,E,F,G,H','Q','все восемь сигналов'),
  ('a2_g_any','свертка непустого пересечения','A,B,C,D,E,F,G,H','Q','хотя бы один сигнал'),
  ('a2_g_none','свертка пустого пересечения','A,B,C,D,E,F,G,H','Q','ни одного сигнала');
REPLACE INTO rita_circuit_gate (circuit,ord,out,op,a,b) VALUES
  ('a2_g_bit_and',1,'Q','AND','A','B'),('a2_g_bit_eq',1,'Q','XNOR','A','B'),('a2_g_bit_not',1,'Q','NOT','A',''),
  ('a2_g_all',1,'AB','AND','A','B'),('a2_g_all',2,'CD','AND','C','D'),('a2_g_all',3,'EF','AND','E','F'),('a2_g_all',4,'GH','AND','G','H'),
  ('a2_g_all',5,'ABCD','AND','AB','CD'),('a2_g_all',6,'EFGH','AND','EF','GH'),('a2_g_all',7,'Q','AND','ABCD','EFGH'),
  ('a2_g_any',1,'AB','OR','A','B'),('a2_g_any',2,'CD','OR','C','D'),('a2_g_any',3,'EF','OR','E','F'),('a2_g_any',4,'GH','OR','G','H'),
  ('a2_g_any',5,'ABCD','OR','AB','CD'),('a2_g_any',6,'EFGH','OR','EF','GH'),('a2_g_any',7,'Q','OR','ABCD','EFGH'),
  ('a2_g_none',1,'ANY','OR','A','B'),('a2_g_none',2,'CD','OR','C','D'),('a2_g_none',3,'EF','OR','E','F'),('a2_g_none',4,'GH','OR','G','H'),
  ('a2_g_none',5,'ABCD','OR','ANY','CD'),('a2_g_none',6,'EFGH','OR','EF','GH'),('a2_g_none',7,'ANY2','OR','ABCD','EFGH'),('a2_g_none',8,'Q','NOT','ANY2','');
REPLACE INTO rita_circuit_formula (circuit,out,expr) VALUES
  ('a2_g_bit_and','Q','A&B'),('a2_g_bit_eq','Q','!(A^B)'),('a2_g_bit_not','Q','!A'),('a2_g_all','Q','A&B&C&D&E&F&G&H'),
  ('a2_g_any','Q','A|B|C|D|E|F|G|H'),('a2_g_none','Q','!(A|B|C|D|E|F|G|H)');
