# AL-AR04-595 — Unified Cognitive Temporal Intelligence, Event Understanding, Time Perception and Predictive World Dynamics

**Identifier:** AL-AR04-595 / AL-595. **Level:** L1 documentary specification. **Parent:** AL-AR04-594. **Knowledge handoff:** AL-588. **Action boundaries:** AL-575 is the sole authorization boundary for external and physical actions; AL-586 governs execution.

## 1. Purpose and scope

AL-595 defines how the unified cognitive system represents time, events, processes, temporal relations, histories, change, duration, causal order, forecasts, deadlines and future possibilities. It connects the spatial and embodied world model to event history and temporal dynamics.

Temporal intelligence is not a timestamp field, a chronological list, a wall clock, a scheduler, an event queue or a prediction model. It is the system's ability to reason over temporal entities and relations while preserving clock domains, uncertainty, event provenance, changing knowledge, causal hypotheses, alternative timelines and the difference between fact, estimate and forecast.

## 2. Unified cognitive identity and shared temporal state

IThink retains one Cognitive Identity, one shared Working State, one logical Long-Term Memory, one World Model and one decision/evidence history. Temporal services, event processors, schedulers, replay workers and clock sources are capabilities or external infrastructure; none is an independent mind or an independent canonical history.

The temporal model is a cross-cutting dimension of the shared World Model (AL-113), not a parallel world model. Temporal observations from spatial, robotic, scientific, conversational, production and external systems enter common provenance and synchronization contracts. The system preserves incompatible timelines rather than silently forcing them into one sequence.

## 3. Five temporal distinctions

At minimum, a temporal record distinguishes:
1. **Occurrence/event time:** when the modeled event is claimed to have happened.
2. **Observation/acquisition time:** when a sensor, person or external source observed or measured it.
3. **Receipt/ingestion time:** when the system received or durably recorded the evidence.
4. **Processing/decision time:** when a transformation, inference, decision or forecast was produced.
5. **Action/effect time:** when an attempted or confirmed action began, changed state or completed.

Each value names its clock domain and precision. These are not interchangeable. An event received at 10:05 may describe an occurrence at 10:02; a later correction may be recorded at 10:08 and refer to an earlier valid interval.

## 4. Time is not one universal clock

The system distinguishes civil/calendar time, UTC representation, atomic time scales, monotonic elapsed-time clocks, hardware clocks, sensor clocks, distributed system clocks, logical clocks and virtual/simulation time. A timestamp without its reference system, epoch, unit, clock identity and conversion lineage is incomplete.

Wall clocks can be adjusted; monotonic clocks are intended for elapsed-time measurement and should not be treated as civil dates. Distributed clocks have offset and drift. Logical clocks can express certain causal/ordering relations but do not measure physical elapsed duration. Simulation time can pause, accelerate, rewind or reset and must not leak into physical-action deadlines.

## 5. Temporal entities and relations

Represent instants, proper intervals, durations, recurring intervals, events, processes, states, transitions, deadlines, temporal constraints and time series as typed entities. An event occurrence, its message, an observation of it, a hypothesis about it and a later correction are separate records linked by identity and provenance.

Interval relations include before, after, meets, overlaps, starts, during, finishes and equals. Relations must carry endpoint convention, granularity and uncertainty. When uncertainty intervals overlap, the system may only establish a partial order or an unresolved relation; it must not invent a precise sequence.

## 6. Event order, causal order and message order

Three orders remain distinct:
- physical-time order supported by synchronized clocks and uncertainty bounds;
- causal/dependency order supported by known event dependencies or explicit causal evidence;
- transport/processing order supported by stream sequence or receipt history.

A later-arriving message may describe an earlier occurrence. A logical counter can order causally related events without establishing a physical duration. A timestamp can suggest temporal precedence without proving causation.

## 7. Event history, corrections and bitemporal knowledge

The system maintains append-only event history and bitemporal facts:
- **valid time:** the period in which a fact is asserted to apply to the modeled world;
- **transaction/record time:** when the system recorded, accepted or superseded that assertion.

