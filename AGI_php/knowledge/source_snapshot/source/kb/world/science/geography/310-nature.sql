-- Таксономии машинного зрения (COCO, ImageNet-1k по WordNet) в картине мира: раздел science/geography.
-- Не править вручную: источник — Rita/kb/taxonomy/nature.tsv, сборка — php Rita/tools/world-taxonomy.php.
-- Метка строк — world:geography/310. Правила — Rita/docs/24-WORLD-DOMAINS.md, раздел 13.

DELETE FROM rita_concept WHERE source = 'world:geography/310';
DELETE FROM rita_relation WHERE source = 'world:geography/310';
DELETE FROM rita_essence WHERE source = 'world:geography/310';
DELETE FROM rita_domain_member WHERE source = 'world:geography/310';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:arctic', 'object', 'арктика', '', '', 'f', 'kb', 'world:geography/310', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:arctic', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:geography/310', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:arctic', 1, 'essential', 'is_a', 'obj:place', 'арктика — область земли вокруг северного полюса: северный ледовитый океан, его острова и северные окраины материков', 'world:geography/310 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geography', 'obj:arctic', 'world:geography/310');
