# AL-AR04-270 — Typed Model-Envelope Adequacy and Open-World Coverage Audit

**Identifier:** AL-AR04-270  
**AL-123 stage:** AL-123-06 — model adequacy and misspecification assessment.  
**Implementation:** `AGI_php/src/Analysis/AL123ModelAdequacyAssessor.php`.  
**Status:** implementation authored; preflight harness NOT RUN; EXP-146 NOT_STARTED.  
**Parents:** AL-269 diagnostic utility profile; explicitly versioned prediction envelopes and observation evidence.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Why this stage exists

AL-268 asks whether declared numeric predictions can be separated under an explicit measurement contract. AL-269 asks what share of declared hypothesis-pair relevance is separable. Neither stage asks whether the complete declared model set adequately covers observations.

AL-270 introduces a narrow, deterministic coverage audit: compare an observed measurement interval with all explicitly supplied, context-compatible, in-scope prediction intervals for the same candidate. If the observed interval is disjoint from every such prediction, report a model-set coverage gap. Do not select the closest hypothesis, invent an omitted variable, or declare every hypothesis false.

**Open-world rule:** the supplied model set is not assumed exhaustive. A gap means only that the observation is not covered by the declared in-scope predictions under the declared comparison contract. It may indicate omitted hypotheses, wrong assumptions, a regime shift, a missing variable, measurement or selection problems, or another unresolved cause.

## 2. Non-duplication and existing algorithm reuse

AL-270 does not replace or reimplement the broader existing systems:
- **AL-041** owns full scientific-result interpretation, claim support, uncertainty budgets, model discrepancy, alternative explanations, applicability domain and calibrated conclusions.
- **AL-86 / `PredictionErrorDiagnosis`** owns prediction-error causal decomposition and preserves non-identifiable cause equivalence sets. Measurement defects and scenario deviations must not be relabelled as model errors.
- **AL-122** owns differentiation of causal relations, latent common causes, measurement artifacts, selection mechanisms and model insufficiency.
- **AL-129 / `PredictionErrorLearner`** owns gated candidate model changes, independent holdout validation, regression checks, counterexample search and governance handoff.
- **AL-131 / `DiscrepancyHypothesisSynthesis`** is an existing hypothesis-synthesis component, but its current `evaluateCandidate()` contains a simplistic key-intersection heuristic. AL-270 MUST NOT call that heuristic as evidence evaluation or automatically register/admit generated hypotheses.

AL-270 is the narrow typed comparison and routing boundary in the AL-123 pipeline. It prepares traceable discrepancy records for the existing specialist algorithms. It does not duplicate their scientific or causal reasoning.

## 3. Inputs

### 3.1 AL-269 parent profile

Required exact format `ithink.al123-diagnostic-utility-profile/1`, algorithm ID AL-AR04-269. Its canonical SHA-256 digest is recomputed before use. Candidate IDs are inherited exactly from its `candidate_profiles` collection.

### 3.2 Assessment contract

Required:
- `assessment_id`;
- `assessment_version`;
- `model_set_id`;
- `model_set_version`;
- `world_assumption = OPEN_WORLD`;
- non-empty `assessment_basis_refs[]`.

The basis references are provenance pointers, not independent attestations. AL-270 does not verify the semantic correctness of an external model review, measurement certificate or evidence provider.

### 3.3 Versioned model prediction records

Every record requires:
- `prediction_id`;
- `candidate_id`;
- `model_set_id`, `model_set_version`;
- `hypothesis_id`, `hypothesis_version`;
- `model_version`;
- `prediction_ref`;
- `variable_id`, `outcome_id`;
- `unit`, `time_window`;
- non-empty typed `conditions`;
- finite ordered `predicted_interval.lower/upper`;
- `applicability_status`: `WITHIN_DECLARED_SCOPE`, `OUTSIDE_DECLARED_SCOPE`, or `UNKNOWN`.

Every prediction must pin the exact model-set identity/version in the assessment contract. Prediction IDs must be unique. A prediction for a candidate outside the AL-269 parent candidate set is rejected.

### 3.4 Observation records

Every record requires:
- `observation_id`, `candidate_id`;
- `variable_id`, `outcome_id`;
- `unit`, `time_window`;
- non-empty typed `conditions`;
- finite ordered `observed_interval.lower/upper`;
- `comparability_status`: `ASSESSED_COMPARABLE`, `NOT_COMPARABLE`, `UNKNOWN`;
- `measurement_status`: `VERIFIED_VALID`, `DEFECT_CONFIRMED`, `UNKNOWN`;
- `selection_status`: `ASSESSED_NO_BLOCKING_SELECTION`, `BLOCKING_SELECTION_CONFIRMED`, `UNKNOWN`;
- `scenario_status`: `ASSESSED_MATCH`, `DEVIATION_CONFIRMED`, `UNKNOWN`;
- non-empty `evidence_refs[]`.

Observation IDs must be unique. Each candidate must belong to the parent AL-269 candidate set.

## 4. Exact comparison contract

A prediction matches an observation only when all of the following are exactly equal:
- candidate ID;
- variable ID;
- outcome ID;
- unit string;
- time-window string;
- canonical typed conditions.

