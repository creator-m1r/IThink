# AL083-SW-OWNER-INTERFACE-COMPATIBILITY-001 — Проверка совместимости интерфейсов канонических владельцев знаний

**Parent:** AL083-SW-REASONING-ADMISSION-001  
**Profile owner:** existing AL-AR04-083 / AL083-SW owner  
**Maturity:** L1 / PROPOSED / OWNER_REVIEW_REQUIRED  
**Implementation:** NOT_IMPLEMENTED  
**Normative effect:** NONE until explicit owner approval

## 1. Назначение

Профиль определяет детерминированную процедуру проверки совместимости интерфейсов между AL083-SW и существующими каноническими владельцами знаний, доказательств, памяти, рассуждений, конфликтов, безопасности и решений. Проверка охватывает не только синтаксис схем, но и смысл полей, эпистемический класс, происхождение, область применимости, время, единицы измерения, переходы состояний, обработку неопределённости, полномочия, приватность, лицензии и эволюцию контрактов.

Цель — не добиться формального совпадения JSON-структур, а доказать, что **передача через конкретное направление интерфейса сохраняет все обязательные значения и ограничения**. Совместимость всегда относится к конкретным версиям производителя и потребителя, операции, направлению и scope.

## 2. Архитектурная граница

AL083-SW выполняет только package-scoped contract discovery references, pinning, сравнение, выявление несовместимости, ведение mapping/loss dossiers, подготовку owner-review requests и read-only assessment.

Профиль не создаёт:
- глобальный реестр контрактов или новый источник истины;
- новый каталог владельцев или систему полномочий;
- параллельную онтологию, World Model, claim registry, evidence store или memory;
- второй dependency index или механизм truth maintenance;
- собственный semantic-equivalence authority;
- автономную систему изменения схем, миграций, адаптеров, политик или данных.

Канонический владелец остаётся источником своей схемы, семантики, lifecycle, compatibility policy и approval. AL083 использует ссылки на его версии и решения, а не копирует authority.

## 3. Термины

- **Producer contract:** контракт, по которому источник формирует данные/события/результаты.
- **Consumer contract:** контракт, по которому получатель принимает и интерпретирует данные/события/результаты.
- **Interface surface:** конкретная операция, запись, событие, запрос, ответ, callback или lifecycle operation.
- **Directional compatibility:** результат для точной пары producer revision → consumer revision и направления передачи.
- **Field mapping:** явное сопоставление полей и их семантики, не основанное только на похожести имён.
- **Transformation:** документированное преобразование с preconditions, postconditions, authority, version и loss profile.
- **Semantic loss:** потеря или изменение значения, квалификатора, происхождения, scope, точности, uncertainty или authority.
- **Owner disposition:** решение канонического владельца по конкретному mapping, исключению, преобразованию или версии.
- **Compatibility assessment:** read-only вывод по конкретному package, operation, direction and scope.

## 4. Совместимость — многомерная, не бинарная

Проверяются независимые измерения:
1. identity, provenance and integrity;
2. schema dialect and structural validity;
3. field identity and mapping;
4. type, cardinality, nullability and constraints;
5. semantic denotation and epistemic class;
6. provenance and evidence lineage;
7. scope and applicability;
8. temporal and lifecycle semantics;
9. units, precision and coordinate frames;
10. state transitions and idempotency;
11. errors, abstention and partial results;
12. privacy, licensing, retention and data residency;
13. identity, authority and delegation;
14. directional evolution compatibility;
15. transformations, reversibility and loss;
16. owner review and exception governance.

PASS в одном измерении не компенсирует FAIL/UNKNOWN в другом. Нельзя сводить результат к одному similarity/confidence score.

## 5. Направленность проверки

Для версий A и B четыре направления независимы:
- producer A → consumer B;
- producer B → consumer A;
- consumer A expectations → producer B behavior;
- consumer B expectations → producer A behavior.

Для конкретного deployment/package обязательны только явно заявленные операции и направления, но каждый заявленный direction должен иметь отдельный результат. Непроверенное направление — UNKNOWN, не COMPATIBLE.

## 6. Владельцы и границы полномочий

| Домен | Канонический владелец | Что проверяет AL083 |
|---|---|---|
| Формальное рассуждение и solver semantics | AL-584 | Типы артефактов и точные contract references |
| Source-to-formalization fidelity | AL-598 | Сохранение смысловых потерь и исходной привязки |
| Formal evidence admission | AL-599 | Точная структура и обязательства formal handoff |
| Argument construction / interchange | AL-603 / AL-604 | Структура аргумента и lossless interchange |
| Belief revision / claim identity | AL-097 / AL-435 | Сохранение revision identity и статусов |
| Truth maintenance / dependency index | AL-186.54–.56 | Ссылки и статусы owner-native |
| Cross-owner dependency impact | AL-600 | Маршрут drift/impact запросов |
| Evidence / provenance | AL-479 / AL-520 / AL-050 | Сохранение appraisal и lineage references |
| Contradictions / semantic conflict | AL-521 / AL-067 | Сохранение конфликтующих значений и маршрутизация |
| Uncertainty / abstention | AL-601 / AL-107 | Сохранение unknown/error/partial semantics |
| Scientific model adequacy | AL-041 | Сохранение empirical scope and assumptions |
| Safety ACO / runtime closure | AL-624 | Строгое сохранение safety obligations и owner gates |
| Candidate promotion / long-term memory | AL-588 / AL-074 | Запрет несанкционированной promotion/write |
| Single World Model | AL-113 | Запрет создания второй модели мира |
| Decision / action / execution | AL-072 / AL-575 / AL-586 | Сохранение trace, authority and transition boundaries |

