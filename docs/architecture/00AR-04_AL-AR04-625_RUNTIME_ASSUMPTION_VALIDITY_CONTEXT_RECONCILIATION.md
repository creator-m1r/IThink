# AL-AR04-625 — Runtime Assumption Validity and Context Reconciliation

**Status:** L1 documentary architecture specification; read-only cross-owner validity assessment.  
**Parent:** AL-AR04-624 — Requirement-to-Runtime Safety Evidence Closure.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Architectural identity:** one Cognitive Identity, one unified mind, one canonical assurance-case owner, one shared provenance architecture and owner-native assumption/evidence records.

## 1. Repository audit and accepted architectural gap

The repository already has canonical owners for the surrounding concerns:

- **AL-087** owns the assurance case, including explicit assumptions, justifications, context, assurance scope, defeaters, confidence sensitivity to assumptions, residual-risk acceptance and change-impact links. Its definitions distinguish an assumption (a condition accepted without proof and necessary for an inference) from a justification (why it was considered acceptable in a scope) and context (conditions, environment and limits).
- **AL-083 / AL-065** own change-impact and dependency analysis. They determine which artifacts and dependent conclusions are affected by an identified change; AL-625 consumes their owner-native impact references and does not create another change manager or dependency graph.
- **AL-071** owns evidence applicability, invalidation and revocation semantics. AL-625 consumes applicability outcomes and does not replace evidence validity governance.
- **AL-623** assesses the integrity, identity, inputs, coverage, independence, timing, diagnostics, intervention path and operating-envelope applicability of the exact runtime safety monitor.
- **AL-624** checks whether every atomic safety requirement has a complete requirement-to-runtime-effect-to-evidence chain.
- **AL-164** owns observability-aware latent-state reconstruction and estimation, including identifiability, uncertainty and model applicability.
- **AL-114/115/223** retain canonical sensing, modality binding, physical observations and measured effect.
- **AL-070 / AL-130 / AL-145** retain evidence assessment, provenance and diagnostic findings.
- **AL-072 / AL-074** retain decision trace and long-term memory; no parallel history or memory is introduced.
- **AL-075 / AL-084 / AL-085 / AL-086** retain authority, external participants, contestability and external audit.

**Accepted gap:** the canonical assurance case can contain a justified assumption, and the repository can monitor system properties, evaluate evidence, assure a runtime safety monitor and close requirement-to-effect chains. Yet there is no explicit cross-owner contract that continuously determines whether the *assumptions on which those claims and evidence depend* remain supported in the exact current context and time interval.

This gap is not another safety monitor and not another change-impact engine. A system can remain within a declared monitor envelope while a non-monitor assumption (for example, maintenance process adherence, operator availability, supplier configuration, data provenance, environmental precondition, timing model or component behavior distribution) becomes false, stale, contradicted or unobservable. Conversely, an apparent assumption violation may be caused by a failed observation channel rather than by a real-world condition change. These cases must not be conflated.

**AL-625 contribution:** a read-only, assumption-centered assessment that resolves canonical assumption anchors, decomposes compound predicates, binds them to owner-native observations, assesses evidence fitness and temporal scope, classifies current validity, preserves conflicts and uncertainty, traces consequences to dependent claims and routes review to the responsible owner. It returns evidence status and restrictions; it never changes the canonical assumption, controls a plant, issues an alert action, accepts risk or authorizes operation.

The scientific basis includes the Safety Condition Monitoring System work, which distinguishes monitoring assumptions underlying the safety argument from monitoring hazardous states or violations of safety requirements. AL-625 adopts that separation: assumption validity is a distinct assurance concern and must not be confused with AL-623's monitor integrity or AL-624's requirement closure. See Research 213.

## 2. Scope and canonical ownership

| Owner | Canonical responsibility | AL-625 consumes / returns |
|---|---|---|
| AL-087 | AssuranceCase, claim/context/assumption/justification/defeater, confidence and risk acceptance | Exact assumption and claim anchors; scoped validity handoff |
| AL-083 / AL-065 | Change impact and dependency analysis | Change and dependency closure references |
| AL-071 | Evidence applicability, invalidation and revocation | Applicability and invalidation outcomes |
| AL-623 | Runtime safety monitor integrity and operating-envelope applicability | Assured monitor and context-observation references |
| AL-624 | Atomic requirement-to-runtime evidence closure | Affected requirement closure references |
| AL-164 | Latent-state estimation, observability and identifiability | State estimate, uncertainty and model applicability |
| AL-114/115/223 | Sensor transduction, modality binding, physical observation/effect | Source-native observation references |
| AL-070 / AL-130 / AL-145 | Evidence grading, provenance and diagnostics | Evidence fitness, lineage and diagnostic findings |
| AL-072 / AL-074 | Trace and long-term memory | Append-only history references |
| AL-075 / AL-084 / AL-085 / AL-086 | Authority, participants, contestability and audit | Owner routing, review and external findings |

