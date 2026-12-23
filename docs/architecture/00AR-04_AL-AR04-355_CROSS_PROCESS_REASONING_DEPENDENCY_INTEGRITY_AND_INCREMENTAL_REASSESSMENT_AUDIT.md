# AL-AR04-355 — Cross-Process Reasoning Dependency Integrity & Incremental Reassessment Audit

**ID:** AL-AR04-355  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-354  
**Research:** 54  
**Normative invariant:** ITHINK_NO_SIMPLIFICATION = TRUE

---

## 1. Назначение

AL-355 — read-only cross-owner audit of dependency integrity across reasoning operations, evidence transformations, intermediate representations, hypotheses, conclusions, decisions, skills, plans and downstream cognitive processes.

Центральный вопрос:

**«Если изменился исходный факт, свидетельство, предположение, правило, алгоритм или контекст, обнаружил ли единый мозг все действительно зависимые результаты, не затронул ли независимые и не оставил ли устаревшие промежуточные выводы?»**

AL-355 проверяет корректность связей и последствий. Он не строит второй граф зависимостей, не исполняет пересчёт и не изменяет убеждения.

## 2. Existing architecture and non-duplication

Repository inspection found existing owners and implementations:

| Existing owner/component | Canonical responsibility | AL-355 boundary |
|---|---|---|
| AL-065 | Knowledge validity dependency graph, impact propagation, decision reassessment, safe retirement | Audits cross-process coverage and propagation semantics; does not traverse/own graph |
| AL-272-65 | Scientific dependency and invalidation semantics | Checks owner contract; does not redefine it |
| AL-272-76 | Exact ObjectRef dependency index, transitive impact, governed revalidation routing | Audits completeness and consumer consistency; does not duplicate index or routing |
| AL-130 | Cognitive trace provenance and deterministic replay | Audits trace/dependency correspondence; does not create traces or replay |
| AL-334 | Cross-owner state-transition and invariant-dependency contract audit | Checks dependency-contract compatibility; does not re-audit transition semantics |
| ALG-LOGIC-005 | Persisted knowledge dependency impact traversal through KnowledgeDependencyImpactAnalyzer | Audits declared graph coverage and outcome integrity; does not add another graph |
| ALG-EXPR-DEP-001 | Expression dependency extraction and SCC analysis | Checks cross-process use and cycle interpretation; does not duplicate expression analyzer |
| AL-129 | Parallel branch reconciliation and deterministic merge | Audits branch isolation and merge-boundary dependencies; does not merge |
| AL-330 | Governed knowledge/model revision lifecycle | Audits invalidation/revision handoff; does not revise knowledge |

**Important implementation finding:** repository already contains KnowledgeDependencyRepository, KnowledgeDependencyImpactAnalyzer, ExactDependencyIndex, ExpressionDependencyAnalyzer, and SQL schema 008_knowledge_dependency_impact.sql. AL-355 must reuse owner receipts and inspect exact existing APIs/schemas before proposing any adapter. No new dependency table, graph store, scheduler or edge registry is authorized by this specification.

The gap addressed here is assurance across process boundaries: whether actual input consumption is represented, edge meanings are preserved, joint premises differ from alternative derivations, closure boundaries are honest, invalidation is neither incomplete nor excessive, and incremental results remain semantically consistent with recomputation.

## 3. Scope

### In scope
- cross-owner graph and schema snapshot compatibility;
- exact endpoint identity and revision matching;
- typed relation direction, polarity, scope and conditions;
- declared versus runtime-observed versus inferred dependencies;
- exact versioned input-read capture;
- joint premises and alternative derivation semantics;
- recursive dependencies, strongly connected components and fixed-point contracts;
- change-event classification;
- relation-specific propagation policy;
- affected-set completeness, under-invalidation and over-invalidation;
- consistent input barriers and update-wave deduplication;
- incremental/full recomputation equivalence where an oracle exists;
- provenance-path localization and stale intermediate artifact detection;
- historical snapshots and speculative branch isolation;
- partial scan and owner availability semantics;
- downstream decision exposure and governed owner routing;
- deterministic read-only audit receipt.

