-- Генетика, задача 1 раунда 11: новые основные понятия дисциплины.
-- Метка строк — source = 'world:genetics/60'. Чисел, событий и истории в этой задаче нет.
-- Источники: Campbell Biology, 12th ed., разделы «The Flow of Genetic Information» и «Inheritance»;
-- OpenStax Biology 2e, разделы «Meiosis» и «Mendel's Experiments»; Большая российская энциклопедия,
-- статьи «Аллель», «Генетический код», «Мейоз», «Кроссинговер».

DELETE FROM rita_concept WHERE source = 'world:genetics/60';
DELETE FROM rita_relation WHERE source = 'world:genetics/60';
DELETE FROM rita_essence WHERE source = 'world:genetics/60';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/60';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:allele', 'object', 'аллель', '', '', 'm', 'kb', 'world:genetics/60', 'kb', NULL),
  ('obj:locus', 'object', 'локус', '', '', 'm', 'kb', 'world:genetics/60', 'kb', NULL),
  ('obj:nucleotide', 'object', 'нуклеотид', '', '', 'm', 'kb', 'world:genetics/60', 'kb', NULL),
  ('obj:nitrogenous_base', 'object', 'основание', 'азотистый', '', 'n', 'kb', 'world:genetics/60', 'kb', NULL),
  ('obj:rna', 'object', 'молекула', '', 'РНК', 'f', 'kb', 'world:genetics/60', 'kb', NULL),
  ('obj:codon', 'object', 'кодон', '', '', 'm', 'kb', 'world:genetics/60', 'kb', NULL),
  ('obj:genetic_code', 'object', 'код', 'генетический', '', 'm', 'kb', 'world:genetics/60', 'kb', NULL),
  ('obj:replication', 'object', 'репликация', '', '', 'f', 'kb', 'world:genetics/60', 'kb', NULL),
  ('obj:transcription', 'object', 'транскрипция', '', '', 'f', 'kb', 'world:genetics/60', 'kb', NULL),
  ('obj:genetic_translation', 'object', 'трансляция', 'генетический', '', 'f', 'kb', 'world:genetics/60', 'kb', NULL),
  ('obj:meiosis', 'object', 'мейоз', '', '', 'm', 'kb', 'world:genetics/60', 'kb', NULL),
  ('obj:crossing_over', 'object', 'кроссинговер', '', '', 'm', 'kb', 'world:genetics/60', 'kb', NULL),
  ('obj:hybrid', 'object', 'гибрид', '', '', 'm', 'kb', 'world:genetics/60', 'kb', NULL),
  ('obj:homozygote', 'object', 'гомозигота', '', '', 'f', 'kb', 'world:genetics/60', 'kb', NULL),
  ('obj:heterozygote', 'object', 'гетерозигота', '', '', 'f', 'kb', 'world:genetics/60', 'kb', NULL),
  ('obj:genetic_population', 'object', 'популяция', 'генетический', '', 'f', 'kb', 'world:genetics/60', 'kb', NULL),
  ('obj:genetic_variation', 'object', 'разнообразие', 'генетический', '', 'n', 'kb', 'world:genetics/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:allele', 'is_a', 'obj:gene', NULL, 1, 'kb', 'world:genetics/60', 'kb'),
  ('obj:locus', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:genetics/60', 'kb'),
  ('obj:nucleotide', 'is_a', 'obj:molecule', NULL, 1, 'kb', 'world:genetics/60', 'kb'),
  ('obj:nitrogenous_base', 'is_a', 'obj:molecule', NULL, 1, 'kb', 'world:genetics/60', 'kb'),
  ('obj:rna', 'is_a', 'obj:molecule', NULL, 1, 'kb', 'world:genetics/60', 'kb'),
  ('obj:codon', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/60', 'kb'),
  ('obj:genetic_code', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/60', 'kb'),
  ('obj:replication', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/60', 'kb'),
  ('obj:transcription', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/60', 'kb'),
  ('obj:genetic_translation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/60', 'kb'),
  ('obj:meiosis', 'is_a', 'obj:cell_division', NULL, 1, 'kb', 'world:genetics/60', 'kb'),
  ('obj:crossing_over', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/60', 'kb'),
  ('obj:hybrid', 'is_a', 'obj:organism', NULL, 1, 'kb', 'world:genetics/60', 'kb'),
  ('obj:homozygote', 'is_a', 'obj:organism', NULL, 1, 'kb', 'world:genetics/60', 'kb'),
  ('obj:heterozygote', 'is_a', 'obj:organism', NULL, 1, 'kb', 'world:genetics/60', 'kb'),
  ('obj:genetic_population', 'is_a', 'obj:nat_community', NULL, 1, 'kb', 'world:genetics/60', 'kb'),
  ('obj:genetic_variation', 'is_a', 'prop:property', NULL, 1, 'kb', 'world:genetics/60', 'kb'),
  ('obj:nucleotide', 'has_part', 'obj:nitrogenous_base', NULL, 1, 'kb', 'world:genetics/60', 'kb'),
  ('obj:dna', 'has_part', 'obj:nucleotide', NULL, 4, 'kb', 'world:genetics/60', 'kb'),
  ('obj:rna', 'has_part', 'obj:nucleotide', NULL, 2, 'kb', 'world:genetics/60', 'kb'),
  ('obj:codon', 'has_part', 'obj:nucleotide', 3, 1, 'kb', 'world:genetics/60', 'kb'),
  ('obj:genetic_code', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:genetics/60', 'kb'),
  ('obj:genetic_variation', 'has_quality', 'obj:variability', NULL, 1, 'kb', 'world:genetics/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:allele', 1, 'essential', 'is_a', 'obj:gene', 'аллель — одна из форм существования гена в определённом участке хромосомы', 'world:genetics/60'),
  ('obj:allele', 2, 'fact', 'fact', '', 'В диплоидной клетке организма обычно есть по одному аллелю от каждого родителя.', 'world:genetics/60'),
  ('obj:locus', 1, 'essential', 'is_a', 'obj:place', 'локус — место расположения гена или другой последовательности ДНК на хромосоме', 'world:genetics/60'),
  ('obj:locus', 2, 'fact', 'fact', '', 'Аллели одного гена занимают одинаковый локус в соответствующих хромосомах.', 'world:genetics/60'),
  ('obj:nucleotide', 1, 'essential', 'is_a', 'obj:molecule', 'нуклеотид — соединение сахара, фосфатной группы и азотистого основания, из которого построены нуклеиновые кислоты', 'world:genetics/60'),
  ('obj:nitrogenous_base', 1, 'essential', 'is_a', 'obj:molecule', 'азотистое основание — часть нуклеотида, которая участвует в записи и распознавании наследственной информации', 'world:genetics/60'),
  ('obj:rna', 1, 'essential', 'is_a', 'obj:molecule', 'молекула РНК — нуклеиновая кислота, участвующая в передаче и использовании наследственной информации', 'world:genetics/60'),
  ('obj:rna', 2, 'fact', 'fact', '', 'Некоторые вирусы хранят наследственную информацию в РНК.', 'world:genetics/60'),
  ('obj:codon', 1, 'essential', 'is_a', 'obj:notion', 'кодон — последовательность из трёх нуклеотидов матричной РНК, задающая аминокислоту или сигнал остановки', 'world:genetics/60'),
  ('obj:genetic_code', 1, 'essential', 'is_a', 'obj:notion', 'генетический код — правило соответствия последовательностей нуклеотидов в кодонах и аминокислот белка', 'world:genetics/60'),
  ('obj:replication', 1, 'essential', 'is_a', 'obj:process', 'репликация — процесс удвоения молекулы ДНК перед делением клетки', 'world:genetics/60'),
  ('obj:transcription', 1, 'essential', 'is_a', 'obj:process', 'транскрипция — процесс синтеза РНК на матрице участка ДНК', 'world:genetics/60'),
  ('obj:genetic_translation', 1, 'essential', 'is_a', 'obj:process', 'генетическая трансляция — процесс сборки белка по последовательности матричной РНК на рибосоме', 'world:genetics/60'),
  ('obj:meiosis', 1, 'essential', 'is_a', 'obj:cell_division', 'мейоз — особый вид деления клетки, при котором образуются клетки с уменьшенным вдвое набором хромосом', 'world:genetics/60'),
  ('obj:meiosis', 2, 'fact', 'fact', '', 'Мейоз участвует в образовании половых клеток у организмов, которые размножаются половым путём.', 'world:genetics/60'),
  ('obj:crossing_over', 1, 'essential', 'is_a', 'obj:process', 'кроссинговер — обмен участками между гомологичными хромосомами во время мейоза', 'world:genetics/60'),
  ('obj:hybrid', 1, 'essential', 'is_a', 'obj:organism', 'гибрид — организм, полученный от скрещивания генетически различающихся родителей', 'world:genetics/60'),
  ('obj:homozygote', 1, 'essential', 'is_a', 'obj:organism', 'гомозигота — организм или клетка с одинаковыми аллелями одного гена в паре гомологичных хромосом', 'world:genetics/60'),
  ('obj:heterozygote', 1, 'essential', 'is_a', 'obj:organism', 'гетерозигота — организм или клетка с разными аллелями одного гена в паре гомологичных хромосом', 'world:genetics/60'),
  ('obj:genetic_population', 1, 'essential', 'is_a', 'obj:nat_community', 'генетическая популяция — совокупность особей одного вида, живущих на общей территории и обменивающихся генами', 'world:genetics/60'),
  ('obj:genetic_variation', 1, 'essential', 'is_a', 'prop:property', 'генетическое разнообразие — различия в наследственном материале особей одной популяции', 'world:genetics/60'),
  ('obj:genetic_variation', 2, 'fact', 'fact', '', 'Источниками генетического разнообразия служат мутации и новые сочетания аллелей при половом размножении.', 'world:genetics/60');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:allele', 'world:genetics/60'),
  ('dom:science.biology.genetics', 'obj:locus', 'world:genetics/60'),
  ('dom:science.biology.genetics', 'obj:nucleotide', 'world:genetics/60'),
  ('dom:science.biology.genetics', 'obj:nitrogenous_base', 'world:genetics/60'),
  ('dom:science.biology.genetics', 'obj:rna', 'world:genetics/60'),
  ('dom:science.biology.genetics', 'obj:codon', 'world:genetics/60'),
  ('dom:science.biology.genetics', 'obj:genetic_code', 'world:genetics/60'),
  ('dom:science.biology.genetics', 'obj:replication', 'world:genetics/60'),
  ('dom:science.biology.genetics', 'obj:transcription', 'world:genetics/60'),
  ('dom:science.biology.genetics', 'obj:genetic_translation', 'world:genetics/60'),
  ('dom:science.biology.genetics', 'obj:meiosis', 'world:genetics/60'),
  ('dom:science.biology.genetics', 'obj:crossing_over', 'world:genetics/60'),
  ('dom:science.biology.genetics', 'obj:hybrid', 'world:genetics/60'),
  ('dom:science.biology.genetics', 'obj:homozygote', 'world:genetics/60'),
  ('dom:science.biology.genetics', 'obj:heterozygote', 'world:genetics/60'),
  ('dom:science.biology.genetics', 'obj:genetic_population', 'world:genetics/60'),
  ('dom:science.biology.genetics', 'obj:genetic_variation', 'world:genetics/60');
