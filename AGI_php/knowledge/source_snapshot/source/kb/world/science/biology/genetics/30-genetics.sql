-- Генетика, задача 3: связи наследственного материала и события передачи и изменения признаков.
-- Метка строк — source = 'world:genetics/30'. Новых понятий нет: используются понятия задач 1–2 и биологии.
-- Источники: Campbell Biology, разделы «The Flow of Genetic Information» и «Inheritance»;
-- Большая российская энциклопедия, статьи «Генетика», «Наследственность», «Мутация» и «Селекция».

DELETE FROM rita_relation WHERE source = 'world:genetics/30';
DELETE FROM rita_event WHERE source = 'world:genetics/30';
DELETE FROM rita_causal WHERE source = 'world:genetics/30';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/30';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:genetics', 'has_part', 'obj:gene', NULL, 1, 'kb', 'world:genetics/30', 'kb'),
  ('obj:genetics', 'has_part', 'obj:dna', NULL, 2, 'kb', 'world:genetics/30', 'kb'),
  ('obj:genetics', 'has_part', 'obj:chromosome', NULL, 3, 'kb', 'world:genetics/30', 'kb'),
  ('obj:genetics', 'has_part', 'obj:heredity', NULL, 4, 'kb', 'world:genetics/30', 'kb'),
  ('obj:genetics', 'has_part', 'obj:mutation', NULL, 5, 'kb', 'world:genetics/30', 'kb'),
  ('obj:genetics', 'has_part', 'obj:genotype', NULL, 6, 'kb', 'world:genetics/30', 'kb'),
  ('obj:genetics', 'has_part', 'obj:phenotype', NULL, 7, 'kb', 'world:genetics/30', 'kb'),
  ('obj:genetics', 'has_part', 'obj:selection', NULL, 8, 'kb', 'world:genetics/30', 'kb'),
  ('obj:gene', 'part_of', 'obj:dna', NULL, 2, 'kb', 'world:genetics/30', 'kb'),
  ('obj:gene', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:genetics/30', 'kb'),
  ('obj:chromosome', 'has_part', 'obj:gene', NULL, 1, 'kb', 'world:genetics/30', 'kb'),
  ('obj:genome', 'has_part', 'obj:chromosome', NULL, 3, 'kb', 'world:genetics/30', 'kb'),
  ('obj:genotype', 'has_part', 'obj:gene', NULL, 1, 'kb', 'world:genetics/30', 'kb'),
  ('obj:phenotype', 'has_part', 'obj:trait', NULL, 1, 'kb', 'world:genetics/30', 'kb'),
  ('obj:mutation', 'is_a', 'obj:variability', NULL, 2, 'kb', 'world:genetics/30', 'kb'),
  ('obj:heredity', 'is_a', 'prop:property', NULL, 2, 'kb', 'world:genetics/30', 'kb'),
  ('obj:genome', 'is_a', 'obj:matter', NULL, 2, 'kb', 'world:genetics/30', 'kb'),
  ('obj:protein', 'is_a', 'obj:matter', NULL, 2, 'kb', 'world:genetics/30', 'kb'),
  ('obj:cell', 'has_part', 'obj:nucleus', NULL, 8, 'kb', 'world:genetics/30', 'kb'),
  ('obj:nucleus', 'has_part', 'obj:dna', NULL, 2, 'kb', 'world:genetics/30', 'kb'),
  ('obj:selection', 'used_for', 'act:choose', NULL, 2, 'kb', 'world:genetics/30', 'kb'),
  ('obj:selection', 'used_for', 'act:design', NULL, 3, 'kb', 'world:genetics/30', 'kb'),
  ('obj:dominant_trait', 'is_a', 'obj:trait', NULL, 3, 'kb', 'world:genetics/30', 'kb'),
  ('obj:recessive_trait', 'is_a', 'obj:trait', NULL, 3, 'kb', 'world:genetics/30', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:genetics', 'world:genetics/30'),
  ('dom:science.biology.genetics', 'obj:gene', 'world:genetics/30'),
  ('dom:science.biology.genetics', 'obj:dna', 'world:genetics/30'),
  ('dom:science.biology.genetics', 'obj:chromosome', 'world:genetics/30'),
  ('dom:science.biology.genetics', 'obj:heredity', 'world:genetics/30'),
  ('dom:science.biology.genetics', 'obj:mutation', 'world:genetics/30'),
  ('dom:science.biology.genetics', 'obj:genotype', 'world:genetics/30'),
  ('dom:science.biology.genetics', 'obj:phenotype', 'world:genetics/30'),
  ('dom:science.biology.genetics', 'obj:selection', 'world:genetics/30');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:genetics_mother_passes_genes30', 'obj:mother', 'sg', 'передавать/передать', 'ген:acc_pl ребёнок:dat_sg', 0, NULL, 'world:genetics/30'),
  ('ev:genetics_father_passes_genes30', 'obj:father', 'sg', 'передавать/передать', 'ген:acc_pl ребёнок:dat_sg', 0, NULL, 'world:genetics/30'),
  ('ev:genetics_child_inherits_genes30', 'obj:child', 'sg', 'получать/получить', 'ген:acc_pl от родитель:gen_pl', 0, NULL, 'world:genetics/30'),
  ('ev:genetics_dna_copies30', 'obj:dna', 'sg', 'копироваться', '', 0, NULL, 'world:genetics/30'),
  ('ev:genetics_chromosome_copies30', 'obj:chromosome', 'sg', 'удваиваться/удвоиться', '', 0, NULL, 'world:genetics/30'),
  ('ev:genetics_gene_expresses30', 'obj:gene', 'sg', 'проявляться/проявиться', 'в клетка:prep_sg', 0, NULL, 'world:genetics/30'),
  ('ev:genetics_protein_forms30', 'obj:protein', 'sg', 'образовываться/образоваться', '', 0, NULL, 'world:genetics/30'),
  ('ev:genetics_genotype_forms30', 'obj:genotype', 'sg', 'формироваться/сформироваться', 'у ребёнок:gen_sg', 0, NULL, 'world:genetics/30'),
  ('ev:genetics_phenotype_forms30', 'obj:phenotype', 'sg', 'формироваться/сформироваться', 'под влиянием среда:gen_sg', 0, NULL, 'world:genetics/30'),
  ('ev:genetics_mutation_occurs30', 'obj:mutation', 'sg', 'возникать/возникнуть', 'в ген:prep_sg', 0, NULL, 'world:genetics/30'),
  ('ev:genetics_trait_changes30', 'obj:trait', 'sg', 'изменяться/измениться', '', 0, NULL, 'world:genetics/30'),
  ('ev:genetics_dominant_appears30', 'obj:dominant_trait', 'sg', 'проявляться/проявиться', 'у организм:gen_sg', 0, NULL, 'world:genetics/30'),
  ('ev:genetics_recessive_appears30', 'obj:recessive_trait', 'sg', 'проявляться/проявиться', 'при отсутствие аллель:gen_sg', 0, NULL, 'world:genetics/30'),
  ('ev:genetics_selection_selects30', 'obj:selection', 'sg', 'отбирать/отобрать', 'организм:acc_pl с нужный:ins_pl признак:ins_sg', 0, NULL, 'world:genetics/30'),
  ('ev:genetics_selected_trait_inherited30', 'obj:trait', 'sg', 'передаваться/передаться', 'потомок:dat_pl', 0, NULL, 'world:genetics/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:genetics_mother_passes_genes30', 'ev:genetics_child_inherits_genes30', 1, 'world:genetics/30'),
  ('ev:genetics_father_passes_genes30', 'ev:genetics_child_inherits_genes30', 2, 'world:genetics/30'),
  ('ev:genetics_child_inherits_genes30', 'ev:genetics_genotype_forms30', 3, 'world:genetics/30'),
  ('ev:genetics_dna_copies30', 'ev:genetics_chromosome_copies30', 4, 'world:genetics/30'),
  ('ev:genetics_gene_expresses30', 'ev:genetics_protein_forms30', 5, 'world:genetics/30'),
  ('ev:genetics_genotype_forms30', 'ev:genetics_phenotype_forms30', 6, 'world:genetics/30'),
  ('ev:genetics_mutation_occurs30', 'ev:mutation_changes_material80', 7, 'world:genetics/30'),
  ('ev:mutation_changes_material80', 'ev:genetics_trait_changes30', 8, 'world:genetics/30'),
  ('ev:genetics_trait_changes30', 'ev:new_trait_appears80', 9, 'world:genetics/30'),
  ('ev:genetics_dominant_appears30', 'ev:genetics_phenotype_forms30', 10, 'world:genetics/30'),
  ('ev:genetics_recessive_appears30', 'ev:genetics_phenotype_forms30', 11, 'world:genetics/30'),
  ('ev:genetics_selection_selects30', 'ev:genetics_selected_trait_inherited30', 12, 'world:genetics/30'),
  ('ev:genetics_selected_trait_inherited30', 'ev:evolution_changes_population80', 13, 'world:genetics/30');
