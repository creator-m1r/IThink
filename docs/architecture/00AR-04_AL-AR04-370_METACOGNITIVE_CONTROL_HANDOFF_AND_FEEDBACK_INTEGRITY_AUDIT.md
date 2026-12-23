# AL-AR04-370 — Metacognitive Control Handoff & Feedback Integrity Audit

**ID:** AL-AR04-370  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Predecessor:** AL-AR04-369  
**Research:** 69  
**Validation plan:** EXP-283  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Назначение

AL-370 is a read-only, cross-owner assurance audit of the integrity of the metacognitive control loop at subsystem boundaries. It verifies whether an existing monitoring result is handed to the correct canonical control owner, whether a control decision is based on the exact eligible monitoring snapshot and task contract, whether the selected control action is permitted and actually executed as recorded, and whether the subsequent outcome is returned to the correct monitoring/calibration owner without semantic loss.

AL-370 does not implement metacognition, estimate confidence, calculate value of computation, allocate resources, select strategies, stop tasks, calibrate models, update self-models, or change policy. Those functions already have canonical owners. AL-370 audits **handoff integrity and feedback closure between them**.

### Central question

Can IThink demonstrate, for a specific cognitive episode, that:
1. the monitoring observations and uncertainty assessments were validly bound to the task/process and exact versions;
2. the appropriate control owner received the exact assessment, constraints and authority envelope;
3. the control decision used the intended inputs and did not silently substitute stale, missing, correlated or out-of-scope signals;
4. the chosen action was within the authority, safety, resource and user-consent boundary;
5. the actual execution outcome is distinguishable from the proposed decision or computation ticket;
6. feedback returned to the original proposition, process, policy and calibration domain;
7. the episode's outcome was not misrepresented as proof of the correctness of its own monitoring or control policy?

The audit evaluates the interface and evidence chain. It does not decide which cognitive strategy is best.

## 2. Canonical owners and non-duplication

Repository inspection confirms the following existing owners and boundaries:

| Owner | Canonical responsibility | AL-370 relationship |
|---|---|---|
| AL-105 | Unified metacognition, monitoring signals, proposition-bound confidence, calibration, error detection, information seeking, strategy switching, computational effort, human escalation, outcome evaluation and episode closure | Primary metacognitive owner; supplies monitor/control/feedback records. AL-370 does not reimplement any of its 24 algorithms |
| AL-220 | Claim-level uncertainty decomposition, confidence calibration, independent verification, abstention, error detection/correction and metacognitive policy versioning | Supplies claim assessments, calibration/verification and abstention receipts |
| AL-221 | Self-model, competence envelope, capability maturity, uncertainty, runtime state and self-model governance | Supplies capability/resource/permission and self-model snapshots |
| AL-272-35 | Metareasoning, value-of-computation, resource reservation, scheduling, interruption, checkpointing and computation tickets | Owns compute/resource control; AL-370 verifies that tickets and outcomes are correctly bound |
| AL-272-56 | Self-model schema, cognitive episodes, runtime/resource monitoring, strategy monitoring, self-regulation proposals and discrepancy reporting | Supplies canonical self-model and episode-monitoring records; AL-370 does not create another self-model |
| AL-107 | Canonical uncertainty semantics and uncertainty records | Supplies typed uncertainty components; AL-370 does not estimate uncertainty |
| AL-071 | Authority, applicability and safety constraints | Supplies canonical permission/authority verdicts |
| AL-089 | Safe-stop and emergency authority | Retains non-overridable stop/emergency authority |
| AL-028 | Runtime orchestration | Owns actual task/tool orchestration and execution |
| AL-130 | Cognitive trace, provenance, replay and event reconstruction | Supplies exact event/trace refs; AL-370 does not create traces or replay |
| AL-131 | Belief/hypothesis revision | Supplies belief-state transition receipts; AL-370 does not revise beliefs |
| AL-330 | Governed revision lifecycle | Supplies policy/configuration revision governance where applicable |
| AL-356 | End-to-end cognitive execution semantics and cross-owner conformance | Supplies execution lifecycle/conformance findings |
| AL-367 | Downstream exposure and correction obligation audit | Supplies post-revision exposure findings where feedback changes affect prior outputs |
| AL-368 | Query/context/logic isolation and non-explosive inference assurance | Supplies context/logic compatibility findings |
| AL-369 | Inference path coverage and explanation verifiability | Supplies claim/path coverage and explanation evidence; AL-370 does not audit explanation quality itself |

