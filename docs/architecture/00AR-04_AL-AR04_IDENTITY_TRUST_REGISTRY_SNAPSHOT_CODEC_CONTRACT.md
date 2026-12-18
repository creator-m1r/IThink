# Identity Trust Registry Snapshot Codec Contract

**Идентификатор:** AL-AR04-IDV-TRUST-TR01  
**Версия:** 1.0.0  
**Дата:** 2026-12-18  
**Статус:** IMPLEMENTED — CANONICAL PAYLOAD SEALING AND STRUCTURAL VALIDATION; ROOT AUTHENTICATION DEFERRED  
**Компонент:** `IdentityTrustRegistrySnapshotCodec`  
**Класс:** `IThink\\AgiPhp\\Identity\\IdentityTrustRegistrySnapshotCodec`  
**Parent specification:** `00AR-04_AL-AR04_EXTERNAL_TRUST_REGISTRY_AND_HISTORICAL_KEY_GOVERNANCE_SPEC.md`

## 1. Purpose and strict boundary

The codec creates and validates the canonical payload portion of a trust-registry snapshot. It does not create or verify the signature envelope. It does not read configured root keys. It does not establish that the payload is the next valid snapshot in a chain. It does not replay lifecycle events into an authorization state.

A valid codec result means only that the supplied payload is structurally valid under format version 1 and that its self-declared SHA-256 digest matches its canonical contents.

The codec MUST NOT emit a status implying root authentication, chain continuity, publisher identity, trusted time, or key authorization.

## 2. Public API

### 2.1 sealPayload(array $payload)

Input is the payload without `registry_payload_sha256`.

Algorithm:
1. Reject the input if it already contains `registry_payload_sha256`.
2. Canonicalize the complete input payload.
3. Calculate SHA-256 over the canonical UTF-8 JSON bytes.
4. Add the lowercase hexadecimal digest as `registry_payload_sha256`.
5. Run the complete structural validator against the sealed result.
6. Return the new payload and explicit verification flags.
7. Do not mutate the caller's input array.

Success status: `IDENTITY_TRUST_REGISTRY_PAYLOAD_VALID`.

Failure status: `IDENTITY_TRUST_REGISTRY_PAYLOAD_REJECTED`.

### 2.2 validatePayload(array $payload)

Validates:
- all required top-level fields;
- exact format version 1;
- registry and policy identifier syntax;
- non-negative integer sequence;
- genesis predecessor rule and non-genesis predecessor requirement;
- explicit-timezone ISO-8601 timestamp syntax and calendar validity;
- keys and events as ordered list arrays;
- exact key record fields and supported Ed25519 purpose;
- strict Base64 decoding and exact 32-byte Ed25519 public-key length;
- SHA-256 fingerprint of decoded public-key bytes;
- event field types, event vocabulary, timestamp validity, evidence-reference types, and sequence bounds;
- unique key IDs and event IDs;
- every event's key ID refers to a key in the same payload;
- canonical payload digest.

The codec deliberately does not reject a key merely because it has no activation event. Registration and activation are distinct; authorization semantics belong to TR-04/TR-05.

### 2.3 canonicalJson(array $payload)

Canonicalization profile:
- recursively sort associative array keys with `SORT_STRING`;
- preserve list order exactly;
- preserve duplicate list entries (the structural validator rejects duplicate key/event identities where applicable);
- encode Unicode without ASCII escaping;
- encode slashes without escaping;
- emit no insignificant whitespace;
- throw on JSON encoding errors; callers convert encoding failures into fail-closed diagnostics.

Empty PHP arrays are encoded as JSON lists. The schema therefore requires key/event records to be non-empty object-like associative arrays.

## 3. Payload schema

Required top-level fields:
- `registry_format_version`: integer exactly 1;
- `registry_id`: stable identifier, 1–128 bytes;
- `sequence`: integer >= 0;
- `previous_snapshot_sha256`: null only for sequence zero; otherwise lowercase SHA-256;
- `created_at`: strict ISO-8601 timestamp with timezone;
- `policy_id`: stable identifier, 1–128 bytes;
- `keys`: ordered list of key records;
- `events`: ordered list of lifecycle event records;
- `registry_payload_sha256`: lowercase SHA-256 of all other top-level fields.

