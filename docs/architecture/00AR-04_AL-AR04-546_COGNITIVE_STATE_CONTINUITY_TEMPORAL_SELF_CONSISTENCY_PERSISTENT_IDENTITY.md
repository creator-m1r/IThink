# AL-AR04-546 — Cognitive State Continuity, Temporal Self-Consistency and Persistent Identity of the Unified Mind

**Статус:** L1 — архитектурная спецификация; runtime implementation не заявляется.  
**Зависимость:** AL-AR04-545; base branch — `al-ar04-546-cognitive-state-continuity-temporal-self-consistency`.  
**Инвариант проекта:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

AL-546 задаёт правила, по которым единый цифровой разум сохраняет прослеживаемую непрерывность своего состояния во времени: между задачами, сессиями, перезапусками, обновлениями знаний и изменениями программных компонентов.

Непрерывность здесь означает проверяемую связь identity reference, governance, memory lineage, beliefs, decisions, intentions, snapshots and state transitions. Она не означает неизменность убеждений, наличие субъективного опыта или доказанную философскую тождественность личности.

## 2. Архитектурная позиция

Единый разум должен уметь ответить на вопросы:
- Какая версия системы и её правил действовала в момент решения?
- Какие данные и убеждения были доступны тогда, а какие появились позднее?
- Что именно изменилось между двумя состояниями и почему?
- Какие обязательства остались незавершёнными?
- Какие части контекста восстановлены, какие отсутствуют, а какие требуют повторной проверки?
- Какая история принадлежит канонической памяти, а какая является производной сводкой?

Ответы строятся через canonical references и историю изменений, а не через один сгенерированный narrative.

## 3. Разделение identity и состояния

Различать:
1. **System identity reference:** устойчивый идентификатор экземпляра/линии происхождения и его владельца.
2. **Governance identity:** утверждённые принципы, политики и границы полномочий с версиями.
3. **Capability state:** версии программных возможностей и интерфейсов.
4. **Cognitive state:** знания, убеждения, планы, задачи, рабочий контекст и неопределённость.
5. **Session/runtime state:** временные процессы, очереди, активные задачи и checkpoints.
6. **Narrative view:** производная объяснительная история с ссылками на источники.

Эти категории не взаимозаменяемы. Изменение cognitive state не создаёт новую identity; смена runtime configuration не должна молча менять governance; narrative не может переписать canonical history.

## 4. Временная модель

Для события и утверждения различать:
- event time — когда событие произошло;
- observation time — когда оно было замечено;
- record time — когда оно внесено в систему;
- processing time — когда оно обработано;
- acknowledgement time — когда получение подтверждено;
- valid time — период, в котором утверждение/правило считается применимым;
- transaction time — период существования записи в информационной системе.

Временные отношения: before, after, during, overlaps, contains, simultaneous-with, uncertain-order. Отношение должно иметь основание: timestamps, source record, causal dependency или явно заявленное предположение. Поздняя запись не переносит событие в момент её поступления. Неизвестная дата не заменяется выдуманной.

## 5. Snapshots и переходы состояний

Snapshot — неизменяемая по смыслу версия описания состояния с идентификатором, schema version, временем создания, временной границей, перечнем покрытых компонентов, canonical references, pending updates, integrity metadata и unresolved conflicts.

Переход состояния содержит:
- before/after snapshot references;
- trigger and causal evidence;
- actor/function and authority context;
- changed components and versions;
- accepted, rejected and deferred updates;
- failures, rollback or compensating events;
- observed outcome and verification status.

Rollback не стирает историю. Он создаёт новый переход, который восстанавливает или компенсирует предыдущее состояние в пределах разрешённой политики.

## 6. Эволюция убеждений и знаний

Belief — версионируемое утверждение с domain, provenance, temporal validity, evidence, assumptions, uncertainty and confidence. Оно не тождественно факту наблюдения или проверенному доказательству.

При пересмотре:
1. исходная версия сохраняется;
2. фиксируется новое evidence или выявленная ошибка;
3. создаётся новая версия;
4. указывается, что именно изменилось;
5. прежняя версия связывается с новой как superseded, contradicted, narrowed, corrected or still plausible;
6. решения, зависевшие от старой версии, помечаются для impact review.

Позднее знание не подставляется в исторический snapshot так, будто оно было доступно в прошлом. Ретроспективная интерпретация хранится отдельной annotation.

## 7. Решения, намерения и обязательства

Разделять intention, plan, authorization, attempted operation, confirmed execution and observed outcome. История решения содержит alternatives, constraints, evidence-at-decision-time, uncertainty, policy version, authority and outcome.

Commitment содержит owner, trigger, due condition, dependencies, expiry/review condition, status and completion evidence. Незавершённое намерение не становится разрешением на действие. Unknown external outcome блокирует небезопасный повтор операции.

## 8. Перезапуск и восстановление

Recovery pipeline:
`identify → verify lineage → inspect snapshot → validate schema → reconcile events → check policy → revalidate dependencies → restore derived state → audit → resume`.

