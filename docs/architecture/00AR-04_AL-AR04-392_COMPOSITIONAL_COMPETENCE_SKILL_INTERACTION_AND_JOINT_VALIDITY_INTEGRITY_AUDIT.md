# AL-AR04-392 — Compositional Competence, Skill Interaction & Joint Validity Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-391 · **Type:** read-only cross-owner audit of claims about a composed competence  
**Research dossier:** 91 · **Validation plan:** EXP-305 (84 scenarios)  
**Maturity:** L1 specification. No composition builder, contract verifier, model checker, execution engine, interaction estimator, causal attribution engine, learning or capability update is implemented or claimed.

## 1. Purpose

AL-392 audits whether a claim about a *composed competence* is warranted by evidence for the exact composition, not merely by evidence that its components work separately.

The central question:

**When several individually documented skills, algorithms, models, policies or procedures are connected into a larger capability, can IThink establish that the exact assembled system has been evaluated as a whole; preserve interface and dependency semantics; expose interactions, order effects, shared resources, feedback and higher-order conflicts; detect failures that exist only in composition; and limit the competence claim to the exact joint configuration and evidence?**

A composition can fail although every member passes in isolation. Interactions can also improve performance, create redundancy or compensation, or generate behavior not predictable from component scores alone. Neither failure nor synergy may be inferred merely from aggregate metrics or narrative descriptions.

AL-392 audits cross-owner evidence and claim continuity. It does not construct or verify the composition, run components, calculate interaction effects, attribute emergent mechanisms, perform experiments or grant the composite a capability status.

## 2. Canonical owners and non-duplication

| Owner | Canonical responsibility | AL-392 boundary |
|---|---|---|
| AL-019 / AL-073 | Skill identity, skill registry and runtime skill contracts | Consumes exact skill identities/contracts/evidence |
| AL-121 | Skill composition, typed graph, assume-guarantee contracts, formal verification and scoped execution governance | Consumes composition manifest, contract and proof receipts; does not build/check graph |
| AL-125 | Synthesis of new algorithms from verified operations and compositional generalization | Consumes synthesis lineage; does not synthesize algorithms |
| AL-272-33 | Generalized algorithm schemas and compositional synthesis | Consumes schema/synthesis receipts |
| AL-272-47 | Multiscale/coupled scientific models, coupling, numerical behavior and composite-model validation | Consumes composite model/coupling and validation receipts |
| AL-211 | Discovery and estimation of interaction structures, additivity, synergy and higher-order reducibility | Consumes interaction analysis and model comparison receipts; does not estimate effects |
| AL-135 / AL-212 | Causal mechanism interaction, feedback and multilevel dynamics | Consumes mechanism/feedback analysis receipts |
| AL-381 | Emergent-property attribution and cross-owner evidence integrity | Consumes emergence attribution receipts; does not reattribute emergence |
| AL-358 | Joint goal/plan portfolio coherence, resource and temporal interaction | Consumes goal/plan interaction verdicts; does not audit goal portfolio |
| AL-249 / AL-250 / AL-391 | Causal transfer, transfer estimator evaluation, and cross-domain transfer warrants | Consume only relevant scoped receipts; no transferability scoring |
| AL-330 | Governed model/knowledge revision and change impact | Owns any proposed change after audit |
| AL-143 / AL-221 | Canonical capability registry and competence envelope | Own capability-state and competence claims |
| AL-130 / AL-182 / AL-050 / AL-053 / AL-054 / AL-074 | Immutable provenance, trace, evidence lifecycle and event persistence | Own evidence/provenance stores |

**AL-392 owns only:** read-only assurance that the evidence and claims about one exact composite competence preserve component identity, joint configuration, interaction scope, composition-level validation, failure coverage, uncertainty, limitations and downstream claim strength.

**Explicitly out of scope:**
- creating, searching, selecting, arranging or optimizing skill compositions;
- deriving or model-checking assume-guarantee contracts;
- constructing composite system, task, causal, multiscale or simulation models;
- discovering/estimating pairwise or higher-order interaction effects;
- estimating synergy, redundancy, antagonism, additivity or causal attribution;
- designing or running ablations, permutations, interventions, benchmarks or experiments;
- simulating, executing, authorizing or deploying the composite;
- attributing emergent properties (AL-381);
- goal/plan portfolio coherence (AL-358);
- synthesizing algorithms or learning new skills (AL-125 / AL-272-33);
- updating knowledge, memory, World Model, capability registry, policy or permissions.

