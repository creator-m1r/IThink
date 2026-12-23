-- План мысли (Rita/ai-engineer/37-RESEARCH-SEARCH-AND-THINKING-PLAN.md, раздел 1; задача f10-1-1).
-- Виды шагов плана и шаблоны планов по виду задачи — данные, а не код: PHP только читает строки и проверяет порядок.
--   rita_plan_step_kind — вид шага: исполнитель (port), параллельность, цена, терминальность, название и смысл.
--   rita_plan_template  — шаблон плана: вид задачи × номер шага: вид, что сделать, порт, зависимости needs, условие if.
--   rita_order          — нормы плана: причины перепланирования plan.replan и бюджет plan.budget.
CREATE TABLE IF NOT EXISTS rita_plan_step_kind (
  kind        VARCHAR(24) NOT NULL PRIMARY KEY,
  ord         INTEGER     NOT NULL,
  port        VARCHAR(40) NOT NULL DEFAULT '',
  title_ru    VARCHAR(80) NOT NULL,
  about_ru    TEXT        NOT NULL,
  parallel_ok INTEGER     NOT NULL DEFAULT 1,
  cost        INTEGER     NOT NULL DEFAULT 1,
  terminal    INTEGER     NOT NULL DEFAULT 0,
  source      VARCHAR(80) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_plan_template (
  task_kind VARCHAR(30)  NOT NULL,
  step_no   INTEGER      NOT NULL,
  step_key  VARCHAR(20)  NOT NULL,
  kind      VARCHAR(24)  NOT NULL,
  what_ru   VARCHAR(200) NOT NULL,
  uses      VARCHAR(40)  NOT NULL DEFAULT '',
  needs_csv VARCHAR(120) NOT NULL DEFAULT '',
  if_gap    VARCHAR(60)  NOT NULL DEFAULT '',
  optional  INTEGER      NOT NULL DEFAULT 0,
  source    VARCHAR(80)  NOT NULL,
  PRIMARY KEY (task_kind, step_no)
);

DELETE FROM rita_plan_step_kind;
REPLACE INTO rita_plan_step_kind (kind, ord, port, title_ru, about_ru, parallel_ok, cost, terminal, source) VALUES
  ('recall',     1, 'know',            'Вспомнить',      'проверить, что уже известно в постоянной памяти и картине мира', 1, 1, 0, 'think-plan'),
  ('derive',     2, 'solver.*',        'Вывести',        'вывести расчётную схему или недостающие величины из условия',   1, 2, 0, 'think-plan'),
  ('compute',    3, 'solver.*',        'Рассчитать',     'посчитать величины проверенным решателем с единицами',          1, 3, 0, 'think-plan'),
  ('search',     4, 'research.search', 'Найти',          'найти свежие сведения в открытых источниках',                    1, 3, 0, 'think-plan'),
  ('read',       5, 'research.read',   'Прочитать',      'прочитать источник и извлечь утверждения с цитатой',             1, 3, 0, 'think-plan'),
  ('ask_model',  6, 'model_proposal',  'Спросить модель','получить предложение другой модели как гипотезу для проверки',   1, 2, 0, 'think-plan'),
  ('verify',     7, 'research.verify', 'Сверить',        'сверить найденное и посчитанное с картиной мира, расчётом и нормами', 1, 2, 0, 'think-plan'),
  ('compare',    8, 'research.compare','Сравнить',       'сравнить независимые источники и варианты по общим осям',        1, 2, 0, 'think-plan'),
  ('synthesize', 9, 'research.synthesize', 'Свести',     'свести лучшее согласованное знание и выбрать главное',           1, 2, 0, 'think-plan'),
  ('ask_human', 10, 'ask_human',       'Спросить человека', 'спросить человека, если без него выбор не сделать честно',    0, 1, 0, 'think-plan'),
  ('answer',    11, 'answer',          'Ответить',       'собрать ответ rita-answer/1 из полученного и указать происхождение', 0, 0, 1, 'think-plan');

DELETE FROM rita_plan_template;
REPLACE INTO rita_plan_template (task_kind, step_no, step_key, kind, what_ru, uses, needs_csv, if_gap, optional, source) VALUES
  ('question',    1, 's1', 'recall',     'что я знаю о вопросе',                                  'know',              '',      '',           0, 'think-plan'),
  ('question',    2, 's2', 'answer',     'ответить из знания',                                    'answer',            's1',    '',           0, 'think-plan'),
  ('engineering', 1, 's1', 'recall',     'что я знаю о задаче, материалах и нормах',              'know',              '',      '',           0, 'think-plan'),
  ('engineering', 2, 's2', 'derive',     'вывести расчётную схему и ограничения',                 'solver.*',          's1',    '',           0, 'think-plan'),
  ('engineering', 3, 's3', 'compute',    'посчитать величины по схеме',                           'solver.*',          's2',    '',           0, 'think-plan'),
  ('engineering', 4, 's4', 'verify',     'сверить расчёт с нормами, допусками и запасом',         'research.verify',   's3',    '',           0, 'think-plan'),
  ('engineering', 5, 's5', 'answer',     'ответить с расчётом и происхождением',                  'answer',            's4',    '',           0, 'think-plan'),
  ('comparison',  1, 's1', 'recall',     'что я знаю о сравниваемых предметах',                   'know',              '',      '',           0, 'think-plan'),
  ('comparison',  2, 's2', 'compare',    'сравнить по общим осям',                                'research.compare',  's1',    '',           0, 'think-plan'),
  ('comparison',  3, 's3', 'verify',     'сверить сравнение с расчётом и нормами',                'research.verify',   's2',    '',           0, 'think-plan'),
  ('comparison',  4, 's4', 'answer',     'ответить сравнением с оговорками',                      'answer',            's3',    '',           0, 'think-plan'),
  ('design',      1, 's1', 'recall',     'что я знаю об изделии, прототипах и нормах',            'know',              '',      '',           0, 'think-plan'),
  ('design',      2, 's2', 'derive',     'вывести требования и ограничения изделия',              'solver.*',          's1',    '',           0, 'think-plan'),
  ('design',      3, 's3', 'synthesize', 'собрать варианты решения из принципов и прототипов',    'research.synthesize','s2',   '',           0, 'think-plan'),
  ('design',      4, 's4', 'verify',     'сверить варианты с нормами и расчётом',                 'research.verify',   's3',    '',           0, 'think-plan'),
  ('design',      5, 's5', 'answer',     'ответить выбранным вариантом с причинами',              'answer',            's4',    '',           0, 'think-plan'),
  ('research',    1, 's1', 'recall',     'что я знаю о предмете',                                 'know',              '',      '',           0, 'think-plan'),
  ('research',    2, 's2', 'derive',     'вывести недостающие величины и проверки',               'solver.*',          's1',    '',           0, 'think-plan'),
  ('research',    3, 's3', 'search',     'найти свежие источники по пробелу знания',              'research.search',   '',      's1.gap',     0, 'think-plan'),
  ('research',    4, 's4', 'read',       'прочитать найденное и извлечь утверждения',             'research.read',     's3',    's3.found',   0, 'think-plan'),
  ('research',    5, 's5', 'ask_model',  'спросить другую модель о вариантах',                    'model_proposal',    '',      '',           1, 'think-plan'),
  ('research',    6, 's6', 'verify',     'сверить найденное с картиной мира и расчётом',          'research.verify',   's2,s3', '',           0, 'think-plan'),
  ('research',    7, 's7', 'compare',    'сравнить независимые источники и меру согласия',        'research.compare',  's4,s6', '',           0, 'think-plan'),
  ('research',    8, 's8', 'synthesize', 'свести лучшее согласованное знание',                    'research.synthesize','s7',   '',           0, 'think-plan'),
  ('research',    9, 's9', 'answer',     'ответить с происхождением и уверенностью',              'answer',            's8',    '',           0, 'think-plan');

--   rita_order tbl='plan.depth'   — глубина плана по сложности задачи и цене ошибки, порог необязательных шагов,
--                                   виды задач «простой вопрос — один шаг» (задача f10-1-2).
--   rita_plan_gap                 — шаги расширения плана по пробелу разбора (задача f10-1-2).
CREATE TABLE IF NOT EXISTS rita_plan_gap (
  gap_kind VARCHAR(24)  NOT NULL,
  step_no  INTEGER      NOT NULL,
  kind     VARCHAR(24)  NOT NULL,
  what_ru  VARCHAR(200) NOT NULL,
  uses     VARCHAR(40)  NOT NULL DEFAULT '',
  source   VARCHAR(80)  NOT NULL,
  PRIMARY KEY (gap_kind, step_no)
);

DELETE FROM rita_plan_gap;
REPLACE INTO rita_plan_gap (gap_kind, step_no, kind, what_ru, uses, source) VALUES
  ('gap',      1, 'search',  'найти сведения по пробелу разбора',            'research.search',  'think-plan'),
  ('gap',      2, 'read',    'прочитать найденное и извлечь утверждения',    'research.read',    'think-plan'),
  ('gap',      3, 'verify',  'сверить найденное с расчётом и нормами',       'research.verify',  'think-plan'),
  ('found',    1, 'verify',  'сверить найденное с картиной мира и расчётом', 'research.verify',  'think-plan'),
  ('conflict', 1, 'compare', 'сравнить спорные версии по общим осям',        'research.compare', 'think-plan'),
  ('conflict', 2, 'verify',  'сверить спорное с расчётом и нормами',         'research.verify',  'think-plan'),
  ('fail',     1, 'ask_model', 'получить предложение модели вместо неудавшегося шага', 'model_proposal', 'think-plan'),
  ('fail',     2, 'verify',  'сверить предложение модели с расчётом и нормами', 'research.verify', 'think-plan');

DELETE FROM rita_order WHERE version = 1 AND tbl IN ('plan.replan', 'plan.budget', 'plan.depth', 'plan.run', 'plan.trace');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('plan.replan', 1, 1, 'gap',      'gap',      'перепланировать: шаг нашёл пробел знания'),
  ('plan.replan', 1, 2, 'conflict', 'conflict', 'перепланировать: источники или расчёт спорят'),
  ('plan.replan', 1, 3, 'fail',     'fail',     'перепланировать: шаг не выполнен'),
  ('plan.run',    1, 1, 'max_replans', '4',  'предел перепланирований за один прогон плана'),
  ('plan.run',    1, 2, 'max_waves',   '16', 'предел волн исполнения (защита от бесконечного цикла)'),
  ('plan.budget', 1, 1, 'seconds',  '120',      'бюджет плана: секунды'),
  ('plan.budget', 1, 2, 'requests', '20',       'бюджет плана: внешние запросы'),
  ('plan.budget', 1, 3, 'steps',    '12',       'бюджет плана: шаги'),
  ('plan.depth',  1, 1, 'low.low',       '1',        'глубина: простая задача, дешёвая ошибка'),
  ('plan.depth',  1, 2, 'low.medium',    '2',        'глубина: простая задача, средняя цена ошибки'),
  ('plan.depth',  1, 3, 'low.high',      '3',        'глубина: простая задача, дорогая ошибка'),
  ('plan.depth',  1, 4, 'medium.low',    '2',        'глубина: средняя задача, дешёвая ошибка'),
  ('plan.depth',  1, 5, 'medium.medium', '3',        'глубина: средняя задача, средняя цена ошибки'),
  ('plan.depth',  1, 6, 'medium.high',   '4',        'глубина: средняя задача, дорогая ошибка'),
  ('plan.depth',  1, 7, 'high.low',      '3',        'глубина: сложная задача, дешёвая ошибка'),
  ('plan.depth',  1, 8, 'high.medium',   '4',        'глубина: сложная задача, средняя цена ошибки'),
  ('plan.depth',  1, 9, 'high.high',     '5',        'глубина: сложная задача, дорогая ошибка'),
  ('plan.depth',  1, 10, 'default',      '3',        'глубина, если сложность и цена ошибки неизвестны'),
  ('plan.depth',  1, 11, 'optional_min', '4',        'с какой глубины берём необязательные шаги плана'),
  ('plan.depth',  1, 12, 'simple_kinds', 'question', 'виды задач, которые при малой глубине свёртываются в один шаг'),
  -- Живой след хода мысли и свёрнутый блок answer.thought (задача f10-1-4): слова следа. Подстановки {goal}, {step},
  -- {what}, {n} делает порядок сборки в RitaThinkPlanTrace; сами слова — здесь.
  ('plan.trace',  1, 1, 'lead',            'думаю по шагам: {goal}', 'вступление живого следа хода мысли'),
  ('plan.trace',  1, 2, 'sep',             ' → ',                     'разделитель шагов следа'),
  ('plan.trace',  1, 3, 'max_show',        '9',                       'сколько шагов следа показывать человеку'),
  ('plan.trace',  1, 4, 'collapsed_title', 'ход мысли',               'заголовок свёрнутого блока thought'),
  ('plan.trace',  1, 5, 'goal_default',    'решить задачу',           'запасная цель, если в плане её нет'),
  ('plan.trace',  1, 6, 'event_start',     'step.start',              'вид события потока: шаг начат'),
  ('plan.trace',  1, 7, 'event_done',      'step.done',               'вид события потока: шаг закончен');

--   rita_plan_say — слова живого следа: вид шага × исход → фраза для человека (задача f10-1-4). kind='*' — общий
--                   исход для любого вида шага; конкретный вид сильнее общего. Подстановки {step}, {what} делает PHP.
CREATE TABLE IF NOT EXISTS rita_plan_say (
  kind     VARCHAR(24) NOT NULL,
  outcome  VARCHAR(16) NOT NULL,
  n        INTEGER     NOT NULL,
  say      TEXT        NOT NULL,
  note_ru  TEXT,
  PRIMARY KEY (kind, outcome, n)
);

DELETE FROM rita_plan_say;
REPLACE INTO rita_plan_say (kind, outcome, n, say, note_ru) VALUES
  ('*', 'start',    1, '{step}: {what}',                         'живой след: шаг начат'),
  ('*', 'done',     1, '{step} — сделано',                       'живой след: шаг выполнен'),
  ('*', 'gap',      1, '{step}: нашла пробел — данных нет',      'живой след: шаг нашёл пробел знания'),
  ('*', 'found',    1, '{step}: нашла подходящее',               'живой след: шаг нашёл сведения'),
  ('*', 'conflict', 1, '{step}: источники расходятся, нужна сверка', 'живой след: шаг нашёл спор'),
  ('*', 'fail',     1, '{step}: не получилось, ищу другой путь', 'живой след: шаг не выполнен'),
  ('*', 'skipped',  1, '{step}: пропустила — не понадобилась',   'живой след: шаг пропущен по условию'),
  ('*', 'budget',   1, '{step}: пропустила — кончился бюджет',   'живой след: шаг пропущен по бюджету'),
  ('*', 'cond',     1, '{step}: не понадобилась',                'живой след: шаг пропущен по условию'),
  ('*', 'blocked',  1, '{step}: ждёт других шагов',              'живой след: шаг ждёт зависимостей'),
  ('*', 'replan',   1, 'нашла новый шаг: {what}',                'живой след: план расширен по исходу шага'),
  ('recall',     'start', 2, 'проверяю свои знания: {what}',            'живой след recall'),
  ('derive',     'start', 2, 'вывожу расчётную схему: {what}',          'живой след derive'),
  ('compute',    'start', 2, 'считаю: {what}',                          'живой след compute'),
  ('search',     'start', 2, 'ищу в источниках: {what}',                'живой след search'),
  ('read',       'start', 2, 'читаю источник: {what}',                  'живой след read'),
  ('ask_model',  'start', 2, 'спрашиваю другую модель: {what}',         'живой след ask_model'),
  ('verify',     'start', 2, 'сверяю с картиной мира, расчётом и нормами: {what}', 'живой след verify'),
  ('compare',    'start', 2, 'сравниваю независимые источники: {what}','живой след compare'),
  ('synthesize', 'start', 2, 'свожу лучшее согласованное знание: {what}', 'живой след synthesize'),
  ('ask_human',  'start', 2, 'спрашиваю человека: {what}',              'живой след ask_human'),
  ('answer',     'start', 2, 'собираю ответ: {what}',                   'живой след answer');
