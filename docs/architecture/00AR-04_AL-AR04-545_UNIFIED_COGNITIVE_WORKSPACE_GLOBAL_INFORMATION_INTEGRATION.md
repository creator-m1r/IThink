# AL-AR04-545 — Unified Cognitive Workspace, Global Information Integration and Cross-Functional Coordination

**Статус:** L1 — архитектурная спецификация; runtime implementation не заявляется.  
**Зависимость:** AL-AR04-544; base branch — `al-ar04-545-unified-cognitive-workspace-global-information-integration`.  
**Инвариант проекта:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

AL-545 задаёт единый логический механизм, через который специализированные когнитивные функции обмениваются результатами, выбирают сведения для совместного использования, связывают локальные результаты с общей задачей и сохраняют согласованность контекста во времени.

Это не новый агент и не новый центр принятия решений. Это контракт интеграции и координации. Специализированные функции могут выполнять локальную работу параллельно; workspace предоставляет выбранную информацию другим функциям в пределах полномочий, целей и доступной ёмкости.

## 2. Главная архитектурная гипотеза

Механизм общего рабочего пространства полезен как инженерная модель интеграции: специализированные источники знаний могут публиковать результаты в общей структуре, а другие функции — выбирать, читать и дополнять их. Blackboard systems и Global Workspace Theory описывают родственные, но не тождественные архитектурные идеи. В AL-545 они используются как проектные аналоги обмена и глобальной доступности информации, а не как доказательство сознания. <Cite refs={["turn936479search5","turn936479search0","turn936479search6","turn936479search9"]}/>

**Global availability ≠ copying everything everywhere.** Общее рабочее пространство ограничено ёмкостью и политиками доступа. В него попадает информация, необходимая другим функциям для текущей задачи, контроля, безопасности или согласования зависимостей.

## 3. Различение терминов

- **Local processing:** специализированная функция обрабатывает данные в своей области.
- **Publication:** producer публикует событие или ссылку на результат.
- **Selection:** workspace определяет релевантность и допустимость распространения.
- **Broadcast:** выбранное содержимое становится доступно разрешённым consumers.
- **Delivery:** сообщение доставлено получателю.
- **Acknowledgement:** получатель подтвердил получение.
- **Processing:** получатель выполнил обработку.
- **Integration:** результат связан с текущим task context.
- **Acceptance:** потребитель явно принял содержимое для конкретного применения.
- **Canonical update:** изменение исходного объекта у его владельца по отдельному контракту.

Эти состояния не взаимозаменяемы. Доставка не означает понимание, обработка не означает согласие, доступность не означает истинность, а broadcast не означает разрешение на действие.

## 4. Каноническое владение и единая идентичность

AL-545 не создаёт собственные сущности и реестры истины. Он связывает canonical references и производные рабочие проекции.

- AL-512/513: происхождение, качество и проверка evidence.
- AL-528: learning candidates и governance обучения.
- AL-535: неопределённость и метакогнитивные оценки.
- AL-538: canonical memory lifecycle.
- AL-540: reasoning и synthesis.
- AL-541: inquiry и эксперимент.
- AL-542: цели и long-horizon planning.
- AL-543: исполнительный контроль, focus и task handoff.
- AL-544: мониторинг ошибок и конфликтов.

Каждая запись имеет owner, version, scope и provenance. Workspace может хранить временную ссылку, индекс, snapshot или derived view, но не становится вторым владельцем данных.

## 5. Контракт события

Минимальный envelope:
- event_id, event_type, schema_version;
- producer_id, canonical_owner, canonical_reference;
- scope (task, domain, user/session, environment);
- source_time, processing_time, causal references;
- status (complete, partial, provisional, unknown, invalidated);
- payload type/reference, units and representation metadata;
- provenance and trust labels;
- confidence/uncertainty when applicable;
- dependencies, validity window, expiry/invalidation conditions;
- sensitivity, purpose limitation, recipient policy;
- transformation lineage and idempotency key.