This enables two different questions: "What does the current model say was true at time T?" and "What did the system know or believe at time T?" Corrections create new versions/events with links to superseded claims; original evidence and prior beliefs remain retrievable.

State snapshots are derived projections over event history. They can be rebuilt using a named reducer/version and event-log revision. They do not replace the source events and do not establish truth beyond the input evidence.

## 8. Causality, temporal patterns and anomaly

Causal graphs distinguish observation, temporal precedence, statistical association, mechanism hypothesis, intervention evidence and supported causal claim. Confounders, selection bias, reverse causality, missing observations and alternative explanations remain explicit.

Pattern detection includes periodicity, recurrence, sequence motifs, duration distributions, change points, event-rate shifts and anomalies. A detected anomaly is a candidate deviation from a declared baseline, not automatically an error, fault, intention or causal explanation.

## 9. Prediction and future dynamics

A forecast is a versioned claim about a target variable or event over a declared future horizon. It carries model/version, input data cut-off, assumptions, uncertainty distribution or bounds, calibration evidence, alternatives, expiry and evaluation link. A forecast is not an observation. Future state estimates must be revised by new evidence through new records, not by erasing earlier predictions.

Counterfactual timelines are explicitly hypothetical. They preserve the factual timeline and record the intervention, structural causal assumptions, changed variables and unidentifiable outcomes. A counterfactual cannot be written back as a historical event.

## 10. Temporal planning and action monitoring

Planning represents earliest/latest start, duration range, precedence, overlap, synchronization, resource constraints, deadline, uncertainty and completion conditions. Soft preferences are distinguished from hard constraints. Infeasible or fragile schedules must be reported with their conflict sets and alternatives.

A timeout is not proof that an operation failed. A cancellation request is not confirmation of cancellation. A command acknowledgement is not proof of effect. The temporal model must distinguish requested, accepted, started, progressing, interrupted, completed, failed, timed out, cancelled and unknown states, each with its own evidence.

## 11. Virtual time, replay and historical reconstruction

Virtual/simulation time has its own timeline ID and epoch. Pause, step, speed change, rewind and reset are explicit discontinuities. Reset invalidates timers, caches, sequence assumptions and stateful predictions from the prior epoch unless a defined rebase operation exists.

Historical replay uses original event records, source clock metadata, conversion tables, map and model revisions, calibration versions, reducer versions and known missing intervals. It must not use current time-zone rules, current map state or current object identity as if those had been known historically without recording the transformation.

## 12. Temporal uncertainty and abstention

Uncertainty may arise from clock resolution, offset, drift, sensor sampling, network latency, delayed ingestion, imprecise human language, interval boundaries, calendar interpretation, missing events and model uncertainty. Preserve the components where available; do not collapse them into a single unsupported confidence score.

When evidence supports only a range, preserve the range. When two events cannot be ordered, retain concurrency/unknown. When a local time falls in a daylight-saving fold, retain both candidates until context resolves it. When a timestamp is malformed or its clock domain unknown, block dependent temporal claims rather than silently repair it.

## 13. Interfaces with the unified cognitive core

- AL-028: runtime dispatch, sessions, events, retries, checkpoints and executor coordination; AL-595 defines temporal semantics and must not implement a competing dispatcher.
- AL-050: evidence provenance, lifecycle and governed promotion.
- AL-071: applicability, runtime guardrails, privilege and safety monitoring.
- AL-101: global goal decomposition, plan construction, comparison and action selection.
- AL-107: uncertainty, risk, abstention and unknown-state handling.
- AL-113: shared World Model and state synchronization. Temporal attributes, events and temporal relations are integrated here; AL-595 does not create a competing world model.
- AL-121: skill composition and preservation of preconditions, invariants, postconditions, cancellation, failure and recovery.
- AL-AR04-073 and Unified Mind Constitution: one Cognitive Identity, one Working State and one logical Long-Term Memory.
- AL-593: embodied sensing, action and physical effect evidence.
- AL-594: spatial maps, localization, geometry and dynamic object state; spatial and temporal records share entity identity and provenance.
- AL-588: candidate temporal patterns, process models and predictive methods; promotion remains owner-governed.
- AL-575: sole authorization boundary for external and physical actions.
- AL-586: execution governance, monitoring and execution record.

