# AL-AR04-573 — Unified Cognitive Attention, Active Observation and Information-Seeking Control

**Status:** L1 documentary specification. **Dependency:** AL-572 → AL-571 → AL-570 and prior AL-AR04 stages. **Architecture:** one unified cognitive system with explicit attention-control algorithms. **Governance:** no autonomous policy activation, sensor actuation or external action.

## 1. Purpose

AL-573 specifies how the unified digital brain allocates limited processing capacity to goals, observations, memories, questions and unresolved hypotheses; decides what to inspect next; chooses between retrieval, observation, measurement, experiment, clarification and abstention; maintains and switches focus; and determines when information acquisition is sufficient or should stop.

Attention is not treated as a single opaque scalar. It is an auditable control process combining goal relevance, sensory salience, uncertainty, diagnosticity, expected information value, urgency, risk, resource cost, user direction and policy constraints. Each component remains inspectable.

## 2. Research basis and limits

Research on information demand proposes that attention can selectively sample inputs according to expected information gain, involving prior uncertainty and stimulus diagnosticity [1]. Work on information seeking distinguishes information acquisition from downstream choice and explores instrumental and non-instrumental motives [2]. Active data selection connects expected information gain with experimental design and resource-aware sampling [3]. Active sampling research distinguishes task-relevant sampling from open-ended search [4].

Cognitive-control research informs focus maintenance, conflict handling and task switching [12–19]. Human neural findings are inspiration and constraints for an algorithmic specification, not proof that software has human attention, subjective curiosity or consciousness. Predictive-processing and active-inference accounts have contested empirical scope; AL-573 treats them as optional model families, not foundational truth [6–7].

Information avoidance can be rational under privacy, overload, harm, irrelevance or limited coping capacity; failure to seek information must not automatically be labeled irrational [9]. External salience, novelty, engagement history and reward signals must not override explicit user intent or safety boundaries.

## 3. Core distinctions

1. Attention ≠ perception.
2. Attention ≠ truth or evidence strength.
3. Salience ≠ relevance.
4. Novelty ≠ importance.
5. Goal relevance ≠ urgency.
6. Information volume ≠ information gain.
7. Expected information gain ≠ realized information gain.
8. Epistemic value ≠ instrumental decision value.
9. Curiosity ≠ authorization.
10. Priority ≠ permission.
11. Observation selection ≠ sensor actuation.
12. Search ≠ measurement ≠ experiment.
13. Information absence ≠ evidence of nonexistence.
14. Deferral ≠ failure when justified and recorded.
15. Focus maintenance ≠ rigidity.
16. Switching ≠ uncontrolled distraction.
17. Checkpoint ≠ canonical memory.
18. Attention score ≠ confidence in a claim.
19. Evidence sufficiency ≠ universal certainty.
20. Stopping ≠ proof that no further information exists.
21. Human override ≠ policy corruption.
22. Policy proposal ≠ activated policy.
23. Tool capability ≠ user authorization.
24. Task completion ≠ authority for a new task.
25. Attention cycle closure ≠ external action authorization.

## 4. Architecture

### 4.1 Candidate target field

Each candidate target contains stable identity, target type, source and provenance, content scope, modality, task and goal revision, freshness, uncertainty, novelty, relevance components, urgency, diagnosticity, expected information gain, epistemic/instrumental value, risk, cost, access labels, expiry and availability.

Candidate targets include unresolved claims, missing observations, sensor streams, memory retrievals, contradictions, alternative hypotheses, pending user questions, task obligations, model residuals, unobserved scene regions and proposed experiments.

### 4.2 Decomposed attention dimensions

- Goal alignment: direct relationship to active goal and subgoal.
- Bottom-up salience: stimulus-driven change or prominence.
- Uncertainty: unresolved state and evidence gap.
- Diagnosticity: capacity to distinguish alternatives.
- Expected information gain: anticipated change in a declared representation.
- Instrumental value: expected contribution to task outcome.
- Epistemic value: expected improvement of knowledge independent of immediate task reward.
- Urgency: time-bound obligation or hazard.
- Risk: harm, privacy, rights, security and irreversibility.
- Cost: acquisition, processing, verification, storage, latency, energy and opportunity cost.
- User direction: explicit instruction and scope.
- Governance: hard constraints and authorization.

