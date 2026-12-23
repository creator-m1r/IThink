# Единый мозг IThink — интеграция возможностей и единый цикл исполнения

**Статус:** нормативная архитектурная спецификация новой параллельной версии.  
**Дата:** 2026-12-20.  
**Связь:** [Конституция единого разума](../../architecture/00_UNIFIED_MIND_ARCHITECTURE_CONSTITUTION.md), [AL-AR04-073](../../architecture/00AR-04_AL-AR04-073_UNIFIED_COGNITIVE_RUNTIME_FUNCTIONAL_SKILL_INVOCATION_SHARED_STATE_LONG_TERM_MEMORY.md), `AGENTS.md` (`ITHINK_NO_SIMPLIFICATION = TRUE`).  
**Реализация:** `AGI_php/src/Brain/`, `AGI_php/src/Brain/`, `AGI_php/bin/unified-cycle.php`, тест `AGI_php/tests/unified_mind_runtime.php`.  
**Правило:** GitHub Actions не запускать без прямого разрешения владельца; проверка локальная.

## 1. Принцип новой версии

Новая версия строится как **одна когнитивная система без разделения на модули по происхождению**. Перенесённые возможности не называются и не оформляются как отдельный проект или отдельный «модуль»:

- нет отдельной когнитивной идентичности у возможностей;
- нет отдельных целей, рабочего состояния или долговременной памяти;
- нет отдельного runtime или второй базы памяти;
- код внутри IThink описывает **возможность** (capability/procedure), а не источник её происхождения;
- происхождение знания сохраняется **в данных**: в манифесте исходного снимка, источнике, evidence и записях SQL-памяти, но не в именах классов, namespace, CLI-командах и сообщениях runtime.

Все возможности вызываются единым runtime через один реестр внутренних процедур. Каждая процедура получает неизменяемый снимок входа, привязанный к одной Cognitive Identity, номеру цикла, цели и версии Working State, и возвращает результат-кандидат и (при необходимости) предложения записей памяти. Процедура не пишет в долговременную память напрямую.

## 2. Структура кода по отделам мозга

```text
AGI_php/src/Brain/
├── Brainstem/                     — ядро: идентичность, цикл, рабочее состояние, контракты
│   ├── UnifiedMindRuntime.php
│   ├── UnifiedWorkingState.php
│   ├── InternalProcedure.php
│   ├── InternalInvocation.php
│   ├── InternalResult.php
│   └── UnifiedCanonical.php
├── Thalamus/                      — реестр и маршрутизация процедур
│   ├── ProcedureRegistry.php
│   ├── CallbackProcedure.php
│   └── InternalProcedureCatalog.php
├── FrontalLobe/                   — исполнительное планирование и бюджет глубины
│   ├── KnowledgeGapQuestionPlanner.php
│   └── AdaptiveDepthBudget.php
├── ParietalLobe/                  — отношения, графы, зависимости схем
│   ├── KnowledgeGraphRingTraversal.php
│   └── SqlSchemaDependencyRegistry.php
├── TemporalLobe/                  — семантика, язык/SQL-грамматика, время
│   ├── EntityEssenceClassifier.php
│   ├── SqlStatementLexer.php, SqlCreateTableParser.php, SqlInsertStatementParser.php, SqlUpdateStatementParser.php
│   └── TemporalEventEnvelopeFactory.php, TemporalOrderingResolver.php, TemporalGapConflictAnalyzer.php,
│       TemporalStateHypothesisEngine.php, TemporalHypothesisComparisonEngine.php,
│       TemporalHypothesisComparisonWorkflow.php, TemporalHypothesisComparisonSqliteRepository.php,
│       TemporalHypothesisReviewWorkflow.php
├── OccipitalLobe/                 — зарезервированная область восприятия (процедур пока нет)
├── Hippocampus/                   — единая память, архив источников, обучение, полки памяти
│   ├── UnifiedMemoryGateway.php
│   ├── CandidateAdmissionPolicy.php, CandidatePackageImporter.php
│   ├── SourceSnapshotScanner.php, SourceSnapshotCatalog.php, GitBlobShaVerifier.php
│   ├── LearningCorpusPartitioner.php
│   ├── SqlCandidateMemoryImporter.php
│   └── MemoryShelfClassifier.php
├── Cerebellum/                    — пассивный SQL-скан и фабрики кандидатов
│   ├── SqlKnowledgeScanner.php
│   ├── SqlRowCandidateFactory.php
│   └── SqlOperationCandidateFactory.php
└── LimbicSystem/                  — ценностные правила и значимость
    └── ValueRuleEvaluator.php
```

