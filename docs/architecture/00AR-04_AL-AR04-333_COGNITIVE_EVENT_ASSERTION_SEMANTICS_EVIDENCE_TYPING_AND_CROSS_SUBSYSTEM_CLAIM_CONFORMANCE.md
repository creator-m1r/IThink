# AL-AR04-333 — семантика событийных утверждений, типизация свидетельств и межсистемная проверка корректности временно-причинных заявлений

**ID:** AL-AR04-333  
**Статус:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Уровень:** L1 — архитектурная спецификация  
**Research:** 32  
**Validation plan:** EXP-245  
**Предыдущая зависимость:** AL-AR04-332  
**Основная область:** Event Semantics / Epistemic Type Checking / Temporal-Causal Claim Conformance / Cross-Subsystem Semantic Integrity

---

## 1. Назначение

AL-333 определяет общий **проверочный профиль семантики событийных утверждений** для единого цифрового мозга IThink. Его задача — не создавать новую временную модель и не строить собственный причинный граф, а не допускать, чтобы подсистемы передавали друг другу утверждения с незаметно изменённым смыслом.

Одна и та же последовательность данных может описывать принципиально разные вещи:
- субъект намеревался совершить действие;
- действие было запланировано;
- действие было разрешено;
- команда была сформирована;
- команда была отправлена;
- сообщение было доставлено;
- исполнитель подтвердил начало;
- действие действительно выполнялось;
- действие завершилось;
- был зарегистрирован результат;
- результат был оценён;
- по результату сформирована гипотеза о причине.

Эти состояния не взаимозаменяемы. Нельзя преобразовать «команда доставлена» в «действие выполнено», «событие наблюдалось после другого» в «первое вызвало второе», «запись отсутствует» в «событие не произошло» или «план существовал» в «план был исполнен».

AL-333 устанавливает типовые различия, правила допустимого преобразования, требования к происхождению утверждений и проверки потерь смысла при межсистемной передаче. Он возвращает conformance report и ссылки на исходные свидетельства. Решения о времени, причинности, истинности, памяти и состоянии остаются у канонических владельцев.

### 1.1. Основной результат

Каждое передаваемое событийное утверждение должно сохранять:
1. тип того, что утверждается;
2. источник и автора/producer утверждения;
3. ссылку на исходное occurrence/observation/event/operation, если она существует;
4. семантику временных полей и временную шкалу;
5. тип отношения с другими событиями;
6. эпистемический статус от владельца;
7. границы scope и applicability;
8. происхождение и версию контракта;
9. различие между исходными данными, выводом, гипотезой и контрфактическим сценарием;
10. неопределённость, конфликт и отсутствующие сведения.

### 1.2. Что AL-333 не утверждает

- Не вводит универсальную онтологию всех событий мира.
- Не объявляет все наблюдения истинными.
- Не считает всякое событие дискретным или мгновенным: процессы и интервалы остаются у временных владельцев.
- Не доказывает причинность по временным меткам, корреляции или порядку сообщений.
- Не создаёт глобальные часы, глобальный sequence number или total order.
- Не заменяет научную валидацию и доменную экспертизу.
- Не моделирует сознание, намерение или переживание по одному runtime-событию.
- Не наделяет IThink полномочием менять канонические знания, память, политику, код или модель.

## 2. Границы ответственности и владельцы

### 2.1. AL-333 владеет

1. Семантическим профилем различения occurrence, observation, event record, message, intent, plan, authorization, dispatch, delivery, execution, outcome, assessment, inference и counterfactual.
2. Правилами типовой совместимости между этими классами.
3. Правилами сохранения смысла при преобразовании событийных утверждений между подсистемами.
4. Проверкой того, что временное отношение не переклассифицировано в причинное.
5. Проверкой того, что causal candidate не стал causal fact без решения причинного владельца.
6. Проверкой того, что команда, доставка или подтверждение приёма не были выданы за исполнение.
7. Проверкой того, что отсутствие записи не превращено в отрицательное утверждение о мире без модели наблюдаемости.
8. Проверкой сохранения source, scope, version, epistemic status, provenance и uncertainty.
9. Каталогом ошибок семантической несовместимости и рекомендациями владельцам по исправлению интерфейса.
10. Read-only conformance report и объяснимой трассой проверки.

### 2.2. AL-333 явно НЕ владеет

