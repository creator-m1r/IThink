# AL-AR04-523 — Dynamic World Models, Temporal State Evolution and Predictive Simulation

**Identifier:** AL-AR04-523 · **Version:** 1.0 · **Date:** 2026-12-23  
**Maturity:** L1 — research-informed documentary architecture; no implementation or empirical validation is claimed.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Dependency:** AL-AR04-522 (PR #288, Draft, unmerged), itself dependent on AL-AR04-521.  
**Architectural placement:** temporal/dynamic reasoning layer of the single canonical world model; not a second world model, duplicate entity registry or competing memory.

## 1. Purpose

AL-523 specifies how the unified IThink mind represents the world as entities and systems whose states evolve over time; preserves observations and event histories; estimates present state from incomplete, noisy or asynchronous evidence; models state transitions and ongoing processes; predicts possible future trajectories; simulates conditional scenarios; compares forecasts with subsequent observations; and converts prediction errors into qualified learning signals.

The system must answer, with explicit temporal scope:
- What was observed, and when did it happen?
- What is the best-supported estimate of the current state?
- Which parts of that state are directly observed, inferred, latent, stale or unknown?
- What events and processes changed the state?
- Which transition model explains the observed evolution?
- What future trajectories are plausible under specified conditions?
- What assumptions, disturbances and interventions produce each scenario?
- How uncertain is each predicted variable and event?
- What happened after the prediction, and how did the forecast perform?
- Which model revision is justified by the prediction error, and which alternatives remain?

**Central rule:** an observation, event, estimated state, predicted state, simulated scenario and counterfactual state are distinct epistemic objects. They MUST NOT be collapsed into one current-fact record.

## 2. Scope and authority boundaries

AL-523 owns temporal state-transition representation, state estimation contracts, event-time reasoning, dynamic model records, trajectory forecasting, scenario simulation contracts, forecast registration, forecast verification and prediction-error routing. It does not own canonical world truth, causal claim adjudication, evidence synthesis, hypothesis lifecycle, execution authorization or autonomous physical control.

| Owner | Retained authority | AL-523 interface |
|---|---|---|
| AL-113 | Canonical factual world/context state | AL-523 proposes revision-pinned temporal state estimates; AL-113 decides canonical state changes |
| AL-522 | Causal knowledge, mechanism models and intervention semantics | AL-523 consumes causal structure and produces time-indexed causal trajectories; it cannot invent causal edges |
| AL-521 | Contradiction episodes and contextual reconciliation | Receives conflicting observations, event orderings, state estimates and forecasts |
| AL-520 | Cumulative evidence synthesis and dependence | Supplies evidence reliability, lineage and study/data dependence |
| AL-519 | Hypothesis generation and discriminating tests | Receives prediction-derived hypotheses and test proposals |
| AL-512 | Reality correspondence and claim/evidence qualification | Qualifies observation, forecast verification and world correspondence |
| AL-041 / AL-435 | Scientific interpretation, model adequacy and epistemic state | Review model fit, forecast limits and epistemic state changes |
| AL-477 | Scientific/mechanistic model validity | Reviews dynamic mechanism adequacy and model revisions |
| AL-437 | Abstraction/generalization | Reviews temporal patterns transferred across domains |
| AL-436 / AL-209 | Semantics and representation correspondence | Resolve identity, units, temporal predicates and measurement mapping |
| AL-514 | Contextual property significance | Determines which temporal/contextual variables matter for a task |
| AL-518 | Transfer and counterfactual assessment | Reviews transfer and alternative-history claims; AL-523 owns time-indexed trajectory mechanics |
| AL-144 | Execution provenance | Records actual actions and events, distinguishing them from forecasts and simulations |
| Domain owners | Safety and operational authorization | Approve any real-world experiment or action |

AL-523 MUST reuse the shared world model, entity identity, semantic contracts, provenance, source qualification and epistemic state. A temporal view, state cache, forecast ledger or simulation branch is a projection/record family under the unified architecture, not an independent source of truth.

## 3. Temporal ontology

Every time-bearing assertion MUST declare which temporal meaning it uses. At minimum distinguish:

1. **Event time:** when the described event occurred in the modeled world.
2. **Valid time:** interval during which a fact/state is considered applicable in the world.
3. **Observation time:** when a sensor, person or system observed/recorded it.
4. **Ingestion/transaction time:** when the information entered the knowledge system.
5. **Publication time:** when a source made a report available.
6. **Forecast issue time:** when a prediction was created and frozen.
7. **Forecast target time/interval:** the future instant or horizon to which the prediction applies.
8. **Simulation time:** the internal time coordinate of a simulated trajectory.
9. **Execution time:** when an authorized real action was actually carried out.
10. **Revision time:** when a model, assertion or interpretation changed.

These timestamps are not interchangeable. Late-arriving evidence MUST NOT rewrite the original observation time or forecast issue time. Corrections create new revisions with explicit lineage. Time zones, calendar systems, monotonic clocks, clock drift, leap seconds, precision, resolution and timestamp uncertainty MUST be handled according to the domain contract.

### 3.1 Interval and order semantics

Time may be exact, interval-valued, partially ordered, relative, periodic, event-triggered or unknown. The system MUST distinguish:
- before, after, overlaps, during, starts, finishes, meets and equal relations;
- known order from inferred order;
- simultaneous within measurement resolution from exact simultaneity;
- causal order from mere temporal order;
- event occurrence from event detection;
- state interval from point observation;
- recurrence from persistence;
- absence of event evidence from evidence that no event occurred.

When timestamps are uncertain or clocks are unsynchronized, represent an interval or order constraint; do not fabricate a total order.

## 4. Canonical temporal state model

The unified world model represents an entity/system through revisioned state assertions and transitions. A **Temporal State Record (TSR)** contains:
- stable entity/system identity and world-model reference;
- state-variable identity, semantic definition and unit;
- value or value distribution/range/set;
- state validity interval and temporal granularity;
- observation references and measurement process;
- provenance, source and instrument metadata;
- observed/inferred/latent/estimated/unknown status;
- confidence/uncertainty decomposition where meaningful;
- context and boundary conditions;
- state model and model revision;
- dependencies on prior state and events;
- contradictions, alternative estimates and supersession lineage;
- authorization and sensitivity classification where applicable.

A state is not merely the latest database row. It is a scoped, time-indexed claim about a system. A current-state estimate MUST preserve its supporting observations, model assumptions, alternatives, age and uncertainty.

### 4.1 State dimensions

State variables may be:
- discrete symbolic modes;
- continuous physical or abstract quantities;
- categorical or ordinal states;
- relational configurations;
- set-valued or interval-valued states;
- probabilistic belief distributions;
- hybrid combinations of discrete modes and continuous dynamics;
- structured object/part states and graph topology;
- latent variables inferred from observation histories.

The representation MUST declare whether a variable is directly observable, derived, latent or only partially observable. A compact latent representation MUST NOT silently replace human-readable semantic state descriptions or canonical entity identity.

### 4.2 Partial observability and belief state

When the true state is not fully observable, the system maintains a **Belief State Record (BSR)**: a distribution, set of possibilities, interval or structured uncertainty over possible states, conditioned on an explicit evidence history and model. The representation may be symbolic, probabilistic, interval-valued or hybrid.

A belief state is not the world state. It MUST retain:
- evidence history and cutoff time;
- transition and observation model versions;
- uncertainty type and calibration status;
- competing hypotheses/modes;
- unobservable dimensions;
- missingness and sensor failure assumptions;
- update/revision lineage.

Do not force a point estimate when the evidence supports multiple states. Do not equate lack of observation with zero, false or unchanged.

## 5. Events, processes and state transitions

An **Event Record** represents a bounded occurrence or change with:
- event identity and type;
- participating entities and roles;
- start/end or uncertain temporal bounds;
- location/context/system boundary;
- preconditions and postconditions, if supported;
- observations and sources;
- causal links, if qualified under AL-522;
- effects on state variables;
- event detection time and reporting delay;
- uncertainty, conflict and revision history.

A **Process Record** represents an ongoing temporally extended activity or mechanism with phases, duration, rate, resource flows, constraints, interruptions, recurrence and completion criteria. Events and processes are not synonyms: a process may contain events; an event may initiate, interrupt or terminate a process.

A **State Transition Record (STR)** specifies:
- source state or state region;
- transition condition/event/input;
- target state or distribution;
- transition time/duration;
- transition model version;
- causal status and assumptions;
- allowed, observed, predicted or simulated status;
- transition uncertainty;
- reversibility and recovery conditions;
- evidence and owner review.

Transitions can be deterministic, stochastic, rule-based, continuous, discrete, hybrid, delayed, history-dependent or context-dependent. Transition rules MUST state their domain and validity conditions.

## 6. Dynamic model record

A **Dynamic Model Record (DMR)** MUST include:
- model identity, revision and owner;
- target system, variables and boundary;
- state representation and observation mapping;
- transition function or law;
- exogenous inputs, controls and disturbances;
- stochastic process/noise assumptions;
- temporal granularity and solver/sampling assumptions;
- initial-state specification;
- parameter values and provenance;
- constraints, invariants and conservation laws;
- discontinuities, events, delays and hybrid mode changes;
- feedback and memory/history dependence;
- model identification/validation evidence;
- calibration domain and context;
- uncertainty and known failure modes;
- competing model versions and model-selection rationale.

A dynamic model may be first-principles, empirical, mechanistic, causal, statistical, hybrid or learned. Model family must not be confused with epistemic validity. A model that predicts well within one observed regime may fail after distribution shift, unmodeled intervention or boundary change.

## 7. State estimation and temporal fusion

State estimation reconstructs the most defensible current or historical state from observations and a transition model. It MUST:
- respect observation timestamps, event times and source latency;
- handle asynchronous, irregular, duplicated and missing observations;
- account for sensor calibration, drift, precision and failure;
- distinguish measurement noise from process disturbance;
- retain raw observations and transformed estimates separately;
- propagate uncertainty through state updates;
- preserve competing modes where ambiguity remains;
- expose model dependence and observability limits;
- avoid leakage from future observations into past-time estimates;
- support late-arriving evidence and revision without rewriting history.

Filtering (estimate at current time using available past/current evidence) is distinct from smoothing (re-estimate a past state using later evidence). The system MUST label whether a state estimate is filtered, smoothed, interpolated, extrapolated or manually asserted. Retrospective smoothing MUST NOT be presented as what was knowable in real time.

## 8. Forecasting and trajectory representation

A **Forecast Record (FR)** is immutable once issued and contains:
- forecast identifier and issue timestamp;
- target variable(s), entity/system and target time/horizon;
- initial state or belief-state snapshot;
- dynamic model and parameter revision;
- known inputs, assumed future inputs and unknown disturbances;
- forecast type (point, interval, distribution, event probability, scenario set);
- prediction horizon, resolution and sampling;
- uncertainty and calibration metadata;
- context, applicability domain and exclusions;
- baseline/comparator model where used;
- output trajectory and dependency lineage;
- status (issued, superseded, expired, verified, partially verified, unverified);
- intended use and safety classification.

A trajectory is a temporally ordered sequence or continuous-time path of state distributions/sets/values with explicit time coordinates. A point forecast is one projection of a forecast distribution, not the entire prediction. Event forecasts MUST specify event definition, time window and base rate.

### 8.1 Forecast horizon and uncertainty

Forecast uncertainty commonly grows with horizon, model error, disturbances and state uncertainty. The system MUST NOT assume monotonic growth in every variable, but MUST measure and explain uncertainty at each horizon. It MUST distinguish:
- aleatoric/process uncertainty;
- epistemic/model uncertainty;
- parameter uncertainty;
- initial-state uncertainty;
- input/scenario uncertainty;
- observation/measurement uncertainty;
- structural uncertainty and omitted mechanisms.

A narrow interval without calibrated coverage is not reliable. Forecast confidence must be validated on time-ordered, leakage-free data and relevant deployment contexts.

## 9. Scenario simulation

A **Scenario Record (SCR)** defines a conditional possible future, not an observed future. It MUST include:
- parent world-model revision;
- initial-state/belief snapshot;
- scenario assumptions and branch identifier;
- planned or hypothetical input sequence;
- external conditions and disturbances;
- model revisions and parameter settings;
- causal intervention semantics from AL-522 where interventions are modeled;
- simulation time, numerical method and solver settings;
- random seed or stochastic stream provenance when applicable;
- constraints and validity envelope;
- trajectory outputs and uncertainty;
- comparison baseline and scenario purpose;
- status: hypothetical, simulated, reviewed, rejected, superseded or observed counterpart available.

Simulation outputs MUST remain in a scenario branch. They MUST NOT update canonical world state merely because a simulation is internally consistent or visually convincing.

Scenario comparisons MUST align initial conditions, horizon, outcome definitions, assumptions and model versions. Differences caused by changed initial states or model versions must be disclosed rather than attributed to a single scenario input.

## 10. Forecast verification and prediction error

When target-time observations become available, the system creates a **Forecast Verification Record (FVR)** linking the frozen forecast to the qualified observation. It records:
- forecast issue and target time;
- actual observation time and event time;
- observation quality and provenance;
- alignment rule and tolerance;
- missing/partial outcome handling;
- point, interval, probabilistic or event-specific score;
- baseline comparison;
- calibration and sharpness where appropriate;
- horizon-specific error;
- context and regime;
- known data leakage or selection risk;
- interpretation limits.

Forecast errors are not all equivalent. Distinguish:
- state-estimation error;
- observation/measurement error;
- process disturbance;
- parameter error;
- model structural error;
- input/scenario error;
- temporal alignment error;
- distribution shift;
- event definition/label error;
- stochastic irreducible error.

A prediction error MUST NOT trigger automatic parameter changes until its cause, evidence quality, scope and update authorization are assessed. Preserve the forecast as issued; corrections create new forecasts and model revisions, never retroactive forecast edits.

## 11. Learning from prediction errors

Prediction-error learning is a controlled epistemic workflow:
1. freeze the original forecast and model revision;
2. qualify the later observation through AL-512 and source owners;
3. align event/valid/observation times and measurement semantics;
4. compute appropriate error and calibration diagnostics;
5. classify plausible error sources;
6. compare alternative dynamic models and contexts;
7. generate candidate explanations and discriminating tests for AL-519;
8. synthesize repeated evidence through AL-520;
9. route contradictions to AL-521;
10. request scientific/model review from AL-041/435/477;
11. propose, but do not silently apply, a model revision;
12. evaluate revised model on leakage-free future or held-out temporal data;
13. preserve rejected revisions and rollback path.

An isolated miss does not establish a model defect. Repeated structured residuals may indicate misspecification, but can also reflect nonstationarity, sensor changes, regime shifts or data-quality problems. Model updates MUST be versioned and reversible.

## 12. Temporal patterns, regimes and change points

The system may represent trends, cycles, seasonality, persistence, regime switching, abrupt change points, gradual drift, recurrence, periodicity, event bursts and delayed responses. Every detected pattern MUST state:
- temporal resolution and window;
- baseline and detection threshold;
- data completeness and missingness;
- multiple-testing or selection considerations;
- uncertainty and stability;
- candidate explanations;
- distinction between descriptive pattern and causal mechanism.

A detected change point is evidence of a statistical/structural change under a method, not automatically a causal event. Regime labels inferred from data remain latent hypotheses until interpreted and validated. Irregular sampling and varying dwell times require explicit handling.

## 13. Temporal knowledge and memory integration

Temporal facts, state assertions, events, forecasts and simulation branches are records/projections in the one unified knowledge model. They reuse canonical entities, relations, semantics, provenance and access policy. The system MUST NOT create a separate “temporal truth database” or duplicate object identity.

Memory integration requires:
- event/history records linked to canonical entities;
- temporal indexes and query projections over shared records;
- versioned state assertions and belief states;
- explicit retention, privacy and deletion policies;
- source and revision lineage;
- reproducible as-of-time queries;
- separation of raw observations, derived features, state estimates, forecasts and simulations;
- bounded caches that can be reconstructed from authoritative records.

The architecture may later map large temporal histories to SQL/event stores or specialized indexes, but this specification authorizes no schema migration or infrastructure decision.

## 14. Temporal queries and reasoning

The system MUST support queries such as:
- What was known about entity X at time T?
- What state did the model estimate at T, using only evidence available by T?
- Which events caused or preceded a transition, and what is the evidence?
- How long did a state persist?
- Which processes were active simultaneously?
- What changed between two state snapshots?
- What did the system predict at issue time T for horizon H?
- How did the actual outcome compare with that forecast?
- Which scenario assumption produced the trajectory difference?
- Which facts were revised after later evidence arrived?
- What remains unknown because observation coverage was insufficient?

As-of-time reasoning MUST enforce an evidence cutoff. A query about “what was known then” cannot use later-arriving evidence unless explicitly requesting retrospective reconstruction.

## 15. Safety and action boundary

AL-523 forecasts and simulates; it does not autonomously control physical systems. A predicted trajectory or scenario MUST NOT be treated as permission to act. Any real-world action requires domain-owner authorization, safety constraints, monitoring, stop conditions, rollback and execution provenance under AL-144. In safety-critical settings, uncertainty, out-of-distribution detection and fallback behavior must be explicit. A simulator is not a safety certification.

## 16. Worked example: CNC spindle thermal evolution

A spindle system has temperature, rotational speed, cutting load, coolant flow, bearing condition, ambient temperature and vibration. Sensors report at different frequencies; one sensor has clock drift and occasional missing samples.

The world model preserves raw measurements with observation times and calibration metadata. A filtered state estimate combines available observations and the dynamic thermal model, while preserving uncertainty about bearing friction. A forecast is issued for spindle temperature over the next 20 minutes, with known planned load sequence and uncertain ambient/coolant inputs. Three simulation branches compare baseline operation, increased coolant and reduced cutting load; each branch is labeled hypothetical and uses the same initial belief snapshot.

After the time horizon, actual sensor data arrive late. The original forecast remains frozen. The verification record aligns the target interval with qualified measurements and identifies a systematic warm-up residual. The system tests alternative explanations: sensor offset, load profile mismatch, omitted thermal lag and bearing degradation. AL-519 receives discriminating tests; AL-520 synthesizes repeated runs; AL-521 receives conflicting measurements; AL-477 reviews model adequacy; AL-512 qualifies observations; AL-113 controls canonical state changes. No machine setting is changed automatically.

## 17. Acceptance criteria

A temporal assertion is admissible only when its temporal semantics, entity, source, validity and provenance are explicit.

A state estimate is admissible only when evidence cutoff, model version, observation mapping, uncertainty and observed/inferred status are recorded.

A dynamic model is admissible only when boundary, variables, transition law, initial conditions, inputs, disturbances, constraints and validity envelope are documented.

A forecast is admissible only when issue time, target horizon, frozen model/state, assumptions, uncertainty and applicability domain are recorded.

A scenario is admissible only when clearly labeled hypothetical/simulated and isolated from canonical world state.

A forecast evaluation is admissible only when the original forecast is immutable, outcome observations are qualified, temporal alignment is valid and metrics match the forecast type.

A model revision is admissible only when prediction-error causes are investigated, evidence is qualified, alternatives are retained, owner reviews are recorded and temporal validation avoids leakage.

An as-of-time query is admissible only when it respects the requested knowledge cutoff.

No temporal prediction or simulation may authorize a physical intervention.

## 18. Explicit non-goals

AL-523 is not a second world model, universal physics engine, general-purpose autonomous controller, guarantee of accurate long-term forecasts, replacement for causal reasoning, event ontology that forces every process into a point event, or an algorithm that converts latent states into objective facts. It does not assume full observability, regular sampling, stationarity, deterministic evolution, unique state reconstruction or universal model transfer.

## 19. Operational procedures

**AL523.01 — Register temporal question.** Define target entity/system, variable, time semantics, horizon, temporal resolution and intended inference.

**AL523.02 — Resolve temporal semantics.** Distinguish event, valid, observation, transaction, publication, forecast, simulation, execution and revision time.

**AL523.03 — Normalize clock and calendar.** Record time zone, clock source, drift, synchronization, precision, leap-second/calendar and uncertainty policy.

**AL523.04 — Construct temporal entity reference.** Reuse canonical entity identity and record time-scoped relations without duplicating entities.

**AL523.05 — Register raw observation.** Preserve original value, unit, event/observation time, source, sensor and ingestion lineage.

**AL523.06 — Qualify observation timing.** Assess timestamp uncertainty, latency, clock drift, ordering and interval-valued time.

**AL523.07 — Build temporal state record.** Represent value/distribution, valid interval, context, evidence, status, uncertainty and model revision.

**AL523.08 — Build belief-state record.** Represent partial observability, alternatives, history cutoff, transition/observation models and uncertainty.

**AL523.09 — Register event record.** Record event identity, participants, temporal bounds, context, observations and qualified effects.

**AL523.10 — Register ongoing process.** Represent phases, duration, rates, resources, interruption, recurrence and completion conditions.

**AL523.11 — Construct state transition.** Specify source, trigger, target, transition semantics, duration, uncertainty and evidence.

**AL523.12 — Define dynamic model boundary.** Declare entities, variables, environment, inputs, disturbances, constraints and omitted mechanisms.

**AL523.13 — Specify dynamic transition law.** Record equations/rules, stochastic assumptions, delay, feedback, hybrid modes and parameter lineage.

**AL523.14 — Assess state observability.** Identify directly observed, derived, latent and unobservable dimensions and ambiguity.

**AL523.15 — Fuse asynchronous observations.** Combine irregular, delayed and multi-rate evidence without erasing raw measurements.

**AL523.16 — Estimate current state.** Produce filtered estimate with evidence cutoff, model revision and uncertainty.

**AL523.17 — Reconstruct historical state.** Produce smoothed/interpolated estimate while labeling use of later evidence.

**AL523.18 — Detect temporal patterns.** Identify trend, cycle, persistence, regime, drift or change point with resolution and caveats.

**AL523.19 — Issue immutable forecast.** Freeze issue time, initial belief, model, inputs, horizon, distribution and applicability domain.

**AL523.20 — Generate forecast trajectory.** Produce time-indexed path or predictive distributions with horizon-dependent uncertainty.

**AL523.21 — Construct scenario branch.** Fork a labeled hypothetical scenario from a frozen world/model snapshot.

**AL523.22 — Run controlled scenario comparison.** Align initial conditions, horizon, outputs and model revisions before comparing branches.

**AL523.23 — Record simulation provenance.** Store solver, numerical settings, seed, model, inputs, constraints and simulation time.

**AL523.24 — Verify forecast against outcome.** Link frozen forecast to qualified observations and compute suitable temporal/probabilistic scores.

**AL523.25 — Classify prediction error.** Separate observation, state, parameter, process, structural, input, alignment and distribution-shift errors.

**AL523.26 — Calibrate predictive uncertainty.** Assess coverage, calibration, sharpness and reliability by horizon and context.

**AL523.27 — Detect regime shift.** Identify possible distribution or mechanism changes without asserting cause from a change point.

**AL523.28 — Generate model-revision hypothesis.** Propose candidate explanation and discriminating evidence; preserve alternatives.

**AL523.29 — Route temporal hypothesis tests.** Submit forecast residuals and candidate tests to AL-519.

**AL523.30 — Synthesize temporal evidence.** Send comparable, dependence-aware model/forecast evidence to AL-520.

**AL523.31 — Reconcile temporal contradictions.** Send conflicting state estimates, timestamps, event order and forecasts to AL-521.

**AL523.32 — Request model and epistemic review.** Route model adequacy and claims to AL-477, AL-041/435 and AL-512.

**AL523.33 — Propose canonical state update.** Submit qualified temporal state proposal to AL-113; do not mutate canonical world facts.

**AL523.34 — Enforce scenario and action boundary.** Keep simulations separate from observations and require domain authorization for real actions.

**AL523.35 — Answer as-of-time query.** Apply requested evidence cutoff and distinguish contemporaneous from retrospective knowledge.

**AL523.36 — Version and rollback temporal model.** Record revisions, evaluation evidence, supersession, rejected models and reproducible rollback path.

## 20. Maturity and verification boundary

AL-523 is an L1 documentary architecture specification. All invariants and scenarios are proposed assurance obligations, not runtime evidence. No temporal state engine, event store, database migration, forecasting model, simulator, runtime integration, autonomous controller, CI or GitHub Actions validation is claimed or introduced.


## AL-524 interface — active acquisition of temporal observations

AL-524 consumes temporal freshness, state uncertainty, forecast residuals, event coverage and observability gaps from AL-523 to prioritize information acquisition. AL-523 retains dynamic state, forecasting and verification semantics; AL-524 does not rewrite state history or convert a scenario into an observation. New observations return through qualification and canonical-state ownership.


## AL-525 interface — episodic memory and temporal world history

AL-525 episode records reference AL-523 event, state and temporal identities, including interval and partial-order semantics. AL-523 remains authoritative for dynamic world-state and forecast semantics; AL-525 preserves experience traces and historical knowledge revisions. A reconstructed episode or forecast is not a new observation.


## AL-526 interface — planning against dynamic world states

AL-526 plans against time-stamped AL-523 state/belief snapshots, dynamic models and forecast horizons. Predicted effects remain forecasts; they are not observations or guarantees. Plan validity is bounded by model applicability, temporal horizon and state changes. Execution monitoring refreshes state through AL-523 and does not mutate canonical world facts.


## AL-526 interface — planning against dynamic world states

AL-526 plans against time-stamped AL-523 state/belief snapshots, dynamic models and forecast horizons. Predicted effects remain forecasts; they are not observations or guarantees. Plan validity is bounded by model applicability, temporal horizon and state changes. Execution monitoring refreshes state through AL-523 and does not mutate canonical world facts.


## AL-527 interface — temporal decision validity

AL-527 records time-aligned world-state snapshots, forecast issue times, target horizons and validity windows from AL-523. Later observations cannot be attributed to the original decision-time knowledge state. Dynamic drift may trigger reconsideration without rewriting history.


## AL-528 interface — forecast error and environment drift

AL-528 compares forecasts and observations using AL-523 temporal alignment, forecast issue time, target horizon and model revision. It distinguishes forecast error from state-estimation error, stochastic variation and distribution shift. Simulated correction results remain in isolated hypothetical branches.


## AL-529 interface — temporal validity of skill competence

AL-529 binds competence evidence to time, environment, tool, standard and model versions. AL-523 retains temporal world state and simulation semantics. A skill validated against an old tool or environment is not automatically valid after a change; simulation remains distinct from real execution.


## AL-530 interface — temporal semantics and dynamic models

AL-530 preserves event time, valid time, forecast time, temporal operators and uncertainty when transforming dynamic representations. AL-523 retains canonical temporal state and simulation semantics. Static notation must not erase temporal ordering, delay, regime or as-of-time constraints.
