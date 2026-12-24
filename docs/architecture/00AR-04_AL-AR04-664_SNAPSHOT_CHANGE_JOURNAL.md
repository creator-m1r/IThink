# AL-AR04-664 — Snapshot Change Journal and Lifecycle Auditor

**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.  
**Implementation:** `SnapshotChangeJournal`.

## Purpose

AL-663 defines the participant lifecycle but does not itself preserve a verifiable sequence of its declared events. AL-664 adds deterministic event construction, a SHA-256 previous-event chain, contiguous sequence numbers, operation/revision binding, UTC timestamp syntax checks, and per-domain lifecycle validation.

## Event envelope

Each event contains sequence number, operation ID, domain, event type, source revision, UTC occurrence string, metadata, previous event digest, and its own digest. The digest is SHA-256 over `MemoryRepository::encodeCanonical` of the complete event body excluding `event_sha256`. The first link uses a fixed all-zero genesis digest. Canonical encoding sorts associative keys and preserves list order.

## Lifecycle state machine

- `NOT_STARTED → ACQUIRED`: `FENCE_ACQUIRED`.
- `ACQUIRED → READING → READ`: `READ_STARTED`, then `READ_COMPLETED`.
- `READ → VERIFIED`: `FENCE_VERIFIED`.
- `ACQUIRED/READING/READ/VERIFIED → RELEASED`: `FENCE_RELEASED` where allowed.
- From acquired/reading/read, `CHANGE_DETECTED`, `TOKEN_EXPIRED`, or `OPERATION_FAILED` transitions to `FAILED`; a subsequent release transitions to `FAILED_RELEASED`.

Invalid order, duplicated starts, skipped sequence numbers, changed operation/revision, altered event content, broken previous hash, invalid timestamps, unexpected domains, and missing terminal releases are reported. A failure path can still be a valid journal when it is explicitly recorded and its token is released.

## Trust boundaries

A hash chain detects accidental or adversarial modification only relative to a trusted checkpoint. It does not authenticate the writer, prove that a provider told the truth, establish a trusted clock, prevent truncation unless the terminal digest is anchored externally, or provide durable append-only storage. The current class is an in-memory deterministic builder/auditor. Persistence, signatures, retention policy, and external anchoring require separate designs.

The journal is evidence about protocol claims, not an authority to restore, replay, or execute. It never mutates source stores.

## Validation

Sixteen deterministic assertions cover full six-domain lifecycles, hash alteration and chain breakage, operation/revision binding, sequence gaps, truncation, explicit failure/release, illegal transitions, invalid dates, and unsupported domains. Runtime validation and PHP lint have not been executed.
