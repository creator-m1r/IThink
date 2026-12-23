-- Экономика: перекрёстные связи с веществами, техникой, местами и семьёй, задача lw-economics-17.
-- Источники: учебник «Обществознание», 8 класс; Большая российская энциклопедия, статьи «Производство», «Капитал», «Товар».

DELETE FROM rita_relation WHERE source = 'world:economics/360';
DELETE FROM rita_domain_member WHERE source = 'world:economics/360';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:capital_economic', 'has_part', 'obj:computer', NULL, 1, 'kb', 'world:economics/360', 'kb'),
  ('obj:capital_economic', 'has_part', 'obj:vehicle', NULL, 2, 'kb', 'world:economics/360', 'kb'),
  ('obj:capital_economic', 'has_part', 'obj:road', NULL, 3, 'kb', 'world:economics/360', 'kb'),
  ('obj:capital_economic', 'has_part', 'obj:house', NULL, 4, 'kb', 'world:economics/360', 'kb'),
  ('obj:production', 'has_part', 'obj:electricity', NULL, 4, 'kb', 'world:economics/360', 'kb'),
  ('obj:production', 'has_part', 'obj:energy', NULL, 5, 'kb', 'world:economics/360', 'kb'),
  ('obj:production', 'has_part', 'obj:water', NULL, 6, 'kb', 'world:economics/360', 'kb'),
  ('obj:production', 'has_part', 'obj:steel', NULL, 7, 'kb', 'world:economics/360', 'kb'),
  ('obj:production', 'has_part', 'obj:computer', NULL, 8, 'kb', 'world:economics/360', 'kb'),
  ('obj:goods', 'made_of', 'obj:metal', NULL, 4, 'kb', 'world:economics/360', 'kb'),
  ('obj:goods', 'made_of', 'obj:steel', NULL, 5, 'kb', 'world:economics/360', 'kb'),
  ('obj:goods', 'made_of', 'obj:fabric', NULL, 6, 'kb', 'world:economics/360', 'kb'),
  ('obj:goods', 'is_a', 'obj:artifact', NULL, 2, 'kb', 'world:economics/360', 'kb'),
  ('obj:economic_household', 'has_part', 'obj:family', NULL, 2, 'kb', 'world:economics/360', 'kb'),
  ('obj:economic_household', 'has_part', 'obj:house', NULL, 3, 'kb', 'world:economics/360', 'kb'),
  ('obj:market', 'part_of', 'obj:city', NULL, 6, 'kb', 'world:economics/360', 'kb'),
  ('obj:trade', 'used_for', 'act:carry_cargo', NULL, 2, 'kb', 'world:economics/360', 'kb'),
  ('obj:export', 'used_for', 'act:carry_cargo', NULL, 2, 'kb', 'world:economics/360', 'kb'),
  ('obj:import', 'used_for', 'act:carry_cargo', NULL, 3, 'kb', 'world:economics/360', 'kb'),
  ('obj:investment', 'used_for', 'act:work', NULL, 2, 'kb', 'world:economics/360', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:economic_resource', 'world:economics/360'),
  ('dom:science.economics', 'obj:metal', 'world:economics/360'),
  ('dom:science.economics', 'obj:electricity', 'world:economics/360'),
  ('dom:science.economics', 'obj:energy', 'world:economics/360'),
  ('dom:science.economics', 'obj:food', 'world:economics/360'),
  ('dom:science.economics', 'obj:capital_economic', 'world:economics/360'),
  ('dom:science.economics', 'obj:computer', 'world:economics/360'),
  ('dom:science.economics', 'obj:vehicle', 'world:economics/360'),
  ('dom:science.economics', 'obj:road', 'world:economics/360'),
  ('dom:science.economics', 'obj:house', 'world:economics/360'),
  ('dom:science.economics', 'obj:production', 'world:economics/360'),
  ('dom:science.economics', 'obj:water', 'world:economics/360'),
  ('dom:science.economics', 'obj:steel', 'world:economics/360'),
  ('dom:science.economics', 'obj:goods', 'world:economics/360'),
  ('dom:science.economics', 'obj:material', 'world:economics/360'),
  ('dom:science.economics', 'obj:fabric', 'world:economics/360'),
  ('dom:science.economics', 'obj:artifact', 'world:economics/360'),
  ('dom:science.economics', 'obj:economic_household', 'world:economics/360'),
  ('dom:science.economics', 'obj:family', 'world:economics/360'),
  ('dom:science.economics', 'obj:market', 'world:economics/360'),
  ('dom:science.economics', 'obj:city', 'world:economics/360'),
  ('dom:science.economics', 'obj:trade', 'world:economics/360'),
  ('dom:science.economics', 'obj:export', 'world:economics/360'),
  ('dom:science.economics', 'obj:import', 'world:economics/360'),
  ('dom:science.economics', 'obj:investment', 'world:economics/360'),
  ('dom:science.economics', 'act:carry_cargo', 'world:economics/360'),
  ('dom:science.economics', 'act:work', 'world:economics/360');
