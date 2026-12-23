# EXP-141 — AL-265 Disagreement Decomposition and AL-123 Research Intake

**Experiment ID:** EXP-141  
**Algorithm:** AL-AR04-265  
**Status:** NOT_STARTED  
**Validation harness:** `AGI_php/tests/al265_disagreement_research_intake.php`  
**Authored assertions:** 40 (36 direct checks + 4 rejection scenarios); NOT RUN  
**PHP lint:** NOT RUN  
**CI / GitHub Actions:** NOT INVOKED  
**Execution mode:** deterministic SQLite in-memory fixture only; no external experiment, physical intervention, or production memory mutation.

## 1. Objective

Validate that AL-265 converts an immutable AL-231 matrix and complete AL-264 pairwise review histories into a reproducible AL-123 research-intake packet without making scientific judgments, averaging reviewers, selecting experiments, authorizing actions, or promoting knowledge.

## 2. Fixture design

The fixture includes:
- two versioned competing hypotheses, including a historical version 2;
- one version-pinned verified evidence record;
- two different relation codings for one evidence × hypothesis cell;
- two diagnosticity levels for the same cell;
- a third relation for the alternative hypothesis;
- one persisted pairwise review case;
- two append-only reviewer decisions expressing positions on opposite hypotheses;
- an explicit context-complete packet for checking AL-123 intake readiness.

The fixture is synthetic. It validates contract behavior only; it does not establish empirical reliability, reviewer competence, scientific truth, or the effectiveness of any experiment.

## 3. Forty validation scenarios

1. Accept a valid persisted AL-231 parent matrix.
2. Reject an unknown matrix ID.
3. Reject an unknown matrix version.
4. Reject a mismatched matrix version.
5. Reject a parent with a different analysis contract.
6. Reject a parent whose decision is not NO_HYPOTHESIS_SELECTED.
7. Reject an absent pairwise case list.
8. Reject a partial pairwise case list.
9. Reject duplicate pairwise case IDs.
10. Reject a foreign pairwise case ID.
11. Reject a pairwise case absent from the temporal repository.
12. Reject review history with invalid event digest.
13. Report a pairwise case with no review events.
14. Map SUPPORTS left and SUPPORTS right to divergent positions.
15. Map SUPPORTS and CHALLENGES on the same hypothesis to divergent positions.
16. Map CHALLENGES right to the left-side position.
17. Preserve NEEDS_MORE_EVIDENCE as a request.
18. Preserve DEFERRED as an unresolved review state.
19. Preserve WITHDRAWN in raw history without treating it as a vote.
20. Preserve multiple reviewers as separate records.
21. Preserve multiple events from one reviewer as separate records.
22. Surface AL-231 relation-coding disagreement.
23. Surface diagnosticity disagreement separately.
24. Preserve rationales as opaque text.
25. Surface missing matrix coding.
26. Surface unknown matrix coding.
27. Preserve unverified evidence status.
28. Preserve exact version-pinned evidence references and provenance.
29. Preserve source-independence groups without asserting independence.
30. Surface incomplete hypothesis operationalization.
31. Preserve pairwise prediction requirements and hypothesis versions.
32. List all ten missing AL-123 intake inputs when context is absent.
33. Block the handoff when any mandatory AL-123 field is absent.
34. Accept explicit UNKNOWN as an explicit unknown, not as evidence of adequacy.
35. Mark a complete explicitly supplied intake as READY_FOR_AL123_REVIEW.
36. Keep AL123_NOT_INVOKED even when the intake packet is ready.
37. Never emit an experiment selection.
38. Never emit authorization, execution, or knowledge promotion.
39. Produce a deterministic digest for identical immutable inputs.
40. Produce a different digest when packet content changes.

## 4. Authored preflight harness

Current test file includes:
- 30 direct assertions;
- 4 rejection scenarios;
- 40 total authored assertions.

This count describes source code only. It is not a test result. The harness has not been executed.

## 5. Acceptance conditions

EXP-141 may be marked complete only after:
1. all 40 scenarios have explicit evidence records;
2. the harness has been run in the declared PHP/runtime environment;
3. PHP lint and the focused harness have been executed and their exact outputs retained;
4. every failure has a tracked disposition;
5. the AL-264 source snapshot and review-event digests are verified;
6. no reviewer aggregation, truth inference, experiment selection, authorization, execution, or promotion occurs;
7. the AL-123 owner receives a packet with all required inputs or an explicit blocked-input list.

No acceptance condition is claimed as satisfied by authoring the plan or harness.

## 6. Non-goals

This experiment does not validate:
- semantic interpretation of reviewer rationales;
- authentication or credential verification of reviewers;
- statistical agreement or inter-rater reliability;
- causal identification;
- physical or simulated experiment quality;
- AL-123 candidate selection, EIG, EVSI, robust ranking, or safety gating;
- AL-130 residual diagnosis;
- AL-131 hypothesis synthesis;
- knowledge admission or World Model mutation;
- AGI, consciousness, or autonomous scientific competence.

## 7. Next integration requirement

A subsequent AL-123 runtime adapter must independently validate the handoff contract, check prediction comparability and measurement semantics, generate candidate observations/actions, test discriminability, assess model adequacy and misspecification, and apply cost/risk/reversibility/authority constraints. AL-265 intentionally stops before these decisions.
