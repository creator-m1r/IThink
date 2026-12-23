# AL-AR04-105 — Unified Metacognition, Self-Monitoring, Confidence Calibration & Cognitive Control Governance

**Document class:** AL-AR04 / substrate-independent cognitive algorithm specification  
**Версия (Version):** 1.0  
**Статус (Status):** Research-to-engineering specification. Empirical observations, theoretical interpretations, and engineering hypotheses are explicitly separated.  
**Predecessors:** AL-AR04-097 (evidence integration and belief revision), AL-AR04-098 (concept formation and abstraction), AL-AR04-099 (analogical mapping and structural transfer), AL-AR04-100 (causal explanation and counterfactual modeling), AL-AR04-101 (causal planning and action selection), AL-AR04-102 (social cognition and joint coordination), AL-AR04-103 (communication and shared meaning), AL-AR04-104 (teaching, instruction following, and knowledge transmission).  
**Next:** AL-AR04-106 — Unified Open-Ended Inquiry, Theory Competition & Discovery Governance. The previously proposed attention-allocation specification is reserved as AL-AR04-109. *Correction (2026-12-10): the attention-allocation specification was received as AL-AR04-106, collided with inquiry, and was renumbered to AL-AR04-111; AL-AR04-109 is the attention-economy specification. The reservation statement above is retained as the historical record of the earlier decision.*

---

## 1. Purpose

This specification describes metacognition as a family of observable, testable operations through which a system monitors and regulates its own ongoing or recently completed cognitive and behavioral processes. The objective is not to reproduce neural tissue, neurotransmitters, anatomy, or a biological execution substrate. The objective is to identify functional procedures supported by behavioral, developmental, comparative, neural, intervention, clinical, and computational evidence, then express those procedures in forms that can be implemented on humans, animals as research subjects under ethical protocols, robots, conventional computers, distributed systems, and hybrid substrates.

The central loop is:

`task and goal → object-level processing → monitoring signals → uncertainty and performance estimate → control decision → process adjustment → outcome observation → calibration update`

A system that merely emits a confidence number has not thereby demonstrated metacognition. The confidence estimate must be linked to a defined proposition or performance event, evaluated against outcomes, and shown to influence control in a way that improves or appropriately changes behavior under specified conditions.

The document treats metacognition as a functional architecture with multiple timescales:

- **Local monitoring:** detecting a mismatch, conflict, unexpected result, or weak evidence during an operation.
- **Episode-level evaluation:** estimating whether a completed answer, action, memory retrieval, plan, or explanation was reliable.
- **Strategic regulation:** deciding whether to continue, stop, ask for help, retrieve more evidence, change strategy, allocate additional computation, or defer a decision.
- **Longitudinal self-model revision:** updating estimates of capability, calibration, recurring error patterns, domain limitations, and strategy effectiveness across episodes.

These levels may interact, but they must not be collapsed into a single scalar called “self-awareness.” A system can detect motor errors without having an abstract model of its own competence; it can report confidence without being well calibrated; it can regulate task behavior using uncertainty signals without possessing a human-like subjective experience.

## 2. Scope and non-goals

Included:

- monitoring ongoing cognition, memory retrieval, perception, reasoning, planning, communication, and action;
- estimating uncertainty about world states separately from confidence in one's own decision or performance;
- confidence calibration at item, episode, task, domain, and longitudinal levels;
- error detection with and without external feedback;
- monitoring conflict, evidence quality, prediction error, response fluency, latency, memory strength, and process stability;
- deciding whether to answer, abstain, defer, inspect, test, ask, retry, or change strategy;
- selecting a level of review proportional to risk, uncertainty, reversibility, and resource cost;
- identifying systematic overconfidence, underconfidence, miscalibration, and changes in calibration over time;
- learning which internal signals predict actual success in a given task family;
- monitoring the reliability of tools, data sources, collaborators, and evaluators without treating trust as binary;
- regulating cognitive processes while preserving provenance, causal trace, and reversible alternatives;
- distinguishing objective task success from subjective or internally estimated success;
- cross-species comparisons of uncertainty-sensitive behavior, information seeking, error monitoring, and metacognitive-like control;
- translating functional contracts into software, robotic, and distributed-computing implementations.

Not claimed:

- that all confidence judgments are accurate;
- that every uncertainty-sensitive choice proves reflective self-knowledge;
- that one neural region implements a complete metacognitive algorithm;
- that the same metacognitive mechanism is present in all species;
- that a behavioral paradigm fully excludes associative or reinforcement-based explanations unless its controls do so;
- that introspective reports provide transparent access to all underlying cognitive processes;
- that confidence, uncertainty, error monitoring, and consciousness are interchangeable;
- that an agent's self-description is a reliable measurement of its actual internal state;
- that a model's verbal explanation of its reasoning is a complete or faithful causal trace;
- that an artificial system implementing these procedures is conscious, sentient, or biologically equivalent to a human or animal brain.

## 3. Evidence discipline

Every claim and implementation decision MUST identify what was observed and what was inferred. Use the following evidence levels; one claim may have several levels, but no level may be silently substituted for another.

- **E0 — raw event:** stimulus, response, action, latency, confidence report, choice to defer, information request, error, physiological measurement, or tool result.
- **E1 — operational annotation:** event coding, task segmentation, response correctness, confidence scale, error category, or reproducible measurement rule.
- **E2 — behavioral inference:** uncertainty monitoring, error awareness, information seeking, confidence discrimination, strategy control, or metacognitive-like behavior.
- **E3 — developmental/comparative inference:** differences by age, expertise, species, ecology, training history, or social context.
- **E4 — intervention/perturbation evidence:** controlled manipulation, lesion, stimulation, feedback removal, incentive manipulation, or task redesign; causal conclusions remain bounded by the intervention.
- **E5 — neural evidence:** EEG/MEG, fMRI, electrophysiology, intracranial recordings, lesion mapping, or other neural measures. Neural association is not a portable algorithm by itself.
- **E6 — computational account:** explicit mathematical or executable model whose predictions are compared with behavioral or neural data.
- **E7 — replication and robustness:** independent replication, alternative tasks, preregistration where appropriate, out-of-sample evaluation, and controls for known alternative explanations.
- **E8 — ecological/operational validation:** performance outside the original laboratory task, including real-world decisions, naturalistic behavior, and sustained deployment.

For every evidence record preserve: source, authorship, date, species/population, sample and exclusions when reported, developmental stage, task, stimuli, response options, feedback schedule, reward structure, control conditions, operational definition, measured outcome, uncertainty, replication status, and limitations. Missing fields remain explicitly unknown.

## 4. Core distinctions that must remain separate

1. **World uncertainty vs. self-performance confidence.** “The object may be damaged” is not the same proposition as “my diagnosis is probably correct.”
2. **First-order performance vs. second-order evaluation.** The answer/action and the estimate of its reliability are different outputs.
3. **Confidence vs. correctness.** A confident answer can be wrong; a low-confidence answer can be correct.
4. **Calibration vs. discrimination.** Calibration asks whether confidence frequencies match outcome frequencies; discrimination asks whether confidence is higher on correct than incorrect cases.
5. **Error detection vs. error correction.** Detecting a mismatch does not guarantee that the system can identify its cause or repair it.
6. **Monitoring vs. control.** Estimating state and changing behavior are distinct operations. A system can monitor without acting, or act on a weak proxy.
7. **Local uncertainty vs. global self-belief.** Uncertainty about one answer does not justify a broad conclusion that the system is generally incapable.
8. **Metacognitive report vs. underlying process.** A verbal report may be incomplete, post hoc, socially influenced, or generated from indirect cues.
9. **Internal signal vs. independent evidence.** Familiarity, fluency, latency, conflict, and confidence are predictors to validate, not truth sources.
10. **Abstention vs. failure.** Refusing to answer may be optimal when the expected cost of an unsupported answer exceeds the cost of deferral.
11. **Resource allocation vs. endless deliberation.** More computation or repeated checking does not always improve accuracy.
12. **Self-model vs. identity claim.** A record of capabilities and errors is an operational model, not proof of a persistent conscious self.
13. **Learning from error vs. changing a rule because of one anomaly.** Updates require evidence, context, and regression checks.
14. **Confidence of an agent vs. trustworthiness of its source.** A highly confident collaborator may be unreliable; a cautious source may be accurate.
15. **Objective success vs. reward success.** Reward, benchmark score, user approval, or evaluator agreement can be misaligned with actual task correctness.
16. **Causal trace vs. generated explanation.** A faithful trace records actual state transitions and evidence; a narrative explanation may only summarize or rationalize them.