| Concern | Canonical owner | AL-333 role |
|---|---|---|
| Event identity, EventRecord, occurrence identity, temporal evidence, partial order, entity continuity | AL-149 | Checks semantic labels and references; does not create events or infer identity |
| Time scales, points, intervals, Allen relations, temporal constraint networks and temporal history hypotheses | AL-207 | Checks type/meaning preservation; does not calculate temporal relations |
| Reconstruction of event histories from incomplete evidence, missingness, alternative timelines and causal candidates | AL-238 | Checks that reconstructed output retains its fact/inference/hypothesis labels; no reconstruction |
| Causal hypothesis formation, testing and counterfactual evaluation | AL-031, AL-100 and domain causal owners | Checks causal status and derivation refs; no causal adjudication |
| Causal inference, mechanism validation, intervention and identifiability | AL-053, AL-070, AL-135 and related causal owners | No effect estimation or causal status promotion |
| State consistency, transaction reconciliation and event conflict resolution | AL-092, AL-067, AL-129 | Reads owner reports; does not resolve or commit conflicts |
| Cognitive trace, provenance, deterministic replay and decision audit | AL-130 | Verifies presence and type of trace refs; does not replay |
| Unified cognitive runtime events, component contracts and run lifecycle | AL-187, AL-073 | Reuses runtime event refs; does not define executor state |
| Provenance and evidence lifecycle, source credibility and governed consolidation | AL-050 | Checks provenance references; does not admit/promote evidence |
| Canonical event/episode persistence, transactions, audit ledger | AL-074 | No persistence, event table or ledger |
| Dispatch, message delivery, retries, pause/cancel and execution state | AL-028 | Distinguishes these semantic stages; issues no command |
| Cross-owner learning episode correlation and lineage reconciliation | AL-332 | Consumes AL-332 report refs; no second reconciliation engine |
| Cross-subsystem handoff and canonical correlation refs | AL-332, AL-028, AL-073 | Uses their IDs and contracts; creates no correlation IDs |
| Canonical World Model claim admission and governed knowledge revision | AL-243, AL-129, AL-330 | Produces no admission, merge or revision decision |

### 2.3. Non-duplication rule

AL-333 MUST reuse canonical identifiers, event records, time fields, causal relations, provenance records and owner statuses. The semantic profile defines how to interpret and validate existing fields; it does not create parallel records.

If a canonical owner has not defined a needed distinction, AL-333 returns SEMANTIC_CONTRACT_GAP and proposes a change to that owner. It MUST NOT invent a substitute field in its own persistent schema.

## 3. Семантическая типология

Типы ниже — классы утверждений для conformance checking, а не новый универсальный EventRecord schema. Конкретный owner may use its own schema and vocabulary, provided the mapping is explicit and versioned.

### 3.1. Мир, наблюдение и представление

| Class | Meaning | Does not imply |
|---|---|---|
| OCCURRENCE_REFERENCE | Reference to a claimed occurrence in the modeled domain | That it was observed or correctly described |
| OBSERVATION | A source reports a measurement, perception or detection | That the observation is complete or error-free |
| EVENT_RECORD | A data record expressing an occurrence and context | That the record is the occurrence itself |
| STATE_ASSERTION | A claim that a state/property holds in a scope and interval | That the state transition was directly observed |
| PROCESS_OR_INTERVAL | A temporally extended activity/process with boundaries or uncertainty | An instantaneous point event |
| ABSENCE_OF_RECORD | No matching record was found in a specified source/query/snapshot | That the occurrence did not happen |
| NEGATIVE_OBSERVATION | An observer reports non-detection under stated coverage and sensitivity | Universal non-existence |

### 3.2. Намерение, управление и исполнение

| Class | Meaning | Required evidence to advance |
|---|---|---|
| INTENT | Actor/agent expressed or inferred an intention | Owner-specific intent record and epistemic label |
| PROPOSAL | Candidate action or recommendation | Proposal record; no authorization implied |
| PLAN | Ordered or partially ordered intended steps | Canonical plan/version ref |
| AUTHORIZATION | Permission granted by authorized owner | Explicit decision, scope, issuer, validity and version |
| COMMAND | Instruction/request submitted to an executor | Canonical command/request ref |
| DISPATCH | Runtime accepted/recorded dispatch attempt | AL-028 dispatch ref |
| DELIVERY | Message reached a receiver or delivery boundary | Canonical delivery receipt |
| ACCEPTANCE | Receiver acknowledged or accepted work | Owner-defined acknowledgement |
| EXECUTION_START | Executor reported actual start | Runtime execution event/trace |
| EXECUTION_PROGRESS | Evidence of work in progress | Runtime trace/progress evidence |
| EXECUTION_COMPLETION | Executor reported terminal completion | Owner terminal event and result reference |
| OUTCOME | Observed/evaluated result of an execution or process | Result evidence and owner evaluation |
| ASSESSMENT | Evaluation under a named instrument/protocol | AL-331 or domain assessment receipt |
| COMPENSATION | Owner-authorized corrective/compensating operation | Canonical compensation request/result |