No AL-625 object is a canonical assumption, evidence artifact, observation, hazard, requirement, safety claim, monitor, permit, operational restriction or risk acceptance. Derived records are assessment projections only.

## 3. Fundamental distinctions

1. **Assumption ≠ fact.** An assumption is an unproven condition used in reasoning.
2. **Assumption ≠ justification.** Why it was accepted is not proof that it currently holds.
3. **Assumption ≠ requirement.** A condition supporting an argument is not automatically a normative obligation.
4. **Assumption ≠ operational context.** The declared context describes scope; live observations establish only bounded evidence about current context.
5. **Explicit assumption ≠ complete assumption set.** Implicit dependencies may exist and must be surfaced as candidates, not silently promoted.
6. **No detected violation ≠ confirmed validity.** Coverage and detection power matter.
7. **Observation failure ≠ assumption violation.** Lost visibility produces UNKNOWN unless other evidence resolves the condition.
8. **Current evidence ≠ timeless evidence.** Every status has a temporal horizon and expiry.
9. **One valid atomic predicate ≠ valid compound assumption.** All mandatory conjuncts must be assessed.
10. **Multiple records ≠ independent evidence.** Shared sources and common causes remain explicit.
11. **Context label ≠ context compliance.** Product, location or mode names cannot replace predicate-level observations.
12. **Supported within scope ≠ universally true.** A positive status is bounded by the exact subject, time, evidence class and context.
13. **Assumption status ≠ safety claim status.** AL-087 owns the argument consequence.
14. **Assumption status ≠ operational authorization.** AL-075 and the responsible safety owner retain authority.
15. **Change detected ≠ impact fully known.** AL-083/065 retain change/dependency analysis.

## 4. Core model

### 4.1 Canonical Assumption Anchor (CAA)

`CAA = (owner_ref, assumption_id, revision, source_location, canonical_text, authoring_authority, lifecycle_state, provenance)`

The CAA is a reference to the canonical AL-087 or other owner-native record. AL-625 does not mint a competing assumption ID.

### 4.2 Atomic Assumption Predicate (AAP)

`AAP = (atomic_id, parent_assumption_ref, predicate_semantics, domain, conditions, units, boundary, temporal_horizon, exceptions, scope, decomposition_rationale, owner_ref)`

An AAP is a derived assessment unit, not a normative change to the source assumption. It retains all source wording and logical operators.

### 4.3 Assumption Validity Assessment (AVA)

`AVA = (assumption_ref, revision, subject_scope, context_epoch, time_interval, predicate_states, evidence_refs, observation_fitness, uncertainty, conflict_refs, dependency_refs, owner_disposition, status, expiry, invalidation_triggers, provenance)`

### 4.4 Status vocabulary

- **SUPPORTED_WITHIN_SCOPE:** sufficient valid evidence supports the predicate for the declared scope and interval; not universal proof.
- **AT_RISK:** evidence indicates approach toward an owner-defined boundary or weakening support; no threshold is invented by AL-625.
- **VIOLATED:** valid evidence establishes that an atomic predicate is false within the declared scope.
- **UNKNOWN:** evidence is absent, insufficient, ambiguous or non-identifying.
- **STALE:** evidence is outside its permitted temporal horizon or references an obsolete revision.
- **OUT_OF_SCOPE:** the observed context is outside the assumption's declared applicability.
- **CONFLICTED:** valid source records disagree and the conflict is unresolved.
- **NOT_MONITORABLE:** the predicate cannot be adequately observed by the available approved evidence path.
- **REVIEW_REQUIRED:** a competent owner must interpret the finding before the assumption may support a claim.

A parent assumption is SUPPORTED_WITHIN_SCOPE only if all mandatory atomic predicates are supported, every required temporal interval is covered, no unresolved conflict or invalidation trigger remains, and owner applicability is current. UNKNOWN is never coerced to supported.

