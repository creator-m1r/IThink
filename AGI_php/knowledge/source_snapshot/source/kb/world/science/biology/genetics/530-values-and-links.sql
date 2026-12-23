-- Генетика, задача lw-genetics-33: значения и связи для структур и методов.
-- Метка строк — source = 'world:genetics/530'.

DELETE FROM rita_relation WHERE source = 'world:genetics/530';
DELETE FROM rita_essence WHERE source = 'world:genetics/530';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/530';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:genetics/530';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:gene_family', 'has_part', 'obj:ortholog', NULL, 1, 'kb', 'world:genetics/530', 'kb'),
  ('obj:gene_family', 'has_part', 'obj:paralog', NULL, 2, 'kb', 'world:genetics/530', 'kb'),
  ('obj:regulatory_element', 'part_of', 'obj:dna', NULL, 3, 'kb', 'world:genetics/530', 'kb'),
  ('obj:insulator', 'part_of', 'obj:chromosome', NULL, 4, 'kb', 'world:genetics/530', 'kb'),
  ('obj:five_prime_utr', 'part_of', 'obj:messenger_rna', NULL, 5, 'kb', 'world:genetics/530', 'kb'),
  ('obj:three_prime_utr', 'part_of', 'obj:messenger_rna', NULL, 6, 'kb', 'world:genetics/530', 'kb'),
  ('obj:riboswitch', 'part_of', 'obj:rna', NULL, 7, 'kb', 'world:genetics/530', 'kb'),
  ('obj:nucleosome', 'made_of', 'obj:dna', NULL, 8, 'kb', 'world:genetics/530', 'kb'),
  ('obj:nucleosome', 'made_of', 'obj:protein', NULL, 9, 'kb', 'world:genetics/530', 'kb'),
  ('obj:telomerase', 'made_of', 'obj:rna', NULL, 10, 'kb', 'world:genetics/530', 'kb'),
  ('obj:telomerase', 'made_of', 'obj:protein', NULL, 11, 'kb', 'world:genetics/530', 'kb'),
  ('obj:chromosomal_band', 'part_of', 'obj:chromosome', NULL, 12, 'kb', 'world:genetics/530', 'kb'),
  ('obj:chromosome_territory', 'part_of', 'obj:nucleus', NULL, 13, 'kb', 'world:genetics/530', 'kb'),
  ('obj:helicase', 'can', 'act:learn', NULL, 14, 'kb', 'world:genetics/530', 'kb'),
  ('obj:exonuclease', 'can', 'act:repair', NULL, 15, 'kb', 'world:genetics/530', 'kb'),
  ('obj:telomerase', 'can', 'act:learn', NULL, 16, 'kb', 'world:genetics/530', 'kb'),
  ('obj:ortholog', 'used_for', 'act:compare', NULL, 17, 'kb', 'world:genetics/530', 'kb'),
  ('obj:paralog', 'used_for', 'act:compare', NULL, 18, 'kb', 'world:genetics/530', 'kb'),
  ('obj:regulatory_element', 'used_for', 'act:control', NULL, 19, 'kb', 'world:genetics/530', 'kb'),
  ('obj:insulator', 'used_for', 'act:control', NULL, 20, 'kb', 'world:genetics/530', 'kb'),
  ('obj:chromosomal_band', 'used_for', 'act:measure', NULL, 21, 'kb', 'world:genetics/530', 'kb'),
  ('obj:riboswitch', 'has_quality', 'obj:genetic_variation', NULL, 22, 'kb', 'world:genetics/530', 'kb'),
  ('obj:gene_family', 'has_quality', 'obj:genetic_variation', NULL, 23, 'kb', 'world:genetics/530', 'kb'),
  ('obj:five_prime_utr', 'disjoint', 'obj:three_prime_utr', NULL, 24, 'kb', 'world:genetics/530', 'kb'),
  ('obj:karyotyping', 'used_for', 'act:compare', NULL, 25, 'kb', 'world:genetics/530', 'kb'),
  ('obj:fish_hybridization', 'used_for', 'act:measure', NULL, 26, 'kb', 'world:genetics/530', 'kb'),
  ('obj:single_cell_sequencing', 'used_for', 'act:compare', NULL, 27, 'kb', 'world:genetics/530', 'kb'),
  ('obj:optical_mapping', 'used_for', 'act:learn', NULL, 28, 'kb', 'world:genetics/530', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:gene_family', 3, 'fact', 'fact', '', 'Генное семейство образуется в результате дупликаций и расхождения родственных генов.', 'world:genetics/530'),
  ('obj:synteny', 3, 'fact', 'fact', '', 'Синтения помогает обнаруживать соответствующие участки хромосом в разных геномах.', 'world:genetics/530'),
  ('obj:regulatory_element', 3, 'fact', 'fact', '', 'Регуляторный элемент изменяет вероятность или уровень считывания гена.', 'world:genetics/530'),
  ('obj:insulator', 3, 'fact', 'fact', '', 'Инсуляторный элемент может препятствовать действию регулятора на соседний ген.', 'world:genetics/530'),
  ('obj:five_prime_utr', 3, 'fact', 'fact', '', 'Пятиконцевой нетранслируемый участок расположен перед кодирующей последовательностью матричной РНК.', 'world:genetics/530'),
  ('obj:three_prime_utr', 3, 'fact', 'fact', '', 'Трёхконцевой нетранслируемый участок расположен после кодирующей последовательности матричной РНК.', 'world:genetics/530'),
  ('obj:riboswitch', 3, 'fact', 'fact', '', 'Связывание малой молекулы может изменить структуру рибонуклеотидного переключателя.', 'world:genetics/530'),
  ('obj:nucleosome', 3, 'fact', 'fact', '', 'Нуклеосома уменьшает доступность части ДНК для белков.', 'world:genetics/530'),
  ('obj:telomerase', 3, 'fact', 'fact', '', 'Теломерная полимераза поддерживает концы хромосом в клетках некоторых организмов.', 'world:genetics/530'),
  ('obj:helicase', 3, 'fact', 'fact', '', 'Хеликаза использует энергию нуклеозидтрифосфатов для разделения цепей нуклеиновой кислоты.', 'world:genetics/530'),
  ('obj:exonuclease', 3, 'fact', 'fact', '', 'Экзонуклеаза удаляет нуклеотиды с конца цепи, а не из внутреннего участка.', 'world:genetics/530'),
  ('obj:chromosome_territory', 3, 'fact', 'fact', '', 'Хромосомная территория не означает полного отсутствия контактов с другими хромосомами.', 'world:genetics/530'),
  ('obj:chromosomal_band', 3, 'fact', 'fact', '', 'Хромосомная полоса служит цитогенетическим ориентиром при описании кариотипа.', 'world:genetics/530'),
  ('obj:karyotyping', 3, 'fact', 'fact', '', 'Кариотипирование выявляет числовые и крупные структурные изменения хромосом.', 'world:genetics/530'),
  ('obj:fish_hybridization', 3, 'fact', 'fact', '', 'Флуоресцентная гибридизация использует меченый зонд, комплементарный выбранной последовательности.', 'world:genetics/530'),
  ('obj:single_cell_sequencing', 3, 'fact', 'fact', '', 'Одноклеточное секвенирование требует выделения или маркировки материала отдельных клеток.', 'world:genetics/530'),
  ('obj:optical_mapping', 3, 'fact', 'fact', '', 'Оптическое картирование сопоставляет порядок меток на длинных молекулах ДНК.', 'world:genetics/530'),
  ('obj:ortholog', 3, 'fact', 'fact', '', 'Ортологи возникли из общего предкового гена после разделения эволюционных линий.', 'world:genetics/530'),
  ('obj:paralog', 3, 'fact', 'fact', '', 'Паралоги возникли вследствие дупликации гена в одной эволюционной линии.', 'world:genetics/530');
