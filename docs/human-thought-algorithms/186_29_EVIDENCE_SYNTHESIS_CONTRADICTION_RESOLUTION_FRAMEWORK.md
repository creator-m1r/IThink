# AL-186.29 — Evidence Synthesis and Contradiction Resolution Framework

**ID:** AL-186.29  
**Version:** 1.0.0  
**Component:** `AGI_php/src/EvidenceSynthesisContradictionFramework.php`  
**Parent:** AL-186.28 Evidence Quality and Independence Analyzer  
**Validation:** EXP-118, T18629-01–T18629-40  
**Maturity:** L1 — PHP lint and runtime tests not run.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-186.29 compares explicitly selected research result pairs, detects when direct numerical comparison is structurally inappropriate, identifies candidate conflicts, preserves competing explanations, and derives a list of additional observations explicitly proposed by those explanations.

The framework is a conservative comparison and research-planning component. It does not decide which claim is true, discard inconvenient results, infer causal explanations, normalize units without an explicit future conversion contract, or automatically close a contradiction.

## 2. Research basis

Cochrane Handbook Chapter 10 states that study results should not be combined merely because they are available: participants, interventions, comparisons and outcomes must be sufficiently similar for a meaningful synthesis. It distinguishes clinical, methodological and statistical heterogeneity, warns that differences in methods and outcome measurement can mean studies are not estimating the same quantity, and recommends checking data before attributing variation to a substantive cause. It also cautions that post-hoc heterogeneity exploration is hypothesis-generating and that simple thresholds can mislead.

Chapter 15 emphasizes interpreting results in context, reporting uncertainty and avoiding over-reliance on arbitrary significance thresholds. AL-186.29 adopts the general engineering lesson: comparison eligibility and context must be explicit, and a synthesis report must preserve uncertainty and limitations.

Sources:
- Cochrane Handbook, Chapter 10, Analysing data and undertaking meta-analyses: https://www.cochrane.org/authors/handbooks-and-manuals/handbook/current/chapter-10
- Cochrane Handbook, Chapter 15, Interpreting results and drawing conclusions: https://www.cochrane.org/authors/handbooks-and-manuals/handbook/current/chapter-15

These sources concern systematic reviews and intervention studies. They inform conservative synthesis principles; their clinical statistical procedures are not automatically imported into engineering or other research domains.

## 3. Input model

API:

```php
$framework = new EvidenceSynthesisContradictionFramework();
$report = $framework->analyze($results, $comparisons, $hypotheses);
```

All top-level inputs are lists.

### 3.1 Research result

Each result has:
- `result_id`: unique non-empty identifier;
- `claim_id`: referenced claim identifier from the upstream provenance graph;
- `quantity`: explicit measured or computed quantity name;
- `value`: finite integer or floating-point value;
- `unit`: explicit unit label;
- `method_id`: recorded method profile identifier;
- `context`: non-empty associative object of named conditions;
- `evidence_ids`: non-empty list of upstream evidence identifiers.

Optional `uncertainty` is a non-negative finite numeric half-width in the same unit as `value`. In this version it is treated only as a symmetric interval radius: [value − uncertainty, value + uncertainty]. The field is not interpreted as a standard deviation, standard error, confidence interval, expanded uncertainty or probability unless an upstream schema explicitly establishes that meaning. Because AL-186.29 does not carry that semantic metadata yet, callers must not supply unlike uncertainty concepts as if they were interchangeable.

### 3.2 Comparison request

Each comparison explicitly identifies:
- unique `comparison_id`;
- `result_a_id` and `result_b_id`;
- `absolute_tolerance`: caller-specified non-negative tolerance in the shared unit;
- `required_matching_context_keys`: list of context keys that must be present and equal.

The component does not choose pairs automatically. Pair selection is a research decision and must remain inspectable.

### 3.3 Competing explanation

Each hypothesis record has:
- unique `hypothesis_id`;
- `comparison_id` it attempts to explain;
- non-empty `explanation`;
- explicit `state`;
- `discriminating_observations`: list of observations that could distinguish this explanation from alternatives;
- `supporting_evidence_ids`: list of upstream evidence IDs supplied by the caller.

Allowed states: `PROPOSED`, `UNDER_REVIEW`, `TESTED_INCONCLUSIVE`, `SUPPORTED_BY_RECORDED_TEST`, `CONTRADICTED_BY_RECORDED_TEST`, `UNRESOLVED`. These states are caller assertions and are preserved; the framework does not transition them automatically. Supporting evidence IDs are preserved as supplied; resolving them against the AL-186.27 evidence store is a responsibility of the integrating layer.

