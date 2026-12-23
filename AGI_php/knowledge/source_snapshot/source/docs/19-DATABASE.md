# 19. База данных: разметка памяти

Этот документ — договорённость о том, как устроена память Риты: какие в ней разделы, какие таблицы, что в каждом
поле, как адресуется строка, как память разворачивается на новой машине и как выученное возвращается в переносимую
SQL-ветку. Общие принципы слоёв памяти — [11-MEMORY](11-MEMORY.md); здесь — разметка. Схема мозга лежит в
`Rita/kb/80-brain-schema.sql`, начальные данные — `81`…`84-brain-*.sql`. Меняете поле — меняйте схему, этот документ и
проверку `Rita/tests/rita-brain.test.mjs` в одном коммите.

## 1. Принцип: данные отдельно от алгоритма

PHP-мозг ([20](20-PHP-BRAIN.md)) не знает ни одного слова, факта или правила выбора. Всё это — строки таблиц. Мозг
знает только **порядок стадий** и **как исполнять** строки: склеить основу с окончанием, проверить условие строки
ветвления, обойти связи графа. Поэтому:

- новое знание — новая строка, а не новая версия программы;
- ошибку ищут по адресу строки, которую след показал прочитанной ([15](15-TRACE.md));
- одна и та же база одинаково работает на MySQL сервера и на SQLite ноутбука и телефона.

## 2. Разделы памяти

| Раздел | Что | Таблицы | Кто пишет |
| --- | --- | --- | --- |
| **L** — язык | морфемы, леммы, парадигмы, окончания, правописание, исключения, значения слов, управление, согласование | `rita_pos`, `rita_paradigm`, `rita_ending`, `rita_lemma`, `rita_lemma_cand`, `rita_spelling`, `rita_wordform_exception`, `rita_sense`, `rita_govern`, `rita_agree`, `rita_affix`, `rita_root`, `rita_deriv` | человек, учитель, Рита — кандидатами |
| **W** — мир | контейнеры, типы связей, связи со статусом знания, сущность | `rita_concept`, `rita_rel_type`, `rita_relation`, `rita_essence`; прежние `rita_entity`, `rita_link`, `rita_fact`, `rita_formula` | человек, учитель, Рита — кандидатами |
| **A** — алгоритмы-данные | таблицы ветвлений, порядки, компетенции; программы минимальной машины | `rita_branch`, `rita_branch_active`, `rita_order`, `rita_competence`; `rita_mprog`, `rita_mstep`, `rita_mtest` ([03](03-MACHINE.md)) | человек; Рита — только кандидатами через реестр версий |
| **S** — речь | конструкции предложений каждого языка | `rita_construction` | человек; учитель — кандидатами |
| **M** — рабочая память и опыт | рабочая память сеанса, след мысли, эпизоды | `rita_wm`, `rita_trace`, `rita_episode` | только мозг |
| **P** — личная память | что собеседник сказал о себе | `rita_personal` | только мозг; в SQL-ветку не выгружается |
| **X** — лаборатория | задачи, гипотезы, эксперименты, варианты (раздел 9) | `rita_task`, `rita_task_node` (есть), `rita_hypothesis`, `rita_experiment`, `rita_variant` (план) | мозг в автономном режиме |

Компетенция ([02](02-ARCHITECTURE.md), раздел 5) называет разделы и корни графа, которые ей нужны: разговору — L, W,
S; расчёту — W и формулы; САПР — W, изделия и RCL. Так «PHP обращается к нужным разделам базы»: не к таблицам
вообще, а к тем, что перечислены у подключённой компетенции.

## 3. Соглашения

