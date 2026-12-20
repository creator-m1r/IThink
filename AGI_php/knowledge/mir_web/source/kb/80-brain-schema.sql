-- Рита: схема памяти думающей машины (мозг на PHP — Rita/brain, спецификация — Rita/docs/19-DATABASE.md).
-- Один SQL для MySQL и SQLite: CREATE TABLE IF NOT EXISTS, ключи VARCHAR, без AUTO_INCREMENT и хранимых процедур.
-- Разделы памяти: L — язык, W — мир, A — алгоритмы-данные, S — речь, M — рабочая память и опыт, P — личная память.

-- ── L. Язык ─────────────────────────────────────────────────────────────────────────────────────────────

-- L1. Значения слов: лемма → понятие графа мира. Основное значение — n = 1.
CREATE TABLE IF NOT EXISTS rita_sense (
  lemma    VARCHAR(40) NOT NULL,
  n        INTEGER NOT NULL,
  concept  VARCHAR(60) NOT NULL,     -- obj:table, act:know, prop:big, q:what, rel:at, rit:greeting, pron:speaker …
  class    VARCHAR(12) NOT NULL,     -- object | property | action | manner | quantity | relation | attitude | pointer | ritual | question
  register VARCHAR(12) NOT NULL DEFAULT 'common',  -- common | talk | pro | book
  lang     VARCHAR(8) NOT NULL DEFAULT 'ru',         -- навык языка: ru | en; смысл (concept) общий для всех языков
  status   VARCHAR(12) NOT NULL DEFAULT 'kb',      -- kb | confirmed | candidate | given
  source   VARCHAR(80) NOT NULL DEFAULT 'kb',
  note_ru  TEXT,
  PRIMARY KEY (lemma, n)
);

-- L2. Правила правописания при склейке основы и окончания: после шипящих и заднеязычных «ы» → «и» и т. п.
CREATE TABLE IF NOT EXISTS rita_spelling (
  n        INTEGER PRIMARY KEY,      -- порядок применения
  after    VARCHAR(20) NOT NULL,     -- буквы конца основы: гкхжчшщ
  from_s   VARCHAR(4) NOT NULL,      -- начало окончания: ы, я, ю
  to_s     VARCHAR(4) NOT NULL,      -- замена: и, а, у
  pos      VARCHAR(8) NOT NULL DEFAULT '*',  -- часть речи или *
  note_ru  TEXT NOT NULL
);

-- L3. Исключения словоизменения: целые формы, которые не получаются склейкой (люди, ног, ножек, мышей).
CREATE TABLE IF NOT EXISTS rita_wordform_exception (
  lemma    VARCHAR(40) NOT NULL,
  gram     VARCHAR(20) NOT NULL,
  form     VARCHAR(60) NOT NULL,
  note_ru  TEXT,
  PRIMARY KEY (lemma, gram)
);

-- L4. Леммы-кандидаты: слова, которые Рита узнала в разговоре или угадала по окончанию (гипотеза парадигмы).
CREATE TABLE IF NOT EXISTS rita_lemma_cand (
  lemma    VARCHAR(40) PRIMARY KEY,
  pos      VARCHAR(8) NOT NULL,
  paradigm VARCHAR(20) NOT NULL,
  gender   VARCHAR(4),
  anim     INTEGER,
  status   VARCHAR(12) NOT NULL,     -- hypothesis | given | confirmed
  source   VARCHAR(80) NOT NULL,     -- dialog:<сеанс>:<реплика> | guess:<алгоритм>
  rev      VARCHAR(40) NOT NULL,
  trust_level INTEGER, -- уровень достоверности (см. RitaTrust::COLS)
  trust_src TEXT,      -- способ получения знания
  trust_note TEXT -- почему такой уровень
);

-- L4a. Соседние клавиши раскладки: опечатка чаще всего — соседняя клавиша (исправление слов, RitaWord::correct).
CREATE TABLE IF NOT EXISTS rita_key_near (
  k        VARCHAR(4) PRIMARY KEY,   -- буква
  near     VARCHAR(40) NOT NULL,     -- соседние буквы на клавиатуре ЙЦУКЕН
  layout   VARCHAR(12) NOT NULL DEFAULT 'jcuken'
);

-- L4b. Признаки программного кода во вводе (первый слой мышления RitaInput): строка-признак → язык; * — общий.
CREATE TABLE IF NOT EXISTS rita_code_sign (
  n        INTEGER PRIMARY KEY,
  sign     VARCHAR(40) NOT NULL,
  lang     VARCHAR(20) NOT NULL,
  note_ru  TEXT
);

-- L5. Согласование: какие категории зависимое берёт у главного (05-SENTENCE, раздел 3).
CREATE TABLE IF NOT EXISTS rita_agree (
  dep_pos  VARCHAR(8) NOT NULL,
  head_pos VARCHAR(8) NOT NULL,
  cats     VARCHAR(60) NOT NULL,     -- gender,number,case
  note_ru  TEXT,
  PRIMARY KEY (dep_pos, head_pos)
);

-- L6. Управление: какой падеж и предлог требует слово и какую роль получает зависимое (05-SENTENCE, раздел 3).
CREATE TABLE IF NOT EXISTS rita_govern (
  head     VARCHAR(40) NOT NULL,     -- лемма или класс: у, из, для, звать, VERB:*
  prep     VARCHAR(20) NOT NULL,     -- '' без предлога
  gram     VARCHAR(20) NOT NULL,     -- nom gen dat acc ins prep
  role     VARCHAR(20) NOT NULL,     -- agent patient owner source goal instrument location topic name attribute
  ord      INTEGER NOT NULL DEFAULT 1,
  PRIMARY KEY (head, prep, gram, role)
);

-- ── W. Мир: граф контейнеров ───────────────────────────────────────────────────────────────────────────

-- W1. Контейнер графа: предмет, свойство, действие, величина, агент. Имя для речи — словосочетание.
CREATE TABLE IF NOT EXISTS rita_concept (
  id       VARCHAR(60) PRIMARY KEY,  -- obj:table, act:solve_task, prop:wooden, self:rita
  class    VARCHAR(12) NOT NULL,     -- object | property | action | quantity | agent | abstract
  head     VARCHAR(40) NOT NULL,     -- главная лемма имени: стол; машина; решать
  mods     VARCHAR(120) NOT NULL DEFAULT '',  -- согласуемые слова перед главным: думающий
  tail     VARCHAR(120) NOT NULL DEFAULT '',  -- зависимые слова с формой: задача:acc_pl, сталь:gen_sg
  gender   VARCHAR(4),               -- для имени-несклоняемого и для «Рита»: f
  status   VARCHAR(12) NOT NULL DEFAULT 'kb',
  source   VARCHAR(80) NOT NULL DEFAULT 'kb',
  rev      VARCHAR(40) NOT NULL DEFAULT 'kb',
  note_ru  TEXT
);

-- W2. Типы связей: порядок в ответе, наследование вниз по is_a, транзитивность.
CREATE TABLE IF NOT EXISTS rita_rel_type (
  id         VARCHAR(30) PRIMARY KEY,  -- is_a has_part can made_of used_for has_prop state
  ord        INTEGER NOT NULL,
  inherit    INTEGER NOT NULL,         -- 1 — наследуется от рода к виду
  transitive INTEGER NOT NULL,         -- 1 — A r B, B r C ⇒ A r C
  title_ru   VARCHAR(80) NOT NULL,
  note_ru    TEXT
);

