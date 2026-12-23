# AL-AR04-600 — Unified Cognitive Knowledge Revision Coordination, Dependency Impact and Historical Consistency Preservation

**Identifier:** AL-AR04-600 / AL-600. **Parent:** AL-AR04-599 / PR #365 head. **Maturity:** L1 documentary architecture specification. **Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`. **Status:** no runtime, database migration, event broker, dependency graph store or automated belief-revision engine is implemented by this stage.

## 1. Purpose

AL-600 specifies the cross-owner coordination procedure required when a source, evidence item, claim, assumption, definition, formalization, proof environment, model, rule, candidate skill, policy or temporal condition changes and previously derived or consumed knowledge may no longer be valid.

The system must determine which exact records are potentially affected, why they are affected, which canonical owner must re-evaluate each record, what can safely remain in use, what must be treated as stale or unresolved, and how the historical state can be reconstructed. This is not a generic "update all dependent knowledge" routine. It is a bounded, typed, owner-governed impact process.

AL-600 owns the **coordination protocol and case-local impact analysis**. It does not own the epistemic state, belief-revision operator, evidence repository, contradiction manager, formal reasoning engine, knowledge store, World Model, learning/promotion system, action authorization or execution.

## 2. Architectural ownership and non-duplication

| Existing owner | Canonical responsibility retained | AL-600 interaction |
|---|---|---|
| AL-097 | Evidence integration and belief revision | Submit revision dossiers and dependency impact; never implement another belief-revision operator. |
| AL-105 / AL-107 | Confidence/metacognitive monitoring; uncertainty, ignorance and abstention | Consume their assessments; do not calculate substitute confidence or uncertainty. |
| AL-435 | Epistemic self-model, claim identity/revisions, assessments and epistemic decisions | Read canonical claim revisions; submit proposals; never mutate claim state. |
| AL-479 / AL-520 | Evidence accumulation, source dependence, synthesis and evidence strength | Consume evidence lineage and synthesis; do not rescore or resynthesize evidence. |
| AL-050 / AL-182 / AL-183 | Canonical evidence/provenance and immutable source/event lineage | Request append-only provenance changes; create no parallel graph or event ledger. |
| AL-521 | Contradiction episodes, scope normalization, containment and reconciliation dossiers | Route conflict consequences; never resolve contradictions locally. |
| AL-598 / AL-599 / AL-584 | Formalization fidelity, formal evidence admission, proof/solver execution | Request exact revalidation; never run or interpret a substitute prover. |
| AL-588 | Candidate learning, skill/rule revision and governed promotion | Submit candidate re-evaluation requests; never self-modify or promote. |
| AL-113 | Single canonical World Model | Submit authorized proposals; never write world facts directly. |
| AL-028 / AL-101 | Runtime execution orchestration and global planning | Use existing dispatch/planning contracts; AL-600 is not a scheduler or global planner. |
| AL-071 / AL-575 / AL-586 | Guardrails, sole action authorization and execution governance | Escalate stale-use hazards; never authorize, execute or inhibit physical action independently. |

AL-435 already owns the integrated epistemic self-model and consumes AL-097 belief-revision outcomes. AL-479 already specifies evidence accumulation and proportional revision. AL-521 already owns contradiction investigation and scoped containment. AL-600 must not copy their algorithms, records or authority. Its output is a **revision coordination dossier**: a bounded, case-local orchestration artifact that references owner records but is not a second claim, evidence, contradiction, dependency or memory database.

The case-local dependency slice is a temporary projection assembled from canonical owner-provided relations at pinned revisions. It is not a new global dependency graph, authoritative lineage store, truth-maintenance engine or persistent memory.

## 3. Core distinctions

1. **Change trigger vs. accepted change:** a report of correction, revocation or revision is an event to assess, not proof that the canonical object changed.
2. **Direct dependency vs. transitive impact:** a direct edge is explicit; transitive consequences require typed, scoped propagation rules and path witnesses.
3. **Derivation vs. support vs. common provenance:** logical premise dependency, empirical support, shared source lineage, causal dependence and mere citation have different propagation semantics.
4. **Affected vs. invalid:** an affected record needs assessment; it is not automatically false or unusable.
5. **Stale vs. revoked vs. refuted vs. superseded:** each status has a distinct owner-defined meaning and scope.
6. **Historical validity vs. present applicability:** a claim can have been valid at an earlier time and be stale now.
7. **Revalidation vs. re-computation:** an owner may decide that a result remains valid without rerunning every computation, but must record the justification and scope.
8. **Coordination completion vs. epistemic acceptance:** all handoffs can finish while the underlying proposition remains disputed, unknown or rejected.
9. **Local completeness vs. global completeness:** a bounded dependency slice may be complete for its declared scope while unknown dependencies remain outside it.
10. **Containment proposal vs. authorization:** AL-600 can identify hazards and request restrictions; only existing risk, action and execution owners can decide/enforce them.

## 4. Revision coordination case and data contract

