# AL-AR04-272-97 — Recovery Receipt Manifest Provenance Binding

**Status:** ORIGIN_AND_SIGNATURE_BINDINGS_VERIFIED / FULL_SCOPE_REVOCATION_AND_TRUSTED_TIME_PENDING  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED  
**Depends on:** AL-272-96 manifest contract; AL-182 event ledger; AL-257 Human Approval Record; Memory Core exact-version repository.

## 1. Objective

Resolve the two provenance references sealed by AL-272-96:
1. the exact immutable Memory Core origin record revision;
2. the exact human approval event in the AL-182 append-only event ledger.

The verifier uses one SQLite read transaction and a dedicated PDO connection switched to PRAGMA query_only=ON. It does not create, revise, append, repair, replay, authorize, or release anything.

## 2. New API

RecoveryReceiptManifestProvenanceVerifier::verify(PDO $pdo, string $databaseIdentity, array $contract, string $pinnedTrustAnchorPublicKeyBase64): array

The verifier:
- validates the complete AL-272-96 contract hash/schema;
- requires SQLite, non-empty caller-supplied database identity, and no pre-existing transaction;
- instantiates existing MemoryRepository, ExperimentEventLedger, and HumanApprovalRecord readers;
- enables and confirms SQLite query-only mode;
- starts one read transaction;
- loads the exact origin record ID and version from Memory Core;
- recomputes canonical SHA-256 from the decoded origin content;
- compares the recomputed digest with both the contract and stored version digest;
- verifies AL-182 local hash-chain integrity and loads the exact event history;
- finds exactly one event by the contract's event ID;
- checks event type, experiment/ledger identity, event hash and approval-record digest;
- verifies the root-certified signer certificate using the deployment-pinned trust anchor;
- verifies the Ed25519 decision signature over canonical decision claims;
- checks the event's nonce/request/report/target bindings against those signed claims;
- checks that the signed decision ID equals the AL-182 event ID, the experiment ID equals the contract ledger ID, the actor equals the signed subject, and the decision is APPROVE;
- rechecks the signed decision TTL and certificate validity interval relative to the signed issuance time;
- commits the read transaction and returns a bounded evidence result.

Any mismatch throws and rolls back the read transaction. No partial result is labeled verified.

## 3. AL-257 recorded-decision verifier

HumanApprovalRecord::verifyRecordedDecision(experimentId, eventId, expectedApprovalRecordHash) reuses AL-257's existing private certificate-verification and canonicalization mechanisms.

It verifies:
- AL-182 verifyIntegrity() returns AL182_INTEGRITY_VERIFIED_LOCAL;
- the exact event ID occurs once in the experiment history;
- the event is REVIEW_DECISION_RECORDED;
- the event embeds a valid approval record and matching approval_record_sha256;
- the root signature on the embedded signer certificate is valid under the pinned root key;
- the Ed25519 decision signature is valid under the certified signer key;
- signed decision claims bind to the exact event/experiment/actor and indicate APPROVE;
- the event payload nonce, request digest, admission-report digest, target-manifest digest, and target environment match the signed claims;
- decision TTL is no greater than the AL-257 limit and its validity interval falls within the certificate interval at issuance.

The verification result deliberately distinguishes signature/inclusion proof from full authorization-scope re-execution.

## 4. Verified claims and non-claims

On success:
- exact origin revision identity and content digest are verified;
- AL-182 local hash-chain consistency is verified;
- exact approval event identity/hash is verified;
- approval record digest is verified;
- root certificate signature and human decision signature are verified;
- signed decision issuance interval is structurally checked against certificate validity;
- execution remains unauthorized;
- automatic replay remains forbidden;
- release authority remains NONE.

Not established:
- certificate revocation status: UNKNOWN_NOT_CHECKED;
- trusted time source authenticity: not authenticated;
- full AL-255 request and AL-256 admission report source re-execution: not performed;
- completeness/authenticity of the local AL-182 database against a privileged administrator: not established by a local hash chain;
- external timestamp or independent signed checkpoint: not present;
- contract pre-execution persistence/uniqueness: not implemented by this verifier.

A valid Ed25519 signature proves that the decision claims were signed by the key certified by the pinned root. It does not prove that the original source bundle was correctly assessed, that the signer physically attended, or that the certificate was not revoked.

## 5. Database and trust boundary

databaseIdentity is supplied by the caller and is returned as context. This component does not independently authenticate the physical database file or derive a cryptographically stable deployment identity.

The verifier requires a dedicated connection whose query_only state is initially OFF, enables it, and leaves it ON after completion. A second call requires a fresh dedicated connection or an explicitly reset test connection. The read transaction covers both Memory Core origin resolution and AL-182 event verification, so these reads share one SQLite snapshot.

The pinned trust-anchor public key must come from deployment configuration, never from the manifest or event payload. The verifier does not accept a root key from the signed contract.

## 6. Failure behavior

Fail closed on:
- non-SQLite PDO, missing database identity, or an external active transaction;
- invalid manifest envelope/hash;
- query-only mode not enforceable or unexpectedly pre-enabled;
- missing exact origin revision, malformed row, or any content/stored/contract hash mismatch;
- invalid/missing/duplicate approval event;
- AL-182 integrity or history read failure;
- event type/hash/ledger identity mismatch;
- approval-record digest mismatch;
- untrusted signer certificate or invalid certificate signature;
- invalid decision schema, event/subject/experiment mismatch, non-APPROVE decision;
- invalid decision signature;
- mismatch between signed decision claims and event payload bindings;
- decision/certificate validity interval failure;
- any SQLite read/commit error.

No automatic retry, mutation, replay, execution authorization, or release path exists.

## 7. Files

- AGI_php/src/Memory/RecoveryReceiptManifestProvenanceVerifier.php
- AGI_php/src/HumanApprovalRecord.php — read-only recorded-decision verification method
- AGI_php/tests/al272_97_recovery_receipt_manifest_provenance.php
- docs/experiments/221_AL272_97_RECOVERY_RECEIPT_MANIFEST_PROVENANCE.md

The test harness builds synthetic Memory Core and AL-182 SQLite fixtures, generates ephemeral Ed25519 keys, records one synthetic AL-257 approval, verifies origin and approval provenance, and checks rejection of altered event/origin hashes. It is authored only; runtime NOT_RUN, CI NOT_INVOKED.

## 8. Required next integrations

1. Reconstruct the original AL-255 request from its immutable source bundle and compare every signed request digest and scope field.
2. Reconstruct the exact AL-256 admission report from the source bundle and target manifest; compare the full canonical report, not only its self-digest.
3. Add a trusted certificate revocation snapshot/adapter and explicit fail-closed freshness policy.
4. Add authenticated trusted-time evidence or clearly retain issuance-time structural verification only.
5. Persist the sealed contract immutably before execution and bind contract ID/hash to an append-only operation-admission event.
6. Make the transaction writer consume this exact contract hash and derive every write/event from it.
7. Embed receiptBinding() into immutable Receipt content before receipt hashing.
8. Extend AL-272-94 reconciliation to compare stored Receipt binding with the validated contract and verified provenance result.
9. Add file-backed DELETE/WAL, concurrent writer, crash-after-commit, and tamper tests with PDO SQLite enabled.
