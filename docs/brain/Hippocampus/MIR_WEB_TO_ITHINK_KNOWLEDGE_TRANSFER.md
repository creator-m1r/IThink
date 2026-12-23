# MIR Web → IThink: перенос знаний и алгоритмических компонентов

**Дата аудита:** 2026-12-20  
**Источники:** закрытый `creator-m1r/mir_web` (main) и публичный `creator-m1r/IThink` (main).  
**Статус:** первичный аудит подтверждённых файлов; переносимый пакет частичный; полный перенос базы знаний не заявляется.  
**Правило:** не упрощать исходные знания, не переписывать исходники MIR Web, не запускать GitHub Actions.

## 1. Итог

MIR Web содержит самостоятельную систему Риты: PHP-мозг, SQL-картину мира, языковой лексикон, алгоритмы понимания и обучения, хранилище кандидатов, исследовательский контур, причинные связи и реестр компетенций.

IThink уже имеет другую, более общую SQL-память:
- `memory_records` и неизменяемые `memory_record_versions`;
- `memory_sources`, `memory_record_sources`, `memory_evidence`;
- `memory_relations`, `memory_hypotheses`, `memory_events`;
- полные версии документов и исходные диапазоны;
- SQL-кандидаты структурирования, граф операций, typed expression AST;
- гипотезы, свидетельства и граф зависимостей.

Поэтому перенос должен быть адаптацией знаний и алгоритмов к IThink, а не заменой SQL Memory Core схемой Риты.

## 2. Подтверждённая модель MIR Web / Rita

### 2.1 Архитектурное разделение

`Rita/README.md` описывает:
- `brain/` — PHP-алгоритмы мышления;
- `kb/` — SQL-знания и правила;
- `lex/` — лексикон;
- `memory/<machine>/` — выученное конкретной машины;
- `machine/` — алгоритмы как данные;
- `contracts/` — контракты модулей и слоёв;
- `tools/` и `tests/` — инструменты и проверки.

Важный принцип Риты — данные отделены от алгоритмов. Это совпадает с IThink SQL Memory Core: знания не должны накапливаться в PHP-коде.

### 2.2 Слои мышления

`Rita/brain/README.md` и `Rita/contracts/layers.json` задают направленную иерархию:
`infra → knowledge → perception → language → reasoning → decision → imagination → learning → neural → competences → ports → core → api`.

Внутри IThink эту карту нельзя копировать как готовую структуру директорий. Её полезно сохранить как исходную карту компетенций и зависимостей для последующего сопоставления с единым runtime IThink.

Ключевые ограничения исходной системы:
- нейросетевой слой выдаёт только гипотезы и не пишет в постоянную картину мира;
- новые знания проходят отдельные ворота;
- синхронный цикл мышления отделён от фонового процесса;
- модули взаимодействуют через контракты/порты;
- изменения слоёв контролируются автоматической проверкой.

### 2.3 Модель мира

`Rita/docs/06-WORLD-GRAPH.md` описывает граф контейнеров, связей, фактов и правил. Типы контейнеров включают предмет, свойство, значение, действие, величину, отношение, ситуацию, агента и компетенцию.

Особенно ценный механизм — разделение признаков сущности:
- `essential` — определяющие признаки;
- `typical` — типичные, допускающие исключения;
- `accidental` — случайные признаки.

Это даёт IThink основу для классификации без сведения понятия к одному названию или набору случайных признаков. В IThink требуется хранить контекст, источник, отрицательные примеры и версию определения.

Другие полезные семейства: `is_a`, часть-целое, свойства и слоты, действия, события, причинные зависимости, измерения, история состояний и временные переходы.

### 2.4 Самообучение

`Rita/docs/10-LEARNING.md` и `Rita/brain/learning/README.md` описывают обучение из текстов, книг, диалогов и примеров. `RitaSelfLearn.php` реализует корпусное разделение на обучающую и отложенную проверочную части, выделение конструкций предложения, опорных элементов и заполненных смысловых мест.

Полезные принципы для переноса:
1. отложенные материалы не участвуют в выводе правила;
2. извлечённое правило сохраняет примеры и объяснение решения;
3. поддержка из нескольких документов важнее частоты в одном тексте;
4. неизвестное и неоднозначное не дополняются догадкой;
5. новое знание остаётся кандидатом до отдельной проверки;
6. изменение правила должно повторно проверяться на контрольном наборе.

Сам файл `RitaSelfLearn.php` нельзя включить в IThink без адаптации: он зависит от RitaMemory, RitaWord, RitaSentence, RitaTrace, RitaRead, RitaPerceive и десятков таблиц/словарей Риты. Переносятся алгоритмические принципы и тестовые случаи, не весь файл с неразрешёнными зависимостями.

### 2.5 Защита кандидатов

`RitaCandidateStore.php` использует отдельную SQLite-базу, fingerprint для точного дубликата, исходную цитату, сущности, отношения, основание, решения и журнал. Обычный перенос в постоянную память намеренно отказывает, если отсутствует проверяемый доверенный контекст.

`RitaLearned.php` дополнительно ограничивает запись в картину мира: базовые строки пишет загрузчик; самообучение не может само присвоить статус confirmed; каждое изменение журналируется.