### 4.5 Evidence and observation contract

Every observation binding identifies source owner, subject, revision, acquisition path, unit, timebase, quality, calibration/health state, missingness, transformation chain, dependence group, uncertainty and provenance. The evidence assessor consumes the canonical owner findings; AL-625 does not repeat cryptographic checks, sensor calibration or state estimation.

### 4.6 No-action and no-monitor semantics

A predicate may be unmonitorable or only periodically reviewable. The assessment must record the limitation, alternative evidence, review cadence if owner-defined, affected claim and residual uncertainty. No monitor, no data, no alarm or no detected breach never implies validity. AL-625 does not create a new response state machine or decide a protective action.

## 5. Assessment lifecycle

1. Discover the canonical assumption and source revision.
2. Establish authoring authority, claim dependencies and context.
3. Preserve exact wording and decompose only for assessment.
4. Define atomic predicate semantics and temporal horizon.
5. Resolve original justification and evidence basis.
6. Determine monitorability and permissible evidence channels.
7. Bind owner-native observations and source quality.
8. Evaluate evidence fitness, uncertainty and time coverage.
9. Detect conflicts, common causes and observation failures.
10. Classify atomic predicate status.
11. Compose parent assumption status under explicit logic.
12. Trace affected claims, requirements and evidence.
13. Route findings to responsible owners and reviewers.
14. Preserve status history and invalidation triggers.
15. Publish scoped read-only handoff to AL-087, AL-623, AL-624 and relevant owners.

The lifecycle is an assessment workflow inside the unified cognitive runtime, not a second autonomous agent, controller or safety management system.

## 6. Consequence semantics

- A violated assumption may undermine the dependent inference, claim or evidence applicability; AL-087 decides the argument consequence.
- An unknown assumption limits the conclusion to UNKNOWN or REVIEW_REQUIRED; it is not a neutral pass.
- A stale assumption requires revalidation under owner-defined lifecycle rules.
- A conflicted assumption remains unresolved until the canonical owner or competent reviewer addresses the conflict.
- An out-of-scope context cannot inherit a conclusion from a different operating envelope.
- A non-monitorable assumption remains visible with alternative evidence and explicit limitations.
- A positive status does not issue a permit, authorize an action or accept risk.
- A finding may be important without proving a hazardous state; hazard detection and protective response remain with their designated owners.

## 7. Context, temporal and evidence boundaries

Assumption status is specific to one system subject, deployment/configuration epoch, operational context, intended use, lifecycle phase and time interval. Conditions may be instantaneous, continuous, periodic, cumulative, event-triggered, mission-phase-specific or dependent on another condition. Each status must identify which temporal model was used and where coverage is missing.

The following must remain separate:
- environmental context versus internal system state;
- actual condition versus estimate of condition;
- data absence versus condition absence;
- model prediction versus observation;
- maintenance record versus physical component condition;
- operator availability assumption versus proof of operator readiness;
- generic component failure data versus observed population behavior;
- intended operating procedure versus evidence that the procedure was followed;
- monitor health versus the truth of the monitored assumption;
- assurance argument validity versus physical safety.

## 8. Change and invalidation

AL-625 consumes change-impact and dependency results from AL-083/065 and evidence applicability from AL-071. It maps affected assumptions to their dependent claims and observations, but does not calculate the canonical change closure or issue requalification decisions.

Triggers may include system or software revisions, component replacement, calibration, supplier or process change, operating mode/environment transition, maintenance, incidents, new operational observations, changed regulations, altered human procedures, data schema changes, model updates, expired evidence or a changed assumption justification. The affected status becomes STALE, INVALIDATED or REVIEW_REQUIRED according to the canonical owner semantics. Historical findings remain immutable and visible.

## 9. Consumer contracts

- **AL-087:** receives assumption validity, scope, evidence, uncertainty, conflicts and affected claims; only AL-087 changes the assurance argument or confidence disposition.
- **AL-083/065:** supply change-impact and dependency closure; AL-625 does not replace them.
- **AL-071:** supplies evidence applicability/invalidation; AL-625 does not re-adjudicate evidence revocation.
- **AL-623:** supplies monitor identity and operating-envelope assurance; AL-625 does not assess the monitor implementation or operate it.
- **AL-624:** receives assumption-related limitations on requirement closure; AL-625 does not rewrite requirement findings.
- **AL-164:** supplies state estimates and observability/identifiability limitations; AL-625 does not estimate hidden state.
- **AL-070/130/145:** remain canonical for evidence grading, provenance and diagnostics.
- **AL-075/084/085/086:** retain authority, stakeholder, challenge and audit roles.

