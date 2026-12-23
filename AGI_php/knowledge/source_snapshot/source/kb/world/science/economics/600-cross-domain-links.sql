-- Экономика: связи с веществами, техникой, местами и людьми, задача lw-economics-41.
-- Источники: учебник «Обществознание»; Большая российская энциклопедия, статьи «Производство», «Капитал», «Товар».

DELETE FROM rita_relation WHERE source = 'world:economics/600';
DELETE FROM rita_domain_member WHERE source = 'world:economics/600';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:production', 'has_part', 'obj:electricity', NULL, 1, 'kb', 'world:economics/600', 'kb'),
  ('obj:production', 'has_part', 'obj:energy', NULL, 2, 'kb', 'world:economics/600', 'kb'),
  ('obj:production', 'has_part', 'obj:water', NULL, 3, 'kb', 'world:economics/600', 'kb'),
  ('obj:production', 'has_part', 'obj:steel', NULL, 4, 'kb', 'world:economics/600', 'kb'),
  ('obj:production', 'has_part', 'obj:computer', NULL, 5, 'kb', 'world:economics/600', 'kb'),
  ('obj:capital_economic', 'has_part', 'obj:computer', NULL, 1, 'kb', 'world:economics/600', 'kb'),
  ('obj:capital_economic', 'has_part', 'obj:vehicle', NULL, 2, 'kb', 'world:economics/600', 'kb'),
  ('obj:capital_economic', 'has_part', 'obj:road', NULL, 3, 'kb', 'world:economics/600', 'kb'),
  ('obj:capital_economic', 'has_part', 'obj:house', NULL, 4, 'kb', 'world:economics/600', 'kb'),
  ('obj:goods', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:economics/600', 'kb'),
  ('obj:goods', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:economics/600', 'kb'),
  ('obj:goods', 'made_of', 'obj:fabric', NULL, 3, 'kb', 'world:economics/600', 'kb'),
  ('obj:goods', 'is_a', 'obj:artifact', NULL, 2, 'kb', 'world:economics/600', 'kb'),
  ('obj:economic_household', 'has_part', 'obj:family', NULL, 1, 'kb', 'world:economics/600', 'kb'),
  ('obj:economic_household', 'has_part', 'obj:house', NULL, 2, 'kb', 'world:economics/600', 'kb'),
  ('obj:market', 'part_of', 'obj:city', NULL, 1, 'kb', 'world:economics/600', 'kb'),
  ('obj:trade', 'used_for', 'act:carry_cargo', NULL, 1, 'kb', 'world:economics/600', 'kb'),
  ('obj:export', 'used_for', 'act:carry_cargo', NULL, 2, 'kb', 'world:economics/600', 'kb'),
  ('obj:import', 'used_for', 'act:carry_cargo', NULL, 3, 'kb', 'world:economics/600', 'kb'),
  ('obj:investment', 'used_for', 'act:work', NULL, 1, 'kb', 'world:economics/600', 'kb'),
  ('obj:capital_economic', 'made_of', 'obj:metal', NULL, 5, 'kb', 'world:economics/600', 'kb'),
  ('obj:production', 'part_of', 'obj:city', NULL, 6, 'kb', 'world:economics/600', 'kb'),
  ('obj:public_good', 'is_a', 'obj:artifact', NULL, 2, 'kb', 'world:economics/600', 'kb'),
  ('obj:economic_innovation', 'used_for', 'act:work', NULL, 2, 'kb', 'world:economics/600', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:electricity', 'world:economics/600'),
  ('dom:science.economics', 'obj:energy', 'world:economics/600'),
  ('dom:science.economics', 'obj:water', 'world:economics/600'),
  ('dom:science.economics', 'obj:steel', 'world:economics/600'),
  ('dom:science.economics', 'obj:computer', 'world:economics/600'),
  ('dom:science.economics', 'obj:vehicle', 'world:economics/600'),
  ('dom:science.economics', 'obj:road', 'world:economics/600'),
  ('dom:science.economics', 'obj:house', 'world:economics/600'),
  ('dom:science.economics', 'obj:metal', 'world:economics/600'),
  ('dom:science.economics', 'obj:fabric', 'world:economics/600'),
  ('dom:science.economics', 'obj:artifact', 'world:economics/600'),
  ('dom:science.economics', 'obj:family', 'world:economics/600'),
  ('dom:science.economics', 'obj:city', 'world:economics/600');