-- W3. Связи графа со статусом знания, источником и ревизией. Число — точное целое (qty), если связь его несёт.
CREATE TABLE IF NOT EXISTS rita_relation (
  subj     VARCHAR(60) NOT NULL,
  rel      VARCHAR(30) NOT NULL,
  obj      VARCHAR(60) NOT NULL,
  qty      INTEGER,                  -- типичное число частей: has_part(obj:table, obj:leg) qty=4
  n        INTEGER NOT NULL DEFAULT 1,  -- порядок в перечислении
  status   VARCHAR(12) NOT NULL DEFAULT 'kb',  -- kb | confirmed | candidate | given | hypothesis
  source   VARCHAR(80) NOT NULL DEFAULT 'kb',
  rev      VARCHAR(40) NOT NULL DEFAULT 'kb',
  -- Знак, общность, условие и основание связи (Rita/fable-vsemogushchiy/02-REASONING.md, раздел 2; D-391p). Старые
  -- строки и вставки без этих столбцов работают как раньше; пустая общность читается как умолчание отношения (rel.default).
  polarity CHAR(1)     NOT NULL DEFAULT '+',   -- '+' — связь есть; '-' — связи нет: исключение (пингвин can летать: '-')
  quant    VARCHAR(8)  NOT NULL DEFAULT '',    -- all — закон, typical — обычно, some — бывает, one — единичный факт
  cond     VARCHAR(80) NOT NULL DEFAULT '',    -- адрес условия, при котором связь верна
  basis    VARCHAR(12) NOT NULL DEFAULT '',    -- definition | observation | inherited | told
  PRIMARY KEY (subj, rel, obj)
);

-- W3a. Классы и поля (Rita/docs/27-BRAIN-ENTITIES.md, D-159): род — класс, у класса — поля с типом. Поле — связь
-- (rel: значения в rita_relation, наследуются по правилам вида связи) или параметр (param: значение в rita_measure).
-- Поле наследуется видами рода; вид может переопределить поле того же имени (у хищника питание — животные).
-- Тип (range) — роды, видом которых должно быть значение; значение без рода в картине мира допускается без проверки.
CREATE TABLE IF NOT EXISTS rita_class_slot (
  class    VARCHAR(60) NOT NULL,     -- obj:animal
  slot     VARCHAR(40) NOT NULL,     -- food
  n        INTEGER NOT NULL,         -- порядок в карточке
  title_ru VARCHAR(80) NOT NULL,     -- питание
  rel      VARCHAR(30),              -- eats — поле-связь
  param    VARCHAR(40),              -- mass — поле-параметр (rita_measure)
  range_ids VARCHAR(200),            -- obj:living,obj:food — роды значения через запятую
  unit     VARCHAR(20),              -- кг — у параметра
  verb     VARCHAR(80),              -- питаться — глаголы вопроса о поле через запятую («чем питается?»)
  say      VARCHAR(40),              -- field_eats — конструкция ответа (её «…_unknown» — когда значения нет)
  source   VARCHAR(80) NOT NULL DEFAULT 'kb',
  PRIMARY KEY (class, slot)
);

-- W3b. Архитектурные модели (RitaArch, D-160): строение сущностей — какими связями и с какого рода значениями они
-- устроены — сведено в модели: похожие сущности (часто из разных областей) — одна модель с общим ядром строения,
-- модели — в модели уровнем выше (иерархия представлений). Строится заново командой Rita/tools/arch.php build.
CREATE TABLE IF NOT EXISTS rita_arch (
  id       VARCHAR(40) PRIMARY KEY,  -- arch:2:17 — уровень и номер
  level    INTEGER NOT NULL,         -- 1 — модели сущностей, 2 и 3 — обобщения
  parent   VARCHAR(40),
  title_ru VARCHAR(200) NOT NULL,    -- машина с колёсами: части — колесо; назначение — перевозить
  core     TEXT NOT NULL,            -- ядро строения: JSON {"has_part|obj:wheel": 3, …}
  size     INTEGER NOT NULL,         -- сущностей в модели (с подмоделями)
  domains  TEXT                      -- области сущностей модели: JSON {"science.physics": 4, …}
);
CREATE TABLE IF NOT EXISTS rita_arch_member (
  arch     VARCHAR(40) NOT NULL,
  concept  VARCHAR(60) NOT NULL,
  sim      INTEGER NOT NULL,         -- сходство с ядром модели, сотые
  PRIMARY KEY (arch, concept)
);

-- W3c. Назначение с ролями (D-160): назначение — действие с участниками и условиями. «Перевезти человека из А в Б»:
-- у велосипеда едет сам человек, путь выбирает сам; у автобуса — группа пассажиров, маршрут постоянный, пассажир
-- выбирает только автобус. Роль — условие назначения; значение — слово (сравнивается совпадением) или число (num:
-- сравнивается по отношению). Сторона «назначение» архитектурного слоя (RitaArch) и разница в сравнении (ход compare).
CREATE TABLE IF NOT EXISTS rita_purpose (
  concept  VARCHAR(60) NOT NULL,     -- obj:bus
  act      VARCHAR(60) NOT NULL,     -- act:carry_people
  role     VARCHAR(30) NOT NULL,     -- rider | capacity | chooses | route | power | passenger_choice
  value    VARCHAR(80),              -- «группа пассажиров», «постоянный маршрут»
  num      INTEGER,                  -- вместимость: 50
  source   VARCHAR(80) NOT NULL DEFAULT 'kb',
  PRIMARY KEY (concept, act, role)
);
CREATE TABLE IF NOT EXISTS rita_purpose_role (
  role     VARCHAR(30) PRIMARY KEY,
  n        INTEGER NOT NULL,
  title_ru VARCHAR(80) NOT NULL      -- «путь выбирает»
);

-- W3d. Движущая причина (D-175): почему сущность действует. У живых — мотив (ради чего: водитель — заработок,
-- велосипедист — добраться, здоровье), у неживого — движущая сила (под действием чего: электрон — электрическое поле,
-- вода в реке — тяжесть). Записанное у сущности или её рода; правило класса (rita_drive_rule) — когда своего нет.
-- Вслух — только на прямой вопрос; в остальном учитывается в рассуждении (выгода, заполнение, причины процессов).
CREATE TABLE IF NOT EXISTS rita_drive (
  subject  VARCHAR(60) NOT NULL,     -- obj:driver
  act      VARCHAR(60) NOT NULL,     -- act:drive
  n        INTEGER NOT NULL DEFAULT 1,
  kind     VARCHAR(10) NOT NULL,     -- motive | force
  cause    VARCHAR(120) NOT NULL,    -- заработок | электрическое поле
  why_ru   TEXT NOT NULL,            -- законченное пояснение
  source   VARCHAR(160) NOT NULL DEFAULT 'kb',
  PRIMARY KEY (subject, act, n)
);
CREATE TABLE IF NOT EXISTS rita_drive_rule (
  class    VARCHAR(60) NOT NULL,     -- obj:animal — правило для рода и всех его видов
  act      VARCHAR(60) NOT NULL DEFAULT '*',   -- * — любое действие
  kind     VARCHAR(10) NOT NULL,
  cause    VARCHAR(120) NOT NULL,
  why_ru   TEXT NOT NULL,
  source   VARCHAR(160) NOT NULL DEFAULT 'kb',
  PRIMARY KEY (class, act)
);

