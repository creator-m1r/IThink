-- Генетика, задача 2 раунда 11: понятия молекулярной организации и методы генетики.
-- Метка строк — source = 'world:genetics/70'. Событий, истории и числовых параметров в задаче нет.
-- Источники: Campbell Biology, 12th ed., разделы «The Flow of Genetic Information» и «Biotechnology»;
-- OpenStax Biology 2e, разделы «Gene Regulation» и «Biotechnology»; Большая российская энциклопедия,
-- статьи «Генная инженерия», «Полимеразная цепная реакция», «Эпигенетика» и «Геном». 

DELETE FROM rita_concept WHERE source = 'world:genetics/70';
DELETE FROM rita_relation WHERE source = 'world:genetics/70';
DELETE FROM rita_essence WHERE source = 'world:genetics/70';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/70';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:plasmid', 'object', 'плазмида', '', '', 'f', 'kb', 'world:genetics/70', 'kb', NULL),
  ('obj:promoter', 'object', 'участок', 'регуляторный', '', 'm', 'kb', 'world:genetics/70', 'kb', NULL),
  ('obj:messenger_rna', 'object', 'молекула', 'матричный', 'РНК', 'f', 'kb', 'world:genetics/70', 'kb', NULL),
  ('obj:transfer_rna', 'object', 'молекула', 'транспортный', 'РНК', 'f', 'kb', 'world:genetics/70', 'kb', NULL),
  ('obj:ribosomal_rna', 'object', 'молекула', 'рибосомный', 'РНК', 'f', 'kb', 'world:genetics/70', 'kb', NULL),
  ('obj:polymerase', 'object', 'полимераза', '', '', 'f', 'kb', 'world:genetics/70', 'kb', NULL),
  ('obj:restriction_enzyme', 'object', 'фермент', 'рестрикционный', '', 'm', 'kb', 'world:genetics/70', 'kb', NULL),
  ('obj:recombinant_dna', 'object', 'молекула', 'рекомбинантный', 'ДНК', 'f', 'kb', 'world:genetics/70', 'kb', NULL),
  ('obj:genetic_engineering', 'object', 'инженерия', 'генетический', '', 'f', 'kb', 'world:genetics/70', 'kb', NULL),
  ('obj:gene_editing', 'object', 'редактирование', 'генетический', '', 'n', 'kb', 'world:genetics/70', 'kb', NULL),
  ('obj:epigenetics', 'object', 'наука', 'эпигенетический', '', 'f', 'kb', 'world:genetics/70', 'kb', NULL),
  ('obj:epigenetic_mark', 'object', 'метка', 'эпигенетический', '', 'f', 'kb', 'world:genetics/70', 'kb', NULL),
  ('obj:genetic_marker', 'object', 'маркер', 'генетический', '', 'm', 'kb', 'world:genetics/70', 'kb', NULL),
  ('obj:genome_sequencing', 'object', 'секвенирование', 'геномный', '', 'n', 'kb', 'world:genetics/70', 'kb', NULL),
  ('obj:polymerase_chain_reaction', 'object', 'реакция', 'полимеразный цепной', '', 'f', 'kb', 'world:genetics/70', 'kb', NULL),
  ('obj:genome_annotation', 'object', 'аннотация', 'геномный', '', 'f', 'kb', 'world:genetics/70', 'kb', NULL),
  ('obj:haploid_cell', 'object', 'клетка', 'гаплоидный', '', 'f', 'kb', 'world:genetics/70', 'kb', NULL),
  ('obj:diploid_cell', 'object', 'клетка', 'диплоидный', '', 'f', 'kb', 'world:genetics/70', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:plasmid', 'is_a', 'obj:molecule', NULL, 1, 'kb', 'world:genetics/70', 'kb'),
  ('obj:promoter', 'is_a', 'obj:dna', NULL, 1, 'kb', 'world:genetics/70', 'kb'),
  ('obj:messenger_rna', 'is_a', 'obj:rna', NULL, 1, 'kb', 'world:genetics/70', 'kb'),
  ('obj:transfer_rna', 'is_a', 'obj:rna', NULL, 1, 'kb', 'world:genetics/70', 'kb'),
  ('obj:ribosomal_rna', 'is_a', 'obj:rna', NULL, 1, 'kb', 'world:genetics/70', 'kb'),
  ('obj:polymerase', 'is_a', 'obj:protein', NULL, 1, 'kb', 'world:genetics/70', 'kb'),
  ('obj:restriction_enzyme', 'is_a', 'obj:enzyme', NULL, 1, 'kb', 'world:genetics/70', 'kb'),
  ('obj:recombinant_dna', 'is_a', 'obj:dna', NULL, 1, 'kb', 'world:genetics/70', 'kb'),
  ('obj:genetic_engineering', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/70', 'kb'),
  ('obj:gene_editing', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/70', 'kb'),
  ('obj:epigenetics', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/70', 'kb'),
  ('obj:epigenetic_mark', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:genetics/70', 'kb'),
  ('obj:genetic_marker', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/70', 'kb'),
  ('obj:genome_sequencing', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/70', 'kb'),
  ('obj:polymerase_chain_reaction', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/70', 'kb'),
  ('obj:genome_annotation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/70', 'kb'),
  ('obj:haploid_cell', 'is_a', 'obj:cell', NULL, 1, 'kb', 'world:genetics/70', 'kb'),
  ('obj:diploid_cell', 'is_a', 'obj:cell', NULL, 1, 'kb', 'world:genetics/70', 'kb'),
  ('obj:gene', 'has_part', 'obj:promoter', NULL, 5, 'kb', 'world:genetics/70', 'kb'),
  ('obj:messenger_rna', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:genetics/70', 'kb'),
  ('obj:genetic_engineering', 'used_for', 'act:design', NULL, 1, 'kb', 'world:genetics/70', 'kb'),
  ('obj:gene_editing', 'used_for', 'act:design', NULL, 2, 'kb', 'world:genetics/70', 'kb'),
  ('obj:genome_sequencing', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:genetics/70', 'kb'),
  ('obj:polymerase_chain_reaction', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:genetics/70', 'kb'),
  ('obj:genome_annotation', 'used_for', 'act:learn', NULL, 4, 'kb', 'world:genetics/70', 'kb'),
  ('obj:recombinant_dna', 'has_part', 'obj:gene', NULL, 1, 'kb', 'world:genetics/70', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:plasmid', 1, 'essential', 'is_a', 'obj:molecule', 'плазмида — небольшая кольцевая молекула ДНК, способная отдельно копироваться в клетке', 'world:genetics/70'),
  ('obj:promoter', 1, 'essential', 'is_a', 'obj:dna', 'регуляторный участок — последовательность ДНК, с которой начинается считывание соседнего гена', 'world:genetics/70'),
  ('obj:messenger_rna', 1, 'essential', 'is_a', 'obj:rna', 'матричная РНК — молекула РНК, которая переносит отрезанную от ДНК информацию к рибосоме', 'world:genetics/70'),
  ('obj:transfer_rna', 1, 'essential', 'is_a', 'obj:rna', 'транспортная РНК — молекула РНК, доставляющая аминокислоту к рибосоме при сборке белка', 'world:genetics/70'),
  ('obj:ribosomal_rna', 1, 'essential', 'is_a', 'obj:rna', 'рибосомная РНК — молекула РНК, входящая в состав рибосомы и участвующая в сборке белка', 'world:genetics/70'),
  ('obj:polymerase', 1, 'essential', 'is_a', 'obj:protein', 'полимераза — белок, который строит цепь нуклеиновой кислоты по матрице', 'world:genetics/70'),
  ('obj:restriction_enzyme', 1, 'essential', 'is_a', 'obj:enzyme', 'рестрикционный фермент — фермент, разрезающий ДНК в определённых последовательностях', 'world:genetics/70'),
  ('obj:recombinant_dna', 1, 'essential', 'is_a', 'obj:dna', 'рекомбинантная ДНК — молекула ДНК, составленная из участков, происходящих из разных источников', 'world:genetics/70'),
  ('obj:genetic_engineering', 1, 'essential', 'is_a', 'obj:process', 'генетическая инженерия — получение и изменение наследственного материала с помощью лабораторных методов', 'world:genetics/70'),
  ('obj:gene_editing', 1, 'essential', 'is_a', 'obj:process', 'генетическое редактирование — направленное изменение выбранной последовательности ДНК', 'world:genetics/70'),
  ('obj:epigenetics', 1, 'essential', 'is_a', 'obj:notion', 'эпигенетика — область генетики о наследуемых изменениях активности генов без изменения последовательности ДНК', 'world:genetics/70'),
  ('obj:epigenetic_mark', 1, 'essential', 'is_a', 'prop:property', 'эпигенетическая метка — химическое изменение ДНК или связанных с ней белков, влияющее на активность гена', 'world:genetics/70'),
  ('obj:genetic_marker', 1, 'essential', 'is_a', 'obj:notion', 'генетический маркер — наследуемый признак или участок ДНК, по которому различают варианты генома', 'world:genetics/70'),
  ('obj:genome_sequencing', 1, 'essential', 'is_a', 'obj:process', 'геномное секвенирование — определение последовательности нуклеотидов в геноме или его части', 'world:genetics/70'),
  ('obj:polymerase_chain_reaction', 1, 'essential', 'is_a', 'obj:process', 'полимеразная цепная реакция — метод многократного копирования выбранного участка ДНК в пробирке', 'world:genetics/70'),
  ('obj:genome_annotation', 1, 'essential', 'is_a', 'obj:process', 'геномная аннотация — определение расположения и предполагаемой функции участков генома', 'world:genetics/70'),
  ('obj:haploid_cell', 1, 'essential', 'is_a', 'obj:cell', 'гаплоидная клетка — клетка с одним набором хромосом', 'world:genetics/70'),
  ('obj:diploid_cell', 1, 'essential', 'is_a', 'obj:cell', 'диплоидная клетка — клетка с двумя наборами хромосом, обычно по одному от каждого родителя', 'world:genetics/70');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:plasmid', 'world:genetics/70'),
  ('dom:science.biology.genetics', 'obj:promoter', 'world:genetics/70'),
  ('dom:science.biology.genetics', 'obj:messenger_rna', 'world:genetics/70'),
  ('dom:science.biology.genetics', 'obj:transfer_rna', 'world:genetics/70'),
  ('dom:science.biology.genetics', 'obj:ribosomal_rna', 'world:genetics/70'),
  ('dom:science.biology.genetics', 'obj:polymerase', 'world:genetics/70'),
  ('dom:science.biology.genetics', 'obj:restriction_enzyme', 'world:genetics/70'),
  ('dom:science.biology.genetics', 'obj:recombinant_dna', 'world:genetics/70'),
  ('dom:science.biology.genetics', 'obj:genetic_engineering', 'world:genetics/70'),
  ('dom:science.biology.genetics', 'obj:gene_editing', 'world:genetics/70'),
  ('dom:science.biology.genetics', 'obj:epigenetics', 'world:genetics/70'),
  ('dom:science.biology.genetics', 'obj:epigenetic_mark', 'world:genetics/70'),
  ('dom:science.biology.genetics', 'obj:genetic_marker', 'world:genetics/70'),
  ('dom:science.biology.genetics', 'obj:genome_sequencing', 'world:genetics/70'),
  ('dom:science.biology.genetics', 'obj:polymerase_chain_reaction', 'world:genetics/70'),
  ('dom:science.biology.genetics', 'obj:genome_annotation', 'world:genetics/70'),
  ('dom:science.biology.genetics', 'obj:haploid_cell', 'world:genetics/70'),
  ('dom:science.biology.genetics', 'obj:diploid_cell', 'world:genetics/70');
