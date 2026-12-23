-- Физика: стартовый файл ветви — понятия области из прежних слоёв. История области — в 40-history.sql.
-- Образец формата для исполнителей: Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:physics/00'.

DELETE FROM rita_domain_member WHERE source = 'world:physics/00';

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics', 'obj:matter', 'world:physics/00'),
  ('dom:science.physics', 'obj:energy', 'world:physics/00'),
  ('dom:science.physics', 'obj:quantity', 'world:physics/00'),
  ('dom:science.physics', 'obj:particle', 'world:physics/00'),
  ('dom:science.physics', 'obj:atom', 'world:physics/00'),
  ('dom:science.physics', 'obj:electricity', 'world:physics/00'),
  ('dom:science.physics', 'obj:celestial_body', 'world:physics/00'),
  ('dom:science.physics', 'obj:space', 'world:physics/00');