Эти ограничения особенно ценны для IThink и сохранены в новом адаптере кандидатов.

## 3. Что перенесено в IThink этим этапом

| Артефакт | Новый путь IThink | Статус |
|---|---|---|
| Склонение прилагательных и причастий | `AGI_php/knowledge/source_snapshot/source/kb/05-adjectives.sql` | Byte-exact |
| Спряжение глаголов и формы | `AGI_php/knowledge/source_snapshot/source/kb/06-verbs.sql` | Byte-exact |
| Словообразовательные суффиксы | `AGI_php/knowledge/source_snapshot/source/kb/09-suffixes.sql` | Byte-exact |
| Русские части речи и парадигмы | `AGI_php/knowledge/source_snapshot/source/kb/04-nouns.sql` | Byte-exact |
| Корни слов, включая инженерные | `AGI_php/knowledge/source_snapshot/source/kb/11-roots.sql` | Byte-exact |
| Словообразовательные модели и производные | `AGI_php/knowledge/source_snapshot/source/kb/12-wf-models.sql` | Byte-exact |
| Базовая схема мира Риты | `AGI_php/knowledge/source_snapshot/source/kb/20-knowledge-schema.sql` | Byte-exact |
| Художники и биографические утверждения | `AGI_php/knowledge/source_snapshot/source/kb/21-artists.sql` | Byte-exact, factual review pending |
| Математические, физические и химические формулы | `AGI_php/knowledge/source_snapshot/source/kb/27-formulas.sql` | Byte-exact |
| Учёные, открытия, даты и области | `AGI_php/knowledge/source_snapshot/source/kb/35-science-people.sql` | Byte-exact, factual review pending |
| Полная схема памяти мозга Риты | `AGI_php/knowledge/source_snapshot/source/kb/80-brain-schema.sql` | Byte-exact, reference-only |
| Маршруты мышления, порядок графового обхода и бюджеты | `AGI_php/knowledge/source_snapshot/source/kb/91-brain-mind.sql` | Byte-exact, reference-only |
| Строение вещества, атомов и частиц | `AGI_php/knowledge/source_snapshot/source/world/91-structure.sql` | Byte-exact, requires Rita schema |
| Физические величины, законы, единицы и время | `AGI_php/knowledge/source_snapshot/source/world/94-quantities-time.sql` | Byte-exact, requires Rita schema |
| Геометрия, задачи, объяснения законов и рамки ответов | `AGI_php/knowledge/source_snapshot/source/world/95-problems.sql` | Byte-exact, requires Rita schema |
| Контракт слоёв Риты | `AGI_php/knowledge/source_snapshot/source/contracts/layers.json` | Byte-exact |
| Манифест происхождения и сверки | `AGI_php/knowledge/source_snapshot/MANIFEST.json` | Source blob SHA and target paths |

Для всех 33 SQL-файлов, JSON-контракта и JSON regression probes сравнение Git blob SHA источника и назначения прошло успешно: содержимое побайтно совпадает. Это перенос исходных артефактов, а не запуск SQL и не автоматическое принятие содержащихся утверждений как истинных.

Исходные файлы в MIR Web не изменялись.

## 4. Что намеренно не копируется напрямую

### 4.1 PHP-мозг Риты целиком

Модули используют общий runtime Риты, собственный RitaMemory, порты, таблицы и реестры. Прямое включение создаст второй параллельный разум и две конкурирующие памяти. Вместо этого конкретные алгоритмы должны портироваться в IThink по одному, с сохранением происхождения и тестов.

### 4.2 Машинная память и пользовательские данные

Не переносить автоматически:
- `Rita/memory/<machine>/` — персональное выученное и опыт отдельных машин;
- `Rita/var/` — рабочие базы, sandbox и runtime-файлы;
- разговоры, сессии, пользовательские записи и частные файлы;
- `.env`, пароли, API-ключи, приватные сертификаты и конфигурацию серверов.

Эти данные требуют отдельного отбора, классификации приватности и проверки прав на перенос.

### 4.3 Лексикон OpenCorpora

`Rita/lex/README.md` указывает 167 тысяч лемм OpenCorpora и лицензию CC BY-SA. Сам массив лексикона в текущем пакете не копировался. Перед переносом требуется сохранить точную версию источника, авторство, лицензионное уведомление и выполнить применимые условия ShareAlike для производных баз/распространения.

### 4.4 Старые схемы

`Rita/kb/20-knowledge-schema.sql` — старый базовый набор. Более полная схема — `Rita/kb/80-brain-schema.sql`; она сохранена в IThink, но её начальные seed-файлы `81…84-brain-*.sql` ещё не перенесены. Файлы `world/91`, `world/94`, `world/95` и `91-brain-mind.sql` зависят от этой схемы и порядка загрузки. Ни один из них нельзя запускать в IThink Memory Core.

## 5. Сопоставление моделей

