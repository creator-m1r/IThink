# AL-AR04-272-62 — Adaptive Control, Feedback Regulation and Closed-Loop Goal Maintenance

**Status:** SPECIFICATION  
**Implementation:** NOT_IMPLEMENTED  
**Fixtures:** NOT_STARTED  
**Tests:** NOT RUN  
**CI:** NOT INVOKED  
**Depends on:** AL-272-35, AL-272-37–49, AL-272-52–56, AL-272-60–61  
**Safety boundary:** design, estimation, simulation and shadow evaluation only; no actuator commands, production control or external state mutation.

## 1. Purpose

Specify a governed closed-loop reasoning capability that continuously compares a declared objective with observations, estimates hidden process state, diagnoses deviations, evaluates corrective responses, predicts consequences and checks whether the objective remains satisfied over time.

The system must distinguish:
- target/reference from measured output;
- measured output from estimated hidden state;
- process disturbance from sensor fault;
- model mismatch from actual process change;
- control proposal from actuator command;
- simulated response from observed response;
- tracking performance from stability and safety;
- parameter estimation from authorized controller adaptation;
- a local improvement from sustained goal maintenance.

## 2. Research basis and design implications

### 2.1 Data-driven MPC and uncertainty
Morato and Felix (2024), *Data Science and Model Predictive Control: A survey of recent advances on data-driven MPC algorithms*, Journal of Process Control 144, 103327, DOI: https://doi.org/10.1016/j.jprocont.2024.103327. The review describes MPC as repeatedly solving a constrained optimization problem to determine a control action at each sample and surveys data-driven/adaptive formulations, while emphasizing trustworthy model identification and uncertainty. IThink must bind each prediction to model credibility and expose uncertainty rather than treating data-driven prediction as a guarantee.

### 2.2 Systems-theoretic guarantees for data-driven MPC
Berberich and Allgöwer (2024), *An Overview of Systems-Theoretic Guarantees in Data-Driven Model Predictive Control*, Annual Review of Control, Robotics, and Autonomous Systems, DOI: https://doi.org/10.1146/annurev-control-030323-024328. The review covers stability, robustness and constraint-satisfaction guarantees across assumptions ranging from noise-free linear systems to noisy and nonlinear settings. IThink must record the assumptions and scope of any claimed guarantee; guarantees do not transfer automatically across model classes.

### 2.3 Robust sampled-time control with interval prediction
Gutiérrez et al. (2025), *Robust sampled-time control for a class of constrained nonlinear systems: An interval predictor-based MPC approach*, European Journal of Control, 101230, DOI: https://doi.org/10.1016/j.ejcon.2025.101230. The work combines interval prediction and MPC to handle state/input constraints and disturbances. IThink should preserve bounded state sets and constraint margins where the selected method supports them, rather than always reducing estimates to point values.

### 2.4 State estimation and measurement uncertainty
Research on robust output-feedback MPC shows that state estimation and control design are coupled when internal states are not directly measurable and measurements are noisy. Dey and Bhasin (2025), *Adaptive Output Feedback MPC with Guaranteed Stability and Robustness*, preprint: https://arxiv.org/abs/2502.04048. This is a research preprint, not a universal guarantee. IThink must treat estimator assumptions, observability, measurement quality and uncertainty propagation as first-class planning inputs.

### 2.5 Stability and safety certificates
The IEEE survey *Safe Control With Learned Certificates: A Survey of Neural Lyapunov, Barrier, and Contraction Methods for Robotics and Control* (2023), DOI: https://doi.org/10.1109/TRO.2022.3232542, reviews Lyapunov functions, barrier functions and contraction metrics as certificate families for stability, safety and trajectory properties. IThink must distinguish a formally checked certificate from a heuristic score or learned candidate certificate that has not been independently verified.

### 2.6 Practical actuator saturation and integral windup
Industrial controller documentation describes anti-windup methods because actuator saturation can cause the integral term to continue accumulating error, leading to overshoot and slow recovery. See ISA, *PID Controller Specification*: https://www.isa.org/web/acom/article/pid-controller-specification and National Instruments, *Implementing the PID Algorithm*: https://www.ni.com/docs/am-et/bundle/labview/page/implementing-the-pid-algorithm-with-the-pid-vis.html. IThink must model actuator limits and anti-windup behavior explicitly whenever integral control is considered.

### 2.7 Verification versus validation
NASA's Systems Engineering Handbook distinguishes verification of compliance with requirements from validation of intended purpose in intended environments. https://www.nasa.gov/reference/2-0-fundamentals-of-systems-engineering/ IThink must not promote simulation success or controller verification into real-world suitability without relevant validation evidence.

Research sources constrain architecture choices; they do not prove that IThink implements, verifies or validates a safe controller.

## 3. Architectural ownership

- **AL-272-37:** prediction and prediction-error learning.
- **AL-272-38:** causal model and intervention semantics.
- **AL-272-44–48:** scientific/dynamic models, simulation, feedback and stability analysis.
- **AL-272-49:** information gain and observation acquisition.
- **AL-272-52–56:** sensorimotor grounding, object/event continuity and self-monitoring.
- **AL-272-60:** isolated alternative-world simulation.
- **AL-272-61:** goal-directed plan and intervention selection.
- **AL-089:** safety policy and authorization boundary.
- **AL-107:** uncertainty representation.
- **AL-113:** canonical world-state ownership.
- **AL-028:** runtime orchestration.

AL-272-62 owns the closed-loop reasoning cycle, observation/state-estimation contract, deviation diagnosis, controller evaluation, feedback integrity, adaptation governance and control experiment lifecycle. It does not own sensors, physical controllers, actuators, plant hardware, safety PLCs or canonical real-world state.

## 4. Formal model

Represent a bounded discrete-time process as:

`x_{k+1}=f(x_k,u_k,d_k,	heta,w_k)`
`y_k=h(x_k,v_k)`
`e_k=r_k-hat y_k`

Where:
- `x_k`: latent process state;
- `u_k`: hypothetical or simulated control input;
- `d_k`: measured or modeled disturbance;
- `theta`: uncertain model parameters;
- `w_k`: process disturbance/noise;
- `y_k`: observation;
- `v_k`: measurement noise;
- `r_k`: target/reference;
- `hat y_k`: estimated output;
- `e_k`: tracking error.

