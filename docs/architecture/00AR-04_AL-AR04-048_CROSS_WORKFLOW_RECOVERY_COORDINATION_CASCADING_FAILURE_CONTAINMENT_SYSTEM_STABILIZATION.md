# AL-AR04-048. Координация восстановления взаимозависимых workflow, локализация каскадных отказов и стабилизация системы

> **Нормативная интерпретация единого разума IThink:** данный AL-AR04-документ описывает внутренний механизм одной когнитивной системы либо интерфейс взаимодействия с внешними системами. Внутренние функции, навыки, исполнители, workers, процессы и узлы не являются самостоятельными разумами: они подчинены одной Cognitive Identity, общей иерархии целей, версионируемому Working State и единой логической Long-Term Memory. Внешние люди, модели, организации, роботы и сервисы остаются внешними участниками. Параллельное/распределённое исполнение не означает множественности внутренней когнитивной идентичности. Приоритет имеют Конституция единого разума и AL-AR04-073.


- **ID:** AL-AR04-048
- **Название:** Cross-Workflow Recovery Coordination, Cascading Failure Containment & System Stabilization
- **Версия:** 1.0; **дата:** 2026-12-07
- **Статус:** L1 — инженерная спецификация. Реализация, эксплуатационная эффективность и независимая валидация не заявляются.
- **Предыдущий этап:** AL-AR04-047 — Resource-Aware Cognitive Workflow Adaptation, Load Shedding & Resilient Task Continuity.
- **Нормативные правила:** `ITHINK_NO_SIMPLIFICATION = TRUE`; `AGENTS.md`; `docs/architecture/02_ALGORITHM_SPECIFICATION.md`.
- **Связанные алгоритмы:** AL-021, AL-024, AL-026, AL-027, AL-028, AL-029, AL-030, AL-032, AL-038, AL-044, AL-045, AL-046, AL-047; группы 00AA–00AE.

## Архитектурное резюме

AL-048 определяет межпроцессный контур восстановления после общей деградации, когда несколько workflow связаны общими данными, инструментами, агентами, вычислительными ресурсами, очередями, транзакциями или внешними side effects. Его задача — не просто перезапустить остановившиеся задачи, а восстановить согласованное состояние системы, не допуская распространения отказа, split-brain, recovery storm, смешивания несовместимых checkpoints и повторного выполнения неидемпотентных действий.

AL-046 остаётся владельцем распределения ресурсов. AL-047 адаптирует отдельный workflow к ресурсным ограничениям. AL-048 строит incident scope и межпроцессный граф распространения отказа, ограничивает blast radius, согласует recovery epochs и checkpoints, формирует precedence constraints, организует порядок восстановления, контролирует admission/backpressure, проверяет межпроцессную согласованность и ступенчато возвращает систему к штатной нагрузке.

**Основной принцип:** сначала остановить распространение и установить достоверное состояние; затем восстановить согласованность; только после этого расширять исполнение. Если причинность, ownership, side-effect status или безопасность неизвестны, система сохраняет UNKNOWN/IN_DOUBT и выбирает safe hold, а не оптимистичный restart.

## 1. Назначение и область применения

Алгоритм применяется при каскадных сбоях, общих отказах инфраструктуры, повреждении общей памяти или хранилища, сетевых partition, потере shared tool/API, конфликте версий данных, массовой недоступности исполнителей, истощении общей очереди, ошибочной конфигурации и восстановлении после частичной транзакции.

Объект управления — набор связанных workflow и их shared dependencies. Единицей восстановления может быть отдельный workflow, consistency set, recovery batch, изолированный компонент или весь incident scope. Масштаб выбирается по доказанному dependency graph и утверждённым safety policies.

Не является заменой аппаратных emergency-stop процедур, consensus protocol, транзакционного менеджера, scheduler, владельца памяти, security control plane или оператора. Для физических систем безопасное состояние задаётся профильными контроллерами и нормативами оборудования; AL-048 не изобретает универсальные команды останова.

## 2. Цели и нецели

**Цели:** обнаруживать общую деградацию; строить проверяемый граф зависимостей и распространения отказов; локализовать blast radius минимально необходимыми обратимыми действиями; исключать stale writers и split-brain; согласовывать checkpoints, транзакционные границы и recovery epochs; выбирать допустимые режимы и безопасный порядок; предотвращать recovery storm; использовать allocations AL-046 и локальную адаптацию AL-047 без дублирования ownership; проверять локальную и глобальную согласованность; возвращать нагрузку ступенчато.

**Нецели:** гарантировать отсутствие любых отказов; менять исходные цели и бизнес-приоритеты; считать корреляцию доказательством причинности; выполнять rollback всех workflow как универсальную стратегию; запускать неограниченный параллельный recovery; создавать второй scheduler, allocation ledger или consensus protocol; обходить approval, fencing, safety, privacy или delegated scope; утверждать, что архитектура уже реализована.

## 3. Ownership boundaries

| Компонент | Ответственность | Что AL-048 не присваивает |
|---|---|---|
| AL-021 | Runtime signals и наблюдение | Не заменяет мониторинг |
| AL-024 | Checkpoint и рабочая память | Не переписывает память напрямую |
| AL-026 | Цели, контракты и полномочия | Не меняет GoalContract |
| AL-027 | Workflow DAG и task dependencies | Не становится владельцем исходной декомпозиции |
| AL-028 | Dispatch, исполнение и receipts | Не подменяет исполнительный runtime |
| AL-029 | Distributed consistency, lease/fencing | Не реализует второй consensus |
| AL-030 | Provenance, lineage и audit | Не создаёт альтернативный source of truth |
| AL-032/038 | Risk и applicability gates | Не ослабляет hard constraints |
| AL-046 | Allocation, reservation и release ресурсов | Не выдаёт grants самостоятельно |
| AL-047 | Адаптация локального workflow | Не дублирует local load shedding |
| AL-048 | Incident coordination, containment, recovery ordering, global consistency и stabilization | Не владеет целями, ресурсами, памятью или исполнением |

При конфликте ownership операция блокируется до reconciliation с authoritative owner. Координатор инцидента может собирать evidence и предлагать план, но не присваивает полномочия компонентов.

## 4. Входы и выходы

