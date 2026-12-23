# AL-AR04-579 — Unified Cognitive Temporal Reasoning, Past-Present-Future Integration and Prospective Continuity

**Status:** L1 documentary specification. **Dependency:** AL-578 → AL-577 → AL-576 → AL-575. **Architecture:** one unified cognitive system with explicit temporal semantics.

## 1. Purpose and boundary

AL-579 specifies how the system integrates historical evidence, a time-bounded estimate of the present, and multiple possible futures. It defines prospective cognition as a family of distinct operations—simulation, prediction, intention, planning and counterfactual analysis—not as one undifferentiated “future thinking” operation. Each future representation is typed, versioned, conditional and traceable to its inputs.

The architecture makes no claim that a forecast is knowledge of the future. A future state remains hypothetical until independently observed. No forecast, plan, intention or simulation grants authority to act. AL-575 authorization and safety boundaries remain mandatory.

## 2. Research basis

Prospection research explicitly distinguishes simulation, prediction, intention and planning, and further separates episodic from semantic forms of future-oriented cognition [10]. This taxonomy is architecturally useful because a vivid scenario is not a probability estimate, an intention is not a plan, and a plan is not evidence that the desired outcome will occur.

Constructive episodic simulation research describes how past event details can be flexibly recombined when imagining possible future events [3–5,11]. This flexibility supports novel scenario construction but creates source-misattribution and recombination risks. AL-579 therefore preserves the provenance of reused historical elements and labels synthetic combinations as simulations rather than past events or observed facts.

Recent work examines working-memory demands in future-event thinking [8], and the role of personal likelihood and event familiarity in the construction of imagined events [9]. These findings motivate explicit resource budgeting, familiarity and context fields; they do not justify assuming that familiar scenarios are more probable. Counterfactual simulation research highlights generative world models, interventions and consequence simulation as distinct components [6]. The architecture isolates interventions in a counterfactual branch.

Forecast evaluation research distinguishes calibration, resolution and sharpness, and recommends proper scoring rules for probabilistic forecasts [22–24]. These metrics are not interchangeable. Forecasts must be evaluated against outcomes using a predeclared target, horizon, information cutoff and scoring rule. Temporal leakage is prohibited.

## 3. Fundamental temporal distinctions

1. Past record ≠ present observation ≠ future hypothesis.
2. Event time ≠ record time ≠ valid time ≠ forecast origin.
3. Forecast origin ≠ target time ≠ evaluation time.
4. Historical state ≠ current state estimate.
5. Current state estimate ≠ complete world state.
6. Simulation ≠ prediction.
7. Prediction ≠ intention.
8. Intention ≠ plan.
9. Plan ≠ commitment.
10. Plan ≠ execution.
11. Execution ≠ outcome.
12. Scenario ≠ probability distribution.
13. Plausibility ≠ likelihood.
14. Familiarity ≠ probability.
15. Personal relevance ≠ objective probability.
16. Counterfactual ≠ forecast.
17. Counterfactual intervention ≠ observed intervention.
18. Conditional forecast ≠ unconditional forecast.
19. Confidence in model ≠ probability of target event.
20. Verbal certainty ≠ calibration.
21. Unknown future ≠ impossible future.
22. Missing observation ≠ evidence of no event.
23. Temporal precedence ≠ causal relation.
24. Forecast revision ≠ retroactive correction of forecast vintage.
25. Actual outcome ≠ simulated outcome.
26. Forecast error ≠ execution deviation.
27. Model error ≠ random variation.
28. Expired intention ≠ completed intention.
29. Reminder ≠ authorization.
30. Past authorization ≠ current authorization.

## 4. Temporal representation model

### 4.1 Temporal frame

Every temporal object declares the relevant time semantics: event time, valid interval, record time, observation time, forecast origin, target horizon and evaluation time. Timestamp precision, timezone, clock source and clock uncertainty are explicit. The system must not invent precision beyond the source.

### 4.2 Three temporal domains

- **Past:** immutable source events, versioned historical states, evidence and reconstructed episodes from AL-578.
- **Present:** time-bounded state estimates from current observations, with source freshness, conflicts, missing evidence and uncertainty.
- **Future:** forecast vintages, scenarios, intentions, plans and counterfactual branches, each with explicit type and assumptions.

Cross-domain links are references, not implicit data conversion. An imagined future event cannot be inserted into the historical event ledger. A historical fact cannot be assumed to remain true now.

### 4.3 Forecast object

A forecast record includes stable identifier, target variable, outcome space, target interval, origin timestamp, horizon, conditioning information, source cutoff, model and parameter versions, assumptions, uncertainty representation, probability semantics, scoring rule, owner, status and provenance. Revisions create new vintages.

### 4.4 Scenario object

A scenario includes initial state, causal model, assumptions, exogenous variables, intervention variables where applicable, branch conditions, temporal dependencies, constraints, predicted trajectory and uncertainty. It is not automatically assigned a probability. Alternative scenarios remain available for comparison.

