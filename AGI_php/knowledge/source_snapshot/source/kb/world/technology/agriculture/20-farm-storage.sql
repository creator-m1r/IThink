-- Сельское хозяйство: ферма и хранение — корма (корм, сено, силос), угодья (пастбище, сенокос), отрасли
-- (животноводство, растениеводство), постройки фермы (птичник, свинарник, овчарня, конюшня, амбар, силосная
-- башня, парник, пасека) и навоз как органическое удобрение. Связи ведут к зоологии (корова, свинья, овца,
-- лошадь, курица, пчела) и ботанике (трава, кукуруза, клевер, пшеница), к химии (obj:fertilizer) и к
-- понятиям ветви из 10-concepts.sql (obj:farm_agri, obj:cowshed, obj:field, obj:sowing, obj:harvesting,
-- obj:crop_rotation, obj:pasture).
-- Метка строк — source = 'world:agriculture/20'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники сведений: Большая российская энциклопедия, статьи «Корм», «Сено», «Силос», «Пастбище», «Сенокос»,
-- «Животноводство», «Растениеводство», «Птичник», «Свинарник», «Овчарня», «Конюшня», «Амбар», «Силосная
-- башня», «Навоз», «Парник», «Пасека»; учебник «Технология сельскохозяйственного производства».

