# AL-AR04-585 — Unified Cognitive Decision Engine, Goal Evaluation, Value-Based Choice, Risk Analysis and Governed Action Planning

**Status:** L1 documentary specification. **Dependency:** AL-584 → AL-583 → AL-582; evidence/world grounding AL-581/580; temporal continuity AL-579; authorization boundary AL-575. **Purpose:** specify how a unified cognitive system structures goals, compares feasible alternatives under uncertainty, selects or abstains, and prepares governed plans without treating choice as permission.

## 1. Purpose and non-goals

The decision engine converts a question and an authorized goal set into a documented decision record. It discovers and decomposes goals, identifies conflicts, constructs alternatives, models consequences, evaluates criteria, analyzes risk and uncertainty, compares options, chooses or abstains, and creates a proposed plan with contingencies.

It is not a general command executor. It does not infer owner preferences from repetition, context or model convenience. It does not silently remove objectives to simplify scoring. It does not claim optimality when search is bounded. It does not authorize external actions. AL-575 remains the mandatory and independent authorization authority.

Four operations are strictly distinct:
1. **Evaluation:** estimate how alternatives relate to goals, constraints, evidence and consequences.
2. **Selection:** choose or recommend an alternative under declared preferences and method.
3. **Planning:** specify a possible sequence of steps, preconditions, resources and contingencies.
4. **Authorization/execution:** separately governed by permissions, policies, approvals and AL-575.

## 2. Research basis and design implications

Value-focused decision analysis begins by clarifying objectives rather than prematurely choosing among available alternatives [1]. Decision analysis combines structured models, uncertainty, sensitivity analysis and value of information [4, 5, 18]. Multi-criteria decision analysis preserves criterion-level trade-offs; Pareto-efficient options need not yield one uniquely preferred solution [7–9]. Recent empirical work reports that large sets of conflicting objectives can increase cognitive burden and reduce decision consistency, while omission of objectives can distort alternative selection [17, 18, 19]. The architecture therefore uses explicit objective registers, coverage audits and staged analysis rather than silently compressing criteria [17, 18].

Bounded rationality means decisions are made under finite information and computational resources; a bounded search must disclose its limits rather than claim global optimality [11, 12, 28]. Risk-sensitive decision processes may use criteria such as conditional value-at-risk, but the measure and assumptions must be explicit [14, 15]. Robust decision-making under deep uncertainty can involve iterative exploration of scenarios and trade-offs rather than relying on a single fragile probability vector [16]. Risk governance and AI management standards provide additional guidance for documenting impact, controls and review [21–27].

## 3. Core decision objects

- **DecisionTask:** stable ID, owner, question, scope, horizon, stakes, affected parties, reversibility, deadline and review tier.
- **Goal:** versioned desired state, source, owner, validity, scope, metric and parent/child relations.
- **Preference:** priority, veto, aspiration, indifference, trade-off or threshold with elicitation provenance and uncertainty.
- **Constraint:** hard admissibility condition or soft criterion with authority, source and validity.
- **Alternative:** versioned option, lineage, preconditions, expected consequences and admissibility.
- **Scenario:** possible state/context with explicit scope, assumptions and probability status.
- **ConsequenceModel:** causal and temporal structure linking alternatives, scenarios, entities, impacts and horizons.
- **CriterionValue:** measured or estimated outcome with units, direction, scale, missingness and evidence.
- **RiskRecord:** hazard, exposure, vulnerability, likelihood/consequence basis, uncertainty, controls and residual risk.
- **PreferenceModel:** explicit value, outranking or lexicographic semantics, including elicitation and sensitivity.
- **DecisionRecord:** immutable/versioned snapshot of goals, alternatives, models, evidence, method, result, objections and review.
- **PlanProposal:** steps, dependencies, preconditions, resources, monitoring, fallback and abort conditions; never an authorization token.

## 4. Goal and preference semantics

Goals are not interchangeable with metrics, tasks, constraints or means. A goal can be qualitative, partially measurable or contested. A hierarchy may contain parent goals and subordinate objectives, but decomposition must preserve the parent and cannot silently redefine it. A means-end relation describes how an action may support a goal; it does not make the means intrinsically valuable.

