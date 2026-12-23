-- Проект правил выбора вида по смыслу (88). Данные не подключены к RitaSocial и не считаются реализацией правил.
-- Условия — JSON-объект: все названные признаки должны быть установлены и равны значениям из объекта.
-- Пропущенное или unknown не равно отрицательному признаку. Совпавшие правила одного действия могут дать
-- несколько кандидатов; приоритет задаёт порядок проверки, но не отменяет сохранение неоднозначности.
-- Признаки являются проектируемым расширением rita-dialogue-semantics/1; адаптер пока их не вычисляет.
CREATE TABLE IF NOT EXISTS rita_dialogue_semantic_rule (
  id VARCHAR(32) NOT NULL PRIMARY KEY,
  priority INTEGER NOT NULL,
  conditions TEXT NOT NULL,
  result_kind VARCHAR(32) NOT NULL,
  status VARCHAR(16) NOT NULL,
  note_ru TEXT NOT NULL,
  example_ru TEXT NOT NULL
);

-- Соответствия форм старого RitaReplySense проектируемому признаку вопроса. Это кандидаты,
-- а не подтверждение смысла: старые формы определяются в том числе по текстовым образцам.
CREATE TABLE IF NOT EXISTS rita_dialogue_question_form (
  source_form VARCHAR(24) NOT NULL PRIMARY KEY,
  question_kind VARCHAR(24) NOT NULL,
  note_ru TEXT NOT NULL
);
REPLACE INTO rita_dialogue_question_form (source_form, question_kind, note_ru) VALUES
  ('def', 'definition', 'вопрос об определении'),
  ('compare', 'comparison', 'вопрос о сравнении'),
  ('choice', 'alternative', 'выбор из названного'),
  ('why', 'reason', 'вопрос о причине'),
  ('number', 'quantity', 'вопрос о количестве'),
  ('yesno', 'yesno', 'общий вопрос'),
  ('who', 'participant', 'вопрос об участнике'),
  ('where', 'place', 'вопрос о месте'),
  ('how', 'method', 'вопрос о способе'),
  ('which', 'attribute', 'вопрос о признаке'),
  ('what', 'entity', 'вопрос о предмете');

-- Признак предпочтения (f9-2-4): лемма глагола или связки, по которой реплика сообщает о склонности.
-- Полярность берётся из смысла части, а не из этой таблицы: это только словарный признак отношения.
CREATE TABLE IF NOT EXISTS rita_dialogue_preference (
  lemma   VARCHAR(40) NOT NULL PRIMARY KEY,
  note_ru TEXT
);
DELETE FROM rita_dialogue_preference WHERE 1 = 1;
REPLACE INTO rita_dialogue_preference (lemma, note_ru) VALUES
  ('нравиться', 'нравится или не нравится'),
  ('любить', 'любит или не любит'),
  ('обожать', 'сильное предпочтение'),
  ('предпочитать', 'выбор одного перед другим'),
  ('увлекаться', 'склонность к занятию');

-- Вид реплики по образцу, которого не различает разбор намерений (f9-2-4): поправка «не X, а Y».
-- replacement_present — названо ли новое содержание наряду с отвергнутым.
CREATE TABLE IF NOT EXISTS rita_dialogue_act_marker (
  act                 VARCHAR(24) NOT NULL,
  pattern             VARCHAR(200) NOT NULL,
  replacement_present INTEGER NOT NULL,
  note_ru             TEXT,
  PRIMARY KEY (act, pattern)
);
DELETE FROM rita_dialogue_act_marker WHERE 1 = 1;
REPLACE INTO rita_dialogue_act_marker (act, pattern, replacement_present, note_ru) VALUES
  ('correction', '(?:^|\s)не\s+\S[^,]{0,40},\s*а\s', 1, 'не прежнее, а новое');