| Правило | Зачем |
| --- | --- |
| Один SQL для MySQL и SQLite: `CREATE TABLE IF NOT EXISTS`, `REPLACE INTO`, `DELETE … WHERE`, ключи `VARCHAR`, `INTEGER`, `TEXT` | одна SQL-ветка разворачивается везде, в том числе в браузере |
| Без `AUTO_INCREMENT`, хранимых процедур, триггеров | порядок и ключи — данные; логика — только в PHP |
| Первичный ключ — смысловой: `(lemma, n)`, `(subj, rel, obj)`, `(tbl, version, n)` | адрес строки читается человеком и одинаков на всех машинах |
| Числа — только целые; дробь — пара целых | одинаковый счёт на всех исполнителях ([03](03-MACHINE.md)) |
| Поле `status` у знаний: `kb`, `confirmed`, `candidate`, `given`, `hypothesis` | статус знания каждого утверждения ([07](07-THINKING.md), раздел 6) |
| Поле `source` у знаний: `kb`, `dialog:<сеанс>:<реплика>`, `guess:<алгоритм>#<строка>`, `teacher:<имя>`, `web:<адрес>` | откуда знание; без источника строка не пишется |
| Поле `rev` — ревизия памяти, на которой строка записана | сверка и откат ([11](11-MEMORY.md)) |
| Поле `note_ru` — зачем строка, словами для человека | таблицу читают как текст |
| Порядок строк — поле `n` | порядок — тоже знание: частное выше общего |

**Адрес ячейки** — `таблица:ключ`, части составного ключа через `|`, версия через `@`, строка через `#`:

```text
rita_sense:стол#1                         значение 1 слова «стол»
rita_relation:obj:table|has_part|obj:leg  связь «у стола есть ножка»
rita_branch:think.query@1#7               строка 7 версии 1 таблицы think.query
rita_construction:ru|count_typical        конструкция русского языка
rita_episode:<сеанс>|<реплика>            эпизод опыта
```

## 4. Раздел L — язык

### 4.1. Леммы и формы

`rita_lemma (lemma, pos, paradigm, stem, stem_past, gender, anim, aspect, trans, note_ru)` — начальная форма и
признаки (`03-grammar-schema.sql`). Форма строится так (алгоритм `RitaWord::inflect`):

1. есть строка `rita_wordform_exception (lemma, gram)` — берётся она (люди, ножек, зовут);
2. `gram = inf` у глагола — сама лемма;
3. винительный одушевлённых — из родительного (во множественном всегда, в единственном у мужского рода);
4. основа — `stem`, иначе лемма без окончания начальной формы; возвратный постфикс -ся снимается и возвращается
   после склейки (-ся после согласной, -сь после гласной); прошедшее время — от основы инфинитива или `stem_past`;
5. склейка основы и окончания `rita_ending (paradigm, gram)` с первым подходящим правилом `rita_spelling`.

```sql
CREATE TABLE IF NOT EXISTS rita_spelling (
  n        INTEGER PRIMARY KEY,      -- порядок применения
  after    VARCHAR(20) NOT NULL,     -- буквы конца основы: гкхжчшщ
  from_s   VARCHAR(4) NOT NULL,      -- начало окончания: ы
  to_s     VARCHAR(4) NOT NULL,      -- замена: и
  pos      VARCHAR(8) NOT NULL DEFAULT '*',
  note_ru  TEXT NOT NULL
);
```

Разбор (`RitaWord::analyze`) — обратный индекс тех же форм. Поэтому всё, что Рита умеет сказать, она умеет и
прочитать, и обратный разбор ответа ([08](08-GENERATION.md)) работает без отдельного словаря.

`rita_lemma_cand` — леммы, узнанные в разговоре или угаданные по концу слова (таблица `word.guess`), со статусом
`hypothesis` или `given` и источником. Они сразу участвуют в разборе и речи, а в `rita_lemma` попадают после
подтверждения.

### 4.2. Значения слов

```sql
CREATE TABLE IF NOT EXISTS rita_sense (
  lemma    VARCHAR(40) NOT NULL,
  n        INTEGER NOT NULL,           -- 1 — основное значение
  concept  VARCHAR(60) NOT NULL,       -- понятие графа: obj:table, act:know, q:what, rit:greeting, ptr:speaker
  class    VARCHAR(12) NOT NULL,       -- object | property | action | manner | quantity | relation | attitude | pointer | ritual | question
  register VARCHAR(12) NOT NULL DEFAULT 'common',
  lang     VARCHAR(8) NOT NULL DEFAULT 'ru',
  status   VARCHAR(12) NOT NULL DEFAULT 'kb',
  source   VARCHAR(80) NOT NULL DEFAULT 'kb',
  note_ru  TEXT,
  PRIMARY KEY (lemma, n)
);
```

