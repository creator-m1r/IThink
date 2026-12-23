-- Генетика, связи и причины передачи наследственной информации.
-- Источники: OpenStax Biology 2e, разделы «Meiosis», «The Chromosomal Basis of Inheritance»
-- и «Population Genetics»; Campbell Biology, 12th ed., разделы «The Evolution of Populations»
-- и «The Genetic Basis of Development».

DELETE FROM rita_relation WHERE source = 'world:genetics/240';
DELETE FROM rita_event WHERE source = 'world:genetics/240';
DELETE FROM rita_causal WHERE source = 'world:genetics/240';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/240';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:gene', 'has_part', 'obj:allele', NULL, 6, 'kb', 'world:genetics/240', 'kb'),
  ('obj:chromosome', 'has_part', 'obj:gene', NULL, 7, 'kb', 'world:genetics/240', 'kb'),
  ('obj:genome', 'has_part', 'obj:gene', NULL, 8, 'kb', 'world:genetics/240', 'kb'),
  ('obj:genotype', 'has_part', 'obj:allele', NULL, 9, 'kb', 'world:genetics/240', 'kb'),
  ('obj:phenotype', 'has_part', 'obj:trait', NULL, 10, 'kb', 'world:genetics/240', 'kb'),
  ('obj:mutation', 'part_of', 'obj:genetic_variation', NULL, 3, 'kb', 'world:genetics/240', 'kb'),
  ('obj:genetic_recombination', 'part_of', 'obj:genetic_variation', NULL, 4, 'kb', 'world:genetics/240', 'kb'),
  ('obj:crossing_over', 'part_of', 'obj:genetic_recombination', NULL, 5, 'kb', 'world:genetics/240', 'kb'),
  ('obj:meiosis', 'has_part', 'obj:crossing_over', NULL, 6, 'kb', 'world:genetics/240', 'kb'),
  ('obj:meiosis', 'has_part', 'obj:haploid_cell', NULL, 7, 'kb', 'world:genetics/240', 'kb'),
  ('obj:haploid_cell', 'has_part', 'obj:allele', NULL, 2, 'kb', 'world:genetics/240', 'kb'),
  ('obj:gene_flow', 'has_quality', 'obj:genetic_variation', NULL, 3, 'kb', 'world:genetics/240', 'kb'),
  ('obj:genetic_drift', 'has_quality', 'obj:genetic_variation', NULL, 4, 'kb', 'world:genetics/240', 'kb'),
  ('obj:genetic_population', 'has_quality', 'obj:genetic_variation', NULL, 5, 'kb', 'world:genetics/240', 'kb'),
  ('obj:selection', 'used_for', 'act:choose', NULL, 6, 'kb', 'world:genetics/240', 'kb'),
  ('obj:meiosis', 'part_of', 'obj:cell_division', NULL, 8, 'kb', 'world:genetics/240', 'kb'),
  ('obj:crossing_over', 'part_of', 'obj:meiosis', NULL, 9, 'kb', 'world:genetics/240', 'kb'),
  ('obj:genetic_recombination', 'part_of', 'obj:genetic_variation', NULL, 10, 'kb', 'world:genetics/240', 'kb'),
  ('obj:gene_flow', 'part_of', 'obj:genetic_variation', NULL, 11, 'kb', 'world:genetics/240', 'kb'),
  ('obj:genetic_drift', 'part_of', 'obj:genetic_variation', NULL, 12, 'kb', 'world:genetics/240', 'kb'),
  ('obj:allele', 'part_of', 'obj:genotype', NULL, 13, 'kb', 'world:genetics/240', 'kb'),
  ('obj:trait', 'part_of', 'obj:phenotype', NULL, 14, 'kb', 'world:genetics/240', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:genetics_mutation_changes_gene240', 'obj:mutation', 'sg', 'изменять/изменить', 'последовательность ген:acc_sg', 0, NULL, 'world:genetics/240'),
  ('ev:genetics_gene_changes_protein240', 'obj:gene', 'sg', 'изменять/изменить', 'структура белок:acc_sg', 0, NULL, 'world:genetics/240'),
  ('ev:genetics_protein_changes_trait240', 'obj:protein', 'sg', 'изменять/изменить', 'признак:acc_sg', 0, NULL, 'world:genetics/240'),
  ('ev:genetics_meiosis_forms_gametes240', 'obj:meiosis', 'sg', 'образовывать/образовать', 'гаплоидный клетка:acc_pl', 0, NULL, 'world:genetics/240'),
  ('ev:genetics_crossing_over_recombines240', 'obj:crossing_over', 'sg', 'создавать/создать', 'новый сочетание:acc_pl аллель:gen_pl', 0, NULL, 'world:genetics/240'),
  ('ev:genetics_gene_flow_moves_alleles240', 'obj:gene_flow', 'sg', 'переносить/перенести', 'аллель:acc_pl между популяция:ins_pl', 0, NULL, 'world:genetics/240'),
  ('ev:genetics_drift_changes_frequency240', 'obj:genetic_drift', 'sg', 'изменять/изменить', 'частота аллель:acc_sg', 0, NULL, 'world:genetics/240'),
  ('ev:genetics_selection_favors_trait240', 'obj:selection', 'sg', 'увеличивать/увеличить', 'частота признак:gen_sg', 0, NULL, 'world:genetics/240'),
  ('ev:genetics_recombination_increases_variation240', 'obj:genetic_recombination', 'sg', 'увеличивать/увеличить', 'генетический разнообразие:acc_sg', 0, NULL, 'world:genetics/240'),
  ('ev:genetics_population_evolves240', 'obj:genetic_population', 'sg', 'изменяться/измениться', 'от поколения к поколение:dat_sg', 0, NULL, 'world:genetics/240');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:genetics_mutation_changes_gene240', 'ev:genetics_gene_changes_protein240', 1, 'world:genetics/240'),
  ('ev:genetics_gene_changes_protein240', 'ev:genetics_protein_changes_trait240', 2, 'world:genetics/240'),
  ('ev:genetics_meiosis_forms_gametes240', 'ev:genetics_crossing_over_recombines240', 3, 'world:genetics/240'),
  ('ev:genetics_crossing_over_recombines240', 'ev:genetics_recombination_increases_variation240', 4, 'world:genetics/240'),
  ('ev:genetics_gene_flow_moves_alleles240', 'ev:genetics_population_evolves240', 5, 'world:genetics/240'),
  ('ev:genetics_drift_changes_frequency240', 'ev:genetics_population_evolves240', 6, 'world:genetics/240'),
  ('ev:genetics_selection_favors_trait240', 'ev:genetics_population_evolves240', 7, 'world:genetics/240'),
  ('ev:genetics_recombination_increases_variation240', 'ev:genetics_selection_favors_trait240', 8, 'world:genetics/240'),
  ('ev:genetics_protein_changes_trait240', 'ev:genetics_selection_favors_trait240', 9, 'world:genetics/240'),
  ('ev:genetics_meiosis_forms_gametes240', 'ev:genetics_population_evolves240', 10, 'world:genetics/240');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:mutation', 'world:genetics/240'),
  ('dom:science.biology.genetics', 'obj:gene', 'world:genetics/240'),
  ('dom:science.biology.genetics', 'obj:protein', 'world:genetics/240'),
  ('dom:science.biology.genetics', 'obj:meiosis', 'world:genetics/240'),
  ('dom:science.biology.genetics', 'obj:haploid_cell', 'world:genetics/240'),
  ('dom:science.biology.genetics', 'obj:crossing_over', 'world:genetics/240'),
  ('dom:science.biology.genetics', 'obj:gene_flow', 'world:genetics/240'),
  ('dom:science.biology.genetics', 'obj:genetic_drift', 'world:genetics/240'),
  ('dom:science.biology.genetics', 'obj:selection', 'world:genetics/240'),
  ('dom:science.biology.genetics', 'obj:genetic_recombination', 'world:genetics/240'),
  ('dom:science.biology.genetics', 'obj:genetic_population', 'world:genetics/240');
