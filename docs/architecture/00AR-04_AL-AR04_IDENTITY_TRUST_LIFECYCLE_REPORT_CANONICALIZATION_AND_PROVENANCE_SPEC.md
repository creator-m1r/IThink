# Identity Trust Lifecycle Report Canonicalization and Provenance Specification

**Идентификатор:** AL-AR04-IDV-TR05-LC06  
**Версия:** 1.0.0  
**Дата:** 2026-12-18  
**Статус:** IMPLEMENTED; 26/26 TESTS AND FULL WORKFLOW VERIFIED ON COMMIT `2d896cf23529143db30bceb3063847916ba7cb68`; LATER LC-07 WORK IS SEPARATE  
**Component:** `IdentityTrustLifecycleReportCanonicalizer`  
**Prerequisites:** TR-01 through TR-04; LC-05 historical state query.

## 1. Purpose

LC-06 defines a deterministic integrity envelope for lifecycle replay reports and historical key-state query reports.

A replay or query result is useful only if later reviewers can establish:
- which report content was produced;
- which exact content its digest covers;
- whether the content changed after the digest was created;
- which authenticated registry identity and snapshot digest the report references;
- which source event identifiers and snapshot sequences support the reported conclusion;
- which claims remain untrusted or indeterminate.

The canonicalizer creates a reproducible SHA-256 digest over a structured report. It does not sign the report, authenticate its author, establish trusted time, or store it independently.

## 2. Scope

Supported report kinds:
- `LIFECYCLE_REPLAY`: a successful or indeterminate TR-04 replay with authenticated chain and validated lifecycle semantics;
- `HISTORICAL_KEY_STATE_QUERY`: a resolved or indeterminate LC-05 query with authenticated chain, selected snapshot sequence, key ID, claimed time, operational state, and explicit untrusted-time marker.

Rejected, incomplete, unauthenticated, or semantically invalid reports MUST NOT be sealed as successful audit results by this component.

The component does not rewrite the original report in place. It does not rerun TR-03 or TR-04: `chain_verified` and `lifecycle_semantics_verified` are producer-declared fields, not independently established by this canonicalizer.

## 3. Public API

```php
seal(array $report): array
verify(array $sealedReport): array
```

### 3.1 seal

1. Reject pre-existing envelope fields: `report_format_version`, `report_kind`, or `report_sha256`.
2. Classify the report using its status and required provenance fields.
3. Accept only the supported successful/indeterminate report classes.
4. Copy the report.
5. Add `report_format_version = 1`.
6. Add the derived `report_kind`.
7. Canonicalize the complete payload without `report_sha256`.
8. Compute lowercase SHA-256 over canonical UTF-8 JSON.
9. Return the sealed report and explicit limitations.

### 3.2 verify

1. Validate envelope version and digest syntax.
2. Reclassify the payload after excluding envelope fields.
3. Require the declared report kind to match the report status and required fields.
4. Recompute the canonical payload digest.
5. Compare using constant-time `hash_equals`.
6. Return digest-integrity status separately from authenticity, timestamp, and retention statuses.

## 4. Canonical JSON rules

Canonicalization reuses `IdentityTrustRegistrySnapshotCodec::canonicalJson`:
- UTF-8 JSON;
- recursively sorted object keys using bytewise string ordering;
- list order preserved;
- Unicode and slashes left unescaped;
- JSON encoding errors fail closed;
- no floating-point normalization beyond PHP JSON encoding behavior;
- no removal of fields, whitespace-insensitive semantic rewriting, or automatic data repair.

The digest is:

`report_sha256 = SHA256(canonical_json(report_payload_without_report_sha256))`

The envelope's `report_format_version` and `report_kind` are inside the digest-covered payload. The `report_sha256` field itself is excluded to avoid a self-reference.

## 5. Report provenance requirements

### 5.1 Lifecycle replay report

The canonicalizer requires:
- accepted replay status (VERIFIED or INDETERMINATE);
- `registry_id`;
- `policy_id`;
- `genesis_sha256`;
- `head_sha256`;
- `head_sequence`;
- key report map;
- `chain_verified = true`;
- `lifecycle_semantics_verified = true`.

The digest covers all replay fields, including transition histories, operational intervals, compromise history, evidence references, limitations, and diagnostics.

### 5.2 Historical query report

The canonicalizer requires:
- accepted query status (RESOLVED or INDETERMINATE);
- `registry_id`;
- `policy_id`;
- `genesis_sha256`;
- `selected_snapshot_sequence`;
- `selected_snapshot_sha256`;
- `key_id`;
- `claimed_time`;
- `claimed_time_is_trusted = false`;
- operational state;
- `chain_verified = true`.

