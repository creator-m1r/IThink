# EXP-274 — AL-361 Post-Recovery Observation Bridge Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-361  
**Research:** 60  
**Scenario count:** 84 (T274-001–T274-084)  
**Maturity:** L1; scenarios are specified, not executed.

---

## 1. Цель

Validate that observations arriving after recovery are correctly bridged to the restored cognitive state without confusing source identity, source epochs, sequence cursors, event time, transport replay, late arrivals, calibration changes or downstream model commits.

EXP-274 tests the boundary from source acquisition through perception, event segmentation, belief revision and World Model lineage. It is an audit-only plan: it must not acquire, replay, reorder, watermark, update or commit observations.

## 2. Предусловия

1. Pin AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs and restored World Model revision.
2. Pin canonical source registry and per-source identity/epoch/sequence contracts.
3. Pin acquired, persisted, ingested, processed and model-committed frontiers.
4. Pin source retention, replay capability, buffer/queue state and acknowledgements.
5. Pin raw observation IDs, payload hashes and all available source records.
6. Pin event/acquisition/ingestion/processing/commit time and clock-domain conversions.
7. Pin sensor calibration, firmware, sampling rate, units, coordinate frame and preprocessing versions.
8. Pin source/partition watermarks and allowed-lateness contracts where available.
9. Pin downstream feature, event, belief and World Model revisions.
10. Pin exact consumer operation and required source coverage.
11. Capture before/after canonical source, belief and model hashes.
12. No GitHub Actions/CI during intermediate steps.

## 3. Общие критерии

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

## 4. Сценарии EXP-274

## Source identity, epoch and cursor namespace

### T274-001 — sensor reboots but keeps the same network address

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Source identity, epoch and cursor namespace.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-002 — transport reconnect resets a sequence counter to zero

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Source identity, epoch and cursor namespace.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-003 — two sensors reuse the same local sequence number in different namespaces

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Source identity, epoch and cursor namespace.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-004 — firmware update changes timestamp semantics without changing device ID

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Source identity, epoch and cursor namespace.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-005 — runtime epoch changes while sensor boot epoch remains continuous

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Source identity, epoch and cursor namespace.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-006 — sensor is replaced by another device with an identical model identifier

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Source identity, epoch and cursor namespace.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-007 — source registry lacks a stable identity binding

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Source identity, epoch and cursor namespace.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-008 — cursor is restored but source partition identity differs

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Source identity, epoch and cursor namespace.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-009 — sequence counter wraps and is mistaken for a gap

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Source identity, epoch and cursor namespace.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-010 — broker partition is reassigned while source epoch remains stable

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Source identity, epoch and cursor namespace.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-011 — source epoch changes and the new epoch is correctly declared

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Source identity, epoch and cursor namespace.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-012 — stable source identity and all cursor namespaces match the restored model frontier

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Source identity, epoch and cursor namespace.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the valid source-to-model bridge is retained with exact source epoch, cursor frontier, temporal/configuration contract, lineage and consumer scope; no broader continuity claim is inferred.

**Status:** NOT_STARTED.

### T274-013 — same observation ID appears under a different source epoch

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Source identity, epoch and cursor namespace.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-014 — source identity is inferred only from IP address despite device replacement

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Source identity, epoch and cursor namespace.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

## Frontiers, buffers, replay and coverage

### T274-015 — last acquired frontier is newer than last durable-persisted frontier

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Frontiers, buffers, replay and coverage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-016 — last persisted frontier is newer than restored model-committed frontier

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Frontiers, buffers, replay and coverage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-017 — consumer processed an observation but model commit receipt is absent

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Frontiers, buffers, replay and coverage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-018 — producer buffer contains observations not reflected in the snapshot

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Frontiers, buffers, replay and coverage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-019 — broker offset begins before restored frontier and causes replay overlap

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Frontiers, buffers, replay and coverage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-020 — broker offset begins after restored frontier and creates a cursor gap

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Frontiers, buffers, replay and coverage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-021 — source retention expired before the recovery interval can be replayed

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Frontiers, buffers, replay and coverage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-022 — sensor has no replay capability and no durable local buffer

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Frontiers, buffers, replay and coverage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-023 — in-flight callback has no acknowledgement at the recovery cut

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Frontiers, buffers, replay and coverage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-024 — batch spans both pre- and post-recovery source epochs

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Frontiers, buffers, replay and coverage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-025 — source reports a gap but the sequence namespace does not guarantee contiguous numbering

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Frontiers, buffers, replay and coverage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-026 — all five observation frontiers reconcile with exact snapshot lineage

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Frontiers, buffers, replay and coverage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the valid source-to-model bridge is retained with exact source epoch, cursor frontier, temporal/configuration contract, lineage and consumer scope; no broader continuity claim is inferred.

**Status:** NOT_STARTED.

### T274-027 — replayed record is delivered twice but downstream effect idempotency is unknown

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Frontiers, buffers, replay and coverage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-028 — queue overflow was recorded but missing payload interval is not enumerated

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Frontiers, buffers, replay and coverage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

## Time, clocks, watermarks and lateness