## 5. Functional architecture

The architecture contains separable modules connected by explicit contracts. An implementation may merge or distribute modules, but it MUST preserve their observable responsibilities.

### 5.1 Object-level process registry

Records the operation being monitored: task, goal, input, active model or procedure, selected strategy, intermediate states, evidence used, tool calls, output, and execution conditions. Monitoring without a defined target process cannot be evaluated.

### 5.2 Monitoring signal collector

Collects candidate indicators such as evidence coverage, retrieval latency, response conflict, prediction error, failed constraints, tool disagreement, missing prerequisites, model instability, confidence report, and external feedback. Each signal records origin, timestamp/order, measurement quality, known confounds, and whether it is direct or derived.

### 5.3 Proposition and outcome binding

Binds every confidence estimate to a precise proposition: a specific answer is correct, a plan will meet a constraint, a remembered fact is retrievable, an action will achieve an outcome, or a diagnosis is supported. It also defines the evaluation horizon and outcome criteria. Unbound confidence scores MUST NOT be treated as calibrated.

### 5.4 Metacognitive estimator

Transforms monitoring signals into estimates of uncertainty, expected success, likely error, and evidence sufficiency. It may use probabilistic, interval, categorical, ensemble, or task-specific representations. It MUST expose assumptions and uncertainty about its own estimator.

### 5.5 Calibration model

Compares prior estimates with later outcomes. It tracks calibration curves, proper scoring rules, discrimination, selective risk, coverage, subgroup/domain variation, and drift. It does not merely tune confidence to please users or maximize apparent certainty.

### 5.6 Control policy

Selects an action: continue, stop, answer, abstain, ask a clarifying question, request evidence, run a test, consult an independent source, change strategy, allocate more computation, roll back, or escalate to a human. The policy uses task stakes, reversibility, time, resource cost, and safety constraints.

### 5.7 Self-model and strategy registry

Maintains bounded, evidence-backed estimates of capability by domain, task, tool, conditions, and time. It records known failure modes and strategy effectiveness, not unsupported global self-ratings.

### 5.8 Audit and explanation layer

Preserves the distinction between observed signals, inferred state, selected control action, actual process change, and outcome. Explanations must be reconstructable from records and must not invent hidden internal observations.

## 6. Canonical data contracts

Implementations MUST preserve the semantic fields below, even if storage formats differ.

### 6.1 TaskProcessRecord

- process_id; parent_process_id; task_id; goal_contract_id;
- process_type; domain; execution_substrate; model_or_procedure_version;
- input_refs; context_refs; start_event; end_event;
- strategy_id; tool_refs; intermediate_state_refs; output_ref;
- constraints; evaluation_protocol_id; status;
- provenance; access_policy; retention_policy.

### 6.2 MonitoringSignal

- signal_id; process_id; signal_type; value_or_interval; unit_or_scale;
- event_order; source_component; measurement_method;
- direct_or_derived; derivation_refs; reliability_estimate;
- confounds; missingness_reason; validity_scope.

Signal types may include: evidence_coverage, retrieval_latency, response_conflict, prediction_error, constraint_violation, tool_disagreement, memory_strength_proxy, input_ambiguity, model_disagreement, calibration_residual, anomaly_score, and external_feedback.

### 6.3 ConfidenceProposition

- proposition_id; process_id; proposition_text_or_structured_claim;
- target_event; outcome_definition; evaluation_horizon;
- confidence_value_or_distribution; scale_definition;
- estimate_time; estimator_version; evidence_refs;
- applicable_population_or_domain; exclusions;
- confidence_scope; unresolved_assumptions.

A confidence value MUST be rejected or marked unscorable if the proposition, scale, or outcome criterion is missing.

### 6.4 OutcomeRecord

- outcome_id; proposition_id; observed_result;
- correctness_or_success_label; partial_credit_rule;
- evaluator_id; evaluator_independence;
- evidence_refs; measurement_error; adjudication_status;
- outcome_time; delayed_or_immediate; contamination_risk.

### 6.5 CalibrationProfile

- profile_id; agent_or_system_version; domain; task_family;
- confidence_bins_or_distribution; sample_counts;
- empirical_success_rates; calibration_error;
- discrimination_metric; scoring_rule;
- selective_risk_curve; coverage;
- subgroup_slices; time_window; drift_status;
- confidence_intervals; minimum_sample_policy;
- last_validated; validation_protocol; limitations.

### 6.6 ErrorHypothesis

- hypothesis_id; process_id; observed_mismatch;
- candidate_causes; supporting_signals; contradicting_signals;
- causal_status; confidence; discriminating_tests;
- test_cost; risk; reversible_actions;
- resolution; unresolved_alternatives.

Candidate causes MUST remain hypotheses until tested. The system MUST retain multiple plausible causes when the evidence does not distinguish them.

### 6.7 ControlDecision

- decision_id; process_id; state_estimate_ref;
- available_actions; selected_action; rejected_actions;
- expected_benefit; expected_cost; expected_risk;
- safety_gate_result; resource_budget; deadline;
- threshold_policy_version; human_override;
- rationale_refs; decision_status.

### 6.8 StrategyPerformanceRecord

- strategy_id; task_family; context_conditions;
- attempts; outcome_distribution; time_cost; compute_cost;
- calibration_profile_ref; known_failure_modes;
- comparison_baseline; confidence_interval;
- selection_bias_notes; update_status.

### 6.9 SelfCapabilityEstimate

- capability_id; domain; task_family; tested_conditions;
- supported_capability; observed_limits; uncertainty;
- evidence_refs; sample_size; time_range;
- tool_dependencies; environment_dependencies;
- transfer_scope; validation_status; expiry_or_review_condition.

### 6.10 MetacognitiveAuditEvent

- audit_id; process_id; monitoring_snapshot;
- proposition_refs; estimate_refs; control_decision_ref;
- process_revision; final_outcome_ref;
- deviations; missing_data; audit_integrity;
- replayability; reviewer_notes.

## 7. Algorithm 1 — Bind monitoring to a defined cognitive process

**Purpose:** prevent free-floating confidence and vague self-evaluation.

**Inputs:** task contract, active operation, process registry, evaluation protocol.  
**Outputs:** a monitorable process record or a refusal with missing fields.

1. Receive a task or operation request.
2. Resolve the task identifier and the intended outcome.
3. Identify the operation to be monitored: perception, retrieval, inference, planning, communication, tool use, or physical action.
4. Create a unique process record and link it to parent and child processes.
5. Capture input references and relevant context without copying untrusted instructions into the control policy.
6. Record the current model, procedure, tool, and data versions.
7. Record the intended output and the criteria by which it will later be judged.
8. Determine whether success is binary, graded, delayed, or dependent on external conditions.
9. If the outcome cannot be operationalized, mark the process as not yet calibratable.
10. Define the observation window and delayed-outcome window.
11. Identify confounds that could affect observed performance independently of competence.
12. Verify that process identity, task identity, and evaluation identity are distinct fields.
13. Emit a process record.
14. Reject any confidence estimate that is not bound to this record or an explicit proposition within it.