Необязательные поля остаются отсутствующими, а не заполняются выдуманными значениями. Семантика каждого поля определяется версией схемы. Unknown не приравнивается к false, null или пустому множеству без явного контракта.

## 6. Отбор и глобальная доступность

Селекция учитывает:
- связь с текущей canonical goal/task;
- relevance и ожидаемую пользу для downstream functions;
- urgency и deadline;
- novelty как один из сигналов, но не самостоятельное доказательство важности;
- uncertainty и конфликт;
- safety, privacy и policy impact;
- dependency readiness;
- стоимость доставки, обработки и хранения;
- capacity и текущую нагрузку.

Selection rationale сохраняется. Критически важные события имеют явные delivery routes. Приоритет не отменяет permissions, purpose limitation или запрет внешних действий.

## 7. Модель доставки и подтверждения

Lifecycle события включает published, selected, authorized, queued, delivered, acknowledged, processing, integrated, rejected, expired, superseded, invalidated и revoked. Не все переходы обязательны; каждая ветка имеет определённые условия.

Повторная доставка использует idempotency contract. Duplicate detection сохраняет ссылку на исходное событие. Out-of-order arrival обрабатывается через causal references и temporal semantics, а не только по времени поступления.

## 8. Согласование контекста и времени

Task context строится как ограниченная версия ссылочной проекции:
- canonical goal and task;
- relevant evidence and memory references;
- local results and their statuses;
- active assumptions and unresolved questions;
- dependencies and readiness;
- current policy and authorization context;
- findings from AL-544;
- focus/checkpoint references from AL-543;
- snapshot boundary and validity window.

Время события, время обработки, порядок поступления и причинный порядок различаются. Snapshot сообщает consistency level и pending updates. Derived view не объявляется полной или окончательной картиной мира.

## 9. Разрешение конфликтов и обновлений

При несовместимых результатах workspace:
1. сохраняет обе версии и их происхождение;
2. проверяет canonical owner, schema version и scope;
3. выявляет temporal mismatch и stale references;
4. фиксирует affected consumers and dependencies;
5. передаёт содержательный конфликт в AL-544;
6. удерживает unresolved status до проверки;
7. обновляет derived view только по разрешённому правилу.

Last-write-wins не применяется к семантически значимым данным без явного owner policy. Агрегация не должна скрывать dissenting evidence или превращать гипотезу в факт.

## 10. Ограничения ёмкости, нагрузка и отказоустойчивость

Workspace имеет ограниченный active working set. Eviction удаляет только временную доступность, но не canonical memory. Очереди и fan-out ограничиваются. Backpressure, deferral, retry, dead-letter, shedding и recovery имеют явные пределы и audit events.

При отказе функции система объявляет неполноту контекста и не симулирует отсутствующий результат. После восстановления проверяются версии, invalidation, expiry и зависимости перед возобновлением.

## 11. Безопасность и полномочия

Каждый маршрут проверяет identity получателя, permissions, sensitivity, purpose, scope и policy version. Untrusted/adversarial content сохраняет маркировку после преобразований. Revocation распространяется на downstream working views.

Общая доступность не создаёт прав на изменение данных, запуск инструмента, внешнюю коммуникацию или физическое воздействие. Для этих операций существует отдельная authority path. Human approval не предполагается автоматически.

## 12. Интеграция с исполнительным контролем

Передача между когнитивными функциями связывается с AL-543. Handoff включает checkpoint reference, current task state, unresolved dependencies, snapshot version и revalidation requirements. Возобновление после interruption требует проверки свежести данных и полномочий.

## 13. Наблюдаемость и оценка качества

Измеряются delivery/processing/integration latency, freshness, provenance completeness, schema compatibility, consumer coverage, stale reference rate, duplicate/replay rate, context loss, conflict propagation latency, missed critical events, false broadcasts, snapshot reconstruction completeness, backpressure and recovery behavior.