### 4.5 Prospective intention

An intention records what is intended, by whom, trigger condition, due interval, context, priority, expiry and completion evidence. An intention is not an executable command. If execution is requested, AL-575 authorization must be checked at execution time.

## 5. Unified past-present-future cycle

1. Retrieve relevant past episodes and historical state snapshots.
2. Freeze the historical evidence references and source versions.
3. Acquire current observations and construct a time-bounded state estimate.
4. Identify conflicts, stale sources, missing variables and uncertainty.
5. Formalize the future question, target, outcome space and horizon.
6. Select prospective mode: simulation, prediction, intention, plan or counterfactual.
7. Construct causal and temporal dependencies with explicit assumptions.
8. Generate multiple trajectories and branch conditions.
9. Propagate uncertainty and compare scenarios against goals and constraints.
10. Check feasibility, resource limits, risks, reversibility and authorization boundaries.
11. Store immutable forecast vintages and plan versions.
12. Monitor relevant observations and trigger events.
13. Compare actual outcomes with matched forecast targets and horizons.
14. Attribute errors, update model proposals and retain prior forecasts.
15. Feed verified lessons into owner-governed learning and memory.

## 6. Forty procedures AL579.01–AL579.40

### AL579.01 — Temporal frame and clock semantics

Define a temporal frame with event time, valid time, observation time, record time, forecast origin, target horizon, timezone, precision and clock uncertainty.

### AL579.02 — Past-present-future state separation

Represent historical evidence, current observations and prospective hypotheses in separate typed domains; prohibit implicit conversion between them.

### AL579.03 — Temporal context alignment

Align events, facts, goals and forecasts to a common reference frame while preserving source time, temporal granularity and incompatible clocks.

### AL579.04 — Historical evidence selection

Retrieve past episodes and state snapshots by relevance, provenance, causal mechanism, context similarity and recency without treating similarity as identity.

### AL579.05 — Current-state estimation

Construct a time-bounded estimate of present world and system state from observations, source freshness, uncertainty and conflicting evidence.

### AL579.06 — Future question formalization

Translate an objective into a forecast question with target variable, outcome space, horizon, conditioning information, resolution and scoring rule.

### AL579.07 — Prospective mode classification

Distinguish simulation, prediction, intention, planning, expectation, scenario analysis and counterfactual reasoning.

### AL579.08 — Scenario construction

Generate multiple plausible future trajectories from current state, historical evidence, causal structure, constraints and explicit assumptions.

### AL579.09 — Temporal causal model selection

Select causal mechanisms and temporal dependencies appropriate to the target domain; record model scope, evidence and alternatives.

### AL579.10 — Forecast decomposition

Decompose forecasts into events, variables, dependencies, conditional branches, time windows and measurable outcomes.

### AL579.11 — Uncertainty propagation

Propagate uncertainty through temporal dependencies, distinguish epistemic and aleatoric components and expose unmodeled uncertainty.

### AL579.12 — Forecast calibration and scoring

Evaluate forecasts with proper scoring rules, calibration curves, resolution, sharpness and horizon-specific performance.

### AL579.13 — Scenario probability governance

Assign probabilities only when a defined outcome space, evidence base and calibration procedure support them; otherwise use qualitative labels.

### AL579.14 — Alternative future comparison

Compare scenarios against shared objectives, constraints, costs, risks, reversibility and uncertainty without collapsing distinct outcomes.

### AL579.15 — Goal-conditioned future reasoning

Evaluate future trajectories relative to explicitly authorized goals, time constraints, priorities and changing goal validity.

### AL579.16 — Prospective memory and intention ledger

Represent intended future events with trigger, due interval, owner, context, expiry, priority and completion evidence.

### AL579.17 — Plan-to-forecast consistency

Compare a proposed plan's predicted consequences with its explicit desired future state and identify causal gaps.

### AL579.18 — Temporal planning and scheduling

Construct ordered actions with durations, dependencies, resource constraints, deadlines, temporal windows and uncertainty margins.

### AL579.19 — Branching and contingency planning

Create conditional branches with observable triggers, decision points, fallback paths and explicit branch activation criteria.

### AL579.20 — Counterfactual intervention simulation

Change one or more modeled variables in an isolated counterfactual branch and record intervention assumptions and causal limitations.

### AL579.21 — Temporal constraint reasoning

Check precedence, duration, deadlines, intervals, periodicity, synchronization, resource occupancy and mutually exclusive events.

### AL579.22 — Long-horizon decomposition

Break distant objectives into intermediate milestones, forecast checkpoints, assumptions and revisable subgoals.

### AL579.23 — Forecast monitoring and event detection

Monitor incoming observations for target outcomes, trigger events, deviations, regime shifts and forecast invalidation.

### AL579.24 — Prediction-versus-observation reconciliation

Compare predictions with actual observations using matched variable, scope, horizon, measurement and timestamp semantics.

### AL579.25 — Forecast error attribution

Separate data error, model error, parameter error, scenario omission, execution deviation, stochastic variation and target ambiguity.

