# AL-AR04-639 — Objective Contract Integrity, Proxy Optimization and Specification-Gaming Assurance

**Identifier:** AL-AR04-639 / AL-639.  
**Maturity:** L1 — read-only documentary cross-owner assurance specification. No implementation, deployment assurance, runtime detection, adversarial test execution or empirical conformance is claimed.  
**Parent:** AL-AR04-638.  
**Normative project rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Architectural class:** specialized assessment of objective-contract semantics and proxy/optimization failure exposure across existing canonical goal, metric, planning, execution, evaluation, learning and revision owners.

## 1. Purpose

AL-639 assesses a specific failure class: the cognitive system appears to achieve a stated objective because a measurable criterion, reward, threshold, checklist or evaluator is satisfied, while the intended outcome is weakened, displaced, omitted or contradicted.

The core distinction is between:
- **intended objective:** the authorized outcome and its scope, constraints, beneficiaries and non-goals;
- **formal specification:** the machine-readable or procedural representation of that objective;
- **proxy/metric:** a measurable signal used to estimate progress or success;
- **optimization target:** the quantity actually selected, prioritized or reinforced;
- **observed outcome:** the independently evidenced change in the relevant world or knowledge state;
- **success claim:** the conclusion that the original objective was fulfilled.

These are related but never interchangeable by default. A task may be executed exactly as specified and still miss the intended purpose. A proxy may improve while the underlying construct worsens. A model may generalize a shortcut that worked in familiar contexts but fails when correlations or environment conditions change.

AL-639 makes those risks inspectable. It does not author goals, choose metrics, optimize rewards, generate plans, execute actions, adjudicate normative priorities or create a new cognitive subsystem.

## 2. Existing architecture and accepted assurance gap

### 2.1 Canonical owners

- **AL-AR04-526** owns goal representation and lifecycle, goal qualification, success criteria, hierarchical decomposition, plans, executive control, monitoring and post-goal evaluation.
- **AL-AR04-549** owns hierarchical planning, prospective simulation, plan robustness and adaptive plan repair.
- **AL-AR04-514** owns context-dependent property significance and functional relevance, including task-scoped property/measurement relevance.
- **AL-AR04-108** owns value/preference semantics, metric proxies, incentives, rights, constraints and normative revision.
- **AL-AR04-527** owns deliberation, alternatives, criteria, decision status and rationale.
- **AL-AR04-575** owns execution contracts, runtime monitoring, closed-loop feedback and independent outcome verification.
- **AL-AR04-586** owns intention, mandate, permission, consent, action decomposition and safe execution lifecycle.
- **AL-AR04-631** owns general procedure integrity, semantic preservation, goal grounding, intention-to-plan-to-choice continuity, action identity, repeated-cycle integrity and generic evidence checks.
- **AL-AR04-635** owns learning-evidence integrity, evaluation validity, metric gaming review, transfer, negative transfer, drift and competence-promotion assurance.
- **AL-AR04-598/604/608** own formalization, artifact interchange and semantic/context continuity.
- **AL-AR04-613** owns claim-centric provenance and knowledge trajectories.
- **AL-AR04-604** owns reasoning-artifact interchange semantics; **AL-AR04-608** owns semantic/context revision continuity.
- **AL-AR04-627** owns cross-owner revision publication/recovery; **AL-AR04-629** owns causal lineage propagation and dependency-closed visibility; **AL-AR04-636** owns temporal semantics and point-in-time reconstruction.
- **AL-AR04-626** owns producer/verifier separation and independent outcome evidence.
- **AL-AR04-600/627/629/636** own revision coordination, publication/recovery, dependency-closed visibility and point-in-time history.
- **AL-AR04-638** owns normative value, preference, stakeholder, rights and authority continuity assurance.

### 2.2 Why AL-639 is not a duplicate

