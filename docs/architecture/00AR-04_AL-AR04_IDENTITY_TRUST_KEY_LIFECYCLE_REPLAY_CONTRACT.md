# Identity Trust Key Lifecycle Replay Contract

**Идентификатор:** AL-AR04-IDV-TR04  
**Версия:** 1.0.0  
**Дата:** 2026-12-18  
**Статус:** PARTIALLY IMPLEMENTED — LC-01–LC-06 IMPLEMENTED AND FULL WORKFLOW VERIFIED ON COMMIT `2d896cf23529143db30bceb3063847916ba7cb68`; LC-07 PACKAGE, RECEIPT AND READ-BACK COMPONENTS IMPLEMENTED; FULL WORKFLOW VERIFIED ON COMMIT `1401744ce9e868477cc96ab36fe91fd512156077`  
**Компонент:** `IdentityTrustKeyLifecycleReplay`  
**Parent specification:** `00AR-04_AL-AR04_IDENTITY_TRUST_KEY_LIFECYCLE_EVENT_REPLAY_SPEC.md`  
**Prerequisites:** TR-01, TR-02, TR-03.

## 1. Purpose and boundary

The component validates and replays lifecycle events only after independently validating the supplied snapshot chain through TR-03. It keeps operational key state separate from compromise evidence.

The current implementation is a deterministic append-order reducer. It is not a trusted timestamp service, key custody system, reviewer authentication system, or historical checkpoint-signature decision engine.

## 2. Public API

`replay(array $signedSnapshots, array $configuredRootAnchors, string $policyVersion = '1.0.0', ?string $expectedGenesisSha256 = null): array`

The method calls TR-03 itself. A caller cannot bypass chain verification by passing a boolean status flag.

Unsupported policy versions are rejected before replay.

## 3. Implemented behavior

### 3.1 Chain prerequisite

- TR-03 validates every root signature, snapshot sequence, predecessor digest, and historical prefix.
- The reducer uses the latest authenticated snapshot as the complete append-only event log.
- Event order is preserved exactly as published; the reducer does not sort events by timestamps.

### 3.2 Registration and operational states

Implemented states:
- `UNREGISTERED`
- `REGISTERED`
- `ACTIVE`
- `SUSPENDED`
- `REVOKED`
- `EXPIRED`
- `REPLACED`

Implemented transitions:
- `KEY_REGISTERED`: UNREGISTERED → REGISTERED;
- `KEY_ACTIVATED`: REGISTERED → ACTIVE;
- `KEY_SUSPENDED`: ACTIVE → SUSPENDED;
- `KEY_REACTIVATED`: SUSPENDED → ACTIVE, superseding the exact latest suspension;
- `KEY_REVOKED`: REGISTERED/ACTIVE/SUSPENDED → REVOKED;
- `KEY_EXPIRED`: ACTIVE/SUSPENDED → EXPIRED;
- `KEY_REPLACED`: ACTIVE/SUSPENDED → REPLACED, with a different already-registered replacement key.

Terminal states reject further operational transitions. A key record without exactly one valid registration event is rejected.

### 3.3 Ordering and causality

- Global `recorded_at` must be nondecreasing by parsed instant.
- Ordinary operational `effective_at` must be nondecreasing per key.
- Timestamps are parsed with explicit timezone and calendar validation.
- Different timezone offsets are compared as instants.
- Supersession references must exist earlier in append order and belong to the same key.
- Reactivation must supersede the exact latest suspension.
- Compromise clearance must supersede the exact unresolved declaration and take effect after it.

Original timestamp strings are preserved. No timestamp is promoted to trusted time.

### 3.4 Compromise overlay

Operational state is not overwritten by compromise declarations.

Implemented compromise declaration fields:
- classification: CONFIRMED / SUSPECTED / POTENTIAL;
- boundary status: KNOWN / BOUNDED / UNKNOWN;
- earliest/latest boundary values according to boundary type;
- explicit retroactivity policy;
- evidence status;
- reviewer reference;
- at least one evidence reference.

UNKNOWN boundaries must have null earliest/latest values and an explicit conservative policy. The reducer does not infer a compromise date.

A second unresolved declaration requires explicit supersession. Clearance requires the exact unresolved declaration, a non-empty clearance basis, and evidence references. Clearance does not reactivate or otherwise change operational state.

Replay status may remain INDETERMINATE when historical compromise evidence is uncertain, even after an administrative clearance event. This preserves the fact that historical uncertainty existed.

### 3.5 Output

The report includes:
- registry/policy identity;
- genesis/head digests and head sequence;
- snapshot/key/event counts;
- operational transition count;
- compromise declaration and unresolved compromise counts;
- per-key immutable identity;
- registration event;
- current operational state;
- ordered operational transitions with exact prior/resulting states;
- compromise history and unresolved declaration;
- explicit timestamp and evidence limitations.

