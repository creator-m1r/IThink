-- Генетика: числовые параметры наследственного материала и клеточных структур.
-- Метка строк — source = 'world:genetics/50'. Понятия уже созданы в предыдущих файлах биологии.
-- Источники: National Human Genome Research Institute, «Human Genome»; OpenStax Biology 2e,
-- «Cell Reproduction»; Alberts et al., Molecular Biology of the Cell, 7th ed.;
-- Campbell Biology, 12th ed., разделы «The Structure and Function of DNA» и «The Eukaryotic Genome».

DELETE FROM rita_relation WHERE source = 'world:genetics/50';
DELETE FROM rita_measure WHERE source = 'world:genetics/50';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:genetics', 'has_part', 'obj:genome', NULL, 9, 'kb', 'world:genetics/50', 'kb'),
  ('obj:dna', 'has_part', 'obj:gene', NULL, 3, 'kb', 'world:genetics/50', 'kb'),
  ('obj:genome', 'has_part', 'obj:chromosome', NULL, 4, 'kb', 'world:genetics/50', 'kb'),
  ('obj:genome', 'has_part', 'obj:gene', NULL, 5, 'kb', 'world:genetics/50', 'kb'),
  ('obj:cell', 'has_part', 'obj:nucleus', NULL, 9, 'kb', 'world:genetics/50', 'kb'),
  ('obj:cell', 'has_part', 'obj:chromosome', NULL, 10, 'kb', 'world:genetics/50', 'kb'),
  ('obj:nucleus', 'has_part', 'obj:chromosome', NULL, 3, 'kb', 'world:genetics/50', 'kb'),
  ('obj:nucleus', 'has_part', 'obj:dna', NULL, 4, 'kb', 'world:genetics/50', 'kb'),
  ('obj:genotype', 'has_part', 'obj:gene', NULL, 2, 'kb', 'world:genetics/50', 'kb'),
  ('obj:phenotype', 'has_part', 'obj:trait', NULL, 2, 'kb', 'world:genetics/50', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:chromosome', 'human_diploid_count', 'число хромосом в соматической клетке человека', 46, 1, 'шт.', 'обычная диплоидная клетка человека; зрелые эритроциты не имеют ядра', 'kb', 'world:genetics/50 — OpenStax Biology 2e, раздел «Cell Reproduction»'),
  ('obj:chromosome', 'human_haploid_count', 'число хромосом в гаплоидном наборе человека', 23, 1, 'шт.', 'гаплоидный набор половой клетки человека', 'kb', 'world:genetics/50 — OpenStax Biology 2e, раздел «Cell Reproduction»'),
  ('obj:genome', 'human_haploid_chromosome_count', 'число хромосом в гаплоидном геноме человека', 23, 1, 'шт.', 'один гаплоидный набор хромосом человека', 'kb', 'world:genetics/50 — National Human Genome Research Institute, «Human Genome»'),
  ('obj:genome', 'human_haploid_base_pair_count', 'число пар оснований в гаплоидном геноме человека', 3200000000, 1, 'пар осн.', 'приблизительное значение для одного гаплоидного набора', 'kb', 'world:genetics/50 — National Human Genome Research Institute, «Human Genome»'),
  ('obj:dna', 'human_cell_length', 'длина ДНК в клетке человека', 2, 1, 'м', 'примерная суммарная длина ДНК диплоидной клетки человека в расправленном виде', 'kb', 'world:genetics/50 — National Human Genome Research Institute, «Human Genome»'),
  ('obj:dna', 'human_haploid_base_pair_count', 'число пар оснований в гаплоидной ДНК человека', 3200000000, 1, 'пар осн.', 'приблизительное значение для одного гаплоидного набора', 'kb', 'world:genetics/50 — National Human Genome Research Institute, «Human Genome»'),
  ('obj:gene', 'human_protein_coding_count', 'число белок-кодирующих генов человека', 20000, 1, 'шт.', 'приблизительная оценка; число зависит от определения гена', 'kb', 'world:genetics/50 — National Human Genome Research Institute, «Human Genome»'),
  ('obj:cell', 'typical_diameter', 'типичный диаметр эукариотической клетки', 10, 1, 'мкм', 'ориентировочное значение; клетки разных типов имеют разные размеры', 'kb', 'world:genetics/50 — Alberts et al., Molecular Biology of the Cell, 7th ed., раздел «The Universal Features of Cells»'),
  ('obj:nucleus', 'typical_diameter', 'типичный диаметр клеточного ядра', 5, 1, 'мкм', 'ориентировочное значение для ядра эукариотической клетки', 'kb', 'world:genetics/50 — Alberts et al., Molecular Biology of the Cell, 7th ed., раздел «The Nucleus»'),
  ('obj:protein', 'typical_amino_acid_count', 'типичное число аминокислот в белке', 300, 1, 'остаток', 'ориентировочное значение; белки сильно различаются по длине', 'kb', 'world:genetics/50 — Alberts et al., Molecular Biology of the Cell, 7th ed., раздел «Protein Structure»'),
  ('obj:cell', 'human_dna_mass', 'масса ДНК в диплоидной клетке человека', 6, 1, 'пг', 'приблизительная масса ДНК ядерной клетки человека', 'kb', 'world:genetics/50 — Alberts et al., Molecular Biology of the Cell, 7th ed., раздел «The Structure and Function of DNA»'),
  ('obj:genome', 'human_gene_count', 'число генов в геноме человека', 20000, 1, 'шт.', 'приблизительное число белок-кодирующих генов; оценка зависит от определения гена', 'kb', 'world:genetics/50 — National Human Genome Research Institute, «Human Genome»');
