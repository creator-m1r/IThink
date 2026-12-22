# EXP-143 — AL-267 Experiment Candidate Space

**Experiment ID:** EXP-143  
**Algorithm:** AL-AR04-267  
**Owner procedure:** AL-123-03  
**Status:** NOT_STARTED  
**Harness:** `AGI_php/tests/al267_experiment_candidate_space.php`  
**Authored assertions:** 27 (20 direct checks + 7 rejection scenarios); NOT RUN  
**PHP lint:** NOT RUN  
**GitHub Actions/CI:** NOT INVOKED  
**Execution:** no physical, simulated or external experiment.

## Objective

Validate the deterministic compilation of explicit experiment-candidate proposals, exact provenance from AL-265 and AL-266, candidate-family and resource/permission preservation, explicit unavailability, declared search coverage, incomplete-state handling and epistemic boundaries.

## Fixture design

The fixture creates a canonical AL-265 packet with two versioned hypotheses and a canonical AL-266 prediction-map envelope that references the exact intake digest. A simulation candidate is declared with an explicit goal, operation, conditions, measured output, possible outcomes, resource requirements, permission state, safety state, reversibility, search basis and source reference.

Variants include an unavailable controlled intervention with explicit reasons and permission requirements, and a candidate with unknown availability/safety. Negative cases tamper with parent packet/map digests, create duplicate IDs, omit search-coverage fields, omit an unavailability reason, and attempt an invalid intervention permission self-exemption.

## Forty scenarios

1. Accept valid AL-265 intake.
2. Reject invalid AL-265 format.
3. Reject malformed AL-265 digest.
4. Reject tampered AL-265 packet.
5. Accept valid AL-266 map.
6. Reject invalid AL-266 format.
7. Reject malformed AL-266 digest.
8. Reject tampered AL-266 map.
9. Reject mismatched intake provenance.
10. Reject missing typed-prediction collection.
11. Reject non-list candidate proposals.
12. Reject fewer than two hypotheses.
13. Reject duplicate hypothesis IDs.
14. Preserve hypothesis versions.
15. Reject missing search ID.
16. Reject missing search scope.
17. Preserve searched candidate families.
18. Preserve excluded candidate families.
19. Preserve search limitations.
20. Accept a complete simulation declaration.
21. Reject missing candidate ID.
22. Reject duplicate candidate ID.
23. Reject unknown candidate kind.
24. Reject missing candidate goal.
25. Reject missing candidate operation.
26. Reject empty conditions.
27. Reject malformed measured outputs.
28. Reject malformed possible outcomes.
29. Reject malformed resource requirements.
30. Reject malformed required permissions.
31. Reject invalid availability state.
32. Reject unavailable candidate without a reason.
33. Reject available candidate with an unavailability reason.
34. Reject controlled intervention self-exemption.
35. Reject reviewed-permitted state without a permission basis.
36. Preserve unavailable candidate and reason.
37. Preserve unknown availability and incomplete status.
38. Preserve unknown safety/permission state as incomplete.
39. Verify deterministic candidate-space digest.
40. Verify no discriminability assessment, ranking, selection, authorization or execution is claimed.

## Acceptance criteria

EXP-143 can be marked complete only after all 40 scenarios have retained evidence, the harness and PHP lint have actually run, failures have documented dispositions, and the output has been independently inspected for false claims of completeness or permission.

The current harness covers a subset of the 40 planned scenarios. Authored assertions are not execution evidence. No scenario is considered passed merely because a fixture or test source exists.

## Boundaries

This experiment validates software contracts only. It does not validate scientific quality, actual resource availability, safety, legal permissions, instrument calibration, candidate usefulness, discriminability, causal identification, or physical execution. It does not promote knowledge or raise AL-123 maturity beyond the documented implementation state.
