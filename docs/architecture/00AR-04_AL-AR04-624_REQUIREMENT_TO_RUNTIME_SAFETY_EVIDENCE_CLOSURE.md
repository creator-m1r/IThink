# AL-AR04-624 — Requirement-to-Runtime Safety Evidence Closure

**Status:** L1 documentary architecture specification; read-only cross-owner closure assessment.  
**Parent:** AL-AR04-623 — Runtime Safety Monitor Integrity, Independence and Intervention Continuity.  
**Maturity:** No runtime closure evaluator, database migration, safety controller or hardware integration is implemented or claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Architectural identity:** one Cognitive Identity, one unified mind, one canonical assurance-case owner, one shared provenance/evidence architecture and owner-native records.

## 1. Repository audit and accepted gap

The repository already contains the substantive building blocks, but they have different canonical scopes:

- **AL-087** owns the unified assurance case: claims, subclaims, arguments, assumptions, evidence relevance/strength/freshness, defeaters, residual-risk acceptance, lifecycle review and change-triggered delta assurance.
- **AL-086** owns external audit, regulatory evidence governance, audit findings, corrective-action evidence and independent external oversight.
- **AL-075** owns authority, delegation, capability attenuation and responsibility boundaries.
- **AL-575** owns action execution, preflight, runtime monitoring, closed-loop feedback, deviation handling, fallback, independent outcome verification, execution trace and closure.
- **AL-223** owns sensorimotor evidence, observability, physical effect measurement, postcondition verification and physical episode provenance.
- **AL-623** owns the exact runtime safety monitor's trustworthiness, input coverage, independence, timing, diagnostics, intervention path, fallback applicability and lifecycle continuity.
- **AL-130 / AL-145 / AL-599 / AL-620** retain provenance, diagnostic findings, formal-evidence admission and external witness reconciliation.
- **AL-622** binds a decision and its premises to conditional effect-time admissibility.

These owners can each provide correct records while a specific safety requirement remains incompletely connected across them. A requirement may be allocated to a design component but lack a runtime-observable predicate; a monitor may detect a violation but have no mapped supervisory response; a supervisor may switch modes without a verified fallback effect; a fallback may appear successful while the evidence artifact needed to review that exact transition is missing; or one successful path may hide an unimplemented mandatory second path.

**Accepted gap:** no dedicated cross-owner contract currently makes *requirement-level operational evidence closure* explicit as a mandatory relation chain from approved hazard and safety goal, through atomic requirement and deployed architecture allocation, to runtime observation, monitor verdict, supervisory action, fallback/physical effect and a reviewable evidence artifact. AL-087's general assurance-case lifecycle and AL-575's execution lifecycle are essential inputs, but neither substitutes for a closure predicate applied to every atomic safety obligation across these specific owner-native records. AL-623 assures the monitor; it does not assert that every safety requirement has a complete requirement-to-effect-to-evidence chain.

The recent CLESA work is relevant as an external research lead: it makes requirement-level closure depend on all mandatory links from hazard and safety goal through requirement, architecture, monitor, supervisory action, fallback and evidence. AL-624 adapts the *closure discipline*, not its vehicle-specific controller, risk score, formulas, simulation or safety certification. A repository-specific contract must additionally preserve canonical owner authority, provenance, scope, evidence validity, configuration epochs, multiplicity, unknown states and non-actuating read-only semantics.

## 2. Scope and canonical ownership

AL-624 is a **read-only evidence closure assessment and projection**. It does not create, own or mutate any canonical hazard, requirement, architecture, monitor, action, fallback, evidence, claim, permit or risk record.