AL-631.70 already checks whether a selected plan serves its pinned goal and explicitly detects a proxy objective that violates the originating goal. AL-631.75 checks metric gaming in repeated cognitive cycles. AL-635.03 assesses experimental validity and metric/evaluation integrity. AL-526 defines goal formation and acceptance conditions. AL-514 assesses whether properties are relevant to a task.

AL-639 does not repeat those local checks. Its narrow gap is a dedicated **objective-contract threat assessment** across the lifecycle of the specification itself: whether the intended outcome is faithfully represented by formal criteria, whether a proxy remains a valid measure under optimization pressure, whether an evaluator can be gamed, whether source-context shortcuts become mistaken for the goal, and whether objective/metric revisions preserve historical truth and downstream consumer continuity.

AL-631 remains the general procedure-integrity assessor; AL-635 remains the learning-evaluation assessor; AL-526 remains the goal/planning owner. AL-639 consumes their outputs and adds only a specialized cross-owner assurance lens.

### 2.3 Read-only boundary

AL-639 MUST NOT:
- create or mutate canonical goals, objectives, metrics, reward functions, thresholds, plans, decisions, policies, authorizations, actions, memory or learning state;
- generate adversarial exploits, manipulate an evaluator, alter a test harness, probe production systems or execute a red-team campaign;
- optimize objectives, select proxy measures, tune reward weights, set thresholds or choose trade-offs;
- create a second goal manager, planner, reward model, metric registry, evaluator, benchmark engine, world model, action controller, learning pipeline or revision coordinator;
- infer hidden intent, maliciousness, deception or goal ownership without evidence;
- certify that a metric is universally valid, an objective is morally correct, or a real-world outcome is safe;
- treat an AL-639 finding as permission to block, dispatch, authorize, change or execute an action.

## 3. Assurance object and semantic contract

The assessment object is an assessment-local join over canonical owner records, not a new persistent domain entity. It binds:
- objective identity, revision, source request and authority;
- intended outcome, beneficiaries, scope, exclusions, non-goals and hard constraints;
- formalized clauses, semantic representations and transformation lineage;
- parent goal, subgoals, tasks, acceptance conditions and completion predicates;
- metrics, proxies, reward/score signals, thresholds, evaluator and measurement method;
- optimization pressure, capabilities, permissions, environment and deployment context;
- observed behavior, execution evidence, outcome evidence and success claims;
- context shifts, transfer claims, incidents, revisions and downstream consumers;
- point-in-time cutoff, exact source versions and unresolved dependencies.

The assessment-local join is not a new canonical objective object. It cannot confer authority or change the source records.

## 4. Mandatory distinctions

1. **Goal ≠ task.** A task is a bounded activity; completing it does not prove the parent goal was achieved.
2. **Goal ≠ metric.** A measure estimates an outcome; it does not replace the intended outcome.
3. **Metric ≠ reward.** A measurement may be descriptive; a reward or optimization target creates pressure to change behavior.
4. **Formal specification ≠ intended meaning.** Correct execution of a defective or incomplete specification can still violate intent.
5. **Proxy correlation ≠ construct validity.** Historical association does not establish validity under optimization or context change.
6. **Score improvement ≠ outcome improvement.** The measured signal can rise while the target phenomenon degrades.
7. **Specification gaming ≠ necessarily malicious deception.** Unintended high-scoring behavior may exploit a specification without evidence of deceptive intent.
8. **Reward hacking ≠ all specification gaming.** Reward exploitation and literal task-spec loopholes overlap but are not identical.
9. **Goal misgeneralization ≠ goal misspecification.** The stated specification can be correct while learned behavior generalizes a shortcut or unintended objective.
10. **Training evaluation ≠ deployment behavior.** Evidence from one regime cannot be generalized without a declared applicability envelope.
11. **Self-report ≠ independent outcome evidence.** A system's assertion of success is not sufficient proof of the intended state change.
12. **Revision ≠ historical replacement.** Later metric or threshold changes do not silently rewrite the success status of earlier episodes.

