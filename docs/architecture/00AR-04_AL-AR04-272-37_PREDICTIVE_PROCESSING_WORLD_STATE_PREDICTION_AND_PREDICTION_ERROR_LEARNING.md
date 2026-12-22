# AL-AR04-272-37 — Predictive Processing, World-State Prediction and Prediction Error Learning

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-113, AL-107, AL-050, AL-121, AL-272-30–36  
**Canonical owners:** AL-113 World Model; AL-107 Uncertainty; AL-050 Evidence/Provenance; AL-071 Applicability/Authority; AL-121 Composition Contracts; AL-130 Discrepancy Diagnosis; AL-131 Hypothesis Lifecycle; AL-272-30 Verification; AL-272-34 Planning; AL-272-35 Metareasoning; AL-272-36 Attention  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN

## 1. Purpose

Define a governed prediction lifecycle connecting IThink's canonical world model to explicit, falsifiable forecasts about entities, relations, processes and events. The system constructs a prediction from a versioned model and declared conditions, observes the relevant outcome, compares observation with forecast, classifies discrepancy, evaluates alternative explanations and proposes bounded model revisions or new experiments.

The system must distinguish:
- prediction from observation;
- forecast from explanation;
- discrepancy from error diagnosis;
- model error from measurement error;
- stochastic variation from structural change;
- parameter change from causal-structure change;
- forecast quality from truth of a causal theory;
- learning proposal from approved canonical model update.

A failed prediction is evidence about the forecast under its recorded conditions. It is not automatically proof that the entire world model is false. A successful prediction does not prove that the proposed mechanism is uniquely correct.

## 2. Research basis and limits

1. **Rao & Ballard (1999), Predictive coding in the visual cortex: a functional interpretation of some extra-classical receptive-field effects.** Established a computational predictive-coding model in which hierarchical predictions are compared with incoming signals. It motivates explicit prediction and discrepancy interfaces, not an assertion that IThink reproduces cortical circuitry. https://doi.org/10.1038/4580
2. **Clark (2013), Whatever next? Predictive brains, situated agents, and the future of cognitive science.** Reviews hierarchical prediction, surprisal and the broader predictive-brain proposal. It motivates multi-level predictions across temporal and abstraction scales. https://doi.org/10.1017/S0140525X12000477
3. **Kwisthout, Bekkering & van Rooij (2017), To be precise, the details don’t matter: On predictive processing, precision, and level of detail of predictions.** Discusses causal models, precision and the effect of representational detail on prediction error. It motivates recording granularity, uncertainty and comparison domain. https://doi.org/10.1016/j.bandc.2016.02.008
4. **Bowman et al. (2023), Is predictive coding falsifiable?** Identifies empirical patterns that could count against predictive-coding claims. It motivates explicit disconfirmation conditions and competing explanations rather than unfalsifiable post-hoc reinterpretation. https://doi.org/10.1016/j.neubiorev.2023.105404
5. **Hodson, Mehta & Smith (2024), The empirical status of predictive coding and active inference.** Finds empirical support for predictive coding modest and emphasizes need for direct comparisons with alternative models. This is a critical constraint: predictive processing is a research framework, not settled universal explanation. https://doi.org/10.1016/j.neubiorev.2023.105473
6. **Gupta, Wadhvani & Rasool (2024), Comprehensive analysis of change-point dynamics detection in time series data: A review.** Reviews methods for detecting shifts in temporal patterns. It motivates explicit regime-change candidates and method-specific validation. https://doi.org/10.1016/j.eswa.2024.123342
7. **Predictive Processing: A Canonical Cortical Computation (2019).** Reviews hierarchical prediction and prediction-error comparison as a functional computational account. It is used as a conceptual reference, not a direct software implementation prescription. https://pmc.ncbi.nlm.nih.gov/articles/PMC6400266/
8. **Structure Learning in Predictive Processing Needs Revision (2022).** Examines limits and assumptions in how generative structures are learned. It motivates explicit structure-learning obligations and prevents assuming that parameter fitting alone discovers causal structure. https://doi.org/10.1007/s42113-022-00131-8

The cited work motivates functional distinctions. In particular, empirical reviews report unresolved questions and modest support for broad predictive-coding claims. IThink must therefore implement testable prediction services, compare alternatives and retain null/negative outcomes; it must not encode predictive processing as unquestionable doctrine.

## 3. Scope and non-goals

