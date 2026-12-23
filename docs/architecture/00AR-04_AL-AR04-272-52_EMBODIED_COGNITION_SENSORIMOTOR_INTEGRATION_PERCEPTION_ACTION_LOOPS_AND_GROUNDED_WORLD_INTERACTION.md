# AL-AR04-272-52 — Embodied Cognition, Sensorimotor Integration, Perception–Action Loops and Grounded World Interaction

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT_RUN

## 1. Purpose

Define a governed capability that connects sensory observations, internal state estimation, action hypotheses, predicted consequences, authorized execution records and post-action observations. The capability shall support grounded reasoning in software simulation, engineering environments and, only through separately authorized systems, physical environments.

The central contract is a closed evidence loop:

OBSERVE → VALIDATE → ASSOCIATE → ESTIMATE_STATE → FORM_GOAL → GENERATE_ACTION_HYPOTHESES → PREDICT_CONSEQUENCES → EVALUATE → REQUEST_AUTHORITY → EXECUTE_IF_AUTHORIZED → OBSERVE_OUTCOME → COMPARE → LEARN_PROPOSAL.

The loop is not a permission loop. A valid prediction, plan, simulation or action proposal does not authorize execution. Execution is a separate externally governed event, and an action is not considered completed until its outcome is independently observed or otherwise confirmed under a declared verification contract.

## 2. Research basis and epistemic limits

### 2.1 Multisensory causal integration
Multisensory perception must address whether observations arise from a common cause, whether they are temporally/spatially compatible, and how reliable each channel is. The brain does not simply average all sensory channels; causal attribution and context influence integration.

- *How the brain controls decision making in a multisensory world* (2023), Philosophical Transactions of the Royal Society B. https://doi.org/10.1098/rstb.2022.0371
- *Multisensory decisions from self to world* (2023), Philosophical Transactions of the Royal Society B. https://doi.org/10.1098/rstb.2022.0372
- *The integration of action-oriented multisensory information from target and limb within the movement planning and execution* (2023), Neuroscience & Biobehavioral Reviews. https://doi.org/10.1016/j.neubiorev.2023.105228

Design implication: retain modality-specific observations and evaluate common-cause hypotheses before fusion. A shared timestamp or spatial proximity is not sufficient proof that two observations refer to the same event/object.

### 2.2 Perception and goal-directed action
Naturalistic goal-directed action requires simultaneous use of sensory information, cognitive state and motor-related information. This motivates an architecture in which perception, attention, planning and action consequences exchange typed information rather than operating as disconnected one-way stages.

- *Perceptual-Cognitive Integration for Goal-Directed Action in Naturalistic Environments* (2023), Journal of Neuroscience. https://doi.org/10.1523/JNEUROSCI.1373-23.2023
- Rao (2024), *A sensory–motor theory of the neocortex*, Nature Neuroscience. https://doi.org/10.1038/s41593-024-01673-9

Rao's active predictive coding account is a theoretical proposal, not settled consensus. The 2024 review by Hodson, Mehta and Smith reports that empirical support for predictive coding is modest and that active-inference models require further validation:
- Hodson, Mehta & Smith (2024), *The empirical status of predictive coding and active inference*. https://doi.org/10.1016/j.neubiorev.2023.105473

Design implication: implement testable prediction/feedback contracts, not an assumption that predictive coding or active inference is a proven universal brain algorithm.

### 2.3 Visuo-haptic and robot perception
- Navarro-Guerrero et al. (2023), *Visuo-haptic object perception for robots: an overview*, Autonomous Robots. https://doi.org/10.1007/s10514-023-10091-y
- *Sensorial Feedback Contribution to the Sense of Embodiment in Brain–Machine Interfaces: A Systematic Review* (2023). https://doi.org/10.3390/app132413011
- *Impact of supplementary sensory feedback on the control and embodiment in human movement augmentation* (2023), Communications Engineering. https://doi.org/10.1038/s44172-023-00111-1

Design implication: support asynchronous and heterogeneous modalities, modality-specific confidence, calibration and feedback latency. The system must not assume that adding a sensor automatically improves state estimation.

### 2.4 Embodiment is not a software identity claim
Embodied cognition is a family of approaches with different claims about coupling between cognition, body and environment. The architecture borrows operational principles—closed-loop feedback, action-conditioned observations, tool/environment state and sensorimotor contingencies—without asserting that IThink has a biological body, bodily self-consciousness, subjective experience or agency.

## 3. Scope and non-goals

### In scope
- sensor/source observations and modality-specific evidence;
- timestamping, synchronization, calibration and health metadata;
- multisensory association and common-cause hypothesis evaluation;
- modality-preserving and fused state estimates;
- action affordances and action preconditions;
- action hypotheses, effect models and predicted observations;
- simulation and digital-twin interaction;
- action proposal evaluation and authority requests;
- execution event records from authorized external runtimes;
- post-action outcome observation and verification;
- prediction error, causal discrepancy and governed learning proposals;
- tool-mediated interaction and changing tool/agent configuration;
- human-in-the-loop control and safe abstention;
- replayable sensorimotor episodes and trace provenance.

### Out of scope
- autonomous physical actuation or robot motion;
- direct low-level motor controller implementation;
- replacing AL-113 world model or AL-272-51 spatial representation;
- replacing AL-272-37 prediction or AL-272-38 causal reasoning;
- assuming simulation proves real-world safety;
- inferring consciousness, subjective experience, body ownership or biological agency;
- autonomous sensor access, camera/microphone activation or privacy-policy changes;
- autonomous promotion of learned models, algorithms or skills;
- unbounded online adaptation of control policies.

## 4. Canonical ownership and integration