| Owner | Canonical responsibility | AL-624 consumes / returns |
|---|---|---|
| AL-087 | AssuranceCase, claim/subclaim argument, evidence sufficiency, defeaters, residual-risk acceptance and lifecycle review | Exact claim and case revisions; per-obligation closure findings |
| AL-086 | External audit, regulatory evidence, independent oversight and corrective-action evidence | Audit scope, findings, reviewer constraints and external disposition |
| AL-075 | Authority, delegation, capabilities and responsibility | Exact authority and delegation receipts |
| AL-575 | Execution contract, monitor verdicts, supervision, fallback, action lifecycle and outcome verification | Actual execution and supervision event references |
| AL-223 | Physical observations, sensorimotor state, measured effect, postcondition and episode provenance | Actual physical effect and postcondition evidence |
| AL-623 | Runtime safety monitor identity, assurance, input/coverage/timing/independence and intervention-path applicability | SMAS, MAEP and RSMAH references |
| AL-130 / AL-145 | Trace/provenance and diagnostic/causal findings | Source event identity, provenance and diagnostics |
| AL-599 | Formal evidence admission and exact proof-to-claim binding | Formal proof/checker receipts where relevant |
| AL-620 | External witness checkpoint reconciliation and independence semantics | External witness receipts and bounded conclusions |
| AL-622 | Decision/effect binding, preconditions and conditional effect-time admissibility | DEB/CEAA and invalidation references |

No AL-624 output is itself a safety certificate, permit, operational release, risk acceptance or claim-acceptance decision. The canonical owner evaluates the output under its own lifecycle and authority.

## 3. Fundamental distinctions

1. **Requirement exists ≠ requirement is allocated.**
2. **Architecture allocation ≠ deployed implementation correspondence.**
3. **Runtime property is specified ≠ property is observable.**
4. **Observable ≠ correctly monitored.**
5. **Monitor verdict ≠ supervisory response.**
6. **Supervisory response ≠ fallback execution.**
7. **Fallback command/acknowledgement ≠ fallback effect.**
8. **Fallback effect ≠ physical recovery.**
9. **Physical recovery ≠ closure of every mandatory requirement.**
10. **Evidence artifact exists ≠ artifact is reviewable, valid or independent.**
11. **One successful path ≠ all mandatory paths closed.**
12. **Requirement-level closure ≠ assurance-case acceptance.**
13. **Assurance-case acceptance ≠ risk acceptance or authority to operate.**
14. **A declared degraded mode ≠ a cleared physical hazard.**
15. **No recorded event ≠ no event occurred.**

## 4. Closure subject and atomic obligations

### 4.1 Requirement Closure Assessment Subject (RCAS)

`RCAS = (assurance_case_ref, system_subject, intended_use, hazard_scope, operating_domain, deployment_epoch, requirements_revision, architecture_revision, assessment_cutoff, validity_window, owner_refs, provenance)`

### 4.2 Atomic Closure Obligation (ACO)

A compound requirement is decomposed into atomic obligations without rewriting the canonical requirement. An ACO records:

`ACO = (aco_id, parent_requirement_ref, hazard_ref, safety_goal_ref, predicate_ref, mandatory_mode, mandatory_path, allocated_element_ref, runtime_property_ref, monitor_ref, supervisory_action_ref, fallback_ref, physical_effect_predicate_ref, evidence_obligation_ref, validity_scope, owner_refs)`

The ACO is a **derived assessment item**, not a new requirement registry. Its derivation must be reproducible from the canonical requirement and approved decomposition rationale.

### 4.3 Requirement-to-Runtime Closure Chain

For each ACO, the minimum required relation sequence is:

`Hazard → SafetyGoal → Requirement → ArchitectureAllocation → RuntimeObservation → MonitorVerdict → SupervisoryAction → FallbackBehavior → Physical/ExternalEffect → ReviewableEvidence`

Not every domain requires a physical actuator. In those cases the terminal effect is the exact owner-defined external or software-protection outcome. The chain must state why a relation is inapplicable; it cannot silently omit a mandatory relation.

### 4.4 Closure predicate

For an atomic obligation (a), define required relations (R_a), mandatory evidence fields (F_a), owner applicability conditions (O_a), and time/scope constraints (T_a). Then:

[
operatorname{Closed}(a) iff
left(igwedge_{rin R_a}operatorname{ValidRelation}(r)ight)
land operatorname{EvidenceValid}(F_a)
land operatorname{OwnerApplicable}(O_a)
land operatorname{WithinScopeAndTime}(T_a)
]

This is a documentary closure predicate, not an executable safety controller. It does not calculate physical risk, infer a safe state or override owner decisions. If any mandatory conjunct is false, the ACO is not closed; if any mandatory conjunct is unknown, the result is UNKNOWN rather than PASS.

A parent requirement with atomic children (a_1,dots,a_n) is closed only when every mandatory child is closed:

