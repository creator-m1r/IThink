-- Биология: связи клеточных структур и наследственных процессов.
-- Метка строк — source = 'world:biology/70'. Понятия принадлежат ранее загруженным ветвям.
-- Источники: Campbell Biology, разделы «The Cell Cycle», «The Flow of Genetic Information» и «Inheritance»;
-- Encyclopaedia Britannica, статьи «Chromosome», «Ribosome», «Mutation» и «Cloning».

DELETE FROM rita_relation WHERE source = 'world:biology/70';
DELETE FROM rita_domain_member WHERE source = 'world:biology/70';
DELETE FROM rita_event WHERE source = 'world:biology/70';
DELETE FROM rita_causal WHERE source = 'world:biology/70';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:gene', 'part_of', 'obj:chromosome', NULL, 2, 'kb', 'world:biology/70', 'kb'),
  ('obj:chromosome', 'made_of', 'obj:dna', NULL, 1, 'kb', 'world:biology/70', 'kb'),
  ('obj:chromosome', 'made_of', 'obj:protein', NULL, 2, 'kb', 'world:biology/70', 'kb'),
  ('obj:ribosome', 'part_of', 'obj:cell', NULL, 1, 'kb', 'world:biology/70', 'kb'),
  ('obj:mitochondrion', 'part_of', 'obj:cell', NULL, 1, 'kb', 'world:biology/70', 'kb'),
  ('obj:cell_membrane', 'part_of', 'obj:cell', NULL, 1, 'kb', 'world:biology/70', 'kb'),
  ('obj:chloroplast', 'part_of', 'obj:cell', NULL, 1, 'kb', 'world:biology/70', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology', 'obj:gene', 'world:biology/70'),
  ('dom:science.biology', 'obj:dna', 'world:biology/70'),
  ('dom:science.biology', 'obj:heredity', 'world:biology/70'),
  ('dom:science.biology', 'obj:chromosome', 'world:biology/70'),
  ('dom:science.biology', 'obj:ribosome', 'world:biology/70'),
  ('dom:science.biology', 'obj:mitochondrion', 'world:biology/70'),
  ('dom:science.biology', 'obj:cell_membrane', 'world:biology/70'),
  ('dom:science.biology', 'obj:chloroplast', 'world:biology/70'),
  ('dom:science.biology', 'obj:mutation', 'world:biology/70'),
  ('dom:science.biology', 'obj:dominant_trait', 'world:biology/70'),
  ('dom:science.biology', 'obj:recessive_trait', 'world:biology/70'),
  ('dom:science.biology', 'obj:genotype', 'world:biology/70'),
  ('dom:science.biology', 'obj:phenotype', 'world:biology/70'),
  ('dom:science.biology', 'obj:selection', 'world:biology/70'),
  ('dom:science.biology', 'obj:cloning', 'world:biology/70');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:gene_expression70', 'obj:gene', 'sg', 'работать/поработать', '', 0, NULL, 'world:biology/70'),
  ('ev:ribosome_makes_protein70', 'obj:ribosome', 'sg', 'собирать/собрать', '', 0, NULL, 'world:biology/70'),
  ('ev:cell_divides70', 'obj:cell', 'sg', 'делиться/разделиться', '', 0, NULL, 'world:biology/70'),
  ('ev:chromosome_copies70', 'obj:chromosome', 'sg', 'удваиваться/удвоиться', '', 0, NULL, 'world:biology/70'),
  ('ev:mutation_occurs70', 'obj:mutation', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:biology/70'),
  ('ev:genotype_inherited70', 'obj:genotype', 'sg', 'передаваться/передаться', 'потомок:dat_pl', 0, NULL, 'world:biology/70'),
  ('ev:phenotype_forms70', 'obj:phenotype', 'sg', 'формироваться/сформироваться', '', 0, NULL, 'world:biology/70'),
  ('ev:immune_cell_recognizes70', 'obj:immune_cell', 'sg', 'распознавать/распознать', 'чужеродный агент:acc_sg', 0, NULL, 'world:biology/70');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:chromosome_copies70', 'ev:cell_divides70', 1, 'world:biology/70'),
  ('ev:gene_expression70', 'ev:ribosome_makes_protein70', 2, 'world:biology/70'),
  ('ev:mutation_occurs70', 'ev:gene_expression70', 3, 'world:biology/70'),
  ('ev:genotype_inherited70', 'ev:phenotype_forms70', 4, 'world:biology/70'),
  ('ev:gene_expression70', 'ev:phenotype_forms70', 5, 'world:biology/70'),
  ('ev:virus_enters', 'ev:immune_cell_recognizes70', 6, 'world:biology/70');
