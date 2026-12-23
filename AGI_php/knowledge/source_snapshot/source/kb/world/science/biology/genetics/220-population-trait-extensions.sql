-- Генетика, задача 220: дополнительные понятия популяционной и количественной генетики.
-- Метка строк — source = 'world:genetics/220'.

DELETE FROM rita_concept WHERE source = 'world:genetics/220';
DELETE FROM rita_relation WHERE source = 'world:genetics/220';
DELETE FROM rita_essence WHERE source = 'world:genetics/220';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/220';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:heterozygosity', 'object', 'состояние', 'гетерозиготный', '', 'n', 'kb', 'world:genetics/220', 'kb', NULL),
  ('obj:homozygosity', 'object', 'состояние', 'гомозиготный', '', 'n', 'kb', 'world:genetics/220', 'kb', NULL),
  ('obj:genetic_variance', 'object', 'изменчивость', 'генетический', '', 'f', 'kb', 'world:genetics/220', 'kb', NULL),
  ('obj:phenotypic_variance', 'object', 'изменчивость', 'фенотипический', '', 'f', 'kb', 'world:genetics/220', 'kb', NULL),
  ('obj:heritability', 'object', 'доля', 'наследственный', '', 'f', 'kb', 'world:genetics/220', 'kb', NULL),
  ('obj:reaction_norm', 'object', 'норма', 'реакция', '', 'f', 'kb', 'world:genetics/220', 'kb', NULL),
  ('obj:genotype_environment_interaction', 'object', 'взаимодействие', 'генотип-среда', '', 'n', 'kb', 'world:genetics/220', 'kb', NULL),
  ('obj:assortative_mating', 'object', 'скрещивание', 'ассортативный', '', 'n', 'kb', 'world:genetics/220', 'kb', NULL),
  ('obj:population_bottleneck', 'object', 'сокращение', 'популяционный', '', 'n', 'kb', 'world:genetics/220', 'kb', NULL),
  ('obj:balancing_selection', 'object', 'отбор', 'поддерживающий', '', 'm', 'kb', 'world:genetics/220', 'kb', NULL),
  ('obj:directional_selection', 'object', 'отбор', 'направляющий', '', 'm', 'kb', 'world:genetics/220', 'kb', NULL),
  ('obj:stabilizing_selection', 'object', 'отбор', 'стабилизирующий', '', 'm', 'kb', 'world:genetics/220', 'kb', NULL),
  ('obj:disruptive_selection', 'object', 'отбор', 'разрывающий', '', 'm', 'kb', 'world:genetics/220', 'kb', NULL),
  ('obj:sexual_selection', 'object', 'отбор', 'половой', '', 'm', 'kb', 'world:genetics/220', 'kb', NULL),
  ('obj:kin_selection', 'object', 'отбор', 'родственный', '', 'm', 'kb', 'world:genetics/220', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:heterozygosity', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/220', 'kb'),
  ('obj:homozygosity', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/220', 'kb'),
  ('obj:genetic_variance', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/220', 'kb'),
  ('obj:phenotypic_variance', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/220', 'kb'),
  ('obj:heritability', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/220', 'kb'),
  ('obj:reaction_norm', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/220', 'kb'),
  ('obj:genotype_environment_interaction', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/220', 'kb'),
  ('obj:assortative_mating', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/220', 'kb'),
  ('obj:population_bottleneck', 'is_a', 'obj:genetic_drift', NULL, 1, 'kb', 'world:genetics/220', 'kb'),
  ('obj:balancing_selection', 'is_a', 'obj:selection', NULL, 1, 'kb', 'world:genetics/220', 'kb'),
  ('obj:directional_selection', 'is_a', 'obj:selection', NULL, 1, 'kb', 'world:genetics/220', 'kb'),
  ('obj:stabilizing_selection', 'is_a', 'obj:selection', NULL, 1, 'kb', 'world:genetics/220', 'kb'),
  ('obj:disruptive_selection', 'is_a', 'obj:selection', NULL, 1, 'kb', 'world:genetics/220', 'kb'),
  ('obj:sexual_selection', 'is_a', 'obj:selection', NULL, 1, 'kb', 'world:genetics/220', 'kb'),
  ('obj:kin_selection', 'is_a', 'obj:selection', NULL, 1, 'kb', 'world:genetics/220', 'kb'),
  ('obj:genotype_environment_interaction', 'has_part', 'obj:genotype', NULL, 1, 'kb', 'world:genetics/220', 'kb'),
  ('obj:genotype_environment_interaction', 'has_part', 'obj:phenotype', NULL, 2, 'kb', 'world:genetics/220', 'kb'),
  ('obj:reaction_norm', 'has_part', 'obj:genotype', NULL, 1, 'kb', 'world:genetics/220', 'kb'),
  ('obj:reaction_norm', 'has_part', 'obj:phenotype', NULL, 2, 'kb', 'world:genetics/220', 'kb'),
  ('obj:genetic_variance', 'part_of', 'obj:genotype', NULL, 1, 'kb', 'world:genetics/220', 'kb'),
  ('obj:phenotypic_variance', 'part_of', 'obj:phenotype', NULL, 1, 'kb', 'world:genetics/220', 'kb'),
  ('obj:assortative_mating', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:genetics/220', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:heterozygosity', 1, 'essential', 'is_a', 'obj:property', 'гетерозиготное состояние — свойство популяции или генотипа, связанное с наличием разных аллелей в паре локусов', 'world:genetics/220'),
  ('obj:homozygosity', 1, 'essential', 'is_a', 'obj:property', 'гомозиготное состояние — свойство генотипа, связанное с наличием одинаковых аллелей в паре локусов', 'world:genetics/220'),
  ('obj:genetic_variance', 1, 'essential', 'is_a', 'obj:property', 'генетическая изменчивость — различия наследственного материала между особями популяции', 'world:genetics/220'),
  ('obj:phenotypic_variance', 1, 'essential', 'is_a', 'obj:property', 'фенотипическая изменчивость — различия наблюдаемых признаков между особями популяции', 'world:genetics/220'),
  ('obj:heritability', 1, 'essential', 'is_a', 'obj:property', 'наследственная доля — доля различий признака в популяции, связанная с генетическими различиями', 'world:genetics/220'),
  ('obj:reaction_norm', 1, 'essential', 'is_a', 'obj:notion', 'реакция норма — ряд значений признака одного генотипа в разных условиях среды', 'world:genetics/220'),
  ('obj:genotype_environment_interaction', 1, 'essential', 'is_a', 'obj:notion', 'генотип-среда взаимодействие — различие ответов генотипов на изменение условий среды', 'world:genetics/220'),
  ('obj:assortative_mating', 1, 'essential', 'is_a', 'obj:process', 'ассортативное скрещивание — неслучайный выбор партнёров по сходству или различию признаков', 'world:genetics/220'),
  ('obj:population_bottleneck', 1, 'essential', 'is_a', 'obj:genetic_drift', 'популяционное сокращение — резкое уменьшение численности популяции, случайно меняющее частоты аллелей', 'world:genetics/220'),
  ('obj:balancing_selection', 1, 'essential', 'is_a', 'obj:selection', 'поддерживающий отбор — отбор, сохраняющий в популяции несколько вариантов признака', 'world:genetics/220'),
  ('obj:directional_selection', 1, 'essential', 'is_a', 'obj:selection', 'направляющий отбор — отбор, смещающий среднее значение признака в одну сторону', 'world:genetics/220'),
  ('obj:stabilizing_selection', 1, 'essential', 'is_a', 'obj:selection', 'стабилизирующий отбор — отбор, сохраняющий промежуточные значения признака и уменьшающий крайние', 'world:genetics/220'),
  ('obj:disruptive_selection', 1, 'essential', 'is_a', 'obj:selection', 'разрывающий отбор — отбор, благоприятствующий крайним значениям признака сильнее промежуточных', 'world:genetics/220'),
  ('obj:sexual_selection', 1, 'essential', 'is_a', 'obj:selection', 'половой отбор — отбор, связанный с различиями в успехе спаривания и выборе партнёра', 'world:genetics/220'),
  ('obj:kin_selection', 1, 'essential', 'is_a', 'obj:selection', 'родственный отбор — отбор признаков, повышающих передачу общих генов через родственников', 'world:genetics/220');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:heterozygosity', 2, 'fact', 'fact', '', 'Гетерозиготное состояние обычно оценивают по доле локусов с разными аллелями.', 'world:genetics/220'),
  ('obj:homozygosity', 2, 'fact', 'fact', '', 'Гомозиготное состояние повышается при близкородственном скрещивании.', 'world:genetics/220'),
  ('obj:genetic_variance', 2, 'fact', 'fact', '', 'Генетическая изменчивость может обеспечивать различия признаков между особями.', 'world:genetics/220'),
  ('obj:phenotypic_variance', 2, 'fact', 'fact', '', 'Фенотипическая изменчивость зависит от генетических различий и условий среды.', 'world:genetics/220'),
  ('obj:heritability', 2, 'fact', 'fact', '', 'Наследственная доля относится к различиям в популяции, а не к неизменности признака у отдельной особи.', 'world:genetics/220'),
  ('obj:reaction_norm', 2, 'fact', 'fact', '', 'Реакция норма показывает, что один генотип может давать разные фенотипы в разных условиях среды.', 'world:genetics/220'),
  ('obj:genotype_environment_interaction', 2, 'fact', 'fact', '', 'При взаимодействии генотипа и среды разные генотипы по-разному отвечают на одинаковое изменение условий.', 'world:genetics/220'),
  ('obj:assortative_mating', 2, 'fact', 'fact', '', 'Ассортативное скрещивание изменяет сочетания генотипов в потомстве.', 'world:genetics/220'),
  ('obj:population_bottleneck', 2, 'fact', 'fact', '', 'Популяционное сокращение может уменьшить генетическое разнообразие оставшейся популяции.', 'world:genetics/220'),
  ('obj:balancing_selection', 2, 'fact', 'fact', '', 'Поддерживающий отбор может сохранять несколько аллелей в популяции.', 'world:genetics/220'),
  ('obj:directional_selection', 2, 'fact', 'fact', '', 'Направляющий отбор изменяет частоты аллелей, связанных с преимущественным признаком.', 'world:genetics/220'),
  ('obj:stabilizing_selection', 2, 'fact', 'fact', '', 'Стабилизирующий отбор уменьшает долю крайних вариантов признака.', 'world:genetics/220'),
  ('obj:disruptive_selection', 2, 'fact', 'fact', '', 'Разрывающий отбор может увеличить различия между крайними вариантами признака.', 'world:genetics/220'),
  ('obj:sexual_selection', 2, 'fact', 'fact', '', 'Половой отбор может поддерживать признаки, повышающие успех спаривания.', 'world:genetics/220'),
  ('obj:kin_selection', 2, 'fact', 'fact', '', 'Родственный отбор учитывает передачу общих генов через родственников.', 'world:genetics/220');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:heterozygosity', 'world:genetics/220'),
  ('dom:science.biology.genetics', 'obj:homozygosity', 'world:genetics/220'),
  ('dom:science.biology.genetics', 'obj:genetic_variance', 'world:genetics/220'),
  ('dom:science.biology.genetics', 'obj:phenotypic_variance', 'world:genetics/220'),
  ('dom:science.biology.genetics', 'obj:heritability', 'world:genetics/220'),
  ('dom:science.biology.genetics', 'obj:reaction_norm', 'world:genetics/220'),
  ('dom:science.biology.genetics', 'obj:genotype_environment_interaction', 'world:genetics/220'),
  ('dom:science.biology.genetics', 'obj:assortative_mating', 'world:genetics/220'),
  ('dom:science.biology.genetics', 'obj:population_bottleneck', 'world:genetics/220'),
  ('dom:science.biology.genetics', 'obj:balancing_selection', 'world:genetics/220'),
  ('dom:science.biology.genetics', 'obj:directional_selection', 'world:genetics/220'),
  ('dom:science.biology.genetics', 'obj:stabilizing_selection', 'world:genetics/220'),
  ('dom:science.biology.genetics', 'obj:disruptive_selection', 'world:genetics/220'),
  ('dom:science.biology.genetics', 'obj:sexual_selection', 'world:genetics/220'),
  ('dom:science.biology.genetics', 'obj:kin_selection', 'world:genetics/220');
