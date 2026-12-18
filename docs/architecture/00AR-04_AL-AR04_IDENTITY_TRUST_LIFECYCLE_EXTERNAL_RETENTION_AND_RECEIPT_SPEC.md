# Identity Trust Lifecycle External Retention and Receipt Specification

**Идентификатор:** AL-AR04-IDV-TR07-LC07  
**Версия:** 1.0.0  
**Дата:** 2026-12-18  
**Статус:** PACKAGE BUILDER, RECEIPT VERIFIER AND READ-BACK VERIFIER IMPLEMENTED; 24/24 TESTS AND FULL WORKFLOW VERIFIED ON COMMIT `1401744ce9e868477cc96ab36fe91fd512156077`  
**Scope:** Deterministic retention package construction and signed provider receipt verification  
**Prerequisites:** LC-06 canonical lifecycle report integrity envelope

## 1. Purpose

LC-07 defines a verifiable boundary between IThink and an independently operated retention provider.

The boundary has two independent stages:
1. IThink constructs a deterministic package from an already sealed lifecycle report.
2. A provider stores the package and returns a signed receipt. IThink verifies the provider signature and binds the receipt to the exact package.

The package builder and receipt verifier do not implement a network client, storage backend, provider account, legal retention enforcement, or retrieval protocol. A provider receipt is an authenticated provider statement, not proof of future availability or legal compliance.

## 2. Threat model and trust boundaries

The design considers:
- accidental or malicious modification of the report before transfer;
- substitution of a different report or package after receipt issuance;
- receipt alteration;
- unknown, inactive, or revoked provider signing keys under the supplied trust configuration;
- replay of a receipt against a different package or retention policy;
- malformed metadata and timestamps;
- confusion between digest integrity, provider signature authenticity, trusted time, and actual retention.

The following remain external:
- provider identity verification and onboarding;
- bootstrap and distribution of provider trust configuration;
- custody and protection of provider private signing keys;
- provider signing-key rotation and historical revocation interpretation;
- independent timestamp authority;
- provider durability, WORM controls, legal hold and deletion policy;
- retrieval and periodic availability checks;
- independent transparency log or witness;
- legal assessment of retention requirements.

## 3. Component A — IdentityTrustLifecycleRetentionPackageBuilder

