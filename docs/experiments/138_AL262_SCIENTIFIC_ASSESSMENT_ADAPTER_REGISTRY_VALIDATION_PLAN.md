# EXP-138 — AL-262 Scientific Assessment Adapter Registry validation

**Component:** AL-AR04-262 Scientific Assessment Adapter Registry  
**Implementation:** `ScientificAssessmentAlgorithmAdapter`, `ScientificAssessmentAdapterRegistry`, `AlgorithmBackedScientificClaimAssessmentProvider`  
**Status:** NOT_STARTED  
**Execution:** NOT RUN  
**CI:** NOT RUN; do not invoke GitHub Actions without explicit owner approval.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## Objective

Verify explicit versioned adapter binding, missing-capability reporting, required-input gates, identity binding, preservation of delegated outputs and fail-closed handling. This experiment validates adapter software behavior only. It does not validate scientific claims or the scientific correctness of the delegated algorithms.

## Focused harness

`AGI_php/tests/al262_scientific_assessment_adapter_registry.php` contains 22 authored assertions covering:
- exact dimension resolution;
- missing dimension enumeration;
- algorithm identity/version manifest;
- fail-closed missing adapter and required context;
- preservation of PASS, FAIL, findings, evidence references, assumptions and limitations;
- unknown status and malformed evidence references;
- conflicting adapter identity;
- adapter exceptions;
- invalid dimension, invalid interface and empty identity/version.

Harness status: authored, NOT RUN.

## Full 40-scenario validation

Use the 40 scenarios in the AL-262 architecture document. Each execution record must include scenario ID, fixture hash, exact source commit SHA, PHP version, command, stdout/stderr, exit status, adapter identity/version and output digest.

Additional integration fixtures are required for:
- AL-030 lineage projection with unresolved nodes and incomplete lineage;
- AL-181 protocol audit with known deviations;
- AL-231 competing-hypothesis matrix with coder disagreements and missing cells;
- EvidenceGroundedInferenceEngine with verified/unverified premises and rule evidence;
- AL-182 event references;
- AL-260 same-data reproduction evidence;
- a specification-only algorithm explicitly rejected as an executable adapter.

## Acceptance criteria

- All ten dimensions are enumerable, whether bound or missing.
- No missing adapter or missing input returns PASS.
- Adapter identity and version are bound to registry metadata.
- All negative and indeterminate outcomes remain visible.
- Evidence references are preserved and then independently validated by AL-261.
- A specification-only algorithm cannot be registered as if it were an executable implementation.
- No scientific claim is marked true by the adapter provider.
- No experiment, authorization, event write or knowledge promotion occurs.

No GitHub Actions or CI is run as part of this plan.
