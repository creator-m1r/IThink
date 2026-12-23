# EXP-224 — Unified Recovery Evidence Binding

**Status:** AUTHORED_NOT_EXECUTED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED

## Test command

php AGI_php/tests/al273_00_unified_recovery_evidence_binding.php

## Fixture

A synthetic AL-272-96 contract is sealed only after computing the AL-272-99 Receipt content hash. The Receipt includes the deterministic intent binding. A synthetic registry result then carries the exact sealed contract and AL-182 registration identity. A consistent-snapshot-shaped fixture includes the exact Receipt, participant after-revision, and expected event manifest.

The test exercises the pure proof helpers. It does not claim to authenticate the synthetic registration result; production authentication is performed by reconcile() through RecoveryReceiptManifestRegistry::assertRegistered().

## Assertions

The executable test contains 18 authored assertions covering:
- reconstruct exact intent from final contract;
- preserve deterministic registration event ID;
- accept exact committed Receipt snapshot;
- preserve contract, intent, and Receipt hashes;
- verify participant and expected-event descriptor counts;
- reject substituted registration event ID and final contract hash;
- reject execution-authorization promotion;
- reject intent detached from final contract;
- reject Receipt content mutation, binding substitution, and record identity substitution;
- reject participant content substitution;
- reject expected event manifest substitution.

## Boundary

No SQLite integration run, live AL-182 chain, actual Memory Core write, transaction execution, trusted-time verification, revocation check, external database attestation, or release authorization is claimed.
