# AL-AR04-361 — Post-Recovery Observation Epoch Bridging & Fresh-Evidence Reconciliation Audit

**ID:** AL-AR04-361  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-360  
**Research:** 60  
**Normative invariant:** ITHINK_NO_SIMPLIFICATION = TRUE

---

## 1. Назначение

AL-361 defines a read-only cross-owner audit for the boundary between restored cognitive state and fresh observations arriving after restart, crash recovery, snapshot restore, source reconnect or runtime succession.

It answers a narrow but critical question:

**Which observations are already represented in the restored cognitive state, which observations are genuinely new, which are replayed or late, which intervals are missing or unknown, and under what source/time/configuration assumptions may the next cognitive operation safely interpret them?**

The audit covers:
- source identity, device boot/source epoch and transport/session epoch;
- observation sequence namespaces and source offsets;
- last acquired, durably persisted, ingested, processed and model-committed frontiers;
- buffered, in-flight, replayable, dropped and unavailable intervals;
- event/acquisition/ingestion/processing/commit time and clock domains;
- sensor calibration, firmware, sampling rate, units, coordinate frames and preprocessing;
- first post-recovery observation qualification;
- duplicate, reordered, delayed and late observations;
- source-scoped watermarks and allowed-lateness semantics;
- downstream perception, event, belief and World Model lineage;
- consumer-specific evidence sufficiency.

AL-361 does not acquire, ingest, replay, reorder, filter, segment, reinterpret, learn from or commit observations. It audits canonical owner evidence.

## 2. Existing architecture and non-duplication

Repository inspection reviewed AL-091/092, AL-113/114, AL-147, AL-149/150, AL-172, AL-187, AL-238, AL-333, AL-272-54 and AL-360.

| Existing owner | Canonical responsibility | AL-361 boundary |
|---|---|---|
| AL-091/092 | Runtime identity/epoch, recovery, transactional state and causal event reconciliation | Consumes recovery/cursor evidence; does not manage source streams |
| AL-114 | Sensor acquisition, qualification, raw signal provenance, calibration and perception | Audits source continuity and first post-recovery qualification; does not drive sensors |
| AL-113 | Situation estimation, World Model and synchronization | Audits observation lineage into restored model; does not update it |
| AL-147 | Partial observability and belief-state management | Checks which observations support restored belief; does not revise belief |
| AL-149 | Temporal identity, event time and event ordering | Consumes temporal semantics; does not create another time model |
| AL-150 / AL-272-54 | Event segmentation, phases, event continuity and episode updates | Checks pre/post recovery segment continuity; does not segment events |
| AL-172 | Active perception and information acquisition | Distinguishes deliberate acquisition from passive continuation; does not choose actions |
| AL-187 | Recursive cognitive cycle runtime and reproducibility | Consumes runtime/event contracts; does not create another cycle |
| AL-238 | Event reconstruction from incomplete evidence | Routes gaps and partial order findings; does not reconstruct history |
| AL-333 | Cross-owner event assertion semantics and evidence typing | Consumes semantic conformance; does not redefine assertion types |
| AL-360 | Post-recovery cognitive state reconstitution and consumer-specific re-entry | Extends the boundary specifically to source observation continuity and first fresh evidence |

**No new sensor manager, temporal database, watermark service, stream processor, message broker, event segmenter, belief engine, World Model, recovery executor or cognitive runtime is authorized.**

## 3. Архитектурный пробел

AL-360 checks whether the restored cognitive components are semantically compatible and ready for a declared consumer. AL-114 qualifies individual sensory observations; AL-149/150 handle temporal identity and event segmentation; AL-147/113 manage beliefs and World Model updates.

The remaining cross-owner boundary is the **source-to-restored-model frontier**:
- which exact source records had already affected the restored model;
- which records remained buffered or in flight during recovery;
- whether a new source/session epoch has begun;
- whether sequence numbers remain comparable;
- whether source clock or sensor calibration changed;
- whether the first new observation is a continuation, late arrival, replay duplicate or genuinely new acquisition;
- whether a watermark or timeout is being mistaken for absolute completeness;
- whether a late observation requires a new downstream revision.