A revision coordination case is an immutable, versioned dossier containing:
- case ID, parent/reopen case, idempotency key, trigger event and requester;
- case purpose, scope, baseline cutoff, shared-state revision and policy version;
- trigger kind, semantic-change classification and exact before/after references;
- canonical owner map and interface-contract versions;
- per-owner snapshot refs, watermarks, event IDs, read times and consistency guarantees;
- dependency slice refs, edge types, path witnesses, cycle/SCC records and missing-edge frontier;
- affected-object list with direct/transitive classification and explicit exclusion rationale;
- dimension-specific impact vector and uncertainty/coverage state;
- assumption, defeater, exception, shared-source and common-cause relations;
- competing revision branches and branch-specific assumptions;
- revalidation plan, requests, idempotency keys, receipts, retries and owner decisions;
- stale-use containment proposals, owner acknowledgements and downstream consumer status;
- AL-097/AL-435 epistemic proposals, AL-050 provenance handoffs, AL-521 conflict handoffs, AL-588 candidate requests and AL-113 World Model proposals;
- historical reconstruction parameters, closure status, unresolved obligations and reviewer disposition.

The case dossier does not replace canonical owner records. It stores references and coordination events only. Every owner decision remains in the owner's canonical record. Case-local copies are immutable snapshots with explicit source identity, revision, hash, cutoff and access conditions.

## 5. Status model

Case-level statuses: OPEN, BASELINE_PARTIAL, IMPACT_ANALYSIS, IMPACT_INDETERMINATE, REVALIDATION_PENDING, PARTIALLY_COMPLETE, BLOCKED, COMPLETE, COMPLETE_WITH_OPEN_ITEMS, ABANDONED, REOPENED.

Per-object coordination statuses: NOT_ASSESSED, POTENTIALLY_AFFECTED, AFFECTED_PENDING_OWNER, REVALIDATION_REQUESTED, REVALIDATION_RECEIVED, OWNER_CONFIRMED_VALID, OWNER_QUALIFIED, OWNER_REVISED, OWNER_REVOKED, OWNER_STALE, OWNER_REFUTED, OWNER_DISPUTED, OWNER_UNAVAILABLE, UNRESOLVED, NOT_AFFECTED_WITH_RATIONALE.

These are coordination labels, not replacements for the canonical epistemic statuses in AL-435, evidence states in AL-050, contradiction states in AL-521, proof statuses in AL-599 or candidate states in AL-588. A coordinator status must always include the owner record and exact revision to which it refers.

## 6. End-to-end coordination protocol

1. Receive and authenticate a trigger event; deduplicate it by stable identity and idempotency key.
2. Classify the trigger without treating the producer's label as canonical truth.
3. Pin the pre-change baseline at an explicit cutoff and record unavailable owners.
4. Resolve canonical identity and owner for every changed object.
5. Acquire read-only owner snapshots with exact revisions and consistency metadata.
6. Assemble a bounded, case-local dependency slice from canonical typed relations.
7. Validate edge semantics, direction, conditions, version predicates and source provenance.
8. Calculate direct dependents and typed transitive impact closure with path witnesses.
9. Detect cycles, shared assumptions, common sources and unresolved dependency frontiers.
10. Assess impact dimensions independently; preserve unknowns and non-comparable scales.
11. Prioritize revalidation and prepare only those containment requests that existing policies permit.
12. Preserve competing revision branches; do not force a single interpretation.
13. Determine the minimum defensible revalidation scope; unknown edges may widen the scope.
14. Issue idempotent, version-pinned requests to canonical owners.
15. Record all owner receipts separately; do not infer completion from submission or silence.
16. Integrate owner outcomes into the case-local view without overwriting prior states.
17. Route epistemic, provenance, contradiction, formal, learning and World Model consequences to their respective owners.
18. Verify downstream consumers have acknowledged relevant revision/status changes.
19. Close only when all required obligations are resolved or explicitly bounded as open.
20. Reopen through a new linked event when new evidence or dependency information arrives.
21. Preserve point-in-time reconstruction and post-revision regression evidence.

## 7. Thirty-seven coordination procedures

### AL600.01 — Open a knowledge-revision coordination episode

**Purpose.** A new source, evidence item, formal result, changed definition, corrected observation, contradiction, policy revision, expiry event or owner notification may initiate coordination. The coordinator creates a case-local dossier with a stable ID, trigger, requester, purpose, scope, cutoff and initiating event. It is not a new epistemic claim, contradiction case, evidence record or durable knowledge store.

**Inputs.** Trigger event and authorization to inspect; shared-state revision; scope; initiating owner event.

**Operations.** Create an immutable case header; classify the trigger as evidence arrival, source correction, claim revision, assumption withdrawal, rule/model revision, temporal expiry, contradiction, toolchain change, policy change or manual review; assign an idempotency key; bind the request to its source event.

**Output.** A case-local coordination dossier and explicit initial state; no claim state is changed.

**Failure and recovery.** Duplicate trigger returns the existing case reference; malformed or unauthenticated trigger is rejected; missing owner is recorded unavailable.

**Verification obligation.** Case identity, trigger provenance, idempotency, exact scope and non-mutation are independently checked.

### AL600.02 — Classify the change trigger and its semantics

**Purpose.** The same visible edit can have different downstream consequences. A source typo correction, proposition meaning change, evidence withdrawal, scope narrowing, new counterexample, changed model parameter, changed formal theorem, expired observation and policy change must not be collapsed into a generic update.

**Inputs.** Trigger event; before/after snapshots where available; source-owner classification; event time and record time.

**Operations.** Classify the change kind, semantic magnitude, direction, temporal applicability, reversibility, known uncertainty and expected impact class. Preserve the producer's classification separately from coordinator assessment.

**Output.** Typed trigger classification with rationale, unresolved dimensions and review owner.

**Failure and recovery.** Ambiguous classification remains MULTIPLE_CANDIDATES or UNKNOWN; conflicting producer and coordinator classifications are both retained and escalated.

