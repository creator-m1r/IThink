# Identity Trust Lifecycle Retention Implementation Contract

**Идентификатор:** AL-AR04-IDV-TR07-LC07-IMPL  
**Версия:** 1.0.0  
**Дата:** 2026-12-18  
**Статус:** IMPLEMENTED; 24/24 RETENTION TESTS PASSED; FULL WORKFLOW VERIFIED ON COMMIT `1401744ce9e868477cc96ab36fe91fd512156077`  
**Specification:** \`00AR-04_AL-AR04_IDENTITY_TRUST_LIFECYCLE_EXTERNAL_RETENTION_AND_RECEIPT_SPEC.md\`

## 1. Files

- \`AGI_php/src/Identity/IdentityTrustLifecycleRetentionPackageBuilder.php\`
- \`AGI_php/src/Identity/IdentityTrustLifecycleRetentionReceiptVerifier.php\`
- \`AGI_php/tests/identity_trust_lifecycle_retention.php\`
- \`.github/workflows/validate.yml\`: \`Run identity trust lifecycle retention package and receipt tests\`

## 2. Package builder

Class: \`IdentityTrustLifecycleRetentionPackageBuilder\`

Methods:
- \`build(array $sealedReport, string $retentionPolicyId): array\`
- \`verify(array $package): array\`

The builder:
- validates the LC-06 sealed report using \`IdentityTrustLifecycleReportCanonicalizer\`;
- derives SHA-256 over the complete canonical report object;
- constructs deterministic manifest format v1;
- binds report kind, report digest, complete report-object digest, and retention policy;
- computes a manifest digest;
- preserves the embedded report without mutation;
- does not generate a wall-clock timestamp or random package ID;
- performs no storage or network operation.

Package verification recomputes both manifest and complete report-object digests, then verifies the embedded report and manifest bindings.

## 3. Receipt verifier

Class: \`IdentityTrustLifecycleRetentionReceiptVerifier\`

Method:
\`verify(array $package, array $envelope, array $providerTrust): array\`

The verifier:
- verifies the package before examining provider claims;
- validates receipt and detached signature envelope schemas;
- recomputes SHA-256 over canonical JSON of the complete package;
- checks provider, package, manifest, report, report-object and retention-policy bindings;
- requires provider trust configuration supplied by the caller;
- requires exact provider ID, ACTIVE provider status, exact key ID, Ed25519 algorithm, ACTIVE key status, and public-key fingerprint match;
- verifies the detached Ed25519 signature over canonical JSON of the complete receipt;
- fails closed on malformed data, unavailable sodium, unknown/inactive keys, binding mismatch, or invalid signature;
- does not mutate package, receipt, or trust configuration.

## 4. Result boundary

Success:
\`IDENTITY_TRUST_RETENTION_RECEIPT_SIGNATURE_AND_BINDINGS_VERIFIED\`.

Success establishes only:
- signature validity under the supplied provider trust key;
- exact binding between receipt and package;
- caller-supplied provider trust configuration was used.

It explicitly does not establish:
- trusted timestamp;
- actual enforcement of the stated retention period;
- future object availability or successful read-back;
- WORM immutability or legal compliance;
- independent provider trust bootstrap;
- historical provider key validity or revocation status.

## 5. Diagnostics

Package builder:
- \`IDV-RET-001\`: malformed package/manifest/canonical encoding;
- \`IDV-RET-002\`: invalid embedded report or manifest/report identity mismatch;
- \`IDV-RET-003\`: package manifest or object digest mismatch.

Receipt verifier:
- \`IDV-RET-010\`: sodium unavailable;
- \`IDV-RET-011\`: package verification failed;
- \`IDV-RET-012\`: malformed receipt/signature envelope;
- \`IDV-RET-013\`: package/provider/manifest/report/policy binding mismatch;
- \`IDV-RET-014\`: provider trust or key invalid, unknown, or inactive;
- \`IDV-RET-015\`: signature invalid or verification failure.

## 6. Test suite

The dedicated test currently contains 24 assertions/cases:
1. package construction;
2. package verification;
3. deterministic repeated construction;
4. explicit no-storage/no-time claims;
5. valid signed provider receipt;
6. explicit no-retention/no-retrieval claims;
7. modified receipt signature rejection;
8. signed but mismatched package binding rejection;
9. unknown provider key rejection;
10. revoked key rejection;
11. inactive provider rejection;
12. provider identity mismatch rejection;
13. embedded report tampering rejection;
14. manifest mutation rejection;
15. report-object digest substitution rejection;
16. retention policy replay rejection;
17. malformed signed timestamp rejection;
18. retention-until before stored-at rejection;
19. provider trust provenance is not asserted;
20. matching read-back content accepted against the signed receipt;
21. read-back does not claim authenticated transport, trusted time, or future availability;
22. altered read-back content rejected;
23. invalid provider receipt prevents read-back acceptance;
24. input immutability.

All keys are generated ephemerally in the test process. No private key is persisted.

## 7. Verification status

The CI step has been added. Full workflow passed on commit `1401744ce9e868477cc96ab36fe91fd512156077`: retention tests, documentation validator, C++ configuration/build, C++ integration, machine-readable report generation and artifact upload all succeeded.

## 8. Not implemented

No provider network adapter, storage backend, retrieval API, read-back digest verification, trusted timestamp authority, independent transparency witness, legal hold mechanism, or retention enforcement attestation is implemented by these two classes.


## 9. Read-back verifier

Class: `IdentityTrustLifecycleRetentionReadBackVerifier`

Method:
`verify(array $expectedPackage, array $retrievedPackage, array $receiptEnvelope, array $providerTrust): array`

The caller supplies an already retrieved package object. The verifier:
- validates the expected package;
- validates the retrieved package;
- verifies the provider receipt against the expected package;
- recomputes canonical SHA-256 for both package objects;
- requires retrieved content to equal the package digest bound by the signed receipt.

Success status:
`IDENTITY_TRUST_RETENTION_READ_BACK_CONTENT_MATCHED`.

The verifier does not retrieve the object or authenticate the transport. It reports false for authenticated retrieval channel, trusted retrieval time, future availability, and retention enforcement.
