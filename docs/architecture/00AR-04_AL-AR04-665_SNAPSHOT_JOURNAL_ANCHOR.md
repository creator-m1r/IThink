# AL-AR04-665 — Snapshot Journal Anchor and Retention Verification

**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.

## Purpose

AL-664 verifies a complete hash-linked event journal from its genesis event. AL-665 creates a compact checkpoint envelope over a complete, valid journal and verifies a retained journal against that envelope. The checkpoint makes expected event count, terminal sequence, terminal digest, operation, source revision, and per-domain terminal states explicit.

## Anchor construction

Creation first invokes the AL-664 lifecycle/hash-chain auditor. Incomplete or invalid journals cannot be anchored. The anchor binds the journal format version, operation ID, source revision, event count, terminal sequence number, terminal event SHA-256, declared anchoring time, declared authority label, and audited domain states. Its own digest is SHA-256 over canonical encoding excluding the digest field.

## Retention verification

Verification independently:
1. validates anchor format and its canonical digest;
2. validates required binding fields;
3. audits the retained complete journal from genesis using AL-664;
4. compares retained count with the anchored count;
5. compares terminal sequence and terminal digest;
6. compares terminal domain states.

This detects prefix deletion, tail truncation, event mutation, and a changed anchor envelope when the separately retained anchor is trusted.

## Trust boundaries

A hash-only anchor stored beside the mutable journal is not an independent anti-truncation control: an attacker able to rewrite both can recompute both digests. The anchor must be retained in a separate trust/retention domain. The current component does not write that store, authenticate the named authority, establish trusted time, or prove source truth. The report therefore keeps all those claims false. External signatures, append-only/WORM storage, retention policy, and timestamp authority require separate adapters and evidence.

AL-665 does not restore, replay, or mutate memory. It verifies historical evidence only.

## Validation

Seventeen deterministic assertions cover anchor creation, complete journal matching, prefix deletion, tail truncation, event mutation, anchor tampering, revision binding, trust-boundary flags, empty journal rejection, and invalid timestamp rejection. PHP lint/runtime tests have not been executed.
