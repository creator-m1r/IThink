# AL-AR04-107 — Unified Uncertainty, Ignorance & Epistemic Risk Governance

**Document class:** AL-AR04 / substrate-independent cognitive algorithm specification  
**Версия (Version):** 1.1  
**Статус (Status):** Research-to-engineering specification; hypotheses and implementation contracts are explicitly separated.  
**История версии:** 1.0 — исходная спецификация (18 алгоритмов); 1.1 — добавлены Algorithms 19–24, шесть исследовательских программ и источники 2025–2026 годов; исходные разделы 1–39 и Algorithms 1–18 сохранены.  
**Predecessors:** AL-AR04-082 (self-model and metacognitive calibration), AL-AR04-087 (assurance case), AL-AR04-095 (prediction error and model revision), AL-AR04-096 (active experiment selection and information gain), AL-AR04-097 (evidence integration and belief revision), AL-AR04-099 (analogical mapping), AL-AR04-100 (causal reasoning), AL-AR04-101 (planning and action), AL-AR04-106 (open-ended inquiry).  
**Next:** AL-AR04-108 — Unified Value, Preference Formation & Normative Choice Governance.

## 1. Purpose

This specification describes how a unified cognitive system represents, quantifies, communicates and acts under uncertainty, and how it governs *epistemic risk* — the risk that comes from acting, deciding or transmitting knowledge while one's own knowledge is incomplete, wrong, stale or unmeasurable.

It is not a document about “being careful.” It defines an auditable cycle:

`uncertainty detection → type classification → representation → calibration → ignorance mapping → risk estimation → decision rule → action or restraint → monitoring → update → communication → audit`

Each arrow is separately checkable. A number attached to a guess is not a probability. A probability is not a calibrated probability. A calibrated probability is not valid outside its reference class. Detecting that one is uncertain is not the same as knowing *what kind* of uncertainty one faces. Reducing expressed confidence is not the same as reducing risk. Refusing to decide is itself a decision with consequences.

The target is a portable algorithmic account. The same procedure may run in a human expert, a child, an animal deciding whether to cross an open area, a physician, a robot, a forecasting team, a control system or a distributed program on a conventional computer. Portability means preservation of functional contracts and evidence requirements, not identity of implementation, anatomy or species.

## 2. Scope and non-goals

Included:
- detection of uncertainty from internal and external signals;
- classification into aleatory, epistemic, model, measurement, linguistic and deep (Knightian) uncertainty;
- probability, interval, distributional, qualitative and set-valued representations;
- calibration of confidence and its verification;
- separation of expected and unexpected uncertainty, volatility and regime change;
- ignorance mapping, including “unknown unknowns” treated as a bounded engineering problem rather than a rhetorical excuse;
- estimation of epistemic risk for decisions, actions and transmissions;
- risk-sensitive decision rules: expected utility, worst case, minimax regret, CVaR, info-gap, precautionary restraint;
- value of information and stopping rules for further inquiry;
- safe exploration, reversibility and option preservation;
- uncertainty communication to humans, animals-in-care contexts, organizations and other machines;
- monitoring, alarm design and trust calibration in automation;
- post-decision audit and correction;
- uncertainty in animals, children, experts and machines, analysed with appropriate criteria.

Not claimed:
- that all uncertainty can be reduced to a single scalar probability;
- that a neural correlate of confidence is a calibrated probability;
- that verbal hedges (“likely”, “probably”) have stable quantitative meaning across people or languages;
- that expected-value maximization is universally correct;
- that worst-case reasoning is always prudent;
- that the precautionary principle resolves conflicts between risks;
- that a model's softmax output is a calibrated distribution;
- that ensemble disagreement equals total uncertainty;
- that “unknown unknowns” can be enumerated completely;
- that refusing to act removes risk;
- that animal hesitation is identical to human epistemic uncertainty;
- that functional implementation establishes consciousness or biological equivalence.

## 3. Evidence discipline and levels of inference

Every claim and implementation test MUST be tagged by evidence class:

- **E0 — raw observation:** choice, latency, bet, confidence report, physiological response, instrument reading, alarm, error.
- **E1 — operational annotation:** reproducible coding of an uncertainty signal, confidence statement or risk judgement with a stated protocol.
- **E2 — behavioral inference:** a controlled hypothesis about detection, representation, calibration or risk attitude.
- **E3 — developmental / comparative inference:** trajectory across age, expertise, species, culture or training.
- **E4 — intervention / perturbation:** causal evidence from manipulation, lesion, drug, framing or feedback; confounds remain explicit.
- **E5 — neural measurement:** electrophysiology, EEG/MEG, fMRI, pupil, arousal or other physiological observation. A correlate is not a computation.
- **E6 — computational model:** an executable account whose predictions are compared with held-out data.
- **E7 — replication / cross-task robustness:** independent reproduction and transfer beyond the original paradigm.

A confidence report is E0. The claim that it is calibrated is E2 or E7 and requires scored prediction. An imaging correlate of uncertainty is E5, not proof that the system computes a probability. A behavioral risk preference in a rat is E2/E3 within its ecology, not a human risk model.

## 4. Core operational distinctions

1. **Uncertainty vs. ignorance:** uncertainty is a represented property of a belief or estimate; ignorance is a lack of the representation itself, including lack of awareness of the gap.
2. **Aleatory vs. epistemic uncertainty:** variability that remains under repeated sampling versus lack of knowledge that could in principle be reduced.
3. **Expected vs. unexpected uncertainty:** known noise in a stable regime versus evidence that the regime itself changed.
4. **Parameter vs. model uncertainty:** unknown value within a model versus doubt about the model's structure.
5. **Measurement vs. inferential uncertainty:** instrument noise versus uncertainty added by inference and generalization.
6. **Risk vs. ambiguity:** known probabilities versus unknown or contested probabilities.
7. **Risk vs. deep uncertainty:** quantifiable outcomes versus situations where outcomes, models or values are contested and not enumerable.
8. **Precision vs. accuracy:** narrowness of an estimate versus its closeness to truth.
9. **Calibration vs. discrimination:** agreement between stated probabilities and observed frequencies versus ability to separate cases.
10. **Confidence vs. competence:** a feeling or estimate of being right versus actual performance.
11. **Hedging vs. calibration:** verbal downgrading versus a scored, checkable probability.
12. **Caution vs. paralysis:** proportionate restraint versus refusal that creates new, unexamined risk.
13. **Robustness vs. optimality:** performance across a set of plausible models versus performance under one assumed model.
14. **Reversibility vs. commitment:** options that can be undone versus decisions that close future options.
15. **Value of information vs. cost of delay:** expected gain from more evidence versus harm from waiting.
16. **Uncertainty communication vs. persuasion:** conveying what is and is not known versus steering a conclusion.
17. **Trust vs. reliance:** a disposition to accept a source versus actual behavior of depending on it.
18. **Overconfidence vs. underconfidence:** misestimation in either direction; both are calibration failures.
19. **Alarm vs. signal:** an alerting mechanism versus the underlying event probability.
20. **Known unknown vs. unknown unknown:** a recognized gap versus a gap not yet represented, which can only be addressed by structural search, not by enumerating it.

## 5. Portable data model

All records are append-only or versioned. A revision creates a new record with provenance; no operation silently overwrites the only copy of an earlier estimate, confidence statement or risk judgement.

### 5.1 UncertaintySignal
- signal_id, source (internal state, sensor, report, social cue, anomaly);
- observable (latency, hesitation, error, pupil, alarm, linguistic hedge);
- onset, intensity, context_ref;
- candidate_interpretations, alternative_explanations;
- reliability_of_signal, provenance.

### 5.2 UncertaintyType
- type_id, class (aleatory, epistemic, model, measurement, linguistic, deep);
- expected_or_unexpected, volatility_estimate;
- known_unknown_status, awareness_status;
- scope, reference_class;
- rationale, evidence_refs.

### 5.3 UncertaintyRepresentation
- representation_id, type_ref;
- form (point probability, interval, distribution, set, ranking, qualitative label);
- parameters_or_bounds, support;
- calibration_history_ref, reference_class_ref;
- validity_conditions, expiry;
- transformation_chain, precision_loss.

### 5.4 ConfidenceRecord
- record_id, proposition_or_decision_ref, stated_confidence;
- mode (forced choice, interval, bet, verbal);
- elicitation_protocol, incentives;
- calibration_bin, observed_frequency;
- discrimination_measure, resolution;
- assessor, timestamp.

### 5.5 CalibrationProfile
- profile_id, domain, reference_class;
- bins_and_frequencies, sample_size;
- over_or_underconfidence_by_region;
- discrimination_and_auc;
- drift_detection, last_recalibration;
- known_transfer_limits.

### 5.6 IgnoranceMap
- map_id, domain, scope;
- known_unknowns, suspected_gaps, structural_blind_spots;
- search_methods_used (expert elicitation, red teams, boundary analysis, adversarial review);
- residual_unrepresented_risk_statement;
- confidence_in_completeness, review_date.

### 5.7 VolatilityEstimate
- estimate_id, environment_ref;
- recent_change_points, hazard_rate;
- expected_uncertainty, unexpected_uncertainty;
- regime_hypotheses, posterior_weights;
- detection_latency, false_alarm_rate.

### 5.8 RiskAssessment
- risk_id, decision_or_action_ref;
- hazard, exposure, affected_parties;
- outcome_distribution_or_scenarios;
- severity_scale, probability_basis;
- uncertainty_of_the_risk_estimate_itself;
- reversibility, tail_risk, correlated_failure;
- assumptions, model_refs, assessor.

### 5.9 DecisionRule
- rule_id, context_class, risk_tolerance_ref;
- criterion (expected utility, minimax, minimax regret, CVaR, info-gap, satisficing, precautionary restraint);
- rationale, distributional_assumptions;
- saturation_and_ruin_constraints;
- fallback_and_stop_conditions;
- authorized_by, review_date.

### 5.10 ValueOfInformation
- voi_id, decision_ref, candidate_information_source;
- expected_information_gain, cost, delay;
- probability_that_information_changes_decision;
- opportunity_cost, risk_of_waiting;
- recommendation (act now, gather, defer, refuse).

### 5.11 ActionUnderUncertainty
- action_id, decision_ref, chosen_option;
- reversibility_class, commitment_level;
- safeguards (staged rollout, canary, kill switch, escrow);
- monitoring_plan, expected_signals_of_error;
- rollback_procedure, rollback_cost;
- actual_outcome, deviation, lesson_ref.

### 5.12 AlarmDesign
- alarm_id, monitored_variable, threshold;
- base_rate, sensitivity, false_positive_rate, false_negative_rate;
- operator_capacity, expected_alarm_load;
- escalation_path, suppression_rules;
- trust_calibration_evidence, review_date.

### 5.13 UncertaintyCommunication
- message_id, audience, decision_context;
- core_estimate_or_range, stated_uncertainty;
- format (natural frequency, probability, verbal label, visual, scenario);
- comprehension_check, misinterpretation_risk;
- what_is_not_known, what_would_change_the_estimate;
- provenance, correction_history.

### 5.14 EpistemicRiskRegister
- entry_id, source_of_risk (false belief, missing knowledge, stale model, overconfidence, undetected regime change, communication failure);
- affected_decisions, severity, reversibility;
- detection_method, current_status;
- mitigation, residual_risk, owner;
- review_date, closure_evidence.

### 5.15 RestraintDecision
- restraint_id, decision_ref, reason (insufficient evidence, unacceptable tail risk, unresolved value conflict, irreversible harm);
- scope_and_duration, alternative_actions_permitted;
- conditions_for_resumption, review_authority;
- cost_of_restraint, who_bears_it;
- review_date, termination_rule.

### 5.16 UncertaintyAudit
- audit_id, period, decisions_reviewed;
- calibration_accuracy, surprise_incidents;
- near_misses, alarm_performance;
- corrective_actions, unresolved_items;
- independent_reviewer, publication_state.