## 14. Procedures

### AL595.01 — Temporal task and context declaration

Declare the temporal question, target process, entity scope, operating domain, time horizon, required precision, decision consequence, relevant calendars, clock domains, source availability and acceptable uncertainty. Distinguish retrospective reconstruction, current-state estimation, prediction, scheduling, monitoring and temporal explanation.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.02 — Temporal entity and identity model

Represent instants, intervals, durations, events, processes, states, transitions, recurring patterns, deadlines, temporal constraints and time series as typed entities with persistent IDs. Distinguish a real-world occurrence from its event record, message, observation, interpretation and later correction.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.03 — Time scale and reference-system declaration

Every temporal value identifies its time scale/reference system, epoch/origin, unit, calendar where relevant, UTC offset or zone where applicable, precision, leap-second policy and conversion method. Do not compare values from different scales without an explicit conversion and uncertainty.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.04 — Clock-domain registry and clock identity

Register wall clocks, monotonic clocks, hardware clocks, sensor clocks, distributed node clocks, logical clocks, simulation clocks and external time services as distinct clock domains. Preserve clock identity, source, resolution, drift model, synchronization state and validity.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.05 — Clock synchronization and offset estimation

Estimate clock offset, drift, uncertainty and synchronization validity from explicit synchronization evidence. Retain measurement method, network asymmetry assumptions, sample history and error bounds; do not treat synchronization protocol participation as proof of perfect agreement.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.06 — Event-time and processing-time separation

Store occurrence/event time separately from observation, acquisition, receipt, ingestion, processing, decision, publication and action times. Each field names the clock domain and provenance. Never overwrite event time with message arrival time.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.07 — Temporal uncertainty and precision propagation

Represent exact, bounded, approximate, interval-valued, unknown and conflicting temporal values. Propagate source resolution, clock offset, drift, latency and conversion uncertainty through comparisons and derived intervals.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.08 — Instant, interval and duration semantics

Distinguish a point-like instant from an interval with beginning/end, and duration from absolute temporal position. Declare open/closed boundaries, granularity, precision and interval convention; avoid treating a date without time zone as a globally unique instant.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.09 — Calendar, time zone and civil-time interpretation

Interpret local civil time using a named time zone and versioned time-zone database rules, including daylight-saving gaps/folds, historical rule changes and calendar semantics. Preserve the original expression and the resolved instant candidates.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.10 — Leap-second and time-scale conversion

Handle UTC, TAI, GPS time, Unix/POSIX timestamps and domain-specific scales through explicit versioned conversion tables and documented leap-second policy. Never silently assume all epoch timestamps use identical leap-second semantics.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.11 — Temporal ordering and partial-order reasoning

Determine before/after/concurrent/unknown relations from evidence, distinguishing physical-time ordering from causal ordering and logical ordering. Preserve partial orders where timestamps overlap within uncertainty; do not invent a total sequence.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.12 — Interval algebra and temporal relation reasoning

Represent and reason over interval relations such as before, meets, overlaps, starts, during, finishes and equals with declared endpoint semantics and uncertainty. Record ambiguous relations where uncertainty prevents a unique classification.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.13 — Causal event dependency graph

Represent proposed causal dependencies with source, mechanism, temporal constraints, confounders, alternative explanations and confidence. Distinguish direct observation, temporal precedence, correlation, causal hypothesis and experimentally supported causal relation.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.14 — Event identity, deduplication and idempotency

Assign event identity independently of transport message identity. Detect duplicates, retransmissions, retries and near-duplicate observations using declared keys and evidence; preserve source messages and the deduplication decision.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.15 — Out-of-order, delayed and late event handling