The model must support continuous, discrete, hybrid, delayed and event-driven processes where appropriate. The selected model class and discretization assumptions must be explicit. A sampled-time representation must not be used where unmodeled fast dynamics invalidate its assumptions.

## 5. Closed-loop reasoning cycle

1. Load a versioned objective and operating envelope.
2. Acquire timestamped observations and quality metadata.
3. Validate, align and gate measurements.
4. Estimate hidden state and uncertainty.
5. Calculate innovation/residual and diagnose abnormality.
6. Decompose target deviation and identify likely causes.
7. Generate candidate control responses using an eligible controller family.
8. Predict candidate trajectories under model and disturbance uncertainty.
9. Check hard constraints, stability evidence and safe-set margins.
10. Compare tracking, effort, robustness, resource use and risk.
11. Emit a bounded recommendation, fallback or abstention.
12. In simulation/shadow mode, record predicted versus observed outcomes.
13. Trigger re-estimation, replanning or human review when conditions change.
14. Preserve complete replayable history.

The cycle itself is not a permission to issue actuator commands. External control remains outside this subsystem and requires independent architecture, certification and human authorization.

## 6. Observation and state-estimation contract

Each observation includes source ID, channel ID, timestamp, clock domain, units, calibration status, sample interval, latency, quality flags, uncertainty, raw value reference and transformation lineage.

State estimation must:
- distinguish directly observed from latent variables;
- retain point estimate and uncertainty representation (covariance, interval, set or distribution);
- declare observability/identifiability limitations;
- record estimator model, initial conditions and version;
- detect stale, duplicated, reordered, missing and out-of-range observations;
- retain rejected measurements and rejection reasons;
- avoid treating a filtered estimate as a raw observation;
- expose estimator divergence and innovation inconsistency.

A Kalman-family estimator may be used only where its model/noise assumptions are stated. Nonlinear, non-Gaussian, bounded or multimodal problems may require different estimators. No single estimator is presumed universal.

## 7. Fault and disturbance diagnosis

Classify evidence among:
- isolated measurement outlier;
- persistent sensor bias or drift;
- stuck-at or frozen channel;
- sensor dropout or communication delay;
- saturation/clipping;
- calibration invalidity;
- common-mode sensor fault;
- process disturbance;
- process regime change;
- actuator saturation or loss of authority;
- process-model mismatch;
- controller-induced oscillation;
- unknown/unclassified anomaly.

Diagnosis must retain multiple hypotheses when evidence is insufficient. Residual thresholds require calibration against normal operating data and false-alarm costs. A single residual spike cannot automatically establish a physical fault or trigger an external action.

## 8. Controller families and selection

Support pluggable, typed controller families:
- proportional, PI, PID and filtered/weighted variants;
- state-feedback and observer-based control;
- constrained model predictive control;
- robust/tube/interval MPC where assumptions are met;
- gain-scheduled controllers;
- rule-based and supervisory control;
- event-triggered and sampled-data control;
- hybrid and multivariable control.

Selection requires model class, sampling assumptions, observability, actuator constraints, disturbance bounds, operating region, computational budget and evidence for the intended use. Reinforcement learning or other learned policies are not automatically eligible for physical control; learned proposals remain candidates until independently verified and authorized.

## 9. PID semantics and anti-windup

If PID-family controllers are used, define:
- proportional action and setpoint weighting;
- integral state and numerical integration method;
- derivative source, filtering and noise sensitivity;
- output saturation and rate limiting;
- anti-windup strategy (clamping, back-calculation or tracking);
- bumpless mode/parameter transfer;
- initialization and reset behavior;
- discretization and sample-time assumptions.

The internal unsaturated command and bounded simulated actuator output must be separate variables. Integrator state must not accumulate unbounded error while the modeled actuator cannot provide the requested output. Controller state reset must be auditable.

## 10. Adaptive estimation and controller changes

Separate:
1. **parameter estimation** — infer candidate process/controller parameters from observations;
2. **controller adaptation proposal** — calculate possible parameter updates;
3. **offline evaluation** — test update on isolated scenarios and uncertainty sets;
4. **review** — inspect evidence, constraints, stability and rollback;
5. **authorization** — separate human decision;
6. **deployment** — external process, not implemented here.

Adaptation must consider persistent excitation, parameter identifiability, noise, confounding, regime changes, estimator drift, model mismatch and overfitting. Restrict changes to declared trust regions and rates. A good fit to recent data does not prove closed-loop stability or future robustness.

## 11. MPC and receding-horizon reasoning

For each simulated sample:
- estimate current state and uncertainty;
- solve a bounded finite-horizon problem;
- include dynamics, constraints, resource limits and terminal conditions;
- evaluate feasibility and stability conditions;
- select a candidate input sequence;
- apply only the first input to the isolated simulation branch;
- obtain the next observation and re-estimate;
- retain all previous optimization results and deviations.

Record solver, objective, horizon, constraints, termination status, optimality gap and time budget. If the solver returns infeasible, unknown, suboptimal or timed out, do not mislabel the result as optimal. Recursive feasibility and stability claims require their formal assumptions and certificates.

## 12. Stability, safety and constraint handling

Distinguish:
- local versus global stability;
- asymptotic, exponential, input-to-state and practical stability;
- transient response versus steady-state behavior;
- nominal versus robust stability;
- constraint satisfaction in nominal versus uncertain trajectories;
- verified certificate versus empirical performance.

Lyapunov, barrier, reachability and contraction methods may be used only with explicit domain, regularity, model and numerical assumptions. A learned certificate is not trusted until independently checked against the declared model and bounds.

Safety limits, actuator bounds and prohibited states are hard constraints. When safe operation cannot be established, the subsystem returns SAFE_FALLBACK_REQUIRED or ABSTAIN; it does not invent an emergency control command.

## 13. Sampling, latency and resource constraints

Every loop declares sampling interval, worst-case computation budget, observation age limit, communication delay assumptions, jitter, deadline and missed-cycle policy. If compute or data latency exceeds declared limits, the loop must not reuse stale outputs as if current. CPU/memory constraints are explicit. Real-time guarantees cannot be claimed from ordinary best-effort scheduling without appropriate runtime evidence.

## 14. Performance and goal maintenance

Track:
- instantaneous and integrated tracking error;
- overshoot and undershoot;
- settling and recovery time;
- oscillation amplitude/frequency;
- control effort and rate;
- actuator saturation duration;
- constraint margin;
- energy/resource cost;
- robustness under disturbances;
- false alarm and missed fault rates;
- objective satisfaction over a declared time window.

