-- Генетика, задача lw-genetics-32: дополнительные виды, части, приборы и методы.
-- Метка строк — source = 'world:genetics/520'.

DELETE FROM rita_concept WHERE source = 'world:genetics/520';
DELETE FROM rita_relation WHERE source = 'world:genetics/520';
DELETE FROM rita_essence WHERE source = 'world:genetics/520';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/520';
DELETE FROM rita_lemma_cand WHERE source = 'world:genetics/520';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:genetics/520';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:ortholog', 'object', 'ген', 'ортологичный', '', 'm', 'kb', 'world:genetics/520', 'kb', NULL),
  ('obj:paralog', 'object', 'ген', 'паралогичный', '', 'm', 'kb', 'world:genetics/520', 'kb', NULL),
  ('obj:gene_family', 'object', 'семейство', 'генный', '', 'n', 'kb', 'world:genetics/520', 'kb', NULL),
  ('obj:synteny', 'object', 'синтения', '', '', 'f', 'kb', 'world:genetics/520', 'kb', NULL),
  ('obj:regulatory_element', 'object', 'элемент', 'регуляторный', '', 'm', 'kb', 'world:genetics/520', 'kb', NULL),
  ('obj:insulator', 'object', 'элемент', 'инсуляторный', '', 'm', 'kb', 'world:genetics/520', 'kb', NULL),
  ('obj:five_prime_utr', 'object', 'участок', 'пятиконцевой нетранслируемый', '', 'm', 'kb', 'world:genetics/520', 'kb', NULL),
  ('obj:three_prime_utr', 'object', 'участок', 'трёхконцевой нетранслируемый', '', 'm', 'kb', 'world:genetics/520', 'kb', NULL),
  ('obj:riboswitch', 'object', 'переключатель', 'рибонуклеотидный', '', 'm', 'kb', 'world:genetics/520', 'kb', NULL),
  ('obj:nucleosome', 'object', 'нуклеосома', '', '', 'f', 'kb', 'world:genetics/520', 'kb', NULL),
  ('obj:telomerase', 'object', 'полимераза', 'теломерная', '', 'f', 'kb', 'world:genetics/520', 'kb', NULL),
  ('obj:helicase', 'object', 'хеликаза', '', '', 'f', 'kb', 'world:genetics/520', 'kb', NULL),
  ('obj:exonuclease', 'object', 'экзонуклеаза', '', '', 'f', 'kb', 'world:genetics/520', 'kb', NULL),
  ('obj:chromosome_territory', 'object', 'территория', 'хромосомный', '', 'f', 'kb', 'world:genetics/520', 'kb', NULL),
  ('obj:chromosomal_band', 'object', 'полоса', 'хромосомный', '', 'f', 'kb', 'world:genetics/520', 'kb', NULL),
  ('obj:karyotyping', 'object', 'кариотипирование', '', '', 'n', 'kb', 'world:genetics/520', 'kb', NULL),
  ('obj:fish_hybridization', 'object', 'гибридизация', 'флуоресцентный', '', 'f', 'kb', 'world:genetics/520', 'kb', NULL),
  ('obj:single_cell_sequencing', 'object', 'секвенирование', 'одноклеточный', '', 'n', 'kb', 'world:genetics/520', 'kb', NULL),
  ('obj:optical_mapping', 'object', 'картирование', 'оптический', '', 'n', 'kb', 'world:genetics/520', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ortholog', 'is_a', 'obj:gene', NULL, 1, 'kb', 'world:genetics/520', 'kb'),
  ('obj:paralog', 'is_a', 'obj:gene', NULL, 2, 'kb', 'world:genetics/520', 'kb'),
  ('obj:gene_family', 'is_a', 'obj:notion', NULL, 3, 'kb', 'world:genetics/520', 'kb'),
  ('obj:synteny', 'is_a', 'obj:property', NULL, 4, 'kb', 'world:genetics/520', 'kb'),
  ('obj:regulatory_element', 'is_a', 'obj:notion', NULL, 5, 'kb', 'world:genetics/520', 'kb'),
  ('obj:insulator', 'is_a', 'obj:regulatory_element', NULL, 6, 'kb', 'world:genetics/520', 'kb'),
  ('obj:five_prime_utr', 'is_a', 'obj:notion', NULL, 7, 'kb', 'world:genetics/520', 'kb'),
  ('obj:five_prime_utr', 'part_of', 'obj:gene', NULL, 8, 'kb', 'world:genetics/520', 'kb'),
  ('obj:three_prime_utr', 'is_a', 'obj:notion', NULL, 9, 'kb', 'world:genetics/520', 'kb'),
  ('obj:three_prime_utr', 'part_of', 'obj:gene', NULL, 10, 'kb', 'world:genetics/520', 'kb'),
  ('obj:riboswitch', 'is_a', 'obj:regulatory_element', NULL, 11, 'kb', 'world:genetics/520', 'kb'),
  ('obj:nucleosome', 'is_a', 'obj:chromatin', NULL, 12, 'kb', 'world:genetics/520', 'kb'),
  ('obj:telomerase', 'is_a', 'obj:notion', NULL, 13, 'kb', 'world:genetics/520', 'kb'),
  ('obj:helicase', 'is_a', 'obj:notion', NULL, 14, 'kb', 'world:genetics/520', 'kb'),
  ('obj:exonuclease', 'is_a', 'obj:notion', NULL, 15, 'kb', 'world:genetics/520', 'kb'),
  ('obj:chromosome_territory', 'is_a', 'obj:notion', NULL, 16, 'kb', 'world:genetics/520', 'kb'),
  ('obj:chromosomal_band', 'is_a', 'obj:notion', NULL, 17, 'kb', 'world:genetics/520', 'kb'),
  ('obj:karyotyping', 'is_a', 'obj:notion', NULL, 18, 'kb', 'world:genetics/520', 'kb'),
  ('obj:fish_hybridization', 'is_a', 'obj:notion', NULL, 19, 'kb', 'world:genetics/520', 'kb'),
  ('obj:single_cell_sequencing', 'is_a', 'obj:genome_sequencing', NULL, 20, 'kb', 'world:genetics/520', 'kb'),
  ('obj:optical_mapping', 'is_a', 'obj:genome_sequencing', NULL, 21, 'kb', 'world:genetics/520', 'kb'),
  ('obj:gene_family', 'used_for', 'act:compare', NULL, 22, 'kb', 'world:genetics/520', 'kb'),
  ('obj:synteny', 'used_for', 'act:compare', NULL, 23, 'kb', 'world:genetics/520', 'kb'),
  ('obj:karyotyping', 'used_for', 'act:measure', NULL, 24, 'kb', 'world:genetics/520', 'kb'),
  ('obj:fish_hybridization', 'used_for', 'act:measure', NULL, 25, 'kb', 'world:genetics/520', 'kb'),
  ('obj:single_cell_sequencing', 'used_for', 'act:learn', NULL, 26, 'kb', 'world:genetics/520', 'kb'),
  ('obj:optical_mapping', 'used_for', 'act:learn', NULL, 27, 'kb', 'world:genetics/520', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:ortholog', 1, 'essential', 'is_a', 'obj:gene', 'ортолог — ген у разных видов, происходящий от общего предкового гена после расхождения видов', 'world:genetics/520'),
  ('obj:paralog', 1, 'essential', 'is_a', 'obj:gene', 'паралог — ген, возникший из другого гена вследствие дупликации внутри эволюционной линии', 'world:genetics/520'),
  ('obj:gene_family', 1, 'essential', 'is_a', 'obj:notion', 'генное семейство — группа родственных генов, возникших из общего предкового гена', 'world:genetics/520'),
  ('obj:synteny', 1, 'essential', 'is_a', 'obj:property', 'синтения — сохранение совместного расположения генов или участков хромосом у разных организмов', 'world:genetics/520'),
  ('obj:regulatory_element', 1, 'essential', 'is_a', 'obj:notion', 'регуляторный элемент — участок нуклеиновой кислоты, влияющий на активность гена', 'world:genetics/520'),
  ('obj:insulator', 1, 'essential', 'is_a', 'obj:regulatory_element', 'инсуляторный элемент — регуляторный участок, ограничивающий влияние соседних участков хроматина', 'world:genetics/520'),
  ('obj:five_prime_utr', 1, 'essential', 'is_a', 'obj:notion', 'пятиконцевой нетранслируемый участок — часть матричной РНК перед кодирующей последовательностью, которая не переводится в белок', 'world:genetics/520'),
  ('obj:three_prime_utr', 1, 'essential', 'is_a', 'obj:notion', 'трёхконцевой нетранслируемый участок — часть матричной РНК после кодирующей последовательности, которая не переводится в белок', 'world:genetics/520'),
  ('obj:riboswitch', 1, 'essential', 'is_a', 'obj:regulatory_element', 'рибонуклеотидный переключатель — участок РНК, меняющий регуляцию гена при связывании малой молекулы', 'world:genetics/520'),
  ('obj:nucleosome', 1, 'essential', 'is_a', 'obj:chromatin', 'нуклеосома — участок хроматина, в котором ДНК намотана на комплекс гистоновых белков', 'world:genetics/520'),
  ('obj:telomerase', 1, 'essential', 'is_a', 'obj:notion', 'теломерная полимераза — ферментный комплекс, удлиняющий теломерные участки хромосом', 'world:genetics/520'),
  ('obj:helicase', 1, 'essential', 'is_a', 'obj:notion', 'хеликаза — фермент, разделяющий комплементарные цепи нуклеиновой кислоты', 'world:genetics/520'),
  ('obj:exonuclease', 1, 'essential', 'is_a', 'obj:notion', 'экзонуклеаза — фермент, удаляющий нуклеотиды с конца цепи нуклеиновой кислоты', 'world:genetics/520'),
  ('obj:chromosome_territory', 1, 'essential', 'is_a', 'obj:notion', 'хромосомная территория — область ядра, преимущественно занимаемая одной хромосомой', 'world:genetics/520'),
  ('obj:chromosomal_band', 1, 'essential', 'is_a', 'obj:notion', 'хромосомная полоса — различимый участок хромосомы, выявляемый при специальном окрашивании', 'world:genetics/520'),
  ('obj:karyotyping', 1, 'essential', 'is_a', 'obj:notion', 'кариотипирование — метод получения и упорядочивания набора хромосом клетки', 'world:genetics/520'),
  ('obj:fish_hybridization', 1, 'essential', 'is_a', 'obj:notion', 'флуоресцентная гибридизация — метод обнаружения выбранной последовательности по связыванию меченого зонда', 'world:genetics/520'),
  ('obj:single_cell_sequencing', 1, 'essential', 'is_a', 'obj:genome_sequencing', 'одноклеточное секвенирование — секвенирование генетического материала отдельной клетки', 'world:genetics/520'),
  ('obj:optical_mapping', 1, 'essential', 'is_a', 'obj:genome_sequencing', 'оптическое картирование — метод упорядочивания крупных фрагментов генома по меткам и изображениям молекул', 'world:genetics/520');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:ortholog', 2, 'fact', 'fact', '', 'Ортологи часто сохраняют сходную функцию у разных видов.', 'world:genetics/520'),
  ('obj:paralog', 2, 'fact', 'fact', '', 'Паралоги могут приобрести разные функции после дупликации.', 'world:genetics/520'),
  ('obj:gene_family', 2, 'fact', 'fact', '', 'Генное семейство может включать ортологи и паралоги.', 'world:genetics/520'),
  ('obj:synteny', 2, 'fact', 'fact', '', 'Синтению используют при сравнении геномов родственных видов.', 'world:genetics/520'),
  ('obj:regulatory_element', 2, 'fact', 'fact', '', 'Регуляторные элементы могут находиться до, после или внутри гена.', 'world:genetics/520'),
  ('obj:insulator', 2, 'fact', 'fact', '', 'Инсуляторный элемент может разделять области с разной активностью генов.', 'world:genetics/520'),
  ('obj:five_prime_utr', 2, 'fact', 'fact', '', 'Пятиконцевой нетранслируемый участок может влиять на начало трансляции.', 'world:genetics/520'),
  ('obj:three_prime_utr', 2, 'fact', 'fact', '', 'Трёхконцевой нетранслируемый участок может влиять на устойчивость матричной РНК.', 'world:genetics/520'),
  ('obj:riboswitch', 2, 'fact', 'fact', '', 'Рибонуклеотидный переключатель распознаёт определённую малую молекулу.', 'world:genetics/520'),
  ('obj:nucleosome', 2, 'fact', 'fact', '', 'Нуклеосомы участвуют в упаковке ДНК в хроматине.', 'world:genetics/520'),
  ('obj:telomerase', 2, 'fact', 'fact', '', 'Теломерная полимераза использует собственную РНК как матрицу для удлинения теломер.', 'world:genetics/520'),
  ('obj:helicase', 2, 'fact', 'fact', '', 'Хеликаза необходима для разделения цепей перед копированием ДНК.', 'world:genetics/520'),
  ('obj:exonuclease', 2, 'fact', 'fact', '', 'Экзонуклеазы участвуют в удалении повреждённых или ошибочных нуклеотидов.', 'world:genetics/520'),
  ('obj:chromosome_territory', 2, 'fact', 'fact', '', 'Хромосомные территории обычно сохраняют пространственную обособленность в ядре.', 'world:genetics/520'),
  ('obj:chromosomal_band', 2, 'fact', 'fact', '', 'Хромосомные полосы помогают описывать положение участков на хромосоме.', 'world:genetics/520'),
  ('obj:karyotyping', 2, 'fact', 'fact', '', 'Кариотипирование позволяет увидеть число и крупные изменения хромосом.', 'world:genetics/520'),
  ('obj:fish_hybridization', 2, 'fact', 'fact', '', 'Флуоресцентная гибридизация показывает положение выбранной последовательности в клетке.', 'world:genetics/520'),
  ('obj:single_cell_sequencing', 2, 'fact', 'fact', '', 'Одноклеточное секвенирование выявляет генетические различия между клетками.', 'world:genetics/520'),
  ('obj:optical_mapping', 2, 'fact', 'fact', '', 'Оптическое картирование помогает собирать крупные и повторяющиеся участки генома.', 'world:genetics/520');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:ortholog', 'world:genetics/520'),
  ('dom:science.biology.genetics', 'obj:paralog', 'world:genetics/520'),
  ('dom:science.biology.genetics', 'obj:gene_family', 'world:genetics/520'),
  ('dom:science.biology.genetics', 'obj:synteny', 'world:genetics/520'),
  ('dom:science.biology.genetics', 'obj:regulatory_element', 'world:genetics/520'),
  ('dom:science.biology.genetics', 'obj:insulator', 'world:genetics/520'),
  ('dom:science.biology.genetics', 'obj:five_prime_utr', 'world:genetics/520'),
  ('dom:science.biology.genetics', 'obj:three_prime_utr', 'world:genetics/520'),
  ('dom:science.biology.genetics', 'obj:riboswitch', 'world:genetics/520'),
  ('dom:science.biology.genetics', 'obj:nucleosome', 'world:genetics/520'),
  ('dom:science.biology.genetics', 'obj:telomerase', 'world:genetics/520'),
  ('dom:science.biology.genetics', 'obj:helicase', 'world:genetics/520'),
  ('dom:science.biology.genetics', 'obj:exonuclease', 'world:genetics/520'),
  ('dom:science.biology.genetics', 'obj:chromosome_territory', 'world:genetics/520'),
  ('dom:science.biology.genetics', 'obj:chromosomal_band', 'world:genetics/520'),
  ('dom:science.biology.genetics', 'obj:karyotyping', 'world:genetics/520'),
  ('dom:science.biology.genetics', 'obj:fish_hybridization', 'world:genetics/520'),
  ('dom:science.biology.genetics', 'obj:single_cell_sequencing', 'world:genetics/520'),
  ('dom:science.biology.genetics', 'obj:optical_mapping', 'world:genetics/520');

REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('хеликаза', 'NOUN', 'noun_f', 'f', 0, 'confirmed', 'world:genetics/520', 'kb'),
  ('кариотипирование', 'NOUN', 'noun_n', 'n', 0, 'confirmed', 'world:genetics/520', 'kb');
