-- База знаний из прочитанного: сортировка декодированного смысла (Rita/docs/78-KNOWLEDGE-SORT.md, D-393p, E-112).
-- Слово владельца: предложение — сжатая абстракция, закодированный смысл; его надо развернуть в сущности и связи и
-- разложить по местам: кто (сущность, имена, свойства), что произошло (событие на шкале времени), что стало известно
-- (утверждение, закон), как к этому пришли (цепочка событий), к какой области и к какому смыслу это относится.
-- Порядок работы — код `Rita/brain/language/understanding/RitaKnow.php`; все правила — строки этой таблицы и `rita_order`.
-- Весов и вероятностей здесь нет: правило либо подошло, либо нет; у каждой строки знания записано правило, которое её создало.
-- Откат одним признаком: UPDATE rita_order SET dir = 'off' WHERE tbl = 'guard' AND key_name = 'know'.

-- Источник знания: текст, книга, реплика. Идентификатор — тот же, что у работы базы смысла (rita_gist_work.work).
CREATE TABLE IF NOT EXISTS rita_know_source (
  id       VARCHAR(80) PRIMARY KEY,   -- text:<хеш>, book:<id>
  title    VARCHAR(200) NOT NULL,
  kind     VARCHAR(20) NOT NULL,      -- text | sentence | book
  author   VARCHAR(120) NOT NULL DEFAULT '',  -- кто говорит: сущность-автор, если известен
  hero     VARCHAR(120) NOT NULL DEFAULT '',  -- главная сущность источника
  domain   VARCHAR(60) NOT NULL DEFAULT '',   -- предметная область источника (dom:*)
  facts    INTEGER NOT NULL DEFAULT 0,        -- сколько фактов смысла разобрано
  sorted   INTEGER NOT NULL DEFAULT 0,        -- сколько из них разложено по местам
  status   VARCHAR(12) NOT NULL DEFAULT 'session',  -- session — временная память (П-246); confirmed ставит супервизор
  at       VARCHAR(30) NOT NULL
);

-- Сущность: отдельное лицо, место, вещь, вещество, идея. scope: named — названа именем, одна на все источники;
-- instance — безымянный участник одного источника («царь» этого рассказа); concept — понятие картины мира как таковое.
CREATE TABLE IF NOT EXISTS rita_know_entity (
  id       VARCHAR(120) PRIMARY KEY,  -- ke:архимед | ki:text:ab12:obj:tsar | obj:water
  kind     VARCHAR(20) NOT NULL,      -- вид сущности (rita_know_term, grp = entity)
  scope    VARCHAR(10) NOT NULL,      -- named | instance | concept
  code     VARCHAR(80) NOT NULL DEFAULT '',   -- понятие картины мира, если есть: obj:tsar
  label    VARCHAR(160) NOT NULL,     -- как назвать
  rule     VARCHAR(40) NOT NULL DEFAULT '',   -- правило, определившее вид
  status   VARCHAR(12) NOT NULL DEFAULT 'session',
  source   VARCHAR(80) NOT NULL       -- где встречена впервые
);

-- Имена сущности: имя, звание, форма слова из текста. Одна сущность — много имён; поиск сущности идёт по этой таблице.
CREATE TABLE IF NOT EXISTS rita_know_name (
  entity   VARCHAR(120) NOT NULL,
  name     VARCHAR(160) NOT NULL,     -- в нижнем регистре, «ё» как «е»
  part     VARCHAR(10) NOT NULL,      -- name | title | form
  source   VARCHAR(80) NOT NULL,
  PRIMARY KEY (entity, name)
);

