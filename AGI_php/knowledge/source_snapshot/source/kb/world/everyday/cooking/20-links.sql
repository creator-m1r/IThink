-- Быт: кулинария — связи продуктов и блюд: из чего их делают (made_from), для чего используют
-- (used_for), уточняющие факты и членство общих продуктов в области. Сами понятия созданы в
-- 10-concepts.sql; здесь только связи и факты.
-- Метка строк — source = 'world:cooking/20'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники сведений: Большая российская энциклопедия, статьи «Пища», «Кулинария», «Мясо», «Рыба»,
-- «Молоко», «Растительные масла», «Соль поваренная», «Сахар», «Хлеб»; учебник «Технология
-- приготовления пищи», разделы о супах, кашах, макаронных изделиях, салатах, тесте и напитках.

DELETE FROM rita_relation WHERE source = 'world:cooking/20';
DELETE FROM rita_essence WHERE source = 'world:cooking/20';
DELETE FROM rita_domain_member WHERE source = 'world:cooking/20';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:porridge', 'made_from', 'obj:cereal', NULL, 2, 'kb', 'world:cooking/20', 'kb'),
  ('obj:porridge', 'made_from', 'obj:water', NULL, 3, 'kb', 'world:cooking/20', 'kb'),
  ('obj:porridge', 'made_from', 'obj:milk', NULL, 4, 'kb', 'world:cooking/20', 'kb'),
  ('obj:salad', 'made_from', 'obj:vegetable_oil', NULL, 2, 'kb', 'world:cooking/20', 'kb'),
  ('obj:salad', 'made_from', 'obj:table_salt', NULL, 3, 'kb', 'world:cooking/20', 'kb'),
  ('obj:pancake', 'made_from', 'obj:sugar', NULL, 4, 'kb', 'world:cooking/20', 'kb'),
  ('obj:pancake', 'made_from', 'obj:table_salt', NULL, 5, 'kb', 'world:cooking/20', 'kb'),
  ('obj:egg', 'used_for', 'act:eat', NULL, 2, 'kb', 'world:cooking/20', 'kb'),
  ('obj:meat', 'used_for', 'act:eat', NULL, 2, 'kb', 'world:cooking/20', 'kb'),
  ('obj:fish_food', 'used_for', 'act:eat', NULL, 2, 'kb', 'world:cooking/20', 'kb'),
  ('obj:vegetable_oil', 'used_for', 'act:eat', NULL, 2, 'kb', 'world:cooking/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:cooking', 3, 'fact', 'fact', '', 'Кулинария включает подготовку продуктов, их тепловую обработку и подачу готового блюда.', 'world:cooking/20'),
  ('obj:ingredient', 3, 'fact', 'fact', '', 'Один и тот же продукт может быть ингредиентом разных блюд.', 'world:cooking/20'),
  ('obj:spice', 3, 'fact', 'fact', '', 'Специи используют для изменения вкуса и запаха пищи.', 'world:cooking/20'),
  ('obj:table_salt', 3, 'fact', 'fact', '', 'Поваренная соль растворяется в воде и придаёт блюду солёный вкус.', 'world:cooking/20'),
  ('obj:vegetable_oil', 3, 'fact', 'fact', '', 'Растительное масло используют для жарки, заправки салатов и выпечки.', 'world:cooking/20'),
  ('obj:egg', 3, 'fact', 'fact', '', 'Яйца добавляют в тесто и фарш, чтобы связать продукты в одно целое.', 'world:cooking/20'),
  ('obj:meat', 3, 'fact', 'fact', '', 'В мясе содержатся белки, жиры и минеральные вещества.', 'world:cooking/20'),
  ('obj:fish_food', 3, 'fact', 'fact', '', 'Мясо рыбы содержит белки, жиры и минеральные вещества.', 'world:cooking/20'),
  ('obj:porridge', 3, 'fact', 'fact', '', 'Густоту каши задают количеством крупы: чем её больше, тем гуще каша.', 'world:cooking/20'),
  ('obj:pasta', 3, 'fact', 'fact', '', 'Макароны варят в кипящей подсоленной воде, пока они не станут мягкими.', 'world:cooking/20'),
  ('obj:salad', 3, 'fact', 'fact', '', 'Салат может включать свежие или предварительно обработанные продукты и заправку.', 'world:cooking/20'),
  ('obj:pie', 3, 'fact', 'fact', '', 'Пирог состоит из теста и может иметь начинку из фруктов, ягод, овощей, мяса или других продуктов.', 'world:cooking/20'),
  ('obj:pancake', 3, 'fact', 'fact', '', 'Жидкое тесто наливают на разогретую сковороду тонким слоем и обжаривают с двух сторон.', 'world:cooking/20'),
  ('obj:compote', 3, 'fact', 'fact', '', 'Компот готовят из свежих, сушёных или замороженных плодов и воды.', 'world:cooking/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:everyday.cooking', 'obj:flour', 'world:cooking/20'),
  ('dom:everyday.cooking', 'obj:milk', 'world:cooking/20'),
  ('dom:everyday.cooking', 'obj:water', 'world:cooking/20'),
  ('dom:everyday.cooking', 'obj:cereal', 'world:cooking/20'),
  ('dom:everyday.cooking', 'obj:vegetable', 'world:cooking/20'),
  ('dom:everyday.cooking', 'obj:fruit', 'world:cooking/20'),
  ('dom:everyday.cooking', 'obj:berry', 'world:cooking/20'),
  ('dom:everyday.cooking', 'obj:bread', 'world:cooking/20'),
  ('dom:everyday.cooking', 'obj:cream', 'world:cooking/20'),
  ('dom:everyday.cooking', 'obj:cheese', 'world:cooking/20'),
  ('dom:everyday.cooking', 'obj:butter', 'world:cooking/20'),
  ('dom:everyday.cooking', 'obj:potato', 'world:cooking/20'),
  ('dom:everyday.cooking', 'obj:carrot', 'world:cooking/20'),
  ('dom:everyday.cooking', 'obj:cabbage', 'world:cooking/20'),
  ('dom:everyday.cooking', 'obj:onion', 'world:cooking/20'),
  ('dom:everyday.cooking', 'obj:tomato', 'world:cooking/20'),
  ('dom:everyday.cooking', 'obj:soup', 'world:cooking/20'),
  ('dom:everyday.cooking', 'obj:sugar', 'world:cooking/20');
