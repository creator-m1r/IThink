# 09. Данные: таблицы, начальные строки, конструкции

Все слова и веса живут здесь, а не в PHP. Строки ниже — начальный набор: исполнитель переносит их в файлы `Rita/kb`,
проверяет имена на занятость и дополняет по мерилу. После правки `Rita/kb/*.sql` — `node Rita/tools/build-kb.mjs` и `--check`.

## 0. Правила записи

| Правило | Причина |
| --- | --- |
| `rita_order`: `(tbl, version, n, key_name, dir, note_ru)`, ключ `(tbl, version, n)`; `dir` — не длиннее 80 знаков, `key_name` — 40 | схема таблицы; длинный список — несколькими строками |
| `n` заканчивается цифрой исполнителя (`tools/integrate/executors.json`); в примерах стоит `5` | иначе строки двух исполнителей сольются |
| только `REPLACE INTO` и `CREATE TABLE IF NOT EXISTS` | `INSERT OR IGNORE` нет в MySQL |
| регулярное выражение в SQL — с одной обратной чертой | ловушка навыка |
| новый файл данных — `Rita/kb/99-mind-<тема>.sql`; перед созданием `grep -rn "<tbl>" Rita/kb` | дважды затирали чужое |
| у каждой строки `note_ru` с примером | строка читается без кода |
| слова — в начальной форме (леммы), сравнение — по лемме разбора, не подстрокой | перефразировки |

Уже существующие таблицы `rita_order`, которые надо **дополнять, а не дублировать**: `rsense.form`, `rsense.cond`,
`rsense.ref`, `rsense.more`, `rsense.can_verb`, `rsense.react`, `rsense.swap`, `rsense.meta_ask`, `rsense.meta_verb`,
`rsense.pronoun`, `rsense.owner_prep`, `rsense.strict`. Посмотреть: `php Rita/tools/kb.php q <база> "SELECT * FROM rita_order WHERE tbl = 'rsense.cond'"`.

## 1. Сторожа и выключатели (С1)

```sql
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
 ('guard', 1, 15, 'cover',        'on', 'сторож покрытия: ход, не объяснивший сущность вопроса, уступает (А2)'),
 ('guard', 1, 25, 'empty',        'on', 'пустой ответ не выпускается'),
 ('guard', 1, 35, 'unknown3',     'on', 'три вида «не знаю» (А3)'),
 ('guard', 1, 45, 'basis',        'on', 'запись основания хода (А4)'),
 ('guard', 1, 55, 'holds',        'off', 'связь со знаком и общностью (С2)'),
 ('guard', 1, 65, 'told',         'off', 'сверка сказанного и знание сеанса (С3)'),
 ('guard', 1, 75, 'frames',       'off', 'соревнование прочтений (С4)'),
 ('guard', 1, 85, 'speech_plan',  'off', 'план речи (С5)'),
 ('guard', 1, 95, 'speech_check', 'off', 'проверка смысла своего ответа (С5)');
```

Абляция — это прогон мерила с `on` и с `off` одной строки.

### 1.1. Служебные слова (`rsense.function`)

Содержательными не считаются. По одной лемме на строку или несколько через `|` (до 80 знаков).

```sql
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
 ('rsense.function', 1, 15, 'particle', 'ли|же|бы|ведь|вот|ну|уж|разве|неужели|даже|только|лишь', 'частицы'),
 ('rsense.function', 1, 25, 'conj',     'и|а|но|или|либо|да|что|чтобы|как|если|то|когда|пока', 'союзы'),
 ('rsense.function', 1, 35, 'address',  'пожалуйста|слушай|смотри|скажи|подскажи|знаешь|рита', 'обращение и вводные просьбы'),
 ('rsense.function', 1, 45, 'intro',    'кстати|вообще|например|значит|итак|короче|конечно|наверное', 'вводные'),
 ('rsense.function', 1, 55, 'copula',   'быть|являться|это|такой|бывать', 'связки');
```

«Скажи», «расскажи» служебны только когда за ними идёт вопрос; «скажи одним словом» — просьба о форме (раздел 5.3).

### 1.2. Покрытие ходов (`cover.query`)

`key_name` — имя хода (`think.query` → `out:<имя>`), `dir` — роли слов, которые ход использует (А1).

