-- Трехразрядный счетчик: перенос от младшего T-триггера к старшим задан вентилями.
CREATE TABLE IF NOT EXISTS rita_el_idea (
  id VARCHAR(32) PRIMARY KEY,
  element TEXT NOT NULL,
  idea TEXT NOT NULL,
  transfer TEXT NOT NULL,
  applied TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_el_counter3 (
  key VARCHAR(80) PRIMARY KEY,
  q0 INTEGER NOT NULL,
  q1 INTEGER NOT NULL,
  q2 INTEGER NOT NULL,
  at TEXT NOT NULL
);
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
CREATE TABLE IF NOT EXISTS rita_circuit_formula (
  circuit VARCHAR(32) NOT NULL,
  out VARCHAR(24) NOT NULL,
  expr TEXT NOT NULL,
  PRIMARY KEY (circuit, out)
);
REPLACE INTO rita_el_idea (id, element, idea, transfer, applied) VALUES
  ('a2_w_27', 'счетчик на трех триггерах', 'цепочка T-триггеров передает перенос только после полного цикла младших разрядов', 'счет шагов и повторов рассуждения расширяется до восьми состояний без арифметики решения', 'el_counter3 и a2_w_counter3');
REPLACE INTO rita_circuit (id, title, inputs, outputs, note) VALUES
  ('a2_w_counter3', 'трехразрядный счетчик', 'T,A,B,C', 'D,E,F', 'T — импульс; A, B, C — состояния триггеров от младшего к старшему; при T=0 все разряды удерживаются');
REPLACE INTO rita_circuit_gate (circuit, ord, out, op, a, b) VALUES
  ('a2_w_counter3', 1, 'D', 'XOR', 'T', 'A'),
  ('a2_w_counter3', 2, 'K0', 'AND', 'T', 'A'),
  ('a2_w_counter3', 3, 'E', 'XOR', 'B', 'K0'),
  ('a2_w_counter3', 4, 'K1', 'AND', 'K0', 'B'),
  ('a2_w_counter3', 5, 'F', 'XOR', 'C', 'K1');
REPLACE INTO rita_circuit_formula (circuit, out, expr) VALUES
  ('a2_w_counter3', 'D', 'T^A'),
  ('a2_w_counter3', 'E', 'B^(T&A)'),
  ('a2_w_counter3', 'F', 'C^((T&A)&B)');
