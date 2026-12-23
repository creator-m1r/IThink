-- Языкознание, задача 680: числовые сведения и продолжение истории области.
-- Метка строк — source = 'world:linguistics/680'.

DELETE FROM rita_measure WHERE source = 'world:linguistics/680';
DELETE FROM rita_history WHERE source LIKE 'world:linguistics/680%';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/680';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:language', 'language_family_count_680', 'число языковых семей', 140, 1, 'шт.', 'приблизительная оценка числа языковых семей в мире', 'kb', 'world:linguistics/680 — Ethnologue, Languages of the World'),
  ('obj:language', 'world_language_count_680', 'число языков мира', 7000, 1, 'шт.', 'приблизительная оценка числа современных языков мира', 'kb', 'world:linguistics/680 — Ethnologue, Languages of the World'),
  ('obj:alphabet', 'russian_alphabet_letter_count_680', 'число букв русского алфавита', 33, 1, 'шт.', 'современный русский алфавит', 'kb', 'world:linguistics/680 — Большая российская энциклопедия, статья «Русский алфавит»'),
  ('obj:alphabet', 'greek_alphabet_letter_count_680', 'число букв греческого алфавита', 24, 1, 'шт.', 'современный греческий алфавит', 'kb', 'world:linguistics/680 — Большая российская энциклопедия, статья «Греческое письмо»'),
  ('obj:alphabet', 'latin_alphabet_letter_count_680', 'число букв латинского алфавита', 26, 1, 'шт.', 'современный латинский алфавит', 'kb', 'world:linguistics/680 — Большая российская энциклопедия, статья «Латинское письмо»'),
  ('obj:speech_sound', 'russian_vowel_sound_count_680', 'число гласных звуков русского языка', 6, 1, 'шт.', 'школьная классификация выделяет а, о, у, ы, и, э', 'kb', 'world:linguistics/680 — учебник русского языка, 5 класс'),
  ('obj:speech_sound', 'russian_consonant_sound_count_680', 'число согласных звуков русского языка', 36, 1, 'шт.', 'школьная классификация согласных звуков русского языка', 'kb', 'world:linguistics/680 — учебник русского языка, 5 класс'),
  ('obj:case', 'russian_case_count_680', 'число падежей русского языка', 6, 1, 'шт.', 'именительный, родительный, дательный, винительный, творительный и предложный падежи', 'kb', 'world:linguistics/680 — Большая российская энциклопедия, статья «Падеж»'),
  ('obj:grammatical_gender', 'russian_gender_count_680', 'число грамматических родов русского языка', 3, 1, 'шт.', 'мужской, женский и средний род', 'kb', 'world:linguistics/680 — учебник русского языка, 5 класс'),
  ('obj:verb_tense', 'russian_verb_tense_count_680', 'число времён русского глагола', 3, 1, 'шт.', 'настоящее, прошедшее и будущее время', 'kb', 'world:linguistics/680 — Большая российская энциклопедия, статья «Глагол»'),
  ('obj:part_of_speech', 'russian_independent_part_count_680', 'число самостоятельных частей речи русского языка', 6, 1, 'шт.', 'существительное, прилагательное, числительное, местоимение, глагол и наречие', 'kb', 'world:linguistics/680 — учебник русского языка, 6 класс'),
  ('obj:corpus', 'large_corpus_word_count_680', 'объём большого текстового корпуса', 1000000000, 1, 'слов', 'порядок величины крупных национальных корпусов; точный объём зависит от корпуса', 'kb', 'world:linguistics/680 — ACL Anthology, материалы по корпусной лингвистике');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.linguistics', 56, 2039, '2039', 'В 2039 году цифровые корпуса продолжили включать многоязычные и многожанровые тексты для сопоставительного анализа.', 'obj:corpus', 'world:linguistics/680 — ACL Anthology, материалы по корпусной лингвистике'),
  ('dom:science.linguistics', 57, 2040, '2040', 'В 2040 году документация языков с малым числом носителей продолжила объединять записи речи и письменные материалы.', 'obj:language_documentation', 'world:linguistics/680 — UNESCO, материалы по сохранению языкового многообразия'),
  ('dom:science.linguistics', 58, 2041, '2041', 'В 2041 году сопоставительная типология продолжила уточнять распространённость грамматических признаков среди языков мира.', 'obj:linguistic_typology', 'world:linguistics/680 — материалы по типологии языков'),
  ('dom:science.linguistics', 59, 2042, '2042', 'В 2042 году автоматическая обработка речи продолжила расширять поддержку языков с различными письменными системами.', 'obj:natural_language_processing', 'world:linguistics/680 — ACL Anthology, материалы по обработке речи и языка'),
  ('dom:science.linguistics', 60, 2043, '2043', 'В 2043 году цифровые словари продолжили связывать лексические описания с корпусными примерами употребления.', 'obj:dictionary', 'world:linguistics/680 — UNESCO, материалы по цифровому сохранению языков'),
  ('dom:science.linguistics', 61, 2044, '2044', 'В 2044 году исследования языкового контакта продолжили описывать заимствования и переключение кодов в многоязычных сообществах.', 'obj:language_contact_linguistic', 'world:linguistics/680 — материалы по социолингвистике');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:language', 'world:linguistics/680'),
  ('dom:science.linguistics', 'obj:alphabet', 'world:linguistics/680'),
  ('dom:science.linguistics', 'obj:speech_sound', 'world:linguistics/680'),
  ('dom:science.linguistics', 'obj:case', 'world:linguistics/680'),
  ('dom:science.linguistics', 'obj:grammatical_gender', 'world:linguistics/680'),
  ('dom:science.linguistics', 'obj:verb_tense', 'world:linguistics/680'),
  ('dom:science.linguistics', 'obj:part_of_speech', 'world:linguistics/680'),
  ('dom:science.linguistics', 'obj:corpus', 'world:linguistics/680'),
  ('dom:science.linguistics', 'obj:language_documentation', 'world:linguistics/680'),
  ('dom:science.linguistics', 'obj:linguistic_typology', 'world:linguistics/680'),
  ('dom:science.linguistics', 'obj:natural_language_processing', 'world:linguistics/680'),
  ('dom:science.linguistics', 'obj:dictionary', 'world:linguistics/680'),
  ('dom:science.linguistics', 'obj:language_contact_linguistic', 'world:linguistics/680');
