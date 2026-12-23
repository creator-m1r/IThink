-- Схемы логики Риты по образцу ранних компьютеров (D-613m): схема — данные (перечень элементов и проводов, как
-- принципиальная схема), вычисление — шифр Rita/learn/mind/92-circuit.cipher (элементы И, ИЛИ, НЕ, И-НЕ, ИЛИ-НЕ,
-- Исключающее ИЛИ и его отрицание; сигналы проходят по элементам, пока не устоятся — так работают и триггеры с обратной связью).
CREATE TABLE IF NOT EXISTS rita_circuit (id VARCHAR(32) PRIMARY KEY, title TEXT NOT NULL, inputs TEXT NOT NULL, outputs TEXT NOT NULL, note TEXT NOT NULL DEFAULT '');
CREATE TABLE IF NOT EXISTS rita_circuit_gate (circuit VARCHAR(32) NOT NULL, ord INTEGER NOT NULL, out VARCHAR(24) NOT NULL, op VARCHAR(6) NOT NULL, a VARCHAR(24) NOT NULL, b VARCHAR(24) NOT NULL DEFAULT '', PRIMARY KEY (circuit, ord));
DELETE FROM rita_circuit WHERE id NOT LIKE 'a2_%'; DELETE FROM rita_circuit_gate WHERE circuit NOT LIKE 'a2_%';
INSERT INTO rita_circuit (id, title, inputs, outputs, note) VALUES
  ('mind_arbiter', 'арбитр шины ответа', 'K,U,F,C,H', 'TAKE,ASK', 'по флагам хода: TAKE — лучший кандидат модуля заменяет ответ (кандидат есть и ответа нет или кандидат уверен), ASK — ни ответа, ни кандидатов (D-617m)'),
  ('half_adder', 'полусумматор', 'A,B', 'S,C', 'сумма — Исключающее ИЛИ, перенос — И; основа сложения в АЛУ'),
  ('full_adder', 'полный сумматор', 'A,B,CI', 'S,CO', 'два полусумматора и ИЛИ переносов; цепочка из них — сумматор слова'),
  ('mux2', 'мультиплексор 2 в 1', 'D0,D1,SEL', 'Y', 'выбор одного из двух сигналов управляющим сигналом'),
  ('decoder2', 'дешифратор 2 в 4', 'A0,A1', 'Y0,Y1,Y2,Y3', 'двоичный адрес → один из четырёх выходов; выбор ячейки памяти'),
  ('eq2', 'компаратор равенства 2 бит', 'A0,A1,B0,B1', 'EQ', 'отрицание Исключающего ИЛИ по разрядам и И'),
  ('priority4', 'шифратор приоритета 4 входа', 'I0,I1,I2,I3', 'S0,S1,S2,S3,NONE', 'первый поднятый вход по порядку; прерывания и выбор устройства'),
  ('sr_latch', 'RS-триггер на ИЛИ-НЕ', 'S,R', 'Q,QN', 'бит памяти: S — запомнить, R — сбросить; без сигналов держит состояние'),
  ('meaning_choose', 'выбор слоя предсказания по смыслу', 'O,A,C,H,E', 'SEL_O,SEL_A,SEL_C,SEL_H,SEL_P,SURE,CONFLICT', 'шифратор приоритета слоёв O, A, C, H, P + уверенность O ИЛИ (A И C И E) ИЛИ (A ИСКЛ-ИЛИ C) + противоречие НЕ O И A И C И НЕ E');