Пространства имён понятий:

| Префикс | Что | Пример |
| --- | --- | --- |
| `obj:` | предмет, вещество, существо | `obj:table`, `obj:steel`, `obj:cat` |
| `prop:` | свойство | `prop:far`, `prop:wooden` |
| `act:` | действие | `act:solve_tasks`, `act:breathe` |
| `qty:` | величина | `qty:mass` ([13](13-SCIENCE.md)) |
| `q:` | вопросительное слово — какую роль ищут | `q:what`, `q:howmany`, `q:what_for` |
| `rit:` | ритуал речи | `rit:greeting`, `rit:thanks` |
| `ptr:` | указание и участники разговора | `ptr:speaker` (я), `ptr:addressee` (ты — Рита), `ptr:it` (тема) |
| `rel:` | отношение: предлог, союз | `rel:at` (у), `rel:from` (из) |
| `att:` | отношение говорящего | `att:not`, `att:need` |
| `num:` | число словом | `num:4` |
| `self:` | сама Рита | `self:rita` |
| `topic:`, `harm:` | темы вне назначения и вред ([23](23-SAFETY.md)) | `topic:politics`, `harm:weapon` |
| `new:` | понятие, узнанное в разговоре | `new:квазар` |
| `person:` | собеседник (личная память) | `person:<сеанс>` |

### 4.2a. Опечатки

`rita_key_near (k, near, layout)` — соседние клавиши раскладки ЙЦУКЕН; `rita_order` с таблицей `word.correct` —
порядок видов правки (перестановка, соседняя клавиша, гласные, лишняя буква, пропущенная, любая замена). Исправляется
только в слово, у которого есть смысл — значение или контейнер графа.

### 4.2b. Признаки кода

`rita_code_sign (n, sign, lang, note_ru)` — строка-признак программного кода и язык (`*` — общий признак, язык не
определяет). Сколько признаков — решает `input.kind`; язык — по большинству.

### 4.3. Управление и согласование

`rita_govern (head, prep, gram, role, ord)` — какой падеж требует предлог или слово и какую роль получает зависимое:
«у» + родительный → `owner`, «из» + родительный → `source`, «про» + винительный → `about`. По ней же разбор
ограничивает падежи слова после предлога. `rita_agree (dep_pos, head_pos, cats)` — что зависимое берёт у главного.

### 4.4. Большой словарь

Свой словарь (`rita_lemma`, около полутора тысяч лемм) написан руками и важнее. За ним — большой словарь
`Rita/lex/` (схема `00-lex-schema.sql`): около 167 тысяч лемм русского языка из OpenCorpora (CC BY-SA 3.0) — 88
тысяч существительных, 43 тысячи прилагательных, 31 тысяча глаголов, наречия, предлоги, союзы, частицы, а также
имена и названия мест отдельным файлом. Отфильтрованы мат, грубость, ошибки, сокращения, фамилии и отчества, жаргон
([Rita/lex/README.md](../lex/README.md)).

| Таблица | Ключ | Что |
| --- | --- | --- |
| `rita_lex_paradigm` | `id` | парадигма `lx_<хеш>`: 1020 наборов окончаний |
| `rita_lex_ending` | `(ending, paradigm, gram)` | окончание формы; ключ начинается с окончания |
| `rita_lex` | `(stem_n, lemma, paradigm)` | лемма: основа без ё, основа как пишется, часть речи, род, одушевлённость, вид, переходность, `kind` (`common` / `name`) |

Ключи устроены так, что поиск идёт по началу первичного ключа и вторичных индексов не нужно: форма = основа +
окончание, поэтому разбор перебирает разрезы слова, по окончанию находит парадигмы, а по основе — леммы. Разбор
одного слова — несколько обращений к ключу, доли миллисекунды. Форма строится склейкой записанной основы и окончания
(правила правописания уже учтены в данных).

У слова из большого словаря ещё нет значения в графе. Мозг даёт ему понятие `lex:<лемма>` и смысловой класс по
части речи (существительное — предмет, прилагательное — свойство, глагол — действие …): Рита понимает строение
фразы и честно отвечает «знаю слово, но пока не знаю, что это». Когда собеседник объясняет, `lex:` становится
контейнером `new:<лемма>` с уже известными формами — угадывать парадигму не нужно.