A stage is not inferred solely from the prior stage. For example, DELIVERY does not imply ACCEPTANCE; ACCEPTANCE does not imply EXECUTION_START; EXECUTION_COMPLETION does not imply a desired OUTCOME; OUTCOME does not imply mastery or causal explanation.

### 3.3. Утверждения и выводы

| Class | Meaning | Boundary |
|---|---|---|
| DIRECT_SOURCE_ASSERTION | Claim explicitly made by a source | Source assertion is not automatically true |
| DERIVED_ASSERTION | Result of an explicit inference rule | Must preserve premises and derivation |
| HYPOTHESIS | Candidate explanation or model | Must remain revisable and owner-governed |
| CAUSAL_CANDIDATE | Candidate causal relation with stated mechanism/evidence | Not a confirmed causal edge |
| CAUSAL_FINDING | Causal conclusion accepted under a domain validation protocol | Only causal owner may issue it |
| COUNTERFACTUAL | Claim about a non-actual or alternative scenario | Must not enter actual event history |
| FORECAST | Claim about a future possible outcome | Must not be written as an occurred event |
| SIMULATION_RESULT | Result within a specified simulated model/environment | Does not imply real-world execution |
| RECONSTRUCTION | A proposed account assembled from incomplete or conflicting evidence | Must retain alternatives and missingness |

### 3.4. Типы отношений

The following relations MUST remain distinct:
- TEMPORALLY_BEFORE / TEMPORALLY_AFTER;
- OVERLAPS / MEETS / DURING / EQUAL_INTERVAL (AL-207 owner vocabulary);
- HAPPENS_BEFORE (distributed protocol order, with explicit protocol evidence);
- PROVENANCE_GENERATED_BY / USED_BY / DERIVED_FROM;
- MESSAGE_SENT_TO / MESSAGE_RECEIVED_BY;
- CORRELATED_WITH;
- CAUSAL_CANDIDATE;
- CAUSALLY_SUPPORTED / CAUSAL_FINDING (owner-defined status);
- COUNTERFACTUAL_DEPENDS_ON;
- SAME_OCCURRENCE_CANDIDATE / DUPLICATE_DELIVERY_CANDIDATE;
- IDENTITY_CONTINUITY_CANDIDATE.

A semantic adapter MUST NOT map one relation to another unless a documented, valid derivation rule and its source evidence are present. Correlation, temporal adjacency, common source, shared identifier, sequence number or same session do not independently establish causation.

## 4. Временная семантика и порядок

AL-333 validates the declared meaning of temporal fields; AL-149 and AL-207 own temporal modeling and reasoning.

### 4.1. Distinct time dimensions

- event_time / occurrence_time: claimed time of the occurrence;
- observation_time: when an observer or sensor detected it;
- receipt_time: when a receiver obtained a record/message;
- ingestion_time: when a system persisted or accepted the record;
- processing_time: when a component processed it;
- publication_time: when a statement was made available;
- valid_time: interval during which a proposition is claimed to hold in the modeled domain;
- transaction_time: interval during which the system held a database version;
- logical_order: owner-defined logical clock/order metadata;
- simulation_time: time within a simulation or virtual model.

These fields are not synonyms. A transport layer may preserve only some dimensions. Missing dimensions must remain absent/unknown, not backfilled with a different time under the same semantic label.

### 4.2. Clock domain and precision

Every timestamp interpretation must preserve source clock/domain, timezone/offset where applicable, resolution/precision, uncertainty, synchronization assumptions and normalization provenance. A conversion to a common scale must reference the conversion rule and uncertainty. If source semantics are unknown, use TIME_SEMANTICS_UNRESOLVED.

### 4.3. Partial order and concurrency