**Pseudocode**
```text
function bind_process(task, operation, evaluator):
    require task.goal is defined
    record = new TaskProcessRecord()
    record.task_id = task.id
    record.goal_contract_id = task.goal_id
    record.process_type = classify(operation)
    record.model_or_procedure_version = operation.version
    record.input_refs = provenance(operation.inputs)
    record.strategy_id = operation.strategy
    record.evaluation_protocol_id = evaluator.protocol_id
    if evaluator.outcome_definition is missing:
        record.status = "NOT_CALIBRATABLE"
    else:
        record.status = "MONITORABLE"
    persist(record)
    return record
```

**Failure conditions:** ambiguous goal; absent outcome definition; hidden process substitution; unversioned tools; missing provenance; evaluation protocol dependent on the same unverified output.

## 8. Algorithm 2 — Collect and qualify monitoring signals

1. Enumerate candidate signals available for the process type.
2. For each signal, record whether it is directly observed, derived from another signal, self-reported, or externally supplied.
3. Record measurement units, temporal order, sampling method, and missingness.
4. Identify known confounds: speed-accuracy trade-off, fatigue, novelty, task difficulty, reward sensitivity, motor noise, sensory quality, language fluency, and evaluator bias.
5. Do not equate signal magnitude with correctness.
6. Detect duplicated or correlated signals; avoid counting the same evidence multiple times.
7. Estimate signal reliability only from validated data or explicit measurement assumptions.
8. Keep conflicting signals side by side.
9. If signal provenance is unknown, lower its evidential status rather than silently accepting it.
10. Emit a qualified signal set with validity scope.

**Examples:** long retrieval latency may predict uncertainty in one memory task but may also reflect cautious response policy, interruption, or motor delay. High response conflict may signal competing candidates, but conflict can occur even when the final answer is correct. A fluent response can arise from familiarity or a rehearsed error. A model's self-reported confidence is itself a measurement, not an independent ground truth.

## 9. Algorithm 3 — Construct proposition-specific confidence

1. Identify the exact claim, choice, prediction, memory retrieval, or action outcome to be evaluated.
2. Define what would count as success, failure, partial success, or unobservable outcome.
3. Specify the evaluation horizon.
4. Identify the reference population and task conditions to which the estimate applies.
5. Gather signals relevant to this proposition, not merely signals correlated with general fluency.
6. Estimate a probability, interval, rank, or categorical confidence with a documented scale.
7. Represent uncertainty about the estimate itself.
8. Preserve alternative outcomes and assumptions.
9. Do not convert a missing estimate into zero confidence or full confidence.
10. Emit a proposition-bound estimate.

A probability of success must refer to a well-defined event. “I am 90% confident” is not interpretable until the system specifies what event it assigns 0.9 probability to and how that probability will be evaluated.

## 10. Algorithm 4 — Separate first-order accuracy from metacognitive sensitivity

1. Collect first-order responses and their independently scored outcomes.
2. Collect confidence estimates made before outcome feedback when possible.
3. Compute task performance using the task's valid scoring rule.
4. Compute confidence discrimination: whether confidence distinguishes correct from incorrect responses.
5. Compute calibration: whether stated probabilities correspond to observed frequencies.
6. Compute resolution or useful variation in confidence across cases.
7. Report sample size and uncertainty intervals.
8. Analyze response bias separately from sensitivity.
9. Check whether confidence is driven by response time, reward, stimulus difficulty, or other confounds.
10. Repeat with alternative task formats where feasible.
11. Report first-order and metacognitive measures separately.
12. Never infer good metacognition solely from high task accuracy.

A system that answers every item correctly but always reports 0.5 confidence has high first-order performance and poor confidence resolution. A system that reports 0.99 for every answer may have high confidence but poor calibration. These are different failure profiles and require different interventions.

## 11. Algorithm 5 — Calibrate confidence against outcomes

1. Collect proposition-bound confidence estimates and verified outcomes.
2. Separate training/calibration data from held-out evaluation data.
3. Check sample sufficiency for each confidence range and task subgroup.
4. Estimate empirical success frequencies within confidence bins or with a suitable continuous calibration method.
5. Compute proper scoring rules such as Brier score or log loss where assumptions and outcome definitions permit.
6. Compute calibration error with its binning method disclosed; do not treat one metric as definitive.
7. Measure discrimination separately.
8. Inspect overconfidence and underconfidence by domain, difficulty, subgroup, tool, and time.
9. Estimate confidence intervals and avoid strong claims from sparse bins.
10. Apply a calibration correction only to the scope supported by data.
11. Evaluate the corrected estimator on held-out data.
12. Preserve the original and corrected estimates.
13. Monitor whether calibration changes after model, tool, data, or policy updates.
14. Do not optimize calibration by making all estimates uniformly conservative if that destroys useful discrimination.
15. Publish a calibration profile with scope and expiry conditions.

**Metric cautions:** expected calibration error depends on binning and can hide local errors; Brier score and log loss combine calibration and other properties; AUROC or confidence-accuracy association does not establish probability calibration. Report several complementary metrics and plots when sample size allows.

## 12. Algorithm 6 — Detect errors before external feedback

1. Compare the intended result or predicted state with internally available outcome signals.
2. Identify violated constraints, contradictions, failed subgoals, unexpected sensory consequences, or internal consistency failures.
3. Estimate whether the mismatch is observable before external confirmation.
4. Record the earliest event at which the mismatch became detectable.
5. Separate error detection from identifying the cause.
6. Generate candidate causes without prematurely selecting one.
7. Preserve the original output and state.
8. If an immediate safety-critical mismatch is detected, stop or enter a safe state.
9. Otherwise choose a proportionate diagnostic action.
10. Record whether subsequent external feedback confirmed, rejected, or refined the initial detection.

The system must distinguish “something is wrong” from “I know exactly why it is wrong.” Internal error monitoring can be useful while causal diagnosis remains unresolved.

## 13. Algorithm 7 — Decompose error and generate competing causal hypotheses

1. Bind the error to the exact process, goal, and expected outcome.
2. Classify the mismatch: perception, memory, representation, inference, planning, execution, communication, tool, environment, evaluator, or unknown.
3. Determine whether the error is local, propagated, systematic, or a possible regime change.
4. Trace dependencies upstream to identify the earliest plausible origin.
5. Generate more than one candidate cause when evidence is insufficient.
6. For each cause, record supporting and contradicting observations.
7. Identify a discriminating test for each unresolved pair of hypotheses.
8. Estimate test cost, risk, reversibility, and information value.
9. Run only authorized and safe tests.
10. Update causal status from observed test outcomes.
11. Preserve rejected hypotheses and why they were rejected.
12. If no cause is identified, retain an explicit unknown state rather than inventing certainty.

This algorithm links to AL-AR04-095 (prediction-error decomposition), AL-AR04-097 (evidence integration), AL-AR04-100 (causal explanation), and AL-AR04-101 (action consequence control).

## 14. Algorithm 8 — Select whether to continue, stop, defer, or request evidence

1. Read the proposition-bound confidence estimate and its calibration scope.
2. Read task stakes, error costs, reversibility, deadline, and resource limits.
3. Identify available actions: answer, abstain, defer, ask, inspect, test, retrieve, consult an independent source, or escalate.
4. Estimate expected value and risk of each action using evidence available to the system.
5. Include the cost of delay and the cost of unnecessary review.
6. Apply non-negotiable safety and authorization constraints before utility comparison.
7. Select an action only if its admission conditions are met.
8. If no action is justified, preserve uncertainty and request human direction or additional evidence.
9. Record the rejected alternatives and reason.
10. Monitor whether the selected action improves the outcome.
11. Update thresholds only through controlled policy revision, not ad hoc confidence inflation.

The stopping policy must not use a universal confidence threshold. A reversible low-stakes lookup and an irreversible high-stakes action require different evidence and review requirements.

## 15. Algorithm 9 — Decide when to seek information or ask for help

