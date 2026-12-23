-- Генетика, задача lw-genetics-27: значения и связи для регуляции и методов.
-- Метка строк — source = 'world:genetics/470'.

DELETE FROM rita_relation WHERE source = 'world:genetics/470';
DELETE FROM rita_essence WHERE source = 'world:genetics/470';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:promoter', 'part_of', 'obj:gene', NULL, 1, 'kb', 'world:genetics/470', 'kb'),
  ('obj:messenger_rna', 'made_of', 'obj:nucleotide', NULL, 2, 'kb', 'world:genetics/470', 'kb'),
  ('obj:transfer_rna', 'made_of', 'obj:nucleotide', NULL, 3, 'kb', 'world:genetics/470', 'kb'),
  ('obj:ribosomal_rna', 'made_of', 'obj:nucleotide', NULL, 4, 'kb', 'world:genetics/470', 'kb'),
  ('obj:polymerase', 'can', 'act:learn', NULL, 5, 'kb', 'world:genetics/470', 'kb'),
  ('obj:restriction_enzyme', 'used_for', 'act:learn', NULL, 6, 'kb', 'world:genetics/470', 'kb'),
  ('obj:genetic_engineering', 'can', 'act:design', NULL, 7, 'kb', 'world:genetics/470', 'kb'),
  ('obj:epigenetics', 'used_for', 'act:learn', NULL, 8, 'kb', 'world:genetics/470', 'kb'),
  ('obj:genetic_marker', 'used_for', 'act:compare', NULL, 9, 'kb', 'world:genetics/470', 'kb'),
  ('obj:haploid_cell', 'disjoint', 'obj:diploid_cell', NULL, 10, 'kb', 'world:genetics/470', 'kb'),
  ('obj:diploid_cell', 'has_part', 'obj:chromosome', NULL, 11, 'kb', 'world:genetics/470', 'kb'),
  ('obj:haploid_cell', 'has_part', 'obj:chromosome', NULL, 12, 'kb', 'world:genetics/470', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:promoter', 2, 'fact', 'fact', '', 'Промотор определяет место начала транскрипции соседнего гена.', 'world:genetics/470'),
  ('obj:messenger_rna', 2, 'fact', 'fact', '', 'Матричная РНК переносит последовательность для сборки белка к рибосоме.', 'world:genetics/470'),
  ('obj:transfer_rna', 2, 'fact', 'fact', '', 'Транспортная РНК связывает аминокислоту и доставляет её к рибосоме.', 'world:genetics/470'),
  ('obj:ribosomal_rna', 2, 'fact', 'fact', '', 'Рибосомная РНК входит в состав рибосомы и участвует в сборке белка.', 'world:genetics/470'),
  ('obj:polymerase', 2, 'fact', 'fact', '', 'Полимераза присоединяет нуклеотиды к растущей цепи по матрице.', 'world:genetics/470'),
  ('obj:restriction_enzyme', 2, 'fact', 'fact', '', 'Рестрикционный фермент узнаёт определённую последовательность ДНК и разрезает её.', 'world:genetics/470'),
  ('obj:recombinant_dna', 2, 'fact', 'fact', '', 'Рекомбинантная ДНК содержит соединённые участки, происходящие из разных источников.', 'world:genetics/470'),
  ('obj:genetic_engineering', 2, 'fact', 'fact', '', 'Генетическая инженерия позволяет целенаправленно изменять наследственный материал.', 'world:genetics/470'),
  ('obj:gene_editing', 2, 'fact', 'fact', '', 'Генетическое редактирование изменяет выбранную последовательность ДНК.', 'world:genetics/470'),
  ('obj:epigenetics', 2, 'fact', 'fact', '', 'Эпигенетика изучает наследуемые изменения активности генов без изменения последовательности ДНК.', 'world:genetics/470'),
  ('obj:epigenetic_mark', 2, 'fact', 'fact', '', 'Эпигенетическая метка может менять активность гена.', 'world:genetics/470'),
  ('obj:genetic_marker', 2, 'fact', 'fact', '', 'Генетический маркер помогает различать варианты генома.', 'world:genetics/470'),
  ('obj:genome_sequencing', 2, 'fact', 'fact', '', 'Геномное секвенирование определяет порядок нуклеотидов в исследуемой ДНК.', 'world:genetics/470'),
  ('obj:polymerase_chain_reaction', 2, 'fact', 'fact', '', 'Полимеразная цепная реакция многократно увеличивает количество выбранного участка ДНК.', 'world:genetics/470'),
  ('obj:genome_annotation', 2, 'fact', 'fact', '', 'Геномная аннотация отмечает участки генома и предполагаемые функции их продуктов.', 'world:genetics/470'),
  ('obj:haploid_cell', 2, 'fact', 'fact', '', 'Гаплоидная клетка содержит по одной копии каждой хромосомы набора.', 'world:genetics/470'),
  ('obj:diploid_cell', 2, 'fact', 'fact', '', 'Диплоидная клетка содержит две копии каждой хромосомы набора.', 'world:genetics/470');
