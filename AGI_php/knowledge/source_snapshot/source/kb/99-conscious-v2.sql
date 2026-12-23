-- Сознание 2.0 (Rita/docs/82-CONSCIOUS-V2.md, D-424m): глобальное рабочее пространство сеанса, подцели разрешения
-- тупиков, калибровка надёжности, журнал самостоятельных проектных решений и правила полномочий.
-- Таблицы локальные и служебные: в SQL-ветку выученного не входят, картина мира ими не меняется.
-- Совместимость MySQL/SQLite: только CREATE TABLE IF NOT EXISTS, REPLACE INTO и составные первичные ключи.

CREATE TABLE IF NOT EXISTS rita_gw_item (
  session_id    VARCHAR(40)  NOT NULL,
  item_id       VARCHAR(80)  NOT NULL,
  kind          VARCHAR(24)  NOT NULL,
  salience      DOUBLE       NOT NULL DEFAULT 0,
  human_prio    DOUBLE       NOT NULL DEFAULT 0,
  stale_cycles  INTEGER      NOT NULL DEFAULT 0,
  state         VARCHAR(16)  NOT NULL DEFAULT 'open',
  payload       TEXT         NOT NULL,
  proof         TEXT         NOT NULL,
  created_cycle INTEGER      NOT NULL DEFAULT 0,
  updated_cycle INTEGER      NOT NULL DEFAULT 0,
  PRIMARY KEY (session_id, item_id)
);

-- Журнал широковещания круга: победившая коалиция, ответы специалистов (оператор и цена в тактах) и что услышано.
CREATE TABLE IF NOT EXISTS rita_gw_broadcast (
  session_id  VARCHAR(40) NOT NULL,
  cycle_no    INTEGER     NOT NULL,
  item_id     VARCHAR(80) NOT NULL,
  kind        VARCHAR(24) NOT NULL,
  salience    DOUBLE      NOT NULL DEFAULT 0,
  module      VARCHAR(40) NOT NULL DEFAULT '',
  operator    VARCHAR(60) NOT NULL DEFAULT '',
  cost_ticks  INTEGER     NOT NULL DEFAULT 0,
  bids        TEXT        NOT NULL,
  heard       TEXT        NOT NULL,
  payload     TEXT        NOT NULL,
  created_at  INTEGER     NOT NULL,
  PRIMARY KEY (session_id, cycle_no)
);

CREATE TABLE IF NOT EXISTS rita_subgoal (
  id           VARCHAR(40) NOT NULL PRIMARY KEY,
  session_id   VARCHAR(40) NOT NULL,
  impasse_kind VARCHAR(24) NOT NULL,
  subject_ref  VARCHAR(160) NOT NULL,
  strategy     VARCHAR(24) NOT NULL,
  state        VARCHAR(16) NOT NULL DEFAULT 'open',
  attempts     INTEGER     NOT NULL DEFAULT 0,
  outcome      TEXT        NOT NULL,
  created_at   INTEGER     NOT NULL,
  updated_at   INTEGER     NOT NULL
);