## 6. End-to-end algorithmic architecture

The system maintains six coupled but separately inspectable layers:

A. **Detection layer:** signals that uncertainty exists — latency, error, conflict, surprise, hesitation, social cue, sensor anomaly.
B. **Typing layer:** what kind of uncertainty it is, and whether it is expected or signals a regime change.
C. **Representation and calibration layer:** how it is expressed, within which reference class, and how well that expression has scored historically.
D. **Ignorance layer:** what is not represented, what structural search has been done, and what residual risk remains unquantified.
E. **Decision layer:** risk-sensitive rules, reversibility, value of information and restraint.
F. **Communication and audit layer:** what was told to whom, in which format, with what comprehension, and what later happened.

The layers exchange explicit records. The detection layer may not be overridden by a confident narrative. The typing layer may not collapse deep uncertainty into a single number. The calibration layer may not lend its authority to a different reference class. The ignorance layer may not be declared complete. The decision layer may not use a risk tolerance that was never authorized. The communication layer may not strip uncertainty to make a message persuasive.

The process is recurrent. An action changes the environment and therefore the uncertainty. A failed prediction raises volatility and forces re-typing. A communication failure creates false confidence downstream, which returns as a new epistemic risk. An audit can invalidate a calibration profile and force decisions to be revisited. Revisions preserve the prior state and the reason for change.

## 7. Algorithm 1 — Detect that uncertainty is present

**Input:** current belief, decision requirement, internal and external signals.  **Output:** UncertaintySignal or explicit “no detected uncertainty” with its basis.

1. Monitor signals: prediction error, response conflict, latency increase, repeated checking, sensory ambiguity, conflicting sources, out-of-distribution input, social hesitation.
2. Distinguish absence of a signal from absence of monitoring; an unmonitored channel cannot report uncertainty.
3. Check whether the signal is about the world, about the model, about the measurement or about the task instruction.
4. Consider non-epistemic causes: fatigue, time pressure, motivation, confusion about the goal, coercion.
5. Record the alternative explanations alongside the epistemic one.
6. Do not infer uncertainty from politeness, hedging style or verbosity alone.
7. Record the signal with time, context and reliability.
8. If no signal is detected, record the monitoring coverage; silence is not evidence of certainty.

**Failure branches:** uncertainty invisible because nothing monitors it; hesitation misread as epistemic doubt when it is fatigue.  **Recovery:** add monitoring, run a probe, and widen the record to include non-epistemic causes.

## 8. Algorithm 2 — Classify the type of uncertainty

**Input:** UncertaintySignal, model structure, measurement chain, context history.  **Output:** UncertaintyType with scope and rationale.

1. Separate variability that will persist under repeated sampling (aleatory) from lack of knowledge that could be reduced (epistemic).
2. Separate uncertainty about parameter values from uncertainty about model structure.
3. Separate measurement noise from inferential and generalization uncertainty.
4. Distinguish expected uncertainty in a stable regime from unexpected uncertainty that suggests a regime change.
5. Detect ambiguity: probabilities unknown, contested or dependent on unavailable models.
6. Detect deep uncertainty: outcomes, models or values not enumerable in advance.
7. Detect linguistic uncertainty: vague predicates, context-dependent terms, unresolved reference.
8. Record the scope and reference class in which the classification holds.
9. If several types coexist, record the mixture rather than choosing one.

**Failure branches:** all uncertainty labelled “epistemic” so it seems reducible; deep uncertainty disguised as a probability.  **Recovery:** re-type with explicit criteria, and record the unresolved mixture.

## 9. Algorithm 3 — Choose a representation that fits the type

**Input:** UncertaintyType, decision requirement, audience, computational limits.  **Output:** UncertaintyRepresentation with validity conditions.

1. Use a point probability only when a reference class and scoring history exist.
2. Use intervals or distributions when central tendency hides decision-relevant spread.
3. Use sets or scenario lists when the outcome space is not enumerable.
4. Use qualitative labels only with an explicit mapping to ranges, and record that mapping.
5. Preserve the difference between “no estimate” and “estimate near zero.”
6. Record precision loss introduced by compression or summarization.
7. State validity conditions and expiry; a representation is not valid forever.
8. Match representation to the decision: a threshold decision may need only a bound, not a full distribution.
9. Record alternatives considered and why they were rejected.

**Failure branches:** false precision; qualitative label treated as probability; distribution invented to satisfy a format.  **Recovery:** downgrade to a weaker representation, restore the range, and declare the missing structure.

## 10. Algorithm 4 — Calibrate confidence and verify it

**Input:** ConfidenceRecords, outcomes, reference classes.  **Output:** CalibrationProfile with measured accuracy and limits.

1. Elicit confidence with a protocol that penalizes hedging and rewards accuracy, not agreement.
2. Score predictions with a proper rule (Brier, log score) and report the baseline.
3. Bin by stated confidence and compare with observed frequency.
4. Measure discrimination separately from calibration; a system can be calibrated overall and useless per case.
5. Identify regions of systematic over- or underconfidence.
6. Check whether calibration transfers across domains, difficulty levels and populations.
7. Detect drift; recalibrate after regime change or model update.
8. Avoid inferring calibration from a single session or a friendly audience.
9. Record sample size and confidence intervals for the calibration estimate itself.

**Failure branches:** confidence averaged over all cases hides catastrophic tails; calibration borrowed from another domain.  **Recovery:** stratify the profile, restrict its scope, and recalibrate with representative cases.

## 11. Algorithm 5 — Estimate volatility and detect regime change

**Input:** prediction history, change points, environment signals.  **Output:** VolatilityEstimate with expected/unexpected decomposition.

1. Estimate baseline noise in the current regime.
2. Detect change points and sudden increases in prediction error.
3. Separate a single outlier from a persistent shift.
4. Update the hazard rate for regime change rather than assuming stationarity.
5. Raise exploration and verification when unexpected uncertainty is high.
6. Avoid treating every surprise as a regime change; avoid treating a regime change as noise.
7. Record detection latency and false alarm history.
8. Recalibrate downstream models after a confirmed change.
9. Preserve competing regime hypotheses instead of collapsing early.

**Failure branches:** stale model applied to a changed world; thrashing between regimes on noise.  **Recovery:** reinstate the previous regime hypothesis, add hysteresis, and require independent confirmation.

## 12. Algorithm 6 — Map ignorance, including structural blind spots

**Input:** domain, prior inquiries, expert elicitation, adversarial review.  **Output:** IgnoranceMap with explicit residual statement.

1. Distinguish known unknowns (recognized gaps) from suspected gaps and from unrepresented blind spots.
2. Use structured methods: red teams, boundary analysis, “what would have to be true”, failure pre-mortems, cross-domain analogy, expert dissent.
3. Ask what evidence would be impossible to obtain under current instruments.
4. Identify which populations, settings, time horizons and failure modes are systematically absent from the data.
5. Record what the map cannot contain: unknown unknowns are not enumerable by definition.
6. State residual unrepresented risk explicitly instead of implying completeness.
7. Rate confidence in the map's completeness and its basis.
8. Set a review date and triggers for re-mapping.
9. Do not treat a completed map as proof that nothing is missing.

**Failure branches:** ignorance map treated as complete inventory; blind spots hidden behind a long list of known gaps.  **Recovery:** add adversarial methods, state the residual, and re-map after structural change.

## 13. Algorithm 7 — Estimate risk, including uncertainty about the estimate

**Input:** decision context, hazard, exposure, outcome models.  **Output:** RiskAssessment with second-order uncertainty.

1. Identify hazard, exposure, affected parties and the time horizon.
2. Choose a severity scale and state its basis; ordinal scales are not arithmetic.
3. Estimate probability from data, models or structured judgement, and label the basis.
4. Estimate the uncertainty of the risk estimate itself; a risk number without error bars is a claim of precision.
5. Identify tail outcomes, not only central tendency.
6. Check for correlated failure: safeguards that share a cause fail together.
7. Identify reversibility and who bears the residual risk.
8. Record assumptions and model dependencies.
9. Refuse to aggregate across incommensurable harms into a single score unless the aggregation rule is authorized.

**Failure branches:** expected value hides ruin; risk matrix compresses distinct dimensions.  **Recovery:** report the tail separately, use scenario or worst-case analysis, and escalate the aggregation decision.

## 14. Algorithm 8 — Select a risk-sensitive decision rule

**Input:** RiskAssessment, risk tolerance, reversibility, value conflicts.  **Output:** DecisionRule with rationale and authority.

1. Match the rule to the decision structure: expected utility for repeatable low-stakes choices, worst-case or minimax regret where tails dominate.
2. Use CVaR or similar tail measures where the mean is misleading.
3. Use info-gap or robust decision making when the model family is contested.
4. Use satisficing when search costs exceed the value of further optimization.
5. Use precautionary restraint where harm is serious, irreversible and scientifically plausible, and record the burden of proof.
6. Prohibit rules that can bankrupt the system: ruin and saturation constraints override expected gain.
7. Record distributional assumptions and their sensitivity.
8. Obtain authorization for the risk tolerance; an agent may not set its own acceptable harm level.
9. Record the rule's known failure conditions.

**Failure branches:** expected-value rule applied to ruinous tails; precaution applied selectively to favored risks.  **Recovery:** switch rule class, add a tail constraint, or escalate to the authorizing body.

## 15. Algorithm 9 — Compute the value of information and decide whether to wait

**Input:** decision, candidate evidence, cost of delay.  **Output:** ValueOfInformation and a recommendation.

1. Estimate the probability that the information would change the decision.
2. Estimate the expected gain from the changed decision.
3. Estimate the cost of obtaining the information and the cost of delay.
4. Account for the risk created by waiting.
5. Check whether the information can arrive in time to matter.
6. Prefer tests that discriminate between the options actually under consideration.
7. Avoid information gathering that cannot affect the decision.
8. Record the stopping rule and re-evaluate if conditions change.
9. Do not use “more research needed” as an indefinite substitute for a decision.

**Failure branches:** infinite information gathering; premature action when a cheap discriminating test exists.  **Recovery:** set a decision deadline, tighten the question, or run the minimal discriminating test.

## 16. Algorithm 10 — Act under uncertainty with reversibility and safeguards

**Input:** DecisionRule, chosen option, RiskAssessment.  **Output:** ActionUnderUncertainty with monitoring and rollback.

1. Classify the action by reversibility and commitment level.
2. Prefer reversible steps that preserve options when uncertainty is high.
3. Stage the action: pilot, canary, limited exposure, escrow.
4. Define in advance the signals that indicate the action is wrong.
5. Define the rollback procedure and its cost before acting.
6. Keep a kill switch available and test it.
7. Do not let sunk cost or public commitment prevent reversal.
8. Record the actual outcome and the deviation from expectation.
9. Feed the deviation into calibration and volatility updates.

**Failure branches:** irreversible commitment under deep uncertainty; rollback exists on paper only.  **Recovery:** reduce exposure, test the rollback, and restore optionality.

## 17. Algorithm 11 — Design alarms and thresholds that do not destroy trust

**Input:** monitored variables, base rates, operator capacity.  **Output:** AlarmDesign with measured performance.

1. Estimate the base rate of the event before choosing a threshold.
2. Compute sensitivity, false positive and false negative rates at the threshold.
3. Account for operator capacity and alarm load; too many alarms produce ignoring.
4. Prefer graded escalation over binary alarms where partial evidence exists.
5. Design suppression and deduplication to avoid alarm storms.
6. Record which alarms were actionable and which were noise.
7. Measure trust calibration: does reliance match reliability?
8. Re-tune after regime change; base rates move.
9. Do not lower a threshold to demonstrate vigilance.

**Failure branches:** alarm fatigue; missed rare event because the threshold optimized for quiet.  **Recovery:** re-derive the threshold from costs, restore graded escalation, and re-measure.

## 18. Algorithm 12 — Communicate uncertainty without manufacturing false confidence

