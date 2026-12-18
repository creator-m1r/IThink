# Identity Decision Ledger SQL Store — Persistence and Concurrency Specification

**Identifier:** AL-AR04-IDV-LED-SQL-001  
**Версия:** 1.0.0  
**Date:** 2026-12-18  
**Статус:** PARTIALLY IMPLEMENTED — PDO SQLite/MySQL adapter, SQLite persistence tests, ledger inventory, and multi-ledger read-only audit added; latest CI verification pending. MySQL concurrency integration, database-level immutability triggers, backup/restore checkpointing, and authenticated reviewer identity remain unimplemented.  
**Parent contract:** `00AR-04_AL-AR04_IDENTITY_DECISION_LEDGER_CONTRACT.md`  
**Runtime target:** PHP 8.1+ with PDO; SQLite and MySQL/MariaDB dialects.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

---

## 1. Purpose

This specification defines a durable SQL persistence boundary for the existing in-memory `IdentityDecisionLedger`.

The SQL store is responsible for preserving the exact append-only decision history across process termination and restart, serializing concurrent writers, detecting stale writers, and refusing to persist a ledger state that does not validate against the existing hash-chain rules.

The SQL store does not decide identity cases. It does not interpret evidence, choose canonical identifiers, activate aliases, modify source documents, or perform repository migrations.

The existing `IdentityDecisionLedger` remains the domain authority for:
- record construction;
- canonical JSON;
- record hashes;
- evidence snapshot digests;
- decision vocabulary;
- per-case supersession rules;
- full in-memory ledger validation.

The SQL store is a persistence and transaction boundary, not a second implementation of ledger semantics.

## 2. Required guarantees

An implementation conforming to this specification MUST provide:

1. **Durability:** after a successful commit, the record and new head are recoverable after process restart.
2. **Atomicity:** a decision record and its updated head metadata commit together or neither commits.
3. **Append-only history:** existing records are never updated or deleted by normal application operations.
4. **Linear global sequence:** every committed record receives exactly the next sequence number.
5. **Head compare-and-swap:** an append is accepted only if the caller's expected head equals the database's locked current head.
6. **Per-ledger serialization:** concurrent writers for the same ledger cannot both commit from the same predecessor.
7. **Hash verification:** records are validated by the domain ledger service after retrieval and before persistence.
8. **Prefix preservation:** a candidate append must preserve every already-persisted record byte-for-byte at the canonical record-payload level.
9. **Fail-closed recovery:** malformed JSON, missing sequence values, duplicate sequence values, broken hash chains, inconsistent metadata, or unsupported schema versions prevent the store from returning a valid ledger.
10. **No silent repair:** the store must never rewrite, truncate, renumber, rehash, or auto-correct corrupt history.
11. **Explicit initialization:** an absent ledger is different from a malformed or inaccessible ledger.
12. **Transaction rollback:** any failed insert or metadata update leaves the prior committed state intact.

A successful SQL transaction is not equivalent to a human identity decision. It only persists a decision already constructed and validated by the domain service.

## 3. Supported SQL engines

The first implementation target is PDO with two explicit dialects:

- SQLite, for local, embedded, offline, single-node deployments and deterministic tests;
- MySQL or MariaDB, for server deployments requiring multiple application processes.

The implementation MUST inspect `PDO::ATTR_DRIVER_NAME` and reject unknown drivers. It MUST NOT silently run SQLite locking SQL against MySQL or vice versa.

No external database server is required for SQLite tests. CI must explicitly enable `pdo_sqlite`; a test skipped because the driver is missing is not evidence that persistence works.

## 4. Logical schema

Two tables are required. Table and column names are fixed for version 1.

### 4.1 Ledger head table

`identity_decision_ledger_heads`

| Column | Type | Constraints | Meaning |
|---|---|---|---|
| `ledger_id` | VARCHAR(128) | PRIMARY KEY | Stable ledger namespace |
| `format_version` | INTEGER | NOT NULL | Ledger envelope format |
| `record_count` | BIGINT | NOT NULL, >= 0 | Number of committed records |
| `head_hash` | CHAR(64) | NOT NULL | Genesis or latest record hash |
| `created_at` | VARCHAR(40) | NOT NULL | Caller-supplied initialization timestamp |
| `updated_at` | VARCHAR(40) | NOT NULL | Timestamp of last successful append |

