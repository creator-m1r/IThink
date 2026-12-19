# EXP-95 — SQL-driven algorithm passport structuring

**Status:** NOT_STARTED. No local PHP lint, migration execution or test execution is claimed.  
**Execution policy:** manual/local only. GitHub Actions (CL) prohibited without explicit owner approval.

| ID | Scenario | Expected result | Status |
|---|---|---|---|
| EXP-95-01 | Install migration 004 on fresh DB | Profile, field, alias, candidate and field tables exist | NOT_STARTED |
| EXP-95-02 | Install migration 004 twice | Idempotent; seeded rows are not duplicated | NOT_STARTED |
| EXP-95-03 | Existing DB with migrations 001–003 | Migration 004 adds structuring layer without rewriting prior rows | NOT_STARTED |
| EXP-95-04 | Missing migration file | Initialization fails explicitly | NOT_STARTED |
| EXP-95-05 | Read profile by key/version | Exact immutable profile returned | NOT_STARTED |
| EXP-95-06 | Read field definitions | Stable order and required flags returned | NOT_STARTED |
| EXP-95-07 | Read heading aliases | Mapping comes from SQL, not PHP dictionary | NOT_STARTED |
| EXP-95-08 | Unknown profile version | Structurer rejects request | NOT_STARTED |
| EXP-95-09 | Unknown alias heading | Heading reported unmapped | NOT_STARTED |
| EXP-95-10 | Russian uppercase heading | Unicode normalization resolves seeded alias | NOT_STARTED |
| EXP-95-11 | Heading with trailing colon | Generic heading normalization resolves alias | NOT_STARTED |
| EXP-95-12 | English heading | English alias resolves field | NOT_STARTED |
| EXP-95-13 | Extraction with no review | Not included in candidate | NOT_STARTED |
| EXP-95-14 | Latest review REJECTED | Not included in candidate | NOT_STARTED |
| EXP-95-15 | Latest review NEEDS_REVISION | Not included in candidate | NOT_STARTED |
| EXP-95-16 | Latest review DEFERRED | Not included in candidate | NOT_STARTED |
| EXP-95-17 | Latest review ACCEPTED_FOR_STRUCTURING | Eligible for mapping | NOT_STARTED |
| EXP-95-18 | Earlier accepted, later rejected | Latest decision governs eligibility | NOT_STARTED |
| EXP-95-19 | Source document ID mismatch | Candidate persistence rejected | NOT_STARTED |
| EXP-95-20 | Source document version mismatch | Candidate persistence rejected | NOT_STARTED |
| EXP-95-21 | Source content hash mismatch | Candidate persistence rejected | NOT_STARTED |
| EXP-95-22 | Extraction belongs to another document | Candidate persistence rejected | NOT_STARTED |
| EXP-95-23 | Extraction belongs to another version | Candidate persistence rejected | NOT_STARTED |
| EXP-95-24 | Altered field body | Candidate persistence rejected | NOT_STARTED |
| EXP-95-25 | Altered field hash | Candidate persistence rejected | NOT_STARTED |
| EXP-95-26 | Unknown field key | Candidate persistence rejected | NOT_STARTED |
| EXP-95-27 | Wrong value kind | Candidate persistence rejected | NOT_STARTED |
| EXP-95-28 | Required profile field absent | Missing field reported | NOT_STARTED |
| EXP-95-29 | All required fields mapped | Profile completeness flag true, without scientific claim | NOT_STARTED |
| EXP-95-30 | Multiple headings map to same field | Every occurrence retained in order | NOT_STARTED |
| EXP-95-31 | Same accepted source set processed twice | Same candidate ID; second call UNCHANGED | NOT_STARTED |
| EXP-95-32 | New review decision changes accepted set | New candidate revision; old candidate unchanged | NOT_STARTED |
| EXP-95-33 | Candidate row UPDATE | Append-only trigger rejects update | NOT_STARTED |
| EXP-95-34 | Candidate row DELETE | Append-only trigger rejects delete | NOT_STARTED |
| EXP-95-35 | Candidate field UPDATE | Append-only trigger rejects update | NOT_STARTED |
| EXP-95-36 | Candidate field DELETE | Append-only trigger rejects delete | NOT_STARTED |
| EXP-95-37 | Candidate readback | Fields and exact extraction IDs preserved | NOT_STARTED |
| EXP-95-38 | Candidate completeness | Explicitly distinct from verification | NOT_STARTED |
| EXP-95-39 | Candidate promotion | No automatic insert into memory_algorithms | NOT_STARTED |
| EXP-95-40 | Candidate execution | execution_authorized remains false | NOT_STARTED |
| EXP-95-41 | Existing algorithm/skill tables | Reused later; no duplicate typed tables | NOT_STARTED |
| EXP-95-42 | Profile extension | New version/data rows; no PHP knowledge dictionary edit | NOT_STARTED |
| EXP-95-43 | Repeated profile migration | No duplicate profile/field/alias rows | NOT_STARTED |
| EXP-95-44 | Parser version provenance | Parser key/version persisted | NOT_STARTED |
| EXP-95-45 | Full repository structuring | Only reviewed eligible source spans considered | NOT_STARTED |
| EXP-95-46 | PHP lint and manual tests | Actual results recorded after local execution | NOT_STARTED |
| EXP-95-47 | GitHub Actions policy | No CL workflow invoked | NOT_STARTED |
| EXP-95-48 | Review decision changes for an unmapped heading | Candidate identity/revision changes because every latest review state is fingerprinted | NOT_STARTED |
| EXP-95-49 | Review changes during candidate persistence | Transactional recheck rejects stale acceptance | NOT_STARTED |

## Acceptance conditions

1. Profile definitions and heading aliases are SQL data.
2. Every field points to an exact reviewed extraction and source document version.
3. Repository persistence independently revalidates provenance and source text.
4. Candidates and candidate fields are append-only.
5. Changed review decisions create new candidate revisions, not in-place edits.
6. Completeness is not treated as correctness, verification, activation or execution authorization.
7. All 49 scenarios remain NOT_STARTED until manually executed and recorded.
