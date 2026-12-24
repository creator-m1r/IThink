# AL-AR04-661 — Recovery Evidence Gate Evaluator

**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.  
**Component:** `RecoveryEvidenceGateEvaluator`.

## Purpose

AL-661 combines three independently produced evidence reports over one exact dependency inventory:
1. AL-656 dependency closure;
2. AL-657 source-object retrieval and payload SHA-256 verification;
3. AL-660 domain-to-reader route coverage.

The evaluator checks each report's own canonical fingerprint and verifies that all reports refer to the same inventory. It also checks that AL-657 is bound to the exact AL-656 closure fingerprint.

## Evaluation algorithm

1. Recompute the canonical inventory SHA-256.
2. Remove each report's fingerprint field and recompute its SHA-256 using the same canonical serializer used by its producer.
3. Validate report format identifiers and each report's inventory digest.
4. Require the AL-657 closure digest to equal the validated AL-656 closure fingerprint.
5. Require the AL-657 requested count to equal the closure node count and verified count.
6. Require every source verification count to indicate exact object retrieval and payload hash match; every failure/unverified count must be zero.
7. Require the exact AL-657 complete-review status and AL-660 complete-review route-coverage status.
8. Require AL-660 to retain its non-reading semantics: it must state that no objects were read and that availability/integrity were not verified by that audit.
9. Preserve every upstream limitation, except AL-656's two expected pre-AL-657 limitations about source availability and content rehashing.
10. Preserve upstream inventory incompleteness, unresolved dependencies and findings.
11. Emit a fingerprinted evidence-gate report.

## Status interpretation

- `EVIDENCE_GATE_INPUT_INVALID`: a format, fingerprint, or cross-report inventory/closure binding is invalid.
- `EVIDENCE_GATES_NOT_SATISFIED`: inputs are structurally bound but one or more evidence requirements or upstream limitations remain unresolved.
- `EVIDENCE_GATES_SATISFIED_REVIEW_REQUIRED`: route coverage and exact source reads/hash checks are mutually consistent for the supplied closure and inventory. This is not restore readiness.

## Non-claims and authority boundary

Even a satisfied evidence gate does not prove durable storage, historical completeness, independent receipt authenticity, backup recoverability, or safe replay. A successful read proves only that the exact object bytes were retrieved and matched their claimed SHA-256 during this attempt.

The evaluator never mutates stores, selects a recovery point, authorizes restoration, authorizes execution, or enables automatic replay. Human review remains mandatory.

## Validation

Thirteen standalone assertions cover a complete evidence path, count agreement, durability/authenticity non-claims, report fingerprint tampering, cross-inventory mismatch, missing object refusal, and non-authority semantics. Test registered in the common runner.

PHP lint/runtime tests and GitHub Actions have not been executed.