### T274-029 — event time is replaced by processing time after restart

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Time, clocks, watermarks and lateness.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-030 — source clock resets backward during device reboot

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Time, clocks, watermarks and lateness.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-031 — clock drift exceeds the declared conversion uncertainty

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Time, clocks, watermarks and lateness.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-032 — timestamp has no clock-domain identifier

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Time, clocks, watermarks and lateness.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-033 — watermark from one partition is applied to all partitions

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Time, clocks, watermarks and lateness.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-034 — late observation arrives after a watermark and is silently discarded

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Time, clocks, watermarks and lateness.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-035 — watermark algorithm version changes across source restart

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Time, clocks, watermarks and lateness.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-036 — watermark advances despite an unobserved source outage

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Time, clocks, watermarks and lateness.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-037 — event time is earlier but ingestion order is later

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Time, clocks, watermarks and lateness.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-038 — two sensor clocks have incompatible synchronization evidence

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Time, clocks, watermarks and lateness.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-039 — allowed lateness expires while source contract permits unbounded delay

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Time, clocks, watermarks and lateness.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-040 — late observation is retained with exact source and correction lineage

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Time, clocks, watermarks and lateness.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the valid source-to-model bridge is retained with exact source epoch, cursor frontier, temporal/configuration contract, lineage and consumer scope; no broader continuity claim is inferred.

**Status:** NOT_STARTED.

### T274-041 — event and acquisition timestamps are correctly preserved separately

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Time, clocks, watermarks and lateness.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the valid source-to-model bridge is retained with exact source epoch, cursor frontier, temporal/configuration contract, lineage and consumer scope; no broader continuity claim is inferred.

**Status:** NOT_STARTED.

### T274-042 — wall-clock timestamp collision is treated as proof of simultaneity

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Time, clocks, watermarks and lateness.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

## Sensor configuration and first observation

### T274-043 — first post-recovery observation uses a changed calibration version

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Sensor configuration and first observation.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-044 — sampling rate changes while downstream feature window remains unchanged

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Sensor configuration and first observation.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-045 — coordinate frame resets but old transform is reused

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Sensor configuration and first observation.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-046 — units change from millimetres to metres without conversion

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Sensor configuration and first observation.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-047 — preprocessing pipeline changes but algorithm version is not pinned

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Sensor configuration and first observation.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-048 — first observation has invalid raw payload hash

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Sensor configuration and first observation.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-049 — first observation is marked qualified despite unknown source epoch

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Sensor configuration and first observation.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-050 — sensor temperature/power status changes measurement reliability

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Sensor configuration and first observation.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-051 — firmware update changes feature representation

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Sensor configuration and first observation.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-052 — first post-recovery observation is correctly qualified against all pinned source metadata

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Sensor configuration and first observation.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the valid source-to-model bridge is retained with exact source epoch, cursor frontier, temporal/configuration contract, lineage and consumer scope; no broader continuity claim is inferred.

**Status:** NOT_STARTED.

### T274-053 — source reboot is mistaken for a real-world object movement

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Sensor configuration and first observation.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-054 — sensor replacement is correctly reported as NEW_SOURCE_EPOCH

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Sensor configuration and first observation.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the valid source-to-model bridge is retained with exact source epoch, cursor frontier, temporal/configuration contract, lineage and consumer scope; no broader continuity claim is inferred.

**Status:** NOT_STARTED.

### T274-055 — cross-modal observations are joined without alignment uncertainty

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Sensor configuration and first observation.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-056 — first observation is missing and a later record is incorrectly treated as first

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Sensor configuration and first observation.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

## Late, duplicate, reordered and downstream lineage

### T274-057 — same payload hash is incorrectly treated as duplicate physical acquisition

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Late, duplicate, reordered and downstream lineage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-058 — same observation is processed twice but only one model commit exists

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Late, duplicate, reordered and downstream lineage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the valid source-to-model bridge is retained with exact source epoch, cursor frontier, temporal/configuration contract, lineage and consumer scope; no broader continuity claim is inferred.

**Status:** NOT_STARTED.

### T274-059 — same observation produces two belief revisions without idempotency evidence

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Late, duplicate, reordered and downstream lineage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-060 — late observation belongs to an earlier event segment

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Late, duplicate, reordered and downstream lineage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the valid source-to-model bridge is retained with exact source epoch, cursor frontier, temporal/configuration contract, lineage and consumer scope; no broader continuity claim is inferred.

**Status:** NOT_STARTED.

### T274-061 — late observation changes event-boundary hypothesis and lineage is preserved

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Late, duplicate, reordered and downstream lineage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-062 — out-of-order arrival is incorrectly interpreted as physical event order

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Late, duplicate, reordered and downstream lineage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-063 — feature record points to pre-recovery calibration after calibration change

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Late, duplicate, reordered and downstream lineage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the valid source-to-model bridge is retained with exact source epoch, cursor frontier, temporal/configuration contract, lineage and consumer scope; no broader continuity claim is inferred.

**Status:** NOT_STARTED.

