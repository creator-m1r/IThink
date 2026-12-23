# AL-AR04-335 — Cross-Domain Decision Context Version Compatibility & Consumer Eligibility Audit

**ID:** AL-AR04-335  
**Статус:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Уровень:** L1 — architecture specification  
**Research:** 34  
**Validation plan:** EXP-247  
**Depends on:** AL-AR04-334  
**Domain:** read-only cross-owner compatibility audit of versioned inputs assembled for one declared cognitive consumer/task/decision context.

---

## 1. Назначение

AL-335 отвечает на ограниченный, но важный вопрос:

> Можно ли совместно использовать именно эти owner-issued версии данных, моделей, оценок, evidence, policy and derived representations в рамках одного заявленного task/decision context — и какие ограничения должны быть видны потребителю?

В едином цифровом мозге данные не обязаны обновляться синхронно. Working State, World Model, retrieved knowledge, skill contract, capability assessment, forecast, policy and memory indexes могут иметь разные циклы обновления и consistency contracts. Это нормально, пока их версии, происхождение, область применимости и несовместимости не скрываются.

AL-335 не объявляет одну глобальную «последнюю версию мозга». Он проверяет совместимость конкретного набора версий, полученных от канонических владельцев, с конкретной задачей, временным диапазоном, средой и целью использования.

### 1.1. Главная граница

AL-335 — consumer-side, read-only compatibility audit. Он не является:
- механизмом freshness, revalidation, invalidation или cache refresh (AL-058);
- механизмом глобальной когнитивной согласованности, snapshot/transaction/commit (AL-092);
- генератором или синхронизатором World Model/Situation Model (AL-113);
- владельцем provenance graph и memory/index watermarks (AL-050/AL-074);
- механизмом stale branch detection, retry or merge (AL-129);
- владельцем event identity and causal ordering (AL-149/AL-333);
- разрешением на действие, policy authorization или capability promotion (соответствующие canonical owners).

Он только проверяет, не собрал ли потребитель несовместимые версии в одну видимость «единого актуального контекста».

## 2. Архитектурная задача

### 2.1. Почему индивидуальная свежесть недостаточна

Представим набор:
- Working State version W17;
- World Model version M42;
- memory retrieval result based on index I12 and record versions R3/R8;
- capability assessment C9;
- policy version P6;
- forecast F21 based on model M40.

Каждый источник может сообщить, что его собственная версия действительна в собственном scope. Но совместный набор может быть несовместим:
- F21 рассчитан на M40, а потребитель использует M42 без compatibility declaration;
- C9 проверялся для другой SkillVersion или другого task regime;
- P6 не применима к текущей среде;
- W17 содержит новую цель, но retrieved result был рассчитан на другой Working State;
- model version valid-time не пересекается с наблюдаемым временным диапазоном;
- dependency order между двумя источниками неизвестен;
- данные individually fresh, но относятся к разным entities, units, coordinate frames or contexts.

AL-335 не решает эти несоответствия. Он делает их явными до того, как потребитель интерпретирует bundle как согласованное основание решения.

### 2.2. Совместимость не является истинностью

Совместимый context bundle может включать:
- подтверждённые факты;
- гипотезы;
- непроверенные прогнозы;
- неполные наблюдения;
- disputed claims;
- ограниченные или частичные результаты.

AL-335 сохраняет исходные epistemic labels и не повышает их статус. Он проверяет совместимость контекстов, а не правдивость содержимого.

## 3. Владельцы и архитектурные границы

### 3.1. Canonical owners

