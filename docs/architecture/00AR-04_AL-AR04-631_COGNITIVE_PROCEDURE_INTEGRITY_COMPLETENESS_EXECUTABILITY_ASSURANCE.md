# AL-AR04-631 — Cognitive Procedure Integrity, Completeness and Executability Assurance

**Maturity:** L1 — documentary architecture specification. No implementation, execution, proof completion or certification is claimed.  
**Status:** proposed specification on a draft branch.  
**Architectural class:** read-only, artifact-centered integrity assessment.  
**Predecessor:** AL-AR04-630 — Cross-Owner Contract Composition and End-to-End Guarantee Derivation.

## 1. Purpose

AL-631 defines a repeatable assessment protocol for determining whether a cognitive procedure specification is internally coherent, sufficiently complete to be executed, explicit about its states and transitions, and bounded by evidence and applicability conditions. The assessed object may be a core cognitive algorithm, a functional skill, a domain procedure, a learning procedure, a planning protocol or a human-readable operational recipe.

The protocol addresses a specific gap: a procedure may have individually plausible statements and formally composed interfaces while still being impossible to execute reliably because it omits a precondition, leaves a branch undefined, contains unreachable states, lacks a stopping condition, violates an invariant during recovery, or claims more than its evidence supports.

AL-631 assesses the specification as written. It does not repair it, revise beliefs, generate a new procedure, execute effects, or decide that a disputed proposition is true.

## 2. Architectural ownership and non-duplication

IThink remains one cognitive identity, one shared working state, one logical long-term memory and one accountable executive control system. AL-631 is a callable assessment procedure within that system, not an independent reviewer mind, agent, verifier service or autonomous authority.

Canonical owners retain their responsibilities:

- **AL-442:** inference forms, argumentation and reasoning semantics.
- **AL-443:** belief revision, truth maintenance, assumption contexts and dependency-directed reconsideration.
- **AL-599:** formal artifact integrity, proof provenance, checker binding and formal-evidence admission.
- **AL-600:** knowledge revision coordination, dependency impact and historical consistency preservation.
- **AL-602:** verification receipt semantics.
- **AL-626:** producer–verifier separation and independence dimensions.
- **AL-627:** cross-owner revision publication and recovery.
- **AL-629:** causal lineage propagation and dependency-closed visibility.
- **AL-630:** composition of owner contracts and end-to-end guarantee derivation.
- **AL-065/083/600:** canonical change-impact and dependency-closure responsibilities.
- **AL-071/075/087:** evidence applicability, authority boundaries and assurance-case governance.

AL-631 consumes canonical artifacts, findings and receipts from these owners. It may construct temporary assessment-local representations of control flow, state transitions, term occurrences and dependency references. Those representations are disposable working products of one assessment; they are not new canonical registries, stores, graphs, truth-maintenance systems, proof engines or global dependency authorities.

## 3. Assessment object and semantic boundary

An assessment target is an immutable reference to one procedure specification and its declared context. The target may include linked contracts, schemas, definitions, examples, implementation mappings and evidence, but every linked artifact is separately version-pinned.

The assessment distinguishes:

1. **Source statement:** exact text or structured statement in the artifact.
2. **Assessment unit:** temporary typed representation of one claim, condition, operation, state, transition, output, restriction or evidence reference.
3. **Interpretation:** one explicit reading of a source statement, with provenance and uncertainty.
4. **Finding:** a bounded observation about a specific source span and assessment unit.
5. **Counterexample:** a concrete admissible input/state/path demonstrating that a claimed property does not hold under the declared semantics.
6. **Unresolved obligation:** a question that cannot be settled with available definitions, evidence, authority or analysis.
7. **Assessment disposition:** a scope-bounded summary; never a truth oracle or execution permit.

The source is never rewritten during assessment. Ambiguity is recorded as ambiguity; competing interpretations remain separate until an authorized owner resolves them.

## 4. Finding and disposition semantics

