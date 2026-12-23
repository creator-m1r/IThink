-- Языкознание, задача 60: основные понятия о звуковом строе, составе слова,
-- разделах языкознания, лексике и разновидностях русского языка.
-- Метка строк — source = 'world:linguistics/160'. Договор: Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Фонема», «Морфема»,
-- «Фонетика», «Морфология», «Синтаксис», «Семантика», «Лексика», «Диалект»;
-- школьный учебник русского языка.

DELETE FROM rita_concept WHERE source = 'world:linguistics/160';
DELETE FROM rita_relation WHERE source = 'world:linguistics/160';
DELETE FROM rita_essence WHERE source = 'world:linguistics/160';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/160';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:root_morpheme', 'object', 'корень', '', 'слово:gen_sg', 'm', 'kb', 'world:linguistics/160', 'kb', NULL),
  ('obj:prefix_morpheme', 'object', 'приставка', '', '', 'f', 'kb', 'world:linguistics/160', 'kb', NULL),
  ('obj:suffix_morpheme', 'object', 'суффикс', '', '', 'm', 'kb', 'world:linguistics/160', 'kb', NULL),
  ('obj:ending_morpheme', 'object', 'окончание', '', '', 'n', 'kb', 'world:linguistics/160', 'kb', NULL),
  ('obj:word_stem', 'object', 'основа', '', 'слово:gen_sg', 'f', 'kb', 'world:linguistics/160', 'kb', NULL),
  ('obj:lexicon', 'object', 'лексика', '', '', 'f', 'kb', 'world:linguistics/160', 'kb', NULL),
  ('obj:linguistic_meaning', 'object', 'значение', '', 'языковой:gen_sg', 'n', 'kb', 'world:linguistics/160', 'kb', NULL),
  ('obj:phraseologism', 'object', 'фразеологизм', '', '', 'm', 'kb', 'world:linguistics/160', 'kb', NULL),
  ('obj:term', 'object', 'термин', '', '', 'm', 'kb', 'world:linguistics/160', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:root_morpheme', 'is_a', 'obj:morpheme', NULL, 1, 'kb', 'world:linguistics/160', 'kb'),
  ('obj:prefix_morpheme', 'is_a', 'obj:morpheme', NULL, 1, 'kb', 'world:linguistics/160', 'kb'),
  ('obj:suffix_morpheme', 'is_a', 'obj:morpheme', NULL, 1, 'kb', 'world:linguistics/160', 'kb'),
  ('obj:ending_morpheme', 'is_a', 'obj:morpheme', NULL, 1, 'kb', 'world:linguistics/160', 'kb'),
  ('obj:word_stem', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:linguistics/160', 'kb'),
  ('obj:lexicon', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:linguistics/160', 'kb'),
  ('obj:linguistic_meaning', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:linguistics/160', 'kb'),
  ('obj:phraseologism', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:linguistics/160', 'kb'),
  ('obj:term', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:linguistics/160', 'kb'),
  ('obj:language', 'has_part', 'obj:phoneme', NULL, 4, 'kb', 'world:linguistics/160', 'kb'),
  ('obj:word', 'has_part', 'obj:morpheme', NULL, 2, 'kb', 'world:linguistics/160', 'kb'),
  ('obj:grammar', 'has_part', 'obj:morphology', NULL, 2, 'kb', 'world:linguistics/160', 'kb'),
  ('obj:grammar', 'has_part', 'obj:syntax', NULL, 3, 'kb', 'world:linguistics/160', 'kb'),
  ('obj:language', 'has_part', 'obj:lexicon', NULL, 5, 'kb', 'world:linguistics/160', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:root_morpheme', 1, 'essential', 'is_a', 'obj:morpheme', 'корень слова — главная значимая часть слова, общая для родственных слов', 'world:linguistics/160 — учебник русского языка, 5 класс'),
  ('obj:prefix_morpheme', 1, 'essential', 'is_a', 'obj:morpheme', 'приставка — значимая часть слова, стоящая перед корнем и образующая новое слово или его форму', 'world:linguistics/160 — учебник русского языка, 5 класс'),
  ('obj:suffix_morpheme', 1, 'essential', 'is_a', 'obj:morpheme', 'суффикс — значимая часть слова, стоящая после корня и образующая слово или его форму', 'world:linguistics/160 — учебник русского языка, 5 класс'),
  ('obj:ending_morpheme', 1, 'essential', 'is_a', 'obj:morpheme', 'окончание — изменяемая часть слова, которая выражает его грамматическое значение', 'world:linguistics/160 — учебник русского языка, 5 класс'),
  ('obj:word_stem', 1, 'essential', 'is_a', 'obj:notion', 'основа слова — часть изменяемого слова без окончания', 'world:linguistics/160 — учебник русского языка, 5 класс'),
  ('obj:lexicon', 1, 'essential', 'is_a', 'obj:notion', 'лексика — совокупность слов языка или его словарный состав', 'world:linguistics/160 — Большая российская энциклопедия, статья «Лексика»'),
  ('obj:linguistic_meaning', 1, 'essential', 'is_a', 'obj:notion', 'значение языковой единицы — содержание, которое языковая единица выражает и передаёт', 'world:linguistics/160 — Большая российская энциклопедия, статья «Значение языковое»'),
  ('obj:phraseologism', 1, 'essential', 'is_a', 'obj:notion', 'фразеологизм — устойчивое сочетание слов с целостным значением', 'world:linguistics/160 — Большая российская энциклопедия, статья «Фразеологизм»'),
  ('obj:term', 1, 'essential', 'is_a', 'obj:notion', 'термин — слово или сочетание слов, точно называющее понятие специальной области знания', 'world:linguistics/160 — Большая российская энциклопедия, статья «Термин»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:root_morpheme', 'world:linguistics/160'),
  ('dom:science.linguistics', 'obj:prefix_morpheme', 'world:linguistics/160'),
  ('dom:science.linguistics', 'obj:suffix_morpheme', 'world:linguistics/160'),
  ('dom:science.linguistics', 'obj:ending_morpheme', 'world:linguistics/160'),
  ('dom:science.linguistics', 'obj:word_stem', 'world:linguistics/160'),
  ('dom:science.linguistics', 'obj:lexicon', 'world:linguistics/160'),
  ('dom:science.linguistics', 'obj:linguistic_meaning', 'world:linguistics/160'),
  ('dom:science.linguistics', 'obj:phraseologism', 'world:linguistics/160'),
  ('dom:science.linguistics', 'obj:term', 'world:linguistics/160');
