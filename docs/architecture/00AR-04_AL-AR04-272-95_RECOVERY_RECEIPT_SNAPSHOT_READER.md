# AL-AR04-272-95 — Recovery Receipt Snapshot Reader

**Status:** READ_ONLY_SQLITE_READER_AUTHORED / RUNTIME_PENDING  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED  
**Depends on:** AL-AR04-272-94 Recovery Receipt Reconciler; Memory Core schema 001

## 1. Purpose

Acquire the complete evidence input for one Recovery Receipt reconciliation from one SQLite read transaction. The reader does not classify the commit itself; it returns the exact snapshot contract consumed by `RecoveryReceiptReconciler::reconcile()`.

## 2. Public API

```php
RecoveryReceiptSnapshotReader::read(
    PDO $pdo,
    string $databaseIdentity,
    array $manifest
): array
```

The PDO must use the SQLite driver and be a dedicated connection. An already active transaction is rejected. The reader permanently enables `PRAGMA query_only=ON` on this connection; callers must not reuse it for writes.

The manifest has exact keys:
- `expected_receipt`: exact record ID, version number, expected SHA-256;
- `participants`: non-empty list of unique record IDs and adjacent before/after versions;
- `expected_events`: non-empty list of complete event identity descriptors and canonical payloads.

Unknown manifest keys, duplicate participant IDs, invalid hashes, non-adjacent versions, incomplete descriptors, and manifests above 1,000 participants/events are rejected before database access. Observed event candidates are capped at 10,000.

## 3. Snapshot acquisition sequence

1. Verify SQLite driver, non-empty database identity, and no active external transaction.
2. Validate the complete manifest strictly.
3. Require the dedicated connection to be in query-only state 0, then set and verify query-only state 1.
4. Start one PDO read transaction.
5. Read journal mode, SQLite runtime version, schema version, and data-version evidence.
6. Read the exact Receipt record/version; absence is represented as null.
7. For every participant, read its current head and the exact expected after-version. A missing participant record aborts acquisition; an absent after-version is represented as null.
8. Read every event row matching each expected event's type, entity type/ID, actor, and reason. Preserve distinct candidates even when their payload does not match; the reconciler must see near-matches and classify them rather than having the reader hide them.
9. Recheck connection data-version evidence.
10. Commit the read transaction. Only after successful transaction closure construct a snapshot with `consistent=true`.
11. Derive a deterministic snapshot ID as SHA-256 over database identity, runtime/schema evidence, manifest, and all observed evidence using Memory Core canonical encoding.

If any step fails, the transaction is rolled back when still active and an exception is raised. No partial snapshot is returned as consistent.

## 4. Consistency and isolation

SQLite's read transaction supplies one database snapshot for all table reads. In WAL mode, concurrent writers may commit while the reader continues to observe its established snapshot. In rollback-journal mode, locking behavior differs; the reader may block or fail according to SQLite busy configuration.

The reader does not claim that a caller-provided database identity is cryptographically authenticated. It also does not independently prove filesystem durability, storage-device correctness, or protection against a malicious database replacement. Those belong to database identity, backup, and platform-attestation layers.

The data-version comparison is an additional fail-closed signal, not the basis of snapshot isolation. If it changes during acquisition, the reader aborts instead of returning evidence.

## 5. Event candidate completeness

The reader queries events by the complete non-payload identity fields in each expected descriptor. It intentionally does not filter by payload hash: a row with matching identity but an unexpected payload is evidence of a conflicting/near-match and must not disappear before reconciliation.

Rows are keyed by immutable event ID because the schema declares it UNIQUE. Distinct rows matching the same descriptor remain distinct candidates, allowing the reconciler to reject ambiguity.

This is not a full event-ledger audit. The caller-supplied manifest must enumerate every event that the transaction is expected to create. Missing manifest entries cannot be inferred by this reader.

## 6. Output

The returned object uses the exact strict schema consumed by AL-272-94:
- snapshot ID;
- database identity;
- consistent=true;
- expected receipt and observed receipt;
- participant before/after/current versions and exact immutable after-version content/hash;
- expected event descriptors and observed event candidates.

No writes, repair, retry, receipt creation, event insertion, replay, adapter call, or gate release are performed.

## 7. Files

- `AGI_php/src/Memory/RecoveryReceiptSnapshotReader.php`
- `AGI_php/src/Memory/RecoveryReceiptReconciler.php` — tightened no-commit-observed rule: any observed event candidate prevents COMMIT_NOT_OBSERVED.
- `AGI_php/tests/al272_95_recovery_receipt_snapshot_reader.php`
- `docs/experiments/219_AL272_95_RECOVERY_RECEIPT_SNAPSHOT_READER.md`

## 8. Authored test coverage

The test script includes 20 assertions covering:
- one coherent committed snapshot;
- deterministic non-empty snapshot ID;
- database identity propagation;
- exact receipt read;
- exact participant revision and current head read;
- complete matching event candidate set;
- query-only enforcement;
- read transaction closure;
- end-to-end reconciliation to COMMIT_CONFIRMED;
- absent receipt and event set;
- COMMIT_NOT_OBSERVED classification;
- near-match event with wrong payload retained and classified partial/corrupt;
- rejection of externally managed transaction.

Authored assertions are not executed test results. PHP runtime is NOT_RUN; CI is NOT_INVOKED.

## 9. Pending before production use

- Execute the test script with PDO SQLite enabled.
- Add file-backed DELETE and WAL integration runs with concurrent writer processes.
- AL-272-96 now defines the versioned Recovery Receipt Manifest Contract and canonical integrity hash. Persisting the sealed contract before execution, authenticating its AL-182/AL-257 provenance, and binding it into the immutable Receipt content remain pending.
- Bind database identity to a trusted local installation/database-file identity mechanism; a caller-supplied string alone is not proof.
- Add explicit maximum manifest/event bounds and query-plan measurements for large ledgers.
- Test behavior under SQLITE_BUSY, process termination during snapshot acquisition, and database replacement between connection creation and read.
