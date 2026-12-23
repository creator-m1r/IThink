-- Генетика, раунд 13, задача 5: числа и связи для проверки ученика.
-- Новых понятий нет: используются понятия предыдущих задач и общей биологии.
-- Метка строк — source = 'world:genetics/150'.
-- Источники: OpenStax Biology 2e; National Human Genome Research Institute, «Human Genome»;
-- Alberts et al., Molecular Biology of the Cell, 7th ed.; Campbell Biology, 12th ed.

DELETE FROM rita_relation WHERE source = 'world:genetics/150';
DELETE FROM rita_measure WHERE source = 'world:genetics/150';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/150';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:genetics', 'has_part', 'obj:gene', NULL, 19, 'kb', 'world:genetics/150', 'kb'),
  ('obj:genetics', 'has_part', 'obj:dna', NULL, 20, 'kb', 'world:genetics/150', 'kb'),
  ('obj:genetics', 'has_part', 'obj:chromosome', NULL, 21, 'kb', 'world:genetics/150', 'kb'),
  ('obj:genetics', 'has_part', 'obj:genome', NULL, 22, 'kb', 'world:genetics/150', 'kb'),
  ('obj:genetics', 'has_part', 'obj:genotype', NULL, 23, 'kb', 'world:genetics/150', 'kb'),
  ('obj:genetics', 'has_part', 'obj:phenotype', NULL, 24, 'kb', 'world:genetics/150', 'kb'),
  ('obj:dna', 'has_part', 'obj:nucleotide', NULL, 8, 'kb', 'world:genetics/150', 'kb'),
  ('obj:chromosome', 'has_part', 'obj:gene', NULL, 9, 'kb', 'world:genetics/150', 'kb'),
  ('obj:genome', 'has_part', 'obj:chromosome', NULL, 10, 'kb', 'world:genetics/150', 'kb'),
  ('obj:genome_sequencing', 'used_for', 'act:learn', NULL, 15, 'kb', 'world:genetics/150', 'kb'),
  ('obj:polymerase_chain_reaction', 'used_for', 'act:learn', NULL, 16, 'kb', 'world:genetics/150', 'kb'),
  ('obj:genome_annotation', 'used_for', 'act:learn', NULL, 17, 'kb', 'world:genetics/150', 'kb'),
  ('obj:genetic_code', 'used_for', 'act:reason', NULL, 18, 'kb', 'world:genetics/150', 'kb'),
  ('obj:genetic_marker', 'used_for', 'act:learn', NULL, 19, 'kb', 'world:genetics/150', 'kb'),
  ('obj:meiosis', 'used_for', 'act:learn', NULL, 20, 'kb', 'world:genetics/150', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:genetics', 'world:genetics/150'),
  ('dom:science.biology.genetics', 'obj:gene', 'world:genetics/150'),
  ('dom:science.biology.genetics', 'obj:dna', 'world:genetics/150'),
  ('dom:science.biology.genetics', 'obj:chromosome', 'world:genetics/150'),
  ('dom:science.biology.genetics', 'obj:genome', 'world:genetics/150'),
  ('dom:science.biology.genetics', 'obj:genotype', 'world:genetics/150'),
  ('dom:science.biology.genetics', 'obj:phenotype', 'world:genetics/150'),
  ('dom:science.biology.genetics', 'obj:genome_sequencing', 'world:genetics/150'),
  ('dom:science.biology.genetics', 'obj:polymerase_chain_reaction', 'world:genetics/150'),
  ('dom:science.biology.genetics', 'obj:genome_annotation', 'world:genetics/150'),
  ('dom:science.biology.genetics', 'obj:genetic_code', 'world:genetics/150'),
  ('dom:science.biology.genetics', 'obj:genetic_marker', 'world:genetics/150'),
  ('dom:science.biology.genetics', 'obj:meiosis', 'world:genetics/150');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:chromosome', 'human_diploid_count_150', 'число хромосом в диплоидной клетке человека', 46, 1, 'шт.', 'обычная соматическая клетка человека с ядром', 'kb', 'world:genetics/150 — OpenStax Biology 2e, раздел «Cell Reproduction»'),
  ('obj:chromosome', 'human_haploid_count_150', 'число хромосом в гаплоидной клетке человека', 23, 1, 'шт.', 'половой клеточный набор человека', 'kb', 'world:genetics/150 — OpenStax Biology 2e, раздел «Cell Reproduction»'),
  ('obj:chromosome', 'human_chromosome_pair_count_150', 'число пар хромосом у человека', 23, 1, 'пар', 'диплоидный набор хромосом человека', 'kb', 'world:genetics/150 — OpenStax Biology 2e, раздел «The Chromosomal Basis of Inheritance»'),
  ('obj:genome', 'human_haploid_base_pairs_150', 'число пар оснований в гаплоидном геноме человека', 3200000000, 1, 'пар осн.', 'приблизительное значение для одного гаплоидного набора', 'kb', 'world:genetics/150 — National Human Genome Research Institute, «Human Genome»'),
  ('obj:genome', 'human_haploid_chromosomes_150', 'число хромосом в гаплоидном геноме человека', 23, 1, 'шт.', 'один набор хромосом человека', 'kb', 'world:genetics/150 — National Human Genome Research Institute, «Human Genome»'),
  ('obj:dna', 'human_cell_length_150', 'длина ДНК в клетке человека', 2, 1, 'м', 'примерная суммарная длина расправленной ДНК диплоидной ядерной клетки', 'kb', 'world:genetics/150 — National Human Genome Research Institute, «Human Genome»'),
  ('obj:gene', 'human_protein_coding_count_150', 'число белок-кодирующих генов человека', 20000, 1, 'шт.', 'приблизительная оценка; число зависит от определения гена', 'kb', 'world:genetics/150 — National Human Genome Research Institute, «Human Genome»'),
  ('obj:cell', 'typical_diameter_150', 'типичный диаметр эукариотической клетки', 10, 1, 'мкм', 'ориентировочное значение; клетки разных типов различаются по размеру', 'kb', 'world:genetics/150 — Alberts et al., Molecular Biology of the Cell, 7th ed., «The Universal Features of Cells»'),
  ('obj:nucleus', 'typical_diameter_150', 'типичный диаметр клеточного ядра', 5, 1, 'мкм', 'ориентировочное значение для ядра эукариотической клетки', 'kb', 'world:genetics/150 — Alberts et al., Molecular Biology of the Cell, 7th ed., «The Nucleus»'),
  ('obj:protein', 'typical_amino_acid_count_150', 'типичное число аминокислот в белке', 300, 1, 'остаток', 'ориентировочное значение; белки различаются по длине', 'kb', 'world:genetics/150 — Alberts et al., Molecular Biology of the Cell, 7th ed., «Protein Structure»'),
  ('obj:codon', 'nucleotide_count_150', 'число нуклеотидов в кодоне', 3, 1, 'шт.', 'кодон матричной РНК состоит из трёх нуклеотидов', 'kb', 'world:genetics/150 — Campbell Biology, 12th ed., раздел «The Genetic Code»'),
  ('obj:genetic_code', 'codon_count_150', 'число кодонов генетического кода', 64, 1, 'шт.', 'включает кодоны аминокислот и стоп-сигналы', 'kb', 'world:genetics/150 — Campbell Biology, 12th ed., раздел «The Genetic Code»'),
  ('obj:meiosis', 'daughter_cell_count_150', 'число дочерних клеток после мейоза', 4, 1, 'шт.', 'результат одного завершённого деления исходной клетки', 'kb', 'world:genetics/150 — OpenStax Biology 2e, раздел «Meiosis»'),
  ('obj:dna', 'base_type_count_150', 'число типов азотистых оснований в ДНК', 4, 1, 'шт.', 'аденин, тимин, гуанин и цитозин', 'kb', 'world:genetics/150 — Campbell Biology, 12th ed., раздел «The Structure of DNA»');