A timestamp sort, lexical sort, database sequence or Lamport scalar can provide a deterministic display order under a declared policy. It does not by itself prove a causal relation. If events are not ordered by the source protocol, AL-333 must preserve UNORDERED/CONCURRENT/UNKNOWN rather than fabricate a total causal sequence.

### 4.4. Contradictions

If event time conflicts with a proven protocol order, AL-333 reports TIME_ORDER_SEMANTIC_CONFLICT and refers the issue to AL-149/AL-207/AL-092. It does not silently rewrite timestamps, reorder source events or choose a preferred clock.

## 5. Межсистемное преобразование семантики

### 5.1. Typed mapping

A mapping between owner vocabularies must declare:
- source owner, schema and version;
- source semantic class and relation;
- destination owner, schema and version;
- destination class/relation;
- mapping kind: EXACT, REFINEMENT, COARSENING, LOSSY, UNMAPPABLE;
- preconditions and required evidence refs;
- fields preserved, transformed, omitted or unknown;
- provenance and mapping version;
- responsible owner and review status.

EXACT is permitted only when meaning, scope, epistemic status and required fields are preserved. REFINEMENT may add specificity only when supported by evidence and authorized by the owner. COARSENING may lose detail only if the loss is declared and downstream consumers can detect it. LOSSY mappings must not be used where the lost distinction is safety-, truth- or causal-critical. UNMAPPABLE is a valid result.

### 5.2. Semantic widening and narrowing

A mapping may not strengthen an assertion:
- observation → occurrence fact is prohibited without owner-approved inference;
- proposal → plan is prohibited without plan-owner acceptance;
- plan → authorization is prohibited without permission decision;
- command → dispatch is prohibited without runtime record;
- delivery → execution is prohibited without execution event;
- execution completion → success is prohibited without outcome evaluation;
- correlation → causal relation is prohibited without causal evidence;
- simulation result → real-world event is prohibited without an external execution/observation record;
- absence of record → non-occurrence is prohibited without coverage/detection model and owner decision.

### 5.3. Unknown and unsupported types

Unknown fields and classes must be preserved as opaque references or returned as UNMAPPABLE according to schema policy. Never coerce unknown values to strings and silently treat them as equivalent. Unknown required field → CONTRACT_INCOMPATIBLE. Unknown optional field → preserve if possible and report compatibility limitations.

## 6. Эпистемический статус и доказательная дисциплина

AL-333 does not invent a universal confidence score or evidence hierarchy. It verifies that the status and evidence interpretation supplied by the owning algorithm survive the mapping.

Minimum distinctions:
- ASSERTED_BY_SOURCE;
- OBSERVED;
- DERIVED;
- HYPOTHESIZED;
- SIMULATED;
- FORECAST;
- DISPUTED;
- REJECTED;
- UNKNOWN;
- NOT_ASSESSED;
- SUPERSEDED;
- WITHDRAWN/REVOKED (only when owner supports these statuses).

A semantic transformation must not promote, demote or reinterpret status without an explicit owner decision. Source credibility, evidence weight, causal identification and canonical knowledge admission remain owner responsibilities.

### 6.1. Absence and detection coverage

A negative claim requires:
- source/query/snapshot identity;
- temporal and spatial scope;
- expected observation channel;
- detection coverage and sensitivity assumptions where known;
- missingness/availability status;
- owner-approved inference rule.

If these are absent, output is ABSENCE_OF_RECORD or UNKNOWN, not NON_OCCURRENCE.

### 6.2. Multiple records for one occurrence

A single occurrence may be represented by multiple records, producers, observations or deliveries. AL-333 must distinguish:
- same occurrence, separate observations;
- same event record, duplicate delivery;
- distinct events with similar content;
- repeated event of same type;
- uncertain identity.

It does not merge or delete records. Identity clustering remains AL-149/AL-238/AL-074 owner responsibility.

## 7. Логические структуры данных (transient validation projections)

These ten structures are typed views used for validation and explanation. They are not canonical domain records, not SQL tables and not independent evidence stores. All references resolve to existing owner objects. Persistence, if any, is the responsibility of AL-074 and must use its canonical contract.

### 7.1. SemanticAssertionProjection
- source_record_ref;
- source_owner_id and schema_version;
- semantic_class;
- subject/object/participant refs;
- assertion_content_ref or permitted digest;
- epistemic_status from owner;
- scope/applicability refs;
- temporal_basis and time-field refs;
- relation refs;
- provenance refs;
- uncertainty/conflict refs.

