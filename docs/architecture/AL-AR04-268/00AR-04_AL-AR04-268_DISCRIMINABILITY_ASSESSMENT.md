# AL-AR04-268 — Conditional Discriminability Assessment

**Identifier:** AL-AR04-268  
**Owner procedure:** AL-123-04 — assess whether candidate observations can discriminate competing predictions.  
**Level:** L1 deterministic interval-based assessment under an explicit measurement contract.  
**Status:** implementation authored; preflight harness NOT RUN; EXP-144 NOT_STARTED.  
**Parents:** AL-266 typed pairwise prediction map; AL-267 experiment candidate space.  
**Normative rule:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Purpose and strict scope

AL-268 evaluates whether explicit numeric prediction intervals for competing hypotheses remain separated after applying a candidate-specific declared measurement-error envelope, and whether their minimum gap exceeds the declared instrument resolution.

It is not a general scientific discriminability engine. It does not infer a measurement model, calibration, statistical power, sample size, causal structure, selection mechanism, or hypothesis meaning. It does not interpret prose. It operates only on explicit numeric EQ and INTERVAL predictions from AL-266 and explicit candidate-specific measurement contracts supplied by an upstream, accountable source.

A result SEPARABLE_WITHIN_DECLARED_MEASUREMENT_MODEL is conditional mathematics over supplied declarations. It is not proof that the instrument is calibrated, that the model is true, that data will follow the declared envelopes, or that a real experiment can discriminate hypotheses.

## 2. Inputs and provenance

### 2.1 AL-267 candidate space

Required format: ithink.al123-experiment-candidate-space/1. AL-268 recomputes the canonical SHA-256 digest and checks that the candidate space references the exact AL-266 map digest supplied. Candidate IDs must be present in the candidate collection.

### 2.2 AL-266 prediction map

Required format: ithink.al123-pairwise-prediction-map/1, algorithm identity AL-AR04-266. AL-268 recomputes the canonical map digest. It consumes the exact typed predictions and pair list, preserving AL-266 hypothesis pair IDs and prediction IDs.

### 2.3 Candidate-specific measurement contract

A contract is supplied for each candidate ID, separately from AL-267 candidate metadata. This separation is intentional: AL-267 did not claim to validate instrument semantics.

Required fields:
- exact variable_id;
- exact outcome_id;
- exact unit;
- exact time_window;
- non-empty exact conditions;
- finite, non-negative instrument_resolution;
- finite ordered measurement_error_offsets.lower/upper;
- selection_status;
- causal_path_status.

Optional references identify instrument calibration, sampling model and causal model. Their presence does not independently verify the referenced material.

Selection states:
- ASSESSED_NO_BLOCKING_SELECTION;
- SELECTION_MECHANISM_POSSIBLY_BLOCKING;
- UNKNOWN.

Causal-path states:
- NOT_APPLICABLE_NON_CAUSAL_CLAIM;
- ASSESSED_PATH_PRESERVED;
- PATH_POSSIBLY_BLOCKED;
- UNKNOWN.

The caller is responsible for the evidential basis behind these statuses. AL-268 validates vocabulary and uses conservative gates; it does not independently validate the selection or causal analysis.

## 3. Prediction matching

A typed prediction is eligible only when its hypothesis ID and all of the following exactly match the candidate contract: variable ID, outcome ID, unit, time window and canonical condition map.

No unit conversion, condition relaxation, alias resolution, temporal alignment, population transport, or fuzzy matching is performed. If either side of a hypothesis pair has no matching prediction, the pair is NOT_ASSESSED with an explicit reason.

All matching predictions are retained. The algorithm evaluates the Cartesian product between left-side and right-side matching predictions; it does not cherry-pick one convenient prediction.

## 4. Observable interval construction

Only AL-266 operators EQ and INTERVAL are currently supported.

- EQ value v becomes [v,v].
- INTERVAL preserves its declared [l,u].
- AL-266 prediction uncertainty offsets, when present, are added to the prediction bounds.
- Candidate-specific measurement-error offsets are then added to those bounds.

The resulting interval is an explicitly declared observable envelope. It is not a probability distribution, confidence interval, prediction interval with guaranteed coverage, or empirically calibrated error model.