### AL-370 owns

1. A read-only audit contract for monitoring → control-owner handoff → authorized action → observed outcome → feedback return.
2. Exact identity/version/temporal binding across the handoff.
3. Detection of stale, incomplete, mis-scoped, duplicated, correlated or semantically transformed monitoring inputs at control boundaries.
4. Verification that the control decision records the exact policy, constraints, authority, resource budget and received assessment.
5. Verification of decision-versus-execution distinctions, including proposed, accepted, scheduled, started, completed, interrupted, failed, cancelled and unknown.
6. Feedback attribution to the original proposition, process, task, outcome definition, calibration domain, policy version and episode.
7. Detection of self-confirmation loops, circular evaluator dependencies, selective feedback, outcome leakage and incorrect policy-performance attribution.
8. Read-only reporting of cross-owner contract gaps and unresolved handoff conflicts.

### AL-370 explicitly does NOT own

- metacognitive signal collection or estimation, confidence calculation, calibration, error detection or strategy policy;
- metareasoning, value-of-computation estimation, scheduling, compute allocation, resource reservation or checkpoint execution;
- self-model, capability registry, memory, knowledge, belief or evidence persistence;
- authority, safety, permission, human approval or emergency stop;
- task orchestration, tool execution, external action or response generation;
- outcome scoring, benchmark creation, policy training, reward optimization or policy revision;
- canonical event/provenance graph, cognitive trace, feedback store, confidence registry or control-decision ledger;
- a second monitoring engine, scheduler, policy controller, evaluator or orchestration bus.

When a required owner receipt is absent, AL-370 reports the gap. It never synthesizes the missing decision, execution event, permission or outcome.

## 3. Problem statement: boundary failures despite correct individual components

An individual subsystem may be locally correct while the end-to-end control loop fails at handoff. Examples:

1. Monitoring reports uncertainty for proposition P, but control receives an assessment for proposition Q.
2. Confidence from one domain/model version is routed to a different domain/model version.
3. An old monitoring snapshot is used after a new observation invalidated it.
4. Multiple monitoring sources report correlated evidence and the receiving controller treats them as independent.
5. A missing signal is converted to a zero value or interpreted as "no risk".
6. Unknown uncertainty is silently converted to low uncertainty.
7. A conflict is averaged away rather than preserved for the canonical conflict owner.
8. A monitoring record is bound to the answer but not to the underlying task/process or outcome definition.
9. Control receives a confidence value but loses the uncertainty decomposition and limitations.
10. A resource estimate is treated as an authorization to consume resources.
11. A computation ticket is interpreted as proof that the computation ran.
12. A proposed strategy change is reported as an executed change.
13. A stop recommendation is ignored by orchestration without a recorded owner/authority decision.
14. A controller initiates an action that exceeds the task's permission envelope.
15. A safety-mandated check is treated as optional because its estimated value is low.
16. An emergency stop is weakened by a metacognitive recommendation to continue.
17. Human escalation is selected but no attributable request/response/decision record exists.
18. The control action is recorded but the exact policy version and threshold configuration are missing.
19. A control decision cites an assessment that arrived after the decision (temporal leakage).
20. The execution result is returned to a different episode or policy version.
21. An outcome is attributed to the wrong strategy because the process switched methods mid-episode.
22. A cancelled operation is scored as a completed attempt.
23. An interrupted anytime computation is scored as a final answer.
24. A resource exhaustion event is interpreted as evidence that the underlying hypothesis is false.
25. A successful outcome is used to validate an unverified confidence estimate without independent outcome scoring.
26. Only accepted/answered cases receive outcome feedback, creating selective-label bias.
27. Delayed outcomes are joined to the wrong task because of reused identifiers.
28. Outcome criteria change between prediction and evaluation without a version boundary.
29. A policy update is evaluated against outcomes generated under the previous policy without stratification.
30. A policy's own self-evaluation is used as independent evidence of its effectiveness.
31. Monitoring detects a failure but control does not receive the failure severity or safety context.
32. Control decision is correct but its execution status is never returned to the monitoring episode.
33. Feedback is returned, but calibration owner receives only aggregate score and loses item-level proposition bindings.
34. The system updates a calibration profile using unverified self-grading.
35. One subsystem records an abstention while another publishes a definitive answer.
36. One subsystem says "unknown" while another interprets the absence of a record as "false".
37. A context switch occurs between monitoring and action, invalidating the assessment's applicability.
38. A user changes the task or withdraws consent, but the control request remains active.
39. The audit sees a complete trace but not the exact semantic contract of the exchanged payload.
40. A locally valid control action becomes invalid after a dependency, capability or permission change.