No automatic unit conversion, alias resolution, fuzzy context matching, temporal alignment, interpolation, extrapolation or condition relaxation is performed. Such transformations require their own explicit, versioned and validated contract upstream.

For a matched prediction declared `WITHIN_DECLARED_SCOPE`, let observed interval be ([o_l,o_u]) and predicted interval be ([p_l,p_u]).

Intervals are compatible when:

[
o_u \ge p_l \quad \land \quad p_u \ge o_l
]

Touching endpoints count as interval intersection. Disjoint intervals are an incompatibility with that declared prediction envelope under this exact contract. Interval intersection is compatibility only, not confirmation, likelihood, posterior probability or evidence that the hypothesis is true.

## 5. Mandatory pre-comparison gates

The following gates run before model-envelope comparison:

1. `NOT_COMPARABLE` → `BLOCKED_NON_COMPARABLE`.
2. Unknown comparability → `INDETERMINATE_CONTEXT`.
3. Confirmed measurement defect → `BLOCKED_MEASUREMENT_DEFECT`.
4. Unknown measurement validity → `INDETERMINATE_MEASUREMENT`.
5. Confirmed blocking selection → `BLOCKED_SELECTION`.
6. Unknown selection mechanism → `INDETERMINATE_SELECTION`.
7. Confirmed scenario deviation → `BLOCKED_SCENARIO_DEVIATION`.
8. Unknown scenario match → `INDETERMINATE_SCENARIO`.

These gates prevent corrupted or non-comparable observations from being used to accuse a model of misspecification. The statuses are supplied by upstream reviewers/providers; AL-270 does not infer that a measurement or selection process is valid merely because a status string says so.

## 6. Observation statuses

- `AT_LEAST_ONE_MODEL_COMPATIBLE`: at least one exact-context, in-scope prediction interval intersects the observed interval. This does not confirm the compatible hypothesis.
- `UNEXPLAINED_BY_ALL_DECLARED_IN_SCOPE_MODELS`: every matched in-scope prediction interval is disjoint from the observation interval and no unknown-scope prediction remains. This identifies a model-set coverage gap, not proof that all hypotheses are false.
- `OUTSIDE_DECLARED_APPLICABILITY`: matched predictions exist, but none is declared in scope; this is not counted as model failure.
- `PARTIALLY_UNRESOLVED_APPLICABILITY`: some models are out of scope and all in-scope predictions are incompatible; the conclusion remains unresolved.
- `INDETERMINATE_MODEL_APPLICABILITY`: one or more matched predictions have unknown applicability and no in-scope compatible prediction resolves the observation.
- `NOT_ASSESSED_NO_MATCHING_PREDICTIONS`: no prediction exactly matches candidate, variable, outcome, unit, time window and conditions.
- `NOT_ASSESSED_NO_IN_SCOPE_PREDICTIONS`: no in-scope prediction could be evaluated.
- Gate-specific blocked and indeterminate statuses preserve the reason that comparison did not proceed.

A compatible prediction takes precedence over incompatible or unknown alternatives for the narrow statement that at least one model envelope covers the observation. The complete matched prediction list and each scope classification remain in the output.

## 7. Candidate-level aggregation

The candidate-level summary counts:
- compatible observations;
- unexplained observations;
- blocked observations;
- outside-applicability observations;
- unresolved observations.

Statuses:
- `MODEL_SET_COVERAGE_GAP_DETECTED`: at least one observation is unexplained by all declared in-scope models.
- `MODEL_ADEQUACY_REMAINS_UNRESOLVED`: observations exist but one or more are blocked, outside scope or otherwise unresolved, and no coverage-gap status takes precedence.
- `NO_UNEXPLAINED_OBSERVATION_DETECTED_IN_ASSESSED_SET`: every assessed observation has at least one compatible model and no unresolved/blocked/out-of-scope observation remains.
- `NOT_ASSESSED_NO_OBSERVATIONS`: no observation records were supplied for the candidate.

This is descriptive coverage over the supplied finite record set, not statistical goodness-of-fit or proof of general adequacy.

## 8. Required output provenance

The output includes:
- exact AL-269 parent format and digest;
- complete assessment contract;
- canonical SHA-256 digests of the observation set and model-prediction set, each sorted by stable record ID before hashing;
- counts of observations and prediction records;
- each observation's evidence references and gate states;
- exact matched prediction IDs, hypothesis IDs and versions, model versions, prediction references, predicted intervals and applicability statuses;
- observed intervals and classification reasons;
- candidate-level counts and explicit interpretation boundaries;
- deterministic output SHA-256 digest.

The original input arrays are not modified.

## 9. Forty implementation procedures

