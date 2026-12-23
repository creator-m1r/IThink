# EXP-222 — Recovery Manifest Immutable Registration

**Status:** AUTHORED_NOT_EXECUTED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED

## Test path

Synthetic AL-182 stream and AL-257 signed decision are created in SQLite. An AL-272-96 manifest is sealed, and AL-272-97 verifies the exact origin revision and signed approval provenance. AL-272-98 then appends the complete contract as a RECOVERY_MANIFEST_REGISTERED event.

The test checks:
1. The manifest is appended before any operation execution.
2. The registration event binds the exact contract hash.
3. Registration leaves execution unauthorized.
4. Executor resolution returns the exact embedded contract.
5. Resolution grants no release authority.
6. Re-registering the identical contract is idempotent and preserves the original event hash.
7. A second contract cannot reuse the same operation ID.
8. Executor resolution rejects a substituted contract hash.
9. AL-182 triggers reject UPDATE and DELETE of the registration event.
10. A different operation cannot reuse the same contract ID.
11. The inherited AL-272-97 negative cases still reject a substituted approval event hash and origin content hash.

## Command

php AGI_php/tests/al272_98_recovery_manifest_immutable_registration.php

Prerequisites:
- PHP Sodium;
- PDO SQLite;
- Memory Core schema 001_memory_core.sql;
- AL-182 event ledger schema 009_experiment_event_ledger.sql.

Local execution state:
- PHP 8.4.24 available.
- PDO and Sodium available.
- PDO SQLite unavailable.
- Runtime NOT_RUN.
- CI NOT_INVOKED.

No production data or trust anchors are used. The fixture generates ephemeral keys only when the test executes.

## Limits

The test does not establish trusted time, certificate revocation, external database authenticity, full AL-255/AL-256 source re-execution, or permission to execute the operation.
