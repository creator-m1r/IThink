# EXP-218 — Recovery Receipt Reconciliation

**Status:** SPEC_AND_TESTS_AUTHORED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED

## Objective

Verify deterministic classification of a supplied consistent Memory Core evidence snapshot into one of four outcomes:
- COMMIT_CONFIRMED
- COMMIT_NOT_OBSERVED
- COMMIT_PARTIAL_OR_CORRUPT
- COMMIT_UNKNOWN

## Test inventory

The authored PHP script contains 28 assertions covering:
1. complete receipt/participant/event confirmation;
2. absent receipt with all participants at before-version and no expected events;
3. absent receipt with an advanced participant;
4. partial participant set;
5. receipt with missing exact participant;
6. receipt content hash mismatch;
7. participant content hash mismatch;
8. event payload hash mismatch;
9. missing expected event;
10. duplicate event ID;
11. ambiguous duplicate event match;
12. inconsistent snapshot;
13. unknown top-level field;
14. malformed expected receipt hash;
15. receipt version mismatch;
16. exact historical revision with a later current head;
17. expected event present without receipt or revisions;
18. non-adjacent before/after transition;
19. absent expected event manifest;
20. duplicate participant identity;
21. receipt payload tampering;
22. database identity propagation;
23. partial-result replay/release prohibition;
24. unknown-result replay/release prohibition.

Every result must retain automatic_replay=FORBIDDEN and release_authority=NONE.

## Non-goals

No database writes, repair, retry, adapter invocation, gate release, or automatic replay. The current implementation does not fetch evidence itself and does not prove that the caller supplied a consistent snapshot. That responsibility belongs to the pending read-only SQLite snapshot provider.

## Execution record

- Source revision: record the commit SHA at execution time.
- Command: `php AGI_php/tests/al272_94_recovery_receipt_reconciliation.php`
- PHP version: NOT_RECORDED
- Runtime: NOT_RUN
- CI: NOT_INVOKED

Authored test code is not a PASS result.