Each finding has a stable assessment-local ID, exact target digest, source span, affected unit IDs, defect class, observed condition, required condition, evidence references, method, confidence/uncertainty, scope, owner routing, status and invalidation dependencies.

Finding statuses:
- **CONFIRMED_DEFECT:** a counterexample or direct contradiction is established under explicit semantics.
- **POTENTIAL_DEFECT:** a credible failure path exists, but one or more premises remain unresolved.
- **INCOMPLETE:** a required statement, branch, contract or evidence item is absent.
- **UNRESOLVED:** available material does not decide the issue.
- **NOT_APPLICABLE:** the obligation is excluded with a justified scope rationale.
- **NO_DEFECT_FOUND_WITHIN_SCOPE:** the specified inspection found no defect in the checked slice; this is not a universal correctness claim.

Assessment dispositions:
- **INTEGRITY_BLOCKED:** at least one confirmed defect blocks the declared use.
- **INTEGRITY_CONDITIONAL:** unresolved or incomplete obligations restrict the permitted interpretation or use.
- **INTEGRITY_SUPPORTED_WITHIN_SCOPE:** checked obligations have admissible support and no blocking finding remains in the declared scope.
- **ASSESSMENT_INCOMPLETE:** required inputs, coverage or methods were unavailable.
- **NOT_ASSESSABLE:** identity, semantics or authority is too incomplete to begin a defensible assessment.

No disposition means that a procedure is globally correct, safe, scientifically true, implementation-conformant or authorized for effects.

## 5. Normative assessment invariants

1. Exact source identity and revision are pinned before semantic interpretation.
2. Every finding points to an exact source span and the assessment method that produced it.
3. The original source wording and structure remain recoverable.
4. Terms are interpreted only within declared definitions and contexts.
5. Types, units, dimensions, frames and temporal bases are not silently converted.
6. Every operation has explicit entry conditions and a defined completion or failure outcome.
7. Every decision branch has a predicate and a disposition for its complement, overlap and unknown case.
8. Reachability claims are relative to declared initial states, transitions and environment assumptions.
9. Termination is not inferred from the absence of an explicitly written infinite loop.
10. Invariants are checked for initiation and preservation over all applicable transitions.
11. Contradiction analysis aligns entity, time, context, modality, quantifier and scope before comparison.
12. Alternative interpretations and unresolved premises are preserved.
13. Causal claims are not inferred from temporal order or correlation alone.
14. Failure recovery is checked against the same invariants and authority constraints as nominal execution.
15. Lossy transformations declare what is lost and which downstream claims become unavailable.
16. Evidence strength and conclusion modality are not strengthened during assessment.
17. Human executability requires a paper walkthrough without hidden oral instructions.
18. Implementation correspondence requires exact version mapping and semantic comparison.
19. Changes invalidate only findings whose pinned dependencies are affected.
20. A clean partial assessment is never presented as proof of total correctness.

## 6. Inputs

- Canonical procedure identity, owner, revision, digest and status.
- Intended purpose, task classes, target users/executors and declared applicability envelope.
- Procedure source, definitions, referenced contracts, schemas, policies and interface specifications.
- Initial-state assumptions, preconditions, postconditions, invariants, state declarations and transition rules.
- Decision predicates, branch descriptions, loop/retry rules, timeout and termination semantics.
- Error taxonomy, failure handling, rollback/compensation and escalation contracts.
- Data types, units, coordinate frames, uncertainty and provenance semantics.
- Evidence, examples, test designs, proof artifacts, checker receipts and implementation mappings.
- Canonical dependency/change-impact references and owner-issued validity receipts.
- Assessment profile: required dimensions, depth, resource limits, acceptable incompleteness and intended use.

Missing inputs are recorded as missing; the assessor must not fabricate defaults.

## 7. Outputs

The assessment returns:
- pinned target manifest and assessment scope;
- source-span-preserving semantic-unit inventory;
- term/type/contract resolution report;
- control-flow and state-transition assessment;
- precondition/postcondition and invariant findings;
- contradiction, assumption and causal-order findings;
- termination, temporal/resource and environment findings;
- failure/recovery and information-preservation findings;
- evidence/applicability/implementation correspondence findings;
- traceability and coverage report;
- confirmed counterexamples and unresolved obligations;
- owner-routing references;
- bounded disposition and consumer restrictions;
- reproducibility bundle with method versions and exact input digests.

