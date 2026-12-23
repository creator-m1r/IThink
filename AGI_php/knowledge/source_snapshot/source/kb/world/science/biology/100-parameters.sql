-- Биология: числовые параметры клетки и наследственного материала.
-- Метка строк — source = 'world:biology/100'.
-- Источники: Alberts et al., Molecular Biology of the Cell, 7th ed.;
-- National Human Genome Research Institute, «Human Genome»; OpenStax Biology 2e,
-- разделы «Cell Structure» и «Cell Reproduction»; Madigan et al., Brock Biology of Microorganisms.

DELETE FROM rita_measure WHERE source = 'world:biology/100';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:human', 'somatic_chromosome_count', 'число хромосом в соматической клетке человека', 46, 1, 'шт.', 'обычная диплоидная клетка человека; зрелые эритроциты не имеют ядра', 'kb', 'world:biology/100 — OpenStax Biology 2e, раздел «Cell Reproduction»'),
  ('obj:cell', 'typical_diameter', 'типичный диаметр клетки', 10, 1, 'мкм', 'ориентировочно для эукариотической клетки; размеры клеток разных типов различаются', 'kb', 'world:biology/100 — Alberts et al., Molecular Biology of the Cell, 7th ed., раздел «The Universal Features of Cells»'),
  ('obj:dna', 'length_in_human_cell', 'длина ДНК в клетке человека', 2, 1, 'м', 'примерная суммарная длина ДНК диплоидной клетки человека в расправленном виде', 'kb', 'world:biology/100 — National Human Genome Research Institute, «Human Genome»'),
  ('obj:human', 'gene_count', 'число генов человека', 20000, 1, 'шт.', 'приблизительное число белок-кодирующих генов; оценка зависит от определения гена', 'kb', 'world:biology/100 — National Human Genome Research Institute, «Human Genome»'),
  ('obj:bacteria', 'cell_division_time', 'время деления бактерии', 20, 1, 'мин', 'примерное минимальное время удвоения Escherichia coli при благоприятных лабораторных условиях', 'kb', 'world:biology/100 — Madigan et al., Brock Biology of Microorganisms, 16th ed., раздел «Microbial Growth»'),
  ('obj:dna', 'haploid_base_pair_count', 'число пар оснований в гаплоидном геноме человека', 3200000000, 1, 'пар осн.', 'приблизительное число пар оснований в одном гаплоидном наборе хромосом', 'kb', 'world:biology/100 — National Human Genome Research Institute, «Human Genome»'),
  ('obj:cell_membrane', 'thickness', 'толщина клеточной мембраны', 75, 10, 'нм', 'типичное значение для биологической мембраны; зависит от состава и участка мембраны', 'kb', 'world:biology/100 — Alberts et al., Molecular Biology of the Cell, 7th ed., раздел «The Lipid Bilayer»'),
  ('obj:ribosome', 'diameter', 'диаметр рибосомы', 25, 1, 'нм', 'приблизительный диаметр рибосомы эукариотической клетки; рибосомы разных типов различаются', 'kb', 'world:biology/100 — Alberts et al., Molecular Biology of the Cell, 7th ed., раздел «The Ribosome»'),
  ('obj:mitochondrion', 'typical_length', 'типичная длина митохондрии', 2, 1, 'мкм', 'ориентировочное значение; длина и форма митохондрий меняются в клетке', 'kb', 'world:biology/100 — Alberts et al., Molecular Biology of the Cell, 7th ed., раздел «Mitochondria»'),
  ('obj:chloroplast', 'typical_length', 'типичная длина хлоропласта', 5, 1, 'мкм', 'ориентировочное значение для хлоропласта высшего растения; размеры зависят от вида и клетки', 'kb', 'world:biology/100 — Alberts et al., Molecular Biology of the Cell, 7th ed., раздел «Chloroplasts»'),
  ('obj:virus', 'typical_particle_size', 'типичный размер вирусной частицы', 100, 1, 'нм', 'ориентировочное значение; размеры вирусов обычно лежат в широком диапазоне', 'kb', 'world:biology/100 — OpenStax Biology 2e, раздел «Viruses»'),
  ('obj:protein', 'amino_acid_count_typical', 'типичное число аминокислот в белке', 300, 1, 'остаток', 'ориентировочное значение для белка; белки имеют сильно различающуюся длину', 'kb', 'world:biology/100 — Alberts et al., Molecular Biology of the Cell, 7th ed., раздел «Protein Structure»');
