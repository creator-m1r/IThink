# AL-AR04-644 — Unified Working-State Checkpoint History Verification

**Status:** implementation-backed, read-only verifier; persistence integration is an explicit inspection API.  
**Owner:** existing UnifiedWorkingState and UnifiedMemoryGateway.  
**Dependencies:** AL-643 checkpoint/result-batch reconciliation; Memory Core immutable record revisions.

## 1. Problem and scope

The canonical Working State is persisted as successive immutable revisions of one Memory Core record. Each snapshot contains a canonical `state_sha256` and a `previous_state_sha256` pointer. AL-643 verifies one snapshot against supplied result-batch journals; it does not establish that the sequence of checkpoint revisions is continuous.

AL-644 verifies the existing revision history. It does not create a second checkpoint store, add a parallel event ledger, or alter the Memory Core schema.

## 2. Evidence model

Each inspected revision consists of:
- `version_no`: immutable Memory Core revision number;
- `content_hash`: Memory Core hash of canonical encoded content;
- `content`: exact checkpoint snapshot returned by `getRecord(record_id, version_no)`.

Two distinct hashes are verified:
1. Memory Core revision content hash: SHA-256 over `MemoryRepository::encodeCanonical(content)`.
2. Working State snapshot hash: `state_sha256`, computed over the snapshot payload excluding the `state_sha256` field.

These hashes protect different boundaries and must not be conflated.

## 3. Algorithm

1. Validate expected current version and each revision metadata object.
2. Preserve supplied order; never sort revisions to conceal a malformed enumeration.
3. Require revision numbers to be contiguous and unique.
4. Verify each Memory Core content hash against the exact revision content.
5. Verify checkpoint format, system identity, cycle, state version, previous hash syntax and canonical state hash.
6. Require the genesis revision to have a null predecessor hash.
7. For every adjacent pair, require current `previous_state_sha256` to equal the immediately preceding revision's `state_sha256`.
8. Require one system identity throughout the history.
9. Reject cycle regression and state-version regression.
10. Require a cycle advance to also advance Working State version.
11. Require the final inspected revision number to equal the record's expected current version.
12. If the bounded scan omits a prefix, return INCOMPLETE_HISTORY even when every included edge is valid.

## 4. Finding codes

| Code | Severity | Meaning |
|---|---|---|
| EXPECTED_CURRENT_VERSION_INVALID | BLOCKING | Expected latest revision is not positive. |
| REVISION_METADATA_INVALID | BLOCKING | Revision metadata or content shape is invalid. |
| REVISION_ORDER_OR_DUPLICATE | BLOCKING | Revision sequence is reordered or repeats a revision number. |
| REVISION_NUMBER_GAP | BLOCKING | One or more immutable revision numbers are absent. |
| INITIAL_REVISION_MISSING | BLOCKING | A claimed complete history does not begin at revision 1. |
| REVISION_CONTENT_HASH_MISMATCH | BLOCKING | Memory Core content hash does not match exact content. |
| CHECKPOINT_SNAPSHOT_INVALID_OR_HASH_MISMATCH | BLOCKING | Snapshot schema or canonical state hash is invalid. |
| CHECKPOINT_SYSTEM_ID_CHANGED | BLOCKING | One record history contains multiple system identities. |
| GENESIS_PREVIOUS_HASH_NOT_NULL | BLOCKING | Genesis revision claims a predecessor. |
| PREVIOUS_CHECKPOINT_HASH_LINK_MISMATCH | BLOCKING | Adjacent checkpoint hashes do not link. |
| STATE_VERSION_REGRESSION | BLOCKING | Working State version decreases. |
| CYCLE_NUMBER_REGRESSION | BLOCKING | Cycle number decreases. |
| CYCLE_ADVANCED_WITHOUT_STATE_VERSION_ADVANCE | BLOCKING | Cycle changed without a state-version advance. |
| LATEST_REVISION_VERSION_MISMATCH | BLOCKING | Final supplied revision differs from record current version. |
| CHECKPOINT_HISTORY_EMPTY | BLOCKING | No revisions were supplied. |
| HISTORY_PREFIX_NOT_INCLUDED | REVIEW | The bounded inspection did not include genesis. |

## 5. Status semantics

- `VERIFIED_COMPLETE`: full revision range from 1 through current version was supplied and all checks passed.
- `INCOMPLETE_HISTORY`: inspected suffix is internally consistent but genesis/prefix was not supplied; completeness is not claimed.
- `HISTORY_DISCREPANCY`: at least one blocking integrity or continuity finding exists.
- `INVALID_HISTORY_METADATA`: caller supplied an invalid expected current version.

A valid suffix is not proof of a valid full history. A valid hash chain is not proof that the original checkpoint content was semantically correct or externally anchored against a malicious rewrite of every revision.

## 6. Gateway inspection API

`UnifiedMemoryGateway::inspectWorkingStateCheckpointHistory(systemId, maxVersions)`:
- resolves the existing deterministic Working State record ID;
- reads its current version;
- loads exact immutable revisions by version number;
- verifies each revision through the pure verifier;
- scans at most the caller-specified cap (maximum 10,000);
- returns explicit coverage boundaries and current version;
- reports MEMORY_UNAVAILABLE or CHECKPOINT_HISTORY_NOT_FOUND when appropriate.

The API does not write, restore, replay, repair, choose a recovery point, or authorize a later mutation. When the record exceeds the scan cap, the gateway inspects the latest bounded suffix and the verifier returns INCOMPLETE_HISTORY.

## 7. Safety invariants

- Existing Memory Core versions remain immutable.
- No new SQL tables, duplicate state store or event ledger are introduced.
- No history is silently sorted, truncated and then called complete.
- No checkpoint is automatically restored or rewritten.
- No rollback, replay, procedure execution, proposal merge or knowledge promotion occurs.
- Reports explicitly state mutation_performed=false, restore_performed=false, recovery_point_selected=false and authorization_granted=false.

## 8. Implementation mapping

- `WorkingStateCheckpointHistoryVerifier.php`: deterministic pure revision/hash/continuity verifier.
- `UnifiedMemoryGateway::inspectWorkingStateCheckpointHistory`: bounded read-only adapter over existing Memory Core exact revisions.
- `al644_working_state_checkpoint_history.php`: adversarial fixtures for hash, identity, order, gaps, monotonicity and incomplete suffix.
- `tests/run.php`: standalone runner registration.

## 9. Validation state

The standalone test contains eighteen assertions. It is registered in `tests/run.php`. Execution has not been claimed; run PHP lint and the isolated test in a compatible local PHP runtime. Do not use GitHub Actions for intermediate validation.
