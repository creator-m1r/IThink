-- Сельское хозяйство: новые базовые понятия — агрономия и специалист, сорняки,
-- плодовый сад и виноградник, грядка, сельскохозяйственные работы, защита растений,
-- хранение зерна, агрохимикаты и сельскохозяйственный дрон, а также овощеводство,
-- плодоводство и сельскохозяйственный скот. Метка строк — world:agriculture/60.
-- Источники сведений: Большая российская энциклопедия, статьи «Агрономия», «Агроном»,
-- «Зерно», «Сорные растения», «Садоводство», «Виноградарство», «Дойка», «Разведение»,
-- «Пестициды», «Агрохимикаты», «Овощеводство», «Плодоводство», «Животноводство»;
-- учебники «Общее земледелие», «Растениеводство» и «Агрохимия».

DELETE FROM rita_concept WHERE source = 'world:agriculture/60';
DELETE FROM rita_relation WHERE source = 'world:agriculture/60';
DELETE FROM rita_essence WHERE source = 'world:agriculture/60';
DELETE FROM rita_domain_member WHERE source = 'world:agriculture/60';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:agronomy', 'object', 'агрономия', '', '', 'f', 'kb', 'world:agriculture/60', 'kb', NULL),
  ('obj:agronomist', 'object', 'агроном', '', '', 'm', 'kb', 'world:agriculture/60', 'kb', NULL),
  ('obj:weed', 'object', 'сорняк', '', '', 'm', 'kb', 'world:agriculture/60', 'kb', NULL),
  ('obj:orchard', 'object', 'сад', 'плодовый', '', 'm', 'kb', 'world:agriculture/60', 'kb', NULL),
  ('obj:vineyard', 'object', 'виноградник', '', '', 'm', 'kb', 'world:agriculture/60', 'kb', NULL),
  ('obj:seedbed', 'object', 'грядка', '', '', 'f', 'kb', 'world:agriculture/60', 'kb', NULL),
  ('obj:drainage_agri', 'object', 'осушение', '', '', 'n', 'kb', 'world:agriculture/60', 'kb', NULL),
  ('obj:milking', 'object', 'дойка', '', '', 'f', 'kb', 'world:agriculture/60', 'kb', NULL),
  ('obj:breeding_agri', 'object', 'разведение', '', '', 'n', 'kb', 'world:agriculture/60', 'kb', NULL),
  ('obj:pesticide', 'object', 'пестицид', '', '', 'm', 'kb', 'world:agriculture/60', 'kb', NULL),
  ('obj:agrochemical', 'object', 'агрохимикат', '', '', 'm', 'kb', 'world:agriculture/60', 'kb', NULL),
  ('obj:agri_drone', 'object', 'дрон', 'сельскохозяйственный', '', 'm', 'kb', 'world:agriculture/60', 'kb', NULL),
  ('obj:grain_storage', 'object', 'хранение', '', 'зерно:gen_sg', 'n', 'kb', 'world:agriculture/60', 'kb', NULL),
  ('obj:plant_protection', 'object', 'защита', '', 'растение:gen_pl', 'f', 'kb', 'world:agriculture/60', 'kb', NULL),
  ('obj:vegetable_growing', 'object', 'овощеводство', '', '', 'n', 'kb', 'world:agriculture/60', 'kb', NULL),
  ('obj:fruit_growing', 'object', 'плодоводство', '', '', 'n', 'kb', 'world:agriculture/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:agronomy', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:agriculture/60', 'kb'),
  ('obj:agronomist', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:agriculture/60', 'kb'),
  ('obj:weed', 'is_a', 'obj:plant', NULL, 1, 'kb', 'world:agriculture/60', 'kb'),
  ('obj:orchard', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:agriculture/60', 'kb'),
  ('obj:vineyard', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:agriculture/60', 'kb'),
  ('obj:seedbed', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:agriculture/60', 'kb'),
  ('obj:drainage_agri', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/60', 'kb'),
  ('obj:milking', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/60', 'kb'),
  ('obj:breeding_agri', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/60', 'kb'),
  ('obj:pesticide', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:agriculture/60', 'kb'),
  ('obj:agrochemical', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:agriculture/60', 'kb'),
  ('obj:agri_drone', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:agriculture/60', 'kb'),
  ('obj:grain_storage', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/60', 'kb'),
  ('obj:plant_protection', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/60', 'kb'),
  ('obj:vegetable_growing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/60', 'kb'),
  ('obj:fruit_growing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/60', 'kb'),
  ('obj:orchard', 'has_part', 'obj:tree', NULL, 1, 'kb', 'world:agriculture/60', 'kb'),
  ('obj:plant_protection', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/60', 'kb'),
  ('obj:vegetable_growing', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/60', 'kb'),
  ('obj:fruit_growing', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:agronomy', 1, 'essential', 'is_a', 'obj:science', 'агрономия — наука о выращивании растений и рациональном использовании земли', 'world:agriculture/60 — Большая российская энциклопедия, статья «Агрономия»'),
  ('obj:agronomist', 1, 'essential', 'is_a', 'obj:specialist', 'агроном — специалист по выращиванию растений, почве и организации сельскохозяйственных работ', 'world:agriculture/60 — Большая российская энциклопедия, статья «Агроном»'),
  ('obj:weed', 1, 'essential', 'is_a', 'obj:plant', 'сорняк — дикорастущее растение, которое растёт среди культур и мешает им', 'world:agriculture/60 — Большая российская энциклопедия, статья «Сорные растения»'),
  ('obj:orchard', 1, 'essential', 'is_a', 'obj:place', 'плодовый сад — участок с плодовыми деревьями и кустарниками, выращиваемыми ради урожая', 'world:agriculture/60 — Большая российская энциклопедия, статья «Садоводство»'),
  ('obj:vineyard', 1, 'essential', 'is_a', 'obj:place', 'виноградник — участок, на котором выращивают виноград', 'world:agriculture/60 — Большая российская энциклопедия, статья «Виноградарство»'),
  ('obj:seedbed', 1, 'essential', 'is_a', 'obj:place', 'грядка — небольшой обработанный участок почвы для выращивания растений', 'world:agriculture/60 — учебник «Овощеводство»'),
  ('obj:drainage_agri', 1, 'essential', 'is_a', 'obj:activity', 'осушение — удаление лишней воды из почвы и сельскохозяйственных земель', 'world:agriculture/60 — Большая российская энциклопедия, статья «Осушение земель»'),
  ('obj:milking', 1, 'essential', 'is_a', 'obj:activity', 'дойка — получение молока от сельскохозяйственных животных', 'world:agriculture/60 — Большая российская энциклопедия, статья «Дойка»'),
  ('obj:breeding_agri', 1, 'essential', 'is_a', 'obj:activity', 'разведение — воспроизводство и выращивание сельскохозяйственных животных', 'world:agriculture/60 — Большая российская энциклопедия, статья «Животноводство»'),
  ('obj:pesticide', 1, 'essential', 'is_a', 'obj:substance', 'пестицид — вещество для защиты растений и животных от вредных организмов', 'world:agriculture/60 — Большая российская энциклопедия, статья «Пестициды»'),
  ('obj:agrochemical', 1, 'essential', 'is_a', 'obj:substance', 'агрохимикат — химическое вещество или смесь для питания растений и регулирования свойств почвы', 'world:agriculture/60 — Большая российская энциклопедия, статья «Агрохимия»'),
  ('obj:agri_drone', 1, 'essential', 'is_a', 'obj:device', 'сельскохозяйственный дрон — беспилотное устройство для наблюдения за полями и обработки посевов', 'world:agriculture/60 — учебник «Точное земледелие»'),
  ('obj:grain_storage', 1, 'essential', 'is_a', 'obj:activity', 'хранение зерна — сохранение зерновой продукции с контролем влажности, температуры и вредителей', 'world:agriculture/60 — учебник «Технология хранения и переработки зерна»'),
  ('obj:plant_protection', 1, 'essential', 'is_a', 'obj:activity', 'защита растений — система мер против вредителей, болезней и сорняков', 'world:agriculture/60 — Большая российская энциклопедия, статья «Защита растений»'),
  ('obj:vegetable_growing', 1, 'essential', 'is_a', 'obj:activity', 'овощеводство — отрасль растениеводства, выращивающая овощные культуры', 'world:agriculture/60 — Большая российская энциклопедия, статья «Овощеводство»'),
  ('obj:fruit_growing', 1, 'essential', 'is_a', 'obj:activity', 'плодоводство — отрасль растениеводства, выращивающая плодовые и ягодные культуры', 'world:agriculture/60 — Большая российская энциклопедия, статья «Плодоводство»');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:agronomy', 2, 'fact', 'fact', '', 'Агрономия объединяет сведения о почве, растениях и технологии их выращивания.', 'world:agriculture/60 — Большая российская энциклопедия, статья «Агрономия»'),
  ('obj:weed', 2, 'fact', 'fact', '', 'Сорняки конкурируют с культурными растениями за воду, свет и питательные вещества.', 'world:agriculture/60 — учебник «Общее земледелие»'),
  ('obj:pesticide', 2, 'fact', 'fact', '', 'Пестициды применяют по правилам, чтобы снизить вред для людей и окружающей среды.', 'world:agriculture/60 — Большая российская энциклопедия, статья «Пестициды»'),
  ('obj:agri_drone', 2, 'fact', 'fact', '', 'Сельскохозяйственный дрон может получать изображения посевов с высоты.', 'world:agriculture/60 — учебник «Точное земледелие»'),
  ('obj:grain_storage', 2, 'fact', 'fact', '', 'При повышенной влажности зерно может самосогреваться и портиться.', 'world:agriculture/60 — учебник «Технология хранения и переработки зерна»'),
  ('obj:plant_protection', 2, 'fact', 'fact', '', 'Защита растений сочетает агротехнические, биологические и химические меры.', 'world:agriculture/60 — Большая российская энциклопедия, статья «Защита растений»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.agriculture', 'obj:agronomy', 'world:agriculture/60'),
  ('dom:technology.agriculture', 'obj:agronomist', 'world:agriculture/60'),
  ('dom:technology.agriculture', 'obj:weed', 'world:agriculture/60'),
  ('dom:technology.agriculture', 'obj:orchard', 'world:agriculture/60'),
  ('dom:technology.agriculture', 'obj:vineyard', 'world:agriculture/60'),
  ('dom:technology.agriculture', 'obj:seedbed', 'world:agriculture/60'),
  ('dom:technology.agriculture', 'obj:drainage_agri', 'world:agriculture/60'),
  ('dom:technology.agriculture', 'obj:milking', 'world:agriculture/60'),
  ('dom:technology.agriculture', 'obj:breeding_agri', 'world:agriculture/60'),
  ('dom:technology.agriculture', 'obj:pesticide', 'world:agriculture/60'),
  ('dom:technology.agriculture', 'obj:agrochemical', 'world:agriculture/60'),
  ('dom:technology.agriculture', 'obj:agri_drone', 'world:agriculture/60'),
  ('dom:technology.agriculture', 'obj:grain_storage', 'world:agriculture/60'),
  ('dom:technology.agriculture', 'obj:plant_protection', 'world:agriculture/60'),
  ('dom:technology.agriculture', 'obj:vegetable_growing', 'world:agriculture/60'),
  ('dom:technology.agriculture', 'obj:fruit_growing', 'world:agriculture/60');