The empty ledger row has `record_count = 0` and `head_hash = GENESIS_HASH`.

The database schema MUST enforce a primary key on `ledger_id`. The application MUST validate the head hash as a lowercase SHA-256 hexadecimal string.

### 4.2 Immutable record table

`identity_decision_ledger_records`

| Column | Type | Constraints | Meaning |
|---|---|---|---|
| `ledger_id` | VARCHAR(128) | NOT NULL, FK to head | Ledger namespace |
| `sequence` | BIGINT | NOT NULL | Global append sequence |
| `record_hash` | CHAR(64) | NOT NULL | Domain record hash |
| `record_json` | TEXT | NOT NULL | Complete canonical JSON record |

Required constraints:
- PRIMARY KEY (`ledger_id`, `sequence`);
- UNIQUE (`ledger_id`, `record_hash`);
- FOREIGN KEY (`ledger_id`) REFERENCES the head table.

The persisted JSON MUST include the full record, including evidence references and its record hash. Evidence references MUST NOT be discarded or replaced by an opaque database-generated identifier.

The store MUST persist the exact canonical JSON byte sequence used to calculate the record hash. If the driver returns text with changed encoding or invalid JSON, loading fails closed.

### 4.3 Schema versioning

A schema version table or an equivalent explicit migration marker MUST distinguish schema version 1 from an absent schema. A database with unknown newer schema version MUST be rejected by an older store implementation. The store MUST NOT downgrade or destructively recreate tables.

Schema creation and schema migration are separate operations. Runtime initialization MUST NOT drop or recreate existing tables.

## 5. Ledger identifier

`ledger_id` is a caller-provided stable namespace, not a user-facing title.

It MUST:
- be non-empty;
- be at most 128 bytes;
- contain no NUL byte;
- remain stable across process restarts;
- distinguish independent identity-review domains.

The store MUST NOT derive it from a mutable file path, current working directory, host name, process ID, or wall-clock time.

## 6. Public operation contract

The first implementation SHOULD expose the following operations:

### 6.1 createLedger(ledgerId, initializedAt)

Creates an empty ledger head and no records.

- A new row is created with genesis hash and zero count.
- Existing ledger IDs return an explicit already-exists result; they are not reset.
- The operation MUST be transactional.
- The initialization timestamp must pass the same strict explicit-time validation policy as decision timestamps.
- No record is created.

### 6.2 loadLedger(ledgerId)

Loads the head and all records ordered by ascending sequence.

The operation MUST:
1. distinguish NOT_FOUND from DATABASE_ERROR and INVALID_LEDGER;
2. verify schema version;
3. verify record count against metadata;
4. verify contiguous sequence numbers;
5. decode every record JSON with exceptions enabled;
6. verify the row's record_hash equals the JSON record's record_hash;
7. reconstruct the domain envelope;
8. call `IdentityDecisionLedger::validate()`;
9. return the ledger only when all checks pass.

A missing sequence in the middle is corruption, not an invitation to renumber.

### 6.3 appendLedger(ledgerId, expectedHeadHash, candidateLedger, updatedAt)

The caller constructs the candidate using `IdentityDecisionLedger::appendDecision()`. The SQL store does not invent a decision record.

Preconditions:
- expected head is a valid SHA-256 value;
- candidate ledger validates fully;
- candidate contains exactly one more record than the persisted ledger;
- candidate's prior records match the persisted prefix;
- candidate's new record previous hash equals expected head;
- candidate head equals the new record hash;
- updatedAt is a strict explicit timestamp.

The operation MUST reject stale or divergent candidates without changing the database.

## 7. Transaction and lock algorithm

### 7.1 SQLite

SQLite does not support `SELECT ... FOR UPDATE`.

The append transaction MUST acquire the write reservation before reading the authoritative head. The implementation SHOULD use an explicit `BEGIN IMMEDIATE` transaction through a carefully controlled PDO transaction adapter. It MUST NOT assume that a deferred transaction acquired by `beginTransaction()` already serializes writers.

If the implementation uses PDO APIs that cannot express `BEGIN IMMEDIATE` safely, it must document and test an equivalent serialization strategy. It must not issue nested or mismatched COMMIT/ROLLBACK operations.

