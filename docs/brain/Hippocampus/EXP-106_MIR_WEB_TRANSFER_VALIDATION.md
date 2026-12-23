# EXP-106 — MIR Web / Rita transfer adapter validation

**Parent:** MIR Web → IThink knowledge transfer audit  
**Implementation:** `CandidateAdmissionPolicy`, `CandidatePackageImporter`  
**Status:** test code authored; all scenarios NOT_STARTED until locally executed.  
**GitHub Actions:** forbidden.

## Test command

```bash
php AGI_php/tests/candidate_package_importer.php
```

## Scenarios

1. Accept only `unified-candidate-transfer/1`.
2. Reject unknown transfer versions.
3. Reject packages with `ready=true`.
4. Reject packages explicitly marked `reviewable=false`.
5. Require candidate identity.
6. Require book, quote, scope and sorting rule.
7. Reject unsupported candidate status.
8. Require source URL, final URL, title, format and extraction version.
9. Require position, entities, relations and basis references as arrays.
10. Preserve source candidate status separately from IThink admission status.
11. Force IThink lifecycle status to `candidate`.
12. Force execution status to `NOT_EXECUTABLE`.
13. Preserve quote, entities, relations, scope, basis references and decisions.
14. Derive deterministic candidate and source IDs.
15. Import one candidate into `memory_records`.
16. Link the record to a source row in `memory_sources`.
17. Re-import identical package without creating another record.
18. Reject deterministic ID collision with different canonical content.
19. Keep candidate payload review-required.
20. Do not create active graph relations or executable algorithms during import.

## Acceptance

All scenarios must pass in a local SQLite database initialized from the current IThink migrations 001–008. The test must confirm candidate status and source linkage directly from SQL. A successful import is not a successful knowledge admission. No local execution is claimed yet.

## Local execution (2026-12-20)

`php AGI_php/tests/candidate_package_importer.php` executed locally on PHP 8.5.10 and returned `PASS: MIR Web candidate import, provenance, quarantine and idempotency checks.` (EXIT 0). This is a local run, not CI; GitHub Actions were not used.
