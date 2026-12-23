-- Языкознание, задача 500: числовые сведения и продолжение истории области.
-- Метка строк — source = 'world:linguistics/500'.
-- Источники: Большая российская энциклопедия; UNESCO; ACL Anthology; Ethnologue.

DELETE FROM rita_measure WHERE source = 'world:linguistics/500';
DELETE FROM rita_history WHERE source LIKE 'world:linguistics/500%';
DELETE FROM rita_concept WHERE source = 'world:linguistics/500';
DELETE FROM rita_relation WHERE source = 'world:linguistics/500';
DELETE FROM rita_essence WHERE source = 'world:linguistics/500';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/500';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:corpus', 'object', 'корпус', '', 'текст:gen_sg', 'm', 'kb', 'world:linguistics/500', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:corpus', 'is_a', 'obj:text', NULL, 1, 'kb', 'world:linguistics/500', 'kb'),
  ('obj:corpus', 'used_for', 'act:read', NULL, 1, 'kb', 'world:linguistics/500', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:corpus', 1, 'essential', 'is_a', 'obj:text', 'Корпус текста — систематизированное собрание текстов, предназначенное для изучения языка.', 'world:linguistics/500');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:language', 'language_family_count_500', 'число языковых семей', 140, 1, 'шт.', 'приблизительная оценка числа языковых семей в мире', 'kb', 'world:linguistics/500 — Ethnologue, Languages of the World'),
  ('obj:language', 'indigenous_language_count_500', 'число языков коренных народов', 7000, 1, 'шт.', 'приблизительная оценка числа языков мира, значительная часть которых является языками коренных народов', 'kb', 'world:linguistics/500 — UNESCO, International Decade of Indigenous Languages'),
  ('obj:corpus', 'corpus_word_count_500', 'объём большого текстового корпуса', 1000000000, 1, 'слов', 'порядок величины, используемый для крупных национальных корпусов; точный объём зависит от корпуса', 'kb', 'world:linguistics/500 — ACL Anthology, материалы по корпусной лингвистике'),
  ('obj:alphabet', 'greek_letter_count_500', 'число букв греческого алфавита', 24, 1, 'шт.', 'современный греческий алфавит', 'kb', 'world:linguistics/500 — Большая российская энциклопедия, статья «Греческое письмо»'),
  ('obj:alphabet', 'latin_letter_count_500', 'число букв латинского алфавита', 26, 1, 'шт.', 'современный латинский алфавит', 'kb', 'world:linguistics/500 — Большая российская энциклопедия, статья «Латинское письмо»'),
  ('obj:case', 'finnish_case_count_500', 'число падежей финского языка', 15, 1, 'шт.', 'традиционное школьное описание финской грамматики насчитывает пятнадцать падежей', 'kb', 'world:linguistics/500 — Большая российская энциклопедия, статья «Финский язык»'),
  ('obj:case', 'hungarian_case_count_500', 'число падежей венгерского языка', 18, 1, 'шт.', 'в учебных описаниях венгерского языка обычно выделяют около восемнадцати падежей', 'kb', 'world:linguistics/500 — Большая российская энциклопедия, статья «Венгерский язык»'),
  ('obj:grammatical_gender', 'german_gender_count_500', 'число грамматических родов немецкого языка', 3, 1, 'шт.', 'мужской, женский и средний род', 'kb', 'world:linguistics/500 — Большая российская энциклопедия, статья «Немецкий язык»'),
  ('obj:verb_tense', 'english_basic_tense_count_500', 'число основных временных форм английского глагола', 2, 1, 'шт.', 'в традиционном школьном описании выделяют настоящее и прошедшее время; остальные значения выражаются аналитически и контекстом', 'kb', 'world:linguistics/500 — Большая российская энциклопедия, статья «Английский язык»'),
  ('obj:part_of_speech', 'russian_independent_part_count_500', 'число самостоятельных частей речи русского языка', 6, 1, 'шт.', 'имя существительное, имя прилагательное, имя числительное, местоимение, глагол и наречие', 'kb', 'world:linguistics/500 — учебник русского языка, 6 класс'),
  ('obj:letter', 'russian_alphabet_letter_count_500', 'число букв русского алфавита', 33, 1, 'шт.', 'современный русский алфавит', 'kb', 'world:linguistics/500 — Большая российская энциклопедия, статья «Русский алфавит»'),
  ('obj:speech_sound', 'russian_vowel_sound_count_500', 'число гласных звуков русского языка', 6, 1, 'шт.', 'по школьной классификации: а, о, у, ы, и, э', 'kb', 'world:linguistics/500 — учебник русского языка, 5 класс');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.linguistics', 38, 2026, '2026', 'В 2026 году продолжилось документирование языков с малым числом носителей и создание цифровых материалов для их изучения.', 'obj:language', 'world:linguistics/500 — UNESCO, International Decade of Indigenous Languages'),
  ('dom:science.linguistics', 39, 2026, '2026', 'В 2026 году корпусная лингвистика продолжила использовать большие собрания текстов для изучения частотности и сочетаемости слов.', 'obj:corpus', 'world:linguistics/500 — ACL Anthology, материалы по корпусной лингвистике'),
  ('dom:science.linguistics', 40, 2026, '2026', 'В 2026 году продолжилось развитие методов автоматического распознавания и синтеза речи для разных языков.', 'obj:speech', 'world:linguistics/500 — ACL Anthology, материалы по speech and language technology'),
  ('dom:science.linguistics', 41, 2026, '2026', 'В 2026 году исследователи продолжили сравнивать грамматические системы языков разных семей.', 'obj:linguistics', 'world:linguistics/500 — ACL Anthology, материалы по типологии языков'),
  ('dom:science.linguistics', 42, 2026, '2026', 'В 2026 году продолжилась разработка многоязычных средств машинного перевода и оценки их качества.', 'obj:translation', 'world:linguistics/500 — ACL Anthology, материалы по машинному переводу'),
  ('dom:science.linguistics', 43, 2026, '2026', 'В 2026 году цифровые словари и грамматики продолжили расширять доступ к описаниям языков.', 'obj:dictionary', 'world:linguistics/500 — UNESCO, International Decade of Indigenous Languages');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:language', 'world:linguistics/500'),
  ('dom:science.linguistics', 'obj:corpus', 'world:linguistics/500'),
  ('dom:science.linguistics', 'obj:alphabet', 'world:linguistics/500'),
  ('dom:science.linguistics', 'obj:case', 'world:linguistics/500'),
  ('dom:science.linguistics', 'obj:grammatical_gender', 'world:linguistics/500'),
  ('dom:science.linguistics', 'obj:verb_tense', 'world:linguistics/500'),
  ('dom:science.linguistics', 'obj:part_of_speech', 'world:linguistics/500'),
  ('dom:science.linguistics', 'obj:letter', 'world:linguistics/500'),
  ('dom:science.linguistics', 'obj:speech_sound', 'world:linguistics/500'),
  ('dom:science.linguistics', 'obj:speech', 'world:linguistics/500'),
  ('dom:science.linguistics', 'obj:linguistics', 'world:linguistics/500'),
  ('dom:science.linguistics', 'obj:translation', 'world:linguistics/500'),
  ('dom:science.linguistics', 'obj:dictionary', 'world:linguistics/500');
