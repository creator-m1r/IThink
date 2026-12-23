# EXP-144 — AL-268 Discriminability Assessment

**Experiment ID:** EXP-144  
**Algorithm:** AL-AR04-268  
**Owner procedure:** AL-123-04  
**Status:** NOT_STARTED  
**Harness:** AGI_php/tests/al268_discriminability_assessor.php  
**Authored assertions:** 32 (24 direct checks + 8 rejection scenarios); NOT RUN  
**PHP lint:** NOT RUN  
**GitHub Actions/CI:** NOT INVOKED  
**Execution:** no physical, simulated or external experiment.

## Objective

Validate AL-268's narrow deterministic calculation of numeric prediction-envelope separability under explicit candidate-specific measurement contracts. Validate parent digest integrity, exact AL-267-to-AL-266 provenance, exact prediction matching, uncertainty and measurement-error envelope construction, strict instrument-resolution threshold, conservative selection/causal gates, unsupported operator behavior and non-authorization boundaries.

## Fixture design

The fixture includes two hypotheses and one typed INTERVAL prediction per hypothesis. Their declared ranges are disjoint. A candidate-specific measurement contract declares exact variable, outcome, unit, time window, conditions, instrument resolution, measurement-error offsets, selection status and non-causal applicability. Variants create overlapping intervals, a gap no larger than instrument resolution, unknown selection status, a possibly blocked causal path, missing contracts, condition mismatch and unsupported directional operators.

## Forty scenarios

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

## Acceptance criteria

EXP-144 can be marked complete only after the harness and PHP lint actually run, every planned scenario has retained evidence, failures have documented dispositions, and independent review confirms that conditional interval arithmetic is not represented as a scientific conclusion.

The current harness covers a subset of the 40 planned scenarios. Authored assertions are not execution evidence. No scenario is considered passed merely because a fixture or test source exists.

## Boundaries

EXP-144 validates software contracts and deterministic interval arithmetic only. It does not validate scientific models, instrument calibration, real measurement error, sample selection, causal identification, statistical power, physical feasibility, legal permissions, candidate utility, or experimental outcomes. No candidate is selected, no action authorized, and no knowledge promoted.
