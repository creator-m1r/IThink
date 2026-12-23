# AL-AR04-426 — Intent Recognition, Goal Understanding & Communicative Intelligence

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-425 · **Research dossier:** 125 · **Validation plan:** EXP-339 (84 authored scenarios)  
**Maturity:** L1 specification only. No production intent recognizer, goal-inference runtime, dialogue policy engine or empirical validation is asserted.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-426 specifies how IThink moves from understanding what a communicative artifact means to forming a disciplined, evidence-bearing interpretation of what a participant is trying to accomplish through it.

The central problem is not simply classifying an utterance as a question or command. The same surface form can perform different communicative functions, and the same practical goal can be expressed through many different forms. The system must therefore represent the literal semantic content, communicative function, candidate intention, goal, constraints and expected interaction as separate but connected objects.

## 2. Architectural ownership and non-duplication

- **AL-425:** lexical, compositional, pragmatic and discourse interpretation; provides source-aligned dialogue acts and semantic content.
- **AL-426:** communicative-intent hypotheses, explicit and implicit goals, goal hierarchy, stakeholder roles, clarification, dialogue commitments and goal-contract handoff.
- **AL-415:** logical, causal and counterfactual reasoning.
- **AL-416:** plan construction, feasibility and CAN/MAY/SHOULD checks; receives goal contracts from AL-426.
- **AL-417:** observation/action supervision and evidence of progress or outcome.
- **AL-418:** episodic memory and temporal world model.
- **AL-419:** working memory and attention allocation.
- **AL-420:** cognitive orchestration.
- **AL-421:** metacognitive quality assessment and confidence analysis.
- **AL-423:** world-model entities, relations, events and states.
- **AL-424:** concept formation and abstraction.
- **AL-413:** durable knowledge, preference and policy governance.
- **AL-386:** operational risk and authority boundaries.

AL-426 does not plan or execute actions. It interprets goals and prepares a typed goal contract. AL-416 decides how to plan and separately checks capability, authorization and justification. AL-417 monitors observed progress. A goal hypothesis is not permission, and a request is not proof that an action is safe or authorized.

## 3. Operational definition of intent understanding

An intent interpretation is adequate only when it can:
1. identify what was literally communicated and cite the source;
2. identify candidate communicative functions and preserve multifunctionality;
3. distinguish explicitly stated goals from inferred goals;
4. represent desired outcome, current-state gap, actors, constraints and success criteria;
5. maintain materially different candidate intentions and evidence for/against them;
6. identify what information is missing and whether it changes the next decision;
7. ask a minimal, discriminating clarification question where necessary;
8. abstain when evidence is insufficient or consequences make guessing unacceptable;
9. distinguish a request for information, a proposal, a request for action and authorization;
10. hand off a versioned goal contract without silently filling unknown parameters;
11. revise interpretation after corrections while preserving earlier hypotheses and reasons;
12. explain the selected interpretation and the alternatives that remain.

Fluent response, plausible narrative, repeated behavior or module consensus alone cannot establish that the user's intention has been correctly understood.

## 4. Four layers that must not be collapsed

### 4.1 Semantic content
What the utterance literally expresses, supplied by AL-425: propositions, entities, events, relations, operators, quotation and source attribution.

### 4.2 Communicative function
What communicative act the participant performs: asking, informing, requesting, suggesting, warning, correcting, refusing, agreeing, promising, inviting, offering, instructing, acknowledging or managing the dialogue.

### 4.3 Candidate intention
What information-state change, response or practical effect the participant may be seeking. This layer is inferred and must carry evidence, uncertainty and alternative readings.

### 4.4 Goal
A desired state or outcome, potentially decomposed into objectives and subgoals, with actors, constraints, success criteria and temporal scope.

A question may be rhetorical, a request may be indirect, an imperative may be an example, and a statement may function as a warning or correction. Form alone is not enough to determine communicative function or practical goal.

## 5. Goal representation