| Concern | Canonical owner |
|---|---|
| World state and entity identity | AL-113 |
| Spatial maps, frames and spatial relations | AL-272-51 |
| Provenance and evidence lifecycle | AL-050 |
| Uncertainty | AL-107 |
| Attention and working context | AL-272-36 |
| Prediction and prediction-error lifecycle | AL-272-37 |
| Causal analysis and interventions | AL-272-38 |
| Scientific experiment design | AL-272-39 |
| Hypothesis lifecycle | AL-131 |
| Memory and sensorimotor episodes | AL-272-50 |
| Planning and goal decomposition | AL-272-34 |
| Metareasoning and resource allocation | AL-272-35 |
| Information acquisition | AL-272-49 |
| Skill identity and ownership | AL-073 / AL-272 |
| Composition contracts | AL-121 |
| Safety authority, safe stop and emergency boundaries | AL-089 and authorized runtime |
| Decommissioning and legacy lifecycle | AL-090 |
| Discrepancy diagnosis | AL-130 |
| Runtime orchestration | AL-028 |

AL-272-52 owns the interaction-loop contracts and their lifecycle coordination only. It must not create parallel world-state, evidence, uncertainty, memory, prediction or authority registries.

## 5. Core typed model

### 5.1 Sensor/source observation
An immutable observation record includes:
- observation ID and source ID;
- modality and sensor/source type;
- raw payload reference or content hash;
- capture timestamp, clock identity and timestamp uncertainty;
- ingestion and processing timestamps;
- sensor pose/frame or logical source context;
- calibration and configuration revision;
- health/quality state;
- field of view or coverage where applicable;
- measurement units and encoding;
- privacy/retention classification;
- provenance and access authorization;
- modality-specific uncertainty.

Raw observation, extracted feature, interpretation and fused estimate are distinct records.

### 5.2 Modality taxonomy
Initial modalities:
- VISUAL_IMAGE / VIDEO;
- AUDIO / ACOUSTIC;
- TACTILE / FORCE / TORQUE;
- PROPRIOCEPTIVE / JOINT_STATE;
- INERTIAL / MOTION;
- RANGE / DEPTH / LIDAR;
- TEMPERATURE / THERMAL;
- PRESSURE / FLOW / PROCESS;
- ELECTRICAL / CURRENT / VOLTAGE;
- TEXT / SYMBOLIC;
- HUMAN_REPORT;
- SOFTWARE_EVENT / API_RESULT;
- SIMULATION_OBSERVATION;
- OTHER_TYPED_MEASUREMENT.

A modality label alone does not establish accuracy, calibration, trust or physical meaning.

### 5.3 Sensor health
States include HEALTHY, DEGRADED, UNCALIBRATED, STALE, SATURATED, BLOCKED, DISCONNECTED, SELF_TEST_FAILED, CONFLICTED and UNKNOWN. Health is time-bound and source-specific.

### 5.4 Perceptual hypothesis
A perceptual hypothesis interprets one or more observations. It includes:
- target entity/concept candidate;
- observation IDs and source spans;
- association/common-cause hypotheses;
- modality contributions;
- assumptions and contextual priors;
- confidence/uncertainty representation;
- competing interpretations;
- evidence required for discrimination;
- validity interval.

Perceptual hypotheses are not canonical facts until routed through canonical owners and their governance.

### 5.5 Estimated state
An estimated state is a versioned projection over evidence and model assumptions. It must preserve:
- state variables and types;
- coordinate frame and units where spatial;
- time of validity;
- estimate method and version;
- observation set and provenance;
- uncertainty and correlations;
- stale/missing dimensions;
- competing estimates;
- known blind spots.

### 5.6 Action specification
An action proposal is typed and immutable, with:
- action identity and version;
- intended goal/effect;
- target entities and environment;
- preconditions;
- required capabilities;
- state assumptions;
- parameter ranges and units;
- predicted effects and observation signatures;
- duration/time horizon;
- resource use;
- reversibility and rollback/compensation model;
- hazards and risk assessment;
- authority class;
- required execution adapter;
- verification contract;
- expiry and invalidation conditions.

Action classes:
- INFORMATIONAL_QUERY;
- OBSERVATION_REQUEST;
- SIMULATION_ONLY;
- DIGITAL_STATE_CHANGE;
- REVERSIBLE_SOFTWARE_ACTION;
- EXTERNAL_SERVICE_ACTION;
- PHYSICAL_CONTROL_ACTION;
- IRREVERSIBLE_OR_HAZARDOUS_ACTION.

Action class is not a risk score. Authority and risk are separately assessed.

### 5.7 Execution record
Only an authorized runtime may produce an execution record. It binds exact action proposal hash, authority token/scope, runtime identity, operator identity where applicable, start/end events, parameters actually used, interlocks, logs, status and returned evidence.

Execution states:
PROPOSED, REVIEW_REQUIRED, AUTHORIZED, REJECTED, EXPIRED, DISPATCHED, ACCEPTED_BY_RUNTIME, RUNNING, COMPLETED_REPORTED, FAILED_REPORTED, ABORTED, SAFE_STOPPED, OUTCOME_UNCONFIRMED, VERIFIED_SUCCESS, VERIFIED_FAILURE, PARTIAL, UNKNOWN.

A runtime's COMPLETED_REPORTED status is not equivalent to VERIFIED_SUCCESS.

### 5.8 Outcome observation
Outcome observations are separate evidence records. They may confirm success, reveal failure, show partial completion, or remain inconclusive. The outcome verifier must state what was observed, by whom/what, with which method and tolerance.

## 6. Sensorimotor loop and state machine

