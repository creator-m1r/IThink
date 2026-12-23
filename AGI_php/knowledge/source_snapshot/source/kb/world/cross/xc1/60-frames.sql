-- Cross-link frames: missing properties for natural sciences and medicine.
-- Source: world:cross/xc1/60
DELETE FROM rita_cross_frame WHERE source = 'world:cross/xc1/60';

INSERT INTO rita_cross_frame (concept, role, value, source) VALUES
  ('obj:human', 'property', 'obj:age', 'world:cross/xc1/60'),
  ('obj:equilibrium', 'property', 'obj:temperature', 'world:cross/xc1/60'),
  ('obj:species', 'property', 'obj:frequency', 'world:cross/xc1/60'),
  ('obj:habitat_loss', 'property', 'obj:area', 'world:cross/xc1/60'),
  ('obj:source_sink_dynamics', 'property', 'obj:frequency', 'world:cross/xc1/60'),
  ('obj:ecological_release', 'property', 'obj:frequency', 'world:cross/xc1/60'),
  ('obj:priority_effect', 'property', 'obj:frequency', 'world:cross/xc1/60'),
  ('obj:tissue_growth', 'property', 'obj:area', 'world:cross/xc1/60'),
  ('obj:regeneration', 'property', 'obj:area', 'world:cross/xc1/60'),
  ('obj:osmosis', 'property', 'obj:mass', 'world:cross/xc1/60'),
  ('obj:chromatography', 'property', 'obj:frequency', 'world:cross/xc1/60'),
  ('obj:plant_organ', 'property', 'obj:area', 'world:cross/xc1/60'),
  ('obj:flower', 'property', 'obj:duration', 'world:cross/xc1/60'),
  ('obj:organelle', 'property', 'obj:activity', 'world:cross/xc1/60'),
  ('obj:nucleus', 'property', 'obj:activity', 'world:cross/xc1/60'),
  ('obj:chloroplast', 'property', 'obj:energy', 'world:cross/xc1/60'),
  ('obj:vacuole', 'property', 'obj:mass', 'world:cross/xc1/60'),
  ('obj:dna', 'property', 'obj:frequency', 'world:cross/xc1/60'),
  ('obj:gene', 'property', 'obj:frequency', 'world:cross/xc1/60'),
  ('obj:heredity', 'property', 'obj:frequency', 'world:cross/xc1/60'),
  ('obj:molt', 'property', 'obj:duration', 'world:cross/xc1/60'),
  ('obj:camouflage', 'property', 'obj:activity', 'world:cross/xc1/60'),
  ('obj:hunting', 'property', 'obj:speed', 'world:cross/xc1/60'),
  ('obj:colony', 'property', 'obj:density', 'world:cross/xc1/60'),
  ('obj:eye', 'property', 'obj:activity', 'world:cross/xc1/60'),
  ('obj:hand', 'property', 'obj:strength', 'world:cross/xc1/60'),
  ('obj:evolution', 'property', 'obj:frequency', 'world:cross/xc1/60');
