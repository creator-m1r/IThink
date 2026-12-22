# EXP-145 — AL-269 Diagnostic Utility Profile

**Experiment ID:** EXP-145  
**Algorithm:** AL-AR04-269  
**Owner procedure:** AL-123-05  
**Status:** NOT_STARTED  
**Harness:** AGI_php/tests/al269_diagnostic_utility_profiler.php  
**Authored assertions:** 40 (32 direct checks + 8 rejection scenarios); NOT RUN  
**PHP lint:** NOT RUN  
**GitHub Actions/CI:** NOT INVOKED  
**Execution:** no physical, simulated or external experiment.

## Objective

Validate the deterministic weighted pair-coverage profile over the exact version-pinned hypothesis-pair universe from AL-266, using candidate-level pair classifications from AL-268 and the candidate space from AL-267.

The experiment validates canonical parent digests, exact provenance, decision relevance weight contracts, pair identity and version pinning, four-way pair accounting, weighted coverage arithmetic, preservation of operational constraints and strict boundaries against probabilistic or scalar utility claims.

## Fixture design

The fixture includes two versioned hypotheses and one candidate. AL-268 classifies the single pair as separable. An explicit decision contract assigns a positive non-probabilistic relevance weight to the exact version-pinned pair. Variants change the pair status to overlapping, indeterminate or missing; alter parent digests and provenance; and test invalid weights.

## Forty scenarios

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
29. Reject duplicate candidate assessment IDs.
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

## Acceptance criteria

EXP-145 may be marked complete only after the harness and PHP lint actually run, every planned scenario has retained evidence, failures have documented dispositions, and independent review confirms that decision-relevance weights are not misrepresented as probabilities or priors.

The current harness covers a subset of the 40 planned scenarios. Authored assertions are not execution evidence. No scenario is considered passed merely because a fixture or test source exists.

## Boundaries

EXP-145 validates deterministic weighted pair accounting and parent-data integrity only. It does not validate the substantive decision context, correctness of the weight basis, likelihood functions, priors, entropy, expected information gain, monetary utility, cost-effectiveness, model adequacy, open-world hypothesis completeness, safety, legal permissions or experimental outcomes. It does not rank or select candidates, authorize action, execute experiments or promote knowledge.