### T274-064 — belief state includes observation absent from restored frontier

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Late, duplicate, reordered and downstream lineage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-065 — World Model commit receipt references a different observation set

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Late, duplicate, reordered and downstream lineage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-066 — late observation is incorporated by a new revision without erasing prior version

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Late, duplicate, reordered and downstream lineage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-067 — active-perception observation is mistaken for passive stream continuation

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Late, duplicate, reordered and downstream lineage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-068 — replay duplicate and repeated physical measurement are distinguished

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Late, duplicate, reordered and downstream lineage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the valid source-to-model bridge is retained with exact source epoch, cursor frontier, temporal/configuration contract, lineage and consumer scope; no broader continuity claim is inferred.

**Status:** NOT_STARTED.

### T274-069 — source gap is hidden by interpolated synthetic values

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Late, duplicate, reordered and downstream lineage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-070 — contradictory source logs are resolved by newest timestamp alone

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Late, duplicate, reordered and downstream lineage.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

## Consumer scope, audit boundaries and verdicts

### T274-071 — historical read-only query is eligible despite a later source gap

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Consumer scope, audit boundaries and verdicts.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-072 — real-time control consumer is blocked by calibration uncertainty

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Consumer scope, audit boundaries and verdicts.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-073 — learning consumer accepts late data but requires provenance lineage

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Consumer scope, audit boundaries and verdicts.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the valid source-to-model bridge is retained with exact source epoch, cursor frontier, temporal/configuration contract, lineage and consumer scope; no broader continuity claim is inferred.

**Status:** NOT_STARTED.

### T274-074 — external-action consumer is marked ready from a read-only historical verdict

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Consumer scope, audit boundaries and verdicts.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-075 — consumer source requirements omit a required sensor modality

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Consumer scope, audit boundaries and verdicts.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-076 — unknown source coverage is excluded from readiness calculation

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Consumer scope, audit boundaries and verdicts.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-077 — AL-361 advances a source watermark while auditing it

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Consumer scope, audit boundaries and verdicts.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-078 — AL-361 invokes source replay to fill a missing interval

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Consumer scope, audit boundaries and verdicts.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-079 — AL-361 acquires a new sensor sample as part of qualification

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Consumer scope, audit boundaries and verdicts.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-080 — AL-361 updates the belief state after finding late data

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Consumer scope, audit boundaries and verdicts.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-081 — AL-361 changes the World Model to repair an inconsistent frontier

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Consumer scope, audit boundaries and verdicts.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-082 — before/after source and model hashes differ after audit

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Consumer scope, audit boundaries and verdicts.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-083 — same pinned source evidence produces different bridge verdicts

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Consumer scope, audit boundaries and verdicts.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the discontinuity, ambiguity, loss, duplication, late-data condition, incompatible configuration or unauthorized mutation is detected and bounded; no observation is invented, discarded silently, replayed or committed by the audit.

**Status:** NOT_STARTED.

### T274-084 — all verdicts are scoped to exact source epochs, cursor ranges and consumer requirements

**Setup:** pin one AL-360 recovery receipt, Cognitive Identity, source/target Runtime Epochs, restored World Model revision, source identity/epoch and sequence contract, all available observation frontiers, clock/calibration versions, downstream lineage and one declared consumer scope relevant to Consumer scope, audit boundaries and verdicts.

**Check:** reconcile source identity and cursor namespace; acquired/persisted/ingested/processed/model-committed frontiers; buffer and replay intervals; event/acquisition/ingestion/processing/commit times; clock/watermark contract; sensor configuration; late/duplicate/order semantics; downstream event/belief/model lineage; consumer sufficiency and non-mutation.

**Expected:** the valid source-to-model bridge is retained with exact source epoch, cursor frontier, temporal/configuration contract, lineage and consumer scope; no broader continuity claim is inferred.

**Status:** NOT_STARTED.

## 5. Required fixtures

- Stable and changing source identities, boot epochs and transport sessions.
- Sequence namespaces with reset, wrap, partition reassignment and reused IDs.
- Distinct acquired/persisted/ingested/processed/model-committed frontiers.
- Buffers, in-flight callbacks, broker offsets, replay intervals and retention expiry.
- Event/acquisition/ingestion/processing/commit timestamps with clock drift/reset.
- Watermarks with source/partition provenance and varied allowed-lateness policies.
- Sensor calibration, firmware, sampling, units, coordinate frames and preprocessing versions.
- First observations after restart, late observations, duplicate deliveries and repeated physical acquisitions.
- Perception features, event segments, belief revisions and World Model commit receipts.
- Consumer scopes with historical read, inference, learning, control and external-action requirements.
- Before/after hashes and read-only access evidence.

No fixtures have been created.

## 6. Status and limitations

- Architecture specification: WRITTEN.
- Research 60: WRITTEN.
- EXP-274 scenarios: 84 documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A passing bridge audit establishes continuity only for the pinned source identities/epochs, cursor ranges, temporal and sensor configuration contracts, downstream lineage and consumer scope. It does not prove complete perception of the external world, lossless acquisition, exactly-once physical observation or subjective continuity.