### 6.1 Stages
1. ACQUIRE: obtain authorized observations or read an existing record.
2. VALIDATE: validate source, timestamp, health, calibration, units, schema and integrity.
3. ASSOCIATE: determine candidate identity, common cause, temporal relation and spatial relation.
4. ESTIMATE: produce modality-specific and fused state estimates.
5. ATTEND: select task-relevant state under AL-272-36.
6. GOAL: resolve desired state/knowledge outcome under AL-272-34.
7. GENERATE: create bounded action hypotheses.
8. PREDICT: estimate consequences and expected observations under AL-272-37.
9. EVALUATE: check preconditions, alternatives, risk, reversibility, uncertainty and resource use.
10. AUTHORIZE: route action to the correct human/organizational/runtime authority.
11. DISPATCH: authorized runtime accepts exact approved proposal.
12. MONITOR: observe execution state and safety signals.
13. VERIFY: compare independent outcome observations with declared verification contract.
14. DIAGNOSE: classify discrepancy under AL-130/AL-272-38.
15. LEARN_PROPOSAL: create governed candidate updates to models, skills or procedures; no automatic promotion.

### 6.2 Stage transitions
Every transition has:
- source and target state;
- triggering event;
- preconditions;
- required evidence;
- actor/authority;
- timeout and cancellation behavior;
- failure/abstention outcome;
- audit record.

No stage can skip mandatory authority or verification gates. Re-entry and retries create new attempt identities; they do not overwrite prior events.

### 6.3 Open-loop vs closed-loop
An open-loop action has no outcome feedback during execution. It may be used only where explicitly permitted by the relevant authority and risk policy. Closed-loop control requires fresh feedback, latency bounds, sensor-health checks, controller ownership and safe-stop behavior. AL-272-52 does not implement a real-time control loop.

## 7. Multisensory synchronization and causal association

### 7.1 Time model
Keep capture time, source clock, ingestion time, processing time, decision time and execution time distinct. Clock offset, drift, jitter, latency and timestamp uncertainty are explicit.

### 7.2 Synchronization
Use synchronization windows derived from task dynamics and measurement models. A fixed universal time window is prohibited. Late/out-of-order observations remain available with their original capture time.

### 7.3 Common-cause association
For observations O1…On, generate competing hypotheses:
- same physical source/event;
- different sources/events;
- common environmental cause;
- correlated sensor artifact;
- self-generated consequence of an action;
- unknown association.

Evaluate temporal compatibility, spatial compatibility, modality-specific likelihoods, calibration, sensor independence/dependence and contextual assumptions.

### 7.4 Fusion policy
Fusion may be:
- early/raw-level where justified;
- feature-level;
- state-estimate-level;
- decision-level;
- no fusion, retaining separate modality estimates.

Fusion policy is task- and model-specific. Do not average incompatible quantities or treat correlated sensors as independent evidence. Preserve source-specific estimates and fusion lineage.

### 7.5 Conflict handling
When modalities disagree:
1. retain each source observation;
2. inspect timestamp and frame alignment;
3. inspect calibration and health;
4. evaluate common-cause alternatives;
5. check occlusion, latency, saturation and context;
6. create discrepancy candidates;
7. abstain or request targeted observation if unresolved.

Disagreement is not resolved by majority vote.

## 8. Action-conditioned perception and affordances

### 8.1 Affordance
An affordance is a candidate relation between an agent/tool capability, an object/environment state and a possible action. It is not an intrinsic label alone.

Affordance record includes:
- agent/tool configuration;
- target and environmental context;
- action family;
- geometric/physical preconditions;
- required capability;
- expected effect;
- evidence source;
- uncertainty;
- validity envelope;
- prohibited/unknown conditions.

### 8.2 Tool state
Tools and end effectors are modeled as external entities with identity, configuration, calibration, pose, capability limits, wear/health and attachment state. Tool attachment changes the agent's reachable geometry and sensorimotor mapping; this must be revisioned.

### 8.3 Action-conditioned observation
Predicted observations may depend on a proposed action (e.g. moving a camera viewpoint, changing a simulated light source, querying a software object). Such predictions remain hypotheses until observations arrive.

### 8.4 Active perception
The system may propose information-gathering actions that improve observability, such as selecting another camera view, requesting a measurement or inspecting a model. These are action proposals and require their own authorization/privacy checks.

## 9. Action consequence models

Each effect model declares:
- state variables affected;
- preconditions and applicability;
- mechanism assumptions;
- deterministic/probabilistic/interval/set-valued output type;
- temporal delay and duration;
- side effects and coupled variables;
- resource consumption;
- reversibility and residual effects;
- predicted observation signatures;
- uncertainty and calibration;
- validity domain;
- failure modes and counterexamples;
- source and version.

Separate:
- intended effect;
- predicted effect;
- runtime-reported effect;
- independently observed effect;
- verified outcome.

A model may predict a change without proving causation. Causal interpretation routes through AL-272-38.

## 10. Simulation, digital twins and reality boundary

### 10.1 Simulation-only actions
Simulation may evaluate candidate actions against a declared model snapshot. It must label all generated states as simulated and bind them to model version, parameters, initial conditions, solver, timestep, numerical tolerances and omitted physics.

### 10.2 Sim-to-real gap
Simulation validity is assessed by:
- model-form mismatch;
- parameter uncertainty;
- sensor model mismatch;
- actuator dynamics mismatch;
- friction/contact/material uncertainty;
- timing/latency mismatch;
- environmental variation;
- unmodeled interactions;
- validation coverage.

A successful simulation is not proof of real-world success or safety.

### 10.3 Digital twin
A digital twin is a versioned model linked to a real asset through explicit data interfaces and synchronization evidence. A static CAD model is not automatically a digital twin. A twin's update freshness, identity mapping, calibration and discrepancies must be explicit.

### 10.4 Reality boundary
Simulation observations, generated data and predicted outcomes must never be represented as physical sensor observations. A simulator cannot issue physical authority.

## 11. Authorization and safety architecture

### 11.1 Authority separation
Authorization is a separate signed/scoped record binding:
- exact action proposal hash and version;
- target asset/environment;
- allowed operation;
- parameter and duration bounds;
- operator/approver identity;
- policy and risk assessment revision;
- required interlocks;
- expiry;
- revocation conditions;
- execution adapter identity.