### Explicitly out of scope
- creating or persisting a canonical dependency graph;
- replacing AL-065, AL-272-76, AL-130, AL-334 or existing PHP analyzers;
- executing dependency traversal as a production service;
- scheduling or executing cognitive operations;
- recomputing, deleting, retracting or revising knowledge;
- automatic truth-value changes or decision reversal;
- rollback, compensation, branch merge or belief revision;
- inventing missing dependencies from semantic guesses;
- assuming every relation is causal or propagates invalidation;
- claiming complete semantic coverage from a finite observed graph.

## 4. Research basis and engineering interpretation

Research 54 supports:
1. Additions, deletions and rule changes have different incremental-maintenance semantics.
2. Multiple derivations require support-aware deletion; one lost derivation does not necessarily invalidate a conclusion.
3. Recursive rule dependencies cannot always be handled by a simple DAG traversal.
4. A task should run only after required changed inputs are ready, and repeated work can be deduplicated by exact task/version identity.
5. Recording actual reads can produce more reliable dependency information than guessing dependencies after execution.
6. Evidence, causal, deductive, abductive and operational relationships require different semantics.
7. Provenance can localize candidate causes but does not prove truth or authorize rollback.

These are engineering constraints, not evidence that every cognitive operation can be safely represented as a DAG or Datalog program.

## 5. Термины

- **Dependency edge:** typed, directed relation between exact versioned objects or operations.
- **Declared dependency:** dependency explicitly declared by a canonical owner.
- **Observed dependency:** exact input read captured during an operation.
- **Inferred dependency:** relationship proposed from indirect evidence; not equal to declared or observed.
- **Joint premises:** all listed premises are required by a derivation.
- **Alternative derivation:** another sufficient support path for the same conclusion.
- **Dependency closure:** reachable dependency set within a declared graph, owner, namespace and snapshot boundary.
- **Invalidation:** mark that a dependent result requires review or recomputation; not a truth-value change.
- **Over-invalidation:** unrelated consumer marked affected.
- **Under-invalidation:** affected consumer omitted from review/recompute.
- **Update wave:** bounded processing unit for one pinned set of change events and graph/policy versions.
- **Readiness barrier:** condition that all required changed inputs are resolved to a consistent version set.
- **Incremental/full equivalence:** semantic equivalence of incremental result and full recomputation under identical input, rules, policy and snapshot.
- **Recursive dependency:** dependency whose traversal returns to a previously visited node or rule component.
- **Fixed-point contract:** owner-defined semantics for convergence/termination of recursive computation.
- **Historical dependency snapshot:** immutable record of exact inputs and edges used for a past result.
- **Observation boundary:** explicit set of owner stores, runtime read channels, graph versions and limits covered by an audit.

## 6. Input contract

Every audit request pins:
1. Change event ID, event class, changed object and exact revision.
2. Authority and canonical owner of the changed object.
3. Graph/edge/owner-schema/policy snapshot tokens.
4. Endpoint identity, namespace, kind and exact version conventions.
5. Typed edges, direction, polarity, scope, condition, validity and provenance.
6. Owner-declared dependencies.
7. Runtime-observed input reads where available.
8. Inferred dependency candidates with explicit evidence class.
9. Joint-premise and alternative-derivation manifests.
10. Recursion/SCC and fixed-point contracts.
11. Existing impact-analysis receipts and exact limits.
12. Operation identities, input fingerprints and update-wave IDs.
13. Historical result snapshots and intermediate artifact fingerprints.
14. Branch/merge state and epistemic status.
15. Full-recompute oracle where one is defined and available.
16. Owner receipts from AL-065, AL-272-65/76, AL-130, AL-334, AL-129, AL-330 and relevant executors.
17. Before/after hashes proving non-mutation.

Missing owner receipts, truncated traversal, unavailable read channels or mismatched snapshots yield UNKNOWN/INCOMPLETE.

## 7. Dependency relation taxonomy

