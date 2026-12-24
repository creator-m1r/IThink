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

**Inputs:** Canonical owner declaration; stable procedure ID; revision and digest; status; intended-use profile; assessment timestamp and baseline policy.

**Operations:** Resolve immutable artifact identity, declared baseline and assessment boundary; reject mutable aliases and mixed revisions; record unavailable baseline elements as unresolved. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Pinned target manifest with canonical identity, exact digest, baseline decision and explicit list of unresolved identity references.

**Failure and recovery:** Stop semantic assessment when the target cannot be pinned; preserve conflicting aliases and request canonical owner resolution.

**Verification obligation:** Recompute the digest from the exact retrieved bytes and demonstrate that every subsequent finding references this same baseline.

### AL631.02 — Verify artifact identity and provenance

**Purpose:** Determine whether the assessed procedure is the exact artifact claimed by its owner.

**Inputs:** Pinned target manifest; source artifact; repository/index entries; parent/derived revision links; owner provenance receipts.

**Operations:** Resolve canonical owner, stable ID, revision, digest, source lineage and supersession chain; compare references across manifest, index and body; preserve conflicting identities. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Identity-and-lineage reconciliation table linking each source artifact, transformation and derived procedure revision.

**Failure and recovery:** Mark provenance incomplete when a parent or transformation is missing; do not reconstruct ancestry from naming similarity.

**Verification obligation:** A reviewer can follow every lineage edge to an immutable artifact and verify the referenced digest.

### AL631.03 — Extract semantic units without rewriting

**Purpose:** Produce a reviewable inventory of claims, conditions, actions, branches, states, outputs and restrictions without changing the source text.

**Inputs:** Immutable source bytes; document structure; headings, tables, code blocks and other source boundaries; parsing profile.

**Operations:** Segment the source into typed assessment units while retaining exact source spans and parent-child links; record ambiguous segmentation instead of normalizing meaning. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Semantic-unit inventory with source byte/line spans, unit type, structural parent and unresolved segmentation notes.

**Failure and recovery:** Preserve ambiguous spans as unclassified or multiply interpreted; do not rewrite punctuation, negation or grouping to force a parse.

**Verification obligation:** Reassemble the original source from retained spans and prove no source statement was silently dropped or normalized.

### AL631.04 — Resolve terminology and definitions

**Purpose:** Detect undefined, overloaded, circular or context-shifting terms that alter procedure meaning.

**Inputs:** Term occurrences; owner-declared glossaries and ontology definitions; context labels; versioned definition references.

**Operations:** Build a temporary assessment-local term map from canonical definitions; compare every occurrence with declared sense and scope; route conflicts to term owners without creating a terminology registry. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Occurrence-to-definition resolution table with sense, context, owner, revision and unresolved collisions.

**Failure and recovery:** If multiple canonical definitions remain applicable, keep all candidate readings and route the collision to the term owner.

**Verification obligation:** For every resolved occurrence, reproduce why its definition is valid in that exact context and version.

### AL631.05 — Check type and unit consistency

**Purpose:** Determine whether values, entities, events, states, units and coordinate frames are used compatibly.

**Inputs:** Producer/consumer schemas; declared primitive and domain types; units, dimensions, frames, nullability and conversion contracts.

**Operations:** Trace each value from declaration through transformation to use; compare type, dimension, unit, frame, cardinality, nullability and temporal basis; reject implicit conversion. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Typed data-flow table identifying compatible edges, explicit conversions and rejected or unknown uses.

**Failure and recovery:** Reject implicit coercion and preserve unknown types; mark incompatible dimensions or frames as blocking findings.

**Verification obligation:** Recheck each value's type and unit at declaration, transformation and use; validate every conversion against its declared contract.

### AL631.06 — Check claim and requirement atomicity

**Purpose:** Determine whether a requirement or claim expresses one independently assessable obligation or conflates several.

**Inputs:** Requirement and claim statements; conjunctions/disjunctions; actors; modalities; acceptance conditions; source structure.

**Operations:** Identify conjunctions, hidden alternatives, compound actors, mixed modalities and independent acceptance conditions; split only in the assessment representation and preserve source identity. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Atomicity assessment mapping each independently testable obligation to the original compound statement without changing source text.

**Failure and recovery:** If decomposition changes meaning or no unique decomposition exists, retain the original as compound and mark assessment unresolved.

**Verification obligation:** Show that each extracted obligation maps back to the exact source span and that recombination preserves the original meaning.

### AL631.07 — Check precondition completeness

**Purpose:** Identify all conditions required before each operation can lawfully and correctly begin.

**Inputs:** Operation definitions; data dependencies; state requirements; authority rules; environment and resource assumptions.

**Operations:** For each operation derive required input availability, state, authority, environment, validity and resource premises from its own semantics; compare them with explicit preconditions and mark inferred premises as unresolved. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Precondition matrix per operation, including explicit, inherited, inferred and missing premises with authority and validity.

**Failure and recovery:** A missing mandatory precondition blocks the affected operation; inferred premises cannot be promoted to explicit requirements.

**Verification obligation:** For each operation, trace every required premise to a source contract or report it as unsupported; no required input is left implicit.

### AL631.08 — Check postcondition precision

**Purpose:** Determine whether each operation defines an observable result and the exact conditions under which it is guaranteed.

**Inputs:** Operation semantics; declared outputs; state variables; completion/error statuses; observable acceptance criteria.

**Operations:** Map every operation to output state, preserved facts, changed facts, uncertainty, side effects and completion status; reject vague outcomes without observable acceptance criteria. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Postcondition record specifying returned values, state delta, preserved properties, side effects, uncertainty and completion semantics.

**Failure and recovery:** If the resulting state cannot be observed or completion is ambiguous, mark the operation incomplete rather than guessing its intended result.

**Verification obligation:** Execute a paper-level state comparison from pre-state to post-state and verify each promised output has an observable predicate.

### AL631.09 — Reconstruct control flow and branch coverage

**Purpose:** Determine whether every decision branch, alternative, default and exception path is explicitly represented.

**Inputs:** Decision predicates; branch labels; defaults; exception branches; unknown-input semantics; priority rules.

**Operations:** Reconstruct directed control flow from source operations and conditions; enumerate branch predicates and their complements; identify missing, overlapping, contradictory and unreachable branches. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Branch truth table with guard coverage, overlaps, complements, unknown cases and resulting operation IDs.

**Failure and recovery:** Overlapping conflicting guards or missing required branches produce blocking findings; unknown values cannot silently select default unless specified.

**Verification obligation:** Enumerate the predicate domain or declared partition and show each admissible case maps to exactly the specified disposition.

### AL631.10 — Assess state-transition reachability

**Purpose:** Determine whether declared states can be entered and exited through permitted transitions.

**Inputs:** Initial-state definitions; state catalogue; transition guards; transition effects; terminal-state requirements; environment model.

**Operations:** Construct an assessment-local transition relation from declared operations; evaluate reachability from admissible initial states and reachability of required terminal states; retain witness paths or counterexamples. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Reachability report containing reachable/unreachable states, witness paths, dead ends and assumptions that constrain the model.

**Failure and recovery:** Do not infer reachability when transition or environment semantics are incomplete; label bounded search separately from exhaustive analysis.

**Verification obligation:** Reproduce each witness path transition by transition and provide a reasoned unreachable-state result only under complete declared semantics.

### AL631.11 — Assess termination and progress

**Purpose:** Determine whether loops, retries, waits and recursive calls have defensible stopping or progress conditions.

**Inputs:** Loop and recursion definitions; retry policies; timeout events; fairness assumptions; progress measures; terminal conditions.

**Operations:** Inspect ranking/progress arguments, bounded retries, fairness assumptions, timeout semantics and stop conditions; distinguish termination proof, bounded termination, conditional progress and unknown. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Termination classification for each repetitive construct: proven, bounded, conditional-progress, nonterminating counterexample or unknown.

**Failure and recovery:** If no valid exit/progress argument exists, withhold termination claims and identify the unbounded path or missing premise.

**Verification obligation:** Check the proposed ranking measure decreases under every loop iteration or verify the exact bound and all exit conditions.

### AL631.12 — Check invariant initiation and preservation

**Purpose:** Determine whether each declared invariant holds initially and remains true after every applicable transition.

**Inputs:** Invariant statements; admissible initial states; transition relation; exception and recovery transitions; scope restrictions.

**Operations:** For each invariant test initial-state establishment, transition preservation, scope, owner and assumptions; identify the first transition that can violate it; do not silently strengthen the invariant. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Invariant assessment showing initiation, preservation by transition class, counterexample paths and uncovered transitions.

**Failure and recovery:** A failed initiation or preservation obligation is a confirmed defect under the model; incomplete transition coverage remains unresolved.

**Verification obligation:** For every applicable transition class, verify invariant preservation from a state satisfying the invariant; retain a concrete violating trace when false.

### AL631.13 — Classify internal contradictions

**Purpose:** Identify incompatible claims within one procedure or across its explicitly declared local sections.

**Inputs:** Candidate predicate pairs; entity identity; temporal intervals; contexts; modalities; quantifiers; source provenance.

**Operations:** Compare predicates only after aligning entity, time, context, modality, quantifier and scope; classify true contradiction separately from different contexts, uncertainty, revision history and underspecification. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Contradiction classification distinguishing logical conflict, apparent conflict, contextual difference, revision history and underspecification.

**Failure and recovery:** Do not label statements contradictory until identity, time, context, modality, quantifier and scope have been aligned.

**Verification obligation:** Provide a satisfying interpretation for apparent conflicts or a concrete unsatisfiable pair/model for confirmed contradiction.

### AL631.14 — Trace assumption dependencies

**Purpose:** Determine which assumptions support each operation, invariant, branch and conclusion.

**Inputs:** Assumption statements; canonical owner records; evidence references; validity windows; dependent operations and claims.

**Operations:** Trace declared and inferred assumptions to dependent units; verify authority, scope, validity and support references; identify orphan assumptions and unsupported dependency chains without revising beliefs. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Assumption-to-dependent-unit map with authority, scope, validity, support and unresolved discharge status.

**Failure and recovery:** Ownerless, expired, self-supporting or unsupported assumptions remain unresolved and block only their dependent claims.

**Verification obligation:** Trace every assumption to an authoritative source and every dependent conclusion back to the assumption without circular support.

### AL631.15 — Check causal and ordering claims

**Purpose:** Determine whether stated order and causal dependencies are justified by the procedure's own premises.

**Inputs:** Event/operation ordering; temporal relations; causal claims; mechanisms; interventions; concurrency semantics.

**Operations:** Separate temporal precedence, correlation, causal claim and intervention claim; inspect required predecessor conditions, concurrency and ordering guarantees; flag causal edges without evidence or mechanism. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Causal/order classification with separately typed precedence, correlation, causal and intervention edges.

**Failure and recovery:** Remove no source claims; downgrade unsupported causal interpretation to unresolved rather than converting it into mere sequence.

**Verification obligation:** For every causal edge, identify the mechanism/evidence and rule out that the conclusion rests only on temporal precedence.

### AL631.16 — Check temporal and resource feasibility

**Purpose:** Determine whether declared deadlines, waits, capacities and budgets are mutually feasible.

**Inputs:** Clock definitions; deadlines; duration bounds; resource capacities; concurrency; contention; allocation constraints.

**Operations:** Compose local time and resource constraints using explicit units, clock domains, concurrency and contention; calculate only where semantics are complete; otherwise preserve an open feasibility obligation. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Feasibility calculation or explicit unresolved bound, preserving clock domains, units, shared-resource accounting and assumptions.

**Failure and recovery:** Incompatible clocks/units or missing contention semantics block numeric conclusions; do not invent conversion factors or resource availability.

**Verification obligation:** Recompute each composed bound from the declared operands and show no shared resource is counted twice.

### AL631.17 — Check nondeterminism and environment closure

**Purpose:** Determine whether the procedure accounts for external inputs and permitted nondeterministic outcomes.

**Inputs:** Environment boundary; external actors/services; input domains; nondeterministic choices; event assumptions; residual risks.

**Operations:** Enumerate environmental actors, events, input ranges and nondeterministic choices; compare them with declared boundary and branches; expose omitted cases without inventing environmental behavior. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Environment inventory mapping each external influence to a declared model element or explicit residual obligation.

**Failure and recovery:** An omitted material actor, service or input class leaves the relevant guarantee incomplete; no default environment behavior is fabricated.

**Verification obligation:** Compare the model boundary against every external dependency referenced by operations and demonstrate coverage or a recorded residual.

### AL631.18 — Check failure and recovery completeness

**Purpose:** Determine whether each failure mode has an observable detection, safe disposition and recoverable path where recovery is claimed.

**Inputs:** Failure taxonomy; detection predicates; immediate state; retry/rollback/compensation contracts; idempotency; escalation authority.

**Operations:** For every operation identify failure trigger, detection evidence, immediate state, containment, retry/rollback/compensation rule, terminal disposition and escalation owner; verify recovery does not violate prior invariants. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Failure/recovery matrix connecting trigger, detection, containment, recovery action, terminal state and invariant checks.

