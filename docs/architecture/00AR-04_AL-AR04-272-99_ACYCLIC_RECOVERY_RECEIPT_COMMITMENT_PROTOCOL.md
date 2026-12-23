# AL-AR04-272-99 — Acyclic Recovery Receipt Commitment Protocol

**Status:** PRE_RECEIPT_INTENT_AND_RECEIPT_HASH_PROTOCOL_IMPLEMENTED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED  
**Depends on:** AL-272-96 sealed contract; AL-272-97 provenance verifier; AL-272-98 immutable registration; AL-182 event ledger.

## 1. Problem discovered before transaction execution

The AL-272-98 contract contains expected_receipt.content_hash, and its final contract_hash covers that field. If Receipt content also contains the final contract hash, the following dependency cycle appears:

- final contract hash depends on expected Receipt content hash;
- Receipt content hash depends on final contract hash.

Embedding the AL-182 registration event hash in Receipt content creates another cycle: the registration event hash commits to the complete contract, which commits to the expected Receipt hash, which would then commit to the registration event hash.

A cryptographic hash does not provide a fixed-point construction for this dependency. The implementation must not pretend that the cycle is resolvable by ordering operations differently.

## 2. Acyclic staged commitment

AL-272-99 defines four separate commitment stages.

### Stage A — pre-Receipt intent commitment

Before Receipt content exists, form a canonical core from:
- schema ID/version;
- contract ID and operation ID;
- creation time;
- exact origin revision identity/hash;
- exact human approval references and non-authorizing status;
- expected Receipt record ID/version, without its content hash;
- complete participant revision manifest;
- complete expected event manifest.

Compute intent_hash = SHA256(canonical(core)).

The deterministic AL-182 registration event ID is already derivable from contract ID:

RECOVERY-MANIFEST-{contract_id}

The returned intent commitment contains the core, intent hash, contract/operation IDs, and deterministic registration event ID.

### Stage B — Receipt content commitment

Before hashing Receipt content, add the reserved receipt_binding object:
- binding schema ID/version;
- contract ID;
- pre-Receipt intent_hash;
- deterministic registration event ID.

The final contract hash and registration event hash are deliberately absent. Compute Receipt content hash only after adding this binding.

### Stage C — final contract seal

Insert the computed Receipt content hash into expected_receipt.content_hash and create the existing AL-272-96 contract. Its final contract_hash now commits to the Receipt content hash and every other contract field.

The intent hash can be reconstructed from the final contract by removing only contract_hash and expected_receipt.content_hash. rebuildIntentCommitment() performs this reconstruction and proves it matches the commitment embedded in Receipt content.

### Stage D — AL-182 registration proof

AL-272-98 registers the final contract. The registration event hash is produced only after the final contract hash exists.

The registration event hash therefore belongs in a separately verified registration proof, not in the Receipt content whose hash was precommitted by the contract. The proof binds:
- approval ledger ID;
- deterministic registration event ID;
- registration event hash;
- contract ID and final contract hash;
- operation ID.

AL-182 chain inclusion and event hash recomputation remain the responsibility of ExperimentEventLedger; verifyRegistrationProof() checks structural identity binding only and does not claim to verify ledger inclusion.

## 3. Implemented API

AGI_php/src/Memory/RecoveryReceiptCommitmentProtocol.php

- createIntentCommitment($claims) — canonical pre-Receipt intent hash.
- bindReceiptContent($receiptContent, $intentCommitment) — adds the reserved binding; caller cannot override it.
- sealReceiptContent($receiptContent, $intentCommitment) — returns bound content and its canonical SHA-256.
- verifyReceiptContent($receiptContent, $expectedHash, $intentCommitment) — verifies exact binding and content hash.
- rebuildIntentCommitment($finalContract) — reconstructs the pre-Receipt commitment from the final sealed contract.
- verifyRegistrationProof($proof, $finalContract) — checks exact contract, operation, approval-ledger, and deterministic registration-event identity fields. It is not a substitute for AL-182 chain verification.

## 4. Invariants

1. Receipt content commits to intent before it commits to the final manifest.
2. Receipt content never embeds final contract_hash.
3. Receipt content never embeds future registration_event_hash.
4. The final contract commits to the Receipt content hash.
5. The AL-182 registration event commits to the final contract.
6. The external registration proof links the event hash to the final contract without changing the already sealed Receipt content.
7. No latest-contract lookup is permitted.
8. No execution, automatic replay, or release authorization is introduced by this protocol.

## 5. Execution authorization boundary

The current AL-257 decision fixture and AL-272-98 contract explicitly carry execution_authorized=false. Provenance verification also leaves certificate revocation and trusted-time checks unresolved, and AL-255/AL-256 scope re-execution remains pending.

Therefore AL-272-99 does not implement or invoke a transaction writer. It establishes the acyclic cryptographic commitment protocol first. A future executor must require a distinct, verified authorization artifact and all remaining gates. No boolean supplied by the executor caller can override the existing non-authorizing approval record.

## 6. Tests and files

- AGI_php/src/Memory/RecoveryReceiptCommitmentProtocol.php
- AGI_php/tests/al272_99_recovery_receipt_commitment_protocol.php
- docs/experiments/223_AL272_99_RECOVERY_RECEIPT_COMMITMENT_PROTOCOL.md

18 authored assertions cover deterministic registration ID, pre-Receipt intent hash, binding insertion, absence of circular fields, Receipt hash verification, mutation rejection, reserved-field protection, final-contract intent reconstruction, and registration proof mismatch cases.

Runtime NOT_RUN. CI NOT_INVOKED. This stage uses pure PHP and MemoryRepository canonical encoding; it has not been executed in this environment.

## 7. Next stage

AL-273-00 now provides a read-only orchestration path across exact AL-182 registration, AL-272-99 intent reconstruction, the AL-272-95 consistent snapshot reader, AL-272-96 contract evidence verification, and AL-272-94 reconciliation. Its pure proof helpers do not authenticate caller-supplied registration objects; the authoritative reconcile() method resolves registration itself.

AL-273-01 must add a real SQLite integration fixture with two separate PDO connections, exercise COMMIT_CONFIRMED / COMMIT_NOT_OBSERVED / partial / unknown outcomes, and add crash points around the transaction commit and acknowledgement. A transaction executor remains out of scope until separate execution authorization and all outstanding provenance gates are implemented.
