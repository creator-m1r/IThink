# AL-AR04-348 — Cross-Skill Capability Impact Coverage & Shared-Knowledge Exposure Audit

**ID:** AL-AR04-348  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-347  
**Research:** 47  
**Validation:** EXP-260  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

---

## 1. Назначение

AL-348 проверяет, видит ли IThink полный и семантически корректный круг функциональных навыков и возможностей, которые используют изменяемое знание, модель, evidence basis, contract assumption или foundational skill.

Основной вопрос:

**Если одно основание изменилось, можем ли мы показать все связанные версии навыков, их способности, составные навыки, контракты и проверки — и доказать, что карта зависимостей не потеряла потребителей?**

AL-348 не создаёт граф зависимостей и не распространяет impact самостоятельно. Он принимает owner-issued dependency assessments и сверяет их с независимыми canonical snapshots skill registry, capability declarations, composition packages and per-skill evidence trace reports.

## 2. Архитектурный пробел

В репозитории уже существуют:
- AL-065 — общая модель графа зависимостей, распространение влияния, reassessment and safe retirement;
- AL-272-76 — exact-version dependency impact analysis for scientific dossiers;
- AL-272-77 — governed review routing and human approval boundary;
- AL-330 — knowledge/model revision lifecycle and change impact orchestration;
- AL-073 — unified runtime, skill registry, skill identity/version and capability metadata;
- AL-121 — compositional skill contracts and verification;
- AL-347 — evidence-to-contract traceability for one skill;
- AL-335 — cross-domain version/context compatibility.

Эти документы закрывают graph traversal, lifecycle, owner routing, skill registry, composition and individual contract traceability. Но они не задают отдельного portfolio audit, который сверяет **один change-impact result со всем каталогом навыков и их составных возможностей**, выявляя missing consumers, stale snapshots, inconsistent aliases, shared knowledge concentration and path-specific validation gaps.

AL-348 — именно такой read-only reconciliation/audit layer.

## 3. Границы ответственности

| Владелец | Что остаётся у него |
|---|---|
| AL-065 | canonical knowledge dependency graph, typed edges, impact propagation, reassessment, retirement |
| AL-272-76 | exact-version scientific dossier dependency traversal and impact assessment |
| AL-272-77 | owner/competency-bound review route proposals and human approval |
| AL-330 | knowledge/model revision lifecycle, impact orchestration and reversible adaptation |
| AL-073 | skill registry, skill identity/version, capability declarations and runtime |
| AL-121 | composition graph, composite contracts, composition proof and verification |
| AL-347 | per-skill evidence-to-contract traceability |
| AL-335 | cross-domain version/context compatibility and consumer eligibility |
| AL-348 | cross-skill portfolio coverage reconciliation, shared-knowledge exposure and impact coverage audit |

AL-348 не:
- строит или сохраняет новый canonical dependency graph;
- вводит второй skill registry, capability taxonomy, owner registry or impact queue;
- выполняет graph propagation вместо AL-065/272-76;
- назначает reviewers or dispatches review requests вместо AL-272-77;
- меняет knowledge, claims, skill contracts, tests, capability metadata or runtime eligibility;
- выполняет composition proof вместо AL-121;
- выполняет per-skill evidence trace audit вместо AL-347;
- определяет научную истинность, безопасность, criticality or execution authority;
- автоматически отзывает, приостанавливает, редактирует или переобучает навыки.

## 4. Исследовательские основания и пределы переноса

Research 47 показывает:
1. dependency relations способны переносить изменения, но не все зависимости одинаковы;
2. в сложных системах требуется сверять разные dependency views and representations;
3. temporal graph snapshots важны для корректного анализа изменений;
4. traceability к происхождению требований необходима для анализа downstream impact;
5. dependency analysis должен быть типизированным и соответствовать типу артефакта;
6. наличие тестов не гарантирует обнаружение прямых и транзитивных ошибок зависимости.

Это методологические основания, а не готовый универсальный алгоритм. Исследования software product lines, microservices and Java packages не доказывают количественные свойства cognitive skill portfolios. AL-348 не использует непрозрачный ML/GNN predictor для определения канонических зависимостей.

## 5. Термины

