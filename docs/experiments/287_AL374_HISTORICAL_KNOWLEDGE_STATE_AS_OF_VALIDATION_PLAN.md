# EXP-287 — AL-374 Historical Knowledge-State Reconstruction & As-Of Consistency Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-374  
**Research:** 73  
**Scenario count:** 88 (T287-001–T287-088)  
**Maturity:** L1; scenarios specified, not executed.

## 1. Цель

Validate historical knowledge-state reconstruction for exact as-of queries across world-validity, source availability, system receipt, persistence, consumer accessibility, retrieval, attention/workspace, representation, belief and hindsight layers.

EXP-287 checks temporal dimension semantics, historical version pins, snapshot cuts, late-arriving evidence, owner watermarks, consumer visibility, epistemic status transitions, partial order, clock uncertainty, absence claims, source coverage, recovery epochs and hindsight leakage.

It does not create events, query a temporal database, run replay, mutate historical records, infer unrecorded awareness or explain decisions.

## 2. Required pinned inputs

1. Exact historical query: valid-time target/interval, knowledge-time cutoff, consumer, context and requested epistemic layer(s).
2. Temporal interpretation and inclusion policy for every requested layer.
3. Owner snapshot IDs, schema/model/transform/policy versions and consistency cut.
4. Event IDs, valid-time intervals, event/observation/publication/receipt/ingestion/processing/persistence/retrieval/representation/commit times where available.
5. Clock source, precision, offset and uncertainty intervals.
6. Canonical historical object/version/hash and owner revision histories.
7. Source provenance, publication versions, receipt and persistence receipts.
8. Historical consumer identity, access policy and compatibility contract.
9. Retrieval events/cues, workspace/attention admission and representation receipts.
10. Historical belief/epistemic status and revision transitions.
11. Partial-order and temporal-relation receipts.
12. Partition coverage, watermarks, late-event policy and unclosed intervals.
13. Recovery epoch and post-recovery reconciliation references.
14. Hindsight records, later corrections and AL-373 update lineage.
15. AL-130 trace/replay references where relevant; no replay execution by AL-374.
16. Before/after hashes and read-only audit evidence.

## 3. General pass criteria

A scenario passes only when the query semantics are explicit; valid-time and knowledge-time remain separate; historical versions and consumer identity are pinned; each layer uses owner-issued evidence appropriate to that layer; late evidence is not backdated; historical epistemic status is reconstructed from historical revisions; partial order and clock uncertainty are preserved; absence claims are bounded by search/observation coverage; hindsight is segregated; owner conflicts and missingness remain visible; and AL-374 performs no canonical mutation.

## 4. Scenarios EXP-287

