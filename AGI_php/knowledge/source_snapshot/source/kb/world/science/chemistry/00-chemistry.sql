-- Химия: стартовый файл ветви (source = 'world:chemistry/00').

DELETE FROM rita_domain_member WHERE source = 'world:chemistry/00';

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.chemistry', 'obj:substance', 'world:chemistry/00'),
  ('dom:science.chemistry', 'obj:molecule', 'world:chemistry/00'),
  ('dom:science.chemistry', 'obj:atom', 'world:chemistry/00'),
  ('dom:science.chemistry', 'obj:material', 'world:chemistry/00'),
  ('dom:science.chemistry', 'obj:mixture', 'world:chemistry/00');