Таблица — карта маршрутизации, а не доказательство существования уже реализованных API. Конкретные URI, версии, dialects, payloads, trust roots, compatibility windows и owner adapters должны быть подтверждены самими владельцами. Неизвестный интерфейс остаётся integration blocker.

## 7. Модель результатов

Для каждой пары контрактов, операции и направления:
- **COMPATIBLE_FOR_DECLARED_DIRECTION** — все обязательные проверки завершены и доказательства достаточны только для указанного направления и scope.
- **CONDITIONALLY_COMPATIBLE** — есть явные owner-approved условия, сроки и ограничения; они остаются обязательными.
- **INCOMPATIBLE** — доказана несовместимость хотя бы одного обязательного измерения.
- **UNKNOWN** — отсутствует обязательная информация или невозможно определить семантику.
- **BLOCKED** — запрещённая передача, нарушение authority/privacy/safety или невыполненное обязательное owner gate.
- **STALE** — контракт, transform, policy, trust evidence или owner disposition изменились после фиксации оценки.
- **NOT_RUN** — оценка не выполнялась.

Структурный валидатор может вернуть STRUCTURALLY_VALID, но это не compatibility verdict. Совместимость не является разрешением на merge, execution, migration, deployment, memory write или knowledge promotion.

## 8. Полный алгоритм

1. Зафиксировать AL083 ChangeRecord, package digest, требуемые операции, producer/consumer и направления.
2. Найти только канонические owner contract references; подтвердить owner identity и authority.
3. Зафиксировать точные contract IDs, versions, immutable revisions, digests, dialects и effective intervals.
4. Перечислить все input/output/event/query/command/lifecycle surfaces, которые реально используются.
5. Проверить structural schema dialect, vocabularies, references и constraints.
6. Сопоставить field identities, types, cardinality, nullability, defaults, enums и bounds.
7. Проверить смысл, эпистемический класс, polarity, modality, actor, qualifiers и relation semantics.
8. Проверить происхождение, source snapshot, derivation lineage, signatures и shared-origin dependence.
9. Сравнить scope, jurisdiction, environment, repository revision, time interval, population and intended use.
10. Проверить units, dimensions, precision, tolerances, coordinate frames and error bounds.
11. Сопоставить lifecycle states, transitions, retries, idempotency, ordering and concurrency.
12. Проверить ошибки, UNKNOWN, PARTIAL, NOT_RUN, BLOCKED, CONFLICT, STALE, timeout, cancellation and abstention.
13. Проверить privacy, licensing, retention, redaction, purpose and residency constraints.
14. Проверить authority identity, delegation, policy, scope, validity and revocation.
15. Для каждого transform определить reversibility, semantic loss, pre/postconditions and owner approval.
16. Рассчитать directional results separately; never infer symmetric compatibility.
17. Подготовить owner resolution packets для всех semantic ambiguities and exceptions.
18. Собрать owner-native dispositions и проверить точную версию, scope, authority and validity.
19. Сформировать package-local CompatibilityAssessment и связать его с существующим ValidationAssessmentReceipt/ChangeRecord.
20. При drift создать новую оценку и ссылку supersession; прежнюю оценку не перезаписывать.

## 9. Подробные процедуры

### AL083.OIC.01 — Contract discovery and owner authority

**Purpose:** Contract discovery and owner authority.

**Inputs:** Owner registry references, interface declarations, contract IDs, versions, lifecycle and authority receipts.

**Operations:** Resolve the declared native owner; discover its canonical contract URI/reference, exact version, schema dialect, semantic profile, lifecycle, authority scope and supported operations. Do not select an interface by filename or name similarity.

**Output:** Pinned InterfaceContractBinding set and unresolved owner/interface list.

**Failure and recovery:** Missing, duplicate, inaccessible or unauthorized contract yields UNKNOWN/BLOCKED; no guessed fallback.

**Verification obligation:** Every binding resolves to one declared owner and exact immutable contract revision.

### AL083.OIC.02 — Contract identity and content pinning

**Purpose:** Contract identity and content pinning.

**Inputs:** Contract IDs, versions, immutable revision IDs, digests, signatures and source references.

**Operations:** Bind owner identity, contract identity, version, revision, digest algorithm, canonical serialization, signature/trust evidence, publication state and effective interval.

**Output:** Contract identity envelope and integrity findings.

**Failure and recovery:** Digest/signature mismatch, mutable reference or untrusted issuer blocks semantic compatibility assessment.

**Verification obligation:** Re-fetching the same pinned revision yields identical identity and content digest.

### AL083.OIC.03 — Interface surface inventory

