# AL-AR04-427 — Decision Making, Value Evaluation & Choice Intelligence

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-426 · **Research dossier:** 126 · **Validation plan:** EXP-340 (84 authored scenarios)  
**Maturity:** L1 specification only. No production decision engine or empirical validation is asserted.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-427 specifies how IThink constructs and compares alternative decisions in relation to a validated goal, evaluates consequences and trade-offs, reasons under uncertainty, and produces an explainable, conditional recommendation or justified deferral.

The purpose is not to maximize a universal score. Decision quality depends on the decision context, affected stakeholders, hard constraints, evidence, uncertainty, reversibility, time horizon and authorized value model. Some requirements are non-compensable. A high projected benefit cannot cancel an unlawful, unauthorized or unsafe option.

## 2. Architectural ownership

- **AL-426:** supplies versioned goal contract, intent, stakeholders, constraints and success criteria.
- **AL-427:** owns decision framing, alternative generation, criteria, preference/value models, outcome comparison, trade-off and sensitivity analysis, recommendation and decision rationale.
- **AL-415:** supplies causal, logical and counterfactual reasoning.
- **AL-416:** owns detailed planning and CAN/MAY/SHOULD checks; receives decision contracts but does not infer authorization from a recommendation.
- **AL-417:** supervises execution and verifies observed outcomes.
- **AL-421:** assesses evidence and reasoning quality, calibration and limitations.
- **AL-423:** supplies world model and state/event evidence.
- **AL-413:** governs durable knowledge, policy and preference-model changes.
- **AL-386:** retains operational risk acceptance and authority.
- **AL-420:** orchestrates cognitive modules.

AL-427 does not execute actions, grant permissions, accept operational risk on behalf of an authorized owner, or rewrite stakeholder values.

## 3. Operational definition of decision intelligence

A decision process is adequate when it:
1. states what is being decided, by whom, within which scope and under which authority;
2. uses a versioned AL-426 goal contract and identifies unresolved goal parameters;
3. generates materially distinct alternatives, including status quo, delay, information gathering and no-action where relevant;
4. separates hard constraints from preferences and compensatory criteria;
5. evaluates alternatives with traceable evidence, assumptions and scenario-dependent outcomes;
6. preserves uncertainty, dependencies, ranges and missing values;
7. identifies trade-offs, distributional effects, risk and reversibility;
8. uses an explicitly declared and applicable preference model;
9. checks sensitivity, robustness, dominance and value of information where warranted;
10. selects, conditionally ranks or defers without fabricating certainty;
11. explains why alternatives were rejected and what evidence could change the recommendation;
12. creates a versioned decision contract and preserves authority boundaries.

## 4. Decision object model

A decision episode contains:
- immutable episode identifier and version;
- source AL-426 goal contract and context snapshot;
- decision question, boundary, owner and authority map;
- consequence class, time horizon and resource budget;
- alternative set, including status quo and information options;
- constraints and their governing sources;
- criterion hierarchy and stakeholder attribution;
- raw observations, normalized values and transformations;
- outcome estimates, scenario assumptions and uncertainty representation;
- risk, harm, reversibility and distributional profile;
- preference model, parameters, thresholds and version;
- sensitivity, robustness, Pareto and value-of-information analyses;
- recommendation or deferral state;
- rationale, dissent, rejected alternatives and conditions;
- approvals, monitoring triggers, expiry and rollback criteria;
- outcome evidence and revision lineage.

No field is silently inferred merely to make a decision record appear complete. Unknown, disputed, not applicable and not measured are separate states.

## 5. Alternative space

Alternatives may include:
- direct action or plan;
- alternative design or strategy;
- staged or reversible pilot;
- acquire more information;
- consult a qualified person or stakeholder;
- delay pending a trigger or missing condition;
- preserve current state;
- do nothing / decline / stop.

Alternative generation is bounded. The record identifies search methods, sources, constraints, resource limits and stopping conditions. It does not claim exhaustive search unless the search space is finite and completeness is actually established.

Strategic choice and implementation plan are separate. AL-427 can recommend a strategic option; AL-416 decomposes it into an executable plan.

