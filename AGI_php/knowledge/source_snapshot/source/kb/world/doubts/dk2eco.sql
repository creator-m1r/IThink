DELETE FROM rita_doubt WHERE source = 'world:doubts/dk2eco';

REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES
  ('d:dk2eco:lindeman-approximation', 'data', 'law:lindeman_ten_percent',
   'правило десяти процентов является приближённым обобщением, а не универсальной постоянной для каждой пищевой цепи и среды',
   'kept', 'Rita/kb/world/dynamics/dk2eco/10-dth.sql', 'динамика трофических уровней', 'open', NULL, 'dk2eco', '2026-11-03', 'world:doubts/dk2eco');
