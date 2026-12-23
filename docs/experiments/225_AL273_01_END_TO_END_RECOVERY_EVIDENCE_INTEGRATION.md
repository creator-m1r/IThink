# EXP-225 — End-to-End Recovery Evidence Integration

**Status:** AUTHORED_NOT_EXECUTED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED

## Test command

php AGI_php/tests/al273_01_end_to_end_recovery_evidence_integration.php

## Prerequisites

- PHP CLI with PDO SQLite and Sodium extensions.
- POSIX process termination semantics.
- proc_open and proc_terminate.
- SQLite DELETE and WAL journal modes.

The test reuses the AL-272-98 signed-origin/approval/registration fixture, then creates a second exact contract with a non-circular AL-272-99 Receipt binding.

## Scenarios

Six process-crash runs:
- DELETE × AFTER_FIRST_WRITE;
- DELETE × AFTER_ALL_WRITES_BEFORE_COMMIT;
- DELETE × AFTER_COMMIT_BEFORE_ACK;
- WAL × AFTER_FIRST_WRITE;
- WAL × AFTER_ALL_WRITES_BEFORE_COMMIT;
- WAL × AFTER_COMMIT_BEFORE_ACK.

Additional classifications:
- COMMIT_PARTIAL_OR_CORRUPT: participant CAS exists but Receipt is absent.
- COMMIT_UNKNOWN: snapshot reader cannot access the expected Memory Core tables.

Expected crash results:
- first two checkpoints => COMMIT_NOT_OBSERVED;
- post-commit/pre-ack checkpoint => COMMIT_CONFIRMED.

## Assertions

15 source-level assertion call sites:
- 7 call sites inside the crash runner, executed 6 times = 42;
- 8 one-time assertions for registration, partial state, and unknown state;
- 50 expected AL-273-01 assertion executions.
- The prerequisite AL-272-98 fixture separately executes 31 of its existing assertions when runtime prerequisites are available.

## Important protocol boundary

The Receipt creation event is not part of the pre-Receipt expected_events manifest because its event payload includes the Receipt content hash. Including it would make intent_hash depend on the Receipt hash while Receipt content depends on intent_hash. The Receipt itself is independently bound by exact identity, version, content hash, and receipt_binding. The participant CAS event remains in the expected event manifest.

## Runtime result

NOT_RUN. The current PHP environment reports PHP 8.4.24, PDO and Sodium, but no pdo_sqlite extension. No runtime pass is claimed. CI was not invoked.
