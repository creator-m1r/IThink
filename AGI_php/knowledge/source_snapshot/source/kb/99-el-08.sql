-- Трёхзначный консенсус: безопасное большинство для наблюдений 0, 1 и Z.
CREATE TABLE IF NOT EXISTS rita_el_idea (
  id VARCHAR(32) PRIMARY KEY,
  element TEXT NOT NULL,
  idea TEXT NOT NULL,
  transfer TEXT NOT NULL,
  applied TEXT NOT NULL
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
  ('a2_w_25', 'консенсус трёх состояний', 'две совпавшие линии принимают значение, конфликт и одиночное знание не подменяются решением', 'безопасное большинство соединяет независимые наблюдения перед сторожем или арбитром; Z сохраняется при отсутствии пары', 'el_consensus3 и a2_w_consensus3');
REPLACE INTO rita_circuit (id, title, inputs, outputs, note) VALUES
  ('a2_w_consensus3', 'безопасный консенсус', 'A,B,C', 'Y', 'Для известных входов Y=(A&B)|(A&C)|(B&C); трёхзначный исполнитель сохраняет Z при конфликте или нехватке пары.');
REPLACE INTO rita_circuit_gate (circuit, ord, out, op, a, b) VALUES
  ('a2_w_consensus3', 1, 'AB', 'AND', 'A', 'B'),
  ('a2_w_consensus3', 2, 'AC', 'AND', 'A', 'C'),
  ('a2_w_consensus3', 3, 'BC', 'AND', 'B', 'C'),
  ('a2_w_consensus3', 4, 'ABAC', 'OR', 'AB', 'AC'),
  ('a2_w_consensus3', 5, 'Y', 'OR', 'ABAC', 'BC');
REPLACE INTO rita_circuit_formula (circuit, out, expr) VALUES
  ('a2_w_consensus3', 'Y', '(A&B)|(A&C)|(B&C)');
