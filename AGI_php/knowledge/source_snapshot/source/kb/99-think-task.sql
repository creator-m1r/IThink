-- Универсальный слой задач (D-483m): просьба → намерение × область картины мира → вид плана → общие шаги с исполнителями-
-- ответвлениями → вложенные планы → ответ. Порядок — Rita/brain/core/think/plan/RitaThinkPlanTask.php; здесь все слова,
-- маршруты, ответвления и нормы. Пары — «ключ=значение» через черту.
-- Файл грузится после 99-think-plan.sql (имя сортируется позже): шаг «Разложить» и шаблон «порядок действий» дополняют
-- каталог плана, не удаляя его.

DELETE FROM rita_order WHERE version = 1 AND tbl = 'guard' AND key_name = 'plan_task';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('guard', 1, 160, 'plan_task', 'on', 'универсальный слой задач: план по намерению и области, вложенные планы, общая доска (D-483m)');

-- Общий шаг «Разложить»: этапы найденной последовательности → вложенные планы (исполнитель subplan).
REPLACE INTO rita_plan_step_kind (kind, ord, port, title_ru, about_ru, parallel_ok, cost, terminal, source) VALUES
  ('decompose', 12, 'plan', 'Разложить', 'раскрыть каждый этап в свой вложенный план — шаги этапа, у них свои шаги', 0, 2, 0, 'think-task');

-- Вид плана «порядок действий» — как сделать что угодно: суп, гайку, дом, автомобиль.
DELETE FROM rita_plan_template WHERE task_kind = 'procedure';
REPLACE INTO rita_plan_template (task_kind, step_no, step_key, kind, what_ru, uses, needs_csv, if_gap, optional, source) VALUES
  ('procedure', 1, 's1', 'recall',    'что я знаю о том, как это делают',          'know',            '',      '',         0, 'think-task'),
  ('procedure', 2, 's2', 'search',    'найти порядок действий в открытых источниках', 'research.search', '',   's1.gap',   0, 'think-task'),
  ('procedure', 3, 's3', 'read',      'прочитать найденное и извлечь шаги',          'research.read',   's2',    's2.found', 0, 'think-task'),
  ('procedure', 4, 's4', 'ask_model', 'спросить модель о порядке действий',          'model_proposal',  's1',    's1.gap',   0, 'think-task'),
  ('procedure', 5, 's5', 'decompose', 'разложить этапы на действия',                 'plan',            's4',    '',         1, 'think-task'),
  ('procedure', 6, 's6', 'verify',    'сверить порядок действий',                    'research.verify', 's3,s4', '',         0, 'think-task'),
  ('procedure', 7, 's7', 'answer',    'ответить планом по шагам',                    'answer',          's6',    '',         0, 'think-task');

