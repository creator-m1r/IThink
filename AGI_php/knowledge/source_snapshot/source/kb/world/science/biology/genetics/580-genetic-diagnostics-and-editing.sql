-- Генетика, задача lw-genetics-38: диагностические методы, варианты и редактирование.
-- Источники: NHGRI Talking Glossary of Genomic and Genetic Terms; MedlinePlus Genetics; Nature Reviews Genetics.

DELETE FROM rita_concept WHERE source = 'world:genetics/580';
DELETE FROM rita_relation WHERE source = 'world:genetics/580';
DELETE FROM rita_essence WHERE source = 'world:genetics/580';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/580';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:genetics/580';
DELETE FROM rita_lemma_cand WHERE source = 'world:genetics/580';

REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('амниоцентез', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:genetics/580', 'kb'),
  ('генотипирование', 'NOUN', 'noun_n', 'n', 0, 'confirmed', 'world:genetics/580', 'kb'),
  ('супрессор', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:genetics/580', 'kb'),
  ('основательский', 'ADJ', 'adj_full', NULL, NULL, 'confirmed', 'world:genetics/580', 'kb');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('основательский', 'prep_sg_f', 'основательской', 'world:genetics/580');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:carrier_screening', 'object', 'скрининг', 'носительский', '', 'm', 'kb', 'world:genetics/580', 'kb', NULL),
  ('obj:prenatal_genetic_testing', 'object', 'тестирование', 'пренатальный генетический', '', 'n', 'kb', 'world:genetics/580', 'kb', NULL),
  ('obj:preimplantation_genetic_testing', 'object', 'тестирование', 'предимплантационный генетический', '', 'n', 'kb', 'world:genetics/580', 'kb', NULL),
  ('obj:amniocentesis', 'object', 'амниоцентез', '', '', 'm', 'kb', 'world:genetics/580', 'kb', NULL),
  ('obj:chorionic_villus_sampling', 'object', 'биопсия', 'хориона', '', 'f', 'kb', 'world:genetics/580', 'kb', NULL),
  ('obj:microarray_genotyping', 'object', 'генотипирование', 'микроматричный', '', 'n', 'kb', 'world:genetics/580', 'kb', NULL),
  ('obj:repeat_expansion', 'object', 'расширение', 'повторный', '', 'n', 'kb', 'world:genetics/580', 'kb', NULL),
  ('obj:tandem_repeat', 'object', 'повтор', 'тандемный', '', 'm', 'kb', 'world:genetics/580', 'kb', NULL),
  ('obj:gene_knockout', 'object', 'инактивация', 'генный', '', 'f', 'kb', 'world:genetics/580', 'kb', NULL),
  ('obj:gene_knockin', 'object', 'вставка', 'генная', '', 'f', 'kb', 'world:genetics/580', 'kb', NULL),
  ('obj:base_editing', 'object', 'редактирование', 'нуклеотидный', '', 'n', 'kb', 'world:genetics/580', 'kb', NULL),
  ('obj:prime_editing', 'object', 'редактирование', 'прайм', '', 'n', 'kb', 'world:genetics/580', 'kb', NULL),
  ('obj:founder_mutation', 'object', 'мутация', 'основательский', '', 'f', 'kb', 'world:genetics/580', 'kb', NULL),
  ('obj:mosaic_variant', 'object', 'вариант', 'мозаичный', '', 'm', 'kb', 'world:genetics/580', 'kb', NULL),
  ('obj:de_novo_variant', 'object', 'вариант', 'новый', '', 'm', 'kb', 'world:genetics/580', 'kb', NULL),
  ('obj:genetic_association_study', 'object', 'исследование', 'геномное ассоциативное', '', 'n', 'kb', 'world:genetics/580', 'kb', NULL),
  ('obj:genetic_suppressor', 'object', 'супрессор', 'генетический', '', 'm', 'kb', 'world:genetics/580', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:carrier_screening', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/580', 'kb'),
  ('obj:prenatal_genetic_testing', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/580', 'kb'),
  ('obj:preimplantation_genetic_testing', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/580', 'kb'),
  ('obj:amniocentesis', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/580', 'kb'),
  ('obj:chorionic_villus_sampling', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/580', 'kb'),
  ('obj:microarray_genotyping', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/580', 'kb'),
  ('obj:repeat_expansion', 'is_a', 'obj:genetic_variant', NULL, 1, 'kb', 'world:genetics/580', 'kb'),
  ('obj:tandem_repeat', 'is_a', 'obj:genetic_variant', NULL, 1, 'kb', 'world:genetics/580', 'kb'),
  ('obj:gene_knockout', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/580', 'kb'),
  ('obj:gene_knockin', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/580', 'kb'),
  ('obj:base_editing', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/580', 'kb'),
  ('obj:prime_editing', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/580', 'kb'),
  ('obj:founder_mutation', 'is_a', 'obj:genetic_variant', NULL, 1, 'kb', 'world:genetics/580', 'kb'),
  ('obj:mosaic_variant', 'is_a', 'obj:genetic_variant', NULL, 1, 'kb', 'world:genetics/580', 'kb'),
  ('obj:de_novo_variant', 'is_a', 'obj:genetic_variant', NULL, 1, 'kb', 'world:genetics/580', 'kb'),
  ('obj:genetic_association_study', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/580', 'kb'),
  ('obj:genetic_suppressor', 'is_a', 'obj:gene', NULL, 1, 'kb', 'world:genetics/580', 'kb'),
  ('obj:prenatal_genetic_testing', 'part_of', 'obj:genetic_testing', NULL, 2, 'kb', 'world:genetics/580', 'kb'),
  ('obj:carrier_screening', 'part_of', 'obj:genetic_screening', NULL, 2, 'kb', 'world:genetics/580', 'kb'),
  ('obj:microarray_genotyping', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:genetics/580', 'kb'),
  ('obj:genetic_association_study', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:genetics/580', 'kb'),
  ('obj:gene_knockout', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:genetics/580', 'kb'),
  ('obj:gene_knockin', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:genetics/580', 'kb'),
  ('obj:base_editing', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:genetics/580', 'kb'),
  ('obj:prime_editing', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:genetics/580', 'kb'),
  ('obj:repeat_expansion', 'part_of', 'obj:genetic_variation', NULL, 2, 'kb', 'world:genetics/580', 'kb'),
  ('obj:tandem_repeat', 'part_of', 'obj:dna', NULL, 2, 'kb', 'world:genetics/580', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:carrier_screening', 1, 'essential', 'is_a', 'obj:process', 'носительский скрининг — генетическое исследование человека без признаков состояния для выявления у него рецессивного варианта', 'world:genetics/580'),
  ('obj:prenatal_genetic_testing', 1, 'essential', 'is_a', 'obj:process', 'пренатальное генетическое тестирование — генетическое исследование развивающегося плода до рождения', 'world:genetics/580'),
  ('obj:preimplantation_genetic_testing', 1, 'essential', 'is_a', 'obj:process', 'предимплантационное генетическое тестирование — исследование клеток эмбриона до его переноса в матку', 'world:genetics/580'),
  ('obj:amniocentesis', 1, 'essential', 'is_a', 'obj:process', 'амниоцентез — медицинская процедура получения образца околоплодной жидкости для исследования', 'world:genetics/580'),
  ('obj:chorionic_villus_sampling', 1, 'essential', 'is_a', 'obj:process', 'биопсия хориона — медицинская процедура получения клеток хориона для генетического исследования', 'world:genetics/580'),
  ('obj:microarray_genotyping', 1, 'essential', 'is_a', 'obj:process', 'микроматричное генотипирование — метод одновременного определения множества известных вариантов ДНК', 'world:genetics/580'),
  ('obj:repeat_expansion', 1, 'essential', 'is_a', 'obj:genetic_variant', 'повторное расширение — генетический вариант, при котором число повторов последовательности ДНК увеличивается', 'world:genetics/580'),
  ('obj:tandem_repeat', 1, 'essential', 'is_a', 'obj:genetic_variant', 'тандемный повтор — повторяющаяся последовательность ДНК с копиями, расположенными подряд', 'world:genetics/580'),
  ('obj:gene_knockout', 1, 'essential', 'is_a', 'obj:process', 'генная инактивация — процесс преднамеренного выключения функции выбранного гена', 'world:genetics/580'),
  ('obj:gene_knockin', 1, 'essential', 'is_a', 'obj:process', 'генная вставка — процесс преднамеренного введения выбранной последовательности в геном', 'world:genetics/580'),
  ('obj:base_editing', 1, 'essential', 'is_a', 'obj:process', 'нуклеотидное редактирование — процесс замены отдельного основания ДНК без разрыва обеих цепей', 'world:genetics/580'),
  ('obj:prime_editing', 1, 'essential', 'is_a', 'obj:process', 'прайм-редактирование — метод внесения заданных замен или небольших вставок в ДНК с помощью направляющей РНК и модифицированной полимеразы', 'world:genetics/580'),
  ('obj:founder_mutation', 1, 'essential', 'is_a', 'obj:genetic_variant', 'основательская мутация — вариант, унаследованный от общего предка и распространённый в его потомках', 'world:genetics/580'),
  ('obj:mosaic_variant', 1, 'essential', 'is_a', 'obj:genetic_variant', 'мозаичный вариант — генетический вариант, присутствующий только в части клеток организма', 'world:genetics/580'),
  ('obj:de_novo_variant', 1, 'essential', 'is_a', 'obj:genetic_variant', 'новый вариант — генетический вариант, возникший впервые у человека или в его половой клетке и отсутствующий у родителей', 'world:genetics/580'),
  ('obj:genetic_association_study', 1, 'essential', 'is_a', 'obj:process', 'геномное ассоциативное исследование — исследование связи вариантов генома с различиями признака в группе людей', 'world:genetics/580'),
  ('obj:genetic_suppressor', 1, 'essential', 'is_a', 'obj:gene', 'генетический супрессор — ген, продукт которого ослабляет проявление другого генетического изменения', 'world:genetics/580');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:carrier_screening', 2, 'fact', 'fact', '', 'Носительский скрининг может выявить рецессивный вариант у человека без проявления состояния.', 'world:genetics/580'),
  ('obj:prenatal_genetic_testing', 2, 'fact', 'fact', '', 'Пренатальное генетическое тестирование проводят по образцу плода или плаценты.', 'world:genetics/580'),
  ('obj:preimplantation_genetic_testing', 2, 'fact', 'fact', '', 'Предимплантационное генетическое тестирование выполняют до переноса эмбриона.', 'world:genetics/580'),
  ('obj:amniocentesis', 2, 'fact', 'fact', '', 'При амниоцентезе получают околоплодную жидкость для лабораторного анализа.', 'world:genetics/580'),
  ('obj:chorionic_villus_sampling', 2, 'fact', 'fact', '', 'Биопсия хориона позволяет исследовать клетки плаценты.', 'world:genetics/580'),
  ('obj:microarray_genotyping', 2, 'fact', 'fact', '', 'Микроматричное генотипирование одновременно проверяет множество участков генома.', 'world:genetics/580'),
  ('obj:repeat_expansion', 2, 'fact', 'fact', '', 'Расширение повторов может нарушать работу гена.', 'world:genetics/580'),
  ('obj:tandem_repeat', 2, 'fact', 'fact', '', 'Тандемные повторы различаются числом копий у разных людей.', 'world:genetics/580'),
  ('obj:gene_knockout', 2, 'fact', 'fact', '', 'Генную инактивацию используют для изучения функции гена.', 'world:genetics/580'),
  ('obj:gene_knockin', 2, 'fact', 'fact', '', 'Генная вставка позволяет исследовать действие добавленной последовательности.', 'world:genetics/580'),
  ('obj:base_editing', 2, 'fact', 'fact', '', 'Нуклеотидное редактирование изменяет выбранное основание ДНК.', 'world:genetics/580'),
  ('obj:prime_editing', 2, 'fact', 'fact', '', 'Прайм-редактирование может вносить небольшие замены, вставки и удаления.', 'world:genetics/580'),
  ('obj:founder_mutation', 2, 'fact', 'fact', '', 'Основательская мутация может иметь высокую частоту в популяции потомков общего предка.', 'world:genetics/580'),
  ('obj:mosaic_variant', 2, 'fact', 'fact', '', 'Мозаичный вариант возникает после оплодотворения и распределяется не во все клетки.', 'world:genetics/580'),
  ('obj:de_novo_variant', 2, 'fact', 'fact', '', 'Новый вариант может возникнуть при образовании половой клетки или на ранней стадии развития.', 'world:genetics/580'),
  ('obj:genetic_association_study', 2, 'fact', 'fact', '', 'Геномное ассоциативное исследование сравнивает частоты вариантов у людей с различиями признака.', 'world:genetics/580'),
  ('obj:genetic_suppressor', 2, 'fact', 'fact', '', 'Генетический супрессор может ослабить фенотипический эффект другого варианта.', 'world:genetics/580');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:carrier_screening', 'world:genetics/580'),
  ('dom:science.biology.genetics', 'obj:prenatal_genetic_testing', 'world:genetics/580'),
  ('dom:science.biology.genetics', 'obj:preimplantation_genetic_testing', 'world:genetics/580'),
  ('dom:science.biology.genetics', 'obj:amniocentesis', 'world:genetics/580'),
  ('dom:science.biology.genetics', 'obj:chorionic_villus_sampling', 'world:genetics/580'),
  ('dom:science.biology.genetics', 'obj:microarray_genotyping', 'world:genetics/580'),
  ('dom:science.biology.genetics', 'obj:repeat_expansion', 'world:genetics/580'),
  ('dom:science.biology.genetics', 'obj:tandem_repeat', 'world:genetics/580'),
  ('dom:science.biology.genetics', 'obj:gene_knockout', 'world:genetics/580'),
  ('dom:science.biology.genetics', 'obj:gene_knockin', 'world:genetics/580'),
  ('dom:science.biology.genetics', 'obj:base_editing', 'world:genetics/580'),
  ('dom:science.biology.genetics', 'obj:prime_editing', 'world:genetics/580'),
  ('dom:science.biology.genetics', 'obj:founder_mutation', 'world:genetics/580'),
  ('dom:science.biology.genetics', 'obj:mosaic_variant', 'world:genetics/580'),
  ('dom:science.biology.genetics', 'obj:de_novo_variant', 'world:genetics/580'),
  ('dom:science.biology.genetics', 'obj:genetic_association_study', 'world:genetics/580'),
  ('dom:science.biology.genetics', 'obj:genetic_suppressor', 'world:genetics/580');
