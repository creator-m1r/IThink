# AL-186.57 — Transactional Knowledge Snapshot Repository

**Status:** implementation draft; static source/documentation review only.  
**Parent:** AL-186.56 / PR #47.  
**Component:** `AGI_php/src/TransactionalKnowledgeSnapshotRepository.php`.  
**Migration proposal:** `AGI_php/migrations/057_transactional_knowledge_snapshot_repository.mysql.sql`.  
**EXP-118:** T18657-01–T18657-40, global scenario numbers 2055–2094.

## 1. Objective

Persist a complete knowledge revision as one atomic unit: TMS snapshot, model declaration, dependency-index artifact, normalized dependency edges, status-transition events, and the current-model pointer. A reader must never observe a partially published revision through the repository's current-head API.

## 2. Transaction boundary

The SQL transaction includes:
1. lock the model-head row;
2. verify that caller-supplied parent revision equals the current head;
3. require a strictly increasing revision;
4. insert immutable snapshot row;
5. insert all dependency-edge rows;
6. insert all snapshot events;
7. update current head to the new snapshot;
8. mark operation COMMITTED;
9. commit.

Any failure before commit rolls back these writes. The previous head remains current. All participating tables must use InnoDB. Foreign keys use RESTRICT to prevent accidental deletion of historical dependencies.

## 3. Operation journal and crash recovery

An operation row with status STARTED is committed before the snapshot transaction. This is intentionally outside the main transaction so a process crash can leave evidence of an interrupted attempt.

On success, COMMITTED is written inside the same transaction as the snapshot and head pointer. On a caught failure, the snapshot transaction rolls back and the operation is marked FAILED in a best-effort follow-up write. If the process or database fails before that follow-up, STARTED remains visible.

The repository only reports incomplete STARTED operations. It does not automatically retry, promote, or delete them. An operator must inspect whether the snapshot transaction committed, then reconcile the operation record under a controlled recovery procedure. A retry with the same operation ID is idempotent only when its operation fingerprint is identical; STARTED requires recovery, COMMITTED returns ALREADY_COMMITTED, and FAILED is not silently retried.

## 4. Concurrency and revision lineage

A per-model head row is created and locked with SELECT FOR UPDATE. The supplied parent revision must equal the locked current revision. First revision uses parent_revision = null. Later revisions must point to the current head and use a strictly increasing revision number. Unique keys protect model/revision and operation identifiers against races and duplicate writes.

This is optimistic lineage validation plus a pessimistic row lock. It does not implement branching histories; a separate branch identity is required for parallel knowledge histories.

## 5. Read and restore

- `loadSnapshot` reads a specific immutable revision, decodes its JSON payloads, and verifies the dependency index against the stored model and persisted fingerprints before returning it.
- `loadCurrent` resolves the current revision pointer and delegates to `loadSnapshot`.
- `inspectRevisionChain` checks parent links in ascending revision order.
- `inspectIncompleteOperations` lists STARTED operations for operator review.

No method updates or deletes an already committed snapshot. Database permissions should additionally deny UPDATE/DELETE on historical snapshot, edge and event tables to the application writer role; the component alone cannot enforce privilege policy.

## 6. SQL schema and deployment

The migration proposal defines five InnoDB tables:
- `ithink_knowledge_snapshots`;
- `ithink_knowledge_dependency_edges`;
- `ithink_knowledge_snapshot_events`;
- `ithink_knowledge_model_heads`;
- `ithink_knowledge_snapshot_operations`.

Apply through a migration runner after reviewing MySQL version, JSON support, collation, table-name collisions, SQL mode, backups and rollback policy. MySQL DDL is not generally transactional; schema installation is not performed by the repository. No migration has been applied by this work.

## 7. Integrity model and limitations

- SHA-256 index verification is a consistency check, not producer authentication.
- Model JSON is retained with the snapshot so the dependency index can be independently rebuilt during load.
- The snapshot JSON payload receives its own SHA-256 fingerprint, checked on load. The snapshot itself is not cryptographically signed by this component.
- The operation journal is durable only to the extent guaranteed by the configured database and its durability settings. A failed operation is marked FAILED only when this invocation successfully created its STARTED row; a duplicate-operation race cannot mark another writer's operation failed.
- A STARTED operation may remain after a crash; recovery is inspect-only in this stage.
- Event records are persisted as supplied by TMS; the repository does not independently prove their semantic completeness.
- No cross-database replication, backup restore, failover fencing, or distributed consensus is implemented.
- PDO driver configuration, credentials, connection lifecycle and migrations belong to application infrastructure.
- SQL transaction semantics require all five tables to use InnoDB.

## 8. EXP-118 scenarios T18657-01–T18657-40

01. Commit first revision with null parent. 02. Commit child revision referencing current head. 03. Snapshot, model, index, edges, events and head commit atomically. 04. Failure during snapshot insert rolls back. 05. Failure during edge insert rolls back. 06. Failure during event insert rolls back. 07. Failure updating head rolls back. 08. Failure marking operation committed rolls back. 09. Previous head remains current after rollback. 10. Parent revision mismatch is rejected. 11. Non-monotonic revision is rejected. 12. Concurrent writers serialize on model-head lock. 13. Duplicate model/revision is rejected. 14. Duplicate operation ID with same fingerprint is idempotent. 15. Duplicate operation ID with different fingerprint is rejected. 16. Existing COMMITTED operation returns ALREADY_COMMITTED. 17. Existing STARTED operation requires recovery. 18. Existing FAILED operation is not silently retried. 19. Caught failure marks operation FAILED when follow-up write succeeds. 20. Crash-left STARTED operation remains inspectable. 21. Snapshot read verifies index against stored model. 22. Corrupt snapshot JSON is rejected. 23. Modified dependency index is rejected. 24. Snapshot or dependency-index fingerprint mismatch is rejected. 25. Current pointer resolves latest committed snapshot. 26. Missing current head is reported. 27. Revision chain with correct parent links is consistent. 28. Broken parent chain is detected. 29. Dependency edges are scoped to snapshot ID. 30. Events preserve stable ordinal ordering. 31. Historical snapshot rows are not updated by repository methods. 32. Foreign keys prevent deleting referenced snapshots. 33. STARTED operation listing is bounded. 34. Operation failure logging is best effort and cannot mask original error. 35. Invalid model/revision/operation identifiers are rejected. 36. Invalid TMS snapshot is rejected. 37. Dependency-index revision mismatch is rejected. 38. SQL schema requires InnoDB. 39. Migration is not run automatically by PHP component. 40. Recovery does not auto-promote incomplete operations.

All scenarios remain NOT_STARTED until manually executed.

## 9. Maturity

AL-186.57 is L1 implementation draft. Static source/documentation review only. PHP lint/runtime tests, MySQL migration, concurrency/fault-injection tests, manual EXP-118 scenarios, GitHub Actions and CI have not run.
