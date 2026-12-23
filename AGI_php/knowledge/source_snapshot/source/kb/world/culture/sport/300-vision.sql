-- Таксономии машинного зрения (COCO, ImageNet-1k по WordNet) в картине мира: раздел culture/sport.
-- Не править вручную: источник — Rita/kb/taxonomy/vision.tsv, сборка — php Rita/tools/world-taxonomy.php.
-- Метка строк — world:sport/300. Правила — Rita/docs/24-WORLD-DOMAINS.md, раздел 13.

DELETE FROM rita_concept WHERE source = 'world:sport/300';
DELETE FROM rita_relation WHERE source = 'world:sport/300';
DELETE FROM rita_essence WHERE source = 'world:sport/300';
DELETE FROM rita_domain_member WHERE source = 'world:sport/300';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:baseball_ball', 'object', 'мяч', 'бейсбольный', '', 'm', 'kb', 'world:sport/300', 'kb', NULL),
  ('obj:basketball_ball', 'object', 'мяч', 'баскетбольный', '', 'm', 'kb', 'world:sport/300', 'kb', NULL),
  ('obj:soccer_ball', 'object', 'мяч', 'футбольный', '', 'm', 'kb', 'world:sport/300', 'kb', NULL),
  ('obj:volleyball_ball', 'object', 'мяч', 'волейбольный', '', 'm', 'kb', 'world:sport/300', 'kb', NULL),
  ('obj:tennis_ball', 'object', 'мяч', 'теннисный', '', 'm', 'kb', 'world:sport/300', 'kb', NULL),
  ('obj:golf_ball', 'object', 'мяч', '', 'для:gen_sg гольф:gen_sg', 'm', 'kb', 'world:sport/300', 'kb', NULL),
  ('obj:puck', 'object', 'шайба', 'хоккейный', '', 'f', 'kb', 'world:sport/300', 'kb', NULL),
  ('obj:racket', 'object', 'ракетка', '', '', 'f', 'kb', 'world:sport/300', 'kb', NULL),
  ('obj:barbell', 'object', 'штанга', '', '', 'f', 'kb', 'world:sport/300', 'kb', NULL),
  ('obj:dumbbell', 'object', 'гантель', '', '', 'f', 'kb', 'world:sport/300', 'kb', NULL),
  ('obj:gym_apparatus', 'object', 'снаряд', 'гимнастический', '', 'm', 'kb', 'world:sport/300', 'kb', NULL),
  ('obj:punching_bag', 'object', 'груша', 'боксёрский', '', 'f', 'kb', 'world:sport/300', 'kb', NULL),
  ('obj:snowboard', 'object', 'сноуборд', '', '', 'm', 'kb', 'world:sport/300', 'kb', NULL),
  ('obj:skateboard', 'object', 'скейтборд', '', '', 'm', 'kb', 'world:sport/300', 'kb', NULL),
  ('obj:surfboard', 'object', 'доска', '', 'для:gen_sg сёрфинг:gen_sg', 'f', 'kb', 'world:sport/300', 'kb', NULL),
  ('obj:frisbee', 'object', 'тарелка', '', 'для:gen_sg фрисби:gen_sg', 'f', 'kb', 'world:sport/300', 'kb', NULL),
  ('obj:bat', 'object', 'бита', '', '', 'f', 'kb', 'world:sport/300', 'kb', NULL),
  ('obj:baseball_glove', 'object', 'перчатка', 'бейсбольный', '', 'f', 'kb', 'world:sport/300', 'kb', NULL),
  ('obj:knee_pad', 'object', 'наколенник', '', '', 'm', 'kb', 'world:sport/300', 'kb', NULL),
  ('obj:scoreboard', 'object', 'табло', '', '', 'n', 'kb', 'world:sport/300', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:baseball_ball', 'is_a', 'obj:ball_sport', NULL, 1, 'kb', 'world:sport/300', 'kb'),
  ('obj:basketball_ball', 'is_a', 'obj:ball_sport', NULL, 1, 'kb', 'world:sport/300', 'kb'),
  ('obj:soccer_ball', 'is_a', 'obj:ball_sport', NULL, 1, 'kb', 'world:sport/300', 'kb'),
  ('obj:volleyball_ball', 'is_a', 'obj:ball_sport', NULL, 1, 'kb', 'world:sport/300', 'kb'),
  ('obj:tennis_ball', 'is_a', 'obj:ball_sport', NULL, 1, 'kb', 'world:sport/300', 'kb'),
  ('obj:golf_ball', 'is_a', 'obj:ball_sport', NULL, 1, 'kb', 'world:sport/300', 'kb'),
  ('obj:puck', 'is_a', 'obj:sports_equipment', NULL, 1, 'kb', 'world:sport/300', 'kb'),
  ('obj:racket', 'is_a', 'obj:sports_equipment', NULL, 1, 'kb', 'world:sport/300', 'kb'),
  ('obj:barbell', 'is_a', 'obj:sports_equipment', NULL, 1, 'kb', 'world:sport/300', 'kb'),
  ('obj:dumbbell', 'is_a', 'obj:sports_equipment', NULL, 1, 'kb', 'world:sport/300', 'kb'),
  ('obj:gym_apparatus', 'is_a', 'obj:sports_equipment', NULL, 1, 'kb', 'world:sport/300', 'kb'),
  ('obj:punching_bag', 'is_a', 'obj:sports_equipment', NULL, 1, 'kb', 'world:sport/300', 'kb'),
  ('obj:snowboard', 'is_a', 'obj:sports_equipment', NULL, 1, 'kb', 'world:sport/300', 'kb'),
  ('obj:skateboard', 'is_a', 'obj:sports_equipment', NULL, 1, 'kb', 'world:sport/300', 'kb'),
  ('obj:surfboard', 'is_a', 'obj:sports_equipment', NULL, 1, 'kb', 'world:sport/300', 'kb'),
  ('obj:frisbee', 'is_a', 'obj:sports_equipment', NULL, 1, 'kb', 'world:sport/300', 'kb'),
  ('obj:bat', 'is_a', 'obj:sports_equipment', NULL, 1, 'kb', 'world:sport/300', 'kb'),
  ('obj:baseball_glove', 'is_a', 'obj:sports_equipment', NULL, 1, 'kb', 'world:sport/300', 'kb'),
  ('obj:knee_pad', 'is_a', 'obj:sports_equipment', NULL, 1, 'kb', 'world:sport/300', 'kb'),
  ('obj:scoreboard', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:sport/300', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:baseball_ball', 1, 'essential', 'is_a', 'obj:ball_sport', 'бейсбольный мяч — мяч для бейсбола', 'world:sport/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:basketball_ball', 1, 'essential', 'is_a', 'obj:ball_sport', 'баскетбольный мяч — мяч для баскетбола', 'world:sport/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:soccer_ball', 1, 'essential', 'is_a', 'obj:ball_sport', 'футбольный мяч — мяч для футбола', 'world:sport/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:volleyball_ball', 1, 'essential', 'is_a', 'obj:ball_sport', 'волейбольный мяч — мяч для волейбола', 'world:sport/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:tennis_ball', 1, 'essential', 'is_a', 'obj:ball_sport', 'теннисный мяч — мяч для тенниса', 'world:sport/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:golf_ball', 1, 'essential', 'is_a', 'obj:ball_sport', 'мяч для гольфа — маленький твёрдый мяч для гольфа', 'world:sport/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:puck', 1, 'essential', 'is_a', 'obj:sports_equipment', 'хоккейная шайба — резиновый диск для хоккея', 'world:sport/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:racket', 1, 'essential', 'is_a', 'obj:sports_equipment', 'ракетка — рама с натянутыми струнами для отбивания мяча', 'world:sport/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:barbell', 1, 'essential', 'is_a', 'obj:sports_equipment', 'штанга — гриф с дисками для поднятия тяжестей', 'world:sport/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:dumbbell', 1, 'essential', 'is_a', 'obj:sports_equipment', 'гантель — короткий гриф с грузами для упражнений', 'world:sport/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:gym_apparatus', 1, 'essential', 'is_a', 'obj:sports_equipment', 'гимнастический снаряд — устройство для гимнастических упражнений', 'world:sport/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:punching_bag', 1, 'essential', 'is_a', 'obj:sports_equipment', 'боксёрская груша — тяжёлый мешок для отработки ударов', 'world:sport/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:snowboard', 1, 'essential', 'is_a', 'obj:sports_equipment', 'сноуборд — доска для спуска по снегу', 'world:sport/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:skateboard', 1, 'essential', 'is_a', 'obj:sports_equipment', 'скейтборд — доска на колёсиках', 'world:sport/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:surfboard', 1, 'essential', 'is_a', 'obj:sports_equipment', 'доска для сёрфинга — доска для катания на волнах', 'world:sport/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:frisbee', 1, 'essential', 'is_a', 'obj:sports_equipment', 'тарелка для фрисби — пластиковый диск, который бросают друг другу', 'world:sport/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:bat', 1, 'essential', 'is_a', 'obj:sports_equipment', 'бита — палка для отбивания мяча', 'world:sport/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:baseball_glove', 1, 'essential', 'is_a', 'obj:sports_equipment', 'бейсбольная перчатка — кожаная перчатка для ловли мяча', 'world:sport/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:knee_pad', 1, 'essential', 'is_a', 'obj:sports_equipment', 'наколенник — защитная накладка на колено', 'world:sport/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира'),
  ('obj:scoreboard', 1, 'essential', 'is_a', 'obj:device', 'табло — щит, на котором показывают счёт', 'world:sport/300 — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.sport', 'obj:baseball_ball', 'world:sport/300'),
  ('dom:culture.sport', 'obj:basketball_ball', 'world:sport/300'),
  ('dom:culture.sport', 'obj:soccer_ball', 'world:sport/300'),
  ('dom:culture.sport', 'obj:volleyball_ball', 'world:sport/300'),
  ('dom:culture.sport', 'obj:tennis_ball', 'world:sport/300'),
  ('dom:culture.sport', 'obj:golf_ball', 'world:sport/300'),
  ('dom:culture.sport', 'obj:puck', 'world:sport/300'),
  ('dom:culture.sport', 'obj:racket', 'world:sport/300'),
  ('dom:culture.sport', 'obj:barbell', 'world:sport/300'),
  ('dom:culture.sport', 'obj:dumbbell', 'world:sport/300'),
  ('dom:culture.sport', 'obj:gym_apparatus', 'world:sport/300'),
  ('dom:culture.sport', 'obj:punching_bag', 'world:sport/300'),
  ('dom:culture.sport', 'obj:snowboard', 'world:sport/300'),
  ('dom:culture.sport', 'obj:skateboard', 'world:sport/300'),
  ('dom:culture.sport', 'obj:surfboard', 'world:sport/300'),
  ('dom:culture.sport', 'obj:frisbee', 'world:sport/300'),
  ('dom:culture.sport', 'obj:bat', 'world:sport/300'),
  ('dom:culture.sport', 'obj:baseball_glove', 'world:sport/300'),
  ('dom:culture.sport', 'obj:knee_pad', 'world:sport/300'),
  ('dom:culture.sport', 'obj:scoreboard', 'world:sport/300');
