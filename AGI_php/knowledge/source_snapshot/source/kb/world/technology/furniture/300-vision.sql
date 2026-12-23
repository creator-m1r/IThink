-- Таксономии машинного зрения (COCO, ImageNet-1k по WordNet) в картине мира: раздел technology/furniture.
-- Не править вручную: источник — Rita/kb/taxonomy/vision.tsv, сборка — php Rita/tools/world-taxonomy.php.
-- Метка строк — world:furniture/300. Правила — Rita/docs/24-WORLD-DOMAINS.md, раздел 13.

DELETE FROM rita_concept WHERE source = 'world:furniture/300';
DELETE FROM rita_relation WHERE source = 'world:furniture/300';
DELETE FROM rita_essence WHERE source = 'world:furniture/300';
DELETE FROM rita_domain_member WHERE source = 'world:furniture/300';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:sofa', 'object', 'диван', '', '', 'm', 'kb', 'world:furniture/300', 'kb', NULL),
  ('obj:cradle', 'object', 'колыбель', '', '', 'f', 'kb', 'world:furniture/300', 'kb', NULL),
  ('obj:desk', 'object', 'стол', 'письменный', '', 'm', 'kb', 'world:furniture/300', 'kb', NULL),
  ('obj:billiard_table', 'object', 'стол', 'бильярдный', '', 'm', 'kb', 'world:furniture/300', 'kb', NULL),
  ('obj:throne', 'object', 'трон', '', '', 'm', 'kb', 'world:furniture/300', 'kb', NULL),
  ('obj:bench', 'object', 'скамейка', '', '', 'f', 'kb', 'world:furniture/300', 'kb', NULL),
  ('obj:spotlight', 'object', 'прожектор', '', '', 'm', 'kb', 'world:furniture/300', 'kb', NULL),
  ('obj:folding_screen', 'object', 'ширма', '', '', 'f', 'kb', 'world:furniture/300', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:sofa', 'is_a', 'obj:upholstered_furniture', NULL, 1, 'kb', 'world:furniture/300', 'kb'),
  ('obj:cradle', 'is_a', 'obj:bed', NULL, 1, 'kb', 'world:furniture/300', 'kb'),
  ('obj:desk', 'is_a', 'obj:table', NULL, 1, 'kb', 'world:furniture/300', 'kb'),
  ('obj:billiard_table', 'is_a', 'obj:table', NULL, 1, 'kb', 'world:furniture/300', 'kb'),
  ('obj:throne', 'is_a', 'obj:seat', NULL, 1, 'kb', 'world:furniture/300', 'kb'),
  ('obj:bench', 'is_a', 'obj:seat', NULL, 1, 'kb', 'world:furniture/300', 'kb'),
  ('obj:spotlight', 'is_a', 'obj:luminaire', NULL, 1, 'kb', 'world:furniture/300', 'kb'),
  ('obj:folding_screen', 'is_a', 'obj:furniture', NULL, 1, 'kb', 'world:furniture/300', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:sofa', 1, 'essential', 'is_a', 'obj:upholstered_furniture', 'диван — мягкая мебель для сидения и лежания нескольких человек', 'world:furniture/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:cradle', 1, 'essential', 'is_a', 'obj:bed', 'колыбель — кроватка для младенца, которую можно качать', 'world:furniture/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:desk', 1, 'essential', 'is_a', 'obj:table', 'письменный стол — стол для письма и работы', 'world:furniture/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:billiard_table', 1, 'essential', 'is_a', 'obj:table', 'бильярдный стол — стол с бортами и лузами для игры в бильярд', 'world:furniture/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:throne', 1, 'essential', 'is_a', 'obj:seat', 'трон — парадное кресло правителя', 'world:furniture/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:bench', 1, 'essential', 'is_a', 'obj:seat', 'скамейка — длинное сиденье для нескольких человек', 'world:furniture/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:spotlight', 1, 'essential', 'is_a', 'obj:luminaire', 'прожектор — светильник с узким ярким лучом', 'world:furniture/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:folding_screen', 1, 'essential', 'is_a', 'obj:furniture', 'ширма — складная перегородка', 'world:furniture/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.furniture', 'obj:sofa', 'world:furniture/300'),
  ('dom:technology.furniture', 'obj:cradle', 'world:furniture/300'),
  ('dom:technology.furniture', 'obj:desk', 'world:furniture/300'),
  ('dom:technology.furniture', 'obj:billiard_table', 'world:furniture/300'),
  ('dom:technology.furniture', 'obj:throne', 'world:furniture/300'),
  ('dom:technology.furniture', 'obj:bench', 'world:furniture/300'),
  ('dom:technology.furniture', 'obj:spotlight', 'world:furniture/300'),
  ('dom:technology.furniture', 'obj:folding_screen', 'world:furniture/300');