Accept late-arriving evidence without rewriting original receipt history. Define lateness bounds, watermarks, correction windows, retractions/compensating events and reprocessing policy for each stream.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.16 — Event stream partitioning and sequence integrity

Define stream identity, partition key, producer sequence, gap detection, duplicate handling, causal dependencies and checkpoint scope. A sequence number orders only within its declared producer/stream contract.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.17 — Temporal state reconstruction and bitemporal history

Maintain valid time (when a fact applies in the modeled world) separately from transaction/record time (when the system stored or believed it). Support queries 'what was true then?' and 'what did the system know then?' without rewriting history.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.18 — Event-sourced state transition and audit

Derive state snapshots from immutable event history with versioned reducers, deterministic replay rules and explicit correction events. Snapshots are caches/projections and never replace the underlying event lineage.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.19 — Temporal memory and episodic sequencing

Store episodes with event boundaries, participants, spatial context, goals, observations, actions, outcomes, confidence and memory version. Preserve gaps, uncertain ordering, forgotten details and conflicting recollections.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.20 — Past-state reconstruction and replay

Reconstruct a past world state using the relevant event log, map/model versions, clock conversions, calibration and reducer versions. Report missing events, uncertainty and divergence; never substitute present-day facts into historical records without labeling them.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.21 — Temporal pattern, cycle and rhythm discovery

Detect periodicity, recurrence, phase, duration distributions, sequence motifs and temporal dependencies while testing sampling bias, aliasing, seasonality, missing observations and multiple competing periods.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.22 — Change-point and temporal anomaly detection

Identify candidate changes in level, trend, variance, event rate, sequence, timing or duration. Preserve baseline, detection method, false-positive controls, context and alternative explanations; anomaly is not automatically fault or intent.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.23 — Temporal process and workflow model

Represent processes as state machines, event structures, temporal constraints, parallel branches, waiting conditions, cancellations, retries and compensating actions. Preserve partial completion and overlapping activities.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.24 — Duration estimation and remaining-time reasoning

Estimate elapsed, active, waiting and remaining durations separately. Represent distributions or bounds, workload/context dependence, censoring, interruptions and calibration; do not present a point estimate as certainty.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.25 — Forecasting future states and event times

Generate forecasts with horizon, target, model/version, training evidence, assumptions, intervals/distributions, calibration, alternatives and expiration. Separate forecast from observation and revise it through new append-only forecast records.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.26 — Forecast evaluation and calibration

Compare forecasts with outcomes using time-appropriate scoring, calibration, coverage, sharpness and baseline comparisons. Avoid leakage from future information and retain forecasts even when wrong.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.27 — Counterfactual temporal reasoning

Construct explicitly hypothetical timelines by changing declared variables or event assumptions while preserving the factual history. State causal model, intervention, structural assumptions and unidentifiable quantities; never relabel a counterfactual as an observed past.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.28 — Temporal goal decomposition and deadline reasoning

Translate goals into temporal constraints: earliest/latest start, deadlines, duration ranges, precedence, overlap, synchronization, resource availability and completion conditions. Keep soft preferences separate from hard constraints.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.29 — Scheduling, concurrency and resource contention

Schedule activities under precedence, resource, capacity, uncertainty and deadline constraints. Detect infeasibility, contention, starvation and schedule fragility; retain alternative schedules and the reason for selection.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.30 — Temporal action monitoring, timeout and cancellation

Monitor expected action phases, deadlines, timeouts, acknowledgements and cancellation windows. Distinguish timeout from proof of failure; cancellation request from cancellation acknowledgement; command issue from physical completion.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.31 — Temporal coordination across distributed processes

Reconcile clocks, message delays, causal dependencies, retries and partial partitions across workers and devices. Use logical clocks or causal metadata only for ordering claims they support; never infer physical duration from logical counters.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.32 — Simulation, replay and virtual-time isolation