The report states that chain validation succeeded, lifecycle semantics were validated, trusted timestamps were not established, and inputs were not mutated.

## 4. Statuses

- `IDENTITY_TRUST_LIFECYCLE_REPLAY_VERIFIED`
- `IDENTITY_TRUST_LIFECYCLE_REPLAY_INDETERMINATE`
- `IDENTITY_TRUST_LIFECYCLE_REPLAY_REJECTED`

Unknown compromise boundaries, non-confirmed classifications, or unverified/conflicting evidence can cause an indeterminate outcome without converting the signed event history into a malformed chain.

## 5. Diagnostics

Implemented diagnostic family:
- `IDV-LC-001` malformed lifecycle event data;
- `IDV-LC-002` unknown key reference;
- `IDV-LC-003` missing registration;
- `IDV-LC-004` duplicate registration or registration-sequence mismatch;
- `IDV-LC-005` invalid operational transition;
- `IDV-LC-006` recorded-time regression;
- `IDV-LC-007` effective-time regression or invalid temporal ordering;
- `IDV-LC-008` dangling/forward/wrong supersession;
- `IDV-LC-009` cross-key/self supersession;
- `IDV-LC-010` transition after terminal state;
- `IDV-LC-011` malformed replacement event;
- `IDV-LC-012` replacement key not registered;
- `IDV-LC-013` malformed compromise declaration;
- `IDV-LC-014` invalid compromise boundary/policy;
- `IDV-LC-015` duplicate unresolved compromise declaration;
- `IDV-LC-016` invalid compromise clearance;
- `IDV-LC-017` malformed timestamp;
- `IDV-LC-018` unsupported policy version;
- `IDV-LC-019` missing TR-03 authenticated chain.

## 6. Executable test coverage

Test file:
`AGI_php/tests/identity_trust_key_lifecycle_replay.php`.

Current cases cover:
1. registration-only state;
2. valid registration and activation;
3. activation before registration;
4. duplicate registration with a distinct event ID;
5. valid suspension;
6. suspension from REGISTERED rejected;
7. reactivation with exact suspension supersession;
8. incorrect reactivation supersession;
9. revocation;
10. transition after revocation;
11. expiry;
12. expiry before activation;
13. recorded-time regression;
14. effective-time regression;
15. timezone-offset instant comparison;
16. verified confirmed compromise with known boundary;
17. unknown compromise boundary remains indeterminate;
18. invented timestamp on UNKNOWN boundary rejected;
19. duplicate unresolved compromise declaration rejected;
20. compromise clearance closes current overlay without operational reactivation;
21. clearance with wrong reference rejected;
22. replacement by separately registered key;
23. replacement before replacement-key registration rejected;
24. key without registration rejected;
25. forward supersession rejected;
26. cross-key supersession rejected;
27. repeated replay deterministic;
28. input immutability;
29. exact prior-state transition provenance;
30. unsupported policy version rejected.

The full workflow must complete successfully before this contract can be marked CI-verified.

## 7. Deferred implementation

The following TR-04 specification requirements are not yet implemented and MUST remain visible as open work:
- historical compromise assessment for every retroactivity policy combination beyond the implemented KNOWN/BOUNDED/UNKNOWN projection;
- full correction/supersession audit projections and complete replacement-link reciprocity validation;
- complete replacement-link reciprocity validation;
- all forty specification test cases, including bounded compromise boundaries, conflicting evidence, and detailed historical-query behavior;
- independent external retention, report signing, and trusted timestamp evidence.

The component MUST NOT be described as a complete lifecycle governance subsystem until these requirements and the remaining acceptance gates pass.

## 8. LC-05 implementation added

The implementation now includes:
- `operational_intervals` derived from accepted transition history, using half-open `[start, end)` boundaries;
- `stateAt(signedSnapshots, configuredRootAnchors, keyId, claimedTime, registrySequence, ...)`;
- full-chain TR-03 authentication followed by exact snapshot-sequence selection and replay of the selected prefix;
- explicit separation of registry knowledge sequence from publisher-claimed effective time;
- operational source event IDs and source snapshot sequences;
- known compromise declaration IDs with introduction-sequence/effective-time provenance, unresolved compromise projection, boundary-policy assessment, and compromise-history source sequences;
- explicit `claimed_time_is_trusted=false` and limitations.

Specification: `00AR-04_AL-AR04_IDENTITY_TRUST_KEY_HISTORICAL_STATE_QUERY_SPEC.md`.

Executable coverage has been added for pre-registration, REGISTERED, ACTIVE, SUSPENDED, half-open transition boundaries, timezone offsets, invalid dates, unknown sequence/key, known and unknown compromise boundaries, bounded-boundary inclusivity, compromise declarations known before claimed effective time, exact clearance boundaries, repeated-query determinism, input immutability, and a two-snapshot test in which the same claimed time produces different answers at sequence 0 and sequence 1. The lifecycle test suite contains 50 assertions/cases. The base LC-05 workflow completed successfully on commit `c53787560161dfbaa6157c826d7578dcc9749a97`; subsequent query-provenance extensions passed the lifecycle PHP test stage, while the latest complete workflow remains pending.