Sources and authority are typed: owner-declared, policy-derived, stakeholder-stated, context-inferred, system-suggested or externally supplied. Context-inferred and externally supplied goals are candidates, not binding preferences. If missing preferences materially change the outcome, the system asks for clarification or returns an undecided/conditional recommendation.

Conflicts are represented, not erased. A hard veto is not an ordinary weighted criterion. Stakeholder disagreement, distributional effects and unrepresented interests remain visible. Preferences may be incomplete, uncertain, time-bound or mutually inconsistent.

## 5. Alternative construction and admissibility

The option set should include, where relevant, status quo, no action, defer, acquire information, run a reversible pilot, stage commitment, partially satisfy goals, and escalation to a human decision owner. Alternative generation records its method and search boundary. Alternatives are filtered against hard constraints before preference ranking. Infeasible options remain in the audit record with rejection reasons.

Pareto dominance is only defined over comparable criterion vectors. Nondominated alternatives may remain incomparable. A Pareto frontier does not determine the owner's preferred point. Weighted aggregation, lexicographic ordering, outranking, minimax, minimax regret and satisficing are different methods with different assumptions; the selected method and rationale must be explicit.

## 6. Consequences, scenarios and uncertainty

Consequence models include direct, indirect, delayed, cumulative and distributional effects. They distinguish event time, valid time, record time and forecast origin/horizon under AL-579. Scenario sets may be incomplete and need not have defensible probabilities. Uncertainty is typed as aleatoric, epistemic, parameter, model or deep uncertainty. Unknown probabilities remain unknown; they are not replaced with arbitrary confidence scores.

Simulation helps explore conditional outcomes but is not observation or guarantee. Prediction is not outcome. A scenario probability is not a fact about the world. Model and parameter changes trigger re-evaluation of dependent criterion values, risk estimates and rankings.

## 7. Risk, robustness and sensitivity

Risk analysis records hazards, exposure, vulnerability, likelihood and consequence bases, dependencies, common-cause failures, controls and residual risk. Expected value alone may hide tail events; risk-sensitive measures such as CVaR or worst-case bounds may be appropriate when declared and justified [14, 15]. No single measure is universally correct.

Sensitivity analysis perturbs assumptions, weights, model parameters and scenario sets. It reports rank reversals, fragile choices, feasibility changes and thresholds at which a decision changes. Robustness is not certainty. Risk acceptance thresholds require an authorized owner or policy source; the decision engine cannot invent authority.

## 8. Information value, timing and reversibility

The value of information is task-specific: additional evidence is useful only insofar as it can improve the decision enough to justify acquisition, delay, privacy and operational costs [4, 5]. Perfect and sample information are distinct. Evidence arriving after a deadline may have little or no decision value. Waiting, staged commitment and reversible experiments can preserve option value. Irreversible actions require stronger evidence, stricter review and explicit recovery analysis.

## 9. Decision status vocabulary

- **SELECTED:** chosen under a declared method, goal set and constraints; not authorized.
- **RECOMMENDED:** defensible option presented to an owner; not owner approval.
- **CONDITIONAL:** choice depends on named assumptions, thresholds or future evidence.
- **PARETO_SET:** multiple nondominated options remain; no unique preference supplied.
- **ABSTAINED:** insufficient basis or unresolved conflict prevents selection.
- **INFEASIBLE:** no candidate satisfies hard constraints within the searched option set.
- **DEFERRED:** decision intentionally postponed pending time or information.
- **ESCALATED:** human/authorized review required.
- **SUPERSEDED / EXPIRED:** prior decision no longer current.
- **PLAN_PROPOSED:** a sequence is prepared but not executed or authorized.

These statuses are not execution states and never grant tool, account, financial or physical permissions.

## 10. Forty procedures AL585.01–AL585.40

### AL585.01 — Decision contract and scope

Create a versioned decision task with decision owner, question, decision boundary, time horizon, affected parties, context, stakes, reversibility, constraints and required review level.

