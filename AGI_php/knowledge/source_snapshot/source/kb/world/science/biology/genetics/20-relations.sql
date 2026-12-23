-- Генетика: принадлежность существующих понятий области и связи наследственного материала.
-- Понятия принадлежат ветви biology и не дублируются в этой папке.
-- Метка строк — source = 'world:genetics/20'. Источники: Campbell Biology, разделы
-- «The Flow of Genetic Information» и «Inheritance»; Большая российская энциклопедия,
-- статьи «Генетика», «Хромосома», «Мутация» и «Селекция».

DELETE FROM rita_relation WHERE source = 'world:genetics/20';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/20';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:gene', 'part_of', 'obj:chromosome', NULL, 1, 'kb', 'world:genetics/20', 'kb'),
  ('obj:chromosome', 'part_of', 'obj:nucleus', NULL, 1, 'kb', 'world:genetics/20', 'kb'),
  ('obj:chromosome', 'made_of', 'obj:dna', NULL, 1, 'kb', 'world:genetics/20', 'kb'),
  ('obj:chromosome', 'made_of', 'obj:protein', NULL, 2, 'kb', 'world:genetics/20', 'kb'),
  ('obj:cell', 'has_part', 'obj:chromosome', NULL, 1, 'kb', 'world:genetics/20', 'kb'),
  ('obj:nucleus', 'has_part', 'obj:chromosome', NULL, 1, 'kb', 'world:genetics/20', 'kb'),
  ('obj:genome', 'has_part', 'obj:dna', NULL, 1, 'kb', 'world:genetics/20', 'kb'),
  ('obj:genome', 'has_part', 'obj:gene', NULL, 2, 'kb', 'world:genetics/20', 'kb'),
  ('obj:dominant_trait', 'is_a', 'obj:trait', NULL, 2, 'kb', 'world:genetics/20', 'kb'),
  ('obj:recessive_trait', 'is_a', 'obj:trait', NULL, 2, 'kb', 'world:genetics/20', 'kb'),
  ('obj:genotype', 'has_quality', 'obj:trait', NULL, 1, 'kb', 'world:genetics/20', 'kb'),
  ('obj:phenotype', 'has_quality', 'obj:trait', NULL, 1, 'kb', 'world:genetics/20', 'kb'),
  ('obj:mutation', 'has_quality', 'obj:variability', NULL, 1, 'kb', 'world:genetics/20', 'kb'),
  ('obj:selection', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:genetics/20', 'kb'),
  ('obj:cloning', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:genetics/20', 'kb'),
  ('obj:genetics', 'has_part', 'obj:heredity', NULL, 1, 'kb', 'world:genetics/20', 'kb'),
  ('obj:genetics', 'has_part', 'obj:variability', NULL, 2, 'kb', 'world:genetics/20', 'kb'),
  ('obj:genetics', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:genetics/20', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:genetics', 'world:genetics/20'),
  ('dom:science.biology.genetics', 'obj:gene', 'world:genetics/20'),
  ('dom:science.biology.genetics', 'obj:dna', 'world:genetics/20'),
  ('dom:science.biology.genetics', 'obj:chromosome', 'world:genetics/20'),
  ('dom:science.biology.genetics', 'obj:heredity', 'world:genetics/20'),
  ('dom:science.biology.genetics', 'obj:variability', 'world:genetics/20'),
  ('dom:science.biology.genetics', 'obj:mutation', 'world:genetics/20'),
  ('dom:science.biology.genetics', 'obj:trait', 'world:genetics/20'),
  ('dom:science.biology.genetics', 'obj:dominant_trait', 'world:genetics/20'),
  ('dom:science.biology.genetics', 'obj:recessive_trait', 'world:genetics/20'),
  ('dom:science.biology.genetics', 'obj:genotype', 'world:genetics/20'),
  ('dom:science.biology.genetics', 'obj:phenotype', 'world:genetics/20'),
  ('dom:science.biology.genetics', 'obj:genome', 'world:genetics/20'),
  ('dom:science.biology.genetics', 'obj:protein', 'world:genetics/20'),
  ('dom:science.biology.genetics', 'obj:cell', 'world:genetics/20'),
  ('dom:science.biology.genetics', 'obj:nucleus', 'world:genetics/20'),
  ('dom:science.biology.genetics', 'obj:selection', 'world:genetics/20'),
  ('dom:science.biology.genetics', 'obj:cloning', 'world:genetics/20');