| Domain | Owner | AL-335 interaction |
|---|---|---|
| Retrieval result freshness, answer revalidation, cache invalidation, incremental replanning | AL-058 | Использует owner-issued freshness verdict/version refs; не повторяет freshness pipeline |
| Unified cognitive state, transaction and cross-subsystem consistency | AL-092 | Использует consistency class, snapshot/transaction refs and guarantees; не строит snapshot |
| Situation representation, state estimation, World Model versioning/synchronization | AL-113 | Использует WorldModelVersion, context, coordinate and validity refs; не меняет модель мира |
| Long-term memory, provenance, stores, retrieval and index watermarks | AL-074 | Использует record/index/source versions, query snapshot and watermarks; не управляет indexes |
| Evidence-grounded knowledge consolidation and provenance | AL-050 | Использует claim/evidence provenance and applicability; не меняет evidence lifecycle |
| Parallel branch freshness, conflict and deterministic merge | AL-129 | Использует StateVersion, branch freshness and merge outcome; не повторяет revalidation/merge |
| Temporal event identity and continuity | AL-149 | Использует event/time lineage refs; не упорядочивает события |
| Event assertion semantics and causal claim conformance | AL-333 | Сохраняет различие occurrence, observation, inference and causal claim |
| Transition contract completeness | AL-334 | Reuses owner/version/guard/authority distinction |
| CognitiveTask and shared WorkingState runtime semantics | AL-073 | Использует Task/WorkingState refs; не владеет runtime state |
| Capability and self-model | AL-272-56 and canonical capability owners | Проверяет applicability refs; не меняет capability state |
| Assessment instruments and evaluation receipts | AL-331 | Использует exact instrument/protocol/receipt versions; не переоценивает результат |
| Forecast reliability and model revision | AL-329/AL-330 and forecast owners | Проверяет forecast model/target scope references; не пересчитывает forecast reliability |

### 3.2. AL-335 owns

1. Read-only consumer context compatibility profile.
2. Validation that every supplied component is pinned to exact owner-issued version/ref.
3. Cross-domain scope, time-window, environment, task, entity and schema compatibility checks.
4. Validation of declared dependency relations and compatibility matrices.
5. Detection of mixed snapshots, incomparable version spaces and missing dependency edges.
6. Classification of consumer eligibility with explicit unknown/partial restrictions.
7. Deterministic explanation of why a bundle may or may not be jointly consumed.
8. Read-only routing of unresolved incompatibilities to canonical owners.
9. Reproducible audit report bound to exact inputs and rule version.
10. Protection against global-latest assumptions and silent fallback to a newer/different version.

### 3.3. AL-335 does NOT own

- canonical versions, records, events, snapshots, dependency graphs or provenance;
- global version counter, vector clock, logical clock or sequence number;
- freshness computation, TTL policy, cache invalidation, retrieval refresh or recomputation;
- World Model update, Working State transaction or memory commit;
- semantic merge, branch retry, conflict adjudication or causal inference;
- policy authorization, human approval or action dispatch;
- durable SQL table, queue, event ledger, audit ledger or background worker.

All projections in this document are transient audit views over owner-issued references. They are not new canonical entities or persistent SQL tables.

## 4. Термины

- **Context bundle:** набор exact version refs and declarations assembled for a specific consumer scope.
- **Component version:** version/ref issued by a canonical owner for one component.
- **Version space:** owner-specific version namespace and ordering semantics.
- **Dependency edge:** owner-declared relation between exact component versions.
- **Compatibility declaration:** owner-issued statement defining which versions/scopes can be consumed together.
- **Applicability envelope:** domain, environment, task, time, entity, units, model assumptions and exclusions for which a component is valid.
- **Consistency class:** owner-declared consistency guarantee such as strict, causal, versioned eventual or best-effort.
- **Pinned context:** historical bundle whose exact versions remain fixed for explanation/replay.
- **Consumer eligibility:** AL-335 report about whether the bundle meets a consumer's declared compatibility contract.
- **Mixed-version context:** bundle containing versions not proven to belong to one coherent snapshot/compatibility set.
- **Incomparable:** versions lack a defined owner-supported order/compatibility relation.
- **Unknown:** required metadata or owner evidence is unavailable.
- **Partial:** some components/dependencies were not supplied or could not be checked.
- **Current:** owner-issued status at a specific check time; never a global property inferred by AL-335.

## 5. Context compatibility contract

### 5.1. Consumer request