LC-05 base implementation passed the complete workflow. Later additions of query chain provenance are covered by a successful lifecycle PHP test stage; the latest extended workflow must complete before all post-verification changes are marked fully CI-verified.

## 9. LC-06 canonical report integrity envelope

Added:
- `AGI_php/src/Identity/IdentityTrustLifecycleReportCanonicalizer.php`;
- `AGI_php/tests/identity_trust_lifecycle_report_canonicalizer.php`;
- CI step `Run canonical identity lifecycle report tests`;
- specification `00AR-04_AL-AR04_IDENTITY_TRUST_LIFECYCLE_REPORT_CANONICALIZATION_AND_PROVENANCE_SPEC.md`.

The component seals accepted replay/query reports with a canonical SHA-256 digest and verifies that digest later. It distinguishes digest integrity from author authenticity, signature validity, trusted time, and independent retention. It does not sign, store, or repair reports. The dedicated test stage passed after expansion to 26 assertions/cases, including compromise-history tampering, list-order integrity, private-key absence, and rejection of forged source-chain/authenticity claims. The complete workflow passed on commit `2d896cf23529143db30bceb3063847916ba7cb68`.


## 10. LC-07 deterministic external-retention package and receipt verification

Specifications:
- `00AR-04_AL-AR04_IDENTITY_TRUST_LIFECYCLE_EXTERNAL_RETENTION_AND_RECEIPT_SPEC.md`;
- `00AR-04_AL-AR04_IDENTITY_TRUST_LIFECYCLE_RETENTION_IMPLEMENTATION_CONTRACT.md`.

Added:
- `IdentityTrustLifecycleRetentionPackageBuilder`: validates an LC-06 sealed report, constructs a deterministic manifest, and verifies complete package/report-object/manifest digests;
- `IdentityTrustLifecycleRetentionReceiptVerifier`: verifies a provider's Ed25519 detached signature and binds the receipt to the exact canonical package, report, manifest and retention policy;
- `AGI_php/tests/identity_trust_lifecycle_retention.php`;
- CI step `Run identity trust lifecycle retention package and receipt tests`.

The receipt success status establishes signature validity under caller-supplied provider trust and exact package bindings only. It explicitly does not establish trusted time, actual retention enforcement, or future object retrieval. LC-07's 24-case suite and full workflow passed on commit `1401744ce9e868477cc96ab36fe91fd512156077`.


## 11. LC-07 read-back content verification

Added `IdentityTrustLifecycleRetentionReadBackVerifier` to compare an already retrieved package with the exact package bound by a verified provider receipt. It validates both package objects, verifies the receipt, and compares canonical SHA-256 digests.

The component does not perform network retrieval or authenticate the transport. It reports content equality at the time of verification only; future availability, trusted retrieval time, retention enforcement and legal compliance remain unverified.

Implementation:
`AGI_php/src/Identity/IdentityTrustLifecycleRetentionReadBackVerifier.php`.

Dedicated tests contain 24 assertions/cases. The full workflow passed on commit `1401744ce9e868477cc96ab36fe91fd512156077`, including documentation validation, C++ build/integration and artifact upload.


## 12. LC-08 external storage transport coordination

Specification:
`00AR-04_AL-AR04_IDENTITY_TRUST_LIFECYCLE_EXTERNAL_STORAGE_TRANSPORT_SPEC.md`.

Implementation contract:
`00AR-04_AL-AR04_IDENTITY_TRUST_LIFECYCLE_TRANSPORT_IMPLEMENTATION_CONTRACT.md`.

Added:
- `IdentityTrustLifecycleRetentionStorageAdapterInterface`: provider-neutral `putPackage` and `getPackage` boundary;
- `IdentityTrustLifecycleRetentionTransportCoordinator`: package validation, deterministic content-derived idempotency key, one-shot submission, signed receipt verification, receipt-gated retrieval, and LC-07 read-back verification;
- 9 additional transport cases in the shared retention test suite;
- dedicated CI step `Run identity trust lifecycle retention transport tests`.

The transport coordinator intentionally performs no automatic retries and stores no operation state. Concrete provider transport, credentials, TLS/endpoint verification, provider-side durable idempotency, and real-provider integration are not implemented. In-memory adapter tests validate orchestration only.

The combined retention suite contains 33 assertions/cases. The code/test workflow for commit `8e9fdfc2f1e43918ef673b80a14c38eaa3d34089` reported both retention test steps successful; final workflow completion and the later documentation-only commits require their own verification.