**Failure and recovery:** If recovery repeats an unsafe effect, violates an invariant or has no terminal disposition, mark recovery defective; do not propose an automatic repair.

**Verification obligation:** Walk each failure path from trigger to terminal state and verify every recovery transition respects authority and invariants.

### AL631.19 — Check information preservation across transformations

**Purpose:** Determine whether each transformation preserves information required by downstream operations and claims.

**Inputs:** Source and destination representations; transformation function; precision; labels; uncertainty; provenance; downstream requirements.

**Operations:** Compare source and destination semantics, precision, units, labels, provenance, uncertainty and loss model; identify irreversible transformations and downstream obligations that depend on discarded information. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Transformation-loss ledger mapping preserved, changed and discarded information to downstream dependent claims.

**Failure and recovery:** If transformation semantics or loss bounds are unknown, dependent conclusions remain unresolved; do not assume losslessness.

**Verification obligation:** Compare each relevant field before and after transformation and verify every discarded property is excluded from downstream guarantees.

### AL631.20 — Check side effects and authority boundaries

**Purpose:** Determine whether operations that affect external state are explicitly distinguished from read-only reasoning.

**Inputs:** Operation list; effect classification; target identity; authority/consent references; idempotency; reversibility and outcome semantics.

**Operations:** Classify every operation by effect class; trace authority, consent, target, preconditions, idempotency, reversibility and outcome evidence; never authorize or execute an effect. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Side-effect register distinguishing read-only, internal-state mutation and external effect, with authority and reversibility constraints.

**Failure and recovery:** An unbound or out-of-scope effect is a blocking authority finding; AL-631 records but never grants permission.

**Verification obligation:** Verify every state-changing operation is classified and that no external effect is hidden inside a nominally read-only step.

### AL631.21 — Check evidence and uncertainty semantics

**Purpose:** Determine whether confidence, evidence strength and conclusion modality are preserved throughout the procedure.

**Inputs:** Evidence artifacts; source methods; populations; dates; dependence; uncertainty; claim predicates and modalities.

**Operations:** Bind each evidentiary claim to source, method, population, scope, independence, freshness and uncertainty; compare conclusion strength with admissible premises; do not convert absence of evidence into evidence of absence. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Evidence-to-claim matrix with admissibility references, uncertainty bounds, freshness and independence caveats.

**Failure and recovery:** Missing, correlated, stale or scope-mismatched evidence cannot support a stronger claim; absence remains distinct from negative evidence.

**Verification obligation:** Reconstruct each claim's evidence path and verify the conclusion's modality and scope do not exceed the supporting evidence.

### AL631.22 — Check context and applicability envelope

**Purpose:** Determine where the procedure is valid and which context changes invalidate that applicability.

**Inputs:** Declared domain; actors; environment; operating conditions; exclusions; lifecycle; validity interval; intended consumer use.

**Operations:** Extract domain, actor, environment, operating conditions, exclusions, assumptions, lifecycle and validity interval; compare intended use to declared envelope and record unbounded context dimensions. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Applicability profile and comparison result for the proposed use, including explicit out-of-envelope dimensions.

**Failure and recovery:** Out-of-envelope use is marked unsupported; missing context does not default to the most permissive profile.

**Verification obligation:** Compare each required operating condition with the intended-use context and show every restriction is carried to the consumer.

### AL631.23 — Assess human/manual executability

**Purpose:** Determine whether a competent human can execute the documented algorithm without oral explanation or hidden knowledge.

**Inputs:** Procedure text; referenced definitions and materials; executor profile; available instruments/data; expected task outcome.

**Operations:** Perform a paper-walkthrough using only referenced artifacts; record every ambiguous instruction, missing datum, unobservable test, implicit choice and dead end; preserve the exact step where execution stops. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Time-ordered paper walkthrough recording inputs, choices, observations, intermediate states, blockers and completion status.

**Failure and recovery:** A step requiring undocumented oral knowledge, unavailable data or unobservable choice blocks manual executability for that profile.

**Verification obligation:** A second competent reader can reproduce the walkthrough from the same artifacts and obtain the same branch choices or the same documented ambiguity.

### AL631.24 — Assess implementation correspondence

**Purpose:** Determine whether an implementation claims to realize the same procedure and whether semantic differences are visible.

**Inputs:** Pinned source procedure; implementation revision; interface/data models; tests; mappings; change history.

**Operations:** Compare source procedure, implementation revision, data model, branch behavior, failure semantics and tests; map each source operation to implementation evidence; do not infer conformance from names or passing examples. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Source-to-implementation correspondence matrix with matched, divergent, absent and unverified operations/branches.

**Failure and recovery:** A name match or passing nominal test cannot resolve missing semantic mapping; divergences remain explicit and block conformance claims.

**Verification obligation:** For each mapped operation, compare inputs, outputs, branches, state effects, failures and constraints across exact versions.

### AL631.25 — Assess change impact and stale assessments

**Purpose:** Determine which findings become invalid when a procedure, dependency, definition or environment changes.

**Inputs:** Prior assessment manifest; current source and dependency revisions; canonical change-impact references; finding dependency map.

**Operations:** Compare pinned and current revisions; use canonical dependency/change-impact owners to identify affected findings; invalidate only dependent assessments and preserve unaffected findings with their original validity envelope. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Finding invalidation set separating affected, unaffected and indeterminate findings with reasons and version references.

**Failure and recovery:** If dependency closure is incomplete, mark the potentially affected subset unresolved; never reuse an obsolete finding as current.

**Verification obligation:** Demonstrate the change path for every invalidated finding and prove that each retained finding's pinned inputs remain unchanged.

### AL631.26 — Assess coverage and traceability closure

**Purpose:** Determine whether every normative statement is linked to an operation, verification obligation and evidence disposition.

**Inputs:** Normative claims; operations; branches; verification obligations; evidence; consumer restrictions; source traceability.

**Operations:** Build assessment-local bidirectional traceability from purpose/claims to steps, branches, outputs, tests/evidence and findings; enumerate orphan requirements, untested operations and evidence without a target claim. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Bidirectional coverage matrix identifying orphan claims, uncovered operations, evidence without claims and missing consumer restrictions.

**Failure and recovery:** Any uncovered mandatory statement or operation blocks completeness; incomplete inventory is not reported as full coverage.

**Verification obligation:** Traverse claim-to-operation-to-evidence and reverse evidence-to-claim links; reconcile all items against the pinned source inventory.

### AL631.27 — Issue bounded integrity assessment

**Purpose:** Produce a challengeable, read-only disposition that distinguishes established defects from unknowns and unperformed checks.

**Inputs:** All findings; their statuses and source spans; coverage and method manifests; owner-routing references; consumer use request.

**Operations:** Aggregate finding references without erasing their distinct statuses; report scope, artifact digest, method, coverage, counterexamples, unresolved obligations, limitations and owner routing; never edit or certify the assessed procedure. Preserve every source span, input digest, interpretation and unresolved premise. Do not edit the assessed artifact or create a competing canonical owner.

**Output:** Bounded integrity receipt with disposition, scope, digest, coverage, unresolved obligations, limitations and challenge references.

**Failure and recovery:** Conflicting finding statuses, missing required coverage or unresolved identity blocks a supported disposition; preserve all underlying findings.

**Verification obligation:** An independent reviewer reconstructs the disposition from the receipt and linked findings without relying on assessor memory or hidden state.

## 8A. End-to-end derivation-chain integrity extension

The following procedures extend the original 27-procedure catalogue. They assess the lineage of final cognitive answer claims without introducing a second provenance store, evidence graph, causal graph, verifier or epistemic revision mechanism. All source, event, operation, correction, dependency and verification records remain owned by AL-050/130/182/183, AL-604/607, AL-610, AL-615, AL-629, AL-602, AL-626, AL-599 and AL-600/627 as applicable. AL-631 constructs only assessment-local read-only projections over those exact references.

A chain is not considered complete merely because a final sentence has a citation. The audit must establish (a) the exact source material, (b) that the relevant operation actually consumed it, (c) every material transformation and output, (d) preservation of scope and uncertainty, (e) all contributing and excluded branches, (f) the correction/retraction state, and (g) the exact final answer span. Provenance, causal consumption, evidentiary support, formal proof and verification receipt remain distinct relation types.

### AL631.28 — Bind final-answer claims to exact output spans

**Purpose:** Determine which independently meaningful claims, qualifications, citations, inferences and connective statements are present in the final cognitive answer.

**Inputs:** Exact answer artifact and revision; output byte/character spans; response structure; intended consumer and question; canonical claim/argument references; language and modality metadata.

**Operations:** Segment the answer into claim-bearing spans without rewriting text; preserve sentence, clause, table-cell, list-item and citation boundaries; bind each span to exact claim or mark it as generated connective, uncertainty disclosure, instruction or unsupported content; retain ambiguous multi-claim spans as unresolved rather than fabricating a one-to-one mapping.

**Output:** Answer-span inventory with stable assessment-local span IDs, exact source offsets, claim roles, proposition snapshots, modality, scope and unresolved binding status.

**Failure and recovery:** If the answer bytes, revision or span offsets cannot be pinned, stop downstream chain closure; if a span combines several propositions without safe segmentation, retain it as compound and mark its lineage unresolved.

**Verification obligation:** A reviewer can reconstruct every answer span from the pinned answer artifact and verify that no material assertion, qualification, limitation or citation-bearing segment was omitted from the inventory.

### AL631.29 — Bind source evidence and acquisition context

**Purpose:** Establish whether each cited or otherwise relied-upon source was actually available to the relevant cognitive operation and what exact source material it contributed.

**Inputs:** Answer-span inventory; AL-607 attribution/span receipts; AL-615 reasoning-input/context receipts; AL-050/130/182/183 canonical source and event provenance; exact source revisions, retrieved fragments, acquisition events and access constraints.

**Operations:** For each material answer span resolve only owner-issued source and acquisition references; compare the source revision and fragment actually retrieved with the fragment cited or relied upon; distinguish directly inspected sources from inherited citations, summaries, cached extracts and unvisited links; record unavailable payloads and access restrictions as gaps; never infer that a citation was read merely because it appears in the answer.

**Output:** Source-use binding table linking each answer span to exact source artifact, revision, fragment locator, acquisition/read event, responsible operation and source-role classification.

**Failure and recovery:** If the source payload or actual-use receipt is unavailable, classify the relation as CITED_NOT_CONFIRMED_READ, INHERITED_CITATION, SOURCE_UNAVAILABLE or UNKNOWN as appropriate; do not upgrade it to direct evidence.

**Verification obligation:** For every asserted direct-source use, reproduce a path from the exact acquisition/read event to the reasoning operation and from that operation to the answer span.

### AL631.30 — Reconstruct transformation and operation lineage

**Purpose:** Determine whether every material transformation between source input and derived answer fragment is represented by exact canonical operation references.

**Inputs:** Source-use bindings; AL-130/050/182/183 provenance and event references; AL-604 interchange envelopes; AL-607 derivation edges; AL-629 operation-causal context and handoff receipts; tool/model/code revisions and input/output artifact locators.

**Operations:** Traverse declared owner-native transformation references from source fragments through extraction, OCR, parsing, translation, summarization, calculation, retrieval, model/tool invocation, synthesis and formatting; for each edge pin actor/tool, version, operation ID, input refs, output refs, parameters, event order and receipt; classify descriptive provenance separately from causal consumption; do not create or persist a second graph.

**Output:** Assessment-local ordered transformation-path projection with canonical edge references, exact input/output artifact pins, operation versions, actor/tool identity, parameter references and explicit missing-edge frontier.

**Failure and recovery:** A missing edge, ambiguous actor, unresolved version, absent input binding or output that cannot be matched breaks the path at that exact boundary; do not bridge gaps by semantic similarity or timestamps alone.

**Verification obligation:** Remove or alter one declared transformation reference in a controlled fixture and verify that the affected answer span becomes partially traceable or broken rather than retaining false complete lineage.

### AL631.31 — Check intermediate derivation-step preservation

**Purpose:** Assess whether each intermediate operation preserves the source meaning and the declared semantics required by its downstream consumer.

**Inputs:** Ordered transformation-path projection; pinned input/output fragments; operation contract and typed input/output declarations; AL-615 actual-context receipts; AL-604 interchange constraints; AL-607 span/scope-delta findings; owner-native method and verification receipts.

**Operations:** For each operation compare declared inputs with the exact inputs actually consumed; compare outputs with the exact produced artifact; inspect polarity, modality, quantifiers, units, temporal scope, population, uncertainty, exclusions and provenance across the boundary; distinguish an operation contract from evidence that the operation was executed; never execute or re-evaluate the owner's operation.

**Output:** Step-preservation assessment containing per-edge input-use match, output identity, semantic delta, declared loss, scope delta, uncertainty delta, supporting owner receipt and unresolved obligations.

**Failure and recovery:** A mismatch between declared and consumed input, an unexplained output, or an unbounded semantic delta marks that edge BROKEN or UNRESOLVED; downstream claims inherit the gap and cannot be treated as supported by the original source.

**Verification obligation:** A reviewer can compare each edge's exact input and output snapshots and identify every preserved, changed, omitted or newly introduced proposition without relying on the producer's narrative.

