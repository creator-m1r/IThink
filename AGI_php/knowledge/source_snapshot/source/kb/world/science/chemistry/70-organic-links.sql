-- Химия: органика и вещества жизни (source = 'world:chemistry/70') — связи применения и состава для понятий
-- задачи 2: нефтепродукты, полимеры, каучук, волокна, моющие средства, удобрения, вещества жизни. Сами понятия
-- уже созданы в 60-organic.sql, здесь только ссылки на существующие понятия картины мира, связи и факты.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_relation WHERE source = 'world:chemistry/70';
DELETE FROM rita_essence WHERE source = 'world:chemistry/70';
DELETE FROM rita_domain_member WHERE source = 'world:chemistry/70';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydrocarbon', 'used_for', 'act:keep_warm', NULL, 1, 'kb', 'world:chemistry/70', 'kb'),
  ('obj:methane', 'used_for', 'act:keep_warm', NULL, 1, 'kb', 'world:chemistry/70', 'kb'),
  ('obj:methane', 'used_for', 'act:cook_food', NULL, 2, 'kb', 'world:chemistry/70', 'kb'),
  ('obj:ethanol', 'used_for', 'act:keep_warm', NULL, 1, 'kb', 'world:chemistry/70', 'kb'),
  ('obj:ethanol', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:chemistry/70', 'kb'),
  ('obj:gasoline', 'used_for', 'act:move', NULL, 1, 'kb', 'world:chemistry/70', 'kb'),
  ('obj:gasoline', 'used_for', 'act:carry_people', NULL, 2, 'kb', 'world:chemistry/70', 'kb'),
  ('obj:kerosene', 'used_for', 'act:light', NULL, 1, 'kb', 'world:chemistry/70', 'kb'),
  ('obj:kerosene', 'used_for', 'act:move', NULL, 2, 'kb', 'world:chemistry/70', 'kb'),
  ('obj:diesel_fuel', 'used_for', 'act:carry_cargo', NULL, 1, 'kb', 'world:chemistry/70', 'kb'),
  ('obj:diesel_fuel', 'used_for', 'act:carry_people', NULL, 2, 'kb', 'world:chemistry/70', 'kb'),
  ('obj:mazut', 'used_for', 'act:keep_warm', NULL, 1, 'kb', 'world:chemistry/70', 'kb'),
   ('obj:polymer', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:chemistry/70', 'kb'),
   ('obj:caoutchouc', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:chemistry/70', 'kb'),
   ('obj:synthetic_fiber', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:chemistry/70', 'kb'),
   ('obj:fertilizer', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:chemistry/70', 'kb'),
  ('obj:sugar', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:chemistry/70', 'kb'),
  ('obj:sugar', 'used_for', 'act:eat', NULL, 2, 'kb', 'world:chemistry/70', 'kb'),
  ('obj:starch', 'made_from', 'obj:glucose', NULL, 1, 'kb', 'world:chemistry/70', 'kb'),
  ('obj:starch', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:chemistry/70', 'kb'),
  ('obj:protein', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:chemistry/70', 'kb'),
  ('obj:fat', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:chemistry/70', 'kb'),
  ('obj:fat', 'used_for', 'act:eat', NULL, 2, 'kb', 'world:chemistry/70', 'kb'),
  ('obj:glucose', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:chemistry/70', 'kb'),
  ('obj:cellulose', 'made_from', 'obj:glucose', NULL, 1, 'kb', 'world:chemistry/70', 'kb'),
  ('obj:yeast', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:chemistry/70', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:organic_chemistry', 3, 'fact', 'fact', '', 'Органическая химия изучает строение, свойства и превращения соединений углерода.', 'world:chemistry/70'),
  ('obj:hydrocarbon', 3, 'fact', 'fact', '', 'Нефть и природный газ — природные смеси углеводородов.', 'world:chemistry/70'),
  ('obj:methane', 3, 'fact', 'fact', '', 'Метан используют как топливо и как сырьё для получения водорода и других веществ.', 'world:chemistry/70'),
  ('obj:ethanol', 3, 'fact', 'fact', '', 'Этанол служит растворителем, топливом и сырьём в химической промышленности.', 'world:chemistry/70'),
  ('obj:carbohydrate', 3, 'fact', 'fact', '', 'Углеводы делят на простые сахара и сложные углеводы, такие как крахмал и клетчатка.', 'world:chemistry/70'),
  ('obj:sugar', 3, 'fact', 'fact', '', 'Сахар используют в пищевой промышленности и как сырьё для брожения.', 'world:chemistry/70'),
  ('obj:starch', 3, 'fact', 'fact', '', 'Крахмал состоит из остатков глюкозы, соединённых в длинные цепи.', 'world:chemistry/70'),
  ('obj:protein', 3, 'fact', 'fact', '', 'Белки построены из остатков аминокислот, соединённых в длинные цепи.', 'world:chemistry/70'),
  ('obj:fat', 3, 'fact', 'fact', '', 'Жиры используют в пищу, для получения мыла и как сырьё в химической промышленности.', 'world:chemistry/70'),
  ('obj:amino_acid', 3, 'fact', 'fact', '', 'Аминокислоты применяют в пищевой промышленности и для получения лекарственных веществ.', 'world:chemistry/70'),
  ('obj:glucose', 3, 'fact', 'fact', '', 'Глюкозу получают из крахмала и используют в пищевой промышленности.', 'world:chemistry/70'),
  ('obj:cellulose', 3, 'fact', 'fact', '', 'Из клетчатки получают бумагу, картон и искусственные волокна.', 'world:chemistry/70'),
  ('obj:petroleum_product', 3, 'fact', 'fact', '', 'Перегонка нефти разделяет её на фракции с разными температурами кипения.', 'world:chemistry/70'),
   ('obj:gasoline', 3, 'fact', 'fact', '', 'Бензин — лёгкая топливная фракция нефти, состоящая главным образом из смеси углеводородов.', 'world:chemistry/70'),
  ('obj:kerosene', 3, 'fact', 'fact', '', 'Керосин занимает промежуточное положение между бензином и дизельным топливом по температуре кипения.', 'world:chemistry/70'),
  ('obj:diesel_fuel', 3, 'fact', 'fact', '', 'Дизельное топливо — средняя фракция нефти.', 'world:chemistry/70'),
  ('obj:mazut', 3, 'fact', 'fact', '', 'Из мазута получают смазочные масла и другие тяжёлые нефтепродукты.', 'world:chemistry/70'),
  ('obj:polymer', 3, 'fact', 'fact', '', 'Природные полимеры — белок, крахмал и клетчатка; полиэтилен и капрон — синтетические.', 'world:chemistry/70'),
  ('obj:caoutchouc', 3, 'fact', 'fact', '', 'Каучук используют для изготовления шин, уплотнений и эластичных изделий.', 'world:chemistry/70'),
  ('obj:synthetic_fiber', 3, 'fact', 'fact', '', 'Синтетические волокна получают из полимеров, а исходное сырьё для них дают нефть и природный газ.', 'world:chemistry/70'),
   ('obj:detergent', 3, 'fact', 'fact', '', 'Мыло — моющее средство, которое получают взаимодействием жиров или масел со щёлочью.', 'world:chemistry/70'),
  ('obj:fertilizer', 3, 'fact', 'fact', '', 'Минеральные удобрения получают на химических заводах, а органические — из отходов животноводства и растительных остатков.', 'world:chemistry/70'),
  ('obj:yeast', 3, 'fact', 'fact', '', 'Дрожжи используют в хлебопечении и виноделии.', 'world:chemistry/70'),
  ('obj:carbon_dioxide', 3, 'fact', 'fact', '', 'Твёрдый углекислый газ применяют для охлаждения.', 'world:chemistry/70');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.chemistry', 'obj:rubber', 'world:chemistry/70'),
  ('dom:science.chemistry', 'obj:polyethylene', 'world:chemistry/70'),
  ('dom:science.chemistry', 'obj:nylon', 'world:chemistry/70');
