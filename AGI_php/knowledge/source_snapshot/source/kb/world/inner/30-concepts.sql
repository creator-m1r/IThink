-- Внутренний мир: базовые понятия мышления, веры, надежды и внутреннего выбора.
-- Метка строк — source = 'world:inner/30'. Определения нейтральны и справочны;
-- источники — Большая российская энциклопедия и учебник обществознания.

DELETE FROM rita_concept WHERE source = 'world:inner/30';
DELETE FROM rita_relation WHERE source = 'world:inner/30';
DELETE FROM rita_essence WHERE source = 'world:inner/30';
DELETE FROM rita_domain_member WHERE source = 'world:inner/30';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:mind', 'object', 'ум', '', '', 'm', 'kb', 'world:inner/30', 'kb', NULL),
  ('obj:thought', 'object', 'мысль', '', '', 'f', 'kb', 'world:inner/30', 'kb', NULL),
  ('obj:faith', 'object', 'вера', '', '', 'f', 'kb', 'world:inner/30', 'kb', NULL),
  ('obj:hope', 'object', 'надежда', '', '', 'f', 'kb', 'world:inner/30', 'kb', NULL),
  ('obj:lie', 'object', 'ложь', '', '', 'f', 'kb', 'world:inner/30', 'kb', NULL),
  ('obj:inner_truth', 'object', 'правда', '', '', 'f', 'kb', 'world:inner/30', 'kb', NULL),
  ('obj:inner_question', 'object', 'вопрос', '', '', 'm', 'kb', 'world:inner/30', 'kb', NULL),
  ('obj:inner_answer', 'object', 'ответ', '', '', 'm', 'kb', 'world:inner/30', 'kb', NULL),
  ('obj:inner_idea', 'object', 'идея', '', '', 'f', 'kb', 'world:inner/30', 'kb', NULL),
  ('obj:luck', 'object', 'удача', '', '', 'f', 'kb', 'world:inner/30', 'kb', NULL),
  ('obj:inner_deed', 'object', 'дело', '', '', 'n', 'kb', 'world:inner/30', 'kb', NULL),
  ('obj:inner_effort', 'object', 'труд', '', '', 'm', 'kb', 'world:inner/30', 'kb', NULL),
  ('obj:inner_decision', 'object', 'решение', '', '', 'n', 'kb', 'world:inner/30', 'kb', NULL),
  ('obj:inner_example', 'object', 'пример', '', '', 'm', 'kb', 'world:inner/30', 'kb', NULL),
  ('obj:inner_path', 'object', 'путь', '', '', 'm', 'kb', 'world:inner/30', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:mind', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:inner/30', 'kb'),
  ('obj:thought', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:inner/30', 'kb'),
  ('obj:faith', 'is_a', 'obj:value', NULL, 1, 'kb', 'world:inner/30', 'kb'),
  ('obj:hope', 'is_a', 'obj:feeling', NULL, 1, 'kb', 'world:inner/30', 'kb'),
  ('obj:lie', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:inner/30', 'kb'),
  ('obj:inner_truth', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:inner/30', 'kb'),
  ('obj:inner_question', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:inner/30', 'kb'),
  ('obj:inner_answer', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:inner/30', 'kb'),
  ('obj:inner_idea', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:inner/30', 'kb'),
  ('obj:luck', 'is_a', 'obj:feeling', NULL, 1, 'kb', 'world:inner/30', 'kb'),
  ('obj:inner_deed', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:inner/30', 'kb'),
  ('obj:inner_effort', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:inner/30', 'kb'),
  ('obj:inner_decision', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:inner/30', 'kb'),
  ('obj:inner_example', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:inner/30', 'kb'),
  ('obj:inner_path', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:inner/30', 'kb'),
  ('obj:inner_effort', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:inner/30', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:mind', 1, 'essential', 'is_a', 'obj:notion', 'ум — способность понимать, сравнивать и связывать сведения', 'world:inner/30 — Большая российская энциклопедия, статья «Ум»'),
  ('obj:mind', 2, 'fact', 'fact', '', 'Ум помогает человеку находить решение новой задачи.', 'world:inner/30 — учебник обществознания'),
  ('obj:thought', 1, 'essential', 'is_a', 'obj:notion', 'мысль — содержание сознания, в котором человек осмысливает предмет или событие', 'world:inner/30 — Большая российская энциклопедия, статья «Мышление»'),
  ('obj:thought', 2, 'fact', 'fact', '', 'Мысль может быть выражена словами, образом или поступком.', 'world:inner/30 — учебник обществознания'),
  ('obj:faith', 1, 'essential', 'is_a', 'obj:value', 'вера — внутреннее принятие чего-либо как истинного или значимого без полного доказательства', 'world:inner/30 — Большая российская энциклопедия, статья «Вера»'),
  ('obj:faith', 2, 'fact', 'fact', '', 'Вера может опираться на личный опыт, доверие или убеждение.', 'world:inner/30 — учебник обществознания'),
  ('obj:hope', 1, 'essential', 'is_a', 'obj:feeling', 'надежда — ожидание желательного события и уверенность в возможности его наступления', 'world:inner/30 — Большая российская энциклопедия, статья «Надежда»'),
  ('obj:hope', 2, 'fact', 'fact', '', 'Надежда поддерживает человека, когда результат ещё не определён.', 'world:inner/30 — учебник обществознания'),
  ('obj:lie', 1, 'essential', 'is_a', 'obj:notion', 'ложь — намеренно искажённое сообщение, выдаваемое за правду', 'world:inner/30 — Большая российская энциклопедия, статья «Ложь»'),
  ('obj:lie', 2, 'fact', 'fact', '', 'Ложь отличается от ошибки тем, что говорящий сознательно сообщает неверное.', 'world:inner/30 — учебник обществознания'),
  ('obj:inner_truth', 1, 'essential', 'is_a', 'obj:notion', 'правда — соответствие высказывания тому, что человек считает действительным', 'world:inner/30 — Большая российская энциклопедия, статья «Истина»'),
  ('obj:inner_truth', 2, 'fact', 'fact', '', 'Правду проверяют сопоставлением высказывания с фактами и опытом.', 'world:inner/30 — учебник обществознания'),
  ('obj:inner_question', 1, 'essential', 'is_a', 'obj:notion', 'вопрос — форма мысли, направленная на получение неизвестного ответа', 'world:inner/30 — учебник обществознания'),
  ('obj:inner_question', 2, 'fact', 'fact', '', 'Вопрос помогает уточнить предмет разговора или начать исследование.', 'world:inner/30 — учебник обществознания'),
  ('obj:inner_answer', 1, 'essential', 'is_a', 'obj:notion', 'ответ — сообщение, которое объясняет вопрос или сообщает результат поиска', 'world:inner/30 — учебник обществознания'),
  ('obj:inner_answer', 2, 'fact', 'fact', '', 'Хороший ответ относится к вопросу и опирается на доступные сведения.', 'world:inner/30 — учебник обществознания'),
  ('obj:inner_idea', 1, 'essential', 'is_a', 'obj:notion', 'идея — мысль, в которой выражен замысел или возможный способ действия', 'world:inner/30 — Большая российская энциклопедия, статья «Идея»'),
  ('obj:inner_idea', 2, 'fact', 'fact', '', 'Идея может стать основой плана, решения или произведения.', 'world:inner/30 — учебник обществознания'),
  ('obj:luck', 1, 'essential', 'is_a', 'obj:feeling', 'удача — переживание благоприятного исхода, который частично зависит от случая', 'world:inner/30 — учебник обществознания'),
  ('obj:luck', 2, 'fact', 'fact', '', 'Удача не заменяет подготовку, но может повлиять на результат события.', 'world:inner/30 — учебник обществознания'),
  ('obj:inner_deed', 1, 'essential', 'is_a', 'obj:notion', 'дело — занятие или поступок, которому человек отдаёт время и силы', 'world:inner/30 — учебник обществознания'),
  ('obj:inner_deed', 2, 'fact', 'fact', '', 'Дело получает смысл через цель и последствия для человека или мира.', 'world:inner/30 — учебник обществознания'),
  ('obj:inner_effort', 1, 'essential', 'is_a', 'obj:notion', 'труд — сознательная деятельность, требующая усилий для достижения результата', 'world:inner/30 — Большая российская энциклопедия, статья «Труд»'),
  ('obj:inner_effort', 2, 'fact', 'fact', '', 'Труд может быть умственным или физическим.', 'world:inner/30 — учебник обществознания'),
  ('obj:inner_decision', 1, 'essential', 'is_a', 'obj:notion', 'решение — внутренний выбор способа действовать после обдумывания вариантов', 'world:inner/30 — учебник обществознания'),
  ('obj:inner_decision', 2, 'fact', 'fact', '', 'Решение связывает оценку обстоятельств с последующим действием.', 'world:inner/30 — учебник обществознания'),
  ('obj:inner_example', 1, 'essential', 'is_a', 'obj:notion', 'пример — отдельный случай, который помогает понять правило или выбрать поступок', 'world:inner/30 — учебник обществознания'),
  ('obj:inner_example', 2, 'fact', 'fact', '', 'Пример делает общее объяснение понятнее и проверяемее.', 'world:inner/30 — учебник обществознания'),
  ('obj:inner_path', 1, 'essential', 'is_a', 'obj:notion', 'путь — последовательность шагов, ведущая от исходного положения к цели', 'world:inner/30 — учебник обществознания'),
  ('obj:inner_path', 2, 'fact', 'fact', '', 'Путь может быть физическим маршрутом или последовательностью мыслительных действий.', 'world:inner/30 — учебник обществознания');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:inner', 'obj:mind', 'world:inner/30'),
  ('dom:inner', 'obj:thought', 'world:inner/30'),
  ('dom:inner', 'obj:faith', 'world:inner/30'),
  ('dom:inner', 'obj:hope', 'world:inner/30'),
  ('dom:inner', 'obj:lie', 'world:inner/30'),
  ('dom:inner', 'obj:inner_truth', 'world:inner/30'),
  ('dom:inner', 'obj:inner_question', 'world:inner/30'),
  ('dom:inner', 'obj:inner_answer', 'world:inner/30'),
  ('dom:inner', 'obj:inner_idea', 'world:inner/30'),
  ('dom:inner', 'obj:luck', 'world:inner/30'),
  ('dom:inner', 'obj:inner_deed', 'world:inner/30'),
  ('dom:inner', 'obj:inner_effort', 'world:inner/30'),
  ('dom:inner', 'obj:inner_decision', 'world:inner/30'),
  ('dom:inner', 'obj:inner_example', 'world:inner/30'),
  ('dom:inner', 'obj:inner_path', 'world:inner/30');