| Relation family | Meaning | Default audit question |
|---|---|---|
| LOGICAL_DERIVATION | Conclusion follows from rule and premises | Are rule and all required premises pinned? |
| EVIDENCE_SUPPORT | Evidence supports claim/hypothesis | Is support joint, defeasible or one of several alternatives? |
| CONTRADICTION | Object challenges another claim | Is contradiction preserved without automatic resolution? |
| ASSUMPTION | Operation relies on an assumption | Is the assumption explicit, scoped and versioned? |
| CAUSAL_INFLUENCE | Change in cause may alter effect | Is causal evidence and intervention scope available? |
| TRANSFORMATION | Output produced from exact input by activity | Are transform and input versions recorded? |
| CONSTRAINT | Consumer must satisfy a condition | Does change require review or merely revalidation? |
| OPERATIONAL_READ | Process consumed exact input | Is runtime read captured with exact version? |
| CONSUMPTION | Artifact used by decision, skill, plan or answer | Which downstream consumers are exposed? |
| REFERENCE | Object cites another without semantic dependency | Must not automatically propagate truth invalidation. |

Relation names and semantics must be mapped to canonical owner schemas. This table is an audit vocabulary, not permission to migrate existing schemas or silently relabel their edges.

## 8. Change and propagation semantics

Change classes are distinct:
- ADDITION;
- DELETION_OR_WITHDRAWAL;
- REPLACEMENT;
- REVISION_OR_SUPERSESSION;
- RULE_CHANGE;
- ALGORITHM_CHANGE;
- SCHEMA_CHANGE;
- POLICY_CHANGE;
- CONTEXT_OR_SCOPE_CHANGE;
- AUTHORITY_OR_PERMISSION_CHANGE;
- TIME_VALIDITY_CHANGE;
- UNKNOWN_CHANGE.

For each relation, the canonical owner defines whether a change causes:
- no propagation;
- freshness review;
- provenance revalidation;
- recomputation request;
- decision reassessment;
- human review;
- owner-specific action.

An impact finding is not itself a truth judgement. A changed evidence source may require review without proving the supported hypothesis false. A removed derivation may leave another valid derivation intact.

## 9. Formal model

Let G_s be the pinned typed dependency graph snapshot; E_s observed input-read events; D_s owner-declared dependency contracts; R relation-specific propagation policy; Delta the pinned change event set; P joint-premise and alternative-derivation structure; V exact object/operation versions; B update-wave and readiness-barrier state; O canonical owner receipts and observation boundary.

AL-355 audits:

Integrity = AuditDependencyIntegrity(G_s, E_s, D_s, R, Delta, P, V, B, O)

It compares the owner-reported affected set with a bounded independently reconstructed expected set, while explicitly retaining incomplete coverage and unresolved semantics. It does not execute recomputation.

## 10. Алгоритмы AL355.01–AL355.36

### AL355.01 — Pin the reasoning change case

Resolve exact changed object/version, change event, canonical owner, authority, event class and audit snapshot.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.02 — Resolve canonical dependency owners

Map every dependency edge family to AL-065, AL-272-65/76, AL-130, AL-334, AL-129, AL-330, ALG-LOGIC-005 or ALG-EXPR-DEP-001.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.03 — Pin the cross-process graph snapshot

Capture exact graph, edge, owner-schema, policy, source-object and time versions; reject mixed snapshots.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.04 — Normalize typed dependency endpoints

Resolve stable identity, exact revision, owner, namespace, endpoint type and version semantics.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.05 — Classify dependency relation semantics

Distinguish logical derivation, evidence support, contradiction, assumption, causal influence, transformation, constraint, operational read and consumption.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.06 — Audit edge direction and polarity

Verify source/consumer orientation and whether relation is positive, negative, defeasible, conditional or non-propagating.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.07 — Audit declared versus observed dependencies

Keep owner-declared edges separate from runtime-observed reads and inferred dependencies; never silently upgrade inferred edges.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.08 — Audit exact input-read capture

Check every reasoning operation records the exact input object/version actually consumed, including configuration and policy references.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.09 — Audit dependency scope and conditions

Validate domain, context, time, branch, modality, task, condition predicate and validity interval on each edge.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.10 — Audit provenance for dependency edges

Verify edge origin, recording activity, actor, method, source receipt, schema and derivation path.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.11 — Audit dependency closure completeness

Check declared traversal boundary, owner coverage, pagination, hard limits, inaccessible stores and unresolved endpoints.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.12 — Audit joint-premise semantics

Ensure a derivation requiring all premises is not represented as a set of independent alternative supports.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.13 — Audit alternative-derivation semantics

