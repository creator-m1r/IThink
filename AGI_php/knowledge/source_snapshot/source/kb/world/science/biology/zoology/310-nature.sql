-- Таксономии машинного зрения (COCO, ImageNet-1k по WordNet) в картине мира: раздел science/biology/zoology.
-- Не править вручную: источник — Rita/kb/taxonomy/nature.tsv, сборка — php Rita/tools/world-taxonomy.php.
-- Метка строк — world:zoology/310. Правила — Rita/docs/24-WORLD-DOMAINS.md, раздел 13.

DELETE FROM rita_concept WHERE source = 'world:zoology/310';
DELETE FROM rita_relation WHERE source = 'world:zoology/310';
DELETE FROM rita_essence WHERE source = 'world:zoology/310';
DELETE FROM rita_domain_member WHERE source = 'world:zoology/310';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:small_crustacean', 'object', 'рачок', '', '', 'm', 'kb', 'world:zoology/310', 'kb', NULL),
  ('obj:vole', 'object', 'полёвка', '', '', 'f', 'kb', 'world:zoology/310', 'kb', NULL),
  ('obj:lemming', 'object', 'лемминг', '', '', 'm', 'kb', 'world:zoology/310', 'kb', NULL),
  ('obj:argali', 'object', 'архар', '', '', 'm', 'kb', 'world:zoology/310', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:small_crustacean', 'is_a', 'obj:crustacean', NULL, 1, 'kb', 'world:zoology/310', 'kb'),
  ('obj:vole', 'is_a', 'obj:rodent', NULL, 1, 'kb', 'world:zoology/310', 'kb'),
  ('obj:lemming', 'is_a', 'obj:rodent', NULL, 1, 'kb', 'world:zoology/310', 'kb'),
  ('obj:argali', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/310', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:small_crustacean', 1, 'essential', 'is_a', 'obj:crustacean', 'рачок — мелкое ракообразное животное, которым питаются рыбы и другие обитатели воды', 'world:zoology/310 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:vole', 1, 'essential', 'is_a', 'obj:rodent', 'полёвка — небольшой грызун с коротким хвостом, похожий на мышь, который живёт в полях и на лугах', 'world:zoology/310 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:lemming', 1, 'essential', 'is_a', 'obj:rodent', 'лемминг — небольшой пушистый грызун тундры, главная пища песца и полярной совы', 'world:zoology/310 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:argali', 1, 'essential', 'is_a', 'obj:mammal', 'архар — крупный дикий горный баран с массивными закрученными рогами', 'world:zoology/310 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.zoology', 'obj:small_crustacean', 'world:zoology/310'),
  ('dom:science.biology.zoology', 'obj:vole', 'world:zoology/310'),
  ('dom:science.biology.zoology', 'obj:lemming', 'world:zoology/310'),
  ('dom:science.biology.zoology', 'obj:argali', 'world:zoology/310');
