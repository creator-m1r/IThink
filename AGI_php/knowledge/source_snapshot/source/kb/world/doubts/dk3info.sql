-- Открытые вопросы темы передачи сигнала.
DELETE FROM rita_doubt WHERE source = 'world:doubts/dk3info';

REPLACE INTO rita_doubt
  (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source)
VALUES
  ('d:dk3info:attenuation-model', 'rule', 'proc:signal_attenuation — зависимость уровня от расстояния',
   'Универсальный коэффициент затухания зависит от типа сигнала, канала, частоты и среды; без конкретного канала нельзя записать проверенное число или единую физическую формулу.',
   'kept', 'Rita/kb/world/dynamics/dk3info/10-dth.sql, правило rita_process_rule',
   'параметры канала и среды', 'open', NULL, 'dk3info', '2026-11-03', 'world:doubts/dk3info');

REPLACE INTO rita_doubt
  (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source)
VALUES
  ('d:dk3info:spread-rate', 'rule', 'proc:viral_spread и proc:generational_teaching — скорость распространения',
   'Универсальный темп распространения сведений и передачи знания зависит от сети, доверия, содержания, возраста и способа обучения; без конкретной среды и наблюдений нельзя записать число.',
   'kept', 'Rita/kb/world/dynamics/dk3info/30-dth.sql, качественные процессы без rita_process_rule',
   'параметры социальной среды', 'open', NULL, 'dk3info', '2026-11-03', 'world:doubts/dk3info');