### 3.1 In scope
- explicit forecast objects linked to versioned AL-113 world-model states;
- hierarchical predictions across entity, relation, process and situation levels;
- temporal horizons and event windows;
- deterministic, probabilistic, interval, set-valued and qualitative predictions;
- prediction assumptions, applicability and uncertainty;
- observation matching and prediction-error calculation;
- calibration and proper scoring where mathematically appropriate;
- discrepancy classification and competing explanations;
- change-point/regime-shift candidate detection;
- prediction revision, cancellation and supersession;
- controlled model-update proposals through canonical governance;
- counterfactual and intervention predictions with causal assumptions;
- forecast evaluation against baselines and holdouts;
- prediction history, provenance and reproducible replay.

### 3.2 Out of scope
- asserting predictive coding is a complete or universally validated theory of cognition;
- replacing AL-113 with a parallel world model;
- treating every mismatch as a model defect;
- treating every match as causal confirmation;
- modifying canonical facts or causal edges automatically;
- using future observations to retroactively improve past forecast scores;
- hiding failed forecasts or changing forecast scope after observing outcomes;
- using model confidence as a substitute for calibrated uncertainty;
- executing physical interventions without explicit authority.

## 4. Canonical ownership and boundaries

AL-272-37 owns forecast lifecycle and prediction-evaluation orchestration.

It consumes:
- world-state entities, relations and transitions from AL-113;
- uncertainty representations from AL-107;
- evidence and source lineage from AL-050;
- applicability and authority from AL-071;
- discrepancy diagnosis from AL-130;
- hypothesis governance from AL-131;
- contracts and composition semantics from AL-121;
- verification methods from AL-272-30;
- plan goals and deadlines from AL-272-34;
- compute budgets from AL-272-35;
- attention prioritization from AL-272-36.

It emits immutable forecast records, observation-matching records, discrepancy records, calibration summaries, alternative-explanation requests and governed model-update proposals. It does not own or duplicate canonical world facts.

## 5. Formal prediction object

A prediction record conceptually contains:

**P = (id, M, X, C, H, Y, D, U, K, T, V, S)**

Where:
- id — immutable forecast ID;
- M — exact world-model identity and revision;
- X — initial state snapshot or canonical reference;
- C — conditions, context and assumptions;
- H — forecast horizon and temporal resolution;
- Y — predicted variable/event/entity/relation;
- D — predicted distribution, interval, set or qualitative outcome;
- U — uncertainty and calibration metadata;
- K — expected causal/structural dependencies;
- T — test/observation protocol and matching rule;
- V — version of prediction method and parameters;
- S — status and lifecycle history.

A forecast without an identified target, horizon, conditions and evaluation rule is an informal expectation, not a scoreable prediction.

## 6. Prediction classes

- STATE_FORECAST: predicted state of an entity or system at a specified time/window.
- TRANSITION_FORECAST: predicted state transition.
- EVENT_FORECAST: occurrence/non-occurrence of a defined event.
- RELATION_FORECAST: expected relation between entities or variables.
- PROCESS_FORECAST: expected process trajectory or stage progression.
- CAUSAL_OUTCOME_FORECAST: expected outcome under explicit causal assumptions.
- INTERVENTION_FORECAST: outcome under a declared intervention; requires causal identification and authority.
- TEMPORAL_SEQUENCE_FORECAST: ordered events with timing constraints.
- RESOURCE_FORECAST: predicted consumption/availability.
- CAPABILITY_FORECAST: predicted performance of a specified capability in an applicability domain.
- COUNTERFACTUAL_FORECAST: outcome under a hypothetical condition, clearly separated from observed fact.
- QUALITATIVE_FORECAST: symbolic or categorical expectation where numerical probability is not justified.

## 7. Hierarchical prediction levels

Use functional levels, not assumed biological brain regions:
1. ENTITY_ATTRIBUTE: local attributes and measurements.
2. ENTITY_DYNAMICS: changes in one entity over time.
3. RELATIONAL: interactions and dependencies between entities.
4. PROCESS: multi-stage process trajectories.
5. SITUATION: interacting processes and environmental context.
6. GOAL/PLAN: expected milestones and preconditions.
7. DOMAIN/STRATEGIC: longer-horizon trends with wider uncertainty.

Each level declares its own variables, time scale, resolution, dependencies and error semantics. Higher-level forecasts may constrain lower-level forecasts, but cannot overwrite raw observations. Lower-level discrepancies can propagate upward as typed evidence; propagation does not automatically invalidate every ancestor model.