[
operatorname{Closed}(parent) iff igwedge_{i=1}^{n}operatorname{Closed}(a_i)
]

An existential witness path cannot stand in for a missing mandatory path.

## 5. Closure dispositions

- **CLOSED_FOR_SCOPED_EVIDENCE:** every mandatory relation and evidence obligation is valid for the exact scope, version and interval.
- **PARTIALLY_CLOSED:** some atomic children or required branches are closed, while others remain open; the parent is not closed.
- **NOT_CLOSED:** at least one known mandatory relation or evidence obligation is absent or invalid.
- **UNKNOWN:** a required fact, owner response, source record, temporal ordering or evidence property cannot be established.
- **INVALIDATED:** a material revision or trigger has invalidated a previously assessed chain.
- **OUT_OF_SCOPE:** the requirement, system, mode, environment or use is outside the declared assessment.
- **REVIEW_REQUIRED:** evidence exists but requires competent owner/independent review before it can support the assurance case.

No scalar percentage, average, confidence score or green aggregate can conceal an open critical atomic obligation. Status is preserved by requirement, child, mode, path, evidence artifact and owner.

## 6. Evidence validity and runtime event semantics

A reviewable closure artifact must identify at minimum:

- exact atomic obligation and requirement revision;
- hazard/safety-goal and architecture allocation references;
- deployed configuration epoch and relevant component identities;
- monitor identity/revision and verdict semantics;
- source observation identity, timestamp, clock quality and provenance;
- supervisory mode/action, decision reference and authority context;
- fallback identity, activation evidence and declared limitations;
- physical or external effect measurement, or an owner-justified non-physical terminal outcome;
- hazard indicator and recovery state where relevant;
- run/scenario identity, method, test conditions and evidence class;
- integrity/provenance references and evidence review state;
- missing fields, exclusions, uncertainty and unresolved contradictions.

A file, screenshot, log line, test pass, simulation trace or command receipt is not automatically sufficient. The evidence's class, method, source, scope, temporal relevance, independence and reviewability are assessed by canonical owners.

## 7. Physical violation versus supervisory containment

AL-624 preserves the distinction between:

- physical safety requirement violation;
- monitor detection;
- supervisory transition;
- fallback activation;
- unrecovered hazardous exposure;
- physical recovery;
- terminal evidence closure.

A transition into an accepted degraded/safe supervisory mode may reduce unrecovered exposure, but does not itself prove that the physical violation has cleared. Physical recovery requires the relevant physical predicate and evidence from AL-223 or the external protection owner. This prevents a self-referential closure where a software state label is used as proof of physical safety.

## 8. Multiplicity, concurrency and time

- Every mandatory mode, hazard path, fallback path, redundant channel and requirement conjunct is represented separately when required by the approved requirement.
- A single successful scenario cannot close an untested mandatory branch.
- Requirement, architecture, monitor, fallback, sensor, actuator and evidence versions are bound to one assessment epoch.
- Source timestamps, clock uncertainty, event ordering and causal links are preserved; wall-clock ordering is not assumed where clocks are untrusted.
- Evidence captured after a deadline cannot prove that the required intervention happened before the deadline.
- Parallel paths may be reconciled only where the owner-defined semantics permit it; no global transaction or atomicity is invented.
- Duplicate evidence references do not count as independent coverage.

## 9. Change, invalidation and re-closure

Material changes include hazard/requirement revisions, system boundary, architecture allocation, deployed build, sensor/calibration, monitor specification or implementation, monitor inputs, supervisor logic, fallback, final element, operating environment, timing limits, evidence schema and owner authority. AL-624 identifies affected ACO relations and returns an invalidation map to canonical owners. It does not approve changes or run requalification.

A previously closed ACO becomes INVALIDATED or REVIEW_REQUIRED when an owner-defined trigger occurs. The previous finding remains historically visible and cannot be rewritten as though it never applied. Re-closure requires new evidence and owner review for the changed scope.

## 10. Consumer contracts