Ensure multiple sufficient derivations remain distinguishable and one lost path does not erase another valid support.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.14 — Audit recursive dependency handling

Identify strongly connected components and require owner-defined fixed-point or cycle semantics for recursive components.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.15 — Classify cycles without overclaim

Distinguish structural graph cycle, recursive rule dependency, causal feedback, mutual support and logical contradiction.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.16 — Classify upstream change events

Distinguish addition, deletion, replacement, retraction, version supersession, rule/policy/schema/context change and authority revocation.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.17 — Audit relation-specific propagation policy

Check the canonical owner has declared whether and how each edge type propagates review, invalidation, recomputation or no action.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.18 — Audit invalidation versus truth semantics

Ensure an affected conclusion is marked for review/recompute, not automatically false, withdrawn or contradicted.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.19 — Audit affected-set completeness

Compare canonical impact traversal with all known downstream consumers under the same exact graph snapshot.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.20 — Audit over-invalidation

Identify unaffected consumers incorrectly marked dirty due to generic or directionally incorrect edge traversal.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.21 — Audit under-invalidation

Identify consumers that rely on changed premises but remain current due to missing, stale or mis-typed dependency edges.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.22 — Audit readiness barriers

Verify recomputation waits until all required changed inputs and owner snapshots are resolved to one consistent version set.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.23 — Audit update-wave deduplication

Check the same exact operation/input/version/policy tuple is not needlessly scheduled more than once per update wave.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.24 — Audit incremental/full recompute equivalence

Where a full-recompute oracle exists, compare semantic outputs, provenance and epistemic statuses under identical rules and snapshots.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.25 — Audit provenance-path localization

Verify a review finding can trace from changed root through exact edges and derivation steps to affected output.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.26 — Audit stale intermediate artifact detection

Identify cached, materialized or persisted intermediate results whose input fingerprints no longer match current inputs.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.27 — Audit historical snapshot preservation

Ensure old conclusions retain the exact historical dependency snapshot and are not rewritten by current propagation.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.28 — Audit branch and counterfactual isolation

Prevent dependencies from one speculative branch leaking into another branch or committed knowledge without explicit merge.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.29 — Audit uncertainty and defeasible dependencies

Preserve uncertain, defeasible, negative and context-bound relations without collapsing them into unconditional support.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.30 — Audit cross-owner contract compatibility

Check relation types, identity/version conventions, completeness status, timestamps and propagation outcomes are semantically compatible.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.31 — Audit failure and partial-scan semantics

Return incomplete/unknown when traversal limits, timeouts, missing owners or schema mismatch prevent complete closure.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.32 — Audit resource-aware recomputation boundary

Verify incremental recompute selection respects owner budgets and does not silently skip high-risk dependents.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.33 — Audit repair and rollback separation

Ensure impact findings only route candidate review; they do not execute rollback, belief revision, merge or decision reversal.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.34 — Audit downstream decision exposure

Identify decisions, answers, plans, skills and actions consuming affected artifacts, without assuming all require automatic reversal.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.35 — Route findings to canonical owners

Route missing edges, propagation policy, trace, branch, revision and scheduler defects to their owning subsystem.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

### AL355.36 — Produce deterministic non-mutating integrity receipt

Emit pinned snapshot, typed paths, closure limits, affected/missed/excess sets, equivalence findings, owner routes and non-mutation proof.

**Выход:** read-only dependency-integrity finding with exact paths, evidence class, snapshot boundary, affected-set comparison and canonical owner route.

## 11. Инварианты INV355-01–INV355-44

