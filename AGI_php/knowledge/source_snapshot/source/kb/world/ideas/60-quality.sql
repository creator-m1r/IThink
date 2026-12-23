-- Общие понятия «качество» и «окружающая среда» (руководитель, D-298r, D-302r). Им пользуются связи has_quality предметных ветвей (проектирование,
-- машиностроение): до этой записи понятие было только в выученной памяти одной машины, и проверка давала разный итог
-- в копиях исполнителей и в main (L-86). Частные виды — контроль качества, качество пищи, среды обитания — свои понятия.
-- Формат — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:ideas/60'.

DELETE FROM rita_concept WHERE source = 'world:ideas/60';
DELETE FROM rita_relation WHERE source = 'world:ideas/60';
DELETE FROM rita_essence WHERE source = 'world:ideas/60';
DELETE FROM rita_domain_member WHERE source = 'world:ideas/60';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:quality', 'object', 'качество', '', '', 'n', 'kb', 'world:ideas/60', 'kb', NULL),
  ('obj:environment', 'object', 'среда', 'окружающий', '', 'f', 'kb', 'world:ideas/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:quality', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:ideas/60', 'kb'),
  ('obj:environment', 'is_a', 'obj:condition', NULL, 1, 'kb', 'world:ideas/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:quality', 1, 'essential', 'is_a', 'prop:property', 'качество — совокупность свойств предмета, от которых зависит, насколько он пригоден для своего назначения', 'world:ideas/60'),
  ('obj:environment', 1, 'essential', 'is_a', 'obj:condition', 'окружающая среда — природные и созданные человеком условия, в которых живут люди, животные и растения', 'world:ideas/60');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:ideas', 'obj:quality', 'world:ideas/60'),
  ('dom:ideas', 'obj:environment', 'world:ideas/60');