A general approval does not authorize changed parameters, a different asset, a later version or a new operation.

### 11.2 Human review triggers
Require human review when:
- physical or irreversible action is proposed;
- uncertainty exceeds declared limits;
- sensor health is degraded or unknown;
- observations conflict materially;
- action model is outside validated applicability;
- action has external effects;
- privacy-sensitive acquisition is requested;
- unexpected state or hazard is detected;
- rollback is unavailable or uncertain;
- policy explicitly requires approval.

### 11.3 Safe stop
Emergency stop and physical interlocks belong to independently engineered runtime/safety systems (AL-089). The cognitive loop may request stop where interface permits, but it is not the safety controller and must not be the only protective layer.

### 11.4 No autonomous escalation
A failed or blocked action does not authorize the system to try a more powerful, hazardous or differently scoped action. Escalation requires explicit authority.

## 12. Post-action verification and learning

### 12.1 Verification contract
Each action proposal defines:
- expected outcome predicates;
- observation methods;
- tolerance and deadline;
- independent evidence requirements;
- partial-success semantics;
- failure and inconclusive criteria;
- conditions under which verification is impossible.

### 12.2 Outcome classification
Classify:
- VERIFIED_SUCCESS;
- VERIFIED_FAILURE;
- PARTIAL_SUCCESS;
- OUTCOME_UNCONFIRMED;
- MEASUREMENT_FAILURE;
- EXECUTION_FAILURE;
- AUTHORITY_FAILURE;
- ENVIRONMENT_CHANGED;
- MODEL_MISMATCH;
- UNKNOWN.

Do not collapse measurement failure into action failure or runtime report into verified outcome.

### 12.3 Prediction error
Compare predicted and observed outcomes using type-appropriate metrics. Keep prediction error distinct from action execution error, sensor error, state-estimation error and causal-model error. Route prediction evaluation to AL-272-37 and diagnosis to AL-130.

### 12.4 Learning proposals
Generate candidate updates only after:
- source/outcome provenance is complete;
- confounders and alternative explanations are considered;
- applicability envelope is assessed;
- regression and holdout implications are defined;
- model revision and approval requirements are explicit.

Learning proposal does not mutate canonical models or promote skills. AL-131, AL-050, AL-107, AL-073 and relevant owners retain authority.

## 13. Memory and replay

Sensorimotor episodes are stored through AL-272-50 with:
- observations and source hashes;
- state estimate revisions;
- action proposal and approval records;
- runtime events;
- predicted consequences;
- observed outcomes;
- verification report;
- discrepancy and learning proposals;
- privacy and retention policy.

Replay must distinguish deterministic reconstruction from re-execution. Replaying a historical record cannot trigger external actions. Re-execution always requires fresh state validation and fresh authorization.

## 14. Resource and latency contracts

Every loop has explicit budgets for:
- observation ingestion;
- synchronization;
- association;
- state estimation;
- prediction;
- planning;
- monitoring;
- storage;
- network and external service access.

Deadline miss behavior is explicit. A stale prediction or late sensor update must not be treated as current. Hard real-time guarantees cannot be claimed by this architecture document.

## 15. Procedures

### AL272-52-01 — Sensorimotor task classification
Classify task as passive observation, active perception, simulation, software interaction, external service action or physical action.

### AL272-52-02 — Observation contract validation
Validate schema, source, timestamp, modality, units, calibration and provenance.

### AL272-52-03 — Sensor health assessment
Evaluate health state, freshness, saturation, occlusion and self-test evidence.

### AL272-52-04 — Clock and timestamp normalization
Represent source clocks, offsets, drift, jitter and timestamp uncertainty without erasing original timestamps.

### AL272-52-05 — Observation synchronization
Associate observations using task-specific temporal tolerances and preserve late/out-of-order data.

### AL272-52-06 — Modality-specific feature extraction contract
Bind extracted features to raw source observations, model version and uncertainty.

### AL272-52-07 — Cross-modal causal association
Generate competing common-source/event hypotheses and evaluate them under explicit assumptions.

### AL272-52-08 — Modality reliability evaluation
Estimate reliability using calibration, health, context and task-specific performance.

### AL272-52-09 — Multisensory fusion selection
Select early, feature, state, decision-level fusion or no fusion; preserve source-specific outputs.

### AL272-52-10 — Cross-modal conflict diagnosis
Identify temporal, spatial, calibration, identity, occlusion and model causes of disagreement.

### AL272-52-11 — Perceptual hypothesis construction
Generate source-linked candidate interpretations with alternatives and uncertainty.

### AL272-52-12 — State estimation handoff
Create a versioned state-estimate request to AL-113/AL-272-51 without creating a duplicate world model.

### AL272-52-13 — State freshness and observability check
Evaluate missing dimensions, stale estimates, blind spots and identifiability.

### AL272-52-14 — Action affordance discovery
Generate candidate actions from agent/tool capabilities, object properties and context.

### AL272-52-15 — Tool and agent configuration binding
Bind action hypotheses to exact tool, agent, attachment and calibration revisions.

### AL272-52-16 — Goal-to-action decomposition
Route goals to AL-272-34 and produce typed candidate action steps.

### AL272-52-17 — Action precondition validation
Check state, capability, frame, units, resource and environmental preconditions.

### AL272-52-18 — Action hypothesis generation
Generate bounded, versioned alternatives with explicit parameters and intended effects.

### AL272-52-19 — Action consequence prediction
Request version-bound predictions from AL-272-37 and relevant domain models.

### AL272-52-20 — Action-effect model validation
Check applicability, calibration, side effects, reversibility and counterexamples.

### AL272-52-21 — Active perception proposal
Generate information-gathering action proposals with privacy and access boundaries.

