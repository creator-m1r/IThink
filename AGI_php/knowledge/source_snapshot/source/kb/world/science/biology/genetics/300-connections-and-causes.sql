-- Генетика, задача lw-genetics-10: значения, связи и причины процессов.
-- Источники: Campbell Biology, 12th ed.; OpenStax Biology 2e; NHGRI Talking Glossary of Genetic Terms.
-- Метка строк — source = 'world:genetics/300'.

DELETE FROM rita_relation WHERE source = 'world:genetics/300';
DELETE FROM rita_event WHERE source = 'world:genetics/300';
DELETE FROM rita_causal WHERE source = 'world:genetics/300';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/300';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:dna', 'made_of', 'obj:nucleotide', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:gene', 'has_part', 'obj:promoter', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:chromosome', 'has_part', 'obj:gene', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:genome', 'has_part', 'obj:chromosome', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:allele', 'part_of', 'obj:gene', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:genotype', 'has_part', 'obj:allele', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:phenotype', 'has_part', 'obj:trait', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:gene_expression', 'has_part', 'obj:transcription', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:gene_expression', 'has_part', 'obj:translation', NULL, 2, 'kb', 'world:genetics/300', 'kb'),
  ('obj:transcription', 'has_part', 'obj:messenger_rna', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:translation', 'has_part', 'obj:protein', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:replication', 'has_part', 'obj:dna_polymerase', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:mutation', 'part_of', 'obj:genetic_variation', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:genetic_recombination', 'part_of', 'obj:genetic_variation', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:crossing_over', 'part_of', 'obj:meiosis', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:meiosis', 'part_of', 'obj:cell_division', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:meiosis', 'has_part', 'obj:haploid_cell', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:somatic_mutation', 'is_a', 'obj:mutation', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:germline_mutation', 'is_a', 'obj:mutation', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:dna_repair', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:homologous_recombination', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:gene_flow', 'part_of', 'obj:genetic_variation', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:genetic_drift', 'part_of', 'obj:genetic_variation', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:selection', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/300', 'kb'),
  ('obj:genetic_architecture', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/300', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:genetics_mutation_changes_sequence300', 'obj:mutation', 'sg', 'изменять/изменить', 'последовательность:acc_sg', 0, NULL, 'world:genetics/300'),
  ('ev:genetics_repair_removes_damage300', 'obj:dna_repair', 'sg', 'исправлять/исправить', 'повреждение:acc_sg', 0, NULL, 'world:genetics/300'),
  ('ev:genetics_replication_copies_dna300', 'obj:replication', 'sg', 'создавать/создать', 'копия:acc_sg', 0, NULL, 'world:genetics/300'),
  ('ev:genetics_transcription_makes_rna300', 'obj:transcription', 'sg', 'синтезировать/синтезировать', 'цепь:acc_sg', 0, NULL, 'world:genetics/300'),
  ('ev:genetics_translation_makes_protein300', 'obj:translation', 'sg', 'синтезировать/синтезировать', 'белок:acc_sg', 0, NULL, 'world:genetics/300'),
  ('ev:genetics_expression_produces_product300', 'obj:gene_expression', 'sg', 'образовывать/образовать', 'функциональный продукт:acc_sg', 0, NULL, 'world:genetics/300'),
  ('ev:genetics_meiosis_forms_haploid300', 'obj:meiosis', 'sg', 'образовывать/образовать', 'гаплоидный клетка:acc_pl', 0, NULL, 'world:genetics/300'),
  ('ev:genetics_crossing_over_recombines300', 'obj:crossing_over', 'sg', 'создавать/создать', 'новый сочетание аллель:acc_pl', 0, NULL, 'world:genetics/300'),
  ('ev:genetics_selection_changes_frequency300', 'obj:selection', 'sg', 'изменять/изменить', 'частота аллель:acc_sg', 0, NULL, 'world:genetics/300'),
  ('ev:genetics_gene_flow_moves_alleles300', 'obj:gene_flow', 'sg', 'переносить/перенести', 'аллель между популяция:acc_pl', 0, NULL, 'world:genetics/300');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:genetics_mutation_changes_sequence300', 'ev:genetics_expression_produces_product300', 1, 'world:genetics/300'),
  ('ev:genetics_repair_removes_damage300', 'ev:genetics_replication_copies_dna300', 2, 'world:genetics/300'),
  ('ev:genetics_replication_copies_dna300', 'ev:genetics_transcription_makes_rna300', 3, 'world:genetics/300'),
  ('ev:genetics_transcription_makes_rna300', 'ev:genetics_translation_makes_protein300', 4, 'world:genetics/300'),
  ('ev:genetics_translation_makes_protein300', 'ev:genetics_expression_produces_product300', 5, 'world:genetics/300'),
  ('ev:genetics_meiosis_forms_haploid300', 'ev:genetics_crossing_over_recombines300', 6, 'world:genetics/300'),
  ('ev:genetics_crossing_over_recombines300', 'ev:genetics_selection_changes_frequency300', 7, 'world:genetics/300'),
  ('ev:genetics_gene_flow_moves_alleles300', 'ev:genetics_selection_changes_frequency300', 8, 'world:genetics/300'),
  ('ev:genetics_selection_changes_frequency300', 'ev:genetics_expression_produces_product300', 9, 'world:genetics/300'),
  ('ev:genetics_mutation_changes_sequence300', 'ev:genetics_repair_removes_damage300', 10, 'world:genetics/300');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:dna', 'world:genetics/300'),
  ('dom:science.biology.genetics', 'obj:gene', 'world:genetics/300'),
  ('dom:science.biology.genetics', 'obj:chromosome', 'world:genetics/300'),
  ('dom:science.biology.genetics', 'obj:genome', 'world:genetics/300'),
  ('dom:science.biology.genetics', 'obj:allele', 'world:genetics/300'),
  ('dom:science.biology.genetics', 'obj:genotype', 'world:genetics/300'),
  ('dom:science.biology.genetics', 'obj:phenotype', 'world:genetics/300'),
  ('dom:science.biology.genetics', 'obj:gene_expression', 'world:genetics/300'),
  ('dom:science.biology.genetics', 'obj:transcription', 'world:genetics/300'),
  ('dom:science.biology.genetics', 'obj:translation', 'world:genetics/300'),
  ('dom:science.biology.genetics', 'obj:replication', 'world:genetics/300'),
  ('dom:science.biology.genetics', 'obj:mutation', 'world:genetics/300'),
  ('dom:science.biology.genetics', 'obj:genetic_recombination', 'world:genetics/300'),
  ('dom:science.biology.genetics', 'obj:crossing_over', 'world:genetics/300'),
  ('dom:science.biology.genetics', 'obj:meiosis', 'world:genetics/300'),
  ('dom:science.biology.genetics', 'obj:haploid_cell', 'world:genetics/300'),
  ('dom:science.biology.genetics', 'obj:dna_repair', 'world:genetics/300'),
  ('dom:science.biology.genetics', 'obj:gene_flow', 'world:genetics/300'),
  ('dom:science.biology.genetics', 'obj:selection', 'world:genetics/300'),
  ('dom:science.biology.genetics', 'obj:genetic_architecture', 'world:genetics/300');