### AL585.02 — Goal discovery and elicitation

Extract candidate goals from approved user intent, task context, policies and stakeholder statements; retain exact source, owner, scope and elicitation uncertainty.

### AL585.03 — Goal ontology and decomposition

Represent goals, subgoals, desired states, measurable indicators, constraints and means-end dependencies without confusing an instrument with an intrinsic objective.

### AL585.04 — Goal provenance and authority

Track who supplied, owns, approved or merely suggested each goal; prevent inferred preferences or external content from silently becoming binding objectives.

### AL585.05 — Goal conflict and compatibility analysis

Detect mutually incompatible, competing, dependent, redundant and conditionally compatible goals; preserve unresolved conflict rather than silently deleting objectives.

### AL585.06 — Goal priority and preference elicitation

Represent explicit priority, veto, aspiration, indifference and trade-off preferences with provenance, validity period and uncertainty; ask the owner when material preferences are missing.

### AL585.07 — Hard constraints and admissibility

Separate non-negotiable constraints, legal/policy restrictions, safety limits, resource bounds and soft preferences; reject infeasible alternatives before preference ranking.

### AL585.08 — Alternative generation and completeness

Generate diverse candidate options, including maintain status quo, defer, gather information, partial action, reversible pilot and no-action alternatives.

### AL585.09 — Alternative identity and lineage

Assign stable identifiers to alternatives and preserve transformations, parent options, assumptions, generated-by method and elimination rationale.

### AL585.10 — Consequence model construction

Model direct, indirect, delayed, cumulative, distributional and external consequences over declared horizons, with causal dependencies and affected entities.

### AL585.11 — Scenario and uncertainty construction

Represent mutually exclusive and non-exhaustive scenarios without forced probabilities; distinguish aleatoric, epistemic, model, parameter and deep uncertainty.

### AL585.12 — Multi-criteria evaluation

Evaluate alternatives against each relevant objective and criterion separately, preserving units, direction, scales, thresholds, missingness and evidence provenance.

### AL585.13 — Preference and value model

Use an explicit value/preference model only when its assumptions are justified; record normalization, weights, interaction terms, elicitation method and scope.

### AL585.14 — Pareto dominance and trade-off analysis

Identify dominated, nondominated and incomparable options; preserve Pareto trade-offs and avoid manufacturing a unique winner where preferences do not determine one.

### AL585.15 — Risk identification and taxonomy

Identify hazards, threats, failure modes, exposure, vulnerability, uncertainty sources and affected parties; distinguish risk from uncertainty and ambiguity.

### AL585.16 — Risk estimation and evidence quality

Estimate likelihood and consequence only where defensible; record ranges, confidence, evidence quality, dependency, calibration domain and unknowns.

### AL585.17 — Tail risk and risk-sensitive evaluation

Evaluate catastrophic, low-probability, high-impact and tail outcomes using declared measures such as CVaR, worst-case bounds or robust criteria where appropriate.

### AL585.18 — Robustness and sensitivity analysis

Test how rankings and feasibility change under plausible parameter, weight, model, scenario and assumption variations; expose rank reversals and fragile choices.

### AL585.19 — Value of information and inquiry choice

Estimate whether additional evidence could change the decision and whether its expected value exceeds acquisition cost, delay, privacy and operational risk.

### AL585.20 — Decision timing and option value

Compare immediate action, staged commitment, waiting, reversible experimentation and preserving future options under deadlines and changing information.

### AL585.21 — Reversibility and commitment analysis

Classify actions by reversibility, recovery cost, lock-in, hysteresis, irreversibility and consequences of partial completion; scale review to commitment.

### AL585.22 — Distributional and stakeholder impact

Represent who benefits, who bears cost, who is exposed, whose preferences are known and whose interests are unrepresented; do not hide distribution behind aggregate utility.

### AL585.23 — Ethical, legal and policy constraints

Check applicable law, rights, privacy, safety, organizational policy and declared ethical constraints; report unresolved applicability instead of inventing legal certainty.

### AL585.24 — Decision strategy selection

