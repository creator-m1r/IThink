# EXP-93 — Repository document ingestion into SQL memory

**Status:** NOT_STARTED. No local PHP execution or import run is claimed.  
**Execution policy:** local/manual only; do not use GitHub Actions (CL).

| ID | Scenario | Expected result | Status |
|---|---|---|---|
| EXP-93-01 | Install migration 002 on fresh DB | All document tables and indexes exist | NOT_STARTED |
| EXP-93-02 | Install migration 002 twice | Idempotent; no data loss | NOT_STARTED |
| EXP-93-03 | Existing v1 DB receives migration 002 | Existing memory records remain unchanged | NOT_STARTED |
| EXP-93-04 | Missing migration file | Explicit initialization failure | NOT_STARTED |
| EXP-93-05 | Store document snapshot | Full UTF-8 text persisted | NOT_STARTED |
| EXP-93-06 | Wrong content SHA-256 | Snapshot rejected | NOT_STARTED |
| EXP-93-07 | Same path and same current content | UNCHANGED; no duplicate version | NOT_STARTED |
| EXP-93-08 | Same path and changed content | New version appended | NOT_STARTED |
| EXP-93-09 | Read old document version | Exact original text returned | NOT_STARTED |
| EXP-93-10 | Update old version directly | Append-only trigger rejects it | NOT_STARTED |
| EXP-93-11 | Delete old version directly | Append-only trigger rejects it | NOT_STARTED |
| EXP-93-12 | Delete document identity | Trigger rejects it | NOT_STARTED |
| EXP-93-13 | Search document by title | Matching document returned | NOT_STARTED |
| EXP-93-14 | Search document by body text | Matching document returned | NOT_STARTED |
| EXP-93-15 | Source row creation | Source has path and content hash | NOT_STARTED |
| EXP-93-16 | Changed document | New immutable source snapshot is linked | NOT_STARTED |
| EXP-93-17 | Ingestion run summary | Append-only run record created | NOT_STARTED |
| EXP-93-18 | Modify ingestion run | Trigger rejects it | NOT_STARTED |
| EXP-93-19 | Import Markdown fixture | Complete text and metadata persisted | NOT_STARTED |
| EXP-93-20 | Import TXT fixture | Complete text and metadata persisted | NOT_STARTED |
| EXP-93-21 | Invalid UTF-8 file | File rejected and failure recorded | NOT_STARTED |
| EXP-93-22 | Missing import root | Explicit error; no implicit empty success | NOT_STARTED |
| EXP-93-23 | Absolute/traversal import root | Root rejected | NOT_STARTED |
| EXP-93-24 | Symlink pointing outside root | Target not imported | NOT_STARTED |
| EXP-93-25 | Repeat unchanged import | No duplicate document versions | NOT_STARTED |
| EXP-93-26 | Change one source file | Only that document gets a new version | NOT_STARTED |
| EXP-93-27 | Architecture algorithm passport | Classified as algorithm_specification when explicit ID evidence exists | NOT_STARTED |
| EXP-93-28 | Skill package document | Classified as skill_specification | NOT_STARTED |
| EXP-93-29 | Identity extraction | Declarations, filename candidates and body mentions remain distinct | NOT_STARTED |
| EXP-93-30 | Multiple declared IDs | Preserved as unresolved conflict; no canonical selection | NOT_STARTED |
| EXP-93-31 | Document has no declared ID | Imported with NO_DECLARATION state | NOT_STARTED |
| EXP-93-32 | Extractor failure | Full source still retained; diagnostic stored | NOT_STARTED |
| EXP-93-33 | Full docs/skills inventory | Counts reconciled with scanned file set | NOT_STARTED |
| EXP-93-34 | Full local ingestion | Imported/unchanged/failed counts and manifest hash recorded | NOT_STARTED |
| EXP-93-35 | Re-run after full ingestion | No duplicate versions for unchanged files | NOT_STARTED |
| EXP-93-36 | Importer invoked from ordinary Engine startup | No implicit full-repository scan | NOT_STARTED |
| EXP-93-37 | Document text contains an unsupported claim | Stored as source text, not promoted as fact | NOT_STARTED |
| EXP-93-38 | Document references an unverified algorithm | No automatic executable algorithm created | NOT_STARTED |
| EXP-93-39 | Document version changes | Previous version and provenance remain queryable | NOT_STARTED |
| EXP-93-40 | Repository path identity collision | Conflicting path is rejected, not silently merged | NOT_STARTED |

## Acceptance conditions

1. Complete source text and SHA-256 are stored in SQL.
2. Document revisions are append-only and retrievable by version.
3. Source provenance and ingestion runs are persisted.
4. The importer is explicit, bounded to selected roots and idempotent.
5. Identity extraction remains a candidate/evidence operation, not canonical resolution.
6. No content is promoted to a verified fact or executable algorithm merely because it appears in a document.
7. Actual local execution results are recorded before any scenario can leave NOT_STARTED.