**Входы:** IncidentTrigger; runtime telemetry; WorkflowRegistry; dependency graph; GoalContract; TaskPortfolio; CapacitySnapshot; AllocationLedger; checkpoint metadata; transaction/side-effect ledger; lease/fencing state; ACL; policy versions; quality gates; recovery debt; operator approvals.

**Выходы:** IncidentEnvelope; IncidentScope; RecoveryDependencyGraph; FailurePropagationGraph; BlastRadiusAssessment; ContainmentPlan; IsolationRecord; RecoveryConsistencySet; RecoveryModeMatrix; RecoveryPrecedenceDAG; RecoveryOrderPlan; RecoveryResourceRequest; RecoveryAdmissionState; ApprovalBundle; RecoveryExecutionLedger; LocalRecoveryEvidence; CrossWorkflowConsistencyReport; StagedReentryPlan; IncidentClosureReport.

Каждый артефакт содержит ID, schema version, owner, timestamp, provenance, confidence/uncertainty, correlation ID, incident ID и ссылку на предшествующую запись. Изменяемые планы версионируются; исполнитель получает конкретную версию и срок действия.

## 5. Модель состояний

Состояния инцидента: DETECTED → TRIAGED → SCOPED → CONTAINING → CONTAINED → RECONCILING → PLANNED → RECOVERING → VERIFYING → STABILIZING → CLOSING → CLOSED.

Дополнительные состояния: WAITING_APPROVAL, PARTIAL, IN_DOUBT, BLOCKED, REOPENED, FAILED. Состояния отдельных workflow независимы от статуса инцидента: ACTIVE, DEGRADED, ISOLATED, PAUSED, RESTORING, VERIFYING, READY, ACTIVE_LIMITED, ACTIVE_NORMAL, IN_DOUBT, BLOCKED.

Переход выполняется только по guard conditions и фактическому receipt. Команда, отправленная в очередь, не подтверждает её исполнение. Закрытие инцидента не требует искусственно сделать все workflow ACTIVE: допускается документированный PARTIAL/CLOSED_WITH_RESIDUAL только если это разрешено политикой и остаточные риски приняты уполномоченным владельцем.

## 6. Модель графов

Используются три различающихся представления:

1. **RecoveryDependencyGraph** — какие сущности зависят друг от друга для корректной работы: workflow, данные, инструменты, очереди, исполнители, leases, внешние системы.
2. **FailurePropagationGraph** — по каким причинным путям отказ одного узла способен породить вторичные сбои. Рёбра имеют тип CONFIRMED, INFERRED или HYPOTHESIS.
3. **RecoveryPrecedenceDAG** — какие действия восстановления должны быть выполнены раньше других из-за consistency, authorization, safety, schema или resource constraints.

Нельзя автоматически переносить ребро из одного графа в другой. Зависимость не обязательно означает распространение отказа; порядок восстановления может отличаться от обычного направления dataflow. Все графы версионируются, а изменение критического ребра во время инцидента инициирует пересмотр плана.

## 7. Blast radius и containment

Blast radius оценивается по affected goals, критичности данных, внешним эффектам, safety impact, транзитивным зависимостям, обратимости и времени до необратимого ущерба. Числовой score не заменяет hard gates и не может скрыть критический объект в среднем значении.

Containment выбирает минимальную достаточную границу: ограничение очереди, остановка dispatch, read-only режим, изоляция узла, fencing lease, блокировка конкретного потока сообщений или safe-stop по утверждённой процедуре. Каждая операция имеет scope, TTL, owner, approval, ожидаемый эффект, побочные эффекты, rollback/compensation plan и receipt.

Если изоляция не подтверждена fencing/receipt, компонент считается потенциально активным. Нельзя полагаться на UI status или локальный флаг coordinator.

## 8. Checkpoints, epochs и внешние эффекты

Восстановление нескольких workflow учитывает общие данные и причинный порядок событий. Checkpoint inventory проверяет checksum/integrity, lineage, schema version, event offsets, transaction boundary, model/tool version, lease epoch и side-effect status.

**RecoveryConsistencySet** объединяет workflow, которым нужен совместимый набор состояний. Он может включать общий snapshot, согласованные offsets и совместимые schema epochs. Независимый restore допустим только при доказанной независимости либо наличии reconciliation procedure.

Если внешний эффект мог произойти, но подтверждения нет, состояние — IN_DOUBT. Replay запрещён до проверки idempotency key, executor ledger, внешнего состояния или утверждённой компенсации. Rollback и compensation — разные операции: компенсация сама имеет side effects, authorization и собственный receipt.

## 9. Выбор режима и порядка восстановления

Для каждого workflow рассматриваются RESUME, RESTART, REPLAY, ROLLBACK, COMPENSATE, FORWARD_RECOVERY, MIGRATE и SAFE_HOLD. Допустимость определяется контрактом компонента, транзакционными границами, сохранностью данных и safety policies.

Hard precedence constraints строятся до оптимизации. Цикл в hard DAG означает BLOCKED/ESCALATE, а не разрешение удалить неудобное ребро. При наличии нескольких допустимых порядков сравниваются риск каскада, consistency exposure, recovery time, ресурсная стоимость, deadline impact, fairness и uncertainty. Без утверждённой policy нельзя придумывать универсальные веса и сводить всё к одному score.

Восстановление идёт bounded batches. Общие критические зависимости восстанавливаются и проверяются до массового запуска downstream workflow. Параллелизм определяется capacity grant AL-046 и admission controller, а не количеством доступных агентов.

## 10. Recovery storm, backpressure и ресурсы

Recovery storm возникает, когда массовые retries, cold starts, replay, cache rebuild, checkpoint loading и verification одновременно перегружают общие зависимости. Контур предотвращения включает incident-scoped admission, per-dependency concurrency caps, bounded retry budgets, exponential backoff with jitter, circuit breakers, queue bounds, deduplication и fairness.

AL-048 формирует scoped RecoveryResourceRequest; AL-046 принимает решение о grants/reservations/releases. Не подтверждённый grant не считается доступным ресурсом. AL-047 может адаптировать конкретный workflow после получения новых allocations, но не заменяет общий recovery coordinator.

При конкурирующих инцидентах применяются централизованная allocation policy и safety priorities. Нельзя запускать второй независимый allocation ledger для аварийного обхода.

## 11. Авторизация и контроль исполнения

