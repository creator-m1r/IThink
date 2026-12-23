# AL-AR04-273-00 — Unified Recovery Evidence Binding

**Status:** UNIFIED_READ_ONLY_RECONCILIATION_ORCHESTRATOR_IMPLEMENTED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED  
**Depends on:** AL-272-94, AL-272-95, AL-272-96, AL-272-98, AL-272-99, AL-182.

## 1. Purpose

Earlier stages implemented the registered recovery contract, the acyclic Receipt intent commitment, a consistent SQLite snapshot reader, contract evidence validation, and deterministic commit reconciliation as separate components. AL-273-00 joins them in one read-only orchestration boundary without duplicating their internal algorithms.

The caller supplies:
- an AL-182 SQLite connection;
- a separate Memory Core SQLite connection;
- exact ledger ID, contract ID, final contract hash, operation ID;
- a caller-assigned Memory Core database identity.

The caller does not supply a trusted registration object, a claimed snapshot, or a "latest" manifest.

## 2. Orchestration order

UnifiedRecoveryEvidenceBinding::reconcile() performs:

1. Validate both connections are idle SQLite PDO connections and are distinct objects. The Memory Core snapshot connection must begin with query_only off because AL-272-95 permanently enables it.
2. Call RecoveryReceiptManifestRegistry::assertRegistered() with the exact ledger/contract/hash/operation tuple. This reloads the immutable AL-182 registration event and verifies the local hash chain.
3. Validate the returned exact contract and registration proof structure. Rebuild the AL-272-99 pre-Receipt intent commitment from the sealed contract.
4. Convert the exact contract through RecoveryReceiptManifestContract::toReaderManifest().
5. Call RecoveryReceiptSnapshotReader::read() once on the separate Memory Core connection. The reader opens one SQLite read transaction and returns exact Receipt, participant revisions, and event candidates from that snapshot.
6. Call RecoveryReceiptReconciler::reconcile() on that snapshot.
7. Only for COMMIT_CONFIRMED, additionally call AL-272-96 verifyObservedEvidence() and AL-272-99 verifyReceiptContent(). A reconciler status alone is not upgraded to contract-bound confirmation.
8. Return the registration event identity/hash, final contract hash, reconstructed intent hash, snapshot identity, reconciliation result, and optional contract/Receipt evidence proofs.

For COMMIT_NOT_OBSERVED, the result records that the registered intent was verified but no commit was observed in the consistent snapshot. It does not claim that a remote side effect never occurred.

Partial/corrupt/unknown reconciliation statuses remain unchanged and do not receive a successful Receipt evidence binding. If snapshot acquisition itself throws, the orchestrator returns COMMIT_UNKNOWN with RECOVERY_SNAPSHOT_READ_FAILED; a failed read is never converted into COMMIT_NOT_OBSERVED.

## 3. Exact proof semantics

The Receipt's content hash covers its receipt_binding containing:
- AL-272-99 commitment schema ID/version;
- contract ID;
- reconstructed pre-Receipt intent hash;
- deterministic AL-182 registration event ID.

The final contract hash and registration event hash are not inserted into Receipt content because doing so would reintroduce the cyclic dependency resolved by AL-272-99.

The registration event hash is returned as a separate AL-182 proof field. The registry verifies local chain integrity and exact event inclusion before returning it. The orchestrator then checks structural identity against the embedded final contract.

## 4. API and files

AGI_php/src/Memory/UnifiedRecoveryEvidenceBinding.php

- reconcile(PDO $ledgerPdo, PDO $snapshotPdo, string $ledgerId, string $contractId, string $contractHash, string $operationId, string $databaseIdentity)
  - authoritative orchestration entry point; obtains registration and snapshot itself.
- verifyRegisteredIntent(array $registration)
  - validates the exact registry result shape and rebuilds the pre-Receipt intent. It is a structural helper and does not authenticate caller-supplied registration objects by itself.
- verifyCommittedSnapshot(array $contract, array $intentCommitment, array $snapshot)
  - pure snapshot-side check for exact contract participant/event evidence and Receipt binding. It does not authenticate AL-182 registration on its own.

The authoritative path is reconcile(). The two helper methods are exposed for deterministic testing and diagnostics; their documented trust boundaries must be preserved.

## 5. Invariants and non-claims

- No database writes, operation execution, automatic replay, repair, retry, or release.
- execution_authorized=false, automatic_replay=FORBIDDEN, release_authority=NONE remain explicit.
- Registration and snapshot use distinct PDO connection objects. The AL-182 connection may itself be query-only; the Memory Core connection must start query-only off for the existing snapshot reader.
- The snapshot reader's consistent=true is its local SQLite snapshot claim, not an external attestation.
- databaseIdentity remains caller-supplied metadata; this stage does not cryptographically authenticate the SQLite file path or physical database identity.
- AL-272-97 limitations remain: certificate revocation is unchecked, trusted time is unauthenticated, and full AL-255/AL-256 source-bundle re-execution remains pending.
- A local AL-182 hash chain does not defend against a privileged administrator replacing the whole database, schema, triggers, and ledger history.
- The registered AL-257 approval remains non-authorizing. This orchestrator cannot turn it into execution permission.

## 6. Tests

AGI_php/tests/al273_00_unified_recovery_evidence_binding.php

Authored assertions cover:
- reconstructing intent from the exact sealed contract;
- deterministic registration event identity;
- registration proof substitution;
- contract hash substitution;
- refusal to promote registration into execution authorization;
- successful exact contract/Receipt snapshot binding;
- receipt content hash and binding tampering;
- intent/contract detachment;
- Receipt identity substitution;
- participant revision substitution;
- expected event manifest substitution.

Runtime NOT_RUN. CI NOT_INVOKED. SQLite integration orchestration has not been executed in this environment.

## 7. Next stage

AL-273-01 should add an end-to-end SQLite fixture with two separate PDO connections and execute the full reconcile() path. It must include:
- exact AL-182 registration;
- a real Memory Core Receipt record with the AL-272-99 binding;
- participant revisions and expected events;
- COMMIT_CONFIRMED;
- COMMIT_NOT_OBSERVED;
- partial/corrupt and unknown cases;
- crash points before/after commit and before acknowledgement.

Do not introduce a transaction executor or grant execution authority as part of this test stage.