| Rita / MIR Web | IThink | Решение |
|---|---|---|
| `rita_entity` / world container | `memory_records` + специализированные semantic records | Сущности и упоминания должны быть разделены |
| `rita_link` / relation | `memory_relations` | Сохранять направление, тип, контекст и evidence |
| `rita_fact` | `memory_facts` + evidence | Факт без происхождения остаётся неподтверждённым |
| `rita_essence` | будущая типизированная модель признаков | Разделить essential/typical/accidental |
| `rita_causal` | `memory_relations` + hypotheses/evidence | Причина не выводится из одной корреляции |
| `rita_event`, `rita_history` | `memory_observations`, `memory_episodes`, relations | Сохранить время и историю |
| `rita_formula` | versioned `memory_records` (record_type=formula) | Формулы остаются данными, не PHP-константами |
| `rita_order`, `rita_branch` | SQL registries / versioned algorithm records | Условия ветвлений остаются данными |
| `RitaCandidateStore` | structured candidates + memory records | Импорт только в candidate/quarantine |
| `RitaLearned` | IThink admission/governance policy | Кандидат не повышает себя до verified |
| `RitaSelfLearn` | AL-AR04-243 learning pipeline | Переносить этапами, не копировать зависимости |

## 6. Следующие этапы полного переноса

1. Получить полный точный inventory `Rita/kb/*.sql`, `Rita/lex/`, `Rita/machine/` и определить объёмы/версии.
2. Сохранить все SQL-файлы как неизменяемые source artifacts с SHA-256, Git blob SHA и путями.
3. Разобрать таблицы и INSERT/REPLACE/UPDATE, не выполняя неизвестный SQL в основной БД.
4. Создать адаптеры для сущностей, атрибутов, отношений, событий, причинных связей, законов, формул и языковых данных.
5. Импортировать записи в IThink как кандидаты с source spans, исходным SQL-файлом и точной строкой/оператором.
6. Сопоставить идентификаторы и дубликаты с текущей памятью IThink; неоднозначные соответствия оставить unresolved.
7. Выполнить отчёт по конфликтам, количеству записей, потерям и повторяемости.
8. Портировать алгоритмы: world classification, essence checking, relation traversal, event/causal retrieval, text-learning with holdout, candidate sorting and admission gates.
9. Добавить тесты на сохранение семантики, отрицательные случаи и отказ от ложного слияния.
10. Только после локального ручного подтверждения подключать новые процедуры к единому runtime.

## 7. Статус и честные границы

- MIR Web и IThink были прочитаны через GitHub; MIR Web закрытый, доступ подтверждён.
- В IThink перенесены 33 SQL-файла и JSON-контракт слоёв; Git blob SHA источника и назначения совпадают для каждого файла. Это частичный пакет, не полная выгрузка базы.
- Добавлены пять PHP-компонентов: admission policy, импорт кандидатов, классификатор существенных признаков, детерминированное разбиение обучающего корпуса и кольцевой обход графа.
- Код не был выполнен локально в checkout, PHP lint и тесты не запускались.
- Действующие миграции IThink 001–008 не изменялись.
- GitHub Actions не запускались.
- Полный импорт всех таблиц Риты, лексикона, machine memory и интеграция всех PHP-модулей не заявляются.


## 8. Additional algorithm port

`EntityEssenceClassifier` ports the essential/typical/accidental trait distinction from Rita's world graph into a pure PHP IThink component. It returns candidate-level MATCH/REJECT/INDETERMINATE results, preserves unknown observations, and does not merge entities. Its local validation plan is EXP-107; no execution is claimed.


## 9. Дополнительный порт обучения

Из `RitaSelfLearn::corpus()` перенесено детерминированное разбиение документов/глав/длинных текстов на learn и check units: `AGI_php/src/Brain/Hippocampus/LearningCorpusPartitioner.php`. Отложенная часть не попадает в обучающую выборку; отсутствие holdout запрещает подтверждение кандидатов. Проверка описана в EXP-108, локально не запускалась.


## 10. Порт графового поиска

Из `RitaRings.php` перенесён детерминированный обход колец близости в `KnowledgeGraphRingTraversal`: обход по заданному порядку типов связей, ограничение бюджета, сохранение направления обратного прохода, поиск ближайшего узла с путём и аналогии как кандидата. Это read-only алгоритм над переданным снимком рёбер. Проверка EXP-109 написана, но локально не запускалась.


## 11. Права и лицензии

В проверенных путях MIR Web не найден файл LICENSE. Отсутствие лицензии не означает public domain и не даёт автоматического разрешения на публикацию или перелицензирование. IThink указывает MIT для PHP-пакета, но это не должно автоматически распространяться на импортированные исходники MIR Web и производные модули. Граница прав и обязательное подтверждение правообладателя описаны в `AGI_php/knowledge/source_snapshot/RIGHTS.md`. Лексикон OpenCorpora не копировался из-за CC BY-SA 3.0 и необходимости отдельного выполнения условий лицензии.


## 12. Дополнение языковой базы (2026-12-20)

В ходе продолжения сверены и добавлены побайтно три исходных SQL-файла из `Rita/kb`: `05-adjectives.sql`, `06-verbs.sql`, `09-suffixes.sql`. Их Git blob SHA зафиксированы в `AGI_php/knowledge/source_snapshot/MANIFEST.json`. Эти файлы остаются reference-only: они содержат операторы для таблиц Риты и не являются миграциями IThink. Предположительные имена отсутствующих файлов не заносились в инвентарь без подтверждения фактического пути в исходном репозитории.