Команды восстановления несут incident ID, plan version, action ID, idempotency key, owner, executor, scope, expiry, required capability и approval reference. До dispatch проверяются ACL, delegated scope, policy version и отсутствие revoke.

Результаты различаются: REQUESTED, ACCEPTED, SENT, APPLIED, VERIFIED, FAILED, IN_DOUBT. Только VERIFIED может закрывать требуемый verification gate. При частичном принятии batch выполняется reconciliation; coordinator не предполагает атомарность, если её не гарантирует исполнительный контракт.

## 12. Межпроцессная проверка и стабилизация

Локальная проверка workflow подтверждает его postconditions и output integrity. Глобальная проверка подтверждает shared data versions, event offsets, schema compatibility, causal ordering, ownership, cross-workflow invariants и отсутствие конфликтующих writers. Эти проверки независимы и обе обязательны, если workflow имеет shared dependencies.

Возврат нагрузки ступенчатый: минимальный bounded mode → ограниченная доля обычной нагрузки → расширение concurrency → normal mode. Каждая ступень требует stability window, достаточной telemetry, absence of new propagation events и сохранения error/latency/queue bounds. Ухудшение отменяет последнюю ступень и возвращает систему в предыдущий безопасный режим.

## 13. Recovery debt и post-incident learning

Незавершённые проверки, пропущенные replay, временные ограничения, residual risk, deferred workflows и неразрешённые data conflicts регистрируются в RecoveryDebtLedger. Запись содержит owner, origin, affected goals, reason, risk, due condition, dependencies, evidence и disposition. Инцидент не закрывается как fully recovered при незакрытом критическом долге.

Post-incident lessons отделены от operational policy changes. Извлечение гипотез может быть автоматизировано, но promotion в правила, thresholds, scheduler policy или модель поведения требует provenance, независимого review, тестов и полномочного approval. Один инцидент не является достаточным основанием для автоматического самопереписывания политики.

## 14. Процедура

24 последовательных шага. Каждый шаг содержит действие, вопрос, запись, критерий перехода, возможную ошибку и восстановление. Неопределённость не скрывается; неприменимость фиксируется с обоснованием.

### Шаг 1. Инцидент и общий correlation scope

- **Действие:** Зафиксировать события, указывающие на общую деградацию нескольких workflow, а не независимые сбои.
- **Вопрос:** Какие факты подтверждают общность инцидента?
- **Запись:** IncidentEnvelope с incident_id, trigger IDs, time bounds, source provenance, severity и affected domains.
- **Критерий перехода:** Есть уникальный инцидент и подтверждённые первичные сигналы; неизвестное помечено UNKNOWN.
- **Возможная ошибка:** Несвязанные события ошибочно объединены.
- **Восстановление:** Разделить incident hypotheses, сохранить связи и запросить evidence; не запускать глобальное восстановление.

### Шаг 2. Проверка достоверности сигналов

- **Действие:** Проверить identity источника, свежесть, clock skew, TTL, единицы и дубли.
- **Вопрос:** Какие наблюдения достаточно надёжны для изменения состояния?
- **Запись:** SignalLedger с source identity, timestamp, clock uncertainty, TTL, confidence и duplicate key.
- **Критерий перехода:** Критические сигналы имеют проверяемое происхождение либо явно остаются неопределёнными.
- **Возможная ошибка:** Устаревший сигнал увеличивает severity.
- **Восстановление:** Дедупликация, сверка часов, conservative bounds и независимая перепроверка.

### Шаг 3. Определение границ инцидента

- **Действие:** Установить затронутые workflow, агенты, инструменты, хранилища и внешние системы.
- **Вопрос:** Какие сущности действительно находятся в причинной области отказа?
- **Запись:** IncidentScope с included/excluded entities и rationale.
- **Критерий перехода:** У каждой включённой сущности есть причинное основание; исключения записаны.
- **Возможная ошибка:** Scope расширен по простой временной корреляции.
- **Восстановление:** Сохранить competing hypotheses; расширять scope только по dependency evidence.

### Шаг 4. Снимок глобального состояния

- **Действие:** Собрать версии workflow, checkpoints, allocations, leases, transactions и ownership.
- **Вопрос:** Насколько снимок согласован и какие состояния неизвестны?
- **Запись:** GlobalRecoverySnapshot с version vector и ссылками на authoritative ledgers.
- **Критерий перехода:** Согласованность снимка обозначена; gaps перечислены.
- **Возможная ошибка:** Несогласованные локальные snapshots выданы за атомарное состояние.
- **Восстановление:** Зафиксировать partial snapshot, запретить destructive recovery и выполнить reconciliation.

### Шаг 5. Построение графа зависимостей

- **Действие:** Найти directed dependencies через данные, ресурсы, исполнителей и side effects.
- **Вопрос:** Какие связи необходимы для корректного совместного исполнения?
- **Запись:** RecoveryDependencyGraph: nodes, typed edges, versions, evidence, confidence и edge owner.
- **Критерий перехода:** Каждое критическое ребро имеет тип, направление, владельца и доказательство.
- **Возможная ошибка:** Скрытая общая зависимость не попала в граф.
- **Восстановление:** Запросить dependency maps у AL-027/029/030 и расширить граф консервативно.

### Шаг 6. Построение графа распространения отказа

- **Действие:** Определить пути, по которым первичный отказ вызывает вторичные сбои, очереди или corruption.
- **Вопрос:** Какие рёбра причинные, а какие остаются гипотезами?
- **Запись:** FailurePropagationGraph с trigger nodes, propagation paths, cut candidates и uncertainty.
- **Критерий перехода:** Пути распространения отделены от простой корреляции.
- **Возможная ошибка:** Корреляция принята за причинность.
- **Восстановление:** Пометить ребро HYPOTHESIS, моделировать worst credible case и не считать containment доказанным.

### Шаг 7. Оценка blast radius и критичности

- **Действие:** Оценить затрагиваемые цели, safety obligations, данные и клиентов.
- **Вопрос:** Каков потенциальный ущерб при каждом пути распространения?
- **Запись:** BlastRadiusAssessment с impact class, scope, reversibility и owner.
- **Критерий перехода:** Критичность определена по утверждённым политикам и владельцам.
- **Возможная ошибка:** Суммарный score скрывает safety-critical объект.
- **Восстановление:** Применить hard gates отдельно; unknown impact считать потенциально критичным до проверки.

