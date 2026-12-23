-- Генетика, задача lw-genetics-41: перекрёстные связи с существующими понятиями.
-- Метка строк — source = 'world:genetics/610'.
-- Источники: OpenStax Biology 2e; NHGRI Talking Glossary of Genetic Terms.

DELETE FROM rita_relation WHERE source = 'world:genetics/610';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/610';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:dna', 'is_a', 'obj:molecule', NULL, 1, 'kb', 'world:genetics/610', 'kb'),
  ('obj:rna', 'is_a', 'obj:molecule', NULL, 2, 'kb', 'world:genetics/610', 'kb'),
  ('obj:dna', 'part_of', 'obj:cell', NULL, 3, 'kb', 'world:genetics/610', 'kb'),
  ('obj:rna', 'part_of', 'obj:cell', NULL, 4, 'kb', 'world:genetics/610', 'kb'),
  ('obj:gene', 'part_of', 'obj:chromosome', NULL, 5, 'kb', 'world:genetics/610', 'kb'),
  ('obj:chromosome', 'part_of', 'obj:cell', NULL, 6, 'kb', 'world:genetics/610', 'kb'),
  ('obj:genome', 'part_of', 'obj:organism', NULL, 7, 'kb', 'world:genetics/610', 'kb'),
  ('obj:genotype', 'part_of', 'obj:organism', NULL, 8, 'kb', 'world:genetics/610', 'kb'),
  ('obj:phenotype', 'part_of', 'obj:organism', NULL, 9, 'kb', 'world:genetics/610', 'kb'),
  ('obj:genetic_variation', 'part_of', 'obj:population', NULL, 10, 'kb', 'world:genetics/610', 'kb'),
  ('obj:genetic_testing', 'part_of', 'obj:medicine', NULL, 11, 'kb', 'world:genetics/610', 'kb'),
  ('obj:genetic_diagnosis', 'part_of', 'obj:medicine', NULL, 12, 'kb', 'world:genetics/610', 'kb'),
  ('obj:restriction_enzyme', 'is_a', 'obj:enzyme', NULL, 13, 'kb', 'world:genetics/610', 'kb'),
  ('obj:histone', 'is_a', 'obj:protein', NULL, 14, 'kb', 'world:genetics/610', 'kb'),
  ('obj:haploid_cell', 'is_a', 'obj:cell', NULL, 15, 'kb', 'world:genetics/610', 'kb'),
  ('obj:diploid_cell', 'is_a', 'obj:cell', NULL, 16, 'kb', 'world:genetics/610', 'kb'),
  ('obj:transgenic_organism', 'is_a', 'obj:organism', NULL, 17, 'kb', 'world:genetics/610', 'kb'),
  ('obj:gene_expression', 'part_of', 'obj:cell', NULL, 18, 'kb', 'world:genetics/610', 'kb'),
  ('obj:replication', 'part_of', 'obj:cell', NULL, 19, 'kb', 'world:genetics/610', 'kb'),
  ('obj:transcription', 'part_of', 'obj:cell', NULL, 20, 'kb', 'world:genetics/610', 'kb'),
  ('obj:translation', 'part_of', 'obj:cell', NULL, 21, 'kb', 'world:genetics/610', 'kb'),
  ('obj:genetics', 'is_a', 'obj:science', NULL, 22, 'kb', 'world:genetics/610', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:dna', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:rna', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:gene', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:chromosome', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:genome', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:genotype', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:phenotype', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:genetic_variation', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:genetic_testing', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:genetic_diagnosis', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:restriction_enzyme', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:histone', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:haploid_cell', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:diploid_cell', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:transgenic_organism', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:gene_expression', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:replication', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:transcription', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:translation', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:genetics', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:molecule', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:cell', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:chromosome', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:organism', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:population', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:medicine', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:enzyme', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:protein', 'world:genetics/610'),
  ('dom:science.biology.genetics', 'obj:science', 'world:genetics/610');
