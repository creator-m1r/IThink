-- Генетика, задача lw-genetics-14: дополнительные структуры и методы.
-- Метка строк — source = 'world:genetics/340'.

DELETE FROM rita_concept WHERE source = 'world:genetics/340';
DELETE FROM rita_relation WHERE source = 'world:genetics/340';
DELETE FROM rita_essence WHERE source = 'world:genetics/340';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/340';
DELETE FROM rita_lemma_cand WHERE source = 'world:genetics/340';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:genetics/340';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:chromatid', 'object', 'хроматида', NULL, NULL, 'f', 'kb', 'world:genetics/340', 'kb', NULL),
  ('obj:homologous_chromosome', 'object', 'хромосома', 'гомологичный', NULL, 'f', 'kb', 'world:genetics/340', 'kb', NULL),
  ('obj:sister_chromatid', 'object', 'хроматида', 'сестринский', NULL, 'f', 'kb', 'world:genetics/340', 'kb', NULL),
  ('obj:anticodon', 'object', 'антикодон', NULL, NULL, 'm', 'kb', 'world:genetics/340', 'kb', NULL),
  ('obj:dna_ligase', 'object', 'лигаза', 'ДНК', NULL, 'f', 'kb', 'world:genetics/340', 'kb', NULL),
  ('obj:restriction_fragment', 'object', 'фрагмент', 'рестрикционный', NULL, 'm', 'kb', 'world:genetics/340', 'kb', NULL),
  ('obj:gel_electrophoresis', 'object', 'электрофорез', 'гелевый', NULL, 'm', 'kb', 'world:genetics/340', 'kb', NULL),
  ('obj:dna_microarray', 'object', 'микроматрица', 'ДНК', NULL, 'f', 'kb', 'world:genetics/340', 'kb', NULL),
  ('obj:crispr_cas_system', 'object', 'система', 'КРИСПР-Кас', NULL, 'f', 'kb', 'world:genetics/340', 'kb', NULL),
  ('obj:genetic_knockout', 'object', 'инактивация', 'генетический', NULL, 'f', 'kb', 'world:genetics/340', 'kb', NULL),
  ('obj:genetic_knockin', 'object', 'вставка', 'генетический', NULL, 'f', 'kb', 'world:genetics/340', 'kb', NULL),
  ('obj:recombination_hotspot', 'object', 'участок', 'горячий рекомбинационный', NULL, 'm', 'kb', 'world:genetics/340', 'kb', NULL),
  ('obj:structural_variant', 'object', 'вариант', 'структурный', NULL, 'm', 'kb', 'world:genetics/340', 'kb', NULL),
  ('obj:genetic_barcode', 'object', 'штрихкод', 'генетический', NULL, 'm', 'kb', 'world:genetics/340', 'kb', NULL),
  ('obj:pedigree_analysis', 'object', 'анализ', 'родословный', NULL, 'm', 'kb', 'world:genetics/340', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:chromatid', 'is_a', 'obj:chromosome', NULL, 1, 'kb', 'world:genetics/340', 'kb'),
  ('obj:homologous_chromosome', 'is_a', 'obj:chromosome', NULL, 1, 'kb', 'world:genetics/340', 'kb'),
  ('obj:sister_chromatid', 'is_a', 'obj:chromatid', NULL, 1, 'kb', 'world:genetics/340', 'kb'),
  ('obj:anticodon', 'is_a', 'obj:nucleotide', NULL, 1, 'kb', 'world:genetics/340', 'kb'),
  ('obj:dna_ligase', 'is_a', 'obj:enzyme', NULL, 1, 'kb', 'world:genetics/340', 'kb'),
  ('obj:restriction_fragment', 'is_a', 'obj:dna', NULL, 1, 'kb', 'world:genetics/340', 'kb'),
  ('obj:gel_electrophoresis', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/340', 'kb'),
  ('obj:dna_microarray', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/340', 'kb'),
  ('obj:crispr_cas_system', 'is_a', 'obj:gene_editing', NULL, 1, 'kb', 'world:genetics/340', 'kb'),
  ('obj:genetic_knockout', 'is_a', 'obj:genetic_variant', NULL, 1, 'kb', 'world:genetics/340', 'kb'),
  ('obj:genetic_knockin', 'is_a', 'obj:genetic_variant', NULL, 1, 'kb', 'world:genetics/340', 'kb'),
  ('obj:recombination_hotspot', 'is_a', 'obj:dna', NULL, 1, 'kb', 'world:genetics/340', 'kb'),
  ('obj:structural_variant', 'is_a', 'obj:genetic_variant', NULL, 1, 'kb', 'world:genetics/340', 'kb'),
  ('obj:genetic_barcode', 'is_a', 'obj:genetic_marker', NULL, 1, 'kb', 'world:genetics/340', 'kb'),
  ('obj:gene_conversion', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/340', 'kb'),
  ('obj:pedigree_analysis', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/340', 'kb'),
  ('obj:chromosome', 'has_part', 'obj:chromatid', 2, 2, 'kb', 'world:genetics/340', 'kb'),
  ('obj:sister_chromatid', 'part_of', 'obj:chromosome', NULL, 2, 'kb', 'world:genetics/340', 'kb'),
  ('obj:restriction_fragment', 'made_of', 'obj:dna', NULL, 2, 'kb', 'world:genetics/340', 'kb'),
  ('obj:dna_ligase', 'can', 'act:learn', NULL, 2, 'kb', 'world:genetics/340', 'kb'),
  ('obj:gel_electrophoresis', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:genetics/340', 'kb'),
  ('obj:dna_microarray', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:genetics/340', 'kb'),
  ('obj:crispr_cas_system', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:genetics/340', 'kb'),
  ('obj:pedigree_analysis', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:genetics/340', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:chromatid', 1, 'essential', 'is_a', 'obj:chromosome', 'хроматида — одна из продольных копий удвоенной хромосомы', 'world:genetics/340'),
  ('obj:homologous_chromosome', 1, 'essential', 'is_a', 'obj:chromosome', 'гомологичная хромосома — хромосома, сходная с другой хромосомой пары по расположению генов', 'world:genetics/340'),
  ('obj:sister_chromatid', 1, 'essential', 'is_a', 'obj:chromatid', 'сестринская хроматида — одна из двух почти идентичных копий хромосомы после удвоения ДНК', 'world:genetics/340'),
  ('obj:anticodon', 1, 'essential', 'is_a', 'obj:nucleotide_sequence', 'антикодон — последовательность из трёх нуклеотидов транспортной РНК, комплементарная кодону', 'world:genetics/340'),
  ('obj:dna_ligase', 1, 'essential', 'is_a', 'obj:enzyme', 'ДНК-лигаза — фермент, соединяющий фрагменты цепи ДНК', 'world:genetics/340'),
  ('obj:restriction_fragment', 1, 'essential', 'is_a', 'obj:dna', 'рестрикционный фрагмент — участок ДНК, образовавшийся после разрезания рестрикционным ферментом', 'world:genetics/340'),
  ('obj:gel_electrophoresis', 1, 'essential', 'is_a', 'obj:process', 'гелевый электрофорез — метод разделения заряженных молекул в электрическом поле через гель', 'world:genetics/340'),
  ('obj:dna_microarray', 1, 'essential', 'is_a', 'obj:instrument', 'ДНК-микроматрица — набор закреплённых зондов для одновременного исследования множества последовательностей', 'world:genetics/340'),
  ('obj:crispr_cas_system', 1, 'essential', 'is_a', 'obj:gene_editing', 'система КРИСПР-Кас — система адресного изменения последовательности нуклеиновой кислоты с помощью направляющей РНК и белка Кас', 'world:genetics/340'),
  ('obj:genetic_knockout', 1, 'essential', 'is_a', 'obj:genetic_variant', 'генетическая инактивация — целенаправленное выключение функции выбранного гена', 'world:genetics/340'),
  ('obj:genetic_knockin', 1, 'essential', 'is_a', 'obj:genetic_variant', 'генетическая вставка — целенаправленное добавление последовательности в выбранное место генома', 'world:genetics/340'),
  ('obj:recombination_hotspot', 1, 'essential', 'is_a', 'obj:dna', 'горячий рекомбинационный участок — участок генома с повышенной частотой рекомбинации', 'world:genetics/340'),
  ('obj:structural_variant', 1, 'essential', 'is_a', 'obj:genetic_variant', 'структурный вариант — генетический вариант, изменяющий крупную структуру участка генома', 'world:genetics/340'),
  ('obj:genetic_barcode', 1, 'essential', 'is_a', 'obj:genetic_marker', 'генетический штрихкод — короткая последовательность ДНК, используемая для различения биологических образцов или организмов', 'world:genetics/340'),
  ('obj:pedigree_analysis', 1, 'essential', 'is_a', 'obj:process', 'родословный анализ — метод изучения наследования признака по семейной родословной', 'world:genetics/340');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:chromatid', 2, 'fact', 'fact', '', 'После удвоения ДНК хромосома содержит две сестринские хроматиды.', 'world:genetics/340'),
  ('obj:homologous_chromosome', 2, 'fact', 'fact', '', 'Гомологичные хромосомы образуют пару в диплоидной клетке.', 'world:genetics/340'),
  ('obj:anticodon', 2, 'fact', 'fact', '', 'Антикодон узнаёт комплементарный кодон матричной РНК при трансляции.', 'world:genetics/340'),
  ('obj:dna_ligase', 2, 'fact', 'fact', '', 'ДНК-лигаза соединяет фрагменты ДНК ковалентной связью.', 'world:genetics/340'),
  ('obj:gel_electrophoresis', 2, 'fact', 'fact', '', 'В гелевом электрофорезе более короткие фрагменты ДНК обычно перемещаются дальше.', 'world:genetics/340'),
  ('obj:dna_microarray', 2, 'fact', 'fact', '', 'ДНК-микроматрица использует гибридизацию комплементарных последовательностей.', 'world:genetics/340'),
  ('obj:crispr_cas_system', 2, 'fact', 'fact', '', 'Система КРИСПР-Кас распознаёт мишень по комплементарности направляющей РНК.', 'world:genetics/340'),
  ('obj:structural_variant', 2, 'fact', 'fact', '', 'Структурные варианты включают крупные вставки, делеции, инверсии и перестройки.', 'world:genetics/340'),
  ('obj:genetic_barcode', 2, 'fact', 'fact', '', 'Генетический штрихкод сравнивают с эталонными последовательностями для идентификации образца.', 'world:genetics/340'),
  ('obj:pedigree_analysis', 2, 'fact', 'fact', '', 'Родословный анализ помогает оценивать тип наследования признака.', 'world:genetics/340');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:chromatid', 'world:genetics/340'),
  ('dom:science.biology.genetics', 'obj:homologous_chromosome', 'world:genetics/340'),
  ('dom:science.biology.genetics', 'obj:sister_chromatid', 'world:genetics/340'),
  ('dom:science.biology.genetics', 'obj:anticodon', 'world:genetics/340'),
  ('dom:science.biology.genetics', 'obj:dna_ligase', 'world:genetics/340'),
  ('dom:science.biology.genetics', 'obj:restriction_fragment', 'world:genetics/340'),
  ('dom:science.biology.genetics', 'obj:gel_electrophoresis', 'world:genetics/340'),
  ('dom:science.biology.genetics', 'obj:dna_microarray', 'world:genetics/340'),
  ('dom:science.biology.genetics', 'obj:crispr_cas_system', 'world:genetics/340'),
  ('dom:science.biology.genetics', 'obj:genetic_knockout', 'world:genetics/340'),
  ('dom:science.biology.genetics', 'obj:genetic_knockin', 'world:genetics/340'),
  ('dom:science.biology.genetics', 'obj:recombination_hotspot', 'world:genetics/340'),
  ('dom:science.biology.genetics', 'obj:structural_variant', 'world:genetics/340'),
  ('dom:science.biology.genetics', 'obj:genetic_barcode', 'world:genetics/340'),
  ('dom:science.biology.genetics', 'obj:pedigree_analysis', 'world:genetics/340');

REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('хроматида', 'NOUN', 'noun_f', 'f', 0, 'confirmed', 'world:genetics/340', 'kb'),
  ('антикодон', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:genetics/340', 'kb'),
  ('микроматрица', 'NOUN', 'noun_f', 'f', 0, 'confirmed', 'world:genetics/340', 'kb'),
  ('штрихкод', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:genetics/340', 'kb'),
  ('гелевый', 'ADJ', 'adj_full', NULL, NULL, 'confirmed', 'world:genetics/340', 'kb');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('гелевый', 'gen_sg_m', 'гелевого', 'world:genetics/340'),
  ('гелевый', 'nom_pl_m', 'гелевые', 'world:genetics/340'),
  ('гелевый', 'prep_sg_m', 'гелевом', 'world:genetics/340');
