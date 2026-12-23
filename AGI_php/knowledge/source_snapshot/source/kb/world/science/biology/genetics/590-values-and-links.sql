-- Генетика, задача lw-genetics-39: значения и связи для диагностических и вариационных понятий.

DELETE FROM rita_relation WHERE source = 'world:genetics/590';
DELETE FROM rita_essence WHERE source = 'world:genetics/590';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:carrier_screening', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:genetics/590', 'kb'),
  ('obj:prenatal_genetic_testing', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:genetics/590', 'kb'),
  ('obj:preimplantation_genetic_testing', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:genetics/590', 'kb'),
  ('obj:amniocentesis', 'used_for', 'act:measure', NULL, 4, 'kb', 'world:genetics/590', 'kb'),
  ('obj:chorionic_villus_sampling', 'used_for', 'act:measure', NULL, 5, 'kb', 'world:genetics/590', 'kb'),
  ('obj:microarray_genotyping', 'used_for', 'act:compare', NULL, 6, 'kb', 'world:genetics/590', 'kb'),
  ('obj:gene_knockout', 'can', 'act:design', NULL, 7, 'kb', 'world:genetics/590', 'kb'),
  ('obj:gene_knockin', 'can', 'act:design', NULL, 8, 'kb', 'world:genetics/590', 'kb'),
  ('obj:base_editing', 'can', 'act:design', NULL, 9, 'kb', 'world:genetics/590', 'kb'),
  ('obj:prime_editing', 'can', 'act:design', NULL, 10, 'kb', 'world:genetics/590', 'kb'),
  ('obj:genetic_association_study', 'used_for', 'act:compare', NULL, 11, 'kb', 'world:genetics/590', 'kb'),
  ('obj:repeat_expansion', 'has_quality', 'obj:genetic_variation', NULL, 12, 'kb', 'world:genetics/590', 'kb'),
  ('obj:tandem_repeat', 'has_quality', 'obj:genetic_variation', NULL, 13, 'kb', 'world:genetics/590', 'kb'),
  ('obj:founder_mutation', 'has_quality', 'obj:genetic_variation', NULL, 14, 'kb', 'world:genetics/590', 'kb'),
  ('obj:mosaic_variant', 'has_quality', 'obj:genetic_variation', NULL, 15, 'kb', 'world:genetics/590', 'kb'),
  ('obj:de_novo_variant', 'has_quality', 'obj:genetic_variation', NULL, 16, 'kb', 'world:genetics/590', 'kb'),
  ('obj:genetic_suppressor', 'can', 'act:control', NULL, 17, 'kb', 'world:genetics/590', 'kb'),
  ('obj:gene_knockout', 'made_of', 'obj:dna', NULL, 18, 'kb', 'world:genetics/590', 'kb'),
  ('obj:gene_knockin', 'made_of', 'obj:dna', NULL, 19, 'kb', 'world:genetics/590', 'kb'),
  ('obj:base_editing', 'made_of', 'obj:protein', NULL, 20, 'kb', 'world:genetics/590', 'kb'),
  ('obj:prime_editing', 'made_of', 'obj:protein', NULL, 21, 'kb', 'world:genetics/590', 'kb'),
  ('obj:process', 'disjoint', 'obj:genetic_variant', NULL, 22, 'kb', 'world:genetics/590', 'kb'),
  ('obj:genetic_variant', 'disjoint', 'obj:gene', NULL, 23, 'kb', 'world:genetics/590', 'kb'),
  ('obj:carrier_screening', 'used_for', 'act:learn', NULL, 24, 'kb', 'world:genetics/590', 'kb'),
  ('obj:prenatal_genetic_testing', 'used_for', 'act:learn', NULL, 25, 'kb', 'world:genetics/590', 'kb'),
  ('obj:preimplantation_genetic_testing', 'used_for', 'act:learn', NULL, 26, 'kb', 'world:genetics/590', 'kb'),
  ('obj:founder_mutation', 'used_for', 'act:compare', NULL, 27, 'kb', 'world:genetics/590', 'kb'),
  ('obj:mosaic_variant', 'used_for', 'act:compare', NULL, 28, 'kb', 'world:genetics/590', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:carrier_screening', 3, 'fact', 'fact', '', 'Носительский скрининг помогает оценить вероятность передачи рецессивного варианта потомству.', 'world:genetics/590'),
  ('obj:prenatal_genetic_testing', 3, 'fact', 'fact', '', 'Пренатальное генетическое тестирование может выявить хромосомный или последовательностный вариант до рождения.', 'world:genetics/590'),
  ('obj:preimplantation_genetic_testing', 3, 'fact', 'fact', '', 'Предимплантационное генетическое тестирование исследует клетки эмбриона до его переноса.', 'world:genetics/590'),
  ('obj:amniocentesis', 3, 'fact', 'fact', '', 'Амниоцентез получает образец околоплодной жидкости через прокол амниотической оболочки.', 'world:genetics/590'),
  ('obj:chorionic_villus_sampling', 3, 'fact', 'fact', '', 'Биопсия хориона получает клетки плаценты для генетического анализа.', 'world:genetics/590'),
  ('obj:microarray_genotyping', 3, 'fact', 'fact', '', 'Микроматричное генотипирование выявляет заранее известные варианты по связыванию с зондами.', 'world:genetics/590'),
  ('obj:gene_knockout', 3, 'fact', 'fact', '', 'Генная инактивация уменьшает или устраняет функцию выбранного гена.', 'world:genetics/590'),
  ('obj:gene_knockin', 3, 'fact', 'fact', '', 'Генная вставка добавляет выбранную последовательность в заданный участок генома.', 'world:genetics/590'),
  ('obj:base_editing', 3, 'fact', 'fact', '', 'Нуклеотидное редактирование действует на отдельное основание без разрыва обеих цепей ДНК.', 'world:genetics/590'),
  ('obj:prime_editing', 3, 'fact', 'fact', '', 'Прайм-редактирование использует направляющую РНК для задания изменения последовательности.', 'world:genetics/590'),
  ('obj:repeat_expansion', 3, 'fact', 'fact', '', 'Расширение повторов увеличивает число последовательных копий мотива ДНК.', 'world:genetics/590'),
  ('obj:tandem_repeat', 3, 'fact', 'fact', '', 'Тандемный повтор состоит из одинаковых или сходных последовательностей, расположенных подряд.', 'world:genetics/590'),
  ('obj:founder_mutation', 3, 'fact', 'fact', '', 'Основательская мутация происходит от варианта общего предка популяции.', 'world:genetics/590'),
  ('obj:mosaic_variant', 3, 'fact', 'fact', '', 'Мозаичный вариант присутствует не во всех клетках одного организма.', 'world:genetics/590'),
  ('obj:de_novo_variant', 3, 'fact', 'fact', '', 'Новый вариант отсутствует у родителей и возникает в половой клетке или после оплодотворения.', 'world:genetics/590'),
  ('obj:genetic_association_study', 3, 'fact', 'fact', '', 'Геномное ассоциативное исследование обнаруживает статистическую связь варианта с признаком.', 'world:genetics/590'),
  ('obj:genetic_suppressor', 3, 'fact', 'fact', '', 'Генетический супрессор ослабляет проявление другого генетического изменения.', 'world:genetics/590');
