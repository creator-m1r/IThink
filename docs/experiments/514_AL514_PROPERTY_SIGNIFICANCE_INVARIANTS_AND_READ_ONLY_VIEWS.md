# AL-514 — Property Significance Invariants and Read-Only Views

**Scope:** 100 unique invariants in 10 groups and 8 read-only projections.  
**Status:** documentary contract; no runtime validation claimed.

## Purpose

These invariants constrain task- and context-scoped assessment of property significance. They do not define a universal property ranking, decision policy, causal model, context model, ontology or resource scheduler.

## 1. Scope and context

**INV514-001** — Значимость свойства всегда относится к явному task/decision scope и не является глобальным атрибутом объекта.

**INV514-002** — Каждый assessment фиксирует exact task contract revision.

**INV514-003** — Каждый assessment фиксирует exact ContextFrame/ContextModel revision.

**INV514-004** — Смена цели, вопроса или допустимого решения требует новой оценки.

**INV514-005** — Отсутствующее контекстное значение не подменяется типичным или default значением без маркировки допущения.

**INV514-006** — Observed, inferred, assumed and missing context values остаются различимыми.

**INV514-007** — Срок действия вывода ограничен указанным temporal horizon.

**INV514-008** — Системная граница и perspective указываются явно.

**INV514-009** — Контекстные альтернативы сохраняются, если они меняют роль свойства.

**INV514-010** — Глобальная классификация свойства как всегда важного или неважного запрещена.

## 2. Property identity and semantics

**INV514-011** — Каждое свойство связано с canonical concept/property reference и его revision.

**INV514-012** — Свойство имеет явно определённого bearer: entity, part, assembly, process, relation, environment or system.

**INV514-013** — Characteristic, property, state variable, outcome, requirement and measurement не смешиваются.

**INV514-014** — Единицы, datatype, dimension and value semantics сохраняются.

**INV514-015** — Отрицание, модальность, кванторы и qualifiers не теряются при нормализации.

**INV514-016** — Временная валидность свойства хранится отдельно от времени получения записи.

**INV514-017** — Свойство части не переносится на сборку без composition/aggregation rule.

**INV514-018** — Derived property маркируется как вычисленное, а не наблюдённое.

**INV514-019** — Alias или совпадение имени не создаёт canonical property identity.

**INV514-020** — Неизвестный тип свойства остаётся unresolved, а не принудительно маппится.

## 3. Relevance and evidence

**INV514-021** — Relevance не повышает truth status, confidence или reliability утверждения.

**INV514-022** — Высокая достоверность не означает высокую relevance для текущей задачи.

**INV514-023** — Отсутствие доказательств relevance не доказывает нерелевантность.

**INV514-024** — Лексическая частота не используется как самостоятельное доказательство значимости.

**INV514-025** — Визуальная заметность не используется как самостоятельное доказательство значимости.

**INV514-026** — Embedding similarity не является функциональным или причинным обоснованием.

**INV514-027** — Каждый значимый вывод содержит rationale and source provenance.

**INV514-028** — Owner receipt содержит owner identity, revision and validity interval.

**INV514-029** — Conflicting evidence сохраняется без усреднения, скрывающего конфликт.

**INV514-030** — NOT_ASSESSED, UNKNOWN, UNAVAILABLE, INVALID and NOT_RELEVANT_IN_SCOPE различаются.

## 4. Function and causal pathways

**INV514-031** — Функциональный путь связывает свойство с конкретной функцией и outcome.

**INV514-032** — Связность узлов графа сама по себе не доказывает причинность.

**INV514-033** — Причинный вывод требует owner-qualified causal receipt.

**INV514-034** — Корреляция не переименовывается в mechanism.

**INV514-035** — Каждый pathway содержит validity scope and assumptions.

**INV514-036** — Alternative causal pathways сохраняются, если не исключены.

**INV514-037** — Невалидный промежуточный механизм блокирует downstream causal conclusion.

**INV514-038** — Свойство может влиять на outcome опосредованно через другие переменные.

**INV514-039** — Наличие функции не доказывает, что она фактически используется в данной ситуации.

**INV514-040** — Предлагаемое affordance отличается от доступного, воспринятого, разрешённого и реализованного действия.