## 3. Core distinctions

1. **Component validity vs joint validity:** every component may be individually valid while the composition is invalid.
2. **Interface validity vs semantic compatibility:** matching types and schemas do not prove compatible meaning.
3. **Contract proof vs empirical joint evidence:** a formal proof is only as strong as its model, assumptions and abstraction; empirical success does not replace formal obligations.
4. **Composition manifest vs runtime realization:** a planned graph is not proof that the same graph ran.
5. **Pairwise compatibility vs higher-order compatibility:** all pairs can pass while a three-way or larger interaction fails.
6. **Static composition vs dynamic composition:** runtime ordering, concurrency, retries and state changes can alter behavior.
7. **Additivity vs interaction:** aggregate result need not equal a sum of isolated component effects.
8. **Synergy vs mere aggregate gain:** synergy requires an explicit baseline/estimand and interaction evidence from canonical owners.
9. **Redundancy vs independence:** duplicated functions may share hidden dependencies or common failure modes.
10. **Compensation vs robustness:** one component masking another's defect does not prove the defect is resolved.
11. **Order invariance vs order sensitivity:** operation sequences cannot be permuted without evidence.
12. **Resource compatibility vs local feasibility:** components individually fitting resource budgets does not prove joint scheduling feasibility.
13. **Temporal compatibility vs simultaneous availability:** local timing contracts can conflict when composed.
14. **State ownership vs shared mutable state:** multiple components may unintentionally mutate or interpret the same state.
15. **Failure containment vs failure propagation:** a local fault may cross interface, memory, control or authority boundaries.
16. **Graceful degradation vs silent partial success:** degraded output must not be reported as complete success.
17. **Observability vs correctness:** a visible trace does not itself prove a correct state transition.
18. **Component test coverage vs composition coverage:** member tests do not cover the joint state space.
19. **Seen composition vs compositional generalization:** success on one fixed graph does not validate unseen combinations or arbitrary recombinations.
20. **Composite skill vs emergent property:** a composite competence claim is not automatically an emergence claim.
21. **Composition-level success vs transfer:** successful composition in one domain does not validate transfer to another domain.
22. **Evidence completeness vs evidence independence:** many correlated reports do not constitute independent support.
23. **Joint capability vs authority:** a composite skill inherits no additional permissions merely by combining components.
24. **Local proof vs operational approval:** neither proof nor evaluation independently authorizes execution.
25. **Audit verdict vs canonical capability status:** AL-392 reports evidence integrity, not a new registry state.

## 4. Formal case model

A composition audit case:

`C = (case_id, composition_id, composition_version, intended_competence, task, domain, environment, evidence_cutoff, owner_receipts)`

A composition snapshot:

`G = (V, E, order, concurrency, state_ownership, shared_resources, interfaces, feedback, authority_boundaries, version_set)`

Each component node:

`v_i = (component_id, version, owner, contract_ref, evidence_ref, applicability_scope, dependencies, state_effects, resource_profile, permissions)`

Each composition edge:

`e_{ij} = (source, target, port_mapping, semantic_mapping, data_flow, control_flow, temporal_relation, error_propagation, provenance)`

An evidence item is pinned to:
- component and version;
- composition version and edge/configuration where relevant;
- task/domain/environment;
- test or proof model and assumptions;
- dataset/evaluation set and baseline;
- observation window;
- result, uncertainty and limitations;
- provenance and independence relation.

AL-392 consumes the above records and checks cross-record consistency. It does not create canonical manifests, graphs, evidence stores or estimates.

## 5. Composition evidence classes

Every claim must identify its evidence class; classes are not interchangeable:

- **COMPONENT_LOCAL:** one component tested in isolation.
- **INTERFACE_CONTRACT:** typed/semantic interface and assume-guarantee obligations.
- **FORMAL_COMPOSITION_PROOF:** model-checked or otherwise formally proved properties, bounded by assumptions and abstraction.
- **STATIC_COMPOSITION_ANALYSIS:** graph, dependency, cycle, resource or state analysis.
- **JOINT_SIMULATION:** simulated joint configuration and model fidelity limits.
- **JOINT_TEST:** actual composition test under pinned setup.
- **INTEGRATION_TEST:** interaction among connected components and external interfaces.
- **SYSTEM_VALIDATION:** end-to-end task/environment validation.
- **FIELD_OR_OPERATIONAL:** observed operation under exact declared deployment conditions.
- **INDEPENDENT_REPLICATION:** independent reproduction of exact claim scope.
- **ADVERSE_OR_FAILURE:** counterexample, incident, failed run, degraded behavior or near miss.
- **GENERALIZATION_HOLDOUT:** evidence for a held-out composition, order, environment or component combination.

