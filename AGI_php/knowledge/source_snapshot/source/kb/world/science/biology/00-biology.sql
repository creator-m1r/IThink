-- Биология: стартовый файл ветви (source = 'world:biology/00').

DELETE FROM rita_domain_member WHERE source = 'world:biology/00';

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology', 'obj:living_nature', 'world:biology/00'),
  ('dom:science.biology', 'obj:life', 'world:biology/00');