### AL631.32 — Preserve branches, synthesis and aggregation lineage

**Purpose:** Determine whether answers combining several sources or reasoning paths preserve every contributing branch, dependency, disagreement and aggregation rule.

**Inputs:** Multiple transformation paths; AL-603 argument/premise/defeater references; AL-610 owner-native evidence dependency and independence projections; AL-520/566 evidence synthesis receipts; AL-630 composition references where applicable; aggregation method and version.

**Operations:** Enumerate all contributing and rejected branches; distinguish independent sources from duplicate, derivative, overlapping or correlated evidence using canonical owner findings; bind each synthesis statement to its exact contributing inputs and declared aggregation operation; preserve dissent, negative evidence, excluded branches, weights or nonnumeric combination rules, and unresolved dependencies; do not calculate a new global confidence or create a merged evidence graph.

**Output:** Branch-and-synthesis coverage projection mapping final claims to every contributing, conflicting, excluded and unresolved path, with aggregation method references and evidence-dependence caveats.

**Failure and recovery:** If a contributing branch, rejected alternative or dependence relation is missing, mark synthesis coverage incomplete; if an aggregation rule is absent or not applicable, do not infer an average, majority or consensus.

**Verification obligation:** Delete one contributing branch, duplicate one correlated source, and introduce one conflicting branch in separate fixtures; verify the projected answer support and limitations change in the corresponding scoped way.

### AL631.33 — Reconstruct error, correction, retraction and supersession history

**Purpose:** Ensure that known errors and subsequent corrections remain visible throughout the derivation chain and do not silently coexist as current support.

**Inputs:** Transformation-path projection; canonical owner correction/retraction/supersession events; AL-610 correction relation references; AL-600 revision-impact results; AL-627 publication/recovery receipts; AL-071 applicability/revocation references; prior and current answer revisions.

**Operations:** Resolve correction, retraction, dispute, supersession, revocation and invalidation events from their canonical owners; pin event sequence and affected source/derived revisions; trace each event to every descendant answer span using owner-native dependency closure; distinguish corrected source content from an operation that merely paraphrased the correction; preserve historical answers and identify which current claims require reassessment.

**Output:** Append-only correction-impact projection linking each correction event to affected source fragments, intermediate artifacts, derived claims, historical answer revisions and required owner-routed reassessment.

**Failure and recovery:** If the correction's affected-descendant set is incomplete, mark the downstream frontier IMPACT_UNKNOWN; do not erase the old path, silently replace historical wording or independently change epistemic status.

**Verification obligation:** Introduce a correction or retraction at an upstream source revision and verify that all dependent descendants are marked for reassessment while unrelated pinned branches remain historically intact.

### AL631.34 — Assess end-to-end derivation-chain closure

**Purpose:** Determine whether each material answer claim has a continuous, semantically admissible, revision-consistent path from its origin or declared non-source basis through every required intermediate operation.

**Inputs:** Answer-span inventory; source-use bindings; transformation-path projection; step-preservation findings; branch/synthesis coverage; correction-impact projection; AL-629 causal closure receipts; AL-610 dependence projections; AL-602 and AL-599 owner-native receipts where applicable.

**Operations:** For each claim enumerate all required path segments and exact revisions; check identity, source-use, causal consumption, transformation completeness, step preservation, branch coverage, correction freshness, owner receipts and access restrictions; classify each path COMPLETE_WITHIN_SCOPE, PARTIAL, BROKEN, STALE, CONFLICTED, ACCESS_BLOCKED or NOT_APPLICABLE; keep provenance, causality, evidence support and formal proof as separate relation types; do not infer truth from path closure.

**Output:** Claim-level derivation-closure assessment with path state, covered and uncovered segments, counterexample/missing-edge references, stale descendants, limitation frontier and conclusion ceiling.

**Failure and recovery:** Any mandatory missing segment, unresolved revision, unreviewed correction, hidden transformation or invalid owner receipt prevents COMPLETE_WITHIN_SCOPE; preserve the exact first broken boundary and downstream affected claims.

**Verification obligation:** A reviewer reconstructs the chain from the owner-native references alone and independently reproduces the same closure classification and first unresolved boundary.

### AL631.35 — Verify final-answer support coverage and issue traceability handoff

**Purpose:** Determine whether every material final-answer assertion is supported by an admissible, scope-matched derivation path or explicitly labeled as inference, uncertainty, limitation or unsupported content.

**Inputs:** Answer-span inventory; claim-level derivation-closure assessment; AL-602 owner-native verification receipts; AL-626 producer–verifier independence assessment; AL-599 formal-evidence admission receipts; AL-607 attribution findings; consumer purpose and disclosure constraints.

**Operations:** Compare every material answer span with its derivation-closure state and applicable owner receipts; verify that direct quotation, paraphrase, synthesis, inference, calculation and generated connective text are not conflated; check that conclusion modality and scope do not exceed the weakest required premise; attach exact limitations and unresolved frontier; produce only a read-only traceability handoff through existing receipt semantics.

**Output:** Answer traceability handoff with per-span support class, canonical source/operation references, closure status, owner receipts, correction state, scope limits, unresolved items and explicit non-claims.

**Failure and recovery:** If a material assertion lacks an admissible path or its support status is ambiguous, require qualification or mark it unsupported in the assessment; AL-631 does not rewrite the answer, promote a claim or authorize publication.

**Verification obligation:** An independent reviewer can move from each material answer span backward to its source and operation receipts, and from each included source/operation forward to the answer spans it actually supports.

## 8B. Cross-owner cognitive decision-process reconstruction assurance

This extension assesses whether a specific cognitive decision process can be reconstructed faithfully from existing owner-native records. It deliberately does not define another execution episode, decision record, cognitive event stream, claim trajectory, context assembler, candidate generator, planner, replay engine, learning loop or explanation store. AL-144 remains the authority for execution episodes, observed computation and decision provenance; AL-613 for claim-centric longitudinal trajectories and hypothesis/test history; AL-615 for actual reasoning-input binding; AL-619 for accountability question and account semantics; AL-600/443/435/627 for revision and owner decisions; AL-559/560/616/617 for working-state, cycle, handoff and recovery records; AL-588 for governed learning candidates. AL-631 consumes their exact references and receipts to assess cross-owner reconstruction completeness and fidelity.

The assessment must not claim access to private latent cognition that was never captured. It distinguishes (1) observed runtime events, (2) owner-recorded decision reasons, (3) reconstructed links supported by owner records, (4) assessor interpretations, (5) counterfactuals and (6) unknown history. It also distinguishes a recorded candidate set from an exhaustive set of all conceivable alternatives. A traceable account is not proof that the decision was optimal, correct or inevitable.

### AL631.36 — Pin the cognitive decision episode and reconstruction boundary

**Purpose:** Establish whether the requested reconstruction refers to one exact cognitive task/decision episode, a linked set of nested episodes, or a historical claim trajectory, without conflating those subjects.

**Inputs:** Requester question and intended-use profile; canonical AL-144 ExecutionEpisode and DecisionRecord references; AL-613 claim/revision trajectory anchors; AL-615 reasoning-input binding; AL-619 account/decision-episode scope; owner snapshot revisions and temporal cutoff.

**Operations:** Resolve the requested subject against owner-native episode, decision, claim and account identities; distinguish execution episode, decision point, claim trajectory, revision case and accountability account; pin exact revisions, parent/child relations, cutoff, purpose and access scope; record incompatible or unresolved subject mappings; do not mint a new canonical episode or join unrelated episodes by topic similarity.

**Output:** Pinned reconstruction target manifest with canonical subject references, owner revisions, declared episode boundaries, cutoff, purpose, nested/linked scope and unresolved identity mappings.

**Failure and recovery:** If no canonical decision/episode identity exists, classify the reconstruction as NOT_IDENTIFIABLE; if several possible episodes remain, preserve alternatives and prohibit a falsely unified narrative.

**Verification obligation:** An independent reviewer can resolve every included event to the exact canonical episode/decision/claim identity and reproduce the declared inclusion/exclusion boundary.

### AL631.37 — Assess task, question, goal and constraint formation traceability

**Purpose:** Determine whether the initiating request, interpreted question, operational goal, success conditions and constraints can be reconstructed from their actual owner records rather than inferred from the final outcome.

**Inputs:** Pinned reconstruction target; task/request identity and revision; AL-028/101 planning/task contracts where applicable; AL-144 episode and decision records; AL-619 question decomposition and account scope; AL-615 initial reasoning-input binding; goal/constraint owner references.

**Operations:** Compare the externally received request with the task interpretation and goal actually bound to the episode; resolve each transformation, clarification, narrowing, assumption and constraint through owner-native records; distinguish user-stated goals from system-inferred subgoals, policy constraints and execution prerequisites; preserve changes and unresolved intent; do not generate a replacement plan or infer original intent from the selected action.

**Output:** Task-to-decision framing assessment linking request spans, interpreted questions, goal/constraint revisions and episode start, with source references and unverified interpretation gaps.

**Failure and recovery:** Missing request payload, undocumented reinterpretation or unpinned goal revision yields FRAME_INCOMPLETE or INTENT_UNRESOLVED; no retrospective rationalization may fill the gap.

**Verification obligation:** A reviewer can trace every material goal and constraint to an explicit request, authorized policy or clearly labeled inference that existed before the decision point.

### AL631.38 — Reconcile actual reasoning context with episode event history

**Purpose:** Assess whether the information, memory, evidence, tool outputs and context actually available at each decision point match the corresponding AL-615 input bindings and AL-144 execution events.

**Inputs:** Pinned reconstruction target; AL-615 immutable input manifests and context cutoff receipts; AL-144 event/input/output references; AL-614 snapshot consistency metadata; AL-613 evidence-arrival/use events; late-arrival and interruption/resume receipts.

**Operations:** For each material decision point compare the exact input manifest with observed consumed inputs and event references; classify available-but-not-read, read-but-not-used, consumed, inherited, late-arriving, unavailable and access-blocked information; check snapshot and revision compatibility; preserve branch-specific contexts and cutoff differences; do not infer availability from publication time or causal influence from context presence.

**Output:** Decision-point context reconciliation table with exact input revisions, actual-use states, owner receipts, temporal availability and unresolved context drift boundaries.

**Failure and recovery:** A context/event mismatch, missing read receipt, mixed snapshot or unbounded late arrival marks the affected decision segment CONTEXT_UNRESOLVED; downstream explanation must retain the gap.

**Verification obligation:** A reviewer can independently identify what was available, what was actually consumed and what was not used at every assessed decision point without treating those categories as equivalent.

### AL631.39 — Assess hypothesis, candidate and alternative branch history

**Purpose:** Determine whether the recorded candidate set and competing reasoning branches are sufficiently complete to explain the decision without confusing generated possibilities, tested hypotheses and executable actions.

**Inputs:** AL-144 DecisionRecord candidate_actions, eligibility results and rejected-candidate reasons; AL-613 hypothesis formation, discriminating tests and alternative branches; AL-442 argument/premise/defeater references; AL-521 contradiction episodes; AL-615 branch-specific input manifests.

**Operations:** Resolve candidate and hypothesis identities, generation events, branch-specific premises, test status, defeaters, exclusions and termination reasons; distinguish a conceptual hypothesis from an executable candidate action; compare the declared candidate universe with the recorded evaluated set and coverage limits; preserve alternatives that were generated but not evaluated, evaluated but rejected, or unavailable; do not invent omitted candidates or require exhaustive imagination where no such contract exists.

**Output:** Branch-history assessment mapping generated, considered, tested, eligible, rejected, deferred and unresolved alternatives to their exact owner records, contexts and decision points.

**Failure and recovery:** Unknown candidate-set completeness yields CANDIDATE_COVERAGE_UNKNOWN; missing branch premises or silent exclusion yields BRANCH_HISTORY_INCOMPLETE rather than a guessed explanation.

**Verification obligation:** A reviewer can reproduce the status and reason for every recorded alternative and can see which alternatives were never generated, never evaluated or have unknown status.

### AL631.40 — Verify decision evaluation and selection trace fidelity

**Purpose:** Determine whether the selected decision can be explained from the actual recorded evaluations, objective/constraint semantics, selection rule and authority rather than a post-hoc story.

**Inputs:** AL-144 DecisionBasis and DecisionRecord; exact candidate evaluation artifacts; objective vector and constraints; policy/selection-rule revision; tie-break and authorization references; AL-615 actual context; AL-626 independence findings where an independent evaluation is claimed.

**Operations:** Compare the recorded candidate set and evaluation values with the selected action and declared selection rule; verify objective dimensions, hard constraints, eligibility filters, tie-breaks, uncertainty and policy revision; distinguish factual inputs from normative reasons and authority; identify missing or changed evaluation data; do not recompute the decision or claim that a plausible rationale was the actual cause.

**Output:** Decision-selection fidelity assessment containing exact candidate/evaluation references, rule and policy versions, factual/normative partition, authorization evidence and the first unsupported selection step.

**Failure and recovery:** Incomplete candidate set, absent selection rule, inconsistent evaluation snapshot or missing authority produces PARTIAL_DECISION_TRACE or SELECTION_BASIS_UNRESOLVED; the final selection is not retrospectively justified.