- **AL-087:** receives exact ACO closure findings, missing relations, valid artifacts and invalidation triggers. AL-087 alone updates the canonical assurance argument and evaluates the safety claim.
- **AL-575:** provides actual runtime supervision, fallback, execution and verification events; AL-624 never commands it.
- **AL-223:** provides actual physical observations, effect verification and recovery evidence; AL-624 never controls physical systems.
- **AL-623:** provides monitor-specific assurance and validity evidence; AL-624 does not re-assess monitor independence or diagnostics.
- **AL-075:** supplies authority/delegation facts; AL-624 never grants authority.
- **AL-086:** receives reviewable evidence and closure dossiers for external audit; AL-624 does not claim external acceptance.
- **AL-130 / AL-145 / AL-599 / AL-620:** remain canonical for provenance, diagnostic findings, formal evidence admission and external witness conclusions.
- **AL-622:** supplies exact decision/effect and conditional admissibility references where closure evidence is used for an operation.

## 11. Security, safety and privacy boundaries

AL-624 is read-only. It does not connect to machinery, safety PLCs, actuators, control buses or production networks. Validation must use synthetic fixtures and isolated simulation data only. Do not copy secrets, credentials or sensitive process payloads into closure artifacts. A closure result cannot weaken interlocks, bypass human confirmation, issue permits, authorize a physical effect or replace competent safety assessment.

## 12. Explicit non-goals

AL-624 does not create a hazard register, requirements database, architecture repository, runtime monitor, supervisory controller, fallback controller, evidence store, provenance graph, assurance-case engine, risk calculator, event ledger, safety PLC, actuator adapter, formal verifier, certification tool, permit issuer or authority service. It does not assign SIL/ASIL, compute PFD/PFH, infer physical safety from a mode label, establish compliance with a standard or accept residual risk.

## 13. Twenty-six detailed procedures

### AL624.01 — Establish the closure subject and intended-use boundary

**Purpose:** Pin one safety case, system version, operational design domain, hazard family and decision/use context.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Resolve exact AL-087 assurance-case revision, claim scope, system boundary, target configuration and validity interval. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Requirement Closure Assessment Subject (RCAS) with scope and owner anchors. The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Ambiguous or mismatched scope yields OUT_OF_SCOPE; no closure conclusion is emitted. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** All downstream links inherit the same declared scope, or carry an explicit justified narrowing. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.02 — Acquire atomic safety requirements from canonical owners

**Purpose:** Obtain safety goals and functional/technical requirements from the authorized safety-case and engineering owners.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Resolve hazard-derived requirements, source wording, requirement IDs, revision, owner, applicability and parent/child decomposition. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Owner-native Requirement Anchor Set (RAS). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Missing authority, duplicate IDs or unapproved requirement versions remain UNRESOLVED. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** No requirement is treated as canonical solely because it appears in a generated traceability table. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.03 — Decompose compound requirements into closure obligations

**Purpose:** Separate each requirement into every mandatory independently satisfiable monitoring, intervention, fallback and evidence obligation.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Preserve logical operators, quantifiers, operating modes, multiple hazards, multiple paths and mandatory conjuncts; record decomposition rationale. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Atomic Closure Obligation Set (ACOS) with parent-child references. The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Unresolved ambiguity or hidden multiplicity prevents closure; existential success cannot cover omitted mandatory branches. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** A parent is closed only when every required atomic child is closed. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.04 — Bind each obligation to its originating hazard and safety goal

**Purpose:** Verify the upstream hazard-to-goal relation before considering implementation closure.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Consume owner-approved hazard analysis and safety goal references; check exact revisions, scope, causal conditions and affected subjects. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Hazard/Goal Binding Map (HGBM). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** No approved hazard or goal binding yields UPSTREAM_GAP. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** Every closure obligation has an explicit, owner-authorized upstream basis. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.05 — Verify requirement semantics and acceptance predicates

**Purpose:** Determine what observable condition would satisfy or violate the exact requirement.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Preserve units, thresholds, timing, persistence, modes, boundaries, exceptions, negative conditions and unknown semantics from the owner specification. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Requirement Predicate Contract (RPC). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Ambiguous predicates, undefined boundary equality or absent UNKNOWN behavior remain OPEN. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** Predicate semantics are traceable to approved requirement revisions, not inferred from implementation convenience. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.06 — Map requirements to architecture elements and responsible owners

**Purpose:** Establish where each obligation is allocated in the actual system architecture.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Resolve component, software, hardware, sensor, communication, control, actuator and external protection allocations with versions and responsibility. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Requirement-to-Architecture Allocation Map (RAAM). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Missing, conflicting or unapproved allocation yields ALLOCATION_GAP. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** A design document link without an exact deployed responsibility is not sufficient allocation evidence. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.07 — Check allocation against deployed configuration