No universal scalar is required. Hard constraints filter inadmissible candidates before soft ranking. When dimensions are incomparable or estimates too uncertain, preserve a partial order or ask for clarification.

### 4.3 Information-gap model

A gap record identifies the affected claim/state, unknown variable, competing hypotheses, missing source, conflict, staleness or coverage failure; its scope, owner, severity, evidence requirement and closure predicate. Gaps are not erased when a search fails. They can be closed, narrowed, deferred, blocked, superseded or left unresolved.

### 4.4 Expected information gain

For a candidate observation action a, hypotheses/state H, and possible outcome o, a future implementation may estimate:

\[
EIG(a)=H(P(H\\mid D))-\\mathbb{E}_{o\\sim P(o\\mid a,D)}[H(P(H\\mid D,o,a))]
\]

This expression is meaningful only when the state representation, probability semantics, prior, likelihood/outcome model, observation action, horizon and assumptions are declared. Alternative measures such as expected posterior variance reduction, expected KL divergence, expected decision improvement or set reduction may be used where their semantics fit better. They are not interchangeable without justification.

EIG is not the same as decision value. A measurement can reduce uncertainty but have no practical impact; an observation with modest EIG may be mandatory for safety or compliance. Correlated observations must not be double-counted.

### 4.5 Focus controller

Focus has identity, task and goal revision, target scope, rationale, budget, start time, deadline, exit predicate, interruption policy and checkpoint. The controller monitors drift, repeated loops, diminishing yield, deadlines, newly discovered hazards and explicit user interruptions. Switching creates a checkpoint; resumption revalidates evidence freshness and goal revision.

### 4.6 Active observation planner

The planner turns a gap into a proposed query, retrieval, measurement, experiment or observation. The plan declares the uncertainty to reduce, target, modality, time window, sampling resolution, vantage/query scope, expected outcomes, cost, risk, access and authorization. Choosing a plan never itself authorizes physical sensor actuation or external side effects.

### 4.7 Search and stopping controller

Strategy selection considers gap type, expected diagnosticity, cost, time, safety, evidence requirements and source availability. Stopping predicates include task-specific evidence sufficiency, low marginal value, decision stability, deadline, budget, risk, source unavailability or user instruction. Every stop preserves residual uncertainty and unfulfilled obligations.

### 4.8 Learning and governance

Actual information yield, missed targets, false capture, switching cost, calibration drift and user overrides can produce policy-improvement proposals. A proposal includes evidence, counterexamples, affected tasks, risk analysis, regression suite, owner and rollback. It cannot alter canonical policy until approved.

## 5. Attention-control cycle

1. Read active goal, user scope, safety obligations and AL-570 executive-control state.
2. Enumerate candidate targets from AL-571 workspace, AL-572 perception, AL-568 retrieval, AL-569 reasoning, AL-565 inquiry and current task state.
3. Validate provenance, freshness, scope, availability, access and expiry.
4. Detect and type information gaps.
5. Compute decomposed relevance, salience, uncertainty, diagnosticity, value, urgency, risk and cost.
6. Apply hard constraints and authorization filters.
7. Rank admissible targets or preserve a partial order.
8. Allocate attention budget and establish/maintain focus.
9. Choose information strategy and formulate answerable questions.
10. If observation is needed, request a typed plan from AL-572 and separate plan selection from sensor authorization.
11. Evaluate observation outcomes against prior predictions and quality expectations.
12. Update gap status, target ranking and focus policy.
13. Stop, defer, switch or resume according to explicit predicates.
14. Publish focus and unresolved obligations to AL-571.
15. Record full trace and any governance-gated learning proposal.