-- Свойство сущности: кем является, какая, когда и где родилась. Значение — слово или адрес (понятие, сущность).
CREATE TABLE IF NOT EXISTS rita_know_prop (
  entity   VARCHAR(120) NOT NULL,
  attr     VARCHAR(20) NOT NULL,      -- вид свойства (rita_know_term, grp = attr)
  value    VARCHAR(160) NOT NULL,     -- obj:scientist | греческий | -287
  ref      VARCHAR(120) NOT NULL DEFAULT '',  -- сущность-значение, если значение — сущность (место рождения)
  y_from   INTEGER,                   -- год на шкале времени, до нашей эры — со знаком минус
  y_to     INTEGER,
  fact     INTEGER NOT NULL DEFAULT -1,       -- номер факта базы смысла — откуда
  rule     VARCHAR(40) NOT NULL,
  status   VARCHAR(12) NOT NULL DEFAULT 'session',
  source   VARCHAR(80) NOT NULL,
  PRIMARY KEY (entity, attr, value, source)
);

-- Контекст: рамка «где, когда, о ком», внутри которой идут события. Новый контекст — новое время, место или эпизод.
CREATE TABLE IF NOT EXISTS rita_know_context (
  id       VARCHAR(100) PRIMARY KEY,  -- kc:<источник>:<номер>
  source   VARCHAR(80) NOT NULL,
  n        INTEGER NOT NULL,
  ep       INTEGER NOT NULL DEFAULT 0,        -- эпизод (абзац)
  place    VARCHAR(120) NOT NULL DEFAULT '',  -- сущность-место
  y_from   INTEGER,
  y_to     INTEGER,
  when_ru  VARCHAR(80) NOT NULL DEFAULT '',
  about    VARCHAR(120) NOT NULL DEFAULT ''   -- о ком: деятель первого события
);

-- Событие: что произошло. Время — годы на общей шкале (RitaTime); time_by — откуда время: text (сказано), life (между
-- рождением и смертью деятеля), '' — неизвестно. ord — место на шкале времени внутри источника.
CREATE TABLE IF NOT EXISTS rita_know_event (
  id       VARCHAR(100) PRIMARY KEY,  -- kv:<источник>:<номер факта>
  source   VARCHAR(80) NOT NULL,
  n        INTEGER NOT NULL,          -- номер факта базы смысла
  context  VARCHAR(100) NOT NULL DEFAULT '',
  class    VARCHAR(20) NOT NULL,      -- вид события (rita_know_term, grp = event)
  act      VARCHAR(80) NOT NULL,      -- код действия: act:see | verb:открыть
  agent    VARCHAR(120) NOT NULL DEFAULT '',
  y_from   INTEGER,
  y_to     INTEGER,
  when_ru  VARCHAR(80) NOT NULL DEFAULT '',
  time_by  VARCHAR(10) NOT NULL DEFAULT '',
  ord      INTEGER NOT NULL DEFAULT 0,
  mode     VARCHAR(10) NOT NULL DEFAULT 'fact',  -- fact — произошло; intent — задумано (цель, поручение); seen — увидено кем-то
  neg      INTEGER NOT NULL DEFAULT 0,
  text     TEXT NOT NULL,             -- событие словами (декодировано из кодов)
  rule     VARCHAR(40) NOT NULL,
  status   VARCHAR(12) NOT NULL DEFAULT 'session'
);

-- Участники события по ролям: agent, patient, recipient, place, dir, from, path, instrument, with, topic…
CREATE TABLE IF NOT EXISTS rita_know_role (
  event    VARCHAR(100) NOT NULL,
  role     VARCHAR(12) NOT NULL,
  n        INTEGER NOT NULL DEFAULT 1,
  entity   VARCHAR(120) NOT NULL,
  prep     VARCHAR(16) NOT NULL DEFAULT '',
  source   VARCHAR(80) NOT NULL,
  PRIMARY KEY (event, role, n)
);

-- Утверждение: то, что стало известно, — содержание знания, не привязанное к минуте («тело вытесняет воду»).
-- holder — кто это понял или сказал; origin — событие, в котором это понято.
CREATE TABLE IF NOT EXISTS rita_know_statement (
  id       VARCHAR(100) PRIMARY KEY,  -- ks:<источник>:<номер факта>
  source   VARCHAR(80) NOT NULL,
  n        INTEGER NOT NULL,
  kind     VARCHAR(12) NOT NULL,      -- вид утверждения (rita_know_term, grp = stmt): claim | law
  subj     VARCHAR(120) NOT NULL DEFAULT '',
  act      VARCHAR(80) NOT NULL,
  obj      VARCHAR(120) NOT NULL DEFAULT '',
  neg      INTEGER NOT NULL DEFAULT 0,
  holder   VARCHAR(120) NOT NULL DEFAULT '',
  origin   VARCHAR(100) NOT NULL DEFAULT '',
  text     TEXT NOT NULL,
  rule     VARCHAR(40) NOT NULL,
  status   VARCHAR(12) NOT NULL DEFAULT 'session'
);