### T287-001 — Historical query says 'as of yesterday' but omits valid-time versus knowledge-time

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: historical query says 'as of yesterday' but omits valid-time versus knowledge-time.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-002 — Valid-time interval is confused with database transaction time

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: valid-time interval is confused with database transaction time.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-003 — An event occurred before cutoff but evidence arrived after cutoff

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: an event occurred before cutoff but evidence arrived after cutoff.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-004 — Source publication predates cutoff but system received it later

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: source publication predates cutoff but system received it later.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-005 — System received a record but persisted it after the cutoff

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: system received a record but persisted it after the cutoff.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-006 — Record persisted but exact consumer lacked access at the cutoff

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: record persisted but exact consumer lacked access at the cutoff.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-007 — Consumer could access a record but no retrieval event exists

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: consumer could access a record but no retrieval event exists.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-008 — Retrieval occurred but no attention/workspace admission is recorded

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: retrieval occurred but no attention/workspace admission is recorded.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-009 — Attention/workspace admission exists but no evidence of belief formation

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: attention/workspace admission exists but no evidence of belief formation.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-010 — Current belief status is substituted for historical belief status

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: current belief status is substituted for historical belief status.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-011 — Historical claim revision sequence has a missing transition

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: historical claim revision sequence has a missing transition.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-012 — Current object head replaces the historical object version

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: current object head replaces the historical object version.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-013 — Historical schema version is unavailable

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: historical schema version is unavailable.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-014 — Owner snapshots refer to incompatible consistency cuts

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: owner snapshots refer to incompatible consistency cuts.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-015 — Partition watermark excludes late-arriving events

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: partition watermark excludes late-arriving events.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-016 — Late event is backdated into historical knowledge view

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: late event is backdated into historical knowledge view.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-017 — Event time is available but observation time is missing

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: event time is available but observation time is missing.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-018 — Publication time is mistaken for receipt time

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: publication time is mistaken for receipt time.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-019 — Timestamp equality is treated as simultaneity

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: timestamp equality is treated as simultaneity.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-020 — Two events have incomparable partial-order relations

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: two events have incomparable partial-order relations.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-021 — Display order is treated as causal order

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: display order is treated as causal order.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-022 — Clock offset uncertainty is discarded

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: clock offset uncertainty is discarded.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-023 — Time interval is converted into an unjustified exact instant

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: time interval is converted into an unjustified exact instant.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-024 — Recurring event class is mistaken for a unique event instance

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: recurring event class is mistaken for a unique event instance.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-025 — Temporal context neighbors are reconstructed without provenance

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: temporal context neighbors are reconstructed without provenance.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-026 — Contextual adjacency is treated as causal dependency

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: contextual adjacency is treated as causal dependency.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-027 — Source memory is replaced with reconstructive source guess

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: source memory is replaced with reconstructive source guess.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-028 — World-validity view is mixed with source-availability view

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: world-validity view is mixed with source-availability view.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-029 — Source availability is mistaken for system awareness

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: source availability is mistaken for system awareness.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-030 — System-wide existence is mistaken for consumer visibility

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: system-wide existence is mistaken for consumer visibility.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-031 — Access permission from current policy is projected backward

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: access permission from current policy is projected backward.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-032 — Historical context uses current domain or environment version

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: historical context uses current domain or environment version.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-033 — Unit or coordinate-frame revision differs at historical cutoff

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: unit or coordinate-frame revision differs at historical cutoff.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-034 — Recovery epoch mixes pre-recovery and post-recovery records

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: recovery epoch mixes pre-recovery and post-recovery records.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-035 — Stream watermark is treated as proof of complete history

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: stream watermark is treated as proof of complete history.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-036 — Missing event is reported as event did not occur

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: missing event is reported as event did not occur.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-037 — No retrieval result is reported as a negative observation

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: no retrieval result is reported as a negative observation.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-038 — Retrieval failure is reported as absence of knowledge

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: retrieval failure is reported as absence of knowledge.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-039 — Access denial is reported as absence of source

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: access denial is reported as absence of source.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-040 — Unobserved interval is treated as a confirmed negative

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: unobserved interval is treated as a confirmed negative.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-041 — Absence claim lacks search universe and observation coverage

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: absence claim lacks search universe and observation coverage.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-042 — Later correction is inserted into historical belief snapshot

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: later correction is inserted into historical belief snapshot.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-043 — Hindsight explanation is presented as contemporaneous knowledge

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: hindsight explanation is presented as contemporaneous knowledge.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-044 — AL-336 decision explanation is incorrectly used as whole knowledge state

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: al-336 decision explanation is incorrectly used as whole knowledge state.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-045 — AL-367 exposure state is mistaken for internal belief state

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: al-367 exposure state is mistaken for internal belief state.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-046 — AL-373 updated memory loses original-vs-later temporal distinction

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: al-373 updated memory loses original-vs-later temporal distinction.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-047 — Historical workspace snapshot includes later admitted item

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: historical workspace snapshot includes later admitted item.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-048 — Historical representation is reconstructed from current workspace

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: historical representation is reconstructed from current workspace.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-049 — Historical epistemic label is promoted from inferred to observed

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: historical epistemic label is promoted from inferred to observed.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-050 — Confidence/calibration value from current model is projected backward

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: confidence/calibration value from current model is projected backward.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-051 — Consumer identity is missing from historical query

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: consumer identity is missing from historical query.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-052 — Different consumer sees different versions at same cutoff

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: different consumer sees different versions at same cutoff.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-053 — Policy version changed but historical access is recomputed under current policy

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: policy version changed but historical access is recomputed under current policy.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-054 — Snapshot is consistent but source partition coverage is incomplete

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: snapshot is consistent but source partition coverage is incomplete.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-055 — Owner receipt omits precision or clock source

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: owner receipt omits precision or clock source.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-056 — Two owners provide conflicting event-time values

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: two owners provide conflicting event-time values.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-057 — Unknown timestamp is filled from neighboring event

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: unknown timestamp is filled from neighboring event.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-058 — Partial order is forced into total order for display

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: partial order is forced into total order for display.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-059 — Historical record was deleted under retention policy

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: historical record was deleted under retention policy.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-060 — Redacted historical evidence is represented as nonexistent

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: redacted historical evidence is represented as nonexistent.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-061 — Historical version cannot be retrieved and current version is used as fallback

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: historical version cannot be retrieved and current version is used as fallback.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-062 — Replay reference is missing but reconstruction claims reproducibility

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: replay reference is missing but reconstruction claims reproducibility.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-063 — Reconstruction uses a later rule/model version without labeling it

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: reconstruction uses a later rule/model version without labeling it.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-064 — Current ontology changes historical entity interpretation

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: current ontology changes historical entity interpretation.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-065 — Historical alias resolution maps to a different entity version

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: historical alias resolution maps to a different entity version.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-066 — Late observation is included in world-validity layer but not knowledge layer

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: late observation is included in world-validity layer but not knowledge layer.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-067 — Evidence source is valid historically but was not yet published

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: evidence source is valid historically but was not yet published.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-068 — Claim valid-time starts after requested target

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: claim valid-time starts after requested target.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-069 — Claim valid-time ended before requested target

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: claim valid-time ended before requested target.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-070 — Claim interval is open-ended without owner-issued semantics

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: claim interval is open-ended without owner-issued semantics.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-071 — Knowledge receipt time is uncertain across cutoff boundary

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: knowledge receipt time is uncertain across cutoff boundary.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-072 — Events share coarse timestamp but order is unknown

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: events share coarse timestamp but order is unknown.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-073 — Negative result and no-result are collapsed

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: negative result and no-result are collapsed.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-074 — Unrecorded awareness is inferred from downstream action

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: unrecorded awareness is inferred from downstream action.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-075 — Downstream action is treated as proof of a particular belief

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: downstream action is treated as proof of a particular belief.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-076 — Historical view reports complete despite missing owner

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: historical view reports complete despite missing owner.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-077 — Resource limit omits partitions without marking partial coverage

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: resource limit omits partitions without marking partial coverage.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-078 — Read-only audit mutates a canonical historical record

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: read-only audit mutates a canonical historical record.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-079 — Before/after hashes are missing

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: before/after hashes are missing.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-080 — Same query and pinned inputs produce nondeterministic layer membership

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: same query and pinned inputs produce nondeterministic layer membership.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-081 — Historical state reconstruction claims objective truth rather than recorded knowledge

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: historical state reconstruction claims objective truth rather than recorded knowledge.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-082 — Unrecorded cognitive state is presented as exactly recoverable

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: unrecorded cognitive state is presented as exactly recoverable.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-083 — Consumer view mixes persisted and retrieved layers

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: consumer view mixes persisted and retrieved layers.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-084 — Source receipt is confused with source publication

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: source receipt is confused with source publication.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-085 — Historical policy authorization is inferred from current permission

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: historical policy authorization is inferred from current permission.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-086 — Temporal context reinstatement is treated as exact event timestamp

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: temporal context reinstatement is treated as exact event timestamp.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-087 — Temporal neighborhood reconstruction omits alternative adjacent events

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: temporal neighborhood reconstruction omits alternative adjacent events.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