## 10. Security, safety, privacy and human oversight

AL-625 is read-only and does not connect to machinery, safety PLCs, actuators or production control networks. It cannot issue shutdown, fallback, mode-switch, permit, maintenance or operator commands. It does not silently notify external parties or alter canonical records. Validation uses synthetic fixtures and isolated traces only. Human and organizational assumptions require competent owner review; inferred behavioral attributes or sensitive personal data must not be fabricated or collected beyond the applicable lawful purpose.

## 11. Explicit non-goals

AL-625 does not create an assumption registry, context database, ODD ontology, evidence store, provenance graph, telemetry bus, monitor, sensor, alert engine, scheduler, safety controller, change manager, dependency graph, risk calculator, assurance-case engine, state estimator, memory, permission service or autonomous agent. It does not assign SIL/ASIL, calculate PFD/PFH, certify safety, prove an assumption universally true, accept residual risk or authorize operation.

## 12. Twenty-seven detailed procedures

### AL625.01 — Inventory canonical assumptions and implicit conditions

**Purpose:** Find every assumption supporting a safety claim, requirement, monitor assurance, model prediction, operational procedure or evidence interpretation.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Read AL-087 assumption/context/justification nodes and linked owner artifacts; discover implicit conditions only as candidates with source anchors and confidence limits. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Assumption Source Inventory (ASI). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** An inferred or ownerless assumption is CANDIDATE_UNCONFIRMED, never silently accepted. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** Every candidate has source, owner, exact revision and discovery method; implicitness remains visible. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.02 — Pin the assumption owner, identity and revision

**Purpose:** Determine who is authorized to define, justify, revise, accept or retire the assumption.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Resolve stable owner-native identity, revision, scope, authoring authority, lifecycle status and all referenced versions. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Canonical Assumption Anchor (CAA). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Missing owner, conflicting revisions or unapproved edits yield OWNER_UNRESOLVED. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** No assessment is detached from the canonical assumption and exact owner revision. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.03 — Decompose compound assumptions without changing their meaning

**Purpose:** Separate independent predicates, quantifiers, conjunctions, disjunctions, exceptions and mode-specific conditions.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Preserve logical structure and all source wording; record derivation rationale and parent-child links for every atomic predicate. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Atomic Assumption Set (AAS). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Hidden conjunct, ambiguous disjunction or missing boundary yields DECOMPOSITION_OPEN. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** Compound assumption status is derived from all mandatory atomic children. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.04 — Classify assumption domain and lifecycle origin

**Purpose:** Identify whether the assumption concerns environment, operation, system, component, data, model, human, organization, maintenance, resource, time, external service or normative context.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Assign multiple applicable domains where necessary; preserve whether assumption arose in design, verification, deployment, operation, maintenance or decommissioning. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Assumption Domain Profile (ADP). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Unknown or contested classification remains MULTI_DOMAIN/UNKNOWN. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** Classification informs evidence selection but never substitutes for verification. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.05 — Bind each assumption to the claims and decisions that depend on it

**Purpose:** Make the inferential role of the assumption explicit.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Resolve AL-087 claim, subclaim, strategy, evidence and risk-acceptance references; identify requirements, monitor assurance and operational decisions that consume it. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Assumption Dependency Binding (ADB). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Missing or circular dependency evidence yields DEPENDENCY_GAP. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** Every affected conclusion can be traced to the exact assumption revision. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.06 — Formalize the assumption predicate and truth conditions

**Purpose:** Determine what it means for the assumption to hold, fail or be indeterminate in its declared scope.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Preserve units, thresholds, operators, quantifiers, tolerances, duration, boundary equality, exceptions and UNKNOWN semantics from its owner. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Assumption Predicate Contract (APC). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Ambiguous or non-operational wording yields PREDICATE_UNRESOLVED. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** Predicate semantics are traceable to approved source text and justification. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.07 — Assess justification and original evidence basis

**Purpose:** Distinguish why an assumption was considered acceptable from direct evidence that it holds now.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Resolve original analysis, design evidence, expert judgment, standards, historical datasets, test results and limitations; classify predictive, generic, measured or inferred support. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Assumption Justification Profile (AJP). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Absent justification or stale source basis yields JUSTIFICATION_GAP. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** A justification is not runtime confirmation; evidence class remains explicit. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.08 — Determine whether the assumption is monitorable

