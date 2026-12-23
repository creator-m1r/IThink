# AL-AR04-567 — Unified Knowledge Consolidation, Long-Term Memory Formation and Scientific Knowledge Evolution

**Статус:** L1 — архитектурная спецификация. **Зависимость:** AL-566 → AL-565 → AL-564 → AL-563 → AL-562 → AL-561 → AL-560. **Правило:** сокращать и упрощать запрещено.

## 1. Назначение

AL-567 определяет, как единый цифровой мозг превращает проверенные свидетельства, эпизоды, понятия, причинные модели, правила, процедуры и научные выводы в согласованную долговременную память, не уничтожая первичные данные, контекст, альтернативы, неопределённость и историю изменений.

Это не просто суммирование знаний и не механизм автоматического запоминания всего подряд. Это контролируемая система управления жизненным циклом знаний: поступление кандидатов → нормализация → разрешение идентичности → сопоставление контекстов → проверка доказательств → абстракция → размещение по уровням памяти → предложение консолидации → одобрение владельца → атомарная запись → аудит и последующая ревизия.

Нейрокогнитивные исследования консолидации и схем показывают полезность структурирования знаний для интеграции нового опыта, но также риск чрезмерной подгонки нового опыта под существующую схему и образования ложных воспоминаний. Поэтому AL-567 разделяет эпизодическую запись и семантическое обобщение, сохраняет контрпримеры и требует пластичности схем. Это архитектурная аналогия, а не утверждение о буквальном воспроизведении биологии. [Research 155, refs 1–3]

Исследования динамических knowledge graphs подчёркивают важность provenance, temporal versioning, истории изменений и явного представления конфликтующих утверждений. AL-567 использует эти идеи как инженерные требования к долговременной памяти. [Research 155, refs 4–9]

## 2. Основные положения

1. **Acquisition ≠ consolidation:** получение информации не означает её автоматического включения в каноническую память.
2. **Episode ≠ semantic rule:** единичный случай не становится общим законом.
3. **Summary ≠ source:** сжатое представление — производный объект, а не замена первичного знания.
4. **Identity ≠ label:** одинаковые названия не доказывают идентичность сущностей.
5. **Similarity ≠ equivalence:** семантическая близость не разрешает слияние.
6. **Cross-domain analogy ≠ transferred fact:** аналогия создаёт гипотезу соответствия, требующую проверки в целевой области.
7. **Evidence precedes certification:** кандидат на каноническое знание должен ссылаться на AL-566 assessment или на явно допустимую для домена форму доказательства.
8. **Scope survives compression:** условия, единицы, популяции, временные границы, исключения и предпосылки сохраняются.
9. **Contradictions remain addressable:** несовместимые утверждения не стираются ради единого графа.
10. **Forgetting is proposal, not deletion:** система может предложить архивирование, демоцию или устаревание, но не уничтожает историю и уникальные свидетельства.
11. **Temporal reconstruction:** можно восстановить не только текущее знание, но и состояние знания на заданную дату.
12. **Canonical owner is authoritative for writes:** ни один когнитивный модуль не меняет каноническую память самостоятельно.
13. **Atomicity and rollback:** одобренное изменение фиксируется атомарно, версионируется и имеет план восстановления.
14. **Retrieval-first is a valid design:** быстро меняющаяся или неопределённая информация может оставаться во внешнем источнике с проверяемым указателем.
15. **No universal memory score:** частота использования, новизна, уверенность, полезность, редкость и стоимость хранения — разные измерения.
16. **Stability and plasticity:** подтверждённые структуры должны быть устойчивы, но не защищены от опровержения.
17. **Memory is governed data:** приватность, лицензии, согласие, доступ и сроки хранения распространяются на производные представления.
18. **Human-readable audit:** любое решение консолидации объяснимо человеку.

## 3. Модель памяти

### 3.1 Типы объектов

