-- Таксономии машинного зрения (COCO, ImageNet-1k по WordNet) в картине мира: раздел science/biology/botany.
-- Не править вручную: источник — Rita/kb/taxonomy/nature.tsv, сборка — php Rita/tools/world-taxonomy.php.
-- Метка строк — world:botany/310. Правила — Rita/docs/24-WORLD-DOMAINS.md, раздел 13.

DELETE FROM rita_concept WHERE source = 'world:botany/310';
DELETE FROM rita_relation WHERE source = 'world:botany/310';
DELETE FROM rita_essence WHERE source = 'world:botany/310';
DELETE FROM rita_domain_member WHERE source = 'world:botany/310';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:lichen', 'object', 'лишайник', '', '', 'm', 'kb', 'world:botany/310', 'kb', NULL),
  ('obj:reindeer_lichen', 'object', 'ягель', '', '', 'm', 'kb', 'world:botany/310', 'kb', NULL),
  ('obj:valerian', 'object', 'валериана', '', '', 'f', 'kb', 'world:botany/310', 'kb', NULL),
  ('obj:english_daisy', 'object', 'маргаритка', '', '', 'f', 'kb', 'world:botany/310', 'kb', NULL),
  ('obj:camel_thorn', 'object', 'колючка', '', '', 'f', 'kb', 'world:botany/310', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:lichen', 'is_a', 'obj:living', NULL, 1, 'kb', 'world:botany/310', 'kb'),
  ('obj:reindeer_lichen', 'is_a', 'obj:lichen', NULL, 1, 'kb', 'world:botany/310', 'kb'),
  ('obj:valerian', 'is_a', 'obj:flowering_plant', NULL, 1, 'kb', 'world:botany/310', 'kb'),
  ('obj:english_daisy', 'is_a', 'obj:flowering_plant', NULL, 1, 'kb', 'world:botany/310', 'kb'),
  ('obj:camel_thorn', 'is_a', 'obj:shrub', NULL, 1, 'kb', 'world:botany/310', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:lichen', 1, 'essential', 'is_a', 'obj:living', 'лишайник — организм из гриба и водоросли, которые живут вместе; растёт на камнях, коре деревьев и земле', 'world:botany/310 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:reindeer_lichen', 1, 'essential', 'is_a', 'obj:lichen', 'ягель — лишайник тундры, главный зимний корм северного оленя', 'world:botany/310 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:valerian', 1, 'essential', 'is_a', 'obj:flowering_plant', 'валериана — луговое растение с душистыми белыми или розовыми цветками, корень которого успокаивает', 'world:botany/310 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:english_daisy', 1, 'essential', 'is_a', 'obj:flowering_plant', 'маргаритка — невысокое растение с цветками из белых или розовых лепестков вокруг жёлтой серединки', 'world:botany/310 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:camel_thorn', 1, 'essential', 'is_a', 'obj:shrub', 'колючка — колючий кустарник пустыни с длинными корнями, которым питаются верблюды', 'world:botany/310 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:lichen', 'world:botany/310'),
  ('dom:science.biology.botany', 'obj:reindeer_lichen', 'world:botany/310'),
  ('dom:science.biology.botany', 'obj:valerian', 'world:botany/310'),
  ('dom:science.biology.botany', 'obj:english_daisy', 'world:botany/310'),
  ('dom:science.biology.botany', 'obj:camel_thorn', 'world:botany/310');
