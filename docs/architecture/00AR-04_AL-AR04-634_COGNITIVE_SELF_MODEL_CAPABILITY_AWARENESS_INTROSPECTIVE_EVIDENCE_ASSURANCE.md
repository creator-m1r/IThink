# AL-AR04-634 — Unified Cognitive Self-Model, Capability Awareness and Introspective Evidence Assurance

**Maturity:** L1 — documentary architecture and assurance specification. No runtime conformance, implementation, experiment or certification is claimed.
**Status:** proposed specification, stacked on AL-AR04-633.
**Architectural class:** read-only, evidence-centered assurance of the existing unified system self-model.
**Normative owners:** [Unified Mind Constitution](00_UNIFIED_MIND_ARCHITECTURE_CONSTITUTION.md); [AL-AR04-073 Unified Cognitive Runtime](00AR-04_AL-AR04-073_UNIFIED_COGNITIVE_RUNTIME_FUNCTIONAL_SKILL_INVOCATION_SHARED_STATE_LONG_TERM_MEMORY.md); [00AR Unified Interface Map](00AR_UNIFIED_INTERFACE_MAP_AND_FUNCTIONAL_SYSTEM_INTERACTION.md); AL-435 metacognitive/epistemic evaluation; AL-105 confidence/calibration; AL-107 uncertainty/ignorance; existing memory, learning, provenance and accountability owners.

## 1. Purpose

AL-634 assesses whether IThink's already-defined technical self-model is accurate, bounded, versioned, evidence-linked and explicit about its limitations. The subject is not a claim of subjective self-awareness. The subject is the system's documented knowledge of its own identity/configuration, skills, capabilities, competence boundaries, dependencies, tools, operating conditions, observable processes, errors, calibration and unknowns.

The Constitution already defines one Cognitive Identity and one unified Long-Term Memory containing a self-model. AL-AR04-073 already defines the self-model as system version, verified skills, limitations, change history and known errors, and defines the Skill Registry/passport as the canonical source of capability contracts and competence evidence. The 00AR interface map already provides process-trace, self-explanation, competence-boundary, independent-quality-assessment, transfer-assessment, meta-assessment-conflict and metacognitive-cycle identifiers. AL-634 consumes and assesses those owners' artifacts; it does not duplicate their data model or mechanisms.

## 2. Architectural ownership and non-duplication

IThink remains one Cognitive Identity, one unified cognitive system, one canonical Long-Term Memory and one accountable cognitive loop. A self-model is a versioned technical representation within that existing memory and identity—not a second subject, hidden executive, autonomous observer or independent agent.

Canonical owners retain their responsibilities:

- **Unified Mind Constitution:** one Cognitive Identity, unified system, self-model as part of Long-Term Memory, governed learning and accountability.
- **AL-AR04-073:** self-model memory contract, Skill Registry, skill passports, capability evidence, skill runtime and Metacognitive Monitor.
- **00AR interface map, 00T-8 / section 29:** process traces, self-explanations, competence boundaries, independent quality assessments, transfer assessments, meta-assessment conflicts and metacognitive-cycle lifecycle.
- **AL-435:** epistemic/metacognitive evaluation, explanation fidelity, evidence dependence and competence/understanding assessment.
- **AL-105 / AL-107:** confidence/calibration and uncertainty/ignorance semantics.
- **Existing provenance and memory owners:** source lineage, version history, record lifecycle, validation and controlled consolidation.
- **AL-588 and learning/consolidation owners:** approved capability/skill change, transfer assessment, regression and rollback.
- **AL-632 / AL-633:** continuity, cross-scale coordination, executive regulation and attention assurance.

AL-634 is a read-only assurance consumer. It may create temporary comparison tables in an assessment report, but it does not create a canonical self-model schema, second identity, competence registry, capability graph, provenance graph, introspection store, calibration engine, evaluator, skill registry, memory, world model, executive controller or independent mind.

## 3. Self-model claim classes

For assessment only, claims are grouped by their existing owner and source artifact:

1. **Identity and configuration:** Cognitive Identity, build/configuration, runtime, enabled policies and represented deployment state.
2. **Skills and procedures:** skill IDs/versions, contracts, task families, preconditions, contraindications, dependencies, resources, maturity and test evidence.
3. **Competence and operating envelope:** supported tasks/domains/conditions, prerequisites, exclusions, failure boundaries, transfer and untested regions.
4. **Tools and external dependencies:** tool availability, access permissions, external model/API versions, hardware/runtime dependencies and failure modes.
5. **Observability and process knowledge:** what is directly instrumented, externally reported, inferred, reconstructed or NOT_OBSERVABLE; trace completeness and explanation fidelity.
6. **Reliability and metacognitive evaluation:** claim-bound confidence, calibration reference classes, independent outcome evidence, evaluator dependence and conflicts.
7. **Limitations and ignorance:** known failures, missing prerequisites, unknowns, unobserved regions, data gaps and structural limits of coverage.
8. **History and change:** version lineage, supersession, drift, revalidation, corrections, retractions, rollback and unresolved claims.

