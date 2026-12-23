-- Каркас: виды ложек и их назначения с ролями (D-160) — подбор по назначению: «Какая ложка нужна для супа?».
-- Назначение одно — «есть» или «размешивать», а условия разные: что едят и какой объём. Пишет руководитель.
-- Метка строк — source = 'world:cooking/200'. Сведения: общеизвестные столовые приборы (ГОСТ 51162 «Посуда и
-- приборы столовые»: чайная ложка — около 5 мл, десертная — 10 мл, столовая — 15 мл).

DELETE FROM rita_concept WHERE source = 'world:cooking/200';
DELETE FROM rita_relation WHERE source = 'world:cooking/200';
DELETE FROM rita_essence WHERE source = 'world:cooking/200';
DELETE FROM rita_domain_member WHERE source = 'world:cooking/200';
DELETE FROM rita_purpose WHERE source = 'world:cooking/200';
DELETE FROM rita_measure WHERE source = 'world:cooking/200';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:teaspoon', 'object', 'ложка', 'чайный', '', 'f', 'kb', 'world:cooking/200', 'kb', NULL),
  ('obj:dessert_spoon', 'object', 'ложка', 'десертный', '', 'f', 'kb', 'world:cooking/200', 'kb', NULL),
  ('obj:tablespoon', 'object', 'ложка', 'столовый', '', 'f', 'kb', 'world:cooking/200', 'kb', NULL),
  ('act:stir', 'action', 'размешивать', '', '', NULL, 'kb', 'world:cooking/200', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:teaspoon', 'is_a', 'obj:spoon', NULL, 1, 'kb', 'world:cooking/200', 'kb'),
  ('obj:dessert_spoon', 'is_a', 'obj:spoon', NULL, 1, 'kb', 'world:cooking/200', 'kb'),
  ('obj:tablespoon', 'is_a', 'obj:spoon', NULL, 1, 'kb', 'world:cooking/200', 'kb'),
  ('act:stir', 'is_a', 'act:action', NULL, 1, 'kb', 'world:cooking/200', 'kb'),
  ('obj:teaspoon', 'used_for', 'act:stir', NULL, 1, 'kb', 'world:cooking/200', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:teaspoon', 1, 'essential', 'is_a', 'obj:spoon', 'чайная ложка — маленькая ложка, которой размешивают чай и сахар и едят десерт', 'world:cooking/200 — ГОСТ 51162'),
  ('obj:dessert_spoon', 1, 'essential', 'is_a', 'obj:spoon', 'десертная ложка — средняя ложка для десерта и каши', 'world:cooking/200 — ГОСТ 51162'),
  ('obj:tablespoon', 1, 'essential', 'is_a', 'obj:spoon', 'столовая ложка — большая ложка, которой едят суп и кашу', 'world:cooking/200 — ГОСТ 51162'),
  ('act:stir', 1, 'essential', 'is_a', 'act:action', 'размешивать — перемешивать жидкость, чтобы в ней растворилось или распределилось добавленное', 'world:cooking/200');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:everyday.cooking', 'obj:teaspoon', 'world:cooking/200'),
  ('dom:everyday.cooking', 'obj:dessert_spoon', 'world:cooking/200'),
  ('dom:everyday.cooking', 'obj:tablespoon', 'world:cooking/200'),
  ('dom:everyday.cooking', 'act:stir', 'world:cooking/200');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:teaspoon', 'volume', 'объём', 5, 1, 'мл', 'приближённо', 'kb', 'world:cooking/200 — ГОСТ 51162'),
  ('obj:dessert_spoon', 'volume', 'объём', 10, 1, 'мл', 'приближённо', 'kb', 'world:cooking/200 — ГОСТ 51162'),
  ('obj:tablespoon', 'volume', 'объём', 15, 1, 'мл', 'приближённо', 'kb', 'world:cooking/200 — ГОСТ 51162');

-- Назначения: роль object — что (чай, суп), volume — объём, мл.
REPLACE INTO rita_purpose (concept, act, role, value, num, source) VALUES
  ('obj:teaspoon', 'act:stir', 'object', 'чай, кофе, сахар', NULL, 'world:cooking/200'),
  ('obj:teaspoon', 'act:eat', 'object', 'десерт, мороженое, йогурт', NULL, 'world:cooking/200'),
  ('obj:teaspoon', 'act:eat', 'volume', NULL, 5, 'world:cooking/200'),
  ('obj:dessert_spoon', 'act:eat', 'object', 'десерт, каша, торт', NULL, 'world:cooking/200'),
  ('obj:dessert_spoon', 'act:eat', 'volume', NULL, 10, 'world:cooking/200'),
  ('obj:tablespoon', 'act:eat', 'object', 'суп, каша, борщ', NULL, 'world:cooking/200'),
  ('obj:tablespoon', 'act:eat', 'volume', NULL, 15, 'world:cooking/200');
