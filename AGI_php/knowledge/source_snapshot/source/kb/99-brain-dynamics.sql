-- Слои динамики картины мира (Rita/docs/59-DYNAMICS.md, D-293r). Поверх сущностей и связей — параллельные слои:
--   1. среда исполнения (exec:*) — где всё происходит: свои постоянные (ускорение свободного падения, плотность среды,
--      давление, температура); среда наследует от родительской («поверхность Земли» → «Земля»);
--   2. законы (rita_law, уже есть) и их применимость по среде (rita_law_exec);
--   3. процессы (proc:*) — что происходит с сущностями во времени: роли участников, правила изменения величин, условия
--      перехода (трос рвётся, машина сдвигается) — запуск следующего процесса и состояние сущности;
--   4. сцена — совмещение сущностей, среды и процессов; ход во времени с памятью (rita_dyn_event) — RitaDynamics.
-- Данные областей наполняют конвейеры (задания dyn1), здесь — схема и основа.

CREATE TABLE IF NOT EXISTS rita_exec_env (
  id       VARCHAR(60) PRIMARY KEY,   -- exec:earth_surface
  parent   VARCHAR(60) NOT NULL DEFAULT '',
  name_ru  VARCHAR(120) NOT NULL,
  note_ru  TEXT,
  source   VARCHAR(160) NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_exec_param (
  env      VARCHAR(60) NOT NULL,
  sym      VARCHAR(30) NOT NULL,      -- g, rho, p, T
  title_ru VARCHAR(80) NOT NULL,
  num      INTEGER NOT NULL,
  den      INTEGER NOT NULL DEFAULT 1,
  unit     VARCHAR(20) NOT NULL,      -- единица СИ
  source   VARCHAR(160) NOT NULL,
  PRIMARY KEY (env, sym)
);
-- Применимость закона в среде: 1 — действует, 0 — не действует (нет атмосферы — нет сопротивления воздуха). Нет строки —
-- закон всеобщий.
CREATE TABLE IF NOT EXISTS rita_law_exec (
  law      VARCHAR(40) NOT NULL,
  env      VARCHAR(60) NOT NULL,
  applies  INTEGER NOT NULL DEFAULT 1,
  note_ru  TEXT,
  source   VARCHAR(160) NOT NULL,
  PRIMARY KEY (law, env)
);
CREATE TABLE IF NOT EXISTS rita_process (
  id       VARCHAR(60) PRIMARY KEY,   -- proc:towing
  name_ru  VARCHAR(120) NOT NULL,     -- буксировка
  kind     VARCHAR(20) NOT NULL,      -- load | failure | motion | thermal | phase | chemical | life
  note_ru  TEXT NOT NULL,
  source   VARCHAR(160) NOT NULL
);
-- Участники процесса: роль и класс сущности, которая может её играть (вид понятия).
CREATE TABLE IF NOT EXISTS rita_process_role (
  process  VARCHAR(60) NOT NULL,
  role     VARCHAR(20) NOT NULL,      -- agent | object | tool | medium
  class    VARCHAR(60) NOT NULL,      -- obj:vehicle
  title_ru VARCHAR(80) NOT NULL,
  PRIMARY KEY (process, role)
);
-- Правила величин на каждом шаге времени (по порядку n): роль.величина = выражение от величин ролей, среды (exec.g) и t.
CREATE TABLE IF NOT EXISTS rita_process_rule (
  process  VARCHAR(60) NOT NULL,
  n        INTEGER NOT NULL,
  sym      VARCHAR(40) NOT NULL,      -- tool.T
  expr     VARCHAR(200) NOT NULL,     -- agent.F
  unit     VARCHAR(20) NOT NULL DEFAULT '',
  note_ru  TEXT,
  PRIMARY KEY (process, n)
);
-- Условие перехода: выполнилось — сущность роли получает состояние, начинается следующий процесс (или сцена кончается).
CREATE TABLE IF NOT EXISTS rita_process_trigger (
  process  VARCHAR(60) NOT NULL,
  n        INTEGER NOT NULL,
  cond     VARCHAR(200) NOT NULL,     -- tool.T > tool.F_break
  role     VARCHAR(20) NOT NULL,      -- чьё состояние меняется
  state    VARCHAR(60) NOT NULL,      -- разорван
  next     VARCHAR(60) NOT NULL DEFAULT '',  -- proc:rope_rupture; '' — нет
  stop     INTEGER NOT NULL DEFAULT 0,       -- 1 — сцена кончается
  say_ru   VARCHAR(200) NOT NULL,     -- «трос рвётся: натяжение {tool.T} больше разрывной нагрузки {tool.F_break}»
  PRIMARY KEY (process, n)
);
-- Величина роли ↔ параметр понятия (rita_measure.param): F_break сущности — её breaking_load.
CREATE TABLE IF NOT EXISTS rita_param_sym (
  sym      VARCHAR(30) NOT NULL,
  param    VARCHAR(40) NOT NULL,
  title_ru VARCHAR(80) NOT NULL,
  unit     VARCHAR(20) NOT NULL,
  mult     REAL NOT NULL DEFAULT 1,   -- к СИ: т → кг 1000, кН → Н 1000
  PRIMARY KEY (sym, param)
);
-- Память динамики: ход сцены во времени (событие, величины) — опыт, к которому можно вернуться и сравнить.
CREATE TABLE IF NOT EXISTS rita_dyn_event (
  scene    VARCHAR(80) NOT NULL,
  n        INTEGER NOT NULL,
  t        REAL NOT NULL,
  kind     VARCHAR(20) NOT NULL,      -- start | state | process | stop | missing
  text_ru  TEXT NOT NULL,
  data     TEXT,
  PRIMARY KEY (scene, n)
);

-- Среды исполнения — основа (значения: справочник физических величин; NASA Planetary Fact Sheet).
DELETE FROM rita_exec_env WHERE source = 'kb:99-dynamics';
REPLACE INTO rita_exec_env (id, parent, name_ru, note_ru, source) VALUES
  ('exec:universe', '', 'Вселенная', 'общие законы физики', 'kb:99-dynamics'),
  ('exec:earth', 'exec:universe', 'Земля', NULL, 'kb:99-dynamics'),
  ('exec:earth_surface', 'exec:earth', 'поверхность Земли', 'воздух, нормальные условия', 'kb:99-dynamics'),
  ('exec:underwater', 'exec:earth', 'под водой', 'вода вместо воздуха: выталкивающая сила и сопротивление воды', 'kb:99-dynamics'),
  ('exec:orbit', 'exec:earth', 'орбита Земли', 'невесомость: тела падают вместе с кораблём', 'kb:99-dynamics'),
  ('exec:moon_surface', 'exec:universe', 'поверхность Луны', 'нет атмосферы', 'kb:99-dynamics'),
  ('exec:mars_surface', 'exec:universe', 'поверхность Марса', 'разреженная атмосфера из углекислого газа', 'kb:99-dynamics');
DELETE FROM rita_exec_param WHERE source = 'kb:99-dynamics';
REPLACE INTO rita_exec_param (env, sym, title_ru, num, den, unit, source) VALUES
  ('exec:earth_surface', 'g', 'ускорение свободного падения', 981, 100, 'м/с²', 'kb:99-dynamics'),
  ('exec:earth_surface', 'rho', 'плотность среды', 1225, 1000, 'кг/м³', 'kb:99-dynamics'),
  ('exec:earth_surface', 'p', 'давление среды', 101325, 1, 'Па', 'kb:99-dynamics'),
  ('exec:earth_surface', 'T', 'температура среды', 288, 1, 'К', 'kb:99-dynamics'),
  ('exec:underwater', 'g', 'ускорение свободного падения', 981, 100, 'м/с²', 'kb:99-dynamics'),
  ('exec:underwater', 'rho', 'плотность среды', 1000, 1, 'кг/м³', 'kb:99-dynamics'),
  ('exec:orbit', 'g', 'ускорение свободного падения', 0, 1, 'м/с²', 'kb:99-dynamics'),
  ('exec:orbit', 'rho', 'плотность среды', 0, 1, 'кг/м³', 'kb:99-dynamics'),
  ('exec:moon_surface', 'g', 'ускорение свободного падения', 162, 100, 'м/с²', 'kb:99-dynamics'),
  ('exec:moon_surface', 'rho', 'плотность среды', 0, 1, 'кг/м³', 'kb:99-dynamics'),
  ('exec:moon_surface', 'T', 'температура среды', 250, 1, 'К', 'kb:99-dynamics'),
  ('exec:mars_surface', 'g', 'ускорение свободного падения', 371, 100, 'м/с²', 'kb:99-dynamics'),
  ('exec:mars_surface', 'rho', 'плотность среды', 20, 1000, 'кг/м³', 'kb:99-dynamics'),
  ('exec:mars_surface', 'p', 'давление среды', 610, 1, 'Па', 'kb:99-dynamics'),
  ('exec:mars_surface', 'T', 'температура среды', 210, 1, 'К', 'kb:99-dynamics');

-- Величины ролей ↔ параметры понятий (rita_measure).
DELETE FROM rita_param_sym WHERE 1 = 1 AND sym IN ('m', 'F_break', 'F_max', 'mu');
REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('m', 'mass_typical', 'масса', 'кг', 1), ('m', 'mass', 'масса', 'кг', 1),
  ('F_break', 'breaking_load', 'разрывная нагрузка', 'Н', 1), ('F_break', 'breaking_load_kn', 'разрывная нагрузка', 'Н', 1000),
  ('F_max', 'traction_force', 'наибольшая сила тяги', 'Н', 1), ('mu', 'friction_coefficient', 'коэффициент сопротивления', '', 1);

-- Пример процессов (основа, Rita/docs/59-DYNAMICS.md, раздел 4): буксировка застрявшей машины тросом.
DELETE FROM rita_process WHERE source = 'kb:99-dynamics';
REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:towing', 'буксировка', 'load', 'тягач тянет застрявшую машину через трос: сила тяги растёт, трос натягивается; застрявшую держит сопротивление, пропорциональное её весу', 'kb:99-dynamics'),
  ('proc:rope_rupture', 'разрыв троса', 'failure', 'натяжение превысило разрывную нагрузку: трос лопается, концы отлетают — опасная зона вдоль троса', 'kb:99-dynamics'),
  ('proc:pulled_free', 'машина сдвинулась', 'motion', 'сила натяжения больше сопротивления: застрявшая машина выходит с места', 'kb:99-dynamics');
DELETE FROM rita_process_role WHERE process IN ('proc:towing');
REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:towing', 'agent', 'obj:vehicle', 'тягач'), ('proc:towing', 'object', 'obj:vehicle', 'застрявшая машина'), ('proc:towing', 'tool', 'obj:thing', 'трос');
DELETE FROM rita_process_rule WHERE process IN ('proc:towing');
REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:towing', 1, 'agent.F', 'min(agent.F_max, agent.k * t)', 'Н', 'сила тяги нарастает, пока не дойдёт до наибольшей'),
  ('proc:towing', 2, 'object.F_res', 'object.mu * object.m * exec.g', 'Н', 'сопротивление застрявшей: доля её веса (вес — масса на ускорение свободного падения среды)'),
  ('proc:towing', 3, 'tool.T', 'agent.F', 'Н', 'пока застрявшая стоит, натяжение троса равно силе тяги'),
  ('proc:towing', 4, 'object.a', 'max(0, (tool.T - object.F_res) / object.m)', 'м/с²', 'второй закон Ньютона: ускорение — избыток силы на массу');
DELETE FROM rita_process_trigger WHERE process IN ('proc:towing');
REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:towing', 1, 'tool.T > tool.F_break', 'tool', 'разорван', 'proc:rope_rupture', 1, 'трос рвётся: натяжение {tool.T} Н больше разрывной нагрузки {tool.F_break} Н'),
  ('proc:towing', 2, 'object.a > 0', 'object', 'сдвинулась', 'proc:pulled_free', 1, 'застрявшая машина сдвинулась: натяжение {tool.T} Н больше сопротивления {object.F_res} Н');

-- Сборка процесса из слоёв (RitaProcessScene, Rita/docs/59-DYNAMICS.md, раздел 6): глагол текста → процесс; слово текста
-- → среда исполнения; слова времени; память сцены — фрагменты по слоям (не порядок слов).
CREATE TABLE IF NOT EXISTS rita_process_verb (
  process  VARCHAR(60) NOT NULL,
  verb     VARCHAR(40) NOT NULL,      -- лемма: тянуть, буксировать
  PRIMARY KEY (process, verb)
);
CREATE TABLE IF NOT EXISTS rita_exec_word (
  word     VARCHAR(40) NOT NULL,      -- лемма: луна, марс, вода, орбита
  prep     VARCHAR(10) NOT NULL DEFAULT '',  -- '' — любой; «под» (под водой)
  env      VARCHAR(60) NOT NULL,
  PRIMARY KEY (word, prep)
);
CREATE TABLE IF NOT EXISTS rita_pscene (
  id       VARCHAR(80) PRIMARY KEY,
  text_ru  TEXT NOT NULL,
  env      VARCHAR(60) NOT NULL,
  at       VARCHAR(30) NOT NULL
);
-- Фрагмент слоя: layer — system | entity | property | action | space | time | env | process | outcome; ref — адрес
-- (понятие, действие, процесс); data — JSON фрагмента.
CREATE TABLE IF NOT EXISTS rita_pscene_part (
  scene    VARCHAR(80) NOT NULL,
  n        INTEGER NOT NULL,
  layer    VARCHAR(12) NOT NULL,
  ref      VARCHAR(80) NOT NULL DEFAULT '',
  data     TEXT NOT NULL,
  PRIMARY KEY (scene, n)
);
DELETE FROM rita_process_verb WHERE process IN ('proc:towing');
REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:towing', 'тянуть'), ('proc:towing', 'потянуть'), ('proc:towing', 'буксировать'), ('proc:towing', 'вытаскивать'),
  ('proc:towing', 'вытащить'), ('proc:towing', 'тащить'), ('proc:towing', 'вытягивать'), ('proc:towing', 'вытянуть');
DELETE FROM rita_exec_word WHERE 1 = 1;
REPLACE INTO rita_exec_word (word, prep, env) VALUES
  ('луна', '', 'exec:moon_surface'), ('марс', '', 'exec:mars_surface'), ('орбита', '', 'exec:orbit'), ('космос', '', 'exec:orbit'),
  ('невесомость', '', 'exec:orbit'), ('вода', 'под', 'exec:underwater'), ('земля', '', 'exec:earth_surface');
-- Слова времени: порядок (как у плана), будущее и прошлое по смыслу.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'scene.time';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('scene.time', 1, 1, 'потом', 'next', NULL), ('scene.time', 1, 2, 'затем', 'next', NULL), ('scene.time', 1, 3, 'после', 'next', NULL),
  ('scene.time', 1, 4, 'сначала', 'first', NULL), ('scene.time', 1, 5, 'наконец', 'last', NULL), ('scene.time', 1, 6, 'когда', 'with', 'одновременно'),
  ('scene.time', 1, 7, 'если', 'cond', 'условие: сцена — предположение'), ('scene.time', 1, 8, 'будет', 'future', NULL);
DELETE FROM rita_order WHERE version = 1 AND tbl = 'scene.cmd';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('scene.cmd', 1, 1, 'разбери процесс', 'scene', NULL), ('scene.cmd', 1, 2, 'что будет, если', 'scene', 'сцена-предположение'),
  ('scene.cmd', 1, 3, 'что произойдёт, если', 'scene', NULL), ('scene.cmd', 1, 4, 'что случится, если', 'scene', NULL);

-- Вывод величины законом (RitaDynamics, раздел 2 спецификации 59): нет величины у сущности — правило её класса (вида или
-- рода, '*' — любого). self. — сама сущность роли. Каждое правило — закон с источником.
CREATE TABLE IF NOT EXISTS rita_param_rule (
  class    VARCHAR(60) NOT NULL,
  sym      VARCHAR(30) NOT NULL,
  n        INTEGER NOT NULL DEFAULT 1,
  expr     VARCHAR(200) NOT NULL,
  note_ru  TEXT NOT NULL,
  PRIMARY KEY (class, sym, n)
);
DELETE FROM rita_param_rule WHERE class IN ('obj:vehicle', '*');
REPLACE INTO rita_param_rule (class, sym, n, expr, note_ru) VALUES
  ('obj:vehicle', 'F_max', 1, 'self.mu_grip * self.m * exec.g', 'наибольшая сила тяги колёсной машины ограничена сцеплением шин с дорогой: сцепление × масса × g (физика, закон трения Амонтона — Кулона)'),
  ('obj:vehicle', 'k', 1, 'self.F_max / 5', 'тяга набирается плавно, за несколько секунд (оценка шага сцены: 5 с до полной силы)'),
  ('obj:vehicle', 'c_roll', 1, '15 / 1000', 'коэффициент сопротивления качению шины по асфальту ≈ 0,015 (справочник автомобилиста)'),
  ('*', 'v_tow', 1, '15 / 10', 'буксировка с обочины — шагом, около 1,5 м/с (оценка сцены)');
DELETE FROM rita_param_sym WHERE sym IN ('mu_grip');
REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('mu_grip', 'tire_grip_coefficient', 'коэффициент сцепления шин', '', 1);
REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:vehicle', 'tire_grip_coefficient', 'коэффициент сцепления шин с сухим асфальтом', 7, 10, '—', 'сухой асфальт 0,7–0,8; мокрый 0,4–0,5; лёд 0,1', 'kb', 'kb:99-dynamics — справочник по теории автомобиля (Литвинов, Фаробин)');

-- Продолжение буксировки: машина вышла с места → едет за тягачом шагом, пока не выйдет на дорогу.
UPDATE rita_process_trigger SET stop = 0 WHERE process = 'proc:towing' AND n = 2;
DELETE FROM rita_process_role WHERE process IN ('proc:pulled_free', 'proc:rope_rupture');
REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:pulled_free', 'agent', 'obj:vehicle', 'тягач'), ('proc:pulled_free', 'object', 'obj:vehicle', 'буксируемая машина'), ('proc:pulled_free', 'tool', 'obj:thing', 'трос'),
  ('proc:rope_rupture', 'tool', 'obj:thing', 'трос');
DELETE FROM rita_process_rule WHERE process IN ('proc:pulled_free');
REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:pulled_free', 1, 'object.F_res', 'object.c_roll * object.m * exec.g', 'Н', 'вышедшую машину держит только сопротивление качению'),
  ('proc:pulled_free', 2, 'tool.T', 'min(agent.F, object.F_res + object.m * 1)', 'Н', 'натяжение — сколько нужно на сопротивление и разгон до шага (ускорение до 1 м/с²)'),
  ('proc:pulled_free', 3, 'object.v', 'min(agent.v_tow, object.v + max(0, (tool.T - object.F_res) / object.m) * dt)', 'м/с', 'скорость растёт по второму закону Ньютона до скорости буксировки'),
  ('proc:pulled_free', 4, 'object.x', 'object.x + object.v * dt', 'м', 'положение — путь за шаг времени');
DELETE FROM rita_process_trigger WHERE process IN ('proc:pulled_free');
REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:pulled_free', 1, 'tool.T > tool.F_break', 'tool', 'разорван', 'proc:rope_rupture', 1, 'трос рвётся уже в движении: натяжение {tool.T} Н больше разрывной нагрузки {tool.F_break} Н'),
  ('proc:pulled_free', 2, 'object.x >= 5', 'object', 'на дороге', '', 1, 'машина на дороге: прошла {object.x} м, скорость {object.v} м/с');

-- Состояние из текста → величина сущности (RitaProcessScene): «машина застряла» — сопротивление застрявшей.
CREATE TABLE IF NOT EXISTS rita_state_param (
  state    VARCHAR(40) NOT NULL,      -- лемма глагола или признака состояния: застрять, застрявший
  sym      VARCHAR(30) NOT NULL,
  num      INTEGER NOT NULL,
  den      INTEGER NOT NULL DEFAULT 1,
  note_ru  TEXT NOT NULL,
  PRIMARY KEY (state, sym)
);
DELETE FROM rita_state_param WHERE state IN ('застрять', 'застрявший', 'увязнуть', 'буксовать');
REPLACE INTO rita_state_param (state, sym, num, den, note_ru) VALUES
  ('застрять', 'mu', 1, 2, 'сопротивление застрявшей машины в грязи, снегу или рыхлом грунте — порядка половины её веса (оценка; уточнить по источнику — Luna dyn3)'),
  ('застрявший', 'mu', 1, 2, 'то же — признак «застрявшая»'), ('увязнуть', 'mu', 1, 2, 'то же'), ('буксовать', 'mu', 2, 5, 'колёса проворачиваются — сопротивление ниже');

-- Величины процесса из текста (RitaProcessScene): число с единицей рядом со словом-подсказкой → величина роли.
-- base — единица СИ из rita_si_unit; by_g = 1 — масса как нагрузка: сила = масса × 9,81 (паспорт — земной).
CREATE TABLE IF NOT EXISTS rita_process_input (
  process  VARCHAR(60) NOT NULL,
  sym      VARCHAR(40) NOT NULL,
  base     VARCHAR(12) NOT NULL,
  cue      VARCHAR(30) NOT NULL DEFAULT '',   -- основа слова перед числом: трос, высот; '' — любое
  by_g     INTEGER NOT NULL DEFAULT 0,
  PRIMARY KEY (process, sym, base)
);
DELETE FROM rita_process_input WHERE process IN ('proc:towing', 'proc:fall');
REPLACE INTO rita_process_input (process, sym, base, cue, by_g) VALUES
  ('proc:towing', 'tool.F_break', 'кг', 'трос', 1), ('proc:towing', 'tool.F_break', 'Н', 'трос', 0),
  ('proc:fall', 'object.h', 'м', 'высот', 0), ('proc:fall', 'object.m', 'кг', '', 0);

-- Падение тела (основа): ускорение свободного падения среды, сопротивление среды, удар о землю.
DELETE FROM rita_process WHERE id = 'proc:fall';
REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:fall', 'падение', 'motion', 'тело падает под действием тяжести среды; сопротивление среды растёт с квадратом скорости; падение кончается ударом о землю', 'kb:99-dynamics');
DELETE FROM rita_process_role WHERE process = 'proc:fall';
REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES ('proc:fall', 'object', 'obj:thing', 'падающее тело');
DELETE FROM rita_process_rule WHERE process = 'proc:fall';
REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:fall', 1, 'object.v', 'object.v + (exec.g - object.k_drag * exec.rho * object.v ^ 2 / object.m) * dt', 'м/с', 'второй закон Ньютона: тяжесть минус сопротивление среды ½·ρ·Cx·S·v² (k_drag = ½·Cx·S)'),
  ('proc:fall', 2, 'object.h', 'object.h - object.v * dt', 'м', 'высота убывает на путь за шаг');
DELETE FROM rita_process_trigger WHERE process = 'proc:fall';
REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:fall', 1, 'object.h <= 0', 'object', 'упало', '', 1, 'тело ударяется о землю: скорость удара {object.v} м/с');
DELETE FROM rita_process_verb WHERE process = 'proc:fall';
REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:fall', 'падать'), ('proc:fall', 'упасть'), ('proc:fall', 'уронить'), ('proc:fall', 'сбросить'), ('proc:fall', 'ронять'), ('proc:fall', 'бросить');
DELETE FROM rita_param_rule WHERE sym IN ('k_drag') AND class = '*';
REPLACE INTO rita_param_rule (class, sym, n, expr, note_ru) VALUES
  ('*', 'k_drag', 1, '0', 'сопротивление среды не учтено: у тела нет формы и площади в картине мира'),
  ('*', 'm', 9, '1', 'масса тела не названа — 1 кг (без сопротивления среды скорость падения от массы не зависит)');

-- Объёмная сцена (RitaProcessScene::layout): отношение места → смещение относительно опоры, метры (x — вперёд, y — влево,
-- z — вверх). Расстановка условная по масштабу, точная по направлению; процесс уточняет координаты движением.
CREATE TABLE IF NOT EXISTS rita_space_offset (
  rel      VARCHAR(20) PRIMARY KEY,
  dx       REAL NOT NULL, dy REAL NOT NULL, dz REAL NOT NULL,
  note_ru  TEXT
);
REPLACE INTO rita_space_offset (rel, dx, dy, dz, note_ru) VALUES
  ('on', 0, 0, 1, 'на опоре — сверху'), ('in', 0, 0, 0, 'внутри — в той же точке'), ('under', 0, 0, -1, 'под опорой'),
  ('above', 0, 0, 3, 'над опорой'), ('behind', -3, 0, 0, 'за опорой'), ('front', 3, 0, 0, 'перед опорой'), ('near', 2, 0, 0, 'рядом');
-- Расстановка ролей процесса: смещение роли относительно тела процесса (object), метры.
CREATE TABLE IF NOT EXISTS rita_process_place (
  process  VARCHAR(60) NOT NULL,
  role     VARCHAR(20) NOT NULL,
  dx       REAL NOT NULL, dy REAL NOT NULL, dz REAL NOT NULL,
  axis     VARCHAR(10) NOT NULL DEFAULT '',  -- величина смещения роли: x — вдоль процесса к деятелю, h — высота
  note_ru  TEXT,
  PRIMARY KEY (process, role)
);
DELETE FROM rita_process_place WHERE process IN ('proc:towing', 'proc:pulled_free', 'proc:fall');
REPLACE INTO rita_process_place (process, role, dx, dy, dz, axis, note_ru) VALUES
  ('proc:towing', 'agent', 10, 0, 0, '', 'тягач впереди: длина машины и гибкой сцепки 4–6 м (ПДД, п. 20.3)'),
  ('proc:towing', 'tool', 5, 0, 0, '', 'трос — между машинами'),
  ('proc:towing', 'object', 0, 0, 0, 'x', 'застрявшая машина — тело процесса; смещение object.x — к тягачу'),
  ('proc:fall', 'object', 0, 0, 0, 'h', 'падающее тело: высота — object.h');