- SourceArtifact: исходный документ, набор данных, запись, сообщение, изображение, код, измерение или внешний ресурс.
- EvidenceObject: нормализованное свидетельство с AL-566 provenance и assessment linkage.
- Episode: ограниченное событие/наблюдение с субъектом, временем, местом, контекстом, ходом событий и источниками.
- Entity: идентифицируемый объект, лицо, организация, устройство, место, материал, система или абстрактный объект.
- Concept: понятие с определением, областью, примерами, контрпримерами, синонимами и историей.
- Assertion: утверждение с субъектом, предикатом, объектом, модальностью, областью, временем, доказательствами и статусом.
- Relation: типизированная связь, не сводимая к обычному ребру без семантики.
- Rule: формальное условие/следствие с областью, исключениями, приоритетом и доказательной основой.
- Mechanism: компоненты, действия, организация, потоки, ограничения и причинные связи.
- Procedure: упорядоченные шаги, предусловия, инварианты, постусловия, отказные состояния и восстановление.
- ScientificPrinciple: обобщение с областью действия, механизмом, условиями, исключениями и путями опровержения.
- Model: формальная или концептуальная модель с переменными, предпосылками, параметрами, ограничениями и версией.
- MemoryDerivative: summary, index, abstraction, normalized view или экспорт, всегда с обратной ссылкой на источник.

### 3.2 Уровни памяти

- WORKING: временный контекст текущего решения с коротким жизненным циклом.
- EPISODIC: подробные записи конкретных событий и наблюдений.
- SEMANTIC: подтверждённые понятия, отношения, правила, модели и принципы.
- PROCEDURAL: валидированные алгоритмы и навыки с условиями применения.
- ARCHIVAL: неактивные, исторические, устаревшие или редко используемые записи, которые необходимо сохранять.
- ACTIVE_REVIEW: кандидаты, противоречия и объекты, ожидающие оценки/решения.
- RETRIEVAL_FIRST: указатели на внешние источники с provenance, access policy, freshness и проверкой доступности.

Уровень хранения — операционное свойство, не показатель истинности. Архивная запись может быть важным историческим свидетельством; часто используемый кандидат не становится каноническим только из-за частоты.

## 4. Жизненный цикл знания

INGESTED → NORMALIZED → IDENTITY_RESOLVED или IDENTITY_UNRESOLVED → CONTEXTUALIZED → EVIDENCE_LINKED → APPRAISED → CONSOLIDATION_CANDIDATE → OWNER_REVIEW → APPROVED / REJECTED / DEFERRED → ATOMIC_COMMIT → POST_COMMIT_VERIFIED → ACTIVE / ARCHIVED / SUPERSEDED.

Дополнительные состояния: CONFLICTED, INSUFFICIENT_EVIDENCE, REQUIRES_DOMAIN_REVIEW, RETRIEVAL_ONLY, RESTRICTED, EXPIRED_REVIEW, ROLLBACK_REQUIRED.

Переходы имеют явные preconditions, actor, method version, timestamps, rationale и audit event. Нельзя перескочить из INGESTED в ACTIVE канонической семантической памяти.

## 5. Разделение эпизодической и семантической памяти

Эпизод хранит конкретное событие и исходные детали. Семантическая запись хранит обобщённое утверждение. Между ними существует отношение ABSTRACTED_FROM, но не уничтожение исходных эпизодов.

Абстракция должна хранить:
- набор эпизодов-источников и их версии;
- критерий включения и исключения;
- покрытие контекстов, популяций, условий и времени;
- найденные общие свойства;
- исключения и контрпримеры;
- альтернативные объяснения;
- оценку неопределённости;
- пределы генерализации;
- метод абстракции и его версию;
- независимую проверку;
- статус владельца.

Один эпизод может быть важен как единичный факт, но не достаточен для общей закономерности. Обобщение с потерей исключений и условий считается дефектным.

## 6. Разрешение идентичности и семантическое выравнивание

Система сравнивает идентификаторы, определения, контекст, временную действительность, атрибуты, отношения, единицы и происхождение. Возможные решения: SAME_ENTITY, DISTINCT_ENTITY, ALIAS_OF, HOMONYM_OF, RELATED_BUT_DISTINCT, CONTEXTUAL_EQUIVALENCE, UNRESOLVED.

Для понятий допускаются разные определения в разных дисциплинах и исторических периодах. Выравнивание создаёт mapping с типом EXACT, BROADER, NARROWER, OVERLAPPING, RELATED, ANALOGOUS или INCOMPATIBLE. Ни одно mapping не переписывает оригинальные термины и не объявляет эквивалентность автоматически.

## 7. Консолидация и сжатие без потери истории

Система может строить summaries, иерархии, словари, индексы, тематические профили и procedural abstractions. Каждый производный объект содержит:
- источники и ревизии;
- fidelity target (exact, semantic, query-oriented);
- известные omissions;
- возможные искажения;
- сохранённые числа, единицы и условия;
- ссылки на исключения;
- тесты реконструкции/ответов;
- дату и метод генерации.

