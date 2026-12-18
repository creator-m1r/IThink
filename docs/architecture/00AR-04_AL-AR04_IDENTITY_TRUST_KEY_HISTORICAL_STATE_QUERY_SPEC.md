# Identity Trust Key Historical State Query Specification

**Идентификатор:** AL-AR04-IDV-TR05-LC05  
**Версия:** 1.0.0  
**Дата:** 2026-12-18  
**Статус:** IMPLEMENTATION ADDED — CI VERIFICATION PENDING  
**Компонент:** `IdentityTrustKeyLifecycleReplay::stateAt`  
**Prerequisites:** TR-01 snapshot codec; TR-02 root-signature verification; TR-03 snapshot-chain validation; TR-04 lifecycle replay.

## 1. Purpose

This specification defines a deterministic historical query over a root-authenticated trust-registry snapshot chain. The query answers a narrowly defined question:

> Given a key identifier, a publisher-claimed effective instant, and an exact authenticated registry sequence, what operational state and compromise knowledge are represented by that registry prefix for the claimed instant?

The answer is a reconstruction under explicit policy. It is not proof that the claimed effective timestamp is true, nor proof that a human or external system actually knew an event at the time stated in the registry.

The query separates two axes:

1. **Knowledge axis:** what signed registry records existed in the selected snapshot sequence.
2. **Claimed effective-time axis:** which of those records claim to have taken effect by the requested instant.

Neither axis is silently substituted for the other.

## 2. Public API

```php
stateAt(
    array $signedSnapshots,
    array $configuredRootAnchors,
    string $keyId,
    string $claimedTime,
    int $registrySequence,
    string $policyVersion = self::POLICY_VERSION,
    ?string $expectedGenesisSha256 = null
): array
```

The method is part of `IdentityTrustKeyLifecycleReplay`. It accepts signed snapshots and configured root anchors rather than accepting a caller-supplied replay report as authoritative input.

This is intentional: a PHP array is mutable and can be altered after replay. By receiving the signed chain, the query can authenticate its input and rebuild the exact selected prefix itself.

## 3. Authentication and sequence selection

The query MUST:

1. Validate the complete supplied chain with TR-03 and configured root anchors.
2. Reject a chain that is not root-authenticated, contiguous, predecessor-linked, and prefix-preserving.
3. Locate an exact snapshot whose `payload.sequence` equals `registrySequence`.
4. Reject a requested sequence that is absent; it MUST NOT silently choose the nearest lower or higher sequence.
5. Slice the chain from genesis through that exact snapshot.
6. Invoke TR-04 replay on that prefix.
7. Reject if replay rejects the selected prefix.
8. Resolve the requested key only from the selected prefix.

The exact sequence is a versioned knowledge boundary. Records introduced in later snapshots are excluded even if their `effective_at` is earlier than the claimed query instant.

The chain validator currently defines contiguous sequence numbering beginning at zero. Therefore a valid requested sequence is also an exact index in the authenticated ordered chain, but the implementation locates it by payload field rather than relying on caller-supplied array indexing.

## 4. Time semantics

### 4.1 claimed_time

- Must be an ISO-8601 timestamp with an explicit timezone.
- Must pass calendar validation; impossible dates are rejected.
- Offset-equivalent timestamps are compared as instants.
- The original string is preserved in the query report.
- The report MUST set `claimed_time_is_trusted = false`.

### 4.2 effective_at

The query compares `claimed_time` with the publisher-claimed `effective_at` values of events that exist in the selected registry prefix.

The query MUST NOT:
- treat `effective_at` as a trusted timestamp;
- infer a timestamp when one is absent;
- sort or rewrite the signed event log;
- backfill later-known events into an earlier registry sequence;
- claim that registry publication time equals the time a person first knew a fact.

### 4.3 recorded_at and registry sequence

`recorded_at` remains authenticated publisher-provided event metadata. The registry sequence establishes that an event is present in a particular signed snapshot. It does not independently establish a wall-clock publication instant.

A query may therefore legitimately return different answers for the same key and claimed time when run against different registry sequences.

## 5. Operational interval projection

TR-04 replay now projects `operational_transitions` into `operational_intervals`.

Each interval contains:
- `state`;
- `start_effective_at` (null only for the pre-registration interval);
- `end_effective_at` (null for the current open interval);
- `source_event_ids`;
- `source_snapshot_sequences`;
- explicit interval semantics.

Intervals are half-open: `[start_effective_at, end_effective_at)`.

Consequences:
- an event's effective instant belongs to the interval opened by that event;
- the instant immediately before a transition belongs to the previous interval;
- the exact transition boundary belongs to the new state;
- the pre-registration interval has no asserted beginning and ends at the registration event's claimed effective instant;
- terminal states remain open-ended after their terminal transition.

Intervals are derived projections. They do not alter, reorder, or replace the signed event records.

## 6. Historical operational-state algorithm

For the selected authenticated prefix:

1. Replay all lifecycle events in signed append order.
2. Build intervals from the accepted operational transition list.
3. Parse the claimed instant.
4. Select the unique interval whose start is null or not later than the claimed instant, and whose end is null or later than the claimed instant.
5. Return the interval's state and its exact source event IDs and snapshot sequences.

The query MUST reject if no unique interval covers the claimed instant. It MUST NOT invent a fallback state.

The source event ID is the transition that opened the interval. The pre-registration interval has no source transition event.

