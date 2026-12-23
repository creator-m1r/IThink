-- Математика: стартовый файл ветви (source = 'world:mathematics/00').

DELETE FROM rita_domain_member WHERE source = 'world:mathematics/00';

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.mathematics', 'obj:concept', 'world:mathematics/00'),
  ('dom:science.mathematics', 'obj:algorithm', 'world:mathematics/00'),
  ('dom:science.mathematics', 'obj:logic', 'world:mathematics/00');