## 4. Comparison eligibility

The engine checks:
1. quantity labels match;
2. unit labels match exactly;
3. all required context keys exist on both records and have canonical-equal values;
4. method identifiers match.

A mismatch in quantity or unit makes the pair `NOT_COMPARABLE`. Unit conversion is not inferred from unit names, symbols or numerical magnitudes.

A context mismatch produces `CONTEXT_DIFFERENCE_REQUIRES_REVIEW`. A method mismatch produces `METHOD_DIFFERENCE_REQUIRES_REVIEW`. A method difference may explain a difference, but is not itself proof of bias or invalidity.

If quantity, unit, required context and method are aligned, the engine compares the numeric intervals. It uses only the caller-provided absolute tolerance and the explicitly defined symmetric uncertainty half-width. It does not estimate tolerance from observed results.

## 5. Candidate conflict classification

For eligible result pairs:
- if uncertainty intervals overlap after applying the supplied absolute tolerance, classification is `NO_DIRECT_CONFLICT_DETECTED`;
- if intervals do not overlap, classification is `CONFLICT_CANDIDATE`.

This is a screening result, not a statistical hypothesis test or scientific contradiction verdict. The engine does not model covariance, dependence, systematic error, calibration uncertainty, distributions, sample size, uncertainty coverage, or correlated measurement errors. Overlapping intervals do not prove agreement; non-overlapping intervals do not identify the cause.

## 6. Competing explanations

Hypotheses are attached to a comparison by explicit `comparison_id`. Multiple explanations may coexist, including explanations that contradict one another. Each keeps its own state, description, evidence references and discriminating observations.

The engine returns a de-duplicated list of the declared discriminating observations. It does not rank explanations, infer likelihoods, select a winner or rewrite hypothesis states. A later experiment can add new evidence and a new review event; it must not erase the earlier hypothesis or comparison.

## 7. Additional observation planning

The resolution plan contains:
- comparison ID;
- unresolved flag;
- all candidate explanations;
- union of explicitly proposed discriminating observations;
- `automatic_resolution = false`.

The observation list is a proposal register, not an automatically executable laboratory protocol. A human or authorized experiment planner must add operational parameters, safety controls, instrumentation, calibration, sample design, stop criteria and acceptance conditions before execution.

## 8. Output and statuses

Top-level statuses:
- `ANALYZED`: all structural validations passed;
- `INVALID_INPUT`: one or more top-level collections are not lists;
- `INVALID_GRAPH`: record, reference or comparison validation failed.

Pair classifications:
- `NOT_COMPARABLE`;
- `CONTEXT_DIFFERENCE_REQUIRES_REVIEW`;
- `METHOD_DIFFERENCE_REQUIRES_REVIEW`;
- `CONFLICT_CANDIDATE`;
- `NO_DIRECT_CONFLICT_DETECTED`.

The report explicitly sets:
- `automatic_winner_selection = false`;
- `evidence_truth_established = false`;
- `hypotheses_preserved = true`.

## 9. Error handling

The engine reports structured issue codes and input paths for malformed records, duplicate IDs, missing result references, invalid numeric values, non-finite numbers, invalid uncertainty, missing evidence IDs, invalid context shape, malformed comparison tolerance, and invalid hypothesis references/states.

No partially analyzed report is emitted as successful when validation issues exist.

## 10. Procedures AL18629.01–AL18629.40

01. Require result list. 02. Require comparison list. 03. Require hypothesis list. 04. Validate result record. 05. Validate unique result ID. 06. Require claim ID. 07. Require quantity. 08. Require finite numeric value. 09. Require explicit unit. 10. Require method ID. 11. Require non-empty context map. 12. Require evidence references. 13. Validate optional uncertainty. 14. Validate unique comparison ID. 15. Resolve result A. 16. Resolve result B. 17. Reject self-comparison. 18. Validate absolute tolerance. 19. Validate required context keys. 20. Compare quantity identity. 21. Compare unit identity. 22. Compare required context. 23. Compare method identity. 24. Refuse implicit unit conversion. 25. Classify non-comparable pairs. 26. Construct declared uncertainty intervals. 27. Apply caller tolerance. 28. Identify conflict candidates. 29. Preserve no-conflict screening result. 30. Validate hypothesis IDs. 31. Resolve comparison references. 32. Preserve competing explanations. 33. Preserve caller hypothesis state. 34. Preserve supporting evidence IDs. 35. Collect discriminating observations. 36. De-duplicate observation proposals. 37. Emit unresolved comparison plans. 38. Disable automatic winner selection. 39. Disable automatic contradiction closure. 40. Emit explicit non-claims and diagnostics.