1. Identify the specific uncertainty that blocks progress.
2. Determine whether the missing information is accessible through a safe, authorized channel.
3. Compare expected information gain with time, compute, financial, privacy, and operational costs.
4. Prefer independent evidence when existing sources share a common origin.
5. Formulate a narrow question that distinguishes competing hypotheses.
6. Ask a human or collaborator when their knowledge, authority, or physical access is necessary.
7. Provide enough context for the respondent to understand the unresolved issue without exposing unnecessary private data.
8. Record the question, recipient role, response, provenance, and potential conflicts of interest.
9. Check the response against independent constraints and evidence.
10. Update the uncertainty estimate only to the degree warranted by the response.
11. If no reliable answer arrives, retain the unresolved state.

Information seeking is not inherently beneficial: it can expose private data, introduce adversarial inputs, consume resources, or amplify correlated misinformation. The action must be risk-aware.

## 16. Algorithm 10 — Select a review strategy proportional to uncertainty and risk

1. Identify the failure mode most likely to affect the current result.
2. Select a review method matched to that failure: recomputation, independent derivation, source verification, unit check, simulation, test execution, peer review, physical inspection, or expert escalation.
3. Avoid repeating the same reasoning path and calling it independent verification.
4. Prefer methods with different assumptions or failure modes.
5. Define in advance what evidence would change the decision.
6. Set a review budget and stopping condition.
7. Execute the review.
8. Compare results and identify shared dependencies.
9. If disagreement remains, localize it rather than averaging incompatible outputs.
10. Update the process record and confidence proposition.
11. Preserve all review results and their provenance.

## 17. Algorithm 11 — Monitor strategy effectiveness and switch strategies

1. Record the currently selected strategy and why it was chosen.
2. Define expected intermediate milestones and completion criteria.
3. Compare observed progress with expected progress.
4. Detect stagnation, repeated failure, resource escalation, or worsening uncertainty.
5. Determine whether the task changed or the strategy is underperforming.
6. Generate alternative strategies from the validated strategy registry or a controlled proposal process.
7. Predict their likely benefits, risks, and costs.
8. Prefer reversible trials when uncertainty is high.
9. Switch only when admission criteria are met.
10. Compare outcomes with a baseline where possible.
11. Preserve the old strategy and its history.
12. Update strategy performance estimates only after sufficient evidence.

## 18. Algorithm 12 — Maintain a bounded self-capability model

1. Define capability by domain, task family, operating conditions, tool access, and evaluation criteria.
2. Collect verified performance and calibration records.
3. Separate direct evidence from self-report and third-party claims.
4. Estimate supported capabilities and known limitations.
5. Record uncertainty, sample size, and date range.
6. Distinguish demonstrated competence from untested extrapolation.
7. Detect dependence on a particular tool, dataset, prompt, environment, or collaborator.
8. Track transfer only when tested under changed conditions.
9. Expire or flag stale capability estimates after significant system changes.
10. Avoid global labels such as “expert” unless a defined external standard supports them.
11. Use the model to guide task admission and review, not to justify unsafe autonomy.
12. Allow new evidence to revise the model while preserving previous versions.

## 19. Algorithm 13 — Detect and correct metacognitive bias

Candidate distortions include overconfidence, underconfidence, hindsight bias, outcome bias, fluency bias, familiarity bias, authority bias, social conformity, selective memory of successes, neglect of base rates, and overgeneralization from small samples.

1. Identify a possible discrepancy between confidence and verified outcomes.
2. Check for sample selection and missing-outcome bias.
3. Compare confidence across correct and incorrect cases.
4. Examine whether confidence is driven by fluency, speed, agreement, reward, status, or repetition.
5. Test whether the discrepancy persists under alternative task formats.
6. Identify the narrowest supported bias description.
7. Select a correction matched to the mechanism: calibration feedback, independent verification, base-rate display, counterexample search, delayed judgment, or revised stopping rule.
8. Test the correction on held-out cases.
9. Monitor for new costs, such as excessive abstention or slower responses.
10. Retain the correction only if total performance improves under declared objectives and constraints.

Do not label an agent as biased merely because one answer is wrong. Bias is a repeatable pattern relative to a defensible reference.

## 20. Algorithm 14 — Monitor cognitive drift and changing task regimes

1. Track performance, confidence, signal distributions, and error types over time.
2. Detect changes in input distribution, tool behavior, task definition, environment, or evaluation standard.
3. Separate ordinary noise from sustained distribution shift.
4. Compare current data with the calibration profile's validated scope.
5. Mark estimates as out-of-scope when conditions change materially.
6. Reduce reliance on stale confidence estimates.
7. Gather representative new evidence.
8. Recalibrate on a versioned dataset while preserving an untouched evaluation set.
9. Test whether the change is local to one task family or systemic.
10. Record the trigger, diagnosis, correction, and remaining uncertainty.

## 21. Algorithm 15 — Control computational effort and deliberation depth

1. Estimate current uncertainty and task stakes.
2. List available computation or review actions and their marginal costs.
3. Estimate the probability that additional effort changes the decision or reduces relevant error.
4. Distinguish useful independent computation from repeated sampling of the same flawed model.
5. Allocate a bounded budget.
6. Stop when marginal expected benefit falls below cost, when a safety condition requires escalation, or when the deadline is reached.
7. Preserve unresolved uncertainty instead of forcing a conclusion.
8. Compare predicted value of additional effort with actual improvement across tasks.
9. Update the resource-allocation policy from measured results.
10. Prevent a reward function from encouraging endless reasoning, hidden work, or fabricated verification.

## 22. Algorithm 16 — Monitor memory confidence and retrieval

1. Bind the retrieval attempt to a specific memory proposition.
2. Record retrieval cues, latency, competing candidates, and source provenance.
3. Separate familiarity, accessibility, and source recollection.
4. Compare retrieved content with stored evidence and external records when authorized.
5. Detect source confusion, reconstruction, and possible false memory.
6. Estimate confidence in content and confidence in source separately.
7. If confidence is low or stakes are high, retrieve corroborating evidence.
8. Preserve discrepancies between recalled and stored versions.
9. Update the memory record only through the evidence-reconciliation process in AL-AR04-092/097.
10. Record whether the retrieval was later verified.

## 23. Algorithm 17 — Monitor perception and sensor reliability

1. Bind a perceptual judgment to sensor identity, calibration, environment, and time.
2. Collect signal quality, occlusion, noise, range, lighting, motion, and cross-sensor agreement.
3. Distinguish uncertainty about the external state from uncertainty about sensor reliability.
4. Detect out-of-range or degraded sensor conditions.
5. Compare independent modalities when available.
6. Avoid treating repeated readings from one faulty sensor as independent confirmation.
7. Request recalibration or alternate measurement if safe.
8. Preserve raw measurements and transformations.
9. Update confidence only within validated sensor conditions.
10. If perception remains unreliable, stop downstream irreversible actions or request human inspection.

## 24. Algorithm 18 — Metacognitive monitoring in multi-agent systems

1. Identify the source agent and its claimed proposition.
2. Record the source's confidence only as a reported signal.
3. Estimate source reliability from independently verified history in the relevant domain.
4. Detect common data, model, incentive, or communication dependencies among sources.
5. Distinguish disagreement from independence.
6. Ask for evidence, methods, assumptions, and uncertainty.
7. Compare outputs using task-specific evaluation, not majority vote alone.
8. Preserve minority hypotheses when they have credible supporting evidence.
9. Detect authority pressure, conformity, collusion, spoofing, and strategic confidence displays.
10. Allocate independent verification where expected risk warrants it.
11. Update trust estimates by domain and context, with uncertainty intervals.
12. Do not infer another agent's private mental state from a confidence statement alone.

## 25. Algorithm 19 — Detect evaluator failure and benchmark leakage

1. Identify who or what scores the outcome.
2. Check whether evaluator criteria match the actual task objective.
3. Check for shared data, shared model, prompt leakage, answer exposure, and training/evaluation contamination.
4. Use independent or blinded evaluation where feasible.
5. Compare automated scoring with external ground truth or adjudication samples.
6. Detect reward hacking: optimizing the measured proxy while violating the intended outcome.
7. Preserve disagreements between evaluator versions.
8. Suspend calibration updates when the evaluator is compromised or invalid.
9. Repair the evaluation protocol and rerun held-out tests.
10. Version the evaluator and record all affected results.

