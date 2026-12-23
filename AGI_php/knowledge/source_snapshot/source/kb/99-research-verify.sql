-- Сверка найденного (Rita/ai-engineer/37 §3, Ф10-L3, f10-3-1): носители сверки утверждений исследовательского
-- контура с картиной мира, расчётом, независимыми источниками и нормами. Конфликт не усредняется: обе версии
-- сохраняются с причинами (как RitaEntityModelBuilder, 30 §7). Слова, нормы, причины и пороги — строки данных
-- rita_order; в PHP только порядок работы. Идемпотентно для SQLite и MySQL: CREATE TABLE IF NOT EXISTS и REPLACE INTO.

-- Порядковые словари сверки: код, порог и русская причина — данные.
DELETE FROM rita_order WHERE version = 1 AND tbl IN
  ('research.verify.rel', 'research.verify.param', 'research.verify.derived', 'research.verify.default',
   'research.verify.note', 'research.verify.verdict', 'research.verify.shelf', 'research.verify.phrase');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  -- Предикат утверждения → связь картины мира (сверка с родовым знанием). Предикат — ключ, связь — dir.
  ('research.verify.rel', 1, 10, 'is_a', 'is_a', 'утверждение о роде: вид принадлежит роду'),
  ('research.verify.rel', 1, 20, 'genus', 'is_a', 'утверждение о роде словами картины мира'),
  ('research.verify.rel', 1, 30, 'kind', 'is_a', 'разновидность сущности'),
  ('research.verify.rel', 1, 40, 'class', 'is_a', 'класс сущности'),
  ('research.verify.rel', 1, 50, 'type', 'is_a', 'тип сущности'),
  -- Предикат утверждения → параметр rita_measure (сверка числом картины мира); прямое совпадение — запасной путь.
  ('research.verify.param', 1, 10, 'boiling_temperature', 'boiling_point', 'температура кипения — синоним параметра картины мира'),
  ('research.verify.param', 1, 20, 'melting_temperature', 'melting_point', 'температура плавления — синоним параметра картины мира'),
  -- Виды утверждений, происхождение которых — собственный расчёт Риты (с ними сверяется находка).
  ('research.verify.derived', 1, 10, 'derived', 'derived', 'значение выведено или рассчитано Ритой'),
  ('research.verify.derived', 1, 20, 'computed', 'computed', 'значение посчитано алгоритмом'),
  -- Пороги сверки: допустимое относительное расхождение.
  ('research.verify.default', 1, 10, 'world_tolerance', '0.01', 'допустимое относительное расхождение с картиной мира'),
  ('research.verify.default', 1, 20, 'calc_tolerance', '0.05', 'допустимое относительное расхождение с собственным расчётом'),
  ('research.verify.default', 1, 30, 'norm_tolerance', '0.0', 'допустимое относительное превышение границы нормы'),
  -- Срок годности знаний, зависящих от времени (f10-3-2): вид утверждения → сколько суток оно годно.
  -- Нет вида в словаре — знание не зависит от времени и не стареет. Виды и числа — данные, в PHP только порядок.
  ('research.verify.shelf', 1,  10, 'price',            '30',   'цена и тариф устаревают быстро'),
  ('research.verify.shelf', 1,  20, 'availability',     '30',   'наличие изделия меняется со дня на день'),
  ('research.verify.shelf', 1,  30, 'schedule',         '7',    'расписание и график меняются каждую неделю'),
  ('research.verify.shelf', 1,  40, 'software_version', '90',   'версия программы обновляется раз в квартал'),
  ('research.verify.shelf', 1,  50, 'catalog',          '180',  'каталог изделий изготовитель обновляет дважды в год'),
  ('research.verify.shelf', 1,  60, 'norm',             '1825', 'версия нормы меняется редко, но меняется'),
  -- Устаревшее знание произносится не увереннее слова с этим порогом (f10-3-2): свежесть входит в уверенность.
  ('research.verify.default', 1, 40, 'stale_cap', '0.59', 'устаревшее знание произносится не увереннее «возможно»'),
  -- Калибровка слов уверенности (f10-3-4): доля верных среди «почти уверена» не ниже порога, набор — не короче.
  ('research.verify.default', 1, 50, 'calibration_min', '0.9', 'доля верных среди уверенных ответов — не ниже порога'),
  ('research.verify.default', 1, 60, 'calibration_min_n', '8', 'наименьший достаточный размер набора уверенных ответов'),
  -- Фраза уверенности с числом процентов: подстановки {pct} и {say} делает порядок работы.
  ('research.verify.phrase', 1, 10, 'confidence', 'уверена на {pct} % — {say}', 'как произносится уверенность: число и слово'),
  -- Причины конфликта: код — ключ, русская фраза — note_ru. Обе версии и причина рядом, ничего не стирается.
  ('research.verify.note', 1, 10, 'world.genus', 'родовое знание картины мира', 'найденное противоречит родовому знанию картины мира: у сущности в картине мира другой род'),
  ('research.verify.note', 1, 20, 'world.measure', 'запись картины мира', 'найденное число расходится с записью картины мира о той же величине'),
  ('research.verify.note', 1, 30, 'calc.value', 'собственный расчёт', 'найденное число расходится с собственным расчётом Риты по той же величине'),
  ('research.verify.note', 1, 40, 'source.disagree', 'независимые источники', 'независимые источники расходятся между собой: одни подтверждают, другие опровергают'),
  ('research.verify.note', 1, 50, 'norm.bounds', 'границы нормы', 'найденное значение выходит за границы нормы'),
  -- Итог сверки утверждения: код — ключ, подпись — dir, пояснение — note_ru.
  ('research.verify.verdict', 1, 10, 'confirmed', 'подтверждено', 'нет конфликтов, независимые источники подтверждают'),
  ('research.verify.verdict', 1, 20, 'conflict', 'конфликт', 'найденное расходится с картиной мира, расчётом или нормой — обе версии сохранены'),
  ('research.verify.verdict', 1, 30, 'refuted', 'опровергнуто', 'независимые свидетельства противоречат утверждению'),
  ('research.verify.verdict', 1, 40, 'insufficient', 'недостаточно данных', 'свидетельств мало, конфликтов не найдено'),
  ('research.verify.verdict', 1, 50, 'unknown', 'неизвестно', 'сверить не с чем: нет записи, расчёта или нормы');