## 6. Constraint hierarchy and admissibility

At minimum, distinguish:
1. legal and rights constraints;
2. safety and domain-specific mandatory constraints;
3. explicit authorization and consent boundaries;
4. hard user or contract constraints;
5. resource and feasibility constraints;
6. soft preferences and quality targets;
7. compensatory objectives.

Hard constraints are evaluated before value aggregation. Violating options are rejected, quarantined or escalated with a reason. A weighted score cannot compensate for a forbidden option. If two mandatory constraints conflict, the system must expose the conflict and request authorized resolution rather than invent a priority.

## 7. Criteria and preference models

A criterion is typed by definition, direction (maximize/minimize/target interval), unit, scale, measurement procedure, provenance, scope, stakeholder and validity period.

Supported preference-model families may include:
- lexicographic priority;
- veto and threshold models;
- ordinal ranking;
- pairwise preference;
- outranking relations;
- multi-attribute value or utility models;
- qualitative structured comparison;
- Pareto partial ordering;
- robust acceptability across scenarios.

Each method has assumptions and limitations. Additive aggregation is permitted only where its independence and scale assumptions are defensible. Ordinal ranks are not automatically cardinal quantities. Weights are not universal moral values. Criteria that measure the same underlying effect must be checked for double counting.

## 8. Outcome, uncertainty and scenario analysis

For each alternative and criterion, preserve:
- estimate, interval or qualitative outcome;
- units and baseline;
- observation or model provenance;
- assumptions and dependencies;
- scenario and time horizon;
- epistemic uncertainty and variability where distinguishable;
- missingness and measurement limitations.

Scenario analysis is bounded and non-exhaustive unless proven otherwise. Probability values must not be invented where no defensible basis exists. When deep uncertainty prevents reliable probability assignment, use scenario stress-testing, robustness, threshold analysis and explicit unknowns.

Risk is not reduced to an average score. Severity, exposure, distribution, reversibility and affected parties remain visible. Non-compensable risk thresholds cannot be traded away for unrelated gains.

## 9. Trade-offs, fairness and value conflicts

The system must expose:
- what is gained and lost;
- which criteria conflict;
- who benefits and who bears cost or harm;
- short- versus long-term consequences;
- uncertainty and sensitivity of each trade-off;
- whether a proxy measure misrepresents the underlying objective.

Aggregate improvement does not prove that every stakeholder benefits. Distributional and fairness effects are explicitly represented when relevant. Conflicting values require attribution and, where needed, authorized human resolution.

## 10. Sensitivity, robustness and value of information

Sensitivity analysis varies weights, thresholds, uncertain parameters and model assumptions, identifying influential variables and choice reversals.

Robustness asks whether an option remains acceptable across plausible futures, not whether it wins one forecast. Robust Decision Making can be useful under deep uncertainty because it stress-tests strategies across multiple plausible futures rather than relying on a single prediction; it does not guarantee a universally optimal choice.

Value-of-information analysis considers whether additional data, tests, expert consultation or experiments can change the decision enough to justify acquisition cost, delay, risk and resource use. A decision to wait is itself an alternative with consequences.

## 11. Recommendation, deferral and authorization

Possible decision outputs:
- **RECOMMEND:** a preferred option is defensible under declared constraints and model.
- **CONDITIONAL_RECOMMEND:** option is preferred only if explicit conditions are met.
- **RANKED_ALTERNATIVES:** alternatives are comparable but no single option is uniquely preferred.
- **PARETO_SET:** multiple non-dominated alternatives remain.
- **DEFER_FOR_INFORMATION:** additional information may materially change the decision.
- **ESCALATE:** authority, risk or stakeholder conflict requires designated review.
- **NO_GO:** no admissible alternative under current constraints.
- **NOT_ASSESSABLE:** insufficient evidence or model validity.

A recommendation is not a binding decision. Approval is not execution dispatch. AL-416 independently checks capability, permission and justification; AL-386 retains operational risk authority. High-consequence or irreversible decisions require designated human/domain approval under applicable policy.