A dossier must not promote COMPONENT_LOCAL evidence to JOINT_TEST or SYSTEM_VALIDATION. Formal proof, simulation, bench test, field evidence and independent replication must remain distinct.

## 6. Composition dimensions requiring joint evidence

### 6.1 Structural and interface dimensions
- exact member identities, versions and owner;
- port schemas, types, units, coordinate frames and semantic meaning;
- directionality, cardinality, optionality and null/unknown semantics;
- ordering, branching, loops, concurrency and synchronization;
- state ownership, mutation rights, shared memory and transactional boundaries;
- feedback, event routing, retries, timeouts, cancellation and recovery;
- dependencies, common libraries, services and single points of failure.

### 6.2 Behavioral and control dimensions
- preconditions, hold conditions, postconditions and termination;
- state-transition compatibility and reachable-state assumptions;
- command/observation timing and stale data;
- feedback loops, delay, oscillation, deadlock and livelock;
- error propagation, compensation and rollback;
- partial completion, interruption and recovery semantics;
- safe terminal states and forbidden transitions.

### 6.3 Resource and physical dimensions
- CPU/GPU/memory/storage/network budgets;
- energy, thermal, bandwidth and latency;
- material, force, torque, workspace, collision and actuator limits;
- scheduling, contention, priority inversion and resource starvation;
- coupled numerical stability, stiffness, solver tolerance and conservation where applicable;
- shared dependencies and common-cause resource failures.

### 6.4 Evidence and epistemic dimensions
- component-level vs joint-level evidence;
- model assumptions, abstraction and omitted interactions;
- benchmark representativeness and baseline comparability;
- evidence independence and shared data;
- uncertainty propagation and unobserved states;
- failure coverage, counterexamples and test-selection bias;
- version drift and temporal validity.

## 7. Interaction and non-additivity audit

AL-392 does not estimate interactions. It checks that interaction claims are tied to the correct owner-issued analyses and evidence.

Interaction classes:
- **INDEPENDENT_OR_NO_DETECTED_INTERACTION**
- **POSITIVE_SYNERGY_CLAIM**
- **NEGATIVE_INTERFERENCE**
- **ANTAGONISTIC_INTERACTION**
- **REDUNDANT_FUNCTION**
- **COMPENSATORY_INTERACTION**
- **SHARED_FAILURE_MODE**
- **RESOURCE_CONTENTION**
- **TEMPORAL_OR_ORDER_INTERACTION**
- **STATE_OR_MEMORY_INTERACTION**
- **FEEDBACK_INTERACTION**
- **HIGHER_ORDER_INTERACTION**
- **UNKNOWN_OR_UNMEASURED**

Rules:
1. "No interaction detected" is scoped to the analysis design, components, order, environment and evidence coverage; it is not proof of universal independence.
2. Synergy requires an explicit estimand/baseline and owner-issued evidence; aggregate improvement alone is insufficient.
3. Negative interaction cannot be hidden by averaging across tasks or operating regimes.
4. Pairwise analyses cannot rule out higher-order interaction.
5. Compensation must preserve the underlying component defect and dependency.
6. A shared failure mode must not be counted as independent redundancy.
7. Interaction estimates, uncertainty and causal attribution remain with AL-211/135/212/381.

## 8. Composition-specific failure taxonomy