**Verification obligation.** The classification is reproducible from the pinned event and does not infer a semantic change from file/name changes alone.

### AL600.03 — Pin the pre-change baseline

**Purpose.** A revision cannot be assessed without knowing what state it is changing. The baseline must be a coherent set of owner snapshots at an explicit cutoff, not an informal mixture of latest records.

**Inputs.** Canonical owner snapshot references; shared-state revision; temporal cutoff; consistency guarantees supplied by owners.

**Operations.** Acquire version-pinned claim, evidence, dependency, contradiction, formal dossier, learning-candidate and World Model references as relevant; record missing owners and non-atomic snapshot boundaries; preserve event watermarks.

**Output.** Baseline manifest containing exact owner refs, revisions, hashes, cutoff and known consistency gaps.

**Failure and recovery.** If a required owner cannot provide a pinned snapshot, the baseline is PARTIAL or BLOCKED; never substitute a guessed latest record.

**Verification obligation.** A reviewer can reconstruct which exact pre-change records were visible and which were unavailable.

### AL600.04 — Resolve canonical ownership for every affected object

**Purpose.** Each changed or dependent object has a canonical authority. Similar identifiers or replicated projections do not transfer ownership.

**Inputs.** Baseline manifest; object identifiers and type; owner registry/interface contracts.

**Operations.** Resolve object type and authoritative owner; distinguish authoritative record from cache, projection, replica, imported copy and consumer-side summary; record owner contract version.

**Output.** Owner map with one canonical authority per object and explicitly listed non-authoritative replicas.

**Failure and recovery.** Conflicting owners, missing owner mappings or ambiguous identity block mutation requests and remain explicit.

**Verification obligation.** No object is written by a non-owner; all handoffs name the exact owner and interface.

### AL600.05 — Acquire owner-pinned snapshots and receipts

**Purpose.** Impact analysis needs evidence from owners rather than stale local copies. Reads may complete at different times and are not assumed atomic.

**Inputs.** Owner map; exact object refs; baseline cutoff; read permissions.

**Operations.** Request read-only snapshots and receipts; record owner event IDs, returned revisions, read time, snapshot watermark, consistency guarantee and denied/unavailable responses.

**Output.** Snapshot bundle with per-owner completeness and freshness labels.

**Failure and recovery.** Timeout, partial response or out-of-order receipt remains PENDING/UNAVAILABLE; retries are idempotent and do not imply acceptance.

**Verification obligation.** Every consumed owner result is traceable to a request and exact response revision.

### AL600.06 — Resolve identity, revision and semantic equivalence

**Purpose.** Aliases, renamed records, merged concepts and reused filenames can conceal distinct objects. Identity matching must not silently collapse historical records.

**Inputs.** Candidate identifiers, semantic fingerprints, owner identity-resolution responses, prior lineage.

**Operations.** Compare stable IDs, revisions, source hashes, proposition snapshots, semantic fingerprints, scope and explicit supersession links; ask canonical owners to resolve conflicts.

**Output.** Identity resolution dossier with SAME_OBJECT, NEW_REVISION, LINKED_VARIANT, SUPERSEDES, DUPLICATE_REFERENCE or UNRESOLVED outcomes.

**Failure and recovery.** Name similarity or matching excerpts alone never authorize merge; unresolved identity blocks propagation beyond a conservative hold.

**Verification obligation.** Identity decision includes evidence and exact owner confirmation where required.

### AL600.07 — Build a case-local dependency slice

**Purpose.** The coordinator needs only the dependency neighborhood relevant to the trigger. It must not create a second global knowledge graph.

**Inputs.** Owner-provided typed dependency edges; trigger object; scope and cutoff.

**Operations.** Read the relevant edges from AL-435/AL-050/AL-182/183/AL-479/AL-520/AL-521/AL-588/AL-598/AL-599/AL-113 and other canonical owners; create a bounded, version-pinned case-local slice with source refs for every edge.

**Output.** A temporary dependency slice, not a canonical store, with coverage and missing-edge disclosures.

**Failure and recovery.** If an owner cannot expose dependency data, mark the slice incomplete; do not infer missing edges from text mentions or graph proximity.

**Verification obligation.** Every edge resolves to an owner record, exact revision and typed relation.

### AL600.08 — Classify dependency-edge semantics

**Purpose.** A reference is not always a logical dependency. Distinguish premise, derivation, evidence support, semantic interpretation, model parameter, implementation dependency, shared source, temporal prerequisite, policy gate, candidate lineage and mere citation.

**Inputs.** Dependency slice; canonical edge types and definitions; owner contracts.

**Operations.** Validate each edge type, direction, polarity, conditionality, scope, version and dependency role; preserve multiple edge types between the same pair; reject unknown edge semantics from closure calculations.

**Output.** Typed dependency-edge register with verified, conditional, disputed, unknown and invalid states.

**Failure and recovery.** Unknown or ambiguous edge types are quarantined from automatic transitive propagation and sent for owner clarification.

**Verification obligation.** No untyped citation or co-occurrence is treated as proof of derivation.

### AL600.09 — Identify direct dependents of the changed object

**Purpose.** Direct dependents are records whose declared validity, derivation, applicability or evidence relation can be affected by the trigger.

**Inputs.** Pinned dependency slice; trigger identity and revision; edge semantics.

**Operations.** Select outgoing/incoming dependency directions according to each typed relation; evaluate edge conditions and version predicates; record why each object is directly affected or excluded.

**Output.** Direct impact set with positive and negative selection explanations.

