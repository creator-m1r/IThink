# EXP-219 — Recovery Receipt Snapshot Reader

**Status:** TEST_MATRIX_AUTHORED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED

## Objective

Verify that AL-272-95 builds the exact AL-272-94 evidence schema from one SQLite read transaction without changing database content.

## Authored assertions

1. Snapshot is marked consistent after successful transaction closure.
2. Snapshot ID is non-empty and deterministic for identical evidence.
3. Database identity is propagated.
4. Exact Receipt ID/version/content is retrieved.
5. All participant current heads are retrieved.
6. Exact immutable after-versions are retrieved.
7. Every event candidate matching expected event identity is retrieved.
8. Dedicated connection is switched to PRAGMA query_only=ON.
9. Read transaction is closed before return.
10. Complete snapshot reconciles to COMMIT_CONFIRMED.
11. Absent Receipt is represented as null.
12. No event candidates are represented as an empty list.
13. Absent effects reconcile to COMMIT_NOT_OBSERVED.
14. A same-identity event with a mismatching payload remains visible and yields COMMIT_PARTIAL_OR_CORRUPT.
15. Externally managed transaction is rejected.
16. A query-only connection rejects attempted writes.
17. Identical evidence and database identity yield the same snapshot ID;
18. Receipt record cannot also be declared as a participant;
19. Oversized event manifest is rejected before database reads;
20. PDO exception mode is enforced.

## Execution

Command:
`php AGI_php/tests/al272_95_recovery_receipt_snapshot_reader.php`

The test creates in-memory SQLite databases using `database/schema/001_memory_core.sql`; no user data is read or changed.

- PHP runtime: NOT_RUN
- PDO SQLite: availability not confirmed in execution environment
- CI: NOT_INVOKED

## Additional required experiments

- File-backed DELETE journal with concurrent writer.
- File-backed WAL with concurrent writer and stable reader snapshot.
- SQLITE_BUSY during snapshot acquisition.
- SIGKILL during acquisition; verify no partial snapshot is returned.
- Query-only write attempt must fail.
- Repeated identical snapshot must yield the same snapshot ID when database identity and observed evidence are unchanged.
- Change one immutable event payload or participant revision and verify the snapshot ID changes.

Do not infer production readiness from authored test coverage.