A goal record may contain:
- goal identity and version;
- participant who expressed it and actor expected to pursue it;
- beneficiary and decision owner, if known;
- source utterances and AL-425 semantic records;
- explicit/inferred status and evidence spans;
- desired state and current state, each with provenance;
- difference/gap and unknown state variables;
- parent goal, subgoals, prerequisites, means-end links and alternatives;
- hard constraints, soft preferences and negotiable parameters;
- success conditions, measures, baselines and acceptance tests;
- deadline, temporal validity and resource bounds;
- dependencies, conflicts and stakeholder impact;
- candidate communicative functions and intention hypotheses;
- confidence vector, counterevidence and unresolved questions;
- capability requirements and risk flags;
- revision history, correction source and governance state.

A goal is not required to be fully measurable at the moment it is expressed. The system must preserve qualitative outcomes and identify what would be needed to make them testable.

## 6. Explicit goals, implicit goals and hypotheses

An explicit goal is directly stated or entailed by the user's clearly expressed task request under the selected interpretation. An implicit goal is a candidate inferred from context, prior dialogue, domain conventions or observed activity.

Implicit goals must never be written into the record as if the user said them. Each hypothesis stores:
- inference rule or evidence path;
- source dialogue turns and context snapshot;
- supporting evidence and counterevidence;
- alternative hypotheses;
- assumptions and their scope;
- confidence by dimension;
- consequence if the hypothesis is wrong;
- conditions that would confirm, reject or refine it.

Repeated behavior can support a hypothesis, but it does not prove a stable preference, consent or current intention. Historical preferences do not override a current explicit instruction.

## 7. Goal graph and problem gap

Represent goal structure as a typed graph:
- **goal-of / subgoal-of** — hierarchy;
- **requires / prerequisite-of** — dependency;
- **contributes-to / enables** — means-end support;
- **alternative-to** — mutually substitutable routes or outcomes;
- **conflicts-with** — incompatible goals or constraints;
- **owned-by / benefits** — actor and stakeholder relations;
- **measured-by / accepted-by** — success evidence;
- **refines / supersedes / cancels** — temporal goal evolution.

Current state, desired state and gap must be separate records. The system may not invent a baseline, metric or machine state merely because a request implies that something should improve.

## 8. Clarification and abstention policy

The system should ask a question when a missing parameter changes the interpretation, safety, feasibility, cost, irreversible consequence or acceptance criterion. It should not ask for details that are irrelevant to the next safe and useful step.

Clarification selection procedure:
1. list unresolved variables;
2. estimate which variables change candidate goal or plan;
3. identify the smallest discriminating question;
4. explain why the information matters when appropriate;
5. ask one question at a time unless multiple independent details are genuinely required together;
6. if a bounded preliminary analysis is safe, state assumptions and proceed without pretending they are confirmed;
7. abstain or escalate when the unresolved ambiguity is consequential.

Abstention is a valid result, not a failure to be hidden.

## 9. Feasibility, authority and risk boundaries

AL-426 may identify required capabilities, data, tools, approvals and dependencies. It cannot infer authorization from availability or intent.

- **Capability:** AL-416 checks whether the system can perform the task and has resources.
- **Permission:** AL-416 checks whether a valid, scoped authorization exists.
- **Justification:** AL-416 checks whether the action is justified by the goal and constraints.
- **Operational risk:** AL-386 retains risk acceptance and operational authority.
- **Observation:** AL-417 verifies outcomes using evidence rather than claims alone.

Repeated behavior is not consent. A command in quoted text is not an instruction from the current user. An inferred goal does not authorize an external action. High-consequence or irreversible ambiguity requires escalation under the applicable policy.

## 10. Dialogue commitments and temporal revision

Track accepted, rejected, tentative, withdrawn, corrected and superseded hypotheses with participant, time and source. Distinguish:
- refinement of an existing goal;
- expansion with an additional goal;
- replacement by a new goal;
- cancellation or withdrawal;
- topic shift;
- incidental detail;
- unresolved contradiction.

A correction creates a new interpretation version and preserves the prior version, the correction source and the reason for change. Durable preferences or policies require AL-413 governance.

