-- PLA дешифратор команд 6502: маски И-плоскости и управляющие линии ИЛИ-плоскости.
CREATE TABLE IF NOT EXISTS rita_a2_op (mnem VARCHAR(8) NOT NULL, code INTEGER PRIMARY KEY, mode VARCHAR(16) NOT NULL, cycles INTEGER NOT NULL, meaning TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_pla (ord INTEGER PRIMARY KEY, code INTEGER NOT NULL, mask VARCHAR(8) NOT NULL, signals TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_signal_rule (signal VARCHAR(16) NOT NULL, field VARCHAR(8) NOT NULL, value VARCHAR(16) NOT NULL, PRIMARY KEY (signal, field, value));
CREATE TABLE IF NOT EXISTS rita_circuit (id VARCHAR(32) PRIMARY KEY, title TEXT NOT NULL, inputs TEXT NOT NULL, outputs TEXT NOT NULL, note TEXT NOT NULL DEFAULT '');
CREATE TABLE IF NOT EXISTS rita_circuit_gate (circuit VARCHAR(32) NOT NULL, ord INTEGER NOT NULL, out VARCHAR(24) NOT NULL, op VARCHAR(6) NOT NULL, a VARCHAR(24) NOT NULL, b VARCHAR(24) NOT NULL DEFAULT '', PRIMARY KEY (circuit, ord));
CREATE TABLE IF NOT EXISTS rita_circuit_formula (circuit VARCHAR(32) NOT NULL, out VARCHAR(24) NOT NULL, expr TEXT NOT NULL, PRIMARY KEY (circuit, out));
REPLACE INTO rita_a2_op (mnem, code, mode, cycles, meaning) VALUES
 ('LDA',169,'immediate',2,'загрузить предмет мысли'),('LDA',165,'zero_page',3,'загрузить предмет мысли'),('LDA',173,'absolute',4,'загрузить предмет мысли'),('LDA',189,'indexed_x',4,'загрузить предмет мысли'),
 ('LDX',162,'immediate',2,'загрузить указатель роли'),('LDX',166,'zero_page',3,'загрузить указатель роли'),('LDX',174,'absolute',4,'загрузить указатель роли'),('LDX',190,'indexed_x',4,'загрузить указатель роли'),
 ('LDY',160,'immediate',2,'загрузить указатель позиции'),('LDY',164,'zero_page',3,'загрузить указатель позиции'),('LDY',172,'absolute',4,'загрузить указатель позиции'),('LDY',188,'indexed_x',4,'загрузить указатель позиции'),
 ('STA',133,'zero_page',3,'сохранить предмет мысли'),('STA',141,'absolute',4,'сохранить предмет мысли'),('STA',157,'indexed_x',5,'сохранить предмет мысли'),
 ('STX',134,'zero_page',3,'сохранить указатель роли'),('STX',142,'absolute',4,'сохранить указатель роли'),('STY',132,'zero_page',3,'сохранить указатель позиции'),('STY',140,'absolute',4,'сохранить указатель позиции'),
 ('AND',41,'immediate',2,'пересечь признаки'),('AND',37,'zero_page',3,'пересечь признаки'),('AND',45,'absolute',4,'пересечь признаки'),('AND',61,'indexed_x',4,'пересечь признаки'),
 ('ORA',9,'immediate',2,'объединить признаки'),('ORA',5,'zero_page',3,'объединить признаки'),('ORA',13,'absolute',4,'объединить признаки'),('ORA',29,'indexed_x',4,'объединить признаки'),
 ('EOR',73,'immediate',2,'различить признаки'),('EOR',69,'zero_page',3,'различить признаки'),('EOR',77,'absolute',4,'различить признаки'),('EOR',93,'indexed_x',4,'различить признаки'),
 ('ADC',105,'immediate',2,'продолжить следствие'),('ADC',101,'zero_page',3,'продолжить следствие'),('ADC',109,'absolute',4,'продолжить следствие'),('ADC',125,'indexed_x',4,'продолжить следствие'),
 ('SBC',233,'immediate',2,'вычесть препятствие'),('SBC',229,'zero_page',3,'вычесть препятствие'),('SBC',237,'absolute',4,'вычесть препятствие'),('SBC',253,'indexed_x',4,'вычесть препятствие'),
 ('CMP',201,'immediate',2,'сравнить предметы'),('CMP',197,'zero_page',3,'сравнить предметы'),('CMP',205,'absolute',4,'сравнить предметы'),('CMP',221,'indexed_x',4,'сравнить предметы'),
 ('INC',230,'zero_page',5,'увеличить признак'),('INC',238,'absolute',6,'увеличить признак'),('INC',246,'indexed_x',6,'увеличить признак'),('DEC',198,'zero_page',5,'уменьшить признак'),('DEC',206,'absolute',6,'уменьшить признак'),('DEC',214,'indexed_x',6,'уменьшить признак'),
 ('ASL',10,'immediate',2,'сдвинуть признаки'),('ASL',6,'zero_page',5,'сдвинуть признаки'),('ASL',14,'absolute',6,'сдвинуть признаки'),('ASL',30,'indexed_x',6,'сдвинуть признаки'),
 ('LSR',74,'immediate',2,'сдвинуть признаки'),('LSR',70,'zero_page',5,'сдвинуть признаки'),('LSR',78,'absolute',6,'сдвинуть признаки'),('LSR',94,'indexed_x',6,'сдвинуть признаки'),
 ('BEQ',240,'relative',2,'перейти при совпадении'),('BNE',208,'relative',2,'перейти при несовпадении'),('BCS',176,'relative',2,'перейти по продолжению'),('BCC',144,'relative',2,'перейти без продолжения'),('BMI',48,'relative',2,'перейти при отрицании'),('BPL',16,'relative',2,'перейти без отрицания'),
  ('JMP',76,'absolute',3,'перейти к шагу'),('JSR',32,'absolute',6,'войти в подвопрос'),('RTS',96,'implied',6,'вернуться к вопросу'),('PHA',72,'implied',3,'положить в стек'),('PLA',104,'implied',4,'снять со стека'),('TAX',170,'implied',2,'передать в указатель'),('TXA',138,'implied',2,'передать в предмет'),('CLC',24,'implied',2,'сбросить продолжение'),('SEC',56,'implied',2,'поднять продолжение'),('BRK',0,'implied',7,'остановить шаг'),('NOP',234,'implied',2,'пустой шаг');
REPLACE INTO rita_a2_pla (ord, code, mask, signals) SELECT row_number() OVER (ORDER BY code), code,
 (CASE WHEN (code & 128) != 0 THEN '1' ELSE '0' END) || (CASE WHEN (code & 64) != 0 THEN '1' ELSE '0' END) ||
 (CASE WHEN (code & 32) != 0 THEN '1' ELSE '0' END) || (CASE WHEN (code & 16) != 0 THEN '1' ELSE '0' END) ||
  (CASE WHEN (code & 8) != 0 THEN '1' ELSE '0' END) || (CASE WHEN (code & 4) != 0 THEN '1' ELSE '0' END) ||
  (CASE WHEN (code & 2) != 0 THEN '1' ELSE '0' END) || (CASE WHEN (code & 1) != 0 THEN '1' ELSE '0' END),
  'FETCH,' ||
  CASE WHEN mnem IN ('LDA','LDX','LDY','AND','ORA','EOR','ADC','SBC','CMP') THEN 'READ,' ELSE '' END ||
  CASE WHEN mnem IN ('STA','STX','STY','INC','DEC') THEN 'WRITE,' ELSE '' END ||
  CASE WHEN mnem IN ('AND','ORA','EOR','ADC','SBC') THEN 'ALU,' ELSE '' END ||
  CASE WHEN mnem = 'CMP' THEN 'COMPARE,' ELSE '' END ||
  CASE WHEN mnem IN ('BEQ','BNE','BCS','BCC','BMI','BPL') THEN 'BRANCH,' ELSE '' END ||
  CASE WHEN mnem IN ('PHA','PLA') THEN 'STACK,' ELSE '' END ||
  CASE WHEN mnem IN ('JMP','JSR','RTS') THEN 'JUMP,' ELSE '' END ||
  CASE WHEN mode = 'immediate' THEN 'IMMEDIATE,' ELSE '' END ||
  CASE WHEN mode = 'zero_page' THEN 'ZERO_PAGE,' ELSE '' END ||
  CASE WHEN mode = 'absolute' THEN 'ABSOLUTE,' ELSE '' END ||
  CASE WHEN mode = 'indexed_x' THEN 'INDEX_X,' ELSE '' END ||
  CASE WHEN mode = 'relative' THEN 'RELATIVE,' ELSE '' END ||
  CASE WHEN mode = 'implied' THEN 'IMPLIED' ELSE '' END
  FROM rita_a2_op;
REPLACE INTO rita_a2_signal_rule (signal,field,value) VALUES
  ('FETCH','always','1'),
  ('READ','mnem','LDA'),('READ','mnem','LDX'),('READ','mnem','LDY'),('READ','mnem','AND'),('READ','mnem','ORA'),('READ','mnem','EOR'),('READ','mnem','ADC'),('READ','mnem','SBC'),('READ','mnem','CMP'),
  ('WRITE','mnem','STA'),('WRITE','mnem','STX'),('WRITE','mnem','STY'),('WRITE','mnem','INC'),('WRITE','mnem','DEC'),
  ('ALU','mnem','AND'),('ALU','mnem','ORA'),('ALU','mnem','EOR'),('ALU','mnem','ADC'),('ALU','mnem','SBC'),
  ('COMPARE','mnem','CMP'),
  ('BRANCH','mnem','BEQ'),('BRANCH','mnem','BNE'),('BRANCH','mnem','BCS'),('BRANCH','mnem','BCC'),('BRANCH','mnem','BMI'),('BRANCH','mnem','BPL'),
  ('STACK','mnem','PHA'),('STACK','mnem','PLA'),
  ('JUMP','mnem','JMP'),('JUMP','mnem','JSR'),('JUMP','mnem','RTS'),
  ('IMMEDIATE','mode','immediate'),('ZERO_PAGE','mode','zero_page'),('ABSOLUTE','mode','absolute'),('INDEX_X','mode','indexed_x'),('RELATIVE','mode','relative'),('IMPLIED','mode','implied');
REPLACE INTO rita_circuit (id,title,inputs,outputs,note) VALUES
  ('a2_g_pla','дешифратор команд PLA','A,B,C,D,E,F,G,H','FETCH,BRANCH,STACK','И-плоскость покрывает код, ИЛИ-плоскость поднимает управляющие линии');
REPLACE INTO rita_circuit_gate (circuit,ord,out,op,a,b) VALUES
  ('a2_g_pla',1,'NA','NOT','A',''),('a2_g_pla',2,'NF','NOT','F',''),
  ('a2_g_pla',3,'NG','NOT','G',''),('a2_g_pla',4,'NH','NOT','H',''),
  ('a2_g_pla',5,'FETCH','OR','A','NA'),('a2_g_pla',6,'EF','AND','E','NF'),
  ('a2_g_pla',7,'EFG','AND','EF','NG'),('a2_g_pla',8,'EFGH','AND','EFG','NH'),
  ('a2_g_pla',9,'BRANCH','AND','EFGH','D'),('a2_g_pla',10,'AE','AND','NA','E'),
  ('a2_g_pla',11,'AEF','AND','AE','NF'),('a2_g_pla',12,'AEFG','AND','AEF','NG'),
  ('a2_g_pla',13,'AEFGH','AND','AEFG','NH'),('a2_g_pla',14,'STACK','BUF','AEFGH','');
REPLACE INTO rita_circuit_formula (circuit,out,expr) VALUES
  ('a2_g_pla','FETCH','A|!A'),('a2_g_pla','BRANCH','D&E&!F&!G&!H'),
  ('a2_g_pla','STACK','!A&E&!F&!G&!H');

-- Точная проверочная плоскость двух классов команд по всем разрядам кода.
REPLACE INTO rita_circuit (id,title,inputs,outputs,note) VALUES
  ('a2_g_pla_lines','точные линии PLA','A,B,C,D,E,F,G,H','BRANCH,STACK','ветви и стек выделяются вентилями, а не арифметическим условием');
REPLACE INTO rita_circuit_gate (circuit,ord,out,op,a,b) VALUES
  ('a2_g_pla_lines',1,'NA','NOT','A',''),
  ('a2_g_pla_lines',2,'NB','NOT','B',''),
  ('a2_g_pla_lines',3,'NC','NOT','C',''),
  ('a2_g_pla_lines',4,'ND','NOT','D',''),
  ('a2_g_pla_lines',5,'NE','NOT','E',''),
  ('a2_g_pla_lines',6,'NF','NOT','F',''),
  ('a2_g_pla_lines',7,'NG','NOT','G',''),
  ('a2_g_pla_lines',8,'NH','NOT','H',''),
  ('a2_g_pla_lines',9,'DE','AND','D','NE'),
  ('a2_g_pla_lines',10,'DEF','AND','DE','NF'),
  ('a2_g_pla_lines',11,'DEFG','AND','DEF','NG'),
  ('a2_g_pla_lines',12,'DEFGH','AND','DEFG','NH'),
  ('a2_g_pla_lines',13,'ABAD','AND','A','NB'),
  ('a2_g_pla_lines',14,'ABADC','AND','ABAD','NC'),
  ('a2_g_pla_lines',15,'ABBC','AND','A','B'),
  ('a2_g_pla_lines',16,'ABBCC','AND','ABBC','C'),
  ('a2_g_pla_lines',17,'BAD','OR','ABADC','ABBCC'),
  ('a2_g_pla_lines',18,'GOOD','NOT','BAD',''),
  ('a2_g_pla_lines',19,'BRANCH','AND','DEFGH','GOOD'),
  ('a2_g_pla_lines',20,'NAD','AND','NA','B'),
  ('a2_g_pla_lines',21,'NADB','AND','NAD','ND'),
  ('a2_g_pla_lines',22,'NADBE','AND','NADB','E'),
  ('a2_g_pla_lines',23,'NADBEF','AND','NADBE','NF'),
  ('a2_g_pla_lines',24,'STACK0','AND','NADBEF','NG'),
  ('a2_g_pla_lines',25,'STACK','AND','STACK0','NH');
REPLACE INTO rita_circuit_formula (circuit,out,expr) VALUES
  ('a2_g_pla_lines','BRANCH','D&!E&!F&!G&!H&(!A|B|C)&(!A|!B|!C)'),
  ('a2_g_pla_lines','STACK','!A&B&!D&E&!F&!G&!H');