- **CONTRACT_COMPOSITION_FAILURE:** individually valid contracts cannot jointly be satisfied.
- **SEMANTIC_INTERFACE_MISMATCH:** same type/shape, different meaning.
- **ORDER_DEPENDENCY_FAILURE:** invalid sequencing or hidden order dependence.
- **STATE_OWNERSHIP_CONFLICT:** incompatible or unauthorized state mutation.
- **FEEDBACK_INSTABILITY:** oscillation, divergence, uncontrolled amplification or delayed correction.
- **DEADLOCK_OR_LIVELOCK:** no progress despite active composition.
- **RESOURCE_CONTENTION:** local resource budgets jointly exceed available capacity.
- **TIMING_OR_SYNCHRONIZATION_FAILURE:** stale, reordered or misaligned events.
- **ERROR_PROPAGATION:** local error contaminates downstream components.
- **COMMON_CAUSE_FAILURE:** shared dependency defeats apparent redundancy.
- **PARTIAL_SUCCESS_MISREPORT:** incomplete result is represented as complete.
- **RECOVERY_CONFLICT:** recovery procedure violates another component's assumptions.
- **AUTHORITY_ESCALATION:** composition accidentally expands permissions or action reach.
- **OBSERVABILITY_GAP:** trace cannot distinguish required states or outcomes.
- **MODEL_ABSTRACTION_GAP:** verification model omits a relevant interaction.
- **COMPOSITIONAL_GENERALIZATION_FAILURE:** novel combination fails despite familiar components.
- **EVIDENCE_SCOPE_MISMATCH:** evidence refers to a different configuration/version.
- **EVIDENCE_DEPENDENCE:** supposedly independent evidence shares source, data or evaluator.
- **UNATTRIBUTED_JOINT_EFFECT:** observed behavior cannot be safely assigned to a component or interaction.
- **UNRESOLVED:** available evidence cannot classify the failure.

## 9. Algorithms AL392.01–AL392.36

### AL392.01 — Pin exact composition audit case
Bind immutable case ID, composition ID/version, intended competence, task, domain, environment, evidence cutoff and owner receipts. Reject floating latest references.

### AL392.02 — Resolve canonical composition owner
Route skill composition and contract proof to AL-121; algorithm synthesis to AL-125/272-33; multiscale model coupling to AL-272-47; interaction estimation to AL-211/135/212; emergence attribution to AL-381; goal portfolio interactions to AL-358.

### AL392.03 — Reconstruct exact component version set
Resolve every node to immutable component identity/version, owner, contract, dependency, applicability scope and evidence. Preserve missing or ambiguous references.

### AL392.04 — Reconstruct exact composition topology
Consume composition manifest and bind nodes, edges, direction, order, branching, concurrency, feedback and state ownership. Do not construct or repair the graph.

### AL392.05 — Bind intended composite competence claim
Identify the exact capability proposition, task, expected outcome, user/operational context and excluded use. Distinguish intended capability from actual evidence.

### AL392.06 — Separate component-local from joint evidence
Classify every evidence item and reject unsupported promotion from isolated component success to composite competence.

### AL392.07 — Audit interface identity and semantic compatibility
Compare interface contracts, units, ontology, coordinate frames, null semantics, timing and side effects; consume AL-121 verdicts without re-verifying contracts.

### AL392.08 — Audit dependency and version closure
Check transitive dependencies, shared services, library/runtime versions, hidden defaults and unresolved aliases against the exact composition snapshot.

### AL392.09 — Audit execution order and concurrency scope
Compare evidence against declared sequencing, branching, parallelism, loops, retries, timeouts, cancellation and scheduling. Preserve untested permutations as unknown.

### AL392.10 — Audit state ownership and mutation boundaries
Check shared state, read/write ownership, transactions, cache coherence, memory visibility and state-version assumptions. Route contract defects to AL-121.

### AL392.11 — Audit temporal and feedback compatibility
Consume timing/feedback receipts; check evidence for delay, sampling, stale data, synchronization, oscillation, deadlock and stability. Do not simulate dynamics.

### AL392.12 — Audit shared resource and capacity evidence
Compare joint resource measurements/analyses with aggregate budgets, peak concurrency, contention, thermal/energy limits and failure margins. Do not calculate schedules.

### AL392.13 — Audit safety and authority non-escalation
Verify that the composite action envelope is no broader than explicit owner-authorized contracts. Combining components never grants new permissions.

### AL392.14 — Audit failure containment and propagation evidence
Check whether local faults can propagate through interfaces, state, feedback, memory, dependencies or external systems; preserve unknown propagation paths.

### AL392.15 — Audit recovery and partial-completion semantics
Check interruption, retry, compensation, rollback, idempotency, checkpoint and terminal-state receipts; detect partial success reported as complete.

### AL392.16 — Audit pairwise interaction evidence
Consume AL-211/135/212 interaction reports; check exact component versions, context, estimand, baseline, uncertainty and coverage.