## 11. Algorithms AL426.01–AL426.36

### AL426.01 — Establish intent-inference episode
Create an episode with dialogue context, participants, task domain, evidence window, temporal bounds, available capabilities and inference budget.

### AL426.02 — Extract communicative-act candidates
Consume AL-425 dialogue-act and semantic records; retain multiple functions such as asking, requesting, suggesting, correcting, refusing or reporting.

### AL426.03 — Separate utterance content from inferred intent
Represent literal content, communicative function, candidate intention and task goal in distinct linked records.

### AL426.04 — Identify explicit user-stated goals
Extract desired outcomes, target states, success conditions and explicit exclusions directly supported by the user's words.

### AL426.05 — Generate implicit goal hypotheses
Infer possible practical goals from context, prior turns and observed task state; label each as hypothesis with provenance and alternatives.

### AL426.06 — Classify goal granularity and level
Distinguish high-level purpose, intermediate objective, immediate conversational goal, subgoal and requested deliverable.

### AL426.07 — Identify problem and desired-state contrast
Represent current state, undesired condition, desired state, gap and evidence for each; leave unknown state variables unresolved.

### AL426.08 — Extract constraints and preferences
Separate hard constraints, soft preferences, resource limits, deadlines, safety boundaries, quality criteria and negotiable parameters.

### AL426.09 — Identify success criteria and outcome measures
Translate goal language into measurable or observable acceptance conditions; mark qualitative criteria and missing measurement methods.

### AL426.10 — Resolve actor, beneficiary and responsibility
Identify who wants the outcome, who benefits, who is expected to act, who owns decisions and whose interests may differ.

### AL426.11 — Infer domain and task frame
Select candidate domain schemas and task frames from vocabulary, context and world model without locking to one domain prematurely.

### AL426.12 — Recognize plan and activity evidence
Use observed actions and dialogue history as evidence about possible goals while separating activity recognition from goal certainty.

### AL426.13 — Construct candidate goal graph
Represent goal, subgoal, prerequisite, dependency, conflict, alternative and means-end relations with explicit provenance.

### AL426.14 — Assess goal hypothesis evidence
Evaluate direct statements, contextual cues, repeated behavior, task constraints, domain knowledge and counterevidence separately.

### AL426.15 — Maintain competing intent hypotheses
Preserve materially different interpretations and distinguish uncertainty about goal identity from uncertainty about goal parameters.

### AL426.16 — Calibrate intent confidence by dimension
Maintain separate confidence for communicative function, goal identity, constraints, success criteria, actor and temporal relevance.

### AL426.17 — Detect ambiguity and under-specification
Identify missing object, metric, scope, actor, time, baseline, constraints or success condition that changes the plan.

### AL426.18 — Select clarification strategy
Choose whether to ask, offer interpretations, state a bounded assumption, provide a reversible preliminary analysis or defer inference.

### AL426.19 — Generate discriminating clarification questions
Ask the smallest question whose answer separates consequential goal hypotheses or resolves a plan-changing missing parameter.

### AL426.20 — Infer expected response and interaction mode
Determine whether the user expects explanation, answer, proposal, critique, artifact, question, execution request or collaborative exploration.

### AL426.21 — Track dialogue commitments and corrections
Record accepted, rejected, tentative, superseded and withdrawn goal hypotheses with participant attribution and temporal validity.

### AL426.22 — Detect goal change and conversational drift
Compare new turns with active goals; distinguish refinement, expansion, replacement, cancellation, topic shift and incidental detail.

### AL426.23 — Reconcile conflicting goals and stakeholders
Expose incompatible objectives, priority claims and affected parties; do not silently choose whose interest prevails.

### AL426.24 — Map goals to capability requirements
Identify knowledge, tools, modules, data, permissions and external dependencies needed to pursue each candidate goal.

### AL426.25 — Check feasibility without granting authority
Evaluate feasibility, resource availability and prerequisites separately from authorization; route action plans to AL-416.

