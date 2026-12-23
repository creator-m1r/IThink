-- Генетика, раунд 13, задача 1: новые основные понятия наследования и регуляции.
-- Метка строк — source = 'world:genetics/110'. Событий, истории и числовых параметров нет.
-- Источники: Campbell Biology, 12th ed., разделы «The Chromosomal Basis of Inheritance» и
-- «Regulation of Gene Expression»; OpenStax Biology 2e, разделы «Inheritance» и «Population Genetics»;
-- Большая российская энциклопедия, статьи «Хроматин», «Генетика популяций» и «Транспозон».

DELETE FROM rita_concept WHERE source = 'world:genetics/110';
DELETE FROM rita_relation WHERE source = 'world:genetics/110';
DELETE FROM rita_essence WHERE source = 'world:genetics/110';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/110';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:chromatin', 'object', 'хроматин', '', '', 'm', 'kb', 'world:genetics/110', 'kb', NULL),
  ('obj:histone', 'object', 'белок', 'гистоновый', '', 'm', 'kb', 'world:genetics/110', 'kb', NULL),
  ('obj:exon', 'object', 'экзон', '', '', 'm', 'kb', 'world:genetics/110', 'kb', NULL),
  ('obj:intron', 'object', 'интрон', '', '', 'm', 'kb', 'world:genetics/110', 'kb', NULL),
  ('obj:gene_expression', 'object', 'экспрессия', 'генный', '', 'f', 'kb', 'world:genetics/110', 'kb', NULL),
  ('obj:gene_regulation', 'object', 'регуляция', 'генный', '', 'f', 'kb', 'world:genetics/110', 'kb', NULL),
  ('obj:operon', 'object', 'оперон', '', '', 'm', 'kb', 'world:genetics/110', 'kb', NULL),
  ('obj:pedigree', 'object', 'родословная', '', '', 'f', 'kb', 'world:genetics/110', 'kb', NULL),
  ('obj:genetic_drift', 'object', 'дрейф', 'генетический', '', 'm', 'kb', 'world:genetics/110', 'kb', NULL),
  ('obj:gene_flow', 'object', 'поток', 'генный', '', 'm', 'kb', 'world:genetics/110', 'kb', NULL),
  ('obj:genetic_linkage', 'object', 'сцепление', 'генетический', '', 'n', 'kb', 'world:genetics/110', 'kb', NULL),
  ('obj:genetic_recombination', 'object', 'рекомбинация', 'генетический', '', 'f', 'kb', 'world:genetics/110', 'kb', NULL),
  ('obj:karyotype', 'object', 'кариотип', '', '', 'm', 'kb', 'world:genetics/110', 'kb', NULL),
  ('obj:chromosome_number_change', 'object', 'изменение', '', 'число:gen_sg хромосом:gen_pl', 'n', 'kb', 'world:genetics/110', 'kb', NULL),
  ('obj:polyploidy', 'object', 'полиплоидия', '', '', 'f', 'kb', 'world:genetics/110', 'kb', NULL),
  ('obj:carrier', 'object', 'носитель', '', '', 'm', 'kb', 'world:genetics/110', 'kb', NULL),
  ('obj:transposon', 'object', 'транспозон', '', '', 'm', 'kb', 'world:genetics/110', 'kb', NULL),
  ('obj:telomere', 'object', 'теломера', '', '', 'f', 'kb', 'world:genetics/110', 'kb', NULL),
  ('obj:centromere', 'object', 'центромера', '', '', 'f', 'kb', 'world:genetics/110', 'kb', NULL),
  ('obj:genetic_map', 'object', 'карта', 'генетический', '', 'f', 'kb', 'world:genetics/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:chromatin', 'is_a', 'obj:molecule', NULL, 1, 'kb', 'world:genetics/110', 'kb'),
  ('obj:histone', 'is_a', 'obj:protein', NULL, 1, 'kb', 'world:genetics/110', 'kb'),
  ('obj:exon', 'is_a', 'obj:dna', NULL, 1, 'kb', 'world:genetics/110', 'kb'),
  ('obj:intron', 'is_a', 'obj:dna', NULL, 1, 'kb', 'world:genetics/110', 'kb'),
  ('obj:gene_expression', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/110', 'kb'),
  ('obj:gene_regulation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/110', 'kb'),
  ('obj:operon', 'is_a', 'obj:dna', NULL, 1, 'kb', 'world:genetics/110', 'kb'),
  ('obj:pedigree', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/110', 'kb'),
  ('obj:genetic_drift', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/110', 'kb'),
  ('obj:gene_flow', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/110', 'kb'),
  ('obj:genetic_linkage', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/110', 'kb'),
  ('obj:genetic_recombination', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/110', 'kb'),
  ('obj:karyotype', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/110', 'kb'),
  ('obj:chromosome_number_change', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/110', 'kb'),
  ('obj:polyploidy', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/110', 'kb'),
  ('obj:carrier', 'is_a', 'obj:organism', NULL, 1, 'kb', 'world:genetics/110', 'kb'),
  ('obj:transposon', 'is_a', 'obj:dna', NULL, 1, 'kb', 'world:genetics/110', 'kb'),
  ('obj:telomere', 'is_a', 'obj:dna', NULL, 1, 'kb', 'world:genetics/110', 'kb'),
  ('obj:centromere', 'is_a', 'obj:dna', NULL, 1, 'kb', 'world:genetics/110', 'kb'),
  ('obj:genetic_map', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:chromatin', 1, 'essential', 'is_a', 'obj:molecule', 'хроматин — комплекс ДНК и белков, упаковывающий наследственный материал в ядре клетки', 'world:genetics/110'),
  ('obj:chromatin', 2, 'fact', 'fact', '', 'В состав хроматина входят молекулы ДНК и белки, среди которых важны гистоны.', 'world:genetics/110'),
  ('obj:histone', 1, 'essential', 'is_a', 'obj:protein', 'гистоновый белок — белок, вокруг которого наматывается участок ДНК при упаковке хроматина', 'world:genetics/110'),
  ('obj:exon', 1, 'essential', 'is_a', 'obj:dna', 'экзон — участок гена, сохраняющийся в зрелой РНК после удаления интронов', 'world:genetics/110'),
  ('obj:intron', 1, 'essential', 'is_a', 'obj:dna', 'интрон — участок гена, удаляемый из первичной РНК при её созревании', 'world:genetics/110'),
  ('obj:gene_expression', 1, 'essential', 'is_a', 'obj:process', 'генная экспрессия — процесс использования информации гена для образования функционального продукта', 'world:genetics/110'),
  ('obj:gene_regulation', 1, 'essential', 'is_a', 'obj:process', 'генная регуляция — процесс изменения уровня активности гена в клетке', 'world:genetics/110'),
  ('obj:operon', 1, 'essential', 'is_a', 'obj:dna', 'оперон — участок ДНК бактерии с группой генов и общими регуляторными элементами', 'world:genetics/110'),
  ('obj:pedigree', 1, 'essential', 'is_a', 'obj:notion', 'родословная — схема родственных связей, которую используют для прослеживания наследования признака', 'world:genetics/110'),
  ('obj:genetic_drift', 1, 'essential', 'is_a', 'obj:process', 'генетический дрейф — случайное изменение частот аллелей в популяции от поколения к поколению', 'world:genetics/110'),
  ('obj:gene_flow', 1, 'essential', 'is_a', 'obj:process', 'генный поток — перенос аллелей между популяциями при перемещении и размножении организмов', 'world:genetics/110'),
  ('obj:genetic_linkage', 1, 'essential', 'is_a', 'obj:notion', 'генетическое сцепление — совместное наследование генов, расположенных близко в одной хромосоме', 'world:genetics/110'),
  ('obj:genetic_recombination', 1, 'essential', 'is_a', 'obj:process', 'генетическая рекомбинация — образование новых сочетаний генетического материала', 'world:genetics/110'),
  ('obj:karyotype', 1, 'essential', 'is_a', 'obj:notion', 'кариотип — совокупность признаков хромосомного набора клетки или организма', 'world:genetics/110'),
  ('obj:chromosome_number_change', 1, 'essential', 'is_a', 'obj:notion', 'изменение числа хромосом — отличие хромосомного набора клетки от обычного числа хромосом', 'world:genetics/110'),
  ('obj:polyploidy', 1, 'essential', 'is_a', 'obj:notion', 'полиплоидия — наличие в клетке более двух полных наборов хромосом', 'world:genetics/110'),
  ('obj:carrier', 1, 'essential', 'is_a', 'obj:organism', 'носитель — организм, имеющий аллель наследственного признака и способный передать его потомству', 'world:genetics/110'),
  ('obj:transposon', 1, 'essential', 'is_a', 'obj:dna', 'транспозон — участок ДНК, способный перемещаться в другое место генома', 'world:genetics/110'),
  ('obj:telomere', 1, 'essential', 'is_a', 'obj:dna', 'теломера — концевой участок хромосомы, защищающий её конец при копировании', 'world:genetics/110'),
  ('obj:centromere', 1, 'essential', 'is_a', 'obj:dna', 'центромера — участок хромосомы, соединяющий её копии и участвующий в расхождении хромосом при делении клетки', 'world:genetics/110'),
  ('obj:genetic_map', 1, 'essential', 'is_a', 'obj:notion', 'генетическая карта — схема взаимного расположения генов и других маркеров на хромосоме', 'world:genetics/110');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:chromatin', 'world:genetics/110'),
  ('dom:science.biology.genetics', 'obj:histone', 'world:genetics/110'),
  ('dom:science.biology.genetics', 'obj:exon', 'world:genetics/110'),
  ('dom:science.biology.genetics', 'obj:intron', 'world:genetics/110'),
  ('dom:science.biology.genetics', 'obj:gene_expression', 'world:genetics/110'),
  ('dom:science.biology.genetics', 'obj:gene_regulation', 'world:genetics/110'),
  ('dom:science.biology.genetics', 'obj:operon', 'world:genetics/110'),
  ('dom:science.biology.genetics', 'obj:pedigree', 'world:genetics/110'),
  ('dom:science.biology.genetics', 'obj:genetic_drift', 'world:genetics/110'),
  ('dom:science.biology.genetics', 'obj:gene_flow', 'world:genetics/110'),
  ('dom:science.biology.genetics', 'obj:genetic_linkage', 'world:genetics/110'),
  ('dom:science.biology.genetics', 'obj:genetic_recombination', 'world:genetics/110'),
  ('dom:science.biology.genetics', 'obj:karyotype', 'world:genetics/110'),
  ('dom:science.biology.genetics', 'obj:chromosome_number_change', 'world:genetics/110'),
  ('dom:science.biology.genetics', 'obj:polyploidy', 'world:genetics/110'),
  ('dom:science.biology.genetics', 'obj:carrier', 'world:genetics/110'),
  ('dom:science.biology.genetics', 'obj:transposon', 'world:genetics/110'),
  ('dom:science.biology.genetics', 'obj:telomere', 'world:genetics/110'),
  ('dom:science.biology.genetics', 'obj:centromere', 'world:genetics/110'),
  ('dom:science.biology.genetics', 'obj:genetic_map', 'world:genetics/110');