- **Skill portfolio:** множество exact skill IDs and versions из AL-073 snapshot.
- **Capability declaration:** owner-issued description of a skill capability; не произвольный tag.
- **Shared-knowledge exposure:** несколько навыков используют одно canonical knowledge/evidence/assumption basis.
- **Impact path:** ordered, typed path from changed source to affected skill version.
- **Direct exposure:** source is directly used by a skill/contract.
- **Transitive exposure:** path includes one or more intermediate dependency nodes.
- **Joint-required dependency:** all declared bases are required together.
- **Alternative support:** one among several eligible independent bases may support the same contract clause.
- **Topical similarity:** semantic resemblance without an authorized dependency relation.
- **Portfolio coverage:** degree to which registry/composition/contract consumers are reconciled with owner-issued impact graph.
- **Concentration indicator:** descriptive measure of shared dependency reuse, not a risk verdict.
- **Path-specific validation coverage:** verification evidence addressing the affected dependency path, exact versions and relevant contract clauses.

## 6. Входные owner snapshots

AL-348 accepts only exact owner-issued snapshots:

1. Change event and dependency impact assessment from AL-065 / AL-272-76 / AL-330.
2. Skill registry snapshot from AL-073.
3. Composition graph and verification packages from AL-121.
4. Per-skill evidence-to-contract audit reports from AL-347.
5. Version/context compatibility verdicts from AL-335.
6. Owner and competency routing declarations from canonical owners / AL-272-77 where supplied.

Each snapshot includes owner, version, digest, cutoff time, scope, completeness and authority. If a required owner snapshot is unavailable, the result is INCOMPLETE or UNKNOWN, not PASS.

## 7. Dependency relation semantics

| Relation family | Example | Propagation |
|---|---|---|
| EVIDENCE_SUPPORT | claim supported by dataset | owner-defined, scope-sensitive |
| DERIVATION | conclusion derived from premise | AL-065/272-76 rules |
| CONTRACT_ASSUMPTION | skill assumes physical/material condition | owner-defined, clause-specific |
| PRECONDITION_BASIS | precondition justified by claim | AL-347 trace semantics |
| GUARANTEE_BASIS | evidence supports guarantee | AL-347 trace semantics |
| IMPLEMENTATION_USE | implementation reads a model/parameter | technical owner-defined |
| COMPOSITION | composite skill includes component skill | AL-121 exact-version graph |
| INTERFACE_RESOURCE | skill consumes producer output/resource | AL-121 contract |
| APPLICABILITY_CONSTRAINT | claim restricts use domain | AL-071/335 owner verdict |
| CONTEXTUAL_ASSOCIATION | related context but no direct support | no automatic propagation |
| TOPICAL_SIMILARITY | similar names or concepts | never canonical impact edge by itself |

No relation is transitively propagated merely because its source and target are connected. Propagation semantics belong to the canonical edge owner.

## 8. Formal model

Let:
- (S) be the set of exact skill versions in AL-073 snapshot;
- (C) be canonical capability declarations;
- (D) be owner-issued dependency/impact graph projections;
- (P) be exact impact paths;
- (K) be AL-121 composition edges/packages;
- (E) be AL-347 evidence-to-contract reports;
- (T) be temporal and versioned snapshots.

AL-348 reconciles owner projections:

[
R = Reconcile(D,S,C,K,E,T)
]

It does not calculate canonical impact propagation. It checks consistency and coverage of the supplied result against independently owned portfolio views.

[
PortfolioCoverage =
rac{	ext{eligible skill versions reconciled with impact/consumer declarations}}
{	ext{all eligible skill versions in the declared scope}}
]

Coverage is meaningful only with declared denominators and completeness of all source snapshots. Missing snapshots or incomplete graph closure force INCOMPLETE/LOWER_BOUND.

Unique affected skill count, number of paths, dependency concentration, graph centrality, capability criticality and review urgency are distinct metrics. None substitutes for another.

## 9. Cross-skill audit algorithms AL348.01–AL348.36

### AL348.01 — Разрешение исходного change event

Получить exact owner-issued change event and assessment refs от AL-065/272-76/330; свободное описание не является источником обхода.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.02 — Фиксация единого graph snapshot

