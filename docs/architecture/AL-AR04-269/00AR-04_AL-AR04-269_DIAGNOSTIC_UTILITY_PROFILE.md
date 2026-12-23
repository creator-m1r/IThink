# AL-AR04-269 — Deterministic Diagnostic Utility Profile

**Identifier:** AL-AR04-269  
**Owner procedure:** AL-AR04-123-05 — assess diagnostic utility after candidate construction and discriminability analysis.  
**Level:** L1 deterministic weighted coverage profile over an explicitly declared finite hypothesis-pair universe.  
**Status:** implementation authored; preflight harness NOT RUN; EXP-145 NOT_STARTED.  
**Parents:** AL-266 typed pairwise prediction map; AL-267 experiment candidate space; AL-268 conditional discriminability assessment.  
**Normative rule:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Purpose

AL-269 evaluates a narrowly defined diagnostic-utility question: what share of an explicitly declared decision-relevance weight over competing hypothesis pairs is separable for each candidate under the exact AL-268 assessment?

This component deliberately does not claim to compute expected information gain. AL-266 does not supply likelihood functions; AL-268 does not supply calibrated outcome distributions; and the AL-267 candidate declarations do not establish probability models. Without outcome likelihoods and a declared prior/decision model, entropy reduction and expected information gain are not identified.

Instead, AL-269 computes deterministic weighted pair coverage. A researcher or accountable decision process supplies positive weights expressing the relative decision relevance of each exact hypothesis pair. These weights are not probabilities, priors, posterior values, frequencies or likelihoods. Their source and decision context are mandatory and preserved.

## 2. Position in AL-123

1. AL-265 preserves disagreement evidence and creates a versioned research-intake packet.
2. AL-266 maps explicit typed predictions and hypothesis pairs.
3. AL-267 compiles explicit experiment and observation candidates.
4. AL-268 assesses numeric interval separability under explicit candidate-specific measurement contracts.
5. AL-269 profiles declared decision-relevance-weighted pair coverage.
6. AL-123-06 must separately assess model adequacy and misspecification.
7. AL-123-07 may later perform robust ranking only after prerequisite profiles and their assumptions are available.
8. AL-123-08 owns safety, reversibility and authority decisions.
9. AL-123-09 owns protocol preregistration.

AL-269 neither replaces nor bypasses later procedures.

## 3. Inputs and provenance

### 3.1 AL-267 candidate space

Required format: `ithink.al123-experiment-candidate-space/1`. The component recomputes the canonical SHA-256 digest and preserves exact candidate IDs and candidate operational constraints.

### 3.2 AL-268 discriminability assessment

Required format: `ithink.al123-discriminability-assessment/1`, algorithm identity AL-AR04-268. Its canonical digest is recomputed. The assessment must reference the exact AL-267 candidate-space digest and exact AL-266 map digest.

### 3.3 AL-266 pair map

Required format: `ithink.al123-pairwise-prediction-map/1`, algorithm identity AL-AR04-266. Its canonical digest is recomputed and its digest must match both AL-267 and AL-268 provenance links. Pair identities include exact hypothesis IDs and versions.

The stable pair key is:

`PAIR-` + first 24 lowercase hexadecimal characters of SHA-256(`left_id@left_version` + NUL + `right_id@right_version`).

Pair orientation is inherited from AL-266 and is not reordered.

### 3.4 Decision relevance contract

Required fields:
- `decision_context_id`: stable identifier for the decision context;
- `decision_context_description`: explicit human-readable description;
- `weight_basis_ref`: provenance reference for the basis used to assign pair weights;
- `pair_relevance_weights`: exact map from every pair key in the AL-266 pair universe to a finite positive numeric weight.

The weight map must cover exactly the complete pair universe: no missing pairs and no extra/unknown pair IDs. Values are relative decision-relevance weights only. They are not required to sum to one; the coverage ratio is scale-invariant.

The component cannot validate the substantive correctness or independence of the weight basis reference. A reference is provenance, not attestation.

## 4. Pair classification and calculation