-- Связи между сущностями, событиями и утверждениями: next (затем), led_to (привело к), goal (ради чего),
-- content (что именно увидел или понял), discovered (открыл), states (закон гласит), title_of и другие (grp = rel).
CREATE TABLE IF NOT EXISTS rita_know_link (
  a        VARCHAR(120) NOT NULL,
  rel      VARCHAR(20) NOT NULL,
  b        VARCHAR(120) NOT NULL,
  rule     VARCHAR(40) NOT NULL,
  status   VARCHAR(12) NOT NULL DEFAULT 'session',
  source   VARCHAR(80) NOT NULL,
  PRIMARY KEY (a, rel, b, source)
);

-- Сортировка: к чему относится единица знания. axis: domain — предметная область (dom:*), domain? — равные области, выбор
-- не сделан; facet — смысл
-- (биография, наблюдение, открытие, знание, описание, поручение, рассказ). basis — на чём основано: понятия-свидетели.
CREATE TABLE IF NOT EXISTS rita_know_sort (
  item     VARCHAR(120) NOT NULL,     -- сущность, событие, утверждение или источник
  axis     VARCHAR(8) NOT NULL,       -- domain | facet
  value    VARCHAR(60) NOT NULL,
  basis    VARCHAR(200) NOT NULL DEFAULT '',
  rule     VARCHAR(40) NOT NULL,
  source   VARCHAR(80) NOT NULL,
  PRIMARY KEY (item, axis, value, source)
);

-- Неразложенное: факт, к которому не подошло ни одно правило, или поправка разбора. Нестыковка — признак
-- недостающего правила: строка не теряется, а ждёт разбора группами (why — класс причины).
CREATE TABLE IF NOT EXISTS rita_know_unsorted (
  source   VARCHAR(80) NOT NULL,
  n        INTEGER NOT NULL,
  why      VARCHAR(40) NOT NULL,
  text     TEXT NOT NULL,
  PRIMARY KEY (source, n, why)
);

-- Противоречие источников (RitaKnowInfer, D-395p): свойство с одним значением названо по-разному или одно утверждение
-- сказано с отрицанием и без. Оба значения остаются в базе; вывод из спорного свойства не делается; решает супервизор.
CREATE TABLE IF NOT EXISTS rita_know_conflict (
  id       VARCHAR(250) PRIMARY KEY,
  kind     VARCHAR(10) NOT NULL,      -- prop | statement
  subject  VARCHAR(120) NOT NULL,     -- сущность или утверждение
  attr     VARCHAR(20) NOT NULL,
  a_value  VARCHAR(160) NOT NULL,
  a_source VARCHAR(80) NOT NULL,
  b_value  VARCHAR(160) NOT NULL,
  b_source VARCHAR(80) NOT NULL,
  rule     VARCHAR(40) NOT NULL,
  status   VARCHAR(12) NOT NULL DEFAULT 'open'
);

