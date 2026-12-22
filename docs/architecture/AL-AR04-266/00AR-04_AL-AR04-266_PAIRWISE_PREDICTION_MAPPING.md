# AL-AR04-266 — Pairwise Prediction Mapping

**Identifier:** AL-AR04-266  
**Level:** L1 deterministic typed-prediction comparison component.  
**Status:** implementation authored; preflight harness NOT RUN; EXP-142 NOT_STARTED.  
**Parent:** AL-265 disagreement decomposition and AL-123 research intake.  
**Next owner:** AL-123-03 experiment-candidate generation; not invoked here.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-266 converts explicit, typed operationalizations of competing hypotheses into a pairwise map of prediction comparability. It identifies which prediction records describe the same measured variable, outcome, conditions, unit and time window, then compares only the supported numeric interval forms.

The mapper is deliberately not a natural-language parser. AL-265 preserves existing hypothesis prediction text, but that text is not silently treated as a numerical model. A researcher or separately validated operationalization process must supply typed prediction records with traceable identifiers.

## 2. Inputs

### 2.1 Immutable AL-265 intake

Required:
- format `ithink.al231-disagreement-research-intake/1`;
- AL-123 handoff owner identity;
- source matrix ID and exact version;
- `NO_HYPOTHESIS_SELECTED` decision;
- at least two versioned hypotheses.

The mapper retains the AL-265 packet digest and exact hypothesis IDs/versions. It does not modify or rewrite the parent packet. Before using any hypothesis data, it recomputes the canonical SHA-256 digest over the packet with `packet_sha256` omitted and rejects malformed or mismatched digests. This is integrity consistency checking, not a digital signature or producer authentication.

### 2.2 Typed prediction record

Each record contains:
- `prediction_id`: stable unique identifier;
- `hypothesis_id`: exact hypothesis identity from AL-265;
- `variable_id`: canonical measured variable identifier;
- `outcome_id`: canonical outcome definition identifier;
- `conditions`: non-empty structured condition map;
- `operator`: EQ, GT, GTE, LT, LTE, INTERVAL or CATEGORICAL;
- `value`: operator-specific typed value;
- `unit`: exact unit identifier; no implicit conversion;
- `time_window`: exact temporal window identifier;
- optional `uncertainty`: explicit lower/upper additive offsets to the declared numeric interval;
- optional measurement-model and selection-model references;
- optional assumptions.

For INTERVAL, value is `{lower, upper}`; both are finite numbers and lower must not exceed upper. For EQ, value is `{value}`. For CATEGORICAL, value is a non-empty list of non-empty category strings.

For an uncertainty envelope, lower and upper are additive offsets to the prediction interval. Example: prediction [8,12] with offsets [-1,+1] yields [7,13]. These are interval bounds, not a probability distribution, confidence interval, standard deviation, or guarantee of coverage. The mapper does not infer a statistical meaning.

### 2.3 Measurement context

Four explicit groups are required for completeness:
1. `measurement_units_and_timebase`;
2. `measurement_and_selection_mechanisms`;
3. `outcome_space`;
4. `context_and_applicability`.

An explicit UNKNOWN object is retained as unknown; it is not interpreted as a known valid model. Empty or absent values remain missing.

## 3. Comparability rules

Two prediction records are directly comparable only when all of the following are exactly equal:
- variable ID;
- outcome ID;
- unit ID;
- time-window ID;
- canonical structured condition set.

No automatic unit conversion, condition relaxation, time alignment, variable alias resolution, population transport, or measurement-model equivalence is attempted.

### 3.1 Numeric relation

Supported numeric interval construction:
- EQ → a degenerate interval [v,v];
- INTERVAL → declared [lower,upper];
- uncertainty offsets → expand the interval by adding lower and upper offsets.

For two resulting intervals:
- exact equal endpoints → `IDENTICAL_DECLARED_INTERVALS`;
- no intersection → `DISJOINT_DECLARED_INTERVALS`;
- non-empty intersection → `OVERLAPPING_DECLARED_INTERVALS`.

