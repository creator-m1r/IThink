-- Контракт проектирования (D-327r, docs/product/DESIGN_CONTRACT.md). Проект — лестница: идея → требования → техпроцесс → операции →
-- оборудование → производительность → узлы → расчёт по законам → габариты → модель → чертежи. Любая ступень описывается одними таблицами:
-- величины, расчёты, ограничения, части, выпуск. Решатель один (RitaDesigner), области — данные.
CREATE TABLE IF NOT EXISTS rita_design_domain (
  domain  VARCHAR(40) PRIMARY KEY,       -- латиницей: gearbox_cyl
  kind    VARCHAR(12) NOT NULL,          -- line | process | machine | node | joint
  title   VARCHAR(120) NOT NULL,
  goals   VARCHAR(200) NOT NULL,         -- величины, которые надо получить, через пробел
  note    VARCHAR(300) NOT NULL DEFAULT '',
  words   VARCHAR(300) NOT NULL DEFAULT ''  -- корни слов через запятую: как человек называет это голосом
);
CREATE TABLE IF NOT EXISTS rita_design_var (
  domain  VARCHAR(40) NOT NULL,
  var     VARCHAR(30) NOT NULL,          -- имя латиницей
  kind    VARCHAR(8) NOT NULL,           -- input: спросить число; choice: выбрать из options; calc: считается
  title   VARCHAR(120) NOT NULL,
  unit    VARCHAR(12) NOT NULL DEFAULT '',
  options VARCHAR(200) NOT NULL DEFAULT '', -- для choice: через «|»
  dflt    VARCHAR(30) NOT NULL DEFAULT '',  -- предложение; принимается как допущение и видно в ходе решения
  cue     VARCHAR(200) NOT NULL DEFAULT '', -- как это сказано: для числа выражение с {n}, для выбора вариант:корень|вариант:корень
  PRIMARY KEY (domain, var)
);
CREATE TABLE IF NOT EXISTS rita_design_calc (
  id      VARCHAR(40) PRIMARY KEY,
  domain  VARCHAR(40) NOT NULL,
  var     VARCHAR(30) NOT NULL,
  n       INTEGER NOT NULL DEFAULT 0,
  expr    VARCHAR(300) NOT NULL DEFAULT '', -- формула по известным величинам
  code    VARCHAR(60) NOT NULL DEFAULT '',  -- или значение из rita_draw_rule по коду
  part    VARCHAR(8) NOT NULL DEFAULT '',   -- для диапазона: min, max, mid
  snap    VARCHAR(60) NOT NULL DEFAULT '',  -- округлить вверх по ряду: код ряда в rita_draw_rule
  cond    VARCHAR(200) NOT NULL DEFAULT '', -- когда действует; грамматика условий правил
  why     VARCHAR(200) NOT NULL,            -- закон или правило словами
  source  VARCHAR(120) NOT NULL,            -- стандарт, книга: откуда знание
  sure    INTEGER NOT NULL DEFAULT 0,
  verified INTEGER NOT NULL DEFAULT 0
);
CREATE TABLE IF NOT EXISTS rita_design_limit (
  id      VARCHAR(40) PRIMARY KEY,
  domain  VARCHAR(40) NOT NULL,
  lhs     VARCHAR(200) NOT NULL,
  op      VARCHAR(2) NOT NULL,              -- <= >= < >
  rhs     VARCHAR(200) NOT NULL,
  cond    VARCHAR(200) NOT NULL DEFAULT '',
  why     VARCHAR(200) NOT NULL,
  source  VARCHAR(120) NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_design_child (
  domain  VARCHAR(40) NOT NULL,             -- система
  n       INTEGER NOT NULL,                 -- порядок: этап техпроцесса или узел
  child   VARCHAR(40) NOT NULL,             -- её часть: другая область
  prefix  VARCHAR(20) NOT NULL,             -- величины части видны как prefix_var
  map     VARCHAR(300) NOT NULL DEFAULT '', -- что передать: var=выражение; var=выражение
  cond    VARCHAR(200) NOT NULL DEFAULT '',
  why     VARCHAR(200) NOT NULL DEFAULT '',
  PRIMARY KEY (domain, n)
);
CREATE TABLE IF NOT EXISTS rita_design_emit (
  domain  VARCHAR(40) NOT NULL,
  n       INTEGER NOT NULL,
  cond    VARCHAR(200) NOT NULL DEFAULT '',
  each    VARCHAR(40) NOT NULL DEFAULT '',  -- повтор: i=выражение числа раз, i от 0
  line    VARCHAR(400) NOT NULL,            -- строка RCL, {выражение} подставляется
  PRIMARY KEY (domain, n)
);
-- Пример с ответом: обязателен для области. Решатель считает его при проверке: значения должны сойтись.
CREATE TABLE IF NOT EXISTS rita_design_probe (
  domain  VARCHAR(40) NOT NULL,
  n       INTEGER NOT NULL,
  given   VARCHAR(400) NOT NULL,            -- JSON
  expect  VARCHAR(400) NOT NULL,            -- JSON: величина → значение
  tol     REAL NOT NULL DEFAULT 0.02,       -- допуск, доля
  why     VARCHAR(200) NOT NULL DEFAULT '', -- откуда ответ: ручной расчёт, пример из книги
  PRIMARY KEY (domain, n)
);

-- Нормы области: какие стандарты и требования к ней относятся и применены ли они на деле. Изделие не считается соответствующим, пока норма не applied.
CREATE TABLE IF NOT EXISTS rita_design_norm (
  domain   VARCHAR(40) NOT NULL,
  n        INTEGER NOT NULL,
  standard VARCHAR(60) NOT NULL,          -- ГОСТ, ISO, ТР ТС, норма
  covers   VARCHAR(200) NOT NULL,         -- что регулирует
  kind     VARCHAR(12) NOT NULL,          -- calc расчёт, geometry конструкция, quality точность и качество, safety безопасность, document документы
  state    VARCHAR(10) NOT NULL,          -- applied применена; partly частично; open не применена
  note     VARCHAR(200) NOT NULL DEFAULT '', -- что именно применено или чего нет
  sure     INTEGER NOT NULL DEFAULT 0,    -- 1 — обозначение и действие стандарта известны точно; 0 — сверить
  PRIMARY KEY (domain, n)
);