## 8. Temporal horizon and resolution

Each forecast defines:
- issue time;
- valid-from and valid-until;
- forecast horizon;
- temporal resolution;
- event window or point time;
- timezone/calendar convention where relevant;
- observation latency allowance;
- censoring/late-arrival policy;
- expiry and supersession conditions.

A forecast for a window must not be evaluated as though it predicted an exact instant. A forecast whose validity window has elapsed without an observable outcome becomes EXPIRED_UNOBSERVED or CENSORED, not automatically false.

## 9. Conditions and applicability

Record:
- initial world-state revision;
- relevant entity/relation revisions;
- environmental conditions;
- operational regime;
- known interventions;
- input data ranges and units;
- assumptions;
- excluded conditions;
- missing variables;
- applicability domain;
- known confounders;
- source quality and measurement limitations.

Forecast applicability is rechecked at evaluation time. If the world changed outside the declared domain, classify OUT_OF_DOMAIN or CONDITION_CHANGED rather than counting a misleading failure.

## 10. Prediction representation

Allowed output forms:
- exact value, only where justified;
- interval/range;
- probability distribution;
- categorical probability vector;
- set of possible outcomes;
- partial order or event sequence;
- qualitative directional forecast;
- symbolic constraint or invariant;
- conditional forecast with explicit branches.

Every numeric value has units and coordinate frame where applicable. Probability vectors must be normalized under a declared outcome space. Intervals must state whether they represent predictive intervals, confidence intervals, tolerance bounds or engineering limits; these meanings are not interchangeable.

## 11. Uncertainty and precision

Use AL-107 as canonical uncertainty owner. Forecast records reference:
- aleatoric/stochastic variability where modeled;
- epistemic/model uncertainty;
- measurement uncertainty;
- parameter uncertainty;
- structural uncertainty;
- uncertainty about applicability;
- uncertainty about the forecast method itself.

Precision or inverse variance may be used only where its statistical assumptions apply. It must not be used as a universal attention weight or confidence score. Non-probabilistic uncertainty must remain non-probabilistic rather than being forced into a probability.

## 12. Hierarchical forecast construction

1. Resolve exact AL-113 model revision and initial state.
2. Select target variable/event and horizon.
3. Determine applicable model components and dependencies.
4. Resolve upstream forecast requirements.
5. Construct a dependency graph of subpredictions.
6. Evaluate compatibility of units, time scales and state semantics.
7. Compose lower-level outputs into higher-level forecast only through declared contracts.
8. propagate uncertainty and missingness without silently narrowing bounds;
9. record alternative models/methods where relevant;
10. freeze forecast identity, assumptions and evaluation protocol before observation.

A higher-level forecast may be unavailable when required lower-level dependencies are missing. Do not invent a point estimate to fill a missing dependency.

## 13. Observation intake and matching

An observation record must include:
- source and provenance;
- observed entity/variable/event;
- measurement method;
- units and coordinate/time frame;
- observation time and ingestion time;
- uncertainty/quality flags;
- source revision;
- possible duplication;
- access restrictions.

Matching procedure:
1. identify candidate forecasts for the observed target and time window;
2. check forecast status and validity;
3. check entity identity and variable semantics;
4. check units, coordinate frame and temporal resolution;
5. check conditions and interventions;
6. classify exact, partial, ambiguous, censored or unmatched;
7. preserve all candidate matches and ambiguity;
8. prohibit outcome-driven selection of whichever forecast makes the model look best.

## 14. Prediction error

Prediction error is defined relative to a declared comparison rule:

**e = Compare(prediction, observation | target, units, horizon, conditions, metric)**

The comparison result may be:
- exact match/mismatch;
- signed residual;
- absolute residual;
- normalized residual;
- interval coverage;
- log score or another proper scoring rule;
- Brier score for defined probabilistic outcomes;
- ranked probability score for ordered outcomes;
- categorical confusion outcome;
- constraint satisfaction/violation;
- sequence edit/order discrepancy;
- qualitative agreement/disagreement;
- NOT_COMPARABLE.

Metric selection is type-specific. A score is meaningless if its outcome space, scale, baseline or assumptions are invalid. No universal scalar error metric is imposed across all forecast classes.

## 15. Error precision and reliability

A large residual under high measurement noise may be less informative than a smaller residual under precise measurement. Evaluation must preserve measurement uncertainty, model uncertainty and observation reliability separately.