```sql
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
 ('cover.query', 1, 15,  'define',       'qword,subj',            'что такое X: одно понятие, глагола и условий не использует'),
 ('cover.query', 1, 25,  'more',         'verb',                  'расскажи ещё: сущностей реплики не использует вовсе'),
 ('cover.query', 1, 35,  'can_check',    'subj,verb,obj',         'умеет ли X делать A; условие «без воды» не использует'),
 ('cover.query', 1, 45,  'has_part',     'qword,subj,verb',       'из чего состоит X'),
 ('cover.query', 1, 55,  'kinds',        'subj,verb',             'какие бывают X: одно понятие'),
 ('cover.query', 1, 65,  'compare',      'qword,subj,pair,verb',  'чем X отличается от Y'),
 ('cover.query', 1, 75,  'measure_compare', 'qword,subj,pair,verb,mod', 'кто больше: X или Y'),
 ('cover.query', 1, 85,  'count',        'qword,subj,obj',        'сколько ног у паука'),
 ('cover.query', 1, 95,  'why_cause',    'qword,subj,verb,obj',   'почему X делает A'),
 ('cover.query', 1, 105, 'used_for',     'qword,subj,verb',       'зачем нужен X'),
 ('cover.query', 1, 115, 'none',         '',                      'ничего не использует — всегда проигрывает покрывающему ходу'),
 ('cover.query', 1, 125, 'teach_lesson', 'verb,subj',             'шлюз урока: тема урока — subj главного намерения');
```

Полный список ходов: `php Rita/tools/kb.php q <база> "SELECT n, next, note_ru FROM rita_branch WHERE tbl='think.query' ORDER BY n"`
(118 строк). Ход без строки `cover.query` считается использующим всё — сторож его не трогает; строки добавляются по
журналу `misroute`, начиная с ходов аудита.

### 1.3. Отношение утверждения (`claim.rel`)

`key_name` — вид утверждения (`kind`), `dir` — каноническое отношение и знак.

```sql
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
 ('claim.rel', 1, 15, 'can_yes',      'can,+',      'умеет'),
 ('claim.rel', 1, 25, 'cannot_yes',   'can,-',      'не умеет'),
 ('claim.rel', 1, 35, 'can_unknown',  'can,?',      'не знаю, умеет ли'),
 ('claim.rel', 1, 45, 'define',       'is_a,+',     'X — это Y'),
 ('claim.rel', 1, 55, 'isa_no',       'is_a,-',     'X — не Y'),
 ('claim.rel', 1, 65, 'field_has_part', 'has_part,+', 'у X есть Y'),
 ('claim.rel', 1, 75, 'field_made_of',  'made_of,+',  'X делают из Y'),
 ('claim.rel', 1, 85, 'used_for',     'used_for,+', 'X используют, чтобы'),
 ('claim.rel', 1, 95, 'offer',        '',           'предложение продолжить — не утверждение о мире');
```

Все виды: `grep -rhoE "'kind' => '[a-z_]+'" Rita/brain/core/think | sort | uniq -c | sort -rn`. Вид без строки → `rel: null`
и строка в отчёте `mind-eval` «утверждения без отношения» (число должно убывать).

## 2. Связь со знаком и общностью (С2)

### 2.1. Схема

```sql
-- в файле схемы, рядом с CREATE TABLE rita_relation; для уже развёрнутых баз — ALTER в RitaSchema
ALTER TABLE rita_relation ADD COLUMN polarity CHAR(1)     NOT NULL DEFAULT '+';
ALTER TABLE rita_relation ADD COLUMN quant    VARCHAR(8)  NOT NULL DEFAULT '';
ALTER TABLE rita_relation ADD COLUMN cond     VARCHAR(80) NOT NULL DEFAULT '';
ALTER TABLE rita_relation ADD COLUMN basis    VARCHAR(12) NOT NULL DEFAULT '';
```

Проверить до применения: все `INSERT`/`REPLACE INTO rita_relation` в `Rita/kb`, `Rita/memory` и коде называют столбцы явно
(`grep -rn "INTO rita_relation" Rita | grep -v "(subj" | head`); вставки без списка столбцов сломаются. Выгрузка
`RitaSync::export` и зеркало должны писать новые столбцы только когда они не равны умолчанию — иначе разойдутся
контрольные суммы выгрузок других машин.

### 2.2. Умолчания отношений (`rel.default`)