-- Какой общественный вид реплики (social.act) отвечает смысловому виду правила (f9-2-4):
-- понятный по смыслу вид подставляется первым, образцы social.act остаются запасным путём.
CREATE TABLE IF NOT EXISTS rita_dialogue_kind_act (
  kind       VARCHAR(32) NOT NULL PRIMARY KEY,
  social_act VARCHAR(32) NOT NULL,
  note_ru    TEXT
);
DELETE FROM rita_dialogue_kind_act WHERE 1 = 1;
REPLACE INTO rita_dialogue_kind_act (kind, social_act, note_ru) VALUES
  ('choice', 'choice', 'выбор из названного — тот же вид'),
  ('dislike', 'dislike', 'отвергаемое предпочтение'),
  ('correction', 'correction', 'поправка с явными прежним и новым');

-- Разделитель вариантов выбора (f9-2-4): сколько разделителей в реплике, столько названных вариантов плюс один.
CREATE TABLE IF NOT EXISTS rita_dialogue_option_marker (
  form      VARCHAR(24) NOT NULL PRIMARY KEY,
  separator VARCHAR(80) NOT NULL,
  note_ru   TEXT
);
DELETE FROM rita_dialogue_option_marker WHERE 1 = 1;
REPLACE INTO rita_dialogue_option_marker (form, separator, note_ru) VALUES
  ('choice', '(?<=\p{L})\s+или\s+(?=\p{L})', 'сочинительный разделитель вариантов');

-- Смысл правила подтверждён отложенными группами перефразировок (Rita/exam/lang-paraphrase.json):
-- признаки вычисляются настоящим разбором реплики, а не подставляются под пример. Неподтверждённые
-- строки остаются planned и в выборе хода не участвуют (см. RitaDialogueRuleMatcher::resolve).

