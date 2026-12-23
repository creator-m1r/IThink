-- Секвенсор: ПЗУ переходов; коды состояний задают адрес, слева старший бит.
CREATE TABLE IF NOT EXISTS rita_a2_seq_machine (id VARCHAR(24) PRIMARY KEY, title TEXT NOT NULL, start TEXT NOT NULL, inputs TEXT NOT NULL, outputs TEXT NOT NULL, note TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_seq_state (machine VARCHAR(24) NOT NULL, state VARCHAR(32) NOT NULL, code VARCHAR(8) NOT NULL, PRIMARY KEY (machine, state), UNIQUE (machine, code));
CREATE TABLE IF NOT EXISTS rita_a2_seq_state_text (machine VARCHAR(24) NOT NULL, state VARCHAR(32) NOT NULL, label TEXT NOT NULL, PRIMARY KEY (machine, state));
CREATE TABLE IF NOT EXISTS rita_a2_seq (machine VARCHAR(24) NOT NULL, state VARCHAR(32) NOT NULL, mask VARCHAR(8) NOT NULL, new_state VARCHAR(32) NOT NULL, outs TEXT NOT NULL, PRIMARY KEY (machine, state, mask));
CREATE TABLE IF NOT EXISTS rita_a2_monitor_text (id VARCHAR(32) PRIMARY KEY, text TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_monitor_op (code INTEGER PRIMARY KEY, mnem VARCHAR(8) NOT NULL, mode VARCHAR(16) NOT NULL);
-- Шестнадцатеричные цифры — общая таблица rita_a2_hex (digit, val) дорожки s (99-a2-cpu.sql), одна схема на шине (D-617m).
CREATE TABLE IF NOT EXISTS rita_a2_hex (digit TEXT PRIMARY KEY, val INTEGER NOT NULL);
REPLACE INTO rita_a2_hex (digit, val) VALUES
  ('0',0),('1',1),('2',2),('3',3),('4',4),('5',5),('6',6),('7',7),('8',8),('9',9),('A',10),('B',11),('C',12),('D',13),('E',14),('F',15);
REPLACE INTO rita_a2_monitor_text (id, text) VALUES ('a2r.no_cpu', 'процессора нет');
REPLACE INTO rita_a2_monitor_text (id, text) VALUES
  ('a2r.why.empty', 'Журнал хода мысли для этой реплики пуст.'),
  ('a2r.why.header', 'Ход {turn} сессии {session} ({at}):'),
  ('a2r.why.item', '{module}: {note}'),
  ('a2r.why.error', '{module}: ошибка {error}');
REPLACE INTO rita_a2_monitor_text (id, text) VALUES
  ('a2r.report.header', 'Ход автомата «{title}»:');
REPLACE INTO rita_a2_monitor_text (id, text) VALUES
  ('a2r.report.line', 'такт {tick}: {state} → {next}, вход {ins}, выход {outs}, совпадение {matched}');
REPLACE INTO rita_a2_monitor_text (id, text) VALUES
  ('a2r.report.error', 'Отчёт не построен: {error}');
REPLACE INTO rita_a2_monitor_text (id, text) VALUES
  ('a2r.audit.header', 'Проверка автомата «{title}»: полное покрытие: {complete}'),
  ('a2r.audit.summary', 'Проверено адресов: {total}; непокрыто: {uncovered}; неоднозначно: {ambiguous}.'),
  ('a2r.audit.uncovered', 'Непокрытый адрес: состояние {state}, вход {input}.'),
  ('a2r.audit.ambiguous', 'Неоднозначный адрес: состояние {state}, вход {input}, причина {error}.'),
  ('a2r.audit.error', 'Проверка не построена: {error}');
REPLACE INTO rita_a2_monitor_text (id, text) VALUES
  ('a2r.report.yes', 'да'), ('a2r.report.no', 'нет');
REPLACE INTO rita_a2_monitor_text (id, text) VALUES
  ('a2r.logic.header', 'Проверка схемы автомата «{title}»: совпадает с ПЗУ: {same}'),
  ('a2r.logic.summary', 'Проверено комбинаций: {total}; расхождений: {count}.'),
  ('a2r.logic.mismatch', 'Расхождение: состояние {state}, вход {input}, выходы {outputs}.'),
  ('a2r.logic.error', 'Проверка схемы не построена: {error}');
REPLACE INTO rita_a2_monitor_op (code, mnem, mode) VALUES
  (0, 'BRK', 'impl'), (9, 'ORA', 'imm'), (32, 'JSR', 'abs'), (41, 'AND', 'imm'),
  (72, 'PHA', 'impl'), (104, 'PLA', 'impl'), (132, 'STY', 'zp'), (136, 'DEY', 'impl'),
  (141, 'STA', 'abs'), (162, 'LDX', 'imm'), (169, 'LDA', 'imm'), (232, 'INX', 'impl'),
  (234, 'NOP', 'impl'), (240, 'BEQ', 'rel'), (255, '???', '');
CREATE TABLE IF NOT EXISTS rita_circuit (id VARCHAR(32) PRIMARY KEY, title TEXT NOT NULL, inputs TEXT NOT NULL, outputs TEXT NOT NULL, note TEXT NOT NULL DEFAULT '');
CREATE TABLE IF NOT EXISTS rita_circuit_gate (circuit VARCHAR(32) NOT NULL, ord INTEGER NOT NULL, out VARCHAR(24) NOT NULL, op VARCHAR(6) NOT NULL, a VARCHAR(24) NOT NULL, b VARCHAR(24) NOT NULL DEFAULT '', PRIMARY KEY (circuit, ord));
CREATE TABLE IF NOT EXISTS rita_circuit_formula (circuit VARCHAR(32) NOT NULL, out VARCHAR(24) NOT NULL, expr TEXT NOT NULL, PRIMARY KEY (circuit, out));
REPLACE INTO rita_a2_seq_machine (id, title, start, inputs, outputs, note) VALUES
 ('dialog', 'ход разговора', 'wait', 'keyboard,understood,question', 'parse,reply,ask', 'Строб переводит ожидание в реплику; разбор ждёт понимания либо выдаёт уточняющий вопрос. Вопрос приоритетнее понимания. Нет перехода — держать состояние, выходы нулевые.'),
 ('disk2', 'поиск метки Disk II', 'p0', 'bit', 'mark', 'Учебный побитовый распознаватель метки 11010101 по принципу ПЗУ-секвенсора, не копия ПЗУ P6. Состояние — длина совпавшего префикса. После метки сохраняется суффикс 1 для перекрытия.');
REPLACE INTO rita_a2_seq_state (machine, state, code) VALUES
 ('dialog','wait','00'), ('dialog','utterance','01'), ('dialog','parse','10'), ('dialog','reply','11'),
 ('disk2','p0','000'), ('disk2','p1','001'), ('disk2','p2','010'), ('disk2','p3','011'),
  ('disk2','p4','100'), ('disk2','p5','101'), ('disk2','p6','110'), ('disk2','p7','111');
REPLACE INTO rita_a2_seq_state_text (machine, state, label) VALUES
  ('dialog','wait','ожидание'), ('dialog','utterance','реплика'), ('dialog','parse','разбор'), ('dialog','reply','ответ'),
  ('disk2','p0','начало'), ('disk2','p1','один бит'), ('disk2','p2','два бита'), ('disk2','p3','три бита'),
  ('disk2','p4','четыре бита'), ('disk2','p5','пять битов'), ('disk2','p6','шесть битов'), ('disk2','p7','семь битов');
REPLACE INTO rita_a2_seq (machine, state, mask, new_state, outs) VALUES
 ('dialog','wait','0xx','wait','000'), ('dialog','wait','1xx','utterance','000'),
 ('dialog','utterance','xxx','parse','100'),
 ('dialog','parse','x00','parse','000'), ('dialog','parse','x10','reply','010'),
 ('dialog','parse','xx1','reply','001'), ('dialog','reply','xxx','wait','000'),
 ('disk2','p0','0','p0','0'), ('disk2','p0','1','p1','0'),
 ('disk2','p1','0','p0','0'), ('disk2','p1','1','p2','0'),
 ('disk2','p2','0','p3','0'), ('disk2','p2','1','p2','0'),
 ('disk2','p3','0','p0','0'), ('disk2','p3','1','p4','0'),
 ('disk2','p4','0','p5','0'), ('disk2','p4','1','p2','0'),
 ('disk2','p5','0','p0','0'), ('disk2','p5','1','p6','0'),
 ('disk2','p6','0','p7','0'), ('disk2','p6','1','p2','0'),
 ('disk2','p7','0','p0','0'), ('disk2','p7','1','p1','1');

-- Ответы монитора для человека (D-624m): без английских меток, с подсказкой, что делать.
REPLACE INTO rita_a2_monitor_text (id, text) VALUES
  ('a2r.empty', 'Монитор ждёт команду: «0300» — показать байт, «0300.030F» — строку байтов, «0300: A9 01» — записать, «0300G» — запустить, «0300L» — разобрать, «R» — регистры.'),
  ('a2r.regs.empty', 'Регистры процессора мысли пусты: он ещё ничего не выполнял. Запиши программу («монитор: 0300: A9 05 00») и запусти её («монитор: 0300G»).'),
  ('a2r.regs.head', 'Регистры процессора мысли:');