DELETE FROM rita_concept WHERE source = 'world:agriculture/20';
DELETE FROM rita_relation WHERE source = 'world:agriculture/20';
DELETE FROM rita_essence WHERE source = 'world:agriculture/20';
DELETE FROM rita_domain_member WHERE source = 'world:agriculture/20';
DELETE FROM rita_event WHERE source = 'world:agriculture/20';
DELETE FROM rita_causal WHERE source = 'world:agriculture/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:fodder', 'object', 'корм', '', '', 'm', 'kb', 'world:agriculture/20', 'kb', NULL),
  ('obj:hay', 'object', 'сено', '', '', 'n', 'kb', 'world:agriculture/20', 'kb', NULL),
  ('obj:silage', 'object', 'силос', '', '', 'm', 'kb', 'world:agriculture/20', 'kb', NULL),
  ('obj:pasture', 'object', 'пастбище', '', '', 'n', 'kb', 'world:agriculture/20', 'kb', NULL),
  ('obj:hayfield', 'object', 'сенокос', '', '', 'm', 'kb', 'world:agriculture/20', 'kb', NULL),
  ('obj:livestock_farming', 'object', 'животноводство', '', '', 'n', 'kb', 'world:agriculture/20', 'kb', NULL),
  ('obj:crop_farming', 'object', 'растениеводство', '', '', 'n', 'kb', 'world:agriculture/20', 'kb', NULL),
  ('obj:poultry_house', 'object', 'птичник', '', '', 'm', 'kb', 'world:agriculture/20', 'kb', NULL),
  ('obj:pigsty', 'object', 'свинарник', '', '', 'm', 'kb', 'world:agriculture/20', 'kb', NULL),
  ('obj:sheepfold', 'object', 'овчарня', '', '', 'f', 'kb', 'world:agriculture/20', 'kb', NULL),
  ('obj:stable', 'object', 'конюшня', '', '', 'f', 'kb', 'world:agriculture/20', 'kb', NULL),
  ('obj:barn', 'object', 'амбар', '', '', 'm', 'kb', 'world:agriculture/20', 'kb', NULL),
  ('obj:silo_tower', 'object', 'башня', 'силосный', '', 'f', 'kb', 'world:agriculture/20', 'kb', NULL),
  ('obj:manure', 'object', 'навоз', '', '', 'm', 'kb', 'world:agriculture/20', 'kb', NULL),
  ('obj:hotbed', 'object', 'парник', '', '', 'm', 'kb', 'world:agriculture/20', 'kb', NULL),
  ('obj:apiary', 'object', 'пасека', '', '', 'f', 'kb', 'world:agriculture/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:fodder', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:hay', 'is_a', 'obj:fodder', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:silage', 'is_a', 'obj:fodder', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:pasture', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:hayfield', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:livestock_farming', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:crop_farming', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:poultry_house', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:pigsty', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:sheepfold', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:stable', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:barn', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:silo_tower', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:manure', 'is_a', 'obj:fertilizer', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:hotbed', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:apiary', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:agriculture_ind', 'has_part', 'obj:crop_farming', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:agriculture_ind', 'has_part', 'obj:livestock_farming', NULL, 2, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:crop_farming', 'has_part', 'obj:field', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:crop_farming', 'has_part', 'obj:sowing', NULL, 2, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:crop_farming', 'has_part', 'obj:harvesting', NULL, 3, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:crop_farming', 'has_part', 'obj:crop_rotation', NULL, 4, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:livestock_farming', 'has_part', 'obj:cowshed', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:livestock_farming', 'has_part', 'obj:poultry_farm', NULL, 2, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:livestock_farming', 'has_part', 'obj:pasture', NULL, 3, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:farm_agri', 'has_part', 'obj:barn', NULL, 3, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:farm_agri', 'has_part', 'obj:silo_tower', NULL, 4, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:farm_agri', 'has_part', 'obj:apiary', NULL, 5, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:pasture', 'has_part', 'obj:grass', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:hayfield', 'has_part', 'obj:grass', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:hay', 'made_from', 'obj:grass', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:silage', 'made_from', 'obj:grass', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:silage', 'made_from', 'obj:corn', NULL, 2, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:crop_rotation', 'has_part', 'obj:wheat', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:crop_rotation', 'has_part', 'obj:clover', NULL, 2, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:fodder', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:hay', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:silage', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:pasture', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:hayfield', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:poultry_house', 'used_for', 'act:live', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:pigsty', 'used_for', 'act:live', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:sheepfold', 'used_for', 'act:live', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:stable', 'used_for', 'act:live', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:barn', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:silo_tower', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:manure', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:hotbed', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:poultry_house', 'made_of', 'obj:wood', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:pigsty', 'made_of', 'obj:brick', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:sheepfold', 'made_of', 'obj:wood', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:stable', 'made_of', 'obj:wood', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:barn', 'made_of', 'obj:wood', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:silo_tower', 'made_of', 'obj:concrete', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:hotbed', 'made_of', 'obj:glass', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:cow', 'lives_in', 'obj:cowshed', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:pig', 'lives_in', 'obj:pigsty', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:sheep', 'lives_in', 'obj:sheepfold', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:horse', 'lives_in', 'obj:stable', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:chicken', 'lives_in', 'obj:poultry_house', NULL, 1, 'kb', 'world:agriculture/20', 'kb'),
  ('obj:bee', 'lives_in', 'obj:apiary', NULL, 1, 'kb', 'world:agriculture/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:fodder', 1, 'essential', 'is_a', 'obj:food', 'корм — пища, которую заготавливают и дают сельскохозяйственным животным', 'world:agriculture/20 — Большая российская энциклопедия, статья «Корм»'),
  ('obj:fodder', 2, 'fact', 'fact', '', 'Корма делят на грубые, сочные и концентрированные.', 'world:agriculture/20 — учебник «Технология сельскохозяйственного производства»'),
  ('obj:hay', 1, 'essential', 'is_a', 'obj:fodder', 'сено — высушенная трава, которую заготавливают на корм животным', 'world:agriculture/20 — Большая российская энциклопедия, статья «Сено»'),
  ('obj:hay', 2, 'fact', 'fact', '', 'Сено заготавливают в сухую погоду, чтобы оно не заплесневело при хранении.', 'world:agriculture/20 — учебник «Технология сельскохозяйственного производства»'),
  ('obj:silage', 1, 'essential', 'is_a', 'obj:fodder', 'силос — сочный корм, который заготавливают из провяленных растений и хранят уплотнённым без доступа воздуха', 'world:agriculture/20 — Большая российская энциклопедия, статья «Силос»'),
  ('obj:silage', 2, 'fact', 'fact', '', 'Силос заготавливают из кукурузы, трав и других растений.', 'world:agriculture/20 — Большая российская энциклопедия, статья «Силос»'),
  ('obj:pasture', 1, 'essential', 'is_a', 'obj:place', 'пастбище — участок с травянистым покровом, где пасётся скот', 'world:agriculture/20 — Большая российская энциклопедия, статья «Пастбище»'),
  ('obj:pasture', 2, 'fact', 'fact', '', 'Пастбища бывают естественными и культурными.', 'world:agriculture/20 — Большая российская энциклопедия, статья «Пастбище»'),
  ('obj:hayfield', 1, 'essential', 'is_a', 'obj:place', 'сенокос — участок, на котором косят траву для заготовки сена', 'world:agriculture/20 — Большая российская энциклопедия, статья «Сенокос»'),
  ('obj:hayfield', 2, 'fact', 'fact', '', 'Траву на сенокосе скашивают в период цветения, когда она наиболее питательна.', 'world:agriculture/20 — учебник «Технология сельскохозяйственного производства»'),
  ('obj:livestock_farming', 1, 'essential', 'is_a', 'obj:activity', 'животноводство — отрасль сельского хозяйства, которая разводит животных для получения продуктов питания и сырья', 'world:agriculture/20 — Большая российская энциклопедия, статья «Животноводство»'),
  ('obj:livestock_farming', 2, 'fact', 'fact', '', 'Животноводство делится на скотоводство, свиноводство, овцеводство, птицеводство и другие отрасли.', 'world:agriculture/20 — Большая российская энциклопедия, статья «Животноводство»'),
  ('obj:crop_farming', 1, 'essential', 'is_a', 'obj:activity', 'растениеводство — отрасль сельского хозяйства, которая выращивает культурные растения для получения пищи и сырья', 'world:agriculture/20 — Большая российская энциклопедия, статья «Растениеводство»'),
  ('obj:crop_farming', 2, 'fact', 'fact', '', 'Растениеводство включает полеводство, овощеводство, садоводство и другие отрасли.', 'world:agriculture/20 — Большая российская энциклопедия, статья «Растениеводство»'),
  ('obj:poultry_house', 1, 'essential', 'is_a', 'obj:building', 'птичник — помещение для содержания сельскохозяйственной птицы', 'world:agriculture/20 — Большая российская энциклопедия, статья «Птичник»'),
  ('obj:poultry_house', 2, 'fact', 'fact', '', 'В птичнике поддерживают чистоту, освещение и температуру, чтобы птица росла и неслась.', 'world:agriculture/20 — учебник «Технология сельскохозяйственного производства»'),
  ('obj:pigsty', 1, 'essential', 'is_a', 'obj:building', 'свинарник — помещение для содержания свиней', 'world:agriculture/20 — Большая российская энциклопедия, статья «Свинарник»'),
  ('obj:pigsty', 2, 'fact', 'fact', '', 'Свинарник делят на станки для животных и проходы для кормления и уборки.', 'world:agriculture/20 — учебник «Технология сельскохозяйственного производства»'),
  ('obj:sheepfold', 1, 'essential', 'is_a', 'obj:building', 'овчарня — помещение для содержания овец', 'world:agriculture/20 — Большая российская энциклопедия, статья «Овчарня»'),
  ('obj:sheepfold', 2, 'fact', 'fact', '', 'Овец содержат в овчарне группами, а летом часто пасут на пастбище.', 'world:agriculture/20 — учебник «Технология сельскохозяйственного производства»'),
  ('obj:stable', 1, 'essential', 'is_a', 'obj:building', 'конюшня — помещение для содержания лошадей', 'world:agriculture/20 — Большая российская энциклопедия, статья «Конюшня»'),
  ('obj:stable', 2, 'fact', 'fact', '', 'В конюшне устраивают денники, проход и место для кормов.', 'world:agriculture/20 — учебник «Технология сельскохозяйственного производства»'),
  ('obj:barn', 1, 'essential', 'is_a', 'obj:building', 'амбар — хозяйственная постройка для хранения зерна и других сельскохозяйственных продуктов', 'world:agriculture/20 — Большая российская энциклопедия, статья «Амбар»'),
  ('obj:barn', 2, 'fact', 'fact', '', 'Амбар строят с хорошей вентиляцией, чтобы зерно не отсыревало.', 'world:agriculture/20 — учебник «Технология сельскохозяйственного производства»'),
  ('obj:silo_tower', 1, 'essential', 'is_a', 'obj:building', 'силосная башня — сооружение для хранения силоса', 'world:agriculture/20 — Большая российская энциклопедия, статья «Силосная башня»'),
  ('obj:silo_tower', 2, 'fact', 'fact', '', 'В силосной башне массу уплотняют и укрывают, чтобы внутрь не проходил воздух.', 'world:agriculture/20 — учебник «Технология сельскохозяйственного производства»'),
  ('obj:manure', 1, 'essential', 'is_a', 'obj:fertilizer', 'навоз — органическое удобрение из подстилки и выделений сельскохозяйственных животных', 'world:agriculture/20 — Большая российская энциклопедия, статья «Навоз»'),
  ('obj:manure', 2, 'fact', 'fact', '', 'Навоз вносят в почву, чтобы пополнить запас питательных веществ и улучшить её структуру.', 'world:agriculture/20 — учебник «Технология сельскохозяйственного производства»'),
  ('obj:hotbed', 1, 'essential', 'is_a', 'obj:building', 'парник — низкое сооружение с прозрачным покрытием, в котором выращивают рассаду и ранние овощи', 'world:agriculture/20 — Большая российская энциклопедия, статья «Парник»'),
  ('obj:hotbed', 2, 'fact', 'fact', '', 'Парник защищает растения от холода и сохраняет тепло лучше, чем открытый грунт.', 'world:agriculture/20 — учебник «Технология сельскохозяйственного производства»'),
  ('obj:apiary', 1, 'essential', 'is_a', 'obj:place', 'пасека — место, где размещают ульи с пчёлами', 'world:agriculture/20 — Большая российская энциклопедия, статья «Пасека»'),
  ('obj:apiary', 2, 'fact', 'fact', '', 'На пасеке пчёлы собирают нектар и делают мёд.', 'world:agriculture/20 — учебник «Технология сельскохозяйственного производства»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.agriculture', 'obj:fodder', 'world:agriculture/20'),
  ('dom:technology.agriculture', 'obj:hay', 'world:agriculture/20'),
  ('dom:technology.agriculture', 'obj:silage', 'world:agriculture/20'),
  ('dom:technology.agriculture', 'obj:pasture', 'world:agriculture/20'),
  ('dom:technology.agriculture', 'obj:hayfield', 'world:agriculture/20'),
  ('dom:technology.agriculture', 'obj:livestock_farming', 'world:agriculture/20'),
  ('dom:technology.agriculture', 'obj:crop_farming', 'world:agriculture/20'),
  ('dom:technology.agriculture', 'obj:poultry_house', 'world:agriculture/20'),
  ('dom:technology.agriculture', 'obj:pigsty', 'world:agriculture/20'),
  ('dom:technology.agriculture', 'obj:sheepfold', 'world:agriculture/20'),
  ('dom:technology.agriculture', 'obj:stable', 'world:agriculture/20'),
  ('dom:technology.agriculture', 'obj:barn', 'world:agriculture/20'),
  ('dom:technology.agriculture', 'obj:silo_tower', 'world:agriculture/20'),
  ('dom:technology.agriculture', 'obj:manure', 'world:agriculture/20'),
  ('dom:technology.agriculture', 'obj:hotbed', 'world:agriculture/20'),
  ('dom:technology.agriculture', 'obj:apiary', 'world:agriculture/20');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:agriculture_field_receives_water', 'obj:field', 'sg', 'получать/получить', 'вода:acc_sg', 0, NULL, 'world:agriculture/20'),
  ('ev:agriculture_harvest_collected', 'obj:harvest', 'sg', 'собирать/собрать', 'с поле:gen_sg', 0, NULL, 'world:agriculture/20');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:agriculture_field_receives_water', 'ev:plants_grow', 1, 'world:agriculture/20'),
  ('ev:grain_ripens', 'ev:agriculture_harvest_collected', 1, 'world:agriculture/20');
