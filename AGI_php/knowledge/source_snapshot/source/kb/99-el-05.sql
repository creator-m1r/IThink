-- Счётчик дорожки w: два T-триггера и перенос через вентильную схему.
CREATE TABLE IF NOT EXISTS rita_el_idea (
  id VARCHAR(32) PRIMARY KEY,
  element TEXT NOT NULL,
  idea TEXT NOT NULL,
  transfer TEXT NOT NULL,
  applied TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_el_counter (
  key VARCHAR(80) PRIMARY KEY,
  q0 INTEGER NOT NULL,
  q1 INTEGER NOT NULL,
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
  ('a2_w_22', 'счётчик на триггерах', 'цепочка T-триггеров меняет состояние на каждом импульсе', 'повторы и шаги рассуждения считаются состояниями, без арифметики решения', 'el_counter2 и a2_w_counter2');
REPLACE INTO rita_circuit (id, title, inputs, outputs, note) VALUES
  ('a2_w_counter2', 'двухразрядный счётчик', 'T,A,B', 'D,E', 'T — импульс; A и B — состояния триггеров; при T=0 оба разряда удерживаются');
REPLACE INTO rita_circuit_gate (circuit, ord, out, op, a, b) VALUES
  ('a2_w_counter2', 1, 'D', 'XOR', 'T', 'A'),
  ('a2_w_counter2', 2, 'C', 'AND', 'T', 'A'),
  ('a2_w_counter2', 3, 'E', 'XOR', 'B', 'C');
REPLACE INTO rita_circuit_formula (circuit, out, expr) VALUES
  ('a2_w_counter2', 'D', 'T^A'),
  ('a2_w_counter2', 'E', 'B^(T&A)');