**Purpose:** Establish whether the predicate can be observed directly, inferred, sampled, audited periodically or cannot be monitored with available evidence.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Assess observability, measurement feasibility, sampling cadence, latency, hidden variables, privacy, cost and acceptable blind spots using AL-164/AL-623 owner evidence. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Assumption Monitorability Assessment (AMA). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** UNMONITORABLE and PARTIALLY_MONITORABLE are explicit states, not passes. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** Unmonitorable assumptions retain alternative assurance, review and limitation requirements. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.09 — Bind assumption predicates to canonical observations

**Purpose:** Map every observable predicate variable to exact owner-native sensor, event, process record, model output or external source.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Resolve identity, revision, unit, timebase, acquisition path, quality, calibration, source dependencies and transformations from canonical owners. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Assumption Observation Binding (AOB). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Missing, stale, untrusted or ambiguous observation yields OBSERVATION_GAP. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** An observation is not accepted merely because its field name resembles the predicate. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.10 — Assess observation quality and measurement uncertainty

**Purpose:** Determine whether the available measurement is fit to evaluate the assumption predicate.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Consume source-native calibration, quality, uncertainty, missingness, range, saturation, clock and provenance findings; distinguish measurement error from actual condition change. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Observation Fitness Assessment (OFA). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Unbounded or unsuitable measurement uncertainty yields UNKNOWN/MEASUREMENT_UNFIT. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** No measurement is silently treated as exact, complete or independent. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.11 — Establish temporal validity and evaluation horizon

**Purpose:** Determine when an assumption must hold and how long a supporting observation remains relevant.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Model point-in-time, interval, continuous, periodic, event-triggered, cumulative and mission-phase predicates; preserve grace periods and expiry from owner specifications. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Assumption Temporal Contract (ATC). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Uncertain event order, stale observation or undefined horizon yields TEMPORAL_UNKNOWN. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** A past valid observation cannot establish current validity outside its authorized horizon. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.12 — Resolve thresholds, tolerances and persistence semantics

**Purpose:** Ensure the observed condition is compared with owner-defined boundaries correctly.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Check equality, hysteresis, debounce, duration, aggregation, rate-of-change, seasonal range and recovery persistence only where explicitly specified by the owner. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Boundary Semantics Record (BSR). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Missing boundary semantics or unsupported tolerance yields BOUNDARY_UNRESOLVED. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** Boundary values are not invented or adjusted by the assessment. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.13 — Detect contradictory and competing evidence

**Purpose:** Reconcile observations that disagree about the same assumption, interval and scope.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Compare source identity, independence, method, coverage, time, uncertainty and transformations; preserve each incompatible result and explain why it cannot be collapsed. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Assumption Evidence Conflict Set (AECS). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Unresolved contradiction yields CONFLICTED/UNKNOWN. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** Conflict is not erased by averaging, selecting the newest record without justification or counting correlated sources twice. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.14 — Classify the current assumption validity state

**Purpose:** Assign a scoped status that distinguishes support, risk, violation, ignorance and inapplicability.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Apply APC, observation fitness, temporal contract, source validity and owner disposition; retain per-atomic-predicate states and transition rationale. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Assumption Validity Assessment (AVA). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Missing evidence is UNKNOWN; expired evidence is STALE; out-of-scope is not PASS. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** SUPPORTED_WITHIN_SCOPE is bounded evidence support, not proof of universal truth. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.15 — Compose dependent and compound assumption states

**Purpose:** Determine how atomic assumptions combine when a claim depends on several conditions.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Apply owner-approved logical dependencies, conjunctions, disjunctions, conditional antecedents, exceptions and temporal ordering; retain alternative branches. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Assumption Composition Assessment (ACA). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Unknown mandatory conjunct prevents a positive parent state; invalid branch semantics remain unresolved. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** Composition follows explicit logic, not optimistic aggregation. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.16 — Identify interactions, shared causes and correlated observations

**Purpose:** Find assumptions whose apparent independent support shares one source, failure mode, organization, model or environmental driver.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Consume AL-235 and AL-623 common-cause findings and AL-130 provenance; identify shared sensor, clock, supplier, operator, process, model and data pipeline dependencies. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Assumption Correlation Profile (ACP). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Unknown common cause remains an unresolved dependency, not an independence claim. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** One shared source cannot be counted as several independent confirmations. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.17 — Separate assumption violation from observation-system failure