INSERT INTO rita_circuit_gate (circuit, ord, out, op, a, b) VALUES
  ('mind_arbiter', 1, 'UH', 'OR', 'U', 'H'), ('mind_arbiter', 2, 'TAKE', 'AND', 'C', 'UH'), ('mind_arbiter', 3, 'NC', 'NOT', 'C', ''), ('mind_arbiter', 4, 'ASK', 'AND', 'U', 'NC'),
  ('half_adder', 1, 'S', 'XOR', 'A', 'B'), ('half_adder', 2, 'C', 'AND', 'A', 'B'),
  ('full_adder', 1, 'X1', 'XOR', 'A', 'B'), ('full_adder', 2, 'S', 'XOR', 'X1', 'CI'), ('full_adder', 3, 'A1', 'AND', 'A', 'B'),
  ('full_adder', 4, 'A2', 'AND', 'X1', 'CI'), ('full_adder', 5, 'CO', 'OR', 'A1', 'A2'),
  ('mux2', 1, 'NS', 'NOT', 'SEL', ''), ('mux2', 2, 'P0', 'AND', 'D0', 'NS'), ('mux2', 3, 'P1', 'AND', 'D1', 'SEL'), ('mux2', 4, 'Y', 'OR', 'P0', 'P1'),
  ('decoder2', 1, 'N0', 'NOT', 'A0', ''), ('decoder2', 2, 'N1', 'NOT', 'A1', ''), ('decoder2', 3, 'Y0', 'AND', 'N0', 'N1'),
  ('decoder2', 4, 'Y1', 'AND', 'A0', 'N1'), ('decoder2', 5, 'Y2', 'AND', 'N0', 'A1'), ('decoder2', 6, 'Y3', 'AND', 'A0', 'A1'),
  ('eq2', 1, 'X0', 'XNOR', 'A0', 'B0'), ('eq2', 2, 'X1', 'XNOR', 'A1', 'B1'), ('eq2', 3, 'EQ', 'AND', 'X0', 'X1'),
  ('priority4', 1, 'S0', 'BUF', 'I0', ''), ('priority4', 2, 'N0', 'NOT', 'I0', ''), ('priority4', 3, 'S1', 'AND', 'N0', 'I1'),
  ('priority4', 4, 'N01', 'NOR', 'I0', 'I1'), ('priority4', 5, 'S2', 'AND', 'N01', 'I2'), ('priority4', 6, 'N2', 'NOT', 'I2', ''),
  ('priority4', 7, 'N012', 'AND', 'N01', 'N2'), ('priority4', 8, 'S3', 'AND', 'N012', 'I3'), ('priority4', 9, 'N3', 'NOT', 'I3', ''),
  ('priority4', 10, 'NONE', 'AND', 'N012', 'N3'),
  ('sr_latch', 1, 'Q', 'NOR', 'R', 'QN'), ('sr_latch', 2, 'QN', 'NOR', 'S', 'Q'),
  ('meaning_choose', 1, 'SEL_O', 'BUF', 'O', ''), ('meaning_choose', 2, 'NO', 'NOT', 'O', ''), ('meaning_choose', 3, 'SEL_A', 'AND', 'NO', 'A'),
  ('meaning_choose', 4, 'OA', 'OR', 'O', 'A'), ('meaning_choose', 5, 'NOA', 'NOT', 'OA', ''), ('meaning_choose', 6, 'SEL_C', 'AND', 'NOA', 'C'),
  ('meaning_choose', 7, 'OAC', 'OR', 'OA', 'C'), ('meaning_choose', 8, 'NOAC', 'NOT', 'OAC', ''), ('meaning_choose', 9, 'SEL_H', 'AND', 'NOAC', 'H'),
  ('meaning_choose', 10, 'NH', 'NOT', 'H', ''), ('meaning_choose', 11, 'SEL_P', 'AND', 'NOAC', 'NH'), ('meaning_choose', 12, 'AC', 'AND', 'A', 'C'),
  ('meaning_choose', 13, 'ACE', 'AND', 'AC', 'E'), ('meaning_choose', 14, 'ONE', 'XOR', 'A', 'C'), ('meaning_choose', 15, 'S1', 'OR', 'ACE', 'ONE'),
  ('meaning_choose', 16, 'SURE', 'OR', 'O', 'S1'), ('meaning_choose', 17, 'NE', 'NOT', 'E', ''), ('meaning_choose', 18, 'ACN', 'AND', 'AC', 'NE'),
  ('meaning_choose', 19, 'CONFLICT', 'AND', 'NO', 'ACN');
-- Файлы знаний применяются по алфавиту: этот — раньше 99-mind-dialog.sql, таблица реплик создаётся и здесь.
CREATE TABLE IF NOT EXISTS rita_talk_dialog_say (id VARCHAR(40) PRIMARY KEY, text TEXT NOT NULL);
INSERT OR REPLACE INTO rita_talk_dialog_say (id, text) VALUES
  ('circuit.result', 'Схема «{title}»: входы {in} → выходы {out}.'),
  ('circuit.none', 'Такой схемы нет. Есть: {list}.');