A disjoint interval relation is a mathematical property of the supplied records, not proof that the hypotheses are mutually exclusive or that one is false. Overlap is not proof of equivalence or support.

GT/GTE/LT/LTE and CATEGORICAL are accepted as typed records but currently produce `INSUFFICIENT` for pairwise value comparison. Dedicated order/categorical comparators are future work. The mapper never approximates them as intervals.

### 3.2 Pairwise expansion

For each unordered hypothesis pair, every left prediction is compared against every right prediction. This Cartesian product is intentional: it preserves all candidate prediction relationships rather than selecting a convenient matching pair.

Unmatched dimensions remain explicit INCOMPARABLE results with a reason. No best match is selected.

## 4. Output

`ithink.al123-pairwise-prediction-map/1` contains:
- exact AL-265 source packet and matrix identity;
- version-pinned hypothesis identities;
- every normalized typed prediction;
- all unordered hypothesis pairs;
- every cross-product prediction comparison;
- exact shared dimensions and conditions;
- declared intervals and uncertainty-expanded envelopes;
- comparability, relation and reason codes;
- counts of comparable, incomparable and insufficient comparisons;
- missing hypothesis operationalizations and measurement-context fields;
- epistemic boundaries;
- deterministic canonical SHA-256 digest.

Statuses:
- `INCOMPLETE_OPERATIONALIZATION`: a hypothesis lacks typed predictions or required measurement context is absent;
- `MAPPED_WITH_UNRESOLVED_COMPARABILITY`: inputs exist but at least one pair has incomparable/insufficient values, or no prediction comparisons exist;
- `MAPPED_COMPARABLE_PREDICTIONS_NOT_SCIENTIFIC_VERDICT`: all generated comparison records are comparable; this is explicitly not a scientific verdict.

## 5. Boundaries

AL-266 does not:
- extract structured predictions from prose;
- claim that typed records are scientifically valid;
- authenticate who supplied operationalizations;
- calibrate or validate measurement instruments;
- infer missing units, conditions, populations, time windows or uncertainty;
- perform statistical inference or probability calculations;
- infer causal effects;
- infer model equivalence;
- select or rank hypotheses;
- select or design an experiment;
- invoke AL-123-03;
- authorize or execute interventions;
- promote evidence or knowledge;
- mutate the World Model.

## 6. Forty implementation procedures

1. Validate the AL-265 packet format.
2. Validate the AL-123 handoff identity.
3. Validate the AL-265 packet digest format and recompute its canonical content hash.
4. Require the inherited no-winner decision.
4. Require at least two hypotheses.
5. Validate every hypothesis ID.
6. Validate every hypothesis version.
7. Reject duplicate hypothesis IDs.
8. Require typed operationalizations to be a list.
9. Validate each prediction record is structured.
10. Require a unique prediction ID.
11. Reject duplicate prediction IDs.
12. Require exact hypothesis ID membership.
13. Require a variable ID.
14. Require an outcome ID.
15. Require a non-empty condition map.
16. Require a supported operator.
17. Require a typed value map.
18. Validate finite numeric EQ values.
19. Validate finite numeric INTERVAL bounds.
20. Reject reversed interval bounds.
21. Validate non-empty categorical values.
22. Validate exact unit identifiers.
23. Validate exact time-window identifiers.
24. Validate optional uncertainty structure.
25. Reject reversed uncertainty offsets.
26. Preserve measurement-model references.
27. Preserve selection-model references.
28. Group predictions by exact hypothesis ID.
29. Enumerate all unordered hypothesis pairs.
30. Build the Cartesian product of prediction records for each pair.
31. Compare variable identity exactly.
32. Compare outcome identity exactly.
33. Compare unit identity exactly without conversion.
34. Compare time-window identity exactly.
35. Compare condition maps canonically.
36. Construct only supported numeric intervals.
37. Apply explicit additive uncertainty offsets.
38. Classify identical, disjoint or overlapping intervals.
39. Count unresolved comparisons and missing inputs.
40. Canonicalize the result and calculate its SHA-256 digest.