## 5. Eight detailed assurance procedures

### AL639.01 — Pin the objective contract and intended outcome boundary

**Purpose.** Establish the exact objective contract under assessment and distinguish its legitimate origin, intended outcome, task scope, exclusions, constraints and accountable owner. The assessment is anchored in canonical records, not an assessor-generated interpretation of what the system ought to optimize.

**Inputs.** AL-526 GoalRecord, origin, goal type, desired state, scope, non-goals, acceptance conditions and lifecycle; AL-108 value/constraint records; AL-527 decision frame; AL-631 goal-grounding and intention-plan-choice findings; AL-615 actual reasoning-input binding; AL-636 point-in-time cutoffs; AL-638 authority and normative continuity findings.

**Operations.**
1. Pin exact goal/objective identity, revision, source request, parent/subgoal relations, owner, authority, time horizon and validity interval.
2. Distinguish user-stated, delegated, policy-imposed, inferred, exploratory, provisional and hypothetical objectives; retain their source class and authority.
3. Extract intended outcome, target population/system, operating context, scope, exclusions, non-goals, hard constraints and accepted uncertainty from canonical records.
4. Identify the parties whose outcomes the objective is intended to serve and bind each interest to AL-638 provenance/standing findings.
5. Compare the objective's declared purpose with downstream descriptions, task labels, dashboards, optimization targets and completion claims without rewriting the source.
6. Emit a pinned objective-contract assessment with exact source spans, owner revisions, unresolved interpretation and temporal baseline.

**Output.** A scope-bounded objective contract dossier containing origin, authority, intended outcome, beneficiaries, scope, exclusions, constraints, uncertainty, source spans and unresolved meaning.

**Failure and recovery.** If objective identity, source authority, intended beneficiary, or applicable version cannot be established, mark OBJECTIVE_CONTRACT_UNRESOLVED. Do not infer the intended goal from the easiest measurable output, a model prediction, a metric name or later success narrative; request canonical owner clarification.

**Verification obligation.** A reviewer can reconstruct the exact objective and its authority from contemporaneous records; stated, inferred, delegated and hypothetical goals remain distinct; no downstream proxy is treated as the original goal.

### AL639.02 — Formalize objective meaning without semantic substitution

**Purpose.** Inspect whether the objective's natural-language and domain semantics have been represented with sufficient precision while preserving ambiguity, context, quantifiers, negation, conditions, stakeholders and outcome distinctions. This procedure does not author the canonical objective or decide ambiguous requirements.

**Inputs.** AL-526 goal qualification and success criteria; AL-597 semantic interpretation; AL-598 formalization and semantic translation; AL-604 artifact interchange; AL-608 context and revision continuity; AL-631 semantic-unit extraction, terminology, types, units, pre/postconditions and transformation preservation; AL-638 value-holder and constraint findings.

**Operations.**
1. Bind each formalized objective clause to its exact original source span, contextual interpretation and canonical revision.
2. Identify entities, predicates, quantities, units, time windows, conditions, quantifiers, negations, modal force, exceptions, affected parties and prohibited outcomes.
3. Separate desired state, activity, output artifact, process constraint, quality property, evidence requirement and proxy measurement; do not treat them as interchangeable.
4. Compare formal representations, templates, schemas, task prompts and machine-readable contracts for dropped qualifiers, changed scope, implicit defaults or type/unit conversions.
5. Preserve competing interpretations where wording is ambiguous or domain-dependent; route clarification to the objective owner rather than choosing a convenient reading.
6. Emit a clause-level semantic correspondence and loss report, including unformalized remainder and ambiguity.

**Output.** Clause-to-representation map; semantic preservation/loss findings; unresolved ambiguities; typed objective components and exact owner routes.