Goal maintenance requires persistence across the specified horizon and tolerance band. A one-time crossing of the setpoint is not sustained achievement. Target changes must be separately authorized and versioned.

## 15. Degraded modes, fallback and recovery

Possible states:
- NORMAL_ESTIMATION
- DEGRADED_OBSERVATION
- ESTIMATOR_UNCERTAIN
- MODEL_MISMATCH
- ACTUATOR_LIMITED
- CONTROL_INFEASIBLE
- STABILITY_UNVERIFIED
- SAFE_FALLBACK_REQUIRED
- HUMAN_REVIEW_REQUIRED
- SHADOW_ONLY
- ABSTAINED

Fallback semantics must be declared by the domain owner. The subsystem may recommend hold, stop, safe-state transition or operator review, but cannot physically perform those actions. Recovery requires fresh observations, fault clearance evidence and a new authorization where applicable.

## 16. Data contracts

### ObjectiveContract
objective_id; version; target_variables[]; reference_trajectory; tolerance_bands; horizon; operating_envelope; hard_constraints[]; performance_metrics[]; acceptance_authority; provenance_ref.

### ObservationRecord
observation_id; source_id; channel_id; timestamp; clock_domain; unit; raw_value_ref; transformed_value; calibration_ref; quality_flags[]; uncertainty; latency; provenance_ref.

### StateEstimate
estimate_id; timestamp; state_vector; covariance_or_bounds; observed_variables[]; latent_variables[]; estimator_ref; innovation_ref; observability_status; confidence_status; provenance_ref.

### ProcessModelBinding
model_id; version; state_variables[]; input_variables[]; disturbance_variables[]; transition_model_ref; observation_model_ref; parameter_bounds; operating_region; validity_domain; validation_evidence[].

### ControllerProposal
proposal_id; controller_family; version; parameter_set; sampling_contract; candidate_input_sequence; predicted_trajectory_ref; constraint_results[]; stability_evidence[]; uncertainty_profile; solver_status; recommendation_status.

### FeedbackCycleRecord
cycle_id; objective_ref; observation_refs[]; state_estimate_ref; residuals[]; diagnosis_refs[]; proposal_refs[]; chosen_simulation_branch; predicted_outcome; observed_outcome; deviation; resource_usage; audit_ref.

### AdaptationProposal
adaptation_id; current_version; proposed_version; parameter_delta; evidence_refs[]; trust_region; expected_benefit; risks[]; rollback_ref; review_status; authorization_ref.

### ControlApproval
approval_id; exact controller/model/sensor/software hashes; process identity; operating envelope; limits; environment; authority; validity interval; interlocks; revocation conditions; signature/evidence_ref.

## 17. Offline-first implementation

Initial implementation remains CPU-friendly and local:
- SQL registries for objectives, channels, observations, model bindings, estimators, controller definitions, cycles, adaptation proposals and reviews;
- append-only observation and decision event records;
- deterministic state-estimation and simulation adapters;
- bounded MPC/search solver interfaces with explicit time budgets;
- interval/covariance support without forcing GPU dependencies;
- reuse AL-272-60 scenario simulation and AL-272-61 goal contracts;
- keep controller adaptation separate from source-code modification.

No PLC, robot, CNC, motor drive, industrial network or physical actuator integration is implemented by this specification.

## 18. Procedures and invariants

40 procedures and 400 invariants:

### AL272-62-01 — Control objective contract
Compile desired trajectories, setpoints, tolerances, operating envelope, horizon, settling requirements and authority into a versioned objective contract.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I001.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to control objective contract).
- **I002.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to control objective contract).
- **I003.** Unknown or stale observations are never silently treated as valid measurements. (applied to control objective contract).
- **I004.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to control objective contract).
- **I005.** Model and controller versions are bound to every computed response. (applied to control objective contract).
- **I006.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to control objective contract).
- **I007.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to control objective contract).
- **I008.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to control objective contract).
- **I009.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to control objective contract).
- **I010.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to control objective contract).

### AL272-62-02 — Plant and process binding
Bind the controlled process to an identified model, boundary conditions, operating regime, interfaces and immutable model version.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I011.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to plant and process binding).
- **I012.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to plant and process binding).
- **I013.** Unknown or stale observations are never silently treated as valid measurements. (applied to plant and process binding).
- **I014.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to plant and process binding).
- **I015.** Model and controller versions are bound to every computed response. (applied to plant and process binding).
- **I016.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to plant and process binding).
- **I017.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to plant and process binding).
- **I018.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to plant and process binding).
- **I019.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to plant and process binding).
- **I020.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to plant and process binding).

### AL272-62-03 — Observation channel registry
Register sensors and observation channels with units, calibration state, sampling period, latency, quality flags and provenance.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I021.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to observation channel registry).
- **I022.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to observation channel registry).
- **I023.** Unknown or stale observations are never silently treated as valid measurements. (applied to observation channel registry).
- **I024.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to observation channel registry).
- **I025.** Model and controller versions are bound to every computed response. (applied to observation channel registry).
- **I026.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to observation channel registry).
- **I027.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to observation channel registry).
- **I028.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to observation channel registry).
- **I029.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to observation channel registry).
- **I030.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to observation channel registry).

### AL272-62-04 — Measurement validation and gating
Check range, rate-of-change, timestamp, calibration, plausibility and cross-sensor consistency before admitting observations.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I031.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to measurement validation and gating).
- **I032.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to measurement validation and gating).
- **I033.** Unknown or stale observations are never silently treated as valid measurements. (applied to measurement validation and gating).
- **I034.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to measurement validation and gating).
- **I035.** Model and controller versions are bound to every computed response. (applied to measurement validation and gating).
- **I036.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to measurement validation and gating).
- **I037.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to measurement validation and gating).
- **I038.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to measurement validation and gating).
- **I039.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to measurement validation and gating).
- **I040.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to measurement validation and gating).

### AL272-62-05 — Time alignment and resampling
Align asynchronous observations using declared clocks, interpolation policy, sample-and-hold semantics and maximum staleness.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I041.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to time alignment and resampling).
- **I042.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to time alignment and resampling).
- **I043.** Unknown or stale observations are never silently treated as valid measurements. (applied to time alignment and resampling).
- **I044.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to time alignment and resampling).
- **I045.** Model and controller versions are bound to every computed response. (applied to time alignment and resampling).
- **I046.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to time alignment and resampling).
- **I047.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to time alignment and resampling).
- **I048.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to time alignment and resampling).
- **I049.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to time alignment and resampling).
- **I050.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to time alignment and resampling).