This is not a new perception algorithm. It is an evidence audit preventing a discontinuity at the source boundary from being silently converted into false cognitive continuity.

## 4. Research basis and engineering interpretation

Research 60 transfers established stream-processing distinctions:
1. Event time, ingestion time and processing time are not interchangeable.
2. Checkpointed operator state must be aligned with exact source positions for consistent replay.
3. At-most-once, at-least-once and exactly-once describe different effect guarantees; exactly-once state effects do not mean every physical record was processed only once.
4. Watermarks estimate/declare event-time progress under a source contract, but late events can still occur and correction policies matter.

For IThink this means:
- the restored World Model revision must be bound to exact source cursors;
- acquisition, persistence, ingestion, processing and model-commit frontiers must remain distinct;
- source epoch and Cognitive Runtime Epoch must not be conflated;
- watermarks are scoped evidence, not universal proof of finality;
- duplicate delivery, duplicate processing and duplicate committed effects are different;
- late evidence creates a new governed revision and never rewrites the raw observation history.

## 5. Термины

- **Stable Source Identity:** canonical identity of the physical/logical observation producer.
- **Source Epoch:** source lifecycle generation, e.g. device boot, firmware generation or source reset epoch.
- **Transport Epoch:** connection/session generation and its sequence namespace.
- **Cognitive Runtime Epoch:** runtime generation governed by AL-091; not equivalent to a source epoch.
- **Observation Frontier:** one of the source positions last acquired, persisted, ingested, processed or reflected in a model commit.
- **Restored Model Frontier:** exact per-source positions represented by a restored cognitive snapshot.
- **Replay Overlap:** observations delivered again from a source range already represented in the restored state.
- **Late Observation:** observation whose event time precedes a source/consumer watermark or declared event-time progress.
- **Watermark:** source/partition/clock-scoped progress claim under an explicit completeness and lateness contract.
- **First Post-Recovery Observation:** first qualified observation received after the restored runtime begins consuming a source; it is not automatically the first event that occurred after recovery.
- **Observation Bridge:** evidence graph connecting restored model state, source epochs, cursor ranges, observation records and downstream revisions.
- **Consumer Sufficiency:** whether exact observation evidence is adequate for one declared read, inference, learning, control or external-action operation.

## 6. Input contract

Every AL-361 case pins:
1. AL-360 recovery receipt, Cognitive Identity and source/target Runtime Epoch.
2. Exact restored Working State and World Model revisions.
3. Canonical source registry, stable source identities and source contracts.
4. Device boot/source epoch, firmware/configuration and transport/session epoch.
5. Sequence namespace, partition identity, offset/cursor semantics and wrap/reset behavior.
6. Last acquired, persisted, ingested, processed and model-committed frontiers.
7. Source retention, replay capability, buffer/queue state and acknowledgements.
8. Raw observation IDs, payload hashes, source event times and acquisition times.
9. Ingestion, processing and model-commit timestamps with clock domains.
10. Clock synchronization, drift, reset, conversion and uncertainty evidence.
11. Sensor calibration, sampling rate, units, coordinate frame and preprocessing versions.
12. Watermark issuer, source partition, event-time domain, algorithm/version and allowed-lateness policy, if available.
13. Perception feature lineage, event/episode identity, belief revision and World Model update receipts.
14. Exact consumer operation and its required source/observation coverage.
15. Before/after canonical hashes and read-only evidence.

Missing source contracts or cursors remain UNKNOWN. AL-361 cannot synthesize missing observations or infer that no events occurred during downtime.

## 7. Formal observation bridge model

