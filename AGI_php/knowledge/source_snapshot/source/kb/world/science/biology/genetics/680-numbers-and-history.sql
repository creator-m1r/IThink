-- Генетика, задача lw-genetics-48: полезные числа и этапы истории области.
-- Метка строк — source = 'world:genetics/680'.
-- Источники: NHGRI; Nature; Science; Human Pangenome Reference Consortium.

DELETE FROM rita_measure WHERE source = 'world:genetics/680';
DELETE FROM rita_history WHERE source = 'world:genetics/680 — NHGRI, Nature, Science и Human Pangenome Reference Consortium';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:genetic_code', 'codon_length_680', 'длина кодона', 3, 1, 'нуклеотида', 'Кодон состоит из трёх последовательных нуклеотидов.', 'kb', 'world:genetics/680 — OpenStax Biology 2e, раздел «The Genetic Code»'),
  ('obj:genetic_code', 'amino_acid_codon_count_680', 'число кодонов аминокислот', 61, 1, 'кодон', 'В стандартном генетическом коде шестьдесят один кодон задаёт аминокислоту.', 'kb', 'world:genetics/680 — OpenStax Biology 2e, раздел «RNA and Protein Synthesis»'),
  ('obj:genetic_code', 'stop_codon_count_680', 'число стоп-кодонов', 3, 1, 'кодона', 'В стандартном генетическом коде три кодона служат сигналами окончания трансляции.', 'kb', 'world:genetics/680 — OpenStax Biology 2e, раздел «RNA and Protein Synthesis»'),
  ('obj:dna', 'dna_strand_count_680', 'число цепей в обычной молекуле ДНК', 2, 1, 'цепь', 'Обычная молекула ДНК имеет две антипараллельные комплементарные цепи.', 'kb', 'world:genetics/680 — Alberts et al., Molecular Biology of the Cell, 7th ed., раздел «DNA Structure»'),
  ('obj:dna', 'dna_base_types_680', 'число типов оснований ДНК', 4, 1, 'типа', 'В ДНК встречаются четыре типа оснований: аденин, тимин, гуанин и цитозин.', 'kb', 'world:genetics/680 — NHGRI, «Talking Glossary: DNA»'),
  ('obj:rna', 'rna_base_types_680', 'число типов оснований РНК', 4, 1, 'типа', 'В обычной РНК встречаются аденин, урацил, гуанин и цитозин.', 'kb', 'world:genetics/680 — Alberts et al., Molecular Biology of the Cell, 7th ed., раздел «RNA»'),
  ('obj:genome', 'human_diploid_chromosome_count_680', 'число хромосом в диплоидной клетке человека', 46, 1, 'хромосомы', 'В большинстве диплоидных клеток человека сорок шесть хромосом.', 'kb', 'world:genetics/680 — NHGRI, «Chromosomes»'),
  ('obj:genome', 'human_chromosome_pair_count_680', 'число пар хромосом у человека', 23, 1, 'пара', 'В большинстве клеток человека хромосомы образуют двадцать три пары.', 'kb', 'world:genetics/680 — NHGRI, «Chromosomes»'),
  ('obj:meiosis', 'meiosis_division_count_680', 'число последовательных делений мейоза', 2, 1, 'деление', 'Мейоз включает два последовательных деления после одного удвоения ДНК.', 'kb', 'world:genetics/680 — OpenStax Biology 2e, раздел «Meiosis»'),
  ('obj:mitosis', 'mitosis_daughter_cell_count_680', 'число дочерних клеток после митоза', 2, 1, 'клетки', 'Одно завершённое деление митоза обычно образует две генетически сходные дочерние клетки.', 'kb', 'world:genetics/680 — OpenStax Biology 2e, раздел «The Cell Cycle»'),
  ('obj:gene', 'human_protein_coding_gene_count_680', 'примерное число белок-кодирующих генов человека', 20000, 1, 'генов', 'Геном человека содержит примерно двадцать тысяч белок-кодирующих генов.', 'kb', 'world:genetics/680 — NHGRI, «Human Genome»'),
  ('obj:dna', 'human_genome_base_pair_count_680', 'примерное число пар оснований в гаплоидном геноме человека', 3200000000, 1, 'пар оснований', 'Гаплоидный геном человека содержит примерно три целых две десятых миллиарда пар оснований.', 'kb', 'world:genetics/680 — NHGRI, «Human Genome»'),
  ('obj:chromosome', 'telomere_count_chromosome_680', 'число теломер на линейную хромосому', 2, 1, 'теломеры', 'На концах линейной хромосомы находятся две теломеры.', 'kb', 'world:genetics/680 — Alberts et al., Molecular Biology of the Cell, 7th ed., раздел «Chromosome Structure»'),
  ('obj:genetic_variant', 'human_genome_variant_count_680', 'примерное число вариантов в геноме человека', 5000000, 1, 'вариантов', 'В геноме одного человека по сравнению с эталоном могут обнаруживаться миллионы вариантов последовательности.', 'kb', 'world:genetics/680 — Human Pangenome Reference Consortium, «A draft human pangenome reference», Nature, 2023'),
  ('obj:replication', 'replication_semiconservative_strands_680', 'число старых цепей после полуконсервативной репликации', 1, 2, 'доли', 'В каждой дочерней молекуле после полуконсервативной репликации одна цепь старая, а одна новая.', 'kb', 'world:genetics/680 — Alberts et al., Molecular Biology of the Cell, 7th ed., раздел «DNA Replication»');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.biology.genetics', 63, 2026, 'в 2026 году', 'В 2026 году пангеномные ресурсы продолжили расширять представление о последовательностях и структурных вариантах человеческого генома.', 'obj:genome', 'world:genetics/680 — Human Pangenome Reference Consortium'),
  ('dom:science.biology.genetics', 64, 2026, 'в 2026 году', 'В 2026 году длинночтительное секвенирование продолжило уточнять сборку повторяющихся участков генома.', 'obj:genome_sequencing', 'world:genetics/680 — NHGRI'),
  ('dom:science.biology.genetics', 65, 2026, 'в 2026 году', 'В 2026 году одноклеточные методы продолжили связывать активность генов с типами клеток.', 'obj:gene_expression', 'world:genetics/680 — Nature, материалы о геномике одиночных клеток'),
  ('dom:science.biology.genetics', 66, 2026, 'в 2026 году', 'В 2026 году базы генетических вариантов продолжили объединять данные разных человеческих популяций.', 'obj:genetic_variant', 'world:genetics/680 — NHGRI'),
  ('dom:science.biology.genetics', 67, 2026, 'в 2026 году', 'В 2026 году методы редактирования генома продолжили оценивать точность изменений и побочные изменения последовательности.', 'obj:gene_editing', 'world:genetics/680 — Science, материалы о редактировании генома'),
  ('dom:science.biology.genetics', 68, 2026, 'в 2026 году', 'В 2026 году сравнительная геномика продолжила выявлять общие и отличающиеся участки геномов видов.', 'obj:comparative_genomics', 'world:genetics/680 — Nature, материалы о сравнительной геномике');
