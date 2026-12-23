-- Сомнения дорожки динамики рек, морей, льдов и пещер.
DELETE FROM rita_doubt WHERE source = 'world:doubts/dk3water';
REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES
  ('d:dk3water:iceberg-volume-rate', 'data', 'proc:iceberg_formation; agent.inflow', 'скорость откалывания и объём айсберга зависят от конкретного ледника и не имеют универсального значения в сцене', 'kept', 'Rita/kb/world/dynamics/dk3water/30-dth.sql', 'величины образования айсберга', 'open', NULL, 'dk3water', '2026-11-03', 'world:doubts/dk3water'),
  ('d:dk3water:karst-solubility', 'link', 'proc:karst_cave_formation; medium=obj:rock', 'растворимость породы зависит от минералогического состава, состава воды и условий; роль оставлена общим классом породы', 'kept', 'Rita/kb/world/dynamics/dk3water/30-dth.sql', 'роль среды карстового процесса', 'open', NULL, 'dk3water', '2026-11-03', 'world:doubts/dk3water');