These are assessment categories, not a new persistent schema or taxonomy. The canonical owner may use richer representations; AL-634 must not flatten or replace them.

## 4. Epistemic and evidence distinctions

- **Declared:** present in a configuration, passport, policy or self-description; declaration alone is not proof of behavior.
- **Observed:** recorded by an identified instrument, runtime event or external measurement within a stated scope.
- **Demonstrated:** supported by an executed task/evaluation with inputs, conditions, version, outcome and failure accounting.
- **Independently assessed:** evaluated using a method and evidence lineage sufficiently independent of the claim producer; independence must be justified, not asserted by role label.
- **Inferred:** derived from observable effects or dependencies, with assumptions and alternative explanations preserved.
- **Historical:** valid only for a prior version, time interval or environment.
- **Disputed / unsupported / unknown / NOT_OBSERVABLE:** unresolved statuses that must not be silently promoted to confirmed knowledge.

Self-report, observed behavior, measured performance, competence, confidence, calibration, mechanism-level introspection and subjective consciousness are different claims. Evidence for one does not automatically establish another. No finite inventory proves that all unknown unknowns have been enumerated.

## 5. Assessment procedures

### AL634.01 — Canonical self-model identity, scope and revision integrity

**Purpose:** Assess whether every self-model claim refers to the one canonical IThink Cognitive Identity and to a reproducible system/configuration/runtime snapshot, without treating deployment instances or external collaborators as additional internal identities.

**Inputs:** Cognitive Identity and configuration revisions; deployment/build manifests; AL-632 continuity evidence; AL-AR04-073 self-model memory contract; Working State and task context; canonical 00AR process-trace and self-explanation references.

**Operations:**
1. Resolve the self-model artifact through the existing canonical Long-Term Memory and Cognitive Identity interfaces; reject parallel or locally authoritative copies as canonical.
2. Pin the system identity, software/configuration revision, runtime environment, enabled skills, tool adapters, policy versions and observation interval represented by the model.
3. Compare every self-description claim with the exact identity/configuration revision and determine whether it is current, historical, externally supplied, inferred or unobserved.
4. Check whether deployment replicas, worker processes, external models and human collaborators are represented with the correct internal/external boundary and lineage.
5. Trace self-model updates to the existing memory/learning governance path, including validation, approval, versioning, supersession and rollback evidence.
6. Emit a read-only identity/scope integrity assessment; do not create a new identity, self-model store, canonical snapshot or update transaction.

**Output:** An evidence-linked assessment of canonical self-model reference, Cognitive Identity, represented configuration, revision coverage, internal/external boundary correctness and unresolved claims.

**Failure and recovery:** If the canonical self-model owner, identity mapping or configuration snapshot cannot be resolved, return SELF_MODEL_SCOPE_UNRESOLVED. Do not reconstruct a replacement identity or infer the active configuration from a display name.

**Verification obligation:** An independent reviewer can reproduce which one system identity and exact configuration the self-model describes, which facts are current versus historical, and which claims cannot be observed.

### AL634.02 — Capability inventory and skill passport evidence coverage

**Purpose:** Assess whether capability claims are grounded in the existing AL-AR04-073 Skill Registry and complete skill passports, including task classes, inputs, preconditions, dependencies, resources, maturity, competence evidence, tests, compatibility and known failures.

**Inputs:** Canonical Skill Registry entries and skill passports; skill IDs/versions; task classes; capability evidence; preconditions/contraindications; dependencies and resource requirements; test/evaluation results; runtime/tool availability; skill change history.

**Operations:**
1. Enumerate the relevant capability claims in the canonical self-model and resolve each to an existing skill_id and exact skill version or to an explicitly non-skill system capability.
2. Compare each skill passport against the required contract fields: purpose, task family, input schema, preconditions, contraindications, output contract, procedure, memory permissions, dependencies, resources, completion criteria, independent verification, errors/recovery, maturity, evidence, tests, compatibility and change history.
3. Check whether every claimed capability has task-level evidence appropriate to its maturity and whether the evidence is attached to the exact skill revision under assessment.
4. Identify missing, stale, failed, unexecuted, inaccessible or incompatible skills and distinguish capability absence from unavailable data, permission denial, runtime outage and unsupported input.
5. Inspect whether tool-assisted, externally delegated and internally executed performance are represented separately, including the identity/version and failure modes of external dependencies.
6. Produce a coverage matrix of claimed capability versus passport/evidence status; do not add skills, rewrite passports or promote capability maturity.