**Purpose:** Interface surface inventory.

**Inputs:** Input/output records, events, commands, query projections, callbacks, error types and lifecycle operations.

**Operations:** Enumerate every consumed and produced surface, operation, field, cardinality, default, nullability, ordering, idempotency, side effect and error behavior; distinguish required from optional surface.

**Output:** Typed interface surface inventory and uncovered-surface register.

**Failure and recovery:** Unenumerated mandatory surface or undocumented side effect remains UNKNOWN.

**Verification obligation:** Every used operation is mapped to a declared contract surface.

### AL083.OIC.04 — Schema dialect and structural validation compatibility

**Purpose:** Schema dialect and structural validation compatibility.

**Inputs:** JSON Schema or other declared schema dialect, vocabularies, references, formats, constraints and extension keywords.

**Operations:** Identify exact dialect/version and vocabularies; resolve refs under declared policy; compare required/properties/items/oneOf/anyOf/allOf/enum/const/format/pattern/bounds and unevaluated/additional property behavior.

**Output:** Structural compatibility matrix and unresolved dialect/keyword list.

**Failure and recovery:** Unknown dialect, unsupported vocabulary or unresolved mandatory ref prevents PASS classification.

**Verification obligation:** Structural results are reproducible against pinned schema artifacts.

### AL083.OIC.05 — Field identity and mapping

**Purpose:** Field identity and mapping.

**Inputs:** Canonical field identifiers, names, aliases, paths, types, units, descriptions and owner semantic definitions.

**Operations:** Map producer fields to consumer fields using exact identifiers and owner-approved mappings; treat name similarity as a discovery hint only. Record one-to-one, one-to-many, many-to-one, absent and ambiguous mappings.

**Output:** FieldMapping inventory with mapping rationale and owner approval references.

**Failure and recovery:** Ambiguous or unmapped mandatory field blocks; implicit coercion is forbidden.

**Verification obligation:** Every consumed field has an explicit mapping and semantic source.

### AL083.OIC.06 — Type and cardinality compatibility

**Purpose:** Type and cardinality compatibility.

**Inputs:** Primitive/compound types, discriminators, unions, collection bounds, null/missing/empty semantics.

**Operations:** Compare accepted value sets, numeric ranges, precision, signedness, enum evolution, collection cardinality, tuple/object shape, discriminators and recursive types.

**Output:** Type compatibility findings by field and operation.

**Failure and recovery:** Narrowing, overflow, lossy coercion or null/missing conflation blocks unless explicit reviewed transformation exists.

**Verification obligation:** Every accepted producer value has defined consumer handling or explicit rejection.

### AL083.OIC.07 — Semantic meaning and epistemic class compatibility

**Purpose:** Semantic meaning and epistemic class compatibility.

**Inputs:** Field definitions, proposition kinds, epistemic classes, modal force, actor/role, qualifiers and relation semantics.

**Operations:** Compare denotation, normative/deontic force, temporal/aspectual qualifiers, epistemic status, source/derived distinction, actor attribution, polarity, modality and relation direction; route semantic equivalence to canonical owner assessment.

**Output:** Semantic compatibility findings and owner review requests.

**Failure and recovery:** Textual similarity or matching field type cannot establish semantic equivalence; unresolved meaning is UNKNOWN.

**Verification obligation:** No field mapping changes proposition identity, modality, polarity or epistemic class silently.

### AL083.OIC.08 — Provenance and evidence lineage compatibility

**Purpose:** Provenance and evidence lineage compatibility.

**Inputs:** EvidenceRef, source snapshots, origin groups, derivation lineage, signatures and chain-of-custody records.

**Operations:** Verify that source identity, origin, capture time, derivation chain, digest, signature, shared-origin/dependence and revocation semantics survive the interface mapping.

**Output:** Provenance preservation matrix.

**Failure and recovery:** Lost or rewritten provenance on mandatory evidence blocks admission; a citation URL alone is insufficient.

**Verification obligation:** Every provenance-bearing input retains an owner-resolvable lineage.

### AL083.OIC.09 — Scope and applicability compatibility

**Purpose:** Scope and applicability compatibility.

**Inputs:** Repository/revision/path, jurisdiction, domain, environment, time interval, unit, population and intended use.

**Operations:** Compare scope dimensions and exact intersection; verify no consumer expands scope, removes qualifiers or treats partial overlap as universal applicability.

**Output:** Scope transformation matrix and excluded/unknown dimensions.

**Failure and recovery:** Scope widening or qualifier loss blocks; unresolved critical dimension remains UNKNOWN.

**Verification obligation:** Output scope is no broader than the intersection of input scope and receiving owner authority.

### AL083.OIC.10 — Temporal and version lifecycle compatibility

**Purpose:** Temporal and version lifecycle compatibility.

**Inputs:** Effective time, observation time, expiry, supersession, revocation, schema lifecycle and compatibility window.

**Operations:** Compare event time vs processing time, timezone/clock basis, validity intervals, expiry, supersession, revocation, deprecation and retention semantics.

**Output:** Temporal/lifecycle compatibility report.