**Input:** estimate, uncertainty, audience, decision.  **Output:** UncertaintyCommunication with comprehension check.

1. Decide what the audience needs: a single number, a range, a scenario, or a decision rule.
2. Prefer natural frequencies with a consistent denominator where numeracy is limited.
3. State the reference class and the time horizon explicitly.
4. State what is not known and what would change the estimate.
5. Avoid verbal probability labels without a numeric anchor.
6. Avoid false precision and avoid false vagueness.
7. Check comprehension with a question, not with agreement.
8. Record foreseeable misinterpretations and correct them proactively.
9. Do not use uncertainty as a rhetorical shield or as false reassurance.

**Failure branches:** “probably” interpreted as 90% by the sender and 60% by the receiver; range omitted to seem decisive.  **Recovery:** restate with frequencies, add the range, and verify comprehension.

## 19. Algorithm 13 — Calibrate trust in automated and human sources

**Input:** reliance behavior, source reliability history, task stakes.  **Output:** trust calibration decision.

1. Separate trust as an attitude from reliance as behavior.
2. Measure whether reliance tracks actual reliability across conditions.
3. Detect over-reliance: accepting output without checking when checking is feasible.
4. Detect under-reliance: ignoring a reliable source.
5. Account for automation bias, authority bias and social pressure.
6. Provide explanations at the level the operator can use, not maximal detail.
7. Require independent verification for consequential outputs.
8. Recalibrate after failures; a single failure may be informative or may be noise.
9. Record reliance decisions for audit.

**Failure branches:** trust inferred from satisfaction; checklists that create the appearance of verification.  **Recovery:** measure reliance against ground truth, add independent checks, and retrain.

## 20. Algorithm 14 — Decide when restraint is the correct action

**Input:** RiskAssessment, DecisionRule, unresolved value conflict.  **Output:** RestraintDecision with scope and resumption conditions.

1. Identify whether the basis is insufficient evidence, unacceptable tail risk, unresolved value conflict or irreversible harm.
2. Define the scope and duration of restraint precisely.
3. Record which alternative actions remain permitted; restraint is not total paralysis.
4. State the conditions under which activity may resume.
5. Identify who bears the cost of restraint and whether that is acceptable.
6. Set a review authority and a termination rule.
7. Avoid indefinite restraint that becomes a hidden policy.
8. Distinguish restraint from suppression of inconvenient inquiry.
9. Record the decision and its review date.

**Failure branches:** permanent moratorium labelled temporary; restraint used to avoid accountability.  **Recovery:** narrow the restraint, set a review date, and reopen the decision.

## 21. Algorithm 15 — Detect and correct overconfidence and underconfidence

**Input:** CalibrationProfile, decision outcomes, feedback.  **Output:** correction with evidence.

1. Identify the region and direction of miscalibration from scored history.
2. Check whether the miscalibration is domain-specific or global.
3. Check for selection effects: only confident predictions may have been recorded.
4. Prefer structural remedies (better evidence, explicit ranges, adversarial review) over blanket confidence penalties.
5. Warn against the “unskilled and unaware” inference when the data can be explained by noise and regression artifacts.
6. Distinguish overconfidence in the estimate from overprecision in the interval.
7. Apply corrections and re-measure; a correction is a hypothesis, not a fix.
8. Record residual miscalibration after correction.
9. Do not punish well-calibrated low confidence merely because it looks indecisive.

**Failure branches:** blanket “confidence discount” that destroys valid information; underconfidence hidden as humility.  **Recovery:** re-stratify, restore the valid confidence, and re-score.

## 22. Algorithm 16 — Detect epistemic risk created by transmission

**Input:** communications, downstream decisions, provenance.  **Output:** EpistemicRiskRegister entries with mitigation.

1. Track where an estimate travels and how it is transformed.
2. Detect loss of scope, reference class, error bars and caveats.
3. Detect upgrading: “associated with” becoming “causes”, “may” becoming “will”.
4. Detect synthetic certainty created by repetition across channels.
5. Detect citations that no longer support the claim they are attached to.
6. Trace downstream decisions that depend on the transmitted claim.
7. Correct the record and notify dependent users.
8. Record who was affected and what remedy is available.
9. Do not silently revise a message that has already been acted upon.

**Failure branches:** caveats stripped by summaries; repeated claim becomes “established” by echo.  **Recovery:** reissue with scope and error bars, mark the earlier version, and correct dependents.

## 23. Algorithm 17 — Audit uncertainty handling after the fact

**Input:** decision log, outcomes, calibration data, incidents.  **Output:** UncertaintyAudit with corrective actions.

1. Compare stated uncertainty with realized outcomes.
2. Identify surprises and near misses, not only failures.
3. Check whether alarms, thresholds and decision rules performed as designed.
4. Check whether restraint decisions were reviewed on schedule.
5. Check whether communication produced the intended comprehension.
6. Attribute error to detection, typing, representation, calibration, decision or transmission.
7. Record corrective actions with owners and dates.
8. Preserve the audit independently of the unit being audited.
9. Publish or retain the audit according to governance.

**Failure branches:** audit becomes blame allocation; corrective actions never closed.  **Recovery:** separate learning from sanction, and track closure evidence.

## 24. Algorithm 18 — Update the uncertainty architecture itself

**Input:** audits, new methods, model changes, incidents.  **Output:** versioned update with traceability.

1. Identify which layer failed: detection, typing, representation, calibration, ignorance mapping, decision, communication.
2. Prefer the smallest change that addresses the failure.
3. Check that the change does not create new blind spots or new false confidence.
4. Re-run calibration and acceptance tests after the change.
5. Version the architecture and record the reason.
6. Notify dependent systems and users of behaviour changes.
7. Keep the previous version available for rollback.
8. Do not use an incident as a mandate for unbounded redesign.
9. Record unresolved problems that the change does not address.

**Failure branches:** architecture churn after every surprise; stale architecture defended after repeated failure.  **Recovery:** restore the last known-good version, re-scope the change, and re-test.

## 25. Integrated pseudocode

```text
FUNCTION UNCERTAINTY_CYCLE(belief, decision_requirement, context):
    signal = DETECT_UNCERTAINTY(belief, context)
    IF signal IS ABSENT:
        LOG_MONITORING_COVERAGE(context)
        RETURN NO_DETECTED_UNCERTAINTY(belief)

    type = CLASSIFY_UNCERTAINTY(signal, belief, context)
    volatility = ESTIMATE_VOLATILITY(belief.history, context)

    IF volatility.regime_change_suspected:
        type = RE_TYPE_AS_UNEXPECTED(type, volatility)

    representation = CHOOSE_REPRESENTATION(type, decision_requirement)
    calibration = RETRIEVE_OR_MEASURE_CALIBRATION(representation, context)

    IF calibration.scope_does_not_cover(context):
        representation = DOWNGRADE_TO_VALID_FORM(representation)

    ignorance = MAP_IGNORANCE(context, methods=adversarial_set)

    risk = ESTIMATE_RISK(decision_requirement, representation, ignorance)
    rule = SELECT_RISK_SENSITIVE_RULE(risk, authorized_tolerance)

    IF rule.violates_ruin_or_saturation_constraint:
        RETURN RESTRAINT_DECISION(rule, reason=RUIN_CONSTRAINT)

    voi = ESTIMATE_VALUE_OF_INFORMATION(risk, candidate_evidence)

    IF voi.exceeds(threshold) AND voi.feasible_before(deadline):
        evidence = GATHER_DISCRIMINATING_EVIDENCE(voi)
        RETURN UNCERTAINTY_CYCLE(UPDATE_BELIEF(belief, evidence), decision_requirement, context)

    action = EXECUTE_WITH_SAFEGUARDS(rule, risk, reversibility_class)

    MONITOR(action, expected_signals_of_error)
    IF action.signals_indicate_error:
        TRIGGER_ROLLBACK(action)
        UPDATE_CALIBRATION_AND_VOLATILITY(action.deviation)

    message = COMMUNICATE_UNCERTAINTY(representation, audience, decision)
    VERIFY_COMPREHENSION(message)

    IF transmission_risk_detected(message):
        REGISTER_EPISTEMIC_RISK(message)
        ISSUE_CORRECTION_IF_NEEDED(message)

    RETURN UncertaintyOutcome(
        type, representation, calibration, ignorance, risk, rule,
        action, message, residual_ignorance=ignorance.residual_statement
    )
```

The pseudocode is a contract sketch, not an implementation. Each function must preserve its evidence record and failure branches. A shortcut that replaces types with one number, or skips calibration, ignorance mapping or transmission tracking, does not implement this algorithm.

## 26. Scientific-to-engineering translation rules

1. Translate the functional relation supported by the study, not the anatomical label or the species-specific medium.
2. Record species, age, expertise, task, incentive and response measure before comparing uncertainty behaviour.
3. Separate behavioral evidence from neural and physiological correlates and from computational interpretation.
4. Use operational criteria for animal uncertainty monitoring: choice, decline option, latency, generalization to new tasks; do not infer human metacognition from a single hesitation.
5. Treat confidence reports as data with a measurement model, not as direct readouts of internal probability.
6. Do not infer calibration from a confidence signal; calibration requires scored outcomes.
7. Use intervention studies to constrain causal claims only within their scope.
8. Keep competing models of risk attitude (expected utility, prospect theory, risk-sensitive foraging) when evidence is compatible with more than one; specify discriminating predictions.
9. Do not infer a unique algorithm from a brain region or a single correlate.
10. Treat computational uncertainty methods (ensembles, conformal prediction, Bayesian approximations) as engineering tools with stated assumptions, not as discovered brain algorithms.
11. Do not import the Dunning–Kruger interpretation without checking the statistical artifacts that can produce the same pattern.
12. Do not use a risk matrix as a measurement; it is an ordering device with known distortions.
13. Benchmark calibration is not calibration in deployment; distribution shift must be tested.
14. Deep uncertainty is not reducible to a probability by assigning one.
15. Functional implementation is not presented as proof of consciousness or biological equivalence.

## 27. Research programmes and experimental designs

### EXP-107-01 — Uncertainty signal detection
Compare human, animal and machine detectors on the same ambiguous task. Measure detection rate, false detection and latency.

### EXP-107-02 — Type classification accuracy
Present aleatory, epistemic, model, measurement, linguistic and deep uncertainty cases. Measure classification agreement and the effect on downstream decisions.

### EXP-107-03 — Representation fit
Compare point, interval, distributional, set-valued and qualitative representations on decisions with different structures. Measure decision quality and misinterpretation.

### EXP-107-04 — Calibration under feedback
Vary feedback frequency, incentives and reference classes. Measure calibration curve stability and transfer.

### EXP-107-05 — Volatility and regime change
Introduce change points with varying magnitudes. Measure detection latency, false alarms and recovery of performance.

### EXP-107-06 — Ignorance mapping methods
Compare expert elicitation, red teams, pre-mortems and boundary analysis on their ability to surface blind spots.

### EXP-107-07 — Risk estimate second-order uncertainty
Vary whether error bars on risk estimates are shown. Measure overconfidence and decision change.

### EXP-107-08 — Decision rule sensitivity
Apply expected utility, minimax, minimax regret, CVaR and info-gap to the same scenario set. Measure regret, ruin frequency and robustness.

### EXP-107-09 — Value of information
Compare acting immediately, running a discriminating test, and gathering non-discriminating data. Measure net benefit and delay cost.

### EXP-107-10 — Reversibility and safeguards
Compare irreversible rollout with staged rollout and canary deployment. Measure harm, recovery time and option value.

### EXP-107-11 — Alarm design and trust
Vary base rate, threshold and alarm load. Measure detection, false alarm rate, operator reliance and alarm fatigue.

### EXP-107-12 — Uncertainty communication formats
Compare natural frequencies, percentages, verbal labels and visualizations across audiences. Measure comprehension, decision quality and recall.

### EXP-107-13 — Trust calibration in automation
Vary source reliability and explanation depth. Measure reliance, over-reliance and detection of errors.