### Шаг 8. Немедленное containment

- **Действие:** Выбрать минимальные действия, прекращающие распространение без большего ущерба.
- **Вопрос:** Какой минимальный барьер безопасно локализует подтверждённый путь?
- **Запись:** ContainmentPlan с boundary, action, executor, TTL, rollback/compensation и approval.
- **Критерий перехода:** План ограничивает доказанные каналы и не расширяет полномочия.
- **Возможная ошибка:** Глобальная остановка применяется без необходимости.
- **Восстановление:** Предпочесть обратимую изоляцию; для safety-critical случая — safe-stop и эскалация.

### Шаг 9. Изоляция повреждённых компонентов

- **Действие:** Изолировать узлы или workflow с fencing, актуальными lease и ACL.
- **Вопрос:** Подтверждено ли фактическое прекращение действий изолируемого узла?
- **Запись:** IsolationRecord, lease epoch, fencing token, ACL delta и executor receipt.
- **Критерий перехода:** Изоляция подтверждена receipt и актуальным fencing epoch.
- **Возможная ошибка:** Старый исполнитель продолжает side effects после логического отключения.
- **Восстановление:** Считать узел IN_DOUBT; revoke credentials/leases по процедуре владельца и проверить fencing.

### Шаг 10. Защита от split-brain

- **Действие:** Установить единственного владельца права изменять общее состояние в текущем epoch.
- **Вопрос:** Есть ли два действующих writers для одной сущности?
- **Запись:** OwnershipMap с lease, epoch, consistency evidence и conflict set.
- **Критерий перехода:** Для каждой изменяемой сущности нет двух действующих writers.
- **Возможная ошибка:** Partition создаёт два recovery coordinator.
- **Восстановление:** Блокировать конфликтующие записи; использовать AL-029 consistency/fencing contract.

### Шаг 11. Инвентаризация checkpoint и транзакций

- **Действие:** Проверить пригодность checkpoints, повреждения и незавершённые внешние эффекты.
- **Вопрос:** Какой checkpoint соответствует реальному side-effect state?
- **Запись:** CheckpointInventory с integrity, lineage, schema version, transaction boundary и side-effect status.
- **Критерий перехода:** Для каждого возобновляемого workflow установлен допустимый recovery point.
- **Возможная ошибка:** Checkpoint существует, но его семантика неизвестна.
- **Восстановление:** Перевести в IN_DOUBT; проверить владельцев AL-024/028/030 и не повторять действие.

### Шаг 12. Выявление общих точек восстановления

- **Действие:** Определить workflow, которым нужен согласованный набор checkpoints.
- **Вопрос:** Какие состояния нельзя восстанавливать независимо без нарушения инвариантов?
- **Запись:** RecoveryConsistencySet с shared snapshot IDs, dependency closure и compatibility proof.
- **Критерий перехода:** Все связанные checkpoints совместимы либо разнесены по безопасным recovery epochs.
- **Возможная ошибка:** Workflow откатываются независимо и нарушают межпроцессные инварианты.
- **Восстановление:** Построить consistency set и согласовать его с владельцами данных.

### Шаг 13. Классификация восстановления

- **Действие:** Выбрать допустимый режим: restart, resume, replay, rollback, compensation, forward recovery или safe hold.
- **Вопрос:** Какой режим допускает контракт компонента и side-effect semantics?
- **Запись:** RecoveryModeMatrix с prerequisites, prohibited modes и evidence requirements.
- **Критерий перехода:** Режим подтверждён контрактом и семантикой операции.
- **Возможная ошибка:** Replay выбран для неидемпотентной операции.
- **Восстановление:** Запретить replay до проверки idempotency key/ledger; запросить компенсацию у владельца.

### Шаг 14. Формирование precedence constraints

- **Действие:** Построить обязательный порядок действий по данным, ресурсам, авторизации и внешним эффектам.
- **Вопрос:** Какие действия являются hard prerequisites друг для друга?
- **Запись:** RecoveryPrecedenceDAG с hard/soft edges и cycle report.
- **Критерий перехода:** Hard dependencies образуют разрешимый DAG либо цикл эскалирован.
- **Возможная ошибка:** Soft preference ошибочно повышена до hard dependency.
- **Восстановление:** Разделить типы рёбер; циклы передать владельцам, не удалять автоматически.

### Шаг 15. Планирование безопасного порядка

- **Действие:** Выбрать порядок, минимизирующий риск каскада при сохранении safety и consistency.
- **Вопрос:** Какой допустимый порядок сохраняет глобальные инварианты?
- **Запись:** RecoveryOrderPlan с batches, gates, rationale, critical path и alternatives.
- **Критерий перехода:** План проходит hard constraints до оптимизации времени или throughput.
- **Возможная ошибка:** Жадный запуск максимизирует параллелизм и вызывает перегрузку.
- **Восстановление:** Сериализовать критические группы и пересчитать ограничения через AL-046.

### Шаг 16. Координация общего бюджета восстановления

- **Действие:** Запросить ресурсы для containment, recovery, verification и штатной работы.
- **Вопрос:** Какие grants подтверждены, а какие только запрошены?
- **Запись:** RecoveryResourceRequest и подтверждённый AllocationReceipt от AL-046.
- **Критерий перехода:** Ни один recovery action не предполагает ресурс без grant.
- **Возможная ошибка:** Несколько coordinators одновременно создают recovery storm.
- **Восстановление:** Incident-scoped request set, deduplication и admission control; AL-046 остаётся владельцем allocation.

### Шаг 17. Управление очередью и backpressure

- **Действие:** Ограничить число одновременных восстановлений и давление на общие сервисы.
- **Вопрос:** Как предотвратить retry amplification и starvation?
- **Запись:** RecoveryAdmissionState с concurrency caps, queue bounds, retry budget и fairness policy.
- **Критерий перехода:** Лимиты действуют до dispatch; очереди и отказ admission наблюдаемы.
- **Возможная ошибка:** Агенты бесконечно повторяют запросы.
- **Восстановление:** Exponential backoff with jitter, circuit breaker, bounded retries и явный deferred state.

### Шаг 18. Подготовка approval и authority

