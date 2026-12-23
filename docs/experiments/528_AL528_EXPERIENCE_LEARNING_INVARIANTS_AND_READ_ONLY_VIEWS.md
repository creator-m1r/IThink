# AL-AR04-528 — Invariants and Read-only Learning Views

## 1. Invariant register

- **INV-528-001:** [experience identity and provenance] Every learning episode has a stable identifier and immutable origin reference.
- **INV-528-002:** [experience identity and provenance] An episode records its task, context, temporal scope and environment.
- **INV-528-003:** [experience identity and provenance] An episode distinguishes observed events from reconstructed narrative.
- **INV-528-004:** [experience identity and provenance] User reports, sensor observations, tool outputs and generated content retain distinct provenance types.
- **INV-528-005:** [experience identity and provenance] Source identity and source reliability are separate fields.
- **INV-528-006:** [experience identity and provenance] Episode revisions do not rewrite the original captured record.
- **INV-528-007:** [experience identity and provenance] Missing episode fields remain explicitly missing rather than inferred.
- **INV-528-008:** [experience identity and provenance] Experience records preserve the exact artifact, model and policy revisions involved.
- **INV-528-009:** [experience identity and provenance] Repeated copies of one episode are not counted as independent experiences.
- **INV-528-010:** [experience identity and provenance] Experience deduplication preserves meaningful context differences.
- **INV-528-011:** [expectation and observation] Every error comparison identifies the expectation being tested.
- **INV-528-012:** [expectation and observation] An expectation is linked to its issuing model, decision or plan revision.
- **INV-528-013:** [expectation and observation] Observed outcomes retain measurement uncertainty and calibration context.
- **INV-528-014:** [expectation and observation] Expected and observed quantities must have compatible units and definitions.
- **INV-528-015:** [expectation and observation] Temporal alignment is required before comparing time-dependent observations.
- **INV-528-016:** [expectation and observation] A delayed outcome is not automatically an error at an earlier cutoff.
- **INV-528-017:** [expectation and observation] Absence of observation is not interpreted as zero outcome.
- **INV-528-018:** [expectation and observation] An unmet goal is distinguished from an inaccurate prediction.
- **INV-528-019:** [expectation and observation] An execution deviation is distinguished from a mistaken plan.
- **INV-528-020:** [expectation and observation] A criterion change is distinguished from a factual prediction error.
- **INV-528-021:** [error classification] Error classification is provisional until supporting evidence is evaluated.
- **INV-528-022:** [error classification] Prediction error is not automatically a model defect.
- **INV-528-023:** [error classification] Measurement error is not automatically a world-state change.
- **INV-528-024:** [error classification] Observation disagreement is not automatically resolved by majority vote.
- **INV-528-025:** [error classification] Semantic misunderstanding is distinguished from factual ignorance.
- **INV-528-026:** [error classification] Retrieval failure is distinguished from absence of stored knowledge.
- **INV-528-027:** [error classification] Memory reconstruction error is distinguished from source-record error.
- **INV-528-028:** [error classification] Decision regret is distinguished from an objectively incorrect decision.
- **INV-528-029:** [error classification] Bad outcome is not sufficient evidence of bad process.
- **INV-528-030:** [error classification] Good outcome is not sufficient evidence of correct model or reasoning.
- **INV-528-031:** [pipeline localization] Error analysis considers every relevant cognitive stage, not only the final output.
- **INV-528-032:** [pipeline localization] Candidate root causes are represented separately from observed symptoms.
- **INV-528-033:** [pipeline localization] Multiple contributing causes may coexist.
- **INV-528-034:** [pipeline localization] Cause attribution may remain unresolved.
- **INV-528-035:** [pipeline localization] Pipeline traces preserve intermediate representations where lawfully available.
- **INV-528-036:** [pipeline localization] Historical reconstruction uses the original information cutoff.
- **INV-528-037:** [pipeline localization] Later knowledge is not attributed to the earlier system state.
- **INV-528-038:** [pipeline localization] An error may originate upstream from the component that exposes it.
- **INV-528-039:** [pipeline localization] Downstream propagation is traced through explicit dependency links.
- **INV-528-040:** [pipeline localization] Local correction must not conceal an upstream defect.
- **INV-528-041:** [causal explanation] Temporal sequence alone does not establish causation.
- **INV-528-042:** [causal explanation] Correlation alone does not establish a causal mechanism.
- **INV-528-043:** [causal explanation] Intervention claims follow AL-522 identification and validity rules.
- **INV-528-044:** [causal explanation] Counterfactual explanations remain explicitly hypothetical.
- **INV-528-045:** [causal explanation] Confounding and selection effects are considered where relevant.
- **INV-528-046:** [causal explanation] Mechanism claims include scope and boundary conditions.
- **INV-528-047:** [causal explanation] An unidentifiable cause remains unidentifiable until new evidence arrives.
- **INV-528-048:** [causal explanation] Multiple causal hypotheses remain live when evidence does not discriminate.
- **INV-528-049:** [causal explanation] Error clustering is not treated as causal proof.
- **INV-528-050:** [causal explanation] Root-cause labels are not treated as explanations without a mechanism.
- **INV-528-051:** [evidence and inquiry] Every material learning claim links to evidence provenance.
- **INV-528-052:** [evidence and inquiry] Evidence dependence is retained to prevent duplicate support counting.
- **INV-528-053:** [evidence and inquiry] Disconfirming evidence is actively sought.
- **INV-528-054:** [evidence and inquiry] Negative evidence is interpreted only within its detection capability.
- **INV-528-055:** [evidence and inquiry] Small samples do not justify broad generalization.
- **INV-528-056:** [evidence and inquiry] Repeated observations under one shared failure condition are not independent replications.
- **INV-528-057:** [evidence and inquiry] Evidence quality is multidimensional.
- **INV-528-058:** [evidence and inquiry] Contradictions are preserved through AL-521 rather than silently removed.
- **INV-528-059:** [evidence and inquiry] New information requests pass through AL-524 governance.
- **INV-528-060:** [evidence and inquiry] Scientific hypothesis tests remain under AL-519 ownership.
- **INV-528-061:** [candidate lessons] A lesson is a proposal until its validation requirements are satisfied.
- **INV-528-062:** [candidate lessons] Candidate rules include explicit applicability conditions.
- **INV-528-063:** [candidate lessons] Candidate rules include known exceptions and counterexamples.
- **INV-528-064:** [candidate lessons] Lessons distinguish descriptive regularities from causal rules.
- **INV-528-065:** [candidate lessons] Lessons distinguish procedural recommendations from factual claims.
- **INV-528-066:** [candidate lessons] Generated hypotheses are labeled as generated hypotheses.
- **INV-528-067:** [candidate lessons] User-authored rules retain user attribution.
- **INV-528-068:** [candidate lessons] Lessons do not gain authority merely through repetition.
- **INV-528-069:** [candidate lessons] Confidence is not increased solely because a lesson is fluent or simple.
- **INV-528-070:** [candidate lessons] Unresolved lessons remain available as unresolved, not silently promoted.
- **INV-528-071:** [validation and generalization] Every proposed correction has a testable expected effect.
- **INV-528-072:** [validation and generalization] Validation includes cases that previously succeeded.
- **INV-528-073:** [validation and generalization] Validation includes known failures and boundary conditions.
- **INV-528-074:** [validation and generalization] Validation includes plausible counterexamples.
- **INV-528-075:** [validation and generalization] Test data provenance and selection criteria are recorded.
- **INV-528-076:** [validation and generalization] Training and evaluation evidence are distinguished.
- **INV-528-077:** [validation and generalization] Evaluation cases are not silently reused as training evidence.
- **INV-528-078:** [validation and generalization] Near transfer and far transfer are reported separately.
- **INV-528-079:** [validation and generalization] Generalization scope is limited by tested coverage.
- **INV-528-080:** [validation and generalization] Unseen conditions remain explicitly unverified.
- **INV-528-081:** [stability and plasticity] Recent evidence does not automatically override older validated knowledge.
- **INV-528-082:** [stability and plasticity] Older knowledge does not remain authoritative merely because it is old.
- **INV-528-083:** [stability and plasticity] Knowledge revision considers both adaptation and regression risk.
- **INV-528-084:** [stability and plasticity] Previously validated competencies receive regression protection.
- **INV-528-085:** [stability and plasticity] Catastrophic forgetting risk is explicitly assessed for continual learning.
- **INV-528-086:** [stability and plasticity] Plasticity loss and overfitting are monitored as distinct risks.
- **INV-528-087:** [stability and plasticity] New tasks do not silently erase prior task competence.
- **INV-528-088:** [stability and plasticity] Rehearsal or replay data preserve original provenance and permissions.
- **INV-528-089:** [stability and plasticity] Memory retention policy is not overridden by a learning objective.
- **INV-528-090:** [stability and plasticity] Stability-plasticity trade-offs are recorded, not hidden in one score.
- **INV-528-091:** [change governance] Learning analysis cannot directly mutate production knowledge.
- **INV-528-092:** [change governance] Every proposed change has an accountable owner.
- **INV-528-093:** [change governance] Every approved change has a reviewer or explicit delegated authority.
- **INV-528-094:** [change governance] High-impact changes require stronger evidence and review.
- **INV-528-095:** [change governance] Safety-critical changes require domain-specific validation.
- **INV-528-096:** [change governance] Policy changes require policy authority.
- **INV-528-097:** [change governance] User-owned preferences require user-authorized update.
- **INV-528-098:** [change governance] Model changes and knowledge changes are distinct change classes.
- **INV-528-099:** [change governance] Self-modification is not authorized by successful evaluation alone.
- **INV-528-100:** [change governance] Rollback is defined before high-impact deployment.
- **INV-528-101:** [versioning and rollback] Approved revisions have immutable version identifiers.
- **INV-528-102:** [versioning and rollback] Prior approved versions remain retrievable subject to lawful retention.
- **INV-528-103:** [versioning and rollback] Supersession links old and new revisions.
- **INV-528-104:** [versioning and rollback] Rollback records the trigger, authority and affected scope.
- **INV-528-105:** [versioning and rollback] Rollback does not erase the incident history.
- **INV-528-106:** [versioning and rollback] Partial deployment is explicitly represented.
- **INV-528-107:** [versioning and rollback] Consumers identify the exact revision they use.
- **INV-528-108:** [versioning and rollback] Unvalidated revisions are not served as authoritative knowledge.
- **INV-528-109:** [versioning and rollback] Concurrent proposals are reconciled without last-write-wins assumption.
- **INV-528-110:** [versioning and rollback] Conflicting revisions remain visible until governed.
- **INV-528-111:** [cross-system ownership] AL-525 owns memory lifecycle, not AL-528 learning disposition.
- **INV-528-112:** [cross-system ownership] AL-528 owns experience-based learning analysis and revision proposals.
- **INV-528-113:** [cross-system ownership] AL-520 owns cumulative evidence synthesis, not operational change approval.
- **INV-528-114:** [cross-system ownership] AL-521 owns contradiction governance, not unilateral contradiction deletion.
- **INV-528-115:** [cross-system ownership] AL-522 owns causal mechanism semantics.
- **INV-528-116:** [cross-system ownership] AL-523 owns dynamic world-state and forecast semantics.
- **INV-528-117:** [cross-system ownership] AL-526 owns goals and plan execution monitoring.
- **INV-528-118:** [cross-system ownership] AL-527 owns deliberation and decision status.
- **INV-528-119:** [cross-system ownership] AL-144 owns execution and computation provenance.
- **INV-528-120:** [cross-system ownership] AL-113 remains the canonical world model.
- **INV-528-121:** [decision and action separation] A learning proposal is not a decision to deploy it.
- **INV-528-122:** [decision and action separation] Approval is not deployment.
- **INV-528-123:** [decision and action separation] Deployment is not proof of effectiveness.
- **INV-528-124:** [decision and action separation] An evaluation simulation is not real-world execution.
- **INV-528-125:** [decision and action separation] Execution traces are not automatically outcome validation.
- **INV-528-126:** [decision and action separation] Learning cannot grant itself access or execution permissions.
- **INV-528-127:** [decision and action separation] External experiments require separate authorization.
- **INV-528-128:** [decision and action separation] Physical changes require applicable safety controls.
- **INV-528-129:** [decision and action separation] Financial and legal actions retain their authority boundaries.
- **INV-528-130:** [decision and action separation] Human review is not presumed from silence.
- **INV-528-131:** [uncertainty and calibration] Uncertainty types remain distinct throughout learning.
- **INV-528-132:** [uncertainty and calibration] Confidence is not represented by one universal scalar.
- **INV-528-133:** [uncertainty and calibration] Calibration is assessed on repeated appropriate cases.
- **INV-528-134:** [uncertainty and calibration] Single-case surprise does not establish systematic miscalibration.
- **INV-528-135:** [uncertainty and calibration] Prediction error magnitude and model uncertainty are separate.
- **INV-528-136:** [uncertainty and calibration] Stochastic variability is not automatically treated as failure.
- **INV-528-137:** [uncertainty and calibration] Distribution shift is not automatically treated as concept drift.
- **INV-528-138:** [uncertainty and calibration] Unknown causes remain explicit.
- **INV-528-139:** [uncertainty and calibration] Learning summaries disclose sample and coverage limitations.
- **INV-528-140:** [uncertainty and calibration] Model adequacy is reviewed by AL-041 and AL-477.
- **INV-528-141:** [memory and temporal semantics] Experience capture time and event time are distinct.
- **INV-528-142:** [memory and temporal semantics] Observation time and ingestion time are distinct.
- **INV-528-143:** [memory and temporal semantics] Decision-time knowledge is reconstructed as-of its evidence cutoff.
- **INV-528-144:** [memory and temporal semantics] Later evidence may revise current belief but not historical knowledge state.
- **INV-528-145:** [memory and temporal semantics] Memory retrieval does not prove a lesson remains applicable.
- **INV-528-146:** [memory and temporal semantics] Consolidation preserves links to original episodes.
- **INV-528-147:** [memory and temporal semantics] Repeated patterns do not erase episode-specific exceptions.
- **INV-528-148:** [memory and temporal semantics] Prospective commitments remain distinct from completed outcomes.
- **INV-528-149:** [memory and temporal semantics] Retention and deletion obligations apply to learning traces.
- **INV-528-150:** [memory and temporal semantics] Deleted content is not recreated through derived lesson caches.
- **INV-528-151:** [drift and environment] Environment change is considered before revising a general rule.
- **INV-528-152:** [drift and environment] Task distribution change is distinguished from measurement drift.
- **INV-528-153:** [drift and environment] Sensor drift is checked before interpreting data drift.
- **INV-528-154:** [drift and environment] Concept drift requires evidence about changed input-output relationships.
- **INV-528-155:** [drift and environment] Seasonality and known periodicity are not automatically drift.
- **INV-528-156:** [drift and environment] Change-point detection outputs remain hypotheses pending qualification.
- **INV-528-157:** [drift and environment] Old models may remain valid in their original domain.
- **INV-528-158:** [drift and environment] Domain transfer requires explicit transportability review.
- **INV-528-159:** [drift and environment] Out-of-distribution cases are identified when support permits.
- **INV-528-160:** [drift and environment] Performance monitoring includes subgroup and context variation where lawful.
- **INV-528-161:** [failure and incident learning] Near misses may provide learning evidence without being equated to realized harm.
- **INV-528-162:** [failure and incident learning] Severity and frequency are recorded separately.
- **INV-528-163:** [failure and incident learning] Incident analysis avoids hindsight-only blame attribution.
- **INV-528-164:** [failure and incident learning] Contributing conditions are distinguished from individual actions.
- **INV-528-165:** [failure and incident learning] Failure reports preserve uncertainty and dissent.
- **INV-528-166:** [failure and incident learning] Containment is distinct from root-cause correction.
- **INV-528-167:** [failure and incident learning] Corrective actions have owners and verification criteria.
- **INV-528-168:** [failure and incident learning] Repeated incidents trigger escalation, not silent threshold relaxation.
- **INV-528-169:** [failure and incident learning] Learning from failure does not reward unsafe experimentation.
- **INV-528-170:** [failure and incident learning] Lessons from one incident are not generalized beyond evidence scope.
- **INV-528-171:** [explanations and metacognition] The system can explain why it believes a prior result was wrong.
- **INV-528-172:** [explanations and metacognition] Explanations identify evidence, assumptions and unresolved causes.
- **INV-528-173:** [explanations and metacognition] Explanation fluency is not evidence of correct diagnosis.
- **INV-528-174:** [explanations and metacognition] Self-explanation prompts are adapted to task complexity.
- **INV-528-175:** [explanations and metacognition] Error feedback is specific and actionable where possible.
- **INV-528-176:** [explanations and metacognition] Learning reports distinguish diagnosis from correction.
- **INV-528-177:** [explanations and metacognition] Metacognitive uncertainty is surfaced to AL-435.
- **INV-528-178:** [explanations and metacognition] System confidence is not confused with emotional or motivational states.
- **INV-528-179:** [explanations and metacognition] Uncertainty is communicated without stigmatizing failure.
- **INV-528-180:** [explanations and metacognition] Error labels describe system behavior, not personal worth.
- **INV-528-181:** [resource governance] Error analysis has explicit compute, time and memory budgets.
- **INV-528-182:** [resource governance] Search termination criteria are recorded.
- **INV-528-183:** [resource governance] Resource exhaustion yields unresolved status rather than fabricated cause.
- **INV-528-184:** [resource governance] Analysis depth is proportional to impact and recurrence.
- **INV-528-185:** [resource governance] Low-impact anomalies may be sampled under documented policy.
- **INV-528-186:** [resource governance] High-impact anomalies are not suppressed solely to save resources.
- **INV-528-187:** [resource governance] Duplicate analysis work is coordinated through shared episode identity.
- **INV-528-188:** [resource governance] Parallel investigations share evidence lineage.
- **INV-528-189:** [resource governance] Conflicting analyst conclusions remain visible.
- **INV-528-190:** [resource governance] Resource limits do not silently reduce validation requirements.
- **INV-528-191:** [privacy and security] Learning traces collect only data necessary for the stated purpose.
- **INV-528-192:** [privacy and security] Sensitive personal attributes are not inferred for error personalization.
- **INV-528-193:** [privacy and security] Access controls apply to raw episodes and derived lessons.
- **INV-528-194:** [privacy and security] Private user content is not converted into shared training material without authority.
- **INV-528-195:** [privacy and security] Retention schedules apply to derived caches and indexes.
- **INV-528-196:** [privacy and security] Deletion requests propagate to eligible derived copies.
- **INV-528-197:** [privacy and security] Auditability does not justify retaining prohibited data.
- **INV-528-198:** [privacy and security] Security incidents are not used as ordinary training examples without controls.
- **INV-528-199:** [privacy and security] External data acquisition follows authorization and licensing requirements.
- **INV-528-200:** [privacy and security] Learning outputs cannot expose confidential source content to unauthorized audiences.
- **INV-528-201:** [reporting and measurement] Learning metrics disclose their denominators and sampling frame.
- **INV-528-202:** [reporting and measurement] Aggregate improvement does not conceal critical subgroup regression.
- **INV-528-203:** [reporting and measurement] Accuracy metrics do not replace safety or calibration metrics.
- **INV-528-204:** [reporting and measurement] Evaluation protocol is fixed before scoring where feasible.
- **INV-528-205:** [reporting and measurement] Benchmark leakage is assessed.
- **INV-528-206:** [reporting and measurement] Metric changes are versioned.
- **INV-528-207:** [reporting and measurement] Success criteria are not redefined after observing results without disclosure.
- **INV-528-208:** [reporting and measurement] Reported gains distinguish statistical from practical significance.
- **INV-528-209:** [reporting and measurement] Negative and null results are retained.
- **INV-528-210:** [reporting and measurement] Failure to reproduce is itself recorded evidence.
- **INV-528-211:** [operational lifecycle] Every learning episode has an explicit lifecycle status.
- **INV-528-212:** [operational lifecycle] Candidate lessons can be retained without deployment.
- **INV-528-213:** [operational lifecycle] Rejected lessons preserve rejection rationale.
- **INV-528-214:** [operational lifecycle] Quarantined lessons are excluded from authoritative retrieval.
- **INV-528-215:** [operational lifecycle] Deprecated lessons disclose replacement or reason.
- **INV-528-216:** [operational lifecycle] Unresolved cases have a follow-up condition.
- **INV-528-217:** [operational lifecycle] Closure requires a recorded disposition.
- **INV-528-218:** [operational lifecycle] Post-deployment monitoring has a defined end or renewal rule.
- **INV-528-219:** [operational lifecycle] Learning debt and unresolved risks are queryable.
- **INV-528-220:** [operational lifecycle] All procedures define failure handling and termination.

