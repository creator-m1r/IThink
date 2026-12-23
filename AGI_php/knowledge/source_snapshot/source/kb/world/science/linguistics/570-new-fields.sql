-- Языкознание, задача 570: направления и явления языка.
-- Метка строк — source = 'world:linguistics/570'.
-- Источники: Большая российская энциклопедия; учебники общего языкознания.

DELETE FROM rita_concept WHERE source = 'world:linguistics/570';
DELETE FROM rita_relation WHERE source = 'world:linguistics/570';
DELETE FROM rita_essence WHERE source = 'world:linguistics/570';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/570';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:historical_linguistics', 'object', 'языкознание', 'историческое', '', 'n', 'kb', 'world:linguistics/570', 'kb', NULL),
  ('obj:descriptive_linguistics', 'object', 'языкознание', 'описательное', '', 'n', 'kb', 'world:linguistics/570', 'kb', NULL),
  ('obj:theoretical_linguistics', 'object', 'языкознание', 'теоретическое', '', 'n', 'kb', 'world:linguistics/570', 'kb', NULL),
  ('obj:applied_linguistics', 'object', 'языкознание', 'прикладное', '', 'n', 'kb', 'world:linguistics/570', 'kb', NULL),
  ('obj:computational_linguistics', 'object', 'лингвистика', 'вычислительный', '', 'f', 'kb', 'world:linguistics/570', 'kb', NULL),
  ('obj:language_acquisition', 'object', 'усвоение', 'языковой', '', 'n', 'kb', 'world:linguistics/570', 'kb', NULL),
  ('obj:bilingualism', 'object', 'двуязычие', '', '', 'n', 'kb', 'world:linguistics/570', 'kb', NULL),
  ('obj:multilingualism', 'object', 'многоязычие', '', '', 'n', 'kb', 'world:linguistics/570', 'kb', NULL),
  ('obj:linguistic_universal', 'object', 'универсалия', 'языковой', '', 'f', 'kb', 'world:linguistics/570', 'kb', NULL),
  ('obj:language_standardization', 'object', 'стандартизация', 'языковой', '', 'f', 'kb', 'world:linguistics/570', 'kb', NULL),
  ('obj:language_maintenance', 'object', 'поддержание', 'языковой', '', 'n', 'kb', 'world:linguistics/570', 'kb', NULL),
  ('obj:language_attrition', 'object', 'утрата', 'языковой', '', 'f', 'kb', 'world:linguistics/570', 'kb', NULL),
  ('obj:linguistic_reconstruction', 'object', 'реконструкция', 'лингвистический', '', 'f', 'kb', 'world:linguistics/570', 'kb', NULL),
  ('obj:dialect_continuum', 'object', 'континуум', 'диалектный', '', 'm', 'kb', 'world:linguistics/570', 'kb', NULL),
  ('obj:language_ideology', 'object', 'идеология', 'языковой', '', 'f', 'kb', 'world:linguistics/570', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:historical_linguistics', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:linguistics/570', 'kb'),
  ('obj:descriptive_linguistics', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:linguistics/570', 'kb'),
  ('obj:theoretical_linguistics', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:linguistics/570', 'kb'),
  ('obj:applied_linguistics', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:linguistics/570', 'kb'),
  ('obj:computational_linguistics', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:linguistics/570', 'kb'),
  ('obj:language_acquisition', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/570', 'kb'),
  ('obj:bilingualism', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/570', 'kb'),
  ('obj:multilingualism', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/570', 'kb'),
  ('obj:linguistic_universal', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:linguistics/570', 'kb'),
  ('obj:language_standardization', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:linguistics/570', 'kb'),
  ('obj:language_maintenance', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:linguistics/570', 'kb'),
  ('obj:language_attrition', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/570', 'kb'),
  ('obj:linguistic_reconstruction', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:linguistics/570', 'kb'),
  ('obj:dialect_continuum', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:linguistics/570', 'kb'),
  ('obj:language_ideology', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:linguistics/570', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:historical_linguistics', 1, 'essential', 'is_a', 'obj:science', 'историческое языкознание — раздел языкознания, изучающий изменение языков во времени', 'world:linguistics/570 — Большая российская энциклопедия, статья «Историческое языкознание»'),
  ('obj:historical_linguistics', 2, 'fact', 'has_prop', 'prop:historical', 'Историческое языкознание сопоставляет языковые данные разных эпох.', 'world:linguistics/570 — учебники общего языкознания'),
  ('obj:descriptive_linguistics', 1, 'essential', 'is_a', 'obj:science', 'описательное языкознание — раздел языкознания, описывающий язык в определённом состоянии', 'world:linguistics/570 — Большая российская энциклопедия, статья «Описательное языкознание»'),
  ('obj:descriptive_linguistics', 2, 'fact', 'has_prop', 'prop:descriptive', 'Описательное языкознание фиксирует наблюдаемые языковые формы и правила их употребления.', 'world:linguistics/570 — учебники общего языкознания'),
  ('obj:theoretical_linguistics', 1, 'essential', 'is_a', 'obj:science', 'теоретическое языкознание — раздел языкознания, формулирующий общие принципы устройства языка', 'world:linguistics/570 — учебники общего языкознания'),
  ('obj:theoretical_linguistics', 2, 'fact', 'has_prop', 'prop:abstract', 'Теоретическое языкознание строит обобщённые модели языковых систем.', 'world:linguistics/570 — учебники общего языкознания'),
  ('obj:applied_linguistics', 1, 'essential', 'is_a', 'obj:science', 'прикладное языкознание — раздел языкознания, применяющий знания о языке к практическим задачам', 'world:linguistics/570 — Большая российская энциклопедия, статья «Прикладная лингвистика»'),
  ('obj:applied_linguistics', 2, 'fact', 'has_prop', 'prop:practical', 'Прикладное языкознание применяется в переводе, обучении языкам и создании языковых технологий.', 'world:linguistics/570 — учебники прикладной лингвистики'),
  ('obj:computational_linguistics', 1, 'essential', 'is_a', 'obj:science', 'вычислительная лингвистика — раздел языкознания, использующий вычислительные методы для обработки языка', 'world:linguistics/570 — учебники компьютерной лингвистики'),
  ('obj:computational_linguistics', 2, 'fact', 'has_prop', 'prop:computational', 'Вычислительная лингвистика используется в машинном переводе и распознавании речи.', 'world:linguistics/570 — учебники компьютерной лингвистики'),
  ('obj:language_acquisition', 1, 'essential', 'is_a', 'obj:phenomenon', 'усвоение — процесс, в котором человек овладевает языковой системой', 'world:linguistics/570 — учебники психолингвистики'),
  ('obj:language_acquisition', 2, 'fact', 'has_prop', 'prop:developmental', 'Усвоение первого языка начинается в детстве при взаимодействии с носителями языка.', 'world:linguistics/570 — учебники психолингвистики'),
  ('obj:bilingualism', 1, 'essential', 'is_a', 'obj:phenomenon', 'двуязычие — владение и использование двух языков одним человеком или сообществом', 'world:linguistics/570 — Большая российская энциклопедия, статья «Двуязычие»'),
  ('obj:bilingualism', 2, 'fact', 'has_prop', 'prop:multilingual', 'При двуязычии языки могут использоваться в разных сферах общения.', 'world:linguistics/570 — учебники социолингвистики'),
  ('obj:multilingualism', 1, 'essential', 'is_a', 'obj:phenomenon', 'многоязычие — владение и использование нескольких языков человеком или сообществом', 'world:linguistics/570 — учебники социолингвистики'),
  ('obj:multilingualism', 2, 'fact', 'has_prop', 'prop:multilingual', 'Многоязычие может включать языки разного социального статуса.', 'world:linguistics/570 — учебники социолингвистики'),
  ('obj:linguistic_universal', 1, 'essential', 'is_a', 'obj:feature', 'языковая универсалия — свойство или закономерность, обнаруживаемая во многих языках', 'world:linguistics/570 — учебники типологии языков'),
  ('obj:linguistic_universal', 2, 'fact', 'has_prop', 'prop:crosslinguistic', 'Языковые универсалии выявляют при сравнении языков.', 'world:linguistics/570 — учебники типологии языков'),
  ('obj:language_standardization', 1, 'essential', 'is_a', 'obj:activity', 'языковая стандартизация — установление и распространение норм употребления языка', 'world:linguistics/570 — учебники социолингвистики'),
  ('obj:language_standardization', 2, 'fact', 'has_prop', 'prop:normative', 'Языковая стандартизация закрепляет нормы в словарях, грамматиках и справочниках.', 'world:linguistics/570 — учебники социолингвистики'),
  ('obj:language_maintenance', 1, 'essential', 'is_a', 'obj:activity', 'языковое поддержание — сохранение использования языка сообществом и передача его новым поколениям', 'world:linguistics/570 — материалы ЮНЕСКО о языковом многообразии'),
  ('obj:language_maintenance', 2, 'fact', 'has_prop', 'prop:preservative', 'Языковое поддержание поддерживает передачу языка в семье, образовании и общественной жизни.', 'world:linguistics/570 — материалы ЮНЕСКО о языковом многообразии'),
  ('obj:language_attrition', 1, 'essential', 'is_a', 'obj:phenomenon', 'языковая утрата — ослабление владения языком или прекращение его использования', 'world:linguistics/570 — учебники социолингвистики'),
  ('obj:language_attrition', 2, 'fact', 'has_prop', 'prop:decreasing', 'Языковая утрата может происходить при переходе сообщества на другой язык.', 'world:linguistics/570 — учебники социолингвистики'),
  ('obj:linguistic_reconstruction', 1, 'essential', 'is_a', 'obj:method', 'лингвистическая реконструкция — метод восстановления свойств более раннего языка по сопоставлению родственных языков', 'world:linguistics/570 — Большая российская энциклопедия, статья «Сравнительно-историческое языкознание»'),
  ('obj:linguistic_reconstruction', 2, 'fact', 'has_prop', 'prop:comparative', 'Лингвистическая реконструкция использует регулярные соответствия между родственными языками.', 'world:linguistics/570 — учебники исторического языкознания'),
  ('obj:dialect_continuum', 1, 'essential', 'is_a', 'obj:phenomenon', 'диалектный континуум — последовательность близких диалектов, между соседними из которых различия невелики', 'world:linguistics/570 — учебники диалектологии'),
  ('obj:dialect_continuum', 2, 'fact', 'has_prop', 'prop:geographical', 'В диалектном континууме соседние говоры обычно взаимно понятнее удалённых.', 'world:linguistics/570 — учебники диалектологии'),
  ('obj:language_ideology', 1, 'essential', 'is_a', 'obj:notion', 'языковая идеология — совокупность представлений о языках, их ценности и правильности употребления', 'world:linguistics/570 — учебники социолингвистики'),
  ('obj:language_ideology', 2, 'fact', 'has_prop', 'prop:social', 'Языковая идеология влияет на выбор языка и оценку вариантов речи.', 'world:linguistics/570 — учебники социолингвистики');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:historical_linguistics', 'world:linguistics/570'),
  ('dom:science.linguistics', 'obj:descriptive_linguistics', 'world:linguistics/570'),
  ('dom:science.linguistics', 'obj:theoretical_linguistics', 'world:linguistics/570'),
  ('dom:science.linguistics', 'obj:applied_linguistics', 'world:linguistics/570'),
  ('dom:science.linguistics', 'obj:computational_linguistics', 'world:linguistics/570'),
  ('dom:science.linguistics', 'obj:language_acquisition', 'world:linguistics/570'),
  ('dom:science.linguistics', 'obj:bilingualism', 'world:linguistics/570'),
  ('dom:science.linguistics', 'obj:multilingualism', 'world:linguistics/570'),
  ('dom:science.linguistics', 'obj:linguistic_universal', 'world:linguistics/570'),
  ('dom:science.linguistics', 'obj:language_standardization', 'world:linguistics/570'),
  ('dom:science.linguistics', 'obj:language_maintenance', 'world:linguistics/570'),
  ('dom:science.linguistics', 'obj:language_attrition', 'world:linguistics/570'),
  ('dom:science.linguistics', 'obj:linguistic_reconstruction', 'world:linguistics/570'),
  ('dom:science.linguistics', 'obj:dialect_continuum', 'world:linguistics/570'),
  ('dom:science.linguistics', 'obj:language_ideology', 'world:linguistics/570');
