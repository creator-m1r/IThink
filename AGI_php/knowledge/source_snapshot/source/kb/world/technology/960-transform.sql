-- Техника: изделия-доноры для трансформа (Rita/docs/06-WORLD-GRAPH.md, раздел 11; Rita/docs/20-PHP-BRAIN.md,
-- раздел 6.13): полка, стремянка, ящик — с существенными признаками, частями и назначением, чтобы Рита могла
-- собрать «стол с полкой» или «стул-стремянку» и проверить, что сущность основы сохранилась.
-- Метка строк — source = 'world:technology/960'. Источник: Большая российская энциклопедия, статьи «Мебель»,
-- «Лестница»; ГОСТ 20400-2013 «Продукция мебельного производства. Термины и определения».

DELETE FROM rita_concept WHERE source = 'world:technology/960';
DELETE FROM rita_relation WHERE source = 'world:technology/960';
DELETE FROM rita_essence WHERE source = 'world:technology/960';
DELETE FROM rita_domain_member WHERE source = 'world:technology/960';
DELETE FROM rita_sense WHERE source = 'world:technology/960';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:stepladder', 'object', 'стремянка', '', '', 'f', 'kb', 'world:technology/960', 'kb', NULL),
  ('obj:lamp', 'object', 'лампа', '', '', 'f', 'kb', 'world:technology/960', 'kb', NULL),
  ('obj:step', 'object', 'ступенька', '', '', 'f', 'kb', 'world:technology/960', 'kb', NULL),
  ('act:climb', 'action', 'подниматься', '', 'на высота:acc_sg', NULL, 'kb', 'world:technology/960', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:shelf', 'used_for', 'act:store', NULL, 1, 'kb', 'world:technology/960', 'kb'),
  ('obj:shelf', 'made_of', 'obj:wood', NULL, 1, 'kb', 'world:technology/960', 'kb'),
  ('obj:drawer', 'used_for', 'act:store', NULL, 1, 'kb', 'world:technology/960', 'kb'),
  ('obj:stepladder', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:technology/960', 'kb'),
  ('obj:stepladder', 'has_part', 'obj:step', 3, 1, 'kb', 'world:technology/960', 'kb'),
  ('obj:stepladder', 'used_for', 'act:climb', NULL, 1, 'kb', 'world:technology/960', 'kb'),
  ('obj:stepladder', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:technology/960', 'kb'),
  ('obj:lamp', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:technology/960', 'kb'),
  ('obj:lamp', 'used_for', 'act:light', NULL, 1, 'kb', 'world:technology/960', 'kb'),
  ('obj:step', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:technology/960', 'kb'),
  ('act:climb', 'is_a', 'act:action', NULL, 1, 'kb', 'world:technology/960', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:stepladder', 1, 'essential', 'has_part', 'obj:step', 'стремянка — складная лестница со ступеньками, которая стоит сама, без опоры о стену', 'world:technology/960'),
  ('act:climb', 1, 'essential', 'is_a', 'act:action', 'подниматься на высоту — переходить снизу вверх, чтобы достать то, что высоко', 'world:technology/960'),
  ('obj:lamp', 1, 'essential', 'used_for', 'act:light', 'лампа — прибор, который светит, когда к нему подводят электричество', 'world:technology/960'),
  ('obj:step', 1, 'essential', 'is_a', 'obj:part', 'ступенька — опора для ноги, когда поднимаются на высоту', 'world:technology/960');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology', 'obj:stepladder', 'world:technology/960'),
  ('dom:technology', 'obj:lamp', 'world:technology/960'),
  ('dom:technology', 'act:store', 'world:technology/960'),
  ('dom:technology', 'act:climb', 'world:technology/960');

