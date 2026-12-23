# AL-AR04-340 — Cross-Owner Claim Lineage & Epistemic Status Continuity Audit

**ID:** AL-AR04-340  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-339  
**Research:** 39  
**Validation:** EXP-252  
**Normative invariant:** ITHINK_NO_SIMPLIFICATION = TRUE  
**Architecture invariant:** one Cognitive Identity, one shared Working State, one canonical World Model and one governed long-term memory system. AL-340 is a bounded internal audit competency, not another agent, memory or source of truth.

---

## 1. Назначение

AL-340 задаёт read-only аудит непрерывности идентичности утверждений, их доказательных связей, семантических ограничений и эпистемического статуса при передаче результатов между уже существующими владельцами IThink.

Проверяемая сквозная цепочка может включать:

1. извлечение и контекстную сборку — AL-043;
2. проверку первичных evidence — AL-053;
3. синтез доказательств и анализ противоречий — AL-054;
4. claim-aware reasoning and answer verification — AL-044;
5. независимую научную оценку claim — AL-261;
6. интеграцию научных результатов и derived insight — AL-272-40, AL-239, AL-272-67;
7. построение живого ответа и claim-to-text binding — AL-274.

Это не обязательная линейная последовательность: конкретный путь зависит от типа задачи и владельцев. AL-340 проверяет только фактически объявленные handoff relations и не требует прохождения не относящихся к задаче стадий.

AL-340 отвечает на вопросы:
- сохранился ли точный identity/version claim при передаче между владельцами;
- не изменились ли незаметно субъект, предикат, объект, отрицание, модальность, квантор, единицы, время, scope или условия;
- различены ли исходное evidence, промежуточный analysis result, synthesis result, assessment verdict, derived insight и текст ответа;
- существует ли проверяемая связь между каждым существенным downstream claim и его upstream основаниями;
- не превратилось ли отношение «использовано» в отношение «поддерживает» или «доказывает»;
- не был ли epistemic status повышен без явного решения уполномоченного владельца;
- не потерялись ли отрицательные результаты, противоречия, dissent, assumptions, limitations и unknowns;
- не подменён ли точный owner artifact одноимённым, более новым или просто похожим объектом;
- может ли потребитель восстановить, какие версии каких артефактов были фактически использованы;
- не добавил ли финальный текст claims, числа, даты, причинность или обязательства, отсутствующие в проверенном AnswerPlan;
- согласуются ли handoff receipts с фактическими входами и выходами каждого владельца.

**Основная роль:** AL-340 — независимый read-only continuity auditor поверх уже существующих owner records. Он не выполняет evidence synthesis, scientific assessment, inference, derived-insight generation или response generation.

## 2. Архитектурная проблема

В распределённой по компетенциям, но единой когнитивной системе один и тот же claim может пройти через несколько представлений. На каждом переходе меняется форма представления, но не должна незаметно меняться семантика или доказательный статус.

Примеры опасных разрывов:

- исходный claim имеет scope «для исследованной выборки», а downstream summary говорит «для всех»;
- ассоциация преобразована в причинное утверждение;
- отсутствие статистически значимого эффекта преобразовано в доказательство отсутствия эффекта;
- результат симуляции представлен как физическое измерение;
- source artifact, использованный в расчёте, указан как прямое доказательство итогового claim без явной derivation;
- synthesis result превращён в независимо подтверждённое наблюдение;
- несколько зависимых публикаций представлены как независимые подтверждения;
- claim version изменена после assessment, но старый verdict остался прикреплён к новой формулировке;
- текстовый ответ содержит конкретную цифру, которой нет в проверенном источнике или derivation;
- downstream owner получает сокращённый пакет, в котором потеряны dissent, ограничения или условия.

AL-340 проверяет именно continuity и fidelity между owner outputs. Он не повторяет доменные проверки качества каждого исходного этапа.

### 2.1. Запрещённые эквивалентности

- same claim label = same claim identity;
- same claim ID with changed version = same claim version;
- source cited = source supports the exact claim;
- artifact used = artifact supports the conclusion;
- derived from = logically entailed by;
- assessment PASS = claim universally true;
- synthesis result = independent replication;
- model output = measurement;
- simulation = observation;
- statistical non-significance = evidence of no effect;
- association = causation;
- missing evidence = negative evidence;
- unknown = false;
- not assessed = failed;
- owner handoff receipt = truth attestation;
- valid digest = authentic source;
- successful serialization = semantically faithful transformation;
- downstream summary = canonical source;
- fluent response = verified response;
- response generation = knowledge promotion.

## 3. Ownership and non-duplication

### 3.1. Canonical owner map