Сопоставить graph snapshot token, edge-set digest, policy version and assessment cutoff; несогласованные снимки блокируют COMPLETE.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.03 — Разрешение skill registry snapshot

Получить exact AL-073 registry snapshot, включающий skill IDs, versions, aliases, lifecycle and capability declarations.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.04 — Разрешение composition snapshot

Получить exact AL-121 composition package and edge snapshot; не реконструировать composition по названиям.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.05 — Разрешение evidence-to-contract trace snapshots

Получить AL-347 reports and exact skill contract hashes; missing report is coverage UNKNOWN, not unaffected.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.06 — Нормализация identity без слияния

Сопоставить stable IDs, versions, aliases and supersession links; совпадение имён не объединяет навыки.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.07 — Типизация dependency relations

Классифицировать supplied edges: evidence support, derivation, assumption, precondition, guarantee basis, implementation use, composition, interface/resource, applicability, context or topical association.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.08 — Проверка propagation authority

Для каждого edge type проверить owner-declared propagation semantics; unknown relation cannot be traversed as transitive dependency.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.09 — Разделение direct and indirect exposure

Сохранить direct path, transitive path and intermediate owners separately; не схлопывать путь в булево depends.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.10 — Проверка joint dependency semantics

Отличить AND/joint-required dependencies from OR/alternative supporting bases; потеря одного из нескольких обязательных оснований не равна потере одного альтернативного.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.11 — Проверка independent support

Определить, есть ли независимые supporting paths, не выводя независимость из разных ссылок на одну первичную работу.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.12 — Проверка historical edge applicability

Разделить active-at-change-time, active-now, expired, superseded, retracted, conditional and unknown edges.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.13 — Сопоставление affected nodes to skill versions

Связать impacted knowledge nodes только с exact skill contract/skill versions declared in registry snapshot.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.14 — Обнаружение отсутствующих skill consumers

Сравнить graph consumer declarations, registry skills and AL-347 contract traces; пропуск фиксируется как coverage gap.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.15 — Обнаружение registry-only dependencies

Выявить skill declarations/composition inputs absent from impact graph; не считать граф полным.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.16 — Обнаружение alias/version ambiguity

Проверить несколько aliases, forked versions, deprecated IDs and unresolved migrations; ambiguous mappings stay unresolved.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.17 — Построение capability exposure view

Агрегировать impacted skill refs по canonical capability declarations из AL-073; не создавать новую taxonomy.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.18 — Проверка capability overlap

Различать exact shared capability, partial overlap, complementary capability and merely similar label.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.19 — Проверка composition exposure

Проследить owner-provided AL-121 composite package links and report component-to-composite exposure without recomputing composition proof.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.20 — Проверка multiple exposure paths

Сохранить все distinct paths and their edge semantics; deduplicate skill entity count without deleting path evidence.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.21 — Оценка shared-knowledge concentration

Построить read-only concentration indicators for knowledge nodes used across many distinct skill versions; do not infer risk solely from degree.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.22 — Проверка capability criticality provenance

Use owner-provided criticality/risk context only; missing criticality remains UNKNOWN, not default low.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.23 — Проверка evidence coverage per affected skill

Resolve AL-347 coverage for each affected skill version and contract clause; missing/old report is a gap.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.24 — Проверка path-specific regression coverage

Check whether tests/verification artifacts explicitly cover affected dependency path, changed clause and exact versions.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.25 — Проверка test coverage limitations

Distinguish test existence, test execution, path coverage, oracle independence and domain validation.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.26 — Проверка cross-skill shared assumptions

Find identical canonical assumption refs reused across skills; distinguish same text from same canonical assumption.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.27 — Проверка divergent contract interpretations

Compare how affected skills use same claim/assumption: quantifier, modality, units, scope and condition.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.28 — Проверка context and version compatibility

Consume AL-335 verdicts for exact skill/knowledge/context versions; do not recompute general compatibility.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.29 — Проверка stale consumer snapshots

Detect registry, composition or contract snapshots older than triggering change or invalidated by revision.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.30 — Оценка completeness and lower bound

