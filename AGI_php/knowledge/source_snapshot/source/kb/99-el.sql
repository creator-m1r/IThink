-- Перенос электрических идей в устойчивую трёхзначную логику Риты (дорожка w).
CREATE TABLE IF NOT EXISTS rita_el_idea (
  id VARCHAR(32) PRIMARY KEY,
  element TEXT NOT NULL,
  idea TEXT NOT NULL,
  transfer TEXT NOT NULL,
  applied TEXT NOT NULL
);
REPLACE INTO rita_el_idea (id, element, idea, transfer, applied) VALUES
  ('a2_w_01', 'три состояния выхода', 'ноль, единица и высокий импеданс', 'да, нет и не знаю; Z не подменяется нулём', 'el_gate3 и el_eval3'),
  ('a2_w_02', 'подтягивающий резистор', 'вход без сигнала получает уровень по умолчанию', 'правило если не сказано — заданное значение', 'el_pullup и rita_circuit_input'),
  ('a2_w_03', 'триггер Шмитта', 'два порога с гистерезисом', 'решение не меняется от малого колебания уверенности', 'el_schmitt и a2_w_schmitt'),
  ('a2_w_04', 'подавление дребезга', 'повторный импульс не создаёт новое событие', 'повтор одного факта подряд считается одним событием', 'el_debounce'),
  ('a2_w_05', 'сторожевой таймер', 'сброс после истечения времени без продвижения', 'зависшее рассуждение возвращает безопасное не знаю', 'el_watchdog'),
  ('a2_w_06', 'чётность', 'контрольный разряд блока', 'целостность знания проверяется при загрузке', 'контроль блоков ассемблера'),
  ('a2_w_07', 'контрольная сумма', 'сводная проверка блока данных', 'ошибка передачи не становится знанием', 'загрузка базы знаний'),
  ('a2_w_08', 'монтажное И', 'открытый коллектор притягивает общую линию к нулю', 'вето любого модуля запрещает общий ответ', 'a2_w_veto'),
  ('a2_w_09', 'шифратор и дешифратор', 'код выбирает одну линию', 'маршрутизация сигнала между слоями', 'выбор компетенции'),
  ('a2_w_10', 'сдвиговый регистр', 'окно последних сигналов сдвигается', 'последние события разговора образуют FIFO', 'контекст реплики'),
  ('a2_w_11', 'счётчик', 'цепочка триггеров считает импульсы', 'повторы и шаги считаются состояниями', 'ограничение рассуждения'),
  ('a2_w_12', 'гонка сигналов', 'два пути меняют выход в разное время', 'добавляется согласование, чтобы выбор не мигал', 'a2_w_consensus'),
  ('a2_w_13', 'сброс и обратная связь', 'начальное состояние и возврат сигнала', 'новый разговор начинается известно, уточнение стабилизирует решение', 'старт и уточнение мышления');

CREATE TABLE IF NOT EXISTS rita_circuit (
  id VARCHAR(32) PRIMARY KEY,
  title TEXT NOT NULL,
  inputs TEXT NOT NULL,
  outputs TEXT NOT NULL,
  note TEXT NOT NULL DEFAULT ''
);
CREATE TABLE IF NOT EXISTS rita_circuit_gate (
  circuit VARCHAR(32) NOT NULL,
  ord INTEGER NOT NULL,
  out VARCHAR(24) NOT NULL,
  op VARCHAR(6) NOT NULL,
  a VARCHAR(24) NOT NULL,
  b VARCHAR(24) NOT NULL DEFAULT '',
  PRIMARY KEY (circuit, ord)
);
CREATE TABLE IF NOT EXISTS rita_circuit_input (
  circuit VARCHAR(32) NOT NULL,
  name VARCHAR(24) NOT NULL,
  pullup VARCHAR(1) NOT NULL DEFAULT 'Z',
  PRIMARY KEY (circuit, name)
);
CREATE TABLE IF NOT EXISTS rita_circuit_formula (
  circuit VARCHAR(32) NOT NULL,
  out VARCHAR(24) NOT NULL,
  expr TEXT NOT NULL,
  PRIMARY KEY (circuit, out)
);
REPLACE INTO rita_circuit (id, title, inputs, outputs, note) VALUES
  ('a2_w_three_state', 'трёхзначный вентильный блок', 'A,B', 'AND3,OR3,NOT3,XOR3', 'Сигналы 0, 1 и Z; отсутствующий вход подтягивается к Z');