| Owner | Canonical responsibility | AL-340 integration |
|---|---|---|
| AL-043 | RetrievalRequest, claim-aware retrieval, ContextEvidencePacket, RetrievalSufficiencyReport, claim/evidence candidate assembly | Supplies exact retrieval packet, claim/evidence refs and retrieval scope; AL-340 does not search or assemble a replacement packet |
| AL-044 | Evidence-constrained reasoning, ReasoningTrace, VerifiedAnswerPackage and claim-level answer verification | Supplies inference/answer verification outputs; AL-340 checks cross-owner continuity, not reasoning validity |
| AL-050 | Evidence/provenance lifecycle and governed consolidation | Owns canonical evidence provenance and lifecycle; AL-340 consumes exact refs and status |
| AL-053 | Primary evidence evaluation, experimental-result validation, causal inference and replication readiness | Supplies validated evidence receipts; AL-340 does not re-evaluate study design or causal identification |
| AL-054 | Evidence synthesis, contradiction resolution, confidence calibration and knowledge-promotion recommendation | Owns synthesis and contradiction analysis; AL-340 checks whether its output preserves upstream identity, dependencies and limits |
| AL-074 / Memory Core | Canonical persistence, snapshots, transactions, provenance and audit | Supplies canonical object versions and persistence receipts; AL-340 creates no store or ledger |
| AL-130 | CognitiveTrace, DecisionRecord, EvidenceLink, trace completeness and deterministic replay | Supplies trace refs when available; AL-340 does not create or replay traces |
| AL-149 / AL-333 | Event identity, temporal continuity and event assertion semantics | Supplies event identity/time and assertion-type semantics where artifacts describe events |
| AL-239 | Independent replication evidence synthesis and claim validation | Supplies replication outputs and independence assessments; AL-340 does not claim independence itself |
| AL-261 | Independent Scientific Claim Assessment | Supplies bounded scientific claim assessment and provider artifacts; AL-340 checks claim/version/evidence continuity, not the scientific verdict |
| AL-272-40 | Scientific knowledge synthesis and meta-analysis | Supplies versioned synthesis outputs, estimands, comparability and uncertainty; AL-340 does not recompute meta-analysis |
| AL-272-67 | Evidence-grounded explanatory integration and Derived Insight Dossier | Supplies exact DID and derivation dependencies; AL-340 does not create explanatory insights or duplicate the integration graph |
| AL-272-73 | Evidence snapshot verification and DID input binding | Supplies verified input-binding receipts; AL-340 consumes them and checks continuity to downstream artifacts |
| AL-272-74 | Cross-owner DID persistence and provenance manifest | Supplies exact persisted DID and manifest refs; AL-340 creates no manifest or persistence operation |
| AL-272-75 | Source provenance revalidation and change assessment | Supplies source revalidation findings; AL-340 does not revalidate remote sources |
| AL-333 | Event assertion semantics and cross-subsystem claim conformance | Supplies event/assertion typing; AL-340 does not create an event ontology |
| AL-335 | Cross-domain version compatibility and consumer eligibility audit | Supplies compatibility findings; AL-340 does not create a version resolver |
| AL-336 | Retrospective decision-explanation fidelity and post-hoc rationalization audit | Supplies historical explanation fidelity findings; AL-340 focuses on current cross-owner artifact continuity, not historical decision reconstruction |
| AL-337 | Outcome attribution and experience-to-improvement readiness | Supplies qualified outcome attribution; AL-340 does not infer causal credit |
| AL-339 | Contextual knowledge retrieval and semantic disambiguation | Supplies identity/context resolution findings; AL-340 does not repeat entity resolution |
| AL-274 | Grounded live response construction, conversational realization and claim-to-text verification | Owns AnswerPlan, response realization, claim-to-text binding and final response checks; AL-340 independently audits declared handoff continuity and reports discrepancies without generating the response |

Owner/API confirmation is required before implementation. This table records architectural ownership inferred from the current specifications, not verified runtime APIs.

### 3.2. AL-340 owns

1. Read-only validation of cross-owner artifact handoff declarations.
2. Continuity audit of claim identity and exact version across owner outputs.
3. Validation of explicit claim transformations: split, merge, reformulation, abstraction, qualification, aggregation and summarization.
4. Detection of dropped semantic qualifiers and unsupported semantic expansion.
5. Validation of evidence relation typing across handoffs.
6. Continuity checks for epistemic type/status, lifecycle state and assessment verdict as separate dimensions.
7. Verification that source/claim/evidence/derivation refs remain owner-qualified and version-pinned.
8. Detection of missing, duplicate, orphaned, substituted or unconsumed handoff inputs/outputs.
9. Validation that downstream artifacts preserve uncertainty, limitations, negative results, dissent and conflict refs.
10. Read-only end-to-end handoff audit report for owner review and response-quality assurance.

