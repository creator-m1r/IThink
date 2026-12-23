-- Таксономии машинного зрения (COCO, ImageNet-1k по WordNet) в картине мира: раздел culture/music.
-- Не править вручную: источник — Rita/kb/taxonomy/vision.tsv, сборка — php Rita/tools/world-taxonomy.php.
-- Метка строк — world:music/300. Правила — Rita/docs/24-WORLD-DOMAINS.md, раздел 13.

DELETE FROM rita_concept WHERE source = 'world:music/300';
DELETE FROM rita_relation WHERE source = 'world:music/300';
DELETE FROM rita_essence WHERE source = 'world:music/300';
DELETE FROM rita_domain_member WHERE source = 'world:music/300';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:accordion', 'object', 'аккордеон', '', '', 'm', 'kb', 'world:music/300', 'kb', NULL),
  ('obj:electric_guitar', 'object', 'электрогитара', '', '', 'f', 'kb', 'world:music/300', 'kb', NULL),
  ('obj:banjo', 'object', 'банджо', '', '', 'n', 'kb', 'world:music/300', 'kb', NULL),
  ('obj:bassoon', 'object', 'фагот', '', '', 'm', 'kb', 'world:music/300', 'kb', NULL),
  ('obj:cello', 'object', 'виолончель', '', '', 'f', 'kb', 'world:music/300', 'kb', NULL),
  ('obj:bell', 'object', 'колокол', '', '', 'm', 'kb', 'world:music/300', 'kb', NULL),
  ('obj:drumstick', 'object', 'палочка', 'барабанный', '', 'f', 'kb', 'world:music/300', 'kb', NULL),
  ('obj:french_horn', 'object', 'валторна', '', '', 'f', 'kb', 'world:music/300', 'kb', NULL),
  ('obj:cornet', 'object', 'корнет', '', '', 'm', 'kb', 'world:music/300', 'kb', NULL),
  ('obj:trombone', 'object', 'тромбон', '', '', 'm', 'kb', 'world:music/300', 'kb', NULL),
  ('obj:saxophone', 'object', 'саксофон', '', '', 'm', 'kb', 'world:music/300', 'kb', NULL),
  ('obj:oboe', 'object', 'гобой', '', '', 'm', 'kb', 'world:music/300', 'kb', NULL),
  ('obj:ocarina', 'object', 'окарина', '', '', 'f', 'kb', 'world:music/300', 'kb', NULL),
  ('obj:harmonica', 'object', 'гармошка', 'губной', '', 'f', 'kb', 'world:music/300', 'kb', NULL),
  ('obj:harp', 'object', 'арфа', '', '', 'f', 'kb', 'world:music/300', 'kb', NULL),
  ('obj:gong', 'object', 'гонг', '', '', 'm', 'kb', 'world:music/300', 'kb', NULL),
  ('obj:maraca', 'object', 'маракас', '', '', 'm', 'kb', 'world:music/300', 'kb', NULL),
  ('obj:marimba', 'object', 'маримба', '', '', 'f', 'kb', 'world:music/300', 'kb', NULL),
  ('obj:pan_flute', 'object', 'панфлейта', '', '', 'f', 'kb', 'world:music/300', 'kb', NULL),
  ('obj:upright_piano', 'object', 'пианино', '', '', 'n', 'kb', 'world:music/300', 'kb', NULL),
  ('obj:plectrum', 'object', 'медиатор', '', '', 'm', 'kb', 'world:music/300', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:accordion', 'is_a', 'obj:musical_instrument', NULL, 1, 'kb', 'world:music/300', 'kb'),
  ('obj:electric_guitar', 'is_a', 'obj:guitar', NULL, 1, 'kb', 'world:music/300', 'kb'),
  ('obj:banjo', 'is_a', 'obj:musical_instrument', NULL, 1, 'kb', 'world:music/300', 'kb'),
  ('obj:bassoon', 'is_a', 'obj:musical_instrument', NULL, 1, 'kb', 'world:music/300', 'kb'),
  ('obj:cello', 'is_a', 'obj:musical_instrument', NULL, 1, 'kb', 'world:music/300', 'kb'),
  ('obj:bell', 'is_a', 'obj:musical_instrument', NULL, 1, 'kb', 'world:music/300', 'kb'),
  ('obj:drumstick', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:music/300', 'kb'),
  ('obj:french_horn', 'is_a', 'obj:musical_instrument', NULL, 1, 'kb', 'world:music/300', 'kb'),
  ('obj:cornet', 'is_a', 'obj:musical_instrument', NULL, 1, 'kb', 'world:music/300', 'kb'),
  ('obj:trombone', 'is_a', 'obj:musical_instrument', NULL, 1, 'kb', 'world:music/300', 'kb'),
  ('obj:saxophone', 'is_a', 'obj:musical_instrument', NULL, 1, 'kb', 'world:music/300', 'kb'),
  ('obj:oboe', 'is_a', 'obj:musical_instrument', NULL, 1, 'kb', 'world:music/300', 'kb'),
  ('obj:ocarina', 'is_a', 'obj:musical_instrument', NULL, 1, 'kb', 'world:music/300', 'kb'),
  ('obj:harmonica', 'is_a', 'obj:musical_instrument', NULL, 1, 'kb', 'world:music/300', 'kb'),
  ('obj:harp', 'is_a', 'obj:musical_instrument', NULL, 1, 'kb', 'world:music/300', 'kb'),
  ('obj:gong', 'is_a', 'obj:musical_instrument', NULL, 1, 'kb', 'world:music/300', 'kb'),
  ('obj:maraca', 'is_a', 'obj:musical_instrument', NULL, 1, 'kb', 'world:music/300', 'kb'),
  ('obj:marimba', 'is_a', 'obj:musical_instrument', NULL, 1, 'kb', 'world:music/300', 'kb'),
  ('obj:pan_flute', 'is_a', 'obj:musical_instrument', NULL, 1, 'kb', 'world:music/300', 'kb'),
  ('obj:upright_piano', 'is_a', 'obj:piano', NULL, 1, 'kb', 'world:music/300', 'kb'),
  ('obj:plectrum', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:music/300', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:accordion', 1, 'essential', 'is_a', 'obj:musical_instrument', 'аккордеон — клавишный инструмент с мехами', 'world:music/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:electric_guitar', 1, 'essential', 'is_a', 'obj:guitar', 'электрогитара — гитара со звукоснимателями и усилителем', 'world:music/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:banjo', 1, 'essential', 'is_a', 'obj:musical_instrument', 'банджо — струнный инструмент с круглым корпусом', 'world:music/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:bassoon', 1, 'essential', 'is_a', 'obj:musical_instrument', 'фагот — низкий деревянный духовой инструмент', 'world:music/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:cello', 1, 'essential', 'is_a', 'obj:musical_instrument', 'виолончель — большой смычковый инструмент, на котором играют сидя', 'world:music/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:bell', 1, 'essential', 'is_a', 'obj:musical_instrument', 'колокол — ударный инструмент: металлическая чаша, по которой бьёт язык или молоток', 'world:music/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:drumstick', 1, 'essential', 'is_a', 'obj:tool', 'барабанная палочка — палочка, которой бьют по барабану', 'world:music/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:french_horn', 1, 'essential', 'is_a', 'obj:musical_instrument', 'валторна — медный духовой инструмент со свёрнутой трубой', 'world:music/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:cornet', 1, 'essential', 'is_a', 'obj:musical_instrument', 'корнет — медный духовой инструмент с клапанами', 'world:music/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:trombone', 1, 'essential', 'is_a', 'obj:musical_instrument', 'тромбон — медный духовой инструмент с кулисой', 'world:music/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:saxophone', 1, 'essential', 'is_a', 'obj:musical_instrument', 'саксофон — духовой инструмент из металла с тростью', 'world:music/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:oboe', 1, 'essential', 'is_a', 'obj:musical_instrument', 'гобой — деревянный духовой инструмент с двойной тростью', 'world:music/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:ocarina', 1, 'essential', 'is_a', 'obj:musical_instrument', 'окарина — глиняная свистковая флейта', 'world:music/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:harmonica', 1, 'essential', 'is_a', 'obj:musical_instrument', 'губная гармошка — маленький язычковый инструмент, в который дуют', 'world:music/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:harp', 1, 'essential', 'is_a', 'obj:musical_instrument', 'арфа — струнный инструмент с треугольной рамой', 'world:music/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:gong', 1, 'essential', 'is_a', 'obj:musical_instrument', 'гонг — ударный инструмент — металлический диск', 'world:music/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:maraca', 1, 'essential', 'is_a', 'obj:musical_instrument', 'маракас — погремушка с дробью внутри', 'world:music/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:marimba', 1, 'essential', 'is_a', 'obj:musical_instrument', 'маримба — ударный инструмент из деревянных пластин', 'world:music/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:pan_flute', 1, 'essential', 'is_a', 'obj:musical_instrument', 'панфлейта — ряд трубочек разной длины, в которые дуют', 'world:music/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:upright_piano', 1, 'essential', 'is_a', 'obj:piano', 'пианино — фортепиано с вертикальными струнами', 'world:music/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:plectrum', 1, 'essential', 'is_a', 'obj:tool', 'медиатор — пластинка, которой щиплют струны', 'world:music/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.music', 'obj:accordion', 'world:music/300'),
  ('dom:culture.music', 'obj:electric_guitar', 'world:music/300'),
  ('dom:culture.music', 'obj:banjo', 'world:music/300'),
  ('dom:culture.music', 'obj:bassoon', 'world:music/300'),
  ('dom:culture.music', 'obj:cello', 'world:music/300'),
  ('dom:culture.music', 'obj:bell', 'world:music/300'),
  ('dom:culture.music', 'obj:drumstick', 'world:music/300'),
  ('dom:culture.music', 'obj:french_horn', 'world:music/300'),
  ('dom:culture.music', 'obj:cornet', 'world:music/300'),
  ('dom:culture.music', 'obj:trombone', 'world:music/300'),
  ('dom:culture.music', 'obj:saxophone', 'world:music/300'),
  ('dom:culture.music', 'obj:oboe', 'world:music/300'),
  ('dom:culture.music', 'obj:ocarina', 'world:music/300'),
  ('dom:culture.music', 'obj:harmonica', 'world:music/300'),
  ('dom:culture.music', 'obj:harp', 'world:music/300'),
  ('dom:culture.music', 'obj:gong', 'world:music/300'),
  ('dom:culture.music', 'obj:maraca', 'world:music/300'),
  ('dom:culture.music', 'obj:marimba', 'world:music/300'),
  ('dom:culture.music', 'obj:pan_flute', 'world:music/300'),
  ('dom:culture.music', 'obj:upright_piano', 'world:music/300'),
  ('dom:culture.music', 'obj:plectrum', 'world:music/300');
