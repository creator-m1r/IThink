-- Генетика, задача lw-genetics-13: геномные направления и наследование.
-- Метка строк — source = 'world:genetics/330'.

DELETE FROM rita_concept WHERE source = 'world:genetics/330';
DELETE FROM rita_relation WHERE source = 'world:genetics/330';
DELETE FROM rita_essence WHERE source = 'world:genetics/330';
DELETE FROM rita_domain_member WHERE source = 'world:genetics/330';
DELETE FROM rita_lemma_cand WHERE source = 'world:genetics/330';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:genetics/330';

REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('геномика', 'NOUN', 'noun_f', 'f', 0, 'confirmed', 'world:genetics/330', 'kb'),
  ('транскриптом', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:genetics/330', 'kb'),
  ('протеом', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:genetics/330', 'kb'),
  ('эпигеном', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:genetics/330', 'kb'),
  ('пангеном', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:genetics/330', 'kb'),
  ('коалесцент', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:genetics/330', 'kb'),
  ('интрогрессия', 'NOUN', 'noun_f', 'f', 0, 'confirmed', 'world:genetics/330', 'kb');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:population_genomics', 'object', 'геномика', 'популяционный', NULL, 'f', 'kb', 'world:genetics/330', 'kb', NULL),
  ('obj:comparative_genomics', 'object', 'геномика', 'сравнительный', NULL, 'f', 'kb', 'world:genetics/330', 'kb', NULL),
  ('obj:functional_genomics', 'object', 'геномика', 'функциональный', NULL, 'f', 'kb', 'world:genetics/330', 'kb', NULL),
  ('obj:metagenomics', 'object', 'геномика', 'метагеномный', NULL, 'f', 'kb', 'world:genetics/330', 'kb', NULL),
  ('obj:transcriptome', 'object', 'транскриптом', NULL, NULL, 'm', 'kb', 'world:genetics/330', 'kb', NULL),
  ('obj:proteome', 'object', 'протеом', NULL, NULL, 'm', 'kb', 'world:genetics/330', 'kb', NULL),
  ('obj:epigenome', 'object', 'эпигеном', NULL, NULL, 'm', 'kb', 'world:genetics/330', 'kb', NULL),
  ('obj:pan_genome', 'object', 'пангеном', NULL, NULL, 'm', 'kb', 'world:genetics/330', 'kb', NULL),
  ('obj:gene_ontology', 'object', 'онтология', 'генетический', NULL, 'f', 'kb', 'world:genetics/330', 'kb', NULL),
  ('obj:variant_effect', 'object', 'эффект', 'вариантный', NULL, 'm', 'kb', 'world:genetics/330', 'kb', NULL),
  ('obj:loss_of_function_variant', 'object', 'вариант', 'потеря функции', NULL, 'm', 'kb', 'world:genetics/330', 'kb', NULL),
  ('obj:gain_of_function_variant', 'object', 'вариант', 'приобретение функции', NULL, 'm', 'kb', 'world:genetics/330', 'kb', NULL),
  ('obj:inbreeding_coefficient', 'object', 'коэффициент', 'инбридинг', 'инбридинга:gen_sg', 'm', 'kb', 'world:genetics/330', 'kb', NULL),
  ('obj:coalescent', 'object', 'коалесцент', NULL, NULL, 'm', 'kb', 'world:genetics/330', 'kb', NULL),
  ('obj:adaptive_introgression', 'object', 'интрогрессия', 'адаптивный', NULL, 'f', 'kb', 'world:genetics/330', 'kb', NULL),
  ('obj:genetic_association', 'object', 'ассоциация', 'генетический', NULL, 'f', 'kb', 'world:genetics/330', 'kb', NULL),
  ('obj:polygenic_inheritance', 'object', 'наследование', 'полигенный', NULL, 'n', 'kb', 'world:genetics/330', 'kb', NULL),
  ('obj:quantitative_genetics', 'object', 'генетика', 'количественный', NULL, 'f', 'kb', 'world:genetics/330', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:population_genomics', 'is_a', 'obj:genetics', NULL, 1, 'kb', 'world:genetics/330', 'kb'),
  ('obj:comparative_genomics', 'is_a', 'obj:genetics', NULL, 1, 'kb', 'world:genetics/330', 'kb'),
  ('obj:functional_genomics', 'is_a', 'obj:genetics', NULL, 1, 'kb', 'world:genetics/330', 'kb'),
  ('obj:metagenomics', 'is_a', 'obj:genetics', NULL, 1, 'kb', 'world:genetics/330', 'kb'),
  ('obj:transcriptome', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/330', 'kb'),
  ('obj:proteome', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/330', 'kb'),
  ('obj:epigenome', 'is_a', 'obj:genome', NULL, 1, 'kb', 'world:genetics/330', 'kb'),
  ('obj:pan_genome', 'is_a', 'obj:genome', NULL, 1, 'kb', 'world:genetics/330', 'kb'),
  ('obj:gene_ontology', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/330', 'kb'),
  ('obj:variant_effect', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/330', 'kb'),
  ('obj:loss_of_function_variant', 'is_a', 'obj:genetic_variant', NULL, 1, 'kb', 'world:genetics/330', 'kb'),
  ('obj:gain_of_function_variant', 'is_a', 'obj:genetic_variant', NULL, 1, 'kb', 'world:genetics/330', 'kb'),
  ('obj:inbreeding_coefficient', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:genetics/330', 'kb'),
  ('obj:coalescent', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:genetics/330', 'kb'),
  ('obj:adaptive_introgression', 'is_a', 'obj:genetic_variation', NULL, 1, 'kb', 'world:genetics/330', 'kb'),
  ('obj:genetic_association', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:genetics/330', 'kb'),
  ('obj:polygenic_inheritance', 'is_a', 'obj:heredity', NULL, 1, 'kb', 'world:genetics/330', 'kb'),
  ('obj:quantitative_genetics', 'is_a', 'obj:genetics', NULL, 1, 'kb', 'world:genetics/330', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:population_genomics', 1, 'essential', 'is_a', 'obj:genetics', 'популяционная геномика — направление генетики, изучающее геномы и их вариации в популяциях', 'world:genetics/330'),
  ('obj:comparative_genomics', 1, 'essential', 'is_a', 'obj:genetics', 'сравнительная геномика — направление генетики, сопоставляющее геномы разных организмов', 'world:genetics/330'),
  ('obj:functional_genomics', 1, 'essential', 'is_a', 'obj:genetics', 'функциональная геномика — направление генетики, изучающее функции участков генома', 'world:genetics/330'),
  ('obj:metagenomics', 1, 'essential', 'is_a', 'obj:genetics', 'метагеномика — направление генетики, изучающее совокупность генетического материала сообщества организмов', 'world:genetics/330'),
  ('obj:transcriptome', 1, 'essential', 'is_a', 'obj:notion', 'транскриптом — совокупность молекул РНК, образованных в клетке или ткани', 'world:genetics/330'),
  ('obj:proteome', 1, 'essential', 'is_a', 'obj:notion', 'протеом — совокупность белков, присутствующих в клетке или организме при определённых условиях', 'world:genetics/330'),
  ('obj:epigenome', 1, 'essential', 'is_a', 'obj:genome', 'эпигеном — совокупность эпигенетических меток и состояний регуляции генома', 'world:genetics/330'),
  ('obj:pan_genome', 1, 'essential', 'is_a', 'obj:genome', 'пангеном — совокупность всех генов, встречающихся в популяции или виде', 'world:genetics/330'),
  ('obj:gene_ontology', 1, 'essential', 'is_a', 'obj:notion', 'генетическая онтология — система терминов для описания функций генов и продуктов генов', 'world:genetics/330'),
  ('obj:variant_effect', 1, 'essential', 'is_a', 'obj:notion', 'вариантный эффект — влияние генетического варианта на функцию или признак', 'world:genetics/330'),
  ('obj:loss_of_function_variant', 1, 'essential', 'is_a', 'obj:genetic_variant', 'вариант потери функции — генетический вариант, снижающий или устраняющий функцию продукта гена', 'world:genetics/330'),
  ('obj:gain_of_function_variant', 1, 'essential', 'is_a', 'obj:genetic_variant', 'вариант приобретения функции — генетический вариант, создающий новую или усиливающий прежнюю функцию продукта гена', 'world:genetics/330'),
  ('obj:inbreeding_coefficient', 1, 'essential', 'is_a', 'obj:property', 'коэффициент инбридинга — вероятность того, что два аллеля у особи происходят от общего предка', 'world:genetics/330'),
  ('obj:coalescent', 1, 'essential', 'is_a', 'obj:process', 'коалесцент — модель генетической популяции, прослеживающая линии наследования назад к общим предкам', 'world:genetics/330'),
  ('obj:adaptive_introgression', 1, 'essential', 'is_a', 'obj:genetic_variation', 'адаптивная интрогрессия — переход чужого генетического материала в популяцию с последующим отбором полезного варианта', 'world:genetics/330'),
  ('obj:genetic_association', 1, 'essential', 'is_a', 'obj:notion', 'генетическая ассоциация — статистическая связь генетического варианта с признаком или состоянием', 'world:genetics/330'),
  ('obj:polygenic_inheritance', 1, 'essential', 'is_a', 'obj:heredity', 'полигенное наследование — наследование признака, на который влияют многие гены', 'world:genetics/330'),
  ('obj:quantitative_genetics', 1, 'essential', 'is_a', 'obj:genetics', 'количественная генетика — направление генетики, изучающее количественно изменчивые признаки', 'world:genetics/330'),
  ('obj:population_genomics', 2, 'fact', 'fact', '', 'Популяционная геномика сравнивает генетические варианты между популяциями.', 'world:genetics/330'),
  ('obj:comparative_genomics', 2, 'fact', 'fact', '', 'Сравнительная геномика выявляет сходства и различия геномов.', 'world:genetics/330'),
  ('obj:functional_genomics', 2, 'fact', 'fact', '', 'Функциональная геномика связывает участки генома с их биологическими функциями.', 'world:genetics/330'),
  ('obj:metagenomics', 2, 'fact', 'fact', '', 'Метагеномика позволяет изучать генетический материал сообщества без выделения каждого организма.', 'world:genetics/330'),
  ('obj:transcriptome', 2, 'fact', 'fact', '', 'Состав транскриптома зависит от типа клетки и её состояния.', 'world:genetics/330'),
  ('obj:proteome', 2, 'fact', 'fact', '', 'Состав протеома меняется в зависимости от условий клетки.', 'world:genetics/330'),
  ('obj:epigenome', 2, 'fact', 'fact', '', 'Эпигеном может меняться без изменения последовательности ДНК.', 'world:genetics/330'),
  ('obj:pan_genome', 2, 'fact', 'fact', '', 'Пангеном включает общие и вариабельные гены группы организмов.', 'world:genetics/330'),
  ('obj:gene_ontology', 2, 'fact', 'fact', '', 'Генетическая онтология использует контролируемый словарь биологических терминов.', 'world:genetics/330'),
  ('obj:variant_effect', 2, 'fact', 'fact', '', 'Вариантный эффект может зависеть от типа клетки и генетического контекста.', 'world:genetics/330'),
  ('obj:loss_of_function_variant', 2, 'fact', 'fact', '', 'Вариант потери функции может нарушить образование или работу белка.', 'world:genetics/330'),
  ('obj:gain_of_function_variant', 2, 'fact', 'fact', '', 'Вариант приобретения функции может изменить активность белка.', 'world:genetics/330'),
  ('obj:inbreeding_coefficient', 2, 'fact', 'fact', '', 'Коэффициент инбридинга выражают числом от нуля до единицы.', 'world:genetics/330'),
  ('obj:coalescent', 2, 'fact', 'fact', '', 'Коалесцент используют для вывода истории популяции по генетическим данным.', 'world:genetics/330'),
  ('obj:adaptive_introgression', 2, 'fact', 'fact', '', 'Адаптивная интрогрессия переносит вариант между близкородственными популяциями или видами.', 'world:genetics/330'),
  ('obj:genetic_association', 2, 'fact', 'fact', '', 'Генетическая ассоциация не доказывает причинное влияние варианта.', 'world:genetics/330'),
  ('obj:polygenic_inheritance', 2, 'fact', 'fact', '', 'Полигенное наследование часто создаёт непрерывный ряд значений признака.', 'world:genetics/330'),
  ('obj:quantitative_genetics', 2, 'fact', 'fact', '', 'Количественная генетика разделяет вклад генотипа и среды в изменчивость признака.', 'world:genetics/330');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.genetics', 'obj:population_genomics', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:comparative_genomics', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:functional_genomics', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:metagenomics', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:transcriptome', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:proteome', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:epigenome', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:pan_genome', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:gene_ontology', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:variant_effect', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:loss_of_function_variant', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:gain_of_function_variant', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:inbreeding_coefficient', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:coalescent', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:adaptive_introgression', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:genetic_association', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:polygenic_inheritance', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:quantitative_genetics', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:genetics', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:notion', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:genome', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:genetic_variant', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:property', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:process', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:genetic_variation', 'world:genetics/330'),
  ('dom:science.biology.genetics', 'obj:heredity', 'world:genetics/330');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('геномика', 'nom_sg_f', 'геномика', 'world:genetics/330'),
  ('транскриптом', 'nom_sg_m', 'транскриптом', 'world:genetics/330'),
  ('протеом', 'nom_sg_m', 'протеом', 'world:genetics/330'),
  ('эпигеном', 'nom_sg_m', 'эпигеном', 'world:genetics/330'),
  ('пангеном', 'nom_sg_m', 'пангеном', 'world:genetics/330'),
  ('интрогрессия', 'nom_sg_f', 'интрогрессия', 'world:genetics/330'),
  ('коалесцент', 'nom_sg_m', 'коалесцент', 'world:genetics/330');