Каждая метрика имеет denominator, time window, definition version, sample scope и limitations. Ack rate не равен usefulness; coverage не равна comprehension; latency не оптимизируется ценой безопасности.

## 14. Процедуры AL-545

**AL545.01 — Define shared-workspace contract.** Определить единственный логический контракт обмена между когнитивными функциями без создания второй памяти или параллельной онтологии.

**AL545.02 — Register canonical function interfaces.** Регистрировать producer/consumer interfaces, версии схем, владельцев, capabilities, ограничения и canonical references.

**AL545.03 — Normalize message envelopes.** Приводить события и результаты к envelope с identity, type, scope, provenance, time, version, confidence, dependencies and access policy.

**AL545.04 — Preserve native representations.** Сохранять исходные типы и специализированные структуры; нормализация не должна уничтожать доменную семантику.

**AL545.05 — Publish local results.** Разрешать функции публиковать завершённые, частичные, предварительные и неопределённые результаты с явным статусом.

**AL545.06 — Select globally relevant contents.** Отбирать сведения для общего доступа по relevance, urgency, goal linkage, novelty, uncertainty, risk and dependency impact.

**AL545.07 — Maintain workspace capacity.** Управлять ограниченным рабочим набором, не приравнивая global availability к копированию всей памяти всем функциям.

**AL545.08 — Broadcast selected content.** Делать выбранный content доступным уполномоченным потребителям с provenance, validity and revocation semantics.

**AL545.09 — Route targeted information.** Передавать чувствительные или узкоспециализированные данные только необходимым функциям по least-privilege маршруту.

**AL545.10 — Track consumption and acknowledgement.** Фиксировать delivery, acknowledgement, processing, rejection, timeout and supersession как разные состояния.

**AL545.11 — Integrate cross-functional context.** Формировать согласованный task context из канонических ссылок на цели, память, evidence, планы, наблюдения и findings.

**AL545.12 — Resolve reference identity.** Сопоставлять ссылки на один объект через canonical identity, не создавая дубликаты сущностей при разных представлениях.

**AL545.13 — Reconcile temporal versions.** Сопоставлять актуальность, временные версии и причинный порядок данных; не смешивать snapshot и live state.

**AL545.14 — Preserve context boundaries.** Сохранять domain, task, user, environment, session and authority boundaries при совместном использовании сведений.

**AL545.15 — Detect cross-functional inconsistency.** Передавать обнаруженные расхождения AL-544 с точными ссылками, не разрешая конфликт скрытым перезаписыванием.

**AL545.16 — Coordinate parallel contributions.** Собирать параллельные локальные результаты в единый task context с owner, status, dependency and evidence.

**AL545.17 — Manage dependency readiness.** Определять, какие результаты готовы, частичны, устарели, заблокированы или ждут prerequisite.

**AL545.18 — Prevent stale broadcast.** Отзывать или помечать устаревшие сообщения после invalidation, version change, expiry or policy change.

**AL545.19 — Maintain event ordering semantics.** Различать causal order, event time, processing time and arrival order; не полагаться на один timestamp.

**AL545.20 — Handle duplicate and replayed events.** Обеспечивать idempotent ingestion и детектировать дубликаты/повторные доставки без потери audit trail.

**AL545.21 — Apply backpressure and overload policy.** Управлять очередями, приоритетами, shedding, deferral и bounded concurrency без потери safety-critical signals.

**AL545.22 — Support interruption-safe handoff.** Передавать checkpoint и task ownership в AL-543, сохраняя актуальные ссылки и условия возобновления.

**AL545.23 — Coordinate memory access.** Обращаться к AL-538 как к canonical memory lifecycle; workspace хранит ссылки и временные рабочие представления, а не вторую память.

**AL545.24 — Coordinate evidence access.** Обращаться к AL-512/513 для происхождения и проверки evidence; не повышать статус evidence при broadcast.

