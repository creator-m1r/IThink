-- Процессы в картине мира и высокая абстракция (Rita/docs/60-PROCESS-ABSTRACTION.md, D-295r). До этого динамика жила
-- тремя островами без мостов: события и причины (rita_event, rita_causal), понятия-процессы дерева (obj:* is_a
-- obj:process, связь undergoes) и количественные процессы (proc:*, RitaDynamics). Здесь — мосты и верхний слой:
--   1. rita_process_link — место процесса в системе: род (is_a — к более общему процессу и к абстрактной схеме), понятие
--      дерева, которое его называет (concept), событие (event), закон (law), стадия целого (part_of), причины (causes,
--      enables, prevents — процесс → процесс);
--   2. абстрактные схемы proc:a_* (вид schema) — общие формы изменения: переход через порог, перенос, накопление, цикл…
--      У схемы — свои роли и величины (object.q, object.q_limit), у конкретного процесса — отображение величин на схему
--      (rita_process_map): «натяжение троса ↔ q, разрывная нагрузка ↔ q_limit». По отображению Рита видит общее у
--      разрыва троса и плавления льда (теория отображения структур, Gentner 1983) и переносит знание;
--   3. rita_state_trans — динамическое свойство сущности: её состояния и переходы между ними, каким процессом и при каком
--      условии (вода: твёрдая → жидкая плавлением при температуре выше температуры плавления). Наследуется видами.
-- Данные областей — конвейер Luna (задания dk*), здесь — схема, схемы-абстракции и мосты основы.

CREATE TABLE IF NOT EXISTS rita_process_link (
  process  VARCHAR(60) NOT NULL,     -- proc:rope_rupture
  rel      VARCHAR(20) NOT NULL,     -- is_a | concept | event | law | part_of | causes | enables | prevents
  target   VARCHAR(60) NOT NULL,     -- proc:a_failure | obj:rupture | ev:rope_breaks | law:hooke | proc:towing
  note_ru  TEXT,
  source   VARCHAR(160) NOT NULL,
  PRIMARY KEY (process, rel, target)
);
-- Отображение величин конкретного процесса на величины схемы: роль.величина схемы ↔ роль.величина процесса.
CREATE TABLE IF NOT EXISTS rita_process_map (
  process  VARCHAR(60) NOT NULL,     -- proc:towing
  schema_id VARCHAR(60) NOT NULL,    -- proc:a_threshold
  asym     VARCHAR(40) NOT NULL,     -- object.q
  csym     VARCHAR(40) NOT NULL,     -- tool.T
  source   VARCHAR(160) NOT NULL,
  PRIMARY KEY (process, schema_id, asym)
);
-- Состояния сущности и переходы: класс (понятие, наследуется видами), из какого состояния в какое, каким процессом,
-- условие словами и (если есть величины) выражением на величинах self.* и exec.*.
CREATE TABLE IF NOT EXISTS rita_state_trans (
  class    VARCHAR(60) NOT NULL,     -- obj:water
  from_state VARCHAR(40) NOT NULL,   -- твёрдый
  to_state VARCHAR(40) NOT NULL,     -- жидкий
  process  VARCHAR(60) NOT NULL,     -- proc:melting
  cond_ru  VARCHAR(200) NOT NULL,    -- температура выше температуры плавления
  cond     VARCHAR(200) NOT NULL DEFAULT '',  -- self.T > self.T_melt
  reversible INTEGER NOT NULL DEFAULT 0,      -- 1 — есть обратный переход
  source   VARCHAR(160) NOT NULL,
  PRIMARY KEY (class, from_state, to_state)
);

