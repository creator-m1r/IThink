-- Экономика: перекрёстные связи производства, капитала и торговли, задача lw-economics-35.
-- Источники: учебник «Экономика»; Большая российская энциклопедия; базовая картина мира Риты.

DELETE FROM rita_relation WHERE source = 'world:economics/540';
DELETE FROM rita_domain_member WHERE source = 'world:economics/540';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:production', 'has_part', 'obj:machine', NULL, 1, 'kb', 'world:economics/540', 'kb'),
  ('obj:production', 'has_part', 'obj:tool', NULL, 2, 'kb', 'world:economics/540', 'kb'),
  ('obj:production', 'has_part', 'obj:material', NULL, 3, 'kb', 'world:economics/540', 'kb'),
  ('obj:production', 'has_part', 'obj:electricity', NULL, 4, 'kb', 'world:economics/540', 'kb'),
  ('obj:production', 'has_part', 'obj:energy', NULL, 5, 'kb', 'world:economics/540', 'kb'),
  ('obj:production', 'has_part', 'obj:water', NULL, 6, 'kb', 'world:economics/540', 'kb'),
  ('obj:production', 'has_part', 'obj:steel', NULL, 7, 'kb', 'world:economics/540', 'kb'),
  ('obj:production', 'has_part', 'obj:computer', NULL, 8, 'kb', 'world:economics/540', 'kb'),
  ('obj:production', 'has_part', 'obj:labor', NULL, 9, 'kb', 'world:economics/540', 'kb'),
  ('obj:production', 'has_part', 'obj:wood', NULL, 10, 'kb', 'world:economics/540', 'kb'),
  ('obj:production', 'has_part', 'obj:device', NULL, 11, 'kb', 'world:economics/540', 'kb'),
  ('obj:capital_economic', 'has_part', 'obj:building', 1, 1, 'kb', 'world:economics/540', 'kb'),
  ('obj:capital_economic', 'has_part', 'obj:machine', 1, 2, 'kb', 'world:economics/540', 'kb'),
  ('obj:capital_economic', 'has_part', 'obj:tool', 1, 3, 'kb', 'world:economics/540', 'kb'),
  ('obj:capital_economic', 'has_part', 'obj:material', 1, 4, 'kb', 'world:economics/540', 'kb'),
  ('obj:investment', 'used_for', 'act:work', NULL, 1, 'kb', 'world:economics/540', 'kb'),
  ('obj:investment', 'used_for', 'act:design_buildings', NULL, 2, 'kb', 'world:economics/540', 'kb'),
  ('obj:trade', 'used_for', 'act:carry', NULL, 1, 'kb', 'world:economics/540', 'kb'),
  ('obj:trade', 'used_for', 'act:carry_cargo', NULL, 2, 'kb', 'world:economics/540', 'kb'),
  ('obj:export', 'used_for', 'act:carry', NULL, 1, 'kb', 'world:economics/540', 'kb'),
  ('obj:export', 'used_for', 'act:carry_cargo', NULL, 2, 'kb', 'world:economics/540', 'kb'),
  ('obj:import', 'used_for', 'act:carry', NULL, 1, 'kb', 'world:economics/540', 'kb'),
  ('obj:import', 'used_for', 'act:carry_cargo', NULL, 2, 'kb', 'world:economics/540', 'kb'),
  ('obj:market', 'part_of', 'obj:city', NULL, 1, 'kb', 'world:economics/540', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:production', 'world:economics/540'),
  ('dom:science.economics', 'obj:capital_economic', 'world:economics/540'),
  ('dom:science.economics', 'obj:investment', 'world:economics/540'),
  ('dom:science.economics', 'obj:trade', 'world:economics/540'),
  ('dom:science.economics', 'obj:export', 'world:economics/540'),
  ('dom:science.economics', 'obj:import', 'world:economics/540'),
  ('dom:science.economics', 'obj:market', 'world:economics/540'),
  ('dom:science.economics', 'obj:machine', 'world:economics/540'),
  ('dom:science.economics', 'obj:tool', 'world:economics/540'),
  ('dom:science.economics', 'obj:material', 'world:economics/540'),
  ('dom:science.economics', 'obj:electricity', 'world:economics/540'),
  ('dom:science.economics', 'obj:energy', 'world:economics/540'),
  ('dom:science.economics', 'obj:water', 'world:economics/540'),
  ('dom:science.economics', 'obj:steel', 'world:economics/540'),
  ('dom:science.economics', 'obj:computer', 'world:economics/540'),
  ('dom:science.economics', 'obj:labor', 'world:economics/540'),
  ('dom:science.economics', 'obj:wood', 'world:economics/540'),
  ('dom:science.economics', 'obj:device', 'world:economics/540'),
  ('dom:science.economics', 'obj:building', 'world:economics/540'),
  ('dom:science.economics', 'obj:city', 'world:economics/540');