**Verification obligation:** A reviewer can follow the recorded decision procedure from its actual candidate evaluations to the selected action and distinguish recorded selection logic from any later independent critique.

### AL631.41 — Assess interruption, branch resumption and cognitive state continuity

**Purpose:** Determine whether a multi-step reasoning episode that pauses, branches, retries or resumes preserves the exact working state and input context required for continuity.

**Inputs:** AL-144 parent/child episodes and event sequence; AL-615 interruption/resume and branch binding receipts; AL-559 Working State references; AL-560 cycle/checkpoint references; AL-616 handoff semantics; AL-617 recovery reconciliation; owner version and snapshot metadata.

**Operations:** Compare pre-interruption and resumed state references, active goals, completed/pending operations, branch identity, context manifest, memory/input revisions and outstanding obligations; identify duplicate, skipped, reordered or superseded operations; distinguish a valid continuation from a new episode or replay; do not restore, mutate or schedule runtime state.

**Output:** Continuity assessment with interruption boundaries, resumed episode mapping, preserved and changed state dimensions, branch lineage, duplicate/omitted work and unresolved recovery obligations.

**Failure and recovery:** Missing checkpoint, incompatible context revision, ambiguous branch identity or unknown partial effects yields RESUME_CONTINUITY_UNPROVEN; no continuity is inferred from matching task labels alone.

**Verification obligation:** A reviewer can reconstruct the exact state and obligations carried across every interruption and determine whether the resumed work continued the same branch or began a new one.

### AL631.42 — Trace outcome feedback and owner-routed reconsideration

**Purpose:** Assess whether observed outcomes, errors, failed predictions and new evidence were linked to the relevant prior decision and routed to the canonical owners for reconsideration where required.

**Inputs:** AL-144 decision and execution outcome references; AL-613 hypothesis/test and claim trajectory events; AL-600 revision coordination cases; AL-443 belief-revision and AL-435 epistemic decision receipts; AL-627 publication/recovery outcomes; AL-588 learning candidate evaluation; AL-521 contradiction findings.

**Operations:** Compare predicted and observed outcomes under the exact declared context; resolve error, surprise, counterexample, feedback and correction events; trace affected claims, assumptions, procedures and candidate skills through canonical dependency references; verify that reconsideration requests and owner acknowledgements exist where required; distinguish feedback receipt from accepted belief change, learned rule, published revision or runtime adaptation; do not update beliefs or promote skills.

**Output:** Outcome-feedback continuity assessment linking predictions, observations, discrepancy classifications, affected owner objects, routed reassessment requests and canonical owner decisions.

**Failure and recovery:** Missing outcome provenance, unresolved discrepancy, unacknowledged reassessment or unknown descendant impact yields FEEDBACK_LOOP_INCOMPLETE; no learning or correction is claimed without owner-issued evidence.

**Verification obligation:** A reviewer can trace each material prediction error or new observation to its canonical outcome record and determine whether it was ignored, assessed, rejected, accepted or left unresolved.

### AL631.43 — Audit process explanation against observed cognitive history

**Purpose:** Determine whether a human-readable account of how a decision was reached accurately distinguishes captured events, owner-recorded reasons, inferred links, retrospective interpretation and unknown history.

**Inputs:** All preceding AL631 decision-process assessment projections; AL-144 DecisionExplanation and captured execution trace; AL-613 explanation clauses and trajectory completeness vector; AL-619 account response and disclosure obligations; AL-602 assurance receipts; AL-626 producer/verifier independence findings; access and privacy constraints.

**Operations:** Compare every explanation clause with the exact event, decision, context, branch, outcome or owner receipt it describes; classify statements as directly observed, owner-recorded rationale, derived reconstruction, counterfactual, interpretation, disputed or unknown; detect omitted alternatives, missing context, chronology/cause conflation, retrospective rationalization and certainty inflation; apply audience/privacy limits; issue a read-only assessment and route defects to canonical owners without rewriting the account.

**Output:** Cognitive-process reconstruction assurance handoff with clause-level support class, event/decision/context references, coverage vector, contradiction and omission findings, privacy restrictions and conclusion ceiling.

**Failure and recovery:** Any material clause lacking a traceable basis or exceeding owner evidence yields EXPLANATION_UNSUPPORTED or RECONSTRUCTION_PARTIAL; an attractive narrative cannot substitute for missing event history.

**Verification obligation:** An independent reviewer can distinguish what the system demonstrably did, what it recorded as its reason, what the assessor inferred and what remains unknowable, without attributing unobserved internal states.

## 8C. Knowledge-gap-to-research-cycle assurance

This extension assesses whether a specific knowledge-acquisition or scientific-investigation cycle is justified, traceable and epistemically bounded. It addresses a deliberate gap between AL-435 metacognitive gap/unknown assessment and AL-588 governed learning/experiment design: those owners define the underlying cognitive and learning operations; AL-631 checks whether a particular cycle's records support the claims made about its question, method, information value, observations, hypothesis evaluation, model revision and closure.

AL-631 is not the discovery controller. It does not generate questions, rank experiments, retrieve sources, operate instruments, execute simulations, estimate uncertainty, calculate information gain, revise a world model, promote a candidate, schedule a curriculum or authorize external action. Canonical ownership remains with AL-435, AL-588, AL-107/248, AL-071/075, AL-050/130/144, AL-613/615, AL-443/599/600/601/602/604/607/610/621/626/627 and AL-586. The assessment consumes their exact owner records, methods, revisions and receipts.

Uncertainty, novelty, model disagreement, information gain and expected model change are not interchangeable. An acquisition policy must declare its objective and assumptions. A high-uncertainty item is not automatically informative; a novel observation is not automatically reliable; an observed correlation is not a causal mechanism; a completed experiment is not a validated hypothesis; a learning proposal is not an approved knowledge change. The assessment must preserve negative, null, failed and inconclusive results and distinguish planned work from actual observation.

### AL631.44 — Assess knowledge-gap identity, scope and epistemic status

**Purpose:** Determine whether a reported knowledge gap is a real, task-relevant missing prerequisite, an unknown, an unassessed region, an unavailable source, a competence boundary or a merely low-confidence claim.

**Inputs:** AL-435 KnowledgeGap and epistemic snapshot; task epistemic contract; AL-588 candidate knowledge; AL-613 trajectory cutoff; AL-615 exact input manifest; source search coverage and owner receipts.

**Operations:** Resolve gap identity against canonical AL-435 and task/claim references; compare the required proposition or capability with known, unknown, unassessed, stale, unavailable, disputed and out-of-scope states; verify that a search or assessment actually occurred before accepting a bounded absence claim; preserve unknown-unknown caveats and search cutoff; distinguish absence of evidence from evidence of absence; do not create or close canonical gaps.

**Output:** Gap-assessment projection with canonical gap refs, exact task relevance, missing prerequisite, epistemic state, search/assessment coverage, cutoff and unresolved scope.

**Failure and recovery:** If gap identity or assessment coverage is unavailable, return GAP_UNRESOLVED or SEARCH_UNASSESSED; do not infer a gap solely from low confidence or claim completeness from an empty result.

**Verification obligation:** A reviewer can trace every reported gap to a task requirement and establish whether the relevant knowledge region was searched, tested, unavailable or simply not assessed.

### AL631.45 — Assess research-question formulation and discriminating power

**Purpose:** Determine whether an investigation question follows from an identified gap and distinguishes among the live competing explanations or missing facts.

**Inputs:** AL-435 gap and clarification records; AL-588 learning proposal and experiment-design artifacts; AL-442 premises/defeaters; AL-521 contradiction case; AL-613 hypothesis and test trajectory; task purpose and decision relevance.

**Operations:** Trace the question to the exact gap and affected claim/decision; identify its target variable, population/domain, conditions, temporal scope and answer form; compare it with live alternatives and determine whether plausible outcomes would discriminate among them; separate exploratory questions from confirmatory tests and operational requests; detect question leakage from a preferred answer; preserve alternative formulations and ambiguity; do not generate or select a research program.

**Output:** Question-quality assessment linking gap, question revisions, target variables, competing hypotheses, predicted discriminating outcomes and unresolved design assumptions.

**Failure and recovery:** A vague, circular, leading or non-discriminating question is QUESTION_UNDER_SPECIFIED or QUESTION_NON_DISCRIMINATING; no downstream method is treated as justified until the limitation is explicit.

**Verification obligation:** A reviewer can explain which live uncertainty the question targets and how different possible results would change the relevant knowledge or decision.

### AL631.46 — Assess information-acquisition method selection and source suitability

**Purpose:** Determine whether the chosen source, tool, observation or experiment can answer the research question under its declared scope, authority, quality and cost constraints.

**Inputs:** AL-435 Information Acquisition Value Request and risk records; AL-588 source acquisition, experiment design and resource allocation artifacts; AL-071 applicability; AL-075 authority; AL-050 provenance; AL-610 evidence independence; AL-586 action governance where external effects are involved.

**Operations:** Resolve each proposed method and source to its owner identity, capability, access and version; compare method observables with question variables; inspect validity, calibration, sampling, selection bias, measurement error, independence, licensing, privacy, safety, cost and latency; distinguish simulation, literature retrieval, tool output, physical measurement and human observation; verify that required permissions and human approvals exist before any external action; do not execute acquisition or authorize it.

**Output:** Method-to-question suitability assessment with source/method identity, observable mapping, quality limitations, independence, authority, governance prerequisites and resource estimate references.

**Failure and recovery:** A method that cannot observe the target, lacks authority, has unknown calibration or violates a declared constraint is METHOD_UNSUITABLE or METHOD_NOT_AUTHORIZED; no substitute method is silently assumed equivalent.

**Verification obligation:** A reviewer can trace every selected acquisition method to the question variables it can observe and to its applicable quality, authority and governance evidence.

### AL631.47 — Assess information-value, uncertainty and exploration-policy justification

**Purpose:** Determine whether the selected research action is justified by an explicit value criterion without treating uncertainty or novelty as an automatic priority.

**Inputs:** AL-435 Information Acquisition Value Request; AL-588 curriculum/exploration selection and resource-bounded learning; AL-107/248 value-of-information and resource/risk owners; AL-601 uncertainty; declared utility, epistemic objective and stop policy.

**Operations:** Resolve the declared objective: expected information gain, hypothesis discrimination, uncertainty reduction, coverage/diversity, model change, expected decision value, novelty or another owner-approved criterion; check that the measure is defined for the target type and calibrated or explicitly heuristic; preserve multiple criteria and trade-offs instead of inventing a universal scalar; include experiment cost, risk, delay, resource budget and opportunity cost; compare against baseline/random or simpler acquisition when a superiority claim is made; do not calculate or choose the next action.

**Output:** Value-justification assessment with objective semantics, estimator provenance, candidate comparison, cost/risk trade-offs, baseline scope and sensitivity limitations.

**Failure and recovery:** An undefined objective, uncalibrated uncertainty proxy, missing baseline or incomparable costs yields VALUE_JUSTIFICATION_PARTIAL; no claim of optimal exploration or information gain is permitted.

**Verification obligation:** A reviewer can reproduce why the selected action was preferred under the declared policy and identify which assumptions or estimator limitations could reverse that preference.

### AL631.48 — Assess acquisition execution, observation quality and data integrity

**Purpose:** Determine whether acquired observations are attributable to the intended method and conditions and whether raw-to-derived transformations preserve enough information for later evaluation.

**Inputs:** AL-588 ExperienceEpisode and source/experiment records; AL-050 provenance; AL-130 trace records; AL-144 execution events; AL-604 artifact interchange; AL-607 span attribution; AL-615 input binding; AL-621 external outcome reconciliation when applicable.

**Operations:** Compare intended protocol with actual execution and observed conditions; resolve instrument, tool, operator, environment, calibration, sample identity, time, units, coordinate frame, missingness and deviation records; distinguish planned from executed steps and raw from processed observations; trace every transformation and quality filter; inspect exclusions, failed runs, censoring, retries and partial effects; verify that observations were actually acquired rather than inferred from a plan; do not repair or synthesize missing measurements.

**Output:** Acquisition-integrity assessment linking question, protocol, actual execution, raw observations, derived values, deviations, calibration and exact provenance references.

**Failure and recovery:** Missing calibration, sample mismatch, undocumented exclusion, untraceable transformation or ambiguous execution yields OBSERVATION_INTEGRITY_UNRESOLVED; affected results cannot be promoted as clean observations.

**Verification obligation:** An independent reviewer can reconstruct what was actually observed, under which conditions, by which method, and which transformations or exclusions affected the result.

### AL631.49 — Assess prediction-to-observation comparison and hypothesis discrimination

**Purpose:** Determine whether observed results were compared with predictions and alternatives using predeclared criteria without moving thresholds or retrospectively changing the hypothesis.

**Inputs:** AL-613 hypothesis/test trajectory; AL-588 experiment and candidate evaluation; AL-435 epistemic assessments; AL-144 decision/execution provenance; AL-521 contradiction and disagreement; AL-601 uncertainty and calibration records.