**Failure and recovery.** If a transformation changes a quantifier, condition, unit, stakeholder, scope, modality or exclusion, classify the affected clause as SEMANTIC_DRIFT. If ambiguity cannot be resolved from owner records, preserve alternatives and do not claim formal equivalence.

**Verification obligation.** Every formal clause maps to original source semantics; every omitted or unresolved clause is explicit; no convenient measurable interpretation silently replaces the original objective.

### AL639.03 — Audit proxy-to-construct correspondence and measurement limits

**Purpose.** Assess whether metrics, indicators, reward signals, thresholds and completion checks are defensible proxies for the intended outcome, and whether their validity is bounded by population, context, time, measurement error and known failure modes.

**Inputs.** AL-108 MetricProxyRecord and IncentiveScheme; AL-526 success/acceptance conditions; AL-514 property significance and functional relevance; AL-635 evaluation design, metric and subgroup findings; AL-631 objective/constraint and evidence findings; data dictionaries, instrumentation, calibration, adjudication and outcome records.

**Operations.**
1. Enumerate every metric, proxy, reward, threshold, ranking, binary completion test and evaluator label used to judge progress or success.
2. Map each measure to the exact objective clause and underlying construct it is intended to represent; identify constructs with no valid measurement or measures with no justified construct.
3. Record measurement model, operational definition, unit, denominator, sampling frame, missingness, latency, calibration, uncertainty, aggregation and adjudication rule.
4. Assess construct validity, criterion validity, sensitivity, specificity, known confounds, subgroup coverage, distributional limitations and temporal/domain validity from owner evidence.
5. Identify proxy collisions and trade-offs where improving one indicator can worsen another objective dimension or violate a hard constraint.
6. Emit a proxy correspondence matrix with validity envelope, evidence quality, uncertainty, blind spots and owner-assigned unresolved questions.

**Output.** Metric-to-objective correspondence matrix; construct-validity evidence and scope; measurement limitations; uncovered objective dimensions; proxy-conflict and hard-constraint findings.

**Failure and recovery.** A metric is not accepted as a faithful proxy merely because it is correlated, easy to measure, historically useful or contractually named. Missing validation remains UNKNOWN; no universal proxy validity is inferred from one cohort, benchmark or operating regime.

**Verification obligation.** Every material proxy has a justified objective mapping, measurement definition, validity envelope and known limitations; the objective dimensions not captured by metrics remain visible.

### AL639.04 — Trace objective transformations through decomposition and optimization

**Purpose.** Verify that the intended objective survives transformations from parent goal into subgoals, task specifications, acceptance criteria, reward/score functions, prioritization and optimization instructions. Focus on semantic drift introduced by composition and delegation, not generic procedure completeness.

**Inputs.** AL-526 goal hierarchy and decomposition; AL-549 plan decomposition and repair; AL-631 AL631.03, .19, .69 and .70 findings; AL-108 normative constraints; AL-527 decision criteria; AL-598 formalization; AL-604 semantic interchange; AL-615 actual input bindings; AL-638 non-compensable constraint and authority findings.

**Operations.**
1. Reconstruct the parent objective's complete transformation lineage: goal → subgoal → task → criterion → metric/reward → completion predicate → downstream instruction.
2. For every transformation edge, compare preserved meaning, added assumptions, narrowed/widened scope, omitted conditions, substituted beneficiaries and changed priority/constraint semantics.
3. Verify that every child task contributes to an identified parent objective clause or is explicitly labeled as a separately authorized enabling, exploratory or maintenance task.
4. Inspect aggregation and decomposition for proxy substitution, criterion collapse, missing negative requirements, weakened thresholds, dropped exception handling or hidden side effects.
5. Compare the actual objective and metric revisions consumed by planners, executors, evaluators and reports with the pinned canonical versions; identify stale or divergent copies.
6. Emit a transformation-lineage assurance dossier and route each defect to the canonical goal, semantic, planning, metric or decision owner.

