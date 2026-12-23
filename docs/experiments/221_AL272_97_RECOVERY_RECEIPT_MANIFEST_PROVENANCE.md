# EXP-221 — Recovery Receipt Manifest Provenance Binding

**Status:** TEST_HARNESS_AUTHORED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED

## Objective

Exercise one synthetic end-to-end provenance path:
Memory Core origin revision → AL-182 event ledger → AL-257 signed human approval → AL-272-96 manifest → AL-272-97 provenance verifier.

## Authored assertions

1. Origin fixture is stored.
2. Origin digest uses Memory Core canonical content.
3. AL-182 experiment event stream is created.
4. AL-257 records a synthetic root-certified signed approval.
5. Recording approval does not authorize execution.
6. Manifest origin and approval references are sealed.
7. Exact origin revision and digest are verified.
8. Root certificate signature is reverified.
9. Human decision signature is reverified.
10. AL-182 local hash-chain integrity is verified.
11. Full AL-255/AL-256 scope re-execution remains explicitly unverified.
12. Certificate revocation remains UNKNOWN_NOT_CHECKED.
13. Provenance verification does not authorize execution.
14. Automatic replay remains FORBIDDEN.
15. Release authority remains NONE.
16. Dedicated PDO connection remains query-only.
17. Altered AL-182 event hash is rejected.
18. Altered immutable origin digest is rejected.

## Execution

Command:
php AGI_php/tests/al272_97_recovery_receipt_manifest_provenance.php

Prerequisites:
- PHP Sodium;
- PDO SQLite;
- database/schema/001_memory_core.sql;
- database/schema/009_experiment_event_ledger.sql.

Current recorded state:
- Runtime: NOT_RUN.
- CI: NOT_INVOKED.
- Keys are generated only inside the synthetic test fixture if executed.
- No production trust anchor or real human decision is used.
- No production record is changed.

## Limitations retained intentionally

- Certificate revocation and authenticated trusted time are not available.
- The full source bundle and target manifest needed to re-run AL-255/AL-256 are not persisted in the AL-257 event payload; scope re-execution is therefore not claimed.
- Local AL-182 hash-chain integrity is not external database authenticity.
- Contract uniqueness and pre-execution append-only persistence remain pending.
