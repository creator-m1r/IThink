-- Генетика, задача lw-genetics-7: типы мутаций и популяционные понятия.
-- Метка строк — source = 'world:genetics/270'.
-- Источники: Campbell Biology, 12th ed.; OpenStax Biology 2e; Alberts et al., Molecular Biology of the Cell, 7th ed.

DELETE FROM rita_concept WHERE source = 'world:genetics/270';
DELETE FROM rita_relation WHERE source = 'world:genetics/270';
DELETE FROM rita_essence WHERE source = 'world:genetics/270';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/270';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:somatic_mutation', 'object', 'мутация', 'соматический', '', 'f', 'kb', 'world:genetics/270', 'kb', NULL),
  ('obj:germline_mutation', 'object', 'мутация', 'зародышевый', '', 'f', 'kb', 'world:genetics/270', 'kb', NULL),
  ('obj:missense_mutation', 'object', 'мутация', 'миссенсный', '', 'f', 'kb', 'world:genetics/270', 'kb', NULL),
  ('obj:nonsense_mutation', 'object', 'мутация', 'нонсенсный', '', 'f', 'kb', 'world:genetics/270', 'kb', NULL),
  ('obj:frameshift_mutation', 'object', 'сдвиг', 'мутационный', 'рамка:gen_sg считывание:gen_sg', 'm', 'kb', 'world:genetics/270', 'kb', NULL),
  ('obj:silent_mutation', 'object', 'мутация', 'молчащий', '', 'f', 'kb', 'world:genetics/270', 'kb', NULL),
  ('obj:dna_repair', 'object', 'репарация', 'ДНК', '', 'f', 'kb', 'world:genetics/270', 'kb', NULL),
  ('obj:homologous_recombination', 'object', 'рекомбинация', 'гомологичный', '', 'f', 'kb', 'world:genetics/270', 'kb', NULL),
  ('obj:nonhomologous_end_joining', 'object', 'соединение', 'негомологичный концевой', '', 'n', 'kb', 'world:genetics/270', 'kb', NULL),
  ('obj:gene_conversion', 'object', 'конверсия', 'генетический', '', 'f', 'kb', 'world:genetics/270', 'kb', NULL),
  ('obj:meiotic_drive', 'object', 'драйв', 'мейотический', '', 'm', 'kb', 'world:genetics/270', 'kb', NULL),
  ('obj:population_structure', 'object', 'структура', 'популяционный', '', 'f', 'kb', 'world:genetics/270', 'kb', NULL),
  ('obj:genetic_architecture', 'object', 'архитектура', 'генетический', '', 'f', 'kb', 'world:genetics/270', 'kb', NULL),
  ('obj:genotype_frequency', 'object', 'частота', 'генотипический', '', 'f', 'kb', 'world:genetics/270', 'kb', NULL),
  ('obj:genomic_instability', 'object', 'нестабильность', 'геномный', '', 'f', 'kb', 'world:genetics/270', 'kb', NULL),
  ('obj:mutation_spectrum', 'object', 'спектр', 'мутационный', '', 'm', 'kb', 'world:genetics/270', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:somatic_mutation', 'is_a', 'obj:mutation', NULL, 1, 'kb', 'world:genetics/270', 'kb'),
  ('obj:germline_mutation', 'is_a', 'obj:mutation', NULL, 1, 'kb', 'world:genetics/270', 'kb'),
  ('obj:missense_mutation', 'is_a', 'obj:mutation', NULL, 1, 'kb', 'world:genetics/270', 'kb'),
  ('obj:nonsense_mutation', 'is_a', 'obj:mutation', NULL, 1, 'kb', 'world:genetics/270', 'kb'),
  ('obj:frameshift_mutation', 'is_a', 'obj:mutation', NULL, 1, 'kb', 'world:genetics/270', 'kb'),
  ('obj:silent_mutation', 'is_a', 'obj:mutation', NULL, 1, 'kb', 'world:genetics/270', 'kb'),
  ('obj:dna_repair', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/270', 'kb'),
  ('obj:homologous_recombination', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/270', 'kb'),
  ('obj:nonhomologous_end_joining', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/270', 'kb'),
  ('obj:gene_conversion', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/270', 'kb'),
  ('obj:meiotic_drive', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/270', 'kb'),
  ('obj:population_structure', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/270', 'kb'),
  ('obj:genetic_architecture', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/270', 'kb'),
  ('obj:genotype_frequency', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/270', 'kb'),
  ('obj:genomic_instability', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/270', 'kb'),
  ('obj:mutation_spectrum', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/270', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:somatic_mutation', 1, 'essential', 'is_a', 'obj:mutation', 'соматическая мутация — изменение генетического материала клетки тела, не относящейся к зародышевой линии', 'world:genetics/270'),
  ('obj:somatic_mutation', 2, 'fact', 'fact', '', 'Соматическая мутация обычно не передаётся потомкам через половые клетки.', 'world:genetics/270'),
  ('obj:germline_mutation', 1, 'essential', 'is_a', 'obj:mutation', 'мутация зародышевой линии — изменение генетического материала клетки, дающей начало половым клеткам', 'world:genetics/270'),
  ('obj:germline_mutation', 2, 'fact', 'fact', '', 'Мутация зародышевой линии может передаваться потомкам.', 'world:genetics/270'),
  ('obj:missense_mutation', 1, 'essential', 'is_a', 'obj:mutation', 'миссенсная мутация — замена в кодирующей последовательности, меняющая кодируемую аминокислоту', 'world:genetics/270'),
  ('obj:missense_mutation', 2, 'fact', 'fact', '', 'Миссенсная мутация может изменить аминокислотную последовательность белка.', 'world:genetics/270'),
  ('obj:nonsense_mutation', 1, 'essential', 'is_a', 'obj:mutation', 'нонсенсная мутация — замена, превращающая кодон аминокислоты в стоп-кодон', 'world:genetics/270'),
  ('obj:nonsense_mutation', 2, 'fact', 'fact', '', 'Нонсенсная мутация может привести к укороченному белку.', 'world:genetics/270'),
  ('obj:frameshift_mutation', 1, 'essential', 'is_a', 'obj:mutation', 'мутационный сдвиг рамки считывания — мутация, изменяющая группировку нуклеотидов в кодоны из-за вставки или удаления не кратного трём числа нуклеотидов', 'world:genetics/270'),
  ('obj:frameshift_mutation', 2, 'fact', 'fact', '', 'Сдвиг рамки считывания изменяет последовательность кодонов после места мутации.', 'world:genetics/270'),
  ('obj:silent_mutation', 1, 'essential', 'is_a', 'obj:mutation', 'молчащая мутация — замена в кодирующей последовательности, не меняющая аминокислоту белка', 'world:genetics/270'),
  ('obj:silent_mutation', 2, 'fact', 'fact', '', 'Молчащая мутация возможна благодаря вырожденности генетического кода.', 'world:genetics/270'),
  ('obj:dna_repair', 1, 'essential', 'is_a', 'obj:process', 'ДНК репарация — процесс распознавания и исправления повреждений молекулы ДНК', 'world:genetics/270'),
  ('obj:dna_repair', 2, 'fact', 'fact', '', 'Репарация ДНК уменьшает вероятность сохранения повреждения при копировании.', 'world:genetics/270'),
  ('obj:homologous_recombination', 1, 'essential', 'is_a', 'obj:process', 'гомологичная рекомбинация — обмен или восстановление участков ДНК с использованием сходной последовательности', 'world:genetics/270'),
  ('obj:homologous_recombination', 2, 'fact', 'fact', '', 'Гомологичная рекомбинация может использовать сестринскую хроматиду как матрицу восстановления.', 'world:genetics/270'),
  ('obj:nonhomologous_end_joining', 1, 'essential', 'is_a', 'obj:process', 'негомологичное соединение концов — процесс соединения разорванных концов ДНК без обязательного использования сходной матрицы', 'world:genetics/270'),
  ('obj:nonhomologous_end_joining', 2, 'fact', 'fact', '', 'Негомологичное соединение концов может оставить небольшие изменения в месте соединения.', 'world:genetics/270'),
  ('obj:gene_conversion', 1, 'essential', 'is_a', 'obj:process', 'генетическая конверсия — процесс замены последовательности одного гомологичного участка последовательностью другого', 'world:genetics/270'),
  ('obj:gene_conversion', 2, 'fact', 'fact', '', 'Генетическая конверсия может изменить соотношение аллелей без взаимного обмена равными участками.', 'world:genetics/270'),
  ('obj:meiotic_drive', 1, 'essential', 'is_a', 'obj:process', 'мейотический драйв — процесс предпочтительной передачи некоторого аллеля в потомство при мейозе', 'world:genetics/270'),
  ('obj:meiotic_drive', 2, 'fact', 'fact', '', 'Мейотический драйв может изменить частоту аллеля в популяции быстрее случайного наследования.', 'world:genetics/270'),
  ('obj:population_structure', 1, 'essential', 'is_a', 'obj:notion', 'популяционная структура — распределение генетических вариантов и связей между группами внутри популяции', 'world:genetics/270'),
  ('obj:population_structure', 2, 'fact', 'fact', '', 'Популяционная структура может отражать разделение популяции на генетически различающиеся группы.', 'world:genetics/270'),
  ('obj:genetic_architecture', 1, 'essential', 'is_a', 'obj:notion', 'генетическая архитектура — совокупность генов, вариантов и взаимодействий, определяющих изменчивость признака', 'world:genetics/270'),
  ('obj:genetic_architecture', 2, 'fact', 'fact', '', 'Генетическая архитектура количественного признака может включать множество генов.', 'world:genetics/270'),
  ('obj:genotype_frequency', 1, 'essential', 'is_a', 'obj:notion', 'генотипическая частота — доля особей с определённым генотипом в популяции', 'world:genetics/270'),
  ('obj:genotype_frequency', 2, 'fact', 'fact', '', 'Сумма генотипических частот в одной популяции равна единице.', 'world:genetics/270'),
  ('obj:genomic_instability', 1, 'essential', 'is_a', 'obj:notion', 'геномная нестабильность — повышенная склонность генетического материала к новым изменениям', 'world:genetics/270'),
  ('obj:genomic_instability', 2, 'fact', 'fact', '', 'Геномная нестабильность может увеличивать частоту мутаций и перестроек генетического материала.', 'world:genetics/270'),
  ('obj:mutation_spectrum', 1, 'essential', 'is_a', 'obj:notion', 'мутационный спектр — распределение типов мутаций, наблюдаемых в генетическом материале', 'world:genetics/270'),
  ('obj:mutation_spectrum', 2, 'fact', 'fact', '', 'Мутационный спектр может различаться между типами клеток и источниками повреждения.', 'world:genetics/270');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:somatic_mutation', 'world:genetics/270'),
  ('dom:science.biology.genetics', 'obj:germline_mutation', 'world:genetics/270'),
  ('dom:science.biology.genetics', 'obj:missense_mutation', 'world:genetics/270'),
  ('dom:science.biology.genetics', 'obj:nonsense_mutation', 'world:genetics/270'),
  ('dom:science.biology.genetics', 'obj:frameshift_mutation', 'world:genetics/270'),
  ('dom:science.biology.genetics', 'obj:silent_mutation', 'world:genetics/270'),
  ('dom:science.biology.genetics', 'obj:dna_repair', 'world:genetics/270'),
  ('dom:science.biology.genetics', 'obj:homologous_recombination', 'world:genetics/270'),
  ('dom:science.biology.genetics', 'obj:nonhomologous_end_joining', 'world:genetics/270'),
  ('dom:science.biology.genetics', 'obj:gene_conversion', 'world:genetics/270'),
  ('dom:science.biology.genetics', 'obj:meiotic_drive', 'world:genetics/270'),
  ('dom:science.biology.genetics', 'obj:population_structure', 'world:genetics/270'),
  ('dom:science.biology.genetics', 'obj:genetic_architecture', 'world:genetics/270'),
  ('dom:science.biology.genetics', 'obj:genotype_frequency', 'world:genetics/270'),
  ('dom:science.biology.genetics', 'obj:genomic_instability', 'world:genetics/270'),
  ('dom:science.biology.genetics', 'obj:mutation_spectrum', 'world:genetics/270');
