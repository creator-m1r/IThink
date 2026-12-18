# AL-AR04 — Identity Ledger Integrity Monitor Contract

**Версия:** 1.0.0  
**Статус:** IMPLEMENTED — READ-ONLY SINGLE-LEDGER AND MULTI-LEDGER SQLITE AUDIT; LATEST FULL CI VERIFICATION PENDING  
**Компонент:** `IdentityLedgerIntegrityMonitor`  
**Класс:** `IThink\\AgiPhp\\Identity\\IdentityLedgerIntegrityMonitor`

## 1. Назначение и границы ответственности

Identity Ledger Integrity Monitor (ILIM) is a read-only inspection component for persisted identity decision ledgers. It consumes the SQL store as the persistence authority and the domain ledger validator as the semantic authority. It does not create, revise, approve, reject, repair, truncate, renumber, or rewrite decisions.

The monitor answers three separate questions:

1. Can the SQL store reconstruct a ledger that passes the domain validator?
2. Do the reconstructed count and head match a supplied checkpoint payload?
3. Is the checkpoint payload internally intact according to its declared SHA-256 digest?

These questions MUST NOT be conflated with reviewer authentication, checkpoint publisher authenticity, or proof that the database has never been maliciously rewritten.

## 2. Threat model and assurance levels

### 2.1 Local integrity inspection

A successful local inspection establishes that the current SQL contents can be loaded by the store and that the reconstructed record chain passes domain validation. It detects ordinary corruption such as malformed JSON, altered record payloads, sequence gaps, metadata disagreement, broken record hashes, and invalid supersession structure.

It does NOT establish that an administrator or attacker with full database write access has not replaced the entire history and recalculated every record hash.

### 2.2 Checkpoint comparison

A checkpoint comparison establishes that the current ledger count and head hash equal the values in the supplied checkpoint after the checkpoint payload passes its own digest check.

The checkpoint MUST be retained outside the database failure domain. A checkpoint stored only in the same database is not independent evidence.

### 2.3 Checkpoint authenticity

Version 1 does not verify digital signatures, publisher identity, trusted timestamps, key ownership, key rotation, revocation, or a transparency log. A SHA-256 digest stored alongside the checkpoint detects accidental or partial payload modification but does not prevent an attacker from changing the payload and recomputing the digest.

The report MUST keep `checkpoint_authenticity_verified = false`. It MUST NOT describe a digest-valid checkpoint as signed, authenticated, trusted, or independently witnessed.

## 3. Public API

### 3.1 inspect(ledgerId, checkpoint?)

Inputs:
- `ledgerId`: exact SQL ledger namespace;
- `checkpoint`: optional checkpoint object in version 1 format.

Outputs:
- `IDENTITY_INTEGRITY_VERIFIED_LOCAL`: SQL load and domain-chain checks passed; no checkpoint was supplied;
- `IDENTITY_INTEGRITY_VERIFIED_WITH_CHECKPOINT`: local checks passed and supplied checkpoint count/head matched;
- `IDENTITY_INTEGRITY_FAILED`: storage reconstruction failed, checkpoint is malformed, checkpoint digest is invalid, or checkpoint values diverge.

The report MUST include:
- ledger identifier;
- observed record count and head hash when load succeeded;
- individual check outcomes;
- structured diagnostics;
- `repair_performed = false`;
- `checkpoint_authenticity_verified = false`;
- explicit limitations.

If SQL loading fails, checkpoint comparison is not evaluated. The monitor MUST preserve the SQL store diagnostic and MUST NOT attempt a repair.

### 3.2 createCheckpoint(loadedLedgerResult, capturedAt)

Creates a deterministic checkpoint payload only from a successful SQL store load result. It rejects malformed source results, invalid head hashes, and timestamps without an explicit timezone.

Checkpoint version 1 fields:
- `checkpoint_format_version`: integer 1;
- `ledger_id`: exact ledger namespace;
- `record_count`: non-negative integer;
- `head_hash`: lowercase SHA-256 hex;
- `captured_at`: strict ISO-8601 timestamp with timezone;
- `checkpoint_sha256`: SHA-256 of canonical JSON for all preceding fields.

The method returns `signature_status = NOT_SIGNED` and `external_storage_required = true`. The caller is responsible for exporting the object into a separately controlled storage domain.

## 4. Canonicalization

Canonical JSON is UTF-8 JSON with:
- recursively sorted associative object keys using bytewise string ordering;
- list order preserved;
- Unicode characters emitted without ASCII escaping;
- slashes emitted without escaping;
- no insignificant whitespace;
- JSON encoding errors treated as failures.

The digest is calculated over the checkpoint object before the `checkpoint_sha256` field is added. Validation removes that field, canonicalizes the remaining payload, recalculates SHA-256, and compares with `hash_equals`.

The checkpoint digest is not a signature and is not a substitute for an authenticated envelope.

## 5. Invariants