**Purpose:** Determine whether the assessed architecture elements correspond to the actual deployment baseline.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Compare hardware/software identities, build, wiring, I/O, network, firmware, parameters, sensor calibration and final-element references. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Deployment Allocation Concordance (DAC). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Unknown or mismatched deployment epoch yields CONFIGURATION_GAP. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** Every allocation is bound to the exact configuration epoch under assessment. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.08 — Bind each requirement to runtime-observable properties

**Purpose:** Determine whether all mandatory predicates can be observed at runtime with sufficient fidelity.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Map requirement variables to signals, sensors, state estimates, derived values, observation windows, data quality and observability evidence. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Requirement-to-Observation Map (ROM). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Any mandatory unobservable property remains an explicit observation gap. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** A requirement allocated to a component but not observable at runtime is not operationally closed. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.09 — Bind observations to monitor specifications and exact monitor instances

**Purpose:** Connect the runtime-observable predicate to the exact monitor specification and deployed monitor assessed by AL-623.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Consume AL-623 SMAS/MAEP/RSMAH, monitor identity, predicate mapping, configuration, input assurance and coverage references. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Monitor Binding Receipt (MBR). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Monitor family name, stale RSMAH or unmapped predicate yields MONITOR_BINDING_GAP. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** Monitor assurance is necessary evidence but is not by itself closure of the requirement. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.10 — Verify monitor verdict semantics against the requirement

**Purpose:** Check that monitor verdicts preserve the requirement's positive, negative, boundary and unknown states.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Compare predicate, units, timing, hysteresis, latching, debounce, sampling and UNKNOWN/STALE/FAULT behavior to the approved requirement. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Verdict Semantics Concordance (VSC). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Semantic mismatch or unhandled verdict state yields SEMANTIC_GAP. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** No lossy mapping may turn UNKNOWN, stale or unavailable into compliant. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.11 — Bind monitor detection to a supervisory decision

**Purpose:** Establish which authorized supervisory response is required for each relevant monitor verdict.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Resolve AL-575 monitor verdict, action contract, control authority, state transition, response priority, inhibit, reset and operator escalation references. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Monitor-to-Supervisory Binding (MSB). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Missing response, ambiguous authority or unbounded inhibit yields SUPERVISION_GAP. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** Detection without a specified and authorized response does not close the obligation. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.12 — Bind supervisory response to a fallback or minimum-risk behavior

**Purpose:** Verify that the supervisory response reaches the exact owner-approved fallback or minimum-risk behavior when required.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Resolve fallback identity, preconditions, envelope, resource assumptions, transition logic, degraded capability and independent owner evidence. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Supervisory-to-Fallback Binding (SFB). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Fallback missing, unqualified or unavailable under required conditions yields FALLBACK_GAP. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** An alarm, pause request or mode label is not a fallback unless the owner-defined behavior is evidenced. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.13 — Trace fallback to the physical or external protective effect

**Purpose:** Connect fallback behavior to the final physical/control effect that satisfies the safety obligation.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Consume AL-223 measured effect, external safety-owner feedback, final-element state, physical variables and postcondition evidence. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Fallback-to-Effect Evidence Link (FEEL). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Command, acknowledgement or mode change without effect evidence yields EFFECT_GAP. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** Protective effect and actual physical recovery remain separate evidence requirements. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.14 — Bind each closure obligation to reviewable evidence artifacts

**Purpose:** Require an identifiable evidence artifact for each mandatory chain, not merely a set of document links.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Bind immutable artifact IDs, scenario/run IDs, exact timestamps, monitor state, supervisory response, fallback output, hazard indicator and relevant measured outcome. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Requirement Evidence Binding (REB). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Missing or incomplete artifact yields EVIDENCE_GAP. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** An artifact exists only as evidence for the predicates and scope it actually records. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.15 — Assess evidence validity, provenance and integrity