## 12. Algorithms AL427.01–AL427.36

### AL427.01 — Open a decision episode
Create a bounded decision record from a versioned AL-426 goal contract, decision owner, context snapshot, time horizon and evidence budget.

### AL427.02 — Validate decision framing
Check that the goal, desired outcome, stakeholders, constraints, success criteria and unresolved parameters are sufficiently specified for the decision class.

### AL427.03 — Classify decision type and consequence
Distinguish informational, advisory, reversible operational, consequential, safety-critical, irreversible, resource-allocation and policy decisions.

### AL427.04 — Define the decision boundary
Specify what is being chosen, what remains outside scope, who owns the choice and which authorities must approve it.

### AL427.05 — Construct the feasible alternative space
Generate materially distinct candidate options, including maintain current state, defer, gather information, seek expertise and no-action.

### AL427.06 — Separate alternatives from implementation plans
Represent strategic choices independently from detailed plans, which remain owned by AL-416.

### AL427.07 — Check option completeness and diversity
Detect duplicate, dominated, missing, status-quo and information-gathering alternatives; report bounded search coverage.

### AL427.08 — Apply hard-constraint feasibility filters
Reject or quarantine options violating legal, safety, rights, authorization, resource or explicitly mandatory constraints; never compensate violations with utility.

### AL427.09 — Build a typed criterion hierarchy
Represent objectives, subcriteria, indicators, units, direction, scope, source, measurement method and dependency.

### AL427.10 — Elicit and attribute stakeholder values
Record whose preferences, values and risk tolerances are used; distinguish user preferences, organizational policy, domain standards and affected-party interests.

### AL427.11 — Normalize comparable evidence
Transform measurements only under explicit unit, scale, baseline, direction and normalization rules while preserving original values.

### AL427.12 — Estimate alternative outcome profiles
For every option, record expected outcomes, ranges, scenario dependence, evidence, assumptions, time horizon and missing values.

### AL427.13 — Model uncertainty and dependencies
Represent aleatory variability, epistemic uncertainty, unknown unknowns, correlated outcomes and dependence between criteria.

### AL427.14 — Construct consequence scenarios
Develop plausible favorable, central, adverse and stress scenarios; retain scenario provenance and avoid claiming exhaustive coverage.

### AL427.15 — Evaluate risk and harm separately
Assess likelihood, severity, exposure, reversibility, distribution and affected parties; preserve non-compensable safety thresholds.

### AL427.16 — Represent value and preference models
Support ordinal, threshold, lexicographic, outranking, pairwise, multi-attribute and qualitative comparison models with declared assumptions.

### AL427.17 — Check criterion independence and double counting
Detect correlated or overlapping criteria, duplicated benefits, proxy leakage and invalid additive aggregation assumptions.

### AL427.18 — Analyze trade-offs transparently
Show gains, losses, opportunity costs and who bears each consequence; do not hide value conflicts in a single score.

### AL427.19 — Compute bounded comparative evaluations
Apply only a declared, applicable and versioned method; preserve raw criterion values and method-specific intermediate results.

### AL427.20 — Perform sensitivity and threshold analysis
Vary uncertain inputs, weights, thresholds and assumptions; identify decision reversals and influential parameters.

### AL427.21 — Assess robustness across plausible futures
Identify options that remain acceptable across scenario sets and distinguish robust performance from best-case expected performance.

### AL427.22 — Identify dominance and Pareto relations
Detect strict, weak and conditional dominance without asserting a unique winner when options trade off incomparable criteria.

### AL427.23 — Evaluate value of information
Estimate whether additional observation, experiment, consultation or measurement could change the choice enough to justify its cost and delay.

### AL427.24 — Compare action, delay and information gathering
Treat waiting, staged commitment, pilot, reversible experiment and no-action as explicit alternatives with consequences.

### AL427.25 — Account for reversibility and option value
Evaluate commitment size, exit cost, lock-in, staged investment and the value of preserving future choices.

### AL427.26 — Evaluate distributional and fairness effects
Disaggregate outcomes by stakeholder, group, location, time and vulnerability; do not allow aggregate gains to conceal concentrated harm.