**Failure and recovery.** Missing edge direction, unresolved object identity or unknown condition yields INDETERMINATE, not unaffected.

**Verification obligation.** Every inclusion/exclusion can be replayed against the pinned graph slice.

### AL600.10 — Compute transitive impact closure with bounded semantics

**Purpose.** Changes can affect derived conclusions several steps downstream. Closure must respect edge type, conditions, scope and stop rules rather than blindly traversing every reference.

**Inputs.** Direct impact set; typed dependency slice; traversal policy; resource/time bounds.

**Operations.** Traverse only declared propagating edge types; retain path witnesses; stop at canonical owner boundaries, unrelated scopes and non-propagating references; calculate lower/upper impact bounds when coverage is incomplete.

**Output.** Transitive impact closure with exact paths, depth, omitted boundaries and completeness status.

**Failure and recovery.** Cycles, unavailable edges, resource limits or missing pages produce PARTIAL closure with explicit frontier; no claim of global completeness.

**Verification obligation.** Independent replay returns the same closure under the same graph snapshot and policy.

### AL600.11 — Detect dependency cycles and strongly connected regions

**Purpose.** Circular dependencies may make ordinary topological ordering invalid and may indicate mutually defined claims, feedback systems or malformed lineage.

**Inputs.** Typed dependency slice and computed closure.

**Operations.** Detect cycles by edge class; compute strongly connected components; distinguish legitimate recursive definitions, mutually constrained models, circular evidence justification and accidental cycles; request owner interpretation.

**Output.** Cycle dossier with component members, edge witnesses, cycle type and allowed handling.

**Failure and recovery.** Do not break cycles by arbitrary deletion or choose an arbitrary node as root; unresolved circular justification blocks affected promotion.

**Verification obligation.** Every cycle has exact edge evidence and a disposition from the relevant owner.

### AL600.12 — Assess impact dimensions without collapsing them

**Purpose.** Impact is multidimensional: truth status, derivation validity, scope, freshness, applicability, safety relevance, memory use, candidate status and execution dependency can differ.

**Inputs.** Impact set; owner assessments; task/context scope; AL-107 uncertainty states.

**Operations.** For each dependent record assess affected dimensions separately, using owner-native scales; do not create a single severity score that hides different dimensions.

**Output.** Impact vector and dimension-specific evidence for each dependent record.

**Failure and recovery.** Unknown dimension remains UNKNOWN; no weighted average or severity label replaces native assessments.

**Verification obligation.** The report exposes evidence, evaluator, limitations and confidence for each dimension.

### AL600.13 — Determine urgency and temporary containment proposals

**Purpose.** A stale inference may be harmless in an archived explanation or hazardous if used in a current engineering decision. Temporary restrictions must be proportionate and authorized.

**Inputs.** Impact vectors; downstream use inventory; risk owner policy; AL-071/AL-386/AL-575/AL-586 contracts.

**Operations.** Assess active consumption, reversibility, consequence, time sensitivity and safety relevance; prepare narrowly scoped hold, warning, recheck or quarantine requests to the actual owners.

**Output.** Prioritized containment recommendations with explicit owner and expiry/review condition.

**Failure and recovery.** The coordinator cannot itself revoke a claim, block runtime, stop a machine or authorize action; missing risk authority causes escalation and conservative reporting.

**Verification obligation.** Every proposed containment action names the authority that must decide and the exact affected scope.

### AL600.14 — Preserve competing revision branches and alternatives

**Purpose.** New evidence may support more than one interpretation or revision. The coordinator must preserve alternatives rather than force one path prematurely.

**Inputs.** Owner alternatives; claim revisions; assumptions; AL-521 conflict dossiers; AL-107 uncertainty records.

**Operations.** Assign stable branch IDs; capture branch-specific assumptions, premises, dependencies, scope and expected discriminating evidence; maintain a shared parent baseline.

**Output.** Alternative branch manifest linked to one case and canonical owner records.

**Failure and recovery.** Branches are not separate minds or independent memories; unresolved branches remain visible and cannot be silently merged.

**Verification obligation.** Branch identity, lineage and branch-specific dependencies remain reconstructible.

### AL600.15 — Identify assumption and defeater dependencies

**Purpose.** A conclusion may depend on explicit assumptions, defaults, exclusions, closed-world boundaries, calibration conditions or defeasible rules. Withdrawal of an assumption has a different impact from a new observation.

**Inputs.** AL-435 inference steps; AL-598 assumptions; AL-599 formal proof dependency inventory; AL-479/520 evidence models.

**Operations.** Extract explicit and implicit-but-declared assumptions; map each to the exact dependent derivations; distinguish defeaters, exceptions, rebuttals and undercutters; request missing assumption disclosure.

**Output.** Assumption dependency matrix with source and owner references.

**Failure and recovery.** Undeclared assumptions are reported as a completeness defect, not invented; absence of a recorded assumption is not proof of independence.

**Verification obligation.** Every affected derivation lists assumptions and the exact reason a withdrawal would matter.

### AL600.16 — Distinguish support, derivation, common-cause and mere association

**Purpose.** A record can be supported by evidence without being logically derived from it; two records may share a source without one depending on the other.

**Inputs.** Typed dependency edges; AL-050 provenance; AL-479/520 evidence-dependence assessments; AL-599 formal bindings.

**Operations.** Partition relations into logical premise, empirical support, evidence dependence, source lineage, common cause, semantic mapping, temporal prerequisite, causal relation and citation-only relation.

