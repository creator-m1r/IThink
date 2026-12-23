-- История: стартовый файл ветви (source = 'world:history/00'): история людей — как они преобразовывали мир.

DELETE FROM rita_domain_member WHERE source = 'world:history/00';

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.history', 'obj:settlement', 'world:history/00'),
  ('dom:science.history', 'obj:group_people', 'world:history/00');
