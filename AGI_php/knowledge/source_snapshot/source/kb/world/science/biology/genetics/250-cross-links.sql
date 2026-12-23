-- Генетика, перекрёстные связи с клеткой, организмом и популяцией.
-- Источники: OpenStax Biology 2e, разделы «The Structure of DNA», «The Chromosomal Basis of Inheritance» и «Population Genetics»; Campbell Biology, 12th ed., разделы «The Genetic Basis of Development» и «The Evolution of Populations».

DELETE FROM rita_relation WHERE source = 'world:genetics/250';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/250';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:genome', 'part_of', 'obj:cell', NULL, 1, 'kb', 'world:genetics/250', 'kb'),
  ('obj:genome', 'part_of', 'obj:organism', NULL, 2, 'kb', 'world:genetics/250', 'kb'),
  ('obj:chromosome', 'part_of', 'obj:nucleus', NULL, 1, 'kb', 'world:genetics/250', 'kb'),
  ('obj:chromosome', 'part_of', 'obj:cell', NULL, 2, 'kb', 'world:genetics/250', 'kb'),
  ('obj:gene', 'made_of', 'obj:dna', NULL, 1, 'kb', 'world:genetics/250', 'kb'),
  ('obj:gene', 'part_of', 'obj:chromosome', NULL, 2, 'kb', 'world:genetics/250', 'kb'),
  ('obj:dna', 'part_of', 'obj:nucleus', NULL, 1, 'kb', 'world:genetics/250', 'kb'),
  ('obj:dna', 'part_of', 'obj:cell', NULL, 2, 'kb', 'world:genetics/250', 'kb'),
  ('obj:protein', 'part_of', 'obj:cell', NULL, 1, 'kb', 'world:genetics/250', 'kb'),
  ('obj:haploid_cell', 'part_of', 'obj:organism', NULL, 1, 'kb', 'world:genetics/250', 'kb'),
  ('obj:diploid_cell', 'part_of', 'obj:organism', NULL, 2, 'kb', 'world:genetics/250', 'kb'),
  ('obj:phenotype', 'part_of', 'obj:organism', NULL, 1, 'kb', 'world:genetics/250', 'kb'),
  ('obj:genotype', 'part_of', 'obj:organism', NULL, 1, 'kb', 'world:genetics/250', 'kb'),
  ('obj:trait', 'part_of', 'obj:organism', NULL, 1, 'kb', 'world:genetics/250', 'kb'),
  ('obj:genetic_population', 'is_a', 'obj:population', NULL, 2, 'kb', 'world:genetics/250', 'kb'),
  ('obj:genetic_population', 'has_part', 'obj:organism', NULL, 1, 'kb', 'world:genetics/250', 'kb'),
  ('obj:genetic_population', 'part_of', 'obj:population', NULL, 2, 'kb', 'world:genetics/250', 'kb'),
  ('obj:genome', 'part_of', 'obj:plant', NULL, 3, 'kb', 'world:genetics/250', 'kb'),
  ('obj:genome', 'part_of', 'obj:animal', NULL, 4, 'kb', 'world:genetics/250', 'kb'),
  ('obj:genome', 'part_of', 'obj:human', NULL, 5, 'kb', 'world:genetics/250', 'kb'),
  ('obj:chloroplast', 'has_part', 'obj:genome', NULL, 1, 'kb', 'world:genetics/250', 'kb'),
  ('obj:seed', 'has_part', 'obj:genome', NULL, 1, 'kb', 'world:genetics/250', 'kb'),
  ('obj:plant', 'has_part', 'obj:genome', NULL, 6, 'kb', 'world:genetics/250', 'kb'),
  ('obj:animal', 'has_part', 'obj:genome', NULL, 1, 'kb', 'world:genetics/250', 'kb'),
  ('obj:human', 'has_part', 'obj:genome', NULL, 1, 'kb', 'world:genetics/250', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:cell', 'world:genetics/250'),
  ('dom:science.biology.genetics', 'obj:organism', 'world:genetics/250'),
  ('dom:science.biology.genetics', 'obj:nucleus', 'world:genetics/250'),
  ('dom:science.biology.genetics', 'obj:dna', 'world:genetics/250'),
  ('dom:science.biology.genetics', 'obj:protein', 'world:genetics/250'),
  ('dom:science.biology.genetics', 'obj:population', 'world:genetics/250'),
  ('dom:science.biology.genetics', 'obj:plant', 'world:genetics/250'),
  ('dom:science.biology.genetics', 'obj:animal', 'world:genetics/250'),
  ('dom:science.biology.genetics', 'obj:human', 'world:genetics/250'),
  ('dom:science.biology.genetics', 'obj:chloroplast', 'world:genetics/250'),
  ('dom:science.biology.genetics', 'obj:seed', 'world:genetics/250');