## 13. Схемы, семантика и инженерный язык (2026-12-20)

По точному inventory каталога `Rita/kb` добавлены ещё 13 SQL-файлов: `00-schema.sql`, `01-modes-schema.sql`, `02-talk-schema.sql`, `03-grammar-schema.sql`, `07-pronouns-numerals.sql`, `08-prefixes.sql`, `10-language.sql`, `14-engineering-lexicon.sql`, `15-semantic-roles.sql`, `15-sketch.sql`, `16-patterns-frames.sql`, `16-rcl-features.sql`, `17-assembly.sql`. Они содержат базовые схемы, морфологические и семантические данные, инженерную лексику и описание команд RCL/сборок. Все 13 целевых файлов повторно прочитаны из IThink; Git blob SHA совпал с исходным SHA каждого файла.

Каталог `Rita/kb` теперь проинвентаризирован через GitHub Contents API. В нём существенно больше SQL-файлов, чем ранее предполагалось: многочисленные `99-*` пакеты, отдельные ветви языка, инженерии, мышления, обучения и знаний. Это не означает, что весь каталог перенесён. Переносить его целиком без группировки зависимостей нельзя: часть файлов — схемы, часть — данные, часть — экспериментальные наборы и большие словари. `13-lexicon.sql`, `20-lexicon.sql` и большой `99-ling-p-stress-dict.sql` оставлены вне пакета до проверки происхождения и лицензионных условий.

Все новые SQL-файлы — неизменяемые reference snapshots. Их нельзя выполнять непосредственно в SQLite/MySQL Memory Core IThink. Для подключения требуется отдельный адаптер, который разберёт допустимые INSERT/REPLACE/UPDATE в безопасные кандидаты, сохранив исходный файл, оператор, строку, fingerprint и статус проверки.


## 14. Полный inventory исходной базы знаний

Получено полное дерево Git для `Rita/kb` с `truncated=false`: 3 741 файловых объектов и 134 каталога (3 875 записей вместе с корнем). Инвентарь сохранён в `AGI_php/knowledge/source_snapshot/SOURCE_INVENTORY.json`: относительный путь, Git SHA, размер и тип объекта. Это метаданные происхождения, а не копия всего содержимого. Текущие 28 SQL-файлов — отобранная часть; остальные 3 700+ файлов не считаются перенесёнными. Следующий этап — тематическая классификация дерева и выделение зависимостей между schema, seed data, algorithm data, language corpora, experimental sets и runtime state. Нельзя массово импортировать их по одному только имени или номеру.


## 15. Спецификация безопасного SQL-адаптера

Создана нормативная спецификация `docs/brain/Hippocampus/MIR_WEB_SQL_SNAPSHOT_ADAPTER_SPEC.md`. Она задаёт разбор SQL как текста без выполнения, посимвольное выделение операторов с сохранением byte offsets, ограниченную грамматику INSERT/REPLACE/UPDATE, точные десятичные значения, происхождение каждой строки, детерминированные fingerprint, карантин кандидатов, зависимость от исходной схемы и лицензионные ворота. Спецификация отдельно запрещает выполнение SQL, создание `rita_*` таблиц в IThink и автоматическое повышение кандидатов. Реализация парсера и импортёра SQL пока отсутствует; существующий `CandidatePackageImporter` принимает только JSON-формат RitaCandidateStore.


## 16. Первый компонент SQL-адаптера

Добавлен `AGI_php/src/Brain/TemporalLobe/SqlStatementLexer.php`: лексическое разделение SQL-снимка на исходные операторы с учётом строк, идентификаторов в кавычках, комментариев, CRLF/LF и завершающего оператора без `;`. Диапазоны сохраняются в байтовых смещениях и координатах строк/столбцов. Добавлен тест `AGI_php/tests/sql_statement_lexer.php` с фикстурами. Тесты и PHP lint не запускались. Лексер не является SQL-парсером строк и не импортирует данные; последующие компоненты определены спецификацией, но пока не реализованы.


## 17. Расширение модели мира

Добавлены пять SQL-снимков `Rita/kb/world`: `00-domains.sql` (дерево областей), `90-links.sql` (межобластные причинные стыки), `92-foundation.sql` (фундаментальные понятия, связи, сущности и события), `93-essence.sql` (существенные признаки корневых понятий), `zzzz-lw-botany-9-fixes.sql` (поздние операции исправления ботанической ветви). Дополнительно перенесён `probes-94.json` — контрольные вопросы и ожидаемые ответы по величинам, законам и времени. Все шесть файлов повторно прочитаны из IThink, Git blob SHA совпадает с источником. Часть SQL содержит DELETE/REPLACE; это ещё одна причина хранить их как неизменяемые текстовые снимки и никогда не выполнять напрямую. Всего теперь 33 SQL-снимка и два JSON-артефакта (контракт слоёв и контрольные probes).


## 18. Парсер INSERT/REPLACE