## 7. Forty invariants

1. AL-265 is the only accepted intake format.
2. The AL-265 packet digest is mandatory and canonical.
3. The packet digest must match the packet content before mapping.
4. The parent matrix identity is preserved.
5. The parent matrix version is preserved.
6. The parent no-winner decision is preserved.
7. At least two hypotheses are required.
6. Hypothesis IDs are never rewritten.
7. Hypothesis versions are never coerced.
8. Prediction IDs are unique.
9. Prediction IDs remain stable in output.
10. Predictions reference known hypotheses only.
11. Natural-language prediction text is not parsed.
12. Missing predictions are not invented.
13. Variable identity is explicit.
14. Outcome identity is explicit.
15. Conditions are explicit and non-empty.
16. Condition maps must match exactly for direct comparison.
17. Units are explicit.
18. Unit conversion is never implicit.
19. Time windows are explicit.
20. Time alignment is never inferred.
21. Numeric values must be finite.
22. Interval lower bounds cannot exceed upper bounds.
23. Categorical values remain categorical.
24. Unsupported operators remain insufficient.
25. Uncertainty is optional and never defaulted.
26. Uncertainty offsets are additive interval offsets only.
27. Interval envelopes are not probability distributions.
28. Measurement model references are preserved.
29. Selection model references are preserved.
30. Every prediction cross-product comparison is retained.
31. No preferred prediction match is selected.
32. No interval relation is treated as truth.
33. Disjoint intervals do not establish hypothesis falsity.
34. Overlapping intervals do not establish hypothesis equivalence.
35. Missing context is reported explicitly.
36. Explicit UNKNOWN is not converted into known adequacy.
37. No hypothesis is ranked or selected.
38. No experiment is selected or executed.
39. No knowledge is promoted.
40. Identical immutable inputs produce a deterministic digest.

## 8. Forty validation scenarios

1. Valid AL-265 packet is accepted.
2. Invalid packet format is rejected.
3. Missing AL-123 handoff identity is rejected.
4. Parent decision other than NO_HYPOTHESIS_SELECTED is rejected.
5. Fewer than two hypotheses is rejected.
6. Duplicate hypothesis ID is rejected.
7. Missing hypothesis version is rejected.
8. Non-list operationalizations are rejected.
9. Missing prediction ID is rejected.
10. Duplicate prediction ID is rejected.
11. Unknown hypothesis reference is rejected.
12. Missing variable ID is rejected.
13. Missing outcome ID is rejected.
14. Empty condition map is rejected.
15. Unsupported operator is rejected.
16. Missing typed value is rejected.
17. Non-finite numeric value is rejected.
18. Reversed interval is rejected.
19. Empty categorical values are rejected.
20. Missing unit is rejected.
21. Missing time window is rejected.
22. Malformed uncertainty is rejected.
23. Reversed uncertainty offsets are rejected.
24. Missing prediction for one hypothesis is reported.
25. Missing measurement context is enumerated.
26. Explicit UNKNOWN context remains explicit.
27. Matching variable/outcome/unit/time/conditions are comparable.
28. Variable mismatch is incomparable.
29. Outcome mismatch is incomparable.
30. Unit mismatch is incomparable without conversion.
31. Time-window mismatch is incomparable.
32. Condition mismatch is incomparable.
33. Equal declared intervals are identified.
34. Disjoint declared intervals are identified.
35. Overlapping declared intervals are identified.
36. Uncertainty offsets expand intervals exactly.
37. Categorical comparison remains insufficient.
38. Directional inequalities remain insufficient.
39. Identical inputs produce an identical digest.
40. Experiment selection, execution and promotion remain false.

## 9. Validation status

- Harness: `AGI_php/tests/al266_pairwise_prediction_mapper.php`.
- 30 assertions authored (26 direct checks + 4 rejection scenarios); NOT RUN.
- PHP lint: NOT RUN.
- EXP-142: NOT_STARTED.
- GitHub Actions/CI: NOT INVOKED.
- No physical, simulated or external experiment was executed.