After acquiring the write reservation:
1. read head row;
2. compare stored head hash and count to the caller's expected values;
3. load and validate current records;
4. compare the candidate's existing prefix to persisted records;
5. insert exactly one new record;
6. update head count/hash using a conditional predicate containing the old count and old hash;
7. require exactly one affected row;
8. commit.

A lock timeout or SQLITE_BUSY condition is a retryable concurrency failure, not a successful append. Automatic retries, if later added, must be bounded and must re-read the head and re-evaluate the candidate after each retry.

### 7.2 MySQL/MariaDB

The append operation MUST:
1. begin a transaction;
2. select the ledger head row using `SELECT ... FOR UPDATE`;
3. compare stored head hash and count with the caller's expected predecessor;
4. load and validate the current ledger records within the transaction;
5. compare the candidate's existing prefix to persisted records;
6. insert exactly one record;
7. update the head row with a conditional old-count/old-hash predicate;
8. require exactly one affected row;
9. commit.

The head row is the serialization point. All writers for the same ledger ID must lock the same row. The implementation MUST NOT use a process-local mutex as a substitute for database locking.

### 7.3 Compare-and-swap

The metadata update MUST include both old values:

`WHERE ledger_id = :ledger_id AND record_count = :expected_count AND head_hash = :expected_head`

Exactly one row must be affected. Zero rows means stale state or lost serialization and causes rollback. More than one row is a schema/integrity violation and causes rollback.

## 8. Prefix equality

Checking only the last hash is insufficient if a caller can submit a candidate ledger containing a rewritten earlier record and a recomputed chain.

The store MUST compare every persisted record in the current prefix against the corresponding candidate record. The comparison MUST include:
- sequence;
- record hash;
- canonical record JSON bytes.

The record count and head hash are also compared.

A candidate with the same final head but different earlier JSON is rejected as divergent or corrupt. The database is the authority for already committed history.

## 9. Append-only enforcement

Application-level code MUST expose no update/delete operation for record rows.

Where practical, deployment migrations SHOULD add database triggers or database permissions that prevent UPDATE and DELETE on `identity_decision_ledger_records`. The initial portable implementation may document trigger scripts separately because SQLite and MySQL trigger syntax differs.

Database administrators can still alter storage outside application controls. Hash validation detects modifications only if the attacker cannot rewrite all records and all trusted head copies. Periodic external head anchoring remains a separate security control.

## 10. Error taxonomy

The store MUST return structured results or typed exceptions with stable diagnostic identifiers:

- `IDV-SQL-001`: unsupported PDO driver;
- `IDV-SQL-002`: invalid ledger identifier;
- `IDV-SQL-003`: ledger not found;
- `IDV-SQL-004`: ledger already exists;
- `IDV-SQL-005`: schema missing or unsupported;
- `IDV-SQL-006`: persisted metadata inconsistent;
- `IDV-SQL-007`: malformed record JSON;
- `IDV-SQL-008`: persisted record hash differs from JSON payload;
- `IDV-SQL-009`: loaded domain ledger fails validation;
- `IDV-SQL-010`: stale expected head;
- `IDV-SQL-011`: candidate ledger does not contain exactly one append;
- `IDV-SQL-012`: candidate prefix differs from persisted history;
- `IDV-SQL-013`: conditional head update affected an unexpected row count;
- `IDV-SQL-014`: duplicate sequence or record hash;
- `IDV-SQL-015`: transaction or database failure;
- `IDV-SQL-016`: strict timestamp rejected;
- `IDV-SQL-017`: rollback failure or uncertain transaction outcome.
- `IDV-SQL-018`: retryable database write-lock contention (`SQLITE_BUSY`, `SQLITE_LOCKED`, or the equivalent supported-driver serialization condition); the caller MUST reload the current ledger and rebuild/revalidate the candidate before retrying.

Lock contention is not a stale-head decision: it is a separate retryable infrastructure outcome. The store MUST NOT automatically replay the same candidate after a lock failure because another writer may have committed a new head while the caller waited. The caller must reload the ledger, re-evaluate the pending human decision against current state, and construct a fresh candidate.

A transaction failure must never be reported as a successful append. If commit outcome is uncertain due to connection loss, the caller must reload the ledger and compare the record hash before deciding whether to retry. Blind retry can create duplicate intent or an invalid supersession.