### 7.2. OccurrenceRepresentationProjection
- occurrence_ref if canonical owner supplies one;
- event_record_ref(s);
- observation_ref(s);
- producer/source refs;
- duplicate-delivery refs;
- occurrence identity status from AL-149;
- unresolved identity alternatives.

### 7.3. ActionLifecycleProjection
- intent/proposal/plan/authorization refs;
- command/dispatch/delivery/acceptance refs;
- execution start/progress/completion refs;
- outcome/assessment/compensation refs;
- owner of each stage;
- missing stage evidence and unresolved transitions.

### 7.4. TemporalMeaningProjection
- original time fields;
- declared time semantics;
- source clock/domain;
- precision and uncertainty;
- normalization/conversion refs;
- logical-order refs;
- missing/ambiguous time semantics.

### 7.5. RelationTypeProjection
- relation ref;
- source and destination types;
- relation class;
- owner and version;
- derivation rule ref;
- evidence refs;
- status and scope.

### 7.6. SemanticMappingContractProjection
- mapping ID/version from canonical interface contract;
- source/destination owners and schema versions;
- source/destination semantic types;
- mapping kind;
- required preconditions;
- field preservation/loss declaration;
- owner acknowledgement;
- provenance ref.

### 7.7. EvidenceStatusProjection
- canonical evidence refs;
- source status and lifecycle status;
- evidence owner;
- independence/assistance flags as supplied;
- contradiction refs;
- maturity/validity scope;
- no locally computed confidence.

### 7.8. NegativeEvidenceCoverageProjection
- query/source snapshot ref;
- searched scope and time range;
- expected channel;
- coverage/detection model refs;
- missingness and outage refs;
- result: RECORD_FOUND / NO_RECORD_IN_SCOPE / COVERAGE_INSUFFICIENT / UNKNOWN;
- owner interpretation ref if available.

### 7.9. SemanticConformanceFinding
- transient finding key;
- source record refs;
- violated rule ID;
- severity class;
- expected vs observed semantic types;
- affected mapping and consumer refs;
- explanation and uncertainty;
- owner routing recommendation;
- report version.

### 7.10. SemanticConformanceReport
- report ID only if issued by an existing report/transaction owner; otherwise transient request-local key;
- input snapshot refs and schema versions;
- checks performed and omitted;
- findings and unresolved questions;
- mappings reviewed;
- provenance refs;
- coverage/access limitations;
- reproducibility digest;
- validation status.

## 8. Алгоритмы AL333.01–AL333.36

### AL333.01 — Определение semantic validation scope
Определить владельцев, схемы, версии, purpose и набор утверждений, которые будут передаваться или интерпретироваться. Не расширять scope на весь World Model без явного запроса.

### AL333.02 — Разрешение canonical source reference
Разрешить каждый входной ref через канонического владельца. Отсутствующая запись, недоступность и отсутствие прав — разные состояния; не подменять их пустым результатом.

### AL333.03 — Классификация семантического типа
Получить semantic class из owner schema/contract. Если класс не определён, вернуть SEMANTIC_TYPE_UNDECLARED, не угадывать по имени поля или тексту.

### AL333.04 — Разделение occurrence и event record
Проверить, что record не представлен как сама occurrence и что multiple records for one occurrence допустимы только при явной связи owner.

### AL333.05 — Разделение observation и occurrence
Проверить, что наблюдение не превращено в безусловное утверждение о внешнем событии; сохранить observer, method, coverage и uncertainty refs.

### AL333.06 — Разделение event и message
Определить, выражает ли объект occurrence/context или передаёт intent/request/payload. Не трактовать сообщение как подтверждение события, которое оно просит совершить.

### AL333.07 — Проверка жизненного цикла намерения и действия
Проверить раздельные refs для intent, proposal, plan, authorization, command, dispatch, delivery, acceptance, execution, completion и outcome.

### AL333.08 — Проверка границ разрешения
Проверить наличие действующего authorization ref от уполномоченного owner. AL-333 не выдаёт разрешения и не выводит их из плана или прежнего согласия.

### AL333.09 — Проверка delivery/execution boundary
Delivery receipt не может заменить execution start/progress/completion. При отсутствии execution evidence вернуть EXECUTION_NOT_ESTABLISHED.

### AL333.10 — Проверка completion/outcome boundary
Terminal completion не означает успешный результат. Требовать отдельный outcome/evaluation ref от владельца.

