-- Языкознание, задача 340: виды языка, лексические единицы и методы описания.
-- Метка строк — source = 'world:linguistics/340'.
DELETE FROM rita_concept WHERE source = 'world:linguistics/340';
DELETE FROM rita_relation WHERE source = 'world:linguistics/340';
DELETE FROM rita_essence WHERE source = 'world:linguistics/340';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/340';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:linguistics/340';

REPLACE INTO rita_concept (id,class,head,mods,tail,gender,status,source,rev,note_ru) VALUES
 ('obj:social_dialect_linguistic','object','диалект','социальный','','m','kb','world:linguistics/340','kb',NULL),
 ('obj:idiolect','object','идиолект','','','m','kb','world:linguistics/340','kb',NULL),
 ('obj:koine_linguistic','object','койне','','','n','kb','world:linguistics/340','kb',NULL),
 ('obj:jargon_linguistic','object','жаргон','','','m','kb','world:linguistics/340','kb',NULL),
 ('obj:neologism_linguistic','object','неологизм','','','m','kb','world:linguistics/340','kb',NULL),
 ('obj:archaism_linguistic','object','архаизм','','','m','kb','world:linguistics/340','kb',NULL),
 ('obj:collocation_linguistic','object','коллокация','','','f','kb','world:linguistics/340','kb',NULL),
 ('obj:onomastics_linguistic','object','ономастика','','','f','kb','world:linguistics/340','kb',NULL),
 ('obj:lexicography_linguistic','object','лексикография','','','f','kb','world:linguistics/340','kb',NULL),
 ('obj:sociolinguistics_linguistic','object','социолингвистика','','','f','kb','world:linguistics/340','kb',NULL),
 ('obj:pragmatics_linguistic','object','прагматика','','','f','kb','world:linguistics/340','kb',NULL),
 ('obj:semantic_field_linguistic','object','поле','семантический','','n','kb','world:linguistics/340','kb',NULL),
 ('obj:slang_linguistic','object','сленг','','','m','kb','world:linguistics/340','kb',NULL),
 ('obj:dialectology_linguistic','object','диалектология','','','f','kb','world:linguistics/340','kb',NULL),
 ('obj:connotation_linguistic','object','коннотация','','','f','kb','world:linguistics/340','kb',NULL);

REPLACE INTO rita_relation (subj,rel,obj,qty,n,status,source,rev) VALUES
 ('obj:social_dialect_linguistic','is_a','obj:dialect',NULL,1,'kb','world:linguistics/340','kb'),
 ('obj:idiolect','is_a','obj:language',NULL,1,'kb','world:linguistics/340','kb'),
 ('obj:koine_linguistic','is_a','obj:language',NULL,1,'kb','world:linguistics/340','kb'),
 ('obj:jargon_linguistic','is_a','obj:language',NULL,1,'kb','world:linguistics/340','kb'),
 ('obj:neologism_linguistic','is_a','obj:word',NULL,1,'kb','world:linguistics/340','kb'),
 ('obj:archaism_linguistic','is_a','obj:word',NULL,1,'kb','world:linguistics/340','kb'),
 ('obj:collocation_linguistic','is_a','obj:phrase_linguistic',NULL,1,'kb','world:linguistics/340','kb'),
 ('obj:onomastics_linguistic','is_a','obj:science',NULL,1,'kb','world:linguistics/340','kb'),
 ('obj:lexicography_linguistic','is_a','obj:science',NULL,1,'kb','world:linguistics/340','kb'),
 ('obj:sociolinguistics_linguistic','is_a','obj:science',NULL,1,'kb','world:linguistics/340','kb'),
 ('obj:pragmatics_linguistic','is_a','obj:science',NULL,1,'kb','world:linguistics/340','kb'),
 ('obj:semantic_field_linguistic','is_a','obj:notion',NULL,1,'kb','world:linguistics/340','kb'),
 ('obj:slang_linguistic','is_a','obj:language',NULL,1,'kb','world:linguistics/340','kb'),
 ('obj:dialectology_linguistic','is_a','obj:science',NULL,1,'kb','world:linguistics/340','kb'),
 ('obj:connotation_linguistic','is_a','obj:linguistic_meaning',NULL,1,'kb','world:linguistics/340','kb'),
 ('obj:collocation_linguistic','part_of','obj:lexicon',NULL,1,'kb','world:linguistics/340','kb'),
 ('obj:neologism_linguistic','part_of','obj:lexicon',NULL,1,'kb','world:linguistics/340','kb'),
 ('obj:archaism_linguistic','part_of','obj:lexicon',NULL,1,'kb','world:linguistics/340','kb'),
 ('obj:lexicography_linguistic','used_for','act:write',NULL,1,'kb','world:linguistics/340','kb'),
 ('obj:slang_linguistic','used_for','act:talk',NULL,1,'kb','world:linguistics/340','kb');