### AL272-62-06 — State estimation
Estimate hidden state from observations and a process model while retaining covariance, bounds, observability and estimator assumptions.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I051.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to state estimation).
- **I052.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to state estimation).
- **I053.** Unknown or stale observations are never silently treated as valid measurements. (applied to state estimation).
- **I054.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to state estimation).
- **I055.** Model and controller versions are bound to every computed response. (applied to state estimation).
- **I056.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to state estimation).
- **I057.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to state estimation).
- **I058.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to state estimation).
- **I059.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to state estimation).
- **I060.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to state estimation).

### AL272-62-07 — Innovation and residual analysis
Calculate prediction residuals and normalized innovations; track temporal patterns rather than relying on a single threshold.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I061.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to innovation and residual analysis).
- **I062.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to innovation and residual analysis).
- **I063.** Unknown or stale observations are never silently treated as valid measurements. (applied to innovation and residual analysis).
- **I064.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to innovation and residual analysis).
- **I065.** Model and controller versions are bound to every computed response. (applied to innovation and residual analysis).
- **I066.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to innovation and residual analysis).
- **I067.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to innovation and residual analysis).
- **I068.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to innovation and residual analysis).
- **I069.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to innovation and residual analysis).
- **I070.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to innovation and residual analysis).

### AL272-62-08 — Sensor fault isolation
Distinguish outliers, bias, drift, stuck-at, dropout, saturation, delay and common-mode faults; retain competing diagnoses.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I071.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to sensor fault isolation).
- **I072.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to sensor fault isolation).
- **I073.** Unknown or stale observations are never silently treated as valid measurements. (applied to sensor fault isolation).
- **I074.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to sensor fault isolation).
- **I075.** Model and controller versions are bound to every computed response. (applied to sensor fault isolation).
- **I076.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to sensor fault isolation).
- **I077.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to sensor fault isolation).
- **I078.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to sensor fault isolation).
- **I079.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to sensor fault isolation).
- **I080.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to sensor fault isolation).

### AL272-62-09 — Disturbance and regime-change detection
Detect external disturbances and process-regime changes separately from sensor faults and controller-induced effects.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I081.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to disturbance and regime-change detection).
- **I082.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to disturbance and regime-change detection).
- **I083.** Unknown or stale observations are never silently treated as valid measurements. (applied to disturbance and regime-change detection).
- **I084.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to disturbance and regime-change detection).
- **I085.** Model and controller versions are bound to every computed response. (applied to disturbance and regime-change detection).
- **I086.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to disturbance and regime-change detection).
- **I087.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to disturbance and regime-change detection).
- **I088.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to disturbance and regime-change detection).
- **I089.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to disturbance and regime-change detection).
- **I090.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to disturbance and regime-change detection).

### AL272-62-10 — Goal deviation decomposition
Decompose target error into magnitude, direction, rate, duration, affected variables and likely causal contributors.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I091.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to goal deviation decomposition).
- **I092.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to goal deviation decomposition).
- **I093.** Unknown or stale observations are never silently treated as valid measurements. (applied to goal deviation decomposition).
- **I094.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to goal deviation decomposition).
- **I095.** Model and controller versions are bound to every computed response. (applied to goal deviation decomposition).
- **I096.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to goal deviation decomposition).
- **I097.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to goal deviation decomposition).
- **I098.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to goal deviation decomposition).
- **I099.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to goal deviation decomposition).
- **I100.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to goal deviation decomposition).

### AL272-62-11 — Feedback loop construction
Define the closed-loop signal path, sampling semantics, controller boundary, process response and feedback provenance.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I101.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to feedback loop construction).
- **I102.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to feedback loop construction).
- **I103.** Unknown or stale observations are never silently treated as valid measurements. (applied to feedback loop construction).
- **I104.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to feedback loop construction).
- **I105.** Model and controller versions are bound to every computed response. (applied to feedback loop construction).
- **I106.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to feedback loop construction).
- **I107.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to feedback loop construction).
- **I108.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to feedback loop construction).
- **I109.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to feedback loop construction).
- **I110.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to feedback loop construction).

### AL272-62-12 — Controller family selection
Select PID, state feedback, MPC, rule-based, robust or other controller families only when model and operating assumptions justify them.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I111.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to controller family selection).
- **I112.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to controller family selection).
- **I113.** Unknown or stale observations are never silently treated as valid measurements. (applied to controller family selection).
- **I114.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to controller family selection).
- **I115.** Model and controller versions are bound to every computed response. (applied to controller family selection).
- **I116.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to controller family selection).
- **I117.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to controller family selection).
- **I118.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to controller family selection).
- **I119.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to controller family selection).
- **I120.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to controller family selection).

### AL272-62-13 — PID and classical controller execution model
Specify proportional, integral, derivative, filtering, setpoint weighting, bumpless transfer and discrete-time realization.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I121.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to pid and classical controller execution model).
- **I122.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to pid and classical controller execution model).
- **I123.** Unknown or stale observations are never silently treated as valid measurements. (applied to pid and classical controller execution model).
- **I124.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to pid and classical controller execution model).
- **I125.** Model and controller versions are bound to every computed response. (applied to pid and classical controller execution model).
- **I126.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to pid and classical controller execution model).
- **I127.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to pid and classical controller execution model).
- **I128.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to pid and classical controller execution model).
- **I129.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to pid and classical controller execution model).
- **I130.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to pid and classical controller execution model).

### AL272-62-14 — Integral windup prevention
Apply output saturation awareness, clamping or back-calculation and explicit integrator reset/recovery rules.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I131.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to integral windup prevention).
- **I132.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to integral windup prevention).
- **I133.** Unknown or stale observations are never silently treated as valid measurements. (applied to integral windup prevention).
- **I134.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to integral windup prevention).
- **I135.** Model and controller versions are bound to every computed response. (applied to integral windup prevention).
- **I136.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to integral windup prevention).
- **I137.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to integral windup prevention).
- **I138.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to integral windup prevention).
- **I139.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to integral windup prevention).
- **I140.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to integral windup prevention).

