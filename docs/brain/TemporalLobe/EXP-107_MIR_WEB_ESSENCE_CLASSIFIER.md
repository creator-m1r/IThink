# EXP-107 — Ported MIR Web essence classification

**Source:** `creator-m1r/mir_web:Rita/docs/06-WORLD-GRAPH.md`  
**Implementation:** `AGI_php/src/Brain/TemporalLobe/EntityEssenceClassifier.php`  
**Status:** code and local test authored; NOT_STARTED until executed.  
**GitHub Actions:** do not run.

## Source principle

Rita distinguishes essential, typical and accidental traits:
- essential traits define whether a concept can apply;
- typical traits describe common but non-mandatory characteristics;
- accidental traits do not determine identity.

The IThink port keeps that distinction explicit and returns one candidate classification per concept. It does not merge entity identities or choose one global winner.

## Contract

Input:
- concept identifier;
- ordered trait definitions;
- explicit observations with status `OBSERVED`, `ABSENT` or `UNKNOWN`.

Supported operators:
- `exists`;
- `equals`;
- `in`;
- numeric `min`, `max`, inclusive `range`.

Output:
- `MATCH`: every essential trait is explicitly satisfied;
- `REJECT`: at least one essential trait is explicitly contradicted;
- `INDETERMINATE`: no essential contradiction exists, but at least one essential trait is unknown or lacks a compatible typed value.

Typical mismatches are reported but do not reject identity. Accidental traits are reported as ignored for identity. Missing observations never become negative facts. Numeric comparisons do not perform unit conversion; callers must provide values in the same declared unit.

## Manual test

```bash
php AGI_php/tests/essence_classifier.php
```

## Acceptance scenarios

1. All essential traits satisfied → MATCH.
2. One essential trait contradicted → REJECT.
3. Essential observation missing → INDETERMINATE.
4. Explicit UNKNOWN → INDETERMINATE.
5. Explicit ABSENT satisfies an expected absence.
6. Typical trait mismatch does not reject identity.
7. Accidental trait mismatch does not reject identity.
8. Inclusive numeric range accepts boundary values.
9. Invalid numeric/unit input remains UNKNOWN.
10. Unsupported trait kind/operator is rejected as invalid input.
11. Input order is preserved in the per-trait report.
12. The classifier never merges entities or promotes knowledge.

No test execution is claimed.

## Local execution (2026-12-20)

`php AGI_php/tests/essence_classifier.php` executed locally on PHP 8.5.10 and returned `PASS: MIR Web essence classification semantics.` (EXIT 0). This is a local run, not CI; GitHub Actions were not used.
