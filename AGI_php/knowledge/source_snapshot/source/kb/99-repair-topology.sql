-- Исполняемые топологические приёмы ремонта, уровень 3 (RitaDesignRepair, f7-1-3; Rita/ai-engineer/07 §2,
-- Rita/ai-engineer/10 §1.2). Таблица книги-приёмов rita_repair_topology (99-eng-knowledge-repair.sql, дорожка k) хранит
-- знание «неправильно → правильно»; здесь лежат настоящие ходы, которые выполняет модуль: каждому виду отказа отвечает
-- одно действие над схемой (подкос, вторая ступень, рёбра, сдвиг от коллизии, винт под шестигранник).
-- Числа норм (углы, отношения, площади рёбер, зазоры, размеры ключа) — строки SQL, в PHP только порядок.

CREATE TABLE IF NOT EXISTS rita_repair_topology_move (
  id           VARCHAR(50)  NOT NULL PRIMARY KEY,
  failure_kind VARCHAR(40)  NOT NULL,
  op_code      VARCHAR(40)  NOT NULL,
  guard_cond   VARCHAR(160) NOT NULL DEFAULT '',
  params_json  TEXT         NOT NULL,
  why_ru       TEXT         NOT NULL,
  source       VARCHAR(80)  NOT NULL
);

REPLACE INTO rita_repair_topology_move
  (id, failure_kind, op_code, guard_cond, params_json, why_ru, source) VALUES
  ('repair3:deflection:add_strut', 'deflection', 'add_strut',
   'deflection_mm > limit_mm AND access_clear',
   '{"member":"strut","direction":"toward_support","angle_deg":45,"min_angle_deg":30,"max_angle_deg":60,"height_span_ratio":0.4,"min_height_mm":50,"min_gain":1.5,"aliases":["excess_bending_deflection","bending_deflection"]}',
   'Прогиб: поставить подкос из точки наибольшего прогиба к опоре под углом к оси — расчётная длина падает, прогиб уменьшается в разы без роста сечения.',
   'Орлов; инженерная практика: промежуточная опора и подкос разгружают изгиб'),
  ('repair3:torque:split_stage', 'torque', 'split_stage',
   'stage_ratio > max_stage_ratio',
   '{"member":"stage","min_stages":2,"max_stage_ratio":6.3,"aliases":["excess_shaft_torque","gear_ratio_exceeded","gear_ratio"]}',
   'Момент или передаточное число: разделить одну ступень передачи на две, чтобы каждая уложилась в допускаемое отношение и поток мощности разошёлся.',
   'Орлов; инженерная практика: большие передаточные отношения делят на ступени'),
  ('repair3:overheat:add_ribs', 'overheat', 'add_ribs',
   'temperature_k > limit_k',
   '{"member":"rib","placement":"along_body","rib_area_m2":0.05,"max_ribs":80,"aliases":["thermal_overheat","temperature"]}',
   'Перегрев: добавить рёбра охлаждения вдоль корпуса — площадь теплоотдачи растёт, температура падает без утолщения стенки.',
   'Орлов; инженерная практика: рёбра повышают поверхность охлаждения'),
  ('repair3:clash:offset_axis', 'clash', 'offset_axis',
   'clash_mm > 0',
   '{"member":"mount","clearance_mm":4,"aliases":["brep_clash","interference"]}',
   'Столкновение узлов в 3D: разнести узлы вдоль свободной оси сопряжения с пересчётом длины соединительного элемента, а не утоньшать их.',
   'Орлов; инженерная практика: узлы раздвигают технологической проставкой'),
  ('repair3:wrench:swap_socket_head', 'wrench', 'swap_socket_head',
   'required_head_mm > available_mm',
   '{"member":"fastener","standard":"ГОСТ 11738-84","aliases":["tool_access_blocked","tool_access"]}',
   'Нет подхода ключом: заменить болт с шестигранной головкой на винт с внутренним шестигранником того же диаметра — размер ключа и обметаемая зона меньше.',
   'Орлов; инженерная практика: винт с внутренним шестигранником уменьшает зону ключа');

-- Размеры ключа под внутренний шестигранник ГОСТ 11738 (винты с цилиндрической головкой и шестигранным углублением).
CREATE TABLE IF NOT EXISTS rita_repair_socket_head (
  thread_mm     DOUBLE      NOT NULL PRIMARY KEY,
  socket_key_mm DOUBLE      NOT NULL,
  head_dia_mm   DOUBLE      NOT NULL,
  standard      VARCHAR(40) NOT NULL,
  source        VARCHAR(80) NOT NULL
);

REPLACE INTO rita_repair_socket_head (thread_mm, socket_key_mm, head_dia_mm, standard, source) VALUES
  (6,  5,  10, 'ГОСТ 11738-84', 'ГОСТ 11738-84: M6 — ключ 5, головка 10'),
  (8,  6,  13, 'ГОСТ 11738-84', 'ГОСТ 11738-84: M8 — ключ 6, головка 13'),
  (10, 8,  16, 'ГОСТ 11738-84', 'ГОСТ 11738-84: M10 — ключ 8, головка 16'),
  (12, 10, 18, 'ГОСТ 11738-84', 'ГОСТ 11738-84: M12 — ключ 10, головка 18'),
  (16, 14, 24, 'ГОСТ 11738-84', 'ГОСТ 11738-84: M16 — ключ 14, головка 24'),
  (20, 17, 30, 'ГОСТ 11738-84', 'ГОСТ 11738-84: M20 — ключ 17, головка 30');

CREATE INDEX IF NOT EXISTS idx_repair_topology_move_pick
  ON rita_repair_topology_move (failure_kind, op_code);
