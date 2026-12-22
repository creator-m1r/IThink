# EXP-139 — AL-263 AL-231 Competing Hypothesis Adapter validation

**Component:** AL-AR04-263  
**Delegated algorithm:** AL-AR04-231 `CompetingHypothesisMatrixAnalyzer`  
**Adapter:** `AL231CompetingHypothesisAssessmentAdapter`  
**Status:** NOT_STARTED  
**Harness:** `AGI_php/tests/al263_al231_competing_hypothesis_adapter.php`  
**Assertions:** 17 authored; NOT RUN  
**CI:** NOT RUN; do not invoke GitHub Actions without explicit owner approval.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## Objective

Verify that AL-263 connects the existing AL-231 matrix analyzer to AL-261 without duplicating matrix logic, changing evidence identity/version, trusting caller-supplied evidence authority fields, or implying that a complete coded matrix confirms the focal claim.

This is a software integration experiment. It does not validate scientific claims, the correctness of reviewer coding, or the scientific validity of AL-231's conceptual method.

## Focused harness coverage

The 17 authored assertions cover:
- delegated algorithm identity/version and required context;
- complete matrix yields CONCERN, never PASS;
- exact evidence version preservation;
- no-winner/no-ranking boundary;
- missing matrix cell and coder disagreement;
- unknown evidence version rejection;
- focal claim/hypothesis mismatch rejection;
- preservation of unverified evidence status;
- AL-262 registry/provider invocation and identity binding.

Harness status: authored, NOT RUN.

## Full 40-scenario validation

Use all T263 scenarios in the AL-263 architecture document. Record each execution with:
- scenario ID;
- exact repository commit SHA;
- PHP version and platform;
- exact command;
- fixture digest;
- stdout and stderr;
- exit status;
- AL-231 algorithm version;
- AL-263 adapter version;
- canonical evidence-bundle digest;
- matrix version digest;
- output digest.

Additional integration fixtures:
1. Verified, unverified, disputed, rejected and unknown evidence statuses.
2. Missing, stale, duplicate and mismatched evidence versions.
3. Multiple coders with agreement and disagreement.
4. Unknown, neutral, not-applicable and missing matrix cells.
5. Contradictions against focal and alternative hypotheses.
6. Incomplete predictions/falsifiers on focal and alternative hypotheses.
7. Multiple declared source-independence groups and shared lineage.
8. AL-261 normalization of exact evidence references and bounded provider status.
9. AL-261 aggregate verdict with the remaining nine dimensions unbound.
10. Attempted provider status escalation to PASS (must remain impossible through this adapter).

## Acceptance criteria

- AL-231 remains the sole matrix algorithm.
- Every relation references an exact evidence ID/version in AL-261's canonical bundle.
- Evidence review status, provenance and source-independence group come from the canonical bundle.
- Focal hypothesis exactly matches the AL-261 claim snapshot.
- Missing cells, unknown values and coder disagreements remain visible.
- Complete matrix returns CONCERN and never PASS.
- Contradictions do not automatically falsify hypotheses.
- No ranking, probability, winner, experiment execution, authorization or knowledge promotion occurs.

No GitHub Actions or CI is run as part of this plan.