For candidate c and hypothesis pair p:
- `SEPARABLE_WITHIN_DECLARED_MEASUREMENT_MODEL` from AL-268 contributes its declared pair weight to separable coverage.
- `OVERLAPPING_OBSERVABLE_RANGES` contributes to non-discriminating weight.
- `INDETERMINATE` contributes to indeterminate weight.
- `NOT_ASSESSED`, including a missing AL-268 pair result, contributes to not-assessed weight.

Let w(p) be the explicit positive decision-relevance weight and W the sum over the complete pair universe.

`weighted_pair_coverage_ratio(c) = sum(w(p) for separable pairs) / W`.

The ratio is a descriptive share of declared pair relevance whose numeric predictions are separable under the AL-268 model. It is not probability of success, expected information gain, probability of choosing the true hypothesis, or a calibrated estimate of future decision quality.

The component preserves all four weight partitions:
- separable;
- overlapping/non-discriminating;
- indeterminate;
- not assessed.

It never treats unknown or missing pairs as covered.

## 5. Candidate operational constraints

For each candidate, AL-269 preserves the AL-267 declarations:
- availability;
- permission state and required permissions;
- safety state;
- resource requirements;
- reversibility.

Diagnostic utility and operational actionability are separate dimensions. A candidate may have high declared pair coverage while unavailable, unsafe, unauthorized or infeasible. AL-269 does not collapse these dimensions into a scalar and does not infer that a candidate may be executed.

Resource requirements are preserved as structured declarations. This component does not convert heterogeneous resource quantities into money, normalize incomparable units, estimate opportunity cost, or calculate cost-effectiveness.

## 6. Status vocabulary

Per candidate:
- `ALL_DECLARED_PAIR_WEIGHT_COVERED_WITHIN_AL268_MODEL`: all pair weights are covered by AL-268 separability results.
- `DECLARED_PAIR_COVERAGE_HAS_NON_DISCRIMINATING_PAIRS`: at least one pair has overlapping observable ranges and no pair remains indeterminate or unassessed.
- `PARTIALLY_UNRESOLVED_DECLARED_PAIR_COVERAGE`: at least one pair is indeterminate or not assessed.

These are coverage descriptions, not candidate rankings or recommendations.

## 7. Forty implementation procedures

1. Validate the AL-267 candidate-space format.
2. Validate the AL-268 discriminability-assessment format.
3. Validate the AL-268 algorithm identity.
4. Validate the AL-266 prediction-map format.
5. Validate the AL-266 algorithm identity.
6. Validate candidate-space digest syntax.
7. Recompute the AL-267 canonical digest.
8. Validate AL-268 assessment digest syntax.
9. Recompute the AL-268 canonical digest.
10. Validate AL-266 map digest syntax.
11. Recompute the AL-266 canonical digest.
12. Verify AL-268 references the exact AL-267 candidate-space digest.
13. Verify AL-268 references the exact AL-266 map digest.
14. Verify AL-267 references the exact AL-266 map digest.
15. Validate candidate-space and assessment collection structures.
16. Validate decision-context identity.
17. Validate decision-context description.
18. Require provenance reference for the weight basis.
19. Validate the decision-relevance weight map structure.
20. Require finite positive numeric weights.
21. Build the exact pair universe from AL-266.
22. Preserve both hypothesis IDs and versions for every pair.
23. Derive stable pair IDs using version-pinned identities.
24. Reject duplicate pair identities.
25. Require exact equality between weighted pair IDs and the pair universe.
26. Require a positive finite total weight.
27. Index AL-268 assessments by candidate ID.
28. Reject duplicate or malformed assessment candidate IDs.
29. Preserve every AL-267 candidate.
30. Match candidate assessments by exact candidate ID.
31. Match each AL-268 pair result to the exact AL-266 pair identity.
32. Classify separable pair weight.
33. Classify overlapping/non-discriminating pair weight.
34. Classify indeterminate pair weight.
35. Classify missing/not-assessed pair weight.
36. Compute weighted pair coverage without probabilistic interpretation.
37. Preserve resource, availability, permission, safety and reversibility declarations.
38. Keep operational actionability separate from diagnostic utility.
39. Emit explicit non-computation boundaries for entropy, expected information gain, cost-effectiveness and scalar net utility.
40. Canonicalize the complete output and calculate deterministic SHA-256 digest.

## 8. Forty invariants