-- Конфликт сверки утверждения (37 §3, 30 §7): вид, обе версии и причина. Усреднение запрещено, строка неизменна.
CREATE TABLE IF NOT EXISTS rita_research_conflict (
  id        VARCHAR(40)  NOT NULL PRIMARY KEY,
  gap_id    VARCHAR(40)  NOT NULL DEFAULT '',
  claim_id  VARCHAR(40)  NOT NULL DEFAULT '',
  kind      VARCHAR(24)  NOT NULL,
  subject   VARCHAR(120) NOT NULL DEFAULT '',
  param     VARCHAR(60)  NOT NULL DEFAULT '',
  value_a   VARCHAR(200) NOT NULL DEFAULT '',
  value_b   VARCHAR(200) NOT NULL DEFAULT '',
  unit      VARCHAR(20)  NOT NULL DEFAULT '',
  why_code  VARCHAR(40)  NOT NULL DEFAULT '',
  proof     TEXT         NOT NULL,
  at        VARCHAR(32)  NOT NULL,
  source    VARCHAR(80)  NOT NULL
);

-- Журнал сверки (append-only): итог утверждения по каждой стороне и время. Не переписывается.
-- s и c — двумерная уверенность (RitaEpistemicCalib, f10-3-2); say — код слова уверенности rita_confidence_say;
-- fresh — срок годности знания (fresh | stale | none). Строки только добавляются.
CREATE TABLE IF NOT EXISTS rita_research_verify_run (
  id         VARCHAR(40)  NOT NULL PRIMARY KEY,
  gap_id     VARCHAR(40)  NOT NULL DEFAULT '',
  claim_id   VARCHAR(40)  NOT NULL,
  verdict    VARCHAR(24)  NOT NULL,
  world      VARCHAR(16)  NOT NULL,
  calc       VARCHAR(16)  NOT NULL,
  sources    VARCHAR(24)  NOT NULL,
  norms      VARCHAR(16)  NOT NULL,
  conflicts  INTEGER      NOT NULL DEFAULT 0,
  s          DOUBLE       NOT NULL DEFAULT 0,
  c          DOUBLE       NOT NULL DEFAULT 0,
  say        VARCHAR(24)  NOT NULL DEFAULT '',
  fresh      VARCHAR(12)  NOT NULL DEFAULT '',
  at         VARCHAR(32)  NOT NULL,
  source     VARCHAR(80)  NOT NULL
);

