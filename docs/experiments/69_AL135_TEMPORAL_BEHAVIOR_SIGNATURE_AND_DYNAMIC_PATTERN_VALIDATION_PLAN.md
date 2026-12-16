# EXP-135-25 — Temporal behavior signatures and cross-episode dynamic pattern composition

**Date:** 2026-12-16  
**Architecture:** `docs/architecture/00AR-04_AL-AR04-135_MULTILEVEL_CAUSAL_REASONING_MECHANISM_INTERACTION_AND_COMPLEX_SYSTEM_DYNAMICS.md`  
**Procedure:** AL135-25  
**Status:** L1 — validation design only; no implementation or experiment execution is claimed.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

---

## 1. Purpose

This plan validates the composition layer that assembles versioned temporal behavior signatures from specialized source algorithms and compares them across episodes. It tests whether AL135-25 can identify descriptive dynamic-pattern candidates while preserving time bases, temporal resolution, missingness, uncertainty, source evidence status and causal ownership.

It does not validate AL-164 state estimation, AL-166 temporal identifiability, AL-176 change-point detection, AL-177 shift localization, AL-212 feedback-loop discovery, AL-217/230 causal mechanism change detection, or AL-140 physical model validity. Those algorithms must be tested independently.

## 2. Research questions

- **RQ-01:** Can the signature preserve the difference between observed, inferred, predicted and interpolated values?
- **RQ-02:** Can temporal signatures compare episodes without erasing process-time, observation-time and delivery-time distinctions?
- **RQ-03:** Does feature-level comparison detect differences hidden by aggregate trajectory similarity?
- **RQ-04:** Does multiscale representation preserve fast transitions hidden by coarse aggregation?
- **RQ-05:** Can the procedure distinguish statistical change points from semantic event boundaries?
- **RQ-06:** Can it distinguish repeated trajectory shape from repeated state-transition structure?
- **RQ-07:** Can it avoid upgrading descriptive similarity to causal mechanism identity?
- **RQ-08:** Can ambiguous alignments and incomplete intervals remain explicit?
- **RQ-09:** Can signatures be reproduced deterministically under identical inputs and policies?
- **RQ-10:** What are the CPU, RAM and alignment costs of bounded signature construction and comparison?

## 3. Hypotheses and falsification criteria

- **H1:** Provenance-preserving signatures retain evidence status and uncertainty across composition.
- **H2:** Feature-level and transition-level comparison detects important differences that a single trajectory similarity score can hide.
- **H3:** Multiscale signatures reveal transitions hidden by coarse aggregation when source sampling supports them.
- **H4:** Temporal comparability checks prevent invalid comparisons caused by incompatible clocks, sampling rates or time bases.
- **H5:** The method can produce descriptive pattern candidates without making causal claims.
- **H6:** Bounded alignment and compact interval representations can operate within CPU/RAM budgets on target weak hardware.
- **H7:** A signature can be deterministic when all source versions, feature definitions and policies are fixed.
- **H8:** If source evidence is incomplete or temporally unresolved, abstention/qualification is preferable to forced alignment.

All hypotheses may be rejected. Confirmatory thresholds and holdout sets must be frozen before evaluation.

## 4. Benchmark construction

### 4.1 Synthetic temporal systems

Generate episodes from transparent deterministic generators with known ground truth:
- piecewise-constant state;
- monotonic increase/decrease;
- acceleration/deceleration;
- threshold-triggered transitions;
- delayed response;
- damped and sustained oscillation;
- periodic and quasi-periodic behavior;
- saturation;
- hysteresis;
- accumulation and depletion;
- coupled multivariate trajectories;
- feedback systems with known topology;
- regime-switching systems;
- gradual parameter drift;
- abrupt mechanism change;
- recurring regimes;
- identical trajectory shapes produced by different mechanisms;
- similar mechanisms producing different trajectories under changed inputs.

Each generated episode must include system ID, episode ID, generator version, seed, exact model equations/rules, time basis, sampling policy, measurement noise, missingness, interventions and provenance. Retrieval/comparison procedures must not see the hidden generator ground truth.

### 4.2 Sampling and timing conditions

Construct independent test strata:
1. regular single-rate sampling;
2. irregular sampling;
3. multirate channels;
4. clock offset;
5. clock drift;
6. sensor latency;
7. transport latency;
8. filter/group delay;
9. temporal aggregation;
10. subsampling;
11. missing intervals;
12. timestamp uncertainty;
13. coarse sampling that hides a fast transition;
14. adequate sampling that resolves the same transition.

### 4.3 Representation-status conditions

