# IThink Identity Decision Ledger — Append-Only Decision Record Contract

**Идентификатор:** AL-AR04-IDV-LED-001  
**Версия:** 1.0.0  
**Дата:** 2026-12-18  
**Статус:** IMPLEMENTED IN PART — PHP hash-chained ledger, end-to-end governance fixture, and initial PDO SQL persistence adapter are implemented; SQLite persistence tests passed in workflow run 50359474696; MySQL integration, reviewer authentication, and external immutable anchoring remain unverified or unimplemented.  
**Реализация:** `AGI_php/src/Identity/IdentityDecisionLedger.php`  
**Тесты:** `AGI_php/tests/identity_decision_ledger.php`  
**Нормативное правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

---

## 1. Назначение

Identity Decision Ledger is the append-only evidence record for explicit human decisions about unresolved identity-review cases.

The ledger is downstream of:

1. IdentifierLexer;
2. DocumentIdentityExtractor;
3. IdentityCandidateRegistry;
4. IdentityReviewEngine.

It does not replace any upstream evidence. It does not silently convert a review case into a canonical identity mapping.

The ledger records what a reviewer decided, who made the decision, when the decision was recorded, why the decision was made, which source versions were inspected, and which previous decision—if any—was superseded.

## 2. Boundary of authority

The ledger is an evidence and governance component, not a migration executor.

It MUST NOT:

- rename source files;
- rewrite identifiers in documents;
- rewrite incoming or outgoing references;
- create aliases in the active identifier namespace;
- select a canonical document;
- infer document supersession;
- delete or overwrite earlier decisions;
- transform a recorded decision into an applied repository mutation.

A later component may consume validated ledger entries to prepare a separately reviewed migration proposal. Such a component is outside this contract.

## 3. Ledger envelope

A newly created ledger contains:

- `status = IDENTITY_DECISION_LEDGER_VALID`;
- `format_version = 1`;
- `ledger_version = 1.0.0`;
- `record_count = 0`;
- `head_hash = GENESIS_HASH`;
- `records = []`.

The genesis hash is 64 lowercase hexadecimal zeroes.

The ledger is a linear append-only chain. The in-memory domain component validates and constructs records; the separate SQL store provides transactional persistence and expected-head arbitration. The SQL adapter does not replace domain validation.

## 4. Decision append preconditions

A decision may be appended only when:

1. the current ledger validates in full;
2. the review case contains a non-empty case ID, case type and evidence object;
3. the review case status is `PENDING_HUMAN_REVIEW`;
4. the decision code belongs to the explicit allowlist;
5. reviewer identity is non-empty;
6. rationale is non-empty;
7. the caller supplies an explicit ISO-8601 timestamp with timezone;
8. at least one evidence reference is supplied;
9. every evidence reference contains a repository path, source blob SHA-256, locator and evidence SHA-256.

The implementation does not read the repository itself. Evidence references are caller-supplied assertions and must be independently checked by the review workflow before a human signs the decision.

## 5. Decision vocabulary

Version 1.0.0 recognizes:

- `CONFIRM_DUPLICATE`;
- `DISTINCT_DOCUMENTS`;
- `ACCEPT_ALIAS`;
- `REJECT_ALIAS`;
- `CONFIRM_REVISION`;
- `PARALLEL_SPECIFICATIONS`;
- `CORRECT_DECLARATION`;
- `INSUFFICIENT_EVIDENCE`;
- `DEFER`.

These codes record reviewer conclusions. In particular, `ACCEPT_ALIAS` records a decision in the ledger only; it does not activate or apply an alias.

New decision codes require a contract and implementation update. Unknown codes fail closed.

## 6. Evidence reference schema

Each reference contains:

- `source_path`: exact repository path reviewed;
- `source_blob_sha`: 64-hex SHA-256 of the source content version;
- `locator`: stable location such as line range, occurrence ID, heading path or structured record key;
- `evidence_sha256`: SHA-256 digest of the evidence excerpt or structured evidence payload.

The ledger also stores `review_case_evidence_sha256`, calculated from deterministic canonical JSON of the review case evidence object. This pins the decision to the exact evidence snapshot supplied by the review engine.

A source path without a blob SHA is not sufficient. A blob SHA without a locator is not sufficient. A locator without an evidence digest is not sufficient.

## 7. Record schema

Each record contains:

- monotonically increasing `sequence`;
- `case_id` and `case_type`;
- `review_case_evidence_sha256`;
- `decision_code`;
- `reviewer_id`;
- `rationale`;
- caller-supplied `recorded_at`;
- sorted `evidence_references`;
- `previous_record_hash`;
- nullable `supersedes_record_hash`;
- `record_hash`.

The timestamp is explicit input. The component does not read a clock or invent a date, which keeps the same input reproducible.

## 8. Hash-chain construction

The hash chain starts from the fixed genesis hash.

For each record:

`record_hash = SHA256(canonical_json(record_without_record_hash))`

The canonical JSON procedure:

1. recursively sorts associative-object keys lexicographically;
2. preserves list order;
3. encodes UTF-8 JSON with unescaped Unicode and slashes;
4. rejects JSON encoding errors;
5. hashes the resulting bytes with SHA-256.

The next record's `previous_record_hash` must equal the preceding record's `record_hash`.

The envelope `head_hash` must equal the final record hash, or the genesis hash when the ledger is empty. `record_count` must equal the number of records.

The chain detects accidental or unauthorized modification when a trusted prior head hash is retained independently. A hash chain alone does not provide signer authentication, non-repudiation, access control, or protection against an attacker who can rewrite the entire ledger and every trusted copy of its head hash.

## 9. Decision revisions