**Failure and recovery:** Timestamp basis mismatch or lost expiry/revocation semantics blocks safety- or validity-relevant use.

**Verification obligation:** Stale and revoked inputs remain distinguishable from absent and current records.

### AL083.OIC.11 — Units, quantities and coordinate systems

**Purpose:** Units, quantities and coordinate systems.

**Inputs:** Quantity kinds, units, scales, reference frames, tolerances, rounding and conversion policies.

**Operations:** Verify dimensions, unit identifiers, scale, precision, tolerance, rounding, coordinate frame, handedness, origin and transformation provenance; conversions require explicit owner-approved exact or bounded transform.

**Output:** Unit/frame mapping and conversion proof references.

**Failure and recovery:** Dimension mismatch, unknown unit or unbounded error blocks; numeric equality is not unit equivalence.

**Verification obligation:** Converted values preserve declared dimensional meaning and quantified error bounds.

### AL083.OIC.12 — Lifecycle and state-transition compatibility

**Purpose:** Lifecycle and state-transition compatibility.

**Inputs:** Record states, state machines, transitions, terminal states, retries, idempotency and event ordering.

**Operations:** Compare state names and semantics, allowed transitions, monotonicity, terminality, replay, retries, duplicate delivery, ordering and concurrency assumptions.

**Output:** State-transition compatibility graph and traceability matrix.

**Failure and recovery:** Unknown transition, illegal state coercion or duplicate side effect blocks.

**Verification obligation:** Every producer state/transition consumed by the receiver has an explicit compatible interpretation.

### AL083.OIC.13 — Error, abstention and partial-result compatibility

**Purpose:** Error, abstention and partial-result compatibility.

**Inputs:** Error taxonomy, UNKNOWN, NOT_RUN, PARTIAL, BLOCKED, CONFLICT, STALE, timeout, cancellation and resource exhaustion.

**Operations:** Compare success/failure/unknown distinctions, retryability, partial outputs, abstention reasons, resource exhaustion and unsupported-operation outcomes; prohibit conversion of uncertainty into success.

**Output:** Error/abstention preservation matrix.

**Failure and recovery:** Collapsing UNKNOWN/timeout/partial into success or false is incompatible.

**Verification obligation:** Every non-success state remains distinguishable after round-trip.

### AL083.OIC.14 — Security, privacy and licensing compatibility

**Purpose:** Security, privacy and licensing compatibility.

**Inputs:** Classification, access policy, purpose limitation, redaction, consent, retention, license and data residency constraints.

**Operations:** Compare producer obligations with consumer capabilities and storage/processing scope; verify least privilege, purpose, redaction, deletion/retention, license and jurisdiction constraints.

**Output:** Security/privacy/license compatibility decision references.

**Failure and recovery:** Consumer capability weaker than mandatory obligation blocks; no sensitive payload copied to test fixtures without authorization.

**Verification obligation:** All restrictions are preserved or made stricter, never silently relaxed.

### AL083.OIC.15 — Authorization and authority-scope compatibility

**Purpose:** Authorization and authority-scope compatibility.

**Inputs:** Issuer identity, role, delegation, capability, policy version, scope, validity and revocation.

**Operations:** Verify that the receiving interface accepts the exact authority evidence type and that identity, role, delegation chain, purpose, scope and validity are preserved.

**Output:** Authority binding compatibility matrix.

**Failure and recovery:** Untrusted, expired, revoked or scope-mismatched authority is not accepted.

**Verification obligation:** No interface transformation creates, broadens or fabricates authority.

### AL083.OIC.16 — Evolution and directional compatibility

**Purpose:** Evolution and directional compatibility.

**Inputs:** Old/new producer and consumer contract revisions, compatibility declarations and support windows.

**Operations:** Evaluate separately old-producer→new-consumer, new-producer→old-consumer, old-consumer→new-producer and new-consumer→old-producer. Distinguish additive optional extension from required-field, enum, semantic or behavior change.

**Output:** Directional compatibility matrix with explicit consumer/producer versions.

**Failure and recovery:** A single undirected COMPATIBLE label is prohibited; untested direction remains UNKNOWN.

**Verification obligation:** Every compatibility claim names exact from/to revisions and direction.

### AL083.OIC.17 — Transformation and semantic-loss accounting

**Purpose:** Transformation and semantic-loss accounting.

**Inputs:** Field maps, adapters, canonicalization, defaults, redaction, aggregation and conversion rules.

**Operations:** For each transformation record input/output type, semantics, preconditions, postconditions, reversibility, information loss, error bound, authority approval, implementation identity and verification evidence.

**Output:** Transformation ledger with loss budget and reversible/irreversible classification.

**Failure and recovery:** Unbounded or unapproved semantic loss blocks; no silent defaults or inferred values.

**Verification obligation:** Round-trip is claimed only when a reversible mapping is proven for the declared domain.

### AL083.OIC.18 — Negotiation and owner resolution

**Purpose:** Negotiation and owner resolution.

**Inputs:** Compatibility findings, owner contacts, policy constraints, proposed alternatives and review authority.

**Operations:** Prepare a typed issue packet for each owning party; propose alternatives without applying them; obtain explicit owner dispositions for semantic mappings, exceptions, deprecations and migration windows.

