-- Сомнения астрономической дорожки.
DELETE FROM rita_doubt WHERE source = 'world:doubts/dk2astro';
REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES
  ('d:dk2astro:star-remnant-threshold', 'data', 'proc:stellar_lifecycle; mass_supernova_threshold=8 и mass_black_hole_threshold=25 масс Солнца', 'границы ветвей зависят от потери массы, химического состава и модели коллапса; приведены только как приблизительные ориентиры NASA, а не как универсальные точные пороги', 'kept', 'Rita/kb/world/dynamics/dk2astro/20-dth.sql, rita_measure', 'порог ветвления жизненного цикла звезды', 'open', NULL, 'dk2astro', '2026-11-03', 'world:doubts/dk2astro');