Do not multiply arbitrary confidence scores into an error value. Where a probabilistic model supports likelihood-based evaluation, use its defined likelihood and record assumptions. Otherwise report raw discrepancy and qualitative reliability separately.

## 16. Discrepancy classification

Possible classes:
- EXPECTED_STOCHASTIC_VARIATION;
- MEASUREMENT_ERROR_SUSPECTED;
- OBSERVATION_IDENTITY_MISMATCH;
- UNIT_OR_ALIGNMENT_ERROR;
- INPUT_DATA_ERROR;
- MISSING_CAUSAL_VARIABLE;
- PARAMETER_MISMATCH;
- MODEL_STRUCTURE_MISMATCH;
- REGIME_CHANGE_CANDIDATE;
- INTERVENTION_OR_POLICY_CHANGE;
- APPLICABILITY_DOMAIN_VIOLATION;
- TEMPORAL_ALIGNMENT_ERROR;
- FORECAST_METHOD_FAILURE;
- COMPOSITION_ERROR;
- UNKNOWN_DISCREPANCY.

Classification is provisional until evidence supports it. Multiple causes may coexist. Preserve competing explanations and their evidence.

## 17. Alternative explanation and diagnosis

For each material discrepancy:
1. freeze the original forecast and observation pair;
2. check identity, units, time alignment and provenance;
3. inspect observation quality and sensor/process reliability;
4. check whether declared conditions held;
5. inspect unmodeled interventions and exogenous events;
6. compare parameter drift against structural change;
7. consider missing variables and confounding;
8. test alternative model structures;
9. compare against simple baselines;
10. construct discriminating predictions for competing explanations;
11. use AL-130 and AL-131 for diagnosis/hypothesis lifecycle;
12. retain unresolved causes as unresolved.

A plausible narrative is not a diagnosis. Explanations must generate testable distinctions or remain explicitly speculative.

## 18. Regime change and change-point candidates

Detect candidate changes in data-generating behavior using method-appropriate procedures:
- cumulative residual monitoring;
- rolling-window distribution comparison;
- Bayesian change-point methods;
- sequential likelihood-ratio methods;
- state-space innovation monitoring;
- domain-specific control charts;
- structural-break tests.

No method is universally appropriate. Each detector declares assumptions, false-alarm behavior, minimum data, latency and sensitivity to autocorrelation/seasonality.

A detected change point creates a candidate regime boundary. It does not automatically create a new canonical world model. Confirm with independent evidence, alternative explanations and domain review where required.

## 19. Learning and model revision

Learning outcomes are separated:
- UPDATE_PARAMETER_CANDIDATE;
- ADD_VARIABLE_CANDIDATE;
- REVISE_RELATION_CANDIDATE;
- REVISE_CAUSAL_STRUCTURE_CANDIDATE;
- SPLIT_REGIME_CANDIDATE;
- MERGE_REGIME_CANDIDATE;
- REVISE_APPLICABILITY_CANDIDATE;
- REVISE_MEASUREMENT_MODEL_CANDIDATE;
- REVISE_FORECAST_METHOD_CANDIDATE;
- NO_MODEL_CHANGE;
- INSUFFICIENT_EVIDENCE.

Every proposal includes:
- original model revision;
- evidence and provenance;
- discrepancy history;
- competing hypotheses;
- proposed change and exact scope;
- expected predictions that differ;
- counterexamples and regression tests;
- affected dependencies;
- rollback/reversal plan;
- human/authority requirements.

Canonical AL-113 model changes occur only through AL-113's governed lifecycle. This algorithm may propose; it cannot commit changes autonomously.

## 20. Learning without overfitting

Controls:
- separate training/diagnostic data from evaluation/holdout data;
- preserve temporal order for time-dependent evaluation;
- avoid leakage from future observations;
- compare against persistence, climatology, simple statistical and domain-specific baselines as appropriate;
- track performance by regime, subgroup and horizon;
- retain negative results;
- test robustness to missingness, noise and distribution shift;
- avoid repeatedly tuning on the same holdout;
- record model-selection history;
- require independent validation for consequential updates.

A better score on one historical sample does not establish generalization.

## 21. Calibration and forecast quality

For probabilistic forecasts, assess calibration and discrimination separately. Use reliability diagrams, calibration error summaries and proper scoring rules only where sample size and outcome definitions justify them. For intervals, measure empirical coverage and width. For point forecasts, choose loss consistent with the decision and data distribution.