Let:
- (R) — recovery receipt and restored cognitive model revision;
- (S) — stable observation sources;
- (E_s) — source epochs and transport epochs;
- (F_s) — acquired/persisted/ingested/processed/model-committed frontiers per source;
- (O) — immutable observations and payload references;
- (T) — temporal records and clock transformations;
- (W) — source/partition watermarks and lateness policies;
- (Q) — buffers, queues, in-flight and replay intervals;
- (L) — downstream perception/event/belief/model lineage;
- (K) — consumer operation and required evidence.

The transient bridge graph is:

[
OB = (R cup S cup E_s cup F_s cup O cup T cup W cup Q cup L, D)
]

where (D) contains source identity, cursor, temporal, provenance, replay, causal and downstream dependency edges.

A consumer-specific bridge verdict requires:
[
BridgeReady(k) = SourceIdentityValid land CursorReconciled(k) land
TemporalSemanticsValid(k) land ConfigurationCompatible(k) land
GapStatusAcceptable(k) land LineageComplete(k) land EvidenceSufficient(k)
]

This is an audit predicate, not an ingestion, model-update or action authorization.

## 8. Verdict taxonomy

The receipt reports separate dimensions:
- **SOURCE_IDENTITY:** VERIFIED / AMBIGUOUS / CHANGED / UNKNOWN.
- **SOURCE_EPOCH:** CONTINUOUS / NEW_EPOCH / RESET_UNRESOLVED / UNKNOWN.
- **CURSOR_RECONCILIATION:** MATCHED / OVERLAP / GAP / INCOMPLETE / UNKNOWN.
- **BUFFER_AND_REPLAY:** RECONCILED / PARTIAL / UNAVAILABLE / UNKNOWN.
- **CLOCK_CONTINUITY:** VERIFIED / DRIFT_BOUNDED / RESET / INCOMPATIBLE / UNKNOWN.
- **SENSOR_CONFIGURATION:** COMPATIBLE / CHANGED_WITH_CALIBRATION / CHANGED_UNQUALIFIED / UNKNOWN.
- **OBSERVATION_ORDER:** ORDERED / OUT_OF_ORDER / LATE / DUPLICATE_OVERLAP / AMBIGUOUS.
- **WATERMARK_STATUS:** SOURCE_SCOPED_VALID / STALE / UNSUPPORTED / CONTRADICTED / UNKNOWN.
- **DOWNSTREAM_LINEAGE:** COMPLETE / PARTIAL / STALE / CONFLICT / UNKNOWN.
- **CONSUMER_BRIDGE:** CONTINUOUS / CONTINUOUS_WITH_LATE_DATA / NEW_SOURCE_EPOCH / GAP_CONFIRMED / GAP_UNKNOWN / DUPLICATE_OVERLAP / CLOCK_UNRESOLVED / CONFIGURATION_CHANGED / INCOMPATIBLE / UNKNOWN.

No one verdict dimension overrides another. A read-only historical query may remain eligible while a real-time control consumer is blocked.

## 9. Алгоритмы AL361.01–AL361.36

### AL361.01 — Pin recovery-to-observation boundary

Bind AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, exact restored World Model revision, consumer scope and observation cut.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.02 — Inventory observation sources

Enumerate required sensor, tool, human-report, file, network and environment sources with canonical owner, modality and source contract.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.03 — Resolve source identity and epoch

Bind stable source identity separately from device boot, firmware, transport session, connection and runtime epochs; never infer identity from address alone.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.04 — Resolve sequence namespace

Identify sequence-counter scope, reset/wrap behavior, partition key, source retention and deduplication identity before comparing cursors.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.05 — Collect observation frontiers

Collect last acquired, durably persisted, ingested, processed and model-committed positions separately for every source.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.06 — Bind restored consumer state to source cursors

Verify the exact source offsets/sequence positions already reflected in the restored model and its snapshot lineage.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.07 — Audit replayability and retention

Check source rewind capability, retained ranges, retention expiry, cursor validity and proof of gaps; absence of replay support remains explicit.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.08 — Reconcile in-flight and buffered observations

Account for producer buffers, transport queues, broker offsets, consumer buffers, pending batches, callbacks and acknowledgements across the recovery cut.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.09 — Separate temporal dimensions