### AL392.17 — Audit higher-order interaction coverage
Check whether interactions among three or more components are addressed where architecture or evidence indicates plausible higher-order effects. Pairwise evidence is insufficient by itself.

### AL392.18 — Audit additivity and synergy claims
Require owner-issued interaction analysis and explicit baseline/estimand. Separate aggregate gain from evidence of non-additive synergy.

### AL392.19 — Audit antagonism and negative interference
Preserve adverse interactions, subgroup effects, operating-regime failures and counterexamples; do not allow aggregate performance to conceal them.

### AL392.20 — Audit redundancy and common-cause dependence
Check whether purportedly redundant components share dependencies, inputs, power, model, data, failure modes or authority path.

### AL392.21 — Audit compensation and masking
Distinguish a component correcting another's output from the underlying defect being fixed. Preserve residual risks and conditionality.

### AL392.22 — Audit order and path sensitivity
Compare tested sequence/graph paths with the claim scope; identify unsupported reorderings, path-dependent state and irreversible side effects.

### AL392.23 — Audit composition-level validation evidence
Require evidence at the level of the claimed composite task and environment. Preserve distinctions among formal proof, simulation, integration test, system test, field evidence and replication.

### AL392.24 — Audit model abstraction and proof assumptions
Consume AL-121/272-47 proof records; ensure assumptions, abstraction, omitted components, unverified paths and counterexamples remain visible.

### AL392.25 — Audit evidence coverage and selection bias
Check task, state, environment, failure, boundary and interaction coverage; preserve untested regions and test-selection limitations.

### AL392.26 — Audit baseline comparability
Consume evaluator baselines; check same task, component set, resource envelope, timing, data, metrics, environment and evaluation horizon.

### AL392.27 — Audit composition-specific uncertainty
Preserve component uncertainty, interface uncertainty, interaction uncertainty, model uncertainty and evidence dependence separately; do not invent a combined confidence score.

### AL392.28 — Audit generalization to unseen compositions
Consume holdout results for unseen component combinations, graph shapes, orderings or environments. A single validated composition does not imply a general composition grammar.

### AL392.29 — Audit dynamic reconfiguration and version drift
Check whether runtime composition changes, component updates, dependency changes or policy changes invalidate prior joint evidence.

### AL392.30 — Audit emergent-property claim routing
If the dossier claims a novel system-level property or causal emergence, require AL-381 attribution receipts; do not independently classify or attribute emergence.

### AL392.31 — Audit cross-domain transfer boundary
If the composite is used in a new domain, require AL-391 target transfer warrant and relevant AL-249/250 receipts. Composition evidence does not establish domain transfer.

### AL392.32 — Audit goal/plan portfolio boundary
If the claimed interaction concerns competing goals, intentions, commitments or plans, require AL-358; do not duplicate portfolio coherence.

### AL392.33 — Audit canonical capability-envelope alignment
Compare composite claim with AL-143/221 records and ensure evidence supports the exact composite scope. Do not change registry status.

### AL392.34 — Assemble joint-failure and evidence-gap dossier
Classify contract, semantic, temporal, resource, interaction, safety, recovery, generalization, provenance and scope discrepancies with owner routes.

### AL392.35 — Preserve immutable composition evidence lineage
Bind verdict to composition snapshot, component versions, owner receipts, proofs, test results, adverse events and evidence cutoff. New evidence creates a new audit record.

### AL392.36 — Emit bounded joint-competence integrity verdict
Produce read-only dossier containing exact composition, component evidence, joint evidence, interaction coverage, failures, uncertainty, untested paths, owner routes and permitted claim scope.

## 10. Invariants INV392-01–INV392-44