**Output:** Owner resolution packet and immutable dispositions.

**Failure and recovery:** Silence, timeout or partial response is not approval; AL083 cannot amend another owner's contract.

**Verification obligation:** Every accepted exception or mapping is owner-authorized and scope/time bound.

### AL083.OIC.19 — Package-level compatibility decision

**Purpose:** Package-level compatibility decision.

**Inputs:** Pinned contracts, field mappings, semantic findings, transformations, owner dispositions and target use.

**Operations:** Aggregate per-surface findings into package-local outcome: COMPATIBLE_FOR_DECLARED_DIRECTION, CONDITIONALLY_COMPATIBLE, INCOMPATIBLE, UNKNOWN, BLOCKED, STALE or NOT_RUN; preserve each blocker and direction.

**Output:** CompatibilityAssessment linked to existing ChangeRecord and ValidationAssessmentReceipt.

**Failure and recovery:** No global contract health verdict; unresolved mandatory issue prevents COMPATIBLE.

**Verification obligation:** Outcome can be reconstructed from exact contract versions and findings.

### AL083.OIC.20 — Drift detection, invalidation and historical replay

**Purpose:** Drift detection, invalidation and historical replay.

**Inputs:** Previously assessed contracts, new revisions, owner notices, mappings, transforms and assessment receipts.

**Operations:** Compare new revisions to pinned baselines; identify affected fields/operations; invalidate only dependent assessments using canonical dependency owners; preserve old results and replay context.

**Output:** Drift impact report, stale frontier and immutable compatibility history.

**Failure and recovery:** No automatic migration, schema rewrite or global dependency recomputation; unknown impact remains UNKNOWN.

**Verification obligation:** Every new assessment supersedes by link and preserves the exact earlier decision context.

## 10. Transformation and semantic-loss dossier

Каждый transform должен описывать:
- immutable transform identity/version/digest;
- exact input/output contract revisions and direction;
- source and target field identities;
- preconditions, postconditions and invariants;
- semantic class and epistemic class before/after;
- defaulting, normalization, aggregation, redaction and unit conversions;
- reversibility domain and round-trip guarantee, if any;
- error bounds and precision loss;
- dropped, merged, inferred or synthesized information;
- privacy/license/retention impact;
- owner approval and implementation evidence.

Transform without owner-approved semantics is a proposal, not an active adapter. AL083 does not execute or activate transformations.

## 11. Owner review and exception governance

Owner review packet includes exact contract revisions, direction, operation, scope, affected fields, semantic differences, provenance impact, proposed mappings, transform dossier, tests/evidence if available, unknowns, expiry and rollback implications.

Owner disposition vocabulary:
- ACCEPTED_FOR_SCOPE;
- ACCEPTED_WITH_CONDITIONS;
- REJECTED;
- RETURNED_FOR_REVIEW;
- NOT_APPLICABLE_WITH_REASON;
- UNKNOWN;
- BLOCKED;
- STALE;
- SUPERSEDED.

No implicit waiver, default acceptance, timeout acceptance or model-generated approval. Exceptions cannot broaden owner authority or outlive their validity interval.

## 12. Drift and invalidation

Drift sources include schema revisions, vocabulary/dialect changes, semantic definitions, field meaning, enum values, units, transform code, owner policy, privacy classification, trust roots, authority revocation, lifecycle changes and source provenance changes.

Drift analysis is restricted to package-relevant surfaces. Canonical dependency/impact owners perform authoritative downstream impact closure. If the affected frontier cannot be resolved, report UNKNOWN/PARTIAL. A new assessment supersedes by explicit reference; it does not rewrite the prior assessment.

## 13. Read-only projections

1. CanonicalOwnerContractInventory
2. PinnedContractIdentityMatrix
3. InterfaceSurfaceCoverage
4. SchemaDialectCompatibility
5. FieldIdentityAndMappingMatrix
6. TypeAndCardinalityCompatibility
7. EpistemicAndSemanticCompatibility
8. ProvenanceLineagePreservation
9. ScopeApplicabilityMatrix
10. TemporalLifecycleCompatibility
11. UnitsAndCoordinateFrameCompatibility
12. StateTransitionCompatibility
13. ErrorAndAbstentionPreservation
14. PrivacyLicenseAndRetentionCompatibility
15. AuthorityScopeCompatibility
16. DirectionalEvolutionCompatibility
17. TransformationLossLedger
18. OwnerResolutionAndExceptionRegister
19. ContractDriftImpactFrontier
20. PackageCompatibilityAssessmentHistory

Projections are calculated from pinned contract references, findings and owner dispositions. They are not mutable registries and cannot update canonical owner contracts.

## 14. Normative invariants