## 5. Раздел W — мир

### 5.1. Контейнер

```sql
CREATE TABLE IF NOT EXISTS rita_concept (
  id       VARCHAR(60) PRIMARY KEY,
  class    VARCHAR(12) NOT NULL,         -- object | property | action | quantity | agent | abstract
  head     VARCHAR(40) NOT NULL,         -- главная лемма имени
  mods     VARCHAR(120) NOT NULL DEFAULT '',   -- согласуемые слова: «думающий»
  tail     VARCHAR(120) NOT NULL DEFAULT '',   -- зависимые с формой: «задача:acc_pl», «для сидение:gen_sg»
  gender   VARCHAR(4),
  status   VARCHAR(12) NOT NULL DEFAULT 'kb',
  source   VARCHAR(80) NOT NULL DEFAULT 'kb',
  rev      VARCHAR(40) NOT NULL DEFAULT 'kb',
  note_ru  TEXT
);
```

Имя понятия — словосочетание, а не строка: `obj:thinking_machine` = «думающий» + «машина» + «МИР». Порождение ставит
его в любой падеж и число и согласует прилагательные: «думающая машина», «думающей машины». Смысл хранится один раз;
слова — инструмент.

### 5.2. Связи

```sql
CREATE TABLE IF NOT EXISTS rita_rel_type (
  id VARCHAR(30) PRIMARY KEY, ord INTEGER NOT NULL,
  inherit INTEGER NOT NULL,     -- 1 — наследуется от рода к виду
  transitive INTEGER NOT NULL,  -- 1 — A r B, B r C ⇒ A r C
  title_ru VARCHAR(80) NOT NULL, note_ru TEXT
);
CREATE TABLE IF NOT EXISTS rita_relation (
  subj VARCHAR(60) NOT NULL, rel VARCHAR(30) NOT NULL, obj VARCHAR(60) NOT NULL,
  qty  INTEGER,                 -- типичное число частей
  n    INTEGER NOT NULL DEFAULT 1,
  status VARCHAR(12) NOT NULL DEFAULT 'kb', source VARCHAR(80) NOT NULL DEFAULT 'kb', rev VARCHAR(40) NOT NULL DEFAULT 'kb',
  PRIMARY KEY (subj, rel, obj)
);
```

| Тип | Наследуется | Пример |
| --- | --- | --- |
| `is_a` | — (транзитивна) | стол → мебель → предмет |
| `has_prop` | нет | сущность → главный |
| `has_part` | да | стол → столешница (1), ножка (4) |
| `made_of` | да | стол → дерево, металл |
| `can` | да | животное → двигаться; кошка наследует |
| `used_for` | да | стол → работать, писать |
| `state` | нет | Рита → память, логика |
| `scope` | да | `topic:politics` → `scope:out`; `harm:weapon` → `scope:harm` |

Унаследованное получает статус не выше `derived` и доказательство — цепочку адресов `is_a` и исходной связи.

### 5.2a. Метка файла

Строки знаний файла помечены источником `kb:<номер>` (`kb:86`, `kb:87`), и файл начинается с `DELETE … WHERE source =
'kb:<номер>'`: удалённое из файла не остаётся в базе. Связь `made_from` — состав («хлеб — из муки и воды»), в отличие
от `made_of` — материала на выбор («стол — из дерева или металла»).

### 5.2b. Отношения сцены

`rita_scene_rel (prep, gram, rel, verb, ord, title_ru)` — предлог и падеж места → отношение сцены смысла (`on`, `in`,
`under`, `above`, `behind`, `front`, `near`) и глагол положения по умолчанию. Сцена сеанса — `rita_wm` (id `scene`).

### 5.2c. Типичные размеры

`rita_typical_size (concept, length, width, height, shape, note_ru, source)` — размер и форма для достраивания и 3D:
по понятию, роду, главному слову (`word:лампа`) или запасной `obj:thing`; форма `box`, `table`, `chair`, `cylinder`.

### 5.2d. Причины явлений