-- Булева алгебра (D-614m): выходы схемы формулами (A — переменная одной буквой; ! не, & и, | или, ^ исключающее или).
-- Шифр 93-boolean проверяет, что провода схемы равносильны формулам (таблица истинности), и упрощает формулы
-- (Квайн — Мак-Класки: склейка наборов, различающихся одним разрядом).
CREATE TABLE IF NOT EXISTS rita_circuit_formula (circuit VARCHAR(32) NOT NULL, out VARCHAR(24) NOT NULL, expr TEXT NOT NULL, PRIMARY KEY (circuit, out));
DELETE FROM rita_circuit_formula WHERE circuit NOT LIKE 'a2_%';
INSERT INTO rita_circuit_formula (circuit, out, expr) VALUES
  ('mind_arbiter', 'TAKE', 'C&(U|H)'), ('mind_arbiter', 'ASK', 'U&!C'),
  ('meaning_choose', 'SEL_O', 'O'), ('meaning_choose', 'SEL_A', '!O&A'), ('meaning_choose', 'SEL_C', '!(O|A)&C'),
  ('meaning_choose', 'SEL_H', '!(O|A|C)&H'), ('meaning_choose', 'SEL_P', '!(O|A|C)&!H'),
  ('meaning_choose', 'SURE', 'O|(A&C&E)|(A^C)'), ('meaning_choose', 'CONFLICT', '!O&A&C&!E'),
  ('half_adder', 'S', 'A^B'), ('half_adder', 'C', 'A&B');
INSERT OR REPLACE INTO rita_talk_dialog_say (id, text) VALUES
  ('bool.simple', 'Упрощённо: {simple}. Проверка таблицей истинности: {same}.'),
  ('bool.const', 'Формула {value} при любых значениях переменных.'),
  ('bool.equiv', 'Формулы {yes}равносильны (сверка по всем {n} наборам).'),
  ('bool.check', 'Схема «{title}»: {lines}.'),
  ('bool.bad', 'Не разобрала формулу: переменные — по одной букве, знаки: не, и, или, исключающее или, скобки.');

-- Арбитр решения (D-638m, теория решений Э5, план D-630m §10): флаги N1 — один недоминируемый, S — найден
-- удовлетворительный (или выбор по правилу), INV — выбор устойчив, ZE — есть существенная пустая клетка, W — сработал
-- сторож, BEST — есть лучший из увиденных, NF — допустимых нет. DECIDE = (N1 ∨ S) ∧ INV ∧ ¬ZE; ASK = ZE ∨ (W ∧ ¬BEST);
-- LOWER = W ∧ ¬S ∧ BEST; BLOCK = NF. Вычисляет ck_eval (шифр 92-circuit), читает dt_arbiter (99-decidetalk).
INSERT INTO rita_circuit (id, title, inputs, outputs, note) VALUES
  ('decide_arbiter', 'арбитр решения', 'N1,S,INV,ZE,W,BEST,NF', 'DECIDE,ASK,LOWER,BLOCK', 'теория решений: ответить выбором, спросить, предложить снизить требование, сказать, что допустимых нет (D-638m)');
INSERT INTO rita_circuit_gate (circuit, ord, out, op, a, b) VALUES
  ('decide_arbiter', 1, 'NS', 'OR', 'N1', 'S'), ('decide_arbiter', 2, 'NZE', 'NOT', 'ZE', ''), ('decide_arbiter', 3, 'D1', 'AND', 'NS', 'INV'),
  ('decide_arbiter', 4, 'DECIDE', 'AND', 'D1', 'NZE'), ('decide_arbiter', 5, 'NB', 'NOT', 'BEST', ''), ('decide_arbiter', 6, 'WNB', 'AND', 'W', 'NB'),
  ('decide_arbiter', 7, 'ASK', 'OR', 'ZE', 'WNB'), ('decide_arbiter', 8, 'NSS', 'NOT', 'S', ''), ('decide_arbiter', 9, 'L1', 'AND', 'W', 'NSS'),
  ('decide_arbiter', 10, 'LOWER', 'AND', 'L1', 'BEST'), ('decide_arbiter', 11, 'BLOCK', 'BUF', 'NF', '');