- **OIC-INV-001:** Every interface contract has one canonical owner or an explicit multi-owner governance contract.
- **OIC-INV-002:** Producer identity and consumer identity are explicit.
- **OIC-INV-003:** Contract identity is distinct from contract display name.
- **OIC-INV-004:** Contract version is distinct from revision identity.
- **OIC-INV-005:** Every assessment pins exact contract revisions.
- **OIC-INV-006:** Every pinned contract has an integrity digest.
- **OIC-INV-007:** Digest algorithm and canonicalization profile are declared.
- **OIC-INV-008:** Mutable URLs are not sufficient contract identity.
- **OIC-INV-009:** An untrusted issuer cannot establish owner authority.
- **OIC-INV-010:** Owner authority is checked independently of schema validity.
- **OIC-INV-011:** Contract lifecycle and effective interval are explicit.
- **OIC-INV-012:** Deprecated does not mean immediately invalid unless owner policy says so.
- **OIC-INV-013:** Revoked contracts cannot authorize new compatibility claims.
- **OIC-INV-014:** Historical revoked contracts remain available for replay.
- **OIC-INV-015:** Every used interface operation is enumerated.
- **OIC-INV-016:** Every consumed and produced surface is classified.
- **OIC-INV-017:** Undocumented side effects remain UNKNOWN.
- **OIC-INV-018:** Missing operation documentation is not inferred from examples.
- **OIC-INV-019:** Schema dialect is exact and explicit.
- **OIC-INV-020:** Unknown schema vocabulary cannot be silently ignored.
- **OIC-INV-021:** Unresolved mandatory references block structural compatibility.
- **OIC-INV-022:** Structural validation is not semantic validation.
- **OIC-INV-023:** Schema-valid data may still be semantically incompatible.
- **OIC-INV-024:** Schema-invalid data cannot be admitted as structurally compatible.
- **OIC-INV-025:** Field names are not field identities.
- **OIC-INV-026:** Text similarity is only a discovery hint.
- **OIC-INV-027:** Every mandatory field has an explicit mapping.
- **OIC-INV-028:** Ambiguous field mapping blocks compatibility.
- **OIC-INV-029:** Implicit coercion is prohibited.
- **OIC-INV-030:** Defaults require explicit owner semantics and approval.
- **OIC-INV-031:** Missing, null and empty are distinct unless contract says otherwise.
- **OIC-INV-032:** Zero and absent are distinct unless contract says otherwise.
- **OIC-INV-033:** Enum expansion is evaluated directionally.
- **OIC-INV-034:** Enum narrowing is treated as potentially breaking.
- **OIC-INV-035:** Numeric precision and signedness are compared.
- **OIC-INV-036:** Overflow behavior is explicit.
- **OIC-INV-037:** Collection cardinality and ordering are compared.
- **OIC-INV-038:** Union/discriminator semantics are preserved.
- **OIC-INV-039:** Recursive schemas have bounded, explicit reference handling.
- **OIC-INV-040:** Epistemic class is distinct from structural type.
- **OIC-INV-041:** SOURCE_ASSERTED cannot silently become DEDUCED.
- **OIC-INV-042:** DEDUCED cannot silently become OWNER_ACCEPTED.
- **OIC-INV-043:** UNKNOWN cannot be coerced to false, zero or empty.
- **OIC-INV-044:** DISPUTED cannot be coerced to accepted.
- **OIC-INV-045:** REVOKED_OR_STALE cannot be consumed as current.
- **OIC-INV-046:** Polarity and negation are preserved.
- **OIC-INV-047:** Modal and deontic force are preserved.
- **OIC-INV-048:** Actor and role attribution are preserved.
- **OIC-INV-049:** Temporal qualifiers are preserved.
- **OIC-INV-050:** Quantifiers and cardinality qualifiers are preserved.
- **OIC-INV-051:** Necessity and sufficiency are not conflated.
- **OIC-INV-052:** Correlation and causation are not conflated.
- **OIC-INV-053:** Semantic equivalence is determined by the canonical semantic owner.
- **OIC-INV-054:** Pragmatic similarity is not equivalence.
- **OIC-INV-055:** Directional entailment is not symmetric equivalence.
- **OIC-INV-056:** Refinement is not identity.
- **OIC-INV-057:** Provenance is not replaced by a bare citation.
- **OIC-INV-058:** Evidence origin groups are preserved.
- **OIC-INV-059:** Shared source dependence remains visible.
- **OIC-INV-060:** Derivation lineage remains resolvable.
- **OIC-INV-061:** Signatures and digest evidence are not silently dropped.
- **OIC-INV-062:** Source capture time and processing time remain distinct.
- **OIC-INV-063:** Scope dimensions are compared independently.
- **OIC-INV-064:** Partial scope overlap is not universal applicability.
- **OIC-INV-065:** Scope widening is prohibited without owner approval.
- **OIC-INV-066:** Jurisdiction is not inferred from language.
- **OIC-INV-067:** Repository revision and path are exact where applicable.
- **OIC-INV-068:** Time interval and validity basis are preserved.
- **OIC-INV-069:** Timezone and clock source are explicit.
- **OIC-INV-070:** Expiry is not dropped during mapping.
- **OIC-INV-071:** Supersession is not deletion.
- **OIC-INV-072:** Revocation is not absence.
- **OIC-INV-073:** Unknown time is not treated as timeless.
- **OIC-INV-074:** Unit identity is not inferred from numeric magnitude.
- **OIC-INV-075:** Dimensionally incompatible quantities are rejected.
- **OIC-INV-076:** Conversion requires an explicit transformation.
- **OIC-INV-077:** Conversion precision and error bounds are recorded.
- **OIC-INV-078:** Coordinate frame and handedness are explicit.
- **OIC-INV-079:** Rounding policy is part of quantity semantics.
- **OIC-INV-080:** State names do not prove state equivalence.
- **OIC-INV-081:** Every consumed state transition has explicit mapping.
- **OIC-INV-082:** Terminal states remain terminal where required.
- **OIC-INV-083:** Idempotency semantics are preserved.
- **OIC-INV-084:** Retry behavior cannot duplicate side effects.
- **OIC-INV-085:** Event ordering assumptions are explicit.
- **OIC-INV-086:** Concurrency assumptions are explicit.
- **OIC-INV-087:** UNKNOWN remains distinct from ERROR.
- **OIC-INV-088:** NOT_RUN remains distinct from FAIL.
- **OIC-INV-089:** PARTIAL remains distinct from COMPLETE.
- **OIC-INV-090:** BLOCKED remains distinct from REJECTED.
- **OIC-INV-091:** CONFLICT remains distinct from INCOMPATIBLE.
- **OIC-INV-092:** STALE remains distinct from REVOKED.
- **OIC-INV-093:** Timeout is not success.
- **OIC-INV-094:** Resource exhaustion is not success.
- **OIC-INV-095:** Abstention reason is preserved.
- **OIC-INV-096:** Unsupported operation remains unsupported.
- **OIC-INV-097:** Partial outputs carry completeness metadata.
- **OIC-INV-098:** Privacy classification is preserved or strengthened.
- **OIC-INV-099:** Purpose limitation cannot be weakened.
- **OIC-INV-100:** Retention and deletion obligations survive transfer.
- **OIC-INV-101:** Redaction scope and reason remain auditable.
- **OIC-INV-102:** Licensing restrictions survive transformations.
- **OIC-INV-103:** Data residency constraints remain explicit.
- **OIC-INV-104:** Sensitive test fixtures require authorization.
- **OIC-INV-105:** Consumer capability cannot weaken mandatory producer obligations.
- **OIC-INV-106:** Authority identity is not reconstructed from a role label.
- **OIC-INV-107:** Delegation chain is preserved.
- **OIC-INV-108:** Authority scope cannot widen through mapping.
- **OIC-INV-109:** Expired or revoked authority is rejected.
- **OIC-INV-110:** Policy version is pinned.
- **OIC-INV-111:** Compatibility is directional.
- **OIC-INV-112:** All four producer/consumer evolution directions are evaluated independently when claimed.
- **OIC-INV-113:** Untested direction remains UNKNOWN.
- **OIC-INV-114:** Additive optional fields are not assumed safe if semantics or privacy change.
- **OIC-INV-115:** Required-field addition is evaluated as a breaking change for old producers.
- **OIC-INV-116:** Unknown enum values have explicit receiver behavior.
- **OIC-INV-117:** Unknown extension fields are preserved or rejected by declared policy.
- **OIC-INV-118:** Opaque retention does not authorize semantic interpretation.
- **OIC-INV-119:** Lossless round-trip is claimed only with proof for the declared domain.
- **OIC-INV-120:** Lossy transform has a quantified or enumerated loss dossier.
- **OIC-INV-121:** Transformation identity and version are pinned.
- **OIC-INV-122:** Transformation preconditions and postconditions are explicit.
- **OIC-INV-123:** Transform authority is owner-approved.
- **OIC-INV-124:** Semantic loss cannot be hidden in default values.
- **OIC-INV-125:** Every compatibility finding references exact fields/operations.
- **OIC-INV-126:** Every finding includes direction and scope.
- **OIC-INV-127:** Every finding has evidence and limitations.
- **OIC-INV-128:** Owner exception has exact scope and validity interval.
- **OIC-INV-129:** Owner silence is not approval.
- **OIC-INV-130:** Partial owner review is not complete approval.
- **OIC-INV-131:** Owner disagreement remains CONFLICT.
- **OIC-INV-132:** AL083 cannot edit another owner's contract.
- **OIC-INV-133:** AL083 cannot declare another owner schema canonical.
- **OIC-INV-134:** AL083 cannot mint a new owner identity.
- **OIC-INV-135:** AL083 cannot create a global contract registry.
- **OIC-INV-136:** AL083 cannot create a second ontology or World Model.
- **OIC-INV-137:** AL083 cannot create a shadow epistemic claim registry.
- **OIC-INV-138:** AL083 cannot create a second dependency index.
- **OIC-INV-139:** AL083 cannot create a second evidence or provenance store.
- **OIC-INV-140:** AL083 cannot create a shadow authority service.
- **OIC-INV-141:** AL083 cannot execute automatic migrations.
- **OIC-INV-142:** AL083 cannot activate adapters or transformations.
- **OIC-INV-143:** AL083 cannot write long-term memory.
- **OIC-INV-144:** AL083 cannot promote candidate knowledge or skills.
- **OIC-INV-145:** AL083 cannot authorize actions.
- **OIC-INV-146:** Package-level outcome is not global contract health.
- **OIC-INV-147:** COMPATIBLE_FOR_DECLARED_DIRECTION names exact versions and direction.
- **OIC-INV-148:** CONDITIONALLY_COMPATIBLE preserves all conditions.
- **OIC-INV-149:** INCOMPATIBLE is not softened by confidence scores.
- **OIC-INV-150:** UNKNOWN is not silently converted to compatible.
- **OIC-INV-151:** BLOCKED preserves non-waivable blockers.
- **OIC-INV-152:** NOT_RUN is not pass or fail.
- **OIC-INV-153:** Material contract drift invalidates dependent assessments.
- **OIC-INV-154:** Unknown drift impact remains UNKNOWN.
- **OIC-INV-155:** Historical assessments are immutable.
- **OIC-INV-156:** New assessments link to superseded assessments.
- **OIC-INV-157:** Replay uses original contract and transform versions.
- **OIC-INV-158:** Read-only projections do not mutate owner records.
- **OIC-INV-159:** Schema parsing does not establish meta-schema validity.
- **OIC-INV-160:** Schema meta-validation does not establish semantic compatibility.
- **OIC-INV-161:** Static examples do not establish runtime compatibility.
- **OIC-INV-162:** Runtime compatibility claims require declared implementation and evidence.
- **OIC-INV-163:** Tests apply only to exact tested versions and direction.
- **OIC-INV-164:** Test pass cannot waive owner approval.
- **OIC-INV-165:** Compatibility cannot grant merge or deployment permission.
- **OIC-INV-166:** Safety-related interface changes require exact AL-624 owner evidence.
- **OIC-INV-167:** Formal proof interfaces remain owned by AL-584/599.
- **OIC-INV-168:** Argument interchange remains owned by AL-603/604.
- **OIC-INV-169:** Belief and claim revisions remain owned by AL-097/435.
- **OIC-INV-170:** Dependency impact remains owned by AL-600 and AL-186.54-.56.
- **OIC-INV-171:** Evidence appraisal and provenance remain owned by AL-479/520/050.
- **OIC-INV-172:** Contradiction and semantic conflict remain owned by AL-521/067.
- **OIC-INV-173:** Uncertainty and abstention remain owned by AL-601/107.
- **OIC-INV-174:** Memory and candidate promotion remain owned by AL-074/588.
- **OIC-INV-175:** Decision and action authority remain owned by AL-072/575/586.
- **OIC-INV-176:** Every assessment is traceable to an existing AL083 ChangeRecord.
- **OIC-INV-177:** Every unresolved question remains visible at closeout.