### AL333.11 — Проверка event-time semantics
Установить, что означает временное поле в source contract: occurrence, observation, receipt, ingest, processing, publication или другое.

### AL333.12 — Проверка time-field preservation
Сравнить исходные и целевые временные поля. Подмена event_time на receipt_time под прежним именем — SEMANTIC_TIME_SUBSTITUTION.

### AL333.13 — Проверка clock-domain declaration
Проверить timezone, clock source, monotonicity assumptions, precision, uncertainty и conversion provenance. Неизвестная шкала остаётся неизвестной.

### AL333.14 — Проверка temporal-order/causal-relation distinction
Проверить, что TEMPORALLY_BEFORE не отображено в CAUSES и что сортировка по timestamp/sequence не стала причинным ребром.

### AL333.15 — Проверка happens-before evidence
При использовании HAPPENS_BEFORE потребовать явный протокол основания: локальный порядок, send/receive или owner-defined causal message relation. Один Lamport scalar недостаточен для вывода обратной причинности.

### AL333.16 — Сохранение concurrent/unordered
Если протокол не задаёт порядок, сохранить CONCURRENT/UNORDERED/UNKNOWN. Не применять tie-breaker для семантического вывода.

### AL333.17 — Проверка provenance relation typing
Убедиться, что generated-by, used-by, derived-from и communication relations не перепутаны с causal effect. Provenance consistency не является доказательством истинности.

### AL333.18 — Проверка causal status preservation
Сопоставить causal candidate/finding status с источником и версией причинного owner. AL-333 не повышает статус.

### AL333.19 — Проверка counterfactual isolation
Убедиться, что counterfactual, forecast и simulation results не представлены как actual historical events.

### AL333.20 — Проверка simulation/real-world boundary
Потребовать отдельный external observation/execution ref для утверждения о реальном мире на основании симуляции.

### AL333.21 — Проверка absence-of-record semantics
Ограничить отрицательный результат областью конкретного источника, запроса, snapshot и coverage. Не делать вывод о неслучившемся событии из пустой выборки.

### AL333.22 — Проверка negative-observation adequacy
Проверить detection coverage, sensitivity, expected channel, missingness и outage refs. Если этих данных недостаточно, результат — COVERAGE_INSUFFICIENT/UNKNOWN.

### AL333.23 — Проверка duplicate-delivery vs repeated-occurrence
Сопоставить canonical idempotency/delivery refs и occurrence identity refs. Не объединять записи и не удалять их.

### AL333.24 — Проверка semantic mapping contract
Проверить source/destination owner, version, semantic class, mapping kind, preconditions, loss declaration и owner approval.

### AL333.25 — Обнаружение semantic strengthening
Обнаружить mapping, который превращает слабое утверждение в более сильное: observation→fact, proposal→plan, delivery→execution, correlation→cause и подобные переходы.

### AL333.26 — Обнаружение semantic weakening/loss
Определить, не потеряны ли safety-critical distinction, uncertainty, source, scope, status, temporal basis или provenance. Lossy mapping требует явного согласования.

### AL333.27 — Проверка scope и applicability continuity
Проверить, что временной, пространственный, субъектный, доменный и policy scope не расширен при передаче.

### AL333.28 — Проверка версии и schema evolution
Сопоставить version pins и compatibility declarations. Не считать одинаковые имена полей доказательством одинаковой семантики между версиями.

### AL333.29 — Проверка unknown/opaque field handling
Убедиться, что неизвестные поля не отброшены молча и не приведены к несовместимому типу. Сохранять opaque refs при разрешённой политике.

### AL333.30 — Проверка epistemic status continuity
Проверить сохранение ASSERTED/OBSERVED/DERIVED/HYPOTHESIZED/SIMULATED/FORECAST/DISPUTED/UNKNOWN и иных owner-defined статусов. Не вычислять универсальный confidence.

### AL333.31 — Проверка contradiction preservation
Проверить, что противоречивые свидетельства и dissent остаются доступными; не выбирать одно утверждение только по recency, числу источников или удобству.

### AL333.32 — Формирование semantic conformance findings
Сформировать typed findings с нарушенным правилом, исходными refs, объяснением, scope, неопределённостью и ответственным owner.

### AL333.33 — Маршрутизация interface-gap proposal
Направить предложение владельцу контракта. AL-333 не исправляет canonical record, schema, policy или World Model.

