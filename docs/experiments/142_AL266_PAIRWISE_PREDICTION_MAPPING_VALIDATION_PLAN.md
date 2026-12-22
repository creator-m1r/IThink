# EXP-142 — AL-266 Pairwise Prediction Mapping

**Experiment ID:** EXP-142  
**Algorithm:** AL-AR04-266  
**Status:** NOT_STARTED  
**Harness:** `AGI_php/tests/al266_pairwise_prediction_mapper.php`  
**Authored assertions:** 28 (24 direct checks + 4 rejection scenarios); NOT RUN  
**PHP lint:** NOT RUN  
**CI / GitHub Actions:** NOT INVOKED  
**Execution:** deterministic in-memory fixture only; no external or physical experiment.

## Objective

Validate typed pairwise prediction mapping, exact comparability dimensions, interval/uncertainty arithmetic, explicit incompleteness, deterministic digest and epistemic boundaries.

## Fixture

Two versioned hypotheses are supplied with two typed predictions. Their variable, outcome, condition set, unit and time window initially match. Numeric intervals are disjoint after explicitly declared additive uncertainty offsets. Variants change interval overlap, conditions and units; negative cases cover duplicate IDs, unknown hypothesis references, reversed bounds and missing units.

## Forty scenarios

1. Accept valid AL-265 intake.
2. Reject invalid intake format.
3. Reject absent handoff owner identity.
4. Reject a parent winner decision.
5. Reject fewer than two hypotheses.
6. Reject duplicate hypothesis IDs.
7. Reject missing hypothesis version.
8. Reject non-list prediction input.
9. Reject missing prediction ID.
10. Reject duplicate prediction ID.
11. Reject unknown hypothesis reference.
12. Reject missing variable ID.
13. Reject missing outcome ID.
14. Reject empty conditions.
15. Reject unsupported operator.
16. Reject missing typed value.
17. Reject non-finite numeric values.
18. Reject reversed interval bounds.
19. Reject empty categorical list.
20. Reject missing unit.
21. Reject missing time window.
22. Reject malformed uncertainty.
23. Reject reversed uncertainty offsets.
24. Report a hypothesis with no typed predictions.
25. Enumerate missing measurement context.
26. Preserve explicit UNKNOWN context.
27. Compare records with matching dimensions.
28. Mark variable mismatch incomparable.
29. Mark outcome mismatch incomparable.
30. Mark unit mismatch incomparable without conversion.
31. Mark time-window mismatch incomparable.
32. Mark condition mismatch incomparable.
33. Detect identical intervals.
34. Detect disjoint intervals.
35. Detect overlapping intervals.
36. Expand intervals using explicit additive offsets.
37. Keep categorical comparisons insufficient.
38. Keep inequality comparisons insufficient.
39. Verify deterministic digest.
40. Verify no ranking, experiment selection, execution or knowledge promotion.

## Acceptance

The experiment may be marked complete only after every scenario has retained evidence, the harness and PHP lint have actually run, failures have tracked dispositions, and the output has been reviewed for false comparability or silent assumptions. The current authored assertions cover a subset of the 40 scenarios; source authoring is not execution evidence.

## Non-goals

No claim is made about scientific correctness, instrument calibration, probability distributions, causal identification, hypothesis truth, reviewer competence, experiment quality, AL-123-03 readiness, or AGI competence. The mapper compares declared typed inputs only.