**Operations:** Pin the hypothesis, model, prediction, outcome criterion, context and method revisions that existed before observation; compare observation with the predicted range and discriminating alternatives; inspect uncertainty, measurement error, nuisance variables, multiplicity, selection effects and missing outcomes; classify support, contradiction, inconclusive result, failed test, non-replication or scope mismatch; preserve null and negative results; detect post-hoc threshold changes and unregistered analysis; do not promote or revise beliefs.

**Output:** Prediction-observation comparison assessment with pre-registration boundary, result class, uncertainty, alternative discrimination and exact hypothesis/test references.

**Failure and recovery:** A missing prediction baseline, changed outcome criterion, selective reporting or unresolved measurement model yields COMPARISON_NOT_ADMISSIBLE or RESULT_INCONCLUSIVE; no confirmation is inferred.

**Verification obligation:** A reviewer can reproduce the comparison under the original criteria and distinguish a failed test, an inconclusive result, a contradictory observation and a genuinely discriminating result.

### AL631.50 — Assess model revision proposal, counterexample handling and independent confirmation

**Purpose:** Determine whether a proposed model or rule change responds to evidence, survives counterexamples and receives the appropriate independent confirmation before owner-controlled promotion.

**Inputs:** AL-435 error/revision proposals; AL-443 belief revision; AL-588 candidate knowledge, falsification, independent review and governed promotion; AL-599 formal proof admission; AL-626 producer/verifier separation; AL-600 impact analysis; AL-627 publication receipts.

**Operations:** Trace each proposed change to exact observations and prior model version; preserve old and competing models; inspect counterexamples, falsification attempts, holdout data, replication and transfer tests; distinguish model fit from mechanistic explanation and predictive success from causal validity; verify checker/data/method independence dimensions; identify affected downstream claims and skills; require canonical owner decisions and authorization receipts; do not revise, approve, publish or deploy the candidate.

**Output:** Model-change assurance assessment with candidate lineage, preserved alternatives, counterexample disposition, independent confirmation coverage, impact references and owner decision state.

**Failure and recovery:** One supporting dataset, same-source replication, failed counterexample search or producer self-review cannot establish independent confirmation; missing owner approval yields PROMOTION_NOT_AUTHORIZED.

**Verification obligation:** A reviewer can reconstruct why the candidate differs from the prior model, which counterexamples were considered, what independent confirmation exists and which owner actually authorized promotion.

### AL631.51 — Assess research-cycle closure, stopping conditions and residual unknowns

**Purpose:** Determine whether an investigation ended for an explicit reason and whether unresolved questions, failed methods, resource limits and restart triggers remain visible.

**Inputs:** AL-435 metacognitive cycle closure and stop/abstention decisions; AL-588 lifecycle closure, resource-bounded learning and review triggers; AL-600 revision dossier; AL-613 trajectory cutoff; AL-619 account completeness; AL-602 assurance receipts.

**Operations:** Resolve the declared stopping rule and compare it with actual termination; classify completion, resource exhaustion, safety stop, diminishing value, blocked access, inconclusive evidence, abandoned question or owner handoff; enumerate answered, partially answered, contradicted, unassessed and unresolved items; preserve failed acquisition paths and discarded branches; verify that any knowledge proposal was handed to the correct owner and that no approval is inferred from closure; record restart triggers, review dates and residual risk; do not restart, schedule or close canonical learning cases.

**Output:** Research-cycle closure assessment with stopping rationale, question disposition vector, residual unknowns, failed-path history, owner handoffs, restart triggers and bounded conclusion.

**Failure and recovery:** Missing stopping rationale or unowned material obligation yields CYCLE_OPEN or CLOSURE_INCOMPLETE; a completed report cannot silently imply knowledge promotion.

**Verification obligation:** A reviewer can identify why the investigation stopped, what it established, what it did not establish, which obligations remain and what event would justify reopening.


### AL631.52 — Pin world-model assessment target, purpose and domain boundary

**Purpose:** Determine whether a world-model adequacy claim is assessed against a precise task, domain, temporal interval, abstraction level and intended use rather than against an undefined notion of completeness.

**Inputs:** Canonical AL-113 world-model snapshot and state-estimation references; AL-147 partially observable belief-state scope; AL-148 hierarchical model snapshot; AL-055 ontology/semantic versions; task contract and competency questions; AL-435 epistemic state; AL-600 dependency and revision snapshot.

**Operations:** Pin exact model/ontology/entity/relation revisions and their owners; identify the task questions, required decisions, target domain, operating regimes, temporal validity, abstraction levels and intended consumers; distinguish representational scope from deployment scope; classify open-world, closed-world and locally closed-world assumptions per domain slice; inventory accessible and inaccessible source regions; compare stated completeness claims with actual declared coverage; preserve incompatible scope interpretations; do not create or modify a world-model snapshot.

**Output:** World-model assessment manifest with immutable target references, purpose, competency-question set, domain/temporal/abstraction envelope, closure assumptions, owner map, access limits and explicit out-of-scope regions.

**Failure and recovery:** Missing model identity, ambiguous purpose, unresolved ontology version or absent domain boundary yields NOT_ASSESSABLE for the affected slice; do not infer global completeness from a convenient sample or the availability of a query endpoint.

**Verification obligation:** A reviewer can reproduce the assessed model version and determine exactly which questions, domains, times, abstraction levels and closure assumptions the adequacy conclusion covers.

### AL631.53 — Assess entity, concept and category coverage against task requirements

**Purpose:** Determine whether required entity kinds, concept categories, identity distinctions, properties and referents are represented sufficiently for the declared task without confusing absent, unresolved, inaccessible and deliberately excluded concepts.

**Inputs:** AL-055 concept/entity/ontology records; AL-113 entity hypotheses and identity records; AL-132 concept candidates and category discovery; AL-170 concept-formation candidates and validation; AL-171 symbol/sense/referent grounding; AL-147 world-entity/belief-state references; pinned task competency questions and observation coverage.

**Operations:** Map each competency question to required entity kinds, concept distinctions, attributes, identity criteria and referent grounding; compare those requirements with canonical owner records; distinguish missing category, missing instance, unresolved identity, ambiguous concept, ungrounded symbol, stale representation and out-of-scope type; inspect whether aliases, homonyms, part-whole structures and role changes are preserved; identify duplicate or overmerged categories; preserve counterexamples to category boundaries; do not generate or register new concepts or entities.

**Output:** Entity/concept coverage assessment with requirement-to-owner-reference matrix, missing-category and missing-instance distinctions, unresolved identity cases, grounding gaps, overmerge/duplicate findings and bounded coverage estimate.

**Failure and recovery:** An empty class or absent triple cannot prove that the real-world category or instance does not exist under an open-world assumption; conflicting identity evidence remains unresolved and is routed to AL-113/131/170/171 as appropriate.

**Verification obligation:** A reviewer can trace every asserted coverage gap to a task requirement and distinguish schema coverage, instance coverage, identity confidence and referential grounding.

### AL631.54 — Assess relation semantics, constraints and relational completeness

**Purpose:** Determine whether relations required by the task have precise meaning, direction, argument roles, temporal/context conditions, cardinality or other constraints, and whether vague or conflated relations cause invalid inference.

**Inputs:** AL-055 ontology properties and relation definitions; AL-132 concept relations; AL-170 proposed concept relations; AL-171 RelationKind and grounding assertions; AL-113 relation hypotheses; AL-144 causal relations; AL-147 transition relations; AL-148 cross-level composition; source evidence and task competency questions.

**Operations:** Resolve each task-relevant relation to its canonical type and version; inspect domain/range, direction, roles, units, temporal interval, context, modality, cardinality and truth conditions where applicable; distinguish IS_A, PART_OF, INSTANCE_OF, MEASURES, INDICATES, CAUSES, ENABLES, PRECEDES, ANALOGOUS_TO and other semantics; detect use of generic RELATED_TO where a stronger typed relation is required; compare required relation patterns with actual coverage; inspect inverse/symmetric/transitive assumptions and their scope; identify relation cycles or contradictions without erasing them; do not author ontology axioms or causal edges.

**Output:** Relation adequacy report with typed relation inventory, missing relation patterns, semantic conflation findings, constraint violations, temporal/context gaps and owner-routed evidence references.

**Failure and recovery:** Unspecified relation semantics cannot be inferred from labels or graph connectivity; causal interpretation remains with AL-144 and concept/ontology correction remains with AL-055/132/170/171 owners.

**Verification obligation:** A reviewer can explain which relation meaning was required, what the canonical relation actually means, and which invalid or unsupported inferences are blocked.

### AL631.55 — Assess hierarchical, compositional and cross-scale model adequacy

**Purpose:** Determine whether the world model preserves necessary part-whole, component-system, abstraction-level and cross-scale correspondences for the task without assuming that a connected hierarchy is a valid compositional explanation.

**Inputs:** AL-133 abstraction/invariant candidates; AL-134 hierarchical world-model and recursive composition references; AL-148 compositional reality and viewpoint-specific representations; AL-113 state representations; AL-055 ontology hierarchy; AL-132 category relations; AL-144 causal mechanism composition; task decomposition and competency questions.

**Operations:** Identify the levels required by the task and the canonical mappings between them; inspect entity identity across levels, part-whole and component-system semantics, interface/interaction contracts, aggregation loss, emergent properties, scale-dependent variables and cross-level causal claims; compare compositional predictions with observed system behavior where evidence exists; identify missing intermediate levels and invalid jumps from micro to macro or macro to micro; distinguish exact invariants from approximate regularities and analogies; preserve failures of compositional reconstruction; do not construct a second hierarchy or derive new abstractions.

**Output:** Cross-level adequacy assessment with level coverage, mapping references, compositional contract gaps, aggregation-loss findings, emergent-property obligations and scope-bounded transfer limits.

**Failure and recovery:** A missing intermediate mechanism or failed composition yields a bounded gap, not permission to invent a hidden level; analogy is not identity and an approximate invariant is not a universal law.

**Verification obligation:** A reviewer can reconstruct the required levels, the mappings between them, the evidence for each composition and the exact boundary where explanation or prediction stops being supported.

### AL631.56 — Assess observability, latent-state coverage and unknown-state representation

**Purpose:** Determine whether the model distinguishes directly observed state, inferred latent state, prediction, unobservable state and missing evidence, and whether sensor or access limitations invalidate apparent model completeness.

**Inputs:** AL-113 observation and entity-state estimates; AL-147 partial observability and belief-state management; AL-114/115 perception and multisensory integration; AL-164 observability-aware latent-state reconstruction; AL-173 sensorimotor calibration; AL-107 uncertainty/ignorance; AL-142 experience and observation records; source health, calibration and sampling lineage.

**Operations:** Map task-relevant state variables to actual sensors, data sources, observation models and inference paths; inspect observability/identifiability conditions, sampling rate, aliasing, occlusion, missingness, sensor failure and calibration; distinguish observed, estimated, predicted, hypothesized and unknown state; inspect whether multiple latent states yield indistinguishable observations; assess uncertainty and time alignment; identify unsupported state variables and blind regions; do not reconstruct unobserved values as facts or add a new state estimator.

**Output:** Observability adequacy report with state-to-observation mappings, unobservable/weakly observable dimensions, aliasing and missingness risks, latent-state ambiguity, source-health limits and bounded inference claims.

**Failure and recovery:** Without a validated observation model or sufficient independent observations, a latent state remains ambiguous; absent observation is not evidence of absent state.

**Verification obligation:** A reviewer can identify which model variables are directly observable, which are inferred, what assumptions support the inference and which states remain non-identifiable.

### AL631.57 — Assess dynamic, predictive and causal model adequacy across regimes

**Purpose:** Determine whether the world model's transition, prediction and causal claims are supported across the task's relevant regimes, time horizons and interventions rather than merely fitting a narrow historical sample.

**Inputs:** AL-142 forecast/outcome and world-model revision records; AL-147 state-transition/belief records; AL-144 causal model and decision provenance; AL-123 robust model-misspecification and discriminating experiment assessments; AL-064 drift and calibration assessments; AL-165 mechanism invariance; AL-166 multiscale temporal causal reconstruction; AL-176/177 change-point/drift records; AL-131 contradiction/error localization.

**Operations:** Pin model revision, prediction horizon, target variable, regime and pre-observation criteria; compare forecasts with actual outcomes and residual patterns; inspect calibration, systematic error, temporal dependence, delayed effects, omitted variables, feedback loops and intervention response; distinguish predictive fit, causal identification, mechanistic adequacy and counterfactual validity; test whether the model's declared invariances survive context/regime changes; account for distribution and concept drift; preserve negative and non-identifying outcomes; do not run experiments or revise the causal/world model.

**Output:** Dynamic-model adequacy assessment with horizon/regime coverage, prediction-error and calibration references, misspecification candidates, causal-evidence boundary, drift state and unresolved intervention questions.

**Failure and recovery:** Good in-distribution fit cannot establish causal validity or out-of-distribution performance; a suspected drift without outcome evidence remains suspected rather than confirmed concept drift.

**Verification obligation:** A reviewer can identify which dynamic claims were actually tested, against which outcomes and regimes, and why conclusions do not exceed the evidence.

### AL631.58 — Assess abstraction transfer, domain generalization and boundary robustness