Identifier syntax is `[A-Za-z0-9][A-Za-z0-9._:-]*`, maximum 128 bytes.

Key record fields:
- `key_id`;
- `algorithm = Ed25519`;
- `public_key_base64`;
- `public_key_sha256`;
- `purpose = IDENTITY_CHECKPOINT_SIGNING`;
- `introduced_in_sequence`, integer from zero through snapshot sequence.

The public key MUST decode to exactly 32 bytes. Its fingerprint MUST equal SHA-256 of the decoded bytes.

Lifecycle event fields:
- `event_id`;
- `key_id`;
- `event_type`;
- `effective_at`;
- `recorded_at`;
- `reason_code`;
- `evidence_refs`, an ordered list of non-empty strings;
- `supersedes_event_id`, null or a valid identifier;
- `introduced_in_sequence`, integer from zero through snapshot sequence.

Supported event types:
`KEY_REGISTERED`, `KEY_ACTIVATED`, `KEY_SUSPENDED`, `KEY_REACTIVATED`, `KEY_REVOKED`, `KEY_EXPIRED`, `KEY_REPLACED`, `KEY_COMPROMISE_DECLARED`, `KEY_COMPROMISE_CLEARED`.

The event vocabulary is validated here; transition legality and event reduction are deferred.

## 4. Invariants

- The codec is deterministic for the same valid payload.
- Associative insertion order does not change canonical bytes.
- List order changes canonical bytes.
- The codec never signs data.
- The codec never reads private keys.
- The codec never mutates its input.
- The codec never performs I/O or persistence.
- A digest-valid payload is not thereby authenticated.
- A structurally valid later-sequence payload is not thereby a valid chain extension.
- A registered key is not thereby an activated or authorized key.
- Unknown fields are currently retained in the digest input; a later strict unknown-field policy must be versioned rather than silently introduced.

## 5. Diagnostics

- `IDV-TR-001`: malformed payload, required field missing, invalid top-level field, or canonical encoding failure;
- `IDV-TR-002`: unsupported registry format version;
- `IDV-TR-003`: invalid payload digest;
- `IDV-TR-010`: malformed key identity, unsupported key algorithm/purpose, invalid public-key length, or fingerprint mismatch;
- `IDV-TR-011`: duplicate key or event identifier;
- `IDV-TR-012`: malformed lifecycle event, unknown key reference, or unsupported event type.

Every failure returns `payload_digest_verified = false`, `root_signature_verified = false`, `snapshot_chain_verified = false`, and `input_mutated = false`.

## 6. Required tests and current coverage

Executable test:
`AGI_php/tests/identity_trust_registry_snapshot_codec.php`.

Current coverage:
1. valid genesis payload sealing;
2. digest verification;
3. genesis predecessor rule;
4. associative key-order invariance;
5. list-order and multiplicity sensitivity;
6. missing required field;
7. unsupported format version;
8. impossible calendar date;
9. non-genesis sequence without predecessor;
10. incorrect public-key fingerprint;
11. incorrect Ed25519 public-key length;
12. duplicate key ID;
13. duplicate event ID;
14. event referencing unknown key;
15. unknown lifecycle event type;
16. post-seal payload mutation;
17. input immutability;
18. incorrect payload digest;
19. structurally valid later sequence with predecessor digest.

The test generates an ephemeral Ed25519 keypair in memory. The private key is not written to a file or included in test output.

## 7. Explicit limitations

This component does not:
- verify root signatures;
- establish a trust anchor;
- validate snapshot sequence continuity against a previously accepted snapshot;
- detect forks across independent registry copies;
- enforce historical-prefix preservation;
- replay lifecycle transitions;
- determine whether a key was active at a claimed signing time;
- resolve compromise or revocation retroactivity;
- persist registry snapshots;
- provide external timestamping or transparency.

## 8. Next implementation increment

TR-02 must implement a separate root-signed snapshot verifier. It must accept the root trust anchor only from independently configured input, validate the codec result, verify an Ed25519 detached signature over canonical payload bytes including the payload digest, and return separate payload/root-signature status fields. It must never accept a root key declared by the snapshot itself.
