-- Компетенция «Программирование» (code.program, Rita/docs/48-COMPETENCES.md, D-267v). Область памяти — таблицы rc_code_*:
-- картина программирования (сущности и связи), языки и их синтаксис, алгоритмы и структуры данных в языке сущностей,
-- архитектуры с частями-шаблонами, словарь понимания, правила плана, опыт проверок.
-- Один SQL для MySQL и SQLite.

-- C1. Сущность программирования: конструкция языка, структура данных, семейство алгоритмов, архитектурное понятие.
CREATE TABLE IF NOT EXISTS rc_code_entity (
  id       VARCHAR(40) PRIMARY KEY,    -- c:loop, c:stack, c:sort, c:layer.repository
  kind     VARCHAR(16) NOT NULL,       -- construct | data | algorithm | family | architecture | principle | type
  name_ru  VARCHAR(80) NOT NULL,
  form     VARCHAR(200) NOT NULL DEFAULT '',  -- как сущность пишется в языке сущностей: while c { … }
  about_ru TEXT NOT NULL
);

-- C2. Связи картины программирования: is_a, has_part, uses, implements, needs, prefers.
CREATE TABLE IF NOT EXISTS rc_code_rel (
  subj  VARCHAR(40) NOT NULL,
  rel   VARCHAR(16) NOT NULL,
  obj   VARCHAR(40) NOT NULL,
  note  VARCHAR(200),
  PRIMARY KEY (subj, rel, obj)
);

-- C3. Язык программирования: устройство (блоки отступом или скобками, знак переменной, конец оператора …) и проверки.
CREATE TABLE IF NOT EXISTS rc_code_lang (
  id         VARCHAR(12) PRIMARY KEY,  -- python | javascript | php
  title      VARCHAR(40) NOT NULL,
  ext        VARCHAR(8) NOT NULL,
  block      VARCHAR(8) NOT NULL,      -- indent | brace
  indent     VARCHAR(8) NOT NULL,
  var_sigil  VARCHAR(2) NOT NULL DEFAULT '',
  stmt_end   VARCHAR(2) NOT NULL DEFAULT '',
  self_name  VARCHAR(8) NOT NULL,      -- self | this | $this
  member     VARCHAR(4) NOT NULL,      -- . | ->
  static_sep VARCHAR(4) NOT NULL,      -- . | ::
  declare    VARCHAR(8) NOT NULL DEFAULT '',  -- let — объявление переменной при первом присваивании
  check_cmd  VARCHAR(120) NOT NULL,    -- проверка синтаксиса файла: {file}
  test_cmd   VARCHAR(120) NOT NULL,    -- запуск тестов проекта из его папки
  run_cmd    VARCHAR(120) NOT NULL,    -- запуск программы: {main}
  case_fn    VARCHAR(8) NOT NULL,      -- имена функций и методов: snake | camel
  case_var   VARCHAR(8) NOT NULL,      -- локальные и поля
  note_ru    TEXT
);

-- C4. Синтаксис конструкций: шаблон строки (или строк) для каждой сущности языка сущностей.
-- Места: {cond} {var} {iter} {from} {to} {name} {params} {ret} {expr} {target} {op} {text} {base} {body}.
CREATE TABLE IF NOT EXISTS rc_code_syntax (
  lang      VARCHAR(12) NOT NULL,
  construct VARCHAR(24) NOT NULL,      -- if elif else end while for_each for_range fn method static ctor class field …
  template  TEXT NOT NULL,
  PRIMARY KEY (lang, construct)
);

-- C5. Операции и встроенные функции: (владелец, имя) → шаблон выражения в языке. {0} — владелец, {1}… — аргументы.
-- owner: list | map | str | num | fn (свободная функция) | op (знак операции). prec — сила связи результата (100 — атом).
CREATE TABLE IF NOT EXISTS rc_code_op (
  lang     VARCHAR(12) NOT NULL,
  owner    VARCHAR(8) NOT NULL,
  name     VARCHAR(20) NOT NULL,
  template VARCHAR(200) NOT NULL,
  prec     INTEGER NOT NULL DEFAULT 100,
  ret      VARCHAR(24) NOT NULL DEFAULT 'any',   -- тип результата: int, bool, str, same, elem, key, val, list<str>, void
  imports  VARCHAR(200),                -- строка подключения: import json
  stmt     INTEGER NOT NULL DEFAULT 0,  -- 1 — только оператором (запись в список, удаление ключа)
  PRIMARY KEY (lang, owner, name)
);

-- C6. Типы: тип языка сущностей → запись в языке (подсказка типа Python, объявление PHP).
CREATE TABLE IF NOT EXISTS rc_code_type (
  lang     VARCHAR(12) NOT NULL,
  type     VARCHAR(12) NOT NULL,       -- int float str bool list map any void
  template VARCHAR(60) NOT NULL,       -- '' — тип не пишется
  PRIMARY KEY (lang, type)
);