```sql
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
 ('rel.default', 1, 15,  'is_a',        'all',     'род — закон: кит — млекопитающее'),
 ('rel.default', 1, 25,  'made_of',     'all',     'материал'),
 ('rel.default', 1, 35,  'measured_in', 'all',     'единица'),
 ('rel.default', 1, 45,  'part_of',     'all',     'целое'),
 ('rel.default', 1, 55,  'can',         'typical', 'умение рода — обычно: птица летает'),
 ('rel.default', 1, 65,  'has_part',    'typical', 'части — обычно: у кошки хвост'),
 ('rel.default', 1, 75,  'used_for',    'typical', 'назначение'),
 ('rel.default', 1, 85,  'lives_in',    'typical', 'среда'),
 ('rel.default', 1, 95,  'eats',        'typical', 'питание'),
 ('rel.default', 1, 105, 'has_quality', 'typical', 'свойство'),
 ('rel.default', 1, 115, 'needs',       'typical', 'потребность'),
 ('rel.default', 1, 125, 'undergoes',   'some',    'что бывает с предметом'),
 ('rel.single',  1, 15,  'orbits',      '1',       'обращается вокруг одного тела'),
 ('rel.single',  1, 25,  'capital_of',  '1',       'столица одной страны'),
 ('rel.single',  1, 35,  'measured_in', '0',       'единиц может быть несколько');
```

Отношения в `rel.single` (`orbits`, `capital_of`) — пример: взять те, что есть в базе.

Отношения базы и их объём: `is_a` 8343, `used_for` 4218, `has_part` 3866, `part_of` 3848, `needs` 1977, `made_of` 1293,
`can` 1116, `has_quality` 1095, `undergoes` 545, `lives_in` 380, `made_from` 303, `gives` 231, `measured_in` 176,
`disjoint` 157. Отношение без строки `rel.default` читается как `typical` и попадает в отчёт.

### 2.3. Кванторы вопроса и речи

```sql
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
 ('rsense.quant', 1, 15, 'all',     'все|весь|каждый|любой|всякий|всегда',      'Все птицы летают?'),
 ('rsense.quant', 1, 25, 'some',    'некоторый|какой-то|бывать|иногда|есть ли',  'Бывают ли нелетающие птицы?'),
 ('rsense.quant', 1, 35, 'typical', 'большинство|обычно|как правило|чаще',       'Обычно птицы летают?'),
 ('rsense.quant', 1, 45, 'none',    'никакой|ни один|никто|никогда',             'Ни одна рыба не летает?'),
 ('quant.say',    1, 15, 'typical', 'обычно',     'речь: «Да, обычно»'),
 ('quant.say',    1, 25, 'some',    'некоторые',  'речь: «некоторые птицы»'),
 ('quant.say',    1, 35, 'all',     '',           'закон говорится прямо'),
 ('depth.isa',    1, 15, 'levels',  '8',          'глубина поиска по родам в holds'),
 ('depth.isa',    1, 25, 'nodes',   '200',        'предел узлов при поиске исключений');
```

### 2.4. Отрицающие прилагательные (`neg.adj`) — для разбора прозы

`key_name` — лемма, `dir` — `отношение,объект`.

```sql
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
 ('neg.adj', 1, 15, 'нелетающий',     'can,act:fly',       'пингвин — нелетающая птица'),
 ('neg.adj', 1, 25, 'бескрылый',      'has_part,obj:wing', 'киви — бескрылая птица'),
 ('neg.adj', 1, 35, 'нерастворимый',  'can,act:dissolve',  'песок нерастворим в воде'),
 ('neg.adj', 1, 45, 'беспозвоночный', 'has_part,obj:spine', 'червь — беспозвоночное');
```

Адреса `act:*`, `obj:*` проверить в базе; нет понятия — строка в очередь заданий, а не выдуманный адрес.
Список кандидатов: слова сути с приставками «не-», «без-», «бес-» — `SELECT note_ru FROM rita_essence WHERE note_ru LIKE '% не%' OR note_ru LIKE '% без%' OR note_ru LIKE '% бес%'`.

### 2.5. Противоположные признаки

Кандидаты связей `opposite_of` (в базе 7 пар): сухой — мокрый, горячий — холодный, твёрдый — мягкий, живой — мёртвый,
тяжёлый — лёгкий, быстрый — медленный, большой — маленький, светлый — тёмный, открытый — закрытый, полный — пустой,
чистый — грязный, острый — тупой, длинный — короткий, широкий — узкий, высокий — низкий, старый — новый, включённый —
выключенный. Записывать парой в обе стороны, кандидатами; понятия-признаки искать как `prop:*`.

## 3. Канон отношения (С4-2)

### 3.1. Таблица

