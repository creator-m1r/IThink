-- Генетика, раунд 20, задача 3: связи и причины регуляции и передачи наследственной информации.
-- Новых понятий нет: используются понятия предыдущих задач и общей биологии.
-- Источники: Campbell Biology, 12th ed., разделы «Regulation of Gene Expression» и
-- «The Molecular Basis of Inheritance»; OpenStax Biology 2e, разделы «Gene Regulation»
-- и «Biotechnology»; Alberts et al., Molecular Biology of the Cell, 7th ed.
-- Метка строк — source = 'world:genetics/180'.

DELETE FROM rita_relation WHERE source = 'world:genetics/180';
DELETE FROM rita_event WHERE source = 'world:genetics/180';
DELETE FROM rita_causal WHERE source = 'world:genetics/180';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/180';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:genetics', 'has_part', 'obj:transcription', NULL, 18, 'kb', 'world:genetics/180', 'kb'),
  ('obj:genetics', 'has_part', 'obj:translation', NULL, 19, 'kb', 'world:genetics/180', 'kb'),
  ('obj:genetics', 'has_part', 'obj:gene_regulation', NULL, 20, 'kb', 'world:genetics/180', 'kb'),
  ('obj:gene_regulation', 'has_part', 'obj:enhancer', NULL, 1, 'kb', 'world:genetics/180', 'kb'),
  ('obj:gene_regulation', 'has_part', 'obj:silencer', NULL, 2, 'kb', 'world:genetics/180', 'kb'),
  ('obj:gene_regulation', 'has_part', 'obj:transcription_factor', NULL, 3, 'kb', 'world:genetics/180', 'kb'),
  ('obj:transcription', 'has_part', 'obj:promoter', NULL, 1, 'kb', 'world:genetics/180', 'kb'),
  ('obj:transcription', 'has_part', 'obj:rna_polymerase', NULL, 2, 'kb', 'world:genetics/180', 'kb'),
  ('obj:transcription', 'has_part', 'obj:messenger_rna', NULL, 3, 'kb', 'world:genetics/180', 'kb'),
  ('obj:translation', 'has_part', 'obj:messenger_rna', NULL, 1, 'kb', 'world:genetics/180', 'kb'),
  ('obj:translation', 'has_part', 'obj:transfer_rna', NULL, 2, 'kb', 'world:genetics/180', 'kb'),
  ('obj:translation', 'has_part', 'obj:protein', NULL, 3, 'kb', 'world:genetics/180', 'kb'),
  ('obj:replication', 'has_part', 'obj:replication_origin', NULL, 2, 'kb', 'world:genetics/180', 'kb'),
  ('obj:replication', 'has_part', 'obj:replication_fork', NULL, 3, 'kb', 'world:genetics/180', 'kb'),
  ('obj:replication', 'has_part', 'obj:dna_polymerase', NULL, 4, 'kb', 'world:genetics/180', 'kb'),
  ('obj:guide_rna', 'part_of', 'obj:gene_editing', NULL, 1, 'kb', 'world:genetics/180', 'kb'),
  ('obj:micro_rna', 'part_of', 'obj:gene_regulation', NULL, 4, 'kb', 'world:genetics/180', 'kb'),
  ('obj:small_interfering_rna', 'part_of', 'obj:gene_regulation', NULL, 5, 'kb', 'world:genetics/180', 'kb'),
  ('obj:gene_cassette', 'part_of', 'obj:recombinant_dna', NULL, 2, 'kb', 'world:genetics/180', 'kb'),
  ('obj:expression_vector', 'has_part', 'obj:gene_cassette', NULL, 1, 'kb', 'world:genetics/180', 'kb'),
  ('obj:transgenic_organism', 'has_part', 'obj:gene', NULL, 1, 'kb', 'world:genetics/180', 'kb'),
  ('obj:gene_drive', 'has_quality', 'obj:genetic_fitness', NULL, 1, 'kb', 'world:genetics/180', 'kb'),
  ('obj:gene_editing', 'used_for', 'act:design', NULL, 3, 'kb', 'world:genetics/180', 'kb'),
  ('obj:genome_sequencing', 'used_for', 'act:learn', NULL, 5, 'kb', 'world:genetics/180', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:genetics_enhancer_increases_activity180', 'obj:enhancer', 'sg', 'повышать/повысить', 'активность ген:acc_sg', 0, NULL, 'world:genetics/180'),
  ('ev:genetics_silencer_reduces_activity180', 'obj:silencer', 'sg', 'снижать/снизить', 'активность ген:acc_sg', 0, NULL, 'world:genetics/180'),
  ('ev:genetics_factor_binds_dna180', 'obj:transcription_factor', 'sg', 'связываться/связаться', 'с участок:ins_sg', 0, NULL, 'world:genetics/180'),
  ('ev:genetics_origin_starts_replication180', 'obj:replication_origin', 'sg', 'начинать/начать', 'репликация:acc_sg', 0, NULL, 'world:genetics/180'),
  ('ev:genetics_polymerase_copies_dna180', 'obj:dna_polymerase', 'sg', 'синтезировать/синтезировать', 'новый цепь:acc_sg', 0, NULL, 'world:genetics/180'),
  ('ev:genetics_rna_polymerase_makes_rna180', 'obj:rna_polymerase', 'sg', 'синтезировать/синтезировать', 'цепь:acc_sg', 0, NULL, 'world:genetics/180'),
  ('ev:genetics_micro_rna_reduces_protein180', 'obj:micro_rna', 'sg', 'снижать/снизить', 'образование белок:gen_sg', 0, NULL, 'world:genetics/180'),
  ('ev:genetics_guide_rna_directs_editing180', 'obj:guide_rna', 'sg', 'направлять/направить', 'генетическое редактирование:acc_sg', 0, NULL, 'world:genetics/180'),
  ('ev:genetics_vector_delivers_gene180', 'obj:expression_vector', 'sg', 'доставлять/доставить', 'ген в клетка:acc_sg', 0, NULL, 'world:genetics/180'),
  ('ev:genetics_transgenic_inherits_sequence180', 'obj:transgenic_organism', 'sg', 'передавать/передать', 'последовательность потомок:dat_pl', 0, NULL, 'world:genetics/180'),
  ('ev:genetics_drive_spreads_variant180', 'obj:gene_drive', 'sg', 'повышать/повысить', 'передача генетический вариант:acc_sg', 0, NULL, 'world:genetics/180'),
  ('ev:genetics_sequencing_reveals_variant180', 'obj:genome_sequencing', 'sg', 'выявлять/выявить', 'генетический вариант:acc_sg', 0, NULL, 'world:genetics/180');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:genetics_enhancer_increases_activity180', 'ev:genetics_gene_expresses30', 1, 'world:genetics/180'),
  ('ev:genetics_silencer_reduces_activity180', 'ev:genetics_regulation_changes_activity130', 2, 'world:genetics/180'),
  ('ev:genetics_factor_binds_dna180', 'ev:genetics_enhancer_increases_activity180', 3, 'world:genetics/180'),
  ('ev:genetics_origin_starts_replication180', 'ev:genetics_dna_replication80', 4, 'world:genetics/180'),
  ('ev:genetics_polymerase_copies_dna180', 'ev:genetics_dna_replication80', 5, 'world:genetics/180'),
  ('ev:genetics_rna_polymerase_makes_rna180', 'ev:genetics_rna_transcription80', 6, 'world:genetics/180'),
  ('ev:genetics_rna_transcription80', 'ev:genetics_protein_translation80', 7, 'world:genetics/180'),
  ('ev:genetics_micro_rna_reduces_protein180', 'ev:genetics_phenotype_expression80', 8, 'world:genetics/180'),
  ('ev:genetics_guide_rna_directs_editing180', 'ev:genetics_mutation_occurs30', 9, 'world:genetics/180'),
  ('ev:genetics_vector_delivers_gene180', 'ev:genetics_gene_expresses30', 10, 'world:genetics/180'),
  ('ev:genetics_transgenic_inherits_sequence180', 'ev:genetics_genotype_inherited80', 11, 'world:genetics/180'),
  ('ev:genetics_drive_spreads_variant180', 'ev:genetics_population_variation80', 12, 'world:genetics/180'),
  ('ev:genetics_sequencing_reveals_variant180', 'ev:genetics_diagnosis_finds_variant130', 13, 'world:genetics/180');