Preserve event time, acquisition time, ingestion time, processing time, model-commit time and observation publication time with clock-domain metadata.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.10 — Verify clock continuity and conversion

Check source clock identity, monotonicity, drift, offset, leap handling, reset, synchronization evidence and conversion uncertainty.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.11 — Verify sensor configuration continuity

Compare calibration, firmware, hardware identity, sampling rate, units, coordinate frame, orientation and preprocessing configuration across restart.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.12 — Detect source epoch discontinuity

Identify reboot, reconnect, source replacement, counter reset, calibration change, schema migration or coordinate-frame reset; open a new source epoch where canonical evidence requires it.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.13 — Detect observation gaps

Compare expected and observed sequence/time coverage, source heartbeat, acquisition status, known downtime and retention; distinguish proven loss from unknown coverage.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.14 — Detect duplicates and replay overlap

Compare immutable observation identity, source epoch, sequence namespace, payload hash and prior processing/commit receipts; preserve repeated physical observations as distinct when identity evidence differs.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.15 — Detect out-of-order and late observations

Compare event-time order with ingestion/processing order and source-specific watermark/allowed-lateness contracts; retain late events for governed revision.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.16 — Validate watermark provenance

Verify issuer, source partition, time domain, algorithm/version, monotonicity, completeness assumptions and allowed-lateness policy; reject unscoped global watermarks.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.17 — Audit first post-recovery observation

Qualify the first new record after restart against source identity, source epoch, calibration, clock, schema, sequence continuity and raw-data provenance.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.18 — Compare pre- and post-recovery observation distributions

Detect abrupt changes in sampling, noise, modality, calibration, feature distribution or missingness without prematurely attributing them to the external world.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.19 — Separate world change from sensor-chain change

Evaluate whether a mismatch may originate in object/environment change, sensor reboot, calibration drift, clock jump, preprocessing change or transport loss.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.20 — Audit modality synchronization

Check cross-sensor timestamp conversion, capture alignment, buffering delay, shared-trigger evidence and uncertainty before binding observations to one common event.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.21 — Reconcile event identity and segmentation

Pass source-qualified observations to AL-149/150/272-54 event identities and segmentation; preserve alternative boundaries and temporal partial order.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.22 — Reconcile belief-state update lineage

Verify which observations were included in the restored AL-147 belief state, which are new/late, and which require a new version rather than overwrite.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.23 — Reconcile World Model update lineage

Bind AL-113 model revision to the exact observation set, inference version, causal dependencies and commit receipt; do not mutate the model.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.24 — Audit downstream consumer watermarks

Check per-consumer source frontiers, event-time progress, allowed lateness and correction windows; do not infer one global completeness point.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.25 — Audit derived feature and perception lineage

Verify AL-114 feature/recognition outputs reference exact raw observations, calibration, algorithm version, processing attempt and source epoch.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.26 — Audit active perception and deliberate acquisition

Distinguish observations caused by a post-recovery inquiry/action from passive stream continuation; bind request, action, expected observation and authority receipt.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.27 — Audit idempotency at each effect boundary

Separate source delivery, perception processing, belief update, World Model commit, memory write and external effect; require owner-specific idempotency evidence.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.28 — Detect hidden data loss or false continuity

Identify unexplained cursor jumps, sequence resets, silent queue drops, reused session IDs, missing payloads and synthetic interpolation presented as measured data.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.29 — Detect stale-baseline contamination

Find predictions, feature windows, event segments or context pointers that combine pre-recovery and post-recovery observations without a declared continuity contract.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.30 — Assess consumer-specific observation sufficiency

Evaluate whether a declared read, inference, learning, control or external-action consumer has sufficient source coverage, freshness, calibration and uncertainty.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.31 — Build transient observation-bridge graph

Connect recovery receipt, restored model revision, source epochs, cursor frontiers, observation IDs, replay intervals, clock conversions, watermark claims and downstream revisions.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.32 — Compare independent evidence and contradictions

