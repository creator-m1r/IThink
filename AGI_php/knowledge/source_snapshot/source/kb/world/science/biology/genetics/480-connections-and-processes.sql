-- Генетика, задача lw-genetics-28: связи и причины процессов.
-- Метка строк — source = 'world:genetics/480'.

DELETE FROM rita_relation WHERE source = 'world:genetics/480';
DELETE FROM rita_essence WHERE source = 'world:genetics/480';
DELETE FROM rita_event WHERE source = 'world:genetics/480';
DELETE FROM rita_causal WHERE source = 'world:genetics/480';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/480';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:genetic_recombination', 'is_a', 'obj:genetic_variation', NULL, 1, 'kb', 'world:genetics/480', 'kb'),
  ('obj:crossing_over', 'part_of', 'obj:genetic_recombination', NULL, 1, 'kb', 'world:genetics/480', 'kb'),
  ('obj:homologous_recombination', 'is_a', 'obj:genetic_recombination', NULL, 1, 'kb', 'world:genetics/480', 'kb'),
  ('obj:genetic_recombination', 'part_of', 'obj:genetic_variation', NULL, 2, 'kb', 'world:genetics/480', 'kb'),
  ('obj:meiosis', 'has_part', 'obj:crossing_over', NULL, 1, 'kb', 'world:genetics/480', 'kb'),
  ('obj:meiosis', 'part_of', 'obj:cell_division', NULL, 2, 'kb', 'world:genetics/480', 'kb'),
  ('obj:mutation', 'is_a', 'obj:biological_phenomenon', NULL, 1, 'kb', 'world:genetics/480', 'kb'),
  ('obj:mutation', 'is_a', 'obj:genetic_variation', NULL, 2, 'kb', 'world:genetics/480', 'kb'),
  ('obj:somatic_mutation', 'is_a', 'obj:mutation', NULL, 1, 'kb', 'world:genetics/480', 'kb'),
  ('obj:germline_mutation', 'is_a', 'obj:mutation', NULL, 1, 'kb', 'world:genetics/480', 'kb'),
  ('obj:germline_mutation', 'part_of', 'obj:heredity', NULL, 2, 'kb', 'world:genetics/480', 'kb'),
  ('obj:dna_repair', 'used_for', 'act:repair', NULL, 1, 'kb', 'world:genetics/480', 'kb'),
  ('obj:dna_repair', 'is_a', 'obj:process', NULL, 2, 'kb', 'world:genetics/480', 'kb'),
  ('obj:replication', 'has_part', 'obj:dna_polymerase', NULL, 1, 'kb', 'world:genetics/480', 'kb'),
  ('obj:replication', 'is_a', 'obj:process', NULL, 2, 'kb', 'world:genetics/480', 'kb'),
  ('obj:transcription', 'is_a', 'obj:process', NULL, 2, 'kb', 'world:genetics/480', 'kb'),
  ('obj:transcription', 'has_part', 'obj:messenger_rna', NULL, 1, 'kb', 'world:genetics/480', 'kb'),
  ('obj:translation', 'has_part', 'obj:transfer_rna', NULL, 1, 'kb', 'world:genetics/480', 'kb'),
  ('obj:translation', 'is_a', 'obj:process', NULL, 2, 'kb', 'world:genetics/480', 'kb'),
  ('obj:gene_expression', 'has_part', 'obj:transcription', NULL, 1, 'kb', 'world:genetics/480', 'kb'),
  ('obj:gene_expression', 'has_part', 'obj:translation', NULL, 2, 'kb', 'world:genetics/480', 'kb'),
  ('obj:selection', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/480', 'kb'),
  ('obj:selection', 'part_of', 'obj:genetic_variation', NULL, 3, 'kb', 'world:genetics/480', 'kb'),
  ('obj:gene_flow', 'part_of', 'obj:genetic_variation', NULL, 1, 'kb', 'world:genetics/480', 'kb'),
  ('obj:genetic_drift', 'part_of', 'obj:genetic_variation', NULL, 2, 'kb', 'world:genetics/480', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:mutation', 1, 'essential', 'is_a', 'obj:biological_phenomenon', 'мутация — устойчивое изменение последовательности генетического материала', 'world:genetics/480'),
  ('obj:meiosis', 3, 'fact', 'fact', '', 'Мейоз образует клетки с уменьшенным набором хромосом.', 'world:genetics/480'),
  ('obj:crossing_over', 3, 'fact', 'fact', '', 'Кроссинговер обменивает участки между гомологичными хромосомами.', 'world:genetics/480'),
  ('obj:dna_repair', 3, 'fact', 'fact', '', 'Репарация ДНК устраняет или исправляет повреждения генетического материала.', 'world:genetics/480'),
  ('obj:gene_flow', 3, 'fact', 'fact', '', 'Поток генов переносит варианты между популяциями.', 'world:genetics/480'),
  ('obj:genetic_drift', 3, 'fact', 'fact', '', 'Генетический дрейф случайно изменяет частоты вариантов, особенно в малых популяциях.', 'world:genetics/480');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:genetics_mutation_appears480', 'obj:mutation', 'sg', 'возникать/возникнуть', 'в генетический материал:prep_sg', 0, NULL, 'world:genetics/480'),
  ('ev:genetics_repair_corrects480', 'obj:dna_repair', 'sg', 'исправлять/исправить', 'повреждение:acc_sg', 0, NULL, 'world:genetics/480'),
  ('ev:genetics_replication_copies480', 'obj:replication', 'sg', 'копировать/скопировать', 'копия:acc_sg', 0, NULL, 'world:genetics/480'),
  ('ev:genetics_transcription_makes480', 'obj:transcription', 'sg', 'образовывать/образовать', 'цепь:acc_sg', 0, NULL, 'world:genetics/480'),
  ('ev:genetics_translation_makes480', 'obj:translation', 'sg', 'собирать/собрать', 'белок:acc_sg', 0, NULL, 'world:genetics/480'),
  ('ev:genetics_expression_produces480', 'obj:gene_expression', 'sg', 'образовывать/образовать', 'функциональный продукт:acc_sg', 0, NULL, 'world:genetics/480'),
  ('ev:genetics_crossing_over_exchanges480', 'obj:crossing_over', 'sg', 'обменивать/обменить', 'участок хромосома:acc_pl', 0, NULL, 'world:genetics/480'),
  ('ev:genetics_meiosis_forms480', 'obj:meiosis', 'sg', 'образовывать/образовать', 'гаплоидный клетка:acc_pl', 0, NULL, 'world:genetics/480'),
  ('ev:genetics_selection_changes480', 'obj:selection', 'sg', 'изменять/изменить', 'частота аллель:acc_sg', 0, NULL, 'world:genetics/480'),
  ('ev:genetics_gene_flow_moves480', 'obj:gene_flow', 'sg', 'переносить/перенести', 'аллель между популяция:acc_pl', 0, NULL, 'world:genetics/480');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:genetics_mutation_appears480', 'ev:genetics_repair_corrects480', 1, 'world:genetics/480'),
  ('ev:genetics_repair_corrects480', 'ev:genetics_replication_copies480', 2, 'world:genetics/480'),
  ('ev:genetics_replication_copies480', 'ev:genetics_transcription_makes480', 3, 'world:genetics/480'),
  ('ev:genetics_transcription_makes480', 'ev:genetics_translation_makes480', 4, 'world:genetics/480'),
  ('ev:genetics_translation_makes480', 'ev:genetics_expression_produces480', 5, 'world:genetics/480'),
  ('ev:genetics_meiosis_forms480', 'ev:genetics_crossing_over_exchanges480', 6, 'world:genetics/480'),
  ('ev:genetics_crossing_over_exchanges480', 'ev:genetics_selection_changes480', 7, 'world:genetics/480'),
  ('ev:genetics_gene_flow_moves480', 'ev:genetics_selection_changes480', 8, 'world:genetics/480'),
  ('ev:genetics_selection_changes480', 'ev:genetics_expression_produces480', 9, 'world:genetics/480'),
  ('ev:genetics_mutation_appears480', 'ev:genetics_expression_produces480', 10, 'world:genetics/480');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:genetic_recombination', 'world:genetics/480'),
  ('dom:science.biology.genetics', 'obj:crossing_over', 'world:genetics/480'),
  ('dom:science.biology.genetics', 'obj:homologous_recombination', 'world:genetics/480'),
  ('dom:science.biology.genetics', 'obj:meiosis', 'world:genetics/480'),
  ('dom:science.biology.genetics', 'obj:mutation', 'world:genetics/480'),
  ('dom:science.biology.genetics', 'obj:dna_repair', 'world:genetics/480'),
  ('dom:science.biology.genetics', 'obj:replication', 'world:genetics/480'),
  ('dom:science.biology.genetics', 'obj:transcription', 'world:genetics/480'),
  ('dom:science.biology.genetics', 'obj:translation', 'world:genetics/480'),
  ('dom:science.biology.genetics', 'obj:gene_expression', 'world:genetics/480'),
  ('dom:science.biology.genetics', 'obj:selection', 'world:genetics/480'),
  ('dom:science.biology.genetics', 'obj:gene_flow', 'world:genetics/480'),
  ('dom:science.biology.genetics', 'obj:genetic_drift', 'world:genetics/480');