### AL272-52-22 — Multi-criteria action evaluation
Compare expected benefit, uncertainty, risk, resources, reversibility and information value separately.

### AL272-52-23 — Action proposal integrity binding
Hash and bind exact action parameters, target, version, assumptions and verification contract.

### AL272-52-24 — Authority classification and routing
Classify authority class and route to the responsible human, organization or runtime authority.

### AL272-52-25 — Human approval request construction
Prepare bounded approval request with consequences, alternatives, hazards and expiry.

### AL272-52-26 — Approval scope validation
Verify exact action hash, asset, parameters, operator, policy revision, expiry and revocation status.

### AL272-52-27 — Execution adapter contract validation
Validate adapter identity, supported operation, interlocks and returned event schema.

### AL272-52-28 — Authorized dispatch handoff
Pass an approved proposal to an external runtime; do not implement actuation here.

### AL272-52-29 — Execution event ingestion
Record runtime acceptance, progress, completion, failure, abort and safe-stop events.

### AL272-52-30 — Execution monitoring contract
Evaluate expected monitoring signals, latency and timeout behavior.

### AL272-52-31 — Post-action observation acquisition
Acquire outcome observations only through authorized sources and preserve original evidence.

### AL272-52-32 — Outcome verification
Evaluate expected predicates, independent evidence, tolerances and partial outcomes.

### AL272-52-33 — Outcome state classification
Distinguish verified success/failure, partial, unconfirmed, measurement failure and unknown.

### AL272-52-34 — Prediction-versus-outcome comparison
Compare predicted and observed state changes under AL-272-37 contracts.

### AL272-52-35 — Action and model discrepancy diagnosis
Route execution, state, sensor, causal and model discrepancies to AL-130/AL-272-38.

### AL272-52-36 — Governed learning proposal generation
Create evidence-bound candidate model/procedure updates without automatic promotion.

### AL272-52-37 — Sensorimotor episode recording
Store observations, state, action, authority, execution and outcome links through AL-272-50.

### AL272-52-38 — Historical loop replay
Reconstruct historical decisions and observations without triggering external actions.

### AL272-52-39 — Fresh-state re-execution gate
Require fresh state, current policy and new authorization before any re-execution.

### AL272-52-40 — Simulation/reality boundary enforcement
Prevent simulated observations and outcomes from entering physical evidence as if observed.

### AL272-52-41 — Safe-stop and emergency authority routing
Route emergency conditions to AL-089 and independent runtime safeguards.

### AL272-52-42 — Resource and deadline management
Apply bounded compute, latency, storage and network budgets with explicit timeout behavior.

### AL272-52-43 — Privacy and sensor-access governance
Check consent, purpose, access scope, retention and data minimization before acquisition.

### AL272-52-44 — Loop quality and calibration evaluation
Evaluate calibration, fusion, state estimation, prediction and outcome verification separately.

### AL272-52-45 — Interaction-loop ownership audit
Verify canonical owner routing and prohibit duplicate stores or bypassed authorities.

## 16. Invariants

