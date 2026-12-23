# AL-AR04-272-91 — Transactional Recovery Executor: Evidence Assembly Phase

**Status:** READ_ONLY_BUILDER_AUTHORED / MUTATING_EXECUTOR_DEFERRED  
**Depends on:** AL-AR04-272-88, AL-AR04-272-90  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED

## 1. Why this phase is deliberately read-only

The existing Memory Core exposes compareAndSwapRecord() for one record at a time. Gate state, immutable attempt records, and circuit-breaker events are separate records and are currently reconciled through service calls that each own their own persistence operation.

That interface does not provide a single atomic transaction spanning the owner gate revision, immutable attempt intent and outcome, circuit-breaker event history, and durable recovery receipt.

Calling those mutators sequentially and naming the sequence a transaction would be incorrect. A process could stop between writes, leaving a partially reconciled state. Therefore this phase implements the evidence assembly boundary only. It does not claim to implement a transactional recovery executor.

## 2. Implemented component

AGI_php/src/Analysis/AdmissionRecoverySnapshotBuilder.php

The builder:
1. Inspects the owner gate through its existing full-history verifier.
2. Uses the exact intent and outcome IDs recorded by the gate; it reads revision 1 only.
3. Verifies record type, namespace, immutable version, and canonical content hash.
4. Verifies the outcome-to-intent link and exact campaign/object/hash continuity.
5. Inspects the circuit history and whether the exact gate request ID has a recorded outcome.
6. Re-reads gate and circuit heads after assembly. If any observed revision, sequence, hash, event ID, owner, fence, or state changed during the read window, the snapshot is blocked.
7. Passes the verified snapshot to the pure AL-272-90 classifier.
8. Returns the classification with explicit non-effects.

The builder does not accept arbitrary caller-provided supervisor_evidence_verified or human_approval booleans. Both remain false until a typed verifier/approval-record integration is built. It has no adapter dependency.

## 3. Exactness and ambiguity

- No latest-version fallback is used for intent/outcome records.
- An absent intent is represented as ABSENT only if the gate phase does not imply that intent should already exist.
- An intent existing without a verified outcome remains quarantined, even when dispatch checkpoint is absent.
- Outcome identity mismatch is INVALID.
- Gate or circuit evidence read failure stops snapshot construction.
- A changing gate/circuit head during assembly blocks the snapshot.
- The snapshot's STABLE_DURING_READ_WINDOW_NOT_A_CROSS_RECORD_TRANSACTION label is intentional. A read-only builder cannot promise a cross-record atomic snapshot. A future mutator must re-read every exact record and revision inside one database transaction.

## 4. Transactional executor prerequisites (not implemented)

Before adding any mutating executor, Memory Core needs a narrowly scoped transaction boundary that:
- owns one PDO connection and starts one SQLite transaction;
- reads exact versions for all participating records;
- verifies gate journal head, fencing token, request/worker identity, intent/outcome IDs and hashes, circuit event head and recovery receipt key;
- performs conditional updates/inserts for all participating records in that same transaction;
- appends one immutable recovery receipt linked to every before/after revision and content hash;
- commits all changes together or rolls them all back;
- has no adapter/network capability and no callback that can invoke external work while the transaction is open.

The existing per-record CAS methods must not be composed as if they were a multi-record atomic transaction. A future transaction API must avoid nested independent commits and must preserve append-only history triggers.

## 5. Recovery receipt contract (future)

A durable receipt should include:
- receipt ID and schema version;
- recovery decision and classifier version;
- owner ID, request ID, worker ID, fencing token;
- gate record ID, before/after version, journal sequence and head hash;
- exact intent/outcome record IDs, immutable version numbers and hashes;
- circuit history head before/after;
- evidence verifier IDs and human approval record ID, when relevant;
- operation-specific writes performed;
- explicit non-effects: no network call, no replay, no budget refund, no scientific validation, no canonical promotion, no execution authorization;
- timestamp, actor, reason, and receipt content hash.

A receipt is audit evidence, not proof of scientific correctness.

## 6. Tests

AGI_php/tests/al272_91_recovery_snapshot_builder.php contains 16 authored assertions:
- absent gate returns a read-only no-op;
- a real gate can be inspected without mutation;
- gate state, phase and exact identity are retained;
- absent intent before intent phase remains absent;
- no supervisor or human approval can be forged through builder arguments;
- classifier holds a pre-dispatch gate without attestations;
- no adapter/network capability is exposed;
- gate version and journal head remain unchanged;
- invalid owner identity is rejected.

Authored assertions are NOT executed tests. PHP lint/runtime and database integration remain NOT_RUN.

## 7. Explicit non-goals

This phase does not mutate or release owner gates, refund budgets, cancel circuit probes, repeat external reads, retry requests, authorize experiments, validate scientific results, or publish knowledge. No CI workflow is invoked.
