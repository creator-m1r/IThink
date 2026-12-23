-- Языкознание, задача 220: виды языковых единиц, явления и методы.
-- Метка строк — source = 'world:linguistics/220'.

DELETE FROM rita_concept WHERE source = 'world:linguistics/220';
DELETE FROM rita_relation WHERE source = 'world:linguistics/220';
DELETE FROM rita_essence WHERE source = 'world:linguistics/220';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/220';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:dialect_linguistic', 'object', 'язык', 'диалектный', '', 'm', 'kb', 'world:linguistics/220', 'kb', NULL),
  ('obj:idiolect_linguistic', 'object', 'язык', 'индивидуальный', '', 'm', 'kb', 'world:linguistics/220', 'kb', NULL),
  ('obj:sociolect_linguistic', 'object', 'язык', 'социальный', '', 'm', 'kb', 'world:linguistics/220', 'kb', NULL),
  ('obj:register_linguistic', 'object', 'стиль', 'речевой', '', 'm', 'kb', 'world:linguistics/220', 'kb', NULL),
  ('obj:grapheme_linguistic', 'object', 'единица', 'письменная', 'письмо:gen_sg', 'f', 'kb', 'world:linguistics/220', 'kb', NULL),
  ('obj:syllable_linguistic', 'object', 'часть', 'слоговая', 'слово:gen_sg', 'f', 'kb', 'world:linguistics/220', 'kb', NULL),
  ('obj:stress_linguistic', 'object', 'ударение', 'словесный', '', 'n', 'kb', 'world:linguistics/220', 'kb', NULL),
  ('obj:intonation_linguistic', 'object', 'интонация', 'речевая', '', 'f', 'kb', 'world:linguistics/220', 'kb', NULL),
  ('obj:clause_linguistic', 'object', 'часть', 'предикативная', 'предложение:gen_sg', 'f', 'kb', 'world:linguistics/220', 'kb', NULL),
  ('obj:phrase_linguistic', 'object', 'сочетание', 'словесный', '', 'n', 'kb', 'world:linguistics/220', 'kb', NULL),
  ('obj:field_linguistics', 'object', 'метод', 'полевой', '', 'm', 'kb', 'world:linguistics/220', 'kb', NULL),
  ('obj:comparative_method_linguistic', 'object', 'метод', 'сравнительный', '', 'm', 'kb', 'world:linguistics/220', 'kb', NULL),
  ('obj:corpus_linguistic', 'object', 'корпус', 'языковой', '', 'm', 'kb', 'world:linguistics/220', 'kb', NULL),
  ('obj:transcription_linguistic', 'object', 'запись', 'фонетический', '', 'f', 'kb', 'world:linguistics/220', 'kb', NULL),
  ('obj:transliteration_linguistic', 'object', 'передача', 'буквенный', '', 'f', 'kb', 'world:linguistics/220', 'kb', NULL),
  ('obj:language_contact_linguistic', 'object', 'контакт', 'языковой', '', 'm', 'kb', 'world:linguistics/220', 'kb', NULL),
  ('obj:borrowing_linguistic', 'object', 'заимствование', 'языковое', '', 'n', 'kb', 'world:linguistics/220', 'kb', NULL),
  ('obj:semantic_shift_linguistic', 'object', 'изменение', 'семантический', '', 'n', 'kb', 'world:linguistics/220', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:dialect_linguistic', 'is_a', 'obj:language', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:idiolect_linguistic', 'is_a', 'obj:language', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:sociolect_linguistic', 'is_a', 'obj:language', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:register_linguistic', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:grapheme_linguistic', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:syllable_linguistic', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:stress_linguistic', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:intonation_linguistic', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:clause_linguistic', 'is_a', 'obj:sentence', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:phrase_linguistic', 'is_a', 'obj:word', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:field_linguistics', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:comparative_method_linguistic', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:corpus_linguistic', 'is_a', 'obj:text', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:transcription_linguistic', 'is_a', 'obj:writing', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:transliteration_linguistic', 'is_a', 'obj:writing', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:language_contact_linguistic', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:borrowing_linguistic', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:semantic_shift_linguistic', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:word', 'has_part', 'obj:syllable_linguistic', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:word', 'has_part', 'obj:stress_linguistic', NULL, 2, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:field_linguistics', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:comparative_method_linguistic', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:corpus_linguistic', 'used_for', 'act:read', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:transcription_linguistic', 'used_for', 'act:write', NULL, 1, 'kb', 'world:linguistics/220', 'kb'),
  ('obj:transliteration_linguistic', 'used_for', 'act:write', NULL, 1, 'kb', 'world:linguistics/220', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:dialect_linguistic', 1, 'essential', 'is_a', 'obj:language', 'диалектный язык — разновидность языка, распространённая на определённой территории или среди определённой группы людей', 'world:linguistics/220 — Большая российская энциклопедия, статья «Диалект»'),
  ('obj:idiolect_linguistic', 1, 'essential', 'is_a', 'obj:language', 'индивидуальный язык — индивидуальная разновидность языка, которой пользуется отдельный человек', 'world:linguistics/220 — Большая российская энциклопедия, статья «Идиолект»'),
  ('obj:sociolect_linguistic', 1, 'essential', 'is_a', 'obj:language', 'социальный язык — разновидность языка, характерная для социальной группы', 'world:linguistics/220 — Большая российская энциклопедия, статья «Социолект»'),
  ('obj:register_linguistic', 1, 'essential', 'is_a', 'obj:feature', 'речевой стиль — разновидность употребления языка, выбираемая в зависимости от ситуации общения', 'world:linguistics/220 — учебник общего языкознания'),
  ('obj:grapheme_linguistic', 1, 'essential', 'is_a', 'obj:notion', 'письменная единица письма — минимальная единица письменной системы, служащая для обозначения языковой единицы', 'world:linguistics/220 — Большая российская энциклопедия, статья «Графема»'),
  ('obj:syllable_linguistic', 1, 'essential', 'is_a', 'obj:notion', 'слоговая часть слова — произносительная часть слова, объединённая вокруг гласного звука', 'world:linguistics/220 — учебник фонетики'),
  ('obj:stress_linguistic', 1, 'essential', 'is_a', 'obj:feature', 'словесное ударение — выделение одного слога в слове силой, длительностью или высотой голоса', 'world:linguistics/220 — Большая российская энциклопедия, статья «Ударение»'),
  ('obj:intonation_linguistic', 1, 'essential', 'is_a', 'obj:feature', 'речевая интонация — изменение высоты, силы и длительности голоса, организующее звучащую речь', 'world:linguistics/220 — учебник фонетики'),
  ('obj:clause_linguistic', 1, 'essential', 'is_a', 'obj:sentence', 'предикативная часть предложения — часть сложного предложения, имеющая грамматическую основу', 'world:linguistics/220 — учебник синтаксиса'),
  ('obj:phrase_linguistic', 1, 'essential', 'is_a', 'obj:word', 'словесное сочетание — соединение двух или более знаменательных слов, связанных по смыслу и грамматически', 'world:linguistics/220 — учебник синтаксиса'),
  ('obj:field_linguistics', 1, 'essential', 'is_a', 'obj:method', 'полевой метод — исследование языка по данным, собранным непосредственно у его носителей', 'world:linguistics/220 — учебник общего языкознания'),
  ('obj:comparative_method_linguistic', 1, 'essential', 'is_a', 'obj:method', 'сравнительный метод — сопоставление языков для установления их родства и исторических соответствий', 'world:linguistics/220 — Большая российская энциклопедия, статья «Сравнительно-историческое языкознание»'),
  ('obj:corpus_linguistic', 1, 'essential', 'is_a', 'obj:text', 'языковой корпус — собрание текстов, отобранных и размеченных для изучения языка', 'world:linguistics/220 — Большая российская энциклопедия, статья «Корпусная лингвистика»'),
  ('obj:transcription_linguistic', 1, 'essential', 'is_a', 'obj:writing', 'фонетическая запись — запись звучащей речи специальными знаками', 'world:linguistics/220 — учебник фонетики'),
  ('obj:transliteration_linguistic', 1, 'essential', 'is_a', 'obj:writing', 'буквенная передача — передача букв одного письма буквами другого письма', 'world:linguistics/220 — справочник по письменностям'),
  ('obj:language_contact_linguistic', 1, 'essential', 'is_a', 'obj:phenomenon', 'языковой контакт — взаимодействие языков или их носителей, при котором языки влияют друг на друга', 'world:linguistics/220 — Большая российская энциклопедия, статья «Языковые контакты»'),
  ('obj:borrowing_linguistic', 1, 'essential', 'is_a', 'obj:phenomenon', 'языковое заимствование — переход единицы или модели из одного языка в другой', 'world:linguistics/220 — Большая российская энциклопедия, статья «Заимствование»'),
  ('obj:semantic_shift_linguistic', 1, 'essential', 'is_a', 'obj:phenomenon', 'семантическое изменение — изменение значения языковой единицы в ходе развития языка', 'world:linguistics/220 — учебник исторической семасиологии');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:dialect_linguistic', 'world:linguistics/220'),
  ('dom:science.linguistics', 'obj:idiolect_linguistic', 'world:linguistics/220'),
  ('dom:science.linguistics', 'obj:sociolect_linguistic', 'world:linguistics/220'),
  ('dom:science.linguistics', 'obj:register_linguistic', 'world:linguistics/220'),
  ('dom:science.linguistics', 'obj:grapheme_linguistic', 'world:linguistics/220'),
  ('dom:science.linguistics', 'obj:syllable_linguistic', 'world:linguistics/220'),
  ('dom:science.linguistics', 'obj:stress_linguistic', 'world:linguistics/220'),
  ('dom:science.linguistics', 'obj:intonation_linguistic', 'world:linguistics/220'),
  ('dom:science.linguistics', 'obj:clause_linguistic', 'world:linguistics/220'),
  ('dom:science.linguistics', 'obj:phrase_linguistic', 'world:linguistics/220'),
  ('dom:science.linguistics', 'obj:field_linguistics', 'world:linguistics/220'),
  ('dom:science.linguistics', 'obj:comparative_method_linguistic', 'world:linguistics/220'),
  ('dom:science.linguistics', 'obj:corpus_linguistic', 'world:linguistics/220'),
  ('dom:science.linguistics', 'obj:transcription_linguistic', 'world:linguistics/220'),
  ('dom:science.linguistics', 'obj:transliteration_linguistic', 'world:linguistics/220'),
  ('dom:science.linguistics', 'obj:language_contact_linguistic', 'world:linguistics/220'),
  ('dom:science.linguistics', 'obj:borrowing_linguistic', 'world:linguistics/220'),
  ('dom:science.linguistics', 'obj:semantic_shift_linguistic', 'world:linguistics/220');