1. Every observation has immutable identity.
2. Every observation binds a source.
3. Every observation declares modality.
4. Every observation preserves original capture timestamp.
5. Every observation identifies its clock where available.
6. Timestamp uncertainty is represented where known.
7. Ingestion time is distinct from capture time.
8. Processing time is distinct from capture time.
9. Decision time is distinct from capture time.
10. Execution time is distinct from capture time.
11. Raw observation is distinct from extracted feature.
12. Extracted feature is distinct from interpretation.
13. Interpretation is distinct from canonical fact.
14. Observation provenance is mandatory.
15. Observation integrity is checked.
16. Sensor calibration revision is retained.
17. Sensor configuration revision is retained.
18. Sensor health is time-bound.
19. Unknown sensor health is not healthy by default.
20. Stale observation is not current.
21. Saturated sensor output is flagged.
22. Occluded sensor output is flagged where detectable.
23. Missing observation is not a negative observation.
24. Measurement failure is distinct from environmental absence.
25. Units are explicit for quantitative observations.
26. Coordinate frame is explicit for spatial observations.
27. Privacy/retention classification is preserved.
28. Sensor acquisition requires appropriate access authority.
29. Camera/microphone access is not inferred from task intent.
30. No unauthorized sensor activation occurs.
31. Modality identity is explicit.
32. Modality-specific uncertainty is retained.
33. Modality-specific estimate is retained after fusion.
34. Sensor reliability is task-specific.
35. Sensor reliability is not inferred from modality name.
36. Sensor independence is not assumed.
37. Correlated observations are not counted as independent evidence.
38. Common-cause association is a hypothesis.
39. Shared timestamp does not prove common cause.
40. Spatial proximity does not prove common cause.
41. Similar signal shape does not prove common cause.
42. Temporal synchronization uses task-specific tolerance.
43. Universal fixed synchronization window is prohibited.
44. Clock offset is represented.
45. Clock drift is represented where relevant.
46. Jitter is represented where relevant.
47. Late observations preserve original timestamps.
48. Out-of-order observations do not rewrite event history.
49. Association alternatives are preserved.
50. Self-generated sensory consequences are considered.
51. Sensor artifact is a competing explanation.
52. Fusion method is declared.
53. Fusion version is declared.
54. Fusion input set is immutable and inspectable.
55. Fusion output binds exact inputs.
56. Fusion preserves source lineage.
57. Fusion preserves uncertainty.
58. Fusion accounts for correlation where known.
59. Incompatible quantities are not averaged.
60. Conflicting modalities are not resolved by majority vote.
61. No-fusion is an allowed result.
62. Fusion may be deferred pending more evidence.
63. Fusion output is not automatically canonical truth.
64. Perceptual hypothesis preserves alternatives.
65. Perceptual hypothesis preserves assumptions.
66. Perceptual hypothesis preserves uncertainty.
67. Perceptual hypothesis binds exact observations.
68. Perceptual hypothesis has temporal scope.
69. Perceptual hypothesis is not a source observation.
70. Model-generated feature is not independent sensor evidence.
71. State estimate is versioned.
72. State estimate binds input observations.
73. State estimate binds model revision.
74. State estimate binds coordinate frame and units where relevant.
75. State estimate preserves uncertainty.
76. State estimate identifies missing dimensions.
77. State estimate identifies stale dimensions.
78. State estimate identifies blind spots where known.
79. State estimate may retain multiple hypotheses.
80. State estimate is not ground truth by default.
81. State estimation routes through AL-113.
82. Spatial state routes through AL-272-51.
83. No duplicate canonical world model is created.
84. Attention selection routes through AL-272-36.
85. Goal decomposition routes through AL-272-34.
86. Prediction routes through AL-272-37.
87. Causal inference routes through AL-272-38.
88. Provenance routes through AL-050.
89. Uncertainty routes through AL-107.
90. Memory routes through AL-272-50.
91. Resource allocation routes through AL-272-35.
92. Information acquisition routes through AL-272-49.
93. Action proposal is immutable and versioned.
94. Action proposal binds intended goal.
95. Action proposal binds target identity.
96. Action proposal binds environment.
97. Action proposal binds parameters.
98. Action parameter units are explicit.
99. Action preconditions are explicit.
100. Action capability requirements are explicit.
101. Action assumptions are explicit.
102. Action predicted effects are explicit.
103. Action side effects are explicit where known.
104. Action temporal horizon is explicit.
105. Action resource costs are explicit.
106. Action reversibility is assessed.
107. Compensation/rollback semantics are explicit where applicable.
108. Action failure modes are recorded.
109. Action expiry is explicit.
110. Action invalidation conditions are explicit.
111. Action verification contract is mandatory.
112. Action class is explicit.
113. Action class is not a risk score.
114. Risk and authority are separately evaluated.
115. Affordance is relational, not an intrinsic object label.
116. Affordance binds agent/tool configuration.
117. Affordance binds environment context.
118. Affordance binds action family.
119. Affordance has applicability limits.
120. Affordance uncertainty is retained.
121. Tool identity is explicit.
122. Tool configuration revision is explicit.
123. Tool calibration is explicit.
124. Tool health is explicit.
125. Tool attachment state is explicit.
126. Tool capability limits are explicit.
127. Tool wear/condition is retained where available.
128. Tool change invalidates affected action assumptions.
129. Agent configuration is versioned.
130. Tool geometry updates spatial envelope.
131. Action-conditioned observation is a prediction until observed.
132. Active perception is an action proposal.
133. Active perception has privacy constraints.
134. Active perception has resource constraints.
135. Active perception has authorization constraints.
136. Observation request does not guarantee observation availability.
137. Action consequence model has version.
138. Action consequence model declares applicability.
139. Action consequence model declares preconditions.
140. Action consequence model declares affected state variables.
141. Action consequence model declares output uncertainty.
142. Action consequence model declares temporal delay.
143. Action consequence model declares duration.
144. Action consequence model declares side effects.
145. Action consequence model declares resource use.
146. Action consequence model declares reversibility.
147. Action consequence model declares predicted observations.
148. Action consequence model declares calibration.
149. Action consequence model declares failure modes.
150. Action consequence model preserves counterexamples.
151. Intended effect is distinct from predicted effect.
152. Predicted effect is distinct from runtime-reported effect.
153. Runtime-reported effect is distinct from observed effect.
154. Observed effect is distinct from verified outcome.
155. Predicted change does not prove causation.
156. Causal claims route through AL-272-38.
157. Simulation model identity is explicit.
158. Simulation version is explicit.
159. Initial conditions are explicit.
160. Parameters are explicit.
161. Solver/version is explicit where applicable.
162. Timestep is explicit where applicable.
163. Numerical tolerance is explicit.
164. Omitted physics is declared.
165. Simulated state is tagged as simulated.
166. Simulated observation is not physical observation.
167. Simulated outcome is not physical evidence.
168. Simulation success does not prove real-world success.
169. Simulation success does not prove real-world safety.
170. Sim-to-real gap is assessed.
171. Model-form mismatch is considered.
172. Parameter uncertainty is considered.
173. Sensor mismatch is considered.
174. Actuator mismatch is considered.
175. Timing/latency mismatch is considered.
176. Environmental variation is considered.
177. Unmodeled interaction remains possible.
178. Digital twin binds real asset identity.
179. Digital twin binds model revision.
180. Digital twin binds data interface.
181. Digital twin synchronization evidence is explicit.
182. Twin freshness is explicit.
183. Static CAD is not automatically a digital twin.
184. Twin discrepancy is retained.
185. Simulation cannot issue physical authority.
186. Authorization is a separate record.
187. Authorization binds exact action hash.
188. Authorization binds action version.
189. Authorization binds target asset/environment.
190. Authorization binds allowed operation.
191. Authorization binds parameter bounds.
192. Authorization binds duration bounds.
193. Authorization binds approver/operator identity.
194. Authorization binds policy revision.
195. Authorization binds expiry.
196. Authorization binds revocation conditions.
197. Authorization binds execution adapter.
198. Changed parameters invalidate approval unless explicitly covered.
199. Changed target invalidates approval.
200. Changed action version invalidates approval.
201. Expired approval is invalid.
202. Revoked approval is invalid.
203. General approval does not authorize arbitrary future actions.
204. Successful simulation is not approval.
205. Prior execution is not approval for replay.
206. Failed action does not authorize escalation.
207. Physical action requires independent authority.
208. Irreversible action requires applicable human review.
209. Hazardous action requires applicable safety review.
210. External side effect requires applicable authorization.
211. Privacy-sensitive sensing requires applicable permission.
212. Uncertainty beyond limit triggers review/abstention.
213. Degraded sensor may block action.
214. Material sensor conflict triggers review.
215. Out-of-domain action model triggers review.
216. Missing rollback may trigger review.
217. Runtime interlocks are independent.
218. Safe stop belongs to AL-089/authorized runtime.
219. Cognitive loop is not the safety controller.
220. Cognitive loop is not the only protective layer.
221. No automatic physical actuation is implemented here.
222. No autonomous escalation of action authority occurs.
223. Dispatch requires valid scoped approval.
224. Dispatch binds exact approved proposal.
225. Runtime identity is recorded.
226. Runtime acceptance is distinct from completion.
227. Runtime completion report is not verified success.
228. Runtime failure report is preserved.
229. Runtime abort is preserved.
230. Safe-stop event is preserved.
231. Actual parameters are recorded.
232. Execution start/end events are recorded.
233. Monitoring signals are recorded.
234. Missing runtime event is not inferred as success.
235. Duplicate dispatch is prevented or explicitly identified.
236. Retry has a new attempt identity.
237. Retry does not overwrite prior attempt.
238. Execution event order is preserved.
239. Execution event timestamps retain clock metadata.
240. Monitoring deadline is explicit.
241. Monitoring latency is evaluated.
242. Deadline miss has explicit behavior.
243. Stale feedback is not treated as current.
244. Loss of feedback triggers defined safe behavior in the external runtime.
245. Outcome observation is a separate evidence record.
246. Outcome observation binds source.
247. Outcome observation binds time.
248. Outcome observation binds method.
249. Outcome observation binds tolerance.
250. Verification contract declares predicates.
251. Verification contract declares deadline.
252. Verification contract declares evidence requirements.
253. Verification contract declares partial-success semantics.
254. Verification contract declares inconclusive conditions.
255. Verification method is independent where required.
256. Verification coverage is explicit.
257. VERIFIED_SUCCESS requires evidence.
258. VERIFIED_FAILURE requires evidence.
259. PARTIAL_SUCCESS is distinct.
260. OUTCOME_UNCONFIRMED is distinct.
261. MEASUREMENT_FAILURE is distinct.
262. EXECUTION_FAILURE is distinct.
263. AUTHORITY_FAILURE is distinct.
264. ENVIRONMENT_CHANGED is distinct.
265. MODEL_MISMATCH is distinct.
266. UNKNOWN remains an allowed outcome.
267. Runtime-reported success alone is insufficient.
268. Missing feedback is not success.
269. Measurement failure is not action failure.
270. Partial result is not full success.
271. Verification does not silently change action scope.
272. Prediction error is distinct from execution error.
273. Execution error is distinct from sensor error.
274. Sensor error is distinct from state-estimation error.
275. State-estimation error is distinct from causal-model error.
276. Prediction comparison uses type-appropriate metrics.
277. Prediction comparison binds model revision.
278. Prediction comparison binds action version.
279. Prediction comparison binds observation set.
280. Prediction evaluation routes through AL-272-37.
281. Discrepancy diagnosis routes through AL-130.
282. Causal discrepancy routes through AL-272-38.
283. Alternative explanations are preserved.
284. Confounding is considered.
285. Environmental change is considered.
286. Sensor drift is considered.
287. Model applicability change is considered.
288. Learning proposal binds full evidence lineage.
289. Learning proposal preserves negative outcomes.
290. Learning proposal states applicability envelope.
291. Learning proposal states regression obligations.
292. Learning proposal states holdout requirements.
293. Learning proposal has immutable identity.
294. Learning proposal is not canonical model mutation.
295. Learning proposal is not skill promotion.
296. Skill registry remains AL-073 governed.
297. Hypothesis lifecycle remains AL-131 governed.
298. Evidence lifecycle remains AL-050 governed.
299. Uncertainty remains AL-107 governed.
300. No autonomous policy mutation occurs.
301. No autonomous controller gain update occurs.
302. No autonomous threshold update occurs.
303. No autonomous action privilege expansion occurs.
304. Sensorimotor episode is stored through AL-272-50.
305. Episode links observations.
306. Episode links state estimate revisions.
307. Episode links action proposal.
308. Episode links authority record.
309. Episode links runtime events.
310. Episode links predicted consequences.
311. Episode links outcome observations.
312. Episode links verification report.
313. Episode links discrepancy and learning proposals.
314. Privacy/retention policy is preserved.
315. Historical replay is read-only.
316. Historical replay cannot dispatch an action.
317. Re-execution requires fresh state.
318. Re-execution requires fresh policy check.
319. Re-execution requires new scoped authorization.
320. Replay preserves original event order and versions.
321. Replay distinguishes deterministic reconstruction from execution.
322. Access to historical sensor data is governed.
323. Data minimization is applied where appropriate.
324. Retention expiry is respected.
325. Resource budget is explicit for every loop stage.
326. Compute budget is bounded.
327. Storage budget is bounded.
328. Network budget is bounded.
329. Latency budget is explicit.
330. Deadline miss behavior is explicit.
331. Hard real-time guarantees are not claimed without evidence.
332. Resource exhaustion causes safe abstention/degradation.
333. Low-priority reasoning cannot starve safety monitoring.
334. Attention routing remains AL-272-36 governed.
335. Metareasoning remains AL-272-35 governed.
336. No hidden external network access is assumed.
337. External API action is separately authorized.
338. Connector/runtime result is treated as external evidence with provenance.
339. Every state transition is auditable.
340. Every transition records actor/authority.
341. Every transition records triggering event.
342. Every transition records preconditions.
343. Every transition records failure/abstention path.
344. Mandatory stages cannot be silently skipped.
345. Retries have bounded policy.
346. Cancellation is represented.
347. Expiry is represented.
348. Invalidated proposals cannot execute.
349. Action proposal hash is stable over exact content.
350. Approval cannot be reused for a different hash.
351. Action parameter mutation creates a new proposal.
352. Model revision change may invalidate proposal.
353. Environment revision change may invalidate proposal.
354. Tool configuration change may invalidate proposal.
355. State freshness is rechecked before dispatch.
356. Human approval is explicit and recorded.
357. Silence is not approval.
358. Ambiguous approval is not approval.
359. Approval scope is not broadened by inference.
360. Safety policy overrides optimization preference.
361. Reversibility does not eliminate risk.
362. Compensation action requires its own authority where applicable.
363. Stop request is not proof that motion stopped.
364. Stop confirmation requires runtime evidence.
365. No action is reported as completed without execution evidence.
366. No action is reported as successful without outcome verification.
367. No physical observation is fabricated from simulation.
368. No simulated state is promoted to real state.
369. No canonical fact is promoted automatically.
370. No algorithm is promoted automatically.
371. No skill is activated automatically.
372. No device is activated automatically.
373. No physical experiment is initiated by this specification.
374. No external sensor is accessed without authority.
375. No machine is actuated by this specification.
376. No safety-critical operation bypasses independent gates.
377. Every action proposal exposes its assumptions.
378. Every prediction exposes its model revision.
379. Every outcome exposes its evidence lineage.
380. Every unresolved conflict remains visible.
381. Every abstention has a reason code.
382. Every failure has a typed status.
383. Every unknown remains distinguishable from false.
384. Every sensor channel can be disabled by policy.
385. Every external action is bounded by scope and expiry.
386. Every action has a defined invalidation path.
387. Every interaction loop has a termination condition.
388. Every loop avoids unbounded self-triggering.
389. Feedback loops include oscillation/chattering checks where relevant.
390. Adaptive updates are separated from runtime control.
391. A controller stability claim requires its own analysis and evidence.
392. A learned policy is not assumed stable.
393. A simulation controller is not assumed safe on hardware.
394. Human override remains available where required.
395. Safe-state semantics are defined by the external system.
396. Tool/environment state changes are revisioned.
397. The system distinguishes self-generated from externally generated events.
398. Self-generated event classification is evidence-based.
399. Source identity does not imply source correctness.
400. Implementation, fixture, test and CI status are reported separately.