Consumer supplies:
1. Task/CognitiveTask ref and version;
2. consumer identity/skill and contract version;
3. purpose and intended use;
4. domain and target entity refs;
5. environment/regime;
6. temporal target and valid-time interval;
7. required component types;
8. risk class and decision criticality;
9. required consistency class;
10. allowed partial/unknown behavior;
11. exact owner-issued component refs;
12. required compatibility contract refs;
13. relevant policy/authority refs (read-only verification only);
14. required output/evidence constraints.

### 5.2. Component declaration

For each component, AL-335 expects owner-issued information where available:
- owner ID and canonical object ref;
- exact version/schema/model/transform version;
- source and provenance refs;
- valid-time and transaction/recorded-time;
- domain/environment/task/entity scope;
- units and coordinate frame where relevant;
- dependencies and dependency versions;
- consistency class and snapshot/manifest ref;
- compatibility declaration or explicit absence;
- freshness verdict ref from owner (if required);
- epistemic status and uncertainty;
- restrictions, exclusions, revocation and access status;
- owner-defined version ordering semantics.

AL-335 must not invent missing fields or derive owner guarantees from filenames, timestamps, version string shape or naming conventions.

### 5.3. Compatibility dimensions

A pair or set of components may require checks across:
- identity/entity alignment;
- task and purpose alignment;
- domain and environment applicability;
- valid-time overlap and target-time coverage;
- schema and transformation compatibility;
- model dependency version compatibility;
- source/provenance lineage compatibility;
- causal/temporal dependency ordering;
- coordinate frame, units and calibration compatibility;
- policy and access scope compatibility;
- consistency class and snapshot compatibility;
- evidence and assessment protocol comparability;
- uncertainty and epistemic-status preservation.

No dimension may be silently omitted when consumer contract marks it required.

## 6. Version relations

AL-335 distinguishes these relations; it does not calculate canonical ordering:

- SAME_VERSION — exact same owner-issued version.
- OWNER_DECLARED_SUCCESSOR — owner explicitly declares version lineage.
- OWNER_DECLARED_COMPATIBLE — owner compatibility contract permits joint use.
- DEPENDS_ON — one component declares dependency on exact version/ref of another.
- SUPERSEDES — owner declares replacement, not necessarily backward compatibility.
- INCOMPATIBLE — explicit owner rule or contradiction establishes incompatibility.
- CONCURRENT — owner says versions are concurrent branches.
- INCOMPARABLE — no valid order relation is known.
- UNKNOWN — insufficient evidence.
- UNRESOLVED — owner/API reference cannot be resolved.
- OUT_OF_SCOPE — component does not apply to requested context.

Timestamp comparison cannot promote INCOMPARABLE to OWNER_DECLARED_SUCCESSOR. A higher numeric version from one owner cannot be compared to another owner's version.

## 7. Consumer eligibility result

### 7.1. Labels

- **ELIGIBLE:** all required compatibility dimensions pass under declared owner contracts; this does not assert truth or authorize action.
- **ELIGIBLE_WITH_LIMITATIONS:** known restrictions/partial coverage are explicitly acceptable under consumer contract.
- **INELIGIBLE:** a required incompatibility or scope violation is established.
- **CONDITIONAL:** owner confirmation or required revalidation is pending; cannot be used for restricted high-impact purpose.
- **UNKNOWN:** key version/contract/dependency information unavailable.
- **PARTIAL:** incomplete component set or dependency closure; only explicitly permitted partial uses may proceed.
- **HISTORICAL_ONLY:** pinned context is valid for retrospective explanation/replay but not current decision use.
- **NOT_ASSESSED:** no compatibility audit has been performed.

These are AL-335 report labels, not lifecycle states or authorization grants.

### 7.2. Eligibility is consumer-specific

The same bundle may be:
- eligible for retrospective explanation;
- eligible with limitations for exploratory reasoning;
- conditional for a low-risk draft;
- ineligible for a safety-critical action.