Cross-check source logs, device counters, acquisition records, broker offsets, payload hashes and owner receipts; preserve unresolved disagreement.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.33 — Determine bounded bridge verdict

Return CONTINUOUS, CONTINUOUS_WITH_LATE_DATA, NEW_SOURCE_EPOCH, GAP_CONFIRMED, GAP_UNKNOWN, DUPLICATE_OVERLAP, CLOCK_UNRESOLVED, CONFIGURATION_CHANGED, INCOMPATIBLE or UNKNOWN with evidence.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.34 — Route findings to canonical owners

Route source/clock/calibration issues to AL-114/source owner; temporal/event issues to AL-149/150/238; belief/world updates to AL-147/113; recovery/cursor issues to AL-091/092/360.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.35 — Verify audit non-mutation

Compare canonical source, belief and World Model hashes and confirm no ingestion, replay, watermark advancement, source control, model update or action occurred.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

### AL361.36 — Issue post-recovery observation bridge receipt

Publish exact source epochs/frontiers, gaps, late/duplicate intervals, clock/configuration status, consumer eligibility, uncertainty and owner routes.

**Выход:** read-only finding with source identity/epoch, exact cursor/time range, evidence, uncertainty, consumer scope and canonical owner route.

## 10. Инварианты INV361-01–INV361-44

- **INV361-01:** AL-361 is a read-only cross-owner boundary audit; it is not a sensor driver, stream processor, event store, replay engine or World Model updater.
- **INV361-02:** AL-361 consumes AL-360 recovery re-entry evidence and canonical source-owner contracts.
- **INV361-03:** Stable source identity is distinct from device boot epoch, firmware version, transport session, connection and Cognitive Runtime Epoch.
- **INV361-04:** Sequence numbers are comparable only within their declared source identity, epoch, namespace and partition scope.
- **INV361-05:** Last acquired, durably persisted, ingested, processed and model-committed positions are separate frontiers.
- **INV361-06:** Restored cognitive state is bound to the exact source positions already reflected in its snapshot.
- **INV361-07:** A valid cognitive snapshot without matching source cursor evidence does not prove observation continuity.
- **INV361-08:** Replayability and source retention are source-specific and cannot be inferred from transport protocol names.
- **INV361-09:** Every in-flight buffer, queue, batch, callback and acknowledgement crossing the recovery cut is accounted for or marked unknown.
- **INV361-10:** Event time, acquisition time, ingestion time, processing time and model-commit time remain distinct.
- **INV361-11:** Every timestamp preserves clock domain, precision, conversion and uncertainty metadata.
- **INV361-12:** Clock reset, drift, synchronization loss and time conversion uncertainty are explicit findings.
- **INV361-13:** Sensor calibration, firmware, sampling rate, units, coordinate frame and preprocessing configuration are version-pinned.
- **INV361-14:** Source reboot or session reset cannot silently reuse the prior source epoch.
- **INV361-15:** Missing sequence numbers are not automatically proof of lost observations unless source sequence semantics establish expected coverage.
- **INV361-16:** Absence of an observation is not proof that the external event did not occur.
- **INV361-17:** Repeated payloads are not automatically duplicates; observation identity and acquisition occurrence must be distinguished.
- **INV361-18:** Duplicate delivery, duplicate processing and duplicate committed effect are separate conditions.
- **INV361-19:** Out-of-order arrival does not establish out-of-order occurrence.
- **INV361-20:** Late observations remain available for governed revision under source- and consumer-specific policies.
- **INV361-21:** A watermark is scoped to an issuer, source partition, event-time domain, algorithm and completeness contract.
- **INV361-22:** A watermark is not universal proof that no earlier observation can ever arrive.
- **INV361-23:** Watermark advancement and late-data correction are not performed by AL-361.
- **INV361-24:** The first post-recovery observation is not evidence of continuity until source identity, epoch, calibration, clock and cursor are qualified.
- **INV361-25:** A changed sensor chain is not silently interpreted as a change in the external world.
- **INV361-26:** Cross-modal binding requires compatible time conversions and explicit alignment uncertainty.
- **INV361-27:** Event segmentation and event identity remain owned by AL-149/150/272-54.
- **INV361-28:** Belief-state revision remains owned by AL-147 and cannot overwrite prior evidence.
- **INV361-29:** World Model mutation remains owned by AL-113 and its governed update transaction.
- **INV361-30:** Perception features retain exact raw-observation, calibration, source-epoch and algorithm lineage.
- **INV361-31:** Active acquisition is distinguished from passive continuation and bound to its request and authority.
- **INV361-32:** Each downstream effect boundary has its own idempotency and commit evidence.
- **INV361-33:** Cursor jumps, buffer drops, sequence resets and synthetic interpolation cannot be hidden by aggregate counts.
- **INV361-34:** Pre- and post-recovery observations cannot be combined into one temporal window without a declared continuity contract.
- **INV361-35:** Consumer sufficiency is evaluated per operation; read-only historical access does not imply control/action readiness.
- **INV361-36:** Unresolved source, clock, calibration or retention evidence remains UNKNOWN rather than being estimated away.
- **INV361-37:** AL-361 preserves conflicting source evidence and never chooses the newest timestamp as universal truth.
- **INV361-38:** Findings are routed to canonical owners; AL-361 does not repair source, event, belief or model records.
- **INV361-39:** AL-361 does not acquire new observations, control sensors, replay sources or advance source watermarks.
- **INV361-40:** AL-361 does not authorize physical actions, external operations, memory writes or model updates.
- **INV361-41:** Before/after canonical hashes establish that the audit itself did not mutate owner state.
- **INV361-42:** Identical pinned evidence and owner contracts yield deterministic bridge findings.
- **INV361-43:** Observation bridge verdicts are bounded to exact source epochs, cursor ranges, clock assumptions and consumer scope.
- **INV361-44:** A confirmed gap, unknown gap, late event and duplicate overlap remain distinct verdicts.
- **INV361-45:** Successful observation bridging does not prove complete perception of the external world or subjective continuity.