### 3.3. AL-340 explicitly does NOT own

- retrieval, query planning, ranking, contextual disambiguation or candidate generation (AL-043/AL-339/AL-272-66);
- evidence synthesis, contradiction resolution, study comparability, meta-analysis or confidence calibration (AL-054/AL-272-40);
- primary evidence evaluation, experimental validity, causal identification or replication (AL-053/AL-239);
- independent scientific claim assessment or verdict calculation (AL-261);
- reasoning, inference, proof checking or final answer verification (AL-044);
- derived insight generation, explanatory integration or explanatory graph construction (AL-272-67);
- canonical provenance, trace, event, claim, evidence or memory persistence (AL-050/AL-074/AL-130);
- source snapshot verification, DID binding, DID persistence or source revalidation (AL-272-73/74/75);
- final answer generation, response streaming, conversational realization or claim-to-text binding (AL-274);
- retrospective decision explanation or outcome attribution (AL-336/AL-337);
- canonical claim edits, claim promotion, model/knowledge update, memory mutation or deployment;
- new claim registry, evidence graph, provenance graph, handoff ledger, SQL table, cache or duplicate receipt store.

## 4. Terminology

- **Owner artifact:** canonical versioned output produced by a named owner.
- **Handoff:** declared transfer of one or more exact owner artifacts to a downstream consumer.
- **Handoff declaration:** owner-provided statement of inputs, outputs, transformation identity/version, consumer and receipt.
- **Claim identity:** owner-qualified stable claim identifier.
- **Claim version:** immutable version of exact claim wording and declared scope.
- **Claim lineage:** declared derivation/continuity relations between claim versions and owner artifacts.
- **Evidence relation:** typed relation such as supports, refutes, qualifies, contextualizes, is consistent with, was used by, was derived from, or was assessed by.
- **Transformation activity:** owner-declared process that consumes input artifacts and produces output artifacts.
- **Epistemic type:** kind of knowledge assertion, such as observation, measurement, source assertion, hypothesis, inference, simulation, prediction, synthesis result, assessment result or derived insight.
- **Epistemic status:** owner-issued status of an assertion or assessment; not the same as record lifecycle.
- **Lifecycle status:** storage/revision state such as active, superseded, withdrawn, revoked or archived.
- **Semantic qualifier:** scope, population, domain, time, unit, condition, quantifier, modality, polarity, uncertainty or limitation affecting claim meaning.
- **Status transition:** explicit owner-governed change in epistemic status with evidence and authority; not an incidental transformation.
- **Continuity gap:** missing or unverifiable relation needed to establish that a downstream artifact preserves an upstream claim/evidence meaning.
- **Audit projection:** request-scoped read-only view over existing owner records.
- **Handoff receipt:** owner-issued evidence that a specific input/output handoff was performed under its declared contract. Receipt does not prove semantic correctness or truth.

## 5. Cross-owner continuity contract

### 5.1. Required handoff declaration

Where an owner exposes a handoff contract, AL-340 expects the following fields or a documented owner-specific equivalent:

- producer owner ID and service/component identity;
- producer artifact type, stable ID and exact revision/version;
- producer schema/contract version;
- consumer owner ID and expected input contract version;
- transformation/activity ID and exact implementation/spec version;
- exact input ObjectRefs with owner, type, stable ID and revision;
- exact output ObjectRefs with owner, type, stable ID and revision;
- input/output content digests or owner integrity refs when available;
- relation type between each input and output;
- claim identity/version mappings where claims are transformed;
- semantic transformation declaration;
- epistemic type and status before/after, with owner authorization if changed;
- scope and applicability envelope before/after;
- uncertainty, limitation, dissent and contradiction refs;
- execution/assessment receipt refs and timestamps/clock domains;
- explicit partial/failed/aborted status where applicable.

These are audit expectations, not a mandate to add identical fields to every owner schema. An owner may expose an adapter mapping. AL-340 cannot invent missing values or mutate owner contracts.

### 5.2. Exact reference rules

A cross-owner artifact ref must include owner, artifact type, stable ID and exact revision. Text labels, titles, bare IDs, aliases, floating “latest” references and matching hashes without owner identity are insufficient.

A valid hash can establish content fixity under the declared algorithm and input representation. It does not establish:
- who created the artifact;
- whether the owner is trustworthy;
- whether the content is true;
- whether the artifact supports a claim;
- whether a downstream interpretation is semantically correct.

### 5.3. Claim identity continuity

