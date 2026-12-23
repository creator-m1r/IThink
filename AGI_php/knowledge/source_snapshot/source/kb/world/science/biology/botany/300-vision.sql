-- Таксономии машинного зрения (COCO, ImageNet-1k по WordNet) в картине мира: раздел science/biology/botany.
-- Не править вручную: источник — Rita/kb/taxonomy/vision.tsv, сборка — php Rita/tools/world-taxonomy.php.
-- Метка строк — world:botany/300. Правила — Rita/docs/24-WORLD-DOMAINS.md, раздел 13.

DELETE FROM rita_concept WHERE source = 'world:botany/300';
DELETE FROM rita_relation WHERE source = 'world:botany/300';
DELETE FROM rita_essence WHERE source = 'world:botany/300';
DELETE FROM rita_domain_member WHERE source = 'world:botany/300';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:houseplant', 'object', 'растение', 'комнатный', '', 'n', 'kb', 'world:botany/300', 'kb', NULL),
  ('obj:rapeseed', 'object', 'рапс', '', '', 'm', 'kb', 'world:botany/300', 'kb', NULL),
  ('obj:daisy', 'object', 'ромашка', '', '', 'f', 'kb', 'world:botany/300', 'kb', NULL),
  ('obj:orchid', 'object', 'орхидея', '', '', 'f', 'kb', 'world:botany/300', 'kb', NULL),
  ('obj:acorn', 'object', 'жёлудь', '', '', 'm', 'kb', 'world:botany/300', 'kb', NULL),
  ('obj:chestnut', 'object', 'каштан', '', '', 'm', 'kb', 'world:botany/300', 'kb', NULL),
  ('obj:fly_agaric', 'object', 'мухомор', '', '', 'm', 'kb', 'world:botany/300', 'kb', NULL),
  ('obj:gyromitra', 'object', 'строчок', '', '', 'm', 'kb', 'world:botany/300', 'kb', NULL),
  ('obj:earthstar', 'object', 'звездовик', '', '', 'm', 'kb', 'world:botany/300', 'kb', NULL),
  ('obj:bolete', 'object', 'гриб', 'белый', '', 'm', 'kb', 'world:botany/300', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:houseplant', 'is_a', 'obj:plant', NULL, 1, 'kb', 'world:botany/300', 'kb'),
  ('obj:rapeseed', 'is_a', 'obj:flowering_plant', NULL, 1, 'kb', 'world:botany/300', 'kb'),
  ('obj:daisy', 'is_a', 'obj:flowering_plant', NULL, 1, 'kb', 'world:botany/300', 'kb'),
  ('obj:orchid', 'is_a', 'obj:flowering_plant', NULL, 1, 'kb', 'world:botany/300', 'kb'),
  ('obj:acorn', 'is_a', 'obj:fruit', NULL, 1, 'kb', 'world:botany/300', 'kb'),
  ('obj:chestnut', 'is_a', 'obj:tree', NULL, 1, 'kb', 'world:botany/300', 'kb'),
  ('obj:fly_agaric', 'is_a', 'obj:fungus', NULL, 1, 'kb', 'world:botany/300', 'kb'),
  ('obj:gyromitra', 'is_a', 'obj:fungus', NULL, 1, 'kb', 'world:botany/300', 'kb'),
  ('obj:earthstar', 'is_a', 'obj:fungus', NULL, 1, 'kb', 'world:botany/300', 'kb'),
  ('obj:bolete', 'is_a', 'obj:fungus', NULL, 1, 'kb', 'world:botany/300', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:houseplant', 1, 'essential', 'is_a', 'obj:plant', 'комнатное растение — растение, которое выращивают в горшке в доме', 'world:botany/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:rapeseed', 1, 'essential', 'is_a', 'obj:flowering_plant', 'рапс — растение с жёлтыми цветками, из семян которого получают масло', 'world:botany/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:daisy', 1, 'essential', 'is_a', 'obj:flowering_plant', 'ромашка — растение с белыми лепестками вокруг жёлтой серединки', 'world:botany/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:orchid', 1, 'essential', 'is_a', 'obj:flowering_plant', 'орхидея — растение с причудливыми яркими цветками', 'world:botany/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:acorn', 1, 'essential', 'is_a', 'obj:fruit', 'жёлудь — плод дуба', 'world:botany/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:chestnut', 1, 'essential', 'is_a', 'obj:tree', 'каштан — дерево с крупными листьями и блестящими орехами в колючей кожуре', 'world:botany/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:fly_agaric', 1, 'essential', 'is_a', 'obj:fungus', 'мухомор — ядовитый гриб с красной шляпкой в белых крапинках', 'world:botany/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:gyromitra', 1, 'essential', 'is_a', 'obj:fungus', 'строчок — весенний гриб с морщинистой шляпкой, ядовитый в сыром виде', 'world:botany/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:earthstar', 1, 'essential', 'is_a', 'obj:fungus', 'звездовик — гриб, оболочка которого раскрывается звездой', 'world:botany/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:bolete', 1, 'essential', 'is_a', 'obj:fungus', 'белый гриб — крупный съедобный гриб с толстой ножкой и бурой шляпкой', 'world:botany/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:houseplant', 'world:botany/300'),
  ('dom:science.biology.botany', 'obj:rapeseed', 'world:botany/300'),
  ('dom:science.biology.botany', 'obj:daisy', 'world:botany/300'),
  ('dom:science.biology.botany', 'obj:orchid', 'world:botany/300'),
  ('dom:science.biology.botany', 'obj:acorn', 'world:botany/300'),
  ('dom:science.biology.botany', 'obj:chestnut', 'world:botany/300'),
  ('dom:science.biology.botany', 'obj:fly_agaric', 'world:botany/300'),
  ('dom:science.biology.botany', 'obj:gyromitra', 'world:botany/300'),
  ('dom:science.biology.botany', 'obj:earthstar', 'world:botany/300'),
  ('dom:science.biology.botany', 'obj:bolete', 'world:botany/300');