### AL272-62-15 — Gain scheduling and operating regions
Select controller parameters by declared operating region with bounded interpolation and transition validation.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I141.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to gain scheduling and operating regions).
- **I142.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to gain scheduling and operating regions).
- **I143.** Unknown or stale observations are never silently treated as valid measurements. (applied to gain scheduling and operating regions).
- **I144.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to gain scheduling and operating regions).
- **I145.** Model and controller versions are bound to every computed response. (applied to gain scheduling and operating regions).
- **I146.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to gain scheduling and operating regions).
- **I147.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to gain scheduling and operating regions).
- **I148.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to gain scheduling and operating regions).
- **I149.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to gain scheduling and operating regions).
- **I150.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to gain scheduling and operating regions).

### AL272-62-16 — Adaptive parameter estimation
Update parameter estimates from informative observations while maintaining confidence bounds and excitation requirements.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I151.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to adaptive parameter estimation).
- **I152.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to adaptive parameter estimation).
- **I153.** Unknown or stale observations are never silently treated as valid measurements. (applied to adaptive parameter estimation).
- **I154.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to adaptive parameter estimation).
- **I155.** Model and controller versions are bound to every computed response. (applied to adaptive parameter estimation).
- **I156.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to adaptive parameter estimation).
- **I157.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to adaptive parameter estimation).
- **I158.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to adaptive parameter estimation).
- **I159.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to adaptive parameter estimation).
- **I160.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to adaptive parameter estimation).

### AL272-62-17 — Controller adaptation governance
Propose parameter changes separately from accepting them; enforce rate limits, trust regions, review and rollback.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I161.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to controller adaptation governance).
- **I162.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to controller adaptation governance).
- **I163.** Unknown or stale observations are never silently treated as valid measurements. (applied to controller adaptation governance).
- **I164.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to controller adaptation governance).
- **I165.** Model and controller versions are bound to every computed response. (applied to controller adaptation governance).
- **I166.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to controller adaptation governance).
- **I167.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to controller adaptation governance).
- **I168.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to controller adaptation governance).
- **I169.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to controller adaptation governance).
- **I170.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to controller adaptation governance).

### AL272-62-18 — Model predictive control cycle
At each sample solve a bounded horizon optimization, apply only the first simulated control increment in the model, then re-estimate.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I171.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to model predictive control cycle).
- **I172.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to model predictive control cycle).
- **I173.** Unknown or stale observations are never silently treated as valid measurements. (applied to model predictive control cycle).
- **I174.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to model predictive control cycle).
- **I175.** Model and controller versions are bound to every computed response. (applied to model predictive control cycle).
- **I176.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to model predictive control cycle).
- **I177.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to model predictive control cycle).
- **I178.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to model predictive control cycle).
- **I179.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to model predictive control cycle).
- **I180.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to model predictive control cycle).

### AL272-62-19 — Robust control under uncertainty
Evaluate controller behavior across bounded model sets, disturbances, state-estimation error and uncertain delays.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I181.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to robust control under uncertainty).
- **I182.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to robust control under uncertainty).
- **I183.** Unknown or stale observations are never silently treated as valid measurements. (applied to robust control under uncertainty).
- **I184.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to robust control under uncertainty).
- **I185.** Model and controller versions are bound to every computed response. (applied to robust control under uncertainty).
- **I186.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to robust control under uncertainty).
- **I187.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to robust control under uncertainty).
- **I188.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to robust control under uncertainty).
- **I189.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to robust control under uncertainty).
- **I190.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to robust control under uncertainty).

### AL272-62-20 — Stability and convergence analysis
Assess equilibrium, tracking, boundedness, transient response and stability conditions for the declared model and controller.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I191.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to stability and convergence analysis).
- **I192.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to stability and convergence analysis).
- **I193.** Unknown or stale observations are never silently treated as valid measurements. (applied to stability and convergence analysis).
- **I194.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to stability and convergence analysis).
- **I195.** Model and controller versions are bound to every computed response. (applied to stability and convergence analysis).
- **I196.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to stability and convergence analysis).
- **I197.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to stability and convergence analysis).
- **I198.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to stability and convergence analysis).
- **I199.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to stability and convergence analysis).
- **I200.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to stability and convergence analysis).

### AL272-62-21 — Safe-set and barrier constraint evaluation
Check whether trajectories remain in declared safe sets using verified barrier/reachability conditions where available.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I201.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to safe-set and barrier constraint evaluation).
- **I202.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to safe-set and barrier constraint evaluation).
- **I203.** Unknown or stale observations are never silently treated as valid measurements. (applied to safe-set and barrier constraint evaluation).
- **I204.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to safe-set and barrier constraint evaluation).
- **I205.** Model and controller versions are bound to every computed response. (applied to safe-set and barrier constraint evaluation).
- **I206.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to safe-set and barrier constraint evaluation).
- **I207.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to safe-set and barrier constraint evaluation).
- **I208.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to safe-set and barrier constraint evaluation).
- **I209.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to safe-set and barrier constraint evaluation).
- **I210.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to safe-set and barrier constraint evaluation).

### AL272-62-22 — Actuator and control authority modeling
Represent amplitude, rate, deadband, backlash, hysteresis, saturation, delay, failure and authority limits.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I211.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to actuator and control authority modeling).
- **I212.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to actuator and control authority modeling).
- **I213.** Unknown or stale observations are never silently treated as valid measurements. (applied to actuator and control authority modeling).
- **I214.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to actuator and control authority modeling).
- **I215.** Model and controller versions are bound to every computed response. (applied to actuator and control authority modeling).
- **I216.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to actuator and control authority modeling).
- **I217.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to actuator and control authority modeling).
- **I218.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to actuator and control authority modeling).
- **I219.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to actuator and control authority modeling).
- **I220.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to actuator and control authority modeling).

### AL272-62-23 — Control allocation and multivariable coupling
Allocate control effort across coupled inputs while accounting for interactions, priorities, constraints and actuator availability.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I221.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to control allocation and multivariable coupling).
- **I222.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to control allocation and multivariable coupling).
- **I223.** Unknown or stale observations are never silently treated as valid measurements. (applied to control allocation and multivariable coupling).
- **I224.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to control allocation and multivariable coupling).
- **I225.** Model and controller versions are bound to every computed response. (applied to control allocation and multivariable coupling).
- **I226.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to control allocation and multivariable coupling).
- **I227.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to control allocation and multivariable coupling).
- **I228.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to control allocation and multivariable coupling).
- **I229.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to control allocation and multivariable coupling).
- **I230.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to control allocation and multivariable coupling).

