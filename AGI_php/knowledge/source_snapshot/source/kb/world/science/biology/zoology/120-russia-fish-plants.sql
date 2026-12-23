-- Зоология: рыбы и растения России — новые понятия дорожки, их род, суть, части, умения и места обитания.
-- Метка строк — source = 'world:zoology/120'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Понятия из общего списка дорожки, созданные ранее, здесь не повторяются (их род и суть — в своих файлах):
--   щука (obj:pike) — файл 20; осётр (obj:sturgeon), кедр (obj:cedar), лиственница (obj:larch),
--   брусника (obj:lingonberry), клюква (obj:cranberry), морошка (obj:cloudberry) — файл 110;
--   берёза (obj:birch), ель (obj:spruce), сосна (obj:pine) — ботаника, файл 10.
-- Новые понятия этой задачи — другие рыбы и растения России: лещ, налим, сом, язь, сазан, судак, форель,
-- таймень, хариус, муксун, кета, горбуша; черника, голубика, можжевельник, пихта, ольха, ива, шиповник, смородина.
-- Растения дополнительно записаны членами области ботаники (dom:science.biology.botany).
-- Сведения: Большая российская энциклопедия (статьи «Лещ», «Налим», «Сом», «Язь», «Сазан», «Судак», «Форель»,
-- «Таймень», «Хариус», «Муксун», «Кета», «Горбуша», «Черника», «Голубика», «Можжевельник», «Пихта», «Ольха»,
-- «Ива», «Шиповник», «Смородина»), учебник биологии, разделы о рыбах и растениях.