## 6. Forty procedures AL573.01–AL573.40

### AL573.01 — Attention task contract

Create a task-scoped contract preserving goal revision, user scope, deadlines, risk, access and completion predicates.

### AL573.02 — Candidate source enumeration

Enumerate external observations, memories, questions, hypotheses, active processes and permitted tools with provenance.

### AL573.03 — Attention target representation

Represent each target by identity, source, scope, modality, novelty, uncertainty, relevance, urgency, risk, cost and freshness.

### AL573.04 — Relevance and goal alignment

Assess direct and indirect alignment with active goals and obligations; retain rationale.

### AL573.05 — Bottom-up salience assessment

Estimate stimulus-driven salience without treating prominence as importance, truth or permission.

### AL573.06 — Top-down goal-directed attention

Allocate priority using explicit goals, user intent, safety constraints and task state.

### AL573.07 — Uncertainty and information-gap detection

Detect missing facts, unresolved hypotheses, conflicting evidence, stale data and unobserved regions.

### AL573.08 — Expected information gain estimation

Estimate expected change in a declared belief/state representation with explicit priors, outcomes and assumptions.

### AL573.09 — Diagnosticity and discriminative value

Estimate whether information can discriminate live alternatives rather than merely increase volume.

### AL573.10 — Epistemic and instrumental value separation

Keep epistemic, instrumental, intrinsic, risk-reduction and compliance value separate.

### AL573.11 — Information cost and resource accounting

Estimate acquisition, processing, verification, storage, latency, energy, bandwidth and opportunity costs.

### AL573.12 — Risk and harm assessment

Evaluate safety, privacy, security, rights and irreversible-side-effect risks before selection.

### AL573.13 — Attention arbitration and priority

Rank admissible targets using declared policy; preserve incomparable candidates and rationale.

### AL573.14 — Attention budget and capacity control

Allocate bounded processing, time, memory, bandwidth and sensor budgets with safety reserves.

### AL573.15 — Focus establishment and commitment

Establish focus identity, scope, rationale, budget, exit criteria, interruption policy and checkpoint.

### AL573.16 — Focus maintenance and drift detection

Detect drift, loops, stale premises and diminishing diagnostic yield.

### AL573.17 — Attention switching and preemption

Switch only under declared priority, deadline, safety, user instruction or value conditions; checkpoint displaced work.

### AL573.18 — Task resumption and context restoration

Restore goal revision, evidence references, pending questions, process state, budget and next obligation.

### AL573.19 — Active observation planning

Translate an information gap into an observation plan with target, modality, vantage, time and expected outcomes.

### AL573.20 — Active sensing authorization

Separate choosing an observation from permission to operate a sensor, service or physical actuator.

### AL573.21 — Information-seeking strategy selection

Choose retrieval, rereading, query, measurement, experiment, observation, clarification or abstention.

### AL573.22 — Question formulation and decomposition

Decompose broad uncertainty into answerable questions, variables, outcomes and dependencies.

### AL573.23 — Exploration versus exploitation arbitration

Balance model-improving exploration against task progress under horizon, cost and reversibility constraints.

### AL573.24 — Curiosity and novelty regulation

Represent novelty and epistemic interest as optional signals bounded by user intent, relevance and safety.

### AL573.25 — Information avoidance and deferral analysis

Distinguish justified deferral, overload, privacy limits, low value, unavailable evidence and avoidance.

### AL573.26 — Search stopping and sufficiency

Stop on sufficiency, marginal value, stability, budget, deadline, risk or explicit user instruction; retain residual gaps.

### AL573.27 — Repeated-query and redundancy control

Detect repeated retrieval/sensing without independent evidence and prevent unproductive loops.

### AL573.28 — Observation outcome evaluation

Compare actual observation with expected outcome, quality, diagnosticity and cost.

### AL573.29 — Attention policy calibration

Evaluate priority and information-gain estimates against yield, misses, distraction, cost and calibration.

