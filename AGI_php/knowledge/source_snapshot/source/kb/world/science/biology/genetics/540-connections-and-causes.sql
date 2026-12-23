-- Генетика, задача lw-genetics-34: связи и причины наследования, регуляции и эволюции.
-- Метка строк — source = 'world:genetics/540'.

DELETE FROM rita_relation WHERE source = 'world:genetics/540';
DELETE FROM rita_essence WHERE source = 'world:genetics/540';
DELETE FROM rita_event WHERE source = 'world:genetics/540';
DELETE FROM rita_causal WHERE source = 'world:genetics/540';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/540';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:gene_family', 'has_part', 'obj:ortholog', NULL, 1, 'kb', 'world:genetics/540', 'kb'),
  ('obj:gene_family', 'has_part', 'obj:paralog', NULL, 2, 'kb', 'world:genetics/540', 'kb'),
  ('obj:five_prime_utr', 'part_of', 'obj:messenger_rna', NULL, 3, 'kb', 'world:genetics/540', 'kb'),
  ('obj:three_prime_utr', 'part_of', 'obj:messenger_rna', NULL, 4, 'kb', 'world:genetics/540', 'kb'),
  ('obj:riboswitch', 'part_of', 'obj:rna', NULL, 5, 'kb', 'world:genetics/540', 'kb'),
  ('obj:insulator', 'part_of', 'obj:chromosome', NULL, 6, 'kb', 'world:genetics/540', 'kb'),
  ('obj:nucleosome', 'made_of', 'obj:dna', NULL, 7, 'kb', 'world:genetics/540', 'kb'),
  ('obj:nucleosome', 'made_of', 'obj:protein', NULL, 8, 'kb', 'world:genetics/540', 'kb'),
  ('obj:telomerase', 'made_of', 'obj:rna', NULL, 9, 'kb', 'world:genetics/540', 'kb'),
  ('obj:telomerase', 'made_of', 'obj:protein', NULL, 10, 'kb', 'world:genetics/540', 'kb'),
  ('obj:chromosome_territory', 'part_of', 'obj:nucleus', NULL, 11, 'kb', 'world:genetics/540', 'kb'),
  ('obj:gene_regulation', 'has_part', 'obj:regulatory_element', NULL, 12, 'kb', 'world:genetics/540', 'kb'),
  ('obj:gene_regulation', 'has_part', 'obj:transcription_factor', NULL, 13, 'kb', 'world:genetics/540', 'kb'),
  ('obj:gene_regulation', 'has_part', 'obj:micro_rna', NULL, 14, 'kb', 'world:genetics/540', 'kb'),
  ('obj:replication', 'has_part', 'obj:helicase', NULL, 15, 'kb', 'world:genetics/540', 'kb'),
  ('obj:replication', 'has_part', 'obj:exonuclease', NULL, 16, 'kb', 'world:genetics/540', 'kb'),
  ('obj:ortholog', 'used_for', 'act:compare', NULL, 17, 'kb', 'world:genetics/540', 'kb'),
  ('obj:paralog', 'used_for', 'act:compare', NULL, 18, 'kb', 'world:genetics/540', 'kb'),
  ('obj:karyotyping', 'used_for', 'act:measure', NULL, 19, 'kb', 'world:genetics/540', 'kb'),
  ('obj:single_cell_sequencing', 'used_for', 'act:compare', NULL, 20, 'kb', 'world:genetics/540', 'kb'),
  ('obj:helicase', 'can', 'act:learn', NULL, 21, 'kb', 'world:genetics/540', 'kb'),
  ('obj:exonuclease', 'can', 'act:repair', NULL, 22, 'kb', 'world:genetics/540', 'kb'),
  ('obj:telomerase', 'can', 'act:learn', NULL, 23, 'kb', 'world:genetics/540', 'kb'),
  ('obj:genome_sequencing', 'used_for', 'act:learn', NULL, 24, 'kb', 'world:genetics/540', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:genetics_duplication_forms_family540', 'obj:gene', 'sg', 'удваиваться/удвоиться', 'в геном:prep_sg', 0, NULL, 'world:genetics/540'),
  ('ev:genetics_family_diverges540', 'obj:gene_family', 'sg', 'разделяться/разделиться', 'на ген:acc_pl', 0, NULL, 'world:genetics/540'),
  ('ev:genetics_utr_regulates_translation540', 'obj:five_prime_utr', 'sg', 'регулировать/отрегулировать', 'начало трансляция:gen_sg', 0, NULL, 'world:genetics/540'),
  ('ev:genetics_riboswitch_changes_structure540', 'obj:riboswitch', 'sg', 'изменять/изменить', 'структура:acc_sg', 0, NULL, 'world:genetics/540'),
  ('ev:genetics_nucleosome_reduces_access540', 'obj:nucleosome', 'sg', 'снижать/снизить', 'доступность участок:gen_sg', 0, NULL, 'world:genetics/540'),
  ('ev:genetics_helicase_separates_strands540', 'obj:helicase', 'sg', 'разделять/разделить', 'цепь:acc_pl', 0, NULL, 'world:genetics/540'),
  ('ev:genetics_exonuclease_removes_error540', 'obj:exonuclease', 'sg', 'удалять/удалить', 'ошибочный нуклеотид:acc_sg', 0, NULL, 'world:genetics/540'),
  ('ev:genetics_telomerase_extends_end540', 'obj:telomerase', 'sg', 'удлинять/удлинить', 'конец хромосома:acc_sg', 0, NULL, 'world:genetics/540'),
  ('ev:genetics_insulator_blocks_regulator540', 'obj:insulator', 'sg', 'ограничивать/ограничить', 'действие регулятор:acc_sg', 0, NULL, 'world:genetics/540'),
  ('ev:genetics_karyotyping_reveals_change540', 'obj:karyotyping', 'sg', 'выявлять/выявить', 'изменение хромосома:acc_pl', 0, NULL, 'world:genetics/540'),
  ('ev:genetics_single_cell_reveals_difference540', 'obj:single_cell_sequencing', 'sg', 'выявлять/выявить', 'различие клетка:acc_pl', 0, NULL, 'world:genetics/540'),
  ('ev:genetics_sequencing_compares_genomes540', 'obj:genome_sequencing', 'sg', 'сравнивать/сравнить', 'геном:acc_pl', 0, NULL, 'world:genetics/540');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:genetics_duplication_forms_family540', 'ev:genetics_family_diverges540', 1, 'world:genetics/540'),
  ('ev:genetics_family_diverges540', 'ev:genetics_sequencing_compares_genomes540', 2, 'world:genetics/540'),
  ('ev:genetics_utr_regulates_translation540', 'ev:genetics_protein_translation80', 3, 'world:genetics/540'),
  ('ev:genetics_riboswitch_changes_structure540', 'ev:genetics_regulation_changes_activity130', 4, 'world:genetics/540'),
  ('ev:genetics_nucleosome_reduces_access540', 'ev:genetics_gene_expresses30', 5, 'world:genetics/540'),
  ('ev:genetics_helicase_separates_strands540', 'ev:genetics_dna_replication80', 6, 'world:genetics/540'),
  ('ev:genetics_exonuclease_removes_error540', 'ev:genetics_repair_removes_damage300', 7, 'world:genetics/540'),
  ('ev:genetics_telomerase_extends_end540', 'ev:genetics_dna_replication80', 8, 'world:genetics/540'),
  ('ev:genetics_insulator_blocks_regulator540', 'ev:genetics_regulation_changes_activity130', 9, 'world:genetics/540'),
  ('ev:genetics_karyotyping_reveals_change540', 'ev:genetics_diagnosis_finds_variant130', 10, 'world:genetics/540'),
  ('ev:genetics_single_cell_reveals_difference540', 'ev:genetics_population_variation80', 11, 'world:genetics/540'),
  ('ev:genetics_sequencing_compares_genomes540', 'ev:genetics_diagnosis_finds_variant130', 12, 'world:genetics/540');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:gene_family', 'world:genetics/540'),
  ('dom:science.biology.genetics', 'obj:ortholog', 'world:genetics/540'),
  ('dom:science.biology.genetics', 'obj:paralog', 'world:genetics/540'),
  ('dom:science.biology.genetics', 'obj:five_prime_utr', 'world:genetics/540'),
  ('dom:science.biology.genetics', 'obj:riboswitch', 'world:genetics/540'),
  ('dom:science.biology.genetics', 'obj:insulator', 'world:genetics/540'),
  ('dom:science.biology.genetics', 'obj:nucleosome', 'world:genetics/540'),
  ('dom:science.biology.genetics', 'obj:telomerase', 'world:genetics/540'),
  ('dom:science.biology.genetics', 'obj:chromosome_territory', 'world:genetics/540'),
  ('dom:science.biology.genetics', 'obj:gene_regulation', 'world:genetics/540'),
  ('dom:science.biology.genetics', 'obj:regulatory_element', 'world:genetics/540'),
  ('dom:science.biology.genetics', 'obj:transcription_factor', 'world:genetics/540'),
  ('dom:science.biology.genetics', 'obj:micro_rna', 'world:genetics/540'),
  ('dom:science.biology.genetics', 'obj:replication', 'world:genetics/540'),
  ('dom:science.biology.genetics', 'obj:helicase', 'world:genetics/540'),
  ('dom:science.biology.genetics', 'obj:exonuclease', 'world:genetics/540'),
  ('dom:science.biology.genetics', 'obj:karyotyping', 'world:genetics/540'),
  ('dom:science.biology.genetics', 'obj:single_cell_sequencing', 'world:genetics/540'),
  ('dom:science.biology.genetics', 'obj:genome_sequencing', 'world:genetics/540');