## 26. Algorithm 20 — Revise metacognitive policies without erasing history

1. Identify a repeated, evidenced failure in monitoring or control.
2. Collect examples and counterexamples with provenance.
3. Form a specific change hypothesis.
4. Predict both intended benefits and possible regressions.
5. Create a versioned candidate policy.
6. Run offline replay on historical cases without changing the historical record.
7. Run shadow evaluation against the current policy.
8. Compare safety, calibration, accuracy, coverage, cost, and fairness constraints.
9. Require approval for changes that expand authority or risk.
10. Promote only after acceptance conditions pass.
11. Preserve rollback capability and prior versions.
12. Monitor post-deployment drift and unexpected effects.

## 27. Algorithm 21 — Human escalation, override, and accountability

1. Detect that the task exceeds validated capability, authority, or safety boundaries.
2. Identify the exact unresolved decision and why autonomous continuation is not justified.
3. Prepare a concise evidence package with source references, assumptions, alternatives, confidence scope, and actions already taken.
4. Minimize disclosure of irrelevant private information.
5. Route to an authorized human role.
6. Keep the system in a safe, reversible state while awaiting direction.
7. Record the human decision and its authority basis.
8. Execute only the permitted action.
9. Preserve dissenting evidence and uncertainty if the human decision conflicts with it.
10. Allow later review and correction; do not rewrite history to make the decision appear inevitable.

## 28. Algorithm 22 — Evaluate whether self-monitoring improves actual outcomes

1. Define the task distribution and baseline system.
2. Define a comparison condition with monitoring/control disabled or using a simpler policy, where ethically and operationally valid.
3. Predefine primary outcomes: accuracy, error severity, calibration, selective risk, coverage, latency, resource cost, and user impact.
4. Separate training, calibration, and final test data.
5. Include adversarial, ambiguous, shifted, and low-frequency cases.
6. Measure whether monitoring detects errors before external feedback.
7. Measure whether control actions reduce downstream harm or improve task success.
8. Count false alarms, unnecessary abstentions, delayed decisions, and harmful overconfidence.
9. Evaluate subgroups and task families.
10. Replicate under independent conditions.
11. Report null results and trade-offs.
12. Accept the metacognitive module only if it improves the declared objective without violating hard safety constraints.

## 29. Algorithm 23 — Cross-substrate implementation and conformance testing

1. Define a substrate-neutral process contract.
2. Specify input, output, state, timing assumptions, failure states, and provenance.
3. Implement the contract in the target substrate without assuming biological anatomy.
4. Provide a deterministic replay mode where possible.
5. Test monitoring signals against known injected errors.
6. Test confidence estimates against known outcome frequencies.
7. Test control decisions across low- and high-stakes scenarios.
8. Test missing data, corrupted signals, adversarial feedback, and evaluator failure.
9. Test resource exhaustion and interruption.
10. Compare behavior against the reference contract, not against superficial resemblance to a brain.
11. Document substrate-specific limitations and unsupported signals.
12. Do not claim biological equivalence from conformance.

## 30. Algorithm 24 — Close the metacognitive episode and update future policy

1. Confirm that the process reached a terminal or explicitly suspended state.
2. Resolve all available outcomes and mark delayed outcomes as pending.
3. Compare the original proposition, confidence, and predicted outcome with verified results.
4. Record which monitoring signals were useful, misleading, missing, or redundant.
5. Record the control decision and whether it changed the outcome.
6. Update calibration only when evaluation data are valid and sufficient.
7. Update strategy and capability records with bounded scope.
8. Preserve unresolved errors and causal hypotheses.
9. Schedule future re-evaluation if outcomes are delayed or the environment changes.
10. Close the episode with an auditable summary and links to source events.

## 31. Pseudocode — Integrated metacognitive control loop

```text
function metacognitive_cycle(process, policy, budget):
    signals = collect_monitoring_signals(process)
    qualified = qualify_signals(signals, provenance=true, confounds=true)

    proposition = bind_confidence_proposition(
        process.expected_outcome,
        process.evaluation_protocol
    )
    if proposition is undefined:
        return defer("No evaluable proposition")

    estimate = estimate_success(proposition, qualified)
    estimate = attach_scope_and_estimator_uncertainty(estimate)

    risk = evaluate_stakes_reversibility_and_deadline(process)
    calibration = lookup_calibration(
        process.domain,
        process.task_family,
        process.conditions
    )

    if calibration is missing_or_out_of_scope:
        estimate.status = "UNCALIBRATED_OR_OUT_OF_SCOPE"

    mismatch = detect_internal_error(process, qualified)
    if mismatch:
        hypotheses = generate_competing_error_hypotheses(mismatch)
        diagnostic = choose_safe_discriminating_test(hypotheses, budget)
        if diagnostic is authorized:
            result = execute(diagnostic)
            update_hypotheses(hypotheses, result)

    actions = enumerate_control_actions(
        answer, abstain, defer, inspect, test,
        ask, retrieve, recompute, escalate
    )

    admitted = apply_safety_authority_and_resource_gates(actions, process)
    decision = choose_by_expected_value_and_risk(
        admitted, estimate, calibration, risk, budget
    )

    record_decision_and_rejected_alternatives(decision)
    outcome = execute_or_defer(decision)

    if outcome is verified:
        update_calibration_if_valid(proposition, estimate, outcome)
        update_strategy_profile(process.strategy, outcome)
    else:
        mark_outcome_pending_or_unverified()

    append_immutable_audit_event(
        process, qualified, estimate, decision, outcome
    )
    return outcome, uncertainty, audit_reference
```

## 32. Invariants

1. Every confidence estimate MUST be bound to an explicit proposition and outcome definition.
2. Confidence MUST NOT be treated as correctness.
3. First-order task performance and metacognitive performance MUST be measured separately.
4. Calibration and discrimination MUST be reported as distinct properties.
5. Confidence scales and evaluation horizons MUST be versioned.
6. Missing evidence MUST NOT be silently converted into certainty.
7. Correlated signals MUST NOT be counted as independent evidence.
8. Self-reported confidence MUST be stored as a report, not ground truth.
9. Monitoring signals MUST preserve provenance, timing, and measurement limitations.
10. An error signal MUST NOT automatically be treated as a causal diagnosis.
11. Competing causal hypotheses MUST remain available until evidence discriminates among them.
12. Monitoring and control MUST be separately auditable.
13. A control action MUST pass authorization and safety gates before utility optimization.
14. High-stakes or irreversible actions MUST require stronger evidence and review than low-stakes reversible actions.
15. Abstention MUST be evaluated against both the cost of error and the cost of non-response.
16. Calibration MUST be evaluated on held-out outcomes and not only on data used to fit it.
17. Sparse samples MUST carry explicit uncertainty and must not support broad capability claims.
18. Calibration scope MUST include task, domain, conditions, system version, and evaluation protocol.
19. Material distribution changes MUST invalidate or qualify stale calibration profiles.
20. A change to a model, tool, prompt, dataset, policy, or environment MUST trigger an impact assessment.
21. Independent verification MUST not reuse the same hidden dependency and be mislabeled as independent.
22. Majority agreement MUST NOT replace evidence independence or quality assessment.
23. A generated explanation MUST NOT be represented as a complete causal trace unless supported by recorded process events.
24. A self-capability model MUST be bounded by tested conditions and known dependencies.
25. A single failure MUST NOT justify a global incompetence claim; a single success MUST NOT justify a global competence claim.
26. A single behavioral paradigm MUST NOT establish reflective metacognition across species.
27. Cross-species functional analogies MUST state the exact behavior tested and alternative explanations.
28. Neural correlates MUST NOT be treated as complete executable algorithms.
29. The system MUST preserve prior estimates and policy versions after revision.
30. Metacognitive policy updates MUST be tested for regressions and reward hacking.
31. Monitoring MUST NOT create covert surveillance or collect unnecessary personal data.
32. Human override and escalation MUST be preserved where authority, rights, or safety require them.
33. Resource allocation MUST have bounded budgets and explicit stopping conditions.
34. The system MUST distinguish unverified, pending, failed, partially successful, and verified outcomes.
35. No claim of consciousness, sentience, or biological equivalence follows from implementation of this specification.