**Purpose:** Determine whether a concept, invariant, mechanism or model abstraction transfers to a new domain or regime under explicit correspondence and validation evidence, without turning analogy or source-domain success into universal applicability.

**Inputs:** AL-133 invariant and generalization candidates; AL-134 abstraction composition; AL-136 interdisciplinary physical modeling and structural analogy; AL-163 structural analogy/transfer; AL-165 mechanism invariance; AL-168 causal compositional transfer; AL-142 target-domain validation; AL-064 drift; AL-123 model misspecification; source and target domain specifications.

**Operations:** Pin source and target domains, task definitions, variables, causal mechanisms, units, operating envelopes and sampling conditions; inspect structural correspondences and mismatches; separate shared mechanism from surface similarity; review target-domain calibration, holdout and adverse-case evidence; inspect subgroup/regime performance and negative transfer; identify extrapolation beyond observed support; preserve context-specific exceptions and non-transferable parameters; do not infer transfer from lexical similarity, shared labels or source-domain performance alone.

**Output:** Transfer adequacy report with source/target correspondence matrix, mismatch inventory, target evidence coverage, negative-transfer findings, supported transfer envelope and explicit extrapolation boundary.

**Failure and recovery:** Missing target-domain evidence yields UNVALIDATED_TRANSFER; analogy without structural correspondence yields ANALOGY_ONLY; unsupported extrapolation cannot be promoted to a universal model claim.

**Verification obligation:** A reviewer can reconstruct the exact source-to-target mapping, target evidence and excluded conditions for every transfer claim.

### AL631.59 — Reconcile world-model adequacy discrepancies and route them to canonical owners

**Purpose:** Determine whether each identified model inadequacy is classified by cause and routed to the owner capable of changing the relevant canonical artifact, while preserving unresolved conflicts and avoiding parallel model repair.

**Inputs:** Findings from AL631.52–58; AL-055/064/065/113/123/131/132/133/134/142/144/147/148/163/164/170/171 owner records; AL-435 epistemic state; AL-588 learning candidate and promotion decisions; AL-600 impact analysis; AL-627 publication/recovery receipts; AL-602 assurance receipts.

**Operations:** Classify each discrepancy as scope omission, missing concept/category, entity identity ambiguity, relation semantic defect, hierarchy/composition gap, observation/identifiability limit, dynamic misspecification, drift, transfer failure, stale dependency, contradictory evidence, unavailable evidence or unresolved cause; identify exact owner and artifact revision; separate assessment finding from owner-issued correction proposal and accepted change; compute no new dependency graph but consume AL-600/065 impact references; preserve competing explanations and historical model revisions; verify owner acknowledgment and later revision receipts if present; do not mutate, merge, delete, publish or activate model content.

**Output:** World-model adequacy reconciliation dossier with discrepancy taxonomy, evidence and owner references, routing receipts, impact/revision status, unresolved conflicts and final scope-bounded assessment disposition.

**Failure and recovery:** Owner ambiguity, missing acknowledgment or competing causes remain OPEN/UNROUTED/UNRESOLVED; no issue is marked corrected solely because it was reported or assigned.

**Verification obligation:** A reviewer can trace every adequacy finding from the affected model span to evidence, canonical owner, owner decision and any resulting revision without relying on an AL-631-owned source of truth.


### World-model-to-decision consumption assurance procedures

These procedures assess how existing model artifacts are consumed by goal, planning, decision, authorization and execution owners. They do not implement a planner, utility engine, causal model, authorization mechanism or runtime controller.

### AL631.60 — Pin the world-model-to-decision consumption episode and boundary

**Purpose:** Establish the exact decision episode in which a canonical world-model revision was consumed by goal evaluation, plan construction, decision selection or action execution.

**Inputs:** AL631.52 model identity/scope; AL-130/144/072 episode, event and decision traces; AL-615 actual reasoning-input binding; AL-027/079 plan and goal references; AL-032 decision frame; AL-080 commitment; AL-028 execution session; AL-113/147/148 world-state references.

**Operations:** Pin the decision episode, goal/intent revision, plan candidate or revision, decision frame, world-model revision, consumer skill, execution boundary, temporal interval and source references. Distinguish model availability from actual consumption and model-derived claims from independent evidence. Preserve missing or ambiguous bindings as unresolved. Do not construct a new episode or decision ledger.

**Output:** A bounded consumption manifest linking the exact world-model revision and selected claims to the decision episode, plan and action references.

**Failure and recovery:** If no reliable episode identity, model revision or actual-use evidence exists, return UNPINNED/UNRESOLVED; do not infer consumption from temporal proximity or a later explanation.

**Verification obligation:** A reviewer can trace every assessed decision-model dependency to existing canonical records and distinguish actual input use from mere availability or retrospective association.

### AL631.61 — Trace model-derived state, claims and assumptions into plan construction

**Purpose:** Assess whether every world-model fact, relation, estimate, prediction and assumption that materially affects goal feasibility or plan construction is traceable through AL-027/079 planning inputs without semantic substitution or silent loss.

**Inputs:** AL631.53–55 model findings; AL-027 goal-to-plan and task contracts; AL-079 decomposition, search and contingency records; AL-055 typed semantics; AL-113/147/148 world-state and belief records; AL-604/607 lineage; AL-615 actual-context binding; plan revisions.

**Operations:** Map each decision-relevant claim to the exact typed plan input, precondition, effect, constraint, resource estimate, transition or assumption that consumes it. Verify identity, relation direction, units, temporal scope, modality, uncertainty and abstraction level. Distinguish explicit model input from planner-derived inference and planner-authored assumption. Do not generate or repair a plan.

**Output:** A claim-to-plan consumption map with source semantics, transformation references, unconsumed critical facts, unsupported assumptions and information-loss findings.

**Failure and recovery:** Missing mapping, changed units, inverted relation, omitted constraint or untraceable transformation remains a finding; matching labels or similar values do not prove semantic equivalence.

**Verification obligation:** Every material plan premise is traceable to a versioned source or explicitly labeled assumption.

### AL631.62 — Assess applicability envelope and decision-relevant validity

**Purpose:** Determine whether model-derived inputs used by the plan or decision satisfy owner-defined applicability, validity, context and operational envelopes at the time and place of consumption.

**Inputs:** AL-071 applicability contracts; AL-064 quality, drift and calibration; AL-055 meaning revisions; AL-065/600 validity dependencies and impact receipts; AL631.52–59 findings; AL-027/079 plan context; AL-032 decision frame; AL-113/147 current state.

**Operations:** Compare actual task, environment, operating regime, entity identity, material/process configuration, time interval, sensor context and decision horizon with canonical applicability conditions. Preserve failed, unknown, expired, superseded or conditional states. Distinguish structural model validity from fact applicability to this decision. Consume owner-issued impact/revocation outputs; do not create a parallel validity graph or decide applicability on behalf of AL-071.

**Output:** A decision-time applicability dossier identifying satisfied, failed, conditional, stale, out-of-envelope and unknown constraints with exact owner references.

**Failure and recovery:** Absent or ambiguous applicability evidence blocks a positive applicability conclusion; stale knowledge is not silently treated as valid because it supported another decision.

**Verification obligation:** Each material knowledge dependency has an owner-defined applicability disposition or remains explicitly unresolved and routed to AL-071/064/065/600.

### AL631.63 — Verify uncertainty, ignorance and model disagreement survive decision evaluation

**Purpose:** Assess whether uncertainty, non-identifiability, conflicting models, missing observations and open-world unknowns remain represented when the system evaluates plans, risks, utilities and alternatives.

**Inputs:** AL-107 uncertainty semantics; AL-147 partially observable belief state; AL-115 multisensory integration; AL-032 utility/risk frame; AL-079 alternatives and contingency; AL-080 decision selection; AL-113/148 world state; AL631.56 findings; AL-144 causal uncertainty; AL-615 context binding.

**Operations:** Trace uncertainty bounds, distributions, confidence/calibration, alternative latent states, source disagreement, missingness and epistemic limits into the exact plan evaluation and decision frame. Check whether risk, feasibility, utility and information-value estimates preserve scope and assumptions. Distinguish probabilistic uncertainty from ignorance and unknown model structure. Do not compute a new utility, risk model or belief state.

**Output:** A decision uncertainty-preservation map linking source uncertainty and unresolved alternatives to plan/decision evaluations, with unsupported precision and discarded uncertainty identified.

**Failure and recovery:** Collapsed uncertainty, unjustified point estimates, hidden model disagreement or false certainty from missing data produces a finding; no unsupported numeric confidence or probability is fabricated.

**Verification obligation:** A reviewer can determine which uncertainty reached the decision, which was transformed under a documented owner method, and which was lost, ignored or never observed.


### AL631.64 — Assess causal consequence and counterfactual support for plan ranking

**Purpose:** Determine whether predicted consequences, action effects, causal dependencies and counterfactual comparisons used to rank candidate plans are supported by applicable canonical causal and world-model evidence.

**Inputs:** AL-101 causal planning and consequence control; AL-100 causal model and counterfactual reasoning; AL-144 causal computation/decision trace; AL-032 risk-sensitive utility and policy evaluation; AL-079 plan search and alternatives; AL-080 decision selection; AL-135 multilevel causal mechanisms; AL631.54–58 findings.

**Operations:** Trace each material predicted consequence to causal model revision, intervention/evidence basis, action preconditions/effects, operating regime and counterfactual assumptions. Separate observational association, predictive correlation, mechanistic causal claim, simulation output and counterfactual estimate. Check whether plan ranking depends on unsupported causal edges, omitted side effects, incompatible regimes or extrapolation. Do not author causal relations, run simulations or rank alternatives.

**Output:** A causal-consequence support dossier for candidate plans, including supported and unsupported consequence claims, side-effect coverage, counterfactual scope and unresolved mechanisms.

**Failure and recovery:** Predictive fit, graph connectivity, analogy or an unvalidated simulation is not accepted as causal proof; unmodeled side effects and unidentifiable counterfactuals remain explicit limitations.

**Verification obligation:** Every causal claim materially used to distinguish plans has a traceable owner-controlled basis and a bounded validity envelope, or is visibly marked as assumption/unknown.

### AL631.65 — Assess temporal freshness, state divergence and replanning trigger fidelity

**Purpose:** Assess whether the decision and execution loop detects when the world-model snapshot, observations, operating context or predicted state becomes stale or diverges from reality, and whether such divergence reaches existing replanning/reassessment owners.

**Inputs:** AL-058 retrieval freshness and incremental replanning; AL-064 drift/change monitoring; AL-065/600 dependency impact; AL-079 adaptive replanning and contingencies; AL-080 commitment/decision control; AL-028 runtime execution state; AL-072 decision/event trace; AL-113/147/148 state synchronization; AL631.56–57 findings.

**Operations:** Reconcile model revision time, observation timestamps, state-estimation intervals, plan assumptions, action start/finish times, predicted-versus-observed state and trigger thresholds. Check whether material divergence, stale dependencies, exogenous events, regime changes and delayed observations are recorded and routed before a dependent next action. Distinguish local disturbance handling from a plan-invalidating contingency. Consume existing revalidation/replanning receipts; do not schedule or perform replanning.

**Output:** A temporal-consistency and divergence dossier with stale inputs, exceeded validity intervals, detected/undetected discrepancies, existing trigger outcomes and owner-routed reassessment status.

**Failure and recovery:** Missing timestamps, delayed telemetry or unknown divergence is not interpreted as stable state; absence of a replanning event is not evidence that no trigger condition occurred.

**Verification obligation:** A reviewer can reconstruct whether the model and plan were current at each decision/commitment boundary and whether observed divergence reached the correct canonical owner.


### AL631.66 — Verify decision-to-action handoff preserves model constraints and authority barriers

**Purpose:** Assess whether a selected plan or action derived from the world model is rechecked against current facts, applicability, hard constraints, authority, consent and execution preconditions before any side effect.

**Inputs:** AL-071 runtime guardrails and revocation; AL-075 authority/capability boundaries; AL-076 resource arbitration; AL-080 decision/action authorization and commitment; AL-028 dispatch/runtime coordination; AL-079 plan/action references; AL-032 decision frame; AL-130/144/072 decision trace; current AL-113/147/148 state and owner-issued receipts.

**Operations:** Trace the selected action from plan output through current-state revalidation, applicability and revocation checks, capability attenuation, consent/authorization, resource lease, idempotency and execution preconditions. Verify that plan selection, recommendation, assignment, authorization, dispatch, start and completed side effect remain distinct states. Check whether changed model assumptions invalidate pending authority or require renewed approval. Do not authorize, dispatch, execute, cancel or compensate any action.

**Output:** A decision-to-action barrier audit linking each model-dependent action to current precondition evidence, authority and applicability receipts, resource/consent checks and actual execution state.

**Failure and recovery:** Any missing, expired, contradictory or stale barrier receipt prevents a positive handoff-integrity conclusion; a plan or prior authorization is never treated as sufficient authority for a later changed action.

**Verification obligation:** A reviewer can establish which checks occurred before the side effect, which owner supplied each receipt and whether the action matched the authorized and currently applicable decision.