For each input claim and downstream claim, require one explicit relation:
- PRESERVED_EXACTLY;
- REFORMULATED_WITH_EQUIVALENCE_REVIEW;
- QUALIFIED_OR_NARROWED;
- GENERALIZED_OR_BROADENED;
- SPLIT_INTO_CHILD_CLAIMS;
- MERGED_FROM_MULTIPLE_CLAIMS;
- AGGREGATED_WITH_DECLARED_METHOD;
- SUPERSEDED_BY_OWNER;
- WITHDRAWN_BY_OWNER;
- NOT_CARRIED_FORWARD;
- UNRESOLVED_MAPPING.

A transformation relation is not automatically valid. The owner must provide its own semantic review/receipt where the transformation changes meaning.

### 5.4. Epistemic continuity

The audit separately records:
- epistemic type;
- epistemic status/verdict;
- lifecycle status;
- assessment maturity;
- evidence completeness;
- permission/consumer eligibility.

No global ordinal ranking is assumed across heterogeneous statuses. A status may change only through an explicit owner-governed assessment or lifecycle event with exact input/output refs. AL-340 reports the change; it does not authorize or perform it.

### 5.5. Semantic qualifier continuity

For each mapped claim compare:
- subject and predicate;
- object/value and unit;
- polarity/negation;
- quantifier and cardinality;
- modality (possible, probable, required, observed, measured, inferred);
- population/sample and selection;
- spatial/domain scope;
- temporal interval and reference clock;
- conditions/preconditions;
- causal vs associative status;
- estimand/outcome definition;
- uncertainty interval/distribution and method;
- caveats, exclusions and limitations.

A missing qualifier is not automatically harmless. The audit classifies it as preserved, explicitly transformed, lost, unknown or not applicable with a reason.

## 6. Handoff relation semantics

The following relations must remain distinct:

| Relation | Meaning | Must not be interpreted as |
|---|---|---|
| USED_AS_INPUT | Artifact was consumed by an activity | Supports or proves output |
| WAS_DERIVED_FROM | Output has declared derivation from input | Logical entailment |
| SUPPORTS_CLAIM | Evidence supports the exact claim within scope | Causal proof or universal truth |
| REFUTES_CLAIM | Evidence challenges/refutes the exact claim within scope | Global falsity outside scope |
| QUALIFIES_CLAIM | Evidence limits or narrows claim | Irrelevant footnote |
| CONTEXTUALIZES | Provides context | Direct support |
| ASSESSES | Owner evaluated claim/evidence | Artifact is itself evidence for claim |
| SYNTHESIZES | Owner combined evidence under a declared method | Independent source |
| REPLICATES | Independent attempt under declared replication criteria | Absolute truth |
| EXPLAINS | Output offers explanatory account | Deductive proof |
| QUOTES | Text reproduces source wording | Endorsement |
| SUMMARIZES | Output compresses input | Semantically lossless by default |
| CITES | Output points to source | Source supports every adjacent statement |
| GENERATES | Activity produced output | Output approved or canonical |
| APPROVES | Authorized actor approved exact artifact/version | Scientific truth |
| PROMOTES | Governance changed canonical lifecycle status | Mere successful handoff |

Unknown relation types must remain UNKNOWN_RELATION and block any consumer that requires a specific semantics.

## 7. Ten read-only projections

These are transient projections over existing records. They are not persistent entities, database tables, registries, graph stores, caches or shadow ledgers.

### 7.1. HandoffChainProjection
Ordered producer/consumer handoff refs, owner identities, contract versions, exact artifacts and receipts.

### 7.2. ArtifactIdentityProjection
Owner-qualified artifact identity, exact revision, schema version, digest and lifecycle status.

### 7.3. ClaimVersionLineageProjection
Input/output claim IDs and versions, declared transformation relation and mapping completeness.

### 7.4. SemanticQualifierDeltaProjection
Field-level comparison of polarity, quantifiers, units, scope, time, population, modality, assumptions and caveats.

### 7.5. EvidenceRelationContinuityProjection
Typed relations between sources, evidence, claims, assessment results, synthesis outputs, derived insights and response claims.

### 7.6. EpistemicStatusContinuityProjection
Epistemic type/status, lifecycle state, maturity and explicit owner-authorized status transitions.

### 7.7. ProvenanceAndDependencyClosureProjection
Existing owner provenance refs, transformation inputs, derivation links and missing dependencies; no new graph is persisted.

### 7.8. ContradictionAndDissentContinuityProjection
Continuity of contradiction, counterevidence, dissent, negative results, alternative explanations and unresolved issues.

### 7.9. ConsumerContractEligibilityProjection
Consumer identity, expected input contract, permissions, compatibility receipts and required/optional fields.

