-- Языкознание, задача 210: новые понятия и связи.
-- Метка строк — source = 'world:linguistics/210'.

DELETE FROM rita_concept WHERE source = 'world:linguistics/210';
DELETE FROM rita_relation WHERE source = 'world:linguistics/210';
DELETE FROM rita_essence WHERE source = 'world:linguistics/210';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/210';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:phonology', 'object', 'фонология', '', '', 'f', 'kb', 'world:linguistics/210', 'kb', NULL),
  ('obj:allophone', 'object', 'вариант', 'фонетический', 'фонема:gen_sg', 'm', 'kb', 'world:linguistics/210', 'kb', NULL),
  ('obj:vowel', 'object', 'звук', 'гласный', 'речь:gen_sg', 'm', 'kb', 'world:linguistics/210', 'kb', NULL),
  ('obj:consonant', 'object', 'звук', 'согласный', 'речь:gen_sg', 'm', 'kb', 'world:linguistics/210', 'kb', NULL),
  ('obj:phonotactics', 'object', 'фонетика', 'сочетаемость', '', 'f', 'kb', 'world:linguistics/210', 'kb', NULL),
  ('obj:language_family', 'object', 'семья', 'языковая', '', 'f', 'kb', 'world:linguistics/210', 'kb', NULL),
  ('obj:proto_language', 'object', 'язык', 'праязыковой', '', 'm', 'kb', 'world:linguistics/210', 'kb', NULL),
  ('obj:language_change', 'object', 'изменение', 'языковое', '', 'n', 'kb', 'world:linguistics/210', 'kb', NULL),
  ('obj:sociolinguistics', 'object', 'языкознание', 'социолингвистический', '', 'n', 'kb', 'world:linguistics/210', 'kb', NULL),
  ('obj:psycholinguistics', 'object', 'языкознание', 'психолингвистический', '', 'n', 'kb', 'world:linguistics/210', 'kb', NULL),
  ('obj:pragmatics', 'object', 'языкознание', 'прагматический', '', 'n', 'kb', 'world:linguistics/210', 'kb', NULL),
  ('obj:discourse', 'object', 'речь', 'связная', '', 'f', 'kb', 'world:linguistics/210', 'kb', NULL),
  ('obj:cohesion', 'object', 'связность', 'текстовый', '', 'f', 'kb', 'world:linguistics/210', 'kb', NULL),
  ('obj:derivation', 'object', 'образование', 'словообразовательный', '', 'n', 'kb', 'world:linguistics/210', 'kb', NULL),
  ('obj:inflection', 'object', 'изменение', 'словоизменительный', '', 'n', 'kb', 'world:linguistics/210', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:phonology', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:linguistics/210', 'kb'),
  ('obj:allophone', 'is_a', 'obj:speech_sound', NULL, 1, 'kb', 'world:linguistics/210', 'kb'),
  ('obj:vowel', 'is_a', 'obj:speech_sound', NULL, 1, 'kb', 'world:linguistics/210', 'kb'),
  ('obj:consonant', 'is_a', 'obj:speech_sound', NULL, 1, 'kb', 'world:linguistics/210', 'kb'),
  ('obj:phonotactics', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:linguistics/210', 'kb'),
  ('obj:language_family', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:linguistics/210', 'kb'),
  ('obj:proto_language', 'is_a', 'obj:language', NULL, 1, 'kb', 'world:linguistics/210', 'kb'),
  ('obj:language_change', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:linguistics/210', 'kb'),
  ('obj:sociolinguistics', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:linguistics/210', 'kb'),
  ('obj:psycholinguistics', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:linguistics/210', 'kb'),
  ('obj:pragmatics', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:linguistics/210', 'kb'),
  ('obj:discourse', 'is_a', 'obj:speech', NULL, 1, 'kb', 'world:linguistics/210', 'kb'),
  ('obj:cohesion', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/210', 'kb'),
  ('obj:derivation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:linguistics/210', 'kb'),
  ('obj:inflection', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:linguistics/210', 'kb'),
  ('obj:phonology', 'has_part', 'obj:phoneme', NULL, 1, 'kb', 'world:linguistics/210', 'kb'),
  ('obj:language_family', 'has_part', 'obj:language', NULL, 1, 'kb', 'world:linguistics/210', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:phonology', 1, 'essential', 'is_a', 'obj:science', 'фонология — раздел языкознания о звуковой системе языка и её функционировании.', 'world:linguistics/210'),
  ('obj:allophone', 1, 'essential', 'is_a', 'obj:speech_sound', 'фонетический вариант фонемы — конкретная реализация фонемы, зависящая от положения в слове и окружения.', 'world:linguistics/210'),
  ('obj:vowel', 1, 'essential', 'is_a', 'obj:speech_sound', 'гласный звук речи — звук, который образуется без преграды для воздушной струи.', 'world:linguistics/210'),
  ('obj:consonant', 1, 'essential', 'is_a', 'obj:speech_sound', 'согласный звук речи — звук, который образуется с преградой или сужением для воздушной струи.', 'world:linguistics/210'),
  ('obj:phonotactics', 1, 'essential', 'is_a', 'obj:science', 'сочетаемость фонетика — раздел языкознания о допустимых сочетаниях звуков языка.', 'world:linguistics/210'),
  ('obj:language_family', 1, 'essential', 'is_a', 'obj:notion', 'языковая семья — совокупность языков, происходящих от общего праязыка.', 'world:linguistics/210'),
  ('obj:proto_language', 1, 'essential', 'is_a', 'obj:language', 'праязыковой язык — предполагаемый общий предок родственных языков.', 'world:linguistics/210'),
  ('obj:language_change', 1, 'essential', 'is_a', 'obj:activity', 'языковое изменение — процесс преобразования языка во времени.', 'world:linguistics/210'),
  ('obj:sociolinguistics', 1, 'essential', 'is_a', 'obj:science', 'социолингвистическое языкознание — раздел языкознания о связи языка и общественной жизни.', 'world:linguistics/210'),
  ('obj:psycholinguistics', 1, 'essential', 'is_a', 'obj:science', 'психолингвистическое языкознание — раздел языкознания о порождении, понимании и усвоении речи.', 'world:linguistics/210'),
  ('obj:pragmatics', 1, 'essential', 'is_a', 'obj:science', 'прагматическое языкознание — раздел языкознания об использовании высказываний в контексте общения.', 'world:linguistics/210'),
  ('obj:discourse', 1, 'essential', 'is_a', 'obj:speech', 'связная речь — речь, рассматриваемая как последовательность высказываний в ситуации общения.', 'world:linguistics/210'),
  ('obj:cohesion', 1, 'essential', 'is_a', 'obj:feature', 'текстовая связность — свойство текста, при котором его части формально и грамматически связаны.', 'world:linguistics/210'),
  ('obj:derivation', 1, 'essential', 'is_a', 'obj:activity', 'словообразовательное образование — создание нового слова на основе другого слова или основы.', 'world:linguistics/210'),
  ('obj:inflection', 1, 'essential', 'is_a', 'obj:activity', 'словоизменительное изменение — образование форм одного слова без создания новой лексемы.', 'world:linguistics/210'),
  ('obj:phonology', 2, 'fact', 'fact', '', 'Фонология изучает фонемы и их противопоставления в языке.', 'world:linguistics/210'),
  ('obj:phonology', 3, 'fact', 'fact', '', 'Фонема различает значения слов в данном языке.', 'world:linguistics/210'),
  ('obj:allophone', 2, 'fact', 'fact', '', 'Аллофоны одной фонемы не образуют самостоятельного смыслового противопоставления.', 'world:linguistics/210'),
  ('obj:language_family', 2, 'fact', 'fact', '', 'Языки одной семьи имеют исторически общее происхождение.', 'world:linguistics/210'),
  ('obj:language_change', 2, 'fact', 'fact', '', 'Языковые изменения могут происходить в звуковом, грамматическом и лексическом строе.', 'world:linguistics/210'),
  ('obj:sociolinguistics', 2, 'fact', 'fact', '', 'Социолингвистика изучает различия речи социальных групп.', 'world:linguistics/210'),
  ('obj:psycholinguistics', 2, 'fact', 'fact', '', 'Психолингвистика исследует процессы понимания и производства речи.', 'world:linguistics/210'),
  ('obj:pragmatics', 2, 'fact', 'fact', '', 'Прагматический смысл высказывания зависит от контекста общения.', 'world:linguistics/210'),
  ('obj:discourse', 2, 'fact', 'fact', '', 'Дискурс включает высказывания и ситуацию их использования.', 'world:linguistics/210'),
  ('obj:derivation', 2, 'fact', 'fact', '', 'Словообразование может использовать приставки и суффиксы.', 'world:linguistics/210'),
  ('obj:inflection', 2, 'fact', 'fact', '', 'Словоизменение выражает грамматические значения формы слова.', 'world:linguistics/210');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:phonology', 'world:linguistics/210'),
  ('dom:science.linguistics', 'obj:allophone', 'world:linguistics/210'),
  ('dom:science.linguistics', 'obj:vowel', 'world:linguistics/210'),
  ('dom:science.linguistics', 'obj:consonant', 'world:linguistics/210'),
  ('dom:science.linguistics', 'obj:phonotactics', 'world:linguistics/210'),
  ('dom:science.linguistics', 'obj:language_family', 'world:linguistics/210'),
  ('dom:science.linguistics', 'obj:proto_language', 'world:linguistics/210'),
  ('dom:science.linguistics', 'obj:language_change', 'world:linguistics/210'),
  ('dom:science.linguistics', 'obj:sociolinguistics', 'world:linguistics/210'),
  ('dom:science.linguistics', 'obj:psycholinguistics', 'world:linguistics/210'),
  ('dom:science.linguistics', 'obj:pragmatics', 'world:linguistics/210'),
  ('dom:science.linguistics', 'obj:discourse', 'world:linguistics/210'),
  ('dom:science.linguistics', 'obj:cohesion', 'world:linguistics/210'),
  ('dom:science.linguistics', 'obj:derivation', 'world:linguistics/210'),
  ('dom:science.linguistics', 'obj:inflection', 'world:linguistics/210');