Eligibility depends on consumer contract, task, risk, temporal target and owner rules. No universal global eligibility score is permitted.

### 7.3. Conservative unknown handling

If required compatibility cannot be established:
- preserve exact refs and known dimensions;
- mark unresolved dimensions;
- do not silently substitute latest version;
- route the issue to the owner;
- restrict the bundle according to consumer contract;
- do not mutate source records or trigger refresh.

## 8. Ten transient read-only projections

These are not canonical records, SQL tables or persistent ledgers.

### 8.1. ConsumerContextRequestProjection
Task/consumer/purpose/risk/temporal target/required dimensions and allowed partial behavior.

### 8.2. ComponentVersionProjection
Canonical owner ref, exact version, schema/model/transform version, scope and owner-issued status.

### 8.3. ApplicabilityEnvelopeProjection
Domain, environment, entity, task, time interval, units, coordinate frame, assumptions and exclusions.

### 8.4. DependencyCompatibilityProjection
Owner-declared dependency edges, exact version pins, compatibility declarations and unresolved refs.

### 8.5. ConsistencyClassProjection
Owner-declared strict/causal/versioned-eventual/best-effort semantics, snapshot/manifest refs and limitations.

### 8.6. ProvenanceLineageProjection
Source, transformation, derivation and activity refs sufficient to inspect lineage without building a new provenance graph.

### 8.7. TemporalScopeCompatibilityProjection
Valid-time, recorded/transaction-time, target-time and overlap result; no event ordering is inferred beyond owner semantics.

### 8.8. MixedVersionRiskProjection
Detected mixed snapshots, incomparable versions, stale base refs, missing compatibility edges and affected consumer requirements.

### 8.9. ConsumerEligibilityReport
ELIGIBLE/ELIGIBLE_WITH_LIMITATIONS/INELIGIBLE/CONDITIONAL/UNKNOWN/PARTIAL/HISTORICAL_ONLY/NOT_ASSESSED with dimension-level rationale.

### 8.10. OwnerResolutionRequestProjection
Read-only unresolved issue, exact owner ref, missing contract evidence, consumer impact and question routed to owner.

## 9. Алгоритмы AL335.01–AL335.32

### AL335.01 — Зафиксировать consumer purpose
Получить task, consumer, purpose, risk and intended decision use. Нельзя оценивать bundle вне контекста потребления.

### AL335.02 — Разрешить task and consumer contract
Проверить точные Task/CognitiveTask, consumer skill/contract versions и scope. Не создавать идентификаторы.

### AL335.03 — Получить точный список компонентов
Получить только supplied owner-issued refs. Не расширять набор догадками и не подменять отсутствующие компоненты latest.

### AL335.04 — Разрешить canonical owners
Каждый component ref должен разрешаться к одному owner и одному canonical object. Ambiguous owner → UNKNOWN/UNRESOLVED.

### AL335.05 — Закрепить version pins
Сохранить в отчёте exact owner/version/schema/model/transform refs и retrieval time. Это не создание нового persistent snapshot.

### AL335.06 — Проверить version-space semantics
Получить owner-defined ordering, branching and compatibility semantics. Не сравнивать версии разных namespaces численно.

### AL335.07 — Проверить owner-declared successor relation
Использовать только явные parent/successor/supersession refs. Timestamp and numeric version alone are insufficient.

### AL335.08 — Проверить exact dependency pins
Сопоставить component dependencies с supplied exact refs. Missing dependency → UNKNOWN or PARTIAL according to consumer contract.

### AL335.09 — Проверить compatibility declarations
Проверить owner-authored compatibility matrix/contract and exact applicable versions. Не создавать собственную canonical compatibility policy.

### AL335.10 — Проверить entity identity alignment
Убедиться, что компоненты относятся к одному target entity or explicitly mapped related entities. Similar names are not identity proof.

### AL335.11 — Проверить task/purpose alignment
Сравнить component task family, purpose and consumer request. Transfer across task families requires explicit transfer contract.

