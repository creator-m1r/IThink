# AL-AR04 — External Trust Registry, Key Lifecycle, and Historical Signature Validation Specification

**Идентификатор:** AL-AR04-IDV-TRUST-001  
**Версия:** 1.0.0  
**Дата:** 2026-12-18  
**Статус:** PARTIALLY IMPLEMENTED — TR-01–TR-03 VERIFIED; TR-04 LC-01–LC-06 VERIFIED ON COMMIT `2d896cf23529143db30bceb3063847916ba7cb68`; LC-07 PACKAGE, RECEIPT AND READ-BACK COMPONENTS VERIFIED ON COMMIT `1401744ce9e868477cc96ab36fe91fd512156077`  
**Область:** Identity checkpoint signatures, trust anchors, public-key lifecycle, historical validation  
**Нормативное правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`

---

## 1. Назначение

This specification defines an authenticated, versioned, externally retained trust registry for public keys used to verify IThink identity-ledger checkpoints.

The existing `IdentityCheckpointSignatureVerifier` verifies a checkpoint signature against a caller-supplied array of trusted keys. It correctly verifies the cryptographic relationship between signed bytes and a supplied Ed25519 public key, but it does not authenticate the origin, integrity, completeness, freshness, or historical validity of the supplied key registry.

This specification closes that governance gap without merging trust-registry validation into checkpoint signature verification.

The design separates five questions that MUST remain independently observable:

1. **Registry authenticity:** was this registry snapshot signed by a configured trust anchor?
2. **Registry continuity:** does this snapshot extend the previously accepted snapshot under the configured sequence and predecessor rules?
3. **Key authorization:** was this exact public key authorized for the checkpoint-signing purpose at the relevant historical time?
4. **Checkpoint signature validity:** does the detached signature verify over the exact canonical checkpoint payload?
5. **Ledger-state consistency:** does the authenticated checkpoint agree with the independently loaded SQL ledger state?

A positive answer to one question MUST NOT be substituted for a positive answer to another.

## 2. Scope and non-goals

### 2.1 In scope

- Canonical serialization of trust-registry snapshots.
- Authentication of snapshots by an independently configured root trust anchor.
- Stable key identifiers bound to exact public-key bytes and algorithm.
- Append-only key lifecycle events.
- Explicit activation, suspension, revocation, expiry, replacement, and compromise declarations.
- Snapshot sequence and predecessor continuity.
- Historical validation of checkpoint signatures.
- Key rotation without rewriting previously published checkpoints.
- Audit evidence for trust-registry changes.
- Deterministic failure diagnostics.
- Offline operation without a network dependency.

### 2.2 Explicit non-goals

This specification does not implement or claim:

- A certificate authority or public Web PKI.
- Automatic discovery of trusted keys.
- Automatic trust in keys because they are present in a repository.
- A trusted timestamp authority.
- Proof that a signing machine's clock was correct.
- Proof that a private key was never copied or compromised.
- Secure hardware custody, HSM integration, or operating-system key protection.
- A public transparency log or gossip protocol.
- Consensus among independent organizations.
- Automatic acceptance of a checkpoint after a key compromise.
- Automatic repair of a ledger or trust registry.
- Authorization of human reviewers to make identity decisions.
- Replacement of the SQL ledger integrity monitor.

## 3. Security and trust boundaries

### 3.1 Root trust anchor

A root trust anchor is the public key (or explicitly configured set of public keys and threshold policy) used to authenticate trust-registry snapshots.

The root trust anchor MUST be provisioned independently of the trust-registry snapshot being verified. It MUST NOT be accepted merely because the snapshot itself declares it trusted.

Permitted bootstrap mechanisms include:
- an administrator-controlled local configuration distributed through a separately authenticated deployment channel;
- a physically transferred and independently verified public-key fingerprint;
- a separately governed offline root-key ceremony whose resulting public-key fingerprint is recorded in deployment configuration.

The initial implementation SHOULD support one Ed25519 root key and MUST keep the interface extensible to an explicit threshold policy. It MUST NOT silently interpret an array of several root keys as a threshold.

The trust anchor configuration MUST include:
- exact root key identifier;
- algorithm identifier;
- raw public key bytes in strict Base64 representation;
- expected key length;
- configuration version;
- operator-controlled provenance reference;
- optional activation and retirement metadata.

The root public key is not secret. The root private key MUST never be stored in this repository, in the application database, in CI logs, or in a runtime trust-registry file.

### 3.2 Separate failure domains

The trust-registry snapshot and its external retained copy MUST NOT rely exclusively on the same SQL database that stores the identity decision ledger.

At least one independently controlled retention location is required for production use. A second location with separate administrative credentials is strongly recommended.

A registry file committed to the same Git repository as the application is useful for version control, but by itself it is not an independent trust anchor or an independent retention domain.

### 3.3 Trust is configuration, not inference

The verifier MUST NOT:
- trust a public key because its key ID looks familiar;
- trust a key because a signature verifies under it;
- trust a registry because its JSON parses;
- trust a snapshot because its digest is internally consistent;
- trust a root key supplied by the same unauthenticated snapshot;
- infer an activation date from the first observed signature;
- infer revocation time from the time at which the verifier happens to run.

## 4. Canonical data model

### 4.1 Trust registry snapshot payload

Snapshot format version 1 uses the following logical fields:

| Field | Type | Requirement | Meaning |
|---|---|---|---|
| `registry_format_version` | integer | required, exactly 1 | Snapshot schema version |
| `registry_id` | string | required | Stable trust-domain identifier |
| `sequence` | integer | required, >= 0 | Monotonic snapshot sequence |
| `previous_snapshot_sha256` | string/null | required | Previous accepted snapshot digest; null only for genesis |
| `created_at` | string | required | Explicit-timezone ISO-8601 claim by publisher |
| `policy_id` | string | required | Stable policy namespace |
| `keys` | array | required | Key identities and immutable key material |
| `events` | array | required | Append-only lifecycle events |
| `registry_payload_sha256` | string | required | Digest of canonical payload excluding this digest field |

The signature envelope is stored separately from the payload and MUST include:
- `signature_format_version = 1`;
- `algorithm = Ed25519`;
- `root_key_id`;
- `signature_base64`.

The root signature covers canonical JSON of the complete payload including `registry_payload_sha256`, but excluding the signature envelope. The digest covers canonical JSON of the payload excluding `registry_payload_sha256`.

The digest provides deterministic content identification. The root signature authenticates the payload under the configured root key. Neither alone establishes trusted wall-clock time.

### 4.2 Key identity record

Each key identity record MUST contain:
- `key_id`: stable, non-empty identifier unique within `registry_id`;
- `algorithm`: exact supported algorithm identifier;
- `public_key_base64`: strict Base64 of raw public-key bytes;
- `public_key_sha256`: SHA-256 of decoded public-key bytes;
- `purpose`: explicit allowlisted purpose, initially `IDENTITY_CHECKPOINT_SIGNING`;
- `introduced_in_sequence`: sequence where the key first appears.

Key material is immutable for a given key ID. A different public key MUST receive a different key ID, even if an operator wishes to reuse a human-readable label.

A repeated key ID with different algorithm or public-key bytes is a hard registry error, not a key update.

### 4.3 Lifecycle event record

Lifecycle events are append-only and MUST NOT be overwritten. Each event MUST contain:
- `event_id`: stable unique identifier;
- `key_id`: exact key identity;
- `event_type`: allowlisted event type;
- `effective_at`: claimed effective time with explicit timezone;
- `recorded_at`: publisher's claimed recording time with explicit timezone;
- `reason_code`: allowlisted machine-readable reason;
- `evidence_refs`: one or more references, or an explicit policy-approved empty list for non-security administrative events;
- `supersedes_event_id`: nullable exact event identifier;
- `introduced_in_sequence`: registry sequence.

Initial event vocabulary:
- `KEY_REGISTERED`
- `KEY_ACTIVATED`
- `KEY_SUSPENDED`
- `KEY_REACTIVATED`
- `KEY_REVOKED`
- `KEY_EXPIRED`
- `KEY_REPLACED`
- `KEY_COMPROMISE_DECLARED`
- `KEY_COMPROMISE_CLEARED`

An event MUST NOT be deleted to reverse its effect. A correction is represented by a new event that references the prior event and explains the correction. The event reducer MUST preserve both the original claim and the correction history.

## 5. Lifecycle semantics

### 5.1 Registration is not activation

A `KEY_REGISTERED` event makes key material known to the registry. It does not authorize signatures.

A key becomes eligible for checkpoint-signing verification only after an explicit `KEY_ACTIVATED` event and only within its permitted validity interval.

### 5.2 Suspension and reactivation

Suspension temporarily disables new verification acceptance under the current policy. Reactivation MUST be an explicit later event and MUST NOT erase the suspension interval.

A reactivation event MUST identify the suspension event it supersedes or resolves. It MUST NOT retroactively make signatures during the suspended interval valid.

### 5.3 Revocation

Revocation terminates authorization according to the policy and effective time stated in the event.

A normal administrative revocation does not automatically prove that signatures created before the revocation were invalid. Historical verification may accept a signature that was validly produced during an authenticated activation interval, subject to the evidence limitations in Section 7.

### 5.4 Compromise declaration

A compromise declaration is distinct from ordinary revocation.

It MUST carry:
- a compromise classification;
- the earliest known or suspected compromise time, if known;
- an explicit confidence/evidence status;
- whether the compromise time is known, bounded, or unknown;
- an explicit retroactivity policy decision;
- evidence references and reviewer identity.

A compromise declaration MAY invalidate signatures from a specified time onward. If the compromise time is unknown, the policy MUST NOT invent one. It MUST classify the affected historical interval as indeterminate or apply a separately approved conservative policy.

A later `KEY_COMPROMISE_CLEARED` event does not automatically restore trust in the old private key. Reactivation requires a separate explicit authorization event and a documented reason.

### 5.5 Expiry

Expiry is a policy boundary, not proof of compromise. A signature claimed outside the key validity interval is not accepted as historically authorized unless a separately versioned policy explicitly allows a narrowly defined archival exception.

### 5.6 Replacement

Replacement links an old key identity to a new key identity. It does not transfer the old key's identity, validity period, compromise history, or signatures to the new key.

## 6. Snapshot chain and continuity validation

### 6.1 Genesis snapshot

The genesis snapshot has:
- `sequence = 0`;
- `previous_snapshot_sha256 = null`;
- a configured `registry_id`;
- a valid root signature.

The genesis digest MUST be recorded outside the registry storage domain as part of bootstrap.

### 6.2 Subsequent snapshots

For every snapshot after genesis:
- sequence MUST equal the previously accepted sequence plus one;
- `previous_snapshot_sha256` MUST equal the digest of the previously accepted snapshot;
- `registry_id` and `policy_id` MUST remain consistent unless an explicit migration protocol is executed;
- all previous key identities MUST remain present with identical immutable key material;
- all previous lifecycle events MUST remain present byte-for-byte at the canonical event-object level;
- new keys and events MAY be appended;
- removal or mutation of historical entries MUST fail validation.

The verifier MUST NOT accept a sequence jump merely because the new snapshot has a valid root signature. A separately specified recovery ceremony is required for a lost or intentionally skipped snapshot.

### 6.3 Fork detection

Two different snapshots with the same registry ID and sequence but different payload digests constitute a fork.

The verifier MUST report a fork and MUST NOT select the snapshot with the later local file timestamp, higher file size, or more keys.

Fork resolution requires an explicit governance decision and an independently retained evidence record. It MUST NOT be automated by lexicographic digest ordering.

## 7. Historical checkpoint signature evaluation

### 7.1 Required evidence

A historical verification request MUST provide:
- checkpoint payload;
- checkpoint signature envelope;
- authenticated trust-registry snapshot or verified snapshot chain;
- configured root trust anchor;
- a declared evaluation policy version;
- an explicit claimed signing time, if available, together with its provenance classification.

The checkpoint's own `captured_at` field is signed data, but it is still a publisher claim. It is not a trusted timestamp.

### 7.2 Verification outcomes

The evaluator MUST return separate booleans and status fields for:
- registry root signature validity;
- registry chain continuity;
- key identity integrity;
- key authorization at claimed signing time;
- checkpoint payload digest validity;
- checkpoint Ed25519 signature validity;
- timestamp assurance level;
- historical policy result.

Suggested final statuses:
- `CHECKPOINT_SIGNATURE_HISTORICALLY_ACCEPTED`
- `CHECKPOINT_SIGNATURE_CURRENTLY_ACCEPTED_ONLY`
- `CHECKPOINT_SIGNATURE_REJECTED`
- `CHECKPOINT_SIGNATURE_HISTORICALLY_INDETERMINATE`
- `TRUST_REGISTRY_INVALID`
- `TRUST_REGISTRY_CHAIN_GAP`
- `TRUST_REGISTRY_FORK_DETECTED`

A signature MUST NOT receive `HISTORICALLY_ACCEPTED` solely because the key is currently ACTIVE.

### 7.3 Time assurance classes

The implementation MUST distinguish:
- `SIGNED_PUBLISHER_CLAIM`: timestamp is inside the signed checkpoint only;
- `EXTERNALLY_WITNESSED_TIME`: an independent witness or trusted timestamp service has authenticated the time claim;
- `NO_SIGNING_TIME_EVIDENCE`: no usable time evidence exists.

Version 1 does not implement a trusted timestamp authority. Therefore, without independent time evidence, a historically accepted result MUST carry an explicit limitation and SHOULD be classified as indeterminate where key lifecycle events make time material.

### 7.4 Revocation interpretation

The evaluator MUST distinguish:
1. revocation effective after the claimed signing time;
2. revocation effective before the claimed signing time;
3. compromise with a known effective boundary;
4. compromise with an unknown boundary;
5. suspension interval containing the claimed signing time;
6. missing or contradictory lifecycle evidence.

A post-signing administrative revocation does not by itself invalidate an earlier signature. A compromise declaration may require retroactive invalidation according to its explicitly approved scope. Unknown compromise time MUST yield indeterminate status unless a documented conservative policy dictates rejection.

The system MUST retain the policy version used for each historical evaluation so a later policy change does not silently rewrite old audit conclusions.

## 8. Key rotation procedure

A conforming rotation MUST be executed as a sequence of auditable operations:

1. Generate the new Ed25519 keypair outside the application repository and outside CI.
2. Keep the private key in an operator-controlled secret-management boundary.
3. Assign a new immutable key ID.
4. Register the new public key with a `KEY_REGISTERED` event.
5. Verify the public-key fingerprint through an independent channel.
6. Publish a root-signed registry snapshot containing the registration.
7. Activate the new key through a separate `KEY_ACTIVATED` event and a later authenticated snapshot.
8. Produce a test checkpoint and verify it through the complete root-to-key chain.
9. Switch the checkpoint publisher to the new key only after verification succeeds.
10. Retain the old key and its lifecycle history for historical verification.
11. Revoke or expire the old key only through a new lifecycle event.
12. Preserve all snapshots, signatures, fingerprints, and operator evidence in independent retention.

The application MUST NOT generate production private keys during normal startup or CI. Ephemeral test keys are permitted only in isolated tests and MUST NOT be exported or persisted.

## 9. Canonicalization and cryptographic requirements

The canonical JSON profile MUST match the profile already used by the checkpoint verifier:
- UTF-8;
- recursively sorted associative object keys using bytewise string ordering;
- list order preserved;
- Unicode and slashes unescaped;
- no insignificant whitespace;
- JSON encoding errors fail closed.

Strict Base64 decoding MUST be used. Decoded Ed25519 public keys MUST have exactly the sodium-defined public-key length. Signatures MUST have exactly the sodium-defined detached-signature length.

SHA-256 digests MUST be lowercase hexadecimal strings of exactly 64 characters.

The implementation MUST compare digests with constant-time comparison where a secret-dependent or attacker-controlled equality check is involved. Public-key fingerprints and public digests are not secret, but consistent constant-time comparison is acceptable.

No custom cryptographic primitive or home-grown signature scheme is permitted.

## 10. Required validation algorithm

The trust-registry verifier MUST execute checks in the following order:

1. Validate input container types and required fields.
2. Validate registry format version and registry identifier syntax.
3. Canonicalize payload and validate payload digest.
4. Validate signature envelope syntax and supported algorithm.
5. Resolve exact root key ID only from independently configured root anchors.
6. Validate root public-key encoding and length.
7. Verify root signature over the canonical complete payload.
8. Validate snapshot sequence and predecessor digest against the previously accepted snapshot or configured genesis anchor.
9. Validate immutable key identity records and key fingerprints.
10. Validate event uniqueness, event references, sequence provenance, and timestamp syntax.
11. Replay lifecycle events deterministically under the requested policy version.
12. Produce a structured report with separate results for every check.
13. Return failure or indeterminate status without mutating registry data.

A failure at an earlier stage MUST NOT be hidden by later successful checks.

## 11. Error and diagnostic vocabulary

The initial implementation SHOULD reserve the following diagnostic identifiers:

- `IDV-TR-001`: malformed snapshot or missing required field;
- `IDV-TR-002`: unsupported registry format version;
- `IDV-TR-003`: invalid payload digest;
- `IDV-TR-004`: malformed or unsupported root signature envelope;
- `IDV-TR-005`: unknown or malformed configured root anchor;
- `IDV-TR-006`: invalid root signature;
- `IDV-TR-007`: registry sequence gap or rollback;
- `IDV-TR-008`: previous snapshot digest mismatch;
- `IDV-TR-009`: same-sequence registry fork;
- `IDV-TR-010`: immutable key identity changed;
- `IDV-TR-011`: duplicate key or event identifier;
- `IDV-TR-012`: malformed lifecycle event;
- `IDV-TR-013`: invalid lifecycle transition;
- `IDV-TR-014`: key not authorized for requested purpose;
- `IDV-TR-015`: signature time outside authorization interval;
- `IDV-TR-016`: compromise boundary unknown or contradictory;
- `IDV-TR-017`: historical evidence insufficient;
- `IDV-TR-018`: unsupported policy version;
- `IDV-TR-019`: registry chain is incomplete;
- `IDV-TR-020`: registry storage or external evidence unavailable.

Diagnostics MUST include severity, stable code, human-readable explanation, and relevant key/event/snapshot identifiers where available. They MUST NOT include private key material, secret configuration, or full credential-bearing paths.

## 12. Persistence and audit evidence

The trust registry SHOULD be stored as immutable signed snapshot files rather than as a mutable table whose current row overwrites prior key state.

A local SQL index MAY accelerate lookup, but the signed snapshot chain remains the evidence authority. Any index MUST be rebuildable from retained snapshots and MUST NOT be treated as an independent trust source.

Every accepted registry update SHOULD produce an audit record containing:
- previous snapshot digest;
- new snapshot digest;
- sequence;
- root key ID;
- operator identity reference;
- change reason;
- evidence references;
- validation report digest;
- external retention references.

The audit record itself SHOULD be externally retained. A registry update MUST fail closed if the previous snapshot cannot be retrieved and validated, unless a separately approved recovery procedure is invoked.

## 13. Required tests

The implementation MUST include deterministic tests for at least:

1. valid root-signed genesis snapshot;
2. invalid root signature;
3. unknown root key ID;
4. malformed root public key;
5. malformed Base64;
6. invalid payload digest;
7. unsupported snapshot version;
8. valid sequence-1 extension of genesis;
9. sequence rollback;
10. sequence gap;
11. wrong predecessor digest;
12. same-sequence fork;
13. removal of a historical key;
14. mutation of historical public-key bytes under the same key ID;
15. mutation or removal of a historical lifecycle event;
16. duplicate key ID;
17. duplicate event ID;
18. registration without activation;
19. activation followed by suspension;
20. reactivation without a valid prior suspension reference;
21. revocation after a claimed signing time;
22. revocation before a claimed signing time;
23. compromise with a known boundary;
24. compromise with an unknown boundary;
25. expiry boundary;
26. replacement without key identity transfer;
27. unsupported purpose;
28. malformed timestamps and impossible calendar dates;
29. canonical JSON key-order invariance;
30. list-order sensitivity;
31. proof that validation does not mutate input;
32. proof that no private key is read or persisted;
33. replay of the same snapshot chain produces identical output;
34. policy-version changes do not rewrite stored historical reports.

Tests MUST use ephemeral keypairs generated in memory. Production private keys MUST NOT appear in fixtures, source files, snapshots, repository history, or CI artifacts.

## 14. Operational acceptance gates

The feature MUST NOT be described as production-ready until all of the following are true:

- Root trust anchor bootstrap is documented and exercised.
- Trust registry snapshots are retained outside the SQL ledger failure domain.
- Snapshot chain verification is implemented and tested.
- Key lifecycle event replay is deterministic and tested.
- Historical signature policy is implemented and tested.
- Key compromise semantics are reviewed by the system owner.
- Key rotation is exercised end-to-end.
- Private-key handling is documented for the deployment environment.
- CI tests pass on the supported PHP runtime.
- An independent restore test verifies retained snapshots.
- Operational recovery and fork-resolution procedures are documented.

A green unit-test suite is necessary but does not prove correct production key custody or independent retention.

## 15. Relationship to existing IThink components

- `IdentityCheckpointSignatureVerifier` remains responsible for checkpoint digest and Ed25519 signature verification against a supplied public key.
- The new trust-registry verifier is responsible for authenticating registry snapshots and validating snapshot continuity.
- The historical authorization evaluator is responsible for determining whether a key was authorized under a specific policy at a claimed time.
- `IdentityLedgerIntegrityMonitor` remains responsible for comparing authenticated checkpoint values with reconstructed SQL ledger state.
- `IdentityDecisionLedgerSqlStore` remains responsible for durable ledger persistence and fail-closed reconstruction.
- `IdentityDecisionLedger` remains the domain authority for decision-record semantics.

These components MUST expose separate reports. A future composition service MAY aggregate their outputs, but it MUST preserve every component status and MUST return an overall verified status only when all required gates pass.

## 16. Implementation sequence

Implementation is divided into independently testable increments:

**TR-01 — Canonical snapshot codec**
- strict schema validation;
- canonical digest calculation;
- deterministic serialization;
- malformed-input rejection.

**TR-02 — Root-signed snapshot verifier**
- externally configured root anchor;
- Ed25519 signature verification;
- no root-key discovery from the snapshot.

**TR-03 — Snapshot chain validator**
- genesis anchor;
- sequence and predecessor checks;
- fork, rollback, gap, and historical-prefix detection.

**TR-04 — Key lifecycle event validator**
- immutable key identity;
- event uniqueness;
- transition validation;
- deterministic event replay.

**TR-05 — Historical checkpoint authorization**
- purpose scoping;
- activation intervals;
- suspension/revocation/expiry;
- compromise and indeterminate outcomes;
- explicit policy version.

**TR-06 — External retention and recovery**
- export/import;
- independent backup verification;
- missing-snapshot and fork reports;
- no automatic repair.

Each increment MUST include a contract, implementation, executable tests, and CI integration before the next increment is marked implemented.

## 17. Current implementation boundary

As of this specification:
- Ed25519 checkpoint signature verification exists.
- The checkpoint verifier accepts a caller-supplied key array and checks `status = ACTIVE`.
- TR-01 canonical trust-registry payload codec and structural validator are implemented in `IdentityTrustRegistrySnapshotCodec` with a dedicated deterministic test file and CI step.
- TR-02 root signature verification is implemented in `IdentityTrustRegistryRootSignatureVerifier`; it accepts root anchors only as caller-supplied configuration, verifies the canonical sealed payload using Ed25519, and has dedicated negative and positive tests in CI.
- TR-03 ordered snapshot-chain validation is implemented in `IdentityTrustRegistrySnapshotChainValidator`; it verifies every root signature, contiguous sequence numbers, predecessor links, stable registry/policy identifiers, and append-only historical key/event prefixes.
- Checkpoint digest and detached signature are independently checked.
- The verifier explicitly reports that trust-registry source authenticity is not verified.
- Key lifecycle transition replay, historical checkpoint-key authorization, root-key bootstrap procedure, and external retention/recovery are not implemented. TR-02 verifies signatures against independently supplied root-anchor configuration; it does not prove that deployment bootstrapped that configuration correctly.
- No production root or checkpoint private key is stored in the repository.

This document is a design contract, not evidence that the trust registry has been implemented. AL-AR04 identity governance remains incomplete until the implementation and acceptance gates above are independently verified.


## 18. TR-01 implementation evidence — canonical snapshot codec

**Implementation status:** implemented locally in the repository; CI verification is pending for the commit that introduced the codec.

Files:
- `AGI_php/src/Identity/IdentityTrustRegistrySnapshotCodec.php`
- `AGI_php/tests/identity_trust_registry_snapshot_codec.php`
- CI step: `Run identity trust registry snapshot codec tests`

Implemented operations:
- `sealPayload(array $payload)`: calculates the canonical SHA-256 digest for a payload that does not already contain `registry_payload_sha256`, validates the resulting payload, and returns a new payload without mutating the caller's input.
- `validatePayload(array $payload)`: validates required top-level fields, version, registry and policy identifiers, genesis/predecessor shape, strict timestamp syntax, key records, Ed25519 public-key encoding and fingerprint, event records, event/key references, uniqueness of key/event identifiers, and payload digest.
- `canonicalJson(array $payload)`: recursively sorts associative keys, preserves list order, emits UTF-8 Unicode and slashes without escaping, omits insignificant whitespace, and fails on JSON encoding errors.

The codec reports `root_signature_verified = false` and `snapshot_chain_verified = false` on successful structural validation. This is intentional: TR-01 does not authenticate a root signature or establish chain continuity.

Dedicated tests cover valid genesis sealing, digest validation, associative key-order invariance, list-order sensitivity, missing fields, unsupported versions, impossible calendar dates, predecessor shape, key fingerprint mismatch, public-key length, duplicate identifiers, unknown key references, unknown event types, post-seal mutation, input immutability, invalid digest, and a structurally valid later-sequence payload.

Not implemented by TR-01:
- root-key bootstrap or signature verification;
- snapshot chain continuity, rollback, gap, or fork detection;
- immutable historical prefix comparison between snapshots;
- lifecycle transition semantics or deterministic historical event replay;
- checkpoint authorization at a historical time;
- key compromise policy;
- external retention or recovery.

TR-01 MUST NOT be described as a complete trust registry. The next increment is TR-02: root-signed snapshot verification against an independently configured trust anchor.


## 19. TR-02 implementation evidence — root-signed snapshot verification

**Implementation status:** implemented in repository; the CI run for the introducing commits must pass before this increment is marked CI-verified.

Files:
- `AGI_php/src/Identity/IdentityTrustRegistryRootSignatureVerifier.php`
- `AGI_php/tests/identity_trust_registry_root_signature.php`
- CI step: `Run identity trust registry root signature tests`

Public operation:
`verify(array $payload, array $envelope, array $configuredRootAnchors): array`.

The verifier:
1. Validates the complete sealed payload through `IdentityTrustRegistrySnapshotCodec`.
2. Validates the root signature envelope version, algorithm, root key identifier, and signature encoding.
3. Resolves the exact root key identifier only from the caller-supplied configured root-anchor map.
4. Requires the configured record to repeat the exact key ID and declare Ed25519 and ACTIVE status.
5. Strictly decodes the configured public key and signature.
6. Verifies the configured root key's SHA-256 fingerprint.
7. Verifies the detached Ed25519 signature over canonical JSON of the complete payload, including `registry_payload_sha256`.
8. Returns separate payload-digest, root-signature, snapshot-chain, and lifecycle flags.

The verifier never reads or generates private keys and never mutates the payload, envelope, or anchor configuration. A root key mentioned only by the envelope is not trusted. The snapshot cannot supply its own trust anchor.

Dedicated tests cover valid genesis authentication, unconfigured root ID, inactive anchor, incorrect public-key fingerprint, malformed public-key encoding, invalid signature, modified payload, unsupported algorithm, missing root ID, input immutability, and exact map-key/anchor-ID matching.

The invalid-signature fixture uses a fixed all-zero signature byte sequence; no random fixture affects test determinism.

TR-02 does not validate genesis bootstrap ceremony, registry chain continuity, sequence gaps, rollback, forks, immutable historical prefixes, key lifecycle transitions, checkpoint key authorization, or trusted timestamps. Those remain separate increments and gates.


## 20. TR-03 implementation evidence — authenticated snapshot-chain validation

**Implementation status:** implemented in repository; CI verification is pending for the final introducing commit.

Files:
- `AGI_php/src/Identity/IdentityTrustRegistrySnapshotChainValidator.php`
- `AGI_php/tests/identity_trust_registry_snapshot_chain.php`
- CI step: `Run identity trust registry snapshot chain tests`

Public operation:
`validateChain(array $signedSnapshots, array $configuredRootAnchors, ?string $expectedGenesisSha256 = null): array`.

The validator accepts an explicitly ordered genesis-to-head list. Each entry contains the complete sealed payload and its root signature envelope. Every snapshot must independently pass TR-02 before its chain position is considered.

Checks include:
- non-empty ordered list;
- optional externally pinned genesis digest;
- genesis sequence zero and null predecessor;
- contiguous sequence equal to the list position;
- duplicate sequence and same-sequence fork detection;
- exact predecessor digest link;
- stable registry and policy identifiers;
- preservation of every historical key and lifecycle event in exact canonical record form and original list position;
- exact introduced-in-sequence value for every newly appended key/event;
- root signature authentication of every snapshot.

The validator does not sort snapshots, choose a fork winner, fill a missing sequence, repair a broken chain, or mutate inputs. It reports chain verification separately from lifecycle-event semantic verification.

Tests cover a valid two-snapshot chain, external genesis pin success/failure, sequence gap, wrong predecessor, same-sequence fork, rollback/duplicate sequence, registry ID change, key/event removal, key mutation, retroactive insertion, invalid root signature, and input immutability.

TR-03 cannot discover snapshots omitted from its input. Production completeness still depends on independent external retention/inventory and a correctly bootstrapped root trust anchor. It does not replay lifecycle transitions or decide historical key authorization.


## 21. TR-04 lifecycle replay implementation boundary

The detailed semantic contract is recorded in:
`00AR-04_AL-AR04_IDENTITY_TRUST_KEY_LIFECYCLE_EVENT_REPLAY_SPEC.md`.

An initial executable reducer has been added:
- `AGI_php/src/Identity/IdentityTrustKeyLifecycleReplay.php`
- `AGI_php/tests/identity_trust_key_lifecycle_replay.php`
- CI step: `Run identity trust key lifecycle replay tests`

The implementation is currently under test. It composes TR-03 chain verification before replay; distinguishes operational key state from compromise evidence; validates registration, activation, suspension, reactivation, revocation, expiry, replacement, compromise declaration, and compromise clearance; checks recorded-time order and operational effective-time order; and returns per-key transition histories.

The reducer MUST remain marked implementation-in-progress until the new test suite and complete workflow pass. The TR-04 specification includes further required validation coverage and historical query behavior; untested or not-yet-implemented requirements must not be described as complete.


## 22. TR-04 LC-05 historical state query

Specification:
`00AR-04_AL-AR04_IDENTITY_TRUST_KEY_HISTORICAL_STATE_QUERY_SPEC.md`.

The lifecycle reducer now projects half-open operational intervals and exposes `stateAt()`. The query authenticates the complete supplied chain, selects an exact snapshot sequence, replays that prefix, and reconstructs operational state at a publisher-claimed effective instant. It separately reports compromise declarations known by the selected sequence and their applicability at the claimed instant.

The base LC-05 implementation passed the complete workflow on commit `c53787560161dfbaa6157c826d7578dcc9749a97`. Later provenance-field extensions passed the lifecycle PHP test stage; the latest complete workflow is still pending.

## 23. TR-04 LC-06 canonical report integrity

Specification:
`00AR-04_AL-AR04_IDENTITY_TRUST_LIFECYCLE_REPORT_CANONICALIZATION_AND_PROVENANCE_SPEC.md`.
Implementation contract:
`00AR-04_AL-AR04_IDENTITY_TRUST_LIFECYCLE_REPORT_CANONICALIZER_CONTRACT.md`.

Added `IdentityTrustLifecycleReportCanonicalizer`, its executable tests, and CI integration. It computes and verifies canonical SHA-256 digests for accepted replay and historical-query reports. It does not sign, timestamp, authenticate report authors, or retain reports independently. The initial dedicated test stage passed; expanded tamper/provenance tests and the latest complete workflow remain pending.

TR-04 remains PARTIALLY IMPLEMENTED. External retention, signature/authenticity, trusted timestamp, evidence-document authentication, and final historical checkpoint-signature decision logic remain outside the implemented boundary.


## 24. TR-04 LC-07 external retention package and signed receipt

Specification:
`00AR-04_AL-AR04_IDENTITY_TRUST_LIFECYCLE_EXTERNAL_RETENTION_AND_RECEIPT_SPEC.md`.

Implementation contract:
`00AR-04_AL-AR04_IDENTITY_TRUST_LIFECYCLE_RETENTION_IMPLEMENTATION_CONTRACT.md`.

Added deterministic retention package construction and package verification, plus Ed25519 provider receipt signature verification with exact package/report/manifest/retention-policy binding. LC-07's 24-case suite and full workflow passed on commit `1401744ce9e868477cc96ab36fe91fd512156077`.

The verifier's success does not prove trusted time, retention-policy enforcement, WORM immutability, or future retrieval. Provider trust is caller-supplied and must be provisioned independently. No external storage adapter or network transport exists yet.


## 25. LC-07 read-back verification

Added `IdentityTrustLifecycleRetentionReadBackVerifier`, which accepts an already retrieved package and verifies exact canonical digest equality against the expected package bound by a signed provider receipt. This is a read-back content comparison only; the class performs no retrieval, transport authentication, trusted timestamping, future availability proof, or retention enforcement.

The retention test suite contains 24 assertions/cases. Full workflow passed on commit `1401744ce9e868477cc96ab36fe91fd512156077`.


## 26. LC-08 external storage transport coordination

Specification:
`00AR-04_AL-AR04_IDENTITY_TRUST_LIFECYCLE_EXTERNAL_STORAGE_TRANSPORT_SPEC.md`.

Implementation contract:
`00AR-04_AL-AR04_IDENTITY_TRUST_LIFECYCLE_TRANSPORT_IMPLEMENTATION_CONTRACT.md`.

The adapter interface defines provider-neutral package submission and object retrieval. The transport coordinator validates the package, derives a deterministic package-content idempotency key, submits once, verifies the signed provider receipt, and permits read-back only after receipt verification. Retrieved content is checked by the LC-07 read-back verifier.

The coordinator does not automatically retry or persist transport operations. Provider-specific authentication, TLS/endpoint validation, durable idempotency, credentials, and real-provider integration remain separate work. The in-memory adapter fixtures prove orchestration behavior only.

The combined retention suite contains 33 assertions/cases. Both LC-07 and LC-08 dedicated test steps passed in workflow run `50371758966`; full workflow completion and later documentation-only validation must be tracked separately.
