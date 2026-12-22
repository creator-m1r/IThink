# EXP-148 — AL-272 Evidence-Linked Latent Common-Cause Candidate Registry

**Experiment ID:** EXP-148  
**Algorithm:** AL-AR04-272  
**Status:** NOT_STARTED  
**Harness:** `AGI_php/tests/al272_latent_common_cause_candidate_registry_compiler.php`  
**Authored assertions:** 50 (30 direct checks + 20 rejection scenarios); NOT RUN  
**PHP lint:** NOT RUN  
**GitHub Actions/CI:** NOT INVOKED  
**Execution:** no physical, simulated or external experiment.

## Objective

Validate the AL-272 software boundary for compiling domain-grounded, externally supplied latent common-cause proposals into a deterministic evidence-linked candidate registry. Validate AL-271 parent integrity, ready-case gating, exact target-dimension matching, one hypothesized influence path per target, temporal declarations, falsifiable implications, evidence resolution, provenance counts and non-ranking/non-comparison boundaries.

This experiment validates software contracts only. It does not validate whether a proposed mechanism exists in the world, whether source content is true, whether declared independence groups are actually independent, or whether the candidate explains the observed data.

## Fixture

The fixture includes one AL-271 ready intake case with two observed dimensions and one domain proposal describing a possible common upstream physical mechanism. Two evidence records have distinct source IDs and independence groups with VERIFIED_PROVENANCE. The proposal contains one hypothesized influence path per target, a declared temporal position before both targets and one falsifiable implication.

Variants include a single verified source, unknown/late temporal position, malformed and unresolved evidence, blocked parent case, missing targets/paths and duplicate identifiers.

## Forty scenarios

1. Accept a valid AL-271 parent.
2. Reject invalid parent format.
3. Reject invalid parent algorithm identity.
4. Reject tampered parent digest.
5. Reject malformed intake-case collection.
6. Accept a ready intake case.
7. Reject a blocked intake case.
8. Reject an unknown intake-case ID.
9. Accept empty proposal list.
10. Reject associative proposal collection.
11. Reject duplicate proposal IDs.
12. Reject unknown candidate type.
13. Reject unknown origin kind.
14. Reject empty mechanism statement.
15. Reject missing origin reference.
16. Accept two exact target dimensions.
17. Reject fewer than two target dimensions.
18. Reject a target not present in intake case.
19. Reject duplicate target dimensions.
20. Accept complete influence paths.
21. Reject missing influence path.
22. Reject path targeting unknown variable.
23. Reject duplicate influence path.
24. Reject unresolved path evidence reference.
25. Reject invalid temporal position.
26. Preserve UNKNOWN temporal order.
27. Mark AFTER_TARGETS as non-common-cause alternative.
28. Reject missing falsifiable implication.
29. Reject malformed falsifiable implication.
30. Reject duplicate implication IDs.
31. Reject missing domain evidence refs.
32. Reject unresolved domain evidence ref.
33. Reject duplicate domain evidence ref.
34. Reject malformed evidence record.
35. Mark one verified source as provisional.
36. Mark two verified independent groups as unranked domain-supported candidate.
37. Preserve unverified provenance without upgrading status.
38. Verify evidence reference order is canonical.
39. Verify deterministic candidate and registry digests.
40. Verify no ranking, model comparison, causal-edge creation, experiment authorization, World Model mutation or knowledge promotion.

## Acceptance criteria

EXP-148 may be marked complete only after the focused harness and PHP lint actually run, each scenario has retained execution evidence, and an independent reviewer confirms:
- candidate proposals are grounded in explicit domain/source records rather than generated from co-occurring residuals;
- every target dimension and influence path is traceable;
- temporal order and falsifiability are explicit;
- provenance and declared source independence are not misrepresented as truth or statistical independence;
- candidates remain unranked until AL-122-08 applies a predeclared comparison contract;
- no causal edge or World Model mutation occurs.

The 50 authored assertions are NOT execution evidence. The 40 planned scenarios are NOT PASSED.

## Scientific boundaries

This experiment does not validate AL-122's causal discovery assumptions, identifiability, conditional-independence tests, MDL scoring, nonlinear causal models, or AL-122-08 model comparison. It does not establish a latent factor, causal mechanism, physical entity, biological variable, organizational cause or AGI capability.
