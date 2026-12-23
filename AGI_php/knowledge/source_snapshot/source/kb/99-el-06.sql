-- Данные переноса обратной связи: согласованные наблюдения обновляют решение, выброс удерживается.
CREATE TABLE IF NOT EXISTS rita_el_idea (
  id VARCHAR(32) PRIMARY KEY,
  element TEXT NOT NULL,
  idea TEXT NOT NULL,
  transfer TEXT NOT NULL,
  applied TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_el_feedback (
  key VARCHAR(80) PRIMARY KEY,
  q INTEGER NOT NULL,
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
  ('a2_w_23', 'обратная связь', 'выход возвращается на вход мажоритарного элемента', 'два согласных наблюдения меняют решение, одиночный выброс его не меняет', 'el_feedback2 и a2_w_feedback2');
REPLACE INTO rita_circuit (id, title, inputs, outputs, note) VALUES
  ('a2_w_feedback2', 'стабилизатор обратной связи', 'A,B,Q', 'AGREE,Y', 'A и B — новые наблюдения, Q — прежнее решение; при расхождении удерживается Q');
REPLACE INTO rita_circuit_gate (circuit, ord, out, op, a, b) VALUES
  ('a2_w_feedback2', 1, 'AB', 'AND', 'A', 'B'),
  ('a2_w_feedback2', 2, 'AX', 'AND', 'A', 'Q'),
  ('a2_w_feedback2', 3, 'BQ', 'AND', 'B', 'Q'),
  ('a2_w_feedback2', 4, 'AGREE', 'XNOR', 'A', 'B'),
  ('a2_w_feedback2', 5, 'ABX', 'OR', 'AB', 'AX'),
  ('a2_w_feedback2', 6, 'Y', 'OR', 'ABX', 'BQ');
REPLACE INTO rita_circuit_formula (circuit, out, expr) VALUES
  ('a2_w_feedback2', 'AGREE', '!(A^B)'),
  ('a2_w_feedback2', 'Y', '(A&B)|(A&Q)|(B&Q)');
