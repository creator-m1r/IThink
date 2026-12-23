-- Экономика: перекрёстные связи с природой, людьми, техникой и местами, задача lw-economics-47.

DELETE FROM rita_relation WHERE source = 'world:economics/660';
DELETE FROM rita_domain_member WHERE source = 'world:economics/660';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:production', 'has_part', 'obj:machine', 1, 1, 'kb', 'world:economics/660', 'kb'),
  ('obj:production', 'has_part', 'obj:tool', 1, 2, 'kb', 'world:economics/660', 'kb'),
  ('obj:production', 'part_of', 'obj:factory', NULL, 1, 'kb', 'world:economics/660', 'kb'),
  ('obj:capital_economic', 'has_part', 'obj:factory', 1, 1, 'kb', 'world:economics/660', 'kb'),
  ('obj:capital_economic', 'has_part', 'obj:building', 1, 2, 'kb', 'world:economics/660', 'kb'),
  ('obj:capital_economic', 'has_part', 'obj:machine', 1, 3, 'kb', 'world:economics/660', 'kb'),
  ('obj:capital_economic', 'has_part', 'obj:tool', 1, 4, 'kb', 'world:economics/660', 'kb'),
  ('obj:economic_resource', 'has_part', 'obj:soil', 1, 1, 'kb', 'world:economics/660', 'kb'),
  ('obj:economic_resource', 'has_part', 'obj:water', 1, 2, 'kb', 'world:economics/660', 'kb'),
  ('obj:economic_resource', 'has_part', 'obj:plant', 1, 3, 'kb', 'world:economics/660', 'kb'),
  ('obj:consumer', 'is_a', 'obj:human', NULL, 2, 'kb', 'world:economics/660', 'kb'),
  ('obj:economic_agent', 'is_a', 'obj:human', NULL, 2, 'kb', 'world:economics/660', 'kb'),
  ('obj:producer', 'is_a', 'obj:human', NULL, 2, 'kb', 'world:economics/660', 'kb'),
  ('obj:economic_household', 'has_part', 'obj:human', 1, 1, 'kb', 'world:economics/660', 'kb'),
  ('obj:economic_household', 'has_part', 'obj:house', 1, 2, 'kb', 'world:economics/660', 'kb'),
  ('obj:goods', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:economics/660', 'kb'),
  ('obj:goods', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:economics/660', 'kb'),
  ('obj:goods', 'made_of', 'obj:fabric', NULL, 3, 'kb', 'world:economics/660', 'kb'),
  ('obj:goods', 'is_a', 'obj:artifact', NULL, 2, 'kb', 'world:economics/660', 'kb'),
  ('obj:market', 'part_of', 'obj:city', NULL, 1, 'kb', 'world:economics/660', 'kb'),
  ('obj:market', 'part_of', 'obj:country', NULL, 2, 'kb', 'world:economics/660', 'kb'),
  ('obj:production', 'part_of', 'obj:city', NULL, 2, 'kb', 'world:economics/660', 'kb'),
  ('obj:trade', 'used_for', 'act:carry_cargo', NULL, 1, 'kb', 'world:economics/660', 'kb'),
  ('obj:export', 'used_for', 'act:carry_cargo', NULL, 2, 'kb', 'world:economics/660', 'kb'),
  ('obj:import', 'used_for', 'act:carry_cargo', NULL, 3, 'kb', 'world:economics/660', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:factory', 'world:economics/660'),
  ('dom:science.economics', 'obj:machine', 'world:economics/660'),
  ('dom:science.economics', 'obj:tool', 'world:economics/660'),
  ('dom:science.economics', 'obj:building', 'world:economics/660'),
  ('dom:science.economics', 'obj:soil', 'world:economics/660'),
  ('dom:science.economics', 'obj:plant', 'world:economics/660'),
  ('dom:science.economics', 'obj:water', 'world:economics/660'),
  ('dom:science.economics', 'obj:human', 'world:economics/660'),
  ('dom:science.economics', 'obj:house', 'world:economics/660'),
  ('dom:science.economics', 'obj:metal', 'world:economics/660'),
  ('dom:science.economics', 'obj:steel', 'world:economics/660'),
  ('dom:science.economics', 'obj:fabric', 'world:economics/660'),
  ('dom:science.economics', 'obj:artifact', 'world:economics/660'),
  ('dom:science.economics', 'obj:city', 'world:economics/660'),
  ('dom:science.economics', 'obj:country', 'world:economics/660');