**Output.** Dependency semantics report; only eligible relation types propagate specific invalidation consequences.

**Failure and recovery.** Do not propagate truth falsity through support edges as if they were logical entailment; do not infer independence from separate record IDs.

**Verification obligation.** Propagation rules are relation-specific, scoped and documented.

### AL600.17 — Route contradiction consequences to AL-521

**Purpose.** An apparent conflict requires AL-521's context normalization, conflict classification and containment; a revision coordinator must not resolve the contradiction itself.

**Inputs.** Affected claims, evidence and owner refs; AL-521 interface version.

**Operations.** Submit exact affected assertions, scope deltas, time intervals, modalities, dependency paths and source changes; receive contradiction episode refs and status receipts.

**Output.** AL-521 handoff with pending/accepted/rejected status and linked episode refs.

**Failure and recovery.** No local contradiction episode or truth decision is created; owner unavailability leaves conflict unresolved.

**Verification obligation.** The handoff preserves source-native assertions and all scope dimensions.

### AL600.18 — Route formal proof and model-checking changes through AL-599/AL-584

**Purpose.** Changes to theorem statements, proof assumptions, checkers, solver versions, proof objects or formalization dossiers can invalidate formal support without changing empirical evidence.

**Inputs.** AL-599 claim bindings; AL-598 dossiers; AL-584 proof receipts; toolchain/dependency manifests.

**Operations.** Identify affected theorem targets, proof objects, assumption closures, formalization dossiers and checker environments; request revalidation through canonical owners.

**Output.** Formal revalidation request with exact prior receipt and changed dependency.

**Failure and recovery.** The coordinator does not re-run a prover, reinterpret SAT/UNSAT or promote proof results; unavailable checker remains unavailable.

**Verification obligation.** No old proof receipt is reused for a changed target or trust environment without owner-approved impact assessment.

### AL600.19 — Route learning and reusable-rule consequences through AL-588

**Purpose.** A revised conclusion may affect candidate algorithms, skills, abstractions, procedures or learned rules. A new evidence item is not automatic permission to change a skill.

**Inputs.** AL-588 candidate IDs/revisions; AL-050 evidence refs; affected inference and skill dependencies.

**Operations.** Identify candidate rules that depend on changed claims; prepare candidate re-evaluation requests with regression scope, known counterexamples and provenance; keep promoted knowledge separate.

**Output.** AL-588 handoff list with candidate revision refs and required re-evaluation obligations.

**Failure and recovery.** No candidate is promoted, skill modified or runtime behavior self-updated by the coordinator.

**Verification obligation.** Every candidate change remains governed by AL-588 and human/owner approval policy.

### AL600.20 — Assess temporal validity, expiry and event ordering

**Purpose.** A change may be time-local: a claim can have been valid historically but no longer apply, or a late-arriving report may describe an earlier event.

**Inputs.** AL-595 time model; valid/transaction/event times; expiry policies; owner event receipts.

**Operations.** Compare event time, valid time, publication/observation time, record time and decision time; distinguish late arrival, clock uncertainty, expiration, supersession and retroactive correction.

**Output.** Temporal impact map with exact intervals and ordering confidence.

**Failure and recovery.** Unknown clock order or uncertain validity interval remains ambiguous; no current-state conclusion is inferred from receipt order alone.

**Verification obligation.** Temporal comparisons retain clock source, uncertainty and interval semantics.

### AL600.21 — Determine the minimum sufficient revalidation scope

**Purpose.** Revalidating everything is costly; revalidating too little leaves stale results. The minimum scope must be justified by dependency semantics and owner policies.

**Inputs.** Impact closure; typed edge semantics; owner-specific validation policies; cycle and unknown-edge reports.

**Operations.** Compute a candidate revalidation frontier; include changed nodes, affected dependents, necessary premises, shared assumptions, model parameters and dependent outputs; retain excluded regions with reasons.

**Output.** Proposed revalidation plan with exact item list, dependency paths and completeness limits.

**Failure and recovery.** Unknown dependency or missing edge may widen the required scope; no cost optimization may override safety or owner policy.

**Verification obligation.** A reviewer can verify that every affected path reaches a revalidated, withdrawn, scoped or explicitly unresolved boundary.

### AL600.22 — Issue version-pinned revalidation requests to canonical owners

**Purpose.** Revalidation is performed by the owner of the affected object or its designated evaluator, not by the coordinator.

**Inputs.** Revalidation plan; owner map; exact revisions; baseline and trigger IDs.

**Operations.** Create idempotent requests carrying old and new revisions, change description, scope, dependency paths, required tests, expected receipts and deadline/review policy; send through existing interfaces.

**Output.** Request ledger with request IDs, owner IDs, delivery/receipt status and idempotency keys.

**Failure and recovery.** Unavailable owners remain PENDING/UNAVAILABLE; retries do not duplicate logical requests; no shadow owner is substituted.

**Verification obligation.** Every request is traceable to a precise affected record and owner contract.

### AL600.23 — Process owner receipts and revision decisions

**Purpose.** Owners may accept, reject, qualify, supersede, request more evidence or mark a result inconclusive. The coordinator records rather than overwrites these decisions.

**Inputs.** Owner request IDs; signed or authenticated owner receipts; exact decision payloads.

**Operations.** Validate receipt identity, request correlation, revision, scope, decision authority, time, status and provenance; append the receipt and update the case-local view only.

**Output.** Receipt ledger with separate submitted, delivered, received, reviewed, accepted, rejected and superseded states.

