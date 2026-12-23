DELETE FROM rita_doubt WHERE source = 'world:doubts/dk3hist';
REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES
  ('d:dk3hist:digital-boundary', 'data', 'цифровая революция — границы периода', 'Термин используется для широкого исторического перехода, но единой общепринятой даты начала и одинакового набора этапов нет.', 'kept', 'Rita/kb/world/dynamics/dk3hist/30-dth.sql', 'историческая периодизация', 'open', NULL, 'dk3hist', '2026-11-03', 'world:doubts/dk3hist');