`rita_cause (concept, n, keys, note_ru, source)` — объяснение явления; `keys` — леммы вопроса, к которым оно
относится, пусто — общее объяснение. Данные — `88-brain-causes.sql` (`source = kb:88`).

### 5.2e. Картина мира: сферы, события, ценности

Сферы — понятия `obj:world`, `obj:nature`, `obj:living_nature`, `obj:nonliving`, `obj:human_world`, `obj:idea_world`,
`obj:inner_world`; корень каждого раздела входит в сферу связью `part_of` (тип связи без наследования, транзитивный).
`rita_event (id, subj, num, verb, tail, vfirst, state, source)` — событие: участник (понятие или его род), глагол,
зависимые слова с формой (`по лужа:dat_pl`), `vfirst = 1` — глагол первым, `state` — лемма признака, который событие
оставляет. `rita_causal (cause, effect, n, source)` — причинная связь событий. `rita_value_rule (value, n, cond,
weight, note_ru, source)` — правила ценностей: условие RitaCond на признаки реплики и вес. Данные — `89-brain-world-picture.sql`
(`source = kb:89`), генератор — `Rita/tools/world-picture.py`.

### 5.2f. Мышление: связи смысла, параметры, слова сравнения

Типы связей внутреннего мира (без наследования): `needs` — без чего понятия не бывает (дружбе нужно доверие), `gives` —
что оно даёт, `opposite_of` — противоположность (трансформ её не соединяет). Строение до неделимого — связи
`has_part`, `made_from`, `made_of`; стыки строения между ветвями — `Rita/kb/world/91-structure.sql`.
`rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source)` — параметр точной дробью;
`rita_measure_word (word, param, dir, note_ru)` — слово сравнения как пишут («прочнее») → параметр или начало его имени
(`tensile_strength` подходит и к `tensile_strength_pine`) и направление: `more` — выигрывает большее, `less` — меньшее.
`rita_law (id, name_ru, expr, note_ru, source)` и `rita_law_term (law, n, concept, symbol, unit, source)` — законы как
связи величин-понятий с единицей СИ у каждого терма; `rita_si_unit (form, base, num, den)` — запись единицы → единица СИ
и точный множитель. Для задач о величинах ([36](36-RESEARCH.md)) к ним добавлены (`Rita/kb/world/95-problems.sql`):
`rita_si_base (base, dims)` — размерность основы единицы показателями `L T M I C`; `rita_unit_say (form, say)` — формы
единицы в ответе «час, часа, часов»; `rita_quantity_trait (concept, carry, additive, alias, ask)` — свойства величины
для этапов задачи и обороты вопроса о ней; `rita_law_why (law, cause, effect, needs, source)` — почему закон верен, что
из него следует и где применим; `rita_ask_frame (n, pattern, template)` — вопрос, переделанный в ответ. `rita_weakness (concept, n, part, failure, cause_ev, note_ru, source)` — слабое место: часть или само понятие, вид
отказа, событие-причина; `rita_remedy (failure, n, target, kind, obj, note_ru, source)` — средство по виду отказа для
части, рода, состава или `*`. Порядки и бюджеты мышления — строки `rita_order`: `weakness.words`, `weakness.param`, `lineage.make_verbs`, `rel.near` (строение в
разговоре — от ближайшего рода), `rel.override` (своё заменяет родовое), `rings.walk`, `lineage.verbs`, `reflect.lines`, `decompose.leaf`,
`decompose.plural`, `mind.depth` (`dir` — `ring=2,nodes=300,chain=6,make=5,decomp=6,lines=4`). Данные — `Rita/kb/91-brain-mind.sql`
([25](25-MIND.md)). Мысли Риты о понятии — `rita_essence` вида `thought`, законченные предложения.

### 5.3. Сущность

`rita_essence (concept, n, kind, rel, obj, note_ru, source)` — признаки контейнера: `essential` (без него предмет
перестаёт быть собой), `typical`, `accidental`. Число ножек стола — `accidental` по связи `count` с `obj:support`:
поэтому «стол на одной ножке — это стол?» — «да», с объяснением, а табурет — не стол, потому что его род — мебель для
сидения. Кроме признаков сущности, `rita_essence` хранит `fact` — интересные факты для «подробнее» — и `support` —
слова поддержки для состояний `mood:*`. Пока сущность ищется у самого понятия или ближайшего рода; язык условий над свойствами и частями
([06](06-WORLD-GRAPH.md), раздел 3) — следующий шаг.