Combine owner graph closure, registry coverage, composition coverage and trace coverage; any incomplete source makes result INCOMPLETE/LOWER_BOUND.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.31 — Классификация cross-skill impact findings

Separate directly affected, transitively exposed, conditionally exposed, alternative-supported, historical-only, ambiguous and unlinked skill versions.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.32 — Проверка owner route completeness

Reconcile required owner IDs from AL-073/121/065/272-77; missing or conflicting owner is unresolved.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.33 — Подготовка capability impact dossier

Emit deterministic portfolio dossier with affected skills/capabilities, paths, gaps, snapshots and owner refs.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.34 — Подготовка revalidation candidate matrix

Propose which skill clauses/tests may need owner review; AL-348 does not assign tasks or execute revalidation.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.35 — Проверка canonical non-mutation

Verify no claim, graph edge, skill, capability, contract, test status or eligibility was modified.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.

### AL348.36 — Детерминированное завершение

Produce stable digest and repeatable classifications for identical snapshots, relation policies and owner verdicts.

**Выход:** read-only finding with exact skill/version refs, typed path, source snapshots, coverage state, uncertainty and canonical owner route.


## 10. Инварианты INV348-01–INV348-44

- **INV348-01:** AL-348 consumes owner-issued dependency impact assessments; it does not construct a competing canonical dependency graph.
- **INV348-02:** AL-065 owns general dependency graph semantics and impact propagation.
- **INV348-03:** AL-272-76 owns exact-version scientific dossier dependency traversal and impact assessment.
- **INV348-04:** AL-272-77 owns governed owner/competency review routing and human approval boundary.
- **INV348-05:** AL-330 owns knowledge/model revision lifecycle and change impact orchestration.
- **INV348-06:** AL-073 owns skill registry, capability declarations, skill identities and versions.
- **INV348-07:** AL-121 owns composition graph, composition contracts and composition verification.
- **INV348-08:** AL-347 owns per-skill evidence-to-contract traceability audit.
- **INV348-09:** AL-335 owns cross-domain version/context compatibility and consumer eligibility.
- **INV348-10:** AL-348 is a read-only cross-skill portfolio coverage audit.
- **INV348-11:** No second skill registry, capability taxonomy, dependency graph store or impact queue is created.
- **INV348-12:** Every input snapshot is exact, version-pinned and digest-bound.
- **INV348-13:** Same skill names do not establish same skill identity.
- **INV348-14:** Aliases do not merge canonical skill IDs.
- **INV348-15:** Historical and current skill versions remain distinct.
- **INV348-16:** Dependency edges retain their owner-declared semantic type.
- **INV348-17:** Topical similarity is not a dependency edge.
- **INV348-18:** Unknown edge semantics do not propagate as confirmed impact.
- **INV348-19:** Propagation follows only owner-authorized relation-specific rules.
- **INV348-20:** Direct and transitive paths remain distinguishable.
- **INV348-21:** Joint-required and alternative dependencies remain distinct.
- **INV348-22:** Multiple paths to one skill are retained as evidence but do not inflate unique skill count.
- **INV348-23:** Independent evidence is not inferred from distinct URLs or duplicated publications.
- **INV348-24:** Historical edges are not treated as currently active without temporal validity.
- **INV348-25:** Retracted, expired, superseded and unknown states remain distinct.
- **INV348-26:** Missing consumer declarations create coverage gaps.
- **INV348-27:** Registry-only dependency declarations create graph reconciliation gaps.
- **INV348-28:** Missing AL-347 trace report is UNKNOWN coverage, not PASS.
- **INV348-29:** Test existence does not imply affected-path test coverage.
- **INV348-30:** Test coverage does not imply domain validation.
- **INV348-31:** Shared dependency concentration is not itself proof of criticality or fragility.
- **INV348-32:** Capability criticality requires owner-supplied provenance.
- **INV348-33:** Partial capability overlap is not collapsed into exact equivalence.
- **INV348-34:** AL-121 composition proof is never recomputed or upgraded by AL-348.
- **INV348-35:** AL-335 compatibility verdict is consumed as owner-issued evidence.
- **INV348-36:** AL-348 does not decide skill validity, truth, safety or execution eligibility.
- **INV348-37:** AL-348 does not automatically suspend, revoke, edit or revalidate a skill.
- **INV348-38:** Review owner and competency authority remain with canonical owners and AL-272-77.
- **INV348-39:** Every unresolved identity, edge, scope or owner remains visible.
- **INV348-40:** Incomplete input graph cannot produce COMPLETE portfolio coverage.
- **INV348-41:** Budget exhaustion returns INCOMPLETE with unresolved frontier.
- **INV348-42:** Impact severity, exposure count, graph centrality and capability criticality are separate measures.
- **INV348-43:** Canonical records and owner snapshots remain immutable during audit.
- **INV348-44:** Audit report preserves all distinct impact paths and provenance.
- **INV348-45:** Identical snapshots, policy versions and owner verdicts yield deterministic output.