-- Словарь сортировки: виды сущностей, событий, утверждений, связей, свойств, смыслов и их названия.
DROP TABLE IF EXISTS rita_know_term;
CREATE TABLE rita_know_term (
  grp      VARCHAR(8) NOT NULL,       -- entity | event | stmt | rel | attr | facet | role
  id       VARCHAR(20) NOT NULL,
  n        INTEGER NOT NULL,
  name_ru  VARCHAR(60) NOT NULL,
  note_ru  TEXT,
  PRIMARY KEY (grp, id)
);
INSERT INTO rita_know_term (grp, id, n, name_ru, note_ru) VALUES
 ('entity', 'person',    1, 'лицо', 'человек: имя, кем является, когда жил'),
 ('entity', 'being',     2, 'живое существо', NULL),
 ('entity', 'plant',     9, 'растение', NULL),
 ('entity', 'place',     3, 'место', 'город, страна, местность'),
 ('entity', 'idea',      4, 'идея', 'закон, теория, формула, открытие — знание как предмет'),
 ('entity', 'substance', 5, 'вещество', NULL),
 ('entity', 'quantity',  6, 'величина', NULL),
 ('entity', 'thing',     7, 'предмет', NULL),
 ('entity', 'notion',    8, 'понятие', 'всё остальное: понятие без более точного вида'),
 ('event', 'birth',      1, 'рождение', NULL),
 ('event', 'death',      2, 'смерть', NULL),
 ('event', 'being',      3, 'описание', 'связка: кем или каким является — свойство, а не событие'),
 ('event', 'perception', 4, 'наблюдение', 'увидел, заметил, услышал'),
 ('event', 'insight',    5, 'понимание', 'понял, догадался, сообразил'),
 ('event', 'discovery',  6, 'открытие', 'открыл, вывел, доказал, сформулировал'),
 ('event', 'creation',   7, 'создание', 'изобрёл, построил, написал'),
 ('event', 'order',      8, 'поручение', 'поручил, велел, попросил'),
 ('event', 'speech',     9, 'речь', 'сказал, написал, что…'),
 ('event', 'motion',    10, 'перемещение', NULL),
 ('event', 'action',    11, 'действие', 'вид по умолчанию'),
 ('stmt', 'claim',       1, 'утверждение', 'общее утверждение о мире'),
 ('stmt', 'law',         2, 'закон', 'утверждение, названное законом, правилом, теоремой'),
 ('rel', 'next',         1, 'затем', 'следующее событие того же деятеля'),
 ('rel', 'led_to',       2, 'привело к', 'шаг пути к знанию'),
 ('rel', 'goal',         3, 'ради', 'событие и его цель'),
 ('rel', 'content',      4, 'что именно', 'содержание наблюдения, понимания, речи'),
 ('rel', 'discovered',   5, 'открыл', 'лицо и его открытие'),
 ('rel', 'created',      6, 'создал', NULL),
 ('rel', 'states',       7, 'гласит', 'идея и её утверждение'),
 ('rel', 'ordered',      8, 'поручил', 'кто кому поручил'),
 ('rel', 'cause',        9, 'потому что', 'причина, названная в тексте'),
 ('attr', 'is_a',        1, 'кто это', NULL),
 ('attr', 'trait',       2, 'какой', NULL),
 ('attr', 'title',       3, 'звание', NULL),
 ('attr', 'born',        4, 'год рождения', NULL),
 ('attr', 'born_in',     5, 'место рождения', NULL),
 ('attr', 'died',        6, 'год смерти', NULL),
 ('attr', 'died_in',     7, 'место смерти', NULL),
 ('attr', 'about',       8, 'о чём', 'идея — о каком понятии'),
 ('attr', 'lived',       9, 'прожито лет', 'выведено: между рождением и смертью'),
 ('attr', 'century',    10, 'век', 'выведено: по году рождения'),
 ('attr', 'field',      11, 'область знаний', 'выведено: по области открытий'),
 ('rel', 'same_as',     11, 'это известный закон', 'идея из прочитанного — закон картины мира'),
 ('rel', 'agrees',      10, 'согласуется с', 'то же утверждение в другом источнике'),
 ('facet', 'biography',  1, 'биография', NULL),
 ('facet', 'observation',2, 'наблюдение', NULL),
 ('facet', 'discovery',  3, 'открытие', NULL),
 ('facet', 'knowledge',  4, 'знание', NULL),
 ('facet', 'description',5, 'описание', NULL),
 ('facet', 'task',       6, 'поручение', NULL),
 ('facet', 'story',      7, 'рассказ', 'смысл по умолчанию'),
 ('role', 'agent',       1, 'кто', NULL),
 ('role', 'patient',     2, 'что', NULL),
 ('role', 'recipient',   3, 'кому', NULL),
 ('role', 'place',       4, 'где', NULL),
 ('role', 'dir',         5, 'куда', NULL),
 ('role', 'from',        6, 'откуда', NULL),
 ('role', 'path',        7, 'через что', NULL),
 ('role', 'instrument',  8, 'чем', NULL),
 ('role', 'with',        9, 'с кем', NULL),
 ('role', 'topic',      10, 'о чём', NULL);

