# AL508-CSEA-001 — Compositional Skill Evidence Assurance

**Parent owner:** AL-AR04-508 — Competence Envelope and Transfer Readiness  
**Maturity:** L1 / PROPOSED / OWNER_REVIEW_REQUIRED  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`  
**Architecture:** one unified cognitive identity, shared Working State, canonical competence dossiers and one governed learning lifecycle.  
**Authority:** read-only evidence assurance; no skill creation, competence promotion, execution authorization or deployment authority.

## 1. Purpose and accepted gap

The repository already specifies:
- **AL-508**: competence atoms, skill graph, prerequisites, multidimensional evidence, applicability envelopes, transfer probes, readiness and competence lifecycle.
- **AL-577.30**: capability composition and dependency analysis, including subskills, interfaces, resources, permissions and verified dependencies.
- **AL-588.12/.17/.19–.26**: skill candidate construction, transfer validation, falsification, independent verification, controlled evaluation, retention/interference, versioning, proposal, governed promotion and monitoring.
- **AL-630**: formal cross-owner contract composition and end-to-end guarantee derivation.
- **AL-423**: directional interface compatibility.
- **AL-570**: executive control and resource scheduling.
- **AL-575/586**: permission, authorization and action execution governance.
- **AL-641**: recovery strategy, reversibility, compensation and post-recovery integrity.
- **AL-600**: cross-owner dependency impact and historical consistency.

**Accepted gap:** a single evidence contract that proves a *composite cognitive skill* is more than the conjunction of individually demonstrated component skills. The missing assurance question is whether exact skill versions can be composed in a particular topology such that every handoff is compatible, assumptions are discharged, preconditions/postconditions and invariants remain valid along every path, resources and temporal snapshots are compatible, side effects are authorized, failures are contained, concurrency is safe, and the end-to-end task has been independently evaluated.

This profile is a supplementary assessment contract under AL-508. It does not create a skill registry, competence model, composition engine, contract algebra, scheduler, learner, evaluator, permission service or execution controller. AL-630 remains canonical for formal system-contract composition. AL508-CSEA specializes the *evidence and competence question* for learned cognitive skills and routes formal contract obligations to AL-630.

## 2. Scope and key distinction

**Component competence does not imply composite competence.** If skills (S_1,ldots,S_n) have each been demonstrated in isolation, this does not establish that (S_1 circ cdots circ S_n) is correct, complete, robust, safe or resource-feasible. Interactions can introduce:
- semantic/type/unit/coordinate-frame mismatches;
- unmet assumptions at a producer-consumer handoff;
- state, temporal or snapshot discontinuity;
- branch, ordering, concurrency and shared-resource conflicts;
- error amplification, partial completion and irreversible side effects;
- context loss, stale intermediate data and hidden human/tool assistance;
- composite-only failure modes that do not occur in isolated component evaluation.

The assessment unit is the exact tuple:

`Composition = (TaskContract, ComponentSkillVersions, Topology, HandoffContracts, Environment, ResourceEnvelope, AuthorityContext, EvaluationProtocol)`

A change to any tuple member creates a new assessment revision or a formally owner-approved compatible revision mapping. No result is silently reused after component, topology, contract, environment, tool or policy drift.

## 3. Canonical ownership and non-duplication

| Concern | Canonical owner | CSEA role |
|---|---|---|
| Competence dossier, skill graph, applicability envelope, transfer readiness | AL-508 | Owns the composite competence evidence assessment and readiness report. |
| Capability composition awareness in self-model | AL-577.30 | Consumes CSEA evidence; no second capability registry. |
| Experience, candidate skills, controlled evaluation, retention and promotion | AL-588 | Supplies learning lineage and governed skill versions; retains promotion authority. |
| Formal cross-owner contract composition and guarantee derivation | AL-630 | Owns formal composition semantics and proof rules; CSEA references exact results. |
| Directional interface compatibility | AL-423 | Supplies exact producer/consumer compatibility findings. |
| Executive scheduling and resources | AL-570 | Supplies scheduling/resource constraints; CSEA does not schedule. |
| Authorization and action governance | AL-575/586 | Owns permission and execution decisions. |
| Recovery, compensation and reversibility | AL-641 | Owns recovery strategy and recovery evidence. |
| Cross-owner dependency impact | AL-600 | Owns impact closure and historical consistency. |
| Epistemic self-model | AL-435 | Receives versioned composite competence evidence. |

CSEA creates no second skill graph, prerequisite graph, contract registry, interface compatibility service, formal composition calculus, causal graph, execution trace, resource scheduler, permission ledger, skill memory, learning database, evaluator registry or autonomous agent.

## 4. Evidence model and composition contract

A component contract must be pinned to exact skill and evidence revisions and expose, where applicable:
- invocation trigger and task scope;
- typed inputs, outputs, units, coordinate frames and semantic identity;
- preconditions, postconditions, invariants and state effects;
- assumptions about environment, predecessor, timing, freshness and resources;
- guarantees about outputs, progress, failure, abstention and side effects;
- provenance, uncertainty, evidence polarity and evaluator independence;
- assistance/autonomy level, tool/model/runtime version and competence envelope;
- permission requirements, privacy, licensing, retention and human-review conditions;
- termination, retry, idempotency, interruption, recovery and safe-stop semantics.

For each directed handoff (S_i ightarrow S_j), the relevant producer guarantee must discharge the consumer assumption under exact scope and owner-approved composition rules. Informal resemblance or type equality is insufficient. If a contract language or sound composition rule is absent, the result is UNKNOWN rather than a guessed proof.

The composite contract must identify:
- entry assumptions and initial state;
- topology, ordering, branches, joins and permitted concurrency;
- handoff contracts and intermediate state invariants;
- aggregate resource/time/context envelope;
- complete side-effect and permission envelope;
- failure propagation, partial completion and safe-stop behavior;
- terminal guarantees and success criteria;
- all open proof obligations and excluded paths.

## 5. Twelve detailed procedures

### AL508.CSEA.01 — Pin the composite capability and intended use

**Purpose:** Pin the composite capability and intended use.

**Inputs:** AL-508 dossier, target task family, task contract, risk class, autonomy, context, exact skill versions and evaluation purpose.

**Operations:** Define the composite operation as an ordered or explicitly concurrent task family. Pin target outcome, success criteria, environment, toolchain, resources, human support, risk and reversibility. Resolve every referenced skill to immutable version; distinguish a candidate composition from an assessed capability. State exclusions and intended applicability envelope.

**Output:** Immutable composition scope and component-version manifest.

**Failure and recovery:** Missing target task, outcome, skill identity or environment yields SCOPE_UNRESOLVED; no capability claim may be assembled from mutable aliases.

**Verification obligation:** A reviewer can reconstruct exactly which skill versions are being composed, for what task and under which conditions.

### AL508.CSEA.02 — Normalize component skill contracts and competence evidence

**Purpose:** Normalize component skill contracts and competence evidence.

**Inputs:** AL-508 competence atoms, skill graph, prerequisites, performance envelopes and owner receipts; AL-588 candidate/approved skill versions.

**Operations:** For each component obtain trigger, input/output types, preconditions, postconditions, invariants, state effects, assumptions, guarantees, failure modes, resource envelope, permissions, support level, verification, stop conditions and limitations. Resolve exact evidence and applicability. Separate demonstrated capability from candidate, tool-assisted, human-supervised or unassessed capability. Preserve evidence dimensions; do not reduce to scalar mastery.

**Output:** Version-pinned component contract inventory and evidence sufficiency map.

**Failure and recovery:** Missing contract field or out-of-scope component remains UNKNOWN/INCOMPLETE; a skill name, document or positive task outcome is not a contract.

**Verification obligation:** Every component's assumptions, guarantees, limits and competence status are explicit and evidence-backed.

### AL508.CSEA.03 — Resolve composition topology, ordering and state transitions

**Purpose:** Resolve composition topology, ordering and state transitions.

**Inputs:** AL-508 skill graph and prerequisite closure; AL-577.30 capability composition; AL-630 formal contract composition; AL-570 executive-control boundaries.

**Operations:** Represent composition as a directed acyclic workflow, explicitly concurrent structure or bounded cyclic process with termination/progress conditions. Identify producers/consumers, sequencing constraints, branch guards, joins, shared state, repeated invocation and reset semantics. Distinguish prerequisite edges from data flow, control flow, causal dependency and co-occurrence. Detect cycles, unreachable steps, orphan outputs and implicit ordering.

**Output:** Typed composition topology and state-transition map.

**Failure and recovery:** Unknown order, unresolved cycle, missing reset/termination semantics or ambiguous branch condition blocks composition closure; do not invent an execution order.

**Verification obligation:** The composition is unambiguous and every transition is grounded in an explicit skill contract or declared assumption.

### AL508.CSEA.04 — Check assume-guarantee and interface compatibility at every handoff

**Purpose:** Check assume-guarantee and interface compatibility at every handoff.

**Inputs:** AL-630 contract composition; AL-423 directional interface compatibility; AL-120 typed constraints; AL-508 skill interfaces.

**Operations:** For each producer-consumer edge compare producer guarantees with consumer assumptions under exact direction, version and scope. Check types, units, coordinate frames, semantic identity, cardinality, nullability, freshness, temporal meaning, provenance, uncertainty, quality, authority, privacy and error states. Distinguish compatible, conditional, incompatible, unknown and not assessed. Reuse AL-630 formal composition rules where applicable; do not create a second contract algebra.

**Output:** Handoff compatibility matrix with exact owner findings and unresolved obligations.

**Failure and recovery:** No universal implication is assumed between differently formalized contracts. Missing semantics or proof rules yields UNKNOWN; conditional compatibility requires explicit discharge conditions.

**Verification obligation:** Every handoff has a justified guarantee-to-assumption relation or a blocking/conditional finding.

### AL508.CSEA.05 — Prove precondition, postcondition and invariant continuity

**Purpose:** Prove precondition, postcondition and invariant continuity.

**Inputs:** AL-508 skill contracts; AL-630 end-to-end guarantee derivation; AL-144 state/value dependencies; AL-442 formal inference.

**Operations:** Check initial assumptions at composition entry; every component postcondition establishes the next precondition; state invariants survive each transition; branch-specific guarantees cover all reachable paths; final postconditions entail composite success criteria. Track weakened guarantees, hidden assumptions, dropped fields, lossy conversions and proof obligations across joins.

**Output:** Path-sensitive precondition/postcondition and invariant continuity assessment.

**Failure and recovery:** A single unproven path, unhandled branch or weakened invariant yields PARTIAL/CONDITIONAL; local proofs cannot be composed without owner-defined sound rules.

**Verification obligation:** The end-to-end claim is derivable from exact component contracts and all intermediate obligations are discharged or explicitly open.

### AL508.CSEA.06 — Check resource, context and temporal compatibility

**Purpose:** Check resource, context and temporal compatibility.

**Inputs:** AL-508 performance envelopes; AL-570 resource/executive control; AL-636 temporal use boundary; AL-614/628 snapshot consistency; AL-600 cross-owner impact.

**Operations:** Compose peak and cumulative compute, memory, storage, latency, energy, context capacity, deadlines, freshness windows and retention requirements. Check output validity at consumption, snapshot coherence and whether resource contention changes assumptions or order. Distinguish additive demand from shared, concurrent and state-dependent bounds. Preserve units and uncertainty.

**Output:** Composite resource envelope, temporal compatibility and snapshot consistency assessment.

**Failure and recovery:** Unknown resource profile, stale intermediate output, incompatible snapshot or unbounded queue/cycle yields RESOURCE_OR_TEMPORAL_UNKNOWN; do not sum incompatible estimates as a guarantee.

**Verification obligation:** The composition fits declared resource/time bounds with explicit margins, or unmet constraints are reported.

### AL508.CSEA.07 — Check side effects, permissions and authority continuity

**Purpose:** Check side effects, permissions and authority continuity.

**Inputs:** AL-575 authorization; AL-586 action governance; AL-413 durable governance; AL-588 learning approval; AL-508 capability/readiness boundary.

**Operations:** Inventory each component's reads, writes, external effects, irreversible operations, data disclosures and required permissions. Verify permission scope covers the exact composite action and nested effects; capability is not authorization. Check least privilege, purpose limitation, licensing, privacy, retention, tenant and human approval. A downstream skill cannot inherit authority merely because an upstream skill was authorized.

**Output:** Composite effect/permission matrix and owner authorization obligations.

**Failure and recovery:** Any missing permission, undeclared side effect or authority discontinuity blocks execution readiness. This profile never grants permissions or authorizes a task.

**Verification obligation:** Every effect is declared, attributable to a component and covered by the appropriate owner decision.

### AL508.CSEA.08 — Analyze failure propagation, compensation and safe stopping

**Purpose:** Analyze failure propagation, compensation and safe stopping.

**Inputs:** AL-641 recovery/reversibility; AL-587 error monitoring; AL-443 diagnosis/revision; AL-508 negative competence evidence; AL-586 safe execution.

**Operations:** For each component and handoff identify error states, timeouts, partial outputs, retries, duplicate invocation, compensation, rollback, idempotency, interruption and safe-stop behavior. Trace whether downstream steps amplify or conceal upstream defects. Determine whether partial completion leaves inconsistent state or irreversible effects. Compose recovery obligations without assuming local compensation restores global state.

**Output:** Composition failure-propagation graph and safe-stop/recovery obligation matrix.

**Failure and recovery:** Unspecified failure path, non-idempotent retry, unbounded compensation or irreversible side effect without owner policy yields BLOCKED; no recovery is executed.

**Verification obligation:** Every known failure mode has a bounded detection, containment, escalation and owner-governed recovery path.

### AL508.CSEA.09 — Assess concurrency, interference and shared-resource interactions

**Purpose:** Assess concurrency, interference and shared-resource interactions.

**Inputs:** AL-129 branch isolation/merge; AL-614 snapshot consistency; AL-630 contract composition; AL-632 cognitive identity/continuity; AL-570 executive control.

**Operations:** Identify concurrent skills, shared mutable resources, read/write sets, ordering constraints, race windows, duplicate work, lock/lease assumptions, stale reads and nondeterministic joins. Determine whether component contracts remain valid under actual interleavings. Check that parallel results preserve one shared cognitive identity and do not create competing knowledge authorities.

**Output:** Concurrency and interference assessment with admissible interleaving bounds.

**Failure and recovery:** No concurrency proof/model means sequential-only or UNKNOWN; parallel execution is not assumed safe from individual skill correctness.

**Verification obligation:** All admitted interleavings preserve required invariants, or concurrency is explicitly prohibited.

### AL508.CSEA.10 — Evaluate composition-specific behavior and emergent failure modes

**Purpose:** Evaluate composition-specific behavior and emergent failure modes.

**Inputs:** AL-588 controlled learning evaluation; AL-508 multidimensional competence evidence; AL-587 independent monitoring; AL-626 verifier independence; AL-144 causal episode evidence.

**Operations:** Define composite-level tasks exercising handoffs, long-range dependencies, error propagation, context shifts, resource contention, branch combinations, delayed feedback and adversarial inputs. Compare against pinned baseline and matched component-level controls. Measure end-to-end correctness, completeness, robustness, explanation fidelity, independent execution, verification, retention, transfer, safe abstention, recovery and resource cost separately. Component tests cannot substitute for composite tests.

**Output:** Composite evaluation design and end-to-end evidence dossier.

**Failure and recovery:** No execution means NOT_RUN. One successful trajectory, self-evaluation or component-level test cannot establish composite competence.

**Verification obligation:** Evaluation directly exercises the composite task and exposes failures not observable in isolated component tests.

### AL508.CSEA.11 — Test boundary generalization, retention and regression of components

**Purpose:** Test boundary generalization, retention and regression of components.

**Inputs:** AL-508 transfer protocol; AL-588 retention/interference; AL-577 capability composition; AL-435 epistemic state.

**Operations:** Probe variations in input distributions, task order, context, tool versions, missing/late data, language/modality and environment. Re-test each component's original competence and prior composite versions after proposed changes. Distinguish near/far/analogical/cross-tool/cross-domain transfer. Track delayed retention and negative transfer without widening applicability beyond target evidence.

**Output:** Composite transfer matrix, regression report and bounded applicability envelope.

**Failure and recovery:** Unseen target domain, inadequate sample or untested component replacement remains UNASSESSED/TRANSFER_HYPOTHESIS; no extrapolation.

**Verification obligation:** Accepted envelope includes only conditions supported by direct composite evidence and preserved component baselines.

### AL508.CSEA.12 — Assemble governed composite-skill evidence and lifecycle handoff

**Purpose:** Assemble governed composite-skill evidence and lifecycle handoff.

**Inputs:** AL-508 canonical competence dossier/readiness; AL-588 learning proposal and governed promotion; AL-577 self-model; AL-435 epistemic self-model; AL-600 dependency impact; AL-575/586 authority.

**Operations:** Package exact component versions, topology, interface proofs, path obligations, resource/temporal limits, effect/permission matrix, failure analysis, concurrency model, composite and component evaluation, transfer/regression, unresolved assumptions, reviewer independence and owner receipts. Route each state change to its canonical owner. Preserve candidate, partial, conditional, demonstrated-scoped, conflicted, suspended and rejected outcomes. No profile-level promotion or deployment.

**Output:** Compositional Skill Evidence Dossier (CSED) and canonical owner handoff receipts.

**Failure and recovery:** Dossier assembly cannot alter skill versions, competence state, self-model, memory, permissions or execution. Missing owner receipt keeps transition pending.

**Verification obligation:** A reviewer can distinguish proposed, structurally compatible, formally justified, empirically demonstrated and authorized compositions.

## 6. Normative invariants

This profile defines **108 normative invariants across nine groups**.

- **CSEA-INV-001 (identity-and-scope):** Every composition assessment pins immutable component skill versions and one exact composite task contract.
- **CSEA-INV-002 (identity-and-scope):** A component skill name or mutable alias cannot identify a competence version.
- **CSEA-INV-003 (identity-and-scope):** Composite success criteria are declared before evaluation and are not rewritten after observing outcomes.
- **CSEA-INV-004 (identity-and-scope):** Source and target task families remain separately identified.
- **CSEA-INV-005 (identity-and-scope):** Component support level and human/tool assistance are preserved.
- **CSEA-INV-006 (identity-and-scope):** Candidate, approved, suspended and retired skill versions are distinct.
- **CSEA-INV-007 (identity-and-scope):** Out-of-scope components remain explicit and block unsupported composite claims.
- **CSEA-INV-008 (identity-and-scope):** Composition scope includes environment, tools, runtime, language, modality and resources.
- **CSEA-INV-009 (identity-and-scope):** Branch-local or tenant-local competence evidence cannot silently cross scope.
- **CSEA-INV-010 (identity-and-scope):** Missing component identity yields SCOPE_UNRESOLVED.
- **CSEA-INV-011 (identity-and-scope):** Composition evidence preserves event time, assessment time and ingestion time.
- **CSEA-INV-012 (identity-and-scope):** An individual success does not establish a stable composite capability.
- **CSEA-INV-013 (component-contract-integrity):** Each component contract has explicit triggers, inputs, outputs, preconditions and postconditions.
- **CSEA-INV-014 (component-contract-integrity):** Component assumptions and guarantees are separately represented.
- **CSEA-INV-015 (component-contract-integrity):** Component invariants and state effects are version-pinned.
- **CSEA-INV-016 (component-contract-integrity):** Failure modes, stop conditions and exception semantics are explicit or UNKNOWN.
- **CSEA-INV-017 (component-contract-integrity):** Tool, model, evaluator and runtime versions are recorded.
- **CSEA-INV-018 (component-contract-integrity):** Evidence provenance and evaluator independence are retained per component.
- **CSEA-INV-019 (component-contract-integrity):** Performance envelopes are not widened by a composite-level aggregate.
- **CSEA-INV-020 (component-contract-integrity):** Human supervision and delegated execution are not represented as independent skill.
- **CSEA-INV-021 (component-contract-integrity):** Knowledge availability is not equated with demonstrated execution competence.
- **CSEA-INV-022 (component-contract-integrity):** Missing contract fields remain missing and are not inferred from examples.
- **CSEA-INV-023 (component-contract-integrity):** Source skill competence is evaluated within its declared applicability envelope.
- **CSEA-INV-024 (component-contract-integrity):** Component contracts remain immutable within a composition assessment.
- **CSEA-INV-025 (topology-and-order):** Every composition edge is typed as prerequisite, data flow, control flow, state dependency or other declared relation.
- **CSEA-INV-026 (topology-and-order):** Prerequisite edges are not automatically treated as execution order.
- **CSEA-INV-027 (topology-and-order):** Every execution order is explicit or declared nondeterministic.
- **CSEA-INV-028 (topology-and-order):** Every branch guard and join condition is version-pinned.
- **CSEA-INV-029 (topology-and-order):** Cycles require explicit boundedness, progress and termination semantics.
- **CSEA-INV-030 (topology-and-order):** Unreachable components and orphan outputs are reported.
- **CSEA-INV-031 (topology-and-order):** Repeated invocation and reset semantics are explicit.
- **CSEA-INV-032 (topology-and-order):** Shared state ownership and mutation boundaries are declared.
- **CSEA-INV-033 (topology-and-order):** Concurrent and sequential compositions are not conflated.
- **CSEA-INV-034 (topology-and-order):** Topology snapshots are immutable for each assessment.
- **CSEA-INV-035 (topology-and-order):** Unresolved ordering blocks end-to-end closure.
- **CSEA-INV-036 (topology-and-order):** All paths to claimed terminal state are accounted for or marked unexamined.
- **CSEA-INV-037 (handoff-and-contract-compatibility):** Every producer-consumer handoff has exact directional identity and revisions.
- **CSEA-INV-038 (handoff-and-contract-compatibility):** Producer guarantees must entail consumer assumptions under an owner-defined rule.
- **CSEA-INV-039 (handoff-and-contract-compatibility):** Type, unit, coordinate frame, cardinality and nullability are checked.
- **CSEA-INV-040 (handoff-and-contract-compatibility):** Semantic identity, scope, polarity and temporal meaning are checked.
- **CSEA-INV-041 (handoff-and-contract-compatibility):** Freshness, provenance, uncertainty and quality requirements are checked.
- **CSEA-INV-042 (handoff-and-contract-compatibility):** Errors, partial outputs and abstention states are part of interface compatibility.
- **CSEA-INV-043 (handoff-and-contract-compatibility):** Permission and privacy constraints are not inferred from data-type compatibility.
- **CSEA-INV-044 (handoff-and-contract-compatibility):** Conditional compatibility lists explicit discharge obligations.
- **CSEA-INV-045 (handoff-and-contract-compatibility):** Unknown interface semantics never yield unconditional compatibility.
- **CSEA-INV-046 (handoff-and-contract-compatibility):** AL-630 remains the canonical owner for formal contract composition semantics.
- **CSEA-INV-047 (handoff-and-contract-compatibility):** AL-423 directional interface compatibility is reused where applicable.
- **CSEA-INV-048 (handoff-and-contract-compatibility):** String or schema similarity alone does not establish semantic compatibility.
- **CSEA-INV-049 (end-to-end-proof-and-invariants):** Initial assumptions are established at composition entry.
- **CSEA-INV-050 (end-to-end-proof-and-invariants):** Each component postcondition establishes the next component precondition on every admitted path.
- **CSEA-INV-051 (end-to-end-proof-and-invariants):** Required invariants are preserved across all component transitions.
- **CSEA-INV-052 (end-to-end-proof-and-invariants):** Branch-specific guarantees cover all reachable branches.
- **CSEA-INV-053 (end-to-end-proof-and-invariants):** Join conditions account for missing, delayed, duplicate and conflicting outputs.
- **CSEA-INV-054 (end-to-end-proof-and-invariants):** Final composite guarantees entail the exact task success criteria.
- **CSEA-INV-055 (end-to-end-proof-and-invariants):** Proof obligations are version-bound to component contracts and composition topology.
- **CSEA-INV-056 (end-to-end-proof-and-invariants):** Local proof success is not global proof without sound composition rules.
- **CSEA-INV-057 (end-to-end-proof-and-invariants):** Lossy transformations and weakened guarantees remain explicit.
- **CSEA-INV-058 (end-to-end-proof-and-invariants):** Unproved paths are not treated as verified by neighboring paths.
- **CSEA-INV-059 (end-to-end-proof-and-invariants):** Resource and temporal assumptions are included in end-to-end proof scope.
- **CSEA-INV-060 (end-to-end-proof-and-invariants):** Formal, empirical and documentary evidence remain distinct.
- **CSEA-INV-061 (resources-time-and-context):** Resource requirements preserve units, confidence bounds and peak/cumulative distinction.
- **CSEA-INV-062 (resources-time-and-context):** Concurrent resource demand is not assumed additive without an allocation model.
- **CSEA-INV-063 (resources-time-and-context):** Latency and deadline obligations include handoff and queueing costs.
- **CSEA-INV-064 (resources-time-and-context):** Context capacity and context-loss risk are included when relevant.
- **CSEA-INV-065 (resources-time-and-context):** Intermediate data freshness is checked at its consumption point.
- **CSEA-INV-066 (resources-time-and-context):** Snapshot consistency across components is explicitly assessed.
- **CSEA-INV-067 (resources-time-and-context):** Event time and processing time remain distinct.
- **CSEA-INV-068 (resources-time-and-context):** Stale outputs cannot satisfy current preconditions without explicit policy.
- **CSEA-INV-069 (resources-time-and-context):** Resource exhaustion cannot silently skip a mandatory verification step.
- **CSEA-INV-070 (resources-time-and-context):** Unknown resource bounds remain UNKNOWN.
- **CSEA-INV-071 (resources-time-and-context):** Cycles and queues require bounded progress or explicit unbounded status.
- **CSEA-INV-072 (resources-time-and-context):** Composition envelope is no broader than the intersection of supported component envelopes and validated interaction conditions.
- **CSEA-INV-073 (effects-and-failure-containment):** Every component side effect is declared and attributable.
- **CSEA-INV-074 (effects-and-failure-containment):** Capability evidence does not grant authorization.
- **CSEA-INV-075 (effects-and-failure-containment):** Nested effects require their own owner-native permissions.
- **CSEA-INV-076 (effects-and-failure-containment):** Privacy, licensing, purpose and retention apply across the complete composition.
- **CSEA-INV-077 (effects-and-failure-containment):** Irreversible effects are identified before readiness assessment.
- **CSEA-INV-078 (effects-and-failure-containment):** Retries require idempotency or explicit duplicate-effect handling.
- **CSEA-INV-079 (effects-and-failure-containment):** Partial completion and interruption states are represented.
- **CSEA-INV-080 (effects-and-failure-containment):** Failure propagation across handoffs is traced.
- **CSEA-INV-081 (effects-and-failure-containment):** Local compensation is not assumed to restore global state.
- **CSEA-INV-082 (effects-and-failure-containment):** Safe-stop and escalation obligations are explicit.
- **CSEA-INV-083 (effects-and-failure-containment):** Unspecified failure semantics block execution readiness.
- **CSEA-INV-084 (effects-and-failure-containment):** AL-641 owns recovery strategy and AL-586 owns action execution governance.
- **CSEA-INV-085 (concurrency-and-composite-evaluation):** Parallel execution requires an explicit interleaving/concurrency model.
- **CSEA-INV-086 (concurrency-and-composite-evaluation):** Read/write conflicts and shared mutable state are identified.
- **CSEA-INV-087 (concurrency-and-composite-evaluation):** Race conditions and stale-read hazards are assessed.
- **CSEA-INV-088 (concurrency-and-composite-evaluation):** Individual component success does not imply composition success.
- **CSEA-INV-089 (concurrency-and-composite-evaluation):** Composite evaluation exercises actual handoffs and joins.
- **CSEA-INV-090 (concurrency-and-composite-evaluation):** Baseline and evaluation fixtures are pinned before execution.
- **CSEA-INV-091 (concurrency-and-composite-evaluation):** Evaluator independence and shared dependencies are disclosed.
- **CSEA-INV-092 (concurrency-and-composite-evaluation):** One successful trajectory cannot establish robustness.
- **CSEA-INV-093 (concurrency-and-composite-evaluation):** End-to-end correctness, completeness, robustness and resource use remain separate dimensions.
- **CSEA-INV-094 (concurrency-and-composite-evaluation):** Composite-specific emergent failure modes are retained.
- **CSEA-INV-095 (concurrency-and-composite-evaluation):** NOT_RUN is never represented as PASS.
- **CSEA-INV-096 (concurrency-and-composite-evaluation):** Sequential-only constraints remain explicit when concurrency is unverified.
- **CSEA-INV-097 (transfer-retention-and-governance):** Composite transfer requires target-domain evidence.
- **CSEA-INV-098 (transfer-retention-and-governance):** Component transfer evidence does not substitute for composite transfer evidence.
- **CSEA-INV-099 (transfer-retention-and-governance):** Source component baselines are preserved after adaptation.
- **CSEA-INV-100 (transfer-retention-and-governance):** Delayed retention is measured where durable competence is claimed.
- **CSEA-INV-101 (transfer-retention-and-governance):** Regression includes both component and composite capabilities.
- **CSEA-INV-102 (transfer-retention-and-governance):** Skill substitution creates a new composition revision and impact assessment.
- **CSEA-INV-103 (transfer-retention-and-governance):** Composite competence is a candidate until AL-508 owner evidence rules accept it.
- **CSEA-INV-104 (transfer-retention-and-governance):** Learning promotion remains under AL-588 and canonical governance.
- **CSEA-INV-105 (transfer-retention-and-governance):** Self-model updates remain under AL-577/AL-435 owner contracts.
- **CSEA-INV-106 (transfer-retention-and-governance):** Readiness is not authorization to execute.
- **CSEA-INV-107 (transfer-retention-and-governance):** Every promoted composite skill has exact version lineage and rollback/supersession references.
- **CSEA-INV-108 (transfer-retention-and-governance):** Unresolved assumptions, transfer gaps and reviewer dissent remain visible.
- **CSEA-INV-109 (audit-and-nonduplication):** CSED is an assessment dossier, not a second skill registry or canonical competence store.
- **CSEA-INV-110 (audit-and-nonduplication):** AL-508 remains the canonical owner of competence envelopes and transfer readiness.
- **CSEA-INV-111 (audit-and-nonduplication):** AL-577 remains the canonical owner of self-model capability composition awareness.
- **CSEA-INV-112 (audit-and-nonduplication):** AL-588 remains the canonical owner of learning lifecycle and governed skill promotion.
- **CSEA-INV-113 (audit-and-nonduplication):** AL-630 remains the canonical owner of formal cross-owner contract composition.
- **CSEA-INV-114 (audit-and-nonduplication):** AL-570 remains the canonical owner of executive control and resource scheduling.
- **CSEA-INV-115 (audit-and-nonduplication):** AL-575/586 retain permission and action governance.
- **CSEA-INV-116 (audit-and-nonduplication):** AL-641 retains recovery strategy and reversibility assurance.
- **CSEA-INV-117 (audit-and-nonduplication):** AL-600 retains cross-owner dependency impact and historical consistency.
- **CSEA-INV-118 (audit-and-nonduplication):** Owner disagreement remains CONFLICTED until canonical adjudication.
- **CSEA-INV-119 (audit-and-nonduplication):** All read-only projections preserve access, privacy, licensing and retention constraints.
- **CSEA-INV-120 (audit-and-nonduplication):** L1 documentation does not imply a runtime composition checker or demonstrated competence.

## 7. Read-only projections

1. **CompositionAssessmentScope.**
2. **PinnedComponentSkillContractInventory.**
3. **ComponentCompetenceEvidenceMap.**
4. **TypedSkillCompositionTopology.**
5. **PreconditionPostconditionContinuity.**
6. **DirectionalHandoffCompatibilityMatrix.**
7. **InvariantAndGuaranteeCoverage.**
8. **CompositeResourceAndTemporalEnvelope.**
9. **CompositeEffectsAndPermissionMatrix.**
10. **FailurePropagationAndSafeStopMap.**
11. **ConcurrencyAndInterferenceAssessment.**
12. **CompositeEvaluationDesignAndResults.**
13. **ComponentAndCompositeRegressionMatrix.**
14. **TransferAndApplicabilityEnvelope.**
15. **CompositeCompetenceReadinessAssessment.**
16. **UnresolvedAssumptionsAndProofObligations.**
17. **OwnerHandoffAndGovernanceReceipts.**
18. **CompositionalSkillEvidenceDossier.**

Each projection is derived from owner-native records, pinned to exact revisions, filtered by access policy and read-only. These names do not establish new canonical tables or registries.

## 8. Composition verdicts and conclusion ceiling

Assessment outcomes:
- `SCOPE_UNRESOLVED`
- `COMPONENT_EVIDENCE_INCOMPLETE`
- `TOPOLOGY_UNRESOLVED`
- `HANDOFF_INCOMPATIBLE`
- `CONDITIONALLY_COMPATIBLE`
- `STRUCTURALLY_COMPOSABLE`
- `FORMALLY_JUSTIFIED_WITHIN_SCOPE`
- `EMPIRICALLY_DEMONSTRATED_WITHIN_SCOPE`
- `REGRESSION_WATCH`
- `CONFLICTED`
- `UNKNOWN`
- `NOT_RUN`

These outcomes are not a single linear maturity score. Structural composability, formal contract derivation, empirical performance, retention, transfer, readiness and authorization are separate dimensions. A composition may be formally justified but not empirically demonstrated; empirically successful on one path but structurally incomplete; demonstrated but degraded after a component update; or competent but unauthorized for the requested action.

A composite competence claim is bounded by the intersection of component applicability envelopes and the actually validated interaction conditions. Any broader target scope is a transfer hypothesis requiring AL-508 target-domain evidence. The claim preserves exact versions, evaluation horizon, support level, uncertainty, negative cases and unresolved proof obligations.

## 9. Failure semantics

Missing component contracts, unknown topology, unproved handoffs, unresolved assumptions, missing paths, incomplete resource models, stale snapshots, undeclared side effects, unapproved permissions, unbounded cycles, unsafe concurrency, inadequate sample size or non-independent verification prevent the corresponding stronger verdict.

Resource-bounded analysis reports exact unprocessed edges, paths and obligations. It cannot convert partial graph traversal into complete composition assurance. A missing component is not an identity component; an unknown handoff is not a no-op; an absent failure record is not proof that failure cannot occur.

## 10. Governance and prohibited transitions

This profile is read-only. It cannot:
- create or edit a canonical skill, skill graph or competence dossier;
- promote a candidate skill, update AL-577/AL-435 self-model or alter AL-588 learning state;
- grant permissions, authorize execution or dispatch actions;
- schedule, execute, simulate, replay, experiment or deploy a composite task;
- mutate memory, World Model, knowledge, model weights, policies or owner contracts;
- infer safety or correctness from component competence alone;
- treat AL-630 proof semantics as available if the exact owner contract/rule revision is missing;
- infer resource feasibility from averages when peak/concurrent demand is unbounded;
- suppress dissent, unknowns, counterexamples or partial completion.

Every state-changing transition remains with its canonical owner and requires exact-version evidence, authorization and audit receipts. A CSEA dossier can be complete while a skill remains a candidate, a composition remains unauthorized or execution remains NOT_RUN.

## 11. Integration with AL-508, AL-577, AL-588 and AL-630

- **AL-508:** consumes CSEA as a supplementary assessment of composite competence and applicability; AL-508 alone owns the competence dossier and readiness statement.
- **AL-577.30:** receives component and composite capability evidence to update the unified self-model through its owner-governed process; CSEA cannot write the self-model.
- **AL-588:** receives candidate evaluation, composite-specific failure/retention/transfer evidence and a learning proposal; only AL-588 governance can promote a learned skill.
- **AL-630:** receives exact formal contract composition obligations and returns owner-native proof/compatibility evidence; CSEA does not define or duplicate the formal algebra.
- **AL-570/575/586/641/600:** retain executive resource, permission, action, recovery and cross-owner impact responsibilities.

The evidence chain is:

`ComponentSkillVersion + CompetenceEvidence → PinnedTopology → DirectionalHandoffContracts → Path/Invariant/Resource/AuthorityClosure → CompositeEvaluation → Retention/Transfer/Regression → AL-508 CompetenceDossier → AL-577/AL-435 SelfModelHandoff + AL-588 GovernedLearningProposal`

No arrow means an automatic state mutation.

## 12. Maturity and explicit non-claims

L1 documentary assurance only. No skill composition engine, contract solver, theorem prover, workflow scheduler, resource estimator, concurrency checker, test runner, permission service, SQL schema, runtime API or deployed composite skill is implemented by this profile. No actual composite competence or AGI capability is claimed.

The companion validation plan defines 81 prospective scenarios CSEA-001…CSEA-081, all NOT_STARTED. It supplements the existing AL-508 T422-001…096 plan and does not replace AL-577, AL-588 or AL-630 validation.

## 13. Research basis and limitations

- Assume-guarantee reasoning requires explicit assumptions and guarantees for component/environment behavior; sound composition rules are specific to the contract and component semantics. https://www.sciencedirect.com/science/article/pii/S0167642314000057
- Contract refinement work reduces system-level correctness to proof obligations about assumptions, guarantees and decomposition, but only within the declared formal framework. https://www.sciencedirect.com/science/article/pii/S0167642314002901
- Continuous-time composition illustrates that different interconnection structures may require different satisfaction conditions; acyclic and cyclic compositions cannot be treated identically. https://www.sciencedirect.com/science/article/pii/S0005109821004337
- Continual-learning evaluation must consider retention, forward/backward transfer and negative transfer; no single method guarantees the full stability/plasticity balance. https://www.nature.com/articles/s42256-022-00568-3

These sources motivate explicit contracts, path obligations and separate evaluation of acquisition, retention and transfer. They do not prove that IThink has an implemented composition checker or demonstrated composite competence.