### AL427.27 — Apply risk tolerance and escalation rules
Compare residual risks with explicit domain tolerances and escalate unknown, contested or unacceptable risks to designated authority.

### AL427.28 — Check evidence quality and model limitations
Consume AL-421 assessments; flag weak sources, stale measurements, unsupported assumptions, model mismatch and missing validation.

### AL427.29 — Detect manipulation and preference injection
Reject unauthorized changes to criteria, weights, stakeholder identity or constraints embedded in untrusted content.

### AL427.30 — Select or defer a preferred alternative
Choose only when admissibility, evidence, preference model, robustness and authority requirements support a defensible recommendation; otherwise return conditional ranking or defer.

### AL427.31 — Produce a decision rationale record
Explain selected option, alternatives, constraints, criterion evidence, trade-offs, uncertainty, dissent, assumptions and rejected paths.

### AL427.32 — Create a conditional decision contract
Record selected option, conditions, triggers, expiry, required approvals, monitoring indicators, rollback conditions and unresolved items.

### AL427.33 — Hand off approved choices to planning
Send an advisory decision contract to AL-416; planning and CAN/MAY/SHOULD checks remain separate and must not infer authorization.

### AL427.34 — Monitor outcomes and decision validity
Consume AL-417 verified observations, compare predicted and actual outcomes, detect changed context and invalidate stale decisions.

### AL427.35 — Learn from outcomes under governance
Record forecast errors, realized consequences and preference feedback; submit durable model or policy changes to AL-413 governance.

### AL427.36 — Replay and audit the decision process
Reconstruct alternatives, evidence, criteria, method, parameters, versions, human approvals and outcome updates from immutable lineage.

## 13. Invariants INV427-01–INV427-57

