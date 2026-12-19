# EXP-92 — SQL Memory Core v1 validation plan

**Status:** NOT_STARTED. No PHP lint, test runner, migration or CLI execution is claimed.  
**Execution policy:** manual/local only. GitHub Actions (CL) must not be used without explicit owner approval.

| ID | Scenario | Expected result | Status |
|---|---|---|---|
| EXP-92-01 | Install schema in empty SQLite database | All v1 tables and indexes exist | NOT_STARTED |
| EXP-92-02 | Install schema twice | Idempotent, no data loss | NOT_STARTED |
| EXP-92-03 | Register schema migration marker | Exactly one v1 marker | NOT_STARTED |
| EXP-92-04 | Open DB from config | SQLite path and pragmas applied | NOT_STARTED |
| EXP-92-05 | Missing config file | Explicit error | NOT_STARTED |
| EXP-92-06 | Unsupported driver | Explicit error, no fallback | NOT_STARTED |
| EXP-92-07 | Store concept | memory_records + memory_record_versions + memory_concepts | NOT_STARTED |
| EXP-92-08 | Store fact | memory_facts projection is created | NOT_STARTED |
| EXP-92-09 | Store rule | memory_rules projection is created | NOT_STARTED |
| EXP-92-10 | Store algorithm | memory_algorithms projection is created | NOT_STARTED |
| EXP-92-11 | Store skill | memory_skills projection is created | NOT_STARTED |
| EXP-92-12 | Revise a record | New version appended | NOT_STARTED |
| EXP-92-13 | Read an old version | Original payload unchanged | NOT_STARTED |
| EXP-92-14 | Revise a typed rule | Current projection reflects new version | NOT_STARTED |
| EXP-92-15 | Update an old version directly | Trigger rejects update | NOT_STARTED |
| EXP-92-16 | Delete an old version directly | Trigger rejects delete | NOT_STARTED |
| EXP-92-17 | Register source | Separate memory_sources row | NOT_STARTED |
| EXP-92-18 | Add evidence | Separate memory_evidence row with FK | NOT_STARTED |
| EXP-92-19 | Add relation | Separate memory_relations row | NOT_STARTED |
| EXP-92-20 | Record episode | memory_episodes row with content hash | NOT_STARTED |
| EXP-92-21 | Recreate EpisodicBuffer adapter | Earlier episodes remain retrievable | NOT_STARTED |
| EXP-92-22 | Query recent episodes | SQL order is deterministic | NOT_STARTED |
| EXP-92-23 | Query by context hash | Exact context retrieval | NOT_STARTED |
| EXP-92-24 | Store a rule through StructuredStore | SQL versioned record created | NOT_STARTED |
| EXP-92-25 | Recreate StructuredStore adapter | Existing rules remain readable | NOT_STARTED |
| EXP-92-26 | Promote candidate rule | New version/status; old version retained | NOT_STARTED |
| EXP-92-27 | Import legacy rules JSON | Each rule is inserted once | NOT_STARTED |
| EXP-92-28 | Import legacy episodes JSON | Each episode is inserted once | NOT_STARTED |
| EXP-92-29 | Repeat legacy import | No duplicate rules or episodes | NOT_STARTED |
| EXP-92-30 | Empty DB CLI startup | Seed import runs before Engine | NOT_STARTED |
| EXP-92-31 | Non-empty DB CLI startup | Seed JSON is not re-imported | NOT_STARTED |
| EXP-92-32 | Engine tick with SQL repository | Episode and lesson candidate persist | NOT_STARTED |
| EXP-92-33 | Engine reset | Persistent memory survives reset | NOT_STARTED |
| EXP-92-34 | Multiple CLI runs | Episodes from earlier process remain | NOT_STARTED |
| EXP-92-35 | Duplicate episode ID | No silent overwrite; unique ID policy holds | NOT_STARTED |
| EXP-92-36 | Foreign key violation | Write is rejected | NOT_STARTED |
| EXP-92-37 | SQL failure during record transaction | No partial record/version/event | NOT_STARTED |
| EXP-92-38 | Search by title | Matching records returned | NOT_STARTED |
| EXP-92-39 | Search by payload text | Matching records returned | NOT_STARTED |
| EXP-92-40 | Runtime database file | SQLite/WAL/SHM are excluded from Git | NOT_STARTED |
| EXP-92-41 | No domain knowledge in config | Config contains only infrastructure settings | NOT_STARTED |
| EXP-92-42 | No runtime JSON writes | Runtime knowledge changes only in SQL | NOT_STARTED |
| EXP-92-43 | Database backup and restore | Separate procedure and integrity proof required | NOT_STARTED |
| EXP-92-44 | Existing HistoricalKnowledgeRepository | No accidental schema collision or implicit migration | NOT_STARTED |
| EXP-92-45 | Full local PHP lint and test suite | Actual output recorded, no inferred PASS | NOT_STARTED |

## Acceptance conditions

1. All schema tables and foreign keys are present.
2. Runtime CLI uses SQLite-backed EpisodicBuffer and StructuredStore.
3. Legacy JSON is used only for initial seed import into an empty database.
4. Revisions preserve every previous version.
5. A new process can retrieve episodes and rules written by a previous process.
6. No GitHub Actions run is required or permitted by this plan.
7. Every test remains NOT_STARTED until actually executed locally.

| EXP-92-46 | Импорт seed-файлов сохраняет hash источника | memory_sources содержит SHA-256 исходных JSON | NOT_STARTED |
| EXP-92-47 | Связь seed rule → source | memory_record_sources содержит связь | NOT_STARTED |
| EXP-92-48 | Связь seed episode → source | memory_episode_sources содержит связь | NOT_STARTED |
| EXP-92-49 | Повторный импорт | Связи не дублируются | NOT_STARTED |


## Additional migration dependency

EXP-92 now also depends on migration `002_memory_documents.sql` being installed idempotently by `MemoryDatabase::installSchema()`. Full document ingestion is tested separately in EXP-93. Do not mark the document-import workflow complete based on schema creation alone.
