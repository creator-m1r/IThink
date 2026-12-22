# AL-186.58 — Crash Recovery and Knowledge Commit Reconciliation Engine

**Status:** implementation draft; static source/documentation review only.  
**Parent:** AL-186.57 / PR #48.  
**Component:** `AGI_php/src/CrashRecoveryCommitReconciliationEngine.php`.  
**Migration proposal:** `AGI_php/migrations/058_crash_recovery_reconciliation.mysql.sql`.  
**EXP-118:** T18658-01–T18658-40, global scenario numbers 2095–2134.

## 1. Objective

Reconcile a durable operation journal with actual snapshot persistence after process interruption, lost client responses, incomplete writes or inconsistent storage. A client timeout is not evidence that COMMIT failed; a snapshot row alone is not evidence that the whole transaction committed.

## 2. Evidence model

For an operation, the engine checks:
- operation identity, model ID, target revision, expected parent revision and operation fingerprint;
- snapshot presence and payload SHA-256;
- stored model and dependency-index fingerprints;
- dependency-index verification against the stored model;
- exact normalized dependency-edge rows;
- event payloads and ordinal sequence;
- parent revision and full model revision chain;
- current model-head revision and snapshot ID.

A recovery conclusion is relative to the stored database state and AL-186.57 schema. It is not a cryptographic authenticity proof or proof against a privileged database administrator rewriting all records.

## 3. State transitions

- `STARTED → RECOVERED_COMMITTED`: complete snapshot and child records verify, operation fingerprint matches for rows with known parent metadata (legacy COMMITTED rows report that check as unavailable), and the snapshot is present in a valid lineage ending at the current model head.
- `STARTED → ABANDONED`: target snapshot and child rows are absent, and the model head still equals the operation's expected parent.
- `STARTED → RECOVERY_REQUIRED`: evidence is missing, divergent, corrupt, incomplete, or head has moved without a verifiable lineage.
- Existing terminal states are not rewritten automatically.

The new states are distinct from the original AL-186.57 `COMMITTED`. `RECOVERED_COMMITTED` means a recovery process verified a durable snapshot and repaired the operation journal; it does not pretend the original client received a successful response.

## 4. Transaction and concurrency

Each reconciliation locks the model-head row first and the operation row second using `SELECT ... FOR UPDATE`, matching the writer lock order and reducing lock-inversion deadlocks. The assessment, operation-state transition and recovery-event insertion occur in one InnoDB transaction. If the audit event cannot be written, the state transition rolls back. Batch reconciliation uses a separate transaction per operation.

## 5. Recovery event journal

`ithink_knowledge_recovery_events` records operation ID, model/revision, prior and resulting states, complete assessment evidence JSON and timestamp. The journal is append-oriented by application policy. Database grants/triggers are still required to prevent privileged UPDATE/DELETE.

## 6. Important implementation contract

AL-186.57's operation row must persist `expected_parent_revision` before the snapshot transaction. This stage extends the AL-186.57 PHP insert and supplies migration 058 to add that column and expand the status enum. Existing pre-migration operation rows cannot be reliably classified when their expected parent is unknown; they must remain operator-review cases rather than having the parent guessed.

The recovery component expects the AL-186.57 schema and migration 058 to be applied before use. New AL-186.57 operation rows persist `expected_parent_revision` plus `expected_parent_known = 1`. Pre-existing operation rows default to unknown and are never auto-reconciled when still STARTED. Historical COMMITTED rows may still be checked against their snapshot parent, but their old operation fingerprint check is explicitly reported as skipped because the original parent was not persisted. The migration adds an explicit `expected_parent_known` marker; pre-existing operation rows default to unknown and are never auto-reconciled. It also converts JSON payload columns to byte-preserving LONGTEXT because MySQL JSON storage may normalize serialized bytes. Existing snapshot fingerprints are recalculated over the stored representation during migration; legacy operation fingerprints with unknown parent remain unverifiable and are not used for automatic recovery. It receives PDO and the same `PersistentKnowledgeDependencyIndex` verifier. It does not execute migrations.

## 7. Limits

- No automatic deletion or rewriting of snapshot/model/index/event data.
- No automatic repair of mismatched edges, events, fingerprints or parent links.
- No forced promotion when the current head does not contain the snapshot.
- No cross-database recovery, replication/failover fencing, backup restore or distributed consensus.
- SHA-256 fingerprints are consistency checks, not signatures or trusted attestations.
- A complete but STARTED snapshot should be impossible under the AL-186.57 atomic transaction; RECOVERED_COMMITTED is a conservative repair path for interrupted journal state or legacy/manual inconsistency and must be audited.
- Recovery decisions trust the configured database's transaction and durability guarantees.

## 8. EXP-118 scenarios T18658-01–T18658-40

01. Empty operation ID is rejected. 02. Unknown operation ID is reported. 03. Inspection is read-only. 04. STARTED with no snapshot and unchanged parent becomes ABANDONED. 05. STARTED with no snapshot but moved head becomes RECOVERY_REQUIRED. 06. Orphan edge rows prevent abandonment. 07. Orphan event rows prevent abandonment. 08. Snapshot payload fingerprint is checked. 09. Model fingerprint is checked against operation and index. 10. Index fingerprint is checked against operation and artifact. 11. Operation fingerprint is recomputed. 12. Snapshot revision is checked. 13. Expected parent is checked against snapshot parent. 14. Dependency index is verified against stored model. 15. Exact edge rows are compared. 16. Event payloads are compared. 17. Event ordinals are checked for contiguous order. 18. Broken parent chain is rejected. 19. Head pointer must identify latest snapshot. 20. Snapshot must be present in current lineage. 21. Complete lineage-backed STARTED operation becomes RECOVERED_COMMITTED. 22. Incomplete snapshot becomes RECOVERY_REQUIRED. 23. Corrupt JSON becomes RECOVERY_REQUIRED. 24. Modified snapshot payload is rejected. 25. Modified edge row is rejected. 26. Missing edge row is rejected. 27. Modified event payload is rejected. 28. Missing event row is rejected. 29. Existing COMMITTED operation is never rewritten. 30. Existing FAILED operation is not silently retried. 31. Existing ABANDONED operation is not reopened. 32. Existing RECOVERY_REQUIRED operation is not auto-promoted. 33. Operation row lock serializes concurrent recovery. 34. Model-head lock serializes reconciliation against writers. 35. State transition and recovery event commit atomically. 36. Audit insertion failure rolls back state transition. 37. Batch limit is bounded. 38. One failed item does not abort independent batch items. 39. Legacy rows with unknown parent remain unresolved. 40. Recovery never repairs knowledge payloads by guessing.

All scenarios remain NOT_STARTED until manually executed.

## 9. Maturity

AL-186.58 is L1 implementation draft. Static source/documentation review only. PHP lint/runtime tests, MySQL migration, fault-injection/concurrency tests, manual EXP-118 scenarios, GitHub Actions and CI have not run.