1. Validate the AL-269 parent format.
2. Validate the AL-269 algorithm identity.
3. Validate parent candidate collection structure.
4. Validate parent digest syntax.
5. Recompute the canonical parent digest.
6. Validate assessment ID.
7. Validate assessment version.
8. Validate model-set ID.
9. Validate model-set version.
10. Require OPEN_WORLD assumption.
11. Require assessment-basis provenance references.
12. Validate observation collection is a list.
13. Validate prediction collection is a list.
14. Build the exact parent candidate-ID set.
15. Reject duplicate parent candidate IDs.
16. Validate each prediction record shape.
17. Require prediction and hypothesis identities and versions.
18. Require exact model-set ID and version match.
19. Require model version and prediction provenance reference.
20. Validate variable, outcome, unit and time window.
21. Validate prediction conditions.
22. Validate finite ordered prediction interval.
23. Validate prediction applicability status.
24. Reject duplicate prediction IDs.
25. Reject prediction candidates outside parent set.
26. Validate observation record shape.
27. Reject duplicate observation IDs.
28. Reject observation candidates outside parent set.
29. Validate observation variable, outcome, unit and time window.
30. Validate observation conditions and finite ordered interval.
31. Validate comparability, measurement, selection and scenario gates.
32. Require observation evidence references.
33. Apply comparability gate before prediction comparison.
34. Apply measurement-validity gate before prediction comparison.
35. Apply selection gate before prediction comparison.
36. Apply scenario-match gate before prediction comparison.
37. Match only exact typed context records.
38. Compare observed interval with every matched in-scope prediction interval.
39. Aggregate candidate coverage without closed-world inference.
40. Sort stable records, hash input manifests and emit deterministic result digest.

## 10. Forty invariants

1. The AL-269 parent format is exact.
2. The AL-269 algorithm identity is exact.
3. The parent digest is recomputed.
4. Parent candidate IDs are preserved.
5. Candidate IDs are unique.
6. The model-set identity is explicit.
7. The model-set version is explicit.
8. The world assumption is OPEN_WORLD.
9. Prediction IDs are unique.
10. Observation IDs are unique.
11. Prediction candidates belong to the parent candidate set.
12. Observation candidates belong to the parent candidate set.
13. Hypothesis IDs are preserved.
14. Hypothesis versions are preserved.
15. Model versions are preserved.
16. Prediction provenance references are mandatory.
17. Observation evidence references are mandatory.
18. Prediction intervals are finite and ordered.
19. Observation intervals are finite and ordered.
20. Exact unit equality is required.
21. Exact time-window equality is required.
22. Exact typed condition equality is required.
23. No fuzzy matching occurs.
24. No implicit unit conversion occurs.
25. No extrapolation is inferred.
26. Unknown applicability is not treated as in-scope.
27. Outside-scope predictions are not treated as model failures.
28. Measurement defects block model attribution.
29. Selection uncertainty remains explicit.
30. Scenario deviation is not automatically model error.
31. Interval intersection means compatibility only.
32. Interval disjointness is not automatic theory falsification.
33. A coverage gap does not prove all hypotheses false.
34. Missing predictions remain not assessed.
35. Open-world model-set completeness is never claimed.
36. No parameter fitting or statistical test is performed.
37. No causal attribution is performed.
38. No candidate ranking, experiment selection or authorization occurs.
39. No active model mutation or knowledge promotion occurs.
40. Identical canonical inputs produce identical output digest.

## 11. Forty validation scenarios

1. Accept valid AL-269 parent.
2. Reject invalid parent format.
3. Reject invalid parent algorithm identity.
4. Reject tampered parent digest.
5. Reject missing assessment ID.
6. Reject missing assessment version.
7. Reject missing model-set ID.
8. Reject missing model-set version.
9. Reject closed-world assumption.
10. Reject missing assessment-basis references.
11. Accept exact model-set version match.
12. Reject model-set version mismatch.
13. Reject duplicate prediction ID.
14. Reject duplicate observation ID.
15. Reject prediction candidate outside parent set.
16. Reject observation candidate outside parent set.
17. Reject missing prediction provenance.
18. Reject missing observation evidence references.
19. Reject malformed prediction interval.
20. Reject non-finite prediction interval.
21. Reject reversed prediction interval.
22. Reject malformed observation interval.
23. Reject non-finite observation interval.
24. Reject reversed observation interval.
25. Accept exact-context prediction match.
26. Do not match different units.
27. Do not match different time windows.
28. Do not match different conditions.
29. Treat interval intersection as compatibility.
30. Treat touching interval endpoints as compatibility.
31. Detect observation disjoint from all in-scope models.
32. Do not infer hypothesis falsification from a coverage gap.
33. Treat outside-applicability models as not applicable, not failed.
34. Preserve unknown model applicability.
35. Block confirmed measurement defect.
36. Block confirmed selection issue.
37. Block scenario deviation.
38. Preserve unknown comparability, measurement, selection and scenario states.
39. Preserve all prediction and evidence provenance and deterministic input manifests.
40. Verify open-world boundary and no model mutation, authorization or knowledge promotion.

## 12. Validation status

- Focused harness: `AGI_php/tests/al270_model_adequacy_assessor.php`.
- 54 assertions authored (44 direct checks + 10 rejection scenarios); NOT RUN.
- PHP lint: NOT RUN.
- EXP-146: NOT_STARTED.
- GitHub Actions/CI: NOT INVOKED.
- No physical, simulated or external experiment was executed.