### AL272-62-24 — Sampling and latency budget management
Choose sampling and computation deadlines consistent with process dynamics, communication delay and estimator/controller assumptions.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I231.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to sampling and latency budget management).
- **I232.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to sampling and latency budget management).
- **I233.** Unknown or stale observations are never silently treated as valid measurements. (applied to sampling and latency budget management).
- **I234.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to sampling and latency budget management).
- **I235.** Model and controller versions are bound to every computed response. (applied to sampling and latency budget management).
- **I236.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to sampling and latency budget management).
- **I237.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to sampling and latency budget management).
- **I238.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to sampling and latency budget management).
- **I239.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to sampling and latency budget management).
- **I240.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to sampling and latency budget management).

### AL272-62-25 — Event-triggered observation scheduling
Schedule additional observations when residuals, uncertainty, risk or state transitions justify them; avoid unnecessary polling.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I241.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to event-triggered observation scheduling).
- **I242.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to event-triggered observation scheduling).
- **I243.** Unknown or stale observations are never silently treated as valid measurements. (applied to event-triggered observation scheduling).
- **I244.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to event-triggered observation scheduling).
- **I245.** Model and controller versions are bound to every computed response. (applied to event-triggered observation scheduling).
- **I246.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to event-triggered observation scheduling).
- **I247.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to event-triggered observation scheduling).
- **I248.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to event-triggered observation scheduling).
- **I249.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to event-triggered observation scheduling).
- **I250.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to event-triggered observation scheduling).

### AL272-62-26 — Feedback quality and loop integrity monitoring
Detect broken feedback paths, stale values, frozen signals, sign errors, unit mismatch and unexpected loop gain changes.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I251.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to feedback quality and loop integrity monitoring).
- **I252.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to feedback quality and loop integrity monitoring).
- **I253.** Unknown or stale observations are never silently treated as valid measurements. (applied to feedback quality and loop integrity monitoring).
- **I254.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to feedback quality and loop integrity monitoring).
- **I255.** Model and controller versions are bound to every computed response. (applied to feedback quality and loop integrity monitoring).
- **I256.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to feedback quality and loop integrity monitoring).
- **I257.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to feedback quality and loop integrity monitoring).
- **I258.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to feedback quality and loop integrity monitoring).
- **I259.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to feedback quality and loop integrity monitoring).
- **I260.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to feedback quality and loop integrity monitoring).

### AL272-62-27 — Closed-loop performance evaluation
Measure tracking error, overshoot, settling time, oscillation, control effort, constraint margin, energy and robustness.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I261.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to closed-loop performance evaluation).
- **I262.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to closed-loop performance evaluation).
- **I263.** Unknown or stale observations are never silently treated as valid measurements. (applied to closed-loop performance evaluation).
- **I264.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to closed-loop performance evaluation).
- **I265.** Model and controller versions are bound to every computed response. (applied to closed-loop performance evaluation).
- **I266.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to closed-loop performance evaluation).
- **I267.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to closed-loop performance evaluation).
- **I268.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to closed-loop performance evaluation).
- **I269.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to closed-loop performance evaluation).
- **I270.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to closed-loop performance evaluation).

### AL272-62-28 — Oscillation and instability diagnosis
Identify sustained, growing, intermittent or coupled oscillations and distinguish process dynamics from controller interaction.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I271.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to oscillation and instability diagnosis).
- **I272.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to oscillation and instability diagnosis).
- **I273.** Unknown or stale observations are never silently treated as valid measurements. (applied to oscillation and instability diagnosis).
- **I274.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to oscillation and instability diagnosis).
- **I275.** Model and controller versions are bound to every computed response. (applied to oscillation and instability diagnosis).
- **I276.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to oscillation and instability diagnosis).
- **I277.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to oscillation and instability diagnosis).
- **I278.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to oscillation and instability diagnosis).
- **I279.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to oscillation and instability diagnosis).
- **I280.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to oscillation and instability diagnosis).

### AL272-62-29 — Degraded-mode and fallback selection
Select a predeclared safe fallback or hold strategy when observations, models, computation or control authority become inadequate.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I281.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to degraded-mode and fallback selection).
- **I282.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to degraded-mode and fallback selection).
- **I283.** Unknown or stale observations are never silently treated as valid measurements. (applied to degraded-mode and fallback selection).
- **I284.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to degraded-mode and fallback selection).
- **I285.** Model and controller versions are bound to every computed response. (applied to degraded-mode and fallback selection).
- **I286.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to degraded-mode and fallback selection).
- **I287.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to degraded-mode and fallback selection).
- **I288.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to degraded-mode and fallback selection).
- **I289.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to degraded-mode and fallback selection).
- **I290.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to degraded-mode and fallback selection).

### AL272-62-30 — Goal maintenance and drift management
Maintain target bands over time, detect slow drift and distinguish legitimate target updates from performance degradation.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I291.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to goal maintenance and drift management).
- **I292.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to goal maintenance and drift management).
- **I293.** Unknown or stale observations are never silently treated as valid measurements. (applied to goal maintenance and drift management).
- **I294.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to goal maintenance and drift management).
- **I295.** Model and controller versions are bound to every computed response. (applied to goal maintenance and drift management).
- **I296.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to goal maintenance and drift management).
- **I297.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to goal maintenance and drift management).
- **I298.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to goal maintenance and drift management).
- **I299.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to goal maintenance and drift management).
- **I300.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to goal maintenance and drift management).

### AL272-62-31 — Simulation and shadow-mode evaluation
Run proposed controllers against isolated simulated or read-only observed trajectories without issuing actuator commands.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I301.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to simulation and shadow-mode evaluation).
- **I302.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to simulation and shadow-mode evaluation).
- **I303.** Unknown or stale observations are never silently treated as valid measurements. (applied to simulation and shadow-mode evaluation).
- **I304.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to simulation and shadow-mode evaluation).
- **I305.** Model and controller versions are bound to every computed response. (applied to simulation and shadow-mode evaluation).
- **I306.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to simulation and shadow-mode evaluation).
- **I307.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to simulation and shadow-mode evaluation).
- **I308.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to simulation and shadow-mode evaluation).
- **I309.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to simulation and shadow-mode evaluation).
- **I310.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to simulation and shadow-mode evaluation).