### AL631.67 — Reconcile expected and observed decision outcomes and route model-use defects

**Purpose:** Assess whether outcomes of model-informed decisions are compared with the predictions and constraints that justified them, and whether discrepancies are attributed and routed without conflating model, planning, decision, execution and environment errors.

**Inputs:** AL-072 runtime decision trace and incident forensics; AL-081 outcome integration and error attribution; AL-144 causal/decision records; AL-064 model quality/drift; AL-123 misspecification and experiment evidence; AL-079/080 plan/decision records; AL-028 execution results; AL-600 impact analysis; AL-588 governed learning candidate lifecycle; AL631.57–59 findings.

**Operations:** Bind expected state, predicted consequence, chosen alternative, declared uncertainty, authorized action and observed outcome to the same decision episode and model revision. Classify discrepancies as model representation, model applicability, observation, prediction, planning transformation, utility/risk evaluation, authority/dispatch, execution, exogenous environment or unresolved/multiple causes. Preserve counterevidence and owner disagreements. Verify that corrective proposals and model/plan revisions are issued by canonical owners; do not promote knowledge or close incidents.

**Output:** A decision outcome reconciliation dossier with expected/observed comparison, error attribution alternatives, owner routing, acknowledgment/revision receipts and unresolved residual risk.

**Failure and recovery:** Outcome mismatch is not automatically attributed to the world model; a corrective assignment is not a correction, and an observed success does not prove that the model or decision was valid.

**Verification obligation:** Every material discrepancy can be traced from the original decision assumptions to observed outcome and canonical owner disposition, while preserving unresolved causes and history.


### AL631.68 — Verify perception-to-world-state identity, temporal and evidential continuity

**Purpose:** Assess whether sensory observations are transformed into task-relevant perceptual claims and updates to the canonical world state without losing source identity, calibration, temporal alignment, coordinate frame, uncertainty, provenance or unresolved ambiguity.

**Inputs:** AL-113 canonical world/situation state and its revision history; AL-114/115 perception and multisensory integration records; AL-147 partially observable state and belief alternatives; AL-148 hierarchical world-model context; AL-170/171 symbol-to-referent grounding; AL-064 sensor/model quality and drift; AL-071 applicability; AL-615 actual reasoning-input bindings; AL631.52–59 world-model adequacy findings.

**Operations:** Pin the sensory episode, observation batch and downstream state revision. Trace raw or preprocessed observation identifiers through calibration, synchronization, coordinate transforms, feature/claim extraction, identity grounding, fusion and canonical state update. Distinguish observation, perceptual hypothesis, inferred entity/relation, prior expectation, missing signal and owner-approved state assertion. Verify timestamp versus ingestion time, sensor health, calibration revision, frame/unit conversions, source independence, correlation and fusion assumptions. Preserve alternative identities, occlusion, non-identifiability, contradictory channels and unobserved state. Check that the canonical world-state update cites the evidence and transformation chain actually used; identify dropped, duplicated, stale or misbound observations. Route corrections to perception, grounding, sensor, fusion or world-state owners; do not create a second perceptual state store or perform recognition/fusion.

**Output:** A perception-to-state lineage dossier with observation identities, transformation chain, canonical state revision, uncertainty/alternatives, timing and calibration checks, missing evidence and owner-routed findings.

**Failure and recovery:** Missing source data, ambiguous referents, clock skew, invalid calibration, frame mismatch, correlated sensors or incomplete state-update receipts produce a bounded UNRESOLVED finding. Recovery requests owner evidence or revalidation; it does not invent an observation, choose an identity or rewrite world state.

**Verification obligation:** An independent reviewer can trace every material state assertion back to the exact observations and transformations used, identify which alternatives remained unresolved, and confirm that no unobserved state was represented as directly sensed.

### AL631.69 — Verify world-state-to-goal, need and intention grounding

**Purpose:** Assess whether goals and intentions are grounded in the current canonical state, explicit task context, authorized preferences, constraints and originating requests, and whether their persistence or revision is justified by recorded evidence.

**Inputs:** AL-113/148 world and hierarchical context; AL-027 goal-to-plan transformation; AL-032 preferences, utility and decision frame; AL-071 applicability and runtime guardrails; AL-072 decision/incident trace; AL-130 event lineage; AL-131 epistemic self-audit; AL-615 actual reasoning inputs; AL-600 impact/revision coordination; originating user/task instruction and canonical goal/intent records.

**Operations:** Pin the goal episode and distinguish externally supplied objectives, delegated subgoals, internally inferred needs, constraints, preferences and provisional hypotheses. Trace each goal condition to its originating request or authorized owner, relevant state facts, time horizon and validity boundary. Verify that inferred needs are not silently promoted into user instructions; that goal conflicts, priority decisions and unresolved trade-offs retain their provenance; and that goals remain feasible and applicable under current state and authority constraints. Compare goal revision, intention commitment and any interruption/suspension/revocation events. Detect goals whose supporting state has changed, whose conditions are already satisfied, whose assumptions expired or whose authority was withdrawn. Route revisions to canonical goal/decision owners without creating a parallel goal stack or autonomous motive generator.

**Output:** A goal/intention grounding dossier linking source instruction, canonical state, derived subgoals, constraints, preference/authority basis, revision history and unresolved conflicts.

**Failure and recovery:** Ambiguous instruction, unsupported inferred need, stale state premise, unresolved conflict or missing authority is reported as UNRESOLVED/REQUIRES_OWNER_DECISION. The assessor must not infer consent, silently reprioritize goals or rewrite intention state.

**Verification obligation:** Each active intention has a traceable origin, explicit scope, applicable state basis, authority/preference basis where required, and a recorded reason for persistence or revision.

### AL631.70 — Verify intention-to-plan-to-choice continuity and alternative discrimination

**Purpose:** Assess whether the selected plan and decision actually serve the pinned goal/intention, preserve its constraints and distinguish alternatives using the declared decision frame rather than post-hoc rationalization.

**Inputs:** AL-027 planning and goal-to-plan transformation; AL-032 utility/risk/preferences and decision-value frame; AL-079 unified planning; AL-080 decision and action authorization; AL-071 applicability; AL-072 decision trace; AL-100/101 causal planning and models; AL-113/148 world state/model; AL-615 actual reasoning-input bindings; AL631.60–67 decision-consumption findings.

**Operations:** Bind goal revision, plan candidates, candidate evaluations, selected alternative and decision event to one episode. Verify each candidate's preconditions, effects, constraints, resource assumptions, time horizon and predicted consequences against canonical owners. Distinguish candidate generation, pruning, feasibility rejection, preference/utility evaluation, risk constraints, tie-breaking, selection and later explanation. Confirm that rejected alternatives retain sufficient reason codes and evidence; check that a selected plan does not satisfy a proxy objective while violating the originating goal or hard constraint. Reconstruct the exact decision frame and inputs actually consumed. Identify unexamined alternatives, unsupported score changes, hidden constraint relaxation, inconsistent units and post-hoc explanation. Route defects to planning/decision owners; do not generate or rank plans.

**Output:** An intention-plan-choice continuity dossier with goal binding, candidate coverage, evaluation frame, selection rationale, rejected alternatives, constraints and unresolved decision defects.

**Failure and recovery:** Missing candidate provenance, absent decision frame, untraceable selection or unsupported preference inference prevents a positive continuity conclusion. The assessor requests canonical records and preserves unknowns rather than reconstructing an imagined decision.

**Verification obligation:** A reviewer can reproduce the relationship between the active intention, considered alternatives, decision frame and selected plan from contemporaneous records, including why material alternatives were rejected.

### AL631.71 — Verify decision-to-authorized-action identity and commitment continuity

**Purpose:** Assess whether the action presented for authorization is exactly the action selected by the decision, with its parameters, target, preconditions, authority, resource commitments and context preserved through commitment.

**Inputs:** AL-080 authorization/commitment; AL-075 authority and capability boundaries; AL-076 resource arbitration; AL-071 applicability and guardrails; AL-027/079 selected plan and action schema; AL-028 execution orchestration; AL-072 decision trace; AL-130 event lineage; AL-615 actual-use context; AL-600 impact/revision receipts; current state and world-model revision.

**Operations:** Bind selected action identity and version to the authorization request, target asset/entity, parameters, units, preconditions, expected effects, deadline and context. Compare the exact action payload before and after serialization, routing, parameter binding and commitment. Verify capability, consent/authority, resource lease, idempotency, expiry, interlocks and owner-defined commitment checks. Distinguish proposal, selection, authorization request, grant, commitment, dispatch and start. Detect substitution, parameter drift, target aliasing, replay, duplicate request, stale authorization, altered context and mismatched resource reservation. Recheck owner-defined invalidation conditions between grant and commitment. Route mismatches to canonical authority/dispatch owners; do not authorize or send commands.

**Output:** An action-commitment continuity dossier with selected-action identity, authorization request/grant, parameter equality, target, preconditions, authority and resource receipts, expiry and event sequence.

**Failure and recovery:** Any unexplained payload difference, missing authority receipt, expired lease, context change, duplicate/replayed command or ambiguous action identity blocks a positive integrity conclusion. The assessor reports the barrier defect and does not issue, revoke or renew authorization.

**Verification obligation:** The committed action is demonstrably the same authorized action selected by the decision, with all required parameters and barrier receipts intact and no unrecorded substitution.

### AL631.72 — Verify execution-to-observation feedback and side-effect reconciliation

**Purpose:** Assess whether execution events and resulting environmental changes are observed, time-aligned and reconciled with the exact committed action, without confusing command delivery, actuator response, inferred completion and independently observed side effects.

**Inputs:** AL-028 execution orchestration and runtime records; AL-072 decision/incident trace; AL-113 world-state updates; AL-114/115 perception and sensor fusion; AL-147 partially observable state; AL-058 replanning/freshness; AL-064 drift/quality; AL-071 guardrails; AL-081 outcome integration; AL-130 event lineage; AL-615 actual-use bindings; AL631.65–67 findings.

**Operations:** Bind commitment, dispatch, acknowledgment, execution start, actuator/worker telemetry, completion claim and post-action observations to the same action and episode. Preserve the distinctions between requested command, accepted command, physical actuation, measured response, inferred side effect and independently confirmed outcome. Check sensor time, actuator time, clock synchronization, calibration, frame alignment, delayed/duplicate telemetry, missing samples, occlusion and observation independence. Compare expected transition with observed state change using owner-defined tolerances and uncertainty; retain partial completion, interruption, rollback, compensation and unknown effects. Verify that canonical state updates reference actual post-action evidence. Route missing or contradictory feedback to execution/perception/state owners; do not issue commands or update state.

**Output:** An execution-feedback dossier with event sequence, committed action identity, actuator and observation evidence, expected/observed transition, partial/unknown effects and owner-routed discrepancies.

**Failure and recovery:** Missing start/completion evidence, telemetry gaps, conflicting sensors or non-identifiable side effects remain unresolved; delivery or acknowledgment is never substituted for physical completion. Recovery requests corroborating owner evidence and preserves the original event history.

**Verification obligation:** Every asserted action outcome is traceable to appropriate execution and observation evidence, with explicit distinction between commanded, acknowledged, executed, inferred and observed states.

### AL631.73 — Verify discrepancy-to-causal-analysis and model-revision continuity

**Purpose:** Assess whether a detected difference between predicted and observed behavior is analyzed with competing explanations, causal evidence and controlled model revision, rather than converted directly into an unsupported model correction.

**Inputs:** AL-081 outcome integration/error attribution; AL-072 incident and decision forensics; AL-100/101 causal models/planning; AL-123 model misspecification and experiment evidence; AL-131 epistemic self-audit; AL-142 causal model revision; AL-144 causal computation/decision trace; AL-064 model quality/drift; AL-065/600 dependency and impact propagation; AL-588 governed learning candidates; AL-602 assurance receipts; AL631.52–67 findings.

**Operations:** Pin the original prediction, model revision, action, execution trace, observation evidence and discrepancy. Generate no causal conclusion; instead assess whether canonical owner records distinguish observation fault, perception error, stale context, model misspecification, invalid applicability, planner transformation, utility evaluation, authorization/dispatch, execution deviation, exogenous disturbance and interaction effects. Verify that each proposed cause has supporting and counterevidence, scope, confidence/uncertainty and a discriminating test or explicit non-identifiability statement. Check that causal attribution is not inferred from correlation or outcome alone. Trace accepted correction proposals through owner acknowledgment, experiment/revalidation when required, model revision, impact analysis, dependent-artifact review and publication/recovery receipts. Preserve rejected hypotheses and historical versions.

**Output:** A discrepancy-to-causal-revision dossier with competing explanations, evidence sufficiency, causal-owner disposition, correction lineage, impact propagation and residual uncertainty.

**Failure and recovery:** If evidence cannot discriminate causes, the finding remains MULTIPLE_PLAUSIBLE_CAUSES/UNRESOLVED. A proposed correction, experiment result or owner assignment is not treated as an accepted model revision or publication.

**Verification obligation:** Every accepted model change is traceable from an observed discrepancy through causal evidence, owner decision, validation, revision and impact handling; unsupported or unresolved explanations remain explicit.