## 11. Временные read-only projections

### 1. `CrossSkillChangeBaselineProjection`

change event, exact impacted source refs, graph snapshot, policy version and source digests. Временная read-only projection; не отдельный canonical registry or persistent store.

### 2. `SkillRegistryPortfolioProjection`

exact skill IDs/versions, aliases, lifecycle states, capability refs and owner refs from AL-073. Временная read-only projection; не отдельный canonical registry or persistent store.

### 3. `TypedDependencyExposureProjection`

owner-issued edges classified by semantic type, direction, validity, scope, strength and provenance. Временная read-only projection; не отдельный canonical registry or persistent store.

### 4. `CrossSkillImpactPathProjection`

direct/transitive/conditional/historical paths with intermediate nodes and distinct path identities. Временная read-only projection; не отдельный canonical registry or persistent store.

### 5. `CapabilityExposureProjection`

affected skill versions grouped by canonical capability refs; exact, partial, complementary and similar-only relations. Временная read-only projection; не отдельный canonical registry or persistent store.

### 6. `SharedKnowledgeConcentrationProjection`

knowledge nodes reused across skills, unique consumer count, path count and uncertainty; no automatic criticality. Временная read-only projection; не отдельный canonical registry or persistent store.

### 7. `ContractEvidenceCoverageProjection`

AL-347 report refs, affected clauses, evidence revisions, scope gaps and stale trace findings. Временная read-only projection; не отдельный canonical registry or persistent store.

### 8. `CompositionExposureProjection`

AL-121 component/composite version links and inherited exposure paths without recomputing proof. Временная read-only projection; не отдельный canonical registry or persistent store.

### 9. `ValidationAndOwnerGapProjection`

path-specific tests, oracle lineage, AL-335 compatibility and unresolved owner/competency routes. Временная read-only projection; не отдельный canonical registry or persistent store.

### 10. `CrossSkillImpactCoverageAudit`

portfolio completeness, affected skill/capability set, missing consumers, stale snapshots, concentration signals, lower-bound status and digest. Временная read-only projection; не отдельный canonical registry or persistent store.

## 12. Cross-skill audit lifecycle

`REQUESTED → CHANGE_EVENT_RESOLUTION → OWNER_SNAPSHOT_CAPTURE → SKILL_PORTFOLIO_RESOLUTION → COMPOSITION_SNAPSHOT_RESOLUTION → CONTRACT_TRACE_RESOLUTION → RELATION_SEMANTICS_RECONCILIATION → DIRECT_AND_TRANSITIVE_PATH_RECONCILIATION → CAPABILITY_EXPOSURE_RECONCILIATION → TEST_PATH_COVERAGE_RECONCILIATION → OWNER_GAP_ANALYSIS → COVERAGE_CLASSIFICATION → DOSSIER_READY`.

Result states:
- COMPLETE_WITHIN_DECLARED_SCOPE;
- COMPLETE_WITH_LIMITS;
- LOWER_BOUND_ONLY;
- INCOMPLETE_GRAPH;
- REGISTRY_COVERAGE_GAP;
- COMPOSITION_SNAPSHOT_STALE;
- CONTRACT_TRACE_MISSING;
- IDENTITY_AMBIGUOUS;
- EDGE_SEMANTICS_UNKNOWN;
- TEMPORAL_SCOPE_UNKNOWN;
- OWNER_UNRESOLVED;
- VALIDATION_PATH_GAP;
- BLOCKED.

## 13. Output dossier