-- Правила сортировки. stage — ступень декодера; внутри ступени правила идут по n, берётся первое подошедшее
-- (кроме ступеней prop, link и chain — там срабатывают все подошедшие). cond и make — пары «ключ=значение» через «;»,
-- варианты значения — через «|». Пустое условие подходит всегда.
--   kind   — вид сущности. Условия: prefix (name, obj, word…), isa (род в картине мира), role (в какой роли встречалась),
--            noagent=1 (ни разу не деятель). Итог: kind.
--   person — действия, которые совершает только лицо. Условие: class. Имя, прочитанное понятием, становится именем.
--   place  — события, где место — имя собственное. Условие: class.
--   scope  — у каких видов безымянный участник — отдельный участник источника, а не понятие вообще. Условие: kind.
--   event  — вид события. Условия: act (код действия). Итог: class; patient_kind — вид объекта (открытие → идея).
--   stmt   — что считать утверждением. Условия: tense (pres), inside (вид события-носителя), agent (person | other),
--            under (понятие, под которым названа идея). Итог: kind.
--   prop   — свойства из события. Условия: class. Итог: attr; of — чьё (agent | patient); time=1 — год события;
--            value — откуда значение (comp — именная часть, mod — признак при ней, place — место события).
--   link   — связи из события. Условия: class. Итог: rel, a, b — роли (agent, patient, recipient).
--   chain  — путь к знанию: два соседних события одного деятеля. Условия: from, to (виды событий). Итог: rel;
--            bind=states — идея второго события гласит содержание первого.
--   time   — время без даты. Условие: has (свойства деятеля). Итог: by.
--   facet  — смысл единицы. Условия: class, stmt. Итог: facet.
--   domain — область по смыслу, когда понятия-свидетели области не называют. Условия: facet. Итог: domain.
--   law    — сверка идеи с законами картины мира (RitaKnowInfer::world). Итог: by — признак совпадения.
--   surname — фамилия по окончанию слова. Условие: end. Слово после имени — фамилия в именительном падеже.
--   infer  — вывод нового из разложенного (RitaKnowInfer). Условия: has (свойства с годом) или link (связи сущности).
--            Итог: attr и calc — расчёт (span, century, domain).
--   name   — начальная форма имени, которого нет в словаре. Условия: prep, end. Итог: end.
DROP TABLE IF EXISTS rita_know_rule;
CREATE TABLE rita_know_rule (
  id       VARCHAR(40) PRIMARY KEY,
  stage    VARCHAR(8) NOT NULL,
  n        INTEGER NOT NULL,
  cond     VARCHAR(400) NOT NULL DEFAULT '',
  make     VARCHAR(200) NOT NULL,
  active   INTEGER NOT NULL DEFAULT 1,
  note_ru  TEXT
);
INSERT INTO rita_know_rule (id, stage, n, cond, make, note_ru) VALUES
 ('kind.name_place',  'kind', 10, 'prefix=name;role=place|dir|from|path;noagent=1', 'kind=place', 'имя только при предлоге места и ни разу не деятель — место: «в Сиракузах»'),
 ('kind.name_person', 'kind', 20, 'prefix=name', 'kind=person', 'имя — лицо'),
 ('kind.narrator',    'kind', 25, 'prefix=ptr', 'kind=person', 'рассказчик'),
 ('kind.human',       'kind', 30, 'isa=obj:human', 'kind=person', 'род — человек: царь, учёный, мальчик'),
 ('kind.place',       'kind', 40, 'isa=obj:place|obj:territory|obj:settlement|obj:country|obj:building', 'kind=place', 'род — место'),
 ('kind.idea',        'kind', 50, 'isa=obj:knowledge|obj:law|obj:theory|obj:theorem|obj:formula|obj:principle|obj:hypothesis|obj:method', 'kind=idea', 'род — знание: закон, теория, формула'),
 ('kind.quantity',    'kind', 55, 'isa=obj:physical_quantity|obj:quantity', 'kind=quantity', 'род — величина'),
 ('kind.substance',   'kind', 60, 'isa=obj:substance', 'kind=substance', 'род — вещество'),
 ('kind.plant',       'kind', 64, 'isa=obj:plant', 'kind=plant', 'род — растение'),
 ('kind.being',       'kind', 65, 'isa=obj:animal|obj:living', 'kind=being', 'род — живое'),
 ('kind.thing',       'kind', 70, 'isa=obj:thing|obj:artifact|obj:device', 'kind=thing', 'род — предмет'),
 ('kind.notion',      'kind', 99, '', 'kind=notion', 'иначе — понятие'),

 ('person.act',       'person', 10, 'class=birth|death|insight|discovery|creation|speech|order', 'as=name', 'родиться, понять, открыть, сказать, поручить может только лицо: слово с большой буквы при таком действии — имя, а не понятие'),

 ('place.proper',     'place', 10, 'class=birth|death', 'as=name', 'место рождения и смерти — имя собственное: слово с большой буквы, прочитанное понятием, — имя места'),

 ('scope.individual', 'scope', 10, 'kind=person|being', 'scope=instance', 'безымянный человек или зверь рассказа — отдельный участник этого источника'),

 ('event.birth',      'event', 10, 'act=verb:родиться|verb:рождаться', 'class=birth', 'родился'),
 ('event.death',      'event', 20, 'act=verb:умереть|verb:скончаться|verb:погибнуть|act:die', 'class=death', 'умер'),
 ('event.being',      'event', 30, 'act=act:be|verb:являться|verb:стать|verb:становиться', 'class=being', 'связка: кем был'),
 ('event.perception', 'event', 40, 'act=act:see|act:watch|act:notice|act:hear|act:observe|verb:увидеть|verb:видеть|verb:заметить|verb:замечать|verb:наблюдать|verb:услышать|verb:обнаружить', 'class=perception', 'наблюдение'),
 ('event.insight',    'event', 50, 'act=act:understand|verb:понять|verb:догадаться|verb:сообразить|verb:осознать|verb:заключить|verb:предположить', 'class=insight', 'понимание'),
 ('event.discovery',  'event', 60, 'act=verb:открыть|verb:открывать|verb:вывести|verb:доказать|verb:сформулировать|verb:установить|verb:обосновать|act:prove|act:discover', 'class=discovery;patient_kind=idea', 'открытие: объект — идея'),
 ('event.creation',   'event', 70, 'act=verb:изобрести|verb:создать|verb:построить|verb:придумать|verb:написать|verb:основать|act:invent|act:create|act:build', 'class=creation', 'создание'),
 ('event.order',      'event', 80, 'act=verb:поручить|verb:велеть|verb:приказать|verb:попросить|verb:просить|act:ask_for|act:order', 'class=order', 'поручение'),
 ('event.speech',     'event', 90, 'act=act:say|act:tell|verb:сказать|verb:говорить|verb:писать|verb:утверждать|verb:учить|verb:воскликнуть|verb:закричать', 'class=speech', 'речь'),
 ('event.motion',     'event', 95, 'act=act:go|act:come|act:move|verb:погрузиться|verb:войти|verb:выйти|verb:приехать|verb:уехать|verb:вернуться|verb:отправиться|verb:побежать|verb:выскочить', 'class=motion', 'перемещение'),
 ('event.action',     'event', 99, '', 'class=action', 'иначе — действие'),

 ('stmt.insight',     'stmt', 10, 'tense=pres;inside=insight|speech|perception', 'kind=claim', 'понял, что тело вытесняет воду: содержание в настоящем времени — утверждение о мире'),
 ('stmt.general',     'stmt', 20, 'tense=pres;agent=other', 'kind=claim', 'настоящее время и деятель — не лицо: «вода кипит при ста градусах» — утверждение, а не событие'),
 ('stmt.law',         'stmt', 30, 'under=obj:law|obj:theorem|obj:principle|obj:formula|obj:theory', 'kind=law', 'утверждение, которое гласит названный закон'),

 ('prop.born',        'prop', 10, 'class=birth', 'attr=born;of=agent;time=1', 'год рождения'),
 ('prop.born_in',     'prop', 11, 'class=birth', 'attr=born_in;of=agent;value=place', 'место рождения'),
 ('prop.died',        'prop', 20, 'class=death', 'attr=died;of=agent;time=1', 'год смерти'),
 ('prop.died_in',     'prop', 21, 'class=death', 'attr=died_in;of=agent;value=place', 'место смерти'),
 ('prop.is_a',        'prop', 30, 'class=being', 'attr=is_a;of=agent;value=comp', 'кем был: именная часть сказуемого'),
 ('prop.trait',       'prop', 31, 'class=being', 'attr=trait;of=agent;value=mod', 'каким был: признак при именной части'),

 ('link.discovered',  'link', 10, 'class=discovery', 'rel=discovered;a=agent;b=patient', 'лицо открыло идею'),
 ('link.created',     'link', 20, 'class=creation', 'rel=created;a=agent;b=patient', 'лицо создало'),
 ('link.ordered',     'link', 30, 'class=order', 'rel=ordered;a=agent;b=recipient', 'кто кому поручил'),

 ('chain.seen_then',  'chain', 10, 'from=motion|action;to=perception', 'rel=led_to', 'сделал — и увидел: действие привело к наблюдению'),
 ('chain.see_grasp',  'chain', 20, 'from=perception;to=insight', 'rel=led_to', 'увидел — и понял: наблюдение привело к пониманию'),
 ('chain.grasp_law',  'chain', 30, 'from=insight;to=discovery', 'rel=led_to;bind=states', 'понял — и открыл: понятое и есть содержание открытия'),
 ('chain.see_law',    'chain', 40, 'from=perception;to=discovery', 'rel=led_to;bind=states', 'увидел — и открыл'),
 ('chain.stmt_law',   'chain', 45, 'from=statement;to=discovery', 'rel=states', 'утверждение прямо перед открытием того же лица — содержание открытия'),
 ('chain.order_act',  'chain', 50, 'from=order;to=motion|action|perception', 'rel=led_to', 'поручили — и тот, кому поручили, действует'),

 ('time.life',        'time', 10, 'has=born,died', 'by=life', 'событие без даты у лица с годами жизни — между рождением и смертью'),

 ('facet.biography',  'facet', 10, 'class=birth|death|being', 'facet=biography', NULL),
 ('facet.observation','facet', 20, 'class=perception', 'facet=observation', NULL),
 ('facet.discovery',  'facet', 30, 'class=insight|discovery|creation', 'facet=discovery', NULL),
 ('facet.task',       'facet', 40, 'class=order', 'facet=task', NULL),
 ('facet.knowledge',  'facet', 50, 'stmt=claim|law', 'facet=knowledge', NULL),
 ('facet.story',      'facet', 99, '', 'facet=story', NULL),

 ('domain.biography', 'domain', 10, 'facet=biography|task', 'domain=dom:science.history', 'биография и события жизни лица — история, если понятия не называют другой области'),

 ('law.name',         'law', 10, '', 'by=name', 'название идеи совпало с названием закона картины мира'),
 ('law.terms',        'law', 20, '', 'by=terms', 'все слова названия идеи, кроме родового, есть в названии или формулировке закона, и такой закон один'),
 ('law.author',       'law', 30, '', 'by=author', 'по словам подошло несколько законов — берётся тот, где назван автор открытия'),

 ('surname.ru',       'surname', 10, 'end=ов|ев|ёв|ин|ын|ова|ева|ёва|ина|ына|ский|цкий|ская|цкая', 'as=surname', 'русская фамилия по окончанию: Павлов, Менделеев, Пушкин, Ковалевская'),

 ('infer.lived',      'infer', 10, 'has=born,died', 'attr=lived;calc=span', 'сколько лет прожил: год смерти минус год рождения (нулевого года нет)'),
 ('infer.century',    'infer', 20, 'has=born', 'attr=century;calc=century', 'век по году рождения'),
 ('infer.field',      'infer', 30, 'link=discovered|created', 'attr=field;calc=domain', 'область знаний лица — область его открытий'),

 ('name.loc_pl_hard', 'name', 10, 'prep=в|на|о|при;end=ах', 'end=ы', 'в Сиракузах — Сиракузы, в Афинах — Афины'),
 ('name.loc_pl_soft', 'name', 20, 'prep=в|на|о|при;end=ях', 'end=и', 'в Дельфях — Дельфи'),
 ('name.loc_ia',      'name', 30, 'prep=в|на|о|при;end=ии', 'end=ия', 'в Германии — Германия, во Франции — Франция');