A case may receive a later decision only by appending a new record that explicitly sets `supersedes_record_hash` to the latest record hash for that same case.

The previous record remains in the ledger. The new record does not erase the old decision. The revision chain is validated independently for each case while the global record chain preserves append order across all cases.

A first decision cannot claim to supersede a prior record. A subsequent decision without the exact latest predecessor hash is rejected.

## 10. Validation and failure behavior

Validation checks:

- supported ledger format;
- required record fields and types;
- contiguous sequence numbers beginning at one;
- previous-record hash continuity;
- recomputed record hashes;
- per-case supersession continuity;
- record count;
- final head hash.

Appending to an invalid ledger is prohibited. A rejected append returns diagnostics and does not return a modified ledger as a successful result.

Diagnostic codes:

- `IDV-LED-001`: invalid ledger supplied for append;
- `IDV-LED-002`: review case missing required fields;
- `IDV-LED-003`: malformed review case or non-pending state;
- `IDV-LED-004`: unsupported decision code;
- `IDV-LED-005`: reviewer or rationale missing;
- `IDV-LED-006`: invalid explicit timestamp;
- `IDV-LED-007`: no evidence references;
- `IDV-LED-008`: malformed evidence reference;
- `IDV-LED-009`: first decision incorrectly claims supersession;
- `IDV-LED-010`: missing or incorrect supersession of latest decision;
- `IDV-LED-011`: malformed ledger envelope;
- `IDV-LED-012`: malformed record;
- `IDV-LED-013`: sequence or previous-hash mismatch;
- `IDV-LED-014`: record hash mismatch;
- `IDV-LED-015`: invalid per-case decision revision chain;
- `IDV-LED-016`: count or head-hash mismatch;
- `IDV-LED-017`: malformed evidence reference stored in a ledger record.

## 11. Persistence and concurrency

The domain class `IdentityDecisionLedger` remains an in-memory deterministic record constructor and validator. Durable persistence is implemented separately in:

- `AGI_php/src/Identity/IdentityDecisionLedgerSqlStore.php`;
- `AGI_php/tests/identity_decision_ledger_sql_store.php`;
- `docs/architecture/00AR-04_AL-AR04_IDENTITY_DECISION_LEDGER_SQL_STORE_SPEC.md`.

The first adapter increment provides:

- explicit SQL schema installation and schema-version checking;
- ledger creation without resetting existing data;
- full ledger reconstruction and domain validation on load;
- canonical JSON persistence of complete records;
- SQLite `BEGIN IMMEDIATE` transaction acquisition;
- MySQL/MariaDB `SELECT ... FOR UPDATE` transaction branch;
- expected-head comparison and stale-writer rejection;
- exact persisted-prefix comparison;
- conditional metadata update using previous count and previous head hash;
- rollback on rejected or failed append;
- tamper detection during load.

The SQLite persistence test has passed as an individual GitHub Actions step in run `50359474696`. At the time this contract update was prepared, the documentation validator and later C++ steps in that run had not yet reported terminal conclusions. Therefore the SQL adapter is implemented and SQLite-tested, but the complete workflow is not yet certified by that run.

The following remain unimplemented or unverified:

- demonstrated MySQL/MariaDB integration and concurrency tests;
- two-process SQLite contention test;
- injected failure tests for insert/update/commit rollback paths;
- database permissions or triggers enforcing record immutability against direct SQL writes;
- authenticated reviewer principal binding;
- cryptographic signatures and key rotation;
- external timestamp authority;
- replicated immutable storage;
- independent backup/restore checkpoints.

A hash chain and SQL transaction do not authenticate the reviewer or prevent a privileged database administrator from rewriting all records and all copies of the head hash.

## 12. Test obligations

Focused tests cover:

- empty ledger validation;
- first append;
- genesis link and sequence;
- source evidence digests;
- no source mutation;
- append validation;
- rejection of a second decision without explicit supersession;
- successful superseding decision while preserving history;
- tampered record rejection;
- tampered head rejection;
- missing rationale;
- missing evidence;
- malformed source SHA;
- malformed timestamp;
- impossible calendar dates rejected despite PHP date-parser normalization warnings;
- valid leap-year date accepted;
- unsupported decision code;
- incorrect supersession hash;
- SQL schema installation and version check;
- duplicate ledger creation rejection;
- SQL append and reload through a new connection;
- stale expected-head rejection;
- preservation of superseding decision history after reload;
- detection of out-of-band persisted record tampering.

## 13. AL-AR04-238 gate

A valid decision ledger does not by itself resolve the repository identity graph. AL-AR04-238 remains blocked until:

1. the repository-wide identifier occurrence inventory is complete;
2. reference direction and semantic role are established;
3. every blocking review case has a documented disposition;
4. each disposition is tied to pinned source blob SHAs;
5. migration proposals are independently generated and reviewed;
6. pre/post reference integrity checks pass;
7. the responsible human explicitly authorizes any repository mutation.

No decision recorded by this component automatically satisfies these gates.


## 14. End-to-end governance pipeline fixture

The repository also contains `AGI_php/tests/identity_governance_pipeline.php`, which composes the actual PHP components in sequence:

`DocumentIdentityExtractor → IdentityCandidateRegistry → IdentityReviewEngine → IdentityDecisionLedger`.

The fixture creates two independently pinned source documents with the same declared identifier, confirms that the registry preserves the collision, confirms that the review engine emits a pending human case, and appends a human disposition tied to the exact review evidence snapshot and both source blob SHAs.

The fixture verifies that the final ledger validates and that neither the review engine nor the ledger performs automatic resolution or source mutation. The fixture is registered in GitHub Actions as a separate validation step.