## 17. Acceptance criteria

- Observations, features, interpretations, state estimates and canonical facts are distinct.
- Multimodal fusion supports common-cause alternatives, source reliability and conflict preservation.
- Action proposals are typed, versioned, bounded and linked to consequence/verification models.
- Simulation and physical reality remain strictly separated.
- Authority is bound to the exact action hash, target, parameters, policy and expiry.
- Runtime reports and verified outcomes are separate.
- Failed, partial, inconclusive and measurement-failure outcomes remain distinct.
- Historical replay cannot execute actions.
- Learning produces governed proposals only.
- Safety authority remains outside the cognitive loop.

## 18. Open implementation questions

1. Which existing IThink observation/event schemas can be reused without creating a parallel evidence store?
2. Which canonical SQL tables represent source clocks, calibration revisions and sensor health?
3. Which MIR interfaces expose simulation-only operations versus physical control?
4. Which existing execution adapters expose exact approval and action-hash binding?
5. How are human approval records represented and revoked?
6. What constitutes independent outcome verification for each target domain?
7. How are partial and ambiguous execution outcomes stored?
8. Which sensor modalities are initially supported by actual hardware and software?
9. How are camera, microphone and other privacy-sensitive acquisition permissions represented?
10. Which clock synchronization guarantees are available on target hardware?
11. How are sensor calibration and tool configuration changes versioned?
12. What latency and resource limits apply to the first software-only interaction loop?
13. Which simulation environment can provide deterministic replay fixtures?
14. How will sim-to-real validation be separated from simulation correctness?
15. Which authority owns any future physical robot or machine integration?