REPLACE INTO rita_circuit_input (circuit, name, pullup) VALUES
  ('a2_w_three_state', 'A', 'Z'), ('a2_w_three_state', 'B', 'Z');
REPLACE INTO rita_circuit_gate (circuit, ord, out, op, a, b) VALUES
  ('a2_w_three_state', 1, 'AND3', 'AND', 'A', 'B'),
  ('a2_w_three_state', 2, 'OR3', 'OR', 'A', 'B'),
  ('a2_w_three_state', 3, 'NOT3', 'NOT', 'A', ''),
  ('a2_w_three_state', 4, 'XOR3', 'XOR', 'A', 'B');

CREATE TABLE IF NOT EXISTS rita_el_state (
  name VARCHAR(80) PRIMARY KEY,
  state INTEGER NOT NULL,
  level INTEGER NOT NULL,
  at TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_el_debounce (
  key VARCHAR(80) PRIMARY KEY,
  value TEXT NOT NULL,
  at TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_el_watchdog (
  key VARCHAR(80) PRIMARY KEY,
  stalled INTEGER NOT NULL,
  at TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_el_shift (
  key VARCHAR(80) PRIMARY KEY,
  events TEXT NOT NULL,
  at TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_el_byte (
  symbol VARCHAR(8) PRIMARY KEY,
  bits VARCHAR(8) NOT NULL
);
REPLACE INTO rita_el_byte (symbol, bits) VALUES
  ('A', '01000001'), ('B', '01000010'), ('C', '01000011'),
  ('a', '01100001'), ('b', '01100010'), ('c', '01100011'),
  ('0', '00110000'), ('1', '00110001'), (' ', '00100000');
REPLACE INTO rita_el_idea (id, element, idea, transfer, applied) VALUES
  ('a2_w_14', 'триггер Шмитта', 'сравнение с двумя порогами и защёлка', 'решение включается и выключается на разных уровнях, малое колебание его не меняет', 'el_schmitt и a2_w_schmitt'),
  ('a2_w_15', 'подавление дребезга', 'последовательные одинаковые импульсы', 'одно значение подряд считается одним событием', 'el_debounce'),
  ('a2_w_16', 'сторожевой таймер', 'счёт шагов без продвижения и сброс', 'зависший ход возвращается в безопасное состояние', 'el_watchdog'),
  ('a2_w_17', 'чётность', 'исключающее или всех разрядов', 'контроль нечётного числа единиц в блоке знания', 'a2_w_parity'),
  ('a2_w_18', 'монтажное И', 'вето притягивает общую линию к нулю', 'отказ любого модуля запрещает общий ответ', 'a2_w_veto'),
  ('a2_w_19', 'гонка сигналов', 'решение большинства трёх путей', 'консенсус не даёт выходу мигать при смене одного входа', 'a2_w_consensus'),
  ('a2_w_20', 'статическая гонка', 'соседние наборы покрыты разными импликантами', 'терм согласования сохраняет выбор при смене одного входа', 'el_hazard'),
  ('a2_w_21', 'сброс при включении', 'состояние до первого сигнала неизвестно', 'известные защёлки начинают разговор выключенными', 'el_reset');
REPLACE INTO rita_circuit (id, title, inputs, outputs, note) VALUES
  ('a2_w_schmitt', 'триггер Шмитта', 'S,R', 'Q,QN', 'S — порог включения, R — порог выключения; компараторы подают их на RS-защёлку'),
  ('a2_w_parity', 'проверка чётности', 'A,B,C,D', 'P', 'P истинно при нечётном числе единичных входов'),
  ('a2_w_veto', 'монтажное вето', 'A,V', 'OK', 'A — общее согласие, V — сигнал вето; вето любого модуля снимает общий допуск'),
  ('a2_w_consensus', 'устойчивый консенсус', 'A,B,C', 'STABLE', 'Большинство двух из трёх подавляет одиночный выброс');
REPLACE INTO rita_circuit (id, title, inputs, outputs, note) VALUES
  ('a2_w_parity8', 'чётность байта', 'A,B,C,D,E,F,G,H', 'P', 'XOR-цепочка восьми разрядов байта'),
  ('a2_w_xor8', 'XOR двух байтов', 'A,B,C,D,E,F,G,H,I,J,K,L,M,N,O,P', 'Q,R,S,T,U,V,W,X', 'Побитовая XOR-схема контрольной суммы');
REPLACE INTO rita_circuit_gate (circuit, ord, out, op, a, b) VALUES
  ('a2_w_schmitt', 1, 'Q', 'NOR', 'R', 'QN'),
  ('a2_w_schmitt', 2, 'QN', 'NOR', 'S', 'Q'),
  ('a2_w_parity', 1, 'AB', 'XOR', 'A', 'B'),
  ('a2_w_parity', 2, 'ABC', 'XOR', 'AB', 'C'),
  ('a2_w_parity', 3, 'P', 'XOR', 'ABC', 'D'),
  ('a2_w_veto', 1, 'NV', 'NOT', 'V', ''),
  ('a2_w_veto', 2, 'OK', 'AND', 'A', 'NV'),
  ('a2_w_consensus', 1, 'AB', 'AND', 'A', 'B'),
  ('a2_w_consensus', 2, 'AC', 'AND', 'A', 'C'),
  ('a2_w_consensus', 3, 'BC', 'AND', 'B', 'C'),
  ('a2_w_consensus', 4, 'STABLE', 'OR', 'AB', 'AC'),
  ('a2_w_consensus', 5, 'STABLE', 'OR', 'STABLE', 'BC');
REPLACE INTO rita_circuit_gate (circuit, ord, out, op, a, b) VALUES
  ('a2_w_parity8', 1, 'X1', 'XOR', 'A', 'B'),
  ('a2_w_parity8', 2, 'X2', 'XOR', 'X1', 'C'),
  ('a2_w_parity8', 3, 'X3', 'XOR', 'X2', 'D'),
  ('a2_w_parity8', 4, 'X4', 'XOR', 'X3', 'E'),
  ('a2_w_parity8', 5, 'X5', 'XOR', 'X4', 'F'),
  ('a2_w_parity8', 6, 'X6', 'XOR', 'X5', 'G'),
  ('a2_w_parity8', 7, 'X7', 'XOR', 'X6', 'H'),
  ('a2_w_parity8', 8, 'P', 'BUF', 'X7', ''),
  ('a2_w_xor8', 1, 'Q', 'XOR', 'A', 'I'),
  ('a2_w_xor8', 2, 'R', 'XOR', 'B', 'J'),
  ('a2_w_xor8', 3, 'S', 'XOR', 'C', 'K'),
  ('a2_w_xor8', 4, 'T', 'XOR', 'D', 'L'),
  ('a2_w_xor8', 5, 'U', 'XOR', 'E', 'M'),
  ('a2_w_xor8', 6, 'V', 'XOR', 'F', 'N'),
  ('a2_w_xor8', 7, 'W', 'XOR', 'G', 'O'),
  ('a2_w_xor8', 8, 'X', 'XOR', 'H', 'P');
REPLACE INTO rita_circuit_formula (circuit, out, expr) VALUES
  ('a2_w_schmitt', 'Q', '!(R|QN)'),
  ('a2_w_schmitt', 'QN', '!(S|Q)'),
  ('a2_w_parity', 'P', 'A^B^C^D'),
  ('a2_w_veto', 'OK', 'A&!V'),
  ('a2_w_consensus', 'STABLE', '(A&B)|(A&C)|(B&C)');
REPLACE INTO rita_circuit_formula (circuit, out, expr) VALUES
  ('a2_w_parity8', 'P', 'A^B^C^D^E^F^G^H'),
  ('a2_w_xor8', 'Q', 'A^I'), ('a2_w_xor8', 'R', 'B^J'),
  ('a2_w_xor8', 'S', 'C^K'), ('a2_w_xor8', 'T', 'D^L'),
  ('a2_w_xor8', 'U', 'E^M'), ('a2_w_xor8', 'V', 'F^N'),
  ('a2_w_xor8', 'W', 'G^O'), ('a2_w_xor8', 'X', 'H^P');
