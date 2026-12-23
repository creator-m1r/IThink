-- Экономика: перекрёстные связи с понятиями других областей, задача lw-economics-11.
-- Метка строк — source = 'world:economics/300'.

DELETE FROM rita_relation WHERE source = 'world:economics/300';
DELETE FROM rita_domain_member WHERE source = 'world:economics/300';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:economic_resource', 'has_part', 'obj:soil', 1, 1, 'kb', 'world:economics/300', 'kb'),
  ('obj:economic_resource', 'has_part', 'obj:water', 1, 2, 'kb', 'world:economics/300', 'kb'),
  ('obj:economic_resource', 'has_part', 'obj:plant', 1, 3, 'kb', 'world:economics/300', 'kb'),
  ('obj:economic_resource', 'has_part', 'obj:substance', 1, 4, 'kb', 'world:economics/300', 'kb'),
  ('obj:consumer', 'is_a', 'obj:human', NULL, 2, 'kb', 'world:economics/300', 'kb'),
  ('obj:economic_agent', 'is_a', 'obj:human', NULL, 2, 'kb', 'world:economics/300', 'kb'),
  ('obj:economic_household', 'has_part', 'obj:human', 1, 1, 'kb', 'world:economics/300', 'kb'),
  ('obj:capital_economic', 'has_part', 'obj:machine', 1, 1, 'kb', 'world:economics/300', 'kb'),
  ('obj:capital_economic', 'has_part', 'obj:tool', 1, 2, 'kb', 'world:economics/300', 'kb'),
  ('obj:capital_economic', 'has_part', 'obj:building', 1, 3, 'kb', 'world:economics/300', 'kb'),
  ('obj:capital_economic', 'has_part', 'obj:device', 1, 4, 'kb', 'world:economics/300', 'kb'),
  ('obj:goods', 'made_of', 'obj:material', NULL, 1, 'kb', 'world:economics/300', 'kb'),
  ('obj:goods', 'made_of', 'obj:wood', NULL, 2, 'kb', 'world:economics/300', 'kb'),
  ('obj:goods', 'made_of', 'obj:concrete', NULL, 3, 'kb', 'world:economics/300', 'kb'),
  ('obj:production', 'has_part', 'obj:machine', 1, 1, 'kb', 'world:economics/300', 'kb'),
  ('obj:production', 'has_part', 'obj:tool', 1, 2, 'kb', 'world:economics/300', 'kb'),
  ('obj:production', 'has_part', 'obj:material', 1, 3, 'kb', 'world:economics/300', 'kb'),
  ('obj:public_good', 'has_part', 'obj:electrical_network', 1, 1, 'kb', 'world:economics/300', 'kb'),
  ('obj:investment', 'used_for', 'act:design_buildings', NULL, 1, 'kb', 'world:economics/300', 'kb'),
  ('obj:trade', 'used_for', 'act:carry', NULL, 1, 'kb', 'world:economics/300', 'kb'),
  ('obj:export', 'used_for', 'act:carry', NULL, 1, 'kb', 'world:economics/300', 'kb'),
  ('obj:import', 'used_for', 'act:carry', NULL, 1, 'kb', 'world:economics/300', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:economic_resource', 'world:economics/300'),
  ('dom:science.economics', 'obj:soil', 'world:economics/300'),
  ('dom:science.economics', 'obj:water', 'world:economics/300'),
  ('dom:science.economics', 'obj:plant', 'world:economics/300'),
  ('dom:science.economics', 'obj:substance', 'world:economics/300'),
  ('dom:science.economics', 'obj:consumer', 'world:economics/300'),
  ('dom:science.economics', 'obj:human', 'world:economics/300'),
  ('dom:science.economics', 'obj:economic_agent', 'world:economics/300'),
  ('dom:science.economics', 'obj:economic_household', 'world:economics/300'),
  ('dom:science.economics', 'obj:capital_economic', 'world:economics/300'),
  ('dom:science.economics', 'obj:machine', 'world:economics/300'),
  ('dom:science.economics', 'obj:tool', 'world:economics/300'),
  ('dom:science.economics', 'obj:building', 'world:economics/300'),
  ('dom:science.economics', 'obj:device', 'world:economics/300'),
  ('dom:science.economics', 'obj:goods', 'world:economics/300'),
  ('dom:science.economics', 'obj:material', 'world:economics/300'),
  ('dom:science.economics', 'obj:wood', 'world:economics/300'),
  ('dom:science.economics', 'obj:concrete', 'world:economics/300'),
  ('dom:science.economics', 'obj:production', 'world:economics/300'),
  ('dom:science.economics', 'obj:public_good', 'world:economics/300'),
  ('dom:science.economics', 'obj:electrical_network', 'world:economics/300'),
  ('dom:science.economics', 'obj:investment', 'world:economics/300'),
  ('dom:science.economics', 'obj:trade', 'world:economics/300'),
  ('dom:science.economics', 'obj:export', 'world:economics/300'),
  ('dom:science.economics', 'obj:import', 'world:economics/300'),
  ('dom:science.economics', 'act:design_buildings', 'world:economics/300'),
  ('dom:science.economics', 'act:carry', 'world:economics/300');
