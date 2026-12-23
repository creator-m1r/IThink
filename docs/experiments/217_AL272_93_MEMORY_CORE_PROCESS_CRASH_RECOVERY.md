# EXP-217 — Memory Core Process-Crash Recovery

**Status:** NOT_STARTED  
**Harness:** AUTHORED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED

## Scenario matrix

Run the following three scenarios independently in each journal mode, DELETE and WAL:

- EXP217-001 — kill after record A version 2 and its event are staged, before COMMIT.
- EXP217-002 — kill after record A and B version 2 plus the receipt and all associated events are staged, before COMMIT.
- EXP217-003 — kill after SQLite COMMIT returns, before the worker sends acknowledgement.

Total: 6 environment/scenario executions.

## Expected invariants

For EXP217-001 and EXP217-002:
- A remains exact version 1.
- B remains exact version 1.
- receipt does not exist.
- memory_events count remains 2.
- SQLite integrity_check returns ok.

For EXP217-003:
- A is exact version 2 with expected content hash/content.
- B is exact version 2 with expected content hash/content.
- receipt is exact version 1 and declares external replay FORBIDDEN.
- memory_events count is 5.
- SQLite integrity_check returns ok.

Any partial combination is a hard failure. Do not repair, replay, or reinterpret a partial result as success.

## Implementation boundary

The worker uses direct SQL for the crash checkpoint. It is intentionally not an invocation of MemoryRepository::transaction(), because the latter's callback must remain free of filesystem/process-control side effects. AL-272-92 tests the repository wrapper in-process; EXP-217 tests SQLite's engine-level process-crash behavior against the same schema and record/event shapes.

This distinction must remain explicit in reports.

## Files

- AGI_php/tests/al272_93_memory_crash_worker.php
- AGI_php/tests/al272_93_memory_crash_recovery.php
- docs/architecture/00AR-04_AL-AR04-272-93_MEMORY_CORE_PROCESS_CRASH_RECOVERY_VERIFICATION.md

## Execution record template

For each run, preserve:
- scenario ID and journal mode;
- source commit SHA;
- exact command;
- PHP version;
- PDO SQLite and SQLite runtime versions;
- OS/kernel and filesystem;
- PRAGMA journal_mode and synchronous;
- worker PID and signal;
- stdout/stderr and process exit/close status;
- marker payload;
- integrity_check;
- exact A/B/receipt version and content hash;
- event count;
- fixture database SHA-256 after process termination.

Statuses must remain distinct: PASS, FAIL, UNSUPPORTED, SKIPPED, NOT_RUN. Authored code is not a test result.

No CI workflow is invoked.