## 11. Десять временных read-only projections

### 1. RecoveryToObservationBoundaryProjection

recovery receipt, restored cognitive revision, source/target runtime epochs and consumer scope. Временная read-only projection; не canonical store.

### 2. SourceIdentityAndEpochProjection

stable source identity, boot/firmware/transport epochs, session IDs and sequence namespace. Временная read-only projection; не canonical store.

### 3. ObservationFrontierProjection

last acquired, persisted, ingested, processed and model-committed source positions. Временная read-only projection; не canonical store.

### 4. BufferReplayAndGapProjection

retention, replayability, queue/buffer state, in-flight intervals, gaps and cursor overlap. Временная read-only projection; не canonical store.

### 5. TemporalClockAndWatermarkProjection

event/acquisition/ingestion/processing/commit times, clock domains, conversions and scoped watermarks. Временная read-only projection; не canonical store.

### 6. SensorConfigurationContinuityProjection

calibration, firmware, sampling, units, coordinate frames and preprocessing versions. Временная read-only projection; не canonical store.

### 7. FirstObservationQualificationProjection

first post-recovery observation identity, provenance, source epoch and qualification evidence. Временная read-only projection; не canonical store.

### 8. LateDuplicateAndOrderingProjection

late, duplicate, reordered, replay-overlap and correction-window findings. Временная read-only projection; не canonical store.

### 9. CognitiveUpdateLineageProjection

perception features, event segmentation, belief revisions and World Model commit lineage. Временная read-only projection; не canonical store.

### 10. PostRecoveryObservationBridgeReceipt

bounded bridge verdict, consumer-specific sufficiency, blockers, unknowns and canonical owner routes. Временная read-only projection; не canonical store.

## 12. Cross-owner bridge matrix