- ILIM MUST be read-only.
- ILIM MUST NOT mutate source documents or review cases.
- ILIM MUST NOT make identity decisions.
- ILIM MUST NOT silently repair malformed history.
- A failed SQL load MUST never produce a verified status.
- A checkpoint for another ledger MUST be rejected.
- Unknown checkpoint format versions MUST be rejected.
- A checkpoint with malformed fields MUST be rejected.
- A checkpoint with a wrong digest MUST be rejected.
- A digest-valid checkpoint with a different record count or head MUST be reported as a mismatch.
- A local-only success MUST be labelled local; it MUST NOT imply external anchoring.
- A checkpoint comparison success MUST NOT imply publisher authenticity.
- All reports MUST explicitly state that no repair was performed.

## 6. Diagnostics

- `IDV-INT-001`: reconstructed record count differs from the returned ledger records;
- `IDV-INT-002`: current ledger count or head differs from the supplied checkpoint;
- `IDV-INT-003`: checkpoint fields are missing, malformed, unsupported, or refer to another ledger;
- `IDV-INT-004`: checkpoint payload digest is invalid.

The underlying SQL store diagnostics remain authoritative for storage and domain reconstruction failures and are propagated without relabelling them as checkpoint errors.

## 7. Required test cases

The executable SQLite test MUST cover:
1. local inspection of a valid ledger;
2. checkpoint creation from a successfully loaded ledger;
3. successful comparison against a matching checkpoint;
4. mismatch against a digest-valid checkpoint containing a different head;
5. rejection of a checkpoint whose payload was changed without updating its digest;
6. preservation of local database state during every inspection;
7. failed inspection after out-of-band persisted record tampering;
8. no automatic repair in any branch.

Future tests SHOULD cover unknown checkpoint versions, wrong ledger IDs, malformed timestamps, negative counts, malformed hashes, backup restore comparisons, and multiple ledgers.

## 8. Operational workflow

1. Load a ledger through `IdentityDecisionLedgerSqlStore`.
2. Run local integrity inspection.
3. Create a checkpoint only from a successful load.
4. Export the checkpoint to a separately controlled failure domain.
5. On a later audit or restore, load the ledger and compare it with the retained checkpoint.
6. If any mismatch occurs, quarantine the result for investigation; do not rewrite the ledger.
7. Record the audit report and checkpoint provenance in a separate audit trail.
8. For production assurance, add a signed checkpoint envelope and key-management process in a separately reviewed specification.

## 9. Implementation evidence and limitations

Initial implementation:
- `AGI_php/src/Identity/IdentityLedgerIntegrityMonitor.php`;
- integration tests in `AGI_php/tests/identity_decision_ledger_sql_store.php`.

The implementation provides local reconstruction checks, deterministic checkpoint creation, checkpoint digest validation, count/head comparison, structured diagnostics, and explicit non-repair semantics.

CI verification for the implementation commit is pending until the relevant GitHub Actions run completes. The implementation is not yet a signed checkpoint system, a backup/restore verifier, a continuous monitoring daemon, or an external transparency service.

## 10. Deferred work

- signed checkpoint envelope and key rotation;
- external timestamp or transparency service;
- multi-ledger audit enumeration;
- isolated backup restore runner;
- periodic scheduled integrity scan;
- database permissions and immutable-row triggers;
- MySQL/MariaDB integration and concurrency validation;
- report persistence in a separately controlled audit log.

AL-AR04-238 remains blocked until its parent identity governance gate is independently satisfied. The monitor does not authorize identity migration.


## 11. Multi-ledger inventory and batch inspection

### 11.1 SQL inventory operation

The SQL adapter exposes `listLedgerIds()`. It reads only the `ledger_id` column from the ledger-head table and returns the complete identifier inventory visible to that database query.

The method:
- checks the installed schema version before querying;
- does not load, rewrite, lock, create, or delete ledger records;
- rejects malformed persisted identifiers;
- normalizes ordering in PHP with `SORT_STRING`, rather than relying on SQLite/MySQL collation equivalence;
- returns the ordered identifiers and count;
- returns `IDV-SQL-019` on enumeration failure or malformed inventory data.

Inventory completeness is relative to the current head table. It cannot reveal a ledger row deleted by an actor who can modify the database directly. An independent registry or signed inventory snapshot remains future work.

### 11.2 inspectAll(checkpointsByLedgerId?)

The monitor exposes a read-only batch operation. It first obtains the identifier inventory. If enumeration fails, the operation returns `IDENTITY_INTEGRITY_BATCH_FAILED` and does not claim that any ledger was inspected.

After successful enumeration, it calls the existing single-ledger `inspect()` for every identifier in deterministic order. A failure for one ledger is captured in that ledger's report; iteration continues for all remaining identifiers.

Optional checkpoints are supplied as a map keyed by exact ledger identifier. A malformed checkpoint value fails only the corresponding ledger report and does not stop the batch. Checkpoint entries whose ledger identifiers are absent from the current inventory are returned as unmatched checkpoint identifiers and surfaced as warnings.

### 11.3 Aggregate statuses