### EXP-107-14 — Animal uncertainty monitoring
Apply decline-option and betting paradigms across species. Test whether behaviour generalizes to novel tasks and whether it tracks accuracy rather than reward alone.

### EXP-107-15 — Deep uncertainty practice
Present scenarios with non-enumerable outcomes. Compare probability assignment, scenario planning, robust decision making and precautionary restraint.

## 28. Metrics

- uncertainty detection rate, latency and false detection rate;
- type-classification accuracy by class;
- representation fit and misinterpretation rate;
- calibration error by bin, region and reference class;
- discrimination (resolution, AUC) separate from calibration;
- volatility detection latency and false-alarm rate;
- ignorance-map coverage of subsequently discovered gaps;
- risk-estimate accuracy, including tail outcomes;
- decision regret, ruin frequency and worst-case loss;
- value-of-information realization rate;
- rollback success rate and rollback cost;
- alarm precision, recall and operator reliance;
- communication comprehension and decision-consistency;
- trust calibration error;
- epistemic-risk entries detected downstream;
- audit closure rate.

No aggregate score may hide a critical failure. Report per domain, per risk class, per population and per tail. A high average that conceals a ruinous tail or a systematically harmed group is a failed implementation.

## 29. Invariants

1. Absence of a detected signal is not evidence of certainty.
2. Uncertainty has a type, a scope and a reference class.
3. Aleatory and epistemic uncertainty are not merged without a stated reason.
4. Expected and unexpected uncertainty are distinguished.
5. Parameter and model uncertainty are distinguished.
6. Measurement and inferential uncertainty are distinguished.
7. Deep uncertainty is not converted into a probability merely by assigning one.
8. A representation carries its validity conditions and expiry.
9. False precision is prohibited.
10. False vagueness is also a distortion.
11. “No estimate” is not represented as zero.
12. Confidence is scored, not asserted.
13. Calibration is reported with its reference class.
14. Calibration is not transferred silently to another domain.
15. Discrimination is reported separately from calibration.
16. The calibration estimate reports its own sample size and uncertainty.
17. Volatility is estimated; stationarity is not assumed by default.
18. A regime change is not dismissed as noise, and noise is not escalated as a regime change without evidence.
19. Ignorance maps state their residual unrepresented risk.
20. An ignorance map is never declared complete.
21. Blind spots are sought structurally, not only by listing known gaps.
22. A risk assessment states the uncertainty of the risk estimate itself.
23. Tail outcomes are reported separately from central tendency.
24. Correlated failure of safeguards is assessed.
25. Expected value does not override ruin and saturation constraints.
26. The risk tolerance is authorized, not self-assigned.
27. The decision rule has a stated rationale and known failure conditions.
28. Value of information accounts for the cost and risk of waiting.
29. “More research needed” is not an indefinite substitute for a decision.
30. Reversibility is preferred when uncertainty is high and stakes are not trivial.
31. Rollback procedures are tested, not merely documented.
32. Alarm thresholds are derived from base rates and costs.
33. Alarm load is a design constraint, not an afterthought.
34. Trust is measured as reliance against reliability, not as satisfaction.
35. Consequential automated output receives independent verification where feasible.
36. Uncertainty communication includes what is not known.
37. Comprehension is checked by a question, not by agreement.
38. Verbal probability labels carry a numeric anchor or are not used quantitatively.
39. Transmission that strips scope or error bars is registered as epistemic risk.
40. Restraint has a scope, a duration, a review authority and resumption conditions.
41. Restraint is not used to suppress inconvenient inquiry.
42. Audits are independent of the unit being audited.
43. Corrective actions are tracked to closure.
44. Architecture updates are versioned with rollback available.
45. A correlate of uncertainty is not treated as a calibrated probability.
46. Benchmark calibration is not assumed under distribution shift.
47. Animal uncertainty claims use operational criteria and ecological controls.
48. Functional implementation is not presented as proof of consciousness or biological equivalence.

## 30. Acceptance scenarios

- **AC-107-01:** no uncertainty signal is detected; the system records monitoring coverage instead of declaring certainty.
- **AC-107-02:** hesitation is observed; the system checks fatigue and task confusion before concluding epistemic doubt.
- **AC-107-03:** all uncertainty is labelled reducible; the system re-types deep uncertainty separately.
- **AC-107-04:** a precise probability is requested for a non-enumerable outcome; the system returns a range or scenario set.
- **AC-107-05:** a confidence score was calibrated on easy cases; the system refuses to apply it to hard cases without re-measurement.
- **AC-107-06:** the model is well calibrated overall but useless per case; the system reports discrimination separately.
- **AC-107-07:** a regime change occurs; the system raises expected-volatility estimates and exploration.
- **AC-107-08:** a single outlier appears; the system does not declare a regime change.
- **AC-107-09:** an ignorance map is presented as complete; the system adds a residual-risk statement.
- **AC-107-10:** a risk number is given without error bars; the system marks it as a point claim and requests second-order uncertainty.
- **AC-107-11:** expected value favors an action that risks ruin; the system applies the ruin constraint and refuses.
- **AC-107-12:** a cheap discriminating test could change the decision; the system runs it instead of acting.
- **AC-107-13:** waiting is costlier than acting; the system acts with safeguards.
- **AC-107-14:** an action is irreversible; the system requires staged exposure or explicit authorization.
- **AC-107-15:** a rollback plan exists only on paper; the system tests it before commitment.
- **AC-107-16:** alarm volume rises; the system deduplicates and grades escalation.
- **AC-107-17:** a reliable source is ignored; the system detects under-reliance.
- **AC-107-18:** an unreliable source is followed; the system detects over-reliance and adds verification.
- **AC-107-19:** “probably” is used without a number; the system requests or supplies a numeric anchor.
- **AC-107-20:** a range is stripped in a summary; the system registers transmission risk and corrects dependents.
- **AC-107-21:** restraint has no review date; the system requires scope, duration and resumption conditions.
- **AC-107-22:** an audit is conducted by the unit being audited; the system requires independence.
- **AC-107-23:** a brain correlate of confidence is used as if it were a probability; the system marks it as a correlate.
- **AC-107-24:** a deep-learning ensemble is described as “the brain's uncertainty algorithm”; the system marks it as an engineering tool.

## 31. Failure taxonomy and recovery

- **FT-107-01. Certainty by silence.** No monitoring, no signal, no doubt. Recovery: add monitoring and record coverage.
- **FT-107-02. Type collapse.** All uncertainty treated as one kind. Recovery: re-type with explicit criteria and preserve mixtures.
- **FT-107-03. False precision.** A point estimate for a non-enumerable outcome. Recovery: downgrade representation and restore the range.
- **FT-107-04. Calibration borrowing.** A profile from one domain applied to another. Recovery: re-measure in the target reference class.
- **FT-107-05. Tail blindness.** Mean or expected value hides ruin. Recovery: add CVaR, worst-case or ruin constraints.
- **FT-107-06. Risk-matrix arithmetic.** Ordinal labels multiplied as numbers. Recovery: separate dimensions and use a stated ordering rule.
- **FT-107-07. Alarm fatigue.** Too many low-value alarms. Recovery: re-derive thresholds, deduplicate and grade.
- **FT-107-08. Over-reliance.** Automation output accepted without feasible checking. Recovery: add independent verification and recalibrate trust.
- **FT-107-09. Under-reliance.** Reliable source ignored. Recovery: measure reliance, reduce friction, retrain.
- **FT-107-10. Caveat erosion.** Scope and error bars lost in transmission. Recovery: reissue with scope, correct dependents.
- **FT-107-11. Perpetual research.** Delay disguised as diligence. Recovery: set a deadline and a minimal discriminating test.
- **FT-107-12. Restraint as avoidance.** Moratorium without review. Recovery: define scope, duration and resumption conditions.
- **FT-107-13. Ignorance-map completeness claim.** Blind spots hidden behind a long list. Recovery: add adversarial methods and a residual statement.
- **FT-107-14. Pathology inference.** Overconfidence diagnosed from noisy data or artifacts. Recovery: re-analyse with selection and regression controls before intervening.

## 32. Implementation architecture for conventional computers

A minimal implementation can use:
- append-only stores for signals, types, representations, confidence records and risk assessments;
- a calibration service that scores predictions with proper rules and reports bins, sample size and discrimination;
- a reference-class registry that prevents silent transfer of calibration;
- a volatility monitor with change-point detection and hysteresis;
- an ignorance-map service with adversarial methods and a mandatory residual-risk field;
- a risk engine that separates central and tail estimates and refuses unauthorized aggregation;
- a decision-rule library with explicit assumptions and ruin constraints;
- a value-of-information calculator tied to the actual decision options;
- an action executor with staged rollout, kill switch and tested rollback;
- an alarm manager with base-rate-aware thresholds and load limits;
- a communication formatter with comprehension checks;
- a transmission tracker linking claims to downstream decisions;
- an audit interface showing stated uncertainty, realized outcomes and corrective actions.

A language model may draft risk summaries, scenarios, explanations and communications. It must not be the sole authority for calibration, risk acceptance, authorization of restraint or the validity of a rollback. Consequential transitions require measured evidence and deterministic checks.

## 33. Resource and runtime considerations

1. Separate raw signals and outcomes from compact summaries; summaries must not replace the record.
2. Store large simulation and scenario sets by immutable reference and hash.
3. Bound calibration bins; retain decision-relevant resolution rather than unbounded granularity.
4. Cache volatility models but invalidate on regime change.
5. Prioritize cheap discriminating evidence over expensive confirmatory data.
6. Support offline operation and delayed synchronization; uncertainty records must survive partition.
7. Resolve conflicting risk assessments by versioned review, not by averaging.
8. Measure compute cost, latency, operator load and decision quality together.
9. Degrade gracefully: when calibration data or monitoring is unavailable, state which claims become unsupported.
10. Do not optimize for confident-looking output at the expense of calibration.

## 34. Ethics, safety and limits

Uncertainty handling distributes risk, and risk is rarely distributed evenly. The system must:

- state who bears the residual risk of each decision;
- refuse to hide a known tail risk behind an average;
- avoid using uncertainty as an excuse to shift harm to those who did not consent;
- avoid using false certainty to override dissent;
- avoid using permanent “provisional” status to avoid accountability;
- provide accessible uncertainty information to affected parties;
- respect precautionary obligations where harm is serious, irreversible and plausible, without treating precaution as a universal veto;
- protect whistleblowers and independent auditors;
- not deploy alarm systems that desensitize operators to genuine danger;
- not present an engineering heuristic as a discovered law of mind;
- not use “unknown unknowns” to justify either paralysis or unaccountable action.

A successful uncertainty architecture makes the limits of knowledge visible without making decision impossible.

## 35. Scientific basis and interpretive limits

### 35.1. Принцип переноса: алгоритм, а не среда

Переносится функциональное отношение: как система обнаруживает, что знает недостаточно, как различает виды неопределённости, как выражает её, как проверяет выражение по исходам и как ограничивает действие. Не переносятся нейроны, медиаторы, анатомические метки и видовые особенности. Нейронный коррелят уверенности не является откалиброванной вероятностью; он лишь ограничивает пространство гипотез о возможной операции.

Правила:
1. Описывать механизм через вход, операцию, выход, условие отказа и проверяемый результат.
2. Указывать вид, возраст, опыт, задачу, мотивацию и измеряемый показатель.
3. Отделять поведение от физиологии и от вычислительной интерпретации.
4. Сохранять конкурирующие модели, если данные совместимы с несколькими.
5. Не выводить человеческую калибровку из одного коррелята.

### 35.2. Уровни анализа

