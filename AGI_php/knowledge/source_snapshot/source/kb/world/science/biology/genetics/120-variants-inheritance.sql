-- Генетика, раунд 13, задача 2: структурные варианты, типы наследования и методы выявления.
-- Метка строк — source = 'world:genetics/120'. Событий, истории и числовых параметров нет.
-- Источники: Campbell Biology, 12th ed., разделы «The Chromosomal Basis of Inheritance» и
-- «Human Genetics»; OpenStax Biology 2e, разделы «Chromosomal Theory and Genetic Linkage» и
-- «Genetic Analysis and Mapping»; Большая российская энциклопедия, статьи «Мутация»,
-- «Наследование, генетическое» и «Генетическая диагностика».

DELETE FROM rita_concept WHERE source = 'world:genetics/120';
DELETE FROM rita_relation WHERE source = 'world:genetics/120';
DELETE FROM rita_essence WHERE source = 'world:genetics/120';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/120';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:genetic_variant', 'object', 'вариант', 'генетический', '', 'm', 'kb', 'world:genetics/120', 'kb', NULL),
  ('obj:single_nucleotide_variant', 'object', 'вариант', 'однонуклеотидный', '', 'm', 'kb', 'world:genetics/120', 'kb', NULL),
  ('obj:copy_number_variant', 'object', 'вариант', 'копийный', '', 'm', 'kb', 'world:genetics/120', 'kb', NULL),
  ('obj:deletion', 'object', 'делеция', '', '', 'f', 'kb', 'world:genetics/120', 'kb', NULL),
  ('obj:insertion', 'object', 'вставка', '', '', 'f', 'kb', 'world:genetics/120', 'kb', NULL),
  ('obj:inversion', 'object', 'инверсия', '', '', 'f', 'kb', 'world:genetics/120', 'kb', NULL),
  ('obj:translocation', 'object', 'транслокация', '', '', 'f', 'kb', 'world:genetics/120', 'kb', NULL),
  ('obj:duplication', 'object', 'дупликация', '', '', 'f', 'kb', 'world:genetics/120', 'kb', NULL),
  ('obj:polyploid', 'object', 'полиплоид', '', '', 'm', 'kb', 'world:genetics/120', 'kb', NULL),
  ('obj:genetic_diagnosis', 'object', 'диагностика', 'генетический', '', 'f', 'kb', 'world:genetics/120', 'kb', NULL),
  ('obj:mitochondrial_inheritance', 'object', 'наследование', 'митохондриальный', '', 'n', 'kb', 'world:genetics/120', 'kb', NULL),
  ('obj:sex_linked_inheritance', 'object', 'наследование', 'сцепленный', 'с пол:ins_sg', 'n', 'kb', 'world:genetics/120', 'kb', NULL),
  ('obj:autosomal_inheritance', 'object', 'наследование', 'аутосомный', '', 'n', 'kb', 'world:genetics/120', 'kb', NULL),
  ('obj:genomic_imprinting', 'object', 'импринтинг', 'геномный', '', 'm', 'kb', 'world:genetics/120', 'kb', NULL),
  ('obj:genetic_testing', 'object', 'тестирование', 'генетический', '', 'n', 'kb', 'world:genetics/120', 'kb', NULL),
  ('obj:genetic_screening', 'object', 'скрининг', 'генетический', '', 'm', 'kb', 'world:genetics/120', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:genetic_variant', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/120', 'kb'),
  ('obj:single_nucleotide_variant', 'is_a', 'obj:genetic_variant', NULL, 1, 'kb', 'world:genetics/120', 'kb'),
  ('obj:copy_number_variant', 'is_a', 'obj:genetic_variant', NULL, 1, 'kb', 'world:genetics/120', 'kb'),
  ('obj:deletion', 'is_a', 'obj:genetic_variant', NULL, 1, 'kb', 'world:genetics/120', 'kb'),
  ('obj:insertion', 'is_a', 'obj:genetic_variant', NULL, 1, 'kb', 'world:genetics/120', 'kb'),
  ('obj:inversion', 'is_a', 'obj:genetic_variant', NULL, 1, 'kb', 'world:genetics/120', 'kb'),
  ('obj:translocation', 'is_a', 'obj:genetic_variant', NULL, 1, 'kb', 'world:genetics/120', 'kb'),
  ('obj:duplication', 'is_a', 'obj:genetic_variant', NULL, 1, 'kb', 'world:genetics/120', 'kb'),
  ('obj:polyploid', 'is_a', 'obj:organism', NULL, 1, 'kb', 'world:genetics/120', 'kb'),
  ('obj:genetic_diagnosis', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/120', 'kb'),
  ('obj:mitochondrial_inheritance', 'is_a', 'obj:heredity', NULL, 1, 'kb', 'world:genetics/120', 'kb'),
  ('obj:sex_linked_inheritance', 'is_a', 'obj:heredity', NULL, 1, 'kb', 'world:genetics/120', 'kb'),
  ('obj:autosomal_inheritance', 'is_a', 'obj:heredity', NULL, 1, 'kb', 'world:genetics/120', 'kb'),
  ('obj:genomic_imprinting', 'is_a', 'obj:gene_regulation', NULL, 1, 'kb', 'world:genetics/120', 'kb'),
  ('obj:genetic_testing', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/120', 'kb'),
  ('obj:genetic_screening', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/120', 'kb'),
  ('obj:genetic_diagnosis', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:genetics/120', 'kb'),
  ('obj:genome', 'has_part', 'obj:genetic_variant', NULL, 6, 'kb', 'world:genetics/120', 'kb'),
  ('obj:genetic_variant', 'part_of', 'obj:genome', NULL, 1, 'kb', 'world:genetics/120', 'kb'),
  ('obj:genetic_testing', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:genetics/120', 'kb'),
  ('obj:genetic_screening', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:genetics/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:genetic_variant', 1, 'essential', 'is_a', 'obj:notion', 'генетический вариант — отличие последовательности или организации наследственного материала от другого варианта', 'world:genetics/120'),
  ('obj:single_nucleotide_variant', 1, 'essential', 'is_a', 'obj:genetic_variant', 'однонуклеотидный вариант — замена одного нуклеотида в определённом участке генома', 'world:genetics/120'),
  ('obj:copy_number_variant', 1, 'essential', 'is_a', 'obj:genetic_variant', 'копийный вариант — изменение числа копий участка ДНК в геноме', 'world:genetics/120'),
  ('obj:deletion', 1, 'essential', 'is_a', 'obj:genetic_variant', 'делеция — утрата участка ДНК или хромосомы', 'world:genetics/120'),
  ('obj:insertion', 1, 'essential', 'is_a', 'obj:genetic_variant', 'вставка — появление дополнительного участка ДНК в последовательности', 'world:genetics/120'),
  ('obj:inversion', 1, 'essential', 'is_a', 'obj:genetic_variant', 'инверсия — разворот участка хромосомы на обратную ориентацию', 'world:genetics/120'),
  ('obj:translocation', 1, 'essential', 'is_a', 'obj:genetic_variant', 'транслокация — перенос участка хромосомы на другую хромосому или в другое место той же хромосомы', 'world:genetics/120'),
  ('obj:duplication', 1, 'essential', 'is_a', 'obj:genetic_variant', 'дупликация — удвоение участка ДНК или хромосомы', 'world:genetics/120'),
  ('obj:polyploid', 1, 'essential', 'is_a', 'obj:organism', 'полиплоид — организм или клетка с более чем двумя полными наборами хромосом', 'world:genetics/120'),
  ('obj:genetic_diagnosis', 1, 'essential', 'is_a', 'obj:process', 'генетическая диагностика — исследование наследственного материала для установления генетической причины признака или состояния', 'world:genetics/120'),
  ('obj:mitochondrial_inheritance', 1, 'essential', 'is_a', 'obj:heredity', 'митохондриальное наследование — передача признаков через генетический материал митохондрий', 'world:genetics/120'),
  ('obj:sex_linked_inheritance', 1, 'essential', 'is_a', 'obj:heredity', 'сцепленное с полом наследование — передача признака, ген которого расположен в половой хромосоме', 'world:genetics/120'),
  ('obj:autosomal_inheritance', 1, 'essential', 'is_a', 'obj:heredity', 'аутосомное наследование — передача признака, ген которого расположен не в половой хромосоме', 'world:genetics/120'),
  ('obj:genomic_imprinting', 1, 'essential', 'is_a', 'obj:gene_regulation', 'геномный импринтинг — зависимое от происхождения родительской копии изменение активности гена', 'world:genetics/120'),
  ('obj:genetic_testing', 1, 'essential', 'is_a', 'obj:process', 'генетическое тестирование — исследование наследственного материала для выявления вариантов генов или хромосом', 'world:genetics/120'),
  ('obj:genetic_screening', 1, 'essential', 'is_a', 'obj:process', 'генетический скрининг — обследование группы людей для поиска определённых наследственных вариантов или состояний', 'world:genetics/120');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:genetic_variant', 'world:genetics/120'),
  ('dom:science.biology.genetics', 'obj:single_nucleotide_variant', 'world:genetics/120'),
  ('dom:science.biology.genetics', 'obj:copy_number_variant', 'world:genetics/120'),
  ('dom:science.biology.genetics', 'obj:deletion', 'world:genetics/120'),
  ('dom:science.biology.genetics', 'obj:insertion', 'world:genetics/120'),
  ('dom:science.biology.genetics', 'obj:inversion', 'world:genetics/120'),
  ('dom:science.biology.genetics', 'obj:translocation', 'world:genetics/120'),
  ('dom:science.biology.genetics', 'obj:duplication', 'world:genetics/120'),
  ('dom:science.biology.genetics', 'obj:polyploid', 'world:genetics/120'),
  ('dom:science.biology.genetics', 'obj:genetic_diagnosis', 'world:genetics/120'),
  ('dom:science.biology.genetics', 'obj:mitochondrial_inheritance', 'world:genetics/120'),
  ('dom:science.biology.genetics', 'obj:sex_linked_inheritance', 'world:genetics/120'),
  ('dom:science.biology.genetics', 'obj:autosomal_inheritance', 'world:genetics/120'),
  ('dom:science.biology.genetics', 'obj:genomic_imprinting', 'world:genetics/120'),
  ('dom:science.biology.genetics', 'obj:genetic_testing', 'world:genetics/120'),
  ('dom:science.biology.genetics', 'obj:genetic_screening', 'world:genetics/120');