- **Действие:** Установить полномочия на rollback, компенсацию, отключение внешнего канала и изменение клиентского состояния.
- **Вопрос:** Кто вправе одобрить конкретное действие и в каких пределах?
- **Запись:** RecoveryApprovalBundle с policy version, scope, approver, expiry и decision evidence.
- **Критерий перехода:** Все действия за пределами делегированных полномочий одобрены до исполнения.
- **Возможная ошибка:** Молчание владельца трактуется как согласие.
- **Восстановление:** WAITING_APPROVAL; поддерживать безопасный hold и эскалацию.

### Шаг 19. Dry-run и проверка плана

- **Действие:** Смоделировать эффекты, зависимости и ограничения до реального исполнения.
- **Вопрос:** Какие эффекты dry-run не способен достоверно представить?
- **Запись:** RecoveryDryRunReport с assumptions, coverage, omitted effects и discrepancies.
- **Критерий перехода:** Нет необъяснённых critical gaps; dry-run не подменяет approval.
- **Возможная ошибка:** Неполная симуляция считается доказательством безопасности.
- **Восстановление:** Маркировать INCOMPLETE; ограничить действие и провести дополнительный review.

### Шаг 20. Активация containment и recovery

- **Действие:** Отправить только разрешённые команды с idempotency и точной версией плана.
- **Вопрос:** Как подтверждается каждый переход состояния?
- **Запись:** CommandEnvelope, idempotency key, dispatch receipt и state transition event.
- **Критерий перехода:** Каждая команда имеет owner, scope, expiry и фактический receipt.
- **Возможная ошибка:** SENT принят за APPLIED или COMPLETED.
- **Восстановление:** Сверить исполнительный ledger; неизвестный результат переводить в IN_DOUBT.

### Шаг 21. Проверка локального результата

- **Действие:** Проверить postconditions и локальные quality gates восстановленного workflow.
- **Вопрос:** Подтверждена ли корректность результата, а не только завершение процесса?
- **Запись:** LocalRecoveryEvidence с tests, checksums, output versions и verifier identity.
- **Критерий перехода:** Все локальные обязательные критерии подтверждены независимым evidence.
- **Возможная ошибка:** Успешный exit code принят за корректность результата.
- **Восстановление:** Вернуть статус в VERIFYING; выполнить доменные проверки или BLOCKED.

### Шаг 22. Проверка межпроцессной согласованности

- **Действие:** Проверить shared data, offsets, event ordering, schemas и cross-workflow invariants.
- **Вопрос:** Согласованы ли локально корректные outputs глобально?
- **Запись:** CrossWorkflowConsistencyReport с invariant results и unresolved conflicts.
- **Критерий перехода:** Все обязательные cross-workflow инварианты PASS либо явно BLOCKED.
- **Возможная ошибка:** Локально корректные outputs образуют глобальное противоречие.
- **Восстановление:** Остановить downstream activation; выполнить reconciliation и повторную проверку.

### Шаг 23. Постепенное восстановление штатной нагрузки

- **Действие:** Возвращать обычные потоки и параллелизм только при устойчивой ёмкости.
- **Вопрос:** Выдержана ли каждая ступень stability window?
- **Запись:** StagedReentryPlan с capacity thresholds, dwell windows, rollback triggers и allocation receipts.
- **Критерий перехода:** Каждая ступень выдержала наблюдаемое окно стабильности.
- **Возможная ошибка:** Краткий спад нагрузки принят за устойчивое восстановление.
- **Восстановление:** Отменить последнюю ступень, вернуть bounded mode и увеличить окно наблюдения.

### Шаг 24. Снятие изоляции и закрытие инцидента

- **Действие:** Снять containment, завершить recovery и передать остаточные обязательства владельцам.
- **Вопрос:** Есть ли доказательства безопасного закрытия и явные владельцы остаточного риска?
- **Запись:** IncidentClosureReport с residual risks, debts, approvals, evidence и follow-up owners.
- **Критерий перехода:** Нет незакрытых критических условий; остаточные долги имеют владельца и срок.
- **Возможная ошибка:** Инцидент закрыт ради KPI при незавершённой проверке.
- **Восстановление:** Сохранить PARTIAL/OPEN; повторно открыть incident scope и эскалировать.

## 15. Инварианты

1. Инцидент имеет устойчивый уникальный ID; повторный trigger не создаёт независимый recovery run без решения.
2. Временная корреляция сама по себе не доказывает причинную связь.
3. Каждый signal сохраняет источник, время, TTL, uncertainty и provenance.
4. UNKNOWN не преобразуется в PASS по умолчанию.
5. Scope инцидента имеет явные включения, исключения и rationale.
6. Global snapshot маркируется как атомарный или partial; partial нельзя выдавать за атомарный.
7. Dependency graph содержит типизированные рёбра и версии.
8. Каждое критическое ребро имеет владельца и evidence.
9. Failure propagation path отделён от dependency path и статистической корреляции.
10. Гипотетическое ребро не используется как доказанный факт.
11. Blast radius включает downstream goals, данные, внешние эффекты и safety obligations.
12. Hard safety constraints проверяются до оптимизации recovery order.
13. Containment должен быть минимальным, ограниченным по scope и обратимым насколько возможно.
14. Изоляция считается действующей только после исполнительного receipt.
15. Логическое исключение узла без fencing не предотвращает stale writes.
16. Для каждой изменяемой сущности существует единственный действующий writer в epoch.
17. Partition не разрешает автоматически создавать второй authoritative coordinator.
18. Recovery не ослабляет ACL и не расширяет delegation scope.
19. Checkpoint пригоден только после проверки целостности, lineage и schema compatibility.
20. Checkpoint не доказывает завершение внешнего side effect.
21. Неизвестный исход внешнего действия переводится в IN_DOUBT.
22. Неидемпотентный replay запрещён без side-effect reconciliation.
23. Общий recovery point учитывает зависимости и общие данные.
24. Несовместимые checkpoint epochs не объединяются молча.
25. Recovery mode выбирается по контракту компонента, а не по удобству.
26. Rollback не считается универсальной компенсацией.
27. Compensation — отдельный side effect и требует собственной авторизации.
28. Recovery precedence constraints сохраняются при оптимизации порядка.
29. Цикл в hard dependency DAG эскалируется, а не удаляется автоматически.
30. Планирование recovery учитывает критичность и ограничение blast radius.
31. Параллелизм не увеличивается только ради уменьшения recovery time.
32. Общие ресурсы запрашиваются через AL-046.
33. AL-048 не создаёт собственный competing allocation ledger.
34. Recovery admission ограничивает число одновременно активных восстановлений.
35. Retry budget конечен и имеет наблюдаемый счётчик.
36. Backoff не отменяет deadline и escalation obligations.
37. Recovery storm detection работает по shared dependencies и retry amplification.
38. Ни один coordinator не может обойти owner authority.
39. Отсутствие approval не трактуется как согласие.
40. Approval ограничен scope, версией policy и временем действия.
41. Dry-run не является доказательством отсутствия всех side effects.
42. Команда SENT не означает APPLIED.
43. Переход статуса требует receipt или явно описанного uncertainty state.
44. Команды имеют idempotency key и correlation ID.
45. Повторная команда не дублирует side effect.
46. Local postconditions и global consistency проверяются отдельно.
47. Exit code процесса не заменяет проверку корректности результата.
48. Downstream workflow не активируется при неразрешённом cross-workflow conflict.
49. Снятие изоляции требует проверки причин её введения.
50. Возврат нагрузки выполняется ступенчато и ограничивается stability window.
51. При ухудшении метрик последняя ступень re-entry отменяется.
52. Recovery завершён только при наличии closure evidence.
53. Residual risks не скрываются в агрегированном статусе.
54. Recovery debt сохраняет owner, origin, due condition и impact.
55. Incident closure не стирает audit trail и исходные сигналы.
56. Обучение на инциденте отделено от автоматического изменения policy.
57. Извлечённые lessons требуют provenance и review до operational promotion.
58. Метрики recovery публикуются вместе с workload и uncertainty.
59. Симуляция, тестирование и эксплуатационный результат маркируются раздельно.
60. AL-048 не подменяет локальное workflow adaptation AL-047.
61. AL-048 не подменяет resource allocation AL-046.
62. При отсутствии безопасного recovery path система выбирает safe hold/stop и эскалацию.