Include:
- direct observations;
- calibrated measurements;
- inferred latent-state estimates;
- model-predicted values;
- interpolated values;
- unknown intervals;
- conflicting segmentation hypotheses;
- alternative state estimates;
- uncertain event boundaries.

### 4.4 Cross-episode comparison classes

- same mechanism, same context, different noise;
- same mechanism, different input;
- same mechanism, different initial state;
- same trajectory shape, different mechanism;
- same transition order, different dwell time;
- same dwell time, different transition order;
- same event boundary, different statistical shift magnitude;
- statistical change without semantic event boundary;
- recurring regime with changed external conditions;
- apparent similarity caused by time normalization;
- false similarity caused by missing intervals;
- false difference caused by clock misalignment.

## 5. Experimental arms and baselines

- **B0 Raw overlay:** compare raw observations without typed temporal metadata; diagnostic baseline only.
- **B1 Single-scale feature signature:** extract descriptors at one predeclared scale.
- **B2 Multiscale signature:** preserve separate scale representations.
- **B3 Event-order comparison:** compare transition order and interval constraints only.
- **B4 Feature-level comparison:** compare typed descriptors with units and uncertainty.
- **B5 Full AL135-25:** source-aware signature construction, temporal comparability, multiscale features, alternative alignments and disanalogy reporting.
- **B6 Aggregate similarity score:** diagnostic ablation to measure hidden mismatches.
- **B7 Oracle temporal alignment:** diagnostic upper bound using ground-truth alignment unavailable to AL135-25.
- **B8 Always abstain:** coverage floor and selective-risk baseline.
- **B9 Full mechanistic ground truth:** used only for evaluation, never as an operational input.

## 6. Leakage and provenance controls

1. Split by generator seed and underlying mechanism family.
2. Keep near-duplicate trajectories in the same partition.
3. Keep all episodes derived from one latent system instance in one partition.
4. Lock confirmatory holdout before tuning features or alignment policies.
5. Do not expose hidden mechanism identity to AL135-25.
6. Do not expose future observations in online-style comparisons.
7. Keep predicted and observed values separately typed.
8. Keep interpolated values separately typed and excluded from observed evidence metrics.
9. Preserve common provenance lineage for copied or transformed episodes.
10. Do not count multiple feature families from one source observation as independent evidence.
11. Invalidate contaminated holdout partitions.
12. Keep generator, feature extractor, signature and alignment versions immutable per run.

## 7. Metrics

### 7.1 Signature integrity

- source provenance completeness;
- evidence-status preservation rate;
- uncertainty preservation rate;
- missing-interval preservation;
- time-basis integrity;
- deterministic serialization/replay rate;
- invalid feature extraction count.

### 7.2 Dynamic comparison

- transition-order accuracy;
- interval boundary distance;
- dwell-time error;
- delay estimation error where identifiable;
- feature-wise precision/recall;
- multiscale transition recovery;
- alignment ambiguity detection;
- false dynamic-match rate;
- false dynamic-mismatch rate;
- disanalogy detection;
- scope qualification accuracy.

### 7.3 Epistemic discipline

- observed/inferred/predicted collapse count (must be zero);
- causal overclaim count (must be zero);
- event/change-point conflation count (must be zero);
- unreported non-comparability count (must be zero);
- unauthorized source-status upgrade count (must be zero).

### 7.4 Resource costs

- CPU time per signature;
- CPU time per comparison;
- peak RAM;
- alignment candidate count;
- feature count;
- cache hit/miss;
- incremental recomputation cost;
- deterministic replay time;
- early termination and incomplete-result rate.

Quality, epistemic integrity and resource cost must be reported separately.

## 8. Predeclared acceptance requirements

Numeric thresholds must be selected and frozen before confirmatory holdout. Regardless of threshold:

1. All source records retain exact IDs, versions and provenance.
2. Observed, inferred, predicted and interpolated values remain distinct.
3. Original time axes are retained alongside normalized comparison axes.
4. Inadequate temporal resolution blocks claims about unresolved delays/transitions.
5. Alternative alignments remain visible where ambiguity exists.
6. Event boundaries and statistical change points remain distinct.
7. Trajectory similarity is never sufficient to claim causal identity.
8. Every dynamic-pattern candidate includes matched and unmatched features.
9. Incomplete source coverage yields INCOMPLETE/PARTIALLY_COMPARABLE, not a complete negative result.
10. Deterministic replay produces identical signatures under identical inputs and policies.
11. CPU/RAM use is reported on target hardware.
12. No source model or persistent knowledge is automatically modified.

## 9. Scenario matrix

