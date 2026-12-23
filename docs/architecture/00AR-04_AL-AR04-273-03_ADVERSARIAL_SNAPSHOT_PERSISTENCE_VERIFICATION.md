# AL-AR04-273-03 — Adversarial Snapshot and Persistence Verification

**Status:** SQLITE_ADVERSARIAL_FIXTURES_AUTHORED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED  
**Depends on:** AL-273-02, AL-273-01, AL-273-00, AL-272-95, AL-272-94, AL-272-92.

## 1. Objective

Verify that recovery evidence remains exact when the participant's current head advances after the operation, when duplicate physical event candidates exist, when event payload hashes are corrupted, and when SQLite WAL storage is repeatedly checkpointed and reopened.

This stage uses the production MemoryRepository, RecoveryReceiptSnapshotReader, and RecoveryReceiptReconciler against a real SQLite schema. It does not invoke the AL-182 registration or a protected operation because the tested boundary is the Memory Core snapshot and deterministic reconciliation layer.

## 2. Historical revision versus current head

A later legitimate revision must not erase the evidence that an earlier CAS commit occurred. Nor may the later head be mislabeled as the revision produced by the recovery operation.

The reconciler now:
- verifies the exact immutable after_version content and canonical hash;
- reads the current head from the same SQLite snapshot;
- requires current head not to be behind the exact committed revision;
- reports the exact committed version separately from current_version;
- sets head_advanced_after_commit=true when the current head is newer;
- uses participant state ALL_EXACT_REVISIONS_HASH_VERIFIED_WITH_LATER_HEAD_ADVANCEMENT when appropriate.

The top-level status remains COMMIT_CONFIRMED only because the exact historical version, Receipt, and expected CAS event are still present and verified in one consistent snapshot. The later revision is not substituted for the historical committed revision.

This is historical commit evidence, not a claim that the current record still has the old content.

## 3. Adversarial cases

The test AGI_php/tests/al273_03_adversarial_snapshot_persistence_verification.php covers:

1. Baseline snapshot confirms exact Receipt, participant revision 2, and CAS event.
2. Four WAL checkpoint/close/reopen cycles preserve the exact revision and current head.
3. A later revision 3 is created after the commit; the reconciler continues to identify revision 2 as the committed revision and exposes current head 3 separately.
4. A second physical event row with a different event ID but identical expected descriptor and payload creates ambiguity and is classified COMMIT_PARTIAL_OR_CORRUPT.
5. Event payload-hash substitution is classified COMMIT_PARTIAL_OR_CORRUPT with OBSERVED_EVENT_PAYLOAD_HASH_MISMATCH.
6. Missing memory_events table causes snapshot acquisition to throw. It is not converted into an empty event list or a negative commit observation.
7. WAL integrity is checked after reopen cycles and after final checkpoint.

## 4. Event duplication semantics

The memory_events.event_id column is UNIQUE. Therefore an exact duplicate primary event ID cannot be inserted through the declared schema. The adversarial fixture inserts a second row with a distinct event ID but identical immutable descriptor and payload. The snapshot reader preserves both candidates, and the reconciler refuses to choose one arbitrarily.

This test does not claim that duplicate physical rows with the same event ID can exist under the current schema. Such a condition would require schema corruption or bypassing SQLite constraints.

## 5. Safety invariants

- All reads used for reconciliation are performed through one reader transaction.
- Historical version content is verified by canonical SHA-256.
- Current head and historical committed revision are represented separately.
- Ambiguous event candidates are never deduplicated into a successful match.
- Event payload hash mismatch is corruption, not absence.
- Snapshot acquisition failure is an exception and remains unknown at the orchestration boundary.
- No retry, repair, replay, execution, or release is performed.
- automatic_replay=FORBIDDEN; release_authority=NONE.

## 6. Files

- AGI_php/src/Memory/RecoveryReceiptReconciler.php — reports later head advancement separately from exact historical commit evidence.
- AGI_php/tests/al273_03_adversarial_snapshot_persistence_verification.php — real SQLite/WAL fixture and adversarial checks.
- docs/experiments/227_AL273_03_ADVERSARIAL_SNAPSHOT_PERSISTENCE_VERIFICATION.md.

## 7. Execution

Run:

php AGI_php/tests/al273_03_adversarial_snapshot_persistence_verification.php

Requires PHP CLI with pdo_sqlite. The test has 28 expected assertion executions:
- 1 CAS result assertion;
- 12 assertions across four WAL reopen cycles;
- 4 baseline assertions;
- 5 later-head assertions;
- 2 duplicate-event assertions;
- 2 payload-hash assertions;
- 1 read-failure assertion;
- 1 final WAL integrity assertion.

Runtime NOT_RUN because pdo_sqlite is unavailable in the current environment. CI NOT_INVOKED. Static delimiter inspection is not equivalent to PHP syntax lint or runtime execution.

## 8. Explicitly deferred

- Signed AL-182 / AL-257 fixture extraction from the historical AL-272-98 test into a reusable builder. AL-273-02 still uses a transitional adapter that includes the old test in isolated function scope. AL-273-03's Memory Core test is independent and does not include another test.
- Fault injection at every individual SQL statement inside RecoveryReceiptSnapshotReader. This version injects a deterministic missing-event-table failure at the event read boundary; finer per-query injection requires a dedicated, non-production test seam or a SQLite authorizer abstraction.
- External signed checkpoints against full local database replacement/truncation.
- Cross-process WAL contention and power-loss hardware testing.

## 9. Next stage

AL-273-04 should:
- extract the signed provenance fixture into a reusable builder and migrate both AL-272-98 and AL-273-02 to consume it;
- introduce a narrow test-only read-fault seam without allowing production callers to inject arbitrary data;
- exercise every snapshot read boundary independently;
- add cross-process WAL reader/writer contention and checkpoint interruption tests;
- verify the output schema compatibility of the new current_version and head_advanced_after_commit fields across all consumers.

No transaction executor or release-authority mechanism should be introduced by this work.


The corrupted-hash case inserts a second event with a distinct ID and a forged payload_hash; it does not UPDATE the append-only memory_events table.