**Purpose:** Determine whether each artifact is reviewable and has acceptable provenance for the claim it supports.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Consume AL-130 provenance, AL-145 diagnostic findings, AL-599 formal evidence admission where applicable and AL-620 witness receipts; preserve evidence class and verification level. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Evidence Validity Assessment (EVA). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Unverified provenance, incomplete fields or untrusted artifact yields EVIDENCE_INVALID/UNKNOWN. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** Evidence existence, integrity, authenticity, completeness and substantive validity remain distinct. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.16 — Check temporal and causal ordering across the chain

**Purpose:** Verify that events occurred in a coherent order and within requirement-specific response deadlines.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Reconcile source times, clock quality, sequence IDs, causal references, monitor detection, supervisory transition, fallback activation and evidence capture. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Temporal Closure Trace (TCT). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Uncertain order, clock drift or late intervention yields TEMPORAL_GAP or UNKNOWN. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** A later report cannot be used to imply an earlier intervention occurred. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.17 — Check response deadline and exposure semantics

**Purpose:** Determine whether the chain acted within the safety requirement's hazard-derived time budget.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Consume approved timing requirements and measured timestamps for detection, decision, switching, fallback, final effect and recovery; separate physical violation from unrecovered exposure. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Response Deadline Assessment (RDA). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Missing worst-case/deadline evidence or exceeded bound yields TIMING_GAP. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** Entering a declared degraded mode does not imply the physical hazard has cleared. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.18 — Check multiplicity, redundancy and mandatory path coverage

**Purpose:** Ensure every required channel, operating mode, hazard path and fallback branch has its own closure evidence.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Evaluate all mandatory child obligations, alternative paths, diverse channels, common-cause exclusions and mode-specific requirements. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Mandatory Path Coverage Matrix (MPCM). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** One passing path cannot cover an untested mandatory path; unresolved multiplicity remains OPEN. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** Parent closure uses conjunction over mandatory atomic obligations, never a permissive existential shortcut. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.19 — Preserve negative, failed and inconclusive runtime outcomes

**Purpose:** Ensure missing detections, failed fallback, false alarms, partial effects and inconclusive evidence remain in the closure record.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Consume failed, negative, null, aborted, unknown and conflicting runtime records from AL-575/AL-223/AL-623 without filtering them out. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Negative Evidence Inclusion Record (NEIR). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Suppressed or omitted negative evidence yields INVALID_CLOSURE. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** Absence of a logged event is not evidence that no hazardous event occurred. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.20 — Reconcile observed physical violation and unrecovered hazardous exposure

**Purpose:** Keep plant-level hazard indicators separate from supervisory state and recovery status.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Compare physical safety predicates, hazard persistence, fallback state and actual physical recovery evidence using owner-defined semantics. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Physical/Unrecovered Exposure Reconciliation (PUER). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** A safe-mode label with continuing physical violation remains an unresolved hazard exposure. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** A successful supervisory transition does not itself prove the physical safety violation has cleared. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.21 — Evaluate requirement-level closure without scalar masking

**Purpose:** Compute whether each atomic obligation has every mandatory relation and valid evidence under its exact scope.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Apply explicit relation completeness, evidence validity, timing, configuration and multiplicity predicates; retain each failed relation and reason. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Requirement Closure Disposition (RCD). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Any mandatory missing/invalid relation means NOT_CLOSED, PARTIAL or UNKNOWN. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** No weighted average or global percentage can hide one critical open obligation. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.22 — Bind closure findings to the canonical assurance case

**Purpose:** Provide AL-087 with claim-specific closure findings and evidence references for argument evaluation.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Map each atomic obligation to exact AL-087 claim/subclaim revision, gap/defeater, evidence binding and assurance-case revision. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Assurance Claim Closure Handoff (ACCH). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Missing or stale claim binding yields CLAIM_BINDING_GAP. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** A closed operational chain is evidence input, not automatic acceptance of the overarching safety claim. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.23 — Bind owner authority and deployment applicability

**Purpose:** Check that the chain is covered by the current authorized safety owner and operating disposition.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Consume AL-075 authority/delegation, AL-087 risk acceptance, AL-086 external audit findings, AL-575 permits and AL-622 effect-time admissibility. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Owner Applicability Receipt (OAR). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Expired, revoked, scope-mismatched or absent owner disposition yields OWNER_GATE_OPEN. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** Requirement closure and authority to operate remain independent decisions. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.24 — Evaluate changes, invalidation and re-closure

