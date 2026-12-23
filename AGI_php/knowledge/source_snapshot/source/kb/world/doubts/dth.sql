-- Сомнения тепловой дорожки.
DELETE FROM rita_doubt WHERE source = 'world:doubts/dth';
REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES
  ('d:dth:wax-melting-range', 'data', 'obj:wax melting_temperature = 60 °C', 'воск — семейство составов, поэтому температура перехода зависит от вида и может задаваться диапазоном', 'kept', 'Rita/kb/world/dynamics/dth/20-dth.sql, rita_measure', 'числовой параметр вещества', 'open', NULL, 'dk-dth', '2026-11-03', 'world:doubts/dth'),
  ('d:dth:glass-transition-range', 'data', 'obj:glass melting_temperature = 1400 °C', 'стекло аморфно и размягчается в диапазоне температур, зависящем от состава; одно число является типичным ориентиром', 'kept', 'Rita/kb/world/dynamics/dth/20-dth.sql, rita_measure', 'числовой параметр вещества', 'open', NULL, 'dk-dth', '2026-11-03', 'world:doubts/dth');