Outputs are assessment artifacts, not modifications to canonical knowledge, procedure text, owner registries or runtime state.

## 8. Procedure catalogue

Each procedure below has an independent purpose, exact input focus, operational algorithm, output and failure/recovery behavior. Shared terminology does not make the procedures interchangeable.

### AL631.01 — Establish assessment baseline

**Purpose:** Freeze the exact procedure artifact, version, scope, intended executor and assessment question.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Resolve immutable artifact identity, declared baseline and assessment boundary; reject mutable aliases and mixed revisions; record unavailable baseline elements as unresolved. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.02 — Verify artifact identity and provenance

**Purpose:** Determine whether the assessed procedure is the exact artifact claimed by its owner.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Resolve canonical owner, stable ID, revision, digest, source lineage and supersession chain; compare references across manifest, index and body; preserve conflicting identities. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.03 — Extract semantic units without rewriting

**Purpose:** Produce a reviewable inventory of claims, conditions, actions, branches, states, outputs and restrictions without changing the source text.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Segment the source into typed assessment units while retaining exact source spans and parent-child links; record ambiguous segmentation instead of normalizing meaning. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.04 — Resolve terminology and definitions

**Purpose:** Detect undefined, overloaded, circular or context-shifting terms that alter procedure meaning.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Build a temporary assessment-local term map from canonical definitions; compare every occurrence with declared sense and scope; route conflicts to term owners without creating a terminology registry. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.05 — Check type and unit consistency

**Purpose:** Determine whether values, entities, events, states, units and coordinate frames are used compatibly.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Trace each value from declaration through transformation to use; compare type, dimension, unit, frame, cardinality, nullability and temporal basis; reject implicit conversion. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.06 — Check claim and requirement atomicity

**Purpose:** Determine whether a requirement or claim expresses one independently assessable obligation or conflates several.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Identify conjunctions, hidden alternatives, compound actors, mixed modalities and independent acceptance conditions; split only in the assessment representation and preserve source identity. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.07 — Check precondition completeness

**Purpose:** Identify all conditions required before each operation can lawfully and correctly begin.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** For each operation derive required input availability, state, authority, environment, validity and resource premises from its own semantics; compare them with explicit preconditions and mark inferred premises as unresolved. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.08 — Check postcondition precision

**Purpose:** Determine whether each operation defines an observable result and the exact conditions under which it is guaranteed.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Map every operation to output state, preserved facts, changed facts, uncertainty, side effects and completion status; reject vague outcomes without observable acceptance criteria. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.09 — Reconstruct control flow and branch coverage

**Purpose:** Determine whether every decision branch, alternative, default and exception path is explicitly represented.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Reconstruct directed control flow from source operations and conditions; enumerate branch predicates and their complements; identify missing, overlapping, contradictory and unreachable branches. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.10 — Assess state-transition reachability

**Purpose:** Determine whether declared states can be entered and exited through permitted transitions.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Construct an assessment-local transition relation from declared operations; evaluate reachability from admissible initial states and reachability of required terminal states; retain witness paths or counterexamples. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.11 — Assess termination and progress

**Purpose:** Determine whether loops, retries, waits and recursive calls have defensible stopping or progress conditions.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Inspect ranking/progress arguments, bounded retries, fairness assumptions, timeout semantics and stop conditions; distinguish termination proof, bounded termination, conditional progress and unknown. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.12 — Check invariant initiation and preservation

**Purpose:** Determine whether each declared invariant holds initially and remains true after every applicable transition.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** For each invariant test initial-state establishment, transition preservation, scope, owner and assumptions; identify the first transition that can violate it; do not silently strengthen the invariant. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.13 — Classify internal contradictions