Карта отделов и спецификаций: [docs/brain/README.md](../README.md). Кодовая карта: [AGI_php/src/Brain/README.md](../../../AGI_php/src/Brain/README.md).

В исполняемом коде IThink (`AGI_php/src`, `AGI_php/bin`, `AGI_php/tests`, `database`, `cpp`, `tools`) отсутствуют упоминания исходных проектных имён и сокращений; перенесённый архив `AGI_php/knowledge/source_snapshot/source/` не изменялся и хранит исходные байты и происхождение.

### 2.1. Трассируемость переименования

| Прежнее имя | Новое имя |
|---|---|
| `IThink\AgiPhp\Integration\MirWeb` | `IThink\AgiPhp\Brain\<Department>` |
| `MirWebCandidateAdmissionPolicy` | `CandidateAdmissionPolicy` |
| `MirWebCandidateImporter` | `CandidatePackageImporter` |
| `RitaKbSnapshotScanner` | `SourceSnapshotScanner` |
| `RitaKbTransferCatalog` | `SourceSnapshotCatalog` |
| `RitaSqlKnowledgeScanner` | `SqlKnowledgeScanner` |
| `RitaSqlCandidateMemoryImporter` | `SqlCandidateMemoryImporter` |
| `AGI_php/knowledge/mir_web/` | `AGI_php/knowledge/source_snapshot/` |
| `rita-kb-inventory.php` | `source-snapshot-inventory.php` |
| `rita-kb-scan.php` | `sql-knowledge-scan.php` |
| `rita-kb-import.php` | `sql-knowledge-import.php` |
| `mir-web-sql-*-candidate/1` | `unified-sql-*-candidate/1` |
| `mir-web-sql-schema-reference/1` | `unified-sql-schema-reference/1` |
| `mir_web_rita_kb`, `mir_web_rita` | `unified_memory` |
| `sql_row_candidate` | `sql_row_candidate` |
| `rita_sql_candidate_provenance` | `sql_candidate_provenance` |

Алгоритмы, условия, ошибки, ограничения и тесты при переименовании сохранены; изменения проверены локальным выполнением всех тестов.

## 3. Единая память

Логическая долговременная память одна: namespace `unified_memory` в SQLite Memory Core (`memory_records`, `memory_record_versions`, `memory_sources`, `memory_evidence`, `memory_episodes`).

Правила:

1. Все записи-кандидаты создаются только со статусом `candidate`; runtime не создаёт `active`, `verified`, `confirmed`, `authorized` или исполняемые записи.
2. Working State сохраняется как одна версионируемая запись `record_type=unified_working_state`, `status=checkpoint`; каждая версия добавляется через `reviseRecord`, предыдущие версии не перезаписываются.
3. Эпизод цикла сохраняется в `memory_episodes` как компактная сводка (ссылки и хеши, а не копия всей памяти).
4. Предложение памяти (`memoryProposal`) проходит проверку `UnifiedMemoryGateway`:
   - обязательны `record_type`, `logical_key`, `title`, `content`;
   - `status` равен `candidate`, `review_required=true`;
   - `content.execution_status`, если задан, равен `NOT_EXECUTABLE`;
   - запрещены `ACTIVE`, `VERIFIED`, `CONFIRMED`, `EXECUTABLE`, `AUTHORIZED` в `content.admission_status`;
   - при наличии `source` источник регистрируется в `memory_sources`, запись связывается через `memory_record_sources`;
   - при наличии `evidence` обязателен источник; evidence добавляется с `assessment_status=unassessed`;
   - `record_id` детерминирован: явный из предложения либо `unified-<40 hex SHA-256({record_type,logical_key})>`;
   - если `record_id` уже существует с тем же каноническим content — `UNCHANGED`;
   - если content отличается — `CONFLICTED`, существующая запись не перезаписывается, конфликт фиксируется в Working State и trace;
   - если памяти нет — `NOT_PERSISTED_NO_MEMORY`, предложения остаются в отчёте цикла, ограничение фиксируется явно.