GT/GTE/LT/LTE/CATEGORICAL remain unsupported in this component and produce INDETERMINATE. They must not be coerced into numeric intervals.

## 5. Pair classification

For left observable interval [L1,U1], right interval [L2,U2], and declared instrument resolution r:

1. If the intervals intersect or touch, return OVERLAPPING_OBSERVABLE_RANGES.
2. Otherwise compute the positive minimum gap g between the nearest endpoints.
3. If g > r, return SEPARABLE_WITHIN_DECLARED_MEASUREMENT_MODEL.
4. If g <= r, return INDETERMINATE_AT_DECLARED_INSTRUMENT_RESOLUTION, aggregated to pair status INDETERMINATE.

Strict inequality is intentional: a gap equal to instrument resolution is not claimed to be reliably distinguishable.

Selection and causal gates:
- A pair cannot receive a separability claim unless selection status is ASSESSED_NO_BLOCKING_SELECTION.
- A pair cannot receive a separability claim unless causal-path status is ASSESSED_PATH_PRESERVED or the explicit non-causal declaration NOT_APPLICABLE_NON_CAUSAL_CLAIM.
- Unresolved selection or causal-path status makes the pair INDETERMINATE, even when numeric intervals are disjoint.

This is a fail-closed declaration gate, not a causal-identification algorithm.

## 6. Output statuses

Per pair:
- NOT_ASSESSED: no candidate-matching prediction on one or both hypothesis sides;
- INDETERMINATE: unsupported prediction operator, resolution limitation, unresolved selection, or unresolved causal path;
- OVERLAPPING_OBSERVABLE_RANGES: at least one evaluated pair of observable ranges overlaps;
- SEPARABLE_WITHIN_DECLARED_MEASUREMENT_MODEL: all evaluated cross-product comparisons are separated beyond declared resolution and the selection/causal gates are cleared.

Per candidate:
- NOT_ASSESSED_MISSING_MEASUREMENT_CONTRACT;
- NOT_ASSESSED_NO_HYPOTHESIS_PAIRS;
- PARTIALLY_OR_FULLY_INDETERMINATE;
- CONTAINS_NON_DISCRIMINATING_PAIRS;
- ALL_ASSESSED_PAIRS_SEPARABLE_WITHIN_DECLARED_MODEL.

A candidate-level all-pairs status means all represented hypothesis pairs in the supplied AL-266 map satisfy this narrow conditional check. It does not mean all hypotheses in the world have been considered, nor that the candidate is scientifically optimal or authorized.

## 7. Forty implementation procedures

1. Validate AL-267 candidate-space format.
2. Validate AL-266 prediction-map format.
3. Validate AL-266 algorithm identity.
4. Validate candidate-space digest syntax.
5. Recompute candidate-space canonical digest.
6. Validate prediction-map digest syntax.
7. Recompute prediction-map canonical digest.
8. Verify candidate-space to prediction-map digest linkage.
9. Validate candidate collection structure.
10. Validate candidate IDs.
11. Preserve exact AL-266 hypothesis-pair records.
12. Preserve exact typed prediction IDs.
13. Require candidate measurement contracts by candidate ID.
14. Validate contract structure.
15. Require variable identity.
16. Require outcome identity.
17. Require exact unit identity.
18. Require exact time-window identity.
19. Require non-empty conditions.
20. Require finite non-negative instrument resolution.
21. Validate finite measurement-error lower offset.
22. Validate finite measurement-error upper offset.
23. Reject reversed measurement-error offsets.
24. Validate selection status vocabulary.
25. Validate causal-path status vocabulary.
26. Match predictions by exact hypothesis ID and measurement dimensions.
27. Reject implicit unit conversion and condition relaxation.
28. Retain all matching predictions per hypothesis.
29. Enumerate the left/right prediction Cartesian product.
30. Convert supported EQ predictions to degenerate intervals.
31. Preserve supported INTERVAL predictions.
32. Apply explicit AL-266 prediction uncertainty offsets.
33. Apply candidate measurement-error offsets.
34. Detect overlapping or touching observable intervals.
35. Compute positive minimum gap for disjoint intervals.
36. Compare minimum gap strictly against instrument resolution.
37. Gate separability claims on selection status.
38. Gate causal claims on causal-path status.
39. Aggregate pair and candidate statuses without ranking.
40. Canonicalize output and calculate deterministic SHA-256 digest.