**Purpose:** Identify incompatible claims within one procedure or across its explicitly declared local sections.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Compare predicates only after aligning entity, time, context, modality, quantifier and scope; classify true contradiction separately from different contexts, uncertainty, revision history and underspecification. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.14 — Trace assumption dependencies

**Purpose:** Determine which assumptions support each operation, invariant, branch and conclusion.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Trace declared and inferred assumptions to dependent units; verify authority, scope, validity and support references; identify orphan assumptions and unsupported dependency chains without revising beliefs. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.15 — Check causal and ordering claims

**Purpose:** Determine whether stated order and causal dependencies are justified by the procedure's own premises.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Separate temporal precedence, correlation, causal claim and intervention claim; inspect required predecessor conditions, concurrency and ordering guarantees; flag causal edges without evidence or mechanism. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.16 — Check temporal and resource feasibility

**Purpose:** Determine whether declared deadlines, waits, capacities and budgets are mutually feasible.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Compose local time and resource constraints using explicit units, clock domains, concurrency and contention; calculate only where semantics are complete; otherwise preserve an open feasibility obligation. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.17 — Check nondeterminism and environment closure

**Purpose:** Determine whether the procedure accounts for external inputs and permitted nondeterministic outcomes.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Enumerate environmental actors, events, input ranges and nondeterministic choices; compare them with declared boundary and branches; expose omitted cases without inventing environmental behavior. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.18 — Check failure and recovery completeness

**Purpose:** Determine whether each failure mode has an observable detection, safe disposition and recoverable path where recovery is claimed.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** For every operation identify failure trigger, detection evidence, immediate state, containment, retry/rollback/compensation rule, terminal disposition and escalation owner; verify recovery does not violate prior invariants. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.19 — Check information preservation across transformations

**Purpose:** Determine whether each transformation preserves information required by downstream operations and claims.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Compare source and destination semantics, precision, units, labels, provenance, uncertainty and loss model; identify irreversible transformations and downstream obligations that depend on discarded information. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.20 — Check side effects and authority boundaries

**Purpose:** Determine whether operations that affect external state are explicitly distinguished from read-only reasoning.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Classify every operation by effect class; trace authority, consent, target, preconditions, idempotency, reversibility and outcome evidence; never authorize or execute an effect. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.21 — Check evidence and uncertainty semantics

**Purpose:** Determine whether confidence, evidence strength and conclusion modality are preserved throughout the procedure.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Bind each evidentiary claim to source, method, population, scope, independence, freshness and uncertainty; compare conclusion strength with admissible premises; do not convert absence of evidence into evidence of absence. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.22 — Check context and applicability envelope

**Purpose:** Determine where the procedure is valid and which context changes invalidate that applicability.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Extract domain, actor, environment, operating conditions, exclusions, assumptions, lifecycle and validity interval; compare intended use to declared envelope and record unbounded context dimensions. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.23 — Assess human/manual executability

**Purpose:** Determine whether a competent human can execute the documented algorithm without oral explanation or hidden knowledge.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Perform a paper-walkthrough using only referenced artifacts; record every ambiguous instruction, missing datum, unobservable test, implicit choice and dead end; preserve the exact step where execution stops. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.24 — Assess implementation correspondence

**Purpose:** Determine whether an implementation claims to realize the same procedure and whether semantic differences are visible.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Compare source procedure, implementation revision, data model, branch behavior, failure semantics and tests; map each source operation to implementation evidence; do not infer conformance from names or passing examples. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.25 — Assess change impact and stale assessments

**Purpose:** Determine which findings become invalid when a procedure, dependency, definition or environment changes.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Compare pinned and current revisions; use canonical dependency/change-impact owners to identify affected findings; invalidate only dependent assessments and preserve unaffected findings with their original validity envelope. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.26 — Assess coverage and traceability closure

**Purpose:** Determine whether every normative statement is linked to an operation, verification obligation and evidence disposition.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Build assessment-local bidirectional traceability from purpose/claims to steps, branches, outputs, tests/evidence and findings; enumerate orphan requirements, untested operations and evidence without a target claim. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