Report:
- sample count;
- confidence intervals/uncertainty for metrics;
- forecast horizon;
- target class;
- regime and domain;
- missing/censored outcomes;
- baseline score;
- calibration method;
- evaluation period;
- model and method versions.

Calibration is not the same as causal correctness. A well-calibrated forecast can arise from a non-causal predictive association.

## 22. Counterfactual and intervention forecasts

Separate:
- observational forecast: expected outcome under observed conditions;
- conditional forecast: expected outcome if stated conditions hold;
- intervention forecast: expected outcome under an explicitly defined intervention;
- counterfactual: hypothetical alternative to an observed/defined factual context.

Causal/intervention forecasts require a declared causal model, identification assumptions, intervention semantics, confounder handling and applicability. Observational correlation is not sufficient. Physical or external intervention requires explicit authorization and safety process.

## 23. Prediction-driven attention and planning

A forecast discrepancy may produce:
- AL-272-36 attention candidate;
- AL-272-34 replanning trigger;
- AL-130 discrepancy diagnosis request;
- AL-131 hypothesis review;
- AL-272-35 resource request for verification;
- AL-050 evidence lifecycle record.

These are typed requests, not direct authority to change goals, execute actions or alter canonical knowledge. Critical alerts follow safety/authority routing.

## 24. Prediction lifecycle statuses

- DRAFT;
- MODEL_BOUND;
- CONDITIONS_BOUND;
- EVALUATION_PROTOCOL_BOUND;
- READY_FOR_ISSUE;
- ISSUED;
- ACTIVE;
- PARTIALLY_OBSERVED;
- MATCHED;
- EVALUATED;
- DISCREPANCY_DETECTED;
- DIAGNOSIS_PENDING;
- UPDATE_PROPOSED;
- REVALIDATION_REQUIRED;
- OUT_OF_DOMAIN;
- CONDITION_CHANGED;
- CENSORED;
- EXPIRED_UNOBSERVED;
- CANCELLED;
- SUPERSEDED;
- INVALIDATED_BY_CONTRACT_ERROR;
- BLOCKED_BY_AUTHORITY.

Statuses describe forecast lifecycle, not truth of a world model.

## 25. Procedures

### AL272-37-01 — Forecast candidate registration
Create immutable forecast identity and bind target, method and parent goal.

### AL272-37-02 — Canonical model revision binding
Bind exact AL-113 model and state revisions.

### AL272-37-03 — Target and variable semantics resolution
Resolve entity, property, event, relation, units and identity.

### AL272-37-04 — Horizon and temporal resolution definition
Set issue time, validity window, horizon, granularity and censoring policy.

### AL272-37-05 — Condition and assumption capture
Record initial conditions, environmental regime, assumptions and exclusions.

### AL272-37-06 — Applicability-domain assessment
Check AL-071 scope and model support.

### AL272-37-07 — Prediction-type selection
Select typed output representation and evaluation contract.

### AL272-37-08 — Hierarchical dependency construction
Build dependency graph of lower/higher-level forecasts.

### AL272-37-09 — Cross-level semantic compatibility
Validate units, time scales, entity identity and composition contracts.

### AL272-37-10 — Uncertainty binding
Reference AL-107 uncertainty without duplicating semantics.

### AL272-37-11 — Forecast generation
Generate output using exact method/version and recorded inputs.

### AL272-37-12 — Alternative-model forecast generation
Generate competing forecasts when comparison is justified.

### AL272-37-13 — Forecast baseline construction
Construct relevant persistence/simple/domain baseline.

### AL272-37-14 — Forecast freeze and issue
Freeze assumptions, output and evaluation protocol before outcome.

### AL272-37-15 — Observation intake
Register source-grounded observation with provenance and measurement metadata.

### AL272-37-16 — Forecast-observation candidate matching
Find potential forecasts matching target and time.

### AL272-37-17 — Identity/unit/time alignment
Validate semantic and temporal comparability.

### AL272-37-18 — Ambiguous/partial observation handling
Preserve partial, ambiguous, censored and unmatched outcomes.

### AL272-37-19 — Prediction-error calculation
Apply type-specific declared metric.

### AL272-37-20 — Measurement uncertainty propagation
Keep observation uncertainty distinct from model uncertainty.

### AL272-37-21 — Probabilistic score evaluation
Compute proper scores where outcome space and assumptions permit.

