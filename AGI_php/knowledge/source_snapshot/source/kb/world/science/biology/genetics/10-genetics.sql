-- Генетика: понятие области, основные понятия и их принадлежность к ветви.
-- Метка строк — source = 'world:genetics/10'. Существующие понятия используются из общей картины мира.
-- Источники: Большая российская энциклопедия, статьи «Генетика», «Изменчивость», «Геном»;
-- учебник биологии, раздел «Основы генетики».

DELETE FROM rita_concept WHERE source = 'world:genetics/10';
DELETE FROM rita_relation WHERE source = 'world:genetics/10';
DELETE FROM rita_essence WHERE source = 'world:genetics/10';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/10';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:genetics', 'object', 'генетика', '', '', 'f', 'kb', 'world:genetics/10', 'kb', NULL),
  ('obj:variability', 'object', 'изменчивость', '', '', 'f', 'kb', 'world:genetics/10', 'kb', NULL),
  ('obj:trait', 'object', 'признак', '', '', 'm', 'kb', 'world:genetics/10', 'kb', NULL),
  ('obj:genome', 'object', 'геном', '', '', 'm', 'kb', 'world:genetics/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:genetics', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:genetics/10', 'kb'),
  ('obj:variability', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:genetics/10', 'kb'),
  ('obj:trait', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:genetics/10', 'kb'),
  ('obj:genome', 'is_a', 'obj:matter', NULL, 1, 'kb', 'world:genetics/10', 'kb'),
  ('obj:genetics', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:genetics/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:genetics', 1, 'essential', 'is_a', 'obj:science', 'генетика — наука о наследственности и изменчивости живых организмов', 'world:genetics/10'),
  ('obj:genetics', 2, 'fact', 'fact', '', 'Генетика изучает хранение, передачу и изменение наследственной информации.', 'world:genetics/10'),
  ('obj:variability', 1, 'essential', 'is_a', 'prop:property', 'изменчивость — свойство живых организмов приобретать различия между собой и потомками', 'world:genetics/10'),
  ('obj:variability', 2, 'fact', 'fact', '', 'Изменчивость бывает наследственной и ненаследственной.', 'world:genetics/10'),
  ('obj:trait', 1, 'essential', 'is_a', 'prop:property', 'признак — особенность строения, работы или поведения организма, по которой его можно отличить от другого', 'world:genetics/10'),
  ('obj:trait', 2, 'fact', 'fact', '', 'Признаки организма формируются при взаимодействии генотипа и среды.', 'world:genetics/10'),
  ('obj:genome', 1, 'essential', 'is_a', 'obj:matter', 'геном — полный набор наследственного материала организма или вируса', 'world:genetics/10'),
  ('obj:genome', 2, 'fact', 'fact', '', 'У большинства организмов геном состоит из ДНК, а у некоторых вирусов — из РНК.', 'world:genetics/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:genetics', 'world:genetics/10'),
  ('dom:science.biology.genetics', 'obj:gene', 'world:genetics/10'),
  ('dom:science.biology.genetics', 'obj:dna', 'world:genetics/10'),
  ('dom:science.biology.genetics', 'obj:chromosome', 'world:genetics/10'),
  ('dom:science.biology.genetics', 'obj:heredity', 'world:genetics/10'),
  ('dom:science.biology.genetics', 'obj:variability', 'world:genetics/10'),
  ('dom:science.biology.genetics', 'obj:mutation', 'world:genetics/10'),
  ('dom:science.biology.genetics', 'obj:trait', 'world:genetics/10'),
  ('dom:science.biology.genetics', 'obj:dominant_trait', 'world:genetics/10'),
  ('dom:science.biology.genetics', 'obj:recessive_trait', 'world:genetics/10'),
  ('dom:science.biology.genetics', 'obj:genotype', 'world:genetics/10'),
  ('dom:science.biology.genetics', 'obj:phenotype', 'world:genetics/10'),
  ('dom:science.biology.genetics', 'obj:genome', 'world:genetics/10'),
  ('dom:science.biology.genetics', 'obj:protein', 'world:genetics/10'),
  ('dom:science.biology.genetics', 'obj:cell', 'world:genetics/10'),
  ('dom:science.biology.genetics', 'obj:nucleus', 'world:genetics/10'),
  ('dom:science.biology.genetics', 'obj:selection', 'world:genetics/10');