**Failure and recovery.** Malformed, duplicate, stale, out-of-order or conflicting receipts are quarantined; no status is inferred from silence.

**Verification obligation.** Receipt is authentic under the owner contract and applies only to its declared revision/scope.

### AL600.24 — Handle unavailable owners, partial completion and retries

**Purpose.** Cross-owner revision is not atomic. Some owners may finish while others remain pending; retries and delayed responses must not create false completion.

**Inputs.** Request ledger; owner availability; retry policy; idempotency keys; prior receipts.

**Operations.** Maintain per-owner state; apply bounded retry/backoff only under existing runtime policy; preserve partial outcomes; maintain a visible unresolved frontier; reconcile late receipts against current case revision.

**Output.** Partial completion state with outstanding owners and exact retry history.

**Failure and recovery.** No all-or-nothing transaction is fabricated; no local substitute store or manual status patch is allowed.

**Verification obligation.** A case cannot be declared complete while required owners or dependencies remain unresolved.

### AL600.25 — Resolve conflicting owner decisions without majority voting

**Purpose.** Two owners may return apparently incompatible decisions because they own different dimensions or scopes. A coordinator cannot settle disputes by averaging or voting.

**Inputs.** Conflicting receipts; owner authority matrix; scope/contract definitions; AL-521 where relevant.

**Operations.** Normalize the exact object, scope, dimension and time of each decision; determine whether the decisions are genuinely incompatible or orthogonal; route unresolved conflict to the owner with authority or AL-521.

**Output.** Decision conflict dossier with preserved original receipts and escalation route.

**Failure and recovery.** No majority vote, confidence averaging or silent precedence is permitted; missing authority remains BLOCKED.

**Verification obligation.** Resolution names the authority and does not rewrite either original receipt.

### AL600.26 — Issue stale-use containment and invalidation proposals

**Purpose.** Affected results may remain visible in historical records while being unsafe for current use. Staleness, revocation and invalidity are not equivalent.

**Inputs.** Impact classification; owner policies; active downstream consumers; risk/safety requirements.

**Operations.** Request the canonical owner to mark affected records stale, revoked, under review, scope-limited or quarantined; publish warning references to consumers only through authorized interfaces.

**Output.** Containment request and owner response, with effective time and scope.

**Failure and recovery.** Coordinator cannot mutate canonical status or enforce a runtime block; AL-575/AL-586/AL-071 remain the enforcement boundary.

**Verification obligation.** A result is treated as restricted only after the authorized owner confirms it, unless a separately defined emergency policy grants immediate hold authority.

### AL600.27 — Integrate revalidation outcomes without erasing prior states

**Purpose.** Revalidation may confirm, narrow, expand, replace, reject or leave a prior result unresolved.

**Inputs.** Owner receipts; old/new revisions; evidence and test reports; scope deltas.

**Operations.** Bind new outcome to its exact test, evidence and owner revision; preserve old assessment; update case-local dependency view; record what was not revalidated.

**Output.** Versioned outcome map with prior and current owner records linked.

**Failure and recovery.** A new result does not retroactively alter historical validity; missing test evidence remains unknown.

**Verification obligation.** Historical and current projections can be reconstructed independently.

### AL600.28 — Prepare epistemic revision proposals for AL-097/AL-435

**Purpose.** The coordinator may identify that a claim requires reassessment but cannot itself revise beliefs or accepted knowledge.

**Inputs.** Impact dossier; evidence and formal receipts; AL-435 claim revisions; AL-097 revision interface.

**Operations.** Prepare proposed affected claims, old/new evidence, branch alternatives, scope changes, dependency consequences, uncertainty, defeaters and required owner checks; submit to AL-097/AL-435.

**Output.** Epistemic revision proposal with owner receipt and explicit non-decision status.

**Failure and recovery.** No direct claim-state mutation, confidence update or promotion; no new claim identity is invented.

**Verification obligation.** Proposal contains enough information for AL-435/AL-097 to make an independently accountable decision.

### AL600.29 — Coordinate evidence and provenance updates through AL-050/AL-182/183

**Purpose.** A correction or withdrawal may require source/evidence records and derivation links to be updated by canonical provenance owners.

**Inputs.** Source revisions; AL-050 evidence IDs; AL-182/183 lineage refs; affected bindings.

**Operations.** Request append-only correction, revocation, supersession or relation updates; verify new source hashes and historical links; retain source-native records.

**Output.** Provenance handoff and receipts with old/new evidence revisions.

**Failure and recovery.** No duplicate provenance graph; no deletion or mutation of original source records.

**Verification obligation.** Each new relation preserves provenance and exact source revision.

### AL600.30 — Prepare authorized World Model change proposals for AL-113

**Purpose.** Some revised claims may affect the shared World Model; not every epistemic revision should change the represented world.

**Inputs.** AL-113 entity/relationship revisions; epistemic owner decisions; grounding and temporal evidence.

**Operations.** Identify exact World Model assertions and scope; require qualified claim/evidence receipts and appropriate grounding; submit proposed state delta to AL-113.

**Output.** World Model proposal with preconditions, evidence and owner receipt.

**Failure and recovery.** No direct World Model write; plans, hypotheses and disputed claims are not factual updates.

**Verification obligation.** Only AL-113 accepts a canonical World Model transition.

### AL600.31 — Coordinate candidate knowledge and skill re-evaluation