### AL272-37-22 — Interval coverage evaluation
Evaluate coverage and width for declared predictive intervals.

### AL272-37-23 — Forecast calibration analysis
Assess calibration by horizon, class, domain and regime.

### AL272-37-24 — Discrepancy classification
Generate provisional typed discrepancy candidates.

### AL272-37-25 — Measurement and data-quality diagnosis
Check sensor, source, unit, alignment and missingness.

### AL272-37-26 — Condition and intervention audit
Check whether forecast conditions remained valid.

### AL272-37-27 — Parameter-versus-structure diagnosis
Separate parameter mismatch from structural mismatch.

### AL272-37-28 — Regime-change candidate detection
Apply suitable sequential/change-point methods and retain assumptions.

### AL272-37-29 — Competing explanation generation
Create testable alternative causes through AL-130/131 governance.

### AL272-37-30 — Discriminating prediction generation
Derive observations that distinguish competing explanations.

### AL272-37-31 — Model revision proposal
Prepare bounded parameter/variable/relation/structure proposal.

### AL272-37-32 — Holdout and leakage audit
Validate temporal split, data lineage and independence.

### AL272-37-33 — Baseline and generalization comparison
Compare forecast method against appropriate baselines and domains.

### AL272-37-34 — Negative prediction memory
Preserve failed predictions and conditions as evidence, not universal prohibitions.

### AL272-37-35 — Counterfactual/intervention contract validation
Check causal assumptions, intervention semantics and authority.

### AL272-37-36 — Attention/planning event emission
Send typed discrepancy and forecast-change requests to AL-272-34/36.

### AL272-37-37 — Forecast supersession and invalidation
Manage revised model, conditions, methods and expired forecasts.

### AL272-37-38 — Prediction audit and replay packaging
Preserve exact inputs, versions, outcomes and replay class.

### AL272-37-39 — Forecast quality and calibration reporting
Report metrics with sample sizes, uncertainty and limitations.

### AL272-37-40 — Prediction lifecycle completeness audit
Ensure every issued forecast has evaluation, censoring, expiry or explicit unresolved status.

## 26. Invariants

1. Every issued forecast has immutable identity.
2. Every issued forecast binds an exact AL-113 model revision.
3. Initial state is versioned.
4. Target semantics are explicit.
5. Units and coordinate frames are explicit where relevant.
6. Horizon and validity window are explicit.
7. Evaluation protocol is frozen before observing outcome.
8. Conditions and assumptions are preserved.
9. Applicability is checked.
10. Forecast and observation are distinct record types.
11. Forecast is not an observation.
12. Prediction error is not automatically a model error.
13. Prediction success is not causal proof.
14. Prediction failure is not proof that all model structure is false.
15. Uncertainty is owned by AL-107.
16. Evidence provenance is owned by AL-050.
17. World facts and relations are owned by AL-113.
18. Discrepancy diagnosis is routed to AL-130.
19. Hypothesis lifecycle is routed to AL-131.
20. Model update is proposed, not automatically committed.
21. Forecast type determines valid comparison metrics.
22. No universal error metric is used across incompatible domains.
23. Missing observation is not a negative outcome.
24. Expired unobserved forecast is not scored as false.
25. Censored outcomes are retained as censored.
26. Partial observations remain partial.
27. Ambiguous matching is not silently resolved.
28. Outcome-driven forecast selection is prohibited.
29. Temporal leakage is prohibited.
30. Holdout data are not repeatedly used for tuning without disclosure.
31. Baseline comparisons are recorded.
32. Calibration and discrimination are distinct.
33. Calibration does not establish causal correctness.
34. Proper scoring rules require valid outcome spaces and assumptions.
35. Predictive intervals are distinct from confidence intervals and engineering tolerances.
36. Precision is not a universal confidence or attention score.
37. Measurement uncertainty is distinct from model uncertainty.
38. Aleatoric and epistemic uncertainty are not conflated where distinguishable.
39. Hierarchical levels declare their time scales and semantics.
40. Higher-level predictions do not overwrite raw observations.
41. Lower-level discrepancy propagation is typed and bounded.
42. Missing dependencies are not filled with invented estimates.
43. Regime change is a candidate until supported.
44. Change-point detection assumptions and false-alarm behavior are recorded.
45. Multiple discrepancy causes may coexist.
46. Alternative explanations are preserved.
47. Explanations must be testable or marked speculative.
48. Parameter changes and structural changes are distinguished.
49. Counterfactuals are not observed facts.
50. Intervention forecasts require causal assumptions.
51. External intervention requires authority.
52. Prediction-driven attention requests do not grant execution authority.
53. Prediction-driven replanning does not silently change goals.
54. Forecast method and parameters are versioned.
55. Negative predictions are preserved.
56. Forecast revisions do not rewrite historical issued forecasts.
57. Supersession preserves lineage.
58. Out-of-domain forecasts are not scored as ordinary in-domain forecasts.
59. Changed conditions are reported.
60. Every metric reports sample size and evaluation scope.
61. Small samples retain uncertainty.
62. Baselines are domain-appropriate.
63. Model-selection history is preserved.
64. Independent validation is required for consequential model updates.
65. No predictive-processing theory is treated as unquestionable doctrine.
66. Alternative models can outperform and replace a forecast method through governance.
67. Resource allocation remains with AL-272-35.
68. Attention priority remains with AL-272-36.
69. Goal and plan ownership remains with AL-272-34.
70. No automatic canonical fact promotion occurs.
71. No automatic competency promotion occurs.
72. No autonomous source/code/runtime mutation occurs.
73. Every issued forecast reaches evaluated, censored, expired, cancelled or explicit unresolved status.
74. Replay limitations and nondeterminism are disclosed.
75. Failed prediction is never silently erased.