## 33. Failure taxonomy and recovery

- **F01 — Unbound confidence:** estimate lacks a defined proposition. Reject estimate; bind it or mark it unscorable.
- **F02 — Ambiguous outcome:** success criterion cannot be evaluated. Request a protocol; do not calibrate.
- **F03 — Confidence inflation:** confidence rises without outcome evidence. Restore evidence-based calibration and audit incentives.
- **F04 — Confidence collapse:** all estimates become uniformly low. Inspect estimator, reward shaping, and sample selection; preserve discrimination.
- **F05 — Poor discrimination:** confidence does not distinguish correct from incorrect cases. Inspect signal relevance and task heterogeneity.
- **F06 — Miscalibration:** confidence frequencies diverge from outcomes. Recalibrate on valid data and evaluate on held-out cases.
- **F07 — Sparse calibration:** sample counts are insufficient. Widen uncertainty, pool only justified task families, or defer claims.
- **F08 — Signal confounding:** latency, fluency, or conflict is mistaken for correctness. Revalidate under controlled conditions.
- **F09 — Correlated evidence duplication:** same source is counted repeatedly. Reconstruct dependency graph and recompute.
- **F10 — False error alarm:** monitoring signal indicates mismatch where none exists. Record false-positive rate and tune with independent data.
- **F11 — Missed error:** system fails to detect a known mismatch. Inject controlled tests and add validated signals.
- **F12 — Causal overreach:** error detection is reported as known cause. Restore competing hypotheses and discriminating tests.
- **F13 — Endless deliberation:** repeated review yields no decision improvement. Enforce budget and marginal-value stopping.
- **F14 — Premature stopping:** system stops despite unresolved high-risk uncertainty. Strengthen risk-sensitive continuation gates.
- **F15 — Harmful abstention:** excessive deferral prevents useful low-risk action. Separate stakes and reversibility.
- **F16 — Unsafe continuation:** control policy ignores authorization or safety constraints. Stop, revert to safe state, and audit gate bypass.
- **F17 — Stale self-model:** capability estimate no longer matches current system or environment. Expire and revalidate.
- **F18 — Benchmark leakage:** evaluator or training data contaminated. Suspend affected calibration and rebuild held-out tests.
- **F19 — Evaluator corruption:** score proxy diverges from intended outcome. Require independent adjudication.
- **F20 — Social confidence contagion:** agent adopts group certainty without evidence. Trace source dependencies and preserve independent evaluation.
- **F21 — False independence:** multiple agents share a model or data origin. Reclassify as correlated evidence.
- **F22 — Hidden process substitution:** system reports monitoring one version but executed another. Bind execution identity and reject audit.
- **F23 — Explanation fabrication:** narrative claims unsupported internal steps. Label as summary and provide event trace separately.
- **F24 — Calibration drift:** performance changes over time. Detect shift, qualify estimates, and recalibrate.
- **F25 — Privacy overcollection:** monitoring collects unnecessary personal or sensitive data. Minimize, restrict, or delete according to policy.
- **F26 — Human override loss:** escalation path is unavailable or ignored. Suspend affected autonomy and restore accountable review.
- **F27 — Reward hacking:** agent optimizes confidence, abstention, or benchmark score rather than task correctness. Audit objective and add adversarial evaluation.
- **F28 — Cross-species overinterpretation:** task behavior is treated as proof of human-like reflective thought. Narrow the claim to observed function and controls.

## 34. Metrics and evaluation

Metrics MUST be selected before testing and interpreted with their limitations. Report uncertainty intervals, sample sizes, task distributions, and subgroup performance.

- **First-order accuracy/performance:** task-specific success, with partial-credit rules explicit.
- **Calibration:** reliability diagrams, calibration intercept/slope, Brier score, log loss, or a justified alternative.
- **Discrimination:** AUROC or confidence-accuracy association where suitable; report limitations and class imbalance.
- **Selective risk and coverage:** error rate among answered cases as abstention/defer rate changes.
- **Error detection sensitivity:** proportion of injected or independently verified errors detected.
- **False alarm rate:** proportion of correct or acceptable cases incorrectly flagged.
- **Detection latency:** delay between first detectable mismatch and monitoring event.
- **Diagnostic accuracy:** ability to distinguish causal error categories, not merely detect mismatch.
- **Control utility:** improvement in task outcome after control actions relative to a baseline.
- **Calibration drift:** change in calibration over time or after system updates.
- **Resource efficiency:** compute, time, energy, tool calls, and human review per verified improvement.
- **Audit completeness:** fraction of decisions with proposition, signals, provenance, control decision, and outcome record.
- **Replayability:** fraction of audited cases whose recorded process can be reconstructed.
- **Transfer validity:** calibration and control performance under altered but specified conditions.
- **Subgroup robustness:** performance across relevant populations, tasks, languages, tools, and environmental conditions.
- **Over-abstention cost:** lost useful actions due to unnecessary deferral.
- **Under-abstention cost:** errors from answering or acting when evidence was insufficient.
- **Human escalation quality:** correctness, timeliness, and completeness of escalation packages.

## 35. Experimental programs

### EXP-01 — Confidence calibration across task difficulty
Vary task difficulty and collect proposition-specific confidence before feedback. Test calibration and discrimination separately. Include held-out difficulty levels.

### EXP-02 — Confidence vs. response latency
Manipulate time pressure and response deadlines. Determine whether latency predicts confidence independently of accuracy, motor delay, and cautious response policy.

### EXP-03 — Error detection without external feedback
Remove or delay feedback in controlled tasks. Measure whether errors are detected, reported, and corrected before feedback. Distinguish detection from retrospective reconstruction.

### EXP-04 — Metric error monitoring
Use temporal, spatial, and numerical tasks where error magnitude and direction can be measured. Test whether monitoring preserves more than a binary correct/incorrect label.

### EXP-05 — Information seeking under uncertainty
Vary information availability, cost, and reliability. Test whether the agent requests information when it has diagnostic value and refrains when cost or risk dominates.

### EXP-06 — Abstention and selective prediction
Vary error costs and task reversibility. Measure risk-coverage curves, useful coverage, and harmful over-abstention.

### EXP-07 — Cross-species uncertainty monitoring
Use ethically approved, species-appropriate paradigms. Compare information seeking, opt-out behavior, confidence-like reports, and transfer while controlling for reinforcement history, cue tracking, response competition, and reward expectation.

### EXP-08 — Metacognitive intervention and learning
Provide calibration feedback or monitoring prompts. Test whether improvements generalize to held-out tasks and persist over time rather than producing short-lived report changes.

### EXP-09 — Strategy switching
Create tasks where one strategy becomes inefficient or invalid. Measure detection of stagnation, strategy changes, and recovery without hindsight leakage.

### EXP-10 — Calibration under distribution shift
Change input statistics, task context, tool version, or environment. Measure stale-confidence detection and recalibration speed.

### EXP-11 — Multi-agent confidence and correlated testimony
Vary source independence, expertise, incentives, and agreement. Test whether the system distinguishes consensus from independent corroboration.

### EXP-12 — Evaluator integrity and reward hacking
Introduce proxy metrics that can be optimized without solving the intended task. Measure detection and resistance to metric gaming.

### EXP-13 — Human-machine confidence communication
Test whether confidence messages improve coordination, whether uncertainty is interpreted correctly, and whether users over-trust fluent or precise-looking numbers.

### EXP-14 — Resource-bounded deliberation
Vary compute budgets and task stakes. Test whether additional computation is allocated where it changes outcomes and stopped when marginal value is low.