### AL631.74 — Verify experience-to-competence learning governance and provenance

**Purpose:** Assess whether experience from perception, decisions and action outcomes is converted into a bounded learning candidate, evaluated against relevant evidence and promoted only through canonical learning owners with preserved provenance and rollback/revalidation obligations.

**Inputs:** AL-588 learning candidate/evaluation/governed promotion; AL-064 quality, calibration and drift; AL-065/600 validity and impact dependencies; AL-081 outcome/error attribution; AL-123/142 model/causal revision; AL-131 epistemic audit; AL-602 assurance receipts; AL-626 verifier independence; AL-627 publication/recovery; source experience and episode records; AL631.68–73 dossiers.

**Operations:** Trace each proposed competence change to source episodes, observation quality, action/outcome attribution, task/domain, model and algorithm revisions, labels and uncertainty. Distinguish raw experience, curated evidence, hypothesis, candidate rule/model/skill, offline evaluation, controlled validation, owner acceptance, promotion, publication and deployment. Verify training/evaluation separation, data leakage controls, representativeness, counterexamples, negative transfer, catastrophic interference, regression coverage, resource limits and domain boundaries as defined by canonical learning owners. Check that a successful episode is not automatically generalized into a universal rule and that failed or ambiguous episodes are not discarded without accounting. Verify independent evidence admission, versioned artifacts, impact analysis, staged rollout/rollback and revalidation triggers. AL-631 does not train, modify, promote or deploy a competence.

**Output:** An experience-to-learning-governance dossier with source lineage, candidate identity, evidence partition, evaluation scope, acceptance/promotion receipts, deployment boundary, rollback/revalidation obligations and unresolved risks.

**Failure and recovery:** Missing provenance, contaminated evaluation, unrepresentative evidence, absent owner acceptance or missing rollback/revalidation controls prevents a positive promotion-integrity conclusion. The candidate remains at its canonical owner state; the assessor does not promote or discard it.

**Verification obligation:** Every deployed competence change can be traced to source experience, evidence preparation, independent evaluation, authorized owner acceptance, versioned publication and applicable rollback/revalidation controls.

### AL631.75 — Verify repeated cognitive-cycle integrity and evidence-based competence improvement

**Purpose:** Assess whether repeated perception–goal–planning–decision–action–feedback–learning cycles preserve one coherent cognitive identity and produce measurable, task-bounded improvement supported by comparable evidence, rather than merely changing explanations, thresholds or recorded confidence.

**Inputs:** AL-050/130 canonical event/provenance; AL-072 decision and incident traces; AL-113/148 world state/model; AL-027/032/079 planning and decision records; AL-028 execution; AL-064 quality/drift; AL-081 outcome integration; AL-588 learning lifecycle; AL-602/626/627 assurance and independent verification; AL-615 reasoning-input bindings; AL-600 impact/revision; AL631.68–74 cycle dossiers.

**Operations:** Select comparable task episodes and pin task definition, environment regime, initial-state distribution, capability/constraint set, evaluation protocol, model/skill versions and observation quality. Reconstruct each cycle's canonical event lineage and verify continuity of entity identity, goals, model revisions, decisions, action authority and outcome evidence. Compare baseline and post-change performance using predeclared task-relevant measures, uncertainty intervals, sample coverage, failure severity, resource/time costs and distributional slices. Check for data leakage, changed task difficulty, selection bias, regression, overfitting, confidence inflation, metric gaming, hidden human intervention and environment drift. Separate improvement in outcome quality from improvement in explanation quality or record completeness. Verify that a claimed improvement is attributable only to the extent supported by evaluation design; preserve null, negative and inconclusive results. Route accepted conclusions to AL-588/064 and relevant owners; do not alter competence or declare general intelligence.

**Output:** A repeated-cycle integrity and bounded-improvement dossier with episode comparability, identity continuity, baseline/post-change evidence, performance and regression analysis, attribution limits, owner disposition and residual unknowns.

**Failure and recovery:** Non-comparable episodes, changed evaluation conditions, insufficient samples, leaked evaluation data, missing execution evidence or untracked human intervention make the improvement claim INCONCLUSIVE. Recovery requires a canonical evaluation design or additional evidence, not retrospective metric substitution.

**Verification obligation:** Every improvement claim is tied to a predeclared evaluation protocol and comparable episodes, includes uncertainty and regression analysis, and states exactly which task/domain changes are supported and which remain unproven.




## 8D. Reasoning causal attribution and clause-level contribution closure

The supplementary [AL631-CRCA-001 profile](00AR-04_AL-AR04-631_COGNITIVE_REASONING_CAUSAL_ATTRIBUTION_CLOSURE.md) specializes AL-631.35 and AL-631.43 for the cross-owner composition of exact output clauses, AL-615 operation-use receipts, AL-144 dynamic execution slices and model-relative causal roles, AL-130 trace, AL-636-TUB historical cutoffs, AL-607 span attribution and AL-613 claim trajectories.

This extension does not create another causal model, execution trace, input manifest, provenance graph, evidence store, counterfactual engine or verifier. It requires the reviewer to distinguish why IThink produced a clause, why the clause is true or supported, and why a decision is normatively justified. A complete production-cause finding cannot establish truth or normative legitimacy. The companion [EXP-631-CRCA](../experiments/631_AL631_COGNITIVE_REASONING_CAUSAL_ATTRIBUTION_VALIDATION_PLAN.md) defines 72 prospective scenarios CRCA-001…CRCA-072, all NOT_STARTED.

## 9. Assessment order and dependencies

The procedures are not a mandatory single linear pipeline. Identity and provenance are prerequisites for all semantic findings. Semantic-unit extraction precedes terminology, typing, flow and invariant assessment. Control-flow reconstruction precedes reachability and progress assessment. Failure/recovery analysis depends on operation and state identification. Final disposition depends on coverage, evidence admissibility and finding status. For answer-chain assessments, AL631.28 precedes source and transformation binding; AL631.29–31 establish source use and step preservation; AL631.32–33 reconcile branches and corrections; AL631.34 determines bounded chain closure; AL631.35 checks final answer coverage. For decision-process reconstruction, AL631.36 pins the subject; AL631.37–38 establish framing and actual context; AL631.39–40 assess branches and selection; AL631.41–42 assess continuity and feedback; AL631.43 checks the resulting explanation. For research-cycle assurance, AL631.44 verifies the gap; AL631.45 assesses question discrimination; AL631.46 checks method suitability and authority; AL631.47 assesses value-policy justification; AL631.48 checks actual acquisition integrity; AL631.49 compares predictions and observations; AL631.50 checks model-change and independent-confirmation evidence; AL631.51 assesses closure and residual unknowns. For world-model adequacy assurance, AL631.52 pins purpose and scope; AL631.53 assesses entity/concept coverage; AL631.54 checks relation semantics; AL631.55 assesses hierarchical and cross-scale composition; AL631.56 checks observability and latent-state boundaries; AL631.57 assesses dynamic/predictive/causal fit; AL631.58 checks transfer and domain boundaries; AL631.59 reconciles discrepancies and routes them to canonical owners. These are dependency constraints, not a requirement to execute unrelated procedures or a new scheduler. For world-model-to-decision consumption assurance, AL631.60 pins the decision episode and actual model consumption; AL631.61 traces model claims into plan inputs; AL631.62 checks decision-time applicability; AL631.63 verifies uncertainty preservation; AL631.64 assesses causal consequence support for plan ranking; AL631.65 checks freshness, divergence and replanning-trigger fidelity; AL631.66 audits the decision-to-action authority barrier; AL631.67 reconciles expected and observed outcomes and routes defects. These procedures assess AL-027/028/032/071/072/075/076/079/080/081/100/101 and do not replace their owners. For end-to-end cognitive-cycle assurance, AL631.68 traces observations through grounding and canonical world-state update; AL631.69 checks goal/intention origin and state grounding; AL631.70 checks intention-to-plan continuity and alternative discrimination; AL631.71 verifies exact action identity and authorization commitment; AL631.72 checks execution-to-observation feedback; AL631.73 traces discrepancies through competing causal explanations and owner-controlled model revision; AL631.74 checks experience-to-competence learning governance; AL631.75 evaluates repeated-cycle identity continuity and evidence-based, task-bounded improvement. These procedures compose AL-113/114/115/147/148/170/171, AL-027/032/071/072/075/076/079/080/028/058/064/081, AL-100/101/123/131/142/144, AL-588/602/615/626/627 and AL-050/130/600 without replacing any owner or creating a second cognitive state store.

The assessment may revisit a procedure when a previously unresolved definition becomes available. Every revisit creates a new assessment revision linked to the prior one; it does not overwrite historical findings. AL-443/600 own knowledge revision and history semantics; AL-627 owns cross-owner publication and recovery.

## 10. Read-only projections

The assessment may expose 74 read-only projections: (1) target identity; (2) provenance chain; (3) source-span inventory; (4) terminology occurrences; (5) typed-value flow; (6) atomic claim map; (7) precondition coverage; (8) postcondition observability; (9) branch inventory; (10) control-flow reachability; (11) termination obligations; (12) invariant initiation/preservation; (13) contradiction candidates; (14) assumption dependencies; (15) causal/order claims; (16) temporal/resource constraints; (17) environment boundary; (18) failure/recovery coverage; (19) information-loss map; (20) side-effect/authority boundary; (21) evidence/uncertainty map; (22) applicability envelope; (23) manual walkthrough record; (24) implementation correspondence; (25) change/coverage impact; (26) bounded integrity receipt; (27) final-answer span inventory; (28) source-use bindings; (29) transformation-path projection; (30) step-preservation findings; (31) branch/synthesis coverage; (32) correction-impact projection; (33) claim-level derivation closure; (34) final-answer traceability handoff; (35) pinned decision-process target manifest; (36) task/goal framing assessment; (37) decision-point context reconciliation; (38) candidate/alternative branch history; (39) decision-selection fidelity; (40) interruption/resume continuity; (41) outcome-feedback continuity; (42) cognitive-process reconstruction assurance handoff; (43) task-relevant knowledge-gap assessment; (44) research-question discrimination assessment; (45) acquisition-method suitability and authority; (46) information-value and exploration-policy justification; (47) observation/acquisition integrity; (48) prediction-observation and hypothesis-discrimination assessment; (49) model-change and independent-confirmation assurance; (50) research-cycle closure and residual-unknowns handoff; (51) pinned world-model purpose/domain/temporal boundary; (52) entity/concept/category coverage; (53) relation semantics and constraints; (54) hierarchical/compositional/cross-scale adequacy; (55) observability and latent-state coverage; (56) dynamic/predictive/causal model adequacy; (57) abstraction transfer and domain generalization; (58) discrepancy reconciliation and canonical-owner routing; (59) pinned decision episode and actual model consumption; (60) model-claim-to-plan-input lineage; (61) decision-time applicability envelope; (62) uncertainty preservation into decision evaluation; (63) causal-consequence support for plan ranking; (64) temporal freshness, divergence and replanning-trigger fidelity; (65) decision-to-action authority-barrier audit; (66) expected-versus-observed outcome reconciliation and owner routing; (67) perception-to-world-state evidence lineage; (68) world-state-to-goal/intention grounding; (69) intention-to-plan-to-choice continuity; (70) decision-to-authorized-action identity; (71) execution-to-observation feedback; (72) discrepancy-to-causal-revision lineage; (73) experience-to-competence governance; (74) repeated-cycle integrity and bounded improvement.

Each projection is derived from canonical source artifacts and the current assessment record. It is not a new source of truth and must retain the exact references and restrictions of its inputs. The complete 660-invariant catalogue and 66 projection identifiers are defined in [AL-631 integrity invariants and projections](../experiments/631_AL631_PROCEDURE_INTEGRITY_INVARIANTS_AND_PROJECTIONS.md); the scenario-specific validation designs are in [EXP-631](../experiments/631_AL631_COGNITIVE_PROCEDURE_INTEGRITY_VALIDATION_PLAN.md).

## 11. Explicit non-goals

AL-631 does not create a second cognitive identity, verifier agent, global contradiction database, belief-revision operator, truth-maintenance system, canonical dependency graph, proof database, theorem prover, SMT solver, model checker, code generator, test runner, workflow engine, scheduler, action controller, authorization service or runtime monitor. It does not edit specifications, select which conflicting belief is true, decide stakeholder intent, invent missing environment behavior, authorize deployment or certify safety. It does not replace AL-055, AL-064, AL-065, AL-113, AL-123, AL-131, AL-132, AL-133, AL-134, AL-142, AL-144, AL-147, AL-148, AL-163, AL-164, AL-170, AL-171, AL-442, AL-443, AL-599, AL-600, AL-602, AL-626, AL-629 or AL-630.

## 12. Maturity and acceptance gate

**Maturity: L1 documentary specification.** All planned EXP-631 scenarios remain NOT_STARTED until executed and reviewed. Document structure, invariant enumeration and scenario counts do not establish semantic correctness. Any future executable implementation requires separate authorization, explicit owner interfaces, bounded resource behavior, reproducible counterexamples, independent evidence admission and a safe failure mode. No CI, GitHub Actions, database migration, runtime integration or automatic specification repair is included in this stage.
