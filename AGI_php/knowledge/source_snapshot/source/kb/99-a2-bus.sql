-- Карта адресов шины Риты. Границы включены, пустая память читается как ноль.
CREATE TABLE IF NOT EXISTS rita_a2_mem (addr INTEGER PRIMARY KEY, val INTEGER);
CREATE TABLE IF NOT EXISTS rita_a2_reg (name TEXT PRIMARY KEY, val INTEGER);
CREATE TABLE IF NOT EXISTS rita_a2_map (lo INTEGER PRIMARY KEY, hi INTEGER NOT NULL, name VARCHAR(32) NOT NULL, meaning TEXT NOT NULL, rom INTEGER NOT NULL, writable INTEGER NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_zp (addr INTEGER PRIMARY KEY, name VARCHAR(32) NOT NULL, meaning TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_region (selector VARCHAR(8) PRIMARY KEY, name VARCHAR(32) NOT NULL, meaning TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_text_char (val INTEGER PRIMARY KEY, symbol TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_bank_slot (bank INTEGER PRIMARY KEY, name VARCHAR(32) NOT NULL, meaning TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_phase (phase VARCHAR(8) PRIMARY KEY, name VARCHAR(32) NOT NULL, meaning TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_phase_state (name TEXT PRIMARY KEY, val INTEGER NOT NULL);
REPLACE INTO rita_a2_map (lo, hi, name, meaning, rom, writable) VALUES
  (0, 255, 'zp', 'Нулевая страница: горячие регистры разговора', 0, 1),
  (256, 511, 'stack', 'Стек подвопросов и возврат к главному вопросу', 0, 1),
  (512, 1023, 'reserved_low', 'Резерв между стеком и текстовой страницей', 0, 0),
  (1024, 2047, 'text', 'Буфер ответа: текстовая страница', 0, 1),
  (2048, 49151, 'ram', 'Рабочая память рассуждения', 0, 1),
  (49152, 49407, 'io', 'Ввод-вывод и мягкие переключатели', 0, 1),
  (49408, 51199, 'slots', 'ПЗУ карт-компетенций слотов от первого до седьмого', 1, 0),
  (51200, 53247, 'reserved_expansion', 'Резерв расширения карт', 0, 0),
  (53248, 63487, 'kernel', 'Неизменяемое ядро правил', 1, 0),
  (63488, 65529, 'monitor', 'Монитор: просмотр памяти, запуск и разбор', 1, 0),
  (65530, 65535, 'vectors', 'Векторы прерываний: немаскируемое, сброс, маскируемое', 1, 0);
REPLACE INTO rita_a2_zp (addr, name, meaning) VALUES
  (0, 'topic', 'Тема разговора: байт-идентификатор или указатель'),
  (1, 'partner', 'Собеседник: байт-идентификатор или указатель'),
  (2, 'last_object', 'Последний предмет: байт-идентификатор или указатель'),
  (3, 'register', 'Регистр обращения: ты или вы');
REPLACE INTO rita_a2_region (selector, name, meaning) VALUES
  ('Y0', 'low', 'Нижняя шестнадцатая часть адресной карты'),
  ('Y1', 'low_1', 'Вторая шестнадцатая часть адресной карты'),
  ('Y2', 'low_2', 'Третья шестнадцатая часть адресной карты'),
  ('Y3', 'low_3', 'Четвёртая шестнадцатая часть адресной карты'),
  ('Y4', 'low_4', 'Пятая шестнадцатая часть адресной карты'),
  ('Y5', 'low_5', 'Шестая шестнадцатая часть адресной карты'),
  ('Y6', 'low_6', 'Седьмая шестнадцатая часть адресной карты'),
  ('Y7', 'low_7', 'Восьмая шестнадцатая часть адресной карты'),
  ('Y8', 'high_0', 'Девятая шестнадцатая часть адресной карты'),
  ('Y9', 'high_1', 'Десятая шестнадцатая часть адресной карты'),
  ('Y10', 'high_2', 'Одиннадцатая шестнадцатая часть адресной карты'),
  ('Y11', 'high_3', 'Двенадцатая шестнадцатая часть адресной карты'),
  ('Y12', 'io', 'Ввод-вывод и слоты'),
  ('Y13', 'kernel', 'Ядро правил'),
  ('Y14', 'kernel_2', 'Продолжение ядра правил'),
  ('Y15', 'monitor', 'Монитор и векторы');
REPLACE INTO rita_a2_text_char (val, symbol) VALUES
  (10, char(10)), (13, char(13)), (32, ' '), (33, '!'), (34, char(34)), (35, '#'), (36, '$'), (37, '%'), (38, '&'), (39, char(39)), (40, '('), (41, ')'), (42, '*'), (43, '+'), (44, ','), (45, '-'), (46, '.'), (47, '/'),
  (48, '0'), (49, '1'), (50, '2'), (51, '3'), (52, '4'), (53, '5'), (54, '6'), (55, '7'), (56, '8'), (57, '9'), (58, ':'), (59, ';'), (60, '<'), (61, '='), (62, '>'), (63, '?'), (64, '@'),
  (65, 'A'), (66, 'B'), (67, 'C'), (68, 'D'), (69, 'E'), (70, 'F'), (71, 'G'), (72, 'H'), (73, 'I'), (74, 'J'), (75, 'K'), (76, 'L'), (77, 'M'), (78, 'N'), (79, 'O'), (80, 'P'), (81, 'Q'), (82, 'R'), (83, 'S'), (84, 'T'), (85, 'U'), (86, 'V'), (87, 'W'), (88, 'X'), (89, 'Y'), (90, 'Z'),
  (91, '['), (92, char(92)), (93, ']'), (94, '^'), (95, '_'), (96, '`'),
   (97, 'a'), (98, 'b'), (99, 'c'), (100, 'd'), (101, 'e'), (102, 'f'), (103, 'g'), (104, 'h'), (105, 'i'), (106, 'j'), (107, 'k'), (108, 'l'), (109, 'm'), (110, 'n'), (111, 'o'), (112, 'p'), (113, 'q'), (114, 'r'), (115, 's'), (116, 't'), (117, 'u'), (118, 'v'), (119, 'w'), (120, 'x'), (121, 'y'), (122, 'z'), (123, '{'), (124, '|'), (125, '}'), (126, '~');
REPLACE INTO rita_a2_bank_slot (bank, name, meaning) VALUES
  (1, 'learned_rules_1', 'Первый набор обученных правил поверх ядра'),
  (2, 'learned_rules_2', 'Второй независимый набор обученных правил поверх ядра');
REPLACE INTO rita_a2_phase (phase, name, meaning) VALUES
  ('phi1', 'thought', 'Фаза мысли: чтение адреса через общую шину'),
  ('phi0', 'background', 'Фоновая фаза: вывод буфера ответа без отдельного арбитра');
CREATE TABLE IF NOT EXISTS rita_circuit (id VARCHAR(32) PRIMARY KEY, title TEXT NOT NULL, inputs TEXT NOT NULL, outputs TEXT NOT NULL, note TEXT NOT NULL DEFAULT '');
CREATE TABLE IF NOT EXISTS rita_circuit_gate (circuit VARCHAR(32) NOT NULL, ord INTEGER NOT NULL, out VARCHAR(24) NOT NULL, op VARCHAR(6) NOT NULL, a VARCHAR(24) NOT NULL, b VARCHAR(24) NOT NULL DEFAULT '', PRIMARY KEY (circuit, ord));
CREATE TABLE IF NOT EXISTS rita_circuit_formula (circuit VARCHAR(32) NOT NULL, out VARCHAR(24) NOT NULL, expr TEXT NOT NULL, PRIMARY KEY (circuit, out));
REPLACE INTO rita_circuit (id, title, inputs, outputs, note) VALUES
  ('a2_t_compare', 'Адресный компаратор одного разряда', 'A,B,E,L', 'Q,T', 'Каскад от старшего разряда. E и L: равенство и меньше на предыдущих разрядах'),
  ('a2_t_region', 'Выбор области и защита ПЗУ', 'A,B,C,R,W', 'S,Y', 'A: ниже начала, B: ниже конца, C: равен концу, R: ПЗУ, W: запись разрешена'),
  ('a2_t_74ls138', 'Дешифратор адреса 74LS138', 'A,B,C,E1,E2,E3', 'Y0,Y1,Y2,Y3,Y4,Y5,Y6,Y7', 'Три адресных входа, один активный низкий выход: E1 разрешает, E2 и E3 запрещают');
REPLACE INTO rita_circuit_gate (circuit, ord, out, op, a, b) VALUES
  ('a2_t_compare', 1, 'X', 'XNOR', 'A', 'B'),
  ('a2_t_compare', 2, 'Q', 'AND', 'E', 'X'),
  ('a2_t_compare', 3, 'N', 'NOT', 'A', ''),
  ('a2_t_compare', 4, 'P', 'AND', 'N', 'B'),
  ('a2_t_compare', 5, 'G', 'AND', 'E', 'P'),
  ('a2_t_compare', 6, 'T', 'OR', 'L', 'G'),
  ('a2_t_region', 1, 'N', 'NOT', 'A', ''),
  ('a2_t_region', 2, 'H', 'OR', 'B', 'C'),
  ('a2_t_region', 3, 'S', 'AND', 'N', 'H'),
  ('a2_t_region', 4, 'Z', 'NOT', 'R', ''),
  ('a2_t_region', 5, 'P', 'AND', 'S', 'Z'),
  ('a2_t_region', 6, 'Y', 'AND', 'P', 'W'),
  ('a2_t_74ls138', 1, 'N2', 'NOT', 'E2', ''),
  ('a2_t_74ls138', 2, 'N3', 'NOT', 'E3', ''),
  ('a2_t_74ls138', 3, 'G0', 'AND', 'E1', 'N2'),
  ('a2_t_74ls138', 4, 'G', 'AND', 'G0', 'N3'),
  ('a2_t_74ls138', 5, 'NA', 'NOT', 'A', ''),
  ('a2_t_74ls138', 6, 'NB', 'NOT', 'B', ''),
  ('a2_t_74ls138', 7, 'NC', 'NOT', 'C', ''),
  ('a2_t_74ls138', 8, 'D0', 'AND', 'G', 'NC'),
  ('a2_t_74ls138', 9, 'D1', 'AND', 'D0', 'NB'),
  ('a2_t_74ls138', 10, 'D2', 'AND', 'D1', 'NA'),
  ('a2_t_74ls138', 11, 'Y0', 'NOT', 'D2', ''),
  ('a2_t_74ls138', 12, 'D3', 'AND', 'G', 'NC'),
  ('a2_t_74ls138', 13, 'D4', 'AND', 'D3', 'NB'),
  ('a2_t_74ls138', 14, 'D5', 'AND', 'D4', 'A'),
  ('a2_t_74ls138', 15, 'Y1', 'NOT', 'D5', ''),
  ('a2_t_74ls138', 16, 'D6', 'AND', 'G', 'NC'),
  ('a2_t_74ls138', 17, 'D7', 'AND', 'D6', 'B'),
  ('a2_t_74ls138', 18, 'D8', 'AND', 'D7', 'NA'),
  ('a2_t_74ls138', 19, 'Y2', 'NOT', 'D8', ''),
  ('a2_t_74ls138', 20, 'D9', 'AND', 'G', 'NC'),
  ('a2_t_74ls138', 21, 'D10', 'AND', 'D9', 'B'),
  ('a2_t_74ls138', 22, 'D11', 'AND', 'D10', 'A'),
  ('a2_t_74ls138', 23, 'Y3', 'NOT', 'D11', ''),
  ('a2_t_74ls138', 24, 'D12', 'AND', 'G', 'C'),
  ('a2_t_74ls138', 25, 'D13', 'AND', 'D12', 'NB'),
  ('a2_t_74ls138', 26, 'D14', 'AND', 'D13', 'NA'),
  ('a2_t_74ls138', 27, 'Y4', 'NOT', 'D14', ''),
  ('a2_t_74ls138', 28, 'D15', 'AND', 'G', 'C'),
  ('a2_t_74ls138', 29, 'D16', 'AND', 'D15', 'NB'),
  ('a2_t_74ls138', 30, 'D17', 'AND', 'D16', 'A'),
  ('a2_t_74ls138', 31, 'Y5', 'NOT', 'D17', ''),
  ('a2_t_74ls138', 32, 'D18', 'AND', 'G', 'C'),
  ('a2_t_74ls138', 33, 'D19', 'AND', 'D18', 'B'),
  ('a2_t_74ls138', 34, 'D20', 'AND', 'D19', 'NA'),
  ('a2_t_74ls138', 35, 'Y6', 'NOT', 'D20', ''),
  ('a2_t_74ls138', 36, 'D21', 'AND', 'G', 'C'),
  ('a2_t_74ls138', 37, 'D22', 'AND', 'D21', 'B'),
  ('a2_t_74ls138', 38, 'D23', 'AND', 'D22', 'A'),
  ('a2_t_74ls138', 39, 'Y7', 'NOT', 'D23', '');
REPLACE INTO rita_circuit_formula (circuit, out, expr) VALUES
  ('a2_t_compare', 'Q', 'E&!(A^B)'),
  ('a2_t_compare', 'T', 'L|(E&!A&B)'),
  ('a2_t_region', 'S', '!A&(B|C)'),
  ('a2_t_region', 'Y', '!A&(B|C)&!R&W'),
  ('a2_t_74ls138', 'Y0', 'E1&!E2&!E3&!C&!B&!A'),
  ('a2_t_74ls138', 'Y1', 'E1&!E2&!E3&!C&!B&A'),
  ('a2_t_74ls138', 'Y2', 'E1&!E2&!E3&!C&B&!A'),
  ('a2_t_74ls138', 'Y3', 'E1&!E2&!E3&!C&B&A'),
  ('a2_t_74ls138', 'Y4', 'E1&!E2&!E3&C&!B&!A'),
  ('a2_t_74ls138', 'Y5', 'E1&!E2&!E3&C&!B&A'),
  ('a2_t_74ls138', 'Y6', 'E1&!E2&!E3&C&B&!A'),
  ('a2_t_74ls138', 'Y7', 'E1&!E2&!E3&C&B&A');
REPLACE INTO rita_circuit (id, title, inputs, outputs, note) VALUES
  ('a2_t_138', 'Дешифратор 74LS138 три к восьми', 'A,B,C,G,H,K', 'Y0,Y1,Y2,Y3,Y4,Y5,Y6,Y7', 'G активен единицей, H и K активны нулём, выход выбранной линии активен нулём');
REPLACE INTO rita_circuit_gate (circuit, ord, out, op, a, b) VALUES
  ('a2_t_138', 1, 'NA', 'NOT', 'A', ''), ('a2_t_138', 2, 'NB', 'NOT', 'B', ''), ('a2_t_138', 3, 'NC', 'NOT', 'C', ''),
  ('a2_t_138', 4, 'NH', 'NOT', 'H', ''), ('a2_t_138', 5, 'NK', 'NOT', 'K', ''), ('a2_t_138', 6, 'E0', 'AND', 'G', 'NH'), ('a2_t_138', 7, 'E', 'AND', 'E0', 'NK'),
  ('a2_t_138', 8, 'D0', 'AND', 'E', 'NC'), ('a2_t_138', 9, 'D1', 'AND', 'D0', 'NB'), ('a2_t_138', 10, 'D2', 'AND', 'D1', 'NA'), ('a2_t_138', 11, 'Y0', 'NOT', 'D2', ''),
  ('a2_t_138', 12, 'D3', 'AND', 'E', 'NC'), ('a2_t_138', 13, 'D4', 'AND', 'D3', 'NB'), ('a2_t_138', 14, 'D5', 'AND', 'D4', 'A'), ('a2_t_138', 15, 'Y1', 'NOT', 'D5', ''),
  ('a2_t_138', 16, 'D6', 'AND', 'E', 'NC'), ('a2_t_138', 17, 'D7', 'AND', 'D6', 'B'), ('a2_t_138', 18, 'D8', 'AND', 'D7', 'NA'), ('a2_t_138', 19, 'Y2', 'NOT', 'D8', ''),
  ('a2_t_138', 20, 'D9', 'AND', 'E', 'NC'), ('a2_t_138', 21, 'D10', 'AND', 'D9', 'B'), ('a2_t_138', 22, 'D11', 'AND', 'D10', 'A'), ('a2_t_138', 23, 'Y3', 'NOT', 'D11', ''),
  ('a2_t_138', 24, 'D12', 'AND', 'E', 'C'), ('a2_t_138', 25, 'D13', 'AND', 'D12', 'NB'), ('a2_t_138', 26, 'D14', 'AND', 'D13', 'NA'), ('a2_t_138', 27, 'Y4', 'NOT', 'D14', ''),
  ('a2_t_138', 28, 'D15', 'AND', 'E', 'C'), ('a2_t_138', 29, 'D16', 'AND', 'D15', 'NB'), ('a2_t_138', 30, 'D17', 'AND', 'D16', 'A'), ('a2_t_138', 31, 'Y5', 'NOT', 'D17', ''),
  ('a2_t_138', 32, 'D18', 'AND', 'E', 'C'), ('a2_t_138', 33, 'D19', 'AND', 'D18', 'B'), ('a2_t_138', 34, 'D20', 'AND', 'D19', 'NA'), ('a2_t_138', 35, 'Y6', 'NOT', 'D20', ''),
  ('a2_t_138', 36, 'D21', 'AND', 'E', 'C'), ('a2_t_138', 37, 'D22', 'AND', 'D21', 'B'), ('a2_t_138', 38, 'D23', 'AND', 'D22', 'A'), ('a2_t_138', 39, 'Y7', 'NOT', 'D23', '');
REPLACE INTO rita_circuit_formula (circuit, out, expr) VALUES
  ('a2_t_138', 'Y0', '!(G&!H&!K&!C&!B&!A)'), ('a2_t_138', 'Y1', '!(G&!H&!K&!C&!B&A)'),
  ('a2_t_138', 'Y2', '!(G&!H&!K&!C&B&!A)'), ('a2_t_138', 'Y3', '!(G&!H&!K&!C&B&A)'),
  ('a2_t_138', 'Y4', '!(G&!H&!K&C&!B&!A)'), ('a2_t_138', 'Y5', '!(G&!H&!K&C&!B&A)'),
  ('a2_t_138', 'Y6', '!(G&!H&!K&C&B&!A)'), ('a2_t_138', 'Y7', '!(G&!H&!K&C&B&A)');
REPLACE INTO rita_circuit (id, title, inputs, outputs, note) VALUES
  ('a2_t_addrsel', 'Каскад выбора области A15 A14 A13 A12', 'A,B,C,G', 'Y0,Y1,Y2,Y3,Y4,Y5,Y6,Y7,Y8,Y9,Y10,Y11,Y12,Y13,Y14,Y15', 'A B C G соответствуют A15 A14 A13 A12, выбранный выход активен нулём');
REPLACE INTO rita_circuit_gate (circuit, ord, out, op, a, b) VALUES
  ('a2_t_addrsel', 1, 'NA', 'NOT', 'A', ''), ('a2_t_addrsel', 2, 'NB', 'NOT', 'B', ''), ('a2_t_addrsel', 3, 'NC', 'NOT', 'C', ''), ('a2_t_addrsel', 4, 'NG', 'NOT', 'G', '');
REPLACE INTO rita_circuit_gate (circuit, ord, out, op, a, b) VALUES
  ('a2_t_addrsel', 5, 'T0', 'AND', 'NA', 'NB'), ('a2_t_addrsel', 6, 'U0', 'AND', 'T0', 'NC'), ('a2_t_addrsel', 7, 'V0', 'AND', 'U0', 'NG'), ('a2_t_addrsel', 8, 'Y0', 'NOT', 'V0', ''),
  ('a2_t_addrsel', 9, 'T1', 'AND', 'NA', 'NB'), ('a2_t_addrsel', 10, 'U1', 'AND', 'T1', 'NC'), ('a2_t_addrsel', 11, 'V1', 'AND', 'U1', 'G'), ('a2_t_addrsel', 12, 'Y1', 'NOT', 'V1', ''),
  ('a2_t_addrsel', 13, 'T2', 'AND', 'NA', 'NB'), ('a2_t_addrsel', 14, 'U2', 'AND', 'T2', 'C'), ('a2_t_addrsel', 15, 'V2', 'AND', 'U2', 'NG'), ('a2_t_addrsel', 16, 'Y2', 'NOT', 'V2', ''),
  ('a2_t_addrsel', 17, 'T3', 'AND', 'NA', 'NB'), ('a2_t_addrsel', 18, 'U3', 'AND', 'T3', 'C'), ('a2_t_addrsel', 19, 'V3', 'AND', 'U3', 'G'), ('a2_t_addrsel', 20, 'Y3', 'NOT', 'V3', ''),
  ('a2_t_addrsel', 21, 'T4', 'AND', 'NA', 'B'), ('a2_t_addrsel', 22, 'U4', 'AND', 'T4', 'NC'), ('a2_t_addrsel', 23, 'V4', 'AND', 'U4', 'NG'), ('a2_t_addrsel', 24, 'Y4', 'NOT', 'V4', ''),
  ('a2_t_addrsel', 25, 'T5', 'AND', 'NA', 'B'), ('a2_t_addrsel', 26, 'U5', 'AND', 'T5', 'NC'), ('a2_t_addrsel', 27, 'V5', 'AND', 'U5', 'G'), ('a2_t_addrsel', 28, 'Y5', 'NOT', 'V5', ''),
  ('a2_t_addrsel', 29, 'T6', 'AND', 'NA', 'B'), ('a2_t_addrsel', 30, 'U6', 'AND', 'T6', 'C'), ('a2_t_addrsel', 31, 'V6', 'AND', 'U6', 'NG'), ('a2_t_addrsel', 32, 'Y6', 'NOT', 'V6', ''),
  ('a2_t_addrsel', 33, 'T7', 'AND', 'NA', 'B'), ('a2_t_addrsel', 34, 'U7', 'AND', 'T7', 'C'), ('a2_t_addrsel', 35, 'V7', 'AND', 'U7', 'G'), ('a2_t_addrsel', 36, 'Y7', 'NOT', 'V7', ''),
  ('a2_t_addrsel', 37, 'T8', 'AND', 'A', 'NB'), ('a2_t_addrsel', 38, 'U8', 'AND', 'T8', 'NC'), ('a2_t_addrsel', 39, 'V8', 'AND', 'U8', 'NG'), ('a2_t_addrsel', 40, 'Y8', 'NOT', 'V8', ''),
  ('a2_t_addrsel', 41, 'T9', 'AND', 'A', 'NB'), ('a2_t_addrsel', 42, 'U9', 'AND', 'T9', 'NC'), ('a2_t_addrsel', 43, 'V9', 'AND', 'U9', 'G'), ('a2_t_addrsel', 44, 'Y9', 'NOT', 'V9', ''),
  ('a2_t_addrsel', 45, 'T10', 'AND', 'A', 'NB'), ('a2_t_addrsel', 46, 'U10', 'AND', 'T10', 'C'), ('a2_t_addrsel', 47, 'V10', 'AND', 'U10', 'NG'), ('a2_t_addrsel', 48, 'Y10', 'NOT', 'V10', ''),
  ('a2_t_addrsel', 49, 'T11', 'AND', 'A', 'NB'), ('a2_t_addrsel', 50, 'U11', 'AND', 'T11', 'C'), ('a2_t_addrsel', 51, 'V11', 'AND', 'U11', 'G'), ('a2_t_addrsel', 52, 'Y11', 'NOT', 'V11', ''),
  ('a2_t_addrsel', 53, 'T12', 'AND', 'A', 'B'), ('a2_t_addrsel', 54, 'U12', 'AND', 'T12', 'NC'), ('a2_t_addrsel', 55, 'V12', 'AND', 'U12', 'NG'), ('a2_t_addrsel', 56, 'Y12', 'NOT', 'V12', ''),
  ('a2_t_addrsel', 57, 'T13', 'AND', 'A', 'B'), ('a2_t_addrsel', 58, 'U13', 'AND', 'T13', 'NC'), ('a2_t_addrsel', 59, 'V13', 'AND', 'U13', 'G'), ('a2_t_addrsel', 60, 'Y13', 'NOT', 'V13', ''),
  ('a2_t_addrsel', 61, 'T14', 'AND', 'A', 'B'), ('a2_t_addrsel', 62, 'U14', 'AND', 'T14', 'C'), ('a2_t_addrsel', 63, 'V14', 'AND', 'U14', 'NG'), ('a2_t_addrsel', 64, 'Y14', 'NOT', 'V14', ''),
  ('a2_t_addrsel', 65, 'T15', 'AND', 'A', 'B'), ('a2_t_addrsel', 66, 'U15', 'AND', 'T15', 'C'), ('a2_t_addrsel', 67, 'V15', 'AND', 'U15', 'G'), ('a2_t_addrsel', 68, 'Y15', 'NOT', 'V15', '');
REPLACE INTO rita_circuit_formula (circuit, out, expr) VALUES
  ('a2_t_addrsel', 'Y0', '!(!A&!B&!C&!G)'), ('a2_t_addrsel', 'Y1', '!(!A&!B&!C&G)'),
  ('a2_t_addrsel', 'Y2', '!(!A&!B&C&!G)'), ('a2_t_addrsel', 'Y3', '!(!A&!B&C&G)'),
  ('a2_t_addrsel', 'Y4', '!(!A&B&!C&!G)'), ('a2_t_addrsel', 'Y5', '!(!A&B&!C&G)'),
  ('a2_t_addrsel', 'Y6', '!(!A&B&C&!G)'), ('a2_t_addrsel', 'Y7', '!(!A&B&C&G)'),
  ('a2_t_addrsel', 'Y8', '!(A&!B&!C&!G)'), ('a2_t_addrsel', 'Y9', '!(A&!B&!C&G)'),
  ('a2_t_addrsel', 'Y10', '!(A&!B&C&!G)'), ('a2_t_addrsel', 'Y11', '!(A&!B&C&G)'),
  ('a2_t_addrsel', 'Y12', '!(A&B&!C&!G)'), ('a2_t_addrsel', 'Y13', '!(A&B&!C&G)'),
  ('a2_t_addrsel', 'Y14', '!(A&B&C&!G)'), ('a2_t_addrsel', 'Y15', '!(A&B&C&G)');
CREATE TABLE IF NOT EXISTS rita_a2_bank (name TEXT PRIMARY KEY, val INTEGER NOT NULL);
CREATE TABLE IF NOT EXISTS rita_a2_bank_mem (bank INTEGER NOT NULL, addr INTEGER NOT NULL, val INTEGER NOT NULL, PRIMARY KEY (bank, addr));
REPLACE INTO rita_circuit (id, title, inputs, outputs, note) VALUES
  ('a2_t_bank_enable', 'Разрешение Language Card', 'E,B', 'S', 'E разрешает overlay, B выбирает обученный банк поверх ROM');
REPLACE INTO rita_circuit_gate (circuit, ord, out, op, a, b) VALUES
  ('a2_t_bank_enable', 1, 'S', 'AND', 'E', 'B');
REPLACE INTO rita_circuit_formula (circuit, out, expr) VALUES
  ('a2_t_bank_enable', 'S', 'E&B');
REPLACE INTO rita_circuit (id, title, inputs, outputs, note) VALUES
  ('a2_t_phase', 'Двухфазный такт шины', 'P', 'THINK,BACKGROUND', 'P выбирает phi1, обратная линия выдаёт фоновую phi0');
REPLACE INTO rita_circuit_gate (circuit, ord, out, op, a, b) VALUES
  ('a2_t_phase', 1, 'THINK', 'BUF', 'P', ''),
  ('a2_t_phase', 2, 'NP', 'NOT', 'P', ''),
  ('a2_t_phase', 3, 'BACKGROUND', 'BUF', 'NP', '');
REPLACE INTO rita_circuit_formula (circuit, out, expr) VALUES
  ('a2_t_phase', 'THINK', 'P'),
  ('a2_t_phase', 'BACKGROUND', '!P');
CREATE TABLE IF NOT EXISTS rita_a2_phase (name TEXT PRIMARY KEY, val INTEGER NOT NULL);
REPLACE INTO rita_circuit (id, title, inputs, outputs, note) VALUES
  ('a2_t_phase_switch', 'Мягкий переключатель фазы', 'E,W,V,P', 'SET1,SET0', 'E и W разрешают запись, V задаёт phi1, P хранит прежнюю фазу');
REPLACE INTO rita_circuit_gate (circuit, ord, out, op, a, b) VALUES
  ('a2_t_phase_switch', 1, 'EW', 'AND', 'E', 'W'),
  ('a2_t_phase_switch', 2, 'NV', 'NOT', 'V', ''),
  ('a2_t_phase_switch', 3, 'SET1', 'AND', 'EW', 'V'),
  ('a2_t_phase_switch', 4, 'SET0', 'AND', 'EW', 'NV');
REPLACE INTO rita_circuit_formula (circuit, out, expr) VALUES
  ('a2_t_phase_switch', 'SET1', 'E&W&V'),
  ('a2_t_phase_switch', 'SET0', 'E&W&!V');