| Boundary | Canonical owner | Required evidence |
|---|---|---|
| Runtime recovery | AL-091/092/360 | recovery receipt, source/target Runtime Epoch and restored revision |
| Source acquisition | AL-114 | source ID, raw observation, acquisition time, calibration and signal integrity |
| Situation and World Model | AL-113 | exact model revision and observation commit lineage |
| Belief state | AL-147 | observation frontier and belief revision |
| Temporal identity | AL-149 | source clock domain, event time, partial order and temporal identity |
| Event segmentation | AL-150/272-54 | event/episode lineage, boundary revision and late evidence handling |
| Active inquiry | AL-172 | acquisition request, expected observation and action authority |
| Cognitive cycle | AL-187 | run/event contracts, component versions and reproducibility |
| Incomplete event reconstruction | AL-238 | gaps, alternatives and causal/temporal uncertainty |
| Event assertion semantics | AL-333 | typed assertion, provenance and cross-owner conformance |

## 13. Late observations and revision semantics

A late observation must not be discarded merely because a downstream event window or cognitive cycle has progressed. The canonical owner decides whether and how to revise its representation.

AL-361 only verifies:
- whether the observation is genuinely late relative to a valid source-scoped watermark;
- whether it belongs to a prior event/episode or creates a new event hypothesis;
- which prior feature, event, belief and World Model revisions consumed the earlier evidence;
- which downstream claims may be affected;
- whether a consumer permits provisional results and later corrections;
- whether the revision is recorded as a successor with preserved provenance.

A late observation never silently rewrites a committed history, erases the original prediction error, or retroactively claims that the system had known the observation earlier.

## 14. Source discontinuity and sensor-chain changes

The audit must distinguish:
- physical sensor replacement;
- device reboot or firmware update;
- transport reconnect with a new sequence namespace;
- calibration change;
- sampling-rate change;
- clock reset or synchronization loss;
- coordinate-frame reset;
- preprocessing/model version change;
- genuine environmental change;
- unknown cause.

If the sensor chain changes, the first post-recovery measurement may require requalification before it can be compared with the pre-recovery baseline. A difference in observed values cannot be attributed to the world until source-chain alternatives are assessed.

## 15. Canonical owner routing

- **AL-091/092/360:** recovery receipt, runtime epoch, restored state and cursor consistency.
- **AL-114:** source identity, sensor acquisition, calibration, raw observation and preprocessing.
- **AL-113:** situation state and World Model update lineage.
- **AL-147:** belief-state inclusion and revision.
- **AL-149:** source/event time and temporal ordering.
- **AL-150/272-54:** event segmentation and episode continuity.
- **AL-172:** active acquisition and inquiry provenance.
- **AL-187:** cognitive cycle execution and reproducibility.
- **AL-238:** missing/late evidence and alternative reconstruction.
- **AL-333:** cross-owner event assertion semantics.

AL-361 routes findings; it does not repair, replay, ingest or update canonical owner state.

## 16. Output contract

Read-only Post-Recovery Observation Bridge Receipt:
- recovery operation, Cognitive Identity, Runtime Epoch and restored model revision;
- stable source IDs, source epochs and transport/session epochs;
- exact sequence namespace and source partition;
- last acquired/persisted/ingested/processed/model-committed frontiers;
- in-flight/buffered/replayable/unavailable intervals;
- raw observation identities and payload hashes;
- event/acquisition/ingestion/processing/commit times and clock domains;
- clock conversion, drift, reset and uncertainty evidence;
- calibration, firmware, sampling, units, coordinate frame and preprocessing versions;
- first post-recovery observation qualification;
- confirmed/unknown gaps, duplicates, replay overlap, out-of-order and late observations;
- watermark provenance and allowed-lateness policy;
- downstream perception/event/belief/World Model lineage;
- consumer-specific bridge verdict, blockers and unknowns;
- canonical owner routes;
- before/after non-mutation proof;
- explicit `observation_acquisition_authorized=false`, `source_replay_authorized=false`, `watermark_advance_authorized=false`, `belief_update_authorized=false`, `world_model_update_authorized=false`, `external_action_authorized=false`.