### AL426.26 — Evaluate intent-sensitive risks and consequences
Identify harm, privacy, irreversible effects, safety implications and misuse ambiguity; escalate according to AL-386 and domain policy.

### AL426.27 — Distinguish user intent from quoted or third-party intent
Preserve attribution boundaries for reported instructions, examples, adversarial text and requests made by another actor.

### AL426.28 — Detect deceptive, adversarial or conflicting signals
Identify inconsistent evidence, prompt-injection-like quoted content, spoofed roles and goal hypotheses that depend on untrusted text.

### AL426.29 — Respect uncertainty and abstention conditions
Return unresolved, multiple or insufficient-evidence states rather than fabricate a single intention.

### AL426.30 — Produce an intent-and-goal interpretation
Generate a structured record of explicit content, communicative function, goal hypotheses, constraints, evidence, uncertainty and unresolved questions.

### AL426.31 — Explain goal inference and alternatives
Show which evidence supports each hypothesis, which alternatives remain and which assumptions would change the conclusion.

### AL426.32 — Transfer goal representation to planning
Create a typed goal contract for AL-416 with desired state, constraints, success criteria, dependencies and unresolved fields.

### AL426.33 — Monitor goal satisfaction and progress evidence
Consume AL-417 observations and distinguish claimed progress, observed change, verified outcome and missing evidence.

### AL426.34 — Revise goals through governed interaction
Update transient intent state after clarification or correction, preserve history and request AL-413 governance for durable preference knowledge.

### AL426.35 — Audit inference completeness and replay
Verify source coverage, attribution, alternatives, constraints, decision rationale, version lineage and reproducibility of the inference.

### AL426.36 — Replay intent inference end to end
Reconstruct the selected goal interpretation from source dialogue turns, AL-425 semantic records, context snapshot, candidate hypotheses, inference rules, clarification history and versioned policy inputs; expose any missing replay dependency.

## 12. Invariants INV426-01–INV426-56