### AL333.34 — Детерминированное повторение проверки
Повторить validation against same immutable snapshot, schema versions and policy versions. Различие результата должно объясняться различием входа, версии или среды.

### AL333.35 — Формирование semantic conformance report
Собрать результаты, coverage, ограничения доступа, версии, unresolved conflicts и reproducibility digest. Не выдавать отчёт за causal validation или world truth.

### AL333.36 — Аудит запрета семантического повышения
Проверить, что AL-333 не менял canonical event identity, timestamp, causal status, owner state, evidence lifecycle, permissions, memory, model or code.

## 9. Инварианты AL333-01–AL333-44

1. **INV333-01:** occurrence and event record are distinct.
2. **INV333-02:** observation is not automatically an occurrence fact.
3. **INV333-03:** one occurrence may have multiple event records.
4. **INV333-04:** duplicate delivery is not automatically a repeated occurrence.
5. **INV333-05:** event record identity is assigned only by its canonical owner.
6. **INV333-06:** absence of record is not proof of non-occurrence.
7. **INV333-07:** negative observation is bounded by source, scope and coverage.
8. **INV333-08:** intent is not proposal acceptance.
9. **INV333-09:** proposal is not plan.
10. **INV333-10:** plan is not authorization.
11. **INV333-11:** authorization is not dispatch.
12. **INV333-12:** command is not delivery.
13. **INV333-13:** delivery is not acceptance.
14. **INV333-14:** acceptance is not execution start.
15. **INV333-15:** execution completion is not desired outcome.
16. **INV333-16:** outcome is not causal explanation.
17. **INV333-17:** simulation is not real-world occurrence.
18. **INV333-18:** forecast is not historical fact.
19. **INV333-19:** counterfactual is isolated from actual event history.
20. **INV333-20:** event time is not observation time.
21. **INV333-21:** receipt, ingestion, processing and publication times remain distinct.
22. **INV333-22:** valid time is not transaction time.
23. **INV333-23:** source clock and precision are preserved.
24. **INV333-24:** timestamp order alone does not establish causality.
25. **INV333-25:** total display order does not imply total causal order.
26. **INV333-26:** happens-before requires declared protocol evidence.
27. **INV333-27:** Lamport timestamp comparison does not imply reverse causal inference.
28. **INV333-28:** concurrency and unknown order are preserved.
29. **INV333-29:** provenance dependency is not automatically causal effect.
30. **INV333-30:** correlation is not causation.
31. **INV333-31:** causal candidate status is never promoted by AL-333.
32. **INV333-32:** causal finding is issued only by an authorized causal owner.
33. **INV333-33:** epistemic status is preserved from the source owner.
34. **INV333-34:** no universal confidence score is introduced.
35. **INV333-35:** source, scope and applicability cannot silently widen.
36. **INV333-36:** mapping version and schema version are explicit.
37. **INV333-37:** lossy mappings are declared and owner-reviewed.
38. **INV333-38:** unknown fields are not silently discarded.
39. **INV333-39:** conflicting evidence and dissent remain represented.
40. **INV333-40:** AL-333 does not create a new canonical event ontology or event ledger.
41. **INV333-41:** AL-333 does not write canonical memory or World Model.
42. **INV333-42:** AL-333 does not issue commands, authorization, retry or cancellation.
43. **INV333-43:** validation report is not evidence that the underlying claim is true.
44. **INV333-44:** same immutable inputs and versions produce deterministic conformance results.

## 10. Failure taxonomy

- SEMANTIC_TYPE_UNDECLARED
- SEMANTIC_CONTRACT_GAP
- CONTRACT_INCOMPATIBLE
- OCCURRENCE_EVENT_COLLAPSE
- OBSERVATION_FACT_STRENGTHENING
- MESSAGE_EVENT_COLLAPSE
- ACTION_STAGE_SKIPPED
- EXECUTION_NOT_ESTABLISHED
- OUTCOME_NOT_ESTABLISHED
- SEMANTIC_TIME_SUBSTITUTION
- TIME_SEMANTICS_UNRESOLVED
- CLOCK_DOMAIN_UNKNOWN
- TEMPORAL_CAUSAL_COLLAPSE
- HAPPENS_BEFORE_UNSUPPORTED
- CONCURRENCY_ERASED
- PROVENANCE_CAUSAL_COLLAPSE
- CAUSAL_STATUS_PROMOTION
- COUNTERFACTUAL_LEAKAGE
- SIMULATION_REALITY_COLLAPSE
- ABSENCE_NONOCCURRENCE_COLLAPSE
- COVERAGE_INSUFFICIENT
- DUPLICATE_DELIVERY_AMBIGUITY
- SEMANTIC_SCOPE_WIDENING
- MAPPING_LOSS_UNDECLARED
- EPISTEMIC_STATUS_MUTATION
- CONTRADICTION_SUPPRESSED
- OWNER_AUTHORITY_BYPASS
- PROVENANCE_REFERENCE_MISSING

