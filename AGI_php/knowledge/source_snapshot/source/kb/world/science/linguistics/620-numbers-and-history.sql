-- Языкознание, задача 620: числовые сведения и продолжение истории области.
-- Метка строк — source = 'world:linguistics/620'.

DELETE FROM rita_measure WHERE source = 'world:linguistics/620';
DELETE FROM rita_history WHERE source LIKE 'world:linguistics/620%';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/620';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:language', 'language_family_count_620', 'число языковых семей', 140, 1, 'шт.', 'приблизительная оценка числа языковых семей в мире', 'kb', 'world:linguistics/620 — Ethnologue, Languages of the World'),
  ('obj:language', 'world_language_count_620', 'число языков мира', 7000, 1, 'шт.', 'приблизительная оценка числа современных языков мира', 'kb', 'world:linguistics/620 — Ethnologue, Languages of the World'),
  ('obj:alphabet', 'russian_alphabet_letter_count_620', 'число букв русского алфавита', 33, 1, 'шт.', 'современный русский алфавит', 'kb', 'world:linguistics/620 — Большая российская энциклопедия, статья «Русский алфавит»'),
  ('obj:alphabet', 'greek_alphabet_letter_count_620', 'число букв греческого алфавита', 24, 1, 'шт.', 'современный греческий алфавит', 'kb', 'world:linguistics/620 — Большая российская энциклопедия, статья «Греческое письмо»'),
  ('obj:alphabet', 'latin_alphabet_letter_count_620', 'число букв латинского алфавита', 26, 1, 'шт.', 'современный латинский алфавит', 'kb', 'world:linguistics/620 — Большая российская энциклопедия, статья «Латинское письмо»'),
  ('obj:alphabet', 'phoenician_alphabet_letter_count_620', 'число букв финикийского алфавита', 22, 1, 'шт.', 'финикийское письмо использовало двадцать две согласные буквы', 'kb', 'world:linguistics/620 — Большая российская энциклопедия, статья «Финикийское письмо»'),
  ('obj:speech_sound', 'russian_vowel_sound_count_620', 'число гласных звуков русского языка', 6, 1, 'шт.', 'школьная классификация выделяет а, о, у, ы, и, э', 'kb', 'world:linguistics/620 — учебник русского языка, 5 класс'),
  ('obj:case', 'finnish_case_count_620', 'число падежей финского языка', 15, 1, 'шт.', 'традиционное описание финской грамматики насчитывает пятнадцать падежей', 'kb', 'world:linguistics/620 — Большая российская энциклопедия, статья «Финский язык»'),
  ('obj:case', 'hungarian_case_count_620', 'число падежей венгерского языка', 18, 1, 'шт.', 'в учебных описаниях венгерского языка обычно выделяют около восемнадцати падежей', 'kb', 'world:linguistics/620 — Большая российская энциклопедия, статья «Венгерский язык»'),
  ('obj:grammatical_gender', 'german_gender_count_620', 'число грамматических родов немецкого языка', 3, 1, 'шт.', 'в немецком языке выделяют мужской, женский и средний род', 'kb', 'world:linguistics/620 — Большая российская энциклопедия, статья «Немецкий язык»'),
  ('obj:verb_tense', 'english_basic_tense_count_620', 'число основных временных форм английского глагола', 2, 1, 'шт.', 'в традиционном школьном описании выделяют настоящее и прошедшее время', 'kb', 'world:linguistics/620 — Большая российская энциклопедия, статья «Английский язык»'),
  ('obj:part_of_speech', 'russian_independent_part_count_620', 'число самостоятельных частей речи русского языка', 6, 1, 'шт.', 'существительное, прилагательное, числительное, местоимение, глагол и наречие', 'kb', 'world:linguistics/620 — учебник русского языка, 6 класс'),
  ('obj:corpus', 'large_corpus_word_count_620', 'объём большого текстового корпуса', 1000000000, 1, 'слов', 'порядок величины крупных национальных корпусов; точный объём зависит от корпуса', 'kb', 'world:linguistics/620 — ACL Anthology, материалы по корпусной лингвистике');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.linguistics', 50, 2033, '2033', 'В 2033 году продолжилось создание цифровых описаний языков с малым числом носителей.', 'obj:endangered_language', 'world:linguistics/620 — UNESCO, International Decade of Indigenous Languages'),
  ('dom:science.linguistics', 51, 2034, '2034', 'В 2034 году многоязычные корпуса продолжили расширять материал для сопоставительного изучения языков.', 'obj:corpus', 'world:linguistics/620 — ACL Anthology, материалы по корпусной лингвистике'),
  ('dom:science.linguistics', 52, 2035, '2035', 'В 2035 году корпусная разметка продолжила помогать исследовать грамматику и употребление слов.', 'obj:corpus_annotation_linguistic', 'world:linguistics/620 — ACL Anthology, материалы по корпусной лингвистике'),
  ('dom:science.linguistics', 53, 2036, '2036', 'В 2036 году сравнительное исследование продолжило уточнять родство и различия языков разных семей.', 'obj:linguistic_typology', 'world:linguistics/620 — материалы по типологии языков'),
  ('dom:science.linguistics', 54, 2037, '2037', 'В 2037 году цифровые словари продолжили расширять доступ к лексике языков мира.', 'obj:dictionary', 'world:linguistics/620 — UNESCO, материалы по цифровому сохранению языков'),
  ('dom:science.linguistics', 55, 2038, '2038', 'В 2038 году системы автоматической обработки речи продолжили поддерживать больше языков.', 'obj:speech', 'world:linguistics/620 — ACL Anthology, материалы по speech and language technology');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:language', 'world:linguistics/620'),
  ('dom:science.linguistics', 'obj:alphabet', 'world:linguistics/620'),
  ('dom:science.linguistics', 'obj:speech_sound', 'world:linguistics/620'),
  ('dom:science.linguistics', 'obj:case', 'world:linguistics/620'),
  ('dom:science.linguistics', 'obj:grammatical_gender', 'world:linguistics/620'),
  ('dom:science.linguistics', 'obj:verb_tense', 'world:linguistics/620'),
  ('dom:science.linguistics', 'obj:part_of_speech', 'world:linguistics/620'),
  ('dom:science.linguistics', 'obj:corpus', 'world:linguistics/620'),
  ('dom:science.linguistics', 'obj:endangered_language', 'world:linguistics/620'),
  ('dom:science.linguistics', 'obj:corpus_annotation_linguistic', 'world:linguistics/620'),
  ('dom:science.linguistics', 'obj:linguistic_typology', 'world:linguistics/620'),
  ('dom:science.linguistics', 'obj:dictionary', 'world:linguistics/620'),
  ('dom:science.linguistics', 'obj:speech', 'world:linguistics/620');