## 4. Core distinctions

- Monitoring is not control.
- A monitoring signal is not a verified fact.
- Confidence is not evidence quality, source reliability, competence, permission or safety.
- Uncertainty about the world is not confidence in the system's own performance.
- A control recommendation is not an authorized decision.
- An authorized decision is not an executed action.
- A computation ticket is not a started computation.
- A started computation is not a completed computation.
- A completed computation is not a correct result.
- A stop decision is not proof of failure; a continue decision is not proof of adequacy.
- A resource budget is not an entitlement to consume resources.
- A permission is not a guarantee of safe execution.
- A successful outcome is not proof that the policy was well calibrated.
- A failed outcome is not proof that the monitoring estimate was wrong.
- Correlated reports are not independent confirmations.
- No feedback is not positive feedback.
- Missing outcome is not failure or success.
- Delayed feedback is not contemporaneous evidence.
- Calibration feedback is not policy approval.
- A human override is not evidence that the system's assessment was false; its basis must be preserved.
- A policy version change must not rewrite prior episode semantics.
- Monitoring failure must not disable independent safety controls.
- Metacognitive control cannot create new permissions or bypass canonical owners.

## 5. Formal audit model

For an episode (e), bind:

`L_e = (T, M, C, A, X, O, F, V, G)`

where:
- (T) — task/process identity, goal, outcome definition and temporal scope;
- (M) — exact monitoring snapshot and proposition-bound assessment(s);
- (C) — control-owner request, received payload, decision and policy version;
- (A) — authority, safety, consent, applicability and resource constraints;
- (X) — orchestration/execution events and computation/action status;
- (O) — independently scored or owner-validated outcome record;
- (F) — feedback returned to monitoring/calibration/strategy owners;
- (V) — versions of components, models, rules, context and schemas;
- (G) — lineage, timestamps, clock uncertainty, correlation and provenance.

The audit checks relations:
- `Bound(M,T)`: monitoring is about the exact process, task, proposition and outcome definition.
- `Eligible(M,C)`: the received monitoring payload is fresh, complete, scope-compatible and valid for the control decision.
- `Authorized(C,A)`: the decision is consistent with owner-issued authority, safety, consent and resource constraints.
- `Executed(C,X)`: execution status is supported by orchestration receipts, not inferred from the decision.
- `Attributed(X,O)`: outcome is bound to the correct execution, strategy, process and scoring rule.
- `Returned(O,F)`: feedback is bound to the original proposition, policy, calibration domain and episode.
- `Independent(O)`: evaluator/outcome source is sufficiently independent for the claim being made; dependence is explicitly represented where not independent.
- `Closed(L_e)`: all required handoffs have terminal or explicitly pending/unknown states and no silent semantic gap.

Audit verdict is a vector:
`HandoffIntegrity(e) = (identity, freshness, semantics, completeness, authority, execution, outcome, attribution, independence, feedback_return, closure)`.

No scalar confidence or "metacognition quality" score may replace this vector.

## 6. Handoff contract

Every cross-owner handoff must preserve:
- producer owner and consumer owner;
- exact object ID and version;
- task, process, proposition, episode and outcome-definition IDs;
- source context, snapshot and applicable temporal interval;
- status and completeness;
- measurement method, units, scale and semantic definition;
- uncertainty components and unresolved conflicts;
- source lineage and dependence/correlation metadata;
- policy/model/algorithm versions;
- resource envelope and deadline where relevant;
- authority, permission, consent and mandatory safety requirements;
- timestamp, clock uncertainty, sequence/causal ordering basis;
- explicit missing/unknown fields;
- idempotency/retry identity and supersession/invalidation rule.