**Purpose.** A general rule or skill may rely on a claim that has been narrowed, refuted or superseded. The candidate must be reviewed in its own scope.

**Inputs.** AL-588 candidate registry; skill dependencies; regression tests; AL-050 evidence.

**Operations.** Create a candidate re-evaluation dossier identifying affected algorithm steps, preconditions, examples, counterexamples and tests; request AL-588 owner decision.

**Output.** Candidate revision requests and test obligations.

**Failure and recovery.** No automatic rewrite, promotion, retirement or self-modification of algorithms or skills.

**Verification obligation.** All candidate decisions remain owner-governed and preserve prior candidate revisions.

### AL600.32 — Verify downstream use and action-boundary separation

**Purpose.** Even after a result is marked stale, cached summaries, plans or execution requests may still refer to it.

**Inputs.** Owner restriction receipts; consumer dependency reports; AL-071/AL-575/AL-586 references.

**Operations.** Ask consumers to acknowledge new revision and status; verify no prohibited consumer still relies on the old result; route any physical action implications to existing authorization and execution owners.

**Output.** Downstream acknowledgement ledger and unresolved-use report.

**Failure and recovery.** The coordinator cannot authorize, execute, cancel or physically inhibit an action; unresolved safety exposure escalates to proper authority.

**Verification obligation.** Every affected consumer is acknowledged or explicitly marked unknown/unavailable.

### AL600.33 — Close a revision coordination dossier

**Purpose.** Closure means required owner obligations are resolved or explicitly accepted as unresolved under a bounded disposition; it does not mean all underlying claims are true.

**Inputs.** All owner receipts; impact closure; revalidation map; unresolved frontier; reviewer policy.

**Operations.** Check required owners, affected objects, unresolved paths, historical links, outstanding retries, active consumers, scope and expiry; classify closure as COMPLETE, COMPLETE_WITH_OPEN_ITEMS, BLOCKED or ABANDONED.

**Output.** Immutable closeout record with exact evidence and unresolved items.

**Failure and recovery.** A blocked or incomplete case cannot be relabeled complete; closure does not alter canonical owner records.

**Verification obligation.** Independent reviewer can reproduce closure decision from the pinned case snapshot.

### AL600.34 — Reopen a prior case when new evidence or dependency arrives

**Purpose.** A closed dossier may become relevant again when a late source, corrected interpretation, changed toolchain or newly discovered dependency arrives.

**Inputs.** Prior case ID and closeout; new event; changed dependency map.

**Operations.** Create a linked new case revision or reopening event; preserve old closeout; calculate the incremental impact delta; request owner review of previously closed obligations.

**Output.** Reopening record with link to original case and changed frontier.

**Failure and recovery.** Never edit or delete the original closeout; no automatic reuse of prior owner approvals for new revisions.

**Verification obligation.** Reopening rationale and newly affected records are explicit.

### AL600.35 — Reconstruct historical knowledge state at a selected cutoff

**Purpose.** A reviewer must be able to answer what the system could legitimately use at a past point, including what was known, pending, stale or unavailable then.

**Inputs.** Append-only case events; owner snapshots and receipts; time model; versioned projection rules.

**Operations.** Reconstruct baseline, changes, owner decisions, stale-use windows, open branches and consumer acknowledgements at the chosen cutoff; distinguish event time from record time.

**Output.** Point-in-time reconstruction with evidence completeness and clock uncertainty.

**Failure and recovery.** If history is missing or inconsistent, report a reconstruction gap; do not infer past acceptance from current state.

**Verification obligation.** Independent reconstruction from the same immutable inputs yields the same projection or the same declared uncertainty.

### AL600.36 — Monitor post-revision regressions and unexpected collateral effects

**Purpose.** A valid local correction may break a dependent algorithm, widen uncertainty, reduce capability or cause a new contradiction in another domain.

**Inputs.** Post-revision monitoring results; regression suites; AL-588 skill metrics; AL-521 conflict updates; AL-435 assessments.

**Operations.** Collect bounded post-change observations; compare declared expected effects and non-regression obligations; identify newly affected claims and reopen coordination where required.

**Output.** Post-revision monitoring dossier with regression, drift and reopen events.

**Failure and recovery.** Monitoring does not self-promote knowledge or automatically rewrite rules; urgent risks go to canonical risk/action owners.

**Verification obligation.** Every observed regression is linked to exact deployed/active revision and evaluation context.

### AL600.37 — Audit end-to-end revision trace and explain the final disposition

**Purpose.** A final explanation must show why each affected result was retained, revised, qualified, withdrawn, stale, blocked or unresolved.

**Inputs.** Complete case event history; owner decisions; dependency paths; revalidation outcomes; unresolved frontier.

**Operations.** Generate a source-to-trigger-to-dependent-record-to-owner-decision trace; separate facts, owner assertions, coordinator classifications and unresolved interpretations; produce human-readable and machine-auditable explanation.

**Output.** End-to-end audit trace with evidence links and disposition rationale.

**Failure and recovery.** No narrative may overstate what owners confirmed; unknown and missing receipts remain explicit.

**Verification obligation.** An independent reviewer can trace every final disposition to a canonical owner decision and exact evidence.

## 8. Propagation semantics

The following relation classes have separate impact rules; no universal "invalidate descendants" operation is permitted.