### 7.10. EndToEndContinuityAudit
Bounded findings, chain gaps, semantic deltas, owner routing and no-side-effect verification.

## 8. Algorithms AL340.01–AL340.36

### AL340.01 — Register audit request
Bind immutable audit request, caller, consumer, requested chain and intended use. No new persistent audit entity.

### AL340.02 — Resolve owner boundaries
Resolve exact canonical owners and declared adapter contracts. Unknown owner/interface remains unresolved; no inferred fallback.

### AL340.03 — Enumerate declared handoff chain
Read owner-declared producer/consumer edges only. Do not invent a missing intermediate stage or assume every task uses every owner.

### AL340.04 — Pin artifact identities
Require owner/type/stable ID/exact revision and schema version for each inspected artifact. Floating refs are not accepted as exact historical inputs.

### AL340.05 — Verify artifact envelope
Consume owner-provided integrity receipts/digests and verify envelope correspondence where an existing verifier is available. Do not claim source authenticity from a hash.

### AL340.06 — Verify handoff receipt binding
Check that receipt producer, consumer, transformation, input refs, output refs and versions match the declared handoff.

### AL340.07 — Build claim identity mapping
Collect owner-issued claim IDs/versions and explicit mappings. No title/text matching as identity.

### AL340.08 — Classify claim transformation
Require declared relation: exact preservation, reformulation, narrowing, broadening, split, merge, aggregation, withdrawal or unresolved mapping.

### AL340.09 — Verify claim version continuity
Check that exact statement/scope version is the one assessed or consumed. New wording requires a new version or owner-declared transformation.

### AL340.10 — Compare subject/predicate/object
Detect silent changes to subject, predicate, object, value or measurement target.

### AL340.11 — Compare polarity and quantifiers
Detect lost negation, quantifier expansion, cardinality changes and universalization of bounded claims.

### AL340.12 — Compare units and measurement semantics
Check unit, scale, normalization, transformation and measurement method continuity. Do not convert without declared transformation.

### AL340.13 — Compare scope and population
Check domain, population, sample, selection, context and applicability envelope. Broadened scope requires explicit review.

### AL340.14 — Compare temporal semantics
Check observation time, assessment time, validity interval, reference clock and event-time/processing-time distinction using canonical temporal owners.

### AL340.15 — Compare modality and uncertainty
Preserve possible/probable/observed/measured/inferred language, uncertainty bounds and method. Do not convert confidence into certainty.

### AL340.16 — Compare assumptions and preconditions
Verify assumptions, exclusions, causal identification assumptions and operational preconditions remain attached to downstream claim.

### AL340.17 — Verify evidence relation types
Check USED_AS_INPUT, SUPPORTS, REFUTES, QUALIFIES, CONTEXTUALIZES, ASSESSES, SYNTHESIZES, REPLICATES and other declared relations remain semantically distinct.

### AL340.18 — Verify provenance dependency closure
For every downstream artifact, inspect declared inputs and derivation refs. Missing dependency is reported, not reconstructed by guesswork.

### AL340.19 — Detect source/evidence substitution
Detect replacement by same-title, same-label, alias, newer or similar source that is not the exact pinned owner artifact.

### AL340.20 — Detect duplicate lineage counting
Check whether identical source/evidence lineage is represented multiple times as if independent. AL-340 flags duplication; AL-054/AL-239 retain authority for statistical independence/replication assessment.

### AL340.21 — Verify assessment artifact binding
Check AL-261 assessment refers to the exact claim version and evidence package version it assessed. Do not recompute scientific verdict.

### AL340.22 — Verify synthesis artifact binding
Check AL-054/AL-272-40 synthesis outputs preserve target claim, included evidence refs, method version, assumptions and limitations. Do not synthesize.

### AL340.23 — Verify derived insight input binding
Check AL-272-67 DID inputs and derivation refs against verified owner artifacts and AL-272-73/74 receipts. Do not create or persist a DID.

### AL340.24 — Verify epistemic type continuity
Check observation, measurement, source assertion, hypothesis, inference, simulation, prediction, synthesis, assessment and derived insight remain distinguishable.

### AL340.25 — Verify epistemic status transition
If a status changed, require exact owner-issued assessment/governance event, authority, input/output version and reason. No implicit promotion.

### AL340.26 — Verify lifecycle status separately
Check active, superseded, withdrawn, revoked and archived state independently from epistemic status. Lifecycle state is not a truth verdict.

### AL340.27 — Preserve negative results and counterevidence
Check that refuting/qualifying evidence, negative results, null findings and counterexamples survive each required handoff.

