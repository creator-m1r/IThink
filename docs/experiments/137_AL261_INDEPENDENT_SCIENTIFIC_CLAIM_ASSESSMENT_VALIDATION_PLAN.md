# EXP-137 — AL-261 Independent Scientific Claim Assessment validation

**Component:** AL-AR04-261 Independent Scientific Claim Assessment  
**Implementation:** `AGI_php/src/IndependentScientificClaimAssessment.php`  
**Status:** NOT_STARTED  
**Execution status:** NOT RUN  
**CI status:** NOT RUN. Do not start GitHub Actions or CI without explicit owner approval.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## Objective

Verify that AL-261 assesses the support for a versioned scientific claim without conflating computational reproduction, measurement validity, causal identification, independent replication, generalization and truth. Verify that every dimension delegates to an existing algorithm adapter, every PASS is bound to versioned VERIFIED evidence, and no knowledge or experiment state is mutated.

## Required adapters

The full integration fixture must use explicit, version-pinned adapters:
- AL-123 causal question operationalization and estimand compilation;
- AL-037 cross-study evidence synthesis and applicability;
- AL-053 experimental fidelity, measurement, uncertainty, sampling and causal assessment;
- AL-054 contradiction and confidence calibration;
- AL-070 decision-grade evidence boundaries;
- AL-231 competing-hypothesis matrix and counterevidence;
- AL-239 independent replication synthesis;
- AL-260 report trust/attestation verification.

The adapter must call existing implementations or their documented workflow. A placeholder provider returning PASS is not an integration test.

## Required fixtures

1. A versioned claim with operational definitions, scope, predictions and falsifiers.
2. A canonical AL-260 report with correct digest and independently witnessed/signed attestation.
3. At least one immutable primary evidence item with resolvable provenance.
4. Evidence items with VERIFIED, UNVERIFIED, DISPUTED and REJECTED statuses.
5. Multiple evidence items sharing a source-independence group.
6. Contradictory evidence and at least two live competing hypotheses.
7. Measurement uncertainty including systematic and random components.
8. A causal claim fixture with explicit estimand, DAG, assumptions, confounders and sensitivity evidence.
9. A non-causal claim fixture where causal identification is explicitly not applicable.
10. A confirmatory assessment plan frozen before result review and a separate exploratory plan.
11. Provider outputs for PASS, CONCERN, FAIL, INDETERMINATE, malformed and exception paths.
12. A signed report envelope whose digest differs from the supplied AL-260 report, to test binding.

## Acceptance criteria

- All 40 T261 scenarios have fixture IDs, expected results, observed results and evidence pointers.
- AL-260 report digest is recomputed and external attestation binds the exact digest.
- The AL-260 report is counted only as computational reproduction, never as independent new-data replication.
- Claim statement, type, scope, operational definitions, predictions and falsifiers are version-pinned.
- All ten assessment dimensions are present in every complete assessment.
- Each provider has an identity and version.
- Every provider evidence reference resolves to exact evidence ID/version.
- PASS references only VERIFIED evidence items.
- Unknown source independence is not treated as independence.
- Causal claims cannot bypass causal identification.
- P-value threshold alone cannot yield PASS.
- Contradictions, uncertainty, assumptions, exclusions and limitations are retained.
- Verdicts do not state absolute truth, causal certainty without identification, or universal generalization.
- No knowledge promotion, authorization, event write or experiment execution occurs.
- The canonical report digest independently recomputes.

## Current harness

`AGI_php/tests/al261_independent_scientific_claim_assessment.php` contains 31 authored preflight assertions for required claim fields, AL-260 schema/digest/epistemic boundary, mandatory external attestation, evidence package shape, duplicate versions, independence metadata, evidence status, confirmatory-plan freeze, provider reference binding, provider exceptions, verdict reduction and no-promotion claims. It is NOT RUN and uses fixture adapters; it does not prove scientific assessment validity.

## Execution record requirements

Record PHP version, SAPI, extensions, OS/kernel, exact commit SHA, command, stdout/stderr, exit status, fixture hashes, provider versions, attestation trust-root ID and final report digest. A missing runtime or dependency is NOT RUN, not PASS.

Suggested manual command after identifying a compatible PHP runtime:

```bash
php AGI_php/tests/al261_independent_scientific_claim_assessment.php
```

No GitHub Actions or CI is invoked by this plan.


## AL-231 report artifact handoff (added in AL-264)

- A valid AL-231 report is retained under `dimension_assessments[].algorithm_artifacts.al231_matrix_report`.
- Artifact retention is limited to provider ID `AL-AR04-231`, provider version `1.0.0`, supported report version, exact `NO_HYPOTHESIS_SELECTED` decision, `execution_authorized=false`, `ranking=null`, and `probabilities=null`.
- An invalid or mis-scoped artifact downgrades the dimension to `INDETERMINATE` and is not retained.
- The full report must remain available to AL-264; the normalized AL-261 output must not reduce it to findings and evidence references only.
- Test coverage for valid pass-through and invalid-artifact rejection is authored in the AL-261 harness. The harness remains NOT RUN.