Материал охватывает: вычислительный уровень (байесовский вывод, теории обнаружения сигнала, теория полезности и риска), когнитивный (метапамять, чувство знания, калибровка уверенности), нейронный (дофамин, норадреналин, островковая доля, поясная кора, гиппокампальная новизна), физиологический (зрачок, arousal, вегетативные реакции), поведенческий и сравнительный (отказ от ответа у животных, риск-чувствительный фураж), уровень развития (риск у детей и подростков), социальный и организационный (доверие к автоматизации, аварийные сигналы, коммуникация неопределённости) и машинный (калибровка нейросетей, ансамбли, конформные предсказания, CVaR). Уровни не смешиваются.

### 35.3. Внешние признаки неопределённости и их алгоритмическая расшифровка

| Внешний признак | Альтернативные объяснения | Алгоритмический принцип |
|---|---|---|
| Увеличение времени ответа перед выбором | Усталость, моторная задержка, сложность стимула | Накопление свидетельств до порога; латентность как индикатор нехватки данных |
| Отказ от ответа при наличии опции «не знаю» | Низкая мотивация, избегание наказания | Мониторинг собственной точности; отказ как сигнал, а не как ошибка |
| Проверка одного и того же повторно | Тревожность, навязчивость | Обнаружение конфликта и низкой уверенности; проверка как действие при риске |
| «Кончик языка»: знание есть, извлечение не удаётся | Случайная подсказка | Разделение доступности содержания и доступности извлечения |
| Хеджирующие слова без числа | Вежливость, стиль, давление | Разрыв между внутренней оценкой и выражением; требование числовой привязки |
| Ставка или пари на собственный ответ | Азарт, демонстрация | Готовность рисковать ресурсом как косвенная мера уверенности |
| Избегание ситуации с неизвестной вероятностью | Страх, опыт прошлого | Амбигуентность как отдельный параметр, отличный от риска |
| Быстрое восстановление после ошибки | Случайность, подсказка | Обнаружение изменения режима и переобучение |
| Настойчивое повторение прежнего прогноза после провала | Инерция, репутация | Недооценка неожиданной неопределённости; отсутствие переоценки волатильности |
| Тревожная реакция на редкий сигнал | Гиперчувствительность, шум | Базовая частота и цена пропуска; порог, а не «громкость» |
| Отказ действовать при неполных данных | Паралич, саботаж | Ограничение при необратимом вреде; проверка условий возобновления |
| Спокойное заявление при слабых данных | Компетентность, давление | Смещение калибровки; проверка по исходам, а не по тону |

Каждый признак недостаточен сам по себе. Алгоритм обязан исключать альтернативы и не приписывать наблюдателю человеческую мотивацию.

### 35.4. Механизмы и их нормативная опора

| Механизм (источник) | Переносимый принцип | Нормативная опора |
|---|---|---|
| Ожидаемая и неожиданная неопределённость (Yu & Dayan) | Разделение шума режима и смены режима; разные реакции | INV-4, INV-18 |
| Оценка волатильности среды (Behrens et al.) | Обновление темпа обучения при смене режима | INV-17, INV-18 |
| Адаптивное усиление и норадреналин (Aston-Jones & Cohen) | Глобальное переключение между использованием и исследованием | INV-18, INV-29 |
| Конфликт и мониторинг ошибок в поясной коре (Botvinick et al.) | Сигнал конфликта как триггер дополнительной проверки | INV-1, INV-32 |
| Островковая доля и предсказание риска (Preuschoff et al.) | Риск как отдельная величина, не сводимая к ожидаемой награде | INV-22, INV-23 |
| Уверенность решения (Kepecs et al.) | Уверенность — вычисляемая величина, но не откалиброванная вероятность | INV-12, INV-45 |
| Метапознание и метапамять (Nelson & Narens; Koriat) | Разделение объекта и метауровня; чувство знания как гипотеза | INV-12, INV-13 |
| Чувство знания и «кончик языка» (Hart; Brown & McNeill) | Различение доступности и извлечения | INV-11 |
| Мониторинг неопределённости у животных (Hampton; Smith et al.) | Операциональные критерии: отказ, ставка, перенос | INV-47 |
| Риск-чувствительный фураж (Kacelnik & Bateson; Charnov) | Зависимость выбора от дисперсии, а не только от среднего | INV-23, INV-25 |
| Соматические маркеры (Damasio) | Аффективный сигнал как вход в решение, требующий проверки | INV-25, INV-38 |
| Накопление свидетельств и скорость-точность (Ratcliff) | Порог и латентность как параметры политики | INV-29, INV-30 |
| Калибровка вероятностей (Lichtenstein et al.; Moore & Healy) | Систематические смещения и необходимость проверки по исходам | INV-12, INV-13, INV-16 |
| Теория обнаружения сигналов (Green & Swets) | Порог, чувствительность и базовая частота разделимы | INV-32, INV-33 |
| Строгие правила оценки (Brier; Gneiting & Raftery) | Оценка вероятностей по правильному счёту | INV-12, INV-16 |
| Прогнозирование и суперпрогнозисты (Tetlock; Mellers et al.) | Калибровка улучшается обучением и обратной связью | INV-12, INV-13 |
| Амбигуентность (Ellsberg; Knight) | Неизвестная вероятность — отдельный случай | INV-7, INV-20 |
| Теория перспектив (Kahneman & Tversky) | Отношение к потерям и вероятностям не линейно | INV-25, INV-27 |
| Риск матриц и искажения (Cox) | Порядковые шкалы не являются арифметикой | INV-22, INV-23 |
| CVaR и хвостовой риск (Rockafellar & Uryasev) | Ограничение хвоста вместо среднего | INV-23, INV-25 |
| Info-gap и робастные решения (Ben-Haim; Lempert) | Устойчивость к неверной модели семейства | INV-20, INV-27 |
| Байесовское усреднение моделей (Hoeting et al.) | Неопределённость структуры модели сохраняется | INV-9, INV-40 |
| Доверие к автоматизации (Lee & See; Parasuraman & Riley) | Доверие как поведение, а не удовлетворённость | INV-34, INV-35 |
| Коммуникация неопределённости (Gigerenzer et al.; Spiegelhalter) | Формат меняет понимание и решение | INV-36, INV-37, INV-38 |
| Калибровка нейросетей (Guo et al.; Ovadia et al.) | Мягкий максимум не равен вероятности; сдвиг распределения ломает калибровку | INV-12, INV-46 |
| Ансамбли и байесовские приближения (Lakshminarayanan et al.; Gal & Ghahramani) | Инженерный инструмент с явными допущениями | INV-46 |
| Конформные предсказания (Angelopoulos & Bates) | Гарантия покрытия при обменяемости данных | INV-8, INV-46 |
| Детекция выхода за распределение (Hendrycks & Gimpel) | Отдельный механизм обнаружения неизвестного режима | INV-17, INV-46 |
| Множественные сравнения и HARKing (Benjamini & Hochberg; Kerr; Gelman & Loken; Simmons et al.) | Скрытые степени свободы создают ложную уверенность | INV-16, INV-43 |
| Сильный вывод и суровость проверки (Platt; Mayo) | Уверенность ограничена суровостью пройденных тестов | INV-12, INV-16 |
| Смертность и риск разорения (Kelly) | Ограничение ставки при риске необратимой потери | INV-25, INV-26 |

### 35.5. Библиография

**Обнаружение сигналов, калибровка, метапознание**
1. Green, D. M., & Swets, J. A. (1966). *Signal Detection Theory and Psychophysics*. Wiley.
2. Lichtenstein, S., Fischhoff, B., & Phillips, L. D. (1982). Calibration of probabilities: the state of the art to 1980. In D. Kahneman, P. Slovic, & A. Tversky (Eds.), *Judgment Under Uncertainty: Heuristics and Biases* (pp. 306–334). Cambridge University Press.
3. Moore, D. A., & Healy, P. J. (2008). The trouble with overconfidence. *Psychological Review*, 115(2), 502–517. DOI: https://doi.org/10.1037/0033-295X.115.2.502.
4. Nelson, T. O., & Narens, L. (1990). Metamemory: a theoretical framework and new findings. *Psychology of Learning and Motivation*, 26, 125–173. DOI: https://doi.org/10.1016/S0079-7421(08)60053-5.
5. Hart, J. T. (1965). Memory and the memory-monitoring process. *Journal of Verbal Learning and Verbal Behavior*, 4, 103–112.
6. Brown, R., & McNeill, D. (1966). The “tip of the tongue” phenomenon. *Journal of Verbal Learning and Verbal Behavior*, 5(4), 325–337. DOI: https://doi.org/10.1016/S0022-5371(66)80040-3.
7. Koriat, A. (1993). How do we know that we know? The accessibility model of the feeling of knowing. *Psychological Review*, 100(4), 609–639. DOI: https://doi.org/10.1037/0033-295X.100.4.609.
8. Maniscalco, B., & Lau, H. (2012). A signal detection theoretic approach for estimating metacognitive sensitivity from confidence ratings. *Consciousness and Cognition*, 21(1), 422–430. DOI: https://doi.org/10.1016/j.concog.2011.12.006.
9. Fleming, S. M., & Lau, H. C. (2014). How to measure metacognition. *Frontiers in Human Neuroscience*, 8, 443. DOI: https://doi.org/10.3389/fnhum.2014.00443.
10. Brier, G. W. (1950). Verification of forecasts expressed in terms of probability. *Monthly Weather Review*, 78(1), 1–3. DOI: https://doi.org/10.1175/1520-0493(1950)078<0001:VOFEIT>2.0.CO;2.
11. Gneiting, T., & Raftery, A. E. (2007). Strictly proper scoring rules, prediction, and estimation. *Journal of the American Statistical Association*, 102(477), 359–378. DOI: https://doi.org/10.1198/016214506000001437.

**Неопределённость в мозге и поведении**
12. Yu, A. J., & Dayan, P. (2005). Uncertainty, neuromodulation, and attention. *Neuron*, 46(4), 681–692. DOI: https://doi.org/10.1016/j.neuron.2005.04.026.
13. Behrens, T. E. J., Woolrich, M. W., Walton, M. E., & Rushworth, M. F. S. (2007). Learning the value of information in an uncertain world. *Nature Neuroscience*, 10(9), 1214–1221. DOI: https://doi.org/10.1038/nn1954.
14. Aston-Jones, G., & Cohen, J. D. (2005). An integrative theory of locus coeruleus–norepinephrine function: adaptive gain and optimal performance. *Annual Review of Neuroscience*, 28, 403–450. DOI: https://doi.org/10.1146/annurev.neuro.28.061604.135709.
15. Botvinick, M. M., Braver, T. S., Barch, D. M., Carter, C. S., & Cohen, J. D. (2001). Conflict monitoring and cognitive control. *Psychological Review*, 108(3), 624–652. DOI: https://doi.org/10.1037/0033-295X.108.3.624.
16. Preuschoff, K., Bossaerts, P., & Quartz, S. R. (2006). Neural differentiation of expected reward and risk in human subcortical structures. *Neuron*, 51(3), 381–390. DOI: https://doi.org/10.1016/j.neuron.2006.06.024.
17. Kepecs, A., Uchida, N., Zariwala, H. A., & Mainen, Z. F. (2008). Neural correlates, computation and behavioural impact of decision confidence. *Nature*, 455, 227–231. DOI: https://doi.org/10.1038/nature07200.
18. Hampton, R. R. (2001). Rhesus monkeys know when they remember. *PNAS*, 98(9), 5359–5362. DOI: https://doi.org/10.1073/pnas.091462598.
19. Smith, J. D., Shields, W. E., & Washburn, D. A. (2003). The comparative psychology of uncertainty monitoring and metacognition. *Behavioral and Brain Sciences*, 26(3), 317–339. DOI: https://doi.org/10.1017/S0140525X03000086.
20. Kacelnik, A., & Bateson, M. (1996). Risky theories: the effects of variance on foraging decisions. *American Zoologist*, 36(4), 402–434. DOI: https://doi.org/10.1093/icb/36.4.402.
21. Charnov, E. L. (1976). Optimal foraging: the marginal value theorem. *Theoretical Population Biology*, 9(2), 129–136. DOI: https://doi.org/10.1016/0040-5809(76)90040-X.
22. Ratcliff, R. (1978). A theory of memory retrieval. *Psychological Review*, 85(2), 59–108. DOI: https://doi.org/10.1037/0033-295X.85.2.59.
23. Heitz, R. P. (2014). The speed–accuracy tradeoff: history, physiology, methodology, and behavior. *Frontiers in Neuroscience*, 8, 150. DOI: https://doi.org/10.3389/fnins.2014.00150.
24. Damasio, A. R. (1994). *Descartes' Error: Emotion, Reason, and the Human Brain*. Putnam.
25. Daw, N. D., O'Doherty, J. P., Dayan, P., Seymour, B., & Dolan, R. J. (2006). Cortical substrates for exploratory decisions in humans. *Nature*, 441, 876–879. DOI: https://doi.org/10.1038/nature04766.

