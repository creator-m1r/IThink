-- Биология: события клетки и наследственности, связанные причинами.
-- Метка строк — source = 'world:biology/80'.
-- Источники: Campbell Biology, разделы «The Cell», «The Cell Cycle» и «The Flow of Genetic Information»;
-- Encyclopaedia Britannica, статьи «Mitochondrion», «Chloroplast», «Mutation» и «Natural selection».

DELETE FROM rita_relation WHERE source = 'world:biology/80';
DELETE FROM rita_domain_member WHERE source = 'world:biology/80';
DELETE FROM rita_event WHERE source = 'world:biology/80';
DELETE FROM rita_causal WHERE source = 'world:biology/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:chromosome', 'part_of', 'obj:cell', NULL, 1, 'kb', 'world:biology/80', 'kb'),
  ('obj:cell_division', 'used_for', 'act:live', NULL, 1, 'kb', 'world:biology/80', 'kb'),
  ('obj:mitochondrion', 'part_of', 'obj:cell', NULL, 1, 'kb', 'world:biology/80', 'kb'),
  ('obj:chloroplast', 'part_of', 'obj:cell', NULL, 1, 'kb', 'world:biology/80', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology', 'obj:chromosome', 'world:biology/80'),
  ('dom:science.biology', 'obj:ribosome', 'world:biology/80'),
  ('dom:science.biology', 'obj:mitochondrion', 'world:biology/80'),
  ('dom:science.biology', 'obj:cell_membrane', 'world:biology/80'),
  ('dom:science.biology', 'obj:chloroplast', 'world:biology/80'),
  ('dom:science.biology', 'obj:cell_division', 'world:biology/80'),
  ('dom:science.biology', 'obj:mutation', 'world:biology/80'),
  ('dom:science.biology', 'obj:genotype', 'world:biology/80'),
  ('dom:science.biology', 'obj:phenotype', 'world:biology/80'),
  ('dom:science.biology', 'obj:natural_selection', 'world:biology/80'),
  ('dom:science.biology', 'obj:evolution', 'world:biology/80'),
  ('dom:science.biology', 'obj:selection', 'world:biology/80'),
  ('dom:science.biology', 'obj:cloning', 'world:biology/80'),
  ('dom:science.biology', 'obj:immune_cell', 'world:biology/80'),
  ('dom:science.biology', 'obj:virus', 'world:biology/80');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:cell_divides80', 'obj:cell', 'sg', 'делиться/разделиться', '', 0, NULL, 'world:biology/80'),
  ('ev:daughter_cells_form80', 'obj:cell', 'pl', 'образовываться/образоваться', 'из один клетка:gen_sg', 0, NULL, 'world:biology/80'),
  ('ev:mitochondrion_breaks_nutrients80', 'obj:mitochondrion', 'sg', 'расщеплять/расщепить', 'питательный вещество:acc_pl', 0, NULL, 'world:biology/80'),
  ('ev:cell_gets_energy80', 'obj:cell', 'sg', 'получать/получить', 'энергия:acc_sg', 0, NULL, 'world:biology/80'),
  ('ev:ribosome_builds_protein80', 'obj:ribosome', 'sg', 'собирать/собрать', '', 0, NULL, 'world:biology/80'),
  ('ev:membrane_controls_exchange80', 'obj:cell_membrane', 'sg', 'регулировать/отрегулировать', 'обмен вещество:gen_sg', 0, NULL, 'world:biology/80'),
  ('ev:chloroplast_uses_light80', 'obj:chloroplast', 'sg', 'использовать/использовать', 'свет:acc_sg', 0, NULL, 'world:biology/80'),
  ('ev:photosynthesis_makes_nutrients80', 'obj:photosynthesis', 'sg', 'образовывать/образовать', 'питательный вещество:acc_pl', 0, NULL, 'world:biology/80'),
  ('ev:mutation_changes_material80', 'obj:mutation', 'sg', 'изменять/изменить', 'генетический материал:acc_sg', 0, NULL, 'world:biology/80'),
  ('ev:new_trait_appears80', 'obj:mutation', 'sg', 'вызывать/вызвать', 'новый признак:acc_sg', 0, NULL, 'world:biology/80'),
  ('ev:natural_selection_favors_trait80', 'obj:natural_selection', 'sg', 'сохранять/сохранить', 'признак:acc_sg', 0, NULL, 'world:biology/80'),
  ('ev:evolution_changes_population80', 'obj:evolution', 'sg', 'изменять/изменить', 'наследственный признак:acc_pl популяция:gen_pl', 0, NULL, 'world:biology/80'),
  ('ev:dominant_trait_appears80', 'obj:dominant_trait', 'sg', 'проявляться/проявиться', 'у гетерозигота:gen_sg', 0, NULL, 'world:biology/80'),
  ('ev:recessive_trait_hidden80', 'obj:recessive_trait', 'sg', 'проявляться/проявиться', 'не у гетерозигота:gen_sg', 0, NULL, 'world:biology/80'),
  ('ev:selection_keeps_organisms80', 'obj:selection', 'sg', 'отбирать/отобрать', 'организм:acc_pl', 0, NULL, 'world:biology/80'),
  ('ev:clone_copies_object80', 'obj:cloning', 'sg', 'создавать/создать', 'генетически одинаковый копия:acc_sg', 0, NULL, 'world:biology/80'),
  ('ev:virus_replicates80', 'obj:virus', 'sg', 'размножаться', 'в клетка:prep_sg', 0, NULL, 'world:biology/80'),
  ('ev:immune_cell_recognizes80', 'obj:immune_cell', 'sg', 'распознавать/распознать', 'чужеродный агент:acc_sg', 0, NULL, 'world:biology/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:chromosome_copies70', 'ev:cell_divides80', 1, 'world:biology/80'),
  ('ev:cell_divides80', 'ev:daughter_cells_form80', 2, 'world:biology/80'),
  ('ev:mitochondrion_breaks_nutrients80', 'ev:cell_gets_energy80', 3, 'world:biology/80'),
  ('ev:cell_gets_energy80', 'ev:body_energy', 4, 'world:biology/80'),
  ('ev:gene_expression70', 'ev:ribosome_builds_protein80', 5, 'world:biology/80'),
  ('ev:membrane_controls_exchange80', 'ev:cell_gets_energy80', 6, 'world:biology/80'),
  ('ev:chloroplast_uses_light80', 'ev:photosynthesis_makes_nutrients80', 7, 'world:biology/80'),
  ('ev:photosynthesis_makes_nutrients80', 'ev:plants_grow', 8, 'world:biology/80'),
  ('ev:mutation_changes_material80', 'ev:new_trait_appears80', 9, 'world:biology/80'),
  ('ev:new_trait_appears80', 'ev:natural_selection_favors_trait80', 10, 'world:biology/80'),
  ('ev:natural_selection_favors_trait80', 'ev:evolution_changes_population80', 11, 'world:biology/80'),
  ('ev:genotype_inherited70', 'ev:dominant_trait_appears80', 12, 'world:biology/80'),
  ('ev:genotype_inherited70', 'ev:recessive_trait_hidden80', 13, 'world:biology/80'),
  ('ev:selection_keeps_organisms80', 'ev:phenotype_forms70', 14, 'world:biology/80'),
  ('ev:cell_divides80', 'ev:clone_copies_object80', 15, 'world:biology/80'),
  ('ev:virus_enters', 'ev:virus_replicates80', 16, 'world:biology/80'),
  ('ev:virus_replicates80', 'ev:immune_cell_recognizes80', 17, 'world:biology/80');