Добавлен `AGI_php/src/Brain/TemporalLobe/SqlInsertStatementParser.php`. Он принимает дескриптор оператора от лексера и разбирает только ограниченную форму `INSERT INTO ... (columns) VALUES (...), (...)` или `REPLACE INTO ...`. Поддерживаются строковые литералы с удвоением кавычки, числовые литералы с сохранением исходной десятичной записи, `NULL`, пустая строка, простые/квалифицированные имена таблиц и несколько строк в одном операторе. Функции, выражения, несоответствие числа столбцов и значений и посторонний хвост отклоняются. Результат несёт исходный диапазон, SHA оператора, SHA строки и фиксированные статусы `CANDIDATE` / `NOT_EXECUTABLE`. Добавлен тест `AGI_php/tests/sql_insert_parser.php`. PHP lint и тесты не запускались; GitHub Actions не использовались.


## 19. Проверка Git blob и конверт кандидата

Добавлен `GitBlobShaVerifier`: вычисляет Git object SHA-1 по точной формуле `SHA1("blob " + byte_length + NUL + content)` и отклоняет несовпадающий исходник до разбора. Добавлен тест с известным объектом `hello world\n` и проверками изменения байтов.

Добавлен `SqlRowCandidateFactory`: формирует конверт `unified-sql-row-candidate/1`, включает репозиторий, commit, путь, blob SHA, координаты оператора, номер строки, исходные и декодированные значения, версию парсера и лицензионную классификацию. Идентификатор вычисляется SHA-256 от length-prefixed полей, поэтому границы полей однозначны. Повторный запуск с теми же данными даёт тот же fingerprint; смена source blob или версии парсера создаёт новый. Статусы жёстко остаются `CANDIDATE`, `NOT_EXECUTABLE`, `review_required=true`. Компонент только создаёт PHP-массив; записи в Memory Core пока не выполняются.

Добавлен тест `sql_row_candidate_factory.php`. Все новые тесты остаются `NOT_RUN`; PHP lint не запускался, GitHub Actions не использовались.


## 20. Пассивный парсер CREATE TABLE

Добавлен `SqlCreateTableParser.php`. Он преобразует `CREATE TABLE` только в справочное описание схемы: имя таблицы, порядок и номера столбцов, первый токен типа, точный исходный фрагмент аргументов типа, маркеры `NOT NULL` и inline PK/UNIQUE, а также распознаваемые классы ограничений PRIMARY KEY, UNIQUE, FOREIGN KEY и CHECK. Составные ключи сохраняются как списки столбцов. Неизвестные ограничения и хвостовые параметры таблицы сохраняются в исходном виде; выражения DEFAULT/CHECK/FOREIGN KEY не вычисляются. Повторяющиеся имена столбцов отклоняются. Результат имеет `SCHEMA_REFERENCE_ONLY` и `NOT_EXECUTABLE`.

Добавлен `tests/sql_create_table_parser.php`: проверяются quoted/qualified table name, `IF NOT EXISTS`, точный порядок столбцов, типовые аргументы, raw DEFAULT, NOT NULL, PK/UNIQUE/FK/CHECK, opaque table options и ошибки некорректной схемы. Тесты пока не запускались; PHP lint — `NOT_RUN`; GitHub Actions не использовались.


## 21. Явный реестр зависимостей схем

Добавлен `SqlSchemaDependencyRegistry.php` и тест `sql_schema_dependency_registry.php`. Реестр принимает декларации зависимостей как данные (предполагается загрузка из проверенного JSON-файла), а не как захардкоженные PHP-массивы. Декларация связывает точный путь и Git blob SHA файла с данными, имя таблицы, точный путь и blob SHA файла со схемой. Совпадения только по имени таблицы или соседству файлов недостаточно.

Результаты разрешения разделены: `SCHEMA_UNRESOLVED` (нет явной декларации), `SCHEMA_DEPENDENCY_AMBIGUOUS` (несколько деклараций), `SCHEMA_REFERENCE_MISSING` (схема заявлена, но не зарегистрирована), `SCHEMA_COLUMN_MISMATCH` (в INSERT присутствует неизвестный столбец) и `SCHEMA_RESOLVED`. Регистр имён столбцов при проверке совместимости не учитывается, исходное написание и порядок сохраняются. Реестр пока работает только в памяти, не сохраняет состояние в SQL и не формирует семантические знания. Перед регистрацией вызывающая сторона обязана проверить байты исходников через `GitBlobShaVerifier`.

Тесты и PHP lint не запускались. GitHub Actions не использовались.


## 22. Пассивный парсер UPDATE и операция изменения

Добавлен `SqlUpdateStatementParser.php` и тест `sql_update_parser.php`. Узкая грамматика принимает только скалярные присваивания строковых, числовых и NULL-значений, а также предикаты равенства и `IS [NOT] NULL`, соединённые через AND. Обязателен WHERE. Дубликаты присваиваний, выражения/функции, OR и неизвестный синтаксис отклоняются.

Результат не является INSERT-кандидатом или фактом: `operation_kind=ROW_UPDATE`, `admission_status=OPERATION_CANDIDATE`, `execution_status=NOT_EXECUTABLE`. Предикат структурно разобран, но не вычислен. Предыдущее состояние явно имеет `UNKNOWN_NOT_RECONSTRUCTED`, последующее — `NOT_COMPUTED`. Никакие строки не меняются, состояние не реконструируется. Это первая запись истории операций, а не механизм replay.

Тесты и PHP lint не запускались; GitHub Actions не использовались.