### AL272-62-32 — Human review and authorization boundary
Bind any real-world control approval to exact controller, process, sensors, limits, software, environment, validity and responsible authority.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I311.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to human review and authorization boundary).
- **I312.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to human review and authorization boundary).
- **I313.** Unknown or stale observations are never silently treated as valid measurements. (applied to human review and authorization boundary).
- **I314.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to human review and authorization boundary).
- **I315.** Model and controller versions are bound to every computed response. (applied to human review and authorization boundary).
- **I316.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to human review and authorization boundary).
- **I317.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to human review and authorization boundary).
- **I318.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to human review and authorization boundary).
- **I319.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to human review and authorization boundary).
- **I320.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to human review and authorization boundary).

### AL272-62-33 — Controlled handoff and independent interlocks
Specify external interlocks, independent safety systems, watchdogs and bounded handoff contracts without implementing actuation.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I321.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to controlled handoff and independent interlocks).
- **I322.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to controlled handoff and independent interlocks).
- **I323.** Unknown or stale observations are never silently treated as valid measurements. (applied to controlled handoff and independent interlocks).
- **I324.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to controlled handoff and independent interlocks).
- **I325.** Model and controller versions are bound to every computed response. (applied to controlled handoff and independent interlocks).
- **I326.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to controlled handoff and independent interlocks).
- **I327.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to controlled handoff and independent interlocks).
- **I328.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to controlled handoff and independent interlocks).
- **I329.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to controlled handoff and independent interlocks).
- **I330.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to controlled handoff and independent interlocks).

### AL272-62-34 — Controller change and rollback lifecycle
Version every model, parameter and controller change; support staged comparison, rollback and dependency invalidation.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I331.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to controller change and rollback lifecycle).
- **I332.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to controller change and rollback lifecycle).
- **I333.** Unknown or stale observations are never silently treated as valid measurements. (applied to controller change and rollback lifecycle).
- **I334.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to controller change and rollback lifecycle).
- **I335.** Model and controller versions are bound to every computed response. (applied to controller change and rollback lifecycle).
- **I336.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to controller change and rollback lifecycle).
- **I337.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to controller change and rollback lifecycle).
- **I338.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to controller change and rollback lifecycle).
- **I339.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to controller change and rollback lifecycle).
- **I340.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to controller change and rollback lifecycle).

### AL272-62-35 — Learning from closed-loop outcomes
Store predicted-versus-observed trajectories, residuals, interventions and failures as governed cases; propose but do not self-authorize updates.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I341.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to learning from closed-loop outcomes).
- **I342.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to learning from closed-loop outcomes).
- **I343.** Unknown or stale observations are never silently treated as valid measurements. (applied to learning from closed-loop outcomes).
- **I344.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to learning from closed-loop outcomes).
- **I345.** Model and controller versions are bound to every computed response. (applied to learning from closed-loop outcomes).
- **I346.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to learning from closed-loop outcomes).
- **I347.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to learning from closed-loop outcomes).
- **I348.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to learning from closed-loop outcomes).
- **I349.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to learning from closed-loop outcomes).
- **I350.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to learning from closed-loop outcomes).

### AL272-62-36 — Resource-bounded real-time scheduling
Bound CPU, memory, execution time, queue depth and deadline misses; degrade safely or abstain when budgets are exceeded.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I351.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to resource-bounded real-time scheduling).
- **I352.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to resource-bounded real-time scheduling).
- **I353.** Unknown or stale observations are never silently treated as valid measurements. (applied to resource-bounded real-time scheduling).
- **I354.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to resource-bounded real-time scheduling).
- **I355.** Model and controller versions are bound to every computed response. (applied to resource-bounded real-time scheduling).
- **I356.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to resource-bounded real-time scheduling).
- **I357.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to resource-bounded real-time scheduling).
- **I358.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to resource-bounded real-time scheduling).
- **I359.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to resource-bounded real-time scheduling).
- **I360.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to resource-bounded real-time scheduling).

### AL272-62-37 — Multi-loop coordination and interaction analysis
Analyze coupled loops, shared resources, cascade structures, cross-loop interference and coordination ownership.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I361.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to multi-loop coordination and interaction analysis).
- **I362.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to multi-loop coordination and interaction analysis).
- **I363.** Unknown or stale observations are never silently treated as valid measurements. (applied to multi-loop coordination and interaction analysis).
- **I364.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to multi-loop coordination and interaction analysis).
- **I365.** Model and controller versions are bound to every computed response. (applied to multi-loop coordination and interaction analysis).
- **I366.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to multi-loop coordination and interaction analysis).
- **I367.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to multi-loop coordination and interaction analysis).
- **I368.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to multi-loop coordination and interaction analysis).
- **I369.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to multi-loop coordination and interaction analysis).
- **I370.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to multi-loop coordination and interaction analysis).

### AL272-62-38 — Audit and deterministic replay
Record exact inputs, timestamps, model/controller versions, estimator state, decisions, numerical settings and replay limitations.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I371.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to audit and deterministic replay).
- **I372.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to audit and deterministic replay).
- **I373.** Unknown or stale observations are never silently treated as valid measurements. (applied to audit and deterministic replay).
- **I374.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to audit and deterministic replay).
- **I375.** Model and controller versions are bound to every computed response. (applied to audit and deterministic replay).
- **I376.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to audit and deterministic replay).
- **I377.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to audit and deterministic replay).
- **I378.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to audit and deterministic replay).
- **I379.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to audit and deterministic replay).
- **I380.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to audit and deterministic replay).

### AL272-62-39 — Portable control experiment package
Package controller, plant, sensor, scenario, calibration, safety and evaluation references for reproducible isolated replay and review.

**Inputs:** objective contract; process/model binding; timestamped observations; estimator/controller versions; operating envelope; safety constraints; uncertainty profile; resource budget. **Outputs:** estimated state and confidence; deviation diagnosis; proposed control response; predicted trajectory; constraint/stability assessment; audit trace; fallback or abstention state. **Failure behavior:** reject, quarantine, degrade, hold, request observation or abstain; never infer permission to actuate.