### AL340.28 — Preserve dissent and competing explanations
Check dissent, unresolved conflicts and alternatives remain linked where required. Do not force consensus or resolve contradictions.

### AL340.29 — Audit summary compression
Compare summary output with source claims to detect omitted scope, qualifiers, uncertainty and counterevidence. AL-340 does not generate summaries.

### AL340.30 — Audit response claim binding
Consume AL-274/AL-044 claim-to-text and VerifiedAnswerPackage records; check exact source/claim/version bindings for each material response claim. Do not author or rewrite the answer.

### AL340.31 — Audit incremental/streamed segments
Where response is streamed, verify each released segment is linked to the exact validated claim set available at that segment's release boundary. Do not invent missing segment logs.

### AL340.32 — Audit ungrounded additions
Detect response claims, numbers, dates, causal statements, commitments or examples without a matching verified plan/source/derivation relation.

### AL340.33 — Evaluate consumer eligibility
Check exact consumer owner, expected contract version, permission scope and compatibility receipt. Ineligible consumer receives no implicit authorization.

### AL340.34 — Classify continuity findings
Produce claim-level and handoff-level findings: CONTINUOUS, CONTINUOUS_WITH_LIMITATIONS, EXPLICITLY_TRANSFORMED, GAP, CONFLICT, INVALID_BINDING, UNKNOWN or NOT_ASSESSED.

### AL340.35 — Route findings to canonical owners
Route claim/evidence defects to AL-043/050/054/053/261 as appropriate; DID issues to AL-272-67/73/74; response issues to AL-044/274; version/provenance issues to their owners. No owner operation is executed by AL-340.

### AL340.36 — Emit deterministic read-only audit
Return exact inspected scope, inputs, receipts, findings, unknowns, limitations and owner routing. Verify that no source or canonical state was mutated.

## 9. Finding model

Each finding contains, where available:
- finding ID local to the audit response (not a canonical entity ID);
- exact producer/consumer and artifact refs;
- claim ID/version before and after;
- handoff/transform relation;
- field or relation affected;
- expected vs observed value;
- source owner and evidence ref;
- severity and blocking condition;
- confidence/uncertainty exactly as owner-supplied;
- reproducibility information;
- canonical owner responsible for resolution;
- explicit unknowns and non-claims.

Finding statuses:
- CONTINUOUS;
- CONTINUOUS_WITH_LIMITATIONS;
- EXPLICITLY_TRANSFORMED;
- GAP;
- CONFLICT;
- INVALID_BINDING;
- OWNER_CONTRACT_UNAVAILABLE;
- OWNER_UNAVAILABLE;
- UNKNOWN;
- NOT_ASSESSED;
- OUT_OF_SCOPE.

No global numeric continuity score is required. If a dashboard later aggregates findings, it must retain the full per-dimension breakdown and must not hide a blocking gap behind an average.

## 10. Severity and failure taxonomy

### 10.1. Severity

- BLOCKING — exact identity, evidence relation, authority, or material semantics cannot be established for intended use.
- MAJOR — material scope, status, provenance, uncertainty or counterevidence discontinuity.
- MINOR — non-material metadata omission with an explicitly bounded interpretation.
- INFORMATIONAL — traceable transformation or owner contract limitation that does not block the declared consumer.

### 10.2. Failure codes

- AUDIT_REQUEST_UNBOUND
- OWNER_ID_UNKNOWN
- OWNER_CONTRACT_UNAVAILABLE
- HANDOFF_EDGE_UNDECLARED
- ARTIFACT_REF_INCOMPLETE
- ARTIFACT_REVISION_UNPINNED
- SCHEMA_VERSION_UNKNOWN
- ARTIFACT_ENVELOPE_MISMATCH
- HANDOFF_RECEIPT_MISMATCH
- INPUT_OUTPUT_SET_MISMATCH
- CLAIM_IDENTITY_UNRESOLVED
- CLAIM_VERSION_MISMATCH
- CLAIM_TRANSFORMATION_UNDECLARED
- CLAIM_SPLIT_MAPPING_INCOMPLETE
- CLAIM_MERGE_MAPPING_INCOMPLETE
- SUBJECT_PREDICATE_DRIFT
- POLARITY_DROPPED
- QUANTIFIER_EXPANSION
- UNIT_OR_SCALE_DRIFT
- POPULATION_SCOPE_DRIFT
- TEMPORAL_QUALIFIER_DROPPED
- MODALITY_UPGRADE
- UNCERTAINTY_DROPPED
- ASSUMPTION_DROPPED
- PRECONDITION_DROPPED
- EVIDENCE_RELATION_TYPE_COLLAPSED
- PROVENANCE_DEPENDENCY_MISSING
- SOURCE_SUBSTITUTION
- DUPLICATE_LINEAGE_AS_INDEPENDENT
- ASSESSMENT_INPUT_MISMATCH
- SYNTHESIS_INPUT_MISMATCH
- DID_INPUT_BINDING_MISMATCH
- EPISTEMIC_TYPE_COLLAPSED
- UNAUTHORIZED_STATUS_UPGRADE
- LIFECYCLE_EPISTEMIC_STATUS_CONFUSION
- COUNTEREVIDENCE_DROPPED
- DISSENT_DROPPED
- SUMMARY_SEMANTIC_LOSS
- RESPONSE_CLAIM_UNBOUND
- STREAM_SEGMENT_UNBOUND
- UNGROUNDED_RESPONSE_ADDITION
- CONSUMER_CONTRACT_INCOMPATIBLE
- OWNER_PERMISSION_UNRESOLVED
- PERSISTENT_SIDE_EFFECT_ATTEMPT