### AL631.27 — Issue bounded integrity assessment

**Purpose:** Produce a challengeable, read-only disposition that distinguishes established defects from unknowns and unperformed checks.

**Inputs:** Pinned procedure artifact and source spans; declared scope; linked canonical definitions/contracts; assessment profile; relevant owner-native evidence and receipts.

**Operations:** Aggregate finding references without erasing their distinct statuses; report scope, artifact digest, method, coverage, counterexamples, unresolved obligations, limitations and owner routing; never edit or certify the assessed procedure. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** A typed finding set and procedure-specific assessment record, bound to the exact target revision.

**Failure and recovery:** If identity, semantics, source spans or required owner references cannot be resolved, stop only the affected obligation and mark it UNRESOLVED or NOT_ASSESSABLE. Preserve completed independent findings; request the missing canonical artifact or owner disposition. Never fill gaps by assumption.

**Verification obligation:** A second reader must be able to reproduce the finding from the same pinned source, assessment inputs and stated method; a counterexample must identify its initial conditions, transition path and violated property.

## 9. Assessment order and dependencies

The procedures are not a mandatory single linear pipeline. Identity and provenance are prerequisites for all semantic findings. Semantic-unit extraction precedes terminology, typing, flow and invariant assessment. Control-flow reconstruction precedes reachability and progress assessment. Failure/recovery analysis depends on operation and state identification. Final disposition depends on coverage, evidence admissibility and finding status.

The assessment may revisit a procedure when a previously unresolved definition becomes available. Every revisit creates a new assessment revision linked to the prior one; it does not overwrite historical findings. AL-443/600 own knowledge revision and history semantics; AL-627 owns cross-owner publication and recovery.

## 10. Read-only projections

The assessment may expose 26 read-only projections: (1) target identity; (2) provenance chain; (3) source-span inventory; (4) terminology occurrences; (5) typed-value flow; (6) atomic claim map; (7) precondition coverage; (8) postcondition observability; (9) branch inventory; (10) control-flow reachability; (11) termination obligations; (12) invariant initiation/preservation; (13) contradiction candidates; (14) assumption dependencies; (15) causal/order claims; (16) temporal/resource constraints; (17) environment boundary; (18) failure/recovery coverage; (19) information-loss map; (20) side-effect/authority boundary; (21) evidence/uncertainty map; (22) applicability envelope; (23) manual walkthrough record; (24) implementation correspondence; (25) change/coverage impact; (26) bounded integrity receipt.

Each projection is derived from canonical source artifacts and the current assessment record. It is not a new source of truth and must retain the exact references and restrictions of its inputs. The complete invariant catalogue and projection identifiers are defined in [AL-631 integrity invariants and projections](../experiments/631_AL631_PROCEDURE_INTEGRITY_INVARIANTS_AND_PROJECTIONS.md); the scenario-specific validation designs are in [EXP-631](../experiments/631_AL631_COGNITIVE_PROCEDURE_INTEGRITY_VALIDATION_PLAN.md).

## 11. Explicit non-goals

AL-631 does not create a second cognitive identity, verifier agent, global contradiction database, belief-revision operator, truth-maintenance system, canonical dependency graph, proof database, theorem prover, SMT solver, model checker, code generator, test runner, workflow engine, scheduler, action controller, authorization service or runtime monitor. It does not edit specifications, select which conflicting belief is true, decide stakeholder intent, invent missing environment behavior, authorize deployment or certify safety. It does not replace AL-442, AL-443, AL-599, AL-600, AL-602, AL-626, AL-629 or AL-630.

## 12. Maturity and acceptance gate

**Maturity: L1 documentary specification.** All planned EXP-631 scenarios remain NOT_STARTED until executed and reviewed. Document structure, invariant enumeration and scenario counts do not establish semantic correctness. Any future executable implementation requires separate authorization, explicit owner interfaces, bounded resource behavior, reproducible counterexamples, independent evidence admission and a safe failure mode. No CI, GitHub Actions, database migration, runtime integration or automatic specification repair is included in this stage.
