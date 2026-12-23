-- Генетика, задача 510: дополнительные понятия популяционной и эволюционной генетики.
-- Метка строк — source = 'world:genetics/510'.

DELETE FROM rita_concept WHERE source = 'world:genetics/510';
DELETE FROM rita_relation WHERE source = 'world:genetics/510';
DELETE FROM rita_essence WHERE source = 'world:genetics/510';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/510';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:ancestral_allele', 'object', 'аллель', 'предковый', '', 'm', 'kb', 'world:genetics/510', 'kb', NULL),
  ('obj:derived_allele', 'object', 'аллель', 'производный', '', 'm', 'kb', 'world:genetics/510', 'kb', NULL),
  ('obj:haplotype_block', 'object', 'блок', 'гаплотипный', '', 'm', 'kb', 'world:genetics/510', 'kb', NULL),
  ('obj:genetic_differentiation', 'object', 'дифференциация', 'генетический', '', 'f', 'kb', 'world:genetics/510', 'kb', NULL),
  ('obj:fixation_index', 'object', 'индекс', 'фиксация', '', 'm', 'kb', 'world:genetics/510', 'kb', NULL),
  ('obj:coefficient_of_relatedness', 'object', 'коэффициент', 'родство', '', 'm', 'kb', 'world:genetics/510', 'kb', NULL),
  ('obj:inclusive_fitness', 'object', 'приспособленность', 'всеобъемлющий', '', 'f', 'kb', 'world:genetics/510', 'kb', NULL),
  ('obj:neutral_theory', 'object', 'теория', 'нейтральный', '', 'f', 'kb', 'world:genetics/510', 'kb', NULL),
  ('obj:molecular_clock', 'object', 'часы', 'молекулярный', '', 'm', 'kb', 'world:genetics/510', 'kb', NULL),
  ('obj:adaptive_radiation', 'object', 'радиация', 'адаптивный', '', 'f', 'kb', 'world:genetics/510', 'kb', NULL),
  ('obj:speciation', 'object', 'видообразование', '', '', 'n', 'kb', 'world:genetics/510', 'kb', NULL),
  ('obj:reproductive_isolation', 'object', 'изоляция', 'репродуктивный', '', 'f', 'kb', 'world:genetics/510', 'kb', NULL),
  ('obj:mutation_bias', 'object', 'смещение', 'мутационный', '', 'n', 'kb', 'world:genetics/510', 'kb', NULL),
  ('obj:recombination_rate', 'object', 'частота', 'рекомбинационный', '', 'f', 'kb', 'world:genetics/510', 'kb', NULL),
  ('obj:selection_coefficient', 'object', 'коэффициент', 'отбор', '', 'm', 'kb', 'world:genetics/510', 'kb', NULL),
  ('obj:genetic_correlation', 'object', 'корреляция', 'генетический', '', 'f', 'kb', 'world:genetics/510', 'kb', NULL),
  ('obj:genetic_covariance', 'object', 'ковариация', 'генетический', '', 'f', 'kb', 'world:genetics/510', 'kb', NULL),
  ('obj:genetic_distance', 'object', 'расстояние', 'генетический', '', 'n', 'kb', 'world:genetics/510', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ancestral_allele', 'is_a', 'obj:allele', NULL, 1, 'kb', 'world:genetics/510', 'kb'),
  ('obj:derived_allele', 'is_a', 'obj:allele', NULL, 1, 'kb', 'world:genetics/510', 'kb'),
  ('obj:haplotype_block', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/510', 'kb'),
  ('obj:genetic_differentiation', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/510', 'kb'),
  ('obj:fixation_index', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/510', 'kb'),
  ('obj:coefficient_of_relatedness', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/510', 'kb'),
  ('obj:inclusive_fitness', 'is_a', 'obj:trait', NULL, 1, 'kb', 'world:genetics/510', 'kb'),
  ('obj:neutral_theory', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/510', 'kb'),
  ('obj:molecular_clock', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/510', 'kb'),
  ('obj:adaptive_radiation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/510', 'kb'),
  ('obj:speciation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/510', 'kb'),
  ('obj:reproductive_isolation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/510', 'kb'),
  ('obj:mutation_bias', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/510', 'kb'),
  ('obj:recombination_rate', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/510', 'kb'),
  ('obj:selection_coefficient', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/510', 'kb'),
  ('obj:genetic_correlation', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/510', 'kb'),
  ('obj:genetic_covariance', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/510', 'kb'),
  ('obj:genetic_distance', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/510', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:ancestral_allele', 1, 'essential', 'is_a', 'obj:allele', 'предковый аллель — аллель, унаследованный от общего предка до возникновения производного варианта', 'world:genetics/510'),
  ('obj:derived_allele', 1, 'essential', 'is_a', 'obj:allele', 'производный аллель — аллель, возникший из предкового аллеля вследствие изменения последовательности', 'world:genetics/510'),
  ('obj:haplotype_block', 1, 'essential', 'is_a', 'obj:notion', 'гаплотипный блок — участок хромосомы, внутри которого варианты часто наследуются совместно', 'world:genetics/510'),
  ('obj:genetic_differentiation', 1, 'essential', 'is_a', 'obj:property', 'генетическая дифференциация — различие частот генетических вариантов между популяциями', 'world:genetics/510'),
  ('obj:fixation_index', 1, 'essential', 'is_a', 'obj:property', 'индекс фиксации — мера различий генетических частот между популяциями', 'world:genetics/510'),
  ('obj:coefficient_of_relatedness', 1, 'essential', 'is_a', 'obj:property', 'коэффициент родства — доля генетического материала, которую в среднем имеют общую два родственника вследствие общего происхождения', 'world:genetics/510'),
  ('obj:inclusive_fitness', 1, 'essential', 'is_a', 'obj:trait', 'всеобъемлющая приспособленность — вклад организма в передачу генов через собственное потомство и родственников', 'world:genetics/510'),
  ('obj:neutral_theory', 1, 'essential', 'is_a', 'obj:notion', 'нейтральная теория — теория, согласно которой многие молекулярные изменения почти не влияют на приспособленность', 'world:genetics/510'),
  ('obj:molecular_clock', 1, 'essential', 'is_a', 'obj:notion', 'молекулярные часы — способ оценки времени расхождения линий по накоплению генетических изменений', 'world:genetics/510'),
  ('obj:adaptive_radiation', 1, 'essential', 'is_a', 'obj:process', 'адаптивная радиация — быстрое возникновение нескольких форм от общего предка при освоении разных экологических ниш', 'world:genetics/510'),
  ('obj:speciation', 1, 'essential', 'is_a', 'obj:process', 'видообразование — процесс возникновения новых видов из исходной эволюционной линии', 'world:genetics/510'),
  ('obj:reproductive_isolation', 1, 'essential', 'is_a', 'obj:process', 'репродуктивная изоляция — ограничение обмена генами между группами организмов при размножении', 'world:genetics/510'),
  ('obj:mutation_bias', 1, 'essential', 'is_a', 'obj:property', 'мутационное смещение — неодинаковая вероятность возникновения разных типов мутаций', 'world:genetics/510'),
  ('obj:recombination_rate', 1, 'essential', 'is_a', 'obj:property', 'рекомбинационная частота — доля потомков с новым сочетанием вариантов в исследуемом участке', 'world:genetics/510'),
  ('obj:selection_coefficient', 1, 'essential', 'is_a', 'obj:property', 'коэффициент отбора — мера относительного различия приспособленности вариантов', 'world:genetics/510'),
  ('obj:genetic_correlation', 1, 'essential', 'is_a', 'obj:property', 'генетическая корреляция — статистическая связь наследственных влияний на два признака', 'world:genetics/510'),
  ('obj:genetic_covariance', 1, 'essential', 'is_a', 'obj:property', 'генетическая ковариация — совместная изменчивость двух признаков, обусловленная генетическими различиями', 'world:genetics/510'),
  ('obj:genetic_distance', 1, 'essential', 'is_a', 'obj:property', 'генетическое расстояние — численная мера различия генетических последовательностей или частот между образцами', 'world:genetics/510');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:ancestral_allele', 2, 'fact', 'fact', '', 'Предковый аллель устанавливают сравнением с родственными группами или реконструкцией предкового состояния.', 'world:genetics/510'),
  ('obj:derived_allele', 2, 'fact', 'fact', '', 'Производный аллель может возникнуть в результате мутации.', 'world:genetics/510'),
  ('obj:haplotype_block', 2, 'fact', 'fact', '', 'Рекомбинация внутри гаплотипного блока происходит реже, чем между некоторыми блоками.', 'world:genetics/510'),
  ('obj:genetic_differentiation', 2, 'fact', 'fact', '', 'Поток генов обычно уменьшает генетическую дифференциацию популяций.', 'world:genetics/510'),
  ('obj:fixation_index', 2, 'fact', 'fact', '', 'Индекс фиксации сравнивают между популяциями или участками генома.', 'world:genetics/510'),
  ('obj:coefficient_of_relatedness', 2, 'fact', 'fact', '', 'Коэффициент родства зависит от числа общих предков и путей наследования.', 'world:genetics/510'),
  ('obj:inclusive_fitness', 2, 'fact', 'fact', '', 'Во всеобъемлющую приспособленность входят эффекты помощи родственникам.', 'world:genetics/510'),
  ('obj:neutral_theory', 2, 'fact', 'fact', '', 'Нейтральная теория не утверждает, что естественный отбор отсутствует.', 'world:genetics/510'),
  ('obj:molecular_clock', 2, 'fact', 'fact', '', 'Молекулярные часы требуют калибровки по независимым данным о времени.', 'world:genetics/510'),
  ('obj:adaptive_radiation', 2, 'fact', 'fact', '', 'Адаптивная радиация связана с различиями условий среды и конкуренции.', 'world:genetics/510'),
  ('obj:speciation', 2, 'fact', 'fact', '', 'Репродуктивная изоляция может поддерживать завершение видообразования.', 'world:genetics/510'),
  ('obj:reproductive_isolation', 2, 'fact', 'fact', '', 'Репродуктивная изоляция бывает до оплодотворения или после него.', 'world:genetics/510'),
  ('obj:mutation_bias', 2, 'fact', 'fact', '', 'Мутационное смещение может влиять на спектр генетической изменчивости.', 'world:genetics/510'),
  ('obj:recombination_rate', 2, 'fact', 'fact', '', 'Рекомбинационная частота зависит от расстояния между участками хромосомы.', 'world:genetics/510'),
  ('obj:selection_coefficient', 2, 'fact', 'fact', '', 'Коэффициент отбора используют в моделях изменения частот вариантов.', 'world:genetics/510'),
  ('obj:genetic_correlation', 2, 'fact', 'fact', '', 'Генетическая корреляция может приводить к совместному изменению признаков при отборе.', 'world:genetics/510'),
  ('obj:genetic_covariance', 2, 'fact', 'fact', '', 'Генетическая ковариация может быть положительной или отрицательной.', 'world:genetics/510'),
  ('obj:genetic_distance', 2, 'fact', 'fact', '', 'Генетическое расстояние используют для сравнения образцов и популяций.', 'world:genetics/510');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:ancestral_allele', 'world:genetics/510'),
  ('dom:science.biology.genetics', 'obj:derived_allele', 'world:genetics/510'),
  ('dom:science.biology.genetics', 'obj:haplotype_block', 'world:genetics/510'),
  ('dom:science.biology.genetics', 'obj:genetic_differentiation', 'world:genetics/510'),
  ('dom:science.biology.genetics', 'obj:fixation_index', 'world:genetics/510'),
  ('dom:science.biology.genetics', 'obj:coefficient_of_relatedness', 'world:genetics/510'),
  ('dom:science.biology.genetics', 'obj:inclusive_fitness', 'world:genetics/510'),
  ('dom:science.biology.genetics', 'obj:neutral_theory', 'world:genetics/510'),
  ('dom:science.biology.genetics', 'obj:molecular_clock', 'world:genetics/510'),
  ('dom:science.biology.genetics', 'obj:adaptive_radiation', 'world:genetics/510'),
  ('dom:science.biology.genetics', 'obj:speciation', 'world:genetics/510'),
  ('dom:science.biology.genetics', 'obj:reproductive_isolation', 'world:genetics/510'),
  ('dom:science.biology.genetics', 'obj:mutation_bias', 'world:genetics/510'),
  ('dom:science.biology.genetics', 'obj:recombination_rate', 'world:genetics/510'),
  ('dom:science.biology.genetics', 'obj:selection_coefficient', 'world:genetics/510'),
  ('dom:science.biology.genetics', 'obj:genetic_correlation', 'world:genetics/510'),
  ('dom:science.biology.genetics', 'obj:genetic_covariance', 'world:genetics/510'),
  ('dom:science.biology.genetics', 'obj:genetic_distance', 'world:genetics/510');
