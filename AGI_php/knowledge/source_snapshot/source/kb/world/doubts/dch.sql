-- Сомнение дорожки dch: численный порог воспламенения зависит от конкретного вещества и условий.
DELETE FROM rita_doubt WHERE source = 'world:doubts/dch';
REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES
  ('d:dch:ignition-threshold', 'data', 'proc:combustion fuel.T_ignition',
   'У дерева, бумаги, угля, газа и бензина разные температуры воспламенения; единое число без указания вещества, состава и источника было бы выдуманным.',
   'kept', 'Rita/kb/world/dynamics/dch/10-dch.sql: триггер процесса; значение задаётся только сценой --set',
   'количественная химическая динамика', 'open', NULL, 'dch', '2026-11-03', 'world:doubts/dch'),
  ('d:dch:corrosion-rate', 'data', 'proc:corrosion object.outflow',
   'Скорость коррозии зависит от металла, площади, состава среды, температуры и условий электрохимического процесса; без конкретного образца и источника число было бы выдуманным.',
   'kept', 'Rita/kb/world/dynamics/dch/20-dch.sql: правило убыли; значение задаётся сценой --set',
   'количественная химическая динамика', 'open', NULL, 'dch', '2026-11-03', 'world:doubts/dch'),
  ('d:dch:solution-limit', 'data', 'proc:saturation object.q_limit',
   'Предел растворимости зависит от конкретного вещества, растворителя, температуры и давления; общего числа для темы нет.',
   'kept', 'Rita/kb/world/dynamics/dch/30-dch.sql: правило proc:saturation; значение задаётся сценой --set',
   'количественная химическая динамика', 'open', NULL, 'dch', '2026-11-03', 'world:doubts/dch'),
  ('d:dch:solution-rate', 'data', 'proc:dissolution object.rate; proc:solution_crystallization object.rate',
   'Скорость растворения и кристаллизации зависит от вещества, размера частиц, перемешивания, температуры и состава раствора; число без опыта было бы выдуманным.',
   'kept', 'Rita/kb/world/dynamics/dch/30-dch.sql: правила процессов; значение задаётся сценой --set',
   'количественная химическая динамика', 'open', NULL, 'dch', '2026-11-03', 'world:doubts/dch'),
  ('d:dch:reaction-rate-30', 'data', 'proc:neutralization object.rate; proc:soda_vinegar_reaction object.rate; proc:fermentation object.rate; proc:rotting object.rate',
   'Скорости реакций, выходы продуктов и условия брожения или гниения зависят от конкретных веществ и среды; единое число и единая стехиометрическая скорость не заданы.',
   'kept', 'Rita/kb/world/dynamics/dch/30-dch.sql: правила процессов; величины и выходы задаются сценой --set',
   'количественная химическая динамика', 'open', NULL, 'dch', '2026-11-03', 'world:doubts/dch');