Канонический первичный объект не заменяется производным summary. При конфликте summary и источника приоритет имеет проверяемый исходный объект; summary помечается stale или invalidated и перестраивается.

## 8. Политика забывания и демоции

Разрешены только обратимые предложения: ARCHIVE, DEMOTE, SUPERSEDE, MARK_OBSOLETE, MOVE_TO_RETRIEVAL_FIRST, REBUILD_DERIVATIVE, REQUEST_REVIEW. Физическое удаление регулируется отдельными политиками privacy, consent, licensing и legal retention, а не алгоритмом забывания.

Оценка retention не может быть одним числом. Отдельно рассматриваются доказательная уникальность, научная/историческая ценность, safety criticality, стабильность, скорость устаревания, частота запросов, retrieval cost, storage cost, privacy/license obligations, зависимости downstream и восстановимость из источника.

Низкая частота обращения не является достаточным основанием для демоции. Неизвестная восстановимость требует сохранения. Отзыв научного источника может снизить статус утверждения, но не уничтожает факт, что ранее такой источник существовал и повлиял на историю знания.

## 9. Версионирование и временная реконструкция

Каждое каноническое изменение создаёт новую ревизию. Хранятся:
- valid/effective time — когда утверждение считается применимым;
- transaction/commit time — когда изменение записано;
- observed/acquired time — когда информация получена;
- source publication time — когда опубликован источник;
- assessment cutoff — на какой момент оценены свидетельства.

Поддерживаются запросы: что система считала обоснованным на дату T, какие данные были доступны, какие права и ограничения действовали, какая версия правила породила вывод. Исправления и retractions не переписывают прошлое: они добавляют новую запись и изменяют текущую оценку зависимых утверждений.

## 10. Модель консолидационного предложения

ConsolidationProposal включает:
- proposal_id, owner_id, created_by, policy_version;
- candidate_ids и exact source revisions;
- target canonical objects and revisions;
- operation type: CREATE, LINK, MERGE, SPLIT, ABSTRACT, RECLASSIFY, SUPERSEDE, ARCHIVE, DEMOTE, RETRIEVAL_ONLY;
- before_snapshot, proposed_after_snapshot, semantic diff;
- evidence package and AL-566 certificate refs;
- scope, assumptions, uncertainty, exceptions, contradiction links;
- affected dependency graph;
- storage/retrieval impact;
- safety/privacy/licensing impact;
- simulation results and regression query set;
- rollback plan and integrity hashes;
- review requirements and owner decision.

Одобрение относится к конкретной версии proposal и не переносится автоматически на изменённый diff. Любое изменение после approval аннулирует approval и требует нового review.

## 11. Атомарная запись и восстановление

Перед commit система проверяет: owner authorization; неизменность proposal revision; разрешимость source/evidence references; совместимость схем; уникальность идентификаторов; ограничения отношений; сохранность scope и provenance; отсутствие запрещённого merge/destructive operation; признание dependency impact; наличие snapshot и rollback artifact.

Запись должна быть атомарной: либо весь change set применён, либо каноническое состояние остаётся прежним. Rollback — отдельное новое событие/ревизия с причиной; история не удаляется. После commit выполняется read-back, integrity validation и регрессионная проверка заявленного набора запросов.

## 12. Память как эволюционирующая модель мира

AL-567 соединяет AL-563 (понятия и иерархии), AL-564 (причинные графы и механизмы), AL-565 (планы получения свидетельств), AL-566 (оценка свидетельств), AL-562 (противоречия и ревизия знаний), AL-560/561 (когнитивные циклы и самокоррекция).

Интеграция не означает единую неразличимую таблицу. Сущности, утверждения, эпизоды, доказательства, модели, правила, процедуры, гипотезы и решения остаются типизированными объектами с явными отношениями и владельцами. Единая модель мира — согласованная сеть связанных представлений, а не потеря семантических различий.

## 13. Алгоритм консолидации