| Relation class | What a change may affect | What it does not establish |
|---|---|---|
| Logical premise / formal derivation | Validity of dependent derivation under exact premise and rule revision | That all empirically supported claims are false |
| Empirical evidence support | Relevance, strength, scope, freshness or owner assessment of supported claim | Logical entailment or automatic refutation |
| Source/provenance derivation | Integrity, lineage, source authenticity review and evidence availability | That every downstream statement is false |
| Shared source/common cause | Independence and aggregate evidence strength | Direct derivation between records |
| Semantic interpretation | Meaning, referent, quantifier, modality, unit or scope mapping | Automatic invalidation of unrelated claims |
| Model parameter / configuration | Model outputs and conclusions conditioned on that parameter/configuration | Universal invalidity outside affected configuration |
| Assumption / defeasible rule | Conclusions conditional on the assumption or defeated by exception | Rejection of independent derivations |
| Temporal validity | Applicability within a valid-time interval | Retroactive falsity outside that interval |
| Policy / acceptance criterion | Status under a changed policy version | Change to historical evidence itself |
| Candidate skill / algorithm dependency | Need to re-evaluate candidate procedures and regression coverage | Permission for automatic self-modification |
| Citation-only / mention | Traceability and possible review of context | Any automatic truth or derivation propagation |

A dependency edge is eligible for propagation only when its canonical owner declares the edge type, direction, scope, version and semantics. Missing or unknown edges create an explicit uncertainty frontier. The absence of a discovered dependency is not proof that no dependency exists.

## 9. Revalidation and containment rules

- A changed source does not automatically invalidate every document that cites it; the exact evidence relation and use must be evaluated.
- A changed premise can invalidate a derivation while leaving the source observation intact.
- A withdrawn assumption affects only derivations that actually depend on it, including declared defeasible dependencies.
- A changed theorem statement, formalization dossier, proof environment or checker can invalidate formal support without directly changing empirical observations.
- A change in model adequacy may affect conclusions derived from that model, but does not automatically refute raw measurements.
- A narrowed claim may preserve a supported subset while requiring a new revision and leaving the broader claim unresolved or unsupported.
- A stale result can remain useful as historical evidence, but must not be presented as current without explicit temporal qualification.
- A revalidation PASS is local to the exact revision, scope, toolchain and procedure tested.
- A partial owner response does not imply a globally consistent or complete revision.
- No coordinator-level rollback rewrites history. Corrections are new owner revisions or compensating events, with links to the event being corrected.
- If active downstream use could cause consequential harm, the coordinator escalates to the canonical risk/action authority; it never invents an emergency authorization.
- All pending, unavailable, rejected, disputed, stale, superseded and inconclusive outcomes remain queryable.

## 10. Read-only audit projections

AL-600 defines 36 read-only projections: trigger and case identity; baseline manifest; canonical owner map; owner snapshot freshness; change classification; identity resolution; dependency slice coverage; typed edge semantics; direct impact set; transitive closure; cycle/SCC map; impact dimensions; uncertainty frontier; competing branches; assumption/defeater dependencies; common-source dependencies; temporal validity; revalidation scope; owner request ledger; receipt authenticity; partial completion; owner decision conflicts; stale-use containment; downstream acknowledgements; epistemic handoffs; provenance handoffs; contradiction handoffs; formal revalidation handoffs; candidate skill/rule handoffs; World Model proposals; historical point-in-time reconstruction; closure obligations; reopen lineage; post-revision regressions; end-to-end audit trace.

Every projection is read-only, revision-pinned and explicit about coverage. A projection cannot write to AL-435, AL-050, AL-521, AL-588, AL-113, AL-575 or AL-586.

## 11. Safety, governance and single-mind invariants

AL-600 is a procedure family within one Cognitive Identity, one shared Working State and one logical Long-Term Memory. Parallel workers or domain skills may calculate local impact candidates, but they do not own separate beliefs, revision authority, persistent memory or final acceptance. All results return to the shared state with exact context, provenance, revision and uncertainty.

AL-600 does not authorize or execute external actions. It cannot change a robot, machine, production process, external account, deployment, codebase or physical environment. AL-575 remains the sole authorization boundary and AL-586 the execution-governance owner. A stale-knowledge warning, plan, simulation or dependency graph is not an authorization.

Knowledge and algorithm changes remain candidates. AL-588 promotion and owner/human governance remain mandatory. No automatic self-rewriting, self-promotion, hidden rule replacement or deletion of historical evidence is allowed.

## 12. Failure vocabulary and recovery

Failures include missing trigger provenance, conflicting identity, owner unavailable, stale snapshot, incomplete dependency slice, unknown edge semantics, cyclic justification, incomplete closure, unbounded propagation, ambiguous scope, incompatible owner decisions, duplicate or out-of-order receipts, changed baseline, failed revalidation, missing downstream acknowledgement, unauthorized status change, history gap and reconstruction mismatch.

Recovery is append-only: preserve the failed attempt, identify the exact boundary, create a new request/case revision, obtain corrected owner evidence, recompute the bounded impact slice and compare it with the prior result. Never repair by deleting the failed event or rewriting an old owner receipt.

## 13. Maturity and explicit non-claims

L1 documentary specification only. This stage does not implement a belief-revision operator, truth-maintenance system, global dependency graph, provenance store, event broker, distributed transaction coordinator, SQL schema, materialized view service, stale-cache invalidator, scheduler, theorem prover, risk engine or action authorization service. No live owner APIs, runtime behavior, database migration, deployment or empirical performance is claimed.

All validation scenarios remain NOT_STARTED until executed with exact fixtures, owner receipts and review records. GitHub Actions are prohibited absent separate direct approval; none are added or invoked.
