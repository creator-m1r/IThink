-- Анатомия и физиология: связи скелета, мышц и органов с системами органов. Понятия уже созданы в файлах
-- 10-concepts.sql, 20-organs.sql, 110-body-parts.sql и в ветви медицины (world:medicine/10); здесь — только их
-- место в системах органов (part_of), без повторного создания понятий. Справочно (Rita/docs/23-SAFETY.md), без
-- назначений. Метка строк — source = 'world:anatomy/120'; договор данных — Rita/docs/24-WORLD-DOMAINS.md,
-- раздел 7. Источники: Большая российская энциклопедия, статьи «Опорно-двигательная система», «Пищеварительная
-- система», «Дыхательная система», «Нервная система», «Анатомия»; учебник анатомии человека для медицинских
-- училищ.

DELETE FROM rita_relation WHERE source = 'world:anatomy/120';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:skull', 'part_of', 'obj:musculoskeletal_system', NULL, 1, 'kb', 'world:anatomy/120', 'kb'),
  ('obj:spine', 'part_of', 'obj:musculoskeletal_system', NULL, 2, 'kb', 'world:anatomy/120', 'kb'),
  ('obj:rib_bone', 'part_of', 'obj:musculoskeletal_system', NULL, 3, 'kb', 'world:anatomy/120', 'kb'),
  ('obj:articulation', 'part_of', 'obj:musculoskeletal_system', NULL, 4, 'kb', 'world:anatomy/120', 'kb'),
  ('obj:muscle', 'part_of', 'obj:musculoskeletal_system', NULL, 5, 'kb', 'world:anatomy/120', 'kb'),
  ('obj:tendon', 'part_of', 'obj:musculoskeletal_system', NULL, 6, 'kb', 'world:anatomy/120', 'kb'),
  ('obj:tooth', 'part_of', 'obj:digestive_system', NULL, 7, 'kb', 'world:anatomy/120', 'kb'),
  ('obj:tongue', 'part_of', 'obj:digestive_system', NULL, 8, 'kb', 'world:anatomy/120', 'kb'),
  ('obj:stomach', 'part_of', 'obj:digestive_system', NULL, 9, 'kb', 'world:anatomy/120', 'kb'),
  ('obj:liver', 'part_of', 'obj:digestive_system', NULL, 10, 'kb', 'world:anatomy/120', 'kb'),
  ('obj:intestine', 'part_of', 'obj:digestive_system', NULL, 11, 'kb', 'world:anatomy/120', 'kb'),
  ('obj:nose', 'part_of', 'obj:respiratory_system', NULL, 12, 'kb', 'world:anatomy/120', 'kb'),
  ('obj:lung', 'part_of', 'obj:respiratory_system', NULL, 13, 'kb', 'world:anatomy/120', 'kb'),
  ('obj:eye', 'part_of', 'obj:nervous_system', NULL, 14, 'kb', 'world:anatomy/120', 'kb'),
  ('obj:ear', 'part_of', 'obj:nervous_system', NULL, 15, 'kb', 'world:anatomy/120', 'kb');
