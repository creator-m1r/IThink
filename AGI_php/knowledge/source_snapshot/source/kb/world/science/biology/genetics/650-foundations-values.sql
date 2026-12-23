-- Генетика, задача lw-genetics-45: значения и связи для базовых понятий наследования.
-- Метка строк — source = 'world:genetics/650'.

DELETE FROM rita_relation WHERE source = 'world:genetics/650';
DELETE FROM rita_essence WHERE source = 'world:genetics/650';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:mendelian_inheritance', 'has_part', 'obj:gene', NULL, 1, 'kb', 'world:genetics/650', 'kb'),
  ('obj:mendelian_inheritance', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:genetics/650', 'kb'),
  ('obj:law_of_segregation', 'has_part', 'obj:allele', 2, 3, 'kb', 'world:genetics/650', 'kb'),
  ('obj:law_of_segregation', 'used_for', 'act:learn', NULL, 4, 'kb', 'world:genetics/650', 'kb'),
  ('obj:law_of_independent_assortment', 'has_part', 'obj:allele', NULL, 5, 'kb', 'world:genetics/650', 'kb'),
  ('obj:law_of_independent_assortment', 'used_for', 'act:learn', NULL, 6, 'kb', 'world:genetics/650', 'kb'),
  ('obj:dominance', 'has_part', 'obj:allele', 2, 7, 'kb', 'world:genetics/650', 'kb'),
  ('obj:incomplete_dominance', 'is_a', 'obj:dominance', NULL, 8, 'kb', 'world:genetics/650', 'kb'),
  ('obj:codominance', 'is_a', 'obj:dominance', NULL, 9, 'kb', 'world:genetics/650', 'kb'),
  ('obj:gene_pool', 'has_part', 'obj:allele', NULL, 10, 'kb', 'world:genetics/650', 'kb'),
  ('obj:gene_pool', 'part_of', 'obj:population', NULL, 11, 'kb', 'world:genetics/650', 'kb'),
  ('obj:allele_frequency', 'part_of', 'obj:gene_pool', NULL, 12, 'kb', 'world:genetics/650', 'kb'),
  ('obj:allele_frequency', 'used_for', 'act:measure', NULL, 13, 'kb', 'world:genetics/650', 'kb'),
  ('obj:hardy_weinberg_equilibrium', 'part_of', 'obj:population', NULL, 14, 'kb', 'world:genetics/650', 'kb'),
  ('obj:hardy_weinberg_equilibrium', 'used_for', 'act:compare', NULL, 15, 'kb', 'world:genetics/650', 'kb'),
  ('obj:genetic_fitness', 'part_of', 'obj:phenotype', NULL, 16, 'kb', 'world:genetics/650', 'kb'),
  ('obj:genetic_fitness', 'used_for', 'act:compare', NULL, 17, 'kb', 'world:genetics/650', 'kb'),
  ('obj:quantitative_trait', 'part_of', 'obj:phenotype', NULL, 18, 'kb', 'world:genetics/650', 'kb'),
  ('obj:qualitative_trait', 'part_of', 'obj:phenotype', NULL, 19, 'kb', 'world:genetics/650', 'kb'),
  ('obj:quantitative_trait', 'disjoint', 'obj:qualitative_trait', NULL, 20, 'kb', 'world:genetics/650', 'kb'),
  ('obj:genetic_bottleneck', 'has_part', 'obj:population', NULL, 21, 'kb', 'world:genetics/650', 'kb'),
  ('obj:genetic_bottleneck', 'can', 'act:compare', NULL, 22, 'kb', 'world:genetics/650', 'kb'),
  ('obj:founder_effect', 'has_part', 'obj:population', NULL, 23, 'kb', 'world:genetics/650', 'kb'),
  ('obj:founder_effect', 'can', 'act:compare', NULL, 24, 'kb', 'world:genetics/650', 'kb'),
  ('obj:inbreeding', 'used_for', 'act:learn', NULL, 25, 'kb', 'world:genetics/650', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:mendelian_inheritance', 3, 'fact', 'fact', '', 'Менделевское наследование передаёт варианты признаков от родителей потомству.', 'world:genetics/650'),
  ('obj:law_of_segregation', 2, 'fact', 'fact', '', 'Закон расхождения разделяет парные аллели при образовании половых клеток.', 'world:genetics/650'),
  ('obj:law_of_independent_assortment', 2, 'fact', 'fact', '', 'Независимое комбинирование не действует для тесно сцепленных генов.', 'world:genetics/650'),
  ('obj:dominance', 2, 'fact', 'fact', '', 'Доминирование описывает проявление аллелей в гетерозиготе.', 'world:genetics/650'),
  ('obj:incomplete_dominance', 2, 'fact', 'fact', '', 'При неполном доминировании признак гетерозиготы промежуточен.', 'world:genetics/650'),
  ('obj:codominance', 2, 'fact', 'fact', '', 'При совместном доминировании оба аллеля проявляются в гетерозиготе.', 'world:genetics/650'),
  ('obj:gene_pool', 2, 'fact', 'fact', '', 'Генофонд популяции включает аллели всех её генов.', 'world:genetics/650'),
  ('obj:allele_frequency', 2, 'fact', 'fact', '', 'Аллельная частота показывает долю аллеля среди копий гена в популяции.', 'world:genetics/650'),
  ('obj:hardy_weinberg_equilibrium', 2, 'fact', 'fact', '', 'Равновесие Харди — Вайнберга сохраняется только при идеальных условиях модели.', 'world:genetics/650'),
  ('obj:genetic_fitness', 2, 'fact', 'fact', '', 'Генетическая приспособленность отражает относительный вклад организма в потомство.', 'world:genetics/650'),
  ('obj:quantitative_trait', 2, 'fact', 'fact', '', 'Количественный признак может принимать непрерывный ряд значений.', 'world:genetics/650'),
  ('obj:qualitative_trait', 2, 'fact', 'fact', '', 'Качественный признак относят к отдельной наблюдаемой категории.', 'world:genetics/650'),
  ('obj:genetic_bottleneck', 2, 'fact', 'fact', '', 'Генетическое сужение уменьшает разнообразие генофонда после сокращения популяции.', 'world:genetics/650'),
  ('obj:founder_effect', 2, 'fact', 'fact', '', 'Эффект основателя возникает, когда новую популяцию создаёт небольшая группа особей.', 'world:genetics/650'),
  ('obj:inbreeding', 2, 'fact', 'fact', '', 'Инбридинг повышает вероятность гомозиготности у потомства.', 'world:genetics/650');