- **INV355-01:** AL-355 audits cross-process dependency integrity; it does not own or create a canonical dependency graph.
- **INV355-02:** AL-355 does not duplicate AL-065 knowledge validity graph or impact propagation.
- **INV355-03:** AL-355 does not duplicate AL-272-76 exact ObjectRef index or governed revalidation routing.
- **INV355-04:** AL-355 does not duplicate AL-130 cognitive trace or deterministic replay.
- **INV355-05:** AL-355 does not duplicate AL-334 invariant-dependency contract audit.
- **INV355-06:** Every endpoint is pinned to exact owner, stable identity, type and version semantics.
- **INV355-07:** Every dependency edge has an explicit relation type and direction.
- **INV355-08:** Logical derivation, evidence support, causal influence, assumption and operational consumption remain distinct.
- **INV355-09:** Declared, runtime-observed and inferred dependencies remain distinct evidence classes.
- **INV355-10:** Every observed input read is bound to the exact version consumed by the operation.
- **INV355-11:** Dependency scope, condition, context and validity interval are preserved.
- **INV355-12:** Dependency edge provenance is available or explicitly marked incomplete.
- **INV355-13:** Dependency closure is bounded by an explicit owner/store/namespace and scan boundary.
- **INV355-14:** Partial scans, limits, inaccessible stores and unresolved endpoints cannot be marked complete.
- **INV355-15:** Joint premises are distinct from alternative sufficient derivations.
- **INV355-16:** Loss of one support path does not retract a conclusion with another valid independent derivation.
- **INV355-17:** Recursive dependencies require canonical fixed-point or cycle semantics.
- **INV355-18:** A graph cycle alone does not prove contradiction, infinite execution or causal feedback.
- **INV355-19:** Change classes distinguish addition, deletion, replacement, retraction, rule, policy, schema and context changes.
- **INV355-20:** Propagation policy is relation-specific and canonical-owner-authorized.
- **INV355-21:** Invalidation means review/recompute required; it does not mean the proposition is false.
- **INV355-22:** Impact traversal uses one exact graph and owner-schema snapshot.
- **INV355-23:** Under-invalidation and over-invalidation are reported separately.
- **INV355-24:** Recomputation waits for all required changed inputs to reach a consistent snapshot.
- **INV355-25:** Exact operation/input/version/policy tuples are deduplicated within an update wave unless iteration is authorized.
- **INV355-26:** Incremental and full recomputation are compared only under equivalent semantics and snapshots.
- **INV355-27:** Provenance paths identify recorded derivations but do not alone prove truth or causality.
- **INV355-28:** Stale intermediate artifacts are identified by exact input fingerprints.
- **INV355-29:** Historical conclusions preserve historical dependency snapshots.
- **INV355-30:** Speculative branch dependencies do not leak across branches without governed merge.
- **INV355-31:** Uncertain, defeasible, negative and context-bound dependencies are not flattened into unconditional support.
- **INV355-32:** Cross-owner edge and version contracts must be semantically compatible.
- **INV355-33:** Missing owner receipts or schema mismatches yield UNKNOWN/INCOMPLETE, not PASS.
- **INV355-34:** Resource budgets cannot silently exclude high-risk affected consumers.
- **INV355-35:** AL-355 does not execute recomputation, rollback, belief revision, merge or decision reversal.
- **INV355-36:** Downstream decisions are flagged for owner review, not automatically reversed.
- **INV355-37:** Findings are routed to canonical owners without forced mutation.
- **INV355-38:** Audit outputs are deterministic for identical pinned snapshots and receipts.
- **INV355-39:** Audit is read-only and proves canonical before/after hashes are unchanged.
- **INV355-40:** An audit verdict is bounded by the declared graph and observation boundary.
- **INV355-41:** Dependency completeness is not equivalent to completeness of all semantic or causal influences.
- **INV355-42:** Algorithm maturity is not implementation maturity; no tests are claimed before execution.
- **INV355-43:** No generic graph traversal is assumed correct for every relation type or cognitive domain.

- **INV355-44:** Every propagation and recomputation policy is versioned, owner-authorized and traceable to the exact contract used by the audit.

## 12. Десять временных read-only projections

### 1. ReasoningChangeCase

changed object/version, event class, authority, owner and audit purpose. Временная read-only projection; не canonical store.

### 2. CrossProcessGraphSnapshot

exact graph/edge/owner-schema/policy versions, time and completeness boundary. Временная read-only projection; не canonical store.

### 3. TypedDependencyEdgeProjection

endpoint identities/versions, relation type, direction, scope, condition and provenance. Временная read-only projection; не canonical store.

### 4. ObservedInputReadProjection

operation identity, exact input reads, versions, runtime event and capture method. Временная read-only projection; не canonical store.

### 5. DerivationSupportProjection

joint premises, alternative derivations, rule identity and support status. Временная read-only projection; не canonical store.