**Count:** 220 unique invariant statements. These are normative requirements, not evidence that a runtime implementation currently enforces them.

## 2. Read-only views

### V528.01 — Experience episode ledger

Immutable experience references, context, inputs, actions, observations, outcomes and provenance.

**Access contract:** read-only, revision-pinned, permission-filtered, provenance-preserving and uncertainty-preserving. No write, approval, deployment or execution side effect.
### V528.02 — Expectation and discrepancy map

Expected-versus-observed comparisons, discrepancy classes, time alignment and measurement quality.

**Access contract:** read-only, revision-pinned, permission-filtered, provenance-preserving and uncertainty-preserving. No write, approval, deployment or execution side effect.
### V528.03 — Error localization trace

Candidate pipeline stages, intermediate representations, dependency links and historical evidence cutoff.

**Access contract:** read-only, revision-pinned, permission-filtered, provenance-preserving and uncertainty-preserving. No write, approval, deployment or execution side effect.
### V528.04 — Competing explanation register

Root-cause hypotheses, supporting and disconfirming evidence, causal status and unresolved alternatives.

**Access contract:** read-only, revision-pinned, permission-filtered, provenance-preserving and uncertainty-preserving. No write, approval, deployment or execution side effect.
### V528.05 — Candidate lesson registry

Proposed rules, scope, exceptions, counterexamples, provenance and validation state.

**Access contract:** read-only, revision-pinned, permission-filtered, provenance-preserving and uncertainty-preserving. No write, approval, deployment or execution side effect.
### V528.06 — Correction and regression matrix

Proposed revisions, affected competencies, positive/negative cases, transfer tests and regression risk.

**Access contract:** read-only, revision-pinned, permission-filtered, provenance-preserving and uncertainty-preserving. No write, approval, deployment or execution side effect.
### V528.07 — Knowledge revision and rollback history

Approved revisions, reviewers, deployment references, supersession, rollback and consumer versions.

**Access contract:** read-only, revision-pinned, permission-filtered, provenance-preserving and uncertainty-preserving. No write, approval, deployment or execution side effect.
### V528.08 — Learning health and drift monitor

Recurrence, calibration, drift, post-change outcomes, resource use and unresolved learning debt.

**Access contract:** read-only, revision-pinned, permission-filtered, provenance-preserving and uncertainty-preserving. No write, approval, deployment or execution side effect.
