# Identity Trust Lifecycle Report Canonicalizer Contract

**Идентификатор:** AL-AR04-IDV-TR05-LC06-IMPL  
**Версия:** 1.0.0  
**Дата:** 2026-12-18  
**Статус:** IMPLEMENTED; 26/26 DEDICATED TESTS PASSED; FULL WORKFLOW PASSED ON COMMIT `2d896cf23529143db30bceb3063847916ba7cb68`; LATEST DOCUMENTATION-ONLY VALIDATION PENDING  
**Component:** `IdentityTrustLifecycleReportCanonicalizer`  
**Specification:** `00AR-04_AL-AR04_IDENTITY_TRUST_LIFECYCLE_REPORT_CANONICALIZATION_AND_PROVENANCE_SPEC.md`

## 1. Implementation files

- `AGI_php/src/Identity/IdentityTrustLifecycleReportCanonicalizer.php`
- `AGI_php/tests/identity_trust_lifecycle_report_canonicalizer.php`
- `.github/workflows/validate.yml`: `Run canonical identity lifecycle report tests`

## 2. Public API

`seal(array $report): array`

`verify(array $sealedReport): array`

The implementation uses `IdentityTrustRegistrySnapshotCodec::canonicalJson` for deterministic canonical JSON.

## 3. Supported report kinds

### LIFECYCLE_REPLAY

Requires:
- status VERIFIED or INDETERMINATE;
- registry and policy IDs;
- genesis and head SHA-256;
- head sequence;
- key report map;
- `chain_verified = true`;
- `lifecycle_semantics_verified = true`.

### HISTORICAL_KEY_STATE_QUERY

Requires:
- status RESOLVED or INDETERMINATE;
- registry and policy IDs;
- genesis SHA-256;
- exact selected snapshot sequence and digest;
- key ID and claimed time;
- `claimed_time_is_trusted = false`;
- operational state;
- `chain_verified = true`.

These are producer-declared provenance fields. This canonicalizer does not rerun TR-03 or TR-04 and does not independently establish the truth of those fields.

## 4. Digest envelope

The sealed payload contains:
- original report fields;
- `report_format_version = 1`;
- derived `report_kind`;
- `report_signature_status = NOT_SIGNED`;
- `report_authenticity_verified = false`;
- `source_chain_reverified = false`;
- `trusted_timestamp_verified = false`;
- `independent_retention_verified = false`;
- `report_sha256`.

Digest input is the complete payload excluding only `report_sha256`. Object keys are recursively sorted; list order is preserved.

## 5. Implemented behavior

- rejects reports that already contain envelope fields;
- rejects incomplete or rejected report types;
- refuses producer input that claims positive report authenticity, source-chain revalidation by this component, trusted time, or independent retention;
- seals accepted report classes with SHA-256;
- verifies envelope version, report kind, explicit non-claim markers, and digest;
- detects field mutation and list reordering;
- returns digest integrity separately from authenticity, source-chain revalidation, trusted time, and independent retention;
- does not mutate caller input;
- does not sign, timestamp, store, or repair reports;
- does not access private keys.

## 6. Diagnostics

- `IDV-LR-001`: malformed envelope, unsupported format, pre-existing envelope fields, or canonical encoding failure.
- `IDV-LR-002`: unsupported/incomplete report, report-kind mismatch, or prohibited positive trust claim.
- `IDV-LR-003`: canonical payload digest mismatch.

## 7. Executable coverage

The dedicated test suite contains 26 assertions/cases covering:
1. replay report sealing;
2. query report sealing;
3. replay digest verification;
4. query digest verification;
5. deterministic repeated sealing;
6. associative key-order independence;
7. operational state tampering;
8. compromise history tampering;
9. list-order preservation and tampering detection;
10. digest substitution;
11. malformed digest;
12. unsupported envelope version;
13. report-kind mismatch;
14. incomplete replay report;
15. already-sealed report rejection;
16. rejected replay report rejection;
17. explicit non-claims in verification output;
18. explicit NOT_SIGNED seal marker;
19. private-key material absence;
20. positive authenticity claim rejection after digest recomputation;
21. sealing refusal for producer authenticity claim;
22. digest-covered explicit trust markers;
23. positive source-chain revalidation claim rejection after digest recomputation;
24. sealing refusal for producer source-chain revalidation claim;
25. original report immutability;
26. canonical report-kind and source provenance coverage.

The complete workflow passed on commit `2d896cf23529143db30bceb3063847916ba7cb68`. The run included 50/50 lifecycle replay tests, 26/26 canonical report tests, documentation validation, C++ configure/build, C++ integration, and artifact upload. Subsequent changes were documentation-only and are undergoing fresh structural validation.

## 8. Explicit limitations

A verified digest means only that the supplied payload matches the supplied digest. It does not prove:
- source-chain validity independently of producer claims;
- replay semantics independently of producer claims;
- report author identity or authorization;
- signature validity;
- trusted wall-clock time;
- evidence-document authenticity;
- independent retention or historical existence of the digest.

Production use requires retaining the sealed report and digest through a separately controlled storage or authenticated transparency mechanism. That storage operation is not implemented here.

## 9. Next work

LC-06 acceptance was met on commit `2d896cf23529143db30bceb3063847916ba7cb68`. Subsequent work defines external retention in separate LC-07 components; it does not change the canonicalizer's prohibition on signing or storage. Private signing keys must remain outside this component and outside the repository.