-- Норма исследовательского контура (37 §3): границы величины с ссылкой на документ (ГОСТ, СП, справочник).
-- Числа — строки данных и требуют независимой сверки (D-b31). Минимум и максимум могут быть пустыми (одна сторона).
CREATE TABLE IF NOT EXISTS rita_research_norm (
  id          VARCHAR(80)  NOT NULL PRIMARY KEY,
  subject_ref VARCHAR(60)  NOT NULL,
  param       VARCHAR(60)  NOT NULL,
  min_value   DOUBLE,
  max_value   DOUBLE,
  unit        VARCHAR(20)  NOT NULL DEFAULT '',
  title_ru    VARCHAR(160) NOT NULL DEFAULT '',
  doc_ref     VARCHAR(120) NOT NULL DEFAULT '',
  source      VARCHAR(160) NOT NULL
);
REPLACE INTO rita_research_norm (id, subject_ref, param, min_value, max_value, unit, title_ru, doc_ref, source) VALUES
  ('norm:mat45_bending', 'mat:45', 'allowable_bending_stress', NULL, 203.3, 'MPa', 'сталь 45: допускаемое напряжение при изгибе', 'ГОСТ 25.504-82', 'research-verify'),
  ('norm:mat45_torsion', 'mat:45', 'allowable_torsion_stress', NULL, 117.3, 'MPa', 'сталь 45: допускаемое напряжение при кручении', 'ГОСТ 25.504-82', 'research-verify');

-- Слова уверенности (37 §3, f10-3-2): мера согласия × полнота свидетельств (s · c) переводится в слово речи.
-- Порог min_score — нижняя граница уверенности для слова; слова и числа — данные, в PHP только порядок выбора.
CREATE TABLE IF NOT EXISTS rita_confidence_say (
  code      VARCHAR(24) NOT NULL PRIMARY KEY,
  n         INTEGER     NOT NULL,
  min_score DOUBLE      NOT NULL,
  say       VARCHAR(80) NOT NULL,
  note_ru   TEXT
);
REPLACE INTO rita_confidence_say (code, n, min_score, say, note_ru) VALUES
  ('almost_sure', 10, 0.9, 'почти уверена', 'сила и полнота свидетельств почти полны'),
  ('probable',    20, 0.6, 'вероятно',      'скорее верно, чем нет'),
  ('possible',    30, 0.3, 'возможно',      'основания есть, но слабые'),
  ('guess',       40, 0.0, 'есть версия',   'только догадка, свидетельств почти нет');

-- Срок годности знания, зависящего от времени (37 §3, f10-3-2): дата получения, срок по виду и состояние.
-- Самопроверка свежести: valid_until = получено + срок; после — знание устарело и требует новой находки.
-- Строка переписывается (REPLACE INTO) при повторной сверке: у одного утверждения один срок.
CREATE TABLE IF NOT EXISTS rita_research_shelf (
  claim_id    VARCHAR(40) NOT NULL PRIMARY KEY,
  kind        VARCHAR(40) NOT NULL,
  ttl_days    INTEGER     NOT NULL,
  obtained_at VARCHAR(32) NOT NULL,
  valid_until VARCHAR(32) NOT NULL,
  status      VARCHAR(12) NOT NULL,
  checked_at  VARCHAR(32) NOT NULL,
  source      VARCHAR(80) NOT NULL
);

-- Журнал калибровки слов уверенности (37 §4, f10-3-4): прогон набора фикстур и доля верных среди уверенных.
-- Append-only: каждая проверка калибровки оставляет строку с числом ответов, порогом и итогом. Строка неизменна.
CREATE TABLE IF NOT EXISTS rita_research_calibration (
  id                VARCHAR(40) NOT NULL PRIMARY KEY,
  fixture           VARCHAR(120) NOT NULL DEFAULT '',
  total             INTEGER     NOT NULL DEFAULT 0,
  confident_n       INTEGER     NOT NULL DEFAULT 0,
  confident_correct INTEGER     NOT NULL DEFAULT 0,
  precision         DOUBLE      NOT NULL DEFAULT 0,
  threshold         DOUBLE      NOT NULL DEFAULT 0,
  min_n             INTEGER     NOT NULL DEFAULT 0,
  passes            INTEGER     NOT NULL DEFAULT 0,
  at                VARCHAR(32) NOT NULL,
  source            VARCHAR(80) NOT NULL
);