A handoff is not valid merely because the receiver accepted a syntactically valid message. The receiver's acknowledgement must identify the exact received version and the fields actually consumed. Acknowledgement is not proof that the consumer acted correctly.

## 7. Algorithms AL370.01–AL370.36

- **AL370.01 Pin audit episode:** bind exact task/process/episode, goal, proposition, outcome definition and audit purpose.
- **AL370.02 Resolve canonical owners:** map every monitoring, control, authority, execution, outcome and feedback object to its owner.
- **AL370.03 Pin monitoring snapshot:** consume exact AL-105/220/272-56 assessment refs and snapshot completeness/freshness metadata.
- **AL370.04 Verify task/proposition binding:** compare process, claim, task, evaluation horizon and outcome definition across all handoffs.
- **AL370.05 Verify temporal eligibility:** check event time, valid time, receipt time, clock uncertainty, ordering and invalidation events.
- **AL370.06 Verify semantic payload preservation:** compare source and received fields, scales, units, uncertainty types, status, qualifiers and limitations.
- **AL370.07 Verify missing/unknown preservation:** ensure absent values, unavailable measurements and unknown states are not converted to numeric defaults or negative findings.
- **AL370.08 Verify signal dependence metadata:** inspect common source, shared model, duplicated retrieval, shared evaluator and correlated testimony metadata; do not calculate a replacement evidence synthesis.
- **AL370.09 Verify conflict preservation:** confirm incompatible signals remain explicit and are routed to canonical conflict/uncertainty owners.
- **AL370.10 Verify consumer acknowledgement:** require receiver-issued acknowledgement of exact payload/version and consumed fields.
- **AL370.11 Verify control policy binding:** pin AL-105/220/272-35 policy identity/version, configuration, threshold semantics and selection context.
- **AL370.12 Verify control-decision input closure:** ensure every material decision input has an exact received owner receipt; detect undeclared substitutions.
- **AL370.13 Verify control decision semantics:** distinguish recommendation, candidate, decision, reservation, schedule, ticket, interruption and stop instruction.
- **AL370.14 Verify authority envelope:** consume AL-071/AL-089 permission, safety, emergency and human-approval receipts; never issue authority.
- **AL370.15 Verify consent and task continuity:** inspect user task changes, cancellation, consent withdrawal, scope changes and context invalidation.
- **AL370.16 Verify resource contract:** compare AL-272-35 resource reservation, budget, deadline and measured resource state without reallocating resources.
- **AL370.17 Verify mandatory verification preservation:** ensure mandatory safety/authority checks are not dropped by value-of-computation or cost optimization.
- **AL370.18 Verify orchestration handoff:** consume AL-028 execution request and acknowledgement; distinguish request acceptance from execution.
- **AL370.19 Verify execution lifecycle:** bind started/completed/partial/interrupted/failed/cancelled/unknown states to exact operation IDs.
- **AL370.20 Verify strategy continuity:** detect mid-episode method/strategy changes and bind each result to the strategy that produced it.
- **AL370.21 Verify checkpoint and resume continuity:** consume checkpoint identity, state version and resume receipt; do not infer uninterrupted execution.
- **AL370.22 Verify stop/abstain consistency:** reconcile AL-105/220 abstention/stop findings with AL-028 response/action status and canonical safe-stop authority.
- **AL370.23 Verify human escalation chain:** bind escalation request, recipient role, response, decision authority, timing and unresolved dissent.
- **AL370.24 Verify outcome definition stability:** ensure scoring criteria, task target and success/failure/partial/censored semantics remain version-consistent.
- **AL370.25 Verify outcome source independence:** classify independent, partially dependent, self-scored, shared-model, human-reviewed or unknown evaluation provenance.
- **AL370.26 Verify selective feedback bias:** inspect missing outcomes, rejected/abstained cases, delayed labels, censoring and non-random feedback availability.
- **AL370.27 Verify outcome-to-execution attribution:** bind actual outcome to exact operation, branch, strategy, environment and episode.
- **AL370.28 Verify feedback return routing:** confirm outcome reaches the correct monitoring, calibration, error-memory and strategy owners with exact references.
- **AL370.29 Verify calibration-domain continuity:** ensure feedback is not silently transferred across task/domain/model/tool/policy versions.
- **AL370.30 Verify policy-version attribution:** distinguish outcomes generated under old and new policies; prevent unstratified policy performance claims.
- **AL370.31 Detect circular self-evaluation:** identify when the monitored system, same model or dependent evaluator validates its own output without independent scoring.
- **AL370.32 Verify human override semantics:** preserve override reason, authority, evidence, consent and whether it is an outcome label or governance action.
- **AL370.33 Verify episode closure and pending state:** ensure delayed outcome, pending feedback, missing receipt and open conflict remain nonterminal or explicitly unresolved.
- **AL370.34 Reconcile cross-owner discrepancies:** preserve contradictory or stale owner receipts; route them without arbitration.
- **AL370.35 Produce episode-level handoff matrix:** emit field-by-field conformance, owner refs, missing segments, dependency limitations and exact statuses.
- **AL370.36 Produce deterministic read-only audit receipt:** pin inputs, verdict vector, owner routes, resource boundary and before/after non-mutation evidence.