## 27. Acceptance criteria

- Forecast objects bind exact model revision, conditions, horizon and evaluation protocol.
- Hierarchical forecasts preserve semantic and temporal contracts.
- Observation matching handles ambiguity, partiality and censoring.
- Error metrics are selected by prediction type and assumptions.
- Measurement error, model error and regime change remain distinct.
- Alternative explanations generate discriminating predictions.
- Learning proposals preserve provenance, holdouts and counterexamples.
- Calibration/generalization reports expose sample size and uncertainty.
- Counterfactual and intervention claims preserve causal assumptions and authority.
- Forecast history is immutable and replayable to declared extent.
- EXP-161 must be executed before implementation is described as validated.

## 28. Open implementation questions

1. Which AL-113 entities and relation types already expose versioned state snapshots?
2. Which current datasets have reliable observation timestamps and measurement uncertainty?
3. Which forecast classes should be implemented first on constrained hardware?
4. Which deterministic statistical baselines are already available in the repository?
5. How should probabilistic forecasts be represented in current SQL schema?
6. Which change-point methods fit available sample sizes and compute budgets?
7. How will temporal holdouts be protected from accidental leakage?
8. Which domain-specific units and coordinate frames require typed libraries?
9. How are causal intervention assumptions represented by AL-113 today?
10. Which model update proposals require domain expert or user approval?

Inspect repository runtime/schema before claiming integration or adding migrations.

## 29. References

- Rao, R. P. N., Ballard, D. H. (1999). *Predictive coding in the visual cortex: a functional interpretation of some extra-classical receptive-field effects*. https://doi.org/10.1038/4580
- Clark, A. (2013). *Whatever next? Predictive brains, situated agents, and the future of cognitive science*. https://doi.org/10.1017/S0140525X12000477
- Kwisthout, J., Bekkering, H., van Rooij, I. (2017). *To be precise, the details don’t matter: On predictive processing, precision, and the level of detail of predictions*. https://doi.org/10.1016/j.bandc.2016.02.008
- Bowman, H., Collins, D. J., Nayak, A. K., Cruse, D. (2023). *Is predictive coding falsifiable?* https://doi.org/10.1016/j.neubiorev.2023.105404
- Hodson, R., Mehta, M., Smith, R. (2024). *The empirical status of predictive coding and active inference*. https://doi.org/10.1016/j.neubiorev.2023.105473
- Gupta, M., Wadhvani, R., Rasool, A. (2024). *Comprehensive analysis of change-point dynamics detection in time series data: A review*. https://doi.org/10.1016/j.eswa.2024.123342
- *Predictive Processing: A Canonical Cortical Computation* (2019). https://pmc.ncbi.nlm.nih.gov/articles/PMC6400266/
- *Structure Learning in Predictive Processing Needs Revision* (2022). https://doi.org/10.1007/s42113-022-00131-8

These references motivate explicit, testable prediction mechanisms. They do not prove that predictive processing is a complete theory of cognition or that this IThink design is validated.