## 11. Forty-four invariants INV340-01–INV340-44

1. **INV340-01:** AL-340 is read-only and audits only declared owner artifacts and handoffs.
2. **INV340-02:** AL-340 creates no canonical claim, evidence, source, provenance, memory or World Model object.
3. **INV340-03:** Every inspected artifact is identified by owner, type, stable ID and exact revision.
4. **INV340-04:** A textual label, title or bare ID is not a canonical artifact reference.
5. **INV340-05:** Producer, consumer, transformation and contract version remain explicit.
6. **INV340-06:** Handoff receipt binding is checked against exact input/output refs.
7. **INV340-07:** Claim identity and claim version are separate.
8. **INV340-08:** Same claim ID with changed wording/scope is not silently treated as the same immutable version.
9. **INV340-09:** Every material claim transformation has an explicit relation and owner declaration.
10. **INV340-10:** Split and merge mappings preserve all declared parent/child claim refs.
11. **INV340-11:** Subject/predicate/object changes remain detectable.
12. **INV340-12:** Negation and polarity may not be dropped.
13. **INV340-13:** Quantifier expansion requires explicit transformation and review.
14. **INV340-14:** Units, scale and measurement semantics remain traceable.
15. **INV340-15:** Population, sample and domain scope may not silently broaden.
16. **INV340-16:** Temporal qualifiers and clock semantics remain traceable.
17. **INV340-17:** Modality may not be silently upgraded.
18. **INV340-18:** Uncertainty and calibration method are not silently removed.
19. **INV340-19:** Assumptions, preconditions, exclusions and limitations remain attached or explicitly transformed.
20. **INV340-20:** USED_AS_INPUT is not equivalent to SUPPORTS_CLAIM.
21. **INV340-21:** SUPPORTS, REFUTES, QUALIFIES and CONTEXTUALIZES remain distinct.
22. **INV340-22:** ASSESSES is not evidence that the assessed claim is true.
23. **INV340-23:** SYNTHESIZES is not REPLICATES.
24. **INV340-24:** DERIVED_FROM does not by itself mean logically entailed by.
25. **INV340-25:** Hash/digest validity does not prove source authenticity or truth.
26. **INV340-26:** Provenance dependency gaps remain visible.
27. **INV340-27:** Duplicate lineage is not counted as independent evidence by AL-340.
28. **INV340-28:** AL-054/AL-239 retain statistical independence and replication assessment ownership.
29. **INV340-29:** AL-261 retains scientific claim verdict and dimension assessment ownership.
30. **INV340-30:** AL-272-40 retains scientific synthesis/meta-analysis ownership.
31. **INV340-31:** AL-272-67 retains derived insight and explanatory integration ownership.
32. **INV340-32:** AL-272-73/74/75 retain DID input binding, persistence and source revalidation ownership.
33. **INV340-33:** AL-274 retains answer generation, response streaming and claim-to-text binding ownership.
34. **INV340-34:** Epistemic type, epistemic status and lifecycle status are separate dimensions.
35. **INV340-35:** No epistemic status is upgraded without explicit owner-authorized transition evidence.
36. **INV340-36:** Negative results, counterevidence and qualifying evidence are not silently discarded.
37. **INV340-37:** Dissent and competing explanations remain traceable where present in upstream records.
38. **INV340-38:** Summary compression cannot silently broaden or strengthen a claim.
39. **INV340-39:** Every material response claim must retain a verifiable binding to its declared source/claim/derivation.
40. **INV340-40:** Streamed response segments are bounded by the validated claim set available at their release boundary.
41. **INV340-41:** Consumer eligibility and permission are explicit; audit PASS is not authorization to act.
42. **INV340-42:** Missing owner interface or missing data is UNKNOWN/NOT_ASSESSED, not PASS or FAIL by default.
43. **INV340-43:** Identical immutable inputs, receipts and audit rules produce deterministic findings.
44. **INV340-44:** A successful continuity audit proves only tested handoff conformance within inspected scope, not scientific truth or universal completeness.