Maintain explicit simulated/virtual time distinct from wall and monotonic time. Handle pause, step, acceleration, rewind and reset by creating timeline epochs and invalidating stale timers, caches and stateful assumptions.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.33 — Human time expressions and conversational temporal grounding

Resolve 'yesterday', 'soon', 'next Friday', 'in two hours', historical periods and recurring schedules using speaker locale, current reference time, time zone, calendar and ambiguity. Preserve the original phrase and alternatives when ambiguous.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.34 — Temporal evidence provenance and trust

Bind each temporal claim to the exact source, clock, transformation, synchronization evidence, precision, uncertainty, record time and interpretation version. Distinguish self-reported time, device timestamp, trusted timestamp and independently witnessed time.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.35 — Temporal conflict resolution and abstention

Handle contradictory timestamps, impossible sequences, clock jumps, uncertain durations, duplicate identities and conflicting narratives through explicit hypothesis sets, constraint checks, source reliability and abstention.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.36 — Temporal learning and knowledge consolidation

Extract reusable temporal patterns, causal hypotheses, process durations, event signatures and predictive models as evidence-backed candidates. Preserve context, scope, counterexamples and model limitations; route candidates through AL-588.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.37 — Temporal privacy, retention and deletion governance

Minimize sensitive temporal traces, location-time combinations and identifiable behavioral histories. Apply access, retention, purpose limitation and redaction rules while preserving legally or safety-required evidence under controlled policy.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.38 — Temporal verification, replay testing and independent validation

Validate clock behavior, event ordering, bitemporal queries, replay determinism, late-event correction, time-zone conversion, forecast calibration and deadline handling with independent fixtures and explicit expected outcomes.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

### AL595.39 — Temporal decision and action authorization handoff

Produce time-bounded decisions with source times, uncertainty, freshness, deadline, preconditions, expiration and cancellation conditions. A temporal plan, prediction or deadline assessment does not authorize external or physical action.

**Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.

## 15. Maturity and implementation boundary

Maturity is declared separately for time representation, clock synchronization, event ordering, bitemporal query, replay, causal inference, pattern detection, forecasting, scheduling and execution monitoring. A correct timestamp parser does not establish correct distributed ordering; deterministic replay does not establish historical truth; forecast calibration in one domain does not establish calibration in another.

L1 documentary specification only. No temporal database schema migration, event broker, distributed clock service, synchronization protocol, bitemporal repository, event-sourcing runtime, causal inference engine, time-series model, forecasting service, scheduler, virtual-time runtime or physical-action controller is created. All experiments remain NOT_STARTED. No GitHub Actions workflow is added.


### AL595.40 — Temporal knowledge-state revision and hindsight control

Track how the system's interpretation of a past or ongoing process changes as new evidence arrives. Preserve each belief revision with the prior claim, new claim, evidence that triggered the change, valid-time interval, record-time interval, model/reducer version, reviewer/disposition and downstream conclusions affected. Distinguish correction of a mistaken historical assertion from a genuine change in the world; distinguish later knowledge about an earlier event from knowledge available to the system at the time. Recompute dependent projections only as new versioned outputs and retain the prior outputs and dependency graph. Detect hindsight leakage in evaluation: a decision made at time T may use only evidence available under the declared knowledge cut-off at T. **Inputs:** event records, temporal expressions, clock metadata, source evidence, process state, task constraints and versioned model context. **Method:** retain original values, clock identity, time scale, epoch, conversion, uncertainty, valid/record times, source lineage, alternatives and epistemic status; separate fact, estimate, hypothesis and forecast. **Outputs:** temporal entity/relation, ordered or partially ordered event graph, bitemporal history, reconstructed episode, forecast, temporal plan, conflict report or candidate knowledge. **Stop conditions:** unknown clock domain, invalid conversion, unsupported synchronization, ambiguous civil time, unbounded uncertainty, contradictory event identity, missing provenance, invalid replay epoch or absent action authorization blocks dependent claims or execution.