## 5. Conditions, thresholds and interactions

**INV514-041** — Контекстно-зависимое свойство связано с явными context parameters.

**INV514-042** — Диапазон и единицы каждого condition binding фиксируются.

**INV514-043** — Значимость, зависящая от порога, не усредняется по обе стороны порога.

**INV514-044** — Нелинейные и режимные переходы отмечаются отдельно от гладкой чувствительности.

**INV514-045** — Interaction-dependent relevance хранит все взаимодействующие свойства.

**INV514-046** — Компенсируемые trade-offs различаются с non-compensable constraints.

**INV514-047** — Неизвестный параметр взаимодействия не заменяется нулём.

**INV514-048** — Extrapolation за пределы applicability domain помечается и требует отдельного обоснования.

**INV514-049** — Сценарии граничных условий включаются в challenge set.

**INV514-050** — Смена диапазона, units or calibration invalidates dependent condition bindings.

## 6. Lifecycle, scale and system boundaries

**INV514-051** — Property significance связывается с конкретной lifecycle phase.

**INV514-052** — Свойство может менять роль между design, manufacturing, assembly and operation.

**INV514-053** — Maintenance, degradation, repair and disposal могут создавать новые relevance paths.

**INV514-054** — Временной горизонт решения хранится отдельно от lifetime объекта.

**INV514-055** — Масштаб/гранулярность assessment фиксируется явно.

**INV514-056** — Системное свойство не приписывается компоненту без доказанного compositional rule.

**INV514-057** — Локальные критические свойства не скрываются агрегированным средним.

**INV514-058** — Внешние interface conditions включаются, если влияют на рассматриваемую функцию.

**INV514-059** — Смена system boundary требует новой оценки.

**INV514-060** — Сходство изделий не переносит автоматически property relevance на другой product family.

## 7. Requirements, safety and stakeholders

**INV514-061** — Normative requirement хранится отдельно от measured performance.

**INV514-062** — Невыполнение hard constraint нельзя компенсировать преимуществами других свойств.

**INV514-063** — Safety relevance не сводится к среднему decision score.

**INV514-064** — Отсутствие наблюдавшегося отказа не доказывает отсутствие опасности.

**INV514-065** — Stakeholder requirement содержит источник и полномочия.

**INV514-066** — Конфликт stakeholder preferences сохраняется как conflict, не устраняется голосованием алгоритма.

**INV514-067** — Optional preference не повышается до mandatory constraint без authority.

**INV514-068** — Legal, contractual and standard scope включает редакцию и applicability.

**INV514-069** — Частная ценность или намерение не выводится без допустимого источника.

**INV514-070** — Safety certification and residual-risk acceptance принадлежат соответствующим owners.

## 8. Measurement and model validity

**INV514-071** — Каждое измеренное значение содержит method, instrument, calibration and conditions.

**INV514-072** — Measurement uncertainty не отбрасывается при property relevance assessment.

**INV514-073** — Результаты разных методов не считаются сопоставимыми без measurement equivalence basis.

**INV514-074** — Значимость свойства может быть установлена при неизвестном значении свойства.

**INV514-075** — Model-derived sensitivity маркируется как model-derived, не как physical measurement.

**INV514-076** — Модельная applicability domain проверяется до переноса sensitivity.

**INV514-077** — Fit or correlation не доказывает корректность механизма.

**INV514-078** — Stale model/measurement receipt не используется как актуальный.

**INV514-079** — Отсутствие данных не интерпретируется как нулевой эффект.

**INV514-080** — Evidence cutoff и версия входных данных фиксируются.

## 9. Decision boundaries and non-duplication

**INV514-081** — AL-514 не выбирает action among alternatives.

**INV514-082** — AL-514 не изменяет canonical goals or priorities.

**INV514-083** — AL-514 не распределяет attention, compute or research budgets.

**INV514-084** — AL-514 не создаёт отдельную ContextModel or WorldModel.

**INV514-085** — AL-514 не создаёт ontology/property registry.

**INV514-086** — AL-514 не создаёт causal, sensitivity or model-adequacy engine.

**INV514-087** — AL-514 не подменяет AL-436 whole-situation integration.