- **INV392-01:** Every audit pins exact composition ID/version and evidence cutoff.
- **INV392-02:** Every component is identified by immutable ID/version and canonical owner.
- **INV392-03:** Composition topology and runtime configuration are not inferred from component lists.
- **INV392-04:** Component-local evidence is never promoted to joint validation.
- **INV392-05:** Exact task, domain, environment and intended competence are explicit.
- **INV392-06:** Interface type compatibility is not semantic compatibility.
- **INV392-07:** Units, coordinate frames, timing and null semantics remain explicit.
- **INV392-08:** Dependency closure and shared services remain visible.
- **INV392-09:** Tested order/concurrency scope bounds the claim.
- **INV392-10:** State ownership and mutation boundaries are explicit.
- **INV392-11:** Feedback, delay and temporal assumptions are preserved.
- **INV392-12:** Local resource feasibility does not imply joint resource feasibility.
- **INV392-13:** Composition cannot expand authority or permissions.
- **INV392-14:** Failure containment is not assumed from local component contracts.
- **INV392-15:** Partial completion cannot be represented as full success.
- **INV392-16:** Pairwise interaction analysis is attributed to canonical AL-211/135/212 owners.
- **INV392-17:** Pairwise evidence does not exclude higher-order interactions.
- **INV392-18:** Aggregate gain is not proof of synergy.
- **INV392-19:** Negative interference and subgroup failure remain visible.
- **INV392-20:** Redundancy claims account for common-cause failure.
- **INV392-21:** Compensation does not erase the underlying defect.
- **INV392-22:** Order sensitivity and path dependence remain explicit.
- **INV392-23:** Formal proof, simulation, test, field evidence and replication remain distinct.
- **INV392-24:** Formal proof claims retain assumptions, abstraction and unverified paths.
- **INV392-25:** Coverage gaps and selection bias remain explicit.
- **INV392-26:** Baselines are task-, configuration-, resource- and horizon-comparable.
- **INV392-27:** Uncertainty dimensions are not collapsed into an invented aggregate confidence.
- **INV392-28:** A fixed composition result does not prove unseen-composition generalization.
- **INV392-29:** Runtime reconfiguration or version drift invalidates affected evidence until revalidated.
- **INV392-30:** Emergence attribution is routed to AL-381.
- **INV392-31:** Cross-domain transfer is routed to AL-391 and causal/estimator owners.
- **INV392-32:** Goal/plan portfolio interaction is routed to AL-358.
- **INV392-33:** Capability registry and competence envelope remain owned by AL-143/221.
- **INV392-34:** AL-392 does not construct, optimize, verify, execute or deploy compositions.
- **INV392-35:** AL-392 does not estimate interaction effects or causal attribution.
- **INV392-36:** AL-392 does not learn, synthesize or modify skills, algorithms, memory or World Model.
- **INV392-37:** Composition of valid components does not imply a valid composite.
- **INV392-38:** Missing joint evidence yields UNKNOWN/INSUFFICIENT, never PASS.
- **INV392-39:** Negative and adverse evidence cannot be removed by a later favorable run.
- **INV392-40:** Evidence independence is evaluated by provenance, not report count.
- **INV392-41:** Composite competence claims are bounded to exact composition, task, domain, environment and version.
- **INV392-42:** A composite skill is not automatically an emergent property or new causal mechanism.
- **INV392-43:** A composition audit verdict is not operational approval or authorization.
- **INV392-44:** New evidence creates a new immutable audit version; prior verdicts remain preserved.

## 11. Ten transient read-only projections

1. **CompositionCaseIdentityProjection:** case, composition version, intended competence, task/domain/environment and cutoff.
2. **ComponentEvidenceMatrixProjection:** component identities, contracts, evidence classes, applicability scope and limitations.
3. **CompositionTopologyProjection:** nodes, edges, ordering, concurrency, feedback, state ownership and dependency closure.
4. **InterfaceSemanticAlignmentProjection:** port schemas, units, ontology, timing, null semantics and unresolved mismatches.
5. **JointValidationCoverageProjection:** formal proof, simulation, integration/system test, field and replication coverage by exact scope.
6. **InteractionEvidenceProjection:** owner-issued pairwise/higher-order interaction classes, estimands, baselines, uncertainty and provenance.
7. **ResourceTemporalCompatibilityProjection:** joint resource, scheduling, synchronization, feedback and timing evidence.
8. **FailurePropagationAndRecoveryProjection:** local faults, propagation paths, containment, partial completion, recovery and counterexamples.
9. **UncertaintyAndScopeProjection:** abstraction, unknowns, evidence dependence, untested paths, domain/version boundary and abstention reasons.
10. **JointCompetenceIntegrityDossierProjection:** bounded verdict, supported claim, unsupported claim, owner routes and revalidation obligations.

All projections are transient read-only views. They do not create a second composition graph, skill registry, interaction estimator, execution trace store or capability registry.

## 12. Verdict vocabulary