## 4. Контракт внутренней процедуры

```php
interface InternalProcedure {
    public function id(): string;
    public function version(): string;
    public function descriptor(): array;
    public function execute(InternalInvocation $invocation): InternalResult;
}
```

`InternalInvocation` (неизменяемый): `runtimeId`, `cycle`, `procedureId`, `procedureVersion`, `goalId`, `stateVersion`, `input`, `context`.

`InternalResult`:
- `status`: `COMPLETED | PARTIAL | ABSTAINED | REJECTED`; исключение handler-а превращается runtime в явный `FAILED` в trace и отчёте;
- `summary` — непустая строка;
- `output` — JSON-совместимый кандидат-результат;
- `memoryProposals` — список предложений памяти (кандидаты);
- `evidenceRefs`, `limitations`, `warnings`;
- `verificationStatus`: например `NOT_VERIFIED`, `SELF_CHECKED_ONLY`; результат процедуры не является доказанной истиной.

Реестр `ProcedureRegistry` хранит одну версию на `id`; при запросе с несовпадающей версией возвращается `VERSION_MISMATCH`, при отсутствии — `NOT_REGISTERED`.

## 5. Встроенные внутренние процедуры

| ID | Версия | Возможность | Вход | Выход | Ограничения |
|---|---|---|---|---|---|
| `core.interpret` | 1.0.0 | структурированное толкование лемм | `lemmas`, `term_definitions` | записи интерпретации | не проверяет семантические утверждения, не создаёт собственный вывод |
| `analysis.operations_research` | 1.0.0 | количественная оптимизация гражданских систем | структурированная модель | результат-кандидат | оптимум условен; не решение и не разрешение |
| `knowledge.essence_classify` | 1.0.0 | существенные/типичные/случайные признаки | `definition`, `observations` | `MATCH/REJECT/INDETERMINATE` | неизвестное остаётся неизвестным; сущности не сливаются |
| `knowledge.graph_rings` | 1.0.0 | ограниченный обход графа по кольцам | `edges`, `relation_order`, операция | кольца/направленный список/путь/аналогия | только чтение снимка; аналогия не доказательство тождества |
| `learning.corpus_partition` | 1.0.0 | детерминированное разделение learn/check | `sources`, `holdout_every`, `chunk_chars` | learn/check + manifest hash | без holdout подтверждение запрещено; every-Nth — базовая стратегия |
| `knowledge.candidate_package_validate` | 1.0.0 | проверка пакета кандидатов | `package` | проверенный кандидат + предложение памяти | проверка пакета не есть принятие знания |
| `knowledge.sql_snapshot_scan` | 1.0.0 | пассивный скан SQL-снимка | `sql`, `source` | сводка операторов/схем/строк/issue | SQL не исполняется; неподдерживаемое учитывается явно |
| `knowledge.sql_snapshot_stage` | 1.0.0 | подготовка кандидатов SQL-снимка | `sql`, `source` | сводка + предложения памяти | только карантинные кандидаты; лимит без частичного результата |
| `temporal.event_envelope` | 1.0.0 | временной конверт события-кандидата | `operation_candidate`, `temporal`, `evidence` | событие-кандидат | 4 оси независимы; порядок не выводится; replay запрещён |
| `temporal.order_resolve` | 1.0.0 | частичный порядок по reviewed claims | `events`, `claims` | `ORDER_TOTAL/PARTIAL/CYCLE` | timestamp/ordinal/массив не создают рёбер |
| `temporal.gap_conflict_analyze` | 1.0.0 | конфликты и пробелы покрытия | `events`, `assertions`, окна, покрытие | конфликты и пробелы | пробел не доказывает отсутствие события; победитель не выбирается |
| `temporal.state_hypotheses` | 1.0.0 | альтернативные гипотезы состояния | `events`, `ordering_resolution`, `assertions`, `scopes` | гипотезы | частичное пересечение не экстраполируется; победитель не выбирается |
| `temporal.compare_hypotheses` | 1.0.0 | явное попарное сравнение | `hypothesis_set`, `assertions`, `events`, `pairs` | сравнения без ранжирования | нет голосования, рейтинга и повышения до факта |
| `planning.knowledge_gap_questions` | 1.0.0 | приоритизация пробелов знания в вопросы-кандидаты | `concepts`, `unclear`, `limit`, `templates` | ранжированные вопросы-кандидаты | вопрос не ответ; внешний поиск и вывод истины не выполняются |
| `executive.depth_budget` | 1.0.0 | разрешение бюджета глубины по явным данным | `level`, `budgets`, `levels`, `default_level` | бюджеты с маркером unlimited для 0 | отсутствие бюджета — ошибка; полномочия не выдаются |
| `memory.shelf_classify` | 1.0.0 | детерминированный триаж памяти по полкам | `records`, `config` | `useful/review/junk/conflict` кандидаты | нет удаления, перезаписи и продвижения памяти |
| `values.evaluate_rules` | 1.0.0 | вычисление ценностных правил по явным фактам | `facts`, `rules`, `value_order` | served/against + trace правил | не решение, не разрешение; ценности — данные вызывающей стороны |