```sql
CREATE TABLE IF NOT EXISTS rita_rel_word (
  rel      VARCHAR(30) NOT NULL,
  lemma    VARCHAR(60) NOT NULL,
  frame    VARCHAR(40) NOT NULL,
  dir      VARCHAR(8)  NOT NULL DEFAULT 'so',
  polarity CHAR(1)     NOT NULL DEFAULT '+',
  status   VARCHAR(12) NOT NULL DEFAULT 'kb',
  source   VARCHAR(80) NOT NULL DEFAULT 'kb',
  note_ru  TEXT,
  PRIMARY KEY (rel, lemma, frame)
);
```

`frame` — рамка управления: роли и падежи через знаки. `S` — субъект отношения, `O` — объект; после двоеточия падеж
(`nom`, `gen`, `dat`, `acc`, `ins`, `loc`) и предлог через `+`. `dir`: `so` — S и O как в рамке, `os` — наоборот.

### 3.2. Начальные строки

```sql
REPLACE INTO rita_rel_word (rel, lemma, frame, dir, polarity, source, note_ru) VALUES
 ('has_part', 'состоять',      'S:nom O:из+gen',  'so', '+', 'fable', 'стол состоит из столешницы'),
 ('has_part', 'часть',         'O:nom S:gen',     'so', '+', 'fable', 'части стола; какие части у стола'),
 ('has_part', 'деталь',        'O:nom S:gen',     'so', '+', 'fable', 'детали стола'),
 ('has_part', 'входить',       'O:nom S:в+acc',   'so', '+', 'fable', 'что входит в состав стола; «состав» — опорное слово'),
 ('has_part', 'иметь',         'S:nom O:acc',     'so', '+', 'fable', 'птицы имеют перья'),
 ('has_part', 'быть',          'S:у+gen O:nom',   'so', '+', 'fable', 'у стола есть ножки'),
 ('has_part', 'нет',           'S:у+gen O:gen',   'so', '-', 'fable', 'у Тоши нет перьев'),
 ('has_part', 'лишённый',      'S:nom O:gen',     'so', '-', 'fable', 'лишён крыльев'),
 ('made_of',  'сделать',       'S:nom O:из+gen',  'so', '+', 'fable', 'стол сделан из дерева'),
 ('made_of',  'делать',        'S:acc O:из+gen',  'so', '+', 'fable', 'стол делают из дерева'),
 ('made_of',  'материал',      'O:nom S:gen',     'so', '+', 'fable', 'материал стола'),
 ('used_for', 'нужный',        'S:nom O:для+gen', 'so', '+', 'fable', 'для чего нужен молоток'),
 ('used_for', 'служить',       'S:nom O:для+gen', 'so', '+', 'fable', 'служит для забивания'),
 ('used_for', 'назначение',    'O:nom S:gen',     'so', '+', 'fable', 'назначение молотка; какое назначение у молотка'),
 ('used_for', 'использовать',  'S:acc O:для+gen', 'so', '+', 'fable', 'молоток используют для'),
 ('used_for', 'делать',        'O:acc S:ins',     'so', '+', 'fable', 'что делают молотком'),
 ('can',      'уметь',         'S:nom O:inf',     'so', '+', 'fable', 'умеет плавать'),
 ('can',      'мочь',          'S:nom O:inf',     'so', '+', 'fable', 'может ли рыба жить'),
 ('can',      'способный',     'S:nom O:inf',     'so', '+', 'fable', 'способна летать'),
 ('cause',    'почему',        'Q',               'so', '+', 'fable', 'почему железо ржавеет'),
 ('cause',    'отчего',        'Q',               'so', '+', 'fable', 'отчего ржавеет железо'),
 ('cause',    'из-за',         'Q:из-за+gen',     'so', '+', 'fable', 'из-за чего железо покрывается ржавчиной'),
 ('cause',    'причина',       'O:nom S:gen',     'so', '+', 'fable', 'причина ржавчины'),
 ('eats',     'питаться',      'S:nom O:ins',     'so', '+', 'fable', 'чем питается рысь'),
 ('eats',     'есть',          'S:nom O:acc',     'so', '+', 'fable', 'ест камни'),
 ('lives_in', 'жить',          'S:nom O:в+loc',   'so', '+', 'fable', 'живёт в воде'),
 ('lives_in', 'обитать',       'S:nom O:в+loc',   'so', '+', 'fable', 'обитает в лесу'),
 ('count',    'сколько',       'Q O:gen S:у+gen', 'so', '+', 'fable', 'сколько ног у паука; у паука сколько лап');
```

Это семена. Основной источник строк — инструмент `rel-words.php` (карточка С4-2): предложения книг, где встречаются оба
конца известной связи, дают лемму между ними и рамку управления; кандидат с частотой ≥ 3 и одной рамкой — на
утверждение супервизору. «Покрываться ржавчиной» → `undergoes ржавление` — пример составного оборота: лемма + опорное
существительное; такие обороты записываются в `lemma` двумя словами.