REPLACE INTO rita_dialogue_semantic_rule (id, priority, conditions, result_kind, status, note_ru, example_ru) VALUES
  ('SR-001', 10, '{"act":"question","question_kind":"alternative","option_count":2}', 'choice', 'verified', 'Вопрос о выборе при двух различимых вариантах; сохранить оба.', 'Чай или кофе?'),
  ('SR-002', 20, '{"act":"question","question_kind":"comparison"}', 'comparison', 'verified', 'Вопрос о сравнении; сохранить обе стороны и признак.', 'Что тяжелее: вата или железо?'),
  ('SR-003', 30, '{"act":"question","question_kind":"reason"}', 'why', 'verified', 'Вопрос об основании или причине.', 'Почему листья желтеют?'),
  ('SR-004', 40, '{"act":"question","question_kind":"quantity"}', 'quantity', 'verified', 'Вопрос о количестве, мере или числе.', 'Сколько ног у паука?'),
  ('SR-005', 50, '{"act":"question","question_kind":"definition"}', 'definition', 'verified', 'Вопрос о значении или определении понятия.', 'Что такое насос?'),
  ('SR-006', 60, '{"act":"question","question_kind":"yesno"}', 'yesno', 'verified', 'Общий вопрос с ответом да или нет; не считать ответ заранее известным.', 'Есть ли у кошки хвост?'),
  ('SR-007', 70, '{"act":"question","question_kind":"participant"}', 'participant', 'verified', 'Вопрос об участнике действия; сохранить запрошенную роль.', 'Кто лечит людей?'),
  ('SR-008', 80, '{"act":"question","question_kind":"place"}', 'place', 'verified', 'Вопрос о месте или направлении.', 'Где живёт медведь?'),
  ('SR-009', 90, '{"act":"question","question_kind":"time"}', 'time', 'planned', 'Вопрос о времени или последовательности.', 'Когда это произошло?'),
  ('SR-010', 100, '{"act":"request","target":"action"}', 'request', 'planned', 'Просьба выполнить действие без предположения о выполнении.', 'Объясни, как работает насос.'),
  ('SR-011', 110, '{"act":"request","target":"information"}', 'information_request', 'planned', 'Просьба сообщить сведения.', 'Расскажи о путешествии.'),
  ('SR-012', 120, '{"act":"statement","relation":"preference","polarity":"positive"}', 'like', 'verified', 'Положительное предпочтение с носителем и предметом.', 'Мне нравится музыка.'),
  ('SR-013', 130, '{"act":"statement","relation":"preference","polarity":"negative","scope":"predicate"}', 'dislike', 'verified', 'Отрицательное предпочтение; не переносить отрицание на объект.', 'Я не люблю шум.'),
  ('SR-014', 140, '{"act":"correction","replacement_present":true}', 'correction', 'verified', 'Исправление с явными прежним и новым содержанием.', 'Не музыка, а спорт.'),
  ('SR-015', 150, '{"act":"correction","replacement_present":false}', 'correction_open', 'planned', 'Неясную поправку связать с контекстом или уточнить.', 'Я не про это.'),
  ('SR-016', 160, '{"act":"response","relation":"agreement"}', 'agreement', 'planned', 'Согласие с указанной позицией, а не с произвольным фактом.', 'Да, я с тобой согласен.'),
  ('SR-017', 170, '{"act":"response","relation":"disagreement"}', 'disagreement', 'planned', 'Несогласие с указанной позицией.', 'Нет, я думаю иначе.'),
  ('SR-018', 180, '{"act":"response","relation":"uncertainty"}', 'uncertain', 'planned', 'Неуверенность; не достраивать уверенную позицию.', 'Я пока не знаю.'),
  ('SR-019', 190, '{"act":"response","relation":"gratitude"}', 'gratitude', 'planned', 'Благодарность с адресатом, если он установлен.', 'Спасибо за помощь.'),
  ('SR-020', 200, '{"act":"response","relation":"apology"}', 'apology', 'planned', 'Извинение; различать извинение говорящего и ответ на него.', 'Прости меня.'),
  ('SR-021', 210, '{"act":"response","relation":"greeting"}', 'greeting', 'planned', 'Приветствие с сохранением других намерений реплики.', 'Привет!'),
  ('SR-022', 220, '{"act":"response","relation":"farewell"}', 'farewell', 'planned', 'Прощание или завершение беседы.', 'До встречи.'),
  ('SR-023', 230, '{"act":"request","target":"topic_boundary"}', 'boundary', 'planned', 'Просьба прекратить обсуждение конкретной темы.', 'Не хочу это обсуждать.'),
  ('SR-024', 240, '{"act":"request","target":"pause"}', 'pause', 'planned', 'Просьба остановиться или вернуться позже.', 'Давай сделаем паузу.'),
  ('SR-025', 250, '{"act":"statement","modality":"hypothetical"}', 'hypothesis', 'planned', 'Гипотетическое содержание не превращать в подтверждённый факт.', 'Если бы я умел летать.'),
  ('SR-026', 260, '{"act":"statement","relation":"feeling"}', 'feeling', 'planned', 'Сообщённое чувство с носителем и источником, если они определены.', 'Мне грустно.'),
  ('SR-027', 270, '{"act":"statement","relation":"promise"}', 'promise', 'planned', 'Обещание говорящего; не приписывать его адресату.', 'Я обещаю помочь.'),
  ('SR-028', 280, '{"act":"request","target":"repair"}', 'repair', 'planned', 'Просьба исправить непонимание, сохранив прежний запрос.', 'Ты меня не поняла.'),
  ('SR-029', 290, '{"act":"answer","expected_role":"yesno","answer_value":"yes"}', 'answer_yes', 'planned', 'Утвердительный ответ на актуальный общий вопрос.', 'Да.'),
  ('SR-030', 300, '{"act":"answer","expected_role":"yesno","answer_value":"no"}', 'answer_no', 'planned', 'Отрицательный ответ на актуальный общий вопрос.', 'Нет.'),
  ('SR-031', 310, '{"act":"answer","expected_role":"entity","entity_resolved":true}', 'answer_entity', 'planned', 'Короткий ответ сущностью на актуальный вопрос.', 'Музыка.'),
  ('SR-032', 320, '{"act":"statement","relation":"identity","identity_role":"speaker_name"}', 'person_name', 'planned', 'Имя относится к говорящему и текущему чату.', 'Меня зовут Игорь.');
