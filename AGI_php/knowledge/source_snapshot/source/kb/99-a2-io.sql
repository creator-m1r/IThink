-- Устройства Apple II: адресные переключатели, клавиатура, слоты и прерывания.
CREATE TABLE IF NOT EXISTS rita_a2_mem (addr INTEGER PRIMARY KEY, val INTEGER);
CREATE TABLE IF NOT EXISTS rita_a2_reg (name TEXT PRIMARY KEY, val INTEGER);
CREATE TABLE IF NOT EXISTS rita_a2_switch (name VARCHAR(40) PRIMARY KEY, on_addr INTEGER NOT NULL, off_addr INTEGER NOT NULL, meaning TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_slot (slot INTEGER PRIMARY KEY, module VARCHAR(80) NOT NULL, signature_a INTEGER NOT NULL, signature_b INTEGER NOT NULL, handler VARCHAR(120) NOT NULL, meaning TEXT NOT NULL, base INTEGER NOT NULL, limit_addr INTEGER NOT NULL, enabled INTEGER NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_irq (kind VARCHAR(16) PRIMARY KEY, vector INTEGER NOT NULL, meaning TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_io_command (command TEXT PRIMARY KEY, reply TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_slot_command (command TEXT PRIMARY KEY, module VARCHAR(80) NOT NULL, reply TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_bank_port (addr INTEGER PRIMARY KEY, action VARCHAR(16) NOT NULL, value INTEGER NOT NULL, meaning TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_bank_status (enabled INTEGER PRIMARY KEY, word TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_io_mode_command (command TEXT PRIMARY KEY, reply TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS rita_circuit (id VARCHAR(32) PRIMARY KEY, title TEXT NOT NULL, inputs TEXT NOT NULL, outputs TEXT NOT NULL, note TEXT NOT NULL DEFAULT '');
CREATE TABLE IF NOT EXISTS rita_circuit_gate (circuit VARCHAR(32) NOT NULL, ord INTEGER NOT NULL, out VARCHAR(24) NOT NULL, op VARCHAR(6) NOT NULL, a VARCHAR(24) NOT NULL, b VARCHAR(24) NOT NULL DEFAULT '', PRIMARY KEY (circuit, ord));
CREATE TABLE IF NOT EXISTS rita_circuit_formula (circuit VARCHAR(32) NOT NULL, out VARCHAR(24) NOT NULL, expr TEXT NOT NULL, PRIMARY KEY (circuit, out));
REPLACE INTO rita_a2_switch (name, on_addr, off_addr, meaning) VALUES
  ('learn', 49232, 49233, 'Обучение включено или выключено'),
  ('address', 49234, 49235, 'Обращение на ты или вы'),
  ('kernel', 49236, 49237, 'Твёрдое ядро правил включено или выключено'),
  ('detail', 49238, 49239, 'Подробный или краткий ответ'),
  ('format', 49240, 49241, 'Текстовый или схематический ответ');
REPLACE INTO rita_a2_slot (slot, module, signature_a, signature_b, handler, meaning, base, limit_addr, enabled) VALUES
  (1, 'empty', 0, 0, '', 'Свободный слот расширения', 49408, 49535, 0),
  (2, 'speech', 162, 2, 'mind_speech_live.php:mSpIndirect', 'Карта преобразования речи', 49536, 49663, 1),
  (3, 'boolean', 162, 3, 'mind_boolean.php:mBlAsk', 'Карта булевой алгебры', 49664, 49791, 1),
  (4, 'schemes', 162, 4, 'mind_circuit.php:mCkAsk', 'Карта логических схем', 49792, 49919, 1),
  (5, 'books', 162, 5, 'mind_books_split.php:bkPlain', 'Карта чтения книг', 49920, 50047, 1),
  (6, 'meaning', 162, 6, 'mind_meaning_live.php:mMnObserve', 'Карта смысловой памяти', 50048, 50175, 1),
  (7, 'conversation', 162, 7, 'mind_dialog.php:mDialog', 'Карта разговора с высшим приоритетом', 50176, 50303, 1);
REPLACE INTO rita_a2_irq (kind, vector, meaning) VALUES
  ('nmi', 65530, 'Немаскируемое прерывание остановки'),
  ('reset', 65532, 'Сброс и начало нового разговора'),
  ('irq', 65534, 'Маскируемое прерывание новой реплики');
REPLACE INTO rita_a2_mem (addr, val) VALUES
  (65530, 0), (65531, 128),
  (65532, 0), (65533, 144),
  (65534, 0), (65535, 160);
REPLACE INTO rita_a2_io_command (command, reply) VALUES
  ('шина: прочитай c000', 'Ячейка клавиатуры $C000 = {value} (бит 7 — есть новая реплика).'),
  ('шина: карта памяти', 'Карта памяти Риты по образцу Apple II: {map}.'),
  ('шина: слоты', 'Компетенции в слотах расширения: {slots}.');
REPLACE INTO rita_a2_slot_command (command, module, reply) VALUES
  ('шина: компетенция boolean', 'boolean', 'шина: карта {module}, слот {slot}, обработчик {handler}'),
  ('шина: компетенция speech', 'speech', 'шина: карта {module}, слот {slot}, обработчик {handler}'),
  ('шина: компетенция schemes', 'schemes', 'шина: карта {module}, слот {slot}, обработчик {handler}'),
  ('шина: компетенция books', 'books', 'шина: карта {module}, слот {slot}, обработчик {handler}'),
  ('шина: компетенция meaning', 'meaning', 'шина: карта {module}, слот {slot}, обработчик {handler}'),
  ('шина: компетенция conversation', 'conversation', 'шина: карта {module}, слот {slot}, обработчик {handler}');
REPLACE INTO rita_a2_bank_port (addr, action, value, meaning) VALUES
  (49242, 'enable', 1, 'Включить overlay Language Card поверх ПЗУ'),
  (49243, 'disable', 0, 'Выключить overlay Language Card и вернуть ПЗУ'),
  (49244, 'select', 1, 'Выбрать первый набор обученных правил'),
  (49245, 'select', 2, 'Выбрать второй набор обученных правил');
REPLACE INTO rita_a2_bank_status (enabled, word) VALUES
  (0, 'выключена'), (1, 'включена');
REPLACE INTO rita_a2_io_command (command, reply) VALUES
  ('шина: карта обучения', 'шина: карта обучения {enabled}, банк {bank}');
REPLACE INTO rita_a2_io_mode_command (command, reply) VALUES
  ('шина: режимы', 'шина: режимы address={address}, detail={detail}, format={format}, kernel={kernel}, learn={learn}');
REPLACE INTO rita_circuit (id, title, inputs, outputs, note) VALUES
  ('a2_h_latch', 'RS-защёлка устройства', 'S,R', 'Q,QN', 'Память состояния мягкого переключателя'),
  ('a2_h_priority', 'Приоритет прерываний устройства', 'I0,I1,I2,I3', 'S0,S1,S2,S3,NONE', 'Старший вход выбирается первым'),
  ('a2_t_74ls138', 'Дешифратор адреса три к восьми', 'A,B,C,E1,E2,E3', 'Y0,Y1,Y2,Y3,Y4,Y5,Y6,Y7', 'Активный низкий выход выбранного банка');
REPLACE INTO rita_circuit_gate (circuit, ord, out, op, a, b) VALUES
  ('a2_h_latch', 1, 'Q', 'NOR', 'R', 'QN'),
  ('a2_h_latch', 2, 'QN', 'NOR', 'S', 'Q'),
  ('a2_h_priority', 1, 'S0', 'BUF', 'I0', ''),
  ('a2_h_priority', 2, 'N0', 'NOT', 'I0', ''),
  ('a2_h_priority', 3, 'S1', 'AND', 'N0', 'I1'),
  ('a2_h_priority', 4, 'N01', 'NOR', 'I0', 'I1'),
  ('a2_h_priority', 5, 'S2', 'AND', 'N01', 'I2'),
  ('a2_h_priority', 6, 'N2', 'NOT', 'I2', ''),
  ('a2_h_priority', 7, 'N012', 'AND', 'N01', 'N2'),
  ('a2_h_priority', 8, 'S3', 'AND', 'N012', 'I3'),
  ('a2_h_priority', 9, 'N3', 'NOT', 'I3', ''),
  ('a2_h_priority', 10, 'NONE', 'AND', 'N012', 'N3'),
  ('a2_t_74ls138', 1, 'NA', 'NOT', 'A', ''),
  ('a2_t_74ls138', 2, 'NB', 'NOT', 'B', ''),
  ('a2_t_74ls138', 3, 'NC', 'NOT', 'C', ''),
  ('a2_t_74ls138', 4, 'NE2', 'NOT', 'E2', ''),
  ('a2_t_74ls138', 5, 'NE3', 'NOT', 'E3', ''),
  ('a2_t_74ls138', 6, 'EN0', 'AND', 'E1', 'NE2'),
  ('a2_t_74ls138', 7, 'EN', 'AND', 'EN0', 'NE3'),
  ('a2_t_74ls138', 8, 'T0A', 'AND', 'EN', 'NA'),
  ('a2_t_74ls138', 9, 'T0B', 'AND', 'T0A', 'NB'),
  ('a2_t_74ls138', 10, 'T0', 'AND', 'T0B', 'NC'),
  ('a2_t_74ls138', 11, 'Y0', 'NOT', 'T0', ''),
  ('a2_t_74ls138', 12, 'T1A', 'AND', 'EN', 'NA'),
  ('a2_t_74ls138', 13, 'T1B', 'AND', 'T1A', 'NB'),
  ('a2_t_74ls138', 14, 'T1', 'AND', 'T1B', 'C'),
  ('a2_t_74ls138', 15, 'Y1', 'NOT', 'T1', ''),
  ('a2_t_74ls138', 16, 'T2A', 'AND', 'EN', 'NA'),
  ('a2_t_74ls138', 17, 'T2B', 'AND', 'T2A', 'B'),
  ('a2_t_74ls138', 18, 'T2', 'AND', 'T2B', 'NC'),
  ('a2_t_74ls138', 19, 'Y2', 'NOT', 'T2', ''),
  ('a2_t_74ls138', 20, 'T3A', 'AND', 'EN', 'NA'),
  ('a2_t_74ls138', 21, 'T3B', 'AND', 'T3A', 'B'),
  ('a2_t_74ls138', 22, 'T3', 'AND', 'T3B', 'C'),
  ('a2_t_74ls138', 23, 'Y3', 'NOT', 'T3', ''),
  ('a2_t_74ls138', 24, 'T4A', 'AND', 'EN', 'A'),
  ('a2_t_74ls138', 25, 'T4B', 'AND', 'T4A', 'NB'),
  ('a2_t_74ls138', 26, 'T4', 'AND', 'T4B', 'NC'),
  ('a2_t_74ls138', 27, 'Y4', 'NOT', 'T4', ''),
  ('a2_t_74ls138', 28, 'T5A', 'AND', 'EN', 'A'),
  ('a2_t_74ls138', 29, 'T5B', 'AND', 'T5A', 'NB'),
  ('a2_t_74ls138', 30, 'T5', 'AND', 'T5B', 'C'),
  ('a2_t_74ls138', 31, 'Y5', 'NOT', 'T5', ''),
  ('a2_t_74ls138', 32, 'T6A', 'AND', 'EN', 'A'),
  ('a2_t_74ls138', 33, 'T6B', 'AND', 'T6A', 'B'),
  ('a2_t_74ls138', 34, 'T6', 'AND', 'T6B', 'NC'),
  ('a2_t_74ls138', 35, 'Y6', 'NOT', 'T6', ''),
  ('a2_t_74ls138', 36, 'T7A', 'AND', 'EN', 'A'),
  ('a2_t_74ls138', 37, 'T7B', 'AND', 'T7A', 'B'),
  ('a2_t_74ls138', 38, 'T7', 'AND', 'T7B', 'C'),
  ('a2_t_74ls138', 39, 'Y7', 'NOT', 'T7', '');
REPLACE INTO rita_circuit_formula (circuit, out, expr) VALUES
  ('a2_h_priority', 'S0', 'I0'),
  ('a2_h_priority', 'S1', '!I0&I1'),
  ('a2_h_priority', 'S2', '!(I0|I1)&I2'),
  ('a2_h_priority', 'S3', '!(I0|I1|I2)&I3'),
  ('a2_h_priority', 'NONE', '!(I0|I1|I2|I3)');