**Риск, амбигуентность, решения**
26. Knight, F. H. (1921). *Risk, Uncertainty and Profit*. Houghton Mifflin.
27. Ellsberg, D. (1961). Risk, ambiguity, and the Savage axioms. *Quarterly Journal of Economics*, 75(4), 643–669. DOI: https://doi.org/10.2307/1884324.
28. Kahneman, D., & Tversky, A. (1979). Prospect theory: an analysis of decision under risk. *Econometrica*, 47(2), 263–291. DOI: https://doi.org/10.2307/1914185.
29. Cox, L. A. (2008). What's wrong with risk matrices? *Risk Analysis*, 28(2), 497–512. DOI: https://doi.org/10.1111/j.1539-6924.2008.01026.x.
30. Rockafellar, R. T., & Uryasev, S. (2000). Optimization of conditional value-at-risk. *Journal of Risk*, 2(3), 21–41. DOI: https://doi.org/10.21314/JOR.2000.038.
31. Ben-Haim, Y. (2006). *Info-Gap Decision Theory: Decisions Under Severe Uncertainty* (2nd ed.). Academic Press.
32. Lempert, R. J. (2002). A new decision sciences for complex systems. *PNAS*, 99(suppl. 3), 7309–7313. DOI: https://doi.org/10.1073/pnas.082081699.
33. Hoeting, J. A., Madigan, D., Raftery, A. E., & Volinsky, C. T. (1999). Bayesian model averaging: a tutorial. *Statistical Science*, 14(4), 382–401. DOI: https://doi.org/10.1214/ss/1009212519.
34. Kelly, J. L. (1956). A new interpretation of information rate. *Bell System Technical Journal*, 35(4), 917–926. DOI: https://doi.org/10.1002/j.1538-7305.1956.tb03809.x.
35. Taleb, N. N. (2007). *The Black Swan: The Impact of the Highly Improbable*. Random House.
36. Perrow, C. (1984). *Normal Accidents: Living with High-Risk Technologies*. Basic Books.
37. Leveson, N. G. (2011). *Engineering a Safer World: Systems Thinking Applied to Safety*. MIT Press.

**Доверие, аварийные сигналы, коммуникация**
38. Lee, J. D., & See, K. A. (2004). Trust in automation: designing for appropriate reliance. *Human Factors*, 46(1), 50–80. DOI: https://doi.org/10.1518/hfes.46.1.50_30392.
39. Parasuraman, R., & Riley, V. (1997). Humans and automation: use, misuse, disuse, abuse. *Human Factors*, 39(2), 230–253. DOI: https://doi.org/10.1518/001872097778543886.
40. Gigerenzer, G., Gaissmaier, W., Kurz-Milcke, E., Schwartz, L. M., & Woloshin, S. (2007). Helping doctors and patients make sense of health statistics. *Psychological Science in the Public Interest*, 8(2), 53–96. DOI: https://doi.org/10.1111/j.1539-6053.2008.00033.x.
41. Spiegelhalter, D., Pearson, M., & Short, I. (2011). Visualizing uncertainty about the future. *Science*, 333(6048), 1393–1400. DOI: https://doi.org/10.1126/science.1191181.
42. Spiegelhalter, D. (2017). Risk and uncertainty communication. *Annual Review of Statistics and Its Application*, 4, 31–60. DOI: https://doi.org/10.1146/annurev-statistics-010814-020148.
43. Tetlock, P. E. (2005). *Expert Political Judgment: How Good Is It? How Can We Know?* Princeton University Press.
44. Mellers, B., Stone, E., Murray, T., Minster, A., Rohrbaugh, N., Bishop, M., Chen, E., Baker, J., Hou, Y., Horowitz, M., Ungar, L., & Tetlock, P. (2015). Identifying and cultivating superforecasters as a method of improving probabilistic predictions. *Perspectives on Psychological Science*, 10(3), 267–281. DOI: https://doi.org/10.1177/1745691615577794.

**Надёжность выводов и скрытые степени свободы**
45. Kerr, N. L. (1998). HARKing: hypothesizing after the results are known. *Personality and Social Psychology Bulletin*, 24(2), 196–205. DOI: https://doi.org/10.1177/0146167298242006.
46. Gelman, A., & Loken, E. (2014). The statistical crisis in science. *American Scientist*, 102(6), 460. DOI: https://doi.org/10.1511/2014.111.460.
47. Benjamini, Y., & Hochberg, Y. (1995). Controlling the false discovery rate. *Journal of the Royal Statistical Society B*, 57(1), 289–300. DOI: https://doi.org/10.1111/j.2517-6161.1995.tb02031.x.
48. Simmons, J. P., Nelson, L. D., & Simonsohn, U. (2011). False-positive psychology. *Psychological Science*, 22(11), 1359–1366. DOI: https://doi.org/10.1177/0956797611417632.
49. Mayo, D. G. (2018). *Statistical Inference as Severe Testing*. Cambridge University Press.

**Машинная неопределённость и калибровка**
50. Guo, C., Pleiss, G., Sun, Y., & Weinberger, K. Q. (2017). On calibration of modern neural networks. *Proceedings of ICML*. arXiv:1706.04599.
51. Ovadia, Y., Fertig, E., Ren, J., Nado, Z., Sculley, D., Nowozin, S., Dillon, J. V., Lakshminarayanan, B., & Snoek, J. (2019). Can you trust your model's uncertainty? *NeurIPS*. arXiv:1906.02530.
52. Lakshminarayanan, B., Pritzel, A., & Blundell, C. (2017). Simple and scalable predictive uncertainty estimation using deep ensembles. *NeurIPS*. arXiv:1612.01474.
53. Gal, Y., & Ghahramani, Z. (2016). Dropout as a Bayesian approximation. *Proceedings of ICML*. arXiv:1506.02142.
54. Angelopoulos, A. N., & Bates, S. (2021). A gentle introduction to conformal prediction and distribution-free uncertainty quantification. arXiv:2107.07511.
55. Hendrycks, D., & Gimpel, K. (2017). A baseline for detecting misclassified and out-of-distribution examples in neural networks. *ICLR*. arXiv:1610.02136.

### 35.6. Книги для дальнейшего чтения

- Knight, F. H. (1921). *Risk, Uncertainty and Profit*. Houghton Mifflin.
- Savage, L. J. (1954). *The Foundations of Statistics*. Wiley.
- Kahneman, D., Slovic, P., & Tversky, A. (Eds.) (1982). *Judgment Under Uncertainty*. Cambridge University Press.
- Gigerenzer, G. (2002). *Reckoning with Risk*. Penguin.
- Tetlock, P. E., & Gardner, D. (2015). *Superforecasting*. Crown.
- Taleb, N. N. (2012). *Antifragile*. Random House.
- Weick, K. E., & Sutcliffe, K. M. (2007). *Managing the Unexpected*. Jossey-Bass.
- Hollnagel, E., Woods, D. D., & Leveson, N. (Eds.) (2006). *Resilience Engineering*. Ashgate.
- Silver, N. (2012). *The Signal and the Noise*. Penguin.
- Firestein, S. (2012). *Ignorance: How It Drives Science*. Oxford University Press.

Книги дают синтез и исторический контекст; они не считаются первичным экспериментальным свидетельством там, где их утверждения требуют отдельной проверки. Наличие ссылки не означает, что цитируемая работа поддерживает данную архитектуру.

### 35.7. Ограничения аналогии

Мозг не ведёт реестра рисков, не публикует калибровочные отчёты и не подписывает согласие на остаточный риск. Животное, выбирающее между стабильным и вариативным источником корма, не является уменьшенной копией актуария. Нейросеть с мягким максимумом не «знает» вероятность в человеческом смысле. Переносится не институт и не анатомия, а проверяемая операция: обнаружение нехватки знания, различение вида неопределённости, выражение, проверка по исходам, ограничение действия и передача с сохранением границ. Перенос успешен только тогда, когда на новой среде воспроизведены внешние признаки и исключены альтернативные объяснения.

## 36. Open questions and falsifiable hypotheses

- **H1:** Explicit uncertainty typing will produce better decision rules than a single scalar probability, especially for deep and ambiguous cases.
- **H2:** Scored calibration feedback will reduce calibration error relative to unscored confidence reports, with diminishing returns over sessions.
- **H3:** Separating discrimination from calibration will change which models are selected for deployment.
- **H4:** Volatility detection with hysteresis will reduce thrashing without increasing detection latency beyond a stated bound.
- **H5:** Mandatory residual-risk statements in ignorance maps will increase the number of later-discovered blind spots that were at least anticipated, without producing fatalism.
- **H6:** Reporting second-order uncertainty on risk estimates will reduce overconfident acceptance of a risk number, at some cost in decision speed.
- **H7:** Tail constraints (CVaR or ruin limits) will reduce catastrophic outcomes relative to expected-value rules on heavy-tailed tasks, without eliminating their advantage on benign tasks.
- **H8:** Value-of-information calculation will reduce both premature action and unnecessary delay compared with fixed policies.
- **H9:** Staged rollout with tested rollback will reduce harm severity relative to single-step deployment at equal total cost.
- **H10:** Base-rate-aware alarm design will reduce alarm fatigue and improve true event detection relative to threshold tuning by subjective salience.
- **H11:** Natural-frequency communication will improve comprehension for low-numeracy audiences relative to conditional probabilities, with the effect depending on framing consistency.
- **H12:** Transmission tracking will reduce the persistence of scope-stripped claims downstream, measured by dependent decisions that later require correction.
- **H13:** Animal decline-option performance will generalize to novel tasks in species with strong uncertainty monitoring, and fail to generalize where the behaviour is reward-driven only; this dissociation is testable.
- **H14:** Deep-learning calibration will degrade under distribution shift in a measurable way, and conformal wrappers will restore coverage only while exchangeability holds.

Each hypothesis requires a null model, predeclared outcomes, a confound register, exclusion rules and a replication plan. Negative and null results must be retained.

## 37. Completion criteria

AL-AR04-107 is not implemented merely because the system can output a probability or attach “uncertain” to a statement. Completion requires:

1. uncertainty detection with monitoring coverage recorded;
2. type classification with scope and mixture handling;
3. representation matched to type, with validity conditions and expiry;
4. scored calibration with reference classes and discrimination;
5. volatility estimation with regime-change detection and hysteresis;
6. ignorance mapping with structural methods and a residual-risk statement;
7. risk assessment with second-order uncertainty and tail reporting;
8. authorized risk-sensitive decision rules with ruin constraints;
9. value-of-information with delay cost and stopping rules;
10. actions with reversibility classification, safeguards and tested rollback;
11. base-rate-aware alarms with load limits and trust measurement;
12. communication with comprehension checks and what-is-not-known;
13. trust calibration measured as reliance against reliability;
14. restraint decisions with scope, duration, review and resumption conditions;
15. over- and underconfidence correction with re-measurement;
16. transmission tracking and correction propagation;
17. independent audit with closed corrective actions;
18. versioned architecture updates with rollback;
19. ethics, safety, welfare and distributional guards;
20. reproducible experiments and acceptance tests;
21. documented unsupported functions and open hypotheses.

