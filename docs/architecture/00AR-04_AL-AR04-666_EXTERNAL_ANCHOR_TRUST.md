# AL-AR04-666 — External Anchor Storage Contract and Trust Verification

**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.

## Purpose

AL-665 creates a content-addressed checkpoint envelope but intentionally does not authenticate its authority or protect against an attacker who can rewrite both journal and anchor. AL-666 defines the independent retention interface and verifies signed anchor envelopes with Ed25519.

## Storage boundary

`SnapshotJournalAnchorStore` defines two operations:
- `publish(retentionKey, signedAnchor)`: adapter stores the signed envelope outside the mutable journal retention domain and returns an adapter-defined receipt;
- `read(retentionKey)`: adapter retrieves the retained envelope or returns null.

The interface does not claim that any implementation is durable, immutable, independently administered, available, or correctly authenticated. Adapter implementations must document retention guarantees, receipt semantics, failure behavior, access control, and consistency model. No concrete external adapter is included in this layer.

## Signed envelope

The verifier expects:
- signed format `snapshot-journal-signed-anchor/1`;
- algorithm `Ed25519`;
- stable `signing_key_id`;
- AL-665 `anchor_sha256`;
- positive `anchor_sequence_no`;
- `previous_anchor_sha256`;
- base64-encoded detached signature.

The signature message is domain-separated and binds the algorithm, key ID, sequence number, predecessor digest, and anchor digest. Sequence and predecessor are inside the signature message, not merely adjacent unsigned metadata. The anchor digest is independently recomputed from the canonical payload with the signing envelope fields excluded.

The keyring is supplied by the caller as trusted configuration: key ID → base64 raw Ed25519 public key. An unknown key is rejected. Key enrollment, revocation, compromise response, and rotation authorization are not implemented by trusting an arbitrary key embedded in the envelope.

## Freshness and fork detection

The caller supplies a trusted head:
- sequence number;
- last accepted anchor digest.

The next accepted anchor must have exactly the next sequence and name the trusted head digest as its predecessor. Without a trusted head, only sequence 1 linked to the genesis digest is accepted. Replayed old anchors, skipped sequence numbers, and conflicting predecessors are rejected.

The trusted head must itself come from an independent durable authority. If the caller accepts an attacker-controlled head, freshness is not established. This verifier does not maintain mutable state or perform compare-and-swap updates; the storage/coordinator layer must atomically advance the trusted head after successful publication and verification.

## Four distinct properties

| Property | AL-666 result |
|---|---|
| Integrity | Canonical payload digest and signature binding checked |
| Authenticity | Signature verified against caller-supplied trusted keyring |
| Freshness | Sequence and predecessor checked against caller-supplied trusted head |
| Availability | Not established; requires a successful independent store read and adapter evidence |

A valid Ed25519 signature proves possession of the private key corresponding to the configured public key. It does not prove a legal or organizational identity, trusted timestamp, source truth, or independent storage. The report keeps those claims false.

## Failure behavior and safety

Malformed fields, unsupported algorithms, unknown keys, unavailable sodium verification, invalid signatures, payload digest mismatches, invalid trusted heads, replay, and forks produce explicit findings. There is no fallback to unsigned acceptance. This layer does not restore, replay, or mutate memory.

## Validation

Eighteen deterministic assertions cover valid signature, trusted-key lookup, payload tampering, signature failure, replay/fork, sequence continuity, cryptographic binding of sequence and predecessor, and explicit trust-boundary flags. The test skips only when the PHP sodium signing extension is unavailable. PHP lint/runtime tests have not been executed; GitHub Actions are not run.
