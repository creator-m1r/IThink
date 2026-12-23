# AL-AR04-272-96 — Recovery Receipt Manifest Contract

**Status:** VERSIONED_CONTRACT_AUTHORED / LEDGER_AUTHENTICATION_PENDING  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED  
**Depends on:** AL-AR04-272-94 reconciler; AL-AR04-272-95 snapshot reader; AL-AR04-257 Human Approval Record

## 1. Purpose

Define the immutable, versioned description of one intended Memory Core atomic operation before that operation is executed. The manifest is not reconstructed from the post-crash database state. It records the operation's origin, human-approval reference, expected receipt, exact participant transitions, and complete expected event descriptors.

The contract separates three claims:
1. **Intent integrity:** the canonical contract body has not changed relative to its SHA-256 digest.
2. **Evidence agreement:** observed exact historical participant revisions and event manifest agree with the sealed contract.
3. **Authority/provenance:** the origin and human approval references point to externally verifiable records.

This implementation provides the first two validation mechanisms and records references for the third. It does not itself authenticate the referenced ledger, origin record, signer, or trusted clock.

## 2. Public API

RecoveryReceiptManifestContract provides:
- create(array $claims): array — strict validation and sealing;
- validate(array $contract): array — strict schema and contract-hash verification;
- toReaderManifest(array $contract): array — exact AL-272-95 input projection;
- verifyObservedEvidence(array $contract, array $snapshot): array — checks snapshot participant exact-version hashes and event-manifest equality against precommitted intent;
- receiptBinding(array $contract): array — returns fields that the future receipt writer must persist in receipt content.

## 3. Envelope schema 1.0.0

Exact top-level fields:
- schema_id = ITHINK_RECOVERY_RECEIPT_MANIFEST;
- schema_version = 1.0.0;
- contract_id — caller-assigned 128-bit lowercase hexadecimal identity;
- operation_id — stable operation identity;
- created_at — canonical UTC timestamp YYYY-MM-DDTHH:MM:SSZ;
- origin — exact immutable source operation record ID, version, and SHA-256;
- human_approval — exact AL-257 ledger/event/decision/subject reference, event hash and approval-record hash;
- expected_receipt — exact receipt record ID, version and content hash;
- participants — ordered bounded list of exact record ID, before version, adjacent after version, and precommitted expected after-content SHA-256;
- expected_events — ordered bounded list of complete event identity and payload descriptors;
- contract_hash — SHA-256 of all envelope fields except contract_hash, using MemoryRepository::encodeCanonical().

Unknown keys are rejected. The schema version is exact; unknown future versions are not interpreted as 1.0.0.

## 4. Human approval linkage

The approval reference binds:
- ledger ID;
- immutable event ID and event hash;
- decision ID;
- APPROVE;
- APPROVED_REVOCATION_UNCHECKED;
- subject ID;
- approval-record SHA-256;
- execution_authorized=false.

This mirrors AL-257's explicit separation between human approval and executor authorization. The manifest contract does not re-verify Ed25519 signatures or AL-182 ledger integrity. A syntactically valid reference is not proof of a genuine approval. The next integration layer must load the exact AL-182 event, verify its hash-chain inclusion, reconstruct the AL-257 approval record, and re-run its signature/scope checks.

No REJECT, REQUEST_MORE_EVIDENCE, revocation-unknown-as-valid, or execution-authorized approval can be used to seal this execution-intent manifest.

## 5. Origin and participant binding

The origin identifies one immutable source operation/plan revision. The manifest stores its exact record ID, version and content hash. This stage does not read the origin record from SQLite; origin existence and hash must be checked by a trusted provenance resolver before admission.

Each participant declares:
- exact record ID;
- before_version;
- after_version, strictly equal to before_version + 1;
- expected_content_hash, computed before execution from the intended canonical after-content.

Receipt, origin, and participant record IDs must be pairwise distinct. Participant IDs must be unique. At most 1,000 participants and 1,000 expected events are accepted.

verifyObservedEvidence() matches participants by record ID, not array position, and verifies exact after-version number, stored content hash, and recomputed canonical content hash against the precommitted expected hash. A later current head is not substituted for the exact expected historical revision.