**Joint evidence status**
- `JOINT_VALIDATION_SUPPORTED_FOR_EXACT_SCOPE`
- `FORMAL_PROPERTIES_SUPPORTED_WITHIN_ASSUMPTIONS`
- `COMPONENT_EVIDENCE_ONLY`
- `JOINT_EVIDENCE_MISSING`
- `JOINT_EVIDENCE_INSUFFICIENT`
- `EVIDENCE_SCOPE_MISMATCH`
- `CONFLICTED_EVIDENCE`
- `ADVERSE_COMPOSITION_OUTCOME`
- `NOT_ASSESSABLE`

**Interaction evidence status**
- `INTERACTION_ANALYSIS_AVAILABLE`
- `NO_INTERACTION_DETECTED_WITHIN_SCOPE`
- `POSITIVE_SYNERGY_SUPPORTED_WITHIN_SCOPE`
- `NEGATIVE_INTERFERENCE_SUPPORTED`
- `HIGHER_ORDER_INTERACTION_UNRESOLVED`
- `INTERACTION_UNKNOWN`
- `OWNER_RECEIPT_MISSING)

**Claim boundary**
- `SUPPORTED_FOR_EXACT_COMPOSITION`
- `SUPPORTED_WITH_DECLARED_LIMITATIONS`
- `CANDIDATE_COMPOSITION_ONLY`
- `REQUIRES_JOINT_VALIDATION`
- `REQUIRES_OWNER_REVIEW`
- `ABSTAIN_REQUIRED`
- `OUT_OF_SCOPE`

These verdicts are not probabilities, capability registry states, approval statuses or execution permissions.

## 13. Mandatory abstention conditions

Abstain or return NOT_ASSESSABLE when:
- exact composition version/topology is missing;
- component identities or contracts cannot be resolved;
- only component-local evidence exists for a joint competence claim;
- runtime realization differs from the pinned composition;
- material semantic interface mismatches remain unknown;
- interaction evidence is required but missing;
- higher-order interaction is plausible but only pairwise evidence exists;
- joint resource/timing/safety envelope is unknown;
- adverse outcomes or counterexamples are missing from the dossier;
- evidence provenance is conflicted or dependent in an undisclosed way;
- a proof's assumptions or abstraction boundary are unavailable;
- cross-domain, emergence or goal-portfolio claims lack canonical owner receipts;
- the requested claim exceeds exact joint validation scope.

Abstention is a valid protection against compositional overclaim.

## 14. Research-derived principles and limitations

Research supports the importance of systematic compositionality: the ability to recombine known elements into novel structures while preserving rule-governed behavior. It also shows that systematic generalization is not automatic and that models can be flexible yet unsystematic, or systematic yet rigid.

Formal contract-based design provides a basis for compositional reasoning by separating environmental assumptions from component guarantees. A system-level guarantee depends on the environment satisfying the assumptions and on refinement/compatibility obligations actually being met.

Neuroscience/cognitive models distinguish abstract structure from specific content and discuss how their interaction supports systematic generalization. This motivates separate representation of component identity/content and reusable relational structure, but does not prove that any specific digital architecture reproduces human cognition.

Research does not establish that:
- every complex capability can be reduced to pairwise component interactions;
- every valid set of component contracts composes automatically;
- formal model checking proves real-world validity outside its model assumptions;
- aggregate component scores predict joint behavior;
- one successful composite generalizes to unseen compositions;
- synergy implies safety, robustness or causal emergence;
- a joint competence audit establishes consciousness or human-like understanding.

## 15. Acceptance criteria

1. Exact composition topology and component versions are pinned.
2. Component-local and joint evidence are explicitly separated.
3. Interface semantics, dependency closure, order and state ownership remain visible.
4. Joint resource, timing, feedback, safety and recovery evidence is scoped.
5. Pairwise and higher-order interactions are not conflated.
6. Synergy, redundancy, compensation and negative interference are evidence-backed and owner-attributed.
7. Formal proof, simulation, integration tests, field evidence and replication remain distinct.
8. Evidence coverage, uncertainty, abstraction and counterexamples are preserved.
9. Fixed-composition validation does not imply generalization to unseen combinations.
10. Emergence, causal interaction, transfer and goal portfolio claims are routed to canonical owners.
11. Capability and authority are not expanded by composition.
12. AL-392 remains read-only and cannot construct, verify, execute or authorize a composition.

## 16. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