## 6. Алгоритм единого цикла (бумага + PHP)

### 6.1. Вход
Запрос цикла: `goal` (строка или объект GoalRecord), `mission`, `subgoals`, `input`, `items` (элементы внимания), `procedures` (список `{procedure_id, version?, input}`), `scoringVariant`.

### 6.2. Ручная пошаговая процедура
1. **Идентичность.** Взять одну `SystemIdentity`; при наличии сохранённой записи `unified_working_state` с тем же `system_id` восстановить Working State и отметить её `state_sha256` как предыдущую контрольную точку. При другом `system_id` восстановление не применять.
2. **Цель.** Построить `GoalRecord` (пустой вопрос запрещён → ошибка). Построить `GoalStack`: Mission → Goal → при необходимости Subgoal с условием успеха. Зафиксировать `goal_id = "goal-<cycle>-<12 hex SHA-256(question)>"`.
3. **Новый цикл.** `cycle = previous_cycle + 1`; монотонность обязательна. Сбросить только per-cycle поля Working State, сохранив долговременную память. Увеличить `state_version`.
4. **Внимание.** Для каждого `items` создать `WsItem` (оценки 0..2). `Workspace::propose` → `Workspace::select(cap=5)`. Записать `active_ids`, `deferred_ids`, таблицу конкуренции и отчёт нагрузки. Добавить trace `WORKSPACE_SELECTED`.
5. **Маршрутизация и исполнение.** Для каждого вызова `procedures` по порядку:
   - найти процедуру в `ProcedureRegistry` с учётом версии;
   - `NOT_REGISTERED` или `VERSION_MISMATCH`: не выдумывать замену; записать результат со статусом ошибки, открытый вопрос и ограничение; trace `PROCEDURE_NOT_AVAILABLE`; перейти к следующему;
   - создать `InternalInvocation` с текущей версией Working State;
   - выполнить; исключение → статус `FAILED`, открытый вопрос, ограничение, trace `PROCEDURE_FAILED`; продолжить;
   - успешный/частичный результат → вычислить `output_sha256`, дописать результат в Working State, перенести ограничения, для не-`COMPLETED` добавить открытый вопрос, trace `PROCEDURE_EXECUTED`;
   - передать `memoryProposals` в `UnifiedMemoryGateway::commitProposals`; для каждого импортированного/неизменного добавить ссылку в `memory_refs`; для конфликта — конфликт и ограничение без перезаписи; trace `MEMORY_PROPOSALS_PROCESSED`.
