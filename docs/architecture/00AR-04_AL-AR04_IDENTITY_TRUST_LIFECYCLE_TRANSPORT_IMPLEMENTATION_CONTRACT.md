# Identity Trust Lifecycle Transport Implementation Contract

**Идентификатор:** AL-AR04-IDV-TR07-LC08-IMPL  
**Версия:** 1.0.0  
**Дата:** 2026-12-18  
**Статус:** IMPLEMENTED; CI VERIFICATION PENDING  
**Specification:** \`00AR-04_AL-AR04_IDENTITY_TRUST_LIFECYCLE_EXTERNAL_STORAGE_TRANSPORT_SPEC.md\`

## 1. Files

- \`AGI_php/src/Identity/IdentityTrustLifecycleRetentionStorageAdapterInterface.php\`
- \`AGI_php/src/Identity/IdentityTrustLifecycleRetentionTransportCoordinator.php\`
- \`AGI_php/tests/identity_trust_lifecycle_retention.php\`
- \`.github/workflows/validate.yml\`: dedicated transport test step.

## 2. Adapter interface

\`IdentityTrustLifecycleRetentionStorageAdapterInterface\` defines:
- \`putPackage(array $package, string $idempotencyKey): array\`;
- \`getPackage(string $storageObjectId): array\`.

It deliberately contains no provider-specific credentials, HTTP implementation, retry engine, local storage, or secret management. A concrete adapter must document and test those concerns independently.

## 3. Coordinator

\`IdentityTrustLifecycleRetentionTransportCoordinator\` exposes:
- \`store(...)\`: verifies the package, computes a canonical package SHA-256, derives a stable idempotency key, invokes the adapter once, then verifies the signed provider receipt;
- \`readBack(...)\`: verifies the receipt before retrieval, obtains the storage object ID from the verified receipt, invokes the adapter once, then delegates content verification to the LC-07 read-back verifier.

The coordinator performs no automatic retries and persists no operation state.

## 4. Idempotency

Key format:
\`ithink-retention-v1-{lowercase-hex-package-sha256}\`.

This key is deterministic and not secret. It does not prove that a provider implements idempotency. Provider-specific adapters must preserve the same key across retries and define duplicate, pending, timeout and conflict semantics.

## 5. Diagnostics

- \`IDV-RET-030\`: invalid package or canonicalization failure;
- \`IDV-RET-031\`: adapter submission exception;
- \`IDV-RET-032\`: malformed receipt response;
- \`IDV-RET-033\`: receipt verification failure;
- \`IDV-RET-034\`: receipt rejected before retrieval;
- \`IDV-RET-035\`: adapter retrieval exception;
- \`IDV-RET-036\`: malformed retrieved package;
- \`IDV-RET-037\`: read-back content mismatch or invalid retrieved package.

## 6. Test scope

The test suite uses in-memory adapters. These fixtures verify deterministic orchestration, not a real provider integration.

The suite covers:
- successful package submission and signed receipt verification;
- stable idempotency key on repeated submissions;
- invalid package rejection before adapter invocation;
- receipt verification before retrieval;
- adapter submission and retrieval exceptions;
- no automatic retry;
- successful read-back and rejection of altered content;
- explicit non-claims for transport authentication and retention guarantees.

## 7. Explicit non-claims

The coordinator does not establish:
- authenticated transport;
- adapter identity;
- provider trust bootstrap;
- trusted timestamps;
- provider-side idempotency enforcement;
- durable retention, WORM immutability or legal compliance;
- future availability;
- durable operation history or retry recovery.

## 8. Verification

The dedicated test count and full workflow status must be updated only from observed CI output. A successful in-memory fixture suite is not a real storage provider integration test.
