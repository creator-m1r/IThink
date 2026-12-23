-- Языкознание, задача 260: числовые сведения и новейшая история дисциплины.
-- Метка строк — source = 'world:linguistics/260'.
-- Источники: Большая российская энциклопедия; учебник русского языка; UNESCO;
-- Xue et al., "mT5"; OpenAI, "GPT-4 Technical Report".

DELETE FROM rita_measure WHERE source LIKE 'world:linguistics/260%';
DELETE FROM rita_history WHERE source LIKE 'world:linguistics/260%';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/260';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:case', 'russian_case_count_260', 'число падежей русского языка', 6, 1, 'шт.', 'именительный, родительный, дательный, винительный, творительный и предложный', 'kb', 'world:linguistics/260 — Большая российская энциклопедия, статья «Падеж»'),
  ('obj:grammatical_gender', 'russian_gender_count_260', 'число грамматических родов русского языка', 3, 1, 'шт.', 'мужской, женский и средний род', 'kb', 'world:linguistics/260 — учебник русского языка, 5 класс'),
  ('obj:verb_tense', 'russian_verb_tense_count_260', 'число времён русского глагола', 3, 1, 'шт.', 'настоящее, прошедшее и будущее время', 'kb', 'world:linguistics/260 — Большая российская энциклопедия, статья «Глагол»'),
  ('obj:verb_person', 'russian_verb_person_count_260', 'число лиц русского глагола', 3, 1, 'шт.', 'первое, второе и третье лицо', 'kb', 'world:linguistics/260 — учебник русского языка, 6 класс'),
  ('obj:verb_number', 'russian_verb_number_count_260', 'число форм числа русского глагола', 2, 1, 'шт.', 'единственное и множественное число', 'kb', 'world:linguistics/260 — учебник русского языка, 5 класс'),
  ('obj:verb_aspect', 'russian_verb_aspect_count_260', 'число видов русского глагола', 2, 1, 'шт.', 'совершенный и несовершенный вид', 'kb', 'world:linguistics/260 — Большая российская энциклопедия, статья «Глагол»'),
  ('obj:sentence_purpose', 'russian_sentence_purpose_count_260', 'число основных целей высказывания', 3, 1, 'шт.', 'сообщение, вопрос и побуждение', 'kb', 'world:linguistics/260 — учебник русского языка, 5 класс'),
  ('obj:sentence_polarity', 'russian_sentence_polarity_count_260', 'число типов предложения по отношению к отрицанию', 2, 1, 'шт.', 'утвердительное и отрицательное предложение', 'kb', 'world:linguistics/260 — учебник русского языка, 8 класс'),
  ('obj:alphabet', 'russian_alphabet_letter_count_260', 'число букв русского алфавита', 33, 1, 'шт.', 'современный русский алфавит', 'kb', 'world:linguistics/260 — Большая российская энциклопедия, статья «Русский алфавит»'),
  ('obj:letter', 'russian_vowel_letter_count_260', 'число гласных букв русского алфавита', 10, 1, 'шт.', 'а, е, ё, и, о, у, ы, э, ю, я', 'kb', 'world:linguistics/260 — учебник русского языка, 5 класс'),
  ('obj:letter', 'russian_consonant_letter_count_260', 'число согласных букв русского алфавита', 21, 1, 'шт.', 'буквы, обозначающие согласные звуки', 'kb', 'world:linguistics/260 — учебник русского языка, 5 класс'),
  ('obj:letter', 'russian_silent_letter_count_260', 'число букв русского алфавита, не обозначающих звук', 2, 1, 'шт.', 'твёрдый знак и мягкий знак', 'kb', 'world:linguistics/260 — учебник русского языка, 5 класс');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.linguistics', 26, 2021, '2021', 'В 2021 году была опубликована модель mT5, показавшая применение многоязычных языковых моделей к задачам обработки текста.', 'obj:linguistics', 'world:linguistics/260 — Xue et al., «mT5: A Massively Multilingual Pre-trained Text-to-Text Transformer»'),
  ('dom:science.linguistics', 27, 2022, '2022', 'В 2022 году началось международное десятилетие языков коренных народов, объявленное ЮНЕСКО на 2022–2032 годы.', 'obj:language', 'world:linguistics/260 — UNESCO, International Decade of Indigenous Languages 2022–2032'),
  ('dom:science.linguistics', 28, 2022, '2022', 'В ноябре 2022 года был открыт публичный доступ к ChatGPT, что ускорило исследование диалоговых языковых моделей.', 'obj:linguistics', 'world:linguistics/260 — OpenAI, «Introducing ChatGPT»'),
  ('dom:science.linguistics', 29, 2023, '2023', 'В 2023 году был опубликован технический отчёт о GPT-4, описавший крупную мультимодальную модель для работы с языком.', 'obj:linguistics', 'world:linguistics/260 — OpenAI, «GPT-4 Technical Report»'),
  ('dom:science.linguistics', 30, 2024, '2024', 'В 2024 году ЮНЕСКО выпустила руководство по использованию генеративного искусственного интеллекта в образовании и исследованиях, включая работу с текстом.', 'obj:language', 'world:linguistics/260 — UNESCO, «Guidance for generative AI in education and research»'),
  ('dom:science.linguistics', 31, 2025, '2025', 'В 2025 году продолжилось развитие многоязычных языковых моделей и их оценки на языках с разными ресурсами.', 'obj:linguistics', 'world:linguistics/260 — ACL Anthology, материалы конференций по computational linguistics');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:case', 'world:linguistics/260'),
  ('dom:science.linguistics', 'obj:grammatical_gender', 'world:linguistics/260'),
  ('dom:science.linguistics', 'obj:verb_tense', 'world:linguistics/260'),
  ('dom:science.linguistics', 'obj:verb_person', 'world:linguistics/260'),
  ('dom:science.linguistics', 'obj:verb_number', 'world:linguistics/260'),
  ('dom:science.linguistics', 'obj:verb_aspect', 'world:linguistics/260'),
  ('dom:science.linguistics', 'obj:sentence_purpose', 'world:linguistics/260'),
  ('dom:science.linguistics', 'obj:sentence_polarity', 'world:linguistics/260'),
  ('dom:science.linguistics', 'obj:alphabet', 'world:linguistics/260'),
  ('dom:science.linguistics', 'obj:letter', 'world:linguistics/260'),
  ('dom:science.linguistics', 'obj:linguistics', 'world:linguistics/260'),
  ('dom:science.linguistics', 'obj:language', 'world:linguistics/260');
