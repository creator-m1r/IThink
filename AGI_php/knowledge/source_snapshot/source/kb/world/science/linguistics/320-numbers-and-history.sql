-- Языкознание, задача 320: дополнительные числовые сведения и история области.
-- Метка строк — source = 'world:linguistics/320'.
-- Источники: Большая российская энциклопедия; школьные учебники русского языка;
-- UNESCO; ACL Anthology.

DELETE FROM rita_measure WHERE source = 'world:linguistics/320';
DELETE FROM rita_history WHERE source LIKE 'world:linguistics/320%';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/320';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:speech_sound', 'russian_phoneme_count_320', 'число фонем русского языка', 42, 1, 'шт.', 'шесть гласных и тридцать шесть согласных фонем по школьной классификации', 'kb', 'world:linguistics/320 — учебник русского языка, 5 класс'),
  ('obj:case', 'russian_case_count_320', 'число падежей русского языка', 6, 1, 'шт.', 'именительный, родительный, дательный, винительный, творительный и предложный', 'kb', 'world:linguistics/320 — Большая российская энциклопедия, статья «Падеж»'),
  ('obj:grammatical_gender', 'russian_gender_count_320', 'число грамматических родов русского языка', 3, 1, 'шт.', 'мужской, женский и средний род', 'kb', 'world:linguistics/320 — учебник русского языка, 5 класс'),
  ('obj:verb_tense', 'russian_verb_tense_count_320', 'число времён русского глагола', 3, 1, 'шт.', 'настоящее, прошедшее и будущее время', 'kb', 'world:linguistics/320 — Большая российская энциклопедия, статья «Глагол»'),
  ('obj:verb_aspect', 'russian_verb_aspect_count_320', 'число видов русского глагола', 2, 1, 'шт.', 'совершенный и несовершенный вид', 'kb', 'world:linguistics/320 — Большая российская энциклопедия, статья «Глагол»'),
  ('obj:verb_person', 'russian_verb_person_count_320', 'число лиц русского глагола', 3, 1, 'шт.', 'первое, второе и третье лицо', 'kb', 'world:linguistics/320 — учебник русского языка, 6 класс'),
  ('obj:verb_number', 'russian_verb_number_count_320', 'число форм числа русского глагола', 2, 1, 'шт.', 'единственное и множественное число', 'kb', 'world:linguistics/320 — учебник русского языка, 5 класс'),
  ('obj:part_of_speech', 'russian_part_of_speech_count_320', 'число частей речи русского языка', 10, 1, 'шт.', 'шесть самостоятельных частей речи, три служебные и междометие', 'kb', 'world:linguistics/320 — учебник русского языка, 6 класс'),
  ('obj:alphabet', 'russian_alphabet_letter_count_320', 'число букв русского алфавита', 33, 1, 'шт.', 'современный русский алфавит', 'kb', 'world:linguistics/320 — Большая российская энциклопедия, статья «Русский алфавит»'),
  ('obj:letter', 'russian_vowel_letter_count_320', 'число гласных букв русского алфавита', 10, 1, 'шт.', 'а, е, ё, и, о, у, ы, э, ю, я', 'kb', 'world:linguistics/320 — учебник русского языка, 5 класс'),
  ('obj:letter', 'russian_consonant_letter_count_320', 'число согласных букв русского алфавита', 21, 1, 'шт.', 'буквы, обозначающие согласные звуки', 'kb', 'world:linguistics/320 — учебник русского языка, 5 класс'),
  ('obj:letter', 'russian_silent_letter_count_320', 'число букв русского алфавита, не обозначающих звук', 2, 1, 'шт.', 'твёрдый знак и мягкий знак', 'kb', 'world:linguistics/320 — учебник русского языка, 5 класс');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.linguistics', 32, 2026, '2026', 'В 2026 году продолжилось Международное десятилетие языков коренных народов, направленное на поддержку языкового многообразия и передачи языков новым поколениям.', 'obj:language', 'world:linguistics/320 — UNESCO, International Decade of Indigenous Languages 2022–2032'),
  ('dom:science.linguistics', 33, 2026, '21 февраля 2026 года', '21 февраля 2026 года отмечался Международный день родного языка, посвящённый языковому многообразию и многоязычию.', 'obj:language', 'world:linguistics/320 — UNESCO, International Mother Language Day'),
  ('dom:science.linguistics', 34, 2026, '2026', 'В 2026 году международные исследования продолжили публиковать наборы данных и методы оценки многоязычных языковых технологий.', 'obj:linguistics', 'world:linguistics/320 — ACL Anthology, материалы по computational linguistics'),
  ('dom:science.linguistics', 35, 2026, '2026', 'В 2026 году продолжилось создание цифровых языковых ресурсов для языков с малым объёмом доступных текстов.', 'obj:language', 'world:linguistics/320 — UNESCO, International Decade of Indigenous Languages 2022–2032'),
  ('dom:science.linguistics', 36, 2026, '2026', 'В 2026 году лингвистические исследования продолжили применять большие электронные корпуса для описания употребления слов и грамматики.', 'obj:linguistics', 'world:linguistics/320 — ACL Anthology, материалы по корпусной лингвистике'),
  ('dom:science.linguistics', 37, 2026, '2026', 'В 2026 году продолжилось сопоставительное исследование языков и автоматическая обработка многоязычных текстов.', 'obj:linguistics', 'world:linguistics/320 — ACL Anthology, материалы по многоязычной обработке языка');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:speech_sound', 'world:linguistics/320'),
  ('dom:science.linguistics', 'obj:case', 'world:linguistics/320'),
  ('dom:science.linguistics', 'obj:grammatical_gender', 'world:linguistics/320'),
  ('dom:science.linguistics', 'obj:verb_tense', 'world:linguistics/320'),
  ('dom:science.linguistics', 'obj:verb_aspect', 'world:linguistics/320'),
  ('dom:science.linguistics', 'obj:verb_person', 'world:linguistics/320'),
  ('dom:science.linguistics', 'obj:verb_number', 'world:linguistics/320'),
  ('dom:science.linguistics', 'obj:part_of_speech', 'world:linguistics/320'),
  ('dom:science.linguistics', 'obj:alphabet', 'world:linguistics/320'),
  ('dom:science.linguistics', 'obj:letter', 'world:linguistics/320');