DELETE FROM rita_order WHERE version = 1 AND tbl = 'guard' AND key_name IN ('know', 'know_talk');
DELETE FROM rita_order WHERE version = 1 AND tbl = 'know.single';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
 -- Свойства с одним значением: два разных значения в разных источниках — противоречие.
 ('know.single', 1, 1, 'born', '', NULL), ('know.single', 1, 2, 'died', '', NULL), ('know.single', 1, 3, 'born_in', '', NULL), ('know.single', 1, 4, 'died_in', '', NULL);
DELETE FROM rita_order WHERE version = 1 AND tbl IN ('know.time_find', 'know.time_norm', 'know.time_word', 'know.content', 'know.set', 'know.domain_from');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
 ('guard', 1, 126, 'know', 'on', 'сортировка прочитанного в базу знаний: сущности, события, утверждения, области (D-393p)'),
 ('guard', 1, 127, 'know_talk', 'on', 'разговор по базе знаний: карточка, путь к знанию, суть идеи, годы (D-394p)'),
 -- Запись времени в предложении: найденный кусок приводится к виду шкалы времени (rita_time_form) и читается RitaTime.
 ('know.time_find', 1, 1, 'year', '(?:около\s+|примерно\s+)?\d{1,4}\s+(?:году|года|год|г\.)(?:\s+до\s+(?:нашей\s+эры|н\.\s*э\.))?', 'в 287 году до нашей эры'),
 ('know.time_find', 1, 2, 'century', '(?:начале\s+|середине\s+|конце\s+)?(?:[IVXLC]+|\d{1,2})\s+(?:веке|века|век)(?:\s+до\s+(?:нашей\s+эры|н\.\s*э\.))?', 'в III веке до нашей эры'),
 ('know.time_norm', 1, 1, 'до\s+нашей\s+эры', 'до н. э.', 'полная запись эры — к записи шкалы'),
 ('know.time_norm', 1, 2, 'до\s+н\.\s*э\.', 'до н. э.', 'без пробела — к записи шкалы'),
 -- Слова записи времени: участником события такое слово не бывает («родился в 287 году до нашей эры» — не «родил эру»).
 ('know.time_word', 1, 1, 'эра', '', NULL),
 ('know.time_word', 1, 2, 'год', '', NULL),
 ('know.time_word', 1, 3, 'век', '', NULL),
 ('know.time_word', 1, 4, 'тысячелетие', '', NULL),
 -- Союз содержания: «увидел, что…», «понял, что…» — следующий факт предложения раскрывает, что именно.
 ('know.content', 1, 1, 'что', '', NULL),
 ('know.content', 1, 2, 'как', '', NULL),
 ('know.content', 1, 3, 'будто', '', NULL),
 -- Откуда берётся область источника: сначала понятия самого знания (утверждения и идеи), затем — участники событий.
 ('know.domain_from', 1, 1, 'idea', '', 'понятия открытой идеи: «закон», «сила» — первый ярус'),
 ('know.domain_from', 1, 2, 'knowledge', '', 'понятия и действия утверждений — второй ярус: выбирает между равными первого или один, если идей нет');