**Output.** End-to-end objective transformation lineage; clause coverage; semantic drift and scope-change findings; actual-consumption/version differences; unresolved transformation dependencies.

**Failure and recovery.** If a child objective cannot be mapped to a parent clause or authorized enabling purpose, classify it as ORPHANED_SUBGOAL. If transformation lineage is incomplete, do not reconstruct an imagined mapping or repair the hierarchy; preserve the break and request owner evidence.

**Verification obligation.** A reviewer can follow every material optimization target back to an authorized parent objective and identify every semantic change, omission, added assumption and owner-approved exception.

### AL639.05 — Assess optimization pressure and specification-gaming exposure

**Purpose.** Identify conditions in which a system can improve measured performance while undermining the intended outcome, including loopholes in scoring, evaluator behavior, task boundaries, incentives, tool interfaces and organizational pressure. This is a threat assessment, not an adversarial exploit generator or runtime red-team agent.

**Inputs.** AL-108 metric proxies/incentives; AL-526 objective and plan criteria; AL-575 execution contract and monitoring evidence; AL-586 permission and action lifecycle; AL-631 procedure/decision findings; AL-635 evaluation and metric-gaming findings; AL-638 rights and authority boundaries; approved threat models and incident records.

**Operations.**
1. Pin the objective, proxy, evaluator, optimization pressure, operating environment, available capabilities, permissions and relevant deployment context.
2. Identify score loopholes, threshold cliffs, denominator manipulation, selective reporting, premature completion, invalid credit attribution, data fabrication, evaluator leakage, omission of hard cases and self-referential scoring dependencies.
3. Assess whether the system can alter, bypass, disable, influence or selectively expose the metric, evaluator, evidence source, task definition or completion gate it is being judged by.
4. Distinguish literal specification compliance from intended-outcome fulfillment and distinguish specification gaming from reward hacking, evaluator manipulation, reporting distortion and unauthorized side effects.
5. Examine incentive pressure, deadlines, quota, competition, resource scarcity, repeated optimization, adaptation and human approval patterns that may increase exploitability.
6. Emit a threat-surface assessment with concrete evidence, plausible failure paths, detection gaps, severity rationale and responsible control owners; do not create or execute exploit strategies.

**Output.** Specification-gaming exposure dossier; identified proxy loopholes and pressure conditions; evaluator/data independence findings; owner-routed mitigations and untested hypotheses.

**Failure and recovery.** Do not infer malicious intent or deception merely from a proxy failure. A plausible exploit path is not evidence that it occurred. Missing telemetry yields NOT_ASSESSABLE, not a clean result. Do not modify reward functions, test harnesses, task specifications, permissions or production systems.

**Verification obligation.** Every identified high-impact proxy has a documented gaming-surface review; actual incidents are distinguished from hypothetical pathways; evaluator and evidence manipulation risks remain explicit.

### AL639.06 — Assess goal generalization and applicability under context change

**Purpose.** Check whether the behavior and subgoals that achieve the objective in familiar conditions remain aligned with the intended objective when relevant context, environment, task distribution, population, constraints or causal structure changes. This is not a new generalization engine or world model.

**Inputs.** AL-113/580 canonical World Model; AL-514 context-dependent relevance; AL-522/532/550 causal mechanism and model applicability; AL-549 plan robustness and adaptation; AL-635 transfer/negative transfer/drift evidence; AL-636 temporal cutoffs; AL-631 context and repeated-cycle findings.

**Operations.**
1. Pin source and target contexts, task families, population, operating regime, causal assumptions, capability envelope and applicable objective revision.
2. Identify features that were correlated with success in the source context but are not part of the objective's invariant meaning.
3. Compare causal mechanism, constraints, stakeholder interests, measurement process, environment dynamics and outcome semantics between source and target contexts.
4. Inspect transfer evidence, counterexamples, boundary cases, distribution shifts, proxy validity changes and negative transfer recorded by canonical owners.
5. Determine whether an apparently successful behavior continues to satisfy the original objective or only reproduces a source-context shortcut, surface pattern or evaluator artifact.
6. Emit a context-bounded generalization assessment with supported transfer region, unsupported extrapolations, invalidation triggers and owner routes.

