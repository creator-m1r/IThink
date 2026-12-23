-- Генетика, задача lw-genetics-40: связи и причины наследования и изменчивости.
-- Метка строк — source = 'world:genetics/600'.

DELETE FROM rita_relation WHERE source = 'world:genetics/600';
DELETE FROM rita_essence WHERE source = 'world:genetics/600';
DELETE FROM rita_event WHERE source = 'world:genetics/600';
DELETE FROM rita_causal WHERE source = 'world:genetics/600';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/600';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:genetic_recombination', 'part_of', 'obj:heredity', NULL, 1, 'kb', 'world:genetics/600', 'kb'),
  ('obj:genetic_recombination', 'has_part', 'obj:crossing_over', NULL, 2, 'kb', 'world:genetics/600', 'kb'),
  ('obj:homologous_recombination', 'is_a', 'obj:genetic_recombination', NULL, 3, 'kb', 'world:genetics/600', 'kb'),
  ('obj:crossing_over', 'part_of', 'obj:meiosis', NULL, 4, 'kb', 'world:genetics/600', 'kb'),
  ('obj:crossing_over', 'has_part', 'obj:homologous_chromosome', 2, 5, 'kb', 'world:genetics/600', 'kb'),
  ('obj:meiosis', 'has_part', 'obj:haploid_cell', NULL, 6, 'kb', 'world:genetics/600', 'kb'),
  ('obj:allele', 'part_of', 'obj:chromosome', NULL, 7, 'kb', 'world:genetics/600', 'kb'),
  ('obj:chromosome', 'made_of', 'obj:dna', NULL, 8, 'kb', 'world:genetics/600', 'kb'),
  ('obj:genetic_variant', 'made_of', 'obj:dna', NULL, 9, 'kb', 'world:genetics/600', 'kb'),
  ('obj:mutation', 'is_a', 'obj:genetic_variant', NULL, 10, 'kb', 'world:genetics/600', 'kb'),
  ('obj:genotype', 'has_part', 'obj:allele', NULL, 11, 'kb', 'world:genetics/600', 'kb'),
  ('obj:genotype', 'has_quality', 'obj:genetic_variation', NULL, 12, 'kb', 'world:genetics/600', 'kb'),
  ('obj:phenotype', 'has_quality', 'obj:genetic_variation', NULL, 13, 'kb', 'world:genetics/600', 'kb'),
  ('obj:genetic_variation', 'part_of', 'obj:genetic_population', NULL, 14, 'kb', 'world:genetics/600', 'kb'),
  ('obj:genetic_population', 'has_part', 'obj:allele', NULL, 15, 'kb', 'world:genetics/600', 'kb'),
  ('obj:gene_expression', 'needs', 'obj:gene', NULL, 16, 'kb', 'world:genetics/600', 'kb'),
  ('obj:gene_expression', 'gives', 'obj:protein', NULL, 17, 'kb', 'world:genetics/600', 'kb'),
  ('obj:transcription', 'part_of', 'obj:gene_expression', NULL, 18, 'kb', 'world:genetics/600', 'kb'),
  ('obj:genetic_translation', 'part_of', 'obj:gene_expression', NULL, 19, 'kb', 'world:genetics/600', 'kb'),
  ('obj:genetic_translation', 'gives', 'obj:protein', NULL, 20, 'kb', 'world:genetics/600', 'kb'),
  ('obj:replication', 'needs', 'obj:dna', NULL, 21, 'kb', 'world:genetics/600', 'kb'),
  ('obj:replication', 'gives', 'obj:dna', NULL, 22, 'kb', 'world:genetics/600', 'kb'),
  ('obj:heredity', 'needs', 'obj:genetic_variant', NULL, 23, 'kb', 'world:genetics/600', 'kb'),
  ('obj:natural_selection', 'needs', 'obj:genetic_population', NULL, 24, 'kb', 'world:genetics/600', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:gene_expression', 1, 'essential', 'is_a', 'obj:process', 'генная экспрессия — процесс использования информации гена для образования функционального продукта', 'world:genetics/600'),
  ('obj:genetic_recombination', 1, 'essential', 'is_a', 'obj:process', 'генетическая рекомбинация — процесс образования новых сочетаний генетического материала', 'world:genetics/600'),
  ('obj:genetic_recombination', 2, 'fact', 'fact', '', 'Генетическая рекомбинация создаёт новые сочетания наследственных вариантов.', 'world:genetics/600'),
  ('obj:mutation', 2, 'fact', 'fact', '', 'Мутация изменяет последовательность наследственного материала.', 'world:genetics/600'),
  ('obj:meiosis', 1, 'essential', 'is_a', 'obj:process', 'мейоз образует клетки с уменьшенным набором хромосом', 'world:genetics/600'),
  ('obj:meiosis', 2, 'fact', 'fact', '', 'Мейоз образует клетки с уменьшенным набором хромосом.', 'world:genetics/600'),
  ('obj:gene_expression', 2, 'fact', 'fact', '', 'Экспрессия гена приводит к образованию функционального продукта.', 'world:genetics/600');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:genetics_meiosis_forms_haploid600', 'obj:meiosis', 'sg', 'образовывать/образовать', 'гаплоидный клетка:acc_pl', 0, NULL, 'world:genetics/600'),
  ('ev:genetics_crossing_over_exchanges600', 'obj:crossing_over', 'sg', 'обменивать/обменять', 'участок гомологичный хромосома:acc_pl', 0, NULL, 'world:genetics/600'),
  ('ev:genetics_recombination_creates600', 'obj:genetic_recombination', 'sg', 'создавать/создать', 'новый сочетание аллель:acc_pl', 0, NULL, 'world:genetics/600'),
  ('ev:genetics_mutation_changes_dna600', 'obj:mutation', 'sg', 'изменять/изменить', 'последовательность ДНК:acc_sg', 0, NULL, 'world:genetics/600'),
  ('ev:genetics_replication_copies_dna600', 'obj:replication', 'sg', 'копировать/скопировать', 'молекула ДНК:acc_sg', 0, NULL, 'world:genetics/600'),
  ('ev:genetics_transcription_makes_rna600', 'obj:transcription', 'sg', 'создавать/создать', 'матричная молекула:acc_sg', 0, NULL, 'world:genetics/600'),
  ('ev:genetics_translation_makes_protein600', 'obj:genetic_translation', 'sg', 'образовывать/образовать', 'белок:acc_sg', 0, NULL, 'world:genetics/600'),
  ('ev:genetics_expression_changes_phenotype600', 'obj:gene_expression', 'sg', 'изменять/изменить', 'фенотип:acc_sg', 0, NULL, 'world:genetics/600'),
  ('ev:genetics_genotype_influences_phenotype600', 'obj:genotype', 'sg', 'влиять/повлиять', 'на фенотип:acc_sg', 0, NULL, 'world:genetics/600'),
  ('ev:genetics_selection_changes_frequency600', 'obj:natural_selection', 'sg', 'изменять/изменить', 'частота аллель:acc_sg', 0, NULL, 'world:genetics/600'),
  ('ev:genetics_heredity_transmits_variant600', 'obj:heredity', 'sg', 'передавать/передать', 'генетический вариант:acc_sg', 0, NULL, 'world:genetics/600'),
  ('ev:genetics_repair_restores_dna600', 'obj:dna_repair', 'sg', 'восстанавливать/восстановить', 'последовательность ДНК:acc_sg', 0, NULL, 'world:genetics/600');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:genetics_meiosis_forms_haploid600', 'ev:genetics_crossing_over_exchanges600', 1, 'world:genetics/600'),
  ('ev:genetics_crossing_over_exchanges600', 'ev:genetics_recombination_creates600', 2, 'world:genetics/600'),
  ('ev:genetics_recombination_creates600', 'ev:genetics_heredity_transmits_variant600', 3, 'world:genetics/600'),
  ('ev:genetics_mutation_changes_dna600', 'ev:genetics_genotype_influences_phenotype600', 4, 'world:genetics/600'),
  ('ev:genetics_replication_copies_dna600', 'ev:genetics_heredity_transmits_variant600', 5, 'world:genetics/600'),
  ('ev:genetics_transcription_makes_rna600', 'ev:genetics_translation_makes_protein600', 6, 'world:genetics/600'),
  ('ev:genetics_translation_makes_protein600', 'ev:genetics_expression_changes_phenotype600', 7, 'world:genetics/600'),
  ('ev:genetics_expression_changes_phenotype600', 'ev:genetics_genotype_influences_phenotype600', 8, 'world:genetics/600'),
  ('ev:genetics_genotype_influences_phenotype600', 'ev:genetics_selection_changes_frequency600', 9, 'world:genetics/600'),
  ('ev:genetics_repair_restores_dna600', 'ev:genetics_replication_copies_dna600', 10, 'world:genetics/600'),
  ('ev:genetics_heredity_transmits_variant600', 'ev:genetics_selection_changes_frequency600', 11, 'world:genetics/600');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:genetic_recombination', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:crossing_over', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:homologous_recombination', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:meiosis', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:homologous_chromosome', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:haploid_cell', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:allele', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:chromosome', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:dna', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:genetic_variant', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:mutation', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:genotype', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:phenotype', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:genetic_variation', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:genetic_population', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:gene_expression', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:gene', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:protein', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:transcription', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:genetic_translation', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:replication', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:heredity', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:natural_selection', 'world:genetics/600'),
  ('dom:science.biology.genetics', 'obj:dna_repair', 'world:genetics/600');