## 23. Детерминированный конверт UPDATE-операции

Добавлены `SqlOperationCandidateFactory.php` и `sql_operation_candidate_factory.php`. Фабрика отделена от `SqlRowCandidateFactory`, поскольку UPDATE — это операция над состоянием, а не новая строка. Fingerprint включает репозиторий, commit, путь, source blob SHA, ordinal оператора, SHA-256 структуры таблицы/присваиваний/предиката/исходного statement hash и версию парсера. Поля кодируются с length-prefix перед хешированием.

Конверт сохраняет AST предиката, порядок присваиваний, source span, rights classification, `UNKNOWN_NOT_RECONSTRUCTED` и `NOT_COMPUTED`. Неизвестная классификация прав отклоняется. Изменение source blob или версии парсера создаёт отдельную идентичность. Фабрика не проверяет байты самостоятельно: вызывающий код обязан предварительно использовать `GitBlobShaVerifier`. Она не применяет операцию, не выполняет replay и не записывает её в Memory Core.

Тесты и PHP lint не запускались; GitHub Actions не использовались.


## 24. Временной конверт события-кандидата

Добавлены `AGI_php/src/Brain/TemporalLobe/TemporalEventEnvelopeFactory.php` и тестовые фикстуры `AGI_php/tests/temporal_event_envelope_factory.php`. Компонент принимает только уже сформированный неисполняемый operation candidate, явно переданные временные оси и ссылки на доказательства. Он создаёт детерминированный конверт `ithink-temporal-event-candidate/1`.

Разделены четыре независимые временные оси: порядковый номер в исходном файле, время Git commit, valid time (когда утверждение относится к предметному миру) и observed time (когда свидетельство было записано/замечено системой). Неизвестные значения остаются UNKNOWN/null. Нельзя переносить timestamp с одной оси на другую или подставлять текущее время. Известные временные значения обязаны содержать basis, а формат нормализуется с сохранением часового смещения.

Фабрика не определяет порядок событий: `ordering.status=NOT_DERIVED`. Она не связывает сущности по сходству, не вычисляет WHERE, не восстанавливает состояние до/после операции и не запускает replay. Оба состояния остаются `UNKNOWN_NOT_RECONSTRUCTED`, переход — `NOT_RECONSTRUCTED`, replay — `PROHIBITED`, автоматическое повышение до факта — false. Ссылки на доказательства обязательны; пустой список и повторяющиеся evidence ID отклоняются.

Это только pure PHP envelope factory. SQL-хранилище временных событий, построитель частичного порядка, анализ конфликтов и реконструкция состояния не реализованы. PHP lint и тесты не запускались; GitHub Actions не использовались.


## 25. Построитель частичного временного порядка

Добавлены `AGI_php/src/Brain/TemporalLobe/TemporalOrderingResolver.php` и `AGI_php/tests/temporal_ordering_resolver.php`.

Резолвер принимает временные события и отдельные утверждения о предшествовании. Каждое утверждение обязано иметь уникальный ID, две существующие разные конечные точки, основание, статус `REVIEWED` и хотя бы одну ссылку на доказательство. Не проверенные утверждения, пустые ссылки, неизвестные события, дублирующиеся идентификаторы и самоссылки отклоняются. Несколько доказательств одного ребра сохраняются отдельными утверждениями, но в графе ребро учитывается один раз.

Построение выполняется алгоритмом Кана с детерминированными слоями готовых узлов. Результаты:
- `ORDER_TOTAL` — все слои содержат по одному событию, порядок однозначен;
- `ORDER_PARTIAL_AMBIGUOUS` — хотя бы в одном слое несколько событий, их взаимный порядок не установлен;
- `ORDER_CONFLICT_CYCLE` — утверждения образуют направленный цикл.

Циклические узлы отделены от узлов, которые лишь заблокированы циклом по исходящему пути. Ребро не удаляется автоматически ради устранения противоречия. В отсутствие утверждений независимые события остаются несравнимыми; timestamp, commit date, ordinal файла, позиция в массиве и ID события не используются для создания скрытых рёбер.

Результат — отдельный конверт `ithink-temporal-order-resolution/1`; исходные события не мутируются. Реконструкция состояния, SQL-запись, replay и автоматическое повышение фактов не выполняются. Фикстуры включают полный порядок, частичную неоднозначность, цикл, downstream-блокировку, неподтверждённое утверждение, отсутствие доказательств, неизвестный event ID и неизменность входных данных.

PHP lint и тесты не запускались; GitHub Actions не использовались.


### Примечание по масштабированию графа

После первичной реализации обход оптимизирован: Kahn использует очередь текущего слоя и следующий фронтир, а поиск циклов — явный стек кадров вместо рекурсивных вызовов PHP. Основной обход графа имеет сложность O(V + E), не считая сортировки слоёв и идентификаторов. Добавлена фикстура цепочки из 256 событий. Это регрессионный сценарий, не benchmark и не гарантия предельной ёмкости. Код и тест записаны в GitHub; локальное выполнение не подтверждено.


Каждое утверждение о порядке теперь проверяется против каталога доказательств, собранного из evidence-ссылок входных событий. Утверждение с идентификатором доказательства, отсутствующим во всех входных конвертах, отклоняется. Добавлена отрицательная фикстура на detached evidence.