Read-only portfolio dossier contains:
- exact change event and assessment refs;
- graph, skill registry, composition and contract snapshots;
- directly affected skill versions;
- transitively/conditionally/historically exposed skill versions;
- capability groups and exact/partial/complementary overlaps;
- all distinct paths with edge semantics;
- joint-required and alternative-support classifications;
- shared-knowledge concentration indicators;
- missing registry/graph/composition/contract consumers;
- stale version and alias conflicts;
- per-skill AL-347 trace coverage;
- path-specific tests and independent oracle status;
- AL-335 compatibility refs;
- canonical owner routes and unresolved owners;
- lower-bound/completeness status and digest.

The dossier is an assessment, not an instruction to suspend, update or execute anything.

## 14. Критерии приёмки

- All input snapshots are exact, owner-issued and digest-bound.
- All skill identities and versions remain distinct.
- Every relation retains semantic type and propagation authority.
- Topical similarity never becomes canonical dependency.
- Direct/transitive/joint/alternative/historical paths are distinguished.
- Registry and graph consumer sets are reconciled.
- Composition paths reuse AL-121 declarations and proof outputs.
- Per-skill evidence coverage reuses AL-347.
- Path-specific test coverage is not inferred from test existence.
- Concentration indicators are not misrepresented as risk or criticality.
- Missing owner snapshots or incomplete graphs prevent COMPLETE.
- No canonical mutation, automatic revocation, revalidation or runtime admission occurs.
- Identical snapshots and rules yield deterministic reports.

## 15. EXP-260 — 84 сценария

Полный набор T260-001–T260-084 находится в `docs/experiments/260_AL348_CROSS_SKILL_IMPACT_COVERAGE_VALIDATION_PLAN.md`.

## 16. Уровни зрелости

**L1 — текущий:** Research 47, architecture specification, 36 algorithms, 44 invariants, 10 transient read-only projections, EXP-260 84 scenarios.

**L2 — до реализации:**
1. Owner review AL-065, AL-073, AL-121, AL-272-76/77, AL-330, AL-335 and AL-347.
2. Inspect real owner schemas and snapshot APIs.
3. Agree relation-specific propagation metadata and coverage denominators.
4. Create fixtures for missing consumers, aliases, stale snapshots, joint/alternative support, shared ancestors and path-specific test gaps.
5. Implement read-only reconciliation adapters only after owner contracts are approved.
6. No GitHub Actions/CI during intermediate steps.

**L3 — independent validation:**
- detect missing consumers across registry and graph views;
- preserve distinct paths and exact skill versions;
- detect semantic edge-type confusion and unauthorized transitivity;
- detect joint/alternative support errors;
- detect stale contracts and composition snapshots;
- distinguish tests from path-specific validation;
- guarantee canonical non-mutation;
- deterministic replay and lower-bound behavior.

**L4:** expand only after domain-specific validation. No certification, safety guarantee or runtime admission is implied.

## 17. Открытые вопросы

1. Which canonical owner defines capability identity and overlap semantics?
2. Which dependency families may propagate through skill composition, and under what exact rules?
3. How to represent joint support versus alternative support in current canonical schemas?
4. Which snapshot completeness metadata is available from AL-073 and AL-121?
5. How should a skill with multiple versions appear in portfolio denominators?
6. Which path-specific verification artifacts can be queried without introducing another test registry?
7. How should concentration be measured without equating high reuse with high risk?
8. Which owner approves a revalidation request after the audit identifies a gap?

## 18. Итоговый архитектурный контракт

AL-348 отвечает на вопрос:

**«Когда меняется одно основание, видит ли единый цифровой мозг весь портфель навыков и способностей, которые от него зависят, и может ли он показать, какие связи подтверждены, какие пути неполны и какие владельцы должны оценить последствия?»**

Положительный аудит означает только, что portfolio coverage согласована в пределах exact owner snapshots and declared scope. Он не доказывает истинность знаний, безопасность навыков, корректность их реализации или право на исполнение.

**Главный принцип:** общий источник знаний может связывать множество навыков, но изменение источника не должно автоматически менять их состояние — сначала нужно доказательно установить, кто и каким образом от него зависит.