После перезапуска:
- проверяется identity reference и версия программных компонентов;
- валидируются snapshot integrity, schema compatibility and provenance;
- выявляются missing event ranges и incomplete components;
- сверяются pending operations и внешние side effects;
- заново проверяются permissions, policy and current environment;
- восстанавливается рабочая проекция из canonical sources;
- AL-543 checkpoint возобновляется только после revalidation.

Partial recovery должна быть объявлена явно. Недостающие записи нельзя достраивать правдоподобным текстом.

## 9. Ветвление и согласование состояний

Параллельные версии состояния получают branch identity, origin snapshot, scope, owner, assumptions, evidence and divergence point. Merge требует совместимости временных интервалов, schema, scope, authority and ownership.

Last-write-wins не является универсальной семантикой. Более новая версия не обязательно более достоверна. Неустранённые расхождения сохраняются и направляются через AL-544; согласование не стирает dissenting evidence.

## 10. История и нарратив

Нарратив — производное объяснительное представление. Он обязан указывать временной охват, источники, пропуски, уровень уверенности, unresolved contradictions и версию генерации. Нарратив не заменяет canonical memory, audit events или evidence. Связность рассказа не доказывает истинность, полноту или непрерывность реального опыта.

## 11. Будущие состояния и прогнозы

Прогноз хранится как projection: creation time, horizon, assumptions, evidence, confidence, scenario branch and expected observables. При наступлении срока он сопоставляется с наблюдаемым исходом. Прогноз не превращается в событие прошлого; неисполненный план не становится историческим фактом.

## 12. Интеграция с архитектурой IThink

- AL-538 остаётся владельцем canonical memory lifecycle.
- AL-528 остаётся владельцем learning governance.
- AL-535 — uncertainty and metacognition.
- AL-540 — reasoning artifacts.
- AL-541 — inquiry and experiments.
- AL-542 — goals and long-horizon plans.
- AL-543 — executive checkpoints and safe resume.
- AL-544 — error/conflict monitoring.
- AL-545 — cross-functional workspace and context integration.

AL-546 добавляет временную и state-lineage согласованность между этими владельцами; не создаёт вторую память, онтологию, World Model или отдельную когнитивную идентичность.

## 13. Наблюдаемость и качество непрерывности

Измерять отдельно: snapshot coverage, reconstruction completeness, temporal consistency, provenance retention, missing-event rate, identity drift, stale-state use, decision lineage completeness, commitment lifecycle completeness, recovery correctness, unresolved branch divergence and projection calibration.

Один агрегированный continuity score запрещён как единственная оценка: он может скрывать критические пробелы. Восстановление snapshot не доказывает фактическую точность содержимого; narrative coherence не является критерием истины.

## 14. Процедуры AL-546

**AL546.01 — Define continuity contract.** Определить непрерывность как прослеживаемую связь между versioned cognitive states, canonical history, principles, decisions and active commitments; не приписывать системе субъективное переживание.

**AL546.02 — Separate identity from mutable state.** Разделять стабильный system identity, governance rules, versioned capabilities, current beliefs, task state and runtime configuration.

**AL546.03 — Register identity root.** Хранить canonical identity reference, repository lineage, authority owner, creation provenance and integrity metadata без параллельной личности.

**AL546.04 — Version constitutional principles.** Версионировать устойчивые проектные принципы, их rationale, authority, effective interval, supersession and approval provenance.

**AL546.05 — Represent cognitive state snapshots.** Фиксировать snapshot с компонентами, версиями, временными границами, unresolved updates, validity and reconstruction references.

**AL546.06 — Record state transition events.** Каждый значимый переход оформлять событием с before/after references, cause, actor/function, evidence, timestamp semantics and authorization.

**AL546.07 — Distinguish event time and record time.** Разделять время фактического события, время наблюдения, время записи, время обработки и время подтверждения.

**AL546.08 — Maintain temporal relations.** Представлять before/after/during/overlap/contains/unknown relations с явной точностью и происхождением.

**AL546.09 — Preserve causal lineage.** Связывать изменения с доказанными причинными основаниями либо маркировать связь как candidate explanation.

**AL546.10 — Separate past facts from present beliefs.** Различать событие прошлого, актуальное убеждение о прошлом, текущее состояние и прогноз.

**AL546.11 — Represent validity intervals.** Задавать valid-time interval и transaction-time interval для изменяемых знаний и правил.

**AL546.12 — Track belief evolution.** Сохранять историю belief versions, evidence, confidence, domain, assumptions, supersession and unresolved alternatives.

**AL546.13 — Preserve superseded beliefs.** Не удалять прежние убеждения при обновлении; связывать их с новой версией и причиной изменения.

**AL546.14 — Track principle evolution.** Изменение принципа требует explicit proposal, authority, impact analysis, approval and effective date.

**AL546.15 — Maintain decision history.** Связывать решения с задачей, доступными данными, alternatives, constraints, uncertainty, rationale and outcome.

