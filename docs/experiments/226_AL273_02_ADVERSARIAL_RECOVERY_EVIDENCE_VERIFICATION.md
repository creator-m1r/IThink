# EXP-226 — Adversarial Recovery Evidence Verification

**Status:** AUTHORED_NOT_EXECUTED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED

## Command

php AGI_php/tests/al273_02_adversarial_recovery_evidence_verification.php

## Coverage

Adversarial checks cover:
- exact registration lookup and contract/operation substitution;
- validly resealed but unregistered contract substitution;
- AL-182 head checkpoint tampering, detection, restoration, and re-verification;
- Receipt content mutation;
- Receipt binding mutation after attacker-side content-hash recomputation;
- registration proof substitution;
- origin digest substitution;
- approval event hash substitution;
- duplicate participant, expected-event, and Receipt identity overlap.

The test includes the AL-272-98 signed fixture in isolated function scope through a transitional adapter. The fixture's output is captured and its named PDO, contract, key, and registration artifacts are returned. This is not yet a complete extraction of fixture construction; AL-273-03 is responsible for that refactoring.

## Limitations

No external signed ledger checkpoint exists in this fixture. A local head mismatch is detectable, but a privileged administrator who replaces all local rows, schema, triggers, and head is outside the threat model.

Snapshot participant advancement, duplicate physical Memory Core events, WAL reopen cycles, and per-query read-failure injection are deferred to AL-273-03.

## Runtime

NOT_RUN because pdo_sqlite is absent from the current PHP environment. CI NOT_INVOKED. No test pass is claimed.


## Expected assertions

12 negative-case helper invocations plus 5 direct positive-state assertions yield 17 expected AL-273-02 assertion executions when every tampering attempt is rejected with its exact expected error.