**Purpose:** Determine whether the condition failed or the ability to observe it failed.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Compare predicate evidence with sensor health, communication, missingness, calibration, monitor integrity and source availability; preserve both possible explanations when unresolved. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Assumption-vs-Observation Failure Classification (AOFC). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Observation failure yields UNKNOWN/UNOBSERVABLE unless independent evidence resolves the condition. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** Loss of visibility never becomes evidence that the assumption still holds. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.18 — Propagate uncertainty without collapsing distinct unknowns

**Purpose:** Represent uncertainty about the condition, observation, model, time, scope and inference separately.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Retain intervals, distributions, bounds, qualitative uncertainty, missingness and non-identifiability from canonical owners; expose sensitivity to each assumption. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Assumption Uncertainty Profile (AUP). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Unbounded uncertainty or invalid model assumptions yields UNKNOWN/REVIEW_REQUIRED. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** No false precision, confidence inflation or conversion of absence into a probability. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.19 — Assess consequence of assumption loss for dependent claims

**Purpose:** Determine which claims, requirements, evidence items and operational decisions become unsupported if the assumption is false or unknown.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Traverse canonical dependency links from AL-087 and AL-065; relate affected ACOs from AL-624 and monitor assurance findings from AL-623. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Assumption Loss Impact Map (ALIM). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Incomplete dependency closure yields IMPACT_INCOMPLETE. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** The assessment reports possible argument damage; canonical owners decide resulting status and action. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.20 — Route review and response to the responsible owners

**Purpose:** Identify who must review a violated, at-risk, unknown or conflicted assumption.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Resolve authority, responsibility, notification and review path from AL-075, AL-084, AL-085, AL-086 and relevant domain owners. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Assumption Review Routing (ARR). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** No competent owner or valid route yields HUMAN_REVIEW_REQUIRED and remains open. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** AL-625 only recommends owner routing; the responsible authority decides. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.21 — Preserve lifecycle history and status transitions

**Purpose:** Ensure every validity change remains auditable and cannot overwrite earlier knowledge.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Bind observations, source revisions, assessment versions, transition causes, reviewer decisions, corrections, expiry and provenance through AL-072/130/074. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Assumption Validity History Reference (AVHR). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Missing provenance or retrospective rewrite yields HISTORY_INCOMPLETE. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** Every status change is append-only in its canonical owner; prior states remain visible. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.22 — Assess monitoring coverage and observation cadence sufficiency

**Purpose:** Determine whether existing monitoring can detect relevant assumption changes early enough for its declared purpose.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Compare predicate dynamics, hazard/claim sensitivity, sampling interval, detection latency, observation gaps and maintenance cadence using owner-approved criteria. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Assumption Monitoring Coverage Assessment (AMCA). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Coverage gaps or inadequate detection latency yield MONITORING_INSUFFICIENT. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** No claim of continuous monitoring when observation is periodic or event-limited. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.23 — Reconcile operating context and ODD evidence across owners

**Purpose:** Check whether current environment and operating conditions remain inside the exact assumptions used by the relevant safety claims.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Consume operating envelope, environment, mode, mission and context evidence from AL-623, AL-164, AL-223 and canonical operational owners; distinguish context description from live observation. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Operational Context Reconciliation (OCR). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Unknown context variable or boundary crossing yields UNKNOWN/OUT_OF_SCOPE as applicable. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** Context applicability is determined per predicate and time interval, not by broad location or product label. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.24 — Compare operational experience with design-time assumptions

**Purpose:** Identify systematic divergence between the evidence used during design and the actual observed lifecycle behavior.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Compare baseline assumptions, generic failure/behavior models, test evidence and operational observations; preserve population, exposure, censoring, selection and survivorship limitations. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Design-to-Operation Assumption Drift Report (DOADR). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Insufficient exposure, changed population or confounding yields INCONCLUSIVE. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** Observed data does not automatically replace design assumptions without owner review. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.25 — Handle unobservable, rare-event and adversarial assumptions

**Purpose:** Prevent apparent absence of violations from being treated as confirmation when observation has low coverage or relevant events are rare.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Classify unobservable, weakly observable, low-frequency, adversarially manipulated and human/process assumptions; require explicit alternative evidence or residual limitation. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Assumption Blind-Spot Register Projection (ABSRP). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** No observations with inadequate exposure yields UNKNOWN/INSUFFICIENT_EXPOSURE. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** Absence of detected violations is not evidence of absence when detection power is inadequate. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.26 — Reassess validity after change, incident, maintenance and context transition