## 11. Invariants INV18629-01–INV18629-40

01. Result records have stable IDs. 02. Result IDs are unique. 03. Claims remain separately identified. 04. Quantity is explicit. 05. Unit is explicit. 06. Numeric values are finite. 07. Method is explicit. 08. Context is explicit. 09. Evidence references are retained. 10. Uncertainty is non-negative. 11. Uncertainty semantics are limited to declared symmetric half-width. 12. Comparison pairs are caller-selected. 13. Comparison IDs are unique. 14. Self-comparison is invalid. 15. Tolerance is caller-supplied. 16. Quantity mismatch blocks numeric comparison. 17. Unit mismatch blocks numeric comparison. 18. Unit conversion is never guessed. 19. Required context mismatch blocks numeric comparison. 20. Method mismatch requires review. 21. Method mismatch is not proof of bias. 22. Context mismatch is not proof of causation. 23. Interval overlap is not proof of equivalence. 24. Interval non-overlap is only a conflict candidate. 25. No statistical significance is inferred. 26. Covariance is not assumed absent or present. 27. Competing hypotheses coexist. 28. Hypothesis states are not auto-transitioned. 29. Supporting evidence IDs are preserved. 30. Discriminating observations are explicit. 31. Observation proposals are not executable protocols. 32. Historical results are not overwritten. 33. No evidence is silently discarded. 34. No automatic hypothesis ranking. 35. No automatic winner selection. 36. No automatic contradiction closure. 37. Unknowns remain visible. 38. Output is deterministic for the same ordered inputs. 39. No scientific truth is established. 40. Report states its epistemic boundaries.

## 12. Test scenarios T18629-01–T18629-40

01. Non-list results rejected. 02. Non-list comparisons rejected. 03. Non-list hypotheses rejected. 04. Invalid result record rejected. 05. Duplicate result ID rejected. 06. Missing claim ID rejected. 07. Missing quantity rejected. 08. Non-numeric result rejected. 09. Infinite result rejected. 10. Missing unit rejected. 11. Missing method rejected. 12. Empty context rejected. 13. Missing evidence references rejected. 14. Negative uncertainty rejected. 15. Duplicate comparison ID rejected. 16. Unknown result A rejected. 17. Unknown result B rejected. 18. Self-comparison rejected. 19. Negative tolerance rejected. 20. Invalid context key list rejected. 21. Quantity mismatch is not comparable. 22. Unit mismatch is not comparable. 23. Context mismatch requires review. 24. Method mismatch requires review. 25. Implicit unit conversion is not performed. 26. Equal eligible values show no direct conflict. 27. Overlapping declared intervals show no direct conflict. 28. Non-overlapping intervals yield conflict candidate. 29. Tolerance affects interval comparison. 30. Duplicate hypothesis ID rejected. 31. Unknown hypothesis comparison rejected. 32. Empty explanation rejected. 33. Unknown hypothesis state rejected. 34. Invalid discriminating observations rejected. 35. Multiple explanations remain present. 36. Hypothesis states remain unchanged. 37. Discriminating observations are deduplicated. 38. No automatic winner is selected. 39. No automatic contradiction closure occurs. 40. Scientific truth remains unasserted.

## 13. Complexity

Let R be the number of result records, C the number of requested comparisons, H the number of hypotheses, and K the total number of required context keys inspected. Indexing and record validation are expected O(R+H+C). Pair comparison costs O(C·K) plus canonicalization cost for compared context values. Hypothesis association and observation aggregation are O(H+C) expected with hash-indexed grouping; this first implementation uses bounded list filtering per comparison, so the conservative worst case is O(C·H). Memory is O(R+C+H+O), where O is the number of distinct proposed observations.

This component does not perform an all-pairs search. Candidate pair generation is deliberately explicit so that research intent and computational cost remain reviewable.

## 14. Acceptance and maturity

Acceptance requires manual review of comparison eligibility, unit and context handling, uncertainty semantics, method mismatch handling, preservation of hypotheses, and non-claims. PHP lint, tests, GitHub Actions and CI are not run. All 40 scenarios remain NOT_STARTED. AL-186.29 remains L1.

**Conclusion:** AL-186.29 gives IThink a conservative mechanism for comparing research results, identifying conflict candidates, preserving competing explanations and proposing discriminating observations without pretending that a numerical difference alone reveals its cause.