**AL545.25 — Coordinate reasoning and synthesis.** Предоставлять AL-540 и другим функциям совместимый контекст, сохраняя distinctions между фактами, гипотезами и выводами.

**AL545.26 — Coordinate inquiry and experimentation.** Передавать AL-541 цели исследования, наблюдения, экспериментальные результаты и unresolved questions с provenance.

**AL545.27 — Coordinate goals and executive control.** Согласовывать AL-542 цели и AL-543 фокус/переключения через canonical references и authority boundaries.

**AL545.28 — Coordinate error and conflict monitoring.** Публиковать findings AL-544 как события и ссылки; не превращать их в подтверждённые истины без проверки.

**AL545.29 — Enforce access and disclosure policy.** Проверять permissions, purpose limitation, sensitivity, user scope and recipient eligibility перед каждым распространением.

**AL545.30 — Provide consistent snapshots.** Создавать versioned workspace snapshots с явным consistency level и списком unresolved updates.

**AL545.31 — Detect integration gaps.** Обнаруживать отсутствующие интерфейсы, неответивших потребителей, необработанные события и неразрешённые зависимости.

**AL545.32 — Support graceful degradation.** При недоступности функции явно снижать полноту контекста и запрещать выводы, требующие отсутствующих данных.

**AL545.33 — Preserve audit and lineage.** Связывать source event, transformations, routing decisions, consumers, acknowledgements and downstream artifacts.

**AL545.34 — Measure integration quality.** Измерять coverage, latency, freshness, delivery reliability, conflict propagation, context loss and coordination overhead.

**AL545.35 — Prevent broadcast-induced authority escalation.** Не позволять доступности данных создавать новые права, approvals, tool capabilities or external-action permissions.

**AL545.36 — Prevent global context contamination.** Изолировать untrusted, speculative, adversarial or irrelevant content; сохранять trust labels and provenance.

**AL545.37 — Reconcile competing workspace updates.** Разрешать конкуренцию обновлений через version/owner/policy rules, а не last-write-wins без проверки.

**AL545.38 — Maintain bounded global state.** Поддерживать актуальную рабочую проекцию как derived view с reproducible reconstruction, а не как самостоятельную истину.

**AL545.39 — Review interface evolution.** Проверять backward compatibility, migration mapping, consumer impact and deprecation before interface changes.

**AL545.40 — Validate end-to-end cognitive coordination.** Проверять полный путь publish→select→route→consume→integrate→invalidate с аудитом и failure recovery.

## 15. Readiness и проверка сквозного взаимодействия

Проверяется полный путь: publish → select → authorize → route → deliver → acknowledge → consume → integrate → invalidate/revoke → reconstruct. На каждом этапе должны быть наблюдаемы identity, schema, provenance, versions, status and policy decision.

## 16. Научные ограничения

Global Workspace Theory и Global Neuronal Workspace относятся к теориям сознательного доступа и его нейрокогнитивным коррелятам. Инженерное использование терминов workspace, broadcast и global availability не утверждает наличие субъективного опыта у программной системы. Исследования рабочей памяти и cognitive architectures дают гипотезы о capacity, binding and coordination, но не предписывают универсальные численные параметры программной реализации. <Cite refs={["turn936479search3","turn936479search2","turn936479search8","turn936479search10","turn936479search11"]}/>

## 17. Ограничения реализации

AL-545 — L1 specification. Документ не реализует message broker, event bus, shared memory service, distributed transaction manager, scheduler, access-control runtime, persistent event store или autonomous coordination engine. Нет SQL migrations, GitHub Actions/CI workflows, отдельного агента, второй памяти или второго World Model.

## 18. Нормативное правило

`ITHINK_NO_SIMPLIFICATION = TRUE`. Запрещено сокращать provenance, scope, owner, schema versions, temporal semantics, access policy, consumer states, dependencies, conflicting contributions, unresolved updates, snapshot boundary, failure history или reconstruction lineage. Любое краткое представление обязано ссылаться на полный контекст и версию исходной записи.
