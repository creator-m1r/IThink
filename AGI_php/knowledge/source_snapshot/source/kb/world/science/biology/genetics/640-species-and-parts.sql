-- Генетика, задача lw-genetics-44: виды и части следующего уровня.
-- Метка строк — source = 'world:genetics/640'.
-- Источники: Campbell Biology, 12th ed.; OpenStax Biology 2e; NHGRI Talking Glossary of Genomic and Genetic Terms.

DELETE FROM rita_concept WHERE source = 'world:genetics/640';
DELETE FROM rita_relation WHERE source = 'world:genetics/640';
DELETE FROM rita_essence WHERE source = 'world:genetics/640';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/640';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:genetics/640';
DELETE FROM rita_lemma_cand WHERE source = 'world:genetics/640';

REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('сплайсосома', 'NOUN', 'noun_f', 'f', 0, 'confirmed', 'world:genetics/640', 'kb');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('сплайсосома', 'nom_sg_f', 'сплайсосома', 'world:genetics/640');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:gene_cluster', 'object', 'кластер', 'генный', '', 'm', 'kb', 'world:genetics/640', 'kb', NULL),
  ('obj:spliceosome', 'object', 'сплайсосома', '', '', 'f', 'kb', 'world:genetics/640', 'kb', NULL),
  ('obj:exon_junction', 'object', 'соединение', 'экзонный', '', 'n', 'kb', 'world:genetics/640', 'kb', NULL),
  ('obj:origin_of_replication', 'object', 'начало', 'репликационный', '', 'n', 'kb', 'world:genetics/640', 'kb', NULL),
  ('obj:replication_licensing', 'object', 'лицензирование', 'репликационный', '', 'n', 'kb', 'world:genetics/640', 'kb', NULL),
  ('obj:genetic_compensation', 'object', 'компенсация', 'генетический', '', 'f', 'kb', 'world:genetics/640', 'kb', NULL),
  ('obj:allelic_series', 'object', 'серия', 'аллельный', '', 'f', 'kb', 'world:genetics/640', 'kb', NULL),
  ('obj:chromosome_pairing', 'object', 'спаривание', 'хромосомный', '', 'n', 'kb', 'world:genetics/640', 'kb', NULL),
  ('obj:meiotic_synapsis', 'object', 'синапсис', 'мейотический', '', 'm', 'kb', 'world:genetics/640', 'kb', NULL),
  ('obj:gene_trap', 'object', 'ловушка', 'генетический', '', 'f', 'kb', 'world:genetics/640', 'kb', NULL),
  ('obj:reporter_gene', 'object', 'ген', 'репортёрный', '', 'm', 'kb', 'world:genetics/640', 'kb', NULL),
  ('obj:complementation_test', 'object', 'тест', 'комплементационный', '', 'm', 'kb', 'world:genetics/640', 'kb', NULL),
  ('obj:reverse_genetics', 'object', 'генетика', 'обратный', '', 'f', 'kb', 'world:genetics/640', 'kb', NULL),
  ('obj:forward_genetics', 'object', 'генетика', 'прямой', '', 'f', 'kb', 'world:genetics/640', 'kb', NULL),
  ('obj:genomic_library', 'object', 'библиотека', 'геномный', '', 'f', 'kb', 'world:genetics/640', 'kb', NULL),
  ('obj:gene_expression_atlas', 'object', 'атлас', 'генной экспрессии', '', 'm', 'kb', 'world:genetics/640', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:gene_cluster', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/640', 'kb'),
  ('obj:gene_cluster', 'has_part', 'obj:gene', NULL, 1, 'kb', 'world:genetics/640', 'kb'),
  ('obj:gene_cluster', 'part_of', 'obj:genome', NULL, 2, 'kb', 'world:genetics/640', 'kb'),
  ('obj:spliceosome', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/640', 'kb'),
  ('obj:spliceosome', 'has_part', 'obj:rna', NULL, 1, 'kb', 'world:genetics/640', 'kb'),
  ('obj:exon_junction', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/640', 'kb'),
  ('obj:exon_junction', 'part_of', 'obj:gene', NULL, 2, 'kb', 'world:genetics/640', 'kb'),
  ('obj:origin_of_replication', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/640', 'kb'),
  ('obj:origin_of_replication', 'part_of', 'obj:dna', NULL, 2, 'kb', 'world:genetics/640', 'kb'),
  ('obj:replication_licensing', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/640', 'kb'),
  ('obj:replication_licensing', 'used_for', 'act:control', NULL, 3, 'kb', 'world:genetics/640', 'kb'),
  ('obj:genetic_compensation', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/640', 'kb'),
  ('obj:genetic_compensation', 'part_of', 'obj:genetic_variation', NULL, 2, 'kb', 'world:genetics/640', 'kb'),
  ('obj:allelic_series', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/640', 'kb'),
  ('obj:allelic_series', 'part_of', 'obj:gene', NULL, 2, 'kb', 'world:genetics/640', 'kb'),
  ('obj:chromosome_pairing', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/640', 'kb'),
  ('obj:chromosome_pairing', 'part_of', 'obj:meiosis', NULL, 2, 'kb', 'world:genetics/640', 'kb'),
  ('obj:meiotic_synapsis', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/640', 'kb'),
  ('obj:meiotic_synapsis', 'part_of', 'obj:meiosis', NULL, 2, 'kb', 'world:genetics/640', 'kb'),
  ('obj:gene_trap', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/640', 'kb'),
  ('obj:gene_trap', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:genetics/640', 'kb'),
  ('obj:reporter_gene', 'is_a', 'obj:gene', NULL, 1, 'kb', 'world:genetics/640', 'kb'),
  ('obj:reporter_gene', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:genetics/640', 'kb'),
  ('obj:complementation_test', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/640', 'kb'),
  ('obj:complementation_test', 'used_for', 'act:compare', NULL, 3, 'kb', 'world:genetics/640', 'kb'),
  ('obj:reverse_genetics', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:genetics/640', 'kb'),
  ('obj:reverse_genetics', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:genetics/640', 'kb'),
  ('obj:forward_genetics', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:genetics/640', 'kb'),
  ('obj:forward_genetics', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:genetics/640', 'kb'),
  ('obj:genomic_library', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/640', 'kb'),
  ('obj:genomic_library', 'part_of', 'obj:genome', NULL, 2, 'kb', 'world:genetics/640', 'kb'),
  ('obj:genomic_library', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:genetics/640', 'kb'),
  ('obj:gene_expression_atlas', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/640', 'kb'),
  ('obj:gene_expression_atlas', 'used_for', 'act:compare', NULL, 3, 'kb', 'world:genetics/640', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:gene_cluster', 1, 'essential', 'is_a', 'obj:notion', 'генный кластер — группа расположенных рядом генов с общим происхождением или связанной функцией', 'world:genetics/640'),
  ('obj:spliceosome', 1, 'essential', 'is_a', 'obj:notion', 'сплайсосома — комплекс РНК и белков, удаляющий интроны из незрелой матричной РНК', 'world:genetics/640'),
  ('obj:exon_junction', 1, 'essential', 'is_a', 'obj:notion', 'экзонное соединение — граница между соседними экзонами после соединения участков РНК', 'world:genetics/640'),
  ('obj:origin_of_replication', 1, 'essential', 'is_a', 'obj:notion', 'репликационное начало — участок ДНК, с которого начинается удвоение молекулы', 'world:genetics/640'),
  ('obj:replication_licensing', 1, 'essential', 'is_a', 'obj:process', 'репликационное лицензирование — процесс подготовки участков ДНК к однократному удвоению в клеточном цикле', 'world:genetics/640'),
  ('obj:genetic_compensation', 1, 'essential', 'is_a', 'obj:notion', 'генетическая компенсация — восстановление функции при потере или снижении активности одного гена за счёт других генов', 'world:genetics/640'),
  ('obj:allelic_series', 1, 'essential', 'is_a', 'obj:notion', 'аллельная серия — совокупность нескольких вариантов одного гена в популяции', 'world:genetics/640'),
  ('obj:chromosome_pairing', 1, 'essential', 'is_a', 'obj:process', 'хромосомное спаривание — процесс сближения соответствующих хромосом перед их расхождением', 'world:genetics/640'),
  ('obj:meiotic_synapsis', 1, 'essential', 'is_a', 'obj:process', 'мейотический синапсис — процесс тесного соединения гомологичных хромосом в мейозе', 'world:genetics/640'),
  ('obj:gene_trap', 1, 'essential', 'is_a', 'obj:process', 'генетическая ловушка — метод выявления активности гена с помощью вставки последовательности-индикатора', 'world:genetics/640'),
  ('obj:reporter_gene', 1, 'essential', 'is_a', 'obj:gene', 'репортёрный ген — ген, продукт которого позволяет обнаружить активность другого регуляторного участка', 'world:genetics/640'),
  ('obj:complementation_test', 1, 'essential', 'is_a', 'obj:process', 'комплементационный тест — метод проверки того, относятся ли мутации к одному гену, по восстановлению функции в гибридной клетке', 'world:genetics/640'),
  ('obj:reverse_genetics', 1, 'essential', 'is_a', 'obj:method', 'обратная генетика — метод изучения функции гена через целенаправленное изменение его последовательности', 'world:genetics/640'),
  ('obj:forward_genetics', 1, 'essential', 'is_a', 'obj:method', 'прямая генетика — метод поиска гена по наследуемому признаку или возникшему фенотипу', 'world:genetics/640'),
  ('obj:genomic_library', 1, 'essential', 'is_a', 'obj:notion', 'геномная библиотека — набор клонированных фрагментов генетического материала, представляющих геном или его часть', 'world:genetics/640'),
  ('obj:gene_expression_atlas', 1, 'essential', 'is_a', 'obj:notion', 'атлас генной экспрессии — набор данных о работе генов в разных клетках, тканях или условиях', 'world:genetics/640');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:gene_cluster', 2, 'fact', 'fact', '', 'Гены одного кластера могут включаться согласованно.', 'world:genetics/640'),
  ('obj:spliceosome', 2, 'fact', 'fact', '', 'Сплайсосома соединяет экзоны после удаления интронов.', 'world:genetics/640'),
  ('obj:exon_junction', 2, 'fact', 'fact', '', 'Экзонное соединение остаётся в зрелой матричной РНК.', 'world:genetics/640'),
  ('obj:origin_of_replication', 2, 'fact', 'fact', '', 'Удвоение ДНК начинается с репликационного начала.', 'world:genetics/640'),
  ('obj:replication_licensing', 2, 'fact', 'fact', '', 'Репликационное лицензирование препятствует повторному удвоению участка в одном клеточном цикле.', 'world:genetics/640'),
  ('obj:genetic_compensation', 2, 'fact', 'fact', '', 'Генетическая компенсация может скрывать последствия мутации.', 'world:genetics/640'),
  ('obj:allelic_series', 2, 'fact', 'fact', '', 'Аллели одной аллельной серии могут вызывать разные варианты признака.', 'world:genetics/640'),
  ('obj:chromosome_pairing', 2, 'fact', 'fact', '', 'Хромосомное спаривание создаёт условия для обмена участками между гомологами.', 'world:genetics/640'),
  ('obj:meiotic_synapsis', 2, 'fact', 'fact', '', 'Мейотический синапсис обычно предшествует кроссинговеру.', 'world:genetics/640'),
  ('obj:gene_trap', 2, 'fact', 'fact', '', 'Генетическая ловушка связывает обнаруживаемый сигнал с активностью гена.', 'world:genetics/640'),
  ('obj:reporter_gene', 2, 'fact', 'fact', '', 'Репортёрный ген кодирует легко обнаруживаемый продукт.', 'world:genetics/640'),
  ('obj:complementation_test', 2, 'fact', 'fact', '', 'Восстановление функции в комплементационном тесте указывает на мутации в разных генах.', 'world:genetics/640'),
  ('obj:reverse_genetics', 2, 'fact', 'fact', '', 'Обратная генетика начинает исследование с выбранного гена.', 'world:genetics/640'),
  ('obj:forward_genetics', 2, 'fact', 'fact', '', 'Прямая генетика начинает исследование с наблюдаемого наследуемого признака.', 'world:genetics/640'),
  ('obj:genomic_library', 2, 'fact', 'fact', '', 'Геномную библиотеку используют для изучения фрагментов генома.', 'world:genetics/640'),
  ('obj:gene_expression_atlas', 2, 'fact', 'fact', '', 'Атлас генной экспрессии позволяет сравнивать активность генов между образцами.', 'world:genetics/640');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:gene_cluster', 'world:genetics/640'),
  ('dom:science.biology.genetics', 'obj:spliceosome', 'world:genetics/640'),
  ('dom:science.biology.genetics', 'obj:exon_junction', 'world:genetics/640'),
  ('dom:science.biology.genetics', 'obj:origin_of_replication', 'world:genetics/640'),
  ('dom:science.biology.genetics', 'obj:replication_licensing', 'world:genetics/640'),
  ('dom:science.biology.genetics', 'obj:genetic_compensation', 'world:genetics/640'),
  ('dom:science.biology.genetics', 'obj:allelic_series', 'world:genetics/640'),
  ('dom:science.biology.genetics', 'obj:chromosome_pairing', 'world:genetics/640'),
  ('dom:science.biology.genetics', 'obj:meiotic_synapsis', 'world:genetics/640'),
  ('dom:science.biology.genetics', 'obj:gene_trap', 'world:genetics/640'),
  ('dom:science.biology.genetics', 'obj:reporter_gene', 'world:genetics/640'),
  ('dom:science.biology.genetics', 'obj:complementation_test', 'world:genetics/640'),
  ('dom:science.biology.genetics', 'obj:reverse_genetics', 'world:genetics/640'),
  ('dom:science.biology.genetics', 'obj:forward_genetics', 'world:genetics/640'),
  ('dom:science.biology.genetics', 'obj:genomic_library', 'world:genetics/640'),
  ('dom:science.biology.genetics', 'obj:gene_expression_atlas', 'world:genetics/640');
