-- Языкознание, задача 640: виды и части языковых единиц.
-- Метка строк — source = 'world:linguistics/640'.

DELETE FROM rita_concept WHERE source = 'world:linguistics/640';
DELETE FROM rita_relation WHERE source = 'world:linguistics/640';
DELETE FROM rita_essence WHERE source = 'world:linguistics/640';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/640';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:syllable_nucleus_linguistic', 'object', 'ядро', 'слоговое', 'слог:gen_sg', 'n', 'kb', 'world:linguistics/640', 'kb', NULL),
  ('obj:syllable_coda_linguistic', 'object', 'кода', 'слоговая', 'слог:gen_sg', 'f', 'kb', 'world:linguistics/640', 'kb', NULL),
  ('obj:word_stem_linguistic', 'object', 'основа', 'словесная', 'слово:gen_sg', 'f', 'kb', 'world:linguistics/640', 'kb', NULL),
  ('obj:zero_morpheme_linguistic', 'object', 'морфема', 'нулевая', '', 'f', 'kb', 'world:linguistics/640', 'kb', NULL),
  ('obj:grammatical_aspect_linguistic', 'object', 'вид', 'грамматический', '', 'm', 'kb', 'world:linguistics/640', 'kb', NULL),
  ('obj:grammatical_voice_linguistic', 'object', 'залог', 'грамматический', '', 'm', 'kb', 'world:linguistics/640', 'kb', NULL),
  ('obj:linguistic_variety_linguistic', 'object', 'разновидность', 'языковая', '', 'f', 'kb', 'world:linguistics/640', 'kb', NULL),
  ('obj:discourse_topic_linguistic', 'object', 'тема', 'дискурсивная', '', 'f', 'kb', 'world:linguistics/640', 'kb', NULL),
  ('obj:information_focus_linguistic', 'object', 'фокус', 'информационный', '', 'm', 'kb', 'world:linguistics/640', 'kb', NULL),
  ('obj:linguistic_orthography', 'object', 'орфография', 'языковая', '', 'f', 'kb', 'world:linguistics/640', 'kb', NULL),
  ('obj:linguistic_lexicography', 'object', 'лексикография', 'языковая', '', 'f', 'kb', 'world:linguistics/640', 'kb', NULL),
  ('obj:morphological_paradigm_linguistic', 'object', 'парадигма', 'морфологическая', '', 'f', 'kb', 'world:linguistics/640', 'kb', NULL),
  ('obj:word_boundary_linguistic', 'object', 'граница', 'словесная', '', 'f', 'kb', 'world:linguistics/640', 'kb', NULL),
  ('obj:language_standard_linguistic', 'object', 'норма', 'языковая', '', 'f', 'kb', 'world:linguistics/640', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:syllable_nucleus_linguistic', 'is_a', 'obj:syllable', NULL, 1, 'kb', 'world:linguistics/640', 'kb'),
  ('obj:syllable_coda_linguistic', 'is_a', 'obj:syllable', NULL, 1, 'kb', 'world:linguistics/640', 'kb'),
  ('obj:word_stem_linguistic', 'is_a', 'obj:morpheme', NULL, 1, 'kb', 'world:linguistics/640', 'kb'),
  ('obj:zero_morpheme_linguistic', 'is_a', 'obj:morpheme', NULL, 1, 'kb', 'world:linguistics/640', 'kb'),
  ('obj:grammatical_aspect_linguistic', 'is_a', 'obj:grammatical_category', NULL, 1, 'kb', 'world:linguistics/640', 'kb'),
  ('obj:grammatical_voice_linguistic', 'is_a', 'obj:grammatical_category', NULL, 1, 'kb', 'world:linguistics/640', 'kb'),
  ('obj:linguistic_variety_linguistic', 'is_a', 'obj:language', NULL, 1, 'kb', 'world:linguistics/640', 'kb'),
  ('obj:discourse_topic_linguistic', 'is_a', 'obj:semantics', NULL, 1, 'kb', 'world:linguistics/640', 'kb'),
  ('obj:information_focus_linguistic', 'is_a', 'obj:semantics', NULL, 1, 'kb', 'world:linguistics/640', 'kb'),
  ('obj:linguistic_orthography', 'is_a', 'obj:writing', NULL, 1, 'kb', 'world:linguistics/640', 'kb'),
  ('obj:linguistic_lexicography', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:linguistics/640', 'kb'),
  ('obj:morphological_paradigm_linguistic', 'is_a', 'obj:grammar', NULL, 1, 'kb', 'world:linguistics/640', 'kb'),
  ('obj:word_boundary_linguistic', 'is_a', 'obj:language_unit', NULL, 1, 'kb', 'world:linguistics/640', 'kb'),
  ('obj:language_standard_linguistic', 'is_a', 'obj:language', NULL, 1, 'kb', 'world:linguistics/640', 'kb'),
  ('obj:word_stem_linguistic', 'part_of', 'obj:word', NULL, 1, 'kb', 'world:linguistics/640', 'kb'),
  ('obj:grammatical_aspect_linguistic', 'used_for', 'act:describe', NULL, 1, 'kb', 'world:linguistics/640', 'kb'),
  ('obj:grammatical_voice_linguistic', 'used_for', 'act:describe', NULL, 2, 'kb', 'world:linguistics/640', 'kb'),
  ('obj:linguistic_orthography', 'used_for', 'act:write', NULL, 1, 'kb', 'world:linguistics/640', 'kb'),
  ('obj:linguistic_lexicography', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/640', 'kb'),
  ('obj:morphological_paradigm_linguistic', 'has_part', 'obj:word', NULL, 1, 'kb', 'world:linguistics/640', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:syllable_nucleus_linguistic', 1, 'essential', 'is_a', 'obj:syllable', 'Слоговое ядро слога — центральная часть слога, обычно представленная гласным звуком.', 'world:linguistics/640'),
  ('obj:syllable_coda_linguistic', 1, 'essential', 'is_a', 'obj:syllable', 'Слоговая кода слога — часть слога после его ядра, если такая часть есть.', 'world:linguistics/640'),
  ('obj:word_stem_linguistic', 1, 'essential', 'is_a', 'obj:morpheme', 'Словесная основа слова — часть слова, к которой присоединяются словоизменительные аффиксы.', 'world:linguistics/640'),
  ('obj:zero_morpheme_linguistic', 1, 'essential', 'is_a', 'obj:morpheme', 'Нулевая морфема — значимая морфема, не имеющая звукового выражения в данной форме.', 'world:linguistics/640'),
  ('obj:grammatical_aspect_linguistic', 1, 'essential', 'is_a', 'obj:grammatical_category', 'Грамматический вид — категория глагола, показывающая характер протекания действия.', 'world:linguistics/640'),
  ('obj:grammatical_voice_linguistic', 1, 'essential', 'is_a', 'obj:grammatical_category', 'Грамматический залог — категория, показывающая отношение действия к его участникам.', 'world:linguistics/640'),
  ('obj:linguistic_variety_linguistic', 1, 'essential', 'is_a', 'obj:language', 'Языковая разновидность — вариант языка, отличающийся устойчивыми особенностями употребления.', 'world:linguistics/640'),
  ('obj:discourse_topic_linguistic', 1, 'essential', 'is_a', 'obj:semantics', 'Дискурсивная тема — то, о чём говорится в данном высказывании или тексте.', 'world:linguistics/640'),
  ('obj:information_focus_linguistic', 1, 'essential', 'is_a', 'obj:semantics', 'Информационный фокус — часть высказывания, содержащая наиболее значимое или новое сообщение.', 'world:linguistics/640'),
  ('obj:linguistic_orthography', 1, 'essential', 'is_a', 'obj:writing', 'Языковая орфография — система правил письменной передачи языка.', 'world:linguistics/640'),
  ('obj:linguistic_lexicography', 1, 'essential', 'is_a', 'obj:method', 'Языковая лексикография — область и методика составления словарей.', 'world:linguistics/640'),
  ('obj:morphological_paradigm_linguistic', 1, 'essential', 'is_a', 'obj:grammar', 'Морфологическая парадигма — совокупность форм слова или грамматического типа слова.', 'world:linguistics/640'),
  ('obj:word_boundary_linguistic', 1, 'essential', 'is_a', 'obj:language_unit', 'Словесная граница — место раздела между соседними словами в речи или письме.', 'world:linguistics/640'),
  ('obj:language_standard_linguistic', 1, 'essential', 'is_a', 'obj:language', 'Языковая норма — принятое в языковом сообществе правило употребления языковых средств.', 'world:linguistics/640'),
  ('obj:syllable_nucleus_linguistic', 2, 'fact', 'fact', '', 'Слог обычно имеет одно ядро.', 'world:linguistics/640'),
  ('obj:syllable_coda_linguistic', 2, 'fact', 'fact', '', 'Слоговая кода следует за ядром слога.', 'world:linguistics/640'),
  ('obj:zero_morpheme_linguistic', 2, 'fact', 'fact', '', 'Нулевая морфема имеет грамматическое значение без отдельного звука.', 'world:linguistics/640'),
  ('obj:linguistic_variety_linguistic', 2, 'fact', 'fact', '', 'Языковая разновидность может быть диалектом, социальным вариантом или стилем.', 'world:linguistics/640'),
  ('obj:linguistic_orthography', 2, 'fact', 'fact', '', 'Орфография устанавливает правила написания слов.', 'world:linguistics/640'),
  ('obj:morphological_paradigm_linguistic', 2, 'fact', 'fact', '', 'Формы одной парадигмы имеют общую лексему и различаются грамматическими значениями.', 'world:linguistics/640');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:syllable_nucleus_linguistic', 'world:linguistics/640'),
  ('dom:science.linguistics', 'obj:syllable_coda_linguistic', 'world:linguistics/640'),
  ('dom:science.linguistics', 'obj:word_stem_linguistic', 'world:linguistics/640'),
  ('dom:science.linguistics', 'obj:zero_morpheme_linguistic', 'world:linguistics/640'),
  ('dom:science.linguistics', 'obj:grammatical_aspect_linguistic', 'world:linguistics/640'),
  ('dom:science.linguistics', 'obj:grammatical_voice_linguistic', 'world:linguistics/640'),
  ('dom:science.linguistics', 'obj:linguistic_variety_linguistic', 'world:linguistics/640'),
  ('dom:science.linguistics', 'obj:discourse_topic_linguistic', 'world:linguistics/640'),
  ('dom:science.linguistics', 'obj:information_focus_linguistic', 'world:linguistics/640'),
  ('dom:science.linguistics', 'obj:linguistic_orthography', 'world:linguistics/640'),
  ('dom:science.linguistics', 'obj:linguistic_lexicography', 'world:linguistics/640'),
  ('dom:science.linguistics', 'obj:morphological_paradigm_linguistic', 'world:linguistics/640'),
  ('dom:science.linguistics', 'obj:word_boundary_linguistic', 'world:linguistics/640'),
  ('dom:science.linguistics', 'obj:language_standard_linguistic', 'world:linguistics/640');