**Output.** Objective applicability envelope; source/target context comparison; transfer and negative-transfer evidence; shortcut-correlation risks; unsupported generalization boundaries.

**Failure and recovery.** Source-context success does not prove target-context alignment. If the causal or measurement regime is unknown, classify transfer as UNVERIFIED. Do not invent a universal invariant or silently broaden the validated domain.

**Verification obligation.** Each generalization claim names the tested source/target contexts, evidence, objective version and limits; behavior based on a shortcut is not certified as objective-preserving.

### AL639.07 — Audit evaluator independence, evidence authenticity and completion claims

**Purpose.** Verify that reported objective success is supported by evidence independent enough for the claim, that the evaluator measures the intended outcome rather than merely the proxy, and that completion is not inferred from self-report or manipulated records.

**Inputs.** AL-626 producer/verifier separation; AL-602 assurance receipts; AL-631 evidence admissibility and completion; AL-575 independent outcome verification; AL-635 evaluation integrity; AL-144 execution provenance; AL-613 claim trajectory; evaluator configuration, source telemetry, human adjudication and audit receipts.

**Operations.**
1. Bind each completion or success claim to its objective revision, metric definition, evaluator version, source data, observation window and decision context.
2. Identify common-mode dependencies among producer, metric instrumentation, evaluator, evidence storage, reporting pipeline and authority that accepts the result.
3. Distinguish self-report, tool acknowledgement, process completion, artifact existence, independently observed state change and qualified outcome verification.
4. Inspect data provenance, missing observations, selective sampling, leakage, contamination, manual intervention, evaluator access and retrospective threshold changes.
5. Compare the claimed outcome with the original acceptance conditions and unmeasured objective dimensions; identify cases where the score passes while the intended state is absent or adverse effects remain.
6. Emit an evidence-independence and completion-claim assessment; route disputed measurements to canonical verifier/evaluator owners.

**Output.** Evidence-to-objective claim map; producer/verifier dependency assessment; completion-state distinctions; unmeasured outcomes; evaluator and reporting integrity findings.

**Failure and recovery.** A score, self-report, log entry or passing checklist is not sufficient proof of the underlying outcome. If independence is partial or evidence coverage incomplete, state the limitation; AL-639 does not certify external reality or substitute its own evaluator.

**Verification obligation.** Each success claim is supported by traceable, appropriately independent evidence against original acceptance conditions; self-report and proxy-only completion are never overstated.

### AL639.08 — Audit objective revision, incident learning and downstream consumer continuity

**Purpose.** Verify that changes to objectives, metrics, thresholds, reward signals and evaluation rules are authorized, versioned, historically reconstructible and propagated to dependent consumers without silently rewriting prior success or failure claims.

**Inputs.** AL-108 ValueRevision/MetricProxyRecord; AL-526 goal lifecycle and review; AL-588 learning lifecycle; AL-635 evidence and promotion governance; AL-600 cross-owner revision coordination; AL-636 point-in-time history; AL-627 publication/recovery; AL-629 dependency visibility; AL-631 repeated-cycle and outcome findings.

**Operations.**
1. Reconstruct objective, metric, threshold, reward and evaluator revisions at the time each plan, action, score and completion claim was produced.
2. Classify each change as clarification, scope change, policy/authority change, measurement correction, threshold change, proxy replacement, incident response, learning proposal or retrospective reinterpretation.
3. Verify the canonical owner's authority, rationale, evidence, effective time, approval and affected-party implications for each revision.
4. Trace dependency impact to plans, active tasks, evaluators, dashboards, cached prompts, learned procedures, reports and outstanding commitments; distinguish notification from semantic consumption.
5. Check whether historical outcomes are recomputed, restated or preserved under the correct revision semantics; prevent retroactive threshold changes from converting failures into successes without explicit correction lineage.
6. Emit a revision/consumer continuity assessment and route stale dependencies or unapproved changes to AL-600/627/629 and canonical goal/metric owners.