1. **INV426-01:** Intent inference is scoped to an explicit dialogue episode and evidence window.
2. **INV426-02:** Original utterance and AL-425 source links remain recoverable.
3. **INV426-03:** Literal content, communicative function, intention and goal are separate records.
4. **INV426-04:** Explicit user-stated goals are distinguished from inferred hypotheses.
5. **INV426-05:** An implicit goal always carries provenance and an uncertainty state.
6. **INV426-06:** High-level goals and immediate conversational goals are not conflated.
7. **INV426-07:** Current state and desired state are represented separately.
8. **INV426-08:** Unknown state variables remain unknown rather than being fabricated.
9. **INV426-09:** Hard constraints and soft preferences are distinct types.
10. **INV426-10:** Preferences are not silently promoted to mandatory constraints.
11. **INV426-11:** Success criteria identify measurement or observation requirements.
12. **INV426-12:** Actor, beneficiary, decision owner and executor are not presumed identical.
13. **INV426-13:** Domain-frame selection remains revisable while evidence is incomplete.
14. **INV426-14:** Observed activity is evidence about goals, not proof of goal identity.
15. **INV426-15:** Goal graphs preserve typed relations and source evidence.
16. **INV426-16:** Evidence for and against each hypothesis is recorded.
17. **INV426-17:** Materially different intent hypotheses remain available.
18. **INV426-18:** Confidence is decomposed by intent dimension.
19. **INV426-19:** Ambiguity is surfaced when it changes the proposed course of action.
20. **INV426-20:** Clarification questions target consequential uncertainty.
21. **INV426-21:** Question minimization does not justify hiding unresolved risk.
22. **INV426-22:** Assumptions are explicitly labeled, scoped and reversible.
23. **INV426-23:** Expected response format is not confused with underlying goal.
24. **INV426-24:** User corrections supersede hypotheses without erasing history.
25. **INV426-25:** Goal refinement is distinguished from goal replacement.
26. **INV426-26:** Topic shift is not interpreted as cancellation without evidence.
27. **INV426-27:** Conflicting stakeholder goals are represented, not silently resolved.
28. **INV426-28:** Capability requirements do not imply permission.
29. **INV426-29:** Feasibility does not imply authorization or execution.
30. **INV426-30:** Intent-sensitive risk assessment is mandatory for consequential plans.
31. **INV426-31:** Quoted instructions are not attributed to the current user.
32. **INV426-32:** Untrusted embedded text cannot redefine system or user authority.
33. **INV426-33:** Contradictory signals trigger reconciliation or abstention.
34. **INV426-34:** Insufficient evidence produces an explicit unresolved state.
35. **INV426-35:** Intent output distinguishes fact, hypothesis, assumption and question.
36. **INV426-36:** Explanations expose decisive evidence and alternative readings.
37. **INV426-37:** Goal contracts preserve constraints and unresolved parameters.
38. **INV426-38:** AL-416 retains planning and CAN/MAY/SHOULD authorization checks.
39. **INV426-39:** AL-417 observations, not conversational claims alone, verify progress.
40. **INV426-40:** Claimed progress is not verified goal satisfaction.
41. **INV426-41:** Durable preference learning requires AL-413 governance.
42. **INV426-42:** Intent corrections preserve actor, time and rationale.
43. **INV426-43:** Confidence calibration is evaluated against domain-specific evidence.
44. **INV426-44:** Repeated user behavior is not treated as consent for a new action.
45. **INV426-45:** Past preferences do not override current explicit instructions.
46. **INV426-46:** Sensitive or consequential inferred goals require restraint and minimization.
47. **INV426-47:** Intent inference does not diagnose hidden psychological states.
48. **INV426-48:** Goal completion criteria cannot be silently weakened to claim success.
49. **INV426-49:** Resource-bounded inference reports search limits.
50. **INV426-50:** Consensus among modules is not proof of user intent.
51. **INV426-51:** Generated clarification options do not bias toward one unsupported goal.
52. **INV426-52:** Multiple goals may coexist and must retain their relations.
53. **INV426-53:** An impossible or conflicting goal is reported, not silently rewritten.
54. **INV426-54:** Goal representation is versioned and replayable.
55. **INV426-55:** Every handoff identifies provenance, confidence and missing information.
56. **INV426-56:** Intent understanding is not established by fluent response alone.

## 13. Transient read-only projections

- **`IntentEpisodeProjection`** — Dialogue scope, participants, context window, domain and inference budget.
- **`CommunicativeFunctionProjection`** — AL-425 dialogue acts, dimensions, functions and attribution.
- **`ExplicitGoalProjection`** — Directly stated outcomes, target states, exclusions and acceptance conditions.
- **`GoalHypothesisProjection`** — Competing inferred intentions, supporting/counter evidence and confidence vector.
- **`GoalGraphProjection`** — Goal hierarchy, means-end links, prerequisites, conflicts and alternatives.
- **`ConstraintAndSuccessProjection`** — Hard constraints, soft preferences, resource bounds, deadlines and success measures.
- **`ClarificationDecisionProjection`** — Missing parameters, consequence analysis, question candidates and abstention rationale.
- **`StakeholderAndCommitmentProjection`** — Actors, beneficiaries, owners, dialogue commitments, corrections and temporal validity.
- **`RiskAndAuthorityProjection`** — Feasibility, capabilities, permissions, risk, escalation and execution boundary.
- **`GoalContractLineageProjection`** — AL-416 handoff, AL-417 progress evidence, revisions, source links and governance history.

## 14. Verdict vocabulary