Before implementation, inspect AL-028, AL-050, AL-089, AL-113, AL-130, AL-131, AL-272-34 through AL-272-51 and existing event/SQL schemas. Implement a software-only or simulation-only vertical slice first. No physical operation is authorized.

## 19. References

- *How the brain controls decision making in a multisensory world* (2023). https://doi.org/10.1098/rstb.2022.0371
- *Multisensory decisions from self to world* (2023). https://doi.org/10.1098/rstb.2022.0372
- *The integration of action-oriented multisensory information from target and limb within the movement planning and execution* (2023). https://doi.org/10.1016/j.neubiorev.2023.105228
- *Perceptual-Cognitive Integration for Goal-Directed Action in Naturalistic Environments* (2023). https://doi.org/10.1523/JNEUROSCI.1373-23.2023
- Rao (2024), *A sensory–motor theory of the neocortex*. https://doi.org/10.1038/s41593-024-01673-9
- Hodson, Mehta & Smith (2024), *The empirical status of predictive coding and active inference*. https://doi.org/10.1016/j.neubiorev.2023.105473
- Navarro-Guerrero et al. (2023), *Visuo-haptic object perception for robots: an overview*. https://doi.org/10.1007/s10514-023-10091-y
- Tomás, Pais-Vieira & Pais-Vieira (2023), *Sensorial Feedback Contribution to the Sense of Embodiment in Brain–Machine Interfaces: A Systematic Review*. https://doi.org/10.3390/app132413011
- *Impact of supplementary sensory feedback on the control and embodiment in human movement augmentation* (2023). https://doi.org/10.1038/s44172-023-00111-1
- Kirsch & Kunde (2023), *On the Role of Interoception in Body and Object Perception*. https://doi.org/10.1177/17456916221096138

These sources motivate testable design principles; they do not validate this IThink architecture, prove a universal theory of cognition, or establish consciousness or agency in software.
