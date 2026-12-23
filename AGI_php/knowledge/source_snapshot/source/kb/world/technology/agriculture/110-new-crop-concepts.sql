-- Сельское хозяйство: базовые понятия о культурных растениях, продукции и обработке почвы.
-- Метка строк — source = 'world:agriculture/110'.
-- Источники сведений: Большая российская энциклопедия, статьи «Растениеводство», «Зерновые культуры»,
-- «Корнеплодные культуры», «Масличные культуры», «Зерно», «Плодородие почвы», «Обработка почвы»;
-- учебники «Общее земледелие», «Растениеводство» и «Технология сельскохозяйственного производства».

DELETE FROM rita_concept WHERE source = 'world:agriculture/110';
DELETE FROM rita_relation WHERE source = 'world:agriculture/110';
DELETE FROM rita_essence WHERE source = 'world:agriculture/110';
DELETE FROM rita_domain_member WHERE source = 'world:agriculture/110';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:agri_crop', 'object', 'растение', 'культурный', '', 'n', 'kb', 'world:agriculture/110', 'kb', NULL),
  ('obj:grain_crop', 'object', 'культура', 'зерновой', '', 'f', 'kb', 'world:agriculture/110', 'kb', NULL),
  ('obj:root_crop', 'object', 'культура', 'корнеплодный', '', 'f', 'kb', 'world:agriculture/110', 'kb', NULL),
  ('obj:oilseed_crop', 'object', 'культура', 'масличный', '', 'f', 'kb', 'world:agriculture/110', 'kb', NULL),
  ('obj:legume_crop', 'object', 'культура', 'бобовый', '', 'f', 'kb', 'world:agriculture/110', 'kb', NULL),
  ('obj:forage_crop', 'object', 'культура', 'кормовой', '', 'f', 'kb', 'world:agriculture/110', 'kb', NULL),
  ('obj:agri_grain', 'object', 'зерно', 'сельскохозяйственный', '', 'n', 'kb', 'world:agriculture/110', 'kb', NULL),
  ('obj:planting_material', 'object', 'материал', 'посадочный', '', 'm', 'kb', 'world:agriculture/110', 'kb', NULL),
  ('obj:agricultural_product', 'object', 'продукция', 'сельскохозяйственный', '', 'f', 'kb', 'world:agriculture/110', 'kb', NULL),
  ('obj:agricultural_land', 'object', 'угодье', 'сельскохозяйственный', '', 'n', 'kb', 'world:agriculture/110', 'kb', NULL),
  ('obj:soil_fertility', 'object', 'плодородие', '', 'почва:gen_sg', 'n', 'kb', 'world:agriculture/110', 'kb', NULL),
  ('obj:fertilization', 'object', 'внесение', '', 'удобрение:gen_sg', 'n', 'kb', 'world:agriculture/110', 'kb', NULL),
  ('obj:soil_tillage', 'object', 'обработка', '', 'почва:gen_sg', 'f', 'kb', 'world:agriculture/110', 'kb', NULL),
  ('obj:plowing', 'object', 'вспашка', '', '', 'f', 'kb', 'world:agriculture/110', 'kb', NULL),
  ('obj:threshing', 'object', 'обмолот', '', '', 'm', 'kb', 'world:agriculture/110', 'kb', NULL),
  ('obj:weed_control', 'object', 'борьба', '', 'с сорняк:ins_pl', 'f', 'kb', 'world:agriculture/110', 'kb', NULL),
  ('obj:crop_yield', 'object', 'урожайность', '', '', 'f', 'kb', 'world:agriculture/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:agri_crop', 'is_a', 'obj:plant', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:grain_crop', 'is_a', 'obj:agri_crop', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:root_crop', 'is_a', 'obj:agri_crop', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:oilseed_crop', 'is_a', 'obj:agri_crop', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:legume_crop', 'is_a', 'obj:agri_crop', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:forage_crop', 'is_a', 'obj:agri_crop', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:agri_grain', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:planting_material', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:agricultural_product', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:agricultural_land', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:soil_fertility', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:fertilization', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:soil_tillage', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:plowing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:threshing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:weed_control', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:crop_yield', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:grain_crop', 'has_part', 'obj:agri_grain', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:agricultural_product', 'has_part', 'obj:harvest', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:fertilization', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:soil_tillage', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:plowing', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:threshing', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/110', 'kb'),
  ('obj:weed_control', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:agri_crop', 1, 'essential', 'is_a', 'obj:plant', 'культурное растение — растение, которое человек выращивает для получения продукции', 'world:agriculture/110 — Большая российская энциклопедия, статья «Растениеводство»'),
  ('obj:grain_crop', 1, 'essential', 'is_a', 'obj:agri_crop', 'зерновая культура — культурное растение, выращиваемое главным образом ради зерна', 'world:agriculture/110 — Большая российская энциклопедия, статья «Зерновые культуры»'),
  ('obj:root_crop', 1, 'essential', 'is_a', 'obj:agri_crop', 'корнеплодная культура — культурное растение, у которого утолщённый корень используют как продукцию', 'world:agriculture/110 — Большая российская энциклопедия, статья «Корнеплодные культуры»'),
  ('obj:oilseed_crop', 1, 'essential', 'is_a', 'obj:agri_crop', 'масличная культура — культурное растение, из семян или плодов которого получают растительное масло', 'world:agriculture/110 — Большая российская энциклопедия, статья «Масличные культуры»'),
  ('obj:legume_crop', 1, 'essential', 'is_a', 'obj:agri_crop', 'бобовая культура — культурное растение, образующее плод-боб и богатые белком семена', 'world:agriculture/110 — Большая российская энциклопедия, статья «Зернобобовые культуры»'),
  ('obj:forage_crop', 1, 'essential', 'is_a', 'obj:agri_crop', 'кормовая культура — культурное растение, выращиваемое для заготовки корма животным', 'world:agriculture/110 — учебник «Растениеводство»'),
  ('obj:agri_grain', 1, 'essential', 'is_a', 'obj:food', 'сельскохозяйственное зерно — сухой плод или семя злаковой культуры, полученный при выращивании и уборке', 'world:agriculture/110 — Большая российская энциклопедия, статья «Зерно»'),
  ('obj:planting_material', 1, 'essential', 'is_a', 'obj:material', 'посадочный материал — семена, клубни, луковицы или части растений для размножения культур', 'world:agriculture/110 — учебник «Растениеводство»'),
  ('obj:agricultural_product', 1, 'essential', 'is_a', 'obj:food', 'сельскохозяйственная продукция — продукты растениеводства и животноводства, полученные в хозяйстве', 'world:agriculture/110 — Большая российская энциклопедия, статья «Сельское хозяйство»'),
  ('obj:agricultural_land', 1, 'essential', 'is_a', 'obj:place', 'сельскохозяйственное угодье — участок земли, используемый для выращивания растений или выпаса животных', 'world:agriculture/110 — Большая российская энциклопедия, статья «Сельскохозяйственные угодья»'),
  ('obj:soil_fertility', 1, 'essential', 'is_a', 'obj:physical_quantity', 'плодородие почвы — способность почвы обеспечивать растения водой, воздухом и питательными веществами', 'world:agriculture/110 — Большая российская энциклопедия, статья «Плодородие почвы»'),
  ('obj:fertilization', 1, 'essential', 'is_a', 'obj:activity', 'внесение удобрения — добавление в почву или к растениям веществ для питания культур', 'world:agriculture/110 — учебник «Агрохимия»'),
  ('obj:soil_tillage', 1, 'essential', 'is_a', 'obj:activity', 'обработка почвы — механическое воздействие на почву для подготовки её к посеву и уходу за растениями', 'world:agriculture/110 — Большая российская энциклопедия, статья «Обработка почвы»'),
  ('obj:plowing', 1, 'essential', 'is_a', 'obj:activity', 'вспашка — обработка почвы плугом с оборотом пласта', 'world:agriculture/110 — Большая российская энциклопедия, статья «Вспашка»'),
  ('obj:threshing', 1, 'essential', 'is_a', 'obj:activity', 'обмолот — отделение зерна от колосьев, метёлок или бобов', 'world:agriculture/110 — Большая российская энциклопедия, статья «Обмолот»'),
  ('obj:weed_control', 1, 'essential', 'is_a', 'obj:activity', 'борьба с сорняками — меры по уменьшению численности сорных растений в посевах', 'world:agriculture/110 — учебник «Общее земледелие»'),
  ('obj:crop_yield', 1, 'essential', 'is_a', 'obj:physical_quantity', 'урожайность — количество сельскохозяйственной продукции с единицы площади', 'world:agriculture/110 — Большая российская энциклопедия, статья «Урожайность»');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:grain_crop', 2, 'fact', 'fact', '', 'К зерновым культурам относят пшеницу, рожь, ячмень, овёс, кукурузу и рис.', 'world:agriculture/110 — Большая российская энциклопедия, статья «Зерновые культуры»'),
  ('obj:legume_crop', 2, 'fact', 'fact', '', 'Бобовые культуры обогащают почву соединениями азота благодаря симбиозу с клубеньковыми бактериями.', 'world:agriculture/110 — учебник «Растениеводство»'),
  ('obj:soil_fertility', 2, 'fact', 'fact', '', 'Плодородие почвы зависит от содержания органического вещества, воды, воздуха и доступных питательных элементов.', 'world:agriculture/110 — Большая российская энциклопедия, статья «Плодородие почвы»'),
  ('obj:soil_tillage', 2, 'fact', 'fact', '', 'Обработку почвы выбирают с учётом её влажности, механического состава и выращиваемой культуры.', 'world:agriculture/110 — учебник «Общее земледелие»'),
  ('obj:crop_yield', 2, 'fact', 'fact', '', 'Урожайность выражают отношением массы урожая к площади посева.', 'world:agriculture/110 — Большая российская энциклопедия, статья «Урожайность»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.agriculture', 'obj:agri_crop', 'world:agriculture/110'),
  ('dom:technology.agriculture', 'obj:grain_crop', 'world:agriculture/110'),
  ('dom:technology.agriculture', 'obj:root_crop', 'world:agriculture/110'),
  ('dom:technology.agriculture', 'obj:oilseed_crop', 'world:agriculture/110'),
  ('dom:technology.agriculture', 'obj:legume_crop', 'world:agriculture/110'),
  ('dom:technology.agriculture', 'obj:forage_crop', 'world:agriculture/110'),
  ('dom:technology.agriculture', 'obj:agri_grain', 'world:agriculture/110'),
  ('dom:technology.agriculture', 'obj:planting_material', 'world:agriculture/110'),
  ('dom:technology.agriculture', 'obj:agricultural_product', 'world:agriculture/110'),
  ('dom:technology.agriculture', 'obj:agricultural_land', 'world:agriculture/110'),
  ('dom:technology.agriculture', 'obj:soil_fertility', 'world:agriculture/110'),
  ('dom:technology.agriculture', 'obj:fertilization', 'world:agriculture/110'),
  ('dom:technology.agriculture', 'obj:soil_tillage', 'world:agriculture/110'),
  ('dom:technology.agriculture', 'obj:plowing', 'world:agriculture/110'),
  ('dom:technology.agriculture', 'obj:threshing', 'world:agriculture/110'),
  ('dom:technology.agriculture', 'obj:weed_control', 'world:agriculture/110'),
  ('dom:technology.agriculture', 'obj:crop_yield', 'world:agriculture/110');
