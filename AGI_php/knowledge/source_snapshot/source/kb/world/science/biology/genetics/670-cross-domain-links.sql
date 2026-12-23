-- Генетика, задача lw-genetics-47: перекрёстные связи с существующими понятиями.
-- Метка строк — source = 'world:genetics/670'.

DELETE FROM rita_relation WHERE source = 'world:genetics/670';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/670';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:gene', 'part_of', 'obj:cell', NULL, 31, 'kb', 'world:genetics/670', 'kb'),
  ('obj:chromosome', 'part_of', 'obj:organism', NULL, 32, 'kb', 'world:genetics/670', 'kb'),
  ('obj:genotype', 'part_of', 'obj:organism', NULL, 33, 'kb', 'world:genetics/670', 'kb'),
  ('obj:phenotype', 'part_of', 'obj:organism', NULL, 34, 'kb', 'world:genetics/670', 'kb'),
  ('obj:genetic_variation', 'part_of', 'obj:population', NULL, 35, 'kb', 'world:genetics/670', 'kb'),
  ('obj:genetic_testing', 'part_of', 'obj:medicine', NULL, 36, 'kb', 'world:genetics/670', 'kb'),
  ('obj:genetic_diagnosis', 'part_of', 'obj:medicine', NULL, 37, 'kb', 'world:genetics/670', 'kb'),
  ('obj:restriction_enzyme', 'is_a', 'obj:enzyme', NULL, 38, 'kb', 'world:genetics/670', 'kb'),
  ('obj:histone', 'is_a', 'obj:protein', NULL, 39, 'kb', 'world:genetics/670', 'kb'),
  ('obj:haploid_cell', 'part_of', 'obj:organism', NULL, 40, 'kb', 'world:genetics/670', 'kb'),
  ('obj:diploid_cell', 'part_of', 'obj:organism', NULL, 41, 'kb', 'world:genetics/670', 'kb'),
  ('obj:gene_expression', 'part_of', 'obj:organism', NULL, 42, 'kb', 'world:genetics/670', 'kb'),
  ('obj:transcription', 'part_of', 'obj:organism', NULL, 43, 'kb', 'world:genetics/670', 'kb'),
  ('obj:translation', 'part_of', 'obj:organism', NULL, 44, 'kb', 'world:genetics/670', 'kb'),
  ('obj:genome_sequencing', 'used_for', 'act:compare', NULL, 45, 'kb', 'world:genetics/670', 'kb'),
  ('obj:genetic_testing', 'used_for', 'act:measure', NULL, 46, 'kb', 'world:genetics/670', 'kb'),
  ('obj:genetic_testing', 'used_for', 'act:compare', NULL, 47, 'kb', 'world:genetics/670', 'kb'),
  ('obj:genetic_diagnosis', 'used_for', 'act:research', NULL, 48, 'kb', 'world:genetics/670', 'kb'),
  ('obj:genetic_diagnosis', 'used_for', 'act:measure', NULL, 49, 'kb', 'world:genetics/670', 'kb'),
  ('obj:genome_sequencing', 'used_for', 'act:research', NULL, 50, 'kb', 'world:genetics/670', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:gene', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'obj:chromosome', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'obj:genotype', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'obj:phenotype', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'obj:genetic_variation', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'obj:genetic_testing', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'obj:genetic_diagnosis', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'obj:restriction_enzyme', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'obj:histone', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'obj:haploid_cell', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'obj:diploid_cell', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'obj:gene_expression', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'obj:transcription', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'obj:translation', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'obj:genome_sequencing', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'obj:cell', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'obj:organism', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'obj:population', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'obj:medicine', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'obj:enzyme', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'obj:protein', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'act:measure', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'act:compare', 'world:genetics/670'),
  ('dom:science.biology.genetics', 'act:research', 'world:genetics/670');