## 8. Invariants INV370-01–INV370-44

1. **INV370-01:** Every audit pins one exact task/process/episode and declared outcome definition.
2. **INV370-02:** Every monitoring assessment is bound to an exact proposition and process version.
3. **INV370-03:** AL-370 creates no canonical monitoring, control, execution, outcome, feedback or policy record.
4. **INV370-04:** AL-105 remains canonical owner of unified metacognitive monitoring/control and episode outcome evaluation.
5. **INV370-05:** AL-220 remains canonical owner of claim-level calibration, verification and abstention procedures.
6. **INV370-06:** AL-221 remains canonical owner of self-model and capability-boundary representation.
7. **INV370-07:** AL-272-35 remains canonical owner of metareasoning and resource allocation.
8. **INV370-08:** AL-272-56 remains canonical owner of self-model monitoring contracts and cognitive-episode requirements.
9. **INV370-09:** AL-107 remains canonical owner of uncertainty semantics.
10. **INV370-10:** AL-071/AL-089 retain authority and safe-stop boundaries; AL-370 cannot override them.
11. **INV370-11:** Monitoring and control remain separate operations with separate owner receipts.
12. **INV370-12:** Confidence is never substituted for evidence quality, source reliability, competence, permission or safety.
13. **INV370-13:** Missing/unknown values are not converted into zero, false, safe or low-risk.
14. **INV370-14:** Conflicting signals remain visible and are not averaged by AL-370.
15. **INV370-15:** Correlated evidence is not represented as independent corroboration.
16. **INV370-16:** Every handoff preserves exact producer/consumer identity and object version.
17. **INV370-17:** Every handoff preserves task, proposition, episode and outcome-definition identity.
18. **INV370-18:** Stale or invalidated monitoring snapshots cannot be reported as eligible without an owner-issued exception.
19. **INV370-19:** Event time, receipt time, valid time and clock uncertainty remain distinct.
20. **INV370-20:** Semantic payload transformations are explicitly recorded and versioned.
21. **INV370-21:** Receiver acknowledgement is not proof of correct execution or correct interpretation.
22. **INV370-22:** A control recommendation is not an authorized decision.
23. **INV370-23:** A decision, reservation, schedule or computation ticket is not proof of execution.
24. **INV370-24:** Execution status requires exact orchestration/owner receipts.
25. **INV370-25:** Resource budgets never create permission or override mandatory safety verification.
26. **INV370-26:** Consent withdrawal, task cancellation or context invalidation is preserved at the control boundary.
27. **INV370-27:** Emergency stop authority cannot be weakened by metacognitive control.
28. **INV370-28:** Human escalation requires attributable request, recipient role and response/decision status.
29. **INV370-29:** Partial, interrupted, failed and cancelled operations are not scored as completed successes.
30. **INV370-30:** Strategy changes preserve exact temporal and operation attribution.
31. **INV370-31:** Checkpoint/resume events preserve exact checkpoint and state identity.
32. **INV370-32:** Outcome scoring preserves outcome definition, evaluator identity/version and uncertainty.
33. **INV370-33:** Self-scoring is not labelled independent evaluation.
34. **INV370-34:** Missing, delayed, censored and selectively observed outcomes remain explicit.
35. **INV370-35:** Outcome attribution is bound to the exact execution, branch, strategy and environment.
36. **INV370-36:** Feedback return preserves proposition, process, calibration domain and policy version.
37. **INV370-37:** Calibration feedback is not transferred silently across domains or system versions.
38. **INV370-38:** Outcomes from different policy versions are not pooled without an explicit valid comparison design.
39. **INV370-39:** Circular evaluator dependencies are disclosed and excluded from independent evidence claims.
40. **INV370-40:** Human overrides preserve authority basis and are not automatically treated as ground-truth labels.
41. **INV370-41:** Pending feedback and unresolved owner conflicts cannot be marked closed.
42. **INV370-42:** Cross-owner conflicts are preserved and routed; AL-370 does not arbitrate them.
43. **INV370-43:** Same pinned inputs and audit rules produce deterministic audit classifications.
44. **INV370-44:** Before/after integrity checks demonstrate read-only behavior; uninspected boundaries remain explicit.

