-- Защёлка сторожа: аварийное состояние не снимается обычным продолжением хода.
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
  ('a2_w_26', 'защёлка сторожа', 'аварийное состояние сохраняется до отдельного сброса', 'после зависания Рита не продолжает опасный ход от случайного сигнала продвижения', 'el_watchdog_latch и a2_w_watchdog_latch');
REPLACE INTO rita_circuit (id, title, inputs, outputs, note) VALUES
  ('a2_w_watchdog_latch', 'защёлка сторожа', 'T,R,Q', 'TRIP,SAFE', 'T — таймаут, R — явный сброс, Q — прежняя авария; TRIP=T ИЛИ (НЕ R И Q), SAFE=НЕ TRIP');
REPLACE INTO rita_circuit_gate (circuit, ord, out, op, a, b) VALUES
  ('a2_w_watchdog_latch', 1, 'NR', 'NOT', 'R', ''),
  ('a2_w_watchdog_latch', 2, 'HOLD', 'AND', 'NR', 'Q'),
  ('a2_w_watchdog_latch', 3, 'TRIP', 'OR', 'T', 'HOLD'),
  ('a2_w_watchdog_latch', 4, 'SAFE', 'NOT', 'TRIP', '');
REPLACE INTO rita_circuit_formula (circuit, out, expr) VALUES
  ('a2_w_watchdog_latch', 'TRIP', 'T|(!R&Q)'),
  ('a2_w_watchdog_latch', 'SAFE', '!(T|(!R&Q))');