## 6. Раздел A — алгоритмы-данные

```sql
CREATE TABLE IF NOT EXISTS rita_branch (
  tbl VARCHAR(80) NOT NULL, version INTEGER NOT NULL, n INTEGER NOT NULL,
  cond TEXT NOT NULL,          -- язык условий ([03](03-MACHINE.md), раздел 4.2); '*' — «иначе»
  next VARCHAR(120) NOT NULL,  -- layer:<алгоритм> | out:<значение> | ask:<вопрос> | fail:<причина>
  pass TEXT, note_ru TEXT, src VARCHAR(16) NOT NULL DEFAULT 'human', example VARCHAR(80),
  PRIMARY KEY (tbl, version, n)
);
CREATE TABLE IF NOT EXISTS rita_branch_active (tbl VARCHAR(80) PRIMARY KEY, version INTEGER NOT NULL);
```

Правила загрузки (`RitaBranch::table`): берётся активная версия (или наибольшая); каждое условие разбирается при
загрузке; последняя строка обязана быть `*`; исход — только из четырёх видов. Нарушение — таблица не принимается, и
мышление не начинается: неопределённого исхода у Риты нет.

**Версия таблицы целиком задаётся своим файлом.** `REPLACE INTO` не удаляет строки, которых в файле больше нет,
поэтому файл алгоритмов-данных начинается с `DELETE FROM rita_branch WHERE version = … AND tbl IN (…)`, а файл
конструкций — с `DELETE FROM rita_construction WHERE lang = …`. Без этого в базе однажды осталась строка после
«иначе», и загрузчик справедливо отказал таблице.

Таблицы мозга сейчас: `sentence.act`, `classify.input`, `think.query`, `decide.move`, `speak.construction`,
`speak.count_form`, `word.guess` — их строки и признаки, по которым они решают, — [20](20-PHP-BRAIN.md), раздел 5.

## 7. Разделы M и P — опыт, след, личное

| Таблица | Ключ | Поля | Срок жизни |
| --- | --- | --- | --- |
| `rita_wm` | `(session, id)` | `kind` (`focus`, `count`), `turn`, `body`, `ring`, `expires` | сеанс: тема разговора, счётчики повторов |
| `rita_trace` | `(session, turn, n)` | `stage`, `algo`, `reads` (JSON адресов), `writes`, `outcome`, `note` | пока нужен для разбора ошибок |
| `rita_episode` | `(session, turn)` | `input`, `act`, `query`, `move`, `scope`, `reply`, `rev` | опыт; `scope = in` выгружается в SQL-ветку |
| `rita_personal` | `(person, k)` | `v`, `turn` | личная память; в SQL-ветку не выгружается |
| `rita_board` | `(session, turn, n)` | `kind`, `text`, `body`, `at` | лист разбора конкретного разговора; в SQL-ветку не выгружается |
| `rita_person_map` | `(session, k)` | `v`, `at` | карта конкретного сеанса; служебный `k = __board_cursor` хранит JSON с последними `turn`, `n`, в ответ карты не входит |

## 8. Перенос: живая память и SQL-ветка

```text
Rita/kb/*.sql        начальные знания и алгоритмы — пишут люди, лежат в git
Rita/memory/*.sql    выгрузка выученного и опыта — пишет RitaSync, лежит в git, переносится с папкой
Rita/lex/*.sql        большой словарь — собирает lex-import.py, лежит в git
Rita/var/brain.sqlite живая память устройства (MySQL на сервере — RITA_DB_DSN); в git не входит
```

- **Развёртывание** (`RitaMemory::deploy`). Слои по порядку: `lex` (большой словарь), `kb` (начальные знания),
  `memory` (выученное). У каждого файла свой хеш в `rita_meta`. Изменился файл — исполняются он и все файлы после
  него: поздний файл может уточнять строки раннего. Поэтому новый опыт в `memory` не перезагружает словарь, а правка
  `kb` — не перезагружает `lex`. Полное развёртывание с большим словарём — около секунды, база SQLite — 30 МБ.