-- C7. Запретные имена языка: имя сущности, совпавшее с ключевым словом, получает знак _.
CREATE TABLE IF NOT EXISTS rc_code_reserved (
  lang VARCHAR(12) NOT NULL,
  word VARCHAR(40) NOT NULL,
  kind VARCHAR(8) NOT NULL DEFAULT 'keyword',   -- keyword — нельзя нигде; builtin — нельзя функции и переменной, полю можно
  PRIMARY KEY (lang, word)
);

-- C8. Алгоритм и структура данных: тело в языке сущностей, сложность, объяснение, примеры-тесты.
CREATE TABLE IF NOT EXISTS rc_code_algo (
  id        VARCHAR(40) PRIMARY KEY,   -- binary_search, stack
  kind      VARCHAR(12) NOT NULL,      -- search sort math string dp graph array struct
  entity    VARCHAR(40) NOT NULL,      -- сущность картины: c:binary_search
  title_ru  VARCHAR(80) NOT NULL,
  words     VARCHAR(300) NOT NULL,     -- основы слов просьбы
  complexity VARCHAR(40) NOT NULL DEFAULT '',
  needs     VARCHAR(120) NOT NULL DEFAULT '',  -- другие алгоритмы, без которых тело не работает
  body      TEXT NOT NULL,             -- язык сущностей
  tests     TEXT NOT NULL,             -- тесты в языке сущностей: test "…" { assert_eq(…) }
  about_ru  TEXT NOT NULL,
  status    VARCHAR(12) NOT NULL DEFAULT 'kb'   -- kb | legacy (из RCX) | learned
);

