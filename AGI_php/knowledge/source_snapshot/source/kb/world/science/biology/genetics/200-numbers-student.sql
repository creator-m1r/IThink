-- Генетика, раунд 20, задача 5: числа и связи для проверки ученика.
-- Новых понятий нет: используются понятия предыдущих задач и общей биологии.
-- Метка строк — source = 'world:genetics/200'.
-- Источники: Campbell Biology, 12th ed.; OpenStax Biology 2e;
-- Alberts et al., Molecular Biology of the Cell, 7th ed.; National Human Genome Research Institute.

DELETE FROM rita_relation WHERE source = 'world:genetics/200';
DELETE FROM rita_measure WHERE source = 'world:genetics/200';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/200';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:genetics', 'has_part', 'obj:genetic_code', NULL, 25, 'kb', 'world:genetics/200', 'kb'),
  ('obj:genetics', 'has_part', 'obj:meiosis', NULL, 26, 'kb', 'world:genetics/200', 'kb'),
  ('obj:genome', 'has_part', 'obj:genetic_variant', NULL, 27, 'kb', 'world:genetics/200', 'kb'),
  ('obj:genome', 'has_part', 'obj:genetic_marker', NULL, 28, 'kb', 'world:genetics/200', 'kb'),
  ('obj:chromosome', 'has_part', 'obj:telomere', NULL, 29, 'kb', 'world:genetics/200', 'kb'),
  ('obj:gene', 'has_part', 'obj:promoter', NULL, 30, 'kb', 'world:genetics/200', 'kb'),
  ('obj:genome_sequencing', 'used_for', 'act:learn', NULL, 31, 'kb', 'world:genetics/200', 'kb'),
  ('obj:genetic_testing', 'used_for', 'act:learn', NULL, 32, 'kb', 'world:genetics/200', 'kb'),
  ('obj:genetic_screening', 'used_for', 'act:learn', NULL, 33, 'kb', 'world:genetics/200', 'kb'),
  ('obj:gene_expression', 'used_for', 'act:reason', NULL, 34, 'kb', 'world:genetics/200', 'kb'),
  ('obj:gene_editing', 'used_for', 'act:design', NULL, 35, 'kb', 'world:genetics/200', 'kb'),
  ('obj:genetic_recombination', 'used_for', 'act:learn', NULL, 36, 'kb', 'world:genetics/200', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:genetic_code', 'world:genetics/200'),
  ('dom:science.biology.genetics', 'obj:meiosis', 'world:genetics/200'),
  ('dom:science.biology.genetics', 'obj:genetic_variant', 'world:genetics/200'),
  ('dom:science.biology.genetics', 'obj:genetic_marker', 'world:genetics/200'),
  ('dom:science.biology.genetics', 'obj:telomere', 'world:genetics/200'),
  ('dom:science.biology.genetics', 'obj:promoter', 'world:genetics/200'),
  ('dom:science.biology.genetics', 'obj:genome_sequencing', 'world:genetics/200'),
  ('dom:science.biology.genetics', 'obj:genetic_testing', 'world:genetics/200'),
  ('dom:science.biology.genetics', 'obj:genetic_screening', 'world:genetics/200'),
  ('dom:science.biology.genetics', 'obj:gene_expression', 'world:genetics/200'),
  ('dom:science.biology.genetics', 'obj:gene_editing', 'world:genetics/200'),
  ('dom:science.biology.genetics', 'obj:genetic_recombination', 'world:genetics/200');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:chromosome', 'human_autosome_pair_count_200', 'число пар аутосом у человека', 22, 1, 'пар', 'диплоидный набор хромосом человека без пары половых хромосом', 'kb', 'world:genetics/200 — OpenStax Biology 2e, раздел «The Chromosomal Basis of Inheritance»'),
  ('obj:genetic_code', 'amino_acid_count_200', 'число аминокислот в генетическом коде', 20, 1, 'шт.', 'стандартный генетический код кодирует двадцать основных аминокислот', 'kb', 'world:genetics/200 — Campbell Biology, 12th ed., раздел «The Genetic Code»'),
  ('obj:genetic_code', 'stop_codon_count_200', 'число стоп-кодонов генетического кода', 3, 1, 'шт.', 'стандартный генетический код имеет три стоп-кодона', 'kb', 'world:genetics/200 — Campbell Biology, 12th ed., раздел «The Genetic Code»'),
  ('obj:codon', 'sense_codon_count_200', 'число кодонов аминокислот', 61, 1, 'шт.', 'из шестидесяти четырёх кодонов три являются стоп-сигналами', 'kb', 'world:genetics/200 — OpenStax Biology 2e, раздел «The Genetic Code»'),
  ('obj:meiosis', 'division_round_count_200', 'число последовательных делений при мейозе', 2, 1, 'шт.', 'мейоз включает мейоз первое и мейоз второе после одной репликации ДНК', 'kb', 'world:genetics/200 — OpenStax Biology 2e, раздел «Meiosis»'),
  ('obj:cell_division', 'daughter_cell_count_200', 'число дочерних клеток после митотического деления', 2, 1, 'шт.', 'результат одного завершённого митотического деления исходной клетки', 'kb', 'world:genetics/200 — OpenStax Biology 2e, раздел «The Cell Cycle»'),
  ('obj:dna', 'base_pair_spacing_200', 'расстояние между соседними парами оснований ДНК', 34, 100, 'нм', 'приближённое расстояние вдоль оси двойной спирали', 'kb', 'world:genetics/200 — Alberts et al., Molecular Biology of the Cell, 7th ed., раздел «The Structure of DNA»'),
  ('obj:dna', 'base_pairs_per_turn_200', 'число пар оснований на виток двойной спирали ДНК', 21, 2, 'пар осн./виток', 'среднее значение для B-ДНК', 'kb', 'world:genetics/200 — Alberts et al., Molecular Biology of the Cell, 7th ed., раздел «The Structure of DNA»'),
  ('obj:genome', 'human_haploid_base_pairs_200', 'число пар оснований в гаплоидном геноме человека', 3200000000, 1, 'пар осн.', 'приблизительное значение для одного гаплоидного набора', 'kb', 'world:genetics/200 — National Human Genome Research Institute, «Human Genome»'),
  ('obj:genome', 'human_coding_fraction_200', 'доля генома человека, приходящаяся на белок-кодирующие последовательности', 3, 200, '%', 'приближённая оценка для генома человека', 'kb', 'world:genetics/200 — National Human Genome Research Institute, «Human Genome»'),
  ('obj:telomere', 'human_telomere_length_200', 'типичная длина теломеры человека', 10000, 1, 'пар осн.', 'приближённый диапазон длины теломер в соматических клетках человека', 'kb', 'world:genetics/200 — Alberts et al., Molecular Biology of the Cell, 7th ed., раздел «Telomeres»'),
  ('obj:genetic_variant', 'germline_mutation_rate_200', 'частота новых замен оснований в зародышевой линии человека', 12, 1000000000, 'на основание/поколение', 'приближённая оценка для новых однонуклеотидных замен', 'kb', 'world:genetics/200 — Campbell Biology, 12th ed., раздел «Mutations»');