### AL335.12 — Проверить domain/environment applicability
Сравнить domain, operating regime, environment and exclusions. Out-of-scope component не становится применимым из-за высокой confidence.

### AL335.13 — Проверить valid-time coverage
Проверить, покрывает ли valid-time component requested target interval. Do not equate recorded time with valid time.

### AL335.14 — Проверить transaction/recorded-time semantics
Сохранить различие времени действия, регистрации и проверки. Не выводить causal order из wall-clock timestamps.

### AL335.15 — Проверить temporal dependency order
Использовать owner-declared causal/happens-before refs. Incomparable remains incomparable.

### AL335.16 — Проверить schema compatibility
Проверить schema version and migration/compatibility declarations. Не преобразовывать payload и не выполнять migrations.

### AL335.17 — Проверить transformation/model compatibility
Проверить transform/model version dependencies and supported compatibility range. Не выполнять model scoring.

### AL335.18 — Проверить units and coordinate frames
Сравнить units, dimensional definitions, coordinate frame IDs, calibration refs and transformation versions. Несовпадение блокирует dimension until owner-approved conversion exists.

### AL335.19 — Проверить provenance continuity
Убедиться, что derived components expose source and transformation refs required by consumer. Не строить/изменять provenance graph.

### AL335.20 — Проверить epistemic-status compatibility
Сохранить OBSERVED/DERIVED/HYPOTHESIS/DISPUTED/UNKNOWN and prediction/assessment labels. Не повышать epistemic status.

### AL335.21 — Проверить owner freshness verdicts
Если consumer contract требует freshness, прочитать exact AL-058/AL-074/AL-113 owner-issued verdicts. Не рассчитывать freshness и не заменять отсутствующий verdict собственным TTL.

### AL335.22 — Проверить consistency class
Сопоставить owner-declared consistency classes с consumer-required class. Eventual consistency may be acceptable only when consumer contract permits its lag/uncertainty.

### AL335.23 — Проверить snapshot/manifest compatibility
Если owners provide snapshot or manifest refs, verify exact membership and compatibility claims. Не строить global snapshot и не выполнять commit.

### AL335.24 — Обнаружить mixed-version context
Выявить компоненты из несовместимых snapshots, branches or dependency epochs. Не пытаться merge or refresh.

### AL335.25 — Обнаружить incomplete dependency closure
Проверить declared closure against supplied owner references. Missing/unavailable edges yield PARTIAL/UNKNOWN, not COMPLETE.

### AL335.26 — Проверить policy/access scope refs
Проверить наличие exact policy/access decision refs when required. Compatibility is not authorization; do not grant permissions.

### AL335.27 — Проверить assessment comparability
Для assessment/evaluation components проверить instrument, protocol, cohort, environment, target and version comparability using AL-331 owner declarations.

### AL335.28 — Проверить forecast/model binding
Проверить target, horizon, conditions, source model version and regime binding. Do not re-score or revise forecast reliability.

### AL335.29 — Сформировать dimension-level findings
Для каждого обязательного измерения указать PASS/FAIL/UNKNOWN/NOT_APPLICABLE, evidence ref and limitation. Do not collapse all dimensions into one unexplained score.

### AL335.30 — Вычислить consumer-specific eligibility
Применить consumer contract to dimension results and risk class. Eligibility is not an action authorization.

### AL335.31 — Сформировать owner resolution requests
Маршрутизировать unresolved compatibility question to canonical owner without changing source contracts, records or versions.

### AL335.32 — Выпустить deterministic read-only report
Bind report to exact supplied refs, rule version, checks, omitted checks, owner answers and limitations. Same immutable inputs and rule versions must produce same classification.

## 10. Инварианты INV335-01–INV335-44