6. **Метакогнитивная оценка.** Вызвать `ConfidenceAssessor` с явными фактами: цель, критерий, пробелы процедур, отсутствие независимой калибровки; записать качественную уверенность, статус калибровки и рекомендацию управления в metadata; добавить ограничение, что уверенность не является истиной и разрешением; trace `CONFIDENCE_ASSESSED`.
7. **Контрольная точка.** Снять снимок Working State (`state_sha256` = SHA-256 канонического payload без самого хеша). Через gateway сохранить версию записи `unified_working_state` (`CREATED`, `REVISED` или `UNCHANGED`). Старый хеш становится `previous_state_sha256` следующего снимка.
8. **Эпизод.** Создать компактный эпизод цикла (идентификатор, цель, внимание, сводки процедур, итоги памяти, `state_sha256`, число открытых вопросов/конфликтов, ограничения) и записать в `memory_episodes`.
9. **Итог.** Вернуть отчёт `unified-cognitive-cycle/1`: identity, цикл, цель, внимание, результаты процедур, коммиты памяти, уверенность, снимок Working State, checkpoint, episode, trace, открытые вопросы, конфликты, ограничения и решение `NO_EXTERNAL_ACTION`. Флаги `automatic_fact_promotion=false`, `external_action_authorized=false` обязательны.

### 6.3. Ошибки и остановки
- пустая цель/некорректный `procedure_id`/не-список `procedures` → `InvalidArgumentException` до исполнения процедур;
- некорректный checkpoint (чужой `format`/`system_id`) → явная ошибка восстановления;
- ошибка процедуры не повреждает Working State и не маскируется пустым результатом;
- отсутствие памяти не маскируется: `NOT_PERSISTED_NO_MEMORY`, ограничение фиксируется;
- конфликт памяти не перезаписывает существующую запись;
- внешнее действие и автоматическое повышение знания запрещены.

### 6.4. PHP-запуск
```php
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;

$pdo = MemoryDatabase::connectFromConfig();
$db = MemoryDatabase::fromPdo($pdo);
$db->installSchema();
$runtime = new UnifiedMindRuntime([
    'system_id' => 'main-unified-mind',
    'memoryRepository' => new MemoryRepository($pdo),
]);
$report = $runtime->runCycle([
    'goal' => ['question' => 'Analyze structured input', 'successCriterion' => 'candidate result recorded'],
    'items' => [['id' => 'i1', 'kind' => 'lemma', 'summary' => 'input', 'relevance' => 2, 'urgency' => 1, 'ignoreCost' => 0]],
    'procedures' => [
        ['procedure_id' => 'knowledge.essence_classify', 'input' => [/* definition, observations */]],
    ],
]);
```

CLI-демонстрация:
```bash
php AGI_php/bin/unified-cycle.php
php AGI_php/bin/unified-cycle.php --json
```

## 7. Приёмка

Локальный тест `php AGI_php/tests/unified_mind_runtime.php` проверяет:
1. реестр содержит все 91 встроенных возможностей;
2. один цикл с 9 вызовами, включая интерпретацию, классификацию, граф, разбиение корпуса, временной порядок, SQL-кандидаты, пакет кандидатов, намеренное падение и отсутствующую возможность;
3. единая identity, одно Working State, один namespace памяти, все записи только `candidate`/`checkpoint`;
4. явные `FAILED`, `NOT_REGISTERED`, открытые вопросы, ограничения и trace;
5. идемпотентность повторных кандидатов, конфликт без перезаписи;
6. версионирование checkpoint, связь `previous_state_sha256`, восстановление после перезапуска;
7. отсутствие автоматического повышения знаний и внешнего действия.

Расширенный тест `php AGI_php/tests/extended_brain_capabilities.php` проверяет четыре новые возможности (`planning.knowledge_gap_questions`, `executive.depth_budget`, `memory.shelf_classify`, `values.evaluate_rules`), их детерминизм, ошибки входа, отсутствие мутации входа и исполнение через единый runtime.

Полный отчёт локальной проверки: [EXP-111](EXP-111_UNIFIED_MIND_CAPABILITY_RUNTIME_VALIDATION.md).