**Invariants**
- **I381.** Objective and operating envelope are explicit, typed, versioned and measurable. (applied to portable control experiment package).
- **I382.** Every state estimate retains source observations, model assumptions and uncertainty. (applied to portable control experiment package).
- **I383.** Unknown or stale observations are never silently treated as valid measurements. (applied to portable control experiment package).
- **I384.** Controller output is constrained by declared authority, magnitude and rate limits. (applied to portable control experiment package).
- **I385.** Model and controller versions are bound to every computed response. (applied to portable control experiment package).
- **I386.** Prediction, observation, estimation and actuation-command concepts remain distinct. (applied to portable control experiment package).
- **I387.** Safety constraints take precedence over tracking performance and optimization objectives. (applied to portable control experiment package).
- **I388.** Any unsupported condition produces a typed degraded, unknown or abstain result. (applied to portable control experiment package).
- **I389.** Every adaptive change is traceable, bounded, reviewable and reversible where possible. (applied to portable control experiment package).
- **I390.** Simulation and shadow-mode outputs cannot trigger external actuation or canonical state mutation. (applied to portable control experiment package).

## 19. Required implementation modules

1. Objective and operating-envelope validator.
2. Observation/channel registry and timestamp alignment.
3. Measurement quality gate and sensor fault detector.
4. State estimator and uncertainty tracker.
5. Residual/innovation analysis and diagnosis.
6. Disturbance and regime-change detector.
7. Feedback-cycle orchestrator (simulation/shadow only).
8. Controller-family interface and eligibility checker.
9. PID semantics and anti-windup model.
10. Adaptive parameter estimation and governed proposal manager.
11. MPC solver adapter and bounded horizon evaluator.
12. Stability/safety certificate checker.
13. Actuator constraint and multivariable allocation model.
14. Sampling/latency/resource monitor.
15. Event-triggered observation scheduler.
16. Closed-loop performance evaluator.
17. Degraded-mode/fallback recommendation engine.
18. Controller versioning, replay and audit manager.

All modules remain NOT_IMPLEMENTED until source code, fixtures and tests exist.

## 20. Acceptance gates

- Every loop binds to a versioned objective, process model and observation contract.
- Measurements are quality-checked, timestamped and provenance-linked.
- State estimates retain uncertainty and observability limitations.
- Sensor faults, process disturbances and model mismatch remain distinguishable.
- Candidate controller family assumptions are explicit.
- Saturation, rate limits and anti-windup behavior are modeled.
- Adaptive changes are proposals, bounded and reviewable.
- MPC reports feasibility, solver limits and certificate assumptions.
- Stability and safety claims are evidence-backed and scope-limited.
- Sampling, latency and compute deadlines are checked.
- Goal achievement is evaluated over a declared horizon.
- Degraded operation and abstention are explicit.
- Simulation/shadow outputs never actuate equipment or mutate canonical world state.
- Any real-world deployment requires independent system safety engineering and human authorization.

## 21. Open implementation questions

1. Which canonical observation schema and sensor registry already exist?
2. Which estimator is the first supported baseline for linear systems?
3. How will uncertainty be represented uniformly across covariance, interval and bounded-set estimators?
4. Which model classes are eligible for the first MPC adapter?
5. What numerical solver is available locally without GPU or external service?
6. Which stability certificates can be checked with deterministic CPU algorithms?
7. How will sample-time and worst-case execution budgets be measured?
8. Which domain-owned fallback policies can be referenced without embedding unsafe generic actions?
9. How are sensor calibration and clock synchronization evidence represented?
10. What minimum demonstrator can validate a closed-loop simulation while proving that no external output path exists?

## 22. References

- Morato, M. M., & Felix, M. S. (2024). *Data Science and Model Predictive Control: A survey of recent advances on data-driven MPC algorithms*. Journal of Process Control, 144, 103327. https://doi.org/10.1016/j.jprocont.2024.103327
- Berberich, J., & Allgöwer, F. (2024). *An Overview of Systems-Theoretic Guarantees in Data-Driven Model Predictive Control*. Annual Review of Control, Robotics, and Autonomous Systems. https://doi.org/10.1146/annurev-control-030323-024328
- Gutiérrez, A., et al. (2025). *Robust sampled-time control for a class of constrained nonlinear systems: An interval predictor-based MPC approach*. European Journal of Control, 101230. https://doi.org/10.1016/j.ejcon.2025.101230
- Dey, A., & Bhasin, S. (2025). *Adaptive Output Feedback MPC with Guaranteed Stability and Robustness*. arXiv:2502.04048. https://arxiv.org/abs/2502.04048
- *Safe Control With Learned Certificates: A Survey of Neural Lyapunov, Barrier, and Contraction Methods for Robotics and Control* (2023). IEEE Transactions on Robotics. https://doi.org/10.1109/TRO.2022.3232542
- ISA. *PID Controller Specification*. https://www.isa.org/web/acom/article/pid-controller-specification
- National Instruments. *Implementing the PID Algorithm with the PID VIs*. https://www.ni.com/docs/am-et/bundle/labview/page/implementing-the-pid-algorithm-with-the-pid-vis.html
- NASA. *Systems Engineering Handbook, 2.0 Fundamentals of Systems Engineering*. https://www.nasa.gov/reference/2-0-fundamentals-of-systems-engineering/

Research informs the architecture; it is not evidence that IThink has implemented, verified or validated a physical controller.


### AL272-62-40 — Portable closed-loop experiment package and controlled import
Package an isolated feedback experiment with its objective, process model, observation traces, calibration references, estimator/controller versions, disturbances, constraints, uncertainty sets, solver settings, predicted and observed trajectories, review state and provenance. On import, verify integrity and compatibility, quarantine the package and never inherit approval or physical-control authority.

**Inputs:** immutable experiment/cycle records; objective and model bindings; observation and calibration references; controller/estimator versions; safety policy; package schema. **Outputs:** content-addressed experiment package, dependency manifest, compatibility report and quarantined import record. **Failure behavior:** reject incomplete or incompatible packages and preserve diagnostics; no automatic substitution or execution.

**Invariants**
- **I391.** Export preserves exact objective, model, observation and controller versions.
- **I392.** Every referenced artifact is included or declared as an external dependency.
- **I393.** Dependency hashes and schema versions are verified before import.
- **I394.** Missing calibration or provenance is reported as an explicit package defect.
- **I395.** Imported observations remain observations and are never relabeled as estimates.
- **I396.** Imported predictions remain predictions and are never relabeled as measurements.
- **I397.** Controller state and estimator state are preserved with declared serialization semantics.
- **I398.** Import creates a quarantined research artifact, not an operational controller.
- **I399.** Package compatibility includes units, timestamps, model class and safety envelope.
- **I400.** Portable experiment data never transfers approval or actuator authority.