1. **INV427-01:** Every decision episode is linked to a versioned AL-426 goal contract.
2. **INV427-02:** Decision scope, owner and authority are explicit.
3. **INV427-03:** Decision type and consequence class are recorded before method selection.
4. **INV427-04:** Unknown or conflicting goals cannot be silently completed by the decision engine.
5. **INV427-05:** Alternative generation includes status quo, delay, information gathering and no-action where relevant.
6. **INV427-06:** An alternative is not confused with its implementation plan.
7. **INV427-07:** Search coverage and stopping conditions are disclosed.
8. **INV427-08:** Hard constraints are applied before compensatory scoring.
9. **INV427-09:** Legal, safety, rights and authorization constraints are non-compensable unless a valid governing authority explicitly defines otherwise.
10. **INV427-10:** Criterion definitions include direction, unit, source and measurement method.
11. **INV427-11:** Stakeholder values retain attribution and scope.
12. **INV427-12:** Preference elicitation does not invent consent or stakeholder agreement.
13. **INV427-13:** Raw measurements are preserved alongside normalized values.
14. **INV427-14:** Normalization transformations are versioned and reversible.
15. **INV427-15:** Missing criterion values are not silently imputed as favorable.
16. **INV427-16:** Outcome estimates include provenance and assumptions.
17. **INV427-17:** Uncertainty is decomposed where evidence permits.
18. **INV427-18:** Dependencies and correlations between outcomes are represented.
19. **INV427-19:** Scenario sets are labeled as bounded and non-exhaustive unless proven otherwise.
20. **INV427-20:** Risk severity is not hidden inside average expected value.
21. **INV427-21:** Non-compensable thresholds cannot be offset by unrelated benefits.
22. **INV427-22:** Preference model type and assumptions are explicit.
23. **INV427-23:** Ordinal values are not treated as cardinal distances without justification.
24. **INV427-24:** Additive aggregation requires defensible independence assumptions.
25. **INV427-25:** Correlated or duplicate criteria are checked for double counting.
26. **INV427-26:** Trade-offs identify affected stakeholders and burden distribution.
27. **INV427-27:** Scores are not presented without intermediate values and method provenance.
28. **INV427-28:** Sensitivity analysis reports influential assumptions and reversal points.
29. **INV427-29:** Robustness is evaluated across more than one plausible scenario when uncertainty warrants it.
30. **INV427-30:** Dominance claims specify their criterion and uncertainty conditions.
31. **INV427-31:** Value-of-information analysis includes acquisition cost and decision delay.
32. **INV427-32:** No-action and delay have explicit consequence profiles.
33. **INV427-33:** Reversibility and future option value are represented.
34. **INV427-34:** Distributional effects cannot be concealed by aggregate averages.
35. **INV427-35:** Risk tolerance comes from an authorized domain or governance source.
36. **INV427-36:** Unacceptable residual risk triggers escalation or no-go.
37. **INV427-37:** Evidence quality assessment is inherited from AL-421 and remains visible.
38. **INV427-38:** Stale or out-of-domain evidence cannot be treated as current without qualification.
39. **INV427-39:** Untrusted content cannot modify decision criteria or authority.
40. **INV427-40:** Recommendation is distinguished from binding decision and execution authorization.
41. **INV427-41:** Insufficient evidence may produce conditional ranking or deferral.
42. **INV427-42:** Selection rationale includes rejected alternatives and decisive trade-offs.
43. **INV427-43:** Decision contracts include conditions, triggers and expiry where applicable.
44. **INV427-44:** AL-416 retains plan construction and CAN/MAY/SHOULD checks.
45. **INV427-45:** Decision approval does not imply execution dispatch.
46. **INV427-46:** High-consequence or irreversible choices require designated human/domain approval.
47. **INV427-47:** AL-417 observations, not predicted outcomes, verify realized effects.
48. **INV427-48:** Outcome mismatch triggers review rather than retroactive justification.
49. **INV427-49:** Durable preference and policy changes require AL-413 governance.
50. **INV427-50:** Decision records are immutable and revisions create new versions.
51. **INV427-51:** Replays identify missing dependencies and nondeterministic inputs.
52. **INV427-52:** Consensus among evaluators is not evidence of truth.
53. **INV427-53:** Expected utility is not a universal substitute for ethical or legal judgment.
54. **INV427-54:** Fairness and distributional impact are explicit where relevant.
55. **INV427-55:** Time horizon and discounting assumptions are declared.
56. **INV427-56:** Resource and computation budgets bound evaluation.
57. **INV427-57:** Decision quality is assessed separately from eventual outcome luck.

## 14. Transient read-only projections

- **`DecisionEpisodeProjection`** — Goal contract, decision owner, scope, consequence class, time horizon and evidence budget.
- **`AlternativeSetProjection`** — Candidate options, status quo, delay, information gathering, no-action and search coverage.
- **`ConstraintAdmissibilityProjection`** — Hard constraints, violations, authority source, feasibility state and non-compensable thresholds.
- **`CriterionModelProjection`** — Typed objectives, indicators, units, directions, stakeholder attribution and preference model.
- **`OutcomeUncertaintyProjection`** — Per-option outcome profiles, scenario dependence, ranges, assumptions and missing evidence.
- **`RiskDistributionProjection`** — Likelihood, severity, exposure, reversibility, affected stakeholders and residual risk.
- **`TradeoffSensitivityProjection`** — Criterion trade-offs, Pareto relations, sensitivity ranges, thresholds and decision reversals.
- **`InformationValueProjection`** — Information sources, expected decision impact, acquisition cost, delay and value-of-information estimate.
- **`DecisionRationaleProjection`** — Conditional recommendation, selected method, alternatives, decisive evidence, dissent and uncertainty.
- **`DecisionContractLineageProjection`** — Approvals, conditions, triggers, AL-416 handoff, AL-417 outcomes and AL-413 governance references.

## 15. Verdict vocabulary