The digest covers the operational interval, source event IDs, known compromise declarations and their introduction sequences, compromise history source sequences, policy assessment, knowledge-boundary metadata, and limitations.

### 5.3 Provenance interpretation

A report digest binds the exact report bytes under the canonicalization rules. It does not independently prove that:
- the root trust anchor was correctly bootstrapped;
- all relevant registry snapshots were supplied;
- source evidence documents are authentic;
- a publisher-claimed timestamp is accurate;
- the report author is authorized;
- the digest was retained before a later modification.

These claims require independent controls.

## 6. Result statuses and fields

Seal success:
- `IDENTITY_TRUST_LIFECYCLE_REPORT_SEALED`;
- digest-covered explicit markers: `report_signature_status = NOT_SIGNED`, `report_authenticity_verified = false`, `source_chain_reverified = false`, `trusted_timestamp_verified = false`, `independent_retention_verified = false`;
- `report_kind`;
- `report_sha256`;
- `sealed_report`;
- `digest_algorithm = SHA-256`;
- `signature_status = NOT_SIGNED`;
- `trusted_timestamp_verified = false`;
- `independent_retention_required = true`;
- `input_mutated = false`.

Verification success:
- `IDENTITY_TRUST_LIFECYCLE_REPORT_DIGEST_VERIFIED`;
- `canonical_payload_integrity_verified = true`;
- `report_authenticity_verified = false`;
- `trusted_timestamp_verified = false`;
- `independent_retention_verified = false`;
- `input_mutated = false`.

Digest verification MUST NOT be labeled signature verification, authenticity verification, trusted timestamp verification, or proof of independent retention.

## 7. Diagnostics

- `IDV-LR-001`: malformed envelope, unsupported format, pre-existing envelope fields, or canonical encoding failure.
- `IDV-LR-002`: unsupported report class, incomplete provenance, rejected report, or report-kind mismatch.
- `IDV-LR-003`: canonical payload digest mismatch.

All failures are fail-closed. No attempt is made to repair, normalize, or re-seal tampered input automatically.

## 8. Required tests

The executable suite MUST cover:
1. valid lifecycle replay report sealing;
2. valid historical query report sealing;
3. successful digest verification for both report kinds;
4. deterministic repeated sealing;
5. associative object key-order independence;
6. list-order preservation;
7. operational-state tampering detection;
8. compromise-history tampering detection;
9. digest substitution detection;
10. malformed digest rejection;
11. unsupported envelope version rejection;
12. report-kind mismatch rejection;
13. incomplete replay report rejection;
14. rejected replay report rejection;
15. already-sealed input rejection;
16. original report immutability;
17. absence of private-key material in output;
18. explicit non-claims for authenticity, trusted time, and independent retention;
19. compromise-history tampering detection;
20. list-order preservation and tampering detection;
21. report-kind and payload provenance coverage for both report classes;
22. positive authenticity claims rejected even if a caller recomputes the payload digest;
23. sealing refuses reports that already assert authenticity;
24. digest-covered explicit unsigned/untrusted/non-retained markers.

Fixtures MUST use ephemeral cryptographic keys. Private keys MUST NOT be persisted or logged.

## 9. External retention and future signature layer

The canonicalizer returns a sealed report but performs no external write. A caller MUST retain both:
- the complete sealed report;
- its digest in an independently controlled location or authenticated transparency mechanism.

Keeping the report and digest only beside each other in the same mutable database does not establish independent retention.

A future signature envelope MUST be a separate layer with:
- explicit signer identity and purpose;
- an independently trusted signing key;
- key lifecycle and historical validity policy;
- canonical signature input;
- revocation/compromise interpretation;
- key rotation and algorithm migration rules.

The canonicalizer MUST NOT acquire private keys or become a signing component.

## 10. Acceptance boundary

LC-06 implementation acceptance was met on commit `2d896cf23529143db30bceb3063847916ba7cb68`. Any later modifications require their own CI evidence. The LC-06 implementation acceptance criteria were:
- both supported report types seal and verify deterministically;
- tampering is detected;
- malformed/incomplete reports fail closed;
- CI runs the dedicated test suite;
- the full repository workflow passes;
- documentation accurately distinguishes digest integrity from authenticity and retention.

The component is an integrity primitive, not a complete audit-storage service. LC-07 defines a separate package-and-receipt boundary in `00AR-04_AL-AR04_IDENTITY_TRUST_LIFECYCLE_EXTERNAL_RETENTION_AND_RECEIPT_SPEC.md`.