Source:
\`AGI_php/src/Identity/IdentityTrustLifecycleRetentionPackageBuilder.php\`

API:
- \`build(array $sealedReport, string $retentionPolicyId): array\`
- \`verify(array $package): array\`

### 3.1 Build preconditions

The builder MUST:
- validate the retention policy identifier;
- call the LC-06 canonicalizer verifier;
- accept only a report whose canonical digest and supported report class verify;
- reject malformed or tampered reports;
- avoid mutating the caller's report.

### 3.2 Package format v1

The package is a two-part object:

\`package.manifest\`:
- \`retention_package_format_version = 1\`;
- \`package_type = ITHINK_IDENTITY_TRUST_LIFECYCLE_REPORT\`;
- \`retention_policy_id\`;
- \`report_kind\`;
- \`report_sha256\`;
- \`report_object_sha256\`;
- \`report_object_encoding = CANONICAL_JSON_UTF8\`;
- \`digest_algorithm = SHA-256\`;
- \`created_at = null\`;
- \`created_at_is_trusted = false\`;
- \`manifest_sha256\`.

\`package.report\`:
- complete LC-06 sealed report, unchanged.

\`report_object_sha256\` is SHA-256 of the canonical JSON representation of the complete sealed report, including its \`report_sha256\`.

\`manifest_sha256\` is SHA-256 of canonical JSON of the manifest excluding only \`manifest_sha256\`. The manifest binds the report kind, report digest, complete report-object digest, and retention policy.

The package contains no generated random identifier or wall-clock timestamp. Repeated construction from identical report and policy inputs MUST produce identical manifest and report-object digests.

### 3.3 Package verification

The verifier MUST:
1. validate exact supported format and required field types;
2. verify the embedded LC-06 report;
3. compare report kind and report digest to the manifest;
4. recompute the complete report-object digest;
5. recompute the manifest digest;
6. reject every mismatch without repair or partial success.

Package verification proves only internal content consistency. It MUST NOT claim that any provider received or retained the package.

Diagnostics:
- \`IDV-RET-001\`: malformed package, manifest, or canonical encoding;
- \`IDV-RET-002\`: embedded report is invalid or does not match manifest identity;
- \`IDV-RET-003\`: manifest or complete report-object digest mismatch.

## 4. Component B — IdentityTrustLifecycleRetentionReceiptVerifier

Source:
\`AGI_php/src/Identity/IdentityTrustLifecycleRetentionReceiptVerifier.php\`

API:
\`verify(array $package, array $receiptEnvelope, array $providerTrust): array\`

### 4.1 Receipt envelope

The envelope contains two objects:
- \`receipt\`;
- \`signature\`.

Receipt format v1 requires:
- \`receipt_format_version = 1\`;
- \`receipt_status = ACCEPTED\`;
- \`provider_id\`;
- \`storage_object_id\`;
- \`package_sha256\`;
- \`manifest_sha256\`;
- \`report_sha256\`;
- \`report_object_sha256\`;
- \`retention_policy_id\`;
- \`stored_at\`;
- \`retention_until\` (ISO-8601 timestamp with timezone or null).

Signature envelope requires:
- \`signature_format_version = 1\`;
- \`algorithm = Ed25519\`;
- \`key_id\`;
- \`signature_base64\`.

The provider signature covers canonical JSON of the complete receipt object. The signature envelope is not part of the signed receipt object.

### 4.2 Provider trust input

Provider trust configuration is supplied independently by the caller:
- \`provider_id\`;
- \`status = ACTIVE\`;
- \`keys\`, keyed by exact key ID.

Each trusted key record requires:
- \`key_id\`, exactly equal to its map key;
- \`algorithm = Ed25519\`;
- \`status = ACTIVE\`;
- \`public_key_base64\`;
- \`public_key_sha256\`.

The verifier does not trust a key merely because the receipt names it. Unknown, inactive, malformed, or fingerprint-mismatched keys MUST be rejected.

This input is an externally provisioned trust decision. The verifier does not authenticate its distribution, root bootstrap, historical key status, or revocation timeline.

### 4.3 Required binding checks

Before accepting the provider signature result, the verifier MUST validate package integrity and compare receipt values to locally recomputed package values:
- receipt provider ID equals configured provider ID;
- receipt package SHA-256 equals SHA-256 of canonical JSON of the complete package;
- receipt manifest SHA-256 equals the verified manifest digest;
- receipt report SHA-256 equals the sealed report digest;
- receipt report-object SHA-256 equals the verified report-object digest;
- receipt retention policy ID equals the package retention policy ID.

The receipt is rejected if it is signed correctly but describes another package or another retention policy.

### 4.4 Signature verification

Use Ed25519 detached signature verification from PHP sodium. No private key is accepted, generated, logged, or persisted by this component.

The verifier MUST fail closed if sodium is unavailable, the public key fingerprint is wrong, signature material is malformed, the key is not trusted, or the signature does not verify.

Diagnostics:
- \`IDV-RET-010\`: sodium unavailable;
- \`IDV-RET-011\`: package verification failed;
- \`IDV-RET-012\`: malformed receipt or signature envelope;
- \`IDV-RET-013\`: provider/package/manifest/report/policy binding mismatch;
- \`IDV-RET-014\`: provider trust or signing key invalid, unknown, or inactive;
- \`IDV-RET-015\`: signature verification failure.

## 5. Result semantics

Success status:
\`IDENTITY_TRUST_RETENTION_RECEIPT_SIGNATURE_AND_BINDINGS_VERIFIED\`.

The success result may assert:
- provider signature verified under the supplied provider trust key;
- receipt bindings match the exact package;
- provider trust configuration was supplied by the caller, while its independent provenance remains unverified.

It MUST explicitly leave false:
- \`trusted_timestamp_verified\`;
- \`retention_policy_enforcement_verified\`;
- \`object_retrieval_verified\`.

The words "retained", "durable", "immutable", "available", "compliant", and "trusted time" MUST NOT be inferred solely from this success status.

## 6. Time semantics

\`stored_at\` and \`retention_until\` are provider-signed statements. A valid Ed25519 signature proves that the configured key signed those values; it does not prove the wall-clock time at which the receipt was created or the object was stored.

A trusted timestamp authority or independently witnessed append-only log is a separate future layer.

## 7. Required executable tests

The test suite MUST cover:
1. deterministic package construction;
2. package manifest verification;
3. complete report-object digest verification;
4. package tampering detection;
5. valid signed provider receipt acceptance;
6. signature mutation rejection;
7. validly signed receipt for another package rejection;
8. unknown provider key rejection;
9. inactive/revoked key rejection;
10. inactive provider rejection;
11. provider identity mismatch rejection;
12. retention policy mismatch rejection;
13. malformed timestamp rejection even when signed;
14. sodium absence fail-closed behavior (runtime guard is implemented; the normal CI environment has sodium enabled, so this branch is not exercised by the standard suite);
15. retention-until cannot precede stored-at;
16. provider trust provenance is not asserted by the verifier;
17. input immutability;
18. explicit non-claims for trusted time, retention enforcement, and retrieval.

All cryptographic test keys MUST be ephemeral. Private keys MUST NOT be committed or emitted to logs.

## 8. Future adapter boundary

A future storage adapter may implement a transport-specific operation:
- accept a complete package;
- persist the exact package bytes or a specified canonical representation;
- return the provider receipt envelope;
- support retrieval by provider object ID;
- expose a read-back digest.

The adapter MUST NOT be conflated with this verifier. Its contract must define:
- transport authentication and authorization;
- idempotency and retry behavior;
- duplicate submission semantics;
- partial upload and interrupted transfer behavior;
- maximum package size and streaming rules;
- read-after-write verification;
- deletion, legal hold, retention expiry and provider failure;
- provider API versioning and error mapping.

A later retrieval verifier must fetch the object and independently recompute package and report digests. A receipt alone is not retrieval evidence.

## 9. Read-back content verification

Source: `AGI_php/src/Identity/IdentityTrustLifecycleRetentionReadBackVerifier.php`.

The caller supplies an already retrieved package object. The verifier checks the expected package, the retrieved package, the provider-signed receipt and exact canonical package digest equality. It does not perform retrieval or authenticate the transport. Its success status means the supplied read-back object matches the receipt-bound package at verification time; it does not prove future availability, trusted retrieval time, retention enforcement, or legal compliance.

## 10. Acceptance boundary

LC-07 package and receipt-verification logic acceptance was met on commit `1401744ce9e868477cc96ab36fe91fd512156077`. The full workflow completed successfully, including all 24 retention assertions, documentation validation, C++ configuration/build/integration, report generation and artifact upload. The acceptance criteria are:
- both components exist;
- all required tests pass;
- CI runs the dedicated suite;
- the complete repository workflow passes;
- documentation validation passes.

External storage integration, read-back verification, trusted timestamping, transparency witnessing, and legal retention enforcement remain NOT IMPLEMENTED until separate adapters and evidence exist.
