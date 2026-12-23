-- Генетика, задача lw-genetics-46: связи и причины наследования и изменчивости.
-- Метка строк — source = 'world:genetics/660'.

DELETE FROM rita_relation WHERE source = 'world:genetics/660';
DELETE FROM rita_essence WHERE source = 'world:genetics/660';
DELETE FROM rita_event WHERE source = 'world:genetics/660';
DELETE FROM rita_causal WHERE source = 'world:genetics/660';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/660';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:gene', 'part_of', 'obj:dna', NULL, 1, 'kb', 'world:genetics/660', 'kb'),
  ('obj:dna', 'has_part', 'obj:gene', NULL, 2, 'kb', 'world:genetics/660', 'kb'),
  ('obj:chromosome', 'made_of', 'obj:dna', NULL, 3, 'kb', 'world:genetics/660', 'kb'),
  ('obj:allele', 'part_of', 'obj:gene', NULL, 4, 'kb', 'world:genetics/660', 'kb'),
  ('obj:genetic_variant', 'is_a', 'obj:genetic_variation', NULL, 5, 'kb', 'world:genetics/660', 'kb'),
  ('obj:mutation', 'is_a', 'obj:genetic_variant', NULL, 6, 'kb', 'world:genetics/660', 'kb'),
  ('obj:genetic_recombination', 'part_of', 'obj:genetic_variation', NULL, 7, 'kb', 'world:genetics/660', 'kb'),
  ('obj:crossing_over', 'part_of', 'obj:genetic_recombination', NULL, 8, 'kb', 'world:genetics/660', 'kb'),
  ('obj:crossing_over', 'needs', 'obj:homologous_chromosome', NULL, 9, 'kb', 'world:genetics/660', 'kb'),
  ('obj:meiosis', 'has_part', 'obj:crossing_over', NULL, 10, 'kb', 'world:genetics/660', 'kb'),
  ('obj:meiosis', 'gives', 'obj:haploid_cell', NULL, 11, 'kb', 'world:genetics/660', 'kb'),
  ('obj:genotype', 'has_part', 'obj:allele', NULL, 12, 'kb', 'world:genetics/660', 'kb'),
  ('obj:phenotype', 'needs', 'obj:genotype', NULL, 13, 'kb', 'world:genetics/660', 'kb'),
  ('obj:gene_expression', 'needs', 'obj:gene', NULL, 14, 'kb', 'world:genetics/660', 'kb'),
  ('obj:gene_expression', 'gives', 'obj:protein', NULL, 15, 'kb', 'world:genetics/660', 'kb'),
  ('obj:gene_expression', 'has_part', 'obj:transcription', NULL, 16, 'kb', 'world:genetics/660', 'kb'),
  ('obj:gene_expression', 'has_part', 'obj:genetic_translation', NULL, 17, 'kb', 'world:genetics/660', 'kb'),
  ('obj:transcription', 'needs', 'obj:dna', NULL, 18, 'kb', 'world:genetics/660', 'kb'),
  ('obj:transcription', 'gives', 'obj:rna', NULL, 19, 'kb', 'world:genetics/660', 'kb'),
  ('obj:genetic_translation', 'needs', 'obj:rna', NULL, 20, 'kb', 'world:genetics/660', 'kb'),
  ('obj:genetic_translation', 'gives', 'obj:protein', NULL, 21, 'kb', 'world:genetics/660', 'kb'),
  ('obj:replication', 'needs', 'obj:dna', NULL, 22, 'kb', 'world:genetics/660', 'kb'),
  ('obj:replication', 'gives', 'obj:dna', NULL, 23, 'kb', 'world:genetics/660', 'kb'),
  ('obj:dna_repair', 'needs', 'obj:dna', NULL, 24, 'kb', 'world:genetics/660', 'kb'),
  ('obj:natural_selection', 'needs', 'obj:genetic_population', NULL, 25, 'kb', 'world:genetics/660', 'kb'),
  ('obj:heredity', 'needs', 'obj:dna', NULL, 27, 'kb', 'world:genetics/660', 'kb'),
  ('obj:heredity', 'gives', 'obj:genetic_variant', NULL, 28, 'kb', 'world:genetics/660', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:genetic_recombination', 1, 'essential', 'is_a', 'obj:process', 'генетическая рекомбинация — процесс образования новых сочетаний наследственного материала', 'world:genetics/660'),
  ('obj:gene_expression', 1, 'essential', 'is_a', 'obj:process', 'генная экспрессия — процесс использования информации гена для образования функционального продукта', 'world:genetics/660');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:genetics660_mutation_changes_dna', 'obj:mutation', 'sg', 'изменять/изменить', 'последовательность ДНК:acc_sg', 0, NULL, 'world:genetics/660'),
  ('ev:genetics660_repair_restores_dna', 'obj:dna_repair', 'sg', 'восстанавливать/восстановить', 'повреждение ДНК:acc_sg', 0, NULL, 'world:genetics/660'),
  ('ev:genetics660_replication_copies_dna', 'obj:replication', 'sg', 'копировать/скопировать', 'молекула ДНК:acc_sg', 0, NULL, 'world:genetics/660'),
  ('ev:genetics660_transcription_makes_rna', 'obj:transcription', 'sg', 'создавать/создать', 'цепь:acc_sg', 0, NULL, 'world:genetics/660'),
  ('ev:genetics660_translation_makes_protein', 'obj:genetic_translation', 'sg', 'образовывать/образовать', 'белок:acc_sg', 0, NULL, 'world:genetics/660'),
  ('ev:genetics660_expression_changes_phenotype', 'obj:gene_expression', 'sg', 'изменять/изменить', 'фенотип:acc_sg', 0, NULL, 'world:genetics/660'),
  ('ev:genetics660_crossing_over_recombines', 'obj:crossing_over', 'sg', 'обменивать/обменять', 'участок хромосома:acc_pl', 0, NULL, 'world:genetics/660'),
  ('ev:genetics660_recombination_creates_variants', 'obj:genetic_recombination', 'sg', 'создавать/создать', 'новый сочетание наследственный вариант:acc_pl', 0, NULL, 'world:genetics/660'),
  ('ev:genetics660_heredity_transmits_variant', 'obj:heredity', 'sg', 'передавать/передать', 'генетический вариант:acc_sg', 0, NULL, 'world:genetics/660'),
  ('ev:genetics660_selection_changes_frequency', 'obj:natural_selection', 'sg', 'изменять/изменить', 'частота аллель:acc_sg', 0, NULL, 'world:genetics/660');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:genetics660_mutation_changes_dna', 'ev:genetics660_expression_changes_phenotype', 1, 'world:genetics/660'),
  ('ev:genetics660_repair_restores_dna', 'ev:genetics660_replication_copies_dna', 2, 'world:genetics/660'),
  ('ev:genetics660_replication_copies_dna', 'ev:genetics660_heredity_transmits_variant', 3, 'world:genetics/660'),
  ('ev:genetics660_transcription_makes_rna', 'ev:genetics660_translation_makes_protein', 4, 'world:genetics/660'),
  ('ev:genetics660_translation_makes_protein', 'ev:genetics660_expression_changes_phenotype', 5, 'world:genetics/660'),
  ('ev:genetics660_crossing_over_recombines', 'ev:genetics660_recombination_creates_variants', 6, 'world:genetics/660'),
  ('ev:genetics660_recombination_creates_variants', 'ev:genetics660_heredity_transmits_variant', 7, 'world:genetics/660'),
  ('ev:genetics660_heredity_transmits_variant', 'ev:genetics660_selection_changes_frequency', 8, 'world:genetics/660'),
  ('ev:genetics660_expression_changes_phenotype', 'ev:genetics660_selection_changes_frequency', 9, 'world:genetics/660'),
  ('ev:genetics660_mutation_changes_dna', 'ev:genetics660_recombination_creates_variants', 10, 'world:genetics/660');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:gene', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:dna', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:chromosome', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:allele', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:genetic_variant', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:mutation', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:genetic_variation', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:genetic_recombination', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:crossing_over', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:homologous_chromosome', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:meiosis', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:haploid_cell', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:genotype', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:phenotype', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:gene_expression', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:protein', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:transcription', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:rna', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:genetic_translation', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:replication', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:dna_repair', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:natural_selection', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:genetic_population', 'world:genetics/660'),
  ('dom:science.biology.genetics', 'obj:heredity', 'world:genetics/660');