-- Абстрактные схемы изменения (верх дерева процессов). Роли — любые сущности (obj:thing); величины схемы — общие имена:
-- q — меняющаяся величина, q_limit — предел, rate — скорость изменения, flow — поток, src/dst — откуда и куда.
DELETE FROM rita_process WHERE source = 'kb:99-process-links';
REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:a_change', 'изменение', 'schema', 'общая форма процесса: величина или состояние сущности меняется во времени', 'kb:99-process-links'),
  ('proc:a_motion', 'перемещение', 'schema', 'положение сущности меняется в пространстве: скорость — изменение положения, ускорение — изменение скорости', 'kb:99-process-links'),
  ('proc:a_transfer', 'перенос', 'schema', 'вещество, энергия, сила или сведения переходят от источника к приёмнику; сколько ушло из источника — столько пришло в приёмник (закон сохранения)', 'kb:99-process-links'),
  ('proc:a_spread', 'распространение', 'schema', 'изменение расходится от места возникновения по среде: волна, диффузия, теплопроводность, слух', 'kb:99-process-links'),
  ('proc:a_oscillation', 'колебание', 'schema', 'величина повторно отклоняется от равновесия и возвращается: маятник, звук, переменный ток', 'kb:99-process-links'),
  ('proc:a_accumulation', 'накопление', 'schema', 'величина растёт, пока приток больше оттока: q меняется на (приток − отток) за время', 'kb:99-process-links'),
  ('proc:a_depletion', 'убыль', 'schema', 'величина уменьшается, пока отток больше притока: расход, разряд, испарение', 'kb:99-process-links'),
  ('proc:a_growth', 'рост', 'schema', 'величина растёт, и прирост зависит от достигнутого: размножение, сложные проценты; без ограничения — всё быстрее, с ограничением — до предела', 'kb:99-process-links'),
  ('proc:a_decay', 'затухание', 'schema', 'величина убывает, и убыль пропорциональна оставшемуся: остывание, радиоактивный распад, затухание колебаний', 'kb:99-process-links'),
  ('proc:a_threshold', 'переход через порог', 'schema', 'величина нарастает до предела; перейдя его, сущность получает новое состояние: разрыв, плавление, закипание, пробой, трогание с места', 'kb:99-process-links'),
  ('proc:a_failure', 'разрушение', 'schema', 'переход через порог прочности: нагрузка больше предела — целое теряет целостность, обычно необратимо', 'kb:99-process-links'),
  ('proc:a_phase', 'смена состояния вещества', 'schema', 'вещество переходит из одного агрегатного состояния в другое при переходе температуры или давления через порог', 'kb:99-process-links'),
  ('proc:a_transformation', 'превращение', 'schema', 'одни сущности становятся другими: вещества реагируют, энергия переходит из вида в вид, сырьё становится изделием', 'kb:99-process-links'),
  ('proc:a_combination', 'соединение', 'schema', 'части или вещества соединяются в целое: сборка, синтез, слияние', 'kb:99-process-links'),
  ('proc:a_separation', 'разделение', 'schema', 'целое разделяется на части или смесь — на составляющие: распад, фильтрование, деление клетки', 'kb:99-process-links'),
  ('proc:a_equilibrium', 'установление равновесия', 'schema', 'разница между частями системы уменьшается, пока не исчезнет: выравнивание температуры, давления, уровня', 'kb:99-process-links'),
  ('proc:a_feedback', 'обратная связь', 'schema', 'итог процесса влияет на его ход: уравновешивающая держит величину у нормы (терморегуляция), усиливающая разгоняет (лавина)', 'kb:99-process-links'),
  ('proc:a_cycle', 'круговорот', 'schema', 'последовательность процессов возвращает систему в начальное состояние: круговорот воды, сердечный цикл, времена года', 'kb:99-process-links'),
  ('proc:a_lifecycle', 'жизненный цикл', 'schema', 'сущность возникает, развивается, достигает зрелости, стареет и прекращает существование; стадии идут по порядку', 'kb:99-process-links'),
  ('proc:a_interaction', 'взаимодействие', 'schema', 'две сущности действуют друг на друга: сила и противодействие, обмен, конкуренция', 'kb:99-process-links');
DELETE FROM rita_process_role WHERE process LIKE 'proc:a\_%' ESCAPE '\';
REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:a_change', 'object', 'obj:thing', 'то, что меняется'),
  ('proc:a_motion', 'object', 'obj:thing', 'то, что движется'),
  ('proc:a_transfer', 'agent', 'obj:thing', 'источник'), ('proc:a_transfer', 'object', 'obj:thing', 'приёмник'), ('proc:a_transfer', 'medium', 'obj:thing', 'переносимое'),
  ('proc:a_spread', 'object', 'obj:thing', 'то, что распространяется'), ('proc:a_spread', 'medium', 'obj:thing', 'среда'),
  ('proc:a_oscillation', 'object', 'obj:thing', 'то, что колеблется'),
  ('proc:a_accumulation', 'object', 'obj:thing', 'накопитель'),
  ('proc:a_depletion', 'object', 'obj:thing', 'запас'),
  ('proc:a_growth', 'object', 'obj:thing', 'то, что растёт'),
  ('proc:a_decay', 'object', 'obj:thing', 'то, что убывает'),
  ('proc:a_threshold', 'agent', 'obj:thing', 'то, что нагружает'), ('proc:a_threshold', 'object', 'obj:thing', 'то, что переходит порог'),
  ('proc:a_failure', 'agent', 'obj:thing', 'нагрузка'), ('proc:a_failure', 'object', 'obj:thing', 'то, что разрушается'),
  ('proc:a_phase', 'object', 'obj:thing', 'вещество'),
  ('proc:a_transformation', 'object', 'obj:thing', 'исходное'),
  ('proc:a_combination', 'object', 'obj:thing', 'соединяемое'),
  ('proc:a_separation', 'object', 'obj:thing', 'разделяемое'),
  ('proc:a_equilibrium', 'object', 'obj:thing', 'система'),
  ('proc:a_feedback', 'object', 'obj:thing', 'регулируемое'),
  ('proc:a_cycle', 'object', 'obj:thing', 'система'),
  ('proc:a_lifecycle', 'object', 'obj:thing', 'то, что живёт'),
  ('proc:a_interaction', 'agent', 'obj:thing', 'первая сущность'), ('proc:a_interaction', 'object', 'obj:thing', 'вторая сущность');
-- Правила схем — общая форма закона на величинах схемы (сама схема — образец, сцены по ней не гоняют).
DELETE FROM rita_process_rule WHERE process LIKE 'proc:a\_%' ESCAPE '\';
REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:a_motion', 1, 'object.x', 'object.x + object.v * dt', '', 'положение меняется на скорость за время (определение скорости)'),
  ('proc:a_transfer', 1, 'agent.q', 'agent.q - object.flow * dt', '', 'источник теряет поток за время'),
  ('proc:a_transfer', 2, 'object.q', 'object.q + object.flow * dt', '', 'приёмник получает столько же (закон сохранения)'),
  ('proc:a_accumulation', 1, 'object.q', 'object.q + (object.inflow - object.outflow) * dt', '', 'запас меняется на разность притока и оттока (уравнение баланса)'),
  ('proc:a_depletion', 1, 'object.q', 'max(0, object.q - object.outflow * dt)', '', 'запас убывает на отток, не ниже нуля'),
  ('proc:a_growth', 1, 'object.q', 'object.q + object.rate * object.q * dt', '', 'прирост пропорционален достигнутому (экспоненциальный рост, Мальтус)'),
  ('proc:a_decay', 1, 'object.q', 'object.q - object.rate * object.q * dt', '', 'убыль пропорциональна оставшемуся (экспоненциальное затухание)'),
  ('proc:a_threshold', 1, 'object.q', 'agent.q', '', 'нагружающее задаёт величину'),
  ('proc:a_failure', 1, 'object.q', 'agent.q', '', 'нагрузка задаёт напряжение в целом'),
  ('proc:a_phase', 1, 'object.q', 'object.q + object.rate * dt', '', 'температура (или давление) вещества меняется'),
  ('proc:a_equilibrium', 1, 'object.q', 'object.q - object.rate * (object.q - object.q_eq) * dt', '', 'разница с равновесием убывает пропорционально себе (закон охлаждения Ньютона как образец)');