1. **INV335-01:** AL-335 is a read-only consumer-context compatibility audit.
2. **INV335-02:** every component resolves to one canonical owner.
3. **INV335-03:** exact owner-issued version refs are preserved.
4. **INV335-04:** version spaces of different owners are not numerically compared.
5. **INV335-05:** timestamp order alone does not establish version successor or causal order.
6. **INV335-06:** missing version relation remains UNKNOWN/INCOMPARABLE.
7. **INV335-07:** latest-version substitution is prohibited.
8. **INV335-08:** consumer purpose and task scope are explicit.
9. **INV335-09:** entity identity alignment requires explicit refs or mapping.
10. **INV335-10:** same labels do not establish same entity.
11. **INV335-11:** domain/environment applicability is checked.
12. **INV335-12:** valid-time and recorded-time remain distinct.
13. **INV335-13:** requested temporal interval must be covered or marked limited.
14. **INV335-14:** dependency edges retain owner and exact version refs.
15. **INV335-15:** dependency closure unknown is not COMPLETE.
16. **INV335-16:** owner compatibility declaration is required where contract demands it.
17. **INV335-17:** AL-335 does not invent canonical compatibility rules.
18. **INV335-18:** schema compatibility is not inferred from successful parsing.
19. **INV335-19:** transform/model compatibility is version-bound.
20. **INV335-20:** units and coordinate frames are not silently mixed.
21. **INV335-21:** provenance lineage is preserved.
22. **INV335-22:** AL-335 does not create or mutate provenance graph.
23. **INV335-23:** epistemic labels are preserved without promotion.
24. **INV335-24:** individual freshness does not imply bundle compatibility.
25. **INV335-25:** compatibility does not imply truth.
26. **INV335-26:** compatibility does not imply authorization.
27. **INV335-27:** freshness is owned by AL-058/AL-074/other canonical owner.
28. **INV335-28:** AL-335 does not compute TTL-based freshness.
29. **INV335-29:** owner consistency classes are preserved.
30. **INV335-30:** mixed snapshots are explicitly reported.
31. **INV335-31:** AL-335 does not create global snapshots or manifests.
32. **INV335-32:** branch conflict/merge remains AL-129 responsibility.
33. **INV335-33:** event identity and causal order remain canonical owner responsibility.
34. **INV335-34:** assessment comparability uses AL-331 owner contracts.
35. **INV335-35:** forecast model binding does not imply forecast reliability.
36. **INV335-36:** consumer eligibility is task/risk-specific, not global.
37. **INV335-37:** partial and unknown inputs are visible.
38. **INV335-38:** ineligible components are not silently discarded without report.
39. **INV335-39:** historical pinned context remains available for retrospective explanation under owner policy.
40. **INV335-40:** eligibility report is not a permission grant or execution command.
41. **INV335-41:** AL-335 creates no canonical version, event, snapshot or dependency record.
42. **INV335-42:** AL-335 creates no persistent SQL table, ledger, cache or worker.
43. **INV335-43:** AL-335 does not refresh, invalidate, revalidate, merge, commit or mutate source data.
44. **INV335-44:** same immutable inputs and rule versions produce deterministic report classification.

## 11. Failure taxonomy

- CONSUMER_SCOPE_UNRESOLVED
- OWNER_UNRESOLVED
- VERSION_REF_MISSING
- VERSION_SPACE_UNKNOWN
- VERSION_RELATION_INCOMPARABLE
- LATEST_SUBSTITUTION_ATTEMPT
- ENTITY_IDENTITY_MISMATCH
- TASK_SCOPE_MISMATCH
- DOMAIN_OUT_OF_SCOPE
- ENVIRONMENT_OUT_OF_SCOPE
- VALID_TIME_GAP
- RECORDED_TIME_CONFUSION
- TEMPORAL_ORDER_UNKNOWN
- DEPENDENCY_VERSION_MISMATCH
- COMPATIBILITY_CONTRACT_MISSING
- SCHEMA_INCOMPATIBLE
- TRANSFORM_VERSION_INCOMPATIBLE
- UNIT_MISMATCH
- COORDINATE_FRAME_MISMATCH
- PROVENANCE_GAP
- EPISTEMIC_STATUS_COLLAPSE
- FRESHNESS_VERDICT_MISSING
- CONSISTENCY_CLASS_TOO_WEAK
- SNAPSHOT_MEMBERSHIP_MISMATCH
- MIXED_VERSION_CONTEXT
- DEPENDENCY_CLOSURE_PARTIAL
- POLICY_SCOPE_UNRESOLVED
- ASSESSMENT_NOT_COMPARABLE
- FORECAST_MODEL_BINDING_MISMATCH
- OWNER_CONFIRMATION_REQUIRED
- HISTORICAL_ONLY
- AUTHORITY_OVERCLAIM
- UNAUTHORIZED_REFRESH_ATTEMPT