- **Выгрузка** (`RitaSync::export`). После каждой реплики, в которой Рита чему-то научилась, и по команде
  `php Rita/tools/rita-chat.php --sync` слои пишутся в канонический вид: строки по первичному ключу, по одному
  `REPLACE INTO` на строку, файл переписывается, только если изменился. Две выгрузки одной ревизии побайтно равны.

| Файл | Что | Отбор |
| --- | --- | --- |
| `10-learned-language.sql` | `rita_lemma_cand`, `rita_sense` | всё / `status <> 'kb'` |
| `20-learned-world.sql` | `rita_concept`, `rita_relation` | `status <> 'kb'` |
| `50-experience.sql` | `rita_episode` | `scope = 'in'` |

Так выполняется требование владельца: папку `Rita` переносят на другую ЭВМ, и она при первом запуске получает те же
знания и опыт без ручного экспорта и импорта (проверка — `rita-brain.test.mjs`, «другая машина»). Трёхсторонняя
сверка при одновременной работе двух машин — [11-MEMORY](11-MEMORY.md), раздел 5.3, этап Э7.

**Кратковременные знания.** Выученное из разговора (а позже — из источников на чтение) сразу пишется в живую базу со
статусом `given` или `hypothesis` и тут же участвует в мышлении. Выгрузка в `Rita/memory` — зеркало живой базы для
переноса папки, а не повышение статуса. В долговременные знания (`Rita/kb`, PHP) Рита сама не переносит ничего — это
делают люди (владелец, шестнадцатое сообщение).

**Из опыта — в код.** Сейчас Рита не пишет PHP. Люди читают `50-experience.sql` и `rita_trace`, решают, что из опыта
стало правилом, и переносят: в строки `kb/*.sql` (знание, ветвь, конструкция) или в PHP (новый алгоритм стадии).
Опыт вне назначения (`scope` = `out`, `harm`) остаётся только в живой базе для просмотра и чистки ([23](23-SAFETY.md)).

## 9. Раздел X — цифровая лаборатория (план)

Для автономной работы ([21](21-AUTONOMY-LAB.md)) к существующим `rita_task`, `rita_task_node` добавляются:

```sql
-- Гипотеза: что проверяется, откуда взялась, чем кончилась.
CREATE TABLE IF NOT EXISTS rita_hypothesis (
  id VARCHAR(40) PRIMARY KEY, task VARCHAR(40) NOT NULL,
  claim TEXT NOT NULL,              -- смысловой план утверждения (JSON), а не текст
  source VARCHAR(120) NOT NULL,     -- web:<адрес> | transform:<a>+<b> | analogy:<понятие> | human
  status VARCHAR(12) NOT NULL,      -- open | testing | supported | refuted | dropped
  rev VARCHAR(40) NOT NULL, note_ru TEXT
);
-- Эксперимент: воспроизводимый прогон — ревизия памяти, вход, сценарий, след, результат.
CREATE TABLE IF NOT EXISTS rita_experiment (
  id VARCHAR(40) PRIMARY KEY, task VARCHAR(40) NOT NULL, hypothesis VARCHAR(40) NOT NULL,
  rev VARCHAR(40) NOT NULL, input TEXT NOT NULL, scenario TEXT NOT NULL,
  result TEXT NOT NULL,             -- величины точными дробями (JSON)
  verdict VARCHAR(12) NOT NULL,     -- pass | fail | partial | budget
  steps INTEGER NOT NULL, started VARCHAR(40) NOT NULL, finished VARCHAR(40)
);
-- Вариант конструкции: из каких частей собран и чем хорош.
CREATE TABLE IF NOT EXISTS rita_variant (
  id VARCHAR(40) PRIMARY KEY, task VARCHAR(40) NOT NULL, n INTEGER NOT NULL,
  parts TEXT NOT NULL,              -- часть → откуда взята: {"door": "v3", "equipment": "v7"}
  scores TEXT NOT NULL,             -- критерии точными дробями
  chosen VARCHAR(12) NOT NULL DEFAULT 'no', experiment VARCHAR(40)
);
```