## 12. Metrics

All metrics must declare owner path, domain, artifact types, schema versions, exact sample, denominator and evaluation policy.

- exact artifact reference coverage;
- handoff receipt binding coverage;
- claim ID/version mapping coverage;
- explicit transformation declaration coverage;
- semantic qualifier preservation rate;
- polarity/quantifier drift detection rate;
- scope and population preservation rate;
- unit/measurement semantic preservation rate;
- temporal qualifier continuity rate;
- evidence relation typing consistency;
- provenance dependency closure coverage;
- source substitution detection rate;
- duplicate-lineage detection rate;
- epistemic type preservation rate;
- unauthorized status-upgrade detection rate;
- contradiction/counterevidence/dissent retention rate;
- response claim-to-source binding coverage;
- streamed segment binding coverage;
- consumer contract eligibility coverage;
- false continuity acceptance rate;
- false blocking rate;
- read-only/no-side-effect compliance.

No single aggregate score may conceal a blocking identity or semantic discontinuity.

## 13. EXP-252 validation plan

EXP-252 contains 84 scenarios T252-001–T252-084:
- exact owner artifact refs, revisions, schema versions and handoff receipts;
- producer/consumer and input/output binding;
- claim identity/version continuity and explicit transformations;
- claim split/merge and reformulation lineage;
- subject/predicate/object, polarity and quantifier drift;
- units, scale, measurement semantics, population and scope;
- temporal qualifiers, modality, assumptions and preconditions;
- typed evidence relations and provenance closure;
- source substitution, duplicated lineage and independent-evidence overclaim;
- AL-261 assessment binding and AL-054/AL-272-40 synthesis binding;
- AL-272-67 DID input continuity and AL-272-73/74 receipt consistency;
- epistemic type/status vs lifecycle distinction;
- negative results, counterevidence, dissent and contradictions;
- summary compression and AL-274 claim-to-text binding;
- incremental/streamed response segment continuity;
- consumer compatibility, missing interfaces and no-side-effect constraints.

All scenarios are NOT_STARTED. No fixtures or execution are claimed.

## 14. Integration sequence

1. A caller requests a bounded audit for a declared owner chain and intended consumer.
2. AL-340 resolves owner and adapter boundaries from documented contracts.
3. Exact owner artifacts and revisions are retrieved by their canonical owners.
4. Existing receipts and provenance refs are consumed; AL-340 does not fabricate missing receipts.
5. Claim identity/version mappings and transformation relations are assembled as transient projections.
6. Semantic qualifiers, evidence relations, epistemic type/status and lifecycle are compared.
7. Missing provenance, substitutions, status upgrades, dropped counterevidence and unsupported response additions are reported.
8. AL-340 routes each finding to its canonical owner.
9. AL-044/AL-274 and other consumers retain their own verification responsibilities.
10. AL-340 emits a deterministic read-only continuity audit with explicit inspected scope and limitations.

## 15. Implementation maturity and limitations

- L1: architecture specification, Research 39 and EXP-252 documented.
- L2: NOT_IMPLEMENTED. No new runtime service, adapter registry, claim store, evidence graph or audit ledger is claimed.
- L3: NOT_INDEPENDENTLY_VALIDATED.
- L4: NOT_REACHED.

Before implementation:
- confirm exact AL-043 ContextEvidencePacket schema/version and claim/evidence link representation;
- confirm AL-054 Evidence Synthesis Bundle and AL-053 validation receipt contracts;
- confirm AL-261 claim/evidence provider artifact schema and version binding;
- confirm AL-272-67 DID schema and AL-272-73/74 binding receipt/manifest contracts;
- confirm AL-044 VerifiedAnswerPackage and AL-274 AnswerPlan/ClaimVerificationSet/SupportGraph interfaces;
- confirm how response segment release boundaries are recorded;
- confirm AL-050/AL-074/AL-130 provenance and trace access contracts;
- confirm owner permissions and read-only access semantics.

No API/schema inspection beyond documentary architecture review is claimed. No runtime, SQL, fixtures, tests, benchmarks or independent validation were performed. GitHub Actions/CI are intentionally not run.

**Итог:** AL-340 не синтезирует доказательства и не формирует ответы. Он следит, чтобы при передаче информации между компетенциями единого разума не терялись смысл, происхождение, версия, ограничения и эпистемический статус каждого существенного утверждения.