### T287-088 — Historical state query lacks explicit hindsight separation

**Setup:** pin historical query target(s), valid-time and knowledge-time, requested layer, consumer/context, snapshot cut, schema/model/policy versions, owner records and revision histories, source and receipt times, clock precision/uncertainty, partition coverage/watermarks, access/retrieval/workspace/belief receipts, hindsight records and before/after hashes. Introduce the condition: historical state query lacks explicit hindsight separation.

**Check:** inspect temporal inclusion predicates separately for world validity and knowledge availability; exact historical version and consumer contract; owner-issued layer evidence; partial order and clock uncertainty; late-arriving evidence and hindsight separation; source/partition coverage and negative-result semantics; missing owner receipts, incompatible snapshots and recovery epochs; deterministic verdict and non-mutation. Do not repair records, infer missing events or substitute current state.

**Expected:** deterministic layer-specific verdict with exact owner references, source/version/time pins, coverage boundaries and unresolved dimensions. No future leakage, current-head substitution, unjustified total order, unsupported absence claim or invented historical awareness.

**Status:** NOT_STARTED.

## 5. Fixture requirements

- Bitemporal claim fixtures with independent valid-time and transaction/knowledge-time intervals.
- Source publication, external availability, receipt, ingestion, persistence, retrieval, attention, representation and belief events with intentionally different timestamps.
- Late-arriving observations and corrections about earlier world events.
- Historical object revisions, current heads, deleted/retained historical versions and missing revision events.
- Multiple consumers with different historical access policies and schema/model compatibility.
- Partial-order event sets, clock offsets, coarse timestamps, uncertain intervals and incomparable events.
- Snapshot cuts with consistent and inconsistent owner watermarks, missing partitions and late-event policies.
- Recovery epoch transitions and post-recovery reconciliation.
- Source availability without system receipt; persisted without retrieval; retrieved without workspace admission; represented without belief.
- Hindsight evidence, historical belief changes, retracted sources and current corrections.
- Absence/no-result/access-denial/retrieval-failure/unobserved-interval cases with complete and incomplete search coverage.
- Temporal context-neighbor reconstructions with direct, inferred and ambiguous adjacency.
- Before/after hashes for all canonical records and query projections.

No fixtures have been created.

## 6. Validation status and limitations

Architecture specification WRITTEN; Research 73 WRITTEN; 88 scenarios documented, NOT_STARTED; owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT RUN by project rule.

Passing EXP-287 provides bounded evidence that the specified historical layers are faithfully reconstructed from pinned records. It does not prove objective world truth, complete source-universe capture, or recoverability of unrecorded cognitive states.