**Purpose:** Identify which assumption assessments must be refreshed when source conditions change.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Consume AL-083/065 change impact, AL-071 applicability, AL-623 lifecycle triggers, AL-624 invalidation maps and incident/maintenance evidence from canonical owners. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Assumption Revalidation Trigger Map (ARTM). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Unclassified material change or unresolved incident yields REVALIDATION_REQUIRED. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** No status survives a material trigger by default; revalidation scope follows canonical dependency links. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL625.27 — Publish scoped assumption validity handoff and lifecycle restrictions

**Purpose:** Provide AL-087 and relevant owners with a coherent, inspectable view of current assumption status.

**Inputs:** Canonical AL-087 assumption, justification, context, claim and defeater references; AL-083/065 change and dependency findings; AL-071 evidence applicability/invalidation; AL-623 monitor identity, operating-envelope and observation assurance; AL-624 requirement closure findings; AL-164 state estimates and observability/identifiability limits; AL-114/115/223 source-native observations; AL-070 evidence assessment; AL-130 provenance; AL-145 diagnostics; AL-072 trace; AL-074 memory references; AL-075 authority and owner routing; AL-084/085/086 participant, challenge and audit records where relevant.

**Operations:** Emit exact canonical anchors, atomic predicates, observation fitness, time/scope, status, conflicts, affected claims, owner routing, expiry and invalidation triggers. Preserve exact owner identity, revision, source text, logical structure, temporal scope, provenance, uncertainty, dependence group and declared applicability. Keep source fact, inference, assumption, justification, prediction and owner judgment as distinct epistemic categories. Never convert a missing value, missing alert, absent event or unobservable condition into confirmation.

**Output:** Runtime Assumption Validity Handoff (RAVH). The output is a read-only assessment projection with source anchors, status rationale, evidence fitness, uncertainty, conflict, dependency impact, owner routing, validity interval and expiry. It cannot modify the canonical assumption or trigger a physical/system response.

**Failure and recovery:** Stale, incomplete or conflicted handoff remains restricted and cannot support an unrestricted claim. Preserve competing explanations and the prior known status. Route the issue to the canonical owner or competent reviewer; reassess only after a new owner-native source revision or evidence item is available. Do not substitute an adjacent assumption, different operating context or newer but semantically unrelated observation.

**Verification obligation:** Consumers must use status only within declared subject, interval, evidence class and owner disposition. Test positive and adversarial cases including stale revisions, implicit assumptions, hidden conjuncts, missing observation, failed sensor, model uncertainty, contradictory sources, shared causes, rare events, temporal gaps, context transition, invalidation and incorrect consumer interpretation. Scenario status remains NOT_STARTED until executed and independently recorded.

## 13. Maturity and acceptance

L1 documentary architecture only. Structural acceptance requires 27 detailed procedures with all six mandatory sections, 260 unique invariants, 26 read-only projections, 104 validation scenarios, ten research sources and README/source-index registration. No executable assumption monitor, SQL migration, live telemetry, runtime integration, sensor deployment, physical actuation, hazard detection, risk calculation, formal proof, statistical validation, certification, benchmark, CI or GitHub Actions run is included. All 104 scenarios remain NOT_STARTED.

## 14. Research interpretation and limits

The Safety Condition Monitoring System literature explicitly treats assumptions underlying a safety argument as lifecycle conditions and distinguishes them from hazardous-state monitoring. This is the closest conceptual foundation for AL-625. AL-625 intentionally does not copy its event bus, monitoring repository, state recognizers or alert infrastructure: those would duplicate runtime/event/monitor owners in IThink.

Safety contracts and dynamic safety-case research add the need to compare design-time expectations with operational observations and to propagate material deviations into the assurance argument. Their quantitative failure-rate calculations are domain- and model-dependent. AL-625 preserves observed-vs-generic differences and delegates statistical reliability assessment to competent canonical methods.

Dynamic safety-case research motivates connecting runtime observations to the validity of the assurance argument. It does not establish that automatic status updates are always safe or that a dynamic case is automatically correct. AL-625 therefore publishes bounded findings and leaves claim updates, response and risk acceptance with canonical owners.