### AL573.30 — Attention failure and recovery

Handle unavailable sources, sensor failures, overload, interruption, conflicting priorities and exhausted budgets.

### AL573.31 — Human-directed attention and clarification

Honor explicit user focus; clarify ambiguity when it materially changes target selection or authorization.

### AL573.32 — Multi-timescale attention coordination

Coordinate immediate, session, project and long-term commitments without silently overriding current instructions.

### AL573.33 — Attention handoff to global workspace

Publish selected target, rationale, gap, priority, budget, focus and unresolved alternatives to AL-571.

### AL573.34 — Attention and perception coordination

Request typed observations from AL-572 and return quality, uncertainty and provenance to attention evaluation.

### AL573.35 — Attention and memory coordination

Retrieve from AL-568 and propose memory candidates through AL-567 owner governance.

### AL573.36 — Attention and reasoning coordination

Route prioritized questions to AL-569 without treating priority as evidence strength.

### AL573.37 — Attention and inquiry coordination

Coordinate AL-565 experiments and AL-564 causal hypotheses without granting certification or authorization.

### AL573.38 — Attention governance and audit

Record target selection, ranking, focus changes, sensing authorization, deferrals, stops and human overrides.

### AL573.39 — Attention policy learning proposal

Create reviewable policy-improvement proposals from outcomes; require owner approval, regression and rollback.

### AL573.40 — Attention cycle closure

Close with obligations, evidence, residual gaps, cost, failures and proposals; never self-activate policy changes.

## 7. Required data artifacts

AttentionTaskContract, AttentionTarget, TargetEvidenceLink, AttentionDimensionVector, RelevanceAssessment, SalienceAssessment, InformationGap, HypothesisSetReference, ExpectedInformationGainEstimate, DiagnosticityEstimate, EpistemicValueEstimate, InstrumentalValueEstimate, AcquisitionCostEstimate, RiskAssessment, AttentionBudget, FocusState, FocusCheckpoint, SwitchEvent, ResumeValidation, ObservationPlan, SensingAuthorization, SearchStrategy, QuestionDecomposition, StoppingDecision, ObservationOutcomeEvaluation, AttentionCalibrationRecord, HumanOverride, AttentionPolicyProposal and AttentionCycleClosure.

Each artifact includes stable identity, schema version, source lineage, task/goal revision, time validity, model/policy version, uncertainty semantics, access labels, status and audit reference.

## 8. Interface contracts

- **AL-570:** receives executive goals, budgets, interruptions and task-control state; returns attention priorities, focus state and unresolved obligations. AL-573 cannot override executive authority.
- **AL-571:** publishes focus and target envelopes into the unified workspace; consumes shared context and preserves functional-domain ownership.
- **AL-572:** submits active-observation requests; receives source-grounded observations, quality, uncertainty and world-state revisions.
- **AL-568:** requests evidence retrieval with claim obligations and source requirements; retrieval relevance is not assumed to be evidential support.
- **AL-569:** supplies prioritized questions and evidence obligations for reasoning; attention priority does not strengthen a hypothesis.
- **AL-565/564:** coordinates experiment and causal inquiry targets; attention selection is not experiment authorization or causal certification.
- **AL-567:** retrieves memory and submits candidate episodes through canonical owner governance; no direct memory mutation.

## 9. Acceptance criteria

An implementation must demonstrate traceable candidate enumeration; decomposed priority inputs; gap detection; correctly scoped EIG/value estimates; correlated-source handling; hard safety/privacy constraints; bounded resource allocation; focus checkpoints and resumption; active-observation plans with independent authorization; strategy selection; stopping with residual uncertainty; outcome-based calibration; human overrides; and auditable handoffs.

## 10. Implementation boundary

L1 documentary specification only. No executable attention scheduler, EIG engine, active sensing controller, curiosity model, task-switch runtime, SQL migration, benchmark or runtime test is claimed. All 120 validation scenarios remain NOT_STARTED. No GitHub Actions workflow is added.