Select a justified method—lexicographic, satisficing, outranking, weighted value, robust, minimax, minimax regret or other declared method—based on task structure.

### AL585.25 — Bounded rationality and resource budgets

Allocate time, compute, evidence requests and human review; report search bounds and satisficing thresholds without claiming global optimality.

### AL585.26 — Decision selection and rationale

Select an option only when admissibility, goals, evidence, uncertainty, preferences and review requirements support a defensible choice; allow abstention and escalation.

### AL585.27 — Plan synthesis and dependency graph

Convert a selected option into a typed plan with preconditions, steps, dependencies, resources, expected observations, completion criteria and rollback paths.

### AL585.28 — Plan verification and simulation

Check plan consistency, resource feasibility, temporal constraints, hazards, preconditions and simulated outcomes; simulation is not proof of real-world success.

### AL585.29 — Contingency and fallback planning

Define triggers, monitoring signals, safe fallback, abort conditions, recovery steps and escalation routes for foreseeable deviations.

### AL585.30 — Decision monitoring and trigger evaluation

Monitor assumptions, context changes, goal validity, risk indicators, outcome evidence and decision expiry; distinguish trigger detection from permission to act.

### AL585.31 — Outcome evaluation and accountability

Compare observed outcomes with predicted consequences and intended goals; attribute deviations cautiously and preserve decision provenance and accountability.

### AL585.32 — Decision revision and supersession

Reopen, revise, suspend or supersede decisions when goals, evidence, constraints, scenarios or authority change; retain prior versions and reasons.

### AL585.33 — Communication and explanation

Explain chosen and rejected alternatives, goal trade-offs, uncertainty, assumptions, evidence gaps, risk, reversibility and review conditions in audience-appropriate form.

### AL585.34 — Human review and contestability

Provide review, correction, appeal, override and dissent mechanisms proportionate to impact; preserve the distinction between recommendation and owner decision.

### AL585.35 — Decision record and auditability

Store immutable decision snapshots linking goals, preferences, alternatives, evaluation models, evidence, scenario set, selection and approvals.

### AL585.36 — Adversarial and manipulation resistance

Detect goal injection, preference laundering, urgency spoofing, option framing, omitted alternatives, metric gaming, risk concealment and fabricated consensus.

### AL585.37 — Cross-domain and multi-scale decision composition

Compose decisions across subsystems with explicit authority, units, objectives, dependencies, time horizons and conflict-resolution contracts.

### AL585.38 — Execution handoff and authorization boundary

Emit a proposed action plan with required permissions and preconditions; never execute or infer authorization from a recommendation, score, proof or plan.

### AL585.39 — Governance, learning and policy revision

Learn from reviewed decision outcomes by proposing model or policy changes; preserve historical versions and require authorized approval before canonical change.

### AL585.40 — Lifecycle and decision-quality certification

Certify only declared domains, stakes, preference models, evidence classes, methods, resource envelopes and review controls; expire certification after material change.

## 11. Integration contracts

- AL-584 supplies qualified conclusions, alternatives, hypotheses, proof status and unresolved objections; decision scoring cannot upgrade epistemic status.
- AL-583 supplies active context, premise versions, checkpoints and derivation dependencies.
- AL-582 supplies attention/resource signals, not goal authority or preference truth.
- AL-581/580 supply grounded evidence, entity identities and relations.
- AL-579 supplies temporal and forecast-vintage semantics.
- AL-576 skills may contribute domain constraints and evaluation procedures with versioned provenance.
- AL-577 self-model may inform capability and resource estimates only within verified scope.
- AL-575 independently governs every external side effect, tool call, account change, financial action or physical actuation.

## 12. Governance and implementation boundary

Decision models, preferences, weights, policies and thresholds are versioned. Outcome learning produces reviewable proposals, not automatic canonical policy changes. High-impact decisions require proportionate human review, contestability, privacy controls and auditability.

L1 documentary specification only. No executable decision engine, optimizer, risk engine, preference learner, planner, scheduler, action executor, SQL migration, benchmark execution or runtime test is claimed. All 120 validation scenarios remain NOT_STARTED. No GitHub Actions workflow is added.
