# Identity Trust Registry Root Signature Verifier Contract

**Идентификатор:** AL-AR04-IDV-TR02  
**Версия:** 1.0.0  
**Дата:** 2026-12-18  
**Статус:** IMPLEMENTED — ROOT SIGNATURE CRYPTOGRAPHIC VERIFICATION; BOOTSTRAP AND CHAIN VALIDATION DEFERRED  
**Компонент:** `IdentityTrustRegistryRootSignatureVerifier`  
**Parent:** `00AR-04_AL-AR04_EXTERNAL_TRUST_REGISTRY_AND_HISTORICAL_KEY_GOVERNANCE_SPEC.md`  
**Prerequisite:** `00AR-04_AL-AR04_IDENTITY_TRUST_REGISTRY_SNAPSHOT_CODEC_CONTRACT.md`

## 1. Purpose

This component authenticates a sealed trust-registry snapshot payload using an Ed25519 root signature and a root public key supplied by the caller through an independently configured trust-anchor map.

It does not establish that the deployment's root-anchor configuration was bootstrapped correctly. It does not authenticate a key merely because the snapshot or envelope names it. It does not validate snapshot-chain continuity or lifecycle event semantics.

## 2. Public API

`verify(array $payload, array $envelope, array $configuredRootAnchors): array`

Inputs:
- `payload`: complete payload including `registry_payload_sha256`;
- `envelope`: signature envelope;
- `configuredRootAnchors`: map keyed by exact root key ID, provided independently by deployment configuration or an equivalent separately authenticated channel.

The method is read-only and performs no filesystem, network, database, or secret-store I/O.

## 3. Root signature envelope

Required fields:
- `signature_format_version = 1`;
- `algorithm = Ed25519`;
- `root_key_id`: exact configured root key identifier;
- `signature_base64`: strict Base64 detached signature.

The detached signature covers canonical JSON of the complete sealed payload, including `registry_payload_sha256`. The signature envelope itself is not part of the signed payload.

## 4. Configured root anchor record

The map key and record's `key_id` MUST match exactly.

Required fields:
- `key_id`;
- `algorithm = Ed25519`;
- `status = ACTIVE`;
- `public_key_base64`;
- `public_key_sha256`.

The decoded public key MUST have exactly 32 bytes. Its SHA-256 fingerprint MUST match the configured fingerprint. Strict Base64 decoding is mandatory.

The configured root anchor is an external input. The verifier MUST NOT search the payload's `keys` array, signature envelope, local repository, or database for a substitute root key.

## 5. Verification order

1. Require sodium detached-signature verification support.
2. Validate payload schema and digest using `IdentityTrustRegistrySnapshotCodec`.
3. Validate envelope fields and supported version/algorithm.
4. Resolve the exact root key ID in the external configured-anchor map.
5. Validate anchor record shape, exact key ID, algorithm, status, and fingerprint.
6. Strictly decode public key and signature and validate exact lengths.
7. Canonicalize the complete payload using the codec's canonical JSON profile.
8. Verify Ed25519 detached signature.
9. Return an explicit report with separate payload, signature, chain, and lifecycle statuses.

Any failure MUST fail closed. No failure path may fall back to a root key declared by the snapshot.

## 6. Status and diagnostics

Success:
- `IDENTITY_TRUST_REGISTRY_ROOT_SIGNATURE_VERIFIED`.

Failure:
- `IDENTITY_TRUST_REGISTRY_ROOT_SIGNATURE_REJECTED`.

Diagnostics:
- `IDV-TR-004`: malformed or unsupported root signature envelope;
- `IDV-TR-005`: unknown, inactive, malformed, wrongly identified, wrongly fingerprinted, or incorrectly encoded configured root anchor;
- `IDV-TR-006`: detached root signature invalid or verification operation failed;
- `IDV-TR-020`: sodium extension unavailable.

Success report MUST state:
- `payload_digest_verified = true`;
- `root_signature_verified = true`;
- `root_anchor_source_independent = true` meaning the key was resolved exclusively from the caller-supplied configuration, not that the verifier can prove how the caller obtained it;
- `snapshot_chain_verified = false`;
- `key_lifecycle_verified = false`;
- `input_mutated = false`.

The phrase `root_anchor_source_independent` is a data-flow assertion about this method's inputs. It MUST NOT be presented as proof of deployment bootstrap security.

## 7. Invariants

- The snapshot cannot define its own root trust anchor.
- An unknown root key ID is rejected.
- An inactive or revoked configured anchor is rejected for current verification.
- Root key ID must match both the map key and record field.
- Public-key bytes must match the configured SHA-256 fingerprint.
- The complete sealed payload, including payload digest, is signed.
- The verifier never accesses private keys.
- The verifier never generates keypairs.
- The verifier never mutates any input.
- Valid root signature does not establish snapshot-chain continuity.
- Valid root signature does not establish key lifecycle validity.
- Valid root signature does not establish a trusted timestamp.
- Valid root signature does not prove SQL ledger correctness.

## 8. Test coverage

Executable test:
`AGI_php/tests/identity_trust_registry_root_signature.php`.

Tests:
1. valid root-signed genesis accepted;
2. root key declared only by envelope is rejected;
3. inactive root anchor rejected;
4. root public-key fingerprint mismatch rejected;
5. malformed root public-key encoding rejected;
6. invalid detached signature rejected;
7. payload mutation rejected;
8. unsupported signature algorithm rejected;
9. missing root key ID rejected;
10. verification does not mutate payload, envelope, or root-anchor configuration;
11. anchor key identity must match exact configured map key.

Test keys are generated in memory. Private key material is not persisted or emitted. The invalid signature fixture is fixed all-zero bytes to keep the negative test deterministic.

## 9. Deferred responsibilities

- Root-anchor bootstrap ceremony and operator verification.
- Root-key rotation, threshold policy, and historical root-key trust.
- Snapshot sequence continuity, predecessor linkage, fork and rollback detection.
- Historical prefix immutability.
- Key lifecycle event transition validation and replay.
- Checkpoint-signing key authorization at historical time.
- Compromise and revocation retroactivity.
- External retention, backup, restore, and transparency evidence.

## 10. Acceptance boundary

TR-02 is implemented when its class, dedicated test, and CI step are present. It is CI-verified only when the workflow run for the final introducing commit completes successfully. It is not production-ready until root-anchor bootstrap, retention independence, rotation, and recovery procedures are exercised operationally.
