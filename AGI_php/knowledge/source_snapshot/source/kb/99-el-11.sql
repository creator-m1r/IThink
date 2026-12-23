-- Трехсостоянийный сторож не принимает неизвестный сигнал за продвижение.
CREATE TABLE IF NOT EXISTS rita_el_idea (
  id VARCHAR(32) PRIMARY KEY,
  element TEXT NOT NULL,
  idea TEXT NOT NULL,
  transfer TEXT NOT NULL,
  applied TEXT NOT NULL
);
REPLACE INTO rita_el_idea (id, element, idea, transfer, applied) VALUES
  ('a2_w_28', 'трехсостоянийный сторож', 'неизвестный сигнал не считается подтвержденным продвижением и сохраняется до таймаута', 'рассуждение не продолжает опасный ход по неопределенному импульсу, а возвращается в безопасное состояние', 'el_watchdog3 и a2_w_watchdog3');

CREATE TABLE IF NOT EXISTS rita_el_watchdog3 (
  key VARCHAR(80) PRIMARY KEY,
  stalled INTEGER NOT NULL,
  signal VARCHAR(1) NOT NULL,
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
REPLACE INTO rita_circuit (id, title, inputs, outputs, note) VALUES
  ('a2_w_watchdog3', 'трехсостоянийный сторож', 'P,T', 'TRIP,SAFE', 'P — подтвержденное продвижение; T — истекший лимит; отсутствие P или T ведет к TRIP');
REPLACE INTO rita_circuit_gate (circuit, ord, out, op, a, b) VALUES
  ('a2_w_watchdog3', 1, 'NP', 'NOT', 'P', ''),
  ('a2_w_watchdog3', 2, 'TRIP', 'OR', 'NP', 'T'),
  ('a2_w_watchdog3', 3, 'SAFE', 'NOT', 'TRIP', '');
REPLACE INTO rita_circuit_formula (circuit, out, expr) VALUES
  ('a2_w_watchdog3', 'TRIP', '!P|T'),
  ('a2_w_watchdog3', 'SAFE', '!(!P|T)');