DELETE FROM rita_order WHERE version = 1 AND tbl = 'plan.task';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('plan.task', 1, 10, 'silent', 'offer|ritual|corrected', 'служебные утверждения, не влияющие на выбор'),
  ('plan.task', 1, 20, 'unknown', 'how_unknown=make', 'незнание «как сделать» → намерение'),
  ('plan.task', 1, 30, 'intents', 'рассчитать=calc|посчитать=calc|вычислить=calc|спроектировать=design|сконструировать=design|разработать=design|подобрать=select|выбрать=select|сравнить=compare|приготовить=make|сварить=make|построить=make|сделать=make|закрутить=make|починить=make|собрать=make|изготовить=make', 'глагол-просьба → намерение'),
  ('plan.task', 1, 40, 'force', 'calc|design|select', 'намерения, которые шлюз берёт и при готовом ответе (другие ходы их не решают)'),
  ('plan.task', 1, 50, 'routes', 'calc@*=engineering|design@*=design|select@*=design|compare@*=comparison|make@*=procedure', 'намерение@ветка области → вид плана (ветка — начало пути области, * — любая)'),
  ('plan.task', 1, 60, 'exec', '*.recall=world|engineering.recall=spec|design.recall=spec|comparison.recall=world|*.derive=given|engineering.compute=method|design.synthesize=method|*.compute=pass|*.synthesize=pass|*.search=search|*.read=read|*.ask_model=model|*.decompose=subplan|*.verify=verify|*.compare=pass|*.ask_human=ask_human|*.answer=pass', 'исполнитель шага: общий «*.шаг», ответвление «вид.шаг» или «вид.шаг@ветка»; port:<имя> — любой порт-решатель'),
  ('plan.task', 1, 70, 'error_cost', 'engineering=high|design=high|comparison=medium|procedure=low|technology=high|technology/food=low|everyday=low|dom:science.medicine=high', 'цена ошибки: область, ветка, вид плана'),
  ('plan.task', 1, 80, 'nest_guard', '8', 'предохранитель вложенности от зацикливания при ошибке — не норма; раскрытие останавливается по смыслу'),
  ('plan.task', 1, 85, 'elementary_words', '6', 'этап не длиннее стольких слов и начинается с известного действия — элементарен, не раскрывается'),
  ('plan.task', 1, 86, 'elementary_ask', 'Задача: «{goal}». Её этап: «{stage}». Нужно ли этот этап разбивать на отдельные шаги, чтобы человек смог его выполнить? Если этап понятен и выполняется сразу — НЕТ.', 'вопрос судье: раскрывать ли этап (раскрывается только при «да»)'),
  ('plan.task', 1, 87, 'judge_system', 'Ты — строгий и практичный инженер-технолог. Отвечай только ДА или НЕТ.', 'роль судьи раскрытия'),
  ('plan.task', 1, 88, 'judge_model', 'alice', 'модель-судья (протокол Ollama, OLLAMA_HOST)'),
  ('plan.task', 1, 89, 'judge_yes', 'ДА', 'ответ «да» судьи'),
  ('plan.task', 1, 92, 'judge_no', 'НЕТ', 'ответ «нет» судьи'),
  ('plan.task', 1, 90, 'budget', 'steps=0|requests=0', 'бюджет прогона: 0 — без предела (норм шагов и глубины нет, слово владельца)'),
  ('plan.task', 1, 95, 'gap_kinds', 'procedure|comparison', 'виды плана, где своего знания нет заранее: условные шаги поиска и модели входят сразу'),
  ('plan.task', 1, 100, 'max_children', '0', 'сколько этапов раскрывать в одном шаге «Разложить»: 0 — все'),
  ('plan.task', 1, 110, 'model_ask', '{question}', 'вопрос модели по умолчанию'),
  ('plan.task', 1, 120, 'model_ask.procedure', 'Как это сделать: {question} Перечисли основные этапы по порядку, пронумеруй их (1., 2., 3.), по одному короткому предложению на этап.', 'вопрос модели: порядок действий'),
  ('plan.task', 1, 130, 'model_ask.sub', 'Этап «{question}» в задаче «{parent}». Перечисли действия этого этапа по порядку, пронумеруй их (1., 2., 3.), коротко.', 'вопрос модели: вложенный этап'),
  ('plan.task', 1, 140, 'model_ask.engineering', '{question} Как решить эту инженерную задачу: какие исходные величины нужны и какие формулы или методы применить? Коротко, по шагам.', 'вопрос модели: инженерный расчёт'),
  ('plan.task', 1, 150, 'model_ask.design', '{question} Как спроектировать это: какие требования, какие варианты схемы и как выбрать лучший? Коротко, по шагам.', 'вопрос модели: проектирование'),
  ('plan.task', 1, 160, 'model_known', 'Известно: {known}.', 'что уже известно с доски — в вопрос модели'),
  ('plan.task', 1, 170, 'domain_lead', 'Это {kind}, область — {domain}.', 'начало ответа: вид задачи и область'),
  ('plan.task', 1, 180, 'kind_name.engineering', 'инженерный расчёт', 'имя вида плана'),
  ('plan.task', 1, 190, 'kind_name.design', 'проектирование', 'имя вида плана'),
  ('plan.task', 1, 200, 'kind_name.comparison', 'сравнение', 'имя вида плана'),
  ('plan.task', 1, 210, 'kind_name.procedure', 'порядок действий', 'имя вида плана'),
  ('plan.task', 1, 220, 'spec_lead', 'Понимаю задание: {title}; дано: {given}.', 'понятое инженерное задание'),
  ('plan.task', 1, 225, 'spec_lead_bare', 'Понимаю задание; дано: {given}.', 'понятое задание без названия области'),
  ('plan.task', 1, 230, 'chief_ok', 'Главный инженер нашёл вариантов: {n}.', 'итог круга главного инженера'),
  ('plan.task', 1, 240, 'chief_no', 'Своими решателями посчитать пока не могу: {why}.', 'круг главного инженера не дал варианта'),
  ('plan.task', 1, 250, 'chief_why', 'insufficient_input=не хватает исходных данных|no_candidates=нет готовой схемы для такого задания|error=решатель дал сбой', 'причина по состоянию круга'),
  ('plan.task', 1, 260, 'chief_why_default', 'расчёт не сложился', 'причина по умолчанию'),
  ('plan.task', 1, 270, 'nothing', 'Готового ответа у меня пока нет.', 'ничего не найдено и не предложено'),
  ('plan.task', 1, 280, 'ladder_lead', 'План по этапам:', 'перед лестницей вложенных этапов'),
  ('plan.task', 1, 300, 'method_kind', 'engineering', 'вид плана, по методам которого реплика признаётся задачей без глагола-просьбы'),
  ('plan.task', 1, 310, 'method_intent', 'calc', 'намерение такой реплики'),
  ('plan.task', 1, 320, 'method_ok', 'Метод — «{title}»: {formula}. Дано: {given}.{assumed} Результат: {out}.', 'расчёт по методу библиотеки'),
  ('plan.task', 1, 330, 'method_assumed', ' Допущения: {list}.', 'допущения метода по умолчанию'),
  ('plan.task', 1, 340, 'method_need', 'Подходит метод «{title}» ({formula}), но не хватает: {need}.', 'метод есть, входов не хватает'),
  ('plan.task', 1, 350, 'need_item', '{what} ({unit})', 'чего не хватает: слово и единица'),
  ('plan.task', 1, 360, 'method_need_q', 'Какое значение: {what}, {unit}?', 'вопрос человеку о недостающем входе метода'),
  ('plan.task', 1, 370, 'method_error', 'Метод «{title}» не сосчитался — проверь исходные данные.', 'формула не вычислилась'),
  ('plan.task', 1, 380, 'method_check_bad', 'Проверка не пройдена: результат вне разумного диапазона — проверь исходные данные.', 'результат вне диапазона метода'),
  ('plan.task', 1, 390, 'determinize_kinds', 'engineering|design', 'виды плана, где метод из ответа модели превращается в проверяемый расчёт (f11-1-2)'),
  ('plan.task', 1, 400, 'determinize_bad', 'Формулу из предложения модели ({formula}) я отклонила: её размерность не сходится с искомой величиной.', 'формула модели не прошла проверку единиц'),
  ('plan.task', 1, 290, 'ask', 'Чтобы решить точнее, ответь: {questions}', 'вопросы задания человеку');
