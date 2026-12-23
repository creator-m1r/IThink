-- Данные переноса гонок и сброса при включении для дорожки w.
CREATE TABLE IF NOT EXISTS rita_el_idea (
  id VARCHAR(32) PRIMARY KEY,
  element TEXT NOT NULL,
  idea TEXT NOT NULL,
  transfer TEXT NOT NULL,
  applied TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_el_state (
  name VARCHAR(80) PRIMARY KEY,
  state INTEGER NOT NULL,
  level INTEGER NOT NULL,
  at TEXT NOT NULL
);
REPLACE INTO rita_el_idea (id, element, idea, transfer, applied) VALUES
  ('a2_w_20', 'статическая гонка', 'соседние наборы покрыты разными импликантами', 'терм согласования удерживает единичный выход при задержке пути', 'el_hazard и bl_equiv'),
  ('a2_w_21', 'сброс при включении', 'известное начальное состояние защёлок', 'новый ход начинается с безопасного состояния', 'el_reset и rita_el_state');
