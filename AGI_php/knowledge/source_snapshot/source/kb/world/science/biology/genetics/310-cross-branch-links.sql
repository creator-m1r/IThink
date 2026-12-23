-- Генетика, задача lw-genetics-11: перекрёстные связи с картиной мира.
-- Метка строк — source = 'world:genetics/310'.
-- Источники: Campbell Biology, 12th ed.; OpenStax Biology 2e; NHGRI Talking Glossary of Genetic Terms.

DELETE FROM rita_relation WHERE source = 'world:genetics/310';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/310';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:dna', 'is_a', 'obj:molecule', NULL, 2, 'kb', 'world:genetics/310', 'kb'),
  ('obj:rna', 'is_a', 'obj:molecule', NULL, 2, 'kb', 'world:genetics/310', 'kb'),
  ('obj:dna', 'part_of', 'obj:cell', NULL, 1, 'kb', 'world:genetics/310', 'kb'),
  ('obj:rna', 'part_of', 'obj:cell', NULL, 1, 'kb', 'world:genetics/310', 'kb'),
  ('obj:gene', 'part_of', 'obj:cell', NULL, 1, 'kb', 'world:genetics/310', 'kb'),
  ('obj:chromosome', 'part_of', 'obj:cell', NULL, 1, 'kb', 'world:genetics/310', 'kb'),
  ('obj:genome', 'part_of', 'obj:organism', NULL, 1, 'kb', 'world:genetics/310', 'kb'),
  ('obj:genotype', 'part_of', 'obj:organism', NULL, 1, 'kb', 'world:genetics/310', 'kb'),
  ('obj:phenotype', 'part_of', 'obj:organism', NULL, 1, 'kb', 'world:genetics/310', 'kb'),
  ('obj:transcription', 'part_of', 'obj:cell', NULL, 1, 'kb', 'world:genetics/310', 'kb'),
  ('obj:translation', 'part_of', 'obj:cell', NULL, 1, 'kb', 'world:genetics/310', 'kb'),
  ('obj:replication', 'part_of', 'obj:cell', NULL, 1, 'kb', 'world:genetics/310', 'kb'),
  ('obj:gene_expression', 'part_of', 'obj:cell', NULL, 1, 'kb', 'world:genetics/310', 'kb'),
  ('obj:meiosis', 'part_of', 'obj:cell', NULL, 1, 'kb', 'world:genetics/310', 'kb'),
  ('obj:haploid_cell', 'is_a', 'obj:cell', NULL, 2, 'kb', 'world:genetics/310', 'kb'),
  ('obj:diploid_cell', 'is_a', 'obj:cell', NULL, 2, 'kb', 'world:genetics/310', 'kb'),
  ('obj:transgenic_organism', 'is_a', 'obj:organism', NULL, 2, 'kb', 'world:genetics/310', 'kb'),
  ('obj:genetic_testing', 'part_of', 'obj:medicine', NULL, 1, 'kb', 'world:genetics/310', 'kb'),
  ('obj:genetic_diagnosis', 'part_of', 'obj:medicine', NULL, 1, 'kb', 'world:genetics/310', 'kb'),
  ('obj:genetic_variation', 'part_of', 'obj:population', NULL, 1, 'kb', 'world:genetics/310', 'kb'),
  ('obj:gene_flow', 'part_of', 'obj:population', NULL, 1, 'kb', 'world:genetics/310', 'kb'),
  ('obj:translation', 'has_part', 'obj:protein', NULL, 3, 'kb', 'world:genetics/310', 'kb'),
  ('obj:genetics', 'is_a', 'obj:science', NULL, 2, 'kb', 'world:genetics/310', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:dna', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:rna', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:gene', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:chromosome', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:genome', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:genotype', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:phenotype', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:transcription', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:translation', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:replication', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:gene_expression', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:meiosis', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:haploid_cell', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:diploid_cell', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:transgenic_organism', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:genetic_testing', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:genetic_diagnosis', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:genetic_variation', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:gene_flow', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:genetics', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:cell', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:molecule', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:organism', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:medicine', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:population', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:protein', 'world:genetics/310'),
  ('dom:science.biology.genetics', 'obj:science', 'world:genetics/310');
