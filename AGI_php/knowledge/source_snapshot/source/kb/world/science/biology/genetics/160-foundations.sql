-- Генетика, раунд 20, задача 1: новые базовые понятия дисциплины.
-- Метка строк — source = 'world:genetics/160'. Событий, истории и числовых параметров нет.
-- Источники: Campbell Biology, 12th ed., разделы «Mendel and the Gene Idea» и
-- «Population Genetics»; OpenStax Biology 2e, разделы «Mendel's Experiments» и
-- «Population and Evolutionary Genetics»; Большая российская энциклопедия, статьи
-- «Генетика популяций», «Генетический полиморфизм» и «Инбридинг».

DELETE FROM rita_concept WHERE source = 'world:genetics/160';
DELETE FROM rita_relation WHERE source = 'world:genetics/160';
DELETE FROM rita_essence WHERE source = 'world:genetics/160';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/160';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:mendelian_inheritance', 'object', 'наследование', 'менделевский', '', 'n', 'kb', 'world:genetics/160', 'kb', NULL),
  ('obj:law_of_segregation', 'object', 'закон', '', 'расхождение:gen_sg', 'm', 'kb', 'world:genetics/160', 'kb', NULL),
  ('obj:law_of_independent_assortment', 'object', 'комбинирование', 'независимый', '', 'n', 'kb', 'world:genetics/160', 'kb', NULL),
  ('obj:dominance', 'object', 'доминирование', '', '', 'n', 'kb', 'world:genetics/160', 'kb', NULL),
  ('obj:incomplete_dominance', 'object', 'доминирование', 'неполный', '', 'n', 'kb', 'world:genetics/160', 'kb', NULL),
  ('obj:codominance', 'object', 'доминирование', 'совместный', '', 'n', 'kb', 'world:genetics/160', 'kb', NULL),
  ('obj:gene_pool', 'object', 'генофонд', '', '', 'm', 'kb', 'world:genetics/160', 'kb', NULL),
  ('obj:allele_frequency', 'object', 'частота', 'аллельный', '', 'f', 'kb', 'world:genetics/160', 'kb', NULL),
  ('obj:hardy_weinberg_equilibrium', 'object', 'равновесие', '', 'Харди — Вайнберг:gen_sg', 'n', 'kb', 'world:genetics/160', 'kb', NULL),
  ('obj:genetic_fitness', 'object', 'приспособленность', 'генетический', '', 'f', 'kb', 'world:genetics/160', 'kb', NULL),
  ('obj:quantitative_trait', 'object', 'признак', 'количественный', '', 'm', 'kb', 'world:genetics/160', 'kb', NULL),
  ('obj:qualitative_trait', 'object', 'признак', 'качественный', '', 'm', 'kb', 'world:genetics/160', 'kb', NULL),
  ('obj:genetic_bottleneck', 'object', 'сужение', 'генетический', '', 'n', 'kb', 'world:genetics/160', 'kb', NULL),
  ('obj:founder_effect', 'object', 'эффект', '', 'основатель:gen_sg', 'm', 'kb', 'world:genetics/160', 'kb', NULL),
  ('obj:inbreeding', 'object', 'инбридинг', '', '', 'm', 'kb', 'world:genetics/160', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:mendelian_inheritance', 'is_a', 'obj:heredity', NULL, 1, 'kb', 'world:genetics/160', 'kb'),
  ('obj:law_of_segregation', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/160', 'kb'),
  ('obj:law_of_independent_assortment', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/160', 'kb'),
  ('obj:dominance', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/160', 'kb'),
  ('obj:incomplete_dominance', 'is_a', 'obj:dominance', NULL, 1, 'kb', 'world:genetics/160', 'kb'),
  ('obj:codominance', 'is_a', 'obj:dominance', NULL, 1, 'kb', 'world:genetics/160', 'kb'),
  ('obj:gene_pool', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/160', 'kb'),
  ('obj:allele_frequency', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/160', 'kb'),
  ('obj:hardy_weinberg_equilibrium', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/160', 'kb'),
  ('obj:genetic_fitness', 'is_a', 'obj:trait', NULL, 1, 'kb', 'world:genetics/160', 'kb'),
  ('obj:quantitative_trait', 'is_a', 'obj:trait', NULL, 1, 'kb', 'world:genetics/160', 'kb'),
  ('obj:qualitative_trait', 'is_a', 'obj:trait', NULL, 1, 'kb', 'world:genetics/160', 'kb'),
  ('obj:genetic_bottleneck', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/160', 'kb'),
  ('obj:founder_effect', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/160', 'kb'),
  ('obj:inbreeding', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/160', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:mendelian_inheritance', 1, 'essential', 'is_a', 'obj:heredity', 'менделевское наследование — наследование признаков по закономерностям, установленным Грегором Менделем для отдельных пар альтернативных признаков', 'world:genetics/160'),
  ('obj:mendelian_inheritance', 2, 'fact', 'fact', '', 'Менделевские закономерности лучше всего проявляются при рассмотрении генов, расположенных на разных хромосомах или далеко друг от друга.', 'world:genetics/160'),
  ('obj:law_of_segregation', 1, 'essential', 'is_a', 'obj:notion', 'закон расхождения — правило, согласно которому парные аллели расходятся в разные половые клетки при их образовании', 'world:genetics/160'),
  ('obj:law_of_independent_assortment', 1, 'essential', 'is_a', 'obj:notion', 'независимое комбинирование — правило, согласно которому пары аллелей разных генов распределяются в половые клетки независимо при отсутствии сцепления', 'world:genetics/160'),
  ('obj:dominance', 1, 'essential', 'is_a', 'obj:notion', 'доминирование — взаимодействие аллелей, при котором один аллель определяет признак в гетерозиготе сильнее другого', 'world:genetics/160'),
  ('obj:incomplete_dominance', 1, 'essential', 'is_a', 'obj:dominance', 'неполное доминирование — взаимодействие аллелей, при котором признак гетерозиготы занимает промежуточное положение между признаками гомозигот', 'world:genetics/160'),
  ('obj:codominance', 1, 'essential', 'is_a', 'obj:dominance', 'совместное доминирование — взаимодействие аллелей, при котором оба аллеля проявляются в гетерозиготе одновременно', 'world:genetics/160'),
  ('obj:gene_pool', 1, 'essential', 'is_a', 'obj:notion', 'генофонд — совокупность всех аллелей генов популяции', 'world:genetics/160'),
  ('obj:allele_frequency', 1, 'essential', 'is_a', 'obj:notion', 'аллельная частота — доля определённого аллеля среди всех аллелей данного гена в популяции', 'world:genetics/160'),
  ('obj:hardy_weinberg_equilibrium', 1, 'essential', 'is_a', 'obj:notion', 'равновесие Харди — Вайнберга — состояние популяции, в котором частоты аллелей и генотипов не меняются от поколения к поколению при заданных идеальных условиях', 'world:genetics/160'),
  ('obj:genetic_fitness', 1, 'essential', 'is_a', 'obj:trait', 'генетическая приспособленность — относительный вклад организма в следующее поколение через выживание и размножение', 'world:genetics/160'),
  ('obj:quantitative_trait', 1, 'essential', 'is_a', 'obj:trait', 'количественный признак — признак, значение которого выражается числом и обычно зависит от многих генов и среды', 'world:genetics/160'),
  ('obj:qualitative_trait', 1, 'essential', 'is_a', 'obj:trait', 'качественный признак — признак, который описывают отдельными категориями, а не непрерывной числовой шкалой', 'world:genetics/160'),
  ('obj:genetic_bottleneck', 1, 'essential', 'is_a', 'obj:process', 'генетическое сужение — случайное изменение состава генофонда после резкого уменьшения численности популяции', 'world:genetics/160'),
  ('obj:founder_effect', 1, 'essential', 'is_a', 'obj:process', 'эффект основателя — изменение частот аллелей в новой популяции, возникшей от небольшого числа особей', 'world:genetics/160'),
  ('obj:inbreeding', 1, 'essential', 'is_a', 'obj:process', 'инбридинг — скрещивание близкородственных организмов, повышающее вероятность встречи одинаковых аллелей', 'world:genetics/160');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:mendelian_inheritance', 'world:genetics/160'),
  ('dom:science.biology.genetics', 'obj:law_of_segregation', 'world:genetics/160'),
  ('dom:science.biology.genetics', 'obj:law_of_independent_assortment', 'world:genetics/160'),
  ('dom:science.biology.genetics', 'obj:dominance', 'world:genetics/160'),
  ('dom:science.biology.genetics', 'obj:incomplete_dominance', 'world:genetics/160'),
  ('dom:science.biology.genetics', 'obj:codominance', 'world:genetics/160'),
  ('dom:science.biology.genetics', 'obj:gene_pool', 'world:genetics/160'),
  ('dom:science.biology.genetics', 'obj:allele_frequency', 'world:genetics/160'),
  ('dom:science.biology.genetics', 'obj:hardy_weinberg_equilibrium', 'world:genetics/160'),
  ('dom:science.biology.genetics', 'obj:genetic_fitness', 'world:genetics/160'),
  ('dom:science.biology.genetics', 'obj:quantitative_trait', 'world:genetics/160'),
  ('dom:science.biology.genetics', 'obj:qualitative_trait', 'world:genetics/160'),
  ('dom:science.biology.genetics', 'obj:genetic_bottleneck', 'world:genetics/160'),
  ('dom:science.biology.genetics', 'obj:founder_effect', 'world:genetics/160'),
  ('dom:science.biology.genetics', 'obj:inbreeding', 'world:genetics/160');