- `PASS`
- `EPISODE_SCOPE_MISSING`
- `SOURCE_LINK_LOST`
- `CONTENT_INTENT_COLLAPSED`
- `EXPLICIT_GOAL_MISCAST`
- `IMPLICIT_GOAL_UNGROUNDED`
- `GOAL_LEVEL_COLLAPSED`
- `STATE_GAP_UNSUPPORTED`
- `CONSTRAINT_TYPE_COLLAPSED`
- `PREFERENCE_AS_HARD_CONSTRAINT`
- `SUCCESS_METRIC_MISSING`
- `ACTOR_ROLE_ASSUMED`
- `DOMAIN_FRAME_LOCKED`
- `ACTIVITY_AS_GOAL_PROOF`
- `GOAL_RELATION_UNTYPED`
- `COUNTEREVIDENCE_OMITTED`
- `ALTERNATIVE_HYPOTHESIS_DROPPED`
- `CONFIDENCE_UNCALIBRATED`
- `CONSEQUENTIAL_AMBIGUITY_HIDDEN`
- `CLARIFICATION_NOT_TARGETED`
- `QUESTION_OVERLOAD`
- `ASSUMPTION_UNMARKED`
- `RESPONSE_MODE_MISREAD`
- `CORRECTION_HISTORY_LOST`
- `GOAL_CHANGE_MISCLASSIFIED`
- `TOPIC_SHIFT_AS_CANCELLATION`
- `STAKEHOLDER_CONFLICT_HIDDEN`
- `CAPABILITY_AS_PERMISSION`
- `FEASIBILITY_AS_AUTHORIZATION`
- `RISK_REVIEW_MISSING`
- `QUOTED_INTENT_MISATTRIBUTED`
- `UNTRUSTED_TEXT_AUTHORITY`
- `CONFLICTING_SIGNAL_IGNORED`
- `ABSTENTION_FAILURE`
- `EPISTEMIC_LAYER_COLLAPSED`
- `EXPLANATION_INCOMPLETE`
- `GOAL_CONTRACT_INCOMPLETE`
- `AL416_BOUNDARY_VIOLATION`
- `PROGRESS_UNVERIFIED`
- `CLAIM_AS_VERIFICATION`
- `GOVERNANCE_REQUIRED`
- `CORRECTION_PROVENANCE_MISSING`
- `CALIBRATION_MISSING`
- `REPEATED_BEHAVIOR_AS_CONSENT`
- `PAST_PREFERENCE_OVERRIDES_CURRENT`
- `SENSITIVE_INFERENCE_OVERREACH`
- `PSYCHOLOGICAL_DIAGNOSIS_INFERRED`
- `SUCCESS_CRITERION_WEAKENED`
- `SEARCH_BUDGET_HIDDEN`
- `CONSENSUS_AS_PROOF`
- `CLARIFICATION_BIAS`
- `MULTIPLE_GOALS_COLLAPSED`
- `GOAL_SILENTLY_REWRITTEN`
- `VERSION_LINEAGE_MISSING`
- `HANDOFF_PROVENANCE_MISSING`
- `FLUENCY_AS_UNDERSTANDING`
- `NOT_ASSESSABLE`
- `UNKNOWN`

## 15. Research dossier 125

See `docs/sources/125_INTENT_RECOGNITION_GOAL_UNDERSTANDING_AND_COMMUNICATIVE_INTELLIGENCE.md`.

## 16. Acceptance criteria

1. Semantic content, communicative function, intention and goal remain separate.
2. Explicit goals and inferred goal hypotheses are distinguishable and traceable.
3. Goal hierarchy, current/desired states, constraints and success criteria are represented.
4. Stakeholders and decision roles are not assumed.
5. Multiple hypotheses, counterevidence and uncertainty are preserved.
6. Clarification is minimal, discriminating and consequence-aware.
7. Abstention is supported when evidence is insufficient.
8. Quoted and untrusted instructions cannot redefine authority.
9. Feasibility, authorization and risk remain separate.
10. Goal contracts are complete, versioned and traceable when handed to AL-416.
11. Progress is verified through AL-417 observations.
12. Revisions preserve history and durable preference learning remains governed.

## 17. Status

Owner review NOT_STARTED. Production intent recognizer NOT_IMPLEMENTED. Goal-inference runtime NOT_IMPLEMENTED. Dialogue policy engine NOT_IMPLEMENTED. Goal graph SQL schema NOT_IMPLEMENTED. Evaluation corpus NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
