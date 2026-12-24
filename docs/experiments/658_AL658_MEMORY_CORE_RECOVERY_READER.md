# EXP-658 — Concrete SQLite Memory Core Recovery Reader

**Status:** implementation and integration fixture published; runtime validation not executed.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.

AL-658 implements the first concrete AL-657 source adapter for `long_term_memory`. It resolves `memory-record:<record_id>@<version_no>` with `getRecord(record_id, version_no)`, verifies the full stored content hash, validates dependency provenance metadata, and returns canonical payload bytes with only `dependency_metadata` removed.

The full-record hash and dependency-payload hash are separate checks. A historical immutable revision is requested by its explicit version even when a newer revision exists. The adapter does not silently substitute the current version.

The test fixture uses the repository's actual SQLite schema and creates two immutable revisions. Twelve assertions are authored. PHP lint/tests and GitHub Actions were not run.

This adapter covers only `long_term_memory`; no availability claim is made for the other five domains.
