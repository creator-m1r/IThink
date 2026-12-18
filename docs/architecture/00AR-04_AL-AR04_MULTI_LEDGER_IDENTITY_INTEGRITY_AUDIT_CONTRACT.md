# AL-AR04 — Multi-Ledger Identity Integrity Audit Contract

**Identifier:** AL-AR04-IDV-ILIM-BATCH-001  
**Version:** 1.0.0  
**Date:** 2026-12-18  
**Status:** IMPLEMENTED IN PHP/SQL SQLITE PATH; LATEST FULL CI VERIFICATION PENDING  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`  
**Components:** `IdentityDecisionLedgerSqlStore::listLedgerIds()`, `IdentityLedgerIntegrityMonitor::inspectAll()`

---

## 1. Purpose

This contract defines a deterministic, read-only inventory and audit procedure for every identity decision ledger currently represented by a row in the SQL head table.

The batch auditor must not stop after the first corrupt ledger. It must preserve each ledger's independent outcome, continue inspecting later ledger identifiers, and produce a summary that cannot conceal failures.

The batch auditor is not an identity decision-maker, repair utility, database migration engine, backup restorer, or cryptographic checkpoint authenticator.

## 2. Scope and authority

The SQL store is authoritative for the set of ledger identifiers currently visible in `identity_decision_ledger_heads`.

The domain `IdentityDecisionLedger` remains authoritative for decision-record semantics and hash-chain validation.

The integrity monitor remains authoritative only for the inspection procedure and checkpoint comparison logic.

These authorities are deliberately separated:
1. SQL inventory determines which current ledger namespaces are enumerated.
2. SQL store loading reconstructs each ledger.
3. Domain validation evaluates each reconstructed history.
4. The monitor compares optional checkpoints against the reconstructed count and head.
5. The batch aggregator summarizes results without changing the underlying evidence.

No stage is permitted to invent missing ledger IDs, normalize IDs, merge ledgers, or resolve identity conflicts.

## 3. Public API

### 3.1 `IdentityDecisionLedgerSqlStore::listLedgerIds(): array`

Success result:

- `status = IDENTITY_SQL_LEDGER_IDS_LISTED`
- `ledger_ids`: complete identifier list returned by the current head-table query;
- `ledger_count`: exact number of returned identifiers;
- `ordering = PHP_SORT_STRING_BINARY`.

Failure result uses the SQL store failure envelope and diagnostic `IDV-SQL-019`.

The method must check schema version before querying. It selects only `ledger_id`, validates each value with the same constraints as ledger creation, rejects malformed or duplicate values, sorts in PHP, and returns no partial list on failure.

The query result must not be trusted merely because it came from SQL. Every returned identifier is validated before inclusion.

### 3.2 `IdentityLedgerIntegrityMonitor::inspectAll(?array $checkpointsByLedgerId = null): array`

The optional argument maps exact ledger identifiers to checkpoint payload arrays. A checkpoint is not inferred from a similarly named file or another ledger.

The method:
1. calls `listLedgerIds()`;
2. fails the batch if enumeration fails;
3. iterates through all returned IDs in their deterministic order;
4. calls `inspect()` for each valid checkpoint or local-only inspection;
5. converts a malformed per-ledger checkpoint map value into a failed report for that ledger;
6. continues after any per-ledger failure;
7. identifies supplied checkpoint IDs absent from the current inventory;
8. computes aggregate counts and status;
9. returns explicit non-repair and non-authentication flags.

No report is silently omitted because an earlier ledger failed.

## 4. Deterministic ordering

The SQL query does not rely on engine-specific collation. The adapter sorts the collected identifiers in PHP with `SORT_STRING`.

The batch report preserves that order. This ensures that two runs over the same identifier set produce the same report ordering, even if SQLite and MySQL/MariaDB default collations differ.

This guarantee concerns identifier ordering only. It does not guarantee that each ledger was observed at the same instant.

## 5. Per-ledger outcomes

Each ledger report preserves the single-ledger inspection status:

- `IDENTITY_INTEGRITY_VERIFIED_LOCAL`;
- `IDENTITY_INTEGRITY_VERIFIED_WITH_CHECKPOINT`;
- `IDENTITY_INTEGRITY_FAILED`.

The report includes the exact ledger identifier, observed count and head when available, check outcomes, diagnostics, and the explicit `repair_performed = false` property.

A malformed checkpoint entry is not treated as absence of a checkpoint. It produces `IDV-INT-005` for that ledger and a failed report. This distinction prevents malformed supplied evidence from being silently downgraded to local-only verification.

## 6. Aggregate statuses

| Status | Meaning |
|---|---|
| `IDENTITY_INTEGRITY_BATCH_VERIFIED` | At least one ledger was inventoried; every per-ledger report passed; no unmatched checkpoint warning exists. |
| `IDENTITY_INTEGRITY_BATCH_COMPLETED_WITH_WARNINGS` | Every inventoried ledger passed, but supplied checkpoint identifiers exist that are absent from the current inventory. |
| `IDENTITY_INTEGRITY_BATCH_FAILED` | Inventory failed or at least one per-ledger report failed. |
| `IDENTITY_INTEGRITY_BATCH_EMPTY` | Inventory succeeded and contained zero ledger IDs. This is not proof of correct initialization. |

Aggregate counters:
- `ledger_count`;
- `verified_local_count`;
- `verified_with_checkpoint_count`;
- `failed_count`;
- `unmatched_checkpoint_ids`.

The aggregate status must be derived from the per-ledger reports and inventory result. It must not be supplied by the caller.

## 7. Checkpoint map semantics

Checkpoint map keys must match ledger identifiers exactly.

For an inventoried ledger:
- no key means local-only inspection;
- an array payload means checkpoint validation is attempted;
- a non-array value means the ledger report fails with `IDV-INT-005`.

For a supplied checkpoint key absent from inventory:
- no ledger report is fabricated;
- the identifier is returned in `unmatched_checkpoint_ids`;
- `IDV-INT-006` is emitted at WARNING severity;
- if every inventoried ledger passed, the aggregate status is `IDENTITY_INTEGRITY_BATCH_COMPLETED_WITH_WARNINGS`.

A checkpoint for a missing inventory entry may indicate a deleted ledger, a stale checkpoint, a typo, a restored database missing a ledger, or a checkpoint from another environment. The monitor does not choose among these explanations.

## 8. Failure isolation

A failure to load or validate one ledger must not prevent the monitor from attempting the next ledger in the inventory.

Failure isolation applies to:
- missing ledger row after enumeration;
- malformed head metadata;
- missing or non-contiguous record sequence;
- malformed/noncanonical JSON;
- record hash mismatch;
- domain chain validation failure;
- missing checkpoint fields;
- unsupported checkpoint format;
- checkpoint ledger mismatch;
- invalid checkpoint digest;
- checkpoint count/head mismatch;
- malformed checkpoint map entry.

Enumeration failure is different: if the inventory itself cannot be trusted, no claim of complete batch coverage is permitted, so the batch fails before per-ledger inspection.

## 9. Diagnostics

- `IDV-SQL-019`: ledger identifier enumeration failed or returned malformed identifier data.
- `IDV-INT-005`: checkpoint map entry for an inventoried ledger is not an array/object-like payload.
- `IDV-INT-006`: checkpoint supplied for an identifier absent from the current inventory; WARNING only.

Underlying per-ledger SQL and domain diagnostics must remain visible and must not be replaced by a generic batch error.

Each diagnostic associated with an individual report should carry the corresponding ledger identifier in the batch diagnostic projection.

## 10. Invariants

1. Batch audit is read-only.
2. No ledger is created or deleted during audit.
3. No record is appended, edited, rehashed, truncated, renumbered, or repaired.
4. Enumeration failure cannot yield a verified batch status.
5. A per-ledger failure cannot stop later inspections.
6. A malformed checkpoint cannot be treated as an absent checkpoint.
7. Unmatched checkpoints cannot be silently discarded.
8. Aggregate counts must reconcile with the report list.
9. Deterministic ordering must be preserved.
10. Empty inventory is not equivalent to successful verification of an expected ledger.
11. Checkpoint digest validity is not publisher authentication.
12. Batch completion does not prove inventory completeness against a historical external registry.
13. Batch completion does not imply database-wide snapshot isolation.
14. `repair_performed` must always be false.
15. `checkpoint_authenticity_verified` must always be false.

## 11. Concurrency and snapshot limitations

Version 1 performs one inventory query and then independent ledger loads. Concurrent writers may append records between those operations or between inspections of different ledgers.

Therefore, the batch may contain individually valid observations captured at different instants. It is not a global point-in-time snapshot.

A future snapshot mode must specify:
- supported isolation levels per driver;
- whether a long-running read transaction is acceptable;
- lock interaction with SQLite `BEGIN IMMEDIATE` writers;
- MySQL/MariaDB consistent-read behavior;
- maximum scan duration;
- retry and abort rules;
- whether checkpoint comparison is against the same snapshot;
- how partial results are represented after transaction failure.

Until that work is implemented and tested, the monitor must retain the limitation in every batch report.

## 12. Security limitations

The current inventory cannot detect a privileged actor who deletes a ledger head row before enumeration. It cannot prove that the database contains every ledger ever created.

A checkpoint digest is not a signature. The current implementation does not authenticate checkpoint publisher identity, key ownership, key rotation, revocation, or trusted timestamping.

An external signed inventory manifest, separate audit log, and authenticated checkpoint envelope remain future work.

## 13. Required tests

The executable SQLite test must verify:
1. empty and multi-ledger inventory behavior;
2. stable ordering across repeated enumeration;
3. malformed persisted identifier rejection where safely injectable;
4. successful audit of multiple ledgers;
5. checkpoint verification for multiple ledgers;
6. malformed checkpoint isolation to one ledger;
7. continued inspection after a per-ledger failure;
8. unmatched checkpoint warning behavior;
9. exact aggregate counters;
10. no writes or repair during inspection;
11. inventory failure returns no verified batch;
12. all per-ledger reports retain their original diagnostics.

Implemented test subset for this increment:
- two-ledger inventory and deterministic ordering;
- both matching checkpoints accepted;
- malformed checkpoint fails one ledger while the other remains verified;
- unmatched checkpoint warning is surfaced without suppressing valid ledger results.

Not yet demonstrated:
- MySQL/MariaDB integration;
- concurrent database-wide snapshot;
- deleted-head detection against an external registry;
- malformed SQL identifier injection test;
- authenticated/signed inventory.

## 14. Operational interpretation

A verified batch means that every identifier returned by the current inventory was successfully inspected under the current local or checkpoint rules.

It does not mean:
- every historically created ledger still exists;
- no privileged actor deleted a ledger;
- all ledgers were observed at one common instant;
- checkpoint publishers were authenticated;
- source identity conflicts have been resolved;
- any repair or migration is authorized.

An operator must investigate failed reports and unmatched checkpoint IDs without modifying the evidence before preservation and review.

## 15. Implementation files

- `AGI_php/src/Identity/IdentityDecisionLedgerSqlStore.php`
- `AGI_php/src/Identity/IdentityLedgerIntegrityMonitor.php`
- `AGI_php/tests/identity_decision_ledger_sql_store.php`
- `docs/architecture/00AR-04_AL-AR04_IDENTITY_LEDGER_INTEGRITY_MONITOR_CONTRACT.md`
- `docs/architecture/00AR-04_AL-AR04_IDENTITY_DECISION_LEDGER_SQL_STORE_SPEC.md`

AL-AR04-238 remains blocked until its parent identity governance gate is independently satisfied.