1. Получить входной пакет от утверждённого источника/владельца.
2. Зафиксировать исходный идентификатор/версию и provenance.
3. Создать candidate objects без canonical writes.
4. Нормализовать типы, единицы, термины и временные поля, сохранив оригинал.
5. Разрешить идентичность сущностей; unresolved оставить unresolved.
6. Сопоставить определения, отношения, scope и контексты.
7. Найти дубликаты, зависимости и конфликты.
8. Привязать evidence assessment AL-566 и уровень подтверждения.
9. Определить, подходит ли semantic consolidation или retrieval-first.
10. Если строится abstraction — выбрать source episodes, критерии, контрпримеры и метод.
11. Рассчитать loss ledger и проверить реконструкцию.
12. Разместить объект в candidate tier и предложить memory tier.
13. Построить before/after graph и dependency impact.
14. Симулировать representative queries и regression cases.
15. Проверить privacy, licensing, retention и safety.
16. Сформировать proposal и rollback plan.
17. Получить explicit approval canonical owner.
18. Проверить, что approval относится к неизменённой ревизии proposal.
19. Выполнить atomic commit или не менять каноническую память.
20. Проверить read-back, provenance, consistency и retrieval.
21. Записать audit trail, owner decision и следующую review date.
22. При отказе сохранить rationale и candidate history без канонической записи.

## 14. Сорок процедур AL567.01–AL567.40

### AL567.01 — Knowledge candidate intake

Accept candidate assertions, concepts, relations, rules, episodes, observations and models from approved upstream handoffs; preserve exact source package and revision.

### AL567.02 — Candidate normalization and typed representation

Normalize candidate objects into explicit types without erasing original wording, units, context, uncertainty, source language or extraction confidence.

### AL567.03 — Identity resolution and entity reconciliation

Determine whether incoming entities are existing entities, distinct entities, aliases, homonyms or unresolved candidates; preserve competing identity hypotheses.

### AL567.04 — Concept and relation alignment

Align concepts and relations across vocabularies and disciplines through explicit mappings, scope, definitions, examples and counterexamples.

### AL567.05 — Duplicate and near-duplicate detection

Detect exact duplicates, paraphrases, shared-source derivatives and similar assertions without collapsing distinct scope or provenance.

### AL567.06 — Context and scope preservation

Attach domain, population, place, time, conditions, assumptions, units, perspective and applicability boundaries to every consolidated assertion.

### AL567.07 — Evidence-backed assertion packaging

Bind each candidate assertion to AL-566 assessment, evidence graph snapshot, certainty profile, provenance and unresolved objections.

### AL567.08 — Conflict-aware consolidation

Combine compatible assertions while retaining contradiction branches, incompatible definitions, competing hypotheses and dissenting evidence.

### AL567.09 — Knowledge schema mapping

Map candidate objects to versioned entity, relation, event, rule, mechanism, causal model, procedure and principle schemas.

### AL567.10 — Hierarchical concept placement

Place concepts in taxonomic, part-whole, functional, causal, temporal and spatial hierarchies without treating these relation types as interchangeable.

### AL567.11 — Cross-domain analogy management

Represent analogies as typed correspondences with mapping limits; prevent transfer of target-domain facts from source-domain similarity alone.

### AL567.12 — Episode-to-semantic abstraction

Derive generalized knowledge from multiple episodes while retaining episode identifiers, exceptions, source observations and counterexamples.

### AL567.13 — Semantic and episodic memory coordination

Maintain linked but distinct semantic summaries and detailed episodic records; allow semantic retrieval to trace back to source episodes.

### AL567.14 — Procedural knowledge consolidation

Convert validated action sequences, preconditions, invariants, failure conditions and recovery paths into versioned procedural knowledge candidates.

### AL567.15 — Rule and mechanism consolidation

Consolidate rules and mechanisms only when scope, evidence, causal assumptions, exceptions and falsification conditions remain explicit.

### AL567.16 — Knowledge compression with loss accounting

Create summaries, indexes and abstractions as reversible derivatives; record omitted details, distortion risks and links to complete source records.

### AL567.17 — Memory tier placement

Assign objects to archival, episodic, working, semantic, procedural, active-review or retrieval-first tiers using declared policies and access patterns.

### AL567.18 — Retention and archival policy evaluation

Evaluate retention by epistemic value, legal obligations, safety, provenance, uniqueness, utility and review policy; never equate low access frequency with dispensability.

### AL567.19 — Retrieval-first versus consolidation decision

Choose full object, compact index, source pointer or retrieval policy based on stability, uncertainty, update rate and cost.

### AL567.20 — Knowledge freshness and drift detection

Detect temporal decay, changing standards, superseded models, environmental shifts, outdated measurements and changed entity relations.

### AL567.21 — Memory revision and version graph

Represent each revision as an immutable version with parentage, change rationale, author, evidence delta, owner approval and effective scope.

### AL567.22 — Temporal knowledge state reconstruction

Reconstruct what the system knew, believed, could access and was authorized to use at any historical time.

### AL567.23 — Consolidation priority and resource scheduling