## 38. No-simplification governance

**ITHINK_NO_SIMPLIFICATION = TRUE**

No contributor, model, agent or reviewer may simplify this specification by removing a branch, condition, counterexample, uncertainty field, evidence distinction, safety gate, alternative hypothesis, provenance link or test that can change correctness, interpretation, transfer, reproducibility or safety.

Compression is allowed only when:
- the complete source procedure remains available;
- the transformation is semantics-preserving;
- all edge cases and invariants remain testable;
- the reduction is explicitly reviewed;
- no evidence level is silently upgraded;
- no unverified capability is represented as completed.

Collapsing several kinds of uncertainty into one number is not a simplification of this algorithm; it is a different, weaker procedure that removes exactly the distinctions the algorithm exists to preserve. An implementation that omits calibration, ignorance mapping, transmission tracking or audit must be labeled as such and must not claim compliance.

## 39. Relationship to the unified cognitive architecture

AL-AR04-107 connects:
- AL-AR04-040 adaptive exploration: exploration driven by uncertainty and information gain;
- AL-AR04-074 long-term memory: provenance, staleness and memory uncertainty;
- AL-AR04-077 attention control: salience and conflict as uncertainty signals;
- AL-AR04-082 self-model and metacognitive calibration: confidence about one's own competence;
- AL-AR04-085 explanation and contestation: reasons and challenge under uncertainty;
- AL-AR04-087 assurance case: evidence, residual risk and acceptance;
- AL-AR04-092 state consistency: conflicting state as a source of epistemic risk;
- AL-AR04-095 prediction error: surprise as the trigger for re-typing;
- AL-AR04-096 active experiment selection: value of information and safe exploration;
- AL-AR04-097 evidence integration: combining sources with different reliability;
- AL-AR04-100 causal reasoning: uncertainty in causal models and counterfactuals;
- AL-AR04-101 planning and action: risk-sensitive plans and reversibility;
- AL-AR04-102 social cognition: trust, testimony and shared uncertainty;
- AL-AR04-103 communication: expressing and repairing uncertain reference;
- AL-AR04-104 teaching: transmitting method and limits, not only conclusions;
- AL-AR04-106 inquiry: deep uncertainty as the boundary condition of research.

The resulting architecture treats uncertainty as a first-class cognitive object: detected, typed, represented, calibrated, mapped, priced, acted upon with safeguards, communicated and audited — not as a verbal decoration on conclusions.

**Final principle:** a system handles uncertainty correctly only when it can show what kind of uncertainty it faces, within which reference class its confidence has been scored, what it still does not represent, what it is unwilling to risk, which safeguards it kept, what it told whom, and what later happened. A number without a reference class, a confidence without a score, an ignorance map without a residual, a risk without a tail, and a restraint without a review date are all failures of this algorithm. Similarity to human or animal uncertainty behaviour is a research claim to be tested, never a shortcut to claiming consciousness or biological equivalence.


---

## 40. 2026 research extension — local epistemic uncertainty, confidence evaluation and decision deferral

**Version:** 1.1 addendum  
**Purpose:** extend the original 18 algorithms with recently published research on local calibration error, confidence evaluation, LLM-specific uncertainty sources, uncertainty-method selection and decision-time deferral. The original sections 1–39 and Algorithms 1–18 remain unchanged.

### 40.1. Why this extension is necessary

The original specification already distinguishes uncertainty types, calibration, ignorance, risk, information value, restraint and post-incident audit. Recent research identifies a more precise engineering gap: a system can be calibrated on average and still be systematically overconfident for a particular subgroup or input region. Accuracy, AUC, calibration and decision risk answer different questions. Confidence elicitation and confidence evaluation are separate operations. A predictive distribution and the measure used to summarize it are also separate design choices.

The extension therefore adds local audits and decision-time routing rather than repeating generic confidence calibration.

### 40.2. Algorithm 19 — Separate confidence elicitation from confidence evaluation

**Input:** prediction or judgement, confidence output, target outcome definition, evaluation dataset, intended decision.

**Output:** ConfidenceEvaluationRecord with distinct elicitation method, evaluation method, reference class, scoring results and unresolved limitations.

**Procedure:**
1. Identify how the confidence value was produced: direct probability output, verbal estimate, model score, ensemble distribution, posterior approximation, interval, set-valued prediction or externally assigned judgement.
2. Record the confidence-producing mechanism and its version independently from the evaluation procedure.
3. Define the event whose probability is being estimated before examining outcomes.
4. Define the reference class, population, task, time horizon and outcome adjudication rule.
5. Collect predictions before outcomes are known; prevent retrospective editing.
6. Evaluate discrimination separately from calibration. A model may rank cases correctly while assigning poor probabilities.
7. Apply a proper scoring rule appropriate to the outcome type; retain the raw score and sample count.
8. Estimate calibration with uncertainty intervals and disclose sparse bins or insufficient sample size.
9. Check whether the evaluation set is independent of model fitting, prompt design, threshold selection and previous calibration.
10. Record whether the confidence method is identifiable from available outputs; do not infer an internal probability from fluent wording alone.
11. Compare confidence estimates only across compatible reference classes and outcome definitions.
12. If confidence is not evaluable, mark it UNVALIDATED rather than treating it as calibrated.
13. Pass the evaluation to AL-AR04-105 for metacognitive control and to Algorithm 20 for local subgroup auditing.

**Failure branches:** confidence is evaluated against an ambiguous outcome; confidence is retrospectively edited; accuracy is mistaken for calibration; a model score is interpreted as probability without validation.

**Recovery:** freeze the outcome definition, rebuild a prospective evaluation set, separate ranking from probability quality, and downgrade the claim until scored evidence exists.

**Verification:** two independent evaluators reproduce the scoring; test a deliberately miscalibrated predictor with high accuracy and a calibrated predictor with weaker discrimination.

**Evidence boundary:** Melo, Varoquaux and le Morvan (ICLR 2026) explicitly distinguish confidence elicitation from evaluation and show why accuracy/AUC, proper scoring rules and calibration capture different aspects. This supports the separation of operations, not a universal estimator.

### 40.3. Algorithm 20 — Audit local calibration, subgroup heterogeneity and grouping loss

**Input:** scored confidence/outcome pairs, subgroup descriptors permitted for the task, sample sizes, deployment population and fairness/privacy policy.

**Output:** LocalCalibrationAudit with global and subgroup estimates, uncertainty intervals, coverage limitations and remediation priorities.

**Procedure:**
1. Load a frozen evaluation set with outcome adjudication and provenance.
2. Compute global calibration summaries, but never treat them as sufficient evidence of local reliability.
3. Partition the evaluation space using predeclared task-relevant features, cohorts, operating conditions or model-input regions.
4. For each partition, report sample count, outcome prevalence, confidence distribution, error rate and calibration estimate.
5. Estimate within-bin heterogeneity: cases assigned similar confidence can still have materially different error rates.
6. Where the data and method permit, estimate grouping loss or an equivalent local excess-risk measure; document the estimator and its assumptions.
7. Check whether subgroup definitions were selected after inspecting results. If so, label the analysis exploratory and require a held-out confirmation.
8. Apply minimum sample and uncertainty requirements; suppress or aggregate results when privacy or statistical stability requires it.
9. Search for compensating errors: overconfidence in one subgroup may be hidden by underconfidence in another.
10. Compare subgroup results with relevant base rates and decision thresholds.
11. Identify groups with systematically excessive false confidence, not merely groups with lower average accuracy.
12. Prioritize remediation by expected decision harm, affected population, reversibility and feasibility.
13. Re-evaluate after recalibration, data collection or model change using a new held-out sample.
14. Preserve groups where no reliable estimate is possible as UNASSESSED; do not label them safe.
15. Report both the benefit and the cost of local auditing, including false alarms and sample burden.

**Failure branches:** subgroup chosen post hoc and presented as confirmatory; tiny subgroup treated as precise; demographic proxy used without authorization; global calibration hides local failure.

**Recovery:** mark exploratory findings, collect independent evidence, use privacy-preserving aggregation where appropriate, and restrict deployment claims to adequately assessed regions.

**Verification:** construct a synthetic predictor whose positive and negative subgroup calibration errors cancel globally; verify that the global metric passes while the local audit detects both errors.

**Evidence boundary:** the ICLR 2026 study by Melo et al. introduces local estimators for grouping loss and excess decision risk and reports systematic subgroup over/under-confidence in LLM question answering. The algorithm adopts the audit requirement; estimator choice remains task-specific.

### 40.4. Algorithm 21 — Estimate excess decision risk and route uncertain cases selectively

**Input:** candidate prediction, confidence evaluation, local calibration audit, decision loss matrix, available specialist models/experts, latency and resource constraints.

**Output:** DecisionRoutingRecord selecting local action, abstention, human review, specialist model or staged cascade.

**Procedure:**
1. Define the actual decision and its loss structure; do not substitute prediction accuracy for decision utility.
2. Estimate the expected loss under the candidate prediction using the applicable reference class.
3. Estimate the additional decision risk attributable to model limitations or local miscalibration, separately from irreducible task randomness where identifiable.
4. Check whether the current input belongs to a region with adequate calibration evidence.
5. If local evidence is absent or unstable, increase uncertainty status; do not extrapolate global calibration silently.
6. Identify available routes: answer, ask for more input, abstain, defer to a human, defer to a specialist model, or use a multi-stage cascade.
7. Estimate the incremental benefit and cost of each route, including latency, privacy, operational burden and new failure modes.
8. Defer only when the expected reduction in decision risk justifies the added cost and the recipient route has validated competence for this task.
9. Do not defer merely because the system is uncertain if uncertainty is irreducible and no alternative source can reduce it.
10. Do not route to a more capable model solely by size or general benchmark score; require task-specific evidence.
11. Preserve the original prediction, uncertainty estimate, routing reason and downstream outcome.
12. Compare routed and non-routed cases on a held-out evaluation set.
13. Plot risk–coverage and cost–coverage trade-offs; disclose the selected operating point.
14. Include a safe fallback when the specialist route is unavailable.
15. Revalidate routing after any model, prompt, data or population change.

**Failure branches:** cascade sends difficult cases to an equally unreliable model; deferral increases latency without reducing risk; the route is chosen using leaked test labels; abstention is treated as an error-free outcome.

**Recovery:** validate the recipient model, quantify routing cost, add fallback and re-run held-out risk–coverage analysis.

**Verification:** compare a single model, a threshold-based cascade and a locally risk-aware cascade on the same held-out cases; measure accuracy, proper score, excess decision risk, cost and coverage.

**Evidence boundary:** the ICLR 2026 Melo et al. paper reports that local excess-decision-risk estimates can support LLM cascades that defer high-risk predictions. This does not imply that cascades always outperform single models or that epistemic and aleatoric uncertainty can always be cleanly separated.

### 40.5. Algorithm 22 — Diagnose language-model-specific uncertainty sources

**Input:** user input, generated answer or candidate prediction, model/version, available context, retrieval evidence, decoding settings and observed disagreement.

**Output:** LLMUncertaintyProfile linking each uncertain claim to input, semantic, knowledge, model, reasoning, decoding, context or evaluation sources.

**Procedure:**
1. Segment the response into independently checkable claims; do not assign one confidence value to an entire multi-claim answer when the claims have different support.
2. Inspect input completeness: missing entities, unspecified time, ambiguous reference, absent constraints or underspecified question.
3. Inspect semantic uncertainty: multiple plausible parses, meanings, scopes, quantifiers or discourse references.
4. Inspect knowledge uncertainty: missing, stale, conflicting or inaccessible evidence.
5. Inspect model uncertainty: model limitations, weakly represented domains, untested input regions or known calibration failures.
6. Inspect reasoning uncertainty: alternative valid reasoning paths, unstable intermediate steps or unsupported transitions.
7. Inspect decoding uncertainty: sensitivity to sampling, prompt variation or generation configuration; do not mistake stochastic output variation for a complete epistemic measure.
8. Inspect context uncertainty: truncated conversation, stale memory, hidden assumptions or mismatched task state.
9. Inspect evaluation uncertainty: ambiguous ground truth, disputed labels, incomplete reference answers or evaluator disagreement.
10. Attach each uncertainty source to the claims and inference steps it affects.
11. Preserve multiple uncertainty sources when they coexist; do not force a single exclusive label.
12. Select a remedy matched to source: clarify input, resolve reference, retrieve evidence, run a discriminating check, compare model versions, inspect reasoning, or abstain.
13. Re-evaluate the affected claims after the remedy.
14. Keep claims with unresolved sources explicitly unresolved.
15. Store source-specific failure examples for future calibration and testing.