REPLACE INTO rita_essence (concept,n,kind,rel,obj,note_ru,source) VALUES
 ('obj:social_dialect_linguistic',1,'essential','is_a','obj:dialect','социальный диалект — разновидность языка, характерная для определённой социальной группы.','world:linguistics/340'),
 ('obj:idiolect',1,'essential','is_a','obj:language','идиолект — индивидуальная разновидность языка, свойственная отдельному носителю.','world:linguistics/340'),
 ('obj:koine_linguistic',1,'essential','is_a','obj:language','койне — разновидность языка, служащая средством общения между носителями разных говоров.','world:linguistics/340'),
 ('obj:jargon_linguistic',1,'essential','is_a','obj:language','жаргон — разновидность языка, используемая определённой социальной или профессиональной группой.','world:linguistics/340'),
 ('obj:neologism_linguistic',1,'essential','is_a','obj:word','неологизм — новое слово или новое значение слова, недавно появившееся в языке.','world:linguistics/340'),
 ('obj:archaism_linguistic',1,'essential','is_a','obj:word','архаизм — устаревшее слово или выражение, вытесненное современным обозначением.','world:linguistics/340'),
 ('obj:collocation_linguistic',1,'essential','is_a','obj:phrase_linguistic','коллокация — устойчивое сочетание слов, характерное для определённого языка.','world:linguistics/340'),
 ('obj:onomastics_linguistic',1,'essential','is_a','obj:science','ономастика — раздел языкознания, изучающий собственные имена.','world:linguistics/340'),
 ('obj:lexicography_linguistic',1,'essential','is_a','obj:science','лексикография — раздел языкознания о составлении и изучении словарей.','world:linguistics/340'),
 ('obj:sociolinguistics_linguistic',1,'essential','is_a','obj:science','социолингвистика — раздел языкознания о связи языка с обществом.','world:linguistics/340'),
 ('obj:pragmatics_linguistic',1,'essential','is_a','obj:science','прагматика — раздел языкознания о значении высказывания в ситуации общения.','world:linguistics/340'),
 ('obj:semantic_field_linguistic',1,'essential','is_a','obj:notion','семантическое поле — совокупность слов, объединённых общей областью значения.','world:linguistics/340'),
 ('obj:slang_linguistic',1,'essential','is_a','obj:language','сленг — разновидность языка с неофициальными словами и выражениями определённой группы.','world:linguistics/340'),
 ('obj:dialectology_linguistic',1,'essential','is_a','obj:science','диалектология — раздел языкознания, изучающий диалекты и территориальные разновидности языка.','world:linguistics/340'),
 ('obj:connotation_linguistic',1,'essential','is_a','obj:linguistic_meaning','коннотация — дополнительный оттенок значения, связанный с оценкой или ассоциацией.','world:linguistics/340'),
 ('obj:social_dialect_linguistic',2,'fact','fact','','Социальный диалект может отражать профессиональную или возрастную принадлежность говорящих.','world:linguistics/340'),
 ('obj:neologism_linguistic',2,'fact','fact','','Неологизм может со временем войти в общий словарный состав языка.','world:linguistics/340'),
 ('obj:semantic_field_linguistic',2,'fact','fact','','Семантическое поле включает слова, связанные общим фрагментом значения.','world:linguistics/340'),
 ('obj:slang_linguistic',2,'fact','fact','','Сленг может быстро изменяться вместе с группой, которая его употребляет.','world:linguistics/340'),
 ('obj:connotation_linguistic',2,'fact','fact','','Коннотация может зависеть от культуры и контекста употребления слова.','world:linguistics/340');

REPLACE INTO rita_domain_member (domain,concept,source) VALUES
 ('dom:science.linguistics','obj:social_dialect_linguistic','world:linguistics/340'),('dom:science.linguistics','obj:idiolect','world:linguistics/340'),
 ('dom:science.linguistics','obj:koine_linguistic','world:linguistics/340'),('dom:science.linguistics','obj:jargon_linguistic','world:linguistics/340'),
 ('dom:science.linguistics','obj:neologism_linguistic','world:linguistics/340'),('dom:science.linguistics','obj:archaism_linguistic','world:linguistics/340'),
 ('dom:science.linguistics','obj:collocation_linguistic','world:linguistics/340'),('dom:science.linguistics','obj:onomastics_linguistic','world:linguistics/340'),
 ('dom:science.linguistics','obj:lexicography_linguistic','world:linguistics/340'),('dom:science.linguistics','obj:sociolinguistics_linguistic','world:linguistics/340'),
 ('dom:science.linguistics','obj:pragmatics_linguistic','world:linguistics/340'),('dom:science.linguistics','obj:semantic_field_linguistic','world:linguistics/340'),
 ('dom:science.linguistics','obj:slang_linguistic','world:linguistics/340'),('dom:science.linguistics','obj:dialectology_linguistic','world:linguistics/340'),
 ('dom:science.linguistics','obj:connotation_linguistic','world:linguistics/340');
