-- Сомнения дорожки mach1.
DELETE FROM rita_doubt WHERE source = 'world:doubts/mach1';
REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES
  ('d:mach1:kvalitet-dictionary', 'concept', 'квалитет — отдельное понятие точности', 'термин есть в задании и ГОСТ 25346-2013, но его лемма отсутствует в инженерном словаре; прямое создание даёт ошибку world-check', 'kept', 'Rita/kb/world/technology/mechanical_engineering/50-mach1.sql:obj:accuracy_class', 'лексика и понятие', 'open', NULL, 'mach1', '2026-11-03', 'world:doubts/mach1');