Severity: BLOCKING, MAJOR, MINOR, INFORMATIONAL. Severity describes impact on the declared consumer contract, not probability of truth or failure.

## 12. Метрики

- exact owner/version pin coverage;
- cross-owner compatibility declaration coverage;
- dependency closure coverage;
- applicability-envelope completeness;
- valid-time overlap coverage;
- mixed-version context detection rate;
- incomparable/unknown version relation rate;
- schema/model/transform compatibility coverage;
- provenance continuity coverage;
- epistemic-label preservation;
- consumer eligibility by purpose/risk class;
- owner-resolution latency (only if later measured by owner system);
- false-eligible rate under independently adjudicated fixtures;
- false-ineligible rate;
- partial/unknown disclosure rate;
- latest-version substitution violation count.

Every metric requires denominator, scope, source versions and known blind spots. A low UNKNOWN rate is not a quality target if it is achieved by guessing.

## 13. EXP-247 validation

EXP-247 defines 80 scenarios T247-001–T247-080:
- consumer purpose and exact version pins;
- owner-specific version spaces;
- timestamp vs causal order;
- entity/task/domain/environment/valid-time alignment;
- schema/model/transform/units/coordinate frames;
- provenance and epistemic status;
- individual freshness vs bundle compatibility;
- consistency classes and mixed snapshots;
- incomplete dependency closure;
- assessment/forecast binding;
- consumer-specific eligibility and owner routing;
- prohibitions on refresh, invalidation, merge, commit, authorization and persistent writes.

All scenarios are NOT_STARTED. No implementation or test execution is claimed.

## 14. Реализация и maturity

- **L1:** specification, Research 34 and EXP-247 written.
- **L2:** not implemented. No compatibility service, runtime gate, SQL table, global snapshot, cache or worker is claimed.
- **L3:** not independently validated.
- **L4:** not reached.

Future implementation requires owner-confirmed API/schema contracts. Prefer a pure/read-only consumer adapter using existing owner refs and returning dimension-level findings. Any actual gating decision remains with the consumer's canonical owner and policy authority.

No runtime inspection, SQL inspection, fixtures, tests, benchmarks, independent validation or GitHub Actions/CI execution is claimed.

## 15. Интеграционный маршрут

1. AL-073 provides task and WorkingState context refs.
2. AL-058 provides retrieval freshness and revalidation verdict refs.
3. AL-074 provides memory record/index versions, snapshot and watermark refs.
4. AL-113 provides WorldModelVersion, situation, temporal and coordinate applicability refs.
5. AL-050 provides provenance, evidence and applicability lineage.
6. AL-092 provides state consistency and transaction/snapshot guarantees.
7. AL-129 provides branch freshness and merge status.
8. AL-149/AL-333 provide event identity/time/causal semantic refs.
9. AL-331 provides assessment instrument/protocol/evaluation receipt comparability.
10. AL-329/AL-330 and forecast owners provide forecast model/version and governed revision refs.
11. AL-334 provides transition contract/authority distinctions.
12. AL-335 reports whether supplied refs can be consumed together for the exact task purpose; it routes gaps to owners and changes nothing.

**Итог:** AL-335 не пытается синхронизировать весь мозг в одну глобальную версию. Он проверяет, что конкретное решение опирается на согласованный и применимый набор версий, а несовместимости, неизвестность и исторические ограничения не исчезают при объединении данных из разных частей единого разума.
