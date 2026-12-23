-- Экономика: перекрёстные связи с веществами, артефактами и процессами, задача lw-economics-53.
-- Метка строк — source = 'world:economics/720'.

DELETE FROM rita_relation WHERE source = 'world:economics/720';
DELETE FROM rita_domain_member WHERE source = 'world:economics/720';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:capital_good', 'is_a', 'obj:artifact', NULL, 2, 'kb', 'world:economics/720', 'kb'),
  ('obj:consumer_good', 'is_a', 'obj:artifact', NULL, 2, 'kb', 'world:economics/720', 'kb'),
  ('obj:intermediate_good', 'is_a', 'obj:artifact', NULL, 2, 'kb', 'world:economics/720', 'kb'),
  ('obj:final_good', 'is_a', 'obj:artifact', NULL, 2, 'kb', 'world:economics/720', 'kb'),
  ('obj:capital_good', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:economics/720', 'kb'),
  ('obj:consumer_good', 'made_of', 'obj:fabric', NULL, 1, 'kb', 'world:economics/720', 'kb'),
  ('obj:intermediate_good', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:economics/720', 'kb'),
  ('obj:final_good', 'made_of', 'obj:metal', NULL, 2, 'kb', 'world:economics/720', 'kb'),
  ('obj:investment', 'made_of', 'obj:money', NULL, 1, 'kb', 'world:economics/720', 'kb'),
  ('obj:savings', 'made_of', 'obj:money', NULL, 2, 'kb', 'world:economics/720', 'kb'),
  ('obj:credit', 'made_of', 'obj:money', NULL, 3, 'kb', 'world:economics/720', 'kb'),
  ('obj:tax', 'made_of', 'obj:money', NULL, 4, 'kb', 'world:economics/720', 'kb'),
  ('obj:unemployment_benefit', 'made_of', 'obj:money', NULL, 5, 'kb', 'world:economics/720', 'kb'),
  ('obj:foreign_direct_investment', 'made_of', 'obj:money', NULL, 6, 'kb', 'world:economics/720', 'kb'),
  ('obj:venture_capital', 'made_of', 'obj:money', NULL, 7, 'kb', 'world:economics/720', 'kb'),
  ('obj:bond_security', 'is_a', 'obj:artifact', NULL, 2, 'kb', 'world:economics/720', 'kb'),
  ('obj:share_security', 'is_a', 'obj:artifact', NULL, 3, 'kb', 'world:economics/720', 'kb'),
  ('obj:derivative_security', 'is_a', 'obj:artifact', NULL, 4, 'kb', 'world:economics/720', 'kb'),
  ('obj:economic_innovation', 'used_for', 'act:process', NULL, 1, 'kb', 'world:economics/720', 'kb'),
  ('obj:technological_progress', 'used_for', 'act:process', NULL, 2, 'kb', 'world:economics/720', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:artifact', 'world:economics/720'),
  ('dom:science.economics', 'obj:metal', 'world:economics/720'),
  ('dom:science.economics', 'obj:fabric', 'world:economics/720'),
  ('dom:science.economics', 'obj:steel', 'world:economics/720'),
  ('dom:science.economics', 'obj:money', 'world:economics/720'),
  ('dom:science.economics', 'act:process', 'world:economics/720');