## 17. Acceptance criteria

- Source identity, source epoch, transport epoch and Runtime Epoch are distinct.
- All source cursor frontiers are separate and bound to the restored model snapshot.
- Buffer, queue, in-flight and replay intervals are reconciled or marked unknown.
- Event/acquisition/ingestion/processing/commit time and clock domain are preserved.
- Clock drift, reset and conversion uncertainty are explicit.
- Sensor calibration, firmware, units, sampling, coordinate frame and preprocessing versions are checked.
- First post-recovery observation is qualified against the source contract.
- Gaps, duplicates, replay overlap, out-of-order and late observations are distinguished.
- Watermark provenance and lateness semantics are source/partition scoped.
- Late observations preserve history and trigger only owner-governed revision proposals.
- Event, belief and World Model lineage is pinned to exact observation sets.
- Consumer sufficiency is evaluated independently per operation.
- Unknown source coverage remains unknown; no missing observations are invented.
- Before/after hashes establish non-mutation.
- No sensor acquisition, replay, watermark advancement, model update or action is invoked.

## 18. EXP-274 — 84 scenarios

Полный набор T274-001–T274-084 находится в `docs/experiments/274_AL361_POST_RECOVERY_OBSERVATION_BRIDGE_VALIDATION_PLAN.md`.

## 19. Maturity and implementation boundary

**L1 — current:** Research 60, architecture specification, 36 algorithms, 44 invariants, 10 transient read-only projections and EXP-274 plan.

**L2 — before implementation:**
1. Owner review by AL-091/092/360, AL-114, AL-113, AL-147, AL-149/150/272-54, AL-172, AL-187, AL-238 and AL-333.
2. Inspect real source adapters, source identities, sequence namespaces, replay/retention guarantees and cursor semantics.
3. Define per-source event/acquisition/ingestion/processing/commit timestamp contract.
4. Inspect clock synchronization and calibration version evidence.
5. Define source-specific watermark/lateness semantics where available; do not require watermarks from sources that do not provide them.
6. Map first post-recovery observation and late-data revision lineage through perception, event, belief and World Model owners.
7. Create fixtures for source reboot, reconnect, cursor gap, duplicate replay, late event, clock jump, calibration change and modality desynchronization.
8. Implement only read-only adapters after owner approval.
9. No GitHub Actions/CI during intermediate steps.

**L3 — independent validation:** source identity/epoch, cursor reconciliation, temporal semantics, buffer coverage, late/duplicate handling, calibration continuity, downstream lineage, consumer sufficiency and non-mutation.

**L4:** production assurance only after owner review and independent validation. No universal claim of complete perception or lossless observation is implied.

## 20. Open questions

1. Which canonical owner exposes per-source consumed frontiers in a form that can be bound to the AL-360 restored model manifest?
2. Which physical sensors expose durable sequence IDs and boot epochs, and which expose only best-effort timestamps?
3. How are source offsets retained when sensor data is stored locally before upload?
4. Which sensor clock domains are synchronized, and what are their uncertainty bounds?
5. How are calibration and firmware transitions linked to observation identity?
6. Which source adapters can replay data, and what retention windows apply?
7. Which downstream consumers support late-data correction versus requiring a fresh event/episode?
8. How is a watermark defined for a source with unbounded or unknown delay?
9. How are duplicate physical observations distinguished from duplicate transport delivery?
10. Which model consumers can operate on partial observation coverage without unsafe assumptions?

## 21. Итоговый архитектурный контракт

AL-361 отвечает на вопрос:

**«После восстановления мы действительно продолжаем воспринимать тот же поток мира — или получили новый поток, в котором есть пропуски, повторы, сдвиги времени, изменения сенсоров и ещё не учтённые события?»**

Принцип: непрерывность когнитивного состояния не доказывает непрерывность наблюдения; непрерывность источника не доказывает полноту наблюдений; полнота доставки не доказывает однократность когнитивного эффекта. Все три утверждения проверяются отдельно.