- `IDENTITY_INTEGRITY_BATCH_VERIFIED`: at least one ledger was inventoried and all ledger reports passed; no unmatched checkpoint warning exists.
- `IDENTITY_INTEGRITY_BATCH_COMPLETED_WITH_WARNINGS`: every inventoried ledger passed, but one or more supplied checkpoints do not correspond to current inventory entries.
- `IDENTITY_INTEGRITY_BATCH_FAILED`: inventory failed or at least one ledger report failed.
- `IDENTITY_INTEGRITY_BATCH_EMPTY`: inventory succeeded and contained no ledger identifiers. This is not a claim that a required ledger exists or that the system is correctly initialized.

The report includes the number of inventoried ledgers, counts verified locally and with checkpoints, failed count, per-ledger reports, unmatched checkpoint identifiers, diagnostics, and explicit non-repair and checkpoint-authenticity flags.

### 11.4 Batch consistency boundary

The batch is not a database-wide serializable snapshot. Each ledger is loaded independently. A concurrent append may occur between inspections, so a batch can contain observations from different instants.

A production-grade consistent inventory-and-audit snapshot would require a separately designed transaction/isolation policy for each supported SQL engine, with explicit behavior for long-running scans and writer contention. Version 1 does not claim that guarantee.

The batch audit does not detect a ledger removed from the head table before enumeration, does not authenticate checkpoint publishers, and does not repair storage.

### 11.5 Additional diagnostics

- `IDV-INT-005`: a checkpoint map entry for an inventoried ledger is not an array/object-like payload.
- `IDV-INT-006`: a checkpoint was supplied for an identifier absent from the current SQL inventory; warning only.
- `IDV-SQL-019`: ledger identifier enumeration failed or returned malformed identifier data.

### 11.6 Required batch tests

The executable SQLite suite now covers:
1. two distinct persisted ledger identifiers;
2. deterministic sorted inventory;
3. successful checkpoint comparison for every ledger;
4. one malformed checkpoint while later ledgers continue to be inspected;
5. an unmatched checkpoint warning without hiding otherwise successful ledger results;
6. no repair in any batch path.

MySQL/MariaDB inventory behavior still requires integration testing. Batch-wide snapshot consistency is not implemented.


## 12. Ed25519 checkpoint signature verification

### 12.1 Separate verifier

`IdentityCheckpointSignatureVerifier` is a read-only cryptographic verifier. It verifies an Ed25519 detached signature over the canonical JSON representation of the complete checkpoint payload, including the checkpoint's own `checkpoint_sha256` field.

The verifier does not sign checkpoints and does not accept or read private keys. Private-key generation, custody, backup, access control, signing, rotation ceremony, and destruction remain outside the repository runtime.

### 12.2 Signature envelope v1

The detached signature envelope contains:
- `signature_format_version = 1`;
- `algorithm = Ed25519`;
- `key_id`: exact identifier of the public key in the caller-supplied trust registry;
- `signature_base64`: Base64 encoding of the 64-byte Ed25519 detached signature.

The signature message is the canonical UTF-8 JSON serialization of the complete checkpoint object, including `checkpoint_sha256`. Canonicalization recursively sorts object keys using bytewise string order, preserves list order, emits Unicode and slashes without escaping, and omits insignificant whitespace.

The verifier independently checks the checkpoint's required fields and SHA-256 digest before checking the signature. A valid signature therefore covers the exact checkpoint payload and its declared digest.

### 12.3 Trusted-key input

The caller supplies a key registry keyed by exact `key_id`. Each active record contains:
- `algorithm = Ed25519`;
- `status = ACTIVE`;
- `public_key_base64`: Base64 encoding of the raw 32-byte Ed25519 public key.

A key absent from the registry, malformed, marked `REVOKED`, or not active for Ed25519 verification is rejected. Rotation is represented by introducing a new key ID and changing the external registry's status for the old key. This class does not persist or authenticate that registry.

### 12.4 Assurance boundary

A successful result establishes that the supplied signature verifies for the supplied checkpoint under the supplied active public key. It does not prove that the key registry itself came from a trusted source, that the private key was properly controlled, or that `captured_at` came from a trusted timestamp authority.

The caller must additionally pass the signed checkpoint to `IdentityLedgerIntegrityMonitor::inspect()` to compare its ledger identifier, record count, and head hash against the current persisted ledger. Signature verification and ledger-state comparison are separate checks and must both pass before reporting a signed checkpoint match.

Diagnostics:
- `IDV-SIG-001`: malformed checkpoint or envelope, or invalid checkpoint digest;
- `IDV-SIG-002`: unknown, malformed, inactive, or revoked key record;
- `IDV-SIG-003`: unsupported signature envelope version or algorithm;
- `IDV-SIG-004`: malformed cryptographic material or invalid Ed25519 signature;
- `IDV-SIG-005`: sodium extension unavailable.

### 12.5 Tests and implementation evidence

The executable test creates an ephemeral Ed25519 keypair in memory and covers:
1. valid signature acceptance;
2. checkpoint alteration rejection;
3. unknown key rejection;
4. revoked key rejection;
5. invalid signature rejection;
6. unsupported algorithm rejection;
7. invalid checkpoint digest rejection.

The private key exists only in the test process and is never written to repository files or test output. CI explicitly enables PHP sodium.

This is a verification component, not a production key-management system. The trust registry distribution, key custody, historical revocation semantics, and trusted timestamping remain open governance requirements.
