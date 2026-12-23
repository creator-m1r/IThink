-- Языкознание, задача 630: типология и языковая компетентность.
-- Метка строк — source = 'world:linguistics/630'.

DELETE FROM rita_concept WHERE source = 'world:linguistics/630';
DELETE FROM rita_relation WHERE source = 'world:linguistics/630';
DELETE FROM rita_essence WHERE source = 'world:linguistics/630';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/630';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:morphosyntax', 'object', 'синтаксис', 'морфологический', 'язык:gen_sg', 'm', 'kb', 'world:linguistics/630', 'kb', NULL),
  ('obj:lexical_semantics', 'object', 'семантика', 'лексический', 'язык:gen_sg', 'f', 'kb', 'world:linguistics/630', 'kb', NULL),
  ('obj:markedness_linguistic', 'object', 'признак', 'маркированный', 'форма:gen_sg', 'm', 'kb', 'world:linguistics/630', 'kb', NULL),
  ('obj:morphological_typology', 'object', 'типология', 'морфологический', 'язык:gen_sg', 'f', 'kb', 'world:linguistics/630', 'kb', NULL),
  ('obj:syntactic_typology', 'object', 'типология', 'синтаксический', 'язык:gen_sg', 'f', 'kb', 'world:linguistics/630', 'kb', NULL),
  ('obj:phonetic_variation', 'object', 'вариативность', 'фонетический', 'произношение:gen_sg', 'f', 'kb', 'world:linguistics/630', 'kb', NULL),
  ('obj:language_proficiency', 'object', 'владение', 'языковой', 'язык:gen_sg', 'n', 'kb', 'world:linguistics/630', 'kb', NULL),
  ('obj:interlanguage_linguistic', 'object', 'язык', 'промежуточный', '', 'm', 'kb', 'world:linguistics/630', 'kb', NULL),
  ('obj:heritage_language_linguistic', 'object', 'язык', 'наследный', '', 'm', 'kb', 'world:linguistics/630', 'kb', NULL),
  ('obj:second_language_linguistic', 'object', 'язык', 'второй', '', 'm', 'kb', 'world:linguistics/630', 'kb', NULL),
  ('obj:language_assessment_linguistic', 'object', 'оценивание', 'языковой', '', 'n', 'kb', 'world:linguistics/630', 'kb', NULL),
  ('obj:communicative_competence_linguistic', 'object', 'компетенция', 'коммуникативный', '', 'f', 'kb', 'world:linguistics/630', 'kb', NULL),
  ('obj:linguistic_competence_linguistic', 'object', 'компетенция', 'языковой', '', 'f', 'kb', 'world:linguistics/630', 'kb', NULL),
  ('obj:language_production_linguistic', 'object', 'порождение', 'речевой', 'речь:gen_sg', 'n', 'kb', 'world:linguistics/630', 'kb', NULL),
  ('obj:language_comprehension_linguistic', 'object', 'понимание', 'речевой', 'речь:gen_sg', 'n', 'kb', 'world:linguistics/630', 'kb', NULL),
  ('obj:discourse_coherence_linguistic', 'object', 'связность', 'дискурсивный', '', 'f', 'kb', 'world:linguistics/630', 'kb', NULL),
  ('obj:language_learning_strategy', 'object', 'стратегия', 'языковой', 'обучение:gen_sg', 'f', 'kb', 'world:linguistics/630', 'kb', NULL),
  ('obj:linguistic_evidence', 'object', 'доказательство', 'лингвистический', 'вывод:gen_sg', 'n', 'kb', 'world:linguistics/630', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:morphosyntax', 'is_a', 'obj:syntax', NULL, 1, 'kb', 'world:linguistics/630', 'kb'),
  ('obj:lexical_semantics', 'is_a', 'obj:semantics', NULL, 1, 'kb', 'world:linguistics/630', 'kb'),
  ('obj:markedness_linguistic', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/630', 'kb'),
  ('obj:morphological_typology', 'is_a', 'obj:linguistic_typology', NULL, 1, 'kb', 'world:linguistics/630', 'kb'),
  ('obj:syntactic_typology', 'is_a', 'obj:linguistic_typology', NULL, 1, 'kb', 'world:linguistics/630', 'kb'),
  ('obj:phonetic_variation', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/630', 'kb'),
  ('obj:language_proficiency', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/630', 'kb'),
  ('obj:interlanguage_linguistic', 'is_a', 'obj:language', NULL, 1, 'kb', 'world:linguistics/630', 'kb'),
  ('obj:heritage_language_linguistic', 'is_a', 'obj:language', NULL, 1, 'kb', 'world:linguistics/630', 'kb'),
  ('obj:second_language_linguistic', 'is_a', 'obj:language', NULL, 1, 'kb', 'world:linguistics/630', 'kb'),
  ('obj:language_assessment_linguistic', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:linguistics/630', 'kb'),
  ('obj:communicative_competence_linguistic', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/630', 'kb'),
  ('obj:linguistic_competence_linguistic', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/630', 'kb'),
  ('obj:language_production_linguistic', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:linguistics/630', 'kb'),
  ('obj:language_comprehension_linguistic', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:linguistics/630', 'kb'),
  ('obj:discourse_coherence_linguistic', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/630', 'kb'),
  ('obj:language_learning_strategy', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:linguistics/630', 'kb'),
  ('obj:linguistic_evidence', 'is_a', 'obj:knowledge', NULL, 1, 'kb', 'world:linguistics/630', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:morphosyntax', 1, 'essential', 'is_a', 'obj:syntax', 'Морфологический синтаксис языка — раздел языкознания, изучающий связь грамматической формы и синтаксической функции.', 'world:linguistics/630'),
  ('obj:lexical_semantics', 1, 'essential', 'is_a', 'obj:semantics', 'Лексическая семантика языка — раздел семантики, изучающий значения слов и отношения между ними.', 'world:linguistics/630'),
  ('obj:markedness_linguistic', 1, 'essential', 'is_a', 'obj:feature', 'Маркированный признак формы — признак языковой формы, отличающий её от нейтральной или немаркированной формы.', 'world:linguistics/630'),
  ('obj:morphological_typology', 1, 'essential', 'is_a', 'obj:linguistic_typology', 'Морфологическая типология языка — типология языков по способам построения слов и выражения грамматических значений.', 'world:linguistics/630'),
  ('obj:syntactic_typology', 1, 'essential', 'is_a', 'obj:linguistic_typology', 'Синтаксическая типология — типология языков по устройству предложений и отношениям между их частями.', 'world:linguistics/630'),
  ('obj:phonetic_variation', 1, 'essential', 'is_a', 'obj:phenomenon', 'Фонетическая вариативность произношения — явление, при котором один звук или его произношение имеет несколько вариантов.', 'world:linguistics/630'),
  ('obj:language_proficiency', 1, 'essential', 'is_a', 'obj:feature', 'Языковое владение языка — степень способности человека понимать и использовать язык.', 'world:linguistics/630'),
  ('obj:interlanguage_linguistic', 1, 'essential', 'is_a', 'obj:language', 'Промежуточный язык — система, складывающаяся у изучающего второй язык в процессе его освоения.', 'world:linguistics/630'),
  ('obj:heritage_language_linguistic', 1, 'essential', 'is_a', 'obj:language', 'Наследный язык — язык, усвоенный в семье или общине и связанный с культурным наследием человека.', 'world:linguistics/630'),
  ('obj:second_language_linguistic', 1, 'essential', 'is_a', 'obj:language', 'Второй язык — язык, который человек осваивает после первого языка.', 'world:linguistics/630'),
  ('obj:language_assessment_linguistic', 1, 'essential', 'is_a', 'obj:activity', 'Языковое оценивание — деятельность по определению уровня языковых знаний и умений.', 'world:linguistics/630'),
  ('obj:communicative_competence_linguistic', 1, 'essential', 'is_a', 'obj:feature', 'Коммуникативная компетенция — способность уместно использовать язык в разных ситуациях общения.', 'world:linguistics/630'),
  ('obj:linguistic_competence_linguistic', 1, 'essential', 'is_a', 'obj:feature', 'Языковая компетенция — знание системы языка и умение строить соответствующие ей высказывания.', 'world:linguistics/630'),
  ('obj:language_production_linguistic', 1, 'essential', 'is_a', 'obj:activity', 'Речевое порождение речи — деятельность по замыслу и построению устного или письменного высказывания.', 'world:linguistics/630'),
  ('obj:language_comprehension_linguistic', 1, 'essential', 'is_a', 'obj:activity', 'Речевое понимание речи — деятельность по извлечению смысла из устного или письменного высказывания.', 'world:linguistics/630'),
  ('obj:discourse_coherence_linguistic', 1, 'essential', 'is_a', 'obj:feature', 'Дискурсивная связность — признак текста или разговора, при котором его части образуют осмысленное целое.', 'world:linguistics/630'),
  ('obj:language_learning_strategy', 1, 'essential', 'is_a', 'obj:method', 'Языковая стратегия обучения — способ планировать и выполнять действия для освоения языка.', 'world:linguistics/630'),
  ('obj:linguistic_evidence', 1, 'essential', 'is_a', 'obj:knowledge', 'Лингвистическое доказательство вывода — обоснование вывода данными о языке и способом их анализа.', 'world:linguistics/630');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:morphosyntax', 2, 'fact', 'fact', '', 'Морфосинтаксис рассматривает грамматические признаки, выраженные формой слова и его ролью в предложении.', 'world:linguistics/630'),
  ('obj:lexical_semantics', 2, 'fact', 'fact', '', 'Лексическая семантика изучает многозначность, синонимию и антонимию.', 'world:linguistics/630'),
  ('obj:markedness_linguistic', 2, 'fact', 'fact', '', 'Маркированная форма обычно имеет дополнительное значение или специальное ограничение употребления.', 'world:linguistics/630'),
  ('obj:morphological_typology', 2, 'fact', 'fact', '', 'Морфологическая типология сопоставляет языки по способам соединения морфем.', 'world:linguistics/630'),
  ('obj:syntactic_typology', 2, 'fact', 'fact', '', 'Синтаксическая типология сравнивает порядок слов и способы выражения синтаксических отношений.', 'world:linguistics/630'),
  ('obj:phonetic_variation', 2, 'fact', 'fact', '', 'Фонетическая вариативность может зависеть от говорящего, стиля речи и положения звука.', 'world:linguistics/630'),
  ('obj:language_proficiency', 2, 'fact', 'fact', '', 'Языковое владение может различаться по пониманию, говорению, чтению и письму.', 'world:linguistics/630'),
  ('obj:interlanguage_linguistic', 2, 'fact', 'fact', '', 'Промежуточный язык может содержать устойчивые особенности, отсутствующие в первом и изучаемом языках.', 'world:linguistics/630'),
  ('obj:heritage_language_linguistic', 2, 'fact', 'fact', '', 'Наследный язык может использоваться неравномерно в семье, образовании и общественной жизни.', 'world:linguistics/630'),
  ('obj:second_language_linguistic', 2, 'fact', 'fact', '', 'Второй язык может быть усвоен в любом возрасте и при разных условиях обучения.', 'world:linguistics/630'),
  ('obj:language_assessment_linguistic', 2, 'fact', 'fact', '', 'Языковое оценивание используют для описания уровня и проверки отдельных языковых умений.', 'world:linguistics/630'),
  ('obj:communicative_competence_linguistic', 2, 'fact', 'fact', '', 'Коммуникативная компетенция включает учёт цели, собеседника и ситуации общения.', 'world:linguistics/630'),
  ('obj:linguistic_competence_linguistic', 2, 'fact', 'fact', '', 'Языковая компетенция включает знания о звуках, словах и грамматических правилах.', 'world:linguistics/630'),
  ('obj:language_production_linguistic', 2, 'fact', 'fact', '', 'Речевое порождение включает выбор содержания, слов и грамматической формы.', 'world:linguistics/630'),
  ('obj:language_comprehension_linguistic', 2, 'fact', 'fact', '', 'Речевое понимание опирается на языковые знания и контекст высказывания.', 'world:linguistics/630'),
  ('obj:discourse_coherence_linguistic', 2, 'fact', 'fact', '', 'Дискурсивная связность поддерживается логическими отношениями и общей темой.', 'world:linguistics/630'),
  ('obj:language_learning_strategy', 2, 'fact', 'fact', '', 'Языковые стратегии обучения включают повторение, планирование и проверку понимания.', 'world:linguistics/630'),
  ('obj:linguistic_evidence', 2, 'fact', 'fact', '', 'Лингвистическое доказательство должно быть связано с наблюдаемыми языковыми данными.', 'world:linguistics/630');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:morphosyntax', 'world:linguistics/630'),
  ('dom:science.linguistics', 'obj:lexical_semantics', 'world:linguistics/630'),
  ('dom:science.linguistics', 'obj:markedness_linguistic', 'world:linguistics/630'),
  ('dom:science.linguistics', 'obj:morphological_typology', 'world:linguistics/630'),
  ('dom:science.linguistics', 'obj:syntactic_typology', 'world:linguistics/630'),
  ('dom:science.linguistics', 'obj:phonetic_variation', 'world:linguistics/630'),
  ('dom:science.linguistics', 'obj:language_proficiency', 'world:linguistics/630'),
  ('dom:science.linguistics', 'obj:interlanguage_linguistic', 'world:linguistics/630'),
  ('dom:science.linguistics', 'obj:heritage_language_linguistic', 'world:linguistics/630'),
  ('dom:science.linguistics', 'obj:second_language_linguistic', 'world:linguistics/630'),
  ('dom:science.linguistics', 'obj:language_assessment_linguistic', 'world:linguistics/630'),
  ('dom:science.linguistics', 'obj:communicative_competence_linguistic', 'world:linguistics/630'),
  ('dom:science.linguistics', 'obj:linguistic_competence_linguistic', 'world:linguistics/630'),
  ('dom:science.linguistics', 'obj:language_production_linguistic', 'world:linguistics/630'),
  ('dom:science.linguistics', 'obj:language_comprehension_linguistic', 'world:linguistics/630'),
  ('dom:science.linguistics', 'obj:discourse_coherence_linguistic', 'world:linguistics/630'),
  ('dom:science.linguistics', 'obj:language_learning_strategy', 'world:linguistics/630'),
  ('dom:science.linguistics', 'obj:linguistic_evidence', 'world:linguistics/630');