### AL579.26 — Temporal model revision

Revise future models when evidence changes while preserving prior model versions, forecast vintages and reasons for revision.

### AL579.27 — Hindsight and leakage prevention

Prevent future observations from entering historical forecast inputs or evaluation datasets; preserve information cut-off timestamps.

### AL579.28 — Temporal transfer and analogy

Transfer temporal patterns only after mapping event structure, mechanisms, rates, units, context and boundary conditions.

### AL579.29 — Time-scale and granularity control

Select temporal resolution appropriate to domain dynamics and avoid false precision when source sampling is coarse.

### AL579.30 — Deadline and intention maintenance

Detect upcoming, overdue, blocked, superseded and completed intentions without treating a reminder as permission to act.

### AL579.31 — Prospective resource allocation

Allocate attention, computation and observation resources according to forecast value, uncertainty, horizon and decision consequence.

### AL579.32 — Human temporal collaboration

Ask for missing dates, deadlines, priorities or scenario assumptions when ambiguity materially changes a forecast or plan.

### AL579.33 — Temporal explanation and provenance

Explain forecasts and plans through evidence, assumptions, causal dependencies, uncertainty and versioned model traces.

### AL579.34 — Risk, safety and irreversible-future screening

Evaluate downside trajectories, irreversible effects, safety constraints, stop conditions and need for human authorization.

### AL579.35 — Temporal consistency and paradox detection

Detect impossible orderings, cyclic dependencies, contradictory intervals, stale forecasts and incompatible temporal assertions.

### AL579.36 — Multi-horizon integration

Coordinate immediate, short-, medium- and long-horizon forecasts while exposing trade-offs and horizon-dependent uncertainty.

### AL579.37 — Prospective learning and memory feedback

Store forecast vintages, outcomes, scoring and lessons as evidence proposals; canonical memory changes remain owner-governed.

### AL579.38 — Temporal cognition recovery

Restore active forecast questions, assumptions, deadlines, plan branches and monitoring checkpoints after interruption.

### AL579.39 — Audit, reproducibility and validation

Reconstruct what was knowable at forecast time, reproduce forecast generation and verify scoring against independently sourced outcomes.

### AL579.40 — Lifecycle closure and archival

Close expired forecasts and intentions with outcomes, unresolved uncertainty, model version, evaluation and retention disposition.

## 7. Forecast evaluation contract

Forecast evaluation requires: (a) a target defined before scoring; (b) an explicit forecast vintage; (c) a declared horizon and information cutoff; (d) a source for the observed outcome; (e) a scoring rule appropriate to the target; and (f) treatment of missing, censored, delayed or uncertain outcomes. Calibration, resolution and sharpness are reported separately. A forecast that has not reached its target horizon is pending, not wrong. Revisions never erase the original forecast.

For probabilistic forecasts, proper scoring rules are preferred when their assumptions fit the target. For point forecasts, the selected loss function and baseline must be declared. Evaluation is segmented by horizon, domain, event class and relevant distribution shifts. Small samples and rare outcomes are disclosed; no calibration claim is made without adequate evidence.

## 8. Scenario, causal and counterfactual boundaries

Scenarios are constructed from explicit initial conditions, temporal dependencies, causal assumptions and possible exogenous changes. Alternative mechanisms remain visible. Counterfactual reasoning creates an isolated branch with declared interventions; it does not rewrite the actual event ledger or dispatch real-world actions. A simulated outcome is never cited as an observed outcome.

## 9. Cross-module contracts

- **AL-578:** supplies historical event lineage and historical state reconstruction; it does not certify future outcomes.
- **AL-577:** supplies scoped capability claims and uncertainty about system competence.
- **AL-576:** owns skill learning and activation history.
- **AL-575:** retains execution authorization, safety checks and outcome verification.
- **AL-574:** remains the planning and action-selection dependency; AL-579 adds temporal forecast context without taking executive authority.
- **AL-572:** provides observations with immutable provenance.
- **AL-571:** carries typed temporal references across functional modules.
- **AL-570:** retains executive control and scheduling authority.
- **AL-569:** reasoning can compare futures but cannot turn simulation into fact.
- **AL-567:** retains canonical memory consolidation and update governance.

## 10. Acceptance criteria

A conforming implementation demonstrates explicit temporal semantics; strict past/present/future separation; reproducible forecast vintages; scenario branching; uncertainty propagation; horizon-specific forecast evaluation; plan/forecast consistency; prospective intention tracking; temporal constraints; counterfactual isolation; prediction-outcome reconciliation; hindsight-leakage prevention; multi-horizon integration; interruption recovery; privacy and owner governance; and auditability.

## 11. Implementation boundary

L1 documentary specification only. No executable temporal reasoner, forecasting engine, causal simulator, scheduler, prospective memory service, monitoring pipeline, SQL migration, benchmark or runtime test is claimed. All 120 validation scenarios remain NOT_STARTED. No GitHub Actions workflow is added.