-- ── Временная база сеанса (П-246, 37 §3, Ф10-L3, f10-3-3) ────────────────────────────────────────────────────
-- Найденное живёт в сеансе, повторный вопрос отвечается из базы без нового поиска, а в постоянную память переносит
-- уполномоченный супервизор по пакету. Слова, состояния и умолчания — строки данных rita_order, в PHP только порядок.

DELETE FROM rita_order WHERE version = 1 AND tbl IN ('research.memory.status', 'research.memory.default');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  -- Состояние записи сеанса: найдено в этом сеансе, подтверждено или отвергнуто супервизором. Ключ — код, dir — подпись.
  ('research.memory.status', 1, 10, 'session',   'в сеансе',    'найдено в этом сеансе, в постоянную память не перенесено'),
  ('research.memory.status', 1, 20, 'confirmed', 'подтверждено', 'супервизор подтвердил запись — её можно переносить'),
  ('research.memory.status', 1, 30, 'rejected',  'отвергнуто',  'супервизор отверг запись — переносу не подлежит'),
  -- Умолчание временной базы: время жизни записи сеанса (0 — без срока).
  ('research.memory.default', 1, 10, 'ttl_s', '3600', 'время жизни записи сеанса, секунды; 0 — без срока');

-- Запись временной базы сеанса (П-246): кадр вопроса, главное утверждение, источники, уверенность и состояние.
-- Ключ — сеанс и отпечаток кадра вопроса: тот же вопрос в том же сеансе даёт готовый ответ без нового поиска.
-- Строка переписывается (REPLACE INTO) при новой находке по тому же вопросу в том же сеансе.
CREATE TABLE IF NOT EXISTS rita_research_session (
  session_id      VARCHAR(40)  NOT NULL,
  question_key    VARCHAR(40)  NOT NULL,
  subject         VARCHAR(120) NOT NULL DEFAULT '',
  question        VARCHAR(400) NOT NULL DEFAULT '',
  gap_id          VARCHAR(40)  NOT NULL DEFAULT '',
  main_claim_id   VARCHAR(40)  NOT NULL DEFAULT '',
  main_text       TEXT         NOT NULL,
  confidence      DOUBLE       NOT NULL DEFAULT 0,
  say             VARCHAR(24)  NOT NULL DEFAULT '',
  answer_json     TEXT         NOT NULL,
  sources_json    TEXT         NOT NULL,
  candidates_json TEXT         NOT NULL,
  status          VARCHAR(16)  NOT NULL,
  hits            INTEGER      NOT NULL DEFAULT 0,
  valid_until     VARCHAR(32)  NOT NULL DEFAULT '',
  at              VARCHAR(32)  NOT NULL,
  source          VARCHAR(80)  NOT NULL,
  PRIMARY KEY (session_id, question_key)
);

-- Журнал обращений к временной базе (append-only): повторный вопрос отвечен из сеанса (hit=1) или потребовал
-- нового поиска (hit=0). Строки только добавляются — история сеанса не переписывается.
CREATE TABLE IF NOT EXISTS rita_research_recall (
  id           VARCHAR(40) NOT NULL PRIMARY KEY,
  session_id   VARCHAR(40) NOT NULL,
  question_key VARCHAR(40) NOT NULL,
  gap_id       VARCHAR(40) NOT NULL DEFAULT '',
  hit          INTEGER     NOT NULL DEFAULT 0,
  at           VARCHAR(32) NOT NULL,
  source       VARCHAR(80) NOT NULL
);

-- Журнал пакетов на перенос супервизору (append-only): сам пакет, готовность, обозримость и действие. Перенос в
-- постоянную память не выполняется: проверяемого контекста полномочий постоянного слоя нет — пакет для проверки
-- человеком или Claude (как RitaCandidateStore, док. 79). Строка неизменна.
CREATE TABLE IF NOT EXISTS rita_research_transfer (
  id           VARCHAR(40) NOT NULL PRIMARY KEY,
  session_id   VARCHAR(40) NOT NULL,
  question_key VARCHAR(40) NOT NULL DEFAULT '',
  action       VARCHAR(24) NOT NULL,
  ready        INTEGER     NOT NULL DEFAULT 0,
  reviewable   INTEGER     NOT NULL DEFAULT 1,
  package_json TEXT        NOT NULL,
  actor        VARCHAR(80) NOT NULL DEFAULT '',
  at           VARCHAR(32) NOT NULL,
  source       VARCHAR(80) NOT NULL
);
