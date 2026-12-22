# EXP-146 — AL-270 Model Adequacy Assessment

**Experiment ID:** EXP-146  
**Algorithm:** AL-AR04-270  
**Owner procedure:** AL-123-06  
**Status:** NOT_STARTED  
**Harness:** `AGI_php/tests/al270_model_adequacy_assessor.php`  
**Authored assertions:** 54 (44 direct checks + 10 rejection scenarios); NOT RUN  
**PHP lint:** NOT RUN  
**GitHub Actions/CI:** NOT INVOKED  
**Execution:** no physical, simulated or external experiment.

## Objective

Validate the deterministic, open-world typed interval-coverage audit over the exact AL-269 parent candidate set. Validate model-set identity/version pinning, prediction and observation provenance, exact context matching, interval semantics, comparability/measurement/selection/scenario gates, model applicability, open-world coverage-gap reporting, canonical input manifests and deterministic output digest.

## Fixture design

The fixture includes one AL-269 candidate, a version-pinned model set, two hypothesis prediction envelopes in the same typed context and a measured observation interval. Variants cover a compatible observation, a disjoint observation, blocked measurement/selection/scenario cases, unknown gates, out-of-scope predictions, context mismatches, missing evidence and tampered parent provenance.

## Forty scenarios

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

## Acceptance criteria

EXP-146 may be marked complete only after the harness and PHP lint actually run, every planned scenario has retained evidence, failures have documented dispositions, and independent review confirms that a coverage gap is not misrepresented as proof that all current hypotheses are false.

The current harness contains 54 authored assertions. Authored assertions are not execution evidence. The 40 planned scenarios are not considered passed merely because a fixture or test source exists.

## Boundaries

EXP-146 validates typed interval compatibility and deterministic open-world coverage accounting only. It does not validate scientific claims, perform statistical goodness-of-fit, estimate parameters, identify causal mechanisms, verify measurement calibration, prove selection ignorability, discover latent variables, establish hypothesis-space completeness, falsify theories, authorize experiments, mutate active models or promote knowledge. Full interpretation remains with AL-041; causal error decomposition remains with AL-86; AL-122 and AL-129 retain their respective responsibilities.
