-- Ботаника: перекрёстные связи растений с понятиями других областей картины мира.
-- Метка строк — source = 'world:botany/410'.

DELETE FROM rita_relation WHERE source = 'world:botany/410';
DELETE FROM rita_domain_member WHERE source = 'world:botany/410';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:plant', 'is_a', 'obj:organism', NULL, 2, 'kb', 'world:botany/410', 'kb'),
  ('obj:plant', 'part_of', 'obj:ecosystem', NULL, 1, 'kb', 'world:botany/410', 'kb'),
  ('obj:plant', 'part_of', 'obj:forest', NULL, 1, 'kb', 'world:botany/410', 'kb'),
  ('obj:tree', 'part_of', 'obj:forest', NULL, 1, 'kb', 'world:botany/410', 'kb'),
  ('obj:birch', 'part_of', 'obj:forest', NULL, 1, 'kb', 'world:botany/410', 'kb'),
  ('obj:oak', 'part_of', 'obj:forest', NULL, 1, 'kb', 'world:botany/410', 'kb'),
  ('obj:pine', 'part_of', 'obj:forest', NULL, 1, 'kb', 'world:botany/410', 'kb'),
  ('obj:spruce', 'part_of', 'obj:forest', NULL, 1, 'kb', 'world:botany/410', 'kb'),
  ('obj:root', 'made_of', 'obj:cell', NULL, 1, 'kb', 'world:botany/410', 'kb'),
  ('obj:stem', 'made_of', 'obj:cell', NULL, 1, 'kb', 'world:botany/410', 'kb'),
  ('obj:leaf', 'made_of', 'obj:cell', NULL, 1, 'kb', 'world:botany/410', 'kb'),
  ('obj:flower', 'made_of', 'obj:cell', NULL, 1, 'kb', 'world:botany/410', 'kb'),
  ('obj:seed', 'made_of', 'obj:cell', NULL, 1, 'kb', 'world:botany/410', 'kb'),
  ('obj:fruit', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:botany/410', 'kb'),
  ('obj:berry', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:botany/410', 'kb'),
  ('obj:vegetable', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:botany/410', 'kb'),
  ('obj:wheat', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:botany/410', 'kb'),
  ('obj:rice', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:botany/410', 'kb'),
  ('obj:corn', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:botany/410', 'kb'),
  ('obj:potato', 'used_for', 'act:eat', NULL, 1, 'kb', 'world:botany/410', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:organism', 'world:botany/410'),
  ('dom:science.biology.botany', 'obj:cell', 'world:botany/410'),
  ('dom:science.biology.botany', 'obj:ecosystem', 'world:botany/410'),
  ('dom:science.biology.botany', 'obj:forest', 'world:botany/410');