### 3.3. Синонимы сущностей

«Нога» — «лапа» — «ножка»: в базе у паука записано `has_part obj:leg` с именем «ножка». Прежде чем заводить слой
синонимов, проверить, что уже есть: `grep -rn "synonym\|rita_alias\|same_as" Rita/kb | head`. Если слоя нет — таблица
кандидатов `(concept, lemma, scope)`, где `scope` — род, в пределах которого синоним верен («лапа» = нога **животного**).

### 3.4. Модальность, время, условия

```sql
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
 ('rsense.modal', 1, 15, 'must', 'должен|обязанный|надо|нужно|необходимо|следует', 'должен ли'),
 ('rsense.modal', 1, 25, 'may',  'можно|разрешить|позволить|вправе',              'можно ли'),
 ('rsense.modal', 1, 35, 'want', 'хотеть|желать|собираться|мечтать',              'хочет ли'),
 ('cond.prep',    1, 15, 'without', 'без',                 'может ли рыба жить без воды'),
 ('cond.prep',    1, 25, 'at',      'при',                 'что случится со льдом при нагревании'),
 ('cond.prep',    1, 35, 'after',   'после',               'что будет после дождя'),
 ('cond.prep',    1, 45, 'in',      'в|на|внутри',         'может ли человек дышать в космосе'),
 ('cond.prep',    1, 55, 'if',      'если|когда|в случае', 'что будет, если убрать ножки');
```

Существующую `rsense.cond` сначала прочитать и дополнить, новую `cond.prep` заводить, только если та устроена иначе.

Видовые пары глаголов («идти — пойти», «закипать — закипеть», «становиться — стать») — данные: проверить, есть ли
поле пары в словаре (`grep -n "aspect\|pair" Rita/kb/06-verbs.sql Rita/kb/00-schema.sql | head`); нет — таблица
`rita_order`, `tbl = 'verb.pair'`, `key_name` — совершенный вид, `dir` — несовершенный.

### 3.5. Оценка прочтений (`meaning.score`)

Веса — целые числа, сумма читается глазами.

```sql
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
 ('meaning.score', 1, 15, 'cover',    '10', 'доля покрытых содержательных слов × 10'),
 ('meaning.score', 1, 25, 'bound',    '3',  'все сущности найдены в картине мира или сеансе'),
 ('meaning.score', 1, 35, 'form',     '2',  'вопросительное слово согласно с отношением'),
 ('meaning.score', 1, 45, 'explicit', '3',  'сущности из реплики, а не из темы'),
 ('meaning.score', 1, 55, 'expect',   '4',  'реплика отвечает на вопрос Риты'),
 ('meaning.score', 1, 65, 'open',     '4',  'штраф за каждое непокрытое serious-слово'),
 ('meaning.score', 1, 75, 'oneword',  '5',  'штраф: рамка стоит на одном слове из трёх и более'),
 ('meaning.score', 1, 85, 'penalty',  '6',  'штраф рамке, отвергнутой человеком в этом сеансе'),
 ('meaning.gap',   1, 15, 'ask',      '2',  'разница оценок меньше — уточняющий вопрос');
```

Каждая правка веса — запись в `EXPERIMENTS.md` с показателями до и после на рабочем наборе.

## 4. Сказанное человеком (С3)

Записи сеанса — в `rita_wm` (А7), новых таблиц нет. Слова исправления и запоминания проверить в `rsense.react` и
`rita_chat_rule` (`kind = 'note_tell'`, 3 строки) — после С3 эти строки `rita_chat_rule` уходят в карантин.

## 5. Речь (С5)

### 5.1. Отбор (`speech.select`) и объём

```sql
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
 ('speech.select', 1, 15, 'answers',   '10', 'утверждение отвечает на отношение вопроса'),
 ('speech.select', 1, 25, 'essential', '4',  'из сути понятия'),
 ('speech.select', 1, 35, 'distinct',  '3',  'есть у понятия, нет у рода'),
 ('speech.select', 1, 45, 'own',       '2',  'своя связь, не унаследованная'),
 ('speech.select', 1, 55, 'far',       '6',  'штраф: унаследовано дальше второго колена'),
 ('speech.select', 1, 65, 'said',      '5',  'штраф: уже сказано в этом разговоре'),
 ('speech.select', 1, 75, 'weak',      '2',  'штраф: гипотеза'),
 ('speech.len',    1, 15, 'ask.min',     '1', 'ответ на вопрос, «коротко»'),
 ('speech.len',    1, 25, 'ask.normal',  '2', 'ответ на вопрос'),
 ('speech.len',    1, 35, 'ask.max',     '6', 'ответ на вопрос, «подробно»'),
 ('speech.len',    1, 45, 'tell.normal', '3', '«расскажи о X»'),
 ('speech.len',    1, 55, 'tell.max',    '8', '«расскажи подробно»'),
 ('speech.len',    1, 65, 'list_max',    '5', 'перечень длиннее — три главных и «и другое»');
```