-- Закрепление (Soar chunking, раздел 4 документа 24): успешное разрешение тупика сжимается в рецепт
-- «условие тупика → оператор разрешения → проверочный итог». Таблица машинная: временная память П-246, в SQL-ветку
-- выученного не входит. Рецепт подтверждён после нескольких совпавших разрешений — подцель закрывается в один шаг.
CREATE TABLE IF NOT EXISTS rita_learned_recipe (
  signature     VARCHAR(40)  NOT NULL PRIMARY KEY,
  session_id    VARCHAR(40)  NOT NULL,
  impasse_kind  VARCHAR(24)  NOT NULL,
  subject_ref   VARCHAR(160) NOT NULL,
  strategy      VARCHAR(24)  NOT NULL,
  operator      VARCHAR(80)  NOT NULL DEFAULT '',
  chain         TEXT         NOT NULL,
  proof         TEXT         NOT NULL,
  confirmations INTEGER      NOT NULL DEFAULT 1,
  state         VARCHAR(16)  NOT NULL DEFAULT 'candidate',
  created_at    INTEGER      NOT NULL,
  updated_at    INTEGER      NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_decision_log (
  session_id     VARCHAR(40)  NOT NULL,
  seq            INTEGER      NOT NULL,
  project_id     VARCHAR(60)  NOT NULL DEFAULT '',
  level          VARCHAR(2)   NOT NULL,
  action         VARCHAR(16)  NOT NULL,
  decision_point VARCHAR(160) NOT NULL,
  chosen         TEXT         NOT NULL,
  rejected       TEXT         NOT NULL,
  grounds        TEXT         NOT NULL,
  assumptions    TEXT         NOT NULL,
  invalidation   TEXT         NOT NULL,
  risk           DOUBLE       NOT NULL DEFAULT 0,
  created_at     INTEGER      NOT NULL,
  superseded_by  INTEGER      NOT NULL DEFAULT 0,
  PRIMARY KEY (session_id, seq)
);

CREATE TABLE IF NOT EXISTS rita_self_calibration (
  key_name       VARCHAR(60) NOT NULL PRIMARY KEY,
  first_pass     INTEGER     NOT NULL DEFAULT 0,
  progress       INTEGER     NOT NULL DEFAULT 0,
  repaired       INTEGER     NOT NULL DEFAULT 0,
  blocked        INTEGER     NOT NULL DEFAULT 0,
  human_fixed    INTEGER     NOT NULL DEFAULT 0,
  lab_confirmed  INTEGER     NOT NULL DEFAULT 0,
  updated_at     INTEGER     NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_authority_rule (
  id               VARCHAR(40) NOT NULL PRIMARY KEY,
  n                INTEGER     NOT NULL,
  safety           INTEGER     NOT NULL DEFAULT 0,
  touches_external INTEGER     NOT NULL DEFAULT 0,
  reversibility    VARCHAR(8)  NOT NULL DEFAULT 'high',
  norm             VARCHAR(12) NOT NULL DEFAULT 'strict_law',
  level            VARCHAR(2)  NOT NULL,
  note_ru          TEXT,
  source           VARCHAR(40) NOT NULL
);

-- Речь о состоянии сознания: слова — данные, не строки PHP.
CREATE TABLE IF NOT EXISTS rita_mind_say (
  key_name VARCHAR(40) NOT NULL,
  n        INTEGER NOT NULL DEFAULT 1,
  say      TEXT NOT NULL,
  note_ru  TEXT,
  PRIMARY KEY (key_name, n)
);

DELETE FROM rita_order WHERE version = 1 AND tbl IN ('conscious.attention', 'subgoal.strategy', 'conscious.recipe', 'conscious.calibration', 'conscious.evi', 'authority.pick');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('guard', 1, 135, 'conscious2', 'on', 'сознание 2.0: рабочее пространство, подцели тупиков, калибровка, полномочия (D-424m)'),
  ('conscious.attention', 1, 10, 'human',       '3.0', 'вес прямого запроса человека: он всегда в фокусе'),
  ('conscious.attention', 1, 20, 'urg',         '2.5', 'вес того, что блокирует цель'),
  ('conscious.attention', 1, 30, 'voi',         '1.5', 'вес ожидаемой пользы шага'),
  ('conscious.attention', 1, 40, 'nov',         '1.2', 'вес новизны и неожиданности'),
  ('conscious.attention', 1, 50, 'decay',       '0.8', 'затухание забытой коалиции за круг'),
  ('conscious.attention', 1, 60, 'stale_settle','8',   'кругов без движения до полного затухания'),
  ('conscious.attention', 1, 70, 'scene_size',  '7',   'коалиций в активной сцене'),
  ('conscious.attention', 1, 75, 'human_dominance', '1.0', 'прямой запрос человека выше любого фонового сигнала'),
  ('conscious.attention', 1, 80, 'keep_items',  '200', 'предел хранимых коалиций сеанса'),
  ('conscious.attention', 1, 85, 'stall_ticks', '3',   'кругов без движения до рефрактерного затухания'),
  ('conscious.attention', 1, 90, 'refractory',  '0.5', 'множитель веса застрявшей коалиции на рефрактерный период'),
  ('subgoal.strategy', 1, 10, 'execution_failure', 'repair_then_retry', 'тупик исполнения: разобрать отказ и повторить'),
  ('subgoal.strategy', 1, 20, 'no_operator',       'analogy_or_seek',   'нет правила: аналогия из другой ветви или поиск'),
  ('subgoal.strategy', 1, 30, 'operator_tie',      'lab_compare',       'варианты близки: сравнить опытом'),
  ('subgoal.strategy', 1, 40, 'operator_conflict', 'repair_topology',   'правила спорят: сменить топологию'),
  ('subgoal.strategy', 1, 50, 'insufficient_evidence', 'gather_evidence','мало оснований: собрать доказательства'),
  ('conscious.recipe', 1, 10, 'confirm', '3',   'совпавших разрешений тупика до подтверждённого рецепта'),
  ('conscious.recipe', 1, 20, 'keep',    '200', 'предел хранимых рецептов временной памяти'),
  ('conscious.recipe', 1, 30, 'reuse',   'on',  'применять подтверждённый рецепт: тупик закрывается в один шаг'),
  ('conscious.calibration', 1, 10, 'w_first',     '1.0',  'вес решения с первого раза'),
  ('conscious.calibration', 1, 20, 'w_progress',  '0.35', 'вес продвижения шага'),
  ('conscious.calibration', 1, 30, 'w_repaired',  '0.8',  'вес решённого после ремонта'),
  ('conscious.calibration', 1, 40, 'w_lab',       '1.0',  'вес подтверждённого опытом'),
  ('conscious.calibration', 1, 50, 'w_human',     '0.2',  'штраф за исправление человеком'),
  ('conscious.calibration', 1, 60, 'prior',       '0.75', 'стартовая надёжность без опыта'),
  ('conscious.calibration', 1, 70, 'prior_weight','3',    'вес стартовой надёжности'),
  ('conscious.evi', 1, 10, 'auto_risk', '0.35', 'порог риска: решать самой'),
  ('conscious.evi', 1, 20, 'ask_risk',  '1.0',  'порог риска: спросить человека'),
  ('conscious.evi', 1, 30, 'lab_cost',  '0.5',  'цена проверочного опыта'),
  ('authority.pick', 1, 10, 'safety_first', 'safety,external,reversibility,norm', 'порядок разбора признаков решения');

-- Аукцион внимания: кто из специалистов готов двигать победившую коалицию и во сколько тактов это обойдётся.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'conscious.broadcast';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('conscious.broadcast', 1, 10, 'subscribers',   'eng.synth|eng.repair|solver.frame|learn|know', 'порты, которым широковещается фокус круга'),
  ('conscious.broadcast', 1, 20, 'max_cost',      '8',   'предел цены оператора специалиста в тактах'),
  ('conscious.broadcast', 1, 30, 'keep_broadcasts','100','предел хранимых журналов широковещания сеанса'),
  ('conscious.broadcast', 1, 40, 'no_operator',   'idle','код, когда ни один специалист не дал оператора');

DELETE FROM rita_authority_rule;
REPLACE INTO rita_authority_rule (id, n, safety, touches_external, reversibility, norm, level, note_ru, source) VALUES
  ('auth_safety',   10, 1, 0, 'any',    'any',        'A0', 'безопасность, прочность и обязательные нормы: выпуск не решается автоматически', 'D-424m'),
  ('auth_external', 20, 0, 1, 'any',    'any',        'A1', 'затрагивает заданные человеком границы и интерфейсы: предложить и спросить', 'D-424m'),
  ('auth_topology', 30, 0, 0, 'low',    'any',        'A2', 'меняет принципиальную схему: решается проверочным опытом', 'D-424m'),
  ('auth_tradeoff', 40, 0, 0, 'medium', 'tradeoff',  'A3', 'выбор между допустимыми вариантами по критериям: решается с протоколом', 'D-424m'),
  ('auth_law',      50, 0, 0, 'any',    'strict_law', 'A4', 'однозначно следует из расчёта и ряда: решается сама', 'D-424m'),
  ('auth_default',  99, 0, 0, 'high',   'any',        'A3', 'обычный конструктивный выбор: решается с протоколом', 'D-424m');

DELETE FROM rita_mind_say WHERE key_name IN ('conscious.focus', 'conscious.subgoal', 'conscious.reliability', 'conscious.empty');
REPLACE INTO rita_mind_say (key_name, n, say, note_ru) VALUES
  ('conscious.focus',       1, 'Сейчас в фокусе: {kind} «{subject}», вес {weight}.', 'активная сцена сознания'),
  ('conscious.subgoal',     1, 'Тупик «{kind}» на «{subject}»: следующий шаг — {strategy}.', 'подцель разрешения тупика'),
  ('conscious.reliability', 1, 'Надёжность в области «{key}»: {pct} процентов по {n} случаям.', 'калибровка по опыту'),
  ('conscious.empty',       1, 'Активная сцена пуста: срочной работы в сознании нет.', 'рабочее пространство без коалиций');

-- Надсмысл проекта (D-425m): застревание, зацикливание ремонта, застой допущений и завал подцелей.
CREATE TABLE IF NOT EXISTS rita_project_watch (
  session_id VARCHAR(40)  NOT NULL,
  id         VARCHAR(60)  NOT NULL,
  kind       VARCHAR(24)  NOT NULL,
  subject    VARCHAR(160) NOT NULL DEFAULT '',
  severity   VARCHAR(8)   NOT NULL DEFAULT 'medium',
  payload    TEXT         NOT NULL,
  state      VARCHAR(16)  NOT NULL DEFAULT 'open',
  created_cycle INTEGER   NOT NULL DEFAULT 0,
  updated_cycle INTEGER   NOT NULL DEFAULT 0,
  PRIMARY KEY (session_id, id)
);

DELETE FROM rita_order WHERE version = 1 AND tbl = 'meta.project';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('meta.project', 1, 10, 'window',            '6', 'сколько последних кругов смотреть'),
  ('meta.project', 1, 20, 'stagnation_min',    '4', 'минимум кругов без продвижения'),
  ('meta.project', 1, 30, 'loop_attempts',     '3', 'суммарных попыток подцели до сигнала о зацикливании'),
  ('meta.project', 1, 40, 'stale_assumption',  '8', 'кругов простоя допущения до сигнала'),
  ('meta.project', 1, 50, 'backlog_subgoals',  '3', 'открытых подцелей до сигнала о завале'),
  ('meta.project', 1, 60, 'keep_findings',     '100', 'предел хранимых находок сеанса'),
  ('meta.project', 1, 70, 'osc_window',        '8', 'сколько последних решений одного вопроса смотреть на болтанку'),
  ('meta.project', 1, 80, 'osc_period',        '4', 'наибольшая длина цикла болтанки ремонта'),
  ('meta.project', 1, 90, 'chain_depth',       '3', 'предел звеньев цепочки допущений без опоры на требование человека'),
  ('meta.project', 1, 100, 'chain_window',      '24', 'сколько последних решений смотреть на глубину допущений'),
  ('meta.project', 1, 110, 'human_ground',      'rita-spec|spec:|hard:|human:|rita_spec', 'префиксы адресов твёрдого требования человека');

-- Планы факторных опытов цифровой лаборатории (D-428m): гипотеза, точки, итог. Локальная память машины.
CREATE TABLE IF NOT EXISTS rita_lab_plan (
  plan_id       VARCHAR(60) NOT NULL PRIMARY KEY,
  session_id    VARCHAR(40) NOT NULL,
  bench_kind    VARCHAR(24) NOT NULL,
  hypothesis    TEXT        NOT NULL,
  factors       TEXT        NOT NULL,
  runs          TEXT        NOT NULL,
  verdict       VARCHAR(16) NOT NULL DEFAULT 'pending',
  surrogate_law TEXT        NOT NULL DEFAULT '',
  created_at    INTEGER     NOT NULL
);

-- Режимы пульса сердца (25-CONSCIOUSNESS-V2, раздел 2; D-426m): частота удара выбирается по загрузке сеанса и
-- присутствию человека. Состояние локальное и служебное: в SQL-ветку выученного не входит.
CREATE TABLE IF NOT EXISTS rita_pulse_state (
  session_id  VARCHAR(40) NOT NULL PRIMARY KEY,
  mode        VARCHAR(16) NOT NULL DEFAULT 'REST',
  gap         INTEGER     NOT NULL DEFAULT 0,
  rest_level  INTEGER     NOT NULL DEFAULT 0,
  human_at    INTEGER     NOT NULL DEFAULT 0,
  updated_at  INTEGER     NOT NULL
);

DELETE FROM rita_order WHERE version = 1 AND tbl = 'conscious.pulse';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('conscious.pulse', 1, 10, 'immediate_gap',   '0',   'пауза между ударами активной работы человека'),
  ('conscious.pulse', 1, 20, 'lab_gap',         '1',   'пауза между ударами численного опыта'),
  ('conscious.pulse', 1, 30, 'consolidate_min', '15',  'наименьшая пауза внутреннего роста'),
  ('conscious.pulse', 1, 40, 'consolidate_max', '60',  'наибольшая пауза внутреннего роста'),
  ('conscious.pulse', 1, 50, 'rest_min',        '30',  'первая пауза покоя'),
  ('conscious.pulse', 1, 60, 'rest_max',        '300', 'предел паузы покоя'),
  ('conscious.pulse', 1, 70, 'rest_growth',     '2',   'во сколько раз растёт пауза, пока нет событий'),
  ('conscious.pulse', 1, 80, 'human_idle',      '120', 'секунд тишины человека до внутреннего роста'),
  ('conscious.pulse', 1, 90, 'capacity_gap',    '300', 'пауза, когда сеанс исчерпал место'),
  ('conscious.pulse', 1, 100, 'keep_level',     '4',   'предел ступеней замедления пульса');

-- Самомодель в разговоре (D-429m): вопросы «в чём ты сильна / где слаба» отвечаются из калибровки опыта.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'rsense.selfq' AND key_name = 'self.weak';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('rsense.selfq', 1, 65, 'self.weak', 'слабый место|слабый сторона|ты слабый|твой ограничение|твой предел|ты ошибаться', 'В чём твоё слабое место?'),
  ('rsense.selfq', 1, 75, 'self.strong', 'сильный сторона|ты сильный|твой сила|что ты уметь лучше', 'В чём ты сильна?');
DELETE FROM rita_order WHERE version = 1 AND tbl = 'self.task';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('self.task', 1, 10, 'solve',    'решение уравнений',        'как называется класс задачи в ответе о себе'),
  ('self.task', 1, 20, 'table',    'таблицы и графики',        ''),
  ('self.task', 1, 30, 'optimize', 'поиск лучшего значения',   ''),
  ('self.task', 1, 40, 'research', 'задачи о величинах',       ''),
  ('self.task', 1, 50, 'think',    'рассуждение словами',      ''),
  ('self.task', 1, 60, 'goal',     'задачи целиком',           '');
DELETE FROM rita_mind_say WHERE key_name IN ('self.weak', 'self.weak.none', 'self.strong', 'self.strong.none');
REPLACE INTO rita_mind_say (key_name, n, say, note_ru) VALUES
  ('self.weak',       1, 'Слабее всего у меня «{weak}»: надёжность {weak_pct} из 100 (случаев: {weak_n}). Сильнее всего — «{strong}», {strong_pct} из 100. Так вышло по опыту, а не по моей оценке: считаю по своим исходам, где решала с первого раза, а где уходила в отказ или меня исправлял человек.', 'самомодель из калибровки'),
  ('self.weak.none',  1, 'Опыта для честной оценки пока мало: я ещё не набрала случаев, по которым можно назвать слабое место. Считаю каждый свой исход — спроси позже.', 'опыта нет'),
  ('self.strong',     1, 'Сильнее всего у меня «{strong}»: надёжность {strong_pct} из 100 (случаев: {strong_n}). Слабее всего — «{weak}», {weak_pct} из 100. Это счёт по моим исходам, не самооценка.', 'самомодель из калибровки'),
  ('self.strong.none', 1, 'Пока не набрала опыта, чтобы назвать сильную сторону честно. Считаю каждый исход — спроси позже.', 'опыта нет');