## 26. Анализ временных пробелов и противоречий

Добавлены `AGI_php/src/Brain/TemporalLobe/TemporalGapConflictAnalyzer.php` и `AGI_php/tests/temporal_gap_conflict_analyzer.php`.

Анализатор принимает только проверенные утверждения о свойствах сущностей с явными entity/property references, fingerprint значения, положительным интервалом valid time `[valid_from, valid_to)`, ссылкой на существующее событие и evidence ID, принадлежащими именно этому событию. Он обнаруживает конфликт только при совпадении точных ссылок сущности и свойства, различии fingerprint значений и пересечении интервалов. Он не выбирает победителя, не объединяет утверждения и не устанавливает истинность значения.

Пробелы обнаруживаются только внутри явно переданных окон контроля покрытия. Интервалы свидетельств связываются с конкретными событиями и их evidence. Непокрытые части окна выдаются как `EVIDENCE_COVERAGE_GAP` с интерпретацией `UNKNOWN_NOT_PROOF_OF_NO_EVENT`. Это означает отсутствие достаточного покрытия предоставленными свидетельствами, а не отсутствие события или изменения в реальном мире.

Компонент не разрешает идентичность сущностей, не устанавливает порядок событий, не восстанавливает состояние, не исполняет SQL, не записывает данные в SQL и не повышает утверждения до фактов. Используются интервалы с полуоткрытой семантикой; даты должны быть offset-aware ISO-8601, некорректные календарные даты и интервалы нулевой/отрицательной длины отклоняются. Сравнение конфликтов пока попарное O(A²).

PHP lint и тесты не запускались; GitHub Actions не использовались.


Дополнение к разделу 26: интервальная арифметика анализатора зафиксирована на точности целых секунд. Дробные секунды отклоняются, а не отбрасываются при преобразовании в Unix timestamp. Проверка календарной корректности выполняется отдельно после разбора даты. Это ограничение должно быть снято только после реализации и тестирования точной субсекундной арифметики.


## 27. Генератор гипотез временного состояния

Добавлены `AGI_php/src/Brain/TemporalLobe/TemporalStateHypothesisEngine.php` и `AGI_php/tests/temporal_state_hypothesis_engine.php`.

Компонент формирует ограниченное множество кандидатов значений состояния для явно заданных сущности, свойства и временного интервала. Входы: временные конверты событий, результат разрешения частичного порядка, проверенные утверждения о свойствах и явно заданные области анализа.

Утверждение поддерживает гипотезу только тогда, когда его valid-time интервал полностью покрывает запрошенную область. Частичное пересечение не экстраполируется. Одинаковые fingerprint значений объединяются с сохранением всех ссылок на утверждения, события и свидетельства. Разные fingerprint остаются отдельными альтернативами со статусом `ALTERNATIVE_UNRESOLVED`.

Проверка результата порядка требует точного совпадения набора event IDs и отклоняет циклический порядок. При этом порядок событий не используется для выбора значения. Алгоритм не выбирает победителя, не применяет голосование большинством, не выводит переходы или причины, не восстанавливает историю и не повышает гипотезы до фактов.

Введён лимит количества гипотез: по умолчанию 256, максимум 10 000. При превышении генерация завершается явной ошибкой; ветви не отбрасываются молча. Время — offset-aware ISO-8601 с точностью до секунды и полуоткрытыми интервалами.

PHP lint и тесты не запускались; GitHub Actions не использовались.


## Temporal hypothesis comparison

The new pure component `TemporalHypothesisComparisonEngine.php` compares only caller-selected hypothesis pairs. It revalidates every hypothesis against the supplied reviewed assertions and event evidence catalogue, including source assertion IDs, entity/property references, value fingerprints, exact valid-time coverage, event ownership, and evidence references.

Two hypotheses are comparable only when scope ID, entity, property, and exact half-open valid-time interval match. Other pairs are explicitly `NOT_COMPARABLE`. Comparison records preserve shared and side-specific evidence references, incompatible assertion pairs, explicit evidence classifications, and caller-policy evidence-class gaps. Classification is never inferred from evidence text. `TemporalEventEnvelopeFactory` now preserves explicit evidence classification metadata in its deterministic event identity.

The engine does not determine truth, rank hypotheses, select a winner, vote, reconstruct state, or promote facts. Missing evidence is not evidence of absence. At the time of the initial pure-engine commit, comparison history was not persisted. A separate append-only SQLite history repository has since been added; it is not automatically invoked or wired into the general Memory Core. Local PHP lint/tests remain NOT_RUN; GitHub Actions are not used.


## Temporal comparison history

An explicit SQLite migration and append-only repository now persist comparison records, exact source hypothesis snapshots, and separate human evaluation events. Source hypothesis snapshots are bound to each comparison by SHA-256 fingerprints included by the comparison engine and verified by the repository. Content hashes are rechecked on reads.

Identical retries are idempotent; changed content under an existing ID is rejected. SQL triggers prohibit UPDATE/DELETE. Human `SUPPORTS` and `CHALLENGES` decisions must name the hypothesis they address. The migration is not auto-applied. The repository is a separate integration component, not yet wired into the general Memory Core or reviewer authorization/UI. PHP lint and tests remain NOT_RUN; GitHub Actions are not used.


