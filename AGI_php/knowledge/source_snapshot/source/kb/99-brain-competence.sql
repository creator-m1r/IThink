-- Компетенции Риты (Rita/docs/02-ARCHITECTURE.md, раздел 5; Rita/docs/48-COMPETENCES.md; D-267v): профессиональный навык —
-- отдельная область памяти со своей картиной (сущности и связи навыка), своими алгоритмами, структурами данных и
-- правилами. Реестр — rita_competence (схема A4 в 80-brain-schema.sql; здесь та же схема, чтобы файл разворачивался и
-- один); область навыка — rita_competence_area: префиксы имён таблиц (area), папка (dir/kb/*.sql разворачивается по
-- требованию, а не вместе с общей SQL-веткой), слова для отнесения просьбы, файлы прежних баз (наследие).
CREATE TABLE IF NOT EXISTS rita_competence (
  id        VARCHAR(40) PRIMARY KEY,
  title_ru  VARCHAR(120) NOT NULL,
  graph     TEXT NOT NULL,
  algos     TEXT NOT NULL,
  checks    TEXT NOT NULL,
  actions   TEXT NOT NULL,
  status    VARCHAR(16) NOT NULL,
  rev       VARCHAR(40) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_competence_area (
  id     VARCHAR(40) PRIMARY KEY,      -- id из rita_competence
  area   VARCHAR(40) NOT NULL,         -- префиксы таблиц области через запятую: rc_code_,rcx_
  dir    VARCHAR(120) NOT NULL,        -- папка навыка: Rita/brain/competences/code
  words  TEXT,                         -- основы слов, по которым просьба относится к навыку
  reuse  TEXT                          -- файлы прежних баз, разворачиваемые в ту же область (наследие)
);

REPLACE INTO rita_competence (id, title_ru, graph, algos, checks, actions, status, rev) VALUES
  ('code.program', 'Программирование: проекты по описанию на Python, JavaScript, PHP',
   'obj:program obj:algorithm',
   'understand=RitaCodeUnderstand::read plan=RitaCodePlan::make make=RitaCodeProject::build check=RitaCodeCheck::run',
   'синтаксис каждого файла; тесты проекта; запись опыта по сущности и языку',
   'запись файлов только в песочницу Rita/var/code; запуск только проверок и тестов проекта',
   'active', 'D-267v'),
  ('cad.equipment', 'Проектирование оборудования', 'obj:machine obj:mechanism', '', '', '', 'draft', 'D-267v'),
  ('cad.steel', 'Проектирование металлоконструкций', 'obj:construction', '', '', '', 'draft', 'D-267v'),
  ('graphics.3d', '3D-графика и моделирование: геометрия, сетки, виды моделей, форматы, конвейер видеопроцессора', 'obj:space obj:mathematical_model', '', '', '', 'draft', 'D-267v');

REPLACE INTO rita_competence_area (id, area, dir, words, reuse) VALUES
  ('code.program', 'rc_code_,rcx_', 'Rita/brain/competences/code',
   'программ код функци алгоритм класс скрипт приложени библиотек сортиров python питон javascript php',
   'Rita/kb-code/00-schema.sql Rita/kb-code/42-architectures.sql Rita/kb-code/44-algorithms.sql Rita/kb-code/46-project-phrases.sql Rita/kb-code/60-words.sql'),
  ('cad.equipment', 'rc_equip_', 'Rita/brain/competences/equipment', 'оборудован станок механизм привод', NULL),
  ('cad.steel', 'rc_steel_', 'Rita/brain/competences/steel', 'металлоконструкц ферм балк колонн', NULL),
  ('graphics.3d', 'rc_g3d_', 'Rita/brain/competences/graphics3d', '3d трёхмерн модел сетк полигон вершин шейдер webgl рендер', NULL);