### 5.2. Порядок (`speech.order`)

`key_name` — вид вопроса, `dir` — виды пунктов по порядку.

```sql
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
 ('speech.order', 1, 15, 'define',  'genus,distinct,property,use',        'определение'),
 ('speech.order', 1, 25, 'why',     'hedge,cause,mechanism,effect',       'объяснение'),
 ('speech.order', 1, 35, 'compare', 'common,diff_pairs',                  'чем отличаются'),
 ('speech.order', 1, 45, 'common',  'common,ground',                      'что общего: различий нет'),
 ('speech.order', 1, 55, 'yesno',   'verdict,ground,exception',           'да или нет'),
 ('speech.order', 1, 65, 'how',     'steps',                              'порядок действий'),
 ('speech.order', 1, 75, 'unknown', 'what_unknown,nearby,how_to_learn',   'незнание'),
 ('speech.order', 1, 85, 'tell',    'genus,distinct,link,offer',          'расскажи о X');
```

### 5.3. Просьбы о форме (`rsense.shape`)

`dir` — выражение по леммам; число предложений — из числительного рядом со словом «предложение».

```sql
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
 ('rsense.shape', 1, 15, 'len:min',        'коротко|кратко|одним словом|в двух словах|вкратце', 'Скажи одним словом'),
 ('rsense.shape', 1, 25, 'len:max',        'подробно|подробнее|детально|развёрнуто|полностью',  'Расскажи подробно'),
 ('rsense.shape', 1, 35, 'sentences:N',    'в N предложение|N предложение',                     'Опиши в трёх предложениях'),
 ('rsense.shape', 1, 45, 'audience:child', 'ребёнок|проще|простыми словами|по-простому|как для маленького', 'Объясни ребёнку'),
 ('rsense.shape', 1, 55, 'audience:expert','точно|строго|для инженера|научно|с числами',        'Скажи точно'),
 ('rsense.shape', 1, 65, 'layout:list',    'списком|по пунктам|по шагам|перечисли',             'Перечисли по пунктам');
```

«Ребёнок» в роли адресата (дательный падеж при глаголе речи) — форма; в роли темы («что такое ребёнок») — нет: решает
роль слова в разборе, а не само слово. Это и есть сбой 3.30.

### 5.4. Предложение продолжить, оговорки, проверка

```sql
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
 ('offer.never',    1, 15, 'query', 'none|count|math|math_steps|can_check|isa_check|measure', 'после этих ходов продолжить не предлагают'),
 ('offer.never',    1, 25, 'move',  'clarify|ask|learn',                                     'и после этих'),
 ('hedge.words',    1, 15, 'assumed',    'обычно|как правило|скорее всего|наверное',      'оговорка допущения'),
 ('hedge.words',    1, 25, 'hypothesis', 'предполагать|похоже|возможно|судя по',          'оговорка догадки'),
 ('hedge.words',    1, 35, 'given',      'с твоих слов|как ты сказал',                    'ссылка на собеседника'),
 ('speech.nocheck', 1, 15, 'ritual',     '1', 'ритуальные конструкции обратной проверке смысла не подлежат');
```

## 6. Конструкции речи

Формат строк `rita_construction`: `(lang, id, n, slot, req, need, note_ru)`; место `slot` — `вид:аргумент`:
`w` слово как есть, `p` знак, `c` понятие роли (падеж в `req`), `l` перечень, `s` строка значения, `q` цитата, `pr`
местоимение участника разговора, `pn` «он/она/оно» по роду роли, `x` лемма в форме, `v` глагол (лицо по `subj=`),
`n` число с существительным, `a` прилагательные, `e` событие, `loc` место. Образец — существующая `can_unknown`.

Новые конструкции (слова — пример; исполнитель записывает строками по местам и добавляет строку выбора в
`rita_branch`, `tbl = 'speak.construction'`, со своим `n`):