**AL546.16 — Distinguish intention and execution.** Разделять intention, plan, authorization, attempted operation, confirmed execution and observed outcome.

**AL546.17 — Maintain commitment lifecycle.** Учитывать owner, trigger, due condition, expiry, dependencies, completion evidence and cancellation reason.

**AL546.18 — Reconstruct interrupted context.** Восстанавливать task context из checkpoint и canonical references с повторной проверкой актуальности.

**AL546.19 — Resume after restart.** После перезапуска сверять identity, software/schema versions, snapshots, pending events, permissions and external operation status.

**AL546.20 — Detect discontinuity and corruption.** Выявлять missing event ranges, invalid signatures, broken lineage, incompatible schema, partial restore and clock anomalies.

**AL546.21 — Handle partial recovery.** Объявлять восстановление частичным и блокировать решения, требующие недоступной истории.

**AL546.22 — Preserve provenance through summarization.** Сводка обязана хранить source references, temporal coverage, omitted details, uncertainty and reconstruction route.

**AL546.23 — Distinguish memory from narrative.** Нарратив — производное представление истории; он не заменяет canonical event, evidence or memory records.

**AL546.24 — Reconcile autobiographical timeline.** Собирать хронологию из эпизодов с альтернативными датами, confidence and temporal constraints без выдуманного порядка.

**AL546.25 — Prevent retrospective rewriting.** Новые знания не переписывают задним числом содержание старого snapshot; создаётся annotation or new interpretation.

**AL546.26 — Track future projections.** Хранить прогнозы как projections с creation time, assumptions, horizon, confidence and later outcome comparison.

**AL546.27 — Compare predicted and observed trajectories.** Сопоставлять прогноз и фактическое состояние с учётом horizon, data coverage and uncertainty.

**AL546.28 — Maintain cross-session continuity.** Передавать canonical identity and state references между сессиями без предположения о полном контексте.

**AL546.29 — Validate imported context.** Проверять origin, integrity, authority, version and scope каждого восстановленного/imported artifact.

**AL546.30 — Handle concurrent state branches.** Сохранять конкурирующие ветви состояний и причины расхождения до явного reconciliation.

**AL546.31 — Merge compatible state branches.** Сливать ветви только при совместимых scope, versions, assumptions and ownership rules.

**AL546.32 — Preserve unresolved divergence.** Не выбирать одну версию только из-за новизны, частоты или удобства.

**AL546.33 — Apply retention and deletion policy.** Согласовывать историю с retention, privacy, deletion, legal hold and canonical memory lifecycle.

**AL546.34 — Support export and migration.** Экспортировать state lineage с schemas, checksums, timestamps, provenance and compatibility manifest.

**AL546.35 — Verify integrity and authenticity.** Проверять checksums/signatures where available; целостность не приравнивать к истинности содержимого.

**AL546.36 — Measure continuity quality.** Измерять reconstruction coverage, temporal consistency, provenance retention, unresolved divergence and recovery correctness.

**AL546.37 — Detect identity drift.** Сопоставлять текущие identity/governance references с approved baseline; содержательное изменение требует review.

**AL546.38 — Protect against identity confusion.** Не принимать импортированную роль, persona, prompt или narrative за canonical identity.

**AL546.39 — Separate system continuity from consciousness claims.** Документировать функциональную непрерывность без утверждения о субъективном опыте, selfhood or phenomenology.

**AL546.40 — Validate end-to-end continuity.** Проверять capture→version→persist→restart→restore→revalidate→resume→audit на controlled fixtures.

## 15. Научные основания и ограничения

Исследования когнитивных архитектур описывают различные способы представления памяти, промежуточных результатов и долговременных знаний; единой универсальной реализации памяти не установлено. Модели автобиографической памяти подчёркивают взаимодействие эпизодических записей, обобщённого знания и текущих целей. Исследования робототехнических моделей temporal/episodic self показывают инженерные подходы к временной организации опыта, но не доказывают феноменальное самосознание. Явное представление temporal relations полезно для рассуждения о событиях, а реконструктивная природа эпизодической памяти предупреждает против трактовки воспоминания как безошибочной записи. <Cite refs={["turn583564search0","turn583564search1","turn583564search3","turn583564search4","turn583564search13"]}/>

## 16. Ограничения реализации

AL-546 — L1 documentary specification. Документ не реализует persistent state engine, event store, temporal database, identity service, autobiographical narrative engine, autonomous recovery, self-modifying governance or background process. Не добавляются SQL migrations, GitHub Actions/CI workflows, отдельные агенты или новые canonical stores.

## 17. Нормативное правило

`ITHINK_NO_SIMPLIFICATION = TRUE`. Запрещено сокращать temporal semantics, provenance, version history, decision-time evidence, uncertainty, authority, unresolved branches, recovery gaps, pending side effects, deletion rules или reconstruction lineage. Любая краткая сводка обязана сохранять ссылки на полную запись и раскрывать omissions.