Severity levels: BLOCKING, MAJOR, MINOR, INFORMATIONAL. Severity describes contract risk, not truth probability or moral judgment.

## 11. Метрики

- semantic type declaration coverage;
- source-owner and schema-version resolution coverage;
- temporal-field semantic completeness;
- action lifecycle evidence completeness;
- unauthorized semantic strengthening count;
- temporal-to-causal misclassification count;
- unsupported happens-before count;
- concurrency erasure count;
- provenance relation type-confusion count;
- negative-evidence coverage adequacy;
- mapping loss declaration coverage;
- unresolved owner contract gaps;
- reproducibility rate for immutable validation snapshots;
- false-positive and false-negative rates on independently labelled conformance fixtures (only after gold labels and review protocol exist).

Metrics MUST be reported with denominators, scope, sampling method, schema versions and uncertainty. Zero findings in an untested domain is NOT evidence of correctness.

## 12. Validation plan

EXP-245 defines 72 scenarios T245-001–T245-072. All scenarios are NOT_STARTED. It covers:
- occurrence/observation/event distinction;
- intent-plan-authorization-command-dispatch-delivery-execution-outcome lifecycle;
- temporal fields, clock domains, partial order and concurrency;
- provenance vs causal relations;
- causal candidate vs finding;
- counterfactual, forecast and simulation isolation;
- negative evidence and coverage;
- duplicate delivery and occurrence identity;
- typed mappings, lossy conversions, schema evolution;
- epistemic status, contradiction preservation, owner authority and deterministic replay.

Validation plan: `docs/experiments/245_AL333_COGNITIVE_EVENT_SEMANTIC_CONFORMANCE_VALIDATION_PLAN.md`.

## 13. Maturity and implementation boundaries

- **L1:** this document and Research 32 define semantic profile and validation plan.
- **L2:** not implemented. No executable semantic type checker, adapters, DB tables or runtime hooks are claimed.
- **L3:** not independently validated.
- **L4:** not reached.

Implementation must begin only after canonical owners review the semantic distinctions and mappings. Any code should be a read-only validator over canonical references and versioned schemas, with no autonomous changes to memory, event identity, causal status, permissions, policies, code or model weights.

No GitHub Actions/CI, tests, fixtures, benchmarks, runtime API inspection or SQL inspection are claimed as performed.

## 14. Research basis

Research 32: `docs/sources/32_EVENT_SEMANTICS_PROVENANCE_ORDERING_AND_OBSERVABILITY_CONTRACTS.md`.

The transfer is deliberately limited:
- W3C PROV supports provenance ordering and consistency constraints, not truth.
- Lamport supports partial causal order in distributed systems, not physical-world causality.
- CloudEvents supports occurrence/event/message distinctions, not proof of payload truth.
- OpenTelemetry supports event-vs-observation timestamp semantics; its event semantic conventions were Development status at review time and are not a universal cognitive ontology.

## 15. Интеграционные связи

- AL-333 consumes AL-332 correlation and owner-lineage refs.
- AL-333 validates semantic labels from AL-149 and AL-207 without recomputing temporal relations.
- AL-333 validates reconstruction labels from AL-238 without creating a competing timeline.
- AL-333 checks causal status from AL-031/AL-100/AL-053/AL-070 and related owners without adjudicating causal findings.
- AL-333 checks state/provenance references from AL-092/AL-130/AL-050/AL-074 without replay, persistence or merge.
- AL-333 uses runtime stages from AL-028/AL-187 and shared task identity from AL-073 without dispatch.
- AL-333 reports semantic contract gaps to canonical owners; it never bypasses them.

**Итог:** AL-333 — семантический контрольный слой над утверждениями о событиях, а не новая событийная память, временной движок или причинный разум. Он помогает единому цифровому мозгу не путать, что было задумано, что наблюдалось, что произошло, что было выведено и что действительно подтверждено.