### 6. CycleAndRecursionProjection

SCC membership, recursion contract, fixed-point semantics and unresolved cycle findings. Временная read-only projection; не canonical store.

### 7. ImpactClosureProjection

affected nodes, missed/excess nodes, traversal limits, unresolved owners and closure status. Временная read-only projection; не canonical store.

### 8. IncrementalRecomputeProjection

dirty/ready/blocked/deduplicated tasks, input barrier and exact update-wave identity. Временная read-only projection; не canonical store.

### 9. RecomputeEquivalenceProjection

incremental/full outputs, semantic comparison, provenance and epistemic status. Временная read-only projection; не canonical store.

### 10. DependencyIntegrityAuditReceipt

bounded verdict, typed paths, historical snapshots, owner routes and non-mutation proof. Временная read-only projection; не canonical store.

## 13. Audit lifecycle

REQUESTED → CHANGE_AND_OWNER_PINNING → GRAPH_AND_SCHEMA_SNAPSHOT_PINNING → ENDPOINT_NORMALIZATION → RELATION_SEMANTICS_AUDIT → DECLARED_OBSERVED_INFERRED_SEPARATION → INPUT_READ_AUDIT → JOINT_AND_ALTERNATIVE_SUPPORT_AUDIT → CYCLE_AND_RECURSION_AUDIT → CHANGE_CLASSIFICATION → PROPAGATION_POLICY_AUDIT → CLOSURE_COMPLETENESS_AUDIT → UNDER_OVER_INVALIDATION_COMPARISON → READINESS_AND_DEDUP_AUDIT → INCREMENTAL_EQUIVALENCE_AUDIT → PROVENANCE_LOCALIZATION → HISTORICAL_AND_BRANCH_ISOLATION_AUDIT → CROSS_OWNER_RECONCILIATION → VERDICT → OWNER_ROUTING → NON_MUTATION_PROOF → RECEIPT_READY.

## 14. Verdict classes

- SUPPORTED_WITHIN_DECLARED_BOUNDARY
- DEPENDENCY_COVERAGE_GAP
- OBSERVED_READ_NOT_DECLARED
- DECLARED_EDGE_NOT_OBSERVED
- EDGE_SEMANTICS_MISMATCH
- VERSION_OR_SNAPSHOT_MISMATCH
- JOINT_PREMISE_COLLAPSED
- ALTERNATIVE_SUPPORT_ERASURE
- RECURSION_CONTRACT_MISSING
- CYCLE_SEMANTICS_UNRESOLVED
- UNDER_INVALIDATION
- OVER_INVALIDATION
- READINESS_BARRIER_VIOLATION
- UPDATE_WAVE_DUPLICATE
- INCREMENTAL_EQUIVALENCE_FAILURE
- STALE_INTERMEDIATE_ARTIFACT
- HISTORICAL_SNAPSHOT_MUTATION
- BRANCH_DEPENDENCY_LEAK
- PROPAGATION_POLICY_UNAUTHORIZED
- SCAN_INCOMPLETE
- OWNER_RECEIPT_CONFLICT
- UNKNOWN

A verdict is bounded to the pinned snapshot and declared observation boundary. It cannot certify all semantic dependencies or causal relations in the mind.

## 15. Downstream handoff

- **AL-065:** graph semantics, impact propagation and decision reassessment findings.
- **AL-272-65 / AL-272-76:** scientific dependency, exact ObjectRef and revalidation coverage findings.
- **AL-130:** missing input/trace provenance and replay correspondence.
- **AL-334:** cross-owner dependency contract incompatibility.
- **AL-129:** speculative branch dependency isolation and merge-boundary findings.
- **AL-330:** revision, invalidation and historical snapshot findings.
- **ALG-LOGIC-005:** persisted dependency impact traversal findings.
- **ALG-EXPR-DEP-001:** expression dependency and SCC interpretation findings.
- **Canonical executor/scheduler owners:** readiness, deduplication and incremental recomputation findings.

Owners retain authority to inspect, amend, reject or retire their own dependency declarations. AL-355 cannot force a change.

## 16. Output contract