## 11. Reviewer authentication boundary

The SQL store does not authenticate `reviewer_id`.

A separate authentication adapter must establish:
- authenticated principal;
- principal identifier bound to the review action;
- authorization to decide the particular case type;
- session or credential validity;
- audit context for authentication method.

The caller must pass the authenticated principal identity to the domain ledger. A caller-supplied arbitrary string is not proof of identity.

Cryptographic signatures and key rotation are not part of SQL store version 1. They require a separate signature envelope and key-management specification.

## 12. Backup and restore

A backup is not considered verified merely because a database dump exists.

Restore validation MUST:
1. restore into an isolated database;
2. validate schema version;
3. load each ledger;
4. validate every record and chain;
5. compare each restored ledger's count and head hash against an independently retained checkpoint;
6. report missing, extra, or divergent records;
7. never repair or rewrite the restored history automatically.

The checkpoint should be stored outside the database failure domain, for example in a signed deployment artifact or separately controlled audit system. A checkpoint stored only in the same database does not protect against full-database rewrite.

## 13. Required tests

### 13.1 Functional persistence

- create empty ledger;
- reject duplicate create;
- load empty ledger after constructing a new store instance;
- append one valid record;
- load record after process/store reconstruction;
- preserve every field and exact hash;
- append a superseding decision;
- retain old and new records;
- load the two-record revision chain.

### 13.2 Corruption detection

- malformed JSON;
- JSON payload record hash differs from SQL row hash;
- altered rationale;
- altered evidence reference;
- missing sequence;
- duplicate sequence;
- wrong record count;
- wrong head hash;
- wrong format version;
- candidate rewrites a historical prefix;
- schema version mismatch.

Every corruption test must assert that the store does not return a valid ledger and does not silently repair storage.

### 13.3 Transaction behavior

- insert failure rolls back;
- metadata update failure rolls back inserted record;
- stale expected head rejected;
- duplicate record hash rejected;
- conditional update affects exactly one row;
- failed append leaves previous count and head unchanged;
- successful append updates both record and head exactly once.

### 13.4 Concurrency

SQLite:
- two independent PDO connections contend for one ledger;
- only one append from a shared expected head may commit;
- the other receives a bounded lock/stale-head failure;
- final chain validates and has no fork.

MySQL/MariaDB:
- two independent transactions lock the same head;
- second writer observes the first committed head after acquiring lock;
- stale second candidate is rejected;
- final chain validates and has no fork.

A single-process sequential test is not a concurrency test.

### 13.5 Recovery

- close connection after commit;
- create a new PDO connection and new store instance;
- reload and validate;
- restore a backup and compare against an independent head checkpoint.

## 14. CI requirements

CI MUST:
- install or enable `pdo_sqlite`;
- run the database-backed tests on SQLite;
- fail rather than skip if SQLite support is missing;
- keep the existing in-memory ledger tests;
- keep the end-to-end identity governance pipeline test;
- keep documentation validation and all C++ validation steps.

MySQL/MariaDB integration may be added as a service-container job later. SQLite success does not prove MySQL locking behavior.

## 15. Non-goals and explicit limitations

This specification does not claim:
- database server deployment has occurred;
- SQL persistence has been implemented;
- reviewer authentication exists;
- cryptographic signatures exist;
- an external timestamp authority exists;
- database administrators cannot alter the data;
- a local SQLite database provides multi-host coordination;
- successful SQL persistence resolves repository identity conflicts.

AL-AR04-238 remains blocked by the parent identity governance gate until all source inventory, reference semantics, human dispositions, migration review, and pre/post integrity conditions are satisfied.

## 16. Implementation sequence

1. Implement schema migration/version checks.
2. Implement PDO driver selection and SQLite transaction adapter.
3. Implement ledger creation and loading.
4. Implement full domain validation on every load.
5. Implement transactional append with expected-head comparison.
6. Implement prefix equality verification.
7. Add SQLite persistence, corruption, rollback, and two-connection contention tests.
8. Enable `pdo_sqlite` in CI and run all existing validation.
9. Implement MySQL/MariaDB adapter and dedicated integration tests.
10. Add authentication boundary and external checkpointing as separately specified components.