-- W3e. Вопросы Риты учителю (D-176): Рита сама находит, где понимает хуже всего (пустые поля класса, скупое строение,
-- неизвестные назначение или мотив, непонятые предложения), спрашивает учителя и разбирает ответ. Вопросы и ответы —
-- база следующего прохода обучения: незнакомое из ответов становится темами.
CREATE TABLE IF NOT EXISTS rita_qa (
  id       VARCHAR(80) PRIMARY KEY,  -- запуск|номер
  at       VARCHAR(30) NOT NULL,
  topic    VARCHAR(120),             -- тема рассказа
  concept  VARCHAR(60),             -- о каком понятии вопрос
  gap      VARCHAR(30) NOT NULL,     -- field | arch | purpose | motive | unclear
  slot     VARCHAR(40),              -- поле класса или вид связи, если вопрос о поле
  question TEXT NOT NULL,
  answer   TEXT,
  learned  TEXT,                     -- что записано из ответа (JSON)
  unknown  TEXT,                     -- незнакомое в ответе — темы следующего прохода (JSON)
  status   VARCHAR(12) NOT NULL DEFAULT 'new'   -- new | learned | asked | used
);

-- W3f. Тест с вариантами (D-177m): учитель спрашивает о том, чего в картине мира Риты нет; Рита рассуждает и выбирает,
-- учитель отвечает «верно / неверно» и почему; правильное записывается (связью или рассказом), попытка с доводами —
-- сюда: по ошибкам видно, какие слои рассуждения подводят.
CREATE TABLE IF NOT EXISTS rita_quiz (
  id       VARCHAR(80) PRIMARY KEY,
  at       VARCHAR(30) NOT NULL,
  question TEXT NOT NULL,
  options  TEXT NOT NULL,            -- JSON
  correct  INTEGER,                  -- номер правильного варианта (по учителю)
  choice   INTEGER,                  -- выбор Риты
  ok       INTEGER,                  -- 1 — верно
  confidence VARCHAR(20),
  reasons  TEXT,                     -- доводы по вариантам (JSON)
  verdict  TEXT,                     -- пояснение учителя
  learned  TEXT,                     -- что записано (JSON)
  unknown  TEXT                      -- незнакомое из вопроса (JSON)
);

-- W4. Сущность контейнера: существенные, типичные и случайные признаки (06-WORLD-GRAPH, раздел 3).
CREATE TABLE IF NOT EXISTS rita_essence (
  concept  VARCHAR(60) NOT NULL,
  n        INTEGER NOT NULL,
  kind     VARCHAR(12) NOT NULL,     -- essential | typical | accidental
  rel      VARCHAR(30) NOT NULL,     -- о какой связи признак: has_part, made_of, has_prop, count
  obj      VARCHAR(60) NOT NULL,     -- к какому понятию: obj:leg, obj:work_surface
  note_ru  TEXT NOT NULL,
  source   VARCHAR(80) NOT NULL DEFAULT 'kb',
  PRIMARY KEY (concept, n)
);

-- W5. Отношения сцены смысла: предлог и падеж места → отношение и глагол положения (Rita/docs/21-AUTONOMY-LAB.md,
-- раздел 9; Rita/docs/20-PHP-BRAIN.md, раздел 6.2). Обратный путь — та же строка: отношение → предлог и падеж в речи.
CREATE TABLE IF NOT EXISTS rita_scene_rel (
  prep     VARCHAR(20) NOT NULL,     -- на, в, под, над, за, перед, возле, около
  gram     VARCHAR(8) NOT NULL,      -- падеж места: prep, ins, gen
  rel      VARCHAR(20) NOT NULL,     -- on, in, under, above, behind, front, near
  verb     VARCHAR(30) NOT NULL,     -- глагол положения по умолчанию: стоять, лежать, висеть, находиться
  ord      INTEGER NOT NULL,
  title_ru VARCHAR(60) NOT NULL,
  PRIMARY KEY (prep, gram)
);

-- W6. Типичные размеры и форма для показа в 3D: если собеседник не назвал размер, берётся отсюда (assumed) — по
-- понятию, его роду или главному слову; obj:thing — запасной. Размеры — целые мм.
CREATE TABLE IF NOT EXISTS rita_typical_size (
  concept  VARCHAR(60) PRIMARY KEY,  -- obj:table, word:лампа (по главному слову, если понятия нет), obj:thing
  length   INTEGER NOT NULL,
  width    INTEGER NOT NULL,
  height   INTEGER NOT NULL,
  shape    VARCHAR(12) NOT NULL,     -- box | table | chair | cylinder
  note_ru  TEXT,
  source   VARCHAR(80) NOT NULL DEFAULT 'kb'
);

-- W7. Причины явлений: почему так происходит. keys — леммы, к которым относится объяснение («голубой», «плавать
-- тонуть»), пусто — общее объяснение понятия. Нейтральные общепринятые объяснения; источник — у строки.
CREATE TABLE IF NOT EXISTS rita_cause (
  concept  VARCHAR(60) NOT NULL,
  n        INTEGER NOT NULL,
  keys     VARCHAR(120) NOT NULL DEFAULT '',
  note_ru  TEXT NOT NULL,
  source   VARCHAR(80) NOT NULL DEFAULT 'kb',
  PRIMARY KEY (concept, n)
);

-- W8. События картины мира: кто или что (subj — понятие; при разговоре о виде подставляется тема: «животное
-- бегает» → «кошка бегает»), глагол и зависимые слова с формой. state — признак, который событие оставляет у subj
-- (лемма прилагательного: шерсть пачкается → грязный). vfirst = 1 — глагол первым: «идёт дождь».
CREATE TABLE IF NOT EXISTS rita_event (
  id       VARCHAR(60) PRIMARY KEY,  -- ev:fur_dirty
  subj     VARCHAR(60) NOT NULL,     -- obj:fur; word:кто-то — слово как есть
  num      VARCHAR(4) NOT NULL DEFAULT 'sg',
  verb     VARCHAR(40) NOT NULL,     -- пачкаться; «наступать/наступить» — настоящее и прошедшее (совершенный вид)
  tail     VARCHAR(120) NOT NULL DEFAULT '',  -- по лужа:dat_pl
  vfirst   INTEGER NOT NULL DEFAULT 0,
  state    VARCHAR(40),              -- грязный
  source   VARCHAR(80) NOT NULL DEFAULT 'kb'
);

-- W9. Причинные связи событий: cause ведёт к effect (дождь идёт → лужи появляются → кошка бегает по лужам → шерсть
-- пачкается). По ним Рита идёт вперёд («что бывает после дождя?») и назад («почему кошка грязная?»).
CREATE TABLE IF NOT EXISTS rita_causal (
  cause    VARCHAR(60) NOT NULL,
  effect   VARCHAR(60) NOT NULL,
  n        INTEGER NOT NULL DEFAULT 1,
  source   VARCHAR(80) NOT NULL DEFAULT 'kb',
  PRIMARY KEY (cause, effect)
);

