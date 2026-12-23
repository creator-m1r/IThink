-- Таксономии машинного зрения (COCO, ImageNet-1k по WordNet) в картине мира: раздел science/geography.
-- Не править вручную: источник — Rita/kb/taxonomy/vision.tsv, сборка — php Rita/tools/world-taxonomy.php.
-- Метка строк — world:geography/300. Правила — Rita/docs/24-WORLD-DOMAINS.md, раздел 13.

DELETE FROM rita_concept WHERE source = 'world:geography/300';
DELETE FROM rita_relation WHERE source = 'world:geography/300';
DELETE FROM rita_essence WHERE source = 'world:geography/300';
DELETE FROM rita_domain_member WHERE source = 'world:geography/300';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:bubble', 'object', 'пузырь', '', '', 'm', 'kb', 'world:geography/300', 'kb', NULL),
  ('obj:cliff', 'object', 'утёс', '', '', 'm', 'kb', 'world:geography/300', 'kb', NULL),
  ('obj:geyser', 'object', 'гейзер', '', '', 'm', 'kb', 'world:geography/300', 'kb', NULL),
  ('obj:shore', 'object', 'берег', '', '', 'm', 'kb', 'world:geography/300', 'kb', NULL),
  ('obj:seashore', 'object', 'берег', 'морской', '', 'm', 'kb', 'world:geography/300', 'kb', NULL),
  ('obj:cape', 'object', 'мыс', '', '', 'm', 'kb', 'world:geography/300', 'kb', NULL),
  ('obj:shoal', 'object', 'мель', '', '', 'f', 'kb', 'world:geography/300', 'kb', NULL),
  ('obj:valley', 'object', 'долина', '', '', 'f', 'kb', 'world:geography/300', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:bubble', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:geography/300', 'kb'),
  ('obj:cliff', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geography/300', 'kb'),
  ('obj:geyser', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geography/300', 'kb'),
  ('obj:shore', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geography/300', 'kb'),
  ('obj:seashore', 'is_a', 'obj:shore', NULL, 1, 'kb', 'world:geography/300', 'kb'),
  ('obj:cape', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geography/300', 'kb'),
  ('obj:shoal', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geography/300', 'kb'),
  ('obj:valley', 'is_a', 'obj:landform', NULL, 1, 'kb', 'world:geography/300', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:bubble', 1, 'essential', 'is_a', 'obj:thing', 'пузырь — тонкая оболочка жидкости, наполненная воздухом', 'world:geography/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:cliff', 1, 'essential', 'is_a', 'obj:landform', 'утёс — высокая отвесная скала', 'world:geography/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:geyser', 1, 'essential', 'is_a', 'obj:landform', 'гейзер — горячий источник, который периодически выбрасывает фонтан воды и пара', 'world:geography/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:shore', 1, 'essential', 'is_a', 'obj:landform', 'берег — край суши у воды', 'world:geography/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:seashore', 1, 'essential', 'is_a', 'obj:shore', 'морской берег — край суши у моря', 'world:geography/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:cape', 1, 'essential', 'is_a', 'obj:landform', 'мыс — часть суши, которая вдаётся в море или озеро', 'world:geography/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:shoal', 1, 'essential', 'is_a', 'obj:landform', 'мель — мелкое место в море или реке', 'world:geography/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:valley', 1, 'essential', 'is_a', 'obj:landform', 'долина — понижение между горами или холмами', 'world:geography/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geography', 'obj:bubble', 'world:geography/300'),
  ('dom:science.geography', 'obj:cliff', 'world:geography/300'),
  ('dom:science.geography', 'obj:geyser', 'world:geography/300'),
  ('dom:science.geography', 'obj:shore', 'world:geography/300'),
  ('dom:science.geography', 'obj:seashore', 'world:geography/300'),
  ('dom:science.geography', 'obj:cape', 'world:geography/300'),
  ('dom:science.geography', 'obj:shoal', 'world:geography/300'),
  ('dom:science.geography', 'obj:valley', 'world:geography/300');
