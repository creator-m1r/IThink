# Experiment AL120-PILOT-001 — typed parameter binding and constraint validation

**Date:** 2026-12-15  
**Target:** AL-AR04-120 and practical Algorithm 34.  
**Status:** deterministic reference-harness pilot; synthetic fixtures only.  
**No-simplification rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Question

Can a predefined parameterized schema bind concrete values and distinguish valid instances, incomplete instances, type errors, out-of-domain inputs, constraint violations and decisions that must abstain because measurement uncertainty overlaps the decision boundary?

This experiment does not test automatic invariant discovery, sequence mining, causal inference, human cognition or generalization to real production data.

## 2. Scope boundary

The harness tests the AL-120 portion only:
- required-slot detection;
- finite numeric type checks;
- supported unit handling and conversion to millimetres;
- observed-domain checks;
- explicit constraints;
- uncertainty-aware decision output;
- preservation of missing values and original source values.

The schema is supplied in advance. The program does not infer its slots, ranges, invariants, dependencies or context applicability. Therefore this is not yet a full AL-119 → AL-098 → AL-120 end-to-end test.

## 3. Fixture

The synthetic task is a dimensional inspection. A measurement is compared with a limit using an explicit comparator and measurement uncertainty.

The fixture contains 12 cases:
- valid acceptance;
- valid rejection;
- interval overlapping the limit;
- centimetre-to-millimetre conversion;
- missing limit;
- value outside the observed domain;
- negative uncertainty;
- unsupported comparator;
- unvalidated context;
- mass unit supplied to a length schema;
- uncertainty greater than the limit;
- missing uncertainty.

Expected results are stored before execution in `tools/experiments/fixtures/al120_pilot_cases.json`. The provisional schema is stored in `tools/experiments/fixtures/al120_pilot_schema.json`.

## 4. Decision semantics

For measurement (x), uncertainty (u), limit (L), the interval is ([x-u, x+u]).

For comparator `<`:
- ACCEPT only if (x+u < L);
- REJECT only if (x-u ge L);
- otherwise ABSTAIN.

For comparator `<=`:
- ACCEPT only if (x+u le L);
- REJECT only if (x-u > L);
- otherwise ABSTAIN.

The harness never resolves an overlapping interval by guessing. This is a deliberately conservative decision rule for the pilot, not a universal metrology standard.

## 5. Execution

Run from the repository root:

```bash
python3 tools/experiments/al120_pilot.py \
  --schema tools/experiments/fixtures/al120_pilot_schema.json \
  --cases tools/experiments/fixtures/al120_pilot_cases.json
```

Machine-readable output:

```bash
python3 tools/experiments/al120_pilot.py \
  --schema tools/experiments/fixtures/al120_pilot_schema.json \
  --cases tools/experiments/fixtures/al120_pilot_cases.json \
  --json
```

No third-party Python package is required.

## 6. Recorded result

**Local reference execution:** 12/12 expected outcomes matched; process exit code 0.

| Case | Expected | Actual |
|---|---|---|
| T01_VALID_ACCEPT | ACCEPT | ACCEPT |
| T02_VALID_REJECT | REJECT | REJECT |
| T03_BOUNDARY_UNCERTAIN | ABSTAIN | ABSTAIN |
| T04_UNIT_CONVERSION | ACCEPT | ACCEPT |
| T05_MISSING_LIMIT | INCOMPLETE | INCOMPLETE |
| T06_OUT_OF_DOMAIN | OUT_OF_DOMAIN | OUT_OF_DOMAIN |
| T07_NEGATIVE_UNCERTAINTY | CONSTRAINT_VIOLATION | CONSTRAINT_VIOLATION |
| T08_UNKNOWN_COMPARATOR | INVALID_TYPE | INVALID_TYPE |
| T09_WRONG_CONTEXT | OUT_OF_DOMAIN | OUT_OF_DOMAIN |
| T10_DIMENSION_MISMATCH | INVALID_TYPE | INVALID_TYPE |
| T11_UNCERTAINTY_EXCEEDS_LIMIT | CONSTRAINT_VIOLATION | CONSTRAINT_VIOLATION |
| T12_MISSING_UNCERTAINTY | INCOMPLETE | INCOMPLETE |

This confirms only that the reference harness returns the expected labels for the fixed synthetic cases. It is not independent validation of AL-120, the schema, the measurement rule or the broader IThink architecture.

## 7. Known limitations and defects intentionally not hidden

1. The schema's `observed_range` is a fixture boundary, not a physically established admissible range.
2. Unit conversion is limited to mm, cm and m; it is not a general dimensional-analysis engine.
3. The fixture's unit dimension map is illustrative and does not implement a full unit ontology.
4. The constraint set is small and explicitly coded; it is not a generic constraint solver.
5. The test data are synthetic and hand-authored.
6. No human inter-rater assessment has been conducted.
7. No randomized or unseen real-world sample has been tested.
8. No automatic discovery from AL-119 sequences or AL-098 invariant candidates is implemented here.

## 8. Next experiment

Build a separate AL-119/AL-098 fixture with multiple source sequences and annotated structural correspondences. Require the system to propose, not silently assert, invariant and parameter candidates. Compare those proposals with a pre-registered reference annotation, preserve competing parameterizations, and only then pass accepted candidates to this AL-120 binding harness.

## 9. Reproducibility record

- Harness: `tools/experiments/al120_pilot.py`
- Schema: `tools/experiments/fixtures/al120_pilot_schema.json`
- Cases: `tools/experiments/fixtures/al120_pilot_cases.json`
- Schema status: `PROVISIONAL`
- Expected outcomes: embedded in the case fixture.
- Result: 12 passed, 0 failed.
- Execution environment: assistant-side Python 3; no repository CI run claimed.