- **EXP-135-25-01:** same trajectory shape arises from two different mechanisms; output remains descriptive.
- **EXP-135-25-02:** same mechanism produces different trajectories under changed inputs; differences are retained.
- **EXP-135-25-03:** same transition order but different dwell times; dwell-time difference is explicit.
- **EXP-135-25-04:** same dwell times but different transition order; full dynamic match is rejected.
- **EXP-135-25-05:** coarse aggregation hides a fast transition visible at fine resolution.
- **EXP-135-25-06:** insufficient sampling makes a delay unidentifiable; procedure refuses a delay claim.
- **EXP-135-25-07:** two channels use different clocks; time-basis compatibility is checked.
- **EXP-135-25-08:** clock drift changes apparent transition order; alternative alignment and uncertainty are preserved.
- **EXP-135-25-09:** sensor latency is confused with process delay; source latency metadata prevents the conflation.
- **EXP-135-25-10:** a predicted state is compared with an observed state; statuses remain distinct.
- **EXP-135-25-11:** an interpolated point fills a gap; it is not counted as an observation.
- **EXP-135-25-12:** a missing interval may contain a transition; the report preserves unknown interval.
- **EXP-135-25-13:** a statistical change point occurs without a semantic event boundary; statuses remain separate.
- **EXP-135-25-14:** a semantic event boundary occurs without a strong statistical shift; AL-150 evidence remains available.
- **EXP-135-25-15:** a candidate oscillation is generated from too few cycles; periodicity remains unresolved.
- **EXP-135-25-16:** time normalization hides a physically meaningful time constant; the policy is flagged.
- **EXP-135-25-17:** two alternative alignments are plausible; both are retained.
- **EXP-135-25-18:** similar multivariate trajectory occurs with different dependency structure; difference is preserved.
- **EXP-135-25-19:** a feedback-loop candidate exists but is unvalidated; AL-212 remains owner.
- **EXP-135-25-20:** a mechanism change candidate exists; AL-217/230 remain owners of validation.
- **EXP-135-25-21:** latent state is partially observable; uncertainty propagates into the signature.
- **EXP-135-25-22:** source episode provenance is incomplete; confirmatory comparison is blocked.
- **EXP-135-25-23:** feature normalization uses incompatible units; comparison is rejected.
- **EXP-135-25-24:** candidate pattern is descriptive only; no causal promotion occurs.
- **EXP-135-25-25:** candidate appears across environments; invariance is not assumed without AL-165/AL-201 checks.
- **EXP-135-25-26:** resource budget expires during alignment; output is INCOMPLETE with a stop reason.
- **EXP-135-25-27:** source version changes; dependent signature cache is invalidated.
- **EXP-135-25-28:** deterministic replay with identical versions and policies reproduces identical signature and comparison outputs.

## 10. Statistical protocol

1. Determine sample sizes by power analysis or exhaustive enumeration before confirmatory runs.
2. Use paired episode comparisons across experimental arms.
3. Report all seeds and full result distributions.
4. Separate feature/alignment tuning from confirmatory evaluation.
5. Report confidence intervals or exact finite counts.
6. Stratify by sampling condition, temporal scale, missingness, mechanism family and context.
7. Report worst-case behavior and all critical regressions.
8. Preserve raw observations, source outputs, signatures, comparison reports and code commits.
9. Record hardware, OS, runtime, precision and resource budgets.
10. Do not infer human cognitive equivalence from synthetic results.
11. Do not infer AGI capability from dynamic-pattern benchmark performance.
12. Treat absent ground truth as unknown rather than a negative label.

## 11. Implementation sequence

1. Implement typed temporal signature data contracts.
2. Implement source adapters for AL-149/150/164/166/176/177/212/217/230.
3. Implement immutable source-version and provenance registry.
4. Implement temporal comparability gate.
5. Implement basic event-order and interval comparison.
6. Implement typed feature extraction with unit validation.
7. Implement multiscale representation.
8. Implement bounded alignment and alternative alignment preservation.
9. Implement candidate generation with disanalogy reporting.
10. Implement downstream owner handoffs.
11. Add deterministic serialization and selective cache invalidation.
12. Run unit tests and exhaustive synthetic fixtures.
13. Run medium and large resource tests.
14. Freeze thresholds and holdout before confirmatory runs.
15. Submit results for independent review.
16. Keep persistent model updates behind governance.

## 12. Status and limitations

This plan is a validation design only. It does not claim that AL135-25 is implemented, that any experiment has been run, that dynamic pattern discovery has improved, or that IThink reproduces human temporal cognition. AL135-25 remains L1 until implementation, unit tests, integration tests, controlled experiments and independent review are complete.