## 9. Ten transient read-only projections

1. **EpisodeIdentityProjection** — task/process/episode/proposition/outcome-definition identity and temporal boundary.
2. **MonitoringSnapshotProjection** — source monitoring records, proposition binding, freshness, uncertainty components and completeness.
3. **HandoffPayloadProjection** — producer/consumer identity, exact payload version, semantic fields, acknowledgement and transformations.
4. **SignalDependenceProjection** — shared sources, model/evaluator dependencies, correlation declarations and unresolved dependence.
5. **ControlDecisionProjection** — received inputs, policy/version, decision semantics, constraints and owner-issued status.
6. **AuthorityAndResourceProjection** — AL-071/089 authority, consent, safety, mandatory checks and AL-272-35 resource contract.
7. **ExecutionLifecycleProjection** — orchestration request, acknowledgement, ticket, start, progress, interruption, completion and failure.
8. **OutcomeAttributionProjection** — evaluator, outcome definition, execution/strategy/branch/environment and missing/censored status.
9. **FeedbackReturnProjection** — destination owner, proposition, calibration domain, policy version, timing and pending state.
10. **MetacognitiveLoopIntegrityProjection** — end-to-end handoff matrix, verdict vector, owner conflicts, missing receipts and non-mutation proof.

All projections are request-scoped, transient and read-only. They are not persisted as a second control ledger, episode store, scheduler, provenance graph or monitoring engine.

## 10. Verdict vocabulary

### Handoff verdicts

- **CONFORMANT_WITHIN_PINNED_SCOPE** — required handoffs are exact, semantically preserved, eligible and supported by owner receipts.
- **IDENTITY_BINDING_FAILURE** — task, process, proposition, episode or object identity mismatch.
- **STALE_OR_INVALIDATED_INPUT** — monitoring/control input was stale or invalidated for the receiving decision.
- **SEMANTIC_PAYLOAD_LOSS** — status, units, uncertainty, qualifiers or limitations changed/lost at handoff.
- **DEPENDENCE_METADATA_INCOMPLETE** — evidence dependence/correlation cannot be assessed.
- **CONFLICT_SUPPRESSED** — contradictory signals were silently collapsed or omitted.
- **CONTROL_POLICY_UNBOUND** — decision lacks exact policy/configuration identity.
- **AUTHORITY_OR_CONSENT_MISMATCH** — permission, safety, consent or task scope does not support the decision.
- **RESOURCE_CONTRACT_MISMATCH** — reservation/budget/deadline/actual consumption disagree or are unbound.
- **EXECUTION_STATUS_UNPROVEN** — decision/ticket exists but execution event is missing or ambiguous.
- **EXECUTION_ATTRIBUTION_MISMATCH** — operation/branch/strategy identity does not match outcome.
- **OUTCOME_DEFINITION_DRIFT** — scoring definition or target changed without explicit version handling.
- **EVALUATOR_DEPENDENCE_UNDISCLOSED** — self-scoring or shared evaluator dependency is represented as independent.
- **SELECTIVE_FEEDBACK_RISK** — missing/rejected/abstained/censored outcomes threaten feedback interpretation.
- **FEEDBACK_RETURN_FAILURE** — outcome was not returned to the correct owner/domain/policy/episode.
- **POLICY_VERSION_CONTAMINATION** — outcomes from different policy versions are mixed without valid design.
- **PENDING_OR_UNKNOWN** — required handoff/outcome is pending, missing or unobservable.
- **OWNER_RECEIPT_CONFLICT** — canonical owner records disagree.
- **NOT_ASSESSED / NOT_APPLICABLE** — explicitly recorded where appropriate.

