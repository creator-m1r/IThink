-- Процессор мысли: архитектурные данные 6502, спецификация 40, §1.
CREATE TABLE IF NOT EXISTS rita_a2_reg (name TEXT PRIMARY KEY, val INTEGER);
CREATE TABLE IF NOT EXISTS rita_a2_regdef (name TEXT PRIMARY KEY, width INTEGER NOT NULL, meaning TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_flagdef (name TEXT PRIMARY KEY, bit INTEGER NOT NULL, pos INTEGER NOT NULL, meaning TEXT NOT NULL);
REPLACE INTO rita_a2_regdef (name, width, meaning) VALUES
  ('A', 8, 'Текущий предмет мысли: байт признаков; аккумулятор.'),
  ('X', 8, 'Указатель роли.'),
  ('Y', 8, 'Указатель позиции в цепочке.'),
  ('S', 8, 'Указатель стека подвопросов: уточнение и возврат к главному вопросу.'),
  ('PC', 16, 'Адрес шага программы рассуждения.'),
  ('P', 8, 'Флаги: N — отрицание; V — противоречие; бит 5 — резерв, сохраняется; B — остановка по команде; D — режим слов; I — не перебивать; Z — совпало или пусто; C — перенос или продолжение следствия.');
-- bit — номер аппаратного разряда, pos — позиция в строке со старшим слева.
REPLACE INTO rita_a2_flagdef (name, bit, pos, meaning) VALUES
  ('N', 7, 0, 'Отрицание.'),
  ('V', 6, 1, 'Противоречие: переполнение смысла.'),
  ('B', 4, 3, 'Остановка по команде.'),
  ('D', 3, 4, 'Режим: десятичный или режим слов.'),
  ('I', 2, 5, 'Прерывания запрещены: думаю, не перебивать.'),
  ('Z', 1, 6, 'Совпало или пусто.'),
  ('C', 0, 7, 'Перенос: следствие идёт дальше.');

CREATE TABLE IF NOT EXISTS rita_circuit (id VARCHAR(32) PRIMARY KEY, title TEXT NOT NULL, inputs TEXT NOT NULL, outputs TEXT NOT NULL, note TEXT NOT NULL DEFAULT '');
CREATE TABLE IF NOT EXISTS rita_circuit_gate (circuit VARCHAR(32) NOT NULL, ord INTEGER NOT NULL, out VARCHAR(24) NOT NULL, op VARCHAR(6) NOT NULL, a VARCHAR(24) NOT NULL, b VARCHAR(24) NOT NULL DEFAULT '', PRIMARY KEY (circuit, ord));
CREATE TABLE IF NOT EXISTS rita_circuit_formula (circuit VARCHAR(32) NOT NULL, out VARCHAR(24) NOT NULL, expr TEXT NOT NULL, PRIMARY KEY (circuit, out));
CREATE TABLE IF NOT EXISTS rita_a2_alu_op (name TEXT PRIMARY KEY, code TEXT NOT NULL, cmp INTEGER NOT NULL DEFAULT 0, meaning TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_alu_cache (circuit TEXT NOT NULL, op TEXT NOT NULL, a INTEGER NOT NULL, b INTEGER NOT NULL, carry INTEGER NOT NULL, val INTEGER NOT NULL, n INTEGER NOT NULL, z INTEGER NOT NULL, c INTEGER NOT NULL, v INTEGER NOT NULL, PRIMARY KEY (circuit, op, a, b, carry));
CREATE TABLE IF NOT EXISTS rita_a2_hex (digit TEXT PRIMARY KEY, val INTEGER NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_cpu_ext (code INTEGER PRIMARY KEY, mnem TEXT NOT NULL, mode TEXT NOT NULL, meaning TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_cpu_dialog (id TEXT PRIMARY KEY, text TEXT NOT NULL);
REPLACE INTO rita_a2_cpu_dialog (id, text) VALUES
  ('result', 'Процессор выполнил программу: A={a}, X={x}, Y={y}, шагов — {steps}, следующий адрес — {pc}. Трасса: {trace}.'),
  ('bad', 'Процессор не загрузил программу: проверь шестнадцатеричные разряды и адрес.');
REPLACE INTO rita_a2_cpu_ext (code, mnem, mode, meaning) VALUES
  (38, 'ROL', 'zero_page', 'вращение байта нулевой страницы влево через перенос'),
  (42, 'ROL', 'accumulator', 'вращение аккумулятора влево через перенос'),
  (64, 'RTI', 'implied', 'вернуться из обработчика прерывания'),
  (102, 'ROR', 'zero_page', 'вращение байта нулевой страницы вправо через перенос'),
  (106, 'ROR', 'accumulator', 'вращение аккумулятора вправо через перенос');
-- События прерываний хранятся тем же регистром, что и устройства; процессор только читает и сбрасывает их.
REPLACE INTO rita_a2_hex (digit, val) VALUES
  ('0',0),('1',1),('2',2),('3',3),('4',4),('5',5),('6',6),('7',7),('8',8),('9',9),
  ('A',10),('B',11),('C',12),('D',13),('E',14),('F',15);
REPLACE INTO rita_a2_alu_op (name, code, cmp, meaning) VALUES
  ('ADC', '000', 0, 'сложение с входным переносом'),
  ('AND', '001', 0, 'побитовое И'),
  ('ORA', '010', 0, 'побитовое ИЛИ'),
  ('EOR', '011', 0, 'побитовое исключающее ИЛИ'),
  ('ASL', '100', 0, 'сдвиг влево'),
  ('LSR', '101', 0, 'сдвиг вправо'),
  ('ROL', '110', 0, 'вращение влево через перенос'),
  ('ROR', '111', 0, 'вращение вправо через перенос'),
  ('CMP', '000', 1, 'сравнение вычитанием');
REPLACE INTO rita_circuit (id, title, inputs, outputs, note) VALUES
  ('a2_s_alu8', 'восьмиразрядное АЛУ процессора мысли', 'A0,A1,A2,A3,A4,A5,A6,A7,B0,B1,B2,B3,B4,B5,B6,B7,CI,CI_CMP,OP0,OP1,OP2,CMP,ZERO', 'R0,R1,R2,R3,R4,R5,R6,R7,CO,N,Z,C,V', 'АЛУ из полных сумматоров, вентилей и выбора операции; ворота разворачиваются a2c_gen_alu.');
REPLACE INTO rita_circuit (id, title, inputs, outputs, note) VALUES
  ('a2_s_dlatch', 'защёлка регистра процессора мысли', 'D,E,Q', 'Q', 'D — данные, E — разрешение EN, Q на входе — прежнее состояние; при E=0 сохраняет Q, при E=1 принимает D. Обратная связь Q; формула задаёт следующий устойчивый выход. Вход Q объявлен для перебора прежних состояний в bl_check; при обычном вызове ck_eval он передаётся через state.');
REPLACE INTO rita_circuit_gate (circuit, ord, out, op, a, b) VALUES
  ('a2_s_dlatch', 1, 'NE', 'NOT', 'E', ''),
  ('a2_s_dlatch', 2, 'LOAD', 'AND', 'E', 'D'),
  ('a2_s_dlatch', 3, 'HOLD', 'AND', 'NE', 'Q'),
  ('a2_s_dlatch', 4, 'Q', 'OR', 'LOAD', 'HOLD');
REPLACE INTO rita_circuit_formula (circuit, out, expr) VALUES
  ('a2_s_dlatch', 'Q', '(E&D)|(!E&Q)');
