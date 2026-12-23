-- Языкознание, задача 350: значения и связи для ранее введённых понятий.
-- Метка строк — source = 'world:linguistics/350'.
DELETE FROM rita_relation WHERE source = 'world:linguistics/350';
DELETE FROM rita_essence WHERE source = 'world:linguistics/350';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/350';

REPLACE INTO rita_relation (subj,rel,obj,qty,n,status,source,rev) VALUES
 ('obj:idiolect','used_for','act:talk',NULL,1,'kb','world:linguistics/350','kb'),
 ('obj:koine_linguistic','used_for','act:talk',NULL,1,'kb','world:linguistics/350','kb'),
 ('obj:jargon_linguistic','used_for','act:talk',NULL,1,'kb','world:linguistics/350','kb'),
 ('obj:onomastics_linguistic','used_for','act:learn',NULL,1,'kb','world:linguistics/350','kb'),
 ('obj:sociolinguistics_linguistic','used_for','act:learn',NULL,1,'kb','world:linguistics/350','kb'),
 ('obj:pragmatics_linguistic','used_for','act:learn',NULL,1,'kb','world:linguistics/350','kb'),
 ('obj:dialectology_linguistic','used_for','act:learn',NULL,1,'kb','world:linguistics/350','kb'),
 ('obj:lexicography_linguistic','used_for','act:read',NULL,2,'kb','world:linguistics/350','kb'),
 ('obj:collocation_linguistic','has_part','obj:lexeme',NULL,1,'kb','world:linguistics/350','kb'),
 ('obj:semantic_field_linguistic','has_part','obj:word',NULL,1,'kb','world:linguistics/350','kb'),
 ('obj:semantic_field_linguistic','part_of','obj:lexicon',NULL,1,'kb','world:linguistics/350','kb'),
 ('obj:neologism_linguistic','disjoint','obj:archaism_linguistic',NULL,1,'kb','world:linguistics/350','kb'),
 ('obj:onomastics_linguistic','disjoint','obj:dialectology_linguistic',NULL,1,'kb','world:linguistics/350','kb'),
 ('obj:idiolect','can','act:talk',NULL,1,'kb','world:linguistics/350','kb'),
 ('obj:koine_linguistic','can','act:talk',NULL,1,'kb','world:linguistics/350','kb'),
 ('obj:jargon_linguistic','can','act:talk',NULL,1,'kb','world:linguistics/350','kb'),
 ('obj:slang_linguistic','can','act:talk',NULL,1,'kb','world:linguistics/350','kb'),
 ('obj:neologism_linguistic','can','act:write',NULL,1,'kb','world:linguistics/350','kb'),
 ('obj:archaism_linguistic','can','act:read',NULL,1,'kb','world:linguistics/350','kb'),
 ('obj:collocation_linguistic','can','act:read',NULL,1,'kb','world:linguistics/350','kb');

REPLACE INTO rita_essence (concept,n,kind,rel,obj,note_ru,source) VALUES
 ('obj:idiolect',2,'fact','fact','','Идиолект отражает индивидуальные особенности речи отдельного носителя.','world:linguistics/350'),
 ('obj:koine_linguistic',2,'fact','fact','','Койне облегчает общение носителей разных диалектов.','world:linguistics/350'),
 ('obj:jargon_linguistic',2,'fact','fact','','Жаргон содержит слова и выражения, связанные с группой или профессией.','world:linguistics/350'),
 ('obj:neologism_linguistic',3,'fact','fact','','Неологизм возникает при появлении нового предмета, явления или понятия.','world:linguistics/350'),
 ('obj:archaism_linguistic',2,'fact','fact','','Архаизм сохраняется в исторических текстах или стилизованной речи.','world:linguistics/350'),
 ('obj:collocation_linguistic',2,'fact','fact','','Коллокация допускает не любые, а характерные для языка сочетания слов.','world:linguistics/350'),
 ('obj:onomastics_linguistic',2,'fact','fact','','Ономастика изучает имена людей, географические названия и другие собственные имена.','world:linguistics/350'),
 ('obj:lexicography_linguistic',2,'fact','fact','','Лексикография создаёт словари и описывает их состав.','world:linguistics/350'),
 ('obj:sociolinguistics_linguistic',2,'fact','fact','','Социолингвистика рассматривает связь языковых вариантов с социальными группами.','world:linguistics/350'),
 ('obj:pragmatics_linguistic',2,'fact','fact','','Прагматика учитывает говорящего, слушающего и ситуацию общения.','world:linguistics/350'),
 ('obj:slang_linguistic',3,'fact','fact','','Сленг обычно употребляется в неофициальном общении.','world:linguistics/350'),
 ('obj:dialectology_linguistic',2,'fact','fact','','Диалектология сравнивает территориальные разновидности языка.','world:linguistics/350'),
 ('obj:connotation_linguistic',3,'fact','fact','','Коннотация может придавать слову положительную, отрицательную или нейтральную окраску.','world:linguistics/350'),
 ('obj:semantic_field_linguistic',3,'fact','fact','','Слова одного семантического поля могут различаться оттенками значения.','world:linguistics/350'),
 ('obj:social_dialect_linguistic',3,'fact','fact','','Социальный диалект связан с употреблением языка определённой социальной группой.','world:linguistics/350');

REPLACE INTO rita_domain_member (domain,concept,source) VALUES
 ('dom:science.linguistics','obj:idiolect','world:linguistics/350'),
 ('dom:science.linguistics','obj:koine_linguistic','world:linguistics/350'),
 ('dom:science.linguistics','obj:jargon_linguistic','world:linguistics/350'),
 ('dom:science.linguistics','obj:neologism_linguistic','world:linguistics/350'),
 ('dom:science.linguistics','obj:archaism_linguistic','world:linguistics/350'),
 ('dom:science.linguistics','obj:collocation_linguistic','world:linguistics/350'),
 ('dom:science.linguistics','obj:onomastics_linguistic','world:linguistics/350'),
 ('dom:science.linguistics','obj:lexicography_linguistic','world:linguistics/350'),
 ('dom:science.linguistics','obj:sociolinguistics_linguistic','world:linguistics/350'),
 ('dom:science.linguistics','obj:pragmatics_linguistic','world:linguistics/350'),
 ('dom:science.linguistics','obj:semantic_field_linguistic','world:linguistics/350'),
 ('dom:science.linguistics','obj:slang_linguistic','world:linguistics/350'),
 ('dom:science.linguistics','obj:dialectology_linguistic','world:linguistics/350'),
 ('dom:science.linguistics','obj:connotation_linguistic','world:linguistics/350'),
 ('dom:science.linguistics','obj:social_dialect_linguistic','world:linguistics/350');
