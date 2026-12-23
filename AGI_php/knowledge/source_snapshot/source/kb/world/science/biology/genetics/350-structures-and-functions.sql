-- Генетика, задача lw-genetics-15: значения и связи для структур и методов.
-- Метка строк — source = 'world:genetics/350'.

DELETE FROM rita_relation WHERE source = 'world:genetics/350';
DELETE FROM rita_essence WHERE source = 'world:genetics/350';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:chromatid', 'made_of', 'obj:dna', NULL, 1, 'kb', 'world:genetics/350', 'kb'),
  ('obj:sister_chromatid', 'made_of', 'obj:dna', NULL, 2, 'kb', 'world:genetics/350', 'kb'),
  ('obj:anticodon', 'has_part', 'obj:nucleotide', 3, 3, 'kb', 'world:genetics/350', 'kb'),
  ('obj:restriction_fragment', 'used_for', 'act:learn', NULL, 4, 'kb', 'world:genetics/350', 'kb'),
  ('obj:genetic_knockout', 'used_for', 'act:design', NULL, 5, 'kb', 'world:genetics/350', 'kb'),
  ('obj:genetic_knockin', 'used_for', 'act:design', NULL, 6, 'kb', 'world:genetics/350', 'kb'),
  ('obj:recombination_hotspot', 'used_for', 'act:learn', NULL, 7, 'kb', 'world:genetics/350', 'kb'),
  ('obj:structural_variant', 'has_quality', 'obj:genetic_variation', NULL, 8, 'kb', 'world:genetics/350', 'kb'),
  ('obj:genetic_barcode', 'used_for', 'act:compare', NULL, 9, 'kb', 'world:genetics/350', 'kb'),
  ('obj:pedigree_analysis', 'can', 'act:reason', NULL, 10, 'kb', 'world:genetics/350', 'kb'),
  ('obj:gel_electrophoresis', 'used_for', 'act:measure', NULL, 11, 'kb', 'world:genetics/350', 'kb'),
  ('obj:dna_microarray', 'used_for', 'act:measure', NULL, 12, 'kb', 'world:genetics/350', 'kb'),
  ('obj:crispr_cas_system', 'used_for', 'act:design', NULL, 13, 'kb', 'world:genetics/350', 'kb'),
  ('obj:dna_ligase', 'used_for', 'act:learn', NULL, 14, 'kb', 'world:genetics/350', 'kb'),
  ('obj:homologous_chromosome', 'has_quality', 'obj:heredity', NULL, 15, 'kb', 'world:genetics/350', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:sister_chromatid', 3, 'fact', 'fact', '', 'Сестринские хроматиды обычно имеют почти одинаковую последовательность ДНК.', 'world:genetics/350'),
  ('obj:restriction_fragment', 3, 'fact', 'fact', '', 'Рестрикционный фрагмент имеет концы, образованные разрезанием ДНК рестрикционным ферментом.', 'world:genetics/350'),
  ('obj:genetic_knockout', 3, 'fact', 'fact', '', 'Генетическая инактивация уменьшает или устраняет функцию выбранного гена.', 'world:genetics/350'),
  ('obj:genetic_knockin', 3, 'fact', 'fact', '', 'Генетическая вставка добавляет заданную последовательность в выбранный участок генома.', 'world:genetics/350'),
  ('obj:recombination_hotspot', 3, 'fact', 'fact', '', 'В горячем рекомбинационном участке рекомбинация происходит чаще, чем в соседних участках.', 'world:genetics/350'),
  ('obj:structural_variant', 3, 'fact', 'fact', '', 'Структурный вариант может менять число копий или порядок крупных участков генома.', 'world:genetics/350'),
  ('obj:genetic_barcode', 3, 'fact', 'fact', '', 'Генетический штрихкод должен отличаться между сравниваемыми образцами.', 'world:genetics/350'),
  ('obj:pedigree_analysis', 3, 'fact', 'fact', '', 'Родословный анализ сопоставляет проявление признака у родственников разных поколений.', 'world:genetics/350'),
  ('obj:gel_electrophoresis', 3, 'fact', 'fact', '', 'Гелевый электрофорез разделяет фрагменты ДНК по размеру и электрической подвижности.', 'world:genetics/350'),
  ('obj:dna_microarray', 3, 'fact', 'fact', '', 'ДНК-микроматрица позволяет одновременно сравнивать связывание множества последовательностей.', 'world:genetics/350'),
  ('obj:crispr_cas_system', 3, 'fact', 'fact', '', 'Система КРИСПР-Кас может направленно разрезать выбранный участок нуклеиновой кислоты.', 'world:genetics/350'),
  ('obj:dna_ligase', 3, 'fact', 'fact', '', 'ДНК-лигаза замыкает разрыв между соседними фрагментами цепи ДНК.', 'world:genetics/350'),
  ('obj:homologous_chromosome', 3, 'fact', 'fact', '', 'Гомологичные хромосомы несут гены в соответствующих участках, но могут иметь разные аллели.', 'world:genetics/350'),
  ('obj:chromatid', 3, 'fact', 'fact', '', 'Хроматида становится самостоятельной хромосомой после разделения сестринских хроматид.', 'world:genetics/350'),
  ('obj:anticodon', 3, 'fact', 'fact', '', 'Антикодон транспортной РНК связывается с комплементарным кодоном матричной РНК.', 'world:genetics/350');