| `id` | Вид утверждения | Образец текста | Места |
| --- | --- | --- | --- |
| `not_parsed` | не разобрала остаток | «Я не разобрала: „без воды“. Скажи это иначе?» | `pr:speaker` `w:не` `v:разобрать` `p::` `q:rest` |
| `not_parsed_part` | ответила на часть | «Про „без воды“ я не разобрала» | `w:Про` `q:rest` `pr:speaker` `w:не` `v:разобрать` |
| `prose_hint` | не дотянулась | «Точно не скажу. У меня записано: „…“» | `w:Точно` `w:не` `v:сказать` `p:.` `w:У` `pr:speaker,gen` `w:записано` `p::` `q:quote` |
| `can_typical` | умеет, обычно | «Да, обычно птица умеет летать» | `w:Да` `p:,` `s:hedge` `c:theme` `v:уметь` `x:action` |
| `cannot_except` | исключение | «Нет. Птицы обычно летают, но пингвин — нет» | `w:Нет` `p:.` `c:genus,pl` `s:hedge` `v:action` `p:,` `w:но` `c:theme` `p:—` `w:нет` |
| `quant_all_no` | не все | «Нет: большинство летает, но пингвин и страус — нет» | `w:Нет` `p::` `s:most` `v:action` `p:,` `w:но` `l:except` `p:—` `w:нет` |
| `told_object` | возражение | «У меня записано иначе: … Откуда твои сведения?» | `w:У` `pr:speaker,gen` `w:записано` `w:иначе` `p::` … |
| `told_exception` | принято исключение | «Поняла: обычно так, а здесь иначе» | … |
| `revised` | пересмотр | «Исправила: глорп — красная птица. Что он ест камни — оставила» | `w:Исправила` `p::` … `l:kept` |
| `clarify_choice` | уточнение | «Ты спрашиваешь, кто из них крупнее, или рассказать ещё о пауке?» | `l:options` с союзом выбора |
| `basis_source` | источник | «Это записано в моей картине мира, источник — …» | `s:origin` |
| `basis_conf_*` | уверенность по статусу | семь конструкций по таблице [04](04-AWARENESS.md), раздел 2.3 | — |
| `basis_why_off` | признание | «Я ответила про паука, а ты спрашивал про слона и мышь» | `c:got,loc` `l:asked,loc` |
| `plain_<rel>` | простая надёжная форма | «Пингвин не умеет летать» | по одной на отношение: запасной выход проверки смысла |

Каждая новая конструкция проходит обратную проверку форм (`reverseCheck`) и, после С5-6, проверку смысла; иначе она
попадает в `speech.nocheck` со строкой в `LIMITS.md`.

## 7. Осознанность (С6)

```sql
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
 ('rsense.basis', 1, 15, 'basis_source',     'откуда знать|кто сказать|это точно|где прочитать|источник', 'Откуда ты знаешь?'),
 ('rsense.basis', 1, 25, 'basis_confidence', 'насколько уверенный|ты уверенный|не ошибаться ли|точно ли', 'Насколько ты уверена?'),
 ('rsense.basis', 1, 35, 'basis_why',        'почему так ответить|почему не знать|почему так решить',     'Почему ты так ответила?'),
 ('rsense.basis', 1, 45, 'basis_how',        'как вывести|как узнать|показать ход|как получить',          'Как ты это вывела?'),
 ('rsense.basis', 1, 55, 'basis_alt',        'мочь быть иначе|что ещё рассматривать|другой вариант',      'А могло быть иначе?'),
 ('rsense.metaop', 1, 15, 'simpler',  'проще|попроще|не понять|непонятно|простыми словами', 'Объясни проще'),
 ('rsense.metaop', 1, 25, 'shorter',  'короче|покороче|в двух словах|кратко',               'Короче'),
 ('rsense.metaop', 1, 35, 'more',     'подробнее|ещё|дальше|продолжать',                    'Подробнее'),
 ('rsense.metaop', 1, 45, 'rephrase', 'другими словами|иначе|по-другому|перефразировать',   'Скажи иначе'),
 ('rsense.metaop', 1, 55, 'example',  'например|пример|привести пример',                    'Приведи пример'),
 ('rsense.metaop', 1, 65, 'repeat',   'повторить|ещё раз|что ты сказать',                   'Повтори'),
 ('rsense.metaop', 1, 75, 'correct',  'неверно|неправильно|не так|ошибаться|не то',         'Это неверно'),
 ('confidence.say', 1, 15, 'known.all',     'basis_conf_sure',    'уверена: записано, источник'),
 ('confidence.say', 1, 25, 'known.typical', 'basis_conf_usual',   'обычно так; исключения бывают'),
 ('confidence.say', 1, 35, 'derived',       'basis_conf_derived', 'вывела сама; верно, если верны посылки'),
 ('confidence.say', 1, 45, 'computed',      'basis_conf_calc',    'посчитала; могу показать ход'),
 ('confidence.say', 1, 55, 'given',         'basis_conf_told',    'знаю только с твоих слов'),
 ('confidence.say', 1, 65, 'assumed',       'basis_conf_assume',  'допущение: так бывает обычно'),
 ('confidence.say', 1, 75, 'hypothesis',    'basis_conf_guess',   'предполагаю, проверить не могу');
```