**Output:** A read-only capability coverage matrix linking each claim to canonical skill passport, exact version, supported task family, prerequisites, evidence, maturity, dependencies and missing coverage.

**Failure and recovery:** If the registry or passport is missing, ambiguous or stale, return CAPABILITY_INVENTORY_INCOMPLETE. A skill name, natural-language description or one successful demonstration is not sufficient evidence of competence.

**Verification obligation:** Each capability claim is traceable to a versioned skill contract and evidence set; untested, experimental, unavailable and unsupported capabilities remain visibly distinct.

### AL634.03 — Competence boundary and operating-envelope reconstruction

**Purpose:** Assess whether competence claims state the task, domain, conditions, inputs, scale, operating envelope, prerequisites, exclusions and extrapolation limits actually supported by evidence.

**Inputs:** Canonical competence_boundary_id and skill passport; AL-435 competence/metacognitive records; task/evaluation datasets; positive, negative, boundary and counterexample cases; environmental and input conditions; transfer_assessment_id; known failure history.

**Operations:**
1. Resolve each competence boundary through the existing 00AR competence_boundary_id and canonical owner; do not create a parallel taxonomy or competence registry.
2. Reconstruct the validated operating envelope from task family, domain, input distributions, scale, environment, toolchain, versions, prerequisites and evaluation conditions.
3. Compare positive examples with negative, boundary, adversarial, missing-input and out-of-distribution cases; record where evidence is absent rather than treating absence as success.
4. Inspect every cross-domain or cross-version transfer claim against existing transfer_assessment_id evidence, target-domain tests and known differences in assumptions or mechanisms.
5. Separate component-level competence from end-to-end task competence and separate unaided performance from performance requiring tools, external services or human intervention.
6. Report the supported region, unsupported region, known failure boundary and untested region with exact evidence and uncertainty; do not broaden or narrow the canonical boundary.

**Output:** A read-only competence-envelope assessment with supported task/domain/condition regions, prerequisite dependencies, excluded regions, counterexamples, transfer evidence and untested areas.

**Failure and recovery:** If the target task class, reference conditions or competence-boundary owner is missing, return COMPETENCE_ENVELOPE_UNRESOLVED. Do not infer universal ability from benchmark labels or isolated success.

**Verification obligation:** An independent reviewer can distinguish demonstrated capability, conditional capability, tool-dependent capability, failed capability and unknown capability for the exact operating conditions.

### AL634.04 — Introspective observability and process-trace fidelity

**Purpose:** Assess which aspects of internal processing are directly instrumented, indirectly inferred, externally observed or unavailable, and whether self-explanations faithfully align with the recorded process trace without claiming complete introspective access.

**Inputs:** 00AR process_trace_id, process_step_id and self_explanation_id; trace_completeness and epistemic statuses; runtime instrumentation specification; tool/model interface outputs; event and execution receipts; known unobservable boundaries; AL-435 explanation-fidelity obligations.

**Operations:**
1. Pin the exact process trace, execution, model/skill version, instrumentation version, input and output artifacts being assessed.
2. Classify each claimed process step as directly observed, instrumented event, externally reported, inferred from outputs, reconstructed narrative, unavailable or NOT_OBSERVABLE.
3. Compare the self-explanation step-by-step with recorded process_step_id entries, inputs, methods, assumptions, intermediate outputs, checks, errors and strategy changes.
4. Identify omitted events, lossy summaries, instrumentation gaps, causal ambiguities and explanation details unsupported by the trace; do not infer hidden computations from fluent retrospective prose.
5. Check whether claims about internal model state or mechanisms are supported by an appropriate measurement method rather than by generated self-report alone.
6. Emit a trace-fidelity and observability assessment that preserves both the useful explanatory content and explicit limits; do not claim transparent access to all internal computation.

**Output:** A read-only observability map and explanation-fidelity assessment, with trace completeness, evidence class per claim, mismatches, missing steps, causal limits and NOT_OBSERVABLE regions.

**Failure and recovery:** If trace instrumentation, process identity or explanation lineage is missing, return INTROSPECTION_EVIDENCE_INSUFFICIENT. A plausible explanation cannot fill absent trace data.

**Verification obligation:** Every introspective statement can be classified by evidence type and aligned or explicitly marked unaligned with the trace; unobservable processes remain unknown rather than invented.