-- C9. Архитектура проекта и её части. Часть — файл: роль, имя, шаблон в языке сущностей с местами {{…}}.
CREATE TABLE IF NOT EXISTS rc_code_arch (
  id       VARCHAR(24) PRIMARY KEY,    -- library | records
  entity   VARCHAR(40) NOT NULL,
  title_ru VARCHAR(80) NOT NULL,
  about_ru TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS rc_code_part (
  arch     VARCHAR(24) NOT NULL,
  role     VARCHAR(16) NOT NULL,       -- model repository service cli tests
  n        INTEGER NOT NULL,
  file     VARCHAR(40) NOT NULL,       -- имя модуля: {{entity}}_model
  needs    VARCHAR(120) NOT NULL DEFAULT '',  -- модули, которые часть подключает
  entity   VARCHAR(40) NOT NULL,       -- сущность картины: c:layer.repository
  body     TEXT NOT NULL,
  about_ru TEXT NOT NULL,
  PRIMARY KEY (arch, role)
);

-- C10. Словарь понимания: основа слова → что оно значит в просьбе о программе.
-- kind: lang | arch | op | storage | iface | field | noun | type
CREATE TABLE IF NOT EXISTS rc_code_word (
  stem    VARCHAR(40) NOT NULL,
  kind    VARCHAR(12) NOT NULL,
  target  VARCHAR(40) NOT NULL,        -- python; add; json; title; book
  type    VARCHAR(12),                 -- для полей: int float str bool
  weight  INTEGER NOT NULL DEFAULT 10,
  source  VARCHAR(20) NOT NULL DEFAULT 'kb',  -- kb | human | learned
  label   VARCHAR(40),                 -- начальная форма для речи: книга
  PRIMARY KEY (stem, kind, target)
);

-- C11. Правила плана: условие по пониманию → решение с причиной. Порядок — n.
CREATE TABLE IF NOT EXISTS rc_code_rule (
  id       VARCHAR(24) PRIMARY KEY,
  n        INTEGER NOT NULL,
  cond     VARCHAR(120) NOT NULL,      -- признаки через пробел: entity !algos storage=json lang=? …
  decide   VARCHAR(120) NOT NULL,      -- arch=records repo=json module=structures ask=… lang=python
  reason_ru TEXT NOT NULL
);

-- C12. Опыт: каждая проверка сущности на языке — успех или ошибка; навык «подтверждён», когда проверки сходятся.
CREATE TABLE IF NOT EXISTS rc_code_skill (
  item     VARCHAR(40) NOT NULL,       -- id алгоритма, структуры или архитектуры
  lang     VARCHAR(12) NOT NULL,
  ok       INTEGER NOT NULL DEFAULT 0,
  fail     INTEGER NOT NULL DEFAULT 0,
  status   VARCHAR(12) NOT NULL DEFAULT 'given',   -- given | confirmed | broken
  last_error TEXT,
  at       VARCHAR(20),
  PRIMARY KEY (item, lang)
);
CREATE TABLE IF NOT EXISTS rc_code_run (
  id       VARCHAR(40) PRIMARY KEY,    -- проект-язык-время
  project  VARCHAR(80) NOT NULL,
  lang     VARCHAR(12) NOT NULL,
  ask      TEXT,
  files    INTEGER NOT NULL,
  syntax_ok INTEGER NOT NULL,
  tests_ok INTEGER NOT NULL,
  report   TEXT,
  at       VARCHAR(20)
);

-- C13. Модули библиотеки: семейство алгоритмов → модуль проекта (файл) с названием.
CREATE TABLE IF NOT EXISTS rc_code_module (
  kind     VARCHAR(12) PRIMARY KEY,    -- search sort … struct
  module   VARCHAR(24) NOT NULL,       -- searching
  title_ru VARCHAR(80) NOT NULL
);

-- C14. Параметры сущности: контейнер сущности — не только связи, но и величины (частота процессора, объём памяти,
-- число вершин сетки). value — типичное значение словами или числом; unit — единица.
CREATE TABLE IF NOT EXISTS rc_code_param (
  entity   VARCHAR(40) NOT NULL,
  name     VARCHAR(40) NOT NULL,       -- frequency, cores, capacity
  name_ru  VARCHAR(80) NOT NULL,
  type     VARCHAR(12) NOT NULL,       -- int float str bool vec3 matrix
  unit     VARCHAR(16) NOT NULL DEFAULT '',
  value    VARCHAR(80) NOT NULL DEFAULT '',
  about_ru TEXT,
  PRIMARY KEY (entity, name)
);

-- C15. Знание о сущности по вопросам: что это (what), зачем (why), как работает (how), где живёт и куда идёт (where),
-- почему так устроено (because). Порядок ответа — n.
CREATE TABLE IF NOT EXISTS rc_code_fact (
  entity  VARCHAR(40) NOT NULL,
  aspect  VARCHAR(8) NOT NULL,         -- what | why | how | where | because
  n       INTEGER NOT NULL DEFAULT 1,
  text_ru TEXT NOT NULL,
  PRIMARY KEY (entity, aspect, n)
);

-- C16. Мост к картине мира: сущность навыка ↔ понятие общей картины (obj:computer). Общие таблицы навык не пишет:
-- связь хранится здесь; rel — same (то же понятие) | kind_of (вид понятия мира) | part_of (часть понятия мира).
CREATE TABLE IF NOT EXISTS rc_code_world (
  entity   VARCHAR(40) NOT NULL,
  world_id VARCHAR(60) NOT NULL,
  rel      VARCHAR(10) NOT NULL DEFAULT 'same',
  PRIMARY KEY (entity, world_id)
);

-- C17. Библиотека языка — контейнер сущности: для чего, как подключить, где выполняется, чем отличается.
CREATE TABLE IF NOT EXISTS rc_code_lib (
  id       VARCHAR(40) PRIMARY KEY,    -- js.three, js.webgl, cpp.raylib
  lang     VARCHAR(12) NOT NULL,       -- python javascript php c cpp swift sql
  name     VARCHAR(60) NOT NULL,
  kind     VARCHAR(16) NOT NULL,       -- 3d | graphics | physics | ui | web | data | math | test | std
  entity   VARCHAR(40),                -- сущность картины, которую воплощает: g:webgl
  include  VARCHAR(200) NOT NULL,      -- как подключить
  local    INTEGER NOT NULL DEFAULT 0, -- 1 — есть без загрузки (встроено в язык или среду)
  about_ru TEXT NOT NULL,
  when_ru  TEXT                        -- когда выбирать
);

-- C18. Что даёт библиотека: классы, функции, свойства, константы — с подписью и примером. Имена API библиотеки,
-- выбранной для проекта, язык сущностей пишет как есть (внешние имена: gl.createBuffer, requestAnimationFrame).
CREATE TABLE IF NOT EXISTS rc_code_lib_api (
  lib      VARCHAR(40) NOT NULL,
  name     VARCHAR(60) NOT NULL,       -- THREE.Mesh, createBuffer, requestAnimationFrame
  kind     VARCHAR(8) NOT NULL,        -- class | fn | method | prop | const | global
  sig      VARCHAR(200) NOT NULL DEFAULT '',
  about_ru TEXT NOT NULL,
  example  VARCHAR(300),
  PRIMARY KEY (lib, name)
);

-- C19. Параметры архитектуры, которые выбирает руководитель (человек или Алиса): имя, тип, пределы, значение по
-- умолчанию. План принимает только эти параметры и только в пределах — иначе отказ с причиной.
CREATE TABLE IF NOT EXISTS rc_code_arch_param (
  arch     VARCHAR(24) NOT NULL,
  name     VARCHAR(32) NOT NULL,
  type     VARCHAR(8) NOT NULL,        -- int float str color colors
  min      FLOAT,
  max      FLOAT,
  def      VARCHAR(200) NOT NULL,
  about_ru TEXT NOT NULL,
  PRIMARY KEY (arch, name)
);

-- C11. Пробные запросы архитектуры (D-295r): по каждому проект собирается на каждом языке и проверяется — выбрана эта
-- архитектура, синтаксис верен, тесты проекта прошли. Короткий запрос → полный рабочий проект — это и есть опыт.
CREATE TABLE IF NOT EXISTS rc_code_arch_probe (
  arch     VARCHAR(24) NOT NULL,
  n        INTEGER NOT NULL,
  request  VARCHAR(300) NOT NULL,      -- «очередь задач: название, срок, важность; взять следующую»
  langs    VARCHAR(40) NOT NULL DEFAULT 'python,javascript,php',
  PRIMARY KEY (arch, n)
);
