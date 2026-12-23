-- Генетика, задача 3 раунда 11: связи наследственного материала и причинные процессы.
-- Новых понятий нет: используются понятия задач 1–2 и общей биологии.
-- Источники: Campbell Biology, 12th ed., разделы «The Flow of Genetic Information»,
-- «Meiosis» и «Inheritance»; OpenStax Biology 2e, разделы «Meiosis» и «Mendel's Experiments».
-- Метка строк — source = 'world:genetics/80'.

DELETE FROM rita_relation WHERE source = 'world:genetics/80';
DELETE FROM rita_event WHERE source = 'world:genetics/80';
DELETE FROM rita_causal WHERE source = 'world:genetics/80';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:genetics', 'has_part', 'obj:allele', NULL, 9, 'kb', 'world:genetics/80', 'kb'),
  ('obj:genetics', 'has_part', 'obj:meiosis', NULL, 10, 'kb', 'world:genetics/80', 'kb'),
  ('obj:genetics', 'has_part', 'obj:crossing_over', NULL, 11, 'kb', 'world:genetics/80', 'kb'),
  ('obj:genetics', 'has_part', 'obj:genetic_population', NULL, 12, 'kb', 'world:genetics/80', 'kb'),
  ('obj:gene', 'has_quality', 'obj:locus', NULL, 1, 'kb', 'world:genetics/80', 'kb'),
  ('obj:locus', 'part_of', 'obj:chromosome', NULL, 1, 'kb', 'world:genetics/80', 'kb'),
  ('obj:genome', 'has_part', 'obj:chromosome', NULL, 4, 'kb', 'world:genetics/80', 'kb'),
  ('obj:genome', 'has_part', 'obj:allele', NULL, 5, 'kb', 'world:genetics/80', 'kb'),
  ('obj:genotype', 'has_part', 'obj:allele', NULL, 2, 'kb', 'world:genetics/80', 'kb'),
  ('obj:genotype', 'has_quality', 'obj:heredity', NULL, 2, 'kb', 'world:genetics/80', 'kb'),
  ('obj:phenotype', 'has_quality', 'obj:genetic_variation', NULL, 2, 'kb', 'world:genetics/80', 'kb'),
  ('obj:meiosis', 'used_for', 'act:live', NULL, 2, 'kb', 'world:genetics/80', 'kb'),
  ('obj:crossing_over', 'used_for', 'act:learn', NULL, 5, 'kb', 'world:genetics/80', 'kb'),
  ('obj:hybrid', 'is_a', 'obj:organism', NULL, 2, 'kb', 'world:genetics/80', 'kb'),
  ('obj:homozygote', 'has_quality', 'obj:genetic_variation', NULL, 3, 'kb', 'world:genetics/80', 'kb'),
  ('obj:heterozygote', 'has_quality', 'obj:genetic_variation', NULL, 4, 'kb', 'world:genetics/80', 'kb'),
  ('obj:genetic_population', 'has_part', 'obj:organism', NULL, 1, 'kb', 'world:genetics/80', 'kb'),
  ('obj:genetic_population', 'has_quality', 'obj:genetic_variation', NULL, 2, 'kb', 'world:genetics/80', 'kb'),
  ('obj:genetic_variation', 'is_a', 'prop:property', NULL, 2, 'kb', 'world:genetics/80', 'kb'),
  ('obj:genetic_code', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:genetics/80', 'kb'),
  ('obj:replication', 'used_for', 'act:live', NULL, 3, 'kb', 'world:genetics/80', 'kb'),
  ('obj:transcription', 'used_for', 'act:learn', NULL, 6, 'kb', 'world:genetics/80', 'kb'),
  ('obj:genetic_translation', 'used_for', 'act:learn', NULL, 7, 'kb', 'world:genetics/80', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:allele', 'world:genetics/80'),
  ('dom:science.biology.genetics', 'obj:locus', 'world:genetics/80'),
  ('dom:science.biology.genetics', 'obj:genotype', 'world:genetics/80'),
  ('dom:science.biology.genetics', 'obj:phenotype', 'world:genetics/80'),
  ('dom:science.biology.genetics', 'obj:meiosis', 'world:genetics/80'),
  ('dom:science.biology.genetics', 'obj:crossing_over', 'world:genetics/80'),
  ('dom:science.biology.genetics', 'obj:genetic_population', 'world:genetics/80');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:genetics_dna_replication80', 'obj:dna', 'sg', 'удваиваться/удвоиться', '', 0, NULL, 'world:genetics/80'),
  ('ev:genetics_rna_transcription80', 'obj:rna', 'sg', 'синтезироваться/синтезироваться', 'на матрица:prep_sg ДНК', 0, NULL, 'world:genetics/80'),
  ('ev:genetics_protein_translation80', 'obj:protein', 'sg', 'синтезироваться/синтезироваться', 'по матрица:dat_sg РНК', 0, NULL, 'world:genetics/80'),
  ('ev:genetics_meiosis_reduces_set80', 'obj:meiosis', 'sg', 'уменьшать/уменьшить', 'набор хромосома:acc_sg', 0, NULL, 'world:genetics/80'),
  ('ev:genetics_gametes_form80', 'obj:haploid_cell', 'pl', 'образовываться/образоваться', 'при мейоз:prep_sg', 0, NULL, 'world:genetics/80'),
  ('ev:genetics_crossing_over_recombines80', 'obj:crossing_over', 'sg', 'обменивать/обменять', 'участок хромосома:acc_pl', 0, NULL, 'world:genetics/80'),
  ('ev:genetics_alleles_combine80', 'obj:allele', 'pl', 'сочетаться/сочетаться', 'при оплодотворение:prep_sg', 0, NULL, 'world:genetics/80'),
  ('ev:genetics_genotype_inherited80', 'obj:genotype', 'sg', 'передаваться/передаться', 'потомок:dat_pl', 0, NULL, 'world:genetics/80'),
  ('ev:genetics_phenotype_expression80', 'obj:phenotype', 'sg', 'формироваться/сформироваться', 'при взаимодействие:prep_sg генотип:gen_sg и среда:gen_sg', 0, NULL, 'world:genetics/80'),
  ('ev:genetics_population_variation80', 'obj:genetic_population', 'sg', 'сохранять/сохранить', 'генетический разнообразие:acc_sg', 0, NULL, 'world:genetics/80'),
  ('ev:genetics_selection_changes_frequency80', 'obj:selection', 'sg', 'изменять/изменить', 'частота аллель:acc_sg', 0, NULL, 'world:genetics/80'),
  ('ev:genetics_evolution_occurs80', 'obj:evolution', 'sg', 'изменять/изменить', 'генетический состав популяция:gen_sg', 0, NULL, 'world:genetics/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:genetics_dna_replication80', 'ev:genetics_chromosome_copies30', 1, 'world:genetics/80'),
  ('ev:genetics_rna_transcription80', 'ev:genetics_protein_translation80', 2, 'world:genetics/80'),
  ('ev:genetics_gene_expresses30', 'ev:genetics_rna_transcription80', 3, 'world:genetics/80'),
  ('ev:genetics_protein_translation80', 'ev:genetics_phenotype_expression80', 4, 'world:genetics/80'),
  ('ev:genetics_meiosis_reduces_set80', 'ev:genetics_gametes_form80', 5, 'world:genetics/80'),
  ('ev:genetics_crossing_over_recombines80', 'ev:genetics_alleles_combine80', 6, 'world:genetics/80'),
  ('ev:genetics_gametes_form80', 'ev:genetics_alleles_combine80', 7, 'world:genetics/80'),
  ('ev:genetics_alleles_combine80', 'ev:genetics_genotype_inherited80', 8, 'world:genetics/80'),
  ('ev:genetics_genotype_inherited80', 'ev:genetics_phenotype_expression80', 9, 'world:genetics/80'),
  ('ev:genetics_population_variation80', 'ev:genetics_selection_changes_frequency80', 10, 'world:genetics/80'),
  ('ev:genetics_selection_changes_frequency80', 'ev:genetics_evolution_occurs80', 11, 'world:genetics/80'),
  ('ev:new_trait_appears80', 'ev:genetics_population_variation80', 12, 'world:genetics/80');