`rsense.more` и `rsense.meta_ask` уже есть: сверить и не дублировать. Операция узнаётся, только если в реплике нет своих
сущностей картины мира (А14) — так «Кто больше: слон или мышь?» перестаёт быть операцией `more`.

Классы ошибок (`rita_error.kind`, закрытый список): `misroute`, `not_parsed`, `lost_condition`, `wrong_sense`,
`context_leak`, `default_overreach`, `told_ignored`, `answer_off_question`, `speech_defect`, `empty`, `false_recall`.
Хранить списком `rita_order`, `tbl = 'error.class'`; запись с классом вне списка — ошибка теста.

### 7.1. Модель себя: обязательные связи `self:rita`

Собирает инструмент (карточка С6-3). Понятия-объекты проверить в базе; чего нет — завести в ветви о самой Рите.

| Связь | Откуда значение |
| --- | --- |
| `self:rita is_a obj:thinking_machine` | уже есть |
| `self:rita can <умение>`, знак `+`, `basis: observation` | каждая компетенция `rita_competence` с показателем мерила ≥ порога |
| `self:rita can <умение>`, знак `-` | заявленное в документах умение, которого нет в компетенциях или мерило ниже порога |
| `self:rita can act:err`, знак `+`, `quant: some` | постоянная строка: ошибаться может |
| `self:rita has_part <зона>` | зоны `Rita/brain/README.md`, порты |
| `self:rita has_quality <свойство>` | повторяемость, объяснимость — только свойства, подтверждённые проверкой (`decision-audit --replay` = 0) |
| факты сути: числа мерил, объём картины мира, число открытых ограничений | `mind-eval`, счётчики таблиц, `grep -c "Открыто" Rita/docs/LIMITS.md` |
| суть «чувств нет; есть состояние: что в работе, что не понято, что в очереди» | постоянная строка, утверждает владелец |

## 8. Арбитр (С7)

```sql
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
 ('arbiter.rule', 1, 15, 'drop_uncovered',  '1', 'кандидат, не покрывший вопрос, отбрасывается'),
 ('arbiter.rule', 1, 25, 'best_status',     'computed,known,derived,given,assumed,hypothesis,unknown', 'порядок статусов'),
 ('arbiter.rule', 1, 35, 'specific_first',  '1', 'частное раньше общего'),
 ('arbiter.rule', 1, 45, 'merge_equal',     '1', 'равные и согласные — объединить'),
 ('arbiter.rule', 1, 55, 'both_if_clash',   '1', 'равные и противоречащие — сказать оба, сомнение'),
 ('arbiter.rule', 1, 65, 'seek_if_unknown', '1', 'все не знают — ход «поиск», затем честное незнание');
```

## 9. Сводка: что заводится и на какой ступени

| Ступень | Таблицы `rita_order` | Отдельные таблицы | Конструкции |
| --- | --- | --- | --- |
| С1 | `guard`, `rsense.function`, `cover.query`, `claim.rel`, `error.class` | — (`rita_error` есть) | `not_parsed`, `not_parsed_part`, `prose_hint` |
| С2 | `rel.default`, `rel.single`, `rsense.quant`, `quant.say`, `depth.isa`, `neg.adj` | столбцы `rita_relation` | `can_typical`, `cannot_except`, `quant_all_no` |
| С3 | — | записи `rita_wm` | `told_object`, `told_exception`, `revised` |
| С4 | `rsense.modal`, `cond.prep`, `verb.pair`, `meaning.score`, `meaning.gap` | `rita_rel_word` | `clarify_choice` |
| С5 | `speech.select`, `speech.len`, `speech.order`, `rsense.shape`, `offer.never`, `hedge.words`, `speech.nocheck` | — | `plain_<rel>` |
| С6 | `rsense.basis`, `rsense.metaop`, `confidence.say` | `Rita/kb/99-self-model.sql` (собирается) | `basis_*` |
| С7 | `arbiter.rule` | — | — |
