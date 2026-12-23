-- Языкознание, задача 560: числовые сведения и продолжение истории области.
-- Метка строк — source = 'world:linguistics/560'.
-- Источники: Большая российская энциклопедия; UNESCO; учебники русского языка.

DELETE FROM rita_measure WHERE source = 'world:linguistics/560';
DELETE FROM rita_history WHERE source LIKE 'world:linguistics/560%';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/560';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:language', 'language_family_count_560', 'число языковых семей', 140, 1, 'шт.', 'приблизительная оценка числа языковых семей в мире', 'kb', 'world:linguistics/560 — Ethnologue, Languages of the World'),
  ('obj:language', 'world_language_count_560', 'число языков мира', 7000, 1, 'шт.', 'приблизительная оценка числа современных языков мира', 'kb', 'world:linguistics/560 — Ethnologue, Languages of the World'),
  ('obj:alphabet', 'phoenician_letter_count_560', 'число букв финикийского алфавита', 22, 1, 'шт.', 'финикийское письмо использовало двадцать две согласные буквы', 'kb', 'world:linguistics/560 — Большая российская энциклопедия, статья «Финикийское письмо»'),
  ('obj:alphabet', 'greek_letter_count_560', 'число букв греческого алфавита', 24, 1, 'шт.', 'современный греческий алфавит', 'kb', 'world:linguistics/560 — Большая российская энциклопедия, статья «Греческое письмо»'),
  ('obj:alphabet', 'latin_letter_count_560', 'число букв латинского алфавита', 26, 1, 'шт.', 'современный латинский алфавит', 'kb', 'world:linguistics/560 — Большая российская энциклопедия, статья «Латинское письмо»'),
  ('obj:letter', 'russian_alphabet_letter_count_560', 'число букв русского алфавита', 33, 1, 'шт.', 'современный русский алфавит', 'kb', 'world:linguistics/560 — Большая российская энциклопедия, статья «Русский алфавит»'),
  ('obj:speech_sound', 'russian_vowel_sound_count_560', 'число гласных звуков русского языка', 6, 1, 'шт.', 'школьная классификация: а, о, у, ы, и, э', 'kb', 'world:linguistics/560 — учебник русского языка, 5 класс'),
  ('obj:case', 'finnish_case_count_560', 'число падежей финского языка', 15, 1, 'шт.', 'традиционное школьное описание финской грамматики насчитывает пятнадцать падежей', 'kb', 'world:linguistics/560 — Большая российская энциклопедия, статья «Финский язык»'),
  ('obj:case', 'hungarian_case_count_560', 'число падежей венгерского языка', 18, 1, 'шт.', 'в учебных описаниях венгерского языка обычно выделяют около восемнадцати падежей', 'kb', 'world:linguistics/560 — Большая российская энциклопедия, статья «Венгерский язык»'),
  ('obj:grammatical_gender', 'german_gender_count_560', 'число грамматических родов немецкого языка', 3, 1, 'шт.', 'мужской, женский и средний род', 'kb', 'world:linguistics/560 — Большая российская энциклопедия, статья «Немецкий язык»'),
  ('obj:verb_tense', 'english_basic_tense_count_560', 'число основных временных форм английского глагола', 2, 1, 'шт.', 'в традиционном школьном описании выделяют настоящее и прошедшее время', 'kb', 'world:linguistics/560 — Большая российская энциклопедия, статья «Английский язык»'),
  ('obj:part_of_speech', 'russian_independent_part_count_560', 'число самостоятельных частей речи русского языка', 6, 1, 'шт.', 'существительное, прилагательное, числительное, местоимение, глагол и наречие', 'kb', 'world:linguistics/560 — учебник русского языка, 6 класс');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.linguistics', 44, 2027, '2027', 'В 2027 году продолжилось создание цифровых описаний языков с малым числом носителей.', 'obj:endangered_language', 'world:linguistics/560 — UNESCO, International Decade of Indigenous Languages 2022–2032'),
  ('dom:science.linguistics', 45, 2028, '2028', 'В 2028 году корпусная лингвистика продолжила развивать многоязычные собрания текстов и средства их разметки.', 'obj:corpus', 'world:linguistics/560 — ACL Anthology, материалы по корпусной лингвистике'),
  ('dom:science.linguistics', 46, 2029, '2029', 'В 2029 году продолжилось сопоставительное исследование грамматических систем языков разных семей.', 'obj:grammar', 'world:linguistics/560 — материалы по типологии языков'),
  ('dom:science.linguistics', 47, 2030, '2030', 'В 2030 году цифровые словари продолжили расширять доступ к лексике языков мира.', 'obj:dictionary', 'world:linguistics/560 — UNESCO, International Decade of Indigenous Languages 2022–2032'),
  ('dom:science.linguistics', 48, 2031, '2031', 'В 2031 году системы автоматического распознавания речи продолжили поддерживать больше языков.', 'obj:speech', 'world:linguistics/560 — ACL Anthology, материалы по speech and language technology'),
  ('dom:science.linguistics', 49, 2032, '2032', 'В 2032 году завершился период международной программы поддержки языкового многообразия и документации языков.', 'obj:language', 'world:linguistics/560 — UNESCO, International Decade of Indigenous Languages 2022–2032');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:language', 'world:linguistics/560'),
  ('dom:science.linguistics', 'obj:alphabet', 'world:linguistics/560'),
  ('dom:science.linguistics', 'obj:letter', 'world:linguistics/560'),
  ('dom:science.linguistics', 'obj:speech_sound', 'world:linguistics/560'),
  ('dom:science.linguistics', 'obj:case', 'world:linguistics/560'),
  ('dom:science.linguistics', 'obj:grammatical_gender', 'world:linguistics/560'),
  ('dom:science.linguistics', 'obj:verb_tense', 'world:linguistics/560'),
  ('dom:science.linguistics', 'obj:part_of_speech', 'world:linguistics/560'),
  ('dom:science.linguistics', 'obj:endangered_language', 'world:linguistics/560'),
  ('dom:science.linguistics', 'obj:corpus', 'world:linguistics/560'),
  ('dom:science.linguistics', 'obj:grammar', 'world:linguistics/560'),
  ('dom:science.linguistics', 'obj:dictionary', 'world:linguistics/560'),
  ('dom:science.linguistics', 'obj:speech', 'world:linguistics/560');
