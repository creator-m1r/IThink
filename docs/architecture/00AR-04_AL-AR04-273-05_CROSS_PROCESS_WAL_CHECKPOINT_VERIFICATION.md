# AL-AR04-273-05 — Cross-Process WAL Concurrency and Checkpoint Verification

**Status:** AUTHORED_NOT_EXECUTED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED

## Purpose

Verify the recovery evidence storage boundary under independent operating-system processes, not merely multiple PDO objects in one process. The target is SQLite WAL snapshot isolation and checkpoint behavior while a read transaction pins an older database snapshot.

## Process topology

- Parent process creates the schema and fixture, then releases all setup PDO/repository handles before forking.
- Reader child opens its own SQLite connection, begins a read transaction, reads participant 1's current head (revision 2), and holds the transaction open until the parent signals release.
- Writer parent opens a fresh SQLite connection after the fork and commits participant 1 revision 3 through the production MemoryRepository CAS API.
- Reader child performs the same head query again before committing its read transaction.

Expected reader observations are revision 2 both before and after the concurrent writer commits revision 3. This is snapshot-isolation behavior, not a claim that the current head remains 2 after the reader closes.

## WAL checkpoint boundary

While the child retains its read snapshot and the parent has committed a newer WAL frame, the parent issues PRAGMA wal_checkpoint(TRUNCATE). The test expects the checkpoint busy result to indicate that the pinned reader prevents completion. After the reader commits and exits, the same checkpoint is retried and must report no busy reader. The database is then checked with PRAGMA integrity_check.

The test does not kill SQLite during an internal checkpoint instruction. It tests a real checkpoint blocked by a live independent reader, followed by a successful retry after the reader releases its snapshot. This is the reproducible, non-destructive boundary available through SQLite's public interface.

## Multi-event snapshot

The fixture creates three participant records and three distinct CAS events. The final production RecoveryReceiptSnapshotReader call uses a manifest containing all three descriptors. It must return three observed event candidates in one consistent snapshot, preserve each exact historical revision 2, and separately report the current head (revision 3 for participant 1, revision 2 for participants 2 and 3). The Receipt identity and content hash are also checked after checkpoint and reopen.

## Safety and non-claims

- No replay, retry of the original operation, repair, authorization, gate release, or external adapter call.
- No claim that COMMIT_NOT_OBSERVED proves absence of remote side effects.
- No claim of power-loss, storage-controller, kernel, or physical-media fault simulation.
- PRAGMA integrity_check=ok would establish SQLite's structural check for this fixture only; it is not an external authenticity proof.
- A successful WAL checkpoint does not authenticate the database file or protect against a privileged actor replacing the database and all local history.

## Prerequisites and expected assertions

Requires PHP pdo_sqlite and pcntl, a writable temporary directory, and SQLite WAL support. The test is authored for a local file-backed database and starts one independent reader process. The parent is the independent writer process.

The test contains 22 authored assertion executions: 3 fixture CAS checks, 8 process/checkpoint/snapshot setup checks, 9 per-participant historical-head-hash checks, and 1 Receipt hash check. This specification does not claim that the test has run.

## Deferred

- Repeated randomized writer/reader schedules and multiple simultaneous reader processes.
- Writer-writer contention and bounded SQLITE_BUSY retry policy (not to be added to recovery execution implicitly).
- Forced process termination during checkpoint internals; this requires a separately controlled crash harness and platform-specific supervision.
- External signed database checkpoints, trusted time, certificate revocation, and privileged database replacement detection.