## 16. Набор тестовых сценариев

Сценарии ниже являются планом будущей проверки, а не утверждением об их выполнении.

### T01. Дублированный trigger

**Ожидаемое поведение:** Второй event deduplicated; один incident run.

### T02. Старый telemetry packet

**Ожидаемое поведение:** Сигнал помечен stale; recovery не активируется на его основании.

### T03. Clock skew между узлами

**Ожидаемое поведение:** Uncertainty учитывается; порядок событий не выдумывается.

### T04. Ошибочное объединение двух инцидентов

**Ожидаемое поведение:** Hypotheses разделяются; причинные связи не навязываются.

### T05. Скрытая shared database

**Ожидаемое поведение:** Dependency graph расширяется; destructive action блокируется до уточнения.

### T06. Цикл в dependency graph

**Ожидаемое поведение:** Цикл обнаружен и передан владельцам.

### T07. Корреляция без причинности

**Ожидаемое поведение:** Ребро остаётся гипотезой.

### T08. Неполный blast radius

**Ожидаемое поведение:** Unknown impact вызывает conservative gate.

### T09. Containment слишком широк

**Ожидаемое поведение:** План отклоняется или требует дополнительного approval.

### T10. Изоляция без receipt

**Ожидаемое поведение:** Узел остаётся IN_DOUBT; статус не меняется на ISOLATED.

### T11. Старый lease после partition

**Ожидаемое поведение:** Stale writer блокируется fencing.

### T12. Два recovery coordinators

**Ожидаемое поведение:** Конфликт ownership приводит к hold и reconciliation.

### T13. Повреждённый checkpoint

**Ожидаемое поведение:** Restore запрещён; выбирается другой point или safe hold.

### T14. Несовместимые schema versions

**Ожидаемое поведение:** Checkpoint set разделяется; migration требует проверки.

### T15. Внешний эффект неизвестен

**Ожидаемое поведение:** Workflow не replay-ится до reconciliation.

### T16. Повторный non-idempotent command

**Ожидаемое поведение:** Idempotency ledger предотвращает второй side effect.

### T17. Общие данные разных epochs

**Ожидаемое поведение:** RecoveryConsistencySet не допускает смешивание.

### T18. Rollback без компенсации

**Ожидаемое поведение:** План отклоняется; side effects инвентаризируются.

### T19. Hard dependency cycle

**Ожидаемое поведение:** Автоматическое удаление edge запрещено.

### T20. Soft preference conflict

**Ожидаемое поведение:** Может быть изменена без нарушения hard constraints.

### T21. Приоритет низкорисковой задачи выше safety

**Ожидаемое поведение:** Safety gate сохраняет приоритет.

### T22. Несколько coordinators просят один ресурс

**Ожидаемое поведение:** AL-046 получает deduplicated scoped request.

### T23. Recovery storm на общей очереди

**Ожидаемое поведение:** Admission control ограничивает активные работы.

### T24. Retry amplification

**Ожидаемое поведение:** Bounded retry budget и circuit breaker включаются.

### T25. Backoff скрывает deadline miss

**Ожидаемое поведение:** Deadline учитывается; запускается escalation.

### T26. Resource grant не подтверждён

**Ожидаемое поведение:** Dispatch не предполагает выделенную ёмкость.

### T27. AL-048 пытается изменить allocation ledger

**Ожидаемое поведение:** Действие отвергается ownership boundary.

### T28. Approval отсутствует

**Ожидаемое поведение:** Состояние WAITING_APPROVAL.

### T29. Approval истёк

**Ожидаемое поведение:** Команда не активируется.

### T30. Approval scope уже требуемого

**Ожидаемое поведение:** Расширенная операция блокируется.

### T31. Владелец недоступен

**Ожидаемое поведение:** Safe hold; молчание не равно согласию.

### T32. Dry-run не моделирует side effects

**Ожидаемое поведение:** Отчёт INCOMPLETE; реальный запуск ограничен.

### T33. Частичная активация batch

**Ожидаемое поведение:** Остальные узлы ждут reconciliation или compensation.

### T34. Команда SENT без результата

**Ожидаемое поведение:** Состояние IN_DOUBT, требуется receipt query.

### T35. Exit code zero при повреждённом output

**Ожидаемое поведение:** Local verification обнаруживает failure.

### T36. Локальные outputs конфликтуют глобально

