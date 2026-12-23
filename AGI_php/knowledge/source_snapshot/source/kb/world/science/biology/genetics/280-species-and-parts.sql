-- Генетика, задача lw-genetics-8: виды, части, методы и явления следующего уровня.
-- Метка строк — source = 'world:genetics/280'.
-- Источники: Campbell Biology, 12th ed.; OpenStax Biology 2e; NHGRI Talking Glossary of Genomic and Genetic Terms.

DELETE FROM rita_concept WHERE source = 'world:genetics/280';
DELETE FROM rita_relation WHERE source = 'world:genetics/280';
DELETE FROM rita_essence WHERE source = 'world:genetics/280';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/280';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:genetics/280';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:genetic_counseling', 'object', 'консультирование', 'генетический', '', 'n', 'kb', 'world:genetics/280', 'kb', NULL),
  ('obj:whole_exome_sequencing', 'object', 'секвенирование', 'экзомный полный', '', 'n', 'kb', 'world:genetics/280', 'kb', NULL),
  ('obj:long_read_sequencing', 'object', 'секвенирование', 'длинночтение', '', 'n', 'kb', 'world:genetics/280', 'kb', NULL),
  ('obj:genome_assembly', 'object', 'сборка', 'геномный', '', 'f', 'kb', 'world:genetics/280', 'kb', NULL),
  ('obj:variant_calling', 'object', 'определение', 'генетический вариант', '', 'n', 'kb', 'world:genetics/280', 'kb', NULL),
  ('obj:linkage_analysis', 'object', 'анализ', 'генетический сцепление', '', 'm', 'kb', 'world:genetics/280', 'kb', NULL),
  ('obj:gene_therapy', 'object', 'терапия', 'генетический', '', 'f', 'kb', 'world:genetics/280', 'kb', NULL),
  ('obj:horizontal_gene_transfer', 'object', 'перенос', 'горизонтальный ген', '', 'm', 'kb', 'world:genetics/280', 'kb', NULL),
  ('obj:genetic_heterogeneity', 'object', 'неоднородность', 'генетический', '', 'f', 'kb', 'world:genetics/280', 'kb', NULL),
  ('obj:chromosome_exchange', 'object', 'обмен', 'хромосомный', '', 'm', 'kb', 'world:genetics/280', 'kb', NULL),
  ('obj:genomic_selection', 'object', 'отбор', 'геномный', '', 'm', 'kb', 'world:genetics/280', 'kb', NULL),
  ('obj:genome_graph', 'object', 'граф', 'геномный', '', 'm', 'kb', 'world:genetics/280', 'kb', NULL),
  ('obj:allele_combination', 'object', 'сочетание', 'аллельный', '', 'n', 'kb', 'world:genetics/280', 'kb', NULL),
  ('obj:polygenic_score', 'object', 'оценка', 'полигенный', '', 'f', 'kb', 'world:genetics/280', 'kb', NULL),
  ('obj:gene_interaction', 'object', 'взаимодействие', 'генетический', '', 'n', 'kb', 'world:genetics/280', 'kb', NULL),
  ('obj:genetic_medicine', 'object', 'медицина', 'генетический', '', 'f', 'kb', 'world:genetics/280', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:genetic_counseling', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/280', 'kb'),
  ('obj:whole_exome_sequencing', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/280', 'kb'),
  ('obj:long_read_sequencing', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/280', 'kb'),
  ('obj:genome_assembly', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/280', 'kb'),
  ('obj:variant_calling', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/280', 'kb'),
  ('obj:linkage_analysis', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/280', 'kb'),
  ('obj:gene_therapy', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/280', 'kb'),
  ('obj:horizontal_gene_transfer', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/280', 'kb'),
  ('obj:genetic_heterogeneity', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/280', 'kb'),
  ('obj:chromosome_exchange', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/280', 'kb'),
  ('obj:genomic_selection', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/280', 'kb'),
  ('obj:genome_graph', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/280', 'kb'),
  ('obj:allele_combination', 'is_a', 'obj:genetic_variant', NULL, 1, 'kb', 'world:genetics/280', 'kb'),
  ('obj:polygenic_score', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/280', 'kb'),
  ('obj:gene_interaction', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/280', 'kb'),
  ('obj:genetic_medicine', 'is_a', 'obj:field', NULL, 1, 'kb', 'world:genetics/280', 'kb'),
  ('obj:whole_exome_sequencing', 'part_of', 'obj:genome_sequencing', NULL, 2, 'kb', 'world:genetics/280', 'kb'),
  ('obj:long_read_sequencing', 'part_of', 'obj:genome_sequencing', NULL, 3, 'kb', 'world:genetics/280', 'kb'),
  ('obj:genome_assembly', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:genetics/280', 'kb'),
  ('obj:variant_calling', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:genetics/280', 'kb'),
  ('obj:linkage_analysis', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:genetics/280', 'kb'),
  ('obj:gene_therapy', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:genetics/280', 'kb'),
  ('obj:horizontal_gene_transfer', 'part_of', 'obj:genetic_variation', NULL, 2, 'kb', 'world:genetics/280', 'kb'),
  ('obj:chromosome_exchange', 'part_of', 'obj:genetic_variation', NULL, 2, 'kb', 'world:genetics/280', 'kb'),
  ('obj:allele_combination', 'part_of', 'obj:genome', NULL, 2, 'kb', 'world:genetics/280', 'kb'),
  ('obj:genome_graph', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:genetics/280', 'kb'),
  ('obj:genomic_selection', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:genetics/280', 'kb'),
  ('obj:genetic_medicine', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:genetics/280', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:genetic_counseling', 1, 'essential', 'is_a', 'obj:process', 'генетическое консультирование — процесс объяснения наследственных рисков и возможных результатов генетического исследования', 'world:genetics/280'),
  ('obj:whole_exome_sequencing', 1, 'essential', 'is_a', 'obj:process', 'полное секвенирование экзома — процесс определения последовательности участков генома, кодирующих белки', 'world:genetics/280'),
  ('obj:long_read_sequencing', 1, 'essential', 'is_a', 'obj:process', 'длинночтение секвенирование — процесс определения последовательности длинных фрагментов нуклеиновой кислоты за один проход', 'world:genetics/280'),
  ('obj:genome_assembly', 1, 'essential', 'is_a', 'obj:process', 'геномная сборка — процесс восстановления последовательности генома из перекрывающихся прочитанных фрагментов', 'world:genetics/280'),
  ('obj:variant_calling', 1, 'essential', 'is_a', 'obj:process', 'определение генетического варианта — процесс поиска отличий последовательности образца от сравниваемой последовательности', 'world:genetics/280'),
  ('obj:linkage_analysis', 1, 'essential', 'is_a', 'obj:process', 'анализ генетического сцепления — процесс оценки совместного наследования локусов по родословным или популяционным данным', 'world:genetics/280'),
  ('obj:gene_therapy', 1, 'essential', 'is_a', 'obj:process', 'генетическая терапия — процесс изменения генетического материала клеток для воздействия на наследственное состояние', 'world:genetics/280'),
  ('obj:horizontal_gene_transfer', 1, 'essential', 'is_a', 'obj:process', 'горизонтальный перенос генов — процесс передачи генетического материала между организмами не от родителя к потомку', 'world:genetics/280'),
  ('obj:genetic_heterogeneity', 1, 'essential', 'is_a', 'obj:notion', 'генетическая неоднородность — наличие в одном организме клеток с различающимся генетическим материалом', 'world:genetics/280'),
  ('obj:chromosome_exchange', 1, 'essential', 'is_a', 'obj:process', 'хромосомный обмен — процесс обмена участками между гомологичными хромосомами при образовании половых клеток', 'world:genetics/280'),
  ('obj:genomic_selection', 1, 'essential', 'is_a', 'obj:process', 'геномный отбор — процесс выбора организмов по прогнозу признака на основе многочисленных генетических маркеров', 'world:genetics/280'),
  ('obj:genome_graph', 1, 'essential', 'is_a', 'obj:notion', 'геномный граф — представление последовательностей генома в виде вершин и связей между ними', 'world:genetics/280'),
  ('obj:allele_combination', 1, 'essential', 'is_a', 'obj:genetic_variant', 'аллельное сочетание — сочетание аллелей или вариантов в одном участке хромосомы, передаваемое вместе', 'world:genetics/280'),
  ('obj:polygenic_score', 1, 'essential', 'is_a', 'obj:notion', 'полигенная оценка — числовая оценка, суммирующая вклад многих генетических вариантов в признак', 'world:genetics/280'),
  ('obj:gene_interaction', 1, 'essential', 'is_a', 'obj:process', 'генетическое взаимодействие — взаимодействие генов, при котором один ген изменяет проявление другого', 'world:genetics/280'),
  ('obj:genetic_medicine', 1, 'essential', 'is_a', 'obj:field', 'генетическая медицина — область медицины, изучающая наследственные причины состояний и их диагностику', 'world:genetics/280');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:genetic_counseling', 2, 'fact', 'fact', '', 'Генетическое консультирование учитывает семейную историю и результаты генетических исследований.', 'world:genetics/280'),
  ('obj:whole_exome_sequencing', 2, 'fact', 'fact', '', 'Полное секвенирование экзома исследует не весь геном, а преимущественно его кодирующие участки.', 'world:genetics/280'),
  ('obj:long_read_sequencing', 2, 'fact', 'fact', '', 'Длинные прочтения помогают распознавать повторяющиеся участки генома.', 'world:genetics/280'),
  ('obj:genome_assembly', 2, 'fact', 'fact', '', 'Геномную сборку выполняют после получения набора прочитанных фрагментов.', 'world:genetics/280'),
  ('obj:variant_calling', 2, 'fact', 'fact', '', 'Определение генетического варианта сравнивает данные образца с эталонной последовательностью или другой последовательностью.', 'world:genetics/280'),
  ('obj:linkage_analysis', 2, 'fact', 'fact', '', 'Анализ генетического сцепления использует частоту совместного наследования признаков или маркеров.', 'world:genetics/280'),
  ('obj:gene_therapy', 2, 'fact', 'fact', '', 'Генетическая терапия может вводить генетический материал в клетки или изменять уже имеющуюся последовательность.', 'world:genetics/280'),
  ('obj:horizontal_gene_transfer', 2, 'fact', 'fact', '', 'Горизонтальный перенос генов широко распространён у бактерий.', 'world:genetics/280'),
  ('obj:genetic_heterogeneity', 2, 'fact', 'fact', '', 'Генетическая неоднородность может возникнуть после мутации на ранней стадии развития организма.', 'world:genetics/280'),
  ('obj:chromosome_exchange', 2, 'fact', 'fact', '', 'Хромосомный обмен создаёт новые сочетания аллелей в половых клетках.', 'world:genetics/280'),
  ('obj:genomic_selection', 2, 'fact', 'fact', '', 'Геномный отбор применяют в селекции растений и животных.', 'world:genetics/280'),
  ('obj:genome_graph', 2, 'fact', 'fact', '', 'Геномный граф может представлять несколько вариантов последовательности в одной структуре.', 'world:genetics/280'),
  ('obj:allele_combination', 2, 'fact', 'fact', '', 'Аллели одного аллельного сочетания находятся на одной хромосоме или в одном участке хромосомы.', 'world:genetics/280'),
  ('obj:polygenic_score', 2, 'fact', 'fact', '', 'Полигенная оценка зависит от набора вариантов и весов, полученных из статистического исследования.', 'world:genetics/280'),
  ('obj:gene_interaction', 2, 'fact', 'fact', '', 'Генетическое взаимодействие показывает, что действие одного гена может зависеть от генотипа по другому гену.', 'world:genetics/280'),
  ('obj:genetic_medicine', 2, 'fact', 'fact', '', 'Генетическая медицина использует генетические данные для уточнения причин наследственных состояний.', 'world:genetics/280');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:genetic_counseling', 'world:genetics/280'),
  ('dom:science.biology.genetics', 'obj:whole_exome_sequencing', 'world:genetics/280'),
  ('dom:science.biology.genetics', 'obj:long_read_sequencing', 'world:genetics/280'),
  ('dom:science.biology.genetics', 'obj:genome_assembly', 'world:genetics/280'),
  ('dom:science.biology.genetics', 'obj:variant_calling', 'world:genetics/280'),
  ('dom:science.biology.genetics', 'obj:linkage_analysis', 'world:genetics/280'),
  ('dom:science.biology.genetics', 'obj:gene_therapy', 'world:genetics/280'),
  ('dom:science.biology.genetics', 'obj:horizontal_gene_transfer', 'world:genetics/280'),
  ('dom:science.biology.genetics', 'obj:genetic_heterogeneity', 'world:genetics/280'),
  ('dom:science.biology.genetics', 'obj:chromosome_exchange', 'world:genetics/280'),
  ('dom:science.biology.genetics', 'obj:genomic_selection', 'world:genetics/280'),
  ('dom:science.biology.genetics', 'obj:genome_graph', 'world:genetics/280'),
  ('dom:science.biology.genetics', 'obj:allele_combination', 'world:genetics/280'),
  ('dom:science.biology.genetics', 'obj:polygenic_score', 'world:genetics/280'),
  ('dom:science.biology.genetics', 'obj:gene_interaction', 'world:genetics/280'),
  ('dom:science.biology.genetics', 'obj:genetic_medicine', 'world:genetics/280');