**INV514-088** — AL-514 передаёт decision support в AL-032 and relevance/adequacy receipts в AL-041.

**INV514-089** — Canonical updates проходят через owning subsystem and AL-510/131 governance.

**INV514-090** — Assessment dossier and views are read-only projections over owner-controlled records.

## 10. Audit, change and reproducibility

**INV514-091** — Каждый assessment имеет immutable case ID and revision.

**INV514-092** — Каждый conclusion сохраняет property-level provenance.

**INV514-093** — Каждая роль relevance имеет объяснимый rationale.

**INV514-094** — Каждый prohibited inference сохраняется в receipt.

**INV514-095** — Новая evidence revision запускает stale/reopen check.

**INV514-096** — Изменение context, target configuration or lifecycle phase запускает reassessment.

**INV514-097** — Изменение function/causal model invalidates dependent pathways.

**INV514-098** — История superseded assessments сохраняется.

**INV514-099** — Независимый reviewer может восстановить assessment по зафиксированным входам.

**INV514-100** — Документальная спецификация не считается доказательством runtime correctness.

## Read-only views

### EV514-V01 — Task–Context Assessment Ledger
Версии task, decision, context, target, lifecycle phase and assessment status; показывает stale/blocked cases.

**Access:** read-only. **Required keys:** case_id, assessment_revision, owner_revision, query_time and intended_use. Missing fields are exposed as unknown/unavailable; no view writes canonical data.

### EV514-V02 — Property Role Matrix
Строки свойств и роли DIRECT_REQUIREMENT, HARD_CONSTRAINT, ENABLING, LIMITING, DIAGNOSTIC, etc. по конкретным case IDs; без глобального рейтинга.

**Access:** read-only. **Required keys:** case_id, assessment_revision, owner_revision, query_time and intended_use. Missing fields are exposed as unknown/unavailable; no view writes canonical data.

### EV514-V03 — Context Condition Binding View
Параметры условий, единицы, диапазоны, наблюдаемость, assumptions, missingness and validity.

**Access:** read-only. **Required keys:** case_id, assessment_revision, owner_revision, query_time and intended_use. Missing fields are exposed as unknown/unavailable; no view writes canonical data.

### EV514-V04 — Property–Function Path Trace
Трассы property → mechanism/function → outcome → requirement/decision criterion с owner receipts and alternative paths.

**Access:** read-only. **Required keys:** case_id, assessment_revision, owner_revision, query_time and intended_use. Missing fields are exposed as unknown/unavailable; no view writes canonical data.

### EV514-V05 — Omission and Change Consequence Register
Сценарии игнорирования/изменения свойства, последствия, reversibility, thresholds and uncertainty.

**Access:** read-only. **Required keys:** case_id, assessment_revision, owner_revision, query_time and intended_use. Missing fields are exposed as unknown/unavailable; no view writes canonical data.

### EV514-V06 — Interaction and Constraint Conflict View
Взаимодействия свойств, coupled constraints, non-compensable failures and stakeholder conflicts.

**Access:** read-only. **Required keys:** case_id, assessment_revision, owner_revision, query_time and intended_use. Missing fields are exposed as unknown/unavailable; no view writes canonical data.

### EV514-V07 — Evidence, Measurement and Applicability Ledger
Источники, методы, калибровка, неопределённость, model applicability, owner authority and evidence cutoff.

**Access:** read-only. **Required keys:** case_id, assessment_revision, owner_revision, query_time and intended_use. Missing fields are exposed as unknown/unavailable; no view writes canonical data.

### EV514-V08 — Reassessment and Governance History
Reopen triggers, stale receipts, supersession chain, reviewers, unresolved issues and canonical owner routing.

**Access:** read-only. **Required keys:** case_id, assessment_revision, owner_revision, query_time and intended_use. Missing fields are exposed as unknown/unavailable; no view writes canonical data.

## View-wide requirements

1. Every row must identify the assessment case and exact revision.
2. Every view must expose context and intended-use scope.
3. Every owner-derived value must preserve owner, source revision and validity.
4. Unknown, stale, blocked and conflicted data must remain visible.
5. Views may not infer missing values, merge conflicting sources, rank globally or update canonical records.
6. A view is reproducible only with its query, evidence cutoff and owner snapshots.