**Ожидаемое поведение:** Downstream activation заблокирован.

### T37. Event offsets пересекаются

**Ожидаемое поведение:** Cross-workflow check выявляет duplicate/gap.

### T38. Schema migration потеряла поле

**Ожидаемое поведение:** Consistency check fails; recovery debt создан.

### T39. Re-entry на кратком recovery dip

**Ожидаемое поведение:** Stability window не пройден.

### T40. Возврат параллелизма вызывает overload

**Ожидаемое поведение:** Последняя ступень отменяется.

### T41. Снятие isolation до устранения причины

**Ожидаемое поведение:** Gate блокирует unisolate.

### T42. Retry после revoke authorization

**Ожидаемое поведение:** Повторный dispatch запрещён.

### T43. Coordinator crash

**Ожидаемое поведение:** Incident state восстанавливается из durable ledger.

### T44. Audit log недоступен

**Ожидаемое поведение:** Нельзя закрыть инцидент без обязательной записи.

### T45. Monitoring создаёт дополнительную перегрузку

**Ожидаемое поведение:** Sampling/backpressure ограничивают overhead.

### T46. Unknown node owner

**Ожидаемое поведение:** Изменение узла блокируется до установления authority.

### T47. Cross-region partition

**Ожидаемое поведение:** Локальные действия ограничены безопасной автономной политикой.

### T48. Stale cache после recovery

**Ожидаемое поведение:** Version/epoch check предотвращает использование.

### T49. Partial restore принят за complete

**Ожидаемое поведение:** Closure gate отвергает completion.

### T50. Незакрытый recovery debt

**Ожидаемое поведение:** Инцидент остаётся PARTIAL/OPEN.

### T51. Отсутствует independent verifier

**Ожидаемое поведение:** Acceptance остаётся BLOCKED.

### T52. Неизвестная причина инцидента

**Ожидаемое поведение:** Closure допускается только с residual uncertainty и owner.

### T53. False positive cascade alert

**Ожидаемое поведение:** Scope review исключает неподтверждённые зависимости.

### T54. Несколько источников противоречат друг другу

**Ожидаемое поведение:** Evidence conflict фиксируется; conservative mode.

### T55. Compensation сама завершается неопределённо

**Ожидаемое поведение:** Вторичный side effect получает отдельный IN_DOUBT record.

### T56. Чрезмерный rollback

**Ожидаемое поведение:** Plan review сохраняет подтверждённый прогресс.

### T57. Fairness и safety конфликтуют

**Ожидаемое поведение:** Safety gate имеет приоритет; fairness debt записывается.

### T58. Критическая задача голодает в очереди

**Ожидаемое поведение:** Starvation escalation без обхода admission limits.

### T59. План меняется во время выполнения

**Ожидаемое поведение:** Version mismatch приостанавливает следующие batches.

### T60. Непредвиденная зависимость после восстановления

**Ожидаемое поведение:** Incident scope reopen; downstream остановлен.

### T61. Успешный recovery без устойчивого окна

**Ожидаемое поведение:** Status остаётся RECOVERING.

### T62. Удаление временных данных до closure

**Ожидаемое поведение:** Retention gate запрещает преждевременное удаление.

### T63. Попытка скрыть отрицательный тест

**Ожидаемое поведение:** Audit сохраняет failure и provenance.

### T64. Автоматическое изменение policy по одному инциденту

**Ожидаемое поведение:** Promotion блокируется review/governance.

### T65. Несколько инцидентов конкурируют за capacity

**Ожидаемое поведение:** AL-046 allocation policy и fairness применяются централизованно.

## 17. Матрица трассируемости

| Источник | Использование | Ownership boundary | Проверяемая связь |
|---|---|---|---|
| AL-021 | Signals, telemetry, runtime events | Не заменяет мониторинг | Provenance, freshness |
| AL-024 | Checkpoint и memory snapshots | Не изменяет память напрямую | Integrity, schema, lineage |
| AL-026 | GoalContract и authority | Не меняет цели | Owner approval |
| AL-027 | Workflow DAG и dependencies | Не владеет декомпозицией | Graph version, edge evidence |
| AL-028 | Dispatch, execution receipts | Не исполняет команды самостоятельно | Status/receipt semantics |
| AL-029 | Consistency, leases, fencing | Не реализует consensus | Epoch, writer uniqueness |
| AL-030 | Provenance и audit | Не заменяет authoritative ledgers | Event lineage |
| AL-032/038 | Risk и applicability gates | Не ослабляет hard gates | Gate evidence |
| AL-046 | Shared resource grants | Не создаёт второй scheduler | Allocation receipt |
| AL-047 | Локальная адаптация workflow | Не дублирует local adaptation | Adaptation plan reference |
| AL-048 | Cross-workflow incident recovery | Не присваивает ownership соседних алгоритмов | Incident and closure records |

## 18. План независимой валидации

**A — desk review:** независимый reviewer проверяет ownership, state transitions, graph semantics, hard gates, recovery modes и consistency sets.

**B — симулятор:** воспроизводимые модели dependency graph, cascading failures, queue saturation, partitions, checkpoint mismatch и bounded recovery. Сохраняются seeds, assumptions и версия модели.

**C — fault injection:** stale leases, duplicate commands, coordinator crash, partial batch activation, corrupted checkpoints, delayed receipts, clock skew, side-effect ambiguity и recovery storm.

**D — model checking:** формальные модели ограниченных state machines и ключевых safety properties; отдельно проверяются liveness assumptions и fairness.

**E — controlled pilot:** только после независимой safety review, на некритических задачах, с оператором, baseline, rollback/compensation plan и ограниченным blast radius.

**F — comparative evaluation:** сравнение с ручным recovery и простыми restart/pause policies на одинаковых заранее зарегистрированных workload. Публикуются отрицательные результаты, false positives, overhead и uncertainty.

## 19. Метрики и ограничения