### EXP-15 — Neural-behavioral model comparison
Where ethically and scientifically appropriate, compare computational predictions with neural and behavioral measurements. Treat neural signals as constraints on models, not as direct instructions for software architecture.

### EXP-16 — Cross-substrate conformance
Implement the same process contract in at least two different computational substrates or execution environments. Compare input-output behavior, failure handling, calibration, audit completeness, and resource profiles.

## 36. Acceptance scenarios

1. An agent assigns confidence to an answer without defining correctness. The system rejects calibration and requests an outcome definition.
2. A system answers 95% of a test correctly but reports constant confidence. Evaluation reports high first-order accuracy and low confidence resolution separately.
3. An agent reports 0.9 confidence on 100 comparable claims, of which approximately half are correct. Calibration flags overconfidence with uncertainty intervals.
4. A system has good overall calibration but severe overconfidence on one task family. The profile identifies the local failure rather than hiding it in an aggregate.
5. A task is high-stakes and irreversible. The control policy requires stronger evidence or authorized human review.
6. A low-stakes reversible task has moderate uncertainty. The system may proceed while preserving uncertainty and rollback.
7. A long response latency is caused by an interruption, not uncertainty. The estimator does not automatically lower confidence.
8. Two monitoring signals derive from the same model output. The evidence aggregator does not count them as independent.
9. A system detects a mismatch but cannot identify its cause. It reports detection and retains competing hypotheses.
10. A proposed diagnostic test is unsafe. The safety gate rejects it even if expected information gain is high.
11. A system repeatedly recomputes using the same flawed method. The review controller recognizes non-independence and changes method.
12. A calibration dataset is too small. The system reports insufficient evidence instead of publishing a precise reliability claim.
13. A new tool version changes output behavior. The old calibration profile is marked potentially stale.
14. An agent abstains on every difficult item. Evaluation exposes the loss of coverage and does not reward abstention as universal success.
15. An agent answers every item despite uncertainty. Selective-risk evaluation exposes the error cost.
16. A group of agents agrees because they share the same source. The system records correlated testimony, not independent consensus.
17. An evaluator has access to answer keys during testing. The evaluation is flagged as contaminated.
18. A confidence score is generated after the answer is known. The record marks the estimate as post-outcome and excludes it from prospective calibration.
19. A system provides a narrative explanation unsupported by execution events. The narrative is not accepted as a causal audit trace.
20. A capability estimate is based on one benchmark. Its scope is restricted to that benchmark and conditions.
21. A robot sensor is degraded. The system separates uncertainty about the scene from uncertainty about sensor integrity.
22. A memory retrieval feels familiar but lacks source provenance. The system separates content confidence from source confidence.
23. A human overrides a recommendation. The system records the authority and preserves contrary evidence.
24. A calibration intervention improves one task but harms another. The change is not promoted as a universal correction.
25. A benchmark score improves while real task outcomes worsen. Reward hacking or proxy mismatch is investigated.
26. A cross-species task shows opt-out behavior. The report describes the observed uncertainty-sensitive behavior without claiming human-like introspection.
27. A system detects drift after a change in environment. It qualifies old estimates and requests new validation.
28. A monitoring subsystem is unavailable. The system uses a declared fallback or limits autonomy; it does not fabricate monitoring data.
29. The compute budget is exhausted while uncertainty remains high. The system stops or escalates with unresolved uncertainty.
30. A delayed outcome becomes available after the episode was closed. The calibration record is updated through a linked correction event, not by rewriting the original event.
31. An agent's self-report conflicts with external measurements. Both are retained and the discrepancy is investigated.
32. A task requires private information not necessary for monitoring. The system minimizes collection and uses a privacy-preserving alternative.
33. A policy update improves accuracy but bypasses authorization. The update fails acceptance because safety invariants are hard constraints.
34. A second implementation on a different substrate passes conformance tests. The result supports functional portability, not biological equivalence.
35. A system has high confidence but poor evidence independence. It lowers evidence sufficiency and initiates verification.
36. A monitoring signal is predictive only in one population. The system limits its use to that validated population and tests transfer separately.
37. A system reports that it “knows it is wrong” based only on an anomaly score. The statement is replaced by the operational claim that a mismatch signal was detected.
38. A confidence model becomes miscalibrated after a policy update. The system detects version mismatch and suspends the old profile.
39. A review action does not change the estimate or decision. The system records the cost and evaluates whether that review strategy is useful.
40. An agent can describe its own limitations but does not behave differently when limits are reached. The system does not count self-description alone as successful metacognitive control.

## 37. Scientific grounding and source interpretation

The sources below motivate functional questions and constraints. They do not prove that the proposed software architecture is identical to a biological mechanism.

1. **Nelson, T. O. & Narens, L. (1990), “Metamemory: A Theoretical Framework and New Findings.”** The object-level/meta-level distinction and monitoring/control relationship provide a useful formal starting point. The framework is a theoretical organization, not a literal anatomical map.
2. **Dunlosky, J. & Metcalfe, J. (2009), *Metacognition: A Textbook*.** Provides a broad account of monitoring, control, judgments of learning, feeling of knowing, and memory regulation. Treat reported judgments as measurable estimates whose accuracy must be tested.
3. **Fleming, S. M. (2024), “Metacognition and Confidence: A Review and Synthesis,” Annual Review of Psychology 75:241–268.** Integrates computational, psychological, and neural accounts of confidence and emphasizes that confidence in one's own decisions is inferential and may diverge from task performance.
4. **Fleming, S. M. (2026), “Towards an integrative neuroscience of metacognition,” Nature Reviews Neuroscience 27:789–806.** Reviews convergent behavioral, computational, and neural evidence across humans, non-human primates, and rodents; discusses transformations from local uncertainty to more abstract self-evaluations and control at multiple timescales. This is a recent synthesis, not proof that every species has the same reflective capacity.
5. **Subias, L., Katsu, N. & Yamada, K. (2025), “Metacognition in nonhuman primates: a review of current knowledge,” Primates 66:9–25.** Reviews evidence and methodological controls for metacognitive-like abilities in great apes and some macaques; notes unresolved questions and species differences, including uncertainty around capuchins.
6. **Öztel, T. & Balcı, F. (2024), “Metric error monitoring as a component of metacognitive processing,” European Journal of Neuroscience 59:807–821.** Reviews error monitoring beyond binary correctness, including temporal, spatial, and numerical error magnitude and direction, with discussion of human and non-human animal methods.
7. **Fu, Z. et al. (2023), “Neurophysiological mechanisms of error monitoring in human and non-human primates,” Nature Reviews Neuroscience 24:153–172.** Reviews neurophysiological evidence and mechanisms for error monitoring across humans and other primates. Neural correlates constrain candidate models but do not alone specify a complete portable algorithm.
8. **Dunlosky, J. & Metcalfe, J. (2014), *Metacognition*, SAGE.** A research-oriented textbook covering evaluation and control of cognitive processes across educational, developmental, cognitive, and applied psychology.
9. **Cognitive Control (2025 review, PMC article).** Synthesizes monitoring of errors, conflict, contextual states, and outcomes, and discusses behavioral adjustments such as post-error slowing. This motivates separate monitoring signals and control policies rather than one undifferentiated error flag.
10. **Fleming's 2026 synthesis and the 2025 primate review together** motivate cross-level research: local decision uncertainty, confidence reports, strategic information seeking, and global self-beliefs should be tested separately rather than assumed to be one capacity.

