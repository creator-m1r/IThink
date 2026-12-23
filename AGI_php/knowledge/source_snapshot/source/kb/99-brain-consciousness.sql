-- Слой сознания: локальное состояние активных сеансов, круги и кандидаты (35-CONSCIOUSNESS).
-- Личные и служебные таблицы не входят в SQL-ветку выученного и закрыты для машины и редактора.
CREATE TABLE IF NOT EXISTS rita_conscious_session (
  id VARCHAR(40) PRIMARY KEY,
  owner_id VARCHAR(160) NOT NULL,
  state VARCHAR(16) NOT NULL,
  cycle_no INTEGER NOT NULL DEFAULT 0,
  episode_turn INTEGER NOT NULL DEFAULT 0,
  concept_cursor VARCHAR(60) NOT NULL DEFAULT '',
  next_tick INTEGER NOT NULL DEFAULT 0,
  updated_at INTEGER NOT NULL,
  last_result TEXT
);
CREATE TABLE IF NOT EXISTS rita_conscious_cycle (
  session_id VARCHAR(40) NOT NULL,
  cycle_no INTEGER NOT NULL,
  kind VARCHAR(32) NOT NULL,
  outcome VARCHAR(32) NOT NULL,
  branch_addr VARCHAR(100) NOT NULL,
  evidence TEXT NOT NULL,
  created_at INTEGER NOT NULL,
  PRIMARY KEY (session_id, cycle_no)
);
CREATE TABLE IF NOT EXISTS rita_conscious_candidate (
  session_id VARCHAR(40) NOT NULL,
  kind VARCHAR(24) NOT NULL,
  target VARCHAR(160) NOT NULL,
  state VARCHAR(16) NOT NULL,
  evidence TEXT NOT NULL,
  created_cycle INTEGER NOT NULL,
  next_review INTEGER NOT NULL DEFAULT 0,
  PRIMARY KEY (session_id, kind, target)
);
-- Цели человека из нескольких шагов: план, курсор незавершённого шага и проверенные результаты (раздел 17).
CREATE TABLE IF NOT EXISTS rita_conscious_goal (
  session_id VARCHAR(40) NOT NULL,
  goal_no INTEGER NOT NULL,
  goal_text TEXT NOT NULL,
  state VARCHAR(16) NOT NULL,
  plan TEXT NOT NULL,
  step_no INTEGER NOT NULL DEFAULT 0,
  work_state TEXT,
  results TEXT NOT NULL,
  answer TEXT,
  evals INTEGER NOT NULL DEFAULT 0,
  think_session VARCHAR(40),
  created_at INTEGER NOT NULL,
  updated_at INTEGER NOT NULL,
  PRIMARY KEY (session_id, goal_no)
);
-- Рецепты исследования (36-RESEARCH): проверенный путь по законам для вида задачи — подписи данных, изменений и
-- искомого. Трижды проверен без расхождений — confirmed: путь берётся из опыта без поиска. Локальная память машины.
CREATE TABLE IF NOT EXISTS rita_conscious_recipe (
  signature  VARCHAR(32) PRIMARY KEY,
  chain      TEXT NOT NULL,
  target     VARCHAR(80) NOT NULL,
  verified   INTEGER NOT NULL DEFAULT 0,
  state      VARCHAR(16) NOT NULL,
  created_at INTEGER NOT NULL,
  updated_at INTEGER NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_conscious_worker (
  id VARCHAR(80) PRIMARY KEY,
  heartbeat INTEGER NOT NULL
);

-- Выбор действия удара сердца (RitaCore::decide); строки принадлежат этому файлу.
DELETE FROM rita_branch WHERE tbl = 'consciousness.next' AND version = 1;
INSERT INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('consciousness.next', 1, 8, 'has(goal)', 'out:advance_goal', NULL, 'продолжить задачу человека: следующая порция шага', 'human', NULL),
  ('consciousness.next', 1, 18, 'has(episode)', 'out:review_episode', NULL, 'сначала рассмотреть опыт сеанса', 'human', NULL),
  ('consciousness.next', 1, 28, 'has(review)', 'out:review_gap', NULL, 'перепроверить изменившийся пробел', 'human', NULL),
  ('consciousness.next', 1, 38, 'has(concept)', 'out:inspect_concept', NULL, 'искать пробел в подтверждённой картине мира', 'human', NULL),
  ('consciousness.next', 1, 48, 'has(comparison)', 'out:compare_reports', NULL, 'сопоставить представленные отчёты без активации изменений', 'human', NULL),
  ('consciousness.next', 1, 9998, '*', 'out:idle', NULL, 'иначе ждать следующего круга', 'human', NULL);

-- Вид шага задачи по основам слов её части (RitaCore::plan); первая подходящая строка, «иначе» — часть без действия.
DELETE FROM rita_branch WHERE tbl = 'consciousness.plan' AND version = 1;
INSERT INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('consciousness.plan', 1, 8, 'stem in (максим, наибол, наибольш)', 'out:maximize', NULL, 'найти наибольшее значение перебором', 'human', 'найди максимум'),
  ('consciousness.plan', 1, 18, 'stem in (миним, наимен, наимень)', 'out:minimize', NULL, 'найти наименьшее значение перебором', 'human', 'найди минимум'),
  ('consciousness.plan', 1, 28, 'stem in (оптим, лучш, подбер, подобр, экстрем)', 'out:optimize', NULL, 'лучшее без направления: направление из соседней части, иначе наименьшее допущением', 'human', 'найди лучшие показатели'),
  ('consciousness.plan', 1, 38, 'stem in (реш, корн, корен)', 'out:solve', NULL, 'решить уравнение: корни на отрезке с проверкой подстановкой', 'human', 'реши уравнение'),
  ('consciousness.plan', 1, 48, 'stem in (граф, табл, постр, протаб, значен, вычисл, посчит, нарис)', 'out:table', NULL, 'таблица значений и точки графика', 'human', 'построй график'),
  ('consciousness.plan', 1, 9998, '*', 'out:none', NULL, 'иначе часть уточняет задачу или идёт в мышление', 'human', NULL);

-- Обращение в чате к сознанию (RitaEngineRouter, /think): задача — в цели, вопрос о задаче — отчёт, иначе мышление.
DELETE FROM rita_branch WHERE tbl = 'consciousness.chat' AND version = 1;
INSERT INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('consciousness.chat', 1, 8, 'has(task)', 'out:goal', NULL, 'задача из нескольких действий или перебор — поставить цель', 'human', 'реши, построй график и найди минимум'),
  ('consciousness.chat', 1, 18, 'has(goals) and stem in (задач, задан) and stem in (как, что, гото, итог, резул, скол, где)', 'out:goal_status', NULL, 'спросили о задачах — отчёт о ходе', 'human', 'как там задача?'),
  ('consciousness.chat', 1, 9998, '*', 'out:brain', NULL, 'иначе обычная цепочка мышления', 'human', NULL);

-- Вид задачи (RitaCore::plan): условие о величинах с вопросом — исследование по сети законов, иначе шаги по формуле.
DELETE FROM rita_branch WHERE tbl = 'consciousness.kind' AND version = 1;
INSERT INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('consciousness.kind', 1, 8, 'has(system)', 'out:system', NULL, 'несколько линейных уравнений с тем же числом неизвестных — система', 'human', '2x + 3y = 12; x − y = 1'),
  ('consciousness.kind', 1, 18, 'has(inequality)', 'out:inequality', NULL, 'знак <, >, ≤, ≥ и одно неизвестное — неравенство', 'human', 'x² − 5x + 6 < 0'),
  ('consciousness.kind', 1, 28, 'has(percent)', 'out:percent', NULL, 'проценты: часть от числа, доля, число по части, число до изменения', 'human', 'Найди 15 % от 240'),
  ('consciousness.kind', 1, 38, 'has(problem)', 'out:research', NULL, 'условие о величинах и вопрос — модель задачи, путь по законам, проверка, ответ', 'human', 'Поезд прошёл 120 км за 2 часа. Какова его скорость?'),
  ('consciousness.kind', 1, 9998, '*', 'out:steps', NULL, 'иначе — шаги по формуле человека', 'human', NULL);