-- V1. Ценности Риты — её философия в виде правил: условие на признаки реплики (язык RitaCond) и вес. Каждую
-- реплику Рита оценивает всеми правилами: какие ценности запрос поддерживает (вес > 0), каким противоречит (< 0).
CREATE TABLE IF NOT EXISTS rita_value_rule (
  value    VARCHAR(60) NOT NULL,     -- val:help
  n        INTEGER NOT NULL,
  cond     VARCHAR(400) NOT NULL,
  weight   INTEGER NOT NULL,
  note_ru  TEXT,
  source   VARCHAR(80) NOT NULL DEFAULT 'kb',
  PRIMARY KEY (value, n)
);

-- D1. Дерево областей мира (Rita/docs/24-WORLD-DOMAINS.md): узел — папка Rita/brain/competences/domains/<path> с
-- указателем index.php (класс области) и данными Rita/kb/world/<path>/*.sql. Корень — dom:world.
CREATE TABLE IF NOT EXISTS rita_domain (
  id       VARCHAR(60) PRIMARY KEY,  -- dom:science.physics
  parent   VARCHAR(60),              -- dom:science; у корня — NULL
  n        INTEGER NOT NULL DEFAULT 1,  -- порядок среди соседей: при равном совпадении выигрывает меньший
  path     VARCHAR(120) NOT NULL,    -- science/physics — папка указателя и данных
  class    VARCHAR(60) NOT NULL,     -- RitaDomainPhysics — класс в index.php папки
  concept  VARCHAR(60),              -- obj:physics — понятие области в картине мира
  source   VARCHAR(80) NOT NULL DEFAULT 'kb'
);

-- D2. Понятия области: понятие принадлежит области, если оно само, его род (is_a) или его сфера (part_of) здесь.
CREATE TABLE IF NOT EXISTS rita_domain_member (
  domain   VARCHAR(60) NOT NULL,
  concept  VARCHAR(60) NOT NULL,
  source   VARCHAR(80) NOT NULL DEFAULT 'kb',
  PRIMARY KEY (domain, concept)
);

-- D3. История развития области: шаги по порядку n; when_ru — когда словами, year — год для порядка (до н. э. —
-- отрицательный, давние эпохи — приблизительно), note_ru — законченное предложение, source — откуда сведения.
CREATE TABLE IF NOT EXISTS rita_history (
  domain   VARCHAR(60) NOT NULL,
  n        INTEGER NOT NULL,
  year     INTEGER,
  when_ru  VARCHAR(80) NOT NULL,
  note_ru  TEXT NOT NULL,
  concept  VARCHAR(60),              -- о каком понятии шаг (obj:atom), если о понятии
  source   VARCHAR(160) NOT NULL,
  PRIMARY KEY (domain, n)
);

-- D4. Параметры понятий: точное значение (числитель/знаменатель), единица, статус знания, источник. Для расчётов,
-- сравнения материалов и поиска слабых мест (24-WORLD-DOMAINS, раздел 4).
CREATE TABLE IF NOT EXISTS rita_measure (
  concept  VARCHAR(60) NOT NULL,     -- obj:water
  param    VARCHAR(40) NOT NULL,     -- boiling_point
  title_ru VARCHAR(80) NOT NULL,     -- температура кипения
  num      INTEGER NOT NULL,         -- 100
  den      INTEGER NOT NULL DEFAULT 1,
  unit     VARCHAR(20) NOT NULL,     -- °C, кг/м³, м/с, МПа
  note_ru  TEXT,                     -- условия: при нормальном давлении
  status   VARCHAR(12) NOT NULL DEFAULT 'kb',
  source   VARCHAR(160) NOT NULL,
  PRIMARY KEY (concept, param)
);

-- W13. Слова сравнения → параметр rita_measure: «прочнее» — предел прочности, больше — сильнее (Rita/docs/20, раздел 6.10).
CREATE TABLE IF NOT EXISTS rita_measure_word (
  word     VARCHAR(40) NOT NULL,     -- прочнее (как пишут: сравнительная степень не всегда есть в словаре)
  param    VARCHAR(40) NOT NULL,     -- tensile_strength — параметр или начало имени параметра (tensile_strength_pine)
  dir      VARCHAR(4) NOT NULL,      -- more — выигрывает большее значение; less — меньшее
  note_ru  TEXT,
  PRIMARY KEY (word, param)
);

-- W14. Слабые места (Rita/docs/25-MIND.md, раздел 4.8): где понятие отказывает, как и отчего.
CREATE TABLE IF NOT EXISTS rita_weakness (
  concept  VARCHAR(60) NOT NULL,     -- obj:table — изделие, деталь или материал
  n        INTEGER NOT NULL,         -- 1 — главное слабое место
  part     VARCHAR(60) NOT NULL DEFAULT '',  -- obj:leg — часть, где отказ; '' — само понятие
  failure  VARCHAR(60) NOT NULL,     -- obj:loosening — вид отказа: излом, износ, коррозия, расшатывание, гниение
  cause_ev VARCHAR(60) NOT NULL DEFAULT '',  -- ev:repeated_load — событие-причина (rita_event)
  note_ru  TEXT NOT NULL,            -- законченное объяснение со строчной: «ножки расшатываются там, где…»
  source   VARCHAR(160) NOT NULL,
  PRIMARY KEY (concept, n)
);

-- W15. Чем усилить: по виду отказа и тому, к чему применимо (часть, материал или '*').
CREATE TABLE IF NOT EXISTS rita_remedy (
  failure  VARCHAR(60) NOT NULL,     -- obj:loosening
  n        INTEGER NOT NULL,
  target   VARCHAR(60) NOT NULL DEFAULT '*',  -- obj:leg, obj:wood или '*' — для любого
  kind     VARCHAR(12) NOT NULL,     -- joint | coating | material | form | process
  obj      VARCHAR(60) NOT NULL DEFAULT '',   -- понятие средства: obj:apron (царга)
  note_ru  TEXT NOT NULL,            -- «соединить ножки царгами — перемычками под столешницей»
  source   VARCHAR(160) NOT NULL,
  PRIMARY KEY (failure, n)
);

-- W16. Законы — связи между величинами (Rita/docs/25-MIND.md, раздел 4.12): «сила равна произведению массы на
-- ускорение». Выражение — для будущих вычислений (13-SCIENCE), термы связывают буквы с понятиями картины мира.
CREATE TABLE IF NOT EXISTS rita_law (
  id       VARCHAR(40) PRIMARY KEY,  -- law:newton2
  name_ru  VARCHAR(120) NOT NULL,    -- второй закон Ньютона
  expr     VARCHAR(120) NOT NULL,    -- F = m*a
  note_ru  TEXT NOT NULL,            -- сила равна произведению массы тела на его ускорение
  source   VARCHAR(160) NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_law_term (
  law      VARCHAR(40) NOT NULL,
  n        INTEGER NOT NULL,         -- 1 — то, что выражается (левая часть)
  concept  VARCHAR(60) NOT NULL,     -- obj:force
  symbol   VARCHAR(12) NOT NULL,     -- F
  unit     VARCHAR(12) NOT NULL DEFAULT '',  -- единица СИ: Н
  source   VARCHAR(160) NOT NULL,
  PRIMARY KEY (law, n)
);

-- W17. Единицы для вычислений: запись → единица СИ и множитель точной дробью (см → м: 1/100; км/ч → м/с: 5/18).
CREATE TABLE IF NOT EXISTS rita_si_unit (
  form     VARCHAR(20) PRIMARY KEY,  -- см, кН, км/ч, ньютонов
  base     VARCHAR(12) NOT NULL,     -- м, Н, м/с
  num      INTEGER NOT NULL,
  den      INTEGER NOT NULL DEFAULT 1
);

-- L1. Временная память обучения (Rita/docs/24-WORLD-DOMAINS.md, раздел 11): каждое сообщение сверяется с картиной
-- мира, а непонятое — незнакомое слово (word), слово словаря без понятия в картине мира (concept), непонятый оборот
-- (construction), новое утверждение (claim) — ложится сюда с предложением, куда его разместить. Утверждение, которое
-- спорит с долговременной памятью, — status = conflict, в картину мира не записывается. В долговременную память
-- (Rita/kb) переносят люди или руководитель конвейера; личное и вне назначения сюда не попадает.
CREATE TABLE IF NOT EXISTS rita_learn (
  kind      VARCHAR(16) NOT NULL,   -- word | concept | construction | claim | told
  text      VARCHAR(400) NOT NULL,  -- слово, лемма, предложение или «X is_a Y»
  lemma     VARCHAR(60),
  context   VARCHAR(400),           -- последняя реплика, где встретилось
  suggest   VARCHAR(400),           -- куда разместить: область, род, соседние понятия
  domain    VARCHAR(60),
  status    VARCHAR(16) NOT NULL DEFAULT 'new',  -- new; после пресортировки useful | review | junk | conflict; люди: placed | rejected
  seen      INTEGER NOT NULL DEFAULT 1,
  first_at  VARCHAR(30) NOT NULL,
  last_at   VARCHAR(30) NOT NULL,
  source    VARCHAR(80) NOT NULL,
  PRIMARY KEY (kind, text)
);

-- L2. Чтение книг (Rita/docs/25-READING.md): книга на входе оценивается (формат, алфавит, понятность, жанр) и
-- режется на предложения; каждое предложение Рита читает своим мышлением, итог — во временной памяти с цитатой.
-- Подтверждает или отклоняет прочитанное руководитель; долговременная память меняется только после этого.
CREATE TABLE IF NOT EXISTS rita_reading (
  id        VARCHAR(80) NOT NULL PRIMARY KEY,   -- имя файла без расширения
  title     VARCHAR(200),
  author    VARCHAR(200),
  path      VARCHAR(400) NOT NULL,
  format    VARCHAR(10) NOT NULL,               -- txt | md | fb2 | epub
  kind      VARCHAR(16) NOT NULL,               -- textbook | science | fiction | unknown
  verdict   VARCHAR(10) NOT NULL,               -- read | skip
  why       VARCHAR(400),
  assess    TEXT,                               -- признаки оценки (JSON)
  added_at  VARCHAR(30) NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_reading_sentence (
  book      VARCHAR(80) NOT NULL,
  n         INTEGER NOT NULL,                   -- порядковый номер в книге
  chapter   VARCHAR(200),
  text      TEXT NOT NULL,
  status    VARCHAR(16) NOT NULL DEFAULT 'new', -- new; прочитано: isa | told | known | conflict | answered | skipped | not_understood; руководитель: accepted | rejected
  query     VARCHAR(60),                        -- ход осмысления (think.query)
  result    TEXT,                               -- выученное: понятия и связи (JSON)
  PRIMARY KEY (book, n)
);

-- L3. Журнал самоизученного (RitaSelf): человек или руководитель утвердил (approve) или извлёк (remove) знание,
-- которое Рита записала себе сама; при извлечении — что было (JSON), чтобы можно было вернуть.
CREATE TABLE IF NOT EXISTS rita_self_mark (
  item     VARCHAR(200) NOT NULL,   -- rel:<subj>|<rel>|<obj> | concept:<id> | told:<concept>|<n>
  action   VARCHAR(10) NOT NULL,    -- approve (перенёс супервизор, П-246) | propose (предложила автоматика) | remove | flag
  by_whom  VARCHAR(60) NOT NULL,
  what     TEXT,
  at       VARCHAR(30) NOT NULL
);

-- ── A. Алгоритмы-данные ────────────────────────────────────────────────────────────────────────────────

-- A1. Таблица ветвлений: первая выполненная строка решает, куда идти (03-MACHINE, раздел 4).
CREATE TABLE IF NOT EXISTS rita_branch (
  tbl      VARCHAR(80) NOT NULL,
  version  INTEGER NOT NULL,
  n        INTEGER NOT NULL,
  cond     TEXT NOT NULL,            -- язык условий; '*' — «иначе»
  next     VARCHAR(120) NOT NULL,    -- layer:<алгоритм> | out:<значение> | ask:<вопрос> | fail:<причина>
  pass     TEXT,
  note_ru  TEXT,
  src      VARCHAR(16) NOT NULL DEFAULT 'human',
  example  VARCHAR(80),
  PRIMARY KEY (tbl, version, n)
);

-- A2. Порядок ключей для выбора лучшего из многих (03-MACHINE, раздел 4.4).
CREATE TABLE IF NOT EXISTS rita_order (
  tbl      VARCHAR(80) NOT NULL,
  version  INTEGER NOT NULL,
  n        INTEGER NOT NULL,
  key_name VARCHAR(40) NOT NULL,
  dir      VARCHAR(80) NOT NULL,     -- asc | desc | список значений по порядку через запятую
  note_ru  TEXT,
  PRIMARY KEY (tbl, version, n)
);

-- A3. Активная версия таблицы ветвлений или порядка.
CREATE TABLE IF NOT EXISTS rita_branch_active (
  tbl      VARCHAR(80) PRIMARY KEY,
  version  INTEGER NOT NULL
);

-- A4. Компетенции: что подключить для класса задач (02-ARCHITECTURE, раздел 5).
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

-- ── S. Речь ────────────────────────────────────────────────────────────────────────────────────────────

-- S1. Конструкция предложения: места по порядку и требования к формам (08-GENERATION, раздел 4).
CREATE TABLE IF NOT EXISTS rita_construction (
  lang     VARCHAR(8) NOT NULL DEFAULT 'ru',  -- навык языка: тот же смысловой план — своя конструкция в каждом языке
  id       VARCHAR(40) NOT NULL,
  n        INTEGER NOT NULL,
  slot     VARCHAR(40) NOT NULL,     -- w:<слово> | p:<знак> | c:<роль> | l:<роль> | v:<лемма> | pr:<участник> | s:<роль> | q:<роль> | k:<роль>
  req      VARCHAR(120) NOT NULL DEFAULT '',  -- case=gen; num=pl; subj=speaker; tense=past; agree=<роль>; cap; conj=и
  need     VARCHAR(8) NOT NULL DEFAULT 'req',  -- req | opt
  note_ru  TEXT,
  PRIMARY KEY (lang, id, n)
);

-- ── M. Рабочая память, след, опыт, кандидаты ───────────────────────────────────────────────────────────

-- M1. Рабочая память сеанса (07-THINKING, раздел 2).
CREATE TABLE IF NOT EXISTS rita_wm (
  session  VARCHAR(40) NOT NULL,
  id       VARCHAR(40) NOT NULL,
  kind     VARCHAR(16) NOT NULL,     -- turn | focus | expect | count
  turn     INTEGER NOT NULL,
  body     TEXT NOT NULL,
  ring     INTEGER,
  expires  VARCHAR(40) NOT NULL,
  PRIMARY KEY (session, id)
);

-- M1a. Сцена смысла сеанса: сущности разговора и их отношения — в rita_wm (id = scene, kind = scene, body — JSON
-- { ents: { e1: { concept, head, gender, count, props, turn } }, links: [ { a, rel, b, verb, turn } ] }).

-- M2. След мысли: шаги стадий с алгоритмом, прочитанными и записанными адресами (15-TRACE).
CREATE TABLE IF NOT EXISTS rita_trace (
  session  VARCHAR(40) NOT NULL,
  turn     INTEGER NOT NULL,
  n        INTEGER NOT NULL,
  stage    VARCHAR(20) NOT NULL,
  algo     VARCHAR(60) NOT NULL,
  reads    TEXT NOT NULL,
  writes   TEXT NOT NULL,
  outcome  VARCHAR(120) NOT NULL,
  note     TEXT,
  PRIMARY KEY (session, turn, n)
);

-- M3. Эпизоды опыта: что пришло, как поняла, какой ход, чем кончилось.
CREATE TABLE IF NOT EXISTS rita_episode (
  session  VARCHAR(40) NOT NULL,
  turn     INTEGER NOT NULL,
  input    TEXT NOT NULL,
  act      VARCHAR(30) NOT NULL,
  query    VARCHAR(30) NOT NULL,
  move     VARCHAR(20) NOT NULL,
  scope    VARCHAR(8) NOT NULL DEFAULT 'in',  -- in | out | harm: в долговременную память (Rita/memory) уходит только in
  reply    TEXT NOT NULL,
  rev      VARCHAR(40) NOT NULL,
  PRIMARY KEY (session, turn)
);

-- ── P. Личная память собеседника (в общую SQL-ветку не выгружается) ───────────────────────────────────
CREATE TABLE IF NOT EXISTS rita_personal (
  person   VARCHAR(40) NOT NULL,
  k        VARCHAR(40) NOT NULL,     -- name
  v        TEXT NOT NULL,
  turn     INTEGER NOT NULL,
  PRIMARY KEY (person, k)
);

-- L9. Понимание текста (Rita/docs/27-UNDERSTANDING.md): схемы предложения → связи картины мира. Схема — как
-- устроено предложение (связка, «у X есть Y», глагол с предлогом, оборот «с помощью»), голова — глагол или слово
-- оборота, предлог и падеж — зависимой группы; rel — какая связь из этого следует; theme — о чём связь.
CREATE TABLE IF NOT EXISTS rita_extract_rule (
  scheme   VARCHAR(16) NOT NULL,     -- copula_attr | owner | owner_neg | verb | phrase | svo | possessive | part_word
  head     VARCHAR(40) NOT NULL DEFAULT '',  -- глагол (verb), слово оборота (phrase), притяжательное (possessive)
  prep     VARCHAR(20) NOT NULL DEFAULT '',
  gram     VARCHAR(8) NOT NULL DEFAULT '',   -- падеж зависимой группы
  rel      VARCHAR(30) NOT NULL,     -- has_part | lacks | made_of | used_for | is_a | lives_in | works_as | can | instrument
  theme    VARCHAR(8) NOT NULL DEFAULT 'subj',  -- subj | obj | owner | left
  ord      INTEGER NOT NULL DEFAULT 1,
  note_ru  VARCHAR(200),
  PRIMARY KEY (scheme, head, prep, gram)
);

-- L10. Откуда знание: каждая запись, выученная из текста, — с цитатой, схемой и источником. Адрес — как в rita_self_mark:
-- rel:<subj>|<rel>|<obj>, concept:<id>, lemma:<лемма>, personal:<person>|<k>.
CREATE TABLE IF NOT EXISTS rita_learn_proof (
  addr     VARCHAR(200) NOT NULL,
  src      VARCHAR(80) NOT NULL,     -- dialog:<сеанс>:<реплика> | self:book:<книга>:<n>
  how      VARCHAR(80) NOT NULL,     -- схема: extract.owner, extract.verb:состоять:из:gen, word.guess:lx_…
  quote    VARCHAR(400) NOT NULL,
  seen     INTEGER NOT NULL DEFAULT 1,  -- сколько раз то же знание пришло снова (из того же или других источников)
  at       VARCHAR(30) NOT NULL,
  PRIMARY KEY (addr, src)
);

-- L11. Словообразование для понимания (Rita/docs/28-THINKING-ROLES.md): суффикс → что значит слово по основе.
-- «сверлильщик» = основа глагола «сверлить» + «-льщик» → тот, кто сверлит. base_ends — чем кончается основа-лемма
-- (перебор по порядку; основа должна быть в словаре с частью речи base_pos).
CREATE TABLE IF NOT EXISTS rita_wf_rule (
  suffix    VARCHAR(12) NOT NULL,
  kind      VARCHAR(10) NOT NULL,     -- agent | tool | process | property
  base_pos  VARCHAR(8) NOT NULL,      -- VERB | ADJ
  base_ends VARCHAR(40) NOT NULL,     -- окончания основы-леммы через |: ить|ать|ть
  ord       INTEGER NOT NULL DEFAULT 1,
  note_ru   VARCHAR(200),
  PRIMARY KEY (suffix, kind)
);

-- L12. Роли вопроса (Rita/docs/28-THINKING-ROLES.md): какой участник действия спрошен — по слову вопроса — и где его
-- искать в картине мира. «Чем режут хлеб?» — орудие: то, что служит действию (used_for), ближе к области хлеба.
CREATE TABLE IF NOT EXISTS rita_role_ask (
  word     VARCHAR(20) NOT NULL,     -- слово вопроса как сказано: чем, кто, кого
  prep     VARCHAR(20) NOT NULL DEFAULT '',  -- предлог дополнения, который нужен: из («что делают из дерева»)
  role     VARCHAR(16) NOT NULL,     -- instrument | agent | product
  rel      VARCHAR(30) NOT NULL,     -- связь картины мира, где искать ответ
  prefer   VARCHAR(200) NOT NULL DEFAULT '',  -- роды ответа, которые лучше: obj:tool|obj:device
  ord      INTEGER NOT NULL DEFAULT 1,
  note_ru  VARCHAR(200),
  PRIMARY KEY (word, prep, role)
);

-- L13. Системы систем и организационные модели (Rita/docs/29-SYSTEMS.md): надсущностный уровень. Система = основа
-- (здание, люди, материалы, части) + организационная модель (роли, поток шагов, цель и обмен). Модель отделима от
-- основы: её переносят в другое место без кирпичей, а на ту же основу можно наложить другую модель (ресторан → суд).
-- Универсальная функция — то, что делает любая система (энергия, передача, управление…): по ней сравниваются модели.
CREATE TABLE IF NOT EXISTS rita_sys_func (
  func     VARCHAR(20) PRIMARY KEY,
  ord      INTEGER NOT NULL,
  title_ru VARCHAR(60) NOT NULL,
  source   VARCHAR(60) NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_org_model (
  id       VARCHAR(30) PRIMARY KEY,  -- org:technical, org:fastfood
  title_ru VARCHAR(80) NOT NULL,     -- «техническая система», «ресторан быстрого питания»
  goal_ru  VARCHAR(200) NOT NULL DEFAULT '',  -- что система даёт: «готовые бургеры в обмен на оплату»
  source   VARCHAR(60) NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_org_applies (
  model    VARCHAR(30) NOT NULL,
  genus    VARCHAR(60) NOT NULL,     -- род, к которому модель применяется (вид рода — тоже); name:<имя> — по имени
  ord      INTEGER NOT NULL,         -- точнее — раньше
  source   VARCHAR(60) NOT NULL,
  PRIMARY KEY (model, genus)
);
CREATE TABLE IF NOT EXISTS rita_org_role (
  model     VARCHAR(30) NOT NULL,
  role      VARCHAR(30) NOT NULL,
  func      VARCHAR(20) NOT NULL,    -- rita_sys_func
  ord       INTEGER NOT NULL,
  required  INTEGER NOT NULL DEFAULT 0,  -- без неё система неполна (закон полноты частей)
  title_ru  VARCHAR(80) NOT NULL,    -- имя роли: «источник энергии», «кассир»
  performer VARCHAR(60),             -- кто исполняет: понятие (obj:human) или NULL — часть основы
  source    VARCHAR(60) NOT NULL,
  PRIMARY KEY (model, role)
);
CREATE TABLE IF NOT EXISTS rita_org_part (
  model     VARCHAR(30) NOT NULL,
  part      VARCHAR(60) NOT NULL,    -- понятие или род части основы
  role      VARCHAR(30) NOT NULL,
  source    VARCHAR(60) NOT NULL,
  PRIMARY KEY (model, part)
);
-- Поток: шаг за шагом — кто (роль) что делает, что берёт и что передаёт дальше. Инструкция исполнителю — его шаги.
CREATE TABLE IF NOT EXISTS rita_org_step (
  model     VARCHAR(30) NOT NULL,
  n         INTEGER NOT NULL,
  role      VARCHAR(30) NOT NULL,
  action_ru VARCHAR(160) NOT NULL,   -- «принимает заказ», «кладёт котлету»
  gives_ru  VARCHAR(80) NOT NULL DEFAULT '',  -- что передаёт дальше
  source    VARCHAR(60) NOT NULL,
  PRIMARY KEY (model, n)
);
-- Иерархия ролей модели: кто кому подчиняется (управляющий — над кассиром и сборщиками).
CREATE TABLE IF NOT EXISTS rita_org_report (
  model     VARCHAR(30) NOT NULL,
  role      VARCHAR(30) NOT NULL,
  boss      VARCHAR(30) NOT NULL,
  source    VARCHAR(60) NOT NULL,
  PRIMARY KEY (model, role)
);
-- Время шага потока, секунды (для узкого места в цифрах: сколько проходит за час).
CREATE TABLE IF NOT EXISTS rita_org_time (
  model     VARCHAR(30) NOT NULL,
  n         INTEGER NOT NULL,
  seconds   INTEGER NOT NULL,
  source    VARCHAR(60) NOT NULL,
  PRIMARY KEY (model, n)
);
-- Что модели нужно от основы места (синтез: «открой ресторан в Казани» — что взять на месте). model '*' — любому
-- учреждению; genus — роды, которые это дают, через |; people — люди места (жители поселения).
CREATE TABLE IF NOT EXISTS rita_org_need (
  model     VARCHAR(30) NOT NULL,
  need      VARCHAR(30) NOT NULL,
  title_ru  VARCHAR(80) NOT NULL,
  genus     VARCHAR(200) NOT NULL,
  ord       INTEGER NOT NULL,
  source    VARCHAR(60) NOT NULL,
  PRIMARY KEY (model, need)
);
-- Модель в модели: система систем (сеть — офис и множество ресторанов; город — рестораны, суды, пекарни).
CREATE TABLE IF NOT EXISTS rita_org_contains (
  model     VARCHAR(30) NOT NULL,      -- система выше
  sub       VARCHAR(30) NOT NULL,      -- модель уровнем ниже
  many      INTEGER NOT NULL DEFAULT 0,  -- 1 — повторяется многократно (рестораны сети)
  source    VARCHAR(60) NOT NULL,
  PRIMARY KEY (model, sub)
);
-- Связи уровней: что система выше даёт системе ниже (down) и что получает назад (up).
CREATE TABLE IF NOT EXISTS rita_org_link (
  model     VARCHAR(30) NOT NULL,
  sub       VARCHAR(30) NOT NULL,
  dir       VARCHAR(4) NOT NULL,       -- down | up
  ord       INTEGER NOT NULL,
  what_ru   VARCHAR(120) NOT NULL,     -- в именительном: «обучение», «доля выручки»
  source    VARCHAR(60) NOT NULL,
  PRIMARY KEY (model, sub, dir, ord)
);
-- Слой совместного назначения (Rita/docs/29-SYSTEMS.md, раздел 3.5): вещи, которые работают вместе в одной ситуации
-- (стол и стул — человек сидит на стуле за столом, чтобы поесть, поработать…). Сходство «по назначению вместе» —
-- отдельный слой рядом с родом, строением, функциями ролей и параметрами.
CREATE TABLE IF NOT EXISTS rita_together (
  id        VARCHAR(40) PRIMARY KEY,
  frame_ru  VARCHAR(200) NOT NULL,   -- как вещи работают вместе: «человек сидит на стуле за столом»
  source    VARCHAR(60) NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_together_part (
  scene     VARCHAR(40) NOT NULL,
  concept   VARCHAR(60) NOT NULL,    -- вещь или её род
  role_ru   VARCHAR(80) NOT NULL,    -- её роль в ситуации: «на чём сидят», «за чем»
  source    VARCHAR(60) NOT NULL,
  PRIMARY KEY (scene, concept)
);
CREATE TABLE IF NOT EXISTS rita_together_act (
  scene     VARCHAR(40) NOT NULL,
  ord       INTEGER NOT NULL,
  act_ru    VARCHAR(120) NOT NULL,   -- занятие в инфинитиве: «поесть», «провести переговоры»
  source    VARCHAR(60) NOT NULL,
  PRIMARY KEY (scene, ord)
);

-- Летопись (D-178m): Алиса непрерывным потоком рассказывает большие истории — Вселенная вперёд и назад, эволюция,
-- технологии и наука, математика; Рита читает каждую часть: незнакомое заводит, знакомое сверяет и уточняет. Части по
-- порядку — лента времени потока: какие понятия в какой эпохе, что подтвердилось, что спорно.
CREATE TABLE IF NOT EXISTS rita_chronicle (
  stream   VARCHAR(20) NOT NULL,     -- поток: universe, universe_back, evolution, technology, math
  part     INTEGER NOT NULL,         -- номер части по порядку рассказа
  round    INTEGER NOT NULL DEFAULT 1,  -- проход: после конца истории — заново, подробнее
  at       VARCHAR(30) NOT NULL,
  epoch    VARCHAR(200),             -- эпоха части словами Алисы
  text     TEXT NOT NULL,
  concepts TEXT,                     -- понятия картины мира, встреченные в части (JSON)
  stats    TEXT,                     -- подтверждено / уточнено / спорно / новое (JSON)
  PRIMARY KEY (stream, part)
);

-- Разбор рассказа в три варианта (D-183m, RitaParse): псевдокод учителя, разбор Риты, третий вариант Риты, проверка
-- учителя по строкам. Сколько совпало и сколько Рита ошиблась — видно, чему ей учиться.
CREATE TABLE IF NOT EXISTS rita_parse (
  concept  VARCHAR(60) NOT NULL,     -- понятие, при котором рассказ
  at       VARCHAR(30) NOT NULL,
  run      VARCHAR(60) NOT NULL,
  alice    TEXT,                     -- псевдокод учителя
  rita     TEXT,                     -- разбор Риты (строки)
  third    TEXT,                     -- третий вариант с пометками «оба / Алиса / моё» (JSON)
  verdict  TEXT,                     -- ответ учителя
  stats    TEXT,                     -- совпало, только у учителя, только у Риты, записано, ошибок (JSON)
  PRIMARY KEY (concept, run)
);
-- Уроки разбора: строка третьего варианта, которую учитель отверг, — где и почему; по пометке видно, чья ошибка.
CREATE TABLE IF NOT EXISTS rita_parse_lesson (
  concept  VARCHAR(60) NOT NULL,
  n        INTEGER NOT NULL,
  line     VARCHAR(300) NOT NULL,
  origin   VARCHAR(10) NOT NULL,     -- оба | Алиса | моё
  why      TEXT,
  at       VARCHAR(30) NOT NULL,
  PRIMARY KEY (concept, n, at)
);
-- Журнал слабых мест (D-183m): учитель отмечает ошибки мышления Риты по видам — местоимение, значение слова, вид
-- связи, род, лишнее, пропуск, форма слова, нелепость; повторяющееся видно сводкой и прорабатывается первым.
CREATE TABLE IF NOT EXISTS rita_weak (
  id       INTEGER PRIMARY KEY AUTOINCREMENT,
  at       VARCHAR(30) NOT NULL,
  kind     VARCHAR(30) NOT NULL,     -- вид ошибки
  example  VARCHAR(400) NOT NULL,    -- строка или предложение, где ошиблась
  note     TEXT,                     -- в чём слабое место, словами учителя
  concept  VARCHAR(60),
  source   VARCHAR(60) NOT NULL      -- кто отметил: alice:parse:<run>, auto
);
-- Правила разбора, выученные на примерах учителя (D-184m): Алиса выделила связь, Рита — нет, проверка подтвердила;
-- в предложении рассказа нашлось, каким глаголом, предлогом и падежом значение связано с предметом, — кандидат
-- правила для RitaExtract. Подтвердилось в двух разных рассказах — включается (active); строки, которые учитель
-- отверг, — против (fail); против больше, чем за, — выключается.
CREATE TABLE IF NOT EXISTS rita_extract_learn (
  scheme   VARCHAR(16) NOT NULL,     -- verb | copula_attr
  head     VARCHAR(40) NOT NULL DEFAULT '',
  prep     VARCHAR(20) NOT NULL DEFAULT '',
  gram     VARCHAR(8) NOT NULL DEFAULT '',
  rel      VARCHAR(30) NOT NULL,
  theme    VARCHAR(8) NOT NULL DEFAULT 'subj',
  support  INTEGER NOT NULL DEFAULT 0,  -- разных рассказов, где подтвердилось
  fail     INTEGER NOT NULL DEFAULT 0,  -- строк по правилу, отвергнутых учителем
  status   VARCHAR(10) NOT NULL DEFAULT 'candidate',   -- candidate | active | off
  seen     TEXT,                     -- понятия рассказов (JSON), пример
  at       VARCHAR(30) NOT NULL,
  PRIMARY KEY (scheme, head, prep, gram, rel)
);
-- Курс (D-187m): циклы «десять лекций — укомплектование — ревизия». Лекция учителя о теме, которой нет в картине мира
-- или которая бедно освещена; гипотезы Риты (своё чтение и аналогия с видами того же рода) — до проверки.
CREATE TABLE IF NOT EXISTS rita_lecture (
  id       VARCHAR(80) PRIMARY KEY,  -- <run>|<цикл>|<номер>
  cycle    INTEGER NOT NULL,
  topic    VARCHAR(120) NOT NULL,    -- тема словами
  concept  VARCHAR(60),              -- понятие темы (заведено по шифру, если не было)
  why      VARCHAR(40),              -- нет в базе | мало связей
  text     TEXT NOT NULL,
  hyp      TEXT,                     -- гипотезы Риты до проверки (JSON строк)
  stats    TEXT,                     -- итог укомплектования и ревизии (JSON)
  at       VARCHAR(30) NOT NULL
);
-- Экзамен (D-188m): постоянные 200 вопросов с эталонами (Rita/exam/exam-200.json) — мера того, на что Рита отвечает,
-- а не сколько записано. Прогон — строка: верно, честное «не знаю», ошибка; по видам вопросов; ответы.
CREATE TABLE IF NOT EXISTS rita_exam (
  id       VARCHAR(80) PRIMARY KEY,  -- метка прогона
  at       VARCHAR(30) NOT NULL,
  total    INTEGER NOT NULL,
  ok       INTEGER NOT NULL,
  unknown  INTEGER NOT NULL,
  wrong    INTEGER NOT NULL,
  by_cat   TEXT,                     -- {вид: {ok, unknown, wrong}} (JSON)
  items    TEXT                      -- [{id, q, reply, verdict}] (JSON)
);

-- Индексы мышления (D-292r): мышление должно работать одинаково быстро при любом объёме картины мира. Каждый индекс —
-- запрос, который профиль (php Rita/tools/sql-profile.php) показывал проходом таблицы целиком или сортировкой во
-- временном дереве; с ростом данных его время росло линейно.
CREATE INDEX IF NOT EXISTS rita_relation_walk ON rita_relation(subj, rel, n, obj);
CREATE INDEX IF NOT EXISTS rita_relation_obj ON rita_relation(obj, rel);
CREATE INDEX IF NOT EXISTS rita_domain_member_concept ON rita_domain_member(concept, domain);
CREATE INDEX IF NOT EXISTS rita_domain_parent ON rita_domain(parent);
CREATE INDEX IF NOT EXISTS rita_event_verb ON rita_event(verb);
CREATE INDEX IF NOT EXISTS rita_event_subj ON rita_event(subj);
CREATE INDEX IF NOT EXISTS rita_causal_effect ON rita_causal(effect, n);
CREATE INDEX IF NOT EXISTS rita_concept_head ON rita_concept(head, class);
CREATE INDEX IF NOT EXISTS rita_essence_kind ON rita_essence(kind, concept, n);