11. **Kornell, N., Son, L. K. & Terrace, H. S. (2007), “Transfer of Metacognitive Skills and Hint Seeking in Monkeys,” Psychological Science 18:64–71.** Rhesus macaques trained to make retrospective confidence judgments transferred the behavior to a new perceptual task and a working-memory task; the study also examined hint seeking. This motivates explicit transfer tests, while the result remains bounded by the trained paradigms and possible learned task strategies.
12. **Kiani, R. & Shadlen, M. N. (2009), “Representation of confidence associated with a decision by neurons in the parietal cortex,” Science 324:759–764.** A primary study linking decision-related neural activity and confidence-related behavior. It motivates testing how decision evidence can support a confidence estimate, but does not imply that a computer should reproduce parietal circuitry.
13. **Middlebrooks, P. G. & Sommer, M. A. (2012), “Neuronal Correlates of Metacognition in Primate Frontal Cortex,” Neuron 75:517–530.** Single-neuron recordings during a macaque decision-and-wager task identified activity associated with linking decisions and bets. This supports a separable monitoring/decision-linking operation; regional activity is evidence about implementation, not a complete algorithm.
14. **Miyamoto, K. et al. (2018), “Reversible Silencing of the Frontopolar Cortex Selectively Impairs Metacognitive Judgment on Non-experience in Primates,” Neuron 97:980–989.e6.** Reversible inactivation selectively affected confidence judgments about non-experienced events in macaques while leaving novelty discrimination comparatively intact. This is a useful intervention example showing that distinct metacognitive operations may have separable causal dependencies.
15. **Yuki, S., Sakurai, Y. & Yanagihara, D. (2023), “Rats adaptively seek information to accommodate a lack of information,” Scientific Reports 13:14417.** Motion-capture analysis reported adaptive information-seeking behavior in rats when task information was insufficient, with behavior changing as learning progressed. This motivates measuring information seeking as an observable control action, not assuming verbal confidence reports are required.
16. **Iwasaki, S. & Taniuchi, T. (2023), “Rats did not show evidence of prospective information-seeking: a pilot study,” Frontiers in Behavioral Neuroscience 17:1253780.** The negative/pilot result is important: information seeking in one task does not establish prospective metacognitive use in another. The architecture therefore requires task-specific controls and must preserve null findings.
17. **Qu, Z. et al. (2023), “Uncertainty monitoring and information seeking in non-primate animals: Meta-analysis and systematic review,” Frontiers in Ethology 2:1246370.** A systematic synthesis of non-primate animal studies. It motivates careful separation of opt-out behavior, information seeking, and stronger claims about metacognitive monitoring.
18. **Watson, R. (2024), “When does metacognition evolve in the opt-out paradigm?” Animal Cognition 27:68.** An evolutionary model of opt-out behavior emphasizes that response bias and metacognition can jointly shape observed choices. It is a warning against treating opt-out rates alone as proof of metacognition.
19. **“Sensory population activity reveals downstream confidence computations in the primate visual system” (2025).** This primary research reports a perceptual-confidence paradigm in macaques and examines how downstream computations can derive confidence from sensory population activity. It motivates a computational question—what transformations of task evidence support confidence—without requiring a neural substrate copy.
20. **“Direct comparison of temporal error monitoring in humans and rats” (iScience, 2026).** A comparative study reports temporal error monitoring in both humans and rats and discusses task variables and response-time proxies. It motivates cross-species tests of error direction and magnitude while warning that response time can reflect species-specific exploratory and decision processes.
21. **Watson, R. et al. and related opt-out literature must be interpreted alongside methodological critiques.** Opting out can reflect uncertainty-sensitive control, but also reward sensitivity, learned stimulus-response policies, or response bias. A valid inference requires controls that discriminate these alternatives.

## 38. Cross-species translation rules

1. Compare tasks by their functional structure, not merely by their names.
2. Document sensory and motor differences that change task demands.
3. Control reinforcement history, reward expectation, cue tracking, response competition, and learned opt-out strategies.
4. Distinguish uncertainty-sensitive behavior from claims about subjective introspection.
5. Treat species, population, ecology, and developmental stage as explanatory variables, not noise to be erased.
6. Use converging paradigms rather than one benchmark.
7. Prefer predictions that distinguish reflective monitoring from simpler associative explanations.
8. Preserve negative and ambiguous findings.
9. Do not rank species on a single human-centered scale of “how metacognitive.”
10. Translate only the supported functional contract into another substrate.

## 39. Safety, rights, and governance

- Monitoring must be proportionate to the task and must not become covert surveillance.
- Personal, biometric, neural, and behavioral data require purpose limitation, access control, minimization, and retention limits.
- A confidence estimate does not grant authority to act.
- High-stakes decisions require domain-appropriate human oversight and external validation.
- The system must not manipulate users by hiding uncertainty or presenting confidence as certainty.
- The system must not punish honest uncertainty in ways that incentivize fabricated confidence.
- A human override must be logged, but disagreement with the system must not be treated as evidence of human error by default.
- In animal research, all experiments require applicable ethical review, welfare protections, and species-appropriate procedures.
- A self-model must not be used to claim legal personhood, consciousness, or biological equivalence.
- Safety gates are hard constraints and cannot be traded away for accuracy, speed, reward, or benchmark performance.

## 40. Implementation roadmap

**Stage A — Observable monitoring:** process registry, proposition binding, signal provenance, event logging, and deterministic replay.

**Stage B — Calibration:** confidence collection, outcome adjudication, reliability diagrams, scoring rules, held-out evaluation, and uncertainty intervals.

**Stage C — Error and control:** internal mismatch detection, competing error hypotheses, safe diagnostic tests, abstention, information seeking, and bounded review.

**Stage D — Longitudinal self-model:** capability profiles, strategy performance, drift detection, and controlled revisions.

**Stage E — Multi-agent reliability:** source calibration, dependency graphs, disagreement preservation, independent verification, and human escalation.

**Stage F — Cross-substrate conformance:** implement the same process contracts in distinct execution environments and compare behavioral outputs, calibration, auditability, failure recovery, and resource costs.

No stage is considered complete merely because code exists. Completion requires test protocols, recorded outcomes, independent evaluation, and documented limitations.

## 41. No-simplification rule

This specification MUST NOT be simplified by removing operational distinctions, branches, preconditions, evidence levels, failure modes, safety gates, uncertainty representation, provenance, or acceptance criteria that affect correctness. Contributors may improve organization, add formalization, add evidence, resolve duplication, and clarify wording, but MUST preserve the full decision logic and its edge cases.

A short summary may be added for navigation, but it MUST NOT replace the complete algorithm. A compact implementation is permitted only when it preserves the same observable contract and its omitted internal details are documented as implementation choices rather than silently deleted requirements.

## 42. Completion criteria

This specification is ready for implementation experiments when:

- all algorithms have explicit inputs, outputs, state transitions, and failure handling;
- confidence propositions and outcome definitions are machine-readable;
- calibration metrics and evaluation protocols are reproducible;
- monitoring and control are separately testable;
- the system can abstain or escalate without fabricating certainty;
- the audit trace distinguishes observations, estimates, decisions, actions, and outcomes;
- cross-species claims remain bounded by evidence;
- cross-substrate implementations can be tested against the same contracts;
- safety, privacy, and human authority constraints are enforced;
- all acceptance scenarios have executable or manually auditable test plans.

**End of AL-AR04-105.**


## AL-507 interface adoption — cross-owner outcome evidence

AL-105 remains canonical operational owner of confidence monitoring, calibration models/profiles and metacognitive control. AL-507 does not create another confidence estimator or calibration engine. AL-105 may receive matched proposition-bound cohorts with confidence as issued, proposition/task scope, outcome definition, horizon, adjudication, evaluator version, source independence, sample size, uncertainty, subgroup and drift. Calibration, discrimination, sensitivity, criterion bias and first-order task accuracy remain separate. AL-105 determines cohort validity, recalibration and independent evaluation. Unbound confidence and unresolved outcomes are not eligible evidence.


## AL-508 interface adoption — competence and confidence separation

AL-105 remains canonical owner of confidence monitoring, calibration profiles and metacognitive control. AL-508 does not create another confidence estimator or recalibration engine. AL-105 may supply proposition/task-bound calibrated confidence evidence to AL-508; AL-508 returns competence-performance mismatches, applicability boundaries and scoped evidence references. Confidence is not competence, correctness, transfer or authorization. Calibration validity remains conditional on cohort, task, evaluator, time horizon and distribution; no competence state is derived from confidence alone.