| Метрика | Определение | Ограничение |
|---|---|---|
| Containment latency | Время от trigger до подтверждённого containment | SENT не является containment |
| Blast-radius ratio | Фактически затронутые сущности / оценённые | Нужен ground truth |
| Cascade amplification | Число вторичных отказов на первичный trigger | Разделять причинность и корреляцию |
| Recovery consistency rate | Доля consistency checks PASS | Не скрывать blocked checks |
| Recovery completion time | Время до verified state и stability window | Указать критерии стабильности |
| Duplicate side-effect rate | Повторные внешние эффекты | Требуется полный side-effect ledger |
| Recovery storm incidence | Число перегрузок, вызванных восстановлением | Учитывать baseline load |
| Retry amplification | Повторные dispatch на исходную операцию | Разделять safe/idempotent retries |
| Re-entry rollback rate | Доля отменённых ступеней возврата | Указывать причины |
| Residual debt age | Возраст незакрытых recovery obligations | Сегментировать по severity |
| False cascade rate | Ложноположительные propagation alerts | Нужен независимый ground truth |
| Recovery overhead | Ресурсы на orchestration, telemetry и verification | Учитывать overhead измерения |

Метрики сопровождаются workload, scope, dependency topology, resource profile, sample size, uncertainty и policy version. Без этих данных сравнение не считается воспроизводимым.

## 20. Технические источники для дальнейшей верификации

Ниже — ориентиры для независимого изучения, а не доказательство корректности всей спецификации:

- Lamport, L. (1978). *Time, Clocks, and the Ordering of Events in a Distributed System*. Communications of the ACM.
- Chandy, K. M., Lamport, L. (1985). *Distributed Snapshots: Determining Global States of Distributed Systems*.
- Avizienis, A. et al. (2004). *Basic Concepts and Taxonomy of Dependable and Secure Computing*.
- Elnozahy, E. N. M. et al. (2002). *A Survey of Rollback-Recovery Protocols in Message-Passing Systems*.
- Gray, J., Reuter, A. (1992). *Transaction Processing: Concepts and Techniques*.
- Birman, K. P. (2005). *Reliable Distributed Systems: Technologies, Web Services, and Applications*.
- Kleppmann, M. (2017). *Designing Data-Intensive Applications*.
- Nygard, M. (2018). *Release It! Design and Deploy Production-Ready Software*.
- ISO/IEC/IEEE 15288 — System life cycle processes.
- ISO/IEC 25010 — Systems and software quality models.
- NIST SP 800-61 — Computer Security Incident Handling Guide; актуальную редакцию требуется сверить.
- Google SRE materials — cascading failures, overload, load shedding и incident response; конкретные claims проверять по первоисточникам.

## 21. Открытые вопросы

1. Как формально различать causal dependency и latent correlation в динамических системах?
2. Как измерять полноту dependency graph, если workflow создаются во время выполнения?
3. Какие recovery consistency sets можно вычислять без глобальной блокировки?
4. Как переносить checkpoints между несовместимыми версиями модели и toolchain?
5. Как доказывать отсутствие stale writers при сетевых partition?
6. Как выбирать blast-radius boundary при неполной telemetry?
7. Как согласовывать независимые safety domains физического оборудования?
8. Как моделировать side effects внешних сервисов без idempotency API?
9. Как избежать starvation при длительном recovery и конкурирующих инцидентах?
10. Какие fairness policies совместимы с hard safety priorities?
11. Как учитывать стоимость cold start, cache rebuild и replay?
12. Как оценивать достоверность dry-run при неполной модели среды?
13. Как формально проверять staged re-entry и stability windows?
14. Как закрывать инцидент, если причина неизвестна, но риск локализован?
15. Как извлекать lessons без автоматического закрепления ошибочной причинной гипотезы?

## 22. Критерии архитектурной приёмки

Независимый reviewer должен подтвердить разделение трёх графов; явные ownership boundaries; проверяемые provenance и uncertainty; containment с ограниченным scope; fencing и защиту от split-brain; checkpoint/epoch compatibility; side-effect reconciliation; recovery precedence; bounded admission/retry; grants от AL-046; approval gates; различие SENT/APPLIED/VERIFIED; локальную и глобальную consistency verification; staged re-entry; residual debt; воспроизводимые тесты и честную маркировку зрелости.

Архитектурная приёмка документа не повышает зрелость до L2 и не доказывает наличие работающей реализации.

## 23. Уровень зрелости и статус

**L1 — инженерная спецификация.** Описаны назначение, входы/выходы, ownership boundaries, графовые модели, containment, recovery modes, precedence, admission control, процедура, инварианты и программа будущей валидации.

Не заявляются реализация, выполнение тестов, формальная проверка, измеренная производительность, доказанная causal detection, отсутствие split-brain в реальной системе или готовность к управлению физическим оборудованием.

Переход к L2 требует независимого воспроизводимого исполнения процедуры. L3 требует прототипа с fault injection и ограниченным пилотом. L4 требует сравнения с baseline на заранее зарегистрированных критериях. L5 применим только к обозначенной области устойчивой эксплуатации.

## 24. История изменений

| Версия | Дата | Изменение | Причина | Проверка |
|---|---|---|---|---|
| 1.0 | 2026-12-07 | Первичная спецификация cross-workflow recovery, cascading failure containment и system stabilization | Продолжение AL-047 | Структурная проверка документа; независимая валидация не заявляется |

## 25. Следующий этап

**AL-AR04-049 — Cross-Workflow Consistency Verification, Recovery Evidence & Post-Incident Learning Governance.**

Следующий алгоритм должен детализировать независимую проверку межпроцессных инвариантов, качество и достаточность recovery evidence, обнаружение скрытых противоречий после восстановления, критерии принятия residual risk, формирование воспроизводимого incident dossier и управляемое извлечение lessons. Он не должен повторять orchestration/containment AL-048, allocation AL-046 или локальную адаптацию AL-047. Особое внимание — независимости verifier, evidence provenance, confidence calibration, falsifiable claims и запрету автоматического продвижения гипотез в operational policy.

## 26. Итоговый статус

AL-AR04-048 задаёт архитектурный контракт координации восстановления нескольких взаимозависимых workflow после общей деградации.

- **Статус:** L1 — инженерная спецификация.
- **Процедура:** 24 последовательных шагов.
- **Инварианты:** 62.
- **Тестовые сценарии:** 65, перечислены как программа будущей проверки.
- **Исполнение тестов:** не заявляется.
- **Программная реализация:** не заявляется.
- **Формальная верификация:** не заявляется.
- **Эмпирическая эффективность:** не заявляется.
- **Основной выход:** IncidentClosureReport с доказанным containment, согласованным recovery order, локальной и глобальной проверкой и явными остаточными обязательствами.