### AL634.05 — Self-assessment calibration and evaluator independence

**Purpose:** Assess whether system self-assessments of capability, confidence and reliability predict actual outcomes in the declared scope, and whether evaluator independence is genuine rather than duplicated self-report or shared-source agreement.

**Inputs:** AL-435 metacognitive records; AL-105 confidence/calibration outputs; AL-107 uncertainty/ignorance records; independent_quality_assessment_id; calibration_dataset_id; task-level predictions and outcomes; evaluator identity/method/source lineage; meta_assessment_conflict_id.

**Operations:**
1. Bind every self-assessment to an exact claim, task, domain, system/skill version, context, predicted outcome and time of assessment.
2. Resolve the declared calibration dataset, reference class, inclusion rules, sample size, outcome adjudication, evaluation window and missing/censored cases.
3. Compare confidence and capability estimates with observed correctness, task success, error severity and failure frequency using the existing owner-defined metrics; do not invent a universal scalar.
4. Trace evaluator inputs, model/version, data, method, source dependencies and shared assumptions; classify an assessment as independent, partially dependent, self-evaluation or independence unknown.
5. Check calibration stability across task difficulty, domain, tool availability, distribution shift and system revisions; avoid transferring calibration to untested conditions.
6. Preserve conflicting meta-assessments and route them through the existing owner; report insufficient data or evaluator dependence rather than averaging away disagreement.

**Output:** A read-only calibration and independence report linking self-assessment claims, outcome samples, reference classes, metrics, evaluator dependencies, drift and unresolved conflicts.

**Failure and recovery:** Without a valid outcome sample, suitable reference class or defensible evaluator independence, return SELF_ASSESSMENT_UNCALIBRATED or EVALUATOR_INDEPENDENCE_UNKNOWN. Do not manufacture confidence corrections.

**Verification obligation:** Self-report, observed performance, calibration, evaluator independence and outcome quality are represented separately; every numerical conclusion has a declared sample and applicability boundary.

### AL634.06 — Limitations, ignorance and capability-gap completeness

**Purpose:** Assess whether known limitations, unknown prerequisites, unavailable tools, data gaps, structural ignorance and unresolved failure modes are represented without claiming an exhaustive inventory of all unknown unknowns.

**Inputs:** AL-107 uncertainty/ignorance records; skill passport contraindications and failure modes; runtime/tool availability and permissions; task preconditions; memory coverage and freshness; open questions and missing evidence; error and incident history.

**Operations:**
1. Collect limitation and ignorance claims from their canonical owners, preserving each source, scope, revision and epistemic status.
2. Compare task requirements with skill prerequisites, data availability, memory coverage, tool access, permissions, runtime health, environmental assumptions and required verification capability.
3. Distinguish known limitation, known unknown, missing record, unobserved region, unavailable resource, permission denial, unsupported task, and genuinely unenumerated unknown unknown.
4. Inspect whether repeated failures, near misses, exceptions, unresolved incidents and counterexamples have been reflected in the existing limitation/competence records or remain unintegrated.
5. Check for unjustified completeness claims such as 'all limitations known', 'all tools available' or 'no unknowns'; require a declared search/inspection scope for any coverage statement.
6. Report capability gaps and limitation coverage with owner routing and evidence freshness; do not invent a new ignorance map or silently convert unknown to false.

**Output:** A read-only limitation and capability-gap coverage assessment with known/unknown/unobserved categories, missing prerequisites, unavailable dependencies, unresolved failures and coverage bounds.

**Failure and recovery:** If source coverage, task requirements or limitation owners are incomplete, return LIMITATION_COVERAGE_INCOMPLETE. No assessment can prove that every unknown unknown has been enumerated.

**Verification obligation:** The reviewer can distinguish 'not present', 'not found in inspected scope', 'not observable', 'not yet tested' and 'unknown whether present'; completeness claims are bounded.

### AL634.07 — Self-model change, drift and dependency impact assurance

**Purpose:** Assess whether changes to code, skills, models, tools, data, configuration, memory schemas and operating environments invalidate or require revalidation of self-model claims and competence evidence.

**Inputs:** Cognitive Identity/configuration and build revisions; skill/model/tool version histories; dependency manifests; deployment and environment changes; memory/schema revisions; outcome drift and incident evidence; supersession and rollback receipts.