## 6. Event binding

Every expected event descriptor contains exact event type, entity type/ID, actor ID, reason and payload. The canonical event identity must be unique inside the contract. Event ordering is preserved as part of the sealed contract. The reader projection passes the exact descriptor list to AL-272-95.

The reader/reconciler may detect event candidates and hash consistency, but completeness still depends on the manifest being correct before execution. This contract makes the declared event set immutable; it does not prove that the declared set was complete unless the operation planner/transaction writer is itself bound to this same contract.

## 7. Reader projection and receipt binding

toReaderManifest() projects the contract into the exact AL-272-95 input shape. Expected participant content hashes remain sealed in the contract and are checked by verifyObservedEvidence() against the returned snapshot.

receiptBinding() defines fields that must be embedded in the immutable Receipt content:
- manifest schema ID/version;
- contract ID and contract hash;
- operation ID;
- exact origin record/version/hash;
- exact AL-257 approval ledger/event/hash/record/decision references.

A receipt writer must include this binding before hashing and persisting the receipt. The reconciler must compare every binding field with the validated contract. That writer/reconciler integration is intentionally not claimed as completed by AL-272-96.

## 8. Hash and trust limits

The contract hash uses the existing Memory Core canonical JSON implementation. It is an integrity digest, not a signature, MAC, trusted timestamp, or proof of author identity. Anyone who can replace the contract and recompute its hash can create a different internally consistent contract.

Authenticity requires external controls:
- persist the contract immutably before execution;
- bind contract ID/hash to the operation admission event and append-only event ledger;
- verify the AL-257 signed decision and exact ledger event;
- verify the immutable origin record/version/hash;
- ensure the executor consumes this exact contract hash rather than accepting a replacement;
- prevent reuse of contract IDs through a trusted registry/ledger uniqueness rule.

No key generation, signing, network access, execution, retry, repair, SQL mutation, or automatic release is performed here.

## 9. Failure behavior

The contract rejects:
- unknown or missing fields;
- unsupported schema version;
- malformed IDs, hashes, timestamps or version values;
- non-adjacent participant transitions;
- overlapping origin/receipt/participant record identities, including origin/receipt identity collision;
- duplicate participant identities;
- duplicate complete event identities;
- event/participant count above configured bounds;
- approval references not explicitly marked APPROVE and APPROVED_REVOCATION_UNCHECKED;
- any approval reference with execution_authorized=true;
- post-seal mutation;
- snapshot identity/consistency attestation failure;\n- snapshot receipt, participant or event-manifest mismatch;
- participant content whose stored or recomputed hash differs from precommitted expected content.

Failures raise an exception. No partial validation object is returned as valid.

## 10. Files and authored tests

- AGI_php/src/Memory/RecoveryReceiptManifestContract.php
- AGI_php/tests/al272_96_recovery_receipt_manifest_contract.php
- docs/experiments/220_AL272_96_RECOVERY_RECEIPT_MANIFEST_CONTRACT.md

The test script contains 29 authored assertions for envelope sealing, schema/version identity, reader projection, receipt binding, approval non-authority, exact participant hash verification independent of order, event manifest equality, tamper detection, overlap/duplicate rejection, timestamp strictness, and bounds. Assertions are authored only; PHP runtime is NOT_RUN and CI is NOT_INVOKED.

## 11. Remaining integration work

1. Bind contract ID/hash to a pre-execution immutable operation event.
2. Resolve and verify the exact AL-257 REVIEW_DECISION_RECORDED event and its AL-182 ledger inclusion.
3. Re-verify Ed25519 certificate and decision signatures, scope, validity and revocation state.
4. Resolve and hash-check the immutable origin record/version.
5. Require the operation writer to derive every mutation and event from this exact contract.
6. Embed receiptBinding() in the Receipt content before receipt hashing.
7. Extend AL-272-94 reconciliation to compare stored Receipt binding with the validated contract.
8. Add an end-to-end test: contract creation → approval verification → operation commit → receipt → SQLite snapshot → contract evidence check → reconciliation.
9. Add file-backed DELETE/WAL, concurrent writer and crash tests.