DELETE FROM rita_process_trigger WHERE process LIKE 'proc:a\_%' ESCAPE '\';
REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:a_threshold', 1, 'object.q > object.q_limit', 'object', 'перешёл порог', '', 1, 'величина {object.q} перешла предел {object.q_limit}'),
  ('proc:a_failure', 1, 'object.q > object.q_limit', 'object', 'разрушен', '', 1, 'нагрузка {object.q} больше предела прочности {object.q_limit}'),
  ('proc:a_phase', 1, 'object.q > object.q_limit', 'object', 'новое состояние', '', 1, 'величина {object.q} перешла точку перехода {object.q_limit}'),
  ('proc:a_depletion', 1, 'object.q <= 0', 'object', 'исчерпан', '', 1, 'запас исчерпан');

-- Дерево схем и мосты основы.
DELETE FROM rita_process_link WHERE source = 'kb:99-process-links';
REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:a_transfer', 'is_a', 'proc:a_change', NULL, 'kb:99-process-links'),
  ('proc:a_spread', 'is_a', 'proc:a_transfer', NULL, 'kb:99-process-links'),
  ('proc:a_oscillation', 'is_a', 'proc:a_motion', NULL, 'kb:99-process-links'),
  ('proc:a_motion', 'is_a', 'proc:a_accumulation', 'положение накапливает скорость, скорость — ускорение (интеграл по времени); найдено сверкой подписи (EXPERIMENTS E-25)', 'kb:99-process-links'),
  ('proc:a_accumulation', 'is_a', 'proc:a_change', NULL, 'kb:99-process-links'),
  ('proc:a_depletion', 'is_a', 'proc:a_change', NULL, 'kb:99-process-links'),
  ('proc:a_growth', 'is_a', 'proc:a_accumulation', NULL, 'kb:99-process-links'),
  ('proc:a_decay', 'is_a', 'proc:a_depletion', NULL, 'kb:99-process-links'),
  ('proc:a_threshold', 'is_a', 'proc:a_change', NULL, 'kb:99-process-links'),
  ('proc:a_failure', 'is_a', 'proc:a_threshold', NULL, 'kb:99-process-links'),
  ('proc:a_phase', 'is_a', 'proc:a_threshold', NULL, 'kb:99-process-links'),
  ('proc:a_phase', 'is_a', 'proc:a_transformation', 'смена состояния — и порог, и превращение', 'kb:99-process-links'),
  ('proc:a_transformation', 'is_a', 'proc:a_change', NULL, 'kb:99-process-links'),
  ('proc:a_combination', 'is_a', 'proc:a_transformation', NULL, 'kb:99-process-links'),
  ('proc:a_separation', 'is_a', 'proc:a_transformation', NULL, 'kb:99-process-links'),
  ('proc:a_equilibrium', 'is_a', 'proc:a_change', NULL, 'kb:99-process-links'),
  ('proc:a_feedback', 'is_a', 'proc:a_change', NULL, 'kb:99-process-links'),
  ('proc:a_cycle', 'is_a', 'proc:a_change', NULL, 'kb:99-process-links'),
  ('proc:a_lifecycle', 'is_a', 'proc:a_cycle', 'поколение сменяет поколение', 'kb:99-process-links'),
  ('proc:a_interaction', 'is_a', 'proc:a_change', NULL, 'kb:99-process-links'),
  ('proc:a_change', 'concept', 'obj:process', NULL, 'kb:99-process-links'),
  -- процессы основы (99-brain-dynamics.sql)
  ('proc:towing', 'is_a', 'proc:a_transfer', 'тягач передаёт силу застрявшей машине через трос', 'kb:99-process-links'),
  ('proc:towing', 'is_a', 'proc:a_threshold', 'исход решает порог: натяжение больше сопротивления или разрывной нагрузки', 'kb:99-process-links'),
  ('proc:towing', 'causes', 'proc:rope_rupture', 'натяжение больше разрывной нагрузки', 'kb:99-process-links'),
  ('proc:towing', 'causes', 'proc:pulled_free', 'натяжение больше сопротивления', 'kb:99-process-links'),
  ('proc:rope_rupture', 'is_a', 'proc:a_failure', NULL, 'kb:99-process-links'),
  ('proc:pulled_free', 'is_a', 'proc:a_motion', NULL, 'kb:99-process-links'),
  ('proc:fall', 'is_a', 'proc:a_motion', 'движение под действием тяжести', 'kb:99-process-links'),
  ('proc:fall', 'is_a', 'proc:a_depletion', 'запас высоты исчерпывается: высота ≤ 0 — удар (найдено сверкой подписи)', 'kb:99-process-links'),
  ('proc:pulled_free', 'is_a', 'proc:a_threshold', 'пройденный путь дошёл до дороги — порог расстояния (найдено сверкой подписи)', 'kb:99-process-links');