No global score is permitted. A loop is closed only when every required handoff has a terminal owner-issued receipt or an explicitly declared pending/unknown state that is not falsely marked complete.

## 11. Cross-owner handoff protocol

1. AL-105 supplies monitoring snapshot, proposition-bound confidence, control decision, strategy/action choice and episode outcome evaluation refs.
2. AL-220 supplies claim assessment, uncertainty decomposition, verification, abstention and calibration refs.
3. AL-221 supplies self-model, capability, competence envelope and runtime state refs.
4. AL-272-35 supplies computation ticket, resource reservation, budget, scheduler decision and execution accounting refs.
5. AL-272-56 supplies cognitive episode, resource observation, strategy monitoring, self-regulation and discrepancy refs.
6. AL-107 supplies uncertainty type/semantics and status.
7. AL-071/089 supply authority, applicability, safety and stop/emergency receipts.
8. AL-028 supplies orchestration request, acknowledgement and execution lifecycle.
9. AL-130 supplies event/trace/provenance refs.
10. AL-131/330 supply belief and governed revision receipts where feedback changes knowledge/policy.
11. AL-356 supplies execution conformance findings.
12. AL-367 supplies downstream exposure/correction findings where revisions affect externalized outputs.
13. AL-368/369 supply context/logic and inference-path assurance findings.

Every receipt must include owner, object/version, contract version, temporal context, completeness, exact consumed fields and stable reference. An owner may return NOT_SUPPORTED or UNKNOWN. AL-370 must preserve that status rather than invent a fallback.

## 12. Failure handling and resource bounds

- Missing receipt → UNKNOWN/PENDING, never inferred success.
- Conflicting owner receipts → OWNER_RECEIPT_CONFLICT; route to owners, do not choose a winner.
- Stale snapshot → STALE_OR_INVALIDATED_INPUT; do not silently refresh from a different version.
- Payload mismatch → SEMANTIC_PAYLOAD_LOSS; preserve both source and receiver versions.
- Resource budget exhaustion during audit → PARTIAL with inspected/uninspected boundary.
- Missing outcome → PENDING/UNKNOWN, not failed, successful or calibrated.
- Delayed outcome → retain event time, receipt time, outcome horizon and censoring.
- Evaluator dependence → report dependence class; do not call it independent.
- Permission denial → report inability to verify; do not retry using broader privileges.
- Privacy restriction → preserve redaction and limitation; do not expose restricted content.
- Audit itself must be bounded by maximum receipts, handoff count, episode duration, recursion depth and CPU/memory/time budget.

## 13. Research and evidence discipline

Research 69 supports functional distinctions among monitoring, confidence, control and information seeking. It does not establish that a computational system has subjective self-awareness or that a human metacognitive mechanism transfers unchanged to software.

For every transferred finding preserve:
- species/population or computational system under study;
- task and operational definition;
- whether monitoring and control were separately measured;
- confidence measure and outcome criterion;
- feedback timing and availability;
- intervention/manipulation and comparison condition;
- sample size, uncertainty, replication and limitations;
- transfer assumption to IThink and its validation status.

## 14. Validation status and limitations

- Architecture specification: WRITTEN.
- Research 69: WRITTEN.
- EXP-283: 84 scenarios documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- Runtime API/schema inspection: PARTIAL; exact cross-owner receipt fields require owner confirmation.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN by project rule.

A positive AL-370 finding means only that the inspected handoff chain is consistent for the pinned episode and declared boundary. It does not prove that the monitoring signal was psychologically or computationally complete, that the chosen policy was optimal, that the outcome was caused by the action, or that IThink possesses human-like metacognition.