Read-only Cross-Process Dependency Integrity Receipt:
- audit request and exact change event;
- canonical owner and graph/schema/policy snapshot tokens;
- observation boundary and scan limits;
- exact typed dependency edges and endpoint versions;
- declared/observed/inferred evidence classes;
- joint premises and alternative derivations;
- SCC and recursion contracts;
- expected and owner-reported affected sets;
- missed and excessive affected nodes;
- readiness barrier and update-wave dedup findings;
- incremental/full equivalence findings where oracle exists;
- provenance paths and stale intermediate artifacts;
- historical/branch isolation findings;
- incomplete coverage and unresolved owner semantics;
- bounded verdict and owner routes;
- deterministic input digest and non-mutation proof.

No graph, edge, knowledge item, decision, plan, skill or execution record is created or modified.

## 17. Acceptance criteria

- Existing canonical dependency stores and analyzers are reused; no duplicate graph is created.
- Every edge has exact endpoints, direction, type, scope and version semantics.
- Declared, observed and inferred dependencies remain distinct.
- Joint premises differ from alternative derivations.
- Recursive components require explicit owner semantics.
- Partial closure is never reported as complete.
- Under-invalidation and over-invalidation are detected separately.
- Affected consumers are compared against one pinned snapshot.
- Recompute readiness requires consistent input versions.
- Duplicate operation scheduling is checked against exact update-wave identity.
- Incremental/full comparison is performed only when an equivalent oracle exists.
- Historical conclusions and branch isolation are preserved.
- Impact is not interpreted as truth-value change.
- Rollback, belief revision and decision reversal remain owner-governed.
- Canonical state remains unchanged.
- Identical pinned inputs and owner receipts produce deterministic receipts.

## 18. EXP-267 — 84 scenarios

Полный набор T267-001–T267-084 находится в docs/experiments/267_AL355_CROSS_PROCESS_DEPENDENCY_INTEGRITY_VALIDATION_PLAN.md.

## 19. Maturity and implementation boundary

**L1 — current:** Research 54, architecture specification, 36 algorithms, 44 invariants, 10 transient read-only projections and EXP-267 plan.

**L2 — before implementation:**
1. Owner review by AL-065, AL-272-65/76, AL-130, AL-334, AL-129, AL-330 and existing PHP analyzer owners.
2. Inspect real APIs, SQL schemas, exact version rules, scan limits and runtime read-capture interfaces.
3. Map existing edge taxonomies without introducing a second taxonomy or registry.
4. Verify joint-premise and alternative-derivation representation in canonical records.
5. Verify SCC/fixed-point semantics for recursive rule owners.
6. Create fixtures for under/over-invalidation, multiple derivations, joint premises, partial scans, version drift, branch leakage, update-wave duplication and incremental/full mismatch.
7. Implement only read-only adapters after owner approval.
8. No GitHub Actions/CI during intermediate steps.

**L3 — independent validation:** exact identity/version, relation typing, observed reads, closure completeness, alternative support, cycles, readiness barriers, deduplication, recompute equivalence and non-mutation.

**L4:** relation-specific production use only after owner review and independent validation. No universal dependency completeness guarantee is implied.

## 20. Open questions

1. Which operation interfaces can record all actual versioned reads?
2. Which owner schemas encode joint premises versus alternative derivations?
3. Which recursive reasoning domains have fixed-point semantics?
4. Which edge types are review-only versus recomputation-triggering?
5. How do current owner APIs expose truncation, pagination and exact snapshot tokens?
6. Which workloads have a trustworthy full-recompute oracle?
7. How are dependencies on context, policy, model version, permissions and external tools captured?
8. How can hidden semantic assumptions be surfaced without inventing unsupported edges?

## 21. Итоговый архитектурный контракт

AL-355 отвечает на вопрос:

**«Когда меняется основание рассуждения, можем ли мы показать точную цепочку зависимостей, доказать границы обнаруженного влияния и гарантировать, что мозг не сохранил устаревшие выводы и не пересчитал без необходимости независимые?»**

Главный принцип: зависимость должна иметь точный смысл, направление, происхождение и версию; потеря одной опоры не всегда уничтожает вывод; цикл не всегда означает ошибку; пересмотр не равен опровержению; а инкрементальное обновление должно сохранять семантику полного пересчёта там, где такой эталон определён.