**Purpose:** Identify any change that invalidates one or more relations in the chain.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Compare requirement, hazard, architecture, build, monitor, sensor, calibration, fallback, actuator, environment, evidence schema and owner revisions. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Closure Invalidation Map (CIM). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Unclassified material change suspends affected closure status until owner review. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** Closure is version- and scope-specific; no silent inheritance across changes. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.25 — Reconstruct and independently review closure evidence

**Purpose:** Make the complete chain reproducible for a reviewer without treating the projection as source truth.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Reassemble owner-native anchors, mapping versions, temporal trace, failed paths, evidence artifacts, open obligations and reviewer notes. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Closure Review Dossier (CRD). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Missing source anchors, irreproducible mapping or reviewer conflict yields REVIEW_INCOMPLETE. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** The reviewer can navigate from requirement to actual evidence and back to each owner record. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL624.26 — Publish closure projection and lifecycle status

**Purpose:** Publish the read-only, scoped closure state to the authorized consumers and preserve revalidation triggers.

**Inputs:** Canonical AL-087 case/claim and requirement references; approved hazard and safety-goal records; requirement decomposition rationale; architecture allocations and deployed configuration identity; AL-623 SMAS/MAEP/RSMAH; AL-575 execution, monitor-verdict, supervisory, fallback and verification records; AL-223 observation, measured-effect and postcondition evidence; AL-075 authority/delegation receipts; AL-086 audit findings; AL-130/145 provenance and diagnostics; AL-599 formal-evidence admission and AL-620 witness receipts where applicable; AL-622 DEB/CEAA where the operation boundary is relevant.

**Operations:** Emit per-obligation and parent status, missing links, evidence IDs, timing margins, owner revisions, expiry, invalidation triggers and consumer restrictions. Preserve native owner identifiers, source revisions, evidence class, provenance, timestamps, clock quality, uncertainty, configuration epoch, scope and multiplicity. A relation is valid only when both endpoint identities, revisions, semantics and applicability are established. Never infer a missing link from adjacent narrative or from the existence of a neighboring artifact.

**Output:** Requirement-to-Runtime Safety Evidence Closure Projection (RRSECP). The output is a read-only assessment record containing the exact source anchors, relation status, validity rationale, open gaps, restrictions, expiry and owner routing. It is not a command, authorization or canonical safety-case mutation.

**Failure and recovery:** Stale projection or unresolved mandatory gap remains NOT_CLOSED/UNKNOWN. Preserve all known positive, negative, partial, missing and contradictory records. Do not substitute a different requirement, monitor, fallback, configuration or evidence artifact to make a chain appear complete. Request correction from the canonical owner and reassess only the affected scope.

**Verification obligation:** Only owner-authorized consumers may interpret the projection within its stated scope. Test positive and adversarial cases, including missing mandatory branches, wrong revisions, stale monitor evidence, supervisory mode without fallback, acknowledgement without physical effect, evidence after deadline, hidden conjuncts and invalidation after change. Scenario status remains NOT_STARTED until executed and independently recorded.

## 14. Maturity and acceptance

L1 documentary architecture only. Structural acceptance requires 26 detailed procedures with all six mandatory sections, 260 unique invariants, 26 read-only views, 104 validation scenarios, ten research sources and README/source-index registration. No executable closure evaluator, SQL schema migration, runtime integration, physical test, controller change, SIL/ASIL assignment, PFD/PFH calculation, certification, benchmark, formal proof or CI/GitHub Actions run is included. All 104 scenarios remain NOT_STARTED.

## 15. Research interpretation and limits

CLESA (Li & Yang, 2026) is a domain-specific brake-by-wire research framework, not a universal safety standard. Its relevant methodological contribution is requirement-level hazard-to-evidence closure: a requirement is not closed merely because it has a design allocation; runtime observation, supervisory response, fallback behavior and a reviewable evidence artifact are also required. Its simulation results are not transferred to IThink and do not validate this specification.

NASA runtime-assurance guidance provides the separation of monitoring, runtime verification and assurance intervention. AL-624 treats the monitor/supervisor/fallback/evidence links as distinct relations and keeps physical effect verification with AL-223 and external owners. AL-087 remains the general assurance-case authority; AL-624 contributes requirement-specific closure findings only.