## 7. Compromise knowledge and historical assessment

Compromise events are not operational transitions. They MUST NOT silently change ACTIVE/SUSPENDED/REVOKED/EXPIRED/REPLACED state.

The query separately returns:
- all compromise declaration event IDs known in the selected sequence, with introduction sequence and claimed effective time;
- the unresolved compromise declaration applicable at the claimed instant;
- boundary classification;
- retroactivity policy;
- compromise assessment;
- source declaration event IDs.

A declaration may be known in the selected registry sequence even if its claimed effective time is later than the query instant. It is reported as known, but is not treated as effective at the claimed instant.

A later-published declaration may claim an earlier effective time. It is excluded from an earlier registry sequence and may be included in a later one. This is the central distinction between knowledge and effective-time axes.

### 7.1 Boundary projection

- **KNOWN:** before the earliest known boundary, no compromise is established by this declaration; at or after the boundary, the assessment is `COMPROMISE_APPLIES_FROM_KNOWN_BOUNDARY`.
- **BOUNDED:** before the earliest bound, no compromise is established; after the latest bound, compromise applies; inside the inclusive uncertainty interval before the latest bound, the result is either indeterminate or conservatively rejected from the earliest possible boundary according to the signed retroactivity policy; at the exact latest bound and afterward, compromise is established by the upper-bound claim.
- **UNKNOWN + INDETERMINATE_ALL_UNPROVEN_HISTORY:** the assessment remains indeterminate for the unproven history.
- **UNKNOWN + REJECT_ALL_HISTORY:** the assessment is `COMPROMISE_REJECTED_FOR_ALL_UNPROVEN_HISTORY`.

This is a policy projection over signed claims. It does not authenticate the evidence references or establish the true compromise time.

A clearance event closes the unresolved overlay only at and after its own claimed effective instant, and only when it references the exact unresolved declaration. It does not erase the declaration from history or change operational state.

## 8. Result contract

Successful result fields include:
- query status: `IDENTITY_TRUST_KEY_STATE_AT_RESOLVED` or `IDENTITY_TRUST_KEY_STATE_AT_INDETERMINATE`;
- registry ID, policy ID and lifecycle policy version;
- selected snapshot sequence and digest;
- key ID;
- original claimed time and `claimed_time_is_trusted = false`;
- operational state and selected interval;
- operational source event IDs;
- known compromise declaration event IDs;
- unresolved compromise event ID at the claimed instant;
- compromise boundary status and retroactivity policy;
- compromise assessment, source event IDs, and source snapshot sequences for compromise history effective by the claimed instant;
- explicit knowledge-boundary metadata;
- chain verification and input immutability flags;
- limitations and diagnostics.

The operational-state answer and compromise assessment are separate dimensions. A key may be operationally ACTIVE while its historical signature trust assessment is indeterminate or rejected by compromise policy.

## 9. Diagnostics

- `IDV-LC-017`: malformed or impossible claimed-time timestamp.
- `IDV-LC-019`: supplied chain is not authenticated by TR-03.
- `IDV-LC-020`: invalid query arguments, unavailable exact registry sequence, or missing interval coverage.
- `IDV-LC-002`: key is absent from the selected authenticated snapshot prefix.
- Existing TR-04 diagnostics are propagated when the selected prefix fails lifecycle replay.

No fallback sequence selection, interval interpolation, automatic correction, or silent repair is permitted.

## 10. Required tests

The executable suite MUST cover:
1. UNREGISTERED before registration;
2. REGISTERED after registration and before activation;
3. ACTIVE after activation;
4. SUSPENDED inside its interval;
5. exact half-open boundary at reactivation;
6. timezone-offset equivalence;
7. invalid and impossible claimed-time values;
8. sequence absent from the authenticated chain;
9. key absent from selected prefix;
10. same claimed time at sequence 0 versus sequence 1 when an event is first introduced in sequence 1;
11. later-known event with an earlier claimed effective time is excluded from the earlier sequence;
12. known compromise boundary projection;
13. UNKNOWN compromise boundary remains indeterminate;
14. compromise declaration known in registry but not yet effective at claimed time;
15. clearance effective boundary and exact declaration reference;
16. exact compromise-clearance boundary and exact declaration reference;
17. deterministic repeated queries;
18. input snapshot and root-anchor immutability;
19. explicit source event and snapshot-sequence provenance;
20. inclusive upper bound for BOUNDED compromise evidence.

All cryptographic test fixtures MUST use ephemeral keys. Private keys MUST NOT be written to files, logs, artifacts, or repository content.

## 11. Limitations and non-goals

This component does not:
- establish trusted wall-clock time;
- prove when an external actor first knew a fact;
- authenticate referenced evidence documents;
- decide final validity of a checkpoint signature;
- verify historical key status against a trusted timestamp authority;
- resolve root-anchor bootstrap or trust-registry distribution;
- provide a signed or independently retained query report;
- guarantee that the caller supplied every relevant external snapshot.

TR-06 must add canonical replay/query report digests and provenance packaging before these reports are suitable as independently retained audit artifacts.

## 12. Acceptance boundary

LC-05 is implementation-complete only after:
- interval projection and stateAt tests pass;
- multi-snapshot sequence-boundary tests pass;
- the complete repository CI workflow passes;
- documentation validation passes;
- no timestamp is described as trusted without an independent timestamp mechanism.

Until then, the parent TR-04 feature remains PARTIALLY IMPLEMENTED.