DELETE FROM rita_process_map WHERE source = 'kb:99-process-links';
REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:towing', 'proc:a_threshold', 'object.q', 'tool.T', 'kb:99-process-links'),
  ('proc:towing', 'proc:a_threshold', 'object.q_limit', 'tool.F_break', 'kb:99-process-links'),
  ('proc:towing', 'proc:a_transfer', 'agent.q', 'agent.F', 'kb:99-process-links'),
  ('proc:towing', 'proc:a_transfer', 'object.flow', 'tool.T', 'kb:99-process-links'),
  ('proc:fall', 'proc:a_motion', 'object.x', 'object.h', 'kb:99-process-links');

-- Выведенная абстракция (RitaProcessAbstract::signature): признак устройства процесса → схема.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'abstract.sig';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('abstract.sig', 1, 1, 'trigger_gt_param', 'proc:a_threshold', 'переход «величина > величина-предел сущности» — порог'),
  ('abstract.sig', 1, 2, 'trigger_le_zero', 'proc:a_depletion', 'переход «величина ≤ 0» — запас исчерпан'),
  ('abstract.sig', 1, 3, 'rule_self_add', 'proc:a_accumulation', 'правило x = x + … · dt — величина копит изменение'),
  ('abstract.sig', 1, 4, 'rule_self_decay', 'proc:a_decay', 'правило q = q − r·q·dt — убыль пропорциональна оставшемуся');

-- Долговременная память абстракций (RitaProcessAbstract::compress, плеер воображения RitaPlayer, D-295r). Сцена сжимается:
-- слова уходят, остаются процесс, его схемы, роли — обобщённые до общего рода всех виденных примеров, среда, исход и
-- отношение величины к пределу. Повтор того же — не новая строка, а ещё один пример: роль обобщается (тягач и трактор →
-- машина), счётчик растёт. Обратный путь — плеер: абстракция → конкретные сущности → расчёт → пространство → 3D-каркасы.
CREATE TABLE IF NOT EXISTS rita_abstract_mem (
  id       VARCHAR(80) PRIMARY KEY,   -- abs:<процесс>:<исход>
  process  VARCHAR(60) NOT NULL,
  schemas  TEXT NOT NULL,             -- proc:a_failure,proc:a_threshold
  outcome  VARCHAR(80) NOT NULL,      -- роль:состояние (tool:разорван) или '' — без перехода
  roles    TEXT NOT NULL,             -- JSON {роль: обобщённый класс}
  ratio    REAL,                      -- величина / предел в момент перехода (отображение на схему)
  seen     INTEGER NOT NULL DEFAULT 1,
  examples TEXT NOT NULL,             -- JSON [{text, env, roles, set}], последние пять
  at       VARCHAR(30) NOT NULL
);
DELETE FROM rita_order WHERE version = 1 AND tbl = 'abstract.cmd';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('abstract.cmd', 1, 1, 'что общего у', 'analogy', 'аналогия двух процессов через общую схему: «Что общего у разрыва троса и плавления льда?»'),
  ('abstract.cmd', 1, 2, 'что бывает с', 'dynamics', 'динамика сущности: состояния, переходы, роли'),
  ('abstract.cmd', 1, 3, 'как меняется', 'dynamics', NULL),
  ('abstract.cmd', 1, 4, 'к чему приводит', 'consequences', 'цепочка причин процессов'),
  ('abstract.cmd', 1, 5, 'проиграй', 'play', 'плеер воображения: текст → абстракция в память → обратно в 3D-сцену'),
  ('abstract.cmd', 1, 6, 'воспроизведи', 'play', NULL),
  ('abstract.cmd', 1, 7, 'представь процесс', 'play', NULL),
  ('abstract.cmd', 1, 8, 'что ты помнишь о процессах', 'memory', 'долговременная память абстракций');
-- Отрицание при глаголе (RitaTextEntities::frames): «не появлялись» — событие с обратным смыслом.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'word.negation';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES ('word.negation', 1, 1, 'не', 'neg', NULL), ('word.negation', 1, 2, 'ни', 'neg', 'ни разу не');