DELETE FROM rita_concept WHERE source = 'world:zoology/120';
DELETE FROM rita_relation WHERE source = 'world:zoology/120';
DELETE FROM rita_essence WHERE source = 'world:zoology/120';
DELETE FROM rita_domain_member WHERE source = 'world:zoology/120';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:bream', 'object', 'лещ', '', '', 'm', 'kb', 'world:zoology/120', 'kb', NULL),
  ('obj:burbot', 'object', 'налим', '', '', 'm', 'kb', 'world:zoology/120', 'kb', NULL),
  ('obj:catfish', 'object', 'сом', '', '', 'm', 'kb', 'world:zoology/120', 'kb', NULL),
  ('obj:ide', 'object', 'язь', '', '', 'm', 'kb', 'world:zoology/120', 'kb', NULL),
  ('obj:sazan', 'object', 'сазан', '', '', 'm', 'kb', 'world:zoology/120', 'kb', NULL),
  ('obj:zander', 'object', 'судак', '', '', 'm', 'kb', 'world:zoology/120', 'kb', NULL),
  ('obj:trout', 'object', 'форель', '', '', 'f', 'kb', 'world:zoology/120', 'kb', NULL),
  ('obj:taimen', 'object', 'таймень', '', '', 'm', 'kb', 'world:zoology/120', 'kb', NULL),
  ('obj:grayling', 'object', 'хариус', '', '', 'm', 'kb', 'world:zoology/120', 'kb', NULL),
  ('obj:muksun', 'object', 'муксун', '', '', 'm', 'kb', 'world:zoology/120', 'kb', NULL),
  ('obj:chum_salmon', 'object', 'кета', '', '', 'f', 'kb', 'world:zoology/120', 'kb', NULL),
  ('obj:pink_salmon', 'object', 'горбуша', '', '', 'f', 'kb', 'world:zoology/120', 'kb', NULL),
  ('obj:bilberry', 'object', 'черника', '', '', 'f', 'kb', 'world:zoology/120', 'kb', NULL),
  ('obj:blueberry', 'object', 'голубика', '', '', 'f', 'kb', 'world:zoology/120', 'kb', NULL),
  ('obj:juniper', 'object', 'можжевельник', '', '', 'm', 'kb', 'world:zoology/120', 'kb', NULL),
  ('obj:fir', 'object', 'пихта', '', '', 'f', 'kb', 'world:zoology/120', 'kb', NULL),
  ('obj:alder', 'object', 'ольха', '', '', 'f', 'kb', 'world:zoology/120', 'kb', NULL),
  ('obj:willow', 'object', 'ива', '', '', 'f', 'kb', 'world:zoology/120', 'kb', NULL),
  ('obj:rosehip', 'object', 'шиповник', '', '', 'm', 'kb', 'world:zoology/120', 'kb', NULL),
  ('obj:currant', 'object', 'смородина', '', '', 'f', 'kb', 'world:zoology/120', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:bream', 'is_a', 'obj:fish', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:bream', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:bream', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:bream', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:bream', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:bream', 'lives_in', 'obj:river', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:bream', 'lives_in', 'obj:lake', NULL, 2, 'kb', 'world:zoology/120', 'kb'),

  ('obj:burbot', 'is_a', 'obj:fish', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:burbot', 'is_a', 'obj:predator', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:burbot', 'is_a', 'obj:wild_animal', NULL, 3, 'kb', 'world:zoology/120', 'kb'),
  ('obj:burbot', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:burbot', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:burbot', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:burbot', 'lives_in', 'obj:river', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:burbot', 'lives_in', 'obj:lake', NULL, 2, 'kb', 'world:zoology/120', 'kb'),

  ('obj:catfish', 'is_a', 'obj:fish', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:catfish', 'is_a', 'obj:predator', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:catfish', 'is_a', 'obj:wild_animal', NULL, 3, 'kb', 'world:zoology/120', 'kb'),
  ('obj:catfish', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:catfish', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:catfish', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:catfish', 'lives_in', 'obj:river', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:catfish', 'lives_in', 'obj:lake', NULL, 2, 'kb', 'world:zoology/120', 'kb'),

  ('obj:ide', 'is_a', 'obj:fish', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:ide', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:ide', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:ide', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:ide', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:ide', 'lives_in', 'obj:river', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:ide', 'lives_in', 'obj:lake', NULL, 2, 'kb', 'world:zoology/120', 'kb'),

  ('obj:sazan', 'is_a', 'obj:fish', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:sazan', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:sazan', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:sazan', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:sazan', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:sazan', 'lives_in', 'obj:river', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:sazan', 'lives_in', 'obj:lake', NULL, 2, 'kb', 'world:zoology/120', 'kb'),

  ('obj:zander', 'is_a', 'obj:fish', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:zander', 'is_a', 'obj:predator', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:zander', 'is_a', 'obj:wild_animal', NULL, 3, 'kb', 'world:zoology/120', 'kb'),
  ('obj:zander', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:zander', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:zander', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:zander', 'lives_in', 'obj:river', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:zander', 'lives_in', 'obj:lake', NULL, 2, 'kb', 'world:zoology/120', 'kb'),

  ('obj:trout', 'is_a', 'obj:fish', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:trout', 'is_a', 'obj:predator', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:trout', 'is_a', 'obj:wild_animal', NULL, 3, 'kb', 'world:zoology/120', 'kb'),
  ('obj:trout', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:trout', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:trout', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:trout', 'lives_in', 'obj:river', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:trout', 'lives_in', 'obj:lake', NULL, 2, 'kb', 'world:zoology/120', 'kb'),

  ('obj:taimen', 'is_a', 'obj:fish', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:taimen', 'is_a', 'obj:predator', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:taimen', 'is_a', 'obj:wild_animal', NULL, 3, 'kb', 'world:zoology/120', 'kb'),
  ('obj:taimen', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:taimen', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:taimen', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:taimen', 'lives_in', 'obj:river', NULL, 1, 'kb', 'world:zoology/120', 'kb'),

  ('obj:grayling', 'is_a', 'obj:fish', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:grayling', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:grayling', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:grayling', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:grayling', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:grayling', 'lives_in', 'obj:river', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:grayling', 'lives_in', 'obj:lake', NULL, 2, 'kb', 'world:zoology/120', 'kb'),

  ('obj:muksun', 'is_a', 'obj:fish', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:muksun', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:muksun', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:muksun', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:muksun', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:muksun', 'lives_in', 'obj:river', NULL, 1, 'kb', 'world:zoology/120', 'kb'),

  ('obj:chum_salmon', 'is_a', 'obj:fish', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:chum_salmon', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:chum_salmon', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:chum_salmon', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:chum_salmon', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:chum_salmon', 'lives_in', 'obj:sea', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:chum_salmon', 'lives_in', 'obj:river', NULL, 2, 'kb', 'world:zoology/120', 'kb'),

  ('obj:pink_salmon', 'is_a', 'obj:fish', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:pink_salmon', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:pink_salmon', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:pink_salmon', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:pink_salmon', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:pink_salmon', 'lives_in', 'obj:sea', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:pink_salmon', 'lives_in', 'obj:river', NULL, 2, 'kb', 'world:zoology/120', 'kb'),

  ('obj:bilberry', 'is_a', 'obj:shrub', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:bilberry', 'is_a', 'obj:flowering_plant', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:bilberry', 'has_part', 'obj:stem', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:bilberry', 'has_part', 'obj:leaf', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:bilberry', 'has_part', 'obj:berry', NULL, 3, 'kb', 'world:zoology/120', 'kb'),
  ('obj:bilberry', 'has_part', 'obj:root', NULL, 4, 'kb', 'world:zoology/120', 'kb'),

  ('obj:blueberry', 'is_a', 'obj:shrub', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:blueberry', 'is_a', 'obj:flowering_plant', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:blueberry', 'has_part', 'obj:stem', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:blueberry', 'has_part', 'obj:leaf', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:blueberry', 'has_part', 'obj:berry', NULL, 3, 'kb', 'world:zoology/120', 'kb'),
  ('obj:blueberry', 'has_part', 'obj:root', NULL, 4, 'kb', 'world:zoology/120', 'kb'),

  ('obj:juniper', 'is_a', 'obj:conifer', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:juniper', 'is_a', 'obj:shrub', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:juniper', 'has_part', 'obj:stem', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:juniper', 'has_part', 'obj:leaf', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:juniper', 'has_part', 'obj:seed', NULL, 3, 'kb', 'world:zoology/120', 'kb'),
  ('obj:juniper', 'has_part', 'obj:root', NULL, 4, 'kb', 'world:zoology/120', 'kb'),

  ('obj:fir', 'is_a', 'obj:conifer', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:fir', 'is_a', 'obj:tree', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:fir', 'has_part', 'obj:stem', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:fir', 'has_part', 'obj:leaf', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:fir', 'has_part', 'obj:seed', NULL, 3, 'kb', 'world:zoology/120', 'kb'),
  ('obj:fir', 'has_part', 'obj:root', NULL, 4, 'kb', 'world:zoology/120', 'kb'),
  ('obj:fir', 'lives_in', 'obj:taiga', NULL, 1, 'kb', 'world:zoology/120', 'kb'),

  ('obj:alder', 'is_a', 'obj:tree', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:alder', 'is_a', 'obj:flowering_plant', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:alder', 'has_part', 'obj:stem', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:alder', 'has_part', 'obj:leaf', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:alder', 'has_part', 'obj:seed', NULL, 3, 'kb', 'world:zoology/120', 'kb'),
  ('obj:alder', 'has_part', 'obj:root', NULL, 4, 'kb', 'world:zoology/120', 'kb'),

  ('obj:willow', 'is_a', 'obj:tree', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:willow', 'is_a', 'obj:flowering_plant', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:willow', 'has_part', 'obj:stem', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:willow', 'has_part', 'obj:leaf', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:willow', 'has_part', 'obj:root', NULL, 3, 'kb', 'world:zoology/120', 'kb'),

  ('obj:rosehip', 'is_a', 'obj:shrub', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:rosehip', 'is_a', 'obj:flowering_plant', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:rosehip', 'has_part', 'obj:stem', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:rosehip', 'has_part', 'obj:leaf', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:rosehip', 'has_part', 'obj:fruit', NULL, 3, 'kb', 'world:zoology/120', 'kb'),
  ('obj:rosehip', 'has_part', 'obj:root', NULL, 4, 'kb', 'world:zoology/120', 'kb'),

  ('obj:currant', 'is_a', 'obj:shrub', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:currant', 'is_a', 'obj:flowering_plant', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:currant', 'has_part', 'obj:stem', NULL, 1, 'kb', 'world:zoology/120', 'kb'),
  ('obj:currant', 'has_part', 'obj:leaf', NULL, 2, 'kb', 'world:zoology/120', 'kb'),
  ('obj:currant', 'has_part', 'obj:berry', NULL, 3, 'kb', 'world:zoology/120', 'kb'),
  ('obj:currant', 'has_part', 'obj:root', NULL, 4, 'kb', 'world:zoology/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:bream', 1, 'essential', 'is_a', 'obj:fish', 'лещ — пресноводная рыба семейства карповых с высоким телом, сжатым с боков', 'world:zoology/120 — Большая российская энциклопедия, статья «Лещ»'),
  ('obj:bream', 2, 'fact', 'fact', '', 'Лещ питается личинками насекомых, моллюсками и водными растениями.', 'world:zoology/120 — учебник биологии, раздел о рыбах'),

  ('obj:burbot', 1, 'essential', 'is_a', 'obj:fish', 'налим — пресноводная рыба семейства налимовых, единственный пресноводный вид отряда трескообразных', 'world:zoology/120 — Большая российская энциклопедия, статья «Налим»'),
  ('obj:burbot', 2, 'fact', 'fact', '', 'Налим активен в холодной воде, а нерестится зимой подо льдом.', 'world:zoology/120 — Большая российская энциклопедия, статья «Налим»'),

  ('obj:catfish', 1, 'essential', 'is_a', 'obj:fish', 'сом — крупная пресноводная рыба с длинными усами и широкой пастью, которая живёт в реках и озёрах', 'world:zoology/120 — Большая российская энциклопедия, статья «Сом»'),
  ('obj:catfish', 2, 'fact', 'fact', '', 'Сом — одна из самых крупных пресноводных рыб: отдельные особи вырастают длиннее двух метров.', 'world:zoology/120 — Большая российская энциклопедия, статья «Сом»'),

  ('obj:ide', 1, 'essential', 'is_a', 'obj:fish', 'язь — пресноводная рыба семейства карповых с серебристым телом и тёмной спиной', 'world:zoology/120 — Большая российская энциклопедия, статья «Язь»'),
  ('obj:ide', 2, 'fact', 'fact', '', 'Язь питается беспозвоночными, а крупные особи ловят и мелкую рыбу.', 'world:zoology/120 — учебник биологии, раздел о рыбах'),

  ('obj:sazan', 1, 'essential', 'is_a', 'obj:fish', 'сазан — пресноводная рыба семейства карповых с крупной чешуёй и двумя парами усиков', 'world:zoology/120 — Большая российская энциклопедия, статья «Сазан»'),
  ('obj:sazan', 2, 'fact', 'fact', '', 'Сазан — родоначальник культурного карпа, которого разводят в прудах.', 'world:zoology/120 — Большая российская энциклопедия, статья «Сазан»'),

  ('obj:zander', 1, 'essential', 'is_a', 'obj:fish', 'судак — хищная пресноводная рыба семейства окуневых с вытянутым телом и колючим спинным плавником', 'world:zoology/120 — Большая российская энциклопедия, статья «Судак»'),
  ('obj:zander', 2, 'fact', 'fact', '', 'Судак охотится на мелких рыб и держится в глубоких местах с чистым дном.', 'world:zoology/120 — учебник биологии, раздел о рыбах'),

  ('obj:trout', 1, 'essential', 'is_a', 'obj:fish', 'форель — общее название пресноводных форм лососёвых рыб, которые живут в холодных чистых водоёмах', 'world:zoology/120 — Большая российская энциклопедия, статья «Форель»'),
  ('obj:trout', 2, 'fact', 'fact', '', 'Форель чувствительна к качеству воды и содержанию в ней кислорода.', 'world:zoology/120 — учебник биологии, раздел о рыбах'),

  ('obj:taimen', 1, 'essential', 'is_a', 'obj:fish', 'таймень — крупная хищная рыба семейства лососёвых, которая обитает в быстрых реках Сибири и Дальнего Востока', 'world:zoology/120 — Большая российская энциклопедия, статья «Таймень»'),
  ('obj:taimen', 2, 'fact', 'fact', '', 'Таймень — одна из самых крупных лососёвых рыб.', 'world:zoology/120 — Большая российская энциклопедия, статья «Таймень»'),

  ('obj:grayling', 1, 'essential', 'is_a', 'obj:fish', 'хариус — пресноводная рыба с высоким спинным плавником, которая живёт в холодных быстрых реках и озёрах', 'world:zoology/120 — Большая российская энциклопедия, статья «Хариус»'),
  ('obj:grayling', 2, 'fact', 'fact', '', 'Хариус питается насекомыми и их личинками, которых собирает у поверхности воды и на дне.', 'world:zoology/120 — учебник биологии, раздел о рыбах'),

  ('obj:muksun', 1, 'essential', 'is_a', 'obj:fish', 'муксун — проходная рыба семейства сиговых, которая живёт в реках Сибири и заходит в опреснённые прибрежные воды морей', 'world:zoology/120 — Большая российская энциклопедия, статья «Муксун»'),
  ('obj:muksun', 2, 'fact', 'fact', '', 'Муксун — ценная промысловая рыба сибирских рек.', 'world:zoology/120 — Большая российская энциклопедия, статья «Муксун»'),

  ('obj:chum_salmon', 1, 'essential', 'is_a', 'obj:fish', 'кета — проходная рыба семейства лососёвых, которая на нерест поднимается из моря в реки Дальнего Востока и Сибири', 'world:zoology/120 — Большая российская энциклопедия, статья «Кета»'),
  ('obj:chum_salmon', 2, 'fact', 'fact', '', 'Во время нереста кета меняет окраску и перестаёт питаться.', 'world:zoology/120 — учебник биологии, раздел о рыбах'),

  ('obj:pink_salmon', 1, 'essential', 'is_a', 'obj:fish', 'горбуша — проходная рыба семейства лососёвых, самый мелкий и массовый вид тихоокеанских лососей', 'world:zoology/120 — Большая российская энциклопедия, статья «Горбуша»'),
  ('obj:pink_salmon', 2, 'fact', 'fact', '', 'Горбуша живёт около двух лет и на нерест возвращается в реку, где родилась.', 'world:zoology/120 — Большая российская энциклопедия, статья «Горбуша»'),

  ('obj:bilberry', 1, 'essential', 'is_a', 'obj:shrub', 'черника — низкий кустарник с сизовато-синими съедобными ягодами, который растёт в хвойных лесах и на болотах', 'world:zoology/120 — Большая российская энциклопедия, статья «Черника»'),
  ('obj:bilberry', 2, 'fact', 'fact', '', 'Ягоды черники содержат красящие вещества и используются в пищу.', 'world:zoology/120 — учебник биологии, раздел о растениях'),

  ('obj:blueberry', 1, 'essential', 'is_a', 'obj:shrub', 'голубика — низкий кустарник с синими съедобными ягодами, который растёт на болотах и в тундре', 'world:zoology/120 — Большая российская энциклопедия, статья «Голубика»'),
  ('obj:blueberry', 2, 'fact', 'fact', '', 'Голубику также называют гонобобелем.', 'world:zoology/120 — Большая российская энциклопедия, статья «Голубика»'),

  ('obj:juniper', 1, 'essential', 'is_a', 'obj:conifer', 'можжевельник — вечнозелёный хвойный кустарник или небольшое дерево с шишкоягодами', 'world:zoology/120 — Большая российская энциклопедия, статья «Можжевельник»'),
  ('obj:juniper', 2, 'fact', 'fact', '', 'Шишкоягоды можжевельника обыкновенного используют как пряность.', 'world:zoology/120 — Большая российская энциклопедия, статья «Можжевельник»'),

  ('obj:fir', 1, 'essential', 'is_a', 'obj:conifer', 'пихта — хвойное дерево с плоской хвоей и прямостоячими шишками', 'world:zoology/120 — Большая российская энциклопедия, статья «Пихта»'),
  ('obj:fir', 2, 'fact', 'fact', '', 'Древесину пихты используют в строительстве и для производства бумаги.', 'world:zoology/120 — учебник биологии, раздел о растениях'),

  ('obj:alder', 1, 'essential', 'is_a', 'obj:tree', 'ольха — дерево или кустарник с мелкими серёжками, часто растущее у воды', 'world:zoology/120 — Большая российская энциклопедия, статья «Ольха»'),
  ('obj:alder', 2, 'fact', 'fact', '', 'Ольха часто растёт по берегам рек и на сырых местах.', 'world:zoology/120 — Большая российская энциклопедия, статья «Ольха»'),

  ('obj:willow', 1, 'essential', 'is_a', 'obj:tree', 'ива — дерево или кустарник с гибкими ветвями и мелкими цветками, собранными в серёжки', 'world:zoology/120 — Большая российская энциклопедия, статья «Ива»'),
  ('obj:willow', 2, 'fact', 'fact', '', 'Гибкие побеги ивы используют для плетения корзин и других изделий.', 'world:zoology/120 — Большая российская энциклопедия, статья «Ива»'),

  ('obj:rosehip', 1, 'essential', 'is_a', 'obj:shrub', 'шиповник — колючий кустарник с розовыми или белыми цветками и плодами, богатыми витаминами', 'world:zoology/120 — Большая российская энциклопедия, статья «Шиповник»'),
  ('obj:rosehip', 2, 'fact', 'fact', '', 'Плоды шиповника содержат много витамина C.', 'world:zoology/120 — учебник биологии, раздел о растениях'),

  ('obj:currant', 1, 'essential', 'is_a', 'obj:shrub', 'смородина — кустарник с кисло-сладкими ягодами, собранными в кисти', 'world:zoology/120 — Большая российская энциклопедия, статья «Смородина»'),
  ('obj:currant', 2, 'fact', 'fact', '', 'Чёрная смородина — обычная ягодная культура садов и лесов умеренного пояса.', 'world:zoology/120 — учебник биологии, раздел о растениях');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.zoology', 'obj:bream', 'world:zoology/120'),
  ('dom:science.biology.zoology', 'obj:burbot', 'world:zoology/120'),
  ('dom:science.biology.zoology', 'obj:catfish', 'world:zoology/120'),
  ('dom:science.biology.zoology', 'obj:ide', 'world:zoology/120'),
  ('dom:science.biology.zoology', 'obj:sazan', 'world:zoology/120'),
  ('dom:science.biology.zoology', 'obj:zander', 'world:zoology/120'),
  ('dom:science.biology.zoology', 'obj:trout', 'world:zoology/120'),
  ('dom:science.biology.zoology', 'obj:taimen', 'world:zoology/120'),
  ('dom:science.biology.zoology', 'obj:grayling', 'world:zoology/120'),
  ('dom:science.biology.zoology', 'obj:muksun', 'world:zoology/120'),
  ('dom:science.biology.zoology', 'obj:chum_salmon', 'world:zoology/120'),
  ('dom:science.biology.zoology', 'obj:pink_salmon', 'world:zoology/120'),
  ('dom:science.biology.zoology', 'obj:bilberry', 'world:zoology/120'),
  ('dom:science.biology.zoology', 'obj:blueberry', 'world:zoology/120'),
  ('dom:science.biology.zoology', 'obj:juniper', 'world:zoology/120'),
  ('dom:science.biology.zoology', 'obj:fir', 'world:zoology/120'),
  ('dom:science.biology.zoology', 'obj:alder', 'world:zoology/120'),
  ('dom:science.biology.zoology', 'obj:willow', 'world:zoology/120'),
  ('dom:science.biology.zoology', 'obj:rosehip', 'world:zoology/120'),
  ('dom:science.biology.zoology', 'obj:currant', 'world:zoology/120'),
  ('dom:science.biology.botany', 'obj:bilberry', 'world:zoology/120'),
  ('dom:science.biology.botany', 'obj:blueberry', 'world:zoology/120'),
  ('dom:science.biology.botany', 'obj:juniper', 'world:zoology/120'),
  ('dom:science.biology.botany', 'obj:fir', 'world:zoology/120'),
  ('dom:science.biology.botany', 'obj:alder', 'world:zoology/120'),
  ('dom:science.biology.botany', 'obj:willow', 'world:zoology/120'),
  ('dom:science.biology.botany', 'obj:rosehip', 'world:zoology/120'),
  ('dom:science.biology.botany', 'obj:currant', 'world:zoology/120');
