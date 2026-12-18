# Identity Trust Lifecycle External Storage Transport Specification

**Идентификатор:** AL-AR04-IDV-TR07-LC08  
**Версия:** 1.0.0  
**Дата:** 2026-12-18  
**Статус:** ADAPTER CONTRACT AND TRANSPORT COORDINATOR IMPLEMENTED; CI VERIFICATION PENDING  
**Prerequisites:** LC-06 sealed report; LC-07 package, receipt and read-back verification

## 1. Purpose

LC-08 defines the executable boundary between the IThink retention protocol and a provider-specific storage adapter.

LC-07 already defines:
- deterministic package construction and integrity verification;
- provider-signed receipt verification;
- comparison of a retrieved package against the receipt-bound package.

LC-08 adds:
- a provider-neutral adapter interface;
- deterministic idempotency-key derivation;
- one-shot submission coordination;
- provider receipt verification before reporting submission acceptance;
- receipt-gated retrieval;
- read-back verification after retrieval;
- explicit failure mapping and non-claims.

This specification does not claim that a real remote provider has been integrated. No concrete HTTP, S3, WebDAV, cloud-vault, database, or filesystem adapter is included by this layer.

## 2. Components

### 2.1 Storage adapter interface

Source:
\`AGI_php/src/Identity/IdentityTrustLifecycleRetentionStorageAdapterInterface.php\`

Methods:
- \`putPackage(array $package, string $idempotencyKey): array\`;
- \`getPackage(string $storageObjectId): array\`.

The adapter is responsible for provider-specific transport, endpoint authentication, TLS certificate and hostname validation, authorization, serialization/streaming, size limits, provider request identifiers, error mapping, and durable idempotency semantics.

The interface does not verify or prove those properties. Implementations MUST document their guarantees and limitations.

### 2.2 Transport coordinator

Source:
\`AGI_php/src/Identity/IdentityTrustLifecycleRetentionTransportCoordinator.php\`

Methods:
- \`store(array $package, IdentityTrustLifecycleRetentionStorageAdapterInterface $adapter, array $providerTrust): array\`;
- \`readBack(array $expectedPackage, array $receiptEnvelope, IdentityTrustLifecycleRetentionStorageAdapterInterface $adapter, array $providerTrust): array\`.

The coordinator orchestrates existing LC-07 verifiers. It does not duplicate cryptographic package or receipt logic.

## 3. Submission algorithm

The \`store\` operation MUST:

1. Verify the complete package locally using LC-07.
2. Reject invalid packages before invoking the adapter.
3. Compute SHA-256 over canonical JSON of the complete package.
4. Derive the idempotency key:
   \`ithink-retention-v1-{package_sha256}\`.
5. Invoke \`putPackage\` exactly once per coordinator call.
6. Treat adapter exceptions and malformed responses as explicit failures.
7. Verify the returned provider receipt using LC-07 and caller-supplied provider trust.
8. Return submission acceptance only if the receipt signature and all package bindings verify.

The idempotency key is deterministic, non-secret and content-derived. It MUST NOT be treated as an authentication credential, authorization token, or proof that the provider durably deduplicates requests.

Repeated submissions of identical package content derive the same key. The adapter/provider MUST define whether a repeated key returns the original object and receipt, reports an in-progress operation, or returns a conflict. It MUST NOT silently create multiple logical objects for one idempotency key unless its contract explicitly documents that behavior and the caller accepts it.

## 4. Retry and ambiguous outcomes

The coordinator intentionally performs no automatic retries.

A timeout can occur:
- before the provider receives the request;
- while the provider receives the body;
- after the provider stores the object but before the response reaches IThink;
- after the provider signs a receipt but before the receipt reaches IThink.

These outcomes are not equivalent. A timeout does not establish that the object was not stored.

The adapter must implement a provider-specific retry strategy using the same idempotency key and must document:
- idempotency-key retention duration;
- behavior when the same key is submitted with different content;
- behavior while the first operation remains pending;
- recovery after connection loss;
- duplicate receipt semantics;
- provider-side request and object identifiers.

IThink MUST NOT create a new idempotency key merely because an earlier request timed out. The package digest remains the stable logical submission identity.

## 5. Receipt-gated read-back

The \`readBack\` operation MUST:

1. Verify the expected package and provider receipt before any retrieval call.
2. Extract the storage object ID only from the verified receipt result.
3. Invoke \`getPackage\` once.
4. Reject exceptions and malformed retrieval results.
5. Pass the retrieved object to the LC-07 read-back verifier.
6. Report read-back success only when the exact canonical package digest matches the receipt-bound package.

Invalid receipts MUST prevent the adapter retrieval method from being called.

A successful read-back proves that the adapter returned content equal to the expected receipt-bound package at the time of this invocation. It does not prove that the retrieval channel was authenticated or that the object will remain available.

## 6. Failure diagnostics

- \`IDV-RET-030\`: invalid package or canonicalization failure before submission;
- \`IDV-RET-031\`: adapter submission exception;
- \`IDV-RET-032\`: malformed adapter receipt response;
- \`IDV-RET-033\`: provider receipt failed LC-07 verification;
- \`IDV-RET-034\`: invalid receipt rejected before retrieval;
- \`IDV-RET-035\`: adapter retrieval exception;
- \`IDV-RET-036\`: malformed retrieved package response;
- \`IDV-RET-037\`: retrieved content failed LC-07 read-back verification.

Failure results MUST NOT be converted into success by retrying with a different package digest or by bypassing receipt verification.

## 7. State and audit semantics

This coordinator is stateless. It does not persist:
- submission attempts;
- idempotency keys;
- provider request IDs;
- receipts;
- retrieval attempts;
- retry schedules;
- failure history.

A later durable transport-operation ledger must define append-only event records, operation identity, expected-head concurrency, duplicate event handling, retention, recovery after process restart, and tamper evidence. Do not treat this in-memory return value as a durable audit record.

## 8. Security and non-claim invariants

The coordinator MUST explicitly avoid asserting:
- authenticated transport channel;
- authenticated adapter implementation;
- independent provider trust bootstrap;
- trusted submission or retrieval time;
- provider-side idempotency enforcement;
- actual retention-policy enforcement;
- WORM immutability;
- legal hold or regulatory compliance;
- future object availability;
- successful retrieval beyond the current invocation.

Provider trust remains caller-supplied and its independent provenance remains unverified by LC-07/LC-08.

## 9. Required tests

The dedicated retention suite MUST cover:
1. valid package submitted and receipt verified;
2. deterministic idempotency key across repeated identical submissions;
3. invalid package rejected before adapter invocation;
4. malformed or invalid receipt does not establish submission acceptance;
5. adapter submission exception becomes explicit failure;
6. no automatic retry;
7. invalid receipt rejected before retrieval invocation;
8. adapter retrieval exception becomes explicit failure;
9. matching retrieved package accepted;
10. altered retrieved package rejected;
11. adapter object ID comes from the verified receipt;
12. no claim of authenticated transport, trusted time, durable retention, or future availability;
13. caller inputs remain unchanged.

Tests using in-memory adapters verify coordinator behavior only. They are not evidence of integration with a real storage provider.

## 10. Future provider adapter acceptance

A concrete provider adapter is a separate deliverable and MUST include:
- named provider and documented API/version;
- endpoint and certificate/hostname validation;
- credential acquisition and secret isolation;
- least-privilege authorization;
- request body encoding and streaming semantics;
- package size and timeout limits;
- durable provider idempotency behavior;
- bounded retries with backoff and jitter;
- retry classification for transient/permanent failures;
- response schema validation;
- provider request ID and object ID capture;
- receipt verification before local acceptance;
- read-after-write retrieval;
- provider error and outage tests;
- secret redaction in logs;
- integration tests against a controlled provider environment.

No provider-specific adapter is complete merely because the interface and coordinator tests pass.