No step may be marked implemented based solely on a document, class stub, or test plan. Evidence must include executable tests and observed CI results.


## 17. Implementation evidence — first adapter increment

The repository now contains:

- `AGI_php/src/Identity/IdentityDecisionLedgerSqlStore.php`;
- `AGI_php/tests/identity_decision_ledger_sql_store.php`;
- a dedicated GitHub Actions step for the SQLite persistence suite;
- explicit CI installation of the `pdo_sqlite` extension.

The first adapter increment implements:
- explicit schema installation and schema-version checking;
- ledger creation without reset-on-duplicate;
- ledger reconstruction and full domain validation on load;
- canonical JSON persistence of complete records;
- SQLite `BEGIN IMMEDIATE` transaction acquisition;
- MySQL/MariaDB `SELECT ... FOR UPDATE` branch;
- expected-head comparison;
- exact persisted-prefix comparison;
- conditional head update using old count and old hash;
- rollback on failed append;
- stale-head rejection;
- detection of out-of-band record tampering.

The focused SQLite test exercises schema installation, duplicate creation rejection, append, reload through a new connection and store object, evidence retention, stale writer rejection, explicit decision supersession, reload of a two-record chain, and out-of-band payload tampering.

This increment is not yet a claim of full production readiness. CI results must be inspected after the commit. MySQL/MariaDB behavior has not been demonstrated by an integration test. Multi-process SQLite contention, rollback fault injection, external checkpoints, and database-enforced immutable-record triggers remain open verification work.


## 18. Additional verification increment — rollback, contention, and integrity monitor

The SQLite test suite now includes:
- injected failure of the head metadata UPDATE after the new record INSERT, with an assertion that the record and head both remain unchanged after rollback;
- two independent PDO connections contending for a SQLite write reservation, with bounded lock wait and explicit `IDV-SQL-018` classification;
- post-failure reload and full domain validation to prove that no partial append remains;
- local read-only integrity inspection;
- deterministic checkpoint creation;
- successful matching checkpoint comparison;
- rejection of a digest-valid checkpoint whose head differs from the stored ledger;
- rejection of a checkpoint payload changed without recomputing its digest.

The separate contract is `docs/architecture/00AR-04_AL-AR04_IDENTITY_LEDGER_INTEGRITY_MONITOR_CONTRACT.md`. The implementation is `AGI_php/src/Identity/IdentityLedgerIntegrityMonitor.php`.

The monitor is explicitly read-only. It does not repair storage. It distinguishes local hash-chain validation from external checkpoint comparison and states that checkpoint authenticity is not verified. The checkpoint digest is not a digital signature. The caller must retain checkpoint data outside the database failure domain.

The previous two-connection scenario is a bounded lock-contention test, not a simultaneous multi-process race test. The MySQL/MariaDB branch remains unverified by an integration test. Backup restore, signatures, key management, and database-enforced immutability remain open work.

CI evidence for the monitor increment is pending the workflow runs associated with the implementation and test commits. No implementation status is upgraded to CI-verified until those runs finish successfully.


## 19. Multi-ledger inventory operation

### 19.1 Contract

`listLedgerIds()` returns all ledger identifiers currently present in `identity_decision_ledger_heads`. It performs a schema-version check, selects only the identifier column, validates every returned value against the existing ledger identifier constraints, sorts identifiers in PHP using `SORT_STRING`, and returns a deterministic ordered list.

The operation is read-only. It does not create missing ledgers, inspect record histories, infer expected identifiers, or modify metadata. It fails closed with `IDV-SQL-019` when enumeration fails or malformed identifier data is observed.

### 19.2 Limits

The inventory is authoritative only for the current database table. It cannot prove that a privileged actor has not deleted a ledger head row. The inventory query is not currently combined with all ledger loads into a database-wide consistent snapshot.

The MySQL/MariaDB path has not yet been integration-tested. SQLite tests are the current executable evidence target.

### 19.3 Required behavior

- Schema absence or unsupported schema version is propagated unchanged.
- Empty inventory is a successful result with zero identifiers, not an enumeration error.
- Identifiers are returned in deterministic PHP bytewise string order.
- Malformed identifiers cause failure; they are not silently filtered.
- No SQL writes occur.
- The method does not claim that every historically existing ledger is still present.
