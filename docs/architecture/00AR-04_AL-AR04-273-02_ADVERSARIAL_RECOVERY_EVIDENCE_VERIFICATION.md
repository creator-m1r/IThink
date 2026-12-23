# AL-AR04-273-02 — Adversarial Recovery Evidence Verification

**Status:** ADVERSARIAL_TESTS_AUTHORED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED  
**Depends on:** AL-273-01, AL-273-00, AL-272-99, AL-272-98, AL-272-97, AL-182.

## 1. Objective

Test whether the recovery evidence path rejects adversarially substituted identities, hashes, local ledger checkpoints, Receipt bindings, provenance links, and duplicated manifest entries.

This stage tests evidence validation only. It does not execute, replay, repair, release, or authorize an operation.

## 2. Fixture boundary

AGI_php/tests/fixtures/al273_02_signed_recovery_fixture.php exposes a narrow function that runs the established AL-272-98 signed provenance/approval/registration fixture inside isolated function scope and returns only the named fixture artifacts.

This is a transitional adapter, not yet a full extraction of cryptographic fixture construction. It avoids leaking fixture variables into the test's global scope and captures the prerequisite fixture's output. A later refactoring should move the certificate, decision, origin, ledger, and registration construction into a true fixture builder used by both the historical AL-272-98 test and newer adversarial tests.

## 3. Adversarial cases

The test covers:

1. Exact registered contract lookup succeeds before tampering.
2. Contract hash substitution is rejected.
3. Operation ID substitution is rejected.
4. A structurally valid, newly sealed contract with altered participant hash cannot replace the registered contract.
5. Mutating the AL-182 mutable head checkpoint causes exact registration lookup to fail integrity verification. The test restores the exact original head value and verifies recovery of local consistency.
6. Receipt content mutation with the original committed hash is rejected.
7. Receipt binding mutation is rejected even when the attacker recomputes the changed content hash.
8. Registration proof operation substitution is rejected.
9. Origin content digest substitution is rejected by provenance verification.
10. Approval event hash substitution is rejected by provenance verification.
11. Duplicate participant identity is rejected during contract sealing.
12. Duplicate expected event descriptor is rejected during contract sealing.
13. Receipt/participant identity overlap is rejected during contract sealing.

The head-checkpoint case demonstrates detection of an inconsistent local chain. It does not establish resistance to a privileged administrator who can replace the database, event rows, head, schema, and triggers together. No external signed checkpoint is available in this fixture.

## 4. Invariants

- The exact registered contract is always resolved by ledger ID, contract ID, contract hash, and operation ID.
- A re-sealed object is not trusted merely because its own hash is internally valid; it must match the immutable registered object.
- Receipt content hash and receipt_binding are separate checks. Recomputing a hash after changing the binding does not make the substituted binding valid.
- Provenance verification independently checks the exact origin revision and signed approval event linkage.
- Duplicate participant, expected-event, and Receipt identities are rejected before evidence reconciliation.
- execution_authorized=false, automatic_replay=FORBIDDEN, release_authority=NONE.

## 5. Files

- AGI_php/tests/fixtures/al273_02_signed_recovery_fixture.php
- AGI_php/tests/al273_02_adversarial_recovery_evidence_verification.php
- docs/experiments/226_AL273_02_ADVERSARIAL_RECOVERY_EVIDENCE_VERIFICATION.md

## 6. Execution

Run:

php AGI_php/tests/al273_02_adversarial_recovery_evidence_verification.php

The test requires pdo_sqlite and sodium. It contains 12 negative-case helper invocations and 5 direct positive-state assertions, for 17 expected AL-273-02 assertions when all expected failures occur. The helper also contains one assertion branch for an unexpected acceptance and one for a wrong failure code; exactly one branch is counted per negative-case invocation. It also executes the prerequisite AL-272-98 fixture and its 31 established assertions.

Runtime NOT_RUN because the current PHP environment does not provide pdo_sqlite. CI NOT_INVOKED. Static delimiter checks are not equivalent to PHP syntax validation or runtime execution.

## 7. Explicitly deferred

The following cases are not claimed as covered by this stage:

- persistent database truncation tested against an independently protected external checkpoint;
- participant revision advanced after an initially confirmed snapshot;
- duplicate matching memory_events rows reaching the snapshot reader and reconciler;
- repeated WAL close/reopen/recovery cycles;
- fault injection at each individual snapshot SQL read boundary;
- independent fixture construction without requiring the historical AL-272-98 test.

These belong to AL-273-03. No negative conclusion about these attack classes may be inferred from this test.

## 8. Next stage

AL-273-03 — Adversarial Snapshot and Persistence Verification:
- construct a committed Memory Core fixture under the exact AL-272-99 binding;
- advance a participant after a confirmed commit and verify the snapshot/reconciler does not silently accept the later state;
- inject duplicate matching event rows and payload-hash corruption;
- exercise WAL checkpoint/reopen sequences;
- add controlled read-boundary failures;
- extract the signed origin/approval fixture into a reusable builder with no test-to-test inclusion.

The test suite must preserve exact failure classifications and must not silently downgrade corruption into COMMIT_NOT_OBSERVED.
