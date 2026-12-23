-- Медицина: стартовый файл ветви (source = 'world:medicine/00'). Только справочно: лечение назначает врач
-- (Rita/docs/23-SAFETY.md); напоминание — rita_essence вида domain_note у obj:medicine.

DELETE FROM rita_concept WHERE source = 'world:medicine/00';
DELETE FROM rita_relation WHERE source = 'world:medicine/00';
DELETE FROM rita_essence WHERE source = 'world:medicine/00';
DELETE FROM rita_domain_member WHERE source = 'world:medicine/00';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:medicine', 'object', 'медицина', '', '', 'f', 'kb', 'world:medicine/00', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:medicine', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:medicine/00', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:medicine', 1, 'essential', 'has_quality', 'obj:human', 'медицина изучает здоровье и болезни человека, учит их распознавать, лечить и предупреждать', 'world:medicine/00'),
  ('obj:medicine', 2, 'domain_note', 'has_quality', 'obj:doctor', 'я рассказываю о здоровье справочно: лечение назначает врач — если что-то беспокоит, обратись к нему', 'world:medicine/00');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.medicine', 'obj:organ', 'world:medicine/00'),
  ('dom:science.medicine', 'obj:doctor', 'world:medicine/00');