-- База смысла (RitaGist, Rita/docs/60-PROCESS-ABSTRACTION.md, раздел 7, D-295r): произведение хранится не текстом, а смыслом —
-- кодами сущностей и действий: кто герой, что делал, с кем и с чем, где и куда, зачем, чем кончилось, вывод (схема процесса).
-- У факта — вектор по осям ролей (деятель и его роды, действие и его роды, объект, место, цель, схема): к базе применяется
-- внимание трансформера на сущностях — вопрос «куда поехал герой?» — частичный вектор с пустой ролью «место». Обратный
-- путь — декодирование кодов через слои смысла и дерево картины мира: в речь (слой языка), в 3D (плеер), в ответы.
CREATE TABLE IF NOT EXISTS rita_gist_work (
  work     VARCHAR(80) PRIMARY KEY,   -- book:<id>, reading:<id>, text:<хеш>
  title    VARCHAR(200) NOT NULL,
  kind     VARCHAR(20) NOT NULL,      -- book | video | film | text
  hero     VARCHAR(80) NOT NULL DEFAULT '',
  schemas  TEXT NOT NULL,             -- суть: схемы процессов proc:a_*
  facts    INTEGER NOT NULL,
  at       VARCHAR(30) NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_gist_ent (
  work     VARCHAR(80) NOT NULL,
  ref      VARCHAR(80) NOT NULL,      -- obj:cat, name:Соня, word:трос
  sal      REAL NOT NULL,             -- значимость
  role     VARCHAR(10) NOT NULL,      -- hero | main | other
  PRIMARY KEY (work, ref)
);
CREATE TABLE IF NOT EXISTS rita_gist_fact (
  work     VARCHAR(80) NOT NULL,
  n        INTEGER NOT NULL,          -- порядок в произведении
  ep       INTEGER NOT NULL DEFAULT 0,  -- эпизод (абзац полного текста)
  is_key   INTEGER NOT NULL DEFAULT 0,  -- ключевой факт эпизода — сжатый код эпизода
  agent    VARCHAR(80) NOT NULL DEFAULT '',
  act      VARCHAR(80) NOT NULL,      -- act:ride | verb:поймать — код действия
  patient  TEXT NOT NULL,             -- JSON [код]
  place    TEXT NOT NULL,             -- JSON [{ref, prep, case}]
  goal_of  INTEGER,                   -- факт-цель: n факта, ради которого (зачем)
  neg      INTEGER NOT NULL DEFAULT 0,
  lex      VARCHAR(40) NOT NULL DEFAULT '',  -- слово слоя русского языка для действия без своего слова (подсказка декодеру)
  gram     VARCHAR(12) NOT NULL DEFAULT '',  -- время и род глагола: past_m, pres_3s
  how      VARCHAR(20) NOT NULL DEFAULT '',  -- как найден деятель: text | conj | goal | attend | rule
  schema_id VARCHAR(60) NOT NULL DEFAULT '',
  score    REAL NOT NULL,             -- значимость факта
  vec      TEXT NOT NULL,             -- JSON {ось: [значения]} — вектор по ролям
  vform    VARCHAR(60) NOT NULL DEFAULT '',  -- сказуемое в форме текста: вид, время, возвратность (D-392p)
  detail   TEXT,                      -- JSON подробностей смысла: {pl: [код], mods: {код: [признак]}, of: {код: [код, мн.]}, adv: [[наречие, до глагола]]}
  PRIMARY KEY (work, n)
);
-- Намерение кодом (RitaIntentCode, D-295r). Слово владельца: леммы — только предсортировка; реплика проходит через картину
-- мира и память кодов и становится кодом намерения {act, obj, q, ref}: глагол → действие (act:* или verb:*), имя → понятие и его
-- роды (книга → издание, роман → литература), вопросительное слово → искомая роль (q:*), указание — на что ссылается (ref:*).
-- Код сравнивается с каркасами намерений: вес совпавших осей; каркас с need = 1 требует совпадения своей оси. Каждый код
-- запроса пишется в журнал (rita_intent_log) — для сортировки и пополнения базы: частые несовпавшие коды — новые каркасы.
CREATE TABLE IF NOT EXISTS rita_intent_frame (
  domain   VARCHAR(20) NOT NULL,      -- gist — разговор о произведении
  intent   VARCHAR(20) NOT NULL,      -- tell | hero | where | why | end | lesson | what
  axis     VARCHAR(10) NOT NULL,      -- act | obj | q | ref
  val      VARCHAR(60) NOT NULL,      -- код: act:tell, obj:literature, q:who, ref:title; ref:* — любая ссылка
  w        REAL NOT NULL DEFAULT 1,
  need     INTEGER NOT NULL DEFAULT 0,
  PRIMARY KEY (domain, intent, axis, val)
);
CREATE TABLE IF NOT EXISTS rita_intent_log (
  id       VARCHAR(40) PRIMARY KEY,   -- хеш кода: один и тот же код — одна строка, растёт счётчик seen
  domain   VARCHAR(20) NOT NULL,
  code     TEXT NOT NULL,             -- JSON кода реплики (без слов)
  seen     INTEGER NOT NULL DEFAULT 1,
  intent   VARCHAR(20) NOT NULL,      -- '' — ни один каркас не подошёл
  score    REAL NOT NULL,
  second   VARCHAR(20) NOT NULL DEFAULT '',  -- второй по весу каркас — спорные случаи
  at       VARCHAR(30) NOT NULL
);
DELETE FROM rita_intent_frame WHERE domain = 'gist';
REPLACE INTO rita_intent_frame (domain, intent, axis, val, w, need) VALUES
  ('gist', 'tell', 'act', 'act:tell', 1, 0), ('gist', 'tell', 'act', 'verb:пересказать', 1, 0), ('gist', 'tell', 'act', 'verb:пересказывать', 1, 0), ('gist', 'tell', 'act', 'verb:рассказывать', 1, 0),
  ('gist', 'tell', 'q', 'q:about', 1, 0), ('gist', 'tell', 'obj', 'word:пересказ', 1, 0), ('gist', 'tell', 'obj', 'obj:content_phil', 1, 0), ('gist', 'tell', 'obj', 'word:суть', 1, 0),
  ('gist', 'tell', 'obj', 'obj:literature', 0.5, 0), ('gist', 'tell', 'obj', 'obj:literary_genre', 0.5, 0), ('gist', 'tell', 'obj', 'obj:edition', 0.5, 0),
  ('gist', 'tell', 'obj', 'obj:film', 0.5, 0), ('gist', 'tell', 'obj', 'obj:cinema', 0.5, 0), ('gist', 'tell', 'obj', 'obj:text', 0.5, 0), ('gist', 'tell', 'obj', 'word:видео', 0.5, 0),
  ('gist', 'tell', 'ref', 'ref:*', 0, 1), ('gist', 'tell', 'ref', 'ref:text', 0.6, 0),
  ('gist', 'tell', 'act', 'verb:запомнить', 0.6, 0), ('gist', 'tell', 'act', 'verb:прочитать', 0.6, 0), ('gist', 'tell', 'act', 'verb:прочесть', 0.6, 0),
  -- исключение: разбор текста — другое намерение (RitaTextEntities, «Разбери текст: …»), каркасы конкурируют весом
  ('gist', 'tell', 'act', 'verb:разобрать', -3, 0), ('gist', 'tell', 'act', 'verb:разбирать', -3, 0),
  ('gist', 'hero', 'q', 'q:who', 1, 0), ('gist', 'hero', 'obj', 'obj:literary_hero', 1, 0), ('gist', 'hero', 'obj', 'obj:personage', 1, 0), ('gist', 'hero', 'ref', 'ref:*', 0, 1),
  ('gist', 'where', 'q', 'q:where', 1.2, 1), ('gist', 'where', 'ref', 'ref:*', 0, 1),
  ('gist', 'why', 'q', 'q:why', 1.2, 1), ('gist', 'why', 'obj', 'word:цель', 0.5, 0), ('gist', 'why', 'ref', 'ref:*', 0, 1),
  ('gist', 'end', 'act', 'verb:кончиться', 1.2, 0), ('gist', 'end', 'act', 'verb:закончиться', 1.2, 0), ('gist', 'end', 'act', 'verb:кончаться', 1.2, 0),
  ('gist', 'end', 'obj', 'word:конец', 1.2, 0), ('gist', 'end', 'obj', 'word:финал', 1.2, 0), ('gist', 'end', 'ref', 'ref:*', 0, 1),
  ('gist', 'lesson', 'obj', 'obj:conclusion', 1.2, 0), ('gist', 'lesson', 'obj', 'word:мораль', 1.2, 0), ('gist', 'lesson', 'obj', 'word:смысл', 1.2, 0), ('gist', 'lesson', 'act', 'verb:учить', 0.6, 0), ('gist', 'lesson', 'ref', 'ref:*', 0, 1),
  ('gist', 'what', 'q', 'q:what', 0.6, 0), ('gist', 'what', 'act', 'act:make_things', 0.6, 0), ('gist', 'what', 'act', 'verb:делать', 0.6, 0), ('gist', 'what', 'act', 'verb:сделать', 0.6, 0), ('gist', 'what', 'ref', 'ref:*', 0, 1);
DELETE FROM rita_order WHERE version = 1 AND tbl IN ('gist.intent', 'gist.work', 'gist.size', 'gist.unit', 'gist.pron', 'word.purpose', 'intent.q', 'name.marker', 'verb.object_control', 'gist.frame');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('intent.q', 1, 1, 'кто', 'q:who', 'вопросительное слово → искомая роль'), ('intent.q', 1, 2, 'куда', 'q:where', NULL), ('intent.q', 1, 3, 'где', 'q:where', NULL),
  ('intent.q', 1, 4, 'откуда', 'q:where', NULL), ('intent.q', 1, 5, 'зачем', 'q:why', NULL), ('intent.q', 1, 6, 'почему', 'q:why', NULL),
  ('intent.q', 1, 7, 'что', 'q:what', NULL), ('intent.q', 1, 8, 'о чём', 'q:about', 'оборот — до разбора на слова'), ('intent.q', 1, 9, 'о чем', 'q:about', NULL), ('intent.q', 1, 10, 'про что', 'q:about', NULL),
  ('gist.work', 1, 1, 'книга', 'book', 'вид произведения — для записи; узнавание — через понятие'), ('gist.work', 1, 2, 'роман', 'book', NULL), ('gist.work', 1, 3, 'повесть', 'book', NULL),
  ('gist.work', 1, 4, 'рассказ', 'book', NULL), ('gist.work', 1, 5, 'сказка', 'book', NULL), ('gist.work', 1, 6, 'фильм', 'film', NULL),
  ('gist.work', 1, 7, 'кино', 'film', NULL), ('gist.work', 1, 8, 'видео', 'video', NULL), ('gist.work', 1, 9, 'ролик', 'video', NULL),
  ('gist.work', 1, 10, 'статья', 'text', NULL), ('gist.work', 1, 11, 'история', 'text', NULL),
  ('gist.pron', 1, 1, 'она', 'work', 'указание на произведение разговора'), ('gist.pron', 1, 2, 'он', 'work', NULL), ('gist.pron', 1, 3, 'оно', 'work', NULL),
  ('gist.pron', 1, 4, 'там', 'work', NULL), ('gist.pron', 1, 5, 'этот', 'work', NULL), ('gist.pron', 1, 6, 'её', 'work', NULL), ('gist.pron', 1, 7, 'его', 'work', NULL),
  ('gist.size', 1, 1, 'коротко', '3', NULL), ('gist.size', 1, 2, 'кратко', '3', NULL), ('gist.size', 1, 3, 'вкратце', '3', NULL),
  ('gist.size', 1, 4, 'подробно', '8', NULL), ('gist.size', 1, 5, 'подробнее', '8', NULL),
  ('gist.unit', 1, 1, 'предложен', 'sentences', '«в 4 предложениях» — объём'),
  ('verb.object_control', 1, 1, 'просить', 'object', 'деятель зависимого инфинитива — дополнение: «попросила кошку поймать»'), ('verb.object_control', 1, 2, 'попросить', 'object', NULL),
  ('verb.object_control', 1, 3, 'научить', 'object', NULL), ('verb.object_control', 1, 4, 'учить', 'object', NULL), ('verb.object_control', 1, 5, 'заставить', 'object', NULL),
  ('verb.object_control', 1, 6, 'велеть', 'object', NULL), ('verb.object_control', 1, 7, 'приказать', 'object', NULL), ('verb.object_control', 1, 8, 'разрешить', 'object', NULL),
  ('verb.object_control', 1, 9, 'помочь', 'object', NULL), ('verb.object_control', 1, 10, 'позвать', 'object', NULL), ('verb.object_control', 1, 11, 'послать', 'object', NULL),
  ('verb.object_control', 1, 12, 'уговорить', 'object', NULL), ('verb.object_control', 1, 13, 'убедить', 'object', NULL), ('verb.object_control', 1, 14, 'убеждать', 'object', NULL),
  ('verb.object_control', 1, 15, 'отправить', 'object', NULL), ('verb.object_control', 1, 16, 'пригласить', 'object', NULL), ('verb.object_control', 1, 17, 'запретить', 'object', NULL),
  ('gist.frame', 1, 1, 'obj:time', 'frame', 'время — рамка рассказа, не тема'), ('gist.frame', 1, 2, 'obj:interval', 'frame', NULL),
  ('gist.frame', 1, 3, 'obj:century', 'frame', NULL), ('gist.frame', 1, 6, 'век', 'frame', 'слово без понятия'), ('gist.frame', 1, 7, 'год', 'frame', NULL), ('gist.frame', 1, 8, 'столетие', 'frame', NULL), ('gist.frame', 1, 9, 'эра', 'frame', NULL), ('gist.frame', 1, 4, 'obj:unit', 'frame', 'единица меры'), ('gist.frame', 1, 5, 'obj:measure_unit', 'frame', NULL),
  ('name.marker', 1, 1, 'имя', 'name', '«человек по имени Фалес» — деятель Фалес'), ('name.marker', 1, 2, 'прозвище', 'name', NULL), ('name.marker', 1, 3, 'фамилия', 'name', NULL),
  ('word.purpose', 1, 1, 'чтобы', 'goal', 'придаточное цели: действие — цель предыдущего'), ('word.purpose', 1, 2, 'чтоб', 'goal', NULL);
-- Правила, выведенные из работы внимания над базой смысла (D-295r, спецификация 54: веса → правила): сколько раз внимание
-- восстанавливало скрытую роль и сколько раз выбор совпал с простым правилом. Доля совпадений высока — правило
-- применяется само, без внимания (дёшево и объяснимо); низка — нужна модель.
CREATE TABLE IF NOT EXISTS rita_gist_rule (
  id       VARCHAR(40) PRIMARY KEY,   -- agent.prev — пустой деятель = деятель предыдущего факта
  tries    INTEGER NOT NULL,
  hits     INTEGER NOT NULL,
  active   INTEGER NOT NULL DEFAULT 0,
  note_ru  TEXT NOT NULL
);

-- Падежная грамматика ролей (Fillmore 1968, «The case for case»; для русского — Апресян, Падучева): роль участника факта
-- по предлогу и падежу. Предлог многозначен — кандидатов несколько, выбирает признак существительного (kind):
-- time — рамка времени (gist.frame), person — имя или живое, source — слово источника сведений (gist.source_word), '' — любое.
-- Падеж существительного неоднозначен («Ивана» — род. или вин.) — берётся тот, при котором у предлога есть строка.
CREATE TABLE IF NOT EXISTS rita_case_role (
  prep     VARCHAR(16) NOT NULL,      -- '' — без предлога
  gram     VARCHAR(8) NOT NULL,       -- acc gen dat ins prep loc
  kind     VARCHAR(10) NOT NULL DEFAULT '',
  role     VARCHAR(12) NOT NULL,      -- patient recipient instrument place dir from path time source with topic purpose cause of against without
  n        INTEGER NOT NULL DEFAULT 1, -- порядок проверки: сначала строки с признаком
  PRIMARY KEY (prep, gram, kind)
);
DELETE FROM rita_case_role WHERE 1 = 1;
REPLACE INTO rita_case_role (prep, gram, kind, role, n) VALUES
  ('', 'acc', '', 'patient', 9), ('', 'gen', '', 'of', 9), ('', 'dat', '', 'recipient', 9), ('', 'ins', 'time', 'time', 1), ('', 'ins', '', 'instrument', 9),
  ('в', 'acc', 'time', 'time', 1), ('в', 'acc', '', 'dir', 9), ('в', 'prep', 'time', 'time', 1), ('в', 'prep', '', 'place', 9), ('в', 'loc', '', 'place', 9),
  ('во', 'acc', '', 'dir', 9), ('во', 'prep', '', 'place', 9),
  ('на', 'acc', 'time', 'time', 1), ('на', 'acc', '', 'dir', 9), ('на', 'prep', '', 'place', 9), ('на', 'loc', '', 'place', 9),
  ('из', 'gen', '', 'from', 9), ('изо', 'gen', '', 'from', 9), ('от', 'gen', '', 'from', 9), ('с', 'gen', 'time', 'time', 1), ('с', 'gen', '', 'from', 9),
  ('со', 'gen', '', 'from', 9), ('с', 'ins', '', 'with', 9), ('со', 'ins', '', 'with', 9),
  ('к', 'dat', '', 'dir', 9), ('ко', 'dat', '', 'dir', 9), ('до', 'gen', 'time', 'time', 1), ('до', 'gen', '', 'dir', 9),
  ('у', 'gen', '', 'place', 9), ('около', 'gen', '', 'place', 9), ('возле', 'gen', '', 'place', 9), ('среди', 'gen', '', 'place', 9), ('вокруг', 'gen', '', 'path', 9),
  ('через', 'acc', 'time', 'time', 1), ('через', 'acc', '', 'path', 9), ('сквозь', 'acc', '', 'path', 9), ('вдоль', 'gen', '', 'path', 9),
  ('по', 'dat', 'source', 'source', 1), ('по', 'dat', 'person', 'source', 2), ('по', 'dat', '', 'path', 9), ('согласно', 'dat', '', 'source', 9),
  ('о', 'prep', '', 'topic', 9), ('об', 'prep', '', 'topic', 9), ('обо', 'prep', '', 'topic', 9), ('про', 'acc', '', 'topic', 9),
  ('для', 'gen', '', 'purpose', 9), ('ради', 'gen', '', 'purpose', 9), ('из-за', 'gen', '', 'cause', 9), ('благодаря', 'dat', '', 'cause', 9), ('от', 'gen', 'cause', 'cause', 3),
  ('за', 'ins', '', 'purpose', 5), ('за', 'acc', 'time', 'time', 1), ('за', 'acc', '', 'dir', 9),
  ('под', 'ins', '', 'place', 9), ('над', 'ins', '', 'topic', 5), ('перед', 'ins', 'time', 'time', 1), ('перед', 'ins', '', 'place', 9), ('между', 'ins', '', 'place', 9),
  ('после', 'gen', '', 'time', 9), ('во время', 'gen', '', 'time', 9), ('при', 'prep', '', 'time', 9), ('против', 'gen', '', 'against', 9),
  ('без', 'gen', '', 'without', 9), ('кроме', 'gen', '', 'without', 9), ('вместо', 'gen', '', 'without', 9);
DELETE FROM rita_order WHERE version = 1 AND tbl = 'gist.source_word';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('gist.source_word', 1, 1, 'предание', 'source', '«по преданию» — источник сведений, а не путь'), ('gist.source_word', 1, 2, 'легенда', 'source', NULL),
  ('gist.source_word', 1, 3, 'слово', 'source', '«по словам»'), ('gist.source_word', 1, 4, 'мнение', 'source', NULL), ('gist.source_word', 1, 5, 'данные', 'source', NULL),
  ('gist.source_word', 1, 6, 'сведения', 'source', NULL), ('gist.source_word', 1, 7, 'рассказ', 'source', NULL), ('gist.source_word', 1, 8, 'свидетельство', 'source', NULL),
  ('gist.source_word', 1, 9, 'источник', 'source', NULL), ('gist.source_word', 1, 10, 'летопись', 'source', NULL), ('gist.source_word', 1, 11, 'традиция', 'source', NULL);

-- Выученная поправка весов каркасов намерений (RitaIntentCode::learn, D-295r): нейросетевой элемент внутри системы правил.
-- Уточнение «Ты хочешь X или Y?» и ответ человека — пример с меткой; веса осей кода, совпавших с выбранным каркасом,
-- растут, с отвергнутым — убывают (правило перцептрона, Розенблатт 1958). Исходные веса каркаса не меняются — поправка
-- отдельно, видна и откатывается удалением строк.
CREATE TABLE IF NOT EXISTS rita_intent_learn (
  domain   VARCHAR(20) NOT NULL,
  intent   VARCHAR(20) NOT NULL,
  axis     VARCHAR(10) NOT NULL,
  val      VARCHAR(60) NOT NULL,
  dw       REAL NOT NULL,
  seen     INTEGER NOT NULL DEFAULT 1,
  PRIMARY KEY (domain, intent, axis, val)
);
DELETE FROM rita_order WHERE version = 1 AND tbl IN ('gist.and', 'intent.name');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('gist.and', 1, 1, ' и ', 'and', 'несколько просьб в одной реплике: «перескажи коротко и скажи, кто герой»'), ('gist.and', 1, 2, ' а также ', 'and', NULL),
  ('gist.and', 1, 3, ', а ', 'and', NULL), ('gist.and', 1, 4, ' потом ', 'and', NULL), ('gist.and', 1, 5, ' ещё ', 'and', NULL),
  ('intent.name', 1, 1, 'tell', 'пересказать', 'название намерения для уточняющего вопроса'), ('intent.name', 1, 2, 'hero', 'назвать героя', NULL),
  ('intent.name', 1, 3, 'where', 'сказать, где это было', NULL), ('intent.name', 1, 4, 'why', 'сказать, зачем', NULL),
  ('intent.name', 1, 5, 'end', 'сказать, чем кончилось', NULL), ('intent.name', 1, 6, 'lesson', 'сказать вывод', NULL), ('intent.name', 1, 7, 'what', 'перечислить, что делал герой', NULL);

-- Вид произведения без названия («книга», «история») при вопросе «почему» — вопрос о мире, а не о произведении (E-81):
-- «Почему книга переводится на другой язык?» отвечает картина мира; «Кто главный герой книги?» — уточнить произведение.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'gist.kind_world';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('gist.kind_world', 1, 1, 'why', 'world', 'почему X …: событие картины мира, а не вопрос о сюжете');

-- Слова, требующие дательного падежа (П-156, E-82): при них многозначная форма («авиации» — род. и дат., «такси» —
-- несклоняемое) получает роль дательного, если по порядку падежей дательного нет.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'case.dat_head';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('case.dat_head', 1, 1, 'нужно', 'dat', 'кому нужно'), ('case.dat_head', 1, 2, 'нужный', 'dat', 'кому нужен'),
  ('case.dat_head', 1, 3, 'надо', 'dat', 'кому надо'), ('case.dat_head', 1, 4, 'необходимо', 'dat', 'кому необходимо'),
  ('case.dat_head', 1, 5, 'необходимый', 'dat', 'кому необходим');