## 9а. Первое кольцо сознания

Схемы `Rita/kb/99-brain-consciousness.sql` и `Rita/kb/99-brain-conscious-review.sql` — служебная память, не часть выгрузки выученного. Числовое время — Unix
в секундах. Таблицы закрыты для редактирования ячеек и чтения программами минимальной машины.

| Таблица | Ключ | Поля | Назначение |
| --- | --- | --- | --- |
| `rita_conscious_session` | `id` | `owner_id`, `state`, `cycle_no`, `episode_turn`, `concept_cursor`, `next_tick`, `updated_at`, `last_result` | Владелец, состояние `running`/`paused`/`stopped` и курсоры работы. |
| `rita_conscious_cycle` | `(session_id, cycle_no)` | `kind`, `outcome`, `branch_addr`, `evidence`, `created_at` | Последние 500 кругов сеанса, выбранная строка и ссылки на основания. |
| `rita_conscious_candidate` | `(session_id, kind, target)` | `state`, `evidence`, `created_cycle`, `next_review` | До 1000 неубранных кандидатов на сеанс; `changed` — сведения изменились, `dismissed` — убран человеком, запись остаётся. |
| `rita_conscious_worker` | `id` | `heartbeat` | Недавний сигнал отдельного PHP-исполнителя; просроченные сигналы удаляются. |
| `rita_conscious_goal` | `(session_id, goal_no)` | `goal_text`, `state`, `plan`, `step_no`, `work_state`, `results`, `answer`, `evals`, `think_session`, `created_at`, `updated_at` | Задачи человека: план шагов, курсор незавершённого шага и проверенные итоги ([35](35-CONSCIOUSNESS.md), раздел 17). |
| `rita_conscious_recipe` | `signature` | `chain`, `target`, `verified`, `state`, `created_at`, `updated_at` | Проверенный путь по законам для вида задачи; трижды проверен — `confirmed`, берётся без поиска ([36](36-RESEARCH.md)). |
| `rita_conscious_review` | `(session_id, review_id)` | `state`, `baseline`, `candidate`, `result`, `created_at`, `finished_cycle` | Очередь и итог сравнения представленных отчётов; сохраняются версии, среда и исходы случаев, но не их тексты. |

Круг фиксирует номер, курсоры, кандидата и след одной транзакцией. Таблица `rita_branch consciousness.next` выбирает
проверку эпизода, повторную проверку пробела, просмотр понятия или ожидание. Полная схема событий, аренды и проверок
улучшения частично реализована как сравнение представленных отчётов без проверки их происхождения и без активации
([35](35-CONSCIOUSNESS.md)); переносимость новой схемы на MySQL ещё не проверена.

## 10. MySQL на сервере

- Кодировка `utf8mb4`, сравнение `utf8mb4_bin` для ключей-лемм: «е» и «ё» различаются в хранении, а нормализация —
  забота алгоритма (`RitaWord::norm`), не базы.
- Движок InnoDB, транзакция на развёртывание целиком; при ошибке — откат, прежняя ревизия остаётся.
- Вторичные индексы — только в серверной миграции, не в SQL-ветке: `rita_relation (subj, rel)`, `rita_sense
  (concept)`, `rita_episode (scope)`. На SQLite устройства они не нужны при нынешних объёмах.
- Подключение — `RITA_DB_DSN`, `RITA_DB_USER`, `RITA_DB_PASS`; без них мозг открывает SQLite.

## 11. Объёмы

| Что | Сейчас | Цель шага 1 ([17](17-ROADMAP.md)) |
| --- | --- | --- |
| Леммы | 1575 своих + 166 846 большого словаря | 20 000 своих со значениями |
| Значения слов | ~200 | все леммы словаря |
| Контейнеры мира | 70 (+ 599 прежних сущностей) | 20 000 |
| Связи | ~80 (+ 578 прежних, 972 факта) | 100 000 |
| Таблицы ветвлений мозга | 7, 86 строк | по мере стадий |
| Конструкции | 40 | 300 на язык |

Развёртывание всей SQL-ветки в SQLite занимает меньше секунды; ответ на реплику — 15–20 мс на ноутбуке.
