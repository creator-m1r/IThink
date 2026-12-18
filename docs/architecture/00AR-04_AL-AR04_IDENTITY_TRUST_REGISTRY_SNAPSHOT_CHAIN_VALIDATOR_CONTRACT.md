# Identity Trust Registry Snapshot Chain Validator Contract

**Идентификатор:** AL-AR04-IDV-TR03  
**Версия:** 1.0.0  
**Дата:** 2026-12-18  
**Статус:** IMPLEMENTED — AUTHENTICATED ORDERED CHAIN VALIDATION; LIFECYCLE REPLAY DEFERRED  
**Компонент:** `IdentityTrustRegistrySnapshotChainValidator`  
**Parent:** `00AR-04_AL-AR04_EXTERNAL_TRUST_REGISTRY_AND_HISTORICAL_KEY_GOVERNANCE_SPEC.md`  
**Prerequisites:** TR-01 snapshot codec and TR-02 root signature verifier.

## 1. Purpose

TR-03 validates a caller-supplied ordered sequence of trust-registry snapshots from genesis to the claimed head. Every snapshot must pass TR-01 structural/digest validation and TR-02 root-signature authentication before chain continuity is accepted.

The validator does not infer missing snapshots, reorder input, select a fork winner, mutate registry state, replay lifecycle semantics, or establish completeness of external retention.

## 2. Public API

`validateChain(array $signedSnapshots, array $configuredRootAnchors, ?string $expectedGenesisSha256 = null): array`

Each list item has exactly the required data members:
- `payload`: complete sealed trust-registry payload;
- `envelope`: root signature envelope.

The list MUST be ordered from genesis to head. The method does not sort it.

Optional `expectedGenesisSha256` is an externally pinned lowercase SHA-256 digest. If supplied, it MUST match the genesis payload digest. This is a useful independent pin, but the caller remains responsible for the provenance and retention of that pin.

## 3. Validation algorithm

For each item at zero-based list index N:

1. Validate the item container and required arrays.
2. Authenticate the payload digest and schema through TR-01.
3. Authenticate the root signature against caller-supplied root anchors through TR-02.
4. Reject duplicate sequence values; different digests at the same sequence are reported as a fork.
5. Require `sequence = N`; this enforces genesis zero, ordering, and no sequence gaps.
6. For N=0, require null predecessor and all initial key/event records to declare `introduced_in_sequence = 0`.
7. If an external genesis digest pin is supplied, compare it with the genesis payload digest.
8. For N>0, require registry ID and policy ID to match genesis.
9. Require the current snapshot's predecessor digest to equal the immediately preceding authenticated snapshot's payload digest.
10. Require all historical key records to remain present, unchanged, and in the same list order.
11. Require all historical lifecycle event records to remain present, unchanged, and in the same list order.
12. Require each newly appended key/event to declare `introduced_in_sequence` equal to the current snapshot sequence.
13. Return per-snapshot authentication evidence and a separate chain-level status.

## 4. Historical prefix rule

For each snapshot transition, prior `keys` and `events` arrays are immutable ordered prefixes.

The validator compares canonical JSON of each historical record at the same list index. Reordering, removal, or mutation is rejected.

New records are permitted only as suffix entries. Every new suffix entry must identify the exact snapshot sequence in which it first appears. This prevents a later snapshot from silently inserting a record into the earlier history.

This is an append-only evidence rule. It does not imply that lifecycle event semantics are valid; semantic transition validation belongs to TR-04.

## 5. Statuses and diagnostics

Success:
- `IDENTITY_TRUST_REGISTRY_CHAIN_VERIFIED`.

Failure:
- `IDENTITY_TRUST_REGISTRY_CHAIN_REJECTED`.

Diagnostics:
- `IDV-TR-001`: malformed chain entry, invalid external pin, or registry/policy identity change;
- `IDV-TR-006`: snapshot root signature authentication failed;
- `IDV-TR-007`: sequence gap, rollback, or ordering violation;
- `IDV-TR-008`: genesis/predecessor digest mismatch;
- `IDV-TR-009`: duplicate sequence or same-sequence fork;
- `IDV-TR-010`: historical key removal/mutation/reordering or incorrect key introduction sequence;
- `IDV-TR-012`: historical event removal/mutation/reordering or incorrect event introduction sequence;
- `IDV-TR-019`: empty or non-list chain input.

A successful report MUST state:
- every supplied root signature was verified;
- every payload digest was verified;
- sequence continuity was verified;
- predecessor links were verified;
- historical key/event prefixes were verified;
- `forks_detected = false`;
- `key_lifecycle_verified = false`;
- `input_mutated = false`.

A successful result means the supplied ordered snapshots form one authenticated append-only chain under the supplied root-anchor configuration. It does not prove that the caller supplied every snapshot ever published.

## 6. Invariants

- The validator is read-only.
- The validator never accesses private keys.
- The validator never changes input arrays.
- The validator never sorts or normalizes snapshot order.
- Every snapshot is root-authenticated before it contributes to a verified chain.
- Sequence values are contiguous from zero.
- Predecessor digests are exact.
- Registry and policy identifiers remain stable.
- Historical keys and events are immutable ordered prefixes.
- Newly introduced records cannot claim an earlier sequence.
- A valid chain is not the same as a semantically valid key lifecycle.
- A valid chain is not proof of trusted timestamps.
- A valid chain is not proof of complete independent retention.
- No automatic repair or fork selection is permitted.

## 7. Test coverage

Executable test:
`AGI_php/tests/identity_trust_registry_snapshot_chain.php`.

Coverage:
1. valid genesis and contiguous signed extension;
2. externally pinned genesis digest accepted;
3. wrong genesis pin rejected;
4. sequence gap rejected;
5. incorrect predecessor rejected;
6. two different snapshots at the same sequence rejected as fork;
7. repeated genesis sequence after a later snapshot rejected;
8. registry identifier change rejected;
9. historical key/event removal rejected;
10. historical event removal rejected independently;
11. historical key mutation rejected;
12. retroactive insertion of a new key rejected;
13. invalid root signature rejected;
14. input immutability.

All Ed25519 keys are generated in memory. Private keys are not persisted or emitted.

## 8. Explicit limitations

TR-03 does not:
- discover omitted snapshots;
- prove that the supplied chain is the complete external history;
- prove correct root-key bootstrap;
- resolve root-key rotation or historical root authorization;
- replay lifecycle event transitions;
- authorize checkpoint-signing keys at historical times;
- resolve revocation/compromise retroactivity;
- establish trusted timestamps;
- verify external backups or restoration.

## 9. Next increment

TR-04 implements deterministic lifecycle-event validation and replay. It must consume only a chain already authenticated by TR-03 or independently re-verify every snapshot. It must preserve the complete event history and return a key-state timeline rather than a single mutable current status.