1. Only the exact AL-267 format is accepted.
2. Only the exact AL-268 format and algorithm identity are accepted.
3. Only the exact AL-266 format and algorithm identity are accepted.
4. Parent digests are mandatory.
5. Parent digests are recomputed from canonical content.
6. AL-268 must reference the exact AL-267 digest.
7. AL-268 must reference the exact AL-266 digest.
8. AL-267 must reference the exact AL-266 digest.
9. Candidate IDs are not regenerated.
10. The AL-267 candidate ID set and AL-268 assessment candidate ID set must match exactly.
11. Hypothesis pair identity is derived from AL-266, not AL-268 ordering guesses.
12. Hypothesis versions are included in stable pair identity.
13. Pair orientation is preserved.
14. The pair universe is finite and explicit.
15. Every pair in the universe has exactly one decision-relevance weight.
16. No weight outside the universe is accepted.
17. Weights must be finite.
18. Weights must be strictly positive.
19. Weights are not probabilities.
20. Weights are not priors or likelihoods.
21. Weights need not sum to one.
22. A missing pair result is not treated as separable.
23. An indeterminate pair is not treated as separable.
24. An overlapping pair is not treated as separable.
25. Only AL-268 separable status contributes to covered weight.
26. Coverage ratio is the weighted separable share of total declared pair relevance.
27. Coverage ratio is invariant to uniform positive rescaling of all weights.
28. Coverage ratio is not expected information gain.
29. Coverage ratio is not a probability of scientific success.
30. Candidate operational constraints are preserved.
31. Diagnostic utility does not imply candidate availability.
32. Diagnostic utility does not imply safety.
33. Diagnostic utility does not imply permission.
34. Resource declarations are not collapsed into invented monetary values.
35. Cost-effectiveness is not computed.
36. No scalar net utility is computed.
37. No candidate ranking or experiment selection is performed.
38. No model adequacy or open-world completeness is inferred.
39. No authorization, execution or knowledge promotion occurs.
40. Identical immutable inputs produce a deterministic output digest.

## 9. Forty validation scenarios

1. Accept valid AL-267 candidate space.
2. Accept valid AL-268 assessment.
3. Accept valid AL-266 map.
4. Reject invalid AL-267 format.
5. Reject invalid AL-268 format.
6. Reject invalid AL-266 format.
7. Reject tampered candidate-space digest.
8. Reject tampered assessment digest.
9. Reject tampered prediction-map digest.
10. Reject assessment-to-candidate-space provenance mismatch.
11. Reject assessment-to-map provenance mismatch.
12. Reject candidate-space-to-map provenance mismatch.
13. Reject missing decision-context ID.
14. Reject empty decision-context description.
15. Reject missing weight-basis reference.
16. Reject empty pair-weight map.
17. Reject malformed pair ID.
18. Reject zero pair weight.
19. Reject negative pair weight.
20. Reject non-finite pair weight.
21. Reject unknown extra pair weight.
22. Reject missing pair weight.
23. Reject empty AL-266 pair universe.
24. Reject malformed hypothesis pair identity.
25. Reject duplicate hypothesis pair identity.
26. Preserve exact hypothesis versions in pair IDs.
27. Match AL-268 pair results to AL-266 identities.
28. Reject pair results outside the parent pair universe.
29. Reject missing or extra candidate assessment IDs.
30. Reject unknown discriminability status.
31. Count separable pair weight.
32. Count overlapping pair weight as non-discriminating.
33. Count indeterminate pair weight separately.
34. Count missing pair results as not assessed.
35. Compute weighted pair coverage ratio.
36. Preserve candidate resource requirements and constraints.
37. Keep diagnostic coverage separate from availability and permissions.
38. Verify uniform weight scaling leaves the ratio unchanged.
39. Verify expected information gain, entropy and cost-effectiveness remain uncomputed.
40. Verify deterministic digest and absence of ranking, selection, authorization and execution.

## 10. Validation status

- Harness: `AGI_php/tests/al269_diagnostic_utility_profiler.php`.
- 44 assertions authored (35 direct checks + 9 rejection scenarios); NOT RUN.
- PHP lint: NOT RUN.
- EXP-145: NOT_STARTED.
- GitHub Actions/CI: NOT INVOKED.
- No physical, simulated or external experiment was executed.