**Operations:**
1. Reconstruct the before/after system configuration and exact changed components from canonical version and provenance records.
2. Identify self-model claims, skill passports, competence boundaries, calibration samples, explanation instrumentation and dependent decisions that reference changed components.
3. Assess whether each affected claim remains valid, requires partial revalidation, is stale, is superseded or cannot be evaluated because dependency evidence is missing.
4. Check whether rollback, compatibility and migration evidence restore the prior claimed operating envelope or whether a rollback itself changes the environment.
5. Inspect whether silent changes to external models, APIs, datasets, tools or runtime policies are represented as dependency changes rather than attributed to the system's own competence.
6. Emit a read-only impact and revalidation obligation assessment; do not update versions, invalidate records, roll back software or trigger retraining.

**Output:** A read-only change-impact matrix linking changed components to affected self-model claims, evidence freshness, compatibility, revalidation requirements and owner disposition.

**Failure and recovery:** If a dependency version or change lineage cannot be established, return SELF_MODEL_DRIFT_UNRESOLVED and treat dependent claims as not currently revalidated.

**Verification obligation:** Every assessed claim can be traced to the versions and dependencies on which its evidence relied, and material changes produce explicit owner-routed revalidation obligations.

### AL634.08 — Unified self-explanation, contradiction and accountability reconstruction

**Purpose:** Assess whether the system's overall self-description is internally consistent, evidence-aligned and accountable across identity, skills, competence, limitations, tools, runtime behavior and historical revisions.

**Inputs:** Canonical self-model snapshot and claim set; Cognitive Identity and version lineage; skill passports and competence boundaries; process traces and self-explanations; AL-435 meta-assessment conflicts; error/incident history; source provenance and owner dispositions.

**Operations:**
1. Assemble a disposable assessment view of existing self-model claims by referencing canonical records; do not persist a second graph or registry.
2. Check cross-claim consistency: claimed capability versus skill passport, competence boundary, tool availability, runtime permissions, observed failures and current configuration.
3. Trace each high-impact self-description to source evidence, process activity, evaluator, time, revision, uncertainty, limitations and accountable owner.
4. Identify contradictions between current and historical claims, between self-report and observed behavior, between skill maturity and claimed reliability, and between known limitations and advertised capability.
5. Verify that corrections, supersession, retraction and unresolved conflicts preserve historical provenance and do not erase prior failed claims or dissenting assessments.
6. Produce an integrated accountability report that separates verified self-knowledge, conditional claims, disputed claims, unsupported claims and NOT_OBSERVABLE regions.

**Output:** A read-only integrated self-model assurance report with cross-claim consistency, evidence lineage, accountable ownership, historical change, contradiction disposition and explicit epistemic limits.

**Failure and recovery:** If a claim cannot be resolved to a canonical owner or supporting evidence, retain it as unsupported/unresolved. Do not create a replacement self-model or decide the substantive truth of an owner-controlled claim.

**Verification obligation:** An independent reviewer can reconstruct why each assessed self-description is accepted, bounded, disputed or unknown, and can trace every correction without losing the prior record.

## 6. Global assurance obligations

- Every self-model claim is pinned to one Cognitive Identity, exact system/skill/configuration revision, task context, time interval and canonical owner.
- Capability claims require version-specific skill passports and outcome evidence appropriate to the claimed task family and maturity.
- Competence boundaries explicitly preserve tested, untested, failed, conditional, tool-dependent and out-of-distribution regions.
- Process explanations distinguish direct observation, instrumented events, inference, narrative reconstruction and NOT_OBSERVABLE operations.
- Self-assessment is compared with independently adjudicated outcomes where available; shared data, models, evaluators and assumptions are recorded as dependencies.
- Configuration, model, tool, skill, data and environment changes trigger owner-routed evidence-freshness and revalidation assessment; AL-634 itself does not invalidate or update canonical records.
- Missing records, unknown dependencies and unknown unknowns remain bounded limitations; no claim of exhaustive self-knowledge is permitted.
- Every discrepancy preserves original claim, evidence, counterevidence, historical version and owner disposition.

## 7. Explicit non-goals

AL-634 does not create or own a second Cognitive Identity, self-model, self-observer, introspection agent, competence/capability registry, skill passport, world model, provenance graph, epistemic graph, calibration dataset, confidence estimator, evaluator, memory store, metacognitive controller or executive authority. It does not introspect hidden model states without instrumentation, infer consciousness, change skill maturity, certify competence, revise self-model claims, update memory, retrain models, alter runtime/tool access, authorize actions or automatically repair capabilities.

## 8. Maturity

L1 documentary assurance specification. Runtime self-model quality must be established through owner-contract mapping, instrumentation review, representative task evaluation, independent outcome adjudication, drift analysis and controlled regression. This document alone demonstrates none of those runtime properties and makes no AGI, consciousness, safety-certification or implementation-conformance claim.
