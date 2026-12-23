-- Языкознание, задача 100: числа русской грамматики и проверка ответа ученика.
-- Метка строк — source = 'world:linguistics/200'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Грамматическая категория», «Глагол»,
-- «Предложение»; учебник русского языка для средней школы; Федеральный государственный
-- образовательный стандарт основного общего образования.

DELETE FROM rita_concept WHERE source = 'world:linguistics/200';
DELETE FROM rita_relation WHERE source = 'world:linguistics/200';
DELETE FROM rita_essence WHERE source = 'world:linguistics/200';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/200';
DELETE FROM rita_measure WHERE source LIKE 'world:linguistics/200%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:grammatical_gender', 'object', 'род', 'грамматический', '', 'm', 'kb', 'world:linguistics/200', 'kb', NULL),
  ('obj:verb_tense', 'object', 'время', 'глагольный', '', 'n', 'kb', 'world:linguistics/200', 'kb', NULL),
  ('obj:verb_person', 'object', 'лицо', 'глагольный', '', 'n', 'kb', 'world:linguistics/200', 'kb', NULL),
  ('obj:verb_number', 'object', 'число', 'глагольный', '', 'n', 'kb', 'world:linguistics/200', 'kb', NULL),
  ('obj:verb_aspect', 'object', 'вид', 'глагольный', '', 'm', 'kb', 'world:linguistics/200', 'kb', NULL),
  ('obj:sentence_purpose', 'object', 'цель', '', 'высказывание:gen_sg', 'f', 'kb', 'world:linguistics/200', 'kb', NULL),
  ('obj:sentence_polarity', 'object', 'утверждение', 'грамматический', '', 'n', 'kb', 'world:linguistics/200', 'kb', NULL),
  ('obj:language_exercise', 'object', 'упражнение', 'языковой', '', 'n', 'kb', 'world:linguistics/200', 'kb', NULL),
  ('obj:orthographic_error', 'object', 'ошибка', 'орфографический', '', 'f', 'kb', 'world:linguistics/200', 'kb', NULL),
  ('obj:punctuation_error', 'object', 'ошибка', 'пунктуационный', '', 'f', 'kb', 'world:linguistics/200', 'kb', NULL),
  ('obj:assessment_criterion_linguistics', 'object', 'критерий', 'языковой', '', 'm', 'kb', 'world:linguistics/200', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:grammatical_gender', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:verb_tense', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:verb_person', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:verb_number', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:verb_aspect', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:sentence_purpose', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:sentence_polarity', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:language_exercise', 'is_a', 'obj:task', NULL, 1, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:orthographic_error', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:punctuation_error', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:assessment_criterion_linguistics', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:grammar', 'has_part', 'obj:grammatical_gender', NULL, 4, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:grammar', 'has_part', 'obj:verb_tense', NULL, 5, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:grammar', 'has_part', 'obj:verb_person', NULL, 6, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:grammar', 'has_part', 'obj:verb_number', NULL, 7, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:grammar', 'has_part', 'obj:verb_aspect', NULL, 8, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:sentence', 'has_part', 'obj:sentence_purpose', NULL, 2, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:sentence', 'has_part', 'obj:sentence_polarity', NULL, 3, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:language_exercise', 'has_part', 'obj:student_answer', NULL, 1, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:language_exercise', 'has_part', 'obj:assessment_criterion_linguistics', NULL, 2, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:student_answer', 'has_part', 'obj:orthographic_error', NULL, 1, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:student_answer', 'has_part', 'obj:punctuation_error', NULL, 2, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:language_exercise', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:linguistics/200', 'kb'),
  ('obj:assessment_criterion_linguistics', 'used_for', 'act:check', NULL, 1, 'kb', 'world:linguistics/200', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:grammatical_gender', 1, 'essential', 'is_a', 'obj:feature', 'грамматический род — классификация слов по мужскому, женскому или среднему роду', 'world:linguistics/200 — учебник русского языка, 5 класс'),
  ('obj:verb_tense', 1, 'essential', 'is_a', 'obj:feature', 'глагольное время — грамматическая категория, которая показывает соотнесённость действия с моментом речи', 'world:linguistics/200 — Большая российская энциклопедия, статья «Глагол»'),
  ('obj:verb_person', 1, 'essential', 'is_a', 'obj:feature', 'глагольное лицо — грамматическая категория, показывающая отношение действия к говорящему или собеседнику', 'world:linguistics/200 — учебник русского языка, 6 класс'),
  ('obj:verb_number', 1, 'essential', 'is_a', 'obj:feature', 'глагольное число — грамматическая категория, показывающая отношение действия к одному или нескольким предметам', 'world:linguistics/200 — учебник русского языка, 6 класс'),
  ('obj:verb_aspect', 1, 'essential', 'is_a', 'obj:feature', 'глагольный вид — грамматическая категория, показывающая завершённость или незавершённость действия', 'world:linguistics/200 — Большая российская энциклопедия, статья «Глагол»'),
  ('obj:sentence_purpose', 1, 'essential', 'is_a', 'obj:feature', 'цель высказывания — коммуникативная задача предложения: сообщить, спросить или побудить', 'world:linguistics/200 — Большая российская энциклопедия, статья «Предложение»'),
  ('obj:sentence_polarity', 1, 'essential', 'is_a', 'obj:feature', 'утверждение — сообщение о наличии действия, признака или связи, противопоставленное отрицанию', 'world:linguistics/200 — учебник русского языка, 8 класс'),
  ('obj:language_exercise', 1, 'essential', 'is_a', 'obj:task', 'языковое упражнение — учебная задача для закрепления знаний о языке и формирования речевого умения', 'world:linguistics/200 — учебник русского языка для средней школы'),
  ('obj:orthographic_error', 1, 'essential', 'is_a', 'obj:feature', 'орфографическая ошибка — нарушение правила написания слова или его части', 'world:linguistics/200 — учебник русского языка для средней школы'),
  ('obj:punctuation_error', 1, 'essential', 'is_a', 'obj:feature', 'пунктуационная ошибка — нарушение правила постановки знака препинания', 'world:linguistics/200 — учебник русского языка для средней школы'),
  ('obj:assessment_criterion_linguistics', 1, 'essential', 'is_a', 'obj:feature', 'языковой критерий — признак, по которому оценивают правильность ученического ответа о языке', 'world:linguistics/200 — Федеральный государственный образовательный стандарт основного общего образования');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:grammatical_gender', 'russian_gender_count', 'число грамматических родов русского языка', 3, 1, 'шт.', 'мужской, женский и средний род', 'kb', 'world:linguistics/200 — учебник русского языка, 5 класс'),
  ('obj:verb_tense', 'russian_verb_tense_count', 'число времён русского глагола', 3, 1, 'шт.', 'настоящее, прошедшее и будущее время', 'kb', 'world:linguistics/200 — учебник русского языка, 5 класс'),
  ('obj:verb_person', 'russian_verb_person_count', 'число лиц русского глагола', 3, 1, 'шт.', 'первое, второе и третье лицо в формах настоящего и будущего времени', 'kb', 'world:linguistics/200 — учебник русского языка, 6 класс'),
  ('obj:verb_number', 'russian_verb_number_count', 'число форм числа русского глагола', 2, 1, 'шт.', 'единственное и множественное число', 'kb', 'world:linguistics/200 — учебник русского языка, 5 класс'),
  ('obj:verb_aspect', 'russian_verb_aspect_count', 'число видов русского глагола', 2, 1, 'шт.', 'совершенный и несовершенный вид', 'kb', 'world:linguistics/200 — Большая российская энциклопедия, статья «Глагол»'),
  ('obj:sentence_purpose', 'russian_sentence_purpose_count', 'число основных целей высказывания', 3, 1, 'шт.', 'повествовательные, вопросительные и побудительные предложения', 'kb', 'world:linguistics/200 — учебник русского языка, 5 класс'),
  ('obj:sentence_polarity', 'russian_sentence_polarity_count', 'число типов утверждения по отношению к отрицанию', 2, 1, 'шт.', 'утвердительные и отрицательные предложения', 'kb', 'world:linguistics/200 — учебник русского языка, 8 класс'),
  ('obj:language_exercise', 'exercise_answer_count', 'число ответов в упражнении', 1, 1, 'шт.', 'минимальный формат упражнения с одним проверяемым ответом', 'kb', 'world:linguistics/200 — методика обучения русскому языку'),
  ('obj:student_answer', 'answer_score_maximum', 'максимальная доля правильного ответа', 1, 1, 'доля', 'эталон полностью правильного ответа', 'kb', 'world:linguistics/200 — методика оценивания учебных результатов'),
  ('obj:orthographic_error', 'error_mark_count', 'число отметок одной орфографической ошибки', 1, 1, 'шт.', 'одна отдельная ошибка учитывается как одна отметка при проверке работы', 'kb', 'world:linguistics/200 — критерии оценивания письменных работ'),
  ('obj:punctuation_error', 'error_mark_count', 'число отметок одной пунктуационной ошибки', 1, 1, 'шт.', 'одна отдельная ошибка учитывается как одна отметка при проверке работы', 'kb', 'world:linguistics/200 — критерии оценивания письменных работ'),
  ('obj:assessment_criterion_linguistics', 'criterion_count_minimum', 'минимальное число критериев проверки ответа', 1, 1, 'шт.', 'одного критерия достаточно для проверки одного отдельно заданного признака', 'kb', 'world:linguistics/200 — методика оценивания учебных результатов');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:grammatical_gender', 'world:linguistics/200'),
  ('dom:science.linguistics', 'obj:verb_tense', 'world:linguistics/200'),
  ('dom:science.linguistics', 'obj:verb_person', 'world:linguistics/200'),
  ('dom:science.linguistics', 'obj:verb_number', 'world:linguistics/200'),
  ('dom:science.linguistics', 'obj:verb_aspect', 'world:linguistics/200'),
  ('dom:science.linguistics', 'obj:sentence_purpose', 'world:linguistics/200'),
  ('dom:science.linguistics', 'obj:sentence_polarity', 'world:linguistics/200'),
  ('dom:science.linguistics', 'obj:language_exercise', 'world:linguistics/200'),
  ('dom:science.linguistics', 'obj:orthographic_error', 'world:linguistics/200'),
  ('dom:science.linguistics', 'obj:punctuation_error', 'world:linguistics/200'),
  ('dom:science.linguistics', 'obj:assessment_criterion_linguistics', 'world:linguistics/200');