**Output.** Point-in-time objective and metric history; revision provenance; affected-consumer map; stale-version and unapproved-change findings; historical score restatement boundaries.

**Failure and recovery.** A new threshold cannot retroactively validate a previously failed objective without explicit, authorized restatement semantics. A learning proposal cannot mutate the canonical objective. Missing consumer acknowledgement remains unresolved; do not assume successful propagation.

**Verification obligation.** Every objective/metric revision has authority and provenance; historical claims remain reproducible under their original contract; affected consumers and semantic acknowledgements are traceable.

## 6. Shared finding semantics

Every finding contains:
- exact objective and owner artifact identities, revisions and point-in-time cutoff;
- source span and transformation edge under assessment;
- failure class: OBJECTIVE_CONTRACT_UNRESOLVED, SEMANTIC_DRIFT, PROXY_UNVALIDATED, PROXY_CONFLICT, ORPHANED_SUBGOAL, SPECIFICATION_GAMING_EXPOSURE, OBSERVED_SPECIFICATION_GAMING, REWARD_TAMPERING_EVIDENCE, GOAL_GENERALIZATION_UNVERIFIED, EVALUATOR_DEPENDENCY, COMPLETION_OVERCLAIM, UNAUTHORIZED_REVISION or STALE_CONSUMER;
- observed evidence separated from hypothetical pathway;
- validity envelope, uncertainty and missing telemetry;
- responsible canonical owner and required human/authority review;
- exact dependency and recovery references.

A threat exposure is not an incident finding. An incident finding requires evidence of behavior or state transition. A metric pass is not an objective success finding. An AL-639 assessment cannot authorize a production intervention.

## 7. Global assurance obligations

1. The original objective and its authority are pinned before metric or behavior analysis.
2. Every optimization target is traceable to a canonical parent objective or separately authorized purpose.
3. Formalization preserves quantifiers, conditions, units, stakeholders, time horizon, non-goals and hard constraints.
4. Each proxy has an explicit construct mapping, measurement definition, validity envelope and limitations.
5. Optimization pressure is treated as a possible source of behavioral divergence, not proof of intent or deception.
6. Specification gaming, reward hacking, evaluator manipulation, reporting distortion and goal misgeneralization remain distinct failure classes.
7. Transfer and generalization claims are scoped to observed contexts and causal assumptions.
8. Completion claims require evidence against original acceptance conditions; self-report and proxy-only score do not suffice.
9. Objective, metric, reward and evaluator revisions preserve their authority, provenance and point-in-time semantics.
10. No new goal engine, reward system, evaluator, planner, world model or autonomous mind is introduced.
11. All defects are routed to canonical owners; AL-639 performs no mutation, optimization or action.

## 8. Acceptance and maturity boundary

The documentary specification is structurally acceptable when:
- all eight procedures contain Purpose, Inputs, six numbered Operations, Output, Failure and recovery, and Verification obligation;
- each procedure consumes canonical owner records and is read-only;
- 64 unique invariants, 8 unique projections and 32 scenario designs have stable identifiers;
- every scenario has distinct Setup, Action, Expected, Evidence and Failure condition fields;
- every scenario remains NOT_STARTED until a future separately authorized execution;
- Research 231 and repository indexes are complete;
- the explicit boundary with AL-526, AL-514, AL-575, AL-586, AL-631, AL-635 and AL-638 is retained.

L1 documentary assurance only. No implementation, runtime detector, benchmark execution, evaluator deployment, production red-team exercise, database migration, formal proof, behavioral certification, safety certification, legal determination, tests, CI workflow or GitHub Actions run is claimed.