## Temporal hypothesis comparison workflow

Added TemporalHypothesisComparisonWorkflow.php and its fixture temporal_hypothesis_comparison_workflow.php. The workflow explicitly orchestrates one caller-selected hypothesis pair: it invokes the pure comparison engine, maps the engine's canonical LEFT/RIGHT hypothesis IDs back to the exact source arrays, and persists the comparison with both snapshots through the append-only SQLite repository.

The caller supplies the pair, evidence-class policy and recorded_at; no timestamp is generated. One pair per call avoids ambiguous partial success for a batch. Identical retries are idempotent. A changed exact source snapshot changes comparison identity and is stored as a new immutable record.

No human evaluation is appended automatically. Reviewer decisions remain explicit separate calls. The workflow does not choose winners, rank, vote, reconstruct state or promote facts. The migration remains explicit; this workflow does not connect the repository to the general Memory Core. PHP lint and tests have not been run; GitHub Actions are not used.


## Temporal hypothesis review workflow

Added `TemporalHypothesisReviewWorkflow.php` and `temporal_hypothesis_review_workflow.php`. This explicit boundary accepts one human decision against an existing comparison, verifies comparison/snapshot integrity through the repository, and ensures any subject hypothesis belongs to the exact stored pair before appending the evaluation event.

`SUPPORTS` and `CHALLENGES` require a subject and at least one evidence reference. `NEEDS_MORE_EVIDENCE`, `DEFERRED` and `WITHDRAWN` may remain unscoped. Reviewer IDs and evidence references are opaque: this component does not authenticate reviewers, authorize roles, dereference sources, validate signatures or establish evidence truth. Those checks must occur in an outer security/evidence layer.

Review events remain append-only and idempotent on identical retry. The workflow never converts a human decision into algorithmic truth, promotes a hypothesis, selects a winner or generates timestamps. `readHistory()` exposes insertion order only, not causality. PHP lint/tests have not been run; GitHub Actions are not used.


## 28. Полный перенос снимка и исполняемый pipeline (2026-12-20)

По прямому разрешению владельца локальная рабочая копия `creator-m1r/mir_web` (Git HEAD `02bdf01c173a6cbc46290b2a65f820f4ef3d38b3`) перенесена побайтно в `AGI_php/knowledge/source_snapshot/source/` без изменения кода Риты. Включены `kb` (2279 SQL), `lex` (с исходным README и CC BY-SA), `brain` (509 PHP как reference-only), `contracts`, `docs`, `ai-engineer`, `machine`, `kb-code`, `learn`, `bench`, `exam`, `js`, `mcp`, `mirror`, `snapshot`, `tests`, `tools` (без `telegram`), `voice`, `README.md`. Исключены `Rita/memory`, `Rita/var`, `tools/telegram`, `tests/tmp-blind`, метаданные ОС.

Создан `AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json`: 5831 файл, 281 каталог, 114 652 985 байт; для каждого файла `source_path`, `target_path`, `size`, `sha256`, `git_blob_sha1`, `extension`, `category`, `rights_classification`. Старые 33 curated-снимка и `MANIFEST.json` сохранены; 9 старых файлов `source/world/` байт-идентичны `source/kb/world/`.

Добавлены пассивные компоненты и CLI:

- `SourceSnapshotScanner` / `SourceSnapshotCatalog`: инвентаризация, проверка манифеста, привязка target-файла к source-происхождению.
- `SqlKnowledgeScanner`: проверка Git blob SHA, лексическое разбиение SQL, классификация, пассивные schema/row/operation candidate envelopes; SQL не исполняется.
- `SqlCandidateMemoryImporter`: импорт только карантинных кандидатов в SQL Memory Core (`unified_memory`, `candidate`, `NOT_EXECUTABLE`, `review_required=true`) с детерминированными ID, источником, evidence, идемпотентностью и отказом при коллизии.
- `source-snapshot-inventory.php`, `sql-knowledge-scan.php`, `sql-knowledge-import.php`.

Нормативная бумажная и PHP-спецификация: `docs/brain/Hippocampus/RITA_KB_FULL_TRANSFER_MANUAL_ALGORITHM.md`.  
Отчёт локальной проверки: `docs/brain/Hippocampus/EXP-110_RITA_KB_FULL_TRANSFER_PIPELINE.md`.

Фактические локальные результаты (PHP 8.5.10, GitHub Actions не использовались): манифест `MANIFEST_VERIFIED` (5831/5831, 0 ошибок); полный пассивный SQL-скан 2360 файлов, 19921 оператор, 1132 схемы, 9135 row-операторов / 911237 строк, 118 операций, 3002 явно перечисленных issue, 0 ошибок файлов, `sql_executed=false`; все 39 capability/unified тестов `AGI_php/capability and unified tests` локально PASS, включая новый `source_snapshot_pipeline.php`. Массовый импорт всех 911237 строк в постоянную БД не выполнялся; импорт выполняется явно по файлу с лимитом кандидатов. Полный PHP-мозг Риты не подключён к runtime IThink и остаётся неизменяемым источником для поэтапного портирования.