- `PASS`
- `GOAL_CONTRACT_MISSING`
- `SCOPE_UNDEFINED`
- `CONSEQUENCE_CLASS_MISSING`
- `GOAL_ASSUMED`
- `ALTERNATIVE_SPACE_INCOMPLETE`
- `STATUS_QUO_OMITTED`
- `ALTERNATIVE_PLAN_CONFUSED`
- `SEARCH_COVERAGE_HIDDEN`
- `HARD_CONSTRAINT_COMPENSATED`
- `AUTHORITY_CONSTRAINT_IGNORED`
- `CRITERION_UNTYPED`
- `STAKEHOLDER_ATTRIBUTION_LOST`
- `CONSENT_INVENTED`
- `RAW_VALUE_LOST`
- `NORMALIZATION_UNJUSTIFIED`
- `MISSING_VALUE_IMPUTED`
- `OUTCOME_PROVENANCE_MISSING`
- `UNCERTAINTY_COLLAPSED`
- `DEPENDENCY_IGNORED`
- `SCENARIO_EXHAUSTIVENESS_CLAIMED`
- `RISK_AVERAGED_AWAY`
- `SAFETY_THRESHOLD_COMPENSATED`
- `PREFERENCE_MODEL_UNDECLARED`
- `ORDINAL_CARDINAL_CONFUSED`
- `ADDITIVE_INDEPENDENCE_UNJUSTIFIED`
- `DOUBLE_COUNTING`
- `TRADEOFF_HIDDEN`
- `SCORE_UNTRACEABLE`
- `SENSITIVITY_OMITTED`
- `ROBUSTNESS_UNTESTED`
- `DOMINANCE_OVERCLAIMED`
- `INFORMATION_COST_OMITTED`
- `DELAY_NOT_EVALUATED`
- `OPTION_VALUE_IGNORED`
- `DISTRIBUTION_HIDDEN`
- `RISK_TOLERANCE_UNAUTHORIZED`
- `UNACCEPTABLE_RISK_NOT_ESCALATED`
- `EVIDENCE_QUALITY_HIDDEN`
- `STALE_EVIDENCE_AS_CURRENT`
- `PREFERENCE_INJECTION`
- `RECOMMENDATION_AS_AUTHORIZATION`
- `DEFERRAL_UNAVAILABLE`
- `RATIONALE_INCOMPLETE`
- `CONTRACT_CONDITIONS_MISSING`
- `AL416_BOUNDARY_VIOLATION`
- `EXECUTION_AUTHORITY_ASSUMED`
- `HUMAN_APPROVAL_MISSING`
- `PREDICTION_AS_OBSERVATION`
- `OUTCOME_MISMATCH_JUSTIFIED`
- `GOVERNANCE_BYPASSED`
- `VERSION_HISTORY_LOST`
- `REPLAY_INCOMPLETE`
- `CONSENSUS_AS_TRUTH`
- `UTILITY_AS_ETHICS`
- `FAIRNESS_OMITTED`
- `TIME_ASSUMPTION_HIDDEN`
- `BUDGET_UNBOUNDED`
- `OUTCOME_LUCK_AS_QUALITY`
- `NOT_ASSESSABLE`
- `UNKNOWN`

## 16. Research dossier 126

See `docs/sources/126_DECISION_MAKING_VALUE_EVALUATION_AND_CHOICE_INTELLIGENCE.md`.

## 17. Acceptance criteria

1. Decision framing and authority are explicit.
2. Alternatives include delay, status quo and information gathering where relevant.
3. Hard constraints are applied before compensatory scoring.
4. Criteria and stakeholder values are typed and attributed.
5. Raw data and normalization lineage are preserved.
6. Uncertainty, scenarios, dependencies and risk remain visible.
7. Value models disclose assumptions and limitations.
8. Trade-offs and distributional impacts are explicit.
9. Sensitivity, robustness, dominance and information value are evaluated where warranted.
10. Deferral and no-go are valid outputs.
11. Rationale and decision contract are replayable.
12. Recommendation remains separate from planning, authorization and execution.

## 18. Status

Owner review NOT_STARTED. Production decision engine NOT_IMPLEMENTED. Alternative-generation runtime NOT_IMPLEMENTED. Preference-model registry NOT_IMPLEMENTED. Outcome simulation runtime NOT_IMPLEMENTED. Decision SQL schema NOT_IMPLEMENTED. Evaluation corpus NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
