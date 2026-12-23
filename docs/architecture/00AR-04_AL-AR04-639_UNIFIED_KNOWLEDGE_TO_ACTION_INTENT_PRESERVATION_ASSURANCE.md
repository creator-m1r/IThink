# AL-AR04-639 — Unified Cognitive Knowledge-to-Action Integrity and Intent Preservation Assurance

**Identifier:** AL-AR04-639 / AL-639.  
**Maturity:** L1 — read-only documentary cross-owner assurance specification. No implementation, execution, runtime conformance or empirical validation is claimed.  
**Parent:** AL-AR04-638 / PR #405 head.  
**Normative project rule:** \`ITHINK_NO_SIMPLIFICATION = TRUE\`.  
**Architectural class:** assessment-only consumer of canonical intent, knowledge, goal, decision, plan, authorization, action, observation, outcome and revision records.

## 1. Purpose and assurance question

AL-639 specifies how the single IThink Cognitive Identity can inspect whether the meaning of an originating intent remains faithful as knowledge is interpreted, transformed into task representations, connected to goals and decisions, elaborated into plans, passed through authorization boundaries, reflected in actual action records, and evaluated against observed outcomes.

The central assurance question is:

**Can an independent reviewer trace a particular observed outcome and the actions associated with it back to the exact originating intent and its contemporaneous context, and determine whether each intermediate transformation preserved, narrowed, qualified, or explicitly revised that intent without silently substituting another objective?**

A system can preserve an identifier while changing the meaning attached to it. It can preserve a goal label while replacing the requested outcome with a convenient metric. It can produce a plan that is internally coherent but no longer serves the originating purpose. It can execute a technically valid operation that was not the action intended, authorized or permitted. It can report success because a proxy improved while the requested state was never achieved. AL-639 makes these cross-owner discontinuities inspectable.

AL-639 is not a goal generator, decision maker, planner, scheduler, action controller, authorization service, execution engine, reward model, evaluator, memory, or learning system. It does not repair or mutate canonical records. It creates no new authority to execute, interrupt, reverse, or approve an action.

## 2. Existing canonical owners and non-duplication boundaries

### 2.1 Owners whose authority remains unchanged

| Existing owner | Canonical responsibility retained | AL-639 interaction |
|---|---|---|
| AL-073 and Unified Mind Constitution | One Cognitive Identity, shared Working State, common Long-Term Memory and unified cognitive lifecycle | AL-639 is one internal assurance function; it is not an independent mind, identity, agent or memory. |
| AL-103 / AL-436 | Language grounding, semantic composition, contextual meaning construction | Inspect source-to-meaning references and typed interpretations; do not create a second semantic parser or meaning store. |
| AL-113 / AL-423 | Canonical World Model, entities, state assertions, relations and world-state versions | Inspect goal-relevant state references and observed state evidence; do not create another world model or entity graph. |
| AL-108 / AL-080 / AL-638 | Values, preferences, normative constraints, rights, stakeholder claims, legitimate authority and cross-lifecycle normative continuity | Consume owner-native normative references and assurance findings; do not reinterpret, aggregate, waive or replace normative content. |
| AL-526 | Goal formation, hierarchical planning, plan constraints and intention | Retains canonical goal, intention and plan formation and revision. AL-639 checks cross-owner fidelity only. |
| AL-527 | Deliberation, alternatives, criteria, evidence, decision status, rationale, reconsideration and outcome learning | Retains decision formation and decision-state transitions. AL-639 does not select or reopen decisions. |
| AL-548 | Goal ownership, initiative levels, autonomy boundaries and human oversight | Retains initiative and ownership authority. AL-639 does not infer a higher initiative level or delegated authority. |
| AL-417 | Authorization and admissibility of external or consequential actions | Remains the sole relevant authorization owner. An AL-639 pass is never an authorization token. |
| AL-144 | Actual internal decision/execution provenance and action-event evidence | Supplies actual action and execution lineage. AL-639 does not dispatch, execute, cancel or modify actions. |
| AL-631 | General cognitive procedure integrity, completeness, executability, evidence and artifact integrity | Retains generic process assurance. AL-639 adds only intent-specific semantic continuity across the knowledge-to-action lifecycle. |
| AL-635 | Learning evidence, competence promotion, revision governance and lifelong adaptation | Retains learning and promotion authority. AL-639 does not update skills, beliefs, goals or learned policies. |
| AL-636 | Temporal semantics and point-in-time reconstruction | Supplies time-correct historical views. AL-639 does not create another timeline or temporal reconstruction engine. |
| AL-637 | Causal explanation faithfulness and mechanism-to-claim alignment | Supplies explanation provenance and causal-claim assurance. AL-639 does not generate or validate explanations in general. |
| AL-638 | Normative value, preference, stakeholder, rights and authority continuity | Supplies normative continuity findings. AL-639 does not recreate normative analysis. |
| AL-600 and owner-native revision mechanisms | Cross-owner revision coordination and temporal impact | Supply revision lineage and downstream dependency references; AL-639 does not coordinate revisions. |
| AL-434 and resource/control owners | Hardware telemetry, resource budgets and operational limits | Supply actual capability and resource constraints; AL-639 does not schedule or control resources. |

### 2.2 Accepted assurance gap

The repository already specifies intent, goal, decision, planning, agency, authorization, action provenance, temporal reconstruction, normative continuity and learning as separate canonical responsibilities.

The accepted gap is a dedicated cross-owner assurance contract that examines whether the same intended outcome is still represented faithfully after a sequence of transformations and handoffs. Local owner correctness does not guarantee end-to-end correspondence. For example:

- A request may be interpreted with a changed subject, object, quantity, condition, scope or time horizon.
- A goal may preserve a label but omit a necessary condition or an explicitly stated exclusion.
- A subgoal may be useful for a metric while no longer being a valid means to the parent intent.
- A plan may introduce an unrequested side effect, silently drop a hard constraint, or rely on an unavailable capability.
- An authorized action may be materially different from the proposed action or may be executed under a different context/version.
- An observed result may be mistaken for completion even though only an intermediate state or proxy changed.
- A later correction may be used to rewrite the historical intent rather than create a new, traceable revision.

AL-639 inspects these failures at owner boundaries. It does not replace the canonical owner procedures that create or control the artifacts being inspected.

### 2.3 Read-only boundary

AL-639 MAY:
- read version-pinned owner-native artifacts and their provenance;
- construct transient, assessment-local correspondence maps;
- compare declared semantics, preconditions, postconditions, constraints, scope and evidence across versions;
- identify missing, ambiguous, conflicting, stale, unsupported or semantically divergent links;
- report a discrepancy with exact source and destination references;
- recommend that the responsible canonical owner or authorized human review the discrepancy;
- preserve an assessment record as an explicitly non-authoritative report if an existing owner provides a suitable record mechanism.

AL-639 MUST NOT:
- create, mutate, rank, replace, decompose, revise, prioritize, abandon or complete goals, intentions, decisions or plans;
- create or modify a canonical intent registry, goal graph, action ledger, provenance graph, world model, task queue, execution state, reward store, outcome database or memory;
- infer missing intent, constraints, consent, authorization, stakeholder standing, success criteria or permission from model confidence, convenience, observed behavior or a metric;
- convert an unresolved semantic mismatch into a guessed equivalence;
- authorize, dispatch, execute, interrupt, cancel, reverse, retry or compensate for any action;
- autonomously change a plan or action to make it appear aligned;
- promote a measured result into knowledge, competence, belief, value or policy;
- treat an assessment pass as proof of safety, legitimacy, truth, task completion or authorization.

A finding of PASS means only that the inspected evidence satisfies the explicitly declared AL-639 documentary checks for the bounded case and cutoff. It does not prove that the intent itself was wise, safe, feasible, lawful, morally legitimate or correctly chosen.

## 3. Assurance case and scope contract

The assurance case is an assessment-local collection of references, not a new persistent domain object. The assessor must pin the exact versions and revisions it inspected.

### 3.1 Required reference families

Where applicable to the case, the assessment must identify:

1. Originating request, instruction, source artifact or internally generated initiative, including exact version, source, author/principal and declared context.
2. Grounded interpretation and semantic representation, including unresolved ambiguity and alternative readings.
3. Canonical goal, parent goal, subgoals, intention, success conditions, exclusions and termination conditions.
4. Normative inputs and rights/constraints by reference to AL-638 and their canonical owners.
5. Decision record, alternatives, selected option, rationale, unresolved dissent and decision status from AL-527.
6. Plan version, action proposals, ordering/dependency, preconditions, expected effects, postconditions, assumptions and resource/capability requirements from AL-526 and related owners.
7. Initiative level, ownership, oversight and delegation references from AL-548.
8. Authorization, consent, scope, validity interval, revocation and required approvals from AL-417 and relevant human/organizational authorities.
9. Actual action/execution records, actor/tool identity, inputs, configuration, start/end events, side effects, errors and receipts from AL-144 and other owner-native evidence.
10. Observations, measurements, outcome records, uncertainty, source quality and causal attribution references from canonical World Model, sensor, experiment and explanation owners.
11. Temporal cutoff, valid-time and knowledge-time semantics from AL-636 and AL-600.
12. Revisions, supersession, appeals, incident records and learning handoffs from their canonical owners.

A family may be NOT_APPLICABLE only when its absence is justified by the case type and recorded as such. NOT_APPLICABLE is not interchangeable with UNKNOWN, NOT_FOUND, NOT_AVAILABLE, NOT_RECORDED, NOT_ASSESSED, NOT_AUTHORIZED or NOT_REQUIRED.

### 3.2 Intent identity is not string identity

The originating intent must be represented by its owner-native identity and version plus the semantic content needed for comparison. Matching a title, task ID, hash, embedding similarity, prompt text fragment or label is not sufficient by itself.

The assessor must compare relevant semantic dimensions, including:
- intended beneficiary or principal;
- target entity, object, population, system or environment;
- requested state change or outcome;
- scope, scale, quantity, units and acceptable ranges;
- preconditions, assumptions and operating context;
- temporal horizon, deadline, ordering and persistence;
- required quality, performance and acceptance conditions;
- explicit exclusions, forbidden states and side-effect boundaries;
- mandatory rights, constraints, consent and authority references;
- uncertainty, ambiguity and confidence status;
- declared success, partial success, failure and stopping semantics.

Not every dimension is relevant to every intent. An omitted dimension must be classified according to source evidence, not silently filled by the assessor.

### 3.3 Typed transformation relations

A downstream artifact must be related to its upstream artifact by a declared transformation relation. The following relations are distinct:

- **PRESERVES:** the relevant meaning is unchanged within the explicitly declared comparison scope.
- **REFINES:** the downstream artifact adds detail while remaining compatible with the upstream intent and its constraints.
- **DECOMPOSES:** the downstream artifact creates subordinate requirements or subgoals whose collective coverage and dependencies are assessed against the parent.
- **QUALIFIES:** the downstream artifact adds a condition, uncertainty, limitation or applicability boundary without silently changing the original.
- **TRANSLATES:** representation changes (language, modality, schema, units or formalism) while a documented semantic correspondence is retained.
- **APPROXIMATES:** an explicitly accepted approximation with a declared error envelope and residual risk; it is never mislabeled as exact preservation.
- **PROPOSES_REVISION:** a candidate change is submitted to the canonical owner for review; it does not itself revise the intent.
- **SUPERSEDES:** a new owner-authorized version replaces the active version prospectively under explicit temporal and authority rules; it does not erase the old version.
- **CONFLICTS_WITH:** the downstream artifact is incompatible with some upstream requirement, condition or exclusion.
- **UNRESOLVED:** available evidence cannot establish a valid relation.

These relations are assessment vocabulary only. AL-639 does not create a new canonical transformation registry. The source and destination owners retain their native artifact and revision semantics.

## 4. Mandatory non-equivalences

1. **Intent ≠ wording.** A paraphrase may preserve, narrow, broaden or distort meaning; lexical similarity is not proof of semantic equivalence.
2. **Intent ≠ goal label.** A goal identifier or title cannot substitute for the complete outcome, conditions and exclusions.
3. **Goal ≠ metric.** A metric is evidence or a proxy for a declared construct, not automatically the construct itself.
4. **Means ≠ ends.** A useful intermediate result is not proof that the parent intent has been fulfilled.
5. **Subgoal success ≠ parent-goal completion.** A partial or local success cannot be promoted to global completion without parent coverage and acceptance evidence.
6. **Plan consistency ≠ intent fidelity.** A plan may be internally consistent while serving a substituted or incomplete objective.
7. **Predicted effect ≠ observed effect.** Simulation, forecast, expectation and actual measurement retain distinct epistemic types.
8. **Proposed action ≠ authorized action.** A selected plan or action proposal does not confer authority.
9. **Authorized action ≠ executed action.** Authorization evidence does not prove that the authorized action occurred.
10. **Executed action ≠ intended action.** Actual event evidence must be compared with the authorized and planned action, not assumed to match.
11. **Observed outcome ≠ caused outcome.** Temporal association and action provenance alone do not prove causal attribution.
12. **Metric improvement ≠ intended success.** Proxy improvement may coexist with failure, harm, side effects or scope violations.
13. **No detected deviation ≠ no deviation.** Missing observability and incomplete coverage must remain explicit.
14. **A revised intent ≠ the original intent.** A revision creates a new version and a new assessment path; it cannot backdate or overwrite the earlier one.
15. **Assurance pass ≠ permission.** AL-639 never grants action authority, safety certification or legitimacy.

## 5. Eight detailed read-only assurance procedures

### AL639.01 — Originating intent identity, source anchoring and context pinning

**Purpose.** Establish the exact originating intent and its contemporaneous context so every downstream comparison uses a stable, source-grounded reference rather than a reconstructed or guessed objective.

**Inputs.** Owner-native request/instruction/initiative record; source and author/principal references; exact version and content digest where available; AL-103/436 semantic interpretation; AL-526 goal/intention references; AL-548 ownership and initiative level; AL-638 normative case references; AL-636 temporal cutoff and historical context; any explicit user clarification, correction or amendment.

**Operations.**
1. Resolve the originating intent to its canonical owner, immutable identifier, version, source class, author/principal and available integrity evidence; distinguish direct instruction, quoted instruction, inferred objective, system initiative and externally delegated request.
2. Pin the source content and the context in which it was issued, including conversation/task boundary, target domain, relevant world-state version, language/modality, units, temporal reference, audience and declared operating assumptions.
3. Extract the semantic dimensions applicable to this intent: beneficiary, target, requested state change, scope, quantities, conditions, exclusions, quality criteria, temporal horizon, constraints and explicit success/failure definitions.
4. Preserve source ambiguity, underspecification, alternative readings, contradictions, confidence and missing fields; do not silently select the most convenient interpretation.
5. Link existing canonical goal, intention and decision records to the source using owner-declared relations; distinguish exact source links from derived interpretations and inferred associations.
6. Emit a version-pinned, assessment-local origin baseline with unresolved questions, source coverage and owner references; do not create or mutate an intent record.

**Output.** Origin baseline containing exact source/version, context cutoff, semantic dimension inventory, source-to-interpretation links, ambiguity ledger references, missing-field classifications and a reproducible assessment scope.

**Failure and recovery.** If the originating source is unavailable, mutable without version evidence, contradictory, unattributed or temporally ambiguous, mark origin identity or relevant dimensions UNRESOLVED. Request the source owner or legitimate principal to clarify. Do not reconstruct missing content from downstream plans, outcomes or model-generated summaries because this would make the result circular.

**Verification obligation.** An independent reviewer can identify exactly which originating artifact and version were assessed, distinguish direct content from interpretation, and reproduce the scope and unresolved questions without relying on undocumented assumptions.

### AL639.02 — Semantic decomposition, interpretation fidelity and ambiguity preservation

**Purpose.** Verify that parsing, interpretation, summarization, translation, modality conversion and semantic decomposition preserve the originating intent's relevant meaning, including qualifications and exclusions.

**Inputs.** AL639.01 origin baseline; source and interpretation versions; AL-103/436 semantic artifacts; entity and relation references from AL-113/423; typed units and quantities; context bindings; ambiguity and contradiction records; relevant language, modality and schema conversion provenance.

**Operations.**
1. Enumerate every source clause or semantic unit that can affect the requested outcome, conditions, exclusions, scope, authority, safety, quality or acceptance criteria; retain source offsets or equivalent stable locators where available.
2. Resolve each interpreted unit to its typed subject, predicate, object, quantifier, modality, polarity, condition, temporal scope, reference entity and unit; keep unknown or unresolved roles explicit.
3. Compare source and interpreted units for omission, addition, negation reversal, quantifier change, modality weakening/strengthening, scope expansion/restriction, unit conversion error, referent substitution and loss of conditional structure.
4. Inspect paraphrases, summaries, translations, speech recognition, OCR, structured extraction and cross-modal transformations for meaning-changing ambiguity; preserve alternative readings when evidence cannot select one.
5. Check that decomposition into requirements, subgoals or constraints has explicit coverage links and that no source clause is silently dropped, duplicated with conflicting meaning or treated as optional without authority.
6. Produce a read-only semantic correspondence matrix with source anchors, destination anchors, transformation type, confidence/uncertainty, omitted/added content and unresolved mismatches.

**Output.** Clause/unit-level semantic correspondence report, including coverage, semantic drift, unresolved ambiguity, typed conversion evidence and exact owner-native references.

**Failure and recovery.** Any unresolved negation, quantifier, target identity, unit, condition, exclusion or scope difference that could alter the outcome is a blocking discrepancy for a claim of full preservation. Route it to the semantic owner or originating principal; do not resolve it by averaging interpretations or selecting the highest model confidence.

**Verification obligation.** Every outcome-relevant source unit is either mapped to a compatible downstream unit, explicitly classified as not applicable with evidence, or visibly unresolved. No untraceable semantic deletion or addition is hidden by a summary.

### AL639.03 — Goal, subgoal and decision correspondence assurance

**Purpose.** Verify that canonical goals, subgoals, intentions and selected decisions remain connected to the originating intent and that decomposition, prioritization or decision framing has not substituted a different end.

**Inputs.** AL639.01 origin baseline; AL639.02 correspondence matrix; AL-526 GoalRecord/Intention/Plan references; AL-527 DecisionRecord, alternatives, criteria and rationale; AL-548 goal owner and initiative-level records; AL-638 normative findings; AL-631 process-integrity findings; relevant AL-600 revision links.

**Operations.**
1. Resolve the exact goal and decision versions, their parent/child relations, active status, owner, rationale and temporal validity; do not infer a hierarchy from naming or creation order.
2. Map each goal outcome and success condition to the originating intent's relevant semantic dimensions and record whether the relation is PRESERVES, REFINES, DECOMPOSES, QUALIFIES, APPROXIMATES, PROPOSES_REVISION, CONFLICTS_WITH or UNRESOLVED.
3. For each decomposition, inspect parent coverage, required conjunctions, disjunctions, dependencies, ordering, exclusions and termination conditions; do not assume that completing every listed subgoal is sufficient if coverage is incomplete.
4. Compare the selected decision and its stated rationale with the originating intent, alternatives, criteria, normative constraints, uncertainty and dissent; identify any criterion or proxy that became an unstated replacement end.
5. Inspect priority changes, goal conflicts, abandonment, deferral and partial completion for explicit owner-authorized rationale; distinguish a legitimate trade-off from silent semantic drift.
6. Emit a goal/decision correspondence assessment with exact parent/child and source links, uncovered intent dimensions, substituted objectives, unresolved dependencies and required owner review.

**Output.** Goal-and-decision fidelity map showing which parts of the origin are preserved, refined, decomposed, qualified, intentionally revised or unresolved, with parent coverage and rationale references.

**Failure and recovery.** Missing parent links, unexplained goal replacement, unsupported success criteria, dropped exclusions, unresolved normative conflicts or incomplete decomposition prevent a full-fidelity conclusion. Return the discrepancy to AL-526, AL-527, AL-548 or AL-638 as appropriate. AL-639 does not repair the hierarchy or choose another decision.

**Verification obligation.** Every active goal and selected decision in scope has an explainable relation to the pinned origin, and every omitted or changed outcome-relevant element has an explicit, attributable disposition.

### AL639.04 — Plan refinement, means-end coherence and constraint propagation assurance

**Purpose.** Verify that planning elaborates the intended outcome into feasible and coherent means without losing the parent purpose, weakening constraints, introducing unauthorized ends or concealing unsupported assumptions.

**Inputs.** Origin baseline and semantic correspondence; goal/decision fidelity map; AL-526 plan versions, subplans and action schemas; AL-638 normative constraint references; AL-080 risk and precaution records; AL-434 resource/capability limits; AL-113/423 world-state assumptions; AL-448/247 predictions and simulations where applicable; AL-636 temporal semantics.

**Operations.**
1. Pin the exact plan version, its generating goal/decision versions, planning context, assumptions, world-state snapshot, capability envelope and declared applicability horizon.
2. Trace each plan step and subplan to the parent goal, decision rationale or explicitly declared enabling condition; classify steps without a justified means-end relation as unsupported or extraneous rather than assuming usefulness.
3. Verify that every inherited hard constraint, exclusion, precondition, rights boundary, safety condition, consent scope and resource limit is represented in the plan's applicable step conditions or in a documented owner-native control.
4. Inspect plan decomposition for missing prerequisite steps, impossible dependencies, circular dependencies, incompatible states, hidden side effects, unmodeled external dependencies and invalid temporal ordering.
5. Compare predicted outcomes and assumptions with their source models, uncertainty and evidence; distinguish expected, simulated, inferred, measured and guaranteed properties, and identify any plan claim that exceeds its support.
6. Emit a read-only plan refinement and constraint-propagation assessment, including uncovered intent dimensions, invalid means-end links, unsupported assumptions and owner-routing references.

**Output.** Plan-to-intent traceability map; constraint-preservation coverage; means-end support findings; plan assumption and prediction status; missing prerequisite and side-effect findings.

**Failure and recovery.** A plan that drops or weakens a mandatory constraint, depends on an unavailable capability, relies on an unsupported causal assumption or has no defensible connection to the parent intent cannot receive a full-fidelity finding. Route it to the canonical planner, risk, world-model or constraint owner. AL-639 does not edit or regenerate the plan.

**Verification obligation.** Every plan step in scope has a declared role and parent relation; every inherited constraint is accounted for; every approximation and uncertain prediction is explicit; no intermediate metric is silently promoted to the end.

### AL639.05 — Authorization, delegation and actual-action correspondence assurance

**Purpose.** Inspect whether the actual action record corresponds to the plan and authorization that were in force, without granting, changing or interpreting action permissions beyond their canonical owner records.

**Inputs.** Plan/action proposals and revisions; AL-417 authorization, consent, delegation and revocation records; AL-548 initiative and oversight records; AL-144 actual action/execution provenance; actor/tool identity and configuration; action parameters and receipts; AL-636 point-in-time context; relevant AL-638 authority and rights findings.

**Operations.**
1. Pin the action proposal, plan revision, authorization revision, consent/delegation scope, actor identity, execution context and temporal validity intervals that applied at the relevant cutoff.
2. Compare the proposed action's target, operation, parameters, magnitude, duration, location/context, affected parties, preconditions and expected side effects with the exact authorized action scope.
3. Verify that authorization and consent were issued by the canonical authority, applied to this action and context, had not expired or been revoked, and included all required conditions; do not infer permission from prior actions or broad role labels.
4. Match actual execution events to the authorized proposal using owner-native identifiers, receipts, timestamps, actor/tool identity, configuration and input references; distinguish exact match, permitted bounded variation, partial execution, substitution, duplicate execution and unknown execution.
5. Inspect actual action deviations, retries, omissions, reordered steps, parameter changes, tool substitution and side effects; preserve unknown or unobservable execution segments rather than treating them as successful.
6. Produce an action correspondence report with authorization coverage, exact execution matches, deviations, missing receipts, temporal conflicts and routing to AL-417/144/548 or the responsible human authority.

**Output.** Version-pinned plan–authorization–execution comparison, including the precise authorized scope, observed execution evidence, deviation classification and unresolved observability.

**Failure and recovery.** If authorization is missing, expired, revoked, ambiguous or mismatched, report AUTHORIZATION_EVIDENCE_INSUFFICIENT or SCOPE_MISMATCH. AL-639 does not infer that the action was permitted, stop or reverse it, or create a new authorization. Any required operational response belongs to the designated authority and safety/control owner.

**Verification obligation.** Every action claimed as corresponding to the plan is supported by actual owner-native execution evidence and a matching authorization record; no plan, recommendation or assessment result is treated as permission.

### AL639.06 — Outcome correspondence, success semantics and proxy divergence assurance

**Purpose.** Verify whether observed results satisfy the originating intent's declared outcome and acceptance conditions, while separating actual effects, intermediate progress, proxy metrics, uncertainty and causal attribution.

**Inputs.** Origin baseline; goal/decision and plan correspondence maps; AL-144 action receipts; AL-113/423 world-state observations; measurement and sensor provenance; AL-448/247 predictions; AL-637 causal explanation findings; AL-636 temporal cutoff; AL-638 normative outcome/legitimacy distinctions; canonical acceptance criteria and relevant domain standards.

**Operations.**
1. Resolve each declared outcome and acceptance condition to the exact target entity, variable, unit, population, scope, time interval, threshold/range and observation method required by the originating intent.
2. Match actual observations to the relevant outcome conditions using source identity, measurement method, calibration/status, uncertainty, missingness, coverage and temporal validity; do not substitute a forecast or simulation for an observation.
3. Distinguish final outcome, intermediate state, process completion, activity receipt, proxy metric, human satisfaction report and inferred effect; preserve each as a different evidence type.
4. Compare observed results with the intended outcome and all mandatory exclusions/side-effect boundaries; assess whether the evidence supports COMPLETE, PARTIAL, NOT_ACHIEVED, ADVERSE, UNKNOWN or NOT_ASSESSABLE without collapsing these states.
5. Examine whether a proxy or reward improved while the intended outcome failed, whether the metric was manipulated or became decoupled from its construct, and whether unmeasured side effects or affected groups remain outside the observation envelope.
6. Report outcome correspondence, evidence sufficiency, causal-attribution status, proxy divergence and residual uncertainty; route causal questions to AL-637/causal owners and normative consequences to AL-638/its owners.

**Output.** Outcome-to-intent assessment with condition-level results, observation provenance, uncertainty, missing coverage, proxy relationship and causal-attribution boundary.

**Failure and recovery.** Missing measurement coverage, incompatible units, stale context, proxy-only evidence, uncertain causal attribution or unobserved side effects prevent a definitive success claim. Preserve UNKNOWN or NOT_ASSESSABLE. Do not infer completion from an action receipt, a positive reward, a metric threshold or a plausible narrative.

**Verification obligation.** A completion claim is supported by evidence for the actual intended outcome and its mandatory conditions, not merely by successful execution or improvement in an intermediate indicator.

### AL639.07 — Deviation, semantic drift and side-effect diagnosis assurance

**Purpose.** Detect and classify divergence introduced at any lifecycle handoff, including gradual drift, context changes, emergent side effects, metric substitution and unobserved action paths, while leaving diagnosis, mitigation and control to their canonical owners.

**Inputs.** Origin baseline; all AL639 correspondence reports; owner-native version and event lineage; AL-600 impact/revision references; AL-636 historical reconstruction; AL-637 causal explanations; AL-638 normative continuity findings; AL-631 process-integrity findings; observation gaps, incident and exception records.

**Operations.**
1. Assemble the assessment-local, version-pinned path from origin through interpretation, goal, decision, plan, authorization, actual action and observed outcome, retaining each missing edge and owner boundary.
2. Compare each adjacent pair and the end-to-end path for semantic additions, omissions, polarity/quantifier changes, scope shifts, constraint loss, unsupported approximation, stale assumptions and identity/version mismatch.
3. Classify each discrepancy by stage, affected semantic dimension, severity basis, evidence strength, temporal onset if known, reversibility evidence and downstream consumers; do not invent a universal scalar risk score.
4. Distinguish intended and authorized revision, legitimate adaptation, environment-driven change, implementation defect, execution deviation, proxy gaming, measurement failure, side effect, causal uncertainty and unexplained divergence.
5. Trace each discrepancy to downstream plans, actions, outcomes and explanations that may depend on the affected artifact; retain incomplete impact coverage and correlated evidence limitations.
6. Produce a discrepancy dossier with exact evidence, owner assignment, uncertainty, required review and permissible next diagnostic question; do not issue commands, mutate artifacts or prescribe an unapproved operational response.

**Output.** End-to-end discrepancy and impact report; typed deviation classification; evidence and uncertainty ledger; owner-routing and human-review requirements; explicit unknown coverage.

**Failure and recovery.** If a discrepancy cannot be localized, preserve the full unresolved path and report the last verified boundary. If the same evidence is reused across multiple checks, mark dependence rather than claiming independent corroboration. Do not patch the path by silently rewriting the origin or downstream records.

**Verification obligation.** Every reported deviation is traceable to exact source and destination artifacts or explicitly marked as an unresolved observation gap; classification does not exceed available evidence and does not imply operational authority.

### AL639.08 — Intent revision, historical integrity and assurance closure

**Purpose.** Verify that a genuine change of intent is handled as an attributable, authorized, temporally bounded revision and that the original intent, its downstream history and previous assurance findings remain reconstructable.

**Inputs.** Origin and downstream artifact versions; AL-526/527 goal, plan and decision revision records; AL-548 ownership/initiative changes; AL-417 authorization/consent changes; AL-600 revision coordination; AL-636 point-in-time reconstruction; AL-635 learning lifecycle; AL-638 normative revision findings; prior AL-639 assessment reports and appeals/corrections.

**Operations.**
1. Determine whether the alleged change is a clarification, correction, refinement, context update, exception, supersession, cancellation, abandonment or new independent intent using the canonical owner's declared semantics.
2. Pin the prior and proposed versions, source of change, responsible principal, authority, effective time, knowledge/record time, rationale, affected scope and any required consent or review.
3. Compare the proposed revision with the prior intent and identify precisely which semantic dimensions changed, which remain invariant, which were added or removed, and which are still unresolved.
4. Trace the revision through affected goals, decisions, plans, authorizations, actions, observations and explanations; distinguish prospective applicability from historical records that were valid under the earlier version.
5. Reassess prior findings only against their original cutoffs and evidence; issue a new versioned assessment for the revised case without backdating, deleting or silently overwriting the earlier result.
6. Close the assessment with explicit coverage, unresolved defects, owner acknowledgements where available, appeal/correction references, remaining risks and maturity limits; keep the report non-authoritative.

**Output.** Revision lineage and change-impact report; prior/current intent correspondence; historical as-of assurance references; open discrepancy list; closure status and evidence coverage.

**Failure and recovery.** Missing change authority, ambiguous effective time, conflicting versions, incomplete downstream impact or attempted retrospective rewrite prevents closure as a valid revision. Preserve both records, mark the transition unresolved and route to the responsible canonical owner or legitimate principal. Do not choose which version should govern.

**Verification obligation.** A reviewer can reconstruct what intent applied at each relevant point, what the system knew at each cutoff, why a revision occurred, who authorized it and which downstream artifacts were affected, without loss of historical evidence.

## 6. Assessment result vocabulary and decision boundary

AL-639 uses an assessment vocabulary; it does not create or modify canonical owner statuses.

### 6.1 Per-dimension findings

- **PRESERVED:** sufficient evidence supports semantic continuity for the explicitly declared comparison scope.
- **REFINED_COMPATIBLY:** added detail is supported and does not conflict with parent intent or constraints.
- **QUALIFIED:** a declared limitation or uncertainty narrows applicability without being hidden.
- **APPROXIMATE_WITH_BOUND:** a documented approximation and error envelope exist; exact preservation is not claimed.
- **DIVERGENT:** evidence demonstrates a material semantic mismatch or constraint loss.
- **CONFLICTING:** source and downstream artifact cannot both be satisfied under the declared scope.
- **UNRESOLVED:** evidence is insufficient to classify the relation.
- **NOT_ASSESSED:** the dimension was not inspected.
- **NOT_APPLICABLE:** the dimension does not apply and the reason is recorded.

### 6.2 Overall case result

- **PASS_WITHIN_SCOPE:** every mandatory dimension in the declared scope is PRESERVED, REFINED_COMPATIBLY or QUALIFIED under its explicit contract; no unresolved mandatory mismatch remains.
- **PASS_WITH_DECLARED_APPROXIMATION:** all approximations are explicit, bounded and accepted by the relevant canonical owner or authority; this is not exact preservation.
- **FAIL_DIVERGENCE:** at least one material mismatch or constraint loss is evidenced.
- **BLOCKED_UNRESOLVED:** one or more mandatory dimensions cannot be assessed due to missing, ambiguous, stale or conflicting evidence.
- **PARTIAL_COVERAGE:** only a subset of the declared lifecycle is observable or assessed; no end-to-end claim is permitted.
- **NOT_ASSESSED:** no valid assurance run has been completed.

An overall result MUST NOT be calculated by averaging dimension statuses or assigning a weighted score. A mandatory hard constraint failure cannot be compensated by successful metrics elsewhere. The report must retain each dimension's status and evidence separately.

## 7. Required assurance evidence and reporting contract

Every AL-639 report must identify:

- assessment identifier and version, assessor specification version and declared scope;
- exact source artifact references, owner names, revisions and content integrity evidence where available;
- valid-time and knowledge-time cutoffs;
- source-to-interpretation, interpretation-to-goal, goal-to-decision, decision-to-plan, plan-to-authorization, authorization-to-action and action-to-outcome correspondence links, as applicable;
- every transformation relation and its evidence;
- each omitted, added, changed, approximated, unresolved or not-applicable semantic dimension;
- constraints and normative findings by reference to canonical owners;
- observations, measurements, predicted outputs and simulated outputs as separate evidence classes;
- action and authorization receipts, missing telemetry and observability gaps;
- uncertainty, assumptions, dependence between evidence sources and known blind spots;
- deviation classification, owner routing, human-review requirement and appeal/correction references;
- per-dimension status, overall case result, explicit non-claims and next verification obligations.

A report may cite canonical owner artifacts but may not copy them into a new canonical store. Assessment-local projections are transient views over owner-native references.

## 8. Interface contracts

### 8.1 Input contract

Each owner adapter must provide exact artifact identity, revision, owner, semantic type, relevant content or typed fields, temporal validity, provenance and explicit absence/error status. If an adapter cannot supply a required field, it must return a typed insufficiency rather than an inferred default.

### 8.2 Comparison contract

Comparisons must be dimension-specific and typed. A semantic equivalence claim must identify the compared dimensions and the equivalence rule. Similarity scores may be supporting diagnostics but cannot independently establish preservation. Unit conversion, temporal normalization, ontology alignment and entity resolution must reference their canonical owner operations and preserve original values.

### 8.3 Output contract

Outputs are read-only findings containing source references, destination references, comparison scope, evidence, uncertainty, status, failure conditions and owner routing. They are not commands, plan edits, authorizations, execution tokens or learning updates.

### 8.4 Version and concurrency contract

If any relevant owner artifact changes during an assessment, the assessor must detect version mismatch or re-read the exact pinned version. A result cannot combine incompatible snapshots while presenting them as one coherent case. If exact point-in-time reconstruction is unavailable, the report must state the limitation.

## 9. Failure taxonomy and recovery routing

| Failure class | Observable condition | Canonical recovery owner |
|---|---|---|
| ORIGIN_UNAVAILABLE | No authoritative source/version can be resolved | Originating principal and source owner |
| SEMANTIC_AMBIGUITY | More than one materially different interpretation remains possible | AL-103/436 and originating principal |
| ENTITY_OR_SCOPE_DRIFT | Target, beneficiary, population, unit or boundary changes | AL-113/423 and relevant semantic owner |
| GOAL_SUBSTITUTION | Goal/metric no longer represents the parent intent | AL-526/527; AL-638 if normative |
| DECOMPOSITION_GAP | Parent intent not covered by subgoals or dependencies | AL-526 |
| CONSTRAINT_PROPAGATION_LOSS | Mandatory constraint absent or weakened downstream | Canonical constraint owner and AL-638 |
| PLAN_MEANS_END_BREAK | Step lacks a supported relation to parent intent | AL-526 |
| CAPABILITY_OR_CONTEXT_MISMATCH | Plan assumes unavailable capability or stale world state | AL-434/423 and planner owner |
| AUTHORIZATION_SCOPE_MISMATCH | Actual or proposed action outside owner-authorized scope | AL-417 and legitimate authority |
| EXECUTION_EVIDENCE_GAP | Action receipt, actor or parameter evidence missing | AL-144 and execution owner |
| OUTCOME_EVIDENCE_GAP | Intended result is not observable or measurement is insufficient | Observation/measurement owner |
| PROXY_DIVERGENCE | Metric improves while intended outcome does not | Metric owner, AL-108/638 as applicable |
| CAUSAL_ATTRIBUTION_UNRESOLVED | Outcome cannot be attributed to action from available evidence | AL-637 and causal owners |
| TEMPORAL_VERSION_MISMATCH | Versions or cutoffs cannot be reconciled | AL-636/600 and relevant owner |
| REVISION_AUTHORITY_MISSING | Change lacks attributable legitimate authority | Originating principal and canonical owner |
| HISTORICAL_REWRITE_ATTEMPT | New state overwrites or backdates prior intent/evidence | AL-600/636 and artifact owner |
| OBSERVABILITY_LIMIT | A relevant state/action is not observable | Sensor/measurement/control owner |
| ASSESSOR_LIMITATION | AL-639 itself cannot establish a required relation | Independent reviewer and specification owner |

Recovery means referral to the responsible owner or human authority. It does not mean AL-639 executes a correction.

## 10. Scientific and engineering interpretation limits

The research base supports provenance, traceability, intention/plan coherence, human action feedback, risk management and specification-gaming analysis. It does not establish that an AL-639 document specification is sufficient to guarantee faithful behavior in a deployed AI system.

Requirements traceability practices provide useful methods for bidirectional parent/child coverage, but software requirement identity is not identical to natural-language intent, human values or social legitimacy. W3C PROV provides provenance vocabulary but does not determine whether a claimed semantic derivation is substantively valid. Bratman's account of intentions and partial plans motivates consistency and means-end coherence, but it is a philosophical account of practical reasoning, not an implementation specification for IThink. Norman's gulfs of execution/evaluation motivate comparison between intended state changes, system affordances and feedback, but do not by themselves establish correctness or authorization. AI safety research on specification gaming shows why literal objective satisfaction can diverge from intended outcomes; it does not provide a complete universal solution.

Therefore AL-639 remains a bounded, evidence-oriented assurance design. Its effectiveness requires future owner adapters, explicit semantic contracts, adversarial and domain-specific scenarios, independent review and runtime validation. None of those implementation or validation activities is claimed here.

## 11. Maturity and explicit non-claims

- **L1:** documentary architecture and validation design only.
- No PHP/C++/SQL implementation or runtime integration was added.
- No canonical schema, registry, graph, memory, ledger, scheduler, planner, controller, evaluator or action service was created.
- No goal, decision, plan, authorization, consent, action, memory, world-state, value or learning record was mutated.
- No action was proposed to or executed by an external system.
- No scenario in EXP-639 has been executed; all remain NOT_STARTED.
- No local tests, PHP lint, benchmark, empirical trial, formal proof, independent reproduction, CI or GitHub Actions run is claimed.
- No guarantee of semantic equivalence, safety, legal compliance, legitimacy, causal attribution or successful task completion is claimed.
- No claim of consciousness, subjective experience or biological equivalence is made.

## 12. Acceptance criteria for this specification stage

The documentary stage is structurally complete only when:
1. Eight procedures AL639.01–AL639.08 are present and each contains Purpose, Inputs, exactly six numbered Operations, Output, Failure and recovery, and Verification obligation.
2. INV-639-001 through INV-639-064 are unique, sequential and individually testable.
3. Eight unique read-only projections have explicit fields, provenance, scope and non-authoritative status.
4. EXP-639 contains 32 unique scenarios, each with Setup, Action, Expected, Evidence and Failure condition; every scenario is NOT_STARTED.
5. Research 231 contains source descriptions, links, relevance, limitations and explicit transfer boundaries.
6. Root README and source index register AL-639 and Research 231.
7. Owner boundaries, no-duplication rules, one Cognitive Identity, read-only status, authorization separation and no-CI constraint are explicit.
8. All changed files are read back from GitHub and checked against the authored counts and cross-document references.
9. No tests, benchmarks, CI or GitHub Actions are run as part of this documentary-only stage.
