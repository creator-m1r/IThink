-- Генетика, задача 210: понятия популяционной и количественной генетики.
-- Метка строк — source = 'world:genetics/210'.
-- Источники: Campbell Biology, 12th ed.; OpenStax Biology 2e; Nature Education, Scitable.

DELETE FROM rita_concept WHERE source = 'world:genetics/210';
DELETE FROM rita_relation WHERE source = 'world:genetics/210';
DELETE FROM rita_essence WHERE source = 'world:genetics/210';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/210';
DELETE FROM rita_wordform_exception WHERE lemma = 'некодирующий' AND gram IN ('nom_sg_f', 'gen_sg_f');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:epistasis', 'object', 'взаимодействие', 'генетический', '', 'n', 'kb', 'world:genetics/210', 'kb', NULL),
  ('obj:pleiotropy', 'object', 'плейотропия', '', '', 'f', 'kb', 'world:genetics/210', 'kb', NULL),
  ('obj:penetrance', 'object', 'пенетрантность', '', '', 'f', 'kb', 'world:genetics/210', 'kb', NULL),
  ('obj:expressivity', 'object', 'экспрессивность', '', '', 'f', 'kb', 'world:genetics/210', 'kb', NULL),
  ('obj:linkage_disequilibrium', 'object', 'неравновесие', 'сцепление', '', 'n', 'kb', 'world:genetics/210', 'kb', NULL),
  ('obj:quantitative_trait_locus', 'object', 'локус', 'количественный признак', '', 'm', 'kb', 'world:genetics/210', 'kb', NULL),
  ('obj:genome_wide_association', 'object', 'анализ', 'полногеномный ассоциативный', '', 'm', 'kb', 'world:genetics/210', 'kb', NULL),
  ('obj:haplotype', 'object', 'сочетание', 'аллельный', '', 'n', 'kb', 'world:genetics/210', 'kb', NULL),
  ('obj:haplogroup', 'object', 'группа', 'гаплотипный', '', 'f', 'kb', 'world:genetics/210', 'kb', NULL),
  ('obj:aneuploidy', 'object', 'изменение', 'численное хромосомный', '', 'n', 'kb', 'world:genetics/210', 'kb', NULL),
  ('obj:trisomy', 'object', 'изменение', 'тройной хромосомный', '', 'n', 'kb', 'world:genetics/210', 'kb', NULL),
  ('obj:monosomy', 'object', 'изменение', 'одиночный хромосомный', '', 'n', 'kb', 'world:genetics/210', 'kb', NULL),
  ('obj:pseudogene', 'object', 'ген', 'нефункциональный', '', 'm', 'kb', 'world:genetics/210', 'kb', NULL),
  ('obj:noncoding_dna', 'object', 'молекула', '', 'ДНК', 'f', 'kb', 'world:genetics/210', 'kb', NULL),
  ('obj:allele_specific_expression', 'object', 'экспрессия', 'аллель-специфический', '', 'f', 'kb', 'world:genetics/210', 'kb', NULL),
  ('obj:mutation_rate', 'object', 'частота', 'мутационный', '', 'f', 'kb', 'world:genetics/210', 'kb', NULL),
  ('obj:genetic_load', 'object', 'груз', 'генетический', '', 'm', 'kb', 'world:genetics/210', 'kb', NULL),
  ('obj:effective_population_size', 'object', 'численность', 'эффективный популяционный', '', 'f', 'kb', 'world:genetics/210', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:epistasis', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/210', 'kb'),
  ('obj:pleiotropy', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/210', 'kb'),
  ('obj:penetrance', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/210', 'kb'),
  ('obj:expressivity', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/210', 'kb'),
  ('obj:linkage_disequilibrium', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/210', 'kb'),
  ('obj:quantitative_trait_locus', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:genetics/210', 'kb'),
  ('obj:genome_wide_association', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/210', 'kb'),
  ('obj:haplotype', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/210', 'kb'),
  ('obj:haplogroup', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/210', 'kb'),
  ('obj:aneuploidy', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/210', 'kb'),
  ('obj:trisomy', 'is_a', 'obj:aneuploidy', NULL, 1, 'kb', 'world:genetics/210', 'kb'),
  ('obj:monosomy', 'is_a', 'obj:aneuploidy', NULL, 1, 'kb', 'world:genetics/210', 'kb'),
  ('obj:pseudogene', 'is_a', 'obj:gene', NULL, 1, 'kb', 'world:genetics/210', 'kb'),
  ('obj:noncoding_dna', 'is_a', 'obj:dna', NULL, 1, 'kb', 'world:genetics/210', 'kb'),
  ('obj:allele_specific_expression', 'is_a', 'obj:gene_expression', NULL, 1, 'kb', 'world:genetics/210', 'kb'),
  ('obj:mutation_rate', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/210', 'kb'),
  ('obj:genetic_load', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/210', 'kb'),
  ('obj:effective_population_size', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/210', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:epistasis', 1, 'essential', 'is_a', 'obj:notion', 'генетическое взаимодействие — взаимодействие генов, при котором один ген изменяет проявление другого гена', 'world:genetics/210'),
  ('obj:epistasis', 2, 'fact', 'fact', '', 'Эпистаз может маскировать действие другого гена.', 'world:genetics/210'),
  ('obj:pleiotropy', 1, 'essential', 'is_a', 'obj:notion', 'плейотропия — влияние одного гена на несколько признаков организма', 'world:genetics/210'),
  ('obj:pleiotropy', 2, 'fact', 'fact', '', 'Плейотропное действие гена может связывать признаки разных органов.', 'world:genetics/210'),
  ('obj:penetrance', 1, 'essential', 'is_a', 'obj:property', 'пенетрантность — доля носителей генотипа, у которых проявляется соответствующий признак', 'world:genetics/210'),
  ('obj:penetrance', 2, 'fact', 'fact', '', 'Пенетрантность признака может быть неполной.', 'world:genetics/210'),
  ('obj:expressivity', 1, 'essential', 'is_a', 'obj:property', 'экспрессивность — степень проявления наследственного признака у носителя соответствующего генотипа', 'world:genetics/210'),
  ('obj:expressivity', 2, 'fact', 'fact', '', 'Экспрессивность одного генотипа может различаться у разных особей.', 'world:genetics/210'),
  ('obj:linkage_disequilibrium', 1, 'essential', 'is_a', 'obj:notion', 'сцепление неравновесие — связь частот сочетаний аллелей в популяции, не объясняемая независимым распределением', 'world:genetics/210'),
  ('obj:linkage_disequilibrium', 2, 'fact', 'fact', '', 'Неравновесие сцепления уменьшается при рекомбинации.', 'world:genetics/210'),
  ('obj:quantitative_trait_locus', 1, 'essential', 'is_a', 'obj:place', 'количественный признак локус — участок генома, связанный с изменчивостью измеряемого признака', 'world:genetics/210'),
  ('obj:quantitative_trait_locus', 2, 'fact', 'fact', '', 'Один количественный признак может зависеть от многих локусов.', 'world:genetics/210'),
  ('obj:genome_wide_association', 1, 'essential', 'is_a', 'obj:process', 'полногеномный ассоциативный анализ — сравнение генетических вариантов и признаков в большой группе особей', 'world:genetics/210'),
  ('obj:genome_wide_association', 2, 'fact', 'fact', '', 'Полногеномный ассоциативный анализ выявляет статистические связи, а не доказывает причинность варианта.', 'world:genetics/210'),
  ('obj:haplotype', 1, 'essential', 'is_a', 'obj:notion', 'аллельное сочетание — сочетание аллелей или вариантов в последовательных участках одной хромосомы', 'world:genetics/210'),
  ('obj:haplotype', 2, 'fact', 'fact', '', 'Гаплотип передаётся как участок хромосомы до его разделения рекомбинацией.', 'world:genetics/210'),
  ('obj:haplogroup', 1, 'essential', 'is_a', 'obj:notion', 'гаплотипная группа — группа сходных гаплотипов, происходящих от общего предкового варианта', 'world:genetics/210'),
  ('obj:haplogroup', 2, 'fact', 'fact', '', 'Гаплогруппы определяют по наследуемым генетическим вариантам.', 'world:genetics/210'),
  ('obj:aneuploidy', 1, 'essential', 'is_a', 'obj:notion', 'численное хромосомное изменение — изменение числа отдельных хромосом относительно обычного набора', 'world:genetics/210'),
  ('obj:aneuploidy', 2, 'fact', 'fact', '', 'Анеуплоидия возникает, например, при нерасхождении хромосом.', 'world:genetics/210'),
  ('obj:trisomy', 1, 'essential', 'is_a', 'obj:aneuploidy', 'тройное хромосомное изменение — наличие трёх копий одной хромосомы вместо двух', 'world:genetics/210'),
  ('obj:trisomy', 2, 'fact', 'fact', '', 'Трисомия является разновидностью анеуплоидии.', 'world:genetics/210'),
  ('obj:monosomy', 1, 'essential', 'is_a', 'obj:aneuploidy', 'одиночное хромосомное изменение — наличие одной копии хромосомы вместо двух', 'world:genetics/210'),
  ('obj:monosomy', 2, 'fact', 'fact', '', 'Моносомия является разновидностью анеуплоидии.', 'world:genetics/210'),
  ('obj:pseudogene', 1, 'essential', 'is_a', 'obj:gene', 'нефункциональный ген — последовательность, сходная с геном, но обычно утратившая способность кодировать функциональный продукт', 'world:genetics/210'),
  ('obj:pseudogene', 2, 'fact', 'fact', '', 'Псевдоген может возникнуть из копии гена после накопления мутаций.', 'world:genetics/210'),
  ('obj:noncoding_dna', 1, 'essential', 'is_a', 'obj:dna', 'молекула ДНК — участок ДНК, который не задаёт аминокислотную последовательность белка', 'world:genetics/210'),
  ('obj:noncoding_dna', 2, 'fact', 'fact', '', 'Некодирующая ДНК может содержать регуляторные последовательности.', 'world:genetics/210'),
  ('obj:allele_specific_expression', 1, 'essential', 'is_a', 'obj:gene_expression', 'аллель-специфическая экспрессия — неодинаковая активность двух аллелей одного гена', 'world:genetics/210'),
  ('obj:allele_specific_expression', 2, 'fact', 'fact', '', 'Аллель-специфическая экспрессия может зависеть от регуляторного варианта.', 'world:genetics/210'),
  ('obj:mutation_rate', 1, 'essential', 'is_a', 'obj:notion', 'мутационная частота — число новых мутаций на единицу генетического материала и времени или на поколение', 'world:genetics/210'),
  ('obj:mutation_rate', 2, 'fact', 'fact', '', 'Мутационная частота зависит от типа последовательности и условий её копирования.', 'world:genetics/210'),
  ('obj:genetic_load', 1, 'essential', 'is_a', 'obj:property', 'генетический груз — совокупность снижающих приспособленность вариантов и их эффектов в популяции', 'world:genetics/210'),
  ('obj:genetic_load', 2, 'fact', 'fact', '', 'Генетический груз может включать вредные рецессивные аллели.', 'world:genetics/210'),
  ('obj:effective_population_size', 1, 'essential', 'is_a', 'obj:notion', 'эффективная популяционная численность — размер идеализированной популяции с такой же силой генетического дрейфа, как у изучаемой популяции', 'world:genetics/210'),
  ('obj:effective_population_size', 2, 'fact', 'fact', '', 'Эффективная численность популяции может быть меньше фактической численности.', 'world:genetics/210');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:epistasis', 'world:genetics/210'),
  ('dom:science.biology.genetics', 'obj:pleiotropy', 'world:genetics/210'),
  ('dom:science.biology.genetics', 'obj:penetrance', 'world:genetics/210'),
  ('dom:science.biology.genetics', 'obj:expressivity', 'world:genetics/210'),
  ('dom:science.biology.genetics', 'obj:linkage_disequilibrium', 'world:genetics/210'),
  ('dom:science.biology.genetics', 'obj:quantitative_trait_locus', 'world:genetics/210'),
  ('dom:science.biology.genetics', 'obj:genome_wide_association', 'world:genetics/210'),
  ('dom:science.biology.genetics', 'obj:haplotype', 'world:genetics/210'),
  ('dom:science.biology.genetics', 'obj:haplogroup', 'world:genetics/210'),
  ('dom:science.biology.genetics', 'obj:aneuploidy', 'world:genetics/210'),
  ('dom:science.biology.genetics', 'obj:trisomy', 'world:genetics/210'),
  ('dom:science.biology.genetics', 'obj:monosomy', 'world:genetics/210'),
  ('dom:science.biology.genetics', 'obj:pseudogene', 'world:genetics/210'),
  ('dom:science.biology.genetics', 'obj:noncoding_dna', 'world:genetics/210'),
  ('dom:science.biology.genetics', 'obj:allele_specific_expression', 'world:genetics/210'),
  ('dom:science.biology.genetics', 'obj:mutation_rate', 'world:genetics/210'),
  ('dom:science.biology.genetics', 'obj:genetic_load', 'world:genetics/210'),
  ('dom:science.biology.genetics', 'obj:effective_population_size', 'world:genetics/210');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('некодирующий', 'nom_sg_f', 'некодирующая', 'согласование с молекулой ДНК'),
  ('некодирующий', 'gen_sg_f', 'некодирующей', 'согласование с молекулой ДНК');