## 15. Schema and validator integration

The contract schema adds five reusable nested definitions: InterfaceContractBinding, InterfaceSurfaceBinding, FieldCompatibilityMapping, CompatibilityFinding and CompatibilityAssessment. Existing SoftwareChangePackage can reference interface bindings and assessments; existing ValidationAssessmentReceipt can carry the package-scoped compatibility assessment. Root record count remains 16. No new root record, global registry or authority is created.

## 16. Validation boundary

The separate validation plan contains 100 prospective scenarios OIC-001…OIC-100, all NOT_STARTED. Structural JSON parsing and internal reference checks are reported separately from JSON Schema meta-validation, semantic compatibility, owner approval and runtime adapter behavior.

No schema registry, contract discovery service, semantic comparator, adapter, migration engine, owner API, SQL persistence or runtime validator is implemented by this profile.

## 17. Maturity and owner decisions

Status remains L1 / PROPOSED / OWNER_REVIEW_REQUIRED. Before implementation, the AL-083 owner and each receiving owner must approve:
1. canonical contract reference and identity format;
2. supported schema dialects and vocabularies;
3. exact interface surfaces and operation inventory;
4. semantic field identity and mapping authority;
5. compatibility direction policy and support windows;
6. epistemic/provenance/scope/time/unit preservation rules;
7. transform and loss-budget policy;
8. security, privacy, licensing and retention constraints;
9. owner disposition, exceptions and revocation protocol;
10. drift notification and AL-600 dependency-impact integration;
11. validator/schema dialect and test evidence requirements;
12. implementation, deployment and operational controls.

No upstream PR is merged, no owner decision is inferred, and no policy is activated.


## 19. Transformation-chain admission handoff

AL083-SW-TRANSFORMATION-CHAIN-ASSURANCE-001 is a package-level closure check over existing owner-native receipts. It does not replace AL-148 (typed semantic IR/canonicalization), AL-530 (compositional transformation contracts/receipts), AL-513 (cross-representation correspondence/invariance), AL-601 (uncertainty preservation/handoff), AL-209 (representation selection), AL-055 (canonical meaning) or AL-436 (integrated understanding).

It checks that declared hops and boundaries form a complete, version-pinned, scope-bounded path and that mandatory owner receipts remain continuous from source to terminal output. It does not compute transformations or certify semantic equivalence itself. A local hop receipt cannot substitute for end-to-end chain closure. Missing intermediate artifacts, hidden branches, unacknowledged loss, changed owner receipts or invalidated scope require a new package assessment. Previous assessments remain immutable.