## 8. Forty invariants

1. AL-267 and AL-266 parent formats are mandatory.
2. Both parent digests are recomputed.
3. Candidate space must reference the exact supplied AL-266 map digest.
4. Candidate IDs remain stable.
5. Hypothesis pair IDs are consumed from AL-266, not reconstructed.
6. Prediction IDs remain stable.
7. Missing contracts are reported, not invented.
8. Contract dimensions are explicit.
9. Variable IDs match exactly.
10. Outcome IDs match exactly.
11. Units match exactly.
12. Time windows match exactly.
13. Conditions match canonically and exactly.
14. Unit conversion is never implicit.
15. Conditions are never relaxed.
16. Instrument resolution is finite and non-negative.
17. Measurement-error offsets are finite.
18. Measurement-error lower offset cannot exceed upper offset.
19. AL-266 prediction uncertainty is not discarded.
20. Uncertainty envelopes are not called probability distributions.
21. Only EQ and INTERVAL are numerically compared.
22. Unsupported operators remain indeterminate.
23. Every matching prediction pair is retained.
24. No preferred prediction is selected.
25. Overlap is not called discrimination.
26. Touching intervals count as overlap.
27. A positive gap is not enough unless it exceeds resolution.
28. Gap equal to resolution is indeterminate.
29. Selection uncertainty blocks a separability claim.
30. A potentially blocking selection mechanism blocks a separability claim.
31. Unknown causal path blocks a causal separability claim.
32. A potentially blocked causal path blocks a causal separability claim.
33. Non-causal applicability must be explicit.
34. Instrument calibration is not inferred from a reference string.
35. Statistical power is not computed.
36. No hypothesis truth or falsity is inferred.
37. No candidate is ranked or selected.
38. No authorization is granted.
39. No experiment is executed and no knowledge is promoted.
40. Identical immutable inputs produce a deterministic output digest.

## 9. Forty validation scenarios

1. Accept valid AL-267 candidate space.
2. Reject invalid AL-267 format.
3. Reject malformed candidate-space digest.
4. Reject tampered candidate-space content.
5. Accept valid AL-266 prediction map.
6. Reject invalid AL-266 format.
7. Reject malformed map digest.
8. Reject tampered map content.
9. Reject candidate-space map-provenance mismatch.
10. Reject malformed candidate list.
11. Reject candidate without ID.
12. Report missing measurement contract.
13. Reject non-structured measurement contract.
14. Reject missing variable ID.
15. Reject missing outcome ID.
16. Reject missing unit.
17. Reject missing time window.
18. Reject empty conditions.
19. Reject non-finite instrument resolution.
20. Reject negative instrument resolution.
21. Reject missing measurement-error offsets.
22. Reject non-finite lower error offset.
23. Reject non-finite upper error offset.
24. Reject reversed error offsets.
25. Reject unknown selection status.
26. Reject unknown causal-path status.
27. Match exact candidate dimensions and conditions.
28. Leave condition mismatch not assessed.
29. Leave unit mismatch not assessed.
30. Leave time-window mismatch not assessed.
31. Convert EQ to a degenerate interval.
32. Preserve INTERVAL bounds.
33. Apply AL-266 uncertainty offsets.
34. Apply candidate measurement-error offsets.
35. Classify overlapping observable intervals.
36. Classify disjoint intervals with gap greater than resolution.
37. Classify gap equal to or below resolution as indeterminate.
38. Keep unsupported directional/categorical operators indeterminate.
39. Gate results on unresolved selection and causal-path statuses.
40. Verify deterministic digest and no ranking, selection, authorization or execution.

## 10. Validation status

- Harness: AGI_php/tests/al268_discriminability_assessor.php.
- 32 assertions authored (24 direct checks + 8 rejection scenarios); NOT RUN.
- PHP lint: NOT RUN.
- EXP-144: NOT_STARTED.
- GitHub Actions/CI: NOT INVOKED.
- No physical, simulated or external experiment was executed.