Rank candidate work using evidence quality, expected reuse, uncertainty reduction, safety impact, redundancy, storage cost and review burden.

### AL567.24 — Forgetting, demotion and deprecation proposals

Generate reversible proposals to archive, demote, supersede or mark obsolete; never erase unique evidence based solely on a score.

### AL567.25 — Memory interference and collision analysis

Detect contradictory aliases, overloaded concepts, incompatible rules, retrieval collisions and context leakage between similar memories.

### AL567.26 — Stability-plasticity governance

Balance retention of validated knowledge with adaptation to new evidence through explicit thresholds, staging, rollback and review.

### AL567.27 — Knowledge gap and orphan detection

Find unsupported assertions, isolated concepts, missing relations, broken provenance, unresolved references and unlinked evidence packages.

### AL567.28 — Cross-domain synthesis and discovery

Generate candidate cross-domain structures from aligned concepts while preserving source/target boundaries and requiring independent target-domain validation.

### AL567.29 — Memory retrieval index generation

Generate lexical, symbolic, relational, temporal, causal and procedural indexes as rebuildable projections of canonical records.

### AL567.30 — Consolidation simulation and impact analysis

Simulate proposed merge, abstraction, demotion or schema migration against representative queries and downstream reasoning before approval.

### AL567.31 — Canonical memory change proposal

Prepare transaction-like proposals with before/after state, affected dependencies, evidence basis, scope, risks and rollback plan.

### AL567.32 — Owner approval and authorization gate

Require the designated canonical owner to approve, reject, defer or request revision; authorization is distinct from candidate quality.

### AL567.33 — Atomic commit and rollback protocol

Apply an approved change as an atomic, versioned transaction with preconditions, conflict detection, integrity checks and rollback capability.

### AL567.34 — Post-consolidation consistency verification

Verify referential integrity, schema validity, provenance completeness, scope preservation, contradiction links and retrieval behavior after approval.

### AL567.35 — Memory access, privacy and licensing governance

Apply access controls, retention limits, consent, data minimization, licensing and compartment boundaries to memory objects and derivatives.

### AL567.36 — Knowledge export and portability

Export a portable knowledge package with schemas, identifiers, provenance, version history, semantic mappings, evidence links and integrity manifests.

### AL567.37 — Memory health and quality monitoring

Monitor completeness, consistency, freshness, provenance coverage, retrieval quality, duplication, orphan rates and unresolved contradiction load.

### AL567.38 — Consolidation audit and explanation

Explain why an object was retained, abstracted, linked, demoted, archived or proposed for canonical integration.

### AL567.39 — Long-term evolution and policy governance

Version consolidation policies, measure unintended effects, evaluate policy drift and require owner review for policy changes.

### AL567.40 — Recovery, migration and disaster reconstruction

Restore a memory state from immutable snapshots and event history, verify hashes and schema compatibility, and document unrecoverable gaps.

## 15. Выходные артефакты

MemoryObject, EpisodeRecord, SemanticAssertion, ConceptRecord, EntityIdentityDecision, ContextualMapping, AbstractionRecord, LossLedger, MemoryTierAssignment, RetentionProposal, KnowledgeVersionGraph, TemporalSnapshot, ContradictionLink, ConsolidationProposal, DependencyImpactReport, ConsolidationSimulationReport, OwnerApprovalRecord, AtomicCommitReceipt, RollbackRecord, PostCommitIntegrityReport, MemoryHealthReport, PortableKnowledgePackage.

Каждый артефакт имеет тип, стабильный ID, revision, source/provenance, owner, context, status, timestamps, access policy и schema version.

## 16. Критерии завершённости

AL-567 спецификационно завершён, когда каждый новый объект может пройти путь от источника до кандидата и владельческого решения; эпизоды отделены от обобщений; сжатие имеет loss accounting; противоречия и альтернативы сохраняются; версия памяти восстанавливается на историческую дату; предложение изменения моделирует downstream impact; каноническая запись атомарна и обратима; retrieval индексы перестраиваемы; приватность и лицензии наследуются; все решения объяснимы и аудируемы.

## 17. Граница реализации

L1 documentary specification only. Здесь не заявляются работающая долговременная память, SQL schema/migrations, алгоритм entity resolution, memory consolidation engine, vector index, temporal database, автоматическая абстракция, реальный rollback или исполненные runtime tests. Все сценарии проверки имеют статус NOT_STARTED. GitHub Actions/CI workflow не добавлять.