**Failure branches:** all uncertainty attributed to the model; all uncertainty attributed to the prompt; sampling variance treated as proof of knowledge uncertainty; one answer-level score hides a single unsupported claim.

**Recovery:** re-segment claims, re-type each source, and rerun only the checks relevant to the source.

**Verification:** create matched cases with ambiguous prompts, missing facts, contradictory sources, model disagreement, stochastic variation and disputed labels; verify that the profile distinguishes them.

**Evidence boundary:** He et al. (2026) survey LLM uncertainty sources and methods, emphasizing that text introduces semantic uncertainty beyond conventional image/tabular noise and that training-data access is often limited. The taxonomy is a working engineering decomposition, not an exhaustive settled ontology.

### 40.6. Algorithm 23 — Validate uncertainty guarantees under distribution shift

**Input:** calibration data, deployment data or shift indicators, uncertainty method, exchangeability assumptions, target coverage/risk requirement.

**Output:** ShiftValidityRecord with assumption status, observed shift, empirical coverage, subgroup performance and deployment restriction.

**Procedure:**
1. Identify the statistical assumptions required by the uncertainty method, including exchangeability or a stated alternative.
2. Define the calibration population and intended deployment population.
3. Compare distributions using predeclared, task-relevant diagnostics; distinguish covariate, label, concept, prevalence and measurement shifts where possible.
4. Check whether the shift affects the outcome mechanism, input representation, subgroup mix or measurement process.
5. If conformal prediction is used, state the exact coverage guarantee and the exchangeability conditions under which it is intended to hold.
6. Do not describe a finite-sample marginal coverage guarantee as a conditional or subgroup guarantee unless the method supports that claim.
7. Evaluate coverage and risk on fresh deployment-like data when available.
8. Report sample size, uncertainty intervals, failure rates and any subgroup gaps.
9. If assumptions are not credible or are untested, downgrade the guarantee to UNVERIFIED.
10. Trigger recalibration, new data collection, robust alternatives, human review or abstention according to consequence and feasibility.
11. Track drift over time; a one-time validation does not establish permanent validity.
12. Preserve pre-shift and post-shift performance separately.
13. Define an alarm threshold and a revalidation trigger before deployment.
14. Do not silently restore a guarantee by recalculating thresholds on the same test data used to report performance.
15. Record which decisions were made under an invalid or uncertain guarantee and identify affected dependents.

**Failure branches:** exchangeability assumed because no shift was noticed; marginal coverage presented as individual certainty; threshold tuned on test outcomes; drift detector fails to detect label/concept shift.

**Recovery:** withdraw the unsupported guarantee, obtain fresh representative data, use a method with explicit shift assumptions, and restrict decisions until validation.

**Verification:** evaluate a conformal predictor under matched calibration/test data, then under controlled covariate and label/concept shifts; measure empirical coverage and whether the system correctly withdraws unsupported guarantees.

**Evidence boundary:** conformal prediction offers guarantees under stated sampling assumptions; it does not automatically protect against arbitrary distribution shift. Recent LLM uncertainty surveys and deep-learning reviews likewise identify calibration and OOD behaviour under shift as open challenges.

### 40.7. Algorithm 24 — Select an uncertainty-generation method separately from its summary measure

**Input:** prediction task, data regime, computational budget, uncertainty source of interest, decision and evaluation requirements.

**Output:** UncertaintyMethodSelection with generating method, summary measure, assumptions, validation plan and resource cost.

**Procedure:**
1. Define which uncertainty source matters for the decision: data randomness, model ignorance, model disagreement, input ambiguity, measurement error, structural uncertainty or a mixture.
2. Define the prediction object and decision: class, numeric value, interval, sequence, set, ranking or action.
3. Select candidate methods that can represent the target source: Bayesian approximation, deep ensemble, dropout approximation, evidential method, conformal procedure, perturbation-based test, structured scenario set or another justified method.
4. Record the assumptions and failure conditions of each method.
5. Separately select the summary measure: entropy, variance, interval width, set size, disagreement, proper score, calibration error, local excess risk or qualitative status.
6. Do not assume one summary measure is appropriate for every method or task.
7. Test whether the measure is sensitive to the uncertainty source of interest rather than to irrelevant variation.
8. Compare computational cost, latency, memory, reproducibility and deployment constraints.
9. Validate the method and measure on held-out data with relevant shift and subgroup tests.
10. Evaluate the downstream decision, not only the numerical uncertainty score.
11. Preserve method diversity where competing methods expose different failure modes.
12. Reject methods whose assumptions cannot be tested or whose output cannot be interpreted for the intended decision.
13. Report the method and measure as separate fields in every uncertainty record.
14. Re-evaluate after model or data changes.
15. Keep the chosen method provisional where empirical evidence is insufficient.

**Failure branches:** entropy treated as a universal OOD score; variance interpreted as epistemic uncertainty without checking the model; ensemble disagreement treated as calibrated probability; summary measure selected because it looks intuitive rather than because it predicts decision risk.

**Recovery:** return to the target uncertainty source, compare alternative measures, and evaluate against an independent outcome and decision criterion.

**Verification:** compare multiple generating methods and multiple summary measures on the same task; measure calibration, OOD detection, local decision risk and resource cost separately.

**Evidence boundary:** Cuzzolin (2025) surveys uncertainty theories and argues that classical probability is not the only representation; Gillis and Trappenberg (2026 preprint) explicitly separate the predictive method from the measure summarizing uncertainty. These sources motivate method/measure separation, not the claim that all alternatives are interchangeable or equally validated.

### 40.8. New invariants

36. Confidence production and confidence evaluation are separate operations.
37. Accuracy and AUC do not establish probability calibration.
38. Global calibration does not establish local or subgroup calibration.
39. A subgroup result without sample size and uncertainty is incomplete.
40. Local calibration findings discovered post hoc are exploratory until independently confirmed.
41. Decision deferral requires evidence that the recipient route can reduce the relevant risk.
42. Irreducible aleatoric uncertainty is not solved by sending the same case to a larger model.
43. LLM answer-level confidence cannot replace claim-level uncertainty when claims have different evidence.
44. Decoding disagreement is one diagnostic signal, not a complete epistemic uncertainty estimator.
45. Conformal coverage statements must preserve their sampling assumptions and scope.
46. A method that estimates a predictive distribution and a metric that summarizes it are recorded separately.
47. No uncertainty metric is treated as universally suitable across tasks and uncertainty types.

### 40.9. New experimental programmes

#### EXP-107-16 — Global versus local calibration
Construct evaluation data with compensating subgroup errors. Compare global calibration, subgroup calibration and local grouping-loss estimates. Measure false reassurance, sample burden and detection stability.

#### EXP-107-17 — Confidence elicitation versus evaluation
Compare several confidence-generation methods against independent scoring procedures. Measure whether the chosen evaluation method detects high-accuracy but miscalibrated predictors.

#### EXP-107-18 — Local excess-risk routing
Compare static thresholds, global confidence routing and local excess-risk routing. Measure risk–coverage, routing cost, latency, subgroup harm and fallback reliability.

#### EXP-107-19 — LLM uncertainty source diagnosis
Create a controlled test matrix for input ambiguity, semantic ambiguity, missing knowledge, contradictory evidence, model disagreement, decoding variance and evaluator disagreement. Measure source classification and remedy effectiveness.

#### EXP-107-20 — Conformal validity under shift
Test matched and shifted calibration/test populations. Measure marginal and subgroup coverage, shift detection latency and false guarantee retention.

#### EXP-107-21 — Method/measure compatibility
Cross several uncertainty-generation methods with several summary measures. Test which pair predicts downstream errors and decisions in each task regime.

### 40.10. Additional scientific sources

1. Cuzzolin, F. (2025). **Uncertainty measures: A critical survey.** *Information Fusion*, 114, 102609. DOI: https://doi.org/10.1016/j.inffus.2024.102609. Reviews mathematical approaches to uncertainty and cautions against assuming classical probability is the only possible formalism. It does not imply that all alternatives have equivalent empirical support.
2. He, J. et al. (2026). **Survey of uncertainty estimation in LLMs — Sources, methods, applications, and challenges.** *Information Fusion*, 130, 104057. DOI: https://doi.org/10.1016/j.inffus.2025.104057. Surveys LLM-specific uncertainty sources and estimation methods; highlights text semantics and the difficulty of accessing training-data provenance.
3. Melo, S., Varoquaux, G. & le Morvan, M. (2026). **Epistemic Uncertainty Quantification To Improve Decisions From Black-Box Models.** ICLR 2026. https://openreview.net/forum?id=JfiwaTxhI8. Separates discrimination, proper scoring, calibration, grouping loss and excess decision risk; proposes local estimators and demonstrates decision deferral in LLM QA.
4. Dayan, P. (2026). **Uncertainty for better and worse.** *Current Opinion in Neurobiology*, 99, 103227. DOI: https://doi.org/10.1016/j.conb.2026.103227. Reviews distinctions including risk versus ambiguity, epistemic versus aleatoric uncertainty, and expected versus unexpected uncertainty; discusses benefits and costs of uncertainty-driven exploration.
5. MacArthur, B. et al. (2025). **Personalized uncertainty quantification in artificial intelligence.** *Nature Machine Intelligence*, 7, 522–530. DOI: https://doi.org/10.1038/s42256-025-01024-8. Discusses individualized uncertainty for consequential decisions and open challenges in multimodal, generative and fairness-sensitive systems.
6. Qu, Z., Shi, L., So, B. C. L., Yin, J. & Kwok, S. C. (2023). **Uncertainty monitoring and information seeking in non-primate animals: Meta-analysis and systematic review.** *Frontiers in Ethology*, 2, 1246370. DOI: https://doi.org/10.3389/fetho.2023.1246370. Reviews 30 articles across 13 non-primate species; reports small pooled effects with very high heterogeneity and discusses alternative associative explanations and limits of transfer. It supports cautious operational comparison, not claims of human-like introspection.
7. Gillis, H. M. & Trappenberg, T. (2026). **Uncertainty quantification for trustworthy deep learning: Methods and measures.** arXiv:2607.28248. https://arxiv.org/abs/2607.28248. Preprint review separating predictive-distribution methods from summary measures and discussing ensembles, approximate Bayesian approaches, OOD detection, selective prediction and calibration. Treat as a preprint, not a peer-reviewed result.

### 40.11. Version and maturity status

- AL-AR04-107 v1.0: original 18 algorithms retained without modification.
- AL-AR04-107 v1.1: Algorithms 19–24 and EXP-107-16–21 added as a research extension.
- The extension is a specification only. No software implementation, independent manual execution, benchmark result or operational deployment is claimed.
- The maturity level remains the same as the verified predecessor status until the new procedures pass their own tests.


## AL-511 interface adoption — epistemic boundary assurance

AL-107 remains canonical owner of uncertainty representations, IgnoranceMap, blind-spot records, epistemic risk and their completeness/coverage limitations. AL-511 consumes version-pinned IgnoranceMap records and the methods/coverage/limitations used to construct them. AL-511 does not create a second ignorance map, calculate a second epistemic-risk model or claim exhaustive unknown-unknown detection. Unknown coverage from AL-107 remains UNKNOWN_COVERAGE in the boundary dossier.
