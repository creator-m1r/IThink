# EXP-223 — Acyclic Recovery Receipt Commitment Protocol

**Status:** AUTHORED_NOT_EXECUTED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED

## Test command

php AGI_php/tests/al272_99_recovery_receipt_commitment_protocol.php

## Fixture

The test creates synthetic contract claims without using production keys or database state. It derives the pre-Receipt intent commitment, adds the binding to Receipt content, computes the Receipt content hash, and only then creates the final AL-272-96 sealed contract. The final contract is used to reconstruct the intent commitment and verify an external AL-182 registration proof.

## Assertions

18 authored assertions:
1. Deterministic registration event ID is available before final contract sealing.
2. Intent hash is SHA-256.
3. Receipt binding contains contract ID.
4. Receipt binding contains intent hash.
5. Receipt binding contains deterministic registration event ID.
6. Receipt binding excludes final contract hash.
7. Receipt binding excludes registration event hash.
8. Exact Receipt content and hash verify.
9. Receipt content mutation is rejected.
10. Mutated intent commitment is rejected.
11. Caller cannot override reserved receipt binding.
12. Final contract reconstructs the same intent hash.
13. External registration proof binds the final contract and operation.
14. Registration proof preserves the external event hash.
15. Proof from a different approval ledger is rejected.
16. Substituted registration event ID is rejected.
17. Substituted final contract hash is rejected.
18. Substituted operation ID is rejected.

## Boundary

The test does not execute a Memory Core transaction, validate a live AL-182 event chain, establish trusted time, check certificate revocation, or grant execution/release authority.

No runtime result is claimed. CI was not invoked.
