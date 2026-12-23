-- Генетика, раунд 13, задача 3: связи и причины процессов наследования.
-- Новых понятий нет: используются понятия задач 1–2 и общей биологии.
-- Источники: Campbell Biology, 12th ed., разделы «The Molecular Basis of Inheritance» и
-- «Population Genetics»; OpenStax Biology 2e, разделы «Gene Regulation» и «Population Genetics»;
-- Большая российская энциклопедия, статьи «Генетическая рекомбинация», «Генетический дрейф» и «Транспозон».
-- Метка строк — source = 'world:genetics/130'.

DELETE FROM rita_relation WHERE source = 'world:genetics/130';
DELETE FROM rita_event WHERE source = 'world:genetics/130';
DELETE FROM rita_causal WHERE source = 'world:genetics/130';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:genetics', 'has_part', 'obj:gene_expression', NULL, 13, 'kb', 'world:genetics/130', 'kb'),
  ('obj:genetics', 'has_part', 'obj:gene_regulation', NULL, 14, 'kb', 'world:genetics/130', 'kb'),
  ('obj:genetics', 'has_part', 'obj:genetic_recombination', NULL, 15, 'kb', 'world:genetics/130', 'kb'),
  ('obj:genetics', 'has_part', 'obj:genetic_drift', NULL, 16, 'kb', 'world:genetics/130', 'kb'),
  ('obj:genetics', 'has_part', 'obj:gene_flow', NULL, 17, 'kb', 'world:genetics/130', 'kb'),
  ('obj:chromatin', 'has_part', 'obj:dna', NULL, 1, 'kb', 'world:genetics/130', 'kb'),
  ('obj:chromatin', 'has_part', 'obj:histone', NULL, 2, 'kb', 'world:genetics/130', 'kb'),
  ('obj:gene', 'has_part', 'obj:exon', NULL, 2, 'kb', 'world:genetics/130', 'kb'),
  ('obj:gene', 'has_part', 'obj:intron', NULL, 3, 'kb', 'world:genetics/130', 'kb'),
  ('obj:gene', 'has_part', 'obj:promoter', NULL, 4, 'kb', 'world:genetics/130', 'kb'),
  ('obj:genetic_map', 'has_part', 'obj:genetic_marker', NULL, 1, 'kb', 'world:genetics/130', 'kb'),
  ('obj:genetic_map', 'has_part', 'obj:gene', NULL, 2, 'kb', 'world:genetics/130', 'kb'),
  ('obj:karyotype', 'has_part', 'obj:chromosome', NULL, 1, 'kb', 'world:genetics/130', 'kb'),
  ('obj:genomic_imprinting', 'has_part', 'obj:epigenetic_mark', NULL, 1, 'kb', 'world:genetics/130', 'kb'),
  ('obj:genetic_recombination', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:genetics/130', 'kb'),
  ('obj:genetic_map', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:genetics/130', 'kb'),
  ('obj:pedigree', 'used_for', 'act:learn', NULL, 4, 'kb', 'world:genetics/130', 'kb'),
  ('obj:genetic_drift', 'has_quality', 'obj:genetic_variation', NULL, 1, 'kb', 'world:genetics/130', 'kb'),
  ('obj:gene_flow', 'has_quality', 'obj:genetic_variation', NULL, 2, 'kb', 'world:genetics/130', 'kb'),
  ('obj:carrier', 'has_quality', 'obj:recessive_trait', NULL, 1, 'kb', 'world:genetics/130', 'kb'),
  ('obj:polyploidy', 'has_quality', 'obj:chromosome_number_change', NULL, 1, 'kb', 'world:genetics/130', 'kb'),
  ('obj:genetic_variant', 'part_of', 'obj:genome', NULL, 2, 'kb', 'world:genetics/130', 'kb'),
  ('obj:genetic_marker', 'part_of', 'obj:genome', NULL, 1, 'kb', 'world:genetics/130', 'kb'),
  ('obj:telomere', 'part_of', 'obj:chromosome', NULL, 1, 'kb', 'world:genetics/130', 'kb'),
  ('obj:centromere', 'part_of', 'obj:chromosome', NULL, 2, 'kb', 'world:genetics/130', 'kb'),
  ('obj:genetic_testing', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:genetics/130', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:gene_expression', 'world:genetics/130'),
  ('dom:science.biology.genetics', 'obj:gene_regulation', 'world:genetics/130'),
  ('dom:science.biology.genetics', 'obj:genetic_recombination', 'world:genetics/130'),
  ('dom:science.biology.genetics', 'obj:genetic_drift', 'world:genetics/130'),
  ('dom:science.biology.genetics', 'obj:gene_flow', 'world:genetics/130'),
  ('dom:science.biology.genetics', 'obj:chromatin', 'world:genetics/130'),
  ('dom:science.biology.genetics', 'obj:genetic_map', 'world:genetics/130'),
  ('dom:science.biology.genetics', 'obj:genomic_imprinting', 'world:genetics/130'),
  ('dom:science.biology.genetics', 'obj:genetic_testing', 'world:genetics/130');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:genetics_regulation_changes_activity130', 'obj:gene_regulation', 'sg', 'изменять/изменить', 'активность ген:acc_sg', 0, NULL, 'world:genetics/130'),
  ('ev:genetics_mark_changes_activity130', 'obj:epigenetic_mark', 'sg', 'изменять/изменить', 'активность ген:acc_sg', 0, NULL, 'world:genetics/130'),
  ('ev:genetics_transposon_moves130', 'obj:transposon', 'sg', 'перемещаться/переместиться', 'в геном:acc_sg', 0, NULL, 'world:genetics/130'),
  ('ev:genetics_drift_changes_frequency130', 'obj:genetic_drift', 'sg', 'изменять/изменить', 'частота аллель:acc_sg в популяция:prep_sg', 0, NULL, 'world:genetics/130'),
  ('ev:genetics_flow_transfers_alleles130', 'obj:gene_flow', 'sg', 'переносить/перенести', 'аллель:acc_pl между популяция:ins_pl', 0, NULL, 'world:genetics/130'),
  ('ev:genetics_recombination_forms_combinations130', 'obj:genetic_recombination', 'sg', 'образовывать/образовать', 'новый сочетание:acc_pl генетический материал:gen_sg', 0, NULL, 'world:genetics/130'),
  ('ev:genetics_linkage_unites_genes130', 'obj:genetic_linkage', 'sg', 'объединять/объединить', 'ген:acc_pl при наследование:prep_sg', 0, NULL, 'world:genetics/130'),
  ('ev:genetics_diagnosis_finds_variant130', 'obj:genetic_diagnosis', 'sg', 'выявлять/выявить', 'генетический вариант:acc_sg', 0, NULL, 'world:genetics/130'),
  ('ev:genetics_testing_finds_variant130', 'obj:genetic_testing', 'sg', 'выявлять/выявить', 'вариант ген:acc_pl', 0, NULL, 'world:genetics/130'),
  ('ev:genetics_screening_finds_state130', 'obj:genetic_screening', 'sg', 'обнаруживать/обнаружить', 'наследственный состояние:acc_pl', 0, NULL, 'world:genetics/130'),
  ('ev:genetics_karyotype_describes_set130', 'obj:karyotype', 'sg', 'описывать/описать', 'набор хромосома:acc_sg', 0, NULL, 'world:genetics/130'),
  ('ev:genetics_imprinting_changes_expression130', 'obj:genomic_imprinting', 'sg', 'изменять/изменить', 'активность ген:acc_sg', 0, NULL, 'world:genetics/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:genetics_regulation_changes_activity130', 'ev:genetics_mark_changes_activity130', 1, 'world:genetics/130'),
  ('ev:genetics_mark_changes_activity130', 'ev:genetics_imprinting_changes_expression130', 2, 'world:genetics/130'),
  ('ev:genetics_imprinting_changes_expression130', 'ev:genetics_gene_expresses30', 3, 'world:genetics/130'),
  ('ev:genetics_gene_expresses30', 'ev:genetics_protein_forms30', 4, 'world:genetics/130'),
  ('ev:genetics_transposon_moves130', 'ev:genetics_mutation_occurs30', 5, 'world:genetics/130'),
  ('ev:genetics_mutation_occurs30', 'ev:mutation_changes_material80', 6, 'world:genetics/130'),
  ('ev:genetics_recombination_forms_combinations130', 'ev:genetics_population_variation80', 7, 'world:genetics/130'),
  ('ev:genetics_drift_changes_frequency130', 'ev:genetics_evolution_occurs80', 8, 'world:genetics/130'),
  ('ev:genetics_flow_transfers_alleles130', 'ev:genetics_population_variation80', 9, 'world:genetics/130'),
  ('ev:genetics_linkage_unites_genes130', 'ev:genetics_genotype_inherited80', 10, 'world:genetics/130'),
  ('ev:genetics_diagnosis_finds_variant130', 'ev:genetics_phenotype_expression80', 11, 'world:genetics/130'),
  ('ev:genetics_testing_finds_variant130', 'ev:genetics_diagnosis_finds_variant130', 12, 'world:genetics/130'),
  ('ev:genetics_screening_finds_state130', 'ev:genetics_testing_finds_variant130', 13, 'world:genetics/130'),
  ('ev:genetics_karyotype_describes_set130', 'ev:genetics_diagnosis_finds_variant130', 14, 'world:genetics/130');
