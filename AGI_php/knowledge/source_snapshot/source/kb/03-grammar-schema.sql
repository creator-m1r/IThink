-- Рита: схема грамматики и смысла (морфология, словообразование, семантика предложения).
-- Здесь только устройство таблиц: слова, правила их построения и смысловые конструкции наполняются отдельными
-- SQL-файлами (данные — REPLACE INTO). Совместимо с MySQL и SQLite: ключи VARCHAR, без AUTO_INCREMENT и вторичных
-- индексов. Таблицы читает ядро JavaScript (Rita/js/), PHP-алгоритмы (Rita/brain/) кладут в них разбор.

-- Части речи.
CREATE TABLE IF NOT EXISTS rita_pos (
  code     VARCHAR(8) PRIMARY KEY,   -- NOUN ADJ VERB PRON NUM ADV PREP CONJ PART INTJ
  title_ru VARCHAR(60) NOT NULL
);

-- Грамматические категории.
CREATE TABLE IF NOT EXISTS rita_grammeme (
  code     VARCHAR(20) PRIMARY KEY,  -- case number gender person tense aspect animacy degree voice
  title_ru VARCHAR(40) NOT NULL
);

-- Парадигмы словоизменения (типы склонения/спряжения).
CREATE TABLE IF NOT EXISTS rita_paradigm (
  id       VARCHAR(20) PRIMARY KEY,  -- noun_m noun_f noun_n noun_f_soft adj_full adj_short verb1 verb2 num_card num_ord pron_pers indecl …
  pos      VARCHAR(8) NOT NULL,
  title_ru VARCHAR(80) NOT NULL,
  note_ru  TEXT
);

-- Окончания по парадигме и грамматической форме.
CREATE TABLE IF NOT EXISTS rita_ending (
  paradigm VARCHAR(20) NOT NULL,
  gram     VARCHAR(20) NOT NULL,     -- nom_sg gen_sg … prep_pl; глаголы: inf 1s 2s 3s 1p 2p 3p past_m past_f past_n past_pl …
  ending   VARCHAR(12) NOT NULL,
  PRIMARY KEY (paradigm, gram)
);

-- Леммы: начальная форма + грамматические признаки.
CREATE TABLE IF NOT EXISTS rita_lemma (
  lemma    VARCHAR(40) PRIMARY KEY,
  pos      VARCHAR(8) NOT NULL,
  paradigm VARCHAR(20) NOT NULL,
  stem     VARCHAR(40),              -- основа настоящего/обычная основа; пусто — лемма без окончания nom_sg
  stem_past VARCHAR(40),             -- отдельная основа прошедшего времени, если она отличается
  gender   VARCHAR(4),               -- m | f | n
  anim     INTEGER,                  -- 1 — одушевлённое
  aspect   VARCHAR(8),               -- perf | imperf (глагол)
  trans    INTEGER,                  -- 1 — переходный (глагол)
  note_ru  TEXT
);

-- Аффиксы: приставки, суффиксы, постфиксы.
CREATE TABLE IF NOT EXISTS rita_affix (
  affix    VARCHAR(20) PRIMARY KEY,  -- про- от- с- на- … ; -тель -ист -чик …
  kind     VARCHAR(8) NOT NULL,      -- prefix | suffix | postfix
  meaning  VARCHAR(60) NOT NULL,     -- значение / словообразовательная функция
  pos_from VARCHAR(8),               -- от какой части речи
  pos_to   VARCHAR(8),               -- к какой
  model    VARCHAR(20),              -- rita_wf_model.id
  note_ru  TEXT
);

-- Корни.
CREATE TABLE IF NOT EXISTS rita_root (
  root    VARCHAR(20) PRIMARY KEY,   -- чит- сверл- креп- верт- …
  meaning VARCHAR(60) NOT NULL,
  note_ru TEXT
);

-- Способы словообразования.
CREATE TABLE IF NOT EXISTS rita_wf_model (
  id       VARCHAR(20) PRIMARY KEY,  -- suffixal prefixal prefixal-suffixal compound fusion substantivation …
  title_ru VARCHAR(80) NOT NULL,
  rule_ru  TEXT NOT NULL
);

-- Словообразовательные связи.
CREATE TABLE IF NOT EXISTS rita_deriv (
  derived VARCHAR(40) NOT NULL,
  base    VARCHAR(40) NOT NULL,
  affix   VARCHAR(20) NOT NULL,      -- '' при сложении/сращении
  model   VARCHAR(20) NOT NULL,
  PRIMARY KEY (derived, base, affix)
);

-- ── Смысловые конструкции (семантика предложения) ───────────────────────────────────────────────
-- Семантические роли: кто/что делает, над чем, чем, куда, зачем.
CREATE TABLE IF NOT EXISTS rita_role (
  code     VARCHAR(20) PRIMARY KEY,  -- action object param value modifier condition location direction tool material goal
  title_ru VARCHAR(60) NOT NULL
);

-- Конструкции (структуры) предложений: порядок ролей.
CREATE TABLE IF NOT EXISTS rita_pattern (
  id       VARCHAR(20) PRIMARY KEY,  -- imper_create imper_modify question_spec
  title_ru VARCHAR(80) NOT NULL,
  seq      TEXT NOT NULL,            -- роли через запятую: action,object,param,modifier
  note_ru  TEXT
);

-- Фрейм команды: семантическая роль → слот команды (смысл каждой команды).
CREATE TABLE IF NOT EXISTS rita_frame (
  command VARCHAR(20) NOT NULL,      -- rita_command.name
  role    VARCHAR(20) NOT NULL,      -- rita_role.code
  slot    VARCHAR(20) NOT NULL,      -- rita_slot.slot
  w       REAL NOT NULL DEFAULT 1,
  PRIMARY KEY (command, role, slot)
);

-- Подсказки ролей: понятие Риты (cmd:/part:/cue:/prep:/dir:/lay:/flag:) → роль.
CREATE TABLE IF NOT EXISTS rita_role_hint (
  concept VARCHAR(40) NOT NULL,      -- cmd:create part:стол cue:diameter prep:on dir:top …
  role    VARCHAR(20) NOT NULL,      -- rita_role.code
  w       REAL NOT NULL DEFAULT 1,
  PRIMARY KEY (concept, role)
);
